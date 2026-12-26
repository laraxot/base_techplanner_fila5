---
title: "Contratto — GetModuleConfigAction"
type: contract
action: "Modules\\Xot\\Actions\\Module\\GetModuleConfigAction"
module: Xot
status: active
created: 2026-12-26
updated: 2026-12-26
qmd: "contratto GetModuleConfigAction invarianti group pest ricostruito"
---

# GetModuleConfigAction

Contratto di comportamento (regola: `Modules/Xot/docs/rules/action-behavioral-contract.md`). Sorgente: `app/Actions/Module/GetModuleConfigAction.php`.

Scopo, dall'indice [README](README.md): Carica il file di configurazione `{config}.php` della cartella `config` di un modulo e restituisce il suo array con sole chiavi stringa.

Ricostruito il 2026-12-26: vedi «Provenienza» in fondo.

## Input

Firma: `execute(string $moduleName, string $config): array`. Descrizione originale non disponibile.

## Output

Firma: `execute(string $moduleName, string $config): array`. Descrizione originale non disponibile.

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| MODULE-CONFIG-INV-1 | Regola originale non disponibile; la asserisce il test che porta il group: «returns config array from module config file» (`tests/Unit/Actions/Module/GetModuleConfigActionTest.php`); «throws when config file is missing» (`tests/Unit/Actions/Module/GetModuleConfigActionTest.php`); «get module config action works» (`tests/Unit/Actions/Module/ModuleActionsTest.php`). | `MODULE-CONFIG-INV-1` |
| MODULE-CONFIG-INV-2 | Regola originale non disponibile; la asserisce il test che porta il group: «throws when config file does not return array» (`tests/Unit/Actions/Module/GetModuleConfigActionTest.php`). | `MODULE-CONFIG-INV-2` |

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
