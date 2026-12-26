---
qmd: "xot bmad stories theme three docs index refresh story md"
title: "Theme Three — indice docs completo e navigazione coerente"
status: done
epic: documentation-quality
acceptance_criteria:
  - L'indice usa il nome canonico minuscolo `index.md`.
  - Tutti i documenti Markdown attuali del tema sono raggiungibili dall'indice.
  - Il README descrive la struttura esistente e indirizza all'indice.
  - Il piano Themes riporta l'inventario misurato del tema Three.
references:
  - ../../../../../Themes/docs-reorg.md
  - ../../../../../Themes/Three/docs/index.md
  - ../../../../../Themes/Three/docs/README.md
  - ./phpstan-modules-swarm-random.story.md
---

# Theme Three — indice docs completo e navigazione coerente

## Context and Problem Statement

> Rendere trovabile la documentazione esistente del tema senza spostare contenuti né perdere link. L'audit aveva trovato un indice che elencava meno della meta' dei file e un README che citava una pagina `customization.md` inesistente.

Riportato dalla sezione «Scopo» del testo originale; il problema non è formulato come domanda (story portata allo scheletro MADR il 2026-12-26 senza riscriverne il contenuto).

## Decision Drivers

Non dichiarati in forma separata nel testo originale.

## Considered Options

Non dichiarate in forma separata nel testo originale: il testo riporta solo la via seguita.

## Decision Outcome

La via seguita e il lavoro fatto sono nella sezione «Intervento» del testo originale.

### Consequences

Non dichiarate in forma separata nel testo originale.

### Confirmation

Verifiche e criteri: sezione «Verifiche».

## Scopo

Rendere trovabile la documentazione esistente del tema senza spostare contenuti
né perdere link. L'audit aveva trovato un indice che elencava meno della meta'
dei file e un README che citava una pagina `customization.md` inesistente.

## Intervento

- Rinominato `INDEX.md` in `index.md`, coerente con la convenzione minuscola e
  con il target definito nel piano Themes.
- Aggiunte all'indice le pagine di prodotto, architettura, governance, Filament,
  qualita', BMAD, prompt e wiki.
- Riscritto il README con le directory reali e un link all'indice.
- Aggiornato l'inventario: 43 documenti Markdown top-level + 10 annidati = 53.

## Verifiche

- Verifica link Markdown: 52 link locali presenti; 0 destinazioni mancanti.
- Inventario verificato: 53 file Markdown totali, 43 al primo livello.
- Nessuno spostamento delle altre cartelle: resta il piano Themes distinto.
