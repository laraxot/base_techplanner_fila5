---
title: "ADR — Una nuova versione di un layout email migliora, non riusa"
type: decision
status: accepted
date: 2026-12-11
created: 2026-12-11
updated: 2026-12-11
decision-makers: [Marco Sottana]
module: Notify
qmd: "adr notify layout email nuova versione migliorare non riusare mascotte elefante engagement ux checklist quiz calendario"
issues:
  - "https://github.com/laraxot/base_techplanner_fila5/issues/427"
related:
  - 0008-seasonal-mail-layouts-are-email-safe.md
  - ../../../../Themes/Two/docs/stories/0015-mail-layouts-natale-2026.story.md
---

# Una nuova versione di un layout email migliora, non riusa

## Context and Problem Statement

Marco ha scelto il layout `natale-2026-1-mascotte` e ha chiesto altre due versioni migliori, più
coinvolgenti e più legate al lavoro di Sottana Service. La prima bozza riusava l'elefante del v1 e
aggiungeva solo un oggetto accanto. Marco l'ha fermata: «non devi riusare ma sempre migliorare».

Domanda: quando una nuova versione di un layout email esistente si può accettare?

## Decision Drivers

Ricavati dalla richiesta e dalla correzione descritte nel Context and Problem Statement:

- Marco ha chiesto altre due versioni migliori, più coinvolgenti e più legate al lavoro di Sottana Service.
- La regola data da Marco fermando la prima bozza: «non devi riusare ma sempre migliorare».
- La mail porta la firma di Marco: i fatti citati nel contenuto devono avere una fonte ed essere approvati da lui.
- Le regole di resa e accessibilità dell'[ADR 0008](0008-seasonal-mail-layouts-are-email-safe.md) non devono peggiorare.

## Considered Options

- Riusare la versione precedente cambiando un dettaglio: la prima bozza riusava l'elefante del v1 e aggiungeva solo un
  oggetto accanto. Scartata: fermata da Marco perché ricompone invece di migliorare.
- Accettare una nuova versione solo se è un passo avanti misurabile (i quattro criteri sotto). Scelta.
- Altre opzioni non documentate al momento della decisione.

## Decision Outcome

Chosen option: "accettare una nuova versione solo se è un passo avanti misurabile", because Marco ha fermato la prima bozza con «non devi riusare ma sempre migliorare».

Una nuova versione di un layout email esistente si accetta solo se è un passo avanti misurabile.
Copiare la versione precedente cambiando un dettaglio non basta. Deve soddisfare tutti e quattro i
criteri:

1. **Illustrazione ridisegnata**, non ricomposta.
   - La mascotte ha una nuova posa e una nuova scena che racconta il messaggio. Esempi: gira la chiave
     nella porta dello studio, oppure controlla i regali ai raggi X.
   - Le animazioni usano `transform-box: fill-box`, così la figura si sposta senza rompersi.
2. **Almeno un elemento di UX nuovo** che toglie lavoro al cliente. Esempi:
   - timeline della chiusura;
   - link per salvare le date in Google, Outlook o Apple;
   - `mailto` con oggetto e testo già scritti.
3. **Contenuto legato al lavoro dello studio**: il cliente ricava qualcosa di utile o di divertente
   sul proprio mestiere, non solo gli auguri. Esempi: la checklist di radioprotezione prima delle ferie,
   un quiz sui raggi X.
4. **Verifiche ripetute e non peggiorate**: le regole dell'ADR 0008, contrasto almeno 4,5:1, nessuno
   scorrimento orizzontale da 320 a 640 px, GIF sotto 400 KB, test dedicati.

I fatti citati nel contenuto (date storiche, dosi, consigli operativi) si annotano nella story con la
loro fonte e restano «da confermare» finché Marco non li approva: la mail porta la sua firma.

### Consequences

- Buono: ogni versione aggiunge valore per il cliente; il generatore cresce con componenti
  riutilizzabili (timeline, link calendario, mailto), mentre illustrazioni e contenuti restano nuovi.
- Cattivo: una versione costa di più, perché servono una scena nuova e verifiche nuove.

### Confirmation

- `natale-2026-6-mascotte-chiusura` e `natale-2026-7-mascotte-raggi-x`: scene SVG ridisegnate in
  `Themes/Two/docs/mail-layouts-natale-2026/gen_scenes.py`.
- `Themes/Two/tests/Unit/ChristmasMailLayouts2026Test.php` verifica:
  - link calendario e `.ics` con le date giuste;
  - `mailto` precompilati;
  - soluzioni del quiz;
  - le tre GIF animate sotto 400 KB.
