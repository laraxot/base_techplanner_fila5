---
title: "BMAD Story — integrità delle prove CI e quality gates"
type: story
status: in-progress
priority: P0
updated: 2026-12-16
tags: [bmad, ecc, phpstan, pest, pint, harness, second-brain]
qmd: "laraxot phpstan modules tests CI cache bootstrap evidence fidelity"
issues:
  - "https://github.com/laraxot/base_techplanner_fila5/issues/66"
  - "https://github.com/laraxot/base_techplanner_fila5/issues/177"
---

# Integrità delle prove CI e quality gates

## 1. Obiettivo principale

La CI deve fornire risultati veritieri e riproducibili per PHPStan, Pest, Pint, il modulo TechPlanner e la build del tema Meetup, sul branch `dev`. Nessun errore deve essere nascosto con `|| true`, baseline, commenti di soppressione o livelli inferiori.

## 2. Contesto e vincoli

- Repository owner: `laraxot/base_techplanner_fila5`. Non creare branch.
- Proprietari: workflow alla root; contratti di dominio e Action nel proprio modulo; CSS e build del tema in `Themes/Meetup`.
- Niente `migrate:fresh` su macchine non effimere o dati di produzione. Il workflow già usa MariaDB di servizio isolato.
- Qualunque test eseguito deve indicare esito e commit; i test non eseguiti restano `pending`.
- Lavoro indipendente parallelizzabile soltanto su file non sovrapposti: CI backend, tema, documentazione. Coordinamento tramite issue e revisione del diff, senza inventare esecuzioni di subagent.
- `bashscripts` alla root è un **symlink** verso `../base_ptvx_fila5/bashscripts/`. Non scrivere script sotto questo percorso come se fosse versionato dalla root.
- Pattern: BMAD (scope e acceptance), ECC (evidenze e review), Ponytail (minimo cambiamento completo), Harness Xot (policy pre-edit e change receipt), wiki `docs/wiki/` (memoria verificabile). Le dipendenze esterne non vanno installate automaticamente senza verifica della provenienza.

## 3. Decisioni e risultati raggiunti

### Evidenze storiche sul commit `04a9be1c`, 14 dicembre 2026

| Gate | Prova GitHub | Esito |
| --- | --- | --- |
| `phpstan analyse Modules --level=10` | [CI #49338570386](https://github.com/laraxot/base_techplanner_fila5/actions/runs/49338570386) | **pass**: log `[OK] No errors` |
| Pest globale | stessa CI, job Tests | **non attendibile**: `php artisan test --no-interaction || true` nasconde SQLSTATE mancante tabella cache |
| Pint globale | stessa CI, job Pint | **fail**: 1.386 problemi di stile su 10.894 file |
| Theme Meetup | stessa CI, job Theme Build | **fail**: path di import Filament CSS fuori dall'albero vendor |
| TechPlanner CI | [run #49338570545](https://github.com/laraxot/base_techplanner_fila5/actions/runs/49338570545) | **fail** prima dei test: `.env.example` usa `CACHE_STORE=database` e SQLite non inizializzato |
| Composer PSR-4 | log CI | **warning** per fixture User, UI, Notify, Geo; non confondere con zero PHPStan |
| Composer audit | log CI | **avvisi**: due advisory su una dipendenza, da approfondire senza riportare credenziali |

La configurazione `laravel/phpstan.neon` ha `level: max` e `ignoreErrors: []`. L'include della baseline **vuota** è stato rimosso nel commit `b5ec7f90`. Mantiene tuttavia `treatPhpDocTypesAsCertain: false` e `reportUnmatchedIgnoredErrors: false`: questi parametri sono debito di rigore, non prova del pieno potere diagnostico. Non modificarli senza misurare e correggere i nuovi errori.

### Correzioni sorgente pubblicate in questa sessione

- `.github/workflows/techplanner-ci.yml`: isolamento cache/session/queue di test e creazione SQLite effimero al bootstrap.
- `.github/workflows/ci.yml`: rimosso `|| true` da `php artisan test` e dai comandi di preparazione, creazione SQLite effimero, installazione Composer prima di compilare il tema.
- `laravel/Themes/Meetup/resources/css/app.css`: otto import Filament risolti dall'effettiva posizione del vendor Laravel (`../../../../vendor` invece di `../../vendor`).

**Nota:** i commit sono confermati sul branch `dev`, ma i workflow appena riavviati devono produrre un nuovo esito. Nessuna dichiarazione anticipata di gate verde.

## 4. Dati e codice chiave

- Analisi di riferimento: `cd laravel && ./vendor/bin/phpstan analyse Modules --memory-limit=-1 --no-progress`.
- Checks: `cd laravel && composer harness:check`, `vendor/bin/pest Modules/TechPlanner/tests`, `vendor/bin/pint --test Modules/TechPlanner`.
- Gate globale: `.github/workflows/ci.yml`; gate modulo: `.github/workflows/techplanner-ci.yml`.
- Relazione guasto: provider Xot/Spatie Laravel Data → lettura cache durante bootstrap → cache database non migrata → Artisan fallisce; l'uscita `|| true` falsificava i test.
- Relazione guasto CSS: `Themes/Meetup/resources/css/app.css` → `laravel/vendor`, quattro livelli `..`; il workflow del tema deve installare Composer per materializzare i CSS.
- Evidenza e mappa delle responsabilità: [wiki CI](../wiki/ci-evidence-integrity.md), [issue CI](https://github.com/laraxot/base_techplanner_fila5/issues/66).

## 5. Prossimo passo / acceptance criteria

- [x] Confermare il risultato PHPStan sul commit di partenza.
- [x] Eliminare i test globali con falso successo e il bootstrap della cache non migrata.
- [x] Allineare il path Filament CSS e le dipendenze di build.
- [ ] Rileggere il **nuovo run** della CI su ultimo SHA, senza confondere run annullati da concorrenza.
- [ ] Se compaiono errori ulteriori, affrontarli per root cause con la story/contratti dei rispettivi owner.
- [ ] Pest TechPlanner e globali effettivamente verdi; Pint scope toccato e globale senza errori.
- [ ] Audit `composer audit`, warning PSR-4, asset, scalabilità e sicurezza suddiviso per modulo e priorità.
- [ ] Valutare rimozione dell'include baseline vuota e dei flag che riducono le segnalazioni **solo con nuova esecuzione misurata** e riparazione delle cause, senza baselines.
- [ ] Riesaminare i prompt reali nella destinazione del symlink `bashscripts` quando la repository relativa sarà disponibile. Non dichiarare auditato un percorso non accessibile.
- [ ] Revisione critica indipendente e aggiornamento wiki, GitHub issue e checkpoint prima di dichiarare `done`.

## Riverifica incrementale della CI

- **PHPStan Modules**: la [CI sul commit `65411c82`](https://github.com/laraxot/base_techplanner_fila5/actions/runs/49756749837), successiva alle correzioni, conferma un altro **success** del job PHPStan. Questo precede la rimozione dell'include baseline vuota; verificare anche la nuova CI del commit `b5ec7f90`.
- **Build Meetup**: stessa CI, job **success** dopo correzione degli import vendor e rimozione del `postcss.config.js` obsoleto. Nessun fallback PostCSS o skip build.
- **Test globali**: i problemi di bootstrap cache e opzione CLI sono superati; il discovery Pest ha individuato due test dipendenti dal modulo `Fixcity`, assente da questo host. Ora eseguono skip esplicito solo su host senza `Fixcity`, anziché impedire l'intero discovery. Su CI `65411c82` il job Tests risultava ancora in corso all'ultima consultazione: **non dichiarare verde**.
- **TechPlanner CI**: blocco ancora vivo durante `composer install` a causa del package `mcamara/laravel-localization v2.4.2`, che dichiara supporto Laravel 13 ma ha firma PHP incompatibile con `laravel/framework v13.46.0` (`buildRouteCacheFile`). Issue [#442](https://github.com/laraxot/base_techplanner_fila5/issues/442), necessaria soluzione upstream o sostituzione validata, non modifica temporanea al vendor.
- **Pint**: continua a segnalare migliaia di problemi di stile ereditati; non riformattare 10.894 file contemporaneamente senza ownership per modulo. Seguire [#177](https://github.com/laraxot/base_techplanner_fila5/issues/177).
- **NPM/Composer audit**: build del tema segnala 15 advisory npm, Composer ha segnalato advisory in dipendenza PHP. Da inventariare e verificare separatamente.
- **Revisione avversariale**: la validità formale PHPStan non elimina il debito di configurazione `treatPhpDocTypesAsCertain: false`; misurarlo su un ambiente sicuro senza abbassare il livello o aggiungere ignores.

## Checkpoint per ripresa

Questa storia è il checkpoint a cinque sezioni. Per riprenderla: leggere `AGENTS.md`, `laravel/AGENTS.md`, gli ADR e contratti Xot e TechPlanner, verificare HEAD `dev`, consultare l'ultima CI, controllare altri lavori concorrenti, quindi affrontare la **prima failure reale**. Non modificare la storia Git né cancellare lavori altrui.
