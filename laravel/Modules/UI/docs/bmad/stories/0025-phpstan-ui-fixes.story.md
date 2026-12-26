---
id: 1.4-phpstan-ui-fixes
title: Fix PHPStan Level 10 Errors in UI Module
module: UI
type: bugfix
priority: high
status: in_progress
created: 2026-10-01
updated: 2026-10-01
owner: kilo
tags: [phpstan, level-10, type-safety, test]
qmd: "1 4 phpstan ui fixes story"
---

# Story: Fix PHPStan Level 10 Errors in UI Module

## Context and Problem Statement

> UI module has test file errors referencing non-existent Ptv module.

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
UI module has test file errors referencing non-existent Ptv module.

## Errors to Fix

### 1. UI/tests/Feature/GroupColumnTest.php
- Line 336: Access to constant `Dip` on unknown class `Modules\Ptv\Enums\WorkerType`
- Line 343: Class `Modules\Ptv\Enums\WorkerType` not found
- Line 344: Call to method `getLabel()` on unknown class `Modules\Ptv\Enums\WorkerType`

## Acceptance Criteria
- [ ] All PHPStan errors in UI module resolved
- [ ] `phpstan analyse Modules/UI --memory-limit=-1` passes with 0 errors
- [ ] Tests pass: `pest --test-directory=Modules/UI/tests Modules/UI/tests`
- [ ] Code style: `pint --test --dirty Modules/UI`
- [ ] Docs updated in `Modules/UI/docs/`

## Implementation Notes
- Ptv module doesn't exist - either remove test or mock the enum
- If test is for demonstration, use a local test enum instead

## Definition of Done
- PHPStan clean on UI module
- All tests pass
- Docs updated
- Story marked complete in BMAD