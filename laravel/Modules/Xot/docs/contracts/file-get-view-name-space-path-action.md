---
title: "Contratto — GetViewNameSpacePathAction"
type: contract
action: "Modules\\Xot\\Actions\\File\\GetViewNameSpacePathAction"
module: Xot
status: active
created: 2026-12-26
updated: 2026-12-26
qmd: "contratto GetViewNameSpacePathAction invarianti group pest ricostruito"
---

# GetViewNameSpacePathAction

Contratto di comportamento (regola: `Modules/Xot/docs/rules/action-behavioral-contract.md`). Sorgente: `app/Actions/File/GetViewNameSpacePathAction.php`.

Restituisce il percorso registrato per un namespace di viste, leggendo gli hint del view finder, o la cartella del tema. Codice: `app/Actions/File/GetViewNameSpacePathAction.php:11-57`.
Nota: esiste una classe omonima in `Actions/View`, con firma e semantica diverse. Il contratto di quella è in `view-get-view-name-space-path-action.md`.

Ricostruito il 2026-12-26: vedi «Provenienza» in fondo.

## Input

- `string $ns`: namespace della vista, es. `xot` o un tema (`execute`, riga 21).

## Output

- `?string`: il primo percorso degli hint del namespace; altrimenti `base_path('Themes/{tema})` se `XotData` lo definisce; altrimenti `null` (righe 40-55).

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| FILE-VIEWNS-INV-1 | Se il finder ha hint per `$ns` con almeno un percors … (riga troncata nel digest) | — (non dimostrato) |
| FILE-VIEWPATH-INV-1 | Regola originale non disponibile; la asserisce il test che porta il group: «view path action works» (`tests/Unit/Actions/File/FileActionsTest.php`). | `FILE-VIEWPATH-INV-1` |

## Effetti collaterali

Non documentato: il testo originale di questa sezione non è sopravvissuto (vedi «Provenienza»).

## Errori

Non documentato: il testo originale di questa sezione non è sopravvissuto (vedi «Provenienza»).

## Non fa

Non documentato: il testo originale di questa sezione non è sopravvissuto (vedi «Provenienza»).

## Provenienza

Il file era citato dal `@contract` della classe ma non esisteva più in `docs/contracts/` (README: spostato in
`archive/docs-legacy/contracts/` per il tetto di 100 file e poi perso). Ricostruito il 2026-12-26 da:
- `docs/digests/overflow-history.md`, sezione `contracts/file-get-view-name-space-path-action.md`: copia del testo originale, troncata dal
  force-cap (le parti mancanti sono segnate);
- i test che portano i group `->group('<ID>')` delle invarianti (`ContractInvariantsAreProvenTest`).

Il testo completo si recupera dalla storia Git del repository del modulo (`module_xot_fila5`); quando torna, sostituisce
questa ricostruzione mantenendo gli ID.
