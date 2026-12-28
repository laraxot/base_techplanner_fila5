<?php

declare(strict_types=1);

use Filament\Facades\Filament;
use Illuminate\Support\Facades\Gate;
use Modules\TechPlanner\Models\Control;
use Modules\TechPlanner\Models\Policies\ControlPolicy;
use Modules\TechPlanner\Models\RxControl;
use Modules\TechPlanner\Tests\TestCase;

uses(TestCase::class);

/*
 * Audit #449 (OWASP A01): Filament autorizza tutto quando il modello non ha una policy, quindi una risorsa nuova senza policy
 * apre lettura, modifica e cancellazione a chiunque entri nel pannello.
 */
it('has a policy for the model of every panel resource', function (): void {
    $checked = 0;
    $missing = [];
    foreach (Filament::getPanels() as $panel) {
        foreach ($panel->getResources() as $resource) {
            $checked++;
            $model = $resource::getModel();
            if (! is_string($model) || Gate::getPolicyFor($model) === null) {
                $missing[] = $panel->getId().' '.$resource;
            }
        }
    }

    expect($checked)->toBeGreaterThan(50)
        ->and($missing)->toBe([]);
});

it('protects also the subclasses in which the control rows are hydrated', function (): void {
    expect(Gate::getPolicyFor(Control::class))->toBeInstanceOf(ControlPolicy::class)
        ->and(Gate::getPolicyFor(RxControl::class))->toBeInstanceOf(ControlPolicy::class);
});
