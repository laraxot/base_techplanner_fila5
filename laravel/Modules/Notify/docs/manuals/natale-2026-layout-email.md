---
title: "Manuale — Auguri di Natale 2026: scegliere il layout e provarlo"
type: user-manual
module: Notify
status: active
created: 2026-12-11
updated: 2026-12-11
issues:
  - "https://github.com/laraxot/base_techplanner_fila5/issues/427"
related:
  - ../adr/0008-seasonal-mail-layouts-are-email-safe.md
  - configurazione-provider-email.md
---

# Auguri di Natale 2026: scegliere il layout e provarlo

Ci sono cinque layout pronti. Tutti dicono che lo studio è **chiuso da giovedì 24 dicembre 2026 a
giovedì 7 gennaio 2027** e **riapre venerdì 8 gennaio 2027**, e tutti mostrano contatti e firma.
Cambia lo stile:

| Layout | Stile | Anteprima |
|---|---|---|
| `natale-2026-1-mascotte.html` | l'elefantino con cappello e sciarpa sotto la neve (animato) | ![mascotte](assets/natale-2026/natale-2026-1-mascotte-desktop.jpeg) |
| `natale-2026-2-biglietto.html` | biglietto d'auguri verde e oro con corona | ![biglietto](assets/natale-2026/natale-2026-2-biglietto-desktop.jpeg) |
| `natale-2026-3-lettera.html` | lettera personale di Marco, chiusura nel P.S. | ![lettera](assets/natale-2026/natale-2026-3-lettera-desktop.jpeg) |
| `natale-2026-4-calendario.html` | avviso con dicembre e gennaio e i giorni di chiusura evidenziati | ![calendario](assets/natale-2026/natale-2026-4-calendario-desktop.jpeg) |
| `natale-2026-5-essenziale.html` | minimal, icone a tratto | ![essenziale](assets/natale-2026/natale-2026-5-essenziale-desktop.jpeg) |

Su telefono e in modalità scura: `assets/natale-2026/*-mobile-scuro.jpeg`.

## 1. Scegli il layout

1. Apri **Notify → Mail templates → buon-natale** (`/notify/admin/mail-templates/2/edit`).
2. Nel campo **Html layout path** scegli uno dei file `natale-2026-*.html`.
3. Il campo **Html template** è il testo personale che compare dentro il layout. Date, contatti e
   firma sono già nel layout, quindi qui bastano due righe di saluto.
4. Controlla anche **Text template**: è la versione senza grafica che leggono alcuni client e i filtri
   antispam. È già compilata con date e contatti.

## 2. Prova l'email

1. Apri **Notify → Test → Send Email** (`/notify/admin/test/send-email`).
2. Destinatario: il tuo indirizzo. Template: **buon-natale**. Mailer: quello di produzione (Resend).
3. Premi **Invia**. La pagina invia subito e mostra il Message-ID oppure l'errore del provider.
4. Apri la mail su più client se puoi (Gmail web, Gmail app, Outlook, iPhone):
   - in Outlook desktop l'elefante è fermo: è normale, Outlook mostra solo il primo fotogramma;
   - con le immagini bloccate, date e contatti si leggono comunque.

## 3. Prova l'SMS

1. Apri **Notify → Test → Send Sms** (`/notify/admin/test/send-sms`).
2. Template **buon-natale**: usa il testo SMS del template (132 caratteri, un solo SMS):
   «Sottana Service: buone feste! Lo studio è chiuso dal 24/12 al 07/01, riapriamo venerdì 08/01/2027. Per scriverci: studio@sottana.com».

## Modificare date o testi del layout

I layout sono generati: vedi `Themes/Two/docs/mail-layouts-natale-2026/README.md`. Non correggere a
mano un solo file, altrimenti gli altri quattro restano diversi.
