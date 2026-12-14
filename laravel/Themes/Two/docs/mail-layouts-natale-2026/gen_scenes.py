"""Scene animate v6 «chiusura» e v7 «raggi X»: elefante ridisegnato da zero (non il v1 riusato).

- elefante parametrico in 3/4 con pose diverse (chiave, indica); le animazioni usano
  transform-box:fill-box, quindi l'elefante si sposta e si scala senza rompere i pivot;
- tutte le durate dividono il loop da 2,4 s (16 fotogrammi da 150 ms nella GIF);
- colori a bande piatte (niente sfumature lunghe): GIF più nitida e leggera.
Uso: python3 gen_scenes.py <cartella christmas-2026>
"""
import pathlib, random, sys

DIR = pathlib.Path(sys.argv[1])
FONT = 'Arial,Helvetica,sans-serif'

BASE_CSS = '''.fb{transform-box:fill-box}
.e-ear{transform-origin:85% 50%;animation:ear 2.4s ease-in-out infinite}
@keyframes ear{0%,100%{transform:scaleX(1)}50%{transform:scaleX(.88)}}
.e-eye{transform-origin:50% 50%;animation:eye 2.4s linear infinite}
@keyframes eye{0%,82%,92%,100%{transform:scaleY(1)}86%,88%{transform:scaleY(.12)}}
.e-flop{transform-origin:100% 20%;animation:flop 2.4s ease-in-out infinite}
@keyframes flop{0%,100%{transform:rotate(-6deg)}50%{transform:rotate(8deg)}}
.e-tail{transform-origin:100% 0%;animation:tail 1.2s ease-in-out infinite}
@keyframes tail{0%,100%{transform:rotate(-12deg)}50%{transform:rotate(14deg)}}
.tw{transform-origin:50% 50%;animation:tw 1.2s ease-in-out infinite}
.tw.d1{animation-delay:-.4s}.tw.d2{animation-delay:-.8s}
@keyframes tw{0%,100%{opacity:.3;transform:scale(.6)}50%{opacity:1;transform:scale(1.15)}}
.bl{animation:bl 1.2s steps(1,end) infinite}.bl.d1{animation-delay:-.6s}
@keyframes bl{0%{opacity:1}50%{opacity:.3}}
.fall{animation:fall 2.4s linear infinite}.fall.near{animation-name:fall2}
@keyframes fall{to{transform:translateY(80px)}}
@keyframes fall2{to{transform:translateY(160px)}}
'''
REDUCED = '@media (prefers-reduced-motion:reduce){*{animation:none!important}}'

def svg(title, desc, css, body):
    return (f'<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 600 320" width="600" height="320" role="img" aria-labelledby="t d">\n'
            f'<title id="t">{title}</title>\n<desc id="d">{desc}</desc>\n<style>\n{BASE_CSS}{css}\n{REDUCED}\n</style>\n{body}\n</svg>\n')

def snow(seed, period, count, rmin, rmax, opacity, cls, x0=0, x1=600):
    """Fiocchi ripetuti ogni `period` px in verticale: traslando di `period` il loop è continuo."""
    rnd = random.Random(seed); dots = []
    for _ in range(count):
        x, y, r = rnd.uniform(x0, x1), rnd.uniform(0, period), rnd.uniform(rmin, rmax)
        for k in range(-1, 320 // period + 1):
            dots.append(f'<circle cx="{x:.1f}" cy="{y + k * period:.1f}" r="{r:.1f}"/>')
    return f'<g class="fall {cls}" fill="#ffffff" opacity="{opacity}">{"".join(dots)}</g>'

def star(x, y, r, cls='', fill='#fff7d6'):
    p = f'M{x} {y-r}L{x+r*.28:.1f} {y-r*.28:.1f}L{x+r} {y}L{x+r*.28:.1f} {y+r*.28:.1f}L{x} {y+r}L{x-r*.28:.1f} {y+r*.28:.1f}L{x-r} {y}L{x-r*.28:.1f} {y-r*.28:.1f}Z'
    return f'<path class="fb tw {cls}" fill="{fill}" d="{p}"/>'

def lights(x0, x1, y, sag, step, colors=('#ff5a5f', '#ffd166', '#5fd38d', '#7cc4f0')):
    wire, bulbs, i, x = [f'M{x0} {y}'], [], 0, x0
    while x < x1:
        nx = min(x + step, x1); wire.append(f'Q{(x + nx) / 2} {y + sag} {nx} {y}')
        cx, cy = (x + nx) / 2, y + sag / 2 + 2
        bulbs.append(f'<g class="bl{" d1" if i % 2 else ""}"><rect x="{cx-2.5:.1f}" y="{cy-3:.1f}" width="5" height="4" rx="1" fill="#24435c"/>'
                     f'<ellipse cx="{cx:.1f}" cy="{cy+5:.1f}" rx="4.5" ry="6.5" fill="{colors[i % len(colors)]}"/>'
                     f'<ellipse cx="{cx-1.4:.1f}" cy="{cy+3:.1f}" rx="1.3" ry="2.2" fill="#ffffff" opacity=".6"/></g>')
        x, i = nx, i + 1
    return f'<path d="{" ".join(wire)}" stroke="#24435c" stroke-width="1.6" fill="none"/>' + ''.join(bulbs)

def elephant(tx, ty, s, pose, apron=False):
    """Elefante in 3/4 rivolto a destra. Coordinate locali: terra a y=232, larghezza ~300."""
    trunk = {
        'key':   'M224 112 C246 126 272 126 300 118',
        'point': 'M224 112 C250 110 266 92 274 66',
    }[pose]
    tip = {'key': (300, 118), 'point': (274, 66)}[pose]
    key = ''
    if pose == 'key':
        key = ('<g class="fb key"><circle cx="304" cy="118" r="7" fill="none" stroke="#ffd166" stroke-width="4"/>'
               '<path d="M311 118 H330 M322 118 v6 M327 118 v5" stroke="#ffd166" stroke-width="4" stroke-linecap="round"/></g>')
    apron_svg = ''
    if apron:
        apron_svg = ('<path d="M128 134 C150 152 200 154 220 138 L214 210 C186 222 152 222 128 212 Z" fill="#3d5a78"/>'
                     '<path d="M136 146 C156 160 196 162 214 150" stroke="#5b7a99" stroke-width="3" fill="none"/>'
                     '<rect x="188" y="166" width="13" height="17" rx="2" fill="#ffd166"/><rect x="192" y="162" width="5" height="6" rx="1" fill="#c9cfd6"/>'
                     '<rect x="190" y="174" width="9" height="2" fill="#8a6420"/>')
    return f'''<g transform="translate({tx} {ty}) scale({s})">
  <ellipse cx="118" cy="234" rx="112" ry="9" fill="#000000" opacity=".12"/>
  <g class="fb e-tail"><path d="M28 140 C14 148 10 166 16 176" stroke="#8597ab" stroke-width="5" fill="none" stroke-linecap="round"/><ellipse cx="16" cy="180" rx="5" ry="7" fill="#5b6b7b"/></g>
  <rect x="38" y="172" width="30" height="58" rx="14" fill="#8597ab"/><rect x="126" y="176" width="28" height="56" rx="13" fill="#8597ab"/>
  <ellipse cx="100" cy="150" rx="80" ry="58" fill="#9fb0c2"/>
  <ellipse cx="96" cy="176" rx="62" ry="28" fill="#b2c0ce"/>
  <path d="M40 120 C60 100 110 94 150 104" stroke="#b9c6d3" stroke-width="6" fill="none" stroke-linecap="round" opacity=".7"/>
  <rect x="64" y="180" width="32" height="52" rx="15" fill="#a8b8c8"/><rect x="150" y="178" width="30" height="54" rx="14" fill="#a8b8c8"/>
  <g fill="#eef2f6"><ellipse cx="72" cy="229" rx="5" ry="3"/><ellipse cx="86" cy="229" rx="5" ry="3"/><ellipse cx="158" cy="229" rx="5" ry="3"/><ellipse cx="171" cy="229" rx="5" ry="3"/></g>
  {apron_svg}
  <circle cx="182" cy="98" r="54" fill="#b4c3d2"/>
  <path d="M150 62 C170 50 200 50 222 66" stroke="#c6d2de" stroke-width="8" fill="none" stroke-linecap="round" opacity=".8"/>
  <path d="{trunk}" stroke="#b4c3d2" stroke-width="22" fill="none" stroke-linecap="round"/>
  <path d="{trunk}" stroke="#93a5b8" stroke-width="22" fill="none" stroke-dasharray="2 10" stroke-dashoffset="-14" opacity=".7"/>
  <circle cx="{tip[0]}" cy="{tip[1]}" r="7" fill="#a3b4c5"/>
  {key}
  <path d="M212 124 q10 10 22 2" stroke="#ffffff" stroke-width="6" fill="none" stroke-linecap="round"/>
  <path d="M196 122 q8 7 16 1" stroke="#33475b" stroke-width="2.5" fill="none" stroke-linecap="round"/>
  <circle cx="210" cy="110" r="8" fill="#f3a9b6" opacity=".75"/>
  <g class="fb e-eye"><ellipse cx="202" cy="90" rx="6.5" ry="8.5" fill="#1e293b"/></g>
  <circle cx="204.5" cy="86.5" r="2.3" fill="#ffffff"/>
  <path d="M192 74 q10 -6 20 -1" stroke="#6f8195" stroke-width="2.6" fill="none" stroke-linecap="round"/>
  <g class="fb e-ear"><ellipse cx="146" cy="104" rx="38" ry="48" fill="#93a5b8"/><ellipse cx="150" cy="108" rx="26" ry="34" fill="#f2c4cd"/><path d="M128 84 C138 70 158 70 168 82" stroke="#a9b9c9" stroke-width="3" fill="none"/></g>
  <path d="M140 140 C166 160 206 160 228 142 L232 158 C206 178 162 176 134 156 Z" fill="#1f8a5b"/>
  <path d="M150 152 l8 4 M170 160 l8 2 M192 161 l8 0 M212 155 l8 -3" stroke="#ffffff" stroke-width="4" stroke-linecap="round"/>
  <path d="M196 164 L212 204 L196 208 L186 168 Z" fill="#1a7a50"/>
  <path d="M198 200 l2 9 M204 198 l3 9 M209 196 l3 8" stroke="#1a7a50" stroke-width="3" stroke-linecap="round"/>
  <path d="M199 196 l12 -3" stroke="#ffffff" stroke-width="3.5" stroke-linecap="round"/>
  <path d="M144 70 C150 28 206 16 226 62 Z" fill="#d6303f"/>
  <path d="M160 60 C166 38 190 30 204 36" stroke="#e8505d" stroke-width="5" fill="none" stroke-linecap="round"/>
  <g class="fb e-flop"><path d="M190 30 C166 18 132 22 114 48 L127 55 C138 40 162 36 184 46 Z" fill="#b51b2a"/><circle cx="116" cy="56" r="11" fill="#ffffff"/><circle cx="112" cy="52" r="4" fill="#eef2f6"/></g>
  <path d="M140 72 Q182 44 230 64" stroke="#ffffff" stroke-width="15" fill="none" stroke-linecap="round"/>
  <path d="M146 66 Q182 48 222 58" stroke="#e6ecf2" stroke-width="3" fill="none" stroke-dasharray="1 6" stroke-linecap="round"/>
</g>'''

# ------------------------------------------------------------------ v6: chiudiamo lo studio
v6_css = '''.key{transform-origin:0% 50%;animation:key 2.4s ease-in-out infinite}
@keyframes key{0%,30%{transform:rotate(0)}45%,70%{transform:rotate(-28deg)}85%,100%{transform:rotate(0)}}
.sign{transform-origin:50% 0%;animation:sign 2.4s ease-in-out infinite}
@keyframes sign{0%,100%{transform:rotate(-5deg)}50%{transform:rotate(5deg)}}
.warm{animation:warm 1.2s ease-in-out infinite}
@keyframes warm{0%,100%{opacity:.85}50%{opacity:1}}'''
sky = ''.join(f'<rect y="{y}" width="600" height="{h}" fill="{c}"/>' for y, h, c in
              [(0, 70, '#0a2f52'), (70, 60, '#0c3a63'), (130, 60, '#104775'), (190, 130, '#155489')])
v6_body = f'''{sky}
<circle cx="70" cy="56" r="24" fill="#fff4d6"/><circle cx="80" cy="50" r="22" fill="#0a2f52"/>
{star(150, 34, 6)}{star(240, 22, 4, 'd1')}{star(300, 60, 5, 'd2')}{star(30, 120, 4, 'd1')}{star(200, 92, 3, 'd2')}
<!-- Mogliano: campanile e tetti -->
<g fill="#0b3357"><rect x="96" y="96" width="30" height="150"/><path d="M92 98 L111 56 L130 98Z"/><rect x="0" y="206" width="70" height="60"/><path d="M-4 208 L34 184 L74 208Z"/><rect x="132" y="196" width="80" height="70"/><path d="M128 198 L172 170 L216 198Z"/></g>
<g fill="#ffd166" opacity=".85"><rect x="104" y="112" width="5" height="10" rx="2"/><rect x="114" y="112" width="5" height="10" rx="2"/><rect x="18" y="222" width="8" height="10"/><rect x="150" y="214" width="8" height="10"/><rect x="178" y="214" width="8" height="10"/></g>
<path d="M92 98 L111 56 L130 98" stroke="#ffffff" stroke-width="3" fill="none" opacity=".7"/>
{snow(11, 80, 22, 1.1, 2.0, .55, '')}
<!-- facciata dello studio -->
<rect x="330" y="78" width="280" height="212" fill="#efe3cf"/>
<rect x="330" y="78" width="280" height="14" fill="#9a3b2b"/>
<path d="M322 80 C360 66 400 74 440 70 S540 64 612 72 V84 H322Z" fill="#ffffff"/>
{lights(334, 600, 96, 16, 38)}
<rect x="352" y="146" width="92" height="144" rx="4" fill="#ffffff"/>
<rect x="358" y="152" width="80" height="138" rx="3" fill="#1d4d3a"/>
<rect x="366" y="160" width="28" height="56" rx="2" fill="#24604a"/><rect x="402" y="160" width="28" height="56" rx="2" fill="#24604a"/>
<rect x="366" y="224" width="28" height="58" rx="2" fill="#24604a"/><rect x="402" y="224" width="28" height="58" rx="2" fill="#24604a"/>
<rect x="356" y="170" width="12" height="22" rx="3" fill="#c9a24a"/><circle cx="362" cy="177" r="2.4" fill="#1d4d3a"/><rect x="361" y="178" width="2" height="6" fill="#1d4d3a"/>
<circle cx="398" cy="140" r="17" fill="none" stroke="#1f8a5b" stroke-width="9"/>
<g fill="#d6303f"><circle cx="385" cy="133" r="3"/><circle cx="410" cy="134" r="3"/><circle cx="404" cy="153" r="3"/><circle cx="388" cy="151" r="3"/></g>
<path d="M398 157 l-8 9 l8 -4 l8 4z" fill="#d6303f"/>
<g class="fb sign"><path d="M398 190 L372 206 M398 190 L424 206" stroke="#c9a24a" stroke-width="2"/><circle cx="398" cy="190" r="2.6" fill="#c9a24a"/>
  <rect x="362" y="204" width="72" height="42" rx="6" fill="#ffffff"/><rect x="362" y="204" width="72" height="7" rx="3" fill="#d6303f"/>
  <text x="398" y="229" text-anchor="middle" font-family="{FONT}" font-size="14" font-weight="bold" fill="#0f2b46">CHIUSO</text>
  <text x="398" y="241" text-anchor="middle" font-family="{FONT}" font-size="8" fill="#b51b2a">fino al 7 gennaio</text></g>
<rect x="458" y="160" width="58" height="18" rx="2" fill="#c9a24a"/><text x="487" y="173" text-anchor="middle" font-family="{FONT}" font-size="8" font-weight="bold" fill="#3b2a10">SOTTANA</text>
<rect x="528" y="132" width="68" height="96" rx="3" fill="#ffffff"/>
<g class="warm"><rect x="534" y="138" width="27" height="40" fill="#ffd98a"/><rect x="565" y="138" width="25" height="40" fill="#ffd98a"/><rect x="534" y="182" width="27" height="40" fill="#ffcf6b"/><rect x="565" y="182" width="25" height="40" fill="#ffcf6b"/></g>
<path d="M548 222 L562 190 L576 222Z" fill="#1f6b48"/>{star(562, 188, 5, '', '#ffd166')}
<rect x="524" y="226" width="76" height="8" rx="2" fill="#ffffff"/>
<!-- neve a terra e impronte -->
<path d="M0 278 C120 270 260 282 360 284 S520 276 600 282 V320 H0Z" fill="#ffffff"/>
<path d="M0 300 C140 292 300 306 600 298 V320 H0Z" fill="#e3eef7"/>
<g fill="#c9dcea"><ellipse cx="14" cy="304" rx="7" ry="3"/><ellipse cx="34" cy="296" rx="7" ry="3"/><ellipse cx="56" cy="306" rx="7" ry="3"/><ellipse cx="78" cy="297" rx="7" ry="3"/></g>
{elephant(64, 60, .95, 'key')}
{snow(23, 160, 14, 2.2, 3.6, .9, 'near')}'''
(DIR / 'elephant-santa-chiusura.svg').write_text(svg(
    "L'elefante di Sottana Service chiude lo studio per le feste",
    "Sera d'inverno a Mogliano Veneto, con il campanile e la neve. L'elefantino con il cappello da Babbo Natale gira la chiave nella porta dello studio; sulla porta una corona e il cartello «Chiuso fino al 7 gennaio».",
    v6_css, v6_body))

# v8 «ferie»: la stessa sera, con il cartello delle date di ferie confermate da Marco il 14/12/2026
# (chiuso fino a mercoledì 6 gennaio, si rientra giovedì 7). Usata da natale-2026-8-ferie.html (gen_ferie.py).
(DIR / 'elephant-santa-ferie.svg').write_text(svg(
    "L'elefante di Sottana Service chiude lo studio per le ferie di Natale",
    "Sera d'inverno a Mogliano Veneto, con il campanile e la neve. L'elefantino con il cappello da Babbo Natale gira la chiave nella porta dello studio; sulla porta una corona e il cartello «Chiuso fino al 6 gennaio».",
    v6_css, v6_body.replace('fino al 7 gennaio', 'fino al 6 gennaio')))

# ------------------------------------------------------------------ v7: tutto in regola ai raggi X
v7_css = '''.scan{animation:scan 2.4s ease-in-out infinite}
@keyframes scan{0%,100%{transform:translateX(0)}50%{transform:translateX(176px)}}
.reveal{animation:reveal 2.4s ease-in-out infinite}
@keyframes reveal{0%,100%{opacity:.5}50%{opacity:1}}
.bubble{transform-origin:20% 100%;animation:pop 2.4s ease-in-out infinite}
@keyframes pop{0%,100%{transform:scale(1)}10%{transform:scale(1.08)}20%{transform:scale(1)}}
.glowbox{animation:glow 1.2s ease-in-out infinite}
@keyframes glow{0%,100%{opacity:.18}50%{opacity:.32}}'''
v7_body = f'''<rect width="600" height="320" fill="#163452"/>
<rect y="0" width="600" height="40" fill="#12304c"/>
<rect y="214" width="600" height="56" fill="#122c46"/>
<rect y="212" width="600" height="4" fill="#24496d"/>
{lights(-10, 610, 6, 22, 44)}
<!-- negatoscopio con la radiografia del regalo -->
<rect class="glowbox" x="322" y="46" width="224" height="152" rx="16" fill="#7cc4f0"/>
<rect x="332" y="56" width="204" height="132" rx="8" fill="#e9eef3"/>
<rect x="340" y="64" width="188" height="116" rx="4" fill="#0d1b2a"/>
<text x="346" y="184" font-family="{FONT}" font-size="6" font-weight="bold" fill="#94a3b8">RX · 22-12-1895</text>
<circle class="bl" cx="520" cy="183" r="2.2" fill="#5fd38d"/>
<defs><clipPath id="scr"><rect x="340" y="64" width="188" height="116" rx="4"/></clipPath>
<linearGradient id="beam" x1="0" x2="1"><stop offset="0" stop-color="#7cc4f0" stop-opacity="0"/><stop offset=".5" stop-color="#bfe6ff" stop-opacity=".6"/><stop offset="1" stop-color="#7cc4f0" stop-opacity="0"/></linearGradient></defs>
<g clip-path="url(#scr)">
  <g class="reveal" fill="none" stroke="#dff3ff" stroke-width="2">
    <rect x="364" y="88" width="140" height="80" rx="4" stroke-dasharray="6 4"/>
    <path d="M434 80 v96 M364 120 h140" stroke-dasharray="6 4"/>
    <path d="M434 84 c-12 -14 -30 -8 -20 2 c6 4 14 2 20 -2 c12 -14 30 -8 20 2 c-6 4 -14 2 -20 -2z"/>
    <path d="M378 146 h32 M378 146 c-9 -9 -16 0 -7 5 c-9 5 -2 14 7 5 M410 146 c9 -9 16 0 7 5 c9 5 2 14 -7 5" stroke-width="3" stroke-linecap="round"/>
    <path d="M452 130 c6 -6 14 -2 18 0 c4 -2 12 -6 18 0 c6 8 0 18 -4 26 c-2 8 -2 14 -6 14 c-4 0 -4 -10 -8 -10 c-4 0 -4 10 -8 10 c-4 0 -4 -6 -6 -14 c-4 -8 -10 -18 -4 -26z" stroke-width="2.5"/>
    <path d="M456 134 c4 -2 8 -2 10 0" stroke-width="1.5"/>
  </g>
  <rect class="scan" x="316" y="64" width="52" height="116" fill="url(#beam)"/>
</g>
<!-- regalo vero sotto il negatoscopio -->
<g><rect x="402" y="236" width="62" height="46" rx="4" fill="#d6303f"/><rect x="398" y="228" width="70" height="14" rx="3" fill="#e8434f"/><rect x="428" y="228" width="10" height="54" fill="#ffd166"/>
<path d="M433 228 C420 212 406 218 414 226 C418 230 428 229 433 228Z M433 228 C446 212 460 218 452 226 C448 230 438 229 433 228Z" fill="#ffd166"/></g>
<!-- albero -->
<path d="M548 280 L572 228 L596 280Z M552 248 L572 204 L592 248Z M556 220 L572 184 L588 220Z" fill="#1f6b48"/>
<rect x="568" y="280" width="8" height="8" fill="#8a5a2b"/>
<g><circle class="bl" cx="562" cy="262" r="3" fill="#ff5a5f"/><circle class="bl d1" cx="582" cy="268" r="3" fill="#ffd166"/><circle class="bl" cx="578" cy="238" r="3" fill="#7cc4f0"/><circle class="bl d1" cx="564" cy="232" r="3" fill="#ff5a5f"/><circle class="bl" cx="572" cy="206" r="2.6" fill="#ffd166"/></g>
{star(572, 180, 8, '', '#ffd166')}
<!-- pavimento -->
<rect y="270" width="600" height="50" fill="#dfe8f0"/>
<g stroke="#c9d6e2" stroke-width="2"><path d="M0 290 H600 M0 308 H600"/><path d="M60 270 L40 320 M160 270 L150 320 M260 270 L260 320 M360 270 L370 320 M460 270 L480 320 M560 270 L590 320"/></g>
{elephant(28, 52, .95, 'point', apron=True)}
<!-- fumetto -->
<g class="fb bubble"><path d="M24 14 H200 a10 10 0 0 1 10 10 V52 a10 10 0 0 1 -10 10 H86 L70 78 L72 62 H24 a10 10 0 0 1 -10 -10 V24 a10 10 0 0 1 10 -10Z" fill="#ffffff"/>
<text x="112" y="44" text-anchor="middle" font-family="{FONT}" font-size="17" font-weight="bold" fill="#0f2b46">Tutto in regola!</text></g>'''
(DIR / 'elephant-santa-raggi-x.svg').write_text(svg(
    "L'elefante di Sottana Service controlla i regali ai raggi X",
    "Nello studio, di sera, l'elefantino con il cappello da Babbo Natale indossa camice piombato e dosimetro e indica un negatoscopio: un fascio di luce scorre sulla radiografia del pacco regalo e rivela un osso e un dente. Nel fumetto: «Tutto in regola!».",
    v7_css, v7_body))
print('ok')
