---
title: "ADR — Theme Two"
type: index
owner: Two
created: 2026-12-26
updated: 2026-12-26
qmd: "Theme Two ADR architecture decision record MADR blocchi json vista props"
---

# ADR — Theme Two

Un ADR del tema Two registra una scelta difficile da invertire, sorprendente o frutto di un trade-off reale su struttura
del tema, contratto tra contenuti e viste, build degli asset e confini tra tema e moduli. Ogni affermazione ha un file di
prova. Le decisioni di business restano negli ADR del modulo interessato (per questo progetto: [TechPlanner](../../../../Modules/TechPlanner/docs/adr/README.md)).

## Formato MADR

Frontmatter (`title`, `type: decision`, `status`, `date`, `created`, `updated`, `theme`, `qmd`) e sezioni MADR 4.0.0
([Xot ADR 0049](../../../../Modules/Xot/docs/adr/0049-adopt-madr-4.md)): `## Context and Problem Statement`,
`## Decision Drivers`, `## Considered Options`, `## Decision Outcome` con la riga `Chosen option: "…", because …`,
`### Consequences`, `### Confirmation`. Nome file `NNNN-slug.md` in kebab-case, senza date (la data sta nella frontmatter).
Regole controllate da `laravel/Modules/Xot/tests/Unit/Docs/PackagesHaveContractsAndAdrTest.php` e `AdrsAreMadrFormatTest.php`.

## ADR presenti

- [Le chiavi dei blocchi JSON seguono la vista: si corregge il JSON, mai con alias nella vista](0001-blocks-json-follows-view-props.md) — `accepted` (decisione della story 0013, registrata il 2026-12-26).

<!-- harness:owner-map:v1 -->

## Harness: ownership, evidenza e recupero

Owner: **Themes/Two** (pacchetto `laraxot/theme-two`). Ogni decisione su codice o struttura di questo tema sta in questa
cartella; il root registra soltanto i vincoli di composizione. Un ADR richiede una scelta reale, con alternative e
conseguenze, più una **Conferma** ripetibile (oppure la dichiarazione esplicita che manca). Non creare ADR fittizi per
riempire un indice. Nota: `laravel/Themes/.gitignore` ignora `Two`, quindi un file nuovo qui si aggiunge con `git add -f`.

Riferimenti: [Xot ADR 0018, harness](../../../../Modules/Xot/docs/adr/0018-agent-harness.md) · [Xot ADR 0012, governance dei contratti](../../../../Modules/Xot/docs/adr/0012-behavioral-contract-governance.md) · [confine LaravelDay/harness Xot](https://github.com/laraxot/module_xot_fila5/blob/dev/docs/adr/0042-laravel-day-harness-adoption-boundary.md) · [contratti del tema](../contracts/README.md).
