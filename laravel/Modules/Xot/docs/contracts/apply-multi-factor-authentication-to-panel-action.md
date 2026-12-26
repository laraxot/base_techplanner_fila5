---
title: "Contratto — ApplyMultiFactorAuthenticationToPanelAction"
type: contract
action: "Modules\\Xot\\Actions\\Panel\\ApplyMultiFactorAuthenticationToPanelAction"
module: Xot
status: active
created: 2026-12-26
updated: 2026-12-26
qmd: "contratto MFA modalita' dominio disabled optional required pannello Filament AppAuthentication xra.php"
---

# ApplyMultiFactorAuthenticationToPanelAction

Contratto di comportamento (regola: `Modules/Xot/docs/rules/action-behavioral-contract.md`). Sorgente:
`app/Actions/Panel/ApplyMultiFactorAuthenticationToPanelAction.php`. Perché: [ADR 0047](../adr/0047-mfa-mode-per-domain.md)
(modalità MFA per dominio). Scritto il 2026-12-26 dai test che portavano già i group `XOT-MFA-MODE-INV-*` senza un contratto.

## Input

- `Panel $panel`: il pannello Filament da configurare.
- `MultiFactorAuthenticationModeEnum $mode`: la modalità del dominio, letta da `XotData::make()->multi_factor_authentication`
  (chiave `multi_factor_authentication` di `xra.php`; default `Required`).

## Output

- Lo stesso `Panel`: invariato con `Disabled`; altrimenti con il provider `AppAuthentication::make()->recoverable()` e
  `isRequired` uguale a `$mode->isRequired()`.

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| XOT-MFA-MODE-INV-1 | `disabled` non registra provider MFA (nessuna rotta di set-up, nessun codice al login); `optional` registra l'app di autenticazione senza imporre il set-up; `required` la registra e impone il set-up. | `XOT-MFA-MODE-INV-1` |
| XOT-MFA-MODE-INV-2 | Un dominio senza la chiave resta sul default a monte, `required`; le stringhe di `xra.php` si mappano sulle modalità. | `XOT-MFA-MODE-INV-2` |
| XOT-MFA-MODE-INV-3 | Un valore sconosciuto fallisce in modo esplicito (`ValueError`) invece di spegnere l'MFA in silenzio. | `XOT-MFA-MODE-INV-3` |
| XOT-MFA-MODE-INV-4 | `XotData` converte la stringa di `xra.php` nell'enum anche senza i cast globali di laravel-data. | `XOT-MFA-MODE-INV-4` |

## Effetti collaterali

- Solo la configurazione dell'oggetto `Panel` in memoria; nessuna scrittura, nessuna query.

## Errori

- Nessuno nell'Action; il valore non valido fallisce prima, nella conversione in `MultiFactorAuthenticationModeEnum`
  (INV-3).

## Non fa

- Non sceglie la modalità: la decide il dominio in `xra.php` (ADR 0047).
- Non chiede il codice a ogni ingresso nel pannello: lo fa `EnsureMultiFactorChallengePassedMiddleware`
  ([ADR 0049](../adr/0049-mfa-challenge-on-every-panel-entry.md)).
- Non gestisce l'attivazione dal profilo: vedi [main-panel-multi-factor-authentication.md](main-panel-multi-factor-authentication.md).
