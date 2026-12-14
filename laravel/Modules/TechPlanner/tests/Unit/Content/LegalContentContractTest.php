<?php

declare(strict_types=1);

use PHPUnit\Framework\Assert;
use Symfony\Component\Finder\Finder;

use function Safe\file_get_contents;
use function Safe\preg_match;

/*
 * Regole legali del contenuto di sottana.com (#63, story Themes/Two 0019-conformita-legale-sito).
 * Pubblicità ingannevole (D.Lgs 145/2007, Codice del consumo artt. 20-23): niente promesse che nessuno ha confermato.
 * Partita IVA in home (art. 35 DPR 633/1972): sta nel footer di ogni pagina.
 * Informativa (art. 13 GDPR): il modulo chiede di aver letto l'informativa, non un consenso che la base giuridica non richiede.
 * Test puro sui file, senza applicazione.
 */
$laravel = dirname(__DIR__, 5);

/** @return array<string, string> percorso relativo => testo, per i file di contenuto e le traduzioni del modulo */
$siteTexts = static function () use ($laravel): array {
    $texts = [];
    foreach (Finder::create()->files()->in($laravel.'/config/local/techplanner/database/content')->name('*.json') as $file) {
        $texts[$file->getRelativePathname()] = $file->getContents();
    }
    foreach (['it', 'en'] as $locale) {
        $texts['lang/'.$locale.'/blocks.php'] = file_get_contents($laravel.'/Themes/Two/lang/'.$locale.'/blocks.php');
    }

    return $texts;
};

test('the site makes no promise nobody has confirmed: free offers, guaranteed compliance, response times, results', function (string $pattern) use ($siteTexts): void {
    $offenders = array_keys(array_filter($siteTexts(), static fn (string $text): bool => preg_match($pattern, $text) === 1));

    Assert::assertSame([], $offenders, $pattern);
})->with([
    'gratuito' => ['/gratuit[oaie]|\bfree (consultation|quote)/iu'],
    'garantito' => ['/garantit[oaie]|\bguaranteed\b/iu'],
    'zero non conformità' => ['/zero non[ -](conformit|compliance)/iu'],
    'entro 24 ore' => ['/entro 24 ore|within 24 hours/iu'],
    'esperienza decennale' => ['/decennale/iu'],
    'pagamenti dilazionati' => ['/dilazionat/iu'],
    'clienti soddisfatti' => ['/studi soddisfatti|satisfied (practices|clients|customers)/iu'],
]);

test('privacy and cookie policies name only the social profiles the site really links', function () use ($laravel): void {
    $dir = $laravel.'/config/local/techplanner/database/content';
    $footer = file_get_contents($dir.'/sections/footer.json');

    foreach (['pages/privacy.json', 'pages/cookies.json'] as $page) {
        $text = file_get_contents($dir.'/'.$page);
        foreach (['LinkedIn' => 'linkedin.com', 'Facebook' => 'facebook.com', 'Instagram' => 'instagram.com'] as $name => $host) {
            if (str_contains($text, $name)) {
                Assert::assertStringContainsString($host, $footer, $page.' nomina '.$name.' ma il footer non lo collega');
            }
        }
    }
});

test('VAT number, address and PEC of the business are in the footer and in privacy, terms and cookie policy', function () use ($laravel): void {
    $dir = $laravel.'/config/local/techplanner/database/content';

    foreach (['sections/footer.json', 'pages/privacy.json', 'pages/terms.json'] as $file) {
        $text = file_get_contents($dir.'/'.$file);
        foreach (['05532540266', 'Via Augusto Vanzo 86 A', 'sottanamarco@pec.it'] as $required) {
            Assert::assertStringContainsString($required, $text, $file.' → '.$required);
        }
    }
    Assert::assertStringContainsString('sottanamarco@pec.it', file_get_contents($dir.'/pages/cookies.json'));
});

test('the contact form asks to have read the privacy notice, not to accept it', function (string $locale, string $expected) use ($laravel): void {
    /** @var array{contact: array{form: array{privacy_text: string}}} $blocks */
    $blocks = require $laravel.'/Themes/Two/lang/'.$locale.'/blocks.php';

    expect($blocks['contact']['form']['privacy_text'])->toBe($expected);
})->with([
    'it' => ['it', 'Ho letto l\'informativa sulla privacy.'],
    'en' => ['en', 'I have read the privacy notice.'],
]);
