---
title: "Contratto — AssetPathAction"
type: contract
action: "Modules\\Xot\\Actions\\File\\AssetPathAction"
module: Xot
status: active
created: 2026-12-26
updated: 2026-12-26
qmd: "contratto AssetPathAction invarianti group pest ricostruito"
---

# AssetPathAction

Contratto di comportamento (regola: `Modules/Xot/docs/rules/action-behavioral-contract.md`). Sorgente: `app/Actions/File/AssetPathAction.php`.

Restituisce il percorso su disco di un asset: sotto la document root per gli URL pubblici, sotto `resources/` del modulo per `Modulo::file`. Codice: `app/Actions/File/AssetPathAction.php:17-36`.

Ricostruito il 2026-12-26: vedi «Provenienza» in fondo.

## Input

- `string $asset`: `Modulo::file` oppure un percorso pubblico, anche con query o frammento (`execute`, riga 21).

## Output

- `string`: percorso su disco (righe 23-35).

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| FILE-ASSETPATH-INV-1 | Senza `::`: query e frammento sono tolti e lo slash iniziale è rimosso; il risultato è `public_path(...)`. | — (non dimostrato) |
| FILE-ASSETPATH-INV-2 | Con `::`: `Module::getModulePath($ns) … (riga troncata nel digest) Il test lo prova con: «asset path action works»; «calculates asset path correctly in AssetPathAction». | `FILE-ASSETPATH-INV-2` |

## Effetti collaterali

Non documentato: il testo originale di questa sezione non è sopravvissuto (vedi «Provenienza»).

## Errori

Non documentato: il testo originale di questa sezione non è sopravvissuto (vedi «Provenienza»).

## Non fa

Non documentato: il testo originale di questa sezione non è sopravvissuto (vedi «Provenienza»).

## Provenienza

Il file era citato dal `@contract` della classe ma non esisteva più in `docs/contracts/` (README: spostato in
`archive/docs-legacy/contracts/` per il tetto di 100 file e poi perso). Ricostruito il 2026-12-26 da:
- `docs/digests/overflow-history.md`, sezione `contracts/asset-path-action.md`: copia del testo originale, troncata dal
  force-cap (le parti mancanti sono segnate);
- i test che portano i group `->group('<ID>')` delle invarianti (`ContractInvariantsAreProvenTest`).

Il testo completo si recupera dalla storia Git del repository del modulo (`module_xot_fila5`); quando torna, sostituisce
questa ricostruzione mantenendo gli ID.
