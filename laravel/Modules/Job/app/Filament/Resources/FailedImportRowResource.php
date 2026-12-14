<?php

declare(strict_types=1);

namespace Modules\Job\Filament\Resources;

use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Modules\Job\Filament\Resources\FailedImportRowResource\Pages\ListFailedImportRows;
use Modules\Job\Models\FailedImportRow;
use Modules\Xot\Filament\Resources\XotBaseResource;
use Override;

class FailedImportRowResource extends XotBaseResource
{
    protected static ?string $model = FailedImportRow::class;

    #[Override]
    public function getFormSchemaOld(): array
    {
        return [
            'import_class' => TextInput::make('import_class')->required()->maxLength(255),
            'row_number' => TextInput::make('row_number')->numeric()->required(),
            'row_data' => Textarea::make('row_data')->required()->columnSpanFull(),
            'error_message' => Textarea::make('error_message')->required()->columnSpanFull(),
        ];
    }

    #[Override]
    public static function getRelations(): array
    {
        return [];
    }

    /**
     * Sola consultazione: le righe scartate le scrive il job Filament `ImportCsv` durante l'importazione; creare o modificare
     * a mano un record di log non ha senso. Le pagine Create/Edit restano su disco ma non sono più instradate.
     */
    #[Override]
    public static function getPages(): array
    {
        return [
            'index' => ListFailedImportRows::route('/'),
        ];
    }
}
