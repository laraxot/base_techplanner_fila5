---
status: accepted
date: 2026-12-02
decision-makers:
  - architecture
module: Xot
title: "Autenticazione a due fattori dei pannelli scelta per dominio (xra.php)"
type: decision
qmd: "ADR Xot 0047 MFA multi factor authentication due fattori dominio xra.php disabled optional required XotBasePanelProvider ApplyMultiFactorAuthenticationToPanelAction"
related:
  - ../bmad/stories/0182-mfa-configurabile-per-dominio.story.md
  - 0049-mfa-challenge-on-every-panel-entry.md
---

# Autenticazione a due fattori dei pannelli scelta per dominio

## Contesto

`XotBasePanelProvider` e' la base di tutti i pannelli Filament di tutti i progetti Laraxot. Dal 2026-12-01 registrava
l'MFA (app TOTP) come obbligatoria per tutti: in PTVX ogni utente finiva su `/<modulo>/admin/multi-factor-authentication/set-up`
prima di poter lavorare, mentre per altri progetti la stessa scelta e' un requisito di sicurezza.

## Driver della decisione

- La politica di accesso e' del dominio, non del codice condiviso.
- Chi non configura nulla non deve perdere sicurezza (default invariato).
- Un solo punto di applicazione per tutti i pannelli; valori tipizzati, errore chiaro se sbagliati.

## Alternative scartate

- **Togliere la riga dal pannello base**: spegne l'MFA anche dove e' richiesta.
- **Override di `panel()` in ogni PanelProvider PTVX**: duplicazione, ogni nuovo pannello la dimentica.
- **Booleano `mfa_required`**: non distingue "spenta" da "facoltativa".

## Decisione

- Chiave `multi_factor_authentication` in `config/local/<dominio>/xra.php`: `disabled` | `optional` | `required`.
- Letta da `XotData::$multi_factor_authentication` come `MultiFactorAuthenticationModeEnum`, default `Required`.
- `ApplyMultiFactorAuthenticationToPanelAction` la applica al pannello: `Disabled` non registra provider
  (nessuna rotta di set-up, nessuna challenge al login), `Optional` registra il provider senza obbligo, `Required` lo impone.
- PTVX: `disabled` (accesso interno di dipendenti PA, nessuna app TOTP prevista).
- Trade (dominio `local/trade`, sviluppo/screenshot): `optional` in
  `laravel/config/local/trade/xra.php` — il reindirizzo forzato al set-up rompeva le catture
  dei manuali (#82/#83/#90). Con ordini reali o accesso fuori dalla rete di casa si passa a `required`.

## Conseguenze

- Ogni dominio sceglie con una riga di config; nessun progetto cambia comportamento senza volerlo.
- `BaseUser` resta pronto (`HasAppAuthentication*`): riattivare e' solo config.
- `optional` si attiva dalla pagina profilo, che `XotBasePanelProvider` registra (`->profile(EditProfile::class)`).
- Con `optional` e `required` la tabella `users` deve avere `app_authentication_secret` e
  `app_authentication_recovery_codes` (migrazione User `2026_12_03_200000_...`, module_user_fila5#125): senza, la
  configurazione dell'app fallisce e con `required` si resta fuori da tutti i pannelli.
- `XotData::$multi_factor_authentication` porta `#[WithCast(EnumCast::class)]`: `make()` gira anche durante la
  registrazione dei provider, prima dei cast globali di laravel-data, e senza cast la chiave in `xra.php` mandava in 500
  tutto il sito («Cannot assign string to property», visto il 2026-12-04 su base_trade_fila5; test
  `Xot/tests/Unit/Datas/XotDataMultiFactorModeTest.php`).
- Con `optional` chi ha attivato l'MFA deve comunque inserire il codice da qualunque ingresso: ADR 0049.

## Conferma

- In revisione: un `->multiFactorAuthentication(...)` scritto direttamente in un PanelProvider si respinge con rimando a questo ADR.

## Verifica

- `cd laravel && vendor/bin/pest Modules/Xot/tests/Unit/Actions/Panel/ApplyMultiFactorAuthenticationToPanelActionTest.php`
  (`Modules/Xot/app/Actions/Panel/ApplyMultiFactorAuthenticationToPanelAction.php`, `Modules/Xot/app/Enums/MultiFactorAuthenticationModeEnum.php`).
- `php artisan route:list --path=multi-factor` in PTVX: nessuna rotta.
