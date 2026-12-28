<?php

declare(strict_types=1);

use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User;
use Illuminate\Support\Facades\Gate;
use Modules\Xot\Filament\Traits\HasXotTable;
use Modules\Xot\Tests\Fixtures\Models\Probe;
use Modules\Xot\Tests\TestCase;

uses(TestCase::class);

/*
 * Audit #449: la cancellazione multipla segue la regola di Filament per quella singola (senza policy o senza metodo `delete` vale
 * l'accesso alla lista), altrimenti dove la policy non ha `delete` era negata anche al super-admin.
 */
it('allows or denies each record of a bulk delete like the single delete', function (?object $policy, bool $allowed): void {
    if ($policy !== null) {
        app()->instance($policy::class, $policy);
        Gate::policy(Probe::class, $policy::class);
    }
    $this->actingAs(new class() extends User {});
    $table = new class()
    {
        use HasXotTable;

        public function getTableColumns(): array
        {
            return [];
        }
    };

    expect(($table::bulkDeleteRecordAuthorization())(new Probe()))->toBe($allowed);
})->with([
    'no policy' => [null, true],
    'policy without delete' => [new class() {}, true],
    'policy that allows' => [new class()
    {
        public function delete(object $user, Model $record): bool
        {
            return true;
        }
    }, true],
    'policy that denies' => [new class()
    {
        public function delete(object $user, Model $record): bool
        {
            return false;
        }
    }, false],
]);
