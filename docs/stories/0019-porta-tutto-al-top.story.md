---
title: "Porta tutto al top: test rossi, docs harness, danni del sync, nomi .md con date, second brain"
type: story
status: in-progress
created: 2026-12-26
updated: 2026-12-26
issue: 446
tags: [bmad, audit, pest, phpstan, harness, adr, contratti, second-brain]
qmd: "porta tutto al top audit test rossi EmployeeTest XotExecuteCoverage50 AdrsAreMadrFormat ContractInvariantsAreProven sync 36c3cd633 nomi md date"
related:
  - ../../laravel/Modules/Xot/docs/concepts/agent-harness-guide.md
  - ../../laravel/Modules/Xot/docs/adr/0055-story-sempre-numerate-nnnn.md
---

# Porta tutto al top

## Context and Problem Statement

Marco, 2026-12-26: «porta tutto al top, fa tutto con bmad + second brain». È il seguito dell'audit di oggi (issue
#443 sicurezza dipendenze, #444 harness, #445 PHPStan, tutte chiuse): PHPStan Modules è a 0, `composer harness:check`
è verde e `composer audit` ha un solo avviso (tcpdf 6, bloccato da spipu/html2pdf). Restano:

1. test rossi già prima dell'audit: `Employee/tests/Unit/Models/EmployeeTest.php`, `XotExecuteCoverage50Test`,
   `XotAggressiveSweepAbstractStubsTest`;
2. test docs fuori dall'harness: `AdrsAreMadrFormatTest`, `AdrFilenamesAreNumberedTest`,
   `ContractInvariantsAreProvenTest`;
3. il sync `36c3cd633` (2026-12-10, 8.773 file, messaggio «.») ha tolto in silenzio gruppi Pest e `@contract`:
   ripristinati solo in Rating e Lang;
4. 16 file `.md` con date o timestamp nel nome (regola di Marco: le date stanno nel frontmatter);
5. nessun quadro dei test rossi modulo per modulo.

## Decision Drivers

* Ordine permanente di Marco: correggere subito, alla sorgente, senza chiedere; niente funzioni finte per far
  contento un test o PHPStan.
* Mai cancellare file né righe altrui: rinominare con `git mv`, segnalare il codice morto.
* Ogni commit cita #446; push su `dev`.

## Considered Options

* Correggere solo i test elencati.
* Correggere i test elencati e misurare ogni modulo, poi correggere ciò che emerge, con lezioni nel second brain.

## Decision Outcome

Chosen option: "misurare ogni modulo", because «al top» vuol dire sapere che nessun modulo ha test rossi
nascosti, non solo chiudere l'elenco noto.

## Lavori in corso (lock)

Un agente per riga; chi prende una riga scrive il proprio nome e non tocca le righe degli altri.

| Ambito | Agente | Stato |
|---|---|---|
| Test rossi Employee/Xot | swarm-tests | in corso |
| Test docs (MADR, ADR numerati, invarianti) | swarm-docs | in corso |
| Danni sync `36c3cd633` | swarm-sync | in corso |
| Nomi `.md` con date | swarm-names | in corso |
| Second brain (log, memorie) | coordinatore | in corso |

## Accettazione

- [ ] I tre test rossi noti passano, o sono corretti alla sorgente con il motivo nel commit.
- [ ] `AdrsAreMadrFormatTest`, `AdrFilenamesAreNumberedTest`, `ContractInvariantsAreProvenTest` verdi.
- [ ] Gruppi Pest e `@contract` del sync ripristinati dove il contratto esiste ancora.
- [ ] Nessun `.md` tracciato con date o timestamp nel nome, salvo il worklog (eccezione decisa da Marco).
- [ ] PHPStan Modules a 0 e `composer harness:check` verde a fine lavoro.
- [ ] `docs/wiki/log.md` e memorie aggiornati.

## Confirmation

`composer harness:check`, `phpstan analyse Modules`, i test docs di Xot (`Modules/Xot/tests/Unit/Docs`) e
`git ls-files '*.md' | grep -E '[0-9]{4}-[0-9]{2}-[0-9]{2}'` vuoto, salvo il worklog.
