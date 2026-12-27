---
title: "Audit UI/UX di front office e back office con ui-ux-pro-max, Taste e Impeccable; Filament 5 al massimo"
type: story
status: review
created: 2026-12-26
updated: 2026-12-27
issue: 447
tags: [bmad, ui, ux, audit, filament, accessibilita, front-office, back-office, impeccable, taste-skill, ui-ux-pro-max]
qmd: "audit ui ux front office back office sottana tema Two pannelli Filament 5 impeccable detect taste-skill ui-ux-pro-max accessibilita contrasto focus responsive"
related:
  - 0019-porta-tutto-al-top.story.md
  - ../audits/pest-per-modulo.md
---

# Audit UI/UX di front office e back office

## Context and Problem Statement

Marco, 2026-12-26: «utilizza ui-ux-pro-max-skill + tasteskill.dev + impeccable per fare un audit sia del front office
che del backoffice e porta tutto al top possibile ricordandoti che vogliamo utilizzare filament ultima versione al
massimo della potenza, fa tutto con bmad + second brain».

- Front office: sottana.com, tema `Two` (Folio + Volt, contenuti JSON in `config/local/techplanner/database/content`).
- Back office: pannelli Filament per modulo (`/<modulo>/admin`), Filament 5.12.5 (disponibile 5.12.7), Livewire 4.
- In locale: host `techplanner.local:8000`, MariaDB `techplanner_local` con utenti demo (`DemoUserSeeder`), mai dati di
  produzione.

Emersi preparando l'ambiente:
- Su un database nuovo la migrazione `profiles` di User si fermava (corretto in 7080c8e4a).
- `TechPlanner\Models\BaseModel` estende `Model` invece di `XotBaseModel` (unico su 18 moduli): niente `factory()`.
- Factory di `Event` e `Location` non allineate alle migrazioni.
- Il login del pannello Employee è quello di Filament, non quello Xot.

## Decision Drivers

* Gli strumenti scelti da Marco:
  - [ui-ux-pro-max](https://github.com/nextlevelbuilder/ui-ux-pro-max-skill): design system, checklist pre-consegna;
  - [Taste Skill](https://www.tasteskill.dev/): controllo nel browser a desktop e mobile;
  - [Impeccable](https://github.com/pbakaus/impeccable): `detect` con 63 regole, `audit` P0–P3, `critique`.
* Filament 5 usato fino in fondo, sempre tramite XotBase (mai estendere Filament direttamente).
* Screenshot veri, riusabili nei manuali attori. Niente invenzioni.

## Considered Options

* Audit con un solo strumento.
* I tre strumenti insieme: detector deterministico (Impeccable), checklist e design system (ui-ux-pro-max), verifica
  visiva multi-larghezza (Taste), più revisione delle funzioni di Filament 5.

## Decision Outcome

Chosen option: "i tre strumenti insieme", because coprono livelli diversi (codice, regole, resa visiva) e Marco li ha
chiesti tutti.

## Lavori in corso (lock)

| Ambito | Agente | Stato |
|---|---|---|
| Front office (tema Two, pagine Folio) | swarm-fo | fatto |
| Back office (pannelli Filament, TechPlanner BaseModel, factory, Filament 5.12.7) | swarm-bo | fatto |
| Coordinamento, second brain | coordinatore | fatto |

## Accettazione

- [x] Report [../audits/ui-ux-front-office.md](../audits/ui-ux-front-office.md) e
  [../audits/ui-ux-back-office.md](../audits/ui-ux-back-office.md), problemi P0–P3 con screenshot.
- [ ] P0 e P1 corretti con test; P2/P3 corretti o motivati. Aperto: BO-26 (ricompilare `app.css` del front office
  perde i blocchi dei moduli: servono `@source` e verifica visiva del sito).
- [x] Filament all'ultima patch (5.12.7); tema Filament 5 dei pannelli, ricerca globale, avviso modifiche non salvate,
  campanella, filtri richiudibili, tramite XotBase.
- [x] PHPStan Modules a 0 (2026-12-27), `composer harness:check` verde, Pest dei moduli toccati senza nuovi fallimenti.

## Confirmation

`npx impeccable detect` sul tema e sulle pagine renderizzate senza P0/P1, screenshot a 375/768/1024/1440 senza
testo tagliato o immagini mancanti, test Pest dei pannelli e delle pagine.

## Esito

- Front office (swarm-fo, 2026-12-26): [report](../audits/ui-ux-front-office.md). Rilievi P0/P1/P2/P3 prima 0/2/9/8,
  dopo 0/0/1/7; axe da 3 regole violate (36 nodi) a 0; Impeccable sulle pagine da 98 a 66 rilievi (solo P3). Corretti:
  nome accessibile del selettore lingua, contrasto etichetta blog, ordine dei titoli, icone dei blocchi (componente
  `ui.icon`), Esc del menu mobile, placeholder, bersagli del footer, hero blog viola, colonna dei testi, H1 della home.
  Resta il CLS al primo accesso causato dalla barra cookie di `Modules/Gdpr` (fuori dal tema). Commit 87d948344,
  9dc7e81ff, 5d00117a1; test `Modules/TechPlanner/tests/Feature/FrontOfficeAccessibilityTest.php`.
- Back office (swarm-bo, 2026-12-27): [report](../audits/ui-ux-back-office.md) con matrice delle funzioni di Filament 5
  per pannello. 20 rilievi (P1 9, P2 7, P3 4): 9 corretti nel codice con test, BO-05 (login demo senza ruoli)
  sistemato solo nell'ambiente; resta aperto il P1 BO-11 (`/admin` porta il super-admin alla home pubblica: tocca
  User e Xot condivisi), gli altri aperti con motivo. Adottati nel pannello TechPlanner: ricerca
  globale Ctrl/Cmd+K, avviso modifiche non salvate, campanella, filtri richiudibili; in Xot il segnaposto «—» di
  default, in Geo l'origine della mappa e i nomi dei marker. axe serious da 42 nodi (3 regole) a 17 (2 regole, markup
  di Filament). Filament 5.12.7, BaseModel su XotBaseModel, factory allo schema, `DemoTechPlannerSeeder`. Pest
  TechPlanner da 233 a 277 passed. Commit 1e2c7ac28, 0d740a70f, 7a1296a71, 5504ef114, b4a607e15, 878135ff1, 31125e392,
  8be580c9a, 166d6c891, a327f7fdd.
- Coordinatore (2026-12-27):
  - BO-11 corretto (b768fce1d): `canAdministerModule()`/`getAdministrableModules()`; la dashboard principale mostra i
    moduli.
  - BO-05 corretto nel seeder (c6a0265d4).
  - Tema Filament 5 dei pannelli da Two con `adm_theme` (1f28a820e), più `SecurityHeadersMiddleware` sul pannello radice.
  - Icone Tenant/Job/Geo ripristinate (d97333783).
  - Etichette italiane al posto delle chiavi (fd8bf51d9).
  - `resources/images` di Two allineata alle immagini ottimizzate (57ee00163).
  - Lezioni nel second brain: `bashscripts/ai/wiki/memories/audit-type-traps-sync-damage-fresh-install.md`.
