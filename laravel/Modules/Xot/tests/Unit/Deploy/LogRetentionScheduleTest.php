<?php

declare(strict_types=1);

use Illuminate\Console\Scheduling\Event;
use Illuminate\Console\Scheduling\Schedule;
use Modules\Xot\Tests\TestCase;

uses(TestCase::class);

test('i log di accesso e di attivita\' si potano ogni giorno secondo la conservazione configurata', function (): void {
    // module_quaeris_fila5#165: 365 giorni configurati, nessuno che li applicasse.
    $commands = collect(app(Schedule::class)->events())
        ->map(fn (Event $event): string => (string) $event->command);

    expect($commands->contains(fn (string $line): bool => str_contains($line, 'model:prune') && str_contains($line, 'AuthenticationLog')))->toBeTrue()
        ->and($commands->contains(fn (string $line): bool => str_contains($line, 'activitylog:clean')))->toBeTrue()
        ->and(config('user.retention.authentication_log_days', 365))->toBeGreaterThanOrEqual(1)
        ->and(config('activitylog.delete_records_older_than_days'))->toBe(365);
});
