---
title: "Contratto — SafeBooleanCastAction"
type: contract
action: "Modules\\Xot\\Actions\\Cast\\SafeBooleanCastAction"
module: Xot
status: active
created: 2026-12-26
updated: 2026-12-26
qmd: "contratto SafeBooleanCastAction invarianti group pest ricostruito"
---

# SafeBooleanCastAction

Contratto di comportamento (regola: `Modules/Xot/docs/rules/action-behavioral-contract.md`). Sorgente: `app/Actions/Cast/SafeBooleanCastAction.php`.

Converte un valore `mixed` in `bool` con default. Codice: `app/Actions/Cast/SafeBooleanCastAction.php`.

Ricostruito il 2026-12-26: vedi «Provenienza» in fondo.

## Input

- `mixed $value`.
- `?bool $default = false`: usato per null, stringhe non riconosciute e tipi non gestiti.

## Output

- `bool`. Regole: bool invariato; null → default; int → `!== 0`; float → `!== 0.0 && is_finite` (NaN e infiniti danno `false`); stringa → `parseStringToBool`; array non vuoto → `true`; oggetto con proprietà → `true`; altro → default.
- `parseStringToBool`: vero per `true, 1, yes, on, enabled, active, si, sì`; falso per `false, 0, no, off, disabled, inactive`; numerico diverso da zero → `true`; altro → default.
- Helper: `executeWithCustomValues` (liste personalizzate di vero/falso), `executeWithThreshold` (confronto numerico con sogl … (testo troncato nel digest)

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| CAST-BOOL-INV-1 | Regola originale non disponibile; la asserisce il test che porta il group: «casts various values to boolean correctly» (`tests/Unit/Actions/Cast/SafeBooleanCastActionTest.php`). | `CAST-BOOL-INV-1` |

## Effetti collaterali

Non documentato: il testo originale di questa sezione non è sopravvissuto (vedi «Provenienza»).

## Errori

Non documentato: il testo originale di questa sezione non è sopravvissuto (vedi «Provenienza»).

## Non fa

Non documentato: il testo originale di questa sezione non è sopravvissuto (vedi «Provenienza»).

## Provenienza

Il file era citato dal `@contract` della classe ma non esisteva più in `docs/contracts/` (README: spostato in
`archive/docs-legacy/contracts/` per il tetto di 100 file e poi perso). Ricostruito il 2026-12-26 da:
- `docs/digests/overflow-history.md`, sezione `contracts/safe-boolean-cast-action.md`: copia del testo originale, troncata dal
  force-cap (le parti mancanti sono segnate);
- i test che portano i group `->group('<ID>')` delle invarianti (`ContractInvariantsAreProvenTest`).

Il testo completo si recupera dalla storia Git del repository del modulo (`module_xot_fila5`); quando torna, sostituisce
questa ricostruzione mantenendo gli ID.
