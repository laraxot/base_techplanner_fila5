---
title: "Contratto — GetModuleConfigDataAction"
type: contract
action: "Modules\\Xot\\Actions\\Config\\GetModuleConfigDataAction"
module: Xot
status: active
created: 2026-12-26
updated: 2026-12-26
qmd: "contratto GetModuleConfigDataAction invarianti group pest ricostruito"
---

# GetModuleConfigDataAction

Contratto di comportamento (regola: `Modules/Xot/docs/rules/action-behavioral-contract.md`). Sorgente: `app/Actions/Config/GetModuleConfigDataAction.php`.

Dalla classe di un modello, Resource o pagina di un modulo, risolve la sua `{Modulo}ConfigData` e ne restituisce un'istanza. Codice: `app/Actions/Config/ResolveModuleConfigDataAction.php:18-58`.

Ricostruito il 2026-12-26: vedi «Provenienza» in fondo.

## Input

- `string $class`: FQCN di una classe di un modulo (`execute`, riga 22). Per `dataClassFor`: stesso input (riga 39).

## Output

- `?Data`: istanza di `{Modulo}ConfigData`, oppure `null` (righe 22-32).
- `dataClassFor()` (statico): `class-string<Data>|null`, il FQCN della ConfigData (righe 39-58).

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| CONFIG-RESOLVE-INV-1 | Una classe che non inizia con `Modules\` non ha ConfigData: `null`. … (riga troncata nel digest) Il test lo prova con: «module without a config data resolves to null». | `CONFIG-RESOLVE-INV-1` |

## Effetti collaterali

Non documentato: il testo originale di questa sezione non è sopravvissuto (vedi «Provenienza»).

## Errori

Non documentato: il testo originale di questa sezione non è sopravvissuto (vedi «Provenienza»).

## Non fa

Non documentato: il testo originale di questa sezione non è sopravvissuto (vedi «Provenienza»).

## Provenienza

Il file era citato dal `@contract` della classe ma non esisteva più in `docs/contracts/` (README: spostato in
`archive/docs-legacy/contracts/` per il tetto di 100 file e poi perso). Ricostruito il 2026-12-26 da:
- `docs/digests/overflow-history.md`, sezione `contracts/resolve-module-config-data-action.md`: copia del testo originale, troncata dal
  force-cap (le parti mancanti sono segnate);
- i test che portano i group `->group('<ID>')` delle invarianti (`ContractInvariantsAreProvenTest`).

Il testo completo si recupera dalla storia Git del repository del modulo (`module_xot_fila5`); quando torna, sostituisce
questa ricostruzione mantenendo gli ID.
