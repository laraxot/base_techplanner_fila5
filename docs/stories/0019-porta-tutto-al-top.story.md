---
title: "Porta tutto al top: test rossi, docs harness, danni del sync, nomi .md con date, second brain"
type: story
status: review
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

## Lock

| Ambito | Agente | Stato |
|---|---|---|
| Docs radice | swarm-docs-root | fatto |

## Esito

Lock rilasciati: tutti gli agenti hanno finito.

- **Test rossi noti**: verdi.
  - EmployeeTest: le colonne del dipendente mancavano su `users`.
  - `filament:optimize-memory` leggeva `--verbose`.
  - Docblock `make()` di XotBaseGroup sbagliato.
- **Suite per modulo**: misurate e corrette alla sorgente, vedi [../audits/pest-per-modulo.md](../audits/pest-per-modulo.md).
  - Bug veri trovati in Employee, Xot, Tenant (host vuoto) e nel contatti.json di sottana.net.
  - I fallimenti rimasti sono soprattutto d'ambiente (niente MySQL, tabelle mancanti nel db di test locale).
- **Test docs Xot**: da 19 a 8 falliti.
  - Verdi: MADR, ADR numerati (le copie diventano stub superseded), invarianti dei contratti (58 contratti ricostruiti, 35 tolti dal sync ripristinati), story MADR, archivi, email reali.
  - Restano per Marco: tetto docs (conta solo moduli con `.git` propria; Geo 2021 file), manuali attori e screenshot (servono catture vere), 6 copie già unite in Geo `docs/chat` (cancellarle richiede il suo ok), nomi di progetto ancora nei docs dei moduli (764 file «fixcity», 1089 `<nome progetto>` lasciati da una sostituzione di massa).
- **Nomi `.md` con date**: 18 rinominati, date nel frontmatter.
- **Docs radice**: da 194 a 9 `.md` in `docs/`; 185 file spostati con `git mv` in 15 cartelle di argomento (nuove: `rules/`, `phpstan/`, `quality/`, `deployment/`, `git/`, `session-reports/`, `documentation/`), nomi kebab-case senza date, ognuna con `README.md`; `docs/README.md` e' l'indice. Link riscritti in 19 file fuori da `docs/` e nei file spostati (link rotti misurati da 829 a 804). 17 copie identiche marcate `superseded`, nessuna cancellata: le 5 rimaste in radice aspettano l'ok di Marco. Test docs Xot invariati (8 falliti, 41 passati).
- **Codice agnostico**: tolti i residui `<nome progetto>` della sostituzione di massa (mittente Notify `noreply@fixcity.eu`, chiavi `fixcity::` in Geo, morph map TechPlanner impossibili).

## Accettazione

- [x] I tre test rossi noti passano.
- [x] `AdrsAreMadrFormatTest`, `AdrFilenamesAreNumberedTest`, `ContractInvariantsAreProvenTest` verdi.
- [x] Gruppi Pest e `@contract` del sync ripristinati.
- [x] Nessun `.md` tracciato con date nel nome (salvo worklog).
- [ ] [ATTESA-UMANO] Cancellare le 6 copie già unite di Geo `docs/chat`.
- [ ] Screenshot reali per i manuali: li produce l'audit UI/UX ([0020](0020-audit-ui-ux-front-e-back-office.story.md)).

## Confirmation

`composer harness:check`, `phpstan analyse Modules`, i test docs di Xot (`Modules/Xot/tests/Unit/Docs`) e
`git ls-files '*.md' | grep -E '[0-9]{4}-[0-9]{2}-[0-9]{2}'` vuoto, salvo il worklog.
