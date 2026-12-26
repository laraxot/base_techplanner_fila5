---
id: user-phpstan-filter-form-schema-20261123
title: UsersRelationManager table filter resta su form()
type: story
module: User
epic: quality/phpstan
status: done
qmd: "phpstan UsersRelationManager form schema BaseFilter table filter"
related:
  - ../../../../Xot/docs/bmad/filament-filter-schema-to-form.md
  - ../../../../Xot/docs/bmad/stories/0227-phpstan-filterbuilder-schema.story.md
---

# Scopo

## Context and Problem Statement

> Verificare il residuale PHPStan su `RoleResource/RelationManagers/UsersRelationManager` (filtro `created_at`).

Riportato dall'inizio del testo originale; il problema non è formulato come domanda (story portata allo scheletro MADR il 2026-12-26 senza riscriverne il contenuto).

## Decision Drivers

Non dichiarati in forma separata nel testo originale.

## Considered Options

Non dichiarate in forma separata nel testo originale: il testo riporta solo la via seguita.

## Decision Outcome

La via seguita e il lavoro fatto sono nella sezione «Root cause» del testo originale.

### Consequences

Non dichiarate in forma separata nel testo originale.

### Confirmation

Verifiche e criteri: sezioni «Acceptance criteria», «Gate».

Verificare il residuale PHPStan su
`RoleResource/RelationManagers/UsersRelationManager` (filtro `created_at`).

## Acceptance criteria

- [x] `Filter::make(...)->form([...])` conservato (API corretta tables ≥ 5.11.2).
- [x] Nessun passaggio a `->schema()` (deprecato su `BaseFilter`).
- [x] Story collegata a Xot `phpstan-filterbuilder-schema`.

## Root cause

Report che chiede `form()` → `schema()` è invertito rispetto a
`Filament\Tables\Filters\Concerns\HasForm` su filament/tables v5.12.0.
Il call-site User era già corretto; nessuna patch applicativa.

## Gate

- `php -l` OK sul RelationManager.
- PHPStan mirato (flock, con Xot): **[OK] No errors** — `->form()` non segnalato.
- Pest: **skip** — nessuna patch applicativa User; gate DB testing remoto rifiutato
  da `TestDatabaseGuard` (vedi story Xot gemella).
