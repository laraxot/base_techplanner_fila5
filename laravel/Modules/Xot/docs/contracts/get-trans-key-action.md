---
title: "Contratto — GetTransKeyAction"
type: contract
action: "Modules\\Xot\\Actions\\GetTransKeyAction"
module: Xot
status: active
created: 2026-12-26
updated: 2026-12-26
qmd: "contratto GetTransKeyAction invarianti group pest ricostruito"
---

# GetTransKeyAction

Contratto di comportamento (regola: `Modules/Xot/docs/rules/action-behavioral-contract.md`). Sorgente: `app/Actions/GetTransKeyAction.php`.

Costruisce la chiave di traduzione `modulo::chiave` a partire da una classe, o dallo stack di chiamata se la classe non appartiene a un modulo. Codice: `app/Actions/GetTransKeyAction.php` (classe a riga 17, `execute()` a riga 20).

Ricostruito il 2026-12-26: vedi «Provenienza» in fondo.

## Input

- `string $class = ''`: FQCN. Se vuoto, si usa il chiamante dallo stack.

## Output

- `string`: `modulo::chiave`, con modulo in minuscolo.

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| GET-TRANS-KEY-INV-1 | Con classe di modulo `Modules\<M>\...`: modulo = segmento 1 in minuscolo; tipo = singolare del penultimo segmento; il suffisso del tipo è rimosso dal nome; poi snake. | — (non dimostrato) |
| GET-TRANS-KEY-INV-2 | Un prefisso verbale (`dashboard`, `list`, `get`, `manage`, `edit`, `view`, `create`) è rimosso, così come i | — (non dimostrato) |
| XOT-TRANSKEY-INV-1 | Regola originale non disponibile; la asserisce il test che porta il group: «keeps dashboard as file key instead of emptying the slug» (`tests/Unit/Actions/GetTransKeyActionTest.php`). | `XOT-TRANSKEY-INV-1` |

## Effetti collaterali

Non documentato: il testo originale di questa sezione non è sopravvissuto (vedi «Provenienza»).

## Errori

Non documentato: il testo originale di questa sezione non è sopravvissuto (vedi «Provenienza»).

## Non fa

Non documentato: il testo originale di questa sezione non è sopravvissuto (vedi «Provenienza»).

## Provenienza

Il file era citato dal `@contract` della classe ma non esisteva più in `docs/contracts/` (README: spostato in
`archive/docs-legacy/contracts/` per il tetto di 100 file e poi perso). Ricostruito il 2026-12-26 da:
- `docs/digests/overflow-history.md`, sezione `contracts/get-trans-key-action.md`: copia del testo originale, troncata dal
  force-cap (le parti mancanti sono segnate);
- i test che portano i group `->group('<ID>')` delle invarianti (`ContractInvariantsAreProvenTest`).

Il testo completo si recupera dalla storia Git del repository del modulo (`module_xot_fila5`); quando torna, sostituisce
questa ricostruzione mantenendo gli ID.
