---
title: "Contratto — SafeEloquentCastAction"
type: contract
action: "Modules\\Xot\\Actions\\Cast\\SafeEloquentCastAction"
module: Xot
status: active
created: 2026-12-26
updated: 2026-12-26
qmd: "contratto SafeEloquentCastAction invarianti group pest ricostruito"
---

# SafeEloquentCastAction

Contratto di comportamento (regola: `Modules/Xot/docs/rules/action-behavioral-contract.md`). Sorgente: `app/Actions/Cast/SafeEloquentCastAction.php`.

Versione Eloquent dei getter tipati, con fallback su un secondo attributo. Codice: `app/Actions/Cast/SafeEloquentCastAction.php`.

Ricostruito il 2026-12-26: vedi «Provenienza» in fondo.

## Input

- `Model $model`, `string $attribute` (o `$primaryAttribute` e `$fallbackAttribute`), `string $type` in `string|int|float|bool|array`, `$default`.

## Output

- Come `SafeAttributeCastAction`, con default propri (`''`, `0`, `0.0`, `false`) invece di null.
- `getAttributeWithFallback`: usa l'attributo primario se non è null, altrimenti il fallback. La stringa vuota non viene considerata assente.
- `hasAttributeCondition`: applica la callable al valore non null.
- Statici: `get`, `has`.

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| CAST-ELOQ-INV-1 | Regola originale non disponibile; la asserisce il test che porta il group: «checks condition and fallback helpers» (`tests/Unit/Actions/Cast/SafeEloquentCastActionTest.php`). | `CAST-ELOQ-INV-1` |
| CAST-ELOQ-INV-2 | Regola originale non disponibile; la asserisce il test che porta il group: «returns defaults for missing attributes by type» (`tests/Unit/Actions/Cast/SafeEloquentCastActionTest.php`). | `CAST-ELOQ-INV-2` |

## Effetti collaterali

Non documentato: il testo originale di questa sezione non è sopravvissuto (vedi «Provenienza»).

## Errori

Non documentato: il testo originale di questa sezione non è sopravvissuto (vedi «Provenienza»).

## Non fa

Non documentato: il testo originale di questa sezione non è sopravvissuto (vedi «Provenienza»).

## Provenienza

Il file era citato dal `@contract` della classe ma non esisteva più in `docs/contracts/` (README: spostato in
`archive/docs-legacy/contracts/` per il tetto di 100 file e poi perso). Ricostruito il 2026-12-26 da:
- `docs/digests/overflow-history.md`, sezione `contracts/safe-eloquent-cast-action.md`: copia del testo originale, troncata dal
  force-cap (le parti mancanti sono segnate);
- i test che portano i group `->group('<ID>')` delle invarianti (`ContractInvariantsAreProvenTest`).

Il testo completo si recupera dalla storia Git del repository del modulo (`module_xot_fila5`); quando torna, sostituisce
questa ricostruzione mantenendo gli ID.
