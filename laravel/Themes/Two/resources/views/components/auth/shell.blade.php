{{--
    Guscio delle pagine di accesso secondarie: marca, titolo, testo e riquadro. Lo usano password dimenticata, nuova password, conferma
    password e verifica email (pagine Folio del modulo User, che includono `pub_theme::components.pages.auth*`).
    I widget Filament hanno bisogno degli script Filament (`filamentSchema`): il layout li stampa solo qui, non su ogni pagina del sito.
--}}
@props([
    'heading',
    'intro' => '',
    'headingId',
])
@once
    @push('filament-scripts')
        @filamentScripts(withCore: true)
    @endpush
@endonce
<div class="mx-auto w-full max-w-md space-y-8 px-4 py-10">
    <div class="text-center">
        <a href="{{ route('home') }}" class="inline-flex justify-center text-xl font-bold text-primary-800" aria-label="{{ __('pub_theme::header.brand.name') }}">
            {{ __('pub_theme::header.brand.name') }}
        </a>

        <h1 id="{{ $headingId }}" class="mt-6 text-3xl font-extrabold leading-9 text-gray-900">
            {{ $heading }}
        </h1>
        @if ($intro !== '')
            <p class="mt-2 text-sm leading-6 text-gray-700">
                {{ $intro }}
            </p>
        @endif
    </div>

    <div class="rounded-lg bg-white px-4 py-8 shadow sm:px-10">
        <div aria-labelledby="{{ $headingId }}">
            {{ $slot }}
        </div>
    </div>

    @isset($links)
        <div class="space-y-2 text-center text-sm text-gray-700">
            {{ $links }}
        </div>
    @endisset
</div>
