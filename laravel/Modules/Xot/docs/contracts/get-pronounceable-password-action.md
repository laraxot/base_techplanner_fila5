---
title: "Contratto — GetPronounceablePasswordAction"
type: contract
action: "Modules\\Xot\\Actions\\String\\GetPronounceablePasswordAction"
module: Xot
status: active
created: 2026-12-26
updated: 2026-12-26
qmd: "contratto GetPronounceablePasswordAction invarianti group pest ricostruito"
---

# GetPronounceablePasswordAction

Contratto di comportamento (regola: `Modules/Xot/docs/rules/action-behavioral-contract.md`). Sorgente: `app/Actions/String/GetPronounceablePasswordAction.php`.

Genera una password pronunciabile con lettere, una cifra e un simbolo, con sorgente CSPRNG. Codice: `app/Actions/String/GetPronounceablePasswordAction.php`.

Ricostruito il 2026-12-26: vedi «Provenienza» in fondo.

## Input

- `int $length = 12`: lunghezza richiesta; il valore effettivo è `max(5, $length)`.

## Output

- `string` di lunghezza `max(5, $length)`.

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| PWD-PRON-INV-1 | La lunghezza del risultato è `max(5, $length)`. Il test lo prova con: «rispetta la lunghezza richiesta e le categorie di caratteri». | `PWD-PRON-INV-1` |
| PWD-PRON-INV-2 | Il risultato contiene almeno una lettera maiuscola, una cifra e un simbolo tra `!#*-_=+:?`. Il test lo prova con: «rispetta la lunghezza richiesta e le categorie di caratteri». | `PWD-PRON-INV-2` |
| PWD-PRON-INV-3 | Le lettere alter … (riga troncata nel digest) | — (non dimostrato) |

## Effetti collaterali

Non documentato: il testo originale di questa sezione non è sopravvissuto (vedi «Provenienza»).

## Errori

Non documentato: il testo originale di questa sezione non è sopravvissuto (vedi «Provenienza»).

## Non fa

Non documentato: il testo originale di questa sezione non è sopravvissuto (vedi «Provenienza»).

## Provenienza

Il file era citato dal `@contract` della classe ma non esisteva più in `docs/contracts/` (README: spostato in
`archive/docs-legacy/contracts/` per il tetto di 100 file e poi perso). Ricostruito il 2026-12-26 da:
- `docs/digests/overflow-history.md`, sezione `contracts/get-pronounceable-password-action.md`: copia del testo originale, troncata dal
  force-cap (le parti mancanti sono segnate);
- i test che portano i group `->group('<ID>')` delle invarianti (`ContractInvariantsAreProvenTest`).

Il testo completo si recupera dalla storia Git del repository del modulo (`module_xot_fila5`); quando torna, sostituisce
questa ricostruzione mantenendo gli ID.
