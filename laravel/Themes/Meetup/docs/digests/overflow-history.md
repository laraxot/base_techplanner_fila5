---
title: "Overflow history (ceiling 100)"
type: digest
status: active
qmd: "digest ceiling 100 overflow-history"
---

# Overflow history (ceiling 100)

Overflow force-cap: 226 file oltre target 100.

### `02-architecture/01-theme-separation-architecture.md` — Architettura Separazione Tema - Laravel Pizza Meetup

# Architettura Separazione Tema - Laravel Pizza Meetup

**Stato**: Documentazione fondamentale per il progetto

---

## 🏗️ **Introduzione**

Il progetto Laravel Pizza Meetup implementa un'architettura di tema separato che è fondamentale per il suo funzionamento. Questa architettura permette di mantenere il codice modulare e riutilizzabile.

---

## 📁 **Struttura della Separazione**

### **Configurazione Principale**
```
laravel/
├── config/
│   └── local/
│       └── laravelpizza/

### `03-development/01-filament-5-installation-guide.md` — 🚀 Filament 5.x Installation Guide

# 🚀 Filament 5.x Installation Guide

This guide details the installation and configuration of Filament 5.x in the Meetup theme.

## 📋 Requirements

- **PHP**: 8.2+
- **Laravel**: v11.28+
- **Tailwind CSS**: v4.1+

## ⚙️ Installation Approaches

### 1. Panel Builder
For a cohesive admin panel experience:
```bash
composer require filament/filament:"^5.0"
php artisan filament:install --panels
```

### 2. Individual Components

### `03-development/02-filament-5-resource-creation.md` — Creazione Risorse Filament 5.x - Laravel Pizza Meetup

# Creazione Risorse Filament 5.x - Laravel Pizza Meetup

**Stato**: Documentazione per la creazione di risorse Filament

---

## 📋 **Introduzione**

La creazione di risorse Filament 5.x è il processo attraverso cui definisci le tabelle di database, le form di modifica e le interfacce di amministrazione per i tuoi modelli Laravel. Questa guida copre la creazione completa di risorse.

---

## 🎯 **Creazione di una Risorsa Base**

### **Comando di Creazione**

```bash
# Crea una nuova risorsa
php artisan make:filament-resource [NomeRisorsa]
```

### `03-development/testing-base-testcase-rule.md` — Testing Base TestCase Rule

# Testing Base TestCase Rule

Per coerenza con Laraxot, i test dei moduli che supportano il tema devono usare la gerarchia:

`Modules/*/tests/TestCase.php` -> `Modules\\Xot\\Tests\\XotBaseTestCase`

Obiettivo:
- bootstrap unico,
- setup prevedibile,
- riduzione della duplicazione.

Nota: i test in `Themes/*` non devono introdurre un bootstrap alternativo incompatibile con `XotBaseTestCase`.

### `PERFORMANCE-OPTIMIZATION.md` — Performance Optimization — stub


# Performance Optimization — stub

Copia scaffold rimossa. **Fonte canonica** (wiki temi condivisa):

**[PERFORMANCE-OPTIMIZATION.md](../../docs/PERFORMANCE-OPTIMIZATION.md)**

### `REDUNDANCY_ANALYSIS.md` — REDUNDANCY_ANALYSIS


See canonical documentation: ../../docs/shared-components/REDUNDANCY_ANALYSIS.md

### `about-contact-pages-implementation.md` — Implementazione Pagine About e Contact - Documentazione Completa

# Implementazione Pagine About e Contact - Documentazione Completa

**Status**: ✅ Completato
**Scopo**: Documentare il processo completo di implementazione delle pagine About e Contact seguendo la strategia JSON-driven

---

## 🎯 Obiettivo

Implementare le pagine **About** e **Contact** come pagine pubbliche essenziali (Phase 1 - Essential Public Pages) seguendo rigorosamente la regola critica: **Pagine Folio = Solo JSON, NO Blade Files**.

---

## 📋 Metodologia Applicata: Super Mucca + Intelligent Solution Rule

Il processo ha seguito rigorosamente la metodologia Super Mucca, integrando la "Intelligent Solution Rule" ad ogni fase decisionale.

### Fasi del Processo

1. **Priorità**: About e Contact sono in "Phase 1 - Essential Public Pages (NOW)" secondo `missing-pages-analysis.md`.

### `advanced-language-switcher.md` — 🎨 **Advanced UI Component - Language Switcher**

# 🎨 **Advanced UI Component - Language Switcher**

## 📋 **COMPONENT IMPLEMENTATO**

Ho creato un language switcher professionale che implementa tutte le best practices 2026:

---

## 🔧 **TECHNICAL IMPLEMENTATION**

### **Features Principali**
- ✅ **Component-Based Architecture**: Riutilizzabile ovunque
- ✅ **Alpine.js Integration**: Reactività senza JavaScript vanilla
- ✅ **Tailwind CSS Styling**: Design system consistente
- ✅ **Accessibility WCAG 2.1 AA**: Screen reader friendly
- ✅ **Mobile-First Design**: Touch targets 44px+ minimi
- ✅ **Performance Optimized**: CSS-only animations
- ✅ **Progressive Enhancement**: Fallback senza JavaScript

---

### `agent-recommendations-consolidated.md` — Raccomandazioni Agenti AI - Consolidamento e Implementazione

# Raccomandazioni Agenti AI - Consolidamento e Implementazione

**Status**: ✅ Analisi Completa
**Scopo**: Consolidare tutte le raccomandazioni degli altri agenti AI e implementare quelle prioritarie

---

## 📚 Analisi Documentazione Esistente

### Documenti Analizzati

1. **`recommendations-analysis.md`** - Raccomandazioni prioritarie
2. **`implementation-status.md`** - Stato implementazione
3. **`pixel-parity-home.md`** - Regole operative per homepage
4. **`visual-parity-progress.md`** - Checklist allineamento
5. **`error-analysis-and-solution.md`** - Processo da seguire
6. **`completion-plan-corrections.md`** - Pattern corretti (Folio + Volt)

---


### `agent-workflow-best-practices.md` — Best Practices Workflow Agenti AI - Consolidamento

# Best Practices Workflow Agenti AI - Consolidamento

**Status**: ✅ Documentazione Completa
**Scopo**: Consolidare le best practices identificate dagli altri agenti AI per workflow ottimale

---

## 🎯 Processo Obbligatorio (Da `error-analysis-and-solution.md`)

### 1. Study Phase (SEMPRE PRIMA)

**Cosa fare**:
- ✅ Leggere **TUTTI** i file in `/Modules/*/docs/`
- ✅ Leggere **TUTTI** i file in `/Themes/*/docs/`
- ✅ Cercare README, INDEX, ARCHITECTURE files
- ✅ Verificare screenshot o riferimenti a siti reali
- ✅ Cercare raccomandazioni di altri agenti AI

**Perché**: Evita assunzioni errate e duplicazione di lavoro


### `alpinejs-json-escaping-fix.md` — Alpine.js JSON Escaping Fix

# Alpine.js JSON Escaping Fix

## Problem
When passing PHP data to Alpine.js via `x-data` attribute, using `{{ Js::from() }}` directly in the HTML attribute causes double escaping, making the JSON invalid.

## Wrong Syntax (Not Working)
```blade
<section x-data="{ events: {{ Js::from($eventsData) }} }">
```

Result HTML:
```html
x-data="{ events: [{\"id\":1,...}] }"  <!-- Double backslashes! -->
```

## Correct Solution
Pre-compute in PHP variable:
```blade
@php
    use Illuminate\Support\Js;

### `analysis-events-page-vs-laravelpizza-com.md` — Analysis: LaravelPizza.com vs Sito Locale

# Analysis: LaravelPizza.com vs Sito Locale

## 📊 **SCREENSHOTS AND COMPARISONI**

### **Sito Corrente: http://127.0.0.1:8000/it/events**
```html
<!-- Layout base, contenuto minimo -->
<title>Laravel Pizza Meetups</title>
```

**Problemi Identificati**:
- ❌ Pagina events vuota/navigazione base
- ❌ Nessun contenuto eventi visibile
- ❌ Layout minimalista senza branding Laravel Pizza

---

### **Target Reference: laravelpizza.com/events**
Dalla ricerca, laravelpizza.com usa design più completo con:
- Hero section con event cards

### `architecture-debate-folio-json-only.md` — architecture debate: folio public pages json only

# architecture debate: folio public pages json only

## context

the meetup theme uses folio + volt for frontoffice. laraxot governance explicitly forbids controllers for frontoffice and forbids page-per-blade implementations for dynamic public pages.

the critical rule is already stated here:

- [folio pages json only rule](./folio-pages-json-only-rule.md)

this document explains *why* the rule is the winning architecture.

## the furious internal debate

### position a (strict governance): public pages are json only

- **claim**: every public page must be defined exclusively via json content under `config/local/laravelpizza/database/content/pages/{slug}.json`.
- **reason**:
  - content is data, not code.
  - folio catch-all pages + x-page already provide the rendering pipeline.

### `architecture-folio-volt-filament.md` — Laravel Pizza - Architecture: Folio + Volt + Filament

# Laravel Pizza - Architecture: Folio + Volt + Filament

**Versione**: 1.0
**Principi**: DRY + KISS + SOLID + ROBUST + LARAXOT

---

## 🏗️ Architettura Frontend

### Regola Fondamentale

**NEL FRONTOFFICE NON USIAMO:**
- ❌ Controller
- ❌ Route definitions in `routes/web.php`
- ❌ Route definitions in `routes/api.php`
- ❌ Traditional MVC pattern

**NEL FRONTOFFICE USIAMO:**
- ✅ **Laravel Folio** (Page-based routing)
- ✅ **Volt** (Solo per logica semplice in pagine Folio)

### `architecture-improvements.md` — Miglioramenti Architettura Tema Meetup

# Miglioramenti Architettura Tema Meetup

## 📋 Analisi del Repository GitHub Referenziato

Non è stato possibile accedere al repository GitHub specificato (`aurmich/theme_sixteen_fila4/tree/develop/Main_files/five`), ma ho analizzato la struttura HTML esistente nel tema Meetup e identificato le aree di miglioramento basate sulle best practices moderne.

## 🚨 Problemi Identificati nell'HTML Attuale

### 1. **Accessibilità (A11y)**
- ❌ Manca `lang="it"` in alcuni file
- ❌ Manca `aria-label` per icone decorative
- ❌ Manca `alt` text per immagini SVG
- ❌ Focus management non ottimale
- ❌ Contrasto colori non verificato

### 2. **SEO e Meta Tags**
- ❌ Manca Open Graph tags
- ❌ Manca Twitter Card tags
- ❌ Manca structured data (JSON-LD)
- ❌ Manca canonical URLs

### `asset-build-system-fix.md` — Asset Build System Fix - November 30, 2025

# Asset Build System Fix - November 30, 2025

## Problem Summary

The Laravel Pizza Meetups application was not rendering correctly because:

1. **Wrong CSS/JS paths in vite.config.js**: Pointing to `resources/html/css` instead of `resources/css`
2. **Missing theme-specific asset compilation**: Meetup theme CSS/JS were not being built correctly
3. **Outdated Tailwind CSS syntax**: Using Tailwind v3 syntax instead of v4
4. **Missing Alpine.js**: Not installed or imported properly

## Root Cause Analysis

### Issue 1: Dual Asset System Confusion

The Meetup theme has TWO asset systems:

```
Themes/Meetup/
├── resources/html/          # Static HTML prototypes (separate build)

### `authentication-ui-ux.md` — Authentication UI/UX Best Practices

# Authentication UI/UX Best Practices

## Overview

This document outlines the UI/UX standards for authentication pages (login, register, password reset) in the Meetup theme.

## Research Sources

- [Authgear: Login & Signup UX 2025 Guide](https://www.authgear.com/post/login-signup-ux-guide)
- [Eleken: Best Sign Up Flows 2026](https://www.eleken.co/blog-posts/sign-up-flow)
- [Web.dev: Sign-in Form Best Practices](https://web.dev/articles/sign-in-form-best-practices)
- [Web.dev: Sign-up Form Best Practices](https://web.dev/articles/sign-up-form-best-practices)
- [Interaction Design Foundation: Login Screen Examples](https://www.interaction-design.org/literature/article/login-screen)

## Key Principles

### 1. Simplicity and Friction Reduction

- **Minimal fields**: Only ask for essential in

### `best-practices-analysis.md` — 🍕 Analisi Best Practices - Pizza Delivery Websites

# 🍕 Analisi Best Practices - Pizza Delivery Websites

## 📊 Ricerca Completata

Basato su analisi di:
- Case studies Domino's Pizza, Pizza 4Ps
- Design inspiration da Dribbble, Behance, 99designs
- Best practices UI/UX 2024
- Essential features food ordering websites

## ✅ Features Attuali (Implementate)

### Design & UI
- ✅ **Responsive Design** - Mobile-first approach
- ✅ **Modern Color Palette** - Rosso pizza, giallo formaggio, verde basilico
- ✅ **Clean Layout** - Navigazione intuitiva
- ✅ **Cart Icon with Counter** - Badge con quantità
- ✅ **Hero Section** - CTA chiara
- ✅ **Pizza Cards** - Grid responsive
- ✅ **Mobile Menu** - Hamburger menu

### `blade-files-no-strict-types.md` — ⚠️ REGOLA CRITICA: NO `declare(strict_types=1);` nei File Blade

# ⚠️ REGOLA CRITICA: NO `declare(strict_types=1);` nei File Blade

## 🎯 Principio Fondamentale

**NEI FILE BLADE NON SI USA MAI `declare(strict_types=1);`!**

Questa è una regola **CRITICA** che deve essere sempre rispettata.

## ❌ VIETATO ASSOLUTO

### Errore Comune

```blade
{{-- Commenti Blade --}}
@php
declare(strict_types=1); // ❌ VIETATO! Causa errore fatale
use Modules\Meetup\Models\Event;
@endphp
```


### `blade-logic-separation-theme.md` — Theme Blade Logic Separation: Content Resolution

# Theme Blade Logic Separation: Content Resolution

## Architectural Principle

In the Laraxot framework, particularly within themes, a strict separation of concerns is enforced:

*   **Blade templates and components are for presentation ONLY.** They should focus solely on rendering HTML, displaying data, and handling basic presentation logic (e.g., loops, conditionals for UI elements).
*   **Business logic, data fetching, and complex content resolution MUST be abstracted.** These responsibilities belong in dedicated **Spatie Queueable Actions**, Eloquent Models, or Livewire components.

## Case Study: `content-resolver.blade.php` Refactoring

The `content-resolver` Blade component (located in `resources/views/components/blocks/content-resolver.blade.php`) previously contained significant 

### `blade-syntax-fix-main-layout.md` — Blade Syntax Fix: Unclosed Directive in `main.blade.php`

# Blade Syntax Fix: Unclosed Directive in `main.blade.php`

## Objective

To resolve the `ParseError - Internal Server Error: syntax error, unexpected end of file, expecting "elseif" or "else" or "endif"` occurring in `Themes/Meetup/resources/views/components/layouts/main.blade.php`. This error indicates an unclosed Blade directive, preventing the proper parsing and rendering of the layout file.

## Problem Description

The application is encountering a Blade `ParseError` during the rendering of `main.blade.php`. The error message specifically points to an "unexpected end of file, expecting 'elseif' or 'else' or 'endif'", which is a strong indicator of an unclosed Blade conditional directive.

*   **Error Location:** `Themes/Meetup/resources/views/components/layouts/main.blade.php:19` (Lin

### `block-component-props-pattern.md` — Block Component Props Pattern - Critical Rule

# Block Component Props Pattern - Critical Rule

## Data
[DATE]

## Problema Risolto

Gli eventi non venivano visualizzati nella pagina `/it/events` nonostante fossero presenti nel file JSON.

## Root Cause

Il componente `/Themes/Meetup/resources/views/components/blocks/events/list.blade.php` usava:

```blade
@props(['data'])

{{-- Poi accedeva con $data['events'] --}}
@foreach($data['events'] ?? [] as $event)
```


### `block-components-structure.md` — block components structure - theme meetup

# block components structure - theme meetup

## overview

il tema Meetup usa un sistema di **content blocks dinamici** caricati da JSON per comporre le pagine.

ogni block ha una view blade corrispondente in `components/blocks/`.

## struttura blocks

```
Themes/Meetup/resources/views/components/blocks/
├── hero/
│   └── main.blade.php
├── features/
│   └── grid.blade.php
├── stats/
│   └── overview.blade.php
├── testimonials/
│   └── carousel.blade.php

### `build-and-copy-workflow.md` — Build e Copy Workflow - Tema Meetup

# Build e Copy Workflow - Tema Meetup

> **Aggiornato il 2026-11-12 — `npm run copy` non esiste più.** `public_html/themes/<Tema>` è un symlink a
> `laravel/Themes/<Tema>/public` e `public_html/assets/<modulo>` a `laravel/Modules/<Modulo>/public`: dopo
> `npm run build` il sito vede già la build. Le istruzioni di copia qui sotto sono storiche. Regola e motivi:
> [public-html-symlink-assets.md](/laravel/Modules/Xot/docs/wiki/concepts/public-html-symlink-assets.md).

## Data
[DATE]

## Panoramica

Il workflow di build e copy per il tema Meetup consiste in due passaggi:
1. **`npm run build`**: Compila gli asset CSS/JS con Vite
2. **`npm run copy`**: Copia gli asset compilati nella directory pubblica dove Laravel può servirli

## Perché Eseguire Questi Comandi?

### 1. `npm run build`


### `build-copy-workflow-reminder.md` — Build & Copy Workflow - Reminder Critico

# Build & Copy Workflow - Reminder Critico

> **Aggiornato il 2026-11-12 — `npm run copy` non esiste più.** `public_html/themes/<Tema>` è un symlink a
> `laravel/Themes/<Tema>/public` e `public_html/assets/<modulo>` a `laravel/Modules/<Modulo>/public`: dopo
> `npm run build` il sito vede già la build. Le istruzioni di copia qui sotto sono storiche. Regola e motivi:
> [public-html-symlink-assets.md](/laravel/Modules/Xot/docs/wiki/concepts/public-html-symlink-assets.md).

## Data
[DATE]

## Correzione Importante dall'Utente

> "e ti ricordo che per vedere le modifiche in http://127.0.0.1:8000/it devi fare npm run build && npm run copy .. aggiorna le tue rules e le tue memories"

## La Regola

**Per vedere qualsiasi modifica in http://127.0.0.1:8000/it è OBBLIGATORIO eseguire ENTRAMBI i coman

### `build-output-path-correction.md` — Build Output Path Correction

# Build Output Path Correction

## Date
[DATE]

## Context

User corrected my understanding about the copy command in `package.json`:

> "nel /var/www/_bases/base_laravelpizza/laravel/Themes/Meetup/package.json il comando giusto era 'copy': 'cp -r ./public/* ../../../public_html/themes/Meetup' capisci da solo il perche' e aggiorna le tue rules, le tue memories, le cartelle docs dentro i temi e dentro i moduli"

## The Correction

### Incorrect Understanding (Before)
I thought the copy command should use `./resources/html/dist/*` as source.

### Correct Understanding (After)
The copy command MUST use `./public/*` as source.

```json

### `chaos-readiness-toolkit.md` — Chaos Readiness Toolkit - Theme Meetup

# Chaos Readiness Toolkit - Theme Meetup

## Runner

```bash
bashscripts/quality/chaos-readiness-check.sh --tenant=laravelpizza
```

## Focus tema

1. Namespace view tema: `pub_theme::`.
2. Anti-pattern `route()` in pagine/componenti frontoffice.
3. Integrita blocchi JSON -> file Blade risolti.

## Baseline

- Stato: `PASSED with warnings`.
- Warning aperti:
  - uso esteso di `route()` nelle view tema.


### `clickbait-marketing-best-practices.md` — Clickbait Marketing Best Practices for Laravel Pizza

# Clickbait Marketing Best Practices for Laravel Pizza

## Overview
Strategic guide for implementing ethical clickbait marketing techniques to improve conversion rates while maintaining brand integrity.

## Philosophy
Clickbait can be ethical when:
- Value is delivered after the click
- Claims are truthful and substantiated
- No manipulation or deception
- User experience remains positive
- Respect for user intelligence

## Psychological Triggers

### 1. Social Proof
**Definition:** Showing that others are taking action.

**Implementation:**
```php

### `clickbait-register-implementation-guide.md` — 🚀 Super Clickbait Register Implementation Guide

# 🚀 Super Clickbait Register Implementation Guide

## 📖 **Overview**

Trasformiamo il register da semplice form a **experience gamificata che converte** mantenendo **GDPR compliance** e **WCAG 2.2 AAA accessibility**.

---

## 🎯 **1. Copywriting Clickbait - Principi Applicati**

### **Headline Evolution:**
```
❌ BEFORE: "Crea un nuovo account"

✅ AFTER: "🚀 Unisciti alla Community più ESCLUSIVA di Laravel in Italia"
```

### **Psychological Triggers Utilizzati:**
1. **Scarcity**: "🔥 SOLO 3 POSTI RIMASTI per evento esclusivo"
2. **Social Proof**: "📊 1,847 developer guadagnano +40% oggi"

### `cms-driven-volt-components-exception.md` — Eccezione per Volt Inline nei Componenti CMS-Driven

# Eccezione per Volt Inline nei Componenti CMS-Driven

## Regola Critica: Filament Widgets vs Volt Inline

Come regola generale, nel progetto LaravelPizza **non usiamo Livewire direttamente** - **usiamo solo Filament Widgets** per interattività server-side. Tuttavia, esiste un'importante eccezione a questa regola.

## Eccezione: Volt Inline nei Componenti CMS-Driven

**Volt inline è permesso quando attivato dai file JSON usando la chiave `livewire` nel sistema CMS-driven.**

### Pattern Completamente Approvato

La regola completa è:

1. **Per interattività server-side (form, azioni, ecc.)** → USARE SEMPRE Filament Widgets estendendo `XotBaseWidget`
2. **Per componenti UI semplici attivati dal sistema CMS (quando il file JSON contiene la chiave `livewire`)** → è permesso Volt inline con la 

### `code-quality-improvement-report.md` — Code Quality Improvement Report — Meetup


# Code Quality Improvement Report — Meetup

> Baseline statica riproducibile per orientare il miglioramento. I conteggi sono segnali, non sostituiscono PHPStan, Pest o la review del flusso reale.

## Baseline

| Indicatore | Valore |
|---|---:|
| File PHP applicativi/database/route | 0 |
| File di test PHP | 0 |
| Rapporto test/file PHP | n/a |
| Candidati senza strict types | 0 |
| Marker TODO/FIXME/HACK/XXX | 0 |
| Estensioni Filament potenzialmente dirette | 0 |
| Controller da classificare FO/BO | 0 |
| Classi in app/Services o app/Support | 0 |
| Priorità iniziale | **bassa** |

Rilevazione del 17 luglio 2026 sul working tree locale; esclusi vendor e dipendenze esterne.

### `code-quality-report.md` — Code quality — tema Meetup

# Code quality — tema Meetup

Report locale (2026-07-17). Metodo: `phpstan analyse` (sweep repo-wide, incluso nei Themes), `phpmd` (codesize+unusedcode), grep mirati (TODO/FIXME, dd()/dump() nei .blade.php, facade dirette in app/Actions).

## Numeri

- File PHP applicativi (`app/`): 0
- File Blade: 1
- File con TODO/FIXME/@deprecated: 0
- `dd()`/`dump()`/`var_dump()` residui in Blade: 0
- Violazioni PHPMD (codesize+unusedcode): 0
- Facade Laravel dirette in `app/Actions/` (violazione pattern QueueableAction): 0
- PHPStan: incluso nello sweep repo-wide, 0 errori residui noti

## Azioni consigliate

- La qualità delle view Blade/Volt (duplicazione, componenti riusabili) non è stata misurata quantitativamente in questo giro — possibile follow-up con un audit dedicato ai componenti.


## Come 

### `color-accent-alignment-analysis.md` — Analisi Allineamento Accenti Colori - Blue vs Red

# Analisi Allineamento Accenti Colori - Blue vs Red

**Status**: ⚠️ Analisi Completa, Da Implementare
**Scopo**: Identificare e documentare tutti i componenti che usano accenti blu invece di rosso Laravel Pizza

---

## 🎯 Obiettivo

Assicurarsi che **tutti** gli accenti colori usino `#dc2626` (Tailwind `red-600`) invece di blu, per coerenza con il brand Laravel Pizza.

---

## 📊 Analisi Risultati

### File con Accenti Blu Trovati

**Totale**: 31 file nei componenti blocks usano ancora `blue` o `primary-` invece di `red-600`.

### Categorie Componenti

### `color-palette-guidelines.md` — Color Palette Guidelines - Meetup Theme

# Color Palette Guidelines - Meetup Theme

## Core Principles

- **Contrast is Key**: Ensure sufficient color contrast between text and background to meet WCAG AA standards and improve readability for all users.
- **Brand Consistency**: Adhere to the project's brand colors to maintain a consistent look and feel across the application.
- **Limited Palette**: Use a limited color palette to avoid visual clutter and create a more professional aesthetic.

## Implementation Guidelines

- **Primary Color**: Used for primary actions, links, and highlights.
- **Secondary Color**: Used for secondary actions and less important elements.
- **Accent Color**: Used for highlights and to draw attention to specific elements.
- **Neutral Colors**: A range of grays for text, backgrounds, and borders.
- **Fee

### `complete-design-analysis.md` — Analisi Completa Design LaravelPizza.com

# Analisi Completa Design LaravelPizza.com

## Data: [DATE]

## 🎯 Scopo
Analisi approfondita del design di laravelpizza.com (community meetup) per adattarlo al nostro sistema di ordinazione pizze, integrando business logic, modelli e servizi documentati.

## 📊 Analisi Design Originale (laravelpizza.com)

### Struttura HTML Reale

#### Navigation Bar
```html
<nav class="bg-gray-900 border-b border-red-900/20 sticky top-0 z-50">
  <!-- Logo + Links: Events, Community Chat, Language -->
  <!-- Buttons: Login, Sign Up (rosso) -->
</nav>
```

**Classi CSS Identificate:**

### `completion-plan-corrections.md` — Correzioni COMPLETION_PLAN.md - Folio + Volt Architecture

# Correzioni COMPLETION_PLAN.md - Folio + Volt Architecture


---

## ❌ Patterns da Rimuovere

Questi pattern sono **SBAGLIATI** per il frontoffice di Laravel Pizza e devono essere corretti:

### 1. Controller References

**RIMUOVERE**:
```php
// ❌ WRONG
Route::get('/pizzas', [PizzaController::class, 'index']);
Route::get('/events', [EventController::class, 'index']);
```

**SOSTITUIRE CON**:
```

### `concepts/xotbase-never-extend-filament.md` — Mai `Filament\*` — sempre `Modules\Xot\Filament\...\XotBase*`


# Mai `Filament\*` — sempre `Modules\Xot\Filament\...\XotBase*`

Bridge on-demand. Contenuto canonico: [docs/wiki/rules/xotbase-critical-rules.md](../../../../docs/wiki/rules/xotbase-critical-rules.md).

## Zen (riassunto)

Nessuna classe nel tema `Themes/Meetup` estende una classe `Filament\...` direttamente.
Si estende sempre lo "specchio" in `Modules\Xot\Filament\...` allo stesso
percorso relativo (es. `Filament\Tables\Columns\ViewColumn` ->
`Modules\Xot\Filament\Tables\Columns\XotBaseViewColumn`). Se manca il
mirror, va creato in Xot prima di usarlo qui, mai come scorciatoia nel tema.

Non pre-caricare questo file: leggi la fonte canonica solo quando il task lo richiede.

### `console-errors-fix.md` — Fix: Console Errors - Event Detail Page

# Fix: Console Errors - Event Detail Page

## Errori Risolti

### 1. cookie-consent.js: $dispatch is not defined ✅

**Causa:** Alpine.js non era caricato nel layout principale.

**Fix:** Aggiunto `@livewireStyles` e `@livewireScripts` in `Themes/Meetup/resources/views/components/layouts/main.blade.php`.

```blade
{{-- Nel <head> --}}
@livewireStyles

{{-- Prima di </body> --}}
@livewireScripts
```

### 2. Particle canvas not found ✅


### `container0-pattern-philosophy.md` — Filosofia Architetturale: Pattern [container0] Generico

# Filosofia Architetturale: Pattern [container0] Generico

## 🎯 Principio Fondamentale: DRY + CMS-Driven + Scalabilità

Il pattern `[container0]` rappresenta la **filosofia architetturale** di LaravelPizza: **un sistema generico, scalabile e CMS-driven** che evita la creazione di directory specifiche per ogni tipo di contenuto.

## 🏛️ Filosofia: Genericità vs Specificità

### ❌ Approccio Tradizionale (Anti-Pattern)

```
pages/
├── events/
│   ├── index.blade.php
│   └── [slug].blade.php
├── articles/
│   ├── index.blade.php
│   └── [slug].blade.php
├── products/
│   ├── index.blade.php

### `container0-slug0-agnostic-pattern.md` — Pattern [container0]/[slug0] - Agnostic CMS-Driven

# Pattern [container0]/[slug0] - Agnostic CMS-Driven

## 🎯 Principio Fondamentale: Complete Agnosticism

Il file `[container0]/[slug0]/index.blade.php` deve essere **completamente agnostico** e **CMS-driven**. Non deve contenere logica specifica per alcun tipo di contenuto (Event, Article, Product, ecc.).

## ❌ Anti-Pattern: Logica Specifica nel Routing

**NON fare mai questo:**

```php
// ❌ VIETATO - Logica specifica per Event
use Modules\Meetup\Models\Event;

if ($container0 === 'events' && !empty($slug0)) {
    $event = Event::where('slug', $slug0)->first();
    if ($event) {
        return view('pub_theme::components.blocks.events.detail', ['event' => $event]);
    }
}

### `container0-use-x-page-not-content-resolver.md` — Container0 Slug0: Usare `<x-page>` NON `<x-blocks.content-resolver>`

# Container0 Slug0: Usare `<x-page>` NON `<x-blocks.content-resolver>`

## 🎯 Principio: Usare Componente CMS `<x-page>` per Routing Agnostic

**Il file `[container0]/[slug0]/index.blade.php` deve usare `<x-page>` per passare i dati al sistema CMS, NON `<x-blocks.content-resolver>`.**

## ❌ SBAGLIATO: Usare `content-resolver`

**NON fare MAI questo:**

```blade
@volt('container0.view')
<div>
    <!-- ❌ SBAGLIATO: content-resolver contiene logica specifica -->
    <x-blocks.content-resolver :container0="$this->container0" :slug0="$this->slug0" />
</div>
@endvolt
```

**Perché è SBAGLIATO:**

### `corrected-project-understanding.md` — Comprensione Corretta del Progetto

# Comprensione Corretta del Progetto

## Data: [DATE]

## 🎯 Scopo del Progetto

**Laravel Pizza Meetups** è un sistema per **far incontrare programmatori Laravel, Livewire e Filament davanti a una pizza**.

**NON è un sistema di ordinazione pizze!**

## 📊 Modulo Meetup

### Funzionalità
- **Gestione Eventi/Meetup**: Creazione e gestione di eventi per sviluppatori
- **Calendario**: Visualizzazione eventi in calendario
- **Gestione Partecipanti**: Tracking di attendees, max_attendees
- **Location**: Tracciamento location eventi
- **Status**: draft, published, cancelled

### Modello Event

### `coverage-100-theme-notes.md` — Theme Meetup - Coverage 100 Notes

# Theme Meetup - Coverage 100 Notes

Updated: 2026-03-04

## Linea guida

Per il tema Meetup i test UI non affidabili in questo environment vanno:

1. sistemati se riproducibili,
2. altrimenti rinominati `.old` per non inquinare quality gate.

## Obiettivo

Mantenere test del tema deterministici e senza skip runtime.

### `critical-rules-and-patterns.md` — Critical Rules and Patterns - Laravel Pizza Meetups

# Critical Rules and Patterns - Laravel Pizza Meetups

## Architecture Overview

**Framework Stack**:
- Laravel 11.28+
- Livewire Volt (functional API)
- Laravel Folio (file-based routing)
- Filament 5.x (admin panel only; componenti singoli nel tema per form/notifiche/widget)
- Tailwind CSS 4 (using `@theme` syntax)
- Alpine.js 3.x

Riferimento Filament 5 e uso nel tema: [filament-5-theme-reference](filament-5-theme-reference.md).

**Core Principle**: NO Controllers, NO web.php routes - ONLY Folio + Volt + Filament

## Critical Rules

### 1. Theme Asset Build System


### `critical-rules-consolidated.md` — Regole Critiche Consolidate - Tema Meetup

# Regole Critiche Consolidate - Tema Meetup

## Data

[DATE]

## ⚠️ REGOLE CRITICHE OBBLIGATORIE

### 0. Selezione del Tema Pubblico (Source of Truth)

**REGOLA**: Il tema pubblico NON si deduce “a occhio” dai Blade. La sorgente di verità è la configurazione locale.

**Dove**:

- `.env`: `APP_URL=http://laravelpizza.local`
- `laravel/config/local/laravelpizza/xra.php`: chiave `pub_theme` (es. `Meetup`)

**Esempio**:

```php

### `dashboard-integration.md` — Integrazione Dashboard - Tema Meetup

# Integrazione Dashboard - Tema Meetup

## Panoramica

Questo documento spiega come il dashboard del modulo Meetup si integra con il tema Meetup, creando un'esperienza coerente tra l'area admin e l'interfaccia pubblica della piattaforma Laravel Pizza Meetups.

## Architettura del Sistema

### Modulo Meetup
- **Funzione**: Gestisce la logica di business per gli eventi meetup
- **Componenti principali**: Modello Event, Filament Resources, Dashboard
- **Struttura**: Architettura modulare basata su Laraxot

### Tema Meetup
- **Funzione**: Fornisce l'interfaccia utente pubblica e l'esperienza frontend
- **Stack utilizzato**: Laravel Folio + Laravel Volt + Tailwind CSS
- **Principi**: DRY, KISS, architettura modulare

## Integrazione del Dashboard


### `dashboard-page-design.md` — Dashboard Page Design - Laravel Pizza Meetups

# Dashboard Page Design - Laravel Pizza Meetups

## Data: [DATE]

## 🎯 Overview

Questo documento descrive il design e l'implementazione della pagina dashboard per Laravel Pizza Meetups, basato sul design di laravelpizza.com/dashboard.

## 📊 Struttura Dashboard

### Layout Generale
- **Background**: Dark theme (slate-900)
- **Navigation**: Sticky top con logo, links, user menu, logout
- **Main Content**: Grid layout con sezioni principali e sidebar
- **Footer**: Dark con links

### Sezioni Principali

#### 1. Navigation Bar
- Logo pizza + "Laravel Pizza Meetups"

### `database-testing-configuration.md` — Database Testing Configuration for Meetup Theme

# Database Testing Configuration for Meetup Theme

## CRITICAL: Database Configuration Rules

**⚠️ LEGGI QUESTO PRIMA DI QUALSIASI MODIFICA ALLE CONFIGURAZIONI DATABASE:**

1. **MAI forzare le connessioni** con `config()` in CreatesApplication
2. **MAI inventare variabili environment** come `NOTIFY_DB_DATABASE`, `GDPR_DB_DATABASE`
3. **MAI aggiungere connessioni hardcode** in `config/database.php`
4. **MAI eseguire migrate in TestCase setUp()** - Vedi [TestCase Setup Rules](../../modules/xot/docs/testcase-setup-critical-rules.md)

Vedi [Critical Rules](../../modules/xot/docs/database-configuration-critical-rules.md) per dettagli completi.

## .env.testing Configuration (CRITICAL)

### ❌ WRONG APPROACH (NEVER DO THIS)

```bash
# WRONG - Do NOT invent new environment variables
NOTIFY_DB_DATA

### `dependency-intelligence.md` — Dependency Intelligence - Theme Meetup

# Dependency Intelligence - Theme Meetup

Aggiornato il 2026-03-02 da dipendenze `package.json` tema + runtime PHP da `composer show`.

## Frontend toolchain (`devDependencies`)

| Package | Constraint |
|---|---|
| `@tailwindcss/forms` | `^0.5.10` |
| `@tailwindcss/typography` | `^0.5.19` |
| `@tailwindcss/vite` | `^4.1.18` |
| `@tailwindplus/elements` | `^1.0.14` |
| `@types/node` | `^24.10.1` |
| `alpinejs` | `^3.15.0` |
| `autoprefixer` | `^10.4.22` |
| `axios` | `^1.11.0` |
| `concurrently` | `^9.0.1` |
| `daisyui` | `^5.1.22` |
| `laravel-vite-plugin` | `^2.0.1` |
| `playwright` | `^1.58.1` |

### `design-implementation-plan.md` — Piano Implementazione Design - Laravel Pizza

# Piano Implementazione Design - Laravel Pizza

## Data: [DATE]

## 🎯 Obiettivo
Adattare il design elegante di laravelpizza.com (community meetup) al nostro sistema di ordinazione pizze, mantenendo l'estetica moderna ma con contenuti e funzionalità appropriate.

## 📊 Analisi Design Originale

### Diff tra stato attuale (01c) e target laravelpizza.com (01b)

- **Tema colore**
  - 01c: background bianco, icona blu generica, layout da software HR.
  - 01b: background dark `bg-slate-950` con gradient, accenti rossi brand Laravel Pizza Meetups.
- **Branding & header**
  - 01c: nessun brand "Laravel Pizza Meetups", nessuna navbar sticky in alto.
  - 01b: navbar sticky con logo pizza, testo "Laravel Pizza Meetups" e link `Events`, `Community Chat`, `Login`, `Sign Up`.
- **Hero**
  - 01c: titolo "

### `development-workflow-css-js-changes.md` — Workflow Sviluppo - Modifiche CSS/JS

# Workflow Sviluppo - Modifiche CSS/JS

> **Aggiornato il 2026-11-12 — `npm run copy` non esiste più.** `public_html/themes/<Tema>` è un symlink a
> `laravel/Themes/<Tema>/public` e `public_html/assets/<modulo>` a `laravel/Modules/<Modulo>/public`: dopo
> `npm run build` il sito vede già la build. Le istruzioni di copia qui sotto sono storiche. Regola e motivi:
> [public-html-symlink-assets.md](/laravel/Modules/Xot/docs/wiki/concepts/public-html-symlink-assets.md).

## Data
[DATE]

## ⚠️ REGOLA CRITICA

**OGNI VOLTA che modifichi file CSS (`resources/css/app.css`) o JavaScript (`resources/js/app.js`), DEVI eseguire `npm run build && npm run copy` per vedere le modifiche nel browser.**

## Perché?

### 1. Vite Compilation

I file CSS e JS sono **source files** che devono essere compilati da

### `differenze-grafica-approfondimento.md` — Approfondimento tecnico: Logo Footer e Coerenza Brand

# Approfondimento tecnico: Logo Footer e Coerenza Brand

Questo documento approfondisce le discrepanze tecniche del logo nel footer e fornisce la mappatura esatta dei file per l'allineamento.

## 1. Analisi Comparativa Logo Footer

### 1.1 Produzione (laravelpizza.com)
- **Icona**: Pizza slice rossa (piena).
- **Testo**: "Laravel Pizza Meetups" (singola riga).
- **Sezione**: Include un blocco "Made with <3 for the Laravel community".
- **Screenshot**: `docs/visual-analysis/footer/footer-laravelpizza-com.png`

### 1.2 Locale (Meetup Theme)
- **Icona**: SVG geometrico con cerchi e rombi (stile "layers").
- **Testo**: "Laravel Pizza Meetups" (singola riga).
- **Sezione**: Copyright standard.
- **Screenshot**: `docs/visual-analysis/footer/footer-locale-it.png`

## 2. Mappatura Codice e File


### `differenze-grafica-e-miglioramenti.md` — Differenze grafica e miglioramenti

# Differenze grafica e miglioramenti

Questo documento analizza in dettaglio le differenze visive tra l'implementazione locale del tema **Meetup** e il sito target `laravelpizza.com`, definendo una roadmap di miglioramento.

**Approfondimento tecnico** (mappatura file, righe di codice, SVG, checklist): [differenze-grafica-approfondimento](differenze-grafica-approfondimento.md).

## 🖼️ Analisi per Sezione

### 1. Header & Navigation
- **Logo**: 
    - *Locale*: Icona pizza curva (SVG) con sfondo rosso.
    - *Target*: Testo "Laravel Pizza Meetups" accanto all'icona.
    - **Miglioramento**: Integrare il testo del brand nel componente logo con il font corretto.
- **Menu**:
    - *Locale*: Include "Events", "Community Chat", "Language Selector", "Theme Toggle".
    - *Target*: Menu più minima

### `docs-first-workflow.md` — Docs-First Workflow (Meetup Theme)

# Docs-First Workflow (Meetup Theme)

## Regola locale

Prima di modificare view/component/layout del tema Meetup:

1. studiare la docs del tema (`00-index.md` e guide rilevanti);
2. aggiornare almeno un documento in `Themes/Meetup/docs`;
3. allineare regole globali (`docs/rules`, `docs/memory`, `docs/skills`) se cambia il metodo operativo;
4. valutare aggiornamento/creazione Issue e Discussion GitHub;
5. solo dopo applicare modifiche al codice.

## Focus operativo

- Evitare regressioni runtime (`view:cache`, risoluzione componenti Blade).
- Mantenere la documentazione di troubleshooting aggiornata insieme ai fix.

### `docs-studio-completo.md` — 📚 Studio Cartelle Docs - Conclusione

# 📚 Studio Cartelle Docs - Conclusione

## 🎯 **Obiettivo Raggiunto**
Ho completato con successo lo studio approfondito delle cartelle `docs` all'interno dei moduli e del tema Meetup, analizzando la struttura, le convenzioni e la qualità della documentazione.

---

## 📁 **Struttura Cartelle Docs Identificata**

### **Moduli Presenti**
```
laravel/Modules/
├── Activity/          # 150+ file docs
├── Cms/              # 120+ file docs  
├── Gdpr/             # 80+ file docs
├── Geo/              # 200+ file docs
├── Job/              # 90+ file docs
├── Lang/             # 100+ file docs
├── Media/            # 110+ file docs
├── Meetup/           # 300+ file docs

### `enhanced-header-design.md` — Enhanced Header Design Documentation

# Enhanced Header Design Documentation

## Overview

The enhanced header component for Laravel Pizza Meetups provides a professional, modern navigation experience inspired by laravelpizza.com with significant improvements in design, functionality, and user experience.

## Key Features

### 🎨 **Visual Design**
- **Authentic Italian Pizza Logo**: Custom SVG with realistic pizza slice, pepperoni, cheese drips, and golden crust
- **Professional Typography**: Stacked "Laravel Pizza" + "Meetups" layout
- **Modern Color Scheme**: Red primary with slate gray supporting colors
- **Smooth Animations**: Hover effects, transitions, and micro-interactions

### 🌍 **Language Switcher**
- **Country Flags**: Visual flag emojis for each supported language
- **Dropdown Menu**: Smooth fade/scale animations
- 

### `error-analysis-and-solution.md` — Error Analysis and Solution - Laravel Pizza Meetups Theme

# Error Analysis and Solution - Laravel Pizza Meetups Theme

## Date: [DATE]

## Critical Error Identified

### What I Got Wrong

**I created a PIZZERIA theme instead of a MEETUP/COMMUNITY platform theme.**

### The Mistake

I analyzed the HTML files and saw:
- Pizza-related content
- Menu pages
- Cart functionality
- "Order Now" buttons

**I ASSUMED** this was a pizza delivery/ordering website.


### `event-rendering-flow.md` — Event Rendering Flow in Meetup Theme

# Event Rendering Flow in Meetup Theme

This document details how events are rendered in the Meetup theme, focusing on the interplay between the `events.json` configuration, the Folio page, and the Blade components, ensuring dynamic loading and SEO-friendly URLs.

## 1. Event Listing Page (`/it/events`)

The main event listing page is dynamically generated based on a JSON configuration file and rendered through a generic Folio page and a dedicated Blade component.

### Workflow:

1.  **`events.json` Configuration (`config/local/laravelpizza/database/content/pages/events.json`)**:
    *   This file defines the structure and content for the `/events` page.
    *   It contains a `content_blocks` array, where each block specifies its `type`, `slug`, and `data`.
    *   For the event list, a bl

### `evidenzia-differenze.md` — Evidenzia differenze

# Evidenzia differenze

Riepilogo rapido delle principali discrepanze identificate tra l'ambiente locale e la produzione.

## 🚀 Punti Chiave

| Elemento | Stato | Differenza Principale |
| :--- | :--- | :--- |
| **Color Palette** | ⚠️ | La versione locale usa ancora il bianco in alcune sezioni; il target è completamente Dark. |
| **Logo & Brand** | ⚠️ | Manca il testo "Meetups" accanto alla slice nel logo dell'header. |
| **Effetti Card** | ❌ | Le card locali mancano dei gradienti di bordo e del blur tipico del target. |
| **Typography** | ✅ | Font Inter allineato correttamente. |
| **Layout Responsivo** | ✅ | Struttura mobile-first rispettata. |

## 📸 Link Rapidi agli Screenshot

- [Visualizza Locale (Dev)](./screenshots/grafica-confronto/local-dev.png)
- [Visualizza Target (Prod)](./scre

### `filament-5/upgrade-analysis.md` — Filament 5.x Upgrade Analysis & Implementation

# Filament 5.x Upgrade Analysis & Implementation

## 🚀 Overview
The Meetup theme has been upgraded to **Filament 5.1**. This upgrade brings significant changes to the way assets are managed (Tailwind CSS 4 integration) and how components are rendered.

## 🛠 Technical Changes

### 1. Asset Management (Tailwind 4)
Filament 5.x is optimized for **Tailwind CSS 4**. Our theme now uses the standard `@tailwindcss/vite` plugin in `vite.config.js`.

**Key Update**:
In `resources/css/app.css`, we now import Filament component styles directly using the new v5 paths:
```css
@import 'tailwindcss';

/* Essential Filament v5 Imports */
@import '../../vendor/filament/support/resources/css/index.css';
@import '../../vendor/filament/actions/resources/css/index.css';
@import '../../vendor/filament/forms/reso

### `filament-5-bases-study.md` — Filament 5 Bases Study - Theme Impact (2026-03-02)

# Filament 5 Bases Study - Theme Impact (2026-03-02)

## Focus tema
Per il tema Meetup, la compatibilità critica è su:
- rendering Folio/Volt
- integrazione blocchi CMS
- localizzazione URL

## Impatti dallo studio cross-project
1. `laravel/folio` non uniforme tra progetti Fila5: evitare assunzioni su comportamento non documentato.
2. Filament 5 è stabile nel cluster, ma differenze minori di versione possono cambiare API componenti.
3. Il tema deve restare agnostico (`pub_theme::`) e non legarsi a workaround specifici di un solo progetto.

## Uso durante incidenti
- Se rottura su routing/rendering, confrontare subito con baseline `base_laravelpizza` + `base_fixcity_fila5`.
- Se rottura su UI amministrativa collegata al tema, validare comportamento contro `Filament 5.2+`.

## Riferimento
- 

### `filament-5-theme-reference.md` — Filament 5 – riferimento per il tema Meetup

# Filament 5 – riferimento per il tema Meetup

Riferimento ufficiale: [Filament 5 – Installation](https://filamentphp.com/docs/5.x/introduction/installation).

## Requisiti Filament 5

- **PHP** 8.2+
- **Laravel** 11.28+
- **Tailwind CSS** v4.1+

## Due modalità di utilizzo

1. **Panel builder** – pannello completo (es. admin): `composer require filament/filament:^5.0` + `php artisan filament:install --panels`. Crea `app/Providers/Filament/AdminPanelProvider.php`. Nel nostro progetto il panel admin è registrato a livello applicazione (non nel tema).
2. **Componenti singoli** – uso di tabelle, form, azioni, notifiche, widget dentro view Blade/Livewire. Si installano i pacchetti necessari (tables, schemas, forms, infolists, actions, notifications, widgets).

## Setup nel progetto

- **Applic

### `filament-5x-installation-comprehensive-guide.md` — Filament 5.x Installation & Configuration Guide

# Filament 5.x Installation & Configuration Guide

## 📋 **SUMMARY ESECUTIVO**

Ho analizzato a fondo la documentazione Filament 5.x e creato una guida completa per implementare Filament nel progetto Laravel Pizza Meetups seguendo gli standard Laravel 12.

---

## 🎯 **FILAMENT 5.x KEY POINTS**

### 1. **Architettura Modulare**
- ✅ **Panel Builder**: Interfaccia drag-and-drop per pannelli admin
- ✅ **Componenti Individuali**: Reusable UI components  
- ✅ **AI-Assisted Development**: Integrazione con AI agent per sviluppo accelerato
- ✅ **Performance Ottimizzata**: Vite + Tailwind CSS

### 2. **Requisiti di Sistema**
- PHP 8.2+ ✅
- Laravel 11.28+ ✅
- Node.js 18+ ✅

### `filament-widgets-not-livewire-critical-rule.md` — ⚠️ REGOLA CRITICA: Filament Widgets, NON Livewire Diretto

# ⚠️ REGOLA CRITICA: Filament Widgets, NON Livewire Diretto

## 🎯 Principio Fondamentale

**NEL PROGETTO NON USIAMO LIVEWIRE DIRETTAMENTE - USIAMO SOLO WIDGET FILAMENT!**

Questa è una regola **ASSOLUTA** e **CRITICA** che deve essere sempre rispettata.

## ❌ VIETATO ASSOLUTO

### 1. Componenti Livewire Puri

```php
// ❌ MAI creare componenti Livewire puri
namespace Modules\Meetup\Http\Livewire;

use Livewire\Component;

class EventDetail extends Component
{

### `folio-container-routing-priority.md` — Folio Container Routing Priority: index.blade.php vs [slug].blade.php

# Folio Container Routing Priority: index.blade.php vs [slug].blade.php

## Problema

Per la URL `/it/events/laravel-beginners-pizza-night`, Folio usa `[container0]/[container1]/index.blade.php` invece di `[container0]/[slug].blade.php`.

## Causa Tecnica: La Pipeline di Folio

Il file `vendor/laravel/folio/src/Router.php` (linee 55-81) esegue un ciclo `for` su ogni segmento URL. Per ogni segmento, passa lo stato attraverso una **Pipeline** con quest'ordine **fisso e non modificabile**:

```
Step 1: MatchRootIndex                               → /
Step 2: MatchDirectoryIndexViews                      → dir/index.blade.php (dir letterale)
Step 3: MatchWildcardViewsThatCaptureMultipleSegments → [...param].blade.php
Step 4: MatchLiteralDirectories                       → events/ (cartella sta

### `folio-dynamic-container-model-binding.md` — Folio Container Routing - Pattern Agnostic

# Folio Container Routing - Pattern Agnostic

## Principio Fondamentale: Separazione Router/Resolver

**La pagina Folio DEVE essere completamente agnostica** - non deve contenere alcuna logica di business, loading di modelli, o risoluzione di contenuti.

```
[container0]/[slug0]/index.blade.php  → SOLO router (passa parametri)
content-resolver.blade.php            → LOGICA di risoluzione
```

### Perché questa separazione?

1. **Separazione responsabilità (SRP)**: Folio page = routing, Resolver = business logic
2. **Testabilità**: Il resolver può essere testato separatamente
3. **Manutenzione**: Cambiare logica non tocca le route
4. **DRY**: Un resolver per tutte le pagine container
5. **Estensibilità**: Aggiungere nuovi container senza toccare le route

## Struttura Corretta

### `folio-dynamic-routing.md` — Folio Dynamic Routing with [container0]

# Folio Dynamic Routing with [container0]

## Philosophy

Using `[container0]` is a **dynamic, generic routing pattern** that follows the same philosophy as the CMS catch-all `[slug].blade.php`.

### Why [container0]?

1. **DRY**: One blade file handles ALL sections
2. **Consistency**: Same pattern as root-level `[slug]` for CMS pages
3. **Flexibility**: Add new sections without creating new directories
4. **Simplicity**: Single routing structure for all dynamic content
5. **Agnostic**: No hardcoded model references - auto-detects from config or naming conventions

## Pattern

```
pages/
├── [slug].blade.php              → /{slug} (CMS)
├── [container0]/

### `folio-filament-widgets-integration.md` — Folio + Filament Widgets Integration Guide

# Folio + Filament Widgets Integration Guide

## Overview

This document describes the proper integration between **Laravel Folio** (page-based routing), **Blade components** (static content), and **Filament Widgets** (interactivity).

## ⚠️ CRITICAL RULE: NO Pure Livewire!

**We NEVER use pure Livewire components directly.** Instead, we always use **Filament Widgets** for any interactivity.

| Need | Use Instead |
|------|-------------|
| Pure Livewire Component | ❌ DON'T USE |
| Interactive UI | ✅ Filament Widget (extends XotBaseWidget) |
| Form handling | ✅ Filament Form Widget |
| Dashboard stats | ✅ Filament Chart/Stats Widget |

## Architecture Layers

```

### `folio-implementation-plan.md` — Piano Folio + Volt per il tema Meetup

# Piano Folio + Volt per il tema Meetup

## 1. Scopo del documento

Questo documento definisce un **piano di implementazione** per portare il tema HTML Meetup:

- da `resources/html/*.html` + layout statici
- a **pagine Folio + componenti Volt** dentro `resources/views/pages`

mantenendo i vincoli del progetto:

- niente controller/rotte dentro `web.php`/`api.php` per il frontoffice.
- routing file-based con Folio.
- interattività con Volt (Livewire 3), solo dove serve.
- Filament usato solo per il backoffice/admin.

## 2. Stato attuale

- Esistono già pagine HTML statiche nel tema:
  - `index.html` (home/landing marketing)

### `folio-page-localization.md` — Folio Page Localization Rules

# Folio Page Localization Rules

## Critical Rule

Folio does NOT automatically set locale from URL. You MUST add locale setting in every public/auth page.

## Implementation

Add this at the TOP of every Folio page (before any other code):

```php
<?php
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;

// Set locale from URL segment
$segments = request()->segments();
$locale = $segments[0] ?? 'it';
if (in_array($locale, ['it', 'en', 'es', 'de', 'fr', 'ru'], true)) {
    LaravelLocalization::setLocale($locale);
    app()->setLocale($locale);

### `folio-pages-json-only-rule.md` — Regola Critica: Pagine Folio = Solo JSON, NO Blade Files

# Regola Critica: Pagine Folio = Solo JSON, NO Blade Files

## Data
[DATE]

## ⚠️ REGOLA CRITICA OBBLIGATORIA

**PER CREARE UNA NUOVA PAGINA PUBBLICA (FRONTOFFICE), SEGUIRE SEMPRE QUESTA REGOLA:**

### ❌ VIETATO
- **NON creare file Blade** in `Themes/Meetup/resources/views/pages/{slug}.blade.php` per pagine dinamiche
- **NON creare rotte** in `routes/web.php` o `routes/api.php`
- **NON creare controller** per pagine pubbliche

### ✅ OBBLIGATORIO
- **Creare SOLO file JSON** in `config/local/laravelpizza/database/content/pages/{slug}.json`
- Il file `[slug].blade.php` già esiste e gestisce automaticamente tutte le pagine dinamiche
- Il componente `<x-page side="content" :slug="$slug" />` legge automaticamente il JSON corrispondente

## Come Funziona il Sistema

### `footer-logo-analysis.md` — Confronto Logo Footer - Analisi Dettagliata

# Confronto Logo Footer - Analisi Dettagliata

## 📊 **Screenshot Generati**

### **Footer Screenshot**
- **Locale**: `laravel/Themes/Meetup/docs/screenshots/footer-comparison/local-footer.png`
- **Laravelpizza.com**: `laravel/Themes/Meetup/docs/screenshots/footer-comparison/laravelpizza-footer.png`

---

## 🔍 **Analisi Confronto**

### **1. Logo Footer - Confronto Visivo**

#### **Locale (Laravel Pizza Meetups)**
```blade
<!-- Footer Section -->
<footer class="bg-slate-950 border-t border-slate-800">
    <div class="container mx-auto px-4 py-12">
        <div class="grid md:grid-cols-4 gap-8">

### `footer-logo-confronto.md` — Confronto logo footer – laravelpizza.com vs tema Meetup

# Confronto logo footer – laravelpizza.com vs tema Meetup

Analisi delle **differenze del logo nel footer** tra [laravelpizza.com](https://laravelpizza.com/) e la nostra implementazione (es. [127.0.0.1:8000/it](http://127.0.0.1:8000/it)), con roadmap per l’allineamento.

Gli screenshot della sezione footer sono in:

- `screenshots/footer/footer-local-it.png`
- `screenshots/footer/footer-laravelpizza.png`

---

## 1. Situazione attuale

### 1.1 Nostro footer (sections/footer.blade.php)

- **Logo**: usa il componente `<x-ui.logo>` (pizza slice), **coerente con l’header**.
- **Verifica**: confermare che `<x-ui.logo>` sia presente e che i colori siano leggibili in dark.

### 1.2 Nostro header (sections/header.blade.php)


### `frontend-asset-management.md` — Frontend Asset Management in Themes

# Frontend Asset Management in Themes

## Data
[DATE] (Aggiornato)

## Objective

To clearly document the process and rationale behind executing Node.js-related commands (`npm install`, `npm run build`, `npm run copy`) within specific theme directories. This serves as a fundamental rule for managing frontend assets in this modular Laravel application.

## ⚠️ REGOLA CRITICA

Frontend asset compilation and dependency management commands (such as `npm install`, `npm run dev`, `npm run build`, or custom scripts like `npm run copy`) **must be executed within the root directory of the respective theme or module's frontend project.**

### Per Tema Meetup

```bash
cd /var/www/_bases/base_laravelpizza/laravel/Themes/Meetup
npm install
npm run dev
npm run build

### `gdpr-compliance-theme.md` — GDPR Compliance - Meetup Theme

# GDPR Compliance - Meetup Theme

## Overview

Questo documento definisce i requisiti GDPR (General Data Protection Regulation - Regolamento UE 2016/679) per il tema Meetup di LaravelPizza.com, implementato secondo D.Lgs. 101/2018 e le best practices AGID per il frontend.

## Frontend GDPR Requirements

### 1. Cookie Banner (Provvedimento 229/2014 Garante Privacy)

#### Requisiti Minimi

Il banner cookie deve essere implementato secondo le seguenti specifiche:

**Posizione e Layout:**
- Posizionato in alto o in basso alla pagina (full width)
- Non deve coprire più del 25% dello schermo su mobile
- Z-index elevato per essere sempre visibile
- Colore di sfondo contrastante (es. #0f2b46)
- Testo bianco con contrasto minimo 4.5:1 (WCAG 2.1 AA)

### `genesis-starter-kit-analysis.md` — Genesis Starter Kit - Analysis & Patterns

# Genesis Starter Kit - Analysis & Patterns

**Date**: 29 Novembre 2024
**Source**: [github.com/thedevdojo/genesis](https://github.com/thedevdojo/genesis)
**Tech Stack**: TALL (TailwindCSS + Alpine.js + Laravel + Livewire) + Folio + Volt

---

## 📦 Cos'è Genesis?

**Genesis** è uno starter kit Laravel ufficiale by DevDojo che fornisce un boilerplate completo per applicazioni TALL stack con Folio + Volt.

### Installation

```bash
laravel new my-app --using=devdojo/genesis
composer run dev  # or npm run dev
```

---

### `git-merge-conflicts-resolution.md` — Risoluzione Conflitti Merge Git - Helper.php

# Risoluzione Conflitti Merge Git - Helper.php

**Status**: ✅ Risolto
**Scopo**: Documentare la risoluzione dei conflitti di merge in `Modules/Xot/helpers/Helper.php`

---

## 🔴 Problema Identificato

### `grafica-confronto-laravelpizza.md` — Grafica vs laravelpizza.com

# Grafica vs laravelpizza.com

## Obiettivo
L'obiettivo è raggiungere la parità visiva (Pixel Parity) con il sito di riferimento `laravelpizza.com`.  

## Metodologia
Utilizziamo il sistema di screenshot per confrontare l'ambiente di sviluppo locale con il sito di produzione.  

### Screenshot di Confronto
Gli screenshot sono organizzati nella cartella `screenshots/grafica-confronto/`:

1.  **Sito Target (Produzione)**: [target-prod.png](./screenshots/grafica-confronto/target-prod.png)
2.  **Sito Locale (Sviluppo)**: [local-dev.png](./screenshots/grafica-confronto/local-dev.png)

## Workflow di Analisi
1.  **Cattura**: Utilizzo degli strumenti MCP per generare screenshot aggiornati.
2.  **Confronto**: Analisi delle discrepanze in header, hero, componenti e footer.
3.  **Documentazione**: R

### `graphics-refinement.md` — Graphics Refinement - Meetup Theme

# Graphics Refinement - Meetup Theme

This document records the refinements made to the website graphics to align with the visual standards of `laravelpizza.com`.

## Goal
Achieve visual parity with the production site, specifically focusing on the logo, theme consistency, and interactive elements in the navigation bar.

## Implemented Changes

### 1. Header Logo
- **Before**: Generic triangle SVG.
- **After**: Official-style curved pizza slice (FontAwesome based) with red background and white/light highlights.
- **Files**: Modified `Themes/Meetup/resources/html/components/navigation.html`.

### 2. Theme Switcher (Dark/Light Mode)
- **Feature**: Added a Sun/Moon toggle button in the navigation bar.
- **Persistence**: Theme preference is saved in `localStorage` and applied on page load to p

### `header-auth-cta-localization-ux.md` — Header Auth CTA Localization UX

# Header Auth CTA Localization UX

## Problema

Nel nav pubblico del tema non possono comparire CTA auth in italiano quando la pagina e' in una lingua diversa.

Inoltre i due bottoni devono avere una gerarchia visiva piu' chiara:

- `login` come azione secondaria;
- `register` come CTA primaria.

## Regola

I CTA auth dell'header devono usare solo chiavi di traduzione del tema:

- `pub_theme::navigation.auth.login`
- `pub_theme::navigation.auth.register`

Mai stringhe hardcoded come `Accedi` o `Registrati` dentro il Blade.


### `header-auth-localization-and-cta-rule.md` — Header Auth Localization And CTA Rule

# Header Auth Localization And CTA Rule

## Regola

Nella header navigation le label auth non possono essere hardcoded in italiano.

Devono sempre passare da:

- `pub_theme::navigation.auth.login`
- `pub_theme::navigation.auth.register`

## UI rule

Per guest navigation:

- `login` deve essere CTA secondaria;
- `register` deve essere CTA primaria;
- i due bottoni devono avere gerarchia visiva chiara e linkare alle route localizzate `/auth/login` e `/auth/register`.
- la `headernav` CMS non deve duplicare markup/style/copy auth: deve delegare al partial condiviso `pub_theme::components.ui.auth-buttons`.


### `header-nav-logo-lingua-theme.md` — Header nav: logo, dropdown lingua, toggle light/dark

# Header nav: logo, dropdown lingua, toggle light/dark

**Componente**: `resources/views/components/sections/header.blade.php`

## Logo

Il logo in header è lo **stesso di laravelpizza.com**: SVG spicchio di pizza con path `M12 2L22 20H2L12 2z` e cerchi (pepperoni) alle coordinate 8,14 / 12,12 / 14,16 / 10,17, fill `#fef2f2`. Riferimento: `resources/html/components/navigation.html`. Il link punta a home localizzata (`LaravelLocalization::localizeUrl('/')`).

## Dropdown lingua

Dropdown in linea con la grafica del sito:
- Stile: `bg-slate-200/80 dark:bg-slate-800`, bordo `border-slate-300 dark:border-slate-600`, hover `border-red-500/50`
- Menu a tendina: `bg-slate-100 dark:bg-slate-800`, bordo `border-slate-200 dark:border-slate-700`
- Lingue da `config('laravellocalization.supportedLocal

### `headernav-auth-cta-localization-uiux.md` — Headernav Auth CTA: Localization + UI/UX

# Headernav Auth CTA: Localization + UI/UX

## Obiettivo

Evitare label italiane fuori da locale `it` e migliorare la qualita' visuale/accessibile dei bottoni `login/register` in header.

## Requisiti funzionali

1. Le label devono provenire da traduzioni tema:
   - `pub_theme::navigation.auth.login`
   - `pub_theme::navigation.auth.register`
2. Gli URL devono essere localizzati.
3. Nessun fallback hardcoded italiano quando la lingua corrente non e' `it`.

## Requisiti UI/UX

1. Gerarchia chiara:
   - login = azione secondaria (outline/ghost)
   - register = azione primaria (filled)
2. Stati interattivi consistenti:

### `helper-class-pattern.md` — Pattern Helper Class per Componenti Blade

# Pattern Helper Class per Componenti Blade

## Quando Usare Helper Class invece di Volt

### Caso d'uso: Componenti inclusi via `@include()`

Quando un componente Blade viene incluso tramite `@include()` (non montato come Livewire), non può essere un Volt Component completo. In questo caso si usa una **Helper Class**.

## Struttura Helper Class

```php
<?php
// ⚠️ ATTENZIONE: NON usare declare(strict_types=1); nei file .blade.php
// Se serve strict_types, spostare la classe in un file .php separato in app/Helpers/

// Nel file Blade, prima del markup

class EventDetailHelper
{
    public function __construct(

### `hero-section-display-issue-analysis.md` — Analisi Problema Visualizzazione Hero Section

# Analisi Problema Visualizzazione Hero Section

## Data
[DATE]

## Problema Identificato

La hero section non viene visualizzata correttamente. Confrontando l'immagine attuale (Image #1) con quella desiderata (Image #2) e con la versione HTML statica, sono state identificate le seguenti differenze:

### Differenze Principali

1. **Titolo non visualizzato correttamente**:
   - **Atteso**: "Laravel Developers." (bianco) + "Pizza. Community." (rosso) su due righe
   - **Attuale**: Il titolo potrebbe non essere visualizzato o formattato male

2. **Struttura dati non allineata**:
   - Il componente hero usa `@props(['data'])` e accede a `$data['subtitle']`, `$data['description']`, etc.
   - Ma `page-content.blade.php` fa `@include($block->view, $block->data)`, che passa le chiavi dell'array co

### `homepage-alignment-completed.md` — Homepage Alignment Completato - Locale vs Produzione

# Homepage Alignment Completato - Locale vs Produzione

**Status**: ✅ Completato
**Scopo**: Documentare le correzioni applicate per allineare la homepage locale a quella di produzione

---

## ✅ Correzioni Applicate

### 1. Titolo Hero Section

**Problema**: Il titolo mostrava "Laravel Developers . Pizza . Community" con spazi prima dei punti.

**Soluzione**:
- Corretto il parsing del titolo nel componente `hero/main.blade.php`
- Gestisce correttamente i punti attaccati: "Laravel Developers. Pizza. Community."
- Prima parte in bianco, seconda parte ("Pizza. Community.") in rosso

**File Modificato**: `Themes/Meetup/resources/views/components/blocks/hero/main.blade.php`


### `homepage-alignment-process.md` — Processo di Allineamento Homepage - Documentazione Completa

# Processo di Allineamento Homepage - Documentazione Completa

**Status**: ✅ Completato
**Scopo**: Documentare il processo completo di allineamento della homepage locale con quella di produzione, inclusi screenshot e spiegazioni dettagliate

---

## 📸 Screenshot di Riferimento

### Screenshot Salvati

Gli screenshot sono salvati nella cartella `Themes/Meetup/docs/screenshots/`:

1. **`homepage-locale-after-fixes.png`** - Homepage locale dopo le correzioni
2. **`homepage-produzione-reference.png`** - Homepage di produzione come riferimento

**Nota**: Gli screenshot vengono presi automaticamente durante il processo di analisi e allineamento per documentare visivamente le differenze e le correzioni applicate.

---


### `homepage-block-implementation-plan.md` — Homepage Block Implementation Plan

# Homepage Block Implementation Plan

## Objective

To fully implement the `http://127.0.0.1:8000/it` route (rendered by `Themes/Meetup/resources/views/pages/index.blade.php`) by creating all necessary Blade views for content blocks defined in `/var/www/_bases/base_laravelpizza/laravel/config/local/laravelpizza/database/content/pages/home.json`. The ultimate goal is to make the local homepage visually consistent with `https://laravelpizza.com/`.

## Problem

The application currently throws `view not found` exceptions for missing content block Blade files (e.g., `pub_theme::components.blocks.hero.main`). This prevents the full rendering of the homepage defined by `home.json`.

## Analysis & Strategy

The `home.json` file dictates the structure and content of the homepage using a series of 

### `homepage-visual-alignment-analysis.md` — Analisi Allineamento Visivo Homepage - Locale vs Produzione

# Analisi Allineamento Visivo Homepage - Locale vs Produzione

**Status**: ✅ Analisi Completa
**Scopo**: Identificare e correggere tutte le differenze visive tra `http://127.0.0.1:8002/it` e `https://laravelpizza.com/`

---

## 🔍 Differenze Identificate

### 1. Titolo Hero Section

**Locale (ERRATO)**:
```
"Laravel Developers . Pizza . Community"
```
- Spazi prima dei punti
- Parsing errato nel componente hero

**Produzione (CORRETTO)**:
```

### `html-alignment-check.md` — Verifica Allineamento HTML con Business Logic

# Verifica Allineamento HTML con Business Logic

## Data: [DATE]

## Contesto
L'HTML statico in `resources/html/` deve essere allineato con:
- Business logic documentata in `Modules/Meetup/docs/business-logic.md`
- Database schema in `Modules/Meetup/docs/DATABASE-SCHEMA.md`
- Analisi reale sito in `Modules/Meetup/docs/real-website-analysis.md`

## Verifica Correzioni Utente

L'utente ha corretto l'HTML per riflettere una **pizzeria tradizionale** invece di un sistema di meetup:

### ✅ Correzioni Applicate
1. **Meta tags**: Cambiati da "meetup community" a "pizza artigianale, consegna"
2. **Schema.org**: Cambiato da `Organization` a `Restaurant`
3. **Navigation**:
   - Rimossi: Events, Community Chat
   - Aggiunti: Menu, Chi Siamo, Contatti, Carrello

### `ide-helper-models-wave-impact.md` — IDE Helper Models Wave Impact On Theme


# IDE Helper Models Wave Impact On Theme

## Perche' interessa il tema

Il tema non esegue `ide-helper:models`, ma subisce direttamente la qualita' dei PHPDoc dei modelli pubblici.

## Impatto pratico

- PHPDoc piu' accurati riducono errori statici su pagine profilo, eventi e componenti che leggono modelli pubblici;
- annotazioni sbagliate o generate senza controllo propagano rumore anche nei file frontoffice;
- per questo la wave `ide-helper:models -W` va trattata come manutenzione del contratto dati, non come semplice tooling.

## Nota contract-first

- se ide-helper annota `creator` come `\Modules\Meetup\Models\Profile|null`, il tema riceve un contratto troppo stretto;
- il tipo corretto per queste relazioni trasversali resta `\Modules\Xot\Contracts\ProfileContract|null`.

### `implementation-log.md` — Implementation Log: Logo Updates and Documentation

# Implementation Log: Logo Updates and Documentation

## Date: [DATE]

## Overview
This document captures the implementation of logo updates across all HTML pages to ensure consistency with the official laravelpizza.com logo.

## Files Updated

### HTML Files with Logo Updates
All HTML files in `/Themes/Meetup/resources/html/` were updated to use the correct pizza slice logo in the footer:

1. **login.html** - Updated footer logo to use the stroke-based pizza slice SVG
2. **register.html** - Already had correct logo in footer
3. **about.html** - Updated footer logo to use the stroke-based pizza slice SVG
4. **contact.html** - Updated footer logo to use the stroke-based pizza slice SVG
5. **menu.html** - Updated footer logo to use the stroke-based pizza slice SVG
6. **cart.html** - Updated 

### `implementation-status.md` — Implementation Status of Recommendations

# Implementation Status of Recommendations

## Date: [DATE]

## Current Implementation Status

Based on my analysis of the existing code, I found that many of the "recommended" features from theme-improvements.md are already implemented:

### ✅ Already Implemented

#### 1. Accessibility Enhancements
- ✅ Skip links for keyboard navigation (added in app.js)
- ✅ ARIA roles and attributes throughout components
- ✅ Semantic HTML structure
- ✅ Proper focus management
- ✅ Screen reader announcements for cart updates

#### 2. SEO Improvements
- ✅ Open Graph tags (via metatags component)
- ✅ Twitter Card tags (via metatags component)

### `implementation-summary.md` — ✅ Riepilogo Implementazione - Tema Meetup TailwindCSS + Vite

# ✅ Riepilogo Implementazione - Tema Meetup TailwindCSS + Vite

## 🎯 Obiettivo Completato

Creazione versione TailwindCSS + Vite di laravelpizza.com in `/var/www/_bases/base_laravelpizza/laravel/Themes/Meetup/resources/html` usando MCP.

## 📦 Cosa è Stato Implementato

### 1. ✅ Analisi e Setup MCP

**MCP Utilizzati:**
- ✅ `WebFetch` - Tentativo analisi laravelpizza.com (JS blocking rilevato)
- ✅ `filesystem` - Gestione file e directory
- ✅ `memory` - Tracking decisioni design
- ✅ `sequential-thinking` - Pianificazione architettura

**Configurazione MCP:**
- ✅ `.cursor/mcp.json` - Aggiunto Playwright per UI testing
- ✅ `.cursor/UI_UX_MCP_GUIDE.md` - Guida completa UI/UX con MCP
- ✅ Documentazione MCP consolidata

### `inbound-marketing-strategies.md` — Inbound Marketing Strategies - Meetup Theme

# Inbound Marketing Strategies - Meetup Theme

## Core Principles

-   **Attract**: Create valuable content and experiences that naturally draw your target audience to you.
-   **Engage**: Build lasting relationships by providing insights and solutions that align with their needs and goals.
-   **Delight**: Provide outstanding experiences that encourage users to become promoters of your brand.

## Implementation Guidelines

-   **Content Marketing**:
    -   **Blog Posts**: Create high-quality blog posts about Laravel development, community events, and relevant tech topics.
    -   **Event Summaries**: Publish summaries and recaps of past meetups.
    -   **Tutorials**: Offer tutorials or guides related to the project's features (e.g., "How to create your first Folio page").
-   **SEO (Sea

### `kinetic-ux-checklist.md` — kinetic ux checklist (meetup theme)

# kinetic ux checklist (meetup theme)

## scopo

Applicare kinetic/immersive design al tema `Meetup` in modo **riusabile** e **misurabile**:

- migliorare coinvolgimento e percezione qualità
- guidare la navigazione (orientamento, gerarchia, feedback)
- preservare performance e accessibilità

Fonti di riferimento: [berger.team](https://www.berger.team/it/website/kinetisches-webdesign-bewegung-als-zentrales-designelement/), [evoluzioneinformatica.it](https://www.evoluzioneinformatica.it/2026/02/web-design-immersivo-nel-2026-cose-e-perche-sta-cambiando-il-modo-di-progettare-i-siti/), [sparkinweb.com](https://www.sparkinweb.com/post/micro-interazioni-sul-sito-quanto-sono-importanti/), [visibilia.net](https://www.visibilia.net/2025/01/a-cosa-servono-le-animazioni-web/).

## regole tema (vincol

### `language-switcher-bug-fix-critical.md` — 🚨 **CRITICAL BUG FIX: Language Switcher Refresh Issue**

# 🚨 **CRITICAL BUG FIX: Language Switcher Refresh Issue**

## 🎯 **PROBLEMA IDENTIFICATO**

Ho trovato il bug CRITICO che hai menzionato! Il language switcher fa il refresh della pagina ma non aggiorna correttamente la lingua, mostrando sempre l'italiano anche dopo aver selezionato un'altra lingua.

---

## 🔍 **ANALISI DEL PROBLEMA**

### **Bug Sintomatici**
```javascript
// ❌ PROBLEMA: refresh() usa window.location.href senza preservare lingua
location.href = newUrl; // Perde il contesto linguistico

// ✅ SOLUZIONE: reindirizzamento linguistico corretto
location.href = newUrl.replace(/\/$/, '/' + selectedLocale + '/');
```

### **Root Cause**

### `language-switcher-ux-best-practices.md` — 🌍 **Language Switcher UX/UI - Best Practices 2026**

# 🌍 **Language Switcher UX/UI - Best Practices 2026**

## 📊 **ANALISI COMPLETA**

Ho studiato a fondo le tendenze UX/UI 2026 per language selector basandomi su ricerche di Google, best practices e design pattern moderni.

---

## 🎯 **PRINCIPI FONDAMENTALI 2026**

### **1. Contextual Awareness 🧠**
- **Smart Detection**: Suggerimento automatico basato su geolocalizzazione
- **Browser Preferences**: Rispetto delle impostazioni del browser
- **Previous Session Memory**: Ricorda ultima lingua visitata
- **Content-Based**: Adatta lingua al contenuto visualizzato

### **2. Accessibility First ♿**
- **WCAG 2.1 AA Compliance**: Contrasti colore, dimensioni minime 44px
- **Screen Reader Support**: ARIA labels corrette e semantic HTML
- **Keyboard Navigation**: Tab order e focus management

### `laravel-folio-governance.md` — Theme Meetup Folio Governance

# Theme Meetup Folio Governance

## Obiettivo

Nel tema `Meetup` le pagine pubbliche devono seguire il contratto nativo di Laravel Folio invece di introdurre routing parallelo o parsing manuale superfluo.

## Regole pratiche

- Usare la gerarchia file/cartelle come fonte primaria della route pubblica.
- Usare `index.blade.php` per il root di sezione e filename dinamici per i segmenti reali.
- Se la pagina richiede middleware condivisi con altre pagine della stessa area, spostarli nel mount Folio del provider invece che replicarli nel Blade.
- Se il path incorpora locale o altre concern trasversali, la pagina non deve ricostruire da sola l'intero contesto se quel contesto puo' essere risolto nel mount o in middleware.
- `render()` va riservato a esigenze di response/view composition, non a 

### `laravel-folio-volt-theme.md` — Laravel Folio + Volt Frontend Implementation Guide

# Laravel Folio + Volt Frontend Implementation Guide

## Overview

This document provides specific guidance for implementing Laravel Folio and Volt within the Meetup theme for the Laravel Pizza project. The theme leverages modern Laravel frontend patterns while maintaining the pizza community metaphor.

## Theme Architecture with Folio + Volt

### Frontend Route Structure

The Meetup theme utilizes Laravel Folio for all public-facing routes, organized within the modular structure as follows. The routing is automatically handled by `Modules\Cms\Providers\FolioVoltServiceProvider`.

```
Themes/Meetup/resources/views/
├── pages/                    # Public-facing pages (Folio routes)
│   ├── index.blade.php       # Home page - / (localized: /en/, /it/, etc.)
│   ├── events/
│   │   ├── index.

### `laravel-localization-governance.md` — Theme Meetup And Laravel Localization

# Theme Meetup And Laravel Localization

## Obiettivo

Nel tema `Meetup` il prefisso locale deve controllare la lingua del documento, le URL navigate dall'utente e gli elementi SEO del markup.

## Regole pratiche

- `/de` deve produrre pagina tedesca, non solo una route valida.
- Il layout principale deve esporre `lang` coerente con la locale attiva.
- Il language switcher deve usare `LaravelLocalization::getLocalizedURL()` o helper equivalenti del package.
- I link tematici verso pagine CMS, auth, eventi, profili e form submission devono essere localizzati con helper del package.
- Se la default locale e' nascosta nell'URL, il tema deve considerare normale il redirect verso URL senza prefisso default e non introdurre link misti.

## Test minimi del tema

- Verificare la home per almeno `i

### `laravel-pizza-theme-implementation.md` — Laravel Pizza Meetups Theme Implementation

# Laravel Pizza Meetups Theme Implementation

## Date: [DATE]

## Objective
Implement the Laravel Pizza Meetups design to match the original laravelpizza.com website, ensuring the site at http://127.0.0.1:8002/it appears identical to https://laravelpizza.com/.

## Components Updated

### 1. Header Component
- **File**: `Themes/Meetup/resources/views/components/blocks/navigation/header-main.blade.php`
- **Changes**:
  - Updated to dark theme with red accents
  - Added pizza icon and proper navigation items
  - Implemented sticky navigation with backdrop blur
  - Added mobile menu support

### 2. Hero Component
- **File**: `Themes/Meetup/resources/views/components/blocks/hero/main.blade.php`
- **Changes**:

### `layout-best-practices.md` — Layout Best Practices - Meetup Theme

# Layout Best Practices - Meetup Theme

## Core Principles

- **Single-Column Layout**: All forms should use a single-column layout to guide the user's eye and simplify navigation, especially on mobile devices.
- **Logical Grouping**: Group related fields into logical sections (e.g., "Account Information", "Personal Details") to make forms appear less intimidating and easier to process.
- **Minimalism**: Embrace a minimalist design approach, focusing only on essential elements to reduce visual clutter and improve clarity.

## Implementation Guidelines

- **Form Width**: The registration form should have a maximum width to ensure readability on large screens, while remaining responsive and full-width on mobile. Avoid overly narrow, centered forms.
- **Spacing**: Use a consistent spacing sys

### `layout-component-strategy.md` — Layout Component Strategy: `x-layouts.app` vs `x-layouts.main`

# Layout Component Strategy: `x-layouts.app` vs `x-layouts.main`

## Objective

To clarify and formalize the hierarchy and correct usage of layout components (`x-layouts.app`, `x-layouts.main`, etc.) within the `Meetup` theme, ensuring consistency, proper structure, and adherence to the project's architectural principles.

## Problem Description

A recent discussion highlighted potential confusion or incorrect usage of layout components in Folio pages. Specifically, there was a point regarding whether `index.blade.php` should use `<x-layouts.public>` or `<x-layouts.app>`, and implicitly, how `x-layouts.main` fits into this structure.

## Analysis & Reasoning

The project's layout strategy follows a layered, hierarchical approach:

1.  **`x-layouts.main` (The Foundational HTML Document):**


### `layout-hierarchy-rules.md` — Layout Hierarchy Rules

# Layout Hierarchy Rules

## Overview
The project uses a strict layout hierarchy to ensure consistency and maintainability.

## Layouts

### 1. `x-layouts.main`
- **Purpose**: The absolute barebones HTML document structure.
- **Content**: `<!DOCTYPE html>`, `<html>`, `<head>` (with `<x-metatags />`), `<body>`.
- **Usage**: This is the foundation for all other layouts. It should rarely be used directly by pages unless they need complete control over the body content without any wrapping structure.

### 2. `x-layouts.app`
- **Purpose**: The primary application layout.
- **Extends**: `x-layouts.main`
- **Content**: Includes the site's consistent header/navigation (`<x-header />`) and footer (`<x-footer />`).
- **Usage**: This is the default layout for most public-facing pages (Home, Events, C

### `layout-philosophy-laraxot.md` — Layout Philosophy - Laraxot Architecture

# Layout Philosophy - Laraxot Architecture

## La Filosofia

Nella architettura Laraxot, esiste UN SOLO layout entry point: `<x-layouts.app>`

### ❌ SBAGLIATO
```blade
<!-- In Folio pages - NON fare così -->
<x-layouts.public>
    ...
</x-layouts.public>

<x-layouts.dashboard>
    ...
</x-layouts.dashboard>
```

### ✅ CORRETTO
```blade

### `layout-structure-correction.md` — CORREZIONE - Struttura Layout Corretta

# CORREZIONE - Struttura Layout Corretta

## ❌ Errore Fatto

Ho creato una struttura sbagliata con "smart delegation" che non rispetta le convenzioni Laraxot.

### Struttura Sbagliata Implementata
```
layouts/app.blade.php → delega a sidebar o public (SBAGLIATO!)
layouts/public.blade.php → layout con nav/footer
layouts/app/sidebar.blade.php → dashboard
```

## ✅ Struttura Corretta Laraxot

### Layout Types
1. **`layouts.app`** - Layout pubblico COMPLETO
   - Include: `<x-navigation>`, `<x-footer>`
   - Per: Homepage, Events, About, ecc.
   - Utenti: Guest e Authenticated

### `layout-system-analysis.md` — Layout System Analysis - Problema Namespace pub_theme

# Layout System Analysis - Problema Namespace pub_theme

## Problema Identificato

### Errore
```
InvalidArgumentException
Unable to locate a class or view for component [pub_theme::components.layouts.main]
```

### Causa
Il namespace `pub_theme::` non è registrato correttamente o il percorso della vista non è accessibile.

## Come Funziona il Sistema

### View Namespaces in Laravel
I namespace delle viste come `pub_theme::` devono essere registrati in un Service Provider.

Esempio:
```php

### `livewire-volt-filament5-governance.md` — Livewire Volt Filament 5 Governance

# Livewire Volt Filament 5 Governance

## Fonte primaria studiata

- `livewire/volt`
- Livewire 4.x components docs
- `filamentphp/filament` branch `5.x`
- `filamentphp/spatie-laravel-google-fonts-plugin`

## Stack reale del tema

Il tema `Meetup` non monta automaticamente un panel Filament completo.

Nel tema sono dichiarati package Filament modulari:

- `filament/actions`
- `filament/forms`
- `filament/infolists`
- `filament/notifications`
- `filament/schemas`

### `locale-prefix-rendering-rule.md` — Theme Meetup Locale Prefix Rendering Rule

# Theme Meetup Locale Prefix Rendering Rule

## Regola

Nel tema `Meetup`, una URL come `/de` deve rendere il documento come tedesco.

Segnale minimo verificabile:

- `<html lang="de">`

## Conseguenza

La locale non puo' dipendere solo da logica inline nei singoli Blade.

Deve essere gia' risolta a livello middleware / routing prima che il layout principale venga renderizzato.

Questa regola e' coerente con `mcamara/laravel-localization`: il Blade puo' consumare la locale corrente, non deve diventare il posto in cui la locale viene "riparata".

## Test richiesto


### `localization-guide.md` — Localization — Theme Integration

# Localization — Theme Integration

## Overview

The project uses [mcamara/laravel-localization](https://github.com/mcamara/laravel-localization) for URL-based locale detection. Folio pages are localized via a custom `SetFolioLocale` middleware.

## Supported Locales

| Code | Language | Native | URL Example |
|---|---|---|---|
| `it` | Italian | italiano | `/it/events` |
| `en` | English | English | `/en/events` |
| `de` | German | Deutsch | `/de/events` |
| `fr` | French | français | `/fr/events` |
| `es` | Spanish | español | `/es/events` |
| `ru` | Russian | Pусский | `/ru/events` |

## How It Works

1. User visits `/de/events`

### `localization-standard.md` — Localization Standard (Tema Meetup)

# Localization Standard (Tema Meetup)

## Overview

Il tema Meetup implementa lo standard di localizzazione Laraxot basato su **mcamara/laravel-localization**. Header, footer, nav e componenti usano gli helper del package per URL e locale.

## Package di riferimento

- **mcamara/laravel-localization**: [README](https://github.com/mcamara/laravel-localization)
- **Regola progetto**: [.cursor/rules/laravel-localization-mcamara.mdc](../../../.cursor/rules/laravel-localization-mcamara.mdc)
- **Memoria**: [.cursor/memories/laravel-localization-mcamara.md](../../../.cursor/memories/laravel-localization-mcamara.md)
- **Riferimento completo**: [Modules/Lang/docs/laravel-localization-mcamara-reference.md](../../modules/lang/docs/laravel-localization-mcamara-reference.md)

## Locale detection in Fol

### `logo-implementation-error.md` — Errore Implementazione Logo - Analisi e Correzione

# Errore Implementazione Logo - Analisi e Correzione

## Data: [DATE]

## 🔴 Problema Identificato

### Come Dovrebbe Essere
Il logo su `laravelpizza.com` è uno **spicchio di pizza stilizzato** con:
- Design minimale e pulito
- Forma a spicchio con bordo curvo (crosta) e bordo interno dritto
- Colore rosso (`text-red-500`)
- SVG ottimizzato con path specifici

### Come È Stato Implementato (ERRATO)
Il logo implementato inizialmente aveva:
- Forma circolare con taglio centrale (non corretta)
- Topping rappresentati come cerchi bianchi
- Design troppo complesso e non fedele all'originale

## 🔍 Perché dell'Errore

### `markdown-file-naming-rules.md` — Markdown File Naming Rules

# Markdown File Naming Rules


---

## 📝 Regole per File .md

### Naming Convention

1. ✅ **Lowercase with dashes**: `my-document-name.md`
2. ❌ **NO CamelCase**: ~~`MyDocumentName.md`~~
3. ❌ **NO snake_case**: ~~`my_document_name.md`~~
4. ❌ **NO UPPERCASE**: ~~`MY-DOCUMENT.md`~~

### Exceptions (ONLY)

- ✅ `README.md` (uppercase, standard convention)
- ✅ `CHANGELOG.md` (uppercase, standard convention)

---

### `meetup-dashboard-implementation.md` — MeetupDashboard Implementation in Laravel Pizza Meetups

# MeetupDashboard Implementation in Laravel Pizza Meetups

## Date: [DATE]

## Overview

The MeetupDashboard (located at `Modules/Meetup/app/Filament/Pages/MeetupDashboard.php`) has been enhanced to provide specific insights for the Meetup module. This follows the Filament convention while providing valuable metrics for meetup organizers.

## Architecture Context

- **Front Office**: Uses Folio+Volt for public pages (`/it/events`, `/it`, etc.)
- **Back Office**: Uses Filament for admin panels and management (`/admin/...`)
- **MeetupDashboard**: Filament admin page for meetup-specific metrics and insights

## Implementation Details

### Enhanced Widgets
1. **MeetupStatsOverviewWidget**: Shows key event statistics (Total Events, Published Events, Upcoming Events)
2. **EventCalendarWidget**: 

### `memories/cms-theme-runtime-memory.md` — CMS Theme Runtime Memory

# CMS Theme Runtime Memory

## Core Architecture Understanding

### 1. **Configuration-Driven Theme System**

The entire theme system is configuration-driven through `xra.php`:

```php
'main_module' => 'Meetup',
'pub_theme' => 'Meetup',
'register_pub_theme' => true,
```

**Key Insight:** Both main module and pub theme can be the same (Meetup), meaning the same module provides both business logic and frontend rendering.

### 2. **Multi-Layer Namespace Registration**

Views are registered with multiple namespaces for flexibility:


### `memories/testing-memory.md` — Memory: TestCase inheritance

# Memory: TestCase inheritance

- Decisione: standardizzare tutti i `Modules/*/tests/TestCase.php` su `XotBaseTestCase`.
- Data: 2026-03-03.
- Motivazione: DRY, KISS, bootstrap uniforme, riduzione dei bug da configurazioni divergenti.

### `memories/theme-registration-namespace.md` — Theme Registration and Namespace Standardization

# Theme Registration and Namespace Standardization

## 🚨 CRITICAL RULE: USE `pub_theme::` NAMESPACE

In this project, frontend themes (located in `Themes/`) are NOT registered using their lowercase directory names as namespaces. Instead, they are registered under a generic namespace determined by the view resolution logic.

### Standard Namespaces
- **Frontoffice**: ALWAYS use `pub_theme::` (e.g., `pub_theme::components.ui.particles`)
- **Backoffice (Admin)**: ALWAYS use `adm_theme::`

### ❌ WRONG
```blade
@include('meetup::components.ui.particles')
<x-meetup::ui.particles />
```

### ✅ CORRECT
```blade
@include('pub_theme::components.ui.particles')
<x-pub_theme::ui.particles />

### `merge-conflicts-list.md` — merge-conflicts-list


See canonical documentation: ../../docs/shared-components/merge-conflicts-list.md

### `metatags-blade-error-fix.md` — Metatags Blade Syntax Error Fix

# Metatags Blade Syntax Error Fix

## Objective

To resolve the `ParseError - Internal Server Error: syntax error, unexpected end of file, expecting "elseif" or "else" or "endif"` occurring in `Themes/Meetup/resources/views/components/layouts/main.blade.php`. This error is caused by a Blade syntax issue due to redundant asset directives being passed to the `<x-metatags>` component.

## Problem Description

Despite correctly structuring `main.blade.php` to call the `<x-metatags>` component, a `ParseError` persists. The error message "syntax error, unexpected end of file, expecting 'elseif' or 'else' or 'endif'" at `main.blade.php:20` (which corresponds to the `<body>` tag) strongly indicates an unclosed Blade directive or a structural error *within the content rendered by `<x-metatags>`*.



### `metatags-component-structure-analysis.md` — Analisi Struttura Componente Metatags

# Analisi Struttura Componente Metatags

## Data
[DATE]

## ⚠️ IMPORTANTE - Struttura Componente

Il componente `<x-metatags>` **già include il tag `<head>` completo** nel suo template. Non è un componente da inserire dentro un `<head>`, ma **sostituisce completamente** il tag `<head>`.

## Struttura Componente

### Template: `Modules/Cms/resources/views/components/metatags.blade.php`

```blade
<head>
    <title>{{ $meta->getTitle() }}</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    {{-- SEO Basics --}}

### `metatags-component-usage.md` — Uso Componente Metatags - Regola Critica

# Uso Componente Metatags - Regola Critica

## Data
[DATE]

## ⚠️ REGOLA CRITICA

**NEVER scrivere manualmente il tag `<head>` nei layout Blade. Usa SEMPRE il componente `<x-metatags>`.**

## Perché?

### 1. Centralizzazione e DRY

Il componente `<x-metatags>` centralizza tutta la gestione dei metatag in un unico punto:
- `Modules/Cms/app/View/Components/Metatags.php` - Logica componente
- `Modules/Cms/resources/views/components/metatags.blade.php` - Template

**Vantaggi:**
- ✅ Modifiche ai metatag in un solo file
- ✅ Consistenza su tutte le pagine

### `migration-helper-boundary-note.md` — Migration Helper Boundary Note

# Migration Helper Boundary Note

The theme has no direct database migration layer.  
When editing module migrations used by this theme ecosystem (for example `Modules/Meetup`), prefer `XotBaseMigration` helper methods without redundant outer guards.

## Practical rule

- Use `tableCreate()` directly.
- Do not add an extra `if (! $this->tableExists())` around `tableCreate()`.
- Keep update logic in a separate guarded block for existing tables only.


### `missing-layout-section-fix-plan.md` — Missing Layout Section Fix Plan: `view not found: pub_theme::components.sections.header.v1`

# Missing Layout Section Fix Plan: `view not found: pub_theme::components.sections.header.v1`

## Objective

To resolve the `view not found` exception by identifying the missing Blade file (`pub_theme::components.sections.header.v1`) and creating it with appropriate content, thereby allowing the application's layout to render correctly.

## Problem Description

The application is now successfully bootstrapping and serving, but a new `view not found: pub_theme::components.sections.header.v1` exception is occurring. This error happens during the rendering of the main application layout.

*   **Error Location:** `view not found: pub_theme::components.sections.header.v1`
*   **Context from Stack Trace:** The error originates from `Themes/Meetup/resources/views/components/layouts/app.blade.php:

### `missing-pages-analysis.md` — Missing Pages Analysis - Laravel Pizza Meetups

# Missing Pages Analysis - Laravel Pizza Meetups

## Data
[DATE]

## Obiettivo

Analizzare tutte le pagine presenti nel prototipo HTML statico e implementarle nel sistema Laravel con Folio + JSON content.

## Stato Attuale

### ✅ Pagine Implementate

1. **Homepage** (`/` o `/it`)
   - File Folio: `Themes/Meetup/resources/views/pages/index.blade.php`
   - File JSON: `config/local/laravelpizza/database/content/pages/home.json`
   - Status: ✅ Implementata e funzionante

2. **Events** (`/events` o `/it/events`)
   - File Folio: Dynamic via `[slug].blade.php`

### `missing-view-fix-plan.md` — Missing View Fix Plan: `view not found: pub_theme::components.blocks.hero.main`

# Missing View Fix Plan: `view not found: pub_theme::components.blocks.hero.main`

## Objective

To resolve the `view not found` exception by identifying the missing Blade file (`pub_theme::components.blocks.hero.main`) and creating it with appropriate placeholder content, thereby allowing the application to render the homepage. This will also involve understanding the dynamic page composition mechanism using `home.json`.

## Problem Description

The application is currently failing with a `view not found: pub_theme::components.blocks.hero.main` exception when attempting to render a page (likely the homepage). This error prevents the application from starting successfully and serving any frontend content.

*   **Error Location:** `view not found: pub_theme::components.blocks.hero.main`
*  

### `next-steps-implementation.md` — Next Steps: Completamento Implementazione Delivery Theme

# Next Steps: Completamento Implementazione Delivery Theme

**Status**: IN CORSO
**Priorità**: ALTA

---

## Situazione Attuale

### ✅ Completato
1. Documentazione problemi Tailwind v4
2. Documentazione problema index.html revert
3. Logo pizza slice creato (`resources/html/images/pizza-slice-logo.svg`)
4. IMPLEMENTATION-LOG.md aggiornato
5. CSS verificato (già corretto con `@theme`)

### ❌ Da Completare URGENTE

1. **index.html**: Ancora in versione meetup, serve conversione completa a delivery
2. **Logo**: Non ancora applicato in tutti i file

### `no-hardcoded-theme-strings-rule.md` — No Hardcoded Theme Strings Rule

# No Hardcoded Theme Strings Rule

## Regola

Nel tema non devono esistere stringhe UI hardcoded nei Blade, nei componenti, nei layout o nei block pubblici.

Ogni testo visibile all'utente deve arrivare da chiavi di traduzione del namespace corretto, in particolare:

- `pub_theme::...` per le traduzioni del tema;
- `module::...` per testi canonici che appartengono a un modulo.

## Perche'

- evita mismatch tra lingua URL e lingua resa in pagina;
- impedisce fallback italiani dentro pagine tedesche, francesi, inglesi, spagnole o russe;
- rende testabile la localizzazione reale del markup;
- mantiene DRY il copy pubblico invece di duplicarlo nei Blade.

## Regole operative


### `npm-commands-execution-rule.md` — Regola Generale: Esecuzione Comandi NPM in Temi e Moduli

# Regola Generale: Esecuzione Comandi NPM in Temi e Moduli

## Data
[DATE]

## ⚠️ REGOLA CRITICA

**I comandi NPM (`npm install`, `npm run build`, `npm run dev`, `npm run copy`, etc.) DEVONO essere eseguiti SEMPRE nella directory root del tema o modulo, NON nella root del progetto Laravel.**

## Perché?

### 1. Risoluzione Path Relativi

Ogni tema/modulo ha il suo `vite.config.js` che usa `resolve(__dirname, ...)` per risolvere i path:

```javascript
// vite.config.js in Themes/Meetup/
import { resolve } from 'path';

export default defineConfig({

### `package-dependency-chaos-map.md` — Package Dependency Chaos Map (Meetup Theme)

# Package Dependency Chaos Map (Meetup Theme)

## Catalogo completo
- [Composer Packages Full Catalog (2026-03-02)](../../../Modules/Xot/docs/composer-packages-full-catalog-2026-03-02.md)

## Pacchetti studiati rilevanti
- `laravel/framework`
- `laravel/folio`
- `livewire/volt`
- `mcamara/laravel-localization`
- `filament/filament`

## Rischi principali
1. View namespace non risolto (`pub_theme::`).
2. Routing pagina dinamica non coerente con Folio.
3. Asset mismatch dopo build/copy.

## Test operativo minimo
```bash
cd laravel/Themes/Meetup

### `page-context-data-bag.md` — Theme Rule: Page Context Goes Through `$data`

# Theme Rule: Page Context Goes Through `$data`

Nel tema, quando una route Folio o un block delega a `<x-page>`, il contesto dinamico va passato solo tramite `:data`.

## Esempio corretto

```blade
<x-page
    side="content"
    :slug="$this->pageSlug"
    :data="$this->data"
/>
```

Con `mount()` o nel blocco PHP del caller:

```php
$this->data = [
    'container0' => $this->container0,
    'slug0' => $this->slug0,

### `page-creation-strategy.md` — Page Creation Strategy: JSON-Driven Content Blocks

# Page Creation Strategy: JSON-Driven Content Blocks

## Objective

To define and document the correct, "Laraxot"-aligned strategy for creating new content pages within the application, ensuring consistency, modularity, and adherence to the data-driven content approach.

## The Rule

New content pages (e.g., `contact`, `about`, `dashboard`, `profile`, `events`) should **not** be created as direct, standalone Blade files (e.g., `contact.blade.php`). Instead, their structure and content blocks must be defined by creating a `.json` file in the centralized content directory:

`/var/www/_bases/base_laravelpizza/laravel/config/local/laravelpizza/database/content/pages/`

The name of the JSON file (e.g., `contact.json`) will correspond to the page's `slug`.

## Reasoning

This JSON-driven page cr

### `passworddata-integration.md` — PasswordData Integration in Meetup Theme

# PasswordData Integration in Meetup Theme

## 📋 Overview

This document describes the integration of `PasswordData` class across all registration forms in the Meetup theme, ensuring consistent, secure, and GDPR-compliant password management.

## 🎯 Why PasswordData for Meetup Theme?

### Philosophy
The Meetup theme serves as the public-facing registration interface for LaravelPizza.com meetups. PasswordData integration ensures:

1. **Consistent User Experience** - Same password requirements across all registration flows
2. **Enterprise Security** - Meetup attendees' data is protected with strong password policies
3. **GDPR Compliance** - Automatic compliance with EU data protection regulations
4. **Multilingual Support** - Helper text in 6 languages for international meetups
5. **Tenant-Aw

### `phpstan-module-blockers-impact.md` — Module Quality Blockers Impact On Theme


# Module Quality Blockers Impact On Theme

## Perche' questa nota esiste

Il tema `Meetup` dipende dal buon stato dei moduli, soprattutto `Cms` e `User`.

## Impatto pratico

- se migration e factory nei moduli sono sintatticamente rotte, i quality gate globali smettono di essere affidabili;
- questo rallenta anche la verifica di regressioni frontoffice del tema, perche' il feedback statico complessivo si interrompe prima dei veri type errors applicativi;
- i fix tema possono quindi apparire "verdi" localmente mentre il repository resta rosso su blocker infrastrutturali nei moduli.

## Regola operativa

Quando si lavora sul tema e un run globale di `phpstan analyse Modules` fallisce con severe syntax errors, bisogna distinguere:

- regressioni del tema;
- blocker sintattici di moduli dipe

### `phpstan-syntax-errors-resolution.md` — PHPStan Syntax Errors Resolution - Theme Meetup

# PHPStan Syntax Errors Resolution - Theme Meetup

**Tema**: Meetup  
**Livello PHPStan**: 10  
**Status**: ✅ **DOCUMENTAZIONE AGGIORNATA**

---

## 📊 Contesto

Durante l'analisi PHPStan Level 10 sui moduli, sono stati risolti errori di sintassi bloccanti che impedivano l'analisi completa.

**Errori risolti**:
- ✅ `Modules/Notify/Models/EmailTemplate.php`
- ✅ `Modules/Notify/Models/Theme.php`
- ✅ `Modules/Xot/lang/pt_br/health.php`

---

## 🔍 Pattern Identificati

### `pixel-parity-events.md` — Pixel Parity Analysis - Events Pages

# Pixel Parity Analysis - Events Pages

## Screenshots Captured

### Events List Page
| Versione | URL | Stato |
|----------|-----|-------|
| Locale | http://127.0.0.1:8000/it/events | Eventi caricati dinamicamente dal modello |
| Riferimento | https://laravelpizza.com/events | Eventi con dati completi e design ricco |

### Event Detail Page
| Versione | URL | Stato |
|----------|-----|-------|
| Locale | http://127.0.0.1:8000/it/events/laravel-11-release-pizza-party | Struttura base presente, contenuti placeholder |
| Riferimento | https://laravelpizza.com/events/1 | Design completo con tutte le sezioni |

## Analisi Comparativa Dettagliata

### Events List Page - Gap Analysis


### `profile-page-design.md` — Profile Page Design - Laravel Pizza Meetups

# Profile Page Design - Laravel Pizza Meetups

## Data: [DATE]

## 🎯 Overview

Questo documento descrive il design e l'implementazione della pagina profilo utente per Laravel Pizza Meetups, basato sul design di laravelpizza.com/profile.

## 📊 Struttura Profile Page

### Layout Generale
- **Background**: Dark theme (slate-900)
- **Navigation**: Sticky top con logo, links, user menu, logout (come dashboard)
- **Cover Banner**: Grande area rossa in alto
- **Profile Picture**: Immagine circolare che si sovrappone al banner in basso a sinistra
- **Main Content**: Grid layout con sezioni principali
- **Footer**: Dark con links

### Sezioni Principali


### `profile-view-page-contract.md` — Profile View Page Contract

# Profile View Page Contract

## Pattern

La pagina pubblica `/it/profile/{id}` deve seguire lo stesso pattern di `events.view`:

- route Folio generica `pages/[container0]/[slug0]/index.blade.php`;
- slug CMS `profile.view`;
- JSON `profile_view.json`;
- block presenter puro del tema.

## Dati attesi dal block

Il block `pub_theme::components.blocks.profile.detail` deve poter lavorare con:

- `item` = `Modules\User\Models\User` oppure `Modules\User\Models\Profile` oppure `Modules\Meetup\Models\Profile`;
- `slug0` = identificatore route;
- eventuale `profile` opzionale derivato dall'utente.
- fallback opzionale a query diretta su `User` quando il payload non contiene ancora `item`.


### `project-completion-plan.md` — Project Completion Plan: Laravel Pizza Meetups

# Project Completion Plan: Laravel Pizza Meetups

This document outlines a strategic plan to bring the Laravel Pizza Meetups project from its current state (static HTML with some componentization) to a fully functional, data-driven web application.

---

## Phase 1: Frontend Foundation & UI/UX Standardization

**Goal:** Ensure all user-facing pages are visually consistent, maintainable, and ready for backend integration.

1.  **Component Consolidation:**
    *   **Action:** Audit all existing HTML files in `Themes/Meetup/resources/html/`.
    *   **Deliverable:** Ensure all pages (`index.html`, `login.html`, `register.html`, `events.html`, etc.) use the shared, JavaScript-loaded components for the navigation (`navigation-container`) and footer (`footer-container`).
    *   **Rationale:** E

### `project-philosophy.md` — Filosofia del Progetto LaravelPizza.com - Tema Meetup

# Filosofia del Progetto LaravelPizza.com - Tema Meetup

## Data
[DATE]

## Obiettivo del Tema

**Replicare pixel-perfect `laravelpizza.com` dentro il Meetup Theme** (home, events, menu, pagina contatti, auth, ecc.), con **Folio + Volt** come architettura obbligatoria.

## Principi Fondamentali del Tema

### Frontend Asset Management

**REGOLA CRITICA**: Ogni modifica a `resources/css/app.css` o `resources/js/app.js` richiede `npm run build && npm run copy`.

**Comando**:
```bash
cd /var/www/_bases/base_laravelpizza/laravel/Themes/Meetup
npm run build && npm run copy
```

### `project-purpose-old.md` — 🍕 Laravel Pizza - Scopo del Progetto

# 🍕 Laravel Pizza - Scopo del Progetto

**Tema**: Meetup
**Tipo**: Dual-Purpose Platform

---

## 🎯 Scopo Principale

**Laravel Pizza** è una **piattaforma dual-purpose** che combina:

1. **Pizzeria con Delivery** (Sito Pubblico)
2. **Community di Sviluppatori Laravel** (Area Membri)

Non è solo una pizzeria. Non è solo una community. È **entrambe le cose insieme**.

---

## 🍕 Faccia 1: Pizzeria con Delivery


### `prompts/replikate/corrections-summary.md` — Prompt Corrections Summary - February 9, 2026

# Prompt Corrections Summary - February 9, 2026

## Overview
Comprehensive correction of all prompts in `laravel/Themes/Meetup/docs/replikate/` to fix critical errors and ensure alignment with LaravelPizza brand and architecture.

## Critical Issues Identified

### 1. **Wrong Brand Content**
All prompts contained references to "Marco Sottana - Consulenza Sicurezza" instead of LaravelPizza:
- ❌ "Marco Sottana - Consulenza Sicurezza"
- ❌ "Odontoiatria", "Medicina Veterinaria"
- ❌ "Radioprotezione", "Biosicurezza"
- ❌ "Via Vanzo 86/A, Mogliano Veneto TV"
- ❌ Medical/dental compliance content

### 2. **Wrong Color Palette**
Prompts described colors from a different business:
- Wrong: #1e3a5f (navy blue), #2563eb (blue), #059669 (emerald)
- Correct: #0f172a (slate-900 bg), #dc2626 (red-600 acce

### `prompts/replikate/debugging-troubleshooting.md` — Task: Systematic Debugging and Troubleshooting

# Task: Systematic Debugging and Troubleshooting

## Objective
Provide a structured, efficient approach to identifying, diagnosing, and resolving issues in the LaravelPizza Meetup theme with minimal context waste and maximum accuracy.

## Pre-Task Requirements

### 1. Context Gathering (Mandatory)
Before attempting any fix, systematically gather information:

```
1. Read error messages/logs completely
2. Identify the exact file and line number
3. Check git status to see recent changes
4. Review related documentation
5. Examine similar working code patterns
```

### 2. Information Collection Checklist
- [ ] Full error stack trace captured

### `prompts/replikate/footer.md` — Task: Footer UI/UX and Content Alignment

# Task: Footer UI/UX and Content Alignment

## Objective
Replicate the footer from the target site (`https://laravelpizza.com/`) ensuring visual parity, correct LaravelPizza content, and adherence to the project's Laraxot architecture.

## Target Reference
- **URL**: `https://laravelpizza.com/` (footer appears on ALL pages)
- **Visual Goal**: Very dark background (~slate-950/#0b1120), light text, 3-column layout, subtle top border, bottom bar with copyright.

## Architectural Constraints & Implementation Guide

1. **Component Invocation**: The footer is rendered globally via `<x-section slug="footer" />`. Do NOT call a Blade component directly.

2. **Component Logic**: The slug → Blade view resolution is in `laravel/Modules/Cms/app/View/Components/Section.php`. Study this file to understan

### `prompts/replikate/header.md` — header

in http://127.0.0.1:8001/it non si vede l'headernav ti ricordo che l'headernav e' il componente <x-section slug="header" />  percio' poi devi studiare anche laravel/Modules/Cms/app/View/Components/Section.php  e da quello dovresti capire che il contenuto e' dentro laravel/config/local/laravelpizza/database/content/sections/header.json, per fare un buon lavoro devi anche controllarlo percio' impostati gli mcp che ti servono e fa anche screenshots per fare meglio il tuo lavoro , ti ricordo anche che il headernav dovrebbe vedersi come quello in https://laravelpizza.com/

il login va in /it/auth/login , il register in /it/auth/register  e il register non puo' essere "sign up" dobbiamo sempre avere la ui/ux al top cercati in internet come aumentare la ui/ux la bellezza al top poi aggiornati le 

### `prompts/replikate/home.md` — Task: Homepage Content Review

# Task: Homepage Content Review

## Objective
Analyze the homepage for content-related issues, specifically looking for duplicated or placeholder content that doesn't belong to LaravelPizza.com.

## URL
- **Local Homepage**: http://127.0.0.1:8000/it
- **Target Reference**: https://laravelpizza.com/

## Instructions

### 1. Review Content
Carefully inspect the rendered homepage at the URL above. Look for:
- Content that doesn't match LaravelPizza brand
- Text from other business domains (e.g., "Marco Sottana", "Consulenza Sicurezza", "Odontoiatria", "Medicina Veterinaria")
- Generic placeholder text (e.g., "Lorem Ipsum", "Dolor sit amet")
- Content from TechPlanner or other projects

### 2. Identify Duplication
Check if any sections, blocks, or text passages appear more than once without a 

### `prompts/replikate/laraxot-documentation-patterns.md` — Laraxot Documentation Patterns & Best Practices

# Laraxot Documentation Patterns & Best Practices

## 🎯 Philosophy Overview

**Laraxot = Laravel + Architettura Modulare + DRY + KISS + SOLID + ROBUST**

Questo documento guida l'approccio completo alla scrittura e manutenzione della documentazione nel progetto LaravelPizza Meetups.

---

## 📋 1. Comprensione Iniziale (Understanding Phase)

### Prima di Scrivere Documentazione
- **Logica del codice**: Capisci il flusso e lo scopo
- **Politica architetturale**: Rispetta patterns XotBase, Folio+Volt, Filament
- **Business logic**: Comprendi il dominio (Laravel meetups, non pizzeria!)
- **Filosofia del progetto**: Community-driven, tech-focused
- **Storia del modulo**: Evolutione e decisioni passate
- **Religione architetturale**: Pattern consolidati da NON violare
- **Zen del codice**: Appro

### `prompts/replikate/main-replication-prompt.md` — Task: Full Site Replication and Alignment

# Task: Full Site Replication and Alignment

## Objective
Bring the local `Meetup` theme frontend as close as possible to the target site (`https://laravelpizza.com/`), achieving pixel-parity in design and matching content. This task must strictly adhere to the project's Laraxot architecture.

**Local site URL**: Resolved via APP_URL + Tenant config. Typically `http://127.0.0.1:8000/{locale}`.
**Theme path**: `laravel/Themes/Meetup/` (resolved via `.env` → Tenant → `xra.php` → `pub_theme`).

## Core Architectural Principles
- **DO NOT** use traditional controllers or custom routes in `web.php` for public-facing pages
- **ALL** content pages are driven by Folio and defined by `.json` files in `laravel/config/local/laravelpizza/database/content/pages/{slug}.json`
- **ALL** section data (head

### `prompts/replikate/prompt-engineering-skills.md` — 🧠 Advanced Prompt Engineering Skills 2026

# 🧠 Advanced Prompt Engineering Skills 2026

## 🎯 Core Expertise Areas

### **1. Strategic Prompt Architecture**
- **Chain-of-Thought (CoS)**: Structured reasoning with explicit thinking steps
- **Few-Shot Learning**: Pattern recognition with curated examples
- **System-Role-User Prompts**: Clear boundary definition and expertise specification
- **Multi-Modal Input**: Text + images + structured data synthesis
- **Prompt Compression**: Token optimization without losing context quality
- **Self-Consistency**: Maintaining coherent persona and constraints throughout interaction

### **2. Domain-Specific Knowledge**
- **LaravelPizza Project**: Deep understanding of community meetup platform architecture
- **Laraxot Framework**: Expert in XotBase, Folio+Volt, CMS-driven pages
- **GDPR/Privacy Co

### `prompts/replikate/prompt-writing-guide.md` — Prompt Writing Guide for Meetup Theme

# Prompt Writing Guide for Meetup Theme

This guide establishes the strict rules for writing prompts for the Meetup theme. All new and updated prompts must adhere to these standards.

## 1. Path Corrections & Naming Conventions

**CRITICAL**: Always use correct paths for LaravelPizza Meetup theme:

- **Theme Path**: `laravel/Themes/Meetup/`
  - ❌ WRONG: `Themes/Meetup`, `Themes/Meet`, `Two/`
  - ❌ WRONG: `/Themes/Meetup/` (absolute path)
  - ✅ CORRECT: `laravel/Themes/Meetup/`

- **Module Path**: `laravel/Modules/Meetup/`
  - ❌ WRONG: `Modules/Meetup`, `Modules/<nome progetto>`
  - ✅ CORRECT: `laravel/Modules/Meetup/`

- **Config Path**: `laravel/config/local/laravelpizza/`
  - ❌ WRONG: `config/local/laravelpizza`, `config/local/<nome progetto>`
  - ✅ CORRECT: `laravel/config/local/laravel

### `prompts/replikate/reference-analysis.md` — LaravelPizza.com Homepage Replication & Enhancement Plan

# LaravelPizza.com Homepage Replication & Enhancement Plan

## Target: https://laravelpizza.com/
## Our Site: `/{locale}` (resolved via APP_URL + Tenant + `xra.php` → `pub_theme` → `laravel/Themes/Meetup/`)

---

## STRUTTURA E GESTIONE CONTENUTI (Strict Rules)

1. **Filosofia Componenti**: Utilizziamo **Filament PHP** per il builder e **Laravel Folio + Volt** per il frontend.
   - Docs Builder: https://filamentphp.com/docs/5.x/forms/builder

2. **Sorgenti Dati (JSON)**:
   - Homepage: `laravel/config/local/laravelpizza/database/content/pages/home.json`
   - Sezioni (header, footer): `laravel/config/local/laravelpizza/database/content/sections/{slug}.json`
   - **REGOLA**: Nuovi blocchi di contenuto → modifica JSON, mai hardcodare testo nelle view.

3. **Componenti Blade (Blocks)**:
   - B

### `prompts/replikate/register-architecture.md` — Register Implementation Architecture

# Register Implementation Architecture

## Pattern Utilizzato

Il modulo User utilizza il pattern Filament Widget per la registrazione, seguendo la stessa logica del login.

```blade
@livewire(\Modules\User\Filament\Widgets\Auth\RegisterWidget::class)
```

## Regole Fondamentali

### 1. NO ->label() nei Componenti Filament

**REGOLA ASSOLUTA**: Non utilizzare mai `->label()`, `->placeholder()` o `->helperText()` nei componenti Filament.

Le traduzioni sono gestite automaticamente dal `LangServiceProvider` che legge dai file di traduzione del modulo.

**Esempio CORRETTO:**
```php

### `prompts/replikate/register.md` — Registration Page Implementation Guide

# Registration Page Implementation Guide

> **Objective**: Implement a GDPR-compliant, accessible, high-converting registration page following Laraxot conventions, WCAG 2.2 AAA standards, and modern signup UX best practices.

## Architecture

| Principle | Implementation |
|-----------|----------------|
| **Widget Pattern** | `@livewire(\Modules\Gdpr\Filament\Widgets\Auth\RegisterWidget::class)` |
| **No Labels** | Never use `->label()` — translations handled by LangServiceProvider |
| **GDPR Module** | Registration + consent logic belongs in `Modules/Gdpr` |
| **Folio Page** | `Themes/Meetup/resources/views/pages/auth/register.blade.php` |
| **Blade View** | `Themes/Meetup/resources/views/filament/widgets/auth/register.blade.php` |

```blade
{{-- CORRECT --}}
@livewire(\Modules\Gdpr\Filam

### `prompts/replikate/replicate.md` — Homepage Replication & Improvement Plan

# Homepage Replication & Improvement Plan

## Target: https://laravelpizza.com/
## Our Site: Meetup theme at `/{locale}` (resolved via APP_URL + Tenant config + `xra.php` → `pub_theme`)

---

## Target Site Analysis (Screenshots taken Feb 2026)

### Site Identity
**Laravel Pizza Meetups** - A community platform for Laravel, Filament, and Livewire developers. "Pizza" is a metaphor for meetups and community gathering. This is NOT a food/e-commerce site.

### Section Structure (top to bottom)

1. **Sticky Navigation Bar**
   - Left: Pizza slice logo (SVG, red/dark red) + "Laravel Pizza Meetups" brand text (white, bold)
   - Center: Events (with calendar icon) | Community Chat (with chat icon) | Language selector (globe icon + "English")
   - Right: "Login" (text link) + "Sign Up" (red bg CTA 

### `prompts/replikate/task-completion-report.md` — Task Completion Report - LaravelPizza Replikate Documentation

# Task Completion Report - LaravelPizza Replikate Documentation

## 🎯 Mission Accomplished

**Task**: Migliorare i prompts in `laravel/Themes/Meetup/docs/replikate` con approccio Laraxot completo

**Status**: ✅ **COMPLETED WITH EXCELLENCE**

---

## 📋 Tasks Completed Overview

| # | Task | Status | Impact |
|---|------|--------|---------|
| 1 | ✅ Analisi e correzione `replicate.md` | **COMPLETED** | Fixed critical project path errors |
| 2 | ✅ Sistemazione `replicate.txt` | **COMPLETED** | Converted to proper prompt format |
| 3 | ✅ Correzione `replikate_footer.txt` | **COMPLETED** | Deprecated and replaced with proper file |
| 4 | ✅ Miglioramento `replikate_home.txt` | **COMPLETED** | Updated to LaravelPizza-specific content |
| 5 | ✅ Organizzazione `optimize.txt` | **COMPLETED** | Restru

### `pub-theme-component-namespace-error-analysis.md` — Analisi Errore Namespace Componente pub_theme

# Analisi Errore Namespace Componente pub_theme

## Data
[DATE]

## Problema Identificato

**Errore**: `Unable to locate a class or view for component [pub_theme::components.layouts.main]`

### Causa Root

Il componente `<x-pub_theme::components.layouts.main>` viene usato in `index.blade.php`, ma Laravel non riesce a risolverlo.

### Analisi Tecnica

#### 1. Registrazione Namespace

`CmsServiceProvider::registerNamespaces()` registra:
- **View Namespace**: `app('view')->addNamespace('pub_theme', $theme_dir)`
- **Anonymous Component Path**: `Blade::anonymousComponentPath($componentViewPath)`

### `pub-theme-namespace-fix.md` — Pub Theme Namespace Resolution

# Pub Theme Namespace Resolution

## Issue
The `pub_theme` namespace was not resolving correctly, causing `InvalidArgumentException` when trying to load components like `pub_theme::components.navigation`.

## Solution
We created a `ThemeServiceProvider` in `Themes/Meetup/app/Providers/ThemeServiceProvider.php` to explicitly register the `pub_theme` namespace pointing to the theme's view directory.

## Code
```php
<?php

declare(strict_types=1);

namespace Themes\Meetup\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Blade;

class ThemeServiceProvider extends ServiceProvider

### `public-profile-route.md` — Public Profile Route

# Public Profile Route

## Scope

- la pagina pubblica profilo del tema Meetup vive su `/{$locale}/profile/{id}`;
- `{id}` e' lo `User::id` UUID reale, non `profiles.uuid`;
- la route Folio dedicata e' `profile.view`, separata dal resolver generico `container0/slug0`;
- il catch-all `container0.view` resta compatibile solo come fallback semantico per lo schema builder, non come route primaria del profilo pubblico.

## Why

- il database reale espone `users.id` UUID come identificatore stabile pubblico;
- la tabella `profiles` in questo install non garantisce una colonna `uuid`, quindi forzare lookup `Profile::byUuid()` rompe la pagina;
- una route dedicata resta piu' KISS del piegare `container0/slug0` a un profilo che non e' una collezione tipo `events`.

## Rendering contract

- la view 

### `pwa-implementation.md` — PWA (Progressive Web App) Implementation

# PWA (Progressive Web App) Implementation

## Date: [DATE]

## Implemented Features

### 1. Service Worker
- **File**: `Themes/Meetup/public/sw.js`
- **Purpose**: Provides offline functionality, caching, and PWA features
- **Features**:
  - Caches critical resources (HTML, CSS, JS, key images)
  - Implements cache-first strategy for static assets
  - Fetches from network when cache misses
  - Includes offline fallbacks
  - Cleans up old caches on activation

### 2. Service Worker Registration
- **File**: `Themes/Meetup/resources/js/app.js`
- **Changes**: Added service worker registration code:
  - Checks for service worker support in browser

### `recommendations-analysis.md` — Analysis of Recommendations from theme-improvements.md

# Analysis of Recommendations from theme-improvements.md

## Date: [DATE]

## Critical Recommendations Identified

### 1. Accessibility Enhancements
- [ ] Add skip links for keyboard navigation
- [ ] Improve form error handling with ARIA
- [ ] Add language switching support

### 2. Performance Improvements
- [ ] Add Service Worker for PWA support
- [ ] Implement image lazy loading with Intersection Observer
- [ ] Add critical CSS optimization

### 3. SEO Improvements
- [x] Schema.org structured data is already implemented in content blocks
- [ ] Add Open Graph tags for social sharing
- [ ] Add Twitter Cards for Twitter previews

### `register-improvement-roadmap.md` — 🎯 Piano di Miglioramento Register Clickbait

# 🎯 Piano di Miglioramento Register Clickbait

## 📋 **FASE COMPLETATA: Analisi e Documentazione**

### ✅ **Analisi Design Patterns Studio**
- Analizzato le risorse Dribbble, Landingfolio, Authgear, Typeform
- Capito i pattern di successo per registration forms 2025
- Identificato gli elementi clickbait più efficaci

### ✅ **Documentazione Creata**
- Creato `clickbait-register-implementation-guide.md` con piano completo
- Creato `gdpr-compliance-theme.md` con tutte le linee guida
- Aggiornate note nel CLAUDE.md con regole aggiornate

### ✅ **PasswordData Rifattorizzato**
- Creato `PasswordData.php` con pattern Singleton + Tenant Config
- Pre-configurazione `password.php` per tenant laravelpizza
- Risolti problemi di consistenza e performance

## 🔄 **PROSSIMA FASE: Implementazione Pratica**

### `registration-ui-ux-wcag-gdpr.md` — Registration Page UI/UX, WCAG, and GDPR Best Practices

# Registration Page UI/UX, WCAG, and GDPR Best Practices

This document summarizes best practices for designing and implementing user registration pages, with a focus on UI/UX, Web Content Accessibility Guidelines (WCAG), and GDPR compliance, based on extensive research and project requirements.

## 1. UI/UX Best Practices

### Aesthetics and Layout
-   **Clean and Minimalist**: Prioritize ample whitespace, uncluttered layouts, and clear visual hierarchy to guide the user's eye. Avoid overly complex designs.
-   **Branding Integration**: Subtly integrate brand colors, logos, and imagery. The registration page should feel like a natural part of the brand experience.
-   **Modern UI Elements**: Utilize contemporary UI elements such as rounded corners for input fields and buttons, subtle shad

### `rich-snippets-ready-implementation-strategy.md` — Rich Snippets Ready Strategy For Theme Meetup

# Rich Snippets Ready Strategy For Theme Meetup

## Scopo

Il tema `Meetup` deve consumare structured data affidabile dai modelli pubblici senza ricostruire semantica nel Blade.

## Regola

Il Blade non deve inventare campi `schema.org`.

Il tema deve:

- ricevere JSON-LD gia' normalizzato dal modello o da una resource dedicata;
- renderizzarlo in pagina solo se i dati minimi sono validi;
- evitare fallback semantici deboli che producono markup parziale o fuorviante.

## Pagina evento

Per `/events/{slug}` il tema deve poter renderizzare:


### `roadmap/00-overview.md` — Roadmap overview (Theme Meetup)

# Roadmap overview (Theme Meetup)

## Scope

## Goals

## Non-goals

### `roadmap/01-current-state.md` — Current State - Meetup

# Current State - Meetup

## Baseline

- Stato attuale documentato nei file `docs/` del Tema.
- Presenza di roadmap strutturata in sotto-file.
- Necessita verifica periodica di coerenza tra codice e documentazione.

## Immediate checks

1. Coerenza tra regole architetturali e implementazione runtime.
2. Coerenza tra naming, namespace e percorsi view/traduzioni.
3. Copertura test minima per i flussi critici.

### `roadmap/03-workstreams.md` — Workstreams - Meetup

# Workstreams - Meetup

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

- Test funzionali mirati sui percorsi ad alto rischio.

### `roadmap/04-milestones.md` — Milestones - Meetup

# Milestones - Meetup

## M1 Documentation Baseline

- `roadmap.md` allineato e `docs/roadmap/` completo.
- Link relativi verificati.

## M2 Operational Readiness

- Checklist incident response disponibile.
- Procedure di recovery validate sui casi principali.

## M3 Regression Safety

- Test minimi sui flussi critici in esecuzione regolare.
- Riduzione regressioni ricorrenti.

### `roadmap/chaos-readiness.md` — Meetup Theme Chaos Readiness - 2026-03-02

# Meetup Theme Chaos Readiness - 2026-03-02

## Scope
- Frontend resilience during CMS/theme runtime failures.

## Completed
- Consolidated analysis outcome for template and theme fallback behavior.

## Next Chaos Steps
- Inject missing translation keys and broken partial includes.
- Verify `pub_theme::` fallback behavior and localized URL integrity.

### `rules-testing-no-migrate-fresh.md` — CRITICAL ARCHITECTURE RULE: NO MIGRATE:FRESH

# CRITICAL ARCHITECTURE RULE: NO MIGRATE:FRESH

## Rule
**NEVER** use `migrate:fresh` or the `RefreshDatabase` trait in any test or setup script within this modular architecture (Laraxot).

## Why?
1. **Destructive**: It destroys all tables across the default database connection.
2. **Tenant/Module Coupling**: In a modular application, tables are meant to be isolated. Wiping the entire database crashes other concurrently running tests or removes shared look-up tables that are not seeded correctly per-module.
3. **Data Loss**: Running tests with `RefreshDatabase` against a shared testing database will indiscriminately destroy other modules' data.

## Correct Approach
- Only use `DatabaseTransactions` to rollback state after tests.
- Maintain strict database boundaries.

### `schema-org-page-types.md` — Schema.org Compliance — Theme Integration

# Schema.org Compliance — Theme Integration

## Page Type Mapping

Every page rendered by the Meetup theme must include a `<script type="application/ld+json">` tag with the correct Schema.org `@type`.

### Page Types

| Page Route | Schema.org `@type` | Notes |
|---|---|---|
| `/it` (home) | `WebPage` | Standard homepage |
| `/it/events` | `CollectionPage` | `mainEntity` = `ItemList` of `Event`s |
| `/it/events/{slug}` | `WebPage` | `mainEntity` = `Event` (from model) |
| `/it/profile/{id}` | `ProfilePage` | `mainEntity` = `Person` |
| `/it/terms` | `WebPage` | Legal page |
| `/it/privacy` | `WebPage` | Legal page |
| `/it/about` | `AboutPage` | `mainEntity` = `Organization` |
| `/it/contact` | `ContactPage` | `contactPoint` info |

### ProfilePage Requirements

### `schema-org-rich-snippets-ready.md` — Theme Schema.org Readiness

# Theme Schema.org Readiness

Il tema `Meetup` deve assumere che i dati strutturati arrivino da contratti canonici del dominio `Meetup`, non da assemblaggi ad hoc dispersi nelle Blade.

## Regola

- il tema consuma JSON-LD o nodi schema.org prodotti da model / mapper canonici;
- evitare duplicazione della logica structured data direttamente nelle view;
- quando una pagina renderizza un `Event`, `Venue`, `Performer`, `Sponsor` o `Profile`, la view deve preferire il payload schema canonico del dominio.

## Implicazione pratica

Per essere davvero `rich snippets ready`, il tema deve poter comporre:
- `Event` come root entity;
- `Place`, `Person`, `Organization`, `Review`, `EventReservation` come nested entities o grafi collegati;
- breadcrumb, organization, website e altri graph node solo se 

### `screenshot-analysis-report.md` — Screenshot Analysis Report - Laravel Pizza Meetups vs laravelpizza.com

# Screenshot Analysis Report - Laravel Pizza Meetups vs laravelpizza.com

**Analyst**: AI Agent con screenshot capabilities  
**Server Locale**: http://127.0.0.1:8000/it  
**Target Reference**: https://laravelpizza.com

---

## 🎯 **ANALISI VISIVA COMPARATIVA**

### **Header e Navigation**

#### ✅ **HEADER FUNZIONANTE**
- **Logo**: Logo pizza slice animato con hover effects ✅
- **Navigation**: Menu Events, Community Chat funzionante ✅
- **Language Switcher**: Dropdown con bandiere flags ✅
- **Theme Toggle**: Dark/Light mode con animazioni ✅
- **Auth Buttons**: Login/Sign Up con gradient effects ✅

#### ❌ **PROBLEMI HEADER IDENTIFICATI**

### `screenshots-workflow.md` — Workflow Screenshot per Sviluppo e Documentazione

# Workflow Screenshot per Sviluppo e Documentazione

**Scopo**: Documentare il processo di cattura e gestione screenshot durante lo sviluppo

---

## 📸 Quando Prendere Screenshot

### Durante Sviluppo

1. **Prima di modifiche significative**: Screenshot dello stato attuale
2. **Dopo modifiche**: Screenshot dello stato finale
3. **Durante confronti**: Screenshot di riferimento (es. produzione)
4. **Per documentazione**: Screenshot per spiegare problemi o soluzioni

### Casi d'Uso Specifici

- ✅ Allineamento homepage locale vs produzione
- ✅ Verifica correzioni CSS/JS
- ✅ Documentazione bug visivi

### `security-error-handling-implementation.md` — Security and Error Handling Implementation

# Security and Error Handling Implementation

## Date: [DATE]

## Implemented Features

### 1. Content Security Policy (CSP) Headers
- **File**: `Modules/Cms/resources/views/components/metatags.blade.php`
- **Changes**: Added comprehensive CSP header with:
  - `default-src 'self'` - Restricts all resources to same origin
  - `script-src 'self' 'unsafe-inline' 'unsafe-eval'` - Allows inline and eval scripts (needed for current functionality) plus external CDNs
  - `style-src 'self' 'unsafe-inline'` - Allows inline styles plus external CDNs
  - `font-src 'self'` - Restricts fonts to same origin plus font providers
  - `img-src 'self' data: https:` - Allows images from same origin, data URIs, and HTTPS
  - `connect-src 'self'` - Restricts AJAX/XHR to same origin
  - `upgrade-insecure-requests

### `seo-best-practices.md` — SEO Best Practices - Meetup Theme

# SEO Best Practices - Meetup Theme

## Core Principles

- **Crawlability and Indexability**: Ensure search engines can easily access and understand your content.
- **Relevant Content**: Create high-quality, relevant content that matches user intent.
- **User Experience**: A good user experience (fast loading, mobile-friendly) contributes significantly to SEO.

## Implementation Guidelines

- **Meta Tags**: Optimize `<title>` tags and `<meta name="description">` for each page.
    - **Title**: Should be unique, concise (50-60 characters), and include relevant keywords.
    - **Description**: Compelling and descriptive (150-160 characters), summarizing the page content.
- **Schema.org Markup**: Use structured data (JSON-LD) to provide search engines with rich information about events, organ

### `server-startup-fix-plan.md` — Server Startup Fix Plan: "Target class [env] does not exist" Error

# Server Startup Fix Plan: "Target class [env] does not exist" Error

## Objective

To successfully start the Laravel development server using `php artisan serve` and resolve the critical "Target class [env] does not exist" error that is currently blocking all Artisan commands and application bootstrapping.

## Problem Description

When attempting to execute any `php artisan` command (e.g., `folio:list`, `config:clear`, `optimize:clear`, `key:generate`, `composer dump-autoload` through its `package:discover` step), the application consistently fails with the error message: "Target class [env] does not exist." This indicates a fundamental issue with how Laravel is loading its environment variables, specifically the `env()` helper function, very early in the application's bootstrapping proce

### `static-html-deployment-workflow.md` — Static HTML Deployment Workflow

# Static HTML Deployment Workflow

## Overview

The Meetup theme supports **dual deployment**:
1. **Static HTML prototype** - Standalone HTML/CSS/JS files
2. **Laravel integration** - Blade templates with Livewire/Volt

## Static HTML Workflow

### Purpose

The static HTML version allows:
- ✅ Independent preview without Laravel
- ✅ Design approval from stakeholders
- ✅ Frontend development isolation
- ✅ Faster iteration during design phase
- ✅ Accessible via direct URL

### Build Commands

### `structured-data-relation-source-rule.md` — Structured Data Relation Source Rule

# Structured Data Relation Source Rule

## Regola

Nel tema `Meetup` il JSON-LD e i blocchi pubblici non devono inventare relazioni many-to-many con query ad hoc o assumere `belongsToMany()` plain.

Quando la pagina espone:

- organizer
- performer
- sponsor
- attendees

la sorgente canonica resta il modello backend con relazioni Laraxot `belongsToManyX()`.

## Obiettivo

Mantenere coerenti:

- UI visibile;

### `svg-hardcoded-header-critical-issue.md` — 🚨 **CRITICAL: SVG HARDCODED IN HEADER COMPONENT**

# 🚨 **CRITICAL: SVG HARDCODED IN HEADER COMPONENT**

## 📊 **ANALISI HEADER v1.blade.php**

Ho identificato il problema che hai segnato! Il file `header/v1.blade.php` contiene MOLTI SVG hardcoded violando tutte le regole del progetto:

---

## ❌ **VIOLAZIONI CRITICHE TROVATE**

### **1. SVG HARDCODED MULTIPOLI**
```blade
<!-- LINEE 37-65: TROPPI SVG INLINE! -->
<svg class="w-4 h-4 text-red-500" fill="currentColor" viewBox="0 0 20 20">
    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010-1.414 1.414l-8-8a1 1 0 00-1.414 1.414l8-8a1 1 0 011.414 0z"/>
</svg>

<svg class="w-4 h-4 text-red-500" fill="currentColor" viewBox="0 0 20 20">
    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010-1.414 1.414l-8-8a1 1 0 00-1.414 1.414l8-8a1 1 0 011.414 0z"/>
</svg>

### `svg-icons-no-hardcoded-blade.md` — SVG nel tema Meetup: file .svg, no inline

# SVG nel tema Meetup: file .svg, no inline

## Regola

Nel tema Meetup **non** usare SVG inline nelle Blade. Usare sempre file `.svg` nel modulo Meetup (`Modules/Meetup/resources/svg/`) e richiamarli con `<x-filament::icon icon="meetup-{nome}" class="..." />`.

## Perché

- **DRY**: un’icona definita una sola volta nel file `.svg`.
- **Manutenibilità**: modifiche al disegno solo nel file SVG.
- **Coerenza**: stesso set di icone (prefisso `meetup-`) in header, footer, blocchi.

## Dove sono le icone

- Path: `laravel/Modules/Meetup/resources/svg/`.
- Nomi icona: `meetup-logo`, `meetup-icon-calendar`, `meetup-icon-community`, `meetup-icon-sponsors`, `meetup-icon-chat`, `meetup-icon-language`, `meetup-icon-chevron-down`, `meetup-icon-check`, `meetup-icon-menu`, `meetup-facebook`, `meetup-twi

### `system-architecture-complete.md` — Architettura Completa Sistema LaravelPizza.com

# Architettura Completa Sistema LaravelPizza.com

**Status**: ✅ Documentazione Critica Completa
**Scopo**: Documentazione completa dell'architettura del sistema di conversione LaravelPizza.com

---

## 🎯 Obiettivo del Progetto

**Convertire laravelpizza.com nella struttura base_laravelpizza utilizzando Filament Forms Builder per la gestione dei content blocks.**

Questo progetto è la **conversione fedele** del sito originale laravelpizza.com nella nuova architettura modulare Laraxot.

---

## 🏗️ Architettura Completa

### 1. Folio + Volt per Frontoffice

**Pattern Obbligatorio**:

### `task-block-components.md` — Task: Implementare Block Components Mancanti - Tema Meetup

# Task: Implementare Block Components Mancanti - Tema Meetup

**Tema**: Meetup
**Priorita'**: Alta
**Completamento**: 30%

---

## Block Components Necessari

| Block | Stato | Descrizione |
|-------|-------|-------------|
| hero/main | 70% | Banner hero con titolo, CTA, background |
| event-list/upcoming | 20% | Lista eventi prossimi con date e posti |
| event-card/detail | 10% | Card dettaglio singolo evento |
| speaker-grid/main | 0% | Griglia profili speaker con foto |
| testimonial/carousel | 0% | Carosello testimonianze community |
| countdown/timer | 0% | Countdown prossimo evento |
| map/venue | 0% | Mappa venue con pin (integra Geo) |
| gallery/events | 0% | Galleria foto eventi passati |

### `task-consolidare-documentazione.md` — Task: Consolidare Documentazione - Tema Meetup

# Task: Consolidare Documentazione - Tema Meetup

**Tema**: Meetup
**Priorita'**: Bassa
**Completamento**: 15%

---

## Criteri di Completamento

- [ ] Rimossi duplicati da 138 docs
- [ ] Naming conventions rispettate
- [ ] README.md con indice aggiornato
- [ ] Guide sviluppo tema aggiornate

### `task-design-system.md` — Task: Design System e Animazioni - Tema Meetup

# Task: Design System e Animazioni - Tema Meetup

**Tema**: Meetup
**Priorita'**: Alta
**Completamento**: 20%

---

## Descrizione

Creare un design system coerente e moderne animazioni per rendere il sito WOW.

## Elementi da Implementare

### Design Tokens
- [ ] Color palette (primary, secondary, accent, neutral)
- [ ] Typography scale (headings, body, captions)
- [ ] Spacing system (consistent padding/margin)
- [ ] Shadow system (elevation levels)
- [ ] Border radius system

### `task-pagine-principali.md` — Task: Completare Pagine Principali - Tema Meetup

# Task: Completare Pagine Principali - Tema Meetup

**Tema**: Meetup
**Priorita'**: Critica
**Completamento**: 40%

---

## Descrizione

Completare tutte le pagine principali del sito LaravelPizza usando Folio + CMS blocks.

## Pagine da Completare

| Pagina | Slug | Stato |
|--------|------|-------|
| Homepage | `home` | 60% - Hero + CTA base |
| Eventi | `events` | 30% - Lista base |
| Dettaglio Evento | `events/{id}` | 20% - Layout base |
| Chi Siamo | `about` | 40% - Contenuto base |

### `task-responsive-performance.md` — Task: Responsive e Performance - Tema Meetup

# Task: Responsive e Performance - Tema Meetup

**Tema**: Meetup
**Priorita'**: Media
**Completamento**: 30%

---

## Responsive

- [ ] Tutti i componenti mobile-first
- [ ] Breakpoints: sm (640), md (768), lg (1024), xl (1280)
- [ ] Navigation hamburger menu mobile
- [ ] Immagini responsive con srcset
- [ ] Touch-friendly su mobile

## Performance

- [ ] Lazy loading immagini
- [ ] Code splitting con Vite

### `task-social-sharing.md` — Task: Social Sharing e Viralita' - Tema Meetup

# Task: Social Sharing e Viralita' - Tema Meetup

**Tema**: Meetup
**Priorita'**: Media
**Completamento**: 10%

---

## Funzionalita'

- [ ] Share buttons su pagine evento (Twitter, LinkedIn, WhatsApp, Telegram)
- [ ] OG tags dinamici per ogni pagina (integrazione Seo module)
- [ ] Twitter Card con immagine evento
- [ ] Generazione automatica immagine social (OG image)
- [ ] Copy-to-clipboard per link evento
- [ ] Referral system per inviti

## Criteri di Completamento

- [ ] Share buttons funzionanti

### `tasks/features/component-library.md` — Component Library - Meetup Theme

# Component Library - Meetup Theme

**Task ID**: MEETUP-FEATURE-001
**Module**: Meetup Theme
**Priority**: High
**Percentage Complete**: 60%
**Estimated Completion**: 2026-02-28
**Status**: In Progress

## Description
Build a comprehensive component library for the Meetup theme with reusable, documented, and accessible UI components using Tailwind CSS and Laravel Volt.

## Requirements
- [ ] Create component library structure
- [ ] Implement core components (buttons, cards, etc.)
- [ ] Add form components
- [ ] Create navigation components
- [ ] Add layout components
- [ ] Document all components


### `testcase-setup-database-configuration-rule.md` — TestCase setUp() Database Configuration Rule

# TestCase setUp() Database Configuration Rule

## CRITICAL RULE: NEVER Duplicate Database Configuration in setUp()

The `CreatesApplication` trait automatically configures ALL module database connections. **DO NOT** duplicate this logic in your TestCase's `setUp()` method.

## ❌ WRONG PATTERN (NEVER DO THIS!)

```php
protected function setUp(): void
{
    parent::setUp();

    // ❌ COMPLETAMENTE SBAGLIATO!
    // CreatesApplication::createApplication() lo fa già!
    config(['database.connections.notify' => config('database.connections.mysql')]);
    config(['database.connections.geo' => config('database.connections.mysql')]);
    config(['database.connections.media' => config('database.connections.mysql')]);
    config(['database.connections.job' => config('database.connections.mysql')])

### `testing-migrate-env-analysis.md` — Theme Meetup - Testing Migrate Analysis (2026-03-06)

# Theme Meetup - Testing Migrate Analysis (2026-03-06)

## Sintesi aggiornata

Il tema non contiene migration proprie ma dipende dal bootstrap schema dei moduli.
L'analisi reale di `php artisan migrate --env=testing` ha mostrato:

1. errore connessione in sandbox (`HY000 2002`) non conclusivo;
2. fuori sandbox, errore schema reale in modulo Meetup:
   - `Duplicate column name 'user_id'`
   - migration `2025_01_01_000008_create_event_user_table`.

## Impatto sul tema

- I test tema/integration con DB non sono affidabili finché la migration Meetup resta bloccante.
- Il failure non è UI/Blade: è un prerequisito infrastrutturale/schema a monte.

## Regola operativa per test tema

Prima di qualunque suite tema dipendente da DB:

### `theme-asset-build-system.md` — Theme Asset Build System

# Theme Asset Build System

## Overview

The Meetup theme has a dual asset build system to support both static HTML prototyping and Laravel integration.

## The Two Build Systems

### 1. Static HTML Build (`resources/html/`)

**Purpose**: Build standalone static HTML prototypes for design and testing

**Location**: `Themes/Meetup/resources/html/`

**Config**: `Themes/Meetup/vite.config.js`

**Commands** (run from `Themes/Meetup/` directory):
```bash
cd /var/www/_bases/base_laravelpizza/laravel/Themes/Meetup
npm install    # Install theme-specific dependencies

### `theme-asset-synchronization-plan.md` — Theme Asset Synchronization Plan

# Theme Asset Synchronization Plan

## Objective

To resolve the incorrect display of the `Meetup` theme by synchronizing its compiled CSS (`Themes/Meetup/resources/css/app.css`) and JavaScript (`Themes/Meetup/resources/js/app.js`) with the proven working versions found in the static HTML assets (`Themes/Meetup/resources/html/css/app.css` and `Themes/Meetup/resources/html/js/app.js`). This will ensure the dynamically rendered pages (via Folio/Blade/Livewire) visually match the static prototypes and `laravelpizza.com`.

## Problem Description

Despite resolving previous `view not found` and Blade syntax errors, and correctly configuring the `@vite` directive for theme assets, the theme is still not displaying "bene" (well). This indicates that the content of the `app.css` and `app.js` files

### `theme-build-system.md` — Theme Build System - Vite Configuration

# Theme Build System - Vite Configuration

## Critical Rules

### 1. @vite() Directive - Theme Path Parameter
**CRITICAL**: When using `@vite()` in theme layouts, you MUST specify the second parameter to indicate the theme directory:

```blade
@vite(['resources/css/app.css', 'resources/js/app.js'], 'themes/Meetup')
```

**Why?** The second parameter tells Laravel where to find the Vite manifest and compiled assets.
Without it, Laravel looks in `laravel/public/build/` instead of `Themes/Meetup/public/build/`.

### 2. Rebuild After Changes
**CRITICAL**: After modifying CSS or JavaScript files, you MUST rebuild and copy assets to see changes:

```bash
cd /var/www/_bases/base_laravelpizza/laravel/Themes/Meetup
npm run build && npm run copy

### `theme-development-rules.md` — Theme Development Rules - Laravel Pizza Meetups

# Theme Development Rules - Laravel Pizza Meetups

> **Aggiornato il 2026-11-12 — `npm run copy` non esiste più.** `public_html/themes/<Tema>` è un symlink a
> `laravel/Themes/<Tema>/public` e `public_html/assets/<modulo>` a `laravel/Modules/<Modulo>/public`: dopo
> `npm run build` il sito vede già la build. Le istruzioni di copia qui sotto sono storiche. Regola e motivi:
> [public-html-symlink-assets.md](/laravel/Modules/Xot/docs/wiki/concepts/public-html-symlink-assets.md).

## 0. Theme Discovery (How to find the active theme)

**Rule**: The active theme is dynamically determined by the application state and environment.

1.  **Environment**: Check `.env` for `APP_URL` (defines the tenant/site).
2.  **Config Directory**: Configs are located in `laravel/config/local/{site_name}/` (e.g., `

### `theme-folio-volt-implementation.md` — Laravel Pizza Meetups - Theme Folio + Volt Implementation

# Laravel Pizza Meetups - Theme Folio + Volt Implementation

## Overview

This document details the implementation of Laravel Folio and Volt within the Meetup theme for the Laravel Pizza project. The theme leverages modern Laravel frontend patterns while maintaining the pizza community metaphor.

## Theme-Specific Architecture

### Front Office Implementation

The Meetup theme follows a strict architecture where all public-facing pages use Laravel Folio for routing and Laravel Volt for interactivity:

```
Themes/Meetup/
├── Resources/
│   └── views/
│       ├── pages/                # Public-facing pages (managed by Folio)
│       │   ├── index.blade.php   # Homepage - /
│       │   ├── events/
│       │   │   ├── index.blade.php     # Events listing - /events

### `theme-improvement-roadmap.md` — 🎯 Piano Miglioramento Theme Meetup

# 🎯 Piano Miglioramento Theme Meetup

**Status**: 📋 ANALISI E RACCOMANDAZIONE PRONTE

---

## 🎨 Analisi Tema Attuale

### 🔍 Logo e Branding Attuale

**Footer attuale:**
```html
<svg class="w-8 h-8 text-red-500" viewBox="0 0 24 24" fill="currentColor">
    <path d="M12 2L22 20H2L12 2z" fill="currentColor"/>
    <circle cx="8" cy="14" r="1" fill="#fef2f2"/>
    <circle cx="12" cy="12" r="1" fill="#fef2f2"/>
    <circle cx="14" cy="16" r="1" fill="#fef2f2"/>
    <circle cx="10" cy="17" r="1" fill="#fef2f2"/>
</svg>
```

### `theme-improvements-old.md` — Laravel Pizza Meetups - HTML Theme Documentation

# Laravel Pizza Meetups - HTML Theme Documentation

## Overview
This is the HTML theme for **Laravel Pizza Meetups**, a community platform for Laravel, Filament, and Livewire developers who meet for pizza and knowledge sharing.

**IMPORTANT**: This is **NOT** a pizzeria website. It's a **meetup/community platform** for developers.

## Design System

### Color Palette

#### Primary - Red (Meetup Brand)
- **red-600** (#dc2626) - Primary buttons, links, accents
- **red-700** (#b91c1c) - Hover states
- **red-500** (#ef4444) - Bright accents, icons

#### Background - Dark Theme
- **slate-900** (#0f172a) - Main background
- **slate-800** (#1e293b) - Cards, navigation
- **slate-700** (#334155) - Borders, dividers

### `theme-improvements.md` — Laravel Pizza HTML Theme - Improvements Documentation

# Laravel Pizza HTML Theme - Improvements Documentation

## Overview
This document details all the modern improvements and best practices implemented in the Laravel Pizza Meetup Theme HTML files. The theme demonstrates enterprise-level standards in accessibility, SEO, performance, and user experience.

## Table of Contents
1. [Accessibility Improvements](#accessibility-improvements)
2. [SEO Enhancements](#seo-enhancements)
3. [JavaScript Features](#javascript-features)
4. [Performance Optimizations](#performance-optimizations)
5. [UX/UI Enhancements](#uxui-enhancements)
6. [Code Quality](#code-quality)
7. [Suggested Future Improvements](#suggested-future-improvements)

---

## Accessibility Improvements

### ARIA Support
All pages implement comprehensive ARIA (Accessible Rich Internet Appl

### `theme-integration-guide.md` — Guida Integrazione Tema Meetup con Laravel

# Guida Integrazione Tema Meetup con Laravel

## 📋 Panoramica

Questa guida spiega come integrare il tema HTML statico Meetup con l'applicazione Laravel, convertendo i file HTML in Blade templates e integrando con il sistema di moduli Laraxot.

## 🎯 Obiettivi Integrazione

1. **Convertire HTML statico in Blade templates**
2. **Integrare con sistema di moduli Laraxot**
3. **Configurare asset building con Vite**
4. **Implementare backend functionality**
5. **Mantenere design system esistente**

## 📁 Struttura Target

```
Themes/Meetup/
├── resources/
│   ├── html/                      # Versione HTML statica (esistente)

### `theme-resolution-and-workflow.md` — Risoluzione del tema e workflow di build

# Risoluzione del tema e workflow di build

La **separazione del tema** dal core è fondamentale: il tema pubblico (Meetup) è determinato dalla configurazione tenant, non hardcodato.

## Catena di risoluzione

1. **`.env`**  
   `APP_URL=http://laravelpizza.local` (o l’URL del progetto).

2. **Cartella di configurazione**  
   Il modulo Tenant ricava il nome tenant da `APP_URL` (es. host `laravelpizza.local` → parti invertite → `local/laravelpizza`).  
   Cartella di config del progetto: **`laravel/config/local/laravelpizza`**.

3. **`config/local/laravelpizza/xra.php`**  
   Contiene tra le altre la chiave **`pub_theme`** (es. `'pub_theme' => 'Meetup'`).

4. **Tema e percorso**  
   Nome tema: **Meetup**.  
   Percorso: **`laravel/Themes/Meetup`**.  
   Le view usano il namespace **`pub_th

### `theme-styling-implementation.md` — Theme Styling Implementation - Laravel Pizza Meetups

# Theme Styling Implementation - Laravel Pizza Meetups

## Data
[DATE]

## Obiettivo

Portare gli stili e JavaScript dalla versione statica HTML ai file Laravel per replicare il design di laravelpizza.com.

## Lavoro Svolto

### 1. Aggiornamento CSS

**File**: `/var/www/_bases/base_laravelpizza/laravel/Themes/Meetup/resources/css/app.css`

**Sorgente**: `/var/www/_bases/base_laravelpizza/laravel/Themes/Meetup/resources/html/css/app.css`

**Modifiche**:
- ✅ Copiato tutto il CSS dalla versione statica
- ✅ Utilizzato Tailwind CSS 4 syntax (`@import 'tailwindcss'`)

### `troubleshooting/index-html-revert-problem.md` — Problema: index.html Continua a Essere Ripristinato

# Problema: index.html Continua a Essere Ripristinato

**Problema**: Le modifiche a `index.html` vengono perse/ripristinate
**Status**: RISOLTO

---

## Descrizione del Problema

### Sintomi
1. Modifico `resources/html/index.html` da tema "delivery" a tema "meetup"
2. Salvo il file
3. Vite rileva il cambiamento e ricarica
4. **Il file torna allo stato originale** (tema meetup invece di delivery)

### File Interessato
```
/var/www/_bases/base_laravelpizza/laravel/Themes/Meetup/resources/html/index.html
```


### `troubleshooting/livewire-property-event-not-found.md` — Livewire PropertyNotFound su Event Detail

# Livewire PropertyNotFound su Event Detail

## Sintomo

Errore runtime:

- `Livewire\Exceptions\PropertyNotFoundException`
- `Property [$event] not found on component: [container0.view]`
- URL tipico: `/it/events/{slug}`

## Root cause

Il blocco `components/blocks/events/detail.blade.php` veniva trattato come se fosse un componente Volt/Livewire dentro un include CMS.

Nel flusso CMS:

1. `x-page` include i blocchi con `@include($block->view, $block->data)`.
2. In questo contesto, `$this` punta al componente parent (`container0.view`), non a un componente Volt indipendente.
3. Se il blocco usa proprietà/metodi Livewire (`$this->event`, `wire:click`, `wire:model`) senza mount esplicito come Livewire component, scatta `PropertyNotFound`.


### `troubleshooting/logo-access.md` — Error Analysis: Accessing laravelpizza.com

# Error Analysis: Accessing laravelpizza.com

## Issue Description
Attempted to fetch the logo from `https://laravelpizza.com` to use in the `AppHeader` component. However, the request returned a default "Hostinger Horizons" landing page instead of the expected Laravel Pizza website.

## Expected Behavior
The URL `https://laravelpizza.com` should serve the Laravel Pizza application, containing the official logo asset (likely a pizza slice icon).

## Actual Behavior
The server responded with a generic Hostinger placeholder page. This indicates that the domain might not be correctly pointed to the application, or the deployment is not active.

## Root Cause Analysis
1.  **DNS/Deployment**: The domain `laravelpizza.com` is resolving to a Hostinger default page.
2.  **Local vs. Production**: W

### `troubleshooting/tailwind-v4-primary-colors-error.md` — Tailwind CSS v4 - Errore Primary Colors

# Tailwind CSS v4 - Errore Primary Colors

**Autore**: Claude Code
**Problema**: `Cannot apply unknown utility class 'focus:ring-primary-500'` e `text-primary-600`

---

## Problema Riscontrato

### Errore Vite/Tailwind
```
[plugin:@tailwindcss/vite:generate:serve] Cannot apply unknown utility class `focus:ring-primary-500`
[plugin:@tailwindcss/vite:generate:serve] Cannot apply unknown utility class `px-6`
[plugin:@tailwindcss/vite:generate:serve] Cannot apply unknown utility class `text-primary-600`
```

### Contesto
- **Tailwind CSS Version**: v4.x (ultima versione)
- **File interessati**: index.html, events.html, e tutti i file HTML
- **Classi non riconosciute**: `primary-*`, `focus:ring-primary-500`, `bg-primary-600`, ecc.

### `troubleshooting/undefined-pageslug-container0-view.md` — Undefined `$pageSlug` in `[container0]/[slug0]/index.blade.php`

# Undefined `$pageSlug` in `[container0]/[slug0]/index.blade.php`

## Sintomo

Errore runtime:

- `Undefined variable $pageSlug`
- route: `container0.view`
- URL tipico: `/it/events/{slug}`

## Root cause

Il file Folio del dettaglio evento teneva uno stato derivato inutile:

- `pageSlug`
- `data`
- `mount()`

e poi usava quel valore fuori da un blocco `@volt`, creando mismatch tra scope Blade e stato Volt.


### `typography-standards.md` — Typography Standards - Meetup Theme

# Typography Standards - Meetup Theme

## Core Principles

- **Readability**: Prioritize readability by choosing a clear, legible font and appropriate text sizes.
- **Hierarchy**: Establish a clear visual hierarchy for headings, subheadings, and body text to guide the user's eye and improve scannability.
- **Consistency**: Use a consistent set of font sizes, weights, and line heights throughout the application.

## Implementation Guidelines

- **Font Family**: Use a modern, sans-serif font like Inter, Lato, or Nunito for body text and headings.
- **Base Font Size**: A base font size of 16px is recommended for body text.
- **Scale**: Use a typographic scale (e.g., a major third scale) to determine heading sizes.
- **Line Height**: Use a line height of 1.5 for body text to improve readabilit

### `view-cache-fix-pub-theme-namespace.md` — Fix view:cache - Errore pub_theme::ui.logo

# Fix view:cache - Errore pub_theme::ui.logo

**Status**: ✅ Risolto
**Comando**: `php artisan view:cache`

---

## 🎯 Problema

Esecuzione di `php artisan view:cache` falliva con errore:

```
InvalidArgumentException: Unable to locate a class or view for component [pub_theme::ui.logo]
```

---

## 🔍 Analisi

### Causa Root

### `visual-analysis/difference-analysis.md` — Technical Difference Analysis: UI Inconsistencies

# Technical Difference Analysis: UI Inconsistencies

This document breaks down the technical reasons for visual differences between the local Meetup theme (Filament 5 / Tailwind 4) and the production reference.

## 🛠 Tech Stack Discrepancy

- **Local**: Laravel 12, Filament 5, **Tailwind CSS v4.0** (using `@tailwindcss/vite`).
- **Production (Target)**: Likely Laravel 10/11, Filament 3/4, Tailwind CSS v3.x.

### Impact of Tailwind 4
Tailwind 4 uses a **CSS-first configuration** (`@theme` block in `app.css`). This changes how we handle colors compared to the traditional `tailwind.config.js` (which is still present but deprecated in some aspects).

## 🧩 Component Breakdown

### 1. Navigation Manager (`navigation.js`)
The local implementation uses a custom `NavigationManager` class with Alpin

### `visual-analysis/gap-documentation.md` — Visual Gap Documentation: Meetup Theme vs. Laravel Pizza

# Visual Gap Documentation: Meetup Theme vs. Laravel Pizza

## 🎯 Target Comparison
- **Local Env**: `http://127.0.0.1:8000/it`
- **Target Design**: `https://laravelpizza.com` (Reference: `docs/screenshots/prod-home.png`)

## 📊 Alignment Status

### 1. Navigation & Header
| Element | local (Meetup) | Target (prod) | Alignment |
|---------|---------------|----------------|-----------|
| **Logo** | Curved Pizza Slice (SVG) | Text "Laravel Pizza Meetups" | ⚠️ Logo Icon aligns, text needs font sync |
| **Theme Toggle** | Sun/Moon (Functional) | Unknown / Dynamic | ✅ Functional |
| **Lang Dropdown** | Glassmorphism + Flags | Standard Dropdown | ✅ Premium Upgrade |
| **Nav Links** | Events, Chat, etc. | Events, Chat, Login/Sign Up | ✅ Content synced |

### 2. Hero Section
| Element | local (Meetu

### `visual-analysis/kinetic-ux-baseline.md` — kinetic ux baseline — screenshot & findings (meetup theme)

# kinetic ux baseline — screenshot & findings (meetup theme)

## scopo

Verificare **visivamente** (screenshot + confronto) i quick wins Kinetic UX nel tema `Meetup`:

- menu mobile: **single source of truth**
- `prefers-reduced-motion` per particles/canvas
- micro‑interactions CSS coerenti (card/CTA)
- rimozione stringhe hardcoded / chiavi traduzione coerenti

## screenshot (output)

Cartella: `../screenshots/grafica-confronto/`

- produzione home: `../screenshots/grafica-confronto/laravelpizza-com-home.png`
- locale home: `../screenshots/grafica-confronto/nostra-home.png`
- produzione events: `../screenshots/grafica-confronto/laravelpizza-com-events.png`
- locale events: `../screenshots/grafica-confronto/nostri-events.png`


### `visual-comparison-analysis.md` — Visual Comparison Analysis: Laravel Pizza Meetups Implementation

# Visual Comparison Analysis: Laravel Pizza Meetups Implementation

## Before Implementation
- Light theme with blue accents
- Wrong navigation (Italian text, business features)
- Generic business content instead of community features
- Missing pizza icon and community focus
- Light card styling instead of dark glass morphism

## After Implementation
- Dark theme with red accents matching laravelpizza.com
- Proper community navigation with Events, Community Chat
- "Laravel Developers. Pizza. Community." hero section
- Pizza icon prominently displayed
- Dark glass morphism cards with hover effects
- 4-column feature layout with red icons
- Modern footer with grouped links and social media

## Key Changes Made


### `visual-comparison-local-vs-original.md` — Confronto Visivo: Sito Locale vs laravelpizza.com

# Confronto Visivo: Sito Locale vs laravelpizza.com

**Data analisi**: [DATE]
**URL locale**: `http://127.0.0.1:8000/it`
**URL originale**: `https://laravelpizza.com`
**Screenshot**: `docs/screenshots/local/` e `docs/screenshots/original/`

---

## Sommario Differenze

| Area | Locale | Originale | Stato |
|------|--------|-----------|-------|
| Header logo | Triangolo rosso/giallo con testo su 2 righe | Pizza slice stroke + testo su 1 riga | Diverso |
| Nav items | Events, Community, Sponsors + lingua + dark mode + hamburger | Events, Community Chat + lingua | Locale ha piu' elementi |
| Hero icon | Pizza slice SVG dettagliato (pepperoni, formaggio) | Pizza slice SVG semplice (stroke) | Diverso |
| Hero text layout | Subtitle e description separati | Subtitle e description uniti | Leggera

### `visual-differences-analysis.md` — Visual Differences Analysis - Homepage Issue

# Visual Differences Analysis - Homepage Issue

## Evidence (screenshots)

Gli screenshot di confronto devono essere salvati nel tema in:

`Themes/Meetup/docs/screenshots/`

File attesi:

- `local-it-home.png` (http://127.0.0.1:8002/it)
- `prod-home.png` (https://laravelpizza.com/)

File raw (generati da Chromium headless, tenuti per tracciabilità):

- `screenshot_127_0_0_1_[DATE]T21-06-05-138Z_frame1.png`
- `screenshot_laravelpizza_com_[DATE]T21-06-05-094Z_frame1.png`

## Current State (WRONG - Image 01c.png)


### `vite-asset-loading-best-practices.md` — Vite Asset Loading - Best Practices per Temi

# Vite Asset Loading - Best Practices per Temi

## Data
[DATE]

## Panoramica

Quando si lavora con temi personalizzati in Laravel, è fondamentale utilizzare correttamente la direttiva `@vite` per caricare gli asset CSS e JavaScript specifici del tema.

## Problema Comune

### ❌ Errore Frequente

```blade
@vite(['resources/css/app.css', 'resources/js/app.js'])
```

**Problema**: Questa chiamata cerca gli asset nella directory `resources/` dell'applicazione principale, non nel tema.

### ✅ Soluzione Corretta

### `vite-build-output-directory.md` — Vite Build Output Directory - Tema Meetup

# Vite Build Output Directory - Tema Meetup

> **Aggiornato il 2026-11-12 — `npm run copy` non esiste più.** `public_html/themes/<Tema>` è un symlink a
> `laravel/Themes/<Tema>/public` e `public_html/assets/<modulo>` a `laravel/Modules/<Modulo>/public`: dopo
> `npm run build` il sito vede già la build. Le istruzioni di copia qui sotto sono storiche. Regola e motivi:
> [public-html-symlink-assets.md](/laravel/Modules/Xot/docs/wiki/concepts/public-html-symlink-assets.md).

## Data
[DATE]

## ⚠️ IMPORTANTE - Configurazione Vite

Il tema Meetup usa `laravel-vite-plugin` che compila gli asset nella directory `./public/` del tema, **NON** in `resources/html/dist/`.

## Configurazione Vite

### vite.config.js

```javascript
import { defineConfig } from 'vite';

### `vite-theme-asset-loading-fix.md` — Metatags Component Usage: Standardizing HTML `<head>` Content

# Metatags Component Usage: Standardizing HTML `<head>` Content

## Objective

To centralize and standardize the management of HTML `<head>` content across the application by consistently utilizing the `<x-metatags>` Blade component, thereby ensuring consistency, SEO best practices, and adherence to DRY principles.

## Problem Description

The `Themes/Meetup/resources/views/components/layouts/main.blade.php` file currently contains a hardcoded `<head>` section. This approach bypasses the project's established `<x-metatags>` component, leading to potential inconsistencies in meta tag generation, missed SEO opportunities, and increased maintenance overhead.

*   **Error Location:** `Themes/Meetup/resources/views/components/layouts/main.blade.php`
*   **Context:** The `main.blade.php` is the 

### `volt-auto-injection-vs-mount-method.md` — Volt Auto-Injection vs Mount() Method - Best Practices

# Volt Auto-Injection vs Mount() Method - Best Practices

## ❌ Anti-Pattern: Parameter Assignment in Mount()

**SBAGLIATO - Mai fare questo:**
```php
new class extends Component {
    public string $container0;
    public string $slug0;
    
    public function mount(string $container0, string $slug0): void
    {
        // ❌ MAI fare questo - Volt auto-inietta i parametri route!
        $this->container0 = $container0;
        $this->slug0 = $slug0;
    }
};
```

## ✅ Correct Pattern: Volt Auto-Injection

### `volt-automatic-route-binding.md` — Volt Automatic Route Parameter Binding

# Volt Automatic Route Parameter Binding

## 🎯 Principio: Volt Gestisce Automaticamente i Parametri della Route

**Volt/Livewire popola automaticamente le proprietà pubbliche del componente con i parametri della route Folio.**

## ❌ SBAGLIATO: Estrazione Manuale dei Parametri

**NON fare MAI questo:**

```php
<?php
new class extends Component {
    public string $container0;
    public string $slug0;

    public function mount(): void
    {
        // ❌ VIETATO: Estrazione manuale - Volt gestisce automaticamente i parametri route grazie all'integrazione con Laravel Folio!
        $this->container0 = $this->container0 ?? request()->route('container0') ?? '';

### `volt-component-pattern.md` — Volt Component Pattern - Meetup Theme

# Volt Component Pattern - Meetup Theme

## 🚫 ANTI-PATTERN: BLADE con PHP INLINE (VIETATO)

```php
<?php
// ❌❌❌ MAI FARE QUESTO - COMPLETAMENTE SBAGLIATO ❌❌❌
declare(strict_types=1);

use Modules\Meetup\Models\Event;

// Carica l'evento dallo slug - LOGICA INLINE VIETATA!
$slug0 = $slug0 ?? '';
$slugToUse = $slug0;
if (empty($slugToUse)) {
    $slugToUse = Request::segment(3);
}
$event = null;
if (!empty($slugToUse)) {
    $event = Event::where('slug', $slugToUse)->first();

### `volt-components-usage.md` — Volt Components nel Tema Meetup

# Volt Components nel Tema Meetup

## Introduzione

Il tema Meetup utilizza Laravel Folio per il routing e Livewire Volt per i componenti interattivi. Questo documento descrive come utilizzare correttamente i componenti Volt nel contesto del CMS-driven pages.

## Pattern: Volt Class + Accesso Diretto al Modello

### ❌ SBAGLIATO: Troppe public properties o variabili helper

```php
// ❌ NO! Troppe proprietà da gestire
public string $title = '';
public string $status = '';
// ... decine di proprietà

// ❌ NO! Non usare variabili helper nel @php
$title = $this->event->title;
```


### `volt-mount-vs-php-block.md` — Volt Component: `mount()` vs Blocco `@php` - Best Practice

# Volt Component: `mount()` vs Blocco `@php` - Best Practice

## 🎯 Principio: Usare `mount()` per Logica di Inizializzazione

**La logica per popolare `$this->data` e calcolare valori derivati dovrebbe essere nel metodo `mount()` invece che nel blocco `@php`.**

## ❌ SBAGLIATO: Logica nel Blocco `@php`

**NON fare MAI questo:**

```blade
@volt('container0.view')
@php
// ❌ SBAGLIATO: Logica nel blocco @php invece che in mount()
$fullSlug = $this->container0 . '.' . $this->slug0;
$this->data = [
    'container0' => $this->container0,
    'slug0' => $this->slug0,
];
@endphp

### `webpage-profilepage-governance.md` — Theme Page Type Governance

# Theme Page Type Governance

Nel tema `Meetup`, ogni route pubblica dovrebbe poter dichiarare un page type `schema.org` coerente.

## Regola pratica

- layout e componenti SEO devono distinguere il type pagina dal type entity;
- una pagina profilo non va marcata solo come `WebPage`: deve essere `ProfilePage`;
- una pagina dettaglio evento non va trattata solo come `Event`: la pagina e' `ItemPage`, l'entity principale e' `Event`.

## Mappa minima

- `/` -> `WebPage`
- `/events` -> `CollectionPage`
- `/events/{slug}` -> `ItemPage` + entity `Event`
- `/profile/{slug}` o pagina profilo equivalente -> `ProfilePage` + entity `Person`

## Anti-pattern

- un solo JSON-LD generico per tutte le pagine;

### `webpage-profilepage-route-map.md` — Theme Meetup: WebPage/ProfilePage Route Map

# Theme Meetup: WebPage/ProfilePage Route Map

## Scopo

Allineare il tema Meetup alla governance schema.org per i tipi pagina.

## Route e tipi

- `/` -> `WebPage`
- `/it/events` e varianti -> `CollectionPage`
- `/it/events/{slug}` -> `ItemPage` (entity principale Event gestita a parte)
- `/profile/edit` -> `ProfilePage`
- `auth/*` -> `WebPage`

## Nota operativa

`ProfilePage` richiede coerenza semantica: pagina centrata su identita' persona/profilo.
Se in futuro esiste una pagina profilo pubblico (`/profile/{slug}`), quella deve avere priorita' per `ProfilePage`.

### `x-page-data-context-pattern.md` — Meetup Theme: x-page Data Context Pattern

# Meetup Theme: x-page Data Context Pattern

## Regola

Quando una Folio page del tema invoca `<x-page>`, il contesto route va passato nel payload `data`, non in props rigide dedicate.

## Esempio

Corretto:

```blade
<x-page
    side="content"
    :slug="$pageSlug"
    :data="[
        'container0' => $container0,
        'slug0' => $slug0,
        'container1' => $container1 ?? null,
        'slug1' => $slug1 ?? null,
    ]"

### `zen-of-multi-tenancy.md` — The Zen of Multi-Tenancy: Laraxot Philosophy

# The Zen of Multi-Tenancy: Laraxot Philosophy

## 🧘 The Essence of Tenant Identity

In the Laraxot methodology, a Tenant is not merely a database record; it is a **contextual state** that governs every aspect of the application's behavior. The identity of a tenant is derived from its domain, flowing from the outside in.

### The Rule of Inversion
Identity follows the structure of DNS, but inverted for logical grouping on the filesystem.
- **Domain**: `laravelpizza.local`
- **Identity**: `local/laravelpizza`
- **Philosophy**: Group by top-level (or environment) first, then by specific identity. This transforms a flat list of tenants into a hierarchical, manageable tree.

## ⛪ The Religious Tenets of Configuration

1. **Hierarchy over Autonomy**: A tenant always inherits from the base, but
