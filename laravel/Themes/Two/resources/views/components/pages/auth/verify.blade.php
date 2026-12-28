{{--
    Verifica dell'indirizzo email. Incluso dal frammento Volt di User::pages/auth/verify: il metodo `resend()` è suo.
--}}
<x-auth.shell
    :heading="__('user::auth_pages.sections.verify.title')"
    :intro="__('user::auth_pages.verify.check_email.description')"
    heading-id="auth-verify-heading"
>
    @if (session('resent'))
        <p role="status" class="mb-4 text-sm font-medium text-green-800">
            {{ __('user::auth_pages.verify.resent.message') }}
        </p>
    @endif

    <p class="text-sm text-gray-700">
        {{ __('user::auth_pages.verify.not_received.message') }}
        <button type="button" wire:click="resend" wire:loading.attr="disabled" wire:target="resend" class="font-medium text-primary-700 underline decoration-2 underline-offset-2 hover:text-primary-900 focus:outline-none focus:ring-2 focus:ring-primary-700 focus:ring-offset-2">
            {{ __('user::auth_pages.verify.request_another.label') }}
        </button>.
        <span wire:loading wire:target="resend" role="status">{{ __('user::auth_pages.verify.request_another.sending') }}</span>
    </p>

    <x-slot:links>
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="font-medium text-primary-700 underline decoration-2 underline-offset-2 hover:text-primary-900 focus:outline-none focus:ring-2 focus:ring-primary-700 focus:ring-offset-2">
                {{ __('user::auth_pages.verify.sign_out.label') }}
            </button>
        </form>
    </x-slot:links>
</x-auth.shell>
