---
title: "Contratto di framework — guardie statiche di Xot"
type: framework-contract
contract: "Modules\\Xot"
module: Xot
status: active
created: 2026-12-26
updated: 2026-12-26
qmd: "guardie statiche docblock unico suffisso Contract navigationIcon setting page config name SheetsExport maatwebsite retention log"
---

# Guardie statiche di Xot

Regole del codice e della configurazione che Xot fa rispettare con un test e un ID di invariante. Non sono Action: ognuna
nasce da un ADR o da una story, citati per riga. Scritto il 2026-12-26 dai test che portavano già questi group senza un
contratto (`ContractInvariantsAreProvenTest`).

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| XOT-CLASS-DOCBLOCK-INV-1 | Sopra una classe c'è un solo docblock con le tag: un secondo docblock (es. solo `@see`) stacca `@property`, `@method`, `@mixin` del primo; un docblock senza tag seguito da un altro resta ammesso ([ADR 0054](../adr/0054-docblock-di-classe-scopo-e-see-in-un-solo-blocco.md), `tests/Unit/Architecture/ClassDocblockIsSingleTest.php`). | `XOT-CLASS-DOCBLOCK-INV-1` |
| XOT-CONTRACT-NAMING-INV-1 | Nessuna interfaccia del codice di produzione finisce con `Interface` e non esistono cartelle `Interfaces`: un patto si chiama `<Nome>Contract` e vive in `app/Contracts/` ([ADR 0046](../adr/0046-contracts-suffix-contract-not-interface.md), `tests/Unit/Architecture/NoInterfaceSuffixTest.php`). | `XOT-CONTRACT-NAMING-INV-1` |
| XOT-NAVIGATION-NAMING-INV-1 | Le sottoclassi `XotBase*` non dichiarano `$navigationIcon`: l'icona viene dalle traduzioni ([ADR 0050](../adr/0050-view-per-convenzione-mai-dichiarata.md), `tests/Unit/Filament/XotBaseSubclassesDoNotDeclareNavigationIconTest.php`). | `XOT-NAVIGATION-NAMING-INV-1` |
| XOT-SETTING-PAGE-CONFIG-NAME-INV-0 | Le pagine delle impostazioni vengono trovate e sono classi distinte (precondizione di INV-1). | `XOT-SETTING-PAGE-CONFIG-NAME-INV-0` |
| XOT-SETTING-PAGE-CONFIG-NAME-INV-1 | Ogni pagina delle impostazioni scrive nel file di config del tenant che la Data del suo modulo dichiara (`tenantConfigName()`), non nel nome del modulo: altrimenti scrive in un file che nessuno legge (`tests/Unit/Filament/Pages/SettingPageWritesWhereItReadsTest.php`, caso Cms #239). | `XOT-SETTING-PAGE-CONFIG-NAME-INV-1` |
| XOT-SHEETS-EXPORT-COMPAT-INV-1 | `SheetsExport` (multi-foglio) vale come `Export` con maatwebsite/excel 4 ([story 0184](../bmad/stories/0184-sheets-export-maatwebsite-3x.story.md)). | `XOT-SHEETS-EXPORT-COMPAT-INV-1` |
| XOT-SHEETS-EXPORT-COMPAT-INV-2 | Con maatwebsite/excel 3.x, dove `Concerns\Export` manca, la classe si carica comunque ed è un `WithMultipleSheets`. | `XOT-SHEETS-EXPORT-COMPAT-INV-2` |
| XOT-LOG-RETENTION-INV-1 | La potatura dei log di accesso (`model:prune` di `AuthenticationLog`) è schedulata una volta sola (`tests/Unit/Deploy/LogRetentionScheduleTest.php`). | `XOT-LOG-RETENTION-INV-1` |
| XOT-LOG-RETENTION-INV-2 | La pulizia dell'activity log è schedulata una volta sola e con `--force`: senza, il comando chiede conferma e dallo scheduler non cancella nulla. | `XOT-LOG-RETENTION-INV-2` |
| XOT-LOG-RETENTION-INV-3 | La conservazione configurata è quella del requisito: `activitylog.delete_records_older_than_days` = 365, `user.retention.authentication_log_days` almeno 1. | `XOT-LOG-RETENTION-INV-3` |

## Non fa

- Non sostituisce gli ADR citati: dice solo quale test fallisce se la regola viene violata.
