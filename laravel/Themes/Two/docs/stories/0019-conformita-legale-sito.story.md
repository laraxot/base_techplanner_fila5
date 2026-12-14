---
title: "sottana.com rispetta le leggi: niente promesse non confermate, dati d'impresa e informative verificati"
type: story
theme: Two
status: done
updated: 2026-12-14
issue: 63
tags: [legale, gdpr, cookie, pubblicità-ingannevole, partita-iva, accessibilità]
---

# sottana.com rispetta le leggi

## Scopo

Controllo legale del sito chiesto da Marco il 2026-12-14: correggere ciò che è chiaro e segnalare ciò che
spetta al titolare.

## Verificato e già in regola (nessuna modifica)

- **Partita IVA in home page** (art. 35, c. 1, DPR 633/1972; dal 2027 art. 68 del Testo unico IVA): P.IVA, REA,
  sede e PEC nel footer di ogni pagina.
- **Informativa privacy** (art. 13 GDPR): titolare, dati, basi giuridiche, destinatari, trasferimenti, conservazione,
  diritti, reclamo al Garante.
- **Cookie** (art. 122 Codice privacy, linee guida Garante 2021): in pagina solo `laravel-session` e `XSRF-TOKEN`
  (2 ore, tecnici); nessun iframe, font, script o analytics di terzi (controllato sull'HTML live di 8 pagine).
  Banner solo informativo, corretto per soli cookie tecnici.
- **Accessibilità** (D.Lgs 82/2022): art. 3, c. 3, le microimprese che forniscono servizi sono esentate; il sito
  non è e-commerce. Restano le buone pratiche già in uso (alt, aria, contrasto).

## Corretto

- **Pubblicità ingannevole** (D.Lgs 145/2007; Codice del consumo artt. 20-23 e allegato I): tolte, IT ed EN, le
  promesse che nessuno ha confermato: «consulenza/preventivo gratuito», «conformità garantita», «zero non
  conformità», «numerosi studi soddisfatti», «esperienza decennale», «pagamenti dilazionati», «certificazioni
  riconosciute», «risposta rapida garantita», «entro 24 ore». Tolto il blocco EN di chi-siamo con numeri inventati
  (100+ studi, 0 non conformità, 24/48h, valutazione 5★: le recensioni false sono nella lista nera).
- **Certificazioni nel footer**: «Ministero della Salute, valida fino al 2026-12-31» era falso (l'elenco degli
  esperti di radioprotezione è del Ministero del Lavoro, art. 129 D.Lgs 101/2020, senza scadenza). Dati svuotati
  (il footer v1 non li mostrava); titolo «Normative di riferimento».
- **Foto**: il ritratto stock accanto al testo sul fondatore lasciava credere che fosse Marco Sottana → immagine
  neutra. La foto «radiologia veterinaria» mostrava una lastra del torace umano → ritagliata sotto la lastra.
- **Modulo contatti**: «accetti la Privacy Policy» → «Ho letto l'informativa sulla privacy» (la base è l'art. 6.1.b,
  non il consenso).
- **Privacy e cookie policy**: tolto Facebook dagli esempi di link (la pagina non esiste). Termini: elenco servizi
  allineato al sito (STRIMS, RX, elettromedicali). Date di aggiornamento 14 dicembre 2026.

## [ATTESA-UMANO]

- Licenze delle foto stock (Unsplash e simili): conferma la provenienza; le immagini non provate vanno sostituite
  con foto proprie.
- Nomina dei responsabili del trattamento (art. 28 GDPR) con hosting (Hetzner/Ploi) e posta: contratti da
  conservare.
- Registro dei trattamenti (art. 30): facoltativo sotto i 250 dipendenti salvo trattamenti non occasionali; valutare.

## Accettazione

- `Modules/TechPlanner/tests/Unit/Content/LegalContentContractTest.php`: nessuna promessa vietata nel contenuto e
  nelle traduzioni del modulo, social nominati = social collegati, P.IVA/sede/PEC nelle pagine legali e nel footer,
  testo del consenso del modulo.
- Suite TechPlanner verde (196 passed, 1 skipped).
