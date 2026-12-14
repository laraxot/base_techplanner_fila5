@props([
    'visible_from' => '',
    'visible_until' => '',
    'flakes' => 24,
    'stop_label' => '',
    'start_label' => '',
])

{{-- Neve leggera su tutto il sito nel periodo delle feste (story Themes/Two 0021). Compare solo fra visible_from e visible_until
     (date AAAA-MM-GG, ora italiana) e poi sparisce da sola.
     Regole perché non dia fastidio:
     - pochi fiocchi piccoli e semitrasparenti, la metà su mobile; non catturano clic né tocchi (pointer-events: none) e
       sono nascosti ai lettori di schermo (aria-hidden);
     - con prefers-reduced-motion non c'è neve;
     - pulsante «Ferma la neve» sempre disponibile (WCAG 2.2.2: un movimento automatico che dura più di 5 secondi si deve
       poter fermare); la scelta resta in localStorage `seasonal:snow` (tecnica, dichiarata nella cookie policy);
     - solo transform e opacity animati: lavora il compositore, nessun ricalcolo del layout, nessun salto di pagina.
     Posizioni pseudo-casuali ma fisse (crc32 dell'indice): l'HTML è identico a ogni richiesta.
     Stile inline: il blocco sta nella sezione footer, che può arrivare dopo lo stack degli stili dell'head. --}}
@php
    $today = now('Europe/Rome')->toDateString();
    $isVisible = ($visible_from === '' || $today >= $visible_from) && ($visible_until === '' || $today <= $visible_until);
    $count = max(0, min(40, (int) $flakes));
    $flakeStyles = [];
    for ($i = 0; $i < $count; $i++) {
        $seed = crc32('seasonal-snow-'.$i);
        $flakeStyles[] = sprintf(
            '--x:%d%%;--size:%dpx;--duration:%ds;--delay:-%ds;--drift:%dpx;--alpha:%.2f',
            $seed % 100,
            3 + ($seed >> 7) % 5,
            14 + ($seed >> 11) % 12,
            ($seed >> 15) % 26,
            (int) (($seed >> 19) % 81) - 40,
            0.45 + (($seed >> 23) % 35) / 100,
        );
    }
@endphp

@if($isVisible && $count > 0 && $stop_label !== '' && $start_label !== '')
    @once
        <style>
            .seasonal-snow { position: fixed; inset: 0; z-index: 40; pointer-events: none; overflow: hidden; }
            .seasonal-snow__flake { position: absolute; top: -2vh; left: var(--x); width: var(--size); height: var(--size); border-radius: 50%;
                background: #eaf4ff; box-shadow: 0 0 3px rgba(30, 90, 150, .45); opacity: var(--alpha); will-change: transform;
                animation: seasonal-snow-fall var(--duration) linear var(--delay) infinite; }
            @keyframes seasonal-snow-fall { from { transform: translate3d(0, -2vh, 0); } to { transform: translate3d(var(--drift), 104vh, 0); } }
            .seasonal-snow-toggle { position: fixed; left: 1rem; bottom: 1rem; z-index: 41; min-height: 2.75rem; padding: .5rem .9rem; border-radius: 999px;
                border: 1px solid rgba(255, 255, 255, .6); background: rgba(15, 43, 70, .85); color: #fff; font-size: .8125rem; line-height: 1.2; cursor: pointer; }
            .seasonal-snow-toggle:hover { background: #0f2b46; }
            .seasonal-snow-toggle:focus-visible { outline: 3px solid #e6c27a; outline-offset: 2px; }
            html.seasonal-snow-off .seasonal-snow { display: none; }
            @media (max-width: 767px) { .seasonal-snow__flake:nth-child(2n) { display: none; } }
            @media (prefers-reduced-motion: reduce) { .seasonal-snow, .seasonal-snow-toggle { display: none; } }
            @media print { .seasonal-snow, .seasonal-snow-toggle { display: none; } }
        </style>
        <div class="seasonal-snow" aria-hidden="true">
            @foreach($flakeStyles as $style)
                <span class="seasonal-snow__flake" style="{{ $style }}"></span>
            @endforeach
        </div>
        <button type="button" class="seasonal-snow-toggle"
                data-stop-label="❄ {{ $stop_label }}" data-start-label="❄ {{ $start_label }}">❄ {{ $stop_label }}</button>
        <script>
            (() => {
                const root = document.documentElement;
                const button = document.currentScript.previousElementSibling;
                const read = () => { try { return localStorage.getItem('seasonal:snow'); } catch (e) { return null; } };
                const apply = (off) => {
                    root.classList.toggle('seasonal-snow-off', off);
                    button.textContent = off ? button.dataset.startLabel : button.dataset.stopLabel;
                };
                apply(read() === 'off');
                button.addEventListener('click', () => {
                    const off = !root.classList.contains('seasonal-snow-off');
                    try { off ? localStorage.setItem('seasonal:snow', 'off') : localStorage.removeItem('seasonal:snow'); } catch (e) {}
                    apply(off);
                });
            })();
        </script>
    @endonce
@endif
