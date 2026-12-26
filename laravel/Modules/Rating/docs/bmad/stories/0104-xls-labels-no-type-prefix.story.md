---
title: "XLS rating: label Compila senza prefisso tipo (type e' colonna di riga)"
type: story
status: done
date: 2026-11-25
module: Rating
qmd: "xls export label senza dip polizia prefisso type colonna riga criteriaToXlsFieldsByType"
related:
  - ../../adr/0003-rating-host-export-includes-everything-compila-shows.md
  - ../../../IndennitaResponsabilita/docs/adr/0001-xls-export-includes-compila-evaluations.md
  - ../../../IndennitaResponsabilita/docs/bmad/stories/0061-xls-export-semantica-colonne.story.md
---

# XLS: niente prefisso `tipo -` sulle label

## Context and Problem Statement

> Utente: colonne `polizia - Importo annuale attribuito` e `dip - Livello di autonomia...` sbagliate — bastava la colonna `type` (e label pulite).

Riportato dalla sezione «Contesto» del testo originale; il problema non è formulato come domanda (story portata allo scheletro MADR il 2026-12-26 senza riscriverne il contenuto).

## Decision Drivers

Non dichiarati in forma separata nel testo originale.

## Considered Options

Non dichiarate in forma separata nel testo originale: il testo riporta solo la via seguita.

## Decision Outcome

La via seguita e il lavoro fatto sono nella sezione «Fix» del testo originale.

### Consequences

Non dichiarate in forma separata nel testo originale.

### Confirmation

Verifiche e criteri: sezione «Gate».

## Contesto

Utente: colonne `polizia - Importo annuale attribuito` e
`dip - Livello di autonomia...` sbagliate — bastava la colonna `type` (e label pulite).

## Fonte errore

`RatingData::criteriaToXlsFieldsByType` prefissava quando `groupBy(type)->count() > 1`,
per distinguere omonimi. Modello mentale errato: type = dimensione **riga**, non nome colonna.

## Fix

1. `criteriaToXlsFieldsByType` → label Compila senza prefisso (delega a `criteriaToXlsFields`).
2. IR `getXlsFields` include `type` nell'anagrafica.
3. ADR Rating 0003 + IR 0001 aggiornati; Pest ByType allineato.

## Gate

- PHPStan RatingData + IR Resource
- Pest: skip host 10.100.200.15; test unit ByType riscritto
- Tinker: nessuna label con ` - ` type prefix; `type` in fields
