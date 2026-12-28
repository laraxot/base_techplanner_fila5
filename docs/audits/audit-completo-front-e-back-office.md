---
title: "Audit completo di front office e back office: sicurezza, permessi, integrità dei dati, accessibilità, prestazioni"
type: audit
status: review
created: 2026-12-28
updated: 2026-12-28
issue: 449
tags: [audit, sicurezza, owasp, permessi, filament, accessibilita, prestazioni, gdpr, front-office, back-office]
qmd: "audit completo sicurezza owasp top 10 2025 policy filament header csp hsts reset password json atomico badge cls cookie dipendenze"
related:
  - ../stories/0022-audit-completo-front-e-back-office.story.md
  - ui-ux-front-office.md
  - ui-ux-back-office.md
---

# Audit completo di front office e back office

Eseguito il 2026-12-28 su `dev`, in locale (`techplanner.local`, tema Two, MariaDB, dati demo, `APP_ENV=staging`). Produzione mai toccata.
Aspetto e usabilità erano già stati verificati il 26-27 dicembre ([front office](ui-ux-front-office.md), [back office](ui-ux-back-office.md)):
qui ci sono gli audit che mancavano.

## Quali audit, e perché

| Audit | Riferimento | Come |
|---|---|---|
| Sicurezza applicativa | [OWASP Top 10:2025](https://owasp.org/Top10/2025/) | header, cookie, file esposti, webhook, segreti nel repository |
| Permessi dei pannelli | [Filament 5, sicurezza](https://filamentphp.com/docs/5.x/advanced/security) | policy di ogni risorsa, pagine aperte con tre ruoli |
| Errori e integrità dei dati | OWASP A10:2025 | 334 pagine dei pannelli, scritture concorrenti sui file JSON |
| Dipendenze | OWASP A03:2025 | `composer audit`, `npm audit` |
| Accessibilità | WCAG 2.2 AA, European Accessibility Act | axe-core su 36 indirizzi, 375 e 1440 px |
| Prestazioni e SEO | Core Web Vitals | CLS, LCP, peso, titoli, link interni |
| Cookie e terze parti | Garante, provv. 10.6.2021 n. 231 | cookie scritti e richieste esterne prima del consenso |

## Problemi trovati e corretti

| # | Gravità | Problema | Correzione |
|---|---|---|---|
| 1 | Alta | **Recupero password rotto in ogni passaggio** nel tema Two: l'invio del link andava in errore (connessione `liveuser_general` inesistente), il link della mail rispondeva 500 (componente del tema mancante) e chi inviava il modulo non vedeva alcun esito | connessione `user`, quattro pagine di accesso sullo stesso guscio, messaggio di esito; provato nel browser dall'invio al cambio |
| 2 | Alta | **12 risorse dei pannelli senza policy** (AI, Blog, Notify, TechPlanner Controlli, User SSO, Cms allegati): Filament in quel caso permette tutto a chi entra | una policy per risorsa e un test che le controlla tutte |
| 3 | Alta | **File JSON e di lingua scritti in modo non sicuro**: due richieste insieme li lasciavano troncati (riprodotto: ogni pagina del pannello in «Syntax error») o perdevano una modifica | scrittura atomica, lock tra lettura e scrittura, un file di lingua danneggiato non viene più riscritto |
| 4 | Media | **Sito pubblico senza header di sicurezza** (CSP, HSTS, X-Frame-Options, nosniff): li avevano solo i pannelli | gli stessi header, con una policy adatta al sito |
| 5 | Media | **Tre pagine dei pannelli in errore 500**: Timbrature (Employee), Profili e Widget di testo (Blog) | dati alla vista, relazione e migrazione mancanti |
| 6 | Media | **Contatori del menu fermi** alla prima visita, e scritti in un file versionato a ogni apertura | conteggio vero, aggiornato ogni minuto |
| 7 | Media | Cancellazione multipla negata dove la policy non ha `delete` | stessa regola di Filament per la cancellazione singola |
| 8 | Media | Dipendenze con avvisi di sicurezza: laravel-debugbar, axios, vite | aggiornate; `npm audit` a zero |
| 9 | Bassa | La barra dei cookie spostava la pagina al primo accesso (CLS fino a 0,243) | nasce già al suo posto: CLS massimo 0,002 su 69 viste |
| 10 | Bassa | I moduli pubblici di accesso accettavano caricamenti di file non previsti | limitati ai campi del modulo |
| 11 | Bassa | «Ferma la neve» copriva il secondo pulsante della home su telefono | solo il fiocco, 44×44 px, stesso nome per i lettori di schermo |
| 12 | Bassa | Etichette grezze in AI e User, `DemoUserSeeder` che si fermava, CI TechPlanner rossa (PHPStan e Pint), Elephas senza indici ADR e contratti | corretti |

## Verificato e a posto

- axe-core: nessuna violazione WCAG A o AA; resta un avviso di buona pratica sul titolo della pagina di accesso a 375 px.
- Nessuna richiesta a terze parti; cookie solo tecnici (`XSRF-TOKEN`, sessione).
- Nessun link interno rotto, nessuna pagina più larga dello schermo, LCP sotto 0,7 s in locale (non è una misura della produzione).
- `Host` falsificato rifiutato, `/telescope`, `/pulse` e `/.env` non raggiungibili, webhook con confronto a tempo costante.
- Operatore TechPlanner: apre tutte le pagine di lavoro, non i modelli email (403, corretto). Nessuna query ripetuta per riga (N+1).

## Resta aperto

| Punto | Perché |
|---|---|
| Credenziali da ruotare | elenco consegnato a Marco fuori dal repository, che è pubblico; toglierle dal codice non basta, restano nella storia |
| Durata di conservazione dei messaggi del modulo contatti | scelta del titolare del trattamento |
| `tecnickcom/tcpdf` < 7 (SSRF, 2 avvisi) | la versione 7 non è ammessa da `spipu/html2pdf`; rischio solo se un PDF contiene HTML di terzi |
| Strumento di rilascio via web da irrobustire | in uso: da cambiare insieme a chi lo usa, dettagli consegnati a Marco |
| CSS del sito 606 KB non compressi | richiede la ricompilazione del tema (BO-26, story 0021) |
| Test già in errore prima di questo lavoro in Xot, Cms, User, Tenant, Blog, Lang e Gdpr | confrontati prima e dopo: nessuno nuovo |

## Verifica

- Pest prima e dopo su Gdpr, Tenant, Lang, Employee, Blog, AI, Cms, TechPlanner, User, Xot: nessun test nuovo in errore. TechPlanner 305 superati, 1 saltato.
- PHPStan: 0 errori con `phpstan.techplanner.neon` e sui file modificati.
- Pannelli: 334 pagine da super-admin, nessun 500. `composer harness:check` verde.
