<?php

declare(strict_types=1);

use Livewire\Livewire;
use Modules\TechPlanner\Tests\TestCase;
use Modules\User\Filament\Widgets\Auth\ForgotPasswordWidget;

use function Safe\file_get_contents;
use function Safe\preg_match_all;

uses(TestCase::class);

/*
 * Audit #449: le pagine di accesso vivono nel modulo User e includono un componente del tema attivo. In Themes/Two ne mancavano
 * tre su quattro: chi apriva il link «nuova password» della mail trovava un errore 500.
 */
it('has in the theme every component that the auth pages of the User module include', function (): void {
    $pages = dirname(__DIR__, 3).'/User/resources/views/pages/auth';
    $included = [];
    foreach (['password/reset', 'password/[token]', 'password/confirm', 'verify'] as $page) {
        $found = [];
        preg_match_all("/@include\\('(pub_theme::[^']+)'/", file_get_contents($pages.'/'.$page.'.blade.php'), $found);
        $included = [...$included, ...$found[1]];
    }

    expect($included)->toHaveCount(4);
    foreach ($included as $view) {
        expect(view()->exists($view))->toBeTrue($view);
    }
});

it('opens the new-password page from the link of the mail, with the scripts its widget needs', function (string $path): void {
    $html = $this->get($path)->assertSuccessful()->getContent();

    expect($html)->toContain('<h1', 'filament/schemas/')
        ->and(substr_count((string) $html, '<section class="gdpr-cookiebar"'))->toBeLessThanOrEqual(1);
})->with([
    'forgotten password' => '/it/auth/password/reset',
    'link of the mail' => '/it/auth/password/un-token?email=persona@example.test',
    'confirm password' => '/it/auth/password/confirm',
]);

it('keeps the reset tokens on a connection the project really has', function (): void {
    $connections = config('database.connections');
    assert(is_array($connections));

    expect(array_keys($connections))->toContain(config('auth.passwords.users.connection') ?? config('database.default'));
    foreach (['local/techplanner', 'localhost', 'net/sottana1'] as $tenant) {
        expect(data_get(require config_path($tenant.'/auth.php'), 'passwords.users.connection'))->toBe('user', $tenant);
    }
});

it('tells the visitor that the request was taken', function (): void {
    Livewire::test(ForgotPasswordWidget::class)
        ->assertDontSee(__('user::password_recovery.sent'))
        ->set('sent', true)
        ->assertSee(__('user::password_recovery.sent'));
});
