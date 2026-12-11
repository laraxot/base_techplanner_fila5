<?php

declare(strict_types=1);

namespace Modules\Xot\Exports;

<<<<<<< HEAD
use Maatwebsite\Excel\Concerns\Export;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;
use Modules\Xot\Contracts\ExcelExportPolyfillContract;

use function Safe\class_alias;

// maatwebsite/excel 3.x non ha `Concerns\Export` (story Xot 0184): senza alias la classe non si carica.
if (! interface_exists(Export::class)) {
    class_alias(ExcelExportPolyfillContract::class, Export::class);
}

=======
use Maatwebsite\Excel\Concerns\WithMultipleSheets;
use Modules\Xot\Contracts\ExcelExportPolyfillContract;

>>>>>>> laraxot/dev
/**
 * Un file con piu' fogli, uno per gruppo di righe che condividono le stesse colonne.
 *
 * Solo WithMultipleSheets: maatwebsite/excel 3.1 non ha un'interfaccia marker
 * `Concerns\Export` (implementarla dava "Interface not found" al click su Esporta).
 *
 * @see Modules/Xot/docs/bmad/stories/0184-sheets-export-maatwebsite-3x.story.md
 */
<<<<<<< HEAD
final class SheetsExport implements Export, WithMultipleSheets
=======
final class SheetsExport implements ExcelExportPolyfillContract, WithMultipleSheets
>>>>>>> laraxot/dev
{
    /**
     * @param  list<TitledCollectionExport>  $sheets
     */
    public function __construct(private readonly array $sheets) {}

    /**
     * @return list<TitledCollectionExport>
     */
    public function sheets(): array
    {
        return $this->sheets;
    }
}
