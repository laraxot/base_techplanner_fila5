---
title: "Export XLS: valutare / implementare un foglio per type"
type: story
status: review
date: 2026-11-25
module: Rating
qmd: "story 0105 xls one sheet per worker type WithMultipleSheets getXlsFieldsForYear"
related:
  - ../../adr/0004-xls-one-sheet-per-worker-type.md
  - ../../adr/0003-rating-host-export-includes-everything-compila-shows.md
  - ../../../Xot/docs/adr/0044-getxlsfields-mixed-contract.md
  - ../../../Xot/docs/adr/0045-xls-multi-sheet-by-column.md
---

# Un foglio per type

## Context and Problem Statement

> Utente: meglio fogli separati — le label ratings dipendono da anno e type; utile a tutti i moduli che usano il concetto di scheda.

Riportato dalla sezione «Contesto» del testo originale; il problema non è formulato come domanda (story portata allo scheletro MADR il 2026-12-26 senza riscriverne il contenuto).

## Decision Drivers

Non dichiarati in forma separata nel testo originale.

## Considered Options

Non dichiarate in forma separata nel testo originale: il testo riporta solo la via seguita.

## Decision Outcome

La via seguita e il lavoro fatto sono nelle sezioni «Decision Outcome (ADR Rating 0004 / Xot 0045)», «Tasks», «Esito» del testo originale.

### Consequences

Non dichiarate in forma separata nel testo originale.

### Confirmation

Verifiche e criteri: sezione «Gate».

## Contesto

Utente: meglio fogli separati — le label ratings dipendono da anno e type;
utile a tutti i moduli che usano il concetto di scheda.

## Decision Outcome (ADR Rating 0004 / Xot 0045)

**Target = B** (workbook multi-sheet, un foglio per type).

## Tasks

- [x] Action riusabile multi-sheet (Xot): `ExportXlsSheetsByCollection` +
      `sheetsByColumn` + `SheetsExport` / `TitledCollectionExport`
- [x] Wiring `ExportXlsAction` quando la lista ha ≥2 type
- [ ] Allineare export_xlsx (`XotBaseExporter`) — **gap documentato**
- [x] Pest unit `ExportXlsSheetsByCollectionTest` (esecuzione skip su
      `10.100.200.15`)
- [x] PHPStan Actions + Export + ExportXlsAction

## Gate

Pest skip su 10.100.200.15. Story in **review** (export_xls done; export_xlsx gap).

## Esito

`export_xls` su liste STI miste produce un foglio per type con
`getXlsFields(..., type.type=…)`. Liste mono-type / senza colonna type:
foglio unico invariato.

## Regressione 2026-12-02: Interface "Maatwebsite\Excel\Concerns\Export" not found

Il click su Esporta XLS in `progressioni/admin/schedas` (lista STI) andava in 500.
`SheetsExport` implementava `Maatwebsite\Excel\Concerns\Export`, interfaccia che
in maatwebsite/excel 3.1.70 non esiste. PHPStan non lo segnalava perche' il file
non era mai stato caricato, e il test copriva solo `sheetsByColumn()`, mai `build()`.

- Fix: `SheetsExport implements WithMultipleSheets` (unico contratto richiesto).
- Guardia: nuovo caso Pest `builds a loadable multi-sheet export ...` che chiama
  `build()` e istanzia la classe.
- Verifica su 10.100.200.15: autoload + `instanceof WithMultipleSheets` ok,
  PHPStan Export ok. Pest skip (host di produzione): da eseguire in sviluppo.
