---
title: "Report SEO sottana.com: posizioni, tendenza e parole chiave da presidiare"
type: report
created: 2026-12-14
issue: 63
qmd: "sottana.com report seo posizioni google parole chiave controlli radiografici treviso verona padova vicenza search console tendenza"
related:
  - ./parole-chiave.csv
  - ../stories/0018-report-seo-posizionamento.story.md
  - ../../laravel/Themes/Two/docs/seo/posizionamento-google.md
---

# Report SEO sottana.com — 14 dicembre 2026

## In breve

- **Posizioni reali su Google: oggi non misurabili.** sottana.com non è collegato a Google Search Console (sul sito non c'è
  nemmeno il meta di verifica) e il progetto non ha un servizio di misura delle SERP. Interrogare google.it in automatico
  viola i termini di Google e viene bloccato: questo report non lo fa.
- **Tendenza (saliamo o scendiamo?): non esiste uno storico.** Search Console conserva i dati solo da quando la proprietà è
  verificata: prima si collega, prima comincia la serie. Da quel giorno il confronto mese su mese è automatico.
- **Misura indicativa** (motore di ricerca non-Google, 14/12/2026): il sito è indicizzato e compare, ma con la **home** al
  posto della pagina servizio giusta.
- **Il buco più grande:** Verona, Vicenza, Belluno e Rovigo **non sono nominate in nessuna pagina** né nei dati strutturati
  (`areaServed` = Veneto, Treviso, Venezia, Padova). Per «controlli radiografici Verona» Google non ha segnali che leghino
  sottana.com a Verona.

## 1. Misura indicativa del 14/12/2026

Motore di ricerca non-Google, risultati dagli USA: **non sono posizioni Google.it**, servono solo a sapere se il sito
compare e con quale pagina. Ripetere la misura con Search Console appena collegata.

| Ricerca | Posizione | Pagina che compare | Pagina che dovrebbe comparire |
|---|---|---|---|
| Sottana Service radioprotezione Mogliano Veneto | 1 | home | home ✅ |
| controllo apparecchiature radiografiche studio dentistico Treviso | 3 | home | controllo-apparecchiature-radiografiche ⚠️ |
| controlli radiografici Verona studio dentistico esperto radioprotezione | 9 | home | controllo-apparecchiature-radiografiche ⚠️ |
| strims registrazione studio dentistico | non nei primi 9 | — | services/strims ❌ (pagina nuova, del 12/12) |

Concorrenza vista: per Treviso e Verona i primi risultati sono **studi dentistici che parlano delle proprie radiografie**
(pazienti), non fornitori di controlli. Per STRIMS: ISIN, ordini dei medici, riviste (Odontoiatria33), AIO. La nicchia
«fornitore di controlli RX» è quasi vuota: è un'occasione.

## 2. Parole chiave da presidiare

Elenco completo, con pagina obiettivo, priorità e colonne vuote per le posizioni di Search Console:
[parole-chiave.csv](parole-chiave.csv) (59 righe).

Struttura: **servizio × città** per le ricerche locali, più quelle generiche e quelle informative già coperte dal blog.

| Servizio | Varianti | Pagina |
|---|---|---|
| Controlli RX | controllo apparecchiature radiografiche / controlli radiografici / controllo qualità RX endorale, OPT, CBCT / prova di accettazione | `/it/services/controllo-apparecchiature-radiografiche` |
| Radioprotezione | esperto di radioprotezione / radioprotezione studio dentistico / radioprotezione clinica veterinaria | `/it/services/radioprotezione` |
| Elettromedicali | verifiche elettromedicali / verifica sicurezza elettrica CEI EN 62353 | `/it/services/elettromedicali` |
| Autorizzazioni | autorizzazione sanitaria studio dentistico Veneto | `/it/services/documentazione` |
| STRIMS | strims registrazione (studio dentistico, veterinari) | `/it/services/strims` |

| Città | Priorità | Nominata oggi nelle pagine servizio? |
|---|---|---|
| Treviso, Venezia, Padova | P1 | sì (1-4 volte per pagina) |
| Mestre | P1 | no (è la ricerca reale per molti studi del veneziano) |
| Verona, Vicenza | P2 | **no** |
| Belluno, Rovigo | P3 | **no** |

Le varianti con errori di battitura («controlli rafiografici») non servono: Google le corregge da sé.
«Controlli radiografici + città» lo cercano anche i pazienti che vogliono fare una radiografia: la pagina deve dire
chiaramente «per studi dentistici e veterinari» perché Google la mostri a chi cerca un fornitore.

## 3. Cosa fare per salire (in ordine)

1. **[Marco] Collegare Google Search Console** (proprietà di dominio, record TXT nel DNS Hetzner) e inviare
   `https://sottana.com/sitemap.xml`. È l'unico modo di avere posizioni vere e tendenza. Poi Bing Webmaster Tools
   (importa da Search Console).
2. **[Marco] Confermare le province servite davvero.** Se Sottana Service lavora anche a Verona, Vicenza, Belluno e
   Rovigo, il sito lo deve dire; se no, meglio non attirare richieste che non si possono servire.
3. **[sito, dopo la conferma] Zona servita esplicita**, senza pagine-doppione:
   - una sezione «Dove lavoriamo» nelle pagine servizio, con le province confermate e qualcosa di vero e utile per
     ciascuna (per esempio l'ULSS competente);
   - `areaServed` dei dati strutturati con le stesse province;
   - **niente pagine «controlli radiografici Verona», «… Vicenza» fatte cambiando solo il nome della città**: le
     regole antispam di Google le chiamano *doorway abuse*, con l'esempio delle «pagine mirate a regioni o città
     specifiche che portano a una sola pagina». Una pagina per città si fa solo se ha contenuto davvero diverso.
4. **[sito] Far uscire la pagina servizio al posto della home**: link interni dal testo della home e degli articoli con
   l'ancora «controllo apparecchiature radiografiche» (oggi i link sono soprattutto «Scopri di più»).
5. **[Marco] Google Business Profile** con zona servita = province confermate. Attenzione: nel pacchetto locale (la
   mappa) Google premia la vicinanza, quindi da Mogliano Veneto Treviso, Venezia e Padova sono realistiche; per
   Verona contano soprattutto la pagina e i link.
6. **[Marco] Dati coerenti (NAP).** Allo stesso indirizzo e allo stesso telefono (041 455552) risultano anche
   **MEDI.RAD sas di Sottana Roberto** (PagineBianche) e **gamma.rad sas di Sottana**, con un vecchio sito Google
   Business (`gamma-rad.business.site`). Google può confondere le attività: decidere quale scheda resta, aggiornare o
   chiudere le altre, e usare ovunque lo stesso nome «Sottana Service».
7. **[contenuti] STRIMS**: la pagina è nuova; aggiungere la posizione ISIN (obbligo per gli studi dentistici confermato
   dal 31 marzo 2023) e la contestazione AIO sul D.Lgs 203/2022, verificate sul testo vigente prima di pubblicare: è
   la domanda che i dentisti fanno.

## 4. Come si aggiorna questo report

Ogni mese, dopo il collegamento a Search Console:

1. Search Console → Rendimento → Risultati di ricerca → ultimi 28 giorni, «Confronta» con i 28 precedenti → Esporta
   (CSV «Query»).
2. Per ogni riga di [parole-chiave.csv](parole-chiave.csv) copiare posizione media e impressioni; una ricerca che
   non compare nell'export ha 0 impressioni (non siamo visibili).
3. Nuovo file `report-posizionamento-AAAA-MM-GG.md`: tabella con posizione e differenza rispetto al mese prima
   (↑ saliamo, ↓ scendiamo), le cinque ricerche migliorate e le cinque peggiorate, e le azioni del punto 3 fatte.

## Fonti

- Misure indicative: ricerche del 14/12/2026 con motore non-Google (vedi sezione 1).
- Regole antispam di Google, *doorway abuse*: https://developers.google.com/search/docs/essentials/spam-policies
- STRIMS: FAQ ISIN https://strims.isinucleare.it/faq-it (non raggiungibile il 14/12, 502); AIO
  https://www.aio.it/radioprotezione-aio-scrive-ad-isin-illegittimo-obbligo-per-i-dentisti-di-registrarsi-alla-piattaforma-strims/
- Attività allo stesso indirizzo: https://www.paginebianche.it/mogliano-veneto/medi-rad-sottana-roberto.7538684,
  https://gamma-rad.business.site/
- Dati del sito: `config/local/techplanner/metatag.php` (`areaServed`), pagine servizio lette il 14/12/2026.
