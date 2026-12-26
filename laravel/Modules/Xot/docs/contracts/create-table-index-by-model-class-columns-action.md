---
title: "Contratto — CreateTableIndexByModelClassColumnsAction"
type: contract
action: "Modules\\Xot\\Actions\\Query\\CreateTableIndexByModelClassColumnsAction"
module: Xot
status: active
created: 2026-12-26
updated: 2026-12-26
qmd: "contratto CreateTableIndexByModelClassColumnsAction invarianti group pest ricostruito"
---

# CreateTableIndexByModelClassColumnsAction

Contratto di comportamento (regola: `Modules/Xot/docs/rules/action-behavioral-contract.md`). Sorgente: `app/Actions/Query/CreateTableIndexByModelClassColumnsAction.php`.

Crea un indice su una tabella di modello, saltandolo se esiste già per nome. Codice: `app/Actions/Query/CreateTableIndexByModelClassColumnsAction.php` (classe a riga 20, `execute()` a riga 30).

Ricostruito il 2026-12-26: vedi «Provenienza» in fondo.

## Input

- `string $modelClass`: FQCN di un sottotipo di `Model`.
- `array<string> $columns`: colonne dell'indice.

## Output

- `bool`: `true` se l'indice è stato creato, `false` se esisteva già.

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| CREATE-INDEX-INV-1 | La classe deve essere un sottotipo di `Model`. Il test lo prova con: «throws exception for invalid model class». | `CREATE-INDEX-INV-1` |
| CREATE-INDEX-INV-2 | La tabella deve esistere sulla connessione del modello, altrimenti `RuntimeException`. Il test lo prova con: «throws exception for missing table». | `CREATE-INDEX-INV-2` |
| CREATE-INDEX-INV-3 | Ogni colonna deve esistere, altrim Il test lo prova con: «throws exception for missing column and creates no index». | `CREATE-INDEX-INV-3` |
| CREATE-INDEX-INV-4 | Regola originale non disponibile; la asserisce il test che porta il group: «creates table index correctly» (`tests/Unit/Actions/Query/CreateTableIndexByModelClassColumnsActionTest.php`). | `CREATE-INDEX-INV-4` |
| CREATE-INDEX-INV-5 | Regola originale non disponibile; la asserisce il test che porta il group: «creates table index correctly» (`tests/Unit/Actions/Query/CreateTableIndexByModelClassColumnsActionTest.php`). | `CREATE-INDEX-INV-5` |

## Effetti collaterali

Non documentato: il testo originale di questa sezione non è sopravvissuto (vedi «Provenienza»).

## Errori

Non documentato: il testo originale di questa sezione non è sopravvissuto (vedi «Provenienza»).

## Non fa

Non documentato: il testo originale di questa sezione non è sopravvissuto (vedi «Provenienza»).

## Provenienza

Il file era citato dal `@contract` della classe ma non esisteva più in `docs/contracts/` (README: spostato in
`archive/docs-legacy/contracts/` per il tetto di 100 file e poi perso). Ricostruito il 2026-12-26 da:
- `docs/digests/overflow-history.md`, sezione `contracts/create-table-index-by-model-class-columns-action.md`: copia del testo originale, troncata dal
  force-cap (le parti mancanti sono segnate);
- i test che portano i group `->group('<ID>')` delle invarianti (`ContractInvariantsAreProvenTest`).

Il testo completo si recupera dalla storia Git del repository del modulo (`module_xot_fila5`); quando torna, sostituisce
questa ricostruzione mantenendo gli ID.
