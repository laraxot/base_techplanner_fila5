{{--
    Conferma della password prima di un'azione delicata. Incluso dal frammento Volt di User::pages/auth/password/confirm: il metodo
    `confirm()` e la proprietà `password` sono suoi.
--}}
<x-auth.shell
    :heading="__('user::auth_pages.sections.password_confirm.title')"
    :intro="__('user::auth_pages.sections.password_confirm.description')"
    heading-id="auth-password-confirm-heading"
>
    <form wire:submit="confirm" class="space-y-6">
        <div>
            <label for="auth-password-confirm-field" class="block text-sm font-medium text-gray-900">
                {{ __('user::login.fields.password.label') }}
            </label>
            <input
                id="auth-password-confirm-field"
                type="password"
                wire:model="password"
                required
                autocomplete="current-password"
                @error('password') aria-invalid="true" aria-describedby="auth-password-confirm-error" @enderror
                class="mt-1 block min-h-[44px] w-full rounded-md border border-gray-500 px-3 py-2 text-gray-900 focus:outline-none focus:ring-2 focus:ring-primary-700"
            >
            @error('password')
                <p id="auth-password-confirm-error" role="alert" class="mt-2 text-sm text-red-700">{{ $message }}</p>
            @enderror
        </div>

        <button type="submit" class="flex min-h-[44px] w-full items-center justify-center rounded-md bg-primary-700 px-4 py-2 font-medium text-white hover:bg-primary-800 focus:outline-none focus:ring-2 focus:ring-primary-700 focus:ring-offset-2">
            {{ __('user::auth_pages.password_confirm.submit.label') }}
        </button>
    </form>

    <x-slot:links>
        <p>
            <a href="{{ route('password.request') }}" class="font-medium text-primary-700 underline decoration-2 underline-offset-2 hover:text-primary-900 focus:outline-none focus:ring-2 focus:ring-primary-700 focus:ring-offset-2">
                {{ __('user::password_recovery.title') }}
            </a>
        </p>
    </x-slot:links>
</x-auth.shell>
