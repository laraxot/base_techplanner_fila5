<?php

declare(strict_types=1);

use function Safe\file_get_contents;

/*
 * I layout HTML delle e-mail del tema. Un modello e-mail sceglie il suo con `html_layout_path`; se il file manca
 * (qui e in Notify) SpatieEmail non legge il layout e l'invio fallisce: gli inviti automatici non partono.
 * clean.html e' sparito da dev il 4/11 con una sincronizzazione ed e' stato ripristinato da master il 10/12
 * (story 0006 del tema): questo test fa fallire la prossima cancellazione invece di scoprirla dagli inviti.
 * Test sul sorgente, senza app.
 */
dataset('mail layouts', ['base.html', 'christmas-professional.html', 'clean.html']);

test('the mail layout ships with the theme', function (string $layout): void {
    expect(dirname(__DIR__, 2).'/resources/mail-layouts/'.$layout)->toBeFile();
})->with('mail layouts');

test('the mail layout has exactly one body placeholder', function (string $layout): void {
    $html = file_get_contents(dirname(__DIR__, 2).'/resources/mail-layouts/'.$layout);

    expect(substr_count($html, '{{{ body }}}'))->toBe(1);
})->with('mail layouts');
