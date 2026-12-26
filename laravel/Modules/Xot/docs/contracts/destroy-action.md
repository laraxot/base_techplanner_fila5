---
title: "Contratto — DestroyAction"
type: contract
action: "Modules\\Xot\\Actions\\Model\\DestroyAction"
module: Xot
status: active
created: 2026-12-26
updated: 2026-12-26
qmd: "contratto DestroyAction invarianti group pest ricostruito"
---

# DestroyAction

Contratto di comportamento (regola: `Modules/Xot/docs/rules/action-behavioral-contract.md`). Sorgente: `app/Actions/Model/DestroyAction.php`.

Cancella il modello passato e segnala l'esito in sessione. Codice: `app/Actions/Model/DestroyAction.php`.

Ricostruito il 2026-12-26: vedi «Provenienza» in fondo.

## Input

- `Model $model`: il modello da cancellare.
- `array<string, mixed> $_data` e `array<string, mixed> $_rules`: non usati dal corpo.

## Output

- `Model`: lo stesso modello ricevuto, anche quando `delete()` ritorna `false`.

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| DESTROY-INV-1 | Viene chiamato `$model->delete()` e in base al risultato la sessione riceve `status = 'eliminato'` (true) o `status = 'NON eliminato'` (false). Prova: `execute()`. Il test lo prova con: «deletes model and returns it»; «flashes status message on successful delete»; «flashes failure message when delete returns false». | `DESTROY-INV-1` |
| DESTROY-INV-2 | Il ritorno è sempre il modello in input. Prova: `execute()`. | — (non dimostrato) |

## Effetti collaterali

Non documentato: il testo originale di questa sezione non è sopravvissuto (vedi «Provenienza»).

## Errori

Non documentato: il testo originale di questa sezione non è sopravvissuto (vedi «Provenienza»).

## Non fa

Non documentato: il testo originale di questa sezione non è sopravvissuto (vedi «Provenienza»).

## Provenienza

Il file era citato dal `@contract` della classe ma non esisteva più in `docs/contracts/` (README: spostato in
`archive/docs-legacy/contracts/` per il tetto di 100 file e poi perso). Ricostruito il 2026-12-26 da:
- `docs/digests/overflow-history.md`, sezione `contracts/destroy-action.md`: copia del testo originale, troncata dal
  force-cap (le parti mancanti sono segnate);
- i test che portano i group `->group('<ID>')` delle invarianti (`ContractInvariantsAreProvenTest`).

Il testo completo si recupera dalla storia Git del repository del modulo (`module_xot_fila5`); quando torna, sostituisce
questa ricostruzione mantenendo gli ID.
