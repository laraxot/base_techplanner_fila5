---
title: "README"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-11-26
qmd: "README"
issues:
  - "https://github.com/laraxot/module_seo_fila5/issues/17"
discussions: []
---

# Seo

> **SEO automatico per applicazioni Laravel.**

Modulo Composer standalone (`laraxot/module_seo_fila5`): un'applicazione
ospite ottiene sitemap, `robots.txt`, canonical, metatag, link social e
notifiche IndexNow senza configurare nulla a mano. Branding, ruoli e
configurazione restano nell'app ospite.

<p align="center">
  <img src="https://raw.githubusercontent.com/laraxot/module_seo_fila5/dev/docs/manuals/assets/seo-admin-dashboard.webp" width="880" alt="Dashboard admin del modulo Seo">
</p>

[![PHP](https://img.shields.io/badge/PHP-%5E8.4-777BB4.svg)](composer.json)
[![Laravel](https://img.shields.io/badge/Laravel-13-FF2D20.svg)](https://laravel.com/)
[![License](https://img.shields.io/badge/license-MIT-blue.svg)](LICENSE)
[![PRs](https://img.shields.io/badge/PRs-welcome-brightgreen.svg)](#contribuire)

## Cosa fa

- **`/sitemap.xml` dinamico** — pagine pubbliche in tutte le lingue supportate,
  con `<lastmod>`; altri moduli possono registrare percorsi propri.
- **`/robots.txt` dinamico** — aree private chiuse in ogni lingua e sitemap
  dichiarata con URL assoluto; comando `php artisan seo:robots` per scriverlo
  nella document root.
- **Redirect canonico 301** — lingua minuscola, niente doppio slash né slash
  finale, alias di pagina configurabili.
- **Metatag della pagina** — stato per richiesta esposto dalla facade
  `Metatag`; titolo, descrizione e tipo bastano, il resto è automatico.
- **Condivisione social** — link di condivisione e dati Open Graph.
- **IndexNow** — verifica della chiave e invio delle URL nuove con
  `php artisan seo:indexnow`.
- **Impostazioni Filament** — pagina admin per alias di pagina e chiave
  IndexNow.

## Documentazione

- [Mappa della documentazione](docs/README.md)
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
  (`cd laravel && vendor/bin/pest Modules/Seo` nel checkout di sviluppo).
- La documentazione del modulo vive in `docs/` e non supera le 100 pagine
  Markdown per cartella.

## Contribuire

Issue e pull request sono benvenuti su
[GitHub](https://github.com/laraxot/module_seo_fila5). Leggi prima
`docs/README.md` e i contratti in `docs/contracts/`; ogni modifica deve citare
l'issue di riferimento.

---

**Modulo** `seo` · **Laraxot ecosystem** · package standalone per applicazioni Laravel
