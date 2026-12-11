---
title: "GDPR — Consensi, Privacy e Protezione dei Dati"
type: module-readme
module: Gdpr
status: active
created: 2026-09-14
updated: 2026-11-26
---

<p align="center">
  <h1 align="center">GDPR</h1>
  <p align="center"><em>Consensi, privacy e protezione dei dati per applicazioni Laravel.</em></p>
</p>

<p align="center">
  <a href="https://www.php.net/"><img src="https://img.shields.io/badge/PHP-%5E8.4-777BB4?logo=php&logoColor=white" alt="PHP ^8.4"></a>
  <a href="https://laravel.com/"><img src="https://img.shields.io/badge/Laravel-13-FF2D20?logo=laravel&logoColor=white" alt="Laravel 13"></a>
  <a href="https://filamentphp.com/"><img src="https://img.shields.io/badge/Filament-5-ffab00?logo=laravel&logoColor=white" alt="Filament 5"></a>
  <a href="LICENSE"><img src="https://img.shields.io/badge/License-MIT-green.svg" alt="License MIT"></a>
  <a href="https://github.com/laraxot/module_gdpr_fila5/pulls"><img src="https://img.shields.io/badge/PRs-welcome-brightgreen.svg" alt="PRs welcome"></a>
</p>

<p align="center">
  <img src="https://raw.githubusercontent.com/laraxot/module_gdpr_fila5/dev/docs/manuals/assets/gdpr-dashboard.png" width="880" alt="Dashboard GDPR nel pannello Filament">
</p>

Modulo Composer standalone per la compliance privacy nelle applicazioni Laravel
dell'ecosistema Laraxot: consensi cookie, prova del consenso, cancellazione
dell'account e pannello di amministrazione. Il modulo possiede i **meccanismi**
(tabelle, Action, banner, form); testi legali, recapiti del titolare e scelte di
conservazione restano al progetto ospitante, che decide branding, ruoli e
configurazione.

## Cosa fa

- **Cookie banner e consensi** — gestione dinamica del consenso dell'utente
  (basata su `statikbe/laravel-cookie-consent`).
- **Prova del consenso** — registrazione dei consensi alla creazione account,
  con storico e revoca (GDPR artt. 7, 17 e 13-14).
- **Cancellazione account** — flusso di cancellazione con anonimizzazione dei
  dati personali.
- **Trattamenti e profili privacy** — definizione delle finalità di
  trattamento e delle regole applicate ai dati.
- **Audit** — tracciabilità delle operazioni di privacy.
- **Pannello Filament** (`gdpr::admin`) — dashboard di compliance con consensi,
  eventi, trattamenti, profili e impostazioni.

## Documentazione

- [Indice documentazione](docs/index.md) · [README docs](docs/README.md)
- [Panoramica del modulo](docs/README.md) · [Manuale utente](docs/manuals/manuale-utente.md)
- [Contratti delle Action](docs/contracts/) · [ADR](docs/adr/) · [Story BMAD](docs/stories/)

## Sviluppo

- Branch di lavoro: `dev`. I test girano nel contesto dell'app Laravel
  ospitante (`vendor/bin/pest Modules/Gdpr`, `phpstan analyse Modules/Gdpr`).
- La documentazione resta sotto `docs/` (massimo 100 file `.md`); le decisioni
  vanno in `docs/adr/` e i contratti in `docs/contracts/`.

## Contribuire

Issue e pull request su
[GitHub](https://github.com/laraxot/module_gdpr_fila5). I commit seguono
[Conventional Commits](https://www.conventionalcommits.org/) e citano sempre
l'issue di riferimento (`#N`).
