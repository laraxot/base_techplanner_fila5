---
title: "Contratto — GetExportFileNameAction"
type: contract
action: "Modules\\Xot\\Actions\\Export\\GetExportFileNameAction"
module: Xot
status: active
created: 2026-12-26
updated: 2026-12-26
qmd: "contratto GetExportFileNameAction invarianti group pest ricostruito"
---

# GetExportFileNameAction

Contratto di comportamento (regola: `Modules/Xot/docs/rules/action-behavioral-contract.md`). Sorgente: `app/Actions/Export/GetExportFileNameAction.php`.

Costruisce il nome file (senza estensione) di un export da lista: nome della pagina più i valori scalari dei filtri.
Codice: `app/Actions/Export/GetExportFileNameAction.php:19-32`.

Ricostruito il 2026-12-26: vedi «Provenienza» in fondo.

## Input

- `ListRecords $livewire`: la pagina lista; si leggono `tableFilters`.

## Output

`string`: `{class_basename(pagina)}-{valori filtri scalari appiattiti, uniti da -}`.

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| EXP-NAME-INV-1 | i valori dei filtri sono appiattiti con `Arr::flatten`; i valori non scalari diventano stringa vuota (righe 25-28). Il test lo prova con: «class_basename della pagina + filtri appiattiti, come il custom storico»; «filtri assenti o nulli non rompono il nome». | `EXP-NAME-INV-1` |
| EXP-NAME-INV-2 | con filtri assenti o nulli il nome è `{Pagina}-` (il separatore finale resta, perché `implode` su lista vuota dà stringa vuota) (riga 30, `tableFilters ?? []`). | — (non dimostrato) |

## Effetti collaterali

Non documentato: il testo originale di questa sezione non è sopravvissuto (vedi «Provenienza»).

## Errori

Non documentato: il testo originale di questa sezione non è sopravvissuto (vedi «Provenienza»).

## Non fa

Non documentato: il testo originale di questa sezione non è sopravvissuto (vedi «Provenienza»).

## Provenienza

Il file era citato dal `@contract` della classe ma non esisteva più in `docs/contracts/` (README: spostato in
`archive/docs-legacy/contracts/` per il tetto di 100 file e poi perso). Ricostruito il 2026-12-26 da:
- `docs/digests/overflow-history.md`, sezione `contracts/get-export-file-name-action.md`: copia del testo originale, troncata dal
  force-cap (le parti mancanti sono segnate);
- i test che portano i group `->group('<ID>')` delle invarianti (`ContractInvariantsAreProvenTest`).

Il testo completo si recupera dalla storia Git del repository del modulo (`module_xot_fila5`); quando torna, sostituisce
questa ricostruzione mantenendo gli ID.
