---
title: "sottana.com: profili esterni (Google, Search Console, LinkedIn, Facebook, PagineGialle)"
type: runbook
status: active
created: 2026-12-12
tags: [seo, local-seo, google-business-profile, search-console, citazioni, sottana.com]
related:
  - posizionamento-google.md
  - ../../../../config/local/techplanner/metatag.php
---

# Profili esterni di Sottana Service: testi pronti e chi fa cosa

Questi profili si aprono solo con gli account personali di Marco: login, verifica in due passaggi e, per Google
Business Profile, verifica dell'identità dell'attività (video, telefono o cartolina). Un agente non può crearli né
entrarci al suo posto. Qui ci sono i testi da incollare, identici al sito: la coerenza di nome, indirizzo e telefono
(NAP) è un segnale di posizionamento locale.

## Dati identici ovunque (NAP)

| Campo | Valore |
|---|---|
| Nome | Sottana Service |
| Ragione sociale | Sottana Service di Sottana Marco |
| Indirizzo | Via Augusto Vanzo 86 A, 31021 Mogliano Veneto (TV) |
| Telefono | +39 041 455552 |
| Email | studio@sottana.com |
| Sito | https://sottana.com/it |
| P.IVA | 05532540266 |
| Zona servita | Province di Treviso, Venezia, Padova; Veneto |

## Descrizione breve (≤ 250 caratteri)

Radioprotezione, controlli delle apparecchiature RX, verifiche elettromedicali CEI EN 62353, registrazione STRIMS e
autorizzazioni sanitarie per studi dentistici e cliniche veterinarie a Treviso, Venezia e Padova.

## Descrizione lunga (≤ 750 caratteri, Google Business Profile)

Sottana Service segue studi dentistici, poliambulatori e cliniche veterinarie del Veneto in tutti gli adempimenti
sulle apparecchiature: incarico di esperto di radioprotezione secondo il D.Lgs 101/2020, controlli di qualità su RX
endorali, ortopantomografi e CBCT, verifiche di sicurezza elettrica CEI EN 62353 degli elettromedicali,
registrazione e comunicazioni sul portale STRIMS dell'ISIN, autorizzazioni sanitarie e documentazione. Lavoriamo
in studio senza fermare i pazienti, consegniamo relazioni e verbali per ogni apparecchio e teniamo noi lo
scadenzario. Sede a Mogliano Veneto (TV).

## Servizi (stesse parole delle pagine)

| Servizio | Link |
|---|---|
| Radioprotezione per studi dentistici e veterinari | https://sottana.com/it/services/radioprotezione |
| Controllo apparecchiature radiografiche (RX endorali, OPT, CBCT) | https://sottana.com/it/services/controllo-apparecchiature-radiografiche |
| Verifiche elettromedicali CEI EN 62353 | https://sottana.com/it/services/elettromedicali |
| Registrazione STRIMS | https://sottana.com/it/services/strims |
| Autorizzazioni sanitarie e documentazione | https://sottana.com/it/services/documentazione |

## Piattaforme, in ordine di impatto

1. **Google Business Profile** (business.google.com) — Marco: crea o rivendica la scheda, categoria principale
   «Consulente per la sicurezza» (o la più vicina proposta da Google), aggiungi servizi e descrizione sopra, orari,
   foto vere dello studio e dei controlli, zona servita. Completa la verifica. Poi chiedi recensioni ai clienti con
   il link «Chiedi recensioni» della scheda.
2. **Google Search Console** (search.google.com/search-console) — Marco: aggiungi la proprietà di dominio
   `sottana.com` (record DNS TXT) oppure il prefisso `https://sottana.com/` con il file HTML di verifica: se scegli
   il file, mandalo e lo pubblichiamo noi in `public_html`. Invia `https://sottana.com/sitemap.xml`; con «Controllo
   URL» chiedi l'indicizzazione di `/it/services/strims` e dei quattro articoli del blog.
   Per l'automazione: crea in Google Cloud un service account con la Search Console API attiva e aggiungi la sua
   email come utente della proprietà; con la chiave JSON sul server l'agente può inviare la sitemap e leggere
   query e posizioni ogni mese, senza accedere all'account di Marco.
3. **Bing Webmaster Tools** — importa la proprietà da Search Console (un clic). IndexNow è già attivo sul sito.
4. **LinkedIn** — pagina aziendale «Sottana Service» (non solo il profilo personale), con descrizione, sito e
   servizi; condividi ogni nuovo articolo del blog.
5. **Facebook** — pagina attività con gli stessi dati; se la pagina esiste, l'URL va scritto in `metatag.php`
   (`sameAs`, `facebook_href`).
6. **PagineGialle** (paginegialle.it, «Inserisci la tua attività» gratuito) — stessi NAP e descrizione breve,
   categoria radioprotezione/consulenza sicurezza.

## Profili collegati al sito (2026-12-12)

| Piattaforma | URL pubblico | Stato |
|---|---|---|
| LinkedIn (pagina aziendale) | https://www.linkedin.com/company/143362999/ | attiva |
| Instagram | https://www.instagram.com/sottanaservice/ | attivo |
| Facebook | — | da creare: serve l'account personale di Marco (Meta crea le pagine solo da un profilo con login e verifica) |

Footer, pagina contatti e `sameAs` di `metatag.php` usano questi URL; i vecchi `/in/marcosottana` erano segnaposto.
Quando la pagina Facebook esiste: URL in `metatag.php` (`facebook_href` + `sameAs`) e nel `social` di footer e
contatti; il test `SeoContentContractTest` controlla che i link social coincidano con lo `sameAs`.

### Pagina Facebook: dati da usare alla creazione

- Nome: **Sottana Service** · Categoria: «Servizio di consulenza» (secondaria: «Servizio per la sicurezza»)
- Bio (≤ 255): la descrizione breve sopra
- Contatti, indirizzo e sito: tabella NAP · Pulsante: «Contattaci» → https://sottana.com/it/contacts
- Immagine profilo: logo del sito; copertina: `Themes/Two/public/images/social-share.jpg`
