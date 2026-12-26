---
title: "Contratto — SafeArrayCastAction"
type: contract
action: "Modules\\Xot\\Actions\\Cast\\SafeArrayCastAction"
module: Xot
status: active
created: 2026-12-26
updated: 2026-12-26
qmd: "contratto SafeArrayCastAction invarianti group pest ricostruito"
---

# SafeArrayCastAction

Contratto di comportamento (regola: `Modules/Xot/docs/rules/action-behavioral-contract.md`). Sorgente: `app/Actions/Cast/SafeArrayCastAction.php`.

Converte un valore `mixed` in array, con default per i casi non gestiti. Codice: `app/Actions/Cast/SafeArrayCastAction.php`.

Ricostruito il 2026-12-26: vedi «Provenienza» in fondo.

## Input

- `mixed $value`: valore da convertire.
- `?array $default = []`: restituito per null e per i tipi non gestiti.

## Output

- `array`. Regole in ordine: array → chiavi normalizzate; null → default; oggetto con `toArray()` → il suo risultato se è array; `stdClass` → cast; oggetto con `__toArray()`; altri oggetti → proprietà pubbliche (`get_object_vars` dalla classe Action); scalare → `[valore]`; altro → default.
- Helper: `executeWithKeys` restituisce default se manca una chiave richiesta; `executeWithFilter` tiene solo le chiavi ammesse; `executeWithValueType` converte i valori con i cast scalari (`string`, `int`, `float`, `bool`); … (testo troncato nel digest)

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| CAST-ARR-INV-1 | Regola originale non disponibile; la asserisce il test che porta il group: «casts various values to array correctly» (`tests/Unit/Actions/Cast/SafeArrayCastActionTest.php`). | `CAST-ARR-INV-1` |
| CAST-ARR-INV-2 | Regola originale non disponibile; la asserisce il test che porta il group: «casts various values to array correctly» (`tests/Unit/Actions/Cast/SafeArrayCastActionTest.php`). | `CAST-ARR-INV-2` |
| CAST-ARR-INV-3 | Regola originale non disponibile; la asserisce il test che porta il group: «casts various values to array correctly» (`tests/Unit/Actions/Cast/SafeArrayCastActionTest.php`). | `CAST-ARR-INV-3` |
| CAST-ARR-INV-4 | Regola originale non disponibile; la asserisce il test che porta il group: «validates required keys correctly» (`tests/Unit/Actions/Cast/SafeArrayCastActionTest.php`). | `CAST-ARR-INV-4` |

## Effetti collaterali

Non documentato: il testo originale di questa sezione non è sopravvissuto (vedi «Provenienza»).

## Errori

Non documentato: il testo originale di questa sezione non è sopravvissuto (vedi «Provenienza»).

## Non fa

Non documentato: il testo originale di questa sezione non è sopravvissuto (vedi «Provenienza»).

## Provenienza

Il file era citato dal `@contract` della classe ma non esisteva più in `docs/contracts/` (README: spostato in
`archive/docs-legacy/contracts/` per il tetto di 100 file e poi perso). Ricostruito il 2026-12-26 da:
- `docs/digests/overflow-history.md`, sezione `contracts/safe-array-cast-action.md`: copia del testo originale, troncata dal
  force-cap (le parti mancanti sono segnate);
- i test che portano i group `->group('<ID>')` delle invarianti (`ContractInvariantsAreProvenTest`).

Il testo completo si recupera dalla storia Git del repository del modulo (`module_xot_fila5`); quando torna, sostituisce
questa ricostruzione mantenendo gli ID.
