---
title: "Overflow history (ceiling 100)"
type: digest
status: active
qmd: "digest ceiling 100 overflow-history"
---

# Overflow history (ceiling 100)

Overflow force-cap: 53 file oltre target 100.

### `architecture.md` — UI Module - Architecture Guide (2025)


# UI Module - Architecture Guide (2025)

> **
> **PHPStan Level:** 10
> **Status:** Shared UI Components & Filament Customizations

## Table of Contents

1. [Module Overview](#module-overview)
2. [Key Components](#key-components)
3. [Architecture](#architecture)
4. [Integration Guide](#integration-guide)
5. [Code Quality](#code-quality)

---

## Module Overview

### Primary Purpose

### `blocks-and-cms.md` — Blocchi e integrazione con Cms


# Blocchi e integrazione con Cms

UI definisce *come si compone* una pagina da blocchi; il contenuto e la localizzazione vivono in Cms (dipendenza
**opzionale**, vedi [ADR 0004](adr/0004-optional-cms-delegation-for-block-data.md) e
[ADR 0005](adr/0005-ui-blocks-use-cms-localization.md)).

## Definizione dei blocchi

`app/Filament/Blocks/` contiene 14 blocchi per il Builder di Filament: `Category`, `Contact`, `Heading`, `Hero`, `Image`,
`ImageSpatie`, `ImagesGallery`, `Navigation`, `Page`, `Paragraph`, `Post`, `Slider`, `Title`, `VideoSpatie`.
Due stili coesistono: classi che estendono `XotBaseBlock` (`Category`, `Contact`, `Navigation`, `Page`, `Post`) e
fabbriche statiche `Nome::make(string $name = '...', string $context = 'form'): Block`. Gli upload dei blocchi:
[media-upload.md](media-

### `bmad/audit.md` — Audit BMAD — UI


# Audit BMAD — UI

SSoT dettagliata: [audits/ui-audit.md](./audits/ui-audit.md) · scopo: [purpose.md](../wiki/topics/purpose.md)

**In una frase:** UI è il vocabolario visivo condiviso (componenti, widget, colonne, layout tabella): fa sì che la stessa cosa abbia lo stesso aspetto e lo stesso comportamento in tutti i moduli che lo consumano.

## Inventario misurato (2026-11-16)

| Voce | N |
|---|---:|
| PHP `app/` | 133 |
| Test PHP | 87 |
| Models | 4 |
| Policy (`return true`) | 1 (2) |
| Resource | 0 |
| Widget | 12 |
| Actions | 6 in `app/Actions/*.php` (11 file PHP con `Action` nel percorso) |
| Services | 5 |
| Migration | 3 |

### `bmad/audits/ui-audit.md` — Audit approfondito — UI


# Audit approfondito — UI

## Scopo (il perché)

UI è il **vocabolario visivo condiviso**: la stessa cosa ha lo stesso aspetto e comportamento
in tutti i moduli (colonne, widget, layout tabella, blocchi, icone). Non ha dominio HR e non
ha Resource proprie: è una libreria consumata da Xot, User, Incentivi, Indennita*
([purpose.md](../../wiki/purpose.md)). Il rischio qui è la **deriva**: componenti demo, dati finti e
stringhe letterali che si propagano a tutti i consumatori.

## Metodo

Source-first, 2026-11-16: `find`/`grep` su `app/`, `tests/`, `database/`; lettura di
`Filament/Pages/Dashboard.php`, `Models/Policies/UiBasePolicy.php`, `Filament/Components/Schema/PersonForm.php`,
`Services/*`, 3 test di modello; PHPStan sul solo modulo. Nessuna UI inventata, nessun DB toccato.

## Inventar

### `bmad/brainstorming.md` — UI — Brainstorming

title: "UI - Brainstorming"
type: note
tags: [bmad, ui, brainstorming, decisioni]
created: 2026-09-28
bmad_status: active
qmd: "UI brainstorming duplicazioni trait enum Map fallback dati config decisioni aperte"
module: UI
related:
  - ./brainstorming/module-opportunities.md
  - ./architecture.md
  - ./architecture/module-boundary.md
  - ./epics/epic-1-design-system-components.md
  - ./stories/STORY-UI-TABLE-LAYOUT-ENUM-TRANSLATIONS.md
---

# UI — Brainstorming
scope: ui-docs
updated: 2026-10-07
---


### `bmad/decision-log.md` — Decision log — UI


# Decision log — UI

## Audit source-first 2026-11-16

Decisioni proposte dall'audit. Formato: ADR breve (stato, impatto, decisione, perché, evidenza).

### ADR-UI-01 — Dashboard UI senza dati finti

- **Data:** 2026-11-16
- **Stato:** PROPOSTA (da approvare dal titolare del modulo; nessun codice cambiato dall'audit)
- **Impatto:** Medio
- **Decisione:** La dashboard del pannello `ui::admin` mostra solo widget reali; `TestWidget`/`TestChartWidget` passano a `tests/Fixtures`.
- **Perché:** Un admin non deve leggere metriche inventate; UI è il vocabolario condiviso, non una vetrina.
- **Evidenza:** [audits/ui-audit.md](./audits/ui-audit.md)

### ADR-UI-02 — Nessun test per modelli inesistenti

- **Data:** 2026-11-16
- **Stato:** PROPOSTA (da approvare dal titolare del modulo; nessun codice 

### `bmad/epics.md` — Epic e story — UI


# Epic e story — UI

Scopo del modulo: vocabolario visivo condiviso (componenti, widget, colonne, layout tabella) consumato da tutti i moduli ([purpose.md](../wiki/purpose.md)).

## Epic da audit 2026-11-16

Ogni story nasce da un finding di [audits/ui-audit.md](./audits/ui-audit.md); prima del fix:
lock (`bashscripts/lock/lock.sh`), Pest rosso, PHPStan max, poi `unlock.sh`. Nessun `migrate:fresh`, solo migrate additivo.

### Epic UI-A — Rimuovere demo e dati finti (P1)

| Story (da creare) | Cosa | Criterio di accettazione |
|---|---|---|
| `ui-dashboard-real-widgets` | Dashboard con soli widget reali o vuota | nessun valore letterale in `Dashboard.php`; `TestWidget` solo in tests |
| `ui-remove-phantom-model-tests` | Eliminare Asset/Component/ThemeModelTest | 0 `@phpstan-ignore` in `tes

### `bmad/stories/0020-schema-org-reusable-components.story.md` — Story: componenti riutilizzabili schema.org

# Story: componenti riutilizzabili schema.org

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


### `bmad/stories/cluster3-phpstan-swarm.story.md` — UI — swarm cluster3 PHPStan 2026-10-06


# UI — swarm cluster3 PHPStan 2026-10-06

## Scopo modulo

UI = componenti Blade, View Component, Action di rendering, layout e asset
condivisi dei pannelli Filament. Nessuna logica di dominio: solo presentazione.

## Errori rilevati

0 errori introdotti da questo agente. Nessun fix applicato (vedi skip).

## Verifiche eseguite

- `php -l` su tutti i file PHP del modulo: verde.
- Story `1.4-phpstan-ui-fixes` (kilo, 2026-10-01): premessa superata.
  `Modules\Ptv\Enums\WorkerType` esiste, ma il modulo UI non lo referenzia
  piu: 0 occorrenze di `Modules\Ptv` in `app/` e `tests/`, sostituito dalla
  fixture locale `tests/Fixtures/UiGroupColumnTypeEnum.php`.
- `UiPhpstanTraitProbes.php` cancellato da peer (cleanup probe, unstaged):

### `bmad/stories/continuazione-domani.md` — UI — Continuazione Domani


# UI — Continuazione Domani

## Stato verificato ora (sessione 2026-09-22, post cleanup marker root)

- Commit recenti reali: `fdda5618` (rimossi `ARCHITECTURE.md`/`PHILOSOPHY.md`/`TESTING.md` root con marker irrisolti) e `e6bb00a1` (risolti marker in `.github/contributing.md` e `README.md` root, corretto `.gitignore` graphify-out) — verificato: `README.md` root ora **0 marker**.
- Story `docs/bmad/stories/root-hygiene-conflict-markers.story.md` (status `review`) copre esattamente questi due commit — lavoro fatto, manca solo il flip a `done`.
- **Il modulo e' scritto in questo momento da un daemon auto-commit concorrente** (commit `.`, autore `marco76tv`/`Marco Xot`): durante *questa stessa sessione* e' arrivato un nuovo commit `c6a14359` (`.`) che ha committato i due file BMAD boilerplat

### `bmad/stories/filament-layout-directives.story.md` — Direttive Filament nel layout UI


# Direttive Filament nel layout UI

## Contesto

In alcuni progetti del portfolio (es. PTVX, solo pannello) il modulo `Cms` **non** è
presente e non va introdotto: i percorsi `Modules/Cms/resources/views/components/head.blade.php`
e `foot.blade.php` lì non esistono. Il contratto Filament 5 si impara dai progetti front office
che hanno `Cms` (`head`/`foot`) e si applica ai layout **reali** del progetto: `UI` e `User`.

Fonte: [Configuring your layout](https://filamentphp.com/docs/5.x/introduction/installation#configuring-your-layout).

## Regola funzionale

Nei layout Blade che ospitano componenti Filament/Livewire (stessi obblighi di
`cms::head` / `cms::foot` altrove):

1. `@filamentStyles` in `<head>` (prima del CSS Vite del tema/app).
2. `@livewire('notifications')` a fine body **senza*

### `bmad/stories/git-status-fleet-merge-markers-ui.story.md` — git-status-fleet-merge-markers-ui


# git-status-fleet-merge-markers-ui

Bonifica dei marker di merge conflict committati da "laraxot" nel modulo `laravel/Modules/UI`
(``legacy/filament-components-usage.md`, `roadmap/roadmap.md`, `conflitti_merge_risolti.md`,


`legacy/filament-components-usage.md`, `roadmap/roadmap.md`, `conflitti_merge_risolti.md`,
`_archive/conflitti_merge_risolti.md`, `_archive/filament_components_usage.md`.

### Esito verifica

- `grep -rn '^<<<<<<<\|^=======$\|^>>>>>>>\|^|||||||'` su `laravel/Modules/UI` → **0 hit**.
- File con menzioni `<<<<<<<` in prosa/backtick (story/doc sui marker): lasciati intatti.
- `PHILOSOPHY.md` (1311 righe, doc diverso e più ricco di `philosophy.md`) **mantenuto**:
  contenuto distinto, non un duplicato — solo naming non conforme (segnalato).
- Debris `ours+theirs` residui

### `bmad/stories/ui-guest-header-ux.story.md` — Obiettivo funzionale


## Obiettivo funzionale

Le pagine pubbliche devono essere navigabili senza sessione autenticata. Il
header non deve leggere dati utente o mostrare link protetti ai guest; deve
offrire CTA chiare per Login e Register.

## Correzioni

- `header.blade.php`: navigazione protetta solo per utenti autenticati;
  dropdown profilo solo sotto `@auth`; CTA guest Login/Register; attributi
  ARIA sul menu e sul toggle.
- Homepage Four: usa il layout guest invece del layout app autenticato.

## Verifica

- `php artisan view:cache`: OK.
- `GET /it`: HTTP 200 senza `Attempt to read property`.
- Regola second brain applicata: layout guest per pagine pubbliche, app per
  pagine autenticate.

### `bugfix-icons-missing.md` — bugfix-icons-missing


See canonical documentation: ../../../Themes/docs/shared-components/bugfix-icons-missing.md

### `bugfix-table-layout-action.md` — Bug Fix: TableLayoutToggleTableAction Access Level Error - 27 Gennaio 2025


# Bug Fix: TableLayoutToggleTableAction Access Level Error - 27 Gennaio 2025

## Problema Identificato

**Errore**: `Symfony\Component\ErrorHandler\Error\FatalError - Internal Server Error`
**Messaggio**: `Access level to Modules\UI\Filament\Actions\Table\TableLayoutToggleTableAction::getCurrentLayout() must be public (as in class Modules\UI\Filament\Actions\Table\HasTableLayout)`

## Causa Radice

La classe `TableLayoutToggleTableAction` aveva due problemi principali:

1. **Import del trait sbagliato**: Stava importando `Modules\UI\Traits\TableLayoutTrait` invece di `Modules\UI\Filament\Actions\Table\TableLayoutTrait`
2. **Classe base errata**: Estendeva `Filament\Actions\Action` invece di `Filament\Tables\Actions\Action`

## Soluzioni Implementate

### 1. Correzione Import Trait

**Prim

### `consolidation-plan.md` — Piano Consolidamento Documentazione - Modulo UI


# Piano Consolidamento Documentazione - Modulo UI

## Obiettivo

Consolidare la documentazione rimuovendo duplicati e file obsoleti, mantenendo una sola fonte di verità per ogni argomento.

## Regole di Consolidamento

1. **Convenzione naming**: Usare sempre trattini (`-`) invece di underscore (`_`)
2. **Nomi file**: Maiuscole solo per `README.md`, tutto il resto minuscolo
3. **Date nei nomi**: Rimuovere date dai nomi file (spostare in archive se necessario)
4. **Versione da mantenere**: Mantenere sempre la versione più completa e aggiornata

## File Duplicati da Consolidare

### 1. Advanced Form Components
- ❌ `advanced_form_components.md` → Eliminare
- ✅ `advanced-form-components.md` → Mantenere


### `consolidation-script.md` — Script Consolidamento Documentazione UI


# Script Consolidamento Documentazione UI

## File Vuoti da Eliminare

Questi file sono vuoti (0 bytes) e possono essere eliminati:

```bash
cd laravel/Modules/UI/docs

# File vuoti con underscore
rm -f advanced_form_components.md
rm -f blade_data_handling.md
rm -f naming_conventions.md
rm -f phpstan_fixes.md
```

## File Duplicati da Eliminare

Questi file hanno versioni con trattini che devono essere mantenute:

### `copilot-redundancy-audit.md` — copilot-redundancy-audit


Copilot Redundancy Audit — 2026-05-25

Sintesi
- Componenti UI e snippet CSS/Blade ripetuti tra temi e moduli; duplicazioni possono essere DRYed in pattern library.

Raccomandazioni
- Estrarre componenti riutilizzabili e documentarli nella theme/module shared library.
- Aggiornare "second brain" indicando dove trovare il componente canonico e come usarlo.

Autore: Copilot CLI

### `dry-kiss-analysis.md` — DRY & KISS Analysis - Modulo UI


# DRY & KISS Analysis - Modulo UI

**Data:** 15 Ottobre 2025  
**DRY Score:** 🥇 **99%** - CAMPIONE!  
**KISS Score:** 🥇 **98%** - CAMPIONE!

## 🏆 Hall of Fame

### BaseModel PERFETTO
```php
abstract class BaseModel extends XotBaseModel
{
    // COMPLETAMENTE VUOTO!
    // Tutto ereditato da XotBaseModel
}
```

**Righe:** 4 (solo dichiarazione classe)  
**DRY Level:** 🥇 **99% - IL MIGLIORE!**  

### `form-components.md` — Componenti form


# Componenti form

Codice: `app/Filament/Forms/Components/` (21 classi + `Field/QrReader`), view in
`resources/views/filament/forms/components/`. Stessa regola delle colonne: si estende lo specchio `XotBase*`, mai
`Filament\*` ([conventions.md](conventions.md)). Gemelli lista: [table-columns.md](table-columns.md) e
[form-column-parity.md](form-column-parity.md).

## Catalogo

| Classe | Base | Note |
|---|---|---|
| `EnumSelect` | `XotBaseSelect` | select di enum PHP backed: `->enum(Class::class)`, `icons()`, `htmlLabels()`, `placeholderWhenNoSelection()`; `native(false)` (Tom Select) |
| `SelectState` | `XotBaseSelect` | opzioni dagli stati del modello (`getStatesFor()`, `getDefaultStateFor()`), per `spatie/laravel-model-states` |
| `YearSelect` | `XotBaseSelect` | anni da `past()`/`futu

### `icons-and-svg.md` — Icone e SVG


# Icone e SVG

## Regola: mai SVG inline nelle Blade

Un SVG ripetuto in una view e' manutenzione moltiplicata e nessun tema. Si crea il file `.svg` e si richiama con il
componente icone:

```blade
<x-filament::icon icon="ui-google" class="w-5 h-5" />
@svg('ui-brands.github', 'w-5 h-5')
```

- sorgenti: `resources/svg/` del modulo che possiede l'icona (UI: **83 SVG** alla radice piu' `brands/` (31),
  `avatars/` (4 SVG), `flags/` (258 bandiere, nome = codice ISO) e `files/`);
- prefisso del set = alias minuscolo del modulo (`ui`); la registrazione e' automatica
  (`XotBaseServiceProvider::registerBladeIcons()` aggiunge `resources/svg` a Blade Icons): niente provider
  personalizzati, niente `FilamentAsset`, niente `Blade::anonymousComponentPath()`;
- sottocartelle: il separatore e' il pun

### `media-upload.md` — Upload file


# Upload file

## Scelta: Spatie Media Library per i file di dominio

Il modulo preferisce `SpatieMediaLibraryFileUpload` (conversioni, collection, dischi, ownership via `HasMedia`) al
`FileUpload` di Filament che salva un path in una colonna. Stato osservato nel codice (2026-11-25):

| Blocco / componente | Upload usato |
|---|---|
| `Blocks\ImageSpatie`, `Blocks\VideoSpatie`, `Blocks\ImagesGallery` | `SpatieMediaLibraryFileUpload` |
| `Blocks\Image`, `Blocks\Hero` (`background`), `Blocks\Post` | `FileUpload` standard (non ancora migrati) |
| `Filament\Components\SpatieDocumentUpload` | helper statico sopra Spatie, vedi sotto |

I modelli base di User (`BaseUser`, `BaseProfile`, `BaseTenant`) usano gia' `InteractsWithMedia`: migrare un campo non richiede di toccare il modello, solo di di

### `merge-conflict-markers-committed.md` — Marker di merge committati nel modulo UI


# Marker di merge committati nel modulo UI

> `phpstan analyse Modules` si fermava a **6 errori `phpstan.parse`** senza analizzare
> nulla: `Syntax error, unexpected T_SL`. `T_SL` è l'operatore `<<`, cioè l'inizio di
> `<<<<<<< HEAD`. Nove file del modulo `UI` erano stati committati con i marker di
> conflitto dentro.
## Come si riconosce
Un errore `phpstan.parse` **non è ignorabile** e blocca il resto dell'analisi. Se il
messaggio cita `T_SL` o `unexpected EOF`, cerca i marker prima di qualsiasi altra ipotesi:
```bash
cd laravel && git grep -ln '^<<<<<<< ' -- 'Modules/**/*.php'
```
## I nove file e il criterio applicato
| File | Le due varianti | Criterio |
|---|---|---|
| `Blocks/Navigation.php`, `Blocks/Page.php`, `Blocks/Slider.php` | `getFormSchema` vs `getFormSchemaOld` | **`getForm

### `phpstan-corrections.md` — PHPStan Corrections - Gennaio 2025


# PHPStan Corrections - Gennaio 2025

## Riepilogo

Correzioni sistematiche degli errori PHPStan livello 10 per migliorare la qualità del codice e la conformità architetturale.

## Correzioni Implementate

### 1. Componenti View - Proprietà Mancanti

#### Problema
I componenti View accedevano a proprietà non dichiarate nel costruttore, causando errori PHPStan `property.notFound`.

#### Soluzione
Aggiunte proprietà pubbliche nel costruttore per tutti i componenti View:

- **`Render/Blocks`**: Già corretto con proprietà `$view`, `$blocks`, `$model`
- **`Render/Block`**: Aggiunta proprietà `$block` nel costruttore
- **`Std`**: Aggiunta proprietà `$tpl` nel costruttore

### `phpstan-fixes.md` — Correzioni e Audit Qualità - Modulo UI (PHPStan Level 10)


# Correzioni e Audit Qualità - Modulo UI (PHPStan Level 10)

Questo documento traccia l'audit di qualità e le correzioni basate sulla "PHPStan Code Quality Guide - Laraxot".

## Obiettivi Gennaio 2026
- **PHPStan Level 10**: Compliance totale (0 errori).
- **Architectural Rules**: Rimozione metodi UI proibiti (`label`, `placeholder`, `tooltip`, `helperText`).
- **Complexity**: Riduzione complessità ciclomica (< 10).
- **Naming & Styles**: Lowercase filenames e Pint formatting.

---

## 🏗️ Regole Architetturali Applicate

### 1. Rimozione Metodi UI Proibiti
**Regola**: NON usare `->label()`, `->placeholder()`, `->tooltip()`, `->helperText()` direttamente nei componenti.
**Soluzione**: Fare affidamento su `LangServiceProvider` e file di traduzione in `Modules/UI/lang/`.

#### File Identific

### `roadmap/2025-q4-roadmap.md` — UI Module Roadmap (2025 Q4)


# UI Module Roadmap (2025 Q4)

## Vision & Scope
- Provide reusable UI components and Filament integrations aligned with Laraxot rules and design system.

## Key Outcomes
- PHPStan 0 errors in `Modules/UI/`
- Filament v4 migration complete (forms, tables, widgets)
- Theme integration clear: assets, Blade components, translations

## Milestones
- [ ] Audit Filament v4 changes in components/pages
- [ ] Replace labels with translations (expanded structure)
- [ ] Optimize icons/assets; document in `docs/paths_and_assets.md`
- [ ] Strengthen tests for critical widgets

## Acceptance Criteria
- No direct Filament base class extensions
- `getFormSchema()` used consistently

### `roadmap/q4-roadmap.md` — UI Module Roadmap (2025 Q4)


# UI Module Roadmap (2025 Q4)

## Vision & Scope
- Provide reusable UI components and Filament integrations aligned with Laraxot rules and design system.

## Key Outcomes
- PHPStan 0 errors in `Modules/UI/`
- Filament v4 migration complete (forms, tables, widgets)
- Theme integration clear: assets, Blade components, translations

## Milestones
- [ ] Audit Filament v4 changes in components/pages
- [ ] Replace labels with translations (expanded structure)
- [ ] Optimize icons/assets; document in `docs/paths_and_assets.md`
- [ ] Strengthen tests for critical widgets

## Acceptance Criteria
- No direct Filament base class extensions
- `getFormSchema()` used consistently

### `roadmap.md` — UI Module - Complete Roadmap 2026


# UI Module - Complete Roadmap 2026

**Generated**: 2026-01-02
**Status**: Component Library & Design System
**Methodology**: Super Mucca (DRY + KISS + Deep Understanding)
**PHPStan Level**: 10 ✅ (0 errors)

---

## 🎯 **MODULE IDENTITY**

### **Domain**: Component Library & Design System
### **Purpose**: Unified UI/UX layer for all modules through Filament extensions
### **Philosophy**: "Extend without replacing, reuse without duplicating"

**Core Mission**: Provide a comprehensive, reusable component library that extends Filament v4 capabilities while maintaining consistency, accessibility, and developer happiness across all 17 modules.

---


### `scope-and-boundaries.md` — Scopo e confini del modulo UI


# Scopo e confini del modulo UI

## Cosa e' UI

Libreria condivisa di componenti di interfaccia: campi form, colonne tabella, widget, blocchi del page builder,
componenti Blade/Livewire, icone SVG, layout. Non conosce il dominio applicativo di nessun altro modulo. Alias `ui`,
namespace `Modules\UI\` -> `app/`, provider `UIServiceProvider` (minimo, solo `getComponentViewPath()`) e
`Filament\AdminPanelProvider`. `module.json` richiede `Xot` e `User`.

Filosofia e regole di sviluppo: [philosophy.md](philosophy.md). Architettura e convenzioni: le decisioni sono in [docs/adr/](adr/) e le regole di sviluppo in [philosophy.md](philosophy.md).

## Direzione delle dipendenze

```
Xot  <-  UI  <-  (Geo, User, Tenant, Activity, Cms, Notify, ... e i temi)
```

`X <- Y` significa "Y dipende da X". Sta

### `stories/01.UI-phpstan-fix.story.md` — Story: UI PHPStan fix


# Story: UI PHPStan fix

## Story

Come owner UI, voglio che `Modules/UI` sia PHPStan-green (0 errori reali) seguendo il
workflow "PHPStan zero" (`bashscripts/docs/prompts/03-quality-gates.md`), senza ignore,
baseline, o modifiche a `phpstan.neon`.

## Baseline (2026-09-07, sessione corrente)

All'avvio sessione il modulo aveva gia' un working tree condiviso con WIP non mio: 7 file
in `app/Filament/Blocks/` (`Category.php`, `Contact.php`, `Image.php`, `Navigation.php`,
`Page.php`, `Post.php`, `Slider.php`) con `getFormSchema()` convertito da
`public static function` a `public function`, allineandosi alla convenzione repo-wide
(`$this->getFormSchema()`, usata in `XotBaseResource`, `XotBasePage`, `XotBaseWidget`,
`XotBaseRelationManager`). Nessun claim attivo trovato in `docs/chat/index.md`

### `stories/audit-qualita.story.md` — Audit qualita' — modulo UI


# Audit qualita' — modulo UI

Story BMAD dell'audit di qualita' coordinato nella issue
[#64](https://github.com/laraxot/base_techplanner_fila5/issues/64).
Ambito: solo `Modules/UI` (documentazione e `app/`).

## Baseline e risultato

| Verifica | Prima | Dopo |
|---|---|---|
| PHPStan max (`Modules/UI`) | 0 errori | 0 errori |
| Pest (`Modules/UI/tests`) | 11 falliti / 223 passati / 116 skipped | 11 falliti / 223 passati / 116 skipped |
| Occorrenze `mixed` in `app/` | 103 | 97 |

## Documentazione

- File `.md` con data/timestamp nel nome: 7 rinominati, 15 uniti al file canonico
  omonimo (contenuto unico conservato sotto "Contenuto unito da ..."), 14 rimossi perche' vuoti
  o gia' contenuti nel canonico. La data originale e' ora nel frontmatter `created:`.

### `stories/continuation.story.md` — UI Module — Continuation Task

# UI Module — Continuation Task

## Stato
Modulo con modifiche non ancora sincronizzate nel proprio .git.

## Task
1. Aggiungere `protected static string $model =` a tutte le table class mancanti
2. Audit `getTableColumns()` — verificare campi modello
3. Migliorare UI/UX (badge, toggleable, sortable)
4. `php -l` su tutti i file toccati
5. `git commit -m "BMAD: table audit"`

## Modelli attesi (da verificare)
- Tabella: `Modules\$m\Filament\Resources\*`
- Modello: `Modules\$m\Models\*`

### `stories/phpstan-modules-zero-remediation.story.md` — Scopo


## Scopo

Portare a zero gli errori `phpstan analyse Modules` nella fetta UI (con Lang, Media e Notify, stessa lane dello swarm di remediation), correggendo la sorgente e non il messaggio.

## Causa alla sorgente

1. `pest.expectation.redundant` in `tests/Unit/Views/FilamentLayoutDirectivesTest.php`: `Safe\glob()` restituisce `list<string>`, quindi dentro il `foreach` `$layout` e' sempre `string`. L'asserzione `expect($layout)->toBeString()` e la guardia `if (! is_string($layout)) { continue; }` erano codice morto: non potevano mai fallire.
2. `phpstan.path` ("File ... does not exist") su `ResolveLocalizedBlockDataAction.php`: non e' un difetto di tipo. Il file e' stato rinominato da un altro processo in `GetLocalizedBlockDataAction.php` (nel working tree: ` D` per il vecchio nome, `??` p

### `stories/ui-readme-architecture-conflict-cleanup.story.md` — Risolve conflitti README + consolida docs/architecture case-dupes


# Risolve conflitti README + consolida docs/architecture case-dupes

## Contesto

Continuazione di un cleanup igiene-root del modulo (max 1 `.code-workspace`, max 5 `.md`
in root) che aveva spostato `architecture.md`/`testing.md`/`GETTING_STARTED.md`/`PHILOSOPHY.md`
dalla root a `docs/root-md-files/`, segnalando ma non risolvendo due problemi fuori scope
in quel momento: marker di conflitto non risolti in `README.md` di root e una famiglia di
file case/name-duplicati sotto `docs/architecture*`.

Root cause nota (non ri-derivata, gia' documentata): `docs/sprint-status.yaml` story
`5.122-gitmodules-sync-2026-09-15-safe-subset` (done-partial) — un daemon locale di
auto-commit ("Marco Xot", msg ".") a volte fa merge col remote divergente e COMMITTA
marker di conflitto non risolti; UI era stat

### `table-columns.md` — Colonne tabella


# Colonne tabella

Codice: `app/Filament/Tables/Columns/` (17 classi), view in `resources/views/filament/tables/columns/`
(`group`, `icon`, `icon-state-split`, `tree`, `dummy-actions`). Ogni colonna estende la base speculare
`Modules\Xot\Filament\Tables\Columns\XotBase*` (vedi [conventions.md](conventions.md)). La regola di parita'
con i componenti form e' in [form-column-parity.md](form-column-parity.md).

## Catalogo

| Classe | Base | A cosa serve |
|---|---|---|
| `IDColumn` | `XotBaseTextColumn` | PK obbligatoria in ogni tabella ([ADR 0002](adr/0002-idcolumn-mandatory-on-tables.md)): ordinabile, copiabile, la cella emette l'ancora `#record-{id}` |
| `SortableIdColumn` | `XotBaseTextColumn` | `id` "di convenzione": `sortable()->copyable()->toggleable(isToggledHiddenByDefault: true)`; 

### `table-layout.md` — Layout tabella: lista / griglia


# Layout tabella: lista / griglia

Il bottone **Cambia layout** e' un controllo solo UX: alterna due presentazioni degli stessi record (lista = confronto
denso di molti campi, griglia = card responsive) senza toccare query o filtri.

## Pezzi (codice)

| File | Ruolo |
|---|---|
| `app/Enums/TableLayoutEnum.php` | `LIST` / `GRID` (`HasColor`, `HasIcon`, `HasLabel`); `init()` = `LIST`; `toggle()`, `isGridLayout()`, `getTableContentGrid()` (griglia `sm=1 md=2 lg=3 xl=4 2xl=5`, `null` per la lista), `getTableColumns($list, $grid)`, `getContainerClasses()`; tooltip e helper tradotti via `transClass` |
| `app/Filament/Actions/Table/TableLayoutToggleTableAction.php` | azione (`XotBaseAction`, nome `table_layout_toggle`): bottone grigio senza etichetta, icona e tooltip dinamici sul layout *di de

### `tasks/001-design-system-components.md` — Task 001: Implement Design System and Reusable Components


# Task 001: Implement Design System and Reusable Components

## Description
Create comprehensive design system with reusable UI components, design tokens, theme support, and accessibility features.

## Context
The UI module needs a robust design system with consistent components, theming capabilities, and accessibility support for building cohesive user interfaces.

## Requirements

### Functional Requirements
- Component library (buttons, forms, cards, modals, etc.)
- Design tokens (colors, typography, spacing, shadows)
- Theme system (light/dark, custom themes)
- Responsive components
- Accessibility (WCAG 2.1 AA)
- Icon system
- Animation utilities
- Form validation components

### `tasks/cleanup-redundant-files.md` — Task: Cleanup Redundant Files (UI Module)


# Task: Cleanup Redundant Files (UI Module)

## 📋 Obiettivo
Ripulire il modulo UI da file di backup, duplicati e file temporanei che creano rumore e potenziali conflitti.

## 🚨 Problemi Identificati
- File con estensione `.bak`, `.old`, `.disabled`, `.to_geo`.
- File che differiscono solo per il case (es. `TimeclockWidget.php` vs `TimeClockWidget.php`).
- Documentazione duplicata o obsoleta in `docs/archived/`.

## ✅ Checklist
- [ ] Identificare tutti i file `.bak`, `.old`, `.disabled`, `.to_geo` nel modulo UI.
- [ ] Verificare se il contenuto di questi file è già presente nelle versioni attive.
- [ ] Rimuovere i file ridondanti.
- [ ] Identificare conflitti di naming case-sensitive tramite script.
- [ ] Risolvere i conflitti mantenendo le versioni conformi a PascalCase.
- [ ] Verificare 

### `tasks/filament-v5-alignment.md` — Task: Filament v5 Alignment (UI Module)


# Task: Filament v5 Alignment (UI Module)

## 📋 Obiettivo
Verificare e aggiornare tutti i componenti custom del modulo UI per garantire la piena compatibilità e sfruttare le nuove funzionalità di Filament v5.

## 🚨 Azioni Richieste
- Verificare i cambiamenti nelle classi base di Filament (Forms, Tables, Widgets).
- Aggiornare i componenti che usano metodi deprecati o rimossi in v5.
- Sfruttare le nuove API di v5 (es. nuove modalità di rendering, miglioramenti nelle azioni).
- Verificare il sistema di temi e asset con il nuovo sistema di build di v5.

## ✅ Checklist
- [ ] Audit dei 56 componenti Filament vs v5 docs.
    - [ ] Columns
    - [ ] Form Components
    - [ ] Widgets
    - [ ] Actions
- [ ] Aggiornamento di `TableLayoutEnum` per integrazione ottimale con v5.
- [ ] Verifica compat

### `tasks/increase-test-coverage.md` — Task: Incremento Test Coverage (Pest) - UI


# Task: Incremento Test Coverage (Pest) - UI

**Modulo**: UI  
**Fase**: 3 - Testing & Docs  
**Priorità**: Alta

## Obiettivo

Aumentare la copertura test sui componenti UI con Pest: suite di test per ogni componente core.

## Sottotask

- [ ] Creazione suite test Pest per componenti core (Tables, Forms, Widgets)
- [ ] Test IconStateColumn, GroupColumn, TreeColumn
- [ ] Test form components (InlineDatePicker, RadioBadge, ecc.)
- [ ] Test widget (StatsOverviewWidget, UserCalendarWidget)
- [ ] Obiettivo copertura > 80%
- [ ] Documentazione


### `tasks/refactor-complex-components.md` — Task: Refactoring Componenti Complessi - UI


# Task: Refactoring Componenti Complessi - UI

**Modulo**: UI  
**Fase**: 2 - Filament v5 & Refactoring  
**Priorità**: Media

## Obiettivo

Refactoring di componenti che superano 100/200 righe (es. OpeningHoursField): scomporre in sub-componenti rispettando KISS.

## Sottotask

- [ ] Refactoring OpeningHoursField in sub-componenti
- [ ] Identificare altri componenti da scomporre
- [ ] Mantenere API pubblica invariata dove possibile
- [ ] Test regressione
- [ ] Documentazione

## Dipendenze

### `tasks/tasks-index.md` — Indice task - Modulo UI


# Indice task - Modulo UI

Lista dei task del modulo con link ai file .md separati. Ogni task è un file nella cartella `tasks/`. Dettagli dalla [roadmap](../roadmap.md).

## Fase 1: Qualità e Pulizia

| Task | File | Priorità |
|------|------|----------|
| Pulizia files backup e duplicati | [cleanup-redundant-files.md](cleanup-redundant-files.md) | Alta |

## Fase 2: Filament v5 & Refactoring

| Task | File | Priorità |
|------|------|----------|
| Allineamento Filament v5 | [filament-v5-alignment.md](filament-v5-alignment.md) | Alta |
| Refactoring componenti complessi | [refactor-complex-components.md](refactor-complex-components.md) | Media |

## Fase 3: Testing & Docs


### `tasks/ui-cleanup-docs.md` — Task: UI Docs Cleanup


# Task: UI Docs Cleanup

## 📋 Obiettivo
Riorganizzare la mastodontica cartella docs del modulo UI (280+ file) per renderla utile agli sviluppatori.

## 🚨 Problemi Identificati
- File duplicati con nomi simili (`algolia-docsearch-1.md` vs `algolia-docsearch.md`).
- Guide obsolete per Filament v3 mescolate con v4/v5.
- File di log della ridenominazione e archivi non strutturati.

## ✅ Checklist
- [ ] Rimozione sistematica dei file duplicati (mantenendo la versione più recente).
- [ ] Separazione chiara tra documentazione `Blade` e `Filament`.
- [ ] Consolidamento delle guide sull'architettura dei componenti.
- [ ] Eliminazione di file frammentari come `altro.md` (11 byte) o `chunk.txt`.

## 🔗 Riferimenti
- [Index Documentazione](../00-index.md)

### `tasks/ui-filament-v5.md` — Task: UI Filament v5 \u0026 Tailwind v4 Alignment


# Task: UI Filament v5 \u0026 Tailwind v4 Alignment

## 📋 Obiettivo
Aggiornare il pacchetto UI per sfruttare appieno le potenzialità di Filament v5 e la nuova engine di Tailwind CSS v4.

## ✅ Checklist
- [ ] Verifica compatibilità di tutti i componenti custom `XotBaseColumn` con Filament v5.
- [ ] Migrazione dei file CSS globali alla sintassi Tailwind v4.
- [ ] Refactoring dei componenti che usano `@apply` obsoleti.
- [ ] Implementazione dei nuovi **Theme Clusters** per la gestione separata dei temi Frontend e Admin.

## 🔗 Riferimenti
- [Roadmap UI](../roadmap.md)

### `translations-update.md` — Aggiornamento Traduzioni Modulo UI - Gennaio 2026


# Aggiornamento Traduzioni Modulo UI - Gennaio 2026

## Data Intervento
**2026-01-22** - Sistemazione traduzioni secondo regole DRY + KISS

## Traduzioni Aggiunte

### 1. `table_layout.actions.toggle.label`

**Problema**: La traduzione `ui::table_layout.actions.toggle.label` era mancante in alcune lingue.

**Soluzione**: Aggiunta la sezione `actions.toggle.label` mancante in tutte le lingue.

**Lingue aggiornate**:
- ✅ Italiano (it) - già presente
- ✅ Inglese (en) - già presente
- ✅ Spagnolo (es) - già presente
- ✅ Francese (fr) - già presente
- ✅ Tedesco (de) - già presente

### `widgets.md` — Widget, Livewire e grafici


# Widget, Livewire e grafici

## Widget Filament (`app/Filament/Widgets/`, 12 file)

Tutti estendono basi `XotBase*` (`XotBaseSchemaWidget`, `XotBaseStatsOverviewWidget`, `XotBaseChartWidget`); gli audit
che segnalavano `StatsOverviewWidget`/`TestWidget` come estensioni dirette di Filament sono stati chiusi.

| Widget | Scopo |
|---|---|
| `DarkModeSwitcherWidget` | toggle chiaro/scuro: legge il cookie `dark_mode`, `toggleDarkMode()` lo riscrive (30 giorni) ed emette l'evento `darkModeUpdated`; `canView()` segue `UIConfigData::dark_mode_switcher_enabled` |
| `RedirectWidget` | bottone/link verso `$to` (con `$label`, `$icon`); pensato per i blocchi JSON dei contenuti (`"widget": "Modules\\UI\\Filament\\Widgets\\RedirectWidget"`, `"to": "/admin"`) |
| `UserCalendarWidget` | calendario utent

### `wiki/concepts/code-redundancy-ui.md` — Ridondanza — UI


# Ridondanza — UI

## Scopo

Componenti Filament estesi (`XotBaseField`, layout tabella, icone), enum layout, asset SVG condivisi. UI **non** deve reimplementare `HasXotTable` — solo estendere.

## P1 — trait layout tabella

| Path | Namespace |
|------|-----------|
| `app/Traits/TableLayoutTrait.php` | `Modules\UI\Traits` |
| `app/Filament/Actions/Table/TableLayoutTrait.php` | `Modules\UI\Filament\Actions\Table` |
| `HasTableLayout.php` | trait aggiuntivo |

**Azione:** unificare in un trait canonico; l’altro delega o `@deprecated`.

## P2 — viste blade duplicate

- `stat-with-icon.blade.php` vs `statwithicon.blade.php`

### `wiki/troubleshooting/git-merge-conflict-inventory.md` — Git Conflict Inventory


# Git Conflict Inventory

- Date: 2026-04-28
- Owner: Modules/UI
- Files with conflict markers: 2

## Files

- docs/strategy.md
- docs/studio_card_selector_implementation.md

## Notes

- Inventory generated from `rg -l "^(<<<<<<<|=======|>>>>>>>)"`.
- Use this list as a volatile coordination map; re-open each file before editing because other agents may resolve items in parallel.

### `wiki/troubleshooting/phpstan-fixes.md` — PHPStan Fixes - 2026-05-06


# PHPStan Fixes - 2026-05-06

## Issue: Modules\UI\Filament\Forms\Components\IconPicker

PHPStan reported:
- `varTag.variableNotFound`: `Variable $packsOptions in PHPDoc tag @var does not exist`.

## Root Cause
Likely a ghost error or a mismatched file version. Grep didn't find the variable.

## Issue: Modules\UI\Filament\Forms\Components\InlineDatePicker

PHPStan reported:
- `return.type`: `getViewData()` and `generateCalendarData()` return `array` instead of `array<string, mixed>`.

## Root Cause
`array_merge` and `collect()->toArray()` often return `array<mixed, mixed>` or just `array` in PHPStan's view, which violates level 10 strictness when a more specific array type is declared in PHPDoc.

## Fix Strategy

### `wiki/ui/UI-carousel-slider.md` — UI-carousel-slider


https://www.embla-carousel.com/examples/predefined/



https://tw-elements.com/docs/standard/components/carousel/

https://keen-slider.io/examples

https://thefullstack.network/u/MananTank/project/blaze-slider-the-fastest-slider-library


### `wiki/ui/UI-custom-firm-fields.md` — UI-custom-firm-fields


https://github.com/tanthammar/filament-extras


//--- with nested ?
https://github.com/saade/filament-extra


https://laracasts.com/discuss/channels/livewire/laravel-filament-custom-field-call-function


### `wiki/ui/UI-global-search.md` — UI-global-search


https://github.com/spatie/laravel-searchable


### `wiki/ui/UI-tailwind-themes.md` — UI-tailwind-themes


https://dev.to/mariann93502220/30-free-tailwind-css-templates-to-kick-start-your-next-project-3igo

https://merakiui.com/
