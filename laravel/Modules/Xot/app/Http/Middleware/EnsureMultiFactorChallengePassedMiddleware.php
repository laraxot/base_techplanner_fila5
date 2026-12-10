<?php

declare(strict_types=1);

namespace Modules\Xot\Http\Middleware;

use Closure;
use Filament\Facades\Filament;
use Filament\Notifications\Notification;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Chi ha attivato il secondo fattore entra nei pannelli solo dopo aver inserito il codice.
 *
 * Filament chiede il codice solo nella sua pagina di login: una sessione aperta da un altro ingresso
 * (login del sito, widget, «ricordami») arrivava nei pannelli senza codice (festionali/base_restaurant_fila5#106).
 * Il login dei pannelli (`XotBaseLogin`) segna la sessione con {@see self::markSessionAsVerified()}; qui una
 * sessione non segnata di un utente con MFA attiva viene chiusa e rimandata al login del pannello, che chiede il codice.
 *
 * Chi non ha MFA attiva viene segnato e passa: se la attiva dal profilo, nella stessa sessione, non viene
 * buttato fuori (ha appena dimostrato di avere l'app). Senza provider sul pannello (modalita' `disabled`)
 * non c'e' niente da chiedere.
 *
 * @see Modules/Xot/docs/adr/0049-mfa-challenge-on-every-panel-entry.md
 */
class EnsureMultiFactorChallengePassedMiddleware
{
    public const string SESSION_KEY = 'xot.multi_factor_verified_user';

    /** @param  Closure(Request): Response  $next */
    public function handle(Request $request, Closure $next): Response
    {
        $user = Filament::auth()->user();

        if (! $user instanceof Authenticatable || $this->isVerified($request, $user)) {
            return $next($request);
        }

        if (! $this->hasMultiFactorEnabled($user)) {
            self::markSessionAsVerified($user);

            return $next($request);
        }

        Filament::auth()->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        Notification::make()
            ->title(__('xot::auth.multi_factor.challenge_required'))
            ->warning()
            ->send();

        throw new AuthenticationException(redirectTo: $this->loginUrl());
    }

    public static function markSessionAsVerified(Authenticatable $user): void
    {
        session()->put(self::SESSION_KEY, Filament::getUserScopedAuthIdentifier($user));
    }

    private function isVerified(Request $request, Authenticatable $user): bool
    {
        $verified = $request->session()->get(self::SESSION_KEY);

        return \is_string($verified) && hash_equals($verified, Filament::getUserScopedAuthIdentifier($user));
    }

    private function hasMultiFactorEnabled(Authenticatable $user): bool
    {
        foreach (Filament::getMultiFactorAuthenticationProviders() as $provider) {
            if ($provider->isEnabled($user)) {
                return true;
            }
        }

        return false;
    }

    /** Il pannello principale senza login proprio (c'e' il Cms) rimanda al login del pannello predefinito. */
    private function loginUrl(): ?string
    {
        return Filament::getLoginUrl() ?? Filament::getDefaultPanel()->getLoginUrl();
    }
}
