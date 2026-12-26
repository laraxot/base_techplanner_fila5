---
title: "Contratto — GetCurrentRouteControllerNameAction"
type: contract
action: "Modules\\Xot\\Actions\\Route\\GetCurrentRouteControllerNameAction"
module: Xot
status: active
created: 2026-12-26
updated: 2026-12-26
qmd: "contratto GetCurrentRouteControllerNameAction invarianti group pest ricostruito"
---

# GetCurrentRouteControllerNameAction

Contratto di comportamento (regola: `Modules/Xot/docs/rules/action-behavioral-contract.md`). Sorgente: `app/Actions/Route/GetCurrentRouteControllerNameAction.php`.

Scopo, dall'indice [README](README.md): Restituisce il nome del controller della route corrente, senza namespace fino a `Http\Controllers\` e senza suffisso `Controller`.

Ricostruito il 2026-12-26: vedi «Provenienza» in fondo.

## Input

Firma: `execute(): string`. Descrizione originale non disponibile.

## Output

Firma: `execute(): string`. Descrizione originale non disponibile.

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| ROUTE-CUR-CTRL-INV-1 | Regola originale non disponibile; la asserisce il test che porta il group: «derives module, controller, action and view from the current controller route» (`tests/Unit/Actions/Route/CurrentRouteActionsTest.php`); «drops the Module and Item namespaces from the view name» (`tests/Unit/Actions/Route/CurrentRouteActionsTest.php`). | `ROUTE-CUR-CTRL-INV-1` |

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
