---
title: "Contratto — GetModuleNameByClassAction"
type: contract
action: "Modules\\Xot\\Actions\\Module\\GetModuleNameByClassAction"
module: Xot
status: active
created: 2026-12-26
updated: 2026-12-26
qmd: "contratto GetModuleNameByClassAction invarianti group pest ricostruito"
---

# GetModuleNameByClassAction

Contratto di comportamento (regola: `Modules/Xot/docs/rules/action-behavioral-contract.md`). Sorgente: `app/Actions/Module/GetModuleNameByClassAction.php`.

Scopo, dall'indice [README](README.md): Estrae il nome del modulo da un FQCN di modello, come il segmento tra `Modules\` e `\Models\`.

Ricostruito il 2026-12-26: vedi «Provenienza» in fondo.

## Input

Firma: `execute(string $model_class): string`. Descrizione originale non disponibile.

## Output

Firma: `execute(string $model_class): string`. Descrizione originale non disponibile.

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| MODULE-NAME-CLASS-INV-1 | Regola originale non disponibile; la asserisce il test che porta il group: «extracts module name from class and model class» (`tests/Unit/Actions/Module/GetModuleNameActionsTest.php`); «returns extracted fragment for non-module class signatures» (`tests/Unit/Actions/Module/GetModuleNameActionsTest.php`); «get module name by class action works» (`tests/Unit/Actions/Module/ModuleActionsTest.php`). | `MODULE-NAME-CLASS-INV-1` |

## Effetti collaterali

Non documentato: il testo originale di questa sezione non è sopravvissuto (vedi «Provenienza»).

## Errori

Non documentato: il testo originale di questa sezione non è sopravvissuto (vedi «Provenienza»).

## Non fa

Non documentato: il testo originale di questa sezione non è sopravvissuto (vedi «Provenienza»).

## Provenienza

Il file era citato dal `@contract` della classe ma non esisteva più in `docs/contracts/` (README: spostato in
`archive/docs-legacy/contracts/` per il tetto di 100 file e poi perso). Ricostruito il 2026-12-26 da:
- nessuna copia nel digest `docs/digests/overflow-history.md`: Input e Output sono la firma del codice, lo Scopo è la riga dell'indice README;
- i test che portano i group `->group('<ID>')` delle invarianti (`ContractInvariantsAreProvenTest`).

Il testo completo si recupera dalla storia Git del repository del modulo (`module_xot_fila5`); quando torna, sostituisce
questa ricostruzione mantenendo gli ID.
