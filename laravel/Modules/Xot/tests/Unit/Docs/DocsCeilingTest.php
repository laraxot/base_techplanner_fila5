<?php

declare(strict_types=1);

use PHPUnit\Framework\Assert;

use function Safe\glob;

/*
 * Ogni modulo e tema tiene al massimo 100 file `.md`, contati ricorsivamente, sotto `docs/` e sotto `.github/`.
 * Il tetto era gia' stato raggiunto il 2026-11-25 (story 0174) e in pochi giorni 13 moduli su 14 lo hanno superato:
 * nessun test lo faceva rispettare. Source-level (niente app): conta solo i file.
 *
 * @see Modules/Xot/docs/adr/0045-docs-ceiling-100-md-enforced.md
 */

const PACKAGE_MARKDOWN_CEILING = 100;

/**
 * Debito dichiarato (ADR 0045): pacchetti non ancora rientrati. Il valore e' il massimo consentito oggi: puo' solo scendere,
 * e il pacchetto esce da questo elenco appena arriva a 100. Mai aggiungere righe.
 *
 * @var array<string, int>
 */
const PACKAGE_MARKDOWN_DEBT = [
    'Modules/Notify/docs' => 116,
    'Modules/User/docs' => 117,
];

/** @return list<string> percorsi `<Modules|Themes>/<Nome>/<docs|.github>` che esistono */
function ceilingDirectories(): array
{
    $laravel = dirname(__DIR__, 5);
    $directories = [];

    foreach (['Modules', 'Themes'] as $group) {
        /** @var list<string> $packages */
        $packages = glob($laravel.'/'.$group.'/*', GLOB_ONLYDIR);

        foreach ($packages as $package) {
            // Solo pacchetti veri (repo propri): gli stub senza .git non hanno una documentazione da governare.
            if (! file_exists($package.'/.git')) {
                continue;
            }

            foreach (['docs', '.github'] as $folder) {
                if (is_dir($package.'/'.$folder)) {
                    $directories[] = $package.'/'.$folder;
                }
            }
        }
    }

    return $directories;
}

function countMarkdownFiles(string $directory): int
{
    $count = 0;
    $files = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($directory, FilesystemIterator::SKIP_DOTS));

    foreach ($files as $file) {
        if ($file instanceof SplFileInfo && $file->isFile() && $file->getExtension() === 'md') {
            $count++;
        }
    }

    return $count;
}

it('keeps at most 100 markdown files, recursively, in docs/ and .github/ of every module and theme', function (): void {
    $laravel = dirname(__DIR__, 5);
    $over = [];

    foreach (ceilingDirectories() as $directory) {
        $relative = substr($directory, strlen($laravel) + 1);
        $count = countMarkdownFiles($directory);
        $limit = PACKAGE_MARKDOWN_DEBT[$relative] ?? PACKAGE_MARKDOWN_CEILING;

        if ($count > $limit) {
            $over[] = $relative.': '.$count.' file .md (massimo '.$limit.')';
        }

        if (isset(PACKAGE_MARKDOWN_DEBT[$relative]) && $count <= PACKAGE_MARKDOWN_CEILING) {
            $over[] = $relative.': rientrato a '.$count.', toglilo da PACKAGE_MARKDOWN_DEBT';
        }
    }

    Assert::assertNotSame([], ceilingDirectories());
    Assert::assertSame([], $over, 'riduci con bashscripts/tools/docs/docs-ceiling-100.py (ADR Xot 0045)');
});
