---
title: "Contratto — FixDoubleEncodedUtf8Action"
type: contract
action: "Modules\\Xot\\Actions\\String\\FixDoubleEncodedUtf8Action"
module: Xot
status: active
created: 2026-12-26
updated: 2026-12-26
qmd: "contratto FixDoubleEncodedUtf8Action invarianti group pest ricostruito"
---

# FixDoubleEncodedUtf8Action

Contratto di comportamento (regola: `Modules/Xot/docs/rules/action-behavioral-contract.md`). Sorgente: `app/Actions/String/FixDoubleEncodedUtf8Action.php`.

Ripara il testo UTF-8 codificato due volte (es. `SÃ¬` → `Sì`) passando per Windows-1252. Codice: `app/Actions/String/FixDoubleEncodedUtf8Action.php`.

Ricostruito il 2026-12-26: vedi «Provenienza» in fondo.

## Input

- `string $text`: testo da verificare.

## Output

- `string`: il testo riparato se la conversione è senza perdite e produce UTF-8 valido; altrimenti il testo originale invariato.

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| STR-FIX-UTF8-INV-1 | Testo ASCII puro o non UTF-8 valido è restituito invariato. Il test lo prova con: «lascia com\'e\' il testo che non e\' codificato due volte». | `STR-FIX-UTF8-INV-1` |
| STR-FIX-UTF8-INV-2 | Testo UTF-8 pulito (es. `Città`) è restituito invariato. Il test lo prova con: «lascia com\'e\' il testo che non e\' codificato due volte». | `STR-FIX-UTF8-INV-2` |
| STR-FIX-UTF8-INV-3 | La ri … (riga troncata nel digest) | — (non dimostrato) |
| STR-FIX-UTF8-INV-4 | Regola originale non disponibile; la asserisce il test che porta il group: «lascia com\'e\' il testo che non e\' codificato due volte» (`tests/Unit/Actions/String/FixDoubleEncodedUtf8ActionTest.php`). | `STR-FIX-UTF8-INV-4` |

## Effetti collaterali

Non documentato: il testo originale di questa sezione non è sopravvissuto (vedi «Provenienza»).

## Errori

Non documentato: il testo originale di questa sezione non è sopravvissuto (vedi «Provenienza»).

## Non fa

Non documentato: il testo originale di questa sezione non è sopravvissuto (vedi «Provenienza»).

## Provenienza

Il file era citato dal `@contract` della classe ma non esisteva più in `docs/contracts/` (README: spostato in
`archive/docs-legacy/contracts/` per il tetto di 100 file e poi perso). Ricostruito il 2026-12-26 da:
- `docs/digests/overflow-history.md`, sezione `contracts/fix-double-encoded-utf8-action.md`: copia del testo originale, troncata dal
  force-cap (le parti mancanti sono segnate);
- i test che portano i group `->group('<ID>')` delle invarianti (`ContractInvariantsAreProvenTest`).

Il testo completo si recupera dalla storia Git del repository del modulo (`module_xot_fila5`); quando torna, sostituisce
questa ricostruzione mantenendo gli ID.
