---
title: "Contratto — CustomRelationAction"
type: contract
action: "Modules\\Xot\\Actions\\Model\\Update\\CustomRelationAction"
module: Xot
status: active
created: 2026-12-26
updated: 2026-12-26
qmd: "contratto CustomRelationAction invarianti group pest ricostruito"
---

# CustomRelationAction

Contratto di comportamento (regola: `Modules/Xot/docs/rules/action-behavioral-contract.md`). Sorgente: `app/Actions/Model/Update/CustomRelationAction.php`.

Aggiorna i campi delle righe di una relazione custom, senza associarle né scollegarle. Codice: `app/Actions/Model/Update/CustomRelationAction.php` (classe a riga 17, `execute()` a riga 23).

Ricostruito il 2026-12-26: vedi «Provenienza» in fondo.

## Input

- `Model $model`: il padre (non usato nel corpo).
- `RelationDTO $relationDTO`: `data` è una lista di array; ogni array deve contenere la chiave primaria del correlato.

## Output

- `void`.

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| UPDATE-CUSTOM-INV-1 | Ogni elemento è un array (`Assert::isArray`). | — (non dimostrato) |
| UPDATE-CUSTOM-INV-2 | Un elemento con chiave primaria viene passato a `UpdateAction` senza alcuna associazione. Il test lo prova con: «updates every row of the payload on the related model». | `UPDATE-CUSTOM-INV-2` |
| UPDATE-CUSTOM-INV-3 | Un elemento s | — (non dimostrato) |

## Effetti collaterali

Non documentato: il testo originale di questa sezione non è sopravvissuto (vedi «Provenienza»).

## Errori

Non documentato: il testo originale di questa sezione non è sopravvissuto (vedi «Provenienza»).

## Non fa

Non documentato: il testo originale di questa sezione non è sopravvissuto (vedi «Provenienza»).

## Provenienza

Il file era citato dal `@contract` della classe ma non esisteva più in `docs/contracts/` (README: spostato in
`archive/docs-legacy/contracts/` per il tetto di 100 file e poi perso). Ricostruito il 2026-12-26 da:
- `docs/digests/overflow-history.md`, sezione `contracts/custom-relation-action.md`: copia del testo originale, troncata dal
  force-cap (le parti mancanti sono segnate);
- i test che portano i group `->group('<ID>')` delle invarianti (`ContractInvariantsAreProvenTest`).

Il testo completo si recupera dalla storia Git del repository del modulo (`module_xot_fila5`); quando torna, sostituisce
questa ricostruzione mantenendo gli ID.
