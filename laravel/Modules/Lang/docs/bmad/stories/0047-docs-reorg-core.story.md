---
title: "Riorganizzazione docs core Lang"
type: story
tags: [docs, bmad, lang, reorganization]
qmd: "riorganizzazione docs core Lang"
---

# Story — riorganizzazione docs core: Lang

## Context and Problem Statement

> - **ID:** `2026-10-09-docs-reorg-core-lang` - **Status:** done - **Scope:** sola documentazione del modulo Lang.

Riportato dall'inizio del testo originale; il problema non è formulato come domanda (story portata allo scheletro MADR il 2026-12-26 senza riscriverne il contenuto).

## Decision Drivers

Non dichiarati in forma separata nel testo originale.

## Considered Options

Non dichiarate in forma separata nel testo originale: il testo riporta solo la via seguita.

## Decision Outcome

La via seguita e il lavoro fatto sono nelle sezioni «Inventario», «Esito» del testo originale.

### Consequences

Non dichiarate in forma separata nel testo originale.

### Confirmation

Verifiche e criteri: sezione «Acceptance criteria».

- **ID:** `2026-10-09-docs-reorg-core-lang`
- **Status:** done
- **Scope:** sola documentazione del modulo Lang.

## Acceptance criteria

- [x] Esiste l'indice canonico [docs/bmad/index.md](../index.md).
- [x] Sono indicate directory canoniche e legacy con link relativi.
- [x] Inventario marker eseguito: nessun marker di merge nei `docs/` posseduti.
- [x] Nessun file di codice modificato.

## Inventario

Canoniche: [`docs/bmad/architecture`](../architecture/), [`brainstorming`](../brainstorming/), [`epics`](../epics/), [`stories`](../stories/), [`docs/wiki`](../../wiki/).

Legacy: [`docs/integration`](../../integration/), [`docs/_integration`](../../_integration/), [`docs/raw`](../../raw/), [`docs/roadmap`](../../roadmap/), [`docs/chat`](../../chat/), [`docs/translations/archive`](../../translations/archive/), [`docs/translations/legacy`](../../translations/legacy/).

## Esito

I vari `00-index`, `ARCHITECTURE`, README e nomi duplicati non sono stati cancellati o accorpati perché il contenuto prevalente non è determinabile dal solo inventario.
