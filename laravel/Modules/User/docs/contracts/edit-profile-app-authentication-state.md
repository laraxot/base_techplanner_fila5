---
title: "Contratto di framework — stato dell'app di autenticazione nel profilo"
type: framework-contract
contract: "Filament EditProfile (pannelli del personale)"
module: User
status: active
created: 2026-12-26
updated: 2026-12-26
qmd: "profilo app di autenticazione attiva pulsante attivazione EditProfile 2FA"
---

# Stato dell'app di autenticazione nel profilo

Scritto il 2026-12-26 dal test `tests/Feature/EditProfileAppAuthenticationStateTest.php`, che portava già il group senza
un contratto. Contesto: story [0177](../bmad/stories/0177-enrollment-2fa-amministratore.story.md), sezione «Esito: «App di
autenticazione disabilitata» sul profilo techplanner».

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| USER-PROFILE-APP-AUTH-STATE-INV-1 | Chi ha attivato l'app di autenticazione la vede attiva nel profilo («Hai già configurato l'app di autenticazione») e non gli vengono riproposti né lo stato «disabilitata» né il pulsante di attivazione. | `USER-PROFILE-APP-AUTH-STATE-INV-1` |
