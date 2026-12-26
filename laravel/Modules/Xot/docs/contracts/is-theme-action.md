---
title: "Contratto — IsThemeAction"
type: contract
action: "Modules\\Xot\\Actions\\Theme\\IsThemeAction"
module: Xot
status: active
created: 2026-12-26
updated: 2026-12-26
qmd: "contratto IsThemeAction invarianti group pest ricostruito"
---

# IsThemeAction

Contratto di comportamento (regola: `Modules/Xot/docs/rules/action-behavioral-contract.md`). Sorgente: `app/Actions/Theme/IsThemeAction.php`.

Dice se il tema passato è quello attivo. Codice: `app/Actions/Theme/IsThemeAction.php`.

Ricostruito il 2026-12-26: vedi «Provenienza» in fondo.

## Input

- `string $theme`: nome del tema da confrontare.

## Output

- `bool`: `true` se `$theme` è identico (confronto stretto `===`, case-sensitive) al tema restituito da `GetThemeAction`.

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| THEME-IS-INV-1 | Il risultato è `true` se e solo se `$theme === GetThemeAction::execute()`. Il test lo prova con: «checks if theme is active». | `THEME-IS-INV-1` |
| THEME-IS-INV-2 | Se la config non contiene un tema valido, il confronto avviene con `'default'`. | — (non dimostrato) |

## Effetti collaterali

Non documentato: il testo originale di questa sezione non è sopravvissuto (vedi «Provenienza»).

## Errori

Non documentato: il testo originale di questa sezione non è sopravvissuto (vedi «Provenienza»).

## Non fa

Non documentato: il testo originale di questa sezione non è sopravvissuto (vedi «Provenienza»).

## Provenienza

Il file era citato dal `@contract` della classe ma non esisteva più in `docs/contracts/` (README: spostato in
`archive/docs-legacy/contracts/` per il tetto di 100 file e poi perso). Ricostruito il 2026-12-26 da:
- `docs/digests/overflow-history.md`, sezione `contracts/is-theme-action.md`: copia del testo originale, troncata dal
  force-cap (le parti mancanti sono segnate);
- i test che portano i group `->group('<ID>')` delle invarianti (`ContractInvariantsAreProvenTest`).

Il testo completo si recupera dalla storia Git del repository del modulo (`module_xot_fila5`); quando torna, sostituisce
questa ricostruzione mantenendo gli ID.
