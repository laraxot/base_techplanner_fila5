<?php

declare(strict_types=1);

namespace Modules\Xot\Actions;

use Illuminate\Support\Str;
use Spatie\QueueableAction\QueueableAction;

/**
 * Il testo di una chiave di traduzione solo se tradotto davvero, altrimenti null: chi chiama ripiega sul proprio
 * default (Filament) invece di mostrare un segnaposto.
 *
 * Non tradotto vuol dire: chiave restituita tale e quale, `fix:<chiave>`, stringa vuota, un segmento della chiave
 * («create», «label», «title») o il segnaposto che TransFuncTrait scrive nei file lang («work hours.navigation» per
 * `employee::work_hours.navigation.icon`). Se la chiave punta a un gruppo vale il primo valore testuale, come in
 * `XotBaseResource::trans()` (es. `navigation.group => ['name' => 'Team', 'description' => ...]`).
 *
 * Sola lettura: non scrive nulla nei file lang.
 */
class GetTranslatedTextAction
{
    use QueueableAction;

    public function execute(string $key): ?string
    {
        $text = trans($key);

        if (is_array($text)) {
            $text = current($text);
        }

        if (! is_string($text) || $text === '' || $text === $key || str_starts_with($text, 'fix:')) {
            return null;
        }

        $segments = array_map(strtolower(...), array_slice(explode('.', $key), -2));
        $generated = Str::of($key)->between('::', '.')->replace('_', ' ')->lower()->toString();
        $lower = mb_strtolower($text);

        return in_array($lower, $segments, true) || $lower === $generated ? null : $text;
    }
}
