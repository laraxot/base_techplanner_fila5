---
title: "Controllo legale approfondito di sottana.com: informative fedeli al codice, registrazione chiusa, mappa attribuita"
type: story
theme: Two
status: in-progress
updated: 2026-12-14
issue: 63
tags: [legale, gdpr, cookie, sicurezza, odbl, registrazione]
related:
  - ./0019-conformita-legale-sito.story.md
  - ../../../../Modules/TechPlanner/docs/adr/0003-contact-form-archive-then-forward.md
---

# Controllo legale approfondito di sottana.com

## Scopo

Secondo giro dopo [0019](0019-conformita-legale-sito.story.md), chiesto da Marco il 2026-12-14 («non voglio guai»):
confrontare ogni frase delle informative con quello che il codice e il server fanno davvero.

## Verificato (in regola)

- 32 pagine della sitemap: nessuna risorsa, iframe, font o script di terzi; cookie solo `laravel-session` e `XSRF-TOKEN`;
  nessun `aggregateRating`/recensione nei dati strutturati.
- Le pagine pubbliche leggono soltanto `localStorage.dark_mode` e non scrivono niente.
- Server Hetzner Online GmbH, Germania (whois 46.225.90.178). nginx: `access_log off`; error log ruotato a 52 giorni.
- `.env`, `.git`, `storage/logs` non raggiungibili (403).

## Corretto

- **Privacy (art. 13 GDPR)**, IT/EN:
  - il modulo **archivia** il messaggio (`StoreContactMessageAction`, ADR TechPlanner 0003): l'informativa diceva il contrario;
  - responsabili nominati: Hetzner (Germania), Google (casella), Resend (invio e-mail del sito);
  - trasferimento USA: EU-U.S. Data Privacy Framework (art. 45; Resend e Google certificati) e clausole tipo dei DPA (art. 46);
  - log: niente registro delle visite, solo errori tecnici, cancellati dopo 52 giorni;
  - area riservata: «chi ha un account» con nome e consensi.
- **Cookie policy**: dichiarate le chiavi localStorage dell'area riservata (`filament:theme:mode`, `filament:sidebar:…`, `smde_…`).
- **OpenStreetMap (ODbL)**: la mappa del footer è un render OSM. Ora c'è «© OpenStreetMap contributors» con link a
  /copyright, nel footer v1 e nel blocco `map.static-clickable`.
- **Registrazione pubblica**: `/it/auth/register` era aperta e raccoglieva un consenso marketing che il sito non usa.
  `EnsureRegistrationEnabled` (prima reindirizzava a una rotta inesistente) ora risponde 404 ed è agganciato alla
  pagina Folio. `config/local/techplanner/auth.php`: `registration_enabled = env('AUTH_REGISTRATION_ENABLED', false)`;
  `phpunit.xml` la apre per le suite di registrazione.

## [ATTESA-UMANO]

1. **Debug acceso in produzione**: `APP_ENV=local`, `APP_DEBUG=true`. Un URL malformato (`/it/blog/%ff`) mostra a chiunque
   la pagina d'errore di Laravel con versioni, percorsi e stack trace; un errore del database mostrerebbe anche le query
   con i dati (art. 32 GDPR). Correzione: nel `.env` `APP_ENV=production` e `APP_DEBUG=false`, poi
   `php artisan config:cache`. Lo stesso `config:cache` attiva la chiusura della registrazione.
2. **Il modulo di contatto non inoltra nessun messaggio**: `TECHPLANNER_CONTACT_RECIPIENT` è vuoto. I 63 messaggi
   arrivati dal 6 novembre sono tutti `pending` nell'archivio (techplanner/admin/contact-messages): fra questi ci sono
   richieste che sembrano vere, mescolate a spam. Correzione: `TECHPLANNER_CONTACT_RECIPIENT=studio@sottana.com`
   nel `.env` + `config:cache`, e leggere l'archivio.
3. **Conservazione dei messaggi**: `TECHPLANNER_CONTACT_RETENTION_DAYS` è vuoto, quindi non si cancella mai niente.
   Scegliere un periodo (es. 730 giorni) e pianificare `techplanner:contact-messages:purge`.
4. **DPA** di Hetzner, Google Workspace e Resend: scaricarli e conservarli (art. 28).
5. `Modules/TechPlanner/docs/genera-mappa-manuale.md` consiglia uno screenshot di Google Maps (vietato dai termini di
   Google): da correggere in una story Docs propria.

## Accettazione

- `Modules/TechPlanner/tests/Unit/Content/LegalContentContractTest.php`: archivio dichiarato, responsabili e base del
  trasferimento, ogni chiave localStorage di `public_html/js/filament` nella cookie policy, attribuzione OSM su ogni vista
  che mostra la mappa.
- `Modules/User/tests/Feature/Auth/RegistrationSwitchTest.php`: 404 se chiusa, 200 se aperta o senza chiave; sottana.com chiusa.
- TechPlanner 204 passed (1 skipped). Le 19 failure delle suite Folio/Gdpr/Register sono le stesse prima e dopo.
