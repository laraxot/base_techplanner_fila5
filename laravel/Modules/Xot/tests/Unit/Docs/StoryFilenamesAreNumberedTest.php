<?php

declare(strict_types=1);

use PHPUnit\Framework\Assert;

use function Safe\glob;
use function Safe\preg_match;

/*
 * ADR Xot 0055: ogni file .md di una cartella di story comincia con quattro cifre, in tutte le cartelle di story
 * di root, moduli e temi. Un numero di story non si ripete nella stessa cartella, salvo la coppia .story.md / .dev.md.
 * Test puro sul filesystem, senza applicazione.
 */

/** @return list<string> cartelle di story esistenti */
function numberedStoryDirectories(): array
{
    $laravel = dirname(__DIR__, 5);
    $repo = dirname($laravel);
    $patterns = [
        $repo.'/docs/stories',
        $repo.'/docs/bmad/stories',
        $repo.'/bashscripts/docs/bmad/stories',
        $laravel.'/Modules/*/docs/stories',
        $laravel.'/Modules/*/docs/bmad/stories',
        $laravel.'/Themes/*/docs/stories',
        $laravel.'/Themes/*/docs/bmad/stories',
    ];

    $dirs = [];
    foreach ($patterns as $pattern) {
        foreach (glob($pattern, GLOB_ONLYDIR) as $dir) {
            $dirs[] = $dir;
        }
    }

    return $dirs;
}

/** @return list<string> file .md diretti della cartella, senza indici e template */
function numberedStoryFiles(string $dir): array
{
    $skip = ['README.md', 'INDEX.md', 'index.md', '0000-template.story.md', '0000-story-template.md'];

    return array_values(array_filter(
        array_map(basename(...), glob($dir.'/*.md')),
        static fn (string $name): bool => ! in_array($name, $skip, true),
    ));
}

it('finds the story folders', function (): void {
    expect(count(numberedStoryDirectories()))->toBeGreaterThan(10);
});

it('starts every story file with four digits', function (): void {
    $offenders = [];
    foreach (numberedStoryDirectories() as $dir) {
        foreach (numberedStoryFiles($dir) as $name) {
            $valid = str_ends_with($name, '.story.md')
                ? preg_match('/^\d{4}-[a-z0-9]+(?:-[a-z0-9]+)*\.story\.md$/', $name)
                : preg_match('/^\d{4}-[a-z0-9]+(?:-[a-z0-9]+)*(?:\.dev)?\.md$/', $name);
            if ($valid !== 1) {
                $offenders[] = $dir.'/'.$name;
            }
        }
    }

    Assert::assertSame([], $offenders, 'Rinomina in NNNN-slug.story.md (prossimo numero libero della cartella), ADR Xot 0055');
});

it('never reuses a story number inside the same folder', function (): void {
    $offenders = [];
    foreach (numberedStoryDirectories() as $dir) {
        $byNumber = [];
        foreach (numberedStoryFiles($dir) as $name) {
            if (str_ends_with($name, '.dev.md')) {
                continue;
            }
            $byNumber[substr($name, 0, 4)][] = $name;
        }
        foreach ($byNumber as $names) {
            if (count($names) > 1) {
                $offenders[] = $dir.': '.implode(', ', $names);
            }
        }
    }

    Assert::assertSame([], $offenders, 'Numero di story ripetuto nella stessa cartella (ADR Xot 0055)');
});
