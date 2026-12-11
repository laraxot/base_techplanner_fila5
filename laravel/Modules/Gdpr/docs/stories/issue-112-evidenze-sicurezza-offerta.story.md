---
title: "Issue #112 — Evidenze di sicurezza per l'offerta (REQ-33)"
issue: "https://github.com/laraxot/module_quaeris_fila5/issues/112"
status: "external-blocked"
date: 2026-12-11
---

# Story — Evidenze di sicurezza: tabella dichiarabile/non dichiarabile (REQ-33)

## Contesto

Checklist 7.3/7.7. Il capitolato chiede «sistemi di sicurezza coerenti con le migliori
pratiche» (REQ-33) e non nomina cifratura a riposo, WAF, penetration test, ISO 27001 o
SOC 2; la checklist sì. Lo scopo è produrre evidenze, non codice: una voce dichiarata e
falsa è peggio di una voce assente. Decisione su cosa promettere: discussione #108;
domande al fornitore: #105; dipendenze #76 (header), #79/#74 (hosting).

## Decisione

- Si dichiara solo ciò che il repo o un'attestazione scritta del fornitore possono provare.
  Il resto va in «da fare» o resta fuori offerta.
- Cifratura applicativa: verificato un solo punto, `Crypt::encrypt` in
  `Modules/Gdpr/app/Models/Event.php` (:178 `payload`, :207 `ip`). Nessun altro campo di
  dominio è cifrato dall'applicazione: i recapiti dei contatti restano in chiaro nel
  database. Se il GDPR imponga altro è una domanda per il DPO, posta una volta sola nel
  deliverable — non un fix silenzioso.
- CSP/HSTS: il middleware `SecurityHeadersMiddleware` è oggi registrato (API in
  `laravel/bootstrap/app.php:33`, pannelli in `XotBasePanelProvider.php:134`): la nota
  storica in REQ-33 («non registrato») è superata, ma la verifica nel browser resta di #76.
- TLS in transito, cifratura a riposo (DB/disco/backup), WAF, penetration test e
  certificazioni dipendono dall'hosting o da lavoro esterno: va chiesta risposta scritta
  (template nel deliverable). Una pagina di marketing non è evidenza.

## Implementazione

- Deliverable: `Modules/Gdpr/docs/security-evidence-matrix.md` — tabella
  dichiarabile/non dichiarabile/da fare per TLS, cifratura a riposo, WAF, pentest,
  certificazioni hosting e proprie, con riferimenti file:riga e provenienza.
- Template di richiesta formale al fornitore nel medesimo documento (sezione dedicata):
  voci, forma attesa della risposta, cosa allegare alla risposta in offerta.
- Nessuna issue di codice aperta per voci «da fare» non richieste dalla gara: restano nel
  piano di adeguamento (#76 per header/browser, #105 per le risposte hosting).

## Verifica

- Integrazione centrale: inviare la richiesta al fornitore, allegare la risposta scritta
  alla matrice e aggiornare lo stato REQ-33 in `docs/contracts/002-matrice-requisiti-gara.md`.
- Completamento quando: risposte del fornitore archiviate, tabella allineata alle
  dichiarazioni effettive in offerta, verifica browser CSP/HSTS chiusa con #76.
