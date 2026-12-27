<?php

declare(strict_types=1);

use Filament\Navigation\NavigationItem;
use Illuminate\Support\Facades\Auth;
use Modules\User\Database\Factories\UserFactory;
use Modules\User\Models\Role;
use Modules\User\Models\User;
use Modules\Xot\Actions\Filament\GetModulesNavigationItems;
use Modules\Xot\Tests\TestCase;
use PHPUnit\Framework\Assert;

uses(TestCase::class);

/** @return array<string, bool> nome modulo => voce visibile */
function moduleNavigationVisibility(): array
{
    $visible = [];
    foreach (app(GetModulesNavigationItems::class)->execute() as $item) {
        Assert::assertInstanceOf(NavigationItem::class, $item);
        $label = $item->getLabel();
        Assert::assertIsString($label);
        $visible[$label] = $item->isVisible();
    }

    return $visible;
}

function moduleNavigationUser(?string $role): User
{
    $user = User::query()->forceCreate(UserFactory::new()->makeOne()->getAttributes());
    if ($role !== null) {
        Role::findOrCreate($role, 'web');
        $user->assignRole($role);
    }

    return $user;
}

it('shows every module item to the super-admin', function (): void {
    $this->actingAs(moduleNavigationUser(Role::SUPER_ADMIN));

    $visible = moduleNavigationVisibility();

    Assert::assertNotEmpty($visible);
    Assert::assertNotContains(false, $visible);
})->group('FIL-NAVMOD-INV-2');

it('shows a module admin only his module', function (): void {
    $this->actingAs(moduleNavigationUser('techplanner::admin'));

    Assert::assertSame(['TechPlanner'], array_keys(array_filter(moduleNavigationVisibility())));
})->group('FIL-NAVMOD-INV-2');

it('shows nothing to a guest', function (): void {
    Auth::logout();

    Assert::assertSame([], array_filter(moduleNavigationVisibility()));
})->group('FIL-NAVMOD-INV-2');
