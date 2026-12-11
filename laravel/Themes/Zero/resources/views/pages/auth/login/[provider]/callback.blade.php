<?php

declare(strict_types=1);

use Livewire\Volt\Component;
use Modules\User\Actions\Socialite\ProcessCallbackAction;

use function Laravel\Folio\name;

name('oauth.callback');

/*
 * Ritorno dall'SSO (module_quaeris_fila5#122, REQ-03 della gara Viveracqua).
 * Stessa pagina del tema Sixteen: la logica sta in ProcessCallbackAction del modulo User,
 * la pagina e' solo l'ingresso. I provider sono gli stessi ammessi da `oauth.redirect`
 * (Modules/User/routes/socialite.php): un provider inventato e' un 404.
 */
new class extends Component {
    public function mount(string $provider): void
    {
        if (! in_array($provider, ['google', 'microsoft', 'github', 'auth0'], true)) {
            abort(404);
        }

        $lang = request()->route('lang');
        $response = app(ProcessCallbackAction::class)->execute(
            is_string($lang) ? $lang : (string) app()->getLocale(),
            $provider,
        );

        $this->redirect($response->getTargetUrl());
    }
};
?>

{{-- Pagina di solo redirect: la politica OAuth e' del modulo User, il tema ospita la rotta. --}}
@volt('auth.login.oauth-callback')
    <div aria-hidden="true"></div>
@endvolt
