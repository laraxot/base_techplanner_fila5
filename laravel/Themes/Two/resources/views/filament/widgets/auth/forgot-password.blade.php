{{--
    Password dimenticata nel tema: titolo e testo stanno già nel guscio (components/auth/shell), qui solo il modulo. La logica è del widget
    del modulo User; il nome del file è quello che cerca GetViewByClassAction.
--}}
@push('head')
    {{-- Stili Filament: sul sito pubblico nessun pannello è attivo e non arrivano da soli. --}}
    <link rel="stylesheet" href="{{ asset('css/filament/filament/app.css') }}">
@endpush

<div class="space-y-6">
    {{-- Stesso esito per un indirizzo registrato e per uno sconosciuto. La regione c’è sempre, vuota, così il testo che vi compare viene letto. --}}
    <div role="status" aria-live="polite">
        @if ($sent)
            <p class="rounded-md bg-green-50 p-4 text-sm font-medium text-green-900">{{ __('user::password_recovery.sent') }}</p>
        @endif
    </div>

    <form wire:submit="sendResetLink" class="space-y-6">
        {{ $this->form }}

        <x-filament::button type="submit" class="w-full" wire:loading.attr="disabled" wire:target="sendResetLink">
            <span wire:loading.remove wire:target="sendResetLink">{{ __('user::password_recovery.submit') }}</span>
            <span wire:loading wire:target="sendResetLink" role="status">{{ __('user::password_recovery.sending') }}</span>
        </x-filament::button>
    </form>
</div>
