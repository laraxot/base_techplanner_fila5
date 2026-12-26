---
title: "Contratto — HandleArtisanActRequestAction"
type: contract
action: "Modules\\Xot\\Actions\\Artisan\\HandleArtisanActRequestAction"
module: Xot
status: active
created: 2026-12-26
updated: 2026-12-26
qmd: "contratto HandleArtisanActRequestAction invarianti group pest ricostruito"
---

# HandleArtisanActRequestAction

Contratto di comportamento (regola: `Modules/Xot/docs/rules/action-behavioral-contract.md`). Sorgente: `app/Actions/Artisan/HandleArtisanActRequestAction.php`.

Entrypoint unico del parametro legacy `act` (ex `ArtisanService::act()`). Traduce un `ArtisanActEnum` in una o più azioni artisan. Codice: `app/Actions/Artisan/HandleArtisanActRequestAction.php:20-99`.

Ricostruito il 2026-12-26: vedi «Provenienza» in fondo.

## Input

- `string $act`: valore dell'enum `ArtisanActEnum` (`execute`, riga 27).
- Dalla request: `module` (stringa, default `''`), letto con `Request::input` (riga 34).

## Output

- `string`: output testuale dell'azione (`RunArtisanCommandAction`), o testo dei sotto-Action. Stringa vuota se `act` non è un valore dell'enum (riga 31).

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| ARTISAN-ACT-INV-1 | Un `act` non presente nell'enum restituisce `''` senza eseguire nulla. … (riga troncata nel digest) Il test lo prova con: «act sconosciuto restituisce stringa vuota senza toccare artisan». | `ARTISAN-ACT-INV-1` |
| ARTISAN-ACT-INV-4 | Regola originale non disponibile; la asserisce il test che porta il group: «migrate con modulo lancia module:migrate per quel modulo» (`tests/Unit/Actions/Artisan/HandleArtisanActRequestActionTest.php`). | `ARTISAN-ACT-INV-4` |

## Effetti collaterali

Non documentato: il testo originale di questa sezione non è sopravvissuto (vedi «Provenienza»).

## Errori

Non documentato: il testo originale di questa sezione non è sopravvissuto (vedi «Provenienza»).

## Non fa

Non documentato: il testo originale di questa sezione non è sopravvissuto (vedi «Provenienza»).

## Provenienza

Il file era citato dal `@contract` della classe ma non esisteva più in `docs/contracts/` (README: spostato in
`archive/docs-legacy/contracts/` per il tetto di 100 file e poi perso). Ricostruito il 2026-12-26 da:
- `docs/digests/overflow-history.md`, sezione `contracts/handle-artisan-act-request-action.md`: copia del testo originale, troncata dal
  force-cap (le parti mancanti sono segnate);
- i test che portano i group `->group('<ID>')` delle invarianti (`ContractInvariantsAreProvenTest`).

Il testo completo si recupera dalla storia Git del repository del modulo (`module_xot_fila5`); quando torna, sostituisce
questa ricostruzione mantenendo gli ID.
