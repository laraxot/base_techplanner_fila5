---
title: "Contratto di framework — MFA del pannello principale e del profilo"
type: framework-contract
contract: "Modules\\Xot\\Providers\\Filament\\XotBaseMainPanelProvider"
module: Xot
status: active
created: 2026-12-26
updated: 2026-12-26
qmd: "MFA facoltativa pannello principale profilo multiFactorAuthenticationForm xra.php optional"
---

# MFA del pannello principale e del profilo

Cosa garantisce Xot perché la modalità MFA del dominio ([ADR 0047](../adr/0047-mfa-mode-per-domain.md)) valga anche nel
pannello principale e sia gestibile dal profilo. Scritto il 2026-12-26 dai test di
`tests/Unit/Providers/MainPanelMultiFactorAuthenticationTest.php`, che portavano già i group senza un contratto.

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| XOT-MFA-OPTIONAL-INV-1 | `XotBaseMainPanelProvider` applica la modalità MFA del dominio come i pannelli dei moduli (`ApplyMultiFactorAuthenticationToPanelAction` con `XotData::make()->multi_factor_authentication`). | `XOT-MFA-OPTIONAL-INV-1` |
| XOT-MFA-OPTIONAL-INV-2 | La pagina profilo `MyProfilePage` espone lo schema di gestione MFA (`multiFactorAuthenticationForm` tra i form e nella vista). | `XOT-MFA-OPTIONAL-INV-2` |
| XOT-MFA-OPTIONAL-INV-3 | Il dominio `personale2022` dichiara MFA `optional` nel suo `xra.php`. | `XOT-MFA-OPTIONAL-INV-3` |
| XOT-MFA-OPTIONAL-INV-4 | Il dominio TechPlanner dichiara MFA `optional` nel suo `xra.php`. | `XOT-MFA-OPTIONAL-INV-4` |

## Non fa

- INV-3 e INV-4 controllano la configurazione di due progetti ospite dentro un test del modulo condiviso: è debito
  rispetto alla regola dei moduli agnostici, non una promessa di Xot verso gli altri progetti.
