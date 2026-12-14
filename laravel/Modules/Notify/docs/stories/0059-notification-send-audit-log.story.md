---
title: "Audit invii notifiche: salvare cosa è stato mandato, a chi e quando"
type: story
module: Notify
status: done
updated: 2026-12-14
issue: https://github.com/laraxot/base_techplanner_fila5/issues/441
related:
  - 0058-esito-invio-notifiche-in-blocco.story.md
  - 0010-notification-audit-at-dispatch.md
  - ../../TechPlanner/docs/stories/0016-email-clienti-dal-web.story.md
---

# Audit invii notifiche per destinatario

## Segnalazione (Marco, 14/12/2026)

Da `techplanner/admin/clients`, quando si invia una mail/notifica, bisogna salvare che email è stata mandata e quando.
Gap: esisteva solo il feedback UI "messe in coda" (story 0058), ma nessun audit persistente per destinatario.

## Contesto (second brain)

- Flusso: `SendRecordsNotificationBulkAction` → `SendRecordsNotificationAction` → `SendRecordNotificationAction` → `RecordNotification` (queued).
- `NotificationLog` esiste già (notifiable morph, channel, status, template_id/data/metadata, sent_at/...) ma non veniva scritto in fase di invio.
- Tracking open/click già presente (`NotificationTrackingController`).

## Decisione

- Scrivere un `NotificationLog` in `SendRecordNotificationAction` per ogni canale effettivamente messo in coda.
- Non scrivere log per canali saltati (nessun recapito) o non validi.
- Dati minimi: `notifiable_type/id`, `channel`, `status=PENDING` (queued), `sent_at=now()`, `template_id=slug`, `data{recipient, template_slug, queued_at}`.
- UI: mostrare ultimo invio/storico sul Client TechPlanner (infolist + relazione).

## AC

- [x] Dispatch canale con destinatario → creato 1 `NotificationLog` con channel/recipient/template/sent_at.
- [x] Canale senza destinatario / channel non enum → nessun log.
- [x] Bulk: N record x M canali crea log solo per quelli realmente accodati (un log per dispatch).
- [x] Client view mostra ultima email/notifica inviata.
- [x] Nessun dato sensibile extra oltre al destinatario già usato per l'invio.
- [x] PHPStan livello max + test Pest verdi.

## Stato attuale

- Fatto: `SendRecordNotificationAction` crea il `NotificationLog` al dispatch per ogni canale accodato; `Client::notificationLogs()` espone lo storico; `ClientInfolist` mostra gli ultimi 10 invii con data/canale/stato/destinatario/template.
- Test: `SendRecordNotificationActionTest`, `SendRecordsNotificationActionTest`, `ClientNotificationLogsTest` verdi (7 test, 33 assertion); PHPStan 0 su Action/Infolist/test, `Client.php` ha 40 errori pre-esistenti di generics (invariati). Pint `--dirty` verde.
- Documentazione: contratto e indice aggiornati; ADR 0010 registra la scelta del log al dispatch e il limite sullo stato `PENDING`.
- Non fatto: aggiornamento a `SENT`/`FAILED` dal worker (fuori scope MVP); `composer harness:check` resta rosso per problemi pre-esistenti fuori da questo blocco (MCP `kraken`/`trade`, conflitti in `Worker.php`, indici ADR di altri package).

## Non fare

- Non intercettare il worker/queue per ora (MVP = audit al dispatch).
- Non loggare contenuto body completo.
- Nessuna migrazione distruttiva (tabella esiste).
