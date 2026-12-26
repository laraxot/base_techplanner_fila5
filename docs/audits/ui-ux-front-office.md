---
title: "Audit UI/UX del front office (sottana.com, tema Two)"
type: audit
status: done
created: 2026-12-26
updated: 2026-12-26
issue: 447
tags: [ui, ux, audit, accessibilita, front-office, tema-two, impeccable, taste-skill, ui-ux-pro-max, axe]
related:
  - ../stories/0020-audit-ui-ux-front-e-back-office.story.md
  - ../../laravel/Themes/Two/docs/seo/posizionamento-google.md
  - ../../laravel/Modules/TechPlanner/tests/Feature/FrontOfficeAccessibilityTest.php
  - screenshots/fo/screenshots.json
---

# Audit UI/UX del front office

Sito B2B di Sottana Service (radioprotezione, controlli RX, verifiche elettromedicali), tenant `config/local/techplanner`,
tema `Themes/Two` (Folio + Volt, blocchi JSON). Audit del 2026-12-26 in locale (`techplanner.local:8000`, MariaDB locale,
nessun dato di produzione), utente ospite.

## Esito in breve

| Priorità | Prima | Dopo | Note |
|---|---|---|---|
| P0 bloccante | 0 | 0 | nessun compito impedito |
| P1 grave (WCAG AA) | 2 | 0 | FO-01, FO-02 corretti |
| P2 minore | 9 | 1 | resta FO-11 (CLS della barra cookie, modulo Gdpr) |
| P3 rifinitura | 8 | 7 | corretto FO-12; gli altri sono scelte di identità o richiedono la ricompilazione del CSS |

| Strumento | Prima | Dopo |
|---|---|---|
| axe-core 4 (WCAG 2.0/2.1/2.2 A+AA + best practice), 16 pagine × 375 e 1440 | 3 regole violate su 36 viste: `label-content-name-mismatch` (32), `heading-order` (2), `color-contrast` (2) | **0 violazioni** |
| `impeccable detect` sulle 9 pagine renderizzate (escluso il debugbar locale) | 98 rilievi | 66 rilievi (restano P3: bordi d'accento, tile di icone, a capo) |
| `impeccable detect` sui sorgenti del tema (`resources/`, escluse le mail) | 5 | 4 (tolta la sfumatura viola) |
| Bersagli < 24px a 375px (escluso lo skip link nascosto) | 5 link del footer (20px) | 0 |
| Pest `FrontOfficeAccessibilityTest` | — | 8 passed (86 assertions) |

Health score Impeccable `audit` (0–4 per dimensione): prima 13/20 (accettabile), dopo 16/20 (buono).

| Dimensione | Prima | Dopo | Motivo |
|---|---|---|---|
| Accessibilità | 3 | 4 | axe a 0, focus e Esc del menu corretti |
| Performance | 3 | 3 | CLS fino a 0,24 solo al primo accesso (barra cookie, FO-11) |
| Theming | 2 | 2 | molti colori esadecimali nelle viste, nessun tema scuro (FO-17) |
| Responsive | 3 | 4 | nessuno scorrimento orizzontale a 375/768/1024/1440, bersagli ≥ 24px |
| Integrità | 2 | 3 | icone dei blocchi tutte uguali (FO-04) e viola fuori palette (FO-08) corretti |

## Metodo

1. Strumenti installati fuori dal repo (`/home/claude/ui-tools`), skill lette: ui-ux-pro-max (SKILL.md, design system),
   Taste Skill 2.6 (`design-taste-frontend`), Impeccable 4.13 (SKILL.md, `reference/audit.md`, `reference/craft-floor.md`).
2. Pagine ricavate da Folio (`pages/index`, `[container0]`, `[container0]/[slug0]`, `blog/[slug]`) e dai JSON in
   `config/local/techplanner/database/content/pages`: home, chi siamo, servizi, 5 pagine servizio, blog, un articolo, FAQ,
   contatti, privacy, cookie, termini, 404.
3. Playwright 1.63 + Chrome, 4 larghezze (375/768/1024/1440), pagina intera, `prefers-reduced-motion: reduce`. Prima di
   misurare si toglie dal DOM il laravel-debugbar locale (non va in produzione: falsava axe e Impeccable).
4. Per ogni vista: axe-core, CLS con `PerformanceObserver`, ordine dei titoli, landmark, `lang`, skip link, immagini senza
   `alt`/dimensioni/lazy, scorrimento orizzontale, bersagli < 44 e < 24px, campi senza etichetta, testi < 12px, emoji
   usate come icone, font caricati. Tastiera: sequenza Tab da desktop, menu mobile (Tab, Invio, Esc), modulo contatti
   inviato vuoto (validazione del browser e del server).
5. `npx impeccable detect` su `laravel/Themes/Two/resources` e su 9 URL renderizzati (la 404 viene rifiutata dallo
   strumento per scelta: «Findings would describe the error page»).
6. ui-ux-pro-max `--design-system` per «B2B technical services medical equipment safety compliance radiation protection».
7. Correzioni, poi ripetizione di tutto; screenshot finali in [screenshots/fo](screenshots/fo/) con il manifest
   [screenshots.json](screenshots/fo/screenshots.json) (URL, larghezza, utente, stato del consenso cookie, commit, sha256,
   riduzione applicata per stare sotto 300 KB).

Il tema **non ha un tema scuro** (`<html data-theme="light">` fisso, nessun selettore): gli screenshot sono solo chiari.

## Rilievi

### P1

**FO-01 — Selettore lingua: il testo visibile non è nel nome accessibile** · corretto in 9dc7e81ff
- Dove: tutte le pagine, `Themes/Two/resources/views/components/sections/header/v1.blade.php` (pulsanti `langBtn` e
  `mLangBtn`), testo da `Themes/Two/lang/*/header.php` `language.switch.aria_label`.
- Evidenza: axe `label-content-name-mismatch` (serious) su 32 viste su 32: visibile «IT», nome «Cambia lingua (attuale: it)».
- Impatto: chi usa il controllo vocale dice «IT» e non trova il pulsante (WCAG 2.5.3 Label in Name, livello A).
- Correzione: nome «IT, cambia lingua» (`:LOCALE` di Laravel = codice in maiuscolo), anche in en/de/es.

**FO-02 — Etichetta «Guide Pratiche» del blog sotto contrasto** · corretto in 9dc7e81ff
- Dove: `/it/blog`, `blocks/blog/grid.blade.php` (colore `teal`).
- Evidenza: axe `color-contrast` 3,51:1 (#009689 su #f0fdfa, 12px); Impeccable `low-contrast` 3,5:1.
- Correzione: `text-teal-700` (circa 5:1), le altre categorie erano già sopra 4,5:1.

### P2

**FO-03 — Home: titoli da h2 a h4** · corretto in 87d948344
- Dove: `/it`, sezione «Perché la Radioprotezione è Critica?» (`blocks/why-critical/grid.blade.php`).
- Evidenza: axe `heading-order`; Impeccable `skipped-heading`.
- Correzione: i quattro punti sono `h3`. Test: ordine dei titoli in `main`.

**FO-04 — Icone dei blocchi: quasi tutte lo stesso fulmine** · corretto in 87d948344
- Dove: home (servizi, perché è critica, cosa controlliamo) e tutte le pagine servizio («Cosa include il servizio»).
  Screenshot prima: 5 card su 6 della home con il fulmine; dopo: [home-1440.png](screenshots/fo/home-1440.png).
- Causa: `services/grid` accettava 12 nomi scritti a mano (il JSON usa `wrench-screwdriver`, `clipboard-document`,
  `shield-exclamation`, …), `why-critical` e `what-we-do` usavano catene di `str_contains`; tutto il resto finiva sul
  fulmine. Il contenuto voleva icone diverse, la vista le buttava.
- Correzione: componente `pub_theme::ui.icon` (`components/ui/icon.blade.php`) che rende il nome blade-icons del JSON, con
  un ripiego neutro solo per nomi inesistenti; nomi sbagliati corretti nel JSON in entrambe le copie (ADR Two 0001):
  `heroicono-*` → `heroicon-o-*`, `gavel` → `scale`, `user-badge` → `identification`. Test: ogni icona dei tre blocchi
  esiste; nome sconosciuto → ripiego.

**FO-05 — Menu mobile: Esc fa perdere il focus** · corretto in 5d00117a1
- Dove: tutte le pagine sotto 1024px, `sections/header/v1.blade.php`.
- Evidenza (Playwright, 375px): Tab fino al pulsante, Invio, Tab su «Home», Esc → menu chiuso, focus su `BODY`.
- Impatto: chi usa la tastiera riparte dall'inizio della pagina (WCAG 2.4.3).
- Correzione: Esc chiude solo se il menu è aperto e rimette il focus sul pulsante. Dopo: focus su «Apri/chiudi menu di
  navigazione». Screenshot: [menu-mobile-aperto-375.png](screenshots/fo/menu-mobile-aperto-375.png).

**FO-06 — Placeholder del modulo contatti a 3,4:1** · corretto in 9dc7e81ff
- Dove: `/it/contacts`, `blocks/contact/form.blade.php`. Evidenza: Impeccable `low-contrast` (advisory) su 5 campi, grigio
  del browser #8c8c8d. Correzione: `placeholder:text-gray-500` (4,8:1). Le etichette restano visibili sopra i campi.

**FO-07 — Link dei servizi nel footer alti 20px** · corretto in 9dc7e81ff
- Dove: footer di tutte le pagine (`sections/footer/v1.blade.php`). Evidenza: 5 link 20px di altezza a 375px.
- Correzione: `py-1` sul link e `space-y-1` sulla lista: 28px di bersaglio (WCAG 2.5.8 AA), stessa altezza della colonna.
  Sotto i 44px raccomandati da ui-ux-pro-max: portarli a 44 allungherebbe il footer di circa 60px su mobile.

**FO-08 — Hero del blog in viola, fuori palette** · corretto in 9dc7e81ff
- Dove: `/it/blog`, `blocks/hero/blog.blade.php`. Evidenza: Impeccable `ai-color-palette` (sorgente e URL);
  ui-ux-pro-max per questo tipo di prodotto: «AVOID … AI purple/pink gradients». Le altre hero sono blu/navy.
- Correzione: stessa sfumatura blu della hero FAQ. Test dedicato.

**FO-09 — Righe dei testi lunghe ~95 caratteri** · corretto in 9dc7e81ff
- Dove: articoli, pagine servizio, privacy, cookie, termini (`blocks/content/simple.blade.php`, `.fo-prose`).
- Evidenza: Impeccable `line-length` 25 rilievi (91–97 caratteri per riga a 1440).
- Correzione: colonna 58ch (circa 75–80 caratteri reali). Dopo: 3 rilievi, tutti nelle risposte delle FAQ (P3).

**FO-10 — H1 della home troppo grande** · corretto in 9dc7e81ff
- Dove: `/it`, `blocks/hero/simple.blade.php`. Evidenza: Impeccable `oversized-h1` «72px h1, 77 chars, 43vh».
- Correzione: massimo `text-6xl` (60px), 3 righe a 1440. Testo dell'H1 invariato (SEO).

**FO-11 — CLS fino a 0,24 al primo accesso** · non corretto (fuori dal tema)
- Dove: home a 375/768/1024, blog e contatti a 768, chi siamo a 375–1024 (valori tra 0,055 e 0,24).
- Evidenza: la sorgente dello spostamento è il `body`, alla comparsa della barra cookie; con il consenso già dato
  (cookie `__cookie_consent`) il CLS è **0** su tutte le pagine misurate.
- Causa: lo script di `Modules/Gdpr/resources/views/cookie-consent/index.blade.php` decide dopo il caricamento se la barra
  copre un controllo del primo schermo e in quel caso la mette nel flusso, in cima (scelta fatta per WCAG 2.4.11).
- Raccomandazione per il modulo Gdpr: decidere la posizione prima del primo disegno (stile inline nel `<head>` o regola CSS
  a media query) oppure riservare lo spazio da subito. Non toccato: è il modulo di un altro owner e riguarda tutti i temi.

### P3

| Id | Rilievo | Dove / evidenza | Stato |
|---|---|---|---|
| FO-12 | Categorie della hero blog con hover e `cursor-pointer` ma non cliccabili | `hero/blog.blade.php` (oggi il JSON non le usa) | corretto in 9dc7e81ff |
| FO-13 | Bordo d'accento su card arrotondate (`border-t-4`) e banda laterale (`border-l-4`) | Impeccable `border-accent-on-rounded` 18, `side-tab` 1 (home, servizi, blog) | non corretto: è l'identità visiva attuale (Impeccable: «Refinement preserves»); da decidere con Marco |
| FO-14 | Tile di icone sopra i titoli, occhiello «Sicurezza e Compliance» sopra un h2 | Impeccable `icon-tile-stack` 13, `kicker-above-heading` 1 | non corretto: struttura e testo dei contenuti, scelta di design |
| FO-15 | Parole sole sull'ultima riga, titoli sbilanciati | Impeccable `straggler` 16, `unbalanced-heading` 5 | non corretto: `text-wrap: balance/pretty` va nel CSS del tema, che non è stato ricompilato (vedi sotto) |
| FO-16 | Font di sistema, due pile diverse (`body` con `-apple-system…`, il resto `ui-sans-serif…`) | stili calcolati; ui-ux-pro-max propone Figtree / Noto Sans per sanità e accessibilità | non corretto: un font self-hosted è una scelta di identità e richiede la ricompilazione; oggi nessun font da scaricare (nessun FOUT) |
| FO-17 | Nessun tema scuro | `data-theme="light"` fisso in `layouts/main.blade.php` | non corretto: non richiesto per un sito B2B; ui-ux-pro-max lo segna come «supported», non obbligatorio |
| FO-18 | Foto stock che non c'entrano con l'articolo (capelli, portatile con stetoscopio) | `/it/blog`, [blog-1440.png](screenshots/fo/blog-1440.png) | non corretto: servono foto vere di Marco, non si inventano |
| FO-21 | Testi a 11px e Arial nei modelli mail natalizi | `resources/mail-layouts/*.html`, Impeccable `tiny-text`/`overused-font` 17 | fuori ambito: sono e-mail, dove Arial e note piccole sono la norma dei client |

**Perché il CSS del tema non è stato ricompilato.** `vite.config.js` ha `emptyOutDir: true` su `public/` e
`prepare-public` ricopia solo `resources/images`: la ricompilazione cancellerebbe `public/images/mail/christmas-2026/*`,
che è versionato e non ha una copia in `resources/`. Tutte le correzioni usano classi già presenti nel CSS compilato
(verificate in `public/assets/app-CEiCOd6n.css`) o stili scritti nella vista. Da sistemare prima della prossima
ricompilazione: spostare quei file sotto `resources/images/mail` o togliere `emptyOutDir`.

### Falsi positivi verificati

- **Immagini senza `width`/`height`** (servizi 8, blog 9, home 2): le card fissano altezza e larghezza via CSS (`h-48`,
  `h-56`, `h-80`, `h-[400px]` con `w-full object-cover`); CLS misurato 0 con il consenso dato. Chiuso anche il punto aperto
  in [posizionamento-google.md](../../laravel/Themes/Two/docs/seo/posizionamento-google.md).
- **Skip link «resize» al focus** (Impeccable `hover-layout-shift`, 9): lo skip link è nascosto finché non riceve il
  focus, per scelta (WCAG 2.4.1).
- **Skip link 1×1 px** tra i bersagli piccoli: è `sr-only` fino al focus.
- **Errore 404 in console** sulla pagina 404: è la risposta attesa.

## ui-ux-pro-max: design system consigliato e confronto

| Voce | Consigliato | Sito | Valutazione |
|---|---|---|---|
| Pattern | Trust & Authority + Conversion: hero con credenziali, prove, panoramica servizi, CTA chiara | hero con norma e zona, servizi, «perché è critica», settori, CTA «Richiedi Consulenza» in header e hero | in linea; mancano prove (recensioni, numeri, loghi clienti): da fornire da Marco, non si inventano |
| Stile | Accessible & Ethical: contrasto alto, testo ≥ 16px, focus visibile, reduced motion, 44px | anello di focus a due toni, regola `prefers-reduced-motion`, header e menu a 44px | in linea |
| Colori | teal medicale #0891B2 + verde #16A34A | navy #0f2b46, blu #1E5A96, verde #2D8659, arancio | navy/blu comunica autorità e fiducia quanto il teal; nessun cambio (identità esistente) |
| Tipografia | Figtree / Noto Sans | font di sistema | vedi FO-16 |
| Da evitare | sfumature viola/rosa «AI» | hero blog viola | corretto (FO-08) |
| Checklist pre-consegna | niente emoji come icone, contrasto 4,5:1, focus visibile, reduced motion, 375/768/1024/1440 | nessuna emoji come icona (SVG Heroicons), axe 0, focus ok, reduced motion ok, nessuno scorrimento orizzontale | ok |

## Taste Skill: controllo visivo

Letti gli screenshot a pagina intera a 375 e 1440 (prima e dopo). Nessun testo tagliato, nessuno scorrimento orizzontale,
margini coerenti. Il problema più visibile era la ripetizione delle icone (FO-04), che rendeva la griglia dei servizi
generica; corretto. Restano due elementi «da template» segnalati dalla skill: la griglia di card icona+titolo+testo
(FO-14) e le foto stock del blog (FO-18). Il primo schermo della home dice in tre secondi cosa si offre e qual è il passo
successivo (H1 con servizio e destinatari, due CTA): requisito della skill soddisfatto.

## Cose che funzionano già bene

- `lang`, un solo H1 per pagina, landmark (`header role=banner`, `nav` con `aria-label`, `main#main-content`, `footer`),
  skip link visibile al focus sopra l'header fisso.
- Anello di focus a due toni su tutti i controlli; prima tabulazione sullo skip link.
- Modulo contatti: etichette visibili, `autocomplete` corretti, riepilogo degli errori in cima con link ai campi, errore
  sotto ogni campo collegato con `aria-describedby`, honeypot fuori dal tab
  ([contatti-errori-375.png](screenshots/fo/contatti-errori-375.png)).
- Menu mobile: pulsante 44×44, `aria-expanded`/`aria-controls`, voci a 48px, pannello che scorre su telefoni bassi.
- Movimento ridotto rispettato (anche lo scroll «torna su»).
- Nessun font esterno, immagini dei contenuti sotto 250 KB (test `SeoContentContractTest`).

## Screenshot

28 PNG in [screenshots/fo](screenshots/fo/), tutti del commit `5d00117a1`, utente ospite, provenienza in
[screenshots.json](screenshots/fo/screenshots.json): pagina intera a 375 e 1440 di home, chi siamo, servizi, due
pagine servizio, blog, un articolo, FAQ, contatti, privacy, 404; home a 768 e 1024; primo accesso con la barra cookie;
menu mobile aperto; skip link al focus; modulo contatti con gli errori del server. Le catture a pagina intera di tutte le
16 pagine × 4 larghezze (prima e dopo) restano fuori dal repo, in `/home/claude/ui-tools/fo/{before,after-shots}/shots`.

## Come si ripete

```bash
cd laravel && vendor/bin/pest Modules/TechPlanner/tests/Feature/FrontOfficeAccessibilityTest.php
npx impeccable detect laravel/Themes/Two/resources --json
npx impeccable detect http://techplanner.local:8000/it --json
```

Gli script Playwright + axe usati per l'audit non sono nel repo (stanno nella cartella degli strumenti, fuori dal
progetto); la parte verificabile senza browser è nel test Pest.
