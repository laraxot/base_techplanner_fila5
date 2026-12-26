---
title: "Contratto — GetYearOptionsAction"
type: contract
action: "Modules\\Xot\\Actions\\Config\\GetYearOptionsAction"
module: Xot
status: active
created: 2026-12-26
updated: 2026-12-26
qmd: "contratto GetYearOptionsAction invarianti group pest ricostruito"
---

# GetYearOptionsAction

Contratto di comportamento (regola: `Modules/Xot/docs/rules/action-behavioral-contract.md`). Sorgente: `app/Actions/Config/GetYearOptionsAction.php`.

Restituisce le opzioni anno per un filtro o select condiviso, secondo il modulo a cui appartiene la classe chiamante. Codice: `app/Actions/Config/GetYearOptionsAction.php:17-39`.

Ricostruito il 2026-12-26: vedi «Provenienza» in fondo.

## Input

- `string $class`: classe da cui risolvere la configurazione del modulo (`execute`, riga 25).
- `list<int> $fallback`: elenco storico del componente (riga 25).

## Output

- `array<int, string>`: anno => etichetta, dal più recente (righe 27-38).

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| CONFIG-ANNI-INV-1 | Se la `ConfigData` del modulo implementa `YearsConfigContract`, ritorna `getAnniOptions()` di quella. | — (non dimostrato) |
| CONFIG-ANNI-INV-2 | Altrimenti ritor … (riga troncata nel digest) Il test lo prova con: «shared components fall back to their historical years when the module has none». | `CONFIG-ANNI-INV-2` |

## Effetti collaterali

Non documentato: il testo originale di questa sezione non è sopravvissuto (vedi «Provenienza»).

## Errori

Non documentato: il testo originale di questa sezione non è sopravvissuto (vedi «Provenienza»).

## Non fa

Non documentato: il testo originale di questa sezione non è sopravvissuto (vedi «Provenienza»).

## Provenienza

Il file era citato dal `@contract` della classe ma non esisteva più in `docs/contracts/` (README: spostato in
`archive/docs-legacy/contracts/` per il tetto di 100 file e poi perso). Ricostruito il 2026-12-26 da:
- `docs/digests/overflow-history.md`, sezione `contracts/get-year-options-action.md`: copia del testo originale, troncata dal
  force-cap (le parti mancanti sono segnate);
- i test che portano i group `->group('<ID>')` delle invarianti (`ContractInvariantsAreProvenTest`).

Il testo completo si recupera dalla storia Git del repository del modulo (`module_xot_fila5`); quando torna, sostituisce
questa ricostruzione mantenendo gli ID.
