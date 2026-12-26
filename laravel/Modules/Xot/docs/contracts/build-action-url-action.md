---
title: "Contratto — BuildActionUrlAction"
type: contract
action: "Modules\\Xot\\Actions\\Route\\BuildActionUrlAction"
module: Xot
status: active
created: 2026-12-26
updated: 2026-12-26
qmd: "contratto BuildActionUrlAction invarianti group pest ricostruito"
---

# BuildActionUrlAction

Contratto di comportamento (regola: `Modules/Xot/docs/rules/action-behavioral-contract.md`). Sorgente: `app/Actions/Route/BuildActionUrlAction.php`.

Costruisce l'URL di un'azione sulla route corrente, sostituendo l'ultimo segmento del nome route con l'azione richiesta. Codice: `app/Actions/Route/BuildActionUrlAction.php`.

Ricostruito il 2026-12-26: vedi «Provenienza» in fondo.

## Input

- `array $params`: `act` (default `show`), `query` (array, default `[]`), `row` (parametro posizionale opzionale).

## Output

- `string`: URL generato, oppure `'#'.<azione>` / `'#'.<route target>` come segnaposto.

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| ROUTE-ACTURL-INV-1 | Senza route corrente con nome restituisce `'#'.$action`. Il test lo prova con: «returns an anchor on the action when the current route has no name»; «action URLs fall back to an explicit fragment outside a route». | `ROUTE-ACTURL-INV-1` |
| ROUTE-ACTURL-INV-2 | Se la route di destinazione non è registrata restituisce `'#'.<target>`. … (riga troncata nel digest) Il test lo prova con: «returns a marked anchor when the action route does not exist». | `ROUTE-ACTURL-INV-2` |

## Effetti collaterali

Non documentato: il testo originale di questa sezione non è sopravvissuto (vedi «Provenienza»).

## Errori

Non documentato: il testo originale di questa sezione non è sopravvissuto (vedi «Provenienza»).

## Non fa

Non documentato: il testo originale di questa sezione non è sopravvissuto (vedi «Provenienza»).

## Provenienza

Il file era citato dal `@contract` della classe ma non esisteva più in `docs/contracts/` (README: spostato in
`archive/docs-legacy/contracts/` per il tetto di 100 file e poi perso). Ricostruito il 2026-12-26 da:
- `docs/digests/overflow-history.md`, sezione `contracts/build-action-url-action.md`: copia del testo originale, troncata dal
  force-cap (le parti mancanti sono segnate);
- i test che portano i group `->group('<ID>')` delle invarianti (`ContractInvariantsAreProvenTest`).

Il testo completo si recupera dalla storia Git del repository del modulo (`module_xot_fila5`); quando torna, sostituisce
questa ricostruzione mantenendo gli ID.
