---
title: "Topic schema"
type: digest
status: active
qmd: "digest ceiling 100 schema"
---

# Topic schema

Sintesi automatica di 3 documenti (chiave `schema`).

## Rating Module Schema

_Fonte: `schema.md`_

# Rating Module Schema

> **Purpose:** Defines folder rules, frontmatter standards, and workflows for AI agents.

## Module Identity

- **Name:** Rating
- **Type:** Laravel Module (Laraxot)
- **Location:** `laravel/Modules/Rating/`
- **Docs:** `laravel/Modules/Rating/docs/`

## Wiki Rules

### raw/ Rules
- ✅ Immutable: AI reads but never modifies or deletes
- ✅ Drop liberally: articles, code snippets, decisions
- ✅ Subdivide by type: `articles/`, `papers/`, `code-examples/`, `decisions/`

### wiki/ Rules
- ✅ AI-owned: synthesizes raw documents into structured knowledge
- ✅ Every page MUST have YAML frontmatter
- ✅ Link related pages via `related:` in frontmatter
- ✅ Update `index.md` and `log.md` after each operation

### YAML Frontmatter Standard

```yaml
---
title: "Page Title"

## Wiki Schema - Rating

_Fonte: `wiki/SCHEMA.md`_

# Wiki Schema - Rating

Istruzioni per l'LLM su come mantenere questa wiki.

## Struttura

```
docs/
├── wiki/
│   ├── index.md           # Catalogo
│   ├── log.md             # Registro
│   ├── schema.md          # Questo file
│   ├── SCHEMA.md          # Questo file (case-duplicate di schema.md)
│   ├── concepts/          # Pattern, architettura
│   ├── entities/          # Modelli, azioni
│   ├── sources/           # Doc esterna
│   └── comparisons/       # Tabelle comparative
└── raw/                   # Sorgenti immutable
```

## Convenzioni

- File: kebab-case (es. `entity-user.md`)
- Frontmatter: title, description, tags, created
- Cross-ref: `[Link](../concepts/name.md)`
- NON modificare mai `docs/raw/`

## Wiki Schema - Rating

_Fonte: `wiki/schema.md`_

# Wiki Schema - Rating

Istruzioni per l'LLM su come mantenere questa wiki.

## Struttura

```
docs/
├── wiki/
│   ├── index.md           # Catalogo
│   ├── log.md             # Registro
---
│   ├── schema.md          # Questo file
---
│   ├── schema.md          # Questo file
---
---
│   ├── schema.md          # Questo file
---
---
│   ├── schema.md          # Questo file
---
│   ├── SCHEMA.md          # Questo file
---
---
---
---
│   ├── schema.md          # Questo file
│   ├── SCHEMA.md          # Questo file (case-duplicate di schema.md)
