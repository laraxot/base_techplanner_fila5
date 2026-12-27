<?php

declare(strict_types=1);

use Filament\Infolists\Components\TextEntry;
use Filament\Tables\Columns\TextColumn;
use Modules\Xot\Tests\TestCase;

uses(TestCase::class);

/*
 * Una cella vuota di una riga cliccabile era un link senza testo (axe link-name) e una voce di dettaglio vuota
 * sembrava un errore: colonne e voci di testo mostrano «—» quando il valore manca, salvo un placeholder proprio.
 */
it('shows a dash for empty text columns and entries', function (): void {
    expect(TextColumn::make('notes')->getPlaceholder())->toBe('—')
        ->and(TextEntry::make('notes')->getPlaceholder())->toBe('—');
});

it('lets a column or entry keep its own placeholder', function (): void {
    expect(TextColumn::make('notes')->placeholder('Nessuna nota')->getPlaceholder())->toBe('Nessuna nota')
        ->and(TextEntry::make('notes')->placeholder('Nessuna nota')->getPlaceholder())->toBe('Nessuna nota');
});
