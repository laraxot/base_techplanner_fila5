<?php

declare(strict_types=1);

namespace Modules\Employee\Filament\Pages;

use Filament\Facades\Filament;
use Illuminate\Support\Number;
use Modules\Employee\Filament\Widgets\TimeClockWidget;
use Modules\Employee\Filament\Widgets\WorkHoursBoardWidget;
use Modules\Employee\Models\WorkHour;
use Modules\Xot\Filament\Pages\XotBasePage;

class WorkHoursPage extends XotBasePage
{
    /**
     * Stato e ore di oggi di chi e' collegato; l'elenco delle timbrature sta nel widget del footer.
     *
     * @return array{currentStatus: string, workHoursToday: string}
     */
    protected function getViewData(): array
    {
        $employeeId = (string) Filament::auth()->id();

        return [
            'currentStatus' => WorkHour::getCurrentStatus($employeeId),
            'workHoursToday' => (string) Number::format(WorkHour::calculateWorkedHours($employeeId), maxPrecision: 2, locale: app()->getLocale()),
        ];
    }

    /**
     * Header widgets.
     */
    protected function getHeaderWidgets(): array
    {
        return [
            TimeClockWidget::class,
        ];
    }

    /**
     * Footer widgets.
     */
    protected function getFooterWidgets(): array
    {
        return [
            WorkHoursBoardWidget::class,
        ];
    }
}
