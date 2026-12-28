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

/*
 * Audit #449: la pagina rispondeva 500. La vista usava `$currentStatus`, `$workHoursToday` e `$this->table`, che nessuno le dava.
 */
it('dà alla vista stato e ore di oggi, con un testo per ogni stato', function (): void {
    app()->setLocale('it');
    $data = (fn (): array => $this->getViewData())->call(new WorkHoursPage());

    expect($data)->toBe(['currentStatus' => 'not_clocked_in', 'workHoursToday' => '0']);
    foreach (['not_clocked_in', 'clocked_in', 'on_break', 'clocked_out'] as $status) {
        expect(__('employee::work_hours.page.current_status.values.'.$status))->not->toContain('employee::');
    }
});
