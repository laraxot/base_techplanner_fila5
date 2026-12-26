---
title: "Contratto — GetRouteMethodAction"
type: contract
action: "Modules\\Xot\\Actions\\Route\\GetRouteMethodAction"
module: Xot
status: active
created: 2026-12-26
updated: 2026-12-26
qmd: "contratto GetRouteMethodAction invarianti group pest ricostruito"
---

# GetRouteMethodAction

Contratto di comportamento (regola: `Modules/Xot/docs/rules/action-behavioral-contract.md`). Sorgente: `app/Actions/Route/GetRouteMethodAction.php`.

Restituisce i metodi HTTP per una definizione di route dinamica. Codice: `app/Actions/Route/GetRouteMethodAction.php`.

Ricostruito il 2026-12-26: vedi «Provenienza» in fondo.

## Input

- `array $v`: definizione; può contenere `method`.
- `?string $namespace`: non usato.

## Output

- `array<string>`: `Arr::wrap($v['method'])` se presente; altrimenti `['get', 'post']`.

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| ROUTE-METHOD-INV-1 | Con `method` impostato restituisce quel valore in array. | — (non dimostrato) |
| ROUTE-METHOD-INV-2 | Senza `method` restituisce `['get', 'post']`. Il test lo prova con: «GetRouteMethodAction torna al default get+post se method non e specificato». | `ROUTE-METHOD-INV-2` |

## Effetti collaterali

Non documentato: il testo originale di questa sezione non è sopravvissuto (vedi «Provenienza»).

## Errori

Non documentato: il testo originale di questa sezione non è sopravvissuto (vedi «Provenienza»).

## Non fa

Non documentato: il testo originale di questa sezione non è sopravvissuto (vedi «Provenienza»).

## Provenienza

Il file era citato dal `@contract` della classe ma non esisteva più in `docs/contracts/` (README: spostato in
`archive/docs-legacy/contracts/` per il tetto di 100 file e poi perso). Ricostruito il 2026-12-26 da:
- `docs/digests/overflow-history.md`, sezione `contracts/get-route-method-action.md`: copia del testo originale, troncata dal
  force-cap (le parti mancanti sono segnate);
- i test che portano i group `->group('<ID>')` delle invarianti (`ContractInvariantsAreProvenTest`).

Il testo completo si recupera dalla storia Git del repository del modulo (`module_xot_fila5`); quando torna, sostituisce
questa ricostruzione mantenendo gli ID.
