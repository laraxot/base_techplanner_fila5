<?php

declare(strict_types=1);

namespace Modules\Xot\Filament\Pages;

use Filament\Pages\Dashboard as FilamentDashboard;
use Modules\Xot\Filament\Traits\ResolvesViewByClass;

abstract class XotBaseDashboard extends FilamentDashboard
{
    use ResolvesViewByClass;

    /**
     * @return array<string, mixed>
     */
    public function getWidgets(): array
    {
        return [
            // Override if needed
        ];
    }

    public function getColumns(): int|array
    {
        return 2;
    }
}
