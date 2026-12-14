<?php

declare(strict_types=1);

use function Safe\file_get_contents;
use function Safe\filesize;
use function Safe\preg_match_all;

/*
 * Layout email «Buone feste 2026» di Sottana Service (#427, ADR Notify 0008). Li sceglie un MailTemplate
 * con `html_layout_path`; spatie/laravel-database-mail-templates li rende con Mustache.
 * Regole verificate sul sorgente, senza app: funzionano in Gmail/Outlook (niente SVG o emoji nel
 * contenuto, immagini PNG/GIF assolute con alt), usano solo la variabile `body`, dicono le date giuste.
 */
dataset('christmas 2026 layouts', [
    'natale-2026-1-mascotte.html',
    'natale-2026-2-biglietto.html',
    'natale-2026-3-lettera.html',
    'natale-2026-4-calendario.html',
    'natale-2026-5-essenziale.html',
    'natale-2026-6-mascotte-chiusura.html',
    'natale-2026-7-mascotte-raggi-x.html',
]);

function twoMailLayout(string $layout): string
{
    return file_get_contents(dirname(__DIR__, 2).'/resources/mail-layouts/'.$layout);
}

test('the layout has exactly one body placeholder and no other Mustache variable', function (string $layout): void {
    $html = twoMailLayout($layout);
    $tags = [];
    preg_match_all('/\{\{\{?\s*([^}\s]+)\s*\}?\}\}/', $html, $tags);

    expect(substr_count($html, '{{{ body }}}'))->toBe(1)
        ->and(array_values(array_unique($tags[1])))->toBe(['body']);
})->with('christmas 2026 layouts');

test('the layout renders with Mustache leaving no tag behind', function (string $layout): void {
    $rendered = (new Mustache_Engine())->render(twoMailLayout($layout), ['body' => '<p>Testo del template</p>']);

    expect($rendered)->toContain('<p>Testo del template</p>')
        ->and($rendered)->not->toContain('{{');
})->with('christmas 2026 layouts');

test('the layout uses no emoji', function (string $layout): void {
    expect(preg_match_all('/[\x{1F000}-\x{1FAFF}\x{2600}-\x{27BF}\x{2B50}\x{2B55}\x{FE0F}]/u', twoMailLayout($layout)))->toBe(0);
})->with('christmas 2026 layouts');

test('every image is an absolute theme asset that exists, with alt, width and height', function (string $layout): void {
    $images = [];
    preg_match_all('/<img\b[^>]*>/', twoMailLayout($layout), $images);
    expect($images[0])->not->toBeEmpty();

    foreach ($images[0] as $img) {
        $src = [];
        preg_match_all('/src="https:\/\/sottana\.com\/themes\/Two\/([^"]+)"/', $img, $src);
        expect($src[1])->toHaveCount(1, 'immagine non servita dal tema Two: '.$img)
            ->and(dirname(__DIR__, 2).'/public/'.$src[1][0])->toBeFile()
            ->and($img)->toMatch('/\salt="[^"]*"/')
            ->and($img)->toMatch('/\swidth="\d+"/')
            ->and($img)->toMatch('/\sheight="\d+"/');
    }
})->with('christmas 2026 layouts');

test('the layout carries no content the main clients drop', function (string $layout): void {
    $html = twoMailLayout($layout);

    expect($html)->not->toContain('backdrop-filter')
        ->and($html)->not->toMatch('/<img[^>]+\.svg"/');

    // un SVG inline e' ammesso solo come decorazione nascosta a Outlook e agli screen reader
    $svgs = [];
    preg_match_all('/<!--\[if !mso\]><!-->(?:(?!<!--<!\[endif\]-->).)*?<svg\b[^>]*aria-hidden="true"/s', $html, $svgs);
    expect(substr_count($html, '<svg'))->toBe(count($svgs[0]));
})->with('christmas 2026 layouts');

test('the layout states the closure and the reopening date', function (string $layout): void {
    $text = strip_tags(twoMailLayout($layout));

    expect($text)->toContain('24 dicembre')
        ->and($text)->toContain('6 gennaio')
        ->and($text)->toContain('7 gennaio')
        ->and($text)->not->toContain('8 gennaio')
        ->and($text)->toContain('studio@sottana.com');
})->with('christmas 2026 layouts');

dataset('mascot scenes', ['elephant-santa', 'elephant-santa-chiusura', 'elephant-santa-raggi-x']);

test('each mascot scene is an animated GIF generated from a versioned SVG source', function (string $scene): void {
    $dir = dirname(__DIR__, 2).'/public/images/mail/christmas-2026';

    expect($dir.'/'.$scene.'.svg')->toBeFile()
        ->and(file_get_contents($dir.'/'.$scene.'.gif'))->toContain('NETSCAPE2.0')
        ->and(filesize($dir.'/'.$scene.'.gif'))->toBeLessThan(400 * 1024);
})->with('mascot scenes');

dataset('engagement layouts', ['natale-2026-6-mascotte-chiusura.html', 'natale-2026-7-mascotte-raggi-x.html']);

test('the engagement layout lets the client save the closure in Google, Outlook and Apple calendars', function (string $layout): void {
    $html = twoMailLayout($layout);
    $ics = file_get_contents(dirname(__DIR__, 2).'/public/images/mail/christmas-2026/chiusura-feste-2026.ics');

    expect($html)->toContain('calendar.google.com/calendar/render?action=TEMPLATE&amp;')
        ->and($html)->toContain('dates=20261224/20270107')
        ->and($html)->toContain('startdt=2026-12-24&amp;enddt=2027-01-07&amp;allday=true')
        ->and($html)->toContain('https://sottana.com/themes/Two/images/mail/christmas-2026/chiusura-feste-2026.ics')
        ->and($ics)->toContain("DTSTART;VALUE=DATE:20261224\r\n")
        ->and($ics)->toContain("DTEND;VALUE=DATE:20270107\r\n");
})->with('engagement layouts');

test('the main call to action opens an email already written for the client', function (string $layout, string $subject): void {
    $mailtos = [];
    preg_match_all('/href="mailto:studio@sottana\.com\?subject=([^"&]+)&amp;body=[^"]+"/', twoMailLayout($layout), $mailtos);

    expect(array_map(rawurldecode(...), $mailtos[1]))->toContain($subject);
})->with([
    ['natale-2026-6-mascotte-chiusura.html', 'Controlli di inizio 2027'],
    ['natale-2026-7-mascotte-raggi-x.html', 'Quiz di Natale: ho fatto __/3'],
]);

test('the quiz has three questions and the solutions are B, A, C', function (): void {
    $text = strip_tags(twoMailLayout('natale-2026-7-mascotte-raggi-x.html'));
    $solutions = substr($text, (int) strpos($text, 'Le soluzioni'));
    $letters = [];
    preg_match_all('/\s([ABC])\s+\d\./', $solutions, $letters);

    expect(substr_count($text, 'di 3'))->toBe(3)
        ->and($text)->toContain('22 dicembre 1895')
        ->and($letters[1])->toBe(['B', 'A', 'C']);
});

test('the calendar marks exactly the closed days and the reopening', function (): void {
    $html = twoMailLayout('natale-2026-4-calendario.html');
    $closed = [];
    $reopen = [];
    preg_match_all('/background-color:#c22735;color:#ffffff;font-weight:bold;">(\d+)</', $html, $closed);
    preg_match_all('/background-color:#0071b0;color:#ffffff;font-weight:bold;">(\d+)</', $html, $reopen);

    expect($closed[1])->toBe(['24', '25', '26', '27', '28', '29', '30', '31', '1', '2', '3', '4', '5', '6'])
        ->and($reopen[1])->toBe(['7']);
});
