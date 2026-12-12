"""Icone a tema per i layout v6/v7 (radioprotezione, elettromedicali, quiz), stesso stile 48×48 a tratto 2,5.
Uso: python3 gen_topic_icons.py <cartella icons>; poi ./export-png.sh <cartella icons> <nomi...> per i PNG 2×.
"""
import pathlib, sys
OUT = pathlib.Path(sys.argv[1])
B, R, G, Y = '#0071b0', '#c22735', '#1f8a5b', '#d99a1e'
S = 'fill="none" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"'
ICONS = {
    # RX spento: tasto di accensione
    'power': f'<path d="M17 13a15 15 0 1 0 14 0" stroke="{B}" {S}/><path d="M24 7v15" stroke="{R}" {S}/>',
    # camice piombato con collare tiroideo
    'apron': f'<path d="M15 9h18l-2 6 6 4-2 22H13l-2-22 6-4z" stroke="{B}" {S}/><path d="M17 15c4 3 10 3 14 0" stroke="{B}" {S}/><rect x="27" y="22" width="5" height="7" rx="1" stroke="{Y}" {S}/>',
    # dosimetro personale con trifoglio
    'dosimeter': f'<rect x="12" y="10" width="24" height="31" rx="4" stroke="{B}" {S}/><path d="M20 6h8v5h-8z" stroke="{B}" {S}/>'
                 f'<circle cx="24" cy="26" r="2" fill="{Y}"/><path d="M24 26l-4.5-7.8a9 9 0 0 1 9 0zM24 26l9 0a9 9 0 0 1-4.5 7.8zM24 26l-4.5 7.8a9 9 0 0 1-4.5-7.8z" fill="{Y}"/>',
    # scadenzario: calendario con spunta
    'calendar-check': f'<rect x="7" y="10" width="34" height="31" rx="5" stroke="{B}" {S}/><path d="M7 19h34M16 6v8M32 6v8" stroke="{B}" {S}/><path d="M17 30l5 5 9-11" stroke="{G}" {S}/>',
    # quiz
    'question': f'<circle cx="24" cy="24" r="18" stroke="{B}" {S}/><path d="M18.5 19a5.5 5.5 0 1 1 8 4.9c-1.6.8-2.5 2-2.5 3.6V29" stroke="{B}" {S}/><circle cx="24" cy="34.5" r="1.8" fill="{R}"/>',
    # soluzioni
    'bulb': f'<path d="M17 28a11 11 0 1 1 14 0c-1.5 1.3-2 2.6-2 4.5h-10c0-1.9-.5-3.2-2-4.5z" stroke="{B}" {S}/><path d="M19.5 37h9M21 41h6" stroke="{B}" {S}/><path d="M24 4v-1M38 10l1-1M10 10l-1-1" stroke="{Y}" {S}/>',
}
for name, body in ICONS.items():
    (OUT / f'{name}.svg').write_text(f'<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 48 48" width="48" height="48">{body}</svg>')
print(' '.join(ICONS))
