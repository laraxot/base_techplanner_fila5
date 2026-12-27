---
title: "Completa il progetto: CSS del front office, barra cookie, rifiniture back office, manuale con screenshot"
type: story
status: in-progress
created: 2026-12-27
updated: 2026-12-27
issue: 448
tags: [bmad, front-office, back-office, filament, manuale, gdpr, tailwind]
qmd: "completa progetto app.css source tailwind blocchi UI Cms ricompilazione confronto visivo barra cookie CLS gdpr GenericNotification campanella manuale attori screenshot pdf"
related:
  - 0019-porta-tutto-al-top.story.md
  - 0020-audit-ui-ux-front-e-back-office.story.md
  - ../audits/ui-ux-front-office.md
  - ../audits/ui-ux-back-office.md
---

# Completa il progetto

## Context and Problem Statement

Marco, 2026-12-27: «Completa il progetto». Dopo gli audit (story 0019 e 0020) restano aperti:

- **BO-26**: `Themes/Two/resources/css/app.css` non ha `@source`; ricompilato perde circa 2.000 selettori dei blocchi
  UI/Cms usati dal sito.
- **CLS della barra cookie** di `Modules/Gdpr` al primo accesso (fino a 0,24).
- **Back office P2/P3**: BO-12..17.
- **Manuale d'uso**: per tipo di utente, con screenshot reali, `.md` e `.pdf` (regola di Marco).

## Decision Drivers

* Nessuna regressione visiva del sito: confronto screenshot prima/dopo su tutte le pagine e larghezze.
* Correzioni alla sorgente, con test; tramite XotBase; niente invenzioni nei manuali.

## Considered Options

* Chiudere solo i P1.
* Chiudere P1, P2 realizzabili e il manuale.

## Decision Outcome

Chosen option: "Chiudere P1, P2 realizzabili e il manuale", because Marco ha chiesto di completare il progetto.

## Lavori in corso (lock)

| Ambito | Agente | Stato |
|---|---|---|
| CSS front office (BO-26) e barra cookie | swarm-fo2 | in corso |
| Back office BO-12..17 | swarm-bo2 | in corso |
| Manuale d'uso TechPlanner (md + pdf) | swarm-manual | in corso |
| Coordinamento, second brain | coordinatore | in corso |

## Accettazione

- [ ] `app.css` ricompilato con `@source`, confronto visivo senza differenze non volute, asset committati.
- [ ] CLS al primo accesso ≤ 0,1.
- [ ] BO-12..17 corretti o motivati.
- [ ] Manuale `.md` + `.pdf` con screenshot reali e provenienza.
- [ ] PHPStan Modules 0, harness verde.

## Confirmation

Confronto pixel prima/dopo a 375/1440 su tutte le pagine del sito, Lighthouse/CLS via Playwright, test Pest dei moduli
toccati, `ManualScreenshotsHaveProvenanceTest` per i file nuovi.
