---
title: "PWA: il sito installabile sul telefono"
type: guide
theme: Sixteen
created: 2026-12-09
updated: 2026-12-09
issues:
  - "https://github.com/laraxot/theme_sixteen_fila5/issues/123"
  - "https://github.com/laraxot/theme_sixteen_fila5/issues/124"
related:
  - ../../../Modules/Mobile/docs/adr/0004-fixcity-app-pwa-then-native.md
---

# PWA: il sito installabile sul telefono

Decisione di Marco (2026-12-09): l'app di FixCity e' prima una PWA, poi un'app NativePHP sulla stessa API
([Mobile ADR 0004](../../../Modules/Mobile/docs/adr/0004-fixcity-app-pwa-then-native.md)).

## I pezzi

| File | Cosa fa |
|---|---|
| `resources/static/site.webmanifest` (copiato in `public/` dal build) | Nome, icone (192, 512, maskable), `display: standalone`, `start_url: /it?source=pwa`, scorciatoie Segnala, Mappa, Segui. Lo collega `<x-cms::head>` (`Head::applyIcons`). |
| `public_html/sw.js` (repo base) | Service worker minimo, scope `/`. Precarica solo `/offline.html` e l'icona; senza rete una navigazione mostra la pagina offline. **Non mette in cache pagine, API o dati**: segnalazioni, area personale e pagine autenticate arrivano sempre dal server. All'attivazione cancella le cache del vecchio service worker cache-first. |
| `public_html/offline.html` (repo base) | Pagina offline statica, it/en secondo la lingua del telefono, Titillium Web, colori del marchio, chiaro/scuro. |
| `resources/js/pwa/register-service-worker.js` | Registra `/sw.js` dopo il `load`, solo in contesto sicuro e mai nell'app NativePHP (`php://` o `127.0.0.1`). Importato da `resources/js/app.js`. |

Tolti perche' non usati e sbagliati (percorsi di icone inesistenti, cache di tutto): `public/sw.js`,
`resources/js/pwa.js`, `resources/views/offline.blade.php` del tema, `public_html/manifest.json`.

## Perche' il service worker e' cosi' piccolo

Un service worker che mette in cache le pagine mostra dati vecchi (stato di una segnalazione, area personale) e,
dopo il logout, pagine di un altro utente sullo stesso telefono. Per installare dal menu Chrome non chiede piu' un
service worker con `fetch` (da Chrome 108 su Android e 112 su desktop); per il proprio invito automatico si'
([Chrome, criteri di installabilita'](https://developer.chrome.com/blog/update-install-criteria)): il nostro gestisce
`fetch` solo per le navigazioni, quindi vale per entrambi. Le segnalazioni scritte offline e inviate dopo sono un lavoro a
parte.

Su iPhone e iPad non c'e' un invito del browser: si installa da **Condividi > Aggiungi alla schermata Home**, e le app
installate cosi' non hanno le scorciatoie del manifest ([web.dev, installazione](https://web.dev/learn/pwa/installation);
[Apple](https://support.apple.com/en-asia/guide/iphone/iph42ab2f3a7/16.0/ios)).

## Conformita' AgID e Designers Italia

Nessuna norma AgID parla di PWA, manifest o service worker (non compaiono nel modello dei Comuni di Designers Italia
verificato il 2026-12-09). Per le
[Linee guida sull'accessibilita' (§3.2)](https://www.agid.gov.it/sites/agid/files/2024-06/Linee%20Guida%20sull%27accessibilit%C3%A0%20degli%20strumenti%20informatici%20-%20PA.pdf)
le applicazioni web sono pagine web: la PWA e' il sito, con le stesse regole e la stessa dichiarazione di accessibilita'.
Un'app da store (NativePHP) e' invece un'«applicazione mobile» (§2.5), con requisiti propri (EN 301 549, Prospetto A.2)
e una dichiarazione propria, pubblicata sul sito del Comune o con le informazioni per scaricarla.

| Requisito | Fonte | Stato in FixCity | Verifica |
|---|---|---|---|
| WCAG 2.1 AA (EN 301 549, cap. 9) | Linee guida accessibilita' §2.2 | Pagina offline e riquadro della posizione senza violazioni | axe-core `wcag2a/aa`, `wcag21a/aa` sul sito vero, iPhone SE (2026-12-09) |
| Dichiarazione di accessibilita' nel footer | §5, criterio C.SI.3.2 | Invariata: la PWA usa le pagine del sito | — |
| Font del modello (Titillium Web, Lora, Roboto Mono) | C.SI.1.1 / C.SE.1.3 | Titillium Web anche nella pagina offline (file in `resources/static/fonts/`, precaricati) e nel riquadro della posizione | `document.fonts.check` e stile calcolato (2026-12-09) |
| HTTPS | C.SI.5.1 / C.SE.5.1 | Obbligatorio comunque: il service worker non si registra fuori da un contesto sicuro | `register-service-worker.test.mjs` |
| Dominio istituzionale / sottodominio servizi | C.SI.5.2 / C.SE.5.2 | Il manifest ha `scope` e `id` `/`: ogni dominio del Comune e' un'app a se' | — |
| Cookie e strumenti di tracciamento | C.SI.3.1 | Il service worker salva solo pagina offline, icona e font; nessun dato personale, nessuna terza parte, nessun tracciamento | `public_html/sw.js` |
| Informativa privacy | C.SI.3.3 | L'esito anonimo della posizione (user agent, esito; mai coordinate ne' IP) va citato tra i dati di navigazione: decide il Comune titolare | [contratto Geo](../../../Modules/Geo/docs/contracts/record-geolocation-report-action.md) |
| Velocita' (Lighthouse) | C.SI.4.1 | Service worker registrato dopo il `load`, nessuna cache che possa servire pagine vecchie | — |

Criteri: [modello Comuni, documentazione](https://docs.italia.it/projects/design-comuni-docs/downloads/pdf/versione-corrente).

Scelte per la PA:

- **Navigazione:** in modalita' `standalone` non c'e' la barra del browser (su iPhone e' l'unica modalita' installata,
  [web.dev](https://web.dev/learn/pwa/installation.md.txt)): le pagine hanno gia' intestazione col nome del Comune e
  percorso di navigazione del modello Comuni.
- **Notifiche:** il modello raccomanda l'app IO per le conferme al cittadino (R.SE.1.1): va valutata prima di notifiche
  push proprie.

## Come si installa

- Android (Chrome): banner o menu ⋮ > **Installa app**.
- iPhone (Safari): **Condividi** > **Aggiungi alla schermata Home**.

Le istruzioni per i cittadini sono nel [manuale](../../../Modules/Fixcity/docs/manuale/cittadini.md).

## Verifica

- `cd laravel && node --test Themes/Sixteen/tests/js/register-service-worker.test.mjs`
- Chromium (Playwright, Pixel 7, 2026-12-09): `Page.getAppManifest` senza errori, `Page.getInstallabilityErrors` vuoto,
  service worker con scope `/`, navigazione senza rete → pagina offline con l'icona.

## Aperto

- Manifest per ente: oggi nome e icone sono di FixCity per tutti i Comuni; sul dominio del Comune l'app installata
  dovrebbe chiamarsi col nome dell'ente e averne il logo (#124).
- Il Comune aggiorna cookie policy e informativa (righe «Cookie» e «Informativa privacy» sopra): decisione del titolare.
- Pulsante «Installa l'app» nella pagina (evento `beforeinstallprompt` su Android, istruzioni su iPhone).
