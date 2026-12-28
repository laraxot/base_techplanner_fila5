<?php

declare(strict_types=1);

namespace Modules\Xot\Actions\Arr;

use Illuminate\Support\Facades\File;
use Modules\Xot\Actions\File\WriteFileAtomicallyAction;
use Spatie\QueueableAction\QueueableAction;

use function Safe\json_encode;

/**
 * Scrive un array come JSON, creando la cartella se manca.
 *
 * @see docs/contracts/save-json-array-action.md
 *
 * @contract docs/contracts/save-json-array-action.md
 */
class SaveJsonArrayAction
{
    use QueueableAction;

    /**
     * @param  array<int|string, mixed>  $data
     */
    public function execute(array $data, string $filename): bool
    {
        SaveArrayAction::assertNotWritingVersionedConfigDuringTests($filename);

        $content = json_encode($data, JSON_PRETTY_PRINT);

        // La cartella dei JSON (es. config/local/{tenant}/database/content) non esiste in un'installazione
        // nuova: senza crearla la scrittura falliva e i badge di navigazione mostravano "--".
        File::ensureDirectoryExists(\dirname($filename));

        app(WriteFileAtomicallyAction::class)->execute($filename, $content);

        return true;
    }
}
