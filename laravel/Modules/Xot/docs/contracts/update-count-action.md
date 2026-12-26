---
title: "Contratto — UpdateCountAction"
type: contract
action: "Modules\\Xot\\Actions\\ModelClass\\UpdateCountAction"
module: Xot
status: active
created: 2026-12-26
updated: 2026-12-26
qmd: "contratto UpdateCountAction invarianti group pest ricostruito"
---

# UpdateCountAction

Contratto di comportamento (regola: `Modules/Xot/docs/rules/action-behavioral-contract.md`). Sorgente: `app/Actions/ModelClass/UpdateCountAction.php`.

Scrive nel contatore `InformationSchemaTable` il numero di record indicato per un modello. Codice: `app/Actions/ModelClass/UpdateCountAction.php`.

Ricostruito il 2026-12-26: vedi «Provenienza» in fondo.

## Input

- `string $modelClass`: FQCN del modello.
- `int $total`: numero da memorizzare.

## Output

- `void`.

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| MODEL-UPCOUNT-INV-1 | Dopo la chiamata, `table_rows` del modello vale `$total`. | `MODEL-UPCOUNT-INV-1` |
| MODEL-UPCOUNT-INV-2 | Non conta i record: usa il valore passato. | `MODEL-UPCOUNT-INV-2` |

## Effetti collaterali

Non documentato: il testo originale di questa sezione non è sopravvissuto (vedi «Provenienza»).

## Errori

Non documentato: il testo originale di questa sezione non è sopravvissuto (vedi «Provenienza»).

## Non fa

Non documentato: il testo originale di questa sezione non è sopravvissuto (vedi «Provenienza»).

## Provenienza

Il file era citato dal `@contract` della classe ma non esisteva più in `docs/contracts/` (README: spostato in
`archive/docs-legacy/contracts/` per il tetto di 100 file e poi perso). Ricostruito il 2026-12-26 da:
- `docs/digests/overflow-history.md`, sezione `contracts/update-count-action.md`: copia del testo originale, troncata dal
  force-cap (le parti mancanti sono segnate);
- i test che portano i group `->group('<ID>')` delle invarianti (`ContractInvariantsAreProvenTest`).

Il testo completo si recupera dalla storia Git del repository del modulo (`module_xot_fila5`); quando torna, sostituisce
questa ricostruzione mantenendo gli ID.
