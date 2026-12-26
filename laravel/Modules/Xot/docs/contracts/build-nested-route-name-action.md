---
title: "Contratto — BuildNestedRouteNameAction"
type: contract
action: "Modules\\Xot\\Actions\\Route\\BuildNestedRouteNameAction"
module: Xot
status: active
created: 2026-12-26
updated: 2026-12-26
qmd: "contratto BuildNestedRouteNameAction invarianti group pest ricostruito"
---

# BuildNestedRouteNameAction

Contratto di comportamento (regola: `Modules/Xot/docs/rules/action-behavioral-contract.md`). Sorgente: `app/Actions/Route/BuildNestedRouteNameAction.php`.

Costruisce il nome di una route annidata: `[admin.]container0...containerN.azione`. Codice: `app/Actions/Route/BuildNestedRouteNameAction.php`.

Ricostruito il 2026-12-26: vedi «Provenienza» in fondo.

## Input

- `array $params`: `n` (profondità, numerica, default 0), `act` (default `show`), e i dati letti dalla funzione globale `inAdmin($params)`.

## Output

- `string`: nome route con segmenti separati da `.`.

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| ROUTE-NESTED-INV-1 | Con `n = 0` i container sono `container0`. | — (non dimostrato) |
| ROUTE-NESTED-INV-2 | In admin il primo segmento è `admin`. Il test lo prova con: «executes the converted route use cases through the container». | `ROUTE-NESTED-INV-2` |
| ROUTE-NESTED-INV-3 | Il nome termina sempre con l'azione. … (riga troncata nel digest) | — (non dimostrato) |

## Effetti collaterali

Non documentato: il testo originale di questa sezione non è sopravvissuto (vedi «Provenienza»).

## Errori

Non documentato: il testo originale di questa sezione non è sopravvissuto (vedi «Provenienza»).

## Non fa

Non documentato: il testo originale di questa sezione non è sopravvissuto (vedi «Provenienza»).

## Provenienza

Il file era citato dal `@contract` della classe ma non esisteva più in `docs/contracts/` (README: spostato in
`archive/docs-legacy/contracts/` per il tetto di 100 file e poi perso). Ricostruito il 2026-12-26 da:
- `docs/digests/overflow-history.md`, sezione `contracts/build-nested-route-name-action.md`: copia del testo originale, troncata dal
  force-cap (le parti mancanti sono segnate);
- i test che portano i group `->group('<ID>')` delle invarianti (`ContractInvariantsAreProvenTest`).

Il testo completo si recupera dalla storia Git del repository del modulo (`module_xot_fila5`); quando torna, sostituisce
questa ricostruzione mantenendo gli ID.
