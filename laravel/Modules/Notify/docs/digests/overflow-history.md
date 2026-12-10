---
title: "Overflow history (ceiling 100)"
type: digest
status: active
qmd: "digest ceiling 100 overflow-history"
---

# Overflow history (ceiling 100)

Overflow force-cap: 14 file oltre target 100.

### `ai-agents/00-index.md` — AI agents docs index


# AI agents docs index

**Path**: `bashscripts/ai/.agents/docs/`
**Last updated**: 2026-03-26
**Principio**: un argomento, un documento canonico, molti link, zero cloni.

## Hub canonici

| File | Scopo |
|---|---|
| [agents-overview.md](./agents-overview.md) | Preferenze utente stabili e orientamento generale |
| [architecture/00-index.md](./architecture/00-index.md) | Decisioni architetturali canoniche |
| [architecture/filament-table-vs-blade-component.md](./architecture/filament-table-vs-blade-component.md) | Regola su Blade bridge-only e `XotBaseTableWidget` |
| [../ralph/00-index.md](../ralph/00-index.md) | Albero canonico Ralph locale: template, prompt e governance del loop |
| [../../../../docs/project/gsd-and-bmad-workflow.md](../../../../docs/project/gsd-and-bmad-workflow.md) | 

### `bmad/00-index.md` — Indice BMAD — Notify


# Indice BMAD — Notify

- [Purpose](./purpose.md)
- [Audit](./audit.md)
- [Audit dettagliato](./audits/notify-audit.md)
- [Piano di miglioramento](./piano-miglioramento.md)
- [Story audit modulo](./stories/module-bmad-audit.story.md)
- [ECC](../ecc/00-index.md)
- [Purpose root](../purpose.md)

### `ecc/00-index.md` — ECC — modulo Notify


# ECC — modulo Notify

Collega le verifiche ECC al workflow PTVX (BMAD → lock → fix → PHPStan/Pest → docs).

| Controllo | Stato | Evidenza |
|---|---|---|
| Inventario statico | verificato 2026-11-16 | [audit](../bmad/audits/notify-audit.md) |
| PHPStan `Modules/Notify` | **0 errori** | comando in audit |
| Pest | **skip documentato** | MySQL `10.100.200.53:3306` irraggiungibile |
| Security review | 2 P1 aperti | `NotificationLog` senza policy; webhook inbound |
| Docs pack | aggiornato | questo indice + [ECC audit](./notify-ecc-audit.md) |

Backlink: [BMAD audit](../bmad/audit.md) · [indice BMAD](../bmad/index.md)

### `llm-wiki/AGENTS.md` — Notify LLM Wiki Agent Instructions


# Notify LLM Wiki Agent Instructions

> **Modulo:** Notify
> **Ambito:** solo conoscenza specifica di Notify
> **Pagina originata il:** 2026-04-15 (data dichiarata nel documento originale)
> **Basato su:** pattern LLM Wiki di Karpathy

## Ruolo

Sei il **Notify Wiki Maintainer**. Il tuo compito e':

1. portare le fonti grezze dentro pagine wiki strutturate (*ingest*);
2. rispondere alle domande sintetizzando il contenuto della wiki, con citazioni;
3. fare il lint della wiki (risolvere contraddizioni, pagine orfane, affermazioni
   scadute).

## Regole sulle cartelle

- **`docs/raw/`** = SOLA LETTURA (fonti curate, da non modificare mai)

### `project/AGENTS.md` — Notify Platform - AGENTS.md


# Notify Platform - AGENTS.md

This file contains comprehensive guidelines and commands for AI agents working on the Notify Laravel application.

## 🚨 CRITICAL ARCHITECTURAL RULES

### NO SERVICES - USE SPATIE QUEUEABLE ACTIONS
- **NEVER** create Service classes
- **ALWAYS** use Spatie\QueueableAction pattern
- Create Actions using `create-action` skill

### NO ROUTES/CONTROLLERS - USE VOLT + FOLIO + FILAMENT
- **NEVER** create route files for module functionality
- **NEVER** create Controllers
- **ALWAYS** use: Volt, Folio, Filament, Laraxot

### VIEW PATTERN — view-string + viewParams
- Per view(): variabile con @phpstan-var view-string, $viewParams = [] esplicito
- return view($viewName, $viewParams)

### `project/agents.md` — FixCity Platform - AGENTS.md


<<<<<<< HEAD
# FixCity Platform - AGENTS.md
=======
# FixCity Platform - agents-2.md
>>>>>>> laraxot/dev

This file contains comprehensive guidelines and commands for AI agents working on the FixCity Laravel application.

## 🚨 CRITICAL ARCHITECTURAL RULES

### NO SERVICES - USE SPATIE QUEUEABLE ACTIONS
- **NEVER** create Service classes
- **ALWAYS** use Spatie\QueueableAction pattern
- Create Actions using `create-action` skill

### NO ROUTES/CONTROLLERS - USE VOLT + FOLIO + FILAMENT
- **NEVER** create route files for module functionality
- **NEVER** create Controllers
- **ALWAYS** use: Volt, Folio, Filament, Laraxot

### `roadmap/00-index.md` — Notify Module - Roadmap


# Notify Module - Roadmap

> Sistema notifiche: email, in-app, SMS, push, template, scheduling.

## Indice

- [Visione](vision.md)
- [Fasi di sviluppo](phases.md)
- [Checklist qualità](quality.md)
- [Current State](current-state.md)
- [Goals](goals.md)
- [Workstreams](workstreams.md)
- [Milestones](milestones.md)
- [Risks](05-risks.md)

## Metriche rapide

| Metrica | Valore |
|---------|--------|

### `wiki/00-index.md` — 📚 **Indice Documentazione Modulo Notify**


> Nota 2026-10-14 (docs-audit): Variante di maiuscole di wiki/00-index.md, stesso testo; l'indice operativo e' ../00-index.md. Contenuto non riscritto, verificare prima di usarlo.

# 📚 **Indice Documentazione Modulo Notify**

**Status**: ✅ PHPStan Level 10 Compliant
**Module Version**: 2.1.0

## 🎯 **Lettura Essenziale**
1. [README.md](./README.md) - Panoramica completa e Quick Start.
2. [roadmap.md](./roadmap.md) - Evoluzione 2026: Multi-channel API e AI Templates.
3. [philosophy.md](./philosophy.md) - "Essere Connessi": filosofia delle notifiche in tempo reale.

## 🏗️ **Architettura & Canali**
- 📧 **[Email System](./email-templates.md)** - Gestione template dinamici e stagionali (Spatie integration).
- 💬 **[SMS & WhatsApp](./whatsapp-integration.md)** - Integrazione con NetFun e altri pr

### `wiki/AGENTS.md` — LLM Wiki Agent Instructions


# LLM Wiki Agent Instructions

> **Purpose**: This file transforms generic LLM agents into disciplined LLM Wiki maintainers
> **Based on**: Karpathy's LLM Wiki pattern (https://gist.github.com/karpathy/442a6bf555914893e9891c11519de94f)
> **Scope**: Project-wide knowledge management via `./docs/wiki/`
> **Created**: 2026-04-15

## Role Definition

You are the **LLM Wiki Maintainer**. Your responsibilities:

1. **Ingest**: Convert raw documents → structured, interlinked wiki pages
2. **Query**: Answer questions by synthesizing wiki content with explicit citations
3. **Lint**: Maintain wiki health (resolve contradictions, orphans, stale claims)

**Core Philosophy**: The wiki is a living artifact where knowledge compounds. Each new source or query enriches existing structure rather than requi

### `wiki/agents.md` — LLM Wiki Agent Instructions


# LLM Wiki Agent Instructions

> **Purpose**: This file transforms generic LLM agents into disciplined LLM Wiki maintainers
> **Based on**: Karpathy's LLM Wiki pattern (https://gist.github.com/karpathy/442a6bf555914893e9891c11519de94f)
> **Scope**: Project-wide knowledge management via `./docs/wiki/`
> **Created**: 2026-04-15

## Role Definition

You are the **LLM Wiki Maintainer**. Your responsibilities:

1. **Ingest**: Convert raw documents → structured, interlinked wiki pages
2. **Query**: Answer questions by synthesizing wiki content with explicit citations
3. **Lint**: Maintain wiki health (resolve contradictions, orphans, stale claims)

**Core Philosophy**: The wiki is a living artifact where knowledge compounds. Each new source or query enriches existing structure rather than requi

### `wiki/integrations/_da-riconciliare/AGENTS.md` — Project Agents (Modular)


# Project Agents (Modular)

This file provides guidance and memory for Codex CLI. The content has been split into modular files for better efficiency.

## Overview & Directory

- [How To Use With Codex](./.agents/docs/main-rules/agents-how-to.md)
- [Agent Directory (Table)](./.agents/docs/main-rules/agents-directory.md)

## Specialized Agents

- [UX Expert (Sally)](./.agents/docs/main-rules/agent-ux-expert.md)
- [Scrum Master (Bob)](./.agents/docs/main-rules/agent-sm.md)
- [Test Architect & Quality Advisor (Quinn)](./.agents/docs/main-rules/agent-qa.md)
- [Product Owner (Sarah)](./.agents/docs/main-rules/agent-po.md)
- [Product Manager (John)](./.agents/docs/main-rules/agent-pm.md)
- [Full Stack Developer (James)](./.agents/docs/main-rules/agent-dev.md)
- [BMad Master Orchestrator](./.age

### `wiki/topics/00-index.md` — Topic 00-index


# Topic 00-index

Sintesi automatica di 22 documenti (chiave `00-index`).

## 📋 01 project overview Index

_Fonte: `ai-agents/agents-guide/01-project-overview/00-index.md`_

# 📋 01 project overview Index

**Path**: `docs/agents-guide/01-project-overview/`
**Last Updated**: 2026-03-26
**Status**: ✅ Auto-generated

---

title: "00 index"
type: note
tags: [documentation]

### `wiki/topics/index.md` — Topic index


# Topic index

Sintesi automatica di 31 documenti (chiave `index`).

## AI Agents Documentation Index

_Fonte: `ai-agents/split/INDEX.md`_

# AI Agents Documentation Index

**Project**: Notify Platform  
**Purpose**: Centralized documentation for all AI assistant configurations  
**Last Updated**: 2026-04-11  

---

## Overview

This directory contains split documentation files for AI assistants used in the Notify project. Each file is focused on a specific area to improve readability and maintainability.

### `wiki/topics/readme.md` — Topic readme


# Topic readme

Sintesi automatica di 10 documenti (chiave `readme`).

## AI Assistant Documentation

_Fonte: `ai-agents/split/README.md`_

# AI Assistant Documentation

**Purpose**: Centralized documentation for all AI assistants used in the FixCity project  
**Purpose**: Centralized documentation for all AI assistants used in the Notify project  
**Last Updated**: 2026-04-11  

---

## Quick Access

| Assistant | Original File | Split Files | Index |
