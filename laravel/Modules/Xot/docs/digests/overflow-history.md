---
title: "Overflow history (ceiling 100)"
type: digest
status: active
qmd: "digest ceiling 100 overflow-history"
---

# Overflow history (ceiling 100)

Overflow force-cap: 3 file oltre target 100.

### `contracts/INDEX.md` — Indice contract — Xot


# Indice contract — Xot

Inventario dei contratti del pacchetto **Xot**. Un file per Action o superficie con `type: contract` e `action: "<FQCN>"`, più i contract di framework (`type: framework-contract`) per le classi base e il bootstrap. Il docblock di ogni Action contiene `@contract docs/contracts/<file>.md`; la prova minima di un'invariante è `vendor/bin/pest --group=<ID>` da `laravel/`.

**Stato (2026-12):** per rispettare il tetto di 100 file `.md` in `docs/` (issue #151), gli stub per-Action sono stati consolidati in questo indice e archiviati in [`archive/docs-legacy/contracts/`](../../archive/docs-legacy/contracts/): i collegamenti sotto puntano lì, tranne i cinque contratti locali qui presenti — `execute-artisan-command-action`, `save-array-action`, `save-json-array-action`, `sa

### `contracts/index.md` — Indice di lavoro dei contratti — Xot


# Indice di lavoro dei contratti — Xot

Tabella di lavoro dei contratti `type: contract` **locali** in `docs/contracts/`.
L'inventario completo (inclusi i contratti archiviati in
[`archive/docs-legacy/contracts/`](../../archive/docs-legacy/contracts/)) è in
[INDEX.md](INDEX.md); formato e regole in [README.md](README.md).

| Operazione | Contratto | Classe | Invarianti (group Pest) |
|---|---|---|---|
| Eseguire un comando Artisan da una lista chiusa | [execute-artisan-command-action](execute-artisan-command-action.md) | `Modules\Xot\Actions\ExecuteArtisanCommandAction` | `XOT-ARTISAN-EXEC-INV-1`, `XOT-ARTISAN-EXEC-INV-2` (dimostrate); `XOT-ARTISAN-EXEC-INV-3` (—) |
| Salvare un array su file in formato php o json | [save-array-action](save-array-action.md) | `Modules\Xot\Actions\Arr\Save

### `wiki/topics/index.md` — Topic index


# Topic index

Sintesi automatica di 3 documenti (chiave `index`).

## Indice ADR — Xot

_Fonte: `adr/index.md`_

# Indice ADR — Xot

Inventario di tutti gli ADR del pacchetto **Xot** (esclusi `README.md`, `index.md` e `0000-template.md`). Il file `0000-template.md` non è presente in questa cartella: il modello canonico è il template dell'harness ([README](README.md)). Lo stato è quello della frontmatter di ciascun file. Formato e sezioni obbligatorie: [README](README.md); governance dei contratti: [0012](0012-behavioral-contract-governance.md).

Totale: **45** ADR, di cui **34** canonici e **11** superseded (nessun file cancellato).

| N. | Titolo | Stato | Canonico / superseded | File |
|---|---|---|---|---|
| 0001 | Le operazioni di business nuove si scrivono come Queueable Actions | a
