<?php

declare(strict_types=1);

namespace Modules\Xot\Actions\File;

use Spatie\QueueableAction\QueueableAction;

use function Safe\chmod;
use function Safe\file_put_contents;
use function Safe\fileperms;
use function Safe\realpath;
use function Safe\rename;
use function Safe\unlink;

/**
 * Scrive un file per intero o per niente: file temporaneo nella stessa cartella, poi `rename()`.
 *
 * `file_put_contents()` svuota il file prima di riempirlo: chi legge in quell'istante trova un file vuoto o tagliato, e due scritture
 * insieme lasciano la coda della piu' lunga (issue #449: `information_schema_tables.json` e file di lingua danneggiati).
 *
 * @see docs/contracts/write-file-atomically-action.md
 *
 * @contract docs/contracts/write-file-atomically-action.md
 */
class WriteFileAtomicallyAction
{
    use QueueableAction;

    public function execute(string $filename, string $content): void
    {
        $exists = is_file($filename);
        // Un symlink resta un symlink: si sostituisce il file a cui punta.
        $target = $exists ? realpath($filename) : $filename;
        $temporary = $target.'.'.bin2hex(random_bytes(6)).'.tmp';

        try {
            file_put_contents($temporary, $content);
            if ($exists) {
                chmod($temporary, fileperms($target) & 0o777);
            }
            rename($temporary, $target);
        } finally {
            if (is_file($temporary)) {
                unlink($temporary);
            }
        }
    }
}
