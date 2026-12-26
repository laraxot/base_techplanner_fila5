---
title: CMS Duplicate Slug Error Fix
document_type: story
status: done
date: 2026-10-06
created: 2026-10-06
---

# CMS MultipleRecordsFoundException Fix

## Context and Problem Statement

> Root cause: `HasBlocks::getBlocksBySlug()` used `sole()` without catching `MultipleRecordsFoundException`; 2 DB records matched slug.

Riportato dall'inizio del testo originale; il problema non è formulato come domanda (story portata allo scheletro MADR il 2026-12-26 senza riscriverne il contenuto).

## Decision Drivers

Non dichiarati in forma separata nel testo originale.

## Considered Options

Non dichiarate in forma separata nel testo originale: il testo riporta solo la via seguita.

## Decision Outcome

Non dichiarato in forma separata nel testo originale.

### Consequences

Non dichiarate in forma separata nel testo originale.

### Confirmation

Non dichiarata in forma separata nel testo originale.

Root cause: `HasBlocks::getBlocksBySlug()` used `sole()` without catching
`MultipleRecordsFoundException`; 2 DB records matched slug.

Fix: try/catch around `sole()`; throws `RuntimeException` with ids/slugs
listed; `ModelNotFoundException` returns `[]`.

Source: `Modules/Cms/app/Models/Traits/HasBlocks.php:124`

Second Brain: document in docs/bmad/stories/ + log to wiki.
