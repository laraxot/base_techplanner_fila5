---
title: "Contratto — CountAction"
type: contract
action: "Modules\\Xot\\Actions\\ModelClass\\CountAction"
module: Xot
status: active
created: 2026-12-26
updated: 2026-12-26
qmd: "contratto CountAction invarianti group pest ricostruito"
---

# CountAction

Contratto di comportamento (regola: `Modules/Xot/docs/rules/action-behavioral-contract.md`). Sorgente: `app/Actions/ModelClass/CountAction.php`.

Restituisce il numero di record di un modello dal contatore memorizzato in `InformationSchemaTable`. Codice: `app/Actions/ModelClass/CountAction.php`.

Ricostruito il 2026-12-26: vedi «Provenienza» in fondo.

## Input

- `string $modelClass`: FQCN del modello.

## Output

- `int`: valore di `table_rows` memorizzato.

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| MODEL-COUNT-INV-1 | Se `table_rows` è valorizzato, il risultato è quel valore, anche se non riflette lo stato attuale della tabella. | `MODEL-COUNT-INV-1` |
| MODEL-COUNT-INV-2 | Se `table_rows` è null, il valore viene calcolato con `count()` e salvato. | — (non dimostrato) |

## Effetti collaterali

Non documentato: il testo originale di questa sezione non è sopravvissuto (vedi «Provenienza»).

## Errori

Non documentato: il testo originale di questa sezione non è sopravvissuto (vedi «Provenienza»).

## Non fa

Non documentato: il testo originale di questa sezione non è sopravvissuto (vedi «Provenienza»).

## Provenienza

Il file era citato dal `@contract` della classe ma non esisteva più in `docs/contracts/` (README: spostato in
`archive/docs-legacy/contracts/` per il tetto di 100 file e poi perso). Ricostruito il 2026-12-26 da:
- `docs/digests/overflow-history.md`, sezione `contracts/count-action.md`: copia del testo originale, troncata dal
  force-cap (le parti mancanti sono segnate);
- i test che portano i group `->group('<ID>')` delle invarianti (`ContractInvariantsAreProvenTest`).

Il testo completo si recupera dalla storia Git del repository del modulo (`module_xot_fila5`); quando torna, sostituisce
questa ricostruzione mantenendo gli ID.
