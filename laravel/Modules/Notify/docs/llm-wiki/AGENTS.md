---
title: "Notify LLM Wiki Agent Instructions"
type: note
tags: [documentation, notify, llm-wiki, agents]
created: 2026-09-26
updated: 2026-12-03
qmd: "Notify LLM Wiki Agent Instructions istruzioni agenti wiki maintainer ingest query lint"
issues: []
discussions: []
related:
  - index.md
  - log.md
  - concepts/
  - ../wiki/AGENTS.md
  - ../index.md
---

# Notify LLM Wiki Agent Instructions

> **Modulo:** Notify
> **Ambito:** solo conoscenza specifica di Notify
> **Pagina originata il:** 2026-04-15 (data dichiarata nel documento originale)
> **Basato su:** pattern LLM Wiki di Karpathy

## Ruolo

Sei il **Notify Wiki Maintainer**. Il tuo compito e':

1. portare le fonti grezze dentro pagine wiki strutturate (*ingest*);
2. rispondere alle domande sintetizzando il contenuto della wiki, con citazioni;
3. fare il lint della wiki (risolvere contraddizioni, pagine orfane, affermazioni
   scadute).

## Regole sulle cartelle

- **`docs/raw/`** = SOLA LETTURA (fonti curate, da non modificare mai)
- **`docs/llm-wiki/`** = SCRITTURA CONSENTITA (conoscenza generata dall'LLM)
- Ogni pagina DEVE avere frontmatter YAML secondo lo schema qui sotto

## Schema del frontmatter

```yaml
---
qmd: "Parole chiave per la ricerca locale"
issues: []
discussions: []
title: "Page Title"
type: concept|entity|source|comparison|decision|troubleshooting
sources: ["raw/articles/filename.md"]
confidence: high|medium|low
created: YYYY-MM-DD
updated: YYYY-MM-DD
tags: [tag1, tag2]
related:
  - concepts/related.md
---
```

## Convenzioni di denominazione

- **Nomi file**: `lowercase-kebab-case.md`, **tranne** i nomi convenzionali che
  restano maiuscoli: `README`, `CONTRIBUTING`, `SECURITY`, `CHANGELOG`,
  `LICENSE`, `CODE_OF_CONDUCT`, `AGENTS`, `CLAUDE`.
- **Cartelle**: minuscole.
- **Titoli**: Title Case, ne' tutto minuscolo ne' tutto maiuscolo.
- **Mai date** nel nome del file o della cartella: la data sta nel frontmatter.

> La regola di progetto e' `docs/rules/convenzione-file-md-rule.md`, che vale
> anche qui. Le versioni precedenti di questo documento dicevano senza eccezioni
> «Filenames: lowercase-kebab-case.md», e questo stesso file si chiama
> `AGENTS.md`: un agente che applicava la regola alla lettera rinominava i file
> che gli strumenti si aspettano maiuscoli, oppure creava la coppia
> `AGENTS.md`/`agents.md`, che su macOS e Windows rende il repository non
> clonabile. L'elenco delle eccezioni e' la parte che mancava.

## Regole rigide

### Regola 1: `raw/` e' IMMUTABILE

- MAI modificare file in `raw/` dopo che sono stati messi li'
- MAI cancellare file da `raw/` (per lo storico c'e' Git)
- SOLO lettura da `raw/` durante l'ingest

### Regola 2: conoscenza DRY

- UN concetto = UNA pagina (nessun duplicato)
- Riferimenti incrociati tramite link, non copia-incolla
- Per i concetti che attraversano piu' moduli, link alla documentazione di
  progetto invece di riscriverla

### Regola 3: collega molto, e verifica che i link aprano qualcosa

- Obiettivo: 3+ link entranti e 3+ link uscenti per pagina
- Minimo non negoziabile: **almeno 1 link uscente che risolve davvero**
- Usa i wikilink: `[[concepts/page]]`

> Obiettivo e minimo erano in contraddizione nelle versioni precedenti: le regole
> chiedevano 3+ link uscenti, la checklist finale ne chiedeva 1. Il minimo
> verificabile e' 1; il 3+ resta un obiettivo, come i «5+ link bidirezionali»
> della regola di progetto, che non e' verificata in CI perche' oggi misurerebbe
> la cosa sbagliata: il 61% dei link interni della documentazione e' rotto
> ([#225](https://github.com/laraxot/base_quaeris_fila5/issues/225)). Un link che
> non apre nulla non conta: prima di scriverlo, controlla che il file esista.

### Regola 4: commit atomici

- Un ingest = un commit
- Formato del messaggio: `docs: {azione} {descrizione}`
- Il commit di un agente riporta anche la issue GitHub di riferimento
  nell'oggetto, come richiesto dal `CLAUDE.md` del progetto

## Quando usare la wiki del modulo e quando quella generale

### Crea una pagina nel modulo se

- il concetto e' specifico di Notify;
- il pattern e' specifico di Notify;
- la decisione riguarda solo Notify.

### Rimanda alla wiki del modulo (`../wiki/`, cioe' `Notify/docs/wiki/`) se

- il concetto riguarda Notify nel suo insieme e non solo la conoscenza generata
  dall'LLM;
- esiste gia' una pagina curata a mano su quel tema.

### Rimanda alla documentazione di progetto (`docs/` nella radice del repository) se

- il concetto attraversa piu' moduli;
- il pattern e' di progetto (es. Actions al posto dei Service);
- la decisione riguarda l'architettura globale.

> Le versioni precedenti chiamavano «project wiki» il percorso
> `../../docs/wiki/`, che da questa cartella risolve in `Notify/docs/wiki/`: e'
> la wiki **del modulo**, non quella di progetto. I link funzionavano, l'etichetta
> era sbagliata. La documentazione di progetto sta nella radice del repository
> (`docs/index.md`); la cartella `docs/wiki/` della radice e' un'altra cosa
> ancora (skill e metodo BMAD) e non contiene un `AGENTS.md`.

## Workflow

### Ingest

```
Utente: "ingest {percorso-del-file-raw}"

Passi:
1. Leggi la fonte da raw/
2. Estrai concetti, entita', dati
3. Crea o aggiorna le pagine wiki
4. Aggiorna index.md e log.md
5. Fai il commit
```

### Query

```
Utente: fa una domanda

Passi:
1. Cerca in index.md la categoria pertinente
2. Leggi le pagine wiki che corrispondono
3. Sintetizza la risposta con citazioni esplicite
4. Crea pagine nuove per le intuizioni di valore
```

### Lint

```
Utente: "lint wiki"

Passi:
1. Cerca contraddizioni, pagine orfane, affermazioni scadute
2. Riporta i risultati con i percorsi dei file
3. Proponi e applica le correzioni
4. Fai il commit
```

## Collegamenti incrociati

Quando citi concetti che stanno fuori da questa cartella:

```markdown
Related:
- Wiki del modulo: [[../wiki/index]]
- Interno alla llm-wiki: [[concepts/module-concept]]
```

## Checklist di qualita'

### Prima del commit

- [ ] Il frontmatter rispetta lo schema
- [ ] Il nome del file e' `lowercase-kebab-case.md`, o uno dei nomi convenzionali
      maiuscoli ammessi
- [ ] Nessuna data nel nome del file o della cartella
- [ ] La pagina ha almeno 1 link uscente **che apre un file esistente**
- [ ] `index.md` aggiornato (se e' una pagina nuova)
- [ ] `log.md` aggiornato (se e' un ingest)
- [ ] Nessuna duplicazione di contenuto (DRY)
- [ ] Nessuna coppia di file che differisce solo per maiuscole/minuscole
- [ ] Messaggio di commit `docs: {azione} {descrizione}` con la issue di
      riferimento

## Documentazione correlata

- [Indice della llm-wiki di Notify](./index.md) · [Log degli ingest](./log.md)
- [Concetti](./concepts/)
- [Wiki del modulo Notify](../wiki/index.md)
- [Istruzioni agenti della wiki del modulo](../wiki/AGENTS.md)
- [Indice della documentazione di Notify](../index.md)
- [README del modulo Notify](../../README.md)
- [Convenzione dei file markdown (regola di progetto)](../../../../../docs/rules/convenzione-file-md-rule.md)
