<?php

declare(strict_types=1);

use Modules\User\Filament\Clusters\Appearance\Pages\Background;
use Modules\User\Filament\Pages\SocialiteProviderSettingsPage;
use Modules\User\Filament\Resources\AuthenticationLogResource;
use Modules\User\Filament\Resources\OauthAccessTokenResource;
use Modules\User\Filament\Resources\OauthPersonalAccessClientResource;
use Modules\User\Filament\Resources\SsoProviderResource;
use Modules\User\Filament\Resources\TeamInvitationResource;
use Modules\User\Filament\Resources\TeamUserResource;
use Modules\User\Filament\Resources\TenantUserResource;
use Modules\User\Tests\TestCase;

uses(TestCase::class);

/*
 * BO-13 (audit back office, issue #448): nel pannello User gruppi e voci erano in inglese («Authentication»,
 * «Teams», «Tenants», «Team Invitations», «Personal Access Client», «OAuth Access Tokens» scritto nel codice)
 * e la pagina delle impostazioni social si chiamava «Socialite Provider Settings Page».
 */

beforeEach(function (): void {
    app()->setLocale('it');
});

/**
 * @return array{0: string|null, 1: string|null}
 */
function navigationGroupAndLabel(string $class): array
{
    if (! method_exists($class, 'getNavigationGroup') || ! method_exists($class, 'getNavigationLabel')) {
        throw new RuntimeException("{$class} non ha una voce di menu");
    }
    $group = $class::getNavigationGroup();
    $label = $class::getNavigationLabel();

    return [is_string($group) ? $group : null, is_string($label) ? $label : null];
}

it('raggruppa le voci del pannello User con nomi italiani', function (string $class, string $group, string $label): void {
    expect(navigationGroupAndLabel($class))->toBe([$group, $label]);
})->with([
    'registro accessi' => [AuthenticationLogResource::class, 'Autenticazione', 'Registro accessi'],
    'provider SSO' => [SsoProviderResource::class, 'Autenticazione', 'Provider SSO'],
    'inviti ai team' => [TeamInvitationResource::class, 'Team', 'Inviti ai team'],
    'utenti del team' => [TeamUserResource::class, 'Team', 'Utenti Team'],
    'utenti del tenant' => [TenantUserResource::class, 'Tenant', 'Utenti Tenant'],
    'token OAuth dal file lang' => [OauthAccessTokenResource::class, 'OAuth', 'Token Accesso OAuth'],
    'client di accesso personale' => [OauthPersonalAccessClientResource::class, 'OAuth', 'Client di accesso personale'],
    'impostazioni social' => [SocialiteProviderSettingsPage::class, 'Impostazioni provider socialite', 'Provider social'],
])->group('BO-13');

it('da\' un nome italiano alle pagine dell\'aspetto, invece del nome della classe', function (): void {
    expect(navigationGroupAndLabel(Background::class)[1])->toBe('Sfondo');
})->group('BO-13');
