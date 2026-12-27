<?php

declare(strict_types=1);

use Modules\Employee\Filament\Pages\WorkHoursPage;
use Modules\Employee\Tests\TestCase;

uses(TestCase::class);

/*
 * BO-12 (audit back office, issue #448): nel pannello Employee la voce di menu era «Work Hours Page» (nome della
 * classe) e un'icona mancante veniva scritta nel file lang come testo «work hours.navigation».
 */

it('mostra la pagina delle timbrature in italiano, con un\'icona vera', function (): void {
    app()->setLocale('it');

    expect(WorkHoursPage::getNavigationLabel())->toBe('Timbrature')
        ->and(WorkHoursPage::getNavigationGroup())->toBe('Timbrature')
        ->and(WorkHoursPage::getNavigationIcon())->toBe('heroicon-o-clock')
        ->and((new WorkHoursPage())->getTitle())->toBe('Timbrature');
})->group('BO-12');
