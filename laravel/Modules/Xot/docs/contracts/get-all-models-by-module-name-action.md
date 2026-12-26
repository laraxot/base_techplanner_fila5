---
title: "Contratto — GetAllModelsByModuleNameAction"
type: contract
action: "Modules\\Xot\\Actions\\Model\\GetAllModelsByModuleNameAction"
module: Xot
status: active
created: 2026-12-26
updated: 2026-12-26
qmd: "contratto GetAllModelsByModuleNameAction invarianti group pest ricostruito"
---

# GetAllModelsByModuleNameAction

Contratto di comportamento (regola: `Modules/Xot/docs/rules/action-behavioral-contract.md`). Sorgente: `app/Actions/Model/GetAllModelsByModuleNameAction.php`.

Elenca le classi modello di un modulo leggendo `app/Models`. Codice: `app/Actions/Model/GetAllModelsByModuleNameAction.php`.

Ricostruito il 2026-12-26: vedi «Provenienza» in fondo.

## Input

- `string $moduleName`: nome del modulo.

## Output

- `array<string, class-string>`: chiave = nome snake del file (senza `.php`), valore = FQCN `Modules\<Mod>\Models\<Nome>`.

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| GET-ALL-MODELS-MOD-INV-1 | Modulo inesistente o senza `app/Models`: ritorna `[]`. Prova: `execute()`. | — (non dimostrato) |
| GET-ALL-MODELS-MOD-INV-2 | Sono letti solo i file `.php` direttamente nella cartella (non ricorsivo). Prova: `execute()`. | — (non dimostrato) |
| GET-ALL-MODELS-MOD-INV-3 | Le classi astratte sono escluse tramite `ReflectionClass::isAbstract()`. Prova: `execute()`. Test: Il test lo prova con: «filters abstract classes out». | `GET-ALL-MODELS-MOD-INV-3` |

## Effetti collaterali

Non documentato: il testo originale di questa sezione non è sopravvissuto (vedi «Provenienza»).

## Errori

Non documentato: il testo originale di questa sezione non è sopravvissuto (vedi «Provenienza»).

## Non fa

Non documentato: il testo originale di questa sezione non è sopravvissuto (vedi «Provenienza»).

## Provenienza

Il file era citato dal `@contract` della classe ma non esisteva più in `docs/contracts/` (README: spostato in
`archive/docs-legacy/contracts/` per il tetto di 100 file e poi perso). Ricostruito il 2026-12-26 da:
- `docs/digests/overflow-history.md`, sezione `contracts/get-all-models-by-module-name-action.md`: copia del testo originale, troncata dal
  force-cap (le parti mancanti sono segnate);
- i test che portano i group `->group('<ID>')` delle invarianti (`ContractInvariantsAreProvenTest`).

Il testo completo si recupera dalla storia Git del repository del modulo (`module_xot_fila5`); quando torna, sostituisce
questa ricostruzione mantenendo gli ID.
