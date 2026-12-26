---
title: "Contratto — ListMainModuleCandidatesAction"
type: contract
action: "Modules\\Xot\\Actions\\ListMainModuleCandidatesAction"
module: Xot
status: active
created: 2026-12-26
updated: 2026-12-26
qmd: "contratto ListMainModuleCandidatesAction invarianti group pest ricostruito"
---

# ListMainModuleCandidatesAction

Contratto di comportamento (regola: `Modules/Xot/docs/rules/action-behavioral-contract.md`). Sorgente: `app/Actions/ListMainModuleCandidatesAction.php`.

Elenca i moduli abilitati che possono essere il modulo principale, cioè quelli con un pannello Filament. Codice: `app/Actions/ListMainModuleCandidatesAction.php` (classe a riga 20, `execute()` a riga 27).

Ricostruito il 2026-12-26: vedi «Provenienza» in fondo.

## Input

- Nessuno.

## Output

- `array<string, string>`: nome => nome, ordinato per chiave.

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| MAIN-MODULE-CANDIDATES-INV-1 | Solo moduli abilitati (`Module::allEnabled()`). | — (non dimostrato) |
| MAIN-MODULE-CANDIDATES-INV-2 | Un modulo è candidato solo se esiste il file `app/Providers/Filament/AdminPanelProvider.php`. Il test lo prova con: «the main module can only be one that has an admin panel». | `MAIN-MODULE-CANDIDATES-INV-2` |
| MAIN-MODULE-CANDIDATES-INV-3 | Il risultato è ordinato per nome. | — (non dimostrato) |

## Effetti collaterali

Non documentato: il testo originale di questa sezione non è sopravvissuto (vedi «Provenienza»).

## Errori

Non documentato: il testo originale di questa sezione non è sopravvissuto (vedi «Provenienza»).

## Non fa

Non documentato: il testo originale di questa sezione non è sopravvissuto (vedi «Provenienza»).

## Provenienza

Il file era citato dal `@contract` della classe ma non esisteva più in `docs/contracts/` (README: spostato in
`archive/docs-legacy/contracts/` per il tetto di 100 file e poi perso). Ricostruito il 2026-12-26 da:
- `docs/digests/overflow-history.md`, sezione `contracts/list-main-module-candidates-action.md`: copia del testo originale, troncata dal
  force-cap (le parti mancanti sono segnate);
- i test che portano i group `->group('<ID>')` delle invarianti (`ContractInvariantsAreProvenTest`).

Il testo completo si recupera dalla storia Git del repository del modulo (`module_xot_fila5`); quando torna, sostituisce
questa ricostruzione mantenendo gli ID.
