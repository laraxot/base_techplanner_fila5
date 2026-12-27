<?php

declare(strict_types=1);

use Illuminate\Database\Eloquent\Model;
use Modules\User\Database\Factories\UserFactory;
use Modules\User\Models\Role;
use Modules\User\Models\User;
use Modules\User\Tests\TestCase;
use Modules\Xot\Actions\ListMainModuleCandidatesAction;
use Modules\Xot\Contracts\UserContract;
use Modules\Xot\Filament\Pages\MainDashboard;
use Modules\Xot\Filament\Widgets\ModulesOverviewWidget;
use PHPUnit\Framework\Assert;

uses(TestCase::class);

/*
 * BO-11 (audit UI/UX back office, issue #447): il super-admin che apriva /admin finiva sulla home pubblica, perché
 * MainDashboard, la navigazione dei moduli e ModulesOverviewWidget contavano solo i ruoli `<modulo>::admin`, mentre
 * canAccessPanel() lascia entrare il super-admin in ogni pannello. La regola ora sta in un punto solo.
 */

function administrableModulesUser(string ...$roles): UserContract&Model
{
    $user = User::query()->forceCreate(UserFactory::new()->makeOne()->getAttributes());
    foreach ($roles as $role) {
        Role::findOrCreate($role, 'web');
        $user->assignRole($role);
    }

    return $user;
}

it('lets the super-admin administer every module panel without module roles', function (): void {
    $user = administrableModulesUser(Role::SUPER_ADMIN);
    $withPanel = app(ListMainModuleCandidatesAction::class)->execute();
    Assert::assertNotEmpty($withPanel);

    $administrable = $user->getAdministrableModules();

    Assert::assertSame([], $user->getModules(), 'getModules() resta la lista dei ruoli assegnati.');
    Assert::assertEqualsCanonicalizing(
        array_map(strtolower(...), array_keys($withPanel)),
        array_keys($administrable),
        'Chiavi in minuscolo, come getModules() (Module::getOrdered()).',
    );
    foreach (array_keys($withPanel) as $module) {
        Assert::assertTrue($user->canAdministerModule($module));
    }
});

it('gives a module admin only the modules of his roles', function (): void {
    $user = administrableModulesUser('techplanner::admin');

    Assert::assertTrue($user->canAdministerModule('TechPlanner'));
    Assert::assertTrue($user->canAdministerModule('techplanner'));
    Assert::assertFalse($user->canAdministerModule('User'));
    Assert::assertSame(['techplanner'], array_keys($user->getAdministrableModules()));
    Assert::assertSame(array_keys($user->getModules()), array_keys($user->getAdministrableModules()));
});

it('gives a user without roles no module panel', function (): void {
    $user = administrableModulesUser();

    Assert::assertFalse($user->canAdministerModule('TechPlanner'));
    Assert::assertSame([], $user->getAdministrableModules());
});

it('shows the module cards to the super-admin on the main dashboard', function (): void {
    $user = administrableModulesUser(Role::SUPER_ADMIN);
    $this->actingAs($user);

    Assert::assertContains(ModulesOverviewWidget::class, (new MainDashboard())->getWidgets());

    $names = array_column((new ModulesOverviewWidget())->getModules(), 'name');
    Assert::assertContains('TechPlanner', $names);
    Assert::assertContains('User', $names);
});
