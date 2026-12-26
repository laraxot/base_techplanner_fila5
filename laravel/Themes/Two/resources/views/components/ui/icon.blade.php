@props([
    'name' => null,
    'fallback' => 'heroicon-o-check-circle',
])
{{--
    Icona dei blocchi dal nome blade-icons scritto nel JSON del contenuto (es. "heroicon-o-scale").
    Prima ogni blocco teneva una sua lista o una catena di str_contains e ripiegava sul fulmine: nomi validi
    (wrench-screwdriver, clipboard-document, shield-exclamation, ...) diventavano tutti lo stesso fulmine.
    Nome sconosciuto -> icona neutra `fallback`; l'icona e' decorativa (il titolo del blocco porta il significato).
--}}
@php
    $iconClass = (string) $attributes->get('class', '');
    $iconSvg = null;
    if (is_string($name) && $name !== '') {
        try {
            $iconSvg = svg($name, $iconClass, ['aria-hidden' => 'true']);
        } catch (\BladeUI\Icons\Exceptions\SvgNotFound) {
            $iconSvg = null;
        }
    }
@endphp
{{ $iconSvg ?? svg($fallback, $iconClass, ['aria-hidden' => 'true']) }}
