---
title: "Contratto di framework — MFA facoltativa nel dominio TechPlanner"
type: framework-contract
contract: "config/local/techplanner/xra.php"
module: TechPlanner
status: active
created: 2026-12-26
updated: 2026-12-26
qmd: "TechPlanner MFA facoltativa xra.php app di autenticazione profilo menu pannello admin"
---

# MFA facoltativa nel dominio TechPlanner

Applicazione al dominio TechPlanner dell'[ADR Xot 0047](../../../Xot/docs/adr/0047-mfa-mode-per-domain.md) (modalità MFA
per dominio) e della story [User 0177](../../../User/docs/bmad/stories/0177-enrollment-2fa-amministratore.story.md).
Scritto il 2026-12-26 dai test che portavano già questi group senza un contratto.

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| TECHPLANNER-MFA-OPTIONAL-INV-1 | Il dominio techplanner dichiara MFA `optional` (`tests/Unit/Config/MultiFactorAuthenticationDomainTest.php`). | `TECHPLANNER-MFA-OPTIONAL-INV-1` |
| TECHPLANNER-MFA-OPTIONAL-INV-2 | Con la modalità del dominio il pannello offre l'app di autenticazione e non impone mai il set-up. | `TECHPLANNER-MFA-OPTIONAL-INV-2` |
| TECHPLANNER-MFA-PROFILE-LINK-INV-1 | La voce «profilo» del menu del pannello admin porta alla pagina che gestisce il secondo fattore, non a `#` (`tests/Unit/Filament/AdminPanelProfileLinkTest.php`). | `TECHPLANNER-MFA-PROFILE-LINK-INV-1` |
