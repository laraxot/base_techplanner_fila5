<?php

declare(strict_types=1);

namespace Modules\TechPlanner\Filament\Resources\LegalRepresentativeResource\Pages;

use Modules\TechPlanner\Filament\Resources\LegalRepresentativeResource;
use Modules\Xot\Filament\Resources\Pages\XotBaseListRecords;

/**
 * Il pulsante «Nuovo» viene da XotBaseListRecords (etichetta dal file lang, link con ritorno alla lista): prima
 * qui un CreateAction::make() nudo mostrava solo «Nuovo» (BO-17).
 */
class ListLegalRepresentatives extends XotBaseListRecords
{
    protected static string $resource = LegalRepresentativeResource::class;
}
