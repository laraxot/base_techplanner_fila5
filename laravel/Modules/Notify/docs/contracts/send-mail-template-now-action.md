---
title: "Contratto — SendMailTemplateNowAction"
type: contract
action: "Modules\\Notify\\Actions\\Mail\\SendMailTemplateNowAction"
module: Notify
status: accepted
tags: [contract, action, notify, mail, spatie, mail-template, test-cluster]
created: 2026-12-11
updated: 2026-12-11
---

# SendMailTemplateNowAction

Contratto di comportamento (regola: `Modules/Xot/docs/rules/action-behavioral-contract.md`).
Sorgente: `app/Actions/Mail/SendMailTemplateNowAction.php`. Usata dalla pagina unica di prova email
del cluster Test (`SendSpatieEmailPage`). Story: `docs/stories/unify-test-email-pages.story.md`.

## Input

- `Model $record`: modello i cui attributi riempiono i placeholder Mustache del template.
- `string $slug`: slug del `MailTemplate` (spatie/laravel-database-mail-templates).
- `string $recipient`: destinatario.
- `?string $mailer`: chiave di `config('mail.mailers')`; `null` = `config('mail.default')`.
- `array<string, mixed> $data`: dati extra uniti ai placeholder.

## Output

- `array{mailer: string, recipient: string, message_id: string|null}`: esito dell'invio accettato
  dal trasporto.

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| NOTIFY-MAILNOW-INV-1 | L'invio e' sincrono: nessun job in coda, anche se `RecordNotification` e' `ShouldQueue`. | `SendMailTemplateNowActionTest` «sends synchronously…» |
| NOTIFY-MAILNOW-INV-2 | Mailer non presente in `config('mail.mailers')` → `InvalidArgumentException` che elenca i mailer disponibili. | «rejects a mailer that is not configured…» |
| NOTIFY-MAILNOW-INV-3 | Destinatario vuoto → `InvalidArgumentException`. | «rejects an empty recipient» |
| NOTIFY-MAILNOW-INV-4 | Un errore del trasporto (SMTP 535, SES, ...) risale al chiamante, non viene inghiottito. | «lets a transport failure reach the caller…» |
| NOTIFY-MAILNOW-INV-5 | Il messaggio e' costruito da `RecordNotification::toMail()` (stesso codice del percorso di produzione). | (sorgente) |

## Effetti collaterali

- Invio reale tramite il mailer scelto.
- Quelli di `SpatieEmail`: `MailTemplate::firstOrCreate()` per uno slug nuovo, `counter + 1`,
  aggiornamento della colonna `params`.

## Errori

- `InvalidArgumentException` (INV-2, INV-3); eccezioni del trasporto Symfony Mailer (INV-4).

## Non fa

- Non accoda e non ritenta: e' pensata per le prove, dove l'errore va mostrato subito.
- Non sostituisce `SendRecordNotificationAction`, che resta il percorso (in coda) di produzione.
