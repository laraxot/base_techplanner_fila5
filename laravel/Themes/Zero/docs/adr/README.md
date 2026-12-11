---
title: "ADR — Theme Zero"
type: index
owner: Zero
updated: 2026-12-08
qmd: "Theme Zero ADR architecture decision record MADR formato asset Vite symlink"
---

# ADR — Theme Zero

Un ADR del tema Zero registra una scelta difficile da invertire, sorprendente o frutto di un trade-off reale su struttura del tema, build degli asset e confini tra tema e moduli. Ogni affermazione ha un file di prova. Le decisioni di business restano negli ADR del modulo interessato. Template: [0000-template](0000-template.md).

## Formato MADR

Frontmatter (`title`, `type: decision`, `status`, `created`, `updated`, `decision-makers`, `module`, `qmd`) e sezioni nell'ordine: `## Contesto`, `## Driver della decisione`, `## Alternative scartate`, `## Decisione`, `## Conseguenze`, `## Conferma`. Nome file canonico `NNNN-slug.md` in kebab-case senza data; eccezioni: `README.md`, `INDEX.md` (stub superseded), `0000-template.md`, `index.md`.

## ADR presenti

- [Le pagine auth rendono i widget del modulo User e caricano il CSS del pannello](0001-auth-pages-render-module-widgets-with-panel-css.md) — `accepted`.
- [Tema Zero = presentazione guest](0001-presentation-only.md) — `accepted` (2026-11-27): niente dominio ordine nel tema.
- [Zero non contiene classi PHP: modelli, widget e logica stanno nei moduli](0002-theme-as-dress-no-php.md) — `accepted`.
- [Gli asset del tema si compilano nel tema e si servono per symlink](0003-theme-assets-are-built-in-theme-and-served-by-symlink.md) — `accepted`.

Elenco con stato: [index.md](index.md) ([INDEX.md](INDEX.md) è uno stub `superseded`).

<!-- harness:owner-map:v1 -->

## Harness: ownership, evidenza e recupero (2026-11-27)

Owner: **Themes/Zero** (repository Git `theme_zero_fila5`, potenzialmente indipendente). Ogni decisione su codice, dominio o tema di questo package sta in questa cartella; il root registra soltanto i vincoli di composizione. Un ADR richiede una scelta reale, difficile da invertire, con alternative e conseguenze, più una **Conferma** ripetibile (oppure la dichiarazione esplicita che manca). Non creare ADR fittizi per riempire un indice e non sostituire quelli esistenti. Le viste Blade anonime non sono Action di dominio: non produrre falsi behavioral contract.

Riferimenti: [decisione harness del progetto](https://github.com/festionali/base_restaurant_fila5/blob/dev/docs/adr/harness-adoption.md) · [esecuzione dell'harness](https://github.com/festionali/base_restaurant_fila5/blob/dev/.harness/README.md) · [Xot ADR 0018, harness](https://github.com/festionali/base_restaurant_fila5/blob/dev/laravel/Modules/Xot/docs/adr/0018-agent-harness.md) · [Xot ADR 0012, governance dei contratti](https://github.com/festionali/base_restaurant_fila5/blob/dev/laravel/Modules/Xot/docs/adr/0012-behavioral-contract-governance.md) · [confine LaravelDay/harness Xot](https://github.com/laraxot/module_xot_fila5/blob/dev/docs/adr/0042-laravel-day-harness-adoption-boundary.md) · [issue #95](https://github.com/festionali/base_restaurant_fila5/issues/95) · [contratti del package](../contracts/README.md).

- **BMAD**: la Story dell'owner è il Task Contract; prima di cambiare una decisione o una promessa fissa `scope`, `must_not_change`, `evidence`, `approval_required` nei task rischiosi.
- **Verifica**: `php .harness/bin/verify` dalla root controlla solo la struttura; la prova funzionale (Pest dell'owner, browser E2E) è separata. Senza group Pest o con suite non eseguita lo stato è **NON DIMOSTRATO**, mai PASS presunto.
- **ECC**: un indice con marker di merge è invalido; citare una suite non significa averla eseguita (`pass`, `fail`, `non eseguito`).
- **Second Brain**: QMD/Graphify e `.harness/memory/{facts,lessons}.md` sono puntatori a evidenza datata, non copie degli ADR.
