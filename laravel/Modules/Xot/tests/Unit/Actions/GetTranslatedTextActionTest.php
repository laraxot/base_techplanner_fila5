<?php

declare(strict_types=1);

use Modules\Xot\Actions\GetTranslatedTextAction;
use Modules\Xot\Tests\TestCase;

uses(TestCase::class);

/*
 * BO-12, BO-13, BO-17 (audit back office, issue #448): una chiave non tradotta non deve diventare testo
 * dell'interfaccia («Work Hours Page», «absence request.navigation», «create»): l'action dice null e chi chiama
 * ripiega sul default di Filament.
 */

beforeEach(function (): void {
    app()->setLocale('it');
    app('translator')->addLines([
        'work_hours.title' => 'Timbrature',
        'work_hours.navigation.group' => 'Timbrature',
        'work_hours.navigation.icon' => 'work hours.navigation',
        'work_hours.actions.create.label' => 'create',
        'work_hours.actions.edit.label' => '',
        'work_hours.navigation.sort' => 'fix:qualcosa',
        'team_user.navigation.group.name' => 'Team',
        'team_user.navigation.group.description' => 'Utenti associati ai team',
    ], 'it', 'xottestlang');
});

it('restituisce il testo tradotto', function (): void {
    expect(app(GetTranslatedTextAction::class)->execute('xottestlang::work_hours.title'))->toBe('Timbrature');
})->group('BO-12');

it('restituisce null per chiavi mancanti, vuote, fix: e segnaposto', function (string $key): void {
    expect(app(GetTranslatedTextAction::class)->execute($key))->toBeNull();
})->with([
    'mancante' => ['xottestlang::work_hours.navigation.label'],
    'segnaposto di TransFuncTrait' => ['xottestlang::work_hours.navigation.icon'],
    'segmento della chiave (AutoLabelAction)' => ['xottestlang::work_hours.actions.create.label'],
    'vuota' => ['xottestlang::work_hours.actions.edit.label'],
    'fix:' => ['xottestlang::work_hours.navigation.sort'],
])->group('BO-12');

it('di un gruppo prende il primo valore, come trans() delle risorse', function (): void {
    expect(app(GetTranslatedTextAction::class)->execute('xottestlang::team_user.navigation.group'))->toBe('Team');
})->group('BO-13');
