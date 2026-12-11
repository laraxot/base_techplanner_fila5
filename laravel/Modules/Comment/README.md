---
title: "Comment"
type: module-readme
status: active
created: 2026-12-05
updated: 2026-12-05
tags: [comments, moderation, notifications, laravel-module]
---

# Comment

**Commenti, reazioni e moderazione per applicazioni Laravel**

[![PHP](https://img.shields.io/badge/PHP-%5E8.1-777BB4.svg)](https://php.net)
[![Laravel](https://img.shields.io/badge/Laravel-13.x-FF2D20.svg)](https://laravel.com)
[![Livewire](https://img.shields.io/badge/Livewire-4.x-4E56A6.svg)](https://livewire.laravel.com)
[![License: MIT](https://img.shields.io/badge/License-MIT-green.svg)](LICENSE)
[![PRs Welcome](https://img.shields.io/badge/PRs-welcome-brightgreen.svg)](#contribuire)

Modulo Laravel per la gestione completa dei commenti: thread contestuali, reazioni, moderazione multi-livello, notifiche opt-in e protezione anti-spam.

È un package standalone: l'applicazione ospite decide quali modelli sono commentabili (tramite i contratti `Commentable`/`CanComment`), branding, ruoli e configurazione. Il modulo resta owner della persistenza, delle policy e dell'interfaccia di moderazione.

## Cosa fa

- **Thread di commenti** su qualunque modello che implementi `Commentable`
- **Reazioni** e **menzioni** agli utenti
- **Moderazione**: approvazione/rifiuto, azioni in `app/Actions/`, approvazione via URL firmato
- **Notifiche opt-in** con sottoscrizioni e opt-out (`comment_notification_subscriptions`)
- **Sanificazione** del testo (`symfony/html-sanitizer`, `spatie/laravel-markdown`)
- **Interfaccia**: `CommentResource` Filament, widget Livewire, componenti `CommentsComponent`/`CommentComponent`

## Documentazione

| Risorsa | Link |
|---|---|
| Indice della documentazione | [docs/index.md](docs/index.md) |
| Ingresso del modulo | [docs/README.md](docs/README.md) |
| Mappa cartelle | [docs/00-index.md](docs/00-index.md) |
| Decisioni architetturali (ADR) | [docs/adr/](docs/adr/) |
| Contratti | [docs/contracts/](docs/contracts/) |
| Changelog | [CHANGELOG.md](CHANGELOG.md) |
| Leggi del repository | [.github/README.md](.github/README.md) |

## Sviluppo

- Branch di lavoro: `dev` (mai creare branch aggiuntivi)
- Stack: PHP ^8.1, Laravel 13, Livewire, Filament 5
- PHPStan con la configurazione dell'applicazione ospite; i test girano nel contesto Laravel host
- Documentazione in `docs/`: massimo 100 file `.md`, nomi in kebab-case senza date nel filename

## Contribuire

1. Apri una issue su [GitHub](https://github.com/laraxot/module_comment_fila5/issues) per proporre modifiche
2. Commit con [Conventional Commits](https://www.conventionalcommits.org/) citando l'issue: `docs(readme): ... (#N)`
3. I test vengono eseguiti nell'applicazione Laravel ospite
4. Le decisioni architetturali vanno registrate in `docs/adr/`; i contratti in `docs/contracts/`

---

**Modulo** `comment` · **Laraxot ecosystem** · MIT
