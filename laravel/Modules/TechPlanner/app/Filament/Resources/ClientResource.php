<?php

declare(strict_types=1);

namespace Modules\TechPlanner\Filament\Resources;

use Illuminate\Database\Eloquent\Model;
use Modules\TechPlanner\Models\Client;
use Modules\Xot\Actions\Cast\SafeStringCastAction;
use Modules\Xot\Filament\Resources\XotBaseResource;
use Override;

/**
 * Clienti (studi). Nella ricerca globale del pannello (Ctrl/Cmd+K): si cerca per ragione sociale, nome, partita IVA,
 * comune, telefono ed email, e il risultato mostra comune e telefono per distinguere omonimi.
 *
 * @property ClientResource $resource
 */
class ClientResource extends XotBaseResource
{
    protected static ?string $model = Client::class;

    protected static ?string $recordTitleAttribute = 'company_name';

    /** @return list<string> */
    #[Override]
    public static function getGloballySearchableAttributes(): array
    {
        return ['company_name', 'name', 'vat_number', 'city', 'phone', 'email'];
    }

    #[Override]
    public static function getGlobalSearchResultTitle(Model $record): string
    {
        $title = $record->getAttribute('company_name') ?: $record->getAttribute('name');

        return is_string($title) && $title !== '' ? $title : '#'.app(SafeStringCastAction::class)->execute($record->getKey());
    }

    /** @return array<string, string> */
    #[Override]
    public static function getGlobalSearchResultDetails(Model $record): array
    {
        return array_filter([
            __('techplanner::client.fields.city.label') => self::stringOrNull($record->getAttribute('city')),
            __('techplanner::client.fields.phone.label') => self::stringOrNull($record->getAttribute('phone')),
        ], static fn (?string $value): bool => $value !== null);
    }

    private static function stringOrNull(mixed $value): ?string
    {
        return is_string($value) && $value !== '' ? $value : null;
    }
}
