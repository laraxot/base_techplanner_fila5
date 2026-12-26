---
id: 1.3-phpstan-media-fixes
title: Fix PHPStan Level 10 Errors in Media Module
module: Media
type: bugfix
priority: high
status: in_progress
created: 2026-10-01
updated: 2026-10-01
owner: kilo
tags: [phpstan, level-10, type-safety]
---

# Story: Fix PHPStan Level 10 Errors in Media Module

## Context and Problem Statement

> Media module has controller type errors.

Riportato dalla sezione «Context» del testo originale; il problema non è formulato come domanda (story portata allo scheletro MADR il 2026-12-26 senza riscriverne il contenuto).

## Decision Drivers

Non dichiarati in forma separata nel testo originale.

## Considered Options

Non dichiarate in forma separata nel testo originale: il testo riporta solo la via seguita.

## Decision Outcome

La via seguita e il lavoro fatto sono nelle sezioni «Errors to Fix», «Implementation Notes» del testo originale.

### Consequences

Non dichiarate in forma separata nel testo originale.

### Confirmation

Verifiche e criteri: sezioni «Acceptance Criteria», «Definition of Done».

## Context
Media module has controller type errors.

## Errors to Fix

### 1. Media/app/Http/Controllers/ConvertController.php
- Line 17: Parameter `$view` of function `view()` expects `view-string|null`, `string` given

## Acceptance Criteria
- [ ] All PHPStan errors in Media module resolved
- [ ] `phpstan analyse Modules/Media --memory-limit=-1` passes with 0 errors
- [ ] Tests pass: `pest --test-directory=Modules/Media/tests Modules/Media/tests`
- [ ] Code style: `pint --test --dirty Modules/Media`
- [ ] Docs updated in `Modules/Media/docs/`

## Implementation Notes
- Add proper type hint or cast for view parameter
- Use `view-string` type or explicit cast

## Definition of Done
- PHPStan clean on Media module
- All tests pass
- Docs updated
- Story marked complete in BMAD