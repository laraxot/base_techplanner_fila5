---
title: "No shared Xot empty.php route require"
status: done
updated: 2026-11-24
qmd: "empty.php routes require ADR UI Lang Cms"
---

# Story — no shared empty route file

## Context and Problem Statement

> `require base_path('Modules/Xot/routes/empty.php')` is cargo-cult: the file does not exist, adds cross-module coupling for zero routes, and arrived via unresolved merge markers.

Riportato dalla sezione «Why» del testo originale; il problema non è formulato come domanda (story portata allo scheletro MADR il 2026-12-26 senza riscriverne il contenuto).

## Decision Drivers

Non dichiarati in forma separata nel testo originale.

## Considered Options

Non dichiarate in forma separata nel testo originale: il testo riporta solo la via seguita.

## Decision Outcome

Non dichiarato in forma separata nel testo originale.

### Consequences

Non dichiarate in forma separata nel testo originale.

### Confirmation

Verifiche e criteri: sezione «Done when».

## Why

`require base_path('Modules/Xot/routes/empty.php')` is cargo-cult: the file does not exist, adds cross-module coupling for zero routes, and arrived via unresolved merge markers.

## Done when

- [x] Conflict markers gone from UI/Lang/Cms route stubs
- [x] No `Xot/routes/empty` references under `Modules/`
- [x] ADR accepted: `docs/adr/no-shared-empty-route-file.md`
- [x] ADR index updated
