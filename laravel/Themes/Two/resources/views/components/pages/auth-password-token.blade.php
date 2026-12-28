{{--
    Nuova password dal link della mail. Il nome del componente è il contratto condiviso con User::pages/auth/password/[token]:
    senza questo file il link della mail rispondeva 500 (issue #449). `$token` e `$email` arrivano dalla pagina.
--}}
<x-auth.shell
    :heading="__('user::password_recovery.reset_title')"
    :intro="__('user::password_recovery.reset_intro')"
    heading-id="auth-password-token-heading"
>
    @livewire(\Modules\User\Filament\Widgets\Auth\ResetPasswordWidget::class, ['token' => $token, 'email' => $email])

    <x-slot:links>
        <p>
            <a href="{{ route('password.request') }}" class="font-medium text-primary-700 underline decoration-2 underline-offset-2 hover:text-primary-900 focus:outline-none focus:ring-2 focus:ring-primary-700 focus:ring-offset-2">
                {{ __('user::password_recovery.request_new') }}
            </a>
        </p>
        <p>
            <a href="{{ route('login') }}" class="font-medium text-primary-700 underline decoration-2 underline-offset-2 hover:text-primary-900 focus:outline-none focus:ring-2 focus:ring-primary-700 focus:ring-offset-2">
                {{ __('user::password_recovery.back_to_login') }}
            </a>
        </p>
    </x-slot:links>
</x-auth.shell>
