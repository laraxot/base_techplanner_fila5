---
title: "Contratto — GetModulesNavigationItems"
type: contract
action: "Modules\\Xot\\Actions\\Filament\\GetModulesNavigationItems"
module: Xot
status: active
created: 2026-12-27
updated: 2026-12-27
qmd: "contratto navigazione moduli pannello Filament voci visibili canAdministerModule super-admin ruolo modulo::admin config icona navigation_sort"
---

# GetModulesNavigationItems

Contratto di comportamento (regola: `Modules/Xot/docs/rules/action-behavioral-contract.md`). Sorgente:
`app/Actions/Filament/GetModulesNavigationItems.php`. Il testo precedente era finito nel digest
`docs/digests/overflow-history.md`, mentre il `@contract` puntava ancora qui; riscritto il 2026-12-27 con la correzione
di BO-11 (audit UI/UX del back office, issue #447).

## Input

- Nessun input per `execute()`: legge i moduli del tenant (`GetTenantModulesAction`) e il `config/config.php` di ciascuno.
- `getCachedModuleConfigs()` legge gli stessi moduli e mette in cache per 10 minuti `module`, `module_low`, `icon`, `sort`.

## Output

- `execute()`: `array<int, NavigationItem>`, una voce per modulo con config leggibile, URL `/<modulo>/admin`, gruppo
  `Modules`, icona `icon` (default `heroicon-o-question-mark-circle`) e ordine `navigation_sort` (default 1).

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| FIL-NAVMOD-INV-1 | Un modulo senza `config.php` leggibile, o con un config che non è un array, viene saltato senza errore. | — |
| FIL-NAVMOD-INV-2 | La voce è visibile solo a chi può aprire il pannello del modulo: `UserContract::canAdministerModule()`, cioè il super-admin (come `canAccessPanel()`) o chi ha `<modulo>::admin`. Un ospite non vede nulla. | `FIL-NAVMOD-INV-2` |

## Effetti collaterali

- `getCachedModuleConfigs()` scrive nella cache la chiave `xot:navigation:modules:<md5 dei moduli>`.

## Errori

- Nessuno verso il chiamante: i moduli senza config o senza percorso del generator vengono saltati (INV-1).

## Non fa

- Non controlla che il modulo abbia davvero un pannello: la lista dei pannelli raggiungibili è
  `UserContract::getAdministrableModules()`.
