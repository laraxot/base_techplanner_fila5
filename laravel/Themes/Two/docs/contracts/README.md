---
title: "Contratti — Theme Two"
type: index
owner: Two
created: 2026-12-26
updated: 2026-12-26
qmd: "Theme Two contract assenti viste Blade anonime ThemeServiceProvider"
---

# Contratti — Theme Two

Standard: [contract-authoring-standard](../../../../Modules/Xot/docs/contracts/contract-authoring-standard.md) (sezione
«Contratti non-Action»); regola: [action-behavioral-contract](../../../../Modules/Xot/docs/rules/action-behavioral-contract.md).

## Stato

**Nessun contract in Two.** Motivo, verificato il 2026-12-26: `app/` contiene solo `app/Providers/ThemeServiceProvider.php`
(e un `.gitkeep` in `app/Http/Livewire`), nessuna Action; le superfici del tema sono viste Blade anonime
(`resources/views/components/*`, `pages/*`) senza classe PHP. Un contratto di comportamento richiede `action:` o
`interface:` con una classe esistente e il `@contract` nel suo docblock: qui non c'è una classe da collegare. I contratti
applicativi stanno nei moduli. Il contratto tra i JSON dei blocchi e le viste del tema è una decisione, non un contratto di
Action: [ADR 0001](../adr/0001-blocks-json-follows-view-props.md).

Se una vista del tema diventasse un componente con classe, scrivere allora qui il suo contratto, con le sei sezioni
`Input`, `Output`, `Invarianti`, `Effetti collaterali`, `Errori`, `Non fa`, e aggiungerlo a questo indice come
`[titolo](file.md)`.

<!-- harness:owner-map:v1 -->

## Harness: ownership, evidenza e recupero

Owner: **Themes/Two** (pacchetto `laraxot/theme-two`). I contratti restano accanto alle classi di questo pacchetto: root e
Xot definiscono lo standard, non copiano le promesse. Senza classe PHP non si inventano Action o contratti.

Riferimenti: [standard di authoring Xot](https://github.com/laraxot/module_xot_fila5/blob/dev/docs/contracts/contract-authoring-standard.md) · [Xot ADR 0012, governance dei contratti](../../../../Modules/Xot/docs/adr/0012-behavioral-contract-governance.md) · [ADR del tema](../adr/README.md).
