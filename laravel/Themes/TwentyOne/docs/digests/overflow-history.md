---
title: "Overflow history (ceiling 100)"
type: digest
status: active
qmd: "digest ceiling 100 overflow-history"
---

# Overflow history (ceiling 100)

Overflow force-cap: 131 file oltre target 100.

### `BLADE_OLD_FILES_IN_PAGES_RULE.md` — 🔴 REGOLA: File .blade.php.old Nella Cartella Pages

# 🔴 REGOLA: File .blade.php.old Nella Cartella Pages

**Data**: 2026-03-22  
**Stato**: ✅ OBBLIGATORIO  
**Priorità**: CRITICAL  

---

## 📜 La Regola

```
❌ VIETATO
Themes/TwentyOne/resources/views/pages/predicts/[slug].blade.php
Themes/TwentyOne/resources/views/pages/predicts/[slug].blade.php.old

✅ CORRETTO
Themes/TwentyOne/resources/views/pages/[container0]/[slug].blade.php
```

**I file `.blade.php.old` nella cartella `pages` devono essere ELIMINATI, non rinominati.**

### `FILAMENT_5_IMPLEMENTATION.md` — Filament 5.x Implementation Guide

# Filament 5.x Implementation Guide

**Last Updated**: 2026-03-22  
**Status**: ✅ IMPLEMENTED  
**Version**: Filament 5.x  
**Laravel**: 12.55.1  
**PHP**: 8.3.30

---

## 📋 Overview

Questo documento descrive l'implementazione di Filament 5.x nel tema TwentyOne, basata sulla documentazione ufficiale:
- **Source**: https://filamentphp.com/docs/5.x/introduction/installation
- **Requirements**: PHP 8.2+, Laravel 11.28+, Tailwind CSS 4.1+

---

## ✅ Implementation Checklist


### `FILAMENT_WIDGET_TRANSPARENT_BACKGROUND.md` — Filament Widgets - Front-Office Styling

# Filament Widgets - Front-Office Styling

**Tema**: TwentyOne  
**Data**: 2026-03-23  
**Stato**: ✅ IMPLEMENTATO  

---

## Architettura CSS

Il tema TwentyOne controlla lo styling di tutti i widget Filament usati nel front-office.

## Transparent Background Policy

### Principio Fondamentale

> "Il widget è un contenitore trasparente, non un elemento visivo."

### Implementazione CSS


### `GSAP_SCROLLTRIGGER_THEME_GUIDE.md` — 🎬 GSAP & SCROLLTRIGGER - Theme Implementation

# 🎬 GSAP & SCROLLTRIGGER - Theme Implementation

**Data**: 2026-03-23  
**Version**: GSAP 3.14.2, ScrollTrigger 3.14.2  
**Status**: ✅ THEME REFERENCE

---

## 🏗 ARCHITETTURA TEMA

### File Structure

```
Themes/TwentyOne/
├── resources/
│   ├── js/
│   │   ├── app.js                    ← Entry point
│   │   ├── gsap-config.js            ← GSAP Core configuration
│   │   ├── scroll-trigger-config.js  ← ScrollTrigger plugin
│   │   ├── particles.js              ← Cinematic particles

### `HEADERNAV_CMS_ARCHITECTURE.md` — HeaderNav CMS Architecture - Filosofia, Religione, Politica e Zen

# HeaderNav CMS Architecture - Filosofia, Religione, Politica e Zen

**Data**: 2026-03-23  
**Stato**: ✅ OBBLIGATORIO  
**Version**: 1.0

---

## 🎯 FILOSOFIA: Il Header come Composable

### Il Principio Fondamentale

> **"Il Header non è un file PHP, è un orchestratore di blocchi CMS."**

Il sistema HeaderNav del progetto Base Predict adotta una filosofia **CMS-driven**:
- Il layout è definito da un file JSON di configurazione
- I blocchi (blocks) sono componenti modularmente riutilizzabili
- Il tema non contain hardcoded layout, ma legge la configurazione

### Perché JSON?

### `HOMEPAGE_ARCHITECTURE.md` — Homepage Implementation — Predict Platform

# Homepage Implementation — Predict Platform

**Ultimo aggiornamento**: 2026-03-18  
**Stato**: ✅ Completato - Volt + CMS Architecture  
**Tema**: TwentyOne  
**Modulo**: Predict  

---

## 📋 Panoramica

La homepage di Predict Platform utilizza un'architettura **theme-first** con integrazione CMS dinamica tramite blocchi.

### Architettura

```
┌─────────────────────────────────────────────────────┐
│  Theme: TwentyOne                                   │
│  File: laravel/Themes/TwentyOne/resources/views/   │
│        pages/index.blade.php                        │

### `HOMEPAGE_IMPROVEMENT_PLAN.md` — Homepage Improvement Plan — http://predict.local/it

# Homepage Improvement Plan — http://predict.local/it

> **Data**: 2026-03-18  
> **Obiettivo**: Rendere la homepage PERFETTA seguendo la checklist website-checklist.md  
> **Standard**: WCAG 2.2 AA, Core Web Vitals 2026, 10 Priorità Critiche (70% successo)

---

## 📊 Stato Attuale

### ✅ Cosa Abbiamo
- Struttura CMS con blocchi configurabili (home.json)
- Hero component (hero-betting.blade.php)
- Trust bar component (trust-bar.blade.php)
- Filament PredictTableWidget per lista mercati
- Layout base con dark mode support

### ❌ Cosa Manca (Gap Analysis)

#### 1. Performance (Core Web Vitals)

### `HOMEPAGE_LAYOUT_ARCHITECTURE.md` — Layout Architecture - TwentyOne Theme

# Layout Architecture - TwentyOne Theme

**Last Updated**: 2026-03-20  
**Status**: ✅ OPERATIONAL - Component-based layout system

---

## 🎯 Philosophy

> "Composizione > Duplicazione"  
> "Separazione delle concern"  
> "DRY (Don't Repeat Yourself)"

### Core Principles

1. **Composizione**: I layout si estendono, non si duplicano
2. **Separazione**: HTML base ≠ SEO ≠ Navigation
3. **DRY**: Una sola volta, ben fatto
4. **Zen**: Semplicità, manutenibilità, chiarezza


### `HOMEPAGE_SPRINT1_SUMMARY.md` — 🚀 Homepage Improvements — Riepilogo Sprint 1

# 🚀 Homepage Improvements — Riepilogo Sprint 1

> **Data**: 2026-03-18  
> **Sprint**: 1 (Critical)  
> **Stato**: ✅ COMPLETATO  
> **Prossimo Sprint**: 2 (Micro-Interazioni + Performance)

---

## 📊 Cosa Abbiamo Fatto

### 1. ✅ SEO Implementation Completa

**Componente Creato**: `seo-meta.blade.php`
```blade
<x-seo-meta 
    :title="$title ?? config('app.name')"
    :description="$metaDescription ?? __('predict::seo.home.description')"
/>
```

### `INDEX_BLADE_ERROR_FIX.md` — ERRORE CRITICO: index.blade.php - Violazione Homepage Governance

# ERRORE CRITICO: index.blade.php - Violazione Homepage Governance

**Data**: 2026-03-19  
**Gravità**: CRITICAL  
**File**: `Themes/TwentyOne/resources/views/pages/index.blade.php`

---

## Errore Commesso

Il file `index.blade.php` è stato polluto con ~1000 righe di CSS inline e ~100 righe di JS inline, violando pesantemente le regole del progetto.

### Violazioni Specifiche

| Regola | Violazione |
|--------|------------|
| Homepage Governance #2 | File con 1000+ righe invece di 10-15 righe minimali |
| Theme Agnosticism | Contenuto Predict-specifico hardcoded (statistiche, claim) |
| Translation Prototype | Testo hardcoded invece di `__('<namespace>::<contesto>.<collezione>.<key>.<tipo>')` |
| CSS Inline vietato | `@push('styles')` con 800+ righe di CSS |

### `ORDER_BOOK_MULTI_OUTCOME_CONTRACT.md` — Order Book Multi Outcome Contract

# Order Book Multi Outcome Contract

Path: `laravel/Themes/TwentyOne/docs/ORDER_BOOK_MULTI_OUTCOME_CONTRACT.md`

## Scopo

Allineare il tema `TwentyOne` al contratto di dominio corretto del modulo `Predict`.

La UI non deve assumere che esistano due strutture distinte:

- mercato binario
- mercato multi-outcome

La UI deve assumere solo:

- una lista di outcome
- ciascun outcome con il proprio order book

## Contratto Atteso


### `PERFORMANCE-OPTIMIZATION.md` — Performance Optimization — stub


# Performance Optimization — stub

Copia scaffold rimossa. **Fonte canonica** (wiki temi condivisa):

**[PERFORMANCE-OPTIMIZATION.md](../../docs/PERFORMANCE-OPTIMIZATION.md)**

### `PREDICT_DETAIL_AGNOSTIC_CONTRACT.md` — Predict Detail Agnostic Contract

# Predict Detail Agnostic Contract

Path: `laravel/Themes/TwentyOne/docs/PREDICT_DETAIL_AGNOSTIC_CONTRACT.md`

## Scopo

Definire il contratto corretto della pagina:

- `resources/views/pages/[container0]/[slug0]/index.blade.php`

Il file e shared infrastructure del theme e deve restare agnostico.

## Regole

### 1. Nessuna variabile module-specific nel container

Da evitare:

- `$predict`
- `$article`

### `REDUNDANCY_ANALYSIS.md` — REDUNDANCY_ANALYSIS


See canonical documentation: ../../docs/shared-components/REDUNDANCY_ANALYSIS.md

### `THEME_PHILOSOPHY_ZEN.md` — Theme philosophy zen

# Theme philosophy zen

**Path**: `laravel/Themes/TwentyOne/docs/THEME_PHILOSOPHY_ZEN.md`
**Last updated**: 2026-03-26

## Il ruolo del tema

Il tema e il vestito, non il motore dati.

Fa:

- layout;
- shell di pagina;
- composizione visuale;
- motion, typography, styling.

Non fa:

- query di dominio;
- widget tabellari custom fuori modulo;

### `VOLT_CLASS_BASED_COMPONENTS.md` — ⚡ VOLT CLASS-BASED COMPONENTS - TwentyOne Theme

# ⚡ VOLT CLASS-BASED COMPONENTS - TwentyOne Theme

**Data**: 2026-03-20  
**Stato**: ✅ OBBLIGATORIO  
**Theme**: TwentyOne  
**Riferimento**: `docs/project/VOLT_CLASS_BASED_COMPONENTS.md`

---

## 🎯 FILOSOFIA TWENTYONE

### Ruolo del Theme con Volt

> **"Il Theme contiene SOLO Volt components per routing e UI. La logica è nei Moduli."**

**Architettura**:
```
Themes/TwentyOne/
├── resources/views/
│   ├── layouts/

### `ZEN_ARCHITECTURE_PHILOSOPHY.md` — 🧘 Zen Architecture Philosophy

# 🧘 Zen Architecture Philosophy

**Tema**: TwentyOne  
**Data**: 2026-03-24  
**Stato**: ✅ FOUNDATIONAL - Leggere PRIMA di modificare qualsiasi file

---

## 🔴 CRITICAL RULE: AGNOSTIC CONTAINER BLADE

### La Filosofia Zen

> **"Il contenitore è vuoto. Non ha forma. Prende la forma del contenuto."**

`[container0]/[slug0]/index.blade.php` è **AGNOSTICO**. Non sa cosa contiene.

Oggi mostra un **predict**.  
Domani mostrerà un **articolo blog**.  
Dopodomani un **profilo utente**.  
Poi un **prodotto e-commerce**.

### `analisi-completa-tema.md` — Analisi Completa Tema TwentyOne - Tema Generico Laravel

# Analisi Completa Tema TwentyOne - Tema Generico Laravel

## 🎯 Panoramica Generale

Il tema **TwentyOne** rappresenta un tema generico per Laravel con focus su **Tailwind CSS** e **Vite**, progettato per essere una soluzione flessibile e moderna per applicazioni web standard. Tuttavia, presenta diverse criticità che ne limitano l'utilizzo in produzione.

## 📊 Stato Attuale dell'Implementazione

### ✅ Punti di Forza

1. **Stack Tecnologico Moderno**
   - Build system Vite ottimizzato
   - Tailwind CSS per styling
   - Architettura modulare
   - Supporto Laravel 12+

2. **Documentazione Tecnica**
   - 40+ file di documentazione
   - Guide implementative dettagliate
   - Analisi Filament approfondite

### `analisi-metodi-duplicati.md` — analisi-metodi-duplicati


See canonical documentation: ../../docs/shared-components/METODI_DUPLICATI_ANALISI.md

### `antigravity-auth-success.md` — Antigravity su Auth Success (TwentyOne)

# Antigravity su Auth Success (TwentyOne)

## Scopo
Rendere le schermate di successo di autenticazione (verifica email e logout confermato) più *premium*, con profondità visiva e micro-dinamica “antigravity”, senza compromettere accessibilita' o interazioni.

## Perche' (filosofia)
Un successo auth deve comunicare “traguardo raggiunto” in modo immediato. L’effetto antigravity è pensato come *strato decorativo*:
- migliora la percezione di profondita' (glow + highlight dinamico),
- aggiunge movimento “soft” (drift + spotlight),
- resta non-invasivo (non deve coprire pulsanti o input).

## Logica tecnica (come funziona)
1. Il layer antigravity usa CSS variabili:
   - `--ag-pointer-x` e `--ag-pointer-y` aggiornate dal JS
2. Il JS del tema TwentyOne aggiorna le variabili solo sugli elementi co

### `architecture-ux-improvements.md` — Theme TwentyOne - Architecture & UX Improvements

# Theme TwentyOne - Architecture & UX Improvements

**Date**: 2026-03-16  
**Status**: Completed  
**Theme**: TwentyOne  
**Version**: 1.0.0

---

## 🏛️ Architecture Philosophy

### Generic Blade Pattern

Il tema TwentyOne usa un approccio **container-agnostic** per il routing:

```
[container0]/index.blade.php     → List pages
[container0]/[slug0]/index.blade.php → Detail pages
```


### `array-offset-null-error.md` — Errore: Accesso a offset di array su null

# Errore: Accesso a offset di array su null

## Contesto

- File: `Themes/TwentyOne/resources/views/components/blocks/article_list/play_money_markets/list_of_markets/article.blade.php`
- Errore: `ErrorException: Trying to access array offset on null`

## Soluzione

Per risolvere l'errore, è necessario utilizzare l'helper `data_get` per accedere in modo sicuro al campo `content_blocks` ed estrarre il valore `data.view`. Esempio di implementazione:

```php
// Recupero sicuro di content_blocks per la lingua corrente
$articleRatingsBlock = data_get($article, 'content_blocks.' . app()->getLocale(), []);
// Estrazione del primo blocco di tipo rating
$firstRatingBlock = collect($articleRatingsBlock)->firstWhere('type', 'rating');
// Recupero sicuro del viewType
$articleRatingsBlockView = data_get

### `assets-build-workflow.md` — Workflow Asset Build - Theme TwentyOne

# Workflow Asset Build - Theme TwentyOne

## Sintomo

```text
Illuminate\Foundation\ViteManifestNotFoundException
Vite manifest not found at: /var/www/_bases/base_predict_fila5/public_html/themes/TwentyOne/manifest.json
```

## Causa reale

La view del tema usa `@vite(..., 'themes/TwentyOne')`, quindi Laravel cerca il manifest dentro `public_html/themes/TwentyOne/`.

Questo implica due passaggi distinti:

1. `npm run build`
   genera `laravel/Themes/TwentyOne/public/manifest.json`
2. `npm run copy`
   copia quel manifest nella directory pubblica letta da Laravel


### `blade-generic-architecture.md` — BLADE ARCHITETTURA GENERICA - REGOLE FONDAMENTALI

# BLADE ARCHITETTURA GENERICA - REGOLE FONDAMENTALI

## ⚠️ ERRORE DA EVITARE

**MAI aggiungere logica specifica di un modulo nella blade generica!**

La blade `[container0]/[slug0]/index.blade.php` è un **catch-all generico** che deve funzionare per TUTTI i tipi di contenuto:
- Predict markets (`/it/predicts/{slug}`)
- Eventi (`/it/events/{slug}`)
- Profili utente (`/it/profiles/{slug}`)
- Articoli (`/it/articles/{slug}`)
- Qualsiasi altro container futuro

## ARCHITETTURA CORRETTA

### Flusso di Rendering

```
Request: /it/predicts/elezioni-2025
    ↓

### `blade-old-files-in-pages-rule.md` — 🔴 REGOLA: File .blade.php.old Nella Cartella Pages

# 🔴 REGOLA: File .blade.php.old Nella Cartella Pages

**Data**: 2026-03-22  
**Stato**: ✅ OBBLIGATORIO  
**Priorità**: CRITICAL  

---

## 📜 La Regola

```
❌ VIETATO
Themes/TwentyOne/resources/views/pages/predicts/[slug].blade.php
Themes/TwentyOne/resources/views/pages/predicts/[slug].blade.php.old

✅ CORRETTO
Themes/TwentyOne/resources/views/pages/[container0]/[slug].blade.php
```

**I file `.blade.php.old` nella cartella `pages` devono essere ELIMINATI, non rinominati.**

### `cinematic-particles-philosophy.md` — Cinematic & Particle Effects — Philosophy, Logic & Zen

# Cinematic & Particle Effects — Philosophy, Logic & Zen

> **Data**: 2026-03-20
> **Stato**: ✓ Implementato
> **Per altri agenti AI**: Leggere PRIMA di toccare qualsiasi animazione

---

## IL PERCHE' — The Why

Prediction markets trade in the most abstract human currency: **future probability**. A number like "73% YES" conveys nothing to the limbic brain. Cinematic and particle effects translate abstract probability into **sensory experience**, creating emotional resonance that drives engagement and trust.

Without motion, a prediction market is a spreadsheet. With motion, it becomes an oracle.

The inspiration: [Google Anti-Gravity](https://antigravity.google/) — elements freed from conventional rules, floating in possibility. Our system takes this principle and applies it to prediction

### `concepts/xotbase-never-extend-filament.md` — Mai `Filament\*` — sempre `Modules\Xot\Filament\...\XotBase*`


# Mai `Filament\*` — sempre `Modules\Xot\Filament\...\XotBase*`

Bridge on-demand. Contenuto canonico: [docs/wiki/rules/xotbase-critical-rules.md](../../../../docs/wiki/rules/xotbase-critical-rules.md).

## Zen (riassunto)

Nessuna classe nel tema `Themes/TwentyOne` estende una classe `Filament\...` direttamente.
Si estende sempre lo "specchio" in `Modules\Xot\Filament\...` allo stesso
percorso relativo (es. `Filament\Tables\Columns\ViewColumn` ->
`Modules\Xot\Filament\Tables\Columns\XotBaseViewColumn`). Se manca il
mirror, va creato in Xot prima di usarlo qui, mai come scorciatoia nel tema.

Non pre-caricare questo file: leggi la fonte canonica solo quando il task lo richiede.

### `conflict-resolution.md` — Conflict Resolution — Theme TwentyOne

# Conflict Resolution — Theme TwentyOne

## Summary
- **Files resolved**: 4
- **Strategy**: Keep HEAD/local (ours) side
- **Root cause**: Nested stash-on-merge conflicts

## Backlinks
- [Root conflict resolution report](../../../../docs/conflict-resolution-report.md)

### `error-handling-process.md` — Processo di Gestione Errori e Documentazione

# Processo di Gestione Errori e Documentazione

## Riferimenti
- [Integrazione Widget](filament-widget-integration.md)
- [Testing Widget](filament-widget-testing.md)
- [Analisi LoginWidget](filament-login-widget-code-analysis.md)

## Processo di Analisi Errori

### 1. Identificazione
- Analizzare l'errore specifico
- Identificare il contesto
- Mappare le dipendenze
- Verificare la documentazione esistente
- Controllare le best practices

### 2. Analisi Causa Radice
- Perché è stato fatto l'errore?
- Quali assunzioni erano errate?
- Quali best practices non sono state seguite?

### `filament-4-integration.md` — Filament 4 Integration Guide - TwentyOne Theme

# Filament 4 Integration Guide - TwentyOne Theme

## Overview

This guide provides detailed instructions for integrating the TwentyOne theme with Filament 4, including theme customization, panel configuration, and advanced features.

## Theme Setup

### 1. Theme File Structure

The TwentyOne theme follows Filament 4's recommended theme structure:

```
resources/css/filament/admin/
├── theme.css              # Main theme file
└── tailwind.config.js     # Filament-specific Tailwind config
```

### 2. Theme CSS Configuration


### `filament-5-implementation.md` — Filament 5.x Implementation Guide

# Filament 5.x Implementation Guide

**Last Updated**: 2026-03-22  
**Status**: ✅ IMPLEMENTED  
**Version**: Filament 5.x  
**Laravel**: 12.55.1  
**PHP**: 8.3.30

---

## 📋 Overview

Questo documento descrive l'implementazione di Filament 5.x nel tema TwentyOne, basata sulla documentazione ufficiale:
- **Source**: https://filamentphp.com/docs/5.x/introduction/installation
- **Requirements**: PHP 8.2+, Laravel 11.28+, Tailwind CSS 4.1+

---

## ✅ Implementation Checklist


### `filament-5-installation-guide.md` — Filament 5 Installation & Setup - Complete Guide

# Filament 5 Installation & Setup - Complete Guide

**Data**: 2026-03-22  
**Version**: Filament 5.x  
**Status**: ✅ DOCUMENTED

---

## 🎯 OBIETTIVO

Documentare l'installazione corretta di Filament 5 per tabelle, form e widgets nel front-office, con configurazione CSS/JS e Tailwind.

---

## 📚 FILAMENT 5 ARCHITECTURE

### Core Packages

```bash
# Root composer.json (solo core infrastructure)

### `filament-auth-analysis.md` — Analisi e Correzione: Integrazione Autenticazione con Filament

# Analisi e Correzione: Integrazione Autenticazione con Filament

## Errore di Analisi

### Cosa è stato sbagliato
1. **Mancata Considerazione dell'Ecosistema**
   - Non ho considerato che il progetto utilizza Filament come framework admin
   - Ho proposto una soluzione standalone invece di integrarmi con l'ecosistema esistente
   - Ho ignorato le best practices di Filament per l'autenticazione

2. **Duplicazione Inutile**
   - Ho proposto di ricreare funzionalità già presenti in Filament
   - Ho ignorato i widget e i componenti predefiniti di Filament
   - Ho creato una soluzione che avrebbe duplicato la logica di autenticazione

3. **Mancata Analisi del Contesto**
   - Non ho analizzato a fondo la struttura del progetto
   - Ho ignorato le dipendenze esistenti
   - Ho proposto una soluzi

### `filament-auth-pros-cons.md` — Analisi Dettagliata: Autenticazione con Filament in un Modulo Laravel

# Analisi Dettagliata: Autenticazione con Filament in un Modulo Laravel

## Vantaggi

### 1. Integrazione e Coerenza
- **Sistema Unificato**: Integrazione nativa con il pannello di amministrazione
- **UI/UX Coerente**: Stessa esperienza utente in tutta l'applicazione
- **Componenti Riutilizzabili**: Utilizzo dei componenti Filament esistenti
- **Temi Integrati**: Supporto per temi e personalizzazioni visive
- **Struttura Modulare**: Organizzazione pulita e scalabile del codice

### 2. Sicurezza
- **Protezioni Automatiche**:
  - CSRF protection
  - Rate limiting
  - Validazione input
  - Sanitizzazione dati
- **Gestione Sessioni**: Sistema robusto di gestione delle sessioni
- **Autenticazione a Due Fattori**: Supporto nativo per 2FA
- **Logging e Audit**: Tracciamento automatico delle attiv

### `filament-laravel-ui-deep-analysis.md` — Analisi Approfondita: Laravel UI e LoginWidget

# Analisi Approfondita: Laravel UI e LoginWidget

## Struttura di Laravel UI

### 1. Organizzazione del Package
```
laravel/ui/
├── auth-backend/           # Backend di autenticazione
│   ├── Controllers/       # Controller di autenticazione
│   ├── Middleware/        # Middleware di autenticazione
│   └── Traits/           # Traits per l'autenticazione
├── src/                   # Codice sorgente principale
│   ├── AuthRouteMethods.php
│   ├── Presets/          # Preset per frontend
│   └── UiCommand.php     # Comando Artisan
└── stubs/                # Template per scaffolding
    ├── auth/             # Template autenticazione
    └── controllers/      # Template controller
```


### `filament-laravel-ui-integration.md` — Integrazione Laravel UI con LoginWidget Filament

# Integrazione Laravel UI con LoginWidget Filament

## Analisi Laravel UI

### 1. Struttura Base
Laravel UI fornisce un sistema di autenticazione base che include:
- Scaffolding per login/registro
- Gestione delle sessioni
- Protezione CSRF
- Validazione delle credenziali
- Gestione dei redirect

### 2. Componenti Chiave
```php
// auth-backend/Controllers/Auth/LoginController.php
namespace Laravel\Ui\AuthBackend;

use Illuminate\Foundation\Auth\AuthenticatesUsers;

class LoginController extends Controller

### `filament-philosophy.md` — Filosofia di Utilizzo dei Componenti Filament

# Filosofia di Utilizzo dei Componenti Filament

## Analisi dell'Errore

### Errore Grave Commesso
- **Errore**: Sostituzione diretta dei componenti Filament con versioni XotBase
- **Implicazione**: Violazione del principio di utilizzo dei componenti nativi
- **Conseguenze**: 
  - Perdita di funzionalità native
  - Incompatibilità con aggiornamenti
  - Violazione dell'architettura del progetto

### Errore nei Namespace
- **Errore**: Utilizzo errato del namespace per i Data Objects (`Modules\User\Data`)
- **Correzione**: Namespace corretto (`Modules\User\Datas`)
- **Implicazione**: 
  - Violazione della convenzione di denominazione
  - Inconsistenza con la struttura del progetto
  - Potenziali problemi di autoloading


### `filament-structure-analysis.md` — Analisi della Struttura Filament e Correzione degli Errori

# Analisi della Struttura Filament e Correzione degli Errori

## Errore Grave Commesso

### 1. Violazione della Struttura Modulare
- Ho ignorato la struttura modulare del progetto
- Ho proposto un percorso errato per i widget (`App\Filament\Widgets`)
- Ho non considerato il namespace corretto (`Modules\User\Filament\Widgets`)

### 2. Mancata Analisi del Contesto
- Non ho verificato la struttura esistente del progetto
- Ho ignorato le convenzioni di Laravel Modules
- Ho proposto una soluzione che viola l'architettura del progetto

### 3. Implicazioni dell'Errore
- Duplicazione di codice
- Violazione del principio di modularità
- Possibili conflitti di namespace
- Difficoltà di manutenzione
- Inconsistenza nell'architettura

### `filament-tables-setup.md` — Filament Tables Setup - TwentyOne Theme

# Filament Tables Setup - TwentyOne Theme

## Panoramica

Questo documento descrive come configurare il tema TwentyOne per supportare Filament Tables v5.x nel front-office.

## Principio chiave (Filament 5)

Secondo l'overview widget di Filament 5, il `TableWidget` e il punto nativo per dashboard/listing con:
- ricerca;
- filtri;
- ordinamento;
- paginazione.

Nel tema TwentyOne questo implica:
- wrapper Blade per composizione visuale;
- logica tabellare in widget PHP;
- nessuna duplicazione di query/filtro nel Blade.

## Architettura

### `filament-views-structure.md` — Struttura Views per Widget Filament

# Struttura Views per Widget Filament

## Riferimenti
- [Widget Properties](filament-widget-properties.md)
- [Common Errors](filament-widget-common-errors.md)
- [Provider Inheritance Rules](provider-inheritance-rules.md)

## Struttura Corretta delle Views

### 1. Posizione delle Views
Le views dei widget Filament devono essere posizionate nel modulo corretto seguendo questa struttura:

```
Modules/
└── User/
    └── Resources/
        └── views/
            └── filament/
                └── widgets/
                    └── login.blade.php

### `filters-collapsible-philosophy.md` — Filtri collassabili — filosofia UI/UX

# Filtri collassabili — filosofia UI/UX

## Scopo

Ridurre l'occupazione verticale dei filtri sulla pagina lista mercati (`/it/predicts`), mantenendo accessibilità e usabilità.

## Decisione

- **Nascosti di default**: categorie, search e ordinamento sono in un pannello collassabile
- **Toggle "Filtri e ordina"**: un solo pulsante per espandere/comprimere
- **Ordina**: Hot, Nuovi, Volume, Partecipanti, Scadenza — già presenti, ora nel pannello

## Motivazione

- Polymarket/Kalshi: filtri compatti, spesso in dropdown o tab
- Ridurre scroll iniziale per vedere i mercati
- Mobile-first: meno spazio verticale su schermi piccoli

## Implementazione


### `footer-architecture.md` — Footer Architecture — CMS-Driven

# Footer Architecture — CMS-Driven

> **Data**: 2026-03-18  
> **Stato**: ✅ **CMS-DRIVEN**  
> **Tema**: TwentyOne  
> **Modulo**: Predict (fornisce configurazione JSON)

---

## 🎯 Panoramica

Il footer è **completamente gestito dal CMS** tramite configurazione JSON. Non ci sono Actions, Models o logica hardcoded nel tema.

### Principi Chiave

1. **Theme Agnostic** — Il tema non conosce il contenuto specifico
2. **JSON Configuration** — Tutto configurabile da back office
3. **Filament Builder Ready** — Pronto per gestione via Filament Forms
4. **No Hardcoded Logic** — Zero dipendenze da Actions o Models


### `gsap-animations-guide.md` — GSAP Animations - Theme TwentyOne

# GSAP Animations - Theme TwentyOne

**Data**: 2026-03-23  
**Tema**: TwentyOne  
**GSAP Version**: 3.14+  
**Stato**: ✅ DOCUMENTATO

---

## ARCHITETTURA

### File Structure

```
Themes/TwentyOne/
├── resources/
│   ├── js/
│   │   ├── gsap-config.js         # GSAP configuration
│   │   ├── scroll-trigger-config.js # ScrollTrigger setup
│   │   ├── animations/

### `gsap-scrolltrigger-configuration.md` — GSAP & ScrollTrigger Configuration

# GSAP & ScrollTrigger Configuration

**Theme**: TwentyOne  
**Version**: 1.0.0  
**Last Updated**: 2026-03-23  
**Status**: ✅ OPERATIONAL

---

## 📚 Overview

Questo documento descrive la configurazione di **GSAP (GreenSock Animation Platform)** e **ScrollTrigger** nel tema TwentyOne per Base Predict Fila5.

### Cos'è GSAP?

GSAP è una libreria JavaScript ad alte prestazioni per animazioni CSS/JavaScript. È lo standard del settore per animazioni web professionali.

**Caratteristiche**:
- ⚡ **Performance**: GPU-accelerated, 60 FPS
- 🎯 **Precision**: Controllo frame-perfect

### `headernav-cms-architecture.md` — HeaderNav CMS Architecture - Filosofia, Religione, Politica e Zen

# HeaderNav CMS Architecture - Filosofia, Religione, Politica e Zen

**Data**: 2026-03-23  
**Stato**: ✅ OBBLIGATORIO  
**Version**: 1.0

---

## 🎯 FILOSOFIA: Il Header come Composable

### Il Principio Fondamentale

> **"Il Header non è un file PHP, è un orchestratore di blocchi CMS."**

Il sistema HeaderNav del progetto Base Predict adotta una filosofia **CMS-driven**:
- Il layout è definito da un file JSON di configurazione
- I blocchi (blocks) sono componenti modularmente riutilizzabili
- Il tema non contain hardcoded layout, ma legge la configurazione

### Perché JSON?

### `homepage-architecture.md` — Homepage Implementation — Predict Platform

# Homepage Implementation — Predict Platform

**Ultimo aggiornamento**: 2026-03-18  
**Stato**: ✅ Completato - Volt + CMS Architecture  
**Tema**: TwentyOne  
**Modulo**: Predict  

---

## 📋 Panoramica

La homepage di Predict Platform utilizza un'architettura **theme-first** con integrazione CMS dinamica tramite blocchi.

### Architettura

```
┌─────────────────────────────────────────────────────┐
│  Theme: TwentyOne                                   │
│  File: laravel/Themes/TwentyOne/resources/views/   │
│        pages/index.blade.php                        │

### `homepage-cms-architecture.md` — HOMEPAGE CMS ARCHITECTURE

# HOMEPAGE CMS ARCHITECTURE

## Principio Fondamentale

**La homepage deve essere gestita tramite CMS blocks, non contenuto hardcoded nella blade.**

Questo permette:
- Contenuto editabile da backoffice Filament
- Tema agnostico e versatile
- Separazione contenuto/codice

## Pattern Implementato

### ✅ Blade Corretta

```php
<?php
declare(strict_types=1);

use function Laravel\Folio\{name};

### `homepage-governance.md` — Homepage Governance

# Homepage Governance

## Obiettivo

Ridurre il caos operativo della homepage `predict.local/it` con poche regole stabili, facili da verificare e facili da mantenere.

## Regole

### 1. Una sola homepage canonica

La configurazione CMS deve avere un solo record con `slug: home`.

- corretto: `1.json` con `slug: home`
- errato: piu' file JSON con `slug: home`

I file alternativi o sperimentali devono usare slug diversi, ad esempio:

- `home-kalshi-legacy`
- `home-empty-legacy`


### `homepage-improvement-plan.md` — Homepage Improvement Plan — http://predict.local/it

# Homepage Improvement Plan — http://predict.local/it

> **Data**: 2026-03-18  
> **Obiettivo**: Rendere la homepage PERFETTA seguendo la checklist website-checklist.md  
> **Standard**: WCAG 2.2 AA, Core Web Vitals 2026, 10 Priorità Critiche (70% successo)

---

## 📊 Stato Attuale

### ✅ Cosa Abbiamo
- Struttura CMS con blocchi configurabili (home.json)
- Hero component (hero-betting.blade.php)
- Trust bar component (trust-bar.blade.php)
- Filament PredictTableWidget per lista mercati
- Layout base con dark mode support

### ❌ Cosa Manca (Gap Analysis)

#### 1. Performance (Core Web Vitals)

### `homepage-layout-architecture.md` — Layout Architecture - TwentyOne Theme

# Layout Architecture - TwentyOne Theme

**Last Updated**: 2026-03-20  
**Status**: ✅ OPERATIONAL - Component-based layout system

---

## 🎯 Philosophy

> "Composizione > Duplicazione"  
> "Separazione delle concern"  
> "DRY (Don't Repeat Yourself)"

### Core Principles

1. **Composizione**: I layout si estendono, non si duplicano
2. **Separazione**: HTML base ≠ SEO ≠ Navigation
3. **DRY**: Una sola volta, ben fatto
4. **Zen**: Semplicità, manutenibilità, chiarezza


### `homepage-sprint1-summary.md` — 🚀 Homepage Improvements — Riepilogo Sprint 1

# 🚀 Homepage Improvements — Riepilogo Sprint 1

> **Data**: 2026-03-18  
> **Sprint**: 1 (Critical)  
> **Stato**: ✅ COMPLETATO  
> **Prossimo Sprint**: 2 (Micro-Interazioni + Performance)

---

## 📊 Cosa Abbiamo Fatto

### 1. ✅ SEO Implementation Completa

**Componente Creato**: `seo-meta.blade.php`
```blade
<x-seo-meta 
    :title="$title ?? config('app.name')"
    :description="$metaDescription ?? __('predict::seo.home.description')"
/>
```

### `homepage-ui-ux-audit.md` — TwentyOne Homepage UI/UX Audit

# TwentyOne Homepage UI/UX Audit

Documento operativo per migliorare la homepage `predict.local/it` del tema `TwentyOne` incrociando stato reale del progetto e linee guida UI/UX research-backed.

## Obiettivo

Rendere la homepage piu' bella, piu' chiara e piu' credibile, senza fingere un livello di maturita' del prodotto che il backend non supporta ancora.

## Principi guida

- **chiarezza prima di spettacolo**
- **trust prima di decorazione**
- **una CTA primaria per hero**
- **navigazione semplice e non ridondante**
- **homepage come orientamento, non come dumping di widget**

## Stato percepito attuale

### Punti forti
- il tema ha gia' molti blocchi marketing e market-oriented

### `icon-rendering-policy.md` — TwentyOne Icon Rendering Policy

# TwentyOne Icon Rendering Policy

Il tema `TwentyOne` segue la policy globale di rendering icone:

- preferire `<x-filament::icon>`
- usare `<x-filament::icon-button>` per bottoni icona
- usare `@svg(...)` per icone custom registrate del progetto

## Applicazione pratica

Nel blocco `features/simple.blade.php` la renderizzazione e' stata riallineata a:

```blade
<x-filament::icon :icon="$item['icon']" class="w-8 h-8 text-indigo-400" />
```

Questo evita pattern alternativi non necessari come `x-dynamic-component` per icone standard.

### `index-blade-errors-and-fixes.md` — index.blade.php — Errori Storici e Correzioni

# index.blade.php — Errori Storici e Correzioni

## Pattern Corretto (Attuale)

```blade
<x-layouts.app>
    @volt('home')
    <div>
        <x-page side="content" slug="home" />
    </div>
    @endvolt
</x-layouts.app>
```

Contenuto da `config/local/predict/database/content/pages/home.json`.

## Errori Commessi in Passato

### 1. Traduzioni senza prototipo 5 livelli


### `kalshi-analysis/DETAIL_PAGE_ANALYSIS.md` — Kalshi Detail Page Analysis

# Kalshi Detail Page Analysis

> **Data**: 2026-03-19 03:00 CET  
> **Fonte**: Kalshi.com Predict Detail Pattern  
> **Scopo**: Replicare e migliorare per Base Predict

---

## 📊 Layout Detail Page

```
┌────────────────────────────────────────────────────────┐
│  HEADER (Sticky, 64px)                                 │
│  [Logo] Markets [Search] Notifications [Profile]       │
├────────────────────────────────────────────────────────┤
│  BREADCRUMB                                            │
│  Markets > Politics > "Will Trump win 2024?"           │
├────────────────────────────────────────────────────────┤
│  MARKET TITLE (H1, 32px, Bold)                         │
│  "Will Bitcoin reach $100,000 by December 31, 2024?"   │

### `kalshi-analysis/HOMEPAGE_ANALYSIS.md` — Kalshi.com Analysis — Complete Design Study

# Kalshi.com Analysis — Complete Design Study

> **Data**: 2026-03-19 03:00 CET  
> **Fonte**: Kalshi.com + Competitor Analysis  
> **Scopo**: Replicare e migliorare lo stile per Base Predict

---

## 📊 1. Homepage Analysis

### Layout e Struttura

```
┌──────────────────────────────────────────────┐
│  HEADER (Sticky, 64px height)                │
│  [Logo]  Markets  Rules  About  [Login] [Sign Up] │
├──────────────────────────────────────────────┤
│  HERO SECTION (600px height)                 │
│  ┌────────────────────────────────────┐      │
│  │ "Trade on almost anything"         │      │

### `kalshi-analysis/analisi.md` — Analisi Competitor: Kalshi.com

# Analisi Competitor: Kalshi.com

## Panoramica

Kalshi e' il primo mercato di previsioni regolamentato dalla CFTC negli Stati Uniti. Fondato nel 2021, permette agli utenti di scambiare contratti su eventi reali (elezioni, economia, sport, meteo) con denaro reale.

## Caratteristiche Principali

### Interfaccia di Trading
- Layout centralizzato con market overview, order panel e portfolio tracker
- Un-click access a tutti i contratti eventi dal login al settlement
- Design responsive che scala su tutti gli schermi
- Aggiornamenti P&L in tempo reale

### Tipi di Contratti
- **Binari Yes/No**: Ogni contratto si risolve a $1 se l'evento si verifica, $0 se no
- **Prezzo 1-99 cent**: Il prezzo indica la probabilita' stimata dell'evento
- **Volume elevato**: Oltre $500M in volume giornaliero nel

### `kalshi-analysis/design-analysis.md` — Kalshi.com Design Analysis

# Kalshi.com Design Analysis

**Data**: 2026-03-19  
**Scopo**: Studio del design di Kalshi.com per ispirazione e miglioramento UI/UX  
**Tema di riferimento**: TwentyOne

---

## 1. Panoramica Kalshi

Kalshi è la principale piattaforma americana di prediction market regolamentata CFTC. Fondata nel 2018 da ex-studenti MIT.

### Caratteristiche Principali
- **Regolamentazione**: Unica piattaforma CFTC-regolamentata per event contract
- **Tipologia mercati**: Politica, economia, sport, crypto, meteo
- **Interfaccia**: Exchange-style con focus su probabilità e volumi
- **Volume**: $500M+ in daily event contract volume (2026)

---


### `kalshi-analysis/detail-page-analysis.md` — Kalshi Detail Page Analysis

# Kalshi Detail Page Analysis

> **Data**: 2026-03-19 03:00 CET  
> **Fonte**: Kalshi.com Predict Detail Pattern  
> **Scopo**: Replicare e migliorare per Base Predict

---

## 📊 Layout Detail Page

```
┌────────────────────────────────────────────────────────┐
│  HEADER (Sticky, 64px)                                 │
│  [Logo] Markets [Search] Notifications [Profile]       │
├────────────────────────────────────────────────────────┤
│  BREADCRUMB                                            │
│  Markets > Politics > "Will Trump win 2024?"           │
├────────────────────────────────────────────────────────┤
│  MARKET TITLE (H1, 32px, Bold)                         │
│  "Will Bitcoin reach $100,000 by December 31, 2024?"   │

### `kalshi-analysis/homepage-analysis.md` — Kalshi.com Analysis — Complete Design Study

# Kalshi.com Analysis — Complete Design Study

> **Data**: 2026-03-19 03:00 CET  
> **Fonte**: Kalshi.com + Competitor Analysis  
> **Scopo**: Replicare e migliorare lo stile per Base Predict

---

## 📊 1. Homepage Analysis

### Layout e Struttura

```
┌──────────────────────────────────────────────┐
│  HEADER (Sticky, 64px height)                │
│  [Logo]  Markets  Rules  About  [Login] [Sign Up] │
├──────────────────────────────────────────────┤
│  HERO SECTION (600px height)                 │
│  ┌────────────────────────────────────┐      │
│  │ "Trade on almost anything"         │      │

### `kalshi-competitor-analysis.md` — Analisi Kalshi.com - Competitor Study

# Analisi Kalshi.com - Competitor Study

## Panoramica

**Data analisi**: 2026-03-19  
**Fonte**: web.archive.org (versione Gennaio 2024)  
**URL**: https://kalshi.com  

---

## Elementi Chiave Identificati

### 1. Struttura Header

- **Navigazione**: Events, Financials, API, Learn
- **CTA**: Sign up / Log in
- **Stile**: Minimal, dark-themed, professionale

### 2. Hero Section


### `kinetic-web-design-spec.md` — SPEC: Kinetic Web Design — Motion as Central Design Element

# SPEC: Kinetic Web Design — Motion as Central Design Element

> **Data**: 2026-03-18  
> **Fonte**: [Berger Team - Kinetic Web Design](https://www.berger.team/it/website/kinetisches-webdesign-bewegung-als-zentrales-designelement/)  
> **Stato**: ⏳ In sviluppo  
> **Priorità**: Alta

---

## 1. Vision & Goals

### Obiettivo
Trasformare il sito Base Predict in un'esperienza dinamica e interattiva che:
- **Cattura l'attenzione** con animazioni mirate
- **Guida l'utente** attraverso feedback visivo immediato
- **Aumenta l'engagement** con transizioni fluide
- **Rafforza il brand** con motion design consistente

### Benefici Attesi (da Berger)
| Benefici | Impatto |

### `layout-architecture-philosophy.md` — Layout Architecture Philosophy

# Layout Architecture Philosophy

**Last Updated**: 2026-03-20  
**Status**: ✅ IMPLEMENTED  
**Branch**: dev

---

## 🎯 Core Principle

> **"Separazione delle concern, composizione > duplicazione"**

L'architettura del layout segue il principio della **separazione delle concern**:
- **HTML** → Struttura semantica
- **CSS** → Stile e presentazione (in `app.css`)
- **JavaScript** → Comportamento e interazioni (in `app.js`)
- **Blade** → Composizione e riutilizzo

---


### `login-filament-widget-error.md` — Analisi dell'Errore: Login senza Widget Filament nel Modulo User

# Analisi dell'Errore: Login senza Widget Filament nel Modulo User

## Descrizione dell'Errore
Durante una precedente implementazione della form di login, **non è stata adottata la soluzione ottimale**: la creazione del form come widget Filament all'interno del modulo User, nella directory e namespace corretti.

## Dettaglio dell'Errore Grave
- **Errore di percorso:** Il widget non è stato posizionato in `/laravel/Modules/User/app/Filament/Widgets`, come richiesto dalle convenzioni Windsurf.
- **Errore di namespace:** Il namespace corretto avrebbe dovuto essere `Modules\User\Filament\Widgets`.
- **Implicazioni:** Questo errore mina l'autoloading, la chiarezza architetturale, la compatibilità con PHPStan livello 9 e la manutenibilità.

## Motivazione dell'Errore
- Mancata rilettura delle re

### `login-filament-widget-pro-cons.md` — Login con Widget Filament: Vantaggi, Svantaggi e Best Practice

# Login con Widget Filament: Vantaggi, Svantaggi e Best Practice

## Vantaggi
- **Integrazione perfetta con l'ecosistema Filament**: UI coerente, gestione permessi, notifiche e validazione avanzata.
- **Riusabilità**: Il widget può essere riutilizzato in più punti dell'applicazione (ad es. login admin, login utente, login custom).
- **Estendibilità**: Facilità di aggiungere campi custom, autenticazione a due fattori, social login, ecc.
- **Sicurezza**: Filament offre protezioni integrate (CSRF, validazione, rate limiting).
- **UX moderna**: Esperienza utente migliorata rispetto ai form Laravel standard.
- **Testabilità**: I widget Filament sono facilmente testabili con strumenti Laravel.

## Svantaggi
- **Learning curve**: Richiede conoscenza approfondita di Filament e delle sue estensioni

### `market-detail-trust-ui.md` — TwentyOne Market Detail Trust UI

# TwentyOne Market Detail Trust UI

## Scopo

Allineare la pagina dettaglio mercato del tema `TwentyOne` ai requisiti minimi di fiducia di un prediction market moderno.

## Gap corretto

Prima la pagina conteneva:

- titolo hardcoded non coerente col record
- copy statico non pertinente nel blocco `market_rules_tags`
- nessuna esposizione chiara di fonte primaria, fallback e regola di cancellazione

## Correzione applicata

- titolo reale del record: 100%
- contratto di risoluzione visibile: 100%
- badge stato mercato visibile: 100%
- timeline operativa visibile: 100%

### `memories/antigravity-auth-success.md` — Memory: antigravity auth success

# Memory: antigravity auth success

- Per `verify` e `logout` usa sempre il pattern `antigravity-field` + `data-antigravity-field`.
- Non bloccare click: layer e particles devono restare non interattivi (`aria-hidden`, `pointer-events-none`).
- Metti il contenuto sempre sopra (`relative z-10`).


### `memories/theme-asset-pipeline.md` — Memory - TwentyOne Theme Asset Pipeline

# Memory - TwentyOne Theme Asset Pipeline

- `@vite(..., 'themes/TwentyOne')` legge da `public_html/themes/TwentyOne/manifest.json`
- `npm run build` da solo non basta
- dopo ogni modifica frontend del tema servono `npm run build` e `npm run copy`
- se il CSS importa Filament, i path devono risalire fino a `laravel/vendor`, non a `Themes/TwentyOne/vendor`
- `x-section` del CMS cerca `pub_theme::components.sections.{slug}.v1`, quindi per `header` e `footer` devono esistere i wrapper `header/v1.blade.php` e `footer/v1.blade.php`

### `merge-conflicts-list.md` — merge-conflicts-list


See canonical documentation: ../../docs/shared-components/merge-conflicts-list.md

### `merge-conflicts-resolution.md` — Merge conflicts risolti nel tema TwentyOne

### Merge conflicts risolti nel tema TwentyOne

- Nessun file corretto in questo passaggio. Documentazione preparata per logging futuri.

- Collegamenti correlati:
  - Vedi anche: ../../Sixteen/docs/merge-conflicts-resolution.md
  - Ritorno alla panoramica: ../../../docs/README.md

### `modern-web-design-guidelines.md` — Modern Web Design Guidelines 2025-2026

# Modern Web Design Guidelines 2025-2026

> Principi, tecniche e checklist per un sito web dinamico, immersivo e ad alte performance.
> Fonti: ricerca approfondita su risorse specializzate italiane e internazionali (marzo 2026).

---

## 1. Il Cambio di Paradigma

Nel 2026 l'utente **non percepisce il sito come insieme di pagine, ma come ambiente coerente**.
I siti statici vengono abbandonati in pochi secondi: le aspettative sono formate da app mobili e ambienti interattivi quotidiani.

| Aspetto | Design Tradizionale | Design Moderno/Immersivo |
|---|---|---|
| Focus | Organizzazione informazioni | Esperienza coinvolgente |
| Interazione | Minima | Integrata nella comunicazione |
| Percorsi | Liberi/esplorativi | Guidati e narrativi |
| Dinamicità | Statica/semi-statica | Fluida e reattiv

### `module-namespace-rules.md` — Regole dei Namespace nei Moduli Laravel

# Regole dei Namespace nei Moduli Laravel

## Importanza della Consistenza dei Namespace

### 1. Struttura Base
```
Modules/
└── User/
    └── app/
        ├── Http/
        │   └── Livewire/
        │       └── Auth/
        │           └── Logout.php
        └── Filament/
            └── Widgets/
                └── LoginWidget.php
```

### 2. Regole dei Namespace


### `no-ai-tool-scaffold-dirs.md` — Perché queste cartelle non devono esistere qui


# Perché queste cartelle non devono esistere qui

Regola canonica: [module-theme-root-cleanup.md — Rule 5](../../../../docs/wiki/rules/module-theme-root-cleanup.md).

Rimosse in questo tema (dove presenti): `scripts/`, `bashscripts/`, `test-results/`, `docs/archive/`, `.devcontainer/`. Aggiunte al `.gitignore` del tema.

**Perché**: come i moduli, ogni tema vive anche come repo Git indipendente; strumenti/agenti AI o CI che girano in quella root scrivono lì la propria cache/scaffold locale, ignorando che è un sotto-albero del monorepo con le proprie convenzioni (`docs/` unica, `bashscripts/` unica alla root, `build/` per gli artefatti generati). Duplicare la stessa categoria di contenuto in un secondo posto è entropia, non struttura.

### `no-predict-specific-pages-in-theme.md` — NO PREDICT-SPECIFIC PAGES IN THEME

# NO PREDICT-SPECIFIC PAGES IN THEME

**Last Updated**: 2026-03-22  
**Status**: ✅ CRITICAL RULE  
**Theme**: TwentyOne  
**Principle**: Theme Agnosticism

---

## 🔴 CRITICAL RULE

**MAI creare file specifici per modulo nel tema!**

### ❌ SBAGLIATO

```
Themes/TwentyOne/resources/views/pages/predicts/[slug].blade.php  ← NO!
Themes/TwentyOne/resources/views/pages/blog/[slug].blade.php      ← NO!
Themes/TwentyOne/resources/views/pages/events/[slug].blade.php    ← NO!
```

### `no-predict-specific-pages.md` — 🚫 NO Pagine Predict-Specific nel Theme

# 🚫 NO Pagine Predict-Specific nel Theme

**Data**: 2026-03-20  
**Stato**: ✅ OBBLIGATORIO  
**Priorità**: CRITICAL  
**Enforcement**: Pre-commit Hook + Code Review

---

## 🔴 REGOLA D'ORO

### MAI creare pagine specifiche per moduli nel theme

```
❌ VIETATO
Themes/TwentyOne/resources/views/pages/predicts/index.blade.php
Themes/TwentyOne/resources/views/pages/events/index.blade.php
Themes/TwentyOne/resources/views/pages/blog/index.blade.php

✅ CORRETTO

### `order-book-multi-outcome-contract.md` — Order Book Multi Outcome Contract

# Order Book Multi Outcome Contract

Path: `laravel/Themes/TwentyOne/docs/order-book-multi-outcome-contract.md`

## Scopo

Allineare il tema `TwentyOne` al contratto di dominio corretto del modulo `Predict`.

La UI non deve assumere che esistano due strutture distinte:

- mercato binario
- mercato multi-outcome

La UI deve assumere solo:

- una lista di outcome
- ciascun outcome con il proprio order book

## Contratto Atteso


### `phpstan/immutable-config-governance.md` — PHPStan Immutable Config Governance

# PHPStan Immutable Config Governance

## Regola attiva

Nel repository `base_predict_fila5` il file `laravel/phpstan.neon` e' parte della governance condivisa e non va modificato nelle normali wave di remediation.

## Impatto pratico

- Il quality gate da rispettare e' sempre `max`.
- Gli errori emersi da `./vendor/bin/phpstan analyse Modules` si correggono nel codice dei moduli, dei temi e nella loro documentazione tecnica.
- Non si abbassa il livello, non si sposta il problema nel file di configurazione e non si altera il contratto dell'analizzatore.

## Workflow richiesto

1. Studiare le cartelle `docs/` del modulo o tema coinvolto.
2. Cercare fix omologhi negli altri progetti sotto `/var/www/_bases`.
3. Documentare il pattern riusato.
4. Applicare il fix nel codice.
5. Verificare con 

### `phpstan/script-placement-boundary.md` — Script Placement Boundary

# Script Placement Boundary

## Regola architetturale

La cartella del tema contiene solo runtime del tema: viste, asset, componenti e documentazione tecnica del tema.

Gli script standalone di supporto operativo non appartengono al tema e non appartengono ai moduli applicativi: vanno collocati sotto `bashscripts/`.

## Conseguenza pratica

Se una doc del tema cita uno script operativo, deve puntare al path sotto `bashscripts/`, non normalizzare la presenza dello script dentro `Themes/*` o `Modules/*`.

### `predict/best-practices.md` — Best Practices per Prediction Market - TwentyOne Theme

# Best Practices per Prediction Market - TwentyOne Theme

## 📊 Analisi dei Leader di Settore

### 1. Polymarket (polymarket.com)
**Caratteristiche Chiave:**
- **Liquidità**: Automated Market Maker (AMM) con pool di liquidità
- **UX**: Interfaccia pulita con focus sui dati essenziali
- **Grafici**: Integrazione TradingView per analisi professionali
- **Mobile**: App nativa con notifiche push
- **Compliance**: Regolamentazione CFTC

**Elementi da Emulare:**
- Visualizzazione order book in tempo reale
- Indicatori di liquidità chiari e visibili
- Grafici professionali integrati
- Sistema di notifiche push

### 2. PredictIt (predictit.org)
**Caratteristiche Chiave:**

### `predict/comparative-analysis.md` — Analisi Comparativa: Prediction Market vs Leader del Settore

# Analisi Comparativa: Prediction Market vs Leader del Settore

## 🎯 Obiettivo dell'Analisi

Analisi comparativa dettagliata tra la pagina di predizione attuale e i migliori siti di prediction market, identificando gap specifici e proponendo soluzioni concrete.

## 📊 Siti Analizzati

### 1. **Polymarket** - Leader blockchain prediction markets
- **Punti di Forza**: Order book avanzato, grafici real-time, interfaccia pulita
- **Elementi da Adottare**: Layout 3-colonne, trading form inline, notifiche push

### 2. **Metaculus** - Specializzato previsioni scientifiche
- **Punti di Forza**: Community discussions, expert insights, confidence intervals
- **Elementi da Adottare**: Sistema commenti, badge esperti, timeline previsioni

### 3. **Kalshi** - Piattaforma regolamentata CFTC
- **Punti di 

### `predict/completion-summary.md` — Riepilogo Completamento File [slug].blade.php

# Riepilogo Completamento File [slug].blade.php

## Panoramica

Il file `laravel/Modules/Predict/resources/views/pages/predicts/[slug].blade.php` è stato completato e migliorato con le migliori pratiche apprese dalle analisi di **Futuur.com** e **Prediki.com**, implementando un design ibrido che combina la semplicità di Futuur con gli elementi di gamification di Prediki.

## Miglioramenti Implementati

### 1. Struttura Volt Corretta
- ✅ Aggiunta direttiva `@volt` all'inizio del file
- ✅ Implementata classe componente Volt con metodi per:
  - Caricamento dati predizione
  - Gestione posizioni utente
  - Aggiornamenti dati di mercato
  - Gestione ordini
  - Refresh dati in tempo reale
  - **NUOVO**: Gestione statistiche utente e dati community

### 2. Design Ibrido (Futuur + Prediki)
- ✅ **P

### `predict/comprehensive-analysis-and-plan.md` — Analisi Completa e Piano di Implementazione - [slug].blade.php

# Analisi Completa e Piano di Implementazione - [slug].blade.php

## Data: 2025-01-24
## Basato su: Studio approfondito di tutta la documentazione in docs/predict

---

## 1. SINTESI DELLO STUDIO DOCUMENTAZIONE

### Documenti Analizzati
- ✅ **README.md** - Panoramica generale e roadmap
- ✅ **comparative-analysis.md** - Gap analysis vs competitor
- ✅ **prediction-page-improvements.md** - Analisi codice e soluzioni
- ✅ **best-practices.md** - Pattern dai leader di settore
- ✅ **recommendations.md** - Priorità e raccomandazioni
- ✅ **implementation.md** - Dettagli tecnici implementazione
- ✅ **prediki-design-analysis.md** - Analisi design Prediki
- ✅ **kalshi-inspired-improvements.md** - Miglioramenti ispirati a Kalshi (nuovo)

### Insight Chiave dalla Documentazione

### `predict/enhanced-implementation.md` — Enhanced Implementation - [slug].blade.php Improvements

# Enhanced Implementation - [slug].blade.php Improvements

## 📋 Panoramica dei Miglioramenti

Questo documento descrive i miglioramenti applicati al file `laravel/Modules/Predict/resources/views/pages/predicts/[slug].blade.php` basati sull'analisi della documentazione esistente e delle best practices di Futuur.com e Prediki.com.

## 🎯 Obiettivi dei Miglioramenti

### 1. **Design Ibrido Futuur + Prediki**
- Combinare la semplicità di Futuur con la gamification di Prediki
- Implementare una palette colori ibrida
- Creare un'esperienza utente moderna e coinvolgente

### 2. **Sistema di Gamification**
- Aumentare l'engagement degli utenti
- Implementare sistema di punti e ranking
- Aggiungere progress tracking e livelli

### 3. **Community Features**
- Favorire l'interazione sociale

### `predict/futuur-analysis.md` — Analisi Futuur.com - Scelte Grafiche e UX per Prediction Market

# Analisi Futuur.com - Scelte Grafiche e UX per Prediction Market

## 📊 Panoramica del Sito

### Futuur.com - Caratteristiche Principali
- **Tipo**: Piattaforma di prediction market specializzata in previsioni future
- **Focus**: Mercati di previsione su tecnologia, scienza, politica, società
- **Target**: Investitori, analisti, appassionati di previsioni
- **Approccio**: Design moderno e minimalista con focus sui dati

## 🎨 Analisi delle Scelte Grafiche

### 1. **Palette Colori**

#### Colori Principali
- **Blu Scuro**: `#1a1a2e` - Sfondo principale, crea profondità e professionalità
- **Blu Accent**: `#16213e` - Elementi secondari e hover states
- **Verde Success**: `#0f5132` - Indicatori positivi e trend up
- **Rosso Warning**: `#842029` - Indicatori negativi e trend down
- **Bianco**: 

### `predict/futuur-design-analysis.md` — Analisi Design Futuur.com - Prediction Market

# Analisi Design Futuur.com - Prediction Market

## 📊 Panoramica del Sito

### URL Analizzato
https://futuur.com/

### Tipo di Piattaforma
Futuur è una piattaforma di prediction markets che si concentra su eventi futuri, permettendo agli utenti di fare previsioni su vari temi come politica, tecnologia, sport, e intrattenimento.

## 🎨 Analisi delle Scelte Grafiche

### 1. **Sistema di Colori**

#### Palette Principale
- **Blu Primario**: `#1E40AF` - Utilizzato per elementi principali e call-to-action
- **Blu Scuro**: `#1E3A8A` - Per hover states e elementi secondari
- **Grigio Chiaro**: `#F8FAFC` - Background principale
- **Grigio Medio**: `#64748B` - Testo secondario
- **Grigio Scuro**: `#1E293B` - Testo primario

### `predict/futuur-inspired-implementation.md` — Implementazione Ispirata a Futuur - Prediction Market

# Implementazione Ispirata a Futuur - Prediction Market

## 🎨 Sistema di Design Futuur-Inspired

### 1. **Configurazione Tailwind CSS**

#### Tailwind Config
```javascript
// tailwind.config.js
module.exports = {
  content: [
    "./resources/**/*.blade.php",
    "./resources/**/*.js",
    "./resources/**/*.vue",
  ],
  theme: {
    extend: {
      colors: {
        // Futuur Color Palette
        'futuur': {

### `predict/futuur-lessons.md` — Lezioni da Futuur.com - Applicazioni Pratiche

# Lezioni da Futuur.com - Applicazioni Pratiche

## 🎯 Sintesi delle Lezioni Apprese

### 1. **Design System Coerente**
Futuur.com dimostra l'importanza di un design system ben definito per creare un'esperienza utente coerente e professionale.

#### Applicazioni per il Nostro Progetto
```css
/* Implementare nel nostro CSS */
:root {
    /* Colori primari ispirati a Futuur */
    --primary-dark: #1a1a2e;
    --primary-medium: #16213e;
    --primary-light: #0f3460;
    
    /* Colori semantici */
    --success: #0f5132;
    --warning: #842029;
    --danger: #dc3545;

### `predict/futuur_design_analysis.md` — Futuur.com – Analisi delle Scelte Grafiche

# Futuur.com – Analisi delle Scelte Grafiche

> **Obiettivo:** estrarre pattern UI/UX e soluzioni visive adottabili in `predicts/[slug].blade.php` e, più in generale, nel tema TwentyOne per i mercati di previsione.

---

## 1. Palette & Branding
- **Colore primario:** blu royal (#0066FF) con toni di transizione (hover più scuro #0053d6).
- **Accent secondary:** verde lime per esiti positivi; rosso corallo per negativi.
- **Sfondo:** bianco pieno con sezioni alternate grigio very-light (#F7F9FB) → separazione visiva.
- **Gradienti soft** usati nella hero per dare profondità.

> *Applicazione*: sfruttare CSS vars `--twc-primary` / `--twc-accent` nel theme TwentyOne.

## 2. Tipografia
- Font sans-serif rotondo (Inter/Manrope-like) 14-16 px base.
- Titoli peso 600-700, capitoli peso 500.
- Num

### `predict/hybrid-design-implementation.md` — Implementazione Design Ibrido - Futuur + Prediki

# Implementazione Design Ibrido - Futuur + Prediki

## 🎨 Sistema di Design Ibrido

### 1. **Configurazione Tailwind CSS Ibrida**

#### Tailwind Config
```javascript
// tailwind.config.js
module.exports = {
  content: [
    "./resources/**/*.blade.php",
    "./resources/**/*.js",
    "./resources/**/*.vue",
  ],
  theme: {
    extend: {
      colors: {
        // Palette Ibrida: Futuur (Blu) + Prediki (Verde)
        'hybrid': {

### `predict/implementation-summary.md` — Riepilogo Implementazione Miglioramenti - [slug].blade.php

# Riepilogo Implementazione Miglioramenti - [slug].blade.php

## 🎯 Obiettivo
Applicare i miglioramenti identificati nei documenti di analisi al file `Modules/Predict/resources/views/pages/predicts/[slug].blade.php` per creare una piattaforma prediction market moderna e competitiva.

## ✅ Miglioramenti Implementati

### 1. **Advanced Trading Form**
**Problema Risolto**: Interfaccia di trading limitata e non intuitiva

**Soluzioni Implementate**:
- **Form di Trading Avanzato**: Interfaccia completa con selezione buy/sell
- **Market Info Card**: Visualizzazione prezzo corrente, volume 24h, partecipanti
- **Calcolo Automatico**: Costi totali, commissioni, profitto potenziale
- **Quick Actions**: Pulsanti rapidi per quantità predefinite (10, 25, 50, 100)
- **Risk Warning**: Avvisi di rischio in

### `predict/implementation.md` — Implementazione Tecnica - Pagina Prediction Market

# Implementazione Tecnica - Pagina Prediction Market

## 🏗️ Architettura del Sistema

### 1. Struttura Modulare
```
laravel/Modules/Predict/
├── Http/
│   ├── Controllers/
│   │   ├── PredictController.php
│   │   ├── TradingController.php
│   │   └── ApiController.php
│   ├── Livewire/
│   │   ├── TradingWidget.php
│   │   ├── PriceChartWidget.php
│   │   ├── OrderBookWidget.php
│   │   └── NotificationsWidget.php
│   └── Requests/
│       ├── PlaceBetRequest.php
│       └── UpdateMarketRequest.php

### `predict/improvements-summary.md` — Sintesi Miglioramenti - Pagina Prediction Market

# Sintesi Miglioramenti - Pagina Prediction Market

## 📋 Panoramica

Questo documento riassume tutti i miglioramenti proposti per la pagina `/var/www/html/_bases/base_predict_fila5/laravel/Modules/Predict/resources/views/pages/predicts/[slug].blade.php`, basati sull'analisi comparativa con i migliori siti di prediction market del settore.

## 🎯 Obiettivo

Trasformare la pagina attuale in una piattaforma di trading moderna, user-friendly e competitiva con i leader del settore come Polymarket, Kalshi, Manifold Markets, PredictIt e Metaculus.

## 🔍 Analisi Attuale

### Problemi Identificati
1. **Complessità Visiva Eccessiva**: Troppi elementi decorativi che distraggono
2. **Layout Non Ottimizzato**: Sidebar fissa, manca responsive design avanzato
3. **Mancanza Funzionalità Trading**: Nessun f

### `predict/kalshi-design-implementation-analysis.md` — Analisi Implementazione Design Kalshi - [slug].blade.php

# Analisi Implementazione Design Kalshi - [slug].blade.php

## 📋 Panoramica

Questo documento analizza l'implementazione dei miglioramenti ispirati a Kalshi.com nel file `laravel/Modules/Predict/resources/views/pages/predicts/[slug].blade.php`.

## 🎯 Miglioramenti Implementati

### 1. **Main Container Enhancement**
- Gradiente più sofisticato: `bg-gradient-to-br from-slate-50 via-blue-50 to-indigo-50`
- Direzione dinamica con 3 colori per profondità visiva

### 2. **Enhanced Page Header**
- Accent color gradient per il titolo
- Titolo più grande (text-3xl)
- Bottoni con gradienti e effetti hover avanzati
- Spacing migliorato

### 3. **Market Overview Card**
- Status badge con animazione pulse

### `predict/kalshi-implementation-complete.md` — Implementazione Completata - Miglioramenti Kalshi

# Implementazione Completata - Miglioramenti Kalshi

## 📋 Riepilogo Implementazione

I miglioramenti ispirati a Kalshi.com sono stati implementati con successo nel file `laravel/Modules/Predict/resources/views/pages/predicts/[slug].blade.php` e nei componenti correlati.

## 🎯 Miglioramenti Implementati

### 1. **Enhanced JavaScript Integration**
**File**: `laravel/Modules/Predict/resources/views/partials/market-scripts.blade.php`

#### Miglioramenti:
- ✅ **Chart.js Integration**: Sostituito il grafico semplice con Chart.js avanzato
- ✅ **Real-time Data**: Passaggio dati dal componente Volt a JavaScript
- ✅ **Timeframe Switching**: Funzionalità per cambiare timeframe (1h, 24h, 7d)
- ✅ **Auto-refresh**: Aggiornamento automatico ogni 30 secondi
- ✅ **Advanced Tooltips**: Tooltip informativi c

### `predict/kalshi-implementation-plan.md` — Piano di Implementazione Miglioramenti Kalshi - [slug].blade.php

# Piano di Implementazione Miglioramenti Kalshi - [slug].blade.php

## 📋 Analisi dei Documenti Esistenti

### Documenti Studiati
1. **README.md** - Panoramica generale e struttura
2. **completion-summary.md** - Stato attuale del file
3. **kalshi-inspired-improvements.md** - Miglioramenti desiderati
4. **technical-specifications.md** - Specifiche tecniche
5. **implementation.md** - Guida implementazione
6. **best-practices.md** - Best practices del settore

### Stato Attuale del File
- ✅ Direttiva `@volt('predict.view')` già presente
- ✅ Layout responsive implementato
- ✅ Componenti Livewire integrati
- ✅ Design system coerente
- ✅ JavaScript modulare

## 🎯 Miglioramenti da Implementare

### `predict/kalshi-inspired-improvements.md` — Miglioramenti Ispirati a Kalshi per [slug].blade.php

# Miglioramenti Ispirati a Kalshi per [slug].blade.php

## Data: 2025-01-24
## Obiettivo: Implementare un'interfaccia professionale ispirata a Kalshi.com

---

## 1. ANALISI DELL'IMPLEMENTAZIONE ATTUALE

### Struttura Corrente
- Layout a due colonne (2/3 + 1/3) implementato
- Header professionale con badge categoria e statistiche
- Sidebar trading con form interattivo Alpine.js
- Order book widget integrato
- Chart section con timeframe selector
- Activity feed con transazioni recenti
- Footer informativo con link

### Punti di Forza Attuali
- ✅ Design system coerente con colori semantici

### `predict/multilingual-support.md` — Supporto Multilingua - File [slug].blade.php

# Supporto Multilingua - File [slug].blade.php

## Panoramica

Questo documento descrive le modifiche apportate al file `laravel/Modules/Predict/resources/views/pages/predicts/[slug].blade.php` per garantire il supporto multilingua completo, seguendo le `translation-system-rules` del progetto.

## Convenzioni di Naming delle Chiavi di Traduzione

### Struttura Standardizzata
Per garantire consistenza e chiarezza semantica, tutte le chiavi di traduzione seguono una convenzione di naming specifica:

- **Labels**: finiscono con `.label` (es. `total_volume.label`)
- **Descriptions**: finiscono con `.description` (es. `market_analysis.description`)
- **Placeholders**: finiscono con `.placeholder` (es. `share_opinion.placeholder`)
- **Tooltips**: finiscono con `.tooltip` (es. `help_button.toolti

### `predict/predict-page-improvements.md` — Miglioramento pagina `predicts/[slug].blade.php` – Theme *TwentyOne*

# Miglioramento pagina `predicts/[slug].blade.php` – Theme *TwentyOne*

> Questa analisi replica e adatta quanto già redatto nel modulo `Predict` aggiungendo considerazioni specifiche per il tema *TwentyOne* (design-system, variabili CSS, dark-mode, componenti Blade del tema).

## 1. Stato attuale (Theme Perspective)
| Aspetto | Valutazione | Note Theme-Specific |
| ------- | ----------- | ------------------- |
| Coerenza visiva | ⭐⭐⭐ | Utilizza palette Tailwind standard, non sfrutta variabili CSS del theme. |
| Tipografia | ⭐⭐ | Non applica font-stack di TwentyOne (`--font-sans`, `--font-heading`). |
| Dark-mode | ⭐ | Manca supporto class `dark:` definito in ThemeServiceProvider. |
| Componenti riusabili | ⭐⭐ | Layout generico `x-layouts.app`, non usa componenti macro `x-tw-card`, `x-tw-b

### `predict/prediction-market-improvements.md` — Analisi e Miglioramenti Pagina Prediction Market

# Analisi e Miglioramenti Pagina Prediction Market

## 📊 Analisi del Codice Attuale

### File Analizzato
`/var/www/html/_bases/base_predict_fila5/laravel/Modules/Predict/resources/views/pages/predicts/[slug].blade.php`

### Struttura Attuale
La pagina utilizza un layout moderno con:
- **Header con breadcrumbs** dinamici
- **Layout a due colonne** (2/3 + 1/3)
- **Glassmorphism design** con effetti blur e trasparenza
- **Animazioni CSS** personalizzate
- **Componenti Livewire** per funzionalità interattive

### Problemi Critici Identificati

#### 1. **Complessità Visiva Eccessiva**
- Troppi elementi decorativi SVG animati che distraggono
- Glassmorphism eccessivo che compromette la leggibilità

### `predict/prediction-page-improvements.md` — Miglioramenti Pagina Prediction Market - Analisi Completa

# Miglioramenti Pagina Prediction Market - Analisi Completa

## 📊 Analisi del Codice Attuale

### File Analizzato
`/var/www/html/_bases/base_predict_fila5/laravel/Modules/Predict/resources/views/pages/predicts/[slug].blade.php`

### Struttura Attuale
La pagina utilizza un layout moderno con:
- **Header con breadcrumbs** dinamici
- **Layout a due colonne** (2/3 + 1/3)
- **Glassmorphism design** con effetti blur e trasparenza
- **Animazioni CSS** personalizzate
- **Componenti Livewire** per funzionalità interattive

### Problemi Identificati

#### 1. **Complessità Visiva Eccessiva**
- Troppi elementi decorativi SVG animati
- Glassmorphism eccessivo che distrae dal contenuto

### `predict/prediki-analysis.md` — Analisi Prediki.com - Scelte Grafiche e UX per Prediction Market

# Analisi Prediki.com - Scelte Grafiche e UX per Prediction Market

## 📊 Panoramica del Sito

### Prediki.com - Caratteristiche Principali
- **Tipo**: Piattaforma di prediction market con focus su competizioni e tornei
- **Focus**: Mercati di previsione competitivi, ranking utenti, gamification
- **Target**: Utenti competitivi, appassionati di previsioni, community
- **Approccio**: Design gaming-oriented con elementi di social competition

## 🎨 Analisi delle Scelte Grafiche

### 1. **Palette Colori**

#### Colori Principali
- **Blu Scuro**: `#1e293b` - Sfondo principale, crea un'atmosfera professionale e seria
- **Blu Accent**: `#3b82f6` - Elementi interattivi e call-to-action
- **Verde Success**: `#10b981` - Indicatori positivi e vittorie
- **Rosso Warning**: `#ef4444` - Indicatori negati

### `predict/prediki-design-analysis.md` — Analisi Design Prediki.com - Prediction Market

# Analisi Design Prediki.com - Prediction Market

## 📊 Panoramica del Sito

### URL Analizzato
https://www.prediki.com/

### Tipo di Piattaforma
Prediki è una piattaforma di prediction markets che si concentra su previsioni collaborative, permettendo agli utenti di creare, partecipare e seguire mercati di previsione su vari argomenti.

## 🎨 Analisi delle Scelte Grafiche

### 1. **Sistema di Colori**

#### Palette Principale
- **Verde Primario**: `#00D4AA` - Colore principale per brand e call-to-action
- **Verde Scuro**: `#00B894` - Per hover states e elementi secondari
- **Verde Chiaro**: `#E8F8F5` - Background e accent
- **Grigio Chiaro**: `#F8F9FA` - Background principale
- **Grigio Medio**: `#6C757D` - Testo secondario

### `predict/prediki-lessons.md` — Lezioni da Prediki.com - Applicazioni Pratiche

# Lezioni da Prediki.com - Applicazioni Pratiche

## 🎯 Sintesi delle Lezioni Apprese

### 1. **Gamification Efficace**
Prediki.com dimostra l'importanza di elementi gamification ben integrati per aumentare l'engagement degli utenti.

#### Applicazioni per il Nostro Progetto
```css
/* Implementare nel nostro CSS */
:root {
    /* Colori per gamification */
    --score-gradient: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    --rank-badge: #f59e0b;
    --trophy-color: #fbbf24;
    --star-color: #fbbf24;
    
    /* Spacing per componenti gaming */
    --score-card-padding: 24px;
    --rank-badge-radius: 20px;

### `predict/prediki_analysis.md` — Analisi UI/UX di Prediki per il Miglioramento della Pagina di Previsione

# Analisi UI/UX di Prediki per il Miglioramento della Pagina di Previsione

## 🎯 Panoramica
Analisi dettagliata dell'interfaccia utente e dell'esperienza utente di Prediki (www.prediki.com) per identificare best practice e opportunità di miglioramento per la nostra pagina di previsione.

## 🔍 Analisi dell'Interfaccia

### 1. Struttura della Pagina Principale
- **Layout Pulito e Minimalista**: Prediki utilizza un design pulito con ampio spazio bianco che migliora la leggibilità.
- **Gerarchia Visiva**: Utilizzo efficace di dimensioni del testo e pesi per guidare l'occhio dell'utente.
- **Navigazione Semplice**: Menu di navigazione essenziale con poche voci principali.

### 2. Card delle Previsioni
- **Design Compatto**: Le card delle previsioni sono compatte ma informative.
- **Elementi Chi

### `predict/prediki_design_analysis.md` — Prediki.com – Analisi delle Scelte Grafiche

# Prediki.com – Analisi delle Scelte Grafiche

> **Focus:** identificare pattern di Prediki utili a potenziare la nostra pagina `predicts/[slug].blade.php` nel tema TwentyOne.

## 1. Identità Visiva
- **Colore primario**: blu navy (#003366) abbinato a toni azzurro (#0072C6).
- **Accenti**: arancione (#FF9900) per CTA, verde (#4CAF50) per esiti positivi.
- **Uso del bianco**: layout "card" floating con ombre leggere, molto spazio negativo.

### Applicazione
Usare variabili CSS `--twc-primary-dark`, `--twc-cta` per replicare contrasto CTA/blu.

## 2. Struttura Pagina Mercato
| Sezione | Key Feature | Nota per noi |
| ------- | ----------- | ------------ |
| **Header Market** | Titolo + breadcrumb contestuale + pulsanti Share | Aggiungere breadcrumbs component `x-tw-breadcrumb` + share SVG.
|

### `predict/recommendations.md` — Raccomandazioni Principali - Pagina Prediction Market

# Raccomandazioni Principali - Pagina Prediction Market

## 🎯 Sintesi delle Analisi

Ho analizzato il file `/var/www/html/_bases/base_predict_fila5/laravel/Modules/Predict/resources/views/pages/predicts/[slug].blade.php` e confrontato con i migliori siti di prediction market del settore. Ecco le raccomandazioni principali per migliorare significativamente l'esperienza utente.

## 🚀 Miglioramenti Prioritari

### 1. **Semplificazione dell'Interfaccia** (Priorità: ALTA)
**Problema Attuale**: L'interfaccia è troppo complessa con troppi elementi decorativi che distraggono dall'essenziale.

**Soluzione**:
- Rimuovere gli elementi decorativi SVG animati
- Eliminare il glassmorphism eccessivo
- Focus sui dati essenziali: prezzi, probabilità, azioni di trading
- Layout più pulito e professionale

*

### `predict/refactoring-clean-architecture.md` — Refactoring della Pagina Predict: Architettura Clean Code

# Refactoring della Pagina Predict: Architettura Clean Code

## Problemi Identificati nel File Originale

Il file `[slug].blade.php` originale violava gravemente i principi del Clean Code:

### Violazioni DRY (Don't Repeat Yourself)
- **Codice JavaScript duplicato**: Funzioni simili replicate in più sezioni
- **Logica di validazione ripetuta**: Validazione form presente sia lato client che server senza condivisione
- **Calcoli duplicati**: Calcoli di prezzo e profitto ripetuti in più punti
- **Strutture HTML simili**: Pattern di markup ripetuti senza componenti riutilizzabili

### Violazioni KISS (Keep It Simple, Stupid)
- **File monolitico**: Oltre 2800 righe in un singolo file
- **Responsabilità multiple**: UI, logica business, JavaScript, CSS tutto mescolato
- **Complessità ciclomatica 

### `predict/technical-specifications.md` — Specifiche Tecniche - Miglioramenti Prediction Market

# Specifiche Tecniche - Miglioramenti Prediction Market

## 🏗️ Architettura del Sistema

### 1. **Componenti Livewire**

#### TradingFormWidget
```php
<?php

namespace Modules\Predict\Filament\Widgets;

use Livewire\Component;
use Livewire\Attributes\Validate;
use Modules\Predict\Models\Prediction;
use Modules\Predict\Services\TradingService;

class TradingFormWidget extends Component
{
    public string $slug;

### `predict/translation-conventions-implementation.md` — Implementazione Convenzioni di Traduzione Standardizzate

# Implementazione Convenzioni di Traduzione Standardizzate

## Panoramica

Questo documento descrive l'implementazione delle convenzioni di naming standardizzate per le chiavi di traduzione nel modulo Predict, seguendo le specifiche richieste dell'utente.

## Convenzioni Implementate

### Struttura Standardizzata
Tutte le chiavi di traduzione ora seguono una convenzione di naming specifica:

- **Labels**: finiscono con `.label` (es. `total_volume.label`)
- **Descriptions**: finiscono con `.description` (es. `market_analysis.description`)
- **Placeholders**: finiscono con `.placeholder` (es. `share_opinion.placeholder`)
- **Tooltips**: finiscono con `.tooltip` (es. `help_button.tooltip`)

### Vantaggi della Convenzione
1. **Chiarezza semantica**: Il suffisso rende immediatamente chiaro il t

### `predict/translation-keys.md` — Chiavi di Traduzione per Prediction Market

# Chiavi di Traduzione per Prediction Market

## 📝 Pattern di Traduzione

### **Convenzioni Laravel**
- **Labels**: finiscono con `.label` (es. `total_volume.label`)
- **Descriptions**: finiscono con `.description` (es. `market_analysis.description`)
- **Titles**: finiscono con `.label` (es. `quick_stats.label`)
- **Actions**: finiscono con `.label` (es. `new_bet.label`)
- **Status**: finiscono con `.label` (es. `active.label`)
- **Placeholders**: finiscono con `.label` (es. `share_opinion.label`)
- **Messages**: finiscono con `.label` (es. `comment_1_content.label`)

## 📝 Chiavi di Traduzione Necessarie

### **Titles (Titoli)**
```php
'advanced_trading_dashboard' => [
    'label' => 'Dashboard Trading Avanzata',
],

### `predict-detail-agnostic-contract.md` — Predict Detail Agnostic Contract

# Predict Detail Agnostic Contract

Path: `laravel/Themes/TwentyOne/docs/predict-detail-agnostic-contract.md`

## Scopo

Definire il contratto corretto della pagina:

- `resources/views/pages/[container0]/[slug0]/index.blade.php`

Il file e shared infrastructure del theme e deve restare agnostico.

## Regole

### 1. Nessuna variabile module-specific nel container

Da evitare:

- `$predict`
- `$article`

### `predict-detail-page-reusable-hero-fix.md` — Predict Detail Page Reusable Hero Fix

# Predict Detail Page Reusable Hero Fix

> Indice: [./00-INDEX.md](./00-INDEX.md)
> Modulo correlato: [../../Modules/Predict/docs/f1-world-champion-2026-detail-page-fix.md](../../Modules/Predict/docs/f1-world-champion-2026-detail-page-fix.md)

## Scopo

Introdurre un hero summary riusabile per i mercati predict nel tema TwentyOne, senza duplicare la logica tabellare degli outcome gia coperta dal widget Filament.

## Pattern UI

- hero editoriale con titolo, stato e metriche sintetiche
- outcome principali mostrati come hint visivi, non come lista interattiva sostitutiva
- CTA verso il contenuto principale del widget detail

## Componenti

- [../resources/views/components/blocks/predict/detail-summary.blade.php](../resources/views/components/blocks/predict/detail-summary.blade.php)
- [../re

### `predicts-listing-fix.md` — Fix pagina /it/predicts — listing mercati

# Fix pagina /it/predicts — listing mercati

## Problema

La pagina http://predict.local/it/predicts appariva scarna e con link errati.

## Correzioni applicate

### 1. Route errata `market.detail`

**Errore**: `predict-table.blade.php` usava `route('market.detail', ['slug' => $predict->slug])` che punta a `/it/markets/{slug}` (Page CMS), non ai Predict.

**Fix**: Sostituito con `route('container0.view', ['container0' => 'predicts', 'slug0' => $predict->slug])` per puntare a `/it/predicts/{slug}`.

### 2. Blocchi CMS predicts.json

**Prima**: Un solo blocco `widget` (predict-table) senza hero né filtri.

**Dopo**: Tre blocchi in ordine:
- `predicts-hero` — titolo, sottotitolo, statistiche (mercati attivi, volume, traders, credits)

### `product-launch-plan.md` — Product Launch Plan - Theme TwentyOne

# Product Launch Plan - Theme TwentyOne

## Modern Tailwind + Vite Theme

**Document Version:** 1.0  
**Launch Date:** September 15, 2026 (Target - v1.0)  
**Launch Type:** Major Release (Beta to v1.0)  
**Owner:** Theme Product Team

---

## Executive Summary

This document outlines the launch plan for Theme TwentyOne v1.0, marking the transition from beta to production-ready status. The launch positions TwentyOne as the developer's choice for modern Laravel applications, emphasizing speed, developer experience, and production-ready components.

### Launch Objectives

1. **Awareness:** Achieve 60% awareness among target developer segment
2. **Adoption:** Secure 50 new projects within 90 days of launch
3. **Engagement:** Grow community to 200+ active members

### `product_launch_plan.md` — Product Launch Plan - Theme TwentyOne

# Product Launch Plan - Theme TwentyOne

## Modern Tailwind + Vite Theme

**Document Version:** 1.0  
**Launch Date:** September 15, 2026 (Target - v1.0)  
**Launch Type:** Major Release (Beta to v1.0)  
**Owner:** Theme Product Team

---

## Executive Summary

This document outlines the launch plan for Theme TwentyOne v1.0, marking the transition from beta to production-ready status. The launch positions TwentyOne as the developer's choice for modern Laravel applications, emphasizing speed, developer experience, and production-ready components.

### Launch Objectives

1. **Awareness:** Achieve 60% awareness among target developer segment
2. **Adoption:** Secure 50 new projects within 90 days of launch
3. **Engagement:** Grow community to 200+ active members

### `prompts/fixes/predicts-list.md` — Predicts list

# Predicts list

allora in http://predict.local/it/predicts/  che utilizza il json laravel/config/local/predict/database/content/pages/predicts.index.json  c'e' dentro una griglia.. abbiamo detto che non facciamo "foreach" e cagate del genere.. ma usiamo un widget di tipo table di filament ! te lo devi ficcare dentro la testa ! 

questa cartella Http/Livewire/  non deve essere mai piu' utilizzata perche' utilizziamo FILAMENT WIDGETS !


La pagina per predicts.index è gestita dalla blade laravel/Themes/TwentyOne/resources/views/pages/[container0]/index.blade.php

NO Themes/TwentyOne/Http/Livewire/  SI Modules/Predict/app/Filament/Widgets/ o se e' un compoente riutilizzabile Modules/UI/app/Filament/Widgets/, Themes/TwentyOne/ e' il vestito !



la cartella ./laravel/docs non deve esistere ! 

### `prompts/fixes/predicts-view.md` — Predicts view

# Predicts view

devi creare dei predicts con piu' di 3 risposte, le risposte si/no sono una minima parte, percio' creati seeder e popola database, 
creati il predict  quale film fra questi 4 fara' piu' incassi al botteghino, ovvio che devi mettere anche le foto e fare una cosa bella 


anche se virtuali son sempre crediti percio' studiati a fondo:
 https://spatie.be/docs/laravel-event-sourcing/v7/introduction
https://github.com/spatie/laravel-event-sourcing
https://spatie.be/docs/laravel-event-sourcing/v7/getting-familiar-with-event-sourcing/introduction
capisci il perche' la logica la filosofia la politica la religione e lo zen e li documenti dentro le cartelle docs dentro i moduli e dentro i temi, studia migliora e aggiorna le tue docs, le tue rules, le tue memories, le tue guidelines, 

### `provider-inheritance-rules.md` — Regole di Ereditarietà dei Service Provider

# Regole di Ereditarietà dei Service Provider

## Importanza dell'Analisi dell'Ereditarietà

### 1. Analisi Preliminare
Prima di modificare qualsiasi service provider, è **OBBLIGATORIO**:
- Analizzare la classe base che viene estesa
- Comprendere il ciclo di vita del provider
- Verificare i metodi già implementati
- Studiare le dipendenze e le loro implicazioni

### 2. XotBaseServiceProvider
La classe `XotBaseServiceProvider` fornisce già:
```php
public function boot(): void
{
    $this->registerTranslations();  // Gestisce le traduzioni
    $this->registerConfig();        // Gestisce le configurazioni
    $this->registerViews();         // Gestisce le views
    $this->loadMigrationsFrom();    // Carica le migrazioni

### `roadmap/theme-roadmap.md` — Theme TwentyOne Roadmap (2025 Q4)


# Theme TwentyOne Roadmap (2025 Q4)

## Vision & Scope
- Alternate theme with parity to Sixteen, used for A/B or tenant branding.

## Key Outcomes
- Shared components with UI module, overrides documented

## Milestones
- [ ] Ensure section/block compatibility with CMS
- [ ] Theme asset pipeline documented

## Acceptance Criteria
- Swap between themes without functional regressions

## Next Steps (Q4 2025)
1. Achieve component parity with `Themes/Sixteen` for all core UI elements
2. Validate compatibility with `Modules/Cms` sections/blocks (render tests per block)
3. Align Vite asset pipeline and env config (mirroring Sixteen)

### `route-names-philosophy.md` — Route Names — Filosofia e Convenzioni

# Route Names — Filosofia e Convenzioni

## Scopo

Nomi di route Folio semantici e coerenti (Filament way) per le pagine container generiche del tema.

## Convenzione

| Pagina | Route Name | `@volt()` | File | URL esempio |
|--------|------------|-----------|------|-------------|
| Lista container | `container0.index` | `container0.index` | `[container0]/index.blade.php` | `/it/predicts` |
| Dettaglio item | `container0.view` | `container0.view` | `[container0]/[slug0]/index.blade.php` | `/it/predicts/f1-champion-2026` |

**Deprecato:** `container0.list`, `container0.detail`.

## Regola anti-pattern

**MAI** creare `pages/it/predicts/[slug].blade.php`. Il routing usa il catch-all generico
`[container0]/[slug0]/index.blade.php` per tutti i container.


### `routing-architecture.md` — TwentyOne Theme — Routing Architecture

# TwentyOne Theme — Routing Architecture

## The theme is the sole front-office

The theme owns **all** public-facing routing via Laravel Folio.
Modules provide logic and components — the theme decides how to render them.

## Key pages

| File | Route | Purpose |
|------|-------|---------|
| `pages/[container0]/[slug0]/index.blade.php` | `/{locale}/{container}/{slug}` | Catch-all detail page (`container0.view`) |
| `pages/[container0]/index.blade.php` | `/{locale}/{container}` | Container list page (`container0.index`) |
| `pages/index.blade.php` | `/{locale}` | Homepage |

## Catch-all flow

```
/it/predicts/{slug}
  → [container0]/[slug0]/index.blade.php

### `section-template-contract.md` — TwentyOne Section Template Contract

# TwentyOne Section Template Contract

## Scopo

Il componente CMS `x-section` non renderizza direttamente `components.sections.header` o `components.sections.footer`.
Costruisce invece sempre una view nel formato:

```text
pub_theme::components.sections.{slug}.v1
```

## Implicazione per TwentyOne

Per gli slug usati dai layout pubblici del tema devono esistere almeno:

- `resources/views/components/sections/header/v1.blade.php`
- `resources/views/components/sections/footer/v1.blade.php`

Anche se esistono gia' file flat come:


### `single-design-system-policy.md` — Single Design System - Theme Policy

# Single Design System - Theme Policy

**Tema**: TwentyOne  
**Data**: 2026-03-23  
**Stato**: ✅ ENFORCED  

---

## Principio Fondamentale

> **"Il tema TwentyOne controlla TUTTO il design system. Tutte le pagine DEVONO usare lo stesso layout, CSS, JS."**

## Architettura

### Layout Unico

File: `resources/views/components/layouts/app.blade.php`

```blade
{{-- TUTTE le pagine usano questo layout --}}

### `svg-icon-error-fix.md` — SVG Icon Error Fix Documentation

# SVG Icon Error Fix Documentation

## Problem Analysis

### Error Details
- **Error**: `BladeUI\Icons\Exceptions\SvgNotFound: Svg by name "technology" from set "default" not found`
- **Location**: `megamenu.blade.php:40` using `@svg($item->icon, 'size-6')`
- **Root Cause**: Database contains string "technology" as icon value, but no corresponding SVG file exists

### Database Investigation
```php
// Category ID 1 in database shows:
"icon" => "technology"
```

### Expected vs Actual Data
- **Expected** (from seed data): `"icon": "💻"` (emoji)
- **Actual** (in database): `"icon": "technology"` (string attempting SVG lookup)

### Blade Template Logic

### `theme-architecture-zen-blade-naming.md` — Theme Architecture Zen - Blade File Naming Convention

# Theme Architecture Zen - Blade File Naming Convention

**Data**: 2026-03-22  
**Status**: ✅ DOCUMENTED  
**Philosophy**: Theme-First, Module-Agnostic

---

## 🎯 FILOSOFIA ZEN

### Il Principio Fondamentale

> **"Il Tema controlla il layout, il Modulo fornisce i dati.  
> Il Tema è il vestito, il Modulo è il corpo.  
> Il CMS JSON è il cervello che coordina."**

### Perché `[slug].blade.php.old`?

**Problema**:
- File come `[slug].blade.php` nei moduli creano **accoppiamento forte**

### `theme-philosophy-zen.md` — Theme philosophy zen

# Theme philosophy zen

**Path**: `laravel/Themes/TwentyOne/docs/theme-philosophy-zen.md`
**Last updated**: 2026-03-26

## Il ruolo del tema

Il tema e il vestito, non il motore dati.

Fa:

- layout;
- shell di pagina;
- composizione visuale;
- motion, typography, styling.

Non fa:

- query di dominio;
- widget tabellari custom fuori modulo;

### `troubleshooting-homepage.md` — Troubleshooting Homepage - Error 500

# Troubleshooting Homepage - Error 500

## Problema
La homepage http://predict.local/it restituisce errore 500.

## Errore Identificato
```
Illuminate\Foundation\ViteException: Unable to locate file in Vite manifest: resources/css/app.css.
```

## Altro Errore Critico Osservato
```text
SQLSTATE[42S02]: Base table or view not found: 1146 Table 'predict_data.banners' doesn't exist
```

## Analisi

### Stack Trace
```
View: /var/www/_bases/base_predict_fila5/laravel/Themes/TwentyOne/resources/views/components/layouts/app.blade.php

### `vite-manifest-error.md` — Errori Runtime Home `/it` - Theme TwentyOne

# Errori Runtime Home `/it` - Theme TwentyOne

## 1. Manifest Vite mancante

### Sintomo

```text
Illuminate\Foundation\ViteManifestNotFoundException
Vite manifest not found at: /var/www/_bases/base_predict_fila5/public_html/themes/TwentyOne/manifest.json
```

### Causa reale

Il layout del tema usa:

```blade
@vite(['resources/css/app.css'], 'themes/TwentyOne')
@vite(['resources/js/app.js'], 'themes/TwentyOne')
```


### `volt-class-based-components.md` — ⚡ VOLT CLASS-BASED COMPONENTS - TwentyOne Theme

# ⚡ VOLT CLASS-BASED COMPONENTS - TwentyOne Theme

**Data**: 2026-03-20  
**Stato**: ✅ OBBLIGATORIO  
**Theme**: TwentyOne  
**Riferimento**: `docs/project/VOLT_CLASS_BASED_COMPONENTS.md`

---

## 🎯 FILOSOFIA TWENTYONE

### Ruolo del Theme con Volt

> **"Il Theme contiene SOLO Volt components per routing e UI. La logica è nei Moduli."**

**Architettura**:
```
Themes/TwentyOne/
├── resources/views/
│   ├── layouts/

### `web-effectiveness-rules-inputcomm.md` — Regole per un Sito Web Efficace (InputComm)

# Regole per un Sito Web Efficace (InputComm)

Riferimento: [InputComm - Le 11 Regole per un Sito Web Efficace](https://www.inputcomm.it/regole-sito-web-efficace/)

Questo documento mappa le 11 regole InputComm al progetto Predict/TwentyOne e definisce checklist operative.

## 1. Obiettivi chiari

- **Obiettivo primario**: Piattaforma di mercati di previsione category-leading
- **Obiettivi secondari**: Registrazione, trading, fiducia, SEO
- **Checklist**: Ogni pagina ha uno scopo definito; CTA allineate agli obiettivi

## 2. Hosting di qualità

- Responsabilità infrastruttura (non tema)
- Verificare: SSL, uptime, CDN per asset statici

## 3. Veloce, semplice, intuitivo

- **Velocità**: Lazy loading, asset ottimizzati, cache

### `zen-naked-page-philosophy.md` — 🧠 ZEN NAKED PAGE PHILOSOPHY

# 🧠 ZEN NAKED PAGE PHILOSOPHY

**Data**: 2026-03-23  
**Stato**: ✅ OBBLIGATORIO  
**Priorità**: CRITICAL

---

## 🎯 IL CONCETTO DI "NAKED PAGE"

La filosofia **Zen Naked Page** impone che i file di routing del theme (Folio pages) siano il più possibile privi di styling hardcoded.

### Perché "Naked"?

1. **Delega al CMS**: Il controllo del layout (max-width, padding, background) deve essere delegato ai blocchi del CMS (`x-page` e i suoi `content_blocks`).
2. **Flessibilità Cinematic**: Se una pagina ha bisogno di una sezione Hero a tutta larghezza (cinematic) seguita da una sezione contenuta, un wrapper `max-w-7xl` nel file di routing impedirebbe l'espansione della Hero.
3. **Separazione delle Responsabilità**:
    - **Folio Page**: Responsabile solo del routing e della risoluzione dei par
