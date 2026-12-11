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
        ->and($text)->toContain('7 gennaio')
        ->and($text)->toMatch('/8 gennaio/')
        ->and($text)->toContain('studio@sottana.com');
})->with('christmas 2026 layouts');

test('the mascot is an animated GIF generated from a versioned SVG source', function (): void {
    $dir = dirname(__DIR__, 2).'/public/images/mail/christmas-2026';

    expect($dir.'/elephant-santa.svg')->toBeFile()
        ->and(file_get_contents($dir.'/elephant-santa.gif'))->toContain('NETSCAPE2.0')
        ->and(filesize($dir.'/elephant-santa.gif'))->toBeLessThan(400 * 1024);
});

test('the calendar marks exactly the closed days and the reopening', function (): void {
    $html = twoMailLayout('natale-2026-4-calendario.html');
    $closed = [];
    $reopen = [];
    preg_match_all('/background-color:#c22735;color:#ffffff;font-weight:bold;">(\d+)</', $html, $closed);
    preg_match_all('/background-color:#0071b0;color:#ffffff;font-weight:bold;">(\d+)</', $html, $reopen);

    expect($closed[1])->toBe(['24', '25', '26', '27', '28', '29', '30', '31', '1', '2', '3', '4', '5', '6', '7'])
        ->and($reopen[1])->toBe(['8']);
});
