---
id: module-notify-readme
title: "Notify — Consegna delle Comunicazioni Applicative"
type: module-readme
category: module-documentation
module: Notify
status: active
tags: [notify, notifications, channels, templates]
created: 2026-09-14
<<<<<<< HEAD
updated: 2026-09-14
qmd: "notify notifications mail push sms templates queue module documentation"
issues:
  - "https://github.com/laraxot/module_notify_fila5/issues/68"
=======
updated: 2026-11-26
qmd: "notify notifications mail push sms templates queue module documentation"
issues:
  - "https://github.com/laraxot/module_notify_fila5/issues/84"
>>>>>>> laraxot/dev
discussions:
  - "https://github.com/laraxot/module_notify_fila5/discussions/69"
related:
  - "./docs/"
sources: []
---

<<<<<<< HEAD
# 📬 Notify

> **Consegna delle comunicazioni applicative.**

Trasporti e template; la decisione di notificare resta nel dominio.

## Cosa offre

- **template**
- **canali**
- **queue/retry**
- **eventi e stati**

## Confini architetturali

Questo modulo possiede le responsabilità elencate sopra e pubblica contratti riusabili agli altri moduli. La logica applicativa vive in Actions del modulo; l’interfaccia amministrativa segue le basi Laraxot/XotBase. Le dipendenze verso altri moduli devono restare esplicite e orientate verso contratti stabili.

## Integrazione rapida

Il modulo è caricato dall’architettura modulare Laraxot. Per verificarne lo stato:

````bash
cd laravel
php artisan module:list
./vendor/bin/phpstan analyse Modules/Notify
````

Per i test e le convenzioni operative, consultare la documentazione locale prima di introdurre nuove integrazioni.

## Documentazione

La mappa tecnica è in [docs/README.md](./docs/README.md).

- [Story BMAD del modulo](./docs/stories/)
- [Regole del progetto](../../../docs/wiki/)
- [README del progetto](../../README.md)

## Qualità e manutenzione

Le modifiche devono mantenere `declare(strict_types=1);` nel codice PHP, rispettare PHPStan configurato dal progetto e aggiornare la documentazione tecnica quando cambiano contratti, dipendenze o flussi. Le story BMAD restano accanto al codice del modulo per conservare ownership e contesto.

---

**Modulo** `notify` · **Laraxot ecosystem** · **Project-agnostic**
=======
# Notify

> **Notifiche multi-canale per applicazioni Laravel.**

Modulo Composer standalone (`laraxot/module_notify_fila5`): un'applicazione ospite
lo installa e decide quali canali abilitare, quali template usare e come
personalizzare testi e layout. Il branding, i ruoli e la configurazione restano
nell'app ospite.

<!--
  Qui c'era lo screenshot della pagina Test SMTP, incorporato da
  raw.githubusercontent.com. Rimosso, e non va rimesso: mostrava il form compilato con
  la configurazione in uso, password compresa, e questo README e' la vetrina di un
  repository pubblico. Ha esposto le credenziali di un account Mailtrap
  (base_quaeris_fila5#284). Se serve un'immagine in vetrina, va fatta su una
  configurazione finta, non su quella di un server reale.
-->

[![PHP](https://img.shields.io/badge/PHP-%5E8.4-777BB4.svg)](composer.json)
[![Laravel](https://img.shields.io/badge/Laravel-13-FF2D20.svg)](https://laravel.com/)
[![License: MIT](https://img.shields.io/badge/License-MIT-blue.svg)](LICENSE)
[![PRs](https://img.shields.io/badge/PRs-welcome-brightgreen.svg)](#contribuire)

## Cosa fa

- **Notifiche multi-canale** — email, SMS, WhatsApp, Telegram e push FCM
  (Firebase Cloud Messaging), attivabili singolarmente.
- **Template email** — layout e template gestibili, con supporto per i template
  email su database (Spatie) e tracciamento degli invii.
- **Code e retry** — gli invii passano dalla coda di Laravel con gestione degli
  errori e del logging.
- **Configurazione per canale** — chiavi e provider (SMTP, Mailgun, Postmark,
  Mailjet, Mailtrap, Resend e altri) configurati via `.env` dell'app ospite.
- **Interfaccia admin Filament** — pagine di gestione e test degli invii
  (es. pagina di verifica SMTP).

## Documentazione

- [Indice della documentazione](docs/index.md)
- [ADR — decisioni architetturali](docs/adr)
- [Contratti delle Action](docs/contracts)
- [Profilo GitHub del repository](.github/README.md)
- [Changelog](CHANGELOG.md)

## Sviluppo

- Branch di lavoro: `dev`. Commit con convenzione
  [Conventional Commits](https://www.conventionalcommits.org/) e riferimento
  all'issue (`#N`) nel titolo o nel corpo.
- Test Pest eseguiti nel contesto dell'applicazione Laravel ospita
  (`cd laravel && vendor/bin/pest Modules/Notify` nel checkout di sviluppo).
- La documentazione del modulo vive in `docs/` e non supera le 100 pagine
  Markdown per cartella.

## Contribuire

Issue e pull request sono benvenuti su
[GitHub](https://github.com/laraxot/module_notify_fila5). Leggi prima
`docs/index.md` e i contratti in `docs/contracts/`; ogni modifica deve citare
l'issue di riferimento.

---

**Modulo** `notify` · **Laraxot ecosystem** · package standalone per applicazioni Laravel
>>>>>>> laraxot/dev
