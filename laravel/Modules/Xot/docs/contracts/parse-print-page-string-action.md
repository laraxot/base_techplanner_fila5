---
title: "Contratto — ParsePrintPageStringAction"
type: contract
action: "Modules\\Xot\\Actions\\ParsePrintPageStringAction"
module: Xot
status: active
created: 2026-12-26
updated: 2026-12-26
qmd: "contratto ParsePrintPageStringAction invarianti group pest ricostruito"
---

# ParsePrintPageStringAction

Contratto di comportamento (regola: `Modules/Xot/docs/rules/action-behavioral-contract.md`). Sorgente: `app/Actions/ParsePrintPageStringAction.php`.

Converte una stringa di pagine come `1-4,6,7` in un elenco di numeri. Codice: `app/Actions/ParsePrintPageStringAction.php` (classe a riga 20, `execute()` a riga 28, statico).

Ricostruito il 2026-12-26: vedi «Provenienza» in fondo.

## Input

- `string $str`: intervalli e numeri separati da virgola.

## Output

- `array<int>`: tutte le pagine, intervalli espansi.

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| PARSE-PAGES-INV-1 | `"1-4,6,7,8,11-14"` produce `[1,2,3,4,6,7,8,11,12,13,14]`. Il test lo prova con: «parses single pages and ranges». | `PARSE-PAGES-INV-1` |
| PARSE-PAGES-INV-2 | Nessun numero trovato: `InvalidArgumentException`. | — (non dimostrato) |
| PARSE-PAGES-INV-3 | Intervallo con fine minore dell'inizio: `Assert` fallisce in `fromTo`. | — (non dimostrato) |

## Effetti collaterali

Non documentato: il testo originale di questa sezione non è sopravvissuto (vedi «Provenienza»).

## Errori

Non documentato: il testo originale di questa sezione non è sopravvissuto (vedi «Provenienza»).

## Non fa

Non documentato: il testo originale di questa sezione non è sopravvissuto (vedi «Provenienza»).

## Provenienza

Il file era citato dal `@contract` della classe ma non esisteva più in `docs/contracts/` (README: spostato in
`archive/docs-legacy/contracts/` per il tetto di 100 file e poi perso). Ricostruito il 2026-12-26 da:
- `docs/digests/overflow-history.md`, sezione `contracts/parse-print-page-string-action.md`: copia del testo originale, troncata dal
  force-cap (le parti mancanti sono segnate);
- i test che portano i group `->group('<ID>')` delle invarianti (`ContractInvariantsAreProvenTest`).

Il testo completo si recupera dalla storia Git del repository del modulo (`module_xot_fila5`); quando torna, sostituisce
questa ricostruzione mantenendo gli ID.
