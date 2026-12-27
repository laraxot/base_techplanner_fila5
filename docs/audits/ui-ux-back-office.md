---
title: "Audit UI/UX del back office (pannelli Filament 5)"
type: audit
status: done
created: 2026-12-26
updated: 2026-12-27
issue: 447
tags: [ui, ux, audit, accessibilita, back-office, filament, techplanner, impeccable, taste-skill, ui-ux-pro-max, axe]
related:
  - ../stories/0020-audit-ui-ux-front-e-back-office.story.md
  - ui-ux-front-office.md
  - ../../laravel/Modules/TechPlanner/tests/Unit/Filament/BackOfficeUxTest.php
  - screenshots/bo/screenshots.json
---

# Audit UI/UX del back office

Pannelli Filament del progetto (uno per modulo, `/<modulo>/admin`), con il pannello di lavoro
`/techplanner/admin` al centro, più `/admin`, Employee, User, Notify e Cms. Audit del 26–27 dicembre 2026 in locale
(`techplanner.local:8000`, MariaDB `techplanner_local`, dati demo, mai produzione), utente `admin@example.test`
(super-admin, `DemoUserSeeder`).

## Metodo

1. **Prerequisiti dati demo.** `TechPlanner\Models\BaseModel` estendeva `Eloquent\Model` (unico su 18 moduli): ora
   `XotBaseModel` (1e2c7ac28). Factory allineate alle colonne vere (0d740a70f, `FactoriesMatchSchemaTest`). Seeder
   locale `DemoTechPlannerSeeder` (7a1296a71, 8be580c9a): 8 studi in Veneto, 20 apparecchi, 28 controlli con scadenze,
   19 appuntamenti (3 oggi), 16 telefonate, 8 sedi legali, 2 richieste dal sito.
2. **Filament 5.12.5 → 5.12.7** (5504ef114) con verifica A/B su worktree col lock precedente: nessun test nuovo
   fallito in TechPlanner, User, Xot.
3. **Crawl Playwright** (script `bo-audit.mjs` fuori dalla repo): login, 44 pagine (dashboard, liste, crea, dettaglio,
   modifica delle 10 risorse TechPlanner e i cruscotti degli altri pannelli), 1440 chiaro su tutte, 1440 scuro e 375
   chiaro/scuro su dashboard e clienti. Per ogni pagina: HTTP, errori di console, axe-core (WCAG 2.2 AA), struttura
   (navigazione, gruppi, badge, tabelle, filtri, ricerca), overflow orizzontale, bersagli < 24 px.
4. **Impeccable** `detect` sull'HTML renderizzato (prima e dopo) e sulle viste Blade `Modules/*/resources/views/filament`.
5. **ui-ux-pro-max**: linee guida UX (`search.py --domain ux`, tabelle e dashboard B2B) e checklist pre-consegna.
6. **Taste** (verifica nel browser): lettura degli screenshot a pagina intera a 1440 e 375, chiaro e scuro, prima e dopo.
7. **Revisione funzioni Filament 5** pannello per pannello (matrice sotto), dal codice e da `Filament::getPanel()`.

## Risultati degli strumenti, prima e dopo

| Strumento | Prima | Dopo |
|---|---|---|
| axe `link-name` (serious) | 34 nodi (celle vuote di righe cliccabili) | 0 |
| axe `aria-command-name` (serious) | 1 (marker origine a 0,0), 6 marker nei cluster | 0 |
| axe `target-size` (serious) | 7 (pulsante «Svuota selezione» dei select, 16 px, Filament) | 8 (stesso componente, una pagina in più: dettaglio sede legale) |
| axe `label-content-name-mismatch` | 0 | 9 (pulsante dei filtri richiudibili di Filament: `title="Filtro"`, testo interno = numero dei filtri attivi) |
| Overflow orizzontale (44 pagine × varianti) | 0 | 0 |
| Errori di console | 1 per pagina: header COOP ignorato su `http` locale | uguale (solo locale, in https sparisce) |
| Impeccable sull'HTML renderizzato | 46: 42 `dark-glow`, 2 `low-contrast`, 1 `side-tab`, 1 `em-dash` | 49: 44 `dark-glow`, 2 `low-contrast`, 1 `side-tab`, 2 `em-dash` |
| Impeccable sulle viste Blade dei pannelli | 0 | 0 |

Lettura dei risultati di Impeccable: i `dark-glow` sono gli anelli `box-shadow: 0 0 0 1px` di Filament (bordi di card,
input, badge) colorati col primario: è il modo in cui Filament disegna i bordi, non un alone decorativo; nessuna
correzione. I due `low-contrast` e il `side-tab` sono nella home pubblica, dove `/admin` rimanda (vedi BO-11): ambito
del front office. `em-dash` sale di uno perché il segnaposto «—» delle celle vuote è voluto (BO-09). Lo zero sulle viste
Blade non è verificato come copertura: non risulta se il detector analizzi i file `.blade.php`.

## Matrice delle funzioni di Filament 5 per pannello

Valori letti da `Filament::getPanel()` e dalle pagine renderizzate dopo le correzioni. «sì*» = acceso in questo audit.

| Funzione | TechPlanner | `/admin` | Employee | User | Notify | Cms |
|---|---|---|---|---|---|---|
| Logo, favicon, colori del brand | sì (logo Sottana, favicon, primario verde) | sì | sì | sì | sì | sì |
| Tema scuro | sì | sì | sì | sì | sì | sì |
| Modalità SPA | no | sì | no | no | no | no |
| Gruppi di navigazione tradotti | sì* (prima «techplanner» per Controlli) | — | no («absence request.navigation») | parziale («Authentication», «Teams», «Tenants» in inglese) | sì | sì |
| Icone di navigazione | sì | — | sì | sì | sì | sì |
| Badge di navigazione (conteggi) | sì | — | parziale | sì | parziale | parziale |
| Ricerca globale | sì* (clienti, apparecchi, referenti; Ctrl/Cmd+K) | sì (nessuna risorsa propria) | no | no | no | no |
| Notifiche nel database (campanella) | sì* | no | no | no | no | no |
| Avviso modifiche non salvate | sì* | no | no | no | no | no |
| MFA (`multi_factor_authentication`) | facoltativa, dal profilo | uguale | uguale | uguale | uguale | uguale |
| Menu utente, profilo | sì | sì | sì | sì | sì | sì |
| Breadcrumb | sì | — | sì | sì | sì | sì |
| Widget del cruscotto | 4 statistiche, 2 tabelle (scadenze, giro di oggi), mappa | — | 1 | 3 | 0 | 0 |
| Tabelle: ricerca, ordinamento, paginazione | sì | — | sì | sì | sì | sì |
| Filtri | sopra la tabella, richiudibili* | — | sempre aperti | sempre aperti | sempre aperti | sempre aperti |
| Azioni di gruppo | sì (elimina, ripristina, elimina definitivamente) | — | sì | sì | sì | sì |
| Stato vuoto | testo di Filament «Nessun risultato» | — | uguale | uguale | uguale | uguale |
| Segnaposto per valori vuoti | sì* (default XotBase) | sì* | sì* | sì* | sì* | sì* |
| Infolist nelle pagine di dettaglio | sì (clienti a sezioni; controlli tradotti*) | — | sì | sì | sì | sì |
| Relation manager | sì (schede cliente: appuntamenti, apparecchi, sedi, rappresentanti, direttori, chiamate; verifiche dell'apparecchio) | — | — | sì | — | — |
| Formato date it_IT | sì (`d/m/Y`, default XotServiceProvider) | sì | sì | sì | sì | sì |

## Problemi trovati

| ID | Priorità | Dove | Evidenza | Correzione | Stato |
|---|---|---|---|---|---|
| BO-01 | P1 | `/techplanner/admin`, tutte le pagine | Nessuna ricerca globale né campanella: `$globalSearch = false` in XotBasePanelProvider e nessuna risorsa con attributi di ricerca | `AdminPanelProvider` di TechPlanner: ricerca globale (Ctrl/Cmd+K), `unsavedChangesAlerts()`, `databaseNotifications()`; attributi e dettagli di ricerca su Clienti, Apparecchi, Direttori sanitari, Rappresentanti legali | corretto, b4a607e15, test `BO-01` |
| BO-02 | P1 | prerequisito | `BaseModel` fuori da XotBase, factory su colonne inesistenti (`title`, `address`, `device_type`, `call_date`...): impossibile preparare dati demo e test | BaseModel → XotBaseModel; factory allo schema vero | corretto, 1e2c7ac28, 0d740a70f |
| BO-03 | P1 | `/techplanner/admin/controls/*` | Titoli «Nuovo Control», «Visualizza Control»; gruppo di menu «techplanner»; colonna «Client»; nel dettaglio «Control type», «Company name», «Full name» (nomi di colonna umanizzati). [prima](screenshots/bo/tp-controls-view-1440-light-prima.png), [dopo](screenshots/bo/tp-controls-view-1440-light.png) | etichette italiane (`control.php`, `control_infolist.php`, en/de/es per il modello), gruppo «Lavoro quotidiano», segnaposto sui campi vuoti | corretto, 878135ff1, test `BO-03` |
| BO-04 | P1 | `/techplanner/admin/phone-calls` | Direzione mostrata come `outbound`, durata come `240`. [prima](screenshots/bo/tp-phone-calls-list-1440-light-prima.png), [dopo](screenshots/bo/tp-phone-calls-list-1440-light.png) | badge tradotto con colore e icona dell'enum (Entrata/Uscita, valori legacy mostrati grezzi), durata «4 min», filtro per direzione, nota intera nel tooltip | corretto, 878135ff1, test `BO-04` |
| BO-05 | P1 | Login dei pannelli in locale | `admin@example.test` non entrava: «I dati di accesso non sono corretti». Il database non aveva ruoli e `DemoUserSeeder` salta l'assegnazione del ruolo in silenzio se `super-admin` non esiste | in locale eseguito `RoleSeeder` e poi `DemoUserSeeder`; poi c6a0265d4: il seeder crea `super-admin` e `user` se mancano e avvisa per i ruoli di progetto, con test | corretto |
| BO-06 | P1 | `/techplanner/admin/clients`, mappa | Senza punto di partenza la mappa mostrava mezzo mondo con un marker nel golfo di Guinea: in JavaScript `Number(null)` vale 0. [prima](screenshots/bo/tp-clients-list-1440-light-prima.png), [dopo](screenshots/bo/tp-clients-list-1440-light.png) | `base-map.blade.php` (Geo) disegna l'origine solo con coordinate presenti; la mappa si adatta ai clienti del Veneto | corretto, 31125e392, `MapOriginNullTest` |
| BO-07 | P1 | `/techplanner/admin/clients`, tabella | Prima colonna «Distanza» vuota, ragione sociale in settima colonna e tagliata a destra a 1440 px; celle distanza = link senza testo (axe `link-name` × 8) | ordine: ragione sociale, attività, distanza, indirizzo, contatti, scadenze; segnaposto «—» | corretto, 878135ff1, test `BO-07` |
| BO-08 | P1 | tutte le liste TechPlanner | Filtri sempre aperti sopra la tabella (`FiltersLayout::AboveContent` di HasXotTable): nei clienti 14 filtri, prima riga oltre i 1300 px; nelle chiamate mezzo schermo per il solo «Record eliminati» | `TechPlannerBaseTable`: `AboveContentCollapsible`; i filtri attivi restano come etichette sopra le righe | corretto, 878135ff1, test `BO-08`. Il default di Xot resta `AboveContent` (vale per tutti i progetti): proposta di cambiarlo a Marco |
| BO-09 | P2 | tutte le tabelle e i dettagli | Celle vuote di righe cliccabili = link senza testo (axe `link-name`, 34 nodi su 5 liste); nei dettagli etichette senza valore | default XotServiceProvider: `TextColumn` e `TextEntry` con `placeholder('—')`, sovrascrivibile | corretto, 166d6c891, `EmptyValuePlaceholderTest` |
| BO-10 | P2 | mappa clienti | Marker nei cluster senza nome accessibile (axe `aria-command-name` × 6): gli attributi si mettevano prima che il cluster creasse l'elemento | `title`/`alt` di Leaflet e attributi riapplicati a ogni `add` | corretto, a327f7fdd |
| BO-11 | P1 | `/admin` | Il super-admin che apre `/admin` finisce sulla home pubblica `/it`: `MainDashboard::mount()` reindirizza quando `getModules()` (ruoli `<modulo>::admin`) è vuoto, e il super-admin non ha ruoli di modulo. Anche `ModulesOverviewWidget` filtra per quei ruoli | b768fce1d: `canAdministerModule()` e `getAdministrableModules()` sul contratto utente, usati da MainDashboard, voci di navigazione e widget (super-admin = tutti i moduli con pannello); `getModules()` resta la lista dei ruoli. La dashboard mostra il widget dei moduli (`getWidgets()` restituiva `[]`). Test `AdministrableModulesTest`, `GetModulesNavigationItemsVisibilityTest` | corretto |
| BO-12 | P2 | Employee | Gruppo di navigazione «absence request.navigation» (chiave non tradotta) | — | aperto (modulo Employee, fuori dal pannello principale) |
| BO-13 | P2 | User | Gruppi in inglese («Authentication», «Teams», «Tenants»), pagina «Socialite Provider Settings Page» | — | aperto (modulo User) |
| BO-14 | P2 | campanella | `GenericNotification::toDatabase()` (Notify) non usa il formato Filament: i promemoria di `techplanner:controls:expiring-reminder` vanno nella tabella `notifications` ma la campanella mostra solo notifiche Filament | — | aperto (modulo Notify) |
| BO-15 | P2 | apparecchi | kV e mA con il punto (`84.00`) invece della virgola italiana | — | aperto |
| BO-16 | P2 | lista clienti | Widget «Posizione di riferimento» con latitudine/longitudine `0` e campi senza layout di Filament; colonna «Contatto» con email lunghe tagliata a destra a 1440 px | — | aperto |
| BO-17 | P3 | titoli | Concordanza e maiuscole: «Nuovo Chiamata», «Nuovo Sede Legale», «Richieste Dal Sito» | — | aperto |
| BO-18 | P3 | form | Pulsante «Svuota selezione» dei select a 16 px (axe `target-size`); pulsante dei filtri richiudibili con nome accessibile diverso dal testo visibile | — | aperto: markup di Filament |
| BO-19 | P3 | tutti i pannelli | Voce «Dashboard» in inglese nel menu e nei titoli | — | aperto: scelta di lessico, non un errore |
| BO-20 | P3 | dati | `TechPlanner\Models\Participant` senza tabella né migrazione; `Event` e `Location` non usati da risorse (`Location` duplica la tabella `locations` di Geo) | segnalati nel commit 0d740a70f; audit modulo TPL-009 | aperto: rimuoverli spetta a Marco |

## Dopo il rapporto: correzioni del coordinatore (2026-12-27)

| ID | Priorità | Dove | Problema | Correzione | Stato |
|---|---|---|---|---|---|
| BO-21 | P1 | tutti i pannelli | Nessun tema Filament registrato: Filament 5 compila solo le classi Tailwind trovate nelle `@source` del tema, quindi le viste custom dei moduli (circa 100 su 223 usano classi Tailwind) perdevano gli stili. Sulla dashboard principale l'icona del widget occupava tutta la pagina | 1f28a820e: `ApplyAdminThemeToPanelAction` (contratto + test), tema `Themes/Two/resources/css/filament/admin/theme.css` per Filament 5 con `@source` sui moduli, `adm_theme => 'Two'` per sottana | corretto |
| BO-22 | P2 | pannello `/admin` | `XotBaseMainPanelProvider` non aveva `SecurityHeadersMiddleware` (CSP, HSTS, X-Frame-Options) che i pannelli modulo hanno per REQ-33 | 1f28a820e: aggiunto | corretto |
| BO-23 | P2 | menu dei moduli | Icona di Tenant = riquadro grigio «placeholder» (12 SVG sostituite da una risoluzione di conflitto, d2dce7274); Job e Geo con il punto interrogativo (icona tolta dal config in due commit «.») | d97333783: SVG ripristinate dal primo commit, `job-icon` e `geo-icon` rimessi | corretto |
| BO-24 | P2 | etichette | Chiavi mostrate come testo: `absence request.navigation`, «logout», «two_factor», «resetFilters»… | fd8bf51d9: traduzioni italiane scritte a mano | corretto |
| BO-25 | P2 | build del tema Two | `npm run build` svuota `public/` e ricopia `resources/images`: le immagini ottimizzate (f9e85c837) e le mail di Natale esistevano solo in `public/`, ogni build le riportava pesanti o le cancellava | 57ee00163: `resources/images` allineata | corretto |
| BO-26 | P1 (rischio) | front office | `resources/css/app.css` di Two non ha `@source`: Tailwind 4 vede solo `Themes/Two`, quindi una ricompilazione perde circa 2.000 selettori dei blocchi UI/Cms usati dal sito. L'`app.css` in produzione è di una build fatta altrove | non ricompilato; va aggiunto `@source` sui blocchi dei moduli e verificato il sito pagina per pagina prima di ricompilare | aperto |
| BO-27 | P3 | Xot | `GetNavigationItemByModulename` ripete la stessa regola dei ruoli ma non è usata da nessuno (è già in `tests/Arch/debt.php`) | segnalato, non toccato | aperto |

## Checklist pre-consegna (ui-ux-pro-max) sul pannello TechPlanner, dopo

- Icone SVG (Heroicons e icone del modulo), nessuna emoji: sì.
- Contrasto testo ≥ 4.5:1: nessuna violazione axe `color-contrast` su 44 pagine.
- Focus visibile: anelli di Filament su input, pulsanti e link; i marker della mappa ora hanno nome e `tabindex`.
- Responsive 375/1440: nessun overflow orizzontale; sotto i 640 px le righe diventano card (`stackedOnMobile` di XotBase).
- Tabelle (linea guida «Table Handling»): card su mobile, colonne secondarie richiudibili; resta la colonna contatti larga (BO-16).
- Azioni di gruppo (linea guida «Bulk Actions»): presenti su tutte le liste.
- `prefers-reduced-motion`: non verificato nel pannello.

## Verifiche

- Pest `Modules/TechPlanner/tests`: prima 233 passed, 1 skipped; dopo 277 passed, 1 skipped.
- `BackOfficeUxTest` (13 test), `FactoriesMatchSchemaTest` (20), `DemoTechPlannerSeederTest` (3), `MapOriginNullTest`,
  `EmptyValuePlaceholderTest` (2).
- Pest Xot senza `arch`: 192 failed prima e dopo, stessi test (fallimenti preesistenti, vedi [pest-per-modulo.md](pest-per-modulo.md)).
- PHPStan sui file cambiati: 0 errori. `composer harness:check`: 15 passed, 37 skipped.

## Screenshot

In [screenshots/bo](screenshots/bo/), manifest [screenshots.json](screenshots/bo/screenshots.json) con URL, larghezza,
tema, utente, commit, sha256 e post-elaborazione (scala, palette). I file `*-prima.png` sono catturati prima delle
correzioni (commit 5504ef114), gli altri dopo (a327f7fdd). Il working tree era condiviso con altri agenti.
