---
title: "Manuale utente Notify"
type: user-manual
status: active
module: Notify
updated: 2026-12-06
---

# Manuale utente Notify

Sintesi rapida. Il dettaglio con le fonti verificabili è nel
[manuale utente](manuale-utente.md) e nel [manuale actor-oriented](../manuale-uso-attori.md).
Notify centralizza template, canali e provider. Per impostare Mailtrap (Sandbox, dominio di invio, DNS, token)
vedi il [manuale Mailtrap](manuale-mailtrap.md).

## Attori e uso

| Attore | Uso verificato |
|---|---|
| Ospite | Nessuno; i webhook API sono endpoint tecnici per i provider. |
| Utente autenticato/gruppo | Riceve comunicazioni previste dal flusso e dal consenso. |
| `notify::admin` | Supera le policy Notify e gestisce template, contatti, log e temi nel pannello. |
| Super-admin | Supera le policy Notify e governa la configurazione dei canali. |

Prima dell'invio verificare destinatario, consenso, canale e idempotenza.

## Evidenza visuale

Lo screenshot della pagina di test SMTP è stato rimosso e non va rimesso:
mostrava il form compilato con la configurazione in uso, password compresa,
in un repository pubblico (laraxot/base_quaeris_fila5#284). Un'eventuale nuova
immagine va fatta su una configurazione finta.
