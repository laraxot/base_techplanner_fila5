---
title: "Contratto — GetProductsArrayDummyAction"
type: contract
action: "Modules\\Xot\\Actions\\Dummy\\GetProductsArrayDummyAction"
module: Xot
status: active
created: 2026-12-26
updated: 2026-12-26
qmd: "contratto GetProductsArrayDummyAction invarianti group pest ricostruito"
---

# GetProductsArrayDummyAction

Contratto di comportamento (regola: `Modules/Xot/docs/rules/action-behavioral-contract.md`). Sorgente: `app/Actions/Dummy/GetProductsArrayDummyAction.php`.

Scarica prodotti di prova da `dummyjson.com` e ne tiene otto campi. Codice: `app/Actions/Dummy/GetProductsArrayDummyAction.php` (classe a riga 17, `execute()` a riga 25).

Ricostruito il 2026-12-26: vedi «Provenienza» in fondo.

## Input

- Nessuno.

## Output

- `array<int, array<string, mixed>>`: prodotti con id, title, description, price, rating, brand, category, thumbnail.

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| DUMMY-PRODUCTS-INV-1 | Chiama `GET https://dummyjson.com/products`. | — (non dimostrato) |
| DUMMY-PRODUCTS-INV-2 | La risposta deve contenere `products` come array, altrimenti asserzione. | — (non dimostrato) |
| DUMMY-PRODUCTS-INV-3 | Ogni elemento non array diventa `[]`, non è scartato. Il test lo prova con: «returns empty item when product entry is not an array». | `DUMMY-PRODUCTS-INV-3` |

## Effetti collaterali

Non documentato: il testo originale di questa sezione non è sopravvissuto (vedi «Provenienza»).

## Errori

Non documentato: il testo originale di questa sezione non è sopravvissuto (vedi «Provenienza»).

## Non fa

Non documentato: il testo originale di questa sezione non è sopravvissuto (vedi «Provenienza»).

## Provenienza

Il file era citato dal `@contract` della classe ma non esisteva più in `docs/contracts/` (README: spostato in
`archive/docs-legacy/contracts/` per il tetto di 100 file e poi perso). Ricostruito il 2026-12-26 da:
- `docs/digests/overflow-history.md`, sezione `contracts/get-products-array-dummy-action.md`: copia del testo originale, troncata dal
  force-cap (le parti mancanti sono segnate);
- i test che portano i group `->group('<ID>')` delle invarianti (`ContractInvariantsAreProvenTest`).

Il testo completo si recupera dalla storia Git del repository del modulo (`module_xot_fila5`); quando torna, sostituisce
questa ricostruzione mantenendo gli ID.
