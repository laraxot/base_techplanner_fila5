---
title: "README"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-11-26
qmd: "README"
issues:
  - "https://github.com/laraxot/module_rating_fila5/issues/96"
discussions: []
---

# Rating

> **Valutazioni flessibili per applicazioni Laravel.**

Modulo Composer standalone (`laraxot/module_rating_fila5`): un'applicazione
ospite decide cosa si può valutare e come appare il voto; il modulo gestisce
criteri, voti, aggregazioni e storicizzazione. Il branding e i ruoli restano
nell'app ospite.

<p align="center">
  <img src="https://raw.githubusercontent.com/laraxot/module_rating_fila5/dev/docs/manuals/assets/rating-admin-dashboard.webp" width="880" alt="Dashboard admin del modulo Rating">
</p>

[![PHP](https://img.shields.io/badge/PHP-%5E8.3-777BB4.svg)](composer.json)
[![Laravel](https://img.shields.io/badge/Laravel-13-FF2D20.svg)](https://laravel.com/)
[![License](https://img.shields.io/badge/license-MIT-blue.svg)](LICENSE)
[![PRs](https://img.shields.io/badge/PRs-welcome-brightgreen.svg)](#contribuire)

## Cosa fa

- **Rating polimorfico** — voti su qualsiasi modello Eloquent tramite le tabelle
  `ratings` (criterio) e `rating_morph` (voto), senza una migration per ogni
  tipo di valutazione.
- **Attributi schemaless** — i criteri di valutazione sono campi liberi
  (Spatie schemaless attributes): cambiare cosa si misura non richiede toccare
  lo schema del database.
- **Valutazioni 1–5 stelle** — voto numerico con commento opzionale, tracciato
  per autore e storicizzato.
- **Aggregazioni** — medie, conteggi e distribuzione dei voti.
- **Estendibile** — le app ospiti estendono `BaseRating`/`BaseRatingMorph` e
  compongono `HasRatingsTrait` per adattare il modulo al proprio dominio.
- **Interfaccia admin Filament** — risorse per gestire criteri e voti.
- **Multi-lingua** — traduzioni IT/EN incluse.

## Documentazione

- [Indice della documentazione](docs/index.md)
- [Manuale utente](docs/manuals/manuale-utente.md)
- [ADR — decisioni architetturali](docs/adr)
- [Contratti delle Action](docs/contracts)
- [Profilo GitHub del repository](.github/README.md)
- [Changelog](CHANGELOG.md)

## Sviluppo

- Branch di lavoro: `dev`. Commit con convenzione
  [Conventional Commits](https://www.conventionalcommits.org/) e riferimento
  all'issue (`#N`) nel titolo o nel corpo.
- Test Pest eseguiti nel contesto dell'applicazione Laravel ospite
  (`cd laravel && vendor/bin/pest Modules/Rating` nel checkout di sviluppo).
- La documentazione del modulo vive in `docs/` e non supera le 100 pagine
  Markdown per cartella.

## Contribuire

Issue e pull request sono benvenuti su
[GitHub](https://github.com/laraxot/module_rating_fila5). Leggi prima
`docs/index.md` e i contratti in `docs/contracts/`; ogni modifica deve citare
l'issue di riferimento.

---

**Modulo** `rating` · **Laraxot ecosystem** · package standalone per applicazioni Laravel
