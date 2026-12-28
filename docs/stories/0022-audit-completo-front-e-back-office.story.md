---
title: "Audit completo e approfondito di front office e back office, con correzioni"
type: story
status: review
created: 2026-12-28
updated: 2026-12-28
issue: 449
tags: [bmad, audit, sicurezza, owasp, permessi, front-office, back-office, filament]
qmd: "story audit completo front office back office sicurezza policy header reset password json atomico"
related:
  - 0020-audit-ui-ux-front-e-back-office.story.md
  - 0021-completa-il-progetto.story.md
  - ../audits/audit-completo-front-e-back-office.md
---

# Audit completo di front office e back office

## Context and Problem Statement

Marco, 2026-12-28: «Fa più audit completi ed approfonditi sia sul frontoffice che sul backoffice studia in internet quali audit fare, fa tutto
con bmad + second brain». Gli audit del 26-27 dicembre (story 0020) coprono aspetto e usabilità; mancavano sicurezza, permessi, integrità dei
dati, dipendenze e prestazioni al primo accesso. Il bando è un lavoro separato.

## Considered Options

* Solo un rapporto con i problemi.
* Rapporto e correzione alla sorgente di ciò che si può disfare, con test.

## Decision Outcome

Chosen option: "Rapporto e correzione alla sorgente", because Marco vuole il progetto al top e lavora direttamente su `dev`.
Ciò che tocca credenziali, produzione o scelte del titolare resta nel rapporto, non nel codice.

### Consequences

- Gli header del sito valgono per ogni tenant: un tema che carica script da un dominio nuovo va aggiunto alla CSP in `SecurityHeadersMiddleware`.
- Una risorsa Filament nuova senza policy fa fallire `PanelResourcesHavePolicyTest`.
- Il rilascio deve eseguire le migrazioni (`text_widgets`).

## Accettazione

- [x] Audit scelti con fonti ed eseguiti: [rapporto](../audits/audit-completo-front-e-back-office.md).
- [x] Problemi alti e medi corretti alla sorgente, con test; quelli non correggibili dal codice motivati.
- [x] Nessun test nuovo in errore, PHPStan 0 sui file toccati, harness verde.
- [x] CLS al primo accesso ≤ 0,1 (era un punto aperto della story 0021).
- [ ] Marco ruota le credenziali segnalate e decide la conservazione dei messaggi.

## Confirmation

`AuthPagesRenderTest`, `PanelResourcesHavePolicyTest`, `SiteSecurityHeadersTest`, `WriteFileAtomicallyActionTest`, `BulkDeleteAuthorizationTest`,
`InjectCookieBannerOnceTest`, `WorkHoursPageNavigationTest`; giro nel browser descritto nel rapporto.
