---
title: "Contratto — RangeIntersectAction"
type: contract
action: "Modules\\Xot\\Actions\\Arr\\RangeIntersectAction"
module: Xot
status: active
created: 2026-12-26
updated: 2026-12-26
qmd: "contratto RangeIntersectAction invarianti group pest ricostruito"
---

# RangeIntersectAction

Contratto di comportamento (regola: `Modules/Xot/docs/rules/action-behavioral-contract.md`). Sorgente: `app/Actions/Arr/RangeIntersectAction.php`.

Scopo, dall'indice [README](README.md): Calcola l'intersezione tra due intervalli interi `[a0, b0]` e `[a1, b1]` con una catena di rami.

Ricostruito il 2026-12-26: vedi «Provenienza» in fondo.

## Input

Firma: `execute(int $a0, int $b0, int $a1, int $b1): array|bool`. Descrizione originale non disponibile.

## Output

Firma: `execute(int $a0, int $b0, int $a1, int $b1): array|bool`. Descrizione originale non disponibile.

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| ARR-RANGE-INV-1 | Regola originale non disponibile; la asserisce il test che porta il group: «calculates range intersection correctly» (`tests/Unit/Actions/Arr/RangeIntersectActionTest.php`). | `ARR-RANGE-INV-1` |
| ARR-RANGE-INV-2 | Regola originale non disponibile; la asserisce il test che porta il group: «calculates range intersection correctly» (`tests/Unit/Actions/Arr/RangeIntersectActionTest.php`). | `ARR-RANGE-INV-2` |
| ARR-RANGE-INV-3 | Regola originale non disponibile; la asserisce il test che porta il group: «calculates range intersection correctly» (`tests/Unit/Actions/Arr/RangeIntersectActionTest.php`). | `ARR-RANGE-INV-3` |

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
