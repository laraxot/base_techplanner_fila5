---
<<<<<<< HEAD
title: "Indice contratti — Notify"
type: index
status: active
module: Notify
created: 2026-11-23
updated: 2026-11-26
qmd: "notify contracts index"
---

<!-- File: docs/contracts/index.md · inventario machine-readable. -->

# Indice dei contratti — Notify

Inventario completo in [INDEX.md](INDEX.md) (tabella operazione → contratto → classe →
invarianti). Formato: [README.md](README.md); template: [_template.md](_template.md).

## Contratti (54)

### Orchestrazione e template

- [build-mail-message-action.md](build-mail-message-action.md)
- [determine-seasonal-content-view-path-action.md](determine-seasonal-content-view-path-action.md)
- [notification-manager.md](notification-manager.md)
- [notify-theme-attachment-pdf.md](notify-theme-attachment-pdf.md)
- [notify-theme-get.md](notify-theme-get.md)
- [render-notification-template-string-action.md](render-notification-template-string-action.md)
- [send-appointment-notification-action.md](send-appointment-notification-action.md)
- [send-notification-action.md](send-notification-action.md)
- [send-notification-to-recipient-action.md](send-notification-to-recipient-action.md)
- [send-record-notification-action.md](send-record-notification-action.md)
- [send-records-notification-action.md](send-records-notification-action.md)

### Mail

- [check-mail-dns-action.md](check-mail-dns-action.md)
- [create-mailjet-transport-action.md](create-mailjet-transport-action.md)
- [get-mail-layout-action.md](get-mail-layout-action.md)
- [handle-mailjet-events-action.md](handle-mailjet-events-action.md)
- [process-inbound-mail-action.md](process-inbound-mail-action.md)
- [send-duocircle-mail-action.md](send-duocircle-mail-action.md)
- [send-mail-action.md](send-mail-action.md)
- [send-mailtrap-mail-action.md](send-mailtrap-mail-action.md)
- [smtp-mail-send-action.md](smtp-mail-send-action.md)
- [try-duocircle-mail-action.md](try-duocircle-mail-action.md)
- [try-mail-action.md](try-mail-action.md)

### SMS

- [esendex-send-action.md](esendex-send-action.md)
- [format-sms-message-action.md](format-sms-message-action.md)
- [netfun-send-action.md](netfun-send-action.md)
- [normalize-phone-number-action.md](normalize-phone-number-action.md)
- [send-agiletelecom-sms-action.md](send-agiletelecom-sms-action.md)
- [send-agiletelecom-sms-v1-action.md](send-agiletelecom-sms-v1-action.md)
- [send-agiletelecom-sms-v2-action.md](send-agiletelecom-sms-v2-action.md)
- [send-gammu-sms-action.md](send-gammu-sms-action.md)
- [send-netfun-sms-action.md](send-netfun-sms-action.md)
- [send-nexmo-sms-action.md](send-nexmo-sms-action.md)
- [send-plivo-sms-action.md](send-plivo-sms-action.md)
- [send-sms-action.md](send-sms-action.md)
- [send-sms-factor-sms-action.md](send-sms-factor-sms-action.md)
- [send-twilio-sms-action.md](send-twilio-sms-action.md)
- [sms-normalize-phone-number-action.md](sms-normalize-phone-number-action.md)

### Push

- [log-simulated-push-delivery-action.md](log-simulated-push-delivery-action.md)
- [schedule-push-notification-action.md](schedule-push-notification-action.md)
- [send-push-to-all-users-action.md](send-push-to-all-users-action.md)
- [send-push-to-device-action.md](send-push-to-device-action.md)
- [send-push-to-devices-action.md](send-push-to-devices-action.md)
- [send-push-to-platform-action.md](send-push-to-platform-action.md)
- [send-push-to-topic-action.md](send-push-to-topic-action.md)
- [send-push-with-targeting-action.md](send-push-with-targeting-action.md)
- [send-push-with-template-action.md](send-push-with-template-action.md)
- [send-scheduled-push-notification-action.md](send-scheduled-push-notification-action.md)

### Telegram

- [send-botman-telegram-action.md](send-botman-telegram-action.md)
- [send-nutgram-telegram-action.md](send-nutgram-telegram-action.md)
- [send-official-telegram-action.md](send-official-telegram-action.md)

### WhatsApp

- [send-360dialog-whatsapp-action.md](send-360dialog-whatsapp-action.md)
- [send-facebook-whatsapp-action.md](send-facebook-whatsapp-action.md)
- [send-twilio-whatsapp-action.md](send-twilio-whatsapp-action.md)
- [send-vonage-whatsapp-action.md](send-vonage-whatsapp-action.md)

## Note

- [modelwithstatuscontract.md](modelwithstatuscontract.md) — rinvio a `Modules\Xot\Contracts\ModelWithStatusContract` (`type: note`).
=======
title: "INDEX — Notify"
type: index
status: active
created: 2026-11-23
updated: 2026-11-23
decision-makers: []
qmd: "notify index contracts"
---

<!-- File: docs/contracts/INDEX.md · formato MADR breve. -->

# <!-- Titolo: indice operativo Notify -->

Elenco operativo dei contract comportamentali del modulo Notify.

| Operazione | Contract | Classe | Invarianti |
|---|---|---|---|
| Gestione stati modello | [modelwithstatuscontract](modelwithstatuscontract.md) | `Modules\Xot\Contracts\ModelWithStatusContract` | NOTIFY-INV-1 |

(End of file - total 16 lines)
>>>>>>> laraxot/dev
