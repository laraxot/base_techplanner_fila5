---
title: "INDEX contratti — Theme Zero"
type: index
theme: Zero
status: active
created: 2026-11-27
updated: 2026-12-08
qmd: "theme zero contracts index machine readable"
---

# Theme Zero behavioral contract index

Inventario machine-readable dei contratti di comportamento del tema **Zero**.
Il tema non ha Action (`app/` contiene solo `.gitkeep`) e le sue superfici sono viste
Blade anonime senza classe PHP: non ci sono file `type: contract`. La tabella di
lavoro e' in [index.md](index.md).

Il tema copre il layout guest/pubblico: le regole di business stanno nei
[contratti del modulo Restaurant](../../../../Modules/Restaurant/docs/contracts/README.md).

## Contratti

Nessuno (il tema non ha Action ne' classi PHP).

## Autore

Usa il template [_template.md](_template.md) e il formato descritto in [README.md](README.md).
Se una vista del tema diventasse un componente con classe (`View\Components\...`),
scrivere allora un `presentation-contract` con `contract: <FQCN>`.
