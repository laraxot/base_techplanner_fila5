---
title: "Contratti — Theme Elephas"
type: index
owner: Elephas
created: 2026-12-28
updated: 2026-12-28
qmd: "Theme Elephas contratti presentation-contract assenti viste Blade anonime"
---

# Contratti — Theme Elephas

Standard: [contract-authoring-standard](../../../../Modules/Xot/docs/contracts/contract-authoring-standard.md).

## Stato

**Nessun contratto in Elephas.** Il tema non ha Action: in `app/` c'è solo `Providers/ThemeServiceProvider.php` e le sue superfici sono viste
Blade anonime. I contratti applicativi stanno nei moduli. Se una vista diventa un componente con classe, si scrive qui un
`presentation-contract` con `contract: <FQCN>`.

Vedi anche gli [ADR del tema](../adr/README.md) e l'[harness Xot](https://github.com/laraxot/module_xot_fila5/blob/dev/docs/adr/0018-agent-harness.md).
