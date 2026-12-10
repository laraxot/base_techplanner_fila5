<?php

declare(strict_types=1);

namespace Modules\Xot\Filament\Forms\Components;

use Filament\Forms\Components\ViewField;
use Modules\Xot\Filament\Traits\ResolvesViewByClass;

/**
 * Base class for view field form components.
 *
 * Extends Filament ViewField to provide a standardized base class
 * following Laraxot architecture rules.
 *
 * @method static static make(string $name)
 */
class XotBaseViewField extends ViewField
{
    use ResolvesViewByClass;

    // Logica comune futura per i componenti ViewField Xot
}
