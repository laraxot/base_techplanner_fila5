<?php

declare(strict_types=1);

namespace Modules\Job\Filament\Resources\JobsWaitingResource\Tables;

use Filament\Tables\Columns\Column;
use Filament\Tables\Columns\TextColumn;
use Modules\Xot\Filament\Resources\Tables\XotBaseResourceTable;

/**
 * Tabella della coda dei job in attesa (model JobsWaiting).
 *
 * `getTableClass()` la risolve per modello (`Str::plural(class_basename(
 * JobsWaiting::class)).'Table'`), quindi e' questa la classe viva: l'ex
 * `JobsTable` gemello e' stato rimosso (docs/stories/0028).
 *
 * `display_name` e non `name`: la tabella `jobs` non ha una colonna `name` e nessun accessor la
 * fornisce, quindi la colonna `name` che stava qui era **sempre vuota**. `display_name` e'
 * l'accessor di `JobMutators`, che legge `payload.displayName`. Non e' ricercabile di proposito:
 * essendo calcolata, una `searchable()` finirebbe in SQL su una colonna che non esiste.
 *
 * Le colonne arrivavano da `Pages/ListJobsWaiting`, dove erano codice morto perche' gli hook di
 * `XotBaseListRecords` restituiscono `[]`. Due cose scritte la' non sono state portate: un ramo
 * `'failed' => 'danger'` nel `match` di `status`, irraggiungibile perche' l'accessor restituisce
 * solo `running` o `waiting` (i falliti stanno in `failed_jobs`, un'altra resource); e nulla
 * cambia per `available_at`/`reserved_at`, castate a `integer`, perche' `->dateTime()` le
 * formatta comunque: `Carbon::parse()` accetta un timestamp intero (verificato).
 */
class JobsWaitingsTable extends XotBaseResourceTable
{
    /**
     * @return array<string, Column>
     */
    public function getTableColumns(): array
    {
        return [
            'id' => TextColumn::make('id')->sortable(),
            'queue' => TextColumn::make('queue')->searchable()->sortable(),
            'display_name' => TextColumn::make('display_name')->wrap(),
            'status' => TextColumn::make('status')->badge()->color(static fn (string $state): string => match ($state) {
                'running' => 'primary',
                'waiting' => 'success',
                default => 'gray',
            }),
            'attempts' => TextColumn::make('attempts')->numeric()->sortable(),
            'available_at' => TextColumn::make('available_at')->dateTime()->sortable(),
            'reserved_at' => TextColumn::make('reserved_at')->dateTime()->sortable(),
            'created_at' => TextColumn::make('created_at')->dateTime()->sortable(),
        ];
    }
}
