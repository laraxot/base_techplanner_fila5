---
title: "Overflow history (ceiling 100)"
type: digest
status: active
qmd: "digest ceiling 100 overflow-history"
---

# Overflow history (ceiling 100)

Overflow force-cap: 7 file oltre target 100.

### `bmad/stories/0001-docs-organization.story.md` — Organizzazione docs — Theme Zero

# Organizzazione docs — Theme Zero

## Context and Problem Statement

Problema e obiettivo sono descritti nel Decision Outcome (migrazione automatica a MADR).

## Decision Drivers

- Richiesta utente / acceptance criteria della story
- Vincoli BMAD, second brain, Pest gate e dati sacri

## Considered Options

- Status quo (non fare)
- Implementare come descritto nel Decision Outcome

## Decision Outcome

Scelta: **implementare**, perché i driver sopra.


### `bmad/stories/0002-docs-zen-conventions.story.md` — Docs zen: Zero

# Docs zen: Zero

## Context and Problem Statement

Story ombrello `laravel/Modules/Xot/docs/bmad/stories/docs-zen-conventions-swarm.story.md` (lane D).
Rumore nei docs (alias, copie, template inventati, nomi non conformi) degrada QMD e confonde gli agenti.

## Decision Drivers

- Richiesta utente / acceptance criteria della story
- Vincoli BMAD, second brain, Pest gate e dati sacri

## Considered Options

- Status quo (non fare)
- Implementare come descritto nel Decision Outcome

## Decision Outcome

Scelta: **implementare**, perché i driver sopra.

### `bmad/stories/0003-quality-gates-phpstan-swarm-gate-themes-zero-run.story.md` — PHPStan quality gate — Themes/Zero (swarm run)

# PHPStan quality gate — Themes/Zero (swarm run)

## Context and Problem Statement

Problema e obiettivo sono descritti nel Decision Outcome (migrazione automatica a MADR).

## Decision Drivers

- Richiesta utente / acceptance criteria della story
- Vincoli BMAD, second brain, Pest gate e dati sacri

## Considered Options

- Status quo (non fare)
- Implementare come descritto nel Decision Outcome

## Decision Outcome

Scelta: **implementare**, perché i driver sopra.


### `prd.md` — PRD: Zero Theme

# PRD: Zero Theme

## 📋 Overview
- **Author:** Gemini CLI
- **Status:** Draft
- **Target Release:** 1.0.0

## ❓ Problem Statement
Specialized logic for Zero needs a dedicated, type-safe Theme to ensure maintainability.

## 🎯 Goals & Success Metrics
- **Goal 1:** 100% PHPStan L10 compliance.
- **Goal 2:** Seamless integration with XotBase.

### `schema.md` — Zero Module Schema


# Zero Module Schema

> **Purpose:** Defines folder rules, frontmatter standards, and workflows for AI agents.

## Module Identity

- **Name:** Zero
- **Type:** Laravel Module (Laraxot)
- **Location:** `laravel/Modules/Zero/`
- **Docs:** `laravel/Modules/Zero/docs/`

## Wiki Rules

### raw/ Rules
- ✅ Immutable — AI reads but never modifies or deletes
- ✅ Drop liberally — articles, code snippets, decisions
- ✅ Subdivide by type: `articles/`, `papers/`, `code-examples/`, `decisions/`

### wiki/ Rules

### `stories/0001-auth-login-ui-ux-redesign.story.md` — Story — Redesign UI/UX pagina login

# Story — Redesign UI/UX pagina login

## Context and Problem Statement

Problema e obiettivo sono descritti nel Decision Outcome (migrazione automatica a MADR).

## Decision Drivers

- Richiesta utente / acceptance criteria della story
- Vincoli BMAD, second brain, Pest gate e dati sacri

## Considered Options

- Status quo (non fare)
- Implementare come descritto nel Decision Outcome

## Decision Outcome

Scelta: **implementare**, perché i driver sopra.


### `stories/0011-audit-qualita.story.md` — Audit qualita' — tema Zero


# Audit qualita' — tema Zero

**Fase BMAD**: Dev + QA. **Issue**: [#64](https://github.com/laraxot/base_techplanner_fila5/issues/64).
Audit parallelo dei temi (nomi `.md` senza date, indice unico della docs, file morti, PHPStan, test).

## Risultati

- Nomi `.md` datati: 7 file erano copie superate di file gia' rinominati senza data (5 story, `phpstan-dry-kiss-theme-guidelines`,
  `dry-kiss-best-practices`): rimossi i datati, link aggiornati.
- Duplicati esatti rimossi (link aggiornati): `analisi-completa-tema.md` (= `comprehensive-theme-analysis.md`),
  `dry-kiss-best-practices-historic.md`, `dual-label-chart-widget-implementation.md` (= `simplechartwidget-quality-analysis.md`),
  `phpstan-dry-kiss-theme-guidelines-historic.md` (= `phpstan-dry-kiss-guidelines.md`).
- Indici: rimossi `rea
