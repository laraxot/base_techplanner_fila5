{{--
    Componente del tema attivo per la richiesta di reset password.
    La pagina Folio vive nel modulo User, mentre il guscio e la resa appartengono al tema.
    Il nome del componente è il contratto condiviso con User::pages/auth/password/reset.
--}}
<x-auth.shell
    :heading="__('user::password_recovery.title')"
    :intro="__('user::password_recovery.intro')"
    heading-id="auth-password-reset-heading"
>
    @livewire(\Modules\User\Filament\Widgets\Auth\ForgotPasswordWidget::class)

    <x-slot:links>
        <p>
            <a href="{{ route('login') }}" class="font-medium text-primary-700 underline decoration-2 underline-offset-2 hover:text-primary-900 focus:outline-none focus:ring-2 focus:ring-primary-700 focus:ring-offset-2">
                {{ __('user::password_recovery.back_to_login') }}
            </a>
        </p>
    </x-slot:links>
</x-auth.shell>
