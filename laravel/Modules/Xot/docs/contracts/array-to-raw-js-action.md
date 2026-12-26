---
title: "Contratto — ArrayToRawJsAction"
type: contract
action: "Modules\\Xot\\Actions\\Arr\\ArrayToRawJsAction"
module: Xot
status: active
created: 2026-12-26
updated: 2026-12-26
qmd: "contratto ArrayToRawJsAction invarianti group pest ricostruito"
---

# ArrayToRawJsAction

Contratto di comportamento (regola: `Modules/Xot/docs/rules/action-behavioral-contract.md`). Sorgente: `app/Actions/Arr/ArrayToRawJsAction.php`.

Converte un array PHP in un letterale JavaScript (oggetto) incapsulato in `RawJs`, pronto per attributi HTML tipo `x-data="..."`. Codice: `app/Actions/Arr/ArrayToRawJsAction.php:29-66`.

Ricostruito il 2026-12-26: vedi «Provenienza» in fondo.

## Input

- `array<int|string, mixed> $array`: array associativo, anche annidato (`execute`, riga 29).

## Output

- `RawJs`: `RawJs::make('{...}')` con le coppie `chiave: valore` separate da `, ` (riga 43).

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| ARR-RAWJS-INV-1 | Le chiavi che non sono identificatori (`^[a-zA-Z_][a-zA-Z0-9_]*$`) sono emesse tra apici singoli, con l'apice escapato. | — (non dimostrato) |
| ARR-RAWJS-INV-2 | Un valore … (riga troncata nel digest) Il test lo prova con: «converts mixed PHP arrays to RawJs correctly». | `ARR-RAWJS-INV-2` |
| ARR-RAWJS-INV-4 | Regola originale non disponibile; la asserisce il test che porta il group: «converts mixed PHP arrays to RawJs correctly» (`tests/Unit/Actions/Arr/ArrayToRawJsActionTest.php`). | `ARR-RAWJS-INV-4` |

## Effetti collaterali

Non documentato: il testo originale di questa sezione non è sopravvissuto (vedi «Provenienza»).

## Errori

Non documentato: il testo originale di questa sezione non è sopravvissuto (vedi «Provenienza»).

## Non fa

Non documentato: il testo originale di questa sezione non è sopravvissuto (vedi «Provenienza»).

## Provenienza

Il file era citato dal `@contract` della classe ma non esisteva più in `docs/contracts/` (README: spostato in
`archive/docs-legacy/contracts/` per il tetto di 100 file e poi perso). Ricostruito il 2026-12-26 da:
- `docs/digests/overflow-history.md`, sezione `contracts/array-to-raw-js-action.md`: copia del testo originale, troncata dal
  force-cap (le parti mancanti sono segnate);
- i test che portano i group `->group('<ID>')` delle invarianti (`ContractInvariantsAreProvenTest`).

Il testo completo si recupera dalla storia Git del repository del modulo (`module_xot_fila5`); quando torna, sostituisce
questa ricostruzione mantenendo gli ID.
