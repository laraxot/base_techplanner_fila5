---
title: "Contratto — DownloadLogFileAction"
type: contract
module: Activity
owner: Activity
status: accepted
created: 2026-11-24
updated: 2026-11-26
action: "Modules\Activity\Actions\Log\DownloadLogFileAction"
tags: [contract, action, log-viewer, download, filesystem]
qmd: "contract DownloadLogFileAction activity log download file BinaryFileResponse streaming storage logs"
related:
  - ../adr/0003-log-viewer-single-path-resolver.md
<<<<<<< HEAD
  - resolve-log-file-path-action.md
=======
  - get-log-file-path-action.md
>>>>>>> laraxot/dev
  - ../../app/Actions/Log/DownloadLogFileAction.php
  - ../../tests/Unit/Actions/Log/DownloadLogFileActionTest.php
---

# DownloadLogFileAction

<<<<<<< HEAD
Risposta HTTP di download per un file di log scelto dall'utente (azione Filament di download della pagina `LogViewer`). Il percorso passa da `ResolveLogFilePathAction` (`app/Actions/Log/DownloadLogFileAction.php`, riga 31).
=======
Risposta HTTP di download per un file di log scelto dall'utente (azione Filament di download della pagina `LogViewer`). Il percorso passa da `GetLogFilePathAction` (`app/Actions/Log/DownloadLogFileAction.php`, riga 31).
>>>>>>> laraxot/dev

Test: `cd laravel && vendor/bin/pest Modules/Activity/tests/Unit/Actions/Log/DownloadLogFileActionTest.php`.

## Input

- `string $file`: percorso relativo alla cartella dei log (`storage/logs`), come lo tiene la pagina.

## Output

- `BinaryFileResponse`: nome file = percorso relativo con `/` sostituito da `_` (`reports/252/daily.log` diventa `reports_252_daily.log`), `Content-Type: text/plain; charset=UTF-8`.

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| ACTIVITY-LOGDOWNLOAD-INV-1 | Il file completo arriva come `BinaryFileResponse` (letto a blocchi dal disco, non in memoria ne' in base64), `text/plain`, con nome senza barre. | ACTIVITY-LOGDOWNLOAD-INV-1 |
<<<<<<< HEAD
| ACTIVITY-LOGDOWNLOAD-INV-2 | Il percorso passa da `ResolveLogFilePathAction`: file fuori dalla cartella dei log, inesistenti, non `.log`, vuoti o assoluti sono rifiutati con `InvalidLogFileException`. | ACTIVITY-LOGDOWNLOAD-INV-2 |
=======
| ACTIVITY-LOGDOWNLOAD-INV-2 | Il percorso passa da `GetLogFilePathAction`: file fuori dalla cartella dei log, inesistenti, non `.log`, vuoti o assoluti sono rifiutati con `InvalidLogFileException`. | ACTIVITY-LOGDOWNLOAD-INV-2 |
>>>>>>> laraxot/dev

## Effetti collaterali

- Nessuna scrittura. Il file viene letto quando la risposta e' inviata, non in questa Action.

## Errori

<<<<<<< HEAD
- `InvalidLogFileException`, propagata da `ResolveLogFilePathAction` e non catturata: la pagina e la pagina Folio rispondono 404.
=======
- `InvalidLogFileException`, propagata da `GetLogFilePathAction` e non catturata: la pagina e la pagina Folio rispondono 404.
>>>>>>> laraxot/dev

## Non fa

- Non verifica l'autorizzazione: la verificano i chiamanti con `AuthorizeLogAccessAction` (la pagina chiama `AuthorizeLogAccessAction` in `canAccess()` e la ripete anche dentro l'azione di download).
- Non usa il download di Livewire (`response()->streamDownload` dentro un componente): quello legge tutto il file in memoria e lo codifica in base64.
- Non comprime e non taglia il file: il download e' sempre il file intero (la pagina ne mostra solo la coda).
- Se il file sparisce tra la risoluzione e l'invio vale il comportamento di Symfony (non verificato).

## Riconciliazione documentale (2026-11-27)

Questo file aveva un conflitto Git irrisolto. La base è la variante più recente del contratto, con il riferimento a `app/Actions/Log/DownloadLogFileAction.php` **esistente su `dev`**; la sua semantica, i group Pest citati e gli eventuali effetti non sono stati rieseguiti in questa sessione. Il confronto con il codice e i test resta il gate ECC della story owner. [Tracciamento root #15](https://github.com/laraxot/base_ptvx_fila5/issues/15).
