---
title: "sottana.com: piano per il primo posto su Google"
type: plan
status: active
created: 2026-11-19
updated: 2026-12-26
tags: [seo, google, local-seo, sottana.com, tema-two, techplanner]
qmd: "sottana.com seo google primo posto ricerca locale radioprotezione elettromedicali Treviso"
related:
  - ../../../../config/local/techplanner/metatag.php
  - ../../../../Modules/Cms/app/Actions/Head/BuildHeadSchemaAction.php
  - ../../../../Modules/Seo/app/Console/Commands/WriteRobotsTxtCommand.php
  - ../stories/0016-seo-parole-chiave-sottana.story.md
---

# sottana.com: piano per il primo posto su Google

Sito di **Sottana Service** (radioprotezione, verifiche elettromedicali e autorizzazioni sanitarie per studi dentistici
e cliniche veterinarie, Mogliano Veneto). Tenant `config/local/techplanner`, tema Two.

Nessuno può garantire il primo posto: Google decide da sé. In questa nicchia però la concorrenza locale è debole
(per «radioprotezione studi dentistici Treviso» oggi escono soprattutto tesi universitarie e PDF), quindi con il sito
indicizzato, la scheda Google Business Profile e qualche recensione il primo posto per le ricerche locali è realistico.

## Ricerche da presidiare

| Ricerca | Pagina che deve uscire |
|---|---|
| Sottana Service, sottana.com | home |
| **controllo (di) apparecchiature radiografiche in Veneto**, controllo apparecchi RX studio dentistico | `/it/services/controllo-apparecchiature-radiografiche` |
| controlli di qualità apparecchiature radiologiche, prova di accettazione RX, CBCT/OPT | `/it/services/controllo-apparecchiature-radiografiche` |
| radioprotezione studio dentistico Treviso / Venezia / Padova / Veneto | `/it/services/radioprotezione` |
| esperto di radioprotezione studio dentistico Treviso | `/it/services/radioprotezione` |
| verifiche elettromedicali studio dentistico Treviso, CEI EN 62353 | `/it/services/elettromedicali` |
| autorizzazione sanitaria studio dentistico Veneto | `/it/services/documentazione` |
| radioprotezione clinica veterinaria Veneto | `/it/services/radioprotezione` |
| verifiche elettromedicali ogni quanto / periodicità / costo, CEI 62-148 | `/it/blog/sicurezza-elettromedicali` → elettromedicali |
| esperto di radioprotezione cosa fa / quando serve / elenco | `/it/blog/esperto-di-radioprotezione-cosa-fa` → radioprotezione |
| corso radioprotezione obbligatorio / ogni quanto / odontoiatri / ECM / ASO | `/it/blog/formazione-radioprotezione-odontoiatri` → radioprotezione |
| camici piombati conservazione / come appenderli / lavaggio / controllo | `/it/blog/camici-piombati-conservazione-controllo` → controllo RX |
| d lgs 101 2020 cosa cambia | `/it/blog/novita-dlgs-101-2020` → radioprotezione |
| strims registrazione, portale strims, strims isin, strims studio dentistico / veterinari | `/it/services/strims` |
| denuncia apparecchio radiologico, denuncia inail rx, notifica di pratica art. 46, cessazione pratica | `/it/blog/notifica-preventiva-pratica-radiologica` → documentazione |
| dosimetro personale studio dentistico, lavoratori esposti categoria A/B, dosimetro assistente | `/it/blog/dosimetro-personale-studio-dentistico` → radioprotezione |
| radioprotezione veterinaria, clinica veterinaria raggi x obblighi, rx portatile veterinario nulla osta | `/it/blog/radioprotezione-clinica-veterinaria` → radioprotezione |

Le parole chiave informative (le domande) vengono dai suggerimenti di Google (`hl=it`, 2026-12-12): sono le ricerche
che i titolari fanno prima di cercare un fornitore. Ogni articolo risponde alla domanda nel primo paragrafo, ha le
domande frequenti e porta alla pagina servizio; le pagine servizio rimandano agli articoli («Approfondimenti»).

## Audit del 2026-11-19 (sito in produzione)

| Problema | Effetto | Stato |
|---|---|---|
| `robots.txt` con contenuto giusto ma stato **404** (nginx `location = /robots.txt` cerca il file) | Google lo ignora, compresa la riga `Sitemap:` | Corretto: `php artisan seo:robots` scrive il file a ogni rilascio (`deploy.sh`) |
| Dati strutturati solo `Organization` (nome e logo) | Google non lega il sito a indirizzo, telefono e zona | Corretto: `ProfessionalService` con indirizzo, telefono, P.IVA, zona servita, servizi, profili social |
| Titoli generici («Elettromedicali — Sottana Service») | Nessuna parola cercata nel titolo | Corretto: servizio + norma/zona nel titolo |
| Pagine servizi con circa 100 parole | Troppo poco per posizionarsi | Corretto: 400–650 parole, obblighi di legge, periodicità, domande frequenti |
| Indirizzo scritto in tre modi | Segnale locale incoerente | Corretto: ovunque «Via Augusto Vanzo 86 A, 31021 Mogliano Veneto (TV)» |
| Stili del testo CMS mai caricati (`@stack('styles')` assente) | Privacy, termini, articoli e servizi senza titoli né elenchi formattati | Corretto in `cms::components.head` |
| Sitemap senza `lastmod` | Google non sa quando ripassare | Corretto: data da `updated_at` della pagina |
| Home: redirect `/` → `/it` con 302 | — | Corretto così: per la scelta della lingua Google raccomanda 302 + `x-default` |
| Pagine inglesi dei servizi senza testo | — | Già `noindex` e fuori dalla sitemap: va bene |

## Ricerca «controllo di apparecchiature radiografiche in Veneto» (2026-12-04)

**SERP:** per questa ricerca Google mostra soprattutto PDF di enti e tesi universitarie (piani provinciali, manuali
di qualità regionali, brochure); nessun fornitore ha una pagina dedicata. Una pagina mirata può arrivare in cima.

**Fatto nel codice:**
- Nuova pagina `/it/services/controllo-apparecchiature-radiografiche`: title e H1 con la ricerca esatta, meta description
  con RX endorali, OPT, CBCT e province, circa 1.000 parole (prova di accettazione, controlli di qualità di norma annuali,
  Allegato XXVIII come modificato dal D.Lgs 203/2022, sorveglianza fisica art. 130, cosa si misura, come si svolge,
  zone servite) e 6 domande frequenti.
- **Le pagine dei servizi erano orfane:** nessun link da home, pagina Servizi, menu o footer (solo sitemap). Ora:
  card della home e della pagina Servizi puntano alle pagine dei servizi; il footer elenca i quattro servizi con link
  (il componente `footer/v1` accetta voci `{label, url}`); radioprotezione ed elettromedicali linkano la nuova pagina.
- JSON-LD: offerta «Controllo apparecchiature radiografiche in Veneto» nel catalogo `ProfessionalService` e due voci
  in `knowsAbout`.

**Da fare fuori dal codice (Marco):**
1. Search Console → Controllo URL → `https://sottana.com/it/services/controllo-apparecchiature-radiografiche` →
   «Richiedi indicizzazione», dopo il deploy.
2. Google Business Profile: aggiungere il servizio «Controllo apparecchiature radiografiche» con la stessa descrizione
   e il link alla pagina.
3. Articolo del blog collegato: «Controlli di qualità sugli apparecchi RX dopo il D.Lgs 203/2022» con link alla pagina.
4. Dopo 4–6 settimane: Search Console → Rendimento, filtro query «apparecchiature radiografiche», controllare posizione
   e CTR; se il CTR è basso, provare un title più invitante.

**Locale:** `/sitemap.xml` risponde 500 perché il database locale (sqlite) non ha la tabella `articles`; non dipende da
queste modifiche, va verificato in produzione con `curl -I https://sottana.com/sitemap.xml`.

## Audit del 2026-12-12 e interventi (issue #63)

| Problema | Intervento |
|---|---|
| `/it/about`, `/it/faqs`, `/it/contatti`, `/it/cookie` rispondono 200, indicizzabili e autocanonici, con contenuto diverso dalle pagine vere: il 301 degli alias (`registerCanonicalPathRedirect`) è commentato in `SeoServiceProvider` dal 2026-12-10 | `noindex` via `config/local/techplanner/head.php` (`noindex_slugs`); header linka `chi-siamo` e `faq`. Riaccendere il 301 è una scelta di Marco |
| H1 senza le parole cercate (home, radioprotezione, elettromedicali, documentazione, servizi) | H1 con servizio + destinatari/norma |
| Title dell'articolo elettromedicali a 107 caratteri, articoli di ~330 parole | Articolo riscritto (periodicità, prove, costo, documenti, FAQ), title ≤ 62 caratteri |
| 2 soli articoli, nessun link dagli articoli ai servizi | 3 articoli nuovi, link reciproci articolo ↔ servizio; test `SeoContentContractTest` |
| Riferimento «art. 130» per le verifiche annuali | «artt. 130 e 131» (la periodicità almeno annuale è all'art. 131) |
| IndexNow spento (nessuna chiave) | Chiave in `config/local/techplanner/seo.php`, primo invio: 27 URL, risposta 202 |

Immagini di blog e servizi con `alt=""`: è giusto così. Sono decorative accanto al titolo visibile della card; un alt
con il titolo lo farebbe leggere due volte agli screen reader e non aiuta il posizionamento.

## Audit tecnico 2026-12-13 (indicizzazione)

| Controllo | Esito |
|---|---|
| 28 URL della sitemap: 200, un solo H1, `lang`, canonical, `lastmod` | ok |
| robots.txt 200 con `Sitemap:`; HTML compresso gzip | ok |
| Pagine inglesi senza traduzione (servizi, articoli) | `noindex, follow`, fuori sitemap e senza hreflang: ok |
| `/en/blog` linkava `/en/blog/safety-dental-practices` (404) | corretto: le card puntano ai cinque articoli (in italiano) |
| Articoli con dati strutturati generici `WebPage` | ora `BlogPosting`: titolo, `datePublished` (`created_at` del JSON), `dateModified`, immagine di copertina, autore/editore = `#organization` (`Cms EnrichPageSchemaAction`) |
| Pagine servizio `WebPage` senza entità | ora `mainEntity` `Service` con `provider` = `#organization` e `areaServed` del tenant |
| Immagini senza `width`/`height` nelle card (servizi, blog) | verificato 2026-12-26 (audit UI/UX #447): le card fissano altezza e larghezza via CSS (`h-48`/`h-56`/`h-80` + `w-full`, `object-cover`), CLS misurato 0 con la barra cookie già chiusa; lo spostamento al primo accesso viene dalla barra cookie, vedi `docs/audits/ui-ux-front-office.md` |
| HTML `Cache-Control: no-store` (sessione Laravel su ogni pagina pubblica) | aperto: non blocca l'indicizzazione |

## Velocità (2026-12-13)

Immagini dei contenuti ottimizzate sul posto (stesso nome, lato lungo ≤ 1600 px, JPEG progressivo q 70-80, senza
metadati; mappa PNG a 256 colori): hero delle pagine interne 369 → 240 KB, foto veterinaria 628 → 236 KB,
`service-odontoiatria` 731 → 225 KB, `medical-equipment*` 438 → 186 KB, stock 1920 664 → 175 KB, mappa del footer
385 → 158 KB. Il test `SeoContentContractTest` tiene ogni immagine dei contenuti sotto 250 KB.

**Da fare in Ploi (Marco, serve root):** nginx non manda `Cache-Control` per immagini, CSS e JS: ogni visita li
riconvalida. In Ploi → sito sottana.com → Nginx configuration, dentro `server { }` prima di `location /`:

```nginx
location ~* \.(?:css|js|woff2?|svg|ico)$ { expires 1y; add_header Cache-Control "public, max-age=31536000, immutable"; access_log off; try_files $uri =404; }
location ~* \.(?:jpe?g|png|webp|gif|avif)$ { expires 30d; add_header Cache-Control "public, max-age=2592000"; access_log off; try_files $uri =404; }
```

CSS e JS di Vite hanno l'hash nel nome, quindi `immutable` è sicuro; le immagini cambiano nome di rado, 30 giorni.
Poi «Test configuration» e salva. Verifica: `curl -sI https://sottana.com/themes/Two/images/sector-dental.jpg | grep -i cache-control`.

## Servizio STRIMS (2026-12-12)

Nuova pagina `/it/services/strims`: registrazione al portale STRIMS dell'ISIN, inventario iniziale, comunicazioni
trimestrali (nuovi apparecchi) e annuali (dismissioni), variazioni, verifica della posizione. Linkata da home,
pagina servizi, footer, radioprotezione e documentazione; offerta nel catalogo `ProfessionalService` (`metatag.php`).
Il test `SeoContentContractTest` obbliga ogni pagina in `pages/services/` a comparire in home, servizi, footer e
`metatag.php`.

Fonti degli articoli del 2026-12-13: INAIL/ASL Roma 6, «La pratica radiologica nel settore odontoiatrico» (luglio 2021:
notifica art. 46 almeno 10 giorni prima a ASL, ITL, VVF, ARPA; cessazione art. 53 30 giorni; personale «quasi sempre non
esposto»; registri) e «… nel settore veterinario» (giugno 2022: 30 giorni; sorgenti mobili → nulla osta cat. B; cat. B
valutabile con sorveglianza ambientale), portaleagentifisici.it; art. 133 D.Lgs 101/2020 come modificato dal D.Lgs 203/2022.

Fonti dei fatti STRIMS (verificate 2026-12-12):
- ISIN, notizia STRIMS per strutture sanitarie e studi dentistici: obbligo dal 31 marzo 2023 (art. 48 D.Lgs 101/2020),
  nuove detenzioni ogni tre mesi e cessazioni ogni anno, in forma cumulativa (D.Lgs 203/2022).
- FAQ STRIMS (strims.isinucleare.it/faq-it): veterinari non esentati (obbligo dal 20 gennaio 2022); accesso SPID 2/CIE/CNS;
  pratiche firmate con CNS; delegati; comunicazioni non modificabili una volta acquisite.
- ISIN, sintesi D&R webinar 8–9 febbraio e 22–29 marzo 2023: delega a chi ha firma digitale, non frazionabile
  (registrazione e inventario insieme); dichiarare anche le sorgenti non più usate; matricola, kV e mA;
  esclusi gli apparecchi in prova ≤ 30 giorni; sanzione art. 218 c. 2.
- D.Lgs 101/2020 art. 218 c. 2: sanzione amministrativa da 2.000 a 6.000 euro.

Ricerche: volume piccolo (suggerimenti Google: «strims registrazione», «portale strims registrazione», «strims isin»),
concorrenza quasi solo di enti e riviste: la pagina dedicata ha buone probabilità di uscire in cima.
Da verificare con Marco: che Sottana Service abbia la firma digitale (CNS) con cui operare da delegato.

## Cosa deve fare Marco (fuori dal codice), in ordine di impatto

1. **Google Business Profile** (business.google.com): categoria principale «Consulente per la sicurezza» o
   «Servizio di consulenza», secondarie pertinenti; nome **Sottana Service**, indirizzo e telefono identici al sito;
   zona servita (province di Treviso, Venezia, Padova); servizi con le stesse parole delle pagine; link a
   `https://sottana.com/it`. È il fattore più forte per le ricerche «servizio + città».
2. **Google Search Console**: verificare il dominio, inviare `https://sottana.com/sitemap.xml`, chiedere
   l'indicizzazione di home e pagine servizi. Ripetere su **Bing Webmaster Tools** (importa da Search Console).
3. **Recensioni**: chiedere ai clienti soddisfatti una recensione su Google, con il link diretto della scheda.
4. **Citazioni coerenti**: stessa ragione sociale, indirizzo e telefono su PagineGialle, Europages, LinkedIn (pagina
   aziendale), Facebook, eventuali elenchi di associazioni di categoria.
5. **Link da siti del settore**: fornitori di apparecchi, ordini/associazioni, studi clienti che citano il servizio.
6. **Rilascio**: dopo il deploy controllare `curl -I https://sottana.com/robots.txt` (atteso `200`) e il test dei
   risultati multimediali di Google sulla home (deve riconoscere `ProfessionalService`).

## Contenuti da scrivere (uno al mese, in italiano)

Articoli nel blog, ciascuno con link alla pagina servizio collegata:

- ~~Ogni quanto fare le verifiche elettromedicali nello studio dentistico (CEI EN 62353).~~ Fatto 2026-12-12.
- ~~Esperto di radioprotezione: quando serve e cosa fa nello studio dentistico.~~ Fatto 2026-12-12.
- ~~Formazione in radioprotezione: chi e ogni quanto.~~ Fatto 2026-12-12.
- ~~Camici piombati: conservazione e controllo.~~ Fatto 2026-12-12.
- ~~Registro di sorveglianza fisica e denuncia dell'apparecchio radiologico.~~ Fatto 2026-12-13 (notifica di pratica).
- ~~Dosimetro personale: chi deve portarlo.~~ Fatto 2026-12-13.
- ~~Radioprotezione nella clinica veterinaria.~~ Fatto 2026-12-13.
- Voltura dell'autorizzazione sanitaria dello studio dentistico.
- Controlli di qualità sugli apparecchi RX dopo il D.Lgs 203/2022.
- Aprire uno studio dentistico in Veneto: autorizzazione all'esercizio (L.R. 22/2002) passo per passo.

Fonti usate per i testi delle pagine servizi: D.Lgs 101/2020 art. 130 (sorveglianza fisica almeno annuale),
Allegato XXVIII come modificato dal D.Lgs 203/2022 (controlli di qualità «di norma annuali»), artt. 110–111
(formazione almeno quinquennale), CEI EN 62353 (intervallo 6–36 mesi; guida CEI: almeno biennale per locali di
gruppo 1), L.R. Veneto 16 agosto 2002 n. 22.

## Come si verifica

```bash
cd laravel
php artisan seo:robots --dry-run                  # contenuto di robots.txt
./vendor/bin/pest Modules/Cms/tests/Unit/Actions/Head Modules/Seo/tests/Feature/WriteRobotsTxtCommandTest.php
./vendor/bin/pest Modules/TechPlanner/tests       # contratto dei contenuti, link senza prefisso di lingua
```

Misura dei risultati: Search Console → Rendimento (query e posizione media) e Google Business Profile → Rendimento,
una volta al mese.

## Link in ingresso

Risorsa linkabile `/it/blog/scadenzario-radioprotezione-studio` (2026-12-13). Bersagli, testi e calendario social: [inbound-marketing.md](inbound-marketing.md), story [0017](../stories/0017-inbound-link-sottana.story.md).

## Verifica dei fatti del blog (2026-12-13)

Testo vigente su Normattiva (`urn:nir:stato:decreto.legislativo:2020-07-31;101~artNNN`): art. 111 c. 2 (formazione almeno
quinquennale e comunque all'assunzione, cambio mansione, nuove attrezzature; c. 5 la tengono esperto di radioprotezione e medico
autorizzato), art. 129 (quattro gradi: primo < 400 kV, secondo, terzo sanitario, terzo), art. 130 c. 1 lett. b (benestare
sull'esame preventivo del progetto; prima verifica è un punto distinto), art. 131 c. 1 lett. c (valutazioni almeno annuali),
art. 133 (esposti: 1 mSv, 15 mSv cristallino, 50 mSv pelle/estremità; cat. A: 6 / 15 / 150), art. 162 c. 4 (ECM 15% per
odontoiatri con attività complementare, 10% per gli altri), art. 163 c. 11 (endorali ≤ 70 kV: l'esperto di radioprotezione può
fare i controlli di qualità, previa comunicazione all'organo di vigilanza). Allegato XXVIII: prove di funzionamento «di norma
annuali» (testo corretto dal D.Lgs 203/2022, fonte Cemirad). Elettromedicali ogni 24 mesi nei locali di gruppo 1: guida CEI di
applicazione della CEI EN 62353 (fonti secondarie concordi: NT24, eDentist, Cervino). Camici piombati: controllo annuale da linee
guida e letteratura (es. PMC6611844), nessuna fonte IAEA trovata → non la si cita.
