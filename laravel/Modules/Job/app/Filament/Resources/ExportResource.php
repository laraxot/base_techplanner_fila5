<?php

declare(strict_types=1);

namespace Modules\Job\Filament\Resources;

use Modules\Job\Filament\Resources\ExportResource\Pages\ListExports;
use Modules\Job\Models\Export;
use Modules\Xot\Filament\Resources\XotBaseResource;
use Override;

class ExportResource extends XotBaseResource
{
    protected static ?string $model = Export::class;

    /**
     * Sola consultazione: le righe le scrive Filament (`ExportAction`) durante l'esportazione; creare o modificare
     * a mano un record di log non ha senso. Le pagine Create/Edit restano su disco ma non sono più instradate.
     */
    #[Override]
    public static function getPages(): array
    {
        return [
            'index' => ListExports::route('/'),
        ];
    }
}
