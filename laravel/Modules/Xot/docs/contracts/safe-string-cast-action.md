---
title: "Contratto — SafeStringCastAction"
type: contract
action: "Modules\\Xot\\Actions\\Cast\\SafeStringCastAction"
module: Xot
status: active
created: 2026-12-26
updated: 2026-12-26
qmd: "contratto SafeStringCastAction invarianti group pest ricostruito"
---

# SafeStringCastAction

Contratto di comportamento (regola: `Modules/Xot/docs/rules/action-behavioral-contract.md`). Sorgente: `app/Actions/Cast/SafeStringCastAction.php`.

Converte un valore `mixed` in `string` senza eccezioni. Codice: `app/Actions/Cast/SafeStringCastAction.php`.

Ricostruito il 2026-12-26: vedi «Provenienza» in fondo.

## Input

- `mixed $value`.

## Output

- `string`. Regole: stringa invariata; null → `''`; bool → `'1'`/`'0'`; scalare → cast a stringa; array o oggetto → `''`.

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| CAST-STR-INV-1 | Null e array/oggetti producono `''`. Il test lo prova con: «casts various values to string correctly». | `CAST-STR-INV-1` |
| CAST-STR-INV-2 | `true` produce `'1'`, `false` produce `'0'`. Il test lo prova con: «casts various values to string correctly»; «safe string cast action works». | `CAST-STR-INV-2` |
| CAST-STR-INV-3 | Non lancia eccezioni per nessun tipo. | — (non dimostrato) |

## Effetti collaterali

Non documentato: il testo originale di questa sezione non è sopravvissuto (vedi «Provenienza»).

## Errori

Non documentato: il testo originale di questa sezione non è sopravvissuto (vedi «Provenienza»).

## Non fa

Non documentato: il testo originale di questa sezione non è sopravvissuto (vedi «Provenienza»).

## Provenienza

Il file era citato dal `@contract` della classe ma non esisteva più in `docs/contracts/` (README: spostato in
`archive/docs-legacy/contracts/` per il tetto di 100 file e poi perso). Ricostruito il 2026-12-26 da:
- `docs/digests/overflow-history.md`, sezione `contracts/safe-string-cast-action.md`: copia del testo originale, troncata dal
  force-cap (le parti mancanti sono segnate);
- i test che portano i group `->group('<ID>')` delle invarianti (`ContractInvariantsAreProvenTest`).

Il testo completo si recupera dalla storia Git del repository del modulo (`module_xot_fila5`); quando torna, sostituisce
questa ricostruzione mantenendo gli ID.
