---
title: "ADR — Le chiavi dei blocchi JSON seguono la vista: si corregge il JSON, mai con alias nella vista"
type: decision
status: accepted
date: 2026-12-26
created: 2026-12-26
updated: 2026-12-26
theme: Two
qmd: "ADR Two 0001 blocchi json vista props contratto chiavi ignorate alias PageBlockContractTest pub_theme"
related:
  - ../stories/0013-blocks-json-contract-and-share.story.md
  - ../../../../Modules/TechPlanner/tests/Unit/Content/PageBlockContractTest.php
---

# Le chiavi dei blocchi JSON seguono la vista del tema

La decisione è stata presa e applicata nella story [0013](../stories/0013-blocks-json-contract-and-share.story.md)
(2026-11-01); questo ADR la registra il 2026-12-26 senza aggiungere scelte nuove. La story non nomina chi ha deciso.

## Context and Problem Statement

Two è un tema di sola presentazione: i contenuti delle pagine stanno nei JSON di configurazione, non nel tema
([README](../README.md)). Una pagina CMS è una lista di blocchi `{type, slug, data}`: `data.view` indica la vista del tema
(`pub_theme::components.blocks.…`) e il resto di `data` diventa le proprietà della vista, dichiarate in `@props`
(esempio: `resources/views/components/blocks/cta/banner.blade.php` dichiara `title`, `description`, `cta_primary`,
`cta_secondary`).

Se il JSON usa un nome che la vista non dichiara, il valore sparisce senza errori e il blocco si vede svuotato. Il re-audit
della story 0013 ha trovato lo stesso difetto in tre blocchi: `why-critical.grid` (il JSON usava `cards`, la vista legge
`points`), `cta.banner` (`subtitle`, `cta_label`, `cta_url` contro `description`, `cta_primary {label, url}`) e
`cta.simple`.

Domanda: quando JSON e vista non concordano su un nome, quale dei due si corregge?

## Decision Drivers

Ricavati dalla story 0013:

- Un nome sbagliato non produce errori: il blocco si vede vuoto e nessuno se ne accorge.
- Il contenuto del progetto esiste in due copie (modulo `TechPlanner` e tenant) che devono restare identiche.
- Un solo riferimento per i nomi: «il contratto e' quello della vista».

## Considered Options

- Correggere il JSON, in entrambe le copie, perché usi i nomi dichiarati dalla vista. Scelta.
- Aggiungere alias alla vista perché accetti anche i nomi usati dal JSON. Scartata: la story 0013 la esclude («mai
  aggiungendo alias alla vista: il contratto e' quello della vista»); altri motivi non sono documentati.
- Altre opzioni non documentate al momento della decisione.

## Decision Outcome

Chosen option: "correggere il JSON con i nomi della vista", because il contratto tra il JSON di un blocco e la sua vista è quello della vista (story 0013).

- Ogni chiave di primo livello di `data` (esclusa `view`) deve comparire nella vista del tema indicata da `data.view`.
- La correzione si fa nel JSON, sia in `Modules/TechPlanner/config/database/content` sia in
  `config/local/techplanner/database/content`, mai aggiungendo nomi alternativi alla vista.
- Il debito che esiste è elencato per nome nella guardia e può solo ridursi.

### Consequences

- Buono: un nome sbagliato nuovo fa fallire un test invece di svuotare un blocco in produzione; `@props` della vista è
  l'unico elenco dei nomi validi.
- Da sapere: ogni correzione tocca due file JSON (modulo e tenant).
- Da sapere: la guardia legge solo i JSON di `Modules/TechPlanner/config/database/content` e le viste di Two; contenuti di
  altri moduli o progetti che usano Two non sono controllati.
- Debito al 2026-12-26: 7 voci in `techplannerBlockContractKnownDebt()` (nella story 0013 erano 11).

### Confirmation

- `Modules/TechPlanner/tests/Unit/Content/PageBlockContractTest.php` (test puro, senza applicazione né database), da
  `laravel/`: `vendor/bin/pest Modules/TechPlanner/tests/Unit/Content/PageBlockContractTest.php`. Controlla che ogni chiave
  sia letta dalla vista salvo il debito noto, che il debito elenchi solo difetti ancora presenti e che le copie modulo e
  tenant siano identiche. Eseguito il 2026-12-26: 3 passed.
