---
title: "Contratto — SanitizeAction"
type: contract
action: "Modules\\Xot\\Actions\\String\\SanitizeAction"
module: Xot
status: active
created: 2026-12-26
updated: 2026-12-26
qmd: "contratto SanitizeAction invarianti group pest ricostruito"
---

# SanitizeAction

Contratto di comportamento (regola: `Modules/Xot/docs/rules/action-behavioral-contract.md`). Sorgente: `app/Actions/String/SanitizeAction.php`.

Rimuove i tag HTML, decodifica le entità e applica `trim`. Codice: `app/Actions/String/SanitizeAction.php`.

Ricostruito il 2026-12-26: vedi «Provenienza» in fondo.

## Input

- `string $str`: testo potenzialmente con HTML.

## Output

- `string`: testo senza tag, con entità decodificate, senza spazi ai bordi.

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| STR-SANITIZE-INV-1 | Il risultato non contiene tag HTML letterali presenti nell'input prima della decodifica. Il test lo prova con: «sanitizes strings correctly». | `STR-SANITIZE-INV-1` |
| STR-SANITIZE-INV-2 | Il risultato non ha spazi iniziali o finali. Il test lo prova con: «sanitizes strings correctly». | `STR-SANITIZE-INV-2` |

## Effetti collaterali

Non documentato: il testo originale di questa sezione non è sopravvissuto (vedi «Provenienza»).

## Errori

Non documentato: il testo originale di questa sezione non è sopravvissuto (vedi «Provenienza»).

## Non fa

Non documentato: il testo originale di questa sezione non è sopravvissuto (vedi «Provenienza»).

## Provenienza

Il file era citato dal `@contract` della classe ma non esisteva più in `docs/contracts/` (README: spostato in
`archive/docs-legacy/contracts/` per il tetto di 100 file e poi perso). Ricostruito il 2026-12-26 da:
- `docs/digests/overflow-history.md`, sezione `contracts/sanitize-action.md`: copia del testo originale, troncata dal
  force-cap (le parti mancanti sono segnate);
- i test che portano i group `->group('<ID>')` delle invarianti (`ContractInvariantsAreProvenTest`).

Il testo completo si recupera dalla storia Git del repository del modulo (`module_xot_fila5`); quando torna, sostituisce
questa ricostruzione mantenendo gli ID.
