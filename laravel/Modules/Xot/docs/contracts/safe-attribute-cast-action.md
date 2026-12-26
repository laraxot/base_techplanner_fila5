---
title: "Contratto — SafeAttributeCastAction"
type: contract
action: "Modules\\Xot\\Actions\\Cast\\SafeAttributeCastAction"
module: Xot
status: active
created: 2026-12-26
updated: 2026-12-26
qmd: "contratto SafeAttributeCastAction invarianti group pest ricostruito"
---

# SafeAttributeCastAction

Contratto di comportamento (regola: `Modules/Xot/docs/rules/action-behavioral-contract.md`). Sorgente: `app/Actions/Cast/SafeAttributeCastAction.php`.

Legge gli attributi di un modello Eloquent con cast tipati e default. Codice: `app/Actions/Cast/SafeAttributeCastAction.php`.

Ricostruito il 2026-12-26: vedi «Provenienza» in fondo.

## Input

- `Model $model`, `string $attribute` (non vuoto), e per i getter tipati il `$default`.
- `getTypedAttribute`: `$type` in `string|int|float|bool|array`.

## Output

- `hasAttribute` / `hasNonEmptyAttribute` / `hasAttributeValue`: `bool`.
- `getStringAttribute`, `getIntAttribute`, `getFloatAttribute`, `getBooleanAttribute`, `getArrayAttribute`: valore tipato; null produce il default.
- `getTypedAttribute`: valore del tipo richiesto.
- `getValidatedAttribute`: valore tipato, o `$default` se il validator restituisce falso.
- Statici: `hasNonEmpty`, `getString`.

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| CAST-ATTR-INV-2 | Regola originale non disponibile; la asserisce il test che porta il group: «manages eloquent attributes safely» (`tests/Unit/Actions/Cast/SafeAttributeCastActionTest.php`). | `CAST-ATTR-INV-2` |

## Effetti collaterali

Non documentato: il testo originale di questa sezione non è sopravvissuto (vedi «Provenienza»).

## Errori

Non documentato: il testo originale di questa sezione non è sopravvissuto (vedi «Provenienza»).

## Non fa

Non documentato: il testo originale di questa sezione non è sopravvissuto (vedi «Provenienza»).

## Provenienza

Il file era citato dal `@contract` della classe ma non esisteva più in `docs/contracts/` (README: spostato in
`archive/docs-legacy/contracts/` per il tetto di 100 file e poi perso). Ricostruito il 2026-12-26 da:
- `docs/digests/overflow-history.md`, sezione `contracts/safe-attribute-cast-action.md`: copia del testo originale, troncata dal
  force-cap (le parti mancanti sono segnate);
- i test che portano i group `->group('<ID>')` delle invarianti (`ContractInvariantsAreProvenTest`).

Il testo completo si recupera dalla storia Git del repository del modulo (`module_xot_fila5`); quando torna, sostituisce
questa ricostruzione mantenendo gli ID.
