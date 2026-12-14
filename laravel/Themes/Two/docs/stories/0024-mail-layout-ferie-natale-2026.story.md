---
title: "Layout email «ferie» di Natale 2026: mascotte che chiude lo studio, rientro giovedì 7 gennaio"
type: story
theme: Two
status: done
updated: 2026-12-14
issue: 430
tags: [email, layout, natale, ferie, mascotte, chiusura]
related:
  - 0015-mail-layouts-natale-2026.story.md
  - ../mail-layouts-natale-2026/README.md
  - ../../../../Modules/Notify/docs/adr/0008-seasonal-mail-layouts-are-email-safe.md
---

# Layout email «ferie» di Natale 2026

## Richiesta (Marco, 14/12/2026)

Un altro HTML per le email in `Themes/Two/resources/mail-layouts`: in alto la mascotte con la chiusura, testo preso da
`christmas-sottana.html`, «siamo in ferie fino al 6 e torniamo il 7», con il nome del giorno; elegante, informale ma professionale.

## Date

| | Data | Giorno (calcolato) |
|---|---|---|
| Inizio ferie | 24/12/2026 | giovedì |
| Ultimo giorno di ferie | 06/01/2027 | mercoledì |
| Rientro | 07/01/2027 | giovedì |
| Ultimo giorno aperto | 23/12/2026 | mercoledì |

**Discrepanza (chiusa nella revisione 3):** i layout `natale-2026-1..7`, il blocco `seasonal-notice` del sito e `chiusura-feste-2026.ics` dicono
«chiuso fino al 7, riapre venerdì 8» (story 0015, ipotesi su «Al 7/01»). Questo layout segue le date dette ora da Marco;
gli altri vanno allineati se confermate ([ATTESA-UMANO]).

## Cosa è stato fatto

- `natale-2026-8-ferie.html`, generato da `docs/mail-layouts-natale-2026/gen_ferie.py`, che importa gli helper di `gen_layouts.py`.
  `gen_layouts.py` è diventato importabile con parametri opzionali (`note`, `pre`): i sette layout esistenti escono identici byte per byte.
- In alto la scena `elephant-santa-ferie.gif`: la sera della chiusura con il cartello «fino al 6 gennaio». Rispetto alla GIF v6
  cambiano solo 86 pixel, quelli della cifra.
- Testo del vecchio layout riscritto email-safe: auguri dello staff «a tutti voi e alle vostre famiglie», riquadro
  «Informazioni chiusura ufficio» con tre fogli di calendario (giorno, numero, mese), frase completa, telefono fino al 23,
  email durante le ferie, link «segna le date» (Google, Outlook, `.ics` nuovo `ferie-natale-2026.ics`), firma dello staff.
- I nomi dei giorni si calcolano dalle date nel generatore e il test li ricontrolla con Carbon.
- Verifica in Chrome headless: nessun overflow a 640, 375 e 320 px; chiaro e scuro controllati a vista.
- Test `Themes/Two/tests/Unit/FerieMailLayout2026Test.php` (5): un solo `{{{ body }}}`, email-safe, mascotte, giorni giusti,
  nessun «8 gennaio», link e `.ics` dal 24/12 al 6/01 compresi. Il layout compare in `HtmlLayoutPathSelect`.

## Revisione 2 (Marco, 14/12/2026)

- **Tolta la ripetizione.** Le date comparivano due volte: nei tre foglietti di calendario e nella frase «L'ufficio sarà chiuso…».
  Restano solo i foglietti, che si leggono come «Chiuso dal giovedì 24 dicembre 2026 · Fino al mercoledì 6 gennaio 2027 ·
  Ci rivediamo giovedì 7 gennaio 2027» anche a immagini spente e con lo screen reader. Il test vieta che la frase torni.
- **Aggiunto lo scadenzario** dalla checklist del layout 6, «Dai uno sguardo allo scadenzario». Ha un riquadro proprio, caldo,
  sotto le date, ed è l'unico invito all'azione della email: il pulsante «Prenota i controlli di inizio anno» apre un'email
  già scritta (oggetto «Controlli di inizio 2027», campi studio/telefono/periodo). «Dalla riapertura» è diventato «dal rientro»,
  per coerenza con le ferie.
- Verificato di nuovo in Chrome: nessun overflow a 640, 375 e 320 px, chiaro e scuro. 6 test.

## Revisione 3: date allineate ovunque (14/12/2026)

Marco: «si allinea, e anche nel sito c'è lo stesso errore». La discrepanza segnalata sopra è chiusa: tutti i layout, la scena v6,
l'`.ics` della chiusura, l'avviso e la neve del sito dicono 24/12 – 6/01, rientro giovedì 7/01. Verificato anche su sottana.com
(home, contatti IT/EN). Dettagli nelle story 0015 e 0018.
