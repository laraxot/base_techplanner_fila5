---
title: "Inbound marketing sottana.com: risorsa linkabile, link in ingresso e calendario social"
type: story
theme: Two
status: in-progress
updated: 2026-12-13
issue: 63
tags: [seo, inbound, backlink, outreach, social, techplanner]
---

# Inbound marketing sottana.com: risorsa linkabile, link in ingresso e calendario social

## Scopo

Dopo contenuti e SEO tecnica (story [0016](0016-seo-parole-chiave-sottana.story.md)) manca l'autorità: link da siti del settore
e del territorio. Si ottengono con una pagina che altri vogliono citare e con relazioni vere (ordini, associazioni, riviste,
fornitori), mai comprandoli. Guida operativa: [../seo/inbound-marketing.md](../seo/inbound-marketing.md).

## Accettazione

- [x] Risorsa linkabile: `/it/blog/scadenzario-radioprotezione-studio` (12 scadenze con norma), in blog IT/EN, linkata da ogni pagina servizio.
- [x] Guida inbound: regole antispam, bersagli in ordine di valore, testi pronti (ordine, rivista, fornitore), calendario social di 9 settimane con UTM, recensioni, registro dei link ottenuti.
- [x] Test: ogni pagina servizio linka lo scadenzario (`SeoContentContractTest`).
- [ ] [ATTESA-UMANO] Invio dei messaggi e pubblicazione dei post da parte di Marco (account e relazioni sono suoi).
- [ ] [ATTESA-UMANO] Dopo 1 mese: Search Console → Link, annotare i link nella tabella della guida.

## Verifica

`APP_CONFIG_CACHE=<config senza cache> php artisan test Modules/TechPlanner/tests` verde; pagina live con `BlogPosting` e tabella.
