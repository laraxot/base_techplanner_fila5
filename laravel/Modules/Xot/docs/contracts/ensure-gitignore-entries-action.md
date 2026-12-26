---
title: "Contratto — EnsureGitignoreEntriesAction"
type: contract
action: "Modules\\Xot\\Actions\\File\\EnsureGitignoreEntriesAction"
module: Xot
status: active
created: 2026-12-26
updated: 2026-12-26
qmd: "contratto EnsureGitignoreEntriesAction invarianti group pest ricostruito"
---

# EnsureGitignoreEntriesAction

Contratto di comportamento (regola: `Modules/Xot/docs/rules/action-behavioral-contract.md`). Sorgente: `app/Actions/File/EnsureGitignoreEntriesAction.php`.

Aggiunge a un `.gitignore` le due righe necessarie per un link di asset (`<nome>/` e `<nome>`), se mancano. Codice: `app/Actions/File/EnsureGitignoreEntriesAction.php:21-52`.

Ricostruito il 2026-12-26: vedi «Provenienza» in fondo.

## Input

- `string $gitignorePath`: percorso del `.gitignore` (`execute`, riga 26).
- `string $name`: nome del link, es. `Xot` (riga 26).
- `string $header = ''`: testo iniziale se il file manca (riga 26).

## Output

- `list<string>`: le righe aggiunte, nell'ordine `<nome>/`, `<nome>` (righe 40-50). `[]` se nulla è cambiato.

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| FILE-GITIGNORE-INV-1 | Una riga è aggiunta solo se, dopo `trim`, non è già presente come riga esatta. … (riga troncata nel digest) | — (non dimostrato) |
| FILE-GITIGNORE-INV-2 | Regola originale non disponibile; la asserisce il test che porta il group: «aggiunge le due righe del link (cartella reale e symlink) una sola volta» (`tests/Unit/Actions/File/EnsureGitignoreEntriesActionTest.php`). | `FILE-GITIGNORE-INV-2` |

## Effetti collaterali

Non documentato: il testo originale di questa sezione non è sopravvissuto (vedi «Provenienza»).

## Errori

Non documentato: il testo originale di questa sezione non è sopravvissuto (vedi «Provenienza»).

## Non fa

Non documentato: il testo originale di questa sezione non è sopravvissuto (vedi «Provenienza»).

## Provenienza

Il file era citato dal `@contract` della classe ma non esisteva più in `docs/contracts/` (README: spostato in
`archive/docs-legacy/contracts/` per il tetto di 100 file e poi perso). Ricostruito il 2026-12-26 da:
- `docs/digests/overflow-history.md`, sezione `contracts/ensure-gitignore-entries-action.md`: copia del testo originale, troncata dal
  force-cap (le parti mancanti sono segnate);
- i test che portano i group `->group('<ID>')` delle invarianti (`ContractInvariantsAreProvenTest`).

Il testo completo si recupera dalla storia Git del repository del modulo (`module_xot_fila5`); quando torna, sostituisce
questa ricostruzione mantenendo gli ID.
