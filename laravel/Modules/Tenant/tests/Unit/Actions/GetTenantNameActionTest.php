<?php

declare(strict_types=1);

namespace Modules\Tenant\Tests\Unit\Actions;

use Illuminate\Support\Facades\File;
use Modules\Tenant\Actions\GetTenantNameAction;
use Modules\Tenant\Tests\TestCase;

uses(TestCase::class);

/*
 * Contratto: docs/contracts/get-tenant-name-action.md. Il nome tenant e' la cartella di config/ che corrisponde all'host
 * invertito; senza cartella si ripiega sull'host di app.url e infine su `localhost`. Ogni test crea e toglie solo la
 * propria cartella sotto config/test/.
 */
beforeEach(function (): void {
    $this->tenantSlug = 'myapp'.substr(md5(uniqid('', true)), 0, 8);
    $this->tenantDir = config_path('test/'.$this->tenantSlug);
    File::ensureDirectoryExists($this->tenantDir);
});

afterEach(function (): void {
    File::deleteDirectory($this->tenantDir);
    if (File::isDirectory(config_path('test')) && File::isEmptyDirectory(config_path('test'))) {
        File::deleteDirectory(config_path('test'));
    }
    unset($_SERVER['SERVER_NAME']);
});

test('get tenant name action returns the config folder of the reversed server name', function (): void {
    $_SERVER['SERVER_NAME'] = $this->tenantSlug.'.test';

    expect((new GetTenantNameAction())->execute())->toBe('test/'.$this->tenantSlug);
})->group('TENANT-NAME-INV-2');

test('get tenant name action handles www prefix correctly', function (): void {
    $_SERVER['SERVER_NAME'] = 'www.'.$this->tenantSlug.'.test';

    expect((new GetTenantNameAction())->execute())->toBe('test/'.$this->tenantSlug);
})->group('TENANT-NAME-INV-2');

test('get tenant name action falls back to localhost when no config folder matches', function (): void {
    $_SERVER['SERVER_NAME'] = '127.0.0.1';
    config(['app.url' => 'https://nessun-tenant.invalid']);

    expect((new GetTenantNameAction())->execute())->toBe('localhost');
})->group('TENANT-NAME-INV-1');

test('get tenant name action uses app url config when server name not set', function (): void {
    unset($_SERVER['SERVER_NAME']);
    config(['app.url' => 'https://'.$this->tenantSlug.'.test']);

    expect((new GetTenantNameAction())->execute())->toBe('test/'.$this->tenantSlug);
})->group('TENANT-NAME-INV-5');

test('get tenant name action handles empty app url config', function (): void {
    unset($_SERVER['SERVER_NAME']);
    config(['app.url' => '']);

    expect((new GetTenantNameAction())->execute())->toBe('localhost');
})->group('TENANT-NAME-INV-1');
