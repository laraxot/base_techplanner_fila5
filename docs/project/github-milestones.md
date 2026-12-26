---
title: "Milestone GitHub per repo"
type: rule
tags: [github, milestones, governance, harness]
created: 2026-11-28
updated: 2026-11-28
qmd: "milestone github repos convention tracks epics quality docs security"
issues: []
discussions: []
---

# Milestone GitHub — convenzione fleet

Ogni repository del progetto (root + moduli + temi + bashscripts) porta gli
**stessi 4 milestone di tracciamento qualità**, più eventuali epic di dominio
`E<n>` create per iniziativa specifica.

## Perché

I milestone sono la griglia con cui le issue di qualità si distribuiscono fra
repo: senza di essi ogni repo ha invenzioni locali o il vuoto (storicamente
solo `module_user` e `module_ai` ne avevano, con schemi diversi — errore
corretto il 2026-11-28).

## I 4 milestone standard

| # | Titolo | Cosa copre | Etichette tipiche |
|---|--------|-----------|-------------------|
| Q1 | `Q1 · Qualità statica e CI` | PHPStan/Pint a zero, CI verde | `ecc-gate` |
| Q2 | `Q2 · Test e contratti` | Pest, contratti comportamentali provati | `ecc-gate`, `bmad` |
| Q3 | `Q3 · Sicurezza e privacy` | Policy, permessi, GDPR, secret scanning | `priority-P0/P1` |
| Q4 | `Q4 · Documentazione e knowledge` | ADR, contracts, wiki, QMD | `second-brain`, `documentation` |

Ogni milestone ha descrizione con la "Uscita" (exit criteria) verificabile.

## Epic di dominio

Le iniziative di dominio (es. "Epic: TechPlanner operational excellence")
creano milestone `E<n> · <titolo>` **solo** nel repo owner del dominio, con
`Source:` che cita issue/story. Non si creano epic vuoti.

## Procedura

- Provisioning: script in `bashscripts/` o loop `gh api` — vedi
  `.harness/memory/facts.md` per il comando.
- Un modulo nuovo riceve i 4 milestone alla creazione (checklist modulo).
- I milestone si contano: `gh api repos/laraxot/<repo>/milestones --jq length`
  deve essere ≥ 4 + numero di epic attive.

## Verifica

- [ ] Ogni repo ha Q1–Q4
- [ ] Le issue di qualità puntano al milestone giusto
- [ ] Le epic `E<n>` hanno `Source:` e issue collegate
