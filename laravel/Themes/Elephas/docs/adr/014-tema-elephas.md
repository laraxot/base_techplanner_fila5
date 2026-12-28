# ADR-014 — Tema dedicato Elephas per il front office Techplanner

- **Stato:** `Accepted` — decisione Marco 2026-12-26: front office
  «come sottana.com» con tema apposito separato; nome **Elephas**
  (latino, elefante: richiama il logo elefantino), scelto da Marco tra
  Elephas/Custos/Tutela/Sentinel dopo aver scartato il nome Sottana
  (regola Marco: nome tema in inglese o latino). Sottana Service /
  sottana.com restano solo il riferimento visivo/brand, mai il nome del
  tema. L'attuazione resta condizionata al gate G0 sul clone
  (§Conferma). Zero GitHub in questa lane (429); nessuna scrittura repo
  da questo documento.
- **Destinazione a regime:** `docs/wiki/adr/` del repo tema (o base se il
  census assegna lì le ADR di composizione), conteggio docs ≤100 `.md`
  ricorsivi per unità.
- **Evidenze:** `01-analisi-sottana-com.md` (E1–E10),
  `02-confronto-6-temi.md` (opzioni A–G, raccomandata B),
  `../../17-audit-reale/front.md`, `../../17-audit-reale/manuals.md`,
  `../../18-lane-2026-12-26/REPORT.md`.
- **Tracciabilità:** lotti FT-0/FT-1 (`17/front.md` §6), manuals M-7/M-8
  (`17/manuals.md` §6) con denominatore aggiornato (§Conseguenze).

## Contesto

Techplanner monta 20 moduli + 6 temi (Barthelemy, Meetup, Sixteen,
TwentyOne, Two, Zero — solo nomi censiti; tema attivo e contenuti DA
VERIFICARE). Il riferimento visivo ordinato da Marco è sottana.com:
identità elefantino/teal/off-white, guest a card-servizio, blocchi
«perché», checklist controlli, announcement, footer business
(`01` §1–§3). Un asset del sito vive sotto `/themes/Two/images/...`:
**inferenza dichiarata** che il riferimento derivi dal tema Two o dai
suoi asset, non prova di tema attivo né di qualità del codice Two.
I temi dal nome generico vanno trattati come condivisi tra progetti
Laraxot finché il census non prova il contrario: metterci dentro il
brand Sottana li contamina per ogni altro riuso e lega l'identità
Sottana agli aggiornamenti di un tema generico.

## Driver della decisione

- Il brand non deve finire in un tema generico condiviso con altri progetti Laraxot.
- Riferimento visivo scelto da Marco: sottana.com.
- Nome del tema in inglese o latino (regola di Marco).

## Decisione (Accepted, Marco 2026-12-26)

1. **Tema dedicato `Themes/Elephas`**, repo proprio
   `laraxot/theme_elephas_fila5` (**nome DA VERIFICARE** contro la
   convenzione reale dei repo tema censiti in G0; se la convenzione
   differisce, vince la convenzione e si aggiorna questa ADR).
2. **Derivazione concettuale da Two, mai copia alla cieca.** Dopo il
   census G0 di Two (struttura, viste, componenti, asset, licenza/
   provenienza interna, debito), si portano solo gli elementi utili
   elencati in una tabella di derivazione motivata (elemento, origine,
   modifiche, perché). Testi, dati e contenuti del sito non si copiano:
   pattern e token sì, contenuti Techplanner propri. Se G0 boccia Two
   (legacy/Controllers/debito a11y/asset senza sorgente), il tema nasce
   da zero sullo scaffold prototipo Laraxot (opzione C): nome, confini e
   gate restano gli stessi.
3. **Token brand propri nel tema** (candidati da `01` §4, valori esatti
   da confermare su CSS/sorgente brand in G0):
   `--elephas-bg` off-white circa `#f7f7f5`, `--elephas-ink` nero,
   `--elephas-teal` circa `#006d77` (testo/CTA, contrasto AA stimato
   5,67:1 su bg; bianco su teal 6,08:1), teal chiaro circa `#008080`
   solo decorativo/grande (4,45:1 su bg, sotto AA per testo piccolo),
   testo grigio scuro, stati e focus ring definiti con contrasto AA e
   mai solo-colore. Logo elefantino da sorgente brand approvata
   (vettoriale se esiste, DA VERIFICARE), asset versionati nel tema.
4. **Confini: il tema è solo presentazione.** Viste/componenti di resa,
   token, asset, lang di interfaccia del tema, manuals propri.
   - Dominio, dati, azioni, validazione, autorizzazione: modulo
     **TechPlanner** (azioni Volt lato server, F5–F7).
   - Invii email/WhatsApp, template, consenso/dedupe: **Notify**
     (announcement/form contatto rendono nel tema, inviano via Notify).
   - Documenti/allegati/firme, upload/download: **Media**.
   - Quotazioni, prezzi, SDI: **Billing** quando presente in
     composizione (oggi assente dai 20 moduli censiti: il tema dichiara
     l'assenza, non la simula con pagine prezzi hardcoded).
   - Contenuti guest editabili (servizi, announcement con scadenza,
     legali): **Cms/Gdpr** secondo census; mai elenco servizi o testi
     legali hardcoded nel tema.
   - Front **Folio+Volt**, niente `Http/Controllers` (webhook = invokable
     Queueable Action nel modulo proprietario); prima di scrivere
     componenti/classi si segue il prototipo trovato nel tema/modulo di
     destinazione; enum di dominio restano nei moduli col prototipo
     Laraxot (contratti Filament + `EnumTrait`, label tradotte), il tema
     mostra label, mai valori grezzi.
5. **Componenti minimi** da `01` §7: announcement-bar, header con skip
   link e accesso cliente/tecnico, hero, service-card con CTA dal testo
   accessibile descrittivo (mai «Scopri di più» nudo ripetuto),
   feature-block, checklist, footer, più componenti prodotto con gli
   stessi token (tabella scadenze, badge stato, form/errori, stati
   vuoto/negato, agenda tecnico mobile) secondo specifica `05`/`09`.
6. **Manuals e cap dalla nascita**: `docs/manuals/` del tema (6 pagine
   standard tier T, `17/manuals.md` §3), docs totali ≤100 `.md` con
   guard attivo dal primo snapshot; screenshot solo da app reale con
   seed sintetico (6 PNG tier T), mai mockup del sito di riferimento.

## Conseguenze

- **Positive:** brand isolation totale; Two e gli altri 5 temi restano
  generici e non contaminati; evoluzione portale/agenda libera;
  reversibilità (tema disattivabile senza estrarre brand da altri);
  guest top FT-1 con riferimento visivo già approvato da Marco.
- **Costi dichiarati:** un tema in più da mantenere (fix a11y/perf di
  Two non ereditati: ri-porto manuale valutato a ogni sync); manuals
  denominatore 26→**27 unità**, pagine attese 156→**162**, screenshot
  minimi 167→**173** PNG; i 6 temi esistenti restano nel denominatore
  finché FT-0/M-0 non dichiara con evidenza eventuali temi morti —
  rimozione dalla composizione = decisione separata con conferma, mai
  cancellazione silenziosa.
- **Rischi:** derivazione che degenera in copia (mitigato: tabella di
  derivazione + G0); nome repo errato (mitigato: verifica convenzione
  prima di creare); tema attivo reale diverso da Two (mitigato: FT-0
  prima di ogni scrittura, fix mai sul tema sbagliato); promesse copy
  non provate — offline, promemoria, esiti legali vietati finché la
  funzione non è provata (`09/06`).

## Alternative scartate

Dettaglio e punteggi in `02-confronto-6-temi.md`.

- **A Riusa Two con config brand** — scartata salvo prova G0 che Two sia
  già brand Sottana non riusato altrove: altrimenti contaminazione o
  limiti di configurazione ignoti.
- **D/E Override in Sixteen/TwentyOne** — brand nel tema generico più
  riusato: contaminazione massima, nessun legame col riferimento (Two).
- **F Barthelemy/Meetup/Zero come sede brand** — solo nomi, nessun
  legame col brand; Zero al più riferimento scaffold per l'opzione C.
- **G Child-theme/token layer su Two** — solo se G0 prova meccanismo
  child supportato e pattern già presenti; non si inventa un meccanismo.
- **C Da zero** — non scartata in assoluto: è il ramo automatico se G0
  boccia Two, a parità di nome/confini/gate.

## Conferma (gate, in ordine)

| Gate | Contenuto | Uscita misurabile |
|---|---|---|
| **G0 Census clone** (sola lettura, FT-0/M-0) | Tema attivo tra i 6; struttura/contenuti Two (e scaffold prototipo); convenzione nomi repo tema; token/CSS reali del riferimento se accessibili; sorgente logo; riuso condiviso di Two; docs count per tema | Tabella evidenze `file:line`; ramo B o C scelto con motivazione; nome repo confermato o corretto in ADR. **0 scritture** |
| **G1 Conferma Marco** | Questa ADR | ✅ Fatto 2026-12-26: Marco ha scelto tema dedicato **Elephas** (nome Sottana scartato, inglese/latino) |
| **G2 Nascita tema** | Repo/tema creato, tabella di derivazione, token, componenti §5, manuals 6 pagine, guard cap; composizione base aggiornata in **un** snapshot batch | Docs tema ≤100 provato; 0 Controllers nel tema (grep); 0 testi/contenuti copiati dal sito (revisione tabella derivazione); QA link 0 rotti |
| **G3 Guest top FT-1** | Landing/servizi/contatti Folio+Volt su tema Elephas, copy `09`, i18n chiavi mancanti 0, form→Notify anti-spam | Screenshot reali 1440+390, axe 0 critical/serious + manuale tastiera/zoom, Lighthouse datato o gap con issue, Pest feature guest verde, overflow mobile 0px |
| **G4 Manuals/screenshot tier T** | 6 PNG app reale seed sintetico, manifest SHA-256/alt/didascalie (`17/manuals.md` §5) | Gate §5.2–§5.4 PASS; denominatori 27/162/173 aggiornati nelle matrici |

Stop conditions: GitHub 429 = hard stop e ripresa verificando il già
landato; census che contraddice questa ADR = si aggiorna l'ADR prima di
scrivere codice; apertura front cliente a dati reali = avvisare Marco
prima (gate irreversibile già noto).

## Percentuali oneste

| Ambito | Sviluppo | Verificato |
|---|---|---|
| ADR-014 (documento) | 100% locale (Accepted Marco 2026-12-26; decisione, confini, alternative, gate) | 0% (manca G0 sul clone) |
| Tema Elephas prodotto | 0% | 0% |
| Front Techplanner | n.m. | 0% sessione (invariato da `17-audit-reale/front.md`) |

— Rat-Man 🐀
