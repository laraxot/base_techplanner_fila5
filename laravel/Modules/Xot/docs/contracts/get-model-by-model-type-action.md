---
title: "Contratto — GetModelByModelTypeAction"
type: contract
action: "Modules\\Xot\\Actions\\GetModelByModelTypeAction"
module: Xot
status: active
created: 2026-12-26
updated: 2026-12-26
qmd: "contratto GetModelByModelTypeAction invarianti group pest ricostruito"
---

# GetModelByModelTypeAction

Contratto di comportamento (regola: `Modules/Xot/docs/rules/action-behavioral-contract.md`). Sorgente: `app/Actions/GetModelByModelTypeAction.php`.

Scopo, dall'indice [README](README.md): Restituisce un modello dal suo tipo morph e, se dato, dal suo id.

Ricostruito il 2026-12-26: vedi «Provenienza» in fondo.

## Input

Firma: `execute(string $model_type, ?string $model_id): Model`. Descrizione originale non disponibile.

## Output

Firma: `execute(string $model_type, ?string $model_id): Model`. Descrizione originale non disponibile.

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| GET-MODEL-BY-TYPE-INV-2 | Regola originale non disponibile; la asserisce il test che porta il group: «instantiates model by type when id is null» (`tests/Unit/Actions/GetModelActionsTest.php`); «loads model by id when record exists» (`tests/Unit/Actions/GetModelActionsTest.php`). | `GET-MODEL-BY-TYPE-INV-2` |

## Effetti collaterali

Non documentato: il testo originale di questa sezione non è sopravvissuto (vedi «Provenienza»).

## Errori

Non documentato: il testo originale di questa sezione non è sopravvissuto (vedi «Provenienza»).

## Non fa

Non documentato: il testo originale di questa sezione non è sopravvissuto (vedi «Provenienza»).

## Provenienza

Il file era citato dal `@contract` della classe ma non esisteva più in `docs/contracts/` (README: spostato in
`archive/docs-legacy/contracts/` per il tetto di 100 file e poi perso). Ricostruito il 2026-12-26 da:
- nessuna copia nel digest `docs/digests/overflow-history.md`: Input e Output sono la firma del codice, lo Scopo è la riga dell'indice README;
- i test che portano i group `->group('<ID>')` delle invarianti (`ContractInvariantsAreProvenTest`).

Il testo completo si recupera dalla storia Git del repository del modulo (`module_xot_fila5`); quando torna, sostituisce
questa ricostruzione mantenendo gli ID.
