---
title: "ADR — Audit delle notifiche scritto al dispatch"
type: decision
status: accepted
date: 2026-12-14
created: 2026-12-14
updated: 2026-12-14
decision-makers: [Marco Sottana]
module: Notify
qmd: "adr notify audit notifiche log dispatch sent_at pending"
issues:
  - "https://github.com/laraxot/base_techplanner_fila5/issues/441"
related:
  - 0003-notify-owns-delivery-contract.md
  - ../stories/0059-notification-send-audit-log.story.md
---

# Audit delle notifiche scritto al dispatch

## Context and Problem Statement

`SendRecordNotificationAction` metteva in coda email/SMS/WhatsApp senza lasciare traccia persistente del destinatario,
del template e della data. L'utente di `/techplanner/admin/clients` vedeva solo la notifica Filament con i conteggi
dell'invio in blocco (story 0058), ma non poteva rispondere a «che cosa è stato mandato, a chi e quando?».
`NotificationLog` esisteva già con campi per canale, stato, destinatario polimorfico e timestamp, ma nessun codice lo
scriveva. Come si registra l'audit senza bloccare l'invio e senza inventare una nuova tabella?

## Decision Drivers

- Il destinatario è un dato personale: registrare il minimo necessario (canale, destinatario, template, orario).
- La consegna vera è asincrona (`RecordNotification` è `ShouldQueue`): il worker deciderà esito e retry.
- Nessuna migrazione distruttiva: lo schema canonico di `notification_logs` è già presente.
- Notify possiede l'orchestrazione della consegna (ADR 0003); TechPlanner consuma il log per la vista Cliente.

## Considered Options

- Scrivere il log in `SendRecordNotificationAction`, subito dopo `Notification::route()->notify()`.
- Aggiungere un listener di `NotificationSent`/`NotificationFailed` nel worker.
- Aggiungere colonne `last_email_sent_at` al cliente.

## Decision Outcome

Scelta: **scrivere il log al dispatch**, perché garantisce che ogni canale effettivamente accodato lasci una traccia
anche se il worker non gira. Il log è `PENDING` con `sent_at` impostato all'istante del dispatch; i dettagli
(`recipient`, `template_slug`, `queued_at`) stanno in `data`. Canali saltati o non validi non generano log.

### Consequences

- Buono: audit immediato e consultabile dalla scheda Cliente; nessuna nuova tabella o colonna.
- Cattivo: `sent_at` è l'orario di messa in coda, non la consegna confermata dal provider; lo stato resta `PENDING`
  finché il worker o il tracking non lo aggiornano. Il retry del provider non crea un nuovo log.

### Confirmation

- `SendRecordNotificationActionTest` con group `NOTIFY-RECORD-LOG-INV-1` (log per canale accodato) e
  `NOTIFY-RECORD-LOG-INV-2` (nessun log per canali senza destinatario/non validi).
- `ClientNotificationLogsTest` verifica la relazione `Client::notificationLogs()`.
