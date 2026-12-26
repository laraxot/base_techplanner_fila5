---
title: "Contratto — CreateRelativeSymlinkAction"
type: contract
action: "Modules\\Xot\\Actions\\File\\CreateRelativeSymlinkAction"
module: Xot
status: active
created: 2026-12-26
updated: 2026-12-26
qmd: "contratto CreateRelativeSymlinkAction invarianti group pest ricostruito"
---

# CreateRelativeSymlinkAction

Contratto di comportamento (regola: `Modules/Xot/docs/rules/action-behavioral-contract.md`). Sorgente: `app/Actions/File/CreateRelativeSymlinkAction.php`.

Crea un symlink con destinazione relativa alla cartella del link, così il progetto resta valido se cambia percorso. Codice: `app/Actions/File/CreateRelativeSymlinkAction.php:23-93`.
Nota: la classe non usa il trait `QueueableAction`.

Ricostruito il 2026-12-26: vedi «Provenienza» in fondo.

## Input

- `string $source`: cartella o file di destinazione, che deve esistere (`execute`, riga 28).
- `string $link`: percorso del link da creare (riga 28).

## Output

- `string`: la destinazione relativa scritta nel link (riga 33).

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| FILE-SYMLINK-INV-1 | Regola originale non disponibile; la asserisce il test che porta il group: «crea public_html/themes/<tema> come ../../laravel/Themes/<tema>/public» (`tests/Unit/Actions/File/CreateRelativeSymlinkActionTest.php`); «il link relativo funziona anche dopo aver spostato il progetto» (`tests/Unit/Actions/File/CreateRelativeSymlinkActionTest.php`). | `FILE-SYMLINK-INV-1` |

## Effetti collaterali

Non documentato: il testo originale di questa sezione non è sopravvissuto (vedi «Provenienza»).

## Errori

Non documentato: il testo originale di questa sezione non è sopravvissuto (vedi «Provenienza»).

## Non fa

Non documentato: il testo originale di questa sezione non è sopravvissuto (vedi «Provenienza»).

## Provenienza

Il file era citato dal `@contract` della classe ma non esisteva più in `docs/contracts/` (README: spostato in
`archive/docs-legacy/contracts/` per il tetto di 100 file e poi perso). Ricostruito il 2026-12-26 da:
- `docs/digests/overflow-history.md`, sezione `contracts/create-relative-symlink-action.md`: copia del testo originale, troncata dal
  force-cap (le parti mancanti sono segnate);
- i test che portano i group `->group('<ID>')` delle invarianti (`ContractInvariantsAreProvenTest`).

Il testo completo si recupera dalla storia Git del repository del modulo (`module_xot_fila5`); quando torna, sostituisce
questa ricostruzione mantenendo gli ID.
