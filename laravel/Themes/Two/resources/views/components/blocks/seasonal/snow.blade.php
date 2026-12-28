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
     - pochi cristalli di neve (SVG a sei bracci, 10-16 px: sotto i 10 px la forma non si legge) semitrasparenti, con un
       contorno blu tenue per vederli anche sul bianco, che ruotano piano; la metà su mobile. L'SVG è un'immagine data-URI
       nel CSS: il browser la rasterizza una volta, nessun nodo SVG nella pagina; non catturano clic né tocchi (pointer-events: none) e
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
            '--x:%d%%;--size:%dpx;--duration:%ds;--delay:-%ds;--drift:%dpx;--alpha:%.2f;--spin:%ddeg',
            $seed % 100,
            10 + ($seed >> 7) % 7,
            14 + ($seed >> 11) % 12,
            ($seed >> 15) % 26,
            (int) (($seed >> 19) % 81) - 40,
            0.55 + (($seed >> 23) % 30) / 100,
            ((($seed >> 27) % 2) === 0 ? 1 : -1) * (90 + ($seed >> 3) % 120),
        );
    }
@endphp

@if($isVisible && $count > 0 && $stop_label !== '' && $start_label !== '')
    @once
        <style>
            .seasonal-snow { position: fixed; inset: 0; z-index: 40; pointer-events: none; overflow: hidden; }
            .seasonal-snow__flake { position: absolute; top: -2vh; left: var(--x); width: var(--size); height: var(--size);
                background: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='-12 -12 24 24'%3E%3Cg fill='none' stroke-linecap='round' stroke-linejoin='round'%3E%3Cg stroke='%231e5a96' stroke-opacity='.5' stroke-width='3.4'%3E%3Cpath transform='rotate(0)' d='M0 0V-10.5M0-7l-2.8-2.6M0-7l2.8-2.6M0-3.6l-2-1.9M0-3.6l2-1.9'/%3E%3Cpath transform='rotate(60)' d='M0 0V-10.5M0-7l-2.8-2.6M0-7l2.8-2.6M0-3.6l-2-1.9M0-3.6l2-1.9'/%3E%3Cpath transform='rotate(120)' d='M0 0V-10.5M0-7l-2.8-2.6M0-7l2.8-2.6M0-3.6l-2-1.9M0-3.6l2-1.9'/%3E%3Cpath transform='rotate(180)' d='M0 0V-10.5M0-7l-2.8-2.6M0-7l2.8-2.6M0-3.6l-2-1.9M0-3.6l2-1.9'/%3E%3Cpath transform='rotate(240)' d='M0 0V-10.5M0-7l-2.8-2.6M0-7l2.8-2.6M0-3.6l-2-1.9M0-3.6l2-1.9'/%3E%3Cpath transform='rotate(300)' d='M0 0V-10.5M0-7l-2.8-2.6M0-7l2.8-2.6M0-3.6l-2-1.9M0-3.6l2-1.9'/%3E%3C/g%3E%3Cg stroke='%23fff' stroke-width='1.6'%3E%3Cpath transform='rotate(0)' d='M0 0V-10.5M0-7l-2.8-2.6M0-7l2.8-2.6M0-3.6l-2-1.9M0-3.6l2-1.9'/%3E%3Cpath transform='rotate(60)' d='M0 0V-10.5M0-7l-2.8-2.6M0-7l2.8-2.6M0-3.6l-2-1.9M0-3.6l2-1.9'/%3E%3Cpath transform='rotate(120)' d='M0 0V-10.5M0-7l-2.8-2.6M0-7l2.8-2.6M0-3.6l-2-1.9M0-3.6l2-1.9'/%3E%3Cpath transform='rotate(180)' d='M0 0V-10.5M0-7l-2.8-2.6M0-7l2.8-2.6M0-3.6l-2-1.9M0-3.6l2-1.9'/%3E%3Cpath transform='rotate(240)' d='M0 0V-10.5M0-7l-2.8-2.6M0-7l2.8-2.6M0-3.6l-2-1.9M0-3.6l2-1.9'/%3E%3Cpath transform='rotate(300)' d='M0 0V-10.5M0-7l-2.8-2.6M0-7l2.8-2.6M0-3.6l-2-1.9M0-3.6l2-1.9'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E") center / contain no-repeat; opacity: var(--alpha); will-change: transform;
                animation: seasonal-snow-fall var(--duration) linear var(--delay) infinite; }
            @keyframes seasonal-snow-fall { from { transform: translate3d(0, -2vh, 0); } to { transform: translate3d(var(--drift), 104vh, 0) rotate(var(--spin)); } }
            .seasonal-snow-toggle { position: fixed; left: 1rem; bottom: 1rem; z-index: 41; min-height: 2.75rem; padding: .5rem .9rem; border-radius: 999px;
                border: 1px solid rgba(255, 255, 255, .6); background: rgba(15, 43, 70, .85); color: #fff; font-size: .8125rem; line-height: 1.2; cursor: pointer; }
            /* Su telefono resta il solo fiocco, 44x44: la scritta copriva il pulsante della hero. Il nome accessibile non cambia. */
            @media (max-width: 767px) {
                .seasonal-snow-toggle { min-width: 2.75rem; padding: .5rem; font-size: 1.125rem; }
                .seasonal-snow-toggle__label { position: absolute; width: 1px; height: 1px; margin: -1px; overflow: hidden; clip-path: inset(50%); white-space: nowrap; }
            }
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
                data-stop-label="{{ $stop_label }}" data-start-label="{{ $start_label }}"><span aria-hidden="true">❄</span> <span class="seasonal-snow-toggle__label">{{ $stop_label }}</span></button>
        <script>
            (() => {
                const root = document.documentElement;
                const button = document.currentScript.previousElementSibling;
                const read = () => { try { return localStorage.getItem('seasonal:snow'); } catch (e) { return null; } };
                const apply = (off) => {
                    root.classList.toggle('seasonal-snow-off', off);
                    button.lastElementChild.textContent = off ? button.dataset.startLabel : button.dataset.stopLabel;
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
