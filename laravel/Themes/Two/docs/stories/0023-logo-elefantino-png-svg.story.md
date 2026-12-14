---
title: "Logo di sottana.com: l'elefantino originale in SVG e PNG, più una versione migliorata"
type: story
theme: Two
status: done
updated: 2026-12-14
issue: 63
tags: [logo, branding, tenant, svg, favicon]
related:
  - ../../../../Modules/Cms/docs/adr/0005-tenant-site-icons.md
  - 0022-favicon-mascotte-tenant.story.md
---

# Logo di sottana.com: l'elefantino originale e una versione migliorata

## Scopo

Richiesta di Marco (2026-12-14): il logo originale è `Modules/TechPlanner/resources/images/logo.jpeg` (269×284, elefantino
seduto a tratto nero con la proboscide alzata). Servono una versione PNG, una SVG e una versione leggermente migliorata.

## Fatto

Tutto nel tenant (ADR Cms 0005: l'identità di un sito non va in moduli o temi condivisi), in
`config/local/techplanner/public/brand`, pubblicato con il symlink relativo `public_html/img/sottana.com/brand`:

- `logo-originale.jpeg`: il file di partenza, copiato (quello nel modulo non è versionato e resta dov'è).
- `logo-originale.svg` / `.png`: vettorializzazione fedele con potrace (ingrandimento 4× + soglia), PNG 1024 px su fondo trasparente.
- `logo.svg` / `.png`: versione migliorata, ridisegnata sopra l'originale (verificata in sovrapposizione), con tratto uniforme a estremi
  arrotondati e curve continue (Catmull-Rom → Bézier), corpo pieno bianco (si legge anche su fondi colorati), blu del sito `#0f2b46`,
  `<title>` per l'accessibilità, 2 KB.
- `logo-bianco.svg` / `.png`: la stessa versione in bianco, per i fondi scuri.
- Icone (`public/icons`) rigenerate dal logo vero al posto del disegno dell'header: tratto più spesso per le misure piccole, frame da 16 px dedicato
  senza sorriso (illeggibile a quella misura), apple-touch, 192/512 e maskable.

## Accettazione

- [x] `SiteIconsContractTest`: 18 test, compresi quelli su SVG con titolo, PNG RGBA 1024 e symlink `brand`.
- [x] Live: `/img/sottana.com/brand/logo.svg` e `.png` → 200; il favicon del sito è il nuovo elefantino.

## Da segnalare

- L'header (`Themes/Two/.../header/v1.blade.php`) disegna ancora un altro elefantino scritto dentro il tema condiviso: va sostituito con
  `logo.svg` del tenant tramite una chiave di `metatag.php`.
- `metatag.logo_header` punta ancora al logo testuale «SOTTANA».
