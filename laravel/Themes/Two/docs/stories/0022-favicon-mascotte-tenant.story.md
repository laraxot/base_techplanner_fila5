---
title: "Favicon di sottana.com: l'elefantino al posto di Iron Man, configurato nel tenant"
type: story
theme: Two
status: done
updated: 2026-12-14
issue: 63
tags: [favicon, branding, tenant, head, filament, pwa]
related:
  - ../../../../Modules/Cms/docs/adr/0005-tenant-site-icons.md
---

# Favicon di sottana.com: l'elefantino, configurato nel tenant

## Scopo

Richiesta di Marco (2026-12-14): la favicon mostrava la testa di Iron Man, deve essere la mascotte (l'elefantino). I moduli
servono più siti, quindi la configurazione va in `laravel/config/local/techplanner`.

## Analisi

- Sito: `Cms\View\Components\Head::applyIcons` cercava le icone solo nel tema Two e ripiegava su `public_html/favicon.ico`
  (Iron Man: icona di default, marchio Marvel/Disney).
- Pannelli Filament: `metatag.favicon = xot::img/favicon.ico`, l'icona del modulo Xot.
- `Themes/Two/public/apple-touch-icon.png`: firma PNG rotta (`0a1a0a00`, conversione CRLF→LF) fin dal commit
  `67595f1477` che l'ha aggiunto, quindi iPhone e Android ricevevano un file illeggibile.
- `MetatagData::make()` legge `config/local/techplanner/metatag.php` a ogni richiesta: niente `config:cache`.

## Decisione (ADR Cms [0005](../../../../Modules/Cms/docs/adr/0005-tenant-site-icons.md))

- Icone disegnate dall'elefantino dell'header (stessi tracciati, bianco su `#0f2b46`): `favicon.svg`, `favicon.ico`
  16/32/48 con angoli trasparenti, `apple-touch-icon.png` 180 pieno, `icon-192/512.png`, `icon-512-maskable.png`, con
  margine per il ritaglio di Android, e `site.webmanifest`.
- File in `config/local/techplanner/public/icons`, pubblicati con il symlink relativo `public_html/img/sottana.com/icons`.
- `metatag.php` del tenant: `favicon`, `favicon_svg`, `apple_touch_icon`, `web_manifest`. `MetatagData`: tre proprietà
  nullable nuove, null di default (gli altri tenant restano come prima).
- `Head::applyIcons`: precedenza tenant → tema → public root; percorsi del tenant solo se iniziano con `/`, senza `..` e
  con il file esistente; ICO `sizes="32x32"` + SVG `type="image/svg+xml"`.

## Accettazione

- [x] Live: `/it` e i pannelli `/techplanner/admin`, `/user/admin` linkano le icone dell'elefantino.
- [x] `Modules/Cms/tests/Feature/Head/SiteIconsTest.php` (5) e `Modules/TechPlanner/tests/Unit/Content/SiteIconsContractTest.php` (9).
- [x] PHPStan 0 sui file toccati; i 47 fallimenti di `harness:check` sono gli stessi prima e dopo, nessuno riguarda questa story.

## Da segnalare (fuori scope, file condivisi)

- `Themes/Two/public/apple-touch-icon.png` resta corrotto per gli altri siti del tema: va ridisegnato da chi possiede il tema.
- `public_html/favicon.ico` (Iron Man) resta a `/favicon.ico` per i client che non leggono i `<link>`; è condiviso
  da tutti i checkout del repository, quindi non lo sostituisco da solo.
- L'elefantino dell'header è un SVG scritto dentro `Themes/Two/.../header/v1.blade.php`, quindi è identità di un sito dentro un
  tema condiviso. Stesso principio dell'ADR 0005: andrebbe spostato nel tenant.
- nginx serve `.webmanifest` come `application/octet-stream`: i browser lo accettano; meglio `application/manifest+json`.
- Il template ADR di Cms dice «## Contesto e problema», mentre il gate `PackagesHaveContractsAndAdrTest` vuole «## Contesto»: va allineato uno dei due.
