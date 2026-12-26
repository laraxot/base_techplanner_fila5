---
title: "Contratto — IsValidUrlAction"
type: contract
action: "Modules\\Xot\\Actions\\Url\\IsValidUrlAction"
module: Xot
status: active
created: 2026-12-26
updated: 2026-12-26
qmd: "contratto IsValidUrlAction invarianti group pest ricostruito"
---

# IsValidUrlAction

Contratto di comportamento (regola: `Modules/Xot/docs/rules/action-behavioral-contract.md`). Sorgente: `app/Actions/Url/IsValidUrlAction.php`.

Verifica sintatticamente una stringa come URL con `filter_var`.
Codice: `app/Actions/Url/IsValidUrlAction.php:12-20`.

Ricostruito il 2026-12-26: vedi «Provenienza» in fondo.

## Input

- `string $url`.

## Output

`bool`: `true` se `filter_var(..., FILTER_VALIDATE_URL)` non è `false`.

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| URL-VALID-INV-1 | il risultato è `true` solo quando `filter_var` accetta la stringa; nessuna normalizzazione (riga 18). Il test lo prova con: «validates correct urls»; «invalidates incorrect urls». | `URL-VALID-INV-1` |

## Effetti collaterali

Non documentato: il testo originale di questa sezione non è sopravvissuto (vedi «Provenienza»).

## Errori

Non documentato: il testo originale di questa sezione non è sopravvissuto (vedi «Provenienza»).

## Non fa

Non documentato: il testo originale di questa sezione non è sopravvissuto (vedi «Provenienza»).

## Provenienza

Il file era citato dal `@contract` della classe ma non esisteva più in `docs/contracts/` (README: spostato in
`archive/docs-legacy/contracts/` per il tetto di 100 file e poi perso). Ricostruito il 2026-12-26 da:
- `docs/digests/overflow-history.md`, sezione `contracts/is-valid-url-action.md`: copia del testo originale, troncata dal
  force-cap (le parti mancanti sono segnate);
- i test che portano i group `->group('<ID>')` delle invarianti (`ContractInvariantsAreProvenTest`).

Il testo completo si recupera dalla storia Git del repository del modulo (`module_xot_fila5`); quando torna, sostituisce
questa ricostruzione mantenendo gli ID.
