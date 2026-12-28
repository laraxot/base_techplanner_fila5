@props(['title' => null])
<x-pub_theme::layout :title="$title">
    {{ $slot }}
</x-pub_theme::layout>
