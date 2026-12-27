<?php

declare(strict_types=1);

namespace Modules\TechPlanner\Filament\Resources;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Modules\TechPlanner\Models\Device;
use Modules\Xot\Actions\Cast\SafeStringCastAction;
use Modules\Xot\Filament\Resources\XotBaseResource;
use Override;

/**
 * Apparecchi. Nella ricerca globale si trovano per marca, modello e matricole (quella che il tecnico legge sulla
 * targhetta) e per cliente; il risultato dice di chi è l'apparecchio.
 */
class DeviceResource extends XotBaseResource
{
    protected static ?string $model = Device::class;

    /** @return list<string> */
    #[Override]
    public static function getGloballySearchableAttributes(): array
    {
        return ['brand', 'model', 'type', 'serial_number', 'headset_serial', 'tube_serial', 'client.company_name'];
    }

    #[Override]
    public static function getGlobalSearchResultTitle(Model $record): string
    {
        $parts = array_filter(
            [$record->getAttribute('type'), $record->getAttribute('brand'), $record->getAttribute('model')],
            static fn (mixed $part): bool => is_string($part) && $part !== '',
        );

        return $parts !== [] ? implode(' ', $parts) : '#'.app(SafeStringCastAction::class)->execute($record->getKey());
    }

    /** @return array<string, string> */
    #[Override]
    public static function getGlobalSearchResultDetails(Model $record): array
    {
        $client = $record instanceof Device ? $record->client?->company_name : null;
        $serial = $record->getAttribute('tube_serial');

        return array_filter([
            __('techplanner::device.fields.client_id.label') => is_string($client) && $client !== '' ? $client : null,
            __('techplanner::device.fields.tube_serial.label') => is_string($serial) && $serial !== '' ? $serial : null,
        ], static fn (?string $value): bool => $value !== null);
    }

    /** @return Builder<Device> */
    #[Override]
    public static function getGlobalSearchEloquentQuery(): Builder
    {
        /** @var Builder<Device> $query */
        $query = parent::getGlobalSearchEloquentQuery();

        return $query->with('client');
    }
}
