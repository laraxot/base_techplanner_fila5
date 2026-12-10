<?php

declare(strict_types=1);

namespace Modules\Xot\Filament\Actions;

use Filament\Actions\ActionGroup;
use Modules\Xot\Filament\Traits\ResolvesViewByClass;

abstract class XotBaseActionGroup extends ActionGroup
{
    use ResolvesViewByClass;
}
