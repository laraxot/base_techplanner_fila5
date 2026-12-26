---
tags: [documentation]
created: 2026-09-26
qmd: "phpstan merge parse recovery 2026 09 25.story"
issues: []
discussions: []
title: "PHPStan merge parse recovery — Xot contract"
type: story
module: Xot
epic: quality
story_id: "phpstan-merge-parse-recovery-2026-09-25"
status: done
updated: 2026-09-25
---

## Context and Problem Statement

> La scansione PHPStan terminava con un fatal parse error in `HasRecursiveRelationshipsContract`: il file conteneva marker annidati e due dichiarazioni incompatibili di `newEloquentBuilder()`.

Riportato dalla sezione «Problema» del testo originale; il problema non è formulato come domanda (story portata allo scheletro MADR il 2026-12-26 senza riscriverne il contenuto).

## Decision Drivers

Non dichiarati in forma separata nel testo originale.

## Considered Options

Non dichiarate in forma separata nel testo originale: il testo riporta solo la via seguita.

## Decision Outcome

La via seguita e il lavoro fatto sono nella sezione «Risoluzione» del testo originale.

### Consequences

Non dichiarate in forma separata nel testo originale.

### Confirmation

Verifiche e criteri: sezione «Criteri di accettazione».

# Problema

La scansione PHPStan terminava con un fatal parse error in `HasRecursiveRelationshipsContract`: il file conteneva marker annidati e due dichiarazioni incompatibili di `newEloquentBuilder()`.

# Risoluzione

Confrontate base e varianti dell’indice. È stata mantenuta la variante integra che conserva il contratto di adjacency list, le proprietà PHPDoc e `getLabel()`, con una sola firma tipizzata `newEloquentBuilder(Builder $query)`.

# Criteri di accettazione

- [x] Nessun marker di merge nel contratto.
- [x] Una sola dichiarazione di `newEloquentBuilder()`.
- [x] Verifica `php -l` superata.
- [ ] PHPStan globale finale: eseguito dal coordinamento principale.
