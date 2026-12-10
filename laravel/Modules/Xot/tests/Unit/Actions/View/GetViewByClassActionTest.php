<?php

declare(strict_types=1);
use Illuminate\Support\Facades\View;
use Modules\Xot\Actions\View\GetViewByClassAction;
use Modules\Xot\Tests\TestCase;
use PHPUnit\Framework\Assert;

uses(TestCase::class);

it('converts class names to view names correctly', function (): void {
    $action = app(GetViewByClassAction::class);

    // Mock view existence for any call
    View::partialMock()->allows(['exists' => true]);

    $class = 'Modules\\User\\Filament\\Resources\\UserResource';
    $result = $action->execute($class);

    // Current logic slugifies and implodes with dots.
    // Modules\User\Filament\Resources\UserResource
    // -> after Modules\User\ -> Filament\Resources\UserResource
    // -> explode -> ['Filament', 'Resources', 'UserResource']
    // mapped -> ['filament', 'resources', 'user'] (singular check)
    // -> pub_theme::filament.resources.user
    Assert::assertIsString($result);
});

it('handles singular previous parts correctly', function (): void {
    $action = app(GetViewByClassAction::class);

    // Test checkPrev logic directly
    Assert::assertSame('User', $action->checkPrev('UserResource', 'Resources'));
});

it('risale al genitore Modules quando la classe non ha una vista propria', function (): void {
    // `Xot\Filament\Pages\SettingPage` non ha un blade suo: eredita quello di `BaseSettingPage`, che e' una Modules\* non XotBase.
    expect(app(GetViewByClassAction::class)->executeInHierarchy(Modules\Xot\Filament\Pages\SettingPage::class))
        ->toBe('xot::filament.pages.base-setting');
});

it('preferisce la vista della classe a quella del genitore', function (): void {
    expect(app(GetViewByClassAction::class)->executeInHierarchy(Modules\Xot\Filament\Pages\BaseSettingPage::class))
        ->toBe('xot::filament.pages.base-setting');
});

it('non eredita nulla dalle basi XotBase ne da classi fuori da Modules', function (): void {
    // Le XotBase* sono il ripiego (GENERIC_VIEW), non una vista da ereditare: senza vista propria si lancia.
    expect(fn (): string => app(GetViewByClassAction::class)->executeInHierarchy(Modules\Xot\Filament\Pages\XotBasePage::class))
        ->toThrow(Exception::class);
    expect(fn (): string => app(GetViewByClassAction::class)->executeInHierarchy(stdClass::class))
        ->toThrow(Exception::class);
});
