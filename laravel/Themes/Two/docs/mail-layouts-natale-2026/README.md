---
title: "Sorgenti dei layout email «Buone feste 2026»"
type: guide
created: 2026-12-11
updated: 2026-12-14
issues:
  - "https://github.com/laraxot/base_techplanner_fila5/issues/427"
related:
  - ../stories/0015-mail-layouts-natale-2026.story.md
  - ../../../../Modules/Notify/docs/adr/0008-seasonal-mail-layouts-are-email-safe.md
---

# Sorgenti dei layout «Buone feste 2026»

I cinque file `resources/mail-layouts/natale-2026-*.html` sono **generati**. Per cambiare una data,
un contatto o un colore, modifica `gen_layouts.py` e rigenera: correggere a mano un solo file fa
divergere gli altri quattro.

| File | Cosa fa |
|---|---|
| `gen_layouts.py` | genera i 5 layout; date, contatti, dark mode e footer sono definiti una volta sola |
| `render-frames.sh` | rende i fotogrammi PNG dell'SVG animato con Chrome headless |
| `encode.mjs` | codifica i fotogrammi in GIF: una palette per tutti i fotogrammi, frame differenziali |
| `verify.mjs` | decodifica la GIF e la confronta con i PNG (errore medio, loop, ritardo) |
| `gen_ferie.py` | genera `natale-2026-8-ferie.html` e `ferie-natale-2026.ics` (ferie 24/12–6/01, rientro giovedì 7/01); importa gli helper di `gen_layouts.py` |
| `gen_scenes.py` | disegna le scene v6 (chiusura) e v7 (raggi X) con l'elefante parametrico ridisegnato (ADR Notify 0009) |
| `gen_topic_icons.py` | icone a tema: accensione, camice piombato, dosimetro, scadenzario, domanda, lampadina |
| `export-png.sh` | esporta SVG in PNG 2× trasparenti con Chrome headless |

```bash
# layout
python3 gen_layouts.py ../../resources/mail-layouts
python3 gen_ferie.py ../../resources/mail-layouts ../../public/images/mail/christmas-2026

# scene v6/v7 (poi rendi e codifica come sotto, con elephant-santa-chiusura / elephant-santa-raggi-x)
python3 gen_scenes.py ../../public/images/mail/christmas-2026

# mascotte animata: 16 fotogrammi da 150 ms, cioè un loop da 2,4 s; tutte le durate CSS dell'SVG lo dividono
export CHROME=~/.cache/puppeteer/chrome-headless-shell/<versione>/chrome-headless-shell-linux64/chrome-headless-shell
./render-frames.sh ../../public/images/mail/christmas-2026/elephant-santa.svg /tmp/frames 1200 16 150
npm install --prefix /tmp/giftool gifenc@1.0.3 pngjs@7.0.0 omggif@1.0.10   # strumenti, non dipendenze del progetto
NODE_PATH=/tmp/giftool/node_modules node encode.mjs /tmp/frames ../../public/images/mail/christmas-2026/elephant-santa.gif 150
```

Le icone stanno in `public/images/mail/christmas-2026/icons/`: ogni `.svg` è la sorgente del `.png`
con lo stesso nome, esportato a 2× con sfondo trasparente.

Sul server di produzione Chrome headless manca di alcune librerie. Si scaricano con
`apt-get download libnss3 libnspr4 libgbm1 libasound2t64 libatk1.0-0t64 libatk-bridge2.0-0t64
libatspi2.0-0t64 libxcomposite1 libxdamage1 libxfixes3 libxrandr2 libxrender1 libxi6`, si estraggono
con `dpkg -x` in una cartella temporanea e si mette quella cartella in `LD_LIBRARY_PATH`. Non serve
root e non si installa nulla nel sistema.

Test: `Themes/Two/tests/Unit/ChristmasMailLayouts2026Test.php` (sorgente) e
`Modules/Notify/tests/Feature/Mail/ChristmasLayoutsThroughSpatieEmailTest.php` (select + SpatieEmail).

La scena `elephant-santa-ferie` è la sera della chiusura con il cartello «fino al 6 gennaio»: la genera `gen_scenes.py`
e si rende come le altre. Gli script `.mjs` vanno copiati nella cartella dove sono installati `gifenc`/`pngjs`/`omggif`:
i moduli ES ignorano `NODE_PATH`.
