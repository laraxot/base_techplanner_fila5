---
title: "Contratto — ResolvePageAction"
type: contract
action: "Modules\Cms\Actions\ResolvePageAction"
tags: [contract, action, cms, folio, sicurezza]
created: 2026-11-24
updated: 2026-12-26
---

# ResolvePageAction

Contratto di comportamento (regola: `Modules/Xot/docs/rules/action-behavioral-contract.md`).
Sorgente: `app/Actions/ResolvePageAction.php`. Perche': [ADR](../adr/0002-container0-model-allowlist.md).
Chiamante: pagina Folio del tema `[container0]/[slug0]`.

## Input

- `$container0`, `$slug0`: i due segmenti dell'URL dopo la lingua (dati dell'utente, non fidati).

## Output

- `ResolvePageData`: `renderMode` `model` (con `item` e `pageSlug` = `<container0>.view`) oppure `cms` (`item` null, `pageSlug`
  = `<container0>.<slug0>` se esiste quella pagina, altrimenti `<container0>.view` se esiste, altrimenti `<container0>.<slug0>`).

## Invarianti

`ResolvePageAction` e' **deprecata**: ha lo stesso codice di `GetPageAction` (verificato con `diff` il 2026-12-26: cambiano
solo il nome della classe e il docblock) e il prefisso `Resolve*` e' vietato dall'[ADR Xot 0016](../../../Xot/docs/adr/0016-action-names-get-not-resolve.md).
Le invarianti `CMS-RESOLVE-PAGE-INV-1` ... `-INV-7` sono definite una volta sola, nel contratto canonico
[page-resolution-action.md](page-resolution-action.md): un ID in due contratti farebbe provare a `--group=<ID>` due promesse
(`ContractInvariantsAreProvenTest`). Per questa classe valgono per identita' del codice, non per un test proprio.
Chiamanti rimasti (2026-12-26): le pagine Folio `[container0]/[slug0]` dei temi Meetup, Sixteen e TwentyOne; vanno portati a
`GetPageAction`.

## Effetti collaterali

- Solo letture: query sul modello elencato, sul Blog e sulla tabella delle pagine CMS. Nessuna scrittura.

## Errori

- `QueryException` nella lettura del modello (es. chiave di tipo sbagliato): assorbita, risultato come non trovato.
- Altre eccezioni (policy, finder Blog) risalgono alla pagina.

## Non fa

- Non restituisce 404: la pagina Folio decide cosa fare con `item` null e `pageSlug`.
- Non applica i middleware della pagina CMS (lo fa `PageSlugMiddleware` con `ValidatePageMiddlewareAction`).
- Non cerca modelli per altri campi: solo la chiave di rotta del modello.
