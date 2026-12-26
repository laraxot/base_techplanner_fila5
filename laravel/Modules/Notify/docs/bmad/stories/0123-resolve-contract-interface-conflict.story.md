---
type: story
module: Notify
title: "Risolto conflitto merge *Interface vs *Contract su contratti provider Notify"
status: done
decision: tutti i contratti Notify usano il suffisso `Contract` (mai `Interface`)
date: 2026-12-02
references:
  - ADR Xot/0046-contracts-suffix-contract-not-interface.md
  - BMAD story 0019-merge-laraxot-dev-contract-not-interface.story.md
---

## Context and Problem Statement

> Risolvere i marker di conflitto lasciati dal merge `laraxot/dev` sui contratti provider Notify: su `SendBotmanTelegramAction`, `SendNutgramTelegramAction`, `SendOfficialTelegramAction`, `Send360dialogWhatsAppAction` (e relativi `use` / `implements`) il lato HEAD usava `TelegramProviderActionInterface` / `WhatsAppProviderActionInterface`, il lato dev usava `TelegramProviderActionContract` / …

Riportato dalla sezione «Obiettivo» del testo originale; il problema non è formulato come domanda (story portata allo scheletro MADR il 2026-12-26 senza riscriverne il contenuto).

## Decision Drivers

Non dichiarati in forma separata nel testo originale.

## Considered Options

Non dichiarate in forma separata nel testo originale: il testo riporta solo la via seguita.

## Decision Outcome

Dalla frontmatter (`decision:`): tutti i contratti Notify usano il suffisso `Contract` (mai `Interface`).

La via seguita e il lavoro fatto sono nella sezione «Decisione» del testo originale.

### Consequences

Lavoro rimasto aperto e note: sezione «Rischi residui».

### Confirmation

Verifiche e criteri: sezione «Gate eseguiti (da laravel/)».

# Obiettivo

Risolvere i marker di conflitto lasciati dal merge `laraxot/dev` sui contratti provider Notify: su `SendBotmanTelegramAction`, `SendNutgramTelegramAction`, `SendOfficialTelegramAction`, `Send360dialogWhatsAppAction` (e relativi `use` / `implements`) il lato HEAD usava `TelegramProviderActionInterface` / `WhatsAppProviderActionInterface`, il lato dev usava `TelegramProviderActionContract` / `WhatsAppProviderActionContract`.

# Decisione

Risolto a favore del suffisso `Contract` (convenzione consolidata nel modulo Notify e in tutto il codebase Laraxot: `UserContract`, `ModelContract`, `SchedaContract`, ...). I file `*Interface` duplicati sono stati eliminati (`NotificationDispatcherInterface`, `TelegramProviderActionInterface`, `WhatsAppProviderActionInterface`). Non esiste alias tra i due tipi in PHP: tenere entrambi rompe i type-hint e le factory.

# File modificati

- `app/Actions/Telegram/SendBotmanTelegramAction.php` — `use` + `implements` da `TelegramProviderActionInterface` a `TelegramProviderActionContract`
- `app/Actions/Telegram/SendNutgramTelegramAction.php` — idem
- `app/Actions/Telegram/SendOfficialTelegramAction.php` — idem
- `app/Actions/WhatsApp/Send360dialogWhatsAppAction.php` — `use` + `implements` da `WhatsAppProviderActionInterface` a `WhatsAppProviderActionContract`
- `app/Contracts/TelegramProviderActionInterface.php` — eliminato
- `app/Contracts/WhatsAppProviderActionInterface.php` — eliminato
- `app/Contracts/NotificationDispatcherInterface.php` — eliminato
- `app/Factories/TelegramActionFactory.php` — già `*Contract`, verificato coerente
- `app/Factories/WhatsAppActionFactory.php` — già `*Contract`, verificato coerente

# Gate eseguiti (da `laravel/`)

- `php -l` su tutti e 4 i file modificati: **OK**, nessun errore di sintassi
- `./vendor/bin/phpstan analyse` sui 4 file modificati: **OK**, 0 errori
- `./vendor/bin/pest ... Modules/Notify/tests/Unit/Contracts/ContractsUseContractSuffixTest.php`: **1 passed**, 5 assertion — verifica che nessun `*Interface` esista e che le factory restituiscano i tipi `*Contract`

# Rischi residui

- I restanti moduli (`Activity`, `Job`, `Pdnd`, ...) potrebbero ancora dichiarare `*Interface` duplicati — da verificare e migrare nelle rispettive story BMAD.
- I 172 file con marker di conflitto (documentazione, prompt, script bash) devono essere risolti singolarmente: nessun PHP ha più marker, ma docs e tool devono essere puliti prima del commit finale.
