---
title: "Contratto — WriteFileAtomicallyAction"
type: contract
action: "Modules\\Xot\\Actions\\File\\WriteFileAtomicallyAction"
module: Xot
status: active
created: 2026-12-28
updated: 2026-12-28
tags: [contract, action, file, atomic, concurrency]
qmd: "contratto WriteFileAtomicallyAction scrittura atomica rename file troncato json lingua"
---

# WriteFileAtomicallyAction

Sorgente: `app/Actions/File/WriteFileAtomicallyAction.php`. La usano `SavePhpArrayAction`, `SaveJsonArrayAction` e i trait `SushiToJson` e
`SushiToJsons` del modulo Tenant.

## Input

- `string $filename`: file da scrivere, in una cartella che esiste.
- `string $content`: contenuto completo.

## Output

Nessuno: se torna, il file contiene `$content`.

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| XOT-WRITE-ATOMIC-INV-1 | Chi legge vede il contenuto vecchio intero o quello nuovo intero, mai un file vuoto o tagliato. | `XOT-WRITE-ATOMIC-INV-1` |
| XOT-WRITE-ATOMIC-INV-2 | Non restano file temporanei, nemmeno se la scrittura fallisce. | `XOT-WRITE-ATOMIC-INV-2` |
| XOT-WRITE-ATOMIC-INV-3 | I permessi del file esistente restano; se il percorso è un symlink si aggiorna il file a cui punta. | `XOT-WRITE-ATOMIC-INV-3` |

## Effetti collaterali

Crea un file temporaneo `<file>.<casuale>.tmp` nella stessa cartella e lo rinomina: la cartella deve essere scrivibile.

## Errori

Eccezioni di `Safe` (`FilesystemException`) se la scrittura o la rinomina falliscono.

## Non fa

- Non serializza due richieste che leggono, modificano e riscrivono lo stesso file: chi ne ha bisogno prende un lock (`SushiToJson::withJsonFileLock()`).
- Non crea la cartella.
