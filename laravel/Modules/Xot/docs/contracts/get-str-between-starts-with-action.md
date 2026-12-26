---
title: "Contratto — GetStrBetweenStartsWithAction"
type: contract
action: "Modules\\Xot\\Actions\\String\\GetStrBetweenStartsWithAction"
module: Xot
status: active
created: 2026-12-26
updated: 2026-12-26
qmd: "contratto GetStrBetweenStartsWithAction invarianti group pest ricostruito"
---

# GetStrBetweenStartsWithAction

Contratto di comportamento (regola: `Modules/Xot/docs/rules/action-behavioral-contract.md`). Sorgente: `app/Actions/String/GetStrBetweenStartsWithAction.php`.

Estrae da `$body` il blocco che inizia alla prima occorrenza di `$start` e si chiude quando il numero di `$open` eguaglia quello di `$close`. Codice: `app/Actions/String/GetStrBetweenStartsWithAction.php`.

Ricostruito il 2026-12-26: vedi «Provenienza» in fondo.

## Input

- `string $body`: testo sorgente.
- `string $start`: marcatore iniziale (prima occorrenza).
- `string $open`, `string $close`: delimitatori da bilanciare.

## Output

- `string`: sottostringa da `$start` alla prima lunghezza in cui i conteggi di `$open` e `$close` coincidono.

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| STR-BETWEEN-INV-1 | Se `$start` non compare in `$body` lancia `\Exception`. Il test lo prova con: «throws exception when start marker is missing». | `STR-BETWEEN-INV-1` |

## Effetti collaterali

Non documentato: il testo originale di questa sezione non è sopravvissuto (vedi «Provenienza»).

## Errori

Non documentato: il testo originale di questa sezione non è sopravvissuto (vedi «Provenienza»).

## Non fa

Non documentato: il testo originale di questa sezione non è sopravvissuto (vedi «Provenienza»).

## Provenienza

Il file era citato dal `@contract` della classe ma non esisteva più in `docs/contracts/` (README: spostato in
`archive/docs-legacy/contracts/` per il tetto di 100 file e poi perso). Ricostruito il 2026-12-26 da:
- `docs/digests/overflow-history.md`, sezione `contracts/get-str-between-starts-with-action.md`: copia del testo originale, troncata dal
  force-cap (le parti mancanti sono segnate);
- i test che portano i group `->group('<ID>')` delle invarianti (`ContractInvariantsAreProvenTest`).

Il testo completo si recupera dalla storia Git del repository del modulo (`module_xot_fila5`); quando torna, sostituisce
questa ricostruzione mantenendo gli ID.
