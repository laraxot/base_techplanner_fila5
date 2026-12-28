@props(['title' => null])
<x-pub_theme::layout :title="$title">
    @isset($beforeMain){!! $beforeMain !!}@endisset
    {{ $slot }}
    @isset($afterMain){!! $afterMain !!}@endisset
</x-pub_theme::layout>
