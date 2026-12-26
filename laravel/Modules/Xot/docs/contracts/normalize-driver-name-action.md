---
title: "Contratto — NormalizeDriverNameAction"
type: contract
action: "Modules\\Xot\\Actions\\String\\NormalizeDriverNameAction"
module: Xot
status: active
created: 2026-12-26
updated: 2026-12-26
qmd: "contratto NormalizeDriverNameAction invarianti group pest ricostruito"
---

# NormalizeDriverNameAction

Contratto di comportamento (regola: `Modules/Xot/docs/rules/action-behavioral-contract.md`). Sorgente: `app/Actions/String/NormalizeDriverNameAction.php`.

Riduce il nome di un driver a soli caratteri `[a-z0-9]` in minuscolo. Codice: `app/Actions/String/NormalizeDriverNameAction.php`.

Ricostruito il 2026-12-26: vedi «Provenienza» in fondo.

## Input

- `string $driver`: nome grezzo del driver (es. `360dialog`, `Mail-Gun`).

## Output

- `string`: solo caratteri `a-z` e `0-9`, in minuscolo.

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| STR-DRIVER-INV-1 | Il risultato contiene solo caratteri `[a-z0-9]`. Il test lo prova con: «normalizes driver names correctly». | `STR-DRIVER-INV-1` |
| STR-DRIVER-INV-2 | Il risultato è sempre in minuscolo. Il test lo prova con: «normalizes driver names correctly». | `STR-DRIVER-INV-2` |

## Effetti collaterali

Non documentato: il testo originale di questa sezione non è sopravvissuto (vedi «Provenienza»).

## Errori

Non documentato: il testo originale di questa sezione non è sopravvissuto (vedi «Provenienza»).

## Non fa

Non documentato: il testo originale di questa sezione non è sopravvissuto (vedi «Provenienza»).

## Provenienza

Il file era citato dal `@contract` della classe ma non esisteva più in `docs/contracts/` (README: spostato in
`archive/docs-legacy/contracts/` per il tetto di 100 file e poi perso). Ricostruito il 2026-12-26 da:
- `docs/digests/overflow-history.md`, sezione `contracts/normalize-driver-name-action.md`: copia del testo originale, troncata dal
  force-cap (le parti mancanti sono segnate);
- i test che portano i group `->group('<ID>')` delle invarianti (`ContractInvariantsAreProvenTest`).

Il testo completo si recupera dalla storia Git del repository del modulo (`module_xot_fila5`); quando torna, sostituisce
questa ricostruzione mantenendo gli ID.
