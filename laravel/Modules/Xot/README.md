---
id: module-xot-readme
title: "Xot — Fondazione Architetturale di Laraxot"
type: module-readme
category: module-documentation
module: Xot
status: active
tags: [xot, foundation, laraxot, filament, architecture]
created: 2026-09-14
updated: 2026-11-26
qmd: "xot laraxot foundation base classes xotbase filament architecture module documentation"
issues:
  - "https://github.com/laraxot/module_xot_fila5/issues/154"
related:
  - "./docs/"
sources: []
---

# Xot

> **Modello base e convenzioni dell'ecosistema Laraxot.**

Modulo Composer standalone (`laraxot/module_xot_fila5`), cuore dell'ecosistema:
fornisce le classi base (`XotBase*`), i contratti e le convenzioni condivise
da cui dipendono gli altri moduli. Non contiene logica di dominio.

<p align="center">
  <img src="https://raw.githubusercontent.com/laraxot/module_xot_fila5/dev/docs/manuals/assets/xot-admin-modules.png" width="880" alt="Pagina admin dei moduli del modulo Xot">
</p>

[![PHP](https://img.shields.io/badge/PHP-%5E8.3-777BB4.svg)](composer.json)
[![Laravel](https://img.shields.io/badge/Laravel-13-FF2D20.svg)](https://laravel.com/)
[![License](https://img.shields.io/badge/license-MIT-blue.svg)](LICENSE)
[![PRs](https://img.shields.io/badge/PRs-welcome-brightgreen.svg)](#contribuire)

## Cosa fa

- **Classi base `XotBase*`** — modelli, risorse Filament, provider e componenti
  da cui ereditano gli altri moduli dell'ecosistema.
- **Convenzioni condivise** — pattern `Actions` (QueueableAction), contratti,
  stati, value object e helper comuni a tutti i moduli.
- **Stack dell'applicazione** — integrazione con Laravel Modules (Nwidart),
  Livewire, Volt, Folio, permessi (Spatie), feature flag (Pennant), health
  check ePulse, export Excel e media library.
- **Tooling di qualità** — convenzioni PHPStan, Pest e documentazione
  (ADR/contratti) applicate a tutto l'ecosistema.
- **Interfaccia admin** — pagine Filament per moduli, impostazioni, log,
  cache, sessioni e comandi Artisan.

## Documentazione

- [Indice della documentazione](docs/index.md)
- [Manuale utente](docs/manuals/manuale-utente.md)
- [ADR — decisioni architetturali](docs/adr)
- [Contratti delle Action](docs/contracts)
- [Profilo GitHub del repository](.github/README.md)
- [Contributing](CONTRIBUTING.md) · [Changelog](CHANGELOG.md)

## Sviluppo

- Branch di lavoro: `dev`. Commit con convenzione
  [Conventional Commits](https://www.conventionalcommits.org/) e riferimento
  all'issue (`#N`) nel titolo o nel corpo.
- Test Pest eseguiti nel contesto dell'applicazione Laravel ospite
  (`cd laravel && vendor/bin/pest Modules/Xot` nel checkout di sviluppo).
- La documentazione del modulo vive in `docs/` e non supera le 100 pagine
  Markdown per cartella.

## Contribuire

Issue e pull request sono benvenuti su
[GitHub](https://github.com/laraxot/module_xot_fila5). Leggi prima
`docs/index.md` e `CONTRIBUTING.md`; ogni modifica deve citare l'issue di
riferimento.

---

**Modulo** `xot` · **Laraxot ecosystem** · package standalone per applicazioni Laravel
