---
title: "Contratto — ResolveLocalizedBlockDataAction (UI)"
type: contract
action: "Modules\\UI\\Actions\\Block\\ResolveLocalizedBlockDataAction"
module: UI
status: accepted
tags: [contract, action, blocks, cms, localization]
created: 2026-11-24
updated: 2026-12-26
qmd: "GetLocalizedBlockDataAction ResolveLocalizedBlockDataAction Cms class_exists delega blocchi localizzati"
---

# ResolveLocalizedBlockDataAction (UI)

Sorgente: `app/Actions/Block/ResolveLocalizedBlockDataAction.php`, il cui docblock porta
`@contract docs/contracts/resolve-localized-block-data-action.md`. Delega a `Modules\Cms\Actions\ResolveLocalizedBlockDataAction`.
Ha una gemella, `app/Actions/Block/GetLocalizedBlockDataAction.php` (contratto [get-localized-block-data-action](get-localized-block-data-action.md)):
stesso codice, cambia solo il nome stringa del resolver di Cms (`GetLocalizedBlockDataAction`). Verificato il 2026-12-26
con `diff` dei due file; prima di questa data la frontmatter di questo contratto indicava per errore la gemella.
Perché è fatta così:
[ADR delega opzionale a Cms](../adr/0004-optional-cms-delegation-for-block-data.md). Chiamante: `View/Components/Render/Block.php::render()`.

## Input

- `array<string, mixed> $viewParams`: il `data` del blocco, già con chiavi stringa.

## Output

- `array<string, mixed>`: i dati risolti da `Modules\Cms\Actions\ResolveLocalizedBlockDataAction::execute()`, oppure
  `$viewParams` invariato se Cms non c'è, se il resolver non ha `execute()` o se non ritorna un array.

## Invarianti

`ResolveLocalizedBlockDataAction` e' **deprecata**: gemella di `GetLocalizedBlockDataAction` (stesso codice, cambia solo il
nome stringa del resolver di Cms; verificato con `diff` il 2026-12-26) e il prefisso `Resolve*` e' vietato
dall'[ADR Xot 0016](../../../Xot/docs/adr/0016-action-names-get-not-resolve.md). Le invarianti `UI-BLOCKDATA-INV-1` ... `-INV-4`
sono definite una volta sola, nel contratto canonico [get-localized-block-data-action.md](get-localized-block-data-action.md)
(`ContractInvariantsAreProvenTest`: un ID, un contratto). I group sono dimostrati sulla gemella: per questa classe valgono per
identita' del codice, non per un test proprio. Chiamante rimasto (2026-12-26):
`Themes/TwentyOne/resources/views/components/blocks/footer_links/data_driven.blade.php`, da portare a `GetLocalizedBlockDataAction`.

## Effetti collaterali

- Nessuno proprio. Risolve dal container la classe di Cms; gli effetti sono quelli del resolver di Cms (che non scrive).

## Errori

- `UnexpectedValueException('Block view data must have string keys.')` se il resolver di Cms ritorna un array con chiavi
  non stringa. Le eccezioni del resolver di Cms risalgono invariate.

## Non fa

- Non localizza nulla da sé: la logica (URL e locale) è in `Modules/Cms/app/Actions/ResolveLocalizedBlockDataAction.php`.
- Non sceglie la vista né controlla che esista (`Render\Block`).
- Non mette in cache il risultato.
- Non va "irrobustita" con `use Modules\Cms\...` o con un `require` di Cms in `module.json`: rompe l'indipendenza di UI.

## Limiti noti

- Due classi UI quasi identiche (`GetLocalizedBlockDataAction` e `ResolveLocalizedBlockDataAction`), come in Cms: quale delle due resta è una decisione non presa.
- Il nome del resolver di Cms è una stringa nel codice (`ResolveLocalizedBlockDataAction.php`, variabile `$cmsAction`): una rinomina in Cms lo spegne senza errori. Il test `names a Cms resolver class that really exists` controlla solo la stringa della gemella (`Modules\Cms\Actions\GetLocalizedBlockDataAction`): per questa classe nessun test lo segnala.

## Riconciliazione documentale (2026-11-27)

Questo file aveva un conflitto Git irrisolto. La base è la variante più recente del contratto, con il riferimento a `app/Actions/Block/GetLocalizedBlockDataAction.php` **esistente su `dev`**; la sua semantica, i group Pest citati e gli eventuali effetti non sono stati rieseguiti in questa sessione. Il confronto con il codice e i test resta il gate ECC della story owner. [Tracciamento root #15](https://github.com/laraxot/base_ptvx_fila5/issues/15).
