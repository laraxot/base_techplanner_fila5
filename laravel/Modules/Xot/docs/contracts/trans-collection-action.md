---
title: "Contratto — TransCollectionAction"
type: contract
action: "Modules\\Xot\\Actions\\Collection\\TransCollectionAction"
module: Xot
status: active
created: 2026-12-26
updated: 2026-12-26
qmd: "contratto TransCollectionAction invarianti group pest ricostruito"
---

# TransCollectionAction

Contratto di comportamento (regola: `Modules/Xot/docs/rules/action-behavioral-contract.md`). Sorgente: `app/Actions/Collection/TransCollectionAction.php`.

Traduce ogni elemento di una collezione tramite una chiave di traduzione, con fallback che sostituisce i punti con underscore.
Codice: `app/Actions/Collection/TransCollectionAction.php:26-75`.

Ricostruito il 2026-12-26: vedi «Provenienza» in fondo.

## Input

- `Collection $collection`: elementi da tradurre.
- `?string $transKey`: prefisso di traduzione; se `null` non si traduce.

## Output

`Collection` di stringhe, stessa cardinalità dell'input.

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| TRANS-COLL-INV-1 | con `transKey` nullo ogni elemento viene solo convertito in stringa con `SafeStringCastAction`, senza traduzione (righe 28-30). Il test lo prova con: «returns original items if transKey is null». | `TRANS-COLL-INV-1` |
| TRANS-COLL-INV-2 | con `transKey` prova `{transKey}.{item}`; se non esiste una stringa, prova `{transKey}.{item con . → _}`; se nessuna de Il test lo prova con: «translates collection items correctly»; «returns original item if translation not found». | `TRANS-COLL-INV-2` |

## Effetti collaterali

Non documentato: il testo originale di questa sezione non è sopravvissuto (vedi «Provenienza»).

## Errori

Non documentato: il testo originale di questa sezione non è sopravvissuto (vedi «Provenienza»).

## Non fa

Non documentato: il testo originale di questa sezione non è sopravvissuto (vedi «Provenienza»).

## Provenienza

Il file era citato dal `@contract` della classe ma non esisteva più in `docs/contracts/` (README: spostato in
`archive/docs-legacy/contracts/` per il tetto di 100 file e poi perso). Ricostruito il 2026-12-26 da:
- `docs/digests/overflow-history.md`, sezione `contracts/trans-collection-action.md`: copia del testo originale, troncata dal
  force-cap (le parti mancanti sono segnate);
- i test che portano i group `->group('<ID>')` delle invarianti (`ContractInvariantsAreProvenTest`).

Il testo completo si recupera dalla storia Git del repository del modulo (`module_xot_fila5`); quando torna, sostituisce
questa ricostruzione mantenendo gli ID.
