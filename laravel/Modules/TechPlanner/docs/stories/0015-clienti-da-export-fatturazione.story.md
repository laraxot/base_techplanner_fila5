---
title: "Clienti dall'export del gestionale di fatturazione: xlsx unificato, email mancanti, nuovi campi"
type: story
module: TechPlanner
status: in-progress
updated: 2026-12-14
issue: 429
tags: [clients, import, xlsx, fatturazione, email, dedup, data-quality]
related:
  - ../adr/0006-client-module-owns-site-identity.md
  - ../../app/Models/Client.php
---

# Clienti dall'export del gestionale di fatturazione

## Scopo

Richiesta di Marco (2026-12-14): aggiornare la tabella `clients` con l'estrazione del sistema di fatturazione. Prima un xlsx
unificato dei due export, poi per ogni cliente: email mancante trovata → c'è già nel DB? se no, c'è uno studio allo stesso
indirizzo? se no, c'è un nome simile (scritto in modo diverso)? Ipotizzare nuovi campi e relazioni.

**Dati personali**: export e risultati stanno solo in `laravel/storage/xlsx` (in `.gitignore`). In repository, issue e wiki
vanno solo conteggi e metodo, mai nomi, email o partite IVA.

## Passo 1 — xlsx unificato (fatto)

Script `laravel/storage/xlsx/unifica-clienti.php` (locale, accanto ai dati; si rilancia sui prossimi export) →
`storage/xlsx/clienti-unificato-<data export più recente>.xlsx`, fogli: Clienti, Variazioni lug-dic, Anomalie,
Campi e relazioni proposti, Fonti.

### Cosa dicono i dati (export 27-07-2026: 569 righe, 26 colonne; 14-12-2026: 581 righe, 17 colonne)

- Dicembre = luglio + 12 clienti nuovi, nessuno tolto; 41 variazioni di campo (email 11, PEC 9, note, SDI, comune...).
- Allineamento: 557 per P.IVA, 6 per codice fiscale, 6 per denominazione+CAP. Il nome da solo non è una chiave: ci sono
  omonimi veri (due società con la stessa denominazione in comuni diversi).
- **Email mancante in 168 clienti su 581.** Altre 18 righe hanno più email nella stessa cella; 18 email aggiuntive stanno
  solo nelle note (amministrazione, dottore, segreteria, mail vecchie «= studio chiuso»).
- Colonne di luglio assenti a dicembre (termini di pagamento, sconto, lettera d'intento): tutte a valore di default.
- «Note indirizzo» non è un indirizzo: contiene lo **stato dell'anagrafica** (cessato, non usare, vecchia intestazione,
  cambio ragione sociale, ceduto a…), il **rimando a un altro cliente** («fatturare a», «vedi», «poi»), **istruzioni di
  fatturazione** (no proforma, copia su PEC, assegno) e la **sede operativa** quando lo studio non è all'indirizzo fiscale.
- «Note» contiene P.IVA finite nel campo sbagliato, persone con ruolo e telefono, cambi di intestazione con data.
- Validazioni: 2 P.IVA non valide (12 cifre / checksum), 1 codice fiscale con carattere di controllo errato, 11 senza P.IVA,
  33 senza né SDI né PEC, 4 CAP non validi; su elenco ISTAT (modulo Geo, 7904 comuni) 1 provincia incoerente col CAP, 1
  sede operativa con provincia sbagliata, 1 CAP di un altro comune, 1 nome di comune non ISTAT. 497 comuni risolti al codice ISTAT
  (gli altri sono frazioni).
- Tabella `clients` oggi: 852 righe, 318 con email, 165 con PEC, 309 `business_closed`. Mancano SDI, stato anagrafica,
  successore, intestatario fattura; `legal_offices`, `legal_representatives`, Geo `addresses` e Notify `contacts` esistono ma sono vuote.

### Metodo (per non perdere precisione)

- Valori correnti = export più recente; campi solo di luglio conservati; email tolte a dicembre in una colonna a parte
  (sono candidate per le email mancanti).
- Ogni valore estratto dalle note sta in una colonna sua, accanto al testo originale: niente viene riscritto.
- Ogni parser verificato rileggendo l'xlsx prodotto contro le note originali (stati, rimandi, sedi, etichette «Studio:»).
- Province/CAP controllati sull'elenco ISTAT, non sulla maggioranza dei dati (i prefissi 330xx sono condivisi da UD e PN).

## Passo 2 — confronto con il DB (da fare)

Ordine: P.IVA/CF → email già presente (in `email`, `pec`, note) → stesso indirizzo normalizzato (via, civico, CAP/comune
ISTAT) → nome simile con cautela: normalizzazione di titoli (Dott., Dr., Dott.ssa, Studio Dentistico, Srl/S.r.l./STP),
ordine cognome/nome, accenti; somiglianza (token + Jaro-Winkler/Levenshtein) solo come *candidato*, mai unione automatica.
Risultato in un nuovo xlsx in `storage/xlsx` con livello di confidenza e motivo per riga.

## Passo 3 — campi e relazioni (proposta nel foglio «Campi e relazioni proposti»)

`sdi_code`, `billing_status` (enum), `replaced_by_client_id` e `invoice_to_client_id` (self BelongsTo), `invoice_instructions`,
`category` (odontoiatrico/veterinario/medico), tracciabilità dell'import; sede operativa su Geo `addresses` (type), sede legale
su `legal_offices`, più email/telefoni con ruolo su Notify `contacts`. Da decidere con Marco prima delle migrazioni.
