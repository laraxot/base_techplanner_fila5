---
title: "Issue #76 — Security hardening e tracciabilità degli accessi"
issue: "https://github.com/laraxot/module_quaeris_fila5/issues/76"
status: "in-progress"
owner: "Xot/User/Activity"
---

# Story — Security hardening e tracciabilità degli accessi

## User story

Come gestore della piattaforma, voglio che accessi, cookie, header e limiti di richiesta
siano protetti e verificabili, così da rispettare REQ-27 e REQ-33 senza rompere Filament,
Livewire o i client API.

## Acceptance criteria

1. Gli header di sicurezza sono presenti su web, API e pagine dei pannelli Filament.
2. Le API non ricevono il controllo CSRF destinato alle pagine web.
3. I log di autenticazione sono leggibili dal solo gestore competente e non modificabili.
4. La policy password effettiva è forte e il login/recupero password hanno rate limit.
5. Il prune dei log è schedulato senza doppia esecuzione e senza prompt interattivo.
6. La configurazione di produzione documenta cookie Secure, HttpOnly, SameSite e durata.
7. Restano tracciate separatamente le evidenze che richiedono staging/hosting o aggiornamento
   delle dipendenze; nessuna di queste viene dichiarata completata senza prova.

## Evidence map

| AC | Evidenza |
|---|---|
| 1–2 | `bootstrap/app.php`, `SecurityHeadersMiddleware`, test `Xot/tests/Unit/Http/SecurityHeadersTest.php` |
| 3 | `User/AuthenticationLogPolicy`, `ScopeAuthenticationLogsToViewerAction`, test Quaeris dedicato |
| 4 | `User/PasswordData`, rate limit Filament e `LoginWidget` |
| 5 | `routes/console.php` con `onOneServer()` e `withoutOverlapping()` |
| 6 | `config/session.php` e variabili documentate in `.env.example` |
| 7 | Issue #76: staging/browser, hosting e audit dipendenze ancora aperti |

## Non-scope

Non si forza `SESSION_SECURE_COOKIE=true` nell'esempio HTTP locale e non si aggiornano
`composer.lock` o pacchetti npm senza una revisione separata degli advisory e una run CI.

## Verification

Audit locale eseguito il 2026-12-11 sul worktree condiviso:

- `php -l` è passato su middleware, bootstrap, provider Filament, `PasswordData`, policy,
  action di isolamento e scheduler.
- La verifica statica conferma la separazione header/CSRF: `SecurityMiddleware` è sul gruppo
  `web`, `SecurityHeadersMiddleware` su `api` e sui pannelli Filament.
- `vendor/bin/pest Modules/Xot/tests/Unit/Http/SecurityHeadersTest.php` non parte: il bootstrap
  Pest si interrompe perché `laravel/tests/` non esiste; non è quindi evidenza di test verdi.
- `composer audit --locked` non ha rilevato vulnerabilità, ma termina con exit 1 per il pacchetto
  abbandonato `symplify/rule-doc-generator-contracts`; la decisione di sostituzione/upgrade va
  trattata separatamente.
- `npm audit --omit=dev` non è eseguibile nel root Laravel perché manca un lockfile npm; non si
  inventa un risultato aggregato per i package dei moduli.

Restano gate operativi o decisionali:

- prova browser su staging/sito reale degli header, CSP, Filament e Livewire;
- conferma hosting HTTPS e valori effettivi di `SESSION_SECURE_COOKIE` e della durata sessione;
- scelta e gestione del pacchetto Composer abbandonato;
- lockfile/scope npm da definire prima di rendere ripetibile un audit npm.

Nessun gate esterno viene dichiarato completato senza la relativa evidenza. Nessuna issue viene
chiusa da questa story.

## Aggiornamento 2026-12-11 — batch B2

### Contesto

L'audit dipendenze è stato rieseguito il 2026-12-11 (`composer audit --locked` da
`laravel/`): **nessun advisory aperto**; resta 1 pacchetto abbandonato dev
(`symplify/rule-doc-generator-contracts`, nessun replacement suggerito). I 25 advisory del
2026-12-01 sono rientrati con l'aggiornamento del lockfile (filament v5.12.5,
livewire v4.4.12, laravel v13.46.0 da `composer.lock`).

### Decisione

L'AC 6 (cookie di sessione documentati) è coperta dal runbook operativo
[`../../../User/docs/security-hardening-runbook.md`](../../../User/docs/security-hardening-runbook.md):
valori attesi in produzione (`SESSION_SECURE_COOKIE=true`, `SESSION_ENCRYPT=true` solo su
HTTPS), comandi di verifica degli header su sito/API/pannelli e checklist staging.
Nessun valore è stato imposto nel repo: `.env.example` resta per lo sviluppo HTTP locale.

### Implementazione

- Runbook nuovo in `Modules/User/docs/security-hardening-runbook.md` (ambiente,
  verifica header, audit composer ripetibile, punti aperti npm/abbandonato).
- Nessun codice modificato: header, throttle, password e audit sono già implementati e
  coperti dai test esistenti (`Xot/tests/Unit/Http/SecurityHeadersTest.php`,
  `Modules/Quaeris/tests/Feature/Gara/AuthenticationLogVisibilityPerCustomerTest.php`).

### Verifica (integrazione centrale)

1. Su staging/produzione: eseguire la checklist del runbook (header con `curl`,
   giro browser completo Filament/Livewire, cookie di sessione effettivi su HTTPS).
2. Decidere la sorte del pacchetto abbandonato (rimozione/upgrade del tooling dev).
3. Definire lo scope npm (lockfile) prima di dichiarare un audit npm ripetibile.
4. Aggiornare la retention dei log di accesso solo con accordo Viveracqua (#165): oggi 365
   giorni di difetto, cancellazione automatica non reversibile.
