@props([
    'title' => '',
    'text' => '',
    'image' => '',
    'image_alt' => '',
    'calendar_url' => '',
    'calendar_label' => '',
    'contact_label' => '',
    'contact_url' => '',
    'visible_from' => '',
    'visible_until' => '',
])

{{-- Avviso stagionale (feste, chiusure): compare solo fra visible_from e visible_until (date AAAA-MM-GG, ora italiana) e poi sparisce
     da solo, senza che nessuno debba ricordarsi di toglierlo. Immagine con dimensioni dichiarate (niente salti di layout); l'SVG
     della mascotte ferma la sua neve con prefers-reduced-motion.
     Stile tutto in CSS locale: il CSS compilato del tema contiene solo le classi Tailwind già usate al momento della build,
     e un blocco nuovo non può contare su colori arbitrari o varianti responsive che nessun altro usa. --}}
@php
    $today = now('Europe/Rome')->toDateString();
    $isVisible = ($visible_from === '' || $today >= $visible_from) && ($visible_until === '' || $today <= $visible_until);
@endphp

@if($isVisible && $title !== '')
    @once
        @push('styles')
            <style>
                .seasonal-notice { background: #0f2b46; color: #fff; }
                .seasonal-notice__inner { max-width: 72rem; margin: 0 auto; padding: 2.5rem 1rem; display: flex; flex-direction: column; align-items: center; gap: 1.5rem; text-align: center; }
                .seasonal-notice__image { width: 100%; max-width: 20rem; height: auto; border-radius: .75rem; flex-shrink: 0; }
                .seasonal-notice__title { color: #e6c27a; font-size: 1.5rem; line-height: 1.25; font-weight: 700; margin: 0; }
                .seasonal-notice__text { margin: .75rem 0 0; font-size: 1.125rem; line-height: 1.6; color: #f3f4f6; }
                .seasonal-notice__actions { margin-top: 1.5rem; display: flex; flex-wrap: wrap; justify-content: center; gap: .75rem; }
                .seasonal-notice__button { display: inline-flex; align-items: center; min-height: 2.75rem; padding: .625rem 1.25rem; border-radius: .5rem; font-weight: 600; text-decoration: none; transition: background-color .15s; }
                .seasonal-notice__primary { background: #e6c27a; color: #0f2b46; }
                .seasonal-notice__primary:hover { background: #f0d39a; }
                .seasonal-notice__secondary { border: 1px solid rgba(255,255,255,.6); color: #fff; }
                .seasonal-notice__secondary:hover { background: rgba(255,255,255,.1); }
                .seasonal-notice__button:focus-visible { outline: 3px solid #e6c27a; outline-offset: 2px; }
                @media (min-width: 768px) {
                    .seasonal-notice__inner { flex-direction: row; gap: 2.5rem; padding: 2.5rem 1.5rem; text-align: left; }
                    .seasonal-notice__image { max-width: 24rem; }
                    .seasonal-notice__title { font-size: 1.875rem; }
                    .seasonal-notice__actions { justify-content: flex-start; }
                }
            </style>
        @endpush
    @endonce
    <section class="seasonal-notice" aria-labelledby="seasonal-notice-title">
        <div class="seasonal-notice__inner">
            @if($image !== '')
                <img src="{{ $image }}" alt="{{ $image_alt }}" width="600" height="320" class="seasonal-notice__image" loading="lazy" decoding="async">
            @endif
            <div>
                <h2 id="seasonal-notice-title" class="seasonal-notice__title">{{ $title }}</h2>
                @if($text !== '')
                    <p class="seasonal-notice__text">{{ $text }}</p>
                @endif
                <div class="seasonal-notice__actions">
                    @if($calendar_url !== '' && $calendar_label !== '')
                        <a href="{{ $calendar_url }}" download class="seasonal-notice__button seasonal-notice__primary">{{ $calendar_label }}</a>
                    @endif
                    @if($contact_url !== '' && $contact_label !== '')
                        <a href="{{ $contact_url }}" class="seasonal-notice__button seasonal-notice__secondary">{{ $contact_label }}</a>
                    @endif
                </div>
            </div>
        </div>
    </section>
@endif
