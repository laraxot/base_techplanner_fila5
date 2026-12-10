---
title: "Overflow history (ceiling 100)"
type: digest
status: active
qmd: "digest ceiling 100 overflow-history"
---

# Overflow history (ceiling 100)

Overflow force-cap: 173 file oltre target 100.

### `00-INDEX.md` — 📚 **Indice Documentazione Modulo Gdpr**


# 📚 **Indice Documentazione Modulo Gdpr**

**Status**: ✅ PHPStan Level 10 Compliant
**Module Version**: 2.3.0

## 🎯 **Lettura Essenziale**
1. [README.md](./README.md) - Panoramica completa e Business Logic dei consensi.
2. [roadmap.md](./roadmap.md) - Qualità del codice e obiettivi di conformità.
3. [philosophy.md](./philosophy.md) - Privacy by Design e Commandment della compliance.

## 🏗️ **Compliance & Consensi**
- 🗳️ **[Consent Management](./consent-management.md)** - Gestione del ciclo di vita del consenso.
- 📜 **[Treatments Definition](./gdpr-module-overview.md)** - Configurazione dei trattamenti dati.
- 🕒 **[Audit Trail](./gdpr-pdf-reports.md)** - Generazione report e tracciabilità eventi.

## 📊 **Filament & UI**
- 🛡️ **[Gdpr Resources](./filament-resources-1.md)** - Gestione tratta

### `METODI_DUPLICATI_ANALISI.md` — METODI_DUPLICATI_ANALISI


See canonical documentation: ../../../Themes/docs/shared-components/METODI_DUPLICATI_ANALISI.md

### `ON-DEMAND-PATTERN.md` — On-Demand Pattern — Module **Gdpr**


# On-Demand Pattern — Module **Gdpr**

**Fonte canonica**: [../../docs/wiki/rules/on-demand-pattern.md](../../docs/wiki/rules/on-demand-pattern.md)

## Principio

Questo Module segue il **pattern on-demand** per rules, skills, commands e memories:

- ✅ **Vivono solo nel wiki** — ../../docs/wiki/
- ✅ **Caricati on-demand** — via trigger map o 
- ❌ **NON pre-caricati** — mai embeddare nei bootstrap files
- ❌ **Nessuna duplicazione** — wiki = sorgente di verità unica

## Perché On-Demand?

1. **Contesto minimo** — Carico solo le regole pertinenti al task corrente
2. **Token efficient** — Nessun carico inutile all'avvio (~50K → ~2K token)
3. **Scalabile** — Aggiungere nuove rules non richiede modifiche ai bootstrap
4. **Manutenibile** — Una sola fonte di verità (wiki)

### `PERFORMANCE-OPTIMIZATION.md` — Performance Optimization — Module **Gdpr**


# Performance Optimization — Module **Gdpr**

## Ottimizzazioni Applicate

### 1. On-Demand Loading (principale)

**Prima**: Bootstrap caricava tutte le rules (50K+ token)
**Dopo**: Carico solo what's needed (~2K startup)

```diff
- 150+ rules embeddate in AGENTS.md
+ 0 rules embeddate — tutte on-demand
```

### 2. Cache Esterna al Repo

```diff
- .cache/ (8KB nel repo)
+ ~/.cache/qmd-cache/ (fuori da git)

### `PHILOSOPHY.md` — GDPR Module Philosophy


# GDPR Module Philosophy

> Privacy is not a checkbox. It is an infrastructure decision, a code pattern, and a cultural commitment. This module embodies that belief.

---

## Religione (Core Dogmas)

### Commandment 1: Consent is Sovereign

Every use of personal data must rest on explicit, documented consent. Not "we have a privacy policy" — actual proof that the data subject accepted the specific treatment at a specific moment.

- Consent is granular: each "treatment" (marketing, analytics, profiling) has its own consent.
- Consent is revocable: a user can withdraw it at any time.
- Consent is timestamped and audited: when, where (IP), what device (user agent), who approved.
- Consent is refused by default: opt-in, never opt-out.

### Commandment 2: Privacy by Design is Non-Negotiable


### `PRODUCT_LAUNCH_PLAN.md` — Gdpr Module - Product Launch Plan


# Gdpr Module - Product Launch Plan

**Module:** Gdpr  
**Version:** 1.0.0  
**Last Updated:** March 12, 2026  
**Owner:** Product Team

---

title: "PRODUCT LAUNCH PLAN"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "PRODUCT LAUNCH PLAN"
issues: []
discussions: []
## Launch Objectives


### `PRODUCT_ROADMAP.md` — Gdpr Module - Product Roadmap


# Gdpr Module - Product Roadmap

**Module:** Gdpr  
**Version:** 1.0.0  
**Last Updated:** March 12, 2026  
**Owner:** Product Team  
**Status:** In Development

---

title: "PRODUCT ROADMAP"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "PRODUCT ROADMAP"
issues: []
discussions: []
## Vision Statement

### `PRODUCT_STRATEGY.md` — Gdpr Module - Product Strategy


# Gdpr Module - Product Strategy

**Module:** Gdpr  
**Version:** 1.0.0  
**Last Updated:** March 12, 2026  
**Owner:** Product Team

---

title: "PRODUCT STRATEGY"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "PRODUCT STRATEGY"
issues: []
discussions: []
## Executive Summary


### `PROJECT-STRUCTURE.md` — Project Structure — Module **Gdpr**


# Project Structure — Module **Gdpr**

## Directory Structure

```
./laravel/Modules/Gdpr/docs/
├── wiki/                          # Knowledge base locale (LLM Wiki)
│   ├── index.md                  # Master catalog
│   ├── log.md                    # Activity log
│   ├── concepts/                 # Topic/theme pages
│   ├── entities/                 # Organization/person pages
│   ├── rules/                    # ⚠️ 151+ regole progettuali
│   │   ├── 00-index.md          # Indice regole
│   │   ├── 00-TRIGGER_MAP.md    # Trigger map (link a globale)
│   │   └── *.md                 # Regole specifiche modulo
│   ├── skills/                   # Skill progettuali
│   │   ├── index.md
│   │   └── *.md
│   ├── commands/                 # Comandi progettuali

### `QMD-SETUP.md` — QMD Setup per Module **Gdpr**


# QMD Setup per Module **Gdpr**

## Configurazione QMD per Questo Module

### Collection Configuration

Il progetto usa una collection QMD centralizzata in  che include:

```yaml
collection:
  name: fixcity
  source: docs/wiki  # Include tutti i moduli
  
paths:
  include:
    - docs/wiki/rules/**/*.md
    - docs/wiki/skills/**/*.md
    - docs/wiki/commands/**/*.md
    - docs/wiki/memories/**/*.md

### `REDUNDANCY_ANALYSIS.md` — REDUNDANCY_ANALYSIS


See canonical documentation: ../../../Themes/docs/shared-components/redundancy_analysis.md

### `SPRINT_PLANNING.md` — Gdpr Module - Sprint Planning


# Gdpr Module - Sprint Planning

**Module:** Gdpr  
**Sprint:** Sprint 1 (March 12-25, 2026)  
**Version:** 1.0.0

---

title: "SPRINT PLANNING"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "SPRINT PLANNING"
issues: []
discussions: []
## Sprint Goal

Implement core GDPR consent management and data subject request workflows.

### `USER_RESEARCH.md` — Gdpr Module - User Research


# Gdpr Module - User Research

**Module:** Gdpr  
**Version:** 1.0.0  
**Last Updated:** March 12, 2026  
**Owner:** Product Team

---

title: "USER RESEARCH"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "USER RESEARCH"
issues: []
discussions: []
## Research Goals


### `agent-edit-discipline.md` — Disciplina edit e qualità (puntatore)


# Disciplina edit e qualità (puntatore)

Stub **DRY**: policy nella wiki di progetto; discussione e ragionamenti in GitHub issue [#124](https://github.com/provtv/base_ptv_fila5_mono/issues/124).

## Link operativi (relativi al repo)

- Regola canonica: [../../../../docs/wiki/rules/validation-post-edit-rule.md](../../../../docs/wiki/rules/validation-post-edit-rule.md)
- How-to issue ↔ wiki: [../../../../docs/wiki/how-to/github-issue-agent-discipline.md](../../../../docs/wiki/how-to/github-issue-agent-discipline.md)
- Prompt LLM: [../../../../bashscripts/tools/prompts/llm-wiki.txt](../../../../bashscripts/tools/prompts/llm-wiki.txt) §3 (FLVP)

## Perché questo file

Chi lavora solo nel subtree del modulo/tema trova subito la policy globale senza copiare contenuti lunghi.

### `ai-methodologies.md` — ai-methodologies


See canonical documentation: ../../../Themes/docs/shared-components/ai-methodologies.md

### `analysis.md` — Gdpr Module Analysis


# Gdpr Module Analysis

## Overview
The Gdpr module provides specialized functionality within the Laravel application.

## Directory Structure
```
Modules/Gdpr/
├── app/
│   ├── Models/
│   ├── Http/
│   └── Providers/
├── config/
├── database/
├── resources/
└── routes/
```

## Key Components

### `api-integration.md` — api-integration


See canonical documentation: ../../../Themes/docs/shared-components/.gitkeep

### `architecture/architecture.md` — Gdpr Architecture


# Gdpr Architecture

Core components and design decisions (migrato da `architecture.md` in root, 2026-09-24).

## Structure

- `app/Models/` — Eloquent models (`Consent`, `Event`, `Profile`, `Treatment`)
- `app/Actions/` — Business logic (QueueableAction), e.g. `SaveGdprConsentsAction`, `UpdateGdprConsentsAction`
- `app/Filament/Resources/` — Admin resources (`ConsentResource`, `EventResource`, `ProfileResource`, `TreatmentResource`)
- `app/Filament/Pages/` — Admin pages
- `config/` — Configuration (`config.php`, `consent.php`)
- `database/migrations/` — Database schema
- `lang/` — Translations

See the module [README](../README.md) for overview and the docs index
([../index.md](../index.md)) for the full documentation map.

### `architecture/structure.md` — structure


See canonical documentation: ../../../../Themes/docs/shared-components/.gitkeep

### `architecture-rules.md` — Architectural Rules & Guidelines


# Architectural Rules & Guidelines

This module adheres to the **Laraxot Architecture** and **Super Cow Methodology**.

For strict coding standards, Filament extension rules, and PHPStan guidelines, please refer to the central documentation in the **Xot Module**:

-   [Super Cow Methodology](../../xot/docs/super_cow_methodology.md)
-   [PHP Quality Guide](../../xot/docs/php_quality_guide.md)
-   [Filament Extension Rules](../../xot/docs/filament_extension_rules.md)

**Key Principles:**
1.  **DRY & KISS**: Don't repeat yourself, keep it simple.
2.  **Zero Errors**: PHPStan Level 10 compliance is mandatory.
3.  **XotBase**: Always extend `XotBase` classes, never Filament classes directly.
4.  **Translations**: Use `LangServiceProvider` for automatic label resolution.

### `architecture.md` — architecture


See canonical documentation: ../../../Themes/docs/shared-components/.gitkeep

### `best-practices.md` — GDPR Best Practices


# GDPR Best Practices

## Table of Contents
1. [Consent Management](#consent-management)
2. [Data Protection](#data-protection)
3. [Implementation Guidelines](#implementation-guidelines)
4. [Documentation Standards](#documentation-standards)
5. [Testing Strategy](#testing-strategy)

## Consent Management

### 1. Explicit Consent
- Always obtain explicit user consent before collecting personal data
- Implement granular consent options
- Store consent with timestamp and version
- Allow easy withdrawal of consent

### 2. User Rights
- Implement the right to be forgotten

### `best_practices.md` — best_practices


See canonical documentation: ../../../Themes/docs/shared-components/best-practices.md

### `bmad/phpstan-errors-bmad-story.md` — Story: Fix PHPStan errors with BMAD + Second Brain

# Story: Fix PHPStan errors with BMAD + Second Brain

## Trigger
`00-TRIGGER_MAP.md` — `phpstan` pattern + `swarm-parallel-bmad-second-brain.md`

## Second Brain — Phase B retrieval
- `qmd search "phpstan"` → `phpstan-neon-immutable.md`, `phpstan-rules.md`
- `docs/wiki/log.md` → stato moduli (AI, GDPR, Activity, UI, Job, Seo, Xot, etc.)
- `gitmodules.ini` → 48 moduli + 2 temi, ognuno repo autonomo

## BMAD — Phase C (work)
- **Bootstrap**: `bashscripts/docs/second-brain-healthcheck.sh` non presente nel checkout; usato manualmente (bootstrap compatto + trigger map + QMD)
- **Lock**: `bashscripts/lock/check.sh` / `lock.sh` / `unlock.sh` — usato per file PHP toccati
- **Edit**: Forward-only — solo `php -l` + `edit` + `git status`; mai `restore` / `reset`
- **Quality gate**: `laravel/phpstan.n

### `bottlenecks.md` — bottlenecks


See canonical documentation: ../../../Themes/docs/shared-components/.gitkeep

### `business-logic-overview.md` — business-logic-overview


See canonical documentation: ../../../Themes/docs/shared-components/.gitkeep

### `case-sensitivity-rules.md` — Case Sensitivity Rules - Gdpr Module


# Case Sensitivity Rules - Gdpr Module

## Problema / Problem

**NON possono esistere file con lo stesso nome che differiscono solo per maiuscole/minuscole nella stessa directory.**

Riferimento completo: [Xot Module Case Sensitivity Rules](../../xot/docs/case-sensitivity-rules.md)

## File Rimossi da Gdpr Module

I seguenti file sono stati eliminati perché violavano le regole:

```
✗ Removed: tests/Feature/conflictresolutiontest.php
✓ Kept:    tests/Feature/ConflictResolutionTest.php
```

## Convenzioni


### `case-variant-collisions.md` — Collisioni di nome per sola differenza di maiuscole


# Collisioni di nome per sola differenza di maiuscole

**Misurato**: 2026-08-31
**Regola violata**: `no-case-variations`, `case_sensitive_naming_critical`
**Quadro generale**: [Modules/Xot/docs/stato-qualita-progetto-2026-08-31.md](../../Xot/docs/stato-qualita-progetto-2026-08-31.md)

## Il problema

In questo modulo esistono percorsi che differiscono solo per maiuscole. Su Linux
convivono. Su filesystem case-insensitive, cioe' macOS di default e Windows, i due
percorsi sono lo stesso percorso: al clone uno dei due file sovrascrive l'altro, in
modo non deterministico. Il repository risulta corrotto senza che nulla segnali
l'errore.

Riproduzione:

```bash
cd laravel && find Modules/Gdpr -name '*.php' -not -path '*/vendor/*' \
  | awk '{print tolower($0)}' | sort | uniq -d

### `cloudflare.md` — cloudflare


https://coderflex.com/blog/mastering-filament-turnstile-enhancing-web-security-with-cloudflare-integration
https://github.com/coderflexx/filament-turnstile


### `code-quality-improvement-report.md` — Code Quality Improvement Report — Gdpr


# Code Quality Improvement Report — Gdpr

> Baseline statica riproducibile per orientare il miglioramento. I conteggi sono segnali, non sostituiscono PHPStan, Pest o la review del flusso reale.

## Baseline

| Indicatore | Valore |
|---|---:|
| File PHP applicativi/database/route | 94 |
| File di test PHP | 39 |
| Rapporto test/file PHP | 41% |
| Candidati senza strict types | 94 |
| Marker TODO/FIXME/HACK/XXX | 0 |
| Estensioni Filament potenzialmente dirette | 0 |
| Controller da classificare FO/BO | 0 |
| Classi in app/Services o app/Support | 0 |
| Priorità iniziale | **media** |

Rilevazione del 17 luglio 2026 sul working tree locale; esclusi vendor e dipendenze esterne.

### `code-quality-report.md` — Code quality — modulo Gdpr


# Code quality — modulo Gdpr

Report locale (2026-07-17). Metodo: `phpstan analyse` livello max, `phpmd` (ruleset codesize+unusedcode), grep mirati (TODO/FIXME/@deprecated, dd()/dump(), facade in app/Actions, extends Filament diretto), rapporto file test/app.

## Numeri

- File in `app/`: 74
- File di test: 39 — rapporto test/app: 52%
- File con TODO/FIXME/@deprecated: 0
- PHPStan: 0 errori (livello max, sweep repo-wide 2026-07-16/17)
- Violazioni PHPMD (codesize+unusedcode): 22
- File in `app/Actions/` che importano Facade Laravel direttamente (violazione pattern QueueableAction, vedi skill `queueable-action-trait`): 4

### File con Facade in Actions da convertire

- Modules/Gdpr/app/Actions/SaveGdprConsentsAction.php
- Modules/Gdpr/app/Actions/Registration/HandleSuccessfulRegistrationAc

### `codex-error-fix.md` — codex-error-fix


See canonical documentation: ../../../Themes/docs/shared-components/codex-error-fix.md

### `comparison.md` — comparison


See canonical documentation: ../../../Themes/docs/shared-components/.gitkeep

### `concepts/phpstan-probe-model-removal.md` — Rimozione probe model PHPStan — GdprPhpstanTraitProbe


# Rimozione probe model PHPStan — GdprPhpstanTraitProbe

## Cosa

Eliminato `app/Models/GdprPhpstanTraitProbe.php`, un modello Eloquent finto il
cui unico scopo era ospitare il trait `HasGdpr` affinché PHPStan lo analizzasse
in contesto app (`/** Probe host so PHPStan analyses HasGdpr trait ... */`).

## Perché (root cause, non solo il sintomo)

1. **Viola una regola esplicita del progetto.** I file `*PhpstanTraitProbe.php`
   sono vietati dalla regola
   [no-phpstan-probe-models](../../../../docs/wiki/rules/no-phpstan-probe-models.md):
   non si creano classi finte solo per far passare PHPStan.
2. **Era ridondante.** Il trait `HasGdpr` è realmente consumato da
   `Modules/Employee/app/Models/User.php` (`use HasGdpr;`) ed è già esercitato
   in test dalla fixture `tests/Fixtures/HasGdprDu

### `concepts/xotbase-never-extend-filament.md` — Mai `Filament\*` — sempre `Modules\Xot\Filament\...\XotBase*`


# Mai `Filament\*` — sempre `Modules\Xot\Filament\...\XotBase*`

Bridge on-demand. Contenuto canonico: [docs/wiki/rules/xotbase-critical-rules.md](../../../../docs/wiki/rules/xotbase-critical-rules.md).

## Zen (riassunto)

Nessuna classe in `Modules/Gdpr` estende una classe `Filament\...` direttamente.
Si estende sempre lo "specchio" in `Modules\Xot\Filament\...` allo stesso
percorso relativo (es. `Filament\Tables\Columns\ViewColumn` ->
`Modules\Xot\Filament\Tables\Columns\XotBaseViewColumn`). Se manca il
mirror, va creato in Xot prima di usarlo qui, mai come scorciatoia nel modulo.

Non pre-caricare questo file: leggi la fonte canonica solo quando il task lo richiede.

### `conflict-resolution.md` — Conflict Resolution — Module Gdpr


# Conflict Resolution — Module Gdpr

## Summary
- **Files resolved**: 1
- **Strategy**: Keep HEAD/local (ours) side
- **Root cause**: Nested stash-on-merge conflicts

## Documentation Files
- docs/nestedset-migration-best-practices.md

## Backlinks
- [Root conflict resolution report](../../../../docs/conflict-resolution-report.md)

### `conflicts.md` — Risoluzione Conflitti - Gdpr


# Risoluzione Conflitti - Gdpr

## File modificati

## Decisioni adottate

### `conflitti-merge-risolti.md` — Risoluzione Conflitti di Merge in Modulo GDPR


# Risoluzione Conflitti di Merge in Modulo GDPR

## Problema

Durante lo sviluppo del modulo GDPR, sono stati identificati diversi file con conflitti di merge non risolti. Questi conflitti erano indicati dalla presenza di marcatori  nel codice sorgente. I conflitti non risolti impedivano la corretta esecuzione del codice e causavano errori durante l'analisi statica con PHPStan.

I file principali con conflitti erano:
- `Modules/Gdpr/app/Models/Treatment.php`
- `Modules/Gdpr/app/Models/Profile.php`

## Analisi

L'analisi dei file ha rivelato molteplici conflitti di merge non risolti, principalmente riguardanti:

1. Annotazioni PHPDoc dei modelli
2. Definizione delle proprietà
3. Documentazione delle relazioni

### Tipologie di Conflitti Riscontrati

### `consent-packages-research-1.md` — Research: GDPR & Legal Consent Packages


# Research: GDPR & Legal Consent Packages

This document analyzes two popular Laravel consent packages, capturing technical logic and deeper philosophical considerations.

---

title: "consent packages research 1"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "consent packages research 1"
issues: []
discussions: []
## 1. MaizeTech Laravel Legal Consent

### Overview
- Provides flexible, database-driven legal consent management.
- Supports multiple consent types (privacy, terms, marketing).

### `consents.md` — consents


https://packagist.org/packages/dialect/laravel-gdpr-compliance

https://github.com/papertank/origami-consent

https://github.com/foothing/laravel-gdpr-consent

https://github.com/maize-tech/laravel-legal-consent




### `cookie_consent.md` — Cookie Consent


# Cookie Consent

---
title: "cookie consent"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "cookie consent"
issues: []
discussions: []
module: theme
topic: cookie_consent
canonical: ../../../Themes/docs/shared-components/cookie-consent.md
---

See canonical documentation: ../../../Themes/docs/shared-components/cookie-consent.md

### `core-functionality.md` — core-functionality


See canonical documentation: ../../../Themes/docs/shared-components/.gitkeep

### `coverage.md` — Code Coverage: Gdpr


# Code Coverage: Gdpr

**Lines Coverage:** N/A (Failed to parse)
**Test Exit Code:** 2

## Output

```text
──────────────────────────────────────────────────────────────────────────  
   FAILED  Modules\Gdpr\tests\Unit\Models\GdprConsentTest…   BindingResolutionException   
  Target class [config] does not exist.

  at vendor/laravel/framework/src/Illuminate/Container/Container.php:1122
    1118▕             }
    1119▕         }
    1120▕ 
    1121▕         try {
  ➜ 1122▕             $reflector = new ReflectionClass($concrete);
    1123▕         } catch (ReflectionException $e) {

### `custom-404-page-1.md` — custom-404-page-1


See canonical documentation: ../../../Themes/docs/shared-components/custom-404-page-1.md

### `customization.md` — customization


See canonical documentation: ../../../Themes/docs/shared-components/.gitkeep

### `customizing-your-site.md` — Customizing Your Site {#customizing}

# Customizing Your Site {#customizing}

## Styles

This starter template comes pre-loaded with [Tailwind CSS](https://tailwindcss.com), a utility CSS framework that allows you to customize and build complex designs without touching a line of CSS. There are also a few base Sass files in the `/source/_assets/sass` folder, set up with the expectation that you can add any custom CSS into `_documentation.scss`.

> You can re-work the architecture of the Sass includes any way you’d like; just make sure to keep the `@tailwind` references in your final files.

```scss
// source/_assets/sass/main.scss

@tailwind preflight;
@tailwind components;

// Code syntax highlighting,
// powered by https://highlightjs.org
@import '~highlight.js/styles/a11y-light.css';

@import 'base';
@import 'navigation';

### `cyclomatic-complexity-report.md` — Cyclomatic Complexity Report - Module: Gdpr


# Cyclomatic Complexity Report - Module: Gdpr

**Analyzer:** Super Mucca 🐮

---

title: "cyclomatic complexity report"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "cyclomatic complexity report"
issues: []
discussions: []
## 📊 Summary Statistics

| Metric | Value |
|--------|-------|
| Total PHP Files | 98 |

### `data-models.md` — data-models


See canonical documentation: ../../../Themes/docs/shared-components/.gitkeep

### `database-testing-configuration.md` — Database Testing Configuration for GDPR Module


# Database Testing Configuration for GDPR Module

## CRITICAL: Database Configuration Rules

**⚠️ LEGGI QUESTO PRIMA DI QUALSIASI MODIFICA ALLE CONFIGURAZIONI DATABASE:**

1. **MAI forzare le connessioni** con `config()` in CreatesApplication
2. **MAI inventare variabili environment** come `NOTIFY_DB_DATABASE`, `GDPR_DB_DATABASE`
3. **MAI aggiungere connessioni hardcode** in `config/database.php`
4. **MAI eseguire migrate in TestCase setUp()** - Vedi [TestCase Setup Rules](../xot/docs/testcase-setup-critical-rules.md)

Vedi [Critical Rules](../xot/docs/database-configuration-critical-rules.md) per dettagli completi.

## .env.testing Configuration (CRITICAL)

### ❌ WRONG APPROACH (NEVER DO THIS)

```bash
# WRONG - Do NOT invent new environment variables

### `dependencies.md` — Dependencies (Module Gdpr)


# Dependencies (Module Gdpr)

Canonical dependency map:

- [../../../../docs/dependencies.md](../../../../docs/dependencies.md)

Module/theme specific notes:

- (add notes here when a dependency is directly used by this module/theme)

Installed packages index:

- [../../../../docs/packages/index.md](../../../../docs/packages/index.md)

### `dependency-intelligence.md` — Dependency Intelligence - Module Gdpr


# Dependency Intelligence - Module Gdpr

Aggiornato da `composer show` il 2026-03-02.

## Runtime dependencies (`require`)

| Package | Constraint | Installed | Area |
|---|---|---|---|
| `statikbe/laravel-cookie-consent` | `^1.0` | `1.11.4` | `application-support` |

## Dev dependencies (`require-dev`)

| Package | Constraint | Installed | Area |
|---|---|---|---|
| _(none)_ | - | - | - |

## Declared but missing from installed set

- Nessun pacchetto mancante nel lock corrente.

### `development/roadmap/backup-dati.md` — backup-dati


See canonical documentation: ../../../../../Themes/docs/shared-components/.gitkeep

### `docs-health.md` — Docs Health - Gdpr


# Docs Health - Gdpr

## Snapshot

- Scope directory: laravel/Modules/Gdpr/docs
- Markdown files (top-level in this docs folder): 135
- Has canonical index 00-index.md: yes
- Has README.md: yes

## Confidence Checklist

- [ ] 00-index links only canonical docs (no obsolete duplicates)
- [ ] README and 00-index are coherent and do not diverge
- [ ] New docs use stable names (no dates in filename)
- [ ] Deprecated docs are explicitly marked and linked to canonical replacements
- [ ] Every technical decision has one canonical reference doc

## Canonical Rules


### `duplicate-files-to-remove.md` — File Duplicati da Eliminare - Modulo Gdpr


# File Duplicati da Eliminare - Modulo Gdpr

## 🗑️ File da Eliminare (Case Sensitivity)

```bash
# Elimina file lowercase (duplicati)
rm Modules/Gdpr/tests/Feature/conflictresolutiontest.php
```

## ✅ File da Mantenere

```bash
# Mantieni file UpperCamelCase (corretto PSR-4)
Modules/Gdpr/tests/Feature/ConflictResolutionTest.php
```

## 📜 Regola

**File PHP con classi DEVONO usare UpperCamelCase (PascalCase) identico al nome della classe (PSR-4).**

### `duplicate-methods-analysis.md` — Analisi Metodi Duplicati - Modulo Gdpr


# Analisi Metodi Duplicati - Modulo Gdpr

**Totale Gruppi di Duplicati**:

## Sommario Esecutivo

Questo documento identifica i metodi duplicati nel modulo **Gdpr** che potrebbero beneficiare di refactoring.

### Statistiche

| Tipo Refactoring | Conteggio |
|------------------|----------:|
| **Trait** | 0 |
| **Base Class** | 0 |
| **Interface** | 1 |
| **Altro** | 0 |

## Dettaglio Metodi Duplicati


### `filament-5x-compatibility.md` — Filament 5.x compatibility - modulo Gdpr


# Filament 5.x compatibility - modulo Gdpr

**Versione Filament:** v5.2.1

## Stato compatibilità

Il modulo Gdpr è **compatibile** con Filament 5.x. Nessun breaking change funzionale.

## Regole architetturali

Tutte le classi Filament **devono** estendere le classi `XotBase*` (vedi [regole Xot](../../Xot/docs/filament-5-laraxot-rules.md)).


## Inclusione nei Blade View

Per includere un widget Filament (che è un componente Livewire) all'interno di una vista Blade o di una pagina Folio, **non** usare la sintassi del tag `<livewire:module::widget-name />` a meno che non sia esplicitamente registrato. 

La sintassi corretta e sicura per Filament 5.x è l'uso diretto della classe:


### `filament-resources-1.md` — Filament Resources - Modulo GDPR


# Filament Resources - Modulo GDPR

## Panoramica

Questo documento descrive le risorse Filament disponibili nel modulo GDPR e come utilizzarle.

## Risorse Disponibili

### 1. ConsentResource

Gestisce i consensi degli utenti per il trattamento dei dati personali.

#### Funzionalità

- Creazione e modifica dei consensi
- Visualizzazione dello storico dei consensi
- Gestione delle revoche
- Tracciamento delle modifiche


### `filament-resources.md` — Filament Resources - Modulo GDPR


# Filament Resources - Modulo GDPR

## Panoramica

Questo documento descrive le risorse Filament disponibili nel modulo GDPR e come utilizzarle.

## Risorse Disponibili

### 1. ConsentResource

Gestisce i consensi degli utenti per il trattamento dei dati personali.

#### Funzionalità

- Creazione e modifica dei consensi
- Visualizzazione dello storico dei consensi
- Gestione delle revoche
- Tracciamento delle modifiche


### `filament-v4-upgrade.md` — GDPR Module - Filament v4 Upgrade


# GDPR Module - Filament v4 Upgrade

## Overview

The GDPR module manages privacy compliance and consent tracking. This document outlines the specific upgrade considerations for Filament v4.

## Key Components Affected

### Resources
- `ConsentResource` - Privacy consent management
- `ProfileResource` - User profile privacy settings
- `EventResource` - Privacy event logging
- `TreatmentResource` - Data processing treatment records

### Forms & Tables
- Multi-language consent forms
- Privacy dashboard widgets
- Event logging tables
- Complex relationship handling

### `filament-version.md` — Filament Version Declaration — Gdpr


# Filament Version Declaration — Gdpr

**Current Version**: Filament v5 (Livewire v4 + Schemas)

This module/theme is developed against **Filament v5**.

All resources, forms, tables, infolists, widgets and actions must follow the v5 + XotBase patterns documented in:

- `docs/wiki/rules/filament-rules-summary.md`
- `docs/wiki/memories/filament-version-policy.md`
- `laravel/Modules/Xot/docs/filament-5-laraxot-rules.md`

**Legacy v4 documents** in this folder (if any) are historical only and must not be used as current reference.

**Last verified**: 2026-05-21

**Firmato:** Cursor Agent (Composer) — template propagato ai package `docs/`

### `filament.md` — filament


https://github.com/andrewdwallo/filament-companies


### `file-naming-rules.md` — file-naming-rules


See canonical documentation: ../../../Themes/docs/shared-components/file-naming-rules.md

### `folio-volt-best-practices.md` — folio-volt-best-practices


See canonical documentation: ../../../Themes/docs/shared-components/folio-volt-best-practices.md

### `gdpr-compliance-roadmap.md` — GDPR Module - Comprehensive Data Protection & Compliance System


# GDPR Module - Comprehensive Data Protection & Compliance System

## Overview

The GDPR module provides enterprise-grade General Data Protection Regulation (GDPR) compliance features including consent management, data processing records, rights management, and automated compliance workflows for Laravel applications.

## Current Implementation Status

### 🔴 **State**: Basic/Placeholder  
**Completion**: 5%  
**Priority**: Critical  
**Estimated Development Time**: 10-12 weeks

### Existing Structure
```
Modules/Gdpr/
├── app/
│   ├── Models/
│   │   ├── ConsentRecord.php     (Basic)

### `gdpr-module-overview.md` — GDPR Module - Overview e Business Logic


# GDPR Module - Overview e Business Logic

**Status**: PHPStan Level 10 ✅ (82 files, 0 errori)
**Data Verifica**: 16 Dicembre 2025

---

title: "gdpr module overview"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "gdpr module overview"
issues: []
discussions: []
## 🎯 Scopo Business

Il modulo **GDPR** fornisce gestione completa della conformità al Regolamento Generale sulla Protezione dei Dati (GDPR/RGPD).


### `gdpr-pdf-reports.md` — GDPR PDF Reports - HTML2PDF Integration


# GDPR PDF Reports - HTML2PDF Integration

## 📋 Overview

Guida completa per generare report PDF di conformità GDPR utilizzando HTML2PDF con integrazione nativa nel modulo GDPR.

---

title: "gdpr pdf reports"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "gdpr pdf reports"
issues: []
discussions: []
## 🎯 Funzionalità PDF GDPR

### 1. Report Conformità Completo

### `getting-started.md` — GDPR Module - Getting Started


# GDPR Module - Getting Started

This module handles GDPR compliance and data protection features.

### `google-analytics-1.md` — google-analytics-1


https://plausible.io/

### `google-analytics.md` — google-analytics


https://plausible.io/


### `google_analytics.md` — Google Analytics


# Google Analytics

---
title: "google analytics"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "google analytics"
issues: []
discussions: []
module: theme
topic: google_analytics
canonical: ../../../Themes/docs/shared-components/google-analytics.md
---

See canonical documentation: ../../../Themes/docs/shared-components/google-analytics.md

### `guida-migrazione-step-by-step.md` — guida-migrazione-step-by-step


See canonical documentation: ../../../Themes/docs/shared-components/.gitkeep

### `implementation-guide-1.md` — GDPR Consent Implementation Guide


# GDPR Consent Implementation Guide

## Overview
This guide outlines the implementation of GDPR consent management in the application, following the project's architectural patterns and requirements.

## Prerequisites

- Laravel 10.x
- PHP 8.2+
- MySQL 8.0+ or PostgreSQL 13+

## Installation

### 1. Install the Package

```bash
composer require maize-tech/laravel-legal-consent
```


### `implementation.md` — implementation


See canonical documentation: ../../../Themes/docs/shared-components/implementation-guide-1.md

### `integration.md` — integration


See canonical documentation: ../../../Themes/docs/shared-components/.gitkeep

### `lang-link-1.md` — Collegamento alle Traduzioni del Modulo Gdpr


# Collegamento alle Traduzioni del Modulo Gdpr

Questo modulo utilizza le traduzioni centralizzate nel modulo [Lang](../../Lang/docs/).

Consulta la documentazione delle traduzioni:
- [Introduzione alle Traduzioni](../../Lang/docs/introduction.md)
- [Struttura delle Traduzioni](../../Lang/docs/structure.md)
- [Gestione dei File di Lingua](../../Lang/docs/module-lang.md)

## Collegamento Bidirezionale

Per ogni risorsa o campo localizzato, vedi anche il file corrispondente in questo modulo e la relativa sezione in [Lang](../../Lang/docs/).

> Aggiorna entrambi i riferimenti se aggiungi nuove chiavi di traduzione o modifichi la struttura.

## Collegamenti tra versioni di lang-link.md

* [Activity/docs/lang-link.md](../../Activity/docs/lang-link.md)
* [Cms/docs/lang-link.md](../../Cms/docs/l

### `lang-link.md` — lang-link


See canonical documentation: ../../../Themes/docs/shared-components/algolia-docsearch-Modules.md

### `lang_link.md` — lang_link


See canonical documentation: ../../../Themes/docs/shared-components/.gitkeep-Modules

### `laravel-13-upgrade.md` — Upgrade Laravel 13 - Gdpr 🐄✨


# Upgrade Laravel 13 - Gdpr 🐄✨

## 🎯 Visione Architetturale
L'upgrade a Laravel 13 per il modulo **Gdpr** non è un mero aggiornamento tecnico, ma un atto di purificazione zen. Seguendo i dettami della **Super Mucca**, ogni riga di codice è stata meditata per raggiungere la massima indipendenza.

## 🧘 Principi Applicati
1.  **Isolamento (SOLID)**: Il modulo dichiara ora esplicitamente le proprie dipendenze, riducendo l'accoppiamento con il core.
2.  **Semplicità (KISS)**: Rimossi i wrapper obsoleti e le dipendenze ridondanti.
3.  **Memoria (Documentation)**: Questo documento funge da memoria persistente dell'evoluzione del modulo.

## 🛠️ Modifiche Eseguite
- [x] **PHP ^8.4**: Allineamento ai requisiti di Laravel 13.
- [x] **composer.json**: Aggiornato con `laravel/framework: ^13.0` e `nwid

### `launch-plan.md` — Product Launch Plan: Gdpr Module


# Product Launch Plan: Gdpr Module

## 🚀 Launch Overview
- **Launch Date:** Q2 2026
- **Launch Lead:** @CoreTeam

## 🎯 Launch Goals
- Deploy stable version of Gdpr Module.

### `mcp-configuration.md` — MCP Server Configuration - Gdpr Module


# MCP Server Configuration - Gdpr Module


**Status**: ✅ Configured
**MCP Servers**: Asana, ClickUp, Filesystem, Database, Redmine (Planned)

---

title: "mcp configuration"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "mcp configuration"
issues: []
discussions: []
## 📋 Overview

The Gdpr module's MCP configuration enables AI assistants to interact with:

### `mcp-server-recommended.md` — MCP Server Consigliati per il Modulo Gdpr


# MCP Server Consigliati per il Modulo Gdpr

## Scopo del Modulo
Gestione privacy, consensi e compliance GDPR.

## Server MCP Consigliati
- `filesystem`: Per archiviazione consensi e log privacy.
- `memory`: Per gestione temporanea delle sessioni di consenso.

## Configurazione Minima Esempio
```json
{
  "mcpServers": {
    "filesystem": { "command": "npx", "args": ["-y", "@modelcontextprotocol/server-filesystem"] },
    "memory": { "command": "npx", "args": ["-y", "@modelcontextprotocol/server-memory"] }
  }
}
```


### `mcp_server_recommended.md` — mcp_server_recommended


See canonical documentation: ../../../Themes/docs/shared-components/mcp-server-recommended-Modules.md

### `merge-conflict-files-list.md` — merge-conflict-files-list


See canonical documentation: ../../../Themes/docs/shared-components/merge-conflict-files-list.md

### `merge-conflicts-list.md` — merge-conflicts-list


See canonical documentation: ../../../Themes/docs/shared-components/merge-conflicts-list.md

### `metodiuplicati-analisi.md` — metodiuplicati-analisi


See canonical documentation: ../../../Themes/docs/shared-components/metodi-duplicati-analisi-Modules.md

### `migration-patterns.md` — migration-patterns


See canonical documentation: ../../../Themes/docs/shared-components/.gitkeep

### `migrations.md` — Migrazioni Modulo GDPR


# Migrazioni Modulo GDPR

## Panoramica
Il modulo GDPR utilizza migrazioni per gestire la struttura del database necessaria per il tracciamento dei consensi, l'esportazione dei dati e altre funzionalità GDPR.

## Struttura Database

### Tabella Consensi
```php
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Modules\Xot\Database\Migrations\XotBaseMigration;

return new class extends XotBaseMigration
{
    public function up(): void
    {
        Schema::create('gdpr_consents', function (Blueprint $table) {
            $table->id();

### `migrazione-filament-4.md` — migrazione-filament-4


See canonical documentation: ../../../Themes/docs/shared-components/.gitkeep

### `migrazione-filament.md` — migrazione-filament


See canonical documentation: ../../../Themes/docs/shared-components/.gitkeep

### `model-factory-seeder-audit.md` — model-factory-seeder-audit


See canonical documentation: ../../../Themes/docs/shared-components/.gitkeep

### `models-factory-seeder-analysis.md` — models-factory-seeder-analysis


See canonical documentation: ../../../Themes/docs/shared-components/.gitkeep

### `module-analysis.md` — Gdpr Module Analysis


# Gdpr Module Analysis

## Scopo
Conformità GDPR completa con gestione consensi, privacy policy, diritti utente (accesso, rettifica, cancellazione, portabilità) e data breach notification.

## Religione
- **Consent granular**: ogni finalità di trattamento richiede consenso separato
- **Proof of consent**: ogni consenso è logged con timestamp, IP, versione policy
- **Right to erasure**: cancellazione dati che rimuove PII senza violare obblighi legali
- **Data portability**: export in formato machine-readable (JSON/CSV)
- **Privacy by design**: i dati personali sono marcati e tracciati
- **Retention policies**: cancellazione automatica dopo retention period

## Filosofia
- **Il consenso non è un checkbox**: è un contratto tra titolare e interessato
- **Minimizzazione dati**: solo i dati nec

### `module-gdpr-1.md` — Modulo GDPR


# Modulo GDPR

## Informazioni Generali
- **Nome**: `laraxot/module_gdpr_fila5`
- **Descrizione**: Modulo per la gestione della conformità GDPR e privacy
- **Namespace**: `Modules\Gdpr`
- **Repository**: https://github.com/laraxot/module_gdpr_fila5.git

## Service Providers
1. `Modules\Gdpr\Providers\GdprServiceProvider`
2. `Modules\Gdpr\Providers\Filament\AdminPanelProvider`

## Struttura
```
app/
├── Filament/       # Componenti Filament
├── Http/           # Controllers e Middleware
├── Models/         # Modelli del dominio
├── Providers/      # Service Providers

### `module-gdpr.md` — module-gdpr


See canonical documentation: ../../../Themes/docs/shared-components/.gitkeep

### `multi-language-translation-guidelines.md` — Multi-Language Translation Guidelines for Laravel Pizza


# Multi-Language Translation Guidelines for Laravel Pizza

> **Superato (2026-11-19).** I testi di registrazione descritti qui venivano da un altro progetto e sono stati tolti dal modulo, che e' condiviso e deve restare neutro. Cosa possiede il modulo e cosa il tema: [register-widget-copy-ownership.md](register-widget-copy-ownership.md). Storia: [stories/register-copy-project-agnostic.story.md](stories/register-copy-project-agnostic.story.md).


## Overview
Complete guide for implementing and maintaining multi-language translations in the Laravel Pizza project following Laraxot patterns.

## Philosophy
- **No Hardcoded Strings:** All text must use translation keys
- **Consistent Structure:** Follow Laraxot translation key patterns
- **6 Languages:** Italian (it), English (en), German (de)

### `navigation.md` — navigation


See canonical documentation: ../../../Themes/docs/shared-components/.gitkeep

### `nestedset-migration-best-practices.md` — NestedSet Migration Best Practices - GDPR Module


# NestedSet Migration Best Practices - GDPR Module

## Overview

Questo documento descrive le best practices per implementare migrazioni con strutture ad albero (nested sets) nel modulo GDPR utilizzando il pacchetto `kalnoy/laravel-nestedset`.

## Pattern per Categorie di Trattamento

```php
<?php

use Illuminate\Database\Schema\Blueprint;
use Kalnoy\Nestedset\NestedSet;
use Modules\Xot\Database\Migrations\XotBaseMigration;

return new class extends XotBaseMigration
{
    protected ?string $model_class = \Modules\Gdpr\Models\TreatmentCategory::class;


### `optimization-analysis.md` — optimization-analysis


See canonical documentation: ../../../Themes/docs/shared-components/.gitkeep

### `ottimizzazioni-correzioni.md` — ottimizzazioni-correzioni


See canonical documentation: ../../../Themes/docs/shared-components/.gitkeep

### `ottimizzazioni-gdpr.md` — Ottimizzazioni Modulo Gdpr


# Ottimizzazioni Modulo Gdpr

## Principi DRY + KISS Applicati

### Analisi Situazione Attuale

Il modulo Gdpr presenta **duplicazioni massive** con 50+ file di documentazione con pattern sistematici di duplicazione.

#### Violazioni DRY Critiche:
- **File duplicati sistematici**: Ogni file ha versioni dash e underscore
- **Cookie consent files**: `cookie-consent.md` + `cookie_consent.md` contengono solo 5 URLs
- **Conflict resolution**: Multiple file su stessi git conflicts
- **MCP recommendations**: Stesse raccomandazioni ripetute ovunque

#### Violazioni KISS Critiche:
- **Over-segmentation**: Troppi file piccoli per concetti semplici
- **Navigation complexity**: Difficile trovare informazioni in 50+ file
- **Inconsistent naming**: Mix selvaggio dash/underscore
- **Minimal content file

### `packages/activity-log.md` — activity-log


See canonical documentation: ../../../../Themes/docs/shared-components/.gitkeep

### `packages/analytics.md` — analytics


See canonical documentation: ../../../../Themes/docs/shared-components/.gitkeep

### `packages/backup.md` — backup


See canonical documentation: ../../../../Themes/docs/shared-components/.gitkeep

### `packages/permissions.md` — permissions


See canonical documentation: ../../../../Themes/docs/shared-components/.gitkeep

### `packages/privacy-policy.md` — privacy-policy


See canonical documentation: ../../../../Themes/docs/shared-components/.gitkeep

### `packages/privacy.md` — privacy


See canonical documentation: ../../../../Themes/docs/shared-components/.gitkeep

### `packages/security.md` — security


See canonical documentation: ../../../../Themes/docs/shared-components/.gitkeep

### `packages.md` — packages


See canonical documentation: ../../../Themes/docs/shared-components/.gitkeep

### `performance/bottlenecks.md` — bottlenecks


See canonical documentation: ../../../../Themes/docs/shared-components/.gitkeep

### `philosophy.md` — Gdpr Module: Privacy & Compliance


# Gdpr Module: Privacy & Compliance

> **Data Protection & Cookie Consent** — GDPR, CCPA, consent tracking, data export/deletion.

---

title: "philosophy"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "philosophy"
issues: []
discussions: []
## Zen

**"User owns their data. Ask permission, log the answer, enable deletion."**

---

### `phpmd-report.md` — Phpmd Report


# Phpmd Report

./laravel/Modules/Gdpr/tests/TestCase.php:37  UnusedFormalParameter  Avoid unused parameters such as '$app'.

### `phpstan-analysis-gdpr.md` — PHPStan Analysis - Gdpr Module


# PHPStan Analysis - Gdpr Module

## 📊 Status

**PHPStan Level 10**: ✅ **PASSED** - No errors found

**Last Analysis**: [DATE]

## 🎯 Module Overview

- **Module**: Gdpr
- **Purpose**: GDPR compliance, consent management, and data protection
- **PHPStan Status**: ✅ Fully Compliant (57 initial errors resolved)

## 📈 Progress History

### Historical Status (from documentation)
- **Initial Errors**: 57
- **Progress ([DATE])**: 68% reduction (39 errors fixed)

### `phpstan-complete-fixes.md` — PHPStan Complete Fixes 2025 - Gdpr Module


# PHPStan Complete Fixes 2025 - Gdpr Module

**Status**: ✅ **COMPLETATO CON SUCCESSO**
**Livello PHPStan**: 10
**Errori**: 0

## 🎯 Obiettivo
Questo documento descrive la correzione completa di tutti gli errori PHPStan nel modulo Gdpr raggiungendo la conformità al livello 10.

## 📋 Riepilogo Interventi

### Conflitti Git Risolti
- Risolti conflitti di merge in 3 file del modulo Gdpr:
  - `app/Filament/Resources/ConsentResource.php`
  - `database/migrations/2024_01_01_000005_create_consents_table.php`
  - `tests/Unit/Models/BaseModelTest.php`

### Moduli Dipendenti Ripristinati
- Ripristinato modulo Notify da commit pulito (a330268e7) per risolvere conflitti

### `phpstan-merge-conflicts-roadmap.md` — Roadmap: Risoluzione Merge Conflicts e PHPStan Errors - Modulo GDPR


# Roadmap: Risoluzione Merge Conflicts e PHPStan Errors - Modulo GDPR

**Status**: 🔴 Bloccante - Merge Conflicts da Risolvere
**Priorità**: CRITICA - Blocca esecuzione PHPStan
**Metodologia**: Super Mucca - La Litigata Interna

---

title: "phpstan merge conflicts roadmap"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "phpstan merge conflicts roadmap"
issues: []
discussions: []
## 🔴 Problema Critico Identificato

### `phpstan-phpdoc-migration-errors-roadmap.md` — Gdpr Module - PHPStan PHPDoc & Migration Errors Resolution Roadmap


# Gdpr Module - PHPStan PHPDoc & Migration Errors Resolution Roadmap

**Stato**: 🟡 In Attesa di Implementazione
**Priorità**: ALTA (16 errori PHPDoc + 3 errori Migration)
**Metodologia**: Super Mucca - Analisi Profonda della Causa Radice
**Errori Totali**: 19 errori in 4 file

---

title: "phpstan phpdoc migration errors roadmap"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "phpstan phpdoc migration errors roadmap"
issues: []
discussions: []
## 🎯 Obiettivo


### `phpstan-report.md` — Phpstan Report


# Phpstan Report

Note: Using configuration file ./laravel/phpstan.neon.
  0/79 [░░░░░░░░░░░░░░░░░░░░░░░░░░░░]   0%[1G[2K 20/79 [▓▓▓▓▓▓▓░░░░░░░░░░░░░░░░░░░░░]  25%[1G[2K 40/79 [▓▓▓▓▓▓▓▓▓▓▓▓▓▓░░░░░░░░░░░░░░]  50%[1G[2K 59/79 [▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓░░░░░░░░]  74%[1G[2K 79/79 [▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓] 100%


 [OK] No errors                                                                                           

### `phpstan-roadmap.md` — PHPStan Roadmap - Gdpr Module


# PHPStan Roadmap - Gdpr Module

> **Date**: [DATE]
> **Status**: ✅ Fully Compliant (Level 10)
> **Errors**: 0

## Current Status
The **Gdpr** module is fully compliant with PHPStan Level 10. No errors were reported in the latest analysis.

## Maintenance Strategy
1.  **Strict Typing**: Ensure all new code uses strict types (`declare(strict_types=1);`).
2.  **Regular Checks**: Run PHPStan before every commit.
3.  **Documentation**: Keep PHPDocs up-to-date for complex types.

## Future Goals
- Maintain 0 errors.
- Periodic review of ignored errors (if any exist in `phpstan.neon`, though none should).

### `ponytail-audit-over-engineering.md` — Ponytail audit — Gdpr (over-engineering)


# Ponytail audit — Gdpr (over-engineering)

**Ultimo run:** 2026-06-30  
**Hub:** [../../../../docs/audit/ponytail-audit.md](../../../../docs/audit/ponytail-audit.md)
**Remediation:** [../../../../docs/project/ponytail-audit-remediation.md](../../../../docs/project/ponytail-audit-remediation.md)
**GitHub monorepo:** [Issue #221](https://github.com/laraxot/base_predict_fila5/issues/221) · [Discussion #222](https://github.com/laraxot/base_predict_fila5/discussions/222) · [Discussion #228](https://github.com/laraxot/base_predict_fila5/discussions/228)

## Esito run 2026-06-30

Lean già sul perimetro codice principale. Nessun finding P0–P1 nel run repo-wide.

Eventuali voci storiche (ActivityLogger, contratti Geo) sono in [docs/audit/ponytail-audit.md](../../../../docs/audit/ponytail-audit.md

### `product-launch-plan.md` — Gdpr - Product Launch Plan


# Gdpr - Product Launch Plan

> Piano di lancio. Modulo.
> Launch readiness stimata: 66%.

## Obiettivo del lancio

Rilasciare **Gdpr** in modo controllato, misurabile e coerente con il suo ruolo: consensi, privacy e conformita' normativa.

## Audience interna

- owner di modulo o tema
- admin/operatori
- sviluppatori che dipendono dal componente

## Criteri di readiness

- PRD e roadmap aggiornati
- test critici verdi

### `product-requirements.md` — Product Requirements Document (PRD)


# Product Requirements Document (PRD)

## Metadata

| Campo | Valore |
|-------|--------|
| **Version** | 1.0.0 |
| **Status** | Approved |
| **
| **Owner** | Legal/Compliance Team |
| **Module** | Gdpr |
| **Repository** | laraxot/module_gdpr_fila5 |

---

title: "product requirements"
type: note
tags: [documentation]
created: 2026-09-26

### `product-roadmap.md` — Gdpr - Product Roadmap


# Gdpr - Product Roadmap

> Documento vivente. Modulo.
> Maturita' stimata: 66% implementato, 34% gap residuo.

## Visione di avanzamento

Questo roadmap traduce il PRD in sequenza di rilascio per **Gdpr**, che nel progetto copre: consensi, privacy e conformita' normativa.

## Orizzonte 0-30 giorni

- chiudere i gap P0 descritti in [PRD](prd.md)
- riallineare codice, test e documentazione
- rimuovere le ambiguita' tra stato reale e stato percepito

## Orizzonte 30-90 giorni

- consolidare test, osservabilita' e metriche
- completare le superfici utente o admin critiche

### `product-strategy.md` — Gdpr - Product Strategy


# Gdpr - Product Strategy

> Strategia prodotto. Modulo.
> Allineamento strategico stimato: 66%.

## Missione

Portare **Gdpr** a uno stato in cui il progetto ottiene un vantaggio netto e misurabile su questa area: consensi, privacy e conformita' normativa.

## Problema da risolvere

- chiarire il ruolo del componente nel sistema
- evitare sovrapposizioni con altri moduli o temi
- rendere il valore del componente esplicito e verificabile

## Principi strategici

- DRY: riuso prima di duplicare
- KISS: superfici semplici e veritiere

### `provider-fix.md` — GdprServiceProvider fix - 2026-03-02


# GdprServiceProvider fix - 2026-03-02

## Problem

Running `php laravel/artisan boost:add-skill jeffallan/claude-skills --skill laravel-specialist` caused a PHP fatal error:

```
Cannot use function Safe\realpath as realpath because the name is already in use
in GdprServiceProvider.php on line 12
```

## Root cause

`GdprServiceProvider.php` had a duplicate `use` statement for `Safe\realpath`:

```php
// Before (broken)
use function Safe\realpath;
use function Safe\realpath;  // duplicate line

### `queueable-actions.md` — Queueable Actions — Gdpr Module Doctrine


# Queueable Actions — Gdpr Module Doctrine

> The full doctrine lives in `Modules/Xot/docs/queueable-actions.md`.
> This module follows the same rules.

## Rules

1. Every class under `app/Actions/` is a [Spatie Laravel Queueable Action](https://github.com/spatie/laravel-queueable-action).
2. The only public entry point is `execute()`.
3. No repository pattern — no `*Repository` classes, no repository injection.
4. No inline `new ...Action` or `new ...Repository` in constructor default parameters.
5. Retire files by renaming with `.old` suffix; do not `rm` and do not create `archive/` directories.
6. YAGNI: reuse existing code, prefer stdlib/native Laravel, keep it minimal.

## Example

```php
<?php


### `r8-gdpr-register-widget-wins.md` — R8 religion applied — Gdpr RegisterWidget wins (Gdpr module)


# R8 religion applied — Gdpr RegisterWidget wins (Gdpr module)

> Modulo: `Gdpr` · Autore: opencode (MiniMax-M3) · Issue tracking: base #264

## La regola (R8)

**Per produzione italiana, usare `Modules\Gdpr\Filament\Widgets\Auth\RegisterWidget` (con `privacy_accepted`/`terms_accepted`/`marketing_consent`).**

User `RegisterWidget` resta come fallback dev (senza Gdpr attivo, es. CI/test).

## Perché (Tip 019 — why-not-what)

**Garante della Privacy italiano (Reg. UE 2016/679 GDPR, D.Lgs 196/2003 modificato da D.Lgs 101/2018)** richiede per qualunque raccolta dati personali:

1. **Consenso esplicito, libero, informato, specifico** (art. 7 GDPR)
2. **Consenso separato per finalità distinte** (marketing ≠ servizio) — art. 7 §2
3. **Prova del consenso** (accountability) — art. 5 §2
4. **Revoc

### `readme-en.md` — 🔒 Gdpr — English presentation


# 🔒 Gdpr — English presentation

[![Domain-GDPR](https://img.shields.io/badge/Domain-GDPR%20Compliance-37474F.svg)](#)
[![Laravel 12](https://img.shields.io/badge/Laravel-12-red.svg)](https://laravel.com/)
[![Filament 5](https://img.shields.io/badge/Filament-5-ffab00.svg)](https://filamentphp.com/)
[![PHP 8.4+](https://img.shields.io/badge/PHP-8.4+-777BB4.svg)](https://php.net/)
[![PHPStan Level 10](https://img.shields.io/badge/PHPStan-Level%2010-brightgreen.svg)](https://phpstan.org/)
[![PSR-12](https://img.shields.io/badge/Code-PSR--12-blue.svg)](https://www.php-fig.org/psr/psr-12/)
[![Strict Types](https://img.shields.io/badge/PHP-strict__types-1-informational.svg)](#)
[![Laraxot Modules](https://img.shields.io/badge/Architecture-Modular-purple.svg)](#)
[![FixCity Platform](https://img

### `redundancy-audit.md` — Gdpr redundancy audit 2026-05-21


# Gdpr redundancy audit 2026-05-21

Static metrics: 626 files scanned, 8 case-only groups, 26 duplicate hash groups, 0 duplicate FQCN.

Findings:
- Case-only docs: `index.md`/`index.md`, `schema.md`/`schema.md`, `metodi_duplicati_analisi.md` variants.
- Case-only test file: `ConflictResolutionTest.php`/`conflictresolutiontest.php`.
- `cloudflare.md` exists both at module root and under `docs/`.
- Large docs cluster has many byte-identical placeholders or duplicate pages across architecture, roadmap, packages, privacy, backup, analytics, and integration topics.

Risk:
- QMD/search may surface placeholder duplicates instead of maintained GDPR policy docs.
- Case-only tests are cross-platform fragile.

Suggested cleanup order:
1. Normalize docs to lowercase-kebab-case and one active path.
2.

### `redundancy-report.md` — Redundancy Report — Modulo Gdpr


- Inventario [ridondanze cross-modulo](../docs/redundancy-report.md)
- Concetti [ridondanze cross-cutting](../Xot/docs/wiki/concepts/ridondanze-cross-cutting-codebase.md)

# Redundancy Report — Modulo Gdpr

> Generato: 2026-05-21 | Analisi automatica deep-scan

## Problemi Trovati

### 1. 🔴 ConsentResource — Duplicato completo (Cluster vs Standalone)

L'intera struttura ConsentResource esiste in **due copie**:

| Componente | Cluster (`Clusters/Profile/Resources/`) | Standalone (`Resources/`) |
|------------|----------------------------------------|--------------------------|
| ConsentResource.php | ✅ | ✅ duplicato |
| Pages/CreateConsent.php | ✅ | ✅ duplicato |
| Pages/EditConsent.php | ✅ | ✅ duplicato |
| Pages/ListConsents.php | ✅ | ✅ duplicato |

### `register-action-refactoring.md` — Architectural Refactoring: Implementing Spatie Queueable Actions


# Architectural Refactoring: Implementing Spatie Queueable Actions

This document outlines the strategy and implementation plan for refactoring various methods into Spatie Queueable Actions across the application, with an initial focus on the `Gdpr` module, particularly the `RegisterWidget`. This refactoring adheres to the Laraxot principle of preferring Queueable Actions over traditional service classes or complex methods within Livewire components or controllers.

## Objective

The primary objective is to enhance code organization, improve testability, promote single responsibility, and enable asynchronous execution (queueing) for long-running or non-critical operations. By converting specific methods into dedicated Queueable Actions, we align with modern Laravel best practices and the 

### `register-widget-fix.md` — RegisterWidget Fix - 13 Febbraio 2026


# RegisterWidget Fix - 13 Febbraio 2026

> **Superato (2026-11-19).** I testi di registrazione descritti qui venivano da un altro progetto e sono stati tolti dal modulo, che e' condiviso e deve restare neutro. Cosa possiede il modulo e cosa il tema: [register-widget-copy-ownership.md](register-widget-copy-ownership.md). Storia: [stories/register-copy-project-agnostic.story.md](stories/register-copy-project-agnostic.story.md).


## Problema Risolto

La pagina di registrazione `/it/auth/register` non funzionava correttamente:
- Form non renderizzato (Internal Server Error)
- Layout a una colonna invece di due
- Traduzioni mancanti

## Cause Identificate

### 1. Conflitto tra Filament Schema e Custom Blade View

Il RegisterWidget aveva sia:
- `getFormSchema()` con componenti Filament (TextIn

### `register-widget.md` — RegisterWidget — GDPR-Compliant Registration


# RegisterWidget — GDPR-Compliant Registration

> **Philosophy**: A high-conversion, flat-form registration logic that centralizes GDPR consent management within the `Gdpr` module, decoupled from standard `User` logic but perfectly integrated.

## Technical Architecture

The `RegisterWidget` uses custom Livewire public properties for consents instead of Filament's `Checkbox` components to allow full HTML flexibility in the Blade view (for localized links to legal documents).

### Consent Properties
- `$privacy_accepted`: Mandatory. Linked to `privacy_policy` treatment.
- `$terms_accepted`: Mandatory. Linked to `terms_conditions` treatment.
- `$marketing_consent`: Optional. Linked to `marketing_consent` treatment.

### Custom Component Path
- Vista del tema attivo: `pub_theme::filament.wid

### `registration-testing.md` — Feature Testing: User Registration


# Feature Testing: User Registration

This document outlines the approach and rationale behind the feature tests implemented for the user registration process within the `Gdpr` module. These tests ensure the robustness and correctness of the registration flow, especially concerning user data validation, password security, and GDPR consent handling.

## Objective

To thoroughly test the user registration functionality, ensuring that:
1.  Users can successfully register with valid data and required consents.
2.  Registration fails gracefully with appropriate error messages for invalid data (e.g., incorrect email format, weak passwords, mismatched passwords).
3.  Registration strictly enforces the acceptance of privacy policy and terms & conditions.
4.  User data, including first name, last 

### `roadmap/00-overview.md` — Roadmap overview (Module Gdpr)


# Roadmap overview (Module Gdpr)

## Scope

## Goals

## Non-goals

### `roadmap/01-now.md` — Now (Module Gdpr)


# Now (Module Gdpr)

## Stabilization

## Bugfixes

## Quality gates

### `roadmap/02-next.md` — Next (Module Gdpr)


# Next (Module Gdpr)

## Features

## Refactors

### `roadmap/03-later.md` — Later (Module Gdpr)


# Later (Module Gdpr)

## Longer-term ideas

### `roadmap/04-risks.md` — Risks and dependencies (Module Gdpr)


# Risks and dependencies (Module Gdpr)

## Risks

## Dependencies

### `roadmap/05-risks.md` — Risks - Gdpr


# Risks - Gdpr

## Top Risks

1. Drift tra documentazione e comportamento runtime.
2. Regressioni introdotte da fix rapidi non verificati.
3. Dipendenze incrociate non documentate.

## Mitigations

1. Aggiornare docs insieme ai fix di codice.
2. Usare checklist pre-merge e post-fix.
3. Mantenere un set di file canonici per diagnosi rapida.

### `roadmap/current-state.md` — Current State - Gdpr


# Current State - Gdpr

## Baseline

- Stato attuale documentato nei file `docs/` del Modulo.
- Presenza di roadmap strutturata in sotto-file.
- Necessita verifica periodica di coerenza tra codice e documentazione.

## Immediate checks

1. Coerenza tra regole architetturali e implementazione runtime.
2. Coerenza tra naming, namespace e percorsi view/traduzioni.
3. Copertura test minima per i flussi critici.

### `roadmap/goals.md` — Goals - Gdpr


# Goals - Gdpr

## Short Term

1. Allineare documentazione e stato reale del codice.
2. Ridurre i punti di fragilita piu frequenti.
3. Consolidare checklist operative per incident response.

## Medium Term

1. Aumentare test di regressione sui flussi critici.
2. Migliorare osservabilita e diagnosi errori.
3. Ridurre duplicazioni tra documenti e tra componenti.

## Long Term

1. Stabilita sotto fault randomizzati (chaos testing).
2. Manutenibilita alta con onboarding rapido.

### `roadmap/later.md` — Later (Module Gdpr)


# Later (Module Gdpr)

## Longer-term ideas

### `roadmap/log-attivita.md` — log-attivita


See canonical documentation: ../../../../Themes/docs/shared-components/.gitkeep

### `roadmap/milestones.md` — Milestones - Gdpr


# Milestones - Gdpr

## M1 Documentation Baseline

- `roadmap.md` allineato e `docs/roadmap/` completo.
- Link relativi verificati.

## M2 Operational Readiness

- Checklist incident response disponibile.
- Procedure di recovery validate sui casi principali.

## M3 Regression Safety

- Test minimi sui flussi critici in esecuzione regolare.
- Riduzione regressioni ricorrenti.

### `roadmap/next.md` — Next (Module Gdpr)


# Next (Module Gdpr)

## Features

## Refactors

### `roadmap/now.md` — Now (Module Gdpr)


# Now (Module Gdpr)

## Stabilization

## Bugfixes

## Quality gates

### `roadmap/overview.md` — Roadmap overview (Module Gdpr)


# Roadmap overview (Module Gdpr)

## Scope

## Goals

## Non-goals

### `roadmap/q4-roadmap.md` — GDPR Module Roadmap (2025 Q4)


# GDPR Module Roadmap (2025 Q4)

## Vision & Scope
- Consent, privacy preferences, and auditability across modules.

## Key Outcomes
- Resolve enum path conflicts (single source of truth)
- 0 PHPStan errors

## Milestones
- [ ] Consolidate `Enums/ConsentType.php` vs `app/Enums/ConsentType.php`
- [ ] Filament v4 resources for consents with translations
- [ ] Tests for consent flows

## Acceptance Criteria
- Static analysis clean; consistent enum usage
# GDPR Module Roadmap (2025 Q4)

## Vision & Scope

### `roadmap/quality-fixes-log.md` — Quality Fixes Log - Gdpr Module


# Quality Fixes Log - Gdpr Module

Storico correzioni PHPMD e PHPStan.

## Configuration Standards

- [x] `.env.testing` is a carbon copy of `.env` with `_test` suffix for database names. No module-specific variables (`NOTIFY_DB_*`) unless they exist in `.env`.
- [x] `TestCase.php` simplified: single `module:migrate` call, no `migrate:fresh`, no force, no static `$migrated` guards.

## PHPMD Issues

### LongVariable

- [x] `app/Datas/GdprData.php:53`: Avoid excessively long variable names like `$cookie_banner_enabled`. Keep variable name length under 20. (Renamed to `$cookie_banner_on`)
- [x] `app/Filament/Pages/EditProfile.php:11`: Avoid excessively long variable names like `$shouldRegisterNavigation`. Keep variable name length under 20. (Renamed to `$registerNavigation`)

### UnusedForm

### `roadmap/risks.md` — Risks and dependencies (Module Gdpr)


# Risks and dependencies (Module Gdpr)

## Risks

## Dependencies

### `roadmap/roadmap-q4.md` — GDPR Module Roadmap (2025 Q4)


# GDPR Module Roadmap (2025 Q4)

## Vision & Scope
- Consent, privacy preferences, and auditability across modules.

## Key Outcomes
- Resolve enum path conflicts (single source of truth)
- 0 PHPStan errors

## Milestones
- [ ] Consolidate `Enums/ConsentType.php` vs `app/Enums/ConsentType.php`
- [ ] Filament v4 resources for consents with translations
- [ ] Tests for consent flows

## Acceptance Criteria
- Static analysis clean; consistent enum usage

### `roadmap/workstreams.md` — Workstreams - Gdpr


# Workstreams - Gdpr

## WS1 Architecture

- Verifica confini e responsabilita dei componenti.
- Aggiornamento pattern e guardrail.

## WS2 Reliability

- Hardening dei flussi principali.
- Miglioramento fallback e recovery path.

## WS3 Documentation

- Consolidamento documenti canonici.
- Eliminazione drift documentale.

## WS4 Testing


### `rules-index.md` — rules-index


See canonical documentation: ../../../Themes/docs/shared-components/rules-index.md

### `rules-testing-no-migrate-fresh.md` — rules-testing-no-migrate-fresh


See canonical documentation: ../../../Themes/docs/shared-components/rules-testing-no-migrate-fresh.md

### `second-brain.md` — second-brain


See canonical documentation: ../../../Themes/docs/shared-components/second-brain.md

### `security.md` — security


See canonical documentation: ../../../Themes/docs/shared-components/.gitkeep

### `solutions.md` — solutions


See canonical documentation: ../../../Themes/docs/shared-components/.gitkeep

### `sprint-planning-meeting.md` — Gdpr - Sprint Planning Meeting


# Gdpr - Sprint Planning Meeting

> Documento operativo per sprint planning. Modulo.
> Preparazione stimata: 66%.

## Obiettivo sprint

Spostare **Gdpr** in avanti sui gap P0/P1 piu' vicini al valore, evitando lavoro decorativo o non verificabile.

## Input richiesti

- [PRD](prd.md)
- [Product Roadmap](product-roadmap.md)
- issue e discussion aperte
- quality gates del componente

## Proposta agenda

1. Stato attuale e percentuali

### `sprint-planning.md` — Sprint Planning: Gdpr Module


# Sprint Planning: Gdpr Module

## 🏁 Sprint Goal
Finalize documentation and validation for Gdpr.

### `strategy.md` — Product Strategy: Gdpr Module


# Product Strategy: Gdpr Module

## 🌍 Market Context
Specialized requirement for Gdpr within the Public Administration sector.

## 💎 Unique Value Proposition
Agnostic, modular, and type-safe implementation of Gdpr logic.

### `structure.md` — Modulo Gdpr


# Modulo Gdpr

Data: [DATE] 19:09:55

## Informazioni generali

- **Namespace principale**: Modules\\Gdpr
Modules\\Gdpr\\Database\\Factories
Modules\\Gdpr\\Database\\Seeders
- **Pacchetto Composer**: laraxot/module_gdpr_fila5
Marco Sottana
- **Dipendenze**: statikbe/laravel-cookie-consent * repositories type path url ../Xot type path url ../Tenant type path url ../UI scripts post-autoload-dump1 @php artisan vendor:publish --provider='Statikbe\\CookieConsent\\CookieConsentServiceProvider' --tag='cookie-public'
- **Totale file PHP**: 68
- **Totale classi/interfacce**: 43

## Struttura delle directory

```


### `task-aumentare-copertura-test.md` — Task: Aumentare Copertura Test - Gdpr


# Task: Aumentare Copertura Test - Gdpr

**Modulo**: Gdpr
**Priorita'**: Media
**Completamento**: 20%

---

title: "task aumentare copertura test"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "task aumentare copertura test"
issues: []
discussions: []
## Test da Implementare

- [ ] Cookie consent: salvataggio, revoca, expiry

### `task-consolidare-documentazione.md` — Task: Consolidare Documentazione - Gdpr


# Task: Consolidare Documentazione - Gdpr

**Modulo**: Gdpr
**Priorita'**: Bassa
**Completamento**: 30%

---

title: "task consolidare documentazione"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "task consolidare documentazione"
issues: []
discussions: []
## Criteri di Completamento

- [ ] Rimossi duplicati da 101 docs

### `task-export-dati-utente.md` — Task: Completare Export Dati Utente - Gdpr


# Task: Completare Export Dati Utente - Gdpr

**Modulo**: Gdpr
**Priorita'**: Media
**Completamento**: 50%

---

title: "task export dati utente"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "task export dati utente"
issues: []
discussions: []
## Funzionalita'

- [x] Action base per export dati

### `tasks/001-gdpr-compliance-system.md` — Task 001: Implement Complete GDPR Compliance System


# Task 001: Implement Complete GDPR Compliance System

## Description
Create a comprehensive GDPR compliance system including consent management, privacy policy management, data subject rights (access, rectification, erasure, portability), and audit logging.

## Context
The Gdpr module needs full GDPR compliance features including user consent tracking, privacy policy versioning, data subject rights implementation, and compliance reporting.

## Requirements

### Functional Requirements
- Consent management (granular consent types)
- Privacy policy versioning and acceptance tracking
- Data subject rights (access, rectification, erasure, portability, restriction)
- Data processing records
- Breach notification system
- Cookie consent management
- Compliance reports and audits
- Data retenti

### `terms-conditions-1.md` — Collegamenti tra versioni di terms_conditions.md


https://julienboyer.re/en/posts/how-to-add-terms-and-conditions-checkbox-on-filament-registration-page

https://julienboyer.re/en/posts/how-to-generate-terms-and-conditions-pdf-and-send-it-to-user-after-consent

https://julienboyer.re/plugins/filament-terms-guard/readme

## Collegamenti tra versioni di terms_conditions.md
* [terms_conditions.md](laravel/modules/gdpr/docs/terms_conditions.md)
* [terms_conditions.md](laravel/modules/user/docs/terms_conditions.md)

### `terms-conditions.md` — terms-conditions


See canonical documentation: ../../../Themes/docs/shared-components/.gitkeep

### `testcase-sqlite-to-mysql-fix.md` — TestCase SQLite to MySQL Fix - Gdpr Module


# TestCase SQLite to MySQL Fix - Gdpr Module

## Problema Identificato

Il TestCase del modulo Gdpr (100 righe) commette lo STESSO errore degli altri moduli.

### ❌ Cosa Fa di Sbagliato

```php
protected function setUp(): void
{
    parent::setUp();

    // ❌ SBAGLIATO: Forza SQLite
    $this->app['config']->set('database.default', 'testing');
    $this->app['config']->set('database.connections.testing', [
        'driver' => 'sqlite',
        'database' => ':memory:',
    ]);

### `testing-guidelines.md` — testing-guidelines


See canonical documentation: ../../../Themes/docs/shared-components/.gitkeep

### `testing-rules.md` — testing-rules


See canonical documentation: ../../../Themes/docs/shared-components/testing-rules-Modules.md

### `translations.md` — Traduzioni del Modulo Gdpr


# Traduzioni del Modulo Gdpr

## Collegamenti

- [Modulo Lang](../../lang/docs/module_lang.md) - Documentazione principale sulle traduzioni
- [Regole Generali Traduzioni](../../xot/docs/translations.md)

## Struttura

```
Modules/Gdpr/
└── lang/
    ├── it/
    │   └── gdpr.php
    └── en/
        └── gdpr.php
```

## Contenuto

### `user-interface.md` — user-interface


See canonical documentation: ../../../Themes/docs/shared-components/.gitkeep

### `user-registration-integration.md` — Integrazione con Registrazione Utenti (User Module)


# Integrazione con Registrazione Utenti (User Module)

## Panoramica

Il modulo Gdpr è integrato con il modulo User per la gestione completa dei consensi GDPR durante la registrazione utenti. Questa integrazione segue un pattern event-driven che garantisce separation of concerns e compliance GDPR completa.

## Architettura dell'Integrazione

```
┌─────────────────────────────────────────────────────────────┐
│                    REGISTERWIDGET                              │
│             (Modules/User/Filament/Widgets/Auth/)              │
│                                                              │
│  1. Raccoglie dati utente (nome, email, password)              │
│  2. Raccoglie consensi GDPR (checkbox)                       │
│  3. Valida consensi obbligatori                       

### `user-research.md` — User Research: Gdpr Module


# User Research: Gdpr Module

## 🔬 Research Goals
Identify user needs for Gdpr functionality.
