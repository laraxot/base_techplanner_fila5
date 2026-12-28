{{--
    Nuova password nel tema: titolo e testo stanno già nel guscio (components/auth/shell), qui solo il modulo. La logica è del widget
    del modulo User; il nome del file è quello che cerca GetViewByClassAction.
--}}
@push('head')
    {{-- Stili Filament: sul sito pubblico nessun pannello è attivo e non arrivano da soli. --}}
    <link rel="stylesheet" href="{{ asset('css/filament/filament/app.css') }}">
@endpush

<div class="space-y-6">
    <form wire:submit="resetPassword" class="space-y-6">
        {{ $this->form }}

        <x-filament::button type="submit" class="w-full" wire:loading.attr="disabled" wire:target="resetPassword">
            <span wire:loading.remove wire:target="resetPassword">{{ __('user::password_recovery.reset_submit') }}</span>
            <span wire:loading wire:target="resetPassword" role="status">{{ __('user::password_recovery.saving') }}</span>
        </x-filament::button>
    </form>
</div>
