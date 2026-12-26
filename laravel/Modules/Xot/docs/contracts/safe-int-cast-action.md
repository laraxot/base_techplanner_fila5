---
title: "Contratto — SafeIntCastAction"
type: contract
action: "Modules\\Xot\\Actions\\Cast\\SafeIntCastAction"
module: Xot
status: active
created: 2026-12-26
updated: 2026-12-26
qmd: "contratto SafeIntCastAction invarianti group pest ricostruito"
---

# SafeIntCastAction

Contratto di comportamento (regola: `Modules/Xot/docs/rules/action-behavioral-contract.md`). Sorgente: `app/Actions/Cast/SafeIntCastAction.php`.

Converte un valore `mixed` in `int` con default. Codice: `app/Actions/Cast/SafeIntCastAction.php`.

Ricostruito il 2026-12-26: vedi «Provenienza» in fondo.

## Input

- `mixed $value`, `?int $default = 0`.

## Output

- `int`. Regole: int invariato; float finito → troncamento; non finito → default; null → default; stringa → `parseStringToInt`; bool → `1`/`0`; array con un solo elemento → ricorsione; oggetto con `__toString` → parse; altro → default.
- `parseStringToInt`: rimuove `,`, spazi e `.`; se numerico converte; altrimenti prende le cifre iniziali; altrimenti default.
- `executeWithRange`: clamp. `executeAsId`: minimo 1.

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| CAST-INT-INV-1 | Un float viene troncato, non arrotondato. Il test lo prova con: «casts various values to integer correctly». | `CAST-INT-INV-1` |
| CAST-INT-INV-2 | Regola originale non disponibile; la asserisce il test che porta il group: «casts various values to integer correctly» (`tests/Unit/Actions/Cast/SafeIntCastActionTest.php`). | `CAST-INT-INV-2` |

## Effetti collaterali

Non documentato: il testo originale di questa sezione non è sopravvissuto (vedi «Provenienza»).

## Errori

Non documentato: il testo originale di questa sezione non è sopravvissuto (vedi «Provenienza»).

## Non fa

Non documentato: il testo originale di questa sezione non è sopravvissuto (vedi «Provenienza»).

## Provenienza

Il file era citato dal `@contract` della classe ma non esisteva più in `docs/contracts/` (README: spostato in
`archive/docs-legacy/contracts/` per il tetto di 100 file e poi perso). Ricostruito il 2026-12-26 da:
- `docs/digests/overflow-history.md`, sezione `contracts/safe-int-cast-action.md`: copia del testo originale, troncata dal
  force-cap (le parti mancanti sono segnate);
- i test che portano i group `->group('<ID>')` delle invarianti (`ContractInvariantsAreProvenTest`).

Il testo completo si recupera dalla storia Git del repository del modulo (`module_xot_fila5`); quando torna, sostituisce
questa ricostruzione mantenendo gli ID.
