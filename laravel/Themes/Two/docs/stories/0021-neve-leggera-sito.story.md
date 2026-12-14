---
title: "Neve leggera su tutto sottana.com nel periodo delle feste"
type: story
theme: Two
status: done
updated: 2026-12-14
issue: 63
tags: [natale, feste, neve, accessibilità, prestazioni]
related:
  - ./0018-tocco-natalizio-sito.story.md
---

# Neve leggera su tutto sottana.com

## Scopo

Richiesta di Marco (2026-12-14): neve che cade su tutto il sito, leggera e non fastidiosa, valutando prima se ha senso.

## Valutazione (prima di scrivere codice)

- **Per**: completa l'avviso delle feste ([0018](0018-tocco-natalizio-sito.story.md)) e le mail di Natale; costa poco.
- **Rischi** e come li togliamo:
  - *accessibilità*: un movimento automatico oltre 5 secondi deve potersi fermare (WCAG 2.2.2) → pulsante «Ferma la
    neve» fisso; con `prefers-reduced-motion` la neve non c'è; i fiocchi sono `aria-hidden`;
  - *fastidio e serietà* (sito B2B di radioprotezione): 24 fiocchi da 3-7 px semitrasparenti, 12 su mobile, nessun
    accumulo, nessun suono, `pointer-events: none` (non bloccano clic né selezione);
  - *prestazioni / Core Web Vitals*: solo CSS (`transform` e `opacity`, lavoro del compositore), posizioni calcolate
    sul server, zero immagini, ~2 KB di HTML; nessun salto di layout (elementi fissi);
  - *SEO*: nessun testo aggiunto all'indice (aria-hidden, solo l'etichetta del pulsante);
  - *privacy*: la scelta di fermarla resta nel localStorage del browser (`seasonal:snow`), dato tecnico dichiarato nella
    cookie policy, nessun consenso necessario;
  - *dimenticanza*: finestra 2026-12-01 → 2027-01-07 come l'avviso; dall'8 gennaio sparisce da sola.
- Esito: si fa, con questi vincoli.

## Decisione

- Blocco `pub_theme::components.blocks.seasonal.snow`, aggiunto alla sezione `footer` di sottana.com (IT/EN, due copie):
  i layout non si toccano e il contenuto si legge a runtime (niente `config:cache`).
- `sections/footer/v1` ora include anche gli altri blocchi della sezione oltre a `main-footer` (prima li ignorava).
- Stile inline con `@once`: il footer può essere renderizzato dopo lo stack degli stili dell'head.

## Accettazione

- `Modules/TechPlanner/tests/Feature/SeasonalSnowTest.php`: visibile solo nella finestra (IT/EN); ≤ 30 fiocchi, aria-hidden,
  pointer-events none, reduced-motion, pulsante, chiave localStorage; stessa finestra dell'avviso delle feste.
- `LegalContentContractTest`: ogni chiave `localStorage.setItem` di Filament **e delle viste del tema** è nella cookie policy.
- Screenshot desktop 1366 px e mobile 390 px: fiocchi visibili anche su fondo bianco, pulsante non copre comandi.

## Aggiornamento 2026-12-14: cristalli SVG al posto dei pallini

- **Valutazione**: un SVG pesa come un pallino se è un'immagine data-URI nel CSS (rasterizzata una volta, nessun nodo
  `<svg>` in pagina) e se si anima ancora solo `transform`. Rischio vero: sotto i 10 px la forma a stella non si legge,
  e fiocchi troppo grandi non sono più «leggeri».
- **Decisione**: cristallo a sei bracci (bianco con contorno blu tenue, ~1,5 KB), 10-16 px, opacità 0,55-0,85,
  rotazione lenta (90-210° in 14-25 s, verso casuale fisso). Stesso numero di fiocchi, metà su mobile.
- Prova a 8/10/12/14/48/96 px su bianco e su blu prima di pubblicare; screenshot desktop e mobile dopo.
- Test: il fiocco è un'immagine data-URI, nessun `<svg>` nell'HTML.
