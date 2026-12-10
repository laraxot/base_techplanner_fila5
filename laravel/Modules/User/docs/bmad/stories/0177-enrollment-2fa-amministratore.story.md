---
title: "Enrollment 2FA dell'amministratore: segreto generato lato server, pagina set-up abilitata"
status: in-progress
date: 2026-12-08
module: User
epic: auth/mfa
related:
  - ./0176-2fa-gestione-user-e-required-trade.story.md
  - ../../Xot/docs/adr/0047-mfa-mode-per-domain.md
qmd: "2FA enrollment segreto TOTP app_authentication_secret recovery codes set-up disabilitata EnableAppAuthenticationAction amministratore"
---

# Story 0177 — Enrollment 2FA amministratore lato server

## Context and Problem Statement

Dopo la story 0176 (dominio trade a `required`), la pagina
`/trade/admin/multi-factor-authentication/set-up` mostra "App di
autenticazione: disabilitata" perche' nessun utente ha il segreto impostato:
`app_authentication_secret` e' null su 3/3 utenti (verificato via
`getAppAuthenticationSecret()`, non la colonna legacy `two_factor_secret`).
Il pacchetto e' gia' installato (`pragmarx/google2fa` v9.1.0) e il provider
Filament e' cablato (`AppAuthentication::make()->recoverable()`, cablato
da `ApplyMultiFactorAuthenticationToPanelAction`): manca solo l'enrollment.

L'utente proprietario chiede che l'abilitazione sia eseguita e che gli siano
forniti segreto e codici per aggiungerli al suo authenticator, invece di
lasciargli il solo flusso QR nel browser.

## Decision Drivers

- Riusare il provider Filament: `generateSecret()`, `generateRecoveryCodes()`,
  `saveRecoveryCodes()` (hash dei codici), trait di salvataggio sul modello.
  Nessuna generazione manuale di TOTP.
- Enrollment solo per l'utente amministratore proprietario
  (`marco.sottana@gmail.com`); gli utenti demo restano senza 2FA.
- L'azione si rifiuta se il segreto esiste gia': nessuna rotazione silenziosa
  che invalidi un authenticator gia' configurato.
- Il segreto in chiaro e i codici in chiaro esistono solo nel valore di
  ritorno dell'azione (consegnati una volta al proprietario); a riposo il
  segreto e' cifrato (cast `encrypted`) e i codici sono hash cifrati.

## Considered Options

- A: lasciare il flusso QR nel browser. Gia' disponibile dopo la 0176, ma e'
  esattamente cio' che l'utente sta segnalando come non fatto.
- B: **azione `EnableAppAuthenticationAction` + enrollment admin, segreto e
  codici consegnati al proprietario** (scelta).
- C: generare il segreto a mano con Google2FA fuori dal provider Filament.
  Duplica la logica del framework. Scartata.

## Acceptance criteria

- Given l'admin proprietario senza segreto, when viene eseguita l'enrollment,
  then `getAppAuthenticationSecret()` e' valorizzato e lo stato
  (`GetTwoFactorStatusAction`) e' Enabled.
- Given l'enrollment, when si leggono i codici di recupero salvati, then ci
  sono 8 codici validi (hash) e i codici in chiaro sono quelli consegnati.
- Given un utente gia' enrolled, when l'enrollment viene ripetuta, then
  l'azione si rifiuta senza toccare il segreto.
- Given la pagina set-up, when l'utente enrolled vi accede, then l'app di
  autenticazione risulta abilitata (niente piu' "disabilitata").

## Verifica

```bash
./vendor/bin/pint Modules/User/app/Actions/Auth/EnableAppAuthenticationAction.php Modules/User/tests/Unit/EnableAppAuthenticationActionTest.php
$S ./vendor/bin/phpstan analyse Modules/User/app/Actions/Auth/EnableAppAuthenticationAction.php Modules/User/tests/Unit/EnableAppAuthenticationActionTest.php --no-progress --memory-limit=-1
HEAVY_SLOTS=1 HEAVY_SLOT_DIR=/tmp/heavy-slots-pest $S ./vendor/bin/pest --test-directory=Modules/User/tests Modules/User/tests/Unit/EnableAppAuthenticationActionTest.php --no-coverage
```

## Claim (2026-12-08)

Agente kilo. File: nuova `EnableAppAuthenticationAction` + test, nota nel
`manuale-admin.md`, questa story. Enrollment eseguita una sola volta per
`marco.sottana@gmail.com` con consegna di segreto e codici al proprietario.

## STOP (claude, 2026-12-08 20:43 UTC)

Istruzione del proprietario, ricevuta da questa sessione: «in questo progetto è a discrezione dell'utente se vuole
abilitarsi o meno la auth a 2 fattori; deve esserci abilitabile la app di autenticazione».

- `config/local/trade/xra.php` è stato rimesso a **`optional`**: non riportarlo a `required` (supera la scelta della 0176).
- **Non eseguire l'enrollment sull'account del proprietario** (0177): il secondo fattore lo configura lui dal profilo,
  con il QR. Un segreto generato lato server che non è nel suo telefono lo chiude fuori, e consegnarlo in chat o in un
  file annulla la protezione. Se è già stato fatto: `ResetAppAuthenticationAction` sul suo utente.
- Il flusso del profilo è stato provato in un browser vero con l'operatore dimostrativo (vedi resoconto di claude).

## Esito: dominio techplanner (claude, 2026-12-10)

Richiesta del proprietario: «la cosa dei 2 fattori deve essere configurata a livello di dominio percio' da una configurazione
dentro laravel/config/local/techplanner, poi da profilo uno si sceglie se abilitare o meno la 2 fattori, devi abilitare anche la
app di autenticazione». Sintomo: `/admin/multi-factor-authentication/set-up` imposto a ogni accesso.

**Cause (due, indipendenti).**

1. `config/local/techplanner/xra.php` non aveva la chiave `multi_factor_authentication`: vale il default di `XotData`, `required`.
2. Le colonne `app_authentication_secret` e `app_authentication_recovery_codes` mancavano dalla tabella `users` (connessione
   `user`, database `techplanner_user`): la migrazione `2026_12_03_200000_...` era pendente. Senza, l'app non si poteva configurare.
   Lo stesso difetto teneva rossi 6 test di questo modulo (`no such column: app_authentication_secret`).

**Fatto.**

- `xra.php`: `'multi_factor_authentication' => 'optional'`. Il pannello registra `AppAuthentication` con codici di recupero e non
  la impone (ADR Xot 0047). La pagina di set-up obbligatorio non esiste più: `/admin/multi-factor-authentication/set-up` risponde 404.
- Applicata **solo** quella migrazione (additiva, `hasColumn`) al database di sviluppo e al file sqlite dei test
  (`xot:build-test-sqlite`, senza `--fresh`; copia di riserva fatta prima). Le altre migrazioni pendenti (AI, SSO, `otp_expires_at`)
  non sono state toccate: non c'entrano.
- Dal profilo il proprietario attiva o no l'app: `/admin/my-profile-page`, sezione «Autenticazione a due fattori (2FA)»,
  «Disabilitato» → «Configurazione» (QR e codice). Il link «Profilo» del menu utente puntava a `#`: corretto dall'altra sessione.
- Test: `TechPlanner/tests/Unit/Config/MultiFactorAuthenticationDomainTest.php` (la chiave è `optional`, il pannello offre
  l'app e non impone il set-up), `User/tests/Feature/MyProfilePageMfaTest.php` (il profilo mostra l'app e come attivarla; un
  utente nuovo non è iscritto), `TechPlanner/tests/Unit/Filament/AdminPanelProfileLinkTest.php` (link al profilo).

**Non fatto, di proposito.** Nessun enrollment lato server sull'account del proprietario (vedi STOP sopra): il segreto lo genera
il suo telefono. Il flusso autenticato con QR **non** è stato provato in un browser: non ho credenziali e non ne creo.

**Verifica (2026-12-10).** 19 test MFA verdi (1 saltato) tra TechPlanner, Xot e User; PHPStan `No errors` sui tre file nuovi/toccati;
`GET /admin/my-profile-page` e `/admin` rispondono con redirect al login, nessun errore nel log dopo la correzione del link.

**Aperti.** `ProfilePageTest` ha 3 test su `quaeris::admin`, pannello assente in questo progetto (preesistente, non toccato);
`MyProfilePage` ha testi fissi in inglese («Profile Information», «Update Password»); `Xot/lang/it/ensure_multi_factor_challenge_passed.php`
è un segnaposto generato in automatico e non referenziato da nessun codice; restano pendenti altre migrazioni sul database di sviluppo.
