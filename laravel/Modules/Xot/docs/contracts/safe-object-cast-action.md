---
title: "Contratto — SafeObjectCastAction"
type: contract
action: "Modules\\Xot\\Actions\\Cast\\SafeObjectCastAction"
module: Xot
status: active
created: 2026-12-26
updated: 2026-12-26
qmd: "contratto SafeObjectCastAction invarianti group pest ricostruito"
---

# SafeObjectCastAction

Contratto di comportamento (regola: `Modules/Xot/docs/rules/action-behavioral-contract.md`). Sorgente: `app/Actions/Cast/SafeObjectCastAction.php`.

Legge proprietà di un oggetto generico con controllo `isset` e default; chiama metodi in modo protetto. Codice: `app/Actions/Cast/SafeObjectCastAction.php`.

Ricostruito il 2026-12-26: vedi «Provenienza» in fondo.

## Input

- `object $object`, `string $property` (o `string $method`, `array $parameters`).

## Output

- `hasProperty`, `hasNonNullProperty`, `hasNonEmptyProperty`, `hasPropertyValue`, `hasMethod`: `bool`.
- Getter tipati (`getStringProperty`, `getIntProperty`, `getFloatProperty`, `getBooleanProperty`, `getArrayProperty`, `getTypedProperty`, `getValidatedProperty`): valore tipato, default se la proprietà non è impostata o è null.
- `callMethodSafely`: risultato del metodo, oppure `$default`.

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| CAST-OBJ-INV-1 | Una proprietà non impostata o null è trattata … (riga troncata nel digest) | — (non dimostrato) |
| CAST-OBJ-INV-2 | Regola originale non disponibile; la asserisce il test che porta il group: vedi `rg -n "CAST-OBJ-INV-2" tests`. | `CAST-OBJ-INV-2` |

## Effetti collaterali

Non documentato: il testo originale di questa sezione non è sopravvissuto (vedi «Provenienza»).

## Errori

Non documentato: il testo originale di questa sezione non è sopravvissuto (vedi «Provenienza»).

## Non fa

Non documentato: il testo originale di questa sezione non è sopravvissuto (vedi «Provenienza»).

## Provenienza

Il file era citato dal `@contract` della classe ma non esisteva più in `docs/contracts/` (README: spostato in
`archive/docs-legacy/contracts/` per il tetto di 100 file e poi perso). Ricostruito il 2026-12-26 da:
- `docs/digests/overflow-history.md`, sezione `contracts/safe-object-cast-action.md`: copia del testo originale, troncata dal
  force-cap (le parti mancanti sono segnate);
- i test che portano i group `->group('<ID>')` delle invarianti (`ContractInvariantsAreProvenTest`).

Il testo completo si recupera dalla storia Git del repository del modulo (`module_xot_fila5`); quando torna, sostituisce
questa ricostruzione mantenendo gli ID.
