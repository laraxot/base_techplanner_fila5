---
title: "Contratto — SetThemeAction"
type: contract
action: "Modules\\Xot\\Actions\\Theme\\SetThemeAction"
module: Xot
status: active
created: 2026-12-26
updated: 2026-12-26
qmd: "contratto SetThemeAction invarianti group pest ricostruito"
---

# SetThemeAction

Contratto di comportamento (regola: `Modules/Xot/docs/rules/action-behavioral-contract.md`). Sorgente: `app/Actions/Theme/SetThemeAction.php`.

Imposta il tema attivo in memoria, cambiando `config('theme.active')`. Codice: `app/Actions/Theme/SetThemeAction.php`.

Ricostruito il 2026-12-26: vedi «Provenienza» in fondo.

## Input

- `string $theme`: nome del tema da attivare.

## Output

- `void`.

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| THEME-SET-INV-1 | Dopo la chiamata `config('theme.active')` vale `$theme`, quindi `GetThemeAction` restituisce `$theme`. Il test lo prova con: «sets and gets theme». | `THEME-SET-INV-1` |
| THEME-SET-INV-2 | Il valore vive solo nella config del processo corrente. | — (non dimostrato) |

## Effetti collaterali

Non documentato: il testo originale di questa sezione non è sopravvissuto (vedi «Provenienza»).

## Errori

Non documentato: il testo originale di questa sezione non è sopravvissuto (vedi «Provenienza»).

## Non fa

Non documentato: il testo originale di questa sezione non è sopravvissuto (vedi «Provenienza»).

## Provenienza

Il file era citato dal `@contract` della classe ma non esisteva più in `docs/contracts/` (README: spostato in
`archive/docs-legacy/contracts/` per il tetto di 100 file e poi perso). Ricostruito il 2026-12-26 da:
- `docs/digests/overflow-history.md`, sezione `contracts/set-theme-action.md`: copia del testo originale, troncata dal
  force-cap (le parti mancanti sono segnate);
- i test che portano i group `->group('<ID>')` delle invarianti (`ContractInvariantsAreProvenTest`).

Il testo completo si recupera dalla storia Git del repository del modulo (`module_xot_fila5`); quando torna, sostituisce
questa ricostruzione mantenendo gli ID.
