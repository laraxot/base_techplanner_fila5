---
title: "Report SEO di sottana.com: posizioni, tendenza e parole chiave per città"
type: story
status: in-progress
updated: 2026-12-14
issue: 63
tags: [seo, report, parole-chiave, search-console]
---

# Report SEO di sottana.com

## Scopo

Richiesta di Marco (2026-12-14): in `./docs` un report con la posizione su Google per le parole chiave, se saliamo o
scendiamo, e le parole chiave che dovremmo avere (es. «controlli radiografici Verona», «… Treviso»).

## Decisione

- Report [../seo/report-posizionamento-2026-12-14.md](../seo/report-posizionamento-2026-12-14.md) e foglio
  [../seo/parole-chiave.csv](../seo/parole-chiave.csv) (59 parole chiave, pagina obiettivo, priorità, colonne per
  Search Console).
- Posizioni Google reali non misurate: nessuna Search Console, nessuna API SERP, lo scraping di google.it viola i termini.
  Misura indicativa con motore non-Google, dichiarata come tale.
- Niente pagine città-doppione (doorway abuse nelle regole antispam di Google): zona servita esplicita nelle pagine servizio.

## Accettazione

- [x] Report e CSV in `docs/seo/`.
- [ ] [ATTESA-UMANO] Search Console collegata e sitemap inviata (Marco).
- [ ] [ATTESA-UMANO] Province servite confermate (Verona, Vicenza, Belluno, Rovigo?).
- [ ] [ATTESA-UMANO] Schede e dati MEDI.RAD / gamma.rad allo stesso indirizzo e telefono: quale resta.
- [ ] Dopo la conferma: sezione «Dove lavoriamo» e `areaServed` aggiornati, con test; link interni con ancora descrittiva.
- [ ] Primo report mensile con dati Search Console.
