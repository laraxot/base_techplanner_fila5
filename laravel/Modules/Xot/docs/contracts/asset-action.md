---
title: "Contratto — AssetAction"
type: contract
action: "Modules\\Xot\\Actions\\File\\AssetAction"
module: Xot
status: active
created: 2026-12-26
updated: 2026-12-26
qmd: "contratto AssetAction invarianti group pest ricostruito"
---

# AssetAction

Contratto di comportamento (regola: `Modules/Xot/docs/rules/action-behavioral-contract.md`). Sorgente: `app/Actions/File/AssetAction.php`.

Risolve l'URL pubblico di un asset, secondo namespace (modulo o tema) e presenza del file. Non copia nulla: gli asset sono serviti da symlink. Codice: `app/Actions/File/AssetAction.php:14-129`.

Ricostruito il 2026-12-26: vedi «Provenienza» in fondo.

## Input

- `string $path`: asset, con o senza namespace (`execute`, riga 28), es. `Xot::img/logo.svg` o `/img/x.png`.

## Output

- `string`: URL relativo (senza host) dell'asset (righe 28-54, 122-128).

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| FILE-ASSET-INV-1 | Un URL `http://` o `https://` è restituito invariato. | — (non dimostrato) |
| FILE-ASSET-INV-2 | Se `public_path($path)` esiste, è restituito `$path` invariato. … (riga troncata nel digest) Il test lo prova con: «returns path if asset already exists in public folder». | `FILE-ASSET-INV-2` |
| FILE-ASSET-INV-5 | Regola originale non disponibile; la asserisce il test che porta il group: vedi `rg -n "FILE-ASSET-INV-5" tests`. | `FILE-ASSET-INV-5` |

## Effetti collaterali

Non documentato: il testo originale di questa sezione non è sopravvissuto (vedi «Provenienza»).

## Errori

Non documentato: il testo originale di questa sezione non è sopravvissuto (vedi «Provenienza»).

## Non fa

Non documentato: il testo originale di questa sezione non è sopravvissuto (vedi «Provenienza»).

## Provenienza

Il file era citato dal `@contract` della classe ma non esisteva più in `docs/contracts/` (README: spostato in
`archive/docs-legacy/contracts/` per il tetto di 100 file e poi perso). Ricostruito il 2026-12-26 da:
- `docs/digests/overflow-history.md`, sezione `contracts/asset-action.md`: copia del testo originale, troncata dal
  force-cap (le parti mancanti sono segnate);
- i test che portano i group `->group('<ID>')` delle invarianti (`ContractInvariantsAreProvenTest`).

Il testo completo si recupera dalla storia Git del repository del modulo (`module_xot_fila5`); quando torna, sostituisce
questa ricostruzione mantenendo gli ID.
