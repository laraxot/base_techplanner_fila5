<?php

declare(strict_types=1);

use Carbon\CarbonImmutable;

use function Safe\file_get_contents;
use function Safe\filesize;
use function Safe\preg_match_all;
use function Safe\preg_replace;

/*
 * Layout email «ferie» 2026 di Sottana Service (natale-2026-8-ferie.html, generato da docs/mail-layouts-natale-2026/gen_ferie.py).
 * Date confermate da Marco il 14/12/2026: in ferie da giovedì 24 dicembre a mercoledì 6 gennaio compresi, si torna giovedì 7.
 * Stesse regole email-safe degli altri layout natalizi (ADR Notify 0008); i nomi dei giorni sono verificati sul calendario.
 */
function twoFerieLayout(): string
{
    return file_get_contents(dirname(__DIR__, 2).'/resources/mail-layouts/natale-2026-8-ferie.html');
}

function twoFerieAsset(string $file): string
{
    return dirname(__DIR__, 2).'/public/images/mail/christmas-2026/'.$file;
}

test('the layout has one body placeholder, no other Mustache tag, and renders clean', function (): void {
    $html = twoFerieLayout();
    $tags = [];
    preg_match_all('/\{\{\{?\s*([^}\s]+)\s*\}?\}\}/', $html, $tags);
    $rendered = (new Mustache_Engine())->render($html, ['body' => '<p>Testo del template</p>']);

    expect(substr_count($html, '{{{ body }}}'))->toBe(1)
        ->and(array_values(array_unique($tags[1])))->toBe(['body'])
        ->and($rendered)->toContain('<p>Testo del template</p>')
        ->and($rendered)->not->toContain('{{');
});

test('the layout is email-safe: no emoji, no SVG, every image an existing theme asset with size and alt (descriptive on the mascot, empty on decorations)', function (): void {
    $html = twoFerieLayout();
    $images = [];
    preg_match_all('/<img\b[^>]*>/', $html, $images);

    expect(preg_match_all('/[\x{1F000}-\x{1FAFF}\x{2600}-\x{27BF}\x{2B50}\x{2B55}\x{FE0F}]/u', $html))->toBe(0)
        ->and($html)->not->toContain('<svg')
        ->and($html)->not->toContain('backdrop-filter')
        ->and($images[0])->not->toBeEmpty();

    foreach ($images[0] as $img) {
        $src = [];
        preg_match_all('/src="https:\/\/sottana\.com\/themes\/Two\/([^"]+\.(?:png|gif))"/', $img, $src);
        expect($src[1])->toHaveCount(1, 'immagine non servita dal tema Two: '.$img)
            ->and(dirname(__DIR__, 2).'/public/'.$src[1][0])->toBeFile()
            ->and($img)->toMatch(str_contains($img, 'elephant-santa') ? '/\salt="[^"]{40,}"/' : '/\salt="[^"]*"/')
            ->and($img)->toMatch('/\swidth="\d+"/')
            ->and($img)->toMatch('/\sheight="\d+"/');
    }
});

test('the mascot on top is the closing scene whose door sign says closed until 6 January', function (): void {
    $svg = file_get_contents(twoFerieAsset('elephant-santa-ferie.svg'));

    expect(twoFerieLayout())->toContain('christmas-2026/elephant-santa-ferie.gif')
        ->and($svg)->toContain('fino al 6 gennaio')
        ->and($svg)->not->toContain('fino al 7 gennaio')
        ->and(file_get_contents(twoFerieAsset('elephant-santa-ferie.gif')))->toContain('NETSCAPE2.0')
        ->and(filesize(twoFerieAsset('elephant-santa-ferie.gif')))->toBeLessThan(400 * 1024);
});

test('the dates carry the right weekday, are said once in the calendar sheets and the old reopening date appears nowhere', function (): void {
    $text = preg_replace('/\s+/u', ' ', html_entity_decode(strip_tags(twoFerieLayout())));
    $days = ['domenica', 'lunedì', 'martedì', 'mercoledì', 'giovedì', 'venerdì', 'sabato'];
    $named = static fn (string $date): string => $days[CarbonImmutable::parse($date)->dayOfWeek].' '.CarbonImmutable::parse($date)->day;

    expect($named('2026-12-24'))->toBe('giovedì 24')
        ->and($named('2027-01-06'))->toBe('mercoledì 6')
        ->and($named('2027-01-07'))->toBe('giovedì 7')
        ->and($text)->toContain('Chiuso dal giovedì 24 dicembre 2026')
        ->and($text)->toContain('Fino al mercoledì 6 gennaio 2027')
        ->and($text)->toContain('Ci rivediamo giovedì 7 gennaio 2027')
        ->and($text)->not->toContain("L'ufficio sarà")
        ->and($text)->toContain('studio@sottana.com')
        ->and($text)->not->toContain('8 gennaio')
        ->and($text)->not->toContain('venerdì');
});

test('the deadline reminder opens an email already written to book the early 2027 checks', function (): void {
    $html = twoFerieLayout();
    $mailtos = [];
    preg_match_all('/href="mailto:studio@sottana\.com\?subject=([^"&]+)&amp;body=[^"]+"/', $html, $mailtos);

    expect(strip_tags($html))->toContain('Dai uno sguardo allo scadenzario')
        ->and(array_map(rawurldecode(...), $mailtos[1]))->toContain('Controlli di inizio 2027');
});

test('the calendar links and the .ics file block 24 December to 6 January inclusive', function (): void {
    $html = twoFerieLayout();
    $ics = file_get_contents(twoFerieAsset('ferie-natale-2026.ics'));

    expect($html)->toContain('calendar.google.com/calendar/render?action=TEMPLATE&amp;')
        ->and($html)->toContain('dates=20261224/20270107')
        ->and($html)->toContain('startdt=2026-12-24&amp;enddt=2027-01-07&amp;allday=true')
        ->and($html)->toContain('https://sottana.com/themes/Two/images/mail/christmas-2026/ferie-natale-2026.ics')
        ->and($ics)->toContain("DTSTART;VALUE=DATE:20261224\r\n")
        ->and($ics)->toContain("DTEND;VALUE=DATE:20270107\r\n")
        ->and($ics)->not->toContain('8 gennaio');
});
