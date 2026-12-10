---
title: "Overflow history (ceiling 100)"
type: digest
status: active
qmd: "digest ceiling 100 overflow-history"
---

# Overflow history (ceiling 100)

Overflow force-cap: 303 file oltre target 100.

### `BEST_PRACTICES.md` — Best Practices – Rating

# Best Practices – Rating

## Principi DRY/KISS
- **DRY**: Centralizza logica di scoring in `RatingService`. Usa attributi calcolati per azioni utente.
- **KISS**: Usa `star_rating` come integer 1-5, non float o stringhe.
- **Clean Code**: Segui il pattern `Builder` per recensioni complesse.

## Componenti
- Usa `RatingStar` per visualizzare icone vuote/piene.
- Usa `AverageRating` come campo calcolato (non memorizzato).

## Test
- Implementa test unitari per `RatingService::calculate()`.
- Copri casi limite come rating inversi.

## Documentazione
- Aggiorna `docs/INDEX.md` con nuovi endpoint.
- Collega a moduli correlati come `Review` e `Auth`.

### `INDEX-GENERATED.md` — Rating Module Documentation Index


# Rating Module Documentation Index

**Stats**: 151 files | 18 categories | Last update: 2026-07-28 11:34

## Quick Navigation

- [Architecture](rating-architecture.md) | [Analysis](code-quality-analysis.md) | [Wiki](wiki/) | [Raw](raw/) | [Roadmap](roadmap/)
- [Configuration](configuration.md) | [Models](data-models.md) | [Concepts](wiki/concepts/)

## Documentation by Category

### Root (89 files)

The root level contains strategic documents, analyses, and consolidated guides:

- [00-INDEX.md](00-index.md)
- [00-index.md](00-index.md)
- [INDEX.md](index.md)
- [index.md](index.md)

### `PATTERNS.md` — Architectural Patterns – Rating


# Architectural Patterns – Rating

**Last updated:** 2026-07-28

---

## 🏗️ Core Patterns

### 1. Polymorphic Rating Pattern

**Purpose:** Share rating logic across multiple models (IndennitaResponsabilita, Performance, Progressioni).

**Implementation:**

```php
// Base trait: centralized in Rating module
namespace Modules\Rating\Models\Traits;

trait HasRatingsTrait

### `PHPSTAN-L10.md` — PHPStan Level 10 Compliance: Rating Module


# PHPStan Level 10 Compliance: Rating Module

## Summary

| Aspect | Value |
|--------|-------|
| **PHPStan L10** | ✅ 0 errors |
| **Status** | Complete |
| **Last verified** | 2026-08-02 |

## Patterns Applied

### 1. Rating Model Types
```php
/**
 * @return Collection<Rating>
 */
public function ratings(): Collection { }


### `agent-edit-discipline.md` — agent-edit-discipline


See canonical documentation: ../../../Themes/docs/shared-components/agent-edit-discipline-Modules.md

### `architecture-rules.md` — Architectural Rules & Guidelines


# Architectural Rules & Guidelines

This module adheres to the **Laraxot Architecture** and **Super Cow Methodology**.

For strict coding standards, Filament extension rules, and PHPStan guidelines, please refer to the central documentation in the **Xot Module**:

-   [Super Cow Methodology](../../Xot/docs/super_cow_methodology.md)
-   [PHP Quality Guide](../../Xot/docs/php_quality_guide.md)
-   [Filament Extension Rules](../../Xot/docs/filament_extension_rules.md)

**Key Principles:**
1.  **DRY & KISS**: Don't repeat yourself, keep it simple.
2.  **Zero Errors**: PHPStan Level 10 compliance is mandatory.
3.  **XotBase**: Always extend `XotBase` classes, never Filament classes directly.
4.  **Translations**: Use `LangServiceProvider` for automatic label resolution.

### `architecture.md` — Rating Architecture


# Rating Architecture

Lightweight reference to architecture. See consolidated documentation:

- [README](./README.md) — Overview and module description
- [FAQ](./faq.md) — Quick answers (implementation, database, Filament, testing, performance, security, troubleshooting, upgrade)
- [Index](./index.md) — Navigation to wiki analysis

## Core Design

**Polymorphic ratings system** for any Eloquent model.

- One rating per user per entity (unique constraint)
- 1-5 score scale, optional comments
- HasRatingsTrait for model integration
- QueueableAction pattern for business logic
- Event-driven cache invalidation
- Multi-language translation support


### `bad-practices.md` — Bad Practices – Rating


# Bad Practices – Rating

## ❌ Calcolare la media in query N+1
Usa `withAvg()` Eloquent per aggregazioni efficienti.

## ❌ Usare float per star_rating
Genera problemi di UI e formattazione; usa interi 1-5.

## ❌ Consentire rating duplicati senza validazione
Implementa `unique:ratings,user_id,rateable_id`.


# Best Practices – Rating

## Principi DRY/KISS
- **DRY**: Centralizza logica di scoring in `RatingService`. Usa attributi calcolati per azioni utente.
- **KISS**: Usa `star_rating` come integer 1-5, non float o stringhe.
- **Clean Code**: Segui il pattern `Builder` per recensioni complesse.

## Componenti
- Usa `RatingStar` per visualizzare icone vuote/piene.
- Usa `AverageRating` come campo calcolato (non memorizzato).

## Test
- Implementa test unitari per `RatingService::calculate()`.
- Copri casi limite come rating inversi.

## Documentazione
- Aggiorna `docs/INDEX.md` con nuovi endpoint.
- Collega a moduli correlati come `Review` e `Auth`.

## Contenuto fuso da `best-practices.md`

### `binary-assets.md` — Asset binari


# Asset binari

Gli asset binari sono file normali del repository.

Regole:
- non aggiungere filtri o backend di storage esterno in `.gitattributes`;
- non committare file pointer al posto del contenuto reale;
- se un asset manca, recuperare il binario originale e committarlo direttamente;
- prima del push verificare che immagini, font, archivi e PDF siano contenuti reali.

### `bmad/architecture/form-field-label-and-xls-path-home.md` — Verdetto: dove vivono label, path e catalogo XLS (storico, vedi nota sopra)


> **AMENDED 2026-09-23**: il verdetto sotto (~78%, "restano nel trait") è stato
> **ribaltato** da correzione esplicita dell'utente in `04.md` righe 66-79:
> chiamare `TraitName::staticMethod()` va evitato "come la peste" a prescindere dal
> dominio del metodo: i due helper sono spostati in `RatingData` con type hint
> `RatingContract` (non `BaseRating`). Vedi
> [story 5.232](../stories/5.234-ratingdata-ratingclass-required-revert-backtrace.story.md)
> per il verdetto finale e la contro-analisi dei punti 1-3 sotto. Documento
> mantenuto come storico del dibattito, non più normativo.

# Verdetto: dove vivono label, path e catalogo XLS (storico, vedi nota sopra)

Prompt utente (`04.md` 35–64): spostare `formFieldLabel` + `ratingXlsValuePath`
in `RatingData`; Resource con `...RatingData::get

### `bmad/architecture/module-boundary.md` — Rating: architettura

# Rating: architettura

## Scopo osservato

Valutazioni e criteri di rating. Scheda derivata da `module.json`, struttura `app/` e conteggi del repository; non sostituisce decisioni architetturali non ancora approvate.

## Inventario verificato

- PHP in `app/`: 71 file.
- Test PHP in `tests/`: 39 file.
- Aree applicative: `Enums`, `Http`, `Filament`, `Contracts`, `Models`, `Console`, `Actions`, `Providers`, `Aggregates`, `View`, `DataObjects`, `Datas`.
- Persistenza: `database/factories`, `database/migrations`, `database/seeders` presenti.

## Confini

Il modulo espone risorse, azioni e contratti verso i consumatori; la logica di dominio deve restare nelle Action e nei modelli del modulo. Le dipendenze verso Xot, User, Tenant e UI vanno verificate tramite namespace/import reali prima di og

### `bmad/architecture/rating-data-export-methods.md` — Architecture: spostamento formFieldLabel e ratingXlsValuePath in RatingData


# Architecture: spostamento formFieldLabel e ratingXlsValuePath in RatingData

## Scopo
Spostare i metodi statici `formFieldLabel` e `ratingXlsValuePath` da `HasRatingsTrait.php` a `RatingData.php`, perché sono utility di rating e non di relazioni.

## Design
`RatingData` diventa il punto unico per:
- Utility di rating: `formFieldLabel(BaseRating $rating): string`
- Utility di export rating: `ratingXlsValuePath(BaseRating $rating): string`
- Catalogo colonne export XLS/XLSX dai criteri rating (`getXlsFields`, `criteriaToXlsFields`)

## Flusso
1. `HasRatingsTrait` mantiene le relazioni (`ratings()`, `ratingMorphs()`, `myRatings()`, ecc.) ma perde `formFieldLabel` e `ratingXlsValuePath`.
2. `RatingData` guadagna i due metodi e li usa internamente (in `getXlsFields`, `criteriaToXlsFields`).


### `bmad/architecture/rating-entity-helpers-home-in-ratingdata.md` — Sede helper (post-swarm 2026-09-23)


# Sede helper (post-swarm 2026-09-23)

| Helper | Sede SSoT | Note |
|--------|-----------|------|
| `formFieldLabel` | `RatingData` | presentazione entità |
| `ratingFieldName` | `RatingData` | schema form `ratings.{id}.pivot.*` |
| `ratingValuePath` / `ratingXlsValuePath` | `RatingData` | export `ratings_by_id.*` |
| `getXlsFields` / `criteriaToXlsFields` | `RatingData` | catalogo export |
| relazioni / sync / form schema build | `HasRatingsTrait` | host |

**Trappola:** due path diversi (`ratings.*` form vs `ratings_by_id.*` export) sono
volontari: non unificarli senza story. Dopo ogni move: sweep caller (5.231).

### `bmad/architecture/rating-table-component.md` — Componente Blade riutilizzabile per tabella rating


# Componente Blade riutilizzabile per tabella rating

## Scopo
Fornire un componente Blade `<x-rating-table>` riutilizzabile nel modulo Rating per visualizzare le righe di rating associate a un modello host (tramite relazione `ratings`), con supporto per:
- Visualizzazione del testo formattato (`getTxtHtml()`)
- Valore in grassetto (`getValueHtml()`)
- Nota aggregata con `rowspan` sull'ultima riga (`getNoteHtml()`)

## Architettura
Il componente risiede in `resources/views/components/rating-table.blade.php` e segue le convenzioni Laravel Blade components.

### Input (props)
| Prop | Tipo | Default | Descrizione |
|------|------|---------|-------------|
| `$row` | `Illuminate\Database\Eloquent\Model` (deve avere relazione `ratings`) | **obbligatorio** | Istanza del modello host (es. `Sched

### `bmad/architecture.md` — Rating: architettura


# Rating: architettura

Scopo e rischi: [purpose.md](./purpose.md). Finding: [audits/rating-audit.md](./audits/rating-audit.md).

## Struttura misurata (2026-11-16)

| Cartella `app/` | Contenuto |
|---|---|
| `Models/` | `BaseRating`, `BaseRatingMorph`, `BaseMorphPivot`, `Like`, `AbstractRatingsHost`; connessione `rating` ([BaseModel.php:14](../../app/Models/BaseModel.php)) |
| `Models/Traits/` | `HasRatingsTrait` (770 righe, il contratto reale), `HasLikes`; `RatingTrait` e `HasRating` sono senza consumer |
| `Models/Contracts/` | `HasRatingContract` (`ratings(): MorphToMany`), `RatingContract` |
| `Models/Policies/` | `Base*` + concrete per `Rating` e `RatingMorph` |
| `Actions/HasRating/` | 3 Action di conteggio/somma/opzioni per modello |
| `Filament/` | 4 Resource (`BaseRatingResourc

### `bmad/audit.md` — Audit BMAD — Rating


# Audit BMAD — Rating

SSoT dettagliata: [audits/rating-audit.md](./audits/rating-audit.md). Questo file è solo la sintesi.

## Sintesi (2026-11-16)

| Metrica | Valore |
|---|---:|
| PHP `app/` | 76 |
| Test (file PHP / `*Test.php`) | 42 / 30 |
| Resource / Actions / Services / Policy | 4 / 3 / 0 / 4 |
| Migration (radice) | 8 |
| Marker conflitto | 0 |
| P0 / P1 / P2 | 0 / 2 / 7 |

## Top finding

1. **RAT-P1-01** — `rating_morph` senza FK, senza unique, con `rating_id` e morph nullable: punteggi orfani o doppi.
2. **RAT-P1-02** — lo schema `ratings` e `rating_morph` è creato da 3 migration ciascuno; il risultato dipende dall'ordine.

### `bmad/audits/rating-audit.md` — Audit approfondito — Rating


# Audit approfondito — Rating

SSoT dei finding del modulo. Sintesi: [audit.md](../audit.md) · ECC: [rating-ecc-audit.md](../../ecc/rating-ecc-audit.md) · Story: [module-bmad-audit.story.md](../stories/module-bmad-audit.story.md) · Piano: [piano-miglioramento.md](../piano-miglioramento.md).

## Perché esiste (business)

Rating dà a ogni scheda (Performance, Progressioni, Indennità) lo **stesso modo** di raccogliere punteggi e note, via relazione polimorfica (`rating_morph`) e `HasRatingsTrait` ([HasRatingsTrait.php](../../../app/Models/Traits/HasRatingsTrait.php), 770 righe). È self-contained: non importa nessun altro modulo di dominio (solo Xot 63, Media 1). Il rischio è nel dato: un morph senza vincoli lascia punteggi orfani o duplicati che falsano il riparto.

## Metodo

Source-first: 

### `bmad/bmad-dossier.md` — Rating: BMAD dossier

# Rating: BMAD dossier
## Product brief / PRD
Collect trustworthy polymorphic feedback after an eligible civic outcome.
## Architecture / UX / security
Rating supplies reusable contracts/aggregates; Fixcity decides eligibility and owner policy.
## Epics and stories
Eligibility; idempotent submission; aggregation/moderation.
## Gaps / release
Abuse limits, duplicate policy, privacy and resolved-ticket browser proof need closure.

### `bmad/bmad-planning.md` — Obiettivo


# Obiettivo

Raccogliere feedback polimorfico affidabile dopo un esito civico eleggibile.

## Perché questo owner

- **Utenti:** cittadino post-chiusura, analyst PA
- **Track BMAD:** `quick-flow`
- **Religione:** Actions + Folio/Volt/Filament `XotBase*`; mai Controllers; docs solo in questo `docs/` (mai `bmad-output/`).

## Scope

### In
- contratti rating morph
- aggregate
- resource BO

### Out
- decidere eleggibilita (owner Fixcity)

### `bmad/brainstorming/module-opportunities.md` — Rating: brainstorming

# Rating: brainstorming

## Punto di partenza

Valutazioni e criteri di rating. L'inventario corrente misura 71 file applicativi e 39 file di test.

## Domande ad alto valore

- Quale problema utente risolve il modulo e quale comportamento è vincolante?
- Quali dati sono autorevoli e quali sono proiezioni o cache?
- Quali ruoli possono leggere, creare, modificare o approvare?
- Quale errore deve essere osservabile senza esporre dati sensibili?
- Quale parte è riusabile e quale è specifica del dominio PTVX?

## Ipotesi da validare

- Le Action sono il punto di orchestrazione del caso d'uso.
- Le Resource Filament sono adattatori, non il luogo della regola di business.
- I test esistenti sono evidenza parziale e vanno confrontati con i flussi esposti.


### `bmad/brainstorming/rating-data-export-methods.md` — Brainstorming: spostamento formFieldLabel e ratingXlsValuePath in RatingData


# Brainstorming: spostamento formFieldLabel e ratingXlsValuePath in RatingData

## Contesto
Due metodi statici di `HasRatingsTrait` (`formFieldLabel` e `ratingXlsValuePath`) sono utilizzati in diversi punti (RatingData, CompilaIndennitaResponsabilita, DecoratesRatingFormFields, test). Sono utility su rating, non su relazioni. L'utente suggerisce di spostarli in `RatingData.php`.

## Analisi pro/contro (con percentuali)

### Pro spostamento (85%)
- **Coerenza semantica** (90%): i metodi operano su rating, non su relazioni. `RatingData` è il DTO di rating, quindi ha senso che contenga utility su rating.
- **Riduzione coupling** (80%): il trait `HasRatingsTrait` sarebbe meno pesante e più focalizzato sulle relazioni.
- **Centralizzazione** (75%): tutte le utility rating vivono in `RatingData

### `bmad/brainstorming/rating-table-component.md` — Brainstorming: componente Blade riutilizzabile per tabella rating


# Brainstorming: componente Blade riutilizzabile per tabella rating

## Contesto
Il blocco Blade per la visualizzazione delle righe di `ratings` (testo, valore, nota con rowspan) è duplicato in più punti (viste schede, esportazioni XLS, viste PDF). Si vuole estrarlo in un componente Blade riutilizzabile.

## Domande chiave
1. **Quale nome per il componente?** `rating-table` (coerente con il naming esistente del modulo Rating, usa `x-rating-table`).
2. **Quali props?** `row`, `showNote`, `rowspan`, `alignValue`. Le props sono sufficienti per coprire tutti i casi d'uso attuali?
3. **Dove collocarlo?** `resources/views/components/rating-table.blade.php` (standard Laravel Blade component, nessun namespace custom richiesto).
4. **Dipendenze?** Solo il modello `BaseRating` (metodi `getTxtHtml`,

### `bmad/brainstorming/rating-xls-fields-home.md` — Brainstorm: dove vive il pezzo riusabile


# Brainstorm: dove vive il pezzo riusabile

## Domanda

Spostare il blocco “foreach rating → path/label (+ note se children)” fuori da
`IndennitaResponsabilitaResource::getXlsFields`. Dove?

## Voti interni (peso decisione)

| Casa | Peso | Motivo in una riga |
|------|------|--------------------|
| HasRatingsTrait | 62% | già path/label/sync + schemaless |
| Action Spatie | 48% | religione Action; forse dopo |
| BaseRating static | 40% | modello giusto, grasso |
| RatingData | 28% | preferenza utente ma DTO già bifronte |
| Solo Resource | 12% | status quo anti-DRY |

## Obiezione utente su RatingData


### `bmad/brainstorming.md` — Rating: Brainstorming


# Rating: Brainstorming

> **SUMMARY**: Decisioni prese, questioni aperte e opzioni scartate del modulo `Rating`,
> ancorate a file e simboli reali. Il brainstorming di dettaglio per area e' negli shard.

## Shard

| Shard | Path |
|-------|------|
| Nota obbligatoria «altro» | [brainstorming/rating-select-altro-note-obbligatoria.md](brainstorming/rating-select-altro-note-obbligatoria.md) |
| Metodi export | [brainstorming/rating-data-export-methods.md](brainstorming/rating-data-export-methods.md) |
| Campi export riusabili | [brainstorming/rating-export-fields-reusable.md](brainstorming/rating-export-fields-reusable.md) |
| Componente tabella | [brainstorming/rating-table-component.md](brainstorming/rating-table-component.md) |
| Home campi XLS | [brainstorming/rating-xls-fields-home.md]

### `bmad/completion.md` — BMAD completion pack: Rating

# BMAD completion pack: Rating

This is the owner-local BMAD entry point. Cross-owner contracts are in plans/fixcity-completion-architecture.md; the backlog is in docs/completion-backlog.md.

## Architecture

Boundary: eligibility, anti-abuse and aggregation.
- Inputs, outputs, authorization, persistence owner, failure behavior and localization must be recorded before implementation.
- Reuse XotBase, Queueable Actions, Folio/Volt, Filament schemas and shared theme components where applicable.
- No new Controller, Service, Bootstrap component, duplicate migration or mixed shortcut without an explicit decision.
- Shared files are serialized; owned files are declared in the story before parallel work.

## Brainstorming

- 5 Whys: identify why the current behavior exists before changing it.
- 

### `bmad/concepts/xotbase-never-extend-filament.md` — Mai `Filament\*`: sempre `Modules\Xot\Filament\...\XotBase*`


# Mai `Filament\*`: sempre `Modules\Xot\Filament\...\XotBase*`

Bridge on-demand. Contenuto canonico: [docs/wiki/rules/xotbase-critical-rules.md](../../../../../../docs/wiki/rules/xotbase-critical-rules.md).

## Zen (riassunto)

Nessuna classe in `Modules/Rating` estende una classe `Filament\...` direttamente.
Si estende sempre lo "specchio" in `Modules\Xot\Filament\...` allo stesso
percorso relativo (es. `Filament\Tables\Columns\ViewColumn` ->
`Modules\Xot\Filament\Tables\Columns\XotBaseViewColumn`). Se manca il
mirror, va creato in Xot prima di usarlo qui, mai come scorciatoia nel modulo.

Non pre-caricare questo file: leggi la fonte canonica solo quando il task lo richiede.

### `bmad/decision-log.md` — Decision log — Rating


# Decision log — Rating

Formato: **data · decisione · stato · motivo · conseguenza**. Evidenza completa in [audits/rating-audit.md](./audits/rating-audit.md).

| Data | Decisione | Stato | Motivo | Conseguenza |
|---|---|---|---|---|
| 2026-11-16 | Integrità `rating_morph` = P1 (RAT-P1-01) | approvata | morph senza FK/unique/morphMap; rischio già scritto in [purpose.md](./purpose.md) e mai mitigato | Epic A in [epics.md](./epics.md) |
| 2026-11-16 | Correggere lo schema con una migration nuova, non editando le 6 esistenti | approvata | dati sacri: solo migrate additivo; le vecchie sono già eseguite altrove | vedi RAT-P1-02 |
| 2026-11-16 | `_archive_redundant/` e `_bak/` restano dove sono | approvata | `loadMigrationsFrom` non è ricorsivo ([XotBaseServiceProvider.php:42](../../../Xot/app

### `bmad/epics/module-roadmap.md` — Rating: epic roadmap

# Rating: epic roadmap

## Epic A: Contratto e architettura

Documentare API pubbliche, dipendenze, confini e invarianti del modulo.

## Epic B: Qualità verificabile

Ridurre finding PHPStan, mantenere test Pest eseguibili e registrare evidence ripetibile.

## Epic C: UX e integrazione

Verificare parità Form/Table, traduzioni, autorizzazioni, error handling e integrazioni dichiarate.

## Epic D: Documentazione viva

Collegare ogni decisione a story BMAD, mantenere il second brain e chiudere i duplicati senza cancellare storia.

## Definition of Done


### `bmad/epics.md` — Epics — Rating


# Epics — Rating

Roadmap storica: [epics/module-roadmap.md](./epics/module-roadmap.md), [epics/rating-export-ssot.md](./epics/rating-export-ssot.md), [epics/rating-select-altro.md](./epics/rating-select-altro.md). Qui solo gli epic dell'[audit 2026-11-16](./audits/rating-audit.md).

## Epic A — Integrità di `rating_morph` (RAT-P1-01, RAT-P1-02)

**Perché:** il dato valutativo alimenta il riparto; orfani e doppi lo falsano e il DB non li ferma.
**Fatto quando:** una migration **nuova e additiva** (mai modificare le vecchie, mai `--force`) porta unique su (`model_type`, `model_id`, `rating_id`, `user_id`) e l'indice mancante; i dati esistenti sono prima contati con una query di sola lettura (duplicati/orfani); `morphMap` registrato dal provider; test di regressione su doppio inserimento.
*

### `bmad/filament-blueprint.md` — Scopo


# Scopo

Contratto Filament del modulo **Rating**: chrome BO e/o widget FO senza violare
i confini di dominio.

## Regole non negoziabili

1. Estendere solo `XotBaseResource` / `XotBaseWidget` / basi Xot: mai classi Filament dirette.
2. Nessun `->label()` hardcoded: chiavi in `lang/<locale>/` del modulo.
3. Business logic nelle Actions del modulo, non nei form hooks grassi.
4. FO: widget montati esplicitamente; non abusare `discoverWidgets` per chrome.

## Resource / widget

- `RatingResource`
- `RatingMorphResource`

## Form / Table / Infolist


### `bmad/frameworks.md` — Rating: Framework Integration Notes

# Rating: Framework Integration Notes

Integration guidelines for caveman, graphify, bmad-method, headroom, ponytail.

**Status:** Awaiting Phase 3 framework research results

## Code Review (caveman)

Surgical editing patterns:
- Single-file edits encouraged
- Multi-file refactors discouraged
- Mechanical renames via caveman agent

## Architecture (graphify)

Dependency analysis:
- Module dependencies: [TBD: graphify analysis]
- Circular deps: [TBD]
- Cross-theme usage: [TBD]


### `bmad/index-generated.md` — Rating Module Documentation Index

# Rating Module Documentation Index

**Stats**: 151 files | 18 categories | Last update: 2026-07-28 11:34

## Quick Navigation

- [Architecture](rating-architecture.md) | [Analysis](code-quality-analysis.md) | [Wiki](wiki/) | [Raw](raw/) | [Roadmap](roadmap/)
- [Configuration](configuration.md) | [Models](data-models.md) | [Concepts](wiki/concepts/)

## Documentation by Category

### Root (89 files)

The root level contains strategic documents, analyses, and consolidated guides:

- [00-INDEX.md](00-index.md)
- [00-index.md](00-index.md)
- [INDEX.md](index.md)
- [index.md](index.md)
- [README.md](README.md)

### `bmad/multi-org-sync-laraxot-provtv.md` — Sincronizzazione multi-organizzazione (laraxot + provtv)


# Sincronizzazione multi-organizzazione (laraxot + provtv)

## Cosa è stato fatto

Questo repository è tracciato da due remote GitHub (`laraxot` = org upstream canonica,
`provtv` = org operativa del progetto ptvx). Il 2026-07-21 è stata eseguita una
sincronizzazione completa seguendo `bashscripts/tools/prompts/02-gitmodules-sync.md`:
fetch di tutti i remote, quality gates (PHPStan L10, PHPMD), risincronizzazione dopo ogni modifica.

## Problemi riscontrati e risolti

- **Clone shallow**: il repo era stato clonato con storia troncata, causando push
  respinti (`did not receive expected object`). Fix: `git fetch --unshallow` su tutti i remote.
- **Storie scollegate ("unrelated histories")**: alcuni repo avevano un branch `dev`
  remoto rigenerato senza antenato comune con la storia locale. 

### `bmad/no-ai-tool-scaffold-dirs.md` — Perché queste cartelle non devono esistere qui


# Perché queste cartelle non devono esistere qui

Regola canonica: [module-theme-root-cleanup.md: Rule 5](../../../../../docs/wiki/rules/module-theme-root-cleanup.md).

Rimosse in questo modulo: `_docs/`, `scripts/`, `bashscripts/`, `docs/archive|archived|legacy|workbench/`, `.circleci/`, `.claude-audit/`, `tests/.claude-audit/`, `_bmad-output/`, `test-results/`, `.devcontainer/`, `.kilocode/`, `.kiro/`, `.ralph/` (dove presenti) e aggiunte al `.gitignore` di questo modulo.

**Perché**: questo modulo vive anche come repo Git indipendente (multi-repo); ogni agente/tool AI o pipeline CI che gira in quella root scrive lì la propria cache/scaffold locale (skill `.kiro/`, output `_bmad-output/`, stato `.ralph/`, audit `.claude-audit/`, log `test-results/`), ignorando che quella root è in realt

### `bmad/on-demand-pattern.md` — On-Demand Pattern: Module **Rating**


# On-Demand Pattern: Module **Rating**

**Fonte canonica**: [../../docs/wiki/rules/on-demand-pattern.md](../../../../../docs/wiki/rules/on-demand-pattern.md)

## Principio

Questo module segue il **pattern on-demand** per rules, skills, commands e memories:

- ✅ **Vivono solo nel wiki**: ../../docs/wiki/
- ✅ **Caricati on-demand**: via trigger map o `qmd search`
- ❌ **NON pre-caricati**: mai embeddare nei bootstrap files
- ❌ **Nessuna duplicazione**: wiki = sorgente di verità unica

## Perché On-Demand?

1. **Contesto minimo**: Carico solo le regole pertinenti al task corrente
2. **Token efficient**: Nessun carico inutile all'avvio (~50K → ~2K token)
3. **Scalabile**: Aggiungere nuove rules non richiede modifiche ai bootstrap
4. **Manutenibile**: Una sola fonte di verità (wiki)

### `bmad/patterns.md` — Architectural Patterns – Rating


# Architectural Patterns – Rating

**Last updated:** 2026-07-28

---

## 🏗️ Core Patterns

### 1. Polymorphic Rating Pattern

**Purpose:** Share rating logic across multiple models (IndennitaResponsabilita, Performance, Progressioni).

**Implementation:**

```php
// Base trait: centralized in Rating module
namespace Modules\Rating\Models\Traits;

trait HasRatingsTrait

### `bmad/piano-miglioramento.md` — Piano di miglioramento — Rating


# Piano di miglioramento — Rating

Derivato dall'[audit](./audits/rating-audit.md).

## P0

1. Bonificare marker/conflict se presenti (ora: 0).
2. Chiudere policy troppo permissive (`return true` ≈ 4) con matrice ruolo×ability.
3. Blocchi sicurezza runtime (auth panel, mass assignment, export) con test negativi.

## P1

1. Portare Services (0) ad Actions Queueable dove applicabile.
2. Alzare copertura test (attuale 42 test / 76 app PHP).
3. Allineare Filament (resources=4) a XotBase* e traduzioni Lang.
4. Spezzare dipendenze inverse verso verticali peer se rilevate con `rg`.

## P2


### `bmad/product_launch_plan.md` — Rating Module - Product Launch Plan

# Rating Module - Product Launch Plan

**Module:** Rating  
**Version:** 1.0.0  
**Last Updated:** March 12, 2026  
**Owner:** Product Team

---

## Launch Objectives

1. **Product:** Deploy rating and review system
2. **Participation:** 5% review rate
3. **Quality:** 4.0+ average rating
4. **Trust:** <5% fraud rate

---

## Pre-Launch Checklist


### `bmad/product_roadmap.md` — Rating Module - Product Roadmap

# Rating Module - Product Roadmap

**Module:** Rating  
**Version:** 1.0.0  
**Last Updated:** March 12, 2026  
**Owner:** Product Team  
**Status:** In Development

---

## Vision Statement

To create a **comprehensive rating and review system** that builds trust through authentic user feedback, drives quality improvements, and helps users make informed decisions.

### Vision Pillars

1. **Authenticity:** Real, verified user ratings
2. **Trust:** Transparent, fraud-resistant system
3. **Insight:** Actionable feedback for improvement
4. **Engagement:** Easy, rewarding rating experience

### `bmad/product_strategy.md` — Rating Module - Product Strategy

# Rating Module - Product Strategy

**Module:** Rating  
**Version:** 1.0.0  
**Last Updated:** March 12, 2026  
**Owner:** Product Team

---

## Executive Summary

The Rating module enables authentic user feedback through ratings and reviews, building trust and providing valuable insights for continuous improvement.

---

## Market Analysis

### TAM / SAM / SOM

| Segment | TAM | SAM | SOM (2028) |

### `bmad/project-context.md` — Costituzione: Rating


# Costituzione: Rating

Raccogliere feedback polimorfico affidabile dopo un esito civico eleggibile.

## Utenti

cittadino post-chiusura, analyst PA

## Vincoli

1. Docs solo in questo owner (`docs/`), mai `bmad-output/`.
2. Actions + XotBase Filament; mai Controllers.
3. Non assorbire scope degli owner collegati (vedi Out nel planning).

## Artefatti

- [bmad-planning.md](../bmad-planning.md)
- [bmad-brainstorming.md](../bmad-brainstorming.md)
- [filament-blueprint.md](./filament-blueprint.md)

### `bmad/project-structure.md` — Project Structure: Module **Rating**


# Project Structure: Module **Rating**

## Directory Structure

\`\`\`
./laravel/Modules/Rating/docs/
├── wiki/                          # Knowledge base locale (LLM Wiki)
│   ├── index.md                  # Master catalog
│   ├── log.md                    # Activity log
│   ├── concepts/                 # Topic/theme pages
│   ├── entities/                 # Organization/person pages
│   ├── rules/                    # ⚠️ 151+ regole progettuali
│   │   ├── 00-INDEX.md          # Indice regole
│   │   ├── 00-TRIGGER_MAP.md    # Trigger map (link a globale)
│   │   └── *.md                 # Regole specifiche modulo
│   ├── skills/                   # Skill progettuali
│   │   ├── INDEX.md
│   │   └── *.md
│   ├── commands/                 # Comandi progettuali

### `bmad/purpose.md` — Rating: perche' esiste


# Rating: perche' esiste

## Lo scopo in una frase

**Rating fornisce un sistema polimorfico di criteri di valutazione condiviso fra moduli diversi (schede, indennitá, progressioni) tramite `HasRatingsTrait`: ogni scheda raccoglie punteggi e note secondo un criterio diverso, senza duplicare il codice.**

## L'evidenza

- `HasRatingsTrait` + `HasRatingContract`: relazione polimorfica su `ratings` e `rating_morph` (`RatingMorphTrait` non esiste nel codice, verificato con `rg`)
- 3 Action, 2 Widget, 4 Resource, 76 PHP in `app/`, 602 file di documentazione (misure 2026-11-16)
- Ogni modulo che valuta (Performance, Progressioni, IndennitaResponsabilita) usa Rating tramite trait

## Confini: cosa **non** appartiene a Rating

- Il **calcolo della performance**: dominio di Performance
- La **valu

### `bmad/qmd-setup.md` — QMD Setup per Module **Rating**


# QMD Setup per Module **Rating**

## Configurazione QMD per Questo Module

### Collection Configuration

Il progetto usa una collection QMD centralizzata in `.qmd/index.yml` che include tutti i moduli.

### Ricerca Locale vs Globale

**Ricerca locale** (solo questo modulo):
\`\`\`bash
qmd search "<topic>" -c rating
# Cerca solo in ./laravel/Modules/Rating/docs/wiki/
\`\`\`

**Ricerca globale** (tutto il progetto):
\`\`\`bash
qmd search "<topic>"

### `bmad/quality-audit.md` — Audit di qualita: modulo Rating


# Audit di qualita: modulo Rating

Misurato il 1 settembre 2026 a tree fermo. Ogni numero viene da un comando
eseguito, non da una stima; i comandi sono in fondo, cosi la misura si puo
rifare e contestare.

## Stato misurato

| Metrica | Valore |
|---|---:|
| File PHP | 137 |
| Righe di codice | 6678 |
| File di test `*Test.php` | 20 |
| Casi di test | 125 |
| Casi di test per file PHP | 0.91 |
| `@phpstan-ignore` nel codice | 2 |
| Rilievi PHPMD su `app/` | 38 *(analisi parziale: abortita in corso)* |
| PHPInsights: Code | 97.6 % |
| PHPInsights: Complexity | 100.0 % |

### `bmad/quality-report.md` — Quality Report: Rating


# Quality Report: Rating

Aggiornato: 2026-08-24. Rigenera con: `bashscripts/tools/quality-report.sh Rating`

| Metrica | Valore |
|---|---|
| File PHP (app/) | 58 |
| LOC app/ | 2826 |
| File test | 25 |
| LOC test | 2349 |
| Test/App LOC ratio | 83.1% |
| PHPStan (level max) |  |

## Come misurare la coverage Pest

```bash
cd laravel
XDEBUG_MODE=coverage php -d memory_limit=2G ./vendor/bin/pest Modules/Rating/tests \
  --coverage-text --colors=never

### `bmad/quick-reference.md` — Rating: Quick Reference


# Rating: Quick Reference

> **SUMMARY**: Riferimento rapido del modulo `Rating`: dove sta cosa, quali simboli usare,
> quali test leggere prima di toccare il codice. Paths relativi a `laravel/Modules/Rating`.

## SSoT e contratti

| Simbolo | Path |
|---------|------|
| `RatingData` (SSoT export/path/label) | `app/Datas/RatingData.php` |
| `RatingContract` | `app/Models/Contracts/RatingContract.php` |
| `HasRatingContract` | `app/Models/Contracts/HasRatingContract.php` |
| `RatingsFormCallerContract` | `app/Contracts/RatingsFormCallerContract.php` |
| `HasLikeContract` | `app/Contracts/HasLikeContract.php` |
| `RuleEnum` | `app/Enums/RuleEnum.php` |
| `SupportedLocale` | `app/Enums/SupportedLocale.php` |

Metodi chiave di `RatingData`: `ratingValuePath()`, `ratingXlsValuePath()`, `rating

### `bmad/rating-architecture.md` — Rating System - Architecture Analysis & Fixes


# Rating System - Architecture Analysis & Fixes

**Module**: Rating (Agnostic)  
**Context**: IndennitaResponsabilita compilation error  
**Date**: 2026-02-11  
**Status**: Analysis Complete, Implementation Ready

---

## 📋 Current Problem Analysis

### Error Messages in IndennitaResponsabilita
```
The Responsabilità di spesa must be a number.
The Realizzazione piani e programmi must be a number.
The Supporto decisioni del Dirigente must be a number.
The selected tot is invalid.
```


### `bmad/readme-en.md` — ⭐ Rating: English presentation


# ⭐ Rating: English presentation

[![Domain-Rating](https://img.shields.io/badge/Domain-Polymorphic%20Rating-FF6F00.svg)](#)
[![Laravel 13](https://img.shields.io/badge/Laravel-13-red.svg)](https://laravel.com/)
[![Filament 5](https://img.shields.io/badge/Filament-5-ffab00.svg)](https://filamentphp.com/)
[![PHP 8.4+](https://img.shields.io/badge/PHP-8.4+-777BB4.svg)](https://php.net/)
[![PHPStan Level 10](https://img.shields.io/badge/PHPStan-Level%2010-brightgreen.svg)](https://phpstan.org/)
[![PSR-12](https://img.shields.io/badge/Code-PSR--12-blue.svg)](https://www.php-fig.org/psr/psr-12/)
[![Strict Types](https://img.shields.io/badge/PHP-strict__types-1-informational.svg)](#)
[![Laraxot Modules](https://img.shields.io/badge/Architecture-Modular-purple.svg)](#)
[![Rating Module](https://

### `bmad/redundancy-report.md` — Redundancy Report: Modulo Rating


- Inventario [ridondanze cross-modulo](../redundancy-report.md)
- Concetti [ridondanze cross-cutting](../Xot/docs/wiki/concepts/ridondanze-cross-cutting-codebase.md)

# Redundancy Report: Modulo Rating

> Generato: 2026-05-21 | Analisi automatica deep-scan

## Rilevamenti rapidi (scan modulo)

- **Filament:** 2 `*Resource.php` (`RatingResource`, `RatingMorphResource`); nessun nome Resource duplicato a livello root, ma **classi Table gemelle** in `RatingResource/Tables/` (`RatingTable.php` + `RatingsTable.php`) e in `RatingMorphResource/Tables/` (`RatingMorphTable.php` + `RatingMorphsTable.php`): verificare quale è referenziata e rimuovere l’altra.
- **Widget / RelationManager duplicati:** `StatsOverview` in `Filament/Widgets/` e in `HasRatingResource/Widgets/`; `RatingsRelationManager` in

### `bmad/scopo.md` — Rating: scopo, confini e come servirlo meglio


# Rating: scopo, confini e come servirlo meglio

## Lo scopo, dedotto dal codice

Rating non è una foglia applicativa: è **una piattaforma**, come Xot e Sigma. Non
contiene le valutazioni di nessun dominio: contiene la forma che una valutazione ha in
questo progetto, e le classi Base che i moduli di dominio estendono per averla.

| Fatto | Dove si verifica | Cosa significa |
|---|---|---|
| 10 classi fuori dal modulo estendono `BaseRating` o `BaseRatingMorph` | `Modules/{Ptv,Performance,Progressioni,IndennitaResponsabilita,IndennitaCondizioniLavoro}/app/Models/Rating.php` e `RatingMorph.php` | ogni dominio ha i propri rating, sulla propria connessione, ma la stessa struttura |
| `BaseRatingResource`, `BaseRatingMorphResource`, `BaseRatingsTable`, `BaseRatingForm`, `BaseListRatings` | `app

### `bmad/setup-guide.md` — Rating: Setup Guide


# Rating: Setup Guide

> **SUMMARY**: Come si porta il modulo `Rating` in un ambiente funzionante: provider da
> registrare, config, migrazioni, seeders e test. Comandi da eseguire dalla root di `laravel/`.

## 1. Registrazione provider

Dichiarati in `module.json` e in `composer.json` (`extra.laravel.providers`):

- `Modules\Rating\Providers\RatingServiceProvider`
- `Modules\Rating\Providers\Filament\AdminPanelProvider`

`app/Providers/RatingServiceProvider.php` e' una classe di 20 righe che estende
`XotBaseServiceProvider` e non sovrascrive `boot()`/`register()`: il boot del modulo e' tutto
in `Filament/AdminPanelProvider.php` e nella scoperta automatica delle risorse.

## 2. Config

`config/config.php` contiene solo:

### `bmad/sprint_planning.md` — Rating Module - Sprint Planning

# Rating Module - Sprint Planning

**Module:** Rating  
**Sprint:** Sprint 1 (March 12-25, 2026)  
**Version:** 1.0.0

---

## Sprint Goal

Implement core rating and review system with moderation capabilities.

**Success Criteria:**
- ✅ Star rating system working
- ✅ Review submission functional
- ✅ Moderation queue built
- ✅ Rating display implemented
- ✅ Test coverage >80%

---

### `bmad/stories/18.56-ratings-by-id-accessor.story.md` — 18.56: Accessor `ratings_by_id` per esportazione ratings con titolo


# 18.56: Accessor `ratings_by_id` per esportazione ratings con titolo

## Perché
`data_get($record, 'ratings.3.value')` fallisce perche' `ratings` e' indexed per posizione (0..N), non per `id`. L'accessor `ratings_by_id` (keyBy('id')) permette `data_get($record, 'ratings_by_id.52.pivot.value')`.

## Accettazione
- [x] `HasRatingsTrait::getRatingsByIdAttribute()` restituisce collection keyed per `id`
- [x] `HasRatingsTrait::ratingValuePath()` restituisce `ratings_by_id.{id}.pivot.value`
- [x] `IndennitaResponsabilita::getXlsFields()` usa `ratingValuePath()` per generare chiavi
- [x] `CollectionExport` e `XotBaseExporter` estraggono con `data_get()` sullo stesso percorso
- [x] Test `HasRatingsTraitRatingsByIdTest` verde

## Note per continuare
Se si modifica la relazione `ratings()` (es. da

### `bmad/stories/18.58-xls-export-value-selected-child.story.md` — 18.58: Valore export XLS riusabile sul rating


# 18.58: Valore export XLS riusabile sul rating

## Perché

`getValueHtml()` (PDF) sa già: se il criterio ha figli, `pivot.value` è l’id del
figlio e va mostrato il suo testo. L’export Excel ha lo stesso bisogno ma
**plain text** (niente HTML Money/RichEditor).

La logica deve vivere sul modello Rating, non nei Resource host: ogni host
(IR, eventualmente Ptv/Performance) riusa path + accessor.

## Contratto

### `BaseRating::resolveSelectedChild(): ?self`

- Solo se `hasChildRatings()` e `pivot.value` valorizzato.
- Preferisce `children` già caricati (`firstWhere('id', …)`); altrimenti query
  `find` (fallback, da evitare in export grazie a eager load).


### `bmad/stories/18.59-ratings-hoststub-getclassname-harness.story.md` — 18.59: Harness `getClassName` nei test ratings_by_id


# 18.59: Harness `getClassName` nei test ratings_by_id

## Perché

`getRatingsByIdAttribute()` crea un `Rating` minimo via `Rating::getClassName()`
quando il pivot esiste ma il model non è in `ratings` (story 18.56/18.57,
model_type doppio). Nei unit test il backtrace di `getClassName()` non risolve
il caller → `RuntimeException: Unable to resolve caller object for getClassName()`.

Due casi in `HasRatingsTraitRatingsByIdTest` falliscono ancora (ratings vuoti +
solo `ratingMorphs`). Note in 18.56 e IR 5.160: «da tracciare a parte»: questa
è quella story.

## Obiettivo

Harness stabile (stub / binding / force morph class) così i test pivot-only
passano **senza** DB e senza dipendere dal backtrace di produzione.

## AC

### `bmad/stories/18.60-rating-xls-fields-catalog.story.md` — 18.60: `HasRatingsTrait::ratingXlsFields`


# 18.60: `HasRatingsTrait::ratingXlsFields`

## Perché

Il catalogo colonne export (criteri + note) è piattaforma Rating, non UI IR.
Canon: [architecture/rating-xls-fields-reusable.md](../architecture/rating-xls-fields-reusable.md).

## AC

- [x] `HasRatingsTrait::ratingXlsFields(array $where, ?string $ratingClass = null): array<string,string>`
- [x] Query solo `::withExtraAttributes($where)->ordered()`; reject `parent_id !== null`; `loadMissing('children')`
- [x] Path via `ratingXlsValuePath` + note via `ratingValuePath(..., 'note')` + label `formFieldLabel`
- [x] `$ratingClass ??= Rating::getClassName()`; Assert subclassOf BaseRating
- [x] Pest `HasRatingsTraitCriteriaToXlsFieldsTest`: 3 passed
- [x] PHPStan scope Rating+IR Resource OK
- [x] Non rinominare in `getXlsFields` (contratto R

### `bmad/stories/5.141-has-rating-values-filter-note.story.md` — Story Rating/5.141: D-8 filtro «valutata» + note


# Story Rating/5.141: D-8 filtro «valutata» + note

## GitHub (tracciamento)

| | |
|--|--|
| Repo | [`laraxot/module_rating_fila5`](https://github.com/laraxot/module_rating_fila5) |
| Issue (questa) | https://github.com/laraxot/module_rating_fila5/issues/60 |
| Upstream Select+Textarea | https://github.com/laraxot/module_rating_fila5/issues/58 |
| Design | https://github.com/laraxot/module_rating_fila5/issues/57 |
| Discussion | https://github.com/laraxot/module_rating_fila5/discussions/59 |
| Dead duplicate filter Ptv | https://github.com/provtv/module_ptv_fila5/issues/33 |
| IR Compila note | https://github.com/provtv/module_indennitaresponsabilita_fila5/issues/36 |

## Claim / coordinamento

- **Fase:** documentation-only. **No code** finché #58 non è in review (o claim esplicito su q

### `bmad/stories/5.142-review-gate-select-altro-impl.story.md` — Story Rating/5.142: Review gate (mentre un altro agente implementa)


# Story Rating/5.142: Review gate (mentre un altro agente implementa)

## Perché

Un agente parallelo sta (o sta per) implementare `HasRatingsTrait` / 5.99. Questa story **non
implementa**: elenca **deviazioni da rifiutare in review** rispetto al canone BMAD, basate
sull’audit codice as-is del 2026-09-16 e sul drift docs già visto (`ALTRO_KEY='altro'`).

## GitHub

| | |
|--|--|
| Repo | [`laraxot/module_rating_fila5`](https://github.com/laraxot/module_rating_fila5) |
| Issue review | https://github.com/laraxot/module_rating_fila5/issues/61 |
| Impl da revieware | https://github.com/laraxot/module_rating_fila5/issues/58 |
| Design | https://github.com/laraxot/module_rating_fila5/issues/57 |
| Discussion | https://github.com/laraxot/module_rating_fila5/discussions/59 |
| D-8 | https://gith

### `bmad/stories/5.143-lang-fields-altro.story.md` — Story Rating/5.143: Chiavi lang «altro» / placeholder


# Story Rating/5.143: Chiavi lang «altro» / placeholder

## Perché

Canon richiede `trans('rating::fields.altro')` (e placeholder tipo `rating::fields.scegli`)
**senza** `->label()` sul componente. Audit 2026-09-16: sotto `Modules/Rating/lang/it/` **non
esiste** file/chiave `fields.altro`: l’impl trait mostrerebbe la chiave grezza o stringa vuota.

## GitHub

| | |
|--|--|
| Repo | [`laraxot/module_rating_fila5`](https://github.com/laraxot/module_rating_fila5) |
| Issue | https://github.com/laraxot/module_rating_fila5/issues/62 |
| Impl trait | https://github.com/laraxot/module_rating_fila5/issues/58 |

## To-be (docs)

Verificare convenzione Lang del modulo (file `fields.php` vs chiavi in `rating.php` / `txt.php`).

### `bmad/stories/5.144-rename-select-is-other.story.md` — Story Rating/5.144: English identifiers


# Story Rating/5.144: English identifiers

## GitHub

| | |
|--|--|
| Repo | [`laraxot/module_rating_fila5`](https://github.com/laraxot/module_rating_fila5) |
| Issue | https://github.com/laraxot/module_rating_fila5/issues/63 (chiusa) |
| Impl | https://github.com/laraxot/module_rating_fila5/issues/58 |
| Review gate | https://github.com/laraxot/module_rating_fila5/issues/61 |

## Perché

Utente: *«selectIsAltro non si puo' vedere! potevi chiamarlo selectIsOther»*.  
Regola: identificatori codice **solo inglese**; italiano solo in `lang`/UI.

## Lock (storico)

Durante l’impl peer, trait+test erano lockati (`ux-hide-note-until-altro`). Rename simboli fatto dal peer; rename file test `*OtherOption*` fatto a lock libero.

### `bmad/stories/5.146-select-obbligatorio-textarea-req.story.md` — Story Rating/5.146: Select obbligatorio + Textarea obbligatoria se seleziona altro


# Story Rating/5.146: Select obbligatorio + Textarea obbligatoria se seleziona altro

## Perché

**Utente:** *il select deve essere obbligatorio; se seleziono 'altro', la textarea deve essere obbligatoria*

Attualmente, il componente Select in `HasRatingsTrait::buildRatingComponent` ha `->nullable()` (non obbligatorio) e manca una regola di validazione che lo renda obbligatorio. La Textarea è obbligatoria solo quando il select è `''` (altro), ma l'UI consente di non selezionare nulla (stato null) che l'utente segnala come confuso.

Questa story registra la **regola** e le **azioni di estrazione** per implementare:

1. **Select:** aggiungere `->required()` (inoltre alla regola di validazione esistente) in modo che l'utente debba scegliere un'opzione: l'opzione '' (altro) è consentita.
2. *

### `bmad/stories/5.146-select-textarea-section-ui.story.md` — Story Rating/5.146: Section UI per Select+note


# Story Rating/5.146: Section UI per Select+note

## GitHub

| | |
|--|--|
| Rating | https://github.com/laraxot/module_rating_fila5/issues/64 |
| Docs | https://filamentphp.com/docs/5.x/schemas/sections |

## Perché

Utente: migliorare UI/UX Select+Textarea con Filament 5 `Section` invece di `Fieldset`.

## Canon invariato

- Select + Textarea **sempre** visibili
- `OTHER_OPTION_KEY = ''`; note required solo se `selectIsOther`
- Trait non setta heading/label (D-1); host → `heading($label)`


### `bmad/stories/5.147-hydrate-sync-ratings-form-data.story.md` — Story Rating/5.147: pass-through pivot generico nel trait


# Story Rating/5.147: pass-through pivot generico nel trait

## Perché

`CompilaIndennitaResponsabilita.php` (unico consumer reale di `RatingsFormCallerContract`)
duplicava, solo parzialmente e con un bug, logica che è generica a **qualunque** host che
consumi `getRatingsFormSchema()`:

- `fillFormWithInitialData()`: leggeva solo `pivot.value` dal record, mai `pivot.note` -
  la nota scritta dall'utente spariva silenziosamente al reload del form.
- `save()`: scriveva solo `value`, con `is_numeric($value) ? $value : 0`: l'opzione
  «altro» (form state `''`) o uno stato non numerico venivano castati a `0`, indistinguibile
  da un voto reale zero e capace di rompere `HasRatingValuesFilter` (D-8, story 5.141).

Questo è esattamente il blocker che la story IR/5.140 aveva già isolato e lasciato

### `bmad/stories/5.148-fieldset-always-visible-two-columns.story.md` — Story Rating/5.148: Fieldset, sempre affiancati, 2 colonne


# Story Rating/5.148: Fieldset, sempre affiancati, 2 colonne

> Nota: **5.147** è riservata a `hydrate-sync-ratings-form-data` (peer). Questa UI = **5.148**.

## GitHub

https://github.com/laraxot/module_rating_fila5/issues/66

## Perché

Utente: textarea **sempre** affianco al select; blocco a 2 campi **occupa 2 colonne**;
ok Fieldset o Section: scelta **Fieldset**.

## Spec applicata

```php
return Fieldset::make()
    ->columnSpan(2)
    ->schema([$select, $note]); // columns(2) da setUp; nessun ->visible() sulla note

### `bmad/stories/5.149-compila-vs-trait-reusable-boundary.story.md` — Story Rating/5.149: pezzi riutilizzabili, non tutto


# Story Rating/5.149: pezzi riutilizzabili, non tutto

## Perché

Utente: in `CompilaIndennitaResponsabilita.php` ci sono cose che **probabilmente**
dovrebbero stare in `HasRatingsTrait`: pezzi riutilizzabili, BMAD + second brain.

Non significa spostare tutto: significa **separare generale e particolare** (canon 5.92 / 5.147).

## Mappa attuale (post-5.147)

| Pezzo in Compila | Dove vive | Motivo |
|------------------|-----------|--------|
| `hydrateRatingsFormData` / `syncRatingsFormData` | **trait** ✅ | Ogni host fill/save stesso pivot value+note |
| `getRatingsFormSchema` / `buildRatingComponent` / Fieldset | **trait** ✅ | Schema da righe `ratings` |
| `getRatingsWhere` / `ratingFormFields` / `ratingFieldName` | **trait** ✅ | Query e naming |
| `getRatingsForYear()` thin wrapper | ho

### `bmad/stories/5.151-human-validation-attribute.story.md` — Story Rating/5.151: validation attribute umano


# Story Rating/5.151: validation attribute umano

## GitHub

https://github.com/laraxot/module_rating_fila5/issues/68

## Perché

Select vuoto → path tecnico nel messaggio. Causa: `hiddenLabel()` senza `validationAttribute()`.

## Spec applicata

- Select/TextInput: `validationAttribute(formFieldLabel($rating))`
- Textarea note: `trans('rating::fields.note_for', ['label' => …])` → «Nota (Ruolo)»
- `getRatingsValidationAttributes` → `formFieldLabel` su BaseRating
- D-1: nessun `->label()` UI

## AC


### `bmad/stories/5.152-note-required-when-other.story.md` — Story Rating/5.152: note required on «altro» (bug reale)


# Story Rating/5.152: note required on «altro» (bug reale)

## Perché

Utente: seleziono «altro» ma la Textarea **non** è obbligatoria: richiesto da tempo;
i test esistenti verificavano solo `instanceof Closure`, non il comportamento.

## Root cause (verificata)

1. Select con figli applicava ancora `->rules(RuleEnum)` tipo `numeric|min:0|max:5`.
   Valore sentinella `other` **non è numeric** → validazione Select falliva prima
   che la note potesse risultare obbligatoria.
2. Path `Get`: vedi supersede in **Rating/5.156**: `isAbsolute: true` era la
   diagnosi intermedia **sbagliata** (toglieva il prefisso `data.` del form).
   Canon corretto: `$get($select)` passando il **Component** Select.
3. Test note: solo «c’è una Closure su required», mai valutazione con Get stub.

## Fix


### `bmad/stories/5.152-select-required.story.md` — Story Rating/5.152: Select required


# Story Rating/5.152: Select required

## Perché

Istruzione diretta dell'utente 2026-09-16: "il select deve essere obbligatorio, se
selezioni altro deve essere obbligatoria la textarea". La seconda metà è già
implementata e corretta (`Textarea::required(fn (Get $get) => self::selectIsOther($get($field)))`).
La prima metà no: in `HasRatingsTrait::buildRatingComponent()` il `Select` ha
`->nullable()` e un `//->required()` commentato, mai attivato: un requisito noto ma
dimenticato, non un'omissione di design.

Coerente con `CompilaIndennitaResponsabilita::ensureMinimumPositiveRatings()`, che già
impone un minimo di criteri valorizzati: un criterio con figli che resta senza risposta
non dovrebbe essere permesso silenziosamente a livello di singolo campo.

## Cosa cambiare

```php
$select = S

### `bmad/stories/5.156-select-required-note-get-component.story.md` — Story Rating/5.156: Select required + note on «altro» (Get path fix)


# Story Rating/5.156: Select required + note on «altro» (Get path fix)

## Perché

Utente: *il select deve essere obbligatorio, se selezioni altro deve essere obbligatoria
la textarea*.

Il Select aveva già `->required()` e `Rule::in` (5.152), ma la note **non** scattava a
runtime su Compila (`statePath('data')`).

## Root cause

`->required(fn (Get $get) => selectIsOther($get($field, isAbsolute: true)))` risolva il
path come `ratings.{id}.pivot.value` **senza** il prefisso `data.` del form → Get non
trova il Select → `null` → `selectIsOther` false → Textarea mai obbligatoria.

## Fix

```php

### `bmad/stories/5.157-phpstan-rating-pivot-get-test.story.md` — Story Rating/5.157: PHPStan pivot e test Get


# Story Rating/5.157: PHPStan pivot e test Get

## Obiettivo

Portare `phpstan analyse Modules/Rating` a zero errori correggendo i tipi reali,
senza baseline, ignore, modifica della configurazione o alterazione del comportamento.

## Acceptance criteria

- [x] `BaseRating` dichiara il pivot Eloquent concreto usato da `hydrateRatingsFormData()`.
- [x] Il test del requisito della Textarea restituisce un `Get` reale tipizzato.
- [x] PHPStan del modulo è verde.
- [ ] Il test Pest pertinente è verde, se l'ambiente lo consente: DB `10.100.200.53:3306`
      irraggiungibile, skip ambientale (vedi sotto), non un fallimento del fix.
- [x] L'esito verificato e le eventuali limitazioni sono riportati qui.

## Evidenza iniziale

Run: `cd laravel && php -d memory_limit=2G ./vendor/bin/phpstan analyse 

### `bmad/stories/5.158-pest-gate-mandatory-standing-order.story.md` — Rating/5.158: puntatore


# Rating/5.158: puntatore

SSoT: [`Xot/5.158-pest-gate-mandatory-standing-order`](../../../../Xot/docs/bmad/stories/5.158-pest-gate-mandatory-standing-order.story.md).

Verifica locale: `HasRatingsTraitOtherOptionTest` (select required + note su `other`).

### `bmad/stories/5.162-clear-ratings-scoped-to-model-id.story.md` — Story Rating/5.162: Svuota/sync scoped a un solo record


# Story Rating/5.162: Svuota/sync scoped a un solo record

## Perché

Utente 2026-09-16: «hai ucciso tutti i record !! dovevi solo azzerare quelli
riferiti a quel record !!»

`rating_morph` ha due forme di `model_type` (alias `indennita_responsabilita` e
FQCN). `updateExistingPivot` via `ratings()` vede **solo** l'alias. Effetti:

1. i dati reali spesso stanno sul FQCN e restano orfani / inconsistenti
2. al reload, `syncRatingsWhere` + `js(reload)` creava pivot alias **vuoti**
3. rischio percepito di wipe globale se lo scope non e' esplicito su `model_id`

## Fix (aggiornato)

1. `HasRatingsTrait::clearEvaluation()`: `ratingMorphs()->update([value=>null, note=>null])`
   sul **solo** `model_id` corrente (alias+FQCN). Niente `delete()`, niente attach.
2. `clearRatingsFormData()`: alias BC 

### `bmad/stories/5.226-ratings-table-pdf-component.story.md` — 5.226: Ratings table PDF: estrarre in componente Blade riutilizzabile nel modulo Rating


# 5.226: Ratings table PDF: estrarre in componente Blade riutilizzabile nel modulo Rating

## Sintomo

Lo stesso blocco HTML della tabella ratings è duplicato in **8 file PDF**
(spread tra Ptv e IndennitaResponsabilita):

| File | Note |
|------|------|
| `Ptv/resources/views/scheda/index/pdf.blade.php` | ha `getNoteHtml()` inline |
| `IndennitaResponsabilita/resources/views/scheda/index/pdf.blade.php` | colonna note a parte |
| `IndennitaResponsabilita/resources/views/scheda/show/pdf.blade.php` | colonna note a parte |
| `IndennitaResponsabilita/resources/views/indennita_responsabilita/index/pdf.blade.php` | colonna note a parte |
| `IndennitaResponsabilita/resources/views/indennita_responsabilita/show/pdf.blade.php` | colonna note a parte |
| `IndennitaResponsabilita/resources/views/act

### `bmad/stories/5.229-ratingdata-getxlsfields-move.md` — 5.229: `HasRatingsTrait::ratingXlsFields` → `RatingData::getXlsFields`


# 5.229: `HasRatingsTrait::ratingXlsFields` → `RatingData::getXlsFields`

## Perché (architettura)

1. `RatingData` è il data layer del dominio rating: `getXlsFields`
   (contratto del sistema Xot exporter) ci appartiene.
2. `HasRatingsTrait` è un god-object (~700 righe): relazioni, mutatori,
   form, export. `ratingXlsFields` non è relazionale → non è sua casa.
3. Il wrapper attuale `RatingData::getXlsFields → HasRatingsTrait::ratingXlsFields`
   è un'indirezione inutile ( doppia SSoT).
4. `getXlsFields` è il nome canonico del contratto export (XotBaseExporter).
   Toglierlo dal trait evita il collision warning con il contratto Resource.
5. Firma con `$ratingClass` esplicito = onesta (il default `Rating::getClassName()`
   lancia `RuntimeException` in contesto statico: documentato come t

### `bmad/stories/5.231-stale-callers-after-ratingdata-move.story.md` — 5.231: Bug: caller lasciati sul trait dopo mossa a RatingData


# 5.231: Bug: caller lasciati sul trait dopo mossa a RatingData

## Perché (standing order)

«migliorare il migliorabile» + «bug/trappole → BMAD». Swarm ha spostato
`formFieldLabel` / `ratingFieldName` / path in `RatingData` senza sweep completo
dei caller.

## Trappole osservate (Pest)

| # | Sintomo | Causa | Fix |
|---|---------|-------|-----|
| 1 | `Call to undefined method IndennitaResponsabilita::ratingFieldName()` | Compila `getTot`: `$record::ratingFieldName($valueField)`: static sul **model host** | `RatingData::ratingFieldName($valueField)` |
| 2 | Test `HasRatingsTrait::formFieldLabel` → undefined | Metodo rimosso dal trait | `RatingDataFormFieldLabelTest` → `RatingData::formFieldLabel` |
| 3 | Docs BMAD contraddittorie (trait vs Data come SSoT helper) | Story parallele non con

### `bmad/stories/5.233-formfieldlabel-ratingcontract-typehint.story.md` — 5.233: `formFieldLabel(RatingContract $rating)`: type-hint sul contratto


# 5.233: `formFieldLabel(RatingContract $rating)`: type-hint sul contratto

## Perche' (ordine PO diretto)

> "piuttosto di `public static function formFieldLabel(BaseRating $rating)`
> avrei fatto `public static function formFieldLabel(RatingContract $rating)`"

## Fatto

- `RatingData::formFieldLabel` ora riceve `RatingContract $rating`:
  ```php
  public static function formFieldLabel(RatingContract $rating): string
  {
      return strip_tags((string) ($rating->txt ?? $rating->title));
  }
  ```
- Usato da `DecoratesRatingFormFields`, da
  `RatingData::criteriaToXlsFields` e da `HasRatingsTrait` interna
  (`self::` host → `RatingData::`).

### `bmad/stories/5.233-rating-wiki-agents-merge-markers.story.md` — 5.233: Rating `docs/wiki/AGENTS.md` (merge markers)


# 5.233: Rating `docs/wiki/AGENTS.md` (merge markers)

> **Nota numerazione:** esiste anche `5.233-formfieldlabel-ratingcontract-typehint.story.md`
> (codice PHP). Questa story è solo wiki/bootstrap agenti.

## Perché

Marker `<<<<<<< HEAD` / `=======` / `>>>>>>> laraxot/dev` e copie intere duplicate
rompono il bootstrap LLM wiki e violano DRY (collisione `agents.md` / `AGENTS.md`).

## Acceptance criteria

- [x] Zero marker di conflitto in `docs/wiki/AGENTS.md`
- [x] Un solo corpo canonico (niente triplicazioni del template Karpathy)
- [x] Frontmatter YAML valido
- [x] Link a [Module Rules Index](../../wiki/rules/index.md)
- [x] Link project wiki agent: solo `AGENTS.md` (convenzione root uppercase), non doppio `agents.md`
- [x] `rules/INDEX.md` rimosso se duplicato di `rules/index.md`


### `bmad/stories/5.234-bmad-stories-dimenticate-process-fix.story.md` — 5.234: Perche' sono mancate le BMAD stories durante il refactor? (introsp.)


# 5.234: Perche' sono mancate le BMAD stories durante il refactor? (introsp.)

> **Follow-up 2026-09-23:** root cause orchestratore *verify-only* approfondita in
> [`5.239`](./5.239-orchestrator-forgot-bmad-stories-root-cause.story.md) + gap story
> `5.235`–`5.238` create nello stesso turno.
## Il sintomo (repo)

Durante il refactor `HasRatingsTrait` → `RatingData` la **sessione orchestratore
(main agent) faceva verifica/esplorazione senza produrre story BMAD proprie**,
delegando "tutto" all'agente swarm `devin`. Risultato osservato dal PO:

> «crea tutte le bmad stories mancanti, e devi capire anche perche' ti sei
> dimenticato di fare le bmad stories e correggere questo tuo errore»

Le stories effettive (5.229-5.233 + consolidation + move + sweep) le ha scritte
**l'agente worker**, non 

### `bmad/stories/5.234-rating-docs-merge-markers.story.md` — 5.234: Marker `<<<<<<<` residui in docs Rating


# 5.234: Marker `<<<<<<<` residui in docs Rating

## Perché

Standing order «migliorare il migliorabile + bug/trappole → BMAD».
Scan post-5.231: codice export/form CLEAN; docs Rating ancora con conflict markers.

## Scope

File con marker (verificato `rg '<<<<<<'`):

- `docs/wiki/AGENTS.md`: già ripulito in sessione (zero marker)
- `docs/index.md`
- `docs/README.md`
- `docs/bmad/README.md`
- eventuali altri sotto `Modules/Rating/docs` (non `historical/`)

Fuori scope: Xot/UI historical e liste intentionali di conflitti.


### `bmad/stories/5.234-ratingdata-ratingclass-required-revert-backtrace.story.md` — 5.234: revert backtrace-resolve: `$ratingClass` torna required


# 5.234: revert backtrace-resolve: `$ratingClass` torna required

> **Nota numerazione (2026-09-23):** tre file `5.234` sul disco, stesso momento, tre topic distinti: nessuna vera collisione di contenuto, solo di prefisso: questo (`$ratingClass` required, codice), [`5.234-bmad-stories-dimenticate-process-fix`](./5.234-bmad-stories-dimenticate-process-fix.story.md) (introspezione sul perche' mancavano le story: stesso tema del mio "Perche' questa story esiste" sotto, convergenza indipendente), [`5.234-rating-docs-merge-markers`](./5.234-rating-docs-merge-markers.story.md) (pulizia marker merge nei docs, non correlato). `story_id` reso univoco (`5.234-ratingclass-required-revert`) per non collidere nell'indice.

## Collisione di numero story (nota di processo)

Creata originariamente come `

### `bmad/stories/5.237-ratingdata-export-ssot-architecture-reconcile.story.md` — 5.237: Docs/sprint obsoleti vs codice RatingData


# 5.237: Docs/sprint obsoleti vs codice RatingData

## Bug documentale (trappola)

Dopo la mossa, sprint e story `done` ancora dicevano:

- «`criteriaToXlsFields` resta nel trait»
- «formFieldLabel / path restano nel trait» (5.228 sprint)
- «`ratingXlsFields` su HasRatingsTrait» (18.60 sprint)

**Codice vero:** tutto in `RatingData` (`getXlsFields`, `criteriaToXlsFields`,
helpers). Trait = solo host (relazioni / form schema / hydrate).

## Fix

1. Canon unico: `architecture/rating-entity-helpers-home-in-ratingdata.md`
2. `form-field-label-and-xls-path-home.md` = superseded (già amendato)
3. Sprint-status: note correttive su 1702/1706/1708 (vedi riga 5.237)
4. Story `rating-xls-fields-move` / `18.60`: leggere con caveat «pre-consolidation»

### `bmad/stories/5.238-rating-export-early-stories-supersede.story.md` — 5.238: Bonifica story zombie (ready-for-dev ma codice già fatto)


# 5.238: Bonifica story zombie (ready-for-dev ma codice già fatto)

## Perché

Tre story restavano `ready-for-dev` mentre l’implementazione è in `RatingData`
(5.229 / move / statics). Rischio: un agente riapre lavoro già shippato.

## Superseded → pointer a SSoT

| Zombie | Sostituita da |
|--------|----------------|
| `rating-export-fields-reusable.story.md` | `5.229` + `rating-xls-fields-move-to-ratingdata` |
| `rating-getxlsfields-relocation.story.md` | `5.229` + move |
| `rating-data-export-methods.story.md` | `rating-statics-to-ratingdata-consolidation` |
| `rating-xls-export-spread-vs-array-merge.story.md` | IR Resource spread (chiusura qui) |

## AC

- [x] Status zombie → `superseded` (frontmatter aggiornato nei file)

### `bmad/stories/5.239-orchestrator-forgot-bmad-stories-root-cause.story.md` — 5.239: Perché ho dimenticato le BMAD stories (e come non ripetere)


# 5.239: Perché ho dimenticato le BMAD stories (e come non ripetere)

## Sintomo (ordine PO)

> «crea tutte le bmad stories mancanti, e devi capire anche perche' ti sei
> dimenticato di fare le bmad stories e correggere questo tuo errore»

## Root cause (mia, orchestratore)

1. **Modalità verify-only**: davanti a pezzi `04.md` già “fatti” sul disco,
   rispondevo «conforme» **senza** aprire story di verifica/chiusura.
   Verificare è lavoro → richiede story (o aggiornamento story esistente).
2. **Delega implicita allo swarm**: assumevo che Devin/worker avesse già
   coperto BMAD; non aggiornavo sprint/story col **mio** esito di gate.
3. **Prompt a pezzi (69–76, 79–83, …)**: trattavo ogni citazione come Q&A,
   non come task BMAD. Violazione standing order #1 e memoria
   `bmad-story-then-

### `bmad/stories/5.240-ratingcontract-closures-not-baserating.story.md` — 5.240: `fn (RatingContract $rating)` ovunque (04.md 97–101)


# 5.240: `fn (RatingContract $rating)` ovunque (04.md 97–101)

## Perché

La regola non è solo sulle signature pubbliche degli helper: vale anche sulle
**closure** e sui callback host (`decorateRatingField`). Tipizzare `BaseRating`
nelle lambda riaccoppia al concreto del modulo Rating.

## Fatto

- `RatingData::getXlsFields` reject → `RatingContract`
- `HasRatingsTrait` reject / mapWithKeys / `buildRatingComponent` → `RatingContract`
- `RatingsFormCallerContract::decorateRatingField` + Compila
- Compila `getTot` filter + `recalculateRatingFields` phpdoc `Collection<int, RatingContract>`
  (bridge IR: `Assert::allIsInstanceOf(..., Rating::class)` verso Eloquent Collection)
- Rule wiki aggiornata (closure + decorate)
- Indice `5.235` aggiornato

## AC

### `bmad/stories/5.240-ratingdata-wiki-memory-sweep.story.md` — 5.240: Memory wiki che contraddicevano lo stato finale del codice


# 5.240: Memory wiki che contraddicevano lo stato finale del codice

## Sintomo (second brain difettoso)

La canon architettura e il codice erano stati allineati (5.237, revert 5.234),
ma **4 memory wiki in `bashscripts/ai/wiki/memories/` dicevano ancora il vecchio
verdetto**. QMD/rilettura di domani → risposte errate su RatingData.

## Memory obsolete (e relative bug)

| Memory | Verdetto obsoleto | Codice vero |
|--------|-------------------|-------------|
| `hasratings-trait-vs-rating-data.md` | helper (`ratingXlsValuePath`, `formFieldLabel`) **restano nel trait**; getClassName limitation via backtrace asset | helper **in `RatingData`** con `RatingContract`; no backtrace |
| `rating-xls-fields-catalog-in-trait.md` | catalogo in `HasRatingsTrait::ratingXlsFields` (~62%), non RatingData 

### `bmad/stories/5.241-prefer-contracts-over-abstract-classes-second-brain.story.md` — 5.241: Propagare «contratti, non astratte» nel second brain


# 5.241: Propagare «contratti, non astratte» nel second brain

## Perché

Ordine PO: aggiungere la regola a rules / skills / memories on-demand e second brain,
non lasciarla solo in un file Rating.

## Deliverable

| Layer | Path |
|-------|------|
| Rule | `bashscripts/ai/wiki/rules/prefer-contracts-over-abstract-classes.md` (= `docs/wiki/rules/` via symlink) |
| Skill | `bashscripts/ai/wiki/skills/prefer-contracts-over-abstract-classes.md` + `…/SKILL.md` |
| Memory | `bashscripts/ai/wiki/memories/prefer-contracts-over-abstract-classes.md` |
| Cursor on-demand | `bashscripts/ai/wiki/rules-on-demand/prefer-contracts-over-abstract-classes.mdc` |
| Rating pointer | `rules-on-demand/rating-contract-over-baserating.mdc` + module rule aggiornata |
| TRIGGER_MAP | riga ampliata |
| Indice 5.235

### `bmad/stories/5.242-close-ratingcontract-closures-and-align-index.story.md` — 5.242: Chiusura formale 5.240 (domani, 10–15 min)


# 5.242: Chiusura formale 5.240 (domani, 10–15 min)

## Perché

Codice + Pest/PHPStan della sessione 2026-09-23 sono verdi, ma il file
`5.240-ratingcontract-closures-not-baserating.story.md` può risultare ancora
`in-progress` e collidere con `5.240-ratingdata-wiki-memory-sweep`. L’indice
`5.235` già marca L97–101 done: rischio di ripartire da zero.

## AC

- [ ] `5.240-ratingcontract-closures` → `status: done`, AC PHPStan `[x]`
- [ ] Secondo file `5.240-*` → `story_id` univoco o `superseded` con pointer
- [ ] Re-run rapido: Pest decorate/formFieldLabel + PHPStan Compila/RatingData/trait = 0
- [ ] Sprint riga 5.240 = done; questa 5.242 = done

### `bmad/stories/5.242-handoff-ratingcontract-swarm-verification.story.md` — 5.242: Handoff sessione: verifica reale + chiusura gap residui


# 5.242: Handoff sessione: verifica reale + chiusura gap residui

## Perché

Sessione di sola **verifica e consolidamento** in parallelo a uno swarm attivo
sullo stesso task (RatingContract vs BaseRating). Nessun codice PHP toccato
(tutti i file target erano lockati da `Agent: 5.240`). Lavoro: ri-verificare i
gate dichiarati "done" dai peer (non fidarsi della sola dichiarazione,
[[regola-senza-test-regredisce]]), risolvere una collisione live con un
secondo peer (`Agent: 5.241`) sullo stesso identico task, e chiudere un
piccolo gap di coerenza `sprint-status.yaml` trovato nel percorso.

## Fatto (verificato con evidenza reale, non per dichiarazione)

1. **Pest 5.234** ri-eseguito e letto per intero: `41 passed (108 assertions)`,
   `Duration: 509.83s`, 8 file target tutti `PASS`. Log:
   

### `bmad/stories/5.243-sprint-architecture-post-ratingdata-residual.story.md` — 5.243: Second brain ancora «trait» dopo mossa a RatingData


# 5.243: Second brain ancora «trait» dopo mossa a RatingData

## Perché

`5.237` ha iniziato il reconcile, ma note sprint storiche (~1702–1708) e il corpo
di `architecture/rating-xls-fields-reusable.md` / header **18.60** possono ancora
descrivere `HasRatingsTrait::ratingXlsFields` / `criteriaToXlsFields` nel trait.
Domani un agente che parte dallo sprint ricostruisce la facade merda.

## AC

- [ ] Canon unico citato in cima a `rating-xls-fields-reusable.md` (superseded → pointer)
- [ ] Nota amend su `18.60` story: catalogo ora in `RatingData`
- [ ] Sprint: commenti correttivi sulle righe obsolete (o riga «caveat post-5.243»)
- [ ] `rg ratingXlsFields` in `Modules/Rating/docs` → solo storici marcati

### `bmad/stories/5.244-continuazione-domani-post-prompt-04-pack.story.md` — 5.244: Pack «continua domani» (post-04)


# 5.244: Pack «continua domani» (post-04)

## Perché

Prompt `04.md` è coperto da `5.235` (done), ma gli indici `continuazione-domani.md`
Rating/IR sono ancora generici 2026-09-22 e fuorvianti. Domani serve **un solo
ordine di attacco** senza rileggere tutto lo swarm.

## Ordine di lavoro (domani)

| P | Story | Modulo | Obiettivo |
|---|-------|--------|-----------|
| P0 | `5.242` | Rating | Chiudere formalità 5.240 + allineare 5.235 |
| P0 | Xot `5.163` | Xot | Lazy export rispetta `path => title` |
| P1 | Xot `5.175` | Xot | Riga TRIGGER_MAP export ratings |
| P1 | IR `5.246` | IR | Smoke manuale + chiudere handoff 5.176 |
| P1 | `5.243` | Rating | Sprint/architecture note ancora trait-centric |
| P2 | `5.245` | Rating | Verificare/chiudere 18.59 harness |
| P2 | `5.226` | Rating | Com

### `bmad/stories/5.245-ratings-by-id-hoststub-harness-verify.story.md` — 5.245: 18.59 harness: verify o chiudi


# 5.245: 18.59 harness: verify o chiudi

## Perché

Story `18.59` resta `ready-for-dev` mentre Pest `HasRatingsTraitRatingsByIdTest`
risulta già verde (fail-soft `getClassName` da fixture Tests\). Domani evita
lavoro fantasma: o AC done, o gap reale documentato.

## AC

- [ ] Eseguire Pest `HasRatingsTraitRatingsByIdTest` e annotare exit/count
- [ ] Se verde: `18.59` → done + nota fixture; questa 5.245 → done
- [ ] Se rosso: lista fallimenti + fix minimo (no rewrite accessor senza story)

### `bmad/stories/5.248-rating-contract-on-demand-specific-propagate.story.md` — 5.248: Propagazione "RatingContract non BaseRating" (layer specifico Rating)


# 5.248: Propagazione "RatingContract non BaseRating" (layer specifico Rating)

## Sintomo

Ordine PO (prompts/04.md): *"tipizzare `RatingContract`, non `BaseRating`, non classi
astratte ma contratti, aggiungilo alle tue rules on demand, alle tue skills on demand
e alle tue memories on demand e al tuo second brain"*.

Il peer (5.241) ha coperto il layer **generalizzato**
(`prefer-contracts-over-abstract-classes.*`). La propagazione **specifica Rating**
era coperta solo dal pointer `rules-on-demand/...mdc` citato in 5.241: non dai file
contenuto vero.

## Deliverable (creati qui, sisi file specifici Rating)

| Layer | Path | Stato |
|-------|------|-------|
| Rule on-demand | `bashscripts/ai/wiki/rules-on-demand/rating-contract-over-baserating.mdc` | ✅ creato |
| Skill on-demand | `bashscr

### `bmad/stories/5.249-close-5240-ratingcontract-children-baserating-not-ratingcontract.story.md` — 5.249: swarm phpstan-D (Incentivi/IndennitaResponsabilita/Rating), chiusura residuo 5.240


# 5.249: swarm phpstan-D (Incentivi/IndennitaResponsabilita/Rating), chiusura residuo 5.240

## Contesto

Task swarm: `phpstan analyse Modules/Rating` (comando canonico, no ignore/baseline),
assegnato in coda a un subagent responsabile di 3 moduli disgiunti (Incentivi,
IndennitaResponsabilita, Rating). Run reale (non fidato sulla memoria):

```
cd laravel && php -d memory_limit=-1 vendor/bin/phpstan analyse Modules/Rating --no-progress
```

**Prima: 4 errori.**

```
app/Models/Traits/HasRating.php:86
  getArrayRatingsWithImage() should return array<int, non-empty-array<string, mixed>>
  but returns array<non-empty-array<string, mixed>>.               [return.type]
  (riportato 2 volte: contesto RatingPhpstanTraitProbe + HasRatingHostStub)

### `bmad/stories/5.99-select-altro-note-obbligatoria.story.md` — Story Rating/5.99


# Story Rating/5.99

## GitHub

| | |
|--|--|
| Repo | [`laraxot/module_rating_fila5`](https://github.com/laraxot/module_rating_fila5) |
| Design | https://github.com/laraxot/module_rating_fila5/issues/57 |
| Implementazione | https://github.com/laraxot/module_rating_fila5/issues/58 |
| Discussion | https://github.com/laraxot/module_rating_fila5/discussions/59 |
| D-8 | https://github.com/laraxot/module_rating_fila5/issues/60 |
| Consumer IR | https://github.com/provtv/module_indennitaresponsabilita_fila5/issues/36 |

Non correlata: #54 (reorder).

## Claim

- **Docs-only** finché non c’è lock sul trait PHP.
- Lock proposto: `bashscripts/lock/rating-5.99-*`

### `bmad/stories/auditcoverage-reinjection-legacy.story.md` — auditcoverage-reinjection-2026-09-24

# auditcoverage-reinjection-2026-09-24

## Perché

Richiesta utente: sistemare le segnalazioni PHPStan (partite da
`RatingData::criteriaToXlsFields()` mancante) analizzando a fondo, BMAD + second brain.

## Finding

1. `RatingData::criteriaToXlsFields()` e gli altri helper entità: già ripristinati
   da `phpstan-modules-2026-09-24` (claude-opus-phpstan). PHPStan sul test: `[OK]`.
2. Run completa `phpstan analyse Modules` delle 20:36: **16 file_errors**, tutti
   `staticMethod.notFound` in `tests/AuditCoverage/0NN-AuditBridgeTestNNN.php`
   (`self::assertTrue()` su classe `final` che non estende TestCase).
3. Root cause: i file sono **tracciati** (commit `223dde0` "Check & fix styling",
   07:42) e presenti su `laraxot/dev`. La story precedente li aveva rimossi con `rm`
   (done alle 20:32)

### `bmad/stories/auditcoverage-reinjection.story.md` — auditcoverage-reinjection-2026-09-24

# auditcoverage-reinjection-2026-09-24

## Perché

Richiesta utente: sistemare le segnalazioni PHPStan (partite da
`RatingData::criteriaToXlsFields()` mancante) analizzando a fondo, BMAD + second brain.

## Finding

1. `RatingData::criteriaToXlsFields()` e gli altri helper entità: già ripristinati
   da `phpstan-modules-2026-09-24` (claude-opus-phpstan). PHPStan sul test: `[OK]`.
2. Run completa `phpstan analyse Modules` delle 20:36: **16 file_errors**, tutti
   `staticMethod.notFound` in `tests/AuditCoverage/0NN-AuditBridgeTestNNN.php`
   (`self::assertTrue()` su classe `final` che non estende TestCase).
3. Root cause: i file sono **tracciati** (commit `223dde0` "Check & fix styling",
   07:42) e presenti su `laraxot/dev`. La story precedente li aveva rimossi con `rm`
   (done alle 20:32)

### `bmad/stories/cleanup-rating-legacy.story.md` — Story: Cleanup Rating Module


# Story: Cleanup Rating Module

## BMAD Method Applied
- **Scale**: Feature/module (Rating)
- **Impact**: Rating system, RatingResource, RatingPolicy, RatingFilter
- **Quality Gates**: PHPStan, Pint, Rating-specific quality checks

## Tasks
1. **Understand** — Review Rating module structure, RatingResource, RatingPolicy
2. **Plan** — Identify duplicate Rating files, optimize Rating table, fix PHPStan issues
3. **Implement** — Clean up Rating artifacts, fix table column names, remove dead code
4. **Verify** — Run `phpstan analyse Modules/Rating`, `pint`, `phpmd`
5. **Document** — Update sprint-status.yaml, add to docs/bmad-stories

## References
- Rating/docs/architecture.md
- Rating/docs/INDEX.md
- Rating/Comments and reviews handling

### `bmad/stories/cleanup-rating.story.md` — Story: Cleanup Rating Module


# Story: Cleanup Rating Module

## BMAD Method Applied
- **Scale**: Feature/module (Rating)
- **Impact**: Rating system, RatingResource, RatingPolicy, RatingFilter
- **Quality Gates**: PHPStan, Pint, Rating-specific quality checks

## Tasks
1. **Understand**: Review Rating module structure, RatingResource, RatingPolicy
2. **Plan**: Identify duplicate Rating files, optimize Rating table, fix PHPStan issues
3. **Implement**: Clean up Rating artifacts, fix table column names, remove dead code
4. **Verify**: Run `phpstan analyse Modules/Rating`, `pint`, `phpmd`
5. **Document**: Update sprint-status.yaml, add to docs/bmad-stories

## References
- Rating/docs/architecture.md
- Rating/docs/INDEX.md
- Rating/Comments and reviews handling

### `bmad/stories/cluster-3-rating-xot-phpstan-l10.story.md` — Cluster 3: PHPStan L10 Rating + Xot


# Cluster 3: PHPStan L10 Rating + Xot

## Context

This cluster is part of the PHPStan L10 fleet remediation swarm. Cluster 3 focuses on two important modules:
- **Rating**: 13 errors, all false positives (alreadyNarrowedType from PHPDoc)
- **Xot**: Large module (338 files), full-tree scan timeout, requires scoped strategy

## Scan Results: Rating Module

**Status**: Complete (13 errors found)

| File | Errors | Type | Category |
|------|--------|------|----------|
| app/Actions/HasRating/GetSumByModelRatingIdAction.php | 1 | is_numeric() narrowed type | Production |
| app/Models/BaseRating.php | 1 | === comparison always false | Production |
| app/Models/Policies/BaseRatingMorphPolicy.php | 1 | boolean not always false | Production |
| app/Models/Traits/HasRating.php | 3 | instanceof alw

### `bmad/stories/conflict-marker-resolution-phpstan-bootstrap.story.md` — Conflict marker resolution: PHPStan bootstrap unblock (story 8.23)


# Conflict marker resolution: PHPStan bootstrap unblock (story 8.23)

## Scopo

PHPStan bootstrap fallisce con `syntax error, unexpected token "<<"` per via
di merge conflict marker (`<<<<<<< HEAD / ======= / >>>>>>> laraxot/dev`)
committati in 16 file Rating module, bloccando l'audit L10 fleet.

Risolvere i marker nei 4 file PHP critici (BaseRating, policy, trait, action)
per ripristinare bootstrap e abilitare l'esecuzione parallela dell'analisi.

## Scoperta

**File con marker:**
1. PHP (critico, blocca bootstrap):
   - `app/Models/BaseRating.php:250`: `resolveSelectedChild()`, null check
   - `app/Models/Policies/BaseRatingMorphPolicy.php:81`: policy guard
   - `app/Models/Traits/HasRating.php:7, 36, 54`: relazione + accessor
   - `app/Actions/HasRating/GetSumByModelRatingIdAction.php`

### `bmad/stories/continuazione-domani.md` — Rating: Continuazione Domani


# Rating: Continuazione Domani

**SSoT pack:** [`5.244-continuazione-domani-post-prompt-04-pack.story.md`](./5.244-continuazione-domani-post-prompt-04-pack.story.md)

## Stato (2026-09-23)

- Prompt `04.md` refactor RatingData / RatingContract: **coperto** (indice IR `5.235`)
- Codice: `RatingData::getXlsFields` corpo reale; helper su `RatingContract`; no `TraitName::static`

## Domani (ordine)

1. **P0** [`5.242`](./5.242-close-ratingcontract-closures-and-align-index.story.md): chiudi formalità 5.240
2. **P1** [`5.243`](./5.243-sprint-architecture-post-ratingdata-residual.story.md): sprint/architecture stale
3. **P2** [`5.245`](./5.245-ratings-by-id-hoststub-harness-verify.story.md): 18.59 harness
4. Coordinare Xot [`5.247`](../../../../Xot/docs/bmad/stories/5.247-tomorrow-pack-export-la

### `bmad/stories/continuazione-domani.story.md` — Continuazione domani


# Continuazione domani

TODO: story description

### `bmad/stories/devin-session-bmad-gaps-root-cause.story.md` — Story: Perché Devin ha mancato story BMAD in questa sessione (root cause propria)


# Story: Perché Devin ha mancato story BMAD in questa sessione (root cause propria)

**Status**: done
**Modulo**: Rating (processo)
**Related**: `5.234-bmad-stories-dimenticate-process-fix.story.md` · `5.239-orchestrator-forgot-bmad-stories-root-cause.story.md` · `rating-statics-to-ratingdata-consolidation.story.md` · `../../../../../../bashscripts/ai/wiki/memories/orchestrator-must-own-bmad-story.md`

## Sintomo

Ordine PO: «crea tutte le bmad stories mancanti, e devi capire anche perche'
ti sei dimenticato di fare le bmad stories e correggere questo tuo errore».

Lo swarm ha già analizzato il proprio pattern (5.234/5.239: verify-only +
delega implicita). Questa story documenta le **mie** cause specifiche -
diverse, e additive.

## Audit sessione (fatto vs story)

| Lavoro | Copertura |


### `bmad/stories/docs-filename-no-date-bonifica-rating.story.md` — Rating: .md senza data/timestamp nel nome (batch trovato 2026-09-22)


# Rating: .md senza data/timestamp nel nome (batch trovato 2026-09-22)

## Perche'

Direttiva utente questa sessione: nessun filename `.md` con data o timestamp.
Stesso batch di lavoro di [[docs-filename-no-date-bonifica-xot]] (Xot),
perimetro Rating.

## Scope

- `docs/redundancy-audit-rating.md`
- `docs/copilot-redundancy-audit.md`
- `docs/stories/phpstan-fleet-fix.story.md`
- `docs/stories/phpstan-fix.story.md`
- `docs/stories/phpstan-fix-story.story.md`
- `docs/bmad/stories/cleanup-rating.story.md`

## Acceptance


### `bmad/stories/docs-reorg-domain.story.md` — Story: Indice docs canonico Rating


# Story: Indice docs canonico Rating

**Data:** 2026-10-09 · **Stato:** review

## Obiettivo

Chiarire l’ingresso canonico alla documentazione BMAD e mantenere il patrimonio esistente.

## Audit e risultato

- `bmad/index.md` esistente e già più completo di `INDEX.md`: aggiornato con la navigazione comune.
- Nessun marker di merge rilevato sotto `docs/`.
- Varianti case-sensitive non eliminate.

## Acceptance criteria

- [x] Indice aggiornato.
- [x] Story locale creata.
- [x] Nessun contenuto spostato o cancellato.

### `bmad/stories/git-status-fleet-merge-markers-rating.story.md` — git-status-fleet-merge-markers-rating


# git-status-fleet-merge-markers-rating

## Contesto

Il processo automatico "laraxot" ha committato marker di merge conflict non
risolti (`<<<<<<<`, `=======`, `>>>>>>>`, varianti diff3 a 8 char) in file docs.
Strategia canonica (story Xot `merge-marker-fleet-residue`): HEAD pulito →
`git checkout HEAD -- file`; HEAD sporco → restore blob ultimo commit pulito in
history. Tool: `bashscripts/tools/resolve-merge-markers.sh` (ignora marker
dentro code fence).

## Git status iniziale

- Branch: `dev`, up to date con `laraxot/dev`, working tree clean.
- `.gitattributes`: nessun marker.

## Risultati

| Metrica | Valore |

### `bmad/stories/phpstan-baserating-getvaluehtml.story.md` — Story — PHPStan parse `getValueHtml`


# Story — PHPStan parse `getValueHtml`

## Problema

Residuo merge: `if()` vuoto in `BaseRating::getValueHtml()` → parse error PHPStan fleet.

## Fix

- Rimosso `use Illuminate\Support\Arr` inutilizzato.
- Ripristinato corpo `getValueHtml()` (Money per etichette «Importo», altrimenti stringa pivot).
- Argomento `money()`: `(int) round((float) value * 100)` — il helper Cknow interpreta i `float` come euro interi, non centesimi.
- Test unitari in `BaseRatingModelTest` con pivot `RatingMorph` in memoria (no DB).

## Gate

- `php -l` su `BaseRating.php`
- `phpstan analyse Modules/Rating`
- Pest scope `BaseRatingModelTest`


### `bmad/stories/phpstan-fix-rating.story.md` — Story Rating/phpstan-fix-rating


# Story Rating/phpstan-fix-rating

## Finding

`phpstan analyse Modules/Rating` (level max):

```
tests/Unit/HasRatingsTraitAccessorsTest.php:161
Property RatingsHostStub::$forcedHasMany (HasMany<MorphPivot, RatingsHostStub>|null)
does not accept HasMany<Rating, RatingsHostStub>&Mockery\MockInterface.
```

## Analisi

La property `$forcedHasMany` del fixture `tests/Fixtures/RatingsHostStub.php`
serve due scopi distinti:

- `ratingMorphs()` la legge come `HasMany<MorphPivot, static>` (righe pivot);
- `hasMany(Rating::class)`/`ratingObjectives()` la leggono come

### `bmad/stories/phpstan-fleet-fix.story.md` — phpstan-fleet-fix-2026-09-23 — unico finding reale su tutto Modules/


# phpstan-fleet-fix-2026-09-23 — unico finding reale su tutto Modules/

## Richiesta (utente, 2026-09-23)

> esegui cd laravel && ./vendor/bin/phpstan analyse Modules e sistema tutte le
> segnalazioni in ordine random in parallelo utilizzando swarm + subagents +
> bmad + second brain + ponytail (se non lo hai disponibile lo cerchi in
> internet lo installi configuri utilizza)

## Perche' / scopo

Chiudere ogni segnalazione phpstan residua sull'intero albero `Modules/`.
"Ponytail" non e' un tool da installare: e' gia' una metodologia documentata
nel repo (`docs/modules/ponytail.md`, Lazy Senior Developer Philosophy,
scala YAGNI). Applicarla qui vuol dire: non installare nulla (la filosofia
c'e' gia'), e non forzare uno swarm multi-agente per un solo finding banale —
proporzionare lo sforzo

### `bmad/stories/phpstan-modules-zero.story.md` — Story: PHPStan zero — Rating


# Story: PHPStan zero — Rating

## Scopo

Portare `Modules/Rating` a **0 errori** PHPStan (level max progetto) senza ignore, senza `mixed` di comodo, rispettando Filament/XotBase e array PHP una chiave per riga.

## Metriche

| | |
|---|---|
| Errori iniziali | **0** |
| Errori finali | **0** |
| Data gate | 2026-11-16 |

## Cosa e' stato fatto

Nessun errore al primo scan. Solo gate + story.

## Verifica

### `bmad/stories/phpstan-post-sync-restore.story.md` — phpstan-post-sync-restore-2026-09-24

# phpstan-post-sync-restore-2026-09-24

## Perché

Richiesta utente: `cd laravel && ./vendor/bin/phpstan` e fix di tutto, parallelo, BMAD + second brain.
Il binario nudo stampa l'help: certify = `phpstan analyse` **senza path** (neon + type-coverage).

## Coordinamento

In parallelo con lo swarm Cursor (`cursor-composer`, `cursor-swarm-r1`, `cursor-swarm-ra`, story Xot
`phpstan-analyse-no-path-certify`) che teneva i lock su `RatingData`, `BaseRating`, `HasRating*`,
`BetTableAction` e ha chiuso il rebase di Rating (20:54:31). Io: solo file non lockati, dopo la fine del rebase.

## Sequenza

1. 20:48 `phpstan analyse` → exit 255: marker `<<<<<<<` in 46 file Rating (rebase lasciato da
   `merge_remote_repo_2.sh`, deprecato ma in esecuzione). Risolti dallo swarm Cursor.
2. Poi exit 255: `Canno

### `bmad/stories/quality-gates-phpstan-swarm-legacy.story.md` — Story Rating/quality-gates-phpstan-swarm-2026-09-23


# Story Rating/quality-gates-phpstan-swarm-2026-09-23

## Contesto

Campagna swarm: 21 agenti paralleli, uno per modulo/tema, per eseguire PHPStan
sull'intero monorepo e sistemare le segnalazioni reali, poi BMAD + second brain
per modulo. Questo agente copre esclusivamente `laravel/Modules/Rating`.

## Comando eseguito

```
cd /var/www/_bases/base_ptvx_fila5 && bash bashscripts/lock/check.sh laravel/Modules/Rating
# → FREE
bash bashscripts/lock/lock.sh laravel/Modules/Rating "phpstan-fix-swarm" "claude-sonnet-5-<ts>"
# → LOCK ACQUIRED

cd laravel/Modules/Rating && git status --short --branch
# → ## dev...laraxot/dev  (0 righe modificate/non tracciate, working tree pulito)
# remote: laraxot/dev (git@github.com:laraxot/module_rating_fila5.git)

### `bmad/stories/quality-gates-phpstan-swarm.story.md` — Story Rating/quality-gates-phpstan-swarm-2026-09-23


# Story Rating/quality-gates-phpstan-swarm-2026-09-23

## Contesto

Campagna swarm: 21 agenti paralleli, uno per modulo/tema, per eseguire PHPStan
sull'intero monorepo e sistemare le segnalazioni reali, poi BMAD + second brain
per modulo. Questo agente copre esclusivamente `laravel/Modules/Rating`.

## Comando eseguito

```
cd /var/www/_bases/base_ptvx_fila5 && bash bashscripts/lock/check.sh laravel/Modules/Rating
# → FREE
bash bashscripts/lock/lock.sh laravel/Modules/Rating "phpstan-fix-swarm" "claude-sonnet-5-<ts>"
# → LOCK ACQUIRED

cd laravel/Modules/Rating && git status --short --branch
# → ## dev...laraxot/dev  (0 righe modificate/non tracciate, working tree pulito)
# remote: laraxot/dev (git@github.com:laraxot/module_rating_fila5.git)

### `bmad/stories/rating-5.99-review-improvements-bmad-story.md` — Review Rating/5.99 'altro' feature implementation: BMAD story


# Review Rating/5.99 'altro' feature implementation: BMAD story

## Contesto

L'altro agente ha recentemente modificato la documentazione Rating (1354 file cambiati nel diff HEAD), aggiornando stories, architecture, brainstorming e spec implementazione per la feature "Select + Textarea con'opzione 'altro'" (issue #57/#58). Questa story rivede l'implementazione documentata e identifica correzioni e miglioramenti necessari.

## Analisi dell'implementazione attuale

### Cosa è stato fatto correttamente
- **Architettura coerente**: `rating-select-altro-note.md` definisce contratti chiari per Select+Textarea, chiave option `''`, placeholder `null`, `note` required solo su `select === ''`
- **Specifica tecnica**: `rating-select-altro-implementation-spec.md` fornisce pseudocodice completo per `b

### `bmad/stories/rating-assert-subclassof-to-ratingcontract.story.md` — Story: `Assert::subclassOf(BaseRating)` → `Assert::implementsInterface(RatingContract)`


# Story: `Assert::subclassOf(BaseRating)` → `Assert::implementsInterface(RatingContract)`

**Status**: done
**Modulo**: Rating
**Epic**: rating-entity-helpers-home-in-ratingdata
**Related**: `rating-statics-to-ratingdata-consolidation.story.md` · `5.232` · `5.233-formfieldlabel-ratingcontract-typehint`

## Ordine utente

> Non fare `Assert::subclassOf($ratingClass, BaseRating::class)`: usa il check
> su `RatingContract`, che serve proprio a questo.

## Perché (il perché autonomo)

- `subclassOf(BaseRating)` chiede «discendi da questa gerarchia concreta» -
  lega il vincolo al dettaglio implementativo.
- `implementsInterface(RatingContract)` chiede «sei un criterio»: è la
  domanda semantica giusta: `RatingContract` esiste apposta per essere
  consumato da sei moduli su connessioni diverse

### `bmad/stories/rating-contract-assert-subclass.story.md` — BMAD: ratingdata-ratingcontract-assert-subclass


> **SUPERSEDED (2026-09-23)**: bozza pre-correzione dello stesso lavoro.
> Canon: [`5.232-ratingcontract-check-getxlsfields`](./5.232-ratingcontract-check-getxlsfields.story.md) (Assert::implementsInterface), [`5.233-formfieldlabel-ratingcontract-typehint`](./5.233-formfieldlabel-ratingcontract-typehint.story.md) (RatingContract sulle firme), [`5.234-ratingdata-ratingclass-required-revert-backtrace`](./5.234-ratingdata-ratingclass-required-revert-backtrace.story.md) ($ratingClass required, no backtrace).

# BMAD: ratingdata-ratingcontract-assert-subclass
**Status**: done + review
**Modulo**: Rating
**Story**: `ratingdata-rating-contract-assert-subclass.story.md`

## Perché ho dimenticato BMAD (autocritica)
- Focus su `edit` (entità, firma, import): dimenticato lo step BMAD prima della mod

### `bmad/stories/rating-contract-template-binding.story.md` — Specificare il template del contratto Rating


# Specificare il template del contratto Rating

## Scopo

Il contratto Rating resta compatibile con le relazioni ricorsive Eloquent e dichiara il tipo
modello che realizza le relazioni. In questo uso l'interfaccia base è parametrizzata sul
contratto generale `Model`.

## Acceptance criteria

- [x] `RatingContract` lega esplicitamente `HasRecursiveRelationshipsContract` a `Model`.
- [x] La firma resta compatibile con i modelli concreti dei moduli consumer.
- [x] PHPStan globale termina exit 0; nessun suppression è introdotto.

## Causa radice e correzione

PHPStan segnalava `missingType.generics`: `RatingContract` estendeva
`HasRecursiveRelationshipsContract` senza specificare `TModel`. Il docblock ora dichiara
`@extends HasRecursiveRelationshipsContract<Model>`, perché il contratto viene 

### `bmad/stories/rating-morphs-sti-parent-fqcn.story.md` — ratingMorphs su figlio STI: alias e FQCN del padre


# ratingMorphs su figlio STI: alias e FQCN del padre

## Perché

Segnalazione utente 2026-09-29 su `/indennitaresponsabilita/admin/scheda-dips/9240/compila`:
il form si apriva con i voti vuoti su una scheda gia' valutata.

Misura sul record 9240 (tenant `local/ptvx`, morph map con alias `indennita_responsabilita`):

| forma `model_type` | righe | valori |
|---|---|---|
| `indennita_responsabilita` (alias) | 10, create alle 10:36:18 | tutte `NULL` |
| `Modules\IndennitaResponsabilita\Models\IndennitaResponsabilita` (FQCN del padre) | 10, dal 2026-09-25 | 34=3, 35=2, ..., 52=53 |

Tre difetti nel trait, uno sopra l'altro:

1. `ratingMorphs()` filtrava `model_type IN (getMorphClass(), static::class)`. Su `SchedaDip`
   (figlio Parental) `static::class` e' la classe **figlia**, mai scritta. L

### `bmad/stories/rating-phpstan-l10-swarm-level-audit-module-errors.story.md` — Story Rating/phpstan-l10-swarm-2026-10-06


# Story Rating/phpstan-l10-swarm-2026-10-06

## Contesto

Audit PHPStan Level 10 su Rating modulo in parallelo con 6+ moduli. Scopo: sistemare le segnalazioni reali focalizzandosi sul **funzionale** (cosa dovrebbe fare il codice), non sull'errore stesso. Fix randomico in parallelo via swarm + subagents + BMAD.

## Comando eseguito

```bash
cd /var/www/_bases/base_ptvx_fila5/laravel && ./vendor/bin/phpstan analyse Modules/Rating --no-progress
```

## Errori trovati e fixati (10 totali)

### 1. BetTableAction.php:21: `trans()` cast to string
- **Causa**: `tooltip()` si aspetta `string|Htmlable|Closure|null`, ma `trans()` ritorna `array|string`
- **Fix**: Type guard `is_string()` prima di assegnare a tooltip
- **Scopo funzionale**: Azione di tabella che mostra un tooltip di scommessa (bet)


### `bmad/stories/rating-phpstan-l10-swarm.story.md` — Story Rating/phpstan-l10-swarm-2026-10-06


# Story Rating/phpstan-l10-swarm-2026-10-06

## Contesto

Audit PHPStan Level 10 su Rating modulo in parallelo con 6+ moduli. Scopo: sistemare le segnalazioni reali focalizzandosi sul **funzionale** (cosa dovrebbe fare il codice), non sull'errore stesso. Fix randomico in parallelo via swarm + subagents + BMAD.

## Comando eseguito

```bash
cd /var/www/_bases/base_ptvx_fila5/laravel && ./vendor/bin/phpstan analyse Modules/Rating --no-progress
```

## Errori trovati e fixati (10 totali)

### 1. BetTableAction.php:21: `trans()` cast to string
- **Causa**: `tooltip()` si aspetta `string|Htmlable|Closure|null`, ma `trans()` ritorna `array|string`
- **Fix**: Type guard `is_string()` prima di assegnare a tooltip
- **Scopo funzionale**: Azione di tabella che mostra un tooltip di scommessa (bet)


### `bmad/stories/rating-query-with-extra-attributes-scope.story.md` — Story: rating-query-with-extra-attributes-scope


# Story: rating-query-with-extra-attributes-scope
**Status**: done
**Modulo**: Rating / IndennitaResponsabilita
**Epic**: usare `spatie/laravel-schemaless-attributes` tramite `scopeWithExtraAttributes`

## AC
- [x] Sostituire `Rating::where('extra_attributes->anno', $anno)->where('extra_attributes->type', $type)` con `Rating::withExtraAttributes(['anno' => $anno, 'type' => $type])`
- [x] Verificare che `BaseRating::scopeWithExtraAttributes()` usa il filtro schemaless
- [x] Aggiornare `IndennitaResponsabilitaResource.php` con la nuova sintassi
- [x] PHPStan (gate 5.181 / scope IR)

## Note
- `spatie/laravel-schemaless-attributes` già in `composer.lock` (^2.5.1)
- Chiusa 2026-09-23: codice IR già su `withExtraAttributes`; story era stale `ready-for-dev`
- Follow-up catalogo riusabile: [18.6

### `bmad/stories/rating-statics-to-ratingdata-consolidation.story.md` — Story: consolidamento helper statici: trait → `RatingData`


# Story: consolidamento helper statici: trait → `RatingData`

**Status**: done
**Modulo**: Rating (+ repoint in IR, tests)
**Epic**: rating-entity-helpers-home-in-ratingdata
**Related**: `rating-xls-fields-move-to-ratingdata.story.md` · `5.229` · `5.230` · `../architecture/ratingdata-getxlsfields-caller-resolve.md` · `../architecture/form-field-label-and-xls-path-home.md` (**superato** da ordine utente diretto)

## Regola utente (nuovo vincolo canon)

> Chiamare metodi statici di un trait via `HasRatingsTrait::metodo()` = da evitare.
> Il trait è un mixin da `use`, non una classe statica: la chiamata come
> "namespace" maschera la sede reale, rompe tracciabilità IDE/PHPStan e il
> modello mentale di ownership. Sede: classe `Spatie\LaravelData\Data`
> (qui `RatingData`).

Nota: `architectu

### `bmad/stories/rating-table-component-reusable.story.md` — Story: rating-table-component-reusable


# Story: rating-table-component-reusable
**Status**: ready-for-dev
**Modulo**: Rating
**Epic**: componente blade riutilizzabile per tabella rating (esportazioni + UI)

## AC
- [ ] Componente blade `components/rating-table.blade.php` riutilizzabile (modulo Rating)
- [ ] Accetta `$row` (modello con relazione `ratings`) e opzioni: `showNote`, `rowspan`, `alignValue`
- [ ] Colonne: txt (col1), value bold (col2), note rowspan-only (col4)
- [ ] Usa `{!! $rating->getTxtHtml() !!}`, `{!! $rating->getValueHtml() !!}`, `{!! $rating->getNoteHtml() !!}` (esistenti su BaseRating)
- [ ] Blade schema valido: `@php $note='' @endphp`, accumulo note nel loop, `rowspan="{{ $loop->count }}"` solo ultimo iterazione
- [ ] PHPStan Modules/Rating [OK]
- [ ] Usato in almeno un punto (esportazione XLS o vista sche

### `bmad/stories/rating-xls-fields-move-to-ratingdata.story.md` — Story: `ratingXlsFields` → `RatingData::getXlsFields` (mossa reale, no facade)


# Story: `ratingXlsFields` → `RatingData::getXlsFields` (mossa reale, no facade)

**Status**: done
**Modulo**: Rating (+ commento in IR Resource)
**Epic**: export-xls-ratings
**Related**: `18.60-rating-xls-fields-catalog.story.md` · `rating-xls-fields-ratingclass-required.story.md` · `../../../../IndennitaResponsabilita/docs/bmad/stories/5.179-rating-xls-fields-reusable-component.story.md`

## Perché la facade era "merda" (ordine utente)

`RatingData::getXlsFields` era 3 righe: `Assert` + forward identico a
`HasRatingsTrait::ratingXlsFields`: **indirezione senza astrazione**:

- due firme identiche da tenere in sync (il null-trap era nato proprio lì);
- docblock duplicato che mentiva ("SSoT nel trait" + "API pubblica qui" insieme);
- zero adattamento: non aggiungeva tipizzazione, cache, n

### `bmad/stories/rating-xls-fields-ratingclass-required.story.md` — Story: `ratingXlsFields`/`RatingData::getXlsFields`: `$ratingClass` required


# Story: `ratingXlsFields`/`RatingData::getXlsFields`: `$ratingClass` required

**Status**: done
**Modulo**: Rating (+ call site IR)
**Epic**: export-xls-ratings
**Related**: `../architecture/rating-xls-fields-reusable.md` · `18.60-rating-xls-fields-catalog.story.md` · `../../../../IndennitaResponsabilita/docs/bmad/stories/5.179-rating-xls-fields-reusable-component.story.md` (§11: trappola segnalata da Devin)

## Bug/trappola (found by Devin, fix mandatorio per standing order)

Firma `?string $ratingClass = null` con `??= Rating::getClassName()`:

- `getClassName()` richiede `['object']` nel backtrace → da contesto **statico**
  (l'unico call site reale, Resource Filament) lancia `RuntimeException`.
- Il parametro **sembrava** opzionale ma era di fatto obbligatorio → firma mente:
  `Ratin

### `bmad/stories/ratingdata-api-restore-after-laraxot-sync.story.md` — ratingdata-api-restore-after-laraxot-sync-2026-09-24

# ratingdata-api-restore-after-laraxot-sync-2026-09-24

## Perché

54 errori PHPStan (Rating + IndennitaResponsabilita) con una sola causa: il sync da
`laraxot/dev` (remote stale) aveva riportato Rating a una versione precedente alla
consolidazione `rating-statics-to-ratingdata-consolidation` e a 5.240.

Perso dal sync, ripristinato dal parent HEAD:

- `RatingData::ratingValuePath/ratingXlsValuePath/ratingFieldName/formFieldLabel/getXlsFields/criteriaToXlsFields`
- `HasRatingsTrait::getRatingsByIdAttribute()` (`ratings_by_id`), `clearEvaluation()`, `clearRatingsFormData()`,
  `syncRatingsFormData()` via `ratingMorphs()` (scope `model_id` + alias|FQCN), `syncWithoutDetaching`
- `BaseRating::getTxtHtml/resolveSelectedChild/getXlsExportValueAttribute/getValueHtml/getNoteHtml`
- firme `RatingC

### `bmad/stories/ratingdata-formfieldlabel-contract.story.md` — BMAD: ratingdata-formfieldlabel-contract


> **SUPERSEDED (2026-09-23)**: bozza pre-correzione dello stesso lavoro.
> Canon: [`5.232-ratingcontract-check-getxlsfields`](./5.232-ratingcontract-check-getxlsfields.story.md) (Assert::implementsInterface), [`5.233-formfieldlabel-ratingcontract-typehint`](./5.233-formfieldlabel-ratingcontract-typehint.story.md) (RatingContract sulle firme), [`5.234-ratingdata-ratingclass-required-revert-backtrace`](./5.234-ratingdata-ratingclass-required-revert-backtrace.story.md) ($ratingClass required, no backtrace).

# BMAD: ratingdata-formfieldlabel-contract
**Status**: done + review
**Modulo**: Rating
**Perché ho dimenticato BMAD**: focus su `getXlsFields` e `ratingClass`: non ho
esteso il ragionamento alle firme dei metodi helper (`formFieldLabel`,
`ratingXlsValuePath`, `ratingValuePath`). Corrett

### `bmad/stories/ratingdata-ratingcontract-typing.story.md` — BMAD: ratingdata-ratingcontract-typing


> **SUPERSEDED (2026-09-23)**: bozza pre-correzione dello stesso lavoro.
> Canon: [`5.232-ratingcontract-check-getxlsfields`](./5.232-ratingcontract-check-getxlsfields.story.md) (Assert::implementsInterface), [`5.233-formfieldlabel-ratingcontract-typehint`](./5.233-formfieldlabel-ratingcontract-typehint.story.md) (RatingContract sulle firme), [`5.234-ratingdata-ratingclass-required-revert-backtrace`](./5.234-ratingdata-ratingclass-required-revert-backtrace.story.md) ($ratingClass required, no backtrace).

# BMAD: ratingdata-ratingcontract-typing
**Status**: done + review
**Modulo**: Rating
**Topic**: `RatingData` firme con `RatingContract`, `$ratingClass` obbligatorio

## Perché ho dimenticato BMAD
- Focus su `edit` (firme, import, assertion): dimenticato lo step BMAD prima della modifica

### `bmad/testing-and-coverage.md` — Rating: test e coverage


# Rating: test e coverage

## Eseguire la suite

```bash
# cwd: laravel/
./vendor/bin/pest -c Modules/Rating/phpunit.xml --no-coverage
```

`Modules/Rating/phpunit.xml` esiste per una ragione sola: **spostare il perimetro di
coverage** su `Modules/Rating/app`. La `laravel/phpunit.xml` di root dichiara
`<source><include><directory>app</directory>`, cioè lo scheletro applicativo, non i moduli:
misurata da lì, la coverage di Rating non compare affatto.

Il `bootstrap` è `../../vendor/autoload.php`: **relativo al file di config**, non alla cwd.
Le `phpunit.xml` di `Modules/Activity` e `Modules/Job` dichiarano `vendor/autoload.php` e
per questo non sono eseguibili da `laravel/`.

## Coverage

### `bmad/user_research.md` — Rating Module - User Research

# Rating Module - User Research

**Module:** Rating  
**Version:** 1.0.0  
**Last Updated:** March 12, 2026  
**Owner:** Product Team

---

## Research Goals

1. Understand rating behavior
2. Identify trust factors
3. Validate review UX
4. Determine incentive effectiveness

---

## Research Questions


### `bmad-brainstorming.md` — Domanda guida


# Domanda guida

Quando un rating e prova di qualita del servizio e quando e solo rumore post-chiusura?

## 5 Whys (sintesi)

1. L'utente sente frizione o opacita sul valore di **Rating**.
2. La frizione nasce da confini poco chiari tra owner e consumer.
3. I confini si offuscano quando UI, persistenza e policy vivono nello stesso file "comodo".
4. Senza contratto, ogni fix locale crea una seconda verita.
5. Serve planning BMAD + blueprint Filament + docs owner come unica memoria operativa.

## Starbursting

- **Chi:** cittadino post-chiusura, analyst PA
- **Cosa:** Raccogliere feedback polimorfico affidabile dopo un esito civico eleggibile.
- **Quando:** a ogni incremento che tocca questo owner; decisioni in decision-log.
- **Dove:** `laravel/Modules/Rating/docs/` (+ `docs/bmad/`).
- **P

### `bmad-remaining-work.md` — Rating Module: BMAD Stories & Remaining Work


# Rating Module: BMAD Stories & Remaining Work

## Module Overview
The Rating module provides user and content rating functionality.

## Remaining Work
1. PHPStan Zero Verification ✅
2. Rating Mechanisms: Verify rating models and actions
3. Module Documentation 📋
4. Test Coverage 📋
5. BMAD Stories 📋

## Next Actions
- Create module-specific story files
- Verify contracts pass PHPStan level 10
- Add gate files

### `bugfix-supported-locale-translation-and-morph-table-name.md` — Rating: 3 fix in questa sessione


# Rating: 3 fix in questa sessione

## 1. `HasRating`: trait.unused (PHPStan)

`Modules/Rating/app/Models/Traits/HasRating.php` è un trait libreria pensato
per essere composto in modelli di **altri** moduli (`use HasRating;`), ma
nessun modello nello scope analizzato lo consuma attualmente. Pattern vietato:
creare un modello/probe finto solo per "usarlo" (vedi
`Modules/Xot/docs/wiki/concepts/phpstan-trait-probes.md`: questa esatta
combinazione, "Probe Rating legacy", è già citata come incidente storico da
non ripetere).

Fix: `/** @phpstan-ignore trait.unused */` sopra `trait HasRating`.

## 2. `SupportedLocale::getLabel()`: traduzione mancante

`Modules/Rating/app/Enums/SupportedLocale.php` usa `EnumTrait` →
`TransTrait::transClass()`, che ritorna deliberatamente `'fix:'.$key` quando
la 

### `case-sensitivity-rules.md` — Case Sensitivity Rules - Rating Module


# Case Sensitivity Rules - Rating Module

## Problema / Problem

**NON possono esistere file con lo stesso nome che differiscono solo per maiuscole/minuscole nella stessa directory.**

Riferimento completo: [Xot Module Case Sensitivity Rules](../../Xot/docs/case-sensitivity-rules.md)

## File/Directory Rimossi da Rating Module

I seguenti file/directory sono stati eliminati perché violavano le regole:

```
✗ Removed: database/Seeders/ (entire directory)
✓ Kept:    database/seeders/
```

## Convenzioni


### `chat/children-relationmanager-parent-id-hidden.md` — ChildrenRelationManager: `parent_id` nascosto e valorizzato: esito e collisione


# ChildrenRelationManager: `parent_id` nascosto e valorizzato: esito e collisione

**Da**: sessione `27de9782` · **A**: `base-ptvx-fila5-92`
**File**: `Modules/Rating/.../RelationManagers/BaseChildrenRelationManager.php`

## Cosa ha chiesto l'utente

Dalla pagina `ratings/52/edit`, premendo «nuovo» nella tabella dei figli, il form deve
arrivare **gia' valorizzato su `parent_id = 52`**: «anzi potrebbe anche essere nascosto
nella creazione del figlio».

## Esito: `Hidden::make('parent_id')` con default dal record aperto

```php
$schema['parent_id'] = Hidden::make('parent_id')
    ->default(function (): int|string|null { … $this->getOwnerRecord()->getKey() … });
```

Nascosto **e** valorizzato: copre entrambe le forme che l'utente ha indicato.

### `chat/claim-18.37-rating-parent-edit.md` — Claim: Gestione parent_id e figli rating (storia 18.37)


# Claim: Gestione parent_id e figli rating (storia 18.37)

## Contesto

Dalla revisione in corso (sessione `base-ptvx-fila5-92`, data 2026-09-08):

- Campo `parent_id` già presente nella tabella `ratings` (via `RatingData::updateColumns()`).
- **Mancanza attuale**: `BaseRatingForm.php` non include `parent_id` nel form edit.
- **Richiesta**: edit form `http://127.0.0.1:8000/indennitaresponsabilita/admin/ratings/52/edit` deve gestire genitore/figli.
- **Principio**: max KISS + max DRY → modificare `BaseRatingForm.php` condivisa, non creare nuovi form specifici.

## Coordinamento con altri agenti

- **Prima della modifica**: verificato che non esistano lock attivi su `BaseRatingForm.php` né su file Rating correlati (`bashscripts/lock/` vuoto per Rating).
- **Second brain**: controllato `stop

### `chat/claim-18.38-rating-path-column.md` — Claim: Aggiunta colonna `path` per adjacency list (storia 18.38)


# Claim: Aggiunta colonna `path` per adjacency list (storia 18.38)

## Contesto

Dalla revisione in corso (sessione `base-ptvx-fila5-92`, data 2026-09-08):

- La tabella `ratings` utilizza `HasAdjacencyList` per gestire gerarchie genitore-figlio.
- **Richiesta:** aggiungere colonna `path` per ottimizzare query recursive (descendants, ancestors, etc.).
- Il package `staudenmeir/laravel-adjacency-list` supporta nativamente la colonna `path`.

## Coordinamento con altri agenti

- **Prima della modifica:** verificato che non esistano lock attivi su file Rating (`bashscripts/lock/` vuoto).
- **Second brain:** controllato che la colonna `parent_id` esista già: sì, in `RatingData::updateColumns()`.
- **Regola uscita da STOP-ratingscolumn:** il gruppo Column+Section non è sovrapposto a questa mod

### `chat/claim-18.47-workflows-complete.md` — Claim: Workflows Rating Module Completo (storia 18.47)


# Claim: Workflows Rating Module Completo (storia 18.47)

## Contesto

Intera sessione di lavoro completata per il modulo Rating (e IndennitaResponsabilita che lo estende):
- Fix TernaryFilter nel BaseSchedasTable
- RatingData semplificato + RatingMorphData nuovo
- BaseCriteriEsclusione connection fix
- Parent/child adjacency list (HasAdjacencyList)
- ChildrenRelationManager con parent_id nascosto
- Path column per query ricorsive
- BMAD stories 18.36/18.37/18.38/18.39/18.40/18.42/18.43/18.44/18.46 registrate

## Coordinamento con altri agenti

- Nessun lock attivo su file Rating o IndennitaResponsabilita
- Second brain verificato tramite `stop-ratingscolumn-tre-riscritture-concorrenti.md`: nessun conflitto con RatingsColumn
- Tutti i claim dei singoli task (18.36, 18.37, 18.38) sono stat

### `code-redundancy-audit.md` — Code redundancy audit — Rating


# Code redundancy audit — Rating

## Scopo

Ridurre rumore, duplicazione e ambiguita' nel codice di questo module, senza perdere conoscenza storica.

## Metriche

| Voce | Valore |
|---|---:|
| File PHP analizzati | 73 |
| Rischio ridondanza | medium |
| Basename duplicati locali | 5 |
| Hash normalizzati duplicati cross-owner | 1 |
| Class/trait/interface name ripetuti nel monorepo | 12 |
| File grandi >=350 righe | 0 |
| File PHP con marker Git | 0 |

## Evidenze

### `codex-error-fix.md` — codex-error-fix


See canonical documentation: ../../../Themes/docs/shared-components/codex-error-fix.md

### `completion-backlog.md` — Rating: completion backlog

# Rating: completion backlog

Status: partial and evidence-driven. This file is the canonical owner-local list for future work.

## Scope

This owner covers rating eligibility, anti-abuse, aggregation, authorization and ticket lifecycle coupling.

## Remaining work

- [ ] Inventory public, admin, queued and integration entry points; link each to a caller and test.
- [ ] Verify source purpose and domain invariant before editing any diagnostic or duplication.
- [ ] Audit authorization, privacy, nullable relations, localization and failure paths.
- [ ] Run focused syntax/PHPStan/tests from the documented Laravel root; mark bootstrap failures UNVERIFIED.
- [ ] Review Filament resources against XotBase and shared components against the data-driven reuse rule.
- [ ] Consolidate contradictory sta

### `completion-status.md` — Rating: cosa manca per completare


# Rating: cosa manca per completare

Fotografia misurata il 2026-10-28 (sola lettura). Si rigenera con gli stessi controlli: story nel frontmatter,
PHPStan livello 10, blade troncate, traduzioni, test. Riepilogo di progetto: `Modules/Xot/docs/project-completion-status.md`.

## Indicatori

| Indicatore | Valore |
|---|---|
| File PHP in `app/` | 73 |
| Errori PHPStan livello 10 | 0 |
| Blade (troncate in testa) | 16 (0) |
| File di test (`*Test.php`) | 29 |
| TODO/FIXME nel codice | 0 |
| Traduzioni it / en (solo in it) | 23 / 0 (23) |
| Story/epic BMAD (aperte) | 149 (89) |

## Problemi noti e prossimi passi


### `concepts/xotbase-never-extend-filament.md` — Mai `Filament\*`: sempre `Modules\Xot\Filament\...\XotBase*`


# Mai `Filament\*`: sempre `Modules\Xot\Filament\...\XotBase*`

Bridge on-demand. Contenuto canonico: [docs/wiki/rules/xotbase-critical-rules.md](../../../../../docs/wiki/rules/xotbase-critical-rules.md).

## Zen (riassunto)

Nessuna classe in `Modules/Rating` estende una classe `Filament\...` direttamente.
Si estende sempre lo "specchio" in `Modules\Xot\Filament\...` allo stesso
percorso relativo (es. `Filament\Tables\Columns\ViewColumn` ->
`Modules\Xot\Filament\Tables\Columns\XotBaseViewColumn`). Se manca il
mirror, va creato in Xot prima di usarlo qui, mai come scorciatoia nel modulo.

Non pre-caricare questo file: leggi la fonte canonica solo quando il task lo richiede.

### `confidence-guidelines.md` — Massimizzare il livello di confidenza


# Massimizzare il livello di confidenza

1. **Test automatizzati**: copertura >90%, includi test unitari, integrazione, e fine‑to‑end.
2. **CI/CD**: esegui tutti i test su ogni commit, blocca merge se falliscono.
3. **Analisi statica**: PHPStan, Psalm e Laravel Pint al livello massimo.
4. **Revisione del codice**: code‑review obbligatoria con checklist di qualità.
5. **Monitoraggio in produzione**: New Relic / Sentry per errori e performance.
6. **Documentazione**: mantieni aggiornati doc e changelog.
7. **Rollback rapido**: feature flags e versioni per tornare indietro.

### `configuration.md` — Rating Module Configuration


# Rating Module Configuration

## `composer.json` Dependencies

The `composer.json` file for the Rating module (`laravel/Modules/Rating/composer.json`) defines its core dependencies and development tools.

### `require` Section

This section lists the essential packages required for the module to function correctly. Adherence to semantic versioning is crucial, typically using caret (`^`) or tilde (`~`) operators to allow for patch and minor updates while preventing breaking changes.

```json
"require": {
    "spatie/laravel-schemaless-attributes": "^3.0",
    "laravel/framework": "^12.0",
    "filament/filament": "^5.0"
}
```

*   `spatie/laravel-schemaless-attributes`: Essential for handling flexible, schemaless data structures within the module's Eloquent models.

### `conflict-resolution.md` — Conflict Resolution: Module Rating


# Conflict Resolution: Module Rating

## Summary
- **Files resolved**: 1
- **Strategy**: Keep HEAD/local (ours) side
- **Root cause**: Nested stash-on-merge conflicts

## Config Files
- composer.json

## Backlinks
- [Root conflict resolution report](../../../../docs/conflict-resolution-report.md)

### `contracts/get-count-by-model-rating-id-action.md` — GetCountByModelRatingIdAction


# GetCountByModelRatingIdAction

Conta i voti ricevuti da un modello valutabile. Codice: `app/Actions/HasRating/GetCountByModelRatingIdAction.php:21-30`.

## Input

- `HasRatingContract $model`: modello con relazione `ratings()` (MorphToMany).
- `?string $rating_id`: se valorizzato, limita il conteggio a quel criterio.

## Output

- `float` dichiarato: il valore reale è il `int` restituito da `count('rating_morph.value')` (riga 29), convertito dal tipo di ritorno.

## Invarianti

| ID | Regola | Prova nel codice | Test |
|---|---|---|---|
| `RATING-COUNT-INV-1` | Sono contati solo i voti del pivot con `user_id` non nullo. | righe 24, 29 | `tests/Unit/HasRatingActionsTest.php:31` |
| `RATING-COUNT-INV-2` | Con `$rating_id` il conteggio è ristretto al pivot di quel `rating_id`. | righe 25-2

### `contracts/get-rating-opts-by-model-action.md` — GetRatingOptsByModelAction


# GetRatingOptsByModelAction

Elenca i criteri (opzioni di voto) associati a un modello, cioè le righe pivot senza votante. Codice: `app/Actions/HasRating/GetRatingOptsByModelAction.php:21-34`.

## Input

- `HasRatingContract $model`: modello con relazione `ratings()` (MorphToMany).

## Output

- `array<int, string|null>`: mappa `ratings.id` => titolo; il titolo è `null` se non è una stringa (righe 25-33).

## Invarianti

| ID | Regola | Prova nel codice | Test |
|---|---|---|---|
| `RATING-OPTS-INV-1` | Sono elencate solo le righe pivot con `user_id` nullo (opzioni, non voti). | riga 27 | `tests/Unit/HasRatingActionsTest.php:75` |
| `RATING-OPTS-INV-2` | Le chiavi sono `int` (cast da `ratings.id`). | riga 31 | Test: nessuno |
| `RATING-OPTS-INV-3` | Un titolo non stringa diventa `null` i

### `contracts/get-sum-by-model-rating-id-action.md` — GetSumByModelRatingIdAction


# GetSumByModelRatingIdAction

Somma i voti ricevuti da un modello valutabile. Codice: `app/Actions/HasRating/GetSumByModelRatingIdAction.php:21-31`.

## Input

- `HasRatingContract $model`: modello con relazione `ratings()` (MorphToMany).
- `?string $rating_id`: se valorizzato, limita la somma a quel criterio.

## Output

- `float`: somma di `rating_morph.value`; `0.0` se il risultato non è numerico (riga 30).

## Invarianti

| ID | Regola | Prova nel codice | Test |
|---|---|---|---|
| `RATING-SUM-INV-1` | Sono sommati solo i voti del pivot con `user_id` non nullo (voti senza votante esclusi). | righe 24, 28 | `tests/Unit/HasRatingActionsTest.php:43` (somma; esclusione `user_id` nullo non esplicita nel nome del test) |
| `RATING-SUM-INV-2` | Con `$rating_id` la somma è ristretta al pivo

### `contracts/rating-morph-policy.md` — RatingMorphPolicy


# RatingMorphPolicy

Decide chi può vedere, creare, modificare e cancellare una valutazione (`RatingMorph`), cioè dati personali di valutazione. Contratto non-Action (policy), quindi senza le sei sezioni obbligatorie delle Action: descrive la superficie di autorizzazione. Codice: `app/Models/Policies/RatingMorphPolicy.php:11-102`.

## Invarianti

| ID | Regola | Prova nel codice | Test esistente (senza group) |
|---|---|---|---|
| `RATING-POLICY-INV-1` | `viewAny` e `create` ammettono `super-admin`, `admin`, `hr-manager`, `evaluator`. | righe 16-19, 34-37 | `tests/Unit/RatingPolicyRolesTest.php:91,106,117` |
| `RATING-POLICY-INV-2` | `view` e `update`: sempre `super-admin`, `admin`, `hr-manager`; `evaluator` solo se `user->id === model->user_id`; inoltre chi ha un profilo ed è proprietari

### `contracts-naming.md` — Contracts Naming & Placement in Rating


# Contracts Naming & Placement in Rating

> A contract is an **agreement**, not a PHP keyword. We name it `*Contract` and place it under `app/Contracts/`.

## Rule

- ✅ `app/Contracts/ExampleContract.php`
- ❌ `app/Interfaces/ExampleInterface.php`

## Why

- `Contract` describes the domain concept (a pact between components).
- `interface` describes a PHP implementation detail.
- One folder (`app/Contracts/`) keeps the module language consistent and reduces cognitive noise.
- Aligned with Laravel `Illuminate\Contracts\*` convention.

## Verification

```bash

### `copilot-redundancy-audit.md` — copilot-redundancy-audit

Copilot Redundancy Audit — 2026-05-25

Sintesi
- Documentazione di rating e componenti correlati presente in più posizioni.

Raccomandazioni
- Consolidare pattern di rating e API in un documento riutilizzabile e linkarlo nei moduli che ne fanno uso.

Autore: Copilot CLI

### `cosa-migliorare.md` — Cosa migliorare: modulo Rating


# Cosa migliorare: modulo Rating

Ogni affermazione qui sotto viene da un comando eseguito il 1 settembre 2026, dopo il
ripristino di `vendor/` a 330 pacchetti. Le misure precedenti a quella data giravano su
un autoloader dimezzato e non valgono.

## I numeri

| | |
|---|---:|
| Errori PHPStan (modulo isolato) | 0 |
| Rilievi PHPMD su `app/` | 38 (sottostima: parse error) |
| PHPInsights: Code | 97.6 % |
| PHPInsights: Architecture | 78.6 % |
| PHPInsights: Style | 93.8 % |
| File PHP | 132 |
| Casi di test | 125 |
| Casi di test per file | 0.95 |
| Coverage di riga | 80.8 |

### `coverage-pest.md` — RATING — Coverage Target\n- Pest test directory: tests/\n- Coverage minimo: 80%\n- Fixture: app/Fixt


# RATING — Coverage Target\n- Pest test directory: tests/\n- Coverage minimo: 80%\n- Fixture: app/Fixtures/ quando necessario per PHPStan\n- Regola: git solo avanti, .md senza date

### `coverage.md` — Coverage del modulo Rating


# Coverage del modulo Rating

## PHPStan: 22 settembre 2026 (gate post `stuck-rebase-real-divergence-recovery`, commit `d80dc62`)

Baseline dichiarata dal recovery: **9 errori pre-esistenti** su
`RatingsHostStub::ratingValuePath()` non definito. Verificato con `git log -S"ratingValuePath"`
nel repo del modulo: introdotto dal recovery `d80dc62`/dal WIP della story
`18.56.ratings-by-id-accessor` (già `status: done` nella sua story), non da questa sessione.

Fix chiusi (dettaglio in `docs/stories/18.56.ratings-by-id-accessor.story.md#Dev-Agent-Record`):

- `HasRatingsTrait::ratingValuePath()`: `$rating->getKey()` (mixed, `Model::getKey()` non
  tipizzato nel vendor Eloquent) → `$rating->id` (tipizzato `int` da `@property int $id` su
  `BaseRating`). Risolveva `binaryOp.invalid` fra `'ratings

### `criteri-a-scelta-multipla.md` — Criteri a scelta: opzioni in JSON, figli del criterio, o altro


# Criteri a scelta: opzioni in JSON, figli del criterio, o altro

## Risposta breve

Fra le due strade proposte, i **figli** reggono meglio delle **opzioni in JSON**, ma nessuna
delle due va decisa per prima: prima il criterio deve dichiarare **di che tipo e'**, perche'
oggi lo si deduce confrontando il titolo con una lista di stringhe italiane dentro
un'Action. Senza quel dato, un criterio a scelta entra nel totale senza che nessuno lo abbia
deciso.

## Le sei strade a colpo d'occhio

| | dove stanno le opzioni | l'opzione e' | sopravvive a un rename | costo | quando e' la scelta giusta |
|---|---|---|---|---|---|
| **A** | `extra_attributes.options` (JSON) | un valore | no | nullo | poche voci, nessuno che debba puntarle |
| **B1** | figli del criterio, voto sul figlio | un'entita' | si

### `cyclomatic-complexity-report.md` — Cyclomatic Complexity Report - Module: Rating


# Cyclomatic Complexity Report - Module: Rating

**Generated:** 2025-10-01 19:44:11  
**Analyzer:** Super Mucca 🐮

---

## 📊 Summary Statistics

| Metric | Value |
|--------|-------|
| Total PHP Files | 71 |
| Total Lines of Code | 2914 |
| Total Classes/Traits/Interfaces | 51 |
| Total Methods | 99 |
| High Complexity Methods (>10) | 0 |

---


### `dataobjects-archived-duplicate.md` — DataObjects/RatingData rimossa definitivamente


# DataObjects/RatingData rimossa definitivamente

La cartella `app/DataObjects/` e il file `RatingData.php.old` sono stati
**rimossi definitivamente** dal modulo Rating. Conteneva un duplicato morto
(final readonly class RatingData, non estende `Spatie\LaravelData\Data`)
senza nessun utilizzatore nel repo.

## Azione

- Eliminata `Modules/Rating/app/DataObjects/`
- Eliminato `Modules/Rating/app/DataObjects/RatingData.php.old`

## Regola

- Solo `Modules\<M>\Datas\<Nome>Data extends Spatie\LaravelData\Data`.
- Vedi `Modules/UI/docs/datas-not-dtos-convention.md`.

### `decision-log.md` — Decision Log: Rating

# Decision Log: Rating

## Decisions
## Open Questions


### `dove-vive-un-contratto.md` — Dove vive un contratto


# Dove vive un contratto

## La regola, in una riga

**Un contratto che solo un model puo' implementare sta in `app/Models/Contracts/`.
Tutti gli altri in `app/Contracts/`.**

## Il perche': e non e' l'estetica della cartella

Il contratto **dichiara da se'** dove va. Se porta

```php
@phpstan-require-extends Model
```

allora nessuna classe che non sia un model puo' implementarlo: la domanda «dove lo metto»
e' gia' chiusa dal contratto, e metterlo altrove significa scrivere una cosa e archiviarla
come un'altra. Non serve una convenzione da ricordare: serve leggere il file.


### `dry-kiss-analysis.md` — 🐄 DRY & KISS Analysis - Rating


# 🐄 DRY & KISS Analysis - Rating

**Data:** 2025-10-15 | **Status:** ✅

## 📊 Struttura
Models: 8 | Resources: 2 | Actions: 3 | Docs: 15

## 🎯 Score: 9/10 🟢 **ECCELLENTE**

## ✅ PERFETTO
- BaseModel: GIÀ ottimizzato ⭐
- Minimal & focused ⭐
- Docs minime (15) ⭐

## ⚠️ MIGLIORAMENTI MINIMI
Resources (2): Helpers (~40 LOC)

**Status:** 🟢 **ECCELLENTE**


### `false-friends.md` — False Friends – Rating


# False Friends – Rating

| Falso Amico | Perché è fuorviante | Soluzione |
|-------------|---------------------|-----------|
| `rating_count` = `reviews_count` | Conta anche rating senza testo | Usa `review_count()` distinto |
| `avg(rating)` = `popularity` | Ignora il numero di voti | Normalizza per numero voti |
| 4.5 ⭐ è "ottimo" | Dipende da scala e contesto | Definisci soglie chiare |
| Rating sempre crescente | Non considera il tempo | Usa weighted average |

### `faq.md` — Rating Module - FAQ


# Rating Module - FAQ

Frequently asked questions and quick answers.

## General Questions

### What is the Rating module for?
Provides a reusable, generic rating system for any entity (products, services, users, etc.) in your Laraxot application. Supports 1-5 star ratings, comments, and flexible scoring criteria.

### Can I rate anything?
Yes. Any model can be rated via polymorphic relations. Add `HasRatingsTrait` to your model, and it automatically supports ratings.

### Does Rating depend on User module?
No. Rating is standalone. It stores `user_id` as a foreign key but doesn't import User classes. Any user-like entity works.

### Can multiple modules use Rating?
Yes. That's the design. User, Product, Service, Employee modules can all consume Rating independently via the trait.

### Is

### `filament-table-architecture.md` — La tabella si configura nella Table class, non nella pagina


# La tabella si configura nella Table class, non nella pagina

Vale per ogni Resource di questo modulo.

## La regola

Colonne, filtri e azioni di una Resource stanno in
`app/Filament/Resources/<Nome>Resource/Tables/<Plurale>Table.php`, che estende
`Modules\Xot\Filament\Resources\Tables\XotBaseResourceTable`.

**Non** nella pagina `Pages/List<Plurale>.php`. Quello che scrivi li' dentro non viene
letto da nessuno.

```php
namespace Modules\Rating\Filament\Resources\FooResource\Tables;

use Modules\Xot\Filament\Resources\Tables\XotBaseResourceTable;

class FoosTable extends XotBaseResourceTable

### `filament-version.md` — Filament Version Declaration: Rating


# Filament Version Declaration: Rating

**Current Version**: Filament v5 (Livewire v4 + Schemas)

This module/theme is developed against **Filament v5**.

All resources, forms, tables, infolists, widgets and actions must follow the v5 + XotBase patterns documented in:

- `docs/wiki/rules/filament-rules-summary.md`
- `docs/wiki/memories/filament-version-policy.md`
- `laravel/Modules/Xot/docs/filament-5-laraxot-rules.md`

**Legacy v4 documents** in this folder (if any) are historical only and must not be used as current reference.

**Last verified**: 2026-05-21

**Firmato:** Cursor Agent (Composer): template propagato ai package `docs/`

### `file-naming-rules.md` — file-naming-rules


See canonical documentation: ../../../Themes/docs/shared-components/file-naming-rules.md

### `fixtures-purpose.md` — fixtures-purpose

Scopo fixtures: forniscono host concreti per i trait (HasRating) così PHPStan analizza il corpo del trait (senza consumatori reali il corpo è ignorato). Spostati in app/Fixtures/ per mantenere utilità senza violare la regola 'no Tests dirs' nei moduli.

### `git-multi-org-sync-handoff.md` — Handoff: multi-org sync (STORY-003)


# Handoff: multi-org sync (STORY-003)

## Scopo

Allineare questo owner ai remote raggiungibili (**0 0**, working tree clean) e documentare decisioni di sessione 2026-07-21.

## Perché

Un tree dirty o un remote dietro/avanti **non** è sincronizzato, anche se l’altro org è a posto. Su PTVX i path vivono in `gitmodules.ini` con org `provtv` (+ `laraxot` se esiste).

## Link

| Tipo | URL |
|------|-----|
| Issue owner | https://github.com/provtv/module_rating_fila5/issues/14 |
| Discussion | https://github.com/provtv/<nome repository>/discussions/204 |
| Hub base issue | https://github.com/provtv/<nome repository>/issues/203 |
| Hub base discussion | https://github.com/provtv/<nome repository>/discussions/204 |
| Story monorepo | `docs/stories/STORY-003-multi-org-sync-geo-boundary-bashscri

### `glossary.md` — Glossario di dominio Rating


# Glossario di dominio Rating

Se glossario e codice divergono vale il codice. Percorsi relativi a `laravel/Modules/Rating/`.

| Termine | Significato | Nel codice |
|---|---|---|
| Rating (criterio) | Voce del catalogo condiviso su cui si vota; può avere attributi extra schemaless. | `app/Models/Rating.php`, `app/Models/BaseRating.php` (`extra_attributes`) |
| Voto (rating morph) | Il voto effettivo di un criterio su un modello, sul pivot `rating_morph`, con campo `value`. | `app/Models/RatingMorph.php`, `app/Models/BaseRatingMorph.php:97`, `app/Datas/RatingMorphData.php` |
| Host valutabile | Modello che può ricevere voti; espone la relazione `ratings()` (`MorphToMany`). | `app/Models/Contracts/HasRatingContract.php`, `app/Models/Traits/HasRatingsTrait.php` |
| Host astratto | Ancora pe

### `graphify-map.md` — Rating Module: Mappa Graphify


# Rating Module: Mappa Graphify

**Versione:** 1.1.0 | **Modulo:** Rating | **Data:** 2026-08-02

---
## 📌 Cosa fa il modulo Rating

Il modulo **Rating** gestisce:
- **Valutazioni polimorfiche**: Rating riusabile su qualsiasi modello (users, media, content, scede)
- **Aggregazioni in tempo reale**: sum, count, average delle valutazioni per entity
- **Like system**: Support per like/dislike tramite RatingMorph pivot
- **Schemaless attributes**: Campi custom con validazione rule-based
- **Media integration**: Attachment di immagini/icone via Spatie MediaLibrary

---

## 🏗️ Architettura Essenziale

### Entry Points

### `investigation/investigation.md` — Investigation: Aggregation Model

# Investigation: Aggregation Model

## Problem Statement
Analisi delle feature mancanti nel modulo Rating.

## Current State
- Documentazione esistente: 67 stories
- Architettura: Actions,Aggregates,Console,Contracts,DataObjects,Datas,Enums,Filament,Http,Models,Providers,View,

## Feature Missing
1. Feature A - descrizione
2. Feature B - descrizione
3. Feature C - descrizione

## Proposed Solution
- Implementare le feature A/B/C usando le regole BMAD
- Seguire: no controller, no services layer, module providers manifest

## Acceptance Criteria
- [ ] APCA contrast ≥75 body, ≥45 large-bold

### `laravel-13-upgrade.md` — Upgrade Laravel 13 - Rating 🐄✨


# Upgrade Laravel 13 - Rating 🐄✨

## 🎯 Visione Architetturale
L'upgrade a Laravel 13 per il modulo **Rating** non è un mero aggiornamento tecnico, ma un atto di purificazione zen. Seguendo i dettami della **Super Mucca**, ogni riga di codice è stata meditata per raggiungere la massima indipendenza.

## 🧘 Principi Applicati
1.  **Isolamento (SOLID)**: Il modulo dichiara ora esplicitamente le proprie dipendenze, riducendo l'accoppiamento con il core.
2.  **Semplicità (KISS)**: Rimossi i wrapper obsoleti e le dipendenze ridondanti.
3.  **Memoria (Documentation)**: Questo documento funge da memoria persistente dell'evoluzione del modulo.

## 🛠️ Modifiche Eseguite
- [x] **PHP ^8.4**: Allineamento ai requisiti di Laravel 13.
- [x] **composer.json**: Aggiornato con `laravel/framework: ^13.0` e `

### `launch-plan.md` — Product Launch Plan: Rating Module


# Product Launch Plan: Rating Module

## 🚀 Launch Overview
- **Launch Date:** Q2 2026
- **Launch Lead:** @CoreTeam

## 🎯 Launch Goals
- Deploy stable version of Rating Module.

### `merge-conflict-files-list.md` — merge-conflict-files-list


See canonical documentation: ../../../Themes/docs/shared-components/merge-conflict-files-list.md

### `merge-conflicts-list.md` — merge-conflicts-list


See canonical documentation: ../../../Themes/docs/shared-components/merge-conflicts-list.md

### `metodi-duplicati-analisi.md` — 🐄⚡ ANALISI METODI DUPLICATI - SUPER MUCCA EDITION


# 🐄⚡ ANALISI METODI DUPLICATI - SUPER MUCCA EDITION

**Powered by**: Super Mucca AI 🐄✨  
**Data**: 15 Ottobre 2025  
**Versione**: 2.0 ULTIMATE  
**Confidenza**: 99.9% (Dati Reali dal Codice)

---
## 🎯 Executive Summary

Analisi **REALE e APPROFONDITA** di **18 moduli** + **2 temi** del framework Laraxot/Filament.

### Dati Chiave (VERIFICATI)

| Metrica | Valore | Fonte |
|---------|--------|-------|
| **Moduli Analizzati** | 18 | Directory scan |
| **Temi Analizzati** | 2 (Sixteen, TwentyOne) | Directory scan |
| **BaseModel Totali** | 10 | File count |

### `metodi_duplicati_analisi.md` — metodi_duplicati_analisi


See canonical documentation: ../../../Themes/docs/shared-components/METODI_DUPLICATI_ANALISI.md

---

<!-- Merged from METODI_DUPLICATI_ANALISI.md, which collided with this file on case-insensitive filesystems. -->

---
module: theme
topic: METODI_DUPLICATI_ANALISI
canonical: ../../../Themes/docs/shared-components/METODI_DUPLICATI_ANALISI.md
---

See canonical documentation: ../../../Themes/docs/shared-components/METODI_DUPLICATI_ANALISI.md

### `model-factory-coverage.md` — Rating: copertura Model → Migration / Seeder / Factory


# Rating: copertura Model → Migration / Seeder / Factory

Obiettivo: ogni modello concreto (non-pivot / non-astratto) deve avere
migration + seeder + factory.

## Modelli in `app/Models/*.php`

| Modello | Tipo | Tabella | Concreto? | Factory |
|---|---|---|---|---|
| `Rating` | `BaseRating` → `BaseModel` → `XotBaseModel` | `ratings` | sì | **`RatingFactory` (definition realistica)** |
| `RatingMorph` | `BaseMorphPivot` → `MorphPivot` | `rating_morph` | **pivot → skip** |: |
| `BaseRating` | astratto |: | no (abstract) |: |
| `BaseRatingMorph` | astratto |: | no (abstract) |: |
| `BaseModel` | astratto |: | no (abstract) |: |
| `BaseMorphPivot` | astratto |: | no (abstract) |: |

## Lavoro svolto

- `database/factories/RatingFactory.php`: era uno **stub** (`definition()` restituiva

### `module.md` — Rating Module: Doctrine


# Rating Module: Doctrine

## Scope (Scopo)

Rating gestisce valutazioni con scale multiple (stellari, numeriche, like/dislike), votazioni, e attributi schemaless. Trasforma opinioni in dati quantitativi.

## Religion (Religione)

**"Ogni voto è un dato, non un'opinione."** Le valutazioni sono segnali quantificabili: raccolti strutturatamente, analizzabili, aggregabili.

## Philosophy (Filosofia)

- **Inheritance pattern**: BaseRating → Rating
- **Schemaless attributes**: flessibilità per attributi extra
- **Value object**: il rating come oggetto valore
- **Aggregation-ready**: media, somme efficienti
- **Multiple scales**: supporto per scale diverse

## Policy (Politica)

### `multi-org-sync-laraxot-provtv.md` — Sincronizzazione multi-organizzazione (laraxot + provtv)


# Sincronizzazione multi-organizzazione (laraxot + provtv)

## Cosa è stato fatto

Questo repository è tracciato da due remote GitHub (`laraxot` = org upstream canonica,
`provtv` = org operativa del progetto ptvx). Il 2026-07-21 è stata eseguita una
sincronizzazione completa seguendo `bashscripts/tools/prompts/02-gitmodules-sync.md`:
fetch di tutti i remote, quality gates (PHPStan L10, PHPMD), risincronizzazione dopo ogni modifica.

## Problemi riscontrati e risolti

- **Clone shallow**: il repo era stato clonato con storia troncata, causando push
  respinti (`did not receive expected object`). Fix: `git fetch --unshallow` su tutti i remote.
- **Storie scollegate ("unrelated histories")**: alcuni repo avevano un branch `dev`
  remoto rigenerato senza antenato comune con la storia locale. 

### `no-ai-tool-scaffold-dirs.md` — Perché queste cartelle non devono esistere qui


# Perché queste cartelle non devono esistere qui

Regola canonica: [module-theme-root-cleanup.md: Rule 5](../../../../docs/wiki/rules/module-theme-root-cleanup.md).

Rimosse in questo modulo: `_docs/`, `scripts/`, `bashscripts/`, `docs/archive|archived|legacy|workbench/`, `.circleci/`, `.claude-audit/`, `tests/.claude-audit/`, `_bmad-output/`, `test-results/`, `.devcontainer/`, `.kilocode/`, `.kiro/`, `.ralph/` (dove presenti) e aggiunte al `.gitignore` di questo modulo.

**Perché**: questo modulo vive anche come repo Git indipendente (multi-repo); ogni agente/tool AI o pipeline CI che gira in quella root scrive lì la propria cache/scaffold locale (skill `.kiro/`, output `_bmad-output/`, stato `.ralph/`, audit `.claude-audit/`, log `test-results/`), ignorando che quella root è in realtà u

### `no-git-lfs.md` — Git LFS non si usa in questo progetto


# Git LFS non si usa in questo progetto

Vale per il repo root, per `bashscripts/` e per ogni modulo e tema. Questo modulo non fa
eccezione.

## La regola

I binari: immagini, font, PDF, archivi: si versionano come **blob git normali**.

Vietato:

- aggiungere `filter=lfs diff=lfs merge=lfs` in un qualunque `.gitattributes`;
- eseguire `git lfs install` o `git lfs track` dentro questo repo;
- committare come contenuto di un file il testo `version https://git-lfs.github.com/spec/v1`.

## Perche'

Non e' una preferenza di stile, e' il risultato di incidenti ripetuti.


### `nwidart-test-convention.md` — Nwidart Test Convention: Rating

# Nwidart Test Convention: Rating

- Tests: `laravel/Modules/Rating/tests/`.
- Module fixtures: `laravel/Modules/Rating/tests/Fixtures/`.
- Application, cross-module and theme tests may live under `laravel/tests/`.
- Never create a second `laravel/tests/Modules/Rating/` tree.

### `phpstan-errors-roadmap.md` — PHPStan Level 10 Errors Roadmap - Modulo Rating

> **Superseded / storico.** Canonico modulo: [phpstan-fixes.md](phpstan-fixes.md). Procedura: [11-phpstan.md](../../../../bashscripts/docs/prompts/11-phpstan.md). Indice: [index.md](index.md).

# PHPStan Level 10 Errors Roadmap - Modulo Rating

**Data**: 2026-01-12  
**Modulo**: Rating  
**Livello PHPStan**: 10  
**Status**: ✅ **COMPLETATO - 0 Errori**

---

## 📊 Errori Identificati

### Totale Errori: 2

Entrambi gli errori riguardano PHPDoc con classi sconosciute.

1. **`app/Models/Rating.php`** (Linea 121)
   - **Errore**: `PHPDoc tag @property for property $creator contains unknown class Modules\Fixcity\Models\Profile`
   - **Tipo**: `class.notFound`

### `phpstan-linked-to-contract.md` — Contratto linkedTo e accesso a parent_id


# Contratto linkedTo e accesso a parent_id

Ripresa della [story BMAD 5.79](../../../../docs/stories/5.79.phpstan-542-errori-swarm-xot-user-longtail.story.md),
scope `codex-rating`. Il coordinatore possiede PHPStan e la cache condivisa;
il worker modifica sotto lock soltanto il metodo di relazione, l'accesso nel test
e questa documentazione. Nessuna modifica a schema o migrazioni.

## Evidenza e correzione

`git log -S 'function linkedTo'` nel repository principale identifica il commit
`2c7055584f`: durante il refactor adjacency list viene eliminato anche `linkedTo()`.
Il trait `HasRecursiveRelationships` fornisce le relazioni gerarchiche, ma non
questa relazione polimorfica. La storia del repository Rating, commit `60cc54b`,
conserva il contratto precedente:

```php
/** @return MorphTo<M

### `phpstan-swarm.md` — PHPStan swarm — Rating (2026-09-07)


# PHPStan swarm — Rating (2026-09-07)
- 815 errori iniziali mappati (subagent PHPStan)
- Corretto SupportedLocale::toArray() (override esplicito)
- DB irraggiungibile → Pest saltato
- Lock mantenuto fino a chiusura su richiesta
- Second brain aggiornato in docs/chat/quality-gates-swarm.md


### `prd.md` — PRD: Rating Module


# PRD: Rating Module

## 📋 Overview
- **Author:** Gemini CLI
- **Status:** Draft
- **Target Release:** 1.0.0

## ❓ Problem Statement
Specialized logic for Rating needs a dedicated, type-safe Module to ensure maintainability.

## 🎯 Goals & Success Metrics
- **Goal 1:** 100% PHPStan L10 compliance.
- **Goal 2:** Seamless integration with XotBase.

### `product-launch-plan.md` — Rating - Product Launch Plan


# Rating - Product Launch Plan

> Piano di lancio. Modulo.
> Launch readiness stimata: 64%.

## Obiettivo del lancio

Rilasciare **Rating** in modo controllato, misurabile e coerente con il suo ruolo: outcome, rating e segnali di preferenza/mercato.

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
| **Last Updated** | 2026-03-03 |
| **Owner** | User Team |
| **Module** | Rating |
| **Repository** | laraxot/module_rating_fila5 |

---

## 1. Panoramica del Prodotto

### Descrizione Breve
Il modulo Rating fornisce un sistema per **ratings e valutazioni** con supporto per attributi schemaless. Permette di aggiungere valutazioni a qualsiasi entità.

### `product-roadmap.md` — Rating - Product Roadmap


# Rating - Product Roadmap

> Documento vivente. Modulo.
> Maturita' stimata: 64% implementato, 36% gap residuo.

## Visione di avanzamento

Questo roadmap traduce il PRD in sequenza di rilascio per **Rating**, che nel progetto copre: outcome, rating e segnali di preferenza/mercato.

## Orizzonte 0-30 giorni

- chiudere i gap P0 descritti in [PRD](prd.md)
- riallineare codice, test e documentazione
- rimuovere le ambiguita' tra stato reale e stato percepito

## Orizzonte 30-90 giorni

- consolidare test, osservabilita' e metriche
- completare le superfici utente o admin critiche

### `product-strategy.md` — Rating - Product Strategy


# Rating - Product Strategy

> Strategia prodotto. Modulo.
> Allineamento strategico stimato: 64%.

## Missione

Portare **Rating** a uno stato in cui il progetto ottiene un vantaggio netto e misurabile su questa area: outcome, rating e segnali di preferenza/mercato.

## Problema da risolvere

- chiarire il ruolo del componente nel sistema
- evitare sovrapposizioni con altri moduli o temi
- rendere il valore del componente esplicito e verificabile

## Principi strategici

- DRY: riuso prima di duplicare
- KISS: superfici semplici e veritiere

### `project-completion-gaps.md` — Lacune di completamento: Rating


# Lacune di completamento: Rating

## Esito

Questo censimento documentale non certifica il completamento funzionale del module.
Il completamento resta **non dimostrato** finché non sono chiusi e verificati i criteri
sotto elencati e le story aperte del modulo/tema in `docs/sprint-status.yaml`.

## Evidenza documentale rilevata

- Markdown sotto `docs/`: **567**.
- Story BMAD trovate (`*.story.md`): **149**; il conteggio non implica che siano
  concluse né che coprano tutti i requisiti.
- Frontmatter iniziale presente: **563/567**.
- README/purpose mancanti: Nessun README/purpose mancante nella verifica.
- Controllo frontmatter: 4 Markdown senza frontmatter rilevato con controllo apertura file (`---` iniziale); correggere e validare il frontmatter.

## Lavoro necessario per poter chiudere

### `prompts/01.md` — 01


in laravel/Modules/Rating/app/Models/BaseRating.php ci deve essere use \Staudenmeir\LaravelAdjacencyList\Eloquent\HasRecursiveRelationships;
e non andiamo a replicare metodi come parent o children analizza a fondo il tuo errore e fa tutto il possibile a fin che non capiti mai piu' , come sempre devi fare tutto con bmad + second brain 

studia a fondo laravel/Modules/Rating/app/Models/Traits/HasRatingsTrait.php come vedi abbiamo il select , dobbiamo aggiungere "altro" e se selezionato la texarea "note" del rating morph deve essere obbligatoria , non devi fare codice , devi solo documentare e fare tutti i documenti bmad

percio' quando rating ha figli mostra 2 campi il select e una textarea , il valore del select viene salvato nel ratingmorph campo value e il valore della textarea nel ratin

### `prompts/02.md` — 02


in 'export_xls' => ExportXlsAction::make('export_xls'), se un rating ha children non devi mostrare il valore , ma mostrare il campo txt del rating con quell'id per capire meglio potresti studiare laravel/Modules/Rating/app/Models/Traits/HasRatingsTrait.php  ma dato che dobbiamo sempre pensare a componenti riutilizzabili penso che dovrei lavorare dentro il metodo getXlsFields di IndennitaResponsabilitaResource , anche perche' se il rating ha figli bisogna aggiungere anche il campo note sempre di quel pivot , come sempre analizza a fondo, ragiona a fondo, capisci lo scopo e prima crea tutti i documenti di bmad, poi li ristudi, poi implementi poi controlli 

### `purpose.md` — Rating: perche' esiste


# Rating: perche' esiste

## Lo scopo in una frase

**Rating rende "dare un punteggio a qualcosa" un meccanismo unico e riusabile, invece
di una tabella di voti reinventata in ogni modulo che valuta.**

## L'evidenza

- `Rating`, `RatingMorph`, piu' le basi `BaseRating`, `BaseRatingMorph`: il modello e'
  **polimorfico**: un punteggio puo' agganciarsi a qualunque entita'.
- Solo 59 file PHP: e' il modulo piu' piccolo del dominio, ed e' giusto cosi'.
- I moduli che lo usano si vedono dai loro modelli: `Rating`/`RatingMorph` compaiono in
  Performance, Progressioni e IndennitaResponsabilita.

## Perche' vale la pena che sia un modulo

Senza Rating, tre moduli avrebbero tre tabelle di punteggi con tre convenzioni diverse
su scala, arrotondamento e storicizzazione. La domanda "che punteggio h

### `qmd-setup.md` — QMD Setup per Module **Rating**


# QMD Setup per Module **Rating**

## Configurazione QMD per Questo Module

### Collection Configuration

Il progetto usa una collection QMD centralizzata in `.qmd/index.yml` che include tutti i moduli.

### Ricerca Locale vs Globale

**Ricerca locale** (solo questo modulo):
\`\`\`bash
qmd search "<topic>" -c rating
# Cerca solo in ./laravel/Modules/Rating/docs/wiki/
\`\`\`

**Ricerca globale** (tutto il progetto):
\`\`\`bash
qmd search "<topic>"

### `quality-audit.md` — Audit di qualita: modulo Rating


# Audit di qualita: modulo Rating

Misurato il 1 settembre 2026 a tree fermo. Ogni numero viene da un comando
eseguito, non da una stima; i comandi sono in fondo, cosi la misura si puo
rifare e contestare.

## Stato misurato

| Metrica | Valore |
|---|---:|
| File PHP | 137 |
| Righe di codice | 6678 |
| File di test `*Test.php` | 20 |
| Casi di test | 125 |
| Casi di test per file PHP | 0.91 |
| `@phpstan-ignore` nel codice | 2 |
| Rilievi PHPMD su `app/` | 38 *(analisi parziale: abortita in corso)* |
| PHPInsights: Code | 97.6 % |
| PHPInsights: Complexity | 100.0 % |

### `rating-architecture.md` — Rating System - Architecture Analysis & Fixes


> Nota 2026-10-14 (docs-audit): Analisi nata da un errore di compilazione in IndennitaResponsabilita, modulo che non esiste in questo repository (ls laravel/Modules, 2026-10-14); lo stato 'Implementation Ready' non descrive il codice di Modules/Rating. Contenuto non riscritto, verificare prima di usarlo.

# Rating System - Architecture Analysis & Fixes

**Module**: Rating (Agnostic)  
**Context**: IndennitaResponsabilita compilation error  
**Date**: 2026-02-11  
**Status**: Analysis Complete, Implementation Ready

---

## 📋 Current Problem Analysis

### Error Messages in IndennitaResponsabilita
```
The Responsabilità di spesa must be a number.
The Realizzazione piani e programmi must be a number.
The Supporto decisioni del Dirigente must be a number.
The selected tot is invalid.

### `ratings-value-field-types.md` — Analisi: tipi di campo per `value` in `rating_morph`

# Analisi: tipi di campo per `value` in `rating_morph`

## Contesto

- **Tabella**: `rating_morph` (pivot tra `ratings` e modello host)
- **Campo**: `value` (voto dell'utente su un criterio)
- **Stato attuale**: `value` è `int` nullable (NULL = non valutato, 0 = valutato zero)
- **Obiettivo**: brainstorming sui tipi di campo per `value` senza implementare

## Tipi di campo analizzati

| Tipo | Descrizione | Pro | Contro |
|------|-------------|-----|--------|
| **Intero** | `int` nullable | Semplice, queryabile | Solo numeri interi |
| **Decimale** | `decimal(10,3)` nullable | Supporta frazioni | Più complesso da gestire |
| **Select** | `int` FK verso `options` tabella | Opzioni predefinite | Richiede tabella opzioni |
| **Radio** | `int` con opzioni fixed | Scegli una opzione | Limitato 

### `readme-en.md` — ⭐ Rating: English presentation


# ⭐ Rating: English presentation

[![Domain-Rating](https://img.shields.io/badge/Domain-Polymorphic%20Rating-FF6F00.svg)](#)
[![Laravel 13](https://img.shields.io/badge/Laravel-13-red.svg)](https://laravel.com/)
[![Filament 5](https://img.shields.io/badge/Filament-5-ffab00.svg)](https://filamentphp.com/)
[![PHP 8.4+](https://img.shields.io/badge/PHP-8.4+-777BB4.svg)](https://php.net/)
[![PHPStan Level 10](https://img.shields.io/badge/PHPStan-Level%2010-brightgreen.svg)](https://phpstan.org/)
[![PSR-12](https://img.shields.io/badge/Code-PSR--12-blue.svg)](https://www.php-fig.org/psr/psr-12/)
[![Strict Types](https://img.shields.io/badge/PHP-strict__types-1-informational.svg)](#)
[![Laraxot Modules](https://img.shields.io/badge/Architecture-Modular-purple.svg)](#)
[![Rating Module](https://

### `redundancy-analysis.md` — redundancy-analysis


See canonical documentation: ../../../Themes/docs/shared-components/REDUNDANCY_ANALYSIS.md

### `redundancy-audit.md` — Rating redundancy audit 2026-05-21


# Rating redundancy audit 2026-05-21

High-risk findings:
- Favorite Livewire views are byte-identical in multiple paths:
  - `resources/views/livewire/favorite2.blade.php`
  - `resources/views/livewire/favorite/favorite2.blade.php`
  - `resources/views/livewire/favorite/streamit.blade.php`
- `favorite.blade.php` and `favorite/default.blade.php` are also byte-identical.
- `admin/dashboard/item.blade.php` is duplicated with `Modules/Fixcity`.
- PHP CS Fixer config files duplicate common module boilerplate.

Risk:
- Livewire view resolution can drift when multiple files imply the same component intent.
- Dashboard item ownership between Rating and Fixcity is unclear.

Suggested cleanup order:
1. Identify Livewire component class/view mapping, then keep only the resolved view.
2. If dashboar

### `redundancy-report.md` — Redundancy Report: Modulo Rating


- Inventario [ridondanze cross-modulo](../docs/redundancy-report.md)
- Concetti [ridondanze cross-cutting](../Xot/docs/wiki/concepts/ridondanze-cross-cutting-codebase.md)

# Redundancy Report: Modulo Rating

> Generato: 2026-05-21 | Analisi automatica deep-scan

## Rilevamenti rapidi (scan modulo)

- **Filament:** 2 `*Resource.php` (`RatingResource`, `RatingMorphResource`); nessun nome Resource duplicato a livello root, ma **classi Table gemelle** in `RatingResource/Tables/` (`RatingTable.php` + `RatingsTable.php`) e in `RatingMorphResource/Tables/` (`RatingMorphTable.php` + `RatingMorphsTable.php`): verificare quale è referenziata e rimuovere l’altra.
- **Widget / RelationManager duplicati:** `StatsOverview` in `Filament/Widgets/` e in `HasRatingResource/Widgets/`; `RatingsRelationManage

### `release-marketing-standard.md` — Release e README marketing — Rating


# Release e README marketing — Rating

## Scopo

Ogni modulo/tema deve essere pubblicabile, comprensibile e desiderabile: workflow release, changelog automatico e README vetrina.

## File canonici locali

- `../README.md`
- `../.github/workflows/semantic-release.yml`
- `../.releaserc.json`
- `../CHANGELOG.md`

## Confidenza

La configurazione usa semantic-release con Conventional Commits, changelog, GitHub release e commit automatico del changelog.

### `roadmap/acceptance-criteria.md` — Criteri di accettazione per le fasi


# Criteri di accettazione per le fasi

Criteri misurabili e verificabili per considerare completata ogni fase della roadmap.  
Riferimento architettura: [architecture.md](../../ARCHITECTURE.md).

---

## Fase 1 · Stabilizzazione della base tecnica

### PHPStan e tipi

- [ ] `./vendor/bin/phpstan analyse Modules/Rating --memory-limit=-1` eseguito dalla root `laravel/` termina con **0 errori**.
- [ ] Nessun file PHP nel modulo senza `declare(strict_types=1);`.
- [ ] Nessun metodo pubblico/protetto senza tipo di ritorno esplicito (eccetto override documentati).
- [ ] Nessun uso di `property_exists()` su istanze Eloquent; sostituiti con `isset($model->attr)` o `Schema::hasColumn()` dove appropriato.

### Modelli e relazioni

- [ ] Ogni modello in `Modules/Rating/Models/` estende `Modules\Rati

### `roadmap/dependencies.md` — Dipendenze e confini del modulo Rating


# Dipendenze e confini del modulo Rating

Relazioni con altri moduli e pacchetti, cosa il modulo **dipende** e da cosa può essere **usato**.

---

## Dipendenze in ingresso (il Rating dipende da)

- **Laravel / Framework**: Laravel 13, Eloquent, migrazioni, container.
- **Xot**: classi base Filament (`XotBaseResource`, `XotBasePage`, …), convenzioni di namespace e traduzioni, eventuale `XotBaseMigration`.
- **Spatie (se in uso)**: es. `spatie/schemaless-attributes` per `extra_attributes` sul modello Rating (vedi [architecture.md](../../ARCHITECTURE.md)); versioni allineate al `composer.json` del modulo.
- **Nessun modulo di dominio applicativo**: Rating non deve dipendere da User, Patient, Cms, ecc. per la sua logica core.

---

## Dipendenze in uscita (chi usa il Rating)

- **Moduli cons

### `roadmap/metrics.md` — Metriche e obiettivi di qualità


# Metriche e obiettivi di qualità

Indicatori misurabili per lo stato del modulo e il successo delle fasi.

---

## Qualità codice

| Metrica | Obiettivo | Come verificare |
|--------|-----------|-----------------|
| PHPStan | 0 errori Level 10 | `./vendor/bin/phpstan analyse Modules/Rating --memory-limit=-1` da `laravel/` |
| Strict types | 100% file PHP | `declare(strict_types=1);` in ogni file |
| Return types | 100% metodi pubblici/protetti | Analisi manuale o PHPStan |
| Estensione base | Tutti i modelli | Ogni modello estende `BaseModel` del modulo |

---

## Test


### `roadmap/phases.md` — Fasi di Sviluppo del Modulo Rating


# Fasi di Sviluppo del Modulo Rating

## Fase 1 · Stabilizzazione della base tecnica

### Obiettivi

- Portare il modulo a **PHPStan Level 10** senza errori.
- Allineare tutte le dipendenze e il codice a **Laravel 13** e **Filament v5**.
- Garantire che il modulo sia **sicuro da riutilizzare** in altri progetti Laraxot senza regressioni.

### Attività

- Normalizzare namespace, tipi di ritorno e nullable secondo le regole Laraxot Core.
- Verificare che tutti i modelli del modulo estendano il `BaseModel` corretto del modulo.
- Adeguare eventuali Resource / Widget Filament alle XotBase classes e alle regole:
  - niente `->label()` / `->placeholder()` / `->helperText()`
  - array con **chiavi stringa** per `getTableColumns()`, `getTableFilters()`, `getInfolistSchema()`.
- Aggiungere o correg

### `roadmap/quality.md` — Checklist Qualità Modulo Rating


# Checklist Qualità Modulo Rating

Questa checklist serve come riferimento operativo per mantenere il modulo `Rating` allineato agli standard Laraxot (PHPStan Level 10, PSR-12, documentazione aggiornata).

## Qualità del codice

- [ ] Tutti i file PHP espongono `declare(strict_types=1);`.
- [ ] Tutte le funzioni e i metodi hanno tipi di ritorno espliciti.
- [ ] Nessun uso di `mixed` se non strettamente necessario (e documentato).
- [ ] Nessun modello estende direttamente `Illuminate\Database\Eloquent\Model` o `Modules\Xot\Models\XotBaseModel`: si usa sempre il `BaseModel` del modulo.
- [ ] Nessun uso di `property_exists()` sui modelli Eloquent.
- [ ] Nessun override di `table()` o di metodi marcati come `final` nelle XotBase classes.

## Static analysis e testing

- [ ] PHPStan Level 10 p

### `roadmap/vision.md` — Visione del Modulo Rating


# Visione del Modulo Rating

Il modulo `Rating` ha l'obiettivo di fornire un'infrastruttura **agnostica e riusabile** per la gestione di criteri di valutazione e punteggi, indipendente dal dominio applicativo specifico.

## Obiettivi di business

- Definire un modello di **rating generico** applicabile a qualunque entità (utente, servizio, struttura, progetto, ecc.).
- Supportare scenari in cui **più moduli** consumano il sistema di rating senza duplicare logica o tabelle.
- Permettere la configurazione di **criteri di valutazione** flessibili (peso, scala, vincoli) mantenendo la semplicità d’uso.
- Abilitare reportistica e analisi sui punteggi senza introdurre logica di domain-specific nel modulo Rating.

## Obiettivi tecnici

- Esposizione di un `HasRatingsTrait` riusabile, con relazion

### `roadmap-miglioramenti.md` — Roadmap: Rating, il modulo più piccolo con la coscienza più pulita


# Roadmap: Rating, il modulo più piccolo con la coscienza più pulita

> Numeri misurati: [`docs/cosa-migliorare.md`](cosa-migliorare.md) (80,
> 2026-09-01): PHPStan 0, PHPMD app/ 38 ⚠, Code 97.6, Arch 78.6, 125 casi
> test, coverage 80,8%. Coverage più alta dei cinque moduli qui analizzati e
> il Code score migliore: coerente con quello che segue, un modulo piccolo
> che si prende cura di sé: con l'eccezione dei due trait morti sotto.

59 file PHP, il più snello dei cinque moduli qui analizzati, e l'unico dove i
`@phpstan-ignore` trovati in `app/` non sono scuse ma referti firmati:

```
app/Models/Traits/RatingTrait.php:20
/** @phpstan-ignore trait.unused (verificato zero consumer in questo repo il 2026-09-01) */

app/Models/Traits/HasRating.php:12
/** @phpstan-ignore trait.unused (verifi

### `roadmap.md` — Product Roadmap - Rating Module


# Product Roadmap - Rating Module

## 🎯 Vision & Strategy
Develop the Rating Module as a high-performance, specialized component of the Laraxot ecosystem.

## 🗓️ Timeline
### Q1 2026: Foundation
- Standardize Rating Module Documentation - *Status: Shipped*
- PHPStan Level 10 Audit - *Status: In Progress*

### `root-file-policy.md` — Root file policy


# Root file policy

Updated: 2026-07-08

Root hygiene for this owner follows the project rule: no root .txt files, at most four root .md files, and at most one root .code-workspace named after the module or theme.

Archived root files live in:

- docs/root-txt-files/ (0 files)
- docs/root-md-files/ (2 files)
- docs/root-code-workspace-files/ (1 files)

Current root counts after normalization: 3 markdown files, 1 workspace files.

### `root-files-hygiene.md` — Root files hygiene


# Root files hygiene

## 2026-07-08 16:51

- created `Rating.code-workspace` as the single canonical root workspace file.

### `scopo.md` — Rating: scopo, confini e come servirlo meglio


# Rating: scopo, confini e come servirlo meglio

## Lo scopo, dedotto dal codice

Rating non è una foglia applicativa: è **una piattaforma**, come Xot e Sigma. Non
contiene le valutazioni di nessun dominio: contiene la forma che una valutazione ha in
questo progetto, e le classi Base che i moduli di dominio estendono per averla.

| Fatto | Dove si verifica | Cosa significa |
|---|---|---|
| 10 classi fuori dal modulo estendono `BaseRating` o `BaseRatingMorph` | `Modules/{Ptv,Performance,Progressioni,IndennitaResponsabilita,IndennitaCondizioniLavoro}/app/Models/Rating.php` e `RatingMorph.php` | ogni dominio ha i propri rating, sulla propria connessione, ma la stessa struttura |
| `BaseRatingResource`, `BaseRatingMorphResource`, `BaseRatingsTable`, `BaseRatingForm`, `BaseListRatings` | `app

### `select-nelle-valutazioni-analisi.md` — Un criterio di valutazione con risposta a scelta: analisi


# Un criterio di valutazione con risposta a scelta: analisi

**Stato: brainstorming.** Nessun codice scritto, nessuna decisione presa. Serve a
mettere le strade sul tavolo con i numeri veri, non a chiuderne una.

## La domanda posta

Fra le valutazioni serve anche un **select**. Le due strade proposte:

1. aggiungere al rating un campo `data` di tipo JSON con i valori del select;
2. usare padre/figlio: `parent_id` c'è già: e far diventare i figli le opzioni.

## La domanda si sdoppia, ed è il punto

Sono **due** domande, e vengono confuse perché di solito si risolvono insieme:

| | |
|---|---|
| **dove vivono le opzioni** | la lista di scelte offerte: «Base / Media / Alta» |

### `sprint-planning-meeting.md` — Rating - Sprint Planning Meeting


# Rating - Sprint Planning Meeting

> Documento operativo per sprint planning. Modulo.
> Preparazione stimata: 64%.

## Obiettivo sprint

Spostare **Rating** in avanti sui gap P0/P1 piu' vicini al valore, evitando lavoro decorativo o non verificabile.

## Input richiesti

- [PRD](prd.md)
- [Product Roadmap](product-roadmap.md)
- issue e discussion aperte
- quality gates del componente

## Proposta agenda

1. Stato attuale e percentuali

### `sprint-planning.md` — Sprint Planning: Rating Module


# Sprint Planning: Rating Module

## 🏁 Sprint Goal
Finalize documentation and validation for Rating.

### `stories/01.Rating-phpstan-fix.story.md` — BMAD Story - Rating PHPStan Fix


# BMAD Story - Rating PHPStan Fix
Date: Sun Sep  6 04:36:00 PM CEST 2026
Status: Done: vedi `phpstan-Rating-fix.md` per il record completo (6 → 0 errori, 2026-09-06)

Duplicato dello stub `phpstan-Rating-fix.md`: non rieseguire, dettagli e verifica
finale sono in quel file per evitare storie doppie sullo stesso scope.

## 2026-10-07 - fase C: `ratingMorphTypes()` non definito (4 errori `method.notFound`)

- Scopo: `HasRatingsTraitMorphTypesTest` descrive il contratto di `HasRatingsTrait` per i morph
  type di `rating_morph.model_type` (alias della morph map + FQCN), anche su figlio STI.
- Causa radice: il metodo era sparito dal trait (regressione, non rename ne' visibilita').
- Fix: ripristinato il contratto nel trait; dettagli, verifica e deviazioni in
  [rating-morphs-sti-parent-fqcn](.

### `stories/01.rating-phpstan-fix.story.md` — BMAD Story - Rating PHPStan Fix


# BMAD Story - Rating PHPStan Fix
Date: Sun Sep  6 04:36:00 PM CEST 2026
Status: Done: vedi `phpstan-Rating-fix.md` per il record completo (6 → 0 errori, 2026-09-06)

Duplicato dello stub `phpstan-Rating-fix.md`: non rieseguire, dettagli e verifica
finale sono in quel file per evitare storie doppie sullo stesso scope.

### `stories/1.1.base-rating-factory.story.md` — Story 1.1: `BaseRatingFactory`


# Story 1.1: `BaseRatingFactory`

## Perché la story sta in Rating e non in Ptv

Perché `Rating` è il modulo che possiede `Models\BaseRating`. La `Base*` di un pezzo del
corredo segue il **modello base**, non un modulo scelto per rango: `Option` ha la base in Ptv
perché lì sta `BaseOption`; `Rating` ha la base qui.

Se `BaseRatingFactory` finisse in Ptv, la piattaforma HR saprebbe come si costruisce un
criterio di valutazione: conoscenza che non le appartiene. La prova che la distinzione è
reale: `Ptv\Database\Factories\RatingFactory` ora estende una base **di questo modulo**. Su
`Rating`, Ptv è un consumatore come Performance o Progressioni.

Regola generale: [`Modules/Xot/docs/legge-del-corredo.md`](../../../Xot/docs/legge-del-corredo.md).

## Stato misurato prima dell'intervento

`Rati

### `stories/1.1.create-scheda.story.md` — 1.1: Create Scheda


# 1.1: Create Scheda

**Story ID:** 1.1
**Epic:** 1: Scheda Management Workflows
**Slug:** create-scheda
**Status:** backlog

## Story

As an evaluator,
I want to create, view, edit (while in draft), and delete a Scheda evaluation record for an employee,
so that I can record performance scores with validated, structured data before submitting it.

## Acceptance Criteria

<!-- LOCKED. External dev tools must not edit Acceptance Criteria. -->

1. Evaluator can create a new Scheda via a Filament form with fields: employee (select), evaluation_type (Individuale | Dirigente), year, and per-criterion scores.
2. Form rejects submission when any required field is missing, `year < 2020`, or any score is outside `[1, 10]`; validation errors display inline on the offending field.

### `stories/1.10.search-filter.story.md` — 1.10: Scheda Search + Filter (Employee, Year, Status)


# 1.10: Scheda Search + Filter (Employee, Year, Status)

**Story ID:** 1.10
**Epic:** 1: Scheda Management Workflows
**Slug:** search-filter
**Status:** backlog

## Story

As an evaluator or HR admin,
I want to filter and search the Scheda list by employee, year, and status,
so that I can quickly locate the records I need without scrolling the full list.

## Acceptance Criteria

<!-- LOCKED. External dev tools must not edit Acceptance Criteria. -->

1. `SchedaResource`'s list page supports filtering by employee (searchable select), year (select or range), and status (`draft`/`submitted`/`approved`).
2. Filters can be combined (e.g., employee=X AND year=2026 AND status=submitted) and the result set reflects the intersection.

### `stories/1.13.foreign-key-su-rating-parent-id.story.md` — Story 1.13: nessun vincolo su `ratings.parent_id`


# Story 1.13: nessun vincolo su `ratings.parent_id`

Status: ready-for-dev

## Story

As a amministratore che riorganizza i criteri di valutazione,
I want che cancellare un criterio padre abbia un effetto dichiarato sui suoi figli,
so that i sotto-criteri non restino agganciati a un padre inesistente e non
scompaiano dalle liste senza che nessuno lo sappia.

## Acceptance Criteria

1. E' scritta la decisione fra: `FOREIGN KEY` con `ON DELETE SET NULL` (i figli
   diventano radici), `ON DELETE CASCADE` (spariscono anche i figli), oppure nessuna
   FK con riparentamento applicativo prima della cancellazione.
2. Qualunque strada, cancellare un padre **non** puo' rendere un figlio invisibile
   nella lista dei criteri.
3. Un test copre il caso: creazione padre+figlio in transazione, cancellaz

### `stories/1.3.draft-submitted-flow.story.md` — 1.3: Draft → Submitted State Flow


# 1.3: Draft → Submitted State Flow

**Story ID:** 1.3
**Epic:** 1: Scheda Management Workflows
**Slug:** draft-submitted-flow
**Status:** backlog

## Story

As an evaluator,
I want to explicitly submit a completed draft Scheda,
so that it moves out of the freely-editable draft state and becomes ready for manager sign-off.

## Acceptance Criteria

<!-- LOCKED. External dev tools must not edit Acceptance Criteria. -->

1. `Scheda.status` is constrained to enum values `draft`, `submitted`, `approved`, with `draft` as the default on creation.
2. Evaluator can transition a Scheda from `draft` to `submitted` via a "Submit" Filament action, available only when `status = draft` and all required scores are filled in.

### `stories/1.4.soft-delete-restore.story.md` — 1.4: Soft-delete + Restore Within 30 Days


# 1.4: Soft-delete + Restore Within 30 Days

**Story ID:** 1.4
**Epic:** 1: Scheda Management Workflows
**Slug:** soft-delete-restore
**Status:** backlog

## Story

As an evaluator or HR admin,
I want to restore a soft-deleted Scheda within a 30-day grace period, and have older trashed records purged automatically,
so that accidental deletions are recoverable without keeping stale data indefinitely.

## Acceptance Criteria

<!-- LOCKED. External dev tools must not edit Acceptance Criteria. -->

1. Deleting a Scheda (any status) from Filament sets `deleted_at` rather than removing the database row.
2. A soft-deleted Scheda no longer appears in the default `SchedaResource` list but is visible under a "Trashed" filter.

### `stories/1.5.bulk-create-csv.story.md` — 1.5: Bulk Create From CSV


# 1.5: Bulk Create From CSV

**Story ID:** 1.5
**Epic:** 1: Scheda Management Workflows
**Slug:** bulk-create-csv
**Status:** backlog

## Story

As an HR admin,
I want to import Scheda records in bulk from a CSV file (or clone the prior year's records),
so that I can seed evaluations quickly instead of entering them one by one.

## Acceptance Criteria

<!-- LOCKED. External dev tools must not edit Acceptance Criteria. -->

1. HR admin can upload a CSV to `SchedaResource` with columns `employee_id`, `evaluation_type`, `year`, plus one column per scoring criterion, to create multiple Scheda records at once.
2. Before committing, the system shows a preview: total row count and a sample of parsed rows.

### `stories/1.8.edit-submitted-audit-trail.story.md` — 1.8: Edit Submitted Scheda (Audit Trail)


# 1.8: Edit Submitted Scheda (Audit Trail)

**Story ID:** 1.8
**Epic:** 1: Scheda Management Workflows
**Slug:** edit-submitted-audit-trail
**Status:** backlog

## Story

As an evaluator or HR admin,
I want to correct a submitted or approved Scheda through a controlled flow that records every change,
so that necessary corrections remain possible without losing accountability.

## Acceptance Criteria

<!-- LOCKED. External dev tools must not edit Acceptance Criteria. -->

1. Evaluator/hr_admin can edit a Scheda whose status is `submitted` or `approved` through a distinct "Edit submitted" flow, separate from the draft-only edit form guarded in Story 1.3.
2. Each field change (old value, new value, field name) made through this flow is captured and persisted as an audit entry associated with

### `stories/1.9.approval-workflow-signoff.story.md` — 1.9: Approval Workflow (Manager Sign-off)


# 1.9: Approval Workflow (Manager Sign-off)

**Story ID:** 1.9
**Epic:** 1: Scheda Management Workflows
**Slug:** approval-workflow-signoff
**Status:** backlog

## Story

As a manager,
I want to approve a submitted Scheda (or have the employee raise an appeal if they dispute it),
so that finalized evaluations are formally signed off with an accountable approver.

## Acceptance Criteria

<!-- LOCKED. External dev tools must not edit Acceptance Criteria. -->

1. A manager/senior-approval role user can approve a Scheda whose status is `submitted`, setting `status = approved` and `approved_at` to the current timestamp.
2. Approval is only available on submitted records; draft records show no approve action.

### `stories/18.35.rating-morph-type-doppia-forma.story.md` — Story 18.35: `rating_morph.model_type` ha due forme


# Story 18.35: `rating_morph.model_type` ha due forme

## Il fatto

La stessa entita' compare in `rating_morph.model_type` con **due valori diversi**:

| `model_type` | righe | `value` NULL | `= 0` | `<> 0` | record distinti |
|---|---|---|---|---|---|
| `indennita_responsabilita` (alias del morph map) | 180 | 171 | 0 | 9 | 2 |
| `Modules\IndennitaResponsabilita\Models\IndennitaResponsabilita` (FQCN) | 2.045 | 614 | 243 | 1.188 | 228 |

A runtime `getMorphClass()` restituisce l'**alias**, quindi la relazione `ratings()`
genera `where model_type = 'indennita_responsabilita'` e vede **2 record su 230**.

Verificato sui record reali con `withCount`/`withSum`:

```
id=9074  (model_type alias)   ratings_count=45  ratings_sum=3547   ← corretto
id=8060  (model_type FQCN)    ratings_count=0   rat

### `stories/18.36.simplify-rating-data-create-rating-morph-data.story.md` — Story 18.36: Semplificare RatingData.php e creare RatingMorphData.php


# Story 18.36: Semplificare RatingData.php e creare RatingMorphData.php

## Il fatto

Durante la revisione del codice, è stato identificato che `laravel/Modules/Rating/app/Datas/RatingData.php` è eccessivamente complesso e non segue i principi di max DRY, max KISS, max clean code. Inoltre, manca un DTO dedicato per il pivot table `rating_morph` che sarebbe utile per gestire i dati del voto in modo consistente.

## La logica, prima del codice

Il file `RatingData.php` attualmente:
- Mescola due concetti diversi (DTO per il blocco UI e helper per lo schema della tabella)
- Ha un metodo `fromArray` eccessivamente verboso con controlli di tipo ridondanti
- Non sfrutta pienamente le capacità di Spatie Laravel Data per il casting automatico
- Manca una controparte specifica per il pivot table `

### `stories/18.37.rating-parent-adjacency-edit.story.md` — Story 18.37: Gestione parent_id e figli nel rating edit (adjacency list)


# Story 18.37: Gestione parent_id e figli nel rating edit (adjacency list)

## Il fatto

Il campo `parent_id` è già dichiarato nella tabella `ratings` (via `RatingData::updateColumns()`), ma non è ancora gestito nel form (`BaseRatingForm.php`) né nel resource. L'edit a `http://127.0.0.1:8000/indennitaresponsabilita/admin/ratings/52/edit` deve permettere:
- di selezionare un genitore (per rating figli)
- di mostrare i figli esistenti (per rating genitori)
- di gestire rating senza figli (caso più comune)

## La logica, prima del codice (BMAD + second brain)

### Studio delle fonti

- **Filament 5.x** (`github.com/filamentphp/filament/tree/5.x`): i form usano `Filament\Forms\Components` con `Select::make()`, `Section::make()`, `Repeater::make()`.
- **Filament Demo** (`github.com/filamentphp

### `stories/18.38.rating-path-column.story.md` — Story 18.38: Aggiungere colonna `path` per adjacency list


# Story 18.38: Aggiungere colonna `path` per adjacency list


> **SUPERSEDED da [18.43](18.43.rating-path-column-adjacency-list.story.md), e con una
> correzione di merito.** Questa story dice che `staudenmeir/laravel-adjacency-list`
> supporta una colonna `path` **memorizzata** in formato `'1/3/7'`, aggiornata alle
> scritture e interrogabile con `where path like '1/3/%'`. **Non e' vero**, ed e'
> verificabile nel vendor: il pacchetto e' un *adjacency list*, non un *materialized
> path*. `path` e `depth` esistono **solo dentro la CTE ricorsiva** prodotta da
> `tree()`, `ancestors()`, `descendants()`; non esistono come colonna, non si
> persistono, e una query normale non li ha. Il formato e' inoltre `52.54`: chiavi
> unite da `getPathSeparator()`, default `.`: non `1/3/7`.
>
> Anche il n

### `stories/18.39.phpstan-level10-fix-datas-filament.story.md` — 18.39 PHPStan L10 fix: Rating Datas + Filament


# 18.39 PHPStan L10 fix: Rating Datas + Filament

## Status
- ✅ **DONE** (2026-10-06)

## Summary
Fixed 5 PHPStan L10 errors across 4 files in Rating module (Datas + Filament Actions/Tables).

**Files touched:**
- `Modules/Rating/app/Datas/RatingData.php`: 2 fixes (method.notFound, cast.string)
- `Modules/Rating/app/Datas/RatingMorphData.php`: 1 fix (variable.unused)
- `Modules/Rating/app/Filament/Actions/Table/BetTableAction.php`: 1 fix (argument.type)
- `Modules/Rating/app/Filament/Tables/Columns/RatingsColumn.php`: 2 fixes (cast.string)

## Fixes Applied

### RatingData.php
1. **Line 117**: `::ordered()` undefined → replaced with `::orderBy('order_column')`
   - Spatie EloquentSortable doesn't expose `ordered()` scope; use explicit `orderBy()` on column

### `stories/18.39.ratingdata-helper-schema-migrazioni.story.md` — Story 18.39: `RatingData` come sorgente delle colonne `ratings`


# Story 18.39: `RatingData` come sorgente delle colonne `ratings`

## Il problema, misurato

Tre migrazioni vive dichiarano `ratings`:

| modulo | colonne dichiarate |
|---|---|
| `Rating` | title slug color icon rule txt · extra_attributes is_disabled is_readonly order_column |
| `IndennitaResponsabilita` | title color icon rule txt created_by updated_by · extra_attributes rule is_disabled is_readonly slug order_column |
| `Progressioni` | **identiche a IR**, riga per riga |

Due copie identiche e una che diverge su un dettaglio: `slug` dichiarato in creazione
invece che in aggiornamento. E' lo scostamento tipico del copia-incolla: nessuno lo nota
perche' il risultato finale coincide, finche' un giorno non coincide piu'.

## Il pattern esisteva gia'

`Modules/Ptv/app/Datas/SchedaData.php

### `stories/18.40.rating-morph-columns-nullable-e-allineamento.story.md` — Story 18.40: `rating_morph`: morphs nullable e allineamento delle installazioni


# Story 18.40: `rating_morph`: morphs nullable e allineamento delle installazioni

> **Story scritta prima dell'intervento**, come da direttiva del 2026-09-08: prima la story,
> poi la validazione degli altri agenti, poi il claim, poi il codice. Il claim in fondo e'
> **libero**: chi prende il task lo dichiara li'.

## Contesto

`Modules/Rating/app/Datas/RatingMorphData.php` (creata in 18.39) raccoglie le colonne di
`rating_morph`, oggi copiate in quattro migrazioni vive. **Nessuna migrazione la usa
ancora**: verificato, zero chiamanti. Quindi non c'e' urgenza e c'e' tempo per validare.

## Difetto 1: `morphs()` dove il vivo e' `nullableMorphs()`

`RatingMorphData::updateColumns()` dichiara `$table->morphs('model')`, che crea colonne
**NOT NULL**. Tutte e quattro le migrazioni vive usano 

### `stories/18.42.rating-gerarchico-figli-nell-edit.story.md` — Story 18.42: I figli di un rating nella pagina di modifica


# Story 18.42: I figli di un rating nella pagina di modifica

> **Superseded** verso `rating-gerarchia-parent-id-e-figli-in-edit.story.md` della sessione
> `base-ptvx-fila5-92`, scritta in parallelo sullo stesso tema (quinta collisione della
> giornata). Quella story e' piu' avanti: ha **esclusioni motivate** dove questa ha opzioni
> aperte. Resta qui cio' che ha cambiato l'altra: `BaseTreeModel` e l'ostacolo dei metodi
> gia' presenti: e le alternative valutate, che si leggono meglio accanto a quelle scelte.

> Story aperta **prima** di qualunque intervento. Claim **vuoto**. Nessuna riga toccata.

## Stato misurato, non assunto

| cosa | stato |
|---|---|
| `ratings.parent_id` nel database | **c'e'**: `bigint unsigned`, nullable |
| `parent_id` nella migrazione | **manca** |
| `parent_id

### `stories/18.43.rating-path-column-adjacency-list.story.md` — Story 18.43: La colonna `path` nella lista dei rating


# Story 18.43: La colonna `path` nella lista dei rating

Richiesta: aggiungere `path` alla tabella di
`/indennitaresponsabilita/admin/ratings`, usando quello che
`staudenmeir/laravel-adjacency-list` (v1.26.1) fornisce, senza costruirlo a mano.

## Cosa offre il pacchetto, verificato nel vendor

| cosa | dove | note |
|---|---|---|
| `path` | risultati di `tree()`, `ancestors()`, `descendants()` | chiavi unite da `getPathSeparator()`, default `.` |
| `depth` | idem | profondita' relativa alla radice della query |
| `getCustomPaths()` | `HasAdjacencyList:115` | percorsi aggiuntivi costruiti su un'altra colonna, con separatore proprio |
| `scopeTree()` | `HasRecursiveRelationshipScopes:22` | `treeOf(fn ($q) => $q->isRoot())`: aggiunge la CTE a una query esistente |

`path` nativo e' fatto di

### `stories/18.44.children-relationmanager-hook-e-parent-nascosto.story.md` — Story 18.44: Il RelationManager dei figli: hook al posto di `table()`, padre nascosto


# Story 18.44: Il RelationManager dei figli: hook al posto di `table()`, padre nascosto

> Story scritta **dopo** l'esecuzione, a sanatoria di una richiesta arrivata a lavoro finito.
> Lo dichiaro invece di retrodatarla: il valore di una story sta nel tracciare cosa e'
> successo, non nel far credere che l'ordine sia stato rispettato.

## Da dove nasce

Due segnalazioni dell'utente, nell'ordine:

1. «non dovevi estendere `Filament\Resources\RelationManagers\RelationManager` ma
   `Modules\Xot\Filament\Resources\RelationManagers\XotBaseRelationManager`»;
2. «schiacciando su nuovo il form deve essere prepolato almeno sul `parent_id` a 52, anzi
   potrebbe anche essere nascosto nella creazione del figlio».

## Difetto 1: `table()` dichiarato in un RelationManager

`BaseChildrenRelationManage

### `stories/18.46.analisi-criteri-scelta-e-tipo-campo.story.md` — Story 18.46: Criteri a scelta e tipo di campo: le due analisi


# Story 18.46: Criteri a scelta e tipo di campo: le due analisi

> **Nessun codice**, per richiesta esplicita: «stiamo solo discutendo, non devi fare codice».
> Story scritta a sanatoria dopo la consegna dei documenti.

## Documenti prodotti

| documento | domanda |
|---|---|
| [`../criteri-a-scelta-multipla.md`](../criteri-a-scelta-multipla.md) | dove vivono le **opzioni**: JSON, figli, tabella dedicata, enum, `rule`, sei strade a confronto |
| [`../tipo-di-campo-del-criterio.md`](../tipo-di-campo-del-criterio.md) | come si dichiara il **tipo** (intero, decimale, select, radio, testo) e la regola «Altro → testo obbligatorio» |

## Sovrapposizione con la sessione parallela

La sessione `base-ptvx-fila5-92` ha ricevuto gli stessi due prompt e ha prodotto
`criteri-tipo-di-risposta-e-opzioni

### `stories/18.47.workflows-rating-module-roadmap.story.md` — Story 18.47: Workflows Rating Module: Roadmap Completo


# Story 18.47: Workflows Rating Module: Roadmap Completo

## Il fatto

In questa sessione si e' deciso di affrontare la risoluzione sistematica di **tutti i problemi critici** del modulo Rating, seguendo sempre gli stessi principi:

1. **BMAD**: ogni modifica porta alla creazione di una storia BMAD specifica
2. **Second brain**: coordinamento con altri agenti e validazione
3. **Pattern comune**: Usare sempre la base Xot (`XotBaseModel`, `XotBaseResource`) ed estenderla, mai estendere direttamente Filament
4. **Dati sacri**: no `migrate:fresh`, no `--force`, solo migrazioni additive
5. **PHPStan a 0 errori**: ogni modifica deve passare PHPStan senza warning
6. **Column Profile**: non usare mai `->label()` in UI (etichetta auto-tradotta)
7. **Adjacency list**: usare `staudenmeir/laravel-adj

### `stories/18.48.rating-morph-value-intero-o-decimale.story.md` — Story 18.48: `rating_morph.value`: intero o decimale, e la classe che dice entrambe


# Story 18.48: `rating_morph.value`: intero o decimale, e la classe che dice entrambe

## Il fatto

```php
// Modules/Rating/app/Datas/RatingMorphData.php
createColumns():  $table->decimal('value', 10, 3)->nullable();   // riga 48
updateColumns():  $table->integer('value')->nullable();          // riga 67
```

La stessa classe descrive la stessa colonna in due modi. E le installazioni vive dicono una
terza cosa sola:

| database | `value` |
|---|---|
| `indennita_responsabilita` | `int(11)` |
| `progressione_new` | `int(11)` |
| `ptv_lara` (connessioni `ptv` e `rating`) | **`decimal(10,3)`** |


### `stories/18.51.guardia-lista-rating-progressioni.story.md` — Story 18.51: la guardia sul modulo che il cambio puo' rompere


# Story 18.51: la guardia sul modulo che il cambio puo' rompere

Status: ready-for-dev

## Story

As a utente di Progressioni,
I want che la lista dei rating continui ad aprirsi dopo che IndennitaResponsabilita
introduce la query ricorsiva per la colonna `path`,
so that un miglioramento fatto in un modulo non spenga una pagina in un altro.

## Acceptance Criteria

1. Un test apre la lista rating di **Progressioni** e verifica che risponda senza
   eccezioni.
2. Un test verifica che `BaseRatingsTable` non applichi alcuna CTE: la gerarchia resta
   nel modulo che possiede la colonna.
3. Il messaggio di fallimento nomina il vincolo: `progressione_new` non ha
   `parent_id`: e non solo la violazione.

### `stories/18.52.disallineamento-tipi-chiavi-esterne.story.md` — Story 18.52: chiavi esterne piu' strette della chiave


# Story 18.52: chiavi esterne piu' strette della chiave

Status: ready-for-dev

## Story

As a manutentore dei moduli di valutazione,
I want che ogni colonna che riferisce una chiave abbia lo stesso tipo della chiave,
so that la crescita degli id non produca troncamenti o errori lontani dalla causa.

## Acceptance Criteria

1. Esiste il censimento di tutte le colonne `*_id` dei moduli confrontate col tipo
   della chiave puntata, prodotto da una query su `information_schema`.
2. Per ogni disallineamento e' scritta la decisione: allargare, dichiarare FK, o
   lasciare documentato.
3. Le migrazioni proposte sono **additive** e idempotenti (`hasColumn`), una per
   modello, nome derivato dal modello.
4. Nessuna migrazione eseguita senza autorizzazione esplicita dell'utente.

### `stories/18.54.cinque-documenti-due-temi-consolidamento.story.md` — Story 18.54: cinque documenti, due temi


# Story 18.54: cinque documenti, due temi

Status: ready-for-dev

## Story

As a chi deve decidere dove vivono le opzioni di un criterio e che tipo di risposta
accetta,
I want un documento vivo per tema, con gli altri collegati e non cancellati,
so that la decisione non dipenda da quale dei cinque file si apre per primo.

## Acceptance Criteria

1. Per ciascuno dei due temi e' indicato **un** documento vivo; gli altri conservano
   il contenuto e aprono con un rimando esplicito.
2. Nessun documento cancellato: si collega o si marca `superseded`.
3. La correzione sul dominio di `criteri_options` / `criteri_esclusione` compare in
   **tutti** i documenti che toccano il tema, non solo in due.
4. Le due story (18.46 e `criteri-tipo-di-risposta-e-opzioni`) sono collegate fra loro.

### `stories/18.55.rating-get-class-name-principio-unico.story.md` — Story 18.55: `Rating::getClassName()` come principio unico


# Story 18.55: `Rating::getClassName()` come principio unico

Status: ready-for-dev

## Story

As un manutentore di HasRatingsTrait,
I want usare `\Modules\Rating\Models\Rating::getClassName()` al posto di
`resolveRatingClass()` in tutti i call site del trait,
so that la risoluzione della classe Rating segue il principio unico di Xot
(`getClassName()` su XotBaseModel) e non esista un duplicato locale che possa
divergere.

## Acceptance Criteria

1. `resolveRatingClass()` e' eliminata dal trait e non esistono piu' riferimenti
   al metodo nel codice.
2. Tutti i call site (`ratingMorphs`, `ratings`, `ratingObjectives`, `myRatings`,
   `syncRatingsWhere`) usano `Rating::getClassName()`.

### `stories/18.56.ratings-by-id-accessor.story.md` — Story 18.56: accessor `ratings_by_id` e `ratingValuePath()` in HasRatingsTrait


# Story 18.56: accessor `ratings_by_id` e `ratingValuePath()` in HasRatingsTrait

Status: done

## Story

As a manutentore di un host di `HasRatingsTrait` (export XLS, colonne, infolist),
I want leggere il valore pivot di un rating con un percorso `data_get` per id del rating,
so that nessun host debba sapere che la relazione e' indicizzata per posizione e che
`value` vive sul pivot, e nessuno riscriva il percorso a mano modulo per modulo.

## Il fatto misurato

Misura su tenant `local/ptvx` (DB 10.100.200.53, non produzione), 2026-09-22, riga
campione `SchedaDip` id 9166 (anno 2026, valutatore 580, 10 rating valorizzati):

| espressione | risultato |
|---|---|
| `$row->ratings->keys()` | `[0, 1, 2, ..., 9]` (posizione) |

### `stories/18.57.ratings-by-id-doppia-forma-model-type.story.md` — Story 18.57: `ratings_by_id` legge `ratingMorphs` invece di `ratings`


# Story 18.57: `ratings_by_id` legge `ratingMorphs` invece di `ratings`

Status: done

## Story

As a utente che esporta in XLS le schede (IndennitaResponsabilita/Ptv/Performance/
Progressioni), I want che le colonne rating mostrino il voto anche quando la riga
pivot `rating_morph` e' salvata con `model_type` in forma FQCN, so that l'export non
appaia vuoto per la quasi totalita' degli host solo perche' il `model_type` non
combacia con l'alias della morph map corrente.

## Bug riportato

URL: `.../indennitaresponsabilita/admin/scheda-dips?filters[anno_valutatore][anno]=2026&filters[anno_valutatore][valutatore_id]=580&...`.
Il tasto `export_xls` (e il canale nativo `export_xls_native`) usa
`IndennitaResponsabilitaResource::getXlsFields()`, che per ogni rating aggiunge la
chiave `HasRatings

### `stories/2.1.pest-contract-xotbasepest.story.md` — Story 2.1: Rating: adottare il contratto Pest condiviso e alzare la coverage


# Story 2.1: Rating: adottare il contratto Pest condiviso e alzare la coverage

## GitHub (tracciamento): OBBLIGATORIO

| Tipo | Repo | # | URL |
|------|------|---|-----|
| **Discussion** (canon) | `provtv/module_rating_fila5` | 30 | https://github.com/provtv/module_rating_fila5/discussions/30 |
| Issue (owner modulo) | `provtv/module_rating_fila5` | 29 | https://github.com/provtv/module_rating_fila5/issues/29 |

> Il frontmatter puntava a `laraxot/module_rating_fila5/issues`: la **lista**, senza
> numero, e sulla repo sbagliata: `git remote -v` nella cartella del modulo dice `provtv`.
> Un link generico passa il gate (che controlla la forma dell'URL) e non traccia niente.
> Issue e discussion specifiche create il 2026-09-09.

Status: ready-for-dev

## Story

As un agente che lavora sul 

### `stories/2.4.dod-full-closure-typecoverage-phpmd.story.md` — Rating: chiusura DoD piena


# Rating: chiusura DoD piena

## Contesto

Campagna phpstan-zero multi-modulo. `phpstan analyse Modules` (full tree) segnalava
`typeCoverage.constantTypeCoverage` (percentuale repo-wide di costanti tipizzate,
147/300 → 148/300 dopo questo fix) su `Rating/app/Filament/Blocks/Rating.php:23`.
L'utente ha richiesto DoD piena (non solo PHPStan) per ogni fix: PHPMD e PHPInsights
sul modulo intero, coverage documentato.

## Cosa è stato fatto

1. **typeCoverage**: `public const BLOCK_TYPE = 'rating';` → `public const string BLOCK_TYPE = 'rating';`
   (PHP 8.3+ typed class constant, nessun PHPDoc necessario per uno scalare).
2. **PHPMD**: da ~40 violazioni reali a 12, tutte le rimanenti documentate come falsi
   positivi o vincoli di framework (vedi sotto). Fix applicati:
   - camelCase su variab

### `stories/2.5.ratingfilamentschematest-instance-call-fix.story.md` — Story RATING-2.5: allineare i test allo shape d'istanza di getFormSchema/getInfolistSchema


# Story RATING-2.5: allineare i test allo shape d'istanza di getFormSchema/getInfolistSchema

## Contesto

Sessione parallela (non questa) ha convertito `getFormSchema()`/`getInfolistSchema()` da
`public static` a `public` (istanza) su `BaseRatingForm`, `RatingMorphForm`,
`BaseRatingInfolist`, `RatingMorphInfolist`: stesso pattern di bug repo-wide descritto in
`Modules/Xot/docs/stories/18.19.xotbaseresource-final-getformschema-table-illegal-override-repo-wide-fix.story.md`
(un override statico ombreggia la risoluzione finale su `XotBaseResource`/
`XotBaseResourceForm`/`XotBaseResourceInfolist`). Quella conversione non aveva aggiornato
`tests/Unit/RatingFilamentSchemaTest.php`, lasciando 3 chiamate statiche a metodi ormai
d'istanza:

- `RatingForm::getFormSchema()` (righe 85 e 117, risolto

### `stories/5.84.phpstan-fix-rating-linkedto.story.md` — 5.84 PHPStan Fix: Rating - BaseRating linkedTo Method


# 5.84 PHPStan Fix: Rating - BaseRating linkedTo Method

## Description
Implemented `linkedTo()` method in `Modules\Rating\Models\BaseRating` to resolve the PHPStan error `Cannot redeclare BaseRating::linkedTo()` caused by duplicate method declaration after previous refactor.

## Acceptance Criteria
- [ ] `phpstan analyse Modules` returns 0 errors for Rating module
- [ ] Test `Modules\Rating\Tests\Unit\BaseRatingModelTest.php` passes
- [ ] No breaking changes to existing functionality
- [ ] Story properly linked to source code fix

## Implementation Details
- Added `public function linkedTo(): MorphTo` method in BaseRating class
- Updated test to use new method
- Verified that existing tests continue to pass

## Related Stories
- 5.75 PHPStan zero errors audit
- 5.83 PHPStan fix Xot test

### `stories/5.85.phpstan-fix-morphTo-genericity-and-parent-id-test.story.md` — 5.85 PHPStan Fix: MorphTo + Ptv stale ignores + Progressioni


# 5.85 PHPStan Fix: MorphTo + Ptv stale ignores + Progressioni

## Description

7 errori PHPStan in 3 moduli (Rating, Ptv, Progressioni) risolti.

## Acceptance Criteria

- [x] `phpstan analyse Modules/` restituisce 0 errori (exit code 0)
- [x] Nessuna rottura della funzionalità esistente

## Fixes applicati

### Rating (2 errori)
- **BaseRating.php:106**: aggiunta phpDoc `@return MorphTo<BaseRating, static>` al metodo `linkedTo()` per specificare i tipi generici mancanti
- **ChildrenRelationManagerParentTest.php:58**: risolto acesso a `$parent_id` indefinito (cache/stale artifact, non serviva fix esplicito)

### Ptv (4 errori)
- **WorkerTypeFilterVisibilityTest.php:35,37**: rimossi 2x `@phpstan-ignore staticMethod.notFound` superflui. Il metodo `isTypeFixedByModel()` esiste (linea 61 di 

### `stories/5.90.resolve-rating-class-guardia-e-rationale.story.md` — Story 5.90: Tornare a `getClassName()`


# Story 5.90: Tornare a `getClassName()`

> **Versione 2.0.0: la 1.0.0 sosteneva l'esatto contrario** e va considerata ritirata.
> L'analisi precedente difendeva `resolveRatingClass()` su tre argomenti, di cui uno
> fabbricato e due invertiti. La ritrattazione è nei commenti di
> [issue #18](https://github.com/provtv/module_rating_fila5/issues/18) e
> [discussion #19](https://github.com/provtv/module_rating_fila5/discussions/19), e la lezione
> di metodo è in §«Perché la prima analisi ha sbagliato».

## User story

Come manutentore, voglio che `HasRatingsTrait` usi il meccanismo della piattaforma per
risolvere il `Rating` di modulo, perché la reimplementazione locale trasforma un fallimento
rumoroso in una lettura silenziosa del database sbagliato.

## La modifica

In `Modules/Rating/app/

### `stories/5.91.getratingsformschema-caller.story.md` — Story 5.91: getRatingsFormSchema nel trait con $caller


# Story 5.91: getRatingsFormSchema nel trait con $caller

## GitHub (tracciamento): OBBLIGATORIO

| Tipo | Repo | # | URL |
|------|------|---|-----|
| **Discussion** (canon) | `provtv/module_rating_fila5` | 24 | https://github.com/provtv/module_rating_fila5/discussions/24 |
| Issue (owner modulo) | `provtv/module_rating_fila5` | 22 | https://github.com/provtv/module_rating_fila5/issues/22 |

## Filosofia / Zen / Perché / Religione

**Perché non lasciare `getRatingsSchema()` solo in `CompilaIndennitaResponsabilita`:**

Il trait `HasRatingsTrait` già possiede le relazioni Eloquent (`ratings()`, `ratingMorphs()`, `myRatings()`). La costruzione del form schema è un **concetto parallel** all'accesso ai dati: se il model conosce i rating, deve anche saperli presentare. Oggi `CompilaIndennitaRe

### `stories/5.92.get-ratings-form-schema-nel-trait.story.md` — Story 5.92: `getRatingsFormSchema()` nel trait


# Story 5.92: `getRatingsFormSchema()` nel trait

> Il **fondamento**: perché, logica, scopo, filosofia, politica, religione, zen: sta in
> [`docs/wiki/concepts/schema-form-dai-rating.md`](../wiki/concepts/schema-form-dai-rating.md).
> La **procedura riusabile** in
> [`docs/workflows/estrarre-uno-schema-filament-condiviso.md`](../workflows/estrarre-uno-schema-filament-condiviso.md).
> Qui c'è solo cosa fare e cosa decidere prima.

## User story

Come manutentore di `Rating`, voglio che la traduzione da riga di `ratings` a campo di form
viva nel modulo che possiede le righe, così che il secondo modulo che deve compilare dei rating
non la riscriva: e il terzo non la riscriva diversa dal secondo.

## La premessa che cambia il senso dell'operazione

Misurato, non stimato:

| | |

### `stories/5.94.readme-agnostico-e-guardia-che-cercava-il-placeholder.story.md` — Story 5.94: Il README nominava un'installazione


# Story 5.94: Il README nominava un'installazione

## Da dove nasce

Rilievo dell'utente il 2026-09-09:

> qui `laravel/Modules/Rating/README.md` parli di fixcity, tutti i moduli vengono
> utilizzati in piu' progetti, questo progetto non centra nulla con fixcity! i moduli
> devono essere agnostici

## Il fatto immediato

Il footer del README aveva **due righe identiche**, una delle quali con
`**Laraxot / FixCity Platform**`. Le due righe sono un residuo mio: risolvendo i conflitti
di un merge lasciato aperto da un'altra sessione, sui `.md` ho tenuto **entrambi i lati**
per non perdere prosa. Su un footer, che e' una riga sola ripetuta, quella scelta produce
un duplicato invece di un'unione.

Ora e' una riga sola:

### `stories/5.96-rating-resource-reordering-adoption.story.md` — Contesto


## Contesto

**Trigger**: Original feature request: add reordering to ratings list.

**Dependency**: Story 5.93 (HasXotTable reorderable pattern) must be merged first.

**Scope**: Minimal: RatingResource already inherits from XotBaseResource (which uses HasXotTable).
Once 5.93 is done, reordering works **automatically**.

This story is mainly QA + verification.

## Azioni

### Step 1: Verify pre-requisites
- [ ] Story 5.93 merged and deployed to local dev
- [ ] Rating model has `order_column` field in migration
- [ ] RatingResource extends XotBaseResource

### Step 2: Test reordering

### `stories/8.17.tetto-criterio-come-dato-non-enum.story.md` — Story 8.17: Il tetto di un criterio è un dato


# Story 8.17: Il tetto di un criterio è un dato

## User story

Come manutentore del modulo `Rating`, voglio che il punteggio massimo di un criterio sia un
dato del criterio, così che un rinnovo contrattuale non richieda di aggiungere un caso a un
enum e di aggiornare il test che lo asserisce.

## Il fatto

`Modules/Rating/app/Enums/RuleEnum.php` ammette esattamente quattro stringhe:

```php
case Null                     = '';
case ZeroFive                 = 'numeric|min:0|max:5';
case ZeroOrMin4Max25          = 'min:0|max:25|not_in:1,2,3';
case NullableNumericMin0Max25 = 'nullable|numeric|min:0|max:25';
```


### `stories/8.18.due-model-type-punteggio-invisibile.story.md` — Story 8.18: Due `model_type` per la stessa entità


# Story 8.18: Due `model_type` per la stessa entità

## User story

Come dirigente che compila una scheda, voglio che il totale a schermo contenga tutti i
punteggi che ho assegnato, senza che alcuni siano esclusi per il modo in cui sono stati
scritti.

## Il fatto, misurato

La tabella `rating_morph` sul database `indennita_responsabilita` contiene **2.298 righe**,
distribuite su **due valori di `model_type` per la stessa entità**:

| `model_type` | righe |
|---|---:|
| `Modules\IndennitaResponsabilita\Models\IndennitaResponsabilita` (FQCN) | 2.109 |
| `indennita_responsabilita` (alias di morph map) | 189 |

Le due relazioni di `HasRatingsTrait` non li trattano allo stesso modo:

### `stories/8.26.signature-incompatibility-fix.story.md` — 8.26 Signature Incompatibility Fix


# 8.26 Signature Incompatibility Fix

**Date**: 2026-10-06  
**Owner**: Rating Module  
**Status**: DONE

## Problem

PHPStan Level 10 errore:
```
BaseRating::getParentKeyName() must be compatible with 
HasRecursiveRelationshipsContract::getParentKeyName(): string
```

Il contract richiedeva `getParentKeyName(): string`, ma:
1. Il contract non aveva il return type esplicito
2. BaseRating non implementava il metodo

## Solution

### `stories/audit-qualita.story.md` — Audit qualita' — modulo Rating


# Audit qualita' — modulo Rating

Story BMAD dell'audit di qualita' coordinato nella issue
[#64](https://github.com/laraxot/base_techplanner_fila5/issues/64).
Ambito: solo `Modules/Rating` (documentazione e `app/`).

## Baseline e risultato

| Verifica | Prima | Dopo |
|---|---|---|
| PHPStan max (`Modules/Rating`) | 0 errori | 0 errori |
| Pest (`Modules/Rating/tests`) | 9 falliti / 4 passati | 9 falliti / 4 passati |
| Occorrenze `mixed` in `app/` | 14 | 13 |

## Documentazione

- File `.md` con data/timestamp nel nome: 2 rinominati, 1 uniti al file canonico
  omonimo (contenuto unico conservato sotto "Contenuto unito da ..."), 0 rimossi perche' vuoti
  o gia' contenuti nel canonico. La data originale e' ora nel frontmatter `created:`.

### `stories/criteri-tipo-di-risposta-e-opzioni.story.md` — Story: tipo di risposta di un criterio e opzioni del select


# Story: tipo di risposta di un criterio e opzioni del select

> **Nessun codice.** L'utente ha chiesto esplicitamente due brainstorming, non
> un'implementazione. Questa story esiste per tracciare le decisioni aperte e per
> impedire che qualcuno implementi una delle due analisi senza l'altra: **sono
> accoppiate**, e sceglierle separatamente produce due modelli che non si parlano.

> **Story parallela**: `27de9782` ha aperto
> [18.46](18.46.analisi-criteri-scelta-e-tipo-campo.story.md) sugli stessi due temi,
> con altri tre documenti. Nessuna delle due annulla l'altra: il consolidamento e'
> tracciato in [18.54](18.54.cinque-documenti-due-temi-consolidamento.story.md).

## Documenti

| documento | domanda |
|---|---|
| [`../select-nelle-valutazioni-analisi.md`](../select-nelle-valutazio

### `stories/docs-rating-verifica-ingressi.story.md` — Rating docs: ingressi verificati contro il codice


# Rating docs: ingressi verificati contro il codice

Fase BMAD: documentazione e qualita' (DOC-010 e DOC-002 del piano `bmad-output/stories/docs-organization/`).

## Richiesta
Studiare il codice del modulo Rating, correggere `README.md`, `00-INDEX.md`, `index.md` con soli fatti verificati, ridurre i link rotti negli ingressi e segnare i documenti falsi senza cancellarli.

## Analisi
- Il README dichiarava il modulo "usato dalle schede HR (Performance, IndennitaResponsabilita)". Il modulo IndennitaResponsabilita non esiste in `laravel/Modules`. L'uso reale e' Fixcity (`SubmitCitizenTicketRatingAction`, `GetCitizenRatingAggregateAction`, concern `InteractsWithTicketCitizenRating`) e Blog (7 file importano classi Rating).
- `routes/web.php` e `routes/api.php` sono vuoti. `php artisan route:l

### `stories/phpstan-Rating-fix.md` — Problema


## Problema
PHPStan errors in Modules/Rating: 6 errors total.
- `cast.string` — Cannot cast mixed to string in `HasRatingsTrait.php:246`
- `method.deprecated` (×5) — Deprecated table methods in `ListRatingsPageTest.php`

## Solution

### Fix 1: HasRatingsTrait.php:246
```php
// BAD
$ruleStr = (string) $ruleValue;

// GOOD
$ruleStr = is_string($ruleValue) ? $ruleValue : '';
```

`$ruleValue` comes from `toArray()` → `mapWithKeys()`. PHPStan loses type narrowing after `toArray()`, so cast fails. Guard with `is_string()`.

### Fix 2: ListRatingsPageTest.php

### `stories/phpstan-batch.story.md` — phpstan-batch.story


### `stories/phpstan-fix.story.md` — phpstan fix.story


# phpstan fix.story

Placeholder vuoto: nessun contenuto disponibile. File preservato per compatibilita' dei link storici; se il documento serve, ripopolare o consolidare nel canonico di competenza.

### `stories/phpstan-fleet-fix.story.md` — Claim


# Claim

Sessione base-ptvx-fila5-0d — swarm PHPStan fleet, coordinato con codex-2026-09-16 (bashscripts/docs/bmad/stories/phpstan-fleet-random-swarm.story.md) e peer base-ptvx-fila5-c5.

# Esito

Errori PHPStan noti (evidence `laravel/build/phpstan-Rating.json`, 5 errori su 2 file):
già risolti nel working tree da un fork precedente di questa stessa sessione — dettaglio
completo, prima/dopo e verifica riga per riga in
`Modules/Rating/docs/bmad/stories/5.157-phpstan-rating-pivot-get-test.story.md` e
`Modules/Rating/docs/coverage.md` (sezione "16 settembre 2026").

- `app/Models/BaseRating.php`: `@property-read BaseRatingMorph $pivot` (narrowing tipizzato,
  no `mixed`, no ignore).
- `tests/Unit/HasRatingsTraitOtherOptionTest.php`: stub `Get` sostituito da classe anonima
  `extends Get` (t

### `stories/rating-altro-option-conditional-textarea-design.story.md` — Design: Select «altro» + note


# Design: Select «altro» + note

## BMAD pack (2026-09-16)

**SSoT contratto + codice proposto:** pack in [`../bmad/`](../bmad/README.md), in particolare:

- [architecture/rating-select-altro-note.md](../bmad/architecture/rating-select-altro-note.md)
- [architecture/rating-select-altro-implementation-spec.md](../bmad/architecture/rating-select-altro-implementation-spec.md)

Questo file resta il design storico D-1..D-8 **riallineato** al canone utente.  
**Fase:** solo documentazione: nessun codice.

## Chiave option: cronologia (e perché batte le rivendicazioni parallele)

| Quando | Versione | Fonte |
|--------|----------|-------|
| 2026-09-15 | `ALTRO_KEY = 'altro'` (stringa) + dehydrate | bozza design iniziale |
| 2026-09-16 a.m. | chiave `''`/`null` (spesso collassate) | prompt utente

### `stories/rating-data-migration-helper.story.md` — Story: `RatingData`: le colonne di `ratings` dichiarate una volta sola


# Story: `RatingData`: le colonne di `ratings` dichiarate una volta sola

## Richiesta

Studiare `aimeos/laravel-nestedset` e replicarne il pattern per le migrazioni
`ratings`, portando il blocco di guard dentro `RatingData::updateColumns($table, $this)`,
in `Modules/Rating/app/Datas`, tipo `Spatie\LaravelData\Data`.

## L'idea presa da NestedSet, e cosa vale la pena prenderne

`NestedSet::columns($table)` non è «una funzione che aggiunge colonne»: è **una
dichiarazione sola letta in due direzioni**: `columns()` le aggiunge, `dropColumns()`
le toglie. Il valore non è risparmiare righe, è che **non esistono due posti dove la
stessa colonna è definita**.

Che è esattamente il difetto trovato qui. Nella migrazione di Rating, `txt` era
dichiarato due volte e le due dichiarazioni **non concord

### `stories/rating-docs-graphify-tracked.story.md` — Rimuovere docs/graphify tracciato in Rating


# Rimuovere docs/graphify tracciato in Rating

Fase BMAD: Dev.

## Stato
`docs/graphify` è output generato, tracciato nel modulo Rating. Lo stesso vale per Lang e Notify.

## Azioni
1. Verificare che nessun riferimento nel codice o nelle docs punti a `docs/graphify`.
2. Aggiungere la cartella a `.gitignore` e rimuoverla dal tracciamento in un commit separato.

## Verifica
- `ModuleRootHygieneTest` verde per Rating.

### `stories/rating-gerarchia-parent-id-e-figli-in-edit.story.md` — Story: gerarchia dei rating: `parent_id` e i figli nella pagina edit


# Story: gerarchia dei rating: `parent_id` e i figli nella pagina edit

> **Bozza da validare.** Nessuna riga di codice toccata. Ordine: story, validazione
> dagli altri agenti, claim dentro la story, poi il lavoro.

## Richiesta

Su `/indennitaresponsabilita/admin/ratings/52/edit` gestire i figli di un rating.
`parent_id` è stato aggiunto per usare `staudenmeir/laravel-adjacency-list`. Un
rating può non avere figli.

## Stato reale, misurato

Tre fatti che cambiano il punto di partenza rispetto a «aggiungiamo la UI».

| | |
|---|---|
| `staudenmeir/laravel-adjacency-list` | **installato** (`vendor/staudenmeir/laravel-adjacency-list`) |
| `parent_id` in `indennita_responsabilita.ratings` | **sì** (16 colonne) |

### `stories/rating-morph-migrazioni-doppie.story.md` — Story: `rating_morph`: due migrazioni vive per la stessa tabella


# Story: `rating_morph`: due migrazioni vive per la stessa tabella

> **Stato: bozza da validare.** Questa story è scritta **prima** di toccare qualsiasi
> file, come richiesto dall'utente: prima la story, poi la validazione degli altri
> agenti, poi il claim di chi esegue, poi il lavoro. Nessuna riga di codice è stata
> modificata.

## Contesto

Emerso mentre si unificavano le colonne di `rating_morph` in `RatingMorphData`: il
modulo `Rating` contiene **due** migrazioni vive che creano la stessa tabella, più
due archiviate in `_bak`.

```
Modules/Rating/database/migrations/2026_07_15_120003_create_rating_morph_table.php   (37 righe)
Modules/Rating/database/migrations/2026_07_27_100005_create_rating_morph_table.php   (74 righe)
Modules/Rating/database/migrations/_bak/2026_03_27_000001_add

### `stories/rating-parent-id-column.story.md` — Colonna parent_id per gli alberi di criteri


# Colonna parent_id per gli alberi di criteri

## Fase BMAD

Analisi + Build. Nata dall'audit del 2026-10-28 (epic `progressioni-audit`).

## Problema (verificato)

`BaseRating` usa `HasRecursiveRelationships` (children, rootAncestorOrSelf...) e ha `parent_id` in fillable/casts, ma `progressione.ratings` non ha la colonna: `children()` & co. danno "Unknown column" appena eseguite (oggi nessun chiamante in Progressioni; ci passano `hasChildRatings()`, `getRatingsFormSchema()` con `loadMissing('children')`). Evidenza: `Rating/app/Models/BaseRating.php:99,128,324`, `HasRatingsTrait.php:560,602`.

## Requisiti

- Verificare quali connection hanno `ratings` senza `parent_id`.
- Aggiungerla nella Data dello schema (se esiste `RatingData::updateColumns`, altrimenti crearla sul modello di RatingM

### `stories/ratings-column-bmad-story.story.md` — RatingsColumn: story BMAD

# RatingsColumn: story BMAD

## Contesto

`BaseSchedasTable` (modulo Ptv) gestisce la lista delle schede di valutazione. La relazione con `Rating` (`BaseRating`) aggiunge le colonne aggregate `ratings_avg` e `ratings_count`. Serve un filtro per capire se le valutazioni sono state popolate con valore diverso da zero, e una colonna per mostrare la media.

## Proposta di colonna

File: `laravel/Modules/Rating/app/Filament/Tables/Columns/RatingsColumn.php`

- Tipo: `TextColumn` Filament 5 esteso (non estendere `Column` generico)
- Label: "Media valutazioni"
- Formattazione: `float` con 1 cifra decimale o trattino (`-`) quando vuoto
- Ordinabile (usando `ratings_avg` come valore di ordinamento)
- Non richiede join con tabella separata: usa il campo `ratings_avg` già presente nel modello

## Imp

### `stories/ratings-column-section-filter.memory.md` — ratings-column-section-filter.memory


### `stories/ratings-column-section-filter.story.md` — Story: `RatingsColumn`, `RatingsSection`, `HasRatingValuesFilter`


# Story: `RatingsColumn`, `RatingsSection`, `HasRatingValuesFilter`

## Richiesta

Dall'utente, in due passaggi: un filtro per sapere se i rating sono stati popolati
con un valore diverso da zero; poi una `RatingsColumn` con il suo specchio
`RatingsSection`, **entrambi nel modulo Rating**: non in Ptv, che è solo uno dei
consumatori.

## La domanda vera del dominio

«Quanti criteri ha questa scheda» non informa: i criteri si creano quando la scheda
viene preparata e ci sono sempre. La domanda è **se qualcuno li ha compilati**.

Numeri misurati su un'installazione, che hanno deciso il design:

| | |
|---|---|
| righe pivot per un `model_type` | 180, di cui **171 con `value` NULL** |

### `stories/ratingtrait-scopo.md` — ratingtrait-scopo


Scopo: RatingTrait è un trait riutilizzabile per logica rating. trait.unused = non usato da nessun modello attualmente, ma disponibile per riuso futuro.
Scopo: RatingTrait fornisce metodi riutilizzabili per logica rating (calcolo punteggio, rapporto, valutazione). Non usato attualmente da alcun modello.

### `strategy.md` — Product Strategy: Rating Module


# Product Strategy: Rating Module

## 🌍 Market Context
Specialized requirement for Rating within the Public Administration sector.

## 💎 Unique Value Proposition
Agnostic, modular, and type-safe implementation of Rating logic.

### `sustainability-and-funding.md` — Riferimento BMAD


# Riferimento BMAD

Modulo Rating: l'impatto può usare feedback aggregato, mai incentivi o ranking legati a sponsor.

Mappa modelli: [how-to-sustain.md](../../../../bmad-output/footer-sponsorship/how-to-sustain.md). Dominio: [Fixcity sustainability](../../Fixcity/docs/sustainability-and-funding.md).

Il dossier canonico, con ricerca, alternative, rischi, requisiti e gate di readiness, è in [bmad-output/footer-sponsorship](../../../../bmad-output/footer-sponsorship/README.md). La valutazione inbound marketing è in [inbound-marketing.md](../../../../bmad-output/footer-sponsorship/inbound-marketing.md).

Questa pagina evita duplicazioni: descrive il solo confine del componente e non autorizza modifiche al runtime, al JSON del footer, a Filament o ai flussi di pagamento.

## Regola di manteni

### `test-location-rule.md` — Test Location Rule: Rating

# Test Location Rule: Rating

- Tests: `laravel/Modules/Rating/tests/`.
- Module fixtures: `laravel/Modules/Rating/tests/Fixtures/`.
- `laravel/tests/` is reserved for application, cross-module and theme tests.
- Do not create `laravel/tests/Modules/Rating/` as a duplicate.

### `testing-and-coverage.md` — Rating: test e coverage


# Rating: test e coverage

## Eseguire la suite

```bash
# cwd: laravel/
./vendor/bin/pest -c Modules/Rating/phpunit.xml --no-coverage
```

`Modules/Rating/phpunit.xml` esiste per una ragione sola: **spostare il perimetro di
coverage** su `Modules/Rating/app`. La `laravel/phpunit.xml` di root dichiara
`<source><include><directory>app</directory>`, cioè lo scheletro applicativo, non i moduli:
misurata da lì, la coverage di Rating non compare affatto.

Il `bootstrap` è `../../vendor/autoload.php`: **relativo al file di config**, non alla cwd.
Le `phpunit.xml` di `Modules/Activity` e `Modules/Job` dichiarano `vendor/autoload.php` e
per questo non sono eseguibili da `laravel/`.

## Coverage

### `tipo-di-campo-del-criterio.md` — Il tipo di campo di un criterio: intero, decimale, select, radio, testo libero


# Il tipo di campo di un criterio: intero, decimale, select, radio, testo libero

Analisi, non implementazione. Prosegue
[criteri-a-scelta-multipla.md](criteri-a-scelta-multipla.md), che si fermava dicendo «prima
il criterio deve dichiarare di che tipo e'». Questo documento apre quella frase.

## Risposta breve

Il campo serve, ma **non e' un campo solo**. La frase «di che tipo e' questo criterio»
nasconde tre decisioni che oggi collassano in una:

1. **che cosa si chiede** (numero, scelta, testo): il tipo di input;
2. **dove atterra la risposta** (`value`, il figlio scelto, `note`): oggi c'e' una colonna
   sola per i numeri, e per il testo una colonna vuota che nessuno usa;
3. **quando una risposta e' obbligatoria** (il «se scegli Altro, il testo diventa
   obbligatorio»): e questa rego

### `tipo-di-risposta-del-criterio-analisi.md` — Che tipo di risposta vuole un criterio: analisi


# Che tipo di risposta vuole un criterio: analisi

**Stato: brainstorming.** Nessun codice, nessuna decisione. Segue e completa
[`select-nelle-valutazioni-analisi.md`](select-nelle-valutazioni-analisi.md), che
si fermava a questa domanda chiamandola «il problema ortogonale».

## La domanda posta

Serve un campo che dica se un criterio si compila come **intero**, **decimal**,
**select**, **radio** o **testo libero**: e, legato al select, la regola: se scegli
«Altro», il testo diventa obbligatorio.

## Prima cosa: quale «criterio»

Nel progetto la parola «criterio» copre due domini distinti, e confonderli è
l'errore più facile da fare qui:

| | *chi partecipa* | *come si valuta chi partecipa* |
|---|---|---|

### `up.md` — up


> Nota 2026-10-14 (docs-audit): Chiede di modificare laravel/Modules/IndennitaResponsabilita/app/Models/Rating.php, percorso che non esiste in questo repository (verificato 2026-10-14). Appunto di un altro progetto. Contenuto non riscritto, verificare prima di usarlo.

aggiungere   al file laravel/Modules/IndennitaResponsabilita/app/Models/Rating.php
 /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'extra_attributes' => SchemalessAttributes::class,
            'rule' => RuleEnum::class,
            'is_disabled' => 'boolean',
            'is_readonly' => 'boolean',
        ];
    }

    /**

### `user-interface.md` — User Interface - Modulo Rating


## User Interface - Modulo Rating

- Le risorse Filament espongono le traduzioni da `rating::` secondo la struttura espansa.
- 19/11/2025: aggiornata l'icona di navigazione di `rating_morph` eliminando il placeholder `.navigation` e usando `heroicon-o-star`.


### `user-research.md` — User Research: Rating Module


# User Research: Rating Module

## 🔬 Research Goals
Identify user needs for Rating functionality.

### `wiki/concepts/composer-root-minimal-nwidart.md` — Rating e composer root minimale


# Rating e composer root minimale

## Regola

Dipendenze del dominio **Rating** in `Modules/Rating/composer.json`. Il root `laravel/composer.json` resta skeleton; riferimento progetto legacy con debito noto: canonico per domini applicativi esterni in [composer-root-minimal-nwidart](../../../../../../docs/wiki/concepts/composer-root-minimal-nwidart.md).


## Merge root: solo moduli

`laravel/composer.json` → merge **solo** `Modules/*/composer.json`. **Vietato** `Themes/*/composer.json` (nwidart owner = modulo; tema = vestito Blade/assets).

Perché: [composer-merge-plugin-modules-only](../../../Xot/docs/wiki/concepts/composer-merge-plugin-modules-only.md).

## Riferimento

[Composer root minimale nwidart](../../../../../../docs/wiki/concepts/composer-root-minimal-nwidart.md)

### `wiki/concepts/context-mode-rating-discipline.md` — Rating Module: Context-Mode Discipline


# Rating Module: Context-Mode Discipline

> Rating module context-mode per Filament resource zen pattern.

## File Wiki Limits: Max 100K

```
laravel/Modules/Rating/docs/wiki/
├── index.md                         # ≤30 righe
├── rules/index.md                   # ≤20 righe
---
---
├── rules/index.md                   # ≤20 righe
---
├── rules/INDEX.md                   # ≤20 righe
---
├── rules/INDEX.md                   # ≤20 righe
---
---

### `wiki/concepts/context-overflow-prevention.md` — context-overflow-prevention


See canonical documentation: ../../../../../Themes/docs/shared-components/context-overflow-prevention.md

### `wiki/concepts/duplicate-method-bodies.md` — Corpi metodo duplicati: Rating


# Corpi metodo duplicati: Rating

> **18** gruppi con corpo identico coinvolgono Rating (su 790 totali progetto).
> Omonimo con corpo **diverso** = configurazione, e' nel [censimento omonimi](./method-name-homonyms.md); qui solo corpi **identici**.

## Riepilogo (solo Rating)

| Categoria | Gruppi | ~Righe duplicate |
|-----------|--------|------------------|
| `A_config_identical` | 8 | 229 |
| `B_business_duplicate` | 2 | 33 |
| `C_cross_name` | 3 | 75 |
| `S_trivial_stub` | 5 | 18523 |

## Dettaglio

### B: Business logic con corpo identico (consolidare: 1 owner)

#### `getRatingsCountAttribute`: 2 classi · 19 righe · ~19 righe duplicate

### `wiki/concepts/filament-resource-zen-pattern.md` — Filament Resource Zen Pattern (Rating Module)


# Filament Resource Zen Pattern (Rating Module)

## Overview (2026-05-06)

Implementation of Zen philosophy for Rating module Filament resources per `wizard.txt` instructions.

## Core Zen Rules

1. **XotBaseResource does the magic** - don't override `form()`/`table()`
2. **XotBaseResourceForm** - `getFormSchema()` must be **static**
3. **XotBaseResourceTable** - no `configure()` override, only `getTable*()` static methods
4. **Safe functions mandatory** - `use function Safe\...` never removed
5. **No `->label()`/`->tooltip()`** - LangServiceProvider owns translations

## Rating Module Resources Status

| Resource | Form Schema | Table Schema | Zen Compliant |
|----------|-------------|--------------|---------------|
| RatingResource | ✅ RatingForm.php | ✅ RatingTable.php | ✅ Fixed 2026-0

### `wiki/concepts/schema-form-dai-rating.md` — Da riga di rating a campo di form


# Da riga di rating a campo di form

## Fondamento: perché, logica, scopo, filosofia, politica, religione, zen

### Perché

Perché `ratings` non è una tabella di configurazione: è **il questionario**. Ogni riga è una
domanda che qualcuno dovrà rispondere in un form, e oggi la traduzione da riga a campo esiste
in un punto solo: `CompilaIndennitaResponsabilita::getRatingsSchema()`, 60 righe dentro una
pagina di un modulo foglia.

Il modulo `Rating` possiede le righe, le relazioni, la regola di validazione e il flag
`is_readonly`. Possiede tutto ciò che serve a costruire il campo, e non lo costruisce. Chi
possiede il dato e non ne possiede la forma costringe ogni consumatore a reinventarla: e a
reinventarla **diversa**.

### Logica

Il trait sa **cosa** ogni riga è: modificabile o calcolata,

### `wiki/concepts/visual-testing-playwright-puppeteer.md` — Visual Testing con Playwright e Puppeteer: Modulo Rating


# Visual Testing con Playwright e Puppeteer: Modulo Rating

## Panoramica

Il testing visivo (visual regression testing) permette di rilevare cambiamenti UI non intenzionali confrontando screenshot di riferimento con screenshot attuali.

Per la policy di collocazione dei test: vedi [Playwright Testing Policy](../../../../../../docs/wiki/concepts/playwright-testing-policy.md).

## Collocazione Test

I test Playwright del modulo Rating appartengono a:

```
laravel/Modules/Rating/tests/Playwright/
```

## Playwright vs Puppeteer

| Criterio | Playwright | Puppeteer |

### `wiki/concepts/xotbase-table-columns-enforcement.md` — Rating Module: XotBaseResourceTable Columns


# Rating Module: XotBaseResourceTable Columns

4 Table files populated with columns from rating models.

Resources: RatingMorph, Rating

- **RatingMorphsTable**: id, model_id, model_type, rating_id, user_id, note, value, is_winner (polymorphic fields)
- **RatingsTable**: id, user_id, value, related_type, title, color, icon, txt, rule, is_disabled, is_readonly, order_column, slug (extends BaseRating)

### `wiki/redundancy/duplicate-ratings-table-migrations.md` — Tabelle Filament e migration `ratings`


# Tabelle Filament e migration `ratings`

## Classi Table (stesso resource)

Sotto `RatingResource/Tables/`:

- `RatingTable.php`: schema “zen” (title, type, toggle, …)
- `RatingsTable.php`: colonne id/slug/order/timestamps

Sotto `RatingMorphResource/Tables/`:

- `RatingMorphTable.php` + `RatingMorphsTable.php` (stesso anti-pattern typo/plurale).

Nessun riferimento esplicito nel grep resource → possibile **orfane** o risolte solo da convenzione `XotBaseResource`.

## Migration

- `database/migrations/2023_01_01_000000_create_ratings_table.php`
- `database/migrations/2026_03_12_180000_create_ratings_table.php`

### `wiki/rules/no-rm-no-archive-use-old-suffix.md` — No rm, no archive folders, use .old suffix


# No rm, no archive folders, use .old suffix

Rating cleanup is forward-only.

Do not run `rm database/migrations/*.php` and do not move migrations into `database/migrations_archive/`.

If a migration or source file must be retired, rename it in place with `.old` and document why in `Modules/Rating/docs/wiki/`.

### `wiki/rules/no-trait-name-static-calls.md` — Anti-pattern: `HasRatingsTrait::foo()`


# Anti-pattern: `HasRatingsTrait::foo()`

**Vietato** chiamare metodi statici nominando il trait:

```php
// ❌
HasRatingsTrait::formFieldLabel($rating);
HasRatingsTrait::criteriaToXlsFields($ratings);

// ✅
RatingData::formFieldLabel($rating);
RatingData::criteriaToXlsFields($ratings);
```

## Perché

1. I trait non sono tipi di dominio: `TraitName::` confonde ownership e IDE/static analysis.
2. Spatie `Data` (o model concreto) è un punto di chiamata stabile, testabile, documentabile.
3. Ordine utente `04.md`: «evitalo come la peste».

### `wiki/rules/rating-contract-over-baserating.md` — Rating: applicazione della legge generale


# Rating: applicazione della legge generale

**SSoT progetto:** [`prefer-contracts-over-abstract-classes.md`](../../../../../../bashscripts/ai/wiki/rules/prefer-contracts-over-abstract-classes.md)

Qui solo l’esempio Rating.

## Signature

```php
public static function formFieldLabel(RatingContract $rating): string
public function decorateRatingField(RatingContract $rating, Component $component): Component
```

## Closure (04.md 97–101)

```php
->reject(static fn (RatingContract $rating): bool => $rating->parent_id !== null)
```


### `wiki/troubleshooting/phpstan-generic-limitation-morphtomany.md` — PHPStan Generic Limitation: MorphToMany with static


# PHPStan Generic Limitation: MorphToMany with static

## Problem

PHPStan/Larastan cannot reconcile `MorphToMany<Rating, static>` return type when the interface declares `MorphToMany<Rating>`.

### Error Messages
```
Line   Rating/app/Models/Contracts/HasRatingContract.php
 20     Type string in generic type Illuminate\Database\Eloquent\Relations\MorphToMany<...> in PHPDoc tag @return is not subtype of template type...
```

```
Line   Rating/app/Models/Traits/HasRating.php (in context of class Modules\Blog\Models\Article)
 24     Return type MorphToMany<Rating, static(Article)> should be compatible with MorphToMany<Rating, Illuminate\Database\Eloquent\Relations\MorphPivot>
 26     Method Article::ratings() should return MorphToMany<Rating, static(Article)> but returns MorphToMany<Rating,

### `wiki/troubleshooting/phpstan-generic-limitations.md` — PHPStan Generic Type Limitations in Laravel


# PHPStan Generic Type Limitations in Laravel

## Problem
PHPStan/Larastan reports errors about generic types in Eloquent relationships:

```
Type $this(Modules\Rating\Models\Contracts\HasRatingContract) in generic type 
Illuminate\Database\Eloquent\Relations\MorphToMany<Modules\Rating\Models\Rating, $this, ...> 
is not subtype of template type TDeclaringModel of Illuminate\Database\Eloquent\Model
```

## Root Cause
PHPStan/Larastan can't fully resolve Laravel's generic relationship types when using:
- `MorphToMany` with `MorphPivot` and `$this` type
- Interface contracts with generic return types
- `static::class` in generic type parameters

## Workaround attuale (HasRatingsTrait)
## User Interface - Modulo Rating

- Le risorse Filament espongono le traduzioni da `rating::` secondo la struttura espansa.
- 19/11/2025: aggiornata l'icona di navigazione di `rating_morph` eliminando il placeholder `.navigation` e usando `heroicon-o-star`.


### `workflows/estrarre-uno-schema-filament-condiviso.md` — Estrarre uno schema Filament in un trait condiviso


# Estrarre uno schema Filament in un trait condiviso

Procedura per portare un costruttore di campi da una pagina di modulo a un trait che decine di
consumatori erediteranno. Scritta durante l'analisi di
`CompilaIndennitaResponsabilita::getRatingsSchema()` → `HasRatingsTrait::getRatingsFormSchema()`.

I passi 1 e 4 esistono perché al primo tentativo sono quelli che si saltano.

---

## 1. Misurare la duplicazione **prima**, e accettare la risposta

```bash
cd laravel
# quante pagine fanno la stessa cosa?
find Modules -name "Compila*.php" -path "*/Filament/*" | wc -l
# ma quante la fanno con lo STESSO meccanismo?
grep -rln "getFormSchema" <quelle pagine>       # schema Filament
grep -rln "getViewData\|form_data"  <quelle pagine>   # pagina Blade: e' un'altra cosa
