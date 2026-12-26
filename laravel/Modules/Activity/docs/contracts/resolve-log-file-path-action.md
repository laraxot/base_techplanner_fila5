---
title: "Contratto — ResolveLogFilePathAction"
type: contract
action: "Modules\Activity\Actions\Log\ResolveLogFilePathAction"
tags: [contract, action, log-viewer, security, filesystem]
created: 2026-11-24
updated: 2026-12-26
related:
  - ../adr/0003-log-viewer-single-path-resolver.md
  - ../../app/Actions/Log/ResolveLogFilePathAction.php
  - ../../tests/Unit/Actions/Log/ResolveLogFilePathActionTest.php
---

# ResolveLogFilePathAction

L'unico punto del visualizzatore dei log che trasforma un input dell'utente (il file scelto) in un percorso su disco.
Lettura (`BuildLogViewerStateAction`) e download (`DownloadLogFileAction`) passano tutti da qui. Perché uno solo:
[ADR un solo risolutore di percorsi](../adr/0003-log-viewer-single-path-resolver.md). Sorgente:
`app/Actions/Log/ResolveLogFilePathAction.php`.

Test: `cd laravel && vendor/bin/pest Modules/Activity/tests/Unit/Actions/Log/ResolveLogFilePathActionTest.php`.

## Input

| Parametro | Tipo | Note |
|---|---|---|
| `$relativePath` | `string` | percorso scelto nella pagina, relativo alla cartella dei log (`reports/rejected/daily.log`) |
| `$baseDirectory` | `?string` | cartella base; `null` = `storage_path('logs')` (risolta da `ResolveLogDirectoryAction` con `realpath`) |

## Output

- `ResolvedLogFileData{absolutePath, relativePath}`: percorso reale e percorso relativo normalizzato con `/`.

## Invarianti

`ResolveLogFilePathAction` e' **deprecata**: ha lo stesso codice di `GetLogFilePathAction` (verificato con `diff` il
2026-12-26: cambiano il nome della classe, il docblock e la gemella `ResolveLogDirectoryAction` al posto di
`GetLogDirectoryAction`), non ha chiamanti in `app/` e il prefisso `Resolve*` e' vietato
dall'[ADR Xot 0016](../../../Xot/docs/adr/0016-action-names-get-not-resolve.md). Le invarianti `ACTIVITY-LOGFILE-INV-1` ... `-INV-5`
sono definite una volta sola, nel contratto canonico [get-log-file-path-action.md](get-log-file-path-action.md)
(`ContractInvariantsAreProvenTest`: un ID, un contratto). Il test `tests/Unit/Actions/Log/ResolveLogFilePathActionTest.php`
porta ancora quei group e prova questa classe.

## Effetti collaterali

- Nessuno: solo `realpath()` e `is_file()` sul filesystem.

## Errori

- `InvalidLogFileException` con fabbriche distinte: `invalidPath`, `notALogFile`, `notFound`, `outsideLogDirectory`,
  `baseDirectoryMissing`. I chiamanti mostrano all'utente un messaggio generico, senza ripetere il percorso.

## Non fa

- Non verifica i permessi dell'utente: lo fa `AuthorizeLogAccessAction`, prima.
- Non legge né apre il file: lettura a coda in `ReadLogTailAction`, download in `DownloadLogFileAction`.
- Non elenca i file: `ListLogFilesAction`.
- Non accetta estensioni diverse da `.log` "per comodità" (`.txt`, `.gz`): allargare la lista è una decisione di sicurezza.
