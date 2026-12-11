---
title: "RatingData::getXlsFieldsGroupedByType riusabile"
status: done
date: 2026-11-25
module: Rating
qmd: "bmad story getXlsFieldsGroupedByType multi type STI export Compila"
related:
  - ../../adr/0005-xls-fields-grouped-by-type.md
  - ../../../IndennitaResponsabilita/docs/bmad/stories/0059-xls-export-valutazioni-importi.story.md
---

# getXlsFieldsGroupedByType

## Context and Problem Statement

Il groupBy type per liste STI base viveva in IR Resource. Come promuoverlo in Rating?

## Decision Drivers

- Catalogo = RatingData
- ratingClass obbligatorio
- Prefisso tipo - label

## Considered Options

- Trait Resource — rifiutato
- Metodo RatingData — scelta

## Decision Outcome

Chosen: **`RatingData::getXlsFieldsGroupedByType`**.

### Consequences

- Good, because IR thin
- Bad, because misuse su liste tipizzate = colonne doppie (documentato)

### Confirmation

Pest IR CompilaParity + PHPStan RatingData

## Acceptance Criteria

- [x] Metodo + ADR 0003
- [x] IR usa helper
- [x] Pest + PHPStan

## Esito

Pest: RatingDataGetXlsFieldsGroupedByTypeTest **2 passed**
PHPStan: RatingData — **[OK]**
Sprint: `Rating/0103-xls-fields-grouped-by-type` → done
