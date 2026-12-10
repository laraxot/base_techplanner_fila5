<?php

declare(strict_types=1);

use Modules\Notify\Contracts\TelegramProviderActionContract;
use Modules\Notify\Contracts\WhatsAppProviderActionContract;
use Symfony\Component\Finder\Finder;

use function Safe\file_get_contents;
use function Safe\preg_match;

/*
 * Un patto tra parti del modulo si chiama `<Nome>Contract` e vive in `app/Contracts/`: mai `<Nome>Interface`.
 * Due interfacce con la stessa firma e nomi diversi non sono intercambiabili (un type-hint sull'una rifiuta
 * l'implementazione dell'altra): e' quello che il merge del 2026-11-25 aveva reintrodotto.
 *
 * @see Modules/Xot/docs/adr/0046-contracts-suffix-contract-not-interface.md
 * @see Modules/Notify/docs/bmad/stories/0019-merge-laraxot-dev-contract-not-interface.story.md
 */

/**
 * @return list<string> file che dichiarano un'interfaccia con suffisso Interface
 */
function notifyInterfaceSuffixedDeclarations(): array
{
    $offenders = [];
    $finder = Finder::create()->files()->name('*.php')->in(dirname(__DIR__, 3).'/app');

    foreach ($finder as $file) {
        if (preg_match('/^\s*interface\s+\w+Interface\b/m', file_get_contents($file->getPathname())) === 1) {
            $offenders[] = $file->getRelativePathname();
        }
    }

    sort($offenders);

    return $offenders;
}

test('Notify contracts use the Contract suffix, never Interface', function (): void {
    expect(notifyInterfaceSuffixedDeclarations())->toBe([]);
})->group('NOTIFY-CONTRACT-NAMING-INV-1');

test('provider contracts exist only with the Contract suffix', function (): void {
    $contracts = dirname(__DIR__, 3).'/app/Contracts/';

    expect(interface_exists(TelegramProviderActionContract::class))->toBeTrue()
        ->and(interface_exists(WhatsAppProviderActionContract::class))->toBeTrue()
        ->and(is_file($contracts.'TelegramProviderActionInterface.php'))->toBeFalse()
        ->and(is_file($contracts.'WhatsAppProviderActionInterface.php'))->toBeFalse()
        ->and(is_file($contracts.'NotificationDispatcherInterface.php'))->toBeFalse();
})->group('NOTIFY-CONTRACT-NAMING-INV-1');
