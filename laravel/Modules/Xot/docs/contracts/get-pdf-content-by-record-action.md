---
title: "Contratto — GetPdfContentByRecordAction"
type: contract
action: "Modules\\Xot\\Actions\\Pdf\\GetPdfContentByRecordAction"
module: Xot
status: active
created: 2026-12-26
updated: 2026-12-26
qmd: "contratto GetPdfContentByRecordAction invarianti group pest ricostruito"
---

# GetPdfContentByRecordAction

Contratto di comportamento (regola: `Modules/Xot/docs/rules/action-behavioral-contract.md`). Sorgente: `app/Actions/Pdf/GetPdfContentByRecordAction.php`.

Genera il contenuto binario di un PDF da un record Eloquent, risolvendo la vista per convenzione `modulo::modello.show.pdf`.
Codice: `app/Actions/Pdf/GetPdfContentByRecordAction.php:22-203`.

Ricostruito il 2026-12-26: vedi «Provenienza» in fondo.

## Input

- `Model $record`.
- `?string $filename`: solo per il log di errore; non influisce sul risultato.

## Output

`string`: contenuto binario del PDF.

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| PDF-REC-INV-1 | il nome vista è `mb_strtolower(modulo)::kebab(modello).show.pdf`; se manca lancia `\Exception` "View ... not found" (righe 43-51, 90-97). Il test lo prova con: «it generates pdf content from record»; «it generates correct view name»; «it throws exception for missing view». | `PDF-REC-INV-1` |
| PDF-REC-INV-2 | HTML vuoto o solo spazi lancia `\Exception` (righe 59-61). | — (non dimostrato) |

## Effetti collaterali

Non documentato: il testo originale di questa sezione non è sopravvissuto (vedi «Provenienza»).

## Errori

Non documentato: il testo originale di questa sezione non è sopravvissuto (vedi «Provenienza»).

## Non fa

Non documentato: il testo originale di questa sezione non è sopravvissuto (vedi «Provenienza»).

## Provenienza

Il file era citato dal `@contract` della classe ma non esisteva più in `docs/contracts/` (README: spostato in
`archive/docs-legacy/contracts/` per il tetto di 100 file e poi perso). Ricostruito il 2026-12-26 da:
- `docs/digests/overflow-history.md`, sezione `contracts/get-pdf-content-by-record-action.md`: copia del testo originale, troncata dal
  force-cap (le parti mancanti sono segnate);
- i test che portano i group `->group('<ID>')` delle invarianti (`ContractInvariantsAreProvenTest`).

Il testo completo si recupera dalla storia Git del repository del modulo (`module_xot_fila5`); quando torna, sostituisce
questa ricostruzione mantenendo gli ID.
