---
title: "Contratto — ModelHasColumnAction"
type: contract
action: "Modules\\Xot\\Actions\\Model\\ModelHasColumnAction"
module: Xot
status: active
created: 2026-12-26
updated: 2026-12-26
qmd: "contratto ModelHasColumnAction invarianti group pest ricostruito"
---

# ModelHasColumnAction

Contratto di comportamento (regola: `Modules/Xot/docs/rules/action-behavioral-contract.md`). Sorgente: `app/Actions/Model/ModelHasColumnAction.php`.

Dice se la tabella di un modello ha una colonna, con cache statica per processo. Codice: `app/Actions/Model/ModelHasColumnAction.php`.

Ricostruito il 2026-12-26: vedi «Provenienza» in fondo.

## Input

- `Model|string|null $model`: istanza, FQCN o `null`.
- `string $column`: nome colonna.

## Output

- `bool`.

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| MODEL-HAS-COLUMN-INV-1 | `null` o un valore che non è un `Model` (anche per FQCN non Eloquent) danno `false`, senza eccezione. Prova: `execute()`. Il test lo prova con: «a missing model or a non model class means no column, not an exception». | `MODEL-HAS-COLUMN-INV-1` |
| MODEL-HAS-COLUMN-INV-2 | La chiave di cache è `connessione.tabella.colonna`; il risultato è memorizzato alla prima lettura e riusato per tutta la vita del processo. Prova: `execute()`. | — (non dimostrato) |
| MODEL-HAS-COLUMN-INV-3 | Con una stringa FQCN | — (non dimostrato) |

## Effetti collaterali

Non documentato: il testo originale di questa sezione non è sopravvissuto (vedi «Provenienza»).

## Errori

Non documentato: il testo originale di questa sezione non è sopravvissuto (vedi «Provenienza»).

## Non fa

Non documentato: il testo originale di questa sezione non è sopravvissuto (vedi «Provenienza»).

## Provenienza

Il file era citato dal `@contract` della classe ma non esisteva più in `docs/contracts/` (README: spostato in
`archive/docs-legacy/contracts/` per il tetto di 100 file e poi perso). Ricostruito il 2026-12-26 da:
- `docs/digests/overflow-history.md`, sezione `contracts/model-has-column-action.md`: copia del testo originale, troncata dal
  force-cap (le parti mancanti sono segnate);
- i test che portano i group `->group('<ID>')` delle invarianti (`ContractInvariantsAreProvenTest`).

Il testo completo si recupera dalla storia Git del repository del modulo (`module_xot_fila5`); quando torna, sostituisce
questa ricostruzione mantenendo gli ID.
