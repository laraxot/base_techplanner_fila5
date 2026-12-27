<?php

declare(strict_types=1);

use Modules\User\Database\Seeders\DemoUserSeeder;
use Modules\User\Models\Role;
use Modules\User\Models\User;
use Modules\User\Tests\TestCase;
use PHPUnit\Framework\Assert;
use Spatie\Permission\PermissionRegistrar;

uses(TestCase::class);

/*
 * BO-05 (audit UI/UX back office, issue #447): su un database senza ruoli il seeder saltava l'assegnazione in silenzio
 * e admin@example.test non entrava in nessun pannello.
 */
it('gives the demo admin the super-admin role even when the role does not exist yet', function (): void {
    Role::query()->where('name', Role::SUPER_ADMIN)->where('guard_name', 'web')->delete();
    app(PermissionRegistrar::class)->forgetCachedPermissions();

    (new DemoUserSeeder())->run();

    $admin = User::query()->where('email', 'admin@example.test')->firstOrFail();
    Assert::assertTrue($admin->hasRole(Role::SUPER_ADMIN));
});

it('is idempotent', function (): void {
    (new DemoUserSeeder())->run();
    (new DemoUserSeeder())->run();

    Assert::assertSame(1, User::query()->where('email', 'admin@example.test')->count());
    Assert::assertSame(1, Role::query()->where('name', Role::SUPER_ADMIN)->where('guard_name', 'web')->count());
});
