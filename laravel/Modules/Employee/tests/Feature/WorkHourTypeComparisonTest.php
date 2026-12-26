<?php

declare(strict_types=1);

namespace Modules\Employee\Tests\Feature;

use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Schema;
use Modules\Employee\Enums\WorkHourTypeEnum;
use Modules\Employee\Models\WorkHour;
use Modules\Employee\Tests\TestCase;
use Modules\User\Models\User;
use PHPUnit\Framework\Assert;

uses(TestCase::class);

/*
 * `type` e' castato a WorkHourTypeEnum: i confronti con la stringa `->value` erano sempre falsi,
 * quindi isClockIn() & co. davano false, getNextAction() rispondeva sempre clock_in e il conteggio ore era 0.
 * Gli id utente sono UUID: le funzioni accettano stringhe (con int il dashboard andava in TypeError).
 */

it('recognises each entry type through its helper', function (WorkHourTypeEnum $type, string $helper): void {
    $workHour = new WorkHour(['type' => $type]);

    Assert::assertTrue($workHour->{$helper}());
    foreach (['isClockIn', 'isClockOut', 'isBreakStart', 'isBreakEnd'] as $other) {
        if ($other !== $helper) {
            Assert::assertFalse($workHour->{$other}());
        }
    }
})->with([
    'clock in' => [WorkHourTypeEnum::CLOCK_IN, 'isClockIn'],
    'clock out' => [WorkHourTypeEnum::CLOCK_OUT, 'isClockOut'],
    'break start' => [WorkHourTypeEnum::BREAK_START, 'isBreakStart'],
    'break end' => [WorkHourTypeEnum::BREAK_END, 'isBreakEnd'],
]);

it('follows the clock-in, break, clock-out cycle and counts worked hours', function (): void {
    if (! Schema::hasTable('work_hours')) {
        $this->markTestSkipped('Tabella work_hours assente nel database di test.');
    }

    $employeeId = User::factory()->createOne()->id;
    $day = Carbon::parse('2026-03-02');

    $record = static function (WorkHourTypeEnum $type, string $time) use ($employeeId, $day): void {
        WorkHour::query()->create([
            'employee_id' => $employeeId,
            'type' => $type,
            'timestamp' => $day->copy()->setTimeFromTimeString($time),
        ]);
    };

    Assert::assertSame('not_clocked_in', WorkHour::getCurrentStatus($employeeId, $day));
    Assert::assertSame(WorkHourTypeEnum::CLOCK_IN->value, WorkHour::getNextAction($employeeId, $day));

    $record(WorkHourTypeEnum::CLOCK_IN, '08:00');
    Assert::assertSame('clocked_in', WorkHour::getCurrentStatus($employeeId, $day));
    Assert::assertSame(WorkHourTypeEnum::BREAK_START->value, WorkHour::getNextAction($employeeId, $day));

    $record(WorkHourTypeEnum::BREAK_START, '12:00');
    Assert::assertSame('on_break', WorkHour::getCurrentStatus($employeeId, $day));
    Assert::assertSame(WorkHourTypeEnum::BREAK_END->value, WorkHour::getNextAction($employeeId, $day));

    $record(WorkHourTypeEnum::BREAK_END, '13:00');
    Assert::assertSame(WorkHourTypeEnum::CLOCK_OUT->value, WorkHour::getNextAction($employeeId, $day));

    $record(WorkHourTypeEnum::CLOCK_OUT, '17:30');
    Assert::assertSame('clocked_out', WorkHour::getCurrentStatus($employeeId, $day));
    Assert::assertSame(8.5, WorkHour::calculateWorkedHours($employeeId, $day));
});
