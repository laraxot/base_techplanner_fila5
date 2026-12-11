---
title: "STORY — Cinque layout email «Buone feste 2026» con la mascotte, email-safe e senza emoji"
type: story
status: review
date: 2026-12-11
owner: Themes/Two
decision-makers: Marco Sottana
qmd: "layout email natale 2026 sottana elefante mascotte gif svg biglietto lettera calendario essenziale chiusura 24 dicembre 7 gennaio buon-natale"
issues:
  - "https://github.com/laraxot/base_techplanner_fila5/issues/427"
related:
  - ../mail-layouts-natale-2026/README.md
  - ../../../../Modules/Notify/docs/adr/0008-seasonal-mail-layouts-are-email-safe.md
  - ../../../../Modules/Notify/docs/manuals/natale-2026-layout-email.md
---

# Cinque layout email «Buone feste 2026»

## Obiettivo

Augurare buone feste ai **clienti** (studi dentistici e veterinari) e dire con certezza che lo studio
è chiuso **da giovedì 24 dicembre 2026 a giovedì 7 gennaio 2027** e riapre **venerdì 8 gennaio 2027**.
Il tono è informale ma professionale; la mascotte è l'elefante con il cappello da Babbo Natale; gli SVG
sono leggermente animati e non ci sono emoji. I layout si scelgono nel MailTemplate `buon-natale` (id 2)
e si provano da `/notify/admin/test/send-email` e `/notify/admin/test/send-sms`.

## Assunzioni dichiarate

1. «Al 7/01/2026» è un refuso per **2027**: il 7 gennaio 2026 viene prima del 24 dicembre 2026.
2. La chiusura comprende il 7 gennaio, quindi la riapertura è venerdì 8.
3. Fino a mercoledì 23 lo studio risponde al telefono; durante la chiusura le email si leggono al rientro.
4. Nel layout **calendario**: «Controlli in scadenza a inizio anno? Scrivici: li mettiamo in calendario con te dalla riapertura.» È una promessa commerciale leggera, da confermare o togliere.

## Ricerca e brainstorming

Fonti: Really Good Emails (categoria Christmas), rapidmail, Mailbakery (23 template), Stripo,
Designmodo, TemplateMonster, GT3. Archetipi ricorrenti:

- biglietto d'auguri;
- lettera di ringraziamento;
- avviso orari (Tiffany, calendario di Homegoods);
- minimal (Madewell);
- hero illustrato con GIF.

Consigli trasversali: un solo invito all'azione, informazione chiave sopra la piega, brand coerente, ringraziare invece di vendere.

| Idea | Esito |
|---|---|
| SVG animati inline | scartata come contenuto: Gmail e Outlook li scartano. Restano la **sorgente** della GIF e una decorazione per Apple Mail |
| GIF della mascotte da SVG | **scelta**: animazione in Gmail, Apple Mail e Outlook.com; primo fotogramma completo in Outlook |
| Emoji | scartate (richiesta di Marco): icone SVG a tratto esportate in PNG |
| Variabili `company_name`, `year` | scartate: `SpatieEmail` non le passa; dati del brand fissi |
| Cinque layout scritti a mano | scartata: un generatore unico, così date e contatti non divergono |
| Codice sconto o offerta | scartata: è una comunicazione di servizio e di ringraziamento |

| # | File | Archetipo | Quando sceglierlo |
|---|---|---|---|
| 1 | `natale-2026-1-mascotte.html` | hero animato con l'elefante | il più simpatico |
| 2 | `natale-2026-2-biglietto.html` | biglietto verde e oro con corona | il più elegante |
| 3 | `natale-2026-3-lettera.html` | lettera di Marco, chiusura nel P.S. | il più personale |
| 4 | `natale-2026-4-calendario.html` | avviso con dicembre e gennaio evidenziati | il più chiaro sulle date |
| 5 | `natale-2026-5-essenziale.html` | minimal con icone a tratto | il più sobrio |

## Fatto

- Mascotte: `public/images/mail/christmas-2026/elephant-santa.svg`, la sorgente animata, e `elephant-santa.gif`: 1200×640, 16 fotogrammi, loop infinito, 300 KB.
- Icone: 8 a tratto × 4 colori, più corona, agrifoglio e pallina, tutte SVG con il PNG 2× accanto.
- Layout generati da `docs/mail-layouts-natale-2026/gen_layouts.py`.
- MailTemplate 2 (`buon-natale`), che prima aveva testo «.», ora ha:
  - layout `natale-2026-1-mascotte.html`;
  - oggetto «Buone feste da Sottana Service · chiusi dal 24/12 al 7/01»;
  - testo HTML, testo semplice completo e SMS (132 caratteri GSM-7, un solo SMS).
- Valori precedenti, per il ripristino: layout `christmas-sottana.html`, oggetto «Buon Natale», html «<p>.</p>», testo e sms vuoti.
- Pagina `/notify/admin/test/send-sms` (e `send-slack`, `send-whats-app`): rispondeva 404 perché la cache dei componenti Filament era anteriore alle pagine. Rigenerata con `php artisan filament:cache-components`.

## Confirmation

- 31 test sul sorgente (tema Two) e 10 sul percorso reale (select e `SpatieEmail`) verdi; PHPStan pulito.
- Chrome headless:
  - nessuno scorrimento orizzontale a 640, 390, 360 e 320 px;
  - la dark mode inverte sfondi e testi;
  - tutte e 10 le immagini rispondono 200 da sottana.com;
  - contrasto almeno 4,5:1 su tutte le coppie testo/sfondo in chiaro.
- GIF decodificata e confrontata con i fotogrammi: errore medio 1,5/255.

## Aperti

1. Revisione visiva di Marco sugli screenshot (`Modules/Notify/docs/manuals/assets/natale-2026/`): l'agente non può guardare le immagini, solo misurarle.
2. Prova di invio reale da Send Email in Gmail, Outlook e Apple Mail.
3. Confermare o togliere la frase sui controlli in scadenza (assunzione 4).
