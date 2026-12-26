---
title: "Contratto — BuildLanguageUrlAction"
type: contract
action: "Modules\\Xot\\Actions\\Route\\BuildLanguageUrlAction"
module: Xot
status: active
created: 2026-12-26
updated: 2026-12-26
qmd: "contratto BuildLanguageUrlAction invarianti group pest ricostruito"
---

# BuildLanguageUrlAction

Contratto di comportamento (regola: `Modules/Xot/docs/rules/action-behavioral-contract.md`). Sorgente: `app/Actions/Route/BuildLanguageUrlAction.php`.

Dovrebbe costruire l'URL di cambio lingua. Nel codice restituisce sempre un placeholder. Codice: `app/Actions/Route/BuildLanguageUrlAction.php`.

Ricostruito il 2026-12-26: vedi «Provenienza» in fondo.

## Input

- Nessuno.

## Output

- `string`: sempre `'?'`.

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| ROUTE-LANGURL-INV-1 | Il risultato è sempre `'?'`. Il test lo prova con: «executes the converted route use cases through the container». | `ROUTE-LANGURL-INV-1` |

## Effetti collaterali

Non documentato: il testo originale di questa sezione non è sopravvissuto (vedi «Provenienza»).

## Errori

Non documentato: il testo originale di questa sezione non è sopravvissuto (vedi «Provenienza»).

## Non fa

Non documentato: il testo originale di questa sezione non è sopravvissuto (vedi «Provenienza»).

## Provenienza

Il file era citato dal `@contract` della classe ma non esisteva più in `docs/contracts/` (README: spostato in
`archive/docs-legacy/contracts/` per il tetto di 100 file e poi perso). Ricostruito il 2026-12-26 da:
- `docs/digests/overflow-history.md`, sezione `contracts/build-language-url-action.md`: copia del testo originale, troncata dal
  force-cap (le parti mancanti sono segnate);
- i test che portano i group `->group('<ID>')` delle invarianti (`ContractInvariantsAreProvenTest`).

Il testo completo si recupera dalla storia Git del repository del modulo (`module_xot_fila5`); quando torna, sostituisce
questa ricostruzione mantenendo gli ID.
