---
id: "ui-root-hygiene-conflict-markers"
title: "UI: README/contributing marker + md uppercase in root"
status: review
scope: module:UI
created: 2026-09-22
updated: 2026-09-22
qmd: "ui readme contributing nested conflict markers architecture testing philosophy root hygiene"
related:
  - ../livewire-inventory.md
  - ../../architecture.md
  - ../../../../Xot/docs/bmad/stories/cleanup-all-modules.story.md
---

## Context and Problem Statement

Non dichiarato in forma separata nel testo originale: il titolo e le sezioni sotto descrivono il lavoro (story portata allo scheletro MADR il 2026-12-26 senza riscriverne il contenuto).

## Decision Drivers

Non dichiarati in forma separata nel testo originale.

## Considered Options

Non dichiarate in forma separata nel testo originale: il testo riporta solo la via seguita.

## Decision Outcome

La via seguita e il lavoro fatto sono nella sezione «Scelta» del testo originale.

### Consequences

Non dichiarate in forma separata nel testo originale.

### Confirmation

Verifiche e criteri: sezione «Gate».

# UI — marker nidificati in README + igiene root

type: story
tags: [docs, ui, bmad]

# UI: marker nidificati in README + igiene root

**Perché.** `git status` pulito, HEAD con 20 hunk `<<<<<<<` in `README.md` (anche nidificati: theirs iniziava con `<<<<<<< HEAD`) e contributing duplicato. Root teneva `ARCHITECTURE.md`/`TESTING.md`/`philosophy-3.md` (SSoT è `docs/architecture.md`, kebab).

## Scelta

Innermost-first strip; tenere frontmatter HEAD; footer project-agnostic (niente FixCity). Contributing: un solo PSR-12. Delete root uppercase md.

## Gate

PHPStan `Modules/UI`: 0. Commit deferred.

## Wave docs 2026-11-23

Risolti marker annidati in `Modules/UI/docs` (47 file, strategia innermost-first:
HEAD preferito, lato non vuoto, unione paragrafi unici). Verifica:
`/bin/grep -rIln '^<<<<<<< \|^>>>>>>> \|^=\{7\}$' laravel/Modules/UI/docs` → vuoto.
Status: done (docs).
