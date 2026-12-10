<?php

declare(strict_types=1);

namespace Modules\Xot\Tests\Fixtures\ViewByClass;

use Modules\Xot\Filament\Tables\Columns\XotBaseTextColumn;
use Modules\Xot\Filament\Traits\ResolvesViewByClass;

/**
 * Colonne di prova per {@see ResolvesViewByClass}.
 *
 * Caricate con `require_once` da `Unit/Filament/ResolvesViewByClassTest.php`: l'autoload di `tests/` e' una classmap e
 * composer non si lancia nei test (`ComposerNeverRunsInTestsTest`).
 */

/**
 * Dichiara una vista che esiste: deve vincere sul nome ricavato.
 *
 * @see \Modules\Xot\Filament\Traits\ResolvesViewByClass
 */
final class ExplicitViewColumn extends XotBaseTextColumn
{
    protected string $view = 'xot::filament.widgets.base';
}

/**
 * Dichiara una vista che non esiste: deve cedere il posto al nome ricavato.
 *
 * @see \Modules\Xot\Filament\Traits\ResolvesViewByClass
 */
final class MissingViewColumn extends XotBaseTextColumn
{
    protected string $view = 'xot::filament.widgets.questa-vista-non-esiste';
}

/**
 * Non dichiara niente: ha solo il default del vendor.
 *
 * @see \Modules\Xot\Filament\Traits\ResolvesViewByClass
 */
final class InheritedViewColumn extends XotBaseTextColumn {}
