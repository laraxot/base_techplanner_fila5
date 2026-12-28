@props(['title' => null])
{{-- Layout applicativo Elephas: stesso guscio del front office (header/footer tema).
     Richiesto da pagine modulo (auth Volt, Cms) che usano <x-layouts.app>:
     senza, vince il layout UI con manifest Vite base assente (500 verificato G8). --}}
<x-pub_theme::layout :title="$title">
    {{ $slot }}
</x-pub_theme::layout>
