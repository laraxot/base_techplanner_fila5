---
title: "SEO sottana.com: parole chiave, articoli e pagine duplicate"
type: story
theme: Two
status: implemented
updated: 2026-12-12
issue: 63
tags: [seo, google, blog, contenuti, techplanner, noindex, indexnow]
---

# SEO sottana.com: parole chiave, articoli e pagine duplicate

## Scopo

Portare sottana.com in cima alle ricerche dei titolari di studi dentistici e veterinari del Veneto: sia quelle
«servizio + città» sia le domande che fanno prima di cercare un fornitore. Piano e mappa parole chiave →
pagina: [../seo/posizionamento-google.md](../seo/posizionamento-google.md).

## Accettazione

- [x] Mappa parole chiave da suggerimenti Google e SERP, nel piano.
- [x] Alias duplicati (`about`, `faqs`, `contatti`, `cookie`) `noindex` finché il 301 resta spento; header verso le pagine canoniche.
- [x] H1 di home, servizi e pagine servizio con le parole cercate.
- [x] Articolo elettromedicali riscritto; tre articoli nuovi (esperto di radioprotezione, formazione, camici piombati) con FAQ e link ai servizi; servizi con «Approfondimenti».
- [x] Le due copie del contenuto (tenant e modulo) identiche.
- [x] Test: `Modules/TechPlanner/tests/Unit/Content/SeoContentContractTest.php` (title ≤ 62 con brand, description 50–155, link a un servizio, articolo in elenco, header senza alias, alias in `noindex_slugs`).
- [x] IndexNow acceso, URL inviati.
- [x] Servizio STRIMS: pagina `/it/services/strims` (fonti ISIN nel piano), card in home e servizi (sei servizi, uno per pagina), footer, catalogo schema.org; test: ogni pagina servizio è linkata da home, servizi, footer e `metatag.php`.
- [x] Audit tecnico 2026-12-13: link 404 del blog inglese corretto; `BlogPosting` per gli articoli e `Service` per le pagine servizio (`Modules/Cms/app/Actions/Head/EnrichPageSchemaAction.php`, test `Modules/Cms/tests/Unit/Actions/Head/EnrichPageSchemaActionTest.php`); date di pubblicazione negli articoli.
- [x] 2026-12-13: immagini dei contenuti 2-4 volte più leggere (budget 250 KB nel test); tre articoli nuovi (notifica di pratica, dosimetro personale, radioprotezione veterinaria) con fonti INAIL nel piano; link incrociati fra articoli.
- [x] 2026-12-13: email unificata `studio@sottana.com` (contatti, contacts, faqs mostravano `studio@sottana.net`: NAP incoerente); test: ogni email del contenuto è @sottana.com, PEC a parte.
- [ ] [ATTESA-UMANO] cache dei file statici in nginx (snippet nel piano, serve root in Ploi).
- [x] Alt delle immagini di blog e servizi: restano `alt=""`, decorative accanto al titolo della card (non è un difetto).
- [ ] [ATTESA-UMANO] riaccendere il 301 degli alias (`SeoServiceProvider::boot`, commentato da Marco il 2026-12-10)?
- [ ] Attività fuori dal codice di Marco: Google Business Profile, Search Console, recensioni, citazioni.

## Verifica

```bash
cd laravel && php artisan test Modules/TechPlanner/tests   # 173 verdi
curl -s https://sottana.com/it/about | grep robots          # noindex, follow
```

Test Seo già rossi prima di questa story: `CanonicalPathRedirectTest` (301 spento) e `IndexNowTest` «resends a
sitemap url only when its lastmod is newer».
