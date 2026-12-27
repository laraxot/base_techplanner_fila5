<?php

declare(strict_types=1);

namespace Modules\TechPlanner\Filament\Resources\PhoneCallResource\Tables;

use Filament\Tables\Columns\Column;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\BaseFilter;
use Filament\Tables\Filters\SelectFilter;
use Modules\TechPlanner\Enums\PhoneCallEnum;
use Modules\TechPlanner\Filament\Resources\Tables\TechPlannerBaseTable;

class PhoneCallsTable extends TechPlannerBaseTable
{
    /**
     * @return array<int|string, Column>
     */
    public function getTableColumns(): array
    {
        return [
            'client.company_name' => TextColumn::make('client.company_name')->searchable()->sortable(),
            'date' => TextColumn::make('date')->dateTime('d/m/Y H:i')->sortable(),
            // Secondi grezzi («240») illeggibili: minuti e secondi, come al telefono.
            'duration' => TextColumn::make('duration')
                ->formatStateUsing(static fn (mixed $state): string => self::formatDuration($state))
                ->sortable(),
            'notes' => TextColumn::make('notes')->limit(50)->tooltip(static fn (TextColumn $column): ?string => self::stringState($column->getState())),
            // `call_type` e' una stringa libera nel db (dati importati): etichetta, colore e icona dell'enum
            // quando il valore e' noto, il valore grezzo altrimenti. Prima si vedeva «outbound».
            'call_type' => TextColumn::make('call_type')
                ->badge()
                ->formatStateUsing(static fn (mixed $state): string => PhoneCallEnum::tryFrom(self::stringState($state) ?? '')?->getLabel() ?? (self::stringState($state) ?? ''))
                ->color(static fn (mixed $state): string => PhoneCallEnum::tryFrom(self::stringState($state) ?? '')?->getColor() ?? 'gray')
                ->icon(static fn (mixed $state): ?string => PhoneCallEnum::tryFrom(self::stringState($state) ?? '')?->getIcon())
                ->sortable(),
        ];
    }

    /**
     * @return array<int|string, BaseFilter>
     */
    #[\Override]
    public function getTableFilters(): array
    {
        return [
            'call_type' => SelectFilter::make('call_type')->options(PhoneCallEnum::class),
            ...parent::getTableFilters(),
        ];
    }

    public static function formatDuration(mixed $seconds): string
    {
        if (! is_numeric($seconds)) {
            return '—';
        }
        $seconds = (int) $seconds;

        return $seconds < 60
            ? $seconds.' s'
            : intdiv($seconds, 60).' min'.($seconds % 60 > 0 ? ' '.($seconds % 60).' s' : '');
    }

    private static function stringState(mixed $state): ?string
    {
        return is_string($state) && $state !== '' ? $state : null;
    }
}
