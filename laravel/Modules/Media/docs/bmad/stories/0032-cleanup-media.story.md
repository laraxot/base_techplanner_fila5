---
title: "Story: Cleanup Media Module"
qmd: "media bmad stories cleanup media story md"
type: note
tags: [documentation]
---

# Story: Cleanup Media Module

## Context and Problem Statement

> - **Scale**: Feature/module (Media) - **Impact**: Media module, assets pipeline, Image, Video, Audio handling - **Quality Gates**: PHPStan, Pint, Media-specific quality checks

Riportato dalla sezione «BMAD Method Applied» del testo originale; il problema non è formulato come domanda (story portata allo scheletro MADR il 2026-12-26 senza riscriverne il contenuto).

## Decision Drivers

Non dichiarati in forma separata nel testo originale.

## Considered Options

Non dichiarate in forma separata nel testo originale: il testo riporta solo la via seguita.

## Decision Outcome

La via seguita e il lavoro fatto sono nella sezione «Tasks» del testo originale.

### Consequences

Non dichiarate in forma separata nel testo originale.

### Confirmation

Non dichiarata in forma separata nel testo originale.

## BMAD Method Applied
- **Scale**: Feature/module (Media)
- **Impact**: Media module, assets pipeline, Image, Video, Audio handling
- **Quality Gates**: PHPStan, Pint, Media-specific quality checks

## Tasks
1. **Understand** — Review Media module structure, assets pipeline, image/video handling
2. **Plan** — Identify and fix duplicate assets, missing metadata, optimize pipeline
3. **Implement** — Clean up unused assets, fix metadata, optimize caching
4. **Verify** — Run `phpstan analyse Modules/Media`, `pint`, `phpmd`
5. **Document** — Update sprint-status.yaml, add to docs/bmad-stories

## References
- Media/docs/architecture.md
- Media/docs/INDEX.md
- Media/Assets pipeline configuration
