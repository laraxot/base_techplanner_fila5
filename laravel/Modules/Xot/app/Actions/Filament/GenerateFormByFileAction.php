<?php

declare(strict_types=1);
/**
 * -WIP.
 */

namespace Modules\Xot\Actions\Filament;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use Spatie\QueueableAction\QueueableAction;
use Symfony\Component\Finder\SplFileInfo as File;
use Webmozart\Assert\Assert;

/**
 * @see docs/contracts/generate-form-by-file-action.md
 *
 * @contract docs/contracts/generate-form-by-file-action.md
 */
class GenerateFormByFileAction
{
    use QueueableAction;

    /**
     * Genera un form Filament basato su un file di risorsa.
     *
     * WIP: la generazione dello schema non e' implementata, oggi si conta soltanto. Per riscrivere il corpo di
     * form() usare GetMethodBodyAction come fa GenerateTableColumnsByFileAction per table().
     *
     * @param  File  $file  Il file della risorsa Filament
     * @return int Numero di input aggiunti
     */
    public function execute(File $file): int
    {
        if (! $file->isFile()) {
            return 0;
        }
        if (! \in_array($file->getExtension(), ['php'], false)) {
            return 0;
        }

        $class_name = Str::replace(base_path('Modules/'), 'Modules/', $file->getPathname());
        Assert::string(
            $class_name = Str::replace('/', '\\', $class_name),
            '['.__LINE__.']['.class_basename($this).']',
        );
        $class_name = Str::substr($class_name, 0, -4);

        // Verifichiamo che la classe esista e sia una risorsa Filament
        Assert::classExists($class_name);

        /** @var object $resourceInstance */
        $resourceInstance = app($class_name);

        // Verifichiamo che il metodo getModel esista
        if (! method_exists($resourceInstance, 'getModel')) {
            return 0;
        }

        /** @var string $modelClass */
        $modelClass = $resourceInstance->getModel();

        // Verifichiamo che la classe del modello esista
        Assert::classExists($modelClass);

        /** @var Model $modelInstance */
        $modelInstance = app($modelClass);

        // Verifichiamo che il metodo getFillable esista
        if (! method_exists($modelInstance, 'getFillable')) {
            return 0;
        }

        $fillable = $modelInstance->getFillable();

        $reflection_class = new \ReflectionClass($class_name);

        // Verifichiamo che il metodo form esista
        if (! $reflection_class->hasMethod('form')) {
            return 0;
        }

        // Otteniamo i metodi della classe risorsa
        $resourceMethods = get_class_methods($resourceInstance);

        // Contiamo gli input aggiunti
        $inputCount = 0;
        foreach ($fillable as $field) {
            if (in_array($field, $resourceMethods)) {
                $inputCount++;
            }
        }

        return $inputCount;
    }


    /*
     * Qui c'era `ddFile(File $file): void`, un metodo **pubblico il cui corpo era interamente
     * un blocco di commento**: non faceva niente, e nessuno lo chiamava
     * (`grep -rn ddFile Modules/` → zero chiamanti). Non era codice di debug eseguito, era API
     * pubblica morta, e l'elenco di `get*()` che conteneva serviva a chi, anni fa, stava
     * capendo cosa offre `Symfony\Component\Finder\SplFileInfo`: quella domanda si risponde
     * oggi con la documentazione di Symfony, non con un metodo lasciato nel modulo (#9).
     */
}
