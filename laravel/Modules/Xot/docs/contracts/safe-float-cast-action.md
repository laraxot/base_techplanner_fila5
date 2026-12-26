---
title: "Contratto — SafeFloatCastAction"
type: contract
action: "Modules\\Xot\\Actions\\Cast\\SafeFloatCastAction"
module: Xot
status: active
created: 2026-12-26
updated: 2026-12-26
qmd: "contratto SafeFloatCastAction invarianti group pest ricostruito"
---

# SafeFloatCastAction

Contratto di comportamento (regola: `Modules/Xot/docs/rules/action-behavioral-contract.md`). Sorgente: `app/Actions/Cast/SafeFloatCastAction.php`.

Converte un valore `mixed` in `float` con default, con helper per intervallo, precisione, percentuale e valuta. Codice: `app/Actions/Cast/SafeFloatCastAction.php`.

Ricostruito il 2026-12-26: vedi «Provenienza» in fondo.

## Input

- `mixed $value`, `?float $default = 0.0`.

## Output

- `float`. Regole: float finito invariato; non finito → default; int → float; null → default; stringa → `parseStringToFloat`; bool → `1.0`/`0.0`; array con un solo elemento → ricorsione sull'elemento; oggetto con `__toString` → parse; altro → default.
- `executeWithRange`: clamp tra min e max. `executeWithPrecision`: `round` con precisione minima 0. `executeAsPercentage`: clamp 0–100. `executeAsCurrency`: valore assoluto arrotondato a 2 decimali.

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| CAST-FLOAT-INV-1 | Una stringa numeric … (riga troncata nel digest) Il test lo prova con: «handles decimal comma». | `CAST-FLOAT-INV-1` |

## Effetti collaterali

Non documentato: il testo originale di questa sezione non è sopravvissuto (vedi «Provenienza»).

## Errori

Non documentato: il testo originale di questa sezione non è sopravvissuto (vedi «Provenienza»).

## Non fa

Non documentato: il testo originale di questa sezione non è sopravvissuto (vedi «Provenienza»).

## Provenienza

Il file era citato dal `@contract` della classe ma non esisteva più in `docs/contracts/` (README: spostato in
`archive/docs-legacy/contracts/` per il tetto di 100 file e poi perso). Ricostruito il 2026-12-26 da:
- `docs/digests/overflow-history.md`, sezione `contracts/safe-float-cast-action.md`: copia del testo originale, troncata dal
  force-cap (le parti mancanti sono segnate);
- i test che portano i group `->group('<ID>')` delle invarianti (`ContractInvariantsAreProvenTest`).

Il testo completo si recupera dalla storia Git del repository del modulo (`module_xot_fila5`); quando torna, sostituisce
questa ricostruzione mantenendo gli ID.
