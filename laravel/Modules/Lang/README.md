---
id: module-lang-readme
title: "Lang — Localizzazione e Traduzioni"
type: module-readme
module: Lang
status: active
created: 2026-09-14
updated: 2026-11-26
tags: [lang, i18n, localization, translations]
qmd: "lang localization translations editor synchronization fallback module documentation"
issues:
  - "https://github.com/laraxot/module_lang_fila5/issues/54"
discussions:
  - "https://github.com/laraxot/module_lang_fila5/discussions/55"
related:
  - "./docs/"
sources: []
---

<p align="center">
  <h1 align="center">Lang</h1>
  <p align="center"><em>Internazionalizzazione, traduzioni e gestione delle lingue.</em></p>
</p>

<p align="center">
  <a href="https://www.php.net/"><img src="https://img.shields.io/badge/PHP-%5E8.3-777BB4?logo=php&logoColor=white" alt="PHP ^8.3"></a>
  <a href="https://laravel.com/"><img src="https://img.shields.io/badge/Laravel-13-FF2D20?logo=laravel&logoColor=white" alt="Laravel 13"></a>
  <a href="https://filamentphp.com/"><img src="https://img.shields.io/badge/Filament-5-ffab00?logo=laravel&logoColor=white" alt="Filament 5"></a>
  <a href="LICENSE"><img src="https://img.shields.io/badge/License-MIT-green.svg" alt="License MIT"></a>
  <a href="https://github.com/laraxot/module_lang_fila5/pulls"><img src="https://img.shields.io/badge/PRs-welcome-brightgreen.svg" alt="PRs welcome"></a>
</p>

Modulo Composer standalone per l'internazionalizzazione delle applicazioni
Laravel dell'ecosistema Laraxot: file di traduzione, editor admin,
sincronizzazione delle chiavi e switcher di lingua. Il progetto ospitante
decide lingue abilitate, contenuti, branding e configurazione.

## Cosa fa

- **File di traduzione** — gestione dei file PHP/JSON e dei modelli
  traducibili (basata su `mcamara/laravel-localization` e
  `spatie-translatable`).
- **Editor traduzioni** — editing delle stringhe dal pannello Filament.
- **Sincronizzazione chiavi** — propagazione delle chiavi tra le lingue
  abilitate e fallback a runtime.
- **Switcher di lingua** — componente e widget per il cambio lingua
  (`LanguageSwitcher`, `LanguageSwitcherWidget`).
- **Localizzazione di date e valute** — supporto ai formati locali tramite le
  librerie standard del modulo.

## Documentazione

- [README docs](docs/README.md) · [Mappa della documentazione](docs/00-index.md)
- [Contratti](docs/contracts/) · [ADR](docs/adr/) · [Story](docs/stories/)

## Sviluppo

- Branch di lavoro: `dev`. I test girano nel contesto dell'app Laravel
  ospitante (`vendor/bin/pest Modules/Lang`, `phpstan analyse Modules/Lang`).
- La documentazione resta sotto `docs/` (massimo 100 file `.md`); le decisioni
  vanno in `docs/adr/` e i contratti in `docs/contracts/`.

## Qualità e manutenzione

Keep `declare(strict_types=1);` in PHP, respect project PHPStan config, and update docs when contracts evolve.

## Contribuire

Issue e pull request su
[GitHub](https://github.com/laraxot/module_lang_fila5). I commit seguono
[Conventional Commits](https://www.conventionalcommits.org/) e citano sempre
l'issue di riferimento (`#N`).
