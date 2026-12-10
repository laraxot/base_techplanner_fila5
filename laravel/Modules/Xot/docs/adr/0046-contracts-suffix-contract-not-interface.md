---
status: accepted
date: 2026-12-02
decision-makers: [Xot, utente]
title: "ADR — Le interfacce di contratto finiscono in Contract, mai in Interface"
type: decision
module: Xot
qmd: "ADR 0046 contract naming suffix Contract not Interface app/Contracts interfaccia patto dominio TelegramProviderActionContract WhatsAppProviderActionContract duplicati merge"
related:
  - ./0016-action-names-get-not-resolve.md
  - ./0011-contract-docblock-reference.md
  - ../../../Notify/docs/bmad/stories/0019-merge-laraxot-dev-contract-not-interface.story.md
  - ../../../../../bashscripts/ai/wiki/rules/naming-conventions.md
---

# Le interfacce di contratto finiscono in `Contract`, mai in `Interface`

## Contesto

La regola esisteva solo nel wiki (`bashscripts/ai/wiki/rules/naming-conventions.md`,
sezione "naming e path dei contratti"), senza ADR ne' guardia automatica. Effetto misurato
il 2026-12-02 in Notify: il merge del 2026-11-25 ("chiude merge tenendo il lato locale")
ha reintrodotto `TelegramProviderActionInterface`, `WhatsAppProviderActionInterface` e
`NotificationDispatcherInterface` **accanto** ai gemelli `*Contract` con la stessa firma.
Due interfacce equivalenti non sono intercambiabili in PHP: una classe che implementa
l'una non soddisfa un type-hint sull'altra, quindi factory, Action e test si spaccano a
seconda di quale nome hanno importato.

## Driver della decisione

- Il nome descrive il **patto di dominio** (chi lo implementa promette `execute(TelegramData): array`),
  non la parola chiave del linguaggio: `interface` e' gia' scritto nel codice.
- Un solo nome per un solo patto: niente duplicati intercambiabili solo a meta'.
- Coerenza con `app/Contracts/` e con `@contract` nei docblock ([0011](0011-contract-docblock-reference.md)).
- Una regola senza guardia viene annullata dal primo merge che sceglie il lato sbagliato.

## Alternative scartate

- **Tenere entrambi i nomi** (`*Interface` come alias): due tipi PHP distinti, non un alias; rompe i type-hint.
- **Suffisso `Interface` ovunque** (stile PSR/Symfony): contrario a tutto il codebase Laraxot, che usa `Contract`
  (`UserContract`, `ModelContract`, `SchedaContract`, ...).

## Decisione

- Interfaccia-contratto: `Modules\<Modulo>\Contracts\<Nome>Contract`, file `app/Contracts/<Nome>Contract.php`.
- Mai `*Interface`, mai `app/Interfaces/`.
- Eccezione: interfacce di **capacita'** (predicato) senza suffisso, sempre in `app/Contracts/` (`HasTableFunctions`, `CanComment`).
- Trovato un `*Interface`: si rinomina in avanti in `*Contract`, si aggiornano `use`/type-hint/test, si elimina il file
  vecchio (lo storico e' git). Se il `*Contract` esiste gia' con la stessa firma, il `*Interface` e' un duplicato: si
  migrano i consumatori e si elimina.

## Conseguenze

- Buono: un patto = un nome = un file; factory (`TelegramActionFactory`, `WhatsAppActionFactory`) e Action concordano.
- Buono: la guardia Pest rende la regola verificabile ai merge successivi.
- Cattivo: debito residuo fuori Notify, da migrare nelle story dei moduli owner:
  `Pdnd` (`AnprRequestInterface`, `AnprServiceInterface`, anche duplicati in `Services/Anpr/Contracts`),
  `Activity` (`ActivityRecorderInterface`), `Job` (`TaskInterface`).

## Conferma

```bash
# atteso: vuoto per Notify
rg -n '^\s*interface\s+\w+Interface\b' laravel/Modules/Notify --glob '*.php'
# guardia
./vendor/bin/pest Modules/Notify/tests/Unit/Contracts/ContractsUseContractSuffixTest.php
```
