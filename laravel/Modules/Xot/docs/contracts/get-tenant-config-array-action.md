---
title: "Contratto — GetTenantConfigArrayAction"
type: contract
action: "Modules\\Xot\\Actions\\Config\\GetTenantConfigArrayAction"
module: Xot
status: active
created: 2026-12-26
updated: 2026-12-26
qmd: "contratto GetTenantConfigArrayAction invarianti group pest ricostruito"
---

# GetTenantConfigArrayAction

Contratto di comportamento (regola: `Modules/Xot/docs/rules/action-behavioral-contract.md`). Sorgente: `app/Actions/Config/GetTenantConfigArrayAction.php`.

Scopo, dall'indice [README](README.md): Legge il file di configurazione del tenant `{name}.php` e restituisce il suo array con sole chiavi stringa.

Ricostruito il 2026-12-26: vedi «Provenienza» in fondo.

## Input

Firma: `execute(string $name): array`. Descrizione originale non disponibile.

## Output

Firma: `execute(string $name): array`. Descrizione originale non disponibile.

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| CONFIG-TENANT-ARR-INV-1 | Regola originale non disponibile; la asserisce il test che porta il group: «returns empty array when tenant config file does not exist» (`tests/Unit/Actions/Config/GetTenantConfigArrayActionTest.php`); «returns config array when file exists and contains array» (`tests/Unit/Actions/Config/GetTenantConfigArrayActionTest.php`). | `CONFIG-TENANT-ARR-INV-1` |
| CONFIG-TENANT-ARR-INV-2 | Regola originale non disponibile; la asserisce il test che porta il group: «returns empty array when required file does not return an array» (`tests/Unit/Actions/Config/GetTenantConfigArrayActionTest.php`). | `CONFIG-TENANT-ARR-INV-2` |
| CONFIG-TENANT-PATH-INV-1 | Regola originale non disponibile; la asserisce il test che porta il group: «gets tenant config array correctly» (`tests/Unit/Actions/Config/GetTenantConfigActionsTest.php`). | `CONFIG-TENANT-PATH-INV-1` |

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
