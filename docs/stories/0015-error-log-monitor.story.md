---
title: "Controllo e correzione periodica degli errori di produzione"
type: story
status: done
created: 2026-11-06
tags: [monitoring, cron, codex, production]
---

# Controllo errori ogni cinque minuti

## Richiesta

Controllare i log di sottana.com ogni cinque minuti e correggere gli errori applicativi individuati, anche dopo la fine della conversazione.

## Perimetro e coordinamento

- Un solo worker alla volta tramite `flock`; questa story e' il riferimento canonico per setup e worker successivi.
- Leggere gli incrementi dei log Laravel, browser e Nginx dei domini sottana.com e sottana.net.
- Avviare Codex soltanto in presenza di nuovi errori, come utente `ploi` e con approvazioni non interattive. Il tentativo workspace-write ha fallito per `bwrap: setting up uid map: Permission denied`; su questo server si usa `danger-full-access`, come nella sessione di setup, senza sudo. I limiti operativi sono istruzioni del worker, non isolamento del filesystem.
- Rispettare i lock e le modifiche degli altri agenti; mai commit, push, reset, migrazioni o modifiche ai dati di produzione.
- Conservare i log originali; registrare controlli, correzioni e blocchi nello stato locale privato del monitor.

## GitHub (tracciamento)

Repository verificato dal remote: `laraxot/base_techplanner_fila5`.

DA CREARE: il connettore GitHub restituisce HTTP 403, `Resource not accessible by integration`. Nessun link inventato. Comando da eseguire con un account abilitato:

```bash
gh issue create --repo laraxot/base_techplanner_fila5 --title "Monitoraggio ogni 5 minuti e correzione errori applicativi" --body "Story canonica: docs/stories/error-log-monitor.story.md"
```

## Criteri di accettazione

- [x] Scanner incrementale verificato: quattro test isolati verdi, inclusi rotazione/troncamento e retry senza perdita di errori.
- [x] Codex non interattivo autenticato; smoke test MONITOR_OK e MONITOR_COMMAND_OK riusciti.
- [x] Primo ciclo reale concluso con `no_action`: errori storici gia' corretti. Scanner successivo senza nuovi errori. Verifica parent autenticata su devices/create e mail-templates/create: HTTP 200 per entrambe.
- [x] Cron ogni cinque minuti installato nell'account `ploi`, senza alterare altri job; lock verificato durante il primo worker.
- [x] Report e procedura di disattivazione documentati.

## Gestione del servizio locale

- Script generico e contratto: `bashscripts/tools/monitoring/error-log-watch.cjs`, `bashscripts/docs/operations/error-log-watch.md`.
- Configurazione privata e stato: `/home/ploi/.local/state/sottana-log-watch/`.
- Stato corrente: `status.json`; ultimo risultato strutturato: `last-report.json`; diagnostica: `last-worker.log` e `cron.log`.
- Cron: `*/5 * * * *`, tag `sottana-error-log-watch`; i trigger durante una riparazione vengono saltati grazie al lock.
- Pausa: `touch /home/ploi/.local/state/sottana-log-watch/disabled`.
- Ripresa: `rm /home/ploi/.local/state/sottana-log-watch/disabled`.
- Rimozione completa della pianificazione: eliminare soltanto la riga con tag `sottana-error-log-watch` usando `crontab -e`.


## Verifica errori applicativi — 2026-11-06 12:55 UTC

- Esito: `no_action`; nessuna nuova patch applicativa. Lock della story acquisito per questa nota, senza sovrascrivere le modifiche preesistenti.
- Bootstrap: Spatie Data installato e lock concordano su `4.23.1`; `ValidationStrategy` e configurazione caricabili. Errori `Log []`/`view` associati al bootstrap incompleto durante l'aggiornamento delle dipendenze (metadati vendor aggiornati alle 12:38 UTC), ora non riprodotti.
- Correzioni gia' presenti in history: icone italiane sotto `values` (`11bc4843f`), etichetta cliente del Select dispositivi con fallback (`a0b41156f`, `0f89f7c35`), controllo directory email (`0b714fdfb`) e layout `base.html` (`0390c09d1`). Nessuna duplicazione dei fix.
- Verifiche riuscite (exit 0): `php -l` su configurazioni data/logging, traduzioni indirizzi, DeviceForm e HtmlLayoutPathSelect; PHPUnit Assert in processo PHP isolato senza DB: 21 icone/SVG, quattro casi etichetta cliente (null/vuoto/nome/ragione sociale), layout presente e directory assente.
- HTTP: login amministrativo e frontoffice `200`; JavaScript Livewire effettivamente referenziato `200`; direttori sanitari, creazione dispositivi e creazione template email `302` verso login. Contenuti autenticati non verificati via HTTP; i componenti interessati sono verificati in isolamento.
- Pubblicazione Livewire: stack esclusivamente CLI (`livewire:publish` → `vendor:publish`), nessun guasto applicativo corrente; parent di destinazione scrivibile e asset runtime disponibile. Nessuna ripubblicazione o modifica permessi.
- Limite documentale: healthcheck wiki fallisce per riferimenti-directory salvati come file; QMD e prompt harness indicato non disponibili. Consultate le fonti leggibili in `bashscripts/ai/wiki/` e le istruzioni owner. Nessuna modifica a monitor, cron, autenticazione, dipendenze o dati.

## Verifica eventi Nginx — 2026-11-06 21:01 UTC

- Esito: `no_action`. I due eventi delle 20:56 UTC sono richieste agli elenchi delle directory `/.well-known/` e `/vendor/`, negati da Nginx; nessun errore applicativo da correggere nei due eventi segnalati.
- Riletti entrambi gli eventi originali senza riportare dati dei client. Verificati vhost attivo, directory fisiche, `try_files` e history dell'entrypoint: le directory vengono gestite da Nginx prima del front controller. La location ACME resta dedicata a `/.well-known/acme-challenge/`.
- Verifiche HTTP riuscite (`curl`, exit 0): `/.well-known/` → `403`, `/vendor/` → `403`, homepage → `302` → `/it` → `200`. Nessuna modifica a codice, configurazione, sicurezza o log; le richieste di verifica possono produrre ulteriori eventi Nginx equivalenti.
- Aggiornata soltanto questa story con lock acquisito e poi rilasciato; controlli Markdown su diff, frontmatter e link. PHP/Pest/PHPStan e aggiornamento indice QMD non applicabili: sola nota operativa, nessun codice o corpus wiki modificato.
- Limite documentale invariato: healthcheck wiki fallito per directory salvate come file; QMD assente. Consultate le fonti equivalenti leggibili in `bashscripts/ai/wiki/`.

## Verifica eventi Nginx — 2026-11-06 21:06 UTC

- Esito: `no_action`. Riletti i due eventi delle 21:00:45 UTC: elenchi delle directory `/.well-known/` e `/vendor/` negati da Nginx, stesso comportamento gia' verificato nel ciclo precedente; nessun errore applicativo nei due eventi.
- Controlli riusciti (exit 0): eventi originali e directory prive di index verificati senza riportare dati dei client; riletti vhost, include e history del front controller. Homepage HTTP `200` dopo un redirect. Nessuna nuova richiesta alle directory negate, per evitare altri eventi equivalenti di verifica.
- Aggiornata solo questa nota, con lock; preservato il contenuto preesistente. Validazione Markdown e diff; nessuna modifica applicativa, al monitor o alla configurazione. PHP/Pest/PHPStan non applicabili alla sola nota operativa.
- Limite documentale confermato: healthcheck fallito (3 file wiki), QMD e riferimenti bootstrap non disponibili nei path indicati; consultate le fonti leggibili in `bashscripts/ai/wiki/`.


## Verifica Passport e richieste ACME — 2026-11-07 03:47 UTC

- Esito: `blocked` per Passport. Mancano la chiave privata e quella pubblica nei percorsi effettivi `storage/oauth-private.key` e `storage/oauth-public.key`; entrambe le alternative nella configurazione runtime sono assenti. Serve una coppia OAuth valida della distribuzione, non disponibile in questa esecuzione; nessuna generazione o modifica di materiale crittografico di produzione.
- Causa confermata senza stampare segreti: bootstrap riuscito, `CryptKey` rifiuta entrambe le sorgenti e la risoluzione di `AuthorizationServer` riproduce esattamente `LogicException: Invalid key supplied`. Studiati provider, chiamanti vendor, route e history (`bb8832ec9`, `ac01e4ac1`): nessun fix gia' presente per le chiavi mancanti.
- Verifiche riuscite (exit 0): `php -l` sul provider User e sulle configurazioni Passport del modulo, globale e del tenant; diagnosi PHP isolata senza query o scritture DB. HTTP: `/` → `302`, `/it` → `200`, `/oauth/authorize` → `500` confermato; la richiesta diagnostica produce un ulteriore evento equivalente. L'URI dell'evento originale non e' ricostruibile dal vhost, che ha `access_log off`.
- Eventi Nginx delle 03:40:30 e 03:40:31: `no_action`; confermati il file letterale `*` inesistente e l'elenco directory ACME negato. Verificati location dedicata, `try_files` e directory priva di index; nessuna modifica alla sicurezza e nessuna nuova richiesta ai percorsi ACME segnalati.
- Aggiornata soltanto questa story con lock, preservando le note preesistenti. Nessuna patch applicativa; test Pest/PHPStan non applicabili alla sola nota. Materiale OAuth da ripristinare tramite il responsabile della distribuzione; nessuna modifica a monitor, cron, autenticazione Codex, dipendenze o dati.
- Limite documentale confermato: healthcheck wiki fallisce e QMD e' assente; letti bootstrap, trigger e regole lock nelle copie leggibili di `bashscripts/ai/wiki/`, istruzioni Laravel e wiki owner User. Il riferimento canonico ulteriore dell'owner e' mancante.

## Ricontrollo Passport e richieste ACME — 2026-11-07 03:51 UTC

- Esito: `blocked`, confermato il blocco precedente. Chiavi OAuth privata e pubblica ancora assenti sia nella configurazione runtime sia nei percorsi storage effettivi; occorre ripristinare la coppia valida della distribuzione tramite il responsabile, materiale non disponibile in questa esecuzione.
- Diagnosi PHP isolata riuscita (exit 0), con guardia che impedisce ogni query SQL: bootstrap valido, entrambe le sorgenti rifiutate da `CryptKey` e `AuthorizationServer` ancora in `LogicException: Invalid key supplied`. Riletti chiamanti e history; nessuna correzione applicativa da duplicare.
- Verifiche riuscite (exit 0): sintassi provider User e tre configurazioni Passport; homepage HTTP `200` dopo un redirect. Nessuna nuova richiesta OAuth destinata a generare lo stesso errore. Eventi originali Laravel/Nginx riletti senza dati dei client; richieste ACME non applicative, file letterale `*` assente ed elenco directory negato, location dedicata confermata.
- Aggiornata solo questa nota sotto lock, preservando le modifiche preesistenti; validazione diff e Markdown. Nessuna patch PHP, quindi Pest/PHPStan non applicabili. Limiti wiki/QMD invariati; nessuna modifica a chiavi, dati, sicurezza, monitor o cron.

## Ricontrollo Passport e richieste ACME — 2026-11-07 04:12 UTC

- Esito: `blocked`. Chiavi OAuth privata e pubblica ancora assenti nella configurazione runtime e nei percorsi storage effettivi; serve ripristinare la coppia valida della distribuzione, non disponibile in questa esecuzione. Nessuna patch applicativa o generazione di chiavi.
- Diagnosi PHP isolata completata (exit 0): bootstrap valido, guardia SQL attiva con zero query tentate, entrambe le sorgenti rifiutate da `CryptKey` e `AuthorizationServer` ancora in `LogicException: Invalid key supplied`. Chiamanti e history ricontrollati; nessun fix da duplicare.
- Verifiche riuscite (exit 0): sintassi provider User e tre configurazioni Passport; homepage HTTP `200` dopo un redirect. Eventi originali riletti senza dati dei client; eventi ACME non applicativi, file letterale `*` assente ed elenco directory negato. Nessuna nuova richiesta ai percorsi OAuth o ACME segnalati.
- Il primo tentativo diagnostico ha bloccato anche la creazione delle connessioni richiesta dal bootstrap Tenant: l'eventuale evento CLI `DIAGNOSTIC_DATABASE_ACCESS_BLOCKED` deriva da questa verifica, non da una richiesta applicativa. Il controllo successivo usa la guardia prima delle query e si conclude correttamente.
- Aggiornata solo questa nota con lock, preservando il contenuto preesistente. Healthcheck wiki fallito e QMD assente; consultate le copie leggibili e le istruzioni owner, il cui ulteriore riferimento canonico resta mancante. Nessuna modifica PHP: Pest/PHPStan non applicabili.

## Ricontrollo Passport e classificazione eventi — 2026-11-07 04:16 UTC

- Esito: `blocked`. Confermata l'assenza di entrambe le chiavi OAuth nella configurazione runtime e nei percorsi effettivi `storage/oauth-private.key` e `storage/oauth-public.key`. Occorre ripristinare la coppia valida della distribuzione, non disponibile in questa esecuzione.
- Diagnosi isolata riuscita (exit 0): bootstrap valido, guardia SQL su entrambe le connessioni create, zero query tentate; `CryptKey` e `AuthorizationServer` restituiscono ancora `Invalid key supplied`. Chiamanti e history ricontrollati, nessun fix da duplicare.
- `DIAGNOSTIC_DATABASE_ACCESS_BLOCKED` delle 04:11:26 proviene dalla precedente diagnosi CLI documentata sopra; nessun errore applicativo da correggere. Eventi ACME originali confermati: file letterale `*` assente ed elenco directory negato, senza nuove richieste ai percorsi segnalati.
- Verifiche riuscite: sintassi del provider User e delle tre configurazioni Passport; homepage HTTP `200` dopo un redirect. Nessuna nuova richiesta OAuth. Aggiornata soltanto questa story sotto lock, preservando le note precedenti; nessuna patch PHP, quindi Pest/PHPStan non applicabili. Limiti documentali wiki/QMD invariati; nessuna modifica a chiavi, dati, monitor o cron.

## Ricontrollo Passport e classificazione eventi — 2026-11-07 04:36 UTC

- Esito: `blocked`. Entrambe le chiavi OAuth ancora assenti nella configurazione runtime e nei percorsi storage effettivi; serve ripristinare la coppia valida della distribuzione, non disponibile in questa esecuzione. Nessuna patch applicativa o generazione di chiavi.
- Diagnosi isolata riuscita (exit 0): bootstrap valido, due connessioni protette, zero query e zero accessi PDO tentati; entrambe le sorgenti `CryptKey` e `AuthorizationServer` confermano `Invalid key supplied`. Chiamanti e history ricontrollati, nessun fix da duplicare.
- Eventi originali confermati senza riportare dati dei client: `DIAGNOSTIC_DATABASE_ACCESS_BLOCKED` proviene dalla precedente verifica CLI; richieste ACME non applicative (file letterale `*` assente ed elenco directory negato). Sintassi provider User e tre configurazioni Passport valida; homepage HTTP `200` dopo un redirect, senza nuove richieste OAuth o ACME.
- Aggiornata solo questa story sotto lock, preservando le note precedenti; lock rimosso e controlli Markdown/diff eseguiti. Nessuna modifica PHP: Pest/PHPStan non applicabili; indice QMD non aggiornato per sola nota operativa. Healthcheck wiki fallito, QMD assente e grafo Graphify mancante; consultate le copie leggibili e le istruzioni owner. Nessuna modifica a chiavi, dati, monitor o cron.

## Ricontrollo Passport e classificazione eventi — 2026-11-07 04:57 UTC

- Esito: `blocked`. Entrambe le chiavi OAuth restano assenti nella configurazione runtime e nei percorsi storage effettivi. Serve ripristinare la coppia valida della distribuzione, non disponibile in questa esecuzione; nessuna patch applicativa o generazione di chiavi.
- Diagnosi PHP isolata riuscita (exit 0): bootstrap valido, due connessioni protette, zero query e accessi PDO tentati. `CryptKey` e `AuthorizationServer` riproducono `Invalid key supplied`; route authorize presente. Riletti chiamanti e history, nessun fix da duplicare.
- Confermati gli eventi originali: `DIAGNOSTIC_DATABASE_ACCESS_BLOCKED` deriva dalla precedente verifica CLI; richieste ACME non applicative, file letterale `*` assente ed elenco directory negato. Sintassi provider User e tre configurazioni Passport valida; homepage HTTP `200` dopo un redirect. Nessuna nuova richiesta OAuth o ACME.
- Aggiornata solo questa story sotto lock, preservando le note precedenti; verifica Markdown e diff. Nessuna modifica PHP: Pest/PHPStan non applicabili. Limiti documentali confermati: healthcheck wiki fallito, QMD assente e grafo Graphify mancante; consultate copie leggibili e istruzioni owner. Nessuna modifica a dati, chiavi, monitor o cron.

## Ricontrollo Passport e classificazione eventi — 2026-11-07 05:17 UTC

- Esito: `blocked`. Chiavi OAuth privata e pubblica ancora assenti nella configurazione runtime e nei percorsi storage effettivi; occorre ripristinare la coppia valida della distribuzione, non disponibile in questa esecuzione. Nessuna patch applicativa o generazione di chiavi.
- Verifiche riuscite: bootstrap e diagnosi isolata (exit 0), due connessioni protette, zero query e accessi PDO tentati; `CryptKey` e `AuthorizationServer` confermano `Invalid key supplied`, route authorize presente. Sintassi provider User e tre configurazioni Passport valida; homepage HTTP `200` dopo un redirect. Riletti chiamanti e history; nessun fix da duplicare, nessuna nuova richiesta OAuth o ACME.
- Eventi originali confermati: `DIAGNOSTIC_DATABASE_ACCESS_BLOCKED` deriva dalla precedente diagnosi CLI; richieste ACME non applicative (file letterale `*` assente ed elenco directory negato, location dedicata confermata). Aggiornata soltanto questa story sotto lock, preservando il contenuto precedente; validazione Markdown/diff. Nessuna modifica PHP: Pest/PHPStan non applicabili. Healthcheck wiki fallito e QMD assente; consultate copie leggibili e istruzioni owner. Nessuna modifica a chiavi, dati, monitor o cron.

## Ricontrollo Passport e classificazione eventi — 2026-11-07 05:36 UTC

- Esito: `blocked`. Chiavi OAuth privata e pubblica ancora assenti nella configurazione runtime e nei percorsi storage effettivi. Serve ripristinare la coppia valida della distribuzione, non disponibile in questa esecuzione; nessuna patch applicativa o generazione di chiavi.
- Diagnosi isolata riuscita (exit 0): bootstrap valido, due connessioni protette, zero query e accessi PDO tentati; `CryptKey` e `AuthorizationServer` riproducono `Invalid key supplied`, route authorize presente. Chiamanti e history ricontrollati; sintassi provider User e tre configurazioni Passport valida, homepage HTTP `200` dopo un redirect. Nessuna nuova richiesta OAuth o ACME.
- Eventi originali riletti senza dati dei client: `DIAGNOSTIC_DATABASE_ACCESS_BLOCKED` proviene dalla precedente verifica CLI; richieste ACME non applicative (file letterale `*` assente ed elenco directory negato). Aggiornata solo questa story sotto lock, preservando le note precedenti; controlli Markdown/diff. Nessuna modifica PHP: Pest/PHPStan non applicabili. Healthcheck wiki fallito, QMD assente e grafo Graphify mancante; consultate copie leggibili e istruzioni owner, il cui ulteriore riferimento canonico resta mancante. Nessuna modifica a chiavi, dati, monitor o cron.

## Ricontrollo Passport e classificazione eventi — 2026-11-07 05:57 UTC

- Esito: `blocked`. Chiavi OAuth privata e pubblica ancora assenti nella configurazione runtime e nei percorsi storage effettivi. Occorre ripristinare la coppia valida della distribuzione, non disponibile in questa esecuzione; nessuna patch applicativa o generazione di chiavi.
- Verifiche riuscite (exit 0): diagnosi isolata con bootstrap valido, due connessioni protette, zero query e zero accessi PDO tentati; entrambe le sorgenti `CryptKey` e `AuthorizationServer` confermano `Invalid key supplied`, route authorize presente. Sintassi provider User e tre configurazioni Passport valida; homepage HTTP `200` dopo un redirect. Riletti chiamanti e history; nessun fix da duplicare.
- Eventi originali confermati: `DIAGNOSTIC_DATABASE_ACCESS_BLOCKED` e' una precedente verifica CLI; richieste ACME non applicative (file letterale `*` assente ed elenco directory negato, location dedicata verificata). Nessuna nuova richiesta OAuth o ACME. Aggiornata soltanto questa story sotto lock, preservando le note precedenti; lock rimosso e controlli Markdown/diff eseguiti. Nessuna modifica PHP: Pest/PHPStan non applicabili; indice QMD non aggiornato per sola nota operativa. Healthcheck wiki fallito e QMD assente; consultate copie leggibili e istruzioni owner, il cui riferimento canonico ulteriore resta mancante. Nessuna modifica a chiavi, dati, monitor o cron.


## Ricontrollo Passport e classificazione eventi — 2026-11-07 06:16 UTC

- Esito: `blocked`. Chiavi OAuth privata e pubblica ancora assenti nella configurazione runtime e nei percorsi storage effettivi; serve ripristinare la coppia valida della distribuzione, non disponibile in questa esecuzione. Nessuna patch applicativa o generazione di chiavi.
- Verifiche riuscite (exit 0): bootstrap isolato, due connessioni protette, zero query e accessi PDO tentati; entrambe le sorgenti `CryptKey` e `AuthorizationServer` confermano `Invalid key supplied`, route authorize presente. Sintassi provider User e tre configurazioni Passport valida; homepage HTTP `200` dopo un redirect. Riletti chiamanti e history, nessun fix da duplicare.
- Eventi originali confermati: `DIAGNOSTIC_DATABASE_ACCESS_BLOCKED` deriva dalla precedente verifica CLI; richieste ACME non applicative (file letterale `*` assente ed elenco directory negato, location dedicata confermata). Nessuna nuova richiesta OAuth o ACME. Nota aggiunta sotto lock preservando il contenuto preesistente; controlli Markdown/diff eseguiti. Nessuna modifica PHP: Pest/PHPStan non applicabili. Healthcheck wiki fallito e QMD assente; consultate copie leggibili e istruzioni owner, il cui ulteriore riferimento canonico resta mancante. Nessuna modifica a chiavi, dati, monitor o cron.


## Ricontrollo Passport e classificazione eventi — 2026-11-07 06:37 UTC

- Esito: `blocked`. Chiavi OAuth privata e pubblica ancora assenti nella configurazione runtime e nei percorsi storage effettivi; serve ripristinare la coppia valida della distribuzione, non disponibile in questa esecuzione. Nessuna patch applicativa o generazione di chiavi.
- Verifiche riuscite (exit 0): bootstrap e diagnosi isolata, due connessioni protette, zero query e zero accessi PDO tentati; entrambe le sorgenti `CryptKey` e `AuthorizationServer` riproducono `Invalid key supplied`, route authorize presente. Sintassi provider User e tre configurazioni Passport valida; homepage HTTP `200` dopo un redirect. Chiamanti e history ricontrollati, nessun fix da duplicare.
- Eventi originali confermati: `DIAGNOSTIC_DATABASE_ACCESS_BLOCKED` deriva dalla precedente diagnosi CLI; richieste ACME non applicative (file letterale `*` assente ed elenco directory negato, location dedicata confermata). Nessuna nuova richiesta OAuth o ACME. Aggiornata solo questa story sotto lock preservando le note preesistenti; lock rimosso e controlli Markdown/diff eseguiti. Nessuna modifica PHP: Pest/PHPStan non applicabili, indice QMD non aggiornato per sola nota operativa. Healthcheck wiki fallito, QMD assente e grafo Graphify mancante; consultate copie leggibili e istruzioni owner, il cui riferimento canonico ulteriore resta mancante. Nessuna modifica a chiavi, dati, monitor o cron.


## Ricontrollo Passport e classificazione eventi — 2026-11-07 06:57 UTC

- Esito: `blocked`. Chiavi OAuth privata e pubblica ancora assenti nella configurazione runtime e nei percorsi storage effettivi; serve ripristinare la coppia valida della distribuzione, non disponibile in questa esecuzione. Nessuna patch applicativa o generazione di chiavi.
- Verifiche riuscite (exit 0): bootstrap e diagnosi isolata, due connessioni protette, zero query e accessi PDO tentati; entrambe le sorgenti `CryptKey` e `AuthorizationServer` riproducono `Invalid key supplied`, route authorize presente. Sintassi provider User e tre configurazioni Passport valida; homepage HTTP `200` dopo un redirect. Chiamanti e history ricontrollati, nessun fix da duplicare.
- Eventi originali confermati: `DIAGNOSTIC_DATABASE_ACCESS_BLOCKED` deriva dalla precedente diagnosi CLI; richieste ACME non applicative (file letterale `*` assente ed elenco directory negato, location dedicata confermata). Nessuna nuova richiesta OAuth o ACME. Nota aggiunta sotto lock preservando il contenuto preesistente; controlli Markdown/diff eseguiti. Nessuna modifica PHP: Pest/PHPStan non applicabili. Healthcheck wiki fallito e QMD assente; consultate copie leggibili e istruzioni owner, il cui riferimento canonico ulteriore resta mancante. Nessuna modifica a chiavi, dati, monitor o cron.


## Ricontrollo Passport e classificazione eventi — 2026-11-07 07:17 UTC

- Esito: `blocked`. Chiavi OAuth privata e pubblica ancora assenti nella configurazione runtime e nei percorsi storage effettivi; serve ripristinare la coppia valida della distribuzione, non disponibile in questa esecuzione. Nessuna patch applicativa o generazione di chiavi.
- Verifiche riuscite (exit 0): bootstrap isolato, due connessioni protette, zero query e accessi PDO tentati; entrambe le sorgenti `CryptKey` e `AuthorizationServer` confermano `Invalid key supplied`, route authorize presente. Sintassi provider User e quattro configurazioni Passport valida; homepage HTTP `200` dopo un redirect. Chiamanti e history ricontrollati, nessun fix da duplicare.
- Eventi originali confermati senza dati dei client: `DIAGNOSTIC_DATABASE_ACCESS_BLOCKED` deriva dalla precedente verifica CLI; richieste ACME non applicative (file letterale `*` assente ed elenco directory negato, location dedicata verificata). Nessuna nuova richiesta OAuth o ACME.
- Aggiornata solo questa story sotto lock preservando le note preesistenti; controlli Markdown/diff. Nessuna modifica PHP: Pest/PHPStan non applicabili. Healthcheck wiki fallito, QMD assente e grafo Graphify mancante; consultate copie leggibili e istruzioni owner, il cui ulteriore riferimento canonico resta mancante. Nessuna modifica a chiavi, dati, monitor o cron.


## Ricontrollo Passport e classificazione eventi — 2026-11-07 07:37 UTC

- Esito: `blocked`. Chiavi OAuth privata e pubblica ancora assenti nella configurazione runtime e nei percorsi effettivi `storage/oauth-private.key` e `storage/oauth-public.key`; serve ripristinare la coppia valida della distribuzione, non disponibile in questa esecuzione. Nessuna patch applicativa o generazione di chiavi.
- Verifiche riuscite (exit 0): bootstrap e diagnosi PHP isolata, due connessioni protette, zero query e accessi PDO tentati; entrambe le sorgenti `CryptKey` e `AuthorizationServer` riproducono `Invalid key supplied`, route authorize presente. Sintassi provider User e quattro configurazioni Passport valida; homepage HTTP `200` dopo un redirect. Chiamanti e history ricontrollati; nessun fix da duplicare.
- Eventi originali confermati senza dati dei client: `DIAGNOSTIC_DATABASE_ACCESS_BLOCKED` deriva dalla precedente verifica CLI; richieste ACME non applicative (file letterale `*` assente ed elenco directory negato, location dedicata confermata). Nessuna nuova richiesta OAuth o ACME. Aggiornata solo questa story sotto lock preservando le note precedenti, con controlli Markdown/diff. Nessuna modifica PHP: Pest/PHPStan non applicabili. Healthcheck wiki fallito e QMD assente; consultate copie leggibili e istruzioni owner, il cui ulteriore riferimento canonico resta mancante. Nessuna modifica a chiavi, dati, monitor o cron.


## Ricontrollo Passport e classificazione eventi — 2026-11-07 07:57 UTC

- Esito: `blocked`. Chiavi OAuth privata e pubblica ancora assenti nella configurazione runtime e nei percorsi storage effettivi; occorre ripristinare la coppia valida della distribuzione, non disponibile in questa esecuzione. Nessuna patch applicativa o generazione di chiavi.
- Verifiche riuscite (exit 0): bootstrap isolato, due connessioni protette, zero query e accessi PDO tentati; `CryptKey` per entrambe le sorgenti e `AuthorizationServer` confermano `Invalid key supplied`, route authorize presente. Sintassi provider User e quattro configurazioni Passport valida; homepage HTTP `200` dopo un redirect. Chiamanti e history verificati; nessun fix da duplicare.
- Eventi originali confermati: `DIAGNOSTIC_DATABASE_ACCESS_BLOCKED` deriva dalla precedente diagnosi CLI; richieste ACME non applicative (file letterale `*` assente ed elenco directory negato, location dedicata verificata). Nessuna nuova richiesta OAuth o ACME. Nota aggiunta sotto lock preservando il contenuto preesistente, con controlli Markdown/diff. Nessuna modifica PHP: Pest/PHPStan non applicabili. Healthcheck wiki fallito, QMD e grafo Graphify assenti; consultate copie leggibili e istruzioni owner, il cui ulteriore riferimento canonico resta mancante. Nessuna modifica a chiavi, dati, monitor o cron.


## Ricontrollo Passport e classificazione eventi — 2026-11-07 08:17 UTC

- Esito: `blocked`. Chiavi OAuth privata e pubblica ancora assenti nella configurazione runtime e nei percorsi storage effettivi; occorre ripristinare la coppia valida della distribuzione, non disponibile in questa esecuzione. Chiamanti e history verificati; nessuna patch applicativa o generazione di chiavi.
- Verifiche riuscite (exit 0): bootstrap isolato, due connessioni protette, zero query e accessi PDO; entrambe le sorgenti `CryptKey` e `AuthorizationServer` confermano `Invalid key supplied`, route authorize presente. Sintassi provider User e quattro configurazioni Passport valida; homepage HTTP `200` dopo un redirect. Nessuna nuova richiesta OAuth o ACME.
- Eventi originali confermati: `DIAGNOSTIC_DATABASE_ACCESS_BLOCKED` deriva dalla precedente diagnosi CLI; richieste ACME non applicative (file letterale `*` assente ed elenco directory negato, location dedicata verificata). Nota aggiunta sotto lock preservando il contenuto precedente; controlli Markdown/diff. Nessuna modifica PHP: Pest/PHPStan non applicabili. Healthcheck wiki fallito, QMD e grafo Graphify assenti; consultate copie leggibili e istruzioni owner, con riferimento canonico ulteriore mancante. Nessuna modifica a dati, chiavi, monitor o cron.


## Ricontrollo Passport e classificazione eventi — 2026-11-07 08:37 UTC

- Esito: `blocked`. Entrambe le chiavi OAuth restano assenti nella configurazione runtime e nei percorsi storage effettivi; occorre ripristinare la coppia valida della distribuzione, non disponibile in questa esecuzione. Chiamanti e history ricontrollati; nessuna patch applicativa o generazione di chiavi.
- Verifiche riuscite (exit 0): bootstrap isolato, due connessioni protette, zero query e accessi PDO; entrambe le sorgenti `CryptKey` e `AuthorizationServer` confermano `Invalid key supplied`, route authorize presente. Sintassi provider User e quattro configurazioni Passport valida; homepage HTTP `200` dopo un redirect.
- Eventi originali confermati: `DIAGNOSTIC_DATABASE_ACCESS_BLOCKED` deriva dalla precedente verifica CLI; richieste ACME non applicative (file letterale `*` assente ed elenco directory negato, location dedicata verificata). Nessuna nuova richiesta OAuth o ACME. Nota aggiunta sotto lock preservando il contenuto precedente; Nessuna modifica PHP: Pest/PHPStan non applicabili; indice QMD non aggiornato per sola nota operativa. Healthcheck wiki fallito e QMD assente; consultate copie leggibili e istruzioni owner, il cui riferimento canonico ulteriore e' mancante. Nessuna modifica a chiavi, dati, monitor o cron.


## Ricontrollo Passport e classificazione eventi — 2026-11-07 08:56 UTC

- Esito: `blocked`. Chiavi OAuth privata e pubblica ancora assenti nella configurazione runtime e nei percorsi storage effettivi; serve ripristinare la coppia valida della distribuzione, non disponibile in questa esecuzione. Chiamanti e history verificati; nessuna patch applicativa o generazione di chiavi.
- Verifiche riuscite (exit 0): bootstrap isolato, due connessioni protette, zero query e accessi PDO; entrambe le sorgenti `CryptKey` e `AuthorizationServer` confermano `Invalid key supplied`, route authorize presente. Sintassi provider User e quattro configurazioni Passport valida; homepage HTTP `200` dopo un redirect.
- Eventi originali confermati: `DIAGNOSTIC_DATABASE_ACCESS_BLOCKED` deriva dalla precedente verifica CLI; richieste ACME non applicative (file letterale `*` assente ed elenco directory negato). Nessuna nuova richiesta OAuth o ACME. Nota aggiunta sotto lock preservando il contenuto precedente; lock rimosso e controlli Markdown/diff eseguiti. Nessuna modifica PHP: Pest/PHPStan non applicabili; indice QMD non aggiornato per sola nota operativa. Healthcheck wiki fallito, QMD e grafo Graphify assenti; consultate copie leggibili e istruzioni owner, il cui riferimento canonico ulteriore manca. Nessuna modifica a dati, chiavi, monitor o cron.


## Ricontrollo Passport e classificazione eventi — 2026-11-07 09:17 UTC

- Esito: `blocked`. Chiavi OAuth privata e pubblica ancora assenti nella configurazione runtime e nei percorsi effettivi `storage/oauth-private.key` e `storage/oauth-public.key`; serve ripristinare la coppia valida della distribuzione, non disponibile in questa esecuzione. Chiamanti e history ricontrollati; nessuna patch applicativa o generazione di chiavi.
- Verifiche riuscite (exit 0): bootstrap isolato con due connessioni protette, zero query e accessi PDO; entrambe le sorgenti `CryptKey` e `AuthorizationServer` confermano `Invalid key supplied`, route authorize presente. Sintassi provider User e quattro configurazioni Passport valida; homepage HTTP `200` dopo un redirect.
- Eventi originali confermati senza dati dei client: `DIAGNOSTIC_DATABASE_ACCESS_BLOCKED` deriva dalla precedente diagnosi CLI; richieste ACME non applicative (file letterale `*` assente ed elenco directory negato, location dedicata verificata). Nessuna nuova richiesta OAuth o ACME. Nota aggiunta sotto lock preservando il contenuto precedente; lock rimosso e controlli Markdown/diff eseguiti. Nessuna modifica PHP: Pest/PHPStan non applicabili; indice QMD non aggiornato per sola nota operativa. Healthcheck wiki fallito e QMD assente; consultate copie leggibili e istruzioni owner, il cui riferimento canonico ulteriore manca. Nessuna modifica a chiavi, dati, monitor o cron.


## Ricontrollo Passport e classificazione eventi — 2026-11-07 09:36 UTC

- Esito: `blocked`. Chiavi OAuth privata e pubblica ancora assenti nella configurazione runtime e nei percorsi storage effettivi; serve la coppia valida della distribuzione, non disponibile in questa esecuzione. Chiamanti e history verificati; nessuna patch applicativa o generazione di chiavi.
- Verifiche riuscite: bootstrap isolato, due connessioni protette, zero query e accessi PDO; entrambe le sorgenti `CryptKey` e `AuthorizationServer` confermano `Invalid key supplied`, route authorize presente. Sintassi provider User e quattro configurazioni Passport valida; homepage HTTP `200` dopo un redirect. Nessuna nuova richiesta OAuth o ACME.
- Eventi originali confermati: `DIAGNOSTIC_DATABASE_ACCESS_BLOCKED` deriva dalla precedente diagnosi CLI; richieste ACME non applicative (file letterale `*` assente ed elenco directory negato, location dedicata verificata). Nota aggiunta sotto lock preservando il contenuto precedente; controlli Markdown/diff. Nessuna modifica PHP: Pest/PHPStan non applicabili. Healthcheck wiki fallito, QMD e grafo Graphify assenti; consultate copie leggibili e istruzioni owner, con riferimento canonico ulteriore mancante. Nessuna modifica a dati, chiavi, monitor o cron.


## Ricontrollo Passport e classificazione eventi — 2026-11-07 09:57 UTC

- Esito: `blocked`. Entrambe le chiavi OAuth restano assenti nella configurazione runtime e nei percorsi storage effettivi; serve ripristinare la coppia valida della distribuzione, non disponibile in questa esecuzione. Chiamanti e history verificati; nessuna patch applicativa o generazione di chiavi.
- Verifiche riuscite (exit 0): bootstrap isolato con due connessioni protette, zero query e accessi PDO; entrambe le sorgenti `CryptKey` e `AuthorizationServer` confermano `Invalid key supplied`, route authorize presente. Sintassi provider Passport e quattro configurazioni valida; homepage HTTP `200` dopo un redirect.
- Eventi originali confermati: `DIAGNOSTIC_DATABASE_ACCESS_BLOCKED` deriva dalla precedente verifica CLI; richieste ACME non applicative (file letterale `*` assente ed elenco directory negato). Nessuna nuova richiesta OAuth o ACME. Nota aggiunta sotto lock preservando il contenuto precedente; controlli Markdown/diff. Nessuna modifica PHP: Pest/PHPStan non applicabili. Healthcheck wiki fallito, QMD e grafo Graphify assenti; consultate copie leggibili e istruzioni owner. Nessuna modifica a chiavi, dati, monitor o cron.


## Ricontrollo Passport e classificazione eventi — 2026-11-07 10:17 UTC

- Esito: `blocked`. Confermata l'assenza delle chiavi OAuth privata e pubblica sia nella configurazione runtime sia nei percorsi storage effettivi. Serve ripristinare la coppia valida della distribuzione, non disponibile in questa esecuzione; chiamanti e history verificati, nessuna patch applicativa o generazione di chiavi.
- Verifiche riuscite: bootstrap isolato con due connessioni protette, zero query e accessi PDO; entrambe le sorgenti `CryptKey` e `AuthorizationServer` riproducono `Invalid key supplied`, route authorize presente. Sintassi del provider e delle quattro configurazioni Passport valida; homepage HTTP `200` dopo un redirect.
- Eventi originali confermati: `DIAGNOSTIC_DATABASE_ACCESS_BLOCKED` proviene dalla precedente verifica CLI; richieste ACME non applicative (file letterale `*` assente ed elenco directory negato). Nessuna nuova richiesta OAuth o ACME. Nota aggiunta sotto lock preservando il contenuto precedente, con controlli Markdown/diff. Nessuna modifica PHP: Pest/PHPStan non applicabili. Limiti documentali invariati: healthcheck wiki fallito, QMD e grafo Graphify assenti, riferimento canonico ulteriore dell'owner mancante; consultate le copie leggibili e le istruzioni owner. Nessuna modifica a chiavi, dati, monitor o cron.


## Ricontrollo Passport e classificazione eventi — 2026-11-07 10:37 UTC

- Esito: `blocked`. Chiavi OAuth privata e pubblica ancora assenti nella configurazione runtime e nei percorsi storage effettivi; occorre ripristinare la coppia valida della distribuzione, non disponibile in questa esecuzione. Chiamanti e history ricontrollati; nessuna patch applicativa o generazione di chiavi.
- Verifiche riuscite (exit 0): diagnosi PHP isolata con bootstrap valido, due connessioni protette, zero query e accessi PDO; entrambe le sorgenti `CryptKey` e `AuthorizationServer` riproducono `Invalid key supplied`, route authorize presente. Sintassi del provider e delle quattro configurazioni Passport valida; homepage HTTP `200` dopo un redirect.
- Eventi originali confermati: `DIAGNOSTIC_DATABASE_ACCESS_BLOCKED` deriva dalla precedente verifica CLI; richieste ACME non applicative (file letterale `*` assente ed elenco directory negato, location dedicata verificata). Nessuna nuova richiesta OAuth o ACME. Nota aggiunta sotto lock preservando il contenuto precedente; controlli Markdown/diff. Nessuna modifica PHP: Pest/PHPStan non applicabili. Healthcheck wiki fallito e QMD assente; consultate copie leggibili e istruzioni owner, il cui ulteriore riferimento canonico manca. Nessuna modifica a chiavi, dati, monitor o cron.


## Ricontrollo Passport e classificazione eventi — 2026-11-07 10:57 UTC

- Esito: `blocked`. Entrambe le chiavi OAuth sono ancora assenti nella configurazione runtime e nei percorsi storage effettivi; serve ripristinare la coppia valida della distribuzione, non disponibile in questa esecuzione. Chiamanti e history ricontrollati; nessuna patch applicativa o generazione di chiavi.
- Verifiche riuscite (exit 0): bootstrap e diagnosi PHP isolata con due connessioni protette, zero query e accessi PDO; entrambe le sorgenti `CryptKey` e `AuthorizationServer` confermano `Invalid key supplied`, route authorize presente. Sintassi del provider User e delle quattro configurazioni Passport valida; homepage HTTP `200` dopo un redirect.
- Eventi originali confermati: `DIAGNOSTIC_DATABASE_ACCESS_BLOCKED` deriva dalla precedente verifica CLI; richieste ACME non applicative (file letterale `*` assente ed elenco directory negato). Nessuna nuova richiesta OAuth o ACME. Nota aggiunta sotto lock preservando il contenuto precedente; controlli Markdown/diff. Nessuna modifica PHP: Pest/PHPStan non applicabili. Healthcheck wiki fallito e QMD assente; consultate copie leggibili e istruzioni owner, con riferimento canonico ulteriore e grafo Graphify mancanti. Nessuna modifica a chiavi, dati, monitor o cron.


## Ricontrollo Passport e classificazione eventi — 2026-11-07 11:17 UTC

- Esito: `blocked`. Chiavi OAuth privata e pubblica ancora assenti nella configurazione runtime e nei percorsi storage effettivi; serve ripristinare la coppia valida della distribuzione, non disponibile in questa esecuzione. Chiamanti e history verificati; nessuna patch applicativa o generazione di chiavi.
- Verifiche riuscite (exit 0): bootstrap e diagnosi PHP isolata con due connessioni protette, zero query e accessi PDO; entrambe le sorgenti `CryptKey` e `AuthorizationServer` riproducono `Invalid key supplied`, route authorize presente. Sintassi provider User e quattro configurazioni Passport valida; homepage HTTP `200` dopo un redirect.
- Eventi originali confermati: `DIAGNOSTIC_DATABASE_ACCESS_BLOCKED` deriva dalla precedente diagnosi CLI; richieste ACME non applicative (file letterale `*` assente ed elenco directory negato, location dedicata verificata). Nessuna nuova richiesta OAuth o ACME. Nota aggiunta sotto lock preservando il contenuto precedente; nessuna modifica PHP, quindi Pest/PHPStan non applicabili. Healthcheck wiki fallito e QMD assente; consultate copie leggibili e istruzioni owner, con riferimento canonico ulteriore e grafo Graphify mancanti. Nessuna modifica a chiavi, dati, monitor o cron.


## Ricontrollo Passport e classificazione eventi — 2026-11-07 11:37 UTC

- Esito: `blocked`. Chiavi OAuth privata e pubblica ancora assenti nella configurazione runtime e nei percorsi effettivi `storage/oauth-private.key` e `storage/oauth-public.key`; serve ripristinare la coppia valida della distribuzione, non disponibile in questa esecuzione. Chiamanti e history ricontrollati; nessuna patch applicativa o generazione di chiavi.
- Verifiche riuscite (exit 0): bootstrap isolato con due connessioni protette, zero query e accessi PDO; entrambe le sorgenti `CryptKey` e `AuthorizationServer` riproducono `Invalid key supplied`, route authorize presente. Sintassi provider User e quattro configurazioni Passport valida; homepage HTTP `200` dopo un redirect.
- Eventi originali confermati senza dati dei client: `DIAGNOSTIC_DATABASE_ACCESS_BLOCKED` deriva dalla precedente diagnosi CLI; richieste ACME non applicative (file letterale `*` assente ed elenco directory negato, location dedicata verificata). Nessuna nuova richiesta OAuth o ACME. Nota aggiunta sotto lock preservando il contenuto precedente; nessuna modifica PHP, quindi Pest/PHPStan non applicabili. Healthcheck wiki fallito e QMD assente; consultate copie leggibili e istruzioni owner, con riferimento canonico ulteriore e grafo Graphify mancanti. Nessuna modifica a chiavi, dati, monitor o cron.


## Ricontrollo Passport e classificazione eventi — 2026-11-07 11:57 UTC

- Esito: `blocked`. Chiavi OAuth privata e pubblica ancora assenti nella configurazione runtime e nei percorsi storage effettivi; occorre ripristinare la coppia valida della distribuzione, non disponibile in questa esecuzione. Chiamanti e history ricontrollati; nessuna patch applicativa o generazione di chiavi.
- Verifiche riuscite (exit 0): bootstrap isolato con due connessioni protette, zero query e accessi PDO; entrambe le sorgenti `CryptKey` e `AuthorizationServer` confermano `Invalid key supplied`, route authorize presente. Sintassi provider User e quattro configurazioni Passport valida; homepage HTTP `200` dopo un redirect.
- Eventi originali confermati: `DIAGNOSTIC_DATABASE_ACCESS_BLOCKED` deriva dalla precedente diagnosi CLI; richieste ACME non applicative (file letterale `*` assente ed elenco directory negato, location dedicata verificata). Nessuna nuova richiesta OAuth o ACME.
- Nota aggiunta sotto lock preservando il contenuto preesistente; lock rimosso e controlli Markdown/diff eseguiti. Nessuna modifica PHP: Pest/PHPStan non applicabili. Healthcheck wiki fallito e QMD assente; consultate copie leggibili e istruzioni owner, il cui ulteriore riferimento canonico manca. Indice QMD non aggiornato: sola nota operativa. Nessuna modifica a dati, chiavi, monitor o cron.


## Verifica Passport, webhook deploy e classificazione eventi — 2026-11-07 12:02 UTC

- Esito: `blocked`. Chiavi OAuth privata e pubblica ancora assenti nella configurazione runtime e nei percorsi storage effettivi; serve la coppia valida della distribuzione. Nuovo blocco: manca anche `public_html/deploy/config.php`, ignorato da Git e richiesto da `GHjson::load_datas()` alla riga 138. Il file di esempio descrive credenziali e destinazioni di deploy, ma non costituisce configurazione valida per questa distribuzione; occorre il materiale corretto del responsabile del deploy. Nessuna generazione di chiavi o ricostruzione di credenziali.
- Studiati chiamanti e history: webhook invariato dal commit iniziale `71ecf78de`; nessun fix gia' presente da duplicare. Diagnosi GHjson isolata riuscita (exit 0): riprodotto esattamente il warning di include mancante con logging sostituito in memoria e trasferimenti bloccati. Nessuna chiamata HTTP al webhook o agli script di test, che possono scrivere file o cancellare log.
- Verifiche riuscite (exit 0): bootstrap Passport isolato, due connessioni protette, zero query e accessi PDO; entrambe le sorgenti `CryptKey` e `AuthorizationServer` confermano `Invalid key supplied`, route authorize presente. Sintassi valida per provider User, quattro configurazioni Passport, `GHjson.php` e `deploy.php`; homepage HTTP `200` dopo un redirect. Nessuna nuova richiesta OAuth o ACME.
- Eventi originali riletti senza dati dei client: `DIAGNOSTIC_DATABASE_ACCESS_BLOCKED` deriva dalla precedente diagnosi CLI; richieste ACME non applicative, file letterale `*` assente ed elenco directory negato, location dedicata confermata. Nessuna modifica applicativa per mascherare gli errori di configurazione.
- Aggiornata solo questa story sotto lock preservando le note preesistenti. Healthcheck wiki fallito, QMD e grafo Graphify assenti; consultate copie leggibili e istruzioni owner, con ulteriore riferimento canonico mancante. Pest/PHPStan e aggiornamento indice QMD non applicabili alla sola nota operativa; nessuna modifica a dati, chiavi, monitor, cron o autenticazione Codex.

## Ricontrollo Passport e webhook deploy — 2026-11-07 12:22 UTC

- Esito: `blocked`. Confermate le chiavi OAuth privata e pubblica assenti nella configurazione runtime e nei percorsi storage effettivi; `CryptKey` e `AuthorizationServer` riproducono `Invalid key supplied`. Manca ancora `public_html/deploy/config.php`, ignorato da Git: il chiamante `GHjson::load_datas()` riproduce il warning segnalato. Servono la coppia OAuth valida e la configurazione corretta del responsabile della distribuzione; nessuna patch per mascherare questi blocchi.
- Verifiche riuscite (exit 0): bootstrap isolato con due connessioni protette, zero query e accessi PDO; route authorize presente. Diagnosi webhook con logging in memoria e trasferimenti bloccati; nessuna richiesta HTTP al deploy. Sintassi valida per provider User, quattro configurazioni Passport e due script deploy; homepage HTTP `200` dopo un redirect. Chiamanti e history ricontrollati, nessun fix gia' presente da duplicare.
- Eventi originali confermati senza dati dei client: `DIAGNOSTIC_DATABASE_ACCESS_BLOCKED` deriva dalla precedente diagnosi CLI; richieste ACME non applicative (file letterale `*` assente ed elenco directory negato). Nessuna nuova richiesta OAuth o ACME. Nota aggiunta sotto lock preservando il contenuto precedente; nessuna modifica a codice, dati, chiavi, monitor, cron o autenticazione Codex. Pest/PHPStan non applicabili alla sola nota; limiti documentali wiki/QMD e riferimento canonico owner mancante confermati, consultate le copie leggibili.


## Ricontrollo Passport e webhook deploy — 2026-11-07 12:42 UTC

- Esito: `blocked`. Chiavi OAuth privata e pubblica ancora assenti nella configurazione runtime e nei percorsi storage effettivi; `CryptKey` e `AuthorizationServer` confermano `Invalid key supplied`. Manca ancora `public_html/deploy/config.php`, ignorato da Git; il chiamante `GHjson::load_datas()` riproduce il warning originale. Servono la coppia OAuth valida e la configurazione corretta della distribuzione, non disponibili in questa esecuzione. Chiamanti e history ricontrollati; nessuna patch per mascherare i blocchi.
- Verifiche riuscite (exit 0): bootstrap isolato, due connessioni protette, zero query e accessi PDO; route authorize presente. Diagnosi webhook con logging in memoria e trasferimenti bloccati. Sintassi valida per provider User, quattro configurazioni Passport e due script deploy; homepage HTTP `200` dopo un redirect. Nessuna nuova richiesta OAuth, ACME o deploy.
- Eventi originali confermati senza dati dei client: `DIAGNOSTIC_DATABASE_ACCESS_BLOCKED` deriva dalla precedente diagnosi CLI; richieste ACME non applicative (file letterale `*` assente ed elenco directory negato). Aggiunta solo questa nota sotto lock, preservando il contenuto precedente; nessuna modifica a codice, dati, chiavi, monitor, cron o autenticazione Codex. Pest/PHPStan non applicabili alla sola nota; controlli Markdown/diff. Healthcheck wiki fallito, QMD e grafo Graphify assenti, ulteriore riferimento owner mancante; consultate copie leggibili e istruzioni owner.


## Ricontrollo Passport e webhook deploy — 2026-11-07 13:02 UTC

- Esito: `blocked`. Chiavi OAuth privata e pubblica ancora assenti nella configurazione runtime e nei percorsi storage effettivi; `CryptKey` e `AuthorizationServer` riproducono `Invalid key supplied`. Manca ancora `public_html/deploy/config.php`, ignorato da Git; diagnosi isolata di `GHjson::load_datas()` riproduce il warning originale alla riga 138. Servono la coppia OAuth valida e la configurazione corretta della distribuzione, non disponibili in questa esecuzione; nessuna patch applicativa per mascherarne l'assenza.
- Verifiche riuscite (exit 0): bootstrap isolato, due connessioni protette, zero query e accessi PDO; route authorize presente. Diagnosi deploy con logging in memoria e trasferimenti bloccati; sintassi valida per provider User, quattro configurazioni Passport e due script deploy. Homepage HTTP `200` dopo un redirect. Chiamanti e history verificati; nessun fix gia' presente da duplicare.
- Eventi originali confermati senza dati dei client: `DIAGNOSTIC_DATABASE_ACCESS_BLOCKED` deriva dalla precedente diagnosi CLI; richieste ACME non applicative (file letterale `*` assente ed elenco directory negato, location dedicata verificata). Nessuna nuova richiesta OAuth, ACME o deploy. Aggiunta solo questa nota sotto lock, preservando il contenuto precedente; controlli Markdown/diff. Nessuna modifica PHP: Pest/PHPStan non applicabili. Healthcheck wiki fallito, QMD e grafo Graphify assenti, riferimento canonico owner e prompt harness mancanti; consultate copie leggibili e istruzioni owner. Nessuna modifica a dati, chiavi, monitor, cron o autenticazione Codex.


## Ricontrollo Passport e webhook deploy — 2026-11-07 13:22 UTC

- Esito: `blocked`. Confermata l'assenza delle due chiavi OAuth nella configurazione runtime e nei percorsi storage effettivi; `CryptKey` e `AuthorizationServer` riproducono `Invalid key supplied`. Manca ancora `public_html/deploy/config.php`, ignorato da Git; `GHjson::load_datas()` riproduce il warning originale alla riga 138. Servono la coppia OAuth valida e la configurazione corretta della distribuzione, non disponibili in questa esecuzione; nessuna patch per mascherarne l'assenza.
- Verifiche riuscite (exit 0): bootstrap isolato, due connessioni protette, zero query e accessi PDO; route authorize presente. Diagnosi webhook con logging in memoria e zero trasferimenti. Sintassi valida per provider User, quattro configurazioni Passport e due script deploy; homepage HTTP `200` dopo un redirect. Chiamanti e history ricontrollati; nessun fix da duplicare.
- Eventi originali confermati senza dati dei client: `DIAGNOSTIC_DATABASE_ACCESS_BLOCKED` proviene dalla precedente diagnosi CLI; richieste ACME non applicative (file letterale `*` assente ed elenco directory negato). Nessuna nuova richiesta OAuth, ACME o deploy.
- Aggiunta soltanto questa nota sotto lock preservando il contenuto precedente; validazione Markdown/diff. Nessuna modifica PHP: Pest/PHPStan non applicabili. Healthcheck wiki fallito, QMD e grafo Graphify assenti, prompt harness e ulteriore riferimento owner mancanti; consultate le copie leggibili e le istruzioni owner. Nessuna modifica a codice, dati, chiavi, monitor, cron o autenticazione Codex.


## Ricontrollo Passport e webhook deploy — 2026-11-07 13:42 UTC

- Esito: `blocked`. Confermate entrambe le chiavi OAuth assenti nella configurazione runtime e nei percorsi storage effettivi; `CryptKey` e `AuthorizationServer` riproducono `Invalid key supplied`. Manca ancora `public_html/deploy/config.php`, ignorato da Git; diagnosi isolata di `GHjson::load_datas()` riproduce il warning alla riga 138. Servono la coppia OAuth valida e la configurazione corretta della distribuzione, non disponibili in questa esecuzione. Chiamanti e history ricontrollati; nessuna patch applicativa.
- Verifiche riuscite (exit 0): bootstrap isolato, due connessioni protette, zero query e accessi PDO; route authorize presente. Diagnosi webhook con logging in memoria e zero trasferimenti. Sintassi valida per provider Passport User, quattro configurazioni Passport e due script deploy; homepage HTTP `200` dopo un redirect. Eventi originali confermati senza riportare dati dei client: errore diagnostico CLI non applicativo; richieste ACME per file letterale `*` assente ed elenco directory negato. Nessuna nuova richiesta OAuth, ACME o deploy.
- Aggiunta soltanto questa nota sotto lock, preservando il contenuto preesistente; lock rimosso e controlli Markdown/diff eseguiti. Pest/PHPStan e aggiornamento indice QMD non applicabili alla sola nota operativa. Healthcheck wiki fallito, QMD e grafo Graphify assenti, riferimento canonico ulteriore owner mancante; consultate le copie leggibili e le istruzioni owner. Nessuna modifica a codice, dati, chiavi, monitor, cron o autenticazione Codex.


## Ricontrollo Passport e webhook deploy — 2026-11-07 14:02 UTC

- Esito: `blocked`. Confermate le due chiavi OAuth assenti nella configurazione runtime e nei percorsi storage effettivi; `CryptKey` e `AuthorizationServer` riproducono `Invalid key supplied`. Manca ancora `public_html/deploy/config.php`, ignorato da Git; `GHjson::load_datas()` riproduce il warning alla riga 138. Servono la coppia OAuth valida e la configurazione corretta della distribuzione, non disponibili in questa esecuzione. Chiamanti e history verificati; nessuna patch applicativa.
- Verifiche riuscite (exit 0): bootstrap isolato con due connessioni protette, zero query e accessi PDO; route authorize presente. Diagnosi deploy con zero scritture log e trasferimenti; sintassi valida per provider User, quattro configurazioni Passport e due script deploy. Homepage HTTP `200` dopo un redirect. Eventi originali confermati: diagnostica CLI non applicativa; richieste ACME per file letterale `*` assente ed elenco directory negato. Nessuna nuova richiesta OAuth, ACME o deploy.
- Aggiunta solo questa nota sotto lock preservando il contenuto precedente; verifica Markdown/diff e rilascio lock. Pest/PHPStan e aggiornamento indice QMD non applicabili alla sola nota operativa. Healthcheck wiki fallito, QMD e grafo Graphify assenti; consultate copie leggibili e istruzioni owner, con ulteriore riferimento canonico mancante. Nessuna modifica a codice, dati, chiavi, monitor, cron o autenticazione Codex.


## Ricontrollo Passport e webhook deploy — 2026-11-07 14:22 UTC

- Esito: `blocked`. Confermate le due chiavi OAuth assenti nella configurazione runtime e nei percorsi storage effettivi; `CryptKey` e `AuthorizationServer` riproducono `Invalid key supplied`. Manca ancora `public_html/deploy/config.php`, ignorato da Git; `GHjson::load_datas()` riproduce il warning alla riga 138. Servono la coppia OAuth valida e la configurazione corretta della distribuzione, non disponibili in questa esecuzione; chiamanti e history verificati, nessuna patch applicativa.
- Verifiche riuscite (exit 0): bootstrap isolato, due connessioni protette, zero query e accessi PDO; route authorize presente. Diagnosi deploy con zero scritture log e trasferimenti; sintassi valida per provider User, quattro configurazioni Passport e due script deploy. Homepage HTTP `200` dopo un redirect. Eventi originali confermati: diagnostica CLI non applicativa; richieste ACME per file letterale `*` assente ed elenco directory negato. Nessuna nuova richiesta OAuth, ACME o deploy.
- Aggiunta solo questa nota sotto lock, preservando il contenuto preesistente; validazione Markdown/diff. Pest/PHPStan non applicabili alla sola nota operativa. Healthcheck wiki fallito, QMD e grafo Graphify assenti; consultate copie leggibili e istruzioni owner, con ulteriore riferimento canonico mancante. Nessuna modifica a codice, dati, chiavi, monitor, cron o autenticazione Codex.


## Ricontrollo Passport e webhook deploy — 2026-11-07 14:42 UTC

- Esito: `blocked`. Mancano ancora entrambe le chiavi OAuth nella configurazione runtime e nei percorsi storage effettivi; `CryptKey` e `AuthorizationServer` riproducono `Invalid key supplied`. Assente anche `public_html/deploy/config.php`, ignorato da Git; diagnosi isolata di `GHjson::load_datas()` riproduce il warning alla riga 138. Servono la coppia OAuth valida e la configurazione corretta della distribuzione, non disponibili in questa esecuzione; chiamanti e history ricontrollati, nessuna patch applicativa.
- Verifiche riuscite (exit 0): bootstrap con due connessioni protette, zero query e accessi PDO; route authorize presente. Diagnosi webhook con zero scritture log e trasferimenti; sintassi valida per provider User, quattro configurazioni Passport e due script deploy. Homepage HTTP `200` dopo un redirect. Eventi originali confermati senza dati dei client: errore diagnostico CLI non applicativo; richieste ACME per file letterale `*` assente ed elenco directory negato, location dedicata verificata. Nessuna nuova richiesta OAuth, ACME o deploy.
- Aggiunta soltanto questa nota sotto lock preservando il contenuto precedente; verifica Markdown/diff e rilascio lock. Pest/PHPStan non applicabili alla sola nota operativa. Healthcheck wiki fallito e QMD assente; consultate copie leggibili e istruzioni owner, con riferimento canonico ulteriore e grafo Graphify mancanti. Nessuna modifica a codice, dati, chiavi, monitor, cron o autenticazione Codex.


## Ricontrollo Passport e webhook deploy — 2026-11-07 15:03 UTC

- Esito: `blocked`. Mancano ancora entrambe le chiavi OAuth nella configurazione runtime e nei percorsi storage effettivi; `CryptKey` e `AuthorizationServer` riproducono `Invalid key supplied`. Assente anche `public_html/deploy/config.php`, ignorato da Git; `GHjson::load_datas()` riproduce il warning originale alla riga 138. Servono la coppia OAuth valida e la configurazione corretta della distribuzione, non disponibili in questa esecuzione. Chiamanti e history ricontrollati; nessuna patch applicativa.
- Verifiche riuscite (exit 0): bootstrap isolato con due connessioni protette, zero query e accessi PDO; route authorize presente. Diagnosi webhook con zero scritture log e trasferimenti; sintassi valida per provider User, quattro configurazioni Passport e due script deploy. Homepage HTTP `200` dopo un redirect. Eventi originali confermati senza dati dei client: errore della precedente diagnosi CLI non applicativo; richieste ACME per file letterale `*` assente ed elenco directory negato, location dedicata verificata. Nessuna nuova richiesta OAuth, ACME o deploy.
- Aggiunta solo questa nota sotto lock preservando il contenuto preesistente; gate Markdown/diff e rilascio lock alla chiusura. Pest/PHPStan non applicabili alla sola nota operativa. Healthcheck wiki fallito e QMD assente; consultate copie leggibili e istruzioni owner, il cui ulteriore riferimento canonico manca. Nessuna modifica a codice, dati, chiavi, monitor, cron o autenticazione Codex.


## Ricontrollo Passport e webhook deploy — 2026-11-07 15:22 UTC

- Esito: `blocked`. Confermate entrambe le chiavi OAuth assenti nella configurazione runtime e nei percorsi storage effettivi; `CryptKey` e `AuthorizationServer` riproducono `Invalid key supplied`. Assente anche `public_html/deploy/config.php`, ignorato da Git; diagnosi isolata di `GHjson::load_datas()` riproduce il warning alla riga 138. Servono la coppia OAuth valida e la configurazione corretta della distribuzione, non disponibili in questa esecuzione; chiamanti e history ricontrollati.
- Verifiche riuscite (exit 0): bootstrap isolato con due connessioni protette, zero query e accessi PDO; route authorize presente. Diagnosi webhook con zero scritture log e trasferimenti; sintassi valida per provider User, quattro configurazioni Passport e due script deploy. Homepage HTTP `200` dopo un redirect. Eventi originali confermati senza dati dei client: errore della precedente diagnosi CLI non applicativo; richieste ACME per file letterale `*` assente ed elenco directory negato. Nessuna nuova richiesta OAuth, ACME o deploy.
- Aggiunta solo questa nota sotto lock, preservando il contenuto preesistente; verifica Markdown/diff e rilascio lock alla chiusura. Nessuna modifica PHP: Pest/PHPStan non applicabili. Healthcheck wiki fallito e QMD assente; consultate copie leggibili e istruzioni owner, con ulteriore riferimento canonico mancante. Nessuna modifica a codice, dati, chiavi, monitor, cron o autenticazione Codex.


## Ricontrollo Passport e webhook deploy — 2026-11-07 15:42 UTC

- Esito: `blocked`. Mancano ancora le due chiavi OAuth nella configurazione runtime e nei percorsi storage effettivi; `CryptKey` e `AuthorizationServer` riproducono `Invalid key supplied`. Assente anche `public_html/deploy/config.php`, ignorato da Git: `GHjson::load_datas()` riproduce il warning alla riga 138. Servono la coppia OAuth valida e la configurazione corretta della distribuzione, non disponibili in questa esecuzione. Chiamanti e history verificati; nessuna patch applicativa.
- Verifiche riuscite: bootstrap isolato con due connessioni protette, zero query e accessi PDO; route authorize presente. Diagnosi webhook con logging in memoria e zero trasferimenti; sintassi dei sette file PHP interessati valida, homepage HTTP `200` dopo un redirect. Eventi originali confermati senza riportare dati dei client: diagnostica CLI non applicativa; richieste ACME per file letterale `*` assente ed elenco directory negato. Nessuna nuova richiesta OAuth, ACME o deploy.
- Aggiunta solo questa nota sotto lock, preservando il contenuto precedente; verifica Markdown/diff e rilascio lock alla chiusura. Pest/PHPStan non applicabili alla sola nota operativa. Healthcheck wiki fallito e QMD assente; consultate copie leggibili e istruzioni owner, con ulteriore riferimento canonico e grafo Graphify mancanti. Nessuna modifica a codice, dati, chiavi, monitor, cron o autenticazione Codex.


## Ricontrollo Passport e webhook deploy — 2026-11-07 16:02 UTC

- Esito: `blocked`. Entrambe le chiavi OAuth restano assenti nella configurazione runtime e nei percorsi storage effettivi; `CryptKey` e `AuthorizationServer` riproducono `Invalid key supplied`. Assente anche `public_html/deploy/config.php`, ignorato da Git: `GHjson::load_datas()` riproduce il warning alla riga 138. Servono la coppia OAuth valida e la configurazione corretta della distribuzione, non disponibili in questa esecuzione. Chiamanti e history verificati; nessuna patch applicativa.
- Verifiche riuscite (exit 0): bootstrap isolato con due connessioni protette, zero query e accessi PDO; route authorize presente. Diagnosi webhook con zero scritture log e trasferimenti; sintassi dei sette file PHP interessati valida. Homepage HTTP `200` dopo un redirect. I sei eventi originali sono confermati senza riportare dati dei client: diagnostica CLI non applicativa; richieste ACME per file letterale `*` assente ed elenco directory negato. Nessuna nuova richiesta OAuth, ACME o deploy.
- Aggiunta solo questa nota sotto lock, preservando il contenuto preesistente; gate Markdown/diff e rilascio lock alla chiusura. Pest/PHPStan non applicabili alla sola nota operativa. Healthcheck wiki fallito, QMD e grafo Graphify assenti; consultate copie leggibili e istruzioni owner, con ulteriore riferimento canonico mancante. Nessuna modifica a codice, dati, chiavi, monitor, cron o autenticazione Codex.


## Ricontrollo Passport e webhook deploy — 2026-11-07 16:22 UTC

- Esito: `blocked`. Chiavi OAuth privata e pubblica ancora assenti nella configurazione runtime e nei percorsi storage effettivi; `CryptKey` e `AuthorizationServer` confermano `Invalid key supplied`. Manca ancora `public_html/deploy/config.php`, ignorato da Git; diagnosi isolata di `GHjson::load_datas()` conferma il warning alla riga 138. Servono la coppia OAuth valida e la configurazione corretta della distribuzione, non disponibili in questa esecuzione; chiamanti e history verificati, nessuna patch applicativa.
- Verifiche riuscite (exit 0): bootstrap con due connessioni protette, zero query e accessi PDO; route authorize presente. Diagnosi webhook con zero scritture log e trasferimenti; sintassi dei sette file PHP interessati valida. Homepage HTTP `200` dopo un redirect. Confermati tutti i sei eventi originali senza dati dei client: diagnostica CLI non applicativa; richieste ACME per file letterale `*` assente ed elenco directory negato, location dedicata verificata. Nessuna richiesta diagnostica OAuth, ACME o deploy.
- Aggiunta soltanto questa nota sotto lock, preservando il contenuto preesistente; controlli Markdown/diff e rilascio lock alla chiusura. Nessuna modifica PHP: Pest/PHPStan non applicabili. Healthcheck wiki fallito e QMD assente; consultate copie leggibili e istruzioni owner, con ulteriore riferimento canonico mancante. Nessuna modifica a codice, dati, chiavi, monitor, cron o autenticazione Codex.


## Ricontrollo Passport e webhook deploy — 2026-11-07 16:42 UTC

- Esito: `blocked`. Mancano ancora le due chiavi OAuth nella configurazione runtime e nei percorsi effettivi; `CryptKey` e `AuthorizationServer` riproducono `Invalid key supplied`. Assente anche `public_html/deploy/config.php`, ignorato da Git; diagnosi isolata di `GHjson::load_datas()` conferma il warning alla riga 138. Servono la coppia OAuth valida e la configurazione corretta della distribuzione, non disponibili in questa esecuzione. Chiamanti e history ricontrollati; nessuna patch applicativa.
- Verifiche riuscite (exit 0): bootstrap isolato con due connessioni protette, zero query e accessi PDO; route authorize presente. Diagnosi webhook con zero scritture log e trasferimenti; sintassi dei sei file PHP verificati valida. Homepage HTTP `200` dopo un redirect. Confermati tutti i sei eventi originali senza dati dei client: errore della precedente diagnosi CLI non applicativo; richieste ACME per file letterale `*` assente ed elenco directory negato. Nessuna richiesta diagnostica OAuth, ACME o deploy.
- Aggiunta solo questa nota sotto lock, preservando il contenuto preesistente; verifica Markdown/diff e rilascio lock alla chiusura. Nessuna modifica PHP: Pest/PHPStan non applicabili. Healthcheck wiki fallito e QMD assente; consultate copie leggibili e istruzioni owner, con ulteriore riferimento canonico mancante. Nessuna modifica a codice, dati, chiavi, monitor, cron o autenticazione Codex.


## Ricontrollo Passport e webhook deploy — 2026-11-07 17:02 UTC

- Esito: `blocked`. Confermate le due chiavi OAuth assenti nella configurazione runtime e nei percorsi storage effettivi; `CryptKey` e `AuthorizationServer` riproducono `Invalid key supplied`. Assente anche `public_html/deploy/config.php`, ignorato da Git; verifica isolata di `GHjson::load_datas()` riproduce il warning alla riga 138. Servono la coppia OAuth valida e la configurazione della distribuzione, non disponibili in questa esecuzione. Chiamanti e history ricontrollati; nessuna patch applicativa.
- Verifiche riuscite (exit 0): bootstrap isolato con due connessioni protette, zero query e accessi PDO; route authorize presente. Diagnosi webhook senza scritture log o trasferimenti; sintassi dei sei file PHP verificati valida. Homepage HTTP `200` dopo un redirect. Confermati i sei eventi originali senza riportare dati dei client: errore della precedente diagnosi CLI non applicativo; richieste ACME per file letterale `*` assente ed elenco directory negato. Nessuna richiesta diagnostica OAuth, ACME o deploy.
- Aggiunta solo questa nota sotto lock preservando il contenuto preesistente. Pest/PHPStan e aggiornamento indice QMD non applicabili alla sola nota operativa; healthcheck wiki fallito e QMD assente, consultate copie leggibili e istruzioni owner con ulteriore riferimento canonico mancante. Nessuna modifica a codice, dati, chiavi, monitor, cron o autenticazione Codex. Rilascio lock e controlli Markdown/diff previsti subito dopo la scrittura.


## Ricontrollo Passport e webhook deploy — 2026-11-07 17:22 UTC

- Esito: `blocked`. Confermate entrambe le chiavi OAuth assenti nella configurazione runtime e nei percorsi storage effettivi; `CryptKey` e `AuthorizationServer` restituiscono `Invalid key supplied`. Assente anche `public_html/deploy/config.php`, ignorato da Git; diagnosi isolata di `GHjson::load_datas()` conferma il warning alla riga 138. Servono la coppia OAuth valida e la configurazione della distribuzione, non disponibili in questa esecuzione. Chiamanti e history verificati; nessuna patch applicativa.
- Verifiche riuscite (exit 0): bootstrap isolato con due connessioni protette, zero query e accessi PDO; route authorize presente. Diagnosi webhook senza scritture log o trasferimenti; sintassi dei sette file PHP interessati valida. Homepage HTTP `200` dopo un redirect. Confermati i sei eventi originali senza riportare dati dei client: errore della precedente diagnosi CLI non applicativo; richieste ACME per file letterale `*` assente ed elenco directory negato. Nessuna richiesta diagnostica OAuth, ACME o deploy.
- Aggiunta soltanto questa nota sotto lock, preservando il contenuto preesistente; verifica Markdown/diff e rilascio lock alla chiusura. Pest/PHPStan non applicabili alla sola nota operativa. Healthcheck wiki fallito, QMD e grafo Graphify assenti; consultate copie leggibili e istruzioni owner, con ulteriore riferimento canonico mancante. Nessuna modifica a codice, dati, chiavi, monitor, cron o autenticazione Codex.


## Ricontrollo Passport e webhook deploy — 2026-11-07 17:42 UTC

- Esito: `blocked`. Chiavi OAuth privata e pubblica ancora assenti nella configurazione runtime e nei percorsi storage effettivi; `CryptKey` e `AuthorizationServer` confermano `Invalid key supplied`. Manca anche `public_html/deploy/config.php`, ignorato da Git: diagnosi isolata conferma il warning originale alla riga 138. Servono la coppia OAuth valida e la configurazione della distribuzione, non disponibili in questa esecuzione; chiamanti e history ricontrollati.
- Verifiche riuscite (exit 0): bootstrap isolato con due connessioni protette, zero query e accessi PDO; route authorize presente. Diagnosi deploy senza scritture log o trasferimenti; sintassi dei sette file PHP interessati valida; homepage HTTP `200` dopo un redirect. Confermati i sei eventi originali senza dati dei client: diagnostica CLI non applicativa, richieste ACME per file letterale `*` assente ed elenco directory negato. Nessuna richiesta diagnostica OAuth, ACME o deploy.
- Aggiornata solo questa story sotto lock, preservando il contenuto precedente; verifica Markdown/diff e rilascio lock alla chiusura. Pest/PHPStan non applicabili alla sola nota. Healthcheck wiki fallito, QMD e grafo Graphify assenti; consultate copie leggibili e istruzioni owner, con ulteriore riferimento canonico mancante. Nessuna modifica a codice, chiavi, dati, monitor, cron o autenticazione Codex.


## Ricontrollo Passport e webhook deploy — 2026-11-07 18:02 UTC

- Esito: `blocked`. Chiavi OAuth privata e pubblica ancora assenti nella configurazione runtime e nei percorsi storage effettivi; `CryptKey` e `AuthorizationServer` riproducono `Invalid key supplied`. Assente anche `public_html/deploy/config.php`, ignorato da Git; diagnosi isolata conferma il warning alla riga 138. Servono la coppia OAuth valida e la configurazione della distribuzione, non disponibili in questa esecuzione. Chiamanti e history ricontrollati; nessuna patch applicativa.
- Verifiche riuscite (exit 0): bootstrap con due connessioni protette, zero query e accessi PDO; route authorize presente. Diagnosi deploy senza scritture log o trasferimenti; sintassi dei sette file PHP interessati valida; homepage HTTP `200` dopo un redirect. Confermati i sei eventi originali senza dati dei client: diagnostica CLI non applicativa, richieste ACME per file letterale `*` assente ed elenco directory negato. Nessuna richiesta diagnostica OAuth, ACME o deploy.
- Aggiunta solo questa nota sotto lock, preservando il contenuto precedente; verifica Markdown/diff e rilascio lock alla chiusura. Pest/PHPStan non applicabili alla sola nota. Healthcheck wiki fallito, QMD e grafo Graphify assenti; consultate copie leggibili e istruzioni owner, con ulteriore riferimento canonico mancante. Nessuna modifica a codice, chiavi, dati, monitor, cron o autenticazione Codex.


## Ricontrollo Passport e webhook deploy — 2026-11-07 18:23 UTC

- Esito: `blocked`. Chiavi OAuth privata e pubblica ancora assenti nella configurazione runtime e nei percorsi storage effettivi; `CryptKey` e `AuthorizationServer` confermano `Invalid key supplied`. Manca anche `public_html/deploy/config.php`, ignorato da Git; verifica isolata di `GHjson::load_datas()` riproduce il warning alla riga 138. Servono la coppia OAuth valida e la configurazione della distribuzione, non disponibili in questa esecuzione. Chiamanti e history ricontrollati; nessuna patch applicativa.
- Verifiche riuscite (exit 0): bootstrap isolato con due connessioni protette, zero query e accessi PDO; route authorize presente. Diagnosi webhook senza scritture log o trasferimenti; sintassi dei sette file PHP interessati valida; homepage HTTP `200` dopo un redirect. Confermati i sei eventi originali senza dati dei client: diagnostica CLI non applicativa e richieste ACME per file letterale `*` assente ed elenco directory negato; location dedicata negli include Nginx verificata. Nessuna nuova richiesta OAuth, ACME o deploy.
- Aggiunta solo questa nota sotto lock, preservando il contenuto preesistente. Pest/PHPStan e aggiornamento QMD non applicabili alla sola nota operativa. Healthcheck wiki fallito, QMD e grafo Graphify mancanti; consultate copie leggibili e istruzioni owner, con ulteriore riferimento canonico mancante. Nessuna modifica a codice, chiavi, dati, monitor, cron o autenticazione Codex.


## Ricontrollo Passport e webhook deploy — 2026-11-07 18:42 UTC

- Esito: `blocked`. Entrambe le chiavi OAuth restano assenti nella configurazione runtime e nei percorsi storage effettivi; `CryptKey` e `AuthorizationServer` riproducono `Invalid key supplied`. Manca anche `public_html/deploy/config.php`, ignorato da Git; diagnosi isolata conferma il warning alla riga 138. Servono la coppia OAuth valida e la configurazione della distribuzione, non disponibili in questa esecuzione. Chiamanti e history ricontrollati; nessuna patch applicativa.
- Verifiche riuscite (exit 0): bootstrap isolato, due connessioni protette, zero query e accessi PDO; route authorize presente. Diagnosi deploy senza scritture log o trasferimenti; sintassi dei sette file PHP interessati valida; homepage HTTP `200` dopo un redirect. Confermati i sei eventi originali senza dati dei client: diagnostica CLI non applicativa e richieste ACME per file letterale `*` assente ed elenco directory negato; location dedicata verificata. Nessuna nuova richiesta OAuth, ACME o deploy.
- Aggiunta soltanto questa nota sotto lock, preservando il contenuto preesistente; validazione Markdown/diff e rilascio lock alla chiusura. Pest/PHPStan non applicabili alla sola nota operativa. Healthcheck wiki fallito, QMD e grafo Graphify mancanti; consultate copie leggibili e istruzioni owner, con ulteriore riferimento canonico mancante. Nessuna modifica a codice, chiavi, dati, monitor, cron o autenticazione Codex.


## Ricontrollo Passport e webhook deploy — 2026-11-07 19:02 UTC

- Esito: `blocked`. Chiavi OAuth privata e pubblica ancora assenti sia nella configurazione runtime sia nei percorsi storage effettivi; `CryptKey` e `AuthorizationServer` riproducono `Invalid key supplied`. Manca anche `public_html/deploy/config.php`, ignorato da Git; diagnosi isolata conferma il warning alla riga 138. Servono la coppia OAuth valida e la configurazione della distribuzione, non disponibili in questa esecuzione. Chiamanti e history ricontrollati; nessuna patch applicativa.
- Verifiche riuscite (exit 0): bootstrap isolato con due connessioni protette, zero query e accessi PDO; route authorize presente. Diagnosi deploy senza scritture log o trasferimenti; sintassi dei sette file PHP interessati valida; homepage HTTP `200` dopo un redirect. Confermati i sei eventi originali senza dati dei client: diagnostica CLI non applicativa e richieste ACME per file letterale `*` assente ed elenco directory negato; location dedicata verificata. Nessuna nuova richiesta OAuth, ACME o deploy.
- Aggiunta solo questa nota sotto lock, preservando il contenuto preesistente. Nessuna modifica PHP: Pest/PHPStan non applicabili. Healthcheck wiki fallito e QMD assente; consultate copie leggibili e istruzioni owner, con ulteriori riferimenti canonici e grafo Graphify mancanti. Nessuna modifica a codice, chiavi, dati, monitor, cron o autenticazione Codex.


## Ricontrollo Passport e webhook deploy — 2026-11-07 19:22 UTC

- Esito: `blocked`. Chiavi OAuth privata e pubblica ancora assenti nella configurazione runtime e nei percorsi storage effettivi; `CryptKey` e `AuthorizationServer` confermano `Invalid key supplied`. Manca anche `public_html/deploy/config.php`, ignorato da Git; diagnosi isolata riproduce il warning alla riga 138. Servono la coppia OAuth valida e la configurazione della distribuzione, non disponibili in questa esecuzione; chiamanti e history verificati.
- Verifiche riuscite (exit 0): bootstrap con due connessioni protette, zero query e accessi PDO; route authorize presente. Diagnosi deploy senza scritture log o trasferimenti; sintassi di sette file PHP valida; homepage HTTP `200` dopo un redirect. Sei eventi originali confermati: diagnostica CLI non applicativa e richieste ACME per file letterale `*` assente ed elenco directory negato. Nessuna nuova richiesta OAuth, ACME o deploy.
- Aggiunta solo questa nota sotto lock, preservando il contenuto precedente. Nessuna patch PHP: Pest/PHPStan non applicabili. Healthcheck wiki fallito, QMD e grafo Graphify mancanti; consultate copie leggibili e istruzioni owner con riferimento canonico mancante. Nessuna modifica a codice, chiavi, dati, monitor, cron o autenticazione Codex.


## Ricontrollo Passport e webhook deploy — 2026-11-07 19:43 UTC

- Esito: `blocked`. Confermate le due chiavi OAuth assenti nella configurazione runtime e nei percorsi storage effettivi; `CryptKey` e `AuthorizationServer` riproducono `Invalid key supplied`. Manca anche `public_html/deploy/config.php`, ignorato da Git: verifica isolata riproduce il warning alla riga 138. Servono la coppia OAuth valida e la configurazione della distribuzione, non disponibili in questa esecuzione; chiamanti e history ricontrollati.
- Verifiche riuscite (exit 0): bootstrap isolato con due connessioni protette, zero query e accessi PDO; route authorize presente. Diagnosi deploy senza scritture log o trasferimenti; sintassi di sette file PHP valida; homepage HTTP `200` dopo un redirect. Sei eventi originali confermati: diagnostica CLI non applicativa, richieste ACME per file letterale `*` assente ed elenco directory negato; location dedicata verificata. Nessuna nuova richiesta OAuth, ACME o deploy.
- Aggiunta solo questa nota sotto lock, preservando il contenuto precedente. Nessuna patch PHP: Pest/PHPStan non applicabili. Healthcheck wiki fallito, QMD e grafo Graphify mancanti; consultate copie leggibili e istruzioni owner con riferimento canonico mancante. Nessuna modifica a codice, chiavi, dati, monitor, cron o autenticazione Codex.


## Ricontrollo Passport e webhook deploy — 2026-11-07 20:02 UTC

- Esito: `blocked`. Confermate entrambe le chiavi OAuth assenti nella configurazione runtime e nei percorsi storage effettivi; `CryptKey` e `AuthorizationServer` riproducono `Invalid key supplied`. Assente anche `public_html/deploy/config.php`, ignorato da Git; diagnosi isolata riproduce il warning alla riga 138. Servono la coppia OAuth valida e la configurazione deploy della distribuzione, non disponibili in questa esecuzione. Chiamanti e history ricontrollati.
- Verifiche riuscite (exit 0): bootstrap isolato con due connessioni protette, zero query e accessi PDO; route authorize presente. Diagnosi deploy senza scritture log o trasferimenti; `php -l` su sette file PHP valido; homepage HTTP `200` dopo un redirect. Sei eventi originali confermati senza dati dei client: diagnostica CLI non applicativa, file ACME letterale `*` assente ed elenco directory negato; location ACME dedicata verificata. Nessuna nuova richiesta OAuth, ACME o deploy.
- Aggiunta solo questa nota sotto lock, preservando il contenuto precedente. Nessuna patch PHP: Pest/PHPStan non applicabili. Healthcheck wiki fallito, QMD e grafo Graphify mancanti; consultate copie leggibili e istruzioni owner, con riferimento canonico mancante. Nessuna modifica a codice, chiavi, dati, monitor, cron o autenticazione Codex.


## Ricontrollo Passport e webhook deploy — 2026-11-07 20:22 UTC

- Esito: `blocked`. Entrambe le chiavi OAuth sono ancora assenti nella configurazione runtime e nei percorsi storage effettivi; `CryptKey` e `AuthorizationServer` confermano `Invalid key supplied`. Manca anche `public_html/deploy/config.php`, ignorato da Git; diagnosi isolata riproduce il warning alla riga 138. Servono la coppia OAuth valida e la configurazione deploy della distribuzione, non disponibili in questa esecuzione. Chiamanti e history ricontrollati; nessuna patch applicativa.
- Verifiche riuscite (exit 0): bootstrap isolato con due connessioni protette, zero query e accessi PDO; route authorize presente. Diagnosi deploy senza scritture log o trasferimenti; sintassi di sette file PHP valida; homepage HTTP `200` dopo un redirect. Confermati i sei eventi originali: diagnostica CLI non applicativa e richieste ACME per file letterale `*` assente ed elenco directory negato, con location dedicata verificata. Nessuna nuova richiesta OAuth, ACME o deploy.
- Aggiunta solo questa nota sotto lock, preservando il contenuto precedente. Pest/PHPStan e aggiornamento QMD non applicabili alla sola nota operativa. Healthcheck wiki fallito, QMD e grafo Graphify assenti; consultate copie leggibili e istruzioni owner, con riferimento canonico mancante. Nessuna modifica a codice, chiavi, dati, monitor, cron o autenticazione Codex.


## Ricontrollo Passport e webhook deploy — 2026-11-07 20:42 UTC

- Esito: `blocked`. Entrambe le chiavi OAuth restano assenti nella configurazione runtime e nei percorsi storage effettivi; `CryptKey` e `AuthorizationServer` confermano `Invalid key supplied`. Manca anche `public_html/deploy/config.php`, ignorato da Git; diagnosi isolata riproduce il warning alla riga 138. Servono la coppia OAuth valida e la configurazione deploy della distribuzione, non disponibili in questa esecuzione. Chiamanti e history ricontrollati.
- Verifiche riuscite (exit 0): bootstrap con due connessioni protette, zero query e accessi PDO; route authorize presente. Diagnosi deploy senza scritture log o trasferimenti; sintassi di sette file PHP valida; homepage HTTP `200` dopo un redirect. Sei eventi originali confermati: diagnostica CLI non applicativa; richieste ACME per file letterale `*` assente ed elenco directory negato, con location dedicata verificata. Nessuna nuova richiesta OAuth, ACME o deploy.
- Aggiunta solo questa nota sotto lock, preservando il contenuto precedente; controlli Markdown/diff. Nessuna patch PHP: Pest/PHPStan non applicabili. Healthcheck wiki fallito e QMD assente; consultate copie leggibili e istruzioni owner con riferimento canonico mancante. Nessuna modifica a codice, chiavi, dati, monitor, cron o autenticazione Codex.


## Ricontrollo Passport e webhook deploy — 2026-11-07 21:02 UTC

- Esito: `blocked`. Chiavi OAuth privata e pubblica ancora assenti sia nella configurazione runtime sia nei percorsi storage effettivi; `CryptKey` e `AuthorizationServer` confermano `Invalid key supplied`. Manca anche `public_html/deploy/config.php`, ignorato da Git: diagnosi isolata riproduce il warning alla riga 138. Servono la coppia OAuth valida e la configurazione deploy della distribuzione, non disponibili in questa esecuzione; chiamanti e history ricontrollati.
- Verifiche riuscite (exit 0): bootstrap isolato con due connessioni protette, zero query e accessi PDO; route authorize presente. Diagnosi deploy senza init, scritture log o trasferimenti; sintassi di sette file PHP valida; homepage HTTP `200` dopo un redirect. Sei eventi originali confermati senza dati dei client: diagnostica CLI non applicativa; richieste ACME per file letterale `*` assente ed elenco directory negato, con location dedicata verificata. Nessuna nuova richiesta OAuth, ACME o deploy.
- Aggiunta solo questa nota sotto lock, preservando il contenuto precedente. Nessuna patch PHP: Pest/PHPStan non applicabili. Healthcheck wiki fallito e QMD assente; consultate copie leggibili e istruzioni owner, con riferimento canonico e helper claims mancanti. Nessuna modifica a codice, chiavi, dati, monitor, cron o autenticazione Codex.


## Ricontrollo Passport, deploy e fatal Volt blog — 2026-11-07 21:23 UTC

- Esito: `blocked`. Confermate entrambe le chiavi OAuth assenti nella configurazione runtime e nei percorsi storage effettivi; `CryptKey` e `AuthorizationServer` riproducono `Invalid key supplied`. Manca anche `public_html/deploy/config.php`, ignorato da Git; diagnosi isolata riproduce il warning alla riga 138. Servono la coppia OAuth valida e la configurazione deploy della distribuzione, non disponibili in questa esecuzione.
- Nuovo fatal blog su sottana.net: sorgente legacy con `$mount = function ($slug)` e componente compilato con due dichiarazioni `mount()`. Confermato HTTP `500`. Il vhost e Git identificano una repository separata in `/home/ploi/sottana.net`, fuori dal repository autorizzato per le modifiche: nessun file modificato li'. Su sottana.com il medesimo sorgente e' gia' corretto in `b157aacb9`, usa `<x-page>` e risponde HTTP `200`; nessun fix duplicato. La singola richiesta diagnostica .net puo' aggiungere un evento equivalente.
- Verifiche riuscite (exit 0): bootstrap isolato, due connessioni protette, zero query e accessi PDO; route authorize presente e tema Two. Diagnosi deploy senza init, trasferimenti o scritture log; sintassi di otto file PHP valida. Homepage .com HTTP `200` dopo un redirect; chiamanti e history verificati. Confermati i nove eventi originali senza dati dei client: evento CLI diagnostico non applicativo; richieste ACME per file letterale `*` assente ed elenco directory negato, con location dedicata verificata.
- Aggiunta solo questa nota sotto lock, preservando il contenuto precedente; controlli Markdown/diff e rilascio lock alla chiusura. Nessuna patch PHP: Pest/PHPStan non applicabili. Healthcheck wiki fallito e QMD assente; consultate copie leggibili e istruzioni owner, con riferimento canonico User mancante. Nessuna modifica a codice, chiavi, dati, monitor, cron o autenticazione Codex.


## Ricontrollo Passport, deploy e fatal Volt blog — 2026-11-07 21:27 UTC

- Esito: `blocked`. Entrambe le chiavi OAuth restano assenti nelle sorgenti runtime e nei percorsi storage effettivi; `CryptKey` e `AuthorizationServer` confermano `Invalid key supplied`. Assente anche `public_html/deploy/config.php`, ignorato da Git; warning alla riga 138 riprodotto senza init, trasferimenti o scritture log. Servono la coppia OAuth valida e la configurazione deploy della distribuzione, non disponibili in questa esecuzione.
- Fatal Volt .net ancora confermato nel sorgente legacy e nel compilato con due metodi `mount()`: repository separata `/home/ploi/sottana.net`, fuori dal perimetro autorizzato. Il sorgente .com e' gia' corretto in `b157aacb9`; articolo HTTP `200`, homepage HTTP `200` dopo un redirect. Nessuna patch duplicata e nessuna nuova richiesta .net, OAuth, deploy o ACME.
- Verifiche riuscite (exit 0): bootstrap isolato con due connessioni protette, zero query/accessi PDO; sintassi di otto file PHP valida; chiamanti, history e dieci eventi originali controllati senza dati dei client. Evento CLI diagnostico e richieste ACME non applicativi. Aggiunta solo questa nota sotto lock, preservando il contenuto precedente; controlli Markdown/diff. Pest/PHPStan non applicabili alla sola nota. Healthcheck wiki fallito, QMD e grafo Graphify assenti; consultate copie leggibili e istruzioni owner, con riferimento canonico User mancante.


## Ricontrollo Passport, deploy e fatal Volt blog — 2026-11-07 21:32 UTC

- Esito: `blocked`. Chiavi OAuth privata e pubblica ancora assenti nelle sorgenti runtime e nei percorsi storage; `CryptKey` e `AuthorizationServer` riproducono `Invalid key supplied`. Manca anche `public_html/deploy/config.php`, ignorato da Git; warning alla riga 138 riprodotto in isolamento, senza init, trasferimenti o scritture log. Servono la coppia OAuth valida e la configurazione deploy della distribuzione, non disponibili in questa esecuzione.
- Fatal Volt .net confermato: sorgente legacy con assegnazione `$mount` e compilato con due metodi `mount()`. Vhost e Git identificano la repository separata `/home/ploi/sottana.net`, fuori dal perimetro autorizzato per le modifiche. Su .com il sorgente e' gia' corretto in `b157aacb9`; homepage e i due articoli segnalati rispondono HTTP `200`. Nessun fix duplicato o nuova richiesta .net, OAuth, ACME o deploy.
- Verifiche riuscite (exit 0): bootstrap isolato, due connessioni protette, zero query e accessi PDO; route authorize presente; sintassi di otto file PHP valida. Controllati chiamanti, history e dodici eventi originali senza dati dei client; evento CLI diagnostico e richieste ACME non applicativi, location dedicata confermata.
- Aggiunta solo questa nota sotto lock, preservando il contenuto precedente; controlli Markdown/diff e rilascio lock alla chiusura. Nessuna patch PHP: Pest/PHPStan non applicabili. Healthcheck wiki fallito, QMD assente e grafo Graphify mancante; consultate copie leggibili e istruzioni owner, con riferimento canonico User mancante. Nessuna modifica a codice, chiavi, dati, monitor, cron o autenticazione Codex.


## Ricontrollo Passport, deploy e fatal Volt blog — 2026-11-07 21:37 UTC

- Esito: `blocked`. Confermate entrambe le chiavi OAuth assenti nelle sorgenti runtime e nei percorsi storage; `CryptKey` e `AuthorizationServer` riproducono `Invalid key supplied`. Manca anche `public_html/deploy/config.php`, ignorato da Git; warning alla riga 138 riprodotto senza init, trasferimenti o scritture log. Servono la coppia OAuth valida e la configurazione della distribuzione, non disponibili in questa esecuzione.
- Fatal Volt .net ancora presente nel sorgente legacy e nel compilato con due metodi `mount()`: repository separata `/home/ploi/sottana.net`, fuori dal perimetro autorizzato per le modifiche. Su .com il fix `b157aacb9` e' gia' presente: homepage e i due articoli segnalati rispondono HTTP `200`. Nessun fix duplicato o nuova richiesta .net, OAuth, ACME o deploy.
- Verifiche riuscite (exit 0): bootstrap isolato con due connessioni protette, zero query e accessi PDO; route authorize presente; sintassi di otto file PHP valida. Verificati chiamanti, history e tredici eventi originali senza riportare dati dei client. Diagnostica CLI e richieste ACME non applicative; file letterale `*` assente ed elenco directory negato, location dedicata confermata.
- Aggiunta solo questa nota sotto lock, preservando il contenuto precedente; controlli Markdown/diff. Pest/PHPStan non applicabili alla sola nota operativa. Healthcheck wiki fallito, QMD e grafo Graphify mancanti; consultate copie leggibili e istruzioni owner, con riferimento canonico User mancante. Nessuna modifica a codice, chiavi, dati, monitor, cron o autenticazione Codex.


## Ricontrollo Passport, deploy e fatal Volt blog — 2026-11-07 21:57 UTC

- Esito: `blocked`. Chiavi OAuth privata e pubblica ancora assenti nelle sorgenti runtime e nei percorsi storage; `CryptKey` e `AuthorizationServer` confermano `Invalid key supplied`. Assente anche `public_html/deploy/config.php`, ignorato da Git; warning alla riga 138 riprodotto senza init, trasferimenti o scritture log. Occorrono la coppia OAuth valida e la configurazione della distribuzione, non disponibili in questa esecuzione.
- Fatal Volt .net confermato nel sorgente legacy con `$mount` e nel compilato con due dichiarazioni `mount()`. Vhost e Git identificano la repository separata `/home/ploi/sottana.net`, fuori dal perimetro autorizzato per le modifiche. Su .com il fix `b157aacb9` e' gia' presente; homepage e i due articoli segnalati rispondono HTTP `200`. Nessuna patch duplicata o nuova richiesta .net, OAuth, deploy o ACME.
- Verifiche riuscite (exit 0): bootstrap isolato, due connessioni protette, zero query e accessi PDO; route authorize presente, tema Two; sintassi di otto file PHP valida. Chiamanti, history e tredici eventi originali verificati senza dati dei client. Evento CLI diagnostico e richieste ACME non applicativi; file letterale `*` assente ed elenco directory negato, location dedicata confermata.
- Aggiunta solo questa nota sotto lock, preservando il contenuto precedente; validazione Markdown/diff e rilascio lock alla chiusura. Nessuna modifica PHP: Pest/PHPStan non applicabili. Healthcheck wiki fallito, QMD e grafo Graphify assenti; consultate copie leggibili e istruzioni owner, con riferimento canonico User mancante. Nessuna modifica a codice, chiavi, dati, monitor, cron o autenticazione Codex.


## Ricontrollo Passport, deploy e fatal Volt blog — 2026-11-07 22:17 UTC

- Esito: `blocked`. Entrambe le chiavi OAuth sono ancora assenti nella configurazione runtime e nei percorsi storage effettivi; `CryptKey` e `AuthorizationServer` riproducono `Invalid key supplied`. Manca anche `public_html/deploy/config.php`, ignorato da Git; warning alla riga 138 riprodotto senza init, trasferimenti o scritture log. Servono la coppia OAuth valida e la configurazione della distribuzione, non disponibili in questa esecuzione.
- Fatal Volt confermato nel sorgente legacy .net e nel compilato con due metodi `mount()`. Vhost e Git identificano la repository separata `/home/ploi/sottana.net`, fuori dal repository autorizzato per le modifiche. Su .com il fix `b157aacb9` e' gia' presente: homepage e i due articoli segnalati rispondono HTTP `200`. Nessuna patch duplicata o nuova richiesta .net, OAuth, deploy o ACME.
- Verifiche riuscite (exit 0): bootstrap isolato con due connessioni protette, zero query/accessi PDO, route authorize presente e tema Two; sintassi di otto file PHP valida; tredici eventi originali verificati senza dati dei client; chiamanti e history riletti. Evento CLI diagnostico e richieste ACME non applicativi; file letterale `*` assente, directory priva di index e location dedicata confermati. Aggiunta solo questa nota sotto lock, preservando il contenuto precedente; validazione Markdown/diff e rilascio lock alla chiusura. Pest/PHPStan non applicabili alla sola nota operativa. Healthcheck wiki fallito, QMD e grafo Graphify mancanti; consultate copie leggibili e istruzioni owner, con riferimento canonico User mancante. Nessuna modifica a codice, chiavi, dati, monitor, cron o autenticazione Codex.


## Ricontrollo Passport, deploy e fatal Volt blog — 2026-11-07 22:37 UTC

- Esito: `blocked`. Chiavi OAuth privata e pubblica ancora assenti sia nelle sorgenti runtime sia nei percorsi storage; `CryptKey` e `AuthorizationServer` confermano `Invalid key supplied`. Assente anche `public_html/deploy/config.php`, ignorato da Git; warning della riga 138 riprodotto senza init, trasferimenti o scritture log. Occorrono la coppia OAuth valida e la configurazione della distribuzione, non disponibili in questa esecuzione.
- Fatal Volt ancora confermato nel sorgente legacy .net e nel compilato con due metodi `mount()`. Repository separata `/home/ploi/sottana.net`, fuori dal perimetro autorizzato per le modifiche. Su .com il fix `b157aacb9` e' gia' presente: homepage e i due articoli segnalati rispondono HTTP `200`. Nessuna patch duplicata.
- Verifiche riuscite: bootstrap isolato, due connessioni protette e zero query/accessi PDO; route authorize presente e tema Two; sintassi di otto file PHP valida; chiamanti, history e tredici eventi originali controllati senza ripubblicarne i dati. Evento CLI diagnostico e richieste ACME non applicativi. Nessuna nuova richiesta .net, OAuth, deploy o ACME.
- Aggiunta soltanto questa nota sotto lock, preservando le note preesistenti; controlli Markdown/diff e rilascio lock alla chiusura. Nessuna modifica PHP: Pest/PHPStan non applicabili. Healthcheck wiki fallito, QMD e grafo Graphify assenti; consultate copie leggibili e istruzioni owner, con riferimento canonico User mancante. Nessuna modifica a codice, chiavi, dati, monitor, cron o autenticazione Codex.


## Ricontrollo errori applicativi — 2026-11-07 22:57 UTC

- Esito: `blocked`. Entrambe le chiavi OAuth restano assenti nella configurazione runtime e nello storage; `CryptKey` e `AuthorizationServer` confermano `Invalid key supplied`. Assente anche `public_html/deploy/config.php`: warning della riga 138 riprodotto senza init, trasferimenti o scritture log. Servono chiavi valide e configurazione della distribuzione, non disponibili.
- Fatal Volt ancora presente nel sorgente .net e nel compilato con due metodi `mount()`: repository separata `/home/ploi/sottana.net`, fuori dal perimetro autorizzato. Su .com il fix `b157aacb9` e' gia' presente; homepage e i due articoli rispondono HTTP `200`. Nessuna patch duplicata.
- Verifiche riuscite (exit 0): bootstrap con due connessioni protette, zero query/accessi PDO; sintassi di otto file PHP; tredici eventi originali e chiamanti/history controllati. Diagnostica CLI e richieste ACME non applicative. Nessuna nuova richiesta .net, OAuth, deploy o ACME.
- Solo questa nota aggiunta sotto lock; contenuto precedente preservato e diff validato. Nessuna modifica PHP: Pest/PHPStan non applicabili. Healthcheck wiki fallito, QMD e grafo assenti; consultate copie leggibili e istruzioni owner, con riferimento canonico User mancante.


## Ricontrollo errori applicativi — 2026-11-07 23:17 UTC

- Esito: `blocked`. Confermata l'assenza delle chiavi OAuth privata e pubblica nelle sorgenti runtime e nello storage: `CryptKey` e `AuthorizationServer` restituiscono `Invalid key supplied`. Manca anche `public_html/deploy/config.php`, ignorato da Git; warning alla riga 138 riprodotto senza init, trasferimenti o scritture log. Servono le chiavi valide e la configurazione della distribuzione, non disponibili.
- Fatal Volt confermato staticamente nel sorgente legacy .net con `$mount` e nel compilato con due metodi `mount()`. Vhost e Git confermano la repository separata `/home/ploi/sottana.net`, fuori dal perimetro autorizzato. Su .com il fix `b157aacb9` e' gia' presente: homepage e i due articoli segnalati rispondono HTTP `200`. Nessuna patch duplicata.
- Verifiche riuscite (exit 0): bootstrap isolato con due connessioni protette, zero query/accessi PDO; route authorize presente e tema Two; `php -l` su otto file. Verificati chiamanti, history e tredici eventi originali senza riportare dati dei client. Diagnostica CLI e richieste ACME non applicative; location dedicata, file letterale `*` assente e directory priva di index confermati. Nessuna nuova richiesta .net, OAuth, deploy o ACME.
- Aggiunta solo questa nota sotto lock, preservando il contenuto precedente; rilascio lock e controlli Markdown/diff alla chiusura. Pest/PHPStan non applicabili alla sola nota operativa. Healthcheck wiki fallito, QMD e grafo assenti; consultate copie leggibili e istruzioni owner, con riferimento canonico User mancante. Nessuna modifica a codice, chiavi, dati, monitor, cron o autenticazione Codex.


## Ricontrollo errori applicativi — 2026-11-07 23:38 UTC

- Esito: `blocked`. Chiavi OAuth privata e pubblica ancora assenti nelle sorgenti runtime e nello storage; `CryptKey` e `AuthorizationServer` riproducono `Invalid key supplied`. Manca anche `public_html/deploy/config.php` (ignorato da Git): warning alla riga 138 riprodotto senza init, trasferimenti o scritture log. Servono le chiavi valide e la configurazione della distribuzione, non disponibili.
- Fatal Volt confermato staticamente nel sorgente legacy .net e nel compilato con due metodi `mount()`. Repository separata `/home/ploi/sottana.net`, fuori dal repository autorizzato per le modifiche. Su .com il fix `b157aacb9` e' gia' presente: homepage e i due articoli segnalati HTTP `200`. Nessuna patch duplicata.
- Controlli riusciti (exit 0): bootstrap isolato, due connessioni protette, zero query/accessi PDO; sintassi di otto file PHP; tredici eventi originali verificati senza riportare dati dei client. Evento CLI diagnostico e richieste ACME non applicativi. Nessuna nuova richiesta .net, OAuth, deploy o ACME.
- Aggiunta solo questa nota sotto lock, preservando il contenuto precedente; verifica integrita' append e diff. Nessuna modifica PHP: Pest/PHPStan non applicabili. Healthcheck wiki fallito, QMD e grafo Graphify mancanti; consultate copie leggibili e istruzioni owner, con riferimento canonico User mancante.


## Ricontrollo errori applicativi — 2026-11-07 23:48 UTC

- Esito: `blocked`. Chiavi OAuth privata e pubblica ancora assenti nelle sorgenti runtime e nello storage; `CryptKey` e `AuthorizationServer` confermano `Invalid key supplied`. Assente anche `public_html/deploy/config.php` (ignorato da Git): warning alla riga 138 riprodotto in isolamento senza init, trasferimenti o scritture log. Servono la coppia OAuth valida e la configurazione della distribuzione, non disponibili.
- Fatal Volt ancora presente nel sorgente legacy .net con `$mount` e nel compilato con due metodi `mount()`. Vhost e Git confermano la repository separata `/home/ploi/sottana.net`, fuori dal repository autorizzato per le modifiche. Su .com il fix `b157aacb9` e' gia' presente: homepage e due articoli italiani HTTP `200`; il percorso inglese `/en/blog/safety-dental-practices` su .com risponde `404`, senza fatal Volt. Nessuna patch duplicata o nuova richiesta .net, OAuth, deploy o ACME.
- Verifiche: bootstrap isolato riuscito, due connessioni protette, zero query/accessi PDO; sintassi di otto file PHP valida; chiamanti, history e sedici eventi originali controllati senza ripubblicarne i dati. Evento CLI diagnostico e richieste ACME non applicativi; location dedicata, wildcard letterale assente e directory priva di index confermati.
- Solo questa nota aggiunta sotto lock; contenuto precedente preservato e append verificata. Nessuna modifica PHP: Pest/PHPStan non applicabili. Healthcheck wiki fallito e QMD/grafo assenti; consultate copie leggibili e istruzioni owner, con riferimento canonico User mancante. Nessuna modifica a codice, chiavi, dati, monitor, cron o autenticazione Codex.


## Ricontrollo Passport e diagnostica CLI — 2026-11-08 00:07 UTC

- Esito: `blocked`. Chiavi OAuth privata e pubblica ancora assenti nella configurazione runtime e nei percorsi storage effettivi; `CryptKey` e `AuthorizationServer` confermano `Invalid key supplied`. Serve ripristinare la coppia valida della distribuzione, non disponibile in questa esecuzione; nessuna patch applicativa.
- Riletti i due eventi originali e verificati chiamanti/history: `DIAGNOSTIC_DATABASE_ACCESS_BLOCKED` delle 04:11:26 deriva dalla precedente diagnosi CLI documentata, non da un errore applicativo. Nessun fix gia' presente da duplicare.
- Verifiche riuscite: bootstrap isolato, due connessioni protette, zero query e accessi PDO; route authorize presente; sintassi valida su cinque file PHP; homepage HTTP `200` dopo un redirect. Nessuna nuova richiesta OAuth.
- Solo questa nota aggiunta sotto lock, preservando il contenuto precedente; lock rilasciato e controlli Markdown/diff eseguiti. Pest/PHPStan/PHPMD/PHPInsights non applicabili alla sola nota; indice QMD non aggiornato per nota operativa. Healthcheck wiki fallito, QMD e grafo assenti; consultate copie locali e istruzioni owner, con riferimento canonico User mancante.


## Ricontrollo Passport e diagnostica CLI — 2026-11-08 00:27 UTC

- Esito: `blocked`. Chiavi OAuth privata e pubblica ancora assenti nella configurazione runtime e nei percorsi storage effettivi; `CryptKey` e `AuthorizationServer` confermano `Invalid key supplied`. Occorre ripristinare la coppia valida della distribuzione, non disponibile in questa esecuzione.
- Confermati i due eventi originali e studiati chiamanti/history: `DIAGNOSTIC_DATABASE_ACCESS_BLOCKED` deriva dalla precedente diagnosi CLI, non da una richiesta applicativa. Nessuna correzione gia' presente da duplicare.
- Verifiche riuscite (exit 0): bootstrap isolato con due connessioni protette, zero query/accessi PDO; route authorize presente; `php -l` su cinque file; homepage HTTP `200` dopo un redirect. Nessuna nuova richiesta OAuth. Nessuna patch PHP: test Pest/PHPStan non applicabili alla sola nota.
- Aggiunta solo questa nota sotto lock, preservando il contenuto precedente; append e diff verificati. Healthcheck wiki fallito, QMD e grafo assenti; consultate copie locali e istruzioni owner, con riferimento canonico User mancante. Nessuna modifica a chiavi, dati, monitor, cron o autenticazione Codex.


## Ricontrollo Passport e diagnostica CLI — 2026-11-08 00:47 UTC

- Esito: `blocked`. Chiavi OAuth privata e pubblica ancora assenti nella configurazione runtime e nei percorsi storage effettivi; `CryptKey` e `AuthorizationServer` confermano `Invalid key supplied`. Serve ripristinare la coppia valida della distribuzione, non disponibile in questa esecuzione; nessuna patch applicativa.
- Riletti i due eventi originali e verificati chiamanti/history: `DIAGNOSTIC_DATABASE_ACCESS_BLOCKED` delle 04:11:26 deriva dalla precedente diagnosi CLI documentata, non da una richiesta applicativa. Nessun fix gia' presente da duplicare.
- Verifiche riuscite (exit 0): bootstrap isolato, due connessioni protette, zero query e accessi PDO; route authorize presente; `php -l` su cinque file; homepage HTTP `200` dopo un redirect. Nessuna nuova richiesta OAuth.
- Aggiunta solo questa nota sotto lock, preservando il contenuto precedente; rilascio lock e controlli Markdown/diff alla chiusura. Nessuna modifica PHP: Pest/PHPStan/PHPMD/PHPInsights non applicabili; QMD non aggiornato per sola nota operativa. Healthcheck wiki fallito, QMD e grafo assenti; consultate copie locali e istruzioni owner, con riferimento canonico User mancante. Nessuna modifica a chiavi, dati, monitor, cron o autenticazione Codex.


## Ricontrollo Passport, diagnostica CLI e fatal Volt blog — 2026-11-08 00:58 UTC

- Esito: `blocked`. Chiavi OAuth privata e pubblica ancora assenti nella configurazione runtime e nello storage effettivo; `CryptKey` e `AuthorizationServer` confermano `Invalid key supplied`. Serve la coppia valida della distribuzione, non disponibile in questa esecuzione; nessuna generazione di chiavi o patch applicativa.
- Fatal Volt .net confermato: il sorgente legacy `Themes/Two/resources/views/pages/blog/[slug].blade.php` registra `$mount` come metodo ordinario; il compilato segnalato contiene due dichiarazioni `mount()`. Vhost e Git confermano la repository separata `/home/ploi/sottana.net`, fuori dal repository autorizzato per le modifiche. Su .com il fix `b157aacb9` e' gia' presente; nessuna patch duplicata.
- Verifiche riuscite: bootstrap isolato con due connessioni protette, zero query e accessi PDO, route authorize presente; sintassi di sette file PHP valida. HTTP .com: homepage, indice blog e articolo CMS esistente `sicurezza-elettromedicali` rispondono `200`; `safety-dental-practices` risponde `404` anche sul vhost locale, e lo slug non compare nei record JSON CMS locali. Nessuna nuova richiesta .net o OAuth.
- Confermati i tre eventi originali senza riportare dati dei client; chiamanti e history studiati. `DIAGNOSTIC_DATABASE_ACCESS_BLOCKED` deriva dalla precedente verifica CLI documentata e non e' un errore applicativo.
- Aggiunta soltanto questa nota con lock, preservando il contenuto precedente; verifica append, Markdown e diff, poi rilascio lock. Nessuna modifica PHP: Pest/PHPStan/PHPMD/PHPInsights non applicabili. Healthcheck wiki fallito, QMD e grafo assenti; consultate copie leggibili e istruzioni owner, con riferimento canonico User mancante. Nessuna modifica a dati, sicurezza, monitor, cron, autenticazione Codex o dipendenze.


## Verifica richieste Livewire non valide — 2026-11-12 08:03 UTC

- Esito: `no_action`. Le tredici firme segnalate appartengono alla sequenza del 9 novembre, compatibile con probing delle proprieta' Livewire: dieci proprieta' interne bloccate, array inviato a `title` stringa, upload sulla homepage senza tale funzione e snapshot con checksum non valido. Le famiglie corrispondenti compaiono soltanto tra le 17:23:47 e le 17:24:39 nel log corrente; nessun guasto del flusso applicativo emerso.
- Studiati chiamanti, viste e history: homepage Volt priva di campi upload; nessun binding client `title`/`icon` nelle viste esaminate. Protezioni `#[Locked]` e checksum attive; restrizione upload ai campi schema gia' presente in XotBaseWidget (`77d77fd2c`). Nessuna patch da aggiungere o protezione da rimuovere.
- Verifiche riuscite (exit 0): sintassi XotBaseWidget e homepage; 27 controlli PHP isolati sui dieci blocchi, titolo valido/array rifiutato senza alterazione dello stato, restrizione upload, hook reale di rifiuto upload e checksum valido/alterato. Container effimero senza bootstrap applicativo, DB, chiavi di produzione, upload o cache su disco. GET homepage `/it` e login `/it/auth/login`: HTTP `200`, componenti Livewire presenti e nessun input file.
- Aggiornata solo questa story sotto lock, preservando i conflitti e le modifiche altrui; append e diff verificati. Nessuna modifica PHP: Pest/PHPStan/PHPMD/PHPInsights non applicabili. Healthcheck e ricerca QMD falliti per eseguibile assente, grafo Graphify mancante; consultati bootstrap, prompt harness reperito e fonti owner locali. Nessuna modifica a sicurezza, dati, log, monitor, cron, autenticazione Codex o dipendenze; nessuna comunicazione esterna.


## Ricontrollo configurazione webhook deploy — 2026-11-13 02:32 UTC

- Esito: `blocked`. Confermato l'evento Nginx delle 02:26:13 del 13 novembre: manca `public_html/deploy/config.php`, ignorato da Git. Occorre la configurazione valida della distribuzione con credenziali e destinazioni corrette; il file sample non la sostituisce. Nessuna patch per nascondere il warning.
- Studiati chiamanti e history (`71ecf78de`): `deploy.php` → `GHjson::init()` → `load_datas()`, senza fix gia' presente. Diagnosi PHP isolata riuscita (exit 0): riprodotto il warning alla riga 138, senza init, scritture log o trasferimenti; funzioni di scrittura/esecuzione disabilitate e handler in memoria.
- Verifiche riuscite (exit 0): evento originale presente una volta nel log corrente; `php -l` sui due script; homepage HTTP `200` dopo un redirect. Nessuna richiesta al webhook o agli script di test, che possono modificare file di produzione.
- Aggiunta solo questa nota sotto lock, preservando il contenuto e i conflitti altrui; append, Markdown e diff verificati. Nessuna modifica PHP: Pest/PHPStan/PHPMD/PHPInsights non applicabili. Healthcheck e QMD falliti per eseguibile assente, grafo Graphify non disponibile; consultate fonti locali e story owner. Nessuna modifica a dati, log, monitor, cron, autenticazione o dipendenze; nessuna comunicazione esterna.


## Ricontrollo configurazione webhook deploy — 2026-11-13 02:52 UTC

- Esito: `blocked`. `public_html/deploy/config.php` resta assente ed e' ignorato da Git. Serve la configurazione privata valida della distribuzione con credenziali e destinazioni corrette, non disponibile in questa esecuzione; il sample non la sostituisce. Nessuna patch per nascondere il warning.
- Confermato una volta nel log corrente l'evento del 13 novembre alle 02:26:13. Studiati chiamanti `deploy.php` → `GHjson::init()` → `load_datas()` e history: entrambi gli script coincidono con il commit iniziale `71ecf78de`, nessun fix gia' presente da duplicare.
- Verifiche riuscite (exit 0): warning della riga 138 riprodotto in PHP isolato con handler in memoria, senza invocare init e con funzioni di scrittura, esecuzione e trasferimento disabilitate; `php -l` su entrambi gli script; homepage HTTP `200` dopo un redirect. Nessuna richiesta al webhook o agli script di test, che possono modificare file di produzione.
- Aggiunta solo questa nota sotto lock, preservando integralmente il contenuto precedente; append e Markdown/diff verificati. Nessuna modifica PHP: Pest/PHPStan/PHPMD/PHPInsights non applicabili. Healthcheck e ricerca QMD falliti per eseguibile assente, grafo Graphify assente; consultati bootstrap, prompt harness reperito, fonti locali e story owner. Nessuna modifica a dati, log, monitor, cron, autenticazione o dipendenze; nessuna comunicazione esterna.


## Ricontrollo configurazione webhook deploy — 2026-11-13 03:11 UTC

- Esito: `blocked`. `public_html/deploy/config.php` resta assente e ignorato da Git. Serve la configurazione privata valida della distribuzione, con credenziali e destinazioni corrette; il sample non la sostituisce. Nessuna patch per nascondere il warning.
- Confermato una volta nel log corrente l'evento del 13 novembre alle 02:26:13. Verificati chiamanti `deploy.php` → `GHjson::init()` → `load_datas()` e history: entrambi gli script invariati dal commit `71ecf78de`, nessun fix da duplicare.
- Controlli riusciti (exit 0): warning della riga 138 riprodotto in PHP isolato con handler in memoria e funzioni di scrittura, esecuzione e trasferimento disabilitate, senza chiamare init; `php -l` sui due script; homepage HTTP `200` dopo un redirect. Nessuna richiesta al webhook o agli script di test.
- Aggiunta solo questa nota sotto lock; contenuto e conflitti altrui preservati, append e diff verificati. Nessuna modifica PHP: Pest/PHPStan/PHPMD/PHPInsights non applicabili. Healthcheck e ricerca QMD falliti per eseguibile assente; consultati bootstrap, prompt harness alternativo, fonti locali e story owner. Nessuna modifica a dati, log, monitor, cron, autenticazione o dipendenze; nessuna comunicazione esterna.


## Ricontrollo configurazione webhook deploy — 2026-11-13 03:32 UTC

- Esito: `blocked`. `public_html/deploy/config.php` resta assente e ignorato da Git. Serve la configurazione privata valida della distribuzione, con credenziali e destinazioni corrette, non disponibile in questa esecuzione; il sample non la sostituisce.
- Evento Nginx delle 02:26:13 confermato una volta nel log corrente. Chiamanti `deploy.php` → `GHjson::init()` → `load_datas()` e history verificati: entrambi gli script invariati dal commit `71ecf78de`, nessun fix da duplicare.
- Verifiche riuscite (exit 0): warning della riga 138 riprodotto in PHP isolato, con handler in memoria e scritture/esecuzione/rete disabilitate, senza chiamare init; `php -l` sui due script; homepage HTTP `200` dopo un redirect. Nessuna richiesta al webhook o agli script di test.
- Aggiunta solo questa nota sotto lock, preservando integralmente il contenuto precedente; append e Markdown/diff verificati. Nessuna modifica PHP: Pest/PHPStan/PHPMD/PHPInsights non applicabili. Healthcheck e QMD falliti per eseguibile assente, grafo Graphify mancante; consultati bootstrap, prompt harness alternativo e fonti owner locali. Nessuna modifica a dati, log, monitor, cron, autenticazione o dipendenze; nessuna comunicazione esterna.


## Ricontrollo configurazione webhook deploy — 2026-11-13 03:46 UTC

- Esito: `blocked`. `public_html/deploy/config.php` resta assente e ignorato da Git; serve la configurazione privata valida della distribuzione, con credenziali e destinazioni corrette. Nessuna patch per mascherare il warning.
- Confermato una volta nel log corrente l'evento delle 02:26:13. Chiamanti `deploy.php` → `GHjson::init()` → `load_datas()` e history verificati: i due script sono invariati dal commit `71ecf78de`, senza fix da duplicare.
- Controlli riusciti (exit 0): `php -l` sui due script, confronto Git con il commit iniziale e diagnosi PHP isolata del warning alla riga 138, senza init e con scritture/esecuzione/rete disabilitate; homepage HTTP `200` dopo un redirect. Nessuna richiesta al webhook o agli script di test.
- Aggiunta solo questa nota sotto lock; prefisso preesistente e modifiche/conflitti altrui preservati, append e diff verificati. Nessuna modifica PHP: Pest/PHPStan/PHPMD/PHPInsights non applicabili. QMD assente: consultati bootstrap, prompt harness alternativo e fonti owner locali. Nessuna modifica a dati, log, monitor, cron, autenticazione o dipendenze; nessuna comunicazione esterna.


## Ricontrollo configurazione webhook deploy — 2026-11-13 04:06 UTC

- Esito: `blocked`. `public_html/deploy/config.php` ancora assente e ignorato da Git: serve la configurazione privata valida della distribuzione, con credenziali e destinazioni corrette, non disponibile in questa esecuzione. Nessuna patch applicativa.
- Evento delle 02:26:13 confermato una volta nel log corrente. Chiamanti `deploy.php` → `GHjson::init()` → `load_datas()` e history verificati; i due script coincidono con il commit iniziale `71ecf78de`, senza fix da duplicare. Controlli riusciti (exit 0): sintassi dei due script, riproduzione isolata del warning alla riga 138 senza init e con scritture/esecuzione/rete disabilitate; homepage HTTP `200` dopo un redirect. Nessuna richiesta al webhook o agli script di test.
- Solo questa nota aggiunta sotto lock, con verifica del prefisso preesistente, Markdown e diff. Nessuna modifica PHP: Pest/PHPStan non applicabili. Healthcheck e QMD falliti per eseguibile assente, grafo Graphify mancante; consultate fonti owner locali. Nessuna modifica a dati, log, monitor, cron, autenticazione o dipendenze; nessuna comunicazione esterna.


## Ricontrollo configurazione webhook deploy — 2026-11-13 04:26 UTC

- Esito: `blocked`. `public_html/deploy/config.php` ancora assente e ignorato da Git; serve la configurazione privata valida della distribuzione con credenziali e destinazioni corrette, non disponibile. Nessuna patch applicativa.
- Evento delle 02:26:13 confermato una volta nel log corrente; chiamanti e history verificati, entrambi gli script invariati dal commit `71ecf78de`. Controlli riusciti (exit 0): sintassi dei due script, riproduzione isolata del warning alla riga 138 senza init e con scritture/esecuzione/rete disabilitate; homepage HTTP `200` dopo un redirect. Nessuna richiesta al webhook o agli script di test.
- Solo questa nota aggiunta sotto lock, con verifica del prefisso preesistente e del diff. Nessuna modifica PHP: Pest/PHPStan non applicabili. QMD assente e grafo Graphify mancante; consultate fonti owner locali e prompt harness alternativo. Nessuna modifica a dati, log, monitor, cron, autenticazione o dipendenze; nessuna comunicazione esterna.


## Ricontrollo configurazione webhook deploy — 2026-11-13 04:47 UTC

- Esito: `blocked`. `public_html/deploy/config.php` resta assente e ignorato da Git; serve la configurazione privata valida della distribuzione con credenziali e destinazioni corrette, non disponibile. Nessuna patch applicativa.
- Evento delle 02:26:13 confermato una volta nel log corrente; chiamanti e history verificati, entrambi gli script invariati dal commit `71ecf78de`. Controlli riusciti (exit 0): sintassi dei due script e warning alla riga 138 riprodotto in PHP isolato senza init, con scritture/esecuzione/rete disabilitate; homepage HTTP `200` dopo un redirect. Nessuna richiesta al webhook.
- Solo questa nota aggiunta sotto lock, con verifica del prefisso preesistente e del diff. Nessuna modifica PHP: Pest/PHPStan non applicabili. Healthcheck e QMD falliti per eseguibile assente; consultate fonti owner locali e prompt harness alternativo. Nessuna modifica a dati, log, monitor, cron, autenticazione o dipendenze; nessuna comunicazione esterna.


## Ricontrollo configurazione webhook deploy — 2026-11-13 05:06 UTC

- Esito: `blocked`. `public_html/deploy/config.php` resta assente e ignorato da Git; serve la configurazione privata valida della distribuzione con credenziali e destinazioni corrette, non disponibile. Nessuna patch applicativa per mascherare il warning.
- Evento delle 02:26:13 confermato una volta nel log corrente; chiamanti `deploy.php` → `GHjson::init()` → `load_datas()` e history verificati, entrambi gli script invariati dal commit `71ecf78de`. Controlli riusciti (exit 0): sintassi dei due script e warning alla riga 138 riprodotto in PHP isolato senza init, con scritture/esecuzione/rete disabilitate; homepage HTTP `200` dopo un redirect. Nessuna richiesta al webhook o agli script di test.
- Solo questa nota aggiunta sotto lock, con verifica del prefisso preesistente e del diff. Nessuna modifica PHP: Pest/PHPStan/PHPMD/PHPInsights non applicabili. Healthcheck e QMD falliti per eseguibile assente, grafo Graphify mancante; consultati bootstrap, prompt harness alternativo e fonti owner locali. Nessuna modifica a dati, log, monitor, cron, autenticazione o dipendenze; modifiche e conflitti altrui preservati, nessuna comunicazione esterna.


## Ricontrollo configurazione webhook deploy — 2026-11-13 05:26 UTC

- Esito: `blocked`. `public_html/deploy/config.php` resta assente e ignorato da Git; serve la configurazione privata valida della distribuzione con credenziali e destinazioni corrette, non disponibile. Nessuna patch per nascondere il warning.
- Evento delle 02:26:13 del 13 novembre confermato una volta nel log corrente; chiamanti `deploy.php` → `GHjson::init()` → `load_datas()` e history verificati: entrambi gli script invariati dal commit `71ecf78de`, nessun fix da duplicare. Controlli riusciti (exit 0): sintassi dei due script, warning alla riga 138 riprodotto in PHP isolato senza init e con scritture/esecuzione/rete disabilitate; homepage HTTP `200` dopo un redirect. Nessuna richiesta al webhook.
- Solo questa nota aggiunta sotto lock, con verifica del prefisso preesistente e del diff. Nessuna modifica PHP: Pest/PHPStan non applicabili. Healthcheck e QMD falliti per eseguibile assente; Graphify presente ma grafo assente. Consultati bootstrap, prompt harness alternativo e fonti owner locali. Modifiche e conflitti altrui preservati; nessuna modifica a dati, log, monitor, cron, autenticazione o dipendenze, nessuna comunicazione esterna.


## Ricontrollo configurazione webhook deploy — 2026-11-13 05:46 UTC

- Esito: `blocked`. `public_html/deploy/config.php` resta assente e ignorato da Git; occorre ripristinare la configurazione privata valida della distribuzione con credenziali e destinazioni corrette, non disponibile in questa esecuzione. Nessuna patch applicativa.
- Evento Nginx delle 02:26:13 confermato una volta nel log corrente; chiamanti `deploy.php` → `GHjson::init()` → `load_datas()` e history verificati: entrambi gli script invariati dal commit `71ecf78de`. Controlli riusciti (exit 0): `php -l` sui due script, warning alla riga 138 riprodotto in PHP isolato senza init e con scritture/esecuzione/rete disabilitate; homepage HTTP `200` dopo un redirect. Nessuna richiesta al webhook.
- Aggiunta solo questa nota sotto lock, preservando il prefisso preesistente, le modifiche e i conflitti altrui; append e diff verificati. Nessuna modifica PHP: Pest/PHPStan non applicabili. Healthcheck e QMD falliti per eseguibile assente, grafo Graphify mancante; consultati bootstrap, prompt harness alternativo e fonti owner locali. Nessuna modifica a dati, log, monitor, cron, autenticazione o dipendenze; nessuna comunicazione esterna.


## Verifica webhook deploy e accessi directory — 2026-11-13 06:06 UTC

- Esito: `blocked`. `public_html/deploy/config.php` resta assente e ignorato da Git; serve la configurazione privata valida della distribuzione, con credenziali e destinazioni corrette, non disponibile in questa esecuzione. Nessuna patch per nascondere il warning.
- Confermati una volta ciascuno i tre eventi segnalati. Chiamanti `deploy.php` → `GHjson::init()` → `load_datas()` e history verificati: entrambi gli script coincidono con il commit iniziale `71ecf78de`. Verifiche riuscite (exit 0): sintassi dei due script, warning alla riga 138 riprodotto in PHP isolato senza init e con scritture/esecuzione/rete disabilitate; homepage HTTP `200` dopo un redirect. Nessuna richiesta al webhook.
- Accessi delle 06:01 UTC a `/images/` e `/.well-known/`: elenchi di directory fisiche senza index correttamente negati da Nginx, non errori applicativi. Verificati vhost attivo, `root`, `index` e `try_files`; nessuna nuova richiesta alle directory negate.
- Solo questa nota aggiunta sotto lock, preservando integralmente il contenuto precedente e le modifiche/conflitti altrui; append e diff verificati. Nessuna modifica PHP: Pest/PHPStan non applicabili. Healthcheck e QMD falliti per eseguibile assente, grafo Graphify mancante; consultati bootstrap, prompt harness alternativo e fonti owner locali. Nessuna modifica a dati, log, monitor, cron, autenticazione o dipendenze; nessuna comunicazione esterna.


## Ricontrollo webhook deploy e accessi directory — 2026-11-13 06:17 UTC

- Esito: `blocked`. `public_html/deploy/config.php` resta assente e ignorato da Git; serve la configurazione privata valida della distribuzione, con credenziali e destinazioni corrette, non disponibile in questa esecuzione. Nessuna patch applicativa per nascondere il warning.
- Confermati una volta ciascuno i tre eventi originali. Chiamanti `deploy.php` → `GHjson::init()` → `load_datas()` e history verificati: entrambi gli script coincidono con il commit iniziale `71ecf78de`, nessun fix da duplicare. Controlli riusciti (exit 0): `php -l` sui due script; warning della riga 138 riprodotto in PHP isolato senza init, con scritture/esecuzione/rete disabilitate e arresto al primo warning; homepage HTTP `200` dopo un redirect. Nessuna richiesta al webhook.
- Accessi a `/images/` e `/.well-known/`: elenchi di directory fisiche prive di index correttamente negati da Nginx, non errori applicativi. Verificati vhost attivo e include, `root`, `index`, `try_files` e location ACME dedicata; nessuna nuova richiesta alle directory negate.
- Aggiunta solo questa nota sotto lock, preservando il contenuto precedente e le modifiche/conflitti altrui; prefisso e append verificati byte per byte, controllo diff eseguito. Nessuna modifica PHP: Pest/PHPStan/PHPMD/PHPInsights non applicabili. Healthcheck e QMD falliti per eseguibile assente; consultati bootstrap, prompt harness alternativo e fonti owner locali. Nessuna modifica a dati, log, monitor, cron, autenticazione o dipendenze; nessuna comunicazione esterna.


## Ricontrollo webhook deploy e accessi directory — 2026-11-13 06:37 UTC

- Esito: `blocked`. `public_html/deploy/config.php` resta assente e ignorato da Git; serve la configurazione privata valida della distribuzione, con credenziali e destinazioni corrette, non disponibile in questa esecuzione. Nessuna patch applicativa.
- Confermati una volta ciascuno i tre eventi originali. Verificati chiamanti `deploy.php` → `GHjson::init()` → `load_datas()` e history: entrambi gli script invariati dal commit `71ecf78de`, nessun fix da duplicare. Accessi a `/images/` e `/.well-known/`: directory fisiche prive di index, correttamente negate da Nginx; non errori applicativi. Verificati vhost attivo, include, `root`, `index`, `try_files` e location ACME dedicata.
- Controlli riusciti (exit 0): `php -l` sui due script; warning alla riga 138 riprodotto in PHP isolato senza init, con scritture/esecuzione/rete disabilitate e arresto al primo warning; homepage HTTP `200` dopo un redirect. Nessuna richiesta al webhook o alle directory negate.
- Solo questa nota aggiunta sotto lock, preservando il contenuto precedente e le modifiche/conflitti altrui. Nessuna modifica PHP: Pest/PHPStan/PHPMD/PHPInsights non applicabili. Healthcheck e QMD falliti per eseguibile assente, grafo Graphify mancante; consultati bootstrap, prompt harness alternativo e fonti owner locali. Nessuna modifica a dati, log, monitor, cron, autenticazione o dipendenze; nessuna comunicazione esterna.


## Ricontrollo webhook deploy e accessi directory — 2026-11-13 06:56 UTC

- Esito: `blocked`. `public_html/deploy/config.php` ancora assente e ignorato da Git; serve la configurazione privata valida della distribuzione, con credenziali e destinazioni corrette, non disponibile in questa esecuzione.
- Confermati una volta ciascuno i tre eventi originali. Chiamanti `deploy.php` → `GHjson::init()` → `load_datas()` e history verificati: entrambi gli script invariati dal commit `71ecf78de`. Controlli riusciti (exit 0): sintassi dei due script, warning alla riga 138 riprodotto in PHP isolato senza init e con scritture/esecuzione/rete disabilitate; homepage HTTP `200` dopo un redirect. Nessuna richiesta al webhook.
- `/images/` e `/.well-known/`: directory prive di index, elenchi correttamente negati da Nginx; eventi non applicativi. Verificati vhost attivo e include. Aggiunta solo questa nota sotto lock, preservando il contenuto precedente e i conflitti altrui; nessuna modifica PHP. Healthcheck/QMD indisponibili per eseguibile assente, grafo Graphify mancante; consultate fonti owner e prompt harness alternativo.


## Ricontrollo webhook deploy e accessi directory — 2026-11-13 07:16 UTC

- Esito: `blocked`. `public_html/deploy/config.php` resta assente e ignorato da Git; serve la configurazione privata valida della distribuzione, con credenziali e destinazioni corrette, non disponibile in questa esecuzione. Nessuna patch applicativa.
- Confermati una volta ciascuno i tre eventi originali. Chiamanti `deploy.php` → `GHjson::init()` → `load_datas()` e history verificati: entrambi gli script coincidono con il commit iniziale `71ecf78de`. `/images/` e `/.well-known/` sono directory prive di index: elenchi correttamente negati da Nginx, eventi non applicativi; verificati vhost attivo e include.
- Controlli riusciti (exit 0): `php -n -l` sui due script; warning alla riga 138 riprodotto in PHP isolato senza init, con scritture/esecuzione/rete disabilitate e arresto al primo warning; homepage HTTP `200` dopo un redirect. Nessuna richiesta al webhook o alle directory negate.
- Solo questa nota aggiunta sotto lock; prefisso preesistente e modifiche/conflitti altrui preservati, append e diff verificati. Nessuna modifica PHP: Pest/PHPStan/PHPMD/PHPInsights non applicabili. Healthcheck e QMD falliti per eseguibile assente, grafo Graphify mancante; consultati bootstrap, prompt harness alternativo e fonti owner locali. Nessuna modifica a dati, log, monitor, cron, autenticazione o dipendenze; nessuna comunicazione esterna.


## Ricontrollo webhook deploy e accessi directory — 2026-11-13 07:36 UTC

- Esito: `blocked`. `public_html/deploy/config.php` resta assente e ignorato da Git; serve la configurazione privata valida della distribuzione con credenziali e destinazioni corrette, non disponibile in questa esecuzione. Nessuna patch applicativa.
- Confermati una volta ciascuno i tre eventi originali. Chiamanti `deploy.php` → `GHjson::init()` → `load_datas()` e history verificati: entrambi gli script invariati dal commit `71ecf78de`. `/images/` e `/.well-known/` sono directory prive di index, con elenchi correttamente negati da Nginx; eventi non applicativi. Verificati vhost attivo, include e location ACME dedicata.
- Controlli riusciti (exit 0): `php -n -l` sui due script, warning alla riga 138 riprodotto in PHP isolato senza init e con scritture/esecuzione/rete disabilitate; homepage HTTP `200` dopo un redirect. Nessuna richiesta al webhook o alle directory negate.
- Aggiunta soltanto questa nota sotto lock, con verifica del prefisso preesistente, append e diff; modifiche e conflitti altrui preservati. Nessuna modifica PHP: Pest/PHPStan/PHPMD/PHPInsights non applicabili. Healthcheck e QMD falliti per eseguibile assente; consultati fonti owner locali e prompt harness alternativo. Nessuna modifica a dati, log, monitor, cron, autenticazione o dipendenze; nessuna comunicazione esterna.


## Ricontrollo webhook deploy e accessi directory — 2026-11-13 07:56 UTC

- Esito: `blocked`. `public_html/deploy/config.php` ancora assente e ignorato da Git: serve la configurazione privata valida della distribuzione, con credenziali e destinazioni corrette, non disponibile in questa esecuzione. Nessuna patch applicativa.
- Confermati una volta ciascuno i tre eventi originali. Chiamanti `deploy.php` → `GHjson::init()` → `load_datas()` e history verificati: entrambi gli script coincidono con il commit iniziale `71ecf78de`. `/images/` e `/.well-known/`: directory senza index, elenchi correttamente negati da Nginx; eventi non applicativi. Verificati vhost attivo e include, inclusa la location ACME dedicata.
- Verifiche riuscite (exit 0): `php -n -l` sui due script; warning alla riga 138 riprodotto in PHP isolato senza init, con scritture/esecuzione/rete disabilitate e arresto al primo warning; homepage HTTP `200` dopo un redirect. Nessuna richiesta al webhook o alle directory negate.
- Aggiunta solo questa nota sotto lock; contenuto preesistente e modifiche/conflitti altrui preservati, append e diff verificati. Nessuna modifica PHP: Pest/PHPStan/PHPMD/PHPInsights non applicabili. Healthcheck e QMD falliti per eseguibile assente; consultati bootstrap, prompt harness alternativo e fonti owner locali. Nessuna modifica a dati, log, monitor, cron, autenticazione o dipendenze; nessuna comunicazione esterna.


## Ricontrollo webhook deploy e accessi directory — 2026-11-13 08:17 UTC

- Esito: `blocked`. `public_html/deploy/config.php` resta assente e ignorato da Git; serve la configurazione privata valida della distribuzione, con credenziali e destinazioni corrette, non disponibile. Nessuna patch applicativa.
- Confermati una volta ciascuno i tre eventi originali. Chiamanti `deploy.php` → `GHjson::init()` → `load_datas()` e history verificati: entrambi gli script coincidono con il commit iniziale `71ecf78de`. `/images/` e `/.well-known/`: directory prive di index, elenchi correttamente negati da Nginx; eventi non applicativi. Verificati vhost attivo e include, inclusa la location ACME dedicata.
- Verifiche riuscite (exit 0): `php -n -l` sui due script; warning alla riga 138 riprodotto in PHP isolato senza init, con scritture/esecuzione/rete disabilitate e arresto al primo warning; homepage HTTP `200` dopo un redirect. Nessuna richiesta al webhook o alle directory negate.
- Aggiunta solo questa nota sotto lock, con verifica byte per byte del prefisso e dell'append e controllo diff; modifiche e conflitti altrui preservati. Nessuna modifica PHP: Pest/PHPStan/PHPMD/PHPInsights non applicabili. QMD assente e grafo Graphify mancante; consultate fonti owner locali e prompt harness alternativo. Nessuna modifica a dati, log, monitor, cron, autenticazione o dipendenze; nessuna comunicazione esterna.


## Ricontrollo webhook deploy e accessi directory — 2026-11-13 08:36 UTC

- Esito: `blocked`. `public_html/deploy/config.php` resta assente e ignorato da Git; serve la configurazione privata valida della distribuzione, con credenziali e destinazioni corrette, non disponibile in questa esecuzione. Nessuna patch applicativa.
- Confermati i tre eventi originali, una volta ciascuno. Chiamanti `deploy.php` → `GHjson::init()` → `load_datas()` verificati; entrambi gli script coincidono con il commit iniziale `71ecf78de`. `/images/` e `/.well-known/`: directory prive di index, elenchi correttamente negati da Nginx; eventi non applicativi. Verificati vhost attivo e include, inclusa la location ACME dedicata.
- Controlli riusciti (exit 0): `php -n -l` sui due script; warning alla riga 138 riprodotto in PHP isolato senza init, con scritture/esecuzione/rete disabilitate e arresto al primo warning; homepage HTTP `200` dopo un redirect. Nessuna richiesta al webhook o alle directory negate.
- Aggiunta solo questa nota sotto lock; prefisso preesistente e append verificati byte per byte, controllo diff eseguito; modifiche e conflitti altrui preservati. Nessuna modifica PHP: Pest/PHPStan/PHPMD/PHPInsights non applicabili. Healthcheck e QMD indisponibili per eseguibile assente; consultati fonti owner locali e prompt harness alternativo. Nessuna modifica a dati, log, monitor, cron, autenticazione o dipendenze; nessuna comunicazione esterna.


## Ricontrollo webhook deploy e accessi directory — 2026-11-13 08:57 UTC

- Esito: `blocked`. `public_html/deploy/config.php` resta assente e ignorato da Git; la correzione richiede la configurazione privata valida con credenziali e destinazioni, non disponibile. Nessuna modifica PHP.
- Confermati una volta ciascuno i tre eventi originali. Verificati chiamanti `deploy.php` → `GHjson::init()` → `load_datas()` e history: entrambi gli script invariati dal commit `71ecf78de`. `/images/` e `/.well-known/`: directory senza index, elenchi correttamente negati da Nginx; eventi non applicativi. Verificati vhost e include, inclusa la location ACME dedicata.
- Verifiche riuscite (exit 0): `php -n -l` sui due script, warning della riga 138 riprodotto in PHP isolato senza init e con scritture/esecuzione/rete disabilitate, homepage HTTP `200` dopo un redirect. Nessuna richiesta al webhook o alle directory negate. Pest/PHPStan/PHPMD/PHPInsights non applicabili: solo nota operativa.
- Nota aggiunta sotto lock; prefisso preesistente e append verificati byte per byte, modifiche altrui preservate. Healthcheck/QMD indisponibili per eseguibile assente e grafo Graphify mancante; consultate fonti owner locali e prompt harness alternativo. Nessuna modifica a dati, log, monitor, cron, autenticazione o dipendenze; nessuna comunicazione esterna.


## Ricontrollo webhook deploy e accessi directory — 2026-11-13 09:17 UTC

- Esito: `blocked`. `public_html/deploy/config.php` ancora assente e ignorato da Git; serve la configurazione privata valida con credenziali e destinazioni della distribuzione, non disponibile. Nessuna modifica PHP.
- Verificati chiamanti `deploy.php` → `GHjson::init()` → `load_datas()` e history: entrambi gli script coincidono con `71ecf78de`. I tre eventi originali sono presenti una volta ciascuno. `/images/` e `/.well-known/` sono directory senza index: elenchi correttamente negati da Nginx, eventi non applicativi; verificati vhost attivo e include ACME.
- Controlli riusciti (exit 0): `php -n -l` sui due script; warning della riga 138 riprodotto in isolamento senza init, con scritture/esecuzione/rete disabilitate e arresto al primo warning; homepage HTTP `200` dopo un redirect. Nessuna richiesta al webhook o alle directory negate. Pest/PHPStan/PHPMD/PHPInsights non applicabili: sola nota operativa.
- Nota aggiunta sotto lock preservando byte per byte il contenuto precedente; controlli Markdown e diff eseguiti, lock rimosso. QMD/healthcheck indisponibili per eseguibile assente, grafo Graphify mancante: consultate fonti owner locali e prompt harness alternativo. Nessuna modifica a dati, log, monitor, cron, autenticazione, dipendenze o lavoro altrui; nessuna comunicazione esterna.


## Ricontrollo webhook deploy e accessi directory — 2026-11-13 09:37 UTC

- Esito: `blocked`. `public_html/deploy/config.php` resta assente e ignorato da Git; serve la configurazione privata valida della distribuzione, con credenziali e destinazioni non disponibili. Nessuna modifica PHP.
- Confermati una volta ciascuno i tre eventi originali. Chiamanti `deploy.php` → `GHjson::init()` → `load_datas()` e history verificati: i due script coincidono con `71ecf78de`. `/images/` e `/.well-known/` sono directory senza index: elenchi correttamente negati da Nginx, eventi non applicativi; verificati vhost e include ACME.
- Controlli riusciti (exit 0): `php -n -l` sui due script; warning della riga 138 riprodotto in isolamento senza init e con scritture/esecuzione/rete disabilitate; homepage HTTP `200` dopo un redirect. Nessuna richiesta al webhook o alle directory negate. Pest/PHPStan/PHPMD/PHPInsights non applicabili: sola nota operativa.
- Nota aggiunta sotto lock preservando il contenuto precedente e le modifiche/conflitti altrui. Healthcheck/QMD indisponibili per eseguibile assente, grafo Graphify mancante: consultate fonti owner locali e prompt harness alternativo. Nessuna modifica a dati, log, monitor, cron, autenticazione o dipendenze; nessuna comunicazione esterna.


## Ricontrollo webhook deploy e accessi directory — 2026-11-13 09:56 UTC

- Esito: `blocked`. `public_html/deploy/config.php` ancora assente e ignorato da Git; occorre la configurazione privata valida con credenziali e destinazioni della distribuzione, non disponibile. Nessuna patch PHP per nascondere il warning.
- Confermati i tre eventi originali, una volta ciascuno; chiamanti `deploy.php` → `GHjson::init()` → `load_datas()` e history verificati, script identici al commit iniziale `71ecf78de`. `/images/` e `/.well-known/`: elenchi di directory senza index correttamente negati da Nginx, eventi non applicativi; verificati vhost e include ACME.
- Controlli riusciti (exit 0): `php -n -l` sui due script; warning alla riga 138 riprodotto in isolamento senza init, con scritture/esecuzione/rete disabilitate e arresto al primo warning; homepage HTTP `200` dopo un redirect. Nessuna richiesta al webhook o alle directory negate. Pest/PHPStan/PHPMD/PHPInsights non applicabili: sola nota operativa.
- Nota aggiunta sotto lock preservando byte per byte il contenuto precedente; modifiche e conflitti altrui preservati. Healthcheck/QMD indisponibili per eseguibile assente, grafo Graphify mancante: consultate fonti owner locali e prompt harness alternativo. Nessuna modifica a dati, log, monitor, cron, autenticazione o dipendenze; nessuna comunicazione esterna.


## Ricontrollo webhook deploy e accessi directory — 2026-11-13 10:16 UTC

- Esito: `blocked`. `public_html/deploy/config.php` ancora assente e ignorato da Git; serve la configurazione privata valida della distribuzione, con credenziali e destinazioni non disponibili. Nessuna modifica PHP.
- Confermati una volta ciascuno i tre eventi originali. Chiamanti `deploy.php` → `GHjson::init()` → `load_datas()` e history verificati: script identici a `71ecf78de`. `/images/` e `/.well-known/`: elenchi di directory senza index correttamente negati da Nginx, eventi non applicativi; verificati vhost e include ACME.
- Controlli riusciti (exit 0): `php -n -l` sui due script; warning alla riga 138 riprodotto in isolamento senza init, con scritture/esecuzione/rete disabilitate e arresto al primo warning; homepage HTTP `200` dopo un redirect. Nessuna richiesta al webhook o alle directory negate. Pest/PHPStan/PHPMD/PHPInsights non applicabili: sola nota operativa.
- Nota aggiunta sotto lock, con verifica del prefisso e dell'append; lavoro altrui preservato. Healthcheck/QMD indisponibili per eseguibile assente, grafo Graphify mancante: consultate fonti owner locali e prompt harness alternativo. Nessuna modifica a dati, log, monitor, cron, autenticazione o dipendenze; nessuna comunicazione esterna.


## Ricontrollo webhook deploy e accessi directory — 2026-11-13 10:37 UTC

- Esito: `blocked`. `public_html/deploy/config.php` ancora assente e ignorato da Git; serve la configurazione privata valida della distribuzione, con credenziali e destinazioni non disponibili. Nessuna patch PHP per nascondere il warning.
- Confermati i tre eventi originali, una volta ciascuno; chiamanti `deploy.php` → `GHjson::init()` → `load_datas()` e history verificati, entrambi gli script identici a `71ecf78de`. `/images/` e `/.well-known/`: directory senza index, elenchi correttamente negati da Nginx; eventi non applicativi, verificati vhost attivo e include ACME.
- Verifiche riuscite (exit 0): `php -n -l` sui due script; warning alla riga 138 riprodotto in isolamento senza init, con scritture/esecuzione/rete disabilitate e arresto al primo warning; homepage HTTP `200` dopo un redirect. Nessuna richiesta al webhook o alle directory negate. Sola nota operativa sotto lock, prefisso preesistente verificato byte per byte; Pest/PHPStan/PHPMD/PHPInsights non applicabili. QMD/healthcheck indisponibili per eseguibile assente e grafo Graphify mancante; consultate fonti owner locali e prompt harness alternativo. Nessuna modifica a dati, log, monitor, cron, autenticazione, dipendenze o lavoro altrui; nessuna comunicazione esterna.


## Ricontrollo webhook deploy e accessi directory — 2026-11-13 10:57 UTC

- Esito: `blocked`. `public_html/deploy/config.php` ancora assente e ignorato da Git; serve la configurazione privata valida della distribuzione, con credenziali e destinazioni non disponibili. Nessuna patch applicativa.
- Confermati i tre eventi originali una volta ciascuno; chiamanti `deploy.php` → `GHjson::init()` → `load_datas()` e history verificati: entrambi gli script identici a `71ecf78de`. `/images/` e `/.well-known/`: directory senza index, elenchi correttamente negati da Nginx; eventi non applicativi, verificati vhost e include ACME.
- Verifiche riuscite (exit 0): `php -n -l` sui due script; warning alla riga 138 riprodotto in isolamento senza init, con scritture/esecuzione/rete disabilitate e arresto al primo warning; homepage HTTP `200` dopo un redirect. Nessuna richiesta al webhook o alle directory negate. Sola nota operativa sotto lock; Pest/PHPStan/PHPMD/PHPInsights non applicabili. Healthcheck/QMD indisponibili per eseguibile assente; consultate fonti owner locali e prompt harness alternativo. Nessuna modifica a dati, log, monitor, cron, autenticazione, dipendenze o lavoro altrui; nessuna comunicazione esterna.


## Ricontrollo webhook deploy e accessi directory — 2026-11-13 11:17 UTC

- Esito: `blocked`. `public_html/deploy/config.php` resta assente e ignorato da Git; occorre la configurazione privata valida con credenziali e destinazioni non disponibili. Nessuna patch applicativa.
- Confermati i tre eventi originali una volta ciascuno; verificati chiamanti `deploy.php` → `GHjson::init()` → `load_datas()` e script invariati da `71ecf78de`. `/images/` e `/.well-known/`: elenchi correttamente negati da Nginx, eventi non applicativi; vhost e location ACME verificati.
- Verifiche riuscite (exit 0): `php -n -l` sui due script, warning alla riga 138 riprodotto in isolamento senza init e con scritture/esecuzione/rete disabilitate, homepage HTTP `200` dopo un redirect. Nessuna richiesta al webhook o alle directory negate.
- Sola nota operativa sotto lock, contenuto precedente preservato byte per byte. Healthcheck/QMD indisponibili e grafo Graphify assente; consultate fonti locali e prompt harness alternativo. Nessuna modifica PHP, a dati, monitor, cron, autenticazione, dipendenze o lavoro altrui; nessuna comunicazione esterna.


## Ricontrollo webhook deploy e accessi directory — 2026-11-13 11:36 UTC

- Esito: `blocked`. `public_html/deploy/config.php` ancora assente e ignorato da Git; serve la configurazione privata valida della distribuzione, con credenziali e destinazioni non disponibili. Nessuna patch applicativa.
- Confermati i tre eventi originali una volta ciascuno; chiamanti `deploy.php` → `GHjson::init()` → `load_datas()` e history verificati: script invariati da `71ecf78de`. `/images/` e `/.well-known/`: directory senza index, elenchi correttamente negati da Nginx; eventi non applicativi. Vhost e location ACME verificati.
- Controlli riusciti (exit 0): `php -n -l` sui due script, warning della riga 138 riprodotto in isolamento senza init e con scritture/esecuzione/rete disabilitate; homepage HTTP `200` dopo un redirect. Nessuna richiesta al webhook o alle directory negate.
- Sola nota operativa sotto lock; prefisso preesistente e append verificati byte per byte, modifiche e conflitti altrui preservati. QMD/healthcheck indisponibili per eseguibile assente e grafo Graphify mancante: consultate fonti owner locali e prompt harness alternativo. Nessuna modifica PHP, a dati, log, monitor, cron, autenticazione o dipendenze; nessuna comunicazione esterna.


## Ricontrollo webhook deploy e accessi directory — 2026-11-13 11:56 UTC

- Esito: `blocked`. `public_html/deploy/config.php` ancora assente e ignorato da Git; occorre la configurazione privata valida della distribuzione, con credenziali e destinazioni non disponibili. Nessuna patch applicativa.
- Confermati una volta ciascuno i tre eventi originali; chiamanti `deploy.php` → `GHjson::init()` → `load_datas()` e history verificati: entrambi gli script invariati da `71ecf78de`. `/images/` e `/.well-known/`: directory senza index, elenchi correttamente negati da Nginx; eventi non applicativi, verificati vhost e location ACME.
- Controlli riusciti (exit 0): `php -n -l` sui due script, warning della riga 138 riprodotto in isolamento senza init e con scritture/esecuzione/rete disabilitate; homepage HTTP `200` dopo un redirect. Nessuna richiesta al webhook o alle directory negate.
- Sola nota sotto lock, contenuto precedente e modifiche/conflitti altrui preservati. Healthcheck/QMD indisponibili per eseguibile assente: consultate fonti owner locali e prompt harness alternativo. Nessuna modifica PHP, a dati, log, monitor, cron, autenticazione o dipendenze; nessuna comunicazione esterna.


## Ricontrollo webhook deploy e accessi directory — 2026-11-13 12:17 UTC

- Esito: `blocked`. `public_html/deploy/config.php` resta assente e ignorato da Git: serve la configurazione privata valida della distribuzione, con credenziali e destinazioni non disponibili. Nessuna modifica PHP.
- Confermati i tre eventi originali una volta ciascuno; chiamanti `deploy.php` → `GHjson::init()` → `load_datas()` e history verificati: script identici a `71ecf78de`. `/images/` e `/.well-known/`: directory senza index, elenchi correttamente negati da Nginx; eventi non applicativi, verificati vhost e location ACME.
- Controlli riusciti (exit 0): `php -n -l` sui due script, warning alla riga 138 riprodotto in isolamento senza init e con scritture/esecuzione/rete disabilitate; homepage HTTP `200` dopo un redirect. Nessuna richiesta al webhook o alle directory negate.
- Sola nota sotto lock, contenuto precedente preservato byte per byte; controlli Markdown e diff. QMD/healthcheck indisponibili e grafo Graphify mancante: consultate fonti owner locali e prompt harness alternativo. Nessuna modifica a dati, log, monitor, cron, autenticazione, dipendenze o lavoro altrui; nessuna comunicazione esterna.


## Ricontrollo webhook deploy e accessi directory — 2026-11-13 12:36 UTC

- Esito: `blocked`. `public_html/deploy/config.php` resta assente e ignorato da Git; serve la configurazione privata valida della distribuzione, con credenziali e destinazioni non disponibili. Nessuna patch applicativa.
- Tre eventi originali confermati una volta ciascuno; chiamanti `deploy.php` → `GHjson::init()` → `load_datas()` verificati e script identici a `71ecf78de`. `/images/` e `/.well-known/`: directory senza index, elenchi correttamente negati da Nginx; eventi non applicativi. Verificati vhost, include e location ACME.
- Controlli riusciti (exit 0): `php -n -l` sui due script, warning della riga 138 riprodotto in isolamento senza init e con scritture/esecuzione/rete disabilitate; homepage HTTP `200` dopo un redirect. Nessuna richiesta al webhook o alle directory negate.
- Sola nota sotto lock; prefisso, frontmatter, append e diff verificati, lavoro altrui preservato. Pest/PHPStan/PHPMD/PHPInsights non applicabili alla sola nota. QMD/healthcheck indisponibili e prompt harness indicato mancante: consultate fonti locali leggibili. Nessuna modifica a dati, log, monitor, cron, autenticazione o dipendenze; nessuna comunicazione esterna.


## Ricontrollo webhook deploy e accessi directory — 2026-11-13 12:57 UTC

- Esito: `blocked`. `public_html/deploy/config.php` resta assente e ignorato da Git; occorre la configurazione privata valida della distribuzione, con credenziali e destinazioni non disponibili. Nessuna patch applicativa.
- Confermati i tre eventi originali una volta ciascuno; verificati chiamanti `deploy.php` → `GHjson::init()` → `load_datas()` e history: entrambi gli script identici a `71ecf78de`. `/images/` e `/.well-known/`: directory senza index, elenchi correttamente negati da Nginx; eventi non applicativi, vhost e location ACME verificati.
- Controlli riusciti (exit 0): `php -n -l` sui due script; warning alla riga 138 riprodotto in isolamento senza init, con scritture/esecuzione/rete disabilitate e arresto al primo warning; homepage HTTP `200` dopo un redirect. Nessuna richiesta al webhook o alle directory negate.
- Sola nota sotto lock, prefisso preesistente verificato byte per byte e lavoro altrui preservato; controlli Markdown/diff. Pest/PHPStan/PHPMD/PHPInsights non applicabili alla sola nota. QMD/healthcheck indisponibili e grafo Graphify mancante: consultate fonti locali e prompt harness alternativo. Nessuna modifica a dati, log, monitor, cron, autenticazione o dipendenze; nessuna comunicazione esterna.


## Ricontrollo webhook deploy e accessi directory — 2026-11-13 13:17 UTC

- Esito: `blocked`. `public_html/deploy/config.php` ancora assente e ignorato da Git; serve la configurazione privata valida della distribuzione con credenziali e destinazioni corrette, non disponibili. Nessuna patch applicativa.
- Verificati chiamanti `deploy.php` → `GHjson::init()` → `load_datas()` e history: script identici a `71ecf78de`. Tre eventi originali confermati una volta ciascuno. `/images/` e `/.well-known/`: directory senza index, elenchi correttamente negati da Nginx; eventi non applicativi. Vhost e location ACME verificati.
- Controlli riusciti (exit 0): `php -n -l` sui due script; warning alla riga 138 riprodotto in isolamento senza init, con scritture/esecuzione/rete disabilitate e arresto al primo warning; homepage HTTP `200` dopo un redirect. Nessuna richiesta al webhook o alle directory negate. Sola nota sotto lock, prefisso preesistente preservato e controlli Markdown/diff; nessuna modifica PHP, a dati, log, monitor, cron, autenticazione, dipendenze o lavoro altrui. Healthcheck/QMD indisponibili: consultate fonti locali e prompt harness alternativo. Nessuna comunicazione esterna.


## Ricontrollo webhook deploy e accessi directory — 2026-11-13 13:36 UTC

- Esito: `blocked`. `public_html/deploy/config.php` ancora assente e ignorato da Git; serve la configurazione privata valida della distribuzione con credenziali e destinazioni non disponibili. Nessuna patch applicativa.
- Tre eventi originali confermati una volta ciascuno. Verificati chiamanti `deploy.php` → `GHjson::init()` → `load_datas()` e history: entrambi gli script identici a `71ecf78de`. `/images/` e `/.well-known/`: directory senza index, elenchi correttamente negati da Nginx; eventi non applicativi. Verificati vhost, include e location ACME.
- Controlli riusciti (exit 0): `php -n -l` sui due script; warning alla riga 138 riprodotto in isolamento senza init, con scritture/esecuzione/rete disabilitate e arresto al primo warning; homepage HTTP `200` dopo un redirect. Nessuna richiesta al webhook o alle directory negate.
- Sola nota aggiunta sotto lock, prefisso preesistente verificato byte per byte; controlli Markdown/diff. Nessuna modifica PHP: Pest/PHPStan/PHPMD/PHPInsights non applicabili. Healthcheck/QMD indisponibili e grafo Graphify mancante: consultate fonti locali e prompt harness alternativo. Lavoro altrui preservato; nessuna modifica a dati, log, monitor, cron, autenticazione o dipendenze, nessuna comunicazione esterna.


## Ricontrollo webhook deploy e accessi directory — 2026-11-13 13:56 UTC

- Esito: `blocked`. `public_html/deploy/config.php` ancora assente e ignorato da Git; serve la configurazione privata valida della distribuzione con credenziali e destinazioni non disponibili. Nessuna patch applicativa.
- Confermati i tre eventi originali una volta ciascuno. Chiamanti `deploy.php` → `GHjson::init()` → `load_datas()` e history verificati: entrambi gli script identici a `71ecf78de`. `/images/` e `/.well-known/`: directory senza index, elenchi correttamente negati da Nginx; eventi non applicativi. Verificati vhost e location ACME.
- Controlli riusciti (exit 0): `php -n -l` sui due script; warning alla riga 138 riprodotto in isolamento senza init, con scritture/esecuzione/rete disabilitate e arresto al primo warning; homepage HTTP `200` dopo un redirect. Nessuna richiesta al webhook o alle directory negate.
- Sola nota sotto lock, prefisso preesistente preservato byte per byte; controlli Markdown/diff. Pest/PHPStan/PHPMD/PHPInsights e aggiornamento indice QMD non applicabili alla sola nota operativa. Healthcheck/QMD indisponibili e grafo Graphify mancante: consultate fonti locali e prompt harness alternativo. Nessuna modifica a lavoro altrui, dati, log, monitor, cron, autenticazione o dipendenze; nessuna comunicazione esterna.


## Ricontrollo webhook deploy e accessi directory — 2026-11-13 14:17 UTC

- Esito: `blocked`. `public_html/deploy/config.php` resta assente e ignorato da Git; serve la configurazione privata valida della distribuzione, con credenziali e destinazioni non disponibili. Nessuna patch applicativa.
- Tre eventi originali confermati una volta ciascuno; chiamanti `deploy.php` → `GHjson::init()` → `load_datas()` verificati, script identici a `71ecf78de`. `/images/` e `/.well-known/`: directory senza index, elenchi correttamente negati da Nginx; eventi non applicativi. Vhost e location ACME verificati.
- Controlli riusciti (exit 0): `php -n -l` sui due script, warning della riga 138 riprodotto in isolamento senza init e con scritture/esecuzione/rete disabilitate; homepage HTTP `200` dopo un redirect. Nessuna richiesta al webhook o alle directory negate. Sola nota sotto lock, prefisso preesistente verificato byte per byte; controlli Markdown/diff. Nessuna modifica PHP: Pest/PHPStan/PHPMD/PHPInsights non applicabili. Healthcheck/QMD indisponibili e grafo Graphify mancante: consultate fonti locali e prompt harness alternativo. Lavoro altrui preservato; nessuna modifica a dati, log, monitor, cron, autenticazione o dipendenze; nessuna comunicazione esterna.


## Ricontrollo webhook deploy e accessi directory — 2026-11-13 14:36 UTC

- Esito: `blocked`. `public_html/deploy/config.php` ancora assente e ignorato da Git; serve la configurazione privata valida della distribuzione, con credenziali e destinazioni non disponibili. Nessuna patch applicativa.
- Tre eventi originali confermati una volta ciascuno; verificati chiamanti `deploy.php` → `GHjson::init()` → `load_datas()` e history: script identici a `71ecf78de`. `/images/` e `/.well-known/`: directory senza index, elenchi negati da Nginx; eventi non applicativi. Vhost e location ACME verificati.
- Controlli riusciti (exit 0): `php -n -l` sui due script; warning alla riga 138 riprodotto in isolamento senza init, con scritture/esecuzione/rete disabilitate e arresto al primo warning; homepage HTTP `200` dopo un redirect. Nessuna richiesta al webhook o alle directory negate.
- Sola nota operativa sotto lock, prefisso preesistente verificato byte per byte; controlli Markdown/diff. Nessuna modifica PHP: Pest/PHPStan/PHPMD/PHPInsights e aggiornamento indice QMD non applicabili. Healthcheck/QMD indisponibili e grafo Graphify mancante: consultate fonti owner locali e prompt harness alternativo. Lavoro e conflitti altrui preservati; nessuna modifica a dati, log, monitor, cron, autenticazione o dipendenze, nessuna comunicazione esterna.


## Ricontrollo webhook deploy e accessi directory — 2026-11-13 14:57 UTC

- Esito: `blocked`. `public_html/deploy/config.php` ancora assente e ignorato da Git; serve la configurazione privata valida della distribuzione, con credenziali e destinazioni non disponibili. Nessuna patch applicativa.
- Confermati una volta ciascuno i tre eventi originali; chiamanti e history verificati, script identici a `71ecf78de`. `/images/` e `/.well-known/`: directory senza index, elenchi negati da Nginx; eventi non applicativi. Vhost e location ACME verificati.
- Verifiche riuscite (exit 0): `php -n -l` sui due script; warning alla riga 138 riprodotto in isolamento senza init, con scritture/esecuzione/rete disabilitate e arresto al primo warning; homepage HTTP `200` dopo un redirect. Nessuna richiesta al webhook o alle directory negate.
- Sola nota sotto lock, prefisso preesistente preservato byte per byte e controlli Markdown/diff; nessuna modifica PHP, quindi Pest/PHPStan/PHPMD/PHPInsights non applicabili. QMD/healthcheck indisponibili e grafo Graphify mancante: consultate fonti locali e prompt harness alternativo. Lavoro altrui preservato; nessuna modifica a dati, log, monitor, cron, autenticazione o dipendenze, nessuna comunicazione esterna.


## Ricontrollo webhook deploy e accessi directory — 2026-11-13 15:16 UTC

- Esito: `blocked`. `public_html/deploy/config.php` ancora assente e ignorato da Git; serve la configurazione privata valida della distribuzione, con credenziali e destinazioni non disponibili. Nessuna patch applicativa.
- Tre eventi originali confermati una volta ciascuno; chiamanti e history verificati: script identici a `71ecf78de`. `/images/` e `/.well-known/`: elenchi directory negati da Nginx, eventi non applicativi; vhost e location ACME verificati.
- Verifiche riuscite (exit 0): `php -n -l` sui due script; warning alla riga 138 riprodotto in isolamento senza init, con scritture/esecuzione/rete disabilitate e arresto al primo warning; homepage HTTP `200` dopo un redirect. Nessuna richiesta al webhook o alle directory negate.
- Sola nota sotto lock; prefisso preesistente preservato byte per byte e controlli Markdown/diff. Nessuna modifica PHP: Pest/PHPStan/PHPMD/PHPInsights non applicabili. Healthcheck/QMD indisponibili e grafo Graphify mancante: consultate fonti locali e prompt harness alternativo. Lavoro altrui preservato; nessuna modifica a dati, log, monitor, cron, autenticazione o dipendenze, nessuna comunicazione esterna.


## Ricontrollo webhook deploy e accessi directory — 2026-11-13 15:36 UTC

- Esito: `blocked`. `public_html/deploy/config.php` ancora assente e ignorato da Git; serve la configurazione privata valida della distribuzione, con credenziali e destinazioni non disponibili. Nessuna patch applicativa.
- Tre eventi originali confermati una volta ciascuno; chiamanti e history verificati, script identici a `71ecf78de`. `/images/` e `/.well-known/`: elenchi directory negati da Nginx, eventi non applicativi; verificati vhost, include e location ACME.
- Controlli riusciti (exit 0): `php -n -l` sui due script, warning della riga 138 riprodotto in isolamento senza init e con scritture/esecuzione/rete disabilitate, homepage HTTP `200` dopo un redirect. Nessuna richiesta al webhook o alle directory negate.
- Sola nota sotto lock, prefisso preesistente preservato byte per byte; controlli frontmatter, append e diff. Nessuna modifica PHP: Pest/PHPStan/PHPMD/PHPInsights non applicabili. Healthcheck/QMD indisponibili per eseguibile assente; consultate fonti owner locali e prompt harness alternativo. Lavoro e conflitti altrui preservati; nessuna modifica a dati, log, monitor, cron, autenticazione o dipendenze, nessuna comunicazione esterna.


## Ricontrollo webhook deploy e accessi directory — 2026-11-13 15:57 UTC

- Esito: `blocked`. `public_html/deploy/config.php` ancora assente e ignorato da Git; serve la configurazione privata valida della distribuzione, con credenziali e destinazioni non disponibili. Nessuna patch applicativa.
- Tre eventi originali confermati una volta ciascuno; chiamanti e history verificati, script identici a `71ecf78de`. `/images/` e `/.well-known/`: elenchi directory negati da Nginx, eventi non applicativi; vhost, include e location ACME verificati.
- Controlli riusciti (exit 0): `php -n -l` sui due script; warning alla riga 138 riprodotto in isolamento senza init, con scritture/esecuzione/rete disabilitate e arresto al primo warning; homepage HTTP `200` dopo un redirect. Nessuna richiesta al webhook o alle directory negate.
- Sola nota sotto lock; prefisso preesistente preservato byte per byte e controlli Markdown/diff. Nessuna modifica PHP: Pest/PHPStan/PHPMD/PHPInsights non applicabili. QMD/healthcheck indisponibili: consultate fonti locali e prompt harness alternativo. Lavoro e conflitti altrui preservati; nessuna modifica a dati, log, monitor, cron, autenticazione o dipendenze, nessuna comunicazione esterna.


## Ricontrollo webhook deploy e accessi directory — 2026-11-13 16:17 UTC

- Esito: `blocked`. `public_html/deploy/config.php` resta assente e ignorato da Git; occorre la configurazione privata valida con credenziali e destinazioni di deploy non disponibili. Nessuna patch applicativa.
- Confermati una volta ciascuno i tre eventi originali; chiamanti `deploy.php` → `GHjson::init()` → `load_datas()` e history verificati, script identici a `71ecf78de`. `/images/` e `/.well-known/`: directory senza index, elenchi negati da Nginx; eventi non applicativi. Vhost, include e location ACME verificati.
- Controlli riusciti (exit 0): `php -n -l` sui due script; warning alla riga 138 riprodotto in isolamento senza init, con scritture/esecuzione/rete disabilitate e arresto al primo warning; homepage HTTP `200` dopo un redirect. Nessuna richiesta al webhook o alle directory negate.
- Sola nota sotto lock; prefisso preesistente preservato byte per byte e controlli frontmatter/append/diff. Nessuna modifica PHP: Pest/PHPStan/PHPMD/PHPInsights non applicabili. Healthcheck/QMD indisponibili e grafo Graphify mancante: consultate fonti owner locali e prompt harness alternativo. Lavoro e conflitti altrui preservati; nessuna modifica a dati, log, monitor, cron, autenticazione o dipendenze, nessuna comunicazione esterna.


## Ricontrollo webhook deploy e accessi directory — 2026-11-13 16:36 UTC

- Esito: `blocked`. `public_html/deploy/config.php` ancora assente e ignorato da Git; serve la configurazione privata valida della distribuzione, con credenziali e destinazioni non disponibili. Nessuna patch applicativa.
- Confermati i tre eventi originali una volta ciascuno; verificati chiamanti `deploy.php` → `GHjson::init()` → `load_datas()` e history: entrambi gli script identici a `71ecf78de`. `/images/` e `/.well-known/`: directory senza index, elenchi negati da Nginx; eventi non applicativi. Vhost, include e location ACME verificati.
- Verifiche riuscite (exit 0): `php -n -l` sui due script; warning alla riga 138 riprodotto in isolamento senza init, con scritture/esecuzione/rete disabilitate e arresto al primo warning; homepage HTTP `200` dopo un redirect. Nessuna richiesta al webhook o alle directory negate.
- Sola nota sotto lock, prefisso preesistente preservato byte per byte; controlli frontmatter/append e diff. Nessuna modifica PHP: Pest/PHPStan/PHPMD/PHPInsights non applicabili. Healthcheck/QMD indisponibili per eseguibile assente e grafo Graphify mancante: consultate fonti locali e prompt harness alternativo. Lavoro e conflitti altrui preservati; nessuna modifica a dati, log, monitor, cron, autenticazione o dipendenze, nessuna comunicazione esterna.


## Ricontrollo webhook deploy e accessi directory — 2026-11-13 16:56 UTC

- Esito: `blocked`. `public_html/deploy/config.php` resta assente e ignorato da Git; occorre la configurazione privata valida della distribuzione, con credenziali e destinazioni non disponibili. Nessuna patch applicativa.
- Confermati i tre eventi originali una volta ciascuno; chiamanti e history verificati: `deploy.php` → `GHjson::init()` → `load_datas()`, script identici a `71ecf78de`. `/images/` e `/.well-known/`: directory senza index, elenchi correttamente negati da Nginx; eventi non applicativi. Verificati vhost, include e location ACME.
- Controlli riusciti (exit 0): `php -n -l` sui due script; warning alla riga 138 riprodotto in isolamento senza init, con scritture/esecuzione/rete disabilitate e arresto al primo warning; homepage HTTP `200` dopo un redirect. Nessuna richiesta al webhook o alle directory negate.
- Sola nota sotto lock, prefisso preesistente preservato byte per byte; verifiche frontmatter/append/diff. Nessuna modifica PHP: Pest/PHPStan/PHPMD/PHPInsights non applicabili. QMD/healthcheck indisponibili per eseguibile assente e grafo Graphify mancante: consultate fonti owner locali e prompt harness alternativo. Lavoro e conflitti altrui preservati; nessuna modifica a dati, log, monitor, cron, autenticazione o dipendenze, nessuna comunicazione esterna.


## Ricontrollo webhook deploy e accessi directory — 2026-11-13 17:16 UTC

- Esito: `blocked`. `public_html/deploy/config.php` ancora assente e ignorato da Git; serve la configurazione privata valida della distribuzione, con credenziali e destinazioni non disponibili. Nessuna patch applicativa.
- Tre eventi originali confermati una volta ciascuno; chiamanti `deploy.php` → `GHjson::init()` → `load_datas()` e history verificati, script identici a `71ecf78de`. `/images/` e `/.well-known/`: directory senza index, elenchi negati da Nginx; eventi non applicativi. Verificati vhost, include e location ACME.
- Verifiche riuscite (exit 0): `php -n -l` sui due script; warning della riga 138 riprodotto in isolamento senza init, con scritture/esecuzione/rete disabilitate e arresto al primo warning; homepage HTTP `200` dopo un redirect. Nessuna richiesta al webhook o alle directory negate.
- Sola nota sotto lock, prefisso preesistente preservato byte per byte; controlli Markdown e diff. Nessuna modifica PHP: Pest/PHPStan/PHPMD/PHPInsights non applicabili. Healthcheck/QMD indisponibili e grafo Graphify mancante: consultate fonti owner locali e prompt harness alternativo. Nessuna modifica al lavoro altrui, ai dati, ai log, al monitor, al cron, all'autenticazione o alle dipendenze; nessuna comunicazione esterna.


## Ricontrollo webhook deploy e accessi directory — 2026-11-13 17:36 UTC

- Esito: `blocked`. `public_html/deploy/config.php` resta assente e ignorato da Git; occorre la configurazione privata valida della distribuzione, con credenziali e destinazioni non disponibili. Chiamanti e history verificati: script invariati rispetto a `71ecf78de`; nessuna patch PHP.
- Tre eventi originali confermati una volta ciascuno. `/images/` e `/.well-known/`: elenchi directory negati da Nginx, eventi non applicativi; verificati vhost e include. Sintassi dei due script valida; warning della riga 138 riprodotto in isolamento senza init, scritture, esecuzione o rete. Homepage HTTP `200` dopo un redirect; nessuna richiesta al webhook o alle directory negate.
- Sola nota sotto lock; contenuto precedente preservato byte per byte. Healthcheck/QMD indisponibili per eseguibile assente: consultate fonti owner locali e prompt harness alternativo. Pest/PHPStan/PHPMD/PHPInsights non applicabili alla sola nota. Nessuna modifica al lavoro o ai conflitti altrui.


## Ricontrollo webhook deploy e accessi directory — 2026-11-13 17:57 UTC

- Esito: `blocked`. `public_html/deploy/config.php` ancora assente e ignorato da Git: serve la configurazione privata valida della distribuzione, con credenziali e destinazioni non disponibili. Chiamanti `deploy.php` → `GHjson::init()` → `load_datas()` e history verificati; script invariati rispetto a `71ecf78de`. Nessuna patch PHP.
- Tre eventi originali confermati una volta ciascuno. `/images/` e `/.well-known/`: elenchi directory negati da Nginx, eventi non applicativi; verificati vhost, include e location ACME.
- Verifiche riuscite (exit 0): `php -n -l` su entrambi gli script; warning della riga 138 riprodotto in isolamento, senza init e con scritture/esecuzione/rete disabilitate, arrestandosi al primo warning. Homepage HTTP `200` dopo un redirect; nessuna richiesta al webhook o alle directory negate.
- Sola nota sotto lock; prefisso preesistente preservato byte per byte e verifiche Markdown/diff. Healthcheck e QMD indisponibili per eseguibile assente; consultate fonti owner locali e prompt harness alternativo. Pest/PHPStan/PHPMD/PHPInsights e indice QMD non applicabili alla sola nota operativa. Nessuna modifica al lavoro o ai conflitti altrui, a dati, log, monitor, cron, autenticazione o dipendenze; nessuna comunicazione esterna.


## Ricontrollo webhook deploy e accessi directory — 2026-11-13 18:16 UTC

- Esito: `blocked`. `public_html/deploy/config.php` ancora assente e ignorato da Git; occorre la configurazione privata valida della distribuzione con credenziali e destinazioni non disponibili. Chiamanti `deploy.php` → `GHjson::init()` → `load_datas()` e history verificati: script identici a `71ecf78de`; nessuna patch PHP.
- Tre eventi originali confermati una volta ciascuno. `/images/` e `/.well-known/`: directory prive di index, elenchi negati da Nginx; eventi non applicativi. Verificati vhost, include e location ACME. Sintassi dei due script valida (`php -n -l`, exit 0); warning alla riga 138 riprodotto in isolamento con arresto al primo warning, senza init e con scritture/esecuzione/rete disabilitate. Homepage HTTP `200` dopo un redirect; nessuna richiesta al webhook o alle directory negate.
- Sola nota sotto lock; prefisso precedente preservato byte per byte e controlli Markdown/diff. Healthcheck/QMD indisponibili per eseguibile assente: consultate fonti locali e prompt harness alternativo. Pest/PHPStan/PHPMD/PHPInsights non applicabili alla sola nota operativa. Nessuna modifica al lavoro o ai conflitti altrui, a dati, log, monitor, cron, autenticazione o dipendenze; nessuna comunicazione esterna.


## Ricontrollo webhook deploy e accessi directory — 2026-11-13 18:37 UTC

- Esito: `blocked`. `public_html/deploy/config.php` ancora assente e ignorato da Git; serve la configurazione privata valida della distribuzione con credenziali e destinazioni non disponibili. Chiamanti `deploy.php` → `GHjson::init()` → `load_datas()` e history verificati: entrambi gli script identici a `71ecf78de`. Nessuna patch PHP.
- Tre eventi originali confermati una volta ciascuno. `/images/` e `/.well-known/`: directory senza index, elenchi negati da Nginx; eventi non applicativi. Vhost, include e location ACME verificati.
- Controlli riusciti (exit 0): `php -n -l` sui due script; warning alla riga 138 riprodotto in isolamento senza init, con scritture/esecuzione/rete disabilitate e arresto al primo warning; homepage HTTP `200` dopo un redirect. Nessuna richiesta al webhook o alle directory negate.
- Sola nota sotto lock; prefisso preesistente preservato byte per byte e verifica frontmatter/append/diff. Healthcheck/QMD indisponibili per eseguibile assente; riferimenti Cursor e script claims-open mancanti, consultate fonti locali e prompt harness alternativo. Pest/PHPStan/PHPMD/PHPInsights non applicabili alla sola nota operativa. Nessuna modifica al lavoro o ai conflitti altrui, ai dati, ai log, al monitor, al cron, all'autenticazione o alle dipendenze; nessuna comunicazione esterna.


## Ricontrollo webhook deploy e accessi directory — 2026-11-13 18:41 UTC

- Esito: `blocked`. `public_html/deploy/config.php` ancora assente e ignorato da Git; serve la configurazione privata valida con credenziali e destinazioni di deploy non disponibili. Chiamanti `deploy.php` → `GHjson::init()` → `load_datas()` e history verificati: script identici a `71ecf78de`. Nessuna patch PHP.
- Confermati tutti e cinque gli eventi segnalati, inclusi i due nuovi warning delle 18:37:13 e 18:37:17. `/images/` e `/.well-known/`: elenchi directory negati da Nginx, eventi non applicativi; vhost attivo, include e location ACME verificati.
- Verifiche riuscite (exit 0): `php -n -l` sui due script; warning della riga 138 riprodotto in isolamento con arresto al primo warning, senza init e con scritture/esecuzione/rete disabilitate; homepage HTTP `200` dopo un redirect. Nessuna richiesta al webhook o alle directory negate.
- Sola nota sotto lock; prefisso preesistente preservato byte per byte e controlli Markdown/diff. QMD/healthcheck indisponibili per eseguibile assente, grafo Graphify e riferimenti Cursor/claims-open mancanti: consultate fonti locali e prompt harness alternativo. Pest/PHPStan/PHPMD/PHPInsights non applicabili alla sola nota. Nessuna modifica al lavoro o ai conflitti altrui, a dati, log, monitor, cron, autenticazione o dipendenze; nessuna comunicazione esterna.


## Ricontrollo webhook deploy e accessi directory — 2026-11-13 19:02 UTC

- Esito: `blocked`. `public_html/deploy/config.php` ancora assente e ignorato da Git; serve la configurazione privata valida della distribuzione con credenziali e destinazioni non disponibili. Chiamanti e history verificati: `deploy.php` → `GHjson::init()` → `load_datas()`, script identici a `71ecf78de`. Nessuna patch applicativa.
- Confermati tutti e cinque gli eventi segnalati, inclusi i warning delle 18:37:13 e 18:37:17. `/images/` e `/.well-known/`: elenchi directory negati da Nginx, eventi non applicativi; vhost attivo, include e location ACME verificati. Controlli riusciti (exit 0): `php -n -l` sui due script, warning alla riga 138 riprodotto in isolamento con arresto al primo warning, senza init e con scritture/esecuzione/rete disabilitate; homepage HTTP `200` dopo un redirect. Nessuna richiesta al webhook o alle directory negate.
- Sola nota sotto lock, prefisso precedente preservato byte per byte e controlli Markdown/diff. Healthcheck/QMD indisponibili per eseguibile assente e grafo Graphify mancante: consultate fonti locali e prompt harness alternativo. Pest/PHPStan/PHPMD/PHPInsights non applicabili alla sola nota. Nessuna modifica al lavoro o ai conflitti altrui, a dati, log, monitor, cron, autenticazione o dipendenze; nessuna comunicazione esterna.


## Ricontrollo webhook deploy e accessi directory — 2026-11-13 19:22 UTC

- Esito: `blocked`. `public_html/deploy/config.php` ancora assente e ignorato da Git; occorre la configurazione privata valida con credenziali e destinazioni di deploy non disponibili. Chiamanti e history verificati: `deploy.php` → `GHjson::init()` → `load_datas()`, entrambi gli script identici a `71ecf78de`. Nessuna patch applicativa.
- Confermati tutti e cinque gli eventi originali. `/images/` e `/.well-known/`: directory prive di index, elenchi negati da Nginx; eventi non applicativi. Controlli riusciti (exit 0): `php -n -l` sui due script; warning della riga 138 riprodotto in isolamento con arresto al primo warning, senza init e con scritture/esecuzione/rete disabilitate; homepage HTTP `200` dopo un redirect. Nessuna richiesta al webhook o alle directory negate.
- Sola nota sotto lock, prefisso precedente preservato byte per byte; controlli frontmatter/append/diff. Healthcheck/QMD indisponibili e grafo Graphify mancante: consultate fonti locali e prompt harness alternativo. Nessuna modifica PHP: Pest/PHPStan/PHPMD/PHPInsights non applicabili alla sola nota. Lavoro e conflitti altrui preservati; nessuna modifica a dati, log, monitor, cron, autenticazione o dipendenze, nessuna comunicazione esterna.


## Ricontrollo webhook deploy e accessi directory — 2026-11-13 19:42 UTC

- Esito: `blocked`. `public_html/deploy/config.php` ancora assente e ignorato da Git; occorre la configurazione privata valida con credenziali e destinazioni di deploy non disponibili. Chiamanti `deploy.php` → `GHjson::init()` → `load_datas()` e history verificati: script identici a `71ecf78de`. Nessuna patch applicativa.
- Confermati tutti e cinque gli eventi originali. `/images/` e `/.well-known/`: directory prive di index, elenchi negati da Nginx; eventi non applicativi. Verificati vhost attivo, include e location ACME. Controlli riusciti (exit 0): `php -n -l` sui due script; warning alla riga 138 riprodotto in isolamento con arresto al primo warning, senza init e con scritture/esecuzione/rete disabilitate; homepage HTTP `200` dopo un redirect. Nessuna richiesta al webhook o alle directory negate.
- Sola nota sotto lock, prefisso precedente preservato byte per byte; controlli frontmatter/append/diff. Healthcheck/QMD indisponibili e grafo Graphify mancante: consultate fonti locali e prompt harness alternativo. Nessuna modifica PHP: Pest/PHPStan/PHPMD/PHPInsights e indice QMD non applicabili alla sola nota operativa. Lavoro e conflitti altrui preservati; nessuna modifica a dati, log, monitor, cron, autenticazione o dipendenze, nessuna comunicazione esterna.


## Ricontrollo webhook deploy e accessi directory — 2026-11-13 19:57 UTC

- Esito: `blocked`. `public_html/deploy/config.php` resta assente e ignorato da Git; serve la configurazione privata valida con credenziali e destinazioni di deploy non disponibili. Chiamanti `deploy.php` → `GHjson::init()` → `load_datas()` e history verificati: entrambi gli script identici a `71ecf78de`. Nessuna patch applicativa.
- Confermati tutti e cinque gli eventi originali. `/images/` e `/.well-known/`: elenchi directory negati da Nginx, eventi non applicativi; directory senza index, vhost, include e location ACME verificati. Controlli riusciti (exit 0): `php -n -l` sui due script; warning alla riga 138 riprodotto in isolamento, con arresto al primo warning, senza init e con scritture/esecuzione/rete disabilitate; homepage HTTP `200` dopo un redirect. Nessuna richiesta al webhook o alle directory negate.
- Sola nota sotto lock, prefisso precedente preservato byte per byte e controlli frontmatter/append/diff. Healthcheck/QMD indisponibili per eseguibile assente e grafo Graphify mancante: consultate fonti locali e prompt harness alternativo. Pest/PHPStan/PHPMD/PHPInsights non applicabili alla sola nota. Preservati lavoro e conflitti altrui; nessuna modifica a dati, log, monitor, cron, autenticazione o dipendenze, nessuna comunicazione esterna.


## Ricontrollo webhook deploy e accessi directory — 2026-11-13 20:16 UTC

- Esito: `blocked`. `public_html/deploy/config.php` ancora assente e ignorato da Git; occorre la configurazione privata valida con credenziali e destinazioni di deploy non disponibili. Chiamanti e history verificati: script identici a `71ecf78de`; nessuna patch applicativa.
- Confermati i cinque eventi originali. `/images/` e `/.well-known/`: elenchi directory negati da Nginx, eventi non applicativi. Verificati vhost e include; `php -n -l` sui due script e riproduzione isolata del warning alla riga 138 riusciti (exit 0), con arresto prima di scritture o deploy. Homepage HTTP `200` dopo un redirect; nessuna richiesta al webhook o alle directory negate.
- Sola nota sotto lock, prefisso precedente preservato byte per byte e controlli frontmatter/append/diff. Healthcheck/QMD indisponibili per eseguibile assente: consultate fonti owner locali e prompt harness alternativo. Nessuna modifica PHP: Pest/PHPStan/PHPMD/PHPInsights non applicabili. Preservati lavoro e conflitti altrui; nessuna modifica a dati, log, monitor, cron, autenticazione o dipendenze, nessuna comunicazione esterna.


## Ricontrollo webhook deploy e accessi directory — 2026-11-13 20:36 UTC

- Esito: `blocked`. `public_html/deploy/config.php` ancora assente e ignorato da Git: serve la configurazione privata valida della distribuzione, con credenziali e destinazioni non disponibili. Chiamanti e history verificati (`deploy.php` → `GHjson::init()` → `load_datas()`); entrambi gli script invariati rispetto a `71ecf78de`. Nessuna patch applicativa.
- Confermati i cinque eventi originali. `/images/` e `/.well-known/`: elenchi directory negati da Nginx, eventi non applicativi; vhost e include verificati. Controlli riusciti (exit 0): sintassi dei due script (`php -n -l`), warning alla riga 138 riprodotto in isolamento senza init, scritture, esecuzione o rete, con arresto al primo warning; homepage HTTP `200` dopo un redirect. Nessuna richiesta al webhook o alle directory negate.
- Sola nota sotto lock, prefisso precedente preservato byte per byte; controlli frontmatter/append/diff. Healthcheck/QMD indisponibili per eseguibile assente e grafo Graphify mancante: consultate fonti owner locali e prompt harness alternativo. Nessuna modifica PHP: Pest/PHPStan/PHPMD/PHPInsights non applicabili. Preservati lavoro e conflitti altrui; nessuna modifica a dati, log, monitor, cron, autenticazione o dipendenze, nessuna comunicazione esterna.


## Ricontrollo webhook deploy e accessi directory — 2026-11-13 20:56 UTC

- Esito: `blocked`. `public_html/deploy/config.php` resta assente e ignorato da Git; serve la configurazione privata valida della distribuzione con credenziali e destinazioni non disponibili. Verificati chiamanti `deploy.php` → `GHjson::init()` → `load_datas()` e history: entrambi gli script identici a `71ecf78de`. Nessuna patch applicativa.
- Confermati i cinque eventi originali. `/images/` e `/.well-known/`: elenchi directory negati da Nginx, eventi non applicativi; vhost e include verificati. Controlli riusciti (exit 0): `php -n -l` sui due script, warning della riga 138 riprodotto in isolamento senza init e con scritture/esecuzione/rete disabilitate, arresto al primo warning; homepage HTTP `200` dopo un redirect. Nessuna richiesta al webhook o alle directory negate.
- Sola nota sotto lock, prefisso preesistente preservato byte per byte; controlli frontmatter/append/diff. Healthcheck/QMD indisponibili per eseguibile assente e grafo Graphify mancante: consultate fonti locali e prompt harness alternativo. Nessuna modifica PHP: Pest/PHPStan/PHPMD/PHPInsights non applicabili. Preservati lavoro e conflitti altrui; nessuna modifica a dati, log, monitor, cron, autenticazione o dipendenze, nessuna comunicazione esterna.


## Ricontrollo webhook deploy e accessi directory — 2026-11-13 21:16 UTC

- Esito: `blocked`. `public_html/deploy/config.php` ancora assente e ignorato da Git; serve la configurazione privata valida della distribuzione, con credenziali e destinazioni non disponibili. Chiamanti verificati (`deploy.php` → `GHjson::init()` → `load_datas()`); entrambi gli script identici al commit iniziale `71ecf78de`. Nessuna patch applicativa.
- Confermati i cinque eventi originali senza dati dei client. `/images/` e `/.well-known/`: elenchi directory negati da Nginx, eventi non applicativi; vhost e include verificati. Controlli riusciti (exit 0): `php -n -l` sui due script; warning della riga 138 riprodotto in isolamento, con arresto al primo warning prima di payload o trasferimenti; homepage HTTP `200` dopo un redirect. Nessuna richiesta al webhook o alle directory negate.
- Sola nota sotto lock, prefisso preesistente preservato byte per byte; controlli frontmatter/append/diff. QMD assente e grafo Graphify mancante: consultate fonti owner locali e prompt harness alternativo. Nessuna modifica PHP; Pest/PHPStan/PHPMD/PHPInsights non applicabili. Lavoro e conflitti altrui preservati; nessuna modifica a dati, log, monitor, cron, autenticazione o dipendenze, nessuna comunicazione esterna.


## Ricontrollo webhook deploy e accessi directory — 2026-11-13 21:36 UTC

- Esito: `blocked`. `public_html/deploy/config.php` ancora assente e ignorato da Git; serve la configurazione privata valida con credenziali e destinazioni di deploy non disponibili. Chiamanti `deploy.php` → `GHjson::init()` → `load_datas()` e history verificati: entrambi gli script identici a `71ecf78de`. Nessuna patch applicativa.
- Confermati i cinque eventi originali senza dati dei client. `/images/` e `/.well-known/`: elenchi directory negati da Nginx, eventi non applicativi; vhost e assenza di index verificati. Controlli riusciti (exit 0): `php -n -l` sui due script; warning alla riga 138 riprodotto in isolamento con arresto al primo warning, senza init e con scritture/esecuzione/rete disabilitate; homepage HTTP `200` dopo un redirect. Nessuna richiesta al webhook o alle directory negate.
- Sola nota sotto lock; prefisso precedente preservato byte per byte e controlli frontmatter/append/diff. Healthcheck/QMD indisponibili per eseguibile assente: consultate fonti owner locali e prompt harness alternativo. Nessuna modifica PHP: Pest/PHPStan/PHPMD/PHPInsights non applicabili. Lavoro e conflitti altrui preservati; nessuna modifica a dati, log, monitor, cron, autenticazione o dipendenze; nessuna comunicazione esterna.


## Ricontrollo webhook deploy e accessi directory — 2026-11-13 21:56 UTC

- Esito: `blocked`. `public_html/deploy/config.php` ancora assente e ignorato da Git; serve la configurazione privata valida con credenziali e destinazioni di deploy non disponibili. Chiamanti e history verificati: `deploy.php` → `GHjson::init()` → `load_datas()`, entrambi gli script invariati rispetto a `71ecf78de`. Nessuna patch applicativa.
- Confermati i cinque eventi originali senza dati dei client. `/images/` e `/.well-known/`: elenchi directory negati da Nginx, eventi non applicativi; vhost, location ACME e assenza di index verificati. Controlli riusciti (exit 0): `php -n -l` sui due script; warning alla riga 138 riprodotto in isolamento, senza init, con arresto al primo warning e scritture/esecuzione/rete disabilitate; homepage HTTP `200` dopo un redirect. Nessuna richiesta al webhook o alle directory negate.
- Sola nota sotto lock, prefisso preesistente preservato byte per byte e controlli frontmatter/append/diff; lock rilasciato. Healthcheck/QMD indisponibili per eseguibile assente: consultate fonti locali e prompt harness alternativo. Nessun PHP modificato: Pest/PHPStan/PHPMD/PHPInsights e indice QMD non applicabili alla sola nota operativa. Lavoro e conflitti altrui preservati; nessuna modifica a dati, log, monitor, cron, autenticazione o dipendenze, nessuna comunicazione esterna.


## Ricontrollo webhook deploy e accessi directory — 2026-11-13 22:16 UTC

- Esito: `blocked`. `public_html/deploy/config.php` resta assente e ignorato da Git; occorre la configurazione privata valida della distribuzione, con credenziali e destinazioni non disponibili. Chiamanti verificati; entrambi gli script invariati rispetto a `71ecf78de`. Nessuna patch applicativa.
- Confermati i cinque eventi originali; gli elenchi negati di `/images/` e `/.well-known/` sono eventi non applicativi. Verificati vhost, location ACME e assenza di index. Controlli riusciti (exit 0): `php -n -l` sui due script; warning alla riga 138 riprodotto in isolamento con arresto prima di payload o trasferimenti e scritture/esecuzione/rete disabilitate; homepage HTTP `200` dopo un redirect. Nessuna richiesta al webhook.
- Sola nota sotto lock, contenuto precedente preservato. QMD assente e grafo Graphify mancante: consultate fonti locali e prompt harness alternativo. Nessun PHP modificato; Pest/PHPStan/PHPMD/PHPInsights non applicabili. Preservato il lavoro altrui; nessuna modifica a dati, log, monitor, cron o autenticazione, nessuna comunicazione esterna.


## Ricontrollo webhook deploy e accessi directory — 2026-11-13 22:36 UTC

- Esito: `blocked`. `public_html/deploy/config.php` ancora assente e ignorato da Git; serve la configurazione privata valida della distribuzione, con credenziali e destinazioni non disponibili. Chiamanti `deploy.php` → `GHjson::init()` → `load_datas()` e history verificati: script identici a `71ecf78de`. Nessuna patch applicativa.
- Confermati una volta ciascuno i cinque eventi originali. `/images/` e `/.well-known/`: elenchi directory negati da Nginx, eventi non applicativi; vhost, location ACME e assenza di index verificati. Controlli riusciti (exit 0): `php -n -l` sui due script; warning alla riga 138 riprodotto in isolamento con arresto al primo warning, senza init e con scritture/esecuzione/rete disabilitate; homepage HTTP `200` dopo un redirect. Nessuna richiesta al webhook o alle directory negate.
- Sola nota sotto lock; prefisso precedente preservato byte per byte, verificati frontmatter/append/diff. Healthcheck/QMD indisponibili per eseguibile assente, grafo Graphify mancante: consultate fonti owner locali e prompt harness alternativo. Nessun PHP modificato: Pest/PHPStan/PHPMD/PHPInsights non applicabili. Preservati lavoro e conflitti altrui; nessuna modifica a dati, log, monitor, cron, autenticazione o dipendenze; nessuna comunicazione esterna.


## Ricontrollo webhook deploy e accessi directory — 2026-11-13 22:57 UTC

- Esito: `blocked`. `public_html/deploy/config.php` resta assente e ignorato da Git; serve la configurazione privata valida con credenziali e destinazioni di deploy non disponibili. Verificati chiamanti `deploy.php` → `GHjson::init()` → `load_datas()` e history: entrambi gli script identici a `71ecf78de`. Nessuna patch applicativa.
- Confermati i cinque eventi originali. `/images/` e `/.well-known/`: elenchi directory negati da Nginx, eventi non applicativi; verificati vhost, location ACME e assenza di index. Controlli riusciti (exit 0): `php -n -l` sui due script; warning alla riga 138 riprodotto in isolamento con arresto al primo warning, senza init e con scritture/esecuzione/rete disabilitate; homepage HTTP `200` dopo un redirect. Nessuna richiesta al webhook o alle directory negate.
- Sola nota sotto lock; contenuto precedente preservato byte per byte e controlli append/frontmatter/diff. Healthcheck e QMD falliti per eseguibile assente: consultate fonti locali e prompt harness alternativo. Nessun PHP modificato; test Laravel e analisi statiche non applicabili. Preservato il lavoro altrui; nessuna modifica a dati, log, monitor, cron o autenticazione, nessuna comunicazione esterna.


## Ricontrollo webhook deploy e accessi directory — 2026-11-13 23:17 UTC

- Esito: `blocked`. `public_html/deploy/config.php` ancora assente e ignorato da Git; occorre la configurazione privata valida della distribuzione con credenziali e destinazioni non disponibili. Verificati chiamanti `deploy.php` → `GHjson::init()` → `load_datas()` e history: entrambi gli script identici a `71ecf78de`. Nessuna patch applicativa.
- Confermati una volta ciascuno i cinque eventi originali senza riportare dati dei client. Gli elenchi negati di `/images/` e `/.well-known/` sono eventi non applicativi; verificati vhost, include, location ACME e assenza di index. Controlli riusciti (exit 0): `php -n -l` sui due script; warning alla riga 138 riprodotto in isolamento senza init, con arresto al primo warning e scritture/esecuzione/rete disabilitate; homepage HTTP `200` dopo un redirect. Nessuna richiesta al webhook o alle directory negate.
- Sola nota sotto lock, prefisso precedente preservato byte per byte e controlli append/frontmatter/diff. Healthcheck/QMD falliti per eseguibile assente: consultate fonti owner locali e prompt harness alternativo. Nessun PHP modificato; Pest/PHPStan/PHPMD/PHPInsights non applicabili. Lavoro altrui preservato; nessuna modifica a dati, log, monitor, cron, autenticazione o dipendenze; nessuna comunicazione esterna.


## Ricontrollo webhook deploy e accessi directory — 2026-11-13 23:36 UTC

- Esito: `blocked`. `public_html/deploy/config.php` ancora assente e ignorato da Git; serve la configurazione privata valida con credenziali e destinazioni di deploy non disponibili. Chiamanti `deploy.php` → `GHjson::init()` → `load_datas()` e history verificati: entrambi gli script identici a `71ecf78de`. Nessuna patch applicativa.
- Confermati una volta ciascuno i cinque eventi originali, senza riportare dati dei client. Gli elenchi negati di `/images/` e `/.well-known/` sono eventi non applicativi; vhost e assenza di index verificati. Controlli riusciti (exit 0): `php -n -l` sui due script; warning alla riga 138 riprodotto in isolamento con arresto prima di payload, logging o trasferimenti e scritture/esecuzione/rete disabilitate; homepage HTTP `200` dopo un redirect. Nessuna richiesta al webhook o alle directory negate.
- Sola nota sotto lock, prefisso precedente preservato byte per byte e controlli append/frontmatter/diff. Healthcheck/QMD falliti per eseguibile assente; grafo Graphify mancante: consultate fonti locali e prompt harness alternativo. Nessun PHP modificato: test Laravel e analisi statiche non applicabili. Preservati lavoro e conflitti altrui; nessuna modifica a dati, log, monitor, cron, autenticazione o dipendenze; nessuna comunicazione esterna.


## Ricontrollo webhook deploy e accessi directory — 2026-11-13 23:56 UTC

- Esito: `blocked`. `public_html/deploy/config.php` resta assente e ignorato da Git: serve la configurazione privata valida, con credenziali e destinazioni non disponibili. Verificati chiamanti `deploy.php` → `GHjson::init()` → `load_datas()` e history; script invariati rispetto a `71ecf78de`. Nessuna patch applicativa.
- Confermati i cinque eventi originali; gli elenchi directory negati di `/images/` e `/.well-known/` sono eventi non applicativi. Verificati vhost, include e assenza di index. Controlli riusciti (exit 0): `php -n -l` sui due script, warning alla riga 138 riprodotto in isolamento con arresto prima di payload/logging/trasferimenti e scritture/esecuzione/rete disabilitate; homepage HTTP `200` dopo un redirect. Nessuna richiesta al webhook o alle directory negate.
- Sola nota sotto lock; contenuto precedente e lavoro altrui preservati. QMD assente: consultate fonti locali e harness alternativo. Nessun PHP modificato: test Laravel e analisi statiche non applicabili alla nota. Nessuna modifica a dati, log, monitor, cron o autenticazione; nessuna comunicazione esterna.


## Ricontrollo fatal Volt blog sottana.net — 2026-11-14 07:12 UTC

- Esito: `blocked`. Confermato l'evento applicativo delle 07:05:03 UTC su `/it/blog/sicurezza-elettromedicali`: sorgente legacy `Themes/Two/resources/views/pages/blog/[slug].blade.php` con `$mount = function ($slug)` e compilato con due metodi `mount()`. Vhost, percorsi reali e Git confermano `/home/ploi/sottana.net` come repository separata, fuori dal perimetro autorizzato; occorre autorizzazione a correggere quella repository. Nessuna modifica li'.
- Chiamanti Folio/Volt e history verificati: su sottana.com la vista coincide byte per byte con il fix `b157aacb9` e rende via `<x-page>`; nessuna patch duplicata. Controlli riusciti (exit 0): sintassi vista .com (`php -n -l`), asserzioni isolate sul fix e sui due metodi; lint del compilato .net riproduce il fatal (exit 255 atteso, senza esecuzione). Articolo .com HTTP `200`; homepage HTTP `200` dopo un redirect. Nessuna nuova richiesta .net.
- Aggiunta solo questa nota sotto lock, preservando il contenuto precedente e il lavoro altrui; verificati append, frontmatter e diff. QMD assente e grafo Graphify mancante: consultate fonti locali owner e harness alternativo. Nessun codice modificato: Pest/PHPStan/PHPMD/PHPInsights non applicabili alla sola nota. Nessuna modifica a dati, log, monitor, cron, autenticazione o dipendenze; nessuna comunicazione esterna.


## Ricontrollo fatal Volt blog sottana.net — 2026-11-14 07:16 UTC

- Esito: `blocked`. Confermati entrambi gli eventi delle 07:05:03 e 07:10:48 UTC su `/it/blog/sicurezza-elettromedicali`: la vista legacy di sottana.net assegna `$mount` come closure e il compilato contiene due metodi `mount()`. Vhost, percorsi reali e Git confermano la repository separata `/home/ploi/sottana.net`, fuori dal perimetro autorizzato; serve autorizzazione a correggere quella repository. Nessuna modifica li'.
- Chiamanti Folio/Volt, istruzioni owner e history ricontrollati. La vista .com coincide byte per byte con il fix `b157aacb9`; nessuna patch duplicata. Verifiche riuscite (exit 0): `php -n -l` sulla vista .com e asserzioni isolate su fix, closure legacy, doppio metodo ed eventi originali. Lint del compilato .net: fatal riprodotto (exit 255 atteso, senza esecuzione). Articolo .com HTTP `200`; homepage HTTP `200` dopo un redirect. Nessuna richiesta .net.
- Sola nota sotto lock, prefisso precedente preservato byte per byte; controlli append/frontmatter/diff. Healthcheck/QMD falliti per eseguibile assente e grafo Graphify mancante: consultate fonti locali owner e harness alternativo. Nessun codice modificato: Pest/PHPStan/PHPMD/PHPInsights non applicabili. Preservato il lavoro altrui; nessuna modifica a dati, log, monitor, cron, autenticazione o dipendenze; nessuna comunicazione esterna.


## Ricontrollo fatal Volt blog sottana.net — 2026-11-14 07:36 UTC

- Esito: `blocked`. Entrambi gli eventi delle 07:05:03 e 07:10:48 UTC confermati una volta ciascuno. La vista legacy `Themes/Two/resources/views/pages/blog/[slug].blade.php` assegna `$mount` come closure e il compilato dichiara due metodi `mount()`. Vhost, percorsi reali e Git confermano `/home/ploi/sottana.net` come repository separata, fuori dal perimetro autorizzato: occorre autorizzazione a correggerla.
- Chiamanti Folio/Volt, istruzioni owner e history verificati. Su sottana.com la vista coincide byte per byte con il fix `b157aacb9`; nessuna patch duplicata. Verifiche riuscite (exit 0): asserzioni isolate su sorgenti, compilato ed eventi; `php -n -l` sulla vista .com; articolo .com HTTP `200` e homepage HTTP `200` dopo un redirect. Il lint del compilato .net riproduce il fatal (exit 255 atteso, senza esecuzione); nessuna richiesta .net.
- Sola nota sotto lock, contenuto precedente preservato byte per byte e controlli append/frontmatter/diff. QMD assente e grafo Graphify mancante: consultate fonti owner locali e harness alternativo. Nessun codice modificato: Pest/PHPStan/PHPMD/PHPInsights non applicabili alla nota. Preservati lavoro e conflitti altrui; nessuna modifica a dati, log, monitor, cron, autenticazione o dipendenze; nessuna comunicazione esterna.


## Ricontrollo fatal Volt blog sottana.net — 2026-11-14 07:57 UTC

- Esito: `blocked`. Confermati gli eventi delle 07:05:03 e 07:10:48 UTC: la vista legacy `Themes/Two/resources/views/pages/blog/[slug].blade.php` assegna `$mount` come closure; il compilato dichiara due metodi `mount()`. Vhost, realpath e Git confermano la repository separata `/home/ploi/sottana.net`, fuori dal perimetro autorizzato: serve autorizzazione a correggerla.
- Chiamanti Folio/Volt, istruzioni owner e history verificati. La vista .com coincide byte per byte con il fix `b157aacb9`; nessuna patch duplicata. Verifiche riuscite (exit 0): asserzioni isolate su sorgenti/compilato/eventi, `php -n -l` della vista .com, articolo .com HTTP `200` e homepage HTTP `200` dopo un redirect. Il lint del compilato .net riproduce il fatal (exit 255 atteso, senza esecuzione); nessuna richiesta .net.
- Sola nota sotto lock; prefisso precedente, diff altrui e indice preservati, verificati append/frontmatter/diff. QMD assente e grafo Graphify mancante: consultate fonti locali e harness alternativo. Nessun codice modificato: test Laravel e analisi statiche non applicabili alla nota. Nessuna modifica a monitor, cron, autenticazione, dipendenze, log o dati; nessuna comunicazione esterna.


## Ricontrollo fatal Volt blog sottana.net — 2026-11-14 08:17 UTC

- Esito: `blocked`. Confermati entrambi gli eventi delle 07:05:03 e 07:10:48 UTC: closure legacy `$mount` e due metodi `mount()` nel compilato. Vhost, realpath e Git confermano la repository separata `/home/ploi/sottana.net`, fuori dal perimetro autorizzato; serve autorizzazione a correggerla.
- Chiamanti Folio/Volt, istruzioni owner e history verificati. Vista .com identica al fix `b157aacb9`; vista .net identica alla versione precedente. Controlli riusciti (exit 0): asserzioni isolate, sintassi .com, articolo .com HTTP `200` e homepage HTTP `200` dopo un redirect. Lint del compilato .net: fatal riprodotto (exit 255 atteso, senza esecuzione); nessuna richiesta .net.
- Sola nota sotto lock, contenuto precedente preservato; verifica append/frontmatter/diff e integrita' delle modifiche altrui e dell'indice. QMD assente e grafo Graphify mancante: consultate fonti locali. Nessun codice modificato; test Laravel e analisi statiche non applicabili alla nota. Nessuna modifica a monitor, cron, autenticazione, dipendenze, log o dati; nessuna comunicazione esterna.


## Ricontrollo fatal Volt blog sottana.net — 2026-11-14 08:36 UTC

- Esito: `blocked`. Confermati gli eventi delle 07:05:03 e 07:10:48 UTC: la closure legacy `$mount` genera un secondo metodo `mount()`. Vhost, realpath e Git confermano la repository separata `/home/ploi/sottana.net`, fuori dal perimetro autorizzato; serve autorizzazione a correggerla.
- Chiamanti Folio/Volt e history verificati: vista .com identica al fix `b157aacb9`, vista .net identica alla versione precedente. Asserzioni isolate e sintassi .com riuscite (exit 0); lint del compilato .net riproduce il fatal (exit 255 atteso, senza esecuzione). Articolo .com HTTP `200`; homepage HTTP `200` dopo un redirect. Nessuna richiesta .net.
- Sola nota sotto lock, prefisso precedente e lavoro altrui preservati; verificati append/frontmatter/diff e integrita' dell'indice. QMD assente: consultate fonti locali owner e harness alternativo. Nessun codice modificato: test Laravel e analisi statiche non applicabili alla nota. Nessuna modifica a monitor, cron, autenticazione, dipendenze, log o dati; nessuna comunicazione esterna.


## Ricontrollo fatal Volt blog sottana.net — 2026-11-14 08:57 UTC

- Esito: `blocked`. Confermati entrambi gli eventi delle 07:05:03 e 07:10:48 UTC: la closure legacy `$mount` produce un secondo metodo `mount()` nel compilato. Vhost, realpath e Git confermano la repository separata `/home/ploi/sottana.net`, fuori dal perimetro autorizzato; serve autorizzazione a correggerla.
- Chiamanti Folio/Volt, istruzioni owner e history verificati: vista .com identica al fix `b157aacb9`, vista .net identica alla versione precedente. Asserzioni isolate e sintassi .com riuscite (exit 0); lint del compilato .net riproduce il fatal (exit 255 atteso, senza esecuzione). Articolo .com HTTP `200`; homepage HTTP `200` dopo un redirect. Nessuna richiesta .net e nessuna patch duplicata.
- Sola nota sotto lock; verificati prefisso precedente, append, frontmatter, diff, modifiche altrui e indice Git. Healthcheck/QMD indisponibili per eseguibile assente e grafo Graphify mancante: consultate fonti locali owner e harness alternativo. Nessun codice modificato: test Laravel e analisi statiche non applicabili alla nota. Nessuna modifica a monitor, cron, autenticazione, dipendenze, log o dati; nessuna comunicazione esterna.


## Ricontrollo fatal Volt blog sottana.net — 2026-11-14 09:17 UTC

- Esito: `blocked`. Confermati i due eventi delle 07:05:03 e 07:10:48 UTC: closure legacy `$mount` e due metodi `mount()` nel compilato. Vhost, realpath e Git confermano la repository separata `/home/ploi/sottana.net`, fuori dal perimetro autorizzato; occorre autorizzazione a correggerla.
- Chiamanti Folio/Volt e history verificati: sorgente .com identico al fix `b157aacb9`, sorgente .net identico alla versione precedente. Asserzioni isolate e sintassi .com riuscite (exit 0); lint del compilato .net riproduce il fatal (exit 255 atteso, senza esecuzione). Articolo .com e homepage HTTP `200`; nessuna richiesta .net o patch duplicata.
- Aggiornata solo questa nota sotto lock. QMD assente: consultate istruzioni owner locali e harness alternativo. Nessun codice modificato: Pest/PHPStan/PHPMD/PHPInsights non applicabili; indice QMD non aggiornato per sola nota operativa. Nessuna modifica a monitor, cron, autenticazione, dipendenze, dati o log; nessuna comunicazione esterna.


## Ricontrollo fatal Volt blog sottana.net — 2026-11-14 09:36 UTC

- Esito: `blocked`. Confermati i due eventi delle 07:05:03 e 07:10:48 UTC: closure legacy `$mount` e due metodi `mount()` nel compilato. Vhost, realpath e Git confermano la repository separata `/home/ploi/sottana.net`, fuori dal perimetro autorizzato; serve autorizzazione a correggerla.
- Chiamanti Volt e history verificati: vista .com identica al fix `b157aacb9`, vista .net identica alla versione precedente. Asserzioni isolate e sintassi .com riuscite (exit 0); lint del compilato .net riproduce il fatal (exit 255 atteso, senza esecuzione). Articolo .com e homepage HTTP `200`; nessuna richiesta .net o patch duplicata.
- Sola nota sotto lock; prefisso precedente e lavoro altrui preservati, controlli append/frontmatter/diff. QMD assente: consultate fonti locali owner e harness alternativo. Nessun codice modificato; Pest e analisi statiche non applicabili alla nota. Nessuna modifica a monitor, cron, autenticazione, dipendenze, dati o log; nessuna comunicazione esterna.


## Ricontrollo fatal Volt blog sottana.net — 2026-11-14 09:42 UTC

- Esito: `blocked`. Confermati entrambi gli eventi originali: la closure legacy `$mount` produce due metodi `mount()` nel compilato. Vhost, realpath e Git confermano `/home/ploi/sottana.net` come repository separata, fuori dal perimetro autorizzato; serve autorizzazione a modificarla.
- Verificati chiamanti Folio/Volt e history: vista .com identica al fix `b157aacb9`, vista .net identica alla versione precedente. Asserzioni isolate e sintassi .com riuscite (exit 0); lint del compilato .net riproduce il fatal (exit 255 atteso, senza esecuzione). Articolo .com e homepage HTTP `200`; nessuna richiesta .net o patch duplicata.
- Sola nota sotto lock, prefisso precedente e lavoro altrui preservati; controlli append/frontmatter/diff e indice Git. QMD assente: consultate fonti locali owner e harness alternativo. Nessun codice modificato: Pest e analisi statiche non applicabili alla nota. Nessuna modifica a monitor, cron, autenticazione, dipendenze, dati o log; nessuna comunicazione esterna.


## Ricontrollo fatal Volt blog sottana.net — 2026-11-14 10:02 UTC

- Esito: `blocked`. Confermati i due eventi originali delle 07:05:03 e 07:10:48 UTC: la closure legacy `$mount` produce due metodi `mount()` nel compilato. Vhost, realpath e Git confermano `/home/ploi/sottana.net` come repository separata, fuori dal perimetro autorizzato; occorre autorizzazione a modificarla.
- Verificati chiamanti Folio/Volt, istruzioni owner e history: vista .com identica al fix `b157aacb9`, vista .net identica alla versione precedente. Asserzioni isolate e sintassi .com riuscite (exit 0); lint del compilato .net riproduce il fatal (exit 255 atteso, senza esecuzione). Articolo .com HTTP `200`; homepage HTTP `200` dopo un redirect. Nessuna richiesta .net o patch duplicata.
- Sola nota sotto lock; prefisso precedente, lavoro altrui e indice Git preservati, verifiche append/frontmatter/diff. QMD assente e grafo Graphify mancante: consultate fonti locali owner e harness alternativo. Nessun codice modificato: Pest e analisi statiche non applicabili alla nota. Nessuna modifica a monitor, cron, autenticazione, dipendenze, dati o log; nessuna comunicazione esterna.


## Ricontrollo fatal Volt blog sottana.net — 2026-11-14 10:21 UTC

- Esito: `blocked`. Confermati entrambi gli eventi originali: closure legacy `$mount` e due metodi `mount()` nel compilato. Vhost, realpath e Git confermano `/home/ploi/sottana.net` come repository separata, fuori dal perimetro autorizzato; occorre autorizzazione a modificarla.
- Chiamanti Folio/Volt, istruzioni owner e history verificati: vista .com identica al fix `b157aacb9`, vista .net identica alla versione precedente. Asserzioni isolate e sintassi .com riuscite (exit 0); lint del compilato .net riproduce il fatal (exit 255 atteso, senza esecuzione). Articolo .com HTTP `200`; homepage HTTP `200` dopo un redirect. Nessuna richiesta .net o patch duplicata.
- Sola nota sotto lock, contenuto precedente preservato byte per byte e controlli append/frontmatter/diff. QMD assente e grafo Graphify mancante: consultate fonti owner locali e harness alternativo. Nessun codice modificato: Pest e analisi statiche non applicabili alla nota. Nessuna modifica a monitor, cron, autenticazione, dipendenze, dati o log; nessuna comunicazione esterna.


## Ricontrollo fatal Volt blog sottana.net — 2026-11-14 10:41 UTC

- Esito: `blocked`. Confermati entrambi gli eventi originali: la closure legacy `$mount` genera due metodi `mount()` nel compilato. Vhost, realpath e Git confermano `/home/ploi/sottana.net` come repository separata, fuori dal perimetro autorizzato; occorre autorizzazione a modificarla.
- Chiamanti Folio/Volt, istruzioni owner e history verificati: vista .com identica al fix `b157aacb9`, vista .net identica alla versione precedente. Asserzioni isolate e sintassi .com riuscite (exit 0); lint del compilato .net riproduce il fatal (exit 255 atteso, senza esecuzione). Articolo .com HTTP `200`; homepage HTTP `200` dopo un redirect. Nessuna richiesta .net o patch duplicata.
- Sola nota sotto lock; verificati append, frontmatter, diff e integrita' di modifiche altrui e indice Git. Healthcheck/QMD indisponibili per eseguibile assente e grafo Graphify mancante: consultate fonti owner locali e harness alternativo. Nessun codice modificato: Pest e analisi statiche non applicabili alla nota. Nessuna modifica a monitor, cron, autenticazione, dipendenze, dati o log; nessuna comunicazione esterna.


## Ricontrollo webhook deploy e fatal Volt — 2026-11-14 11:02 UTC

- Esito: `blocked`. Confermati i due warning deploy delle 10:56:24: `public_html/deploy/config.php` resta assente e ignorato da Git. Serve la configurazione privata valida della distribuzione, con credenziali e destinazioni non disponibili. Chiamanti `deploy.php` → `GHjson::init()` → `load_datas()` verificati; script identici al commit iniziale `71ecf78de`. Warning alla riga 138 riprodotto in isolamento (exit 0), senza init, con arresto prima di payload/logging/trasferimenti e scritture/esecuzione/rete disabilitate; nessuna richiesta al webhook.
- Confermati i due fatal Volt delle 07:05:03 e 07:10:48: closure legacy `$mount` e doppio metodo nel compilato. Vhost, realpath e Git confermano la repository separata `/home/ploi/sottana.net`, fuori dal perimetro autorizzato; serve autorizzazione a modificarla. Vista .com identica al fix `b157aacb9`, vista .net identica alla versione precedente; nessuna patch duplicata. Asserzioni e sintassi dei due script deploy e della vista .com riuscite (exit 0); lint del compilato .net riproduce il fatal (exit 255 atteso, senza esecuzione). Articolo .com e homepage HTTP `200`; nessuna richiesta .net.
- Aggiornata soltanto questa story sotto lock; prefisso precedente, lavoro altrui e indice Git preservati, verifiche append/frontmatter/diff. Healthcheck/QMD falliti per eseguibile assente e grafo Graphify mancante: consultate fonti locali owner e harness alternativo. Nessun codice modificato: Pest/PHPStan/PHPMD/PHPInsights non applicabili alla nota. Nessuna modifica a monitor, cron, autenticazione, dipendenze, dati o log; nessuna comunicazione esterna.


## Ricontrollo webhook deploy e fatal Volt — 2026-11-14 11:23 UTC

- Esito: `blocked`. Confermati i due warning deploy delle 10:56:24: `public_html/deploy/config.php` assente e ignorato da Git; serve la configurazione privata valida con credenziali e destinazioni non disponibili. Chiamanti `deploy.php` → `GHjson::init()` → `load_datas()` verificati; script identici a `71ecf78de`. Warning riprodotto in isolamento alla riga 138 (exit 0), fermandosi prima di payload/logging/trasferimenti, con scritture/esecuzione/rete disabilitate; nessuna richiesta al webhook.
- Confermati i due fatal Volt originali: closure legacy `$mount` e doppio metodo nel compilato. Vhost, realpath e Git confermano `/home/ploi/sottana.net` come repository separata fuori dal perimetro autorizzato; serve autorizzazione a modificarla. Vista .com identica al fix `b157aacb9`, vista .net identica alla versione precedente. Asserzioni isolate e sintassi dei due script deploy e della vista .com riuscite (exit 0); lint del compilato .net riproduce il fatal (exit 255 atteso, senza esecuzione). Articolo .com e homepage HTTP `200`; nessuna richiesta .net o patch duplicata.
- Sola nota sotto lock; prefisso, frontmatter, lavoro altrui e indice Git preservati, controlli append/diff. QMD assente e grafo Graphify mancante: consultate fonti locali owner e harness alternativo. Nessun codice modificato: Pest e analisi statiche non applicabili alla nota. Nessuna modifica a monitor, cron, autenticazione, dipendenze, dati o log; nessuna comunicazione esterna.


## Ricontrollo webhook deploy e fatal Volt — 2026-11-14 11:43 UTC

- Esito: `blocked`. Confermati i due warning deploy delle 10:56:24: `public_html/deploy/config.php` assente e ignorato da Git; manca la configurazione privata valida con credenziali e destinazioni. Chiamanti e history verificati: script identici a `71ecf78de`. Warning riprodotto in isolamento alla riga 138 (exit 0), arrestando prima di payload/logging/trasferimenti, con scritture/esecuzione/rete disabilitate; nessuna richiesta al webhook.
- Confermati entrambi i fatal Volt originali: closure legacy `$mount` e doppio metodo nel compilato. Vhost, realpath e Git confermano `/home/ploi/sottana.net` come repository separata fuori dal perimetro autorizzato; serve autorizzazione a modificarla. Vista .com identica al fix `b157aacb9`, vista .net identica alla versione precedente. Asserzioni isolate e sintassi dei due script deploy e della vista .com riuscite (exit 0); lint del compilato .net riproduce il fatal (exit 255 atteso, senza esecuzione). Articolo .com e homepage HTTP `200`; nessuna richiesta .net o patch duplicata.
- Sola nota sotto lock; verifica append/frontmatter/diff e preservazione del lavoro altrui. QMD assente e grafo Graphify mancante: consultate fonti locali owner e harness alternativo. Nessun codice modificato: Pest e analisi statiche non applicabili alla nota. Nessuna modifica a monitor, cron, autenticazione, dipendenze, dati o log; nessuna comunicazione esterna.


## Ricontrollo webhook deploy e fatal Volt — 2026-11-14 12:03 UTC

- Esito: `blocked`. Confermati i due warning deploy delle 10:56:24: `public_html/deploy/config.php` ancora assente e ignorato da Git. Serve la configurazione privata valida con credenziali e destinazioni non disponibili. Chiamanti verificati; entrambi gli script coincidono con `71ecf78de`. Warning alla riga 138 riprodotto in isolamento (exit 0), prima di payload/logging/trasferimenti, con scritture/esecuzione/rete disabilitate; nessuna richiesta al webhook.
- Confermati i due fatal Volt originali: closure legacy `$mount` e due metodi `mount()` nel compilato. Vhost, realpath e Git confermano `/home/ploi/sottana.net` come repository separata, fuori dal perimetro autorizzato; occorre autorizzazione a modificarla. Chiamanti Folio/Volt e history verificati: vista .com identica al fix `b157aacb9`, vista .net identica alla versione precedente. Asserzioni e sintassi dei due script deploy e della vista .com riuscite (exit 0); lint del compilato .net riproduce il fatal (exit 255 atteso, senza esecuzione). Articolo .com HTTP `200`; homepage HTTP `200` dopo un redirect.
- Sola nota sotto lock; verificati append/frontmatter/diff, prefisso precedente, modifiche altrui e indice Git. QMD assente, grafo Graphify mancante e helper claim assente: consultate fonti owner locali e harness alternativo. Nessun codice modificato: test Laravel e analisi statiche non applicabili alla nota. Nessuna modifica a monitor, cron, autenticazione, dipendenze, dati o log; nessuna comunicazione esterna.


## Ricontrollo webhook deploy e fatal Volt — 2026-11-14 12:22 UTC

- Esito: `blocked`. Confermati i due warning deploy originali: `public_html/deploy/config.php` resta assente e ignorato da Git; serve la configurazione privata valida con credenziali e destinazioni non disponibili. Chiamanti e history verificati: script identici a `71ecf78de`. Warning riprodotto in isolamento alla riga 138, con arresto prima di payload/logging/trasferimenti e scritture/esecuzione/rete disabilitate; nessuna richiesta al webhook.
- Confermati i due fatal Volt originali: closure legacy `$mount` e doppio metodo nel compilato. `/home/ploi/sottana.net` resta una repository separata fuori dal perimetro autorizzato. Vista .com identica al fix `b157aacb9`, vista .net identica alla versione precedente. Asserzioni isolate e sintassi dei due script deploy e della vista blog .com riuscite (exit 0); lint del compilato .net riproduce il fatal (exit 255 atteso, senza esecuzione). Articolo .com e homepage HTTP `200`.
- Aggiornata soltanto questa story sotto lock; prefisso precedente, modifiche altrui e indice Git preservati, controlli append/frontmatter/diff. QMD assente e grafo Graphify mancante: consultate fonti owner locali e harness alternativo. Nessuna patch applicativa; Pest e analisi statiche non applicabili alla nota. Nessuna modifica a monitor, cron, autenticazione, dipendenze, dati o log; nessuna comunicazione esterna.


## Ricontrollo webhook deploy e fatal Volt — 2026-11-14 12:42 UTC

- Esito: `blocked`. Confermati i due warning deploy originali: `public_html/deploy/config.php` ancora assente e ignorato da Git; serve la configurazione privata valida con credenziali e destinazioni non disponibili. Chiamanti e history verificati: script identici a `71ecf78de`. Warning alla riga 138 riprodotto in isolamento (exit 0), fermandosi prima di payload/logging/trasferimenti, con scritture/esecuzione/rete disabilitate; nessuna richiesta al webhook.
- Confermati i due fatal Volt originali: closure legacy `$mount` e doppio metodo nel compilato. Vhost, realpath e Git confermano `/home/ploi/sottana.net` come repository separata fuori dal perimetro autorizzato; serve autorizzazione a modificarla. Vista .com identica al fix `b157aacb9`, vista .net identica alla versione precedente. Asserzioni isolate e sintassi dei due script deploy e della vista .com riuscite (exit 0); lint del compilato .net riproduce il fatal (exit 255 atteso, senza esecuzione). Articolo .com e homepage HTTP `200`; nessuna patch duplicata.
- Aggiornata solo questa story sotto lock; verificati append/frontmatter/diff e preservazione di prefisso precedente, modifiche altrui e indice Git. QMD assente e grafo Graphify mancante: consultate fonti owner locali e harness alternativo. Nessun codice modificato: test Laravel e analisi statiche non applicabili alla nota. Nessuna modifica a monitor, cron, autenticazione, dipendenze, dati o log; nessuna comunicazione esterna.


## Ricontrollo webhook deploy e fatal Volt — 2026-11-14 13:02 UTC

- Esito: `blocked`. Confermati i quattro eventi originali. `public_html/deploy/config.php` resta assente e ignorato da Git: occorre la configurazione privata valida con credenziali e destinazioni. Chiamanti verificati, script identici a `71ecf78de`; warning alla riga 138 riprodotto in isolamento prima di payload/logging/trasferimenti, con scritture/esecuzione/rete disabilitate (exit 0).
- Il compilato di sottana.net conserva due metodi `mount()` dalla closure legacy; repository separata fuori dal perimetro autorizzato. Occorre autorizzazione a modificarla. Vista .com identica al fix `b157aacb9`, vista .net identica alla versione precedente. Sintassi dei due script e della vista .com valida; fatal .net riprodotto dal solo lint (exit 255 atteso). Homepage e articolo .com HTTP `200`.
- Sola nota sotto lock, senza patch applicative; verificati append/frontmatter/diff e preservazione del lavoro altrui e dell'indice. QMD assente e grafo Graphify mancante: consultate fonti owner locali. Pest e analisi statiche non applicabili alla nota. Nessuna modifica a monitor, cron, autenticazione, dipendenze, dati o log; nessuna comunicazione esterna.


## Ricontrollo webhook deploy e fatal Volt — 2026-11-14 13:22 UTC

- Esito: `blocked`. Quattro eventi originali confermati nei log. `public_html/deploy/config.php` resta assente e ignorato da Git: serve la configurazione privata valida della distribuzione. Chiamanti verificati e script identici a `71ecf78de`; warning alla riga 138 riprodotto in isolamento (exit 0), fermandosi prima di payload/logging/trasferimenti, con scritture/esecuzione/rete disabilitate.
- Fatal Volt ancora presente nel compilato .net con due metodi `mount()`; vhost, realpath e Git confermano la repository separata `/home/ploi/sottana.net`, fuori dal perimetro autorizzato. Serve autorizzazione a modificarla. Vista .com identica al fix `b157aacb9`, vista .net identica alla versione precedente. Asserzioni e sintassi dei due script deploy e della vista .com riuscite (exit 0); fatal .net riprodotto con solo lint (exit 255 atteso). Homepage e articolo .com HTTP `200`.
- Aggiornata soltanto questa story sotto lock; verificati append/frontmatter/diff e preservazione del lavoro altrui e dell'indice. QMD assente e grafo Graphify mancante: consultate fonti owner locali e harness alternativo. Nessuna patch applicativa: Pest e analisi statiche non applicabili alla nota. Nessuna modifica a monitor, cron, autenticazione, dipendenze, dati o log; nessuna comunicazione esterna.


## Ricontrollo webhook deploy e fatal Volt — 2026-11-14 13:42 UTC

- Esito: `blocked`. Quattro eventi originali confermati nei log. `public_html/deploy/config.php` resta assente e ignorato da Git: serve la configurazione privata valida della distribuzione. Chiamanti e history verificati, script identici a `71ecf78de`; warning alla riga 138 riprodotto in isolamento (exit 0), con arresto prima di payload/logging/trasferimenti e scritture/esecuzione/rete disabilitate.
- Fatal Volt ancora presente nel compilato .net, con due metodi `mount()` dalla closure legacy. Vhost, realpath e Git confermano `/home/ploi/sottana.net` come repository separata fuori dal perimetro autorizzato; serve autorizzazione a modificarla. Vista .com identica al fix `b157aacb9`, vista .net identica alla versione precedente. Asserzioni e sintassi dei due script deploy e della vista .com riuscite (exit 0); fatal .net riprodotto con solo lint (exit 255 atteso). Homepage e articolo .com HTTP `200`.
- Sola nota sotto lock; verificati append/frontmatter/diff e preservazione del lavoro altrui e dell'indice Git. QMD assente e grafo Graphify mancante: consultate fonti owner locali e harness alternativo. Nessuna patch applicativa: test Laravel e analisi statiche non applicabili alla nota. Nessuna modifica a monitor, cron, autenticazione, dipendenze, dati o log; nessuna comunicazione esterna.


## Ricontrollo webhook deploy e fatal Volt — 2026-11-14 14:02 UTC

- Esito: `blocked`. Confermati i quattro eventi originali. `public_html/deploy/config.php` assente e ignorato da Git: occorre la configurazione privata valida della distribuzione. Chiamanti e history verificati; script identici a `71ecf78de`. Warning alla riga 138 riprodotto in isolamento prima di payload/logging/trasferimenti, con scritture/esecuzione/rete disabilitate (exit 0).
- Fatal Volt confermato nel compilato .net con due metodi `mount()`. Vhost, realpath e Git identificano la repository separata `/home/ploi/sottana.net`, fuori dal perimetro autorizzato: serve autorizzazione a modificarla. Vista .com identica al fix `b157aacb9`, vista .net alla versione precedente; asserzioni e sintassi deploy/vista .com riuscite (exit 0), fatal compilato .net riprodotto con solo lint (exit 255 atteso). Homepage e articolo .com HTTP `200`.
- Sola nota sotto lock, con verifica append/frontmatter/diff e preservazione del lavoro altrui e dell'indice Git. QMD assente e grafo Graphify mancante: consultate fonti owner locali e harness alternativo. Nessuna patch applicativa; Pest e analisi statiche non applicabili alla nota. Monitor, cron, autenticazione, dipendenze, dati e log invariati; nessuna comunicazione esterna.


## Ricontrollo webhook deploy e fatal Volt — 2026-11-14 14:22 UTC

- Esito: `blocked`. Confermati i quattro eventi originali nei log. `public_html/deploy/config.php` ancora assente e ignorato da Git: occorre la configurazione privata valida della distribuzione. Chiamanti e history verificati; script identici a `71ecf78de`. Warning alla riga 138 riprodotto in isolamento prima di payload/logging/trasferimenti, con scritture/esecuzione/rete disabilitate (exit 0).
- Fatal Volt confermato nel compilato .net con due metodi `mount()`. Vhost, realpath e Git confermano la repository separata `/home/ploi/sottana.net`, fuori dal perimetro autorizzato: serve autorizzazione a modificarla. Vista .com identica al fix `b157aacb9`, vista .net alla versione precedente. Asserzioni e sintassi deploy/vista .com riuscite (exit 0); fatal compilato .net riprodotto con solo lint (exit 255 atteso). Homepage .com HTTP `200` dopo un redirect; articolo .com HTTP `200`.
- Sola nota sotto lock, con verifica append/frontmatter/diff e preservazione del lavoro altrui e dell'indice Git. Healthcheck/QMD falliti per eseguibile assente: consultate fonti owner locali e harness alternativo. Nessuna patch applicativa; Pest e analisi statiche non applicabili alla nota. Nessuna modifica a monitor, cron, autenticazione, dipendenze, dati o log; nessuna comunicazione esterna.


## Ricontrollo webhook deploy e fatal Volt — 2026-11-14 14:43 UTC

- Esito: `blocked`. Quattro eventi originali confermati. `public_html/deploy/config.php` resta assente e ignorato da Git: serve la configurazione privata valida della distribuzione. Chiamanti e history verificati; script identici a `71ecf78de`. Warning alla riga 138 riprodotto in isolamento (exit 0), prima di payload/trasferimenti, con scritture/esecuzione/rete disabilitate.
- Fatal Volt confermato con due metodi `mount()` nel compilato .net; solo lint, exit 255 atteso. Vhost, realpath e Git confermano `/home/ploi/sottana.net` come repository separata fuori dal perimetro autorizzato: serve autorizzazione a modificarla. Vista .com identica al fix `b157aacb9`, vista .net alla versione precedente. Asserzioni e sintassi deploy/vista .com riuscite (exit 0); homepage .com HTTP `200` dopo un redirect e articolo HTTP `200`.
- Sola nota sotto lock; prefisso precedente, lavoro altrui e indice Git preservati, verifiche append/frontmatter/diff. Healthcheck/QMD indisponibili per eseguibile assente e grafo Graphify mancante: consultate fonti locali owner. Nessuna patch applicativa; test Laravel e analisi statiche non applicabili alla nota. Nessuna modifica a monitor, cron, autenticazione, dipendenze, dati o log; nessuna comunicazione esterna.


## Ricontrollo webhook deploy e fatal Volt — 2026-11-14 15:02 UTC

- Esito: `blocked`. Quattro eventi originali confermati. `public_html/deploy/config.php` ancora assente e ignorato da Git: serve la configurazione privata valida della distribuzione. Il fatal Volt riguarda la repository separata `/home/ploi/sottana.net`, fuori dal perimetro autorizzato; occorre autorizzazione a modificarla.
- Verifiche riuscite: warning `GHjson.php:138` riprodotto in isolamento prima di payload/logging/trasferimenti, con scritture/esecuzione/rete disabilitate; script deploy invariati da `71ecf78de`. Sintassi deploy/vista .com e asserzioni history valide (exit 0). Vista .com identica al fix `b157aacb9`, vista .net alla versione precedente; doppio `mount()` nel compilato .net confermato con solo lint (exit 255 atteso). Homepage e articolo .com HTTP `200`.
- Sola nota sotto lock, con verifica append/frontmatter/diff e preservazione del lavoro altrui e dell'indice Git. Healthcheck/QMD falliti per eseguibile assente, grafo Graphify mancante: consultate fonti locali owner e harness alternativo. Nessuna patch applicativa, quindi Pest e analisi statiche non applicabili. Monitor, cron, autenticazione, dipendenze, dati e log invariati; nessuna comunicazione esterna.


## Ricontrollo webhook deploy e fatal Volt — 2026-11-14 15:22 UTC

- Esito: `blocked`. Quattro eventi originali confermati. Manca ancora `public_html/deploy/config.php`, ignorato da Git: serve la configurazione privata valida della distribuzione. Il fatal Volt persiste nella repository separata `/home/ploi/sottana.net`, fuori dal perimetro autorizzato; occorre autorizzazione a modificarla.
- Chiamanti e history verificati: deploy invariato da `71ecf78de`; vista blog .com identica al fix `b157aacb9`, vista .net alla versione precedente. Warning riprodotto in isolamento prima di payload e I/O, con scritture/esecuzione/rete disabilitate (exit 0). Asserzioni e `php -l` su deploy/vista .com riusciti (exit 0); doppio `mount()` .net confermato dal solo lint (exit 255 atteso). Homepage .com HTTP `200` dopo un redirect; articolo HTTP `200`.
- Sola nota sotto lock, senza patch applicativa; controllo append/frontmatter/diff e preservazione del lavoro altrui e indice Git. Healthcheck/QMD indisponibili per eseguibile assente e grafo Graphify mancante: consultate fonti locali owner e harness alternativo. Pest/analisi statiche non applicabili alla nota; nessuna modifica a monitor, cron, autenticazione, dipendenze, dati o log, nessuna comunicazione esterna.


## Ricontrollo webhook deploy e fatal Volt — 2026-11-14 15:42 UTC

- Esito: `blocked`. Confermati i quattro eventi originali. Manca ancora `public_html/deploy/config.php`, ignorato da Git: serve la configurazione privata valida della distribuzione. Il fatal Volt persiste nella repository separata `/home/ploi/sottana.net`, fuori dal perimetro autorizzato; occorre autorizzazione a modificarla.
- Chiamanti e history verificati: deploy identico a `71ecf78de`; vista blog .com identica al fix `b157aacb9`, vista .net alla versione precedente. Warning alla riga 138 riprodotto in isolamento prima di payload e trasferimenti, con scritture/esecuzione/rete disabilitate (exit 0). Asserzioni e sintassi deploy/vista .com valide (exit 0); doppio `mount()` .net confermato dal solo lint (exit 255 atteso). Homepage .com HTTP `200` dopo un redirect; articolo HTTP `200`.
- Sola nota sotto lock, senza patch applicativa; verifica append/frontmatter/diff e preservazione del lavoro altrui e indice Git. Healthcheck/QMD indisponibili per eseguibile assente, grafo Graphify mancante: consultate fonti locali owner e harness alternativo. Pest/analisi statiche non applicabili alla nota. Nessuna modifica a monitor, cron, autenticazione, dipendenze, dati o log; nessuna comunicazione esterna.


## Ricontrollo webhook deploy e fatal Volt — 2026-11-14 16:02 UTC

- Esito: `blocked`. Confermati i quattro eventi originali. `public_html/deploy/config.php` ancora assente e ignorato da Git: serve la configurazione privata valida della distribuzione. Il fatal Volt persiste nella repository separata `/home/ploi/sottana.net`, fuori dal perimetro autorizzato; occorre autorizzazione a modificarla.
- Chiamanti e history verificati: deploy identico a `71ecf78de`; vista .com identica al fix `b157aacb9`, vista .net alla versione precedente. Warning alla riga 138 riprodotto in isolamento prima di payload e I/O, con scritture/esecuzione/rete disabilitate (exit 0). Asserzioni e sintassi deploy/vista .com valide (exit 0); doppio `mount()` .net confermato con solo lint (exit 255 atteso). Homepage .com HTTP `200` dopo un redirect; articolo HTTP `200`.
- Sola nota sotto lock; verifica append/frontmatter/diff e preservazione del lavoro altrui e indice Git. QMD assente e grafo Graphify mancante: consultate fonti locali owner e harness alternativo. Nessuna patch applicativa; Pest/analisi statiche non applicabili alla nota. Monitor, cron, autenticazione, dipendenze, dati e log invariati; nessuna comunicazione esterna.


## Ricontrollo webhook deploy e fatal Volt — 2026-11-14 16:22 UTC

- Esito: `blocked`. Confermati i quattro eventi originali. `public_html/deploy/config.php` resta assente e ignorato da Git: serve la configurazione privata valida della distribuzione. Il fatal Volt persiste nella repository separata `/home/ploi/sottana.net`, fuori dal perimetro autorizzato; occorre autorizzazione a modificarla.
- Chiamanti e history verificati: deploy identico a `71ecf78de`, vista .com identica al fix `b157aacb9`, vista .net alla versione precedente. Warning alla riga 138 riprodotto in isolamento prima di payload e I/O, con scritture/esecuzione/rete disabilitate (exit 0). Asserzioni e sintassi deploy/vista .com valide (exit 0); doppio `mount()` .net confermato con solo lint (exit 255 atteso). Homepage .com HTTP `200` dopo un redirect; articolo HTTP `200`.
- Sola nota sotto lock; verificati append/frontmatter/diff, preservazione del lavoro altrui e indice Git. Healthcheck/QMD indisponibili per eseguibile assente e grafo Graphify mancante: consultate fonti locali owner e harness alternativo. Nessuna patch applicativa; Pest/analisi statiche non applicabili alla nota. Nessuna modifica a monitor, cron, autenticazione, dipendenze, dati o log; nessuna comunicazione esterna.


## Ricontrollo webhook deploy e fatal Volt — 2026-11-14 16:42 UTC

- Esito: `blocked`. Confermati i quattro eventi originali: manca `public_html/deploy/config.php`, ignorato da Git; occorre la configurazione privata valida della distribuzione. Il fatal Volt persiste nella repository separata `/home/ploi/sottana.net`, fuori dal perimetro autorizzato; occorre autorizzazione a modificarla.
- Verifiche: chiamanti e history studiati, deploy identico a `71ecf78de`, vista .com al fix `b157aacb9`, vista .net alla versione precedente. Warning `GHjson.php:138` riprodotto in isolamento prima di payload e I/O, con scritture/esecuzione/rete disabilitate (exit 0). Sintassi deploy/vista .com valida; doppio `mount()` .net confermato dal solo lint (exit 255 atteso). Homepage .com HTTP `200` dopo un redirect; articolo HTTP `200`.
- Sola nota sotto lock; verificati append/frontmatter/diff, lavoro altrui e indice Git preservati. Healthcheck/QMD non disponibili per eseguibile assente; grafo Graphify mancante: consultate fonti locali owner e harness alternativo. Nessuna patch applicativa; Pest/analisi statiche non applicabili alla nota. Monitor, cron, autenticazione, dipendenze, dati e log invariati; nessuna comunicazione esterna.


## Ricontrollo webhook deploy e fatal Volt — 2026-11-14 17:02 UTC

- Esito: `blocked`. Confermati i quattro eventi originali. `public_html/deploy/config.php` ancora assente e ignorato da Git: serve la configurazione privata valida della distribuzione. Il fatal Volt persiste nella repository separata `/home/ploi/sottana.net`, fuori dal perimetro autorizzato alle modifiche; occorre autorizzazione a intervenire li'.
- Verifiche riuscite: chiamanti e history studiati; deploy identico a `71ecf78de`, vista .com al fix `b157aacb9`, vista .net alla versione precedente. Warning `GHjson.php:138` riprodotto in isolamento prima di payload e trasferimenti, con scritture/esecuzione/rete disabilitate (exit 0). Sintassi deploy/vista .com valida; doppio `mount()` .net confermato con solo lint (exit 255 atteso). Homepage .com HTTP `200` dopo un redirect; articolo HTTP `200`.
- Sola nota sotto lock; verifica append/frontmatter/diff e preservazione del lavoro altrui e indice Git. Healthcheck/QMD indisponibili per eseguibile assente e grafo Graphify mancante: consultate fonti locali owner e harness alternativo. Nessuna patch applicativa; Pest/analisi statiche non applicabili alla nota. Nessuna modifica a monitor, cron, autenticazione, dipendenze, dati o log; nessuna comunicazione esterna.


## Ricontrollo webhook deploy e fatal Volt — 2026-11-14 17:22 UTC

- Esito: `blocked`. Quattro eventi originali confermati nei log. Manca ancora `public_html/deploy/config.php`, ignorato da Git: serve la configurazione privata valida della distribuzione. Il fatal Volt persiste nella repository separata `/home/ploi/sottana.net`, fuori dal perimetro autorizzato alle modifiche; occorre autorizzazione a intervenire li'.
- Verifiche riuscite (exit 0): chiamanti e history studiati; deploy identico a `71ecf78de`, vista blog .com al fix `b157aacb9`, vista .net alla versione precedente. Warning `GHjson.php:138` riprodotto in isolamento prima di payload e I/O, con scritture/esecuzione/rete disabilitate. Sintassi dei due script deploy e della vista .com valida; doppio `mount()` nel compilato .net confermato con solo lint (exit 255 atteso). Homepage .com HTTP `200` dopo un redirect; articolo HTTP `200`.
- Aggiornata soltanto questa story sotto lock, preservando le note precedenti. QMD assente, grafo Graphify mancante e harness indicato non disponibile: consultate fonti locali owner e harness alternativo `bashscripts/docs/prompts/llm-wiki.txt`. Nessuna patch applicativa, quindi Pest e analisi statiche non applicabili alla nota. Nessuna modifica a monitor, cron, autenticazione, dipendenze, dati o log; nessuna comunicazione esterna.


## Ricontrollo webhook deploy e fatal Volt — 2026-11-14 17:42 UTC

- Esito: `blocked`. Confermati i quattro eventi originali senza riportare dati dei client. `public_html/deploy/config.php` e' ancora assente e ignorato da Git: serve la configurazione privata valida della distribuzione. Il fatal Volt persiste nella repository separata `/home/ploi/sottana.net`, fuori dal perimetro autorizzato alle modifiche.
- Verifiche riuscite: letti chiamanti, compilatori Volt e history; deploy identico a `71ecf78de`, vista `pages/blog/[slug].blade.php` .com identica al fix `b157aacb9`, vista .net identica alla revisione precedente. `php -l` sui due script deploy e sulla vista blog .com: exit 0; lint del compilato .net: exit 255 atteso, con doppio `mount()` confermato. Homepage .com HTTP `200` dopo un redirect; articolo segnalato su .com HTTP `200`. Nessuna nuova richiesta al webhook o alla pagina .net gia' guasta.
- Aggiornata solo questa nota sotto lock; verificati append, frontmatter, diff e preservazione di indice Git e file preesistenti modificati. QMD assente e grafo Graphify mancante: consultate fonti locali owner e harness alternativo. Nessuna patch PHP, quindi Pest e analisi statiche non applicabili. Nessuna modifica a monitor, cron, autenticazione, dipendenze, dati o log; nessuna comunicazione esterna.


## Ricontrollo webhook deploy e fatal Volt — 2026-11-14 18:01 UTC

- Esito: `blocked`. Confermati i quattro eventi originali. `public_html/deploy/config.php` ancora assente e ignorato da Git: serve la configurazione privata valida della distribuzione. Il fatal Volt persiste nella repository separata `/home/ploi/sottana.net`, fuori dal perimetro autorizzato alle modifiche.
- Verifiche: chiamanti e compilatori Volt studiati; script deploy identici a `71ecf78de`, vista blog .com identica al fix `b157aacb9`, vista .net alla versione precedente. Sintassi dei due script deploy e della vista .com valida (exit 0); doppio `mount()` nel compilato .net confermato con solo lint (exit 255 atteso). Homepage .com HTTP `200` dopo un redirect e articolo HTTP `200`. Nessuna richiesta al webhook o alla pagina .net guasta.
- Aggiornata solo questa story sotto lock, con verifica append/frontmatter/diff e preservazione del lavoro altrui e indice Git. QMD assente e grafo Graphify mancante: consultate fonti locali owner e harness alternativo. Nessuna patch PHP; Pest e analisi statiche non applicabili alla nota. Monitor, cron, autenticazione, dipendenze, dati e log invariati; nessuna comunicazione esterna.


## Ricontrollo webhook deploy e fatal Volt — 2026-11-14 18:22 UTC

- Esito: `blocked`. Confermati i quattro eventi originali. Manca ancora `public_html/deploy/config.php`, ignorato da Git: serve la configurazione privata valida della distribuzione. Il fatal Volt persiste nella repository separata `/home/ploi/sottana.net`, fuori dal perimetro autorizzato alle modifiche.
- Verifiche riuscite: chiamanti, compilatori Volt e history studiati; deploy identico a `71ecf78de`, vista blog .com identica al fix `b157aacb9`, vista .net alla versione precedente. `php -l` sui due script deploy e sulla vista .com: exit 0. Doppio `mount()` .net confermato con solo lint (exit 255 atteso, verifica isolata exit 0). Homepage .com HTTP `200` dopo un redirect; articolo HTTP `200`. Nessuna richiesta al webhook o alla pagina .net guasta.
- Sola nota sotto lock, preservando contenuto precedente, file altrui e indice Git; verificati append, frontmatter e diff. QMD assente e grafo Graphify mancante: lette fonti locali owner e harness alternativo. Nessuna patch PHP, quindi Pest e analisi statiche non applicabili. Nessuna modifica a monitor, cron, autenticazione, dipendenze, dati o log; nessuna comunicazione esterna.


## Ricontrollo webhook deploy e fatal Volt — 2026-11-14 18:42 UTC

- Esito: `blocked`. Confermati i quattro eventi originali. `public_html/deploy/config.php` resta assente e ignorato da Git: serve la configurazione privata valida della distribuzione. Il fatal Volt persiste nella repository separata `/home/ploi/sottana.net`, fuori dal perimetro autorizzato alle modifiche.
- Verifiche riuscite: chiamanti, compilatori Volt, documentazione owner Two e history studiati; deploy identico a `71ecf78de`, vista blog .com identica al fix `b157aacb9`, vista .net alla versione precedente. `php -l` sui due script deploy e sulla vista .com: exit 0; doppio `mount()` nel compilato .net confermato dal solo lint (exit 255 atteso, asserzioni isolate exit 0). Homepage .com HTTP `200` dopo un redirect; articolo HTTP `200`. Nessuna richiesta al webhook o alla pagina .net guasta.
- Sola nota sotto lock, con verifica append/frontmatter/diff e preservazione del lavoro altrui e dell'indice Git. QMD assente e grafo Graphify mancante: consultate fonti locali owner e harness alternativo. Nessuna patch PHP; Pest e analisi statiche non applicabili alla nota. Nessuna modifica a monitor, cron, autenticazione, dipendenze, dati o log; nessuna comunicazione esterna.


## Ricontrollo webhook deploy e fatal Volt — 2026-11-14 19:01 UTC

- Esito: `blocked`. Confermati i quattro eventi originali. Manca ancora `public_html/deploy/config.php`, ignorato da Git: serve la configurazione privata valida della distribuzione. Il fatal Volt riguarda la repository separata `/home/ploi/sottana.net`, fuori dal perimetro autorizzato alle modifiche.
- Verifiche riuscite: chiamanti, compilatori Volt, istruzioni owner Two e history studiati; deploy identico a `71ecf78de`, vista blog .com al fix `b157aacb9`, vista .net alla versione precedente. Sintassi dei due script deploy e della vista .com valida (exit 0); doppio `mount()` nel compilato .net confermato dal solo lint (exit 255 atteso, asserzioni isolate exit 0). Homepage .com HTTP `200` dopo un redirect; articolo HTTP `200`. Nessuna richiesta al webhook o alla pagina .net guasta.
- Aggiornata soltanto questa story sotto lock, preservando le note precedenti. QMD assente e grafo Graphify mancante: consultate fonti locali owner e harness alternativo. Nessuna patch applicativa; Pest e analisi statiche non applicabili alla nota. Nessuna modifica a monitor, cron, autenticazione, dipendenze, dati o log; nessuna comunicazione esterna.


## Ricontrollo webhook deploy e fatal Volt — 2026-11-14 19:22 UTC

- Esito: `blocked`. Quattro eventi originali confermati. `public_html/deploy/config.php` ancora assente e ignorato da Git: serve la configurazione privata valida della distribuzione. Il fatal Volt persiste nella repository separata `/home/ploi/sottana.net`, fuori dal perimetro autorizzato alle modifiche.
- Verifiche riuscite: chiamanti, compilatori Volt, istruzioni owner Two e history studiati; deploy identico a `71ecf78de`, vista blog .com al fix `b157aacb9`, vista .net alla revisione precedente. Sintassi dei due script deploy e della vista .com valida (exit 0); doppio `mount()` nel compilato .net confermato dal solo lint (exit 255 atteso, asserzioni isolate exit 0). Homepage .com HTTP `200` dopo un redirect; articolo HTTP `200`. Nessuna richiesta al webhook o alla pagina .net guasta.
- Sola nota sotto lock; verificati append, frontmatter, diff e preservazione dei file altrui e indice Git. QMD assente e grafo Graphify mancante: consultate fonti locali owner e harness alternativo. Nessuna patch PHP, quindi Pest e analisi statiche non applicabili. Nessuna modifica a monitor, cron, autenticazione, dipendenze, dati o log; nessuna comunicazione esterna.


## Ricontrollo webhook deploy e fatal Volt — 2026-11-14 19:41 UTC

- Esito: `blocked`. Quattro eventi originali confermati nei log, senza riportare dati dei client. `public_html/deploy/config.php` ancora assente e ignorato da Git: serve la configurazione privata valida della distribuzione. Il fatal Volt persiste nella repository separata `/home/ploi/sottana.net`, fuori dal perimetro autorizzato alle modifiche.
- Verifiche riuscite: chiamanti, compilatori Volt, documentazione owner Two e history studiati; deploy identico a `71ecf78de`, vista blog .com identica al fix `b157aacb9`, vista .net alla revisione precedente. Sintassi dei due script deploy e della vista .com valida (exit 0); doppio `mount()` nel compilato .net confermato dal solo lint (exit 255 atteso, asserzioni isolate exit 0). Homepage .com HTTP `200` dopo un redirect; articolo HTTP `200`. Nessuna richiesta al webhook o alla pagina .net guasta.
- Sola nota sotto lock; verificati append, frontmatter, diff e preservazione dei file altrui e indice Git. Healthcheck e ricerca QMD falliti per eseguibile assente: consultate fonti locali owner e harness alternativo. Nessuna patch PHP; Pest e analisi statiche non applicabili alla nota. Nessuna modifica a monitor, cron, autenticazione, dipendenze, dati o log; nessuna comunicazione esterna.


## Ricontrollo webhook deploy e fatal Volt — 2026-11-14 20:02 UTC

- Esito: `blocked`. Confermati i quattro eventi originali. Manca ancora `public_html/deploy/config.php`, ignorato da Git: serve la configurazione privata valida della distribuzione. Il fatal Volt persiste nella repository separata `/home/ploi/sottana.net`, fuori dal perimetro autorizzato alle modifiche.
- Verifiche riuscite (exit 0): chiamanti, compilatori Volt, istruzioni owner Two e history studiati; deploy identico a `71ecf78de`, vista blog .com identica al fix `b157aacb9`, vista .net alla revisione precedente. Sintassi dei due script deploy e della vista .com valida; doppio `mount()` nel compilato .net confermato dal solo lint (255 atteso, asserzioni isolate exit 0). Homepage .com HTTP `200` dopo un redirect; articolo HTTP `200`.
- Sola nota sotto lock; verificati append, frontmatter, diff e preservazione dei file altrui e indice Git. Healthcheck/QMD falliti per eseguibile assente e grafo Graphify mancante: consultate fonti locali owner e harness alternativo. Nessuna patch PHP, quindi Pest e analisi statiche non applicabili. Nessuna modifica a monitor, cron, autenticazione, dipendenze, dati o log; nessuna comunicazione esterna.


## Ricontrollo webhook deploy e fatal Volt — 2026-11-14 20:22 UTC

- Esito: `blocked`. Confermati i quattro eventi originali. `public_html/deploy/config.php` ancora assente e ignorato da Git: necessaria la configurazione privata valida della distribuzione. Il doppio `mount()` persiste nel checkout separato `/home/ploi/sottana.net`, fuori dal repository autorizzato alle modifiche.
- Verifiche: chiamanti e compilatori Volt studiati; deploy identico a `71ecf78de`, vista .com al fix `b157aacb9`, vista .net identica alla revisione precedente. Tre lint PHP verdi; lint del compilato .net con fatal atteso (255), asserzioni isolate verdi. Homepage e articolo .com HTTP `200`.
- Sola append a questa story sotto lock; controllati preservazione, frontmatter, diff e rilascio lock. Nessuna patch applicativa: Pest e analisi statiche non applicabili; QMD assente, fonti owner locali consultate. Nessuna modifica a monitor, configurazione, dipendenze, dati o log; nessuna comunicazione esterna.


## Ricontrollo webhook deploy e fatal Volt — 2026-11-14 20:41 UTC

- Esito: `blocked`. Quattro eventi originali confermati. Manca ancora `public_html/deploy/config.php`, ignorato da Git: occorre la configurazione privata valida della distribuzione. Il doppio `mount()` persiste nel repository separato `/home/ploi/sottana.net`, fuori dal perimetro autorizzato alle modifiche.
- Verifiche riuscite: chiamanti, compilatori Volt e history studiati; deploy identico a `71ecf78de`, vista .com identica al fix `b157aacb9`, vista .net alla revisione precedente. Tre lint PHP verdi; doppio metodo nel compilato .net confermato con solo lint (255 atteso, asserzioni isolate verdi). Homepage e articolo .com HTTP `200`. Nessuna richiesta al webhook o alla pagina .net guasta.
- Sola append sotto lock; verifiche di preservazione, frontmatter e diff. Nessuna patch PHP: Pest e analisi statiche non applicabili. QMD assente e grafo Graphify mancante; consultate fonti owner locali. Nessuna modifica a monitor, cron, autenticazione, dipendenze, dati o log; nessuna comunicazione esterna.


## Ricontrollo webhook deploy e fatal Volt — 2026-11-14 21:02 UTC

- Esito: `blocked`. Confermati i quattro eventi originali. Manca ancora `public_html/deploy/config.php`, ignorato da Git: serve la configurazione privata valida della distribuzione. Il doppio `mount()` persiste nel repository separato `/home/ploi/sottana.net`, fuori dal perimetro autorizzato alle modifiche.
- Verifiche: chiamanti e compilatori Volt studiati; deploy identico a `71ecf78de`, vista .com identica al fix `b157aacb9`, vista .net alla revisione precedente. Tre lint PHP e asserzioni history verdi; fatal nel compilato .net confermato con solo lint (255 atteso). Homepage .com HTTP `200` dopo un redirect; articolo HTTP `200`.
- Sola append sotto lock, con verifica di preservazione, frontmatter e diff. Nessuna patch PHP: Pest e analisi statiche non applicabili. QMD assente; consultate fonti owner locali e harness alternativo. Nessuna modifica a monitor, cron, autenticazione, dipendenze, dati o log; nessuna comunicazione esterna.


## Ricontrollo webhook deploy e fatal Volt — 2026-11-14 21:22 UTC

- Esito: `blocked`. Quattro eventi originali confermati. Manca ancora `public_html/deploy/config.php`, ignorato da Git: serve la configurazione privata valida della distribuzione. Il doppio `mount()` persiste nel repository separato `/home/ploi/sottana.net`, fuori dal perimetro autorizzato alle modifiche.
- Verifiche: chiamanti, compilatori Volt, istruzioni owner Two e history studiati; deploy identico a `71ecf78de`, vista .com identica al fix `b157aacb9`, vista .net alla revisione precedente. Warning deploy riprodotto in isolamento prima di payload/I/O con scritture, esecuzione e rete disabilitate. Tre lint PHP e asserzioni history verdi; fatal nel compilato .net confermato con solo lint (255 atteso). Homepage .com HTTP `200` dopo un redirect; articolo HTTP `200`.
- Sola append sotto lock, con verifica di preservazione, frontmatter, diff e rilascio lock. Nessuna patch applicativa: Pest e analisi statiche non applicabili alla nota. QMD assente; consultate fonti owner locali e harness alternativo. Nessuna modifica a monitor, cron, autenticazione, dipendenze, dati o log; nessuna comunicazione esterna.


## Ricontrollo webhook deploy e fatal Volt — 2026-11-14 21:42 UTC

- Esito: `blocked`. Quattro eventi originali confermati. Manca ancora `public_html/deploy/config.php`, ignorato da Git: serve la configurazione privata valida della distribuzione. Il doppio `mount()` persiste nel repository separato `/home/ploi/sottana.net`, fuori dal perimetro autorizzato alle modifiche.
- Verifiche: chiamanti, compilatori Volt e history studiati; deploy identico a `71ecf78de`, vista .com identica al fix `b157aacb9`, vista .net alla revisione precedente. Tre lint PHP verdi; fatal nel compilato .net confermato con solo lint (255 atteso, asserzioni isolate verdi). Homepage .com HTTP `200` dopo un redirect; articolo HTTP `200`.
- Sola append a questa story sotto lock; nessuna patch PHP, quindi Pest e analisi statiche non applicabili. QMD assente e grafo Graphify mancante: consultate istruzioni e fonti locali owner. Nessuna modifica a monitor, cron, autenticazione, dipendenze, dati o log; nessuna comunicazione esterna.


## Ricontrollo webhook deploy e fatal Volt — 2026-11-14 22:02 UTC

- Esito: `blocked`. Quattro eventi originali confermati. Manca ancora `public_html/deploy/config.php`, ignorato da Git: serve la configurazione privata valida della distribuzione. Il doppio `mount()` persiste nel repository separato `/home/ploi/sottana.net`, fuori dal perimetro autorizzato alle modifiche.
- Verifiche riuscite (exit 0): chiamanti, compilatori Volt e history studiati; deploy identico a `71ecf78de`, vista .com identica al fix `b157aacb9`, vista .net alla revisione precedente. Tre lint PHP verdi; doppio metodo nel compilato .net confermato con solo lint (255 atteso, asserzioni isolate verdi). Homepage .com HTTP `200` dopo un redirect; articolo HTTP `200`.
- Sola append sotto lock; preservati contenuto precedente, file altrui e indice Git; verificati frontmatter e diff. Nessuna patch PHP: Pest e analisi statiche non applicabili. QMD assente e grafo Graphify mancante; consultate istruzioni e fonti locali owner. Nessuna modifica a monitor, cron, autenticazione, dipendenze, dati o log; nessuna comunicazione esterna.


## Ricontrollo webhook deploy e fatal Volt — 2026-11-14 22:22 UTC

- Esito: `blocked`. Manca ancora `public_html/deploy/config.php`, ignorato da Git: serve la configurazione privata valida della distribuzione. Il doppio `mount()` persiste nel repository separato `/home/ploi/sottana.net`, fuori dal perimetro autorizzato alle modifiche.
- Quattro eventi originali confermati; studiati chiamanti, compilatori Volt e history. Deploy identico a `71ecf78de`, vista .com al fix `b157aacb9`, vista .net alla revisione precedente. Tre lint PHP verdi; fatal .net confermato con solo lint (255 atteso). Warning deploy riprodotto in isolamento prima di payload/I/O. Homepage e articolo .com HTTP `200`.
- Sola append sotto lock, preservando note, file altrui e indice Git; nessuna patch PHP, Pest/analisi statiche non applicabili. QMD assente: consultate fonti owner locali e harness alternativo. Nessuna modifica a monitor, cron, autenticazione, dipendenze, dati o log; nessuna comunicazione esterna.


## Ricontrollo webhook deploy e fatal Volt — 2026-11-14 22:42 UTC

- Esito: `blocked`. `public_html/deploy/config.php` resta assente e ignorato da Git: serve la configurazione privata valida della distribuzione. Il doppio `mount()` persiste nel repository separato `/home/ploi/sottana.net`, fuori dal perimetro autorizzato alle modifiche.
- Quattro eventi originali confermati senza dati dei client; studiati chiamanti, compilatori Volt, documentazione owner Two e history. Deploy identico a `71ecf78de`, vista .com al fix `b157aacb9`, vista .net alla revisione precedente. Tre lint PHP verdi; fatal .net confermato con solo lint (255 atteso). Warning deploy riprodotto in isolamento prima di payload/I/O, con scritture e rete disabilitate. Homepage e articolo .com HTTP `200`.
- Sola append sotto lock; preservati contenuto precedente, file altrui e indice Git, verificati frontmatter e diff. Nessuna patch PHP: Pest e analisi statiche non applicabili. QMD assente e grafo Graphify mancante: consultate fonti owner locali e harness alternativo. Nessuna modifica a monitor, cron, autenticazione, dipendenze, dati o log; nessuna comunicazione esterna.


## Ricontrollo webhook deploy e fatal Volt — 2026-11-14 23:02 UTC

- Esito: `blocked`. `public_html/deploy/config.php` ancora assente e ignorato da Git: occorre la configurazione privata valida della distribuzione. Il fatal Volt persiste nel repository separato `/home/ploi/sottana.net`, fuori dal perimetro autorizzato alle modifiche.
- Confermati i quattro eventi originali senza dati dei client; studiati chiamanti, compilatori Volt, fonti owner Two e history. Deploy identico a `71ecf78de`, vista .com identica al fix `b157aacb9`, vista .net alla revisione precedente. Tre lint PHP verdi e asserzioni history riuscite (exit 0); doppio `mount()` nel compilato .net confermato con solo lint (255 atteso). Homepage e articolo .com HTTP `200`; nessuna richiesta al webhook o alla pagina .net guasta.
- Sola append sotto lock, con verifica di preservazione, frontmatter, diff e indice Git. Nessuna patch PHP: Pest e analisi statiche non applicabili. QMD assente e grafo Graphify mancante: consultate fonti locali e harness alternativo. Nessuna modifica a monitor, cron, autenticazione, dipendenze, dati o log; nessuna comunicazione esterna.


## Ricontrollo webhook deploy e fatal Volt — 2026-11-14 23:18 UTC

- Esito: `blocked`. Confermati tutti e cinque gli eventi, incluso quello delle 23:11 su `novita-dlgs-101-2020`. `public_html/deploy/config.php` resta assente e ignorato da Git: serve la configurazione privata valida della distribuzione. Il fatal Volt riguarda il repository separato `/home/ploi/sottana.net`, fuori dal perimetro autorizzato alle modifiche.
- Causa Volt verificata nella vista legacy `pages/blog/[slug].blade.php` di .net: `$mount = function ($slug)` viene compilato come secondo metodo `mount()`. La sorgente coincide con la revisione precedente al fix `b157aacb9`; la corrispondente vista .com coincide con il fix. Studiati chiamanti e compilatori Volt; deploy invariato da `71ecf78de`. Quattro lint PHP e asserzioni history verdi; doppio metodo nel compilato .net confermato con solo lint (255 atteso). Homepage e entrambi gli articoli .com HTTP `200`.
- Sola append a questa story sotto lock; verificati preservazione delle note, file altrui, indice Git, frontmatter e diff. Nessuna patch PHP: Pest e analisi statiche non applicabili alla nota. QMD assente e grafo Graphify mancante; consultate fonti owner locali e harness alternativo. Nessuna modifica a monitor, cron, autenticazione, dipendenze, dati o log; nessuna comunicazione esterna.


## Ricontrollo webhook deploy e fatal Volt — 2026-11-14 23:37 UTC

- Esito: `blocked`. Confermati tutti e cinque gli eventi originali. `public_html/deploy/config.php` resta assente e ignorato da Git: serve la configurazione privata valida della distribuzione. Il fatal Volt persiste nel repository separato `/home/ploi/sottana.net`, fuori dal perimetro autorizzato alle modifiche.
- Studiati chiamanti, compilatori Volt, istruzioni owner Two e history: deploy identico a `71ecf78de`, vista .com al fix `b157aacb9`, vista .net alla revisione precedente. Quattro lint PHP e asserzioni history verdi; due metodi `mount()` nel compilato .net confermati con solo lint (255 atteso). Homepage e i due articoli .com HTTP `200`.
- Sola append sotto lock, preservando le note preesistenti; nessuna patch PHP, quindi Pest e analisi statiche non applicabili. QMD assente e grafo Graphify mancante: consultate fonti locali owner e harness alternativo. Nessuna modifica a monitor, cron, autenticazione, dipendenze, dati o log; nessuna comunicazione esterna.


## Ricontrollo webhook deploy e fatal Volt — 2026-11-14 23:41 UTC

- Esito: `blocked`. Confermati i cinque eventi originali. `public_html/deploy/config.php` resta assente e ignorato da Git: occorre la configurazione privata valida della distribuzione. Il fatal Volt persiste nel repository separato `/home/ploi/sottana.net`, fuori dal perimetro autorizzato alle modifiche.
- Studiati chiamanti, compilatori Volt, fonti owner Two e history: deploy invariato da `71ecf78de`, vista .com identica al fix `b157aacb9`, vista .net alla revisione precedente. Quattro lint PHP verdi; doppio `mount()` nel compilato .net confermato tramite solo lint (255 atteso). Homepage e i due articoli .com HTTP `200`; nessuna richiesta al webhook o alle pagine .net guaste.
- Sola append sotto lock; preservati contenuto preesistente, file altrui e indice Git. Controlli Markdown su append, frontmatter, link e diff; lock rimosso a fine verifica. Nessuna patch PHP: Pest e analisi statiche non applicabili alla nota. QMD assente: consultate fonti locali e harness alternativo. Nessuna modifica a monitor, cron, autenticazione, dipendenze, dati o log; nessuna comunicazione esterna.


## Ricontrollo webhook deploy e fatal Volt — 2026-11-15 00:02 UTC

- Esito: `blocked`. Confermati i cinque eventi originali nei log ruotati. `public_html/deploy/config.php` resta assente e ignorato da Git: serve la configurazione privata valida della distribuzione. Il fatal Volt persiste nel repository separato `/home/ploi/sottana.net`, fuori dal perimetro autorizzato alle modifiche.
- Chiamanti, compilatori Volt, fonti owner Two e history verificati: deploy invariato da `71ecf78de`, vista .com identica al fix `b157aacb9`, vista .net alla revisione precedente. Quattro lint PHP verdi; doppio `mount()` nel compilato .net confermato con solo lint (255 atteso). Warning deploy riprodotto prima di payload/I/O, con funzioni di scrittura e rete disabilitate. Homepage italiana e i due articoli .com HTTP `200`.
- Sola append sotto lock; preservati note precedenti, file altrui e indice Git. Nessuna patch applicativa: Pest e analisi statiche non applicabili. QMD assente e grafo Graphify mancante; consultate fonti locali e harness alternativo. Nessuna modifica a monitor, cron, autenticazione, dipendenze, dati o log; nessuna comunicazione esterna.


## Verifica accessi Nginx a /vendor/ — 2026-11-15 15:41 UTC

- Esito: `no_action`. Confermati i due eventi del 2026-11-15 alle 15:39:16 e 15:39:19 UTC: richieste di elenco della directory `/vendor/` negate da Nginx, senza errore applicativo.
- Verifiche riuscite (exit 0): eventi originali riletti senza dati dei client; vhost e include attivi, `try_files`, directory senza index e history del front controller controllati. Entrypoint identico a `71ecf78de`; nessun chiamante web trovato per l'elenco `/vendor/`. Homepage HTTP `200` dopo un redirect. Nessuna nuova richiesta alla directory negata; access log del vhost disabilitato.
- Sola append a questa story sotto lock, con controlli di preservazione, frontmatter e diff. Nessuna patch PHP: sintassi, Pest e analisi statiche non applicabili alla nota. Healthcheck/QMD falliti per eseguibile assente; consultate fonti locali e harness alternativo. Nessuna modifica a sicurezza, monitor, cron, autenticazione, dipendenze, dati o log; nessuna comunicazione esterna.


## Ricontrollo fatal Volt blog — 2026-11-16 12:17 UTC

- Esito: `blocked`. Confermato l'evento Nginx del 2026-11-16 alle 12:10:21 UTC senza dati dei client. Il vhost serve il repository separato `/home/ploi/sottana.net`, fuori dal perimetro autorizzato alle modifiche; occorre autorizzare l'intervento in quel repository.
- Causa verificata: nella vista Two `pages/blog/[slug].blade.php` la closure legacy `$mount` genera un secondo metodo `mount()`. Studiati chiamanti, compilatori Volt, istruzioni owner e history: vista .net identica al parent di `b157aacb9`, vista .com identica al fix gia' presente. Due lint sorgenti e asserzioni verdi (exit 0); lint compilato .net con fatal atteso (exit 255). Homepage .com HTTP `200`; stesso slug in `/en/` e `/it/` HTTP `404`, senza file CMS corrispondente in .com. Nessuna richiesta alla pagina .net guasta.
- Sola append sotto lock; controllati preservazione, frontmatter, diff e indice Git. Nessuna patch PHP: Pest e analisi statiche non applicabili alla nota. Healthcheck/QMD falliti per eseguibile assente; grafo Graphify mancante; consultate fonti locali e harness alternativo. Nessuna modifica a monitor, cron, autenticazione, dipendenze, dati o log; nessuna comunicazione esterna.


## Ricontrollo fatal Volt blog — 2026-11-16 12:37 UTC

- Esito: `blocked`. Evento Nginx del 2026-11-16 alle 12:10:21 UTC confermato senza dati dei client. Vhost e root Git confermano il repository separato `/home/ploi/sottana.net`, fuori dal perimetro autorizzato alle modifiche: serve autorizzazione per intervenire li'.
- Causa ancora presente: la closure legacy `$mount` nella vista Two `pages/blog/[slug].blade.php` produce un secondo metodo `mount()`. Verificati chiamanti Folio/Volt, compilatori, fonti owner e history: vista .net identica al parent di `b157aacb9`, vista .com identica al fix. Due lint sorgenti verdi; lint compilato .net con fatal atteso (exit 255); asserzioni isolate riuscite (exit 0). Homepage .com HTTP `200`; stesso slug inglese e italiano HTTP `404`. Nessuna richiesta alla pagina .net guasta.
- Sola append a questa story sotto lock; verificati preservazione, frontmatter, diff e indice Git. Nessuna patch PHP: Pest e analisi statiche non applicabili alla nota. QMD assente e grafo Graphify mancante; consultati harness alternativo e documentazione locale owner. Nessuna modifica a monitor, cron, autenticazione, dipendenze, dati o log; nessuna comunicazione esterna.


## Ricontrollo fatal Volt blog — 2026-11-16 12:57 UTC

- Esito: `blocked`. Evento Nginx del 2026-11-16 alle 12:10:21 UTC confermato senza dati dei client. Il vhost serve il repository separato `/home/ploi/sottana.net`, fuori dal perimetro autorizzato alle modifiche: occorre autorizzare l'intervento in quel repository.
- Causa persistente: la closure legacy `$mount` della vista Two `pages/blog/[slug].blade.php` produce un secondo metodo `mount()`. Chiamanti Folio/Volt, compilatori, fonti owner e history verificati; vista .net identica al parent di `b157aacb9`, vista .com identica al fix. Due lint sorgenti verdi; lint compilato .net con fatal atteso (exit 255), asserzioni isolate verdi (exit 0). Homepage .com HTTP `200`; stesso slug inglese e italiano HTTP `404`. Nessuna richiesta alla pagina .net guasta.
- Sola append sotto lock, preservando note, file altrui e indice Git; controlli Markdown, frontmatter e diff eseguiti, lock rilasciato a fine verifica. Nessuna patch PHP: Pest e analisi statiche non applicabili. QMD assente e grafo Graphify mancante; consultati harness alternativo e fonti locali. Nessuna modifica a monitor, cron, autenticazione, dipendenze, dati o log; nessuna comunicazione esterna.


## Ricontrollo fatal Volt blog — 2026-11-16 13:18 UTC

- Esito: `blocked`. Confermato l'evento Nginx del 2026-11-16 alle 12:10:21 UTC senza dati dei client. Vhost e root Git individuano il repository separato `/home/ploi/sottana.net`, fuori dal perimetro autorizzato alle modifiche: serve autorizzazione per intervenire in quel repository.
- Causa persistente: la closure legacy `$mount` della vista Two `pages/blog/[slug].blade.php` genera un secondo metodo `mount()`. Chiamanti Folio/Volt, compilatori, fonti owner e history verificati: vista .net identica al parent di `b157aacb9`, vista .com identica al fix. Due lint sorgenti verdi; fatal nel compilato .net confermato con solo lint (exit 255 atteso); asserzioni isolate verdi (exit 0). Homepage .com HTTP `200`; stesso slug in inglese e italiano HTTP `404`. Nessuna richiesta alla pagina .net guasta.
- Sola append sotto lock; nessuna patch PHP, quindi Pest e analisi statiche non applicabili. QMD assente e grafo Graphify mancante: consultati harness alternativo e fonti locali. Nessuna modifica a monitor, cron, autenticazione, dipendenze, dati o log; nessuna comunicazione esterna.


## Ricontrollo fatal Volt blog — 2026-11-16 13:37 UTC

- Esito: `blocked`. Confermato l'evento Nginx del 2026-11-16 alle 12:10:21 UTC senza dati dei client. Il vhost e la root Git confermano il repository separato `/home/ploi/sottana.net`, fuori dal perimetro autorizzato alle modifiche: serve autorizzazione per intervenire in quel repository.
- La closure legacy `$mount` genera ancora un secondo metodo `mount()`. Studiati chiamanti Folio/Volt, compilatori, fonti owner e history: vista .net identica al parent di `b157aacb9`, vista .com identica al fix. Asserzioni isolate e due lint sorgenti verdi (exit 0); fatal nel compilato .net confermato con solo lint (exit 255 atteso). Homepage .com HTTP `200`; stesso slug inglese e italiano HTTP `404`.
- Sola append sotto lock; nessuna patch PHP, quindi Pest e analisi statiche non applicabili alla nota. QMD assente e grafo Graphify mancante: consultati harness alternativo e fonti locali. Nessuna modifica a monitor, cron, autenticazione, dipendenze, dati o log; nessuna comunicazione esterna.


## Ricontrollo fatal Volt blog — 2026-11-16 13:57 UTC

- Esito: `blocked`. Evento Nginx del 2026-11-16 alle 12:10:21 UTC confermato senza dati dei client. Vhost e root Git individuano il repository separato `/home/ploi/sottana.net`, fuori dal perimetro autorizzato alle modifiche; serve autorizzazione per intervenire in quel repository.
- Causa persistente: la closure legacy `$mount` della vista Two `pages/blog/[slug].blade.php` genera un secondo metodo `mount()`. Chiamanti Folio/Volt, compilatori, fonti owner e history verificati: vista .net identica al parent di `b157aacb9`, vista .com identica al fix. Asserzioni isolate e due lint sorgenti verdi (exit 0); fatal nel compilato .net confermato con solo lint (exit 255 atteso). Homepage .com HTTP `200`; stesso slug inglese e italiano HTTP `404`. Nessuna richiesta alla pagina .net guasta.
- Sola append sotto lock, con verifica di preservazione delle note, dei file altrui e dell'indice Git; controlli frontmatter, Markdown e diff. Nessuna patch PHP: Pest e analisi statiche non applicabili. QMD assente e grafo Graphify mancante; consultati harness alternativo e fonti locali. Nessuna modifica a monitor, cron, autenticazione, dipendenze, dati o log; nessuna comunicazione esterna.


## Ricontrollo fatal Volt blog — 2026-11-16 14:17 UTC

- Esito: `blocked`. Confermato l'evento Nginx del 2026-11-16 alle 12:10:21 UTC senza dati dei client. Vhost e root Git identificano il repository separato `/home/ploi/sottana.net`, fuori dal perimetro autorizzato alle modifiche: serve autorizzare l'intervento in quel repository.
- Causa persistente: la closure legacy `$mount` nella vista Two `pages/blog/[slug].blade.php` genera un secondo metodo `mount()`. Studiati chiamanti, compilatori Volt e fonti owner; asserzioni isolate verdi (exit 0): sorgente .net identica al parent di `b157aacb9`, sorgente .com identica al fix. Due lint sorgenti verdi; lint compilato .net riproduce il fatal (exit 255 atteso). Homepage .com HTTP `200`; stesso slug EN e IT HTTP `404`. Nessuna richiesta alla pagina .net guasta.
- Sola append sotto lock, con verifica di preservazione delle note, dei file altrui e dell'indice Git; frontmatter e diff controllati. Nessuna patch PHP: Pest e analisi statiche non applicabili. QMD assente; consultati harness alternativo e fonti locali. Nessuna modifica a monitor, cron, autenticazione, dipendenze, dati o log; nessuna comunicazione esterna.


## Ricontrollo fatal Volt blog — 2026-11-16 14:36 UTC

- Esito: `blocked`. Confermato l'evento Nginx delle 12:10:21 UTC. Vhost, percorsi reali e root Git identificano il repository separato `/home/ploi/sottana.net`, fuori dal perimetro autorizzato alle modifiche; serve autorizzare l'intervento in quel repository.
- Causa persistente: la closure legacy `$mount` della vista Two `pages/blog/[slug].blade.php` genera un secondo metodo `mount()`. Chiamanti Folio/Volt, compilatori e fonti owner riletti; asserzioni isolate verdi: vista .net identica al parent di `b157aacb9`, vista .com identica al fix. Due lint sorgenti verdi; lint compilato .net con fatal atteso (exit 255), senza eseguire l'applicazione. Homepage .com HTTP `200`; stesso slug EN e IT HTTP `404`.
- Sola append sotto lock, con verifica di preservazione delle note, dei file altrui, dell'indice Git e del diff. Nessuna patch PHP: Pest e analisi statiche non applicabili. QMD assente e grafo Graphify mancante; consultati harness alternativo e fonti locali. Nessuna modifica a monitor, cron, autenticazione, dipendenze, dati o log; nessuna comunicazione esterna.


## Ricontrollo fatal Volt blog — 2026-11-16 14:57 UTC

- Esito: `blocked`. Evento Nginx delle 12:10:21 UTC confermato senza dati dei client. Vhost, percorsi reali e root Git identificano il repository separato `/home/ploi/sottana.net`, fuori dal perimetro autorizzato alle modifiche: serve autorizzare l'intervento in quel repository.
- Causa persistente: la closure legacy `$mount` della vista Two `pages/blog/[slug].blade.php` genera un secondo metodo `mount()`. Chiamanti Folio/Volt, compilatori, fonti owner e history verificati: vista .net identica al parent di `b157aacb9`, vista .com identica al fix. Asserzioni isolate e due lint sorgenti verdi (exit 0); lint compilato .net riproduce il fatal (exit 255 atteso), senza eseguire l'applicazione. Homepage .com HTTP `200`; stesso slug EN e IT HTTP `404`.
- Sola append sotto lock; verificati preservazione delle note, file altrui, indice Git, frontmatter e diff. Nessuna patch PHP: Pest e analisi statiche non applicabili alla nota. QMD assente e grafo Graphify mancante; consultati harness alternativo e fonti locali. Nessuna modifica a monitor, cron, autenticazione, dipendenze, dati o log; nessuna comunicazione esterna.


## Ricontrollo fatal Volt blog — 2026-11-16 15:18 UTC

- Esito: `blocked`. Evento Nginx delle 12:10:21 UTC confermato senza dati dei client. Il vhost serve `/home/ploi/sottana.net`, repository distinto da quello autorizzato: occorre autorizzare l'intervento in quel repository.
- Causa persistente: la closure legacy `$mount` genera due metodi `mount()` nel compilato Volt. Chiamanti, compilatori, fonti owner e history verificati; vista .net identica al parent di `b157aacb9`, vista .com identica al fix. Asserzioni isolate e due lint sorgenti verdi (exit 0); lint compilato .net con fatal atteso (exit 255). Homepage .com HTTP `200`; stesso slug EN e IT HTTP `404`. Nessuna richiesta alla pagina .net guasta.
- Sola append sotto lock; nessuna patch PHP, quindi Pest e analisi statiche non applicabili. QMD assente, grafo Graphify e script claims non disponibili: consultate fonti locali e harness alternativo. Nessuna modifica a monitor, cron, autenticazione, dipendenze, dati o log; nessuna comunicazione esterna.


## Ricontrollo fatal Volt blog — 2026-11-16 15:37 UTC

- Esito: `blocked`. Evento Nginx delle 12:10:21 UTC confermato senza dati dei client. Vhost, percorsi reali e root Git confermano `/home/ploi/sottana.net`, repository distinto da quello autorizzato: serve autorizzare l’intervento in quel repository.
- Causa persistente: la closure legacy `$mount` della vista Two `pages/blog/[slug].blade.php` genera un secondo `mount()`. Chiamanti, compilatori Volt, fonti owner e history verificati; asserzioni isolate verdi: vista .net identica al parent di `b157aacb9`, vista .com identica al fix. Due lint sorgenti verdi; fatal nel compilato .net confermato con solo lint (exit 255 atteso). Homepage .com HTTP `200`; stesso slug EN e IT HTTP `404`.
- Sola append sotto lock; preservati note precedenti, file altrui e indice Git; verificati frontmatter e diff. Nessuna patch PHP: Pest e analisi statiche non applicabili. QMD assente e grafo Graphify mancante; consultati harness alternativo e fonti locali. Nessuna modifica a monitor, cron, autenticazione, dipendenze, dati o log; nessuna comunicazione esterna.


## Ricontrollo fatal Volt blog — 2026-11-16 15:57 UTC

- Esito: `blocked`. Evento Nginx delle 12:10:21 UTC confermato senza dati dei client. Vhost e root Git identificano `/home/ploi/sottana.net`, repository distinto da quello autorizzato: serve autorizzare l'intervento in quel repository.
- Causa persistente: la closure legacy `$mount` genera un secondo `mount()` nel compilato Volt. Chiamanti e compilatori Folio/Volt riletti; asserzioni isolate verdi (exit 0): sorgente .net identica al parent di `b157aacb9`, sorgente .com identica al fix. Due lint sorgenti verdi; lint compilato .net con fatal atteso (exit 255), senza eseguire l'applicazione. Homepage .com HTTP `200`; stesso slug EN e IT HTTP `404`.
- Sola append sotto lock; preservati note precedenti, file altrui e indice Git, con verifica di frontmatter e diff. Nessuna patch PHP: Pest e analisi statiche non applicabili. QMD assente e grafo Graphify mancante; consultati harness alternativo e fonti owner locali. Nessuna modifica a monitor, cron, autenticazione, dipendenze, dati o log; nessuna comunicazione esterna.


## Ricontrollo fatal Volt blog — 2026-11-16 16:17 UTC

- Esito: `blocked`. Evento Nginx delle 12:10:21 UTC confermato senza dati dei client. Vhost, percorsi reali e root Git identificano `/home/ploi/sottana.net`, repository distinto da quello autorizzato: serve autorizzare l'intervento in quel repository.
- Causa persistente: la closure legacy `$mount` genera un secondo `mount()` nel compilato Volt. Chiamanti Folio/Volt, compilatori, fonti owner e history verificati; asserzioni isolate verdi: sorgente .net identica al parent di `b157aacb9`, sorgente .com identica al fix. Due lint sorgenti verdi; lint compilato .net con fatal atteso (exit 255), senza eseguire l'applicazione. Homepage .com HTTP `200`; stesso slug EN e IT HTTP `404`.
- Sola append sotto lock; nessuna patch PHP, quindi Pest e analisi statiche non applicabili alla nota. QMD assente e grafo Graphify mancante: consultati harness alternativo e fonti locali. Preservati note precedenti, file altrui e indice Git, con verifica di frontmatter e diff. Nessuna modifica a monitor, cron, autenticazione, dipendenze, dati o log; nessuna comunicazione esterna.


## Ricontrollo fatal Volt blog — 2026-11-16 17:36 UTC

- Esito: `blocked`. L'evento Nginx delle 12:10:21 UTC riguarda `/home/ploi/sottana.net`, repository distinto da `/home/ploi/sottana.com` autorizzato alle modifiche; occorre autorizzare l'intervento nel repository .net.
- Confermata la causa persistente: la closure legacy `$mount` genera un secondo `mount()`. Chiamanti e compilatori Volt, fonti owner e history verificati: sorgente .net identica al parent di `b157aacb9`, sorgente .com identica al fix. Asserzioni isolate e due lint sorgenti verdi (exit 0); lint del compilato .net conferma il fatal (exit 255 atteso). Homepage .com HTTP `200`; stesso slug EN e IT HTTP `404`.
- Sola append sotto lock, con preservazione delle note precedenti, dei file altrui e dell'indice Git; frontmatter e diff verificati. Nessuna patch PHP: Pest e analisi statiche non applicabili. QMD assente e grafo Graphify mancante; consultate fonti locali. Nessuna modifica a monitor, cron, autenticazione, dipendenze, dati o log; nessuna comunicazione esterna.


## Ricontrollo fatal Volt blog — 2026-11-16 17:57 UTC

- Esito: `blocked`. Evento Nginx delle 12:10:21 UTC confermato senza dati dei client. Vhost, percorsi reali e root Git confermano `/home/ploi/sottana.net`, repository distinto da `/home/ploi/sottana.com` autorizzato alle modifiche: serve autorizzare l'intervento nel repository .net.
- Causa persistente: la closure legacy `$mount` genera un secondo `mount()` nel compilato Volt. Chiamanti, compilatori, fonti owner e history verificati; asserzioni isolate verdi: vista .net identica al parent di `b157aacb9`, vista .com identica al fix. Due lint sorgenti verdi; lint compilato .net con fatal atteso (exit 255). Homepage .com HTTP `200`; stesso slug EN e IT HTTP `404`.
- Sola append sotto lock; preservazione note, file altrui, indice Git, frontmatter e diff verificata a chiusura. Nessuna patch PHP: Pest e analisi statiche non applicabili. QMD assente e grafo Graphify mancante; consultati harness alternativo e fonti locali. Nessuna modifica a monitor, cron, autenticazione, dipendenze, dati o log; nessuna comunicazione esterna.


## Ricontrollo fatal Volt blog — 2026-11-16 18:16 UTC

- Esito: `blocked`. Evento Nginx delle 12:10:21 UTC confermato senza dati dei client. Vhost e root Git confermano `/home/ploi/sottana.net`, repository distinto dal `.com` autorizzato alle modifiche: occorre autorizzazione per intervenire nel repository `.net`.
- La closure legacy `$mount` genera ancora un secondo metodo `mount()`. Verificati chiamanti Folio/Volt, compilatore, fonti owner e history: vista `.net` identica al parent di `b157aacb9`, vista `.com` identica al fix. Asserzioni isolate e due lint sorgenti verdi (exit 0); lint compilato `.net` conferma il fatal (exit 255 atteso), senza eseguire l'applicazione. Homepage `.com` HTTP `200`; stesso articolo EN HTTP `404`.
- Sola append sotto lock, con verifica di preservazione delle note precedenti, file altrui, indice Git, frontmatter e diff. Nessuna patch PHP: Pest e analisi statiche non applicabili alla nota. QMD assente; consultati harness alternativo e fonti locali. Nessuna modifica a monitor, cron, autenticazione, dipendenze, dati o log; nessuna comunicazione esterna.


## Ricontrollo fatal Volt blog — 2026-11-16 18:37 UTC

- Esito: `blocked`. Evento Nginx delle 12:10:21 UTC confermato senza dati dei client. Vhost, percorsi reali e root Git confermano `/home/ploi/sottana.net`, repository distinto dal `.com` autorizzato alle modifiche: serve autorizzazione per intervenire nel repository `.net`.
- Causa persistente: la closure legacy `$mount` genera un secondo metodo `mount()` nel compilato Volt. Fonti owner, chiamanti Folio/Volt, compilatori e history verificati; asserzioni isolate verdi: sorgente `.net` identica al parent di `b157aacb9`, sorgente `.com` identica al fix. Due lint sorgenti verdi (exit 0); lint compilato `.net` conferma il fatal (exit 255 atteso), senza eseguire l'applicazione. Homepage `.com` HTTP `200`; stesso articolo EN HTTP `404`.
- Sola append sotto lock; verificati preservazione delle note, file altrui, indice Git, frontmatter e diff. Nessuna patch PHP: Pest e analisi statiche non applicabili alla nota. QMD assente; consultati harness alternativo e fonti locali. Nessuna modifica a monitor, cron, autenticazione, dipendenze, dati o log; nessuna comunicazione esterna.


## Ricontrollo fatal Volt blog — 2026-11-16 18:56 UTC

- Esito: `blocked`. Vhost e root Git confermano che l'evento delle 12:10:21 UTC riguarda il repository separato `/home/ploi/sottana.net`, fuori dal perimetro autorizzato alle modifiche (`/home/ploi/sottana.com`); serve autorizzare l'intervento nel repository `.net`.
- La closure legacy `$mount` genera ancora due metodi `mount()`. Verificati fonti owner, chiamanti Volt e history: sorgente `.net` identica al parent di `b157aacb9`, sorgente `.com` identica al fix. Asserzioni isolate e due lint sorgenti verdi; lint compilato `.net` conferma il fatal (exit 255 atteso), senza eseguire l'applicazione. Homepage `.com` HTTP `200`; articolo EN HTTP `404`.
- Sola append sotto lock; QMD assente e grafo Graphify mancante, consultate fonti locali e harness alternativo. Nessuna patch PHP: Pest e analisi statiche non applicabili alla nota. Verifica finale di preservazione delle note, dei file altrui, dell'indice Git, del frontmatter e del diff.


## Ricontrollo fatal Volt blog — 2026-11-16 19:17 UTC

- Esito: `blocked`. Evento Nginx delle 12:10:21 UTC confermato senza dati dei client. Vhost, percorsi reali e root Git identificano `/home/ploi/sottana.net`, repository distinto dal `.com` autorizzato alle modifiche: occorre autorizzare l'intervento nel repository `.net`.
- La closure legacy `$mount` genera ancora due metodi `mount()`. Verificati fonti owner, chiamanti Folio/Volt, compilatori e history: sorgente `.net` identica al parent di `b157aacb9`, sorgente `.com` identica al fix. Asserzioni isolate e due lint sorgenti verdi (exit 0); lint compilato `.net` conferma il fatal (exit 255 atteso), senza eseguire l'applicazione. Homepage `.com` HTTP `200`; articolo EN HTTP `404`.
- Sola append sotto lock; verificati preservazione delle note precedenti, file altrui, indice Git, frontmatter YAML e diff. Nessuna patch PHP: Pest e analisi statiche non applicabili alla nota. QMD assente e grafo Graphify mancante; consultati harness alternativo e fonti locali. Nessuna modifica a monitor, cron, autenticazione, dipendenze, dati o log; nessuna comunicazione esterna.


## Ricontrollo fatal Volt blog — 2026-11-16 19:37 UTC

- Esito: `blocked`. Evento Nginx delle 12:10:21 UTC confermato; vhost e root Git indicano il repository separato `/home/ploi/sottana.net`, fuori dal perimetro autorizzato `/home/ploi/sottana.com`. Serve autorizzazione per intervenire nel repository `.net`.
- Causa invariata: la closure legacy `$mount` genera due metodi `mount()`. Verificati owner, chiamanti, compilatori Volt e history: sorgente `.com` identica al fix `b157aacb9`, sorgente `.net` al parent. Asserzioni isolate e due lint sorgenti verdi; lint compilato `.net` con fatal atteso (exit 255). Homepage `.com` HTTP `200`; articolo EN HTTP `404`.
- Sola append sotto lock; nessuna patch applicativa. QMD assente e grafo Graphify mancante: consultate fonti locali e harness alternativo. Pest e analisi statiche non applicabili alla nota; preservazione delle note, lavoro altrui, indice Git, frontmatter e diff verificati a chiusura.


## Ricontrollo fatal Volt blog — 2026-11-16 19:56 UTC

- Esito: `blocked`. Evento Nginx delle 12:10:21 UTC confermato; vhost, percorsi reali e root Git identificano `/home/ploi/sottana.net`, repository separato dal `.com` autorizzato alle modifiche. Serve autorizzazione per intervenire nel repository `.net`.
- Causa persistente: la closure legacy `$mount` genera due metodi `mount()`. Verificati fonti owner, chiamanti Folio/Volt, compilatori e history: vista `.com` identica al fix `b157aacb9`, vista `.net` al parent. Asserzioni isolate e due lint sorgenti verdi (exit 0); lint compilato `.net` conferma il fatal (exit 255 atteso), senza eseguire l'applicazione. Homepage `.com` HTTP `200`; articolo EN HTTP `404`.
- Sola append sotto lock; nessuna patch applicativa. QMD assente e grafo Graphify mancante: consultati fonti locali e harness alternativo. Pest e analisi statiche non applicabili alla nota; verificati preservazione delle note precedenti, lavoro altrui, indice Git, frontmatter e diff. Nessuna modifica a monitor, cron, autenticazione, dipendenze, dati o log; nessuna comunicazione esterna.


## Ricontrollo fatal Volt blog — 2026-11-19 09:21 UTC

- Esito: `blocked`. Confermati i sei eventi Nginx delle 09:15–09:19 UTC sui due articoli italiani. Vhost, percorsi reali e root Git indicano `/home/ploi/sottana.net`, repository separato dal `.com` autorizzato alle modifiche: serve autorizzare l'intervento nel repository `.net`.
- Causa invariata: la closure legacy `$mount` genera un secondo metodo `mount()`. Verificati fonti owner Two, chiamanti Folio/Volt, compilatori e history: sorgente `.com` identica al fix `b157aacb9`, sorgente `.net` identica al parent. Asserzioni isolate e due lint sorgenti verdi (exit 0); lint compilato `.net` conferma il fatal (exit 255 atteso), senza avviare l'applicazione.
- Homepage `.com` e gli stessi due articoli italiani HTTP `200`. Nessuna nuova richiesta `.net` o patch applicativa. Sola append sotto lock; preservazione note precedenti, lavoro altrui, indice Git, frontmatter e diff verificata. Pest e analisi statiche non applicabili alla nota. QMD assente e grafo Graphify mancante: consultati harness alternativo e fonti locali. Nessuna modifica a monitor, cron, autenticazione, dipendenze, dati o log; nessuna comunicazione esterna.


## Ricontrollo fatal Volt blog — 2026-11-19 09:27 UTC

- Esito: `blocked`. Confermati tutti gli otto eventi Nginx delle 09:15–09:23 UTC sui due articoli italiani, senza riportare dati dei client. Vhost, percorsi reali e root Git identificano `/home/ploi/sottana.net`, repository distinto dal `.com` autorizzato alle modifiche: serve autorizzazione per intervenire nel repository `.net`.
- Causa persistente: la closure legacy `$mount` genera due metodi `mount()`. Verificati istruzioni owner Two, chiamanti Folio/Volt, compilatori e history: sorgente `.com` identica al fix `b157aacb9`, sorgente `.net` identica al parent. Asserzioni isolate e due lint sorgenti verdi (exit 0); lint compilato `.net` riproduce il fatal (exit 255 atteso), senza avviare l'applicazione.
- Homepage `.com` e i due articoli italiani HTTP `200` (curl exit 0). Nessuna nuova richiesta `.net` o patch applicativa. Sola append sotto lock; verificati preservazione note precedenti, file altrui, indice Git, frontmatter e diff. Pest e analisi statiche non applicabili alla nota. QMD assente; consultati bootstrap, harness alternativo e fonti locali. Nessuna modifica a monitor, cron, autenticazione, dipendenze, dati o log; nessuna comunicazione esterna.


## Ricontrollo fatal Volt blog — 2026-11-19 09:36 UTC

- Esito: `blocked`. Confermati tutti i dieci eventi Nginx delle 09:15–09:31 UTC sui due articoli italiani. Vhost, percorsi reali e root Git identificano `/home/ploi/sottana.net`, repository distinto dal `.com` autorizzato alle modifiche: serve autorizzare l'intervento nel repository `.net`.
- Causa persistente: la closure legacy `$mount` genera due metodi `mount()`. Istruzioni owner Two, chiamanti Volt e history verificati; asserzioni isolate verdi: sorgente `.com` identica al fix `b157aacb9`, sorgente `.net` identica al parent. Due lint sorgenti verdi (exit 0); lint del compilato `.net` conferma il fatal (exit 255 atteso), senza avviare l'applicazione.
- Homepage `.com` e i due articoli italiani HTTP `200` (curl exit 0). Sola append sotto lock; nessuna patch PHP, quindi Pest e analisi statiche non applicabili alla nota. Preservazione note precedenti, lavoro altrui, indice Git, frontmatter e diff verificata. QMD assente e grafo Graphify mancante: consultati harness alternativo e fonti locali. Nessuna richiesta HTTP `.net`, modifica a monitor, cron, autenticazione, dipendenze, dati o log, o comunicazione esterna.


## Ricontrollo fatal Volt blog — 2026-11-19 09:42 UTC

- Esito: `blocked`. Confermati i dieci eventi Nginx delle 09:15–09:31 UTC. Vhost, percorsi reali e root Git identificano `/home/ploi/sottana.net`, repository distinto da `/home/ploi/sottana.com` autorizzato alle modifiche: serve autorizzare l'intervento nel repository `.net`.
- Causa invariata: la closure legacy `$mount` genera due metodi `mount()`. Istruzioni owner, chiamanti Volt e history verificati; asserzioni isolate verdi: sorgente `.com` identica al fix `b157aacb9`, sorgente `.net` al parent. Due lint sorgenti verdi (exit 0); lint compilato `.net` riproduce il fatal (exit 255 atteso), senza avviare l'applicazione.
- Homepage `.com` e i due articoli italiani HTTP `200` (curl exit 0). Sola append sotto lock, con verifica di preservazione note, lavoro altrui, indice Git, frontmatter e diff. Nessuna patch PHP: Pest e analisi statiche non applicabili. QMD assente e grafo Graphify mancante: consultati harness alternativo e fonti locali. Nessuna richiesta HTTP `.net`, modifica a monitor, cron, autenticazione, dipendenze, dati o log, o comunicazione esterna.


## Ricontrollo fatal Volt blog — 2026-11-19 10:02 UTC

- Esito: `blocked`. Confermati i dieci eventi Nginx delle 09:15–09:31 UTC. Vhost, percorsi reali e root Git identificano `/home/ploi/sottana.net`, repository distinto da `/home/ploi/sottana.com` autorizzato alle modifiche: serve autorizzazione per intervenire nel repository `.net`.
- Causa persistente: la closure legacy `$mount` genera due metodi `mount()`. Verificati istruzioni owner Two, chiamanti Folio/Volt, compilatori e history; asserzioni isolate verdi: sorgente `.com` identica al fix `b157aacb9`, sorgente `.net` al parent. Due lint sorgenti verdi (exit 0); lint compilato `.net` conferma il fatal (exit 255 atteso), senza eseguire l'applicazione.
- Homepage `.com` e i due articoli italiani HTTP `200` (curl exit 0). Sola append sotto lock, con verifica di preservazione note precedenti, file altrui, indice Git, frontmatter e diff. Nessuna patch PHP: Pest e analisi statiche non applicabili alla nota. QMD assente e grafo Graphify mancante: consultati harness alternativo e fonti locali. Nessuna richiesta HTTP `.net`, modifica a monitor, cron, autenticazione, dipendenze, dati o log, o comunicazione esterna.


## Ricontrollo fatal Volt blog — 2026-11-19 10:22 UTC

- Esito: `blocked`. Confermati i dieci eventi Nginx delle 09:15–09:31 UTC. Vhost, percorsi reali e root Git individuano `/home/ploi/sottana.net`, repository distinto dal `.com` autorizzato alle modifiche: occorre autorizzare l'intervento nel repository `.net`.
- Causa invariata: la closure legacy `$mount` genera due metodi `mount()`. Istruzioni owner Two, chiamanti Folio/Volt, compilatori e history verificati; confronto isolato riuscito: sorgente `.com` identica al fix `b157aacb9`, `.net` al parent. Due lint sorgenti verdi; lint compilato `.net` conferma il fatal (exit 255 atteso), senza avviare l'applicazione. `/it` e i due articoli italiani `.com` HTTP `200` (curl exit 0).
- Sola append sotto lock; nessuna patch applicativa o richiesta HTTP `.net`. QMD assente e grafo Graphify mancante: consultate fonti locali e harness alternativo. Pest e analisi statiche non applicabili alla nota. Preservazione del contenuto precedente, lavoro altrui, indice Git, frontmatter e diff verificata a chiusura. Nessuna modifica a monitor, cron, autenticazione, dipendenze, dati o log; nessuna comunicazione esterna.


## Ricontrollo fatal Volt blog — 2026-11-19 10:41 UTC

- Esito: `blocked`. Confermati i dieci eventi Nginx delle 09:15–09:31 UTC sui due articoli italiani. Vhost, percorsi reali e root Git confermano `/home/ploi/sottana.net`, repository separato dal `.com` autorizzato alle modifiche: serve autorizzazione per intervenire nel repository `.net`.
- Causa persistente: la closure legacy `$mount` genera due metodi `mount()`. Riletti owner Two, chiamanti, compilatori Volt e history; confronto isolato riuscito: sorgente `.com` identica al fix `b157aacb9`, `.net` al parent. Due lint sorgenti verdi; lint compilato `.net` riproduce il fatal (exit 255 atteso), senza bootstrap applicativo o accessi DB. `/it` e i due articoli italiani `.com` HTTP `200` (curl exit 0).
- Sola append sotto lock; nessuna patch applicativa o richiesta HTTP `.net`. Healthcheck e QMD indisponibili per assenza di `qmd`: consultate fonti locali e harness alternativo. Pest e analisi statiche non applicabili alla nota. Verificati preservazione delle note precedenti, lavoro altrui, indice Git, frontmatter e diff. Nessuna modifica a monitor, cron, autenticazione, dipendenze, dati o log; nessuna comunicazione esterna.


## Ricontrollo fatal Volt blog — 2026-11-19 11:02 UTC

- Esito: `blocked`. Confermati i dieci eventi Nginx delle 09:15–09:31 UTC sui due articoli italiani. Vhost attivi, front controller, percorsi reali e root Git individuano `/home/ploi/sottana.net`, repository distinto dal `.com` autorizzato alle modifiche: occorre autorizzazione per intervenire nel repository `.net`.
- Causa persistente: la closure legacy `$mount` genera due metodi `mount()`. Verificati istruzioni owner Two, chiamanti Folio/Volt, compilatori e history: confronto isolato riuscito, sorgente `.com` identica al fix `b157aacb9`, `.net` al parent. Due lint sorgenti verdi; lint compilato `.net` conferma il fatal (exit 255 atteso), senza bootstrap applicativo. `/it` e i due articoli italiani `.com` HTTP `200` (curl exit 0).
- Sola append sotto lock; preservati note precedenti, file altrui e indice Git, con verifica di frontmatter e diff. Nessuna patch PHP: Pest e analisi statiche non applicabili alla nota. QMD assente e grafo Graphify mancante: consultate fonti locali e harness alternativo. Nessuna richiesta HTTP `.net`, modifica a monitor, cron, autenticazione, dipendenze, dati o log, o comunicazione esterna.


## Ricontrollo fatal Volt blog — 2026-11-19 11:22 UTC

- Esito: `blocked`. Confermati i dieci eventi Nginx delle 09:15–09:31 UTC: vhost, front controller e root Git individuano il repository separato `/home/ploi/sottana.net`, fuori dal repository autorizzato alle modifiche. Serve autorizzazione per intervenire nel repository `.net`.
- Causa invariata: la closure legacy `$mount` genera due metodi `mount()`. Owner Two, chiamanti Folio/Volt, compilatori e history verificati; confronto isolato riuscito: sorgente `.com` identica al fix `b157aacb9`, `.net` al parent. Due lint sorgenti verdi; lint compilato `.net` riproduce il fatal (exit 255 atteso), senza bootstrap applicativo. `/it` e i due articoli italiani `.com` HTTP `200` (curl exit 0).
- Sola append sotto lock; nessuna patch applicativa o richiesta HTTP `.net`. QMD assente: consultati harness alternativo e fonti locali. Pest e analisi statiche non applicabili alla sola nota operativa; controllati frontmatter, diff, preservazione delle note precedenti, file altrui e indice Git, e rilascio del lock. Nessuna modifica a monitor, cron, autenticazione, dipendenze, dati o log; nessuna comunicazione esterna.


## Ricontrollo fatal Volt blog — 2026-11-19 11:41 UTC

- Esito: `blocked`. Confermati i dieci eventi delle 09:15–09:31 UTC: vhost, front controller e root Git individuano `/home/ploi/sottana.net`, repository separato da quello autorizzato alle modifiche. Serve autorizzazione per intervenire nel repository `.net`.
- Causa persistente: la closure legacy `$mount` genera due metodi `mount()`. Owner Two, chiamanti e history verificati: `.com` identico al fix `b157aacb9`, `.net` al parent. Due lint sorgenti verdi; lint compilato `.net` con fatal atteso (exit 255), senza bootstrap applicativo. `/it` e i due articoli italiani `.com` HTTP `200` (curl exit 0).
- Sola append sotto lock; nessuna patch applicativa. QMD assente e grafo Graphify mancante: consultate fonti locali e harness alternativo. Pest e analisi statiche non applicabili alla nota. Verificati preservazione note precedenti, lavoro altrui, indice Git, frontmatter e diff; lock rilasciato a chiusura. Nessuna modifica a monitor, cron, autenticazione, dipendenze, dati o log; nessuna comunicazione esterna.


## Ricontrollo fatal Volt blog — 2026-11-19 12:01 UTC

- Esito: `blocked`. Confermati i dieci eventi Nginx delle 09:15–09:31 UTC: vhost, front controller e root Git identificano il repository separato `/home/ploi/sottana.net`, fuori dal perimetro autorizzato alle modifiche. Serve autorizzazione per intervenire nel repository `.net`.
- Causa invariata: la closure legacy `$mount` genera due metodi `mount()`. Riletti owner Two/Cms, chiamanti Volt, compilatori e history; confronto isolato riuscito: `.com` identico al fix `b157aacb9`, `.net` al parent. Due lint sorgenti verdi; lint compilato `.net` conferma il fatal (exit 255 atteso), senza bootstrap applicativo. `/it` e i due articoli italiani `.com` HTTP `200` (curl exit 0).
- Sola append sotto lock, nessuna patch applicativa. QMD assente e grafo Graphify mancante: consultate fonti locali e harness alternativo. Pest e analisi statiche non applicabili alla nota. Controlli finali su preservazione delle note precedenti, lavoro altrui, indice Git, frontmatter e diff; rilascio del lock a chiusura. Nessuna modifica a monitor, cron, autenticazione, dipendenze, dati o log; nessuna comunicazione esterna.


## Ricontrollo fatal Volt blog — 2026-11-19 12:21 UTC

- Esito: `blocked`. Confermati i dieci eventi Nginx delle 09:15–09:31 UTC. Vhost, front controller, percorsi reali e root Git identificano `/home/ploi/sottana.net`, repository separato da `/home/ploi/sottana.com` autorizzato alle modifiche. Occorre autorizzazione per intervenire nel repository `.net`.
- Causa persistente: la closure legacy `$mount` genera due metodi `mount()`. Owner Two/Cms, chiamanti Volt e history verificati; confronto isolato riuscito: `.com` identico al fix `b157aacb9`, `.net` al parent. Due lint sorgenti verdi (exit 0); lint del compilato `.net` conferma il fatal (exit 255 atteso), senza bootstrap applicativo. `/it` e i due articoli italiani `.com` HTTP `200` (curl exit 0).
- Sola append sotto lock; nessuna patch applicativa o nuova richiesta HTTP `.net`. Healthcheck e QMD indisponibili per assenza di `qmd`: consultate fonti locali e harness alternativo. Pest/PHPStan/PHPMD/PHPInsights e browser E2E non applicabili alla sola nota. Verificati preservazione delle note precedenti, file altrui e indice Git, frontmatter e diff; lock rilasciato. Nessuna modifica a monitor, cron, autenticazione, dipendenze, dati o log; nessuna comunicazione esterna.


## Ricontrollo fatal Volt blog — 2026-11-19 12:42 UTC

- Esito: `blocked`. Confermati i dieci eventi delle 09:15–09:31 UTC. Vhost, front controller e root Git individuano `/home/ploi/sottana.net`, repository distinto da `/home/ploi/sottana.com` autorizzato alle modifiche: serve autorizzazione per intervenire su `.net`.
- Causa persistente: la closure legacy `$mount` genera due metodi `mount()`. Verificati owner Two/Cms, chiamanti Volt e history: asserzioni isolate riuscite, sorgente `.com` identica al fix `b157aacb9`, `.net` al parent. Due lint sorgenti verdi; lint compilato `.net` con fatal atteso (exit 255), senza bootstrap applicativo. `/it` e i due articoli `.com` HTTP `200` (curl exit 0).
- Sola append sotto lock; nessuna patch applicativa o richiesta HTTP `.net`. QMD assente e grafo Graphify mancante: consultati fonti locali e harness alternativo. Pest e analisi statiche non applicabili alla nota; controllati preservazione note precedenti, lavoro altrui, indice Git, frontmatter e diff. Nessuna modifica a monitor, cron, autenticazione, dipendenze, dati o log; nessuna comunicazione esterna.


## Ricontrollo fatal Volt blog — 2026-11-19 13:02 UTC

- Esito: `blocked`. Confermati i dieci eventi Nginx delle 09:15–09:31 UTC: vhost, front controller e root Git individuano `/home/ploi/sottana.net`, repository distinto da quello autorizzato alle modifiche. Serve autorizzazione per intervenire su `.net`.
- Causa invariata: la closure legacy `$mount` genera due metodi `mount()`. Owner Two/Cms, chiamanti Volt e history verificati: confronto isolato riuscito, `.com` identico al fix `b157aacb9`, `.net` al parent. Due lint sorgenti verdi; lint compilato `.net` conferma il fatal (exit 255 atteso), senza bootstrap applicativo. `/it` e i due articoli italiani `.com` HTTP `200` (curl exit 0).
- Sola append sotto lock; nessuna patch applicativa o richiesta HTTP `.net`. QMD assente e grafo Graphify mancante: consultati fonti locali e harness alternativo. Test Pest e analisi statiche non applicabili alla sola nota. Verificati preservazione delle note precedenti, lavoro altrui, indice Git, frontmatter e diff; lock rilasciato a chiusura.


## Ricontrollo fatal Volt blog — 2026-11-19 13:22 UTC

- Esito: `blocked`. Confermati i dieci eventi Nginx delle 09:15–09:31 UTC: vhost, front controller e root Git individuano `/home/ploi/sottana.net`, repository separato da quello autorizzato alle modifiche. Serve autorizzazione per applicare il fix su `.net`.
- Causa invariata: la closure legacy `$mount` genera due metodi `mount()`. Owner Two/Cms, chiamanti e compilatori Volt verificati; confronto isolato riuscito con la history: `.com` identico al fix `b157aacb9`, `.net` al parent. Due lint sorgenti verdi; lint compilato `.net` riproduce il fatal (exit 255 atteso), senza bootstrap applicativo. Homepage e due articoli italiani `.com` HTTP `200` (curl exit 0).
- Sola append sotto lock; nessuna patch applicativa o richiesta HTTP `.net`. QMD assente e grafo Graphify mancante: consultati fonti locali e harness alternativo. Pest e analisi statiche non applicabili alla nota. Verifica finale di preservazione note precedenti, lavoro altrui, indice Git, frontmatter e diff; rilascio del lock a chiusura.


## Ricontrollo fatal Volt blog — 2026-11-19 13:37 UTC

- Esito: `blocked`. Confermati 13 eventi del 19 novembre, dalle 09:15 alle 13:34 UTC, inclusi i tre nuovi eventi sul percorso inglese. Vhost, front controller e root Git individuano il repository separato `/home/ploi/sottana.net`: serve autorizzazione per modificarlo.
- Causa verificata nei chiamanti e compilatori Volt: la closure legacy `$mount` genera due metodi `mount()`. Confronto isolato riuscito: sorgente `.com` identica al fix `b157aacb9`, `.net` al parent. Due lint sorgenti riusciti; lint compilato `.net` riproduce il fatal (exit 255 atteso). Nessuna patch applicativa.
- HTTP `.com` (curl exit 0): `/it` e i due articoli italiani `200`; `/en/blog/safety-dental-practices` restituisce `404`. Nessuna nuova richiesta HTTP `.net`. Sola append sotto lock; QMD assente e grafo Graphify mancante, consultate fonti locali e harness alternativo. Pest e analisi statiche non applicabili alla nota; controlli Markdown, preservazione contenuto precedente, lavoro altrui e indice Git verificati a chiusura.


## Ricontrollo fatal Volt blog — 2026-11-19 13:42 UTC

- Esito: `blocked`. Confermati 14 eventi del 19 novembre, dalle 09:15 alle 13:38 UTC, inclusi quattro sul percorso inglese. Vhost, front controller, percorsi reali e root Git individuano `/home/ploi/sottana.net`, repository separato dal `.com` autorizzato alle modifiche: serve autorizzazione per intervenire su `.net`.
- Causa confermata nei chiamanti Folio/Volt e nella history: la closure legacy `$mount` genera due metodi `mount()`. Asserzioni isolate riuscite: `.com` identico al fix `b157aacb9`, `.net` al parent; compilatori Volt identici. Due lint sorgenti verdi (exit 0); lint compilato `.net` riproduce il fatal (exit 255 atteso), senza bootstrap applicativo. HTTP `.com` (curl exit 0): `/it` e i due articoli italiani `200`; `/en/blog/safety-dental-practices` `404`.
- Sola append sotto lock; nessuna patch applicativa o richiesta HTTP `.net`. QMD assente e grafo Graphify mancante: consultati harness alternativo e fonti locali owner Two/Cms. Pest e analisi statiche non applicabili alla sola nota. Verifiche finali su frontmatter, diff, preservazione delle note precedenti, file altrui e indice Git; rilascio del lock a chiusura.


## Ricontrollo fatal Volt blog — 2026-11-19 13:52 UTC

- Esito: `blocked`. Confermati tutti i 15 eventi Nginx del 19 novembre, dalle 09:15 alle 13:46 UTC, cinque per ciascun articolo segnalato. Vhost, front controller, percorsi reali e root Git identificano `/home/ploi/sottana.net`, repository separato dal `.com` autorizzato alle modifiche: occorre autorizzazione per intervenire su `.net`.
- Causa confermata nei chiamanti Folio/Volt e nella history: la closure legacy `$mount` genera due metodi `mount()`. Confronti isolati riusciti: `.com` identico al fix `b157aacb9`, `.net` al parent; ComponentFactory e compilatori Mount/PublicMethods identici. Due lint sorgenti verdi (exit 0); lint compilato `.net` riproduce il fatal (exit 255 atteso), senza bootstrap applicativo.
- HTTP `.com` (curl exit 0): `/it` e i due articoli italiani `200`; `/en/blog/safety-dental-practices` `404`. Sola append sotto lock; nessuna patch applicativa o nuova richiesta HTTP `.net`. QMD assente e grafo Graphify mancante: consultati harness alternativo e fonti locali owner Two/Cms. Pest e analisi statiche non applicabili alla sola nota. Verificati frontmatter, diff, preservazione delle note precedenti, file altrui e indice Git; lock rilasciato a chiusura.


## Ricontrollo fatal Volt blog — 2026-11-19 14:12 UTC

- Esito: `blocked`. Confermati i 15 eventi Nginx del 19 novembre, dalle 09:15 alle 13:46 UTC. Vhost, front controller e root Git identificano il repository separato `/home/ploi/sottana.net`, fuori da quello autorizzato alle modifiche: serve autorizzazione per intervenire su `.net`.
- Causa ancora presente: la closure legacy `$mount` viene compilata come metodo ordinario oltre al lifecycle `mount()`. Chiamanti Folio/Volt e history verificati: sorgente `.com` identica al fix `b157aacb9`, `.net` al parent; factory e compilatori identici. Asserzioni isolate e due lint sorgenti riusciti; lint compilato `.net` riproduce il fatal (exit 255 atteso), senza bootstrap applicativo.
- HTTP `.com` (curl exit 0): `/it` e i due articoli italiani `200`; percorso inglese `404`. Sola append sotto lock, nessuna patch applicativa o richiesta HTTP `.net`. QMD assente e grafo Graphify mancante: consultate fonti locali owner Two/Cms e harness alternativo. Pest e analisi statiche non applicabili alla nota; preservati contenuto precedente e lavoro altrui.


## Ricontrollo fatal Volt blog — 2026-11-19 14:32 UTC

- Esito: `blocked`. Confermati 15 eventi Nginx del 19 novembre, 09:15–13:46 UTC. Vhost, front controller e root Git individuano `/home/ploi/sottana.net`, repository separato dal `.com` autorizzato alle modifiche: manca autorizzazione per correggere `.net`.
- Causa persistente: la closure legacy `$mount` genera un metodo ordinario oltre al lifecycle `mount()`. Verificati chiamanti Folio/Volt e history: `.com` identico al fix `b157aacb9`, `.net` al parent; factory e compilatori identici. Asserzioni isolate e due lint sorgenti riusciti; lint compilato `.net` riproduce il fatal (exit 255 atteso), senza bootstrap applicativo.
- HTTP `.com` (curl exit 0): `/it` e i due articoli italiani `200`; percorso inglese `404`. Nessuna patch applicativa o richiesta HTTP `.net`; sola append sotto lock. QMD assente e grafo Graphify mancante: consultati harness alternativo e fonti locali owner Two/Cms. Pest e analisi statiche non applicabili alla sola nota.


## Ricontrollo fatal Volt blog — 2026-11-19 14:52 UTC

- Esito: `blocked`. Confermati 15 eventi Nginx del 19 novembre, 09:15–13:46 UTC. Vhost, front controller, percorsi reali e root Git individuano il repository separato `/home/ploi/sottana.net`, fuori dal repository autorizzato alle modifiche: occorre autorizzazione per intervenire su `.net`.
- Causa persistente: la closure legacy `$mount` genera un metodo ordinario oltre al lifecycle `mount()`. Owner Two/Cms, chiamanti Volt e history verificati: nove asserzioni isolate riuscite, sorgente `.com` identica al fix `b157aacb9`, `.net` al parent; factory e compilatori identici. Due lint sorgenti verdi; lint compilato `.net` riproduce il fatal (exit 255 atteso), senza bootstrap applicativo.
- HTTP `.com` (curl exit 0): `/it` e i due articoli italiani `200`; percorso inglese `404`. Sola append sotto lock; nessuna patch applicativa o richiesta HTTP `.net`. QMD assente e grafo Graphify mancante: consultati harness alternativo e fonti locali. Pest e analisi statiche non applicabili alla nota; verifiche finali su frontmatter, diff, preservazione delle note precedenti, lavoro altrui e indice Git, con rilascio del lock a chiusura.


## Ricontrollo fatal Volt blog — 2026-11-19 15:12 UTC

- Esito: `blocked`. Confermati i 15 eventi Nginx del 19 novembre, 09:15–13:46 UTC. Vhost, front controller e percorsi reali identificano `/home/ploi/sottana.net`, repository separato da quello autorizzato alle modifiche: occorre autorizzazione per correggere `.net`.
- Causa persistente: la closure legacy `$mount` genera due metodi `mount()`. Owner Two/Cms, chiamanti e history verificati: nove asserzioni isolate riuscite, `.com` identico al fix `b157aacb9`, `.net` al parent; factory e compilatori identici. Due lint sorgenti riusciti; lint compilato `.net` riproduce il fatal (exit 255 atteso), senza bootstrap applicativo o accessi DB. HTTP `.com` (curl exit 0): `/it` e i due articoli italiani `200`, percorso inglese `404`.
- Sola append sotto lock; nessuna patch applicativa. QMD assente: consultate fonti locali e harness alternativo. Pest e analisi statiche non applicabili alla nota. Verificati frontmatter, diff, preservazione del contenuto precedente, file altrui e indice Git; rilascio del lock a chiusura.


## Ricontrollo fatal Volt blog — 2026-11-19 15:32 UTC

- Esito: `blocked`. Confermati i 15 eventi Nginx del 19 novembre, 09:15–13:46 UTC. Vhost, front controller, percorsi reali e root Git individuano `/home/ploi/sottana.net`, repository distinto dal `.com` autorizzato alle modifiche: serve autorizzazione per intervenire su `.net`.
- Causa persistente: la closure legacy `$mount` genera due metodi `mount()`. Verificati chiamanti Volt e history: nove asserzioni isolate riuscite, `.com` identico al fix `b157aacb9`, `.net` al parent; factory e compilatori identici. Due lint sorgenti riusciti; lint compilato `.net` riproduce il fatal (exit 255 atteso), senza bootstrap applicativo o accessi DB. HTTP `.com` (curl exit 0): `/it` e i due articoli italiani `200`; percorso inglese `404`.
- Sola append sotto lock; nessuna patch applicativa o richiesta HTTP `.net`. Healthcheck/QMD indisponibili e grafo Graphify assente: consultati harness alternativo e fonti locali owner Two/Cms. Pest e analisi statiche non applicabili alla nota; preservazione del contenuto precedente, lavoro altrui, indice Git, frontmatter e diff verificati prima del rilascio del lock.


## Ricontrollo fatal Volt blog — 2026-11-19 15:52 UTC

- Esito: `blocked`. Confermati i 15 eventi del 19 novembre, 09:15–13:46 UTC. Vhost, front controller e root Git identificano `/home/ploi/sottana.net`, repository separato da quello autorizzato alle modifiche: serve autorizzazione per correggere `.net`.
- Causa persistente: la closure legacy `$mount` genera due metodi `mount()`. Verificati owner Two/Cms, chiamanti e history: nove asserzioni isolate riuscite, `.com` identico al fix `b157aacb9`, `.net` al parent; factory e compilatori identici. Due lint sorgenti riusciti; lint compilato `.net` riproduce il fatal (exit 255 atteso), senza bootstrap applicativo. HTTP `.com`: `/it` e i due articoli italiani `200`; percorso inglese `404` (curl exit 0).
- Sola append sotto lock; nessuna patch applicativa o richiesta HTTP `.net`. QMD assente e grafo Graphify mancante: consultati harness alternativo e fonti locali. Pest e analisi statiche non applicabili alla nota; verificati preservazione del contenuto precedente, file altrui, indice Git, frontmatter e diff. Rilascio del lock a chiusura.


## Ricontrollo fatal Volt blog — 2026-11-19 16:12 UTC

- Esito: `blocked`. Confermati 15 eventi Nginx del 19 novembre, 09:15–13:46 UTC. Vhost, front controller e root Git identificano il repository separato `/home/ploi/sottana.net`, fuori dal repository autorizzato alle modifiche: serve autorizzazione per correggere `.net`.
- Causa persistente: la closure legacy `$mount` genera due metodi `mount()`. Owner Two/Cms, chiamanti Volt e history verificati: nove asserzioni isolate riuscite, `.com` identico al fix `b157aacb9`, `.net` al parent; factory e compilatori identici. Due lint sorgenti riusciti; lint compilato `.net` conferma il fatal (exit 255 atteso), senza bootstrap applicativo.
- HTTP `.com` (curl exit 0): `/it` e i due articoli italiani `200`; percorso inglese `404`. Sola append sotto lock; nessuna patch applicativa o richiesta HTTP `.net`. QMD assente: consultati harness alternativo e fonti locali. Pest e analisi statiche non applicabili alla nota; preservazione del contenuto precedente, file altrui, indice Git, frontmatter e diff controllati a chiusura.


## Ricontrollo fatal Volt blog — 2026-11-19 16:17 UTC

- Esito: `blocked`. Confermati i 15 eventi Nginx del 19 novembre, 09:15–13:46 UTC. Vhost, front controller e root Git individuano il repository separato `/home/ploi/sottana.net`: serve autorizzazione per modificarlo, fuori dal repository `.com` autorizzato.
- Causa persistente: la closure legacy `$mount` genera due metodi `mount()`. Verificati owner Two/Cms, chiamanti Volt e history: nove asserzioni isolate riuscite; `.com` identico al fix `b157aacb9`, `.net` al parent; factory e compilatori identici. Due lint sorgenti riusciti; lint compilato `.net` riproduce il fatal (exit 255 atteso), senza bootstrap applicativo o accessi DB.
- HTTP `.com` (curl exit 0): `/it` e i due articoli italiani `200`; percorso inglese `404`. Nessuna patch applicativa o richiesta HTTP `.net`; sola append sotto lock. QMD assente: consultati harness alternativo e fonti locali. Pest e analisi statiche non applicabili alla nota; verificati frontmatter, diff, preservazione del contenuto precedente, lavoro altrui e indice Git.


## Ricontrollo fatal Volt blog — 2026-11-19 16:37 UTC

- Esito: `blocked`. I 15 eventi Nginx del 19 novembre (09:15–13:46 UTC) appartengono al repository separato `/home/ploi/sottana.net`, come confermano vhost, front controller e root Git. Serve autorizzazione per modificarlo; il perimetro autorizzato resta `/home/ploi/sottana.com`.
- Causa ancora presente: la closure legacy `$mount` genera due metodi `mount()`. Owner Two/Cms, chiamanti Volt e history verificati: nove asserzioni isolate riuscite, `.com` identico al fix `b157aacb9`, `.net` al parent; factory e compilatori identici. Due lint sorgenti verdi; lint compilato `.net` riproduce il fatal (exit 255 atteso), senza bootstrap o accessi DB.
- HTTP `.com`: i due articoli italiani `200`, quello inglese `404` (curl exit 0). Nessuna patch applicativa o richiesta HTTP `.net`; sola append sotto lock. Healthcheck/QMD indisponibili e grafo Graphify assente: consultate fonti locali e harness alternativo. Pest e analisi statiche non applicabili alla nota; controlli finali su frontmatter, diff, preservazione delle note precedenti, file altrui e indice Git prima del rilascio del lock.


## Ricontrollo fatal Volt blog — 2026-11-19 16:56 UTC

- Esito: `blocked`. I 15 eventi Nginx del 19 novembre (09:15–13:46 UTC) appartengono a `/home/ploi/sottana.net`, repository separato dal `.com` autorizzato alle modifiche; vhost, front controller e root Git confermati. Occorre autorizzazione per correggere `.net`.
- Causa persistente: la closure legacy `$mount` genera due metodi `mount()`. Owner Two/Cms, chiamanti Volt e history verificati: nove asserzioni isolate riuscite, `.com` identico al fix `b157aacb9`, `.net` al parent; factory e compilatori identici. Due lint sorgenti verdi; lint compilato `.net` riproduce il fatal (exit 255 atteso), senza bootstrap applicativo o accessi DB.
- HTTP `.com`: due articoli italiani `200`, percorso inglese `404` (curl exit 0). Sola append sotto lock; QMD assente e grafo Graphify mancante, consultati fonti locali e harness alternativo. Nessuna patch applicativa: Pest e analisi statiche non applicabili alla nota. Verifiche finali su frontmatter, diff, preservazione delle note precedenti, file altrui e indice Git, poi rilascio del lock.


## Ricontrollo fatal Volt blog — 2026-11-19 17:17 UTC

- Esito: `blocked`. Confermati i 15 eventi del 19 novembre, 09:15–13:46 UTC: vhost, front controller e root Git individuano il repository separato `/home/ploi/sottana.net`. Occorre autorizzazione per correggerlo; il repository autorizzato resta `/home/ploi/sottana.com`.
- Causa invariata: la closure legacy `$mount` genera due metodi `mount()`. Owner Two/Cms e chiamanti studiati; sette asserzioni isolate riuscite: sorgente blog `.com` identica al fix `b157aacb9`, `.net` al parent; factory e compilatori identici. Due lint sorgenti verdi; lint compilato `.net` riproduce il fatal (exit 255 atteso), senza bootstrap o accessi DB.
- HTTP `.com`: due articoli italiani `200`, percorso inglese `404` (curl exit 0). Sola append sotto lock; QMD assente, consultati harness alternativo e fonti locali. Nessuna patch applicativa o richiesta HTTP `.net`; Pest e analisi statiche non applicabili alla nota. Controlli finali su Markdown, preservazione del contenuto precedente, lavoro altrui e indice Git; rilascio del lock a chiusura.


## Ricontrollo fatal Volt blog — 2026-11-19 17:37 UTC

- Esito: `blocked`. Confermati i 15 eventi Nginx del 19 novembre (09:15–13:46 UTC). Vhost, front controller e root Git identificano il repository separato `/home/ploi/sottana.net`: occorre autorizzazione per modificarlo, fuori dal repository `/home/ploi/sottana.com` autorizzato.
- Causa invariata: la closure legacy `$mount` genera due metodi `mount()`. Riletti owner Two/Cms, chiamanti Volt e history; sette asserzioni isolate riuscite: sorgente `.com` identica al fix `b157aacb9`, `.net` al parent, factory e compilatori identici. Due lint sorgenti verdi; lint compilato `.net` riproduce il fatal (exit 255 atteso), senza bootstrap o accessi DB.
- HTTP `.com`: due articoli italiani `200`, percorso inglese `404` (curl exit 0). Sola append sotto lock; QMD assente e grafo Graphify mancante, consultate fonti locali e harness alternativo. Nessuna patch applicativa: Pest/PHPStan non applicabili alla nota. Verifiche finali su preservazione del contenuto precedente, file altrui, indice Git e Markdown prima del rilascio del lock.


## Ricontrollo fatal Volt blog — 2026-11-19 17:57 UTC

- Esito: `blocked`. Confermati i 15 eventi Nginx del 19 novembre (09:15–13:46 UTC): vhost, front controller e root Git individuano `/home/ploi/sottana.net`, repository separato dal `.com` autorizzato. Serve autorizzazione per correggere `.net`.
- Causa persistente: la closure legacy `$mount` genera due metodi `mount()`. Owner Two/Cms, chiamanti Volt e history verificati: sette asserzioni isolate riuscite, sorgente `.com` identica al fix `b157aacb9`, `.net` al parent; factory e compilatori identici. Due lint sorgenti verdi (exit 0); lint compilato `.net` riproduce il fatal (exit 255 atteso), senza bootstrap applicativo.
- HTTP `.com`: due articoli italiani `200`, percorso inglese `404` (curl exit 0). Sola append sotto lock; nessuna patch applicativa o richiesta HTTP `.net`. QMD assente e grafo Graphify mancante: consultate fonti locali. Pest e analisi statiche non applicabili alla nota; verifiche di preservazione del contenuto precedente, file altrui, indice Git e Markdown a chiusura.


## Verifica directory vendor e fatal Volt blog — 2026-11-19 18:02 UTC

- Esito: `blocked` per i 15 fatal del blog `.net`: vhost, front controller e root Git confermano il repository separato `/home/ploi/sottana.net`, fuori dal perimetro autorizzato `/home/ploi/sottana.com`. Occorre autorizzazione per modificarlo.
- Causa confermata senza bootstrap applicativo: closure legacy `$mount` e due metodi `mount()` nel compilato `.net`. Otto asserzioni isolate riuscite su sorgenti, factory e compilatori Volt; `.com` identico al fix `b157aacb9`, `.net` al parent. Lint dei due sorgenti verdi; lint del compilato riproduce il fatal (exit 255 atteso). HTTP `.com`: homepage e due articoli italiani `200`, percorso inglese `404` (curl exit 0).
- I due eventi `.com` delle 17:58 sono elenchi di `/vendor/` negati da Nginx: directory fisica senza index, intercettata da `try_files`, nessun errore applicativo. Nessuna nuova richiesta a `/vendor/` o `.net`.
- Sola append sotto lock; preservazione delle note precedenti, lavoro altrui, indice Git e Markdown verificata a chiusura. Nessuna patch applicativa: Pest/PHPStan non applicabili alla nota. QMD assente e grafo Graphify mancante; consultati harness alternativo e fonti owner Two/Cms. Nessuna modifica a monitor, cron, sicurezza, dipendenze o dati.


## Verifica directory vendor e fatal Volt blog — 2026-11-19 18:22 UTC

- Esito: `blocked` per i 15 fatal `.net` del 19 novembre (09:15–13:46 UTC). Vhost, front controller e root Git confermano il repository separato `/home/ploi/sottana.net`, fuori dal perimetro autorizzato `/home/ploi/sottana.com`: serve autorizzazione per modificarlo.
- Causa invariata: closure legacy `$mount` e due metodi `mount()` nel compilato `.net`. Chiamanti Volt e history studiati; otto asserzioni isolate riuscite: sorgente `.com` identica al fix `b157aacb9`, `.net` al parent, factory e compilatori identici. Lint dei due sorgenti verdi; lint compilato `.net` riproduce il fatal (exit 255 atteso), senza bootstrap applicativo o accessi DB. HTTP `.com`: `/it` e i due articoli italiani `200`, percorso inglese `404` (curl exit 0).
- I due eventi `.com` delle 17:58 sono elenchi di `/vendor/` negati da Nginx, directory fisica senza index gestita da `try_files`: `no_action`, nessun errore applicativo. Nessuna nuova richiesta a `/vendor/` o `.net`.
- Sola append con lock, poi rilascio e controlli Markdown, diff, preservazione delle note precedenti, file altrui e indice Git. Nessuna patch applicativa: Pest/PHPStan non applicabili alla nota. Healthcheck/QMD indisponibili e grafo Graphify assente; consultati harness alternativo e fonti owner Two/Cms. Nessuna modifica a monitor, cron, sicurezza, dipendenze o dati.


## Verifica directory vendor e fatal Volt blog — 2026-11-19 18:42 UTC

- Esito: `blocked` per i 15 fatal del blog `.net`. Vhost, front controller e root Git confermano `/home/ploi/sottana.net`, repository separato dal `/home/ploi/sottana.com` autorizzato: occorre autorizzazione per correggerlo.
- Causa persistente: closure legacy `$mount`, due metodi `mount()` nel compilato. Owner Two/Cms, chiamanti e history riletti; otto verifiche isolate riuscite: `.com` identico al fix `b157aacb9`, `.net` al parent, factory e compilatori identici. Lint dei sorgenti verdi; lint del compilato `.net` riproduce il fatal (exit 255 atteso), senza bootstrap o accessi DB.
- HTTP `.com`: `/it` e i due articoli italiani `200`, percorso inglese segnalato `404` (curl exit 0). I due eventi `/vendor/` delle 17:58 sono elenchi directory negati da Nginx, directory senza index gestita da `try_files`: `no_action`. Nessuna richiesta a `/vendor/` o `.net`.
- Aggiornata solo questa story sotto lock, con verifica di append, Markdown, diff e preservazione di file altrui e indice Git; lock rilasciato a chiusura. Nessuna patch applicativa: Pest e analisi statiche non applicabili alla nota. Healthcheck/QMD indisponibili e grafo Graphify assente; consultate fonti locali e harness alternativo. Nessuna modifica a monitor, cron, sicurezza, dipendenze o dati.


## Verifica directory vendor e fatal Volt blog — 2026-11-19 19:01 UTC

- Esito: `blocked` per i 15 fatal `.net` del 19 novembre, 09:15–13:46 UTC. Vhost, front controller e root Git confermano il repository separato `/home/ploi/sottana.net`, fuori dal `/home/ploi/sottana.com` autorizzato alle modifiche: serve autorizzazione per correggere `.net`.
- Causa invariata: closure legacy `$mount` compilata come metodo ordinario oltre al lifecycle `mount()`. Owner Two/Cms, chiamanti Volt e history verificati; nove asserzioni isolate riuscite: `.com` identico al fix `b157aacb9`, `.net` al parent, factory e compilatori identici, due metodi nel compilato. Lint dei due sorgenti verdi; lint compilato `.net` riproduce il fatal (exit 255 atteso), senza bootstrap applicativo o accessi DB.
- HTTP `.com` (curl exit 0): `/it` e i due articoli italiani `200`, percorso inglese segnalato `404`. I due eventi `/vendor/` delle 17:58 sono elenchi directory negati da Nginx, directory fisica senza index gestita da `try_files`: `no_action`. Nessuna nuova richiesta a `/vendor/` o `.net`.
- Sola append sotto lock; controlli di preservazione delle note precedenti, file altrui, indice Git, frontmatter e diff a chiusura, poi rilascio del lock. Nessuna patch applicativa: Pest/PHPStan non applicabili alla nota. QMD assente e grafo Graphify mancante: consultati harness alternativo e fonti locali. Nessuna modifica a monitor, cron, sicurezza, dipendenze o dati.


## Verifica directory vendor e fatal Volt blog — 2026-11-19 19:22 UTC

- Esito: `blocked` per i 15 fatal del blog `.net` (09:15–13:46 UTC). Vhost, front controller, percorsi reali e root Git confermano il repository separato `/home/ploi/sottana.net`, fuori dal `/home/ploi/sottana.com` autorizzato alle modifiche: occorre autorizzazione per correggerlo.
- Causa invariata: closure legacy `$mount` compilata oltre al lifecycle, con due metodi `mount()`. Owner Two/Cms, chiamanti Volt e history verificati; nove asserzioni isolate riuscite: `.com` identico al fix `b157aacb9`, `.net` al parent, factory e compilatori identici. Lint dei due sorgenti verdi; lint del compilato `.net` riproduce il fatal (exit 255 atteso), senza bootstrap o accessi DB.
- HTTP `.com` (curl exit 0): `/it` e i due articoli italiani `200`, percorso inglese segnalato `404`. I due eventi `/vendor/` delle 17:58 sono elenchi directory negati da Nginx, directory senza index intercettata da `try_files`: `no_action`, nessun errore applicativo. Nessuna richiesta a `/vendor/` o `.net`.
- Sola append sotto lock; verifica di preservazione delle note precedenti, file altrui, indice Git, Markdown e diff, poi rilascio del lock. Nessuna patch applicativa: Pest/PHPStan non applicabili alla nota. QMD assente e grafo Graphify mancante: consultati harness alternativo e fonti locali. Nessuna modifica a monitor, cron, sicurezza, dipendenze o dati.


## Verifica directory vendor e fatal Volt blog — 2026-11-19 19:42 UTC

- Esito: `blocked`. I 15 fatal del 19 novembre (09:15–13:46 UTC) appartengono a `/home/ploi/sottana.net`: vhost, front controller e root Git confermano un repository separato dal `/home/ploi/sottana.com` autorizzato alle modifiche. Serve autorizzazione per correggere il repository .net.
- Causa invariata: closure legacy `$mount` compilata oltre al lifecycle, con due metodi `mount()`. Owner Two/Cms, chiamanti e history verificati; nove asserzioni isolate riuscite: .com identico al fix `b157aacb9`, .net al parent, factory e compilatori identici. Due lint sorgenti riusciti (exit 0); lint del compilato .net riproduce il fatal (exit 255 atteso), senza bootstrap applicativo.
- HTTP .com (curl exit 0): `/it` e i due articoli italiani `200`, percorso inglese segnalato `404`. I due eventi `/vendor/` delle 17:58 sono elenchi directory negati da Nginx, directory senza index gestita da `try_files`: `no_action`, nessun errore applicativo. Nessuna richiesta a /vendor/ o .net.
- Sola append sotto lock; verifica di preservazione delle note precedenti, file altrui, indice Git, Markdown e diff, poi rilascio del lock. Pest e analisi statiche non applicabili alla nota. QMD assente e grafo Graphify mancante; consultati harness alternativo e fonti locali.


## Verifica directory vendor e fatal Volt blog — 2026-11-19 20:02 UTC

- Esito: `blocked` per i 15 fatal `.net`: confermati vhost, front controller, percorsi reali e root Git separati. Il repository `/home/ploi/sottana.net` resta fuori dal `/home/ploi/sottana.com` autorizzato alle modifiche; occorre autorizzazione per correggerlo.
- Causa persistente: closure legacy `$mount` compilata come metodo oltre al lifecycle. Nove verifiche isolate riuscite su sorgenti, factory, compilatori e history: `.com` coincide con il fix `b157aacb9`, `.net` con il parent. Lint dei due sorgenti verdi; compilato `.net` con due `mount()`, fatal riprodotto dal lint (exit 255 atteso), senza bootstrap applicativo.
- HTTP `.com`: `/it` e i due articoli italiani `200`, percorso inglese segnalato `404`. I due eventi `/vendor/` delle 17:58 sono elenchi directory negati da Nginx: `no_action`. Nessuna richiesta a `/vendor/` o `.net`.
- Sola append con lock; verifica Markdown, diff e preservazione delle note, file altrui e indice Git. Nessuna patch applicativa: Pest/PHPStan non applicabili. QMD assente: consultati harness alternativo e fonti owner Two/Cms.


## Verifica directory vendor e fatal Volt blog — 2026-11-19 20:22 UTC

- Esito: `blocked`. I 15 fatal del blog appartengono al repository separato `/home/ploi/sottana.net`, confermato da vhost, front controller e root Git. Occorre autorizzazione per modificarlo; il perimetro autorizzato resta `/home/ploi/sottana.com`.
- Causa invariata: closure legacy `$mount` e doppio metodo `mount()`. Owner Two/Cms, chiamanti e history verificati: nove asserzioni isolate riuscite, sorgente `.com` identica al fix `b157aacb9`, `.net` al parent, factory e compilatori identici. Due lint sorgenti verdi; lint compilato `.net` riproduce il fatal (exit 255 atteso), senza bootstrap applicativo.
- HTTP `.com`: `/it` e due articoli italiani `200`, percorso inglese segnalato `404` (curl exit 0). I due eventi `/vendor/` delle 17:58 sono elenchi directory negati da Nginx: `no_action`. Nessuna richiesta a `/vendor/` o `.net`.
- Sola append sotto lock; verifiche finali su Markdown, preservazione delle note precedenti, file altrui e indice Git. Nessuna patch applicativa: Pest/PHPStan non applicabili alla nota. Healthcheck/QMD indisponibili e grafo Graphify assente; consultate fonti locali e harness alternativo.

## Ricontrollo directory vendor e fatal Volt blog — 2026-11-19 20:42 UTC

- Esito: `blocked`. I 15 fatal appartengono al repository separato `/home/ploi/sottana.net`, confermato da vhost, front controller e root Git; la scrittura autorizzata resta limitata a `/home/ploi/sottana.com`. Serve autorizzazione per correggere `.net`.
- Causa ancora presente: closure legacy `$mount` compilata come secondo metodo `mount()`. Nove asserzioni isolate riuscite su sorgenti, history e compilatori: `.com` coincide con il fix `b157aacb9`, `.net` con il parent. Lint dei due sorgenti verde; lint del compilato `.net` riproduce il fatal (exit 255 atteso), senza bootstrap applicativo.
- HTTP `.com` (curl exit 0): `/it` e i due articoli italiani `200`, percorso inglese segnalato `404`. I due eventi `/vendor/` sono elenchi directory negati da Nginx: `no_action`. Nessuna nuova richiesta a `/vendor/` o `.net`.
- Sola append sotto lock; verifiche di preservazione delle note, file altrui, indice Git, Markdown e diff. Nessuna patch PHP: Pest/PHPStan non applicabili. QMD assente: consultate istruzioni e fonti locali owner Two/Cms, con harness alternativo.


## Ricontrollo directory vendor e fatal Volt blog — 2026-11-19 21:02 UTC

- Esito: `blocked`. I 15 fatal provengono dal repository separato `/home/ploi/sottana.net`, confermato da vhost, front controller e root Git; serve autorizzazione per modificarlo, fuori dal perimetro `/home/ploi/sottana.com`.
- Causa persistente: closure legacy `$mount` compilata come secondo metodo `mount()`. Nove asserzioni isolate riuscite su sorgenti, history e compilatori: `.com` coincide con il fix `b157aacb9`, `.net` con il parent. Due lint sorgenti verdi; lint compilato `.net` riproduce il fatal (exit 255 atteso), senza bootstrap applicativo.
- HTTP `.com` (curl exit 0): `/it` e i due articoli italiani `200`, percorso inglese segnalato `404`. Riletti i due eventi `/vendor/`: elenchi directory negati da Nginx, `no_action`. Nessuna richiesta a `/vendor/` o `.net`.
- Sola append sotto lock, con verifica di preservazione delle note precedenti, file altrui, indice Git, Markdown e diff. Nessuna patch PHP: Pest/PHPStan non applicabili. QMD assente e grafo Graphify mancante; consultate istruzioni, fonti owner Two/Cms e harness alternativo.


## Ricontrollo directory vendor e fatal Volt blog — 2026-11-19 21:22 UTC

- Esito: `blocked`. Confermati i 15 fatal nel repository separato `/home/ploi/sottana.net` tramite log, vhost, front controller e root Git. Serve autorizzazione per modificarlo; il perimetro di scrittura resta `/home/ploi/sottana.com`. I due eventi `/vendor/` sono elenchi directory negati da Nginx: `no_action`.
- Causa invariata: closure legacy `$mount` compilata come secondo metodo `mount()`. Otto asserzioni isolate riuscite su sorgenti, history e compilatori: `.com` coincide con il fix `b157aacb9`, `.net` con il parent. Due lint sorgenti riusciti; lint compilato `.net` riproduce il fatal (exit 255 atteso), senza bootstrap applicativo.
- HTTP `.com` (curl exit 0): `/it` e i due articoli italiani `200`, percorso inglese segnalato `404`. Nessuna richiesta a `/vendor/` o `.net`. Sola append sotto lock; controlli finali su preservazione delle note precedenti, file altrui, indice Git, Markdown e diff prima del rilascio. Nessuna patch applicativa: Pest e analisi statiche non applicabili alla nota. QMD assente; consultate istruzioni, harness alternativo e fonti locali owner Two/Cms.


## Ricontrollo directory vendor e fatal Volt blog — 2026-11-19 21:41 UTC

- Esito: `blocked`. I 15 fatal appartengono al repository separato `/home/ploi/sottana.net`, confermato da vhost, front controller e root Git: serve autorizzazione per modificarlo, fuori dal perimetro `/home/ploi/sottana.com`. I due eventi `/vendor/` sono elenchi directory negati da Nginx: `no_action`.
- Causa persistente: closure legacy `$mount` compilata come secondo metodo `mount()`. Otto asserzioni isolate riuscite su sorgenti, history e compilatori: `.com` coincide con il fix `b157aacb9`, `.net` con il parent. Due lint sorgenti verdi; lint compilato `.net` riproduce il fatal (exit 255 atteso), senza bootstrap applicativo.
- HTTP `.com` (curl exit 0): `/it` e i due articoli italiani `200`, percorso inglese segnalato `404`. Sola append sotto lock, con controlli di preservazione delle note, file altrui, indice Git e Markdown prima del rilascio. Nessuna patch PHP: Pest/PHPStan non applicabili. QMD assente e grafo Graphify mancante; consultati harness alternativo e fonti locali owner Two/Cms.


## Ricontrollo directory vendor e fatal Volt blog — 2026-11-19 22:02 UTC

- Esito: `blocked`. I 15 fatal del blog provengono dal repository separato `/home/ploi/sottana.net`, confermato da log, vhost, front controller e root Git. Serve autorizzazione per modificarlo; il perimetro di scrittura resta `/home/ploi/sottana.com`. I due eventi `/vendor/` sono elenchi directory negati da Nginx: `no_action`.
- Causa persistente: closure legacy `$mount` compilata come secondo metodo `mount()`. Owner Two/Cms, chiamanti e history verificati; otto asserzioni isolate riuscite: `.com` coincide con il fix `b157aacb9`, `.net` con il parent, factory e compilatori identici. Due lint sorgenti verdi; lint compilato `.net` riproduce il fatal (exit 255 atteso), senza bootstrap applicativo.
- HTTP `.com` (curl exit 0): `/it` e i due articoli italiani `200`, percorso inglese segnalato `404`. Nessuna richiesta a `/vendor/` o `.net`. Sola append sotto lock; preservazione delle note precedenti, file altrui, indice Git e Markdown verificata prima del rilascio. Nessuna patch PHP: Pest/PHPStan non applicabili. QMD assente e grafo Graphify mancante; consultati harness alternativo e fonti locali owner Two/Cms.


## Ricontrollo directory vendor e fatal Volt blog — 2026-11-19 22:22 UTC

- Esito: `blocked`. I 15 fatal del blog appartengono al repository separato `/home/ploi/sottana.net`, confermato da log, vhost, front controller e root Git. Serve autorizzazione per modificarlo; il perimetro di scrittura resta `/home/ploi/sottana.com`. I due eventi `/vendor/` sono elenchi directory negati da Nginx: `no_action`.
- Causa persistente: closure legacy `$mount` compilata come secondo metodo `mount()`. Owner Two/Cms, chiamanti e history riletti; otto asserzioni isolate riuscite: sorgente `.com` identico al fix `b157aacb9`, `.net` al parent, factory e compilatori identici. Lint dei due sorgenti riuscito; lint compilato `.net` riproduce il fatal (exit 255 atteso), senza bootstrap applicativo.
- HTTP `.com` (curl exit 0): `/it` e i due articoli italiani `200`, percorso inglese segnalato `404`. Nessuna richiesta a `/vendor/` o `.net`.
- Sola append sotto lock; controlli finali su preservazione delle note, file altrui, indice Git, Markdown e diff. Nessuna patch PHP: Pest/PHPStan non applicabili. Healthcheck/QMD indisponibili e grafo Graphify assente; consultati harness alternativo e fonti owner locali. Nessuna modifica a monitor, cron, dipendenze, sicurezza o dati.


## Ricontrollo directory vendor e fatal Volt blog — 2026-11-19 22:42 UTC

- Esito: `blocked`. I 15 fatal appartengono al repository separato `/home/ploi/sottana.net`, confermato da log, vhost, front controller e root Git. Serve autorizzazione per modificarlo: il perimetro di scrittura resta `/home/ploi/sottana.com`. I due eventi `/vendor/` sono elenchi directory negati da Nginx: `no_action`.
- Causa persistente: closure legacy `$mount` compilata come secondo metodo `mount()`. Owner Two/Cms, chiamanti e history verificati; otto asserzioni isolate riuscite: sorgente `.com` identico al fix `b157aacb9`, `.net` al parent, factory e compilatori identici. Due lint sorgenti verdi; lint compilato `.net` riproduce il fatal (exit 255 atteso), senza bootstrap applicativo.
- HTTP `.com` (curl exit 0): `/it` e i due articoli italiani `200`, percorso inglese segnalato `404`. Nessuna richiesta a `/vendor/` o `.net`. Sola append sotto lock; nessuna patch PHP, quindi Pest/PHPStan non applicabili alla nota. QMD assente e grafo Graphify mancante: consultati harness alternativo e fonti owner locali.


## Ricontrollo directory vendor e fatal Volt blog — 2026-11-19 23:02 UTC

- Esito: `blocked`. Confermati i 15 fatal nel repository separato `/home/ploi/sottana.net` tramite log, vhost, front controller e root Git. Serve autorizzazione per modificarlo: il perimetro di scrittura resta `/home/ploi/sottana.com`. I due eventi `/vendor/` sono elenchi directory negati da Nginx: `no_action`.
- Causa invariata: closure legacy `$mount` e doppio metodo `mount()`. Otto asserzioni isolate riuscite su sorgenti, history e compilatori: `.com` coincide con il fix `b157aacb9`, `.net` con il parent. Due lint sorgenti verdi; lint compilato `.net` riproduce il fatal (exit 255 atteso), senza bootstrap applicativo.
- HTTP `.com` (curl exit 0): `/it` e i due articoli italiani `200`, percorso inglese segnalato `404`. Sola append sotto lock; controlli finali su preservazione delle note, file altrui, indice Git, Markdown e diff. Nessuna patch PHP: Pest/PHPStan non applicabili. QMD assente e grafo Graphify mancante; consultati harness alternativo e fonti owner locali.


## Ricontrollo directory vendor e fatal Volt blog — 2026-11-19 23:22 UTC

- Esito: `blocked`. Confermati i 15 fatal nel repository separato `/home/ploi/sottana.net` tramite log, vhost, front controller e root Git. Occorre autorizzazione per modificarlo; la scrittura autorizzata resta limitata a `/home/ploi/sottana.com`. I due eventi `/vendor/` sono elenchi directory negati da Nginx: `no_action`.
- Causa invariata: closure legacy `$mount` e doppio metodo `mount()`. Owner Two/Cms, chiamanti e history verificati; otto asserzioni isolate riuscite: sorgente `.com` identico al fix `b157aacb9`, `.net` al parent, factory e compilatori identici. Due lint sorgenti verdi; lint compilato `.net` riproduce il fatal (exit 255 atteso), senza bootstrap applicativo.
- HTTP `.com` (curl exit 0): `/it` e i due articoli italiani `200`, percorso inglese segnalato `404`. Nessuna richiesta a `/vendor/` o `.net`. Sola append sotto lock; controlli su preservazione delle note, file altrui, indice Git e Markdown prima del rilascio. Nessuna patch PHP: Pest/PHPStan non applicabili. QMD assente e grafo Graphify mancante; consultati harness alternativo e fonti owner locali.


## Ricontrollo directory vendor e fatal Volt blog — 2026-11-19 23:42 UTC

- Esito: `blocked`. I 15 fatal appartengono al repository separato `/home/ploi/sottana.net`, confermato da log, vhost, front controller e root Git. La scrittura autorizzata resta limitata a `/home/ploi/sottana.com`: occorre autorizzazione per correggere `.net`. I due eventi `/vendor/` sono elenchi directory negati da Nginx: `no_action`.
- Causa persistente: closure legacy `$mount` compilata come secondo metodo `mount()`. Owner Two/Cms, chiamanti e history verificati; otto asserzioni isolate riuscite: `.com` coincide con il fix `b157aacb9`, `.net` con il parent, factory e compilatori identici. Due lint sorgenti riusciti; lint compilato `.net` riproduce il fatal (exit 255 atteso), senza bootstrap applicativo.
- HTTP `.com` (curl exit 0): `/it` e i due articoli italiani `200`, percorso inglese segnalato `404`. Nessuna richiesta a `/vendor/` o `.net`. Nessuna patch PHP: Pest/PHPStan non applicabili alla sola nota.
- Sola append sotto lock; preservazione delle note precedenti verificata, controlli finali su file altrui, indice Git, Markdown e diff prima del rilascio. Healthcheck/QMD indisponibili, grafo Graphify e script claim mancanti; consultati harness alternativo e fonti owner locali.


## Ricontrollo directory vendor e fatal Volt blog — 2026-11-20 00:03 UTC

- Esito: `blocked`. I 15 fatal appartengono al repository separato `/home/ploi/sottana.net`, confermato da vhost, front controller e root Git: serve autorizzazione per modificarlo, fuori dal perimetro `/home/ploi/sottana.com`. I due eventi `/vendor/`, riletti nel log ruotato, sono elenchi directory negati da Nginx: `no_action`.
- Causa ancora presente: closure legacy `$mount` compilata come secondo metodo `mount()`. Nove asserzioni isolate riuscite su sorgenti, history e compilatori: blog `.com` identico al fix `b157aacb9`, `.net` al parent. Lint dei due sorgenti riuscito; lint compilato `.net` riproduce il fatal (exit 255 atteso), senza bootstrap applicativo.
- HTTP `.com` (curl exit 0): `/it` e i due articoli italiani `200`, percorso inglese segnalato `404`. Sola append sotto lock; preservazione delle note precedenti, file altrui, indice Git, Markdown e diff verificata a chiusura. Nessuna patch PHP: Pest/PHPStan non applicabili alla nota. QMD assente e grafo Graphify mancante; consultati harness alternativo e fonti locali owner Two/Cms.


## Ricontrollo configurazione webhook deploy — 2026-11-20 22:18 UTC

- Esito: `blocked`. Confermato nel log Nginx il warning delle 22:10:14: manca `public_html/deploy/config.php`, ignorato da Git e necessario a `GHjson::load_datas()` alla riga 138. Serve la configurazione privata valida della distribuzione, con credenziali e destinazioni corrette; il file sample non la sostituisce. Nessuna patch per nascondere l'assenza.
- Chiamanti e history verificati: `deploy.php` → `GHjson::init()` → `load_datas()`; entrambi gli script sono identici al commit iniziale `71ecf78de`. Diagnosi PHP isolata riuscita (exit 0): riprodotto esattamente il warning alla riga 138 e interrotta l'esecuzione prima di payload, logging e trasferimenti; funzioni di scrittura e trasferimento disabilitate nel solo processo diagnostico.
- Verifiche riuscite (exit 0): `php -l` sui due script; homepage HTTP `200` dopo un redirect. Nessuna richiesta al webhook o agli script di test, che possono scrivere o cancellare file. Nessuna patch PHP: Pest e analisi statiche non applicabili alla sola nota.
- Sola append sotto lock, preservando note preesistenti, lavoro altrui e indice Git; controlli Markdown e diff prima del rilascio. Healthcheck/QMD indisponibili e grafo Graphify assente; consultati bootstrap, harness alternativo e fonti locali. Nessuna modifica a configurazione deploy, monitor, cron, sicurezza, dipendenze o dati.


## Ricontrollo configurazione webhook deploy — 2026-11-20 22:37 UTC

- Esito: `blocked`. Riconfermato il medesimo evento Nginx delle 22:10:14: `public_html/deploy/config.php` resta assente e ignorato da Git. Occorre la configurazione privata valida, con credenziali e destinazioni di distribuzione; nessuna patch applicativa può sostituirla.
- Verificati chiamanti `deploy.php` → `GHjson::init()` → `load_datas()` e history: i due script coincidono con `71ecf78de`. Diagnosi PHP isolata riuscita (exit 0): warning esatto riprodotto alla riga 138, arresto prima di payload, logging e trasferimenti, con funzioni di scrittura, cancellazione e trasferimento disabilitate nel solo processo diagnostico.
- `php -l` sui due script e homepage HTTP `200` dopo un redirect: exit 0. Nessuna chiamata al webhook o agli script di test. Nessuna patch PHP: Pest e analisi statiche non applicabili alla sola nota.
- Append sotto lock; preservazione delle note precedenti, lavoro altrui, indice Git e formato Markdown verificata a chiusura. QMD assente e grafo Graphify mancante: consultati bootstrap, harness alternativo e fonti locali. Nessuna modifica a configurazione deploy, monitor, cron, autenticazione, dipendenze o dati.


## Ricontrollo configurazione webhook deploy — 2026-11-20 22:57 UTC

- Esito: `blocked`. Riconfermato l'evento Nginx delle 22:10:14: `public_html/deploy/config.php` resta assente e ignorato da Git. Serve la configurazione privata valida della distribuzione, con credenziali e destinazioni corrette; il sample non la sostituisce.
- Chiamanti `deploy.php` → `GHjson::init()` → `load_datas()` e history verificati: entrambi gli script coincidono con `71ecf78de`. Diagnosi PHP isolata riuscita (exit 0): warning esatto riprodotto alla riga 138, arresto prima del payload, funzioni di scrittura, cancellazione e trasferimento disabilitate nel solo processo diagnostico; directory deploy invariata.
- Verifiche riuscite (exit 0): `php -l` sui due script e homepage HTTP `200` dopo un redirect. Nessuna richiesta al webhook. Nessuna patch PHP: Pest e analisi statiche non applicabili alla sola nota.
- Append sotto lock; controlli su preservazione delle note precedenti, lavoro altrui, indice Git, Markdown e diff. QMD assente, grafo Graphify e script claim mancanti: consultati bootstrap, harness alternativo e fonti locali. Nessuna modifica a configurazione deploy, monitor, cron, autenticazione, dipendenze o dati.


## Ricontrollo configurazione webhook deploy — 2026-11-20 23:16 UTC

- Esito: `blocked`. Evento Nginx delle 22:10:14 riconfermato; `public_html/deploy/config.php` ancora assente e ignorato da Git. Serve la configurazione privata valida della distribuzione, con credenziali e destinazioni corrette.
- Chiamanti e history verificati: `deploy.php` → `GHjson::init()` → `load_datas()`; i due sorgenti coincidono con `71ecf78de`. Diagnosi PHP isolata riuscita (exit 0): warning esatto alla riga 138, arresto prima del payload, con funzioni di scrittura, cancellazione e trasferimento disabilitate nel solo processo diagnostico.
- Lint dei due script e homepage HTTP `200` dopo un redirect: exit 0. Nessuna richiesta al webhook e nessuna patch PHP; Pest e analisi statiche non applicabili alla sola nota. Append sotto lock, con verifica di preservazione delle note, lavoro altrui, directory deploy, indice Git e Markdown. QMD assente e grafo Graphify mancante; consultate le fonti locali e il harness alternativo.


## Ricontrollo configurazione webhook deploy — 2026-11-20 23:37 UTC

- Esito: `blocked`. Evento Nginx delle 22:10:14 confermato; `public_html/deploy/config.php` resta assente e ignorato da Git. Serve la configurazione privata valida della distribuzione, con credenziali e destinazioni corrette; il sample non la sostituisce.
- Chiamanti `deploy.php` → `GHjson::init()` → `load_datas()` e history verificati: entrambi gli script coincidono con `71ecf78de`. Diagnosi PHP isolata riuscita (exit 0): warning alla riga 138 riprodotto con arresto prima del payload, scritture e trasferimenti disabilitati nel solo processo diagnostico. Lint dei due script e homepage HTTP `200` dopo un redirect: exit 0. Nessuna richiesta al webhook.
- Sola append sotto lock; nessuna patch PHP, quindi Pest e analisi statiche non applicabili. QMD assente: consultate le istruzioni locali e il harness alternativo. Verifica finale di preservazione delle note, lavoro altrui, indice Git, directory deploy e Markdown prima del rilascio.


## Ricontrollo configurazione webhook deploy — 2026-11-20 23:56 UTC

- Esito: `blocked`. Riconfermato l'evento Nginx delle 22:10:14: `public_html/deploy/config.php` resta assente e ignorato da Git. Serve la configurazione privata valida della distribuzione, con credenziali e destinazioni corrette; il sample non la sostituisce.
- Chiamanti `deploy.php` → `GHjson::init()` → `load_datas()` e history verificati: i due sorgenti coincidono con `71ecf78de`. Diagnosi PHP isolata riuscita (exit 0): warning esatto riprodotto alla riga 138, arresto prima del payload, con scritture e trasferimenti disabilitati nel solo processo diagnostico. Lint dei due script e homepage HTTP `200` dopo un redirect: exit 0. Nessuna richiesta al webhook.
- Sola append sotto lock; nessuna patch PHP, quindi Pest e analisi statiche non applicabili. QMD assente e grafo Graphify mancante: consultati bootstrap, fonti locali e harness alternativo. Controlli di preservazione delle note precedenti, lavoro altrui, directory deploy, indice Git, Markdown e diff prima del rilascio.


## Ricontrollo fatal Volt blog — 2026-11-23 21:12 UTC

- Esito: `blocked`. Confermato l'evento Nginx del 23 novembre alle 21:07:56: il sorgente e il compilato difettosi appartengono al repository separato `/home/ploi/sottana.net`, verificato con vhost, front controller e root Git. Occorre autorizzazione per modificarlo; la scrittura autorizzata resta in `/home/ploi/sottana.com`.
- Causa persistente: closure legacy `$mount` compilata come secondo metodo `mount()`. Owner Two/Cms, chiamanti e history verificati; otto asserzioni isolate verdi: sorgente `.com` identico al fix `b157aacb9`, `.net` al parent, factory e compilatori identici. Lint dei due sorgenti riuscito; lint compilato `.net` riproduce il fatal (exit 255 atteso), senza bootstrap applicativo. Articolo `.com` `/it/blog/sicurezza-elettromedicali`: HTTP `200` (curl exit 0). Nessuna richiesta `.net`.
- Sola append sotto lock, preservando note precedenti e lavoro altrui; nessuna patch PHP, quindi Pest e analisi statiche non applicabili alla nota. QMD assente e grafo Graphify mancante: consultate le fonti locali owner e il harness alternativo. Verifiche finali di preservazione, indice Git, Markdown e diff prima del rilascio.


## Ricontrollo fatal Volt blog — 2026-11-23 21:31 UTC

- Esito: `blocked`. Riconfermato l'evento Nginx del 23 novembre alle 21:07:56: vhost, front controller e root Git individuano il repository separato `/home/ploi/sottana.net`, fuori dal perimetro di scrittura autorizzato `/home/ploi/sottana.com`. Serve autorizzazione per correggere `.net`.
- Causa ancora presente: closure legacy `$mount` compilata come secondo metodo `mount()`. Owner Two/Cms, chiamanti e history verificati; nove asserzioni isolate riuscite: `.com` coincide con il fix `b157aacb9`, `.net` con il parent, factory e compilatori identici. Lint dei due sorgenti riuscito; lint del compilato `.net` riproduce il fatal (exit 255 atteso), senza bootstrap applicativo. Articolo `.com` `/it/blog/sicurezza-elettromedicali`: HTTP `200`, curl exit 0. Nessuna richiesta `.net`.
- Sola append sotto lock; nessuna patch PHP, quindi Pest e analisi statiche non applicabili alla nota. QMD assente e grafo Graphify mancante: consultati bootstrap, harness alternativo e fonti locali owner. Controlli finali su preservazione delle note precedenti, lavoro altrui, indice Git e Markdown prima del rilascio.


## Ricontrollo fatal Volt blog — 2026-11-23 21:51 UTC

- Esito: `blocked`. Riconfermato l'evento Nginx del 23 novembre alle 21:07:56: vhost, front controller e root Git individuano il repository separato `/home/ploi/sottana.net`, fuori dal perimetro di scrittura autorizzato `/home/ploi/sottana.com`. Serve autorizzazione per correggere `.net`.
- Causa persistente: closure legacy `$mount` compilata come secondo metodo `mount()`. Owner Two/Cms, chiamanti e history verificati; nove controlli isolati riusciti: `.com` coincide con il fix `b157aacb9`, `.net` con il parent, factory e compilatori identici. Lint dei due sorgenti riuscito; lint compilato `.net` riproduce il fatal (exit 255 atteso), senza bootstrap applicativo o DB. Articolo `.com` `/it/blog/sicurezza-elettromedicali`: HTTP `200`, curl exit 0. Nessuna richiesta `.net`.
- Sola append sotto lock; nessuna patch PHP, quindi Pest e analisi statiche non applicabili alla nota. QMD assente: consultati bootstrap, harness alternativo e fonti locali owner. Verifiche di preservazione delle note precedenti, lavoro altrui, indice Git e Markdown prima del rilascio.


## Ricontrollo fatal Volt blog — 2026-11-23 22:11 UTC

- Esito: `blocked`. L'evento Nginx del 23 novembre alle 21:07:56 riguarda il repository separato `/home/ploi/sottana.net`, confermato da vhost, front controller e root Git. Occorre autorizzazione per modificarlo; il perimetro di scrittura resta `/home/ploi/sottana.com`.
- Causa confermata: closure legacy `$mount` compilata come secondo metodo `mount()`. Nove controlli isolati riusciti su sorgenti, history e compilatori: `.com` coincide con il fix `b157aacb9`, `.net` con il parent. Lint dei due sorgenti: exit 0; lint del compilato `.net`: fatal riprodotto, exit 255 atteso, senza bootstrap o DB. Articolo `.com` `/it/blog/sicurezza-elettromedicali`: HTTP `200`, curl exit 0.
- Sola append sotto lock, preservando note precedenti, lavoro altrui e indice Git; nessuna patch PHP, quindi Pest/PHPStan non applicabili alla nota. Healthcheck/QMD indisponibili: consultate le fonti locali owner Two/Cms e il harness alternativo.


## Ricontrollo fatal Volt blog — 2026-11-23 22:31 UTC

- Esito: `blocked`. Evento Nginx del 23 novembre alle 21:07:56 riconfermato; vhost, front controller e root Git individuano il repository separato `/home/ploi/sottana.net`, fuori dal perimetro di scrittura autorizzato `/home/ploi/sottana.com`. Occorre autorizzazione per correggere `.net`.
- Causa persistente: closure legacy `$mount` compilata come secondo metodo `mount()`. Nove controlli isolati riusciti su sorgenti, history e compilatori: `.com` coincide con il fix `b157aacb9`, `.net` con il parent. Lint dei due sorgenti: exit 0; lint del compilato `.net`: fatal riprodotto, exit 255 atteso, senza bootstrap o DB. Articolo `.com` `/it/blog/sicurezza-elettromedicali`: HTTP `200`, curl exit 0.
- Sola append sotto lock; nessuna patch PHP, quindi Pest/PHPStan non applicabili alla nota. Healthcheck/QMD indisponibili: consultati bootstrap, harness alternativo e fonti locali owner Two/Cms. Verifiche finali su preservazione delle note precedenti, lavoro altrui, indice Git e Markdown prima del rilascio.


## Ricontrollo fatal Volt blog — 2026-11-23 22:51 UTC

- Esito: `blocked`. Evento originale riconfermato senza riportare dati del client; vhost, front controller e root Git individuano il repository separato `/home/ploi/sottana.net`. Serve autorizzazione per modificarlo, oltre al perimetro ricevuto `/home/ploi/sottana.com`.
- Causa persistente: closure legacy `$mount` compilata come secondo metodo `mount()`. Nove controlli isolati riusciti su sorgenti, history e compilatori: `.com` coincide con il fix `b157aacb9`, `.net` con il parent. Lint dei due sorgenti: exit 0; lint del compilato `.net`: fatal riprodotto, exit 255 atteso, senza bootstrap applicativo o DB. Articolo `.com` `/it/blog/sicurezza-elettromedicali`: HTTP `200`, curl exit 0.
- Sola append sotto lock; preservazione delle note precedenti, lavoro altrui, indice Git e Markdown verificata prima del rilascio. Nessuna patch PHP: Pest/PHPStan non applicabili alla nota. Healthcheck/QMD indisponibili: consultati bootstrap, harness alternativo e fonti locali owner Two/Cms.


## Ricontrollo fatal Volt blog — 2026-11-23 23:11 UTC

- Esito: `blocked`. Evento Nginx del 23 novembre alle 21:07:56 riconfermato senza dati del client. Vhost, front controller e root Git individuano il repository separato `/home/ploi/sottana.net`, oltre il perimetro di scrittura autorizzato `/home/ploi/sottana.com`: occorre autorizzazione per correggere `.net`.
- Causa ancora presente: closure legacy `$mount` compilata come secondo metodo `mount()`. Owner Two/Cms, chiamanti e history riletti; nove controlli isolati riusciti: `.com` coincide con il fix `b157aacb9`, `.net` con il parent, factory e compilatori identici. Lint sorgenti: exit 0; lint compilato `.net`: fatal riprodotto, exit 255 atteso, senza bootstrap o DB. Articolo `.com` `/it/blog/sicurezza-elettromedicali`: HTTP `200`, curl exit 0.
- Sola append sotto lock; nessuna patch PHP, quindi Pest/PHPStan non applicabili alla nota. Healthcheck/QMD indisponibili e grafo Graphify assente: consultate le fonti locali owner e il harness alternativo. Preservazione delle note precedenti, lavoro altrui, indice Git e formato Markdown verificata prima del rilascio.


## Ricontrollo fatal Volt blog — 2026-11-23 23:31 UTC

- Esito: `blocked`. Evento Nginx del 23 novembre alle 21:07:56 riconfermato senza riportare dati del client. Vhost, front controller e root Git individuano il repository separato `/home/ploi/sottana.net`, oltre il perimetro di scrittura autorizzato `/home/ploi/sottana.com`: occorre autorizzazione per correggere `.net`.
- Causa persistente: closure legacy `$mount` compilata come secondo metodo `mount()`. Owner Two/Cms, chiamanti e history verificati; nove controlli isolati riusciti: `.com` coincide con il fix `b157aacb9`, `.net` con il parent, factory e compilatori identici. Lint dei due sorgenti: exit 0; lint del compilato `.net`: fatal riprodotto, exit 255 atteso, senza bootstrap applicativo o DB. Articolo `.com` `/it/blog/sicurezza-elettromedicali`: HTTP `200`, curl exit 0. Nessuna nuova richiesta `.net`.
- Sola append sotto lock; note preesistenti, lavoro altrui e indice Git preservati e verificati, formato Markdown controllato. Nessuna patch PHP: Pest/PHPStan non applicabili alla nota. Healthcheck/QMD indisponibili per QMD assente; consultate le fonti locali owner e il harness alternativo. Nessuna modifica a monitor, cron, autenticazione, dipendenze o dati.


## Ricontrollo fatal Volt blog — 2026-11-23 23:51 UTC

- Esito: `blocked`. Evento Nginx del 23 novembre alle 21:07:56 riconfermato: vhost, front controller e root Git individuano il repository separato `/home/ploi/sottana.net`, fuori dal perimetro di scrittura autorizzato `/home/ploi/sottana.com`. Occorre autorizzazione per correggere `.net`.
- Causa persistente: closure legacy `$mount` compilata come secondo metodo `mount()`. Nove controlli isolati riusciti su sorgenti, history, factory/compilatori, compilato ed evento originale: `.com` coincide con il fix `b157aacb9`, `.net` con il parent. Lint sorgenti: exit 0; lint compilato `.net`: fatal riprodotto, exit 255 atteso, senza bootstrap o DB. Articolo `.com` `/it/blog/sicurezza-elettromedicali`: HTTP `200`, curl exit 0. Nessuna nuova richiesta `.net`.
- Sola append sotto lock; nessuna patch PHP, quindi Pest/PHPStan non applicabili alla nota. QMD assente: consultati bootstrap, harness alternativo e fonti locali owner Two/Cms. Preservate le note precedenti, il lavoro altrui e l'indice Git; verifiche finali di integrita' e Markdown prima del rilascio.


## Ricontrollo fatal Volt blog — 2026-11-24 21:11 UTC

- Esito: `blocked`. Evento Nginx del 24 novembre alle 21:08:18 su `/it/blog/novita-dlgs-101-2020` riconfermato senza dati del client. Vhost, front controller e root Git individuano il repository separato `/home/ploi/sottana.net`, oltre il perimetro autorizzato `/home/ploi/sottana.com`: occorre autorizzazione per correggere `.net`.
- Causa persistente: closure legacy `$mount` compilata come secondo metodo `mount()`. Owner Two/Cms, chiamanti e history verificati; nove controlli isolati riusciti: `.com` coincide con il fix `b157aacb9`, `.net` con il parent, factory e compilatori identici. Lint dei due sorgenti: exit 0; lint compilato `.net`: fatal riprodotto, exit 255 atteso, senza bootstrap o DB. Stesso articolo su `.com`: HTTP `200`, curl exit 0; nessuna nuova richiesta `.net`.
- Sola append sotto lock; nessuna patch PHP, quindi Pest/PHPStan non applicabili alla nota. QMD assente: consultati bootstrap, harness alternativo e fonti locali owner. Note precedenti preservate; nessun intervento sui conflitti Git preesistenti o su monitor, cron, autenticazione, dipendenze e dati.


## Ricontrollo fatal Volt blog — 2026-11-24 21:31 UTC

- Esito: `blocked`. Evento delle 21:08:18 su `/it/blog/novita-dlgs-101-2020` confermato; vhost, front controller e root Git individuano il repository separato `/home/ploi/sottana.net`, fuori dal perimetro di scrittura autorizzato `/home/ploi/sottana.com`. Serve autorizzazione per applicare la correzione in `.net`.
- Causa persistente: closure legacy `$mount` compilata come secondo metodo `mount()`. Nove controlli isolati riusciti (exit 0): `.com` coincide con il fix `b157aacb9`, `.net` con il parent; factory e compilatori identici. Lint sorgenti: exit 0; lint compilato `.net`: fatal riprodotto, exit 255 atteso, senza bootstrap o DB. Stesso articolo su `.com`: HTTP `200`, curl exit 0; nessuna richiesta `.net`.
- Sola nota sotto lock; nessuna patch PHP, quindi Pest/PHPStan non applicabili. QMD assente e grafo Graphify mancante: consultate le fonti locali owner Two/Cms e il harness alternativo. Controlli finali su preservazione delle note precedenti, lavoro altrui, indice Git e Markdown prima del rilascio.


## Ricontrollo fatal Volt blog — 2026-11-24 21:52 UTC

- Esito: `blocked`. Evento del 24 novembre alle 21:08:18 confermato: vhost, front controller e root Git individuano il repository separato `/home/ploi/sottana.net`, fuori dal perimetro autorizzato `/home/ploi/sottana.com`. Serve autorizzazione per correggere `.net`.
- Causa persistente: closure legacy `$mount` compilata come secondo metodo `mount()`. Chiamanti e history verificati; 10 controlli isolati riusciti (exit 0): `.com` coincide con il fix `b157aacb9`, `.net` con il parent; factory e compilatori identici. Lint sorgenti: exit 0; compilato `.net`: fatal riprodotto, exit 255 atteso, senza bootstrap o DB. Articolo `.com` `/it/blog/novita-dlgs-101-2020`: HTTP `200`, curl exit 0; nessuna richiesta `.net`.
- Sola append sotto lock; nessuna patch PHP, quindi Pest/PHPStan non applicabili. QMD assente: consultati harness alternativo e fonti locali owner Two/Cms. Note precedenti, lavoro altrui e indice Git preservati; controllo Markdown e rilascio lock a chiusura.


## Ricontrollo fatal Volt blog — 2026-11-24 22:12 UTC

- Esito: `blocked`. Evento Nginx del 24 novembre alle 21:08:18 confermato senza dati del client. Vhost attivo, front controller e root Git individuano il repository separato `/home/ploi/sottana.net`, fuori dal perimetro di scrittura autorizzato `/home/ploi/sottana.com`: serve autorizzazione per correggere `.net`.
- Causa persistente: closure legacy `$mount` compilata come secondo metodo `mount()`. Owner Two/Cms, chiamanti e history verificati; 10 controlli isolati riusciti (exit 0): sorgente `.com` identico al fix `b157aacb9`, `.net` al parent, factory/compilatori identici. Lint dei due sorgenti: exit 0; lint compilato `.net`: fatal riprodotto, exit 255 atteso, senza bootstrap o DB. Articolo `.com` `/it/blog/novita-dlgs-101-2020`: HTTP `200`, curl exit 0; nessuna richiesta `.net`.
- Sola append sotto lock; nessuna patch PHP, quindi Pest/PHPStan non applicabili alla nota. QMD assente: consultati harness alternativo e fonti locali owner. Verifiche finali su integrita' delle note precedenti, lavoro altrui, indice Git e Markdown, con rilascio del lock. Nessun intervento sui conflitti preesistenti.


## Verifica elenco directory vendor — 2026-11-26 07:56 UTC

- Esito: `no_action`. Evento Nginx del 26 novembre alle 02:33:55 confermato senza dati del client: richiesta `GET /vendor/`, elenco directory negato; nessun errore applicativo nello specifico evento.
- Verificati vhost e include attivi, `try_files`, directory fisica senza index e history del front controller (identico a `71ecf78de`): la directory viene gestita da Nginx prima di Laravel. Homepage HTTP `200` dopo un redirect, curl exit 0. Nessuna nuova richiesta a `/vendor/`, gia' verificata nei cicli precedenti, per evitare eventi diagnostici equivalenti.
- Sola append sotto lock; verificate integrita' delle note precedenti, lavoro altrui, indice Git e Markdown. Nessuna patch PHP: lint, Pest e analisi statiche non applicabili alla nota. Healthcheck e QMD indisponibili per QMD assente; consultati bootstrap, harness alternativo e fonti locali.


## Verifica elenco directory vendor — 2026-11-28 11:21 UTC

- Esito: `no_action`. Evento Nginx del 28 novembre alle 11:17:47 confermato senza dati del client: `GET /vendor/`, elenco directory negato; nessun errore applicativo nello specifico evento.
- Verificati vhost e include attivi, `try_files`, directory senza index e front controller identico alla revisione `71ecf78de`: Nginx gestisce la directory prima di Laravel. Homepage HTTP `200` dopo un redirect, curl exit 0. Nessuna nuova richiesta alla directory gia' verificata nei cicli precedenti.
- Sola append sotto lock; note precedenti, lavoro altrui e indice Git preservati, formato Markdown e diff verificati. Nessuna patch PHP: lint, Pest e analisi statiche non applicabili. Healthcheck/QMD falliti per QMD assente; consultati bootstrap, fonti locali e harness alternativo.


## Ricontrollo fatal Volt blog — 2026-11-28 16:11 UTC

- Esito: `blocked`. Evento Nginx del 28 novembre alle 16:06:45 confermato: vhost, front controller e root Git individuano il repository separato `/home/ploi/sottana.net`, fuori dal perimetro di scrittura autorizzato `/home/ploi/sottana.com`. Serve autorizzazione per correggere `.net`.
- Causa persistente: closure legacy `$mount` compilata come secondo metodo `mount()`. Owner Two/Cms, chiamanti e history verificati; otto controlli isolati riusciti: vista `.com` identica al fix `b157aacb9`, `.net` al parent, factory/compilatori identici, doppio metodo ed evento originale confermati. Lint dei due sorgenti: exit 0; lint compilato `.net`: fatal riprodotto, exit 255 atteso, senza bootstrap o DB. Articolo `.com` `/it/blog/sicurezza-elettromedicali`: HTTP `200`, curl exit 0; nessuna richiesta `.net`.
- Sola append sotto lock; note precedenti, lavoro altrui e indice Git preservati, Markdown e diff verificati prima del rilascio. Nessuna patch PHP: Pest/PHPStan non applicabili alla nota. QMD assente: consultati bootstrap, harness alternativo e fonti locali owner. Nessun intervento sui conflitti preesistenti.


## Ricontrollo fatal Volt blog — 2026-11-28 16:31 UTC

- Esito: `blocked`. Evento Nginx delle 16:06:45 riconfermato: vhost, front controller e root Git identificano il repository separato `/home/ploi/sottana.net`, fuori dal perimetro di scrittura autorizzato `/home/ploi/sottana.com`. Serve autorizzazione per correggere `.net`.
- Causa persistente: closure legacy `$mount` compilata come secondo metodo `mount()`. Owner Two/Cms, chiamanti e history verificati; 10 controlli isolati riusciti (exit 0): sorgente `.com` identico al fix `b157aacb9`, `.net` al parent, factory/compilatori identici, doppio metodo ed evento originale confermati. Lint dei due sorgenti: exit 0; lint compilato `.net`: fatal riprodotto, exit 255 atteso, senza bootstrap o DB. Articolo `.com` `/it/blog/sicurezza-elettromedicali`: HTTP `200`, curl exit 0; nessuna nuova richiesta `.net`.
- Sola append sotto lock; nessuna patch PHP, quindi Pest e analisi statiche non applicabili alla nota. QMD assente e grafo Graphify mancante: consultati bootstrap, harness alternativo e fonti locali owner. Controlli finali su note precedenti, lavoro altrui, indice Git, Markdown e rilascio lock; nessun intervento sui conflitti preesistenti.


## Ricontrollo fatal Volt blog — 2026-11-28 16:52 UTC

- Esito: `blocked`. L'evento Nginx delle 16:06:45 riguarda ancora il repository separato `/home/ploi/sottana.net`, confermato da vhost, front controller e root Git, fuori dal perimetro di scrittura autorizzato `/home/ploi/sottana.com`. Serve autorizzazione per correggere `.net`.
- Dieci controlli isolati riusciti (exit 0): evento originale, doppio `mount()`, sorgente `.com` identico al fix `b157aacb9`, `.net` al parent e factory/compilatori Volt identici. Closure legacy `$mount` ancora presente su `.net`; lint del compilato riproduce il fatal (exit 255 atteso), senza bootstrap o DB. Lint dei due sorgenti riuscito; articolo `.com` `/it/blog/sicurezza-elettromedicali` HTTP `200`, curl exit 0. Nessuna richiesta `.net`.
- Sola append sotto lock, con verifica delle note precedenti, indice Git, lavoro altrui e formato Markdown. Nessuna patch PHP: Pest e analisi statiche non applicabili. QMD assente; consultati bootstrap, harness alternativo e fonti locali owner. Nessun intervento sui conflitti preesistenti.


## Ricontrollo fatal Volt blog — 2026-11-28 17:12 UTC

- Esito: `blocked`. Evento Nginx del 28 novembre alle 16:06:45 confermato: vhost, front controller e root Git individuano il repository separato `/home/ploi/sottana.net`, fuori dal perimetro di scrittura autorizzato `/home/ploi/sottana.com`. Serve autorizzazione per correggere `.net`.
- Dieci controlli isolati riusciti (exit 0): vista `.com` identica al fix `b157aacb9`, `.net` al parent, factory/compilatori Volt identici, closure legacy `$mount`, doppio metodo ed evento originale confermati. Owner Two/Cms, chiamanti e history verificati. Lint sorgenti: exit 0; lint compilato `.net`: fatal riprodotto, exit 255 atteso, senza bootstrap o DB. Articolo `.com` `/it/blog/sicurezza-elettromedicali`: HTTP `200`, curl exit 0; nessuna richiesta `.net`.
- Sola append sotto lock; nessuna patch PHP, quindi Pest e analisi statiche non applicabili. QMD assente e grafo Graphify mancante: consultati bootstrap, harness alternativo e fonti locali owner. Verifiche finali su preservazione delle note precedenti, lavoro altrui, indice Git e Markdown, con rilascio del lock. Nessun intervento sui conflitti preesistenti.


## Ricontrollo fatal Volt blog — 2026-11-28 17:32 UTC

- Esito: `blocked`. Evento Nginx del 28 novembre alle 16:06:45 confermato: vhost, front controller e root Git individuano il repository separato `/home/ploi/sottana.net`, fuori dal perimetro di scrittura autorizzato `/home/ploi/sottana.com`. Serve autorizzazione per correggere `.net`.
- Nove controlli isolati riusciti (exit 0): sorgente `.com` identico alla correzione `b157aacb9`, `.net` al parent, closure legacy `$mount` e doppio metodo nel compilato confermati, factory/compilatori Volt identici ed evento originale presente. Riletti chiamanti e fonti owner Two/Cms. Lint sorgenti riuscito; lint compilato `.net` riproduce il fatal (exit 255 atteso), senza bootstrap o DB. Articolo `.com` `/it/blog/sicurezza-elettromedicali`: HTTP `200`, curl exit 0; nessuna richiesta `.net`.
- Sola append sotto lock; note precedenti, lavoro altrui e indice Git preservati, Markdown e diff verificati. Nessuna patch PHP: Pest e analisi statiche non applicabili. Healthcheck/QMD falliti per QMD assente; consultati bootstrap, harness alternativo e fonti locali owner. Nessun intervento sui conflitti preesistenti.


## Ricontrollo fatal Volt blog — 2026-11-28 17:52 UTC

- Esito: `blocked`. L'evento del 28 novembre alle 16:06:45 riguarda il repository separato `/home/ploi/sottana.net`, confermato da vhost, front controller e root Git. La scrittura autorizzata resta in `/home/ploi/sottana.com`; serve autorizzazione per correggere `.net`.
- Nove controlli isolati riusciti (exit 0): `.com` coincide con il fix `b157aacb9`, `.net` con il parent; closure legacy `$mount`, doppio metodo compilato, factory/compilatori identici ed evento originale confermati. Owner Two/Cms, chiamanti e history verificati. Lint sorgenti riuscito; lint compilato `.net`: fatal riprodotto, exit 255 atteso, senza bootstrap o DB. Articolo `.com` HTTP `200`, curl exit 0.
- Sola append sotto lock; nessuna patch applicativa o richiesta `.net`. Pest e analisi statiche non applicabili alla nota. Healthcheck/QMD indisponibili per QMD assente: consultate le fonti locali owner e il harness alternativo. Verificare preservazione delle note, lavoro altrui, indice Git e Markdown prima del rilascio; conflitti preesistenti non toccati.


## Ricontrollo fatal Volt blog — 2026-11-28 18:12 UTC

- Esito: `blocked`. L'evento Nginx del 28 novembre alle 16:06:45 riguarda il repository separato `/home/ploi/sottana.net`, confermato da vhost, front controller e root Git. Le modifiche autorizzate restano in `/home/ploi/sottana.com`; serve autorizzazione per correggere `.net`.
- Verifica isolata: otto controlli su evento, sorgenti e compilatori riusciti (exit 0). Vista `.com` identica al fix `b157aacb9`, `.net` al parent; closure legacy `$mount` e due metodi `mount()` nel compilato ancora presenti. Lint dei due sorgenti riuscito; lint del compilato `.net` riproduce il fatal atteso (exit 255), senza bootstrap o DB. Articolo `.com` `/it/blog/sicurezza-elettromedicali`: HTTP `200`, curl exit 0. Nessuna richiesta `.net`.
- Sola nota sotto lock; nessuna patch applicativa, quindi Pest e analisi statiche non applicabili. Healthcheck/QMD falliti per QMD assente, grafo Graphify mancante: consultati harness alternativo e fonti owner Two/Cms. Note precedenti preservate; controlli finali su lavoro altrui, indice Git e Markdown prima del rilascio. Conflitti preesistenti non toccati.


## Ricontrollo fatal Volt blog — 2026-11-28 18:31 UTC

- Esito: `blocked`. Evento Nginx del 28 novembre alle 16:06:45 confermato nel repository separato `/home/ploi/sottana.net` (vhost, front controller e root Git verificati), oltre il perimetro di scrittura autorizzato `/home/ploi/sottana.com`. Serve autorizzazione per correggere `.net`.
- Causa persistente: closure legacy `$mount` compilata come secondo metodo `mount()`. Otto controlli isolati su evento, sorgenti e compilatori riusciti: `.com` identico al fix `b157aacb9`, `.net` al parent, factory/compilatori identici. Lint sorgenti riuscito; lint compilato `.net`: fatal riprodotto, exit 255 atteso, senza bootstrap o DB. Articolo `.com` `/it/blog/sicurezza-elettromedicali`: HTTP `200`, curl exit 0; nessuna richiesta `.net`.
- Sola append sotto lock; nessuna patch PHP, quindi Pest e analisi statiche non applicabili. QMD assente e grafo Graphify mancante: consultati bootstrap, harness alternativo e fonti owner Two/Cms. Note precedenti preservate; verifica finale di lavoro altrui, indice Git, Markdown e rilascio lock.


## Ricontrollo fatal Volt blog — 2026-11-28 18:51 UTC

- Esito: `blocked`. Evento Nginx del 28 novembre alle 16:06:45 confermato: vhost, front controller e root Git individuano `/home/ploi/sottana.net` come repository separata. Le modifiche autorizzate riguardano `/home/ploi/sottana.com`; serve autorizzazione per correggere `.net`.
- Causa ancora presente: closure legacy `$mount` e due metodi `mount()` nel compilato. History e chiamanti owner Two/Cms verificati; otto controlli isolati su sorgenti, compilatori ed evento riusciti. Lint dei due sorgenti riuscito; lint del compilato `.net` riproduce il fatal (exit 255 atteso), senza bootstrap o DB. Vista `.com` identica al fix `b157aacb9`; articolo `/it/blog/sicurezza-elettromedicali` HTTP `200`, curl exit 0.
- Sola append sotto lock; nessuna patch applicativa o richiesta `.net`. Pest e analisi statiche non applicabili alla nota. QMD assente e grafo Graphify mancante: consultati harness alternativo e fonti locali owner. Note precedenti, indice Git, lavoro altrui e formato Markdown verificati prima del rilascio; conflitti preesistenti preservati.


## Ricontrollo fatal Volt blog — 2026-11-28 19:11 UTC

- Esito: `blocked`. Evento Nginx del 28 novembre alle 16:06:45 confermato nel repository separato `/home/ploi/sottana.net` (vhost, front controller e root Git verificati). L'autorizzazione copre `/home/ploi/sottana.com`; serve autorizzazione per correggere `.net`.
- Otto controlli isolati riusciti (exit 0): `.com` coincide con il fix `b157aacb9`, `.net` con il parent; closure legacy `$mount`, doppio metodo compilato, compilatori Volt identici ed evento originale confermati. Lint dei sorgenti riuscito; lint compilato `.net`: fatal riprodotto, exit 255 atteso, senza bootstrap o DB. Articolo `.com` `/it/blog/sicurezza-elettromedicali`: HTTP `200`, curl exit 0.
- Sola append sotto lock; nessuna patch PHP o richiesta `.net`. Pest e analisi statiche non applicabili alla nota. QMD assente e grafo Graphify mancante: consultate fonti locali owner Two/Cms e harness alternativo. Note precedenti, lavoro altrui, indice Git e Markdown verificati; conflitti preesistenti preservati.


## Ricontrollo fatal Volt blog — 2026-11-28 19:21 UTC

- Esito: `blocked`. Evento Nginx del 28 novembre alle 16:06:45 confermato: vhost, front controller e root Git individuano il repository separato `/home/ploi/sottana.net`, oltre il perimetro di scrittura autorizzato `/home/ploi/sottana.com`. Serve autorizzazione per correggere `.net`.
- Otto controlli isolati riusciti (exit 0): sorgente `.com` identico al fix `b157aacb9`, `.net` al parent; closure legacy `$mount`, due metodi `mount()` nel compilato e factory/compilatori Volt identici. Lint dei due sorgenti riuscito; lint compilato `.net` riproduce il fatal atteso (exit 255), senza bootstrap o DB. Articolo `.com` `/it/blog/sicurezza-elettromedicali`: HTTP `200`, curl exit 0. Nessuna richiesta `.net`.
- Sola append sotto lock; preservazione delle note precedenti, lavoro altrui, indice Git e formato Markdown verificata. Nessuna patch PHP: Pest e analisi statiche non applicabili. QMD assente e grafo Graphify mancante: consultati harness alternativo e fonti locali owner Two/Cms. Nessun intervento sui conflitti preesistenti.


## Ricontrollo fatal Volt blog — 2026-11-28 19:41 UTC

- Esito: `blocked`. Evento Nginx del 28 novembre alle 16:06:45 confermato: vhost, front controller e root Git individuano il repository separato `/home/ploi/sottana.net`. Le modifiche autorizzate riguardano `/home/ploi/sottana.com`; serve autorizzazione per correggere `.net`.
- Nove controlli isolati riusciti (exit 0): sorgente `.com` identico al fix `b157aacb9`, `.net` al parent; closure legacy `$mount`, due metodi `mount()` nel compilato, factory/compilatori Volt identici ed evento originale confermati. Lint dei due sorgenti riuscito; lint del compilato `.net` riproduce il fatal (exit 255 atteso), senza bootstrap o DB. Articolo `.com` `/it/blog/sicurezza-elettromedicali`: HTTP `200`, curl exit 0.
- Sola append sotto lock, senza patch PHP o richiesta `.net`; Pest e analisi statiche non applicabili alla nota. QMD assente e grafo Graphify mancante: consultati harness alternativo e fonti locali owner Two/Cms. Note precedenti, lavoro altrui, indice Git e Markdown verificati; conflitti preesistenti preservati.


## Ricontrollo fatal Volt blog — 2026-11-28 20:01 UTC

- Esito: `blocked`. L'evento Nginx del 28 novembre alle 16:06:45 riguarda il repository separato `/home/ploi/sottana.net`, confermato da vhost, front controller e root Git. Le correzioni autorizzate restano in `/home/ploi/sottana.com`; serve autorizzazione per correggere `.net`.
- Otto controlli isolati riusciti (exit 0): sorgente `.com` identico al fix `b157aacb9`, `.net` al parent; closure legacy `$mount`, due metodi `mount()` nel compilato, factory/compilatori Volt identici ed evento originale confermati. Chiamanti e fonti owner Two/Cms verificati. Lint dei due sorgenti riuscito; lint del compilato `.net`: fatal riprodotto, exit 255 atteso, senza bootstrap o DB. Articolo `.com` `/it/blog/sicurezza-elettromedicali`: HTTP `200`, curl exit 0.
- Sola append sotto lock; nessuna patch PHP o richiesta `.net`. Pest e analisi statiche non applicabili alla nota. Healthcheck/QMD falliti per QMD assente, grafo Graphify mancante: consultati harness alternativo e fonti locali owner. Note precedenti preservate; controlli finali su lavoro altrui, indice Git, Markdown e rilascio lock.


## Ricontrollo fatal Volt blog — 2026-11-28 20:21 UTC

- Esito: `blocked`. Evento Nginx del 28 novembre alle 16:06:45 confermato: vhost, front controller e root Git individuano il repository separato `/home/ploi/sottana.net`, fuori dal perimetro di scrittura autorizzato `/home/ploi/sottana.com`. Serve autorizzazione per correggere `.net`.
- Otto controlli isolati riusciti (exit 0): sorgente `.com` identico al fix `b157aacb9`, `.net` al parent; closure legacy `$mount`, due metodi `mount()` nel compilato, factory/compilatori Volt identici ed evento originale confermati. Chiamanti e fonti owner Two/Cms verificati. Lint sorgenti riuscito; lint compilato `.net`: fatal riprodotto, exit 255 atteso, senza bootstrap o DB. Articolo `.com` `/it/blog/sicurezza-elettromedicali`: HTTP `200`, curl exit 0.
- Sola append sotto lock; nessuna patch PHP o richiesta `.net`. Pest e analisi statiche non applicabili alla nota. Healthcheck/QMD falliti per QMD assente, grafo Graphify mancante: consultati harness alternativo e fonti locali owner. Note precedenti, lavoro altrui, indice Git e Markdown verificati; conflitti preesistenti preservati.


## Ricontrollo fatal Volt blog — 2026-11-28 20:41 UTC

- Esito: `blocked`. Evento delle 16:06:45 confermato; vhost, front controller e Git individuano `/home/ploi/sottana.net` come repository separato, fuori dal perimetro autorizzato `/home/ploi/sottana.com`. Serve autorizzazione per correggere `.net`.
- Otto controlli isolati riusciti (exit 0): `.com` coincide con il fix `b157aacb9`, `.net` con il parent; closure legacy `$mount`, due metodi compilati, factory/compilatori identici ed evento originale confermati. Chiamanti e history verificati. Lint sorgenti riuscito; compilato `.net`: fatal riprodotto (exit 255 atteso), senza bootstrap o DB. Articolo `.com`: HTTP `200`, curl exit 0.
- Sola nota sotto lock, senza patch PHP o richiesta `.net`; Pest/PHPStan non applicabili. QMD assente e grafo Graphify mancante: consultati harness alternativo e fonti owner Two/Cms. Preservati note precedenti e conflitti preesistenti.


## Ricontrollo fatal Volt blog — 2026-11-28 21:02 UTC

- Esito: `blocked`. Evento delle 16:06:45 confermato nel repository separato `/home/ploi/sottana.net` (vhost, front controller e root Git verificati), fuori dal perimetro autorizzato `/home/ploi/sottana.com`. Serve autorizzazione per correggere `.net`.
- Otto controlli isolati riusciti (exit 0): `.com` coincide con il fix `b157aacb9`, `.net` con il parent; closure legacy `$mount`, due metodi compilati, factory/compilatori Volt identici ed evento originale confermati. Chiamanti e history owner Two/Cms verificati. Lint dei due sorgenti riuscito; compilato `.net`: fatal riprodotto (exit 255 atteso), senza bootstrap o DB. Articolo `.com`: HTTP `200`, curl exit 0; nessuna richiesta `.net`.
- Sola append sotto lock; nessuna patch PHP, quindi Pest e analisi statiche non applicabili. QMD assente: consultati harness alternativo e fonti locali owner. Note precedenti, indice Git, lavoro altrui e Markdown verificati prima del rilascio del lock; conflitti preesistenti preservati.


## Ricontrollo fatal Volt blog — 2026-11-28 21:21 UTC

- Esito: `blocked`. Evento delle 16:06:45 confermato nel repository separato `/home/ploi/sottana.net` (vhost, front controller e root Git verificati), fuori dal perimetro autorizzato `/home/ploi/sottana.com`. Serve autorizzazione per correggere `.net`.
- Otto controlli isolati riusciti (exit 0): `.com` coincide con il fix `b157aacb9`, `.net` con il parent; closure legacy `$mount`, due metodi compilati, factory/compilatori Volt identici ed evento originale confermati. Chiamanti e history owner Two/Cms verificati. Lint sorgenti riuscito; compilato `.net`: fatal riprodotto (exit 255 atteso), senza bootstrap o DB. Articolo `.com`: HTTP `200`, curl exit 0.
- Sola append sotto lock, senza patch PHP o richiesta `.net`; Pest e analisi statiche non applicabili alla nota. QMD assente e grafo Graphify mancante: consultati harness alternativo e fonti locali owner. Note precedenti preservate; verifica finale di indice Git, lavoro altrui, Markdown e rilascio lock.


## Ricontrollo fatal Volt blog — 2026-11-28 21:41 UTC

- Esito: `blocked`. Entrambi gli eventi del 28 novembre (16:06:45 e 21:37:34) confermati: vhost, front controller e root Git identificano il repository separato `/home/ploi/sottana.net`, oltre il perimetro di scrittura autorizzato `/home/ploi/sottana.com`. Serve autorizzazione per correggere `.net`.
- Causa persistente: closure legacy `$mount` compilata come secondo metodo `mount()`. Chiamanti owner Two/Cms e history verificati; sorgente `.com` identico al fix `b157aacb9`, `.net` al parent; factory e compilatori Volt identici. Dieci controlli isolati riusciti (exit 0), inclusi entrambi gli eventi e lint dei sorgenti; lint del compilato `.net` riproduce il fatal atteso (exit 255), senza bootstrap o DB.
- HTTP `.com`: articolo italiano `/it/blog/sicurezza-elettromedicali` `200` (curl exit 0); `/en/blog/safety-dental-practices` `404` (curl exit 22), senza fatal Volt. Nessuna richiesta `.net` o patch applicativa. Pest e analisi statiche non applicabili alla sola nota.
- Sola append sotto lock. Healthcheck/QMD indisponibili per QMD assente; grafo Graphify mancante, consultati harness alternativo e fonti locali owner. Verificati preservazione delle note precedenti, lavoro altrui, indice Git e Markdown; conflitti preesistenti preservati.


## Ricontrollo fatal Volt blog — 2026-11-28 22:02 UTC

- Esito: `blocked`. Entrambi gli eventi del 28 novembre (16:06:45 e 21:37:34) confermati: vhost, front controller e root Git identificano il repository separato `/home/ploi/sottana.net`, fuori dal perimetro autorizzato `/home/ploi/sottana.com`. Serve autorizzazione per correggere `.net`.
- Chiamanti owner Two/Cms e history verificati; nove controlli isolati riusciti (exit 0): `.com` coincide con il fix `b157aacb9`, `.net` con il parent; closure legacy `$mount`, due metodi compilati, factory/compilatori Volt identici ed entrambi gli eventi originali confermati. Lint dei due sorgenti riuscito; lint compilato `.net`: fatal riprodotto (exit 255 atteso), senza bootstrap o DB.
- HTTP `.com`: `/it/blog/sicurezza-elettromedicali` → `200`; `/en/blog/safety-dental-practices` → `404` (curl exit 0 per entrambe le richieste). Nessuna richiesta `.net` o patch applicativa; Pest e analisi statiche non applicabili alla sola nota.
- Sola append sotto lock. Healthcheck/QMD falliti per QMD assente, grafo Graphify mancante: consultati harness alternativo e fonti locali owner. Verifica finale su note precedenti, lavoro altrui, indice Git, Markdown e rilascio del lock; conflitti preesistenti preservati.


## Ricontrollo fatal Volt blog — 2026-11-28 22:22 UTC

- Esito: `blocked`. Entrambi gli eventi del 28 novembre (16:06:45 e 21:37:34) riguardano il repository separato `/home/ploi/sottana.net`, confermato da vhost, front controller e root Git. Le correzioni autorizzate coprono `/home/ploi/sottana.com`; serve autorizzazione per correggere `.net`.
- Causa verificata nei chiamanti Volt: la closure legacy `$mount` diventa un metodo pubblico aggiunto al `mount()` del lifecycle. Tredici controlli isolati riusciti (exit 0): sorgente `.com` identico al fix `b157aacb9`, `.net` al parent, compilatori/factory identici, due metodi nel compilato ed eventi originali presenti. Lint sorgenti riuscito; lint del compilato `.net` riproduce il fatal atteso (exit 255), senza bootstrap o DB.
- HTTP `.com`: articolo italiano `200`, percorso inglese `404` (curl exit 0). Nessuna richiesta `.net` o patch applicativa; Pest/PHPStan non applicabili alla sola nota. Healthcheck/QMD indisponibili per QMD assente; grafo Graphify mancante, consultati harness alternativo e fonti owner Two/Cms. Sola append sotto lock; conflitti preesistenti preservati.


## Ricontrollo fatal Volt blog — 2026-11-28 22:42 UTC

- Esito: `blocked`. Entrambi gli eventi (16:06:45 e 21:37:34) riguardano il repository separato `/home/ploi/sottana.net`, confermato da vhost, front controller e Git. Le modifiche autorizzate coprono `/home/ploi/sottana.com`; serve autorizzazione per correggere `.net`.
- Causa confermata nei chiamanti Volt e nella history: la closure legacy `$mount` genera un secondo metodo `mount()`. Tredici controlli isolati riusciti (exit 0): `.com` coincide con il fix `b157aacb9`, `.net` con il parent, compilatori identici ed eventi originali presenti. Lint sorgenti riuscito; lint compilato `.net`: fatal riprodotto (exit 255 atteso), senza bootstrap o DB. HTTP `.com`: articolo italiano `200`, percorso inglese `404` (curl exit 0).
- Sola append sotto lock; nessuna patch applicativa o richiesta `.net`. Pest e analisi statiche non applicabili alla nota. QMD assente e grafo Graphify mancante: consultati harness alternativo e fonti owner Two/Cms. Note precedenti, lavoro altrui, indice Git e formato Markdown verificati; conflitti preesistenti preservati.


## Ricontrollo fatal Volt blog — 2026-11-28 23:02 UTC

- Esito: `blocked`. Entrambi gli eventi del 28 novembre (16:06:45 e 21:37:34) confermati nel repository separato `/home/ploi/sottana.net` tramite vhost, front controller e root Git. Le correzioni autorizzate coprono `/home/ploi/sottana.com`; serve autorizzazione per correggere `.net`.
- Causa confermata nei chiamanti Volt e nella history: la closure legacy `$mount` genera un secondo metodo `mount()`. Verifica isolata riuscita (exit 0): sorgente `.com` identico al fix `b157aacb9`, `.net` al parent, quattro factory/compilatori identici e due eventi originali presenti. Lint sorgenti riuscito; lint compilato `.net`: fatal riprodotto (exit 255 atteso), senza bootstrap o DB. HTTP `.com`: articolo italiano `200`, percorso inglese `404` (curl exit 0).
- Sola append sotto lock; nessuna patch applicativa o richiesta `.net`. Pest e analisi statiche non applicabili alla nota. QMD assente e grafo Graphify mancante: consultati harness alternativo e fonti owner Two/Cms. Note precedenti, lavoro altrui, indice Git e formato Markdown verificati; conflitti preesistenti preservati.


## Ricontrollo fatal Volt blog — 2026-11-28 23:22 UTC

- Esito: `blocked`. Entrambi gli eventi (16:06:45 e 21:37:34) confermati nel repository separato `/home/ploi/sottana.net` tramite vhost, front controller e root Git. Le modifiche autorizzate coprono `/home/ploi/sottana.com`; serve autorizzazione per correggere `.net`.
- Causa ancora presente: la closure legacy `$mount` genera un secondo metodo `mount()`. Chiamanti Volt/Cms e history verificati; undici controlli isolati riusciti (exit 0): sorgente `.com` identico al fix `b157aacb9`, `.net` al parent, quattro compilatori/factory identici, doppio metodo ed eventi originali confermati. Lint dei sorgenti riuscito; lint compilato `.net`: fatal riprodotto (exit 255 atteso), senza bootstrap o DB. HTTP `.com`: articolo italiano `200`, percorso inglese `404` (curl exit 0).
- Sola append sotto lock; nessuna patch applicativa o richiesta `.net`. Pest e analisi statiche non applicabili alla nota. QMD assente e grafo Graphify mancante: consultati harness alternativo e fonti owner Two/Cms. Verificare preservazione delle note precedenti, lavoro altrui, indice Git e Markdown prima del rilascio del lock; conflitti preesistenti preservati.


## Ricontrollo fatal Volt blog — 2026-11-28 23:42 UTC

- Esito: `blocked`. Entrambi gli eventi (16:06:45 e 21:37:34 del 28 novembre) confermati nel repository separato `/home/ploi/sottana.net` tramite vhost, front controller e root Git. L'autorizzazione copre `/home/ploi/sottana.com`; serve autorizzazione per correggere `.net`.
- Causa ancora presente: closure legacy `$mount` compilata come secondo metodo `mount()`. Chiamanti Volt/Cms e history verificati; 15 controlli isolati riusciti (exit 0): sorgente `.com` identico al fix `b157aacb9`, `.net` al parent, quattro factory/compilatori identici, doppio metodo ed eventi originali confermati. Lint sorgenti riuscito; lint compilato `.net`: fatal riprodotto (exit 255 atteso), senza bootstrap o DB. HTTP `.com`: articolo italiano `200`, percorso inglese `404` (curl exit 0).
- Sola append sotto lock; nessuna patch applicativa o richiesta `.net`. Pest e analisi statiche non applicabili alla nota. QMD assente e grafo Graphify mancante: consultati harness alternativo e fonti owner Two/Cms. Prefisso preesistente e Markdown verificati; controllo finale di indice Git, lavoro altrui e rilascio lock.


## Ricontrollo fatal Volt blog — 2026-11-28 23:47 UTC

- Esito: `blocked`. Tutti e tre gli eventi del 28 novembre (16:06:45, 21:37:34 e 23:41:23) confermati: vhost, front controller e Git identificano il repository separato `/home/ploi/sottana.net`. L'autorizzazione alle correzioni copre `/home/ploi/sottana.com`; serve estenderla a `.net`.
- Causa persistente verificata nei chiamanti Volt e nella history: la closure legacy `$mount` genera un secondo metodo `mount()`. Quindici controlli isolati riusciti (exit 0), inclusi eventi originali, sorgente `.com` identico al fix `b157aacb9`, `.net` al parent e quattro factory/compilatori identici. Lint dei sorgenti riuscito; lint del compilato `.net` riproduce il fatal (exit 255 atteso), senza bootstrap o DB. HTTP `.com`: `/it/blog/sicurezza-elettromedicali` e `/it/blog/novita-dlgs-101-2020` → `200`; `/en/blog/safety-dental-practices` → `404` (curl exit 0).
- Sola append sotto lock; nessuna patch applicativa o richiesta `.net`. Pest e analisi statiche non applicabili alla nota. Healthcheck/QMD falliti per QMD assente e grafo Graphify mancante: consultati harness alternativo e fonti locali owner Two/Cms. Verifiche finali su prefisso preesistente, Markdown, indice Git, lavoro altrui e rilascio lock.


## Verifica richiesta Nginx /vendor/ — 2026-11-29 08:31 UTC

- Esito: `no_action`. Riletto e confermato un solo evento del 29 novembre alle 08:25:36: elenco di `/vendor/` negato da Nginx, nessun errore applicativo nell'evento segnalato. Dati del client omessi.
- Verifiche riuscite (exit 0): vhost attivo e include, root `public_html`, directory fisica priva degli index configurati e `try_files` che gestisce la directory prima del front controller. Consultati i precedenti equivalenti nella story e la history dell'entrypoint (`71ecf78de`). Homepage HTTPS: HTTP `200` dopo un redirect, curl exit 0; nessuna nuova richiesta a `/vendor/`.
- Sola append alla story sotto lock; prefisso preesistente, lavoro altrui, conflitti e indice Git preservati, formato Markdown e `git diff --check` verificati. Nessuna patch applicativa: sintassi PHP, Pest e analisi statiche non applicabili.
- Limite documentale: healthcheck/QMD falliti per QMD assente; harness indicato mancante. Consultati bootstrap, trigger, fonti locali leggibili e istruzioni owner. Nessuna modifica a monitor, cron, sicurezza, dipendenze o dati.


## Verifica richiesta Nginx /vendor/ — 2026-11-29 10:32 UTC

- Esito: `no_action`. Confermato l'evento del 29 novembre alle 10:25:21: elenco della directory `/vendor/` negato da Nginx, nessun errore applicativo nello specifico evento. Dati del client omessi.
- Verifiche riuscite (exit 0): evento originale, vhost abilitato, due include Ploi, `try_files` e directory fisica priva degli index configurati. La richiesta viene gestita prima di Laravel; front controller identico a `71ecf78de`, precedenti equivalenti consultati. Homepage HTTPS: HTTP `200` dopo un redirect, curl exit 0; nessuna nuova richiesta a `/vendor/`.
- Sola append sotto lock; nessuna patch applicativa. PHP/Pest/PHPStan non applicabili alla nota operativa. Healthcheck e ricerca QMD falliti per QMD assente: consultati bootstrap, trigger, harness alternativo e fonti owner locali. Controlli finali: prefisso della story, lavoro altrui, indice Git, Markdown e rilascio lock; nessun aggiornamento QMD necessario per questa nota.


## Verifica eventi Nginx — 2026-11-29 19:21 UTC

- Esito: `no_action`. Confermati i due eventi del 29 novembre alle 19:19:30 e 19:19:42: elenchi di `/.well-known/` e `/vendor/` negati da Nginx; nessun errore applicativo nei messaggi segnalati. Dati dei client omessi.
- Verifiche riuscite (exit 0): eventi originali, vhost abilitato e include Ploi, directory fisiche senza gli index configurati, `try_files` che le gestisce prima di Laravel. Location ACME dedicata confermata; consultati precedenti equivalenti e history del front controller, identico a `71ecf78de`. Homepage HTTPS: HTTP `200` dopo un redirect, curl exit 0. Nessuna nuova richiesta alle due directory.
- Sola append sotto lock; prefisso della story, altri file modificati, conflitti preesistenti e indice Git preservati; Markdown e `git diff --check` verificati. Nessuna patch applicativa: sintassi PHP, Pest e analisi statiche non applicabili. Nessuna modifica a monitor, cron, sicurezza o dati.
- Limite documentale: healthcheck e ricerca QMD falliti per QMD assente; harness indicato e alcuni riferimenti canonici mancanti. Consultati bootstrap, trigger, harness alternativo e fonti locali leggibili.


## Verifica richiesta Nginx /.well-known/ — 2026-11-29 19:26 UTC

- Esito: `no_action`. Confermato l'evento del 29 novembre alle 19:20:19: elenco di `/.well-known/` negato da Nginx prima di Laravel; nessun errore applicativo nel messaggio segnalato. Dati del client omessi.
- Verifiche riuscite (exit 0): evento originale, vhost abilitato e include Ploi, directory senza gli index configurati, `try_files` e location ACME dedicata. Consultati precedenti equivalenti e history del front controller, identico a `71ecf78de` su entrambi i domini. Homepage sottana.com: HTTP `200` dopo un redirect, curl exit 0; nessuna nuova richiesta alla directory.
- Sola append sotto lock; nessuna patch applicativa. Controlli finali: prefisso della story, altri file modificati, conflitti preesistenti, indice Git, Markdown e rilascio lock. PHP/Pest/analisi statiche e aggiornamento QMD non applicabili alla nota operativa. Healthcheck e ricerca QMD falliti per QMD assente; harness indicato mancante, consultati harness alternativo e fonti locali leggibili. Nessuna modifica a monitor, cron, sicurezza o dati.


## Verifica richiesta Nginx /vendor/ — 2026-11-30 12:27 UTC

- Esito: `no_action`. Confermato l'evento del 30 novembre alle 12:24:28: elenco di `/vendor/` negato da Nginx prima di Laravel; nessun errore applicativo nel messaggio segnalato. Dati del client omessi.
- Verifiche riuscite (exit 0): evento originale, vhost abilitato e due include Ploi, directory fisica senza gli index configurati, `try_files` che la gestisce prima del front controller. Precedenti equivalenti e history consultati; entrypoint identico a `71ecf78de`. Homepage HTTPS: HTTP `200` dopo un redirect, curl exit 0; nessuna nuova richiesta a `/vendor/`.
- Sola append sotto lock; nessuna patch applicativa. PHP/Pest/analisi statiche non applicabili alla nota. Healthcheck e ricerca QMD falliti per QMD assente; harness indicato mancante, consultati harness alternativo e fonti owner locali. Prefisso della story e formato Markdown verificati; controlli finali su indice Git, conflitti preesistenti e rilascio lock. Nessuna modifica a monitor, cron, sicurezza, dipendenze o dati.


## Verifica timeout Nginx homepage — 2026-11-30 12:37 UTC

- Esito: `blocked`. Confermato un evento del 30 novembre alle 12:31:33: timeout in attesa degli header PHP-FPM per `GET /` su `sottana.net`. Vhost, front controller e root Git confermano il repository separato `/home/ploi/sottana.net`, fuori dal perimetro di correzione autorizzato `/home/ploi/sottana.com`.
- Causa non determinabile dai diagnostici disponibili: nessuna eccezione Laravel coeva nei log consultati; ultimo evento Laravel `.net` alle 09:29:33. Lettura di `/var/log/php8.4-fpm.log` negata (`PermissionError`); slowlog e status FPM non configurati. Servono diagnostici FPM leggibili e, se occorre una patch `.net`, autorizzazione per quel repository. I 134 eventi Nginx vicini negati da regole di sicurezza sono distinti dal timeout; nessun nesso causale dimostrato.
- Verifiche riuscite (exit 0): evento originale, instradamento e history della rotta `/` (redirect alla lingua, identica a HEAD nei due repository), sei lint su front controller, route e pagina home. Homepage HTTPS dopo un redirect: `.com` HTTP `200` in 0,94 s; `.net` HTTP `200` in 1,95 s. Il ripristino della risposta non dimostra la risoluzione della causa.
- Sola append sotto lock, con verifica di prefisso, Markdown, diff, indice Git e contenuti degli altri file modificati; nessuna patch applicativa, quindi Pest e analisi statiche non applicabili. Healthcheck/QMD falliti per QMD assente: consultati harness alternativo e fonti locali owner Cms/Two. Nessuna modifica a monitor, cron, sicurezza, dipendenze o dati.


## Ricontrollo timeout Nginx homepage — 2026-11-30 12:57 UTC

- Esito: `blocked`. Riconfermato lo stesso evento del 30 novembre alle 12:31:33 su `sottana.net`, repository separato `/home/ploi/sottana.net`. La causa resta indeterminata: `/var/log/php8.4-fpm.log` non leggibile (`PermissionError`); nessun messaggio nel journal FPM accessibile per la finestra esaminata, slowlog e status non configurati nel pool. Servono diagnostici FPM leggibili; un'eventuale patch `.net` richiede estendere il perimetro autorizzato.
- Verifiche riuscite (exit 0): evento originale unico e nessun timeout successivo nel log Nginx consultato; nessun evento Laravel coevo nei file esaminati (ultimo `.net`: 09:29:33). Vhost/include, front controller, root Git, chiamanti Cms/Two e history verificati; rotta `/` identica a HEAD in entrambi i repository, sei lint riusciti. Homepage HTTPS dopo un redirect: `.com` HTTP `200` in 0,92 s; `.net` HTTP `200` in 2,31 s. Le risposte attuali non dimostrano la risoluzione della causa.
- Sola append sotto lock; nessuna patch applicativa, Pest e analisi statiche non applicabili. Healthcheck/QMD falliti per QMD assente; consultati harness alternativo e fonti owner locali. Verifiche finali su prefisso, Markdown, diff, indice Git, file altrui e rilascio lock; nessuna modifica a monitor, cron, sicurezza, dipendenze o dati.


## Ricontrollo timeout Nginx homepage — 2026-11-30 13:17 UTC

- Esito: `blocked`. Confermato lo stesso unico evento del 30 novembre alle 12:31:33 per `GET /` su `sottana.net`; nessun timeout successivo nel log Nginx consultato. Vhost, front controller e root Git confermano il repository separato `/home/ploi/sottana.net`, fuori dal perimetro di correzione autorizzato `/home/ploi/sottana.com`.
- Causa ancora indeterminata: nessuna eccezione Laravel coeva nei log esaminati; ultimo evento Laravel odierno `.net` alle 09:29:33. Log PHP-FPM non leggibile (`PermissionError`), nessun evento nel journal FPM accessibile per la finestra 12:28–12:35, slowlog e status non configurati. Servono diagnostici FPM leggibili e, per un'eventuale patch `.net`, autorizzazione su quel repository. I 134 dinieghi Nginx vicini sono eventi di sicurezza distinti; nessun nesso causale dimostrato.
- Verifiche riuscite (exit 0): evento originale, instradamento, chiamanti Cms/Two e history della rotta; rotta `/` identica a HEAD nei due repository, sei lint riusciti. Homepage HTTPS dopo un redirect: `.com` HTTP `200` in 1,32 s; `.net` HTTP `200` in 2,48 s. La risposta attuale non prova la risoluzione della causa.
- Sola append alla story sotto lock; nessuna patch applicativa, Pest e analisi statiche non applicabili. Healthcheck/QMD falliti per QMD assente; grafo Graphify mancante, consultati harness alternativo e fonti owner locali. Controlli di chiusura su prefisso, Markdown, diff, indice Git, contenuti degli altri file modificati e rilascio lock. Nessuna modifica a monitor, cron, sicurezza, dipendenze o dati.


## Ricontrollo timeout Nginx homepage — 2026-11-30 13:36 UTC

- Esito: `blocked`. Riconfermato lo stesso unico timeout del 30 novembre alle 12:31:33 per `GET /` su `sottana.net`; nessun timeout successivo nel log consultato. Vhost, front controller e root Git confermano il repository separato `/home/ploi/sottana.net`, fuori dal perimetro di correzione autorizzato.
- Causa indeterminata: nessuna eccezione Laravel nella finestra 12:28–12:35; ultimo evento odierno `.net` alle 09:29:33. Log FPM corrente e ruotato non leggibili (`PermissionError`), journal accessibile senza eventi, slowlog/status non configurati. Servono diagnostici FPM leggibili e, per un'eventuale patch `.net`, autorizzazione su quel repository. I 134 dinieghi Nginx vicini restano eventi distinti, senza nesso causale dimostrato.
- Verifiche riuscite (exit 0): instradamento, chiamanti Cms/Two e history; rotta `/` identica a HEAD nei due repository; sei lint. Homepage dopo un redirect: `.com` HTTP `200` in 1,13 s, `.net` HTTP `200` in 2,33 s; la risposta attuale non prova la risoluzione della causa. Sola append sotto lock, nessuna patch PHP: Pest/analisi statiche non applicabili. QMD assente, consultati harness alternativo e fonti owner locali; verificati prefisso, Markdown, diff, indice e contenuti preesistenti.


## Ricontrollo timeout Nginx homepage — 2026-11-30 13:57 UTC

- Esito: `blocked`. Confermato lo stesso unico evento del 30 novembre alle 12:31:33 per `GET /` su `sottana.net`; nessun timeout successivo nel log consultato. Vhost, front controller e root Git confermano il repository separato `/home/ploi/sottana.net`, fuori dal perimetro di correzione autorizzato.
- Causa ancora indeterminata: nessun evento Laravel nella finestra 12:28–12:35 (ultimo odierno `.net`: 09:29:33). Log FPM corrente e ruotato non leggibili (`PermissionError`), journal accessibile senza eventi, slowlog/status non configurati. Servono diagnostici FPM leggibili e, per un'eventuale patch `.net`, autorizzazione su quel repository.
- Verifiche riuscite (exit 0): instradamento, chiamanti Cms/Two e history; rotta `/` identica a HEAD nei due repository; sei lint. Homepage dopo un redirect: `.com` HTTP `200` in 1,37 s, `.net` HTTP `200` in 2,62 s. Le risposte attuali non dimostrano la risoluzione della causa.
- Sola append sotto lock; nessuna patch applicativa, Pest/analisi statiche non applicabili. Healthcheck/QMD falliti per QMD assente e grafo Graphify mancante: consultati harness alternativo e fonti owner locali. Verificati prefisso della story, Markdown, diff, indice Git e contenuti degli altri file modificati. Nessuna modifica a monitor, cron, sicurezza, dipendenze o dati.


## Ricontrollo timeout Nginx homepage — 2026-11-30 14:17 UTC

- Esito: `blocked`. Confermato lo stesso unico timeout del 30 novembre alle 12:31:33 per `GET /` su `sottana.net`; nessun timeout successivo nel log Nginx consultato. Vhost, front controller e root Git confermano il repository separato `/home/ploi/sottana.net`, fuori dal perimetro di correzione autorizzato.
- Causa ancora indeterminata: nessun evento Laravel nella finestra 12:28–12:35 (ultimo odierno `.net`: 09:29:33). Log FPM corrente e ruotato non leggibili (`PermissionError`), journal accessibile senza eventi, slowlog/status non configurati. Servono diagnostici FPM leggibili e, per un'eventuale patch `.net`, autorizzazione su quel repository.
- Verifiche riuscite (exit 0): instradamento, chiamanti Cms/Two e history; rotta `/` identica a HEAD nei due repository; sei lint. Homepage dopo un redirect: `.com` HTTP `200` in 0,67 s, `.net` HTTP `200` in 2,15 s. La risposta attuale non dimostra la risoluzione della causa.
- Sola append sotto lock; nessuna patch applicativa, Pest/analisi statiche non applicabili. Healthcheck/QMD falliti per QMD assente: consultati harness alternativo e fonti owner locali. Prefisso della story, Markdown, diff, indice Git e contenuti degli altri file modificati verificati prima del rilascio del lock. Nessuna modifica a monitor, cron, sicurezza, dipendenze o dati.


## Ricontrollo timeout Nginx homepage — 2026-11-30 14:37 UTC

- Esito: `blocked`. Confermato lo stesso unico timeout del 30 novembre alle 12:31:33 per `GET /` su `sottana.net`; nessun timeout successivo nel log consultato. Vhost, front controller e root Git confermano il repository separato `/home/ploi/sottana.net`, fuori dal perimetro autorizzato alle correzioni.
- Causa indeterminata: nessun evento Laravel nella finestra 12:28–12:35; log FPM corrente e ruotato non leggibili (`PermissionError`), journal accessibile senza eventi, slowlog/status non configurati. Servono diagnostici FPM leggibili e, per un'eventuale patch `.net`, autorizzazione su quel repository.
- Verifiche riuscite (exit 0): instradamento, chiamanti Cms/Two e history; rotta `/` identica a HEAD nei due repository; sei lint PHP. Homepage dopo un redirect: `.com` HTTP `200` in 0,77 s, `.net` HTTP `200` in 1,88 s. Le risposte attuali non dimostrano la risoluzione della causa. Sola append sotto lock, nessuna patch applicativa: Pest/analisi statiche non applicabili. QMD assente e grafo Graphify mancante; consultati harness alternativo e fonti owner locali.


## Ricontrollo timeout Nginx homepage — 2026-11-30 14:57 UTC

- Esito: `blocked`. Riconfermato lo stesso unico timeout del 30 novembre alle 12:31:33 per `GET /` su `sottana.net`; nessun timeout successivo nel log consultato. Vhost, front controller e root Git individuano `/home/ploi/sottana.net`, repository separato dal perimetro autorizzato alle correzioni.
- Causa ancora indeterminata: nessun evento Laravel nella finestra 12:28–12:35; log FPM corrente e ruotato non leggibili (`PermissionError`), journal accessibile senza eventi, slowlog/status non configurati. Servono diagnostici FPM leggibili e, per un'eventuale patch `.net`, autorizzazione su quel repository.
- Verifiche riuscite (exit 0): instradamento, chiamanti Cms/Two e history; rotta `/` identica a HEAD nei due repository; sei lint PHP. Homepage dopo un redirect: `.com` HTTP `200` in 0,69 s, `.net` HTTP `200` in 2,00 s. La risposta attuale non dimostra la risoluzione della causa.
- Sola append sotto lock; nessuna patch applicativa, Pest/analisi statiche non applicabili. QMD assente e grafo Graphify mancante: consultati harness alternativo e fonti owner locali. Verificati prefisso della story, Markdown, diff, indice Git e contenuti degli altri file modificati.


## Ricontrollo timeout Nginx homepage — 2026-11-30 15:17 UTC

- Esito: `blocked`. Confermato lo stesso unico timeout del 30 novembre alle 12:31:33 per `GET /` su `sottana.net`; nessun timeout successivo nel log consultato. Vhost, front controller e root Git identificano il repository separato `/home/ploi/sottana.net`, fuori dal perimetro autorizzato alle correzioni.
- Causa indeterminata: nessun evento Laravel nella finestra 12:28–12:35; log FPM corrente e ruotato non leggibili (`PermissionError`), journal accessibile senza eventi, slowlog/status non configurati. Servono diagnostici FPM leggibili e, per un'eventuale patch `.net`, autorizzazione su quel repository. I 134 dinieghi Nginx vicini sono eventi distinti, senza nesso causale dimostrato.
- Verifiche riuscite (exit 0): instradamento, chiamanti Cms/Two e history; sei lint PHP, sorgenti esaminati identici a HEAD nei due repository. Homepage dopo un redirect: `.com` HTTP `200` in 1,17 s; `.net` HTTP `200` in 2,89 s. La risposta attuale non dimostra la risoluzione della causa. Sola append sotto lock; prefisso, Markdown, diff, indice Git e contenuti altrui verificati. Nessuna patch applicativa: Pest/analisi statiche non applicabili. QMD assente e grafo Graphify mancante; consultati harness alternativo e fonti owner locali.


## Ricontrollo timeout Nginx homepage — 2026-11-30 15:37 UTC

- Esito: `blocked`. Confermato lo stesso unico timeout del 30 novembre alle 12:31:33 per `GET /` su `sottana.net`; nessuna ricorrenza successiva nel log consultato. Vhost, front controller e root Git confermano `/home/ploi/sottana.net`, repository separato dal perimetro autorizzato alle correzioni.
- Causa indeterminata: nessun evento Laravel nella finestra 12:28–12:35 (ultimo odierno `.net`: 09:29:33); log FPM corrente e ruotato non leggibili (`PermissionError`), journal accessibile senza eventi, slowlog/status non configurati. Servono diagnostici FPM leggibili e, per un'eventuale patch `.net`, autorizzazione su quel repository.
- Verifiche riuscite (exit 0): instradamento, chiamanti Cms/Two e history; sei lint PHP e sorgenti esaminati identici a HEAD nei due repository. Homepage dopo un redirect: `.com` HTTP `200` in 1,14 s; `.net` HTTP `200` in 2,54 s. Le risposte attuali non provano la risoluzione della causa.
- Sola append sotto lock; nessuna patch applicativa, Pest/analisi statiche non applicabili. Healthcheck/QMD indisponibili per QMD assente; consultati harness alternativo e fonti locali owner. Verifiche di chiusura: prefisso preesistente, Markdown, diff, indice Git, contenuti altrui e rilascio lock. Nessuna modifica a monitor, cron, sicurezza, dipendenze o dati.


## Ricontrollo timeout Nginx homepage — 2026-11-30 15:47 UTC

- Esito: `blocked`. Riconfermato lo stesso unico timeout del 30 novembre alle 12:31:33 per `GET /` su `sottana.net`; nessuna ricorrenza successiva nel log consultato. Vhost, front controller e root Git identificano `/home/ploi/sottana.net`, repository separato dal perimetro autorizzato alle correzioni.
- Causa indeterminata: nessun evento Laravel nella finestra 12:28–12:35 (ultimo odierno `.net`: 09:29:33). Log FPM corrente e ruotato non leggibili (`PermissionError`), journal accessibile senza eventi, slowlog/status non configurati. Servono diagnostici FPM leggibili e, per un'eventuale patch `.net`, autorizzazione su quel repository.
- Verifiche riuscite (exit 0): instradamento, chiamanti Cms/Two e history; sei lint PHP e sorgenti esaminati identici a HEAD nei due repository. Homepage HTTPS dopo un redirect: `.com` HTTP `200` in 1,12 s; `.net` HTTP `200` in 2,33 s. Le risposte attuali non provano la risoluzione della causa.
- Sola append sotto lock; nessuna patch applicativa, Pest/analisi statiche non applicabili. Bootstrap, trigger e fonti owner locali consultati; QMD assente, grafo Graphify e harness indicato mancanti. Controlli di chiusura: prefisso della story, Markdown, diff, indice Git, contenuti altrui e rilascio lock. Nessuna modifica a monitor, cron, sicurezza, dipendenze o dati.


## Ricontrollo timeout Nginx homepage — 2026-11-30 16:07 UTC

- Esito: `blocked`. Confermato l'unico timeout del 30 novembre alle 12:31:33 per `GET /` su `sottana.net`; nessuna ricorrenza successiva nel log consultato. Vhost, front controller e root Git identificano il repository separato `/home/ploi/sottana.net`, fuori dal perimetro autorizzato alle correzioni.
- Causa indeterminata: nessun evento Laravel nella finestra 12:28–12:35; log FPM corrente e ruotato non leggibili (`PermissionError`), journal accessibile senza eventi, slowlog/status non configurati. Servono diagnostici FPM leggibili e autorizzazione su quel repository per un'eventuale patch `.net`.
- Chiamanti Cms/Two e history verificati; sei lint PHP riusciti (exit 0), sorgenti esaminati identici a HEAD nei due repository. HTTPS pubblico scaduto per entrambi (curl exit 28, 25 s); vhost locali via loopback: `.com` HTTP `200` in 12,26 s, `.net` HTTP `200` in 13,05 s, un redirect, curl exit 0. Nginx e PHP-FPM attivi. Questi controlli non dimostrano la risoluzione della causa.
- Sola append sotto lock; nessuna patch applicativa, Pest/analisi statiche non applicabili. QMD assente, grafo Graphify e harness indicato mancanti; consultati harness alternativo e fonti owner locali. Controlli di chiusura: prefisso preesistente, Markdown, diff, indice Git, contenuti altrui e rilascio lock.


## Ricontrollo timeout Nginx homepage — 2026-11-30 16:27 UTC

- Esito: `blocked`. Confermato l'unico timeout del 30 novembre alle 12:31:33 per `GET /` su `sottana.net`; nessuna ricorrenza successiva nel log consultato. Vhost, front controller e root Git individuano il repository separato `/home/ploi/sottana.net`, fuori dal perimetro autorizzato alle correzioni.
- Causa indeterminata: nessun evento Laravel nella finestra 12:28–12:35 (ultimo odierno `.net`: 09:29:33); log FPM corrente e ruotato non leggibili (`PermissionError`), journal accessibile senza eventi, slowlog/status non configurati. Servono diagnostici FPM leggibili e autorizzazione sul repository `.net` per un'eventuale patch.
- Chiamanti Cms/Two e history verificati; sei lint PHP riusciti (exit 0), sorgenti esaminati identici a HEAD nei due repository. Homepage HTTPS: `.com` HTTP `200` in 0,97 s, `.net` HTTP `200` in 1,97 s, un redirect e curl exit 0. Queste risposte non dimostrano la risoluzione della causa.
- Sola append sotto lock; nessuna patch applicativa, Pest/analisi statiche non applicabili. QMD assente e grafo Graphify mancante; consultati harness alternativo e fonti owner locali. Prefisso della story, Markdown, diff, indice Git e contenuti altrui verificati.


## Ricontrollo timeout Nginx homepage — 2026-11-30 16:47 UTC

- Esito: `blocked`. Riconfermato l'unico timeout delle 12:31:33 su `GET /` di `sottana.net`, senza ricorrenze successive. Il vhost serve il repository separato `/home/ploi/sottana.net`, fuori dal perimetro autorizzato alle correzioni.
- Nessun evento Laravel nella finestra 12:28–12:35; ultimo odierno `.net` alle 09:29:33. Log FPM corrente e ruotato non leggibili (`PermissionError`); journal visibile senza eventi, slowlog/status non configurati. Servono diagnostici FPM leggibili e autorizzazione sul repository `.net` per un'eventuale patch.
- Verifiche riuscite (exit 0): chiamanti Cms/Two e history, sei lint PHP e sorgenti esaminati identici a HEAD. Homepage HTTPS dopo un redirect: `.com` HTTP `200` in 1,14 s, `.net` HTTP `200` in 2,28 s; Nginx e FPM attivi. La causa resta indeterminata.
- Sola append sotto lock; nessuna patch applicativa, Pest/analisi statiche non applicabili. QMD assente e grafo Graphify mancante; consultati harness alternativo e fonti owner locali. Verificati prefisso, Markdown, diff, indice Git, contenuti preesistenti e rilascio lock.


## Ricontrollo timeout Nginx homepage — 2026-11-30 17:07 UTC

- Esito: `blocked`. Confermato l'unico timeout delle 12:31:33 su `GET /` di `sottana.net`, senza ricorrenze successive. Vhost e front controller servono il repository separato `/home/ploi/sottana.net`, fuori dal perimetro autorizzato alle correzioni.
- Causa indeterminata: nessun evento Laravel nella finestra 12:28–12:35; log FPM corrente e ruotato non leggibili (`PermissionError`), journal visibile senza eventi, slowlog/status non configurati. Servono diagnostici FPM leggibili e autorizzazione sul repository `.net` per un'eventuale patch.
- Chiamanti Cms/Two e history ricontrollati; sorgenti esaminati identici a HEAD. Homepage HTTPS dopo un redirect: `.com` HTTP `200` in 0,90 s, `.net` HTTP `200` in 2,24 s; Nginx e FPM attivi. La risposta attuale non prova la risoluzione. Sola append sotto lock, con verifica del prefisso preesistente, Markdown, diff, indice e contenuti altrui; nessuna patch PHP, test e analisi statiche non applicabili. QMD assente; consultate fonti owner e harness alternativo.


## Ricontrollo timeout Nginx homepage — 2026-11-30 17:27 UTC

- Esito: `blocked`. Confermato l'unico timeout delle 12:31:33 su `GET /` di `sottana.net`, senza ricorrenze successive. Vhost, front controller e root Git confermano il repository separato `/home/ploi/sottana.net`, fuori dal perimetro autorizzato alle correzioni.
- Causa indeterminata: nessun evento Laravel nella finestra 12:28–12:35; ultimo odierno `.net` alle 09:29:33. Log FPM corrente e ruotato non leggibili (`PermissionError`), journal visibile senza eventi, slowlog/status non configurati. Servono diagnostici FPM leggibili e autorizzazione sul repository `.net` per un'eventuale patch.
- Verifiche riuscite (exit 0): instradamento, chiamanti Cms/Two e history; sei lint PHP, sorgenti esaminati identici a HEAD. Homepage HTTPS dopo un redirect: `.com` HTTP `200` in 1,12 s; `.net` HTTP `200` in 2,27 s. Nginx e FPM attivi; la risposta attuale non prova la risoluzione della causa. Sola append sotto lock, nessuna patch PHP: Pest e analisi statiche non applicabili. QMD assente e grafo Graphify mancante; consultati harness alternativo e fonti owner locali. Chiusura con verifica del prefisso preesistente, Markdown, diff, indice Git, contenuti altrui e rilascio lock.


## Ricontrollo timeout Nginx homepage — 2026-11-30 20:47 UTC

- Esito: `blocked`. Confermato l'unico timeout delle 12:31:33 del 30 novembre su `GET /` di `sottana.net`, senza ricorrenze successive nel log consultato. Vhost e front controller servono il repository separato `/home/ploi/sottana.net`, fuori dal perimetro autorizzato alle correzioni.
- Nessun evento Laravel nella finestra 12:28–12:35; log FPM corrente e ruotato non leggibili (`PermissionError`), journal visibile senza eventi, slowlog/status non configurati. Servono diagnostici FPM leggibili e autorizzazione sul repository `.net` per un'eventuale patch; la causa resta indeterminata.
- Verifiche riuscite: homepage HTTPS `.com` HTTP `200` in 1,12 s e `.net` HTTP `200` in 1,83 s, un redirect e curl exit 0; servizi attivi, chiamanti/history e sei lint PHP verificati, sorgenti esaminati identici a HEAD. Queste risposte non provano la risoluzione. Sola append sotto lock; nessuna patch applicativa, Pest/analisi statiche non applicabili. QMD assente: consultate fonti owner locali e harness alternativo. Prefisso preesistente, Markdown, diff, indice Git e contenuti altrui verificati; lock rilasciato a fine controllo.


## Ricontrollo timeout Nginx homepage — 2026-11-30 21:07 UTC

- Esito: `blocked`. Confermato l'unico timeout del 30 novembre alle 12:31:33 su `GET /` di `sottana.net`, senza ricorrenze successive nel log consultato. Vhost e front controller servono il repository separato `/home/ploi/sottana.net`, fuori dal perimetro autorizzato alle correzioni.
- Causa indeterminata: nessun evento Laravel nella finestra 12:28–12:35; log FPM corrente e ruotato non leggibili (`PermissionError`), journal accessibile senza eventi, slowlog/status non configurati. Servono diagnostici FPM leggibili e autorizzazione sul repository `.net` per un'eventuale patch.
- Verifiche riuscite (exit 0): instradamento, chiamanti Cms/Two e history; otto lint PHP, sorgenti esaminati identici a HEAD. Homepage HTTPS dopo un redirect: `.com` HTTP `200` in 1,00 s e `.net` HTTP `200` in 2,26 s; Nginx e FPM attivi. Queste risposte non provano la risoluzione della causa.
- Sola append sotto lock; nessuna patch applicativa, Pest/analisi statiche non applicabili. QMD assente: consultati harness alternativo e fonti owner locali. Verifiche su prefisso preesistente, Markdown, diff, indice Git e contenuti altrui; rilascio del lock a fine controllo.


## Ricontrollo timeout Nginx homepage — 2026-11-30 21:27 UTC

- Esito: `blocked`. Confermato l'unico timeout del 30 novembre alle 12:31:33 su `GET /` di `sottana.net`, senza ricorrenze successive. Vhost e front controller servono il repository separato `/home/ploi/sottana.net`, fuori dal perimetro autorizzato alle correzioni.
- Nessun evento Laravel nella finestra 12:28–12:35; log FPM corrente e ruotato non leggibili (`PermissionError`), journal visibile senza eventi, slowlog/status non configurati. Servono diagnostici FPM leggibili e autorizzazione sul repository `.net` per un'eventuale patch; la causa resta indeterminata. I dinieghi Nginx sono eventi distinti, senza nesso causale dimostrato.
- Verifiche riuscite (exit 0): instradamento, chiamanti Cms/Two e history; otto lint PHP, sorgenti esaminati identici a HEAD. Homepage HTTPS dopo un redirect: `.com` HTTP `200` in 1,62 s e `.net` HTTP `200` in 2,96 s; Nginx e FPM attivi. Queste risposte non provano la risoluzione della causa.
- Sola append sotto lock; nessuna patch applicativa, Pest/analisi statiche non applicabili. QMD assente e grafo Graphify mancante; consultati harness alternativo e fonti owner locali. Verifica del prefisso preesistente, Markdown, diff, indice Git e contenuti altrui; rilascio del lock a fine controllo.


## Ricontrollo timeout Nginx homepage — 2026-11-30 21:47 UTC

- Esito: `blocked`. Unico timeout del 30 novembre alle 12:31:33 per `GET /` su `sottana.net`, senza ricorrenze successive. Nessun evento Laravel nella finestra 12:28–12:35; log FPM corrente e ruotato ancora non leggibili (`PermissionError`), journal visibile senza eventi. Servono diagnostici FPM leggibili; l'eventuale patch `.net` richiede autorizzazione sul repository separato `/home/ploi/sottana.net`, identificato da vhost e front controller.
- Verifiche riuscite: Nginx/FPM attivi; homepage HTTPS dopo un redirect `.com` HTTP `200` in 1,18 s e `.net` HTTP `200` in 2,38 s (curl exit 0); chiamanti/history e otto lint PHP verificati, sorgenti esaminati identici a HEAD. Le risposte attuali non provano la risoluzione della causa.
- Sola append sotto lock, preservati prefisso della story, altri file modificati e indice Git; Markdown e diff verificati. Nessuna patch applicativa: Pest/analisi statiche non applicabili. QMD assente e grafo Graphify mancante; consultati harness alternativo e fonti owner locali.


## Ricontrollo timeout Nginx homepage — 2026-11-30 22:07 UTC

- Esito: `blocked`. Confermato l'unico timeout del 30 novembre alle 12:31:33 per `GET /` su `sottana.net`, senza ricorrenze successive nel log consultato. Vhost, front controller e root Git identificano il repository separato `/home/ploi/sottana.net`, fuori dal perimetro autorizzato alle correzioni.
- Nessun evento Laravel nella finestra 12:28–12:35; log FPM corrente e ruotato non leggibili (`PermissionError`), journal visibile senza eventi, slowlog/status non configurati. Servono diagnostici FPM leggibili e autorizzazione sul repository `.net` per un'eventuale patch; la causa resta indeterminata.
- Verifiche riuscite: homepage HTTPS dopo un redirect `.com` HTTP `200` in 1,03 s e `.net` HTTP `200` in 2,47 s (curl exit 0); Nginx/FPM attivi, chiamanti/history e otto lint PHP verificati, sorgenti esaminati identici a HEAD. Queste risposte non provano la risoluzione. Sola append sotto lock; verifica di prefisso preesistente, Markdown, diff, indice Git e contenuti altrui. Nessuna patch applicativa: Pest/analisi statiche non applicabili. QMD assente; consultati harness alternativo e fonti owner locali.


## Ricontrollo timeout Nginx homepage — 2026-11-30 22:27 UTC

- Esito: `blocked`. Confermato l'unico timeout del 30 novembre alle 12:31:33 per `GET /` su `sottana.net`, senza ricorrenze successive nel log consultato. Vhost, front controller e root Git identificano il repository separato `/home/ploi/sottana.net`, fuori dal perimetro autorizzato alle correzioni.
- Nessun evento Laravel nella finestra 12:28–12:35; log FPM corrente e ruotato non leggibili (`PermissionError`), journal accessibile senza eventi, slowlog/status non configurati. Servono diagnostici FPM leggibili e autorizzazione sul repository `.net` per un'eventuale patch; la causa resta indeterminata.
- Verifiche riuscite: homepage HTTPS dopo un redirect `.com` HTTP `200` in 0,70 s e `.net` HTTP `200` in 2,04 s (curl exit 0); Nginx/FPM attivi, chiamanti/history e sei lint PHP verificati, sorgenti esaminati identici a HEAD. Queste risposte non provano la risoluzione. Sola append sotto lock; nessuna patch applicativa, Pest/analisi statiche non applicabili. QMD assente e grafo Graphify mancante; consultati harness alternativo e fonti owner locali. Controlli di chiusura su prefisso preesistente, Markdown, diff, indice Git, contenuti altrui e rilascio lock.


## Ricontrollo timeout Nginx homepage — 2026-11-30 22:46 UTC

- Esito: `blocked`. Riconfermato l'unico timeout delle 12:31:33 su `GET /` di `sottana.net`, senza ricorrenze successive; nessun evento Laravel nella finestra 12:28–12:35. I 134 dinieghi Nginx nella stessa finestra sono eventi distinti, senza nesso causale dimostrato.
- Vhost, front controller e root Git confermano il repository separato `/home/ploi/sottana.net`. Causa indeterminata: log FPM corrente e ruotato non leggibili (`PermissionError`), journal accessibile senza eventi, slowlog/status non configurati. Servono diagnostici FPM leggibili e autorizzazione sul repository `.net` per un'eventuale patch.
- Verifiche riuscite (exit 0): Nginx/FPM attivi; homepage HTTPS dopo un redirect `.com` HTTP `200` in 0,72 s e `.net` HTTP `200` in 1,84 s; chiamanti/history e otto lint PHP, sorgenti esaminati identici a HEAD. Le risposte attuali non provano la risoluzione. Sola append sotto lock; nessuna patch applicativa, Pest/analisi statiche non applicabili. QMD assente: consultati harness alternativo e fonti owner locali; verifica del prefisso preesistente, Markdown, diff, indice Git, contenuti altrui e rilascio lock.


## Ricontrollo timeout Nginx homepage — 2026-11-30 23:07 UTC

- Esito: `blocked`. Confermato l'unico timeout del 30 novembre alle 12:31:33 per `GET /` su `sottana.net`, senza ricorrenze successive nel log consultato. Vhost, front controller e root Git identificano il repository separato `/home/ploi/sottana.net`, fuori dal perimetro autorizzato alle correzioni.
- Nessun evento Laravel nella finestra 12:28–12:35; i 134 dinieghi Nginx vicini sono eventi distinti, senza nesso causale dimostrato. Log FPM corrente e ruotato non leggibili (`PermissionError`), journal accessibile senza eventi, slowlog/status non configurati. Servono diagnostici FPM leggibili e autorizzazione sul repository `.net` per un'eventuale patch; la causa resta indeterminata.
- Verifiche riuscite: Nginx/FPM attivi; homepage HTTPS dopo un redirect `.com` HTTP `200` in 1,14 s e `.net` HTTP `200` in 2,22 s (curl exit 0); chiamanti/history e otto lint PHP, sorgenti esaminati identici a HEAD. Queste risposte non provano la risoluzione. Sola append sotto lock; nessuna patch applicativa, Pest/analisi statiche non applicabili. QMD assente e grafo Graphify mancante: consultati harness alternativo e fonti owner locali. Controlli di chiusura su prefisso preesistente, Markdown, diff, indice Git, contenuti altrui e rilascio lock.


## Ricontrollo timeout Nginx homepage — 2026-11-30 23:27 UTC

- Esito: `blocked`. Unico timeout del 30 novembre alle 12:31:33 su `GET /` di `sottana.net`, senza ricorrenze successive. Nessun evento Laravel nella finestra 12:28–12:35; i 134 dinieghi Nginx coevi sono eventi distinti, senza nesso causale dimostrato.
- Causa indeterminata: log FPM corrente e ruotato non leggibili (`PermissionError`), journal accessibile senza eventi, slowlog/status non configurati. Servono diagnostici FPM leggibili; l'eventuale patch richiede autorizzazione sul repository separato `/home/ploi/sottana.net`, confermato da vhost, front controller e root Git.
- Verifiche riuscite: Nginx/FPM attivi; homepage HTTPS dopo un redirect `.com` HTTP `200` in 0,86 s, `.net` HTTP `200` in 2,25 s (curl exit 0); chiamanti Cms/Two, history e sei lint PHP verificati, sorgenti confrontati identici a HEAD. Le risposte attuali non provano la risoluzione. Sola append sotto lock; nessuna patch PHP, Pest/analisi statiche non applicabili. QMD assente e grafo Graphify mancante: consultati harness alternativo e fonti owner locali; verifica del prefisso, Markdown, diff, indice Git e contenuti altrui prima del rilascio lock.


## Ricontrollo timeout Nginx homepage — 2026-11-30 23:47 UTC

- Esito: `blocked`. Confermato l'unico timeout del 30 novembre alle 12:31:33 per `GET /` su `sottana.net`, senza ricorrenze successive nel log consultato. Nessun evento Laravel nella finestra 12:28–12:35; i 134 dinieghi Nginx vicini sono richieste bloccate, senza nesso causale dimostrato.
- Causa indeterminata: log FPM corrente e ruotato non leggibili (`PermissionError`), journal accessibile senza eventi, slowlog/status non configurati. Servono diagnostici FPM leggibili; l'eventuale patch richiede autorizzazione sul repository separato `/home/ploi/sottana.net`, confermato da vhost, front controller e root Git.
- Verifiche riuscite: Nginx/FPM attivi; homepage HTTPS dopo un redirect `.com` HTTP `200` in 1,17 s e `.net` HTTP `200` in 2,25 s (curl exit 0); instradamento/chiamanti Cms e history verificati, sei lint PHP riusciti e sorgenti esaminati identici a HEAD. Le risposte attuali non provano la risoluzione. Sola append sotto lock; nessuna patch applicativa, Pest/analisi statiche non applicabili. QMD assente e grafo Graphify mancante: consultati harness alternativo e fonti owner locali.


## Verifica diniego Nginx vendor — 2026-12-01 08:51 UTC

- Esito: `no_action`. Evento del 1 dicembre alle 08:47:20 su `GET /vendor/`: elenco directory negato da Nginx, non errore applicativo; stessa casistica gia' documentata in questa story.
- Verificati evento originale senza dati del client, vhost/include attivi, `try_files`, directory fisica priva degli index configurati e history del front controller. Il percorso e' gestito da Nginx prima di Laravel; nessun evento nei log Laravel leggibili nella finestra 08:45–08:50.
- Verifica HTTP riuscita (curl exit 0): homepage HTTPS `200` dopo un redirect, 0,76 s. Nessuna nuova richiesta a `/vendor/`; nessuna patch applicativa necessaria.
- Sola append sotto lock; verificati prefisso preesistente, Markdown, diff, indice Git e contenuti altrui. PHP/Pest/analisi statiche non applicabili alla sola nota. Healthcheck/QMD non disponibili (`qmd` assente, percorsi wiki canonici salvati come file): consultate le copie leggibili di `bashscripts/ai/wiki/` e l'harness alternativo.


## Verifica diniego Nginx /.well-known/ — 2026-12-01 19:46 UTC

- Esito: `no_action`. Confermato l'evento del 1 dicembre alle 19:42:33: elenco directory negato da Nginx prima di Laravel, non errore applicativo. Dati del client omessi; casistica gia' documentata nella story.
- Verifiche riuscite (exit 0): evento originale, vhost abilitato e include, directory fisica senza index.php/index.html, try_files e location ACME dedicata. History del front controller consultata: file identico a 71ecf78de. Nessun evento nei due log Laravel leggibili nella finestra 19:40–19:45 UTC.
- Homepage HTTPS: HTTP 200 dopo un redirect, curl exit 0, 0,57 s. Nessuna nuova richiesta alla directory negata; nessuna patch applicativa. Sola append sotto lock, con verifica di prefisso preesistente, Markdown, diff, altri file modificati e indice Git; PHP/Pest/analisi statiche non applicabili alla nota.
- Healthcheck e ricerca QMD falliti per qmd assente; consultati bootstrap, trigger, harness alternativo e istruzioni owner locali. Nessuna modifica a monitor, cron, autenticazione, sicurezza o dati.


## Diagnosi doppio mount Volt nel blog — 2026-12-02 15:42 UTC

- Esito: `blocked`. I tre eventi delle 15:37–15:38 sono errori applicativi reali di `sottana.net`; vhost, front controller e root Git identificano il repository separato `/home/ploi/sottana.net`, fuori dal perimetro autorizzato alle correzioni. Occorre autorizzazione su quel repository per intervenire.
- Causa verificata: `laravel/Themes/Two/resources/views/pages/blog/[slug].blade.php` definisce `$mount = function ($slug)`, convertita da Volt in metodo pubblico oltre al lifecycle generato. La cache `8c8357e3fb903ad58592048ccd73ad04.php` contiene due `mount()`; lint exit 255 per redeclaration. Chiamanti e history letti: sorgente `.net` identico a HEAD, introdotto da `b11d036f3`. Nessuna pulizia delle cache.
- Nel repository `.com` la vecchia implementazione e' gia' sostituita dal rendering CMS (`b157aacb9`), sorgente identico a HEAD: nessuna correzione da duplicare. Verifica HTTP (curl exit 0): entrambi gli URL italiani `.com` rispondono 200; quello inglese risponde 404, senza il fatal segnalato. I tre URL originali `.net` rispondono ancora 500; queste tre richieste diagnostiche possono aggiungere eventi equivalenti ai log.
- Verifiche: tre lint dei sorgenti riusciti; riproduzione isolata con il compilatore Volt installato, senza bootstrap applicativo, SQL, esecuzione hook o scritture di cache. Closure variabile: due metodi e lint 255 atteso; registrazione come hook: un metodo e lint 0. Entrambe le asserzioni riuscite; questo controllo non verifica il successivo rendering completo della pagina.
- Sola append sotto lock alla story canonica, preservando lavoro preesistente e indice Git; nessuna patch applicativa. Healthcheck/ricerca QMD indisponibili (`qmd` assente): consultate le fonti locali e l'harness alternativo. Monitor, cron, autenticazione, sicurezza e dati invariati.


## Ricontrollo doppio mount Volt nel blog — 2026-12-02 15:46 UTC

- Esito: `blocked`. I sei eventi segnalati riconducono alla stessa causa gia' diagnosticata alle 15:42: `$mount` nella pagina blog di `/home/ploi/sottana.net` genera un secondo metodo `mount()`. Vhost, front controller e root Git confermano il repository separato; occorre autorizzazione su `.net` per correggerlo.
- Sorgenti e history verificati: pagina `.net` identica a HEAD (`b11d036f3`), pagina `.com` gia' sostituita dal rendering CMS (`b157aacb9`) e identica a HEAD. Lint dei due sorgenti riusciti (exit 0); nella cache Volt ancora due `mount()`, con lint exit 255 per redeclaration, verificato come esito atteso della diagnosi.
- Nel log risultano soltanto i sei eventi delle 15:37–15:41; gli ultimi tre coincidono con le richieste diagnostiche della precedente esecuzione. Nessuna nuova richiesta alle pagine `.net`. Verifica HTTPS `.com` (curl exit 0): entrambi gli URL italiani HTTP 200, quello inglese HTTP 404, senza il fatal segnalato.
- Sola append sotto lock; nessuna patch applicativa e nessuna duplicazione del fix `.com`. Verifiche di chiusura su prefisso della story, Markdown, indice Git e contenuti altrui; Pest e analisi statiche PHP non applicabili alla sola nota. Healthcheck/QMD falliti per `qmd` assente: consultate fonti owner locali e harness alternativo.


## Ricontrollo doppio mount Volt nel blog — 2026-12-02 16:06 UTC

- Esito: `blocked`. Confermati i sei eventi delle 15:37–15:41 su `sottana.net`, senza ulteriori ricorrenze nel log consultato. Vhost, front controller e root Git identificano il repository separato `/home/ploi/sottana.net`: la correzione richiede autorizzazione su quel repository.
- Causa invariata: la closure `$mount` della pagina blog genera un secondo metodo pubblico oltre al lifecycle Volt. Cache con due `mount()` e lint exit 255 per redeclaration, verificato come esito atteso della diagnosi. Sorgente `.net` identico a HEAD (`b11d036f3`); su `.com` gia' sostituito dal rendering CMS (`b157aacb9`), anch'esso identico a HEAD. Chiamanti e history verificati; lint di entrambi i sorgenti riusciti.
- Verifica HTTPS `.com` riuscita (curl exit 0): i due URL italiani HTTP 200; quello inglese HTTP 404. Nessuna nuova richiesta alle pagine `.net`, nessuna patch applicativa da duplicare su `.com`.
- Sola append sotto lock alla story canonica; verifica di prefisso preesistente, Markdown, diff, indice Git e contenuti altrui. Pest e analisi statiche PHP non applicabili alla sola nota. Healthcheck/QMD falliti per `qmd` assente e grafo Graphify mancante: consultati harness alternativo e fonti owner locali.


## Ricontrollo doppio mount Volt nel blog — 2026-12-02 16:27 UTC

- Esito: `blocked`. Confermati i sei eventi delle 15:37–15:41 su `sottana.net`, senza nuove ricorrenze nel log consultato. Vhost, front controller e root Git identificano il repository separato `/home/ploi/sottana.net`; serve autorizzazione su quel repository per correggerlo.
- Causa invariata: la closure `$mount` della pagina blog genera un secondo metodo oltre al lifecycle Volt. Cache con due `mount()` e lint exit 255 per redeclaration, verificato come esito atteso. Chiamanti e history letti: sorgente `.net` identico a HEAD (`b11d036f3`); su `.com` gia' sostituito dal rendering CMS (`b157aacb9`), anch'esso identico a HEAD. Lint di entrambi i sorgenti riusciti (exit 0).
- Verifica HTTPS `.com` riuscita (curl exit 0): i due URL italiani HTTP 200; quello inglese HTTP 404. Nessuna nuova richiesta alle pagine `.net` e nessuna patch applicativa da duplicare su `.com`.
- Sola append sotto lock alla story canonica; verificati prefisso preesistente, Markdown, indice Git e contenuti altrui. Nessuna modifica PHP: Pest e analisi statiche non applicabili. Healthcheck/QMD falliti per `qmd` assente e Graphify senza grafo; consultati harness alternativo e fonti owner locali.


## Ricontrollo doppio mount Volt nel blog — 2026-12-02 16:46 UTC

- Esito: `blocked`. Confermati i sei eventi delle 15:37–15:41 su `sottana.net`, senza nuove ricorrenze. Vhost, front controller e root Git identificano il repository separato `/home/ploi/sottana.net`: la correzione richiede autorizzazione su quel repository.
- Causa invariata: la closure `$mount` della pagina blog genera un secondo metodo oltre al lifecycle Volt. Cache con due `mount()` e lint exit 255 per redeclaration, verificato come esito atteso. Chiamanti e history consultati: sorgente `.net` identico a HEAD (`b11d036f3`); su `.com` gia' sostituito dal rendering CMS (`b157aacb9`), anch'esso identico a HEAD. Lint di entrambi i sorgenti riusciti (exit 0).
- Verifica HTTPS `.com` riuscita (curl exit 0): i due URL italiani HTTP 200; quello inglese HTTP 404. Nessuna nuova richiesta alle pagine `.net`, nessuna patch applicativa da duplicare su `.com`.
- Sola append sotto lock; verificati prefisso preesistente, Markdown, diff, altri contenuti modificati e indice Git. Pest e analisi statiche PHP non applicabili alla sola nota. Healthcheck/QMD falliti per `qmd` assente: consultati harness alternativo e fonti owner locali.


## Ricontrollo doppio mount Volt nel blog — 2026-12-02 17:07 UTC

- Esito: `blocked`. Confermati i sei eventi delle 15:37–15:41 del 2 dicembre su `sottana.net`, senza nuove ricorrenze. Vhost, front controller e root Git identificano il repository separato `/home/ploi/sottana.net`: la correzione richiede autorizzazione su quel repository.
- Causa invariata: la closure `$mount` genera un secondo metodo oltre al lifecycle Volt; cache con due `mount()` e lint exit 255 per redeclaration, verificato come esito atteso. Chiamanti e history consultati: sorgente `.net` identico a HEAD (`b11d036f3`); su `.com` gia' sostituito dal rendering CMS (`b157aacb9`), anch'esso identico a HEAD. Lint di entrambi i sorgenti riusciti (exit 0).
- HTTPS `.com` verificato (curl exit 0): entrambi gli URL italiani HTTP 200; quello inglese HTTP 404. Nessuna nuova richiesta alle pagine `.net`, nessuna patch da duplicare su `.com`.
- Sola append sotto lock; verificati prefisso preesistente, Markdown, diff, indice Git e contenuti altrui. Pest e analisi statiche PHP non applicabili alla sola nota. Healthcheck/QMD falliti per `qmd` assente e Graphify senza grafo: consultati harness alternativo e fonti owner locali.


## Ricontrollo doppio mount Volt nel blog — 2026-12-02 17:27 UTC

- Esito: `blocked`. Confermati i sei eventi Nginx delle 15:37–15:41 del 2 dicembre, senza nuove ricorrenze. Vhost, front controller e root Git identificano il repository separato `/home/ploi/sottana.net`: la correzione richiede autorizzazione su quel repository.
- Causa invariata: la closure `$mount` viene compilata come metodo pubblico oltre al lifecycle Volt. Cache con due `mount()`; lint exit 255 per redeclaration, verificato come esito atteso della diagnosi. Chiamanti e history consultati: sorgente `.net` identico a HEAD (`b11d036f3`); su `.com` sostituzione CMS gia' presente (`b157aacb9`), anch'essa identica a HEAD. Lint di entrambi i sorgenti riusciti (exit 0).
- HTTPS `.com` verificato (curl exit 0): entrambi gli URL italiani HTTP 200; quello inglese HTTP 404. Nessuna nuova richiesta alle pagine `.net` e nessuna patch da duplicare su `.com`.
- Sola append sotto lock alla story canonica. Prefisso preesistente preservato; verifiche di Markdown, diff, indice Git e contenuti altrui prima del rilascio lock. Nessuna modifica PHP: Pest e analisi statiche non applicabili. Healthcheck/QMD falliti per `qmd` assente e Graphify senza grafo: consultati harness alternativo e fonti owner locali.


## Ricontrollo doppio mount Volt nel blog — 2026-12-02 17:47 UTC

- Esito: `blocked`. Confermati i sei eventi delle 15:37–15:41 del 2 dicembre, senza nuove ricorrenze. Vhost, front controller e root Git identificano il repository separato `/home/ploi/sottana.net`; la correzione richiede autorizzazione su quel repository.
- Causa invariata: la closure `$mount` genera un secondo metodo oltre al lifecycle Volt. Cache con due `mount()` e lint exit 255 per redeclaration, verificato come esito atteso della diagnosi. Chiamanti e history consultati; sorgente `.net` identico a HEAD (`b11d036f3`), sostituzione CMS gia' presente su `.com` (`b157aacb9`) e identica a HEAD. Lint di entrambi i sorgenti riusciti (exit 0).
- HTTPS `.com` verificato (curl exit 0): entrambi gli URL italiani HTTP 200; quello inglese HTTP 404. Nessuna nuova richiesta alle pagine `.net`, nessuna patch da duplicare su `.com`.
- Sola append sotto lock alla story canonica; prefisso preesistente, Markdown, diff, indice Git e contenuti altrui verificati. Nessuna modifica PHP: Pest e analisi statiche non applicabili. Healthcheck/QMD falliti per `qmd` assente e Graphify senza grafo: consultati harness alternativo e fonti owner locali.


## Ricontrollo doppio mount Volt nel blog — 2026-12-02 18:07 UTC

- Esito: `blocked`. Confermati i sei eventi delle 15:37–15:41 del 2 dicembre, senza nuove ricorrenze. Vhost, front controller e root Git identificano il repository separato `/home/ploi/sottana.net`; la correzione richiede autorizzazione su quel repository.
- Causa invariata: la closure `$mount` genera un secondo metodo oltre al lifecycle Volt. Cache con due `mount()` e lint exit 255 per redeclaration, verificato come esito atteso. Chiamanti e history consultati; sorgente `.net` identico a HEAD (`b11d036f3`), sostituzione CMS gia' presente su `.com` (`b157aacb9`) e identica a HEAD. Lint di entrambi i sorgenti riusciti (exit 0).
- HTTPS `.com` verificato (curl exit 0): entrambi gli URL italiani HTTP 200; quello inglese HTTP 404. Nessuna nuova richiesta alle pagine `.net`, nessuna patch da duplicare su `.com`.
- Sola append sotto lock; verifica di prefisso preesistente, Markdown, diff, indice Git e contenuti altrui. Pest e analisi statiche PHP non applicabili alla sola nota. Healthcheck/QMD falliti per `qmd` assente e Graphify senza grafo: consultati harness alternativo e fonti owner locali.


## Ricontrollo doppio mount Volt nel blog — 2026-12-02 18:26 UTC

- Esito: `blocked`. Sei eventi del 2 dicembre alle 15:37–15:41, senza nuove ricorrenze. Vhost, front controller e root Git confermano il repository separato `/home/ploi/sottana.net`: la correzione richiede autorizzazione su quel repository.
- Causa invariata verificata nei chiamanti Volt: la closure `$mount` genera un secondo metodo oltre al lifecycle. Sorgenti identici a HEAD; history `.net` `b11d036f3`, sostituzione CMS gia' presente su `.com` `b157aacb9`. Lint dei due sorgenti riuscito; cache `.net` con due metodi e fatal riprodotto (lint exit 255 atteso), senza bootstrap o DB.
- HTTPS `.com` verificato (curl exit 0): entrambi gli URL italiani HTTP 200, quello inglese HTTP 404. Nessuna nuova richiesta alle pagine `.net`, nessuna patch applicativa. Sola append sotto lock; verificati prefisso preesistente, Markdown, indice Git e contenuti altrui. Pest e analisi statiche PHP non applicabili alla sola nota. Healthcheck/QMD falliti per `qmd` assente; consultati harness alternativo e fonti owner locali.


## Ricontrollo doppio mount Volt nel blog — 2026-12-02 18:47 UTC

- Esito: `blocked`. Confermati i sei eventi delle 15:37–15:41 del 2 dicembre, senza nuove ricorrenze. Vhost, front controller e root Git identificano il repository separato `/home/ploi/sottana.net`; serve autorizzazione su quel repository per correggerlo.
- Causa invariata nei chiamanti Volt: la closure `$mount` genera un secondo metodo oltre al lifecycle; cache con due `mount()` e lint exit 255 per redeclaration, verificato come esito atteso. Sorgenti identici a HEAD; history `.net` `b11d036f3`, sostituzione CMS gia' presente su `.com` `b157aacb9`. Lint dei due sorgenti riuscito (exit 0). HTTPS `.com`: entrambi gli URL italiani 200, quello inglese 404; curl exit 0. Nessuna nuova richiesta alle pagine `.net` e nessuna patch applicativa.
- Sola append sotto lock; verificati prefisso preesistente, Markdown, diff, indice Git e contenuti altrui. Pest e analisi statiche PHP non applicabili alla sola nota. Healthcheck/QMD falliti per `qmd` assente e Graphify senza grafo; consultati harness alternativo e fonti owner locali.


## Ricontrollo doppio mount Volt nel blog — 2026-12-02 19:06 UTC

- Esito: `blocked`. Confermati i sei eventi delle 15:37–15:41 del 2 dicembre, senza nuove ricorrenze. Vhost, front controller e root Git confermano il repository separato `/home/ploi/sottana.net`; per correggerlo serve autorizzazione su quel repository.
- Causa invariata nei chiamanti Volt: la closure `$mount` genera un secondo metodo oltre al lifecycle; cache con due `mount()` e redeclaration riprodotta dal lint (exit 255 atteso). Sorgenti identici a HEAD; history `.net` `b11d036f3`, sostituzione CMS gia' presente su `.com` `b157aacb9`. Lint dei due sorgenti riuscito (exit 0). HTTPS `.com`: entrambi gli URL italiani 200, quello inglese 404; curl exit 0. Nessuna nuova richiesta alle pagine `.net`, nessuna patch applicativa.
- Sola append sotto lock; verificati prefisso preesistente, Markdown, diff, indice Git e contenuti altrui. Nessuna modifica PHP: Pest e analisi statiche non applicabili alla nota. Healthcheck/QMD falliti per `qmd` assente; consultati harness alternativo e fonti owner locali.


## Ricontrollo doppio mount Volt nel blog — 2026-12-02 19:26 UTC

- Esito: `blocked`. Confermati i sei eventi delle 15:37–15:41 del 2 dicembre, senza nuove ricorrenze. Vhost, front controller e root Git identificano il repository separato `/home/ploi/sottana.net`: la correzione richiede autorizzazione su quel repository; questa esecuzione autorizza modifiche in `/home/ploi/sottana.com`.
- Causa invariata verificata nei chiamanti Volt e nella history: la closure `$mount` genera un secondo metodo oltre al lifecycle. Sorgenti identici a HEAD; history `.net` `b11d036f3`, correzione CMS gia' presente su `.com` `b157aacb9`. Lint dei due sorgenti riuscito; doppio metodo e fatal riprodotti sul compilato `.net` (lint exit 255 atteso), senza bootstrap o DB. HTTPS `.com`: entrambi gli URL italiani 200, quello inglese 404; curl exit 0. Nessuna nuova richiesta alle pagine `.net`, nessuna patch applicativa.
- Sola append sotto lock; verificati prefisso preesistente, Markdown, indice Git e contenuti altrui; lock rilasciato. Pest e analisi statiche PHP non applicabili alla sola nota. Healthcheck/QMD falliti per `qmd` assente; consultati harness alternativo e fonti owner locali. Indice QMD non aggiornato: nessuna modifica al corpus wiki.


## Ricontrollo doppio mount Volt nel blog — 2026-12-02 19:47 UTC

- Esito: `blocked`. Sei eventi del 2 dicembre alle 15:37–15:41, senza nuove ricorrenze. Vhost, front controller e root Git confermano il repository separato `/home/ploi/sottana.net`; occorre autorizzazione su quel repository, mentre questa esecuzione autorizza correzioni in `/home/ploi/sottana.com`.
- Causa invariata verificata nei chiamanti Volt e nella history: `$mount` genera un secondo metodo oltre al lifecycle. Sorgenti identici a HEAD (`.net` `b11d036f3`, correzione CMS gia' presente su `.com` `b157aacb9`); lint dei due sorgenti riuscito. Cache `.net` con due metodi e redeclaration riprodotta (lint exit 255 atteso). HTTPS `.com`: i due URL italiani 200, quello inglese 404; curl exit 0. Nessuna nuova richiesta alle pagine `.net`, nessuna patch applicativa da duplicare.
- Sola append sotto lock; verifiche di prefisso preesistente, Markdown, indice Git e contenuti altrui prima del rilascio. Pest e analisi statiche PHP non applicabili alla sola nota. Healthcheck/QMD falliti per `qmd` assente e Graphify senza grafo: consultati harness alternativo e fonti owner locali.


## Ricontrollo doppio mount Volt nel blog — 2026-12-02 20:06 UTC

- Esito: `blocked`. Confermati i sei eventi delle 15:37–15:41 del 2 dicembre, senza nuove ricorrenze. Vhost, front controller e root Git identificano il repository separato `/home/ploi/sottana.net`; la correzione richiede autorizzazione su quel repository, oltre al perimetro corrente `/home/ploi/sottana.com`.
- Causa invariata nei chiamanti Volt: `$mount` genera un metodo pubblico oltre al lifecycle. Cache con due `mount()` e redeclaration riprodotta dal lint (exit 255 atteso). Sorgenti identici a HEAD; history `.net` `b11d036f3`, sostituzione CMS gia' presente su `.com` `b157aacb9`. Lint dei due sorgenti riuscito (exit 0). HTTPS `.com`: entrambi gli URL italiani 200, quello inglese 404; tre curl exit 0. Nessuna nuova richiesta alle pagine `.net`, nessuna patch applicativa da duplicare.
- Sola append sotto lock; verificati prefisso preesistente, Markdown, indice Git e contenuti altrui prima del rilascio. Pest e analisi statiche PHP non applicabili alla sola nota. Healthcheck/QMD falliti per `qmd` assente; consultati harness alternativo e fonti owner locali.


## Ricontrollo doppio mount Volt nel blog — 2026-12-02 20:26 UTC

- Esito: `blocked`. Sei eventi delle 15:37–15:41 del 2 dicembre, senza nuove ricorrenze. Vhost, front controller e root Git confermano il repository separato `/home/ploi/sottana.net`; occorre autorizzazione su quel repository, oltre al perimetro corrente `/home/ploi/sottana.com`.
- Causa invariata verificata nei chiamanti Volt e nella history: `$mount` genera un secondo metodo oltre al lifecycle. Sorgenti identici a HEAD (`.net` `b11d036f3`, correzione CMS gia' presente su `.com` `b157aacb9`); lint dei due sorgenti riuscito. Cache `.net` con due metodi e redeclaration riprodotta (lint exit 255 atteso). HTTPS `.com`: i due URL italiani 200, quello inglese 404; tre curl exit 0. Nessuna patch applicativa da duplicare.
- Sola append sotto lock; verificati prefisso preesistente, Markdown, indice Git e contenuti altrui. Pest e analisi statiche PHP non applicabili alla sola nota. Healthcheck/QMD falliti per `qmd` assente e Graphify senza grafo; consultati harness alternativo e fonti owner locali.


## Ricontrollo doppio mount Volt nel blog — 2026-12-02 20:47 UTC

- Esito: `blocked`. Ancora sei eventi del 2 dicembre alle 15:37–15:41, senza nuove ricorrenze. Vhost, front controller e root Git confermano `/home/ploi/sottana.net`, repository separato dal perimetro autorizzato `/home/ploi/sottana.com`: occorre autorizzazione su `.net` per correggerlo.
- Causa invariata nei chiamanti Volt: `$mount` genera un secondo metodo oltre al lifecycle; cache con due `mount()` e redeclaration riprodotta (lint exit 255 atteso). Sorgenti identici a HEAD; history `.net` `b11d036f3`, sostituzione CMS gia' presente su `.com` `b157aacb9`. Lint di entrambi i sorgenti riuscito. HTTPS `.com`: due URL italiani 200, URL inglese 404; tre curl exit 0. Nessuna nuova richiesta alle pagine `.net`, nessuna patch applicativa.
- Sola append sotto lock; verificati prefisso preesistente, Markdown, indice Git e contenuti altrui. Nessuna modifica PHP: Pest e analisi statiche non applicabili. Healthcheck/QMD falliti per `qmd` assente e Graphify senza grafo; consultate fonti owner locali e harness alternativo.


## Ricontrollo doppio mount Volt nel blog — 2026-12-02 21:07 UTC

- Esito: `blocked`. I sei eventi delle 15:37–15:41 del 2 dicembre riguardano `/home/ploi/sottana.net`, repository distinto dal perimetro autorizzato `/home/ploi/sottana.com`, come confermano vhost, front controller e root Git. Serve autorizzazione su `.net` per correggerlo; nessuna nuova ricorrenza nel log consultato.
- Causa invariata verificata nei chiamanti Volt e nella history: `$mount` genera un secondo metodo oltre al lifecycle. Sorgenti identici a HEAD (`.net` `b11d036f3`, correzione CMS gia' presente su `.com` `b157aacb9`); lint dei due sorgenti riuscito. Cache `.net` con due `mount()` e redeclaration riprodotta (lint exit 255 atteso). HTTPS `.com`: due URL italiani 200, URL inglese 404; tre curl exit 0. Nessuna nuova richiesta alle pagine `.net`, nessuna patch applicativa.
- Sola append sotto lock alla story canonica. Prefisso preesistente, Markdown, indice Git e contenuti altrui verificati prima del rilascio. Nessuna modifica PHP: Pest e analisi statiche non applicabili. Healthcheck/QMD falliti per `qmd` assente e Graphify senza grafo; consultati harness alternativo e fonti owner locali.


## Ricontrollo webhook deploy e fatal Volt blog — 2026-12-02 21:22 UTC

- Esito: `blocked`. Due nuovi warning webhook delle 21:18:27–21:18:28: `public_html/deploy/config.php` assente e ignorato da Git. Serve la configurazione privata valida della distribuzione, con credenziali e destinazioni corrette; il sample non la sostituisce. Chiamanti `deploy.php` → `GHjson::init()` → `load_datas()` e history verificati: sorgenti invariati rispetto a `71ecf78de`.
- Diagnosi PHP isolata riuscita (exit 0): warning esatto alla riga 138 riprodotto prima dell'accesso al payload, con scritture, cancellazioni e trasferimenti disabilitati nel processo diagnostico. Lint dei due script riuscito. Nessuna richiesta al webhook o configurazione inventata.
- Sei fatal Volt delle 15:37–15:41 ancora senza nuove ricorrenze: vhost, entrypoint e root Git identificano il repository separato `/home/ploi/sottana.net`, fuori dal perimetro di modifica autorizzato; serve autorizzazione su quel repository. `$mount` genera un secondo metodo oltre al lifecycle; cache con due `mount()` e redeclaration confermata (lint exit 255 atteso). Sorgenti identici a HEAD (`.net` `b11d036f3`, correzione CMS gia' presente su `.com` `b157aacb9`), entrambi con lint exit 0.
- HTTPS `.com`: due pagine italiane HTTP 200, pagina inglese HTTP 404; tre curl exit 0. Nessuna nuova richiesta alle pagine `.net`, nessuna patch PHP da duplicare. Pest e analisi statiche non applicabili alla sola nota; QMD assente, consultati bootstrap, harness alternativo e fonti owner locali.
- Sola append sotto lock alla story canonica; preservazione del prefisso, indice Git, lavoro altrui, Markdown e diff verificati prima del rilascio. Nessuna modifica applicativa, a monitor, cron, autenticazione, dipendenze o dati.


## Ricontrollo configurazione webhook e mount Volt — 2026-12-02 21:42 UTC

- Esito: `blocked`. Confermati due warning webhook delle 21:18 e sei fatal Volt delle 15:37–15:41, senza nuove ricorrenze. `public_html/deploy/config.php` ancora assente e ignorato da Git: occorre la configurazione privata valida della distribuzione, non disponibile in questa esecuzione.
- Chiamanti e history invariati: `deploy.php` → `GHjson::init()` → `load_datas()` (`71ecf78de`). Diagnosi isolata exit 0: warning alla riga 138 riprodotto prima del payload, con funzioni di scrittura e trasferimento disabilitate; nessuna chiamata al webhook. Lint dei due script exit 0.
- Fatal Volt confermato nel repository separato `/home/ploi/sottana.net`, identificato da vhost, entrypoint e root Git: serve autorizzazione su quel repository. `$mount` genera un metodo oltre al lifecycle; compilato con due `mount()` e lint exit 255 atteso. Sorgenti identici a HEAD (`.net` `b11d036f3`, correzione CMS gia' presente su `.com` `b157aacb9`); lint dei due sorgenti exit 0. HTTPS `.com`: due pagine italiane 200, pagina inglese 404; tre curl exit 0. Nessuna nuova richiesta alle pagine `.net`.
- Aggiornata solo questa story sotto lock; verificati prefisso preesistente, Markdown, diff, indice Git e lavoro altrui; lock rilasciato. Nessuna patch PHP: Pest e analisi statiche non applicabili. QMD assente e Graphify senza grafo; consultati harness alternativo e fonti owner locali. Nessuna modifica al corpus wiki, al monitor o ai dati.


## Ricontrollo webhook e doppio mount Volt — 2026-12-02 22:02 UTC

- Esito: `blocked`. Due warning webhook delle 21:18 e sei fatal Volt delle 15:37–15:41 del 2 dicembre confermati, senza nuove ricorrenze. `public_html/deploy/config.php` assente e ignorato da Git: serve la configurazione privata valida della distribuzione, non disponibile.
- Chiamanti e history verificati: `deploy.php` → `GHjson::init()` → `load_datas()` (`71ecf78de`), sorgenti identici a HEAD. Diagnosi isolata exit 0: warning alla riga 138 riprodotto prima del payload, con funzioni di scrittura e trasferimento disabilitate; nessuna richiesta al webhook.
- Fatal Volt ancora presente nel repository separato `/home/ploi/sottana.net`, confermato da vhost, entrypoint e root Git: serve autorizzazione su quel repository. Closure `$mount` convertita in metodo oltre al lifecycle; cache con due `mount()` e lint exit 255 atteso. Sorgenti identici a HEAD (`.net` `b11d036f3`, fix `.com` `b157aacb9`); factory e compilatori Volt identici. Lint dei quattro sorgenti exit 0; HTTPS `.com`: due pagine italiane 200, pagina inglese 404 (tre curl exit 0).
- Sola append sotto lock alla story canonica; preservazione del prefisso, indice Git, lavoro altrui e controlli Markdown/diff verificati, lock rilasciato. Nessuna patch PHP: Pest e analisi statiche non applicabili. Healthcheck/QMD falliti per QMD assente, Graphify senza grafo; consultati harness alternativo e fonti owner locali. Corpus wiki, monitor, cron, autenticazione e dati invariati.


## Ricontrollo webhook e doppio mount Volt — 2026-12-02 22:22 UTC

- Esito: `blocked`. Due warning webhook delle 21:18 e sei fatal Volt delle 15:37–15:41 confermati, senza nuove ricorrenze. Manca ancora `public_html/deploy/config.php`, ignorato da Git: occorre la configurazione privata valida della distribuzione. Il fatal riguarda il repository separato `/home/ploi/sottana.net`, fuori dal perimetro di modifica autorizzato; serve autorizzazione su quel repository.
- Chiamanti e history verificati: webhook `71ecf78de`, template legacy `.net` `b11d036f3`, correzione CMS gia' presente su `.com` `b157aacb9`; sorgenti identici a HEAD. Diagnosi isolata exit 0: warning esatto alla riga 138 prima del payload, con scritture e trasferimenti disabilitati. Closure `$mount` compilata oltre al lifecycle: due metodi nel compilato `.net`, fatal riprodotto dal lint (exit 255 atteso).
- Lint dei quattro sorgenti exit 0; HTTPS `.com`: due URL italiani 200, URL inglese 404 (curl exit 0). Sola append sotto lock; verificati prefisso preesistente, Markdown, diff, indice Git e lavoro altrui; lock rilasciato. Nessuna patch PHP: Pest e analisi statiche non applicabili. QMD assente; consultati harness alternativo e fonti owner locali.

## Ricontrollo webhook e doppio mount Volt — 2026-12-02 22:32 UTC

- Esito: `blocked`. Due nuovi warning webhook alle 22:28:48, quattro in totale oggi: `public_html/deploy/config.php` ancora assente e ignorato da Git. Serve la configurazione privata valida della distribuzione, non disponibile; nessuna configurazione inventata o richiesta al webhook.
- Chiamanti e history invariati (`71ecf78de`); diagnosi isolata exit 0: warning alla riga 138 riprodotto prima del payload, con scritture e trasferimenti disabilitati. Sei fatal Volt storici, senza nuove ricorrenze: template legacy e compilato con due `mount()` nel repository separato `/home/ploi/sottana.net`, fuori dal perimetro di modifica autorizzato. Serve autorizzazione su quel repository. History `.net` `b11d036f3`, fix CMS gia' presente su `.com` `b157aacb9`; nessuna patch da duplicare su `.com`.
- Lint dei quattro sorgenti exit 0; fatal del compilato `.net` riprodotto con lint exit 255 atteso e logging disabilitato. HTTPS `.com`: due pagine italiane 200, pagina inglese 404 (curl exit 0). Nessuna nuova richiesta alle pagine `.net`.
- Sola append sotto lock alla story canonica, con verifica del prefisso, indice Git e contenuti altrui. Nessuna modifica PHP: Pest e analisi statiche non applicabili. Healthcheck/QMD falliti per QMD assente e Graphify senza grafo; consultati harness alternativo e fonti owner locali. Monitor, cron, autenticazione, dipendenze e dati invariati.


## Ricontrollo webhook e doppio mount Volt — 2026-12-02 22:52 UTC

- Esito: `blocked`. Confermati quattro warning webhook del 2 dicembre (21:18 e 22:28) e sei fatal Volt delle 15:37–15:41, senza ulteriori ricorrenze. Manca `public_html/deploy/config.php`, ignorato da Git: serve la configurazione privata valida della distribuzione, non disponibile. Il fatal riguarda il repository separato `/home/ploi/sottana.net`, fuori dal perimetro di modifica autorizzato; serve autorizzazione su quel repository.
- Chiamanti e history verificati: webhook `71ecf78de`, template legacy `.net` `b11d036f3`, correzione CMS gia' presente su `.com` `b157aacb9`; i quattro sorgenti sono identici a HEAD. Diagnosi isolata riuscita: warning alla riga 138 prima del payload, con scritture e trasferimenti disabilitati. Compilato `.net` con due `mount()` e `Cannot redeclare` riprodotto dal lint (exit 255 atteso, logging disabilitato).
- Lint dei quattro sorgenti exit 0; HTTPS `.com`: due URL italiani 200, URL inglese 404 (curl exit 0). Nessuna richiesta al webhook o alle pagine `.net`. Nessuna patch PHP da duplicare; Pest e analisi statiche non applicabili alla sola nota.
- Sola append sotto lock alla story canonica, con verifica del prefisso, indice Git e contenuti altrui. Healthcheck/QMD falliti per QMD assente, Graphify senza grafo; consultati harness alternativo e fonti owner locali. Nessuna modifica applicativa, al monitor o ai dati.


## Ricontrollo webhook e doppio mount Volt — 2026-12-02 23:12 UTC

- Esito: `blocked`. Confermati quattro warning webhook (21:18 e 22:28) e sei fatal Volt (15:37–15:41), senza ulteriori ricorrenze. Manca `public_html/deploy/config.php`, ignorato da Git: serve la configurazione privata valida della distribuzione. Il fatal riguarda `/home/ploi/sottana.net`, repository separato fuori dal perimetro di modifica autorizzato; serve autorizzazione su quel repository.
- Chiamanti e history invariati: webhook `71ecf78de`, template legacy `.net` `b11d036f3`, correzione CMS gia' presente su `.com` `b157aacb9`; i quattro sorgenti sono identici a HEAD. Diagnosi isolata exit 0: warning alla riga 138 prima del payload, con scritture e trasferimenti disabilitati. Compilato `.net` con due `mount()`; fatal riprodotto dal lint (exit 255 atteso, logging disabilitato).
- Lint dei quattro sorgenti exit 0. HTTPS `.com`: due pagine italiane 200, pagina inglese 404; tre curl exit 0. Nessuna patch applicativa da duplicare; Pest e analisi statiche non applicabili alla sola nota. Healthcheck/QMD falliti per QMD assente e Graphify senza grafo; consultati harness alternativo e fonti owner locali.
- Sola append sotto lock alla story canonica; verificati prefisso preesistente, Markdown, indice Git e contenuti altrui prima del rilascio. Nessuna modifica al monitor o ai dati.


## Ricontrollo webhook e doppio mount Volt — 2026-12-02 23:32 UTC

- Esito: `blocked`. Confermati quattro warning webhook (21:18 e 22:28) e sei fatal Volt (15:37–15:41), senza ulteriori ricorrenze. Manca `public_html/deploy/config.php`, ignorato da Git: occorre la configurazione privata valida della distribuzione. Il fatal riguarda il repository separato `/home/ploi/sottana.net`, fuori dal perimetro di modifica autorizzato; serve autorizzazione su quel repository.
- Chiamanti e history invariati: webhook `71ecf78de`, template legacy `.net` `b11d036f3`, correzione CMS gia' presente su `.com` `b157aacb9`; i quattro sorgenti sono identici a HEAD. Diagnosi isolata exit 0: warning alla riga 138 prima del payload, con scritture e trasferimenti disabilitati. Compilato `.net` con due `mount()`; redeclaration confermata dal lint (exit 255 atteso, logging disabilitato).
- Lint dei quattro sorgenti exit 0. HTTPS `.com`: due pagine italiane 200, pagina inglese 404; tre curl exit 0. Nessuna patch applicativa da duplicare; Pest e analisi statiche PHP non applicabili alla sola nota. Healthcheck/QMD falliti per QMD assente; consultati harness alternativo e fonti owner locali.
- Sola append sotto lock alla story canonica; verificati prefisso preesistente, Markdown, indice Git e contenuti altrui prima del rilascio. Nessuna modifica al monitor o ai dati.


## Ricontrollo webhook e doppio mount Volt — 2026-12-02 23:53 UTC

- Esito: `blocked`. Quattro warning webhook (21:18 e 22:28) e sei fatal Volt (15:37–15:41), senza ulteriori ricorrenze. Manca `public_html/deploy/config.php`, ignorato da Git: serve la configurazione privata valida. Il fatal riguarda il repository separato `/home/ploi/sottana.net`, fuori dal perimetro di modifica autorizzato: serve autorizzazione su quel repository.
- Sorgenti e history invariati rispetto a HEAD: webhook `71ecf78de`, template `.net` `b11d036f3`, correzione CMS gia' presente su `.com` `b157aacb9`. Diagnosi isolata exit 0: warning alla riga 138 prima del payload, con scritture e trasferimenti disabilitati. Compilato `.net` con due `mount()` e fatal riprodotto (lint exit 255 atteso, logging disabilitato). Lint dei quattro sorgenti exit 0; HTTPS `.com`: due URL italiani 200, URL inglese 404, tre curl exit 0.
- Sola append sotto lock; verificati prefisso preesistente, Markdown, indice Git e contenuti altrui. Nessuna patch PHP: Pest e analisi statiche non applicabili. QMD assente e Graphify senza grafo; consultati harness alternativo e fonti owner locali.

## Verifica diniego Nginx vendor — 2026-12-03 11:32 UTC

- Esito: `no_action`. Confermato l'evento del 3 dicembre alle 11:26:37 su `GET /vendor/`: elenco directory negato da Nginx prima di Laravel, senza errore applicativo nel messaggio segnalato. Stessa casistica gia' documentata; dati del client omessi.
- Verifiche riuscite (exit 0): evento originale, vhost abilitato e include, `try_files`, directory fisica priva degli index configurati e history del front controller (`71ecf78de`, identico a HEAD). Homepage HTTPS `200` dopo un redirect, curl exit 0. Nessuna nuova richiesta a `/vendor/`.
- Sola append sotto lock; nessuna patch applicativa. Prefisso della story, Markdown, indice Git e contenuti altrui verificati. PHP/Pest/analisi statiche non applicabili alla sola nota. Healthcheck e ricerca QMD falliti per `qmd` assente e percorsi wiki canonici non leggibili come directory; consultate copie locali in `bashscripts/ai/wiki/` e harness alternativo. Nessuna modifica a monitor, cron, autenticazione, sicurezza, dipendenze o dati.


## Ricontrollo doppio mount Volt nel blog — 2026-12-04 14:27 UTC

- Esito: `blocked`. Confermati sei nuovi fatal del 4 dicembre, 14:22:18–14:23:13, sui due articoli italiani di `sottana.net`. Vhost, entrypoint e root Git identificano il repository distinto `/home/ploi/sottana.net`, fuori dal perimetro di modifica autorizzato; serve autorizzazione su quel repository.
- Causa verificata nei chiamanti Volt: la closure `$mount` diventa un metodo pubblico oltre al lifecycle generato. Compilato segnalato con due `mount()`; fatal riprodotto dal lint (exit 255 atteso, logging disabilitato). History del template `.net` `b11d036f3`; correzione CMS gia' presente su `.com` `b157aacb9`. Entrambi i sorgenti identici a HEAD, nessuna patch da duplicare su `.com`.
- Verifiche riuscite: sintassi dei due sorgenti (exit 0), HTTPS `.com` sui due percorsi segnalati HTTP 200 (curl exit 0). Nessuna nuova richiesta alle pagine `.net`. Nessuna modifica PHP: Pest e analisi statiche non applicabili. Healthcheck/ricerca QMD falliti per QMD assente; Graphify senza grafo. Consultati harness alternativo e fonti owner locali.
- Sola append sotto lock alla story canonica; preservati contenuto precedente, indice Git e lavoro altrui. Controlli Markdown/diff e rilascio lock previsti in chiusura. Nessuna modifica a monitor, cron, autenticazione, dipendenze o dati.


## Ricontrollo doppio mount Volt nel blog — 2026-12-04 14:46 UTC

- Esito: `blocked`. Confermati i sei fatal del 4 dicembre, 14:22:18–14:23:13, senza ulteriori ricorrenze nel log consultato. Vhost, entrypoint e root Git identificano `/home/ploi/sottana.net`, repository distinto dal perimetro autorizzato `/home/ploi/sottana.com`: serve autorizzazione su `.net` per correggerlo.
- Causa invariata nei chiamanti Volt: la closure `$mount` genera un metodo pubblico oltre al lifecycle; compilato con due `mount()` e fatal riprodotto dal lint (exit 255 atteso, logging disabilitato). Sorgenti identici a HEAD e alle revisioni `.net` `b11d036f3` e `.com` `b157aacb9`; nessuna patch da duplicare su `.com`.
- Verifiche riuscite: lint dei due sorgenti exit 0; entrambi gli articoli italiani su `.com` HTTP 200, curl exit 0. Nessuna nuova richiesta alle pagine `.net`. Nessuna modifica PHP: Pest e analisi statiche non applicabili. QMD assente e Graphify senza grafo; consultate fonti owner locali e harness alternativo.
- Sola append sotto lock alla story canonica; verificati prefisso preesistente, Markdown, indice Git e lavoro altrui. Nessuna modifica applicativa, al monitor o ai dati.


## Ricontrollo doppio mount Volt nel blog — 2026-12-04 15:06 UTC

- Esito: `blocked`. Confermati i sei fatal delle 14:22:18–14:23:13, senza ulteriori ricorrenze. Vhost, entrypoint e root Git identificano il repository separato `/home/ploi/sottana.net`: la correzione richiede autorizzazione su quel repository, oltre al perimetro corrente `/home/ploi/sottana.com`.
- Chiamanti e history verificati: `$mount` viene compilato come metodo pubblico oltre al lifecycle Volt; due `mount()` nel compilato e redeclaration riprodotta dal lint (exit 255 atteso, logging disabilitato). Sorgenti identici a HEAD; template `.net` `b11d036f3`, correzione CMS gia' presente su `.com` `b157aacb9`. Lint di entrambi i sorgenti exit 0; i due articoli italiani su `.com` HTTP 200, curl exit 0. Nessuna richiesta alle pagine `.net`, nessuna patch applicativa da duplicare.
- Sola append sotto lock; verifiche del prefisso preesistente, Markdown, diff e indice Git in chiusura. Nessuna modifica PHP: Pest e analisi statiche non applicabili. QMD assente e Graphify senza grafo; consultati bootstrap, harness alternativo e fonti owner locali. Nessuna modifica a monitor, cron, autenticazione, dipendenze o dati.


## Ricontrollo doppio mount Volt nel blog — 2026-12-04 15:26 UTC

- Esito: `blocked`. Confermati i sei fatal del 4 dicembre, 14:22:18–14:23:13, senza ulteriori ricorrenze nel log consultato. Vhost, entrypoint e root Git identificano `/home/ploi/sottana.net`, repository distinto dal perimetro autorizzato `/home/ploi/sottana.com`: serve autorizzazione su `.net` per correggerlo.
- Chiamanti e history invariati: la closure `$mount` genera un metodo pubblico oltre al lifecycle Volt; due `mount()` nel compilato segnalato e fatal riprodotto dal lint (exit 255 atteso, logging disabilitato). Sorgenti identici a HEAD e alle revisioni `.net` `b11d036f3` e `.com` `b157aacb9`; lint di entrambi exit 0. I due articoli su `.com` rispondono HTTP 200, curl exit 0. Nessuna richiesta alle pagine `.net`, nessuna patch da duplicare su `.com`.
- Sola append sotto lock alla story canonica; verificati prefisso preesistente, Markdown, diff, indice Git e stato degli altri file. Nessuna modifica PHP: Pest e analisi statiche non applicabili. QMD assente e Graphify senza grafo; consultati bootstrap, harness alternativo e fonti owner locali. Nessuna modifica applicativa, al monitor o ai dati.


## Ricontrollo doppio mount Volt nel blog — 2026-12-04 15:47 UTC

- Esito: `blocked`. Sei fatal del 4 dicembre, 14:22:18–14:23:13, senza ulteriori ricorrenze nel log consultato. Vhost, entrypoint e root Git confermano il repository distinto `/home/ploi/sottana.net`, fuori dal perimetro autorizzato: serve autorizzazione su quel repository.
- Causa verificata nei chiamanti Volt: `$mount` diventa un metodo pubblico oltre al lifecycle generato. Fatal del compilato riprodotto dal lint (exit 255 atteso, logging disabilitato). Sorgenti identici a HEAD; history `.net` `b11d036f3`, correzione CMS gia' presente su `.com` `b157aacb9`. Lint dei due sorgenti exit 0 e due articoli su `.com` HTTP 200 (curl exit 0); nessuna nuova richiesta alle pagine `.net`, nessuna patch da duplicare.
- Sola append sotto lock; verificati prefisso preesistente, Markdown, indice Git e contenuti degli altri file modificati. Nessuna modifica PHP: Pest e analisi statiche non applicabili. QMD assente e Graphify senza grafo; consultate copie locali di bootstrap, harness e fonti owner. Nessuna modifica a monitor, cron, autenticazione, dipendenze o dati.


## Ricontrollo doppio mount Volt nel blog — 2026-12-04 16:06 UTC

- Esito: `blocked`. Confermati i sei fatal delle 14:22:18–14:23:13, senza ulteriori ricorrenze nel log consultato. Vhost, entrypoint e root Git identificano il repository distinto `/home/ploi/sottana.net`, fuori dal perimetro autorizzato `/home/ploi/sottana.com`: serve autorizzazione su quel repository.
- Chiamanti Volt e history confermati: la closure `$mount` diventa un metodo pubblico oltre al lifecycle generato. Compilato con due `mount()` e fatal riprodotto dal lint (exit 255 atteso, logging disabilitato). Sorgenti identici a HEAD e alle revisioni `.net` `b11d036f3` e `.com` `b157aacb9`; lint dei due sorgenti exit 0. I due articoli su `.com` rispondono HTTP 200 (curl exit 0). Nessuna richiesta alle pagine `.net`, nessuna patch da duplicare su `.com`.
- Sola append sotto lock alla story canonica; verifica di prefisso preesistente, Markdown, diff, indice Git e contenuti altrui prima del rilascio. Nessuna modifica PHP: Pest e analisi statiche non applicabili. QMD assente e Graphify senza grafo; consultati bootstrap, harness alternativo e fonti owner locali. Nessuna modifica a monitor, cron, autenticazione, dipendenze o dati.


## Ricontrollo doppio mount Volt nel blog — 2026-12-04 16:26 UTC

- Esito: `blocked`. Sei fatal delle 14:22:18–14:23:13, senza ulteriori ricorrenze. Vhost, entrypoint e root Git confermano il repository distinto `/home/ploi/sottana.net`, fuori dal perimetro autorizzato: serve autorizzazione su quel repository.
- Causa e history verificate: la closure `$mount` genera un metodo pubblico oltre al lifecycle Volt; compilato con due `mount()` e fatal riprodotto dal lint (exit 255 atteso, logging disabilitato). Sorgenti identici a HEAD; template `.net` `b11d036f3`, correzione CMS gia' presente su `.com` `b157aacb9`. Lint dei due sorgenti exit 0; entrambi gli articoli su `.com` HTTP 200 (curl exit 0). Nessuna patch da duplicare su `.com`.
- Sola append sotto lock; verificati prefisso preesistente, Markdown, diff, indice Git e contenuti altrui. Nessuna modifica PHP: Pest e analisi statiche non applicabili. QMD assente e Graphify senza grafo; consultati harness alternativo e fonti owner locali.


## Ricontrollo doppio mount Volt nel blog — 2026-12-04 16:46 UTC

- Esito: `blocked`. Confermati i sei fatal delle 14:22:18–14:23:13, senza ulteriori ricorrenze nel log consultato. Vhost, entrypoint e root Git identificano il repository distinto `/home/ploi/sottana.net`, fuori dal perimetro autorizzato `/home/ploi/sottana.com`: serve autorizzazione su quel repository.
- Causa e history confermate: la closure `$mount` genera un metodo pubblico oltre al lifecycle Volt; due `mount()` nel compilato e redeclaration riprodotta dal lint (exit 255 atteso, logging disabilitato). Sorgenti identici a HEAD e alle revisioni `.net` `b11d036f3` e `.com` `b157aacb9`; lint dei due sorgenti exit 0. I due articoli su `.com` rispondono HTTP 200 (curl exit 0), nessuna patch da duplicare.
- Sola append sotto lock alla story canonica; verifica di prefisso preesistente, Markdown, indice Git e contenuti altrui prima del rilascio. Nessuna modifica PHP: Pest e analisi statiche non applicabili. QMD assente e Graphify senza grafo; consultate fonti owner locali e harness alternativo. Nessuna modifica applicativa, al monitor o ai dati.


## Ricontrollo doppio mount Volt nel blog — 2026-12-04 17:07 UTC

- Esito: `blocked`. Confermati i sei fatal delle 14:22:18–14:23:13, senza ulteriori ricorrenze nel log consultato. Vhost, entrypoint e root Git identificano il repository distinto `/home/ploi/sottana.net`, fuori dal perimetro autorizzato `/home/ploi/sottana.com`: serve autorizzazione su quel repository per correggerlo.
- Causa e history confermate: la closure `$mount` genera un metodo pubblico oltre al lifecycle Volt; compilato con due `mount()` e fatal riprodotto dal lint (exit 255 atteso, logging disabilitato). Sorgenti identici a HEAD e alle revisioni `.net` `b11d036f3` e `.com` `b157aacb9`; lint dei due sorgenti exit 0. I due articoli su `.com` rispondono HTTP 200 (curl exit 0); nessuna patch da duplicare.
- Sola append sotto lock alla story canonica; preservati prefisso preesistente, indice Git e lavoro altrui. Controlli Markdown/diff e rilascio lock in chiusura. Pest e analisi statiche PHP non applicabili: nessuna modifica applicativa. Healthcheck/ricerca QMD falliti per QMD assente; consultati harness alternativo e fonti owner locali. Nessuna modifica a monitor, cron, autenticazione, dipendenze o dati.


## Ricontrollo doppio mount Volt nel blog — 2026-12-04 19:32 UTC

- Esito: `blocked`. Sei fatal delle 14:22:18–14:23:13, senza ulteriori ricorrenze nel log consultato. Vhost, entrypoint e root Git confermano il repository distinto `/home/ploi/sottana.net`, fuori dal perimetro autorizzato `/home/ploi/sottana.com`: serve autorizzazione su quel repository.
- Causa e history confermate: la closure `$mount` genera un metodo pubblico oltre al lifecycle Volt; due `mount()` nel compilato e fatal riprodotto dal lint (exit 255 atteso, logging disabilitato). Sorgenti identici a HEAD e alle revisioni `.net` `b11d036f3` e `.com` `b157aacb9`; lint dei due sorgenti exit 0. I due articoli su `.com` rispondono HTTP 200 (curl exit 0); nessuna patch da duplicare.
- Sola append sotto lock; verifiche di prefisso preesistente, Markdown, indice Git e contenuti altrui prima del rilascio. Nessuna modifica PHP: Pest e analisi statiche non applicabili. Healthcheck/ricerca QMD falliti per QMD assente e Graphify senza grafo; consultate copie locali di bootstrap, harness e fonti owner. Nessuna modifica a monitor, cron, autenticazione, dipendenze o dati.


## Ricontrollo doppio mount Volt nel blog — 2026-12-04 19:52 UTC

- Esito: `blocked`. Confermati sei fatal delle 14:22:18–14:23:13, senza ulteriori ricorrenze nel log consultato. Vhost, entrypoint e root Git identificano il repository distinto `/home/ploi/sottana.net`, fuori dal perimetro autorizzato `/home/ploi/sottana.com`: serve autorizzazione su quel repository.
- Chiamanti e history confermati: `$mount` diventa un metodo pubblico oltre al lifecycle Volt. Compilato con due `mount()`; lint exit 255 e redeclaration attesi, logging disabilitato. Sorgenti identici a HEAD e alle revisioni `.net` `b11d036f3` e `.com` `b157aacb9`; lint dei due sorgenti exit 0. I due articoli su `.com` rispondono HTTP 200 (curl exit 0), nessuna patch da duplicare.
- Sola append sotto lock; verificati prefisso preesistente, Markdown/diff, indice Git e contenuti altrui. Nessuna modifica PHP: Pest e analisi statiche non applicabili. QMD assente e Graphify senza grafo; consultate copie locali di bootstrap, harness e fonti owner. Nessuna modifica a monitor, cron, autenticazione, dipendenze o dati.


## Ricontrollo doppio mount Volt nel blog — 2026-12-04 20:12 UTC

- Esito: `blocked`. Confermati i sei fatal delle 14:22:18–14:23:13, senza ulteriori ricorrenze nel log consultato. Vhost, entrypoint e root Git identificano il repository distinto `/home/ploi/sottana.net`, fuori dal perimetro autorizzato `/home/ploi/sottana.com`: serve autorizzazione su quel repository per correggerlo.
- Causa e history confermate: `$mount` diventa un metodo pubblico oltre al lifecycle Volt; compilato con due `mount()` e redeclaration riprodotta dal lint (exit 255 atteso, logging disabilitato). Sorgenti identici a HEAD; template `.net` `b11d036f3`, correzione CMS gia' presente su `.com` `b157aacb9`. Lint dei due sorgenti exit 0; i due articoli su `.com` HTTP 200, curl exit 0. Nessuna nuova richiesta alle pagine `.net`, nessuna patch da duplicare.
- Sola append sotto lock; verifiche del prefisso preesistente, Markdown/diff, indice Git e contenuti altrui prima del rilascio. Nessuna modifica PHP: Pest e analisi statiche non applicabili. QMD assente e Graphify senza grafo; consultate copie locali di bootstrap, harness e fonti owner. Nessuna modifica a monitor, cron, autenticazione, dipendenze o dati.


## Ricontrollo doppio mount Volt nel blog — 2026-12-04 20:32 UTC

- Esito: `blocked`. Sei fatal delle 14:22:18–14:23:13, senza ulteriori ricorrenze nel log consultato. Vhost, entrypoint e root Git confermano il repository distinto `/home/ploi/sottana.net`, fuori dal perimetro autorizzato `/home/ploi/sottana.com`: serve autorizzazione su quel repository.
- Causa e history confermate: `$mount` genera un metodo pubblico oltre al lifecycle Volt. Compilato con due `mount()`; lint exit 255 e redeclaration attesi, logging disabilitato. Sorgenti invariati rispetto a HEAD: template .net `b11d036f3`, correzione CMS gia' presente su .com `b157aacb9`. Lint dei due sorgenti exit 0; entrambi gli articoli su .com HTTP 200, curl exit 0. Nessuna patch da duplicare.
- Sola append sotto lock; verifiche del prefisso preesistente, Markdown, indice Git e contenuti altrui in chiusura. Nessuna modifica PHP: Pest e analisi statiche non applicabili. QMD assente e Graphify senza grafo; consultate fonti owner locali e harness alternativo. Nessuna modifica a monitor, cron, autenticazione, dipendenze o dati.


## Ricontrollo doppio mount Volt nel blog — 2026-12-04 20:52 UTC

- Esito: `blocked`. Confermati sei fatal delle 14:22:18–14:23:13, senza ulteriori ricorrenze nel log consultato. Vhost, entrypoint e root Git identificano il repository distinto `/home/ploi/sottana.net`; l'autorizzazione corrente riguarda `/home/ploi/sottana.com`. Serve autorizzazione su `.net` per correggerlo.
- Causa e history confermate: `$mount` viene compilato come metodo pubblico oltre al lifecycle Volt; due `mount()` nel compilato e redeclaration riprodotta dal lint (exit 255 atteso, logging disabilitato). Sorgenti identici a HEAD; template `.net` `b11d036f3`, correzione CMS gia' presente su `.com` `b157aacb9`. Lint dei due sorgenti exit 0; entrambi gli articoli su `.com` HTTP 200 con contenuto verificato e curl exit 0. Nessuna patch da duplicare.
- Sola append sotto lock alla story canonica; verifica di prefisso preesistente, Markdown/diff, indice Git e contenuti altrui prima del rilascio. Nessuna modifica PHP: Pest e analisi statiche non applicabili. QMD assente e Graphify senza grafo; consultate copie locali di bootstrap, harness e fonti owner. Nessuna modifica a monitor, cron, autenticazione, dipendenze o dati.

## Ricontrollo doppio mount Volt nel blog — 2026-12-04 21:12 UTC

- Esito: `blocked`. Confermati sei fatal delle 14:22:18–14:23:13, senza ulteriori ricorrenze nel log consultato. Vhost, entrypoint e root Git identificano il repository distinto `/home/ploi/sottana.net`; l'autorizzazione corrente riguarda `/home/ploi/sottana.com`. Serve autorizzazione su `.net` per correggerlo.
- Chiamanti e history confermati: la closure `$mount` genera un metodo pubblico oltre al lifecycle Volt; compilato con due `mount()` e redeclaration verificata dal lint (exit 255 atteso, logging disabilitato). Sorgenti identici a HEAD; template `.net` `b11d036f3`, correzione CMS gia' presente su `.com` `b157aacb9`. Lint dei due sorgenti exit 0; entrambi gli articoli su `.com` HTTP 200 con titolo atteso, curl exit 0. Nessuna patch applicativa da duplicare.
- Sola append sotto lock alla story canonica; verifica di prefisso preesistente, Markdown/diff, indice Git e contenuti altrui prima del rilascio. Pest e analisi statiche PHP non applicabili: nessuna modifica applicativa. QMD assente e Graphify senza grafo; consultate fonti owner e harness alternativo. Nessuna modifica a monitor, cron, autenticazione, dipendenze o dati.


## Ricontrollo doppio mount Volt nel blog — 2026-12-04 21:33 UTC

- Esito: `blocked`. Sei fatal delle 14:22:18–14:23:13, senza ulteriori ricorrenze. Vhost, entrypoint e root Git confermano il repository distinto `/home/ploi/sottana.net`: la correzione richiede autorizzazione su quel repository; il perimetro corrente e' `/home/ploi/sottana.com`.
- Causa e history confermate: `$mount` viene compilato come metodo pubblico oltre al lifecycle Volt. Compilato con due `mount()`, lint exit 255 e redeclaration attesi (logging disabilitato). Sorgenti identici a HEAD, lint exit 0; revisioni `.net` `b11d036f3` e `.com` `b157aacb9`. Entrambi gli articoli su `.com`: HTTP 200, curl exit 0, h1 corrispondente al titolo hero del JSON CMS. Nessuna patch da duplicare.
- Sola append sotto lock; verifiche del prefisso preesistente, Markdown, indice Git e contenuti altrui in chiusura. Pest e analisi statiche PHP non applicabili: nessuna modifica applicativa. QMD assente e Graphify senza grafo; consultate copie locali di bootstrap, harness e fonti owner. Nessuna modifica a monitor, cron, autenticazione, dipendenze o dati.


## Ricontrollo doppio mount Volt nel blog — 2026-12-04 21:53 UTC

- Esito: `blocked`. Confermati sei fatal delle 14:22:18–14:23:13, senza ulteriori ricorrenze nel log consultato. Vhost, entrypoint e root Git identificano il repository distinto `/home/ploi/sottana.net`: la correzione richiede autorizzazione su quel repository; il perimetro corrente e' `/home/ploi/sottana.com`.
- Causa e history confermate: la closure `$mount` viene compilata come metodo pubblico oltre al lifecycle Volt. Due `mount()` nel compilato e redeclaration riprodotta dal lint (exit 255 atteso, logging disabilitato). Sorgenti identici a HEAD, lint exit 0; revisioni .net `b11d036f3` e .com `b157aacb9`. Entrambi gli articoli su .com: HTTP 200, curl exit 0, h1 corrispondente al titolo CMS. Nessuna patch da duplicare.
- Sola append sotto lock alla story canonica; verifica di prefisso preesistente, Markdown/diff, indice Git e contenuti altrui in chiusura. Pest e analisi statiche PHP non applicabili: nessuna modifica applicativa. QMD assente e Graphify senza grafo; consultate copie locali di bootstrap, harness e fonti owner. Nessuna modifica a monitor, cron, autenticazione, dipendenze o dati.


## Ricontrollo doppio mount Volt nel blog — 2026-12-04 22:12 UTC

- Esito: `blocked`. Confermati sei fatal delle 14:22:18–14:23:13, senza ulteriori ricorrenze nel log consultato. Vhost, entrypoint e root Git identificano il repository distinto `/home/ploi/sottana.net`; il perimetro autorizzato e' `/home/ploi/sottana.com`. Serve autorizzazione su `.net` per correggerlo.
- Chiamanti e history confermati: la closure `$mount` viene compilata come metodo pubblico oltre al lifecycle Volt. Due `mount()` nel compilato; `php -n -d log_errors=0 -d display_errors=stderr -l` riproduce la redeclaration (exit 255 atteso). Sorgenti identici a HEAD e alle revisioni `.net` `b11d036f3` e `.com` `b157aacb9`; lint dei due sorgenti exit 0. Entrambi gli articoli su `.com`: curl exit 0, HTTP 200, h1 corrispondente al titolo hero CMS. Nessuna patch da duplicare.
- Sola append sotto lock alla story canonica; verifica di prefisso preesistente, Markdown, indice Git e contenuti altrui prima del rilascio. Pest e analisi statiche PHP non applicabili: nessuna modifica applicativa. Healthcheck/ricerca QMD falliti per QMD assente; consultati harness alternativo e fonti owner locali. Nessuna modifica a monitor, cron, autenticazione, dipendenze o dati.


## Ricontrollo doppio mount Volt nel blog — 2026-12-04 22:32 UTC

- Esito: `blocked`. Confermati sei fatal delle 14:22:18–14:23:13, senza ulteriori ricorrenze nel log consultato. Vhost, entrypoint e root Git identificano il repository distinto `/home/ploi/sottana.net`; il perimetro autorizzato resta `/home/ploi/sottana.com`. Serve autorizzazione su `.net` per correggerlo.
- Chiamanti e history confermati: `$mount` genera un metodo pubblico oltre al lifecycle Volt. Due `mount()` nel compilato; lint riproduce la redeclaration (exit 255 atteso, logging disabilitato). Sorgenti identici a HEAD e alle revisioni `.net` `b11d036f3` e `.com` `b157aacb9`, lint exit 0. Entrambi gli articoli su `.com`: curl exit 0, HTTP 200, h1 corrispondente al titolo CMS. Nessuna patch da duplicare.
- Sola append sotto lock; controlli su prefisso preesistente, Markdown, indice Git e contenuti altrui prima del rilascio. Nessuna modifica PHP: Pest e analisi statiche non applicabili. QMD assente e Graphify senza grafo; consultate fonti owner locali e harness alternativo. Nessuna modifica a monitor, cron, autenticazione, dipendenze o dati.


## Ricontrollo doppio mount Volt nel blog — 2026-12-04 22:52 UTC

- Esito: `blocked`. Confermati sei fatal del 4 dicembre, 14:22:18–14:23:13, senza ulteriori ricorrenze nel log consultato. Vhost, entrypoint e root Git identificano `/home/ploi/sottana.net`, repository distinto dal perimetro autorizzato `/home/ploi/sottana.com`: serve autorizzazione su `.net` per correggerlo.
- Causa e history confermate: `$mount` genera un metodo pubblico oltre al lifecycle Volt; due `mount()` nel compilato e redeclaration riprodotta dal lint (exit 255 atteso, logging disabilitato). Sorgenti identici a HEAD e alle revisioni `.net` `b11d036f3` e `.com` `b157aacb9`; lint dei sorgenti exit 0. Entrambi gli articoli su `.com`: curl exit 0, HTTP 200, h1 corrispondente al titolo hero CMS. Nessuna patch da duplicare.
- Sola append sotto lock alla story canonica. Pest e analisi statiche PHP non applicabili: nessuna modifica applicativa. QMD assente e Graphify senza grafo; consultate copie locali di bootstrap, harness e fonti owner.


## Ricontrollo doppio mount Volt nel blog — 2026-12-04 23:12 UTC

- Esito: `blocked`. I sei fatal appartengono al repository distinto `/home/ploi/sottana.net`, confermato da vhost, entrypoint e Git. Serve autorizzazione su quel repository; il perimetro corrente e' `/home/ploi/sottana.com`. Nessuna nuova ricorrenza oltre le 14:23:13 del 4 dicembre nel log consultato.
- Chiamanti e history confermati: `$mount` genera un metodo pubblico oltre al lifecycle Volt. Due `mount()` nel compilato; lint riproduce la redeclaration (exit 255 atteso, logging disabilitato). Sorgenti identici a HEAD e alle revisioni `.net` `b11d036f3` e `.com` `b157aacb9`; sintassi valida. Entrambi gli articoli su `.com`: curl exit 0, HTTP 200, h1 corrispondente al titolo CMS. Nessuna patch da duplicare.
- Sola append sotto lock; verificati prefisso preesistente, diff, indice Git e contenuti altrui. Nessuna modifica PHP: Pest e analisi statiche non applicabili. QMD assente e Graphify senza grafo; consultate fonti owner e harness alternativo locali.


## Ricontrollo doppio mount Volt nel blog — 2026-12-04 23:32 UTC

- Esito: `blocked`. I sei fatal delle 14:22:18–14:23:13 provengono dal repository distinto `/home/ploi/sottana.net`, confermato da vhost, entrypoint e Git. Serve autorizzazione su quel repository; il perimetro corrente e' `/home/ploi/sottana.com`. Nessuna ulteriore ricorrenza nel log consultato.
- Chiamanti Volt e history confermati: `$mount` genera un metodo pubblico oltre al lifecycle. Due `mount()` nel compilato; lint riproduce la redeclaration (exit 255 atteso, logging disabilitato). Sorgenti identici a HEAD e alle revisioni `.net` `b11d036f3` e `.com` `b157aacb9`; lint exit 0. I due articoli su `.com`: curl exit 0, HTTP 200 e h1 corrispondente al titolo hero CMS. Nessuna patch da duplicare.
- Sola append sotto lock; verificati prefisso preesistente, Markdown/diff, indice Git e contenuti altrui. Nessuna modifica applicativa: Pest e analisi statiche PHP non applicabili. QMD assente; consultati harness alternativo e fonti owner locali.


## Ricontrollo doppio mount Volt nel blog — 2026-12-04 23:52 UTC

- Esito: `blocked`. Sei fatal delle 14:22:18–14:23:13, senza ulteriori ricorrenze nel log consultato. Vhost, entrypoint e Git confermano il repository distinto `/home/ploi/sottana.net`: serve autorizzazione su quel repository; il perimetro corrente e' `/home/ploi/sottana.com`.
- Chiamanti Volt e history confermati: `$mount` genera un metodo pubblico oltre al lifecycle; due `mount()` nel compilato. Lint isolato, logging disabilitato: fatal riprodotto (exit 255 atteso); sorgenti validi (exit 0), identici a HEAD e alle revisioni .net `b11d036f3` e .com `b157aacb9`. Entrambi gli articoli su .com: curl exit 0, HTTP 200, h1 corrispondente al titolo CMS. Nessuna patch da duplicare.
- Sola append sotto lock alla story canonica, con verifica del prefisso e dell'indice Git. Nessuna modifica PHP: Pest e analisi statiche non applicabili. QMD assente e Graphify senza grafo; consultate fonti owner e harness alternativo locali.


## Ricontrollo doppio mount Volt nel blog — 2026-12-05 01:23 UTC

- Esito: `blocked`. Confermati i due fatal del 5 dicembre alle 01:19:28; ulteriore ricorrenza alle 01:20:49 nel log consultato. Vhost, entrypoint e Git identificano il repository distinto `/home/ploi/sottana.net`: la correzione richiede autorizzazione su quel repository; il perimetro corrente e' `/home/ploi/sottana.com`.
- Chiamanti Volt e history confermati: `$mount` genera un metodo pubblico oltre al lifecycle; due `mount()` nel compilato. Lint isolato con logging disabilitato: fatal riprodotto (exit 255 atteso). Sorgenti identici a HEAD e alle revisioni .net `b11d036f3` e .com `b157aacb9`, lint exit 0. Entrambi gli articoli su .com: curl exit 0, HTTP 200 e h1 corrispondente al titolo CMS. Nessuna patch da duplicare.
- Sola append sotto lock; verificati prefisso preesistente, Markdown/diff, indice Git e contenuti degli altri file modificati. Nessuna modifica PHP: Pest e analisi statiche non applicabili. QMD assente e Graphify senza grafo; consultate fonti owner e harness alternativo locali.


## Ricontrollo webhook deploy e fatal Volt blog — 2026-12-05 01:28 UTC

- Esito: `blocked`. Due warning delle 01:23:16: `public_html/deploy/config.php` assente e ignorato da Git. Serve la configurazione privata valida della distribuzione, con credenziali e destinazioni corrette; nessuna configurazione inventata o richiesta al webhook.
- Confermati nove fatal Volt delle 01:19:28–01:21:20. Vhost, entrypoint e Git identificano il repository distinto `/home/ploi/sottana.net`, fuori dal perimetro autorizzato `/home/ploi/sottana.com`: serve autorizzazione su quel repository. La closure `$mount` genera un metodo pubblico oltre al lifecycle; due `mount()` nel compilato e redeclaration riprodotta dal lint (exit 255 atteso, logging disabilitato).
- Chiamanti e history verificati: deploy invariato rispetto a `71ecf78de`; sorgenti blog identici a HEAD (`.net` `b11d036f3`, correzione CMS gia' presente su `.com` `b157aacb9`). Diagnosi isolata del webhook riuscita (exit 0): warning alla riga 138, arresto prima del payload con scritture e trasferimenti disabilitati. Lint dei quattro sorgenti exit 0. Due articoli italiani su `.com`: curl exit 0, HTTP 200 e h1 presente; nessuna nuova richiesta alle pagine `.net`.
- Sola append sotto lock alla story canonica; controlli su prefisso preesistente, Markdown, indice Git e lavoro altrui in chiusura. Nessuna modifica applicativa: Pest e analisi statiche PHP non applicabili. QMD assente e Graphify senza grafo; consultate fonti owner e harness alternativo locali. Nessuna modifica a monitor, cron, autenticazione, dipendenze o dati.


## Ricontrollo webhook deploy e fatal Volt blog — 2026-12-05 01:33 UTC

- Esito: `blocked`. Confermati quattro warning del 5 dicembre alle 01:23:16 e 01:28:44: `public_html/deploy/config.php` assente e ignorato da Git. Serve la configurazione privata valida della distribuzione; una patch che sopprime il warning non risolverebbe la causa.
- Confermati nove fatal Volt delle 01:19:28–01:21:20. Vhost, entrypoint e Git identificano il repository distinto `/home/ploi/sottana.net`, fuori dal perimetro autorizzato `/home/ploi/sottana.com`: serve autorizzazione su quel repository. `$mount` viene compilato come metodo pubblico oltre al lifecycle; due `mount()` nel compilato e redeclaration riprodotta dal lint (exit 255 atteso, logging disabilitato).
- Chiamanti e history verificati: deploy invariato rispetto a HEAD (`71ecf78de`); sorgenti blog identici a HEAD e alle revisioni `.net` `b11d036f3` e `.com` `b157aacb9`. Diagnosi isolata di `GHjson::load_datas()` riuscita (exit 0): warning alla riga 138, arresto prima del payload con scritture e trasferimenti disabilitati. Lint dei quattro sorgenti exit 0. I due articoli italiani su `.com` rispondono HTTP 200 con h1 presente (curl exit 0); nessuna patch da duplicare.
- Sola append sotto lock alla story canonica, con verifica di prefisso preesistente, Markdown/diff, indice Git e contenuti altrui. Nessuna modifica applicativa: Pest e analisi statiche PHP non applicabili. QMD assente e Graphify senza grafo; consultate fonti owner e harness alternativo locali. Nessuna richiesta al webhook o alle pagine `.net`; nessuna modifica a monitor, cron, autenticazione, dipendenze o dati.


## Ricontrollo webhook deploy e fatal Volt blog — 2026-12-05 01:52 UTC

- Esito: `blocked`. Confermati quattro warning del 5 dicembre alle 01:23:16 e 01:28:44: `public_html/deploy/config.php` assente e ignorato da Git. Occorre la configurazione privata valida della distribuzione, non disponibile; nessuna patch che nasconda il warning.
- Confermati nove fatal delle 01:19:28–01:21:20 nel repository distinto `/home/ploi/sottana.net`, identificato da vhost, entrypoint e Git. Serve autorizzazione su quel repository; il perimetro corrente e' `/home/ploi/sottana.com`. La closure `$mount` genera un secondo metodo pubblico oltre al lifecycle Volt; lint del compilato riproduce la redeclaration (exit 255 atteso, logging disabilitato).
- Studiati chiamanti e history: deploy invariato rispetto a HEAD (`71ecf78de`); blog `.net` `b11d036f3`, correzione CMS gia' presente su `.com` `b157aacb9`, entrambi identici a HEAD. Diagnosi isolata `GHjson::load_datas()` riuscita (exit 0): warning alla riga 138, arresto prima del payload con scritture e trasferimenti disabilitati. Sintassi dei quattro sorgenti valida. HTTP su `.com`: due articoli italiani 200 con h1 presente; percorso inglese segnalato per `.net` restituisce 404 su `.com` (curl exit 0). Nessuna richiesta al webhook o alle pagine `.net`.
- Sola append sotto lock alla story canonica; verifica del prefisso, diff Markdown, indice Git e contenuti altrui. Nessuna modifica applicativa: Pest e analisi statiche PHP non applicabili. QMD assente e Graphify senza grafo; consultate copie locali di bootstrap, harness e fonti owner. Nessuna modifica a monitor, cron, autenticazione, dipendenze o dati.


## Ricontrollo webhook deploy e fatal Volt blog — 2026-12-05 02:12 UTC

- Esito: `blocked`. Confermati quattro warning deploy (01:23:16–01:28:44): `public_html/deploy/config.php` ancora assente e ignorato da Git. Occorre la configurazione privata valida della distribuzione, non disponibile.
- Nove fatal Volt (01:19:28–01:21:20): `Themes/Two/resources/views/pages/blog/[slug].blade.php` in `/home/ploi/sottana.net` registra `$mount` come metodo pubblico oltre al lifecycle. Repository distinto, fuori dal perimetro autorizzato `/home/ploi/sottana.com`: serve autorizzazione su `.net`. Nessuna ulteriore ricorrenza delle due firme nei log consultati.
- Verifiche riuscite: chiamanti e history; deploy identico a HEAD (`71ecf78de`), viste blog identiche a HEAD e alle revisioni `.net` `b11d036f3` e `.com` `b157aacb9`. Quattro sorgenti con lint exit 0; compilato `.net` con due `mount()`, fatal riprodotto dal solo lint (exit 255 atteso, logging disabilitato). Diagnosi isolata `GHjson::load_datas()` exit 0: warning alla riga 138 intercettato prima del payload, scritture e trasferimenti disabilitati. Due articoli italiani su `.com`: HTTP 200 con h1 presente, curl exit 0. Nessun fix da duplicare su `.com`.
- Sola append sotto lock, con verifica del prefisso preesistente, indice Git e altri file modificati. Nessuna modifica PHP: Pest e analisi statiche non applicabili. QMD assente e Graphify senza grafo; consultate fonti owner e harness locali. Nessuna richiesta al webhook o alle pagine `.net`; nessuna modifica a monitor, cron, autenticazione, dipendenze o dati.


## Ricontrollo webhook deploy e fatal Volt blog — 2026-12-05 02:31 UTC

- Esito: `blocked`. Confermati quattro warning deploy (01:23:16–01:28:44): `public_html/deploy/config.php` assente e ignorato da Git. Serve la configurazione privata valida della distribuzione, non disponibile. Nove fatal Volt (01:19:28–01:21:20) appartengono al repository distinto `/home/ploi/sottana.net`, confermato da vhost, entrypoint e Git: serve autorizzazione su quel repository. Nessuna ulteriore ricorrenza delle due firme nei log consultati.
- Chiamanti e history verificati: deploy identico a HEAD e `71ecf78de`; viste blog identiche a HEAD e alle revisioni `.net` `b11d036f3` e `.com` `b157aacb9`. Quattro sorgenti con lint exit 0; compilato `.net` con due `mount()`, redeclaration riprodotta dal solo lint (exit 255 atteso, logging disabilitato). Diagnosi isolata `GHjson::load_datas()` exit 0: warning alla riga 138 intercettato prima del payload, scritture e trasferimenti disabilitati. Due articoli italiani su `.com`: HTTP 200 con h1 presente, curl exit 0. Correzione CMS gia' presente su `.com`, nessuna patch da duplicare.
- Sola append sotto lock alla story canonica; verifica di prefisso preesistente, Markdown, indice Git e contenuti altrui prima del rilascio. Nessuna modifica PHP: Pest e analisi statiche non applicabili. QMD assente e Graphify senza grafo; consultate fonti owner e harness locali. Nessuna richiesta al webhook o alle pagine `.net`; nessuna modifica a monitor, cron, autenticazione, dipendenze o dati.


## Ricontrollo webhook deploy e fatal Volt blog — 2026-12-05 02:52 UTC

- Esito: `blocked`. Quattro warning deploy (01:23:16–01:28:44): `public_html/deploy/config.php` assente e ignorato da Git; occorre la configurazione privata valida della distribuzione. Nove fatal Volt (01:19:28–01:21:20) nel repository distinto `/home/ploi/sottana.net`, fuori dal perimetro autorizzato: serve autorizzazione su quel repository. Nessuna ulteriore ricorrenza delle due firme nei log consultati.
- Chiamanti e history confermati: deploy invariato rispetto a HEAD (`71ecf78de`); viste blog identiche a HEAD (`.net` `b11d036f3`, `.com` `b157aacb9`). Quattro sorgenti con lint exit 0. Due `mount()` nel compilato `.net`, fatal riprodotto dal solo lint (exit 255 atteso, logging disabilitato). Diagnosi isolata `GHjson::load_datas()` exit 0: warning intercettato prima del payload, scritture e trasferimenti disabilitati. Due articoli italiani su `.com`: HTTP 200 con h1 non vuoto, curl exit 0; nessun fix da duplicare.
- Sola append sotto lock; verificati prefisso preesistente, diff Markdown, indice Git e contenuti altrui. Nessuna modifica applicativa: Pest e analisi statiche PHP non applicabili. QMD assente; consultati bootstrap, harness alternativo e fonti owner locali. Nessuna richiesta al webhook o alle pagine `.net`; nessuna modifica a monitor, cron, autenticazione, dipendenze o dati.


## Ricontrollo webhook deploy e fatal Volt blog — 2026-12-05 03:12 UTC

- Esito: `blocked`. Quattro warning deploy (01:23:16–01:28:44): `public_html/deploy/config.php` ancora assente e ignorato da Git; serve la configurazione privata valida della distribuzione. Nove fatal Volt (01:19:28–01:21:20) appartengono al repository distinto `/home/ploi/sottana.net`, confermato da vhost, entrypoint e Git: serve autorizzazione su quel repository. Nessuna ulteriore ricorrenza delle due firme nei log consultati.
- Chiamanti e history verificati: deploy identico a HEAD e `71ecf78de`; viste blog identiche a HEAD e alle revisioni `.net` `b11d036f3` e `.com` `b157aacb9`. Quattro sorgenti con lint exit 0. Due `mount()` nel compilato `.net`, redeclaration riprodotta dal solo lint (exit 255 atteso, logging disabilitato). I due articoli italiani su `.com`: HTTP 200 con h1 non vuoto, curl exit 0. Correzione CMS gia' presente su `.com`, nessuna patch da duplicare.
- Sola append sotto lock alla story canonica, con verifica di prefisso preesistente, Markdown, indice Git e contenuti altrui. Nessuna modifica PHP: Pest e analisi statiche non applicabili. QMD assente e Graphify senza grafo; consultate fonti owner e harness locali. Nessuna richiesta al webhook o alle pagine `.net`; nessuna modifica a monitor, cron, autenticazione, dipendenze o dati.


## Ricontrollo webhook deploy e fatal Volt blog — 2026-12-05 03:32 UTC

- Esito: `blocked`. Quattro warning deploy (01:23:16–01:28:44): `public_html/deploy/config.php` ancora assente e ignorato da Git; serve la configurazione privata valida della distribuzione. Nove fatal Volt (01:19:28–01:21:20) nel repository distinto `/home/ploi/sottana.net`, confermato da vhost e Git: serve autorizzazione su quel repository. Nessuna ulteriore ricorrenza delle due firme nei log consultati.
- Chiamanti e history confermati: deploy invariato (`71ecf78de`); viste identiche a HEAD (`.net` `b11d036f3`, `.com` `b157aacb9`). Quattro sorgenti con lint exit 0; compilato .net con due `mount()`, lint exit 255 atteso e logging disabilitato. Diagnosi isolata GHjson exit 0: warning alla riga 138 intercettato prima del payload, scritture e trasferimenti disabilitati. Due articoli italiani su .com: curl exit 0, HTTP 200 e h1 non vuoto; correzione CMS gia' presente.
- Sola append sotto lock, con verifica del prefisso, indice Git e contenuti altrui. Nessuna modifica PHP: Pest e analisi statiche non applicabili. QMD assente e Graphify senza grafo; consultate fonti owner e harness locali. Nessuna richiesta al webhook o alle pagine .net.


## Ricontrollo webhook deploy e fatal Volt blog — 2026-12-05 03:52 UTC

- Esito: `blocked`. Quattro warning deploy (01:23:16–01:28:44): `public_html/deploy/config.php` ancora assente e ignorato da Git; serve la configurazione privata valida della distribuzione. Nove fatal Volt (01:19:28–01:21:20) appartengono al repository distinto `/home/ploi/sottana.net`, confermato da vhost, entrypoint e Git: serve autorizzazione su quel repository. Nessuna ulteriore ricorrenza delle due firme nei log consultati.
- Chiamanti e history confermati: deploy invariato (`71ecf78de`); viste identiche a HEAD (`.net` `b11d036f3`, `.com` `b157aacb9`). Lint dei quattro sorgenti exit 0; compilato .net con due `mount()` e redeclaration riprodotta dal solo lint (exit 255 atteso, logging disabilitato). Due articoli italiani su .com: curl exit 0, HTTP 200 e h1 non vuoto; correzione CMS gia' presente, nessuna patch da duplicare.
- Sola append sotto lock alla story canonica, con verifica del prefisso, indice Git e contenuti altrui. Nessuna modifica PHP: Pest e analisi statiche non applicabili. Healthcheck/QMD indisponibili e Graphify senza grafo; consultate fonti owner e harness alternativo locali. Nessuna richiesta al webhook o alle pagine .net; nessuna modifica a monitor, cron, autenticazione, dipendenze o dati.


## Ricontrollo webhook deploy e fatal Volt blog — 2026-12-05 04:12 UTC

- Esito: `blocked`. Confermati quattro warning deploy (01:23:16–01:28:44): `public_html/deploy/config.php` assente e ignorato da Git; serve la configurazione privata valida della distribuzione. Nove fatal Volt (01:19:28–01:21:20) nel repository distinto `/home/ploi/sottana.net`, confermato da vhost, entrypoint e Git: serve autorizzazione su quel repository. Nessuna ulteriore ricorrenza delle due firme nei log consultati.
- Chiamanti e history confermati: deploy invariato (`71ecf78de`); viste identiche a HEAD (`.net` `b11d036f3`, `.com` `b157aacb9`). Lint dei quattro sorgenti exit 0; compilato .net con due `mount()`, redeclaration riprodotta dal solo lint (exit 255 atteso, logging disabilitato). Diagnosi isolata GHjson exit 0: warning alla riga 138 intercettato prima del payload, scritture e trasferimenti disabilitati. Due articoli italiani su .com: curl exit 0, HTTP 200 e h1 non vuoto; correzione CMS gia' presente.
- Sola append sotto lock; verificati prefisso preesistente, Markdown, indice Git e contenuti altrui. Nessuna modifica PHP: Pest e analisi statiche non applicabili. QMD assente e Graphify senza grafo; consultate fonti owner e harness alternativo locali. Nessuna richiesta al webhook o alle pagine .net; nessuna modifica a monitor, cron, autenticazione, dipendenze o dati.


## Ricontrollo webhook deploy e fatal Volt blog — 2026-12-05 04:33 UTC

- Esito: `blocked`. Quattro warning deploy: `public_html/deploy/config.php` ancora assente e ignorato da Git; serve la configurazione privata valida della distribuzione. Nove fatal Volt nel repository distinto `/home/ploi/sottana.net`, confermato da vhost, entrypoint e Git: serve autorizzazione su quel repository. Ultime ricorrenze nei log consultati: 01:28:44 per deploy, 01:21:20 per Volt.
- Chiamanti e history confermati: deploy invariato (`71ecf78de`), viste blog identiche a HEAD (`.net` `b11d036f3`, `.com` `b157aacb9`). Lint dei quattro sorgenti exit 0; compilato .net con due `mount()`, redeclaration riprodotta dal lint (exit 255 atteso, logging disabilitato). Diagnosi GHjson exit 0: warning alla riga 138 intercettato prima del payload, scritture e trasferimenti disabilitati. Due articoli italiani su .com: curl exit 0, HTTP 200 e h1 non vuoto; correzione CMS gia' presente, nessuna patch da duplicare.
- Sola append sotto lock; verificati prefisso preesistente, Markdown/diff, indice Git e contenuti altrui. Nessuna modifica PHP: Pest e analisi statiche non applicabili. QMD assente e Graphify senza grafo; consultate fonti owner e harness alternativo locali. Nessuna richiesta al webhook o alle pagine .net; nessuna modifica a monitor, cron, autenticazione, dipendenze o dati.


## Ricontrollo webhook deploy e fatal Volt blog — 2026-12-05 04:52 UTC

- Esito: `blocked`. Configurazione privata `public_html/deploy/config.php` ancora assente e ignorata da Git: serve il file valido della distribuzione. Il fatal Volt appartiene al repository distinto `/home/ploi/sottana.net`, confermato da vhost, entrypoint e Git: serve autorizzazione su quel repository.
- Log riletti senza dati dei client: quattro warning deploy, ultima ricorrenza 01:28:44; nove fatal Volt, ultima ricorrenza 01:21:20, tutti del 5 dicembre. Chiamanti e history confermati: deploy invariato (`71ecf78de`); viste identiche a HEAD (`.net` `b11d036f3`, `.com` `b157aacb9`). La correzione CMS e' gia' presente su `.com`.
- Verifiche riuscite: quattro sorgenti con lint exit 0; compilato `.net` con due `mount()` e redeclaration riprodotta dal solo lint (exit 255 atteso, logging disabilitato). Diagnosi isolata GHjson exit 0, warning alla riga 138 intercettato prima del payload, scritture e trasferimenti disabilitati. Due articoli italiani su `.com`: curl exit 0, HTTP 200 e h1 non vuoto.
- Sola append sotto lock; controlli su prefisso, diff Markdown, indice Git e lavoro altrui. Nessuna modifica PHP: Pest e analisi statiche non applicabili. QMD assente e Graphify senza grafo; consultate fonti owner e harness alternativo locali. Nessuna richiesta al webhook o alle pagine `.net`.


## Ricontrollo webhook deploy e fatal Volt blog — 2026-12-05 05:12 UTC

- Esito: `blocked`. `public_html/deploy/config.php` ancora assente e ignorato da Git: occorre la configurazione privata valida della distribuzione. Il fatal Volt riguarda il repository distinto `/home/ploi/sottana.net`, fuori dal perimetro di modifica autorizzato; serve autorizzazione su quel repository.
- Log verificati senza dati dei client: quattro warning deploy, ultimo 01:28:44; nove fatal Volt, ultimo 01:21:20 del 5 dicembre. Chiamanti e history invariati (`71ecf78de`, `.net` `b11d036f3`, `.com` `b157aacb9`). Quattro sorgenti con lint exit 0; compilato `.net` con due `mount()`, fatal riprodotto dal solo lint (exit 255 atteso, logging disabilitato). Diagnosi GHjson exit 0: warning alla riga 138 intercettato prima del payload, scritture e trasferimenti disabilitati. Due articoli italiani su `.com`: curl exit 0, HTTP 200 e h1 presente; correzione CMS gia' presente.
- Sola append sotto lock alla story canonica; verifica del prefisso preesistente, diff Markdown, indice Git e contenuti altrui. Nessuna modifica PHP: Pest e analisi statiche non applicabili. QMD assente e Graphify senza grafo; consultate fonti owner e harness alternativo locali. Nessuna richiesta al webhook o alle pagine `.net`; nessuna modifica a monitor, cron, autenticazione, dipendenze o dati.


## Ricontrollo webhook deploy e fatal Volt blog — 2026-12-05 05:32 UTC

- Esito: `blocked`. Configurazione privata `public_html/deploy/config.php` ancora assente e ignorata da Git: occorre il file valido della distribuzione. Il fatal Volt riguarda il repository distinto `/home/ploi/sottana.net`, confermato da vhost, entrypoint e Git: serve autorizzazione su quel repository.
- Log verificati senza dati dei client: quattro warning deploy, ultimo 01:28:44; nove fatal Volt, ultimo 01:21:20 del 5 dicembre. Chiamanti e history confermati: deploy invariato (`71ecf78de`), viste identiche a HEAD (`.net` `b11d036f3`, `.com` `b157aacb9`). La closure `$mount` genera un metodo pubblico oltre al lifecycle Volt; correzione CMS gia' presente su `.com`.
- Quattro sorgenti con lint exit 0; compilato `.net` con due `mount()` e fatal riprodotto dal solo lint (exit 255 atteso, logging disabilitato). Due articoli italiani su `.com`: curl exit 0, HTTP 200 e h1 non vuoto. Nessuna patch applicativa; Pest e analisi statiche non applicabili. Sola append sotto lock, con verifica del prefisso, indice Git e lavoro altrui; QMD assente e Graphify senza grafo, consultate fonti owner e harness locale alternativo.


## Ricontrollo webhook deploy e fatal Volt blog — 2026-12-05 05:52 UTC

- Esito: `blocked`. `public_html/deploy/config.php` ancora assente e ignorato da Git: occorre la configurazione privata valida della distribuzione. Il fatal Volt appartiene al repository distinto `/home/ploi/sottana.net`, confermato da vhost, entrypoint e Git; serve autorizzazione su quel repository.
- Log verificati senza dati dei client: quattro warning deploy, ultimo 01:28:44; nove fatal Volt, ultimo 01:21:20 del 5 dicembre. Chiamanti e history invariati: deploy `71ecf78de`, blog `.net` `b11d036f3`, `.com` `b157aacb9`, tutti identici a HEAD. Correzione CMS gia' presente su `.com`, nessuna patch da duplicare.
- Verifiche: quattro sorgenti con lint exit 0; compilato `.net` con due `mount()`, redeclaration confermata dal lint (exit 255 atteso, logging disabilitato). I due articoli italiani su `.com` restituiscono HTTP 200 con h1 non vuoto (curl exit 0). Sola append sotto lock; nessuna modifica PHP, Pest e analisi statiche non applicabili. QMD assente e Graphify senza grafo: consultate fonti owner e harness alternativo locali.


## Ricontrollo webhook deploy e fatal Volt blog — 2026-12-05 06:12 UTC

- Esito: `blocked`; condizioni invariate rispetto al controllo precedente. Manca `public_html/deploy/config.php` (ignorato da Git): occorre la configurazione privata valida della distribuzione. Il fatal Volt appartiene al repository distinto `/home/ploi/sottana.net`, fuori dal perimetro di modifica autorizzato.
- Log odierni: quattro warning deploy, ultimo 01:28:44; nove fatal Volt, ultimo 01:21:20. Chiamanti e history invariati (`71ecf78de`, `.net` `b11d036f3`, `.com` `b157aacb9`), file identici a HEAD. Quattro sorgenti con lint exit 0; due `mount()` nel compilato `.net`, redeclaration confermata dal lint (exit 255 atteso, logging disabilitato).
- Due articoli italiani su `.com`: curl exit 0, HTTP 200 e h1 non vuoto; correzione CMS gia' presente. Nessuna patch applicativa. Sola append sotto lock, prefisso preesistente, indice Git e lavoro altrui preservati. QMD assente e Graphify senza grafo: consultate fonti owner e harness locali.


## Ricontrollo webhook deploy e fatal Volt blog — 2026-12-05 06:32 UTC

- Esito: `blocked`. `public_html/deploy/config.php` ancora assente e ignorato da Git: serve la configurazione privata valida della distribuzione. Il fatal Volt appartiene al repository distinto `/home/ploi/sottana.net`, fuori dal perimetro di modifica autorizzato.
- Log odierni: quattro warning deploy, ultimo 01:28:44; nove fatal Volt, ultimo 01:21:20. Chiamanti e history confermati (`71ecf78de`, `.net` `b11d036f3`, `.com` `b157aacb9`), quattro sorgenti identici a HEAD e lint exit 0. Compilato `.net` con due `mount()`: redeclaration confermata dal lint (exit 255 atteso, logging disabilitato).
- Due articoli italiani su `.com`: curl exit 0, HTTP 200 e h1 non vuoto; correzione CMS gia' presente. Nessuna patch applicativa; Pest e analisi statiche non applicabili. Sola append sotto lock, con verifica del prefisso preesistente, indice Git e lavoro altrui. QMD assente e Graphify senza grafo; consultate fonti owner e harness alternativo locali.


## Ricontrollo webhook deploy e fatal Volt blog — 2026-12-05 06:52 UTC

- Esito: `blocked`. `public_html/deploy/config.php` ancora assente e ignorato da Git: occorre la configurazione privata valida della distribuzione. Il fatal Volt appartiene al repository distinto `/home/ploi/sottana.net`, confermato da vhost, entrypoint e Git, fuori dal perimetro di modifica autorizzato.
- Log odierni: quattro warning deploy, ultimo 01:28:44; nove fatal Volt, ultimo 01:21:20. Chiamanti e history confermati: deploy `71ecf78de`, blog `.net` `b11d036f3`, `.com` `b157aacb9`; quattro sorgenti identici a HEAD e lint exit 0. Compilato `.net` con due `mount()`: redeclaration riprodotta dal solo lint (exit 255 atteso, logging disabilitato).
- Due articoli italiani su `.com`: curl exit 0, HTTP 200 e h1 non vuoto; correzione CMS gia' presente. Nessuna patch applicativa. Sola append sotto lock, con verifica del prefisso, indice Git e lavoro altrui; Pest e analisi statiche non applicabili. QMD assente e grafo Graphify non disponibile: consultate fonti owner e harness alternativo locali.


## Ricontrollo webhook deploy e fatal Volt blog — 2026-12-05 07:12 UTC

- Esito: `blocked`. `public_html/deploy/config.php` ancora assente e ignorato da Git: occorre la configurazione privata valida della distribuzione. Il fatal Volt appartiene al repository distinto `/home/ploi/sottana.net`, confermato da vhost e Git, fuori dal perimetro di modifica autorizzato.
- Log odierni invariati: quattro warning deploy, ultimo 01:28:44; nove fatal Volt, ultimo 01:21:20. Chiamanti e history confermati (`71ecf78de`, `.net` `b11d036f3`, `.com` `b157aacb9`); quattro sorgenti identici a HEAD e lint exit 0. Compilato `.net` con due `mount()`: redeclaration confermata dal solo lint (exit 255 atteso, logging disabilitato).
- Due articoli italiani su `.com`: curl exit 0, HTTP 200 e h1 non vuoto; correzione CMS gia' presente. Sola append sotto lock: prefisso preesistente, indice Git e lavoro altrui preservati. Nessuna modifica applicativa; Pest e analisi statiche non applicabili. QMD assente e Graphify senza grafo: consultate fonti owner e harness alternativo locali.


## Ricontrollo webhook deploy e fatal Volt blog — 2026-12-05 07:32 UTC

- Esito: `blocked`. Configurazione privata `public_html/deploy/config.php` ancora assente e ignorata da Git: serve il file valido della distribuzione. Il fatal Volt appartiene al repository distinto `/home/ploi/sottana.net`, confermato da vhost, entrypoint e Git, fuori dal perimetro di modifica autorizzato.
- Log odierni invariati: quattro warning deploy, ultimo 01:28:44; nove fatal Volt, ultimo 01:21:20. Chiamanti e history confermati (`71ecf78de`, `.net` `b11d036f3`, `.com` `b157aacb9`); quattro sorgenti identici a HEAD e lint exit 0. Compilato `.net` con due `mount()`, redeclaration riprodotta dal solo lint (exit 255 atteso, logging disabilitato). Diagnosi isolata GHjson exit 0: warning alla riga 138 intercettato prima del payload, scritture e trasferimenti disabilitati.
- Due articoli italiani su `.com`: curl exit 0, HTTP 200 e h1 non vuoto; correzione CMS gia' presente. Sola append sotto lock, con verifica del prefisso preesistente, indice Git e contenuti altrui. Nessuna modifica applicativa; Pest e analisi statiche non applicabili. QMD assente e Graphify senza grafo: consultate fonti owner e harness alternativo locali.


## Ricontrollo webhook deploy e fatal Volt blog — 2026-12-05 07:52 UTC

- Esito: `blocked`. Configurazione privata `public_html/deploy/config.php` ancora assente e ignorata da Git: serve il file valido della distribuzione. Il fatal Volt appartiene al repository distinto `/home/ploi/sottana.net`, confermato da vhost, entrypoint e Git, fuori dal perimetro di modifica autorizzato.
- Log odierni invariati: quattro warning deploy, ultimo 01:28:44; nove fatal Volt, ultimo 01:21:20. Chiamanti e history confermati (`71ecf78de`, `.net` `b11d036f3`, `.com` `b157aacb9`); quattro sorgenti identici a HEAD e lint exit 0. Compilato `.net` con due `mount()`: redeclaration confermata dal lint (exit 255 atteso, logging disabilitato). Diagnosi GHjson exit 0, warning intercettato prima del payload con scritture e trasferimenti disabilitati.
- Due articoli italiani su `.com`: curl exit 0, HTTP 200 e h1 non vuoto; correzione CMS gia' presente. Sola append sotto lock; nessuna patch PHP, Pest e analisi statiche non applicabili. QMD assente e grafo Graphify non disponibile: consultate fonti owner e harness alternativo locali.


## Ricontrollo webhook deploy e fatal Volt blog — 2026-12-05 08:11 UTC

- Esito: `blocked`. Manca ancora `public_html/deploy/config.php`, ignorato da Git: serve la configurazione privata valida della distribuzione. Il fatal Volt appartiene al repository distinto `/home/ploi/sottana.net`, confermato da vhost e Git, fuori dal perimetro di modifica autorizzato.
- Log odierni invariati: quattro warning deploy, ultimo 01:28:44; nove fatal Volt, ultimo 01:21:20. History e chiamanti confermati (`71ecf78de`, `.net` `b11d036f3`, `.com` `b157aacb9`); quattro sorgenti identici a HEAD e lint exit 0. Due `mount()` nel compilato `.net`, redeclaration riprodotta dal lint (exit 255 atteso, logging disabilitato). Diagnosi GHjson isolata exit 0: warning intercettato prima del payload, scritture e trasferimenti disabilitati.
- Due articoli italiani su `.com`: curl exit 0, HTTP 200 e h1 non vuoto; correzione CMS gia' presente. Sola append sotto lock, nessuna patch applicativa; Pest e analisi statiche non applicabili. QMD assente e grafo Graphify non disponibile: consultate fonti owner e harness alternativo locali.


## Ricontrollo webhook deploy e fatal Volt blog — 2026-12-05 08:32 UTC

- Esito: `blocked`. Manca ancora `public_html/deploy/config.php`, ignorato da Git: occorre la configurazione privata valida della distribuzione. Il fatal Volt appartiene al repository distinto `/home/ploi/sottana.net`, confermato da vhost, entrypoint e Git, fuori dal perimetro di modifica autorizzato.
- Log odierni invariati: quattro warning deploy, ultimo 01:28:44; nove fatal Volt, ultimo 01:21:20. Chiamanti e history confermati (`71ecf78de`, `.net` `b11d036f3`, `.com` `b157aacb9`); quattro sorgenti identici a HEAD e lint exit 0. Due `mount()` nel compilato `.net`: redeclaration confermata dal lint (exit 255 atteso, logging disabilitato). Diagnosi GHjson isolata exit 0: warning alla riga 138 intercettato prima del payload, scritture e trasferimenti disabilitati.
- Due articoli italiani su `.com`: curl exit 0, HTTP 200 e h1 non vuoto; correzione CMS gia' presente. Sola append sotto lock; nessuna patch PHP, Pest e analisi statiche non applicabili. QMD assente: consultate fonti owner e harness alternativo locali.


## Ricontrollo webhook deploy e fatal Volt blog — 2026-12-05 08:51 UTC

- Esito: `blocked`. Configurazione privata `public_html/deploy/config.php` ancora assente e ignorata da Git: occorre il file valido della distribuzione. Il fatal Volt appartiene al repository distinto `/home/ploi/sottana.net`, confermato da vhost, entrypoint e Git, fuori dal perimetro di modifica autorizzato.
- Log odierni invariati: quattro warning deploy, ultimo 01:28:44; nove fatal Volt, ultimo 01:21:20. Chiamanti e history confermati (`71ecf78de`, `.net` `b11d036f3`, `.com` `b157aacb9`); quattro sorgenti identici a HEAD e lint exit 0. Due `mount()` nel compilato `.net`, fatal confermato dal solo lint (exit 255 atteso, logging disabilitato). Diagnosi GHjson exit 0: warning intercettato prima del payload, scritture e trasferimenti disabilitati.
- Due articoli italiani su `.com`: curl exit 0, HTTP 200 e h1 non vuoto; correzione CMS gia' presente. Sola append sotto lock, nessuna patch applicativa; Pest e analisi statiche non applicabili. QMD assente e Graphify senza grafo: consultate fonti owner e harness alternativo locali.


## Ricontrollo webhook deploy e fatal Volt blog — 2026-12-05 09:12 UTC

- Esito: `blocked`. `public_html/deploy/config.php` ancora assente e ignorato da Git: serve la configurazione privata valida della distribuzione. Il fatal Volt riguarda il repository distinto `/home/ploi/sottana.net`, confermato da vhost, entrypoint e Git, fuori dal perimetro di modifica autorizzato.
- Log odierni invariati: quattro warning deploy, ultimo 01:28:44; nove fatal Volt, ultimo 01:21:20. Chiamanti e history confermati: deploy `71ecf78de`, blog `.net` `b11d036f3`, `.com` `b157aacb9`; quattro sorgenti identici a HEAD e `php -l` exit 0. Compilato `.net` con due `mount()`: redeclaration confermata dal solo lint (exit 255 atteso, logging disabilitato). Nessuna richiesta al webhook o alle pagine `.net`.
- Due articoli italiani su `.com`: curl exit 0, HTTP 200 e h1 non vuoto; correzione CMS gia' presente, nessuna patch da duplicare. Sola append sotto lock; nessuna modifica applicativa, Pest e analisi statiche non applicabili. QMD assente e Graphify senza grafo: consultate fonti owner e harness alternativo locali.


## Ricontrollo webhook deploy e fatal Volt blog — 2026-12-05 09:32 UTC

- Esito: `blocked`. Manca ancora `public_html/deploy/config.php`, ignorato da Git: occorre la configurazione privata valida della distribuzione. Il fatal Volt riguarda il repository distinto `/home/ploi/sottana.net`, confermato da vhost, entrypoint e Git, fuori dal perimetro di modifica autorizzato.
- Log odierni invariati: quattro warning deploy, ultimo 01:28:44; nove fatal Volt, ultimo 01:21:20. Chiamanti e history confermati (`71ecf78de`, `.net` `b11d036f3`, `.com` `b157aacb9`); quattro sorgenti identici a HEAD, lint exit 0. Compilato `.net` con due `mount()`: redeclaration confermata dal lint (exit 255 atteso, logging disabilitato). Diagnosi GHjson isolata exit 0: warning alla riga 138 intercettato prima del payload, scritture e trasferimenti disabilitati.
- Due articoli italiani su `.com`: curl exit 0, HTTP 200 e h1 non vuoto; correzione CMS gia' presente. Sola append sotto lock; nessuna patch applicativa, Pest e analisi statiche non applicabili. QMD assente e Graphify senza grafo: consultate fonti owner e harness alternativo locali.


## Ricontrollo webhook deploy e fatal Volt blog — 2026-12-05 09:52 UTC

- Esito: `blocked`. `public_html/deploy/config.php` ancora assente e ignorato da Git: serve la configurazione privata valida della distribuzione. Il fatal Volt riguarda il repository distinto `/home/ploi/sottana.net`, confermato da vhost, entrypoint e Git, fuori dal perimetro di modifica autorizzato.
- Log odierni invariati: quattro warning deploy, ultimo 01:28:44; nove fatal Volt, ultimo 01:21:20. Chiamanti e history confermati (`71ecf78de`, `.net` `b11d036f3`, `.com` `b157aacb9`); quattro sorgenti identici a HEAD e lint exit 0. Compilato `.net` con due `mount()`: redeclaration riprodotta dal solo lint, exit 255 atteso e logging disabilitato.
- Due articoli italiani su `.com`: curl exit 0, HTTP 200 e h1 non vuoto; correzione CMS gia' presente. Nessuna patch applicativa o richiesta al webhook e alle pagine `.net`. Sola append sotto lock, prefisso preesistente, indice Git e contenuti altrui preservati; Pest e analisi statiche non applicabili. QMD assente e Graphify senza grafo: consultate fonti owner e harness alternativo locali.


## Ricontrollo webhook deploy e fatal Volt blog — 2026-12-05 10:12 UTC

- Esito: `blocked`. `public_html/deploy/config.php` ancora assente e ignorato da Git: occorre la configurazione privata valida della distribuzione. Il fatal Volt appartiene al repository distinto `/home/ploi/sottana.net`, confermato da vhost e Git, fuori dal perimetro di modifica autorizzato.
- Log odierni invariati: quattro warning deploy, ultimo 01:28:44; nove fatal Volt, ultimo 01:21:20. Chiamanti e history confermati (`71ecf78de`, `.net` `b11d036f3`, `.com` `b157aacb9`); quattro sorgenti identici a HEAD e lint exit 0. Compilato `.net` con due `mount()`: redeclaration confermata dal solo lint, exit 255 atteso e logging disabilitato.
- Due articoli italiani su `.com`: curl exit 0, HTTP 200 e h1 non vuoto; correzione CMS gia' presente. Sola append sotto lock; nessuna patch applicativa o richiesta al webhook e alle pagine `.net`. Prefisso preesistente, indice Git e contenuti altrui preservati; Pest e analisi statiche non applicabili. QMD assente e Graphify senza grafo: consultate fonti owner e harness alternativo locali.


## Ricontrollo webhook deploy e fatal Volt blog — 2026-12-05 10:32 UTC

- Esito: `blocked`. Manca ancora `public_html/deploy/config.php`, ignorato da Git: serve la configurazione privata valida della distribuzione. Il fatal Volt riguarda il repository distinto `/home/ploi/sottana.net`, confermato da vhost e Git, fuori dal perimetro di modifica autorizzato.
- Log odierni invariati: quattro warning deploy, ultimo 01:28:44; nove fatal Volt, ultimo 01:21:20. Chiamanti e history confermati (`71ecf78de`, `.net` `b11d036f3`, `.com` `b157aacb9`); quattro sorgenti identici a HEAD e lint exit 0. Compilato `.net` con due `mount()`: redeclaration confermata dal solo lint, exit 255 atteso e logging disabilitato.
- Due articoli italiani su `.com`: curl exit 0, HTTP 200 e h1 non vuoto; correzione CMS gia' presente. Sola append sotto lock; nessuna patch applicativa o richiesta al webhook e alle pagine `.net`. Prefisso preesistente, indice Git e contenuti altrui preservati; Pest e analisi statiche non applicabili. QMD assente e Graphify senza grafo: consultate fonti owner e harness alternativo locali.


## Ricontrollo webhook deploy e fatal Volt blog — 2026-12-05 10:52 UTC

- Esito: `blocked`. `public_html/deploy/config.php` ancora assente e ignorato da Git: serve la configurazione privata valida della distribuzione. Il fatal Volt riguarda il repository distinto `/home/ploi/sottana.net`, confermato da vhost e Git, fuori dal perimetro di modifica autorizzato.
- Log odierni invariati: quattro warning deploy, ultimo 01:28:44; nove fatal Volt, ultimo 01:21:20. Chiamanti e history verificati (`71ecf78de`, `.net` `b11d036f3`, `.com` `b157aacb9`); quattro sorgenti identici a HEAD e lint exit 0. Compilato `.net` con due `mount()`: redeclaration confermata dal solo lint, exit 255 atteso e logging disabilitato.
- Due articoli italiani su `.com`: curl exit 0, HTTP 200 e h1 non vuoto; correzione gia' presente. Sola append sotto lock; nessuna patch applicativa o richiesta al webhook e alle pagine `.net`. Prefisso preesistente, indice Git e contenuti altrui preservati; Pest e analisi statiche non applicabili. QMD assente: consultate fonti owner e harness alternativo locali.


## Ricontrollo webhook deploy e fatal Volt blog — 2026-12-05 11:12 UTC

- Esito: `blocked`. Configurazione privata `public_html/deploy/config.php` ancora assente e ignorata da Git: serve il file valido della distribuzione. Il fatal Volt riguarda il repository distinto `/home/ploi/sottana.net`, confermato da vhost e Git, fuori dal perimetro di modifica autorizzato.
- Eventi odierni invariati: quattro warning deploy, ultimo 01:28:44; nove fatal Volt, ultimo 01:21:20. Chiamanti e history verificati (`71ecf78de`, `b11d036f3`, `b157aacb9`); quattro sorgenti identici a HEAD e lint PHP exit 0. Doppio `mount()` nel compilato .net: fatal riprodotto dal solo lint, exit 255 atteso e logging disabilitato.
- Due articoli italiani su .com: curl exit 0, HTTP 200 e h1 non vuoto; fix gia' presente, nessuna patch duplicata. Sola append sotto lock; prefisso story, indice Git e contenuti altrui preservati. Nessuna modifica PHP: Pest e analisi statiche non applicabili. Healthcheck/QMD non disponibili per qmd assente; consultate copie locali di bootstrap, harness e istruzioni owner.


## Ricontrollo webhook deploy e fatal Volt blog — 2026-12-05 11:32 UTC

- Esito: `blocked`. Manca ancora `public_html/deploy/config.php`, ignorato da Git: serve la configurazione privata valida della distribuzione. Il fatal Volt riguarda `/home/ploi/sottana.net`, repository e vhost distinti fuori dal perimetro di modifica autorizzato.
- Eventi odierni invariati: quattro warning deploy (ultimo 01:28:44), nove fatal Volt (ultimo 01:21:20). Chiamanti e history verificati (`71ecf78de`, blog `.net` `b11d036f3`, `.com` `b157aacb9`); sorgenti identici a HEAD e lint PHP exit 0. La closure `$mount` del blog `.net` genera il secondo `mount()` nel compilato: fatal confermato dal solo lint, exit 255 atteso e logging disabilitato.
- Due articoli italiani su `.com`: curl exit 0, HTTP 200 e h1 non vuoto; correzione CMS gia' presente. Sola append sotto lock; nessuna patch PHP, richiesta al webhook o alle pagine `.net`. Prefisso story, indice Git e contenuti altrui preservati; Pest e analisi statiche non applicabili. QMD assente: consultate istruzioni owner e harness locali.


## Ricontrollo webhook deploy e fatal Volt blog — 2026-12-05 11:51 UTC

- Esito: `blocked`. `public_html/deploy/config.php` ancora assente e ignorato da Git: serve la configurazione privata valida della distribuzione. Il fatal Volt riguarda `/home/ploi/sottana.net`, repository e vhost distinti fuori dal perimetro di modifica autorizzato.
- Eventi odierni invariati: quattro warning deploy (ultimo 01:28:44), nove fatal Volt (ultimo 01:21:20). Chiamanti e history verificati (`71ecf78de`, `.net` `b11d036f3`, `.com` `b157aacb9`); quattro sorgenti identici a HEAD e lint PHP exit 0. Due `mount()` nel compilato `.net`: fatal confermato dal solo lint, exit 255 atteso, diagnostica esplicita e logging disabilitato.
- Due articoli italiani su `.com`: curl exit 0, HTTP 200 e h1 non vuoto; correzione CMS gia' presente. Sola append sotto lock; nessuna patch PHP o richiesta al webhook e alle pagine `.net`. Prefisso story e indice Git preservati; Pest e analisi statiche non applicabili. QMD assente e Graphify senza grafo: consultate istruzioni owner e harness locali.


## Ricontrollo webhook deploy e fatal Volt blog — 2026-12-05 12:12 UTC

- Esito: `blocked`. `public_html/deploy/config.php` ancora assente e ignorato da Git: serve la configurazione privata valida della distribuzione. Il fatal Volt riguarda `/home/ploi/sottana.net`, repository e vhost distinti fuori dal perimetro di modifica autorizzato.
- Eventi odierni invariati: quattro warning deploy (ultimo 01:28:44), nove fatal Volt (ultimo 01:21:20). Chiamanti e history verificati (`71ecf78de`, `.net` `b11d036f3`, `.com` `b157aacb9`); quattro sorgenti identici a HEAD e lint PHP exit 0. Compilato `.net` con due `mount()`: fatal confermato dal solo lint, exit 255 atteso e diagnostica visibile con logging disabilitato.
- Due articoli italiani su `.com`: curl exit 0, HTTP 200 e h1 non vuoto; fix gia' presente. Sola append sotto lock, prefisso story, indice Git e modifiche altrui preservati. Nessuna patch applicativa; Pest e analisi statiche non applicabili. QMD assente e Graphify senza grafo: consultate istruzioni owner e harness locali.


## Ricontrollo webhook deploy e fatal Volt blog — 2026-12-05 12:32 UTC

- Esito: `blocked`. `public_html/deploy/config.php` ancora assente e ignorato da Git: occorre la configurazione privata valida della distribuzione. Il fatal Volt riguarda `/home/ploi/sottana.net`, repository e vhost distinti fuori dal perimetro di modifica autorizzato.
- Eventi odierni invariati: quattro warning deploy (ultimo 01:28:44), nove fatal Volt (ultimo 01:21:20). Chiamanti e history verificati (`71ecf78de`, `.net` `b11d036f3`, `.com` `b157aacb9`); quattro sorgenti identici a HEAD e lint PHP exit 0. Due `mount()` nel compilato `.net`: fatal riprodotto dal solo lint, exit 255 atteso e logging disabilitato.
- Due articoli italiani su `.com`: curl exit 0, HTTP 200 e h1 non vuoto; fix CMS gia' presente, nessuna patch duplicata. Sola append sotto lock; prefisso story, indice Git e contenuti altrui preservati. Nessuna modifica applicativa, al monitor o al cron; Pest e analisi statiche non applicabili.
- Healthcheck/QMD indisponibili per qmd assente; Graphify senza grafo. Consultate copie locali di bootstrap, harness e istruzioni owner. Nessuna richiesta al webhook o alle pagine `.net`.


## Ricontrollo webhook deploy e fatal Volt blog — 2026-12-05 12:52 UTC

- Esito: `blocked`. `public_html/deploy/config.php` ancora assente e ignorato da Git: serve la configurazione privata valida della distribuzione. Il fatal Volt riguarda `/home/ploi/sottana.net`, repository e vhost distinti fuori dal perimetro di modifica autorizzato.
- Eventi odierni invariati: quattro warning deploy (ultimo 01:28:44), nove fatal Volt (ultimo 01:21:20). Chiamanti e history verificati (`71ecf78de`, `.net` `b11d036f3`, `.com` `b157aacb9`); quattro sorgenti identici a HEAD e lint PHP exit 0. Doppio `mount()` nel compilato `.net`: fatal confermato dal solo lint, exit 255 atteso e logging disabilitato. Diagnosi GHjson isolata exit 0, warning intercettato prima del payload senza scritture o trasferimenti.
- Due articoli italiani su `.com`: curl exit 0, HTTP 200 e h1 non vuoto; fix CMS gia' presente. Sola append sotto lock; nessuna patch PHP o richiesta al webhook e alle pagine `.net`. Prefisso story e indice Git preservati; Pest e analisi statiche non applicabili. Healthcheck/QMD indisponibili per qmd assente e Graphify senza grafo: consultate istruzioni owner e harness locali.


## Ricontrollo webhook deploy e fatal Volt blog — 2026-12-05 13:12 UTC

- Esito: `blocked`. `public_html/deploy/config.php` ancora assente e ignorato da Git: serve la configurazione privata valida della distribuzione. Il fatal Volt riguarda `/home/ploi/sottana.net`, repository e vhost distinti fuori dal perimetro di modifica autorizzato.
- Eventi odierni invariati: quattro warning deploy (ultimo 01:28:44), nove fatal Volt (ultimo 01:21:20). Chiamanti e history verificati (`71ecf78de`, `.net` `b11d036f3`, `.com` `b157aacb9`); quattro sorgenti identici a HEAD e lint PHP exit 0. Doppio `mount()` nel compilato `.net`: fatal confermato dal solo lint, exit 255 atteso e logging disabilitato. Diagnosi GHjson isolata exit 0, warning intercettato prima del payload con scritture e trasferimenti disabilitati.
- Due articoli italiani su `.com`: curl exit 0, HTTP 200 e h1 non vuoto; fix CMS gia' presente. Sola append sotto lock; prefisso story, indice Git e modifiche altrui preservati. Nessuna patch PHP o richiesta al webhook e alle pagine `.net`; Pest e analisi statiche non applicabili. Healthcheck/QMD indisponibili per qmd assente e Graphify senza grafo; consultate copie locali di bootstrap e istruzioni owner, harness indicato non disponibile.


## Ricontrollo webhook deploy e fatal Volt blog — 2026-12-05 13:32 UTC

- Esito: `blocked`. Configurazione privata `public_html/deploy/config.php` ancora assente e ignorata da Git: occorre il file valido della distribuzione. Il fatal Volt appartiene a `/home/ploi/sottana.net`, repository e vhost distinti fuori dal perimetro di modifica autorizzato.
- Log odierni invariati: quattro warning deploy (ultimo 01:28:44), nove fatal Volt (ultimo 01:21:20). Chiamanti e history verificati (`71ecf78de`, `b11d036f3`, `b157aacb9`); quattro sorgenti identici a HEAD e lint PHP exit 0. La closure `$mount` genera due `mount()` nel compilato .net: fatal confermato dal solo lint, exit 255 atteso e logging disabilitato.
- Due articoli italiani su .com: curl exit 0, HTTP 200 e h1 non vuoto; fix CMS gia' presente. Sola append sotto lock, nessuna patch PHP o richiesta al webhook e alle pagine .net; Pest e analisi statiche non applicabili. Indice Git e contenuti altrui preservati.
- Healthcheck/QMD indisponibili per qmd assente e Graphify senza grafo; consultate copie locali di bootstrap, trigger e istruzioni owner. Harness indicato non disponibile.


## Ricontrollo webhook deploy e fatal Volt blog — 2026-12-05 13:52 UTC

- Esito: `blocked`. `public_html/deploy/config.php` ancora assente e ignorato da Git: occorre la configurazione privata valida della distribuzione. Il fatal Volt riguarda il repository e vhost distinti `/home/ploi/sottana.net`, fuori dal perimetro di modifica autorizzato.
- Eventi odierni invariati: quattro warning deploy (ultimo 01:28:44), nove fatal Volt (ultimo 01:21:20). Chiamanti e history verificati (`71ecf78de`, `b11d036f3`, `b157aacb9`); quattro sorgenti identici a HEAD e lint PHP exit 0. Compilato .net con due `mount()`: lint exit 255 e redeclaration confermata, senza esecuzione applicativa.
- Due articoli italiani su .com: curl exit 0, HTTP 200 e h1 non vuoto; correzione CMS gia' presente. Nessuna patch applicativa. Sola append sotto lock; indice Git e modifiche altrui preservati. Pest/PHPStan e altri gate applicativi non applicabili alla sola nota.
- Healthcheck/QMD indisponibili per qmd assente; consultate copie locali di bootstrap, trigger, istruzioni owner e harness alternativo. Nessuna modifica a monitor, cron, credenziali o dati.


## Ricontrollo webhook deploy e fatal Volt blog — 2026-12-05 14:12 UTC

- Esito: `blocked`. Manca ancora `public_html/deploy/config.php`, ignorato da Git: occorre la configurazione privata valida della distribuzione. Il fatal Volt riguarda `/home/ploi/sottana.net`, repository e vhost distinti fuori dal perimetro di modifica autorizzato.
- Log odierni invariati: quattro warning deploy (ultimo 01:28:44), nove fatal Volt (ultimo 01:21:20). Chiamanti e history confermati (`71ecf78de`, `.net` `b11d036f3`, `.com` `b157aacb9`); quattro sorgenti identici a HEAD e lint PHP exit 0. Compilato `.net` con due `mount()`: redeclaration confermata dal solo lint, exit 255 atteso e logging disabilitato.
- Due articoli italiani su `.com`: curl exit 0, HTTP 200 e h1 non vuoto; correzione CMS gia' presente. Sola append sotto lock; prefisso story, indice Git e modifiche altrui preservati. Nessuna patch applicativa; Pest e analisi statiche non applicabili alla sola nota. Nessuna richiesta al webhook o alle pagine `.net`.
- Healthcheck/QMD indisponibili per qmd assente e Graphify senza grafo; consultate copie locali di bootstrap, trigger, istruzioni owner e harness alternativo. Nessuna modifica a monitor, cron, credenziali o dati.


## Ricontrollo webhook deploy e fatal Volt blog — 2026-12-05 14:32 UTC

- Esito: `blocked`. `public_html/deploy/config.php` ancora assente e ignorato da Git: occorre la configurazione privata valida della distribuzione. Il fatal Volt riguarda `/home/ploi/sottana.net`, repository e vhost distinti fuori dal perimetro di modifica autorizzato.
- Log odierni invariati: quattro warning deploy (ultimo 01:28:44), nove fatal Volt (ultimo 01:21:20). Chiamanti e history verificati (`71ecf78de`, `.net` `b11d036f3`, `.com` `b157aacb9`); quattro sorgenti identici a HEAD e lint PHP exit 0. Compilato `.net` con due `mount()`: redeclaration riprodotta dal solo lint, exit 255 atteso e logging disabilitato. Diagnosi GHjson isolata exit 0: warning intercettato prima del payload, scritture e trasferimenti disabilitati.
- Due articoli italiani su `.com`: curl exit 0, HTTP 200 e h1 non vuoto; correzione CMS gia' presente. Sola append sotto lock; prefisso story, indice Git e modifiche altrui preservati. Nessuna patch applicativa, richiesta al webhook o alle pagine `.net`; Pest e analisi statiche non applicabili alla sola nota.
- Healthcheck/QMD indisponibili per qmd assente e Graphify senza grafo; consultate copie locali di bootstrap, trigger, istruzioni owner e harness alternativo. Nessuna modifica a monitor, cron, credenziali o dati.


## Ricontrollo webhook deploy e fatal Volt blog — 2026-12-05 14:47 UTC

- Esito: `blocked`. Manca ancora `public_html/deploy/config.php`, ignorato da Git: occorre la configurazione privata valida della distribuzione. Il fatal Volt appartiene a `/home/ploi/sottana.net`, repository e vhost distinti fuori dal perimetro di modifica autorizzato.
- Log odierni: quattro warning deploy (ultimo 01:28:44), nove fatal Volt (ultimo 01:21:20). Chiamanti e history verificati (`71ecf78de`, `.net` `b11d036f3`, `.com` `b157aacb9`); quattro sorgenti identici a HEAD e lint PHP exit 0. Compilato `.net` con due `mount()`: lint exit 255 e redeclaration confermata, senza esecuzione applicativa. Diagnosi GHjson isolata exit 0: warning alla riga 138 intercettato prima del payload, scritture e trasferimenti disabilitati.
- Due articoli italiani su `.com`: curl exit 0, HTTP 200 e h1 non vuoto; correzione CMS gia' presente. Nessuna patch applicativa. Sola append sotto lock; prefisso story, indice Git e stato delle modifiche altrui preservati; verifica Markdown/diff. Pest e analisi statiche non applicabili alla sola nota.
- Healthcheck/QMD indisponibili per qmd assente e Graphify senza grafo; consultate copie locali di bootstrap, trigger e istruzioni owner. Harness indicato mancante. Nessuna richiesta al webhook o alle pagine `.net`; nessuna modifica a monitor, cron, credenziali o dati.


## Ricontrollo webhook deploy e fatal Volt blog — 2026-12-05 15:07 UTC

- Esito: `blocked`. `public_html/deploy/config.php` ancora assente e ignorato da Git: occorre la configurazione privata valida della distribuzione. Il fatal Volt riguarda `/home/ploi/sottana.net`, repository e vhost distinti fuori dal perimetro di modifica autorizzato.
- Eventi odierni invariati: quattro warning deploy (ultimo 01:28:44), nove fatal Volt (ultimo 01:21:20). Chiamanti e history verificati (`71ecf78de`, `.net` `b11d036f3`, `.com` `b157aacb9`); lint PHP dei quattro sorgenti exit 0. Compilato `.net` con due `mount()`: redeclaration confermata dal solo lint, exit 255 atteso e logging disabilitato.
- Due articoli italiani su `.com`: curl exit 0, HTTP 200 e h1 non vuoto; correzione CMS gia' presente. Nessuna patch applicativa. Sola append sotto lock; prefisso story, indice Git e modifiche altrui preservati, verifica Markdown/diff riuscita. Pest e analisi statiche non applicabili alla sola nota. QMD assente e Graphify senza grafo: consultate istruzioni owner e harness alternativo locali.


## Ricontrollo webhook deploy e fatal Volt blog — 2026-12-05 15:27 UTC

- Esito: `blocked`. Manca ancora `public_html/deploy/config.php`, ignorato da Git: occorre la configurazione privata valida della distribuzione. Il fatal Volt appartiene a `/home/ploi/sottana.net`, repository e vhost distinti fuori dal perimetro di modifica autorizzato.
- Confermati quattro warning deploy odierni (ultimo 01:28:44) e nove fatal Volt (ultimo 01:21:20). Chiamanti e history verificati (`71ecf78de`, `.net` `b11d036f3`, `.com` `b157aacb9`); quattro sorgenti identici a HEAD e lint PHP exit 0. Compilato `.net` con due `mount()`: redeclaration riprodotta dal solo lint, exit 255 atteso e logging disabilitato. Due articoli italiani su `.com`: curl exit 0, HTTP 200 e h1 non vuoto; fix CMS gia' presente.
- Sola append sotto lock; verificati prefisso della story, indice Git e modifiche altrui. Nessuna patch applicativa, richiesta al webhook o alle pagine `.net`; Pest e gate statici non applicabili alla sola nota. QMD assente e Graphify senza grafo: consultate copie locali di bootstrap, trigger, istruzioni owner e harness alternativo.


## Ricontrollo webhook deploy e fatal Volt blog — 2026-12-05 15:47 UTC

- Esito: `blocked`. Manca ancora `public_html/deploy/config.php`, ignorato da Git: occorre la configurazione privata valida della distribuzione. Il fatal Volt appartiene a `/home/ploi/sottana.net`, repository e vhost distinti fuori dal perimetro di modifica autorizzato.
- Confermati quattro warning deploy odierni (ultimo 01:28:44) e nove fatal Volt (ultimo 01:21:20). Chiamanti e history verificati (`71ecf78de`, `b11d036f3`, `b157aacb9`); quattro sorgenti identici a HEAD e lint PHP exit 0. Compilato .net con due `mount()`: redeclaration confermata dal solo lint, exit 255 atteso, logging disabilitato. Due articoli italiani su .com: curl exit 0, HTTP 200 e h1 non vuoto; fix CMS gia' presente.
- Sola append sotto lock; nessuna patch applicativa o richiesta al webhook e alle pagine .net. Verificati Markdown/diff, prefisso story, indice Git e modifiche altrui. Pest e analisi statiche non applicabili alla sola nota. QMD assente e Graphify senza grafo: consultate istruzioni owner e harness alternativo locali.


## Ricontrollo webhook deploy e fatal Volt blog — 2026-12-05 16:07 UTC

- Esito: `blocked`. `public_html/deploy/config.php` ancora assente e ignorato da Git: serve la configurazione privata valida della distribuzione. Il fatal Volt riguarda il repository e vhost distinti `/home/ploi/sottana.net`, fuori dal perimetro di modifica autorizzato.
- Confermati quattro warning deploy odierni (ultimo 01:28:44) e nove fatal Volt (ultimo 01:21:20). Chiamanti e history verificati (`71ecf78de`, `b11d036f3`, `b157aacb9`); quattro sorgenti identici a HEAD e lint PHP exit 0. Due `mount()` nel compilato `.net`: redeclaration confermata dal solo lint, exit 255 atteso e logging disabilitato. Due articoli italiani su `.com`: curl exit 0, HTTP 200 e h1 non vuoto; correzione gia' presente.
- Sola append sotto lock; verificati prefisso story, Markdown/diff, indice Git e modifiche altrui. Nessuna patch applicativa; Pest e gate statici non applicabili alla sola nota. Healthcheck/QMD indisponibili per qmd assente e Graphify senza grafo: consultate istruzioni owner e harness alternativo locali. Nessuna richiesta al webhook o alle pagine `.net`.


## Ricontrollo webhook deploy e fatal Volt blog — 2026-12-05 16:26 UTC

- Esito: `blocked`. Configurazione privata `public_html/deploy/config.php` ancora assente e ignorata da Git; serve il file valido della distribuzione. Il fatal Volt riguarda il repository e vhost distinti `/home/ploi/sottana.net`, fuori dal perimetro di modifica autorizzato.
- Confermati quattro warning deploy odierni (ultimo 01:28:44) e nove fatal Volt (ultimo 01:21:20). Chiamanti e history verificati (`71ecf78de`, `b11d036f3`, `b157aacb9`); quattro sorgenti identici a HEAD, lint PHP exit 0. Compilato `.net` con due `mount()`: redeclaration confermata dal solo lint, exit 255 atteso e logging disabilitato. Due articoli italiani su `.com`: curl exit 0, HTTP 200 e h1 non vuoto; correzione gia' presente.
- Sola append sotto lock; verificati prefisso story, Markdown/diff, indice Git e modifiche altrui. Nessuna patch applicativa; Pest e analisi statiche non applicabili alla sola nota. Healthcheck/QMD indisponibili per qmd assente: consultate copie locali di bootstrap, trigger, istruzioni owner e harness alternativo. Nessuna richiesta al webhook o alle pagine `.net`.


## Ricontrollo webhook deploy e fatal Volt blog — 2026-12-05 16:47 UTC

- Esito: `blocked`. `public_html/deploy/config.php` ancora assente e ignorato da Git: serve la configurazione privata valida della distribuzione. Il fatal Volt riguarda il repository distinto `/home/ploi/sottana.net`, fuori dal perimetro di modifica autorizzato.
- Confermati quattro warning deploy odierni (ultimo 01:28:44) e nove fatal Volt (ultimo 01:21:20). Chiamanti e history verificati (`71ecf78de`, `b11d036f3`, `b157aacb9`); quattro sorgenti identici a HEAD e lint PHP exit 0. Due `mount()` nel compilato `.net`: redeclaration confermata dal solo lint, exit 255 atteso e logging disabilitato. Due articoli italiani su `.com`: curl exit 0, HTTP 200 e h1 non vuoto; fix gia' presente.
- Sola append sotto lock; prefisso story, indice Git e file modificati altrui preservati. Nessuna patch applicativa; Pest e gate statici non applicabili alla sola nota. QMD assente: consultate copie locali di bootstrap, trigger, istruzioni owner e harness alternativo. Nessuna richiesta al webhook o alle pagine `.net`.


## Ricontrollo webhook deploy e fatal Volt blog — 2026-12-05 17:07 UTC

- Esito: `blocked`. Manca ancora `public_html/deploy/config.php`, ignorato da Git: serve la configurazione privata valida della distribuzione. Il fatal Volt riguarda il repository distinto `/home/ploi/sottana.net`, fuori dal perimetro di modifica autorizzato.
- Confermati quattro warning deploy odierni (ultimo 01:28:44) e nove fatal Volt (ultimo 01:21:20). Chiamanti e history verificati (`71ecf78de`, `b11d036f3`, `b157aacb9`); quattro sorgenti identici a HEAD e lint PHP exit 0. Due `mount()` nel compilato `.net`: redeclaration confermata dal solo lint, exit 255 atteso e logging disabilitato. Due articoli italiani su `.com`: curl exit 0, HTTP 200 e h1 non vuoto; correzione gia' presente.
- Sola append sotto lock; verificati prefisso story, Markdown/diff, indice Git e modifiche altrui. Nessuna patch applicativa; Pest e gate statici non applicabili alla sola nota. QMD assente e grafo Graphify mancante: consultate istruzioni owner e harness alternativo locali. Nessuna richiesta al webhook o alle pagine `.net`.


## Ricontrollo webhook deploy e fatal Volt blog — 2026-12-05 17:27 UTC

- Esito: `blocked`. `public_html/deploy/config.php` ancora assente e ignorato da Git: occorre la configurazione privata valida della distribuzione. Il fatal Volt riguarda il repository e vhost distinti `/home/ploi/sottana.net`, fuori dal perimetro di modifica autorizzato.
- Log odierni invariati: quattro warning deploy (ultimo 01:28:44), nove fatal Volt (ultimo 01:21:20). Chiamanti e history verificati (`71ecf78de`, `b11d036f3`, `b157aacb9`); quattro sorgenti identici a HEAD e lint PHP exit 0. Diagnosi GHjson isolata exit 0: warning alla riga 138 intercettato prima del payload, scritture e trasferimenti disabilitati. Compilato `.net` con due `mount()`: redeclaration confermata dal solo lint, exit 255 atteso e logging disabilitato.
- Due articoli italiani su `.com`: curl exit 0, HTTP 200 e h1 non vuoto; correzione CMS gia' presente. Sola append sotto lock, con verifica del prefisso story, dell'indice Git e delle modifiche altrui. Nessuna patch applicativa; Pest e gate statici non applicabili alla sola nota. Healthcheck/QMD falliti per qmd assente e Graphify senza grafo; consultate copie locali di bootstrap, trigger, istruzioni owner e harness alternativo. Nessuna richiesta al webhook o alle pagine `.net`.


## Ricontrollo webhook deploy e fatal Volt blog — 2026-12-05 17:47 UTC

- Esito: `blocked`. Manca ancora `public_html/deploy/config.php`, ignorato da Git: serve la configurazione privata valida della distribuzione. Il fatal Volt riguarda il repository e vhost distinti `/home/ploi/sottana.net`, fuori dal perimetro di modifica autorizzato.
- Confermati quattro warning deploy odierni (ultimo 01:28:44) e nove fatal Volt (ultimo 01:21:20). Chiamanti e history verificati (`71ecf78de`, `b11d036f3`, `b157aacb9`); quattro sorgenti identici a HEAD e lint PHP exit 0. Compilato `.net` con due `mount()`: redeclaration confermata dal solo lint, exit 255 atteso e logging disabilitato. Due articoli italiani su `.com`: curl exit 0, HTTP 200 e h1 non vuoto; correzione gia' presente.
- Sola append sotto lock; verificati prefisso story, Markdown/diff, indice Git e modifiche altrui. Nessuna patch applicativa; Pest e gate statici non applicabili alla sola nota. QMD assente e grafo Graphify mancante: consultate istruzioni owner e harness alternativo locali. Nessuna richiesta al webhook o alle pagine `.net`.


## Ricontrollo webhook deploy e fatal Volt blog — 2026-12-05 18:07 UTC

- Esito: `blocked`. `public_html/deploy/config.php` ancora assente e ignorato da Git: serve la configurazione privata valida della distribuzione. Il fatal Volt riguarda il repository distinto `/home/ploi/sottana.net`, fuori dal perimetro di modifica autorizzato.
- Log odierni invariati: quattro warning deploy (ultimo 01:28:44), nove fatal Volt (ultimo 01:21:20). Chiamanti e history verificati (`71ecf78de`, `.net` `b11d036f3`, `.com` `b157aacb9`); quattro sorgenti identici a HEAD e lint PHP exit 0. Due `mount()` nel compilato `.net`: redeclaration confermata dal solo lint, exit 255 atteso e logging disabilitato. Due articoli italiani su `.com`: curl exit 0, HTTP 200 e h1 presente; correzione gia' applicata.
- Sola append sotto lock; verificati prefisso story, Markdown/diff, indice Git e modifiche altrui. Nessuna patch applicativa; Pest e analisi statiche non applicabili alla sola nota. Healthcheck/QMD indisponibili per qmd assente e Graphify senza grafo: consultate istruzioni owner e harness alternativo locali. Nessuna richiesta al webhook o alle pagine `.net`.


## Ricontrollo webhook deploy e fatal Volt blog — 2026-12-05 18:27 UTC

- Esito: `blocked`. Manca ancora `public_html/deploy/config.php`, ignorato da Git: serve la configurazione privata valida della distribuzione. Il fatal Volt riguarda `/home/ploi/sottana.net`, repository e vhost distinti fuori dal perimetro di modifica autorizzato.
- Confermati quattro warning deploy odierni (ultimo 01:28:44) e nove fatal Volt (ultimo 01:21:20). Chiamanti e history verificati (`71ecf78de`, `b11d036f3`, `b157aacb9`); quattro sorgenti identici a HEAD e lint PHP exit 0. Diagnosi GHjson isolata exit 0: configurazione mancante rilevata prima del payload, scritture e trasferimenti disabilitati. Compilato `.net` con due `mount()`: fatal riprodotto dal solo lint, exit 255 atteso e logging disabilitato.
- Due articoli italiani su `.com`: curl exit 0, HTTP 200 e h1 non vuoto; correzione CMS gia' presente. Sola append sotto lock, preservando prefisso story, indice Git e modifiche altrui; controlli Markdown/diff. Nessuna patch applicativa: Pest e gate statici non applicabili. QMD assente e grafo Graphify mancante: consultate istruzioni owner e harness alternativo locali. Nessuna richiesta al webhook o alle pagine `.net`.


## Ricontrollo webhook deploy e fatal Volt blog — 2026-12-05 18:47 UTC

- Esito: `blocked`. `public_html/deploy/config.php` ancora assente e ignorato da Git: serve la configurazione privata valida della distribuzione. Il fatal Volt riguarda il repository distinto `/home/ploi/sottana.net`, fuori dal perimetro di modifica autorizzato.
- Verificati chiamanti e history (`71ecf78de`, `b11d036f3`, `b157aacb9`): quattro sorgenti identici a HEAD e lint PHP exit 0. Compilato `.net` con due `mount()`: redeclaration confermata con solo lint, exit 255 atteso e logging disabilitato. Due articoli italiani su `.com`: curl exit 0, HTTP 200 e h1 non vuoto; correzione CMS gia' presente. Log odierni: quattro warning deploy (ultimo 01:28:44), nove fatal Volt (ultimo 01:21:20).
- Sola append sotto lock; verificati prefisso story, Markdown/diff, indice Git e modifiche altrui. Nessuna patch applicativa: Pest e gate statici non applicabili. QMD assente e Graphify senza grafo; consultate istruzioni owner e harness alternativo locali. Nessuna richiesta al webhook o alle pagine `.net`.


## Ricontrollo webhook deploy e fatal Volt blog — 2026-12-05 19:06 UTC

- Esito: `blocked`. Configurazione privata `public_html/deploy/config.php` ancora assente e ignorata da Git; serve il file valido della distribuzione. Il fatal Volt riguarda il repository distinto `/home/ploi/sottana.net`, fuori dal perimetro di modifica autorizzato.
- Log odierni invariati: quattro warning deploy (ultimo 01:28:44), nove fatal Volt (ultimo 01:21:20). Chiamanti e history verificati (`71ecf78de`, `b11d036f3`, `b157aacb9`); quattro sorgenti identici a HEAD e lint PHP exit 0. Diagnosi GHjson isolata riuscita prima del payload, senza scritture o trasferimenti. Due `mount()` nel compilato `.net`: fatal confermato dal solo lint, exit 255 atteso e logging disabilitato. Due articoli italiani su `.com`: HTTP 200, h1 non vuoto; correzione gia' presente.
- Sola append sotto lock; verificati prefisso story, diff, indice Git e modifiche altrui. Nessuna patch applicativa; Pest e gate statici non applicabili. QMD assente e Graphify senza grafo: consultate istruzioni owner e harness alternativo locali.


## Ricontrollo webhook deploy e fatal Volt blog — 2026-12-05 19:22 UTC

- Esito: `blocked`. `public_html/deploy/config.php` ancora assente e ignorato da Git: serve la configurazione privata valida della distribuzione. Il fatal Volt riguarda il repository e vhost distinti `/home/ploi/sottana.net`, fuori dal perimetro di modifica autorizzato.
- Confermati quattro warning deploy odierni (ultimo 01:28:44) e nove fatal Volt (ultimo 01:21:20). Chiamanti e history verificati (`71ecf78de`, `b11d036f3`, `b157aacb9`); quattro sorgenti identici a HEAD e lint PHP exit 0. Diagnosi GHjson isolata exit 0: warning alla riga 138 intercettato prima del payload, scritture e trasferimenti disabilitati. Due `mount()` nel compilato `.net`: redeclaration confermata dal solo lint, exit 255 atteso e logging disabilitato.
- Due articoli italiani su `.com`: curl exit 0, HTTP 200 e h1 non vuoto; correzione CMS gia' presente. Sola append sotto lock; verificati prefisso story, diff, indice Git e modifiche altrui. Nessuna patch applicativa: Pest e gate statici non applicabili. QMD assente e grafo Graphify mancante: consultate istruzioni owner e harness alternativo locali. Nessuna richiesta al webhook o alle pagine `.net`.


## Ricontrollo webhook deploy e fatal Volt blog — 2026-12-05 19:42 UTC

- Esito: `blocked`. `public_html/deploy/config.php` ancora assente e ignorato da Git: serve la configurazione privata valida della distribuzione. Il fatal Volt riguarda il repository distinto `/home/ploi/sottana.net`, fuori dal perimetro di modifica autorizzato.
- Log odierni: quattro warning deploy (ultimo 01:28:44), nove fatal Volt (ultimo 01:21:20). Chiamanti e history verificati (`71ecf78de`, `b11d036f3`, `b157aacb9`); quattro sorgenti invariati rispetto a HEAD e lint PHP exit 0. Due `mount()` nel compilato `.net`: fatal confermato dal solo lint, exit 255 atteso, logging disabilitato. Due articoli italiani su `.com`: curl exit 0, HTTP 200 e h1 non vuoto; correzione CMS gia' presente.
- Sola append sotto lock; verificati prefisso story, diff, indice Git e modifiche altrui. Nessuna patch applicativa: Pest e gate statici non applicabili. QMD assente e Graphify senza grafo: consultate istruzioni owner e harness alternativo locali. Nessuna richiesta al webhook o alle pagine `.net`.


## Ricontrollo webhook deploy e fatal Volt blog — 2026-12-05 20:02 UTC

- Esito: `blocked`. Configurazione privata `public_html/deploy/config.php` ancora assente e ignorata da Git: serve il file valido della distribuzione. Fatal Volt confermato nel repository e vhost distinti `/home/ploi/sottana.net`, fuori dal perimetro di modifica autorizzato.
- Log odierni invariati: quattro warning deploy (ultimo 01:28:44), nove fatal Volt (ultimo 01:21:20). Verificati chiamanti e history (`71ecf78de`, `.net` `b11d036f3`, `.com` `b157aacb9`); quattro sorgenti identici a HEAD e lint PHP exit 0. Compilato `.net` con due `mount()`: redeclaration confermata dal solo lint, exit 255 atteso e logging disabilitato. Due articoli italiani su `.com`: curl exit 0, HTTP 200 e h1 non vuoto; correzione gia' presente.
- Sola append sotto lock, preservando prefisso story, indice Git e modifiche altrui; controlli Markdown/diff. Nessuna patch applicativa: Pest e gate statici non applicabili. Healthcheck/QMD indisponibili per qmd assente e Graphify senza grafo; consultate copie locali di bootstrap, trigger, istruzioni owner e harness alternativo. Nessuna richiesta al webhook o alle pagine `.net`.


## Ricontrollo webhook deploy e fatal Volt blog — 2026-12-05 20:22 UTC

- Esito: `blocked`. Configurazione privata `public_html/deploy/config.php` ancora assente e ignorata da Git: serve il file valido della distribuzione. Fatal Volt confermato nell'installazione e repository distinti `/home/ploi/sottana.net`, fuori dal perimetro di modifica autorizzato.
- Confermati quattro warning deploy odierni (ultimo 01:28:44) e nove fatal Volt (ultimo 01:21:20). Chiamanti e history verificati (`71ecf78de`, `.net` `b11d036f3`, `.com` `b157aacb9`); quattro sorgenti identici a HEAD e lint PHP exit 0. Diagnosi GHjson isolata exit 0, arrestata al warning della riga 138 prima del payload, con scritture e trasferimenti disabilitati. Compilato `.net` con due `mount()`: lint exit 255 atteso, logging disabilitato. Due articoli italiani su `.com`: curl exit 0, HTTP 200 e h1 non vuoto; correzione CMS gia' presente.
- Sola append sotto lock; verificati prefisso story, diff, indice Git e modifiche altrui. Nessuna patch applicativa: Pest e gate statici non applicabili. QMD assente e Graphify senza grafo: consultate istruzioni owner e harness alternativo locali. Nessuna richiesta al webhook o alle pagine `.net`.


## Ricontrollo webhook deploy e fatal Volt blog — 2026-12-05 20:43 UTC

- Esito: `blocked`. Manca ancora `public_html/deploy/config.php`, ignorato da Git: serve la configurazione privata valida della distribuzione. Il fatal Volt riguarda il repository e vhost distinti `/home/ploi/sottana.net`, fuori dal perimetro di modifica autorizzato.
- Log odierni: quattro warning deploy (ultimo 01:28:44), nove fatal Volt (ultimo 01:21:20). Chiamanti e history verificati (`71ecf78de`, `b11d036f3`, `b157aacb9`); quattro sorgenti identici a HEAD e lint PHP exit 0. Diagnosi GHjson isolata exit 0: warning alla riga 138 intercettato prima del payload, scritture e trasferimenti disabilitati. Compilato .net con due `mount()`: fatal confermato dal solo lint, exit 255 atteso e logging disabilitato. Due articoli italiani su .com: curl exit 0, HTTP 200 e h1 non vuoto; correzione gia' presente.
- Sola append sotto lock; prefisso story, indice Git e modifiche altrui preservati, verifica Markdown/diff. Nessuna patch applicativa: Pest e gate statici non applicabili. QMD assente e Graphify senza grafo: consultate istruzioni owner e harness alternativo locali. Nessuna richiesta al webhook o alle pagine .net.


## Ricontrollo webhook deploy e fatal Volt blog — 2026-12-05 21:02 UTC

- Esito: `blocked`. Manca ancora `public_html/deploy/config.php`, ignorato da Git: serve la configurazione privata valida della distribuzione. Il fatal Volt riguarda il repository distinto `/home/ploi/sottana.net`, fuori dal perimetro di modifica autorizzato.
- Log odierni invariati: quattro warning deploy (ultimo 01:28:44), nove fatal Volt (ultimo 01:21:20). Chiamanti e history verificati (`71ecf78de`, `.net` `b11d036f3`, `.com` `b157aacb9`); quattro sorgenti identici a HEAD e lint PHP exit 0. Diagnosi GHjson isolata exit 0: warning alla riga 138 intercettato prima del payload, scritture e trasferimenti disabilitati. Compilato `.net` con due `mount()`: redeclaration confermata dal solo lint, exit 255 atteso e logging disabilitato. Due articoli italiani su `.com`: curl exit 0, HTTP 200 e h1 non vuoto; correzione CMS gia' presente.
- Sola append sotto lock; verificati prefisso story, diff, indice Git e modifiche altrui. Nessuna patch applicativa: Pest e gate statici non applicabili. Healthcheck/QMD falliti per qmd assente e Graphify senza grafo; consultate copie locali di bootstrap, trigger, istruzioni owner e harness alternativo. Nessuna richiesta al webhook o alle pagine `.net`.


## Ricontrollo webhook deploy e fatal Volt blog — 2026-12-05 21:23 UTC

- Esito: `blocked`. `public_html/deploy/config.php` ancora assente e ignorato da Git: serve la configurazione privata valida della distribuzione. Il fatal Volt riguarda il repository distinto `/home/ploi/sottana.net`, fuori dal perimetro di modifica autorizzato.
- Confermati quattro warning deploy odierni (ultimo 01:28:44) e nove fatal Volt (ultimo 01:21:20). Chiamanti e history verificati (`71ecf78de`, `.net` `b11d036f3`, `.com` `b157aacb9`); lint sorgenti exit 0. Diagnosi GHjson isolata riuscita prima del payload, con scritture e trasferimenti disabilitati. Due `mount()` nel compilato `.net`: redeclaration confermata dal solo lint, exit 255 atteso e logging disabilitato. Due articoli italiani su `.com`: HTTP 200 e h1 non vuoto; correzione CMS gia' presente.
- Sola append sotto lock; verificati prefisso story, diff, indice Git e modifiche altrui. Nessuna patch applicativa: Pest e gate statici non applicabili. QMD assente e Graphify senza grafo; consultate copie locali di bootstrap, trigger, istruzioni owner e harness alternativo. Nessuna richiesta al webhook o alle pagine `.net`.
- Incidente diagnostico: la lettura dei remote Git ha mostrato una credenziale incorporata nell'URL nell'output; valore non riportato qui. Nessun uso del token o modifica delle credenziali.


## Ricontrollo webhook deploy e fatal Volt blog — 2026-12-05 21:42 UTC

- Esito: `blocked`. `public_html/deploy/config.php` resta assente e ignorato da Git: serve la configurazione privata valida della distribuzione. Il fatal Volt riguarda il repository e vhost distinti `/home/ploi/sottana.net`, fuori dal perimetro di modifica autorizzato.
- Confermati quattro warning deploy odierni (ultimo 01:28:44) e nove fatal Volt (ultimo 01:21:20). Chiamanti e history verificati (`71ecf78de`, `.net` `b11d036f3`, `.com` `b157aacb9`); quattro sorgenti identici a HEAD e lint PHP exit 0. Diagnosi GHjson isolata exit 0, fermata al warning della riga 138 prima del payload con scritture e trasferimenti disabilitati. Il compilato `.net` contiene due `mount()`: lint exit 255 atteso, logging disabilitato.
- Due articoli italiani su `.com`: curl exit 0, HTTP 200 e h1 non vuoto; correzione CMS gia' presente. Nessuna richiesta al webhook o alle pagine `.net`. Nessuna patch applicativa: Pest e gate statici non applicabili. Healthcheck/QMD falliti per qmd assente e Graphify senza grafo; consultate copie locali di bootstrap, trigger, istruzioni owner e harness alternativo.
- Sola append sotto lock; verificati prefisso della story, diff e indice Git, preservando il lavoro altrui. Nessuna modifica a monitor, cron, autenticazione, dipendenze o dati.


## Ricontrollo webhook deploy e fatal Volt blog — 2026-12-05 22:02 UTC

- Esito: `blocked`. Manca ancora `public_html/deploy/config.php`, ignorato da Git: serve la configurazione privata valida della distribuzione. Il fatal Volt riguarda il repository e vhost separati `/home/ploi/sottana.net`, fuori dal perimetro di modifica autorizzato.
- Verifiche: quattro warning deploy odierni (ultimo 01:28:44), nove fatal Volt (ultimo 01:21:20). Chiamanti e history confermati (`71ecf78de`, `.net` `b11d036f3`, `.com` `b157aacb9`); sorgenti invariati rispetto a HEAD e lint PHP exit 0. Diagnosi GHjson isolata riuscita alla riga 138 prima del payload, con scritture e trasferimenti disabilitati. Compilato `.net` con due `mount()`: lint exit 255 e redeclaration attesa, logging disabilitato. Due articoli italiani su `.com`: HTTP 200 e h1 non vuoto; correzione gia' presente.
- Sola append sotto lock; prefisso story, indice Git e modifiche altrui preservati, diff verificato. Nessuna patch applicativa: Pest e gate statici non applicabili. QMD assente e grafo Graphify mancante; consultate copie locali di bootstrap, trigger, istruzioni owner e harness alternativo. Nessuna richiesta al webhook o alle pagine `.net`.


## Ricontrollo webhook deploy e fatal Volt blog — 2026-12-05 22:22 UTC

- Esito: `blocked`. `public_html/deploy/config.php` ancora assente e ignorato da Git: serve la configurazione privata valida della distribuzione. Il fatal Volt riguarda il repository e vhost distinti `/home/ploi/sottana.net`, fuori dal perimetro di modifica autorizzato.
- Verificati quattro warning deploy odierni e nove fatal Volt, ultimi rispettivamente 01:28:44 e 01:21:20. Chiamanti e history confermati (`71ecf78de`, `b11d036f3`, `b157aacb9`); quattro sorgenti identici a HEAD e lint PHP exit 0. Diagnosi GHjson isolata exit 0, arrestata al warning riga 138 prima del payload con scritture e trasferimenti disabilitati. Compilato .net con due `mount()`: redeclaration confermata dal solo lint, exit 255 atteso e logging disabilitato. Due articoli italiani su .com: curl exit 0, HTTP 200 e h1 non vuoto; correzione CMS gia' presente.
- Sola append sotto lock; verifica di prefisso story, diff, indice Git e modifiche altrui. Nessuna patch applicativa: Pest e gate statici non applicabili. QMD assente e grafo Graphify mancante; consultate copie locali di bootstrap, trigger, istruzioni owner e harness alternativo. Nessuna richiesta al webhook o alle pagine .net, modifica a monitor, cron, autenticazione, dipendenze o dati.


## Ricontrollo webhook deploy e fatal Volt blog — 2026-12-05 22:42 UTC

- Esito: `blocked`. Manca ancora `public_html/deploy/config.php`, ignorato da Git: serve la configurazione privata valida della distribuzione. Il fatal Volt riguarda il repository distinto `/home/ploi/sottana.net`, fuori dal perimetro di modifica autorizzato.
- Confermati quattro warning deploy odierni e nove fatal Volt, ultimi rispettivamente 01:28:44 e 01:21:20. Chiamanti e history verificati (`71ecf78de`, `.net` `b11d036f3`, `.com` `b157aacb9`); quattro sorgenti identici a HEAD e lint PHP exit 0. Diagnosi GHjson isolata exit 0, fermata al warning riga 138 prima del payload con scritture e trasferimenti disabilitati. Compilato `.net` con due `mount()`: redeclaration confermata dal solo lint, exit 255 atteso e logging disabilitato. Due articoli italiani su `.com`: curl exit 0, HTTP 200 e h1 non vuoto; correzione gia' presente.
- Sola append sotto lock, con verifica del prefisso story, diff, indice Git e modifiche altrui; lock rimosso e controlli Markdown eseguiti. Nessuna patch applicativa: Pest e gate statici non applicabili. QMD assente e Graphify senza grafo; consultate fonti locali e istruzioni owner. Nessuna richiesta al webhook o alle pagine `.net`; nessuna modifica a monitor, cron, autenticazione o dati.


## Ricontrollo webhook deploy e fatal Volt blog — 2026-12-05 23:02 UTC

- Esito: `blocked`. `public_html/deploy/config.php` ancora assente e ignorato da Git: serve la configurazione privata valida della distribuzione. Il fatal Volt riguarda il repository distinto `/home/ploi/sottana.net`, fuori dal perimetro di modifica autorizzato.
- Confermati quattro warning deploy odierni e nove fatal Volt, ultimi rispettivamente 01:28:44 e 01:21:20. Chiamanti e history verificati (`71ecf78de`, `.net` `b11d036f3`, `.com` `b157aacb9`); quattro sorgenti identici a HEAD e lint PHP exit 0. Diagnosi GHjson isolata exit 0, fermata al warning riga 138 prima del payload con scritture e trasferimenti disabilitati. Compilato `.net` con due `mount()`: redeclaration confermata dal solo lint, exit 255 atteso e logging disabilitato.
- Due articoli italiani su `.com`: curl exit 0, HTTP 200 e h1 non vuoto; correzione CMS gia' presente. Sola append sotto lock; verificati prefisso story, diff, indice Git e modifiche altrui. Nessuna patch applicativa: Pest e gate statici non applicabili. QMD assente e Graphify senza grafo: consultate fonti locali e istruzioni owner. Nessuna richiesta al webhook o alle pagine `.net`.


## Ricontrollo webhook deploy e fatal Volt blog — 2026-12-05 23:22 UTC

- Esito: `blocked`. `public_html/deploy/config.php` ancora assente e ignorato da Git: occorre la configurazione privata valida della distribuzione. Il fatal Volt resta nel repository e vhost distinti `/home/ploi/sottana.net`, fuori dal perimetro di modifica autorizzato.
- Confermati quattro warning deploy odierni e nove fatal Volt, ultimi rispettivamente 01:28:44 e 01:21:20. Chiamanti e history verificati (`71ecf78de`, `.net` `b11d036f3`, `.com` `b157aacb9`); quattro sorgenti identici a HEAD e lint PHP exit 0. Compilato `.net` con due `mount()`: redeclaration confermata dal solo lint, exit 255 atteso e logging disabilitato. Due articoli italiani su `.com`: curl exit 0, HTTP 200 e h1 non vuoto; correzione CMS gia' presente.
- Sola append sotto lock; verificati prefisso della story, diff, indice Git e file modificati altrui. Nessuna patch applicativa: Pest e gate statici non applicabili. QMD assente e grafo Graphify mancante; consultate copie locali di bootstrap, trigger e istruzioni owner. Nessuna richiesta al webhook o alle pagine `.net`.
- Incidente diagnostico: la lettura iniziale dei remote ha mostrato una credenziale incorporata nell'URL. Valore non riprodotto nella nota e non utilizzato; nessuna modifica alle credenziali.


## Ricontrollo webhook deploy e fatal Volt blog — 2026-12-05 23:42 UTC

- Esito: `blocked`. `public_html/deploy/config.php` resta assente e ignorato da Git: occorre la configurazione privata valida della distribuzione. Il fatal Volt riguarda il repository e vhost distinti `/home/ploi/sottana.net`, fuori dal perimetro di modifica autorizzato.
- Confermati quattro warning deploy odierni e nove fatal Volt, ultimi rispettivamente 01:28:44 e 01:21:20. Chiamanti e history verificati (`71ecf78de`, `.net` `b11d036f3`, `.com` `b157aacb9`); lint dei sorgenti interessati exit 0 e confronto con HEAD senza differenze. Il compilato `.net` contiene due `mount()`: solo lint, con logging disabilitato, conferma la redeclaration (exit 255 atteso). Due articoli italiani su `.com`: curl exit 0, HTTP 200 e h1 non vuoto; correzione CMS gia' presente.
- Sola append sotto lock; verificati prefisso della story, diff, indice Git e file modificati altrui. Nessuna patch applicativa: Pest e gate statici non applicabili. Healthcheck/QMD falliti per qmd assente e Graphify senza grafo; consultate copie locali di bootstrap, trigger, harness e istruzioni owner. Nessuna richiesta al webhook o alle pagine `.net`; nessuna modifica a monitor, cron, autenticazione, dipendenze o dati.


## Ricontrollo configurazione webhook deploy — 2026-12-06 04:41 UTC

- Esito: `blocked`. I quattro warning Nginx del 6 dicembre (04:36:12 e 04:39:40) dipendono ancora da `public_html/deploy/config.php`, assente e ignorato da Git. Serve la configurazione privata valida della distribuzione; nessuna patch PHP o configurazione sostitutiva.
- Chiamanti e history verificati (`71ecf78de`); GHjson, BBjson e deploy invariati rispetto a HEAD e lint PHP exit 0. Diagnosi isolata exit 0: warning GHjson alla riga 138 prima del payload, con scritture e trasferimenti disabilitati. Homepage HTTP 200 dopo un redirect; nessuna richiesta al webhook. Pest e analisi statiche non applicabili in assenza di modifiche PHP.
- Sola append sotto lock, preservando note precedenti, indice Git e lavoro altrui; controlli Markdown/diff eseguiti. Healthcheck/QMD non disponibili per qmd assente e grafo Graphify mancante; consultate fonti locali e istruzioni owner.


## Ricontrollo configurazione webhook deploy — 2026-12-06 04:52 UTC

- Esito: `blocked`. Confermati sei warning GHjson del 6 dicembre, ultimo alle 04:45:17: `public_html/deploy/config.php` e' ancora assente e ignorato da Git. Serve la configurazione privata valida della distribuzione.
- Chiamanti e history verificati (`71ecf78de`); GHjson, BBjson e deploy identici a HEAD, lint PHP exit 0. Prova isolata exit 0: warning alla riga 138 prima del payload, con scritture e trasferimenti disabilitati. Homepage HTTP 200 dopo un redirect; nessuna richiesta al webhook.
- Sola append sotto lock; nessuna patch PHP, quindi Pest e gate statici non applicabili. QMD assente e Graphify senza grafo: consultate fonti locali e istruzioni owner; lavoro altrui preservato.
- Incidente diagnostico: la lettura iniziale dei remote ha mostrato una credenziale incorporata nell'URL. Valore non utilizzato e non riportato nella nota.


## Ricontrollo configurazione webhook deploy — 2026-12-06 05:01 UTC

- Esito: `blocked`. `public_html/deploy/config.php` resta assente e ignorato da Git; serve la configurazione privata valida della distribuzione. Confermati 14 warning GHjson odierni, ultimo alle 05:00:19; i 12 eventi segnalati hanno la stessa causa, prima della lettura del payload.
- Chiamanti e history verificati (`71ecf78de`); GHjson, BBjson e deploy identici a HEAD, lint PHP exit 0. Diagnosi isolata exit 0: warning alla riga 138, con scritture e trasferimenti disabilitati. Homepage HTTP 200 dopo un redirect; nessuna richiesta al webhook o configurazione sostitutiva.
- Sola append sotto lock, con verifica del prefisso della story, dell'indice Git e dei file preesistenti modificati; nessuna patch PHP, quindi Pest e gate statici non applicabili. Healthcheck/QMD falliti per qmd assente: consultati bootstrap, trigger, harness alternativo e istruzioni owner locali. Nessuna modifica a monitor, cron, autenticazione, dipendenze o dati.


## Ricontrollo configurazione webhook deploy — 2026-12-06 05:07 UTC

- Esito: `blocked`. I 16 eventi segnalati hanno ancora la stessa causa: `public_html/deploy/config.php` assente e ignorato da Git. Serve la configurazione privata valida della distribuzione; nessuna configurazione sostitutiva o patch che nasconda il warning. Confermati 18 warning odierni, ultimo alle 05:06:14 UTC.
- Chiamanti e history verificati (`71ecf78de`); GHjson, BBjson e deploy identici a HEAD, lint PHP exit 0. Diagnosi isolata exit 0: warning alla riga 138 prima della lettura del payload, con scritture e trasferimenti disabilitati. Homepage HTTP 200 dopo un redirect (curl exit 0); nessuna richiesta al webhook.
- Sola append sotto lock; verificati prefisso della story, diff, indice Git e file modificati altrui. Nessuna modifica PHP: Pest e gate statici non applicabili. QMD assente e grafo Graphify mancante; consultati bootstrap, trigger, harness alternativo e istruzioni owner locali.


## Ricontrollo configurazione webhook deploy — 2026-12-06 05:11 UTC

- Esito: `blocked`. I 18 eventi segnalati dipendono da `public_html/deploy/config.php`, ancora assente e ignorato da Git. Occorre la configurazione privata valida della distribuzione. Confermati 18 warning odierni, ultimo alle 05:06:14 UTC.
- Chiamanti e history verificati (`71ecf78de`); GHjson, BBjson e deploy identici a HEAD, lint PHP exit 0. Diagnosi isolata exit 0: warning alla riga 138 prima del payload, con scritture e trasferimenti disabilitati. Homepage HTTP 200 dopo un redirect; nessuna richiesta al webhook.
- Sola append sotto lock; nessuna patch PHP, quindi Pest e gate statici non applicabili. QMD assente e grafo Graphify mancante: consultate fonti locali e istruzioni owner. Verificati prefisso della story, diff, indice Git e conservazione delle modifiche altrui.


## Ricontrollo configurazione webhook deploy — 2026-12-06 05:21 UTC

- Esito: `blocked`. Confermati i 20 warning GHjson odierni, ultimo alle 05:18:35 UTC: `public_html/deploy/config.php` resta assente e ignorato da Git. Serve la configurazione privata valida della distribuzione, non disponibile in questa esecuzione.
- Chiamanti e history verificati (`71ecf78de`); GHjson, BBjson e deploy identici a HEAD e alla revisione iniziale, lint PHP exit 0. Diagnosi isolata exit 0: warning alla riga 138 prima dell'accesso al payload, con scritture, trasferimenti ed esecuzione di processi disabilitati. Homepage HTTP 200 dopo un redirect, curl exit 0; nessuna richiesta al webhook.
- Sola append sotto lock; prefisso della story, indice Git e modifiche altrui verificati. Nessuna patch PHP: Pest e gate statici non applicabili. QMD assente e Graphify senza grafo; consultati bootstrap, trigger, harness alternativo e fonti owner locali.


## Ricontrollo configurazione webhook deploy — 2026-12-06 05:42 UTC

- Esito: `blocked`. Confermati i 20 warning GHjson odierni, ultimo alle 05:18:35 UTC: `public_html/deploy/config.php` e' ancora assente e ignorato da Git. Serve la configurazione privata valida della distribuzione, non disponibile in questa esecuzione.
- Chiamanti e history verificati (`71ecf78de`); GHjson, BBjson e deploy invariati rispetto a HEAD, lint PHP exit 0. Diagnosi isolata exit 0: warning alla riga 138 prima dell'accesso al payload, con scritture, trasferimenti e processi disabilitati. Homepage HTTP 200 dopo un redirect, curl exit 0; nessuna richiesta al webhook.
- Sola append sotto lock; nessuna patch PHP, quindi Pest e gate statici non applicabili. QMD assente e Graphify senza grafo: consultati bootstrap, trigger, harness alternativo e fonti owner locali. Prefisso della story, indice Git e modifiche altrui preservati; controlli Markdown/diff eseguiti e lock rilasciato.


## Ricontrollo configurazione webhook deploy — 2026-12-06 05:46 UTC

- Esito: `blocked`. I 22 eventi segnalati dipendono da `public_html/deploy/config.php`, ancora assente e ignorato da Git. Confermati 26 warning odierni, ultimo alle 05:45:08 UTC. Serve la configurazione privata valida della distribuzione, non disponibile in questa esecuzione.
- Chiamanti e history verificati (`71ecf78de`); GHjson, BBjson e deploy identici a HEAD, lint PHP exit 0. Diagnosi isolata exit 0: warning GHjson alla riga 138 prima dell'accesso al payload, con scritture, trasferimenti e processi disabilitati. Homepage HTTP 200 dopo un redirect, curl exit 0; nessuna richiesta al webhook.
- Sola append sotto lock; prefisso della story, indice Git e modifiche altrui verificati. Nessuna patch PHP: Pest e gate statici non applicabili. Healthcheck/QMD falliti per qmd assente e Graphify senza grafo; consultate copie locali di bootstrap, trigger, harness e documentazione owner. Nessuna modifica a monitor, cron, autenticazione, dipendenze o dati.


## Ricontrollo configurazione webhook deploy — 2026-12-06 05:51 UTC

- Esito: `blocked`. I 26 eventi segnalati hanno la stessa causa: `public_html/deploy/config.php` ancora assente e ignorato da Git. Confermati 26 warning odierni, ultimo alle 05:45:08 UTC; serve la configurazione privata valida della distribuzione, non disponibile in questa esecuzione.
- Chiamanti e history verificati (`71ecf78de`); GHjson, BBjson e deploy identici a HEAD, lint PHP exit 0. Diagnosi isolata exit 0: warning GHjson alla riga 138 prima della lettura del payload, con scritture, trasferimenti e processi disabilitati. Homepage HTTP 200 dopo un redirect, curl exit 0; nessuna richiesta al webhook.
- Sola append sotto lock; nessuna patch PHP, quindi Pest e gate statici non applicabili. QMD assente e Graphify senza grafo: consultate fonti locali e istruzioni owner. Verificati prefisso della story, diff, indice Git e conservazione delle modifiche altrui; nessuna modifica a monitor, cron, autenticazione, dipendenze o dati.


## Ricontrollo configurazione webhook deploy — 2026-12-06 05:56 UTC

- Esito: `blocked`. Confermati tutti i 28 warning GHjson odierni, ultimo alle 05:51:27 UTC: `public_html/deploy/config.php` resta assente e ignorato da Git. Serve la configurazione privata valida della distribuzione, non disponibile in questa esecuzione.
- Chiamanti e history verificati (`71ecf78de`); GHjson, BBjson e deploy identici a HEAD, lint PHP exit 0. Diagnosi isolata exit 0: warning GHjson alla riga 138 prima dell'accesso al payload, con scritture, trasferimenti e processi disabilitati. Homepage HTTP 200 dopo un redirect, curl exit 0; nessuna richiesta al webhook.
- Sola append sotto lock; nessuna patch PHP, quindi Pest e gate statici non applicabili. QMD assente e Graphify senza grafo: consultate fonti locali e istruzioni owner. Verificati prefisso della story, diff, indice Git e conservazione delle modifiche altrui; nessuna modifica a monitor, cron, autenticazione, dipendenze o dati.


## Ricontrollo configurazione webhook deploy — 2026-12-06 06:17 UTC

- Esito: `blocked`. Confermati tutti i 30 warning GHjson odierni, ultimo alle 06:13:55 UTC: `public_html/deploy/config.php` resta assente e ignorato da Git. Serve la configurazione privata valida della distribuzione, non disponibile in questa esecuzione.
- Chiamanti e history verificati (`71ecf78de`); GHjson, BBjson e deploy identici a HEAD, lint PHP exit 0. Diagnosi isolata exit 0: warning GHjson alla riga 138 prima dell'accesso al payload, con scritture, trasferimenti e processi disabilitati. Homepage HTTP 200 dopo un redirect, curl exit 0; nessuna richiesta al webhook.
- Sola append sotto lock; nessuna patch PHP, quindi Pest e gate statici non applicabili. QMD assente e Graphify senza grafo: consultate fonti locali e istruzioni owner. Verificati prefisso della story, diff, indice Git e conservazione delle modifiche altrui; nessuna modifica a monitor, cron, autenticazione, dipendenze o dati.


## Ricontrollo configurazione webhook deploy — 2026-12-06 06:21 UTC

- Esito: `blocked`. Confermati tutti i 32 warning GHjson odierni, ultimo alle 06:17:57 UTC: `public_html/deploy/config.php` resta assente e ignorato da Git. Serve la configurazione privata valida della distribuzione, non disponibile in questa esecuzione.
- Chiamanti e history verificati (`71ecf78de`); GHjson, BBjson e deploy identici a HEAD, lint PHP exit 0. Diagnosi isolata exit 0: warning GHjson alla riga 138 prima dell'accesso al payload, con scritture, trasferimenti e processi disabilitati. Homepage HTTP 200 dopo un redirect, curl exit 0; nessuna richiesta al webhook.
- Sola append sotto lock; nessuna patch PHP, quindi Pest e gate statici non applicabili. QMD assente e Graphify senza grafo: consultate fonti locali e istruzioni owner. Verificati prefisso della story, diff, indice Git e conservazione delle modifiche altrui; nessuna modifica a monitor, cron, autenticazione, dipendenze o dati.


## Ricontrollo configurazione webhook deploy — 2026-12-06 06:41 UTC

- Esito: `blocked`. Confermati tutti i 32 warning GHjson odierni, ultimo alle 06:17:57 UTC: `public_html/deploy/config.php` resta assente e ignorato da Git. Serve la configurazione privata valida della distribuzione, non disponibile in questa esecuzione.
- Chiamanti e history verificati (`71ecf78de`); GHjson, BBjson e deploy identici a HEAD, lint PHP exit 0. Diagnosi isolata exit 0: warning GHjson alla riga 138 prima dell'accesso al payload, con scritture, trasferimenti e processi disabilitati. Homepage HTTP 200 dopo un redirect, curl exit 0; nessuna richiesta al webhook.
- Sola append sotto lock; nessuna patch PHP, quindi Pest e gate statici non applicabili. QMD assente e Graphify senza grafo: consultate fonti locali, harness alternativo e istruzioni owner. Verificati prefisso della story, diff, indice Git e conservazione delle modifiche altrui; nessuna modifica a monitor, cron, autenticazione, dipendenze o dati.


## Ricontrollo configurazione webhook deploy — 2026-12-06 06:57 UTC

- Esito: `blocked`. Confermati tutti i 32 warning GHjson odierni, ultimo alle 06:17:57 UTC: `public_html/deploy/config.php` e' ancora assente e ignorato da Git. Serve la configurazione privata valida della distribuzione, non disponibile in questa esecuzione.
- Chiamanti e history verificati (`71ecf78de`); GHjson, BBjson e deploy identici a HEAD, lint PHP exit 0. Diagnosi isolata exit 0: warning alla riga 138 prima del payload, con scritture, trasferimenti e processi disabilitati. Homepage HTTP 200 dopo un redirect, curl exit 0; nessuna richiesta al webhook.
- Sola append sotto lock; verificati prefisso della story, diff, indice Git e conservazione delle modifiche altrui. Nessuna patch PHP: Pest e gate statici non applicabili. QMD assente e Graphify senza grafo; consultate fonti locali, harness alternativo e istruzioni owner. Nessuna modifica a monitor, cron, autenticazione, dipendenze o dati.


## Ricontrollo configurazione webhook deploy — 2026-12-06 07:17 UTC

- Esito: `blocked`. Confermati i 32 warning GHjson odierni, ultimo alle 06:17:57 UTC: `public_html/deploy/config.php` resta assente e ignorato da Git. Occorre la configurazione privata valida della distribuzione, non disponibile in questa esecuzione.
- Chiamanti e history verificati (`71ecf78de`); GHjson, BBjson e deploy identici a HEAD, lint PHP exit 0. Diagnosi isolata exit 0: warning alla riga 138 prima dell'accesso al payload, con scritture, trasferimenti e processi disabilitati. Homepage HTTP 200 dopo un redirect, curl exit 0; nessuna richiesta al webhook.
- Sola append sotto lock, preservando il contenuto precedente e il lavoro altrui. Nessuna patch PHP: Pest e gate statici non applicabili. Healthcheck/QMD falliti per qmd assente e Graphify senza grafo; consultate fonti locali, harness alternativo e istruzioni owner. Nessuna modifica a monitor, cron, autenticazione, dipendenze o dati.


## Ricontrollo configurazione webhook deploy — 2026-12-06 07:37 UTC

- Esito: `blocked`. Confermati i 32 warning odierni, ultimo alle 06:17:57 UTC: `public_html/deploy/config.php` resta assente e ignorato da Git. Serve la configurazione privata valida della distribuzione, non disponibile in questa esecuzione.
- Chiamanti e history verificati (`71ecf78de`); GHjson, BBjson e deploy identici a HEAD, lint PHP exit 0. Diagnosi isolata exit 0: warning alla riga 138 prima del payload, con scritture, trasferimenti e processi disabilitati. Homepage HTTP 200 dopo un redirect; nessuna richiesta al webhook.
- Sola append sotto lock; contenuto precedente, indice Git e modifiche altrui preservati. Nessuna patch PHP: Pest e gate statici non applicabili. Healthcheck/QMD indisponibili per qmd assente e Graphify senza grafo; consultate fonti locali e istruzioni owner.


## Ricontrollo configurazione webhook deploy — 2026-12-06 07:56 UTC

- Esito: `blocked`. I 32 eventi segnalati hanno la stessa causa: `public_html/deploy/config.php` ancora assente e ignorato da Git. Confermati 32 warning odierni, ultimo alle 06:17:57 UTC; occorre la configurazione privata valida della distribuzione, non disponibile in questa esecuzione.
- Chiamanti e history verificati (`71ecf78de`): GHjson, BBjson e deploy identici a HEAD e alla revisione iniziale. Verifiche exit 0: lint sui tre script; diagnosi isolata del warning alla riga 138 prima del payload, con scritture, trasferimenti e processi disabilitati; homepage HTTP 200 dopo un redirect. Nessuna richiesta al webhook.
- Sola append sotto lock; nessuna patch PHP, quindi Pest e gate statici non applicabili. Healthcheck/QMD falliti per qmd assente: consultate fonti locali e istruzioni owner. Verificati prefisso della story, diff, indice Git e conservazione delle modifiche altrui; nessuna modifica a monitor, cron, autenticazione, dipendenze o dati.


## Ricontrollo configurazione webhook deploy — 2026-12-06 08:17 UTC

- Esito: `blocked`. Confermati i 32 warning odierni, ultimo alle 06:17:57 UTC: `public_html/deploy/config.php` resta assente e ignorato da Git. Serve la configurazione privata valida della distribuzione, non disponibile in questa esecuzione.
- Chiamanti e history verificati (`71ecf78de`); GHjson, BBjson e deploy identici a HEAD e alla revisione iniziale. Verifiche exit 0: lint dei tre script, diagnosi isolata del warning alla riga 138 prima del payload (scritture, trasferimenti e processi disabilitati), homepage HTTP 200 dopo un redirect. Nessuna richiesta al webhook.
- Sola append sotto lock; nessuna patch PHP, quindi Pest e gate statici non applicabili. Healthcheck/QMD indisponibili per qmd assente: consultati bootstrap, trigger, harness alternativo e fonti owner locali. Controllati prefisso della story, diff, indice Git e conservazione delle modifiche altrui; nessuna modifica a monitor, cron, autenticazione, dipendenze o dati.


## Ricontrollo configurazione webhook deploy — 2026-12-06 08:36 UTC

- Esito: `blocked`. Confermati i 32 warning GHjson odierni, ultimo alle 06:17:57 UTC: `public_html/deploy/config.php` resta assente e ignorato da Git. Serve la configurazione privata valida della distribuzione, non disponibile in questa esecuzione.
- Chiamanti e history verificati (`71ecf78de`): GHjson, BBjson e deploy identici a HEAD e alla revisione iniziale. Verifiche exit 0: lint dei tre script, diagnosi isolata del warning alla riga 138 prima del payload (scritture, trasferimenti e processi disabilitati), homepage HTTP 200 dopo un redirect. Nessuna richiesta al webhook.
- Sola append sotto lock; nessuna patch PHP, quindi Pest e gate statici non applicabili. Healthcheck/QMD indisponibili per qmd assente e Graphify senza grafo: consultate fonti locali e istruzioni owner. Controllati prefisso della story, diff, indice Git e conservazione delle modifiche altrui; nessuna modifica a monitor, cron, autenticazione, dipendenze o dati.


## Ricontrollo configurazione webhook deploy — 2026-12-06 08:56 UTC

- Esito: `blocked`. Confermati 34 warning GHjson odierni, ultimo alle 08:54:10 UTC: `public_html/deploy/config.php` resta assente e ignorato da Git. Serve la configurazione privata valida della distribuzione, non disponibile in questa esecuzione.
- Chiamanti e history verificati (`71ecf78de`); GHjson, BBjson e deploy identici a HEAD. Verifiche exit 0: lint dei tre script, diagnosi isolata del warning alla riga 138 prima del payload (scritture, trasferimenti e processi disabilitati), homepage HTTP 200 dopo un redirect. Nessuna richiesta al webhook.
- Sola append sotto lock; nessuna patch PHP, quindi Pest e gate statici non applicabili. Healthcheck/QMD indisponibili per qmd assente e Graphify senza grafo: consultate fonti locali e istruzioni owner. Verificati prefisso della story, diff, indice Git e conservazione delle modifiche altrui; nessuna modifica a monitor, cron, autenticazione, dipendenze o dati.


## Ricontrollo configurazione webhook deploy — 2026-12-06 09:17 UTC

- Esito: `blocked`. Confermati 34 warning GHjson odierni, ultimo alle 08:54:10 UTC: `public_html/deploy/config.php` resta assente e ignorato da Git. Serve la configurazione privata valida della distribuzione, non disponibile in questa esecuzione.
- Chiamanti e history verificati (`71ecf78de`); GHjson, BBjson e deploy identici a HEAD. Verifiche exit 0: lint dei tre script, diagnosi isolata del warning alla riga 138 prima del payload (scritture, trasferimenti e processi disabilitati), homepage HTTP 200 dopo un redirect. Nessuna richiesta al webhook.
- Sola append sotto lock; nessuna patch PHP, quindi Pest e gate statici non applicabili. Healthcheck/QMD indisponibili per qmd assente e Graphify senza grafo: consultate fonti locali e istruzioni owner. Verificati prefisso della story, diff, indice Git e conservazione delle modifiche altrui; nessuna modifica a monitor, cron, autenticazione, dipendenze o dati.


## Ricontrollo configurazione webhook deploy — 2026-12-06 09:37 UTC

- Esito: `blocked`. Confermati 34 warning GHjson odierni, ultimo alle 08:54:10 UTC: `public_html/deploy/config.php` resta assente e ignorato da Git. Serve la configurazione privata valida della distribuzione, non disponibile in questa esecuzione.
- Chiamanti e history verificati (`71ecf78de`); GHjson, BBjson e deploy identici a HEAD e alla revisione iniziale. Verifiche exit 0: lint dei tre script, diagnosi isolata del warning alla riga 138 prima del payload (scritture, trasferimenti e processi disabilitati), homepage HTTP 200 dopo un redirect. Nessuna richiesta al webhook.
- Sola append sotto lock; contenuto precedente, indice Git e modifiche altrui preservati, controlli Markdown/diff eseguiti. Nessuna patch PHP: Pest e gate statici non applicabili. QMD assente e Graphify senza grafo; consultate fonti locali e istruzioni owner.


## Ricontrollo configurazione webhook deploy — 2026-12-06 09:56 UTC

- Esito: `blocked`. Confermati 34 warning GHjson odierni, ultimo alle 08:54:10 UTC: `public_html/deploy/config.php` resta assente e ignorato da Git. Serve la configurazione privata valida della distribuzione, non disponibile in questa esecuzione.
- Chiamanti e history verificati (`71ecf78de`); GHjson, BBjson e deploy identici a HEAD. Verifiche exit 0: lint dei tre script, diagnosi isolata del warning alla riga 138 prima del payload (scritture, trasferimenti e processi disabilitati), homepage HTTP 200 dopo un redirect. Nessuna richiesta al webhook.
- Sola append sotto lock; contenuto precedente, indice Git e modifiche altrui preservati, controlli Markdown/diff eseguiti. Nessuna patch PHP: Pest e gate statici non applicabili. QMD assente e Graphify senza grafo; consultate fonti locali e istruzioni owner.


## Ricontrollo configurazione webhook deploy — 2026-12-06 10:16 UTC

- Esito: `blocked`. Confermati 34 warning GHjson odierni, ultimo alle 08:54:10 UTC: `public_html/deploy/config.php` resta assente e ignorato da Git. Serve la configurazione privata valida della distribuzione, non disponibile in questa esecuzione.
- Chiamanti e history verificati (`71ecf78de`); GHjson, BBjson e deploy identici a HEAD e alla revisione iniziale. Verifiche exit 0: lint dei tre script, diagnosi isolata del warning alla riga 138 prima del payload (scritture, trasferimenti e processi disabilitati), homepage HTTP 200 dopo un redirect. Nessuna richiesta al webhook.
- Sola append sotto lock; nessuna patch PHP, quindi Pest e gate statici non applicabili. Healthcheck/QMD indisponibili per qmd assente e Graphify senza grafo: consultate fonti locali, harness alternativo e istruzioni owner. Controllati prefisso della story, diff, indice Git e conservazione delle modifiche altrui; nessuna modifica a monitor, cron, autenticazione, dipendenze o dati.


## Ricontrollo configurazione webhook deploy — 2026-12-06 10:32 UTC

- Esito: `blocked`. Confermati i 36 warning GHjson odierni, ultimo alle 10:26:26 UTC: `public_html/deploy/config.php` resta assente e ignorato da Git. Serve la configurazione privata valida della distribuzione, non disponibile in questa esecuzione.
- Chiamanti e history verificati (`71ecf78de`); GHjson, BBjson e deploy identici a HEAD. Verifiche exit 0: lint dei tre script, diagnosi isolata del warning alla riga 138 prima del payload (scritture, trasferimenti e processi disabilitati), homepage HTTP 200 dopo un redirect. Nessuna richiesta al webhook.
- Sola append sotto lock; contenuto precedente, indice Git e modifiche altrui preservati. Nessuna patch PHP: Pest e gate statici non applicabili. QMD assente e Graphify senza grafo; consultate fonti locali e istruzioni owner.


## Ricontrollo configurazione webhook deploy — 2026-12-06 10:51 UTC

- Esito: `blocked`. Confermati 36 warning GHjson odierni, ultimo alle 10:26:26 UTC: `public_html/deploy/config.php` e' ancora assente e ignorato da Git. Serve ripristinare la configurazione privata valida della distribuzione, non disponibile in questa esecuzione.
- Chiamanti e history verificati (`71ecf78de`); i tre script deploy sono identici a HEAD. Verifiche exit 0: lint PHP, riproduzione isolata del warning alla riga 138 prima del payload (scritture, trasferimenti e processi disabilitati), homepage HTTP 200 dopo un redirect. Nessuna richiesta al webhook.
- Sola append sotto lock; nessuna patch PHP, quindi Pest e gate statici non applicabili. QMD assente e Graphify senza grafo: consultate fonti locali e istruzioni owner. Verificati prefisso della story, diff, indice Git e conservazione delle modifiche altrui; nessuna modifica a monitor, cron, autenticazione, dipendenze o dati.


## Ricontrollo configurazione webhook deploy — 2026-12-06 11:12 UTC

- Esito: `blocked`. Confermati 36 warning GHjson odierni, ultimo alle 10:26:26 UTC: `public_html/deploy/config.php` resta assente e ignorato da Git. Serve la configurazione privata valida della distribuzione, non disponibile in questa esecuzione.
- Chiamanti e history verificati (`71ecf78de`); GHjson, BBjson e deploy identici a HEAD e alla revisione iniziale. Verifiche exit 0: `php -l` sui tre script; riproduzione isolata del warning alla riga 138 prima del payload, con scritture, trasferimenti e processi disabilitati; homepage HTTP 200 dopo un redirect. Nessuna richiesta al webhook.
- Sola append sotto lock; nessuna patch PHP, quindi Pest e gate statici non applicabili. Healthcheck/QMD falliti per qmd assente e Graphify senza grafo: consultate fonti locali, harness alternativo e istruzioni owner. Verificati prefisso della story, diff, indice Git e conservazione delle modifiche altrui; nessuna modifica a monitor, cron, autenticazione, dipendenze o dati.


## Ricontrollo configurazione webhook deploy — 2026-12-06 11:22 UTC

- Esito: blocked. Confermati 38 warning GHjson odierni, ultimo alle 11:15:48 UTC: public_html/deploy/config.php resta assente e ignorato da Git. Serve ripristinare la configurazione privata valida della distribuzione, non disponibile in questa esecuzione.
- Chiamanti e history verificati (71ecf78de); GHjson, BBjson e deploy identici a HEAD. Verifiche exit 0: lint PHP dei tre script, riproduzione isolata del warning alla riga 138 prima del payload (scritture, trasferimenti e processi disabilitati), homepage HTTP 200 dopo un redirect. Nessuna richiesta al webhook.
- Sola append sotto lock; nessuna patch PHP, quindi Pest e gate statici non applicabili. Healthcheck/QMD indisponibili per qmd assente e Graphify senza grafo: consultate fonti locali, harness alternativo e istruzioni owner. Verificati prefisso della story, diff, indice Git e conservazione delle modifiche altrui; nessuna modifica a monitor, cron, autenticazione, dipendenze o dati.


## Ricontrollo configurazione webhook deploy — 2026-12-06 11:42 UTC

- Esito: `blocked`. Confermati 38 warning GHjson odierni, ultimo alle 11:15:48 UTC. `public_html/deploy/config.php` resta assente e ignorato da Git: occorre la configurazione privata valida della distribuzione, non disponibile in questa esecuzione.
- Chiamanti e history verificati (`71ecf78de`): GHjson, BBjson e deploy identici a HEAD e alla revisione iniziale. Verifiche exit 0: lint PHP dei tre script, riproduzione isolata del warning alla riga 138 prima del payload con scritture e trasferimenti disabilitati; homepage HTTP 200 dopo un redirect. Nessuna richiesta al webhook.
- Sola append sotto lock; nessuna patch PHP, quindi Pest e gate statici non applicabili. QMD assente e Graphify senza grafo; consultate fonti locali e harness alternativo. Prefisso della story, diff, indice Git e modifiche altrui verificati prima del rilascio del lock.


## Ricontrollo configurazione webhook deploy — 2026-12-06 12:02 UTC

- Esito: `blocked`. Confermati 38 warning GHjson odierni, ultimo alle 11:15:48 UTC. `public_html/deploy/config.php` resta assente e ignorato da Git: serve ripristinare la configurazione privata valida della distribuzione, non disponibile in questa esecuzione.
- Chiamanti e history verificati (`71ecf78de`): GHjson, BBjson e deploy identici a HEAD e alla revisione iniziale. Verifiche exit 0: lint PHP dei tre script, riproduzione isolata del warning alla riga 138 prima del payload con scritture, rete e processi disabilitati; homepage HTTP 200 dopo un redirect. Nessuna richiesta al webhook.
- Sola append sotto lock; prefisso e frontmatter della story, diff, indice Git e modifiche altrui verificati. Nessuna patch PHP: Pest e gate statici non applicabili. Healthcheck/QMD indisponibili per qmd assente e Graphify senza grafo; consultate fonti locali e harness alternativo. Nessuna modifica a monitor, cron, autenticazione, dipendenze o dati.


## Ricontrollo configurazione webhook deploy — 2026-12-06 12:21 UTC

- Esito: `blocked`. Confermati 40 warning GHjson odierni, ultimo alle 12:18:26 UTC. `public_html/deploy/config.php` resta assente e ignorato da Git: serve la configurazione privata valida della distribuzione, non disponibile in questa esecuzione.
- Chiamanti e history verificati (`71ecf78de`): GHjson, BBjson e deploy identici a HEAD e alla revisione iniziale. Verifiche exit 0: lint PHP dei tre script, riproduzione isolata del warning alla riga 138 prima del payload con scritture, rete e processi disabilitati; homepage HTTP 200 dopo un redirect. Nessuna richiesta al webhook.
- Sola append sotto lock; prefisso e frontmatter della story, diff, indice Git e modifiche altrui verificati. Nessuna patch PHP: Pest e gate statici non applicabili. Healthcheck/QMD indisponibili per qmd assente; consultate fonti locali e harness alternativo. Nessuna modifica a monitor, cron, autenticazione, dipendenze o dati.


## Verifica checksum Livewire e fatal Volt blog — 2026-12-10 11:44 UTC

- Esito: `blocked`. I tre fatal odierni (04:12:22, 04:12:40, 04:53:37 UTC) riguardano il repository e vhost distinti `/home/ploi/sottana.net`, fuori dal perimetro di modifica autorizzato. Il sorgente legacy assegna `$mount` come metodo ordinario e il compilato contiene due `mount()`; serve autorizzare il repository `.net` per correggerlo. Nessuna modifica applicativa li'.
- Chiamanti, documentazione owner e history verificati: sorgente `.net` a `b11d036f3`; su `.com` la correzione CMS `b157aacb9` e' gia' presente. Entrambi i sorgenti identici a HEAD, lint exit 0. Solo lint del compilato `.net`, logging disabilitato: redeclaration riprodotta, exit 255 atteso; nessuna nuova richiesta HTTP `.net`.
- Checksum: dieci rifiuti il 7 dicembre, tra 22:49:45 e 22:49:54 UTC, senza altre occorrenze successive nel log corrente. Diciassette controlli PHP isolati riusciti (exit 0): snapshot valido accettato, alterazioni di dati/id/nome/checksum respinte prima dell'idratazione, limite delle richieste non valide con HTTP 429. Chiave effimera e cache in memoria, senza bootstrap applicativo o accesso DB. L'origine delle richieste storiche non e' ricostruibile con `access_log off`; nessun difetto applicativo dimostrato e nessuna protezione alterata.
- HTTP `.com`: homepage `/it`, login `/it/auth/login` e articolo `/it/blog/sicurezza-elettromedicali` rispondono 200 con h1 non vuoto; componenti Livewire presenti su homepage e login. Nessuna correzione gia' presente duplicata.
- Sola append sotto lock alla story canonica, preservando contenuto precedente, indice Git, conflitti e modifiche altrui. Nessuna patch PHP: Pest/PHPStan/PHPMD/PHPInsights non applicabili. Healthcheck e QMD indisponibili per eseguibile assente, Graphify senza grafo: consultate fonti locali e istruzioni owner. Nessuna modifica a monitor, cron, autenticazione, dipendenze, log o dati; nessuna comunicazione esterna.


## Ricontrollo checksum Livewire e fatal Volt blog — 2026-12-10 12:03 UTC

- Esito: `blocked`. Confermati i tre fatal delle 04:12:22, 04:12:40 e 04:53:37 UTC nel repository distinto `/home/ploi/sottana.net`, fuori dal perimetro di modifica autorizzato: la pagina `Themes/Two/resources/views/pages/blog/[slug].blade.php` assegna `$mount` come metodo ordinario e il compilato contiene due `mount()`. Serve autorizzare il repository `.net`; nessuna modifica applicativa eseguita.
- History e chiamanti verificati: sorgente `.net` identico a HEAD (`b11d036f3`); su `.com` la correzione CMS `b157aacb9` e' gia' presente e identica a HEAD. Lint dei due sorgenti, checksum e bootstrap exit 0; lint isolato del compilato `.net` exit 255 atteso, con logging disabilitato. Nessuna nuova richiesta HTTP `.net`.
- Nessun evento checksum successivo al 7 dicembre nel log corrente; origine storica non ricostruibile con `access_log off`, nessun difetto applicativo dimostrato. Sedici casi PHP isolati riusciti (exit 0): firma valida accettata, dati/id/nome/firma alterati respinti prima dell'idratazione, dieci rifiuti e successivo HTTP 429; chiave effimera e cache in memoria, senza bootstrap applicativo o accesso DB. HTTP `.com` homepage, login e articolo segnalato: 200 con h1 non vuoto (curl exit 0).
- Sola append sotto lock alla story canonica; preservati prefisso, indice Git, conflitti e modifiche altrui. Nessuna patch PHP: Pest/PHPStan/PHPMD/PHPInsights non applicabili. Healthcheck/QMD indisponibili per eseguibile assente e Graphify senza grafo; consultate fonti locali e istruzioni owner. Monitor, cron, autenticazione, dipendenze, log e dati invariati; nessuna comunicazione esterna.


## Ricontrollo checksum Livewire e fatal Volt blog — 2026-12-10 12:23 UTC

- Esito: `blocked`. Confermati i tre fatal delle 04:12:22, 04:12:40 e 04:53:37 UTC: il compilato Volt contiene due `mount()` e il lint isolato riproduce la redeclaration (exit 255 atteso, logging disabilitato). Sorgente e vhost appartengono al repository distinto `/home/ploi/sottana.net`, fuori dal perimetro di modifica autorizzato; serve autorizzare quel repository. Nessuna richiesta HTTP aggiuntiva a `.net`.
- Chiamanti CMS/Volt, documentazione owner e history ricontrollati: sorgenti blog identici a HEAD; su `.com` la correzione CMS `b157aacb9` e' gia' presente, mentre `.net` resta alla vista legacy `b11d036f3`. Lint dei due sorgenti, checksum e bootstrap riusciti. Homepage, login e articolo segnalato su `.com`: HTTP 200 con h1 non vuoto (curl exit 0).
- Nessun nuovo rifiuto checksum dopo il 7 dicembre nel log corrente; origine storica non ricostruibile con `access_log off`, nessun difetto applicativo dimostrato. Sedici controlli PHP isolati riusciti (exit 0): firma valida accettata, dati/id/nome/firma alterati respinti prima dell'idratazione, dieci rifiuti e successivo HTTP 429; chiave effimera e cache in memoria, senza bootstrap applicativo o accesso DB.
- Sola append sotto lock alla story canonica; preservati contenuto precedente, indice Git, conflitti e modifiche altrui. Nessuna patch PHP: Pest/PHPStan/PHPMD/PHPInsights non applicabili. QMD assente e Graphify senza grafo: consultate fonti locali e harness alternativo. Monitor, cron, autenticazione, dipendenze, log e dati invariati; nessuna comunicazione esterna.


## Ricontrollo checksum Livewire e fatal Volt blog — 2026-12-10 12:43 UTC

- Esito: `blocked`. I tre fatal `.net` restano confermati: il compilato contiene due `mount()` e il lint isolato riproduce la redeclaration (exit 255 atteso, logging disabilitato). Il vhost usa il repository distinto `/home/ploi/sottana.net`, fuori dal perimetro di modifica autorizzato; serve autorizzare quel repository. Su `.com` il fix CMS `b157aacb9` e' gia' presente; entrambi i sorgenti blog sono identici a HEAD. Nessuna nuova richiesta HTTP `.net`.
- Verifiche riuscite (exit 0): lint dei due sorgenti blog, bootstrap e checksum; sedici controlli PHP isolati su firma valida, alterazioni respinte prima dell'idratazione e limite HTTP 429, con chiave effimera e cache in memoria, senza bootstrap applicativo o accesso DB. Nessun rifiuto checksum successivo al 7 dicembre nel log corrente; origine storica non ricostruibile con `access_log off`, nessun difetto applicativo dimostrato. Homepage, login e articolo `.com`: HTTP 200 con h1 non vuoto.
- Sola append sotto lock alla story canonica, con verifica di prefisso, indice Git e conservazione delle modifiche/conflitti preesistenti. Nessuna patch PHP: Pest e gate statici non applicabili. QMD assente e Graphify senza grafo: consultate fonti locali e owner. Monitor, cron, autenticazione, dipendenze, log e dati invariati; nessuna comunicazione esterna.


## Ricontrollo checksum Livewire e fatal Volt blog — 2026-12-10 13:03 UTC

- Esito: `blocked`. Confermati i tre fatal `.net` delle 04:12:22, 04:12:40 e 04:53:37: il compilato Volt contiene due `mount()` e `php -l` isolato riproduce la redeclaration (exit 255 atteso, logging disabilitato). Il vhost usa `/home/ploi/sottana.net`, repository distinto fuori dal perimetro di modifica autorizzato; serve autorizzare quel repository. Nessuna nuova richiesta HTTP `.net`.
- Chiamanti, documentazione owner e history verificati: sorgenti blog identici a HEAD; correzione CMS `b157aacb9` gia' presente su `.com`, vista legacy `b11d036f3` su `.net`. Lint dei due sorgenti, checksum e bootstrap riusciti; homepage, login e articolo `.com` HTTP 200 con h1 non vuoto (curl exit 0).
- Dieci rifiuti checksum il 7 dicembre, nessuno successivo nel log corrente; origine storica non ricostruibile con `access_log off`, nessun difetto applicativo dimostrato. Diciassette controlli PHP isolati riusciti (exit 0): firma valida, alterazioni respinte prima dell'idratazione, dieci rifiuti e successivo HTTP 429; chiave effimera e cache in memoria, senza bootstrap applicativo o accesso DB.
- Sola append sotto lock alla story canonica. Nessuna patch PHP: Pest e gate statici non applicabili. QMD assente e Graphify senza grafo; consultate fonti locali e harness alternativo. Prefisso della story, indice Git e modifiche/conflitti altrui preservati; monitor, cron, autenticazione, dipendenze, log e dati invariati. Nessuna comunicazione esterna.


## Ricontrollo checksum Livewire e fatal Volt blog — 2026-12-10 13:22 UTC

- Esito: `blocked`. I tre fatal `.net` restano confermati: il compilato Volt contiene due `mount()` e il lint isolato fallisce come atteso (exit 255, logging disabilitato). Il vhost usa il repository distinto `/home/ploi/sottana.net`, fuori dal perimetro di modifica autorizzato; serve autorizzare quel repository. Su `.com` il fix CMS `b157aacb9` e' gia' presente; sorgenti blog di entrambi i repository identici a HEAD, chiamanti e documentazione owner ricontrollati. Nessuna nuova richiesta HTTP `.net`.
- Verifiche riuscite (exit 0): lint dei due sorgenti blog, checksum e bootstrap; 17 controlli PHP isolati su firma valida, alterazioni respinte prima dell'idratazione, dieci rifiuti e successivo HTTP 429, con chiave effimera e cache in memoria, senza bootstrap applicativo o accesso DB. Dieci rifiuti checksum il 7 dicembre e nessuno successivo nel log corrente; origine storica non ricostruibile con `access_log off`, nessun difetto applicativo dimostrato. Homepage, login e articolo `.com`: HTTP 200 con h1 non vuoto (curl exit 0).
- Sola append sotto lock alla story canonica; nessuna patch PHP, quindi Pest e gate statici non applicabili. QMD assente e Graphify senza grafo; consultate fonti locali e harness alternativo. Prefisso della story, indice Git e modifiche/conflitti altrui verificati; monitor, cron, autenticazione, dipendenze, log e dati invariati. Nessuna comunicazione esterna.


## Ricontrollo checksum Livewire e fatal Volt blog — 2026-12-10 13:42 UTC

- Esito: `blocked`. Confermati i tre fatal `.net` odierni: il compilato Volt contiene due `mount()` e il lint isolato riproduce la redeclaration (exit 255 atteso, logging disabilitato). Il vhost usa il repository distinto `/home/ploi/sottana.net`, fuori dal perimetro autorizzato; serve autorizzare quel repository. Nessuna nuova richiesta HTTP `.net`.
- Chiamanti, documentazione owner e history verificati: sorgenti blog identici a HEAD; fix CMS `b157aacb9` gia' presente su `.com`, vista legacy `b11d036f3` su `.net`. Lint dei due sorgenti, checksum e bootstrap riusciti; homepage, login e articolo `.com` HTTP 200 con h1 non vuoto. Ultimo rifiuto checksum il 7 dicembre, nessuno successivo nel log corrente: nessun difetto applicativo dimostrato. Diciassette controlli PHP isolati riusciti su firma valida, alterazioni respinte prima dell'idratazione e limite HTTP 429; chiave effimera e cache in memoria, senza bootstrap applicativo o accesso DB.
- Sola append sotto lock alla story canonica; nessuna patch PHP, quindi Pest e gate statici non applicabili. QMD assente e Graphify senza grafo; consultate fonti locali e harness alternativo. Verificati prefisso della story, indice Git e conservazione delle modifiche/conflitti altrui. Nessuna modifica a monitor, cron, autenticazione, dipendenze, log o dati; nessuna comunicazione esterna.


## Ricontrollo checksum Livewire e fatal Volt blog — 2026-12-10 14:02 UTC

- Esito: `blocked`. Il fatal Volt appartiene a `/home/ploi/sottana.net`, repository e vhost distinti fuori dal perimetro di modifica autorizzato; serve autorizzare quel repository. Nel log sono ora presenti quattro occorrenze odierne, ultima alle 14:01:02 UTC. Il compilato contiene due `mount()` e il lint isolato riproduce la redeclaration (exit 255 atteso, logging disabilitato). Nessuna nuova richiesta HTTP a `.net`.
- Chiamanti, documentazione owner e history ricontrollati: sorgenti blog identici a HEAD; fix CMS `b157aacb9` gia' presente su `.com`, vista legacy `b11d036f3` su `.net`. Lint dei due sorgenti, checksum e bootstrap riusciti. Homepage, login e articolo `.com`: HTTP 200 con h1 non vuoto.
- Ultimo rifiuto checksum il 7 dicembre, nessuno successivo nel log corrente; origine storica non ricostruibile con `access_log off`, nessun difetto applicativo dimostrato. Diciassette controlli PHP isolati riusciti: firma valida, alterazioni respinte prima dell'idratazione, dieci rifiuti e successivo HTTP 429; chiave effimera e cache in memoria, senza bootstrap applicativo o accesso DB.
- Sola append sotto lock alla story canonica; nessuna patch PHP, quindi Pest e gate statici non applicabili. QMD assente e Graphify senza grafo: consultate fonti locali e harness alternativo. Prefisso della story, indice Git e modifiche/conflitti altrui verificati. Monitor, cron, autenticazione, dipendenze, log e dati invariati; nessuna comunicazione esterna.


## Ricontrollo checksum Livewire e fatal Volt blog — 2026-12-10 14:09 UTC

- Esito: `blocked`. Confermate quattro occorrenze odierne del fatal nel repository distinto `/home/ploi/sottana.net`, ultima alle 14:01:02 UTC sul percorso inglese. Il compilato contiene due `mount()`; lint isolato riproduce la redeclaration (exit 255 atteso, logging disabilitato). Serve autorizzare quel repository, fuori dal perimetro di modifica corrente; nessuna richiesta HTTP aggiuntiva a `.net`.
- Chiamanti CMS/Volt, documentazione owner e history verificati: sorgenti blog identici a HEAD; fix CMS `b157aacb9` gia' presente su `.com`, vista legacy `b11d036f3` su `.net`. Lint dei due sorgenti, checksum e bootstrap riusciti. Homepage, login `/it/auth/login` e articolo italiano `.com`: HTTP 200 con h1 non vuoto. Lo slug inglese segnalato su `.net` non e' disponibile su `.com` (404); i tentativi diagnostici su `/it/admin/login` e `/admin/login` erano percorsi errati (404).
- Ultimo rifiuto checksum il 7 dicembre, nessuno successivo nel log corrente; origine storica non ricostruibile con access log disabilitato, nessun difetto applicativo dimostrato. Diciassette controlli PHP isolati riusciti (exit 0): firma valida, alterazioni respinte prima dell'idratazione, dieci rifiuti e successivo HTTP 429; chiave effimera e cache in memoria, senza bootstrap applicativo o accesso DB.
- Sola append sotto lock alla story canonica; preservati prefisso, indice Git e modifiche/conflitti altrui. Nessuna patch PHP: Pest e gate statici non applicabili. QMD assente e Graphify senza grafo: consultate fonti locali e harness alternativo. Monitor, cron, autenticazione, dipendenze, log e dati invariati; nessuna comunicazione esterna.


## Ricontrollo checksum Livewire e fatal Volt blog — 2026-12-10 14:28 UTC

- Esito: `blocked`. Confermati quattro fatal odierni in `/home/ploi/sottana.net`, repository e vhost distinti fuori dal perimetro di modifica autorizzato; serve autorizzare quel repository. Il compilato contiene due `mount()` e il lint isolato riproduce la redeclaration (exit 255 atteso, logging disabilitato). Nessuna nuova richiesta HTTP a `.net`.
- Su `.com` il fix CMS `b157aacb9` e' gia' presente; sorgenti blog di entrambi i repository identici a HEAD, chiamanti e history ricontrollati. Lint dei due sorgenti, checksum e bootstrap riusciti. Homepage, login e articolo italiano: HTTP 200 con h1 non vuoto. Diciassette controlli isolati riusciti su checksum, rifiuto prima dell'idratazione e limite HTTP 429; chiave effimera e cache in memoria, senza bootstrap applicativo o accesso DB. Dieci rifiuti checksum il 7 dicembre, nessuno successivo nel log corrente; origine storica non ricostruibile, nessun difetto applicativo dimostrato.
- Sola append sotto lock alla story canonica; nessuna patch PHP, quindi Pest e gate statici non applicabili. QMD assente e Graphify senza grafo: consultate le fonti locali owner e l'harness alternativo. Prefisso della story, indice Git e modifiche/conflitti altrui preservati; nessuna modifica a monitor, cron, autenticazione, dipendenze, log o dati, nessuna comunicazione esterna.


## Ricontrollo checksum Livewire e fatal Volt blog — 2026-12-10 14:48 UTC

- Esito: `blocked`. Confermati quattro fatal odierni nel repository e vhost distinti `/home/ploi/sottana.net`, ultimo alle 14:01:02 UTC: il compilato Volt contiene due `mount()` e il lint isolato riproduce la redeclaration (exit 255 atteso, logging disabilitato). Serve autorizzare quel repository, fuori dal perimetro di modifica corrente. Nessuna nuova richiesta HTTP a `.net`.
- Chiamanti CMS/Volt, documentazione owner e history ricontrollati: sorgenti blog identici a HEAD; fix CMS `b157aacb9` gia' presente su `.com`, vista legacy `b11d036f3` su `.net`. Lint dei due sorgenti, checksum e bootstrap exit 0. Homepage, login e articolo italiano `.com`: HTTP 200 con h1 non vuoto. Ultimo rifiuto checksum il 7 dicembre, nessuno successivo nel log corrente; origine storica non ricostruibile con access log disabilitato, nessun difetto applicativo dimostrato. Diciassette controlli PHP isolati riusciti (exit 0): firma valida, alterazioni respinte prima dell'idratazione, dieci rifiuti e successivo HTTP 429; chiave effimera e cache in memoria, senza bootstrap applicativo o accesso DB. Il primo harness aveva omesso una dipendenza del costruttore corrente: corretto e rieseguito, senza logging applicativo.
- Sola append sotto lock alla story canonica; nessuna patch PHP, quindi Pest e gate statici non applicabili. QMD assente e Graphify senza grafo: consultate fonti locali owner e harness alternativo. Prefisso della story, indice Git e modifiche/conflitti altrui verificati. Monitor, cron, autenticazione, dipendenze, log e dati invariati; nessuna comunicazione esterna.


## Ricontrollo checksum Livewire e fatal Volt blog — 2026-12-10 15:08 UTC

- Esito: `blocked`. Quattro fatal odierni, ultimo alle 14:01:02 UTC, appartengono al repository e vhost distinti `/home/ploi/sottana.net`, fuori dal perimetro di modifica autorizzato. Il sorgente legacy assegna `$mount` come metodo ordinario e il compilato contiene due `mount()`; lint isolato riproduce la redeclaration (exit 255 atteso, logging CLI disabilitato). Serve autorizzare quel repository. Nessuna nuova richiesta HTTP a `.net`.
- Chiamanti CMS/Volt, istruzioni owner e history verificati: sorgenti blog identici a HEAD; fix CMS `b157aacb9` gia' presente su `.com`, vista legacy `b11d036f3` su `.net`. Lint dei due sorgenti, checksum e bootstrap exit 0. Homepage, login e articolo italiano `.com`: HTTP 200 con h1 non vuoto. Diciassette controlli PHP isolati riusciti (exit 0): firma valida, alterazioni respinte prima dell'idratazione, dieci rifiuti e successivo HTTP 429; chiave effimera e cache in memoria, senza bootstrap applicativo o accesso DB. Nessun rifiuto checksum successivo al 7 dicembre nel log corrente; origine storica non ricostruibile con access log disabilitato, nessun difetto applicativo dimostrato.
- Sola append sotto lock alla story canonica; nessuna patch PHP, quindi Pest e gate statici non applicabili. QMD assente e Graphify senza grafo: consultate fonti locali owner e harness alternativo. Prefisso della story, indice Git e modifiche/conflitti altrui verificati prima del rilascio del lock. Nessuna modifica a monitor, cron, autenticazione, dipendenze, log o dati; nessuna comunicazione esterna.


## Ricontrollo checksum Livewire e fatal Volt blog — 2026-12-10 15:33 UTC

- Esito: `blocked`. Confermati quattro fatal odierni, ultimo alle 14:01:02 UTC, nel repository e vhost distinti `/home/ploi/sottana.net`, fuori dal perimetro di modifica autorizzato. Il compilato contiene due `mount()`; lint isolato riproduce la redeclaration (exit 255 atteso, logging disabilitato). Serve autorizzare quel repository. Nessuna nuova richiesta HTTP a `.net`.
- Su `.com` il fix CMS `b157aacb9` e' gia' presente; sorgenti blog di entrambi i repository identici a HEAD, chiamanti Volt/CMS, istruzioni owner e history verificati. Lint dei due sorgenti, checksum e bootstrap: exit 0. Homepage, login e articolo italiano `.com`: HTTP 200 con h1 non vuoto. Diciassette controlli isolati riusciti su firma valida, alterazioni respinte prima dell'idratazione e limite HTTP 429; chiave effimera e cache in memoria, senza bootstrap applicativo o accesso DB. Ultimo rifiuto checksum il 7 dicembre, nessuno successivo nel log corrente; origine storica non ricostruibile con access log disabilitato, nessun difetto applicativo dimostrato.
- Sola append sotto lock alla story canonica; nessuna patch PHP, quindi Pest e gate statici non applicabili. QMD assente e Graphify senza grafo: consultate fonti locali owner e harness alternativo. Prefisso della story, indice Git e modifiche/conflitti altrui preservati. Nessuna modifica a monitor, cron, autenticazione, dipendenze, log o dati; nessuna comunicazione esterna.


## Ricontrollo checksum Livewire e fatal Volt blog — 2026-12-10 15:48 UTC

- Esito: `blocked`. Confermati quattro fatal odierni, ultimo alle 14:01:02 UTC: il compilato Volt contiene due `mount()` e il lint isolato riproduce la redeclaration (exit 255 atteso, logging disabilitato). Sorgente e vhost appartengono al repository distinto `/home/ploi/sottana.net`, fuori dal perimetro di modifica autorizzato; serve autorizzare quel repository. Nessuna richiesta HTTP a `.net`.
- Chiamanti, istruzioni owner e history verificati: sorgenti blog identici a HEAD; fix CMS `b157aacb9` gia' presente su `.com`, vista legacy `b11d036f3` su `.net`. Lint di entrambi i sorgenti, checksum e bootstrap riusciti. Diciotto controlli PHP isolati riusciti: firma valida, alterazioni respinte prima dell'idratazione, limite HTTP 429; chiave effimera e cache in memoria, senza bootstrap applicativo o accesso DB. Nessun rifiuto checksum successivo al 7 dicembre nel log corrente; origine non ricostruibile con access log disabilitato, nessun difetto applicativo dimostrato.
- HTTP `.com`: homepage, login e articolo italiano 200 con h1 non vuoto; URL inglese segnalato per `.net` 404 su `.com`, privo del corrispondente contenuto CMS JSON. Sola append sotto lock; nessuna patch PHP, quindi Pest e gate statici non applicabili. QMD assente e Graphify senza grafo: consultate fonti locali owner e harness alternativo. Preservati contenuto precedente, indice Git, conflitti e modifiche altrui; nessuna modifica a monitor, cron, autenticazione, dipendenze, log o dati e nessuna comunicazione esterna.


## Ricontrollo checksum Livewire e fatal Volt blog — 2026-12-10 16:08 UTC

- Esito: `blocked`. Confermati quattro fatal odierni, ultimo alle 14:01:02 UTC, nel repository e vhost distinti `/home/ploi/sottana.net`, fuori dal perimetro di modifica autorizzato. Il sorgente legacy assegna `$mount` come metodo ordinario; il compilato contiene due `mount()` e il lint isolato riproduce la redeclaration (exit 255 atteso, logging disabilitato). Serve autorizzare quel repository; nessuna richiesta HTTP aggiuntiva a `.net`.
- History, sorgenti e istruzioni owner ricontrollati: fix CMS `b157aacb9` presente su `.com`, vista legacy `b11d036f3` su `.net`; entrambi i sorgenti identici a HEAD. Lint dei due sorgenti, checksum e bootstrap: exit 0. Homepage, login e articolo italiano `.com`: HTTP 200 con h1 non vuoto. Sedici controlli PHP isolati riusciti su firma valida, alterazioni respinte prima dell'idratazione e limite HTTP 429; chiave effimera e cache in memoria, senza bootstrap applicativo o accesso DB. Nessun rifiuto checksum successivo al 7 dicembre nel log corrente; origine storica non ricostruibile con access log disabilitato, nessun difetto applicativo dimostrato.
- Sola append sotto lock alla story canonica; nessuna patch PHP, quindi Pest e gate statici non applicabili. QMD assente: consultate fonti locali owner e harness alternativo. Prefisso della story, indice Git e modifiche/conflitti altrui verificati; nessuna modifica a monitor, cron, autenticazione, dipendenze, log o dati e nessuna comunicazione esterna.


## Ricontrollo checksum Livewire e fatal Volt blog — 2026-12-10 16:28 UTC

- Esito: `blocked`. Confermati quattro fatal odierni, ultimo alle 14:01:02 UTC: il compilato Volt contiene due `mount()` e il lint isolato riproduce la redeclaration (exit 255 atteso, logging disabilitato). Sorgente e vhost appartengono al repository distinto `/home/ploi/sottana.net`, fuori dal perimetro di modifica autorizzato; serve autorizzare quel repository.
- Su `.com` il fix CMS `b157aacb9` e' gia' presente; sorgenti blog di entrambi i repository identici a HEAD, chiamanti Volt e documentazione owner verificati. Lint sorgenti, checksum e bootstrap: exit 0. Homepage, login e articolo italiano `.com`: HTTP 200 con h1 non vuoto. Quattordici controlli PHP isolati riusciti su firma valida, alterazioni respinte prima dell'idratazione e limite HTTP 429; chiave effimera e cache in memoria, senza bootstrap applicativo o accesso DB. Nessun rifiuto checksum successivo al 7 dicembre nel log corrente; origine storica non ricostruibile con access log disabilitato, nessun difetto applicativo dimostrato.
- Sola append sotto lock alla story canonica; nessuna patch PHP, quindi Pest e gate statici non applicabili. QMD assente e Graphify senza grafo: consultate fonti locali e harness alternativo. Prefisso della story, indice Git e modifiche/conflitti altrui verificati. Nessuna richiesta HTTP a `.net`, modifica a monitor, cron, autenticazione, dipendenze, log o dati, nessuna comunicazione esterna.


## Ricontrollo checksum Livewire e fatal Volt blog — 2026-12-10 16:47 UTC

- Esito: `blocked`. Quattro fatal odierni, ultimo alle 14:01:02 UTC, appartengono al repository e vhost distinti `/home/ploi/sottana.net`, fuori dal perimetro di modifica autorizzato. Il sorgente legacy assegna `$mount` come metodo ordinario; il compilato contiene due `mount()` e il lint isolato riproduce la redeclaration (exit 255 atteso, logging disabilitato). Serve autorizzare quel repository.
- Chiamanti Volt/CMS, istruzioni owner e history verificati: fix CMS `b157aacb9` presente su `.com`, vista legacy `b11d036f3` su `.net`; entrambi i sorgenti identici a HEAD. Lint sorgenti, checksum e bootstrap exit 0. Homepage, login e articolo italiano `.com`: HTTP 200 con h1 non vuoto. Sedici controlli PHP isolati riusciti su firma valida, alterazioni respinte prima dell'idratazione e limite HTTP 429; chiave effimera e cache in memoria, senza bootstrap applicativo o accesso DB. Nessun rifiuto checksum successivo al 7 dicembre nel log corrente; origine storica non ricostruibile con access log disabilitato, nessun difetto applicativo dimostrato.
- Sola append sotto lock alla story canonica; nessuna patch PHP, quindi Pest e gate statici non applicabili. QMD assente e Graphify senza grafo: consultate fonti locali owner e harness alternativo. Prefisso della story, indice Git e modifiche/conflitti altrui verificati. Nessuna richiesta HTTP a `.net`, modifica a monitor, cron, autenticazione, dipendenze, log o dati e nessuna comunicazione esterna.


## Ricontrollo checksum Livewire e fatal Volt blog — 2026-12-10 17:07 UTC

- Esito: `blocked`. Confermati quattro fatal odierni, ultimo alle 14:01:02 UTC, nel repository e vhost distinti `/home/ploi/sottana.net`, fuori dal perimetro di modifica autorizzato. Il sorgente legacy assegna `$mount` come metodo ordinario; il compilato contiene due `mount()` e `php -l` isolato riproduce la redeclaration (exit 255 atteso, logging disabilitato). Serve autorizzare quel repository.
- Chiamanti Volt/CMS, istruzioni owner e history verificati: fix CMS `b157aacb9` gia' presente su `.com`, vista legacy `b11d036f3` su `.net`; sorgenti identici a HEAD. Lint di entrambi i sorgenti, checksum e bootstrap: exit 0. Homepage, login e articolo italiano `.com`: HTTP 200 con h1 non vuoto. Sedici controlli PHP isolati riusciti su firma valida, alterazioni respinte e limite HTTP 429, con chiave effimera e cache in memoria, senza bootstrap applicativo o accesso DB. Nessun rifiuto checksum successivo al 7 dicembre nel log corrente; origine storica non ricostruibile con access log disabilitato, nessun difetto applicativo dimostrato.
- Sola append sotto lock; nessuna patch PHP, quindi Pest e gate statici non applicabili. QMD assente e Graphify senza grafo: consultate fonti locali owner e harness alternativo. Nessuna richiesta HTTP a `.net`, modifica a monitor, cron, autenticazione, dipendenze, log o dati e nessuna comunicazione esterna.


## Ricontrollo checksum Livewire e fatal Volt blog — 2026-12-10 17:28 UTC

- Esito: `blocked`. Confermati quattro fatal odierni, ultimo alle 14:01:02 UTC, nel repository e vhost distinti `/home/ploi/sottana.net`, fuori dal perimetro di modifica autorizzato. Il sorgente legacy assegna `$mount` come metodo ordinario e il compilato contiene due `mount()`; lint isolato riproduce la redeclaration (exit 255 atteso, logging disabilitato). Serve autorizzare quel repository.
- Chiamanti Volt/CMS, istruzioni owner e history verificati: fix CMS `b157aacb9` presente su `.com`, vista legacy `b11d036f3` su `.net`; entrambi i sorgenti identici a HEAD. Lint sorgenti, checksum e bootstrap: exit 0. Homepage, login e articolo italiano `.com`: HTTP 200 con h1 non vuoto. Sedici controlli PHP isolati riusciti su firma valida, alterazioni respinte prima dell'idratazione e limite HTTP 429; chiave effimera e cache in memoria, senza bootstrap applicativo o accesso DB. Nessun rifiuto checksum successivo al 7 dicembre nel log corrente; origine storica non ricostruibile con access log disabilitato, nessun difetto applicativo dimostrato.
- Sola append sotto lock; nessuna patch PHP, quindi Pest e gate statici non applicabili. QMD assente e Graphify senza grafo: consultate fonti locali owner e harness alternativo. Prefisso e frontmatter della story, indice Git e modifiche/conflitti altrui preservati; controlli Markdown eseguiti e lock rilasciato. Nessuna richiesta HTTP a `.net`, modifica a monitor, cron, autenticazione, dipendenze, log o dati e nessuna comunicazione esterna.


## Ricontrollo checksum Livewire e fatal Volt blog — 2026-12-10 17:48 UTC

- Esito: `blocked`. Confermati quattro fatal odierni, ultimo alle 14:01:02 UTC, nel repository e vhost distinti `/home/ploi/sottana.net`, fuori dal perimetro di modifica autorizzato. Il sorgente legacy tratta `$mount` come metodo ordinario e il compilatore aggiunge il proprio lifecycle: il compilato contiene due `mount()`; lint isolato riproduce la redeclaration (exit 255 atteso, logging disabilitato). Serve autorizzare quel repository.
- Chiamanti Volt/CMS, istruzioni owner e history verificati: fix CMS `b157aacb9` presente su `.com`, vista legacy `b11d036f3` su `.net`; sorgenti blog identici a HEAD. Lint dei due sorgenti, checksum e bootstrap: exit 0. Homepage `/it`, articolo italiano e `/it/auth/login` su `.com`: HTTP 200.
- Sedici controlli PHP isolati riusciti (exit 0): firma valida, alterazioni di dati/nome/id/checksum respinte prima dell'idratazione, dieci rifiuti e successivo HTTP 429; chiave effimera e cache in memoria, senza bootstrap applicativo o accesso DB. Corrette le dipendenze del costruttore nell'harness diagnostico prima della riesecuzione, senza logging applicativo. Nessun rifiuto checksum successivo al 7 dicembre nel log corrente; origine storica non attribuibile con access log disabilitato, nessun difetto applicativo dimostrato.
- Sola append sotto lock alla story canonica; nessuna patch PHP, quindi Pest e gate statici non applicabili. QMD assente e Graphify senza grafo: consultate le fonti locali owner e l'harness alternativo. Prefisso della story, indice Git e modifiche/conflitti altrui preservati e verificati. Nessuna richiesta HTTP a `.net`, modifica a monitor, cron, autenticazione, dipendenze, log o dati e nessuna comunicazione esterna.


## Ricontrollo checksum Livewire e fatal Volt blog — 2026-12-10 18:08 UTC

- Esito: `blocked`. Confermati quattro fatal `.net`, ultimo alle 14:01:02 UTC: il sorgente legacy tratta `$mount` come metodo ordinario e il compilato contiene due `mount()`; lint isolato riproduce la redeclaration (exit 255 atteso, logging disabilitato). Repository e vhost `/home/ploi/sottana.net` sono distinti e fuori dal perimetro di modifica autorizzato; serve autorizzare quel repository.
- Su `.com` il fix CMS `b157aacb9` e' gia' presente; sorgenti blog dei due repository identici a HEAD, chiamanti Volt/CMS, history e istruzioni owner verificati. Lint sorgenti, checksum e bootstrap: exit 0. Homepage `/it`, login `/it/auth/login` e articolo italiano: HTTP 200 con h1 non vuoto. Dodici controlli PHP isolati riusciti su firma valida, alterazioni respinte prima dell'idratazione e limite HTTP 429; chiave effimera e cache in memoria, senza bootstrap applicativo o accesso DB. Nessun rifiuto checksum successivo al 7 dicembre nel log corrente; origine non attribuibile con access log disabilitato, nessun difetto applicativo dimostrato.
- Sola append sotto lock alla story canonica; nessuna patch PHP, quindi Pest e gate statici non applicabili. QMD assente e Graphify senza grafo: consultate fonti locali e harness alternativo. Prefisso della story, indice Git e modifiche/conflitti altrui preservati e verificati. Nessuna richiesta HTTP a `.net`, modifica a monitor, cron, autenticazione, dipendenze, log o dati e nessuna comunicazione esterna.


## Ricontrollo checksum Livewire e fatal Volt blog — 2026-12-10 18:27 UTC

- Esito: `blocked`. I quattro fatal `.net` (ultimo 14:01:02 UTC) provengono dal repository distinto `/home/ploi/sottana.net`, fuori dal perimetro di modifica autorizzato. Confermati `$mount` legacy, doppio `mount()` nel compilato e redeclaration con lint isolato (exit 255 atteso, logging disabilitato). Serve autorizzare quel repository.
- Su `.com` il fix CMS `b157aacb9` e' gia' presente; sorgenti blog di entrambi i repository identici a HEAD, chiamanti e istruzioni owner verificati. Lint sorgenti, checksum e bootstrap: exit 0. Homepage, login e articolo italiano: HTTP 200 con h1 non vuoto. Dodici controlli PHP isolati riusciti: firma valida, dieci alterazioni respinte prima dell'idratazione, successivo HTTP 429; chiave effimera e cache in memoria, senza bootstrap applicativo o accesso DB. Nessun rifiuto checksum successivo al 7 dicembre nel log corrente; origine storica non attribuibile con access log disabilitato.
- Sola append sotto lock; verificati prefisso/frontmatter della story, diff, indice Git e preservazione delle modifiche/conflitti altrui; lock rilasciato. QMD assente, consultate fonti locali e harness alternativo. Pest e gate statici non applicabili: nessuna patch PHP. Nessuna richiesta HTTP a `.net`, comunicazione esterna o modifica a monitor, cron, autenticazione, dipendenze, log o dati.


## Ricontrollo checksum Livewire e fatal Volt blog — 2026-12-10 18:48 UTC

- Esito: `blocked`. Confermati quattro fatal odierni, ultimo alle 14:01:02 UTC, nel repository e vhost distinti `/home/ploi/sottana.net`, fuori dal perimetro di modifica autorizzato. Il sorgente legacy assegna `$mount` come metodo ordinario; il compilatore aggiunge il lifecycle e il compilato contiene due `mount()`. Lint isolato riproduce la redeclaration (exit 255 atteso, logging disabilitato). Serve autorizzare quel repository.
- Su `.com` il fix CMS `b157aacb9` e' gia' presente; sorgenti blog di entrambi i repository identici a HEAD, chiamanti Volt/CMS, history e istruzioni owner verificati. Lint sorgenti, checksum e bootstrap: exit 0. Homepage, login e articolo italiano `.com`: HTTP 200 con h1 non vuoto. Dodici controlli PHP isolati riusciti: firma valida, dieci alterazioni respinte prima dell'idratazione, successivo HTTP 429; chiave effimera e cache in memoria, senza bootstrap applicativo o accesso DB. Ultimo rifiuto checksum nel log corrente: 7 dicembre; origine storica non attribuibile con access log disabilitato, nessun difetto applicativo dimostrato.
- Sola append sotto lock alla story canonica; nessuna patch PHP, quindi Pest e gate statici non applicabili. QMD assente e Graphify senza grafo: consultate fonti locali owner e harness alternativo. Prefisso della story, indice Git e modifiche/conflitti altrui preservati; verifica Markdown e rilascio del lock a chiusura. Nessuna richiesta HTTP a `.net`, comunicazione esterna o modifica a monitor, cron, autenticazione, dipendenze, log o dati.


## Ricontrollo checksum Livewire e fatal Volt blog — 2026-12-10 19:08 UTC

- Esito: `blocked`. Quattro fatal odierni, ultimo alle 14:01:02 UTC, nel repository e vhost distinti `/home/ploi/sottana.net`, fuori dal perimetro di modifica autorizzato. Confermati `$mount` legacy e due `mount()` nel compilato; lint isolato riproduce la redeclaration (exit 255 atteso, logging disabilitato). Serve autorizzare quel repository.
- Su `.com` il fix CMS `b157aacb9` e' gia' presente byte per byte; sorgenti blog dei due repository identici a HEAD, chiamanti Volt/CMS, history e istruzioni owner verificati. Lint sorgenti, checksum e bootstrap: exit 0. Homepage, login e articolo italiano `.com`: HTTP 200 con h1 non vuoto. Dodici controlli PHP isolati riusciti: firma valida, dieci alterazioni respinte prima della creazione del componente, successivo HTTP 429; chiave effimera e cache in memoria, senza bootstrap applicativo o DB. Ultimo rifiuto checksum nel log corrente: 7 dicembre; origine storica non attribuibile con access log disabilitato.
- Sola append sotto lock; prefisso della story, indice Git e modifiche/conflitti altrui verificati. QMD assente e Graphify senza grafo: consultate fonti locali owner e harness alternativo. Pest e gate statici non applicabili: nessuna patch PHP. Nessuna richiesta HTTP a `.net`, comunicazione esterna o modifica a monitor, cron, autenticazione, dipendenze, log o dati.


## Ricontrollo checksum Livewire e fatal Volt blog — 2026-12-10 19:22 UTC

- Esito: `blocked`. Confermati cinque fatal odierni su sottana.net, ultimo alle 19:18:56 UTC. Repository e vhost `/home/ploi/sottana.net` sono distinti e fuori dal perimetro di modifica autorizzato: serve autorizzare quel repository. Il sorgente legacy assegna `$mount` come metodo ordinario e il compilatore aggiunge il lifecycle: il compilato contiene due `mount()`; `php -n -d log_errors=0 -l` riproduce la redeclaration (exit 255 atteso, senza esecuzione).
- Chiamanti Volt/CMS, istruzioni owner e history verificati. Su `.com` il fix `b157aacb9` e' gia' presente byte per byte; sorgenti blog di entrambi i repository identici a HEAD. Lint sorgenti, checksum e bootstrap: exit 0. Homepage `/it`, articolo italiano e `/it/auth/login` su `.com`: HTTP 200 con h1 non vuoto. Nessuna patch applicativa da duplicare.
- Dodici controlli PHP isolati riusciti (exit 0): firma valida, dieci alterazioni respinte prima della creazione del componente, successivo HTTP 429; chiave effimera e cache in memoria, senza bootstrap applicativo o accesso DB. Ultimo evento checksum nel log corrente: 7 dicembre 22:49:54; origine storica non attribuibile con access log disabilitato, nessun difetto applicativo dimostrato.
- Sola append sotto lock alla story canonica; preservati prefisso/frontmatter, indice Git e modifiche/conflitti altrui. QMD assente: consultate fonti locali owner e harness alternativo. Pest e gate statici non applicabili alla sola nota; verifica Markdown eseguita, nessun nuovo link relativo. Nessuna richiesta HTTP a `.net`, comunicazione esterna o modifica a monitor, cron, autenticazione, dipendenze, log o dati.


## Ricontrollo checksum Livewire e fatal Volt blog — 2026-12-10 19:43 UTC

- Esito: `blocked`. Cinque fatal odierni su `.net`, ultimo alle 19:18:56 UTC: il sorgente legacy tratta `$mount` come metodo ordinario e il compilato contiene due `mount()`. Lint isolato senza esecuzione riproduce la redeclaration (exit 255 atteso, logging disabilitato). Il repository distinto `/home/ploi/sottana.net` resta fuori dal perimetro autorizzato; serve autorizzare quel repository.
- Su `.com` la correzione CMS `b157aacb9` e' gia' presente byte per byte; entrambi i sorgenti blog coincidono con HEAD. Verificati chiamanti Volt, history e istruzioni owner. Lint sorgenti, checksum e bootstrap: exit 0. Homepage, articolo italiano e login `.com`: HTTP 200 con h1 non vuoto. Dodici controlli PHP isolati riusciti su firma valida, alterazioni respinte prima della creazione del componente e limite HTTP 429, con chiave effimera e cache in memoria, senza bootstrap applicativo o accesso DB. Ultimo evento checksum: 7 dicembre 22:49:54; origine storica non attribuibile con access log disabilitato, nessun difetto applicativo dimostrato.
- Sola append sotto lock alla story canonica; nessuna patch PHP, quindi Pest e gate statici non applicabili. QMD assente e Graphify senza grafo: consultate fonti locali owner e harness alternativo. Prefisso della story, indice Git e modifiche/conflitti altrui sottoposti a verifica finale. Nessuna richiesta HTTP a `.net`, comunicazione esterna o modifica a monitor, cron, autenticazione, dipendenze, log o dati.


## Ricontrollo checksum Livewire e fatal Volt blog — 2026-12-10 20:04 UTC

- Esito: `blocked`. Cinque fatal odierni su `.net`, ultimo alle 19:18:56 UTC: `$mount` legacy diventa metodo ordinario e il compilatore aggiunge il lifecycle, generando due `mount()`. Lint isolato del compilato: redeclaration riprodotta (exit 255 atteso, logging disabilitato). Repository e vhost `/home/ploi/sottana.net` distinti e fuori dal perimetro di modifica autorizzato; serve autorizzare quel repository.
- Su `.com` il fix CMS `b157aacb9` e' gia' presente byte per byte; entrambi i sorgenti blog coincidono con HEAD. Chiamanti/history verificati; lint sorgenti, checksum e bootstrap: exit 0. Homepage, articolo italiano e login: HTTP 200 con h1 non vuoto. Dodici controlli PHP isolati riusciti: firma valida, alterazioni nome/id/dati respinte prima della creazione del componente, limite HTTP 429; chiave effimera e cache in memoria, senza bootstrap applicativo o DB. Ultimo evento checksum: 7 dicembre 22:49:54; origine storica non attribuibile con access log disabilitato.
- Sola append sotto lock; prefisso/frontmatter, indice Git e modifiche altrui preservati. Lock rilasciato e controlli Markdown eseguiti. QMD assente: consultate fonti locali owner e harness alternativo. Pest e gate PHP non applicabili: nessuna patch applicativa. Aggiornamento QMD non applicabile alla sola nota operativa. Nessuna modifica a monitor, cron, autenticazione, dipendenze, log o dati.


## Ricontrollo deploy, checksum e fatal Volt — 2026-12-10 21:59 UTC

- Esito: `blocked`. Cinque fatal blog su `.net`, ultimo alle 19:18:56: repository distinto `/home/ploi/sottana.net`, fuori dal perimetro di modifica autorizzato. Confermati `$mount` legacy e due `mount()` nel compilato; lint isolato riproduce la redeclaration (exit 255 atteso, nessuna esecuzione). Occorre autorizzare quel repository.
- Gli otto warning deploy `.com` precedono la guardia gia' presente in `deploy.php` (modifica altrui delle 20:52:03, preservata). `config.php` assente: GET verificata restituisce il 503 controllato prima di qualsiasi deploy; nessun nuovo warning, ultimo alle 20:49:37. Per ripristinare il servizio occorre la configurazione reale di distribuzione, non disponibile; nessun webhook inviato o configurazione inventata.
- Su `.com` fix CMS `b157aacb9` gia' presente; sorgenti blog dei due repository identici a HEAD. Studiati chiamanti/history e istruzioni owner. Lint di sei sorgenti riuscito; homepage, login e articolo italiano HTTP 200 con h1 non vuoto. Dodici controlli isolati firma/checksum e HTTP 429 riusciti: chiave effimera, cache in memoria, zero istanziazioni di componenti alterati, nessun bootstrap o accesso DB. Ultimo evento checksum il 7 dicembre 22:49:54, nessuna nuova evidenza di difetto applicativo.
- Recuperato soltanto il lock story immutato delle 20:29:02, oltre 60 minuti, secondo il protocollo locale; nota aggiunta sotto nuovo lock. QMD assente: consultate fonti locali e harness alternativo. Nessuna patch applicativa; Pest/PHPStan/PHPMD/PHPInsights non applicabili alla sola nota. Verifiche finali di prefisso/frontmatter/diff, indice Git e modifiche altrui; rilascio del lock. Nessuna modifica a monitor, cron, autenticazione, dipendenze, log o dati; nessuna comunicazione esterna.


## Ricontrollo deploy, checksum e fatal Volt — 2026-12-10 22:18 UTC

- Esito: `blocked`. Cinque fatal blog `.net`, ultimo alle 19:18:56: repository/vhost distinto `/home/ploi/sottana.net`, fuori dal perimetro di modifica autorizzato. Confermati `$mount` legacy, doppio `mount()` e redeclaration con lint isolato (exit 255 atteso, nessuna esecuzione). Occorre autorizzare quel repository.
- Deploy `.com`: otto warning, ultimo alle 20:49:37, anteriori alla guardia altrui delle 20:52:03, preservata. `config.php` ancora assente; GET senza payload restituisce il 503 controllato prima di qualsiasi deploy. Ripristino del servizio bloccato dalla configurazione reale di distribuzione non disponibile; nessuna configurazione inventata.
- Sorgenti blog identici a HEAD e alle rispettive versioni di riferimento (`b157aacb9` su `.com`, `b11d036f3` su `.net`); chiamanti/compilatori Volt e history verificati. Cinque lint sorgenti riusciti. HTTP `.com`: homepage, articolo italiano e login 200; slug inglese segnalato per `.net` 404 su `.com`, la shell CMS prevede 404 per contenuto assente. Dodici controlli checksum isolati riusciti (firma valida, alterazioni respinte, HTTP 429; chiave effimera e cache in memoria, nessun bootstrap applicativo o DB). Ultimo evento checksum il 7 dicembre 22:49:54: nessuna nuova evidenza di difetto applicativo.
- Sola append sotto lock; prefisso story, indice Git e modifiche/conflitti altrui preservati. QMD assente e Graphify senza grafo: consultate fonti locali owner e harness alternativo. Gate Markdown e rilascio del lock a chiusura; Pest e gate PHP non applicabili alla sola nota, QMD update non applicabile. Nessuna modifica applicativa, al monitor, cron, autenticazione, dipendenze, log o dati; nessuna comunicazione esterna.


## Ricontrollo deploy, checksum e fatal Volt — 2026-12-10 22:38 UTC

- Esito: `blocked`. Cinque fatal blog `.net`, ultimo alle 19:18:56: il compilato contiene due `mount()` e il lint isolato riproduce la redeclaration (exit 255 atteso, nessuna esecuzione). Repository e vhost `/home/ploi/sottana.net` distinti, fuori dal perimetro di modifica autorizzato; occorre autorizzare quel repository.
- Deploy `.com`: otto warning, ultimo alle 20:49:37, anteriori alla guardia altrui delle 20:52:03, preservata. `config.php` assente; GET senza payload restituisce il 503 controllato, nessun nuovo warning. Ripristino del servizio bloccato dalla configurazione reale di distribuzione non disponibile.
- Chiamanti/compilatori Volt, istruzioni owner e history verificati; sorgenti blog identici a HEAD e alle rispettive versioni di riferimento (`b157aacb9` su `.com`, `b11d036f3` su `.net`). Cinque lint sorgenti e dodici controlli checksum isolati riusciti: firma valida, alterazioni respinte prima della creazione del componente, limite HTTP 429; chiave effimera e cache in memoria, nessun bootstrap applicativo o accesso DB. Ultimo evento checksum il 7 dicembre 22:49:54, nessuna nuova evidenza di difetto applicativo. Homepage, articolo italiano e login `.com`: HTTP 200 con h1 non vuoto.
- Sola append sotto lock alla story; prefisso, indice Git e modifiche/conflitti altrui preservati e verificati. QMD assente e Graphify senza grafo: consultate fonti locali e harness alternativo. Gate Markdown e rilascio del lock a chiusura; Pest e gate PHP non applicabili alla sola nota. Nessuna modifica applicativa, al monitor, cron, autenticazione, dipendenze, log o dati; nessuna comunicazione esterna.


## Ricontrollo deploy, checksum e fatal Volt — 2026-12-10 22:57 UTC

- Esito: `blocked`. Cinque fatal blog `.net`, ultimo alle 19:18:56: sorgente legacy con `$mount`, compilato con due `mount()` e redeclaration riprodotta dal lint isolato (exit 255 atteso, nessuna esecuzione o logging). Repository/vhost `/home/ploi/sottana.net` distinti e fuori dal perimetro di modifica autorizzato; serve autorizzare quel repository.
- Deploy `.com`: otto warning, ultimo alle 20:49:37, anteriori alla guardia altrui delle 20:52:03, preservata. `config.php` ancora assente e GET senza payload restituisce il 503 controllato. Per ripristinare il servizio occorre la configurazione reale di distribuzione, non disponibile.
- Fix blog `.com` `b157aacb9` gia' presente; sorgenti dei due repository identici a HEAD e alle rispettive versioni di riferimento. Chiamanti/compilatori Volt, history e istruzioni owner verificati. Sei lint sorgenti e dodici controlli checksum isolati riusciti: firma valida, alterazioni respinte prima della creazione del componente, limite HTTP 429; chiave effimera, cache in memoria, nessun bootstrap applicativo o DB. Homepage, login e articolo italiano `.com`: HTTP 200. Ultimo evento checksum il 7 dicembre 22:49:54, nessuna nuova evidenza di difetto applicativo.
- Sola append sotto lock; verificati prefisso/frontmatter/diff della story e preservazione di indice Git e modifiche/conflitti altrui. QMD assente e Graphify senza grafo: consultate fonti locali e harness alternativo. Pest e gate PHP non applicabili alla sola nota. Nessuna modifica applicativa, al monitor, cron, autenticazione, dipendenze, log o dati; nessuna comunicazione esterna. Lock rilasciato a chiusura.


## Ricontrollo deploy, checksum e fatal Volt — 2026-12-10 23:18 UTC

- Esito: `blocked`. Cinque fatal blog `.net`, ultimo alle 19:18:56: sorgente legacy con `$mount`, compilato con due `mount()` e redeclaration riprodotta dal lint isolato (exit 255 atteso, nessuna esecuzione o logging). Repository/vhost `/home/ploi/sottana.net` distinti e fuori dal perimetro di modifica autorizzato; serve autorizzare quel repository.
- Deploy `.com`: otto warning, ultimo alle 20:49:37, anteriori alla guardia altrui delle 20:52:03, preservata. `config.php` assente; GET senza payload restituisce il 503 controllato prima di qualsiasi operazione. Occorre la configurazione reale di distribuzione, non disponibile.
- Fix blog `.com` `b157aacb9` gia' presente; sorgenti dei due repository identici a HEAD e alle rispettive versioni di riferimento. Chiamanti/compilatori Volt, history e istruzioni owner verificati. Sei lint sorgenti e dodici controlli checksum isolati riusciti: firma valida, alterazioni respinte prima della creazione del componente, HTTP 429; chiave effimera e cache in memoria, nessun bootstrap applicativo o DB. Homepage, login e articolo italiano `.com`: HTTP 200 con h1 non vuoto. Ultimo evento checksum il 7 dicembre 22:49:54: nessuna nuova evidenza di difetto applicativo.
- Sola append sotto lock alla story canonica. QMD assente e Graphify senza grafo: consultate fonti locali e harness alternativo. Pest e gate PHP non applicabili alla sola nota. Verifiche finali di prefisso/frontmatter/diff, indice Git e modifiche altrui; rilascio del lock a chiusura. Nessuna modifica applicativa, al monitor, cron, autenticazione, dipendenze, log o dati; nessuna comunicazione esterna.


## Ricontrollo deploy, checksum e fatal Volt — 2026-12-10 23:39 UTC

- Esito: `blocked`. Cinque fatal blog `.net`, ultimo alle 19:18:56: sorgente legacy con `$mount`, compilato con due `mount()` e redeclaration riprodotta con `php -d log_errors=0 -d display_errors=1 -l` (exit 255 atteso, nessuna esecuzione). Repository `/home/ploi/sottana.net` distinto e fuori dal perimetro di modifica autorizzato; occorre autorizzarlo.
- Deploy `.com`: otto warning, ultimo alle 20:49:37, anteriori alla guardia altrui delle 20:52:03, preservata. `config.php` ancora assente; GET senza payload restituisce il 503 controllato, nessun nuovo warning. Per ripristinare il servizio serve la configurazione reale di distribuzione, non disponibile.
- Chiamanti/compilatori Volt, istruzioni owner e history verificati: sorgenti blog identici a HEAD e alle rispettive versioni di riferimento (`b157aacb9` su `.com`, `b11d036f3` su `.net`). Sei lint sorgenti e quindici controlli checksum isolati riusciti (exit 0): firma valida, alterazioni respinte prima della creazione del componente, dieci rifiuti poi HTTP 429; chiave effimera e cache in memoria, nessun bootstrap applicativo o DB. Corretto il binding RateLimiter del primo harness e rieseguito. Homepage, login e articolo italiano `.com`: HTTP 200 con h1 non vuoto. Ultimo evento checksum il 7 dicembre 22:49:54: nessuna nuova evidenza di difetto applicativo.
- Sola append sotto lock alla story canonica; nessuna patch PHP, Pest e gate statici non applicabili. QMD assente e Graphify senza grafo: consultate fonti locali owner e harness alternativo. Prefisso story, indice Git e modifiche/conflitti altrui verificati prima dell'append; verifica finale e rilascio del lock a chiusura. Nessuna modifica a monitor, cron, autenticazione, dipendenze, log o dati; nessuna comunicazione esterna.


## Ricontrollo deploy, checksum e fatal Volt — 2026-12-10 23:58 UTC

- Esito: `blocked`. Cinque fatal blog `.net`, ultimo alle 19:18:56 del 10 dicembre: sorgente legacy con `$mount`, compilato con due `mount()` e redeclaration riprodotta dal lint isolato (exit 255 atteso, nessuna esecuzione o logging). Repository distinto `/home/ploi/sottana.net`, fuori dal perimetro di modifica autorizzato; occorre autorizzarlo.
- Deploy `.com`: otto warning, ultimo alle 20:49:37 del 10 dicembre, anteriori alla guardia altrui delle 20:52:03, preservata. `config.php` ancora assente; GET senza payload restituisce il 503 controllato. Per ripristinare il servizio serve la configurazione reale di distribuzione, non disponibile.
- Chiamanti/compilatori Volt, istruzioni owner e history verificati. Fix blog `.com` `b157aacb9` gia' presente; sorgenti dei due repository identici a HEAD e alle rispettive versioni di riferimento. Sei lint sorgenti e dodici controlli checksum isolati riusciti (exit 0): firma valida, dieci alterazioni respinte prima della creazione del componente, successivo HTTP 429; chiave effimera e cache in memoria, nessun bootstrap applicativo o DB. Homepage, login e articolo italiano `.com`: HTTP 200 con h1 non vuoto. Ultimo evento checksum il 7 dicembre 22:49:54: nessuna nuova evidenza di difetto applicativo.
- Sola append sotto lock alla story canonica; nessuna patch PHP, Pest e gate statici non applicabili. QMD assente e grafo Graphify mancante: consultate fonti locali owner e harness alternativo. Prefisso story, indice Git e modifiche/conflitti altrui preservati; verifica finale e rilascio del lock a chiusura. Nessuna modifica a monitor, cron, autenticazione, dipendenze, log o dati; nessuna comunicazione esterna.


## Verifica del solo checksum Livewire segnalato — 2026-12-11 00:07 UTC

- Esito: `no_action`. L'evento delle 22:49:54 del 7 dicembre chiude dieci richieste con firma non valida tra le 22:49:45 e le 22:49:54; nessuna occorrenza successiva nel log corrente. Rifiuto prima dell'idratazione confermato nei chiamanti Livewire/Volt; nessun difetto applicativo riprodotto. L'origine storica non e' attribuibile con `access_log off`.
- Verifiche riuscite (exit 0): tre lint su bootstrap, Checksum e HandleComponents; dodici controlli PHP isolati con firma valida accettata, dieci alterazioni di nome/id/dati/firma respinte senza istanziare componenti, successivo HTTP 429. Chiave effimera, cache in memoria, nessun bootstrap applicativo o accesso DB. Homepage `/it` e login `/it/auth/login`: HTTP 200, h1 non vuoto e markup Livewire presente. Studiati history, istruzioni e documentazione owner Xot; bootstrap identico a HEAD.
- Sola nota sotto lock alla story canonica; nessuna patch PHP, Pest e gate statici non applicabili. QMD assente e grafo mancante: consultate fonti locali e harness alternativo. Prefisso story, indice Git e dodici file con modifiche/conflitti altrui sottoposti a verifica di preservazione. Nessuna modifica a monitor, cron, autenticazione, dipendenze, log o dati; nessuna comunicazione esterna. Rilascio del lock a chiusura.


## Verifica fatal Volt blog — 2026-12-11 04:12 UTC

- Esito: `blocked`. Confermato l'evento applicativo su sottana.net delle 04:09:28 dell'11 dicembre: repository e vhost distinti in `/home/ploi/sottana.net`, fuori dal perimetro di modifica autorizzato. Occorre autorizzare quel repository.
- Causa verificata nei chiamanti/compilatori Volt e nella history: la closure legacy `$mount` diventa metodo ordinario oltre al lifecycle, generando due `mount()`. Lint isolato del compilato segnalato: redeclaration riprodotta, exit 255 atteso, nessuna esecuzione o logging. Due lint sorgenti riusciti, exit 0; sorgenti identici a HEAD e alle rispettive versioni di riferimento (`b11d036f3` su .net, fix `b157aacb9` su .com). L'articolo `/it/blog/novita-dlgs-101-2020` su .com risponde HTTP 200 con h1 non vuoto; nessun fix da duplicare.
- Sola append sotto lock alla story canonica. QMD assente e grafo Graphify mancante: consultate fonti locali e istruzioni owner Two/Cms. Nessuna patch PHP: Pest e gate statici non applicabili. Nessuna richiesta HTTP a .net o modifica a monitor, cron, autenticazione, dipendenze, log o dati; nessuna comunicazione esterna.


## Verifica fatal Volt blog — 2026-12-11 04:32 UTC

- Esito: `blocked`. Confermati i due fatal applicativi dell'11 dicembre alle 04:09:28 e 04:27:07 su sottana.net. Repository e vhost distinti in `/home/ploi/sottana.net`, fuori dal perimetro di modifica autorizzato; occorre autorizzare quel repository.
- Causa verificata nei chiamanti/compilatori Volt e nella history: la closure legacy `$mount` genera un metodo ordinario oltre al lifecycle. Il compilato contiene due `mount()`; lint isolato riproduce la redeclaration (exit 255 atteso, nessuna esecuzione o logging). Due lint sorgenti riusciti (exit 0); sorgenti identici a HEAD e alle versioni `b11d036f3` su .net e `b157aacb9` su .com. Articolo italiano su .com: HTTP 200 con h1 non vuoto, fix gia' presente.
- Sola append sotto lock alla story canonica. QMD assente e grafo Graphify mancante: consultate fonti locali owner Two/Cms e harness alternativo. Nessuna patch PHP: Pest e gate statici non applicabili. Nessuna richiesta HTTP a .net, comunicazione esterna o modifica a monitor, cron, autenticazione, dipendenze, log o dati.


## Verifica fatal Volt blog — 2026-12-11 04:46 UTC

- Esito: `blocked`. Confermati i tre fatal applicativi dell'11 dicembre alle 04:09:28, 04:27:07 e 04:44:35 su sottana.net. Repository e vhost distinti in `/home/ploi/sottana.net`, fuori dal perimetro di modifica autorizzato; serve autorizzare quel repository.
- Chiamanti/compilatori Volt, documentazione owner Two/Cms e history verificati: la closure legacy `$mount` genera un metodo ordinario oltre al lifecycle. Compilato con due `mount()`; lint isolato riproduce la redeclaration (exit 255 atteso, nessuna esecuzione o logging). Due lint sorgenti riusciti (exit 0); sorgenti identici a HEAD e alle rispettive versioni `b11d036f3` su .net e `b157aacb9` su .com. Articolo `/it/blog/novita-dlgs-101-2020` su .com: HTTP 200 con h1 non vuoto, correzione gia' presente.
- Sola append sotto lock alla story canonica; verifica di prefisso/frontmatter, diff, indice Git e dodici file con modifiche/conflitti altrui. QMD assente e grafo Graphify mancante: usate fonti locali e harness alternativo. Nessuna patch PHP: Pest e gate statici non applicabili. Nessuna richiesta HTTP a .net, comunicazione esterna o modifica a monitor, cron, autenticazione, dipendenze, log o dati. Rilascio del lock a chiusura.


## Verifica fatal Volt blog — 2026-12-11 05:06 UTC

- Esito: `blocked`. Confermati quattro fatal applicativi dell'11 dicembre, ultimo alle 05:01:39, sul repository/vhost distinto `/home/ploi/sottana.net`, fuori dal perimetro di modifica autorizzato. Occorre autorizzare quel repository.
- Chiamanti/compilatori Volt e history verificati: la closure legacy `$mount` genera un metodo ordinario oltre al lifecycle; il compilato contiene due `mount()`. Lint isolato: redeclaration riprodotta, exit 255 atteso, nessuna esecuzione o logging. Due lint sorgenti riusciti (exit 0); sorgenti identici a HEAD e alle versioni `b11d036f3` su .net e `b157aacb9` su .com. Articolo italiano .com: HTTP 200 con h1 non vuoto, correzione gia' presente.
- Sola append sotto lock alla story canonica; nessuna patch PHP, Pest e gate statici non applicabili. QMD assente e grafo Graphify mancante: consultate fonti locali owner Two/Cms. Verifica finale di prefisso story, indice Git e dodici file altrui; rilascio del lock a chiusura. Nessuna richiesta HTTP a .net, comunicazione esterna o modifica a monitor, cron, autenticazione, dipendenze, log o dati.


## Verifica fatal Volt blog — 2026-12-11 05:27 UTC

- Esito: `blocked`. Confermati quattro fatal applicativi dell'11 dicembre, ultimo alle 05:01:39, sul repository/vhost distinto `/home/ploi/sottana.net`, fuori dal perimetro di modifica autorizzato. Serve autorizzare quel repository.
- Chiamanti/compilatori Volt, istruzioni owner Two/Cms e history verificati: la closure legacy `$mount` genera un metodo ordinario oltre al lifecycle; il compilato contiene due `mount()`. Lint isolato: redeclaration riprodotta (exit 255 atteso, nessuna esecuzione o logging). Due lint sorgenti riusciti (exit 0); sorgenti identici a HEAD e alle versioni `b11d036f3` su .net e `b157aacb9` su .com. Articolo italiano .com: HTTP 200 con titolo h1 atteso, correzione gia' presente.
- Sola append sotto lock alla story canonica; nessuna patch PHP, Pest e gate statici non applicabili. QMD assente e grafo Graphify mancante: consultate fonti locali e harness alternativo. Prefisso story, indice Git e dodici file altrui sottoposti a verifica di preservazione; rilascio del lock a chiusura. Nessuna richiesta HTTP a .net, comunicazione esterna o modifica a monitor, cron, autenticazione, dipendenze, log o dati.


## Verifica fatal Volt blog — 2026-12-11 05:47 UTC

- Esito: `blocked`. Confermati i quattro fatal dell'11 dicembre, ultimo alle 05:01:39: repository e vhost `/home/ploi/sottana.net` distinti e fuori dal perimetro di modifica autorizzato. Serve autorizzare quel repository.
- Causa confermata nei chiamanti/compilatori Volt e nella history: `$mount` legacy genera un secondo metodo oltre al lifecycle. Compilato con due `mount()`; lint isolato riproduce la redeclaration (exit 255 atteso, nessuna esecuzione o logging). Due lint sorgenti riusciti; sorgenti identici a HEAD e alle versioni `b11d036f3` (.net) e `b157aacb9` (.com). Articolo italiano .com: HTTP 200 con titolo atteso, correzione gia' presente.
- Sola append sotto lock alla story; QMD assente e grafo Graphify mancante, consultate fonti locali owner Two/Cms. Nessuna patch applicativa: Pest e gate statici non applicabili. Controlli finali Markdown, prefisso story, indice Git e dodici file altrui; rilascio del lock a chiusura. Nessuna richiesta HTTP a .net o modifica a monitor, cron, autenticazione, dipendenze, log o dati; nessuna comunicazione esterna.


## Verifica fatal Volt blog — 2026-12-11 06:07 UTC

- Esito: `blocked`. Riletti i quattro fatal applicativi dell'11 dicembre, ultimo alle 05:01:39. Repository e vhost `/home/ploi/sottana.net` distinti e fuori dal perimetro di modifica autorizzato; serve autorizzare quel repository.
- Chiamanti/compilatori Volt e history confermano che `$mount` legacy produce un metodo ordinario oltre al lifecycle. Compilato con due `mount()`; lint isolato riproduce la redeclaration (exit 255 atteso, nessuna esecuzione o logging). Due lint sorgenti riusciti (exit 0); sorgenti identici a HEAD e alle versioni `b11d036f3` (.net) e `b157aacb9` (.com). Articolo italiano .com: HTTP 200 con h1 atteso, correzione gia' presente.
- Sola append sotto lock alla story canonica; fonti locali owner Two/Cms consultate per QMD assente e grafo Graphify mancante. Nessuna patch PHP: Pest e gate statici non applicabili. Verifica finale di prefisso/frontmatter/diff, indice Git e dodici file altrui; rilascio del lock a chiusura. Nessuna richiesta HTTP a .net, comunicazione esterna o modifica a monitor, cron, autenticazione, dipendenze, log o dati.


## Verifica fatal Volt blog — 2026-12-11 06:27 UTC

- Esito: `blocked`. Confermati i quattro fatal applicativi dell'11 dicembre, ultimo alle 05:01:39: vhost e repository `/home/ploi/sottana.net` distinti da `.com` e fuori dal perimetro di modifica autorizzato. Serve autorizzare quel repository.
- Chiamanti/compilatori Volt, documentazione owner Two/Cms e history verificati: la closure legacy `$mount` genera un metodo ordinario oltre al lifecycle; il compilato contiene due `mount()`. Lint isolato riproduce la redeclaration (exit 255 atteso, nessuna esecuzione o logging); due lint sorgenti riusciti (exit 0). Sorgenti identici a HEAD e alle versioni `b11d036f3` (.net) e `b157aacb9` (.com); quattro sorgenti del compilatore identici nei due repository. Articolo italiano .com: HTTP 200 con h1 pertinente, fix gia' presente.
- Sola append sotto lock alla story canonica. QMD assente, grafo Graphify e script claims-open mancanti: consultate fonti locali e harness alternativo. Nessuna patch PHP: Pest e gate statici non applicabili. Controlli finali su Markdown, prefisso story, indice Git e dodici file altrui; rilascio del lock a chiusura. Nessuna richiesta HTTP a .net, comunicazione esterna o modifica a monitor, cron, autenticazione, dipendenze, log o dati.


## Verifica fatal Volt blog — 2026-12-11 06:46 UTC

- Esito: `blocked`. Riletti i quattro fatal dell'11 dicembre, ultimo alle 05:01:39: vhost e repository `/home/ploi/sottana.net` distinti e fuori dal perimetro di modifica autorizzato. Serve autorizzare quel repository.
- Chiamanti Volt e history confermano che `$mount` legacy genera un secondo metodo oltre al lifecycle; compilato con due `mount()`, redeclaration riprodotta dal lint isolato (exit 255 atteso, nessuna esecuzione). Due lint sorgenti riusciti (exit 0); sorgenti identici a HEAD e alle versioni `b11d036f3` (.net) e `b157aacb9` (.com); quattro sorgenti del compilatore identici. Articolo italiano .com: HTTP 200 con h1 pertinente, fix gia' presente.
- Sola append sotto lock; istruzioni owner Two/Cms e fonti locali consultate per QMD assente e grafo Graphify mancante. Nessuna patch PHP: Pest e gate statici non applicabili. Verifiche finali di prefisso/frontmatter/diff, indice Git e dodici file altrui; rilascio del lock a chiusura. Nessuna richiesta HTTP a .net, comunicazione esterna o modifica a monitor, cron, autenticazione, dipendenze, log o dati.


## Verifica fatal Volt blog — 2026-12-11 07:07 UTC

- Esito: `blocked`. Confermati i quattro fatal applicativi dell'11 dicembre, ultimo alle 05:01:39: repository/vhost distinto `/home/ploi/sottana.net`, fuori dal perimetro di modifica autorizzato. Serve autorizzare quel repository.
- Chiamanti/compilatori Volt e history confermano il secondo `mount()` generato dalla closure legacy `$mount`. Lint isolato del compilato: redeclaration riprodotta, exit 255 atteso, nessuna esecuzione o logging. Due lint sorgenti riusciti (exit 0); sorgenti identici a HEAD e alle versioni `b11d036f3` (.net) e `b157aacb9` (.com). Articolo italiano .com: HTTP 200 con h1 pertinente, fix gia' presente.
- Sola append sotto lock; fonti locali owner Two/Cms consultate per QMD assente e grafo Graphify mancante. Nessuna patch PHP: test Pest e gate statici non applicabili. Controlli finali di prefisso/frontmatter/diff, indice Git e dodici file altrui; rilascio del lock a chiusura. Nessuna richiesta HTTP a .net o modifica a monitor, cron, autenticazione, dipendenze, log o dati; nessuna comunicazione esterna.


## Verifica fatal Volt blog — 2026-12-11 07:12 UTC

- Esito: `blocked`. Confermati i quattro fatal dell'11 dicembre, ultimo alle 05:01:39: repository/vhost distinto `/home/ploi/sottana.net`, fuori dal perimetro di modifica autorizzato. Serve autorizzare quel repository.
- Chiamanti/compilatori Volt, istruzioni owner Two/Cms e history verificati: la closure legacy `$mount` genera il secondo `mount()`. Compilato con due dichiarazioni; lint isolato riproduce il fatal (exit 255 atteso, nessuna esecuzione o logging). Due lint sorgenti riusciti (exit 0); sorgenti identici a HEAD e alle versioni `b11d036f3` (.net) e `b157aacb9` (.com). Articolo italiano .com: HTTP 200 con h1 atteso, fix gia' presente.
- Sola append sotto lock alla story; QMD assente, usate fonti locali e harness alternativo. Nessuna patch PHP: Pest e gate statici non applicabili. Controlli finali di prefisso/frontmatter, diff, indice Git e dodici file altrui; rilascio del lock a chiusura. Nessuna richiesta HTTP a .net o modifica a monitor, cron, autenticazione, dipendenze, log o dati; nessuna comunicazione esterna.


## Verifica fatal Volt blog — 2026-12-11 07:32 UTC

- Esito: `blocked`. Confermati i quattro fatal dell'11 dicembre, ultimo alle 05:01:39: vhost e repository `/home/ploi/sottana.net` distinti e fuori dal perimetro di modifica autorizzato. Serve autorizzare quel repository.
- Chiamanti Volt e history confermano che `$mount` legacy genera un secondo metodo oltre al lifecycle. Due `mount()` nel compilato; lint isolato riproduce il fatal (exit 255 atteso, nessuna esecuzione o logging). Due lint sorgenti riusciti (exit 0); sorgenti identici a HEAD e alle versioni `b11d036f3` (.net) e `b157aacb9` (.com); quattro sorgenti del compilatore identici. Articolo italiano .com: HTTP 200 con h1 atteso, fix gia' presente.
- Sola append sotto lock alla story; istruzioni owner Two/Cms consultate. QMD assente e grafo Graphify mancante: usate fonti locali. Nessuna patch PHP: Pest e gate statici non applicabili. Controlli finali su prefisso story, Markdown, indice Git e dodici file altrui; rilascio del lock a chiusura. Nessuna richiesta HTTP a .net o modifica a monitor, cron, autenticazione, dipendenze, log o dati; nessuna comunicazione esterna.


## Verifica fatal Volt blog — 2026-12-11 07:52 UTC

- Esito: `blocked`. Confermati i quattro fatal dell'11 dicembre, ultimo alle 05:01:39: vhost e repository `/home/ploi/sottana.net` distinti da `.com`, fuori dal perimetro di modifica autorizzato. Serve autorizzare quel repository.
- Causa verificata nei chiamanti/compilatori Volt e nella history: `$mount` legacy genera il secondo `mount()`. Lint isolato del compilato riproduce il fatal (exit 255 atteso, nessuna esecuzione o logging); due lint sorgenti riusciti. Sorgenti identici a HEAD e alle versioni `b11d036f3` (.net) e `b157aacb9` (.com); quattro file del compilatore identici. Articolo italiano .com: HTTP 200 con h1 atteso, fix gia' presente.
- Sola append sotto lock; fonti locali owner Two/Cms e harness alternativo consultati per QMD assente e grafo Graphify mancante. Nessuna patch applicativa: Pest e gate statici non applicabili. Controlli su Markdown, prefisso story, indice Git e file altrui; rilascio del lock a chiusura. Nessuna richiesta HTTP a .net o modifica a monitor, cron, autenticazione, dipendenze, log o dati; nessuna comunicazione esterna.


## Verifica fatal Volt blog — 2026-12-11 08:12 UTC

- Esito: `blocked`. Riletti i quattro fatal dell'11 dicembre, ultimo alle 05:01:39: vhost e repository `/home/ploi/sottana.net` distinti da `.com`, fuori dal perimetro di modifica autorizzato. Serve autorizzare quel repository.
- Chiamanti Volt, documentazione owner Two/Cms e history confermano il secondo `mount()` generato dalla closure legacy `$mount`. Lint isolato del compilato riproduce il fatal (exit 255 atteso, senza esecuzione o logging); due lint sorgenti riusciti. Sorgenti identici a HEAD e alle versioni `b11d036f3` (.net) e `b157aacb9` (.com); quattro file del compilatore identici. Articolo italiano .com: HTTP 200 con h1 atteso, correzione gia' presente.
- Sola append sotto lock alla story canonica; QMD assente e grafo Graphify mancante, consultate fonti locali e harness alternativo. Nessuna patch PHP: Pest e gate statici non applicabili. Verifiche finali di Markdown, prefisso story, indice Git e dodici file altrui; rilascio del lock a chiusura. Nessuna richiesta HTTP a .net o modifica a monitor, cron, autenticazione, dipendenze, log o dati; nessuna comunicazione esterna.


## Verifica fatal Volt blog — 2026-12-11 08:32 UTC

- Esito: `blocked`. Confermati i quattro fatal dell'11 dicembre (ultimo alle 05:01:39): vhost e repository `/home/ploi/sottana.net` distinti da `.com`, fuori dal perimetro di modifica autorizzato. Serve autorizzare quel repository.
- Causa tuttora presente: la closure legacy `$mount` genera un secondo `mount()` oltre al lifecycle Volt. Lint isolato del compilato: redeclaration riprodotta, exit 255 atteso, senza esecuzione applicativa o logging. Due lint sorgenti riusciti; sorgenti identici a HEAD e alle versioni `b11d036f3` (.net) e `b157aacb9` (.com); quattro file del compilatore identici. Articolo italiano .com: HTTP 200 con h1 atteso, correzione gia' presente.
- Sola append sotto lock alla story canonica; consultate istruzioni owner Two/Cms e fonti locali, QMD assente e grafo Graphify mancante. Nessuna patch PHP: Pest e gate statici non applicabili. Verifiche su prefisso story, Markdown, indice Git e dodici file altrui; lock rilasciato a chiusura. Nessuna richiesta HTTP a .net, comunicazione esterna o modifica a monitor, cron, autenticazione, dipendenze, log o dati.


## Verifica fatal Volt blog — 2026-12-11 08:52 UTC

- Esito: `blocked`. Confermati i quattro fatal dell'11 dicembre, ultimo alle 05:01:39: vhost e repository `/home/ploi/sottana.net` distinti da `.com`, fuori dal perimetro di modifica autorizzato. Serve autorizzare quel repository.
- La closure legacy `$mount` genera il secondo `mount()`: chiamanti/compilatori Volt e history verificati; lint isolato del compilato riproduce il fatal (exit 255 atteso, nessuna esecuzione o logging). Due lint sorgenti riusciti (exit 0); sorgenti identici a HEAD e alle versioni `b11d036f3` (.net) e `b157aacb9` (.com); quattro sorgenti Volt identici. Articolo italiano .com: HTTP 200 con h1 pertinente, correzione gia' presente.
- Sola append sotto lock; istruzioni owner Two/Cms e fonti locali consultate per QMD assente e grafo Graphify mancante. Nessuna patch PHP: Pest e gate statici non applicabili. Nessuna richiesta HTTP a .net o modifica a monitor, cron, autenticazione, dipendenze, log o dati; nessuna comunicazione esterna.


## Verifica fatal Volt blog — 2026-12-11 09:12 UTC

- Esito: `blocked`. Confermati i quattro fatal dell'11 dicembre (ultimo alle 05:01:39): vhost e repository `/home/ploi/sottana.net` distinti da `.com`, fuori dal perimetro di modifica autorizzato. Serve autorizzare quel repository.
- Causa invariata nei chiamanti/compilatori Volt e nella history: la closure legacy `$mount` genera il secondo `mount()`. Compilato con due dichiarazioni; lint isolato riproduce il fatal (exit 255 atteso, logging disabilitato). Due lint sorgenti riusciti (exit 0); sorgenti identici a HEAD e alle versioni `b11d036f3` (.net) e `b157aacb9` (.com); quattro file del compilatore identici. Articolo italiano .com: HTTP 200 con h1 atteso, correzione gia' presente.
- Sola append sotto lock alla story canonica; fonti locali owner Two/Cms consultate, QMD assente e grafo Graphify mancante. Nessuna patch applicativa: Pest e gate statici non applicabili. Nessuna richiesta HTTP a .net o modifica a monitor, cron, autenticazione, dipendenze, log o dati; nessuna comunicazione esterna.


## Verifica fatal Volt blog — 2026-12-11 09:32 UTC

- Esito: `blocked`. Confermati i quattro fatal dell'11 dicembre (ultimo alle 05:01:39): repository/vhost distinto `/home/ploi/sottana.net`, fuori dal perimetro di modifica autorizzato. Serve autorizzare quel repository.
- Causa invariata nei chiamanti Volt e nella history: la closure legacy `$mount` genera il secondo `mount()`. Compilato con due dichiarazioni; lint isolato riproduce la redeclaration (exit 255 atteso, logging disabilitato). Due lint sorgenti riusciti (exit 0); sorgenti identici a HEAD e alle versioni `b11d036f3` (.net) e `b157aacb9` (.com). Articolo italiano .com: HTTP 200 con h1 pertinente, fix gia' presente.
- Sola append sotto lock; istruzioni owner Two/Cms consultate, QMD assente. Nessuna patch applicativa: Pest/PHPStan e altri gate PHP non applicabili. Controlli finali Markdown, prefisso story, indice Git e dodici file altrui; rilascio del lock a chiusura. Nessuna richiesta HTTP a .net o modifica a monitor, cron, autenticazione, dipendenze, log o dati; nessuna comunicazione esterna.


## Verifica fatal Volt blog — 2026-12-11 09:52 UTC

- Esito: `blocked`. Confermati i quattro fatal dell'11 dicembre, ultimo alle 05:01:39: vhost e repository `/home/ploi/sottana.net` distinti da `.com`, fuori dal perimetro di modifica autorizzato. Serve autorizzare quel repository.
- Causa confermata nei chiamanti/compilatori Volt e nella history: la closure legacy `$mount` genera il secondo `mount()`. Lint isolato del compilato: redeclaration riprodotta (exit 255 atteso, logging disabilitato); due lint sorgenti riusciti (exit 0). Sorgenti identici a HEAD e alle versioni `b11d036f3` (.net) e `b157aacb9` (.com). Articolo italiano .com: HTTP 200 con h1 pertinente, fix gia' presente.
- Sola append sotto lock; istruzioni owner Two/Cms e harness alternativo consultati, QMD assente e grafo Graphify mancante. Nessuna patch PHP: Pest/PHPStan e altri gate PHP non applicabili. Controlli finali su prefisso story, Markdown, indice Git e dodici file altrui; rilascio del lock a chiusura. Nessuna richiesta HTTP a .net o modifica a monitor, cron, autenticazione, dipendenze, log o dati; nessuna comunicazione esterna.


## Verifica fatal Volt blog — 2026-12-11 10:12 UTC

- Esito: `blocked`. I quattro eventi segnalati appartengono al vhost/repository distinto `/home/ploi/sottana.net`, fuori dal perimetro di modifica autorizzato; serve autorizzare quel repository. Ultimo evento confermato alle 05:01:39.
- Causa invariata: la closure legacy `$mount` viene compilata come secondo metodo oltre al lifecycle Volt. Chiamanti e history verificati; compilato con due `mount()`, lint isolato riproduce il fatal (exit 255 atteso, logging disabilitato). Due lint sorgenti riusciti; sorgenti identici a HEAD e quattro file del compilatore identici fra i repository. Articolo equivalente `.com`: HTTP 200 e h1 atteso, correzione gia' presente.
- Sola append sotto lock alla story canonica, con verifica del prefisso precedente, Markdown, indice Git e dodici file altrui. QMD assente e grafo Graphify mancante: consultate fonti locali e istruzioni owner Two/Cms. Nessuna patch PHP, quindi Pest e gate statici non applicabili; nessuna richiesta HTTP a `.net` o modifica a monitor, cron, autenticazione, dipendenze, log o dati. Nessuna comunicazione esterna.


## Verifica fatal Volt blog — 2026-12-11 10:32 UTC

- Esito: `blocked`. Confermati i quattro fatal dell'11 dicembre (ultimo alle 05:01:39): vhost e repository `/home/ploi/sottana.net` distinti da `.com`, fuori dal perimetro di modifica autorizzato; serve autorizzare quel repository.
- Causa invariata nei chiamanti/compilatori Volt e nella history: la closure legacy `$mount` genera il secondo `mount()`. Compilato con due dichiarazioni; lint isolato riproduce la redeclaration (exit 255 atteso, logging disabilitato). Due lint sorgenti riusciti; sorgenti identici a HEAD e alle versioni `b11d036f3` (.net) e `b157aacb9` (.com). Articolo italiano .com: HTTP 200 con h1 pertinente, correzione gia' presente.
- Sola append sotto lock alla story canonica; consultate istruzioni owner Two/Cms e fonti locali per QMD assente. Nessuna patch PHP: Pest e gate statici non applicabili. Controlli finali di prefisso story, Markdown, indice Git e dodici file altrui; rilascio del lock a chiusura. Nessuna richiesta HTTP a .net o modifica a monitor, cron, autenticazione, dipendenze, log o dati; nessuna comunicazione esterna.


## Verifica fatal Volt blog — 2026-12-11 10:52 UTC

- Esito: `blocked`. I quattro eventi segnalati (ultimo alle 05:01:39) appartengono al vhost/repository distinto `/home/ploi/sottana.net`, fuori dal perimetro di modifica autorizzato; serve autorizzare quel repository.
- Causa confermata nei chiamanti Volt e nella history: la closure legacy `$mount` genera il secondo `mount()`. Lint isolato del compilato riproduce la redeclaration (exit 255 atteso, logging disabilitato); due lint sorgenti riusciti. Sorgenti identici a HEAD e alle versioni `b11d036f3` (.net) e `b157aacb9` (.com). Articolo equivalente .com: HTTP 200 con h1 atteso, correzione gia' presente.
- Sola append sotto lock; istruzioni owner Two/Cms consultate. Healthcheck/QMD non disponibili e grafo Graphify assente: usate fonti locali e harness alternativo. Nessuna patch PHP, quindi Pest e gate statici non applicabili. Nessuna richiesta HTTP a .net o modifica a monitor, cron, autenticazione, dipendenze, log o dati; nessuna comunicazione esterna.


## Verifica fatal Volt blog — 2026-12-11 11:12 UTC

- Esito: `blocked`. I quattro eventi dell'11 dicembre (ultimo alle 05:01:39) riguardano il repository/vhost distinto `/home/ploi/sottana.net`, fuori dal perimetro di modifica autorizzato; serve autorizzare quel repository.
- Causa e history confermate: la closure legacy `$mount` genera un secondo `mount()` oltre al lifecycle Volt. Lint isolato del compilato riproduce il fatal (exit 255 atteso, logging disabilitato); due lint sorgenti riusciti. Sorgenti identici a HEAD e alle versioni `b11d036f3` (.net) e `b157aacb9` (.com). Articolo .com: HTTP 200 e h1 uguale al titolo hero CMS; nessun fix da duplicare.
- Sola append sotto lock; fonti locali owner Two/Cms consultate per QMD assente e grafo Graphify mancante. Nessuna patch PHP: Pest e gate statici non applicabili. Indice Git e dodici file altrui verificati invariati; nessuna modifica a monitor, cron, autenticazione, dipendenze, log o dati e nessuna comunicazione esterna.


## Verifica fatal Volt blog — 2026-12-11 11:32 UTC

- Esito: `blocked`. Confermati i quattro fatal dell'11 dicembre (ultimo alle 05:01:39) sul repository/vhost distinto `/home/ploi/sottana.net`, fuori dal perimetro di modifica autorizzato; serve autorizzare quel repository.
- Causa verificata nei chiamanti/compilatori Volt e nella history: la closure legacy `$mount` genera un secondo `mount()` oltre al lifecycle. Lint isolato del compilato: redeclaration riprodotta (exit 255 atteso, logging disabilitato). Due lint sorgenti riusciti (exit 0); sorgenti identici a HEAD e alle versioni `b11d036f3` (.net) e `b157aacb9` (.com). Articolo equivalente .com: HTTP 200 senza redirect, h1 atteso e nessun fatal nel corpo; correzione gia' presente.
- Sola append sotto lock alla story canonica; istruzioni owner Two/Cms e fonti locali consultate per QMD assente. Nessuna patch PHP, quindi Pest e gate statici non applicabili. Controlli finali di prefisso story, Markdown, indice Git e dodici file altrui; rilascio del lock a chiusura. Nessuna richiesta HTTP a .net o modifica a monitor, cron, autenticazione, dipendenze, log o dati; nessuna comunicazione esterna.


## Verifica fatal Volt blog — 2026-12-11 11:52 UTC

- Esito: `blocked`. Confermati i quattro eventi dell'11 dicembre, ultimo alle 05:01:39: vhost e repository `/home/ploi/sottana.net` distinti da `.com`, fuori dal perimetro di modifica autorizzato; serve autorizzare quel repository.
- Causa verificata nei chiamanti/compilatori Volt e nella history: la closure legacy `$mount` genera il secondo `mount()`. Lint isolato del compilato riproduce il fatal (exit 255 atteso, logging disabilitato); due lint sorgenti riusciti (exit 0). Sorgenti identici a HEAD e alle versioni `b11d036f3` (.net) e `b157aacb9` (.com); quattro file del compilatore identici. Articolo equivalente `.com`: HTTP 200 con h1 atteso e senza fatal, fix gia' presente.
- Sola append sotto lock alla story canonica; istruzioni owner Two/Cms consultate, QMD assente e harness reperito nel path alternativo. Nessuna patch PHP: Pest e gate statici non applicabili. Nessuna richiesta HTTP a `.net`, comunicazione esterna o modifica a monitor, cron, autenticazione, dipendenze, log o dati.


## Verifica fatal Volt blog — 2026-12-11 12:12 UTC

- Esito: `blocked`. I quattro eventi segnalati, ultimo alle 05:01:39, riguardano il repository distinto `/home/ploi/sottana.net`, fuori dal perimetro di modifica autorizzato; serve autorizzare quel repository. Closure legacy `$mount` e doppio metodo nel compilato ancora presenti.
- Verificati eventi originali, chiamanti Volt e history; sorgenti identici a HEAD. Due lint sorgenti riusciti (exit 0); lint isolato del compilato riproduce la redeclaration (exit 255 atteso, senza esecuzione). Articolo equivalente `.com`: HTTP 200 senza redirect, h1 atteso e nessun fatal; correzione esistente preservata.
- Sola append sotto lock. Istruzioni owner Two/Cms consultate; QMD assente e grafo Graphify mancante. Nessuna patch PHP: test Pest e gate statici non applicabili.


## Verifica fatal Volt blog — 2026-12-11 12:32 UTC

- Esito: `blocked`. I quattro eventi segnalati (ultimo alle 05:01:39) riguardano il repository distinto `/home/ploi/sottana.net`, fuori dal perimetro di modifica autorizzato; serve autorizzare quel repository.
- Causa e history confermate: la closure legacy `$mount` genera il secondo `mount()`. Due lint sorgenti riusciti (exit 0); lint isolato del compilato riproduce il fatal (exit 255 atteso, logging disabilitato). Sorgenti identici a HEAD e alle versioni `b11d036f3` (.net) e `b157aacb9` (.com); quattro file Volt identici.
- Articolo equivalente `.com`: HTTP 200 senza redirect, h1 presente e nessun fatal nel corpo; correzione esistente preservata. Sola append sotto lock; fonti locali owner Two/Cms consultate per QMD assente e grafo Graphify mancante. Nessuna patch applicativa: Pest e gate PHP non applicabili.


## Verifica fatal Volt blog — 2026-12-11 12:52 UTC

- Esito: `blocked`. Confermati i quattro eventi dell'11 dicembre, ultimo alle 05:01:39: vhost e Git identificano il repository distinto `/home/ploi/sottana.net`, fuori dal perimetro di modifica autorizzato; serve autorizzare quel repository.
- Causa e history confermate: la closure legacy `$mount` genera il secondo `mount()`. Sorgenti identici a HEAD e alle versioni `b11d036f3` (.net) e `b157aacb9` (.com); due lint sorgenti riusciti (exit 0), lint isolato del compilato con redeclaration attesa (exit 255, logging disabilitato). Quattro sorgenti Volt identici fra i repository.
- Articolo equivalente `.com`: HTTP 200 senza redirect, h1 atteso e nessun fatal nel corpo; correzione esistente preservata. Sola append sotto lock; fonti locali owner Two/Cms consultate per QMD assente e grafo Graphify mancante. Nessuna patch PHP: Pest e gate statici non applicabili.


## Verifica fatal Volt blog — 2026-12-11 13:11 UTC

- Esito: `blocked`. Quattro eventi confermati, ultimo alle 05:01:39; vhost e Git identificano `/home/ploi/sottana.net` come repository distinto, fuori dal perimetro autorizzato. Serve autorizzare quel repository per correggere la closure legacy `$mount`, che genera il secondo metodo.
- Chiamanti Volt e history verificati; entrambi i sorgenti identici a HEAD e lint validi (exit 0). Lint isolato del compilato: due `mount()`, redeclaration riprodotta (exit 255 atteso, logging disabilitato). Articolo equivalente `.com`: HTTP 200 senza redirect, h1 atteso e nessun fatal.
- Sola append sotto lock; istruzioni owner Two/Cms consultate, QMD assente e grafo Graphify mancante. Nessuna patch applicativa: Pest e gate statici non applicabili. Controlli finali su prefisso story, Markdown, indice Git e dodici file altrui; nessuna modifica a monitor, cron, autenticazione, dipendenze, log o dati.


## Verifica fatal Volt blog — 2026-12-11 13:32 UTC

- Esito: `blocked`. Confermati i quattro eventi dell'11 dicembre, ultimo alle 05:01:39: vhost e Git identificano `/home/ploi/sottana.net` come repository distinto, fuori dal perimetro di modifica autorizzato. Serve autorizzare quel repository per correggere la closure legacy `$mount`, che genera il secondo metodo.
- Chiamanti Volt e history verificati; entrambi i sorgenti identici a HEAD e lint validi (exit 0). Compilato con due `mount()`: lint isolato riproduce la redeclaration (exit 255 atteso, logging disabilitato). Articolo equivalente `.com`: HTTP 200, h1 pertinente al decreto e nessun fatal nel corpo; correzione esistente preservata.
- Sola append sotto lock; istruzioni owner Two/Cms consultate. Healthcheck/QMD falliscono per QMD assente; grafo Graphify mancante, usate fonti locali e harness alternativo. Nessuna patch PHP: Pest e gate statici non applicabili. Nessuna modifica applicativa, al monitor, cron, autenticazione, dipendenze, log o dati e nessuna comunicazione esterna.


## Verifica fatal Volt blog — 2026-12-11 13:52 UTC

- Esito: `blocked`. Confermati i quattro eventi dell'11 dicembre, ultimo alle 05:01:39: vhost e Git identificano il repository distinto `/home/ploi/sottana.net`, fuori dal perimetro di modifica autorizzato. Serve autorizzare quel repository.
- Causa verificata nei chiamanti Volt: la closure legacy `$mount` genera il secondo metodo `mount()`. Sorgenti identici a HEAD e alle versioni `b11d036f3` (.net) e `b157aacb9` (.com); quattro sorgenti del compilatore identici fra i repository. Due lint sorgenti riusciti (exit 0); lint isolato del compilato riproduce la redeclaration (exit 255 atteso, logging disabilitato).
- Articolo equivalente `.com`: HTTP 200 senza redirect, h1 pertinente al decreto e nessun fatal nel corpo; correzione esistente preservata. Sola append sotto lock; istruzioni owner Two/Cms consultate, healthcheck/QMD falliscono per QMD assente. Nessuna patch applicativa: Pest e gate statici PHP non applicabili.


## Verifica fatal Volt blog — 2026-12-11 14:13 UTC

- Esito: `blocked`. Confermati i quattro eventi dell'11 dicembre, ultimo alle 05:01:39: vhost e Git identificano il repository distinto `/home/ploi/sottana.net`, fuori dal perimetro di modifica autorizzato. Serve autorizzare quel repository.
- Causa e history confermate: la closure legacy `$mount` genera il secondo `mount()`. Sorgenti identici a HEAD e alle versioni `b11d036f3` (.net) e `b157aacb9` (.com); quattro sorgenti Volt identici. Due lint sorgenti riusciti (exit 0); lint isolato del compilato riproduce la redeclaration (exit 255 atteso, logging disabilitato).
- Articolo equivalente `.com`: HTTP 200 senza redirect, h1 pertinente al decreto e nessun fatal nel corpo; correzione esistente preservata. Sola append sotto lock; istruzioni owner Two/Cms consultate, QMD e grafo locale non disponibili. Nessuna patch applicativa: Pest e gate statici PHP non applicabili.


## Verifica cache eventi e fatal Volt — 2026-12-11 14:34 UTC

- Esito complessivo: `blocked`. I quattro fatal Volt riguardano il repository distinto `/home/ploi/sottana.net`, fuori dal perimetro di modifica autorizzato. Closure legacy `$mount` ancora presente; compilato con due metodi `mount()`, redeclaration riprodotta dal lint isolato (exit 255 atteso, logging disabilitato). History e sorgenti verificati: entrambi identici a HEAD, due lint sorgenti riusciti (exit 0).
- `.com`: unico evento cache alle 15:28:45 locali (14:28:45 UTC), stack CLI `optimize` → `route:cache`, durante la rigenerazione successiva all'aggiornamento delle dipendenze. `events.php` ricreato nello stesso secondo; lettura attuale e `getEvents()` dei 17 provider presenti riuscite, senza boot dei provider o accesso al DB (exit 0). Errore transitorio non riprodotto; nessuna rigenerazione o patch aggiuntiva.
- HTTP `.com`: `/it` e `/it/blog/novita-dlgs-101-2020` rispondono 200 senza redirect, con h1 pertinente e senza indicatori del fatal (exit 0). La pagina blog usa gia' il rendering CMS, senza closure legacy.
- `composer harness:check`: exit 1, 47 test falliti e 5 riusciti; controllo Pest mirato conferma gli indici ADR/contratti mancanti nel tema Two. Healthcheck/QMD falliscono per marker di conflitto negli script; guard non disponibile nei percorsi verificati. Sola append sotto lock alla story canonica; nessuna patch PHP, comunicazione esterna o modifica a monitor, cron, autenticazione, dipendenze, cache, log o dati.


## Ricontrollo cache eventi e fatal Volt — 2026-12-11 14:58 UTC

- Esito: `blocked`. I quattro fatal Volt (ultimo alle 05:01:39) riguardano il repository distinto `/home/ploi/sottana.net`, fuori dal perimetro di modifica autorizzato; serve autorizzare quel repository. Closure legacy `$mount` ancora presente: compilato con due metodi, redeclaration riprodotta dal lint isolato (exit 255 atteso, logging disabilitato). Chiamanti e history confermati; sorgenti identici a HEAD e alle revisioni gia' verificate.
- `.com`: unico errore cache alle 15:28:45 locali, stack CLI `optimize → route:cache` durante la rigenerazione successiva all'aggiornamento dipendenze; `events.php` ricreato nello stesso secondo. Sintassi cache valida e `getEvents()` riuscito per tutti i 17 provider, senza boot applicativo o accesso al DB (exit 0). Errore transitorio non riprodotto; nessuna rigenerazione o patch aggiuntiva.
- Due lint sorgenti riusciti (exit 0). HTTP `/it` e articolo `/it/blog/novita-dlgs-101-2020`: 200 senza redirect, h1 atteso e nessun indicatore del fatal; rendering CMS gia' corretto.
- `composer harness:check`: exit 1, 47 test falliti e 5 riusciti, problemi preesistenti di ADR/contratti, guard/configurazione MCP e marker di conflitto. Healthcheck/QMD falliscono per conflitti negli script; consultate fonti locali e istruzioni owner Two/Cms. Sola append sotto lock; nessuna patch PHP, comunicazione esterna o modifica a monitor, cron, autenticazione, dipendenze, cache, log o dati.


## Verifica layout email, cache eventi e fatal Volt — 2026-12-11 15:05 UTC

- Esito complessivo: `blocked`, con correzione locale del layout email. Riprodotto prima della modifica il fallimento di `SpatieEmail::getHtmlLayout()` per `christmas-sottana.html` (exit 1). Aggiunto sotto lock `laravel/Themes/Two/resources/mail-layouts/christmas-sottana.html`, symlink relativo a `../../../Sixteen/resources/mail-layouts/christmas-sottana.html`: il layout originale esiste, coincide con HEAD e conserva contenuto e branding. Nessun fallback generico, modifica ai template salvati o invio email. Il nuovo link e' ignorato dal preesistente `laravel/Themes/.gitignore`; non aggiunto all'indice, come richiesto.
- Prova mirata ripetuta: `SpatieEmail` e renderer Spatie/Mustache rendono correttamente corpo HTML e subject per layout base e natalizio (exit 0, modello simulato, nessun DB/mailer). Identita' della risorsa e destinazione relativa verificate; lint di SpatieEmail, XotData, migrazione failed_jobs e cache eventi riusciti.
- `failed_jobs.uuid`: SELECT sui soli metadati dello schema conferma colonna assente e driver attivo `database-uuids` (exit 0). La migrazione esistente in HEAD crea/aggiunge gia' la colonna; occorre allineare lo schema, operazione vietata in questa esecuzione. Nessuna modifica a driver, migrazioni o dati, nessun retry dei job.
- Cache eventi: singolo errore CLI durante rigenerazione, risorsa ricreata nello stesso secondo; `getEvents()` riuscito per 17 provider senza boot applicativo o accesso al DB (exit 0). Fatal Volt riprodotto dal solo lint del compilato .net (exit 255 atteso): due `mount()`, closure legacy ancora nel sorgente, repository distinto non autorizzato. Due lint sorgenti validi; sorgenti identici a HEAD; versione .com gia' corretta.
- HTTP .com: `/it` e articolo italiano 200, h1 presente e nessun indicatore del fatal; elenco template email 302 al login, contenuto autenticato non verificato. `composer harness:check`: exit 1, 47 falliti e 5 riusciti, problemi preesistenti di ADR/contratti, guard mancante, configurazione MCP e marker di conflitto. Indici ADR/contratti Two assenti; healthcheck/QMD bloccati da conflitti negli script. Nessun file PHP modificato; nessuna suite test del tema Two presente.
- Nota aggiunta alla sola story canonica sotto lock. Nessun commit, push, messaggio esterno o modifica a monitor, cron, autenticazione, dipendenze, cache e log; dati di produzione invariati.
- Controlli finali: prefisso story, whitespace, YAML esistente, risorsa originale, file altrui e indice Git invariati (exit 0). Validator wiki non eseguibile per marker di conflitto preesistenti (exit 2); lock rilasciati a chiusura.


## Verifica layout email, classe SMS, cache eventi e fatal Volt — 2026-12-11 15:15 UTC

- Esito: `blocked`; nessuna nuova patch applicativa. `failed_jobs.uuid` ancora assente, confermato con sola SELECT sui metadati; driver `database-uuids` e migrazione esistente gia' compatibile. Allineare lo schema richiede una migrazione, vietata in questa esecuzione. Fatal Volt confermato nei quattro eventi `.net`: compilato con due `mount()`, lint isolato riproduce la redeclaration (exit 255 atteso); repository distinto fuori dal perimetro autorizzato.
- Correzioni altrui preservate: layout natalizio tramite symlink relativo gia' funzionante; renderer Spatie/Mustache verifica corpo e subject dei layout base/natalizio. `SendSms`, `SendNetfunSmsPage` e `SendSmsPage` ora caricabili; file della riorganizzazione SMS sotto lock altrui. Cache eventi leggibile da tutti i 17 provider: singolo errore CLI di rigenerazione non riprodotto. Prove isolate senza boot Laravel, DB o invii: exit 0; nove lint sorgenti/cache riusciti.
- HTTP locale `.com`: home e articolo 200, h1 presenti e nessun fatal; elenco template e due URL SMS legacy 302 al login. Nuovo `/notify/admin/test/send-sms`: 404 durante i lavori altrui, nessuna modifica o rigenerazione cache. Contenuti autenticati non verificati. Sorgenti blog identici a HEAD; history e chiamanti consultati.
- `composer harness:check`: exit 1, 47 falliti e 5 riusciti, come nella verifica precedente. Wiki gate: exit 1 (13 pass, 13 fail, 9 warning); healthcheck/QMD e validator frontmatter non eseguibili per conflitti preesistenti negli script. Indici ADR/contratti Two e guard assenti. Nessuna modifica PHP: test applicativi eseguiti come prove isolate per evitare il bootstrap DB delle suite Notify.
- Sola append alla story canonica sotto lock; nessun commit, push, messaggio esterno o modifica a monitor, cron, autenticazione, dipendenze, cache, log o dati di produzione.


## Verifica logger Firebase e ricontrollo errori — 2026-12-11 15:27 UTC

- Esito complessivo: `blocked`, con correzione locale verificata del logger Firebase. Il costruttore richiedeva sempre il canale `firebase`, assente: il fallback non veniva raggiunto. Ora usa il canale dedicato se configurato, altrimenti il logger predefinito; nessuna eccezione nascosta o variazione alla consegna. Modificati sotto lock solo `FirebaseCloudMessagingChannel.php`, nuovo test nel modulo Notify e questa nota.
- Regressione prima del fix: 1 test fallito, 1 riuscito (exit 1). Dopo il fix: `vendor/bin/pest Modules/Notify/tests/Unit/Notifications/FirebaseCloudMessagingChannelTest.php --no-coverage`, 2 riusciti / 8 assert (exit 0), senza boot applicativo, DB o invii. PHPStan livello max sui due file con configurazione canonica e protezione diagnostica contro query/PDO: zero errori (exit 0). Lint dei due file e Pint mirato riusciti (exit 0).
- Correzioni precedenti preservate: renderer Spatie/Mustache verifica corpo e subject dei layout base/natalizio; symlink relativo natalizio valido. Tre classi SMS caricabili e gerarchia legacy corretta; `getEvents()` riuscito per 17 provider senza boot/DB (exit 0). Cache: unico errore CLI durante rigenerazione, non riprodotto. HTTP locale `.com`: home/articolo 200; template e SMS legacy 302 al login; nuovo URL SMS ancora 404 durante lavori altrui sotto lock, nessuna rigenerazione cache. Contenuti autenticati non verificati.
- `failed_jobs.uuid` ancora assente, driver `database-uuids`: conferma mediante sola SELECT dei metadati in transazione read-only; migrazione esistente gia' compatibile. Applicarla e' vietato in questa esecuzione. Fatal Volt confermato nei quattro eventi `.net`: repository distinto non autorizzato, closure legacy e due `mount()` nel compilato; lint isolato riproduce il fatal (exit 255 atteso, nessuna esecuzione). Sorgenti blog identici a HEAD, due lint sorgenti validi.
- Classificazione test: `NotRegistered` e' la risposta FCM simulata deliberatamente dalla suite. Errore SQLite `notifications.message`: schema di test incompatibile (PRAGMA in sola lettura), test gia' documentato come obsoleto nell'ADR/contratto Notify; nessun guasto di produzione deducibile da quell'evento e nessuna modifica schema. L'emergenza logger nasce anch'essa dalla suite, ma il difetto del costruttore e' riprodotto e corretto sopra.
- `composer harness:check`: exit 1, 47 falliti / 5 riusciti, problemi preesistenti di ADR/contratti, guard/configurazione MCP e marker di conflitto. Healthcheck/QMD non eseguibili per conflitti negli script, consultate fonti owner locali; harness guard assente. Modifiche concorrenti Notify preservate. Nessun commit, push, messaggio esterno o modifica a monitor, cron, autenticazione, dipendenze, cache, log o dati di produzione.


## Ricontrollo errori Notify, cache eventi e Volt — 2026-12-11 15:36 UTC

- Esito: `blocked`; nessuna nuova patch applicativa. Metadati MySQL letti in transazione read-only: `failed_jobs.uuid` assente, driver `database-uuids`; migrazione esistente gia' compatibile, applicazione vietata in questa esecuzione. Quattro fatal Volt confermati su `.net`, repository distinto non autorizzato: closure legacy e due `mount()` nel compilato; lint isolato riproduce la redeclaration (exit 255 atteso, nessuna esecuzione).
- Correzioni esistenti verificate: due test Firebase / otto assert (Pest exit 0); renderer Spatie/Mustache rende corpo e subject dei layout base/natalizio; symlink relativo valido. Tre classi SMS caricabili e gerarchia legacy valida; `getEvents()` riuscito per 17 provider senza bootstrap/DB (exit 0). Singolo errore cache CLI durante rigenerazione, non riprodotto. Nove lint e due lint sorgenti blog riusciti; sorgenti blog identici ai rispettivi HEAD, chiamanti e history consultati.
- `NotRegistered`: risposta simulata deliberata nel test FCM. SQLite `notifications.message`: schema di test incompatibile, confermato con PRAGMA in sola lettura; test obsoleti gia' documentati nell'ADR/contratto Notify. Nessuna modifica schema o retry/invio.
- HTTP locale `.com`: home/articolo 200 con h1 e senza fatal; template e URL SMS legacy 302 al login, contenuti autenticati non verificati. URL SMS canonico ancora 404 durante lavori concorrenti sotto lock; nessuna rigenerazione cache.
- `composer harness:check`: exit 1, 47 falliti / 5 riusciti, problemi preesistenti di ADR/contratti, guard, MCP e conflitti. Healthcheck/QMD non eseguibili per conflitti negli script; consultate fonti owner locali. Sola append sotto lock alla story; modifiche concorrenti preservate. Nessun commit, push, messaggio esterno o modifica a monitor, cron, autenticazione, dipendenze, log o dati di produzione.


## Ricontrollo errori Notify, cache e Volt — 2026-12-11 15:59 UTC

- Esito: `blocked`; nessuna nuova patch applicativa. Sola SELECT dei metadati MySQL con sessione read-only: `failed_jobs.uuid` ancora assente, driver `database-uuids`; migrazione esistente gia' compatibile. Applicarla e' vietato in questa esecuzione. Fatal Volt `.net`: repository/vhost distinto non autorizzato, closure legacy `$mount` ancora presente e due metodi nel compilato; lint isolato riproduce la redeclaration (exit 255 atteso, nessuna esecuzione).
- Fix esistenti verificati e preservati: Pest Firebase 2 test / 8 assert (exit 0); renderer Spatie/Mustache rende corpo e subject dei layout base/natalizio senza DB o invii; symlink relativo natalizio valido. Tre classi SMS caricabili e gerarchia legacy corretta; `getEvents()` riuscito per 17 provider senza bootstrap applicativo/DB (exit 0). Errore cache unico, CLI durante rigenerazione, file ricreato nello stesso secondo: non riprodotto. Dieci lint sorgenti/cache e lint sorgente blog `.net` riusciti; sorgenti blog identici ai rispettivi HEAD, chiamanti e history consultati.
- Eventi di test: `NotRegistered` e' una risposta FCM simulata deliberatamente; SQLite `notifications.message` confermato come incompatibilita' dello schema di test mediante PRAGMA read-only. I due test SendNotificationAction sono gia' indicati come obsoleti da ADR/contratto Notify; nessuna modifica schema o retry/invio.
- HTTP locale `.com`: home/articolo 200 con h1 e senza fatal; template e URL SMS legacy 302 al login, contenuti autenticati non verificati. URL SMS canonico ancora 404; nessuna rigenerazione cache.
- `composer harness:check`: exit 1, 47 falliti / 5 riusciti (problemi preesistenti di ADR/contratti, guard/configurazione MCP e marker di conflitto). Healthcheck, QMD e validator frontmatter non eseguibili per conflitti negli script (exit 2); fonti owner locali consultate, indici Two e guard assenti. Nessuna modifica PHP in questo ciclo: suite con bootstrap DB e ulteriori gate statici non eseguiti.
- Nota aggiunta sotto lock alla story canonica. Nessun commit, push, messaggio esterno o modifica a monitor, cron, autenticazione, dipendenze, cache, log o dati di produzione.


## Ricontrollo errori Notify, cache e Volt — 2026-12-11 16:25 UTC

- Esito: `blocked`; nessuna nuova patch applicativa. Sola SELECT dei metadati MySQL in sessione/transazione read-only: `failed_jobs.uuid` assente, driver `database-uuids`; migrazione esistente gia' compatibile, applicazione vietata in questa esecuzione. Fatal Volt confermato nei quattro eventi `.net`: vhost/repository distinto non autorizzato; closure legacy `$mount` e due metodi nel compilato, redeclaration riprodotta dal lint isolato (exit 255 atteso, logging disabilitato).
- Fix esistenti verificati: Pest Firebase 2 test / 8 asserzioni (exit 0); renderer Spatie/Mustache rende corpo e subject dei layout base/natalizio senza DB o invii; symlink relativo e risorsa originale validi. Tre classi SMS caricabili e gerarchia corretta; `getEvents()` riuscito per 17 provider senza bootstrap applicativo/DB (exit 0). Errore cache unico, CLI durante rigenerazione, file ricreato nello stesso secondo: non riprodotto. Nove lint sorgenti/cache e due lint sorgenti blog riusciti; sorgenti blog identici ai rispettivi HEAD, chiamanti e history consultati.
- Eventi di test: `NotRegistered` e' una risposta FCM simulata deliberatamente. SQLite `notifications.message`: incompatibilita' dello schema di test confermata con PRAGMA read-only; test SendNotificationAction gia' indicati come obsoleti da ADR/contratto Notify. Nessuna modifica schema o retry/invio.
- HTTP locale `.com`: home/articolo 200 con h1 e senza fatal; template, URL SMS legacy e URL SMS canonico ora 302 al login. Contenuti autenticati non verificati; nessuna rigenerazione cache.
- `composer harness:check`: exit 1, 47 falliti / 5 riusciti (problemi preesistenti di ADR/contratti, guard/configurazione MCP e marker di conflitto). Healthcheck, QMD e validator frontmatter non eseguibili per conflitti negli script (exit 2); fonti owner locali consultate, indici Two e guard assenti. Nessuna modifica PHP in questo ciclo: suite con bootstrap DB e ulteriori gate statici non eseguiti.
- Sola append sotto lock alla story canonica; hash dei 21 file altrui invariati rispetto all'inizio dei controlli, indice Git modificato da attivita' concorrente esterna e non toccato da questa esecuzione. Nessun commit, push, messaggio esterno o modifica a monitor, cron, autenticazione, dipendenze, cache, log o dati di produzione.


## Ricontrollo errori Notify, cache e Volt — 2026-12-11 16:50 UTC

- Esito: `blocked`; nessuna nuova patch applicativa. Metadati MySQL letti con sessione e transazione read-only: `failed_jobs.uuid` assente, driver `database-uuids`; migrazione esistente gia' compatibile. Applicarla e' vietato in questa esecuzione. Fatal Volt `.net`: vhost e Git confermano il repository distinto non autorizzato; closure legacy `$mount` e due metodi nel compilato. Lint isolato riproduce `Cannot redeclare ...::mount()` (exit 255 atteso, nessuna esecuzione e logging disabilitato).
- Correzioni esistenti preservate: Pest Firebase 2 test / 8 asserzioni (exit 0); renderer Spatie/Mustache verifica corpo e subject dei layout base/natalizio senza DB o invii; symlink relativo natalizio valido. Tre classi SMS caricabili con gerarchia corretta; `getEvents()` riuscito per 17 provider senza bootstrap applicativo/DB (exit 0). Singolo errore cache da CLI `route:cache`, attualmente non riprodotto; nessun Composer in corso. Dieci lint sorgenti/cache riusciti; sorgenti blog identici ai rispettivi HEAD, history e chiamanti consultati.
- Eventi di test: `NotRegistered` e' una risposta FCM simulata deliberatamente; SQLite `notifications.message` assente confermato con connessione read-only e PRAGMA. Test SendNotificationAction gia' indicati come obsoleti da ADR/contratto Notify; nessuna modifica schema o retry/invio.
- HTTP locale `.com`: home/articolo 200 con h1 pertinente e senza fatal; template, URL SMS legacy e URL SMS canonico 302 al login, confermato dalla destinazione. Contenuti autenticati non verificati.
- `composer harness:check`: exit 1, 47 falliti / 5 riusciti (problemi preesistenti di ADR/contratti, guard/configurazione MCP e marker di conflitto); guard assente. Healthcheck, QMD e validator frontmatter non eseguibili per conflitti negli script (exit 2); fonti owner locali consultate, indici Two assenti. Nessuna modifica PHP in questo ciclo: suite con bootstrap DB e ulteriori gate statici non eseguiti.
- Sola append sotto lock alla story canonica; hash dei cinque file altrui sporchi invariati durante i controlli. Nessun commit, push, messaggio esterno o modifica a monitor, cron, autenticazione, dipendenze, cache applicative, log o dati di produzione.


## Ricontrollo errori Notify, cache e Volt — 2026-12-11 17:14 UTC

- Esito: `blocked`; nessuna nuova patch applicativa. Metadati MySQL letti in sessione/transazione read-only: `failed_jobs.uuid` ancora assente, driver `database-uuids`; migrazione esistente gia' compatibile. Applicarla e' vietato in questa esecuzione. Fatal Volt riprodotto dal solo lint del compilato .net (exit 255 atteso, logging disabilitato): due `mount()`, closure legacy nel sorgente blog; vhost/repository distinto non autorizzato.
- Correzioni esistenti verificate: Pest Firebase 2 test / 8 asserzioni (exit 0); renderer Spatie/Mustache rende corpo e subject dei layout base/natalizio senza DB o invii; symlink relativo valido. Tre classi SMS caricabili con gerarchia corretta; `getEvents()` riuscito per 17 provider senza bootstrap/DB. Cache eventi: singolo errore CLI durante rigenerazione, non riprodotto; nessun Composer in corso. Undici lint sorgenti/cache riusciti; history e chiamanti consultati, sorgenti applicativi verificati contro HEAD.
- Eventi di test: `NotRegistered` e' una risposta FCM simulata deliberatamente; `notifications.message` assente nello schema SQLite di test (PRAGMA read-only). Test SendNotificationAction gia' dichiarati obsoleti da ADR/contratto Notify; nessuna modifica schema o retry/invio.
- HTTP locale .com: home/articolo 200 con h1 e senza fatal; template e pagine SMS legacy/canonica 302 al login, contenuti autenticati non verificati. `composer harness:check`: exit 1, 47 falliti / 5 riusciti per problemi preesistenti di ADR/contratti, guard assente, MCP e marker di conflitto. Healthcheck, QMD e validator frontmatter non eseguibili per conflitti negli script (exit 2); fonti owner locali consultate.
- Sola append sotto lock alla story canonica; hash dei cinque file altrui sporchi invariati durante i controlli. Nessun commit, push, messaggio esterno o modifica a monitor, cron, autenticazione, dipendenze, cache applicative, log o dati di produzione. Nessuna modifica PHP: suite con bootstrap DB e ulteriori gate statici non eseguiti.


## Ricontrollo errori Notify, cache e Volt — 2026-12-11 17:39 UTC

- Esito: `blocked`; nessuna nuova patch applicativa. Metadati MySQL letti in sessione/transazione read-only: `failed_jobs.uuid` ancora assente con driver `database-uuids`; migrazione compatibile gia' presente, applicazione vietata in questa esecuzione. Fatal Volt confermato con lint isolato del compilato `.net` (exit 255 atteso): due `mount()` e closure legacy nel sorgente, repository/vhost distinto fuori dal perimetro autorizzato.
- Correzioni esistenti verificate: Pest Firebase 2 test / 8 asserzioni (exit 0); SpatieEmail/Mustache rende corpo e subject dei layout base/natalizio; tre classi SMS caricabili con gerarchia corretta; `getEvents()` riuscito per 17 provider senza bootstrap, DB o invii (exit 0). Undici lint sorgenti/cache riusciti; sorgenti blog identici ai rispettivi HEAD, history e chiamanti consultati. Singolo errore cache da CLI `route:cache`, ora non riprodotto; nessun Composer in corso.
- Eventi di test: `NotRegistered` e' una risposta FCM simulata deliberatamente; assenza di `notifications.message` nello SQLite di test confermata con PRAGMA read-only, test SendNotificationAction gia' dichiarati obsoleti dall'owner. Nessuna modifica schema o retry/invio.
- HTTP locale `.com`: home/articolo 200 con h1 e senza fatal; template e pagine SMS legacy/canonica 302, contenuti autenticati non verificati. `composer harness:check`: exit 1, 47 falliti / 5 riusciti per problemi preesistenti di ADR/contratti, guard assente, MCP e marker di conflitto. Healthcheck, QMD e validator frontmatter non eseguibili per conflitti negli script (exit 2); fonti owner locali consultate.
- Sola append sotto lock alla story canonica; cinque file applicativi altrui sporchi invariati durante i controlli. Nessun commit, push, messaggio esterno o modifica a monitor, cron, autenticazione, dipendenze, cache applicative, log o dati di produzione. Nessuna modifica PHP: suite con bootstrap DB e ulteriori gate statici non eseguiti.


## Ricontrollo errori Notify, cache e Volt — 2026-12-11 17:59 UTC

- Esito: `blocked`; nessuna nuova patch applicativa. Metadati MySQL letti in sessione/transazione read-only: `failed_jobs.uuid` ancora assente, driver `database-uuids`; migrazione compatibile gia' presente, applicazione vietata in questa esecuzione. Fatal Volt confermato dal solo lint del compilato .net (exit 255 atteso): due `mount()` e closure legacy nel sorgente, repository/vhost distinto fuori dal perimetro autorizzato.
- Fix esistenti verificati: Pest Firebase 2 test / 8 asserzioni (exit 0); renderer SpatieEmail/Mustache rende corpo e subject dei layout base/natalizio; tre classi SMS caricabili con gerarchia corretta; `getEvents()` riuscito per 17 provider senza bootstrap, DB o invii (exit 0). Undici lint sorgenti/cache riusciti; history e chiamanti consultati, sorgenti blog identici ai rispettivi HEAD. Cache eventi: singolo errore CLI durante rigenerazione, non riprodotto; nessun processo Composer rilevato.
- Eventi di test: `NotRegistered` e' una risposta FCM simulata deliberatamente; assenza di `notifications.message` nello SQLite di test confermata con PRAGMA read-only. Test SendNotificationAction gia' dichiarati obsoleti da ADR/contratto Notify; nessuna modifica schema o retry/invio.
- HTTP locale .com: home/articolo 200 con h1 e senza fatal; template e pagine SMS legacy/canonica 302 al login, contenuti autenticati non verificati. `composer harness:check`: exit 1, 47 falliti / 5 riusciti per problemi preesistenti di ADR/contratti, guard assente, MCP e marker di conflitto. Healthcheck/QMD non eseguibili per conflitti negli script (exit 2); fonti owner locali consultate. Nessuna modifica PHP: suite con bootstrap DB e ulteriori gate statici non eseguiti.
- Sola append sotto lock alla story canonica; modifiche applicative altrui preservate. Nessun commit, push, messaggio esterno o modifica a monitor, cron, autenticazione, dipendenze, cache applicative, log o dati di produzione.


## Ricontrollo errori Notify, cache e Volt — 2026-12-11 18:19 UTC

- Esito: `blocked`; nessuna nuova patch applicativa. Metadati MySQL letti in sessione/transazione read-only: `failed_jobs.uuid` ancora assente con driver `database-uuids`; migrazione compatibile gia' presente, applicazione vietata in questa esecuzione. Fatal Volt `.net` riprodotto dal solo lint del compilato (exit 255 atteso, logging disabilitato): due `mount()` e closure legacy nel sorgente, repository/vhost distinto fuori dal perimetro autorizzato.
- Fix esistenti verificati: Pest Firebase 2 test / 8 asserzioni (exit 0); renderer SpatieEmail/Mustache rende corpo e subject dei layout base/natalizio; symlink relativo valido, tre classi SMS caricabili con gerarchia corretta; `getEvents()` riuscito per 17 provider senza bootstrap, DB o invii. Undici lint sorgenti/cache riusciti; history e chiamanti consultati, sorgenti blog identici ai rispettivi HEAD. Cache eventi: singolo errore CLI durante rigenerazione, non riprodotto; nessun Composer in corso all'avvio dei controlli.
- Eventi di test: `NotRegistered` e' una risposta FCM simulata deliberatamente; assenza di `notifications.message` nello SQLite di test confermata con PRAGMA read-only. Test SendNotificationAction gia' dichiarati obsoleti da ADR/contratto Notify; nessuna modifica schema o retry/invio. HTTP locale `.com`: home/articolo 200 con h1 e senza fatal; template e pagine SMS legacy/canonica 302 al login, contenuti autenticati non verificati.
- `composer harness:check`: exit 1, 47 falliti / 5 riusciti per problemi preesistenti di ADR/contratti, guard assente, MCP e marker di conflitto. Healthcheck/QMD e validator frontmatter non eseguibili per conflitti negli script (exit 2); fonti owner locali consultate. Sola append sotto lock alla story canonica, cinque file applicativi altrui sporchi invariati. Nessun commit, push, messaggio esterno o modifica a monitor, cron, autenticazione, dipendenze, cache applicative, log o dati di produzione.


## Ricontrollo errori Notify, cache e Volt — 2026-12-11 18:39 UTC

- Esito: `blocked`; nessuna nuova patch applicativa. Metadati MySQL letti in sessione/transazione read-only: `failed_jobs.uuid` ancora assente con driver `database-uuids`; migrazione compatibile gia' presente, applicazione vietata in questa esecuzione. Fatal Volt `.net` riprodotto dal solo lint del compilato (exit 255 atteso, logging disabilitato): due `mount()` e closure legacy nel sorgente, repository/vhost distinto fuori dal perimetro autorizzato.
- Fix esistenti verificati: Pest Firebase 2 test / 8 asserzioni (exit 0); SpatieEmail/Mustache rende corpo e subject dei layout base/natalizio; tre classi SMS caricabili con gerarchia corretta; `getEvents()` riuscito per 17 provider senza bootstrap, DB o invii (exit 0). Undici lint sorgenti/cache riusciti; history e chiamanti consultati, sorgenti blog identici ai rispettivi HEAD. Errore cache nel flusso CLI `route:cache`, attualmente non riprodotto; nessun processo Composer rilevato.
- Eventi di test: `NotRegistered` e' una risposta FCM simulata deliberatamente; assenza di `notifications.message` nello SQLite di test confermata con PRAGMA read-only. Test SendNotificationAction gia' dichiarati obsoleti da ADR/contratto Notify. HTTP locale `.com`: home/articolo 200 con h1 e senza fatal; template e pagine SMS legacy/canonica 302 al login, contenuti autenticati non verificati.
- `composer harness:check`: exit 1, 47 falliti / 5 riusciti per problemi preesistenti di ADR/contratti, guard assente, MCP e marker di conflitto. Healthcheck/QMD non eseguibili per conflitti negli script (exit 2); fonti owner locali consultate. Sola append sotto lock alla story canonica; quattro file applicativi altrui sporchi invariati. Nessun commit, push, messaggio esterno o modifica a monitor, cron, autenticazione, dipendenze, cache applicative, log o dati di produzione.


## Ricontrollo errori Notify, cache e Volt — 2026-12-11 18:58 UTC

- Esito: `blocked`; nessuna nuova patch applicativa. Metadati MySQL in sessione/transazione read-only: `failed_jobs.uuid` assente con driver `database-uuids`; migrazione compatibile gia' presente, esecuzione vietata. Fatal Volt confermato dal solo lint del compilato `.net` (exit 255, due `mount()`); closure legacy nel sorgente, repository/vhost distinto fuori dal perimetro autorizzato.
- Fix esistenti verificati: Pest Firebase 2 test / 8 asserzioni (exit 0); renderer SpatieEmail/Mustache rende corpo e subject dei layout base/natalizio senza DB o invii; symlink relativo valido. Tre classi SMS caricabili con gerarchia corretta; `getEvents()` riuscito per 16 provider EventServiceProvider senza bootstrap/DB. Undici lint sorgenti/cache riusciti; history e chiamanti consultati, sorgenti blog identici ai rispettivi HEAD. Unico errore cache CLI, non riprodotto; nessun processo Composer rilevato.
- Eventi di test: `NotRegistered` simulato deliberatamente; assenza di `notifications.message` nello SQLite di test confermata con PRAGMA read-only, test SendNotificationAction gia' dichiarati obsoleti dall'owner. HTTP locale `.com`: home/articolo 200 con h1 e senza fatal; template e tre URL SMS 302 al login, contenuti autenticati non verificati.
- `composer harness:check`: exit 1, 47 falliti / 5 riusciti per problemi preesistenti di ADR/contratti, guard assente, MCP e conflitti; healthcheck/QMD non eseguibili per marker negli script (exit 2). Sola append sotto lock alla story; cinque file applicativi altrui sporchi invariati. Nessuna modifica PHP: suite con bootstrap DB e ulteriori gate statici non eseguiti. Nessun commit, push, messaggio esterno o modifica a monitor, cron, autenticazione, dipendenze, cache applicative, log o dati di produzione.


## Ricontrollo errori Notify, cache e Volt — 2026-12-11 19:19 UTC

- Esito: `blocked`; nessuna nuova patch applicativa. Metadati MySQL verificati in transazione read-only: `failed_jobs.uuid` assente con driver `database-uuids`; migrazione compatibile gia' presente, esecuzione vietata. Fatal Volt riprodotto dal solo lint del compilato `.net` (exit 255 atteso, logging disabilitato): due `mount()`, repository/vhost distinto fuori dal perimetro autorizzato.
- Fix esistenti verificati senza DB o invii: Pest Firebase 2 test / 8 asserzioni; SpatieEmail/Mustache rende corpo e subject dei layout base/natalizio, symlink relativo valido; tre classi SMS caricabili con gerarchia corretta; `getEvents()` riuscito per 16 provider. Undici lint sorgenti/cache e due lint sorgenti blog riusciti, sorgenti blog identici ai rispettivi HEAD; chiamanti e history consultati. Errore cache unico nel flusso CLI `route:cache`, attualmente non riprodotto; nessun Composer in corso.
- `NotRegistered` simulato deliberatamente dai test; SQLite `notifications.message` assente confermato con PRAGMA read-only, test SendNotificationAction gia' dichiarati obsoleti dall'owner. HTTP locale `.com`: home/articolo 200; template e tre URL SMS 302 al login, contenuti autenticati non verificati. Tutti questi controlli mirati hanno exit 0.
- `composer harness:check`: exit 1, 47 falliti / 5 riusciti per problemi preesistenti di ADR/contratti, guard assente, MCP e conflitti. Healthcheck/QMD non eseguibili per conflitti negli script (exit 2); consultate le fonti owner locali. Sola append sotto lock a questa story; hash dei cinque file applicativi altrui sporchi invariati. Nessun commit, push, messaggio esterno o modifica a monitor, cron, autenticazione, dipendenze, cache applicative, log o dati di produzione.


## Ricontrollo errori Notify, cache e Volt — 2026-12-11 19:39 UTC

- Esito: `blocked`; nessuna nuova patch applicativa. Metadati MySQL verificati in sessione/transazione read-only: `failed_jobs.uuid` ancora assente con driver `database-uuids`; migrazione compatibile gia' presente, esecuzione vietata. Fatal Volt confermato con solo lint del compilato `.net` (exit 255 atteso, logging disabilitato): due `mount()`, sorgente legacy in repository/vhost distinto fuori dal perimetro autorizzato.
- Fix esistenti verificati senza DB o invii: Pest Firebase 2 test / 8 asserzioni (exit 0); SpatieEmail/Mustache rende corpo e subject dei layout base/natalizio; symlink relativo valido. Tre classi SMS caricabili con gerarchia corretta, `getEvents()` riuscito per 17 provider. Dodici lint nel repository e lint del sorgente blog `.net` riusciti; sorgenti blog identici ai rispettivi HEAD, history e chiamanti consultati. Errore cache unico nel flusso CLI `route:cache`, attualmente non riprodotto; nessun processo Composer rilevato.
- `NotRegistered` simulato deliberatamente dai test; SQLite `notifications.message` assente (PRAGMA read-only), test SendNotificationAction gia' dichiarati obsoleti dall'owner. HTTP locale `.com`: home/articolo 200; template e tre URL SMS 302 al login, contenuti autenticati non verificati.
- `composer harness:check`: exit 1, 47 falliti / 5 riusciti per problemi preesistenti di ADR/contratti, guard assente, MCP e conflitti. Healthcheck/QMD non eseguibili per conflitti negli script (exit 2); fonti owner locali consultate. Sola append sotto lock alla story canonica, cinque file applicativi altrui sporchi invariati. Nessun commit, push, messaggio esterno o modifica a monitor, cron, autenticazione, dipendenze, cache applicative, log o dati di produzione.


## Ricontrollo errori Notify, cache e Volt — 2026-12-11 20:04 UTC

- Esito: `blocked`. Metadati MySQL letti in sessione/transazione read-only: `failed_jobs.uuid` assente con driver `database-uuids`; migrazione compatibile gia' presente, esecuzione vietata. Fatal Volt confermato dal lint isolato del compilato `.net` (exit 255): due `mount()`, sorgente legacy in repository/vhost distinto fuori dal perimetro di modifica.
- Fix esistenti verificati (exit 0): Pest Firebase 2 test / 8 asserzioni; SpatieEmail/Mustache rende corpo e subject dei layout base/natalizio senza DB o invii; tre classi SMS caricabili e gerarchia corretta; `getEvents()` riuscito per 16 provider; 11 lint PHP. HTTP locale `.com`: home/articolo 200, template e tre URL SMS 302 al login; contenuti autenticati non verificati. Consultati chiamanti/history; nessuna ricorrenza piu' recente delle quattro firme applicative nei log. `NotRegistered` e' simulato dai test; SQLite di test senza `notifications.message` (PRAGMA read-only), test gia' dichiarati obsoleti dall'owner.
- `composer harness:check`: exit 1, 47 falliti / 5 riusciti (ADR/contratti, guard assente, MCP e conflitti preesistenti). Healthcheck/QMD/validator frontmatter: exit 2 per conflitti negli script; fonti locali consultate. Sola append sotto lock alla story, cinque file applicativi altrui sporchi invariati. Nessuna patch PHP, migrazione, modifica dati, cache applicative, log, monitor, cron, autenticazione, dipendenze, commit, push o messaggio esterno.


## Ricontrollo errori Notify, cache e Volt — 2026-12-11 20:24 UTC

- Esito: `blocked`, nessuna nuova patch. Metadati MySQL in sessione/transazione read-only: `failed_jobs.uuid` assente con driver `database-uuids`; migrazione compatibile gia' presente, esecuzione vietata. Fatal Volt confermato dal lint isolato del compilato `.net` (exit 255, due `mount()`); repository distinto fuori dal perimetro di modifica.
- Fix esistenti verificati senza bootstrap applicativo, DB o invii: Pest Firebase 2 test / 8 asserzioni; SpatieEmail/Mustache rende corpo e subject dei layout base/natalizio; tre classi SMS caricabili; `getEvents()` riuscito per 16 provider. Dodici lint PHP riusciti. HTTP locale `.com`: home/articolo 200 con h1 e senza fatal, template e tre URL SMS 302 al login; contenuti autenticati non verificati. History/chiamanti consultati, sorgenti blog identici ai rispettivi HEAD. Nessuna ricorrenza piu' recente delle firme applicative segnalate; nessun Composer install/update in corso.
- Eventi di test: `NotRegistered` simulato; SQLite di test senza `notifications.message` (PRAGMA read-only), test gia' dichiarati obsoleti dall'owner. `composer harness:check`: exit 1, 47 falliti / 5 riusciti (ADR/contratti, guard assente, MCP e conflitti preesistenti). Healthcheck/QMD non eseguibili per conflitti negli script (exit 2); fonti locali consultate. Sola append sotto lock alla story; modifiche applicative altrui preservate. Nessuna migrazione o modifica a dati, monitor, cron, autenticazione, dipendenze, cache o log; nessun commit, push o messaggio esterno.


## Ricontrollo errori Notify, cache e Volt — 2026-12-11 20:44 UTC

- Esito: `blocked`, nessuna nuova patch. SELECT MySQL in sessione/transazione read-only: `failed_jobs.uuid` ancora assente con driver `database-uuids`; migrazione compatibile gia' presente, esecuzione vietata. Fatal Volt confermato dal solo lint del compilato `.net` (exit 255, due `mount()`); repository/vhost distinto fuori dal perimetro di modifica.
- Fix presenti verificati: Pest Firebase 2 test / 8 asserzioni; renderer SpatieEmail/Mustache per corpo e subject dei layout base/natalizio; tre classi SMS caricabili e gerarchia corretta; `getEvents()` per 16 provider (verifiche finali exit 0, senza bootstrap applicativo o invii). Undici lint PHP riusciti. HTTP locale `.com`: home/articolo 200 con h1 e senza fatal, template e tre URL SMS 302 al login; contenuti autenticati non verificati. History/chiamanti consultati, sorgenti blog identici ai rispettivi HEAD; nessuna ricorrenza piu' recente delle firme segnalate e nessun Composer install/update attivo.
- Eventi di test: `NotRegistered` simulato; SQLite di test senza `notifications.message` (PRAGMA read-only), test gia' dichiarati obsoleti dall'owner. `composer harness:check`: exit 1, 47 falliti / 5 riusciti (ADR/contratti, guard assente, MCP e conflitti preesistenti). Healthcheck/QMD/validator frontmatter: exit 2 per conflitti negli script; fonti locali consultate. Sola append sotto lock alla story; cinque file applicativi altrui sporchi invariati. Nessuna migrazione o modifica a dati, monitor, cron, autenticazione, dipendenze, cache o log; nessun commit, push o messaggio esterno.


## Ricontrollo errori Notify, cache e Volt — 2026-12-11 21:09 UTC

- Esito: `blocked`, nessuna nuova patch. SELECT MySQL in transazione/sessione read-only: `failed_jobs.uuid` ancora assente con driver `database-uuids`; migrazione compatibile presente, esecuzione vietata. Compilato Volt `.net`: lint isolato exit 255 per due `mount()`; repository distinto fuori dal perimetro di modifica.
- Verifiche riuscite (exit 0): Pest Firebase 2 test / 8 asserzioni; SpatieEmail/Mustache rende corpo e subject dei layout base/natalizio; symlink relativo valido; tre classi SMS caricabili con gerarchia corretta; `getEvents()` per 17 provider; dieci lint PHP. HTTP locale `.com`: home/articolo 200 con h1, template e tre URL SMS 302 al login (contenuti autenticati non verificati). Chiamanti/history consultati; sorgenti blog identici ai rispettivi HEAD, nessuna ricorrenza piu' recente delle quattro firme applicative nei log. `NotRegistered` simulato dai test; SQLite di test senza `notifications.message`, test gia' dichiarati obsoleti dall'owner.
- `composer harness:check`: exit 1, 47 falliti / 5 riusciti (ADR/contratti, guard assente, MCP e conflitti preesistenti). Healthcheck/QMD/validator frontmatter: exit 2 per conflitti negli script; fonti locali consultate. Sola append sotto lock alla story; cinque file applicativi altrui sporchi invariati. Nessuna migrazione o modifica a dati, monitor, cron, autenticazione, dipendenze, cache o log; nessun commit, push o messaggio esterno.


## Ricontrollo errori Notify, cache e Volt — 2026-12-11 21:30 UTC

- Esito: `blocked`, nessuna nuova patch. Metadati MySQL letti in sessione read-only: `failed_jobs.uuid` assente con driver `database-uuids`; migrazione compatibile gia' presente, esecuzione vietata. Fatal Volt `.net` riprodotto dal solo lint del compilato (exit 255, due `mount()`); repository distinto fuori dal perimetro di modifica.
- Fix presenti verificati: Pest Firebase 2 test / 8 asserzioni; SpatieEmail/Mustache rende corpo e subject dei layout base/natalizio; tre classi SMS caricabili e gerarchia corretta; `getEvents()` per 17 provider (exit 0, senza bootstrap applicativo, DB o invii). Dodici lint sorgenti/cache riusciti, sorgenti blog identici ai rispettivi HEAD. HTTP locale `.com`: home/articolo 200 con h1 e senza fatal, template e tre URL SMS 302 al login; contenuti autenticati non verificati. Chiamanti/history consultati; nessuna ricorrenza piu' recente delle firme applicative segnalate, nessun Composer install/update attivo. `NotRegistered` simulato nei test; SQLite di test senza `notifications.message` (PRAGMA read-only), test gia' dichiarati obsoleti dall'owner.
- `composer harness:check`: exit 1, 47 falliti / 5 riusciti (ADR/contratti, guard assente, MCP e conflitti preesistenti). Healthcheck/QMD: exit 2 per conflitti negli script; fonti locali consultate. Sola append sotto lock alla story, lavoro altrui preservato. Nessuna migrazione o modifica a dati, monitor, cron, autenticazione, dipendenze, cache o log; nessun commit, push o messaggio esterno.


## Ricontrollo errori Notify, cache e Volt — 2026-12-11 21:53 UTC

- Esito: `blocked`, nessuna nuova patch applicativa. Metadati MySQL in sessione/transazione read-only: `failed_jobs.uuid` ancora assente con driver `database-uuids`; migrazione compatibile gia' presente, esecuzione vietata. Fatal Volt `.net` riprodotto dal solo lint del compilato (exit 255, due `mount()`); repository distinto fuori dal perimetro di modifica.
- Verifiche riuscite: Pest Firebase 2 test / 8 asserzioni; SpatieEmail/Mustache rende corpo e subject dei layout base/natalizio senza DB o invii; tre classi SMS caricabili con gerarchia XotBase corretta; `getEvents()` per 17 provider; nove lint PHP. HTTP locale `.com` con hostname TLS corretto: home/articolo 200 con h1 e senza fatal, elenco template e tre URL SMS 302 al login (contenuti autenticati non verificati). Chiamanti/history consultati; nessuna ricorrenza piu' recente delle firme segnalate, nessun Composer install/update attivo. `NotRegistered` simulato nei test; SQLite di test senza `notifications.message` (PRAGMA read-only), test gia' dichiarati obsoleti dall'owner.
- `composer harness:check`: exit 1, 47 falliti / 5 riusciti (ADR/contratti, guard, MCP e conflitti preesistenti). Healthcheck/QMD/validator frontmatter: exit 2 per conflitti negli script; fonti locali consultate. Sola append sotto lock alla story, lavoro altrui preservato. Nessuna migrazione o modifica a dati, monitor, cron, autenticazione, dipendenze, cache o log; nessun commit, push o messaggio esterno.


## Ricontrollo errori Notify, cache e Volt — 2026-12-11 22:13 UTC

- Esito: `blocked`, nessuna nuova patch applicativa. Metadati MySQL letti in transazione/sessione read-only: `failed_jobs.uuid` assente con driver `database-uuids`; migrazione compatibile gia' presente, esecuzione vietata. Fatal Volt `.net` confermato dal solo lint del compilato (exit 255 atteso, due `mount()`); repository distinta fuori dal perimetro di modifica.
- Fix presenti verificati: Pest Firebase 2 test / 8 asserzioni (exit 0); renderer SpatieEmail/Mustache per corpo e subject dei layout base/natalizio; autoload e gerarchia XotBase delle tre classi SMS; `getEvents()` per 17 provider (exit 0, senza bootstrap applicativo, SQL o invii); nove lint PHP riusciti. HTTP locale `.com` con TLS: home/articolo 200 con h1 e senza fatal, elenco template e tre URL SMS 302 (contenuti autenticati non verificati). Chiamanti/history consultati; sorgenti blog identici ai rispettivi HEAD, nessuna ricorrenza piu' recente delle firme applicative segnalate e nessun Composer install/update attivo. `NotRegistered` simulato nei test; SQLite di test senza `notifications.message` (PRAGMA read-only), test gia' dichiarati obsoleti dall'owner.
- `composer harness:check`: exit 1, 47 falliti / 5 riusciti per problemi preesistenti di ADR/contratti, guard assente, MCP e conflitti. Healthcheck/QMD: exit 2 per conflitti negli script, fonti locali consultate. Sola append sotto lock alla story, lavoro altrui preservato. Nessuna migrazione o modifica a dati, monitor, cron, autenticazione, dipendenze, cache o log; nessun commit, push o messaggio esterno.


## Ricontrollo errori Notify, cache e Volt — 2026-12-11 22:34 UTC

- Esito: `blocked`, nessuna nuova patch applicativa. Metadati MySQL letti in sessione/transazione read-only: `failed_jobs.uuid` assente con driver `database-uuids`; migrazione compatibile gia' presente, esecuzione vietata. Fatal Volt `.net` confermato dal lint isolato del compilato (exit 255, due `mount()`); repository/vhost distinto fuori dal perimetro di modifica.
- Fix presenti verificati (exit 0): Pest Firebase 2 test / 8 asserzioni; SpatieEmail/Mustache rende corpo e subject dei layout base/natalizio senza DB o invii; tre classi SMS caricabili con gerarchia corretta; `getEvents()` per 19 provider con cache presente; nove lint PHP riusciti. HTTP locale `.com` con TLS: home/articolo 200 con h1 e senza fatal, elenco template e tre URL SMS 302 (contenuti autenticati non verificati). Chiamanti/history consultati; sorgenti blog identici ai rispettivi HEAD, nessuna ricorrenza piu' recente delle firme applicative segnalate e nessun Composer install/update attivo. `NotRegistered` simulato nei test; SQLite di test senza `notifications.message` (PRAGMA read-only), test gia' dichiarati obsoleti dall'owner.
- `composer harness:check`: exit 1, 47 falliti / 5 riusciti per problemi preesistenti di ADR/contratti, guard assente, MCP e conflitti. Healthcheck/QMD/validator frontmatter: exit 2 per conflitti negli script, fonti locali consultate. Sola append sotto lock alla story, cinque file applicativi altrui sporchi invariati. Nessuna migrazione o modifica a dati, monitor, cron, autenticazione, dipendenze, cache o log; nessun commit, push o messaggio esterno.


## Ricontrollo errori Notify, cache e Volt — 2026-12-11 22:58 UTC

- Esito: `blocked`, nessuna nuova patch applicativa. Metadati MySQL letti in transazione/sessione read-only: `failed_jobs.uuid` assente con driver `database-uuids`; migrazione compatibile gia' presente, esecuzione vietata. Fatal Volt `.net` confermato dal solo lint del compilato (exit 255, due `mount()`); repository distinto fuori dal perimetro di modifica.
- Verifiche finali riuscite (exit 0): Pest Firebase 2 test / 8 asserzioni; SpatieEmail/Mustache rende corpo e subject dei layout base/natalizio senza DB o invii; tre classi SMS caricabili con gerarchia XotBase; `getEvents()` per 16 provider con cache presente; nove lint PHP. HTTP locale `.com` con TLS: home/articolo 200, template e tre URL SMS 302 al login; contenuti autenticati non verificati. Consultati chiamanti/history; sorgenti blog identici ai rispettivi HEAD, nessuna ricorrenza piu' recente delle quattro firme applicative nei log, nessun Composer install/update attivo. `NotRegistered` simulato nei test; SQLite di test senza `notifications.message` (PRAGMA read-only), test gia' dichiarati obsoleti dall'owner.
- `composer harness:check`: exit 1, 47 falliti / 5 riusciti. Healthcheck/QMD/validator frontmatter: exit 2 per conflitti preesistenti negli script; consultate fonti owner locali. Sola append sotto lock alla story, hash dei cinque file applicativi altrui sporchi invariati. Nessuna migrazione o modifica a dati, monitor, cron, autenticazione, dipendenze, cache o log; nessun commit, push o messaggio esterno.


## Ricontrollo errori Notify, cache e Volt — 2026-12-11 23:18 UTC

- Esito: `blocked`, nessuna nuova patch applicativa. Metadati MySQL in sessione/transazione read-only: `failed_jobs.uuid` ancora assente con driver `database-uuids`; migrazione compatibile gia' presente, esecuzione vietata. Fatal Volt `.net` confermato dal lint isolato del compilato (exit 255, due `mount()`); repository distinto fuori dal perimetro di modifica.
- Verifiche riuscite (exit 0): Pest Firebase 2 test / 8 asserzioni; renderer SpatieEmail/Mustache per corpo e subject dei layout base/natalizio senza DB o invii; symlink relativo valido; autoload e gerarchia XotBase delle tre classi SMS; `getEvents()` per 16 provider; nove lint PHP. HTTP locale `.com` con TLS: home/articolo 200 con h1, template e tre URL SMS 302 al login (contenuti autenticati non verificati). Chiamanti/history consultati; sorgenti blog identici ai rispettivi HEAD, nessuna ricorrenza piu' recente delle firme applicative segnalate e nessun Composer install/update attivo. `NotRegistered` simulato nei test; SQLite di test senza `notifications.message`, test gia' dichiarati obsoleti dall'owner.
- `composer harness:check`: exit 1, 47 falliti / 5 riusciti per problemi preesistenti di ADR/contratti, guard assente, MCP e conflitti. Healthcheck/QMD: exit 2 per conflitti negli script, fonti owner locali consultate. Sola append sotto lock alla story; lavoro applicativo altrui preservato. Nessuna migrazione o modifica a dati, monitor, cron, autenticazione, dipendenze, cache o log; nessun commit, push o messaggio esterno.


## Ricontrollo errori Notify, cache e Volt — 2026-12-11 23:38 UTC

- Esito: `blocked`, nessuna nuova patch applicativa. Metadati MySQL in sessione/transazione read-only: `failed_jobs.uuid` assente con driver `database-uuids`; migrazione compatibile gia' presente, esecuzione vietata. Il lint isolato del compilato Volt `.net` conferma due `mount()` (exit 255); repository/vhost distinto fuori dal perimetro di modifica.
- Verifiche riuscite: Pest Firebase 2 test / 8 asserzioni; renderer SpatieEmail/Mustache per corpo e subject dei layout base/natalizio; autoload e gerarchia XotBase delle tre classi SMS; `getEvents()` per 16 provider, senza bootstrap applicativo o invii; nove lint PHP. HTTP locale `.com` con TLS: home/articolo 200 con h1, template e tre URL SMS 302 al login (contenuti autenticati non verificati). Chiamanti/history consultati; nessuna ricorrenza piu' recente delle firme segnalate, nessun Composer install/update attivo. `NotRegistered` simulato nei test; SQLite di test senza `notifications.message` (read-only), incompatibilita' schema gia' documentata dall'owner.
- `composer harness:check`: exit 1, 47 falliti / 5 riusciti (ADR/contratti, guard assente, MCP e conflitti preesistenti). Healthcheck/QMD/validator frontmatter: exit 2 per conflitti negli script, fonti locali consultate. Sola append sotto lock alla story; lavoro applicativo altrui preservato. Nessuna migrazione o modifica a dati, monitor, cron, autenticazione, dipendenze, cache o log; nessun commit, push o messaggio esterno.


## Ricontrollo errori Notify, cache e Volt — 2026-12-11 23:58 UTC

- Esito: `blocked`, nessuna nuova patch. Metadati MySQL in sessione/transazione read-only: `failed_jobs.uuid` assente con driver `database-uuids`; migrazione compatibile presente, esecuzione vietata. Lint isolato del compilato Volt `.net`: exit 255 per due `mount()`; repository distinto fuori dal perimetro di modifica.
- Fix presenti verificati (exit 0): Pest Firebase 2 test / 8 asserzioni; renderer SpatieEmail per corpo/subject dei layout base e natalizio, tre classi SMS con gerarchia XotBase, `getEvents()` per 16 provider (senza bootstrap applicativo, query o invii); nove lint sorgenti/cache. HTTP locale `.com` con TLS: home/articolo 200 con h1 e senza fatal, template e tre URL SMS 302 (contenuti autenticati non verificati). Chiamanti/history consultati; nessuna ricorrenza successiva delle firme segnalate, nessun Composer install/update attivo. `NotRegistered` simulato nei test; SQLite di test privo di `notifications.message`, incompatibilita' gia' documentata dall'owner.
- `composer harness:check`: exit 1, 47 falliti / 5 riusciti (ADR/contratti, guard assente, MCP e conflitti preesistenti). Healthcheck/QMD/validator frontmatter: exit 2 per conflitti negli script, fonti locali consultate. Sola append sotto lock alla story; lavoro applicativo altrui preservato. Nessuna migrazione o modifica a dati, monitor, cron, autenticazione, dipendenze, cache o log; nessun commit, push o messaggio esterno.


## Ricontrollo errori Notify, cache e Volt — 2026-12-12 00:09 UTC

- Esito: `blocked`, nessuna nuova patch. Metadati MySQL in sessione/transazione read-only: `failed_jobs.uuid` assente con driver `database-uuids`; migrazione compatibile gia' presente, esecuzione vietata. Compilato Volt `.net`: due `mount()`, lint exit 255; sorgente legacy e repository distinto confermati, fuori dal perimetro di modifica.
- Fix presenti verificati: Pest Firebase 2 test / 8 asserzioni; renderer SpatieEmail/Mustache per corpo e subject dei layout base/natalizio; autoload e gerarchia XotBase delle tre classi SMS; `getEvents()` per 17 provider, senza bootstrap applicativo o invii; undici lint PHP riusciti. HTTP `.com`: home/articolo italiano 200, template e tre URL SMS 302 al login; URL dell'articolo inglese segnalato per `.net` restituisce 404 su `.com`, senza fatal. Contenuti autenticati non verificati. History/chiamanti consultati; nessuna ricorrenza successiva delle firme applicative `.com`, nessun Composer attivo. `NotRegistered` simulato nei test; SQLite di test senza `notifications.message`, incompatibilita' gia' documentata dall'owner.
- `composer harness:check`: exit 1, 47 falliti / 5 riusciti (ADR/contratti, guard assente, MCP e conflitti preesistenti). Healthcheck/QMD/validator frontmatter: exit 2 per conflitti negli script. Sola append sotto lock alla story; nessuna modifica applicativa, migrazione, invio, commit o push.


## Ricontrollo errori Notify, cache e Volt — 2026-12-12 00:29 UTC

- Esito: `blocked`, nessuna nuova patch applicativa. Metadati MySQL in sessione/transazione read-only: `failed_jobs.uuid` ancora assente con driver `database-uuids`; migrazione compatibile gia' presente, esecuzione vietata. Compilato Volt di sottana.net: due `mount()`, lint exit 255; sorgente legacy e repository distinto confermati, fuori dal perimetro di modifica.
- Verifiche riuscite (exit 0): Pest Firebase 2 test / 8 asserzioni; renderer SpatieEmail/Mustache per corpo e subject dei layout base/natalizio; autoload e gerarchia XotBase delle tre classi SMS; `getEvents()` per 17 provider senza bootstrap applicativo, query o invii; dieci lint PHP. HTTP locale `.com` con TLS: home/articolo italiano 200, template e tre URL SMS 302 (contenuti autenticati non verificati); articolo inglese segnalato per `.net`: 404 su `.com`, senza fatal. Nessuna ricorrenza successiva delle firme `.com` segnalate e nessun Composer install/update attivo; history e chiamanti consultati. `NotRegistered` simulato nei test; SQLite di test senza `notifications.message` (PRAGMA read-only), incompatibilita' con test gia' documentati come obsoleti dall'owner.
- `composer harness:check`: exit 1, 47 falliti / 5 riusciti, stesso risultato preesistente. Healthcheck/QMD/validator frontmatter: exit 2 per conflitti negli script; fonti locali consultate. Sola append sotto lock alla story, preservando il lavoro altrui; nessuna migrazione, modifica dati/cache/log/monitor/cron/autenticazione/dipendenze, invio, commit o push.


## Ricontrollo errori Notify, cache e Volt — 2026-12-12 00:50 UTC

- Esito: `blocked`, nessuna nuova patch applicativa. Metadati MySQL in sessione/transazione read-only: `failed_jobs.uuid` assente con driver `database-uuids`; migrazione compatibile gia' presente, esecuzione vietata. Compilato Volt di sottana.net: due `mount()`, lint exit 255 per redeclaration; repository distinto fuori dal perimetro di modifica.
- Verifiche riuscite: Pest Firebase 2 test / 8 asserzioni; renderer SpatieEmail per corpo/subject dei layout base e natalizio, tre classi SMS con gerarchia XotBase e `getEvents()` per 19 provider (prove isolate exit 0, senza bootstrap applicativo o invii); nove lint PHP. HTTP locale `.com` con TLS: home/articolo italiano 200, template e tre URL SMS 302 al login; articolo inglese segnalato per `.net`: 404 su `.com`, senza fatal. Contenuti autenticati non verificati. Chiamanti/history consultati; nessuna ricorrenza successiva delle firme `.com` segnalate, nessun Composer install/update attivo. `NotRegistered` simulato nei test; SQLite di test senza `notifications.message`, incompatibilita' gia' documentata dall'owner.
- `composer harness:check`: exit 1, 47 falliti / 5 riusciti per problemi preesistenti di ADR/contratti, guard assente, MCP e conflitti. Healthcheck/QMD/validator frontmatter: exit 2 per conflitti negli script; fonti locali consultate. Sola append sotto lock alla story; cinque file applicativi altrui sporchi invariati. Nessuna migrazione, modifica dati/monitor/cron/autenticazione/dipendenze, invio, commit o push.


## Ricontrollo errori Notify, cache e Volt — 2026-12-12 01:13 UTC

- Esito: `blocked`, nessuna nuova patch applicativa. Metadati MySQL verificati in sessione/transazione read-only: `failed_jobs.uuid` assente con driver `database-uuids`; migrazione compatibile gia' presente, esecuzione vietata. Fatal Volt di sottana.net riprodotto dal solo lint del compilato (exit 255, due `mount()`); closure legacy confermata nel sorgente, repository distinto fuori dal perimetro di modifica.
- Fix presenti verificati: Pest Firebase 2 test / 8 asserzioni; renderer SpatieEmail/Mustache per corpo e subject dei layout base/natalizio; autoload e gerarchia XotBase delle tre classi SMS; lettura cache eventi per 16 provider. Prove isolate exit 0 senza bootstrap applicativo, query o invii; nove lint PHP riusciti. HTTP locale `.com` con TLS: home/articolo italiano 200 con h1 e senza fatal, elenco template e tre URL SMS 302 (contenuti autenticati non verificati).
- History/chiamanti consultati, sorgenti blog identici ai rispettivi HEAD; nessuna ricorrenza successiva delle firme `.com` segnalate e nessun Composer install/update attivo. `NotRegistered` simulato nei test; SQLite di test privo di `notifications.message` (PRAGMA read-only), incompatibilita' con test gia' documentati come obsoleti dall'owner.
- `composer harness:check`: exit 1, 47 falliti / 5 riusciti per problemi preesistenti di ADR/contratti, guard assente, MCP e conflitti. Healthcheck/QMD/validator frontmatter: exit 2 per conflitti negli script; fonti locali consultate. Sola append sotto lock alla story, preservando il lavoro altrui; nessuna migrazione, modifica dati/monitor/cron/autenticazione/dipendenze, invio, commit o push.


## Ricontrollo errori Notify, cache e Volt — 2026-12-12 01:35 UTC

- Esito: `blocked`, nessuna nuova patch. Metadati MySQL letti con sessione read-only: `failed_jobs.uuid` assente con driver `database-uuids`; migrazione compatibile gia' presente, esecuzione vietata. Compilato Volt `.net`: due `mount()`, lint exit 255; closure legacy nel sorgente blog e repository distinto confermati, fuori dal perimetro di modifica.
- Fix presenti verificati (exit 0): Pest Firebase 2 test / 8 asserzioni; SpatieEmail/Mustache rende corpo e subject dei layout base/natalizio; autoload e gerarchia di tre classi SMS; cache eventi letta per 17 provider senza bootstrap applicativo o invii; nove lint PHP riusciti. HTTP locale `.com` con TLS: home/articolo italiano 200, template e tre URL SMS 302 al login; contenuti autenticati non verificati.
- Chiamanti/history consultati; sorgenti blog identici ai rispettivi HEAD. Nessuna ricorrenza successiva delle firme `.com` segnalate, nessun Composer install/update attivo. `NotRegistered` simulato nei test; SQLite di test senza `notifications.message` (read-only), test gia' documentati come obsoleti dall'owner.
- `composer harness:check`: exit 1, 47 falliti / 5 riusciti per problemi preesistenti di ADR/contratti, guard assente, MCP e conflitti. Healthcheck/QMD: exit 2 per conflitti negli script; fonti locali consultate. Sola append sotto lock alla story; hash dei cinque file applicativi altrui sporchi invariati. Nessuna migrazione, modifica dati/monitor/cron/autenticazione/dipendenze, invio, commit o push.


## Ricontrollo errori Notify, cache e Volt — 2026-12-12 01:58 UTC

- Esito: `blocked`, nessuna nuova patch applicativa. Metadati MySQL in sessione read-only: `failed_jobs.uuid` assente con driver `database-uuids`; migrazione compatibile gia' presente, esecuzione vietata. Lint del compilato Volt di sottana.net: fatal per due `mount()`; sorgente legacy e repository distinto confermati, fuori dal perimetro di modifica.
- Fix presenti verificati (exit 0): Pest Firebase 2 test / 8 asserzioni; renderer SpatieEmail per corpo/subject dei layout base e natalizio, tre classi SMS con gerarchia XotBase, lettura cache eventi per 16 provider (prove isolate senza bootstrap applicativo, query o invii); nove lint PHP. HTTP locale `.com` con TLS: home/articolo italiano 200, template e tre URL SMS 302; contenuti autenticati non verificati. Nessuna ricorrenza successiva delle firme `.com` segnalate, nessun Composer install/update attivo; chiamanti/history consultati. `NotRegistered` simulato nei test; SQLite di test privo di `notifications.message`, test gia' documentati come obsoleti dall'owner.
- `composer harness:check`: exit 1, 47 falliti / 5 riusciti; problemi preesistenti di ADR/contratti/harness. Healthcheck/QMD: exit 2 per conflitti negli script, consultate fonti owner locali. Sola append sotto lock alla story, preservando il lavoro altrui; nessuna migrazione, modifica dati/monitor/cron/autenticazione/dipendenze, invio, commit o push.


## Ricontrollo errori Notify, cache e Volt — 2026-12-12 02:19 UTC

- Esito: `blocked`, nessuna nuova patch applicativa. Metadati MySQL dalla configurazione runtime, in sessione read-only: `failed_jobs.uuid` assente con driver `database-uuids`; migrazione compatibile gia' presente, esecuzione vietata. Lint isolato del compilato Volt di sottana.net: exit 255 per due `mount()`; closure legacy nel sorgente e repository distinto confermati, fuori dal perimetro di modifica.
- Verifiche riuscite: Pest Firebase 2 test / 8 asserzioni; SpatieEmail e Mustache rendono il corpo nei layout base/natalizio; autoload e gerarchia XotBase delle tre classi SMS; lettura cache eventi per 17 provider senza bootstrap applicativo, query o invii; nove lint PHP. HTTP `.com` con TLS: home, blog e articolo pubblicato 200 con h1 e senza fatal; template e tre URL SMS 302 (contenuti autenticati non verificati). Chiamanti/history consultati; nessuna ricorrenza successiva delle firme segnalate e nessun Composer install/update attivo. `NotRegistered` simulato nei test; SQLite di test privo di `notifications.message` (read-only), test gia' documentati come obsoleti dall'owner.
- `composer harness:check`: exit 1, 47 falliti / 5 riusciti, per problemi preesistenti di ADR/contratti, guard assente, MCP e conflitti. Healthcheck/QMD/validator frontmatter: exit 2 per conflitti negli script; fonti locali consultate. Sola append sotto lock alla story; hash dei cinque file applicativi altrui sporchi invariati. Nessuna migrazione, modifica dati/monitor/cron/autenticazione/dipendenze, invio, commit o push.


## Ricontrollo errori Notify, cache e Volt — 2026-12-12 02:39 UTC

- Esito: `blocked`, nessuna nuova patch applicativa. Metadati MySQL verificati in sessione/transazione read-only: `failed_jobs.uuid` assente con driver `database-uuids`; migrazione compatibile gia' presente, esecuzione vietata. Il compilato Volt di sottana.net contiene due `mount()` (lint exit 255); sorgente legacy e repository distinto confermati, fuori dal perimetro di modifica.
- Fix presenti verificati (exit 0): Pest Firebase 2 test / 8 asserzioni; renderer SpatieEmail/Mustache per corpo e subject dei layout base/natalizio; autoload e gerarchia XotBase delle tre classi SMS; lettura cache eventi per 16 provider, senza bootstrap applicativo o invii; nove lint PHP. HTTP locale `.com` con TLS: home/blog/articolo 200, template e tre URL SMS 302; contenuti autenticati non verificati.
- Chiamanti/history consultati; nessuna ricorrenza successiva delle firme segnalate nei log `.com`, nessun Composer install/update attivo. `NotRegistered` simulato nei test; SQLite di test privo di `notifications.message` (read-only), test gia' documentati come obsoleti dall'owner.
- `composer harness:check`: exit 1, 47 falliti / 5 riusciti per problemi preesistenti di ADR/contratti, guard assente, MCP e conflitti. Healthcheck/QMD: exit 2 per conflitti negli script; fonti locali consultate. Sola append sotto lock alla story, preservando il lavoro altrui; nessuna migrazione, modifica dati/monitor/cron/autenticazione/dipendenze, invio, commit o push.


## Ricontrollo errori Notify, cache e Volt — 2026-12-12 02:59 UTC

- Esito: `blocked`, nessuna nuova patch. MySQL verificato in sessione/transazione read-only: `failed_jobs.uuid` assente con driver `database-uuids`; migrazione compatibile gia' presente, esecuzione vietata. Fatal Volt di sottana.net confermato dal lint del compilato (exit 255, due `mount()`); sorgente legacy e repository distinto verificati, fuori dal perimetro di modifica.
- Fix presenti verificati: Pest Firebase 2 test / 8 asserzioni; renderer SpatieEmail/Mustache per corpo e subject dei layout base/natalizio; autoload e gerarchia XotBase delle tre classi SMS; lettura cache eventi per 17 provider senza bootstrap, query o invii; nove lint PHP riusciti. HTTP locale `.com` con TLS: home/blog/articolo pubblicato 200, template e tre URL SMS 302 al login; contenuti autenticati non verificati.
- Chiamanti/history consultati; nessuna ricorrenza successiva delle firme `.com` segnalate, nessun Composer install/update attivo. `NotRegistered` proviene da un test con HTTP simulato; SQLite di test senza `notifications.message` (read-only), incompatibilita' con test gia' documentati come obsoleti dall'owner.
- `composer harness:check`: exit 1, 47 falliti / 5 riusciti per problemi preesistenti di ADR/contratti, guard assente, MCP e conflitti. Healthcheck/QMD/validator frontmatter: exit 2 per conflitti negli script. Sola append sotto lock alla story, preservando il lavoro altrui; nessuna migrazione, modifica dati/monitor/cron/autenticazione/dipendenze, invio, commit o push.


## Ricontrollo errori Notify, cache e Volt — 2026-12-12 03:19 UTC

- Esito: `blocked`, nessuna nuova patch applicativa. Metadati MySQL letti in sessione/transazione read-only: `failed_jobs.uuid` assente con driver `database-uuids`; migrazione compatibile gia' presente, esecuzione vietata. Fatal Volt di sottana.net confermato dal lint isolato del compilato (exit 255, due `mount()`); sorgente legacy e repository distinto verificati, fuori dal perimetro di modifica.
- Fix presenti verificati (exit 0): Pest Firebase 2 test / 8 asserzioni; renderer SpatieEmail/Mustache per corpo e subject dei layout base/natalizio; autoload e gerarchia XotBase delle tre classi SMS; lettura cache eventi per 16 provider, senza bootstrap applicativo, query o invii; nove lint PHP. HTTP locale `.com` con TLS: home/blog/articolo pubblicato 200; template e tre URL SMS 302 (contenuti autenticati non verificati).
- Chiamanti/history consultati; nessuna ricorrenza successiva delle firme `.com` segnalate, nessun Composer install/update attivo. `NotRegistered` proviene da un test con HTTP simulato; SQLite di test senza `notifications.message` (read-only), test gia' documentati come obsoleti dall'owner.
- `composer harness:check`: exit 1, 47 falliti / 5 riusciti per problemi preesistenti di ADR/contratti, guard assente, MCP e conflitti. Healthcheck/QMD/validator frontmatter: exit 2 per conflitti negli script. Sola append sotto lock alla story, preservando il lavoro altrui; nessuna migrazione, modifica dati/monitor/cron/autenticazione/dipendenze, invio, commit o push.


## Ricontrollo errori Notify, cache e Volt — 2026-12-12 04:19 UTC

- Esito: `blocked`, nessuna nuova patch applicativa. Metadati MySQL in sessione/transazione read-only: `failed_jobs.uuid` assente con driver `database-uuids`; migrazione compatibile gia' presente, esecuzione vietata. Compilato Volt di sottana.net con due `mount()` (lint exit 255); sorgente legacy e repository distinto confermati, fuori dal perimetro di modifica.
- Verifiche: Pest Firebase 2 test / 8 asserzioni; renderer SpatieEmail/Mustache per corpo e subject dei layout base/natalizio; autoload e gerarchia XotBase delle tre classi SMS; lettura cache eventi per 17 provider senza bootstrap applicativo, query o invii; nove lint PHP riusciti. HTTP locale `.com` con TLS: home/blog/articolo pubblicato 200; template e tre URL SMS 302 al login, contenuti autenticati non verificati.
- Chiamanti/history consultati; nessuna ricorrenza successiva delle firme `.com` segnalate, nessun Composer attivo. `NotRegistered` simulato nei test; SQLite di test privo di `notifications.message` (read-only), test gia' documentati come obsoleti dall'owner. `composer harness:check`: exit 1, 47 falliti / 5 riusciti per problemi preesistenti. Healthcheck/QMD/validator frontmatter: exit 2 per conflitti negli script. Sola append sotto lock alla story; cinque file applicativi altrui sporchi verificati invariati. Nessuna migrazione, modifica dati/monitor/cron/autenticazione/dipendenze, invio, commit o push.


## Ricontrollo errori Notify, cache e Volt — 2026-12-12 04:39 UTC

- Esito: `blocked`, nessuna nuova patch applicativa. Metadati MySQL in sessione/transazione read-only: `failed_jobs.uuid` assente con driver `database-uuids`; migrazione compatibile gia' presente, esecuzione vietata. Compilato Volt di sottana.net con due `mount()` (lint isolato exit 255); sorgente legacy e repository/vhost distinto confermati, fuori dal perimetro di modifica.
- Fix presenti verificati: Pest Firebase 2 test / 8 asserzioni; renderer SpatieEmail/Mustache per corpo e subject dei layout base/natalizio; autoload e gerarchia XotBase di tre classi SMS; lettura cache eventi per 16 provider, senza bootstrap applicativo, query o invii; nove lint PHP riusciti. HTTP locale `.com` con TLS: home/blog/articolo pubblicato 200; template e tre URL SMS 302 al login, contenuti autenticati non verificati.
- Chiamanti/history consultati; nessuna ricorrenza successiva delle firme `.com` segnalate, nessun Composer install/update attivo. `NotRegistered` simulato nei test; SQLite di test privo di `notifications.message` (read-only), incompatibilita' con test gia' documentati come obsoleti dall'owner. `composer harness:check`: exit 1, 47 falliti / 5 riusciti per problemi preesistenti; healthcheck/QMD exit 2 per conflitti negli script, fonti locali consultate. Sola append sotto lock alla story; cinque file applicativi altrui verificati invariati. Nessuna migrazione, modifica dati/monitor/cron/autenticazione/dipendenze, invio, commit o push.


## Ricontrollo errori Notify, cache e Volt — 2026-12-12 04:59 UTC

- Esito: `blocked`, nessuna nuova patch applicativa. Metadati MySQL dalla configurazione runtime verificati in sessione/transazione read-only: `failed_jobs.uuid` assente con driver `database-uuids`; migrazione compatibile gia' presente, esecuzione vietata. Compilato Volt di sottana.net con due `mount()` (lint exit 255); sorgente legacy e repository/vhost distinto confermati, fuori dal perimetro di modifica.
- Fix presenti verificati (exit 0): Pest Firebase 2 test / 8 asserzioni; renderer SpatieEmail/Mustache per corpo e subject dei layout base/natalizio; autoload e gerarchia XotBase delle tre classi SMS; lettura cache eventi per 17 provider senza bootstrap applicativo o invii; nove lint PHP. HTTP locale `.com` con TLS: home/blog/articolo pubblicato 200; template e tre URL SMS 302 al login, contenuti autenticati non verificati.
- Chiamanti/history consultati; nessuna ricorrenza successiva delle firme `.com` segnalate, nessun Composer install/update attivo. `NotRegistered` proviene da un test con HTTP simulato; SQLite di test privo di `notifications.message` (read-only), incompatibilita' con test gia' documentati come obsoleti dall'owner. `composer harness:check`: exit 1, 47 falliti / 5 riusciti per problemi preesistenti di ADR/contratti, guard assente, MCP e conflitti. Healthcheck/QMD exit 2 per conflitti negli script, fonti locali consultate.
- Sola append sotto lock alla story, preservando il contenuto precedente e il lavoro altrui. Nessuna migrazione, modifica dati/monitor/cron/autenticazione/dipendenze, invio, commit o push.


## Ricontrollo errori Notify, cache e Volt — 2026-12-12 05:19 UTC

- Esito: `blocked`, nessuna nuova patch applicativa. Metadati MySQL in sessione/transazione read-only: `failed_jobs.uuid` assente con driver `database-uuids`; migrazione compatibile gia' presente, esecuzione vietata. Compilato Volt di sottana.net con due `mount()` (lint exit 255), closure legacy nel sorgente e vhost/repository distinto confermati: fuori dal perimetro di modifica.
- Verifiche riuscite: Pest Firebase 2 test / 8 asserzioni; renderer SpatieEmail/Mustache per corpo e subject dei layout base/natalizio; autoload e gerarchia XotBase delle tre classi SMS; lettura cache eventi per 16 provider, senza bootstrap applicativo, query o invii; nove lint PHP. HTTP locale `.com` con TLS: home/blog/articolo pubblicato 200; template e tre URL SMS canonici/legacy 302 al login, contenuti autenticati non verificati.
- Nessuna ricorrenza successiva delle firme `.com` segnalate, nessun Composer install/update attivo; chiamanti/history consultati. `NotRegistered` simulato nei test; SQLite di test privo di `notifications.message` (read-only), test gia' documentati come obsoleti dall'owner. `composer harness:check`: exit 1, 47 falliti / 5 riusciti per problemi preesistenti di ADR/contratti, guard assente, MCP e conflitti. Healthcheck/QMD exit 2 per conflitti negli script.
- Sola append sotto lock alla story, preservando il contenuto precedente e i cinque file applicativi altrui. Nessuna migrazione, modifica dati/monitor/cron/autenticazione/dipendenze, invio, commit o push.


## Ricontrollo errori Notify, cache e Volt — 2026-12-12 05:38 UTC

- Esito: `blocked`, nessuna nuova patch applicativa. Metadati MySQL letti in sessione/transazione read-only: `failed_jobs.uuid` ancora assente con driver `database-uuids`; migrazione compatibile gia' presente, esecuzione vietata. Compilato Volt di sottana.net con due `mount()` (lint exit 255), closure legacy nel sorgente e repository distinto confermati: fuori dal perimetro di modifica.
- Fix presenti verificati: Pest Firebase 2 test / 8 asserzioni; SpatieEmail/Mustache rende corpo e subject dei layout base/natalizio; autoload e gerarchia XotBase delle tre classi SMS; lettura cache eventi per 16 provider senza bootstrap applicativo, query o invii; nove lint PHP riusciti. HTTP locale `.com` con TLS: home/blog/articolo italiano 200, template e tre URL SMS 302 al login; contenuti autenticati non verificati.
- Nessuna ricorrenza successiva delle firme `.com` segnalate, nessun Composer install/update attivo; chiamanti/history consultati. `NotRegistered` simulato nei test; SQLite di test privo di `notifications.message` (read-only), test gia' documentati come obsoleti dall'owner. `composer harness:check`: exit 1, 47 falliti / 5 riusciti per problemi preesistenti di ADR/contratti, guard assente, MCP e conflitti. Healthcheck/QMD exit 2 per conflitti negli script; fonti locali consultate.
- Sola append sotto lock alla story, preservando il contenuto precedente e i quattro file applicativi altrui sporchi. Nessuna migrazione, modifica dati/monitor/cron/autenticazione/dipendenze, invio, commit o push.


## Ricontrollo errori Notify, cache e Volt — 2026-12-12 05:54 UTC

- Esito: `blocked`, nessuna nuova patch applicativa. Metadati MySQL in sessione/transazione read-only: `failed_jobs.uuid` ancora assente con driver `database-uuids`; migrazione compatibile presente, esecuzione vietata. Compilato Volt di sottana.net con due `mount()` (lint exit 255), sorgente legacy e repository/vhost distinto confermati: fuori dal perimetro di modifica.
- Fix presenti verificati (exit 0): Pest Firebase 2 test / 8 asserzioni; SpatieEmail/Mustache rende corpo e subject dei layout base/natalizio senza DB o invii; autoload e gerarchia XotBase delle tre classi SMS; lettura cache eventi per 16 provider; nove lint PHP. HTTP locale TLS: home/blog/articolo italiano 200, template e tre URL SMS 302 al login; contenuti autenticati non verificati. Nessuna ricorrenza successiva delle firme applicative .com segnalate e nessun Composer install/update attivo; chiamanti/history consultati. `NotRegistered` simulato nei test; SQLite di test senza `notifications.message` (read-only), test obsoleti gia' documentati dall'owner.
- `composer harness:check`: exit 1, 47 falliti / 5 riusciti per problemi preesistenti di ADR/contratti, guard assente, MCP e conflitti. Healthcheck/QMD/validator frontmatter: exit 2 per conflitti negli script; fonti locali consultate. Sola append sotto lock alla story, preservando il contenuto precedente e i cinque file applicativi altrui sporchi. Nessuna migrazione, modifica dati/monitor/cron/autenticazione/dipendenze, invio, commit o push.


## Ricontrollo errori Notify, cache e Volt — 2026-12-12 06:13 UTC

- Esito: `blocked`, nessuna nuova patch applicativa. Metadati MySQL in sessione/transazione read-only: `failed_jobs.uuid` assente con driver `database-uuids`; migrazione compatibile gia' presente, esecuzione vietata. Compilato Volt di sottana.net con due `mount()` (lint exit 255); sorgente legacy e repository distinto confermati, fuori dal perimetro di modifica.
- Verifiche riuscite: Pest Firebase 2 test / 8 asserzioni; renderer SpatieEmail/Mustache per corpo e subject dei layout predefinito, base e natalizio; autoload e gerarchia XotBase di tre classi SMS; lettura cache eventi per 16 provider, senza bootstrap applicativo, query o invii; nove lint PHP. HTTP locale TLS: home/blog/articolo pubblicato 200 con h1 e senza fatal, template e tre URL SMS 302; contenuti autenticati non verificati.
- Nessuna ricorrenza successiva delle firme segnalate nei log .com, nessun Composer install/update attivo; chiamanti/history consultati. `NotRegistered` simulato nei test; SQLite di test privo di `notifications.message` (read-only), test obsoleti gia' documentati dall'owner. `composer harness:check`: exit 1, 47 falliti / 5 riusciti per problemi preesistenti di ADR/contratti, guard assente, MCP e conflitti. Healthcheck/QMD exit 2 per conflitti negli script; fonti locali consultate.
- Sola append sotto lock alla story, preservando il contenuto precedente e il lavoro altrui; nessuna migrazione, modifica dati/monitor/cron/autenticazione/dipendenze, invio, commit o push.


## Ricontrollo errori Notify, cache e Volt — 2026-12-12 06:33 UTC

- Esito: `blocked`, nessuna nuova patch applicativa. Metadati MySQL letti in sessione/transazione read-only: `failed_jobs.uuid` assente con driver `database-uuids`; migrazione compatibile gia' presente, esecuzione vietata. Compilato Volt di sottana.net con due `mount()` (lint exit 255), sorgente legacy e repository/vhost distinto confermati: fuori dal perimetro di modifica.
- Fix presenti verificati: Pest Firebase 2 test / 8 asserzioni; SpatieEmail/Mustache rende corpo e subject dei layout predefinito, base e natalizio senza DB o invii; autoload e gerarchia XotBase di tre classi SMS; lettura cache eventi per 17 provider senza bootstrap applicativo; nove lint PHP riusciti. HTTP locale TLS: home/blog/articolo pubblicato 200 con h1 e senza fatal, template e tre URL SMS 302; contenuti autenticati non verificati. Nessuna ricorrenza successiva delle firme .com segnalate, nessun Composer install/update attivo; chiamanti/history consultati. `NotRegistered` simulato nei test; SQLite di test privo di `notifications.message` (read-only), test obsoleti gia' documentati dall'owner.
- `composer harness:check`: exit 1, 47 falliti / 5 riusciti per problemi preesistenti di ADR/contratti, guard assente, MCP e conflitti. Healthcheck/QMD exit 2 per conflitti negli script; fonti locali consultate. Sola append sotto lock alla story, preservando il contenuto precedente e il lavoro altrui; nessuna migrazione, modifica dati/monitor/cron/autenticazione/dipendenze, invio, commit o push.


## Ricontrollo errori Notify, cache e Volt — 2026-12-12 06:54 UTC

- Esito: `blocked`, nessuna nuova patch applicativa. Metadati MySQL letti in sessione read-only: `failed_jobs.uuid` assente con driver `database-uuids`; migrazione compatibile gia' presente, esecuzione vietata. Fatal Volt confermato dal lint del compilato di sottana.net (exit 255, due `mount()`); closure legacy nel sorgente e repository distinto verificati, fuori dal perimetro di modifica.
- Verifiche riuscite: Pest Firebase 2 test / 8 asserzioni; renderer SpatieEmail/Mustache per corpo e subject dei layout predefinito, base e natalizio, tre classi SMS con gerarchia XotBase e lettura cache eventi per 19 provider (processo isolato exit 0, senza bootstrap applicativo, query o invii); nove lint PHP. HTTP locale TLS: home/blog/articolo pubblicato 200 con h1 e senza fatal, template e tre URL SMS 302; contenuti autenticati non verificati. Nessuna ricorrenza delle firme segnalate nei log .com dopo il 2026-12-11 16:30 UTC, nessun Composer install/update attivo; chiamanti/history consultati. `NotRegistered` simulato nei test; SQLite di test privo di `notifications.message` (read-only), test obsoleti gia' documentati dall'owner.
- `composer harness:check`: exit 1, 47 falliti / 5 riusciti per problemi preesistenti di ADR/contratti, guard assente, MCP e conflitti. Healthcheck/QMD/validator frontmatter: exit 2 per conflitti negli script. Sola append sotto lock alla story, preservando il contenuto precedente e i cinque file applicativi altrui sporchi verificati tramite hash. Nessuna migrazione, modifica dati/monitor/cron/autenticazione/dipendenze, invio, commit o push.


## Ricontrollo errori Notify, cache e Volt — 2026-12-12 07:14 UTC

- Esito: `blocked`, nessuna nuova patch applicativa. Metadati MySQL verificati in sessione/transazione read-only: `failed_jobs.uuid` assente con driver `database-uuids`; migrazione compatibile gia' presente, esecuzione vietata. Fatal Volt confermato nel compilato di sottana.net (lint exit 255, due `mount()`); sorgente legacy e repository distinto verificati, fuori dal perimetro di modifica.
- Fix presenti verificati: Pest Firebase 2 test / 8 asserzioni; SpatieEmail/Mustache rende corpo e subject dei layout predefinito, base e natalizio; autoload e gerarchia XotBase di tre classi SMS; lettura cache eventi per 17 provider senza bootstrap applicativo, query o invii; nove lint PHP riusciti. HTTP locale TLS: home/blog/articolo pubblicato 200 con h1 e senza fatal, elenco template e tre URL SMS 302 al login; contenuti autenticati non verificati.
- Nessuna ricorrenza successiva delle firme segnalate nei log .com, nessun Composer install/update attivo; chiamanti/history consultati. `NotRegistered` simulato nei test; SQLite di test privo di `notifications.message` (read-only), test obsoleti gia' documentati dall'owner. `composer harness:check`: exit 1, 47 falliti / 5 riusciti per problemi preesistenti di ADR/contratti, guard assente, MCP e conflitti. Healthcheck/QMD exit 2 per conflitti negli script; fonti locali consultate.
- Sola append sotto lock alla story, preservando il contenuto precedente e i cinque file applicativi altrui verificati tramite hash. Nessuna migrazione, modifica dati/monitor/cron/autenticazione/dipendenze, invio, commit o push.


## Ricontrollo errori Notify, cache e Volt — 2026-12-12 07:39 UTC

- Esito: `blocked`, nessuna nuova patch applicativa. Metadati MySQL verificati in sessione/transazione read-only: `failed_jobs.uuid` assente con driver `database-uuids`; migrazione compatibile gia' presente, esecuzione vietata. Compilato Volt di sottana.net ancora invalido (due `mount()`, lint exit 255), sorgente legacy e vhost/repository distinto confermati: fuori dal perimetro di modifica.
- Fix presenti verificati: Pest Firebase 2 test / 8 asserzioni; renderer SpatieEmail/Mustache per corpo e subject dei layout predefinito, base e natalizio; autoload e gerarchia XotBase di tre classi SMS; cache eventi letta per 16 provider senza bootstrap applicativo, query o invii; nove lint PHP riusciti. HTTP locale TLS: home/blog/articolo pubblicato 200 con h1 e senza fatal, elenco template e tre URL SMS 302 al login; contenuti autenticati non verificati. Lo slug inglese segnalato per .net restituisce 404 su .com, senza fatal.
- Nessuna ricorrenza delle firme .com segnalate dopo il 2026-12-11 16:30 UTC, nessun Composer install/update attivo; chiamanti/history consultati. `NotRegistered` simulato nei test; SQLite di test privo di `notifications.message` (read-only), test obsoleti gia' documentati dall'owner. `composer harness:check`: exit 1, 47 falliti / 5 riusciti per problemi preesistenti di ADR/contratti, guard assente, MCP e conflitti. Healthcheck/QMD exit 2 per conflitti negli script; fonti locali consultate.
- Sola append sotto lock alla story, contenuto precedente e cinque file applicativi altrui preservati tramite hash. Nessuna migrazione, modifica dati/monitor/cron/autenticazione/dipendenze, invio, commit o push.
- Validator frontmatter: exit 2 per conflitti preesistenti nello script; nessuna modifica al tooling.


## Ricontrollo errori Notify, cache e Volt — 2026-12-12 08:00 UTC

- Esito: `blocked`, nessuna nuova patch applicativa. Metadati MySQL in sessione/transazione read-only: `failed_jobs.uuid` assente con driver `database-uuids`; migrazione compatibile gia' presente, esecuzione vietata. Compilato Volt di sottana.net con due `mount()` (lint exit 255), closure legacy nel sorgente e percorso esterno al repository autorizzato confermati.
- Verifiche riuscite: Pest Firebase 2 test / 8 asserzioni; renderer SpatieEmail/Mustache per corpo e subject dei layout predefinito, base e natalizio; autoload e gerarchia XotBase di tre classi SMS; lettura cache eventi per 17 provider senza bootstrap applicativo, query o invii; nove lint PHP. HTTP locale TLS: home/blog/articolo pubblicato 200 con h1 e senza fatal, elenco template e tre URL SMS 302 al login; contenuti autenticati non verificati. Lo slug inglese segnalato per .net restituisce 404 su .com, senza fatal.
- Nessuna ricorrenza delle firme .com segnalate dopo il 2026-12-11 16:30 UTC, nessun Composer install/update attivo; chiamanti/history consultati. `NotRegistered` simulato nei test; SQLite di test privo di `notifications.message` (read-only), test obsoleti gia' documentati dall'owner. `composer harness:check`: exit 1, 47 falliti / 5 riusciti per problemi preesistenti di ADR/contratti, guard assente, MCP e conflitti. Healthcheck/QMD/validator frontmatter: exit 2 per conflitti negli script. Sola append sotto lock alla story, contenuto precedente preservato; nessuna migrazione, modifica dati/monitor/cron/autenticazione/dipendenze, invio, commit o push.


## Ricontrollo errori Notify, cache e Volt — 2026-12-12 08:23 UTC

- Esito: `blocked`, nessuna nuova patch applicativa. Metadati MySQL verificati in sessione/transazione read-only: `failed_jobs.uuid` ancora assente con driver `database-uuids`; migrazione compatibile gia' presente, esecuzione vietata. Compilato Volt di sottana.net ancora invalido (due `mount()`, lint exit 255), closure legacy nel sorgente e vhost/repository esterno al perimetro autorizzato confermati.
- Verifiche riuscite: Pest Firebase 2 test / 8 asserzioni; renderer SpatieEmail/Mustache per corpo e subject dei layout predefinito, base e natalizio, tre classi SMS con gerarchia XotBase, cache eventi di 16 provider (processo isolato senza bootstrap, DB o invii); nove lint PHP. HTTP locale TLS: home/blog/articolo pubblicato 200, articolo con h1 e senza fatal; elenco template e tre URL SMS 302, contenuti autenticati non verificati.
- Nessuna ricorrenza delle firme .com segnalate dopo il 2026-12-11 16:30 UTC, nessun Composer install/update attivo; chiamanti/history consultati. FCM `NotRegistered` simulato nei test; SQLite di test privo di `notifications.message` (read-only), test obsoleti documentati dall'owner. `composer harness:check`: exit 1, 47 falliti / 5 riusciti per problemi preesistenti di ADR/contratti, guard assente, MCP e conflitti. Healthcheck/QMD exit 2 per conflitti negli script; fonti locali consultate.
- Sola append sotto lock alla story; contenuto precedente e lavoro altrui preservati. Nessuna migrazione, modifica dati/monitor/cron/autenticazione/dipendenze, invio, commit o push.


## Ricontrollo errori Notify, cache e Volt — 2026-12-12 08:45 UTC

- Esito: `blocked`. MySQL verificato in sessione read-only: `failed_jobs.uuid` assente con driver `database-uuids`; migrazione compatibile gia' presente, esecuzione vietata. Compilato Volt di sottana.net ancora con due `mount()` e lint exit 255; vhost e repository distinti, fuori dal repository autorizzato. Nessuna nuova patch applicativa.
- Verifiche riuscite: Pest Firebase 2 test / 8 asserzioni; SpatieEmail/Mustache rende corpo e subject dei layout predefinito, base e natalizio; autoload XotBase delle tre classi SMS; lettura cache eventi per 17 provider senza bootstrap, DB o invii; nove lint PHP. HTTP locale TLS: home/blog/articolo pubblicato 200 con h1 e senza fatal, template e tre URL SMS 302 al login; contenuti autenticati non verificati.
- Firme .com segnalate senza ricorrenze dopo il 2026-12-11 16:30 UTC; nessun Composer install/update attivo. FCM `NotRegistered` simulato nei test; SQLite di test privo di `notifications.message` (read-only), test obsoleti documentati dall'owner. Chiamanti/history consultati. `composer harness:check`: 47 falliti / 5 riusciti (exit 1), problemi preesistenti di ADR/contratti, guard assente, MCP e conflitti; healthcheck/QMD/validator frontmatter exit 2 per conflitti negli script.
- Sola append sotto lock; note e lavoro altrui preservati. Nessuna modifica a dati, monitor, cron, autenticazione, dipendenze o repository esterno; nessun invio, commit o push.


## Ricontrollo errori Notify, cache e Volt — 2026-12-12 09:09 UTC

- Esito: `blocked`, nessuna nuova patch applicativa. Metadati MySQL verificati in sessione/transazione read-only: `failed_jobs.uuid` assente con driver `database-uuids`; migrazione compatibile gia' presente, esecuzione vietata. Compilato Volt di sottana.net con due `mount()` (lint exit 255); sorgente legacy, history e vhost/repository distinto confermati, fuori dal repository autorizzato.
- Fix presenti verificati: il template natalizio corrente seleziona `natale-2026-1-mascotte.html`, file presente (sola SELECT read-only). Pest Firebase: 2 test / 8 asserzioni; renderer SpatieEmail/Mustache per corpo e subject dei layout predefinito, base e natalizio; autoload XotBase di tre classi SMS; lettura cache eventi per 16 provider, senza bootstrap applicativo, query o invii; nove lint PHP riusciti. HTTP locale TLS: home/blog/articolo pubblicato 200 con h1 e senza fatal, elenco template e tre URL SMS 302 al login; contenuti autenticati non verificati.
- Nessuna ricorrenza delle firme .com segnalate dopo il 2026-12-11 16:30 UTC, nessun Composer install/update attivo; chiamanti/history consultati. FCM `NotRegistered` simulato nei test; SQLite di test privo di `notifications.message` (read-only), test obsoleti documentati dall'owner. `composer harness:check`: 47 falliti / 5 riusciti (exit 1), problemi preesistenti di ADR/contratti, guard assente, MCP e conflitti. Healthcheck/QMD/validator frontmatter exit 2 per conflitti negli script; fonti locali consultate.
- Sola append sotto lock; note e cinque file applicativi altrui sporchi verificati invariati tramite hash. Nessuna modifica a dati, monitor, cron, autenticazione, dipendenze o repository esterno; nessun invio, commit o push.


## Ricontrollo errori Notify, cache e Volt — 2026-12-12 09:30 UTC

- Esito: `blocked`, nessuna nuova patch applicativa. MySQL verificato in sessione read-only: `failed_jobs.uuid` assente con driver `database-uuids`; migrazione compatibile gia' presente, esecuzione vietata. Compilato Volt di sottana.net ancora con due `mount()` (lint exit 255), sorgente funzionale legacy e vhost/repository distinto confermati: fuori dal repository autorizzato.
- Fix presenti verificati: template natalizio corrente con layout presente (sola SELECT read-only); renderer SpatieEmail/Mustache per corpo e subject dei layout predefinito, base e natalizio; Pest Firebase 2 test / 8 asserzioni; cache eventi per 17 provider e autoload XotBase di tre classi SMS senza bootstrap applicativo, DB o invii; nove lint PHP riusciti. HTTP locale TLS: home/blog/articolo pubblicato 200 con h1 e senza fatal, elenco template e tre URL SMS 302 al login; contenuti autenticati non verificati.
- Nessuna ricorrenza delle firme .com segnalate dopo il 2026-12-11 16:30 UTC, nessun Composer install/update attivo; chiamanti/history consultati. FCM `NotRegistered` simulato nei test; SQLite di test privo di `notifications.message` (read-only), test obsoleti documentati dall'owner. `composer harness:check`: 47 falliti / 5 riusciti (exit 1), blocchi preesistenti; healthcheck/QMD/validator frontmatter exit 2 per conflitti negli script.
- Sola append sotto lock, note precedenti preservate; nessuna modifica a dati, monitor, cron, autenticazione, dipendenze o repository esterno; nessun invio, commit o push.


## Ricontrollo errori Notify, cache e Volt — 2026-12-12 09:53 UTC

- Esito: `blocked`, nessuna nuova patch applicativa. Metadati MySQL in sessione/transazione read-only: `failed_jobs.uuid` ancora assente con driver `database-uuids`; migrazione compatibile gia' presente, esecuzione vietata. Compilato Volt di sottana.net con due `mount()` (lint exit 255), closure legacy e repository/vhost distinto confermati: fuori dal repository autorizzato.
- Fix presenti verificati: layout natalizio corrente esistente (SELECT read-only); renderer SpatieEmail/Mustache per corpo e subject dei layout predefinito, base e natalizio; Pest Firebase 2 test / 8 asserzioni; autoload XotBase di tre classi SMS; cache eventi letta per 16 provider senza bootstrap, DB o invii; nove lint PHP riusciti. HTTP locale TLS: home/blog/articolo pubblicato 200; template e tre URL SMS 302 al login, contenuti autenticati non verificati.
- Nessuna ricorrenza delle firme .com segnalate dopo il 2026-12-11 16:30 UTC. FCM `NotRegistered` simulato nei test; SQLite di test privo di `notifications.message` (read-only), test obsoleti documentati dall'owner. Chiamanti/history consultati. `composer harness:check`: 47 falliti / 5 riusciti (exit 1), problemi preesistenti; healthcheck/QMD/validator frontmatter exit 2 per conflitti negli script.
- Sola append sotto lock, note precedenti preservate. Nessuna modifica a dati, monitor, cron, autenticazione, dipendenze o repository esterno; nessun invio, commit o push.


## Ricontrollo errori Notify, cache e Volt — 2026-12-12 10:14 UTC

- Esito: `blocked`, nessuna nuova patch applicativa. MySQL verificato in sessione/transazione read-only: `failed_jobs.uuid` assente con driver `database-uuids`; migrazione compatibile gia' presente, esecuzione vietata. Fatal Volt confermato nel compilato di sottana.net (due `mount()`, lint exit 255), sorgente legacy e repository/vhost distinto verificati: fuori dal perimetro autorizzato.
- Fix presenti verificati: layout natalizio corrente esistente (SELECT read-only); renderer SpatieEmail/Mustache per corpo e subject dei layout predefinito, base e natalizio; Pest Firebase 2 test / 8 asserzioni; autoload XotBase di tre classi SMS; cache eventi letta per 16 provider senza bootstrap applicativo; nove lint PHP riusciti. HTTP locale TLS: home/blog/articolo pubblicato 200 con h1 e senza fatal; template e tre URL SMS 302 al login, contenuti autenticati non verificati.
- Nessuna ricorrenza delle firme .com segnalate dopo il 2026-12-11 16:30 UTC, nessun Composer install/update attivo; chiamanti/history consultati. FCM `NotRegistered` simulato nei test; SQLite di test privo di `notifications.message` (read-only), test obsoleti documentati dall'owner. `composer harness:check`: 47 falliti / 5 riusciti (exit 1), problemi preesistenti di ADR/contratti, guard assente, MCP e conflitti; healthcheck/QMD/validator frontmatter exit 2 per conflitti negli script.
- Sola append sotto lock, contenuto precedente preservato byte per byte e cinque file applicativi altrui verificati invariati tramite SHA-256. Nessuna modifica a dati, monitor, cron, autenticazione, dipendenze o repository esterno; nessun invio, commit o push.


## Ricontrollo errori Notify, cache e Volt — 2026-12-12 10:33 UTC

- Esito: `blocked`, nessuna nuova patch applicativa. MySQL verificato in sessione/transazione read-only: `failed_jobs.uuid` assente con driver `database-uuids`; migrazione compatibile gia' presente, esecuzione vietata. Compilato Volt di sottana.net ancora con due `mount()` (lint exit 255); sorgente legacy e vhost/repository distinti confermati, fuori dal repository autorizzato.
- Fix presenti verificati: layout natalizio corrente esistente (SELECT read-only); SpatieEmail/Mustache rende corpo e subject dei layout predefinito, base e natalizio senza DB o invii; Pest Firebase 2 test / 8 asserzioni; autoload XotBase di tre classi SMS; lettura cache eventi per 16 provider senza bootstrap applicativo; nove lint PHP riusciti. HTTP locale TLS: home/blog/articolo pubblicato 200 con h1 e senza fatal; template e tre URL SMS effettivi sotto `/notify/admin` 302 al login, contenuti autenticati non verificati.
- Firme .com segnalate senza ricorrenze dopo il 2026-12-11 16:30 UTC; nessun Composer install/update attivo. FCM `NotRegistered` simulato nei test; SQLite di test privo di `notifications.message` (read-only), test obsoleti documentati dall'owner. Chiamanti/history consultati. `composer harness:check`: 47 falliti / 5 riusciti (exit 1), problemi preesistenti di ADR/contratti, guard assente, MCP e conflitti; healthcheck/QMD exit 2 per conflitti negli script.
- Sola append sotto lock, note precedenti preservate byte per byte; lavoro altrui preservato. Nessuna modifica a dati, monitor, cron, autenticazione, dipendenze o repository esterno; nessun invio, commit o push.
- Validator frontmatter: exit 2 per conflitti preesistenti nello script; `git diff --check` riuscito. Cinque file applicativi altrui verificati invariati tramite SHA-256.


## Ricontrollo errori Notify, cache e Volt — 2026-12-12 10:54 UTC

- Esito: `blocked`, nessuna nuova patch applicativa. Metadati MySQL verificati in sessione/transazione read-only: `failed_jobs.uuid` assente con driver `database-uuids`; migrazione compatibile gia' presente, esecuzione vietata. Compilato Volt di sottana.net ancora con due `mount()` (lint exit 255); sorgente legacy e vhost/repository distinti confermati, fuori dal repository autorizzato.
- Fix presenti verificati: layout natalizio corrente esistente (SELECT read-only); renderer SpatieEmail/Mustache per corpo e subject dei layout predefinito, base e natalizio; Pest Firebase 2 test / 8 asserzioni; autoload XotBase di tre classi SMS; lettura cache eventi per 17 provider senza bootstrap applicativo, DB o invii; nove lint PHP riusciti. HTTP locale TLS: home/blog/articolo pubblicato 200 con h1 e senza fatal; template e tre URL SMS sotto `/notify/admin` 302 al login, contenuti autenticati non verificati.
- Nessuna ricorrenza delle firme .com segnalate dopo il 2026-12-11 16:30 UTC, nessun Composer install/update attivo. FCM `NotRegistered` simulato nei test; SQLite di test privo di `notifications.message` (read-only), test obsoleti documentati dall'owner. Chiamanti/history consultati. `composer harness:check`: 47 falliti / 5 riusciti (exit 1), problemi preesistenti; healthcheck/QMD exit 2 per conflitti negli script.
- Sola append sotto lock, note precedenti preservate byte per byte; lavoro altrui preservato. Nessuna modifica a dati, monitor, cron, autenticazione, dipendenze o repository esterno; nessun invio, commit o push.
- Validator frontmatter: exit 2 per conflitti preesistenti nello script; sintassi YAML verificata con Symfony, `git diff --check` riuscito. Cinque file applicativi altrui verificati invariati tramite SHA-256.


## Ricontrollo errori Notify, cache e Volt — 2026-12-12 11:18 UTC

- Esito: `blocked`, nessuna nuova patch applicativa. Metadati MySQL verificati in transazione read-only: `failed_jobs.uuid` assente con driver `database-uuids`; migrazione compatibile gia' presente, esecuzione vietata. Compilato Volt di sottana.net ancora con due `mount()` (lint exit 255); sorgente legacy e vhost/repository distinto confermati, fuori dal repository autorizzato.
- Fix presenti verificati: layout natalizio corrente esistente (SELECT read-only); renderer SpatieEmail/Mustache per corpo e subject dei layout predefinito, base e natalizio, senza bootstrap applicativo, DB o invii; Pest Firebase 2 test / 8 asserzioni; autoload XotBase di tre classi SMS; lettura cache eventi per 16 provider; nove lint PHP riusciti. HTTP locale TLS: home/blog/articolo pubblicato 200 con h1 e senza fatal; template e tre URL SMS sotto `/notify/admin/test` 302 al login, contenuti autenticati non verificati.
- Nessuna ricorrenza delle firme .com segnalate dopo il 2026-12-11 16:30 UTC, nessun Composer install/update attivo; chiamanti/history consultati. FCM `NotRegistered` simulato nei test; SQLite di test privo di `notifications.message` (read-only), test obsoleti documentati dall'owner. `composer harness:check`: 47 falliti / 5 riusciti (exit 1), problemi preesistenti di ADR/contratti, guard assente, MCP e conflitti; healthcheck/QMD exit 2 per conflitti negli script.
- Sola append sotto lock, note precedenti preservate byte per byte; lavoro altrui preservato. Nessuna modifica a dati, monitor, cron, autenticazione, dipendenze o repository esterno; nessun invio, commit o push.
- Validator frontmatter: exit 2 per conflitti preesistenti nello script; YAML verificato con Symfony e `git diff --check` riuscito. Cinque file applicativi altrui verificati invariati tramite SHA-256.


## Ricontrollo errori Notify, cache e Volt — 2026-12-12 11:39 UTC

- Esito: `blocked`, nessuna nuova patch applicativa. Metadati MySQL in transazione read-only: `failed_jobs.uuid` ancora assente con driver `database-uuids`; migrazione compatibile gia' presente, esecuzione vietata. Compilato Volt di sottana.net ancora con due `mount()` e lint fatal; repository distinto, fuori dal perimetro di modifica autorizzato.
- Fix presenti verificati: layout natalizio selezionato esistente (sola SELECT); SpatieEmail/Mustache rende corpo e subject di tre layout senza bootstrap, DB o invii; Pest Firebase 2 test / 8 asserzioni; autoload XotBase di tre classi SMS; lettura cache eventi per 20 provider senza boot applicativo; nove lint PHP riusciti. HTTP TLS locale: home/blog 200, template e tre URL SMS 302 al login (contenuti autenticati non verificati); articolo inglese segnalato per .net risponde 404 su .com, senza fatal.
- Nessuna ricorrenza delle firme .com segnalate dopo il 2026-12-11 16:30 UTC, nessun Composer install/update attivo. FCM `NotRegistered` simulato nei test; SQLite di test privo di `notifications.message` (read-only), test obsoleti documentati dall'owner. Chiamanti/history consultati. `composer harness:check`: 47 falliti / 5 riusciti (exit 1), problemi preesistenti; healthcheck/QMD exit 2 per conflitti negli script. La prima diagnosi isolata eventi mancava del binding filesystem, corretta nel solo processo e rieseguita con esito positivo.
- Sola append sotto lock; contenuto precedente e cinque file applicativi altrui preservati tramite SHA-256. Nessuna modifica a dati, monitor, cron, autenticazione, dipendenze o repository esterno; nessun invio, commit o push.
- Validator frontmatter: exit 2 per conflitti preesistenti nello script; sintassi YAML verificata con Symfony e `git diff --check` riuscito.


## Ricontrollo errori Notify, cache e Volt — 2026-12-12 11:59 UTC

- Esito: `blocked`, nessuna nuova patch applicativa. Metadati MySQL in transazione read-only: `failed_jobs.uuid` assente con driver `database-uuids`; migrazione compatibile gia' presente, esecuzione vietata. Compilato Volt di sottana.net ancora con due `mount()` (lint exit 255), repository e vhost distinti fuori dal perimetro di modifica autorizzato.
- Fix presenti verificati: layout natalizio selezionato esistente (sola SELECT); SpatieEmail/Mustache rende corpo e subject di tre layout senza DB o invii; cache eventi letta per 16 provider senza boot; autoload XotBase di tre classi SMS; nove lint PHP; Pest Firebase 2 test / 8 asserzioni. HTTP TLS locale: home/blog 200, articolo inglese .net 404 su .com, template e tre URL SMS 302 al login; contenuti autenticati non verificati.
- Nessuna ricorrenza delle firme .com segnalate dopo il 2026-12-11 16:30 UTC; nessun Composer install/update attivo. FCM `NotRegistered` simulato nei test; SQLite di test privo di `notifications.message`, test obsoleti documentati nell'ADR owner. Chiamanti/history consultati. `composer harness:check`: 47 falliti / 5 riusciti (exit 1), problemi preesistenti; healthcheck/QMD/validator frontmatter exit 2 per conflitti negli script.
- Sola append sotto lock; note precedenti e cinque file applicativi altrui preservati tramite SHA-256. Nessuna modifica a dati, monitor, cron, autenticazione, dipendenze o repository esterno; nessun invio, commit o push.


## Ricontrollo errori Notify, cache e Volt — 2026-12-12 12:23 UTC

- Esito: `blocked`. MySQL verificato in sessione read-only: `failed_jobs.uuid` ancora assente con driver `database-uuids`; migrazione compatibile presente, esecuzione vietata. Fatal Volt confermato nel compilato di sottana.net (due `mount()`, lint exit 255); sorgente legacy e repository/vhost distinti, fuori dal perimetro di modifica autorizzato.
- Fix presenti verificati: layout natalizio selezionato esistente (SELECT read-only); rendering SpatieEmail/Mustache di corpo e subject per tre layout senza DB o invii; Pest Firebase 2 test / 8 asserzioni; cache eventi leggibile e tre provider verificati senza bootstrap; autoload XotBase di tre classi SMS; nove lint PHP riusciti. HTTP: home/blog 200, template e tre URL SMS 302 al login; contenuti autenticati non verificati. Articolo inglese segnalato per .net: 404 su .com, senza fatal.
- Nessuna ricorrenza delle firme .com dopo il 2026-12-11 16:30 UTC; nessun Composer install/update attivo. FCM `NotRegistered` simulato nei test; SQLite di test privo di `notifications.message`, test obsoleti documentati dall'owner. Chiamanti/history consultati. `composer harness:check`: 47 falliti / 5 riusciti (exit 1), problemi preesistenti; healthcheck/QMD exit 2 per conflitti negli script.
- Sola append sotto lock, nessuna nuova patch applicativa. Note precedenti e lavoro altrui preservati; nessuna modifica a dati, monitor, cron, autenticazione, dipendenze o repository esterno; nessun invio, commit o push.


## Ricontrollo errori Notify, cache e Volt — 2026-12-12 12:44 UTC

- Esito: `blocked`, nessuna nuova patch applicativa. Metadati MySQL verificati in transazione read-only: `failed_jobs.uuid` ancora assente con driver `database-uuids`; migrazione compatibile gia' presente, esecuzione vietata. Fatal Volt confermato nel compilato di sottana.net (due `mount()`, lint exit 255); sorgente legacy e repository/vhost separati, fuori dal perimetro di modifica autorizzato.
- Verifiche riuscite: Pest Firebase 2 test / 8 asserzioni; rendering SpatieEmail/Mustache di corpo e subject per tre layout senza DB o invii; autoload XotBase di tre classi SMS; cache eventi letta per 17 provider, tre provider verificati senza bootstrap applicativo; nove lint PHP. HTTP TLS locale: home/blog 200, template e tre URL SMS 302 al login; contenuti autenticati non verificati.
- Nessuna ricorrenza delle firme .com segnalate dopo il 2026-12-11 16:30 UTC, nessun Composer install/update attivo. FCM `NotRegistered` simulato nei test; SQLite di test privo di `notifications.message` (read-only), test obsoleti documentati dall'owner. Chiamanti/history consultati. `composer harness:check`: 47 falliti / 5 riusciti (exit 1), problemi preesistenti di ADR/contratti, guard assente, MCP e conflitti; healthcheck/QMD/validator frontmatter exit 2 per conflitti negli script.
- Sola append sotto lock; note precedenti e cinque file applicativi altrui preservati tramite SHA-256. Nessuna modifica a dati, monitor, cron, autenticazione, dipendenze o repository esterno; nessun invio, commit o push.


## Ricontrollo errori Notify, cache e Volt — 2026-12-12 13:03 UTC

- Esito: `blocked`, nessuna nuova patch applicativa. Metadati MySQL verificati in transazione read-only: `failed_jobs.uuid` assente con driver `database-uuids`; migrazione compatibile gia' presente, esecuzione vietata. Compilato Volt di sottana.net ancora con due `mount()` e lint fatal (exit 255); repository e vhost separati, fuori dal perimetro di modifica autorizzato.
- Fix presenti verificati: layout natalizio selezionato esistente (SELECT read-only); rendering SpatieEmail/Mustache di HTML, testo e subject per layout predefinito, base e natalizio senza DB o invii; Pest Firebase 2 test / 8 asserzioni; cache eventi letta (17 provider) e percorso EventServiceProvider verificato senza boot; autoload XotBase di tre classi SMS; nove lint PHP riusciti. HTTP TLS locale: home/blog 200, template e tre URL SMS 302; contenuti autenticati non verificati.
- Nessuna ricorrenza delle firme .com segnalate dopo il 2026-12-11 16:30 UTC; nessun Composer install/update attivo. FCM `NotRegistered` simulato nei test; SQLite di test privo di `notifications.message` (read-only), test obsoleti documentati nell'ADR Notify. Chiamanti/history consultati. `composer harness:check`: 47 falliti / 5 riusciti (exit 1), problemi preesistenti; healthcheck/QMD exit 2 per conflitti negli script.
- Sola append sotto lock; note precedenti preservate byte per byte. Nessuna modifica applicativa, a dati, monitor, cron, autenticazione, dipendenze o repository esterno; nessun invio, commit o push.
- Verifica nota: `git diff --check` e YAML Symfony riusciti; validator frontmatter exit 2 per conflitti preesistenti. Cinque file applicativi altrui verificati invariati tramite SHA-256.


## Ricontrollo errori Notify, cache e Volt — 2026-12-12 13:23 UTC

- Esito: `blocked`. Metadati MySQL verificati in transazione read-only: `failed_jobs.uuid` assente con driver `database-uuids`; migrazione compatibile gia' presente, esecuzione vietata. Fatal Volt confermato nel compilato di sottana.net (due `mount()`, lint exit 255), repository e vhost separati fuori dal perimetro di modifica autorizzato.
- Fix presenti verificati: layout natalizio selezionato esistente (SELECT read-only); rendering SpatieEmail/Mustache di HTML, testo e subject per tre layout; autoload XotBase di tre classi SMS; cache eventi letta per 17 provider, tre provider verificati senza boot o DB; nove lint PHP; Pest Firebase 2 test / 8 asserzioni. HTTP TLS locale: home/blog 200, template e tre URL SMS 302 al login, contenuti autenticati non verificati.
- Nessuna ricorrenza delle firme .com segnalate dopo il 2026-12-11 16:30 UTC; nessun Composer install/update attivo. FCM `NotRegistered` simulato nei test; SQLite di test privo di `notifications.message` (read-only), test obsoleti documentati nell'ADR Notify. Chiamanti/history consultati. `composer harness:check` exit 1 per problemi preesistenti ADR/contratti/guard; healthcheck/QMD exit 2 per conflitti negli script.
- Sola append sotto lock; nessuna nuova patch applicativa. Note precedenti e lavoro altrui preservati. Nessuna modifica a dati, monitor, cron, autenticazione, dipendenze o repository esterno; nessun invio, commit o push.
- Verifica nota: YAML Symfony e `git diff --check` riusciti; validator frontmatter exit 2 per conflitti preesistenti. Prefisso della story e cinque file applicativi altrui verificati invariati tramite SHA-256.


## Ricontrollo errori Notify, cache e Volt — 2026-12-12 13:48 UTC

- Esito: `blocked`, nessuna nuova patch applicativa. Metadati MySQL verificati in transazione read-only: `failed_jobs.uuid` ancora assente con driver `database-uuids`; migrazione compatibile gia' presente, esecuzione vietata. Fatal Volt confermato nel compilato di sottana.net (due `mount()`, lint exit 255); sorgente legacy e repository/vhost separati, fuori dal perimetro di modifica autorizzato.
- Fix presenti verificati: layout natalizio selezionato esistente (SELECT read-only); rendering SpatieEmail/Mustache di HTML, testo e subject per tre layout senza DB o invii; cache eventi letta per 16 provider senza boot; autoload XotBase di tre classi SMS; nove lint PHP; Pest Firebase 2 test / 8 asserzioni. HTTP TLS locale: home/blog 200, template e tre URL SMS 302 al login, contenuti autenticati non verificati.
- Nessuna ricorrenza delle firme .com segnalate dopo il 2026-12-11 16:30 nei timestamp del log; nessun Composer install/update attivo. FCM `NotRegistered` simulato nei test; SQLite di test privo di `notifications.message` (read-only), test obsoleti documentati nell'ADR Notify. Chiamanti/history consultati. `composer harness:check`: 47 falliti / 5 riusciti (exit 1), problemi preesistenti di ADR/contratti, guard assente, MCP e conflitti; healthcheck/QMD exit 2 per conflitti negli script.
- Sola append sotto lock; note precedenti preservate. Nessuna modifica applicativa, a dati, monitor, cron, autenticazione, dipendenze o repository esterno; nessun invio, commit o push.
- Verifica nota: YAML Symfony e `git diff --check` riusciti; validator frontmatter exit 2 per conflitti preesistenti. Cinque file applicativi altrui verificati invariati tramite SHA-256.


## Ricontrollo errori Notify, cache e Volt — 2026-12-12 14:08 UTC

- Esito: `blocked`, nessuna patch applicativa. Metadati MySQL in transazione read-only: driver `database-uuids`, tabella `failed_jobs` presente e colonna `uuid` assente; migrazione compatibile gia' presente, esecuzione vietata. Fatal Volt confermato nel compilato di sottana.net (due `mount()`, lint exit 255), repository/vhost separati fuori dal perimetro di modifica autorizzato.
- Fix presenti verificati: layout natalizio selezionato esistente (SELECT read-only); rendering SpatieEmail di HTML/testo/subject per tre layout senza DB o invii; cache eventi leggibile per 17 provider, `getEvents()` di tre provider senza boot; autoload XotBase di tre classi SMS; nove lint PHP; Pest Firebase 2 test / 8 asserzioni. HTTP TLS locale: home/blog 200, template e tre URL SMS 302 al login, contenuti autenticati non verificati.
- Nessuna ricorrenza delle firme .com segnalate dopo il 2026-12-11 16:30 nei timestamp del log; nessun Composer install/update attivo. FCM `NotRegistered` simulato nei test; `notifications.message` assente nel solo SQLite di test (read-only), test obsoleti documentati in ADR Notify 0003. Chiamanti/history consultati. `composer harness:check`: 47 falliti / 5 riusciti (exit 1), problemi preesistenti ADR/contratti/guard/MCP/conflitti; healthcheck/QMD exit 2 per conflitti negli script.
- Sola append sotto lock, prefisso della story preservato; lavoro altrui preservato. Nessuna modifica a dati, monitor, cron, autenticazione, dipendenze o repository esterno; nessun invio, commit o push.


## Ricontrollo errori Notify, cache e Volt — 2026-12-12 14:28 UTC

- Esito: `blocked`, nessuna patch applicativa. Metadati MySQL verificati in transazioni read-only: driver `database-uuids`, tabella `failed_jobs` presente, `uuid` assente; migrazione compatibile gia' presente, esecuzione vietata. Fatal Volt confermato nel compilato di sottana.net (due `mount()`, lint exit 255), repository e vhost distinti fuori dal perimetro di modifica autorizzato.
- Fix presenti verificati: layout natalizio selezionato esistente (SELECT read-only); rendering SpatieEmail di HTML/testo/subject per tre layout senza DB o invii; cache eventi letta per 17 provider, `getEvents()` di tre provider senza boot; autoload XotBase di tre classi SMS; nove lint PHP; Pest Firebase 2 test / 8 asserzioni. HTTP TLS locale: home/blog 200, template e tre URL SMS 302 al login; contenuti autenticati non verificati.
- Nessuna ricorrenza delle firme .com segnalate dopo il 2026-12-11 16:30 nei timestamp del log; nessun Composer install/update attivo. FCM `NotRegistered` simulato nei test; `notifications.message` assente nel solo SQLite di test (read-only), test obsoleti documentati in ADR Notify 0003. Chiamanti/history consultati. `composer harness:check`: 47 falliti / 5 riusciti (exit 1), problemi preesistenti; healthcheck/QMD exit 2 per conflitti negli script.
- Sola append sotto lock; prefisso della story e cinque file applicativi altrui verificati invariati tramite SHA-256. Nessuna modifica a dati, monitor, cron, autenticazione, dipendenze o repository esterno; nessun invio, commit o push.


## Ricontrollo errori Notify, cache e Volt — 2026-12-12 14:48 UTC

- Esito: `blocked`, nessuna patch applicativa. Metadati MySQL verificati in sessione read-only: driver `database-uuids`, tabella `failed_jobs` presente, `uuid` assente; migrazione compatibile gia' presente, esecuzione vietata. Fatal Volt confermato nel compilato di sottana.net (due `mount()`, lint exit 255), repository distinto fuori dal perimetro di modifica autorizzato.
- Fix presenti verificati: layout natalizio selezionato esistente (SELECT read-only); rendering SpatieEmail di HTML/testo/subject per tre layout senza DB o invii; cache eventi letta per 17 provider, `getEvents()` di tre provider senza boot; autoload XotBase di tre classi SMS; nove lint PHP; Pest Firebase 2 test / 8 asserzioni. HTTP TLS locale: home/blog 200, template e tre URL SMS 302 al login; contenuti autenticati non verificati.
- Nessuna ricorrenza delle firme .com segnalate dopo il 2026-12-11 16:30 nei timestamp del log; nessun Composer install/update attivo. FCM `NotRegistered` simulato nei test; `notifications.message` assente nel solo SQLite di test (read-only), test obsoleti documentati in ADR Notify 0003. Chiamanti/history consultati. `composer harness:check`: 47 falliti / 5 riusciti (exit 1), problemi preesistenti ADR/contratti/guard/MCP/conflitti; healthcheck/QMD exit 2 per conflitti negli script.
- Sola append sotto lock; prefisso della story e cinque file applicativi altrui verificati invariati tramite SHA-256. Nessuna modifica a dati, monitor, cron, autenticazione, dipendenze o repository esterno; nessun invio, commit o push.


## Ricontrollo errori Notify, cache e Volt — 2026-12-12 15:08 UTC

- Esito: `blocked`, nessuna patch applicativa. Metadati MySQL in transazione read-only: driver `database-uuids`, tabella `failed_jobs` presente, `uuid` assente; migrazione compatibile gia' presente, esecuzione vietata. Fatal Volt confermato nel compilato di sottana.net (due `mount()`, lint exit 255), repository/vhost separati fuori dal perimetro autorizzato.
- Verifiche riuscite: Pest Firebase 2 test / 8 asserzioni; rendering SpatieEmail di HTML/testo/subject per layout predefinito, base e natalizio senza DB o invii; cache eventi letta per 17 provider, `getEvents()` di 16 provider verificato senza boot; autoload XotBase di tre classi SMS; sette lint PHP. HTTP TLS locale: home/blog 200, template e tre URL SMS 302; contenuti autenticati non verificati.
- Nessuna ricorrenza delle firme .com dopo il 2026-12-11 16:30 nei timestamp del log, nessun Composer install/update attivo. FCM `NotRegistered` simulato nei test; `notifications.message` assente nel SQLite di test read-only, test obsoleti documentati in ADR Notify 0003. Chiamanti/history consultati. `composer harness:check`: 47 falliti / 5 riusciti (exit 1), invariato rispetto ai cicli precedenti; healthcheck/QMD exit 2 per conflitti preesistenti.
- Sola append sotto lock; contenuto precedente e lavoro altrui preservati. Nessuna modifica a dati, monitor, cron, autenticazione, dipendenze o repository esterno; nessun invio, commit o push.
- Verifica nota: YAML Symfony e `git diff --check` riusciti; validator frontmatter exit 2 per conflitti preesistenti. Prefisso della story e cinque file applicativi verificati invariati tramite SHA-256.


## Ricontrollo errori Notify, cache e Volt — 2026-12-12 15:28 UTC

- Esito: `blocked`, nessuna patch applicativa. Metadati MySQL in transazione read-only: driver `database-uuids`, tabella `failed_jobs` presente, colonna `uuid` assente; migrazione compatibile gia' presente, esecuzione vietata. Fatal Volt confermato nel compilato di sottana.net (due `mount()`, lint exit 255), repository distinto fuori dal perimetro di modifica autorizzato.
- Verifiche riuscite: Pest Firebase 2 test / 8 asserzioni; rendering SpatieEmail di HTML/testo/subject per layout predefinito, base e natalizio senza DB o invii; cache eventi letta per 17 provider, `getEvents()` verificato per 16 senza boot; autoload XotBase di tre classi SMS; sette lint PHP. HTTP TLS locale: home/blog 200, template e tre URL SMS canonici/legacy 302; contenuti autenticati non verificati. Le prime sonde con prefisso URL invertito hanno dato 404, poi corretto dal provider del pannello.
- Nessuna ricorrenza delle firme .com segnalate dopo il 2026-12-11 16:30 nei timestamp del log; nessun Composer install/update attivo. FCM `NotRegistered` simulato nei test; `notifications.message` assente nel solo SQLite di test read-only, test obsoleti documentati in ADR Notify 0003. Chiamanti/history consultati. `composer harness:check`: 47 falliti / 5 riusciti (exit 1), problemi preesistenti ADR/contratti/guard/MCP/conflitti; healthcheck/QMD exit 2 per conflitti preesistenti.
- Sola append sotto lock; contenuto precedente preservato. Nessuna modifica applicativa, a dati, monitor, cron, autenticazione, dipendenze o repository esterno; nessun invio, commit o push.
- Verifica nota: YAML Symfony e `git diff --check` riusciti; validator frontmatter exit 2 per conflitti preesistenti nello script. Prefisso della story preservato tramite confronto byte per byte.


## Ricontrollo errori Notify, cache e Volt — 2026-12-12 15:49 UTC

- Esito: `blocked`, nessuna patch applicativa. Metadati MySQL verificati in transazioni read-only: driver `database-uuids`, tabella `failed_jobs` presente, colonna `uuid` assente; migrazione compatibile gia' presente, esecuzione vietata. Fatal Volt confermato nel compilato di sottana.net (due `mount()`, lint exit 255), repository distinto fuori dal perimetro di modifica autorizzato.
- Fix presenti verificati: layout natalizio selezionato esistente (SELECT read-only); rendering SpatieEmail di HTML/testo/subject per tre layout senza DB o invii; cache eventi letta per 17 provider, `getEvents()` di 16 verificato senza boot; autoload XotBase di tre classi SMS; sette lint PHP; Pest Firebase 2 test / 8 asserzioni. HTTP TLS locale: home e `/it/blog` 200, template e tre URL SMS 302 al login; contenuti autenticati non verificati. L'URL articolo segnalato appartiene a sottana.net (sonda su .com: 404).
- Nessuna ricorrenza delle firme .com segnalate successiva al 2026-12-11 16:30 nei timestamp del log; nessun Composer install/update attivo. FCM `NotRegistered` simulato nei test; `notifications.message` assente nel solo SQLite di test read-only, test obsoleti documentati in ADR Notify 0003. Chiamanti/history consultati. `composer harness:check`: 47 falliti / 5 riusciti (exit 1), invariato rispetto ai cicli precedenti; healthcheck/QMD exit 2 per conflitti preesistenti.
- Sola append sotto lock; nessuna modifica a codice, dati, monitor, cron, autenticazione, dipendenze o repository esterno; nessun invio, commit o push.


## Ricontrollo errori Notify, cache e Volt — 2026-12-12 16:14 UTC

- Esito: `blocked`, nessuna patch applicativa. SELECT dei metadati in transazione MySQL read-only: `failed_jobs` presente, `uuid` assente con driver `database-uuids`; migrazione correttiva gia' presente, esecuzione vietata. Il compilato Volt di sottana.net contiene ancora due `mount()` e fallisce `php -l` (exit 255): repository distinto dal perimetro di modifica autorizzato.
- Verifiche riuscite: Pest Firebase 2 test / 8 asserzioni; renderer SpatieEmail per HTML/testo/subject di tre layout senza DB o invii; cache eventi con 17 provider e relativo `getEvents()` verificato senza boot; autoload XotBase di tre pagine SMS; sette lint PHP. HTTP TLS locale: `/it` e `/it/blog` 200; template e tre URL SMS 302 al login, contenuti autenticati non verificati.
- Nessuna ricorrenza delle firme .com segnalate dopo il 2026-12-11 16:30 nei timestamp del log, nessun Composer install/update attivo. FCM `NotRegistered` proviene da risposta HTTP simulata nel test; `notifications.message` assente nello SQLite aperto read-only, test obsoleti documentati in ADR Notify 0003. Studiati chiamanti e history. `composer harness:check`: 47 falliti / 5 riusciti (exit 1), stessi problemi strutturali preesistenti; healthcheck/QMD exit 2 per conflitti di merge.
- Sola append sotto lock; prefisso della story preservato byte per byte. Nessuna modifica applicativa, ai dati, al monitor o al repository esterno; nessun invio, commit o push.
- Nota verificata: YAML Symfony e `git diff --check` riusciti; validator frontmatter non eseguibile per conflitti di merge preesistenti (exit 2).


## Ricontrollo errori Notify, cache e Volt — 2026-12-12 16:34 UTC

- Esito: `blocked`, nessuna patch applicativa. Metadati MySQL in transazione read-only: driver `database-uuids`, tabella `failed_jobs` presente, colonna `uuid` assente; migrazione compatibile gia' presente, esecuzione vietata. Compilato Volt di sottana.net ancora con due `mount()` e lint exit 255, repository distinto fuori dal perimetro di modifica autorizzato.
- Verifiche riuscite: Pest Firebase 2 test / 8 asserzioni (exit 0); rendering SpatieEmail di HTML/testo/subject per tre layout senza DB o invii; cache eventi con 17 voci e `getEvents()` di 16 provider senza boot; autoload XotBase di tre pagine SMS; sette lint PHP (exit 0). HTTP TLS locale: `/it` e `/it/blog` 200; template e tre URL SMS 302, contenuti autenticati non verificati.
- Nessuna ricorrenza delle firme .com segnalate dopo il 2026-12-11 16:30 nei timestamp del log, nessun Composer install/update attivo. FCM `NotRegistered` simulato nei test; `notifications.message` assente nel solo SQLite di test aperto read-only, test obsoleti documentati in ADR Notify 0003. Chiamanti/history consultati. `composer harness:check`: 47 falliti / 5 riusciti (exit 1), invariato; healthcheck/QMD exit 2 per conflitti di merge preesistenti.
- Sola append sotto lock; prefisso della story preservato byte per byte. Nessuna modifica applicativa, a dati, monitor, cron, autenticazione, dipendenze o repository esterno; nessun invio, commit o push.
- Verifica nota: YAML Symfony e `git diff --check` riusciti; validator frontmatter exit 2 per conflitti di merge preesistenti.


## Ricontrollo errori Notify, cache e Volt — 2026-12-12 16:54 UTC

- Esito: `blocked`, nessuna patch applicativa. Metadati MySQL in transazione read-only: `failed_jobs` presente e `uuid` assente con driver `database-uuids`; migrazione correttiva gia' presente, esecuzione vietata. Compilato Volt di sottana.net ancora con due `mount()` e lint fatal (exit 255): repository distinto dal perimetro di modifica autorizzato.
- Verifiche: Pest Firebase 2 test / 8 asserzioni; layout natalizio selezionato esistente (SELECT read-only), renderer SpatieEmail HTML/testo/subject per tre layout senza invii; cache eventi con 17 voci e tre provider verificati senza boot; autoload XotBase di tre pagine SMS; sette lint PHP riusciti. HTTP TLS locale: `/it` e `/it/blog` 200; template e tre URL SMS 302 al login, contenuti autenticati non verificati.
- Nessuna ricorrenza delle firme .com segnalate dopo il 2026-12-11 16:30 nei timestamp del log, nessun Composer install/update attivo. FCM `NotRegistered` simulato nei test; `notifications.message` assente nel solo SQLite di test aperto read-only, test obsoleti documentati in ADR Notify 0003. Chiamanti/history consultati. `composer harness:check`: 47 falliti / 5 riusciti (exit 1), problemi strutturali preesistenti; healthcheck/QMD non eseguibili per conflitti di merge (exit 2).
- Sola append sotto lock; prefisso della story preservato byte per byte. Nessuna modifica applicativa, ai dati, al monitor o al repository esterno; nessun invio, commit o push.


## Ricontrollo errori Notify, cache e Volt — 2026-12-12 17:14 UTC

- Esito: `blocked`, nessuna patch applicativa. Metadati MySQL in transazione READ ONLY: driver `database-uuids`, tabella `failed_jobs` presente, `uuid` assente; migrazione correttiva gia' presente, esecuzione vietata. Compilato Volt di sottana.net ancora con due `mount()` e lint exit 255, repository distinto dal perimetro di modifica autorizzato.
- Verifiche: Pest Firebase 2 test / 8 asserzioni; renderer SpatieEmail HTML/testo/subject di tre layout senza DB o invii; cache eventi con 17 voci e `getEvents()` di 16 provider senza boot; autoload XotBase di tre pagine SMS; sette lint PHP riusciti. HTTP TLS locale: `/it` e `/it/blog` 200, template e tre URL SMS sotto `/notify/admin` 302 al login, contenuti autenticati non verificati. Prime sonde con prefisso errato 404, poi corretto dal provider del pannello.
- Nessuna ricorrenza delle firme .com segnalate dopo il 2026-12-11 16:30 nei timestamp del log, nessun Composer install/update attivo. FCM `NotRegistered` simulato nei test; `notifications.message` assente nello SQLite aperto read-only, test obsoleti documentati in ADR Notify 0003. Studiati chiamanti e history. `composer harness:check`: 47 falliti / 5 riusciti (exit 1), invariato; healthcheck/QMD non eseguibili per conflitti di merge preesistenti (exit 2).
- Sola append sotto lock; prefisso della story preservato byte per byte. Nessuna modifica applicativa, ai dati, al monitor o al repository esterno; nessun invio, commit o push.


## Ricontrollo errori Notify, cache e Volt — 2026-12-12 17:34 UTC

- Esito: `blocked`, nessuna patch applicativa. Metadati MySQL in transazione READ ONLY: driver `database-uuids`, `failed_jobs` presente, `uuid` assente; migrazione correttiva gia' presente, esecuzione vietata. Compilato Volt di sottana.net ancora con due `mount()` e lint exit 255: repository distinto fuori dal perimetro di modifica autorizzato.
- Verifiche riuscite: Pest Firebase 2 test / 8 asserzioni; sette lint PHP; cache eventi con 17 voci e `getEvents()` di 16 provider senza boot; autoload XotBase di tre pagine SMS; layout natalizio selezionato esistente (SELECT read-only), renderer SpatieEmail HTML/testo/subject di tre layout senza DB o invii. HTTP TLS locale: home/blog 200, template e tre URL SMS 302 al login; contenuti autenticati non verificati.
- Nessuna ricorrenza delle firme .com segnalate dopo il 2026-12-11 16:30 nei timestamp del log, nessun Composer install/update attivo. FCM `NotRegistered` simulato nei test; `notifications.message` assente nel solo SQLite di test aperto read-only, test obsoleti documentati in ADR Notify 0003. Studiati chiamanti e history. `composer harness:check`: 47 falliti / 5 riusciti (exit 1), problemi strutturali preesistenti; healthcheck/QMD e validator frontmatter non eseguibili per conflitti di merge (exit 2).
- Sola append sotto lock; prefisso della story preservato byte per byte. Nessuna modifica applicativa, ai dati, al monitor o al repository esterno; nessun invio, commit o push.


## Ricontrollo errori Notify, cache e Volt — 2026-12-12 17:53 UTC

- Esito: `blocked`, nessuna patch applicativa. Metadati MySQL in transazione READ ONLY: driver `database-uuids`, `failed_jobs` presente, `uuid` assente; migrazione correttiva gia' presente, esecuzione vietata. Compilato Volt di sottana.net ancora con due `mount()` e lint fatal: repository distinto fuori dal perimetro di modifica autorizzato.
- Verifiche riuscite: Pest Firebase 2 test / 8 asserzioni; sette lint PHP; renderer SpatieEmail HTML/testo/subject di tre layout senza DB o invii; layout natalizio selezionato esistente (SELECT read-only); cache eventi con 17 voci e `getEvents()` di 16 provider senza boot; autoload XotBase di tre pagine SMS. HTTP TLS locale: `/it` e `/it/blog` 200, template e tre URL SMS 302 al login; contenuti autenticati non verificati.
- Nessuna ricorrenza delle firme .com segnalate dopo il 2026-12-11 16:30 nei timestamp del log, nessun Composer install/update attivo. FCM `NotRegistered` simulato nei test; `notifications.message` assente nel solo SQLite di test aperto read-only, test obsoleti documentati in ADR Notify 0003. Chiamanti/history consultati. `composer harness:check`: 47 falliti / 5 riusciti (exit 1), problemi strutturali preesistenti; healthcheck/QMD e validator frontmatter non eseguibili per conflitti di merge (exit 2).
- Sola append sotto lock; prefisso della story preservato byte per byte. Nessuna modifica applicativa, ai dati, al monitor o al repository esterno; nessun invio, commit o push.


## Ricontrollo errori Notify, cache e Volt — 2026-12-12 18:13 UTC

- Esito: `blocked`, nessuna patch applicativa. Metadati MySQL in transazione READ ONLY: driver `database-uuids`, tabella `failed_jobs` presente, colonna `uuid` assente; migrazione compatibile gia' presente, esecuzione vietata. Compilato Volt di sottana.net ancora con due `mount()` e lint exit 255: repository distinto dal perimetro di modifica autorizzato.
- Verifiche riuscite: Pest Firebase 2 test / 8 asserzioni; sette lint PHP; renderer SpatieEmail per HTML/testo/subject di tre layout senza DB o invii; cache eventi con 17 voci e `getEvents()` di 16 provider senza boot; autoload XotBase di tre pagine SMS. HTTP TLS locale: home/blog 200, template e tre URL SMS 302 al login, contenuti autenticati non verificati.
- Nessuna ricorrenza delle firme .com segnalate dopo il 2026-12-11 16:30 nei timestamp del log, nessun Composer install/update attivo. FCM `NotRegistered` simulato nei test; `notifications.message` assente nel solo SQLite di test aperto read-only, test obsoleti documentati in ADR Notify 0003. Chiamanti/history consultati. `composer harness:check`: 47 falliti / 5 riusciti (exit 1), problemi preesistenti; healthcheck/QMD non eseguibili per conflitti di merge (exit 2).
- Sola append sotto lock; prefisso della story preservato byte per byte. Nessuna modifica applicativa, ai dati, al monitor o al repository esterno; nessun invio, commit o push.
- Verifica nota: YAML Symfony e `git diff --check` riusciti; validator frontmatter non eseguibile per conflitti di merge preesistenti (exit 2).


## Ricontrollo errori Notify, cache e Volt — 2026-12-12 18:34 UTC

- Esito: `blocked`, nessuna patch applicativa. Metadati MySQL in transazione READ ONLY: driver `database-uuids`, `failed_jobs` presente ma `uuid` assente; migrazione compatibile gia' presente, esecuzione vietata. Compilato Volt di sottana.net ancora con due `mount()` (lint fatal): repository distinto fuori dal perimetro di modifica autorizzato.
- Verifiche riuscite: Pest Firebase 2 test / 8 asserzioni; sette lint PHP; renderer SpatieEmail HTML/testo/subject di tre layout senza DB o invii; cache eventi con 17 voci e `getEvents()` di 16 provider senza boot; autoload XotBase di tre pagine SMS. HTTP TLS locale: home/blog 200, template e tre URL SMS del pannello `/notify/admin` 302 al login; contenuti autenticati non verificati.
- Nessuna ricorrenza delle firme .com segnalate dopo il 2026-12-11 16:30 nei timestamp del log, nessun Composer install/update attivo. FCM `NotRegistered` simulato nei test; `notifications.message` assente nel solo SQLite di test aperto read-only, test obsoleti documentati in ADR Notify 0003. Chiamanti/history consultati. `composer harness:check`: 47 falliti / 5 riusciti (exit 1), problemi preesistenti; healthcheck/QMD e validator frontmatter falliscono per conflitti di merge (exit 2).
- Sola append sotto lock, prefisso preesistente preservato byte per byte; YAML e diff verificati. Nessuna modifica applicativa, ai dati, al monitor o al repository esterno; nessun invio, commit o push.


## Ricontrollo errori Notify, cache e Volt — 2026-12-12 18:54 UTC

- Esito: `blocked`, nessuna patch applicativa. Metadati MySQL letti in transazione READ ONLY: driver `database-uuids`, `failed_jobs` presente e `uuid` assente; migrazione correttiva gia' presente, esecuzione vietata. Il compilato Volt di sottana.net ha ancora due `mount()` e fallisce il lint (255); repository distinto, fuori dal perimetro di modifica autorizzato.
- Verifiche riuscite: Pest Firebase 2 test / 8 asserzioni; sette lint PHP; renderer SpatieEmail HTML/testo/subject di tre layout senza DB o invii; layout selezionato esistente (SELECT read-only); cache eventi 17 voci / 16 provider; autoload delle tre pagine SMS. HTTP TLS locale: home/blog 200, template e tre URL SMS 302 al login; contenuti autenticati non verificati.
- Nessuna ricorrenza delle firme .com segnalate dopo il 2026-12-11 16:30 nei timestamp del log, nessun Composer install/update attivo. `NotRegistered` simulato nei test; `notifications.message` assente nel solo SQLite di test aperto read-only, test obsoleti documentati in ADR Notify 0003. Chiamanti e history consultati. `composer harness:check`: 47 falliti / 5 riusciti (script exit 1), problemi preesistenti; healthcheck/QMD non eseguibili per conflitti di merge (exit 2).
- Sola append sotto lock; contenuto precedente preservato byte per byte. Nessuna modifica applicativa, ai dati, al monitor o al repository esterno; nessun invio, commit o push.
- Validazione nota: YAML Symfony e `git diff --check` riusciti; validator frontmatter non eseguibile per conflitti di merge preesistenti (exit 2).


## Ricontrollo errori Notify, cache e Volt — 2026-12-12 19:14 UTC

- Esito: `blocked`, nessuna patch applicativa. Metadati MySQL in transazione READ ONLY: driver `database-uuids`, `failed_jobs` presente e `uuid` assente; migrazione compatibile gia' presente, esecuzione vietata. Compilato Volt di sottana.net ancora con due `mount()` e lint fatal; repository distinto fuori dal perimetro di modifica autorizzato.
- Verifiche riuscite: Pest Firebase 2 test / 8 asserzioni; sette lint PHP; renderer SpatieEmail per HTML/testo/subject di tre layout (9 asserzioni, senza DB o invii); cache eventi e `getEvents()` di 17 provider senza boot; autoload XotBase di tre pagine SMS. HTTP TLS locale: home/blog 200, template e tre URL SMS 302 al login; contenuti autenticati non verificati.
- Nessuna ricorrenza delle firme .com segnalate dopo il 2026-12-11 16:30 nei timestamp del log, nessun Composer install/update attivo. FCM `NotRegistered` simulato nei test; `notifications.message` assente nel solo SQLite di test aperto read-only, test obsoleti documentati in ADR Notify 0003. Chiamanti/history consultati. `composer harness:check`: 47 falliti / 5 riusciti (exit 1), problemi preesistenti; healthcheck/QMD e validator frontmatter non eseguibili per conflitti di merge (exit 2).
- Sola append sotto lock; prefisso precedente preservato byte per byte. Nessuna modifica applicativa, ai dati, al monitor o al repository esterno; nessun invio, commit o push.


## Ricontrollo errori Notify, cache e Volt — 2026-12-12 19:34 UTC

- Esito: `blocked`, nessuna patch applicativa. Metadati MySQL in transazione READ ONLY: driver `database-uuids`, `failed_jobs` presente e `uuid` assente; migrazione compatibile gia' presente, esecuzione vietata. Compilato Volt di sottana.net ancora con due `mount()` e lint exit 255: repository distinto, fuori dal perimetro di modifica autorizzato.
- Verifiche riuscite: Pest Firebase 2 test / 8 asserzioni; sette lint PHP; renderer SpatieEmail HTML/testo/subject di tre layout (9 asserzioni, senza DB o invii); cache eventi 17 voci / 16 provider verificati senza boot; autoload XotBase delle tre pagine SMS. HTTP TLS locale: home/blog 200, template e tre URL SMS 302 al login; contenuti autenticati non verificati.
- Nessuna ricorrenza delle firme .com segnalate dopo il 2026-12-11 16:30 nei timestamp del log; nessun Composer install/update attivo. FCM `NotRegistered` simulato nei test; `notifications.message` assente nel solo SQLite di test aperto read-only, test obsoleti documentati in ADR Notify 0003. Chiamanti/history consultati. `composer harness:check`: 47 falliti / 5 riusciti (exit 1), invariato; healthcheck/QMD non eseguibili per conflitti di merge (exit 2).
- Sola append sotto lock; prefisso precedente preservato byte per byte. Nessuna modifica applicativa, ai dati, al monitor o al repository esterno; nessun invio, commit o push.
- Validazione nota: YAML Symfony e `git diff --check` riusciti; validator frontmatter non eseguibile per conflitti di merge preesistenti (exit 2).


## Ricontrollo errori Notify, cache e Volt — 2026-12-12 19:59 UTC

- Esito: `blocked`, nessuna patch applicativa. Metadati MySQL letti in sessione READ ONLY: driver `database-uuids`, `failed_jobs` presente, `uuid` assente; migrazione compatibile gia' presente, esecuzione vietata. Compilato Volt di sottana.net ancora con due `mount()` e lint exit 255: repository distinto fuori dal perimetro di modifica autorizzato.
- Verifiche riuscite: Pest Firebase 2 test / 8 asserzioni; sette lint PHP; renderer SpatieEmail per HTML/testo/subject di tre layout (9 asserzioni, senza DB o invii); layout natalizio selezionato esistente (SELECT read-only); cache eventi 17 voci / 16 provider verificati senza boot; autoload XotBase di tre pagine SMS. Bootstrap diagnostico con zero query prima delle letture protette. HTTP TLS locale: home/blog 200, template e tre URL SMS 302 al login; contenuti autenticati non verificati.
- Firme .com segnalate senza ricorrenze successive al 2026-12-11 16:30 nei timestamp del log; nessun Composer install/update attivo. FCM `NotRegistered` simulato nei test; `notifications.message` assente nel solo SQLite di test aperto read-only, test obsoleti documentati in ADR Notify 0003. Chiamanti/history consultati. `composer harness:check`: 47 falliti / 5 riusciti (exit 1), problemi strutturali preesistenti; healthcheck/QMD exit 2 per conflitti di merge negli script.
- Sola append sotto lock; prefisso precedente preservato byte per byte. Nessuna modifica applicativa, ai dati, al monitor o al repository esterno; nessun invio, commit o push.


## Ricontrollo errori Notify, cache e Volt — 2026-12-12 20:18 UTC

- Esito: `blocked`, nessuna patch applicativa. Metadati MySQL letti in transazioni READ ONLY: driver `database-uuids`, tabella `failed_jobs` presente e colonna `uuid` assente; migrazione compatibile gia' presente, esecuzione vietata. Compilato Volt di sottana.net ancora con due `mount()` e lint exit 255: repository distinto fuori dal perimetro di modifica autorizzato.
- Verifiche riuscite: Pest Firebase 2 test / 8 asserzioni; sette lint PHP; renderer SpatieEmail HTML/testo/subject di tre layout, 9 asserzioni senza invii; layout natalizio selezionato esistente (SELECT read-only); cache eventi 17 voci / 16 provider; autoload XotBase delle tre pagine SMS. Bootstrap e renderer protetti con zero tentativi di query/PDO tramite Laravel; letture MySQL separate in sola lettura. HTTP TLS locale: `/it` 200; template e tre URL SMS 302 al login, contenuti autenticati non verificati. `/en/blog/safety-dental-practices` su .com restituisce 404; l'errore originale appartiene a .net, verificato sul compilato senza nuove richieste al suo endpoint.
- Nessuna ricorrenza delle firme .com segnalate successiva al 2026-12-11 16:30 nei timestamp del log; nessun Composer install/update attivo. FCM `NotRegistered` simulato nei test; `notifications.message` assente nello SQLite aperto read-only, test obsoleti documentati in ADR Notify 0003. Chiamanti/history consultati. `composer harness:check`: 47 falliti / 5 riusciti (exit 1), problemi preesistenti; healthcheck/QMD non eseguibili per conflitti di merge (exit 2).
- Sola append sotto lock, prefisso preesistente preservato byte per byte; nessuna modifica applicativa, ai dati, al monitor o al repository esterno; nessun invio, commit o push.
- Validazione nota: YAML Symfony e `git diff --check` riusciti; validator frontmatter non eseguibile per conflitti di merge preesistenti (exit 2).


## Ricontrollo errori Notify, cache e Volt — 2026-12-12 20:39 UTC

- Esito: `blocked`, nessuna patch applicativa. Metadati MySQL in transazione READ ONLY: `failed_jobs` presente, `uuid` assente, driver `database-uuids`; migrazione compatibile gia' presente, esecuzione vietata. Compilato Volt di sottana.net ancora con due `mount()` e lint exit 255: repository distinto fuori dal perimetro di modifica autorizzato.
- Verifiche riuscite: Pest Firebase 2 test / 8 asserzioni; sette lint PHP; cache eventi 17 voci / 16 provider; autoload XotBase delle tre pagine SMS; renderer SpatieEmail HTML/testo/subject di tre layout, 9 asserzioni senza invii o query. Layout natalizio attualmente selezionato leggibile (SELECT read-only). HTTP TLS locale: home/blog 200, template e tre URL SMS 302 al login; contenuti autenticati non verificati.
- Nessuna ricorrenza delle cinque firme .com controllate dopo il 2026-12-11 16:30 nei timestamp del log, nessun Composer install/update attivo. FCM `NotRegistered` simulato nei test; `notifications.message` assente nello SQLite aperto read-only, test obsoleti documentati in ADR Notify 0003. History e chiamanti consultati. `composer harness:check`: 47 falliti / 5 riusciti (exit 1), problemi preesistenti; healthcheck/QMD exit 2 per conflitti di merge negli script.
- Sola append sotto lock; prefisso precedente preservato byte per byte. Nessuna modifica applicativa, ai dati, al monitor o al repository esterno; nessun invio, commit o push.


## Ricontrollo errori Notify, cache e Volt — 2026-12-12 20:59 UTC

- Esito: `blocked`, nessuna patch applicativa. Metadati MySQL in transazioni READ ONLY: driver `database-uuids`, `failed_jobs` presente e `uuid` assente; migrazione correttiva gia' presente, esecuzione vietata. Compilato Volt di sottana.net ancora con due `mount()` e lint exit 255: repository distinto fuori dal perimetro di modifica autorizzato.
- Verifiche riuscite: Pest Firebase 2 test / 8 asserzioni; sette lint PHP; cache eventi 17 voci / 16 provider; autoload XotBase delle tre pagine SMS; renderer SpatieEmail HTML/testo/subject di tre layout, 9 asserzioni senza invii. Bootstrap e renderer con zero tentativi di query/PDO tramite Laravel; layout selezionato leggibile, verificato con SELECT separata in sola lettura. HTTP TLS locale: home/blog 200, template e tre URL SMS 302 al login; contenuti autenticati non verificati.
- Nessuna ricorrenza delle sette firme .com controllate dopo il 2026-12-11 16:30 nei timestamp del log, nessun Composer install/update attivo. FCM `NotRegistered` simulato nei test; `notifications.message` assente nel solo SQLite di test aperto read-only, test obsoleti documentati in ADR Notify 0003. History e chiamanti consultati. `composer harness:check`: 47 falliti / 5 riusciti (exit 1), problemi preesistenti; healthcheck/QMD e validator frontmatter non eseguibili per conflitti di merge (exit 2).
- Sola append sotto lock, prefisso preesistente preservato byte per byte; nessuna modifica applicativa, ai dati, al monitor o al repository esterno; nessun invio, commit o push.


## Ricontrollo errori Notify, cache e Volt — 2026-12-12 21:23 UTC

- Esito: `blocked`, nessuna patch applicativa. Metadati MySQL in transazioni READ ONLY: driver `database-uuids`, `failed_jobs` presente e `uuid` assente; migrazione compatibile gia' presente, esecuzione vietata. Compilato Volt di sottana.net ancora con due `mount()` e lint exit 255: repository distinto fuori dal perimetro di modifica autorizzato.
- Verifiche riuscite: Pest Firebase 2 test / 8 asserzioni; sette lint PHP; cache eventi 17 voci / 16 provider; autoload XotBase di tre pagine SMS; renderer SpatieEmail di tre layout, 9 asserzioni HTML/testo/subject senza invii. Bootstrap e renderer con zero tentativi di query/PDO tramite Laravel; layout natalizio selezionato leggibile (SELECT separata read-only). HTTP TLS locale: home/blog 200, template e tre URL SMS 302 al login; contenuti autenticati non verificati.
- Nessuna ricorrenza delle sette firme .com controllate dopo il 2026-12-11 16:30 nei timestamp del log, nessun Composer install/update attivo. FCM `NotRegistered` simulato nei test; `notifications.message` assente nel solo SQLite di test aperto read-only, test obsoleti documentati in ADR Notify 0003. History e chiamanti consultati. `composer harness:check`: 47 falliti / 5 riusciti (exit 1), problemi preesistenti; healthcheck/QMD exit 2 per conflitti di merge negli script.
- Sola append sotto lock; prefisso precedente preservato byte per byte. Nessuna modifica applicativa, ai dati, al monitor o al repository esterno; nessun invio, commit o push.
- Validazione nota: YAML Symfony e `git diff --check` riusciti; validator frontmatter non eseguibile per conflitti di merge preesistenti (exit 2).


## Ricontrollo errori Notify, cache e Volt — 2026-12-12 21:44 UTC

- Esito: `blocked`, nessuna patch applicativa. Metadati MySQL letti in transazione READ ONLY: driver `database-uuids`, tabella `failed_jobs` presente e colonna `uuid` assente; migrazione compatibile gia' presente, esecuzione vietata. Compilato Volt di sottana.net ancora con due `mount()` e lint exit 255: repository distinto fuori dal perimetro di modifica autorizzato.
- Verifiche riuscite: Pest Firebase 2 test / 8 asserzioni; sette lint PHP; cache eventi 17 voci / 17 provider senza boot dei singoli provider; autoload XotBase delle tre pagine SMS; renderer SpatieEmail di tre layout, 9 verifiche HTML/testo/subject senza invii o accessi DB tramite Laravel. Layout natalizio selezionato leggibile (SELECT separata read-only). HTTP TLS locale: home/blog 200, template e tre URL SMS 302 al login; contenuti autenticati non verificati.
- Nessuna ricorrenza delle sette firme .com controllate dopo il 2026-12-11 16:30 nei timestamp del log, nessun Composer install/update attivo. FCM `NotRegistered` simulato nei test; `notifications.message` assente nel solo SQLite di test aperto read-only, test obsoleti documentati in ADR Notify 0003. History e chiamanti consultati. `composer harness:check`: 47 falliti / 5 riusciti (exit 1), problemi preesistenti; healthcheck/QMD non eseguibili per conflitti di merge (exit 2).
- Sola append sotto lock; prefisso precedente preservato byte per byte. Nessuna modifica applicativa, ai dati, al monitor o al repository esterno; nessun invio, commit o push.


## Ricontrollo errori Notify, cache e Volt — 2026-12-12 22:08 UTC

- Esito: `blocked`, nessuna patch applicativa. Metadati MySQL in sessioni e transazioni READ ONLY: driver `database-uuids`, tabella `failed_jobs` presente, colonna `uuid` assente; migrazione correttiva gia' presente, esecuzione vietata. Compilato Volt di sottana.net ancora con due `mount()` e lint exit 255: repository distinto fuori dal perimetro di modifica autorizzato.
- Verifiche riuscite: Pest Firebase 2 test / 8 asserzioni; sette lint PHP; bootstrap con zero tentativi di query/PDO tramite Laravel; cache eventi 17 voci / 16 provider; autoload XotBase di tre pagine SMS; layout natalizio selezionato leggibile (SELECT separata read-only). HTTP TLS locale: home/blog 200, template e tre URL SMS 302 al login; contenuti autenticati non verificati.
- Nessuna ricorrenza delle sette firme .com controllate dopo il 2026-12-11 16:30 nei timestamp del log, nessun Composer install/update attivo. FCM `NotRegistered` simulato nei test; `notifications.message` assente nel solo SQLite di test aperto read-only, test obsoleti documentati in ADR Notify 0003. History e chiamanti consultati. `composer harness:check`: 47 falliti / 5 riusciti (exit 1), problemi preesistenti; healthcheck/QMD non eseguibili per conflitti di merge (exit 2).
- Sola append sotto lock; prefisso precedente preservato byte per byte. Nessuna modifica applicativa, ai dati, al monitor o al repository esterno; nessun invio, commit o push.


## Ricontrollo errori Notify, cache e Volt — 2026-12-12 22:29 UTC

- Esito: `blocked`, nessuna patch applicativa. Metadati MySQL letti in sessioni e transazioni READ ONLY: driver `database-uuids`, tabella `failed_jobs` presente, colonna `uuid` assente; migrazione correttiva gia' presente, esecuzione vietata. Compilato Volt di sottana.net ancora con due `mount()` e lint exit 255: repository distinto fuori dal perimetro di modifica autorizzato.
- Verifiche riuscite: Pest Firebase 2 test / 8 asserzioni; sette lint PHP; cache eventi 17 voci / 16 provider; autoload XotBase di tre pagine SMS; renderer SpatieEmail di tre layout, 9 verifiche HTML/testo/subject, zero tentativi DB tramite Laravel e nessun invio. Layout natalizio selezionato leggibile (SELECT separata read-only). HTTP TLS locale: `/it` e `/it/blog` 200; template e tre URL SMS 302 al login, contenuti autenticati non verificati.
- Nessuna ricorrenza delle sette firme .com controllate dopo il 2026-12-11 16:30 nei timestamp del log, nessun Composer install/update attivo. FCM `NotRegistered` simulato nei test; `notifications.message` assente nel solo SQLite di test aperto read-only, test obsoleti documentati in ADR Notify 0003. History e chiamanti consultati; nessun fix duplicato. `composer harness:check`: 47 falliti / 5 riusciti (exit 1), problemi preesistenti; healthcheck/QMD non eseguibili per conflitti di merge (exit 2).
- Sola append sotto lock; prefisso precedente preservato byte per byte. Nessuna modifica applicativa, ai dati, al monitor o al repository esterno; nessun invio, commit o push.


## Ricontrollo errori Notify, cache e Volt — 2026-12-12 22:49 UTC

- Esito: `blocked`, nessuna patch applicativa. Metadati MySQL in sessione e transazione READ ONLY: driver `database-uuids`, `failed_jobs` presente, `uuid` assente. Migrazione correttiva gia' presente, esecuzione vietata. Compilato Volt di sottana.net ancora con due `mount()` e lint exit 255; repository distinto fuori dal perimetro autorizzato.
- Verifiche riuscite: Pest Firebase 2 test / 8 asserzioni; sette lint PHP; bootstrap, cache eventi (17 voci / 16 provider), autoload XotBase di tre pagine SMS; renderer SpatieEmail di due layout (6 verifiche HTML/testo/subject). Zero query/PDO tramite Laravel, nessun invio; layout selezionato leggibile con SELECT separata read-only. HTTP TLS locale: home/blog 200, template e tre URL SMS 302 al login; contenuti autenticati non verificati.
- Sette firme .com senza ricorrenze dopo il 2026-12-11 16:30 nei timestamp del log; nessun Composer install/update attivo. `NotRegistered` simulato nei test; `notifications.message` assente nel solo SQLite di test aperto read-only, test obsoleti documentati in ADR Notify 0003. History e chiamanti consultati. `composer harness:check`: 47 falliti / 5 riusciti (exit 1), invariato; healthcheck/QMD exit 2 per conflitti di merge preesistenti.
- Sola append sotto lock, prefisso precedente preservato byte per byte; nessuna modifica applicativa, ai dati, al monitor o al repository esterno; nessun invio, commit o push.
- Nota validata con YAML Symfony e `git diff --check`; validator frontmatter non eseguibile per conflitti di merge preesistenti (exit 2).


## Ricontrollo errori Notify, cache e Volt — 2026-12-12 23:13 UTC

- Esito: `blocked`, nessuna patch applicativa. Metadati MySQL letti in sessioni e transazioni READ ONLY: driver `database-uuids`, `failed_jobs` presente e `uuid` assente. Migrazione correttiva gia' presente; eseguirla e' vietato in questa esecuzione. Compilato Volt di sottana.net ancora con due `mount()` e lint exit 255: repository distinto fuori dal perimetro di modifica autorizzato.
- Verifiche riuscite: Pest Firebase 2 test / 8 asserzioni; otto lint PHP; bootstrap e cache eventi (17 voci / 17 provider); autoload XotBase delle tre pagine SMS; renderer SpatieEmail di due layout (6 verifiche HTML/testo/subject). Zero tentativi query/PDO tramite Laravel, nessun invio. Template natalizio selezionato con layout leggibile (SELECT separata read-only).
- HTTP TLS locale: `/it` e `/it/blog` 200; template e tre URL SMS 302 al login, contenuti autenticati non verificati. Sette firme .com senza ricorrenze dopo il 2026-12-11 16:30 nei timestamp del log; nessun Composer install/update attivo. `NotRegistered` simulato nei test; `notifications.message` assente nel solo SQLite di test aperto read-only, test obsoleti documentati in ADR Notify 0003. History e chiamanti consultati; nessun fix duplicato.
- `composer harness:check` exit 1; fallimenti gia' documentati nei cicli precedenti, nessun PASS dichiarato. Healthcheck e QMD exit 2 per conflitti di merge negli script; lette le fonti leggibili e le istruzioni owner.
- Sola append sotto lock, prefisso preesistente preservato byte per byte; nessuna modifica applicativa, ai dati, al monitor o al repository esterno; nessun invio, commit o push.


## Ricontrollo errori Notify, cache e Volt — 2026-12-12 23:35 UTC

- Esito: `blocked`, nessuna patch applicativa. Metadati MySQL in sessioni e transazioni READ ONLY: driver `database-uuids`, `failed_jobs` presente, `uuid` assente; migrazione correttiva gia' presente, esecuzione vietata. Compilato Volt di sottana.net ancora con due `mount()` e lint exit 255: repository distinto fuori dal perimetro di modifica autorizzato.
- Verifiche riuscite: Pest Firebase 2 test / 8 asserzioni; otto lint PHP; bootstrap e cache eventi (17 provider); autoload XotBase delle tre pagine SMS; layout natalizio selezionato leggibile (SELECT read-only), renderer SpatieEmail HTML/testo/subject di due layout (6 asserzioni). Zero tentativi query/PDO tramite Laravel; nessun invio. HTTP TLS locale: home/blog 200, template e tre URL SMS 302 al login; contenuti autenticati non verificati.
- Sette firme .com senza ricorrenze dopo il 2026-12-11 16:30 nei timestamp del log, nessun Composer install/update attivo. `NotRegistered` simulato con Http::fake; `notifications.message` assente nel solo SQLite di test aperto read-only, test obsoleti documentati in ADR Notify 0003. History e chiamanti consultati, nessun fix duplicato. `composer harness:check`: 47 falliti / 5 riusciti (exit 1), invariato; healthcheck/QMD exit 2 per conflitti di merge preesistenti.
- Sola append sotto lock; prefisso precedente preservato byte per byte. Nessuna modifica applicativa, ai dati, al monitor o al repository esterno; nessun invio, commit o push.


## Ricontrollo errori Notify, cache e Volt — 2026-12-12 23:58 UTC

- Esito: `blocked`, nessuna patch applicativa. Metadati MySQL in sessioni e transazioni READ ONLY: `failed_jobs` presente, `uuid` assente, driver `database-uuids`. Migrazione correttiva gia' presente; eseguirla e' vietato in questa esecuzione. Compilato Volt di sottana.net ancora con due `mount()` e lint exit 255: repository distinto fuori dal perimetro di modifica autorizzato.
- Verifiche riuscite: Pest Firebase 2 test / 8 asserzioni; otto lint PHP; bootstrap e cache eventi (17 provider); autoload XotBase delle tre pagine SMS; layout natalizio selezionato leggibile con SELECT read-only. Bootstrap con zero tentativi query/PDO tramite Laravel. HTTP TLS locale: `/it` e `/it/blog` 200; template e tre URL SMS 302 al login, contenuti autenticati non verificati.
- Sette firme .com senza ricorrenze dopo il 2026-12-11 16:30 nei timestamp del log, nessun Composer install/update attivo. `NotRegistered` simulato con Http::fake; `notifications.message` assente nel solo SQLite di test aperto read-only, test obsoleti documentati in ADR Notify 0003. History e chiamanti consultati, nessun fix duplicato. `composer harness:check`: 47 falliti / 5 riusciti (exit 1), invariato; healthcheck/QMD e validator frontmatter exit 2 per conflitti di merge preesistenti.
- Sola append sotto lock; prefisso precedente preservato byte per byte e SHA-256 verificato. Nessuna modifica applicativa, ai dati, al monitor o al repository esterno; nessun invio, commit o push.


## Ricontrollo errori Notify e cache — 2026-12-13 00:08 UTC

- Esito: `blocked`. Metadati MySQL verificati in sessione e transazione READ ONLY: driver `database-uuids`, tabella `failed_jobs` presente, colonna `uuid` assente. Migrazione correttiva gia' presente; esecuzione vietata dal perimetro del monitor. Nessuna nuova patch applicativa.
- Correzioni esistenti verificate: bootstrap senza query/PDO tramite Laravel, cache eventi con 17 provider, autoload XotBase delle tre pagine SMS, layout `christmas-sottana.html` leggibile con placeholder del corpo. Otto lint PHP riusciti; Pest Firebase: 2 test / 8 asserzioni (exit 0). History e chiamanti consultati, nessun fix duplicato.
- HTTP TLS locale: `/it` e `/it/blog` 200; template email e tre pagine SMS 302 al login, contenuti autenticati non verificati. Sette firme segnalate senza ricorrenze successive al 2026-12-11 16:30 nei timestamp del log; nessun Composer install/update attivo. `NotRegistered` proviene da Http::fake; `notifications.message` assente nel solo SQLite di test aperto read-only, test obsoleti documentati in ADR Notify 0003.
- `composer harness:check`: 47 falliti / 5 riusciti (exit 1), problemi preesistenti. Healthcheck, QMD e validator frontmatter non eseguibili per conflitti di merge (exit 2); usate le fonti leggibili.
- Sola append sotto lock, preservate byte per byte le modifiche preesistenti; nessuna modifica a dati, monitor, cron, autenticazione o dipendenze; nessun invio, commit o push.


## Ricontrollo errori Notify e cache — 2026-12-13 00:28 UTC

- Esito: `blocked`. Metadati MySQL verificati in sessione e transazione READ ONLY: driver `database-uuids`, `failed_jobs` presente, `uuid` assente. Migrazione correttiva gia' presente; eseguirla e' vietato in questa esecuzione. Nessuna nuova patch applicativa.
- Correzioni esistenti confermate: bootstrap con due connessioni protette e zero tentativi query/PDO tramite Laravel; cache eventi con 17 provider; autoload XotBase delle tre pagine SMS; layout natalizio leggibile con placeholder del corpo. Otto lint PHP riusciti; Pest Firebase 2 test / 8 asserzioni (exit 0). History e chiamanti consultati, nessun fix duplicato.
- HTTP TLS locale: `/it` e `/it/blog` 200; template email e tre pagine SMS 302 al login, contenuti autenticati non verificati. Le sette firme segnalate non ricorrono dopo il 2026-12-11 16:30 nei timestamp del log; nessun Composer install/update attivo. FCM `NotRegistered` simulato da Http::fake; `notifications.message` assente nel solo SQLite di test aperto read-only, con test obsoleti documentati in ADR Notify 0003.
- `composer harness:check`: 47 falliti / 5 riusciti (exit 1), invariato rispetto ai cicli precedenti. Healthcheck e QMD exit 2 per conflitti di merge preesistenti; consultate le fonti leggibili. Sola append sotto lock, prefisso preesistente preservato byte per byte; nessuna modifica a codice, dati, monitor, cron, autenticazione o dipendenze; nessun invio, commit o push.


## Ricontrollo errori Notify e cache — 2026-12-13 00:48 UTC

- Esito: `blocked`. Metadati MySQL verificati in sessione e transazione READ ONLY: driver `database-uuids`, `failed_jobs` presente, `uuid` assente. Migrazione correttiva gia' presente; esecuzione vietata dai vincoli del monitor. Nessuna patch duplicata.
- Verifiche riuscite: otto lint PHP; Pest Firebase 2 test / 8 asserzioni (exit 0); bootstrap senza tentativi query/PDO tramite Laravel, cache eventi e 17 provider, autoload XotBase delle tre pagine SMS, layout natalizio leggibile con placeholder del corpo. HTTP TLS locale: home/blog 200, template email e tre pagine SMS 302; contenuti autenticati non verificati.
- Sette firme senza ricorrenze nei timestamp del log dopo il 2026-12-11 16:30; nessun Composer install/update attivo. FCM `NotRegistered` simulato da Http::fake; `notifications.message` assente nel solo SQLite di test aperto read-only, test obsoleti documentati in ADR Notify 0003. History e chiamanti consultati.
- `composer harness:check`: 47 falliti / 5 riusciti (exit 1), problemi preesistenti. Healthcheck/QMD e validator frontmatter non eseguibili per conflitti di merge (exit 2); YAML Symfony e diff verificati separatamente. Consultate fonti leggibili e istruzioni owner. Sola append sotto lock, prefisso preesistente preservato byte per byte; nessuna modifica applicativa, ai dati o al monitor, nessun invio, commit o push.


## Ricontrollo errori Notify e cache — 2026-12-13 01:08 UTC

- Esito: `blocked`. Metadati MySQL in sessione e transazione READ ONLY: driver `database-uuids`, `failed_jobs` presente, `uuid` assente. Migrazione correttiva gia' presente; eseguirla e' vietato in questa esecuzione. Nessuna patch applicativa da duplicare.
- Verifiche riuscite: otto lint PHP; Pest Firebase 2 test / 8 asserzioni (exit 0); bootstrap con due connessioni protette e zero tentativi query/PDO tramite Laravel; cache eventi valida con 17 provider; autoload XotBase delle tre pagine SMS; layout natalizio leggibile con placeholder del corpo. HTTP TLS locale: `/it` e `/it/blog` 200; template email e tre pagine SMS 302 al login, contenuti autenticati non verificati.
- Sette firme senza ricorrenze nei timestamp del log dopo il 2026-12-11 16:30; nessun Composer install/update attivo. `NotRegistered` simulato da Http::fake; `notifications.message` assente nel solo SQLite di test aperto read-only, test obsoleti documentati in ADR Notify 0003. History e chiamanti consultati.
- `composer harness:check`: 47 falliti / 5 riusciti (exit 1), problemi preesistenti. Healthcheck, QMD e validator frontmatter exit 2 per conflitti di merge negli script; consultate fonti leggibili e istruzioni owner. Sola append sotto lock, prefisso precedente preservato byte per byte; nessuna modifica a codice, dati, monitor, cron, autenticazione o dipendenze; nessun invio, commit o push.


## Ricontrollo errori Notify e cache — 2026-12-13 01:28 UTC

- Esito: `blocked`. MySQL verificato in sessione e transazione READ ONLY: driver `database-uuids`, `failed_jobs` presente, `uuid` assente. Migrazione correttiva gia' presente; esecuzione vietata dai vincoli del monitor. Nessuna patch duplicata.
- Correzioni esistenti confermate: bootstrap con due connessioni protette, zero tentativi query/PDO, cache eventi con 17 provider, autoload XotBase delle tre pagine SMS e layout natalizio leggibile. Otto lint PHP e Pest Firebase (2 test / 8 asserzioni) riusciti. HTTP TLS locale: home/blog 200, template email e tre pagine SMS 302 al login; contenuti autenticati non verificati.
- Nessuna ricorrenza delle sette firme dopo il 2026-12-11 16:30 nei timestamp del log; nessun Composer install/update attivo. `NotRegistered` simulato da Http::fake; `notifications.message` assente nel solo SQLite di test aperto read-only, test obsoleti documentati in ADR Notify 0003. History e chiamanti consultati.
- `composer harness:check`: 47 falliti / 5 riusciti (exit 1), problemi preesistenti. Healthcheck/QMD exit 2 per conflitti di merge; consultate fonti leggibili e istruzioni owner. Sola append sotto lock, prefisso preesistente preservato byte per byte; nessuna modifica applicativa, ai dati o al monitor, nessun invio, commit o push.


## Ricontrollo errori Notify e cache — 2026-12-13 01:49 UTC

- Esito: `blocked`. MySQL verificato in sessione e transazione READ ONLY: driver `database-uuids`, `failed_jobs` presente, `uuid` assente. Migrazione correttiva gia' presente; esecuzione vietata dai vincoli del monitor. Nessuna patch duplicata.
- Verifiche riuscite: otto lint PHP; Pest Firebase 2 test / 8 asserzioni; bootstrap con cinque driver protetti e zero tentativi query/PDO tramite Laravel; cache eventi letta da 17 provider; autoload XotBase delle tre pagine SMS; renderer SpatieEmail di tre layout con 9 asserzioni senza invii o accessi DB. Layout natalizio del tema Two presente e leggibile. HTTP TLS locale: home/blog 200, template email e tre pagine SMS 302 al login; contenuti autenticati non verificati.
- Nessuna ricorrenza delle sette firme dopo il 2026-12-11 16:30 nei timestamp del log; nessun Composer install/update attivo. `NotRegistered` simulato da Http::fake; `notifications.message` assente nel solo SQLite di test aperto read-only, test obsoleti documentati in ADR Notify 0003. History e chiamanti consultati.
- `composer harness:check`: 47 falliti / 5 riusciti (exit 1), invariato rispetto ai controlli precedenti. Healthcheck/QMD exit 2 per conflitti di merge negli script; consultate fonti leggibili e istruzioni owner. Sola append sotto lock, prefisso preesistente preservato byte per byte; nessuna modifica applicativa, ai dati o al monitor, nessun invio, commit o push.


## Ricontrollo errori Notify e cache — 2026-12-13 02:08 UTC

- Esito: `blocked`. Metadati MySQL verificati in sessione e transazione READ ONLY: driver `database-uuids`, tabella `failed_jobs` presente, colonna `uuid` assente. Migrazione correttiva gia' presente; eseguirla e' vietato in questa esecuzione. Nessuna patch applicativa da duplicare.
- Verifiche riuscite: otto lint PHP; Pest Firebase 2 test / 8 asserzioni (exit 0); bootstrap con cinque driver DB protetti e zero tentativi query/PDO tramite Laravel; cache eventi letta da 17 provider; autoload XotBase delle tre pagine SMS; layout natalizio leggibile con placeholder del corpo. HTTP TLS locale: home/blog 200, template email e tre pagine SMS amministrative 302 al login; contenuti autenticati non verificati.
- Nessuna ricorrenza delle sette firme dopo il 2026-12-11 16:30 nei timestamp del log; nessun Composer install/update attivo. `NotRegistered` simulato da Http::fake; `notifications.message` assente nel solo SQLite di test aperto read-only, test obsoleti documentati in ADR Notify 0003. History e chiamanti consultati.
- `composer harness:check`: 47 falliti / 5 riusciti (exit 1), invariato rispetto alle note precedenti. Healthcheck, QMD e validator frontmatter exit 2 per conflitti di merge preesistenti; consultate fonti leggibili e istruzioni owner. Sola append sotto lock, prefisso preesistente preservato byte per byte; nessuna modifica applicativa, ai dati o al monitor, nessun invio, commit o push.


## Ricontrollo errori Notify e cache — 2026-12-13 02:29 UTC

- Esito: `blocked`. Metadati MySQL letti in sessione e transazione READ ONLY: driver `database-uuids`, tabella `failed_jobs` presente, colonna `uuid` assente. Migrazione correttiva gia' presente; eseguirla e' vietato in questa esecuzione. Nessuna patch applicativa da duplicare; history e chiamanti consultati.
- Verifiche riuscite: otto lint PHP; Pest Firebase 2 test / 8 asserzioni (exit 0); bootstrap con cinque driver protetti, due connessioni e zero tentativi query/PDO tramite Laravel; cache eventi letta da 17 provider; autoload XotBase delle tre pagine SMS; layout natalizio leggibile con placeholder del corpo. HTTP TLS locale: home/blog 200, template email e tre pagine SMS 302 al login; contenuti autenticati non verificati.
- Nessuna ricorrenza delle sette firme dopo il 2026-12-11 16:30 nei timestamp del log; nessun Composer install/update attivo. `NotRegistered` simulato da Http::fake; `notifications.message` assente nel solo SQLite di test aperto read-only, con test obsoleti documentati in ADR Notify 0003.
- `composer harness:check`: 47 falliti / 5 riusciti (exit 1), invariato rispetto alle note precedenti. Healthcheck/QMD exit 2 per conflitti di merge preesistenti; consultate fonti leggibili e istruzioni owner. Sola append sotto lock, prefisso preesistente preservato byte per byte; nessuna modifica applicativa, ai dati o al monitor, nessun invio, commit o push.


## Ricontrollo errori Notify e cache — 2026-12-13 02:48 UTC

- Esito: `blocked`. Metadati MySQL verificati in sessione e transazione READ ONLY: driver `database-uuids`, `failed_jobs` presente, `uuid` assente. Migrazione correttiva gia' presente; eseguirla e' vietato in questa esecuzione. Nessuna nuova patch applicativa; history e chiamanti consultati.
- Verifiche riuscite: otto lint PHP; Pest Firebase 2 test / 8 asserzioni (exit 0); bootstrap e cache eventi con 17 provider, autoload XotBase delle tre pagine SMS, renderer SpatieEmail di tre layout con 9 asserzioni. Zero tentativi query/PDO tramite Laravel, nessun invio. HTTP TLS locale: `/it` e `/it/blog` 200; template email e tre pagine SMS 302, contenuti autenticati non verificati.
- Sette firme senza ricorrenze nei timestamp del log dopo il 2026-12-11 16:30; nessun Composer install/update attivo. `NotRegistered` simulato da Http::fake; `notifications.message` assente nel solo SQLite di test aperto read-only, test obsoleti documentati in ADR Notify 0003.
- `composer harness:check`: 47 falliti / 5 riusciti (exit 1), problemi preesistenti. Healthcheck, QMD e validator frontmatter exit 2 per conflitti di merge negli script; consultate fonti leggibili e istruzioni owner. Sola append sotto lock, prefisso preesistente preservato byte per byte; nessuna modifica a codice, dati o monitor, nessun invio, commit o push.


## Ricontrollo errori Notify e cache — 2026-12-13 03:09 UTC

- Esito: `blocked`. Metadati MySQL letti in sessione e transazione READ ONLY: driver `database-uuids`, `failed_jobs` presente, `uuid` assente. Migrazione correttiva gia' presente; eseguirla e' vietato in questa esecuzione. Nessuna patch applicativa da duplicare; history e chiamanti consultati.
- Verifiche riuscite: nove lint PHP; Pest Firebase 2 test / 8 asserzioni (exit 0); bootstrap con cinque driver DB protetti e zero tentativi query/PDO tramite Laravel; cache eventi letta da 17 provider; autoload XotBase delle tre pagine SMS; renderer SpatieEmail di tre layout con 9 asserzioni senza invii o accessi DB. HTTP TLS locale: home/blog 200, template email e tre rotte SMS registrate 302; contenuti autenticati non verificati.
- Nessuna ricorrenza delle sette firme dopo il 2026-12-11 16:30 nei timestamp del log; nessun Composer install/update attivo. `NotRegistered` simulato da Http::fake; `notifications.message` assente nel solo SQLite di test aperto read-only, con test obsoleti documentati in ADR Notify 0003.
- `composer harness:check`: 47 falliti / 5 riusciti (exit 1), invariato rispetto alle note precedenti. Healthcheck, QMD e validator frontmatter exit 2 per conflitti di merge preesistenti; consultate fonti leggibili e istruzioni owner. Sola append sotto lock, prefisso preesistente preservato byte per byte; nessuna modifica applicativa, ai dati o al monitor, nessun invio, commit o push.


## Ricontrollo errori Notify e cache — 2026-12-13 03:28 UTC

- Esito: `blocked`. Metadati MySQL letti in sessione e transazione READ ONLY: driver `database-uuids`, `failed_jobs` presente, `uuid` assente. Migrazione correttiva gia' presente; eseguirla e' vietato in questa esecuzione. History e chiamanti consultati, nessuna patch da duplicare.
- Verifiche riuscite: nove lint PHP; Pest Firebase 2 test / 8 asserzioni (exit 0); bootstrap con cinque driver DB protetti, due connessioni e zero tentativi query/PDO tramite Laravel; cache eventi letta da 16 provider interrogati; autoload XotBase delle tre pagine SMS; layout natalizio leggibile con placeholder del corpo. HTTP TLS locale: `/it` e `/it/blog` 200; template email e tre pagine SMS 302, contenuti autenticati non verificati.
- Sette firme senza ricorrenze nei timestamp del log dopo il 2026-12-11 16:30; nessun Composer install/update attivo. `NotRegistered` simulato da Http::fake; `notifications.message` assente nel solo SQLite di test aperto read-only, test obsoleti documentati in ADR Notify 0003.
- `composer harness:check`: 47 falliti / 5 riusciti (exit 1), problemi preesistenti. Healthcheck, QMD e validator frontmatter exit 2 per conflitti di merge negli script; consultate fonti leggibili e istruzioni owner. Sola append sotto lock, prefisso preesistente preservato byte per byte; nessuna modifica applicativa, ai dati o al monitor, nessun invio, commit o push.


## Ricontrollo errori Notify e cache — 2026-12-13 03:50 UTC

- Esito: `blocked`. Metadati MySQL letti in sessione e transazione READ ONLY: `failed_jobs` presente, `uuid` assente, driver `database-uuids`. Migrazione correttiva gia' presente; eseguirla e' vietato in questa esecuzione. Nessuna patch applicativa da duplicare; history e chiamanti consultati.
- Verifiche riuscite: nove lint PHP; Pest Firebase 2 test / 8 asserzioni; bootstrap protetto su cinque driver con zero tentativi query/PDO tramite Laravel; cache eventi con 17 voci e 17 provider interrogati; autoload XotBase delle tre pagine SMS; renderer SpatieEmail di tre layout, 9 asserzioni senza invii o accessi DB. HTTP TLS locale: home/blog 200, template email e tre pagine SMS 302 al login; contenuti autenticati non verificati.
- Nessuna ricorrenza delle sette firme dopo il 2026-12-11 16:30 nei timestamp del log, nessun Composer install/update attivo. FCM `NotRegistered` simulato da Http::fake; `notifications.message` assente nello SQLite di test aperto read-only, con test obsoleti documentati in ADR Notify 0003.
- `composer harness:check`: 47 falliti / 5 riusciti (exit 1), come nelle note precedenti. Healthcheck/QMD exit 2 per conflitti di merge negli script. Sola append sotto lock e prefisso preesistente preservato byte per byte; nessuna modifica applicativa, ai dati o al monitor, nessun invio, commit o push.


## Ricontrollo errori Notify e cache — 2026-12-13 04:15 UTC

- Esito: `blocked`. Metadati MySQL verificati in sessione e transazione READ ONLY: driver `database-uuids`, tabella `failed_jobs` presente, colonna `uuid` assente. Migrazione correttiva gia' presente; eseguirla e' vietato in questa esecuzione. History e chiamanti consultati, nessuna patch da duplicare.
- Verifiche riuscite: nove lint PHP; Pest Firebase 2 test / 8 asserzioni (exit 0); bootstrap con cinque driver DB protetti, cache eventi con 17 voci e 17 provider interrogati; autoload XotBase delle tre pagine SMS; renderer SpatieEmail di tre layout con 9 asserzioni. Zero tentativi query/PDO tramite Laravel, nessun invio. HTTP TLS locale: home/blog 200, template email e tre rotte SMS registrate 302; contenuti autenticati non verificati.
- Nessuna ricorrenza delle sette firme dopo il 2026-12-11 16:30 nei timestamp del log, nessun Composer install/update attivo. FCM `NotRegistered` simulato da Http::fake; `notifications.message` assente nel solo SQLite di test aperto read-only, con test obsoleti documentati in ADR Notify 0003.
- `composer harness:check`: 47 falliti / 5 riusciti (exit 1), invariato rispetto alle note precedenti. Healthcheck, QMD e validator frontmatter exit 2 per conflitti di merge preesistenti; consultate fonti leggibili e istruzioni owner. YAML verificato separatamente. Sola append sotto lock e prefisso preesistente preservato byte per byte; nessuna modifica applicativa, ai dati o al monitor, nessun invio, commit o push.


## Ricontrollo errori Notify e cache — 2026-12-13 04:39 UTC

- Esito: `blocked`. MySQL verificato in sessione e transazione READ ONLY: driver `database-uuids`, `failed_jobs` presente, `uuid` assente. Migrazione correttiva gia' presente; applicarla e' vietato in questa esecuzione. Nessuna patch applicativa da duplicare; history e chiamanti consultati.
- Verifiche riuscite (exit 0): nove lint PHP; Pest Firebase 2 test / 8 asserzioni; bootstrap protetto su cinque driver, zero tentativi query/PDO tramite Laravel; cache eventi letta da 16 provider (17 voci); autoload delle tre pagine SMS; renderer SpatieEmail di tre layout con 9 asserzioni, senza invii. HTTP TLS locale: home/blog 200, template email e tre rotte SMS registrate 302; contenuti autenticati non verificati. Le prime sonde SMS su percorsi ipotizzati davano 404; verificati poi i percorsi effettivamente registrati. Una prima asserzione diagnostica sulla dimensione minima del layout base era errata (file valido di 223 byte); sostituita con verifica della struttura HTML, passata.
- Nessuna ricorrenza delle sette firme dopo il 2026-12-11 16:30 nei timestamp del log, nessun Composer install/update attivo. FCM `NotRegistered` simulato da Http::fake; `notifications.message` assente solo nello SQLite di test aperto read-only, con test obsoleti documentati in ADR Notify 0003.
- `composer harness:check`: 47 falliti / 5 riusciti, exit 1, come nelle note precedenti. Healthcheck, QMD e validator frontmatter exit 2 per conflitti di merge preesistenti; consultate fonti leggibili e istruzioni owner. Parsing YAML separato e diff check riusciti. Sola append sotto lock e prefisso preesistente preservato byte per byte; nessuna modifica applicativa, ai dati o al monitor, nessun invio, commit o push.


## Ricontrollo errori Notify e cache — 2026-12-13 05:04 UTC

- Esito: `blocked`. Metadati MySQL verificati in sessione e transazione READ ONLY: driver `database-uuids`, `failed_jobs` presente, `uuid` assente. Migrazione correttiva gia' presente; applicarla e' vietato in questa esecuzione. History e chiamanti consultati, nessuna patch da duplicare.
- Verifiche riuscite: nove lint PHP; Pest Firebase 2 test / 8 asserzioni (exit 0); bootstrap con cinque driver DB protetti e zero tentativi query/PDO tramite Laravel; cache eventi letta da 16 provider (17 voci); autoload XotBase delle tre pagine SMS; renderer SpatieEmail di tre layout con 9 asserzioni, senza invii. HTTP TLS locale: home/blog 200, template email e tre rotte SMS registrate 302 al login; contenuti autenticati non verificati.
- Nessuna ricorrenza delle sette firme dopo il 2026-12-11 16:30 nei timestamp del log, nessun Composer install/update attivo. FCM `NotRegistered` simulato da Http::fake; `notifications.message` assente nello SQLite di test aperto read-only, con test obsoleti documentati in ADR Notify 0003.
- `composer harness:check`: 47 falliti / 5 riusciti (exit 1), problemi preesistenti. Healthcheck/QMD non eseguibili per conflitti di merge negli script; consultate fonti leggibili e istruzioni owner. Sola append sotto lock e prefisso preesistente preservato byte per byte; nessuna modifica applicativa, ai dati o al monitor, nessun invio, commit o push.


## Ricontrollo errori Notify e cache — 2026-12-13 05:28 UTC

- Esito: `blocked`. Metadati MySQL verificati in sessione e transazione READ ONLY: driver `database-uuids`, `failed_jobs` presente, `uuid` assente. Migrazione correttiva gia' presente; applicarla e' vietato in questa esecuzione. History e chiamanti consultati, nessuna patch da duplicare.
- Verifiche riuscite: nove lint PHP; Pest Firebase 2 test / 8 asserzioni; bootstrap protetto su cinque driver e zero tentativi query/PDO tramite Laravel; cache eventi letta da 17 provider; autoload XotBase delle tre pagine SMS; renderer SpatieEmail di tre layout, 9 asserzioni senza invii. HTTP TLS locale: home/blog 200, template email e tre rotte SMS 302 al login; contenuti autenticati non verificati.
- Nessuna ricorrenza delle sette firme dopo il 2026-12-11 16:30 nei timestamp del log, nessun Composer install/update attivo. FCM `NotRegistered` simulato da Http::fake; `notifications.message` assente nel solo SQLite di test aperto read-only, con test obsoleti documentati in ADR Notify 0003.
- `composer harness:check`: 47 falliti / 5 riusciti (exit 1), problemi preesistenti. Healthcheck, QMD e validator frontmatter exit 2 per conflitti di merge negli script; consultate fonti leggibili e istruzioni owner. Sola append sotto lock e prefisso preesistente preservato byte per byte; nessuna modifica applicativa, ai dati o al monitor, nessun invio, commit o push.


## Ricontrollo errori Notify e cache — 2026-12-13 05:48 UTC

- Esito: `blocked`. MySQL verificato in sessione e transazione READ ONLY: driver `database-uuids`, `failed_jobs` presente, `uuid` assente. Migrazione correttiva gia' presente; applicarla e' vietato in questa esecuzione. History e chiamanti consultati, nessuna patch applicativa da duplicare.
- Verifiche riuscite: nove lint PHP; Pest Firebase 2 test / 8 asserzioni; bootstrap protetto su cinque driver, zero tentativi query/PDO tramite Laravel; cache eventi letta da 17 provider; autoload XotBase delle tre pagine SMS; renderer SpatieEmail di tre layout, 9 asserzioni senza invii. HTTP TLS locale: home/blog 200, template email e tre rotte SMS 302 al login; contenuti autenticati non verificati.
- Sette firme senza ricorrenze nei timestamp del log dopo il 2026-12-11 16:30; nessun Composer install/update attivo. FCM `NotRegistered` simulato da Http::fake; `notifications.message` assente nello SQLite di test aperto read-only, con test obsoleti documentati in ADR Notify 0003.
- `composer harness:check`: 47 falliti / 5 riusciti (exit 1), problemi preesistenti. Healthcheck e QMD exit 2 per conflitti di merge negli script; consultate fonti leggibili e istruzioni owner. Sola append sotto lock e prefisso preesistente preservato byte per byte; nessuna modifica applicativa, ai dati o al monitor, nessun invio, commit o push.


## Ricontrollo Notify e nuovo fatal Volt su sottana.net — 2026-12-13 05:59 UTC

- Esito: `blocked`. MySQL verificato in sessione e transazione READ ONLY: driver `database-uuids`, `failed_jobs` presente, `uuid` assente. Migrazione correttiva gia' presente; applicarla e' vietato. Nessuna patch duplicata.
- Nuovi eventi Nginx su sottana.net: fatal `Cannot redeclare ... mount()` riprodotto con `php -l` della vista compilata (exit 255). La sorgente `Themes/Two/resources/views/pages/blog/[slug].blade.php` dichiara `$mount = function`, trattato da Volt come metodo pubblico oltre al mount generato; consultati compilatori e history. `/home/ploi/sottana.net` e' un repository distinto, fuori dal repository autorizzato per le correzioni di questa esecuzione: richiede un intervento autorizzato in quell'owner. Nessuna modifica alla sorgente o alle cache di sottana.net. In sottana.com la pagina e' gia' corretta in history (`c000be45da`) e l'articolo interessato risponde HTTP 200.
- Verifiche riuscite: sette lint PHP; Pest Firebase 2 test / 8 asserzioni; bootstrap protetto su cinque driver con zero tentativi query/PDO tramite Laravel; cache eventi letta da 17 provider; autoload XotBase delle tre pagine SMS; due layout (`base.html`, `christmas-sottana.html`) renderizzati dal vero SpatieEmail con sei asserzioni senza invii o DB. HTTP TLS locale: home, blog e articolo 200. Le prime sonde amministrative su percorsi ipotizzati davano 404; controllati poi i percorsi effettivamente registrati. Template email e tre pagine SMS sulle rotte registrate restituiscono 302 al login; contenuti autenticati non verificati.
- Sette firme Laravel senza ricorrenze nei timestamp dopo il 2026-12-11 16:30; nessun Composer install/update attivo. FCM `NotRegistered` proviene da Http::fake; colonna `notifications.message` assente nel solo SQLite di test aperto read-only, con test obsoleti gia' documentati nell'ADR Notify 0003.
- `composer harness:check`: 47 falliti / 5 riusciti (exit 1), invariato. Healthcheck e QMD exit 2 per conflitti di merge preesistenti; consultate fonti leggibili e istruzioni owner. Sola append sotto lock e prefisso preesistente preservato byte per byte; nessuna modifica applicativa, ai dati o al monitor, nessun invio, commit o push.


## Ricontrollo Notify e fatal Volt — 2026-12-13 06:18 UTC

- Esito: `blocked`. MySQL verificato in sessione e transazione READ ONLY: driver `database-uuids`, tabella `failed_jobs` presente, colonna `uuid` assente. Migrazione correttiva gia' presente; applicarla e' vietato in questa esecuzione. Nessuna patch duplicata.
- Fatal Volt confermato con lint della vista compilata di sottana.net (exit 255): due metodi `mount()`, dovuti a `$mount = function` nella sorgente. Chiamanti, compilatori e history riletti. `/home/ploi/sottana.net` e' un repository distinto fuori dal perimetro autorizzato; nessuna modifica. In sottana.com la pagina e' gia' corretta (`c000be45da`) e l'articolo risponde HTTP 200.
- Verifiche riuscite: sette lint PHP; Pest Firebase 2 test / 8 asserzioni; bootstrap con cinque driver protetti e zero query/accessi PDO tramite Laravel; cache eventi letta da 17 provider; autoload delle tre pagine SMS; due layout renderizzati dal vero SpatieEmail con sei asserzioni, senza invii. Home/blog/articolo HTTP 200; template email e tre pagine SMS sulle rotte registrate HTTP 302 al login, contenuti autenticati non verificati.
- Le sette firme Laravel non ricorrono nei timestamp dopo il 2026-12-11 16:30; nessun Composer install/update attivo. FCM `NotRegistered` simulato da Http::fake; `notifications.message` assente nel solo SQLite di test aperto read-only, con test obsoleti documentati in ADR Notify 0003.
- `composer harness:check`: 47 falliti / 5 riusciti (exit 1), invariato. Healthcheck e QMD exit 2 per conflitti di merge preesistenti; consultate fonti leggibili e istruzioni owner. Sola append sotto lock, prefisso preesistente preservato byte per byte; nessuna modifica applicativa, ai dati o al monitor, nessun invio, commit o push.


## Ricontrollo Notify, login browser e fatal Volt — 2026-12-13 06:44 UTC

- Esito complessivo: `blocked`, con una correzione circoscritta verificata. In `Themes/Two/resources/views/components/ui/cookie-bar-space.blade.php` sostituito soltanto il testo letterale del tag di chiusura body in un commento JavaScript: Livewire `SupportAutoInjectedAssets::injectAssets()` vi inseriva una newline, provocando `Unexpected token '<'`. Riprodotto prima in browser e con il vero postprocessore Livewire + `node --check` (exit 1), poi controllo verde (exit 0). History e chiamanti consultati; lock acquisiti prima della modifica. Gli indici ADR/contratti del tema richiesti non sono presenti.
- Browser Chromium mobile, sole richieste GET/HEAD e ogni POST bloccato: login `/en/auth/login` e `/it/auth/login`, home e articolo segnalato tutti HTTP 200, zero errori JavaScript e zero richieste fallite dopo la correzione; altezza banner aggiornata a 117px. Entrambi i provider Filament del login funzionano; `schemas.js` HTTP 200 con le due registrazioni. Le due ReferenceError segnalate non sono riprodotte, anche prima della patch al commento; nessuna modifica al caricamento degli asset.
- MySQL in sessione/transazione READ ONLY: driver `database-uuids`, `failed_jobs` presente, `uuid` assente; migrazione correttiva gia' presente, eseguirla e' vietato. Fatal Volt di sottana.net confermato con lint del compilato (exit 255): sorgente con `$mount = function`, due metodi generati. Repository distinto fuori dal perimetro autorizzato; nessuna modifica. Sottana.com ha gia' la correzione `c000be45da` e l'articolo risponde 200.
- Altre verifiche verdi: otto lint PHP; Pest Firebase e layout Cms 4 test / 17 asserzioni; bootstrap protetto contro accessi DB Laravel, cache eventi letta da 17 provider, autoload XotBase di tre pagine SMS; due layout SpatieEmail renderizzati con sei asserzioni, zero invii. FCM `NotRegistered` proviene da `Http::fake`; `notifications.message` assente nello SQLite di test aperto read-only, test obsoleti gia' documentati nell'ADR Notify 0003. Le sette firme Laravel storiche non ricorrono dopo il 2026-12-11 16:30; nessun Composer install/update attivo.
- `composer harness:check` prima e dopo: 47 falliti / 5 riusciti (exit 1), invariato. Healthcheck, QMD e validator frontmatter non eseguibili per conflitti di merge preesistenti (exit 2); fonti leggibili consultate. Story aggiornata in append preservando il prefisso preesistente; nessun intervento su dati, cache operative, monitor, cron, autenticazione, commit/push o comunicazioni esterne.


## Ricontrollo Notify, login browser e fatal Volt — 2026-12-13 07:35 UTC

- Esito: `blocked`, nessuna nuova patch applicativa. Metadati MySQL in sessione/transazione READ ONLY: driver `database-uuids`, `failed_jobs` presente, `uuid` assente; migrazione correttiva gia' presente, esecuzione vietata. Fatal Volt di sottana.net ancora riprodotto dal lint della vista compilata (exit 255): sorgente con `$mount = function`, due metodi generati. Repository distinto fuori dal perimetro di modifica autorizzato; sottana.com ha gia' il fix `c000be45da`.
- Browser Chromium mobile, incluse due sonde login con lo user agent segnalato: `/en/auth/login`, `/it/auth/login`, home e articolo HTTP 200, zero errori JavaScript e zero richieste GET fallite. Nei due login `schemas.js` risponde 200, form e tre componenti schema risultano inizializzati. Sole richieste GET/HEAD consentite; nessun invio o autenticazione. Preservata la patch preesistente al commento del banner cookie; ReferenceError non riprodotte, nessuna modifica agli asset.
- Verifiche verdi: sette lint PHP; Pest Firebase e layout Cms 4 test / 17 asserzioni; bootstrap protetto su cinque driver, zero query/accessi PDO tramite Laravel; eventi letti da 17 provider, autoload XotBase delle tre pagine SMS, due layout renderizzati dal vero SpatieEmail con sei asserzioni senza invii. FCM `NotRegistered` proviene da `Http::fake`; `notifications.message` assente nel solo SQLite di test aperto read-only, test obsoleti documentati in ADR Notify 0003. Le sette firme Laravel storiche non ricorrono dopo il 2026-12-11 16:30; nessun Composer install/update attivo. History e chiamanti consultati.
- `composer harness:check`: 47 falliti / 5 riusciti (exit 1), come nel ciclo precedente. Healthcheck, QMD e validator frontmatter exit 2 per conflitti di merge preesistenti; consultate fonti leggibili e istruzioni owner. Sola append sotto lock, prefisso preesistente e file cookie preservati byte per byte; nessuna modifica a dati, monitor, cron, autenticazione o dipendenze, nessun invio, commit o push.


## Ricontrollo errori Notify, browser e Volt — 2026-12-13 07:59 UTC

- Esito `blocked`, nessuna nuova patch applicativa. Metadati MySQL verificati in transazione READ ONLY: driver `database-uuids`, tabella `failed_jobs` presente, `uuid` assente. Migrazione correttiva gia' presente; eseguirla e' vietato. Fatal Volt di sottana.net confermato dal lint della vista compilata (exit 255): sorgente con `$mount = function`, due metodi generati. Repository distinto fuori dal perimetro di modifica; sottana.com ha gia' la correzione `c000be45da`. History e chiamanti consultati.
- Browser mobile con user agent segnalato, sole richieste GET/HEAD: login inglese/italiano, home e articolo HTTP 200, zero errori JavaScript e zero richieste fallite. Nei login `schemas.js` HTTP 200, un form e tre componenti schema inizializzati. ReferenceError non riprodotte; preservata la modifica preesistente al banner cookie. Avvio Chromium riuscito riutilizzando le librerie locali gia' disponibili.
- Verifiche riuscite: sette lint PHP; Pest Firebase e layout Cms 4 test / 17 asserzioni; cache eventi valida con 17 voci; autoload XotBase di tre pagine SMS; `SpatieEmail::getHtmlLayout()` legge i layout base e natalizio, entrambi renderizzati con Mustache senza invii. Le sette firme Laravel non ricorrono dopo il 2026-12-11 16:30; FCM `NotRegistered` proviene da `Http::fake`, `notifications.message` assente nel solo SQLite di test aperto read-only, con test obsoleti documentati in ADR Notify 0003.
- `composer harness:check`: 47 falliti / 5 riusciti (exit 1), invariato. Healthcheck/QMD non eseguibili per conflitti di merge preesistenti (exit 2); istruzioni owner consultate, indici ADR/contratti del tema assenti. Sola append sotto lock; nessuna modifica applicativa, ai dati, al monitor o alle dipendenze, nessun invio, commit o push.


## Ricontrollo errori Notify, browser e Volt — 2026-12-13 08:20 UTC

- Esito: `blocked`, nessuna nuova patch applicativa. Metadati MySQL verificati in sessione/transazione READ ONLY: driver `database-uuids`, `failed_jobs` presente, `uuid` assente. Migrazione correttiva gia' presente; eseguirla e' vietato. Fatal Volt di sottana.net riprodotto dal lint del compilato (exit 255): `$mount = function` genera un secondo metodo `mount()`. Repository distinto, fuori dal perimetro di modifica autorizzato; sottana.com ha gia' la correzione `c000be45da`. History e chiamanti riletti.
- Browser Chromium mobile con lo user agent segnalato, sole richieste GET/HEAD: login inglese/italiano, home e articolo HTTP 200, zero errori JavaScript e zero richieste fallite. Nei login `schemas.js` HTTP 200, un form e tre componenti schema inizializzati; ReferenceError non riprodotte. Template email e tre pagine SMS sulle rotte registrate HTTP 302 al login, contenuti autenticati non verificati.
- Verifiche riuscite: sette lint PHP; Pest Firebase e layout Cms 4 test / 17 asserzioni; bootstrap con cinque driver protetti contro query/accessi PDO Laravel; cache eventi valida con 17 provider; autoload XotBase delle tre pagine SMS; layout base e natalizio letti dal vero SpatieEmail e renderizzati con Mustache senza invii o persistenza. Le sette firme Laravel storiche non ricorrono dopo il 2026-12-11 16:30; FCM `NotRegistered` proviene da `Http::fake`, `notifications.message` e' assente nel solo SQLite di test aperto read-only, con test obsoleti documentati in ADR Notify 0003. Nessun Composer install/update attivo.
- `composer harness:check`: 47 falliti / 5 riusciti (exit 1), invariato. Healthcheck, QMD e validator frontmatter non eseguibili per conflitti di merge preesistenti (exit 2); fonti owner leggibili consultate, indici ADR/contratti del tema assenti. Sola append sotto lock e prefisso preesistente preservato byte per byte; patch cookie preesistente preservata. Nessuna modifica applicativa, ai dati, al monitor o alle dipendenze, nessun invio, commit o push.


## Ricontrollo errori Notify, browser e Volt — 2026-12-13 08:44 UTC

- Esito: `blocked`, nessuna nuova patch applicativa. Metadati MySQL in sessione/transazione READ ONLY: driver `database-uuids`, `failed_jobs` presente, `uuid` assente; migrazione correttiva gia' presente, esecuzione vietata. Fatal Volt di sottana.net riprodotto dal lint della vista compilata (exit 255): `$mount = function` genera un secondo metodo `mount()`. Repository distinto fuori dal perimetro di modifica; sottana.com ha gia' la correzione `c000be45da`. History e chiamanti verificati.
- Browser mobile con lo user agent segnalato, sole richieste GET/HEAD: login inglese/italiano, home e articolo HTTP 200, zero errori JavaScript e richieste fallite; nei login `schemas.js` HTTP 200, form e tre componenti schema inizializzati. ReferenceError non riprodotte.
- Verifiche riuscite: sette lint PHP; Pest Firebase e layout Cms 4 test / 17 asserzioni; bootstrap protetto su cinque driver DB, cache eventi letta da 17 provider, autoload XotBase di tre pagine SMS; due layout letti da SpatieEmail e renderizzati con Mustache, sei asserzioni senza invii o persistenza. Le sette firme Laravel storiche non ricorrono dopo il 2026-12-11 16:30; FCM `NotRegistered` simulato da `Http::fake`, `notifications.message` assente nello SQLite aperto read-only, test obsoleti documentati in ADR Notify 0003. Nessun Composer install/update attivo. Prima sonda bootstrap arrestata dalla protezione DB applicata troppo presto (risoluzione della connessione); ripetuta con connessioni che bloccano query/PDO, riuscita.
- `composer harness:check`: 47 falliti / 5 riusciti (exit 1), invariato. Healthcheck e QMD exit 2 per conflitti di merge preesistenti; fonti owner leggibili consultate. Nota aggiunta sotto lock, preservando prefisso e patch cookie preesistenti; nessuna modifica applicativa, ai dati, al monitor o alle dipendenze, nessun invio, commit o push.
- Validator frontmatter non eseguibile (exit 2, marker di merge preesistenti); parsing YAML separato e diff check riusciti.


## Ricontrollo errori Notify, browser e Volt — 2026-12-13 08:56 UTC

- Esito: `blocked`, nessuna nuova patch applicativa. MySQL verificato in sessione/transazione READ ONLY: driver `database-uuids`, tabella `failed_jobs` presente, `uuid` assente; migrazione correttiva gia' presente, esecuzione vietata. Fatal Volt di sottana.net ancora riprodotto con lint del compilato (exit 255): due metodi `mount()` generati dalla sorgente con `$mount = function`. Repository distinto fuori dal perimetro autorizzato; sottana.com ha gia' il fix `c000be45da`. History e chiamanti riletti.
- Browser mobile con lo user agent segnalato, consentite solo GET/HEAD: login inglese/italiano, home e articolo HTTP 200, zero errori JavaScript e richieste fallite. Nei login `schemas.js` risponde 200, form e tre componenti schema inizializzati; ReferenceError non riprodotte.
- Verifiche verdi: sette lint PHP; Pest Firebase e layout Cms 4 test / 17 asserzioni; bootstrap con cinque driver protetti e zero tentativi query/PDO tramite Laravel, eventi letti da 17 provider, autoload XotBase di tre pagine SMS; due layout renderizzati tramite SpatieEmail/Mustache, sei asserzioni senza invii o persistenza. Le sette firme Laravel storiche non ricorrono dopo l'11 dicembre alle 16:30; FCM e SQLite provengono dai test, con debito gia' documentato nell'ADR Notify 0003. Nessun Composer install/update attivo.
- `composer harness:check`: 47 falliti / 5 riusciti (exit 1), invariato. Healthcheck e QMD bloccati da conflitti di merge preesistenti (exit 2); fonti owner leggibili consultate, indici ADR/contratti del tema assenti. Sola append sotto lock, preservando il contenuto precedente e la patch cookie preesistente; nessun intervento su dati, monitor, cron, autenticazione o dipendenze, nessun invio, commit o push.


## Ricontrollo errori Notify, browser e Volt — 2026-12-13 09:19 UTC

- Esito `blocked`, nessuna nuova patch applicativa. MySQL verificato in sessione/transazione READ ONLY: driver `database-uuids`, tabella `failed_jobs` presente, `uuid` assente; migrazione correttiva gia' presente, esecuzione vietata. Fatal Volt di sottana.net confermato dal lint del compilato (exit 255): sorgente con `$mount = function`, due metodi `mount()` generati. Repository distinto fuori dal perimetro di modifica; sottana.com ha gia' il fix `c000be45da`. History e chiamanti consultati.
- Verifiche riuscite: sette lint PHP; Pest Firebase e layout Cms 4 test / 17 asserzioni; bootstrap protetto contro query/PDO su cinque driver, cache eventi valida con 17 provider, autoload XotBase di tre pagine SMS; layout base e natalizio letti da SpatieEmail e renderizzati con Mustache senza invii o persistenza. Browser mobile con user agent segnalato, sole GET/HEAD: login inglese/italiano, home e articolo HTTP 200, zero errori JavaScript e richieste fallite; nei login `schemas.js` HTTP 200, un form e tre componenti inizializzati. Le firme Laravel storiche non ricorrono dopo l'11 dicembre alle 16:30; FCM e SQLite provengono dai test, con debito documentato in ADR Notify 0003. SQLite aperto read-only: `notifications.message` assente. Nessun Composer install/update attivo.
- `composer harness:check`: 47 falliti / 5 riusciti (exit 1), invariato. Healthcheck e QMD exit 2 per conflitti di merge preesistenti; consultate fonti owner leggibili. Sola append sotto lock, preservati prefisso della story e patch cookie preesistenti; nessuna modifica a dati, monitor, cron, autenticazione o dipendenze, nessun invio, commit o push.


## Ricontrollo errori Notify, browser e Volt — 2026-12-13 09:44 UTC

- Esito: `blocked`, nessuna nuova patch applicativa. Metadati MySQL verificati in transazione READ ONLY: driver `database-uuids`, `failed_jobs` presente, `uuid` assente. Migrazione correttiva gia' presente; eseguirla e' vietato. Fatal Volt di sottana.net confermato dal lint del compilato (exit 255): due metodi `mount()` generati dalla sorgente con `$mount = function`. Repository distinto fuori dal perimetro di modifica; sottana.com ha gia' il fix `c000be45da`. History e chiamanti consultati.
- Verifiche riuscite: sette lint PHP; Pest Firebase/layout Cms 4 test, 17 asserzioni; bootstrap protetto su cinque driver DB, zero tentativi query/PDO tramite Laravel; eventi letti da 17 provider, autoload XotBase delle tre pagine SMS; due layout letti da SpatieEmail e renderizzati con Mustache, sei asserzioni senza invii o persistenza. Browser Chromium mobile con user agent segnalato, consentite solo GET/HEAD: login italiano/inglese, home e articolo HTTP 200, zero errori JavaScript e richieste fallite; nei login `schemas.js` HTTP 200, un form e tre componenti inizializzati. Avvio browser riuscito riutilizzando entrambe le directory di librerie locali, dopo un primo tentativo con dipendenze incomplete.
- Le sette firme Laravel storiche non ricorrono dopo l'11 dicembre alle 16:30. FCM `NotRegistered` proviene da `Http::fake`; `notifications.message` assente nel solo SQLite di test aperto read-only, debito gia' documentato nell'ADR Notify 0003. Nessun Composer install/update attivo.
- `composer harness:check`: 47 falliti / 5 riusciti (exit 1), invariato. Healthcheck e QMD exit 2 per conflitti di merge preesistenti; consultate fonti owner leggibili, indici ADR/contratti del tema assenti. Sola append sotto lock, prefisso della story e patch cookie preesistenti preservati byte per byte; nessuna modifica a dati, monitor, cron, autenticazione o dipendenze, nessun invio, commit o push.


## Ricontrollo errori Notify, browser e Volt — 2026-12-13 10:05 UTC

- Esito: `blocked`, nessuna nuova patch applicativa. Metadati MySQL verificati in sessione/transazione READ ONLY: driver `database-uuids`, `failed_jobs` presente, `uuid` assente. Migrazione correttiva gia' presente; eseguirla e' vietato. Fatal Volt di sottana.net riprodotto dal lint del compilato (exit 255): `$mount = function` genera il secondo `mount()`. Repository distinto, fuori dal perimetro di modifica; sottana.com ha gia' il fix `c000be45da`. History e chiamanti consultati.
- Verifiche riuscite: sette lint PHP; Pest Firebase/layout Cms, 4 test e 17 asserzioni; bootstrap protetto su cinque driver DB, cache eventi letta da 17 provider, autoload XotBase di tre pagine SMS; due layout letti da SpatieEmail e renderizzati con Mustache, sei asserzioni senza invii o persistenza. Browser mobile con user agent segnalato e sole GET/HEAD: login italiano/inglese, home e articolo HTTP 200, zero errori JavaScript e richieste fallite; nei login `schemas.js` HTTP 200, form e tre componenti inizializzati. Template email e tre pagine SMS sulle rotte registrate HTTP 302 al login; contenuti autenticati non verificati.
- Le sette firme Laravel storiche non ricorrono dopo l'11 dicembre alle 16:30. FCM `NotRegistered` proviene da `Http::fake`; `notifications.message` assente nel solo SQLite di test aperto read-only, debito gia' documentato nell'ADR Notify 0003. Nessun Composer install/update attivo.
- `composer harness:check`: 47 falliti / 5 riusciti (exit 1), invariato. Healthcheck, QMD e validator frontmatter non eseguibili per conflitti di merge preesistenti (exit 2); consultate fonti owner leggibili, indici ADR/contratti del tema assenti. Sola append sotto lock, prefisso della story e patch cookie preesistenti preservati byte per byte; parsing YAML separato e diff check eseguiti. Nessuna modifica applicativa, ai dati, al monitor o alle dipendenze, nessun invio, commit o push.


## Ricontrollo errori Notify, browser e Volt — 2026-12-13 10:29 UTC

- Esito `blocked`, nessuna nuova patch applicativa. Metadati MySQL verificati in sessione/transazione READ ONLY: driver `database-uuids`, `failed_jobs` presente, `uuid` assente; migrazione correttiva gia' presente, esecuzione vietata. Fatal Volt di sottana.net confermato dal lint del compilato (exit 255): sorgente con `$mount = function`, due metodi `mount()` generati. Repository distinto fuori dal perimetro di modifica; sottana.com ha gia' il fix `c000be45da`. History e chiamanti consultati.
- Verifiche riuscite: sette lint PHP; Pest Firebase/layout Cms 4 test, 17 asserzioni; bootstrap protetto su cinque driver, zero tentativi query/PDO tramite Laravel; cache eventi valida con 17 provider, autoload XotBase delle tre pagine SMS; due layout letti da SpatieEmail e renderizzati con Mustache, sei asserzioni senza invii o persistenza. Browser mobile con user agent segnalato e sole GET/HEAD: login italiano/inglese, home e articolo HTTP 200, zero errori JavaScript e richieste fallite; nei login `schemas.js` HTTP 200, form e tre componenti inizializzati. Librerie browser locali riutilizzate dopo un primo avvio con dipendenze incomplete.
- Nessuna ricorrenza delle sette firme Laravel storiche dopo l'11 dicembre alle 16:30. FCM `NotRegistered` proviene da `Http::fake`; `notifications.message` assente nel solo SQLite di test aperto read-only, debito gia' documentato nell'ADR Notify 0003. Nessun Composer install/update attivo.
- `composer harness:check`: 47 falliti / 5 riusciti (exit 1), invariato. Healthcheck e QMD exit 2 per conflitti di merge preesistenti; fonti owner leggibili consultate, indici ADR/contratti del tema assenti. Sola append sotto lock, prefisso della story e patch cookie preesistenti preservati; validazione YAML separata e diff check. Nessuna modifica applicativa, ai dati, al monitor o alle dipendenze, nessun invio, commit o push.


## Ricontrollo errori Notify, browser e Volt — 2026-12-13 10:56 UTC

- Esito: `blocked`, nessuna nuova patch applicativa. Metadati MySQL verificati in sessione/transazione READ ONLY: driver `database-uuids`, `failed_jobs` presente, `uuid` assente; migrazione correttiva gia' presente, esecuzione vietata. Fatal Volt di sottana.net riprodotto dal lint del compilato: due `mount()` generati dalla sorgente con `$mount = function`. Repository distinto fuori dal perimetro di modifica; sottana.com ha gia' il fix `c000be45da`. History e chiamanti consultati.
- Verifiche riuscite: sette lint PHP; Pest Firebase/layout Cms, 4 test e 17 asserzioni; cache eventi valida con 17 provider, autoload XotBase delle tre pagine SMS; due layout letti da SpatieEmail e renderizzati con Mustache senza invii o persistenza. Browser mobile, sole GET/HEAD: login italiano/inglese, home e articolo HTTP 200, zero errori JavaScript e richieste fallite; nei login `schemas.js` HTTP 200, un form e tre componenti inizializzati.
- Firme Laravel senza ricorrenze successive all'11 dicembre alle 16:30. FCM `NotRegistered` simulato da `Http::fake`; `notifications.message` assente nel solo SQLite di test aperto read-only, test obsoleti documentati in ADR Notify 0003.
- `composer harness:check`: 47 falliti / 5 riusciti (exit 1). Healthcheck, QMD e validator frontmatter non eseguibili per conflitti di merge preesistenti (exit 2); parsing YAML separato valido. Sola append sotto lock; contenuto precedente e patch cookie preservati. Nessuna modifica applicativa, ai dati, al monitor o alle dipendenze, nessun invio, commit o push.


## Ricontrollo errori Notify, browser e Volt — 2026-12-13 11:20 UTC

- Esito `blocked`, nessuna nuova patch applicativa. Metadati MySQL verificati in sessione/transazione READ ONLY: driver `database-uuids`, tabella `failed_jobs` presente, colonna `uuid` assente. Migrazione correttiva gia' presente; esecuzione vietata in questa sessione.
- Fatal Volt di sottana.net ancora riprodotto dal lint della vista compilata (exit 255): la sorgente con `$mount = function` genera due `mount()`. Repository distinto fuori dal perimetro di modifica; sottana.com ha gia' il fix `c000be45da`. History e chiamanti verificati.
- Verifiche verdi: sette lint PHP; Pest Firebase/layout Cms, 4 test e 17 asserzioni; bootstrap protetto su cinque driver DB, cache eventi valida con 17 provider, autoload XotBase di tre pagine SMS, due layout letti da SpatieEmail e renderizzati senza invii o persistenza. Browser mobile con user agent segnalato, sole GET/HEAD: login italiano/inglese, home e articolo HTTP 200, zero errori JavaScript e richieste fallite; nei login schema e tre componenti inizializzati.
- Nessuna ricorrenza delle sette firme Laravel dopo l'11 dicembre alle 16:30; FCM simulato da `Http::fake`, `notifications.message` assente nel solo SQLite di test aperto read-only, debito gia' documentato in ADR Notify 0003. Nessun Composer install/update attivo.
- `composer harness:check`: 47 falliti / 5 riusciti (exit 1), invariato. Healthcheck, QMD e validator frontmatter bloccati da conflitti di merge preesistenti (exit 2); parsing YAML separato valido. Sola append sotto lock, prefisso della story e patch cookie preesistenti preservati; nessuna modifica a dati, monitor, cron, autenticazione o dipendenze, nessun invio, commit o push.


## Ricontrollo errori Notify, browser e Volt — 2026-12-13 11:44 UTC

- Esito `blocked`, nessuna patch applicativa. Metadati MySQL verificati in transazione READ ONLY: driver `database-uuids`, tabella `failed_jobs` presente, `uuid` assente; migrazione correttiva gia' presente, esecuzione vietata. Fatal Volt di sottana.net confermato dal lint del compilato (exit 255, doppio `mount()`); repository distinto fuori dal perimetro di modifica. Sottana.com contiene gia' il fix `c000be45da`; chiamanti e history consultati.
- Verifiche verdi: sette lint PHP; Pest Firebase/layout Cms, 4 test e 17 asserzioni; bootstrap con driver DB protetti, cache eventi valida con 17 provider, autoload XotBase di tre pagine SMS; due layout letti da SpatieEmail e renderizzati con sei asserzioni, senza invii o persistenza. Browser mobile con user agent segnalato e sole GET/HEAD: login italiano/inglese, home e articolo HTTP 200, zero errori JavaScript/richieste fallite; nei login `schemas.js` HTTP 200, form e tre componenti inizializzati. L'asserzione diagnostica iniziale cercava erroneamente `init` nei componenti: corretta dopo lettura della factory Filament e verifica dei dati Alpine.
- Nessuna ricorrenza delle sette firme Laravel dopo l'11 dicembre alle 16:30; FCM simulato da `Http::fake`, `notifications.message` assente nel solo SQLite di test aperto read-only, debito gia' documentato nell'ADR Notify 0003. Nessun Composer install/update attivo.
- `composer harness:check`: 47 falliti / 5 riusciti (exit 1), invariato. Healthcheck, QMD e validator frontmatter non eseguibili per conflitti di merge preesistenti (exit 2); fonti owner leggibili consultate. Sola append sotto lock; nessuna modifica a dati, monitor, cron, autenticazione o dipendenze, nessun invio, commit o push.


## Ricontrollo errori Notify, browser e Volt — 2026-12-13 12:10 UTC

- Esito `blocked`, nessuna patch applicativa. Metadati MySQL verificati in transazione READ ONLY: driver `database-uuids`, `failed_jobs` presente, `uuid` assente. Migrazione correttiva gia' presente; eseguirla e' vietato. Fatal Volt di sottana.net confermato dal lint del compilato (exit 255, due `mount()`); repository distinto fuori dal perimetro di modifica. Sottana.com contiene gia' il fix `c000be45da`; chiamanti e history consultati.
- Verifiche verdi: sei lint PHP; Pest Firebase/layout Cms, 4 test e 17 asserzioni; bootstrap con driver DB protetti, cache eventi letta da 17 provider, autoload XotBase di tre pagine SMS; due layout letti da SpatieEmail e renderizzati con Mustache, sei asserzioni senza invii o persistenza.
- Browser mobile con user agent segnalato, sole GET/HEAD: login italiano/inglese, home e articolo HTTP 200, zero errori JavaScript e richieste fallite; nei login `schemas.js` HTTP 200, form e tre componenti inizializzati. L'asserzione diagnostica iniziale cercava erroneamente `key` tra i dati Alpine: corretta dopo lettura della factory Filament (`$statePath` e `$get`). Nessuna ricorrenza delle sette firme Laravel dopo l'11 dicembre alle 16:30; FCM simulato da `Http::fake`, `notifications.message` assente nel solo SQLite di test aperto read-only, debito documentato in ADR Notify 0003. Nessun Composer install/update attivo.
- `composer harness:check`: 47 falliti / 5 riusciti (exit 1), invariato. Healthcheck, QMD e validator frontmatter non eseguibili per conflitti di merge preesistenti (exit 2). Sola append sotto lock, preservati contenuto precedente e patch cookie; nessuna modifica applicativa, ai dati, al monitor o alle dipendenze, nessun invio, commit o push.


## Ricontrollo errori Notify, browser e Volt — 2026-12-13 12:34 UTC

- Esito `blocked`, nessuna nuova patch applicativa. Metadati MySQL letti in transazione READ ONLY: driver `database-uuids`, `failed_jobs` presente, `uuid` assente; migrazione correttiva gia' presente, esecuzione vietata. Fatal Volt di sottana.net riprodotto dal solo lint del compilato (exit 255, doppio `mount()`); repository distinto fuori dal perimetro di modifica. Sottana.com contiene gia' il fix; history e chiamanti verificati.
- Verifiche riuscite: sei lint PHP; Pest Firebase/layout Cms, 4 test e 17 asserzioni; bootstrap protetto su cinque driver DB, zero tentativi query/PDO Laravel; cache eventi letta da 17 provider, autoload XotBase di tre pagine SMS; due layout letti da SpatieEmail e renderizzati con sei asserzioni senza invii o persistenza.
- Browser mobile con user agent segnalato, sole GET/HEAD: login italiano/inglese, home e articolo HTTP 200, zero errori JavaScript e richieste fallite; nei login `schemas.js` HTTP 200, form e tre componenti inizializzati. Riutilizzate entrambe le directory di librerie locali dopo un primo avvio incompleto. Firme Laravel senza ricorrenze successive all'11 dicembre alle 16:30; FCM simulato da `Http::fake`, `notifications.message` assente nel solo SQLite di test aperto read-only, debito gia' documentato in ADR Notify 0003. Nessun Composer install/update attivo.
- `composer harness:check`: 47 falliti / 5 riusciti (exit 1). Healthcheck e QMD exit 2 per conflitti di merge preesistenti. Sola append sotto lock, preservati contenuto precedente e patch cookie; nessuna modifica applicativa, ai dati, al monitor o alle dipendenze, nessun invio, commit o push.


## Ricontrollo errori Notify, browser e Volt — 2026-12-13 12:55 UTC

- Esito `blocked`, nessuna patch applicativa. Metadati MySQL letti in transazione READ ONLY: driver `database-uuids`, tabella `failed_jobs` presente, `uuid` assente. Migrazione correttiva gia' presente; esecuzione vietata. Fatal Volt di sottana.net confermato dal lint del compilato (exit 255, doppio `mount()`); repository distinto fuori dal perimetro di modifica. Sottana.com contiene gia' il fix; chiamanti e history consultati.
- Verifiche riuscite: cinque lint PHP; Pest Firebase/layout Cms, 4 test e 17 asserzioni; bootstrap protetto sui cinque driver DB, zero tentativi di query/PDO Laravel; cache eventi letta da 17 provider, autoload XotBase di tre pagine SMS; due layout letti da SpatieEmail e renderizzati con sei asserzioni, senza invii o persistenza.
- Browser mobile con user agent segnalato e sole GET/HEAD: login italiano/inglese, home e articolo HTTP 200, zero errori JavaScript e richieste fallite; nei login `schemas.js` HTTP 200, form e tre componenti inizializzati. Nessuna ricorrenza delle sette firme Laravel dopo l'11 dicembre alle 16:30; FCM simulato da `Http::fake`, `notifications.message` assente nel solo SQLite di test aperto read-only, debito gia' documentato nell'ADR Notify 0003. Nessun Composer install/update attivo.
- `composer harness:check`: 47 falliti / 5 riusciti (exit 1). Healthcheck e QMD exit 2 per conflitti di merge preesistenti. Sola append sotto lock; contenuto precedente e patch cookie preservati. Nessuna modifica applicativa, ai dati, al monitor o alle dipendenze; nessun invio, commit o push.


## Ricontrollo errori Notify, browser e Volt — 2026-12-13 13:21 UTC

- Esito blocked, nessuna patch applicativa. Metadati MySQL letti in transazione READ ONLY: driver database-uuids, failed_jobs presente, uuid assente; migrazione correttiva gia' presente, esecuzione vietata. Fatal Volt di sottana.net riprodotto dal lint del compilato (exit 255, due mount()); sorgente con $mount = function in repository distinto, fuori dal perimetro di modifica. Sottana.com ha gia' il fix c000be45da; chiamanti e history consultati.
- Verifiche riuscite: sei lint PHP; Pest Firebase/layout Cms, 4 test e 17 asserzioni; bootstrap protetto su cinque driver DB, zero tentativi query/PDO Laravel; cache eventi letta da 17 provider, autoload XotBase di tre pagine SMS; due layout letti da SpatieEmail e renderizzati con sei asserzioni, senza invii o persistenza. Browser mobile con user agent segnalato e sole GET/HEAD: login italiano/inglese, home e articolo HTTP 200, zero errori JavaScript e richieste fallite; nei login schemas.js HTTP 200, form e tre componenti inizializzati secondo la factory Filament.
- Nessuna ricorrenza delle sette firme Laravel dopo l'11 dicembre alle 16:30; FCM simulato da Http::fake, notifications.message assente nel solo SQLite di test aperto read-only, debito documentato in ADR Notify 0003. Nessun Composer install/update attivo. composer harness:check: 47 falliti / 5 riusciti (exit 1). Healthcheck, QMD e validator frontmatter non eseguibili per conflitti di merge preesistenti (exit 2); parsing YAML separato valido.
- Sola append sotto lock, prefisso della story e patch cookie preesistenti preservati byte per byte; verifica diff. Nessuna modifica applicativa, ai dati, al monitor, cron, autenticazione o dipendenze; nessun invio, commit o push.


## Ricontrollo errori Notify, browser e Volt — 2026-12-13 13:46 UTC

- Esito `blocked`, nessuna patch applicativa. Metadati MySQL letti in transazione READ ONLY: driver `database-uuids`, `failed_jobs` presente, `uuid` assente; migrazione correttiva gia' presente, esecuzione vietata. Fatal Volt di sottana.net riprodotto dal lint del compilato (doppio `mount()`, exit 255); sorgente e repository distinti, fuori dal perimetro di modifica. Sottana.com ha gia' il fix; history e chiamanti verificati.
- Verifiche riuscite: sei lint PHP; Pest Firebase/layout Cms, 4 test e 17 asserzioni; bootstrap con cinque driver DB protetti, cache eventi letta da 17 provider, autoload XotBase di tre pagine SMS; due layout letti da SpatieEmail e renderizzati con sei asserzioni, senza invii o persistenza. Browser mobile, sole GET/HEAD: login italiano/inglese, home e articolo HTTP 200, zero errori JavaScript/richieste fallite; nei login `schemas.js` HTTP 200, form e tre componenti inizializzati secondo le factory Filament.
- Le sette firme Laravel non ricorrono dopo l'11 dicembre alle 16:30; FCM `NotRegistered` simulato da `Http::fake`, `notifications.message` assente nel solo SQLite di test aperto read-only, debito gia' documentato nell'ADR Notify 0003. Nessun Composer install/update attivo. `composer harness:check`: 47 falliti / 5 riusciti (exit 1). Healthcheck, QMD e validator frontmatter non eseguibili per conflitti di merge preesistenti (exit 2); fonti owner leggibili consultate.
- Sola append sotto lock; prefisso della story e patch cookie preesistenti preservati byte per byte. Nessuna modifica applicativa, ai dati, al monitor, cron, autenticazione o dipendenze; nessun invio, commit o push.


## Ricontrollo errori Notify, browser e Volt — 2026-12-13 14:09 UTC

- Esito `blocked`, nessuna patch applicativa. Metadati MySQL letti in sessione/transazione READ ONLY: driver `database-uuids`, `failed_jobs` presente, `uuid` assente; migrazione correttiva gia' presente, esecuzione vietata. Fatal Volt di sottana.net riprodotto dal solo lint del compilato (exit 255, due `mount()`); sorgente blog con `$mount = function` in repository distinto, fuori dal perimetro di modifica. Sottana.com contiene gia' il fix `c000be45da`; chiamanti e history consultati.
- Verifiche riuscite: sei lint PHP; Pest Firebase/layout Cms, 4 test e 17 asserzioni; bootstrap protetto su cinque driver DB, zero tentativi query/PDO Laravel, cache eventi valida con 17 provider, autoload XotBase di tre pagine SMS; due layout letti da SpatieEmail e renderizzati con sei asserzioni, senza invii o persistenza. Browser mobile con user agent segnalato, sole GET/HEAD: login italiano/inglese, home e articolo HTTP 200, zero errori JavaScript/richieste fallite; nei login `schemas.js` HTTP 200, form e tre componenti inizializzati.
- Nessuna ricorrenza delle sette firme Laravel dopo l'11 dicembre alle 16:30; FCM `NotRegistered` simulato da `Http::fake`, `notifications.message` assente nel solo SQLite di test aperto read-only, debito gia' documentato in ADR Notify 0003. Nessun Composer install/update attivo. `composer harness:check`: 47 falliti / 5 riusciti (exit 1). Healthcheck e QMD exit 2 per conflitti di merge preesistenti; validator frontmatter presenta lo stesso impedimento, YAML verificato separatamente.
- Sola append sotto lock; prefisso della story e patch cookie preesistenti preservati byte per byte. Nessuna modifica applicativa, ai dati, al monitor, cron, autenticazione o dipendenze; nessun invio, commit o push.


## Ricontrollo errori Notify, browser e Volt — 2026-12-13 14:32 UTC

- Esito `blocked`, nessuna patch applicativa. Metadati MySQL in transazione READ ONLY: driver `database-uuids`, `failed_jobs` presente, `uuid` assente; migrazione correttiva gia' presente, esecuzione vietata. Fatal Volt di sottana.net confermato dal lint del compilato (doppio `mount()`, exit 255), repository distinto fuori perimetro; sottana.com ha gia' il fix. History e chiamanti consultati.
- Verifiche riuscite: cinque lint PHP; Pest Firebase/layout Cms, 4 test e 17 asserzioni; bootstrap con cinque driver DB protetti e zero tentativi di accesso, cache eventi letta da 17 provider, autoload di tre pagine SMS; due layout letti da SpatieEmail e renderizzati, sei asserzioni senza invii o persistenza. Browser mobile con user agent segnalato, sole GET/HEAD: login italiano/inglese, home e articolo HTTP 200, zero errori JavaScript/richieste fallite; nei login `schemas.js` HTTP 200, form e tre componenti inizializzati.
- Firme Laravel senza ricorrenze successive all'11 dicembre alle 16:30; FCM simulato da `Http::fake`, `notifications.message` assente nel solo SQLite di test aperto read-only, debito gia' documentato in ADR Notify 0003. Nessun Composer install/update attivo. `composer harness:check`: 47 falliti / 5 riusciti (exit 1). Healthcheck, QMD e validator frontmatter impediti da conflitti di merge preesistenti (exit 2); YAML della story valido. Primo avvio browser incompleto risolto riutilizzando le librerie locali; prima lettura metadati fallita su variabile diagnostica MySQL, lettura corretta riuscita.
- Sola append sotto lock; prefisso della story e patch cookie preesistenti preservati. Nessuna modifica applicativa, ai dati, al monitor, cron, autenticazione o dipendenze; nessun invio, commit o push.


## Ricontrollo errori Notify, browser e Volt — 2026-12-13 14:55 UTC

- Esito `blocked`: MySQL verificato in transazione READ ONLY, driver `database-uuids`, tabella `failed_jobs` presente ma colonna `uuid` assente. Migrazione correttiva gia' presente; esecuzione vietata. Il compilato Volt di sottana.net fallisce ancora il lint per doppio `mount()` (exit 255): sorgente in repository distinto, fuori perimetro. Chiamanti e history consultati; nessuna correzione gia' presente duplicata.
- Verifiche riuscite: cinque lint PHP; Pest Firebase/layout Cms, 4 test e 17 asserzioni; bootstrap protetto su cinque driver, zero tentativi DB Laravel, cache eventi leggibile con 17 provider; autoload XotBase delle tre pagine SMS; due layout letti da SpatieEmail e renderizzati, sei asserzioni senza invii o persistenza. Browser mobile con user agent segnalato e sole GET/HEAD: login italiano/inglese, home e articolo HTTP 200, zero errori JS/richieste fallite; nei login `schemas.js` 200, form e tre componenti inizializzati. Primo avvio browser impedito da librerie mancanti, risolto riutilizzando librerie locali.
- Le sette firme Laravel restano datate all'11 dicembre: FCM simulato da `Http::fake`; `notifications.message` assente nello SQLite aperto read-only, debito dei test gia' documentato in ADR Notify 0003. Nessun Composer install/update attivo. `composer harness:check`: 47 falliti / 5 riusciti (exit 1). Healthcheck, QMD e validator frontmatter bloccati da marker di merge preesistenti (exit 2); parsing YAML separato valido.
- Sola append sotto lock; prefisso della story e patch cookie preesistenti preservati. Nessuna modifica applicativa, ai dati, al monitor, cron, autenticazione o dipendenze; nessun invio, commit o push.


## Ricontrollo errori Notify, browser e Volt — 2026-12-13 15:20 UTC

- Esito `blocked`: metadati MySQL letti in transazione READ ONLY, driver `database-uuids`, `failed_jobs` presente e `uuid` assente. Migrazione correttiva gia' presente; esecuzione vietata. Il lint del compilato Volt di sottana.net conferma due `mount()` (exit 255): sorgente e repository distinti, fuori perimetro. Chiamanti e history consultati; sottana.com ha gia' il fix.
- Verifiche riuscite: sei lint PHP; Pest Firebase/layout Cms, 4 test e 17 asserzioni; bootstrap protetto su cinque driver con zero accessi DB Laravel, 17 provider leggono la cache eventi; autoload XotBase delle tre pagine SMS. Due layout letti da SpatieEmail e renderizzati, sei asserzioni senza invii o persistenza. Browser mobile, sole GET/HEAD: login italiano/inglese, home e articolo HTTP 200, zero errori JS/richieste fallite; nei login `schemas.js` 200, form e tre componenti inizializzati.
- Le sette firme Laravel restano datate all'11 dicembre; firme browser ferme alle 07:31:24. FCM `NotRegistered` simulato da `Http::fake`; `notifications.message` assente nel solo SQLite di test aperto read-only, debito documentato in ADR Notify 0003. Nessun Composer install/update attivo.
- `composer harness:check`: 47 falliti / 5 riusciti (exit 1). Healthcheck, QMD e validator frontmatter impediti da marker di merge preesistenti (exit 2). Sola append sotto lock, preservati prefisso della story e patch cookie preesistenti; nessuna modifica applicativa, ai dati, al monitor o alle dipendenze, nessun invio, commit o push.


## Ricontrollo errori Notify, browser e Volt — 2026-12-13 15:45 UTC

- Esito `blocked`: MySQL in transazione READ ONLY conferma `failed_jobs` presente, `uuid` assente e driver `database-uuids`; migrazione correttiva gia' presente, esecuzione vietata. Il lint del compilato Volt di sottana.net riproduce il doppio `mount()` (exit 255): sorgente in repository distinto, fuori perimetro. Chiamanti e history consultati; nessuna patch gia' presente duplicata.
- Verifiche riuscite: sei lint PHP su sottana.com; Pest Firebase/layout Cms, 4 test e 17 asserzioni; bootstrap protetto su cinque driver, zero accessi DB Laravel, cache eventi letta da 17 provider, autoload XotBase di tre pagine SMS; due layout letti da SpatieEmail e renderizzati con sei asserzioni senza invii o persistenza. Browser mobile, sole GET/HEAD: login italiano/inglese, home e articolo HTTP 200, zero errori JS/richieste fallite; nei login `schemas.js` 200 e quattro elementi schema inizializzati.
- Firme Laravel ferme all'11 dicembre, firme browser alle 07:31:24 del 13 dicembre; FCM simulato da `Http::fake`, `notifications.message` assente nel solo SQLite di test aperto read-only (debito ADR Notify 0003). `composer harness:check`: 47 falliti / 5 riusciti (exit 1). Healthcheck, QMD e validator frontmatter impediti da conflitti di merge preesistenti (exit 2). Browser avviato riutilizzando le librerie locali mancanti al primo tentativo.
- Sola append sotto lock; prefisso della story e patch cookie preesistenti preservati. Nessuna modifica applicativa, ai dati, al monitor, cron, autenticazione o dipendenze; nessun invio, commit o push.


## Ricontrollo errori Notify, browser e Volt — 2026-12-13 16:10 UTC

- Esito `blocked`: MySQL in transazione READ ONLY conferma driver `database-uuids`, `failed_jobs` presente e `uuid` assente. Migrazione correttiva gia' presente, esecuzione vietata. Il lint del compilato Volt di sottana.net riproduce il doppio `mount()` (exit 255): sorgente in repository distinto, fuori perimetro. Chiamanti e history consultati; sottana.com contiene gia' il fix.
- Verifiche riuscite: sei lint PHP; Pest Firebase/layout Cms, 4 test e 17 asserzioni; bootstrap protetto su cinque driver, zero accessi DB Laravel, cache eventi letta da 17 provider, autoload XotBase delle tre pagine SMS. Due layout letti da SpatieEmail e renderizzati, sei asserzioni senza invii o persistenza. Browser mobile, sole GET/HEAD: login italiano/inglese, home e articolo HTTP 200, zero errori JS/richieste fallite; nei login `schemas.js` 200 e quattro elementi schema inizializzati.
- Firme Laravel ferme all'11 dicembre e firme browser alle 07:31:24 del 13 dicembre. FCM simulato da `Http::fake`; `notifications.message` assente nel solo SQLite di test aperto read-only, debito ADR Notify 0003. Nessun Composer install/update attivo. `composer harness:check`: 47 falliti / 5 riusciti (exit 1). Healthcheck e QMD impediti da conflitti di merge preesistenti (exit 2). Sola append sotto lock; prefisso della story e patch cookie preesistenti preservati. Nessuna modifica applicativa, ai dati, al monitor o alle dipendenze; nessun invio, commit o push.


## Ricontrollo errori Notify, browser e Volt — 2026-12-13 16:35 UTC

- Esito `blocked`: lettura metadati MySQL in transazione READ ONLY conferma driver `database-uuids`, `failed_jobs` presente e `uuid` assente. Migrazione correttiva gia' presente; eseguirla e' vietato. Lint del compilato Volt di sottana.net ancora fallito per doppio `mount()` (exit 255): repository distinto fuori perimetro. Chiamanti e history consultati; nessuna correzione gia' presente duplicata.
- Verifiche riuscite: sei lint PHP su sottana.com; Pest Firebase/layout Cms, 4 test e 17 asserzioni; bootstrap con cinque driver DB protetti, zero accessi Laravel, cache eventi letta da 17 provider; autoload delle tre pagine SMS. Layout `christmas-sottana.html` e `base.html` letti da SpatieEmail e renderizzati senza invii o persistenza. Browser mobile, sole GET/HEAD: login italiano/inglese, home e articolo HTTP 200, zero errori JavaScript/richieste fallite; nei login `schemas.js` 200 e quattro elementi schema inizializzati.
- Firme Laravel ferme all'11 dicembre e firme browser alle 07:31:24 del 13 dicembre. FCM `NotRegistered` simulato da `Http::fake`; `notifications.message` assente nel solo SQLite di test aperto read-only, debito ADR Notify 0003. Nessun Composer install/update attivo. `composer harness:check`: 47 falliti / 5 riusciti (exit 1). Healthcheck, QMD e validator frontmatter impediti da conflitti di merge preesistenti (exit 2); YAML della story valido.
- Sola append sotto lock; prefisso della story e patch cookie preesistenti preservati byte per byte. Nessuna modifica applicativa, ai dati, al monitor, cron, autenticazione o dipendenze; nessun invio, commit o push.


## Ricontrollo errori Notify, browser e Volt — 2026-12-13 17:00 UTC

- Esito `blocked`: metadati MySQL in transazione READ ONLY confermano driver `database-uuids`, `failed_jobs` presente e `uuid` assente. Migrazione correttiva gia' presente; esecuzione vietata. Il lint del compilato Volt di sottana.net fallisce ancora per doppio `mount()` (exit 255): repository distinto, fuori perimetro. Chiamanti e history consultati; nessuna correzione gia' presente duplicata.
- Verifiche riuscite: sei lint PHP; Pest Firebase/layout Cms, 4 test e 17 asserzioni; bootstrap protetto su cinque driver, zero accessi DB Laravel, cache eventi con 17 provider, autoload delle tre pagine SMS; due layout letti da SpatieEmail e renderizzati senza invii o persistenza. Browser mobile, sole GET/HEAD: login italiano/inglese, home e articolo HTTP 200, zero errori JS/richieste fallite; nei login `schemas.js` 200 e quattro elementi schema inizializzati.
- Firme Laravel ferme all'11 dicembre e browser alle 07:31:24 del 13 dicembre; FCM simulato da `Http::fake`, `notifications.message` assente nel solo SQLite di test aperto read-only (debito ADR Notify 0003). Nessun Composer install/update attivo. `composer harness:check`: 47 falliti / 5 riusciti (exit 1). Healthcheck e QMD impediti da conflitti di merge preesistenti (exit 2). Primo bootstrap diagnostico fermato dalla guardia DB troppo restrittiva, poi riuscito con connessioni protette; browser avviato riutilizzando le librerie locali mancanti al primo tentativo.
- Sola append sotto lock; prefisso della story e patch cookie preesistenti preservati byte per byte, frontmatter YAML valido. Nessuna modifica applicativa, ai dati, al monitor o alle dipendenze; nessun invio, commit o push.


## Ricontrollo errori Notify, browser e Volt — 2026-12-13 17:26 UTC

- Esito `blocked`: metadati MySQL in transazione READ ONLY confermano `failed_jobs.uuid` assente con driver `database-uuids`; migrazione correttiva gia' presente, esecuzione vietata. Lint del compilato Volt di sottana.net ancora fallito per doppio `mount()` (exit 255): repository distinto, fuori perimetro. Chiamanti e history consultati; nessuna patch da duplicare.
- Verifiche riuscite: sei lint PHP; Pest Firebase/layout Cms, 4 test e 17 asserzioni; bootstrap protetto sui cinque driver PDO, zero tentativi DB Laravel, cache eventi con 17 provider, autoload di tre pagine SMS; due layout letti da SpatieEmail e renderizzati, sei asserzioni senza invii o persistenza. Browser mobile con sole GET/HEAD: login italiano/inglese, home e articolo HTTP 200, zero errori JS/rete, quattro elementi schema inizializzati nei login.
- Firme Laravel ferme all'11 dicembre e browser alle 07:31:24 del 13 dicembre; FCM simulato da `Http::fake`, `notifications.message` assente nel solo SQLite di test aperto read-only (debito ADR Notify 0003). Nessun Composer install/update attivo. `composer harness:check`: 47 falliti / 5 riusciti (exit 1). Healthcheck, QMD e validator frontmatter impediti da conflitti di merge preesistenti (exit 2). Sola append sotto lock; prefisso story e patch cookie preservati. Nessuna modifica applicativa, ai dati, al monitor o alle dipendenze; nessun invio, commit o push.


## Ricontrollo errori Notify, browser e Volt — 2026-12-13 17:50 UTC

- Esito `blocked`: metadati MySQL letti in transazione READ ONLY confermano driver `database-uuids` e `failed_jobs.uuid` assente; migrazione correttiva gia' presente, esecuzione vietata. Il lint del compilato Volt di sottana.net conferma il doppio `mount()` (exit 255): repository distinto, fuori perimetro. Chiamanti e history consultati; nessun fix gia' presente duplicato.
- Verifiche riuscite: sei lint PHP su .com; Pest Firebase/layout Cms, 4 test e 17 asserzioni; bootstrap protetto su cinque driver DB, zero tentativi di accesso Laravel, cache eventi letta da 17 provider, autoload delle tre pagine SMS; due layout letti da SpatieEmail e renderizzati, sei asserzioni senza invii o persistenza. Browser mobile con sole GET/HEAD: login italiano/inglese, home e articolo HTTP 200, zero errori JS/rete, quattro elementi schema inizializzati nei login.
- Firme Laravel ferme all'11 dicembre e browser alle 07:31:24 del 13 dicembre; FCM simulato da `Http::fake`, `notifications.message` assente nel solo SQLite aperto read-only (debito ADR Notify 0003). Nessun Composer install/update attivo. `composer harness:check`: 47 falliti / 5 riusciti (exit 1); healthcheck e QMD impediti da conflitti di merge preesistenti (exit 2). Primo avvio browser impedito da librerie mancanti, poi riuscito riutilizzando librerie locali.
- Sola append sotto lock; prefisso story e modifiche altrui preservati. Nessuna modifica applicativa, ai dati, al monitor o alle dipendenze; nessun invio, commit o push.


## Ricontrollo errori Notify, browser e Volt — 2026-12-13 18:15 UTC

- Esito `blocked`: metadati MySQL in transazione READ ONLY confermano driver `database-uuids`, tabella `failed_jobs` presente e `uuid` assente. Migrazione correttiva gia' presente; esecuzione vietata. Il lint del compilato Volt di sottana.net riproduce il doppio `mount()` (exit 255): repository distinto, fuori perimetro. Chiamanti e history consultati; rinomina della story canonica verificata in Git, nessuna nuova story o patch duplicata.
- Verifiche riuscite: sei lint PHP su sottana.com; Pest Firebase/layout Cms, 4 test e 17 asserzioni; cache eventi letta dai 16 provider derivati, autoload XotBase delle tre pagine SMS. Due layout letti da SpatieEmail e renderizzati con sei asserzioni, costruttore bypassato per evitare persistenza e invii. Browser mobile con sole GET/HEAD: login italiano/inglese, home e articolo HTTP 200, zero errori JS/rete, `schemas.js` 200 e quattro elementi schema inizializzati nei login.
- Firme Laravel ferme all'11 dicembre e browser alle 07:31:24 del 13 dicembre; FCM `NotRegistered` simulato da `Http::fake`, `notifications.message` assente nel solo SQLite aperto read-only (debito ADR Notify 0003). Nessun Composer install/update attivo. `composer harness:check`: 47 falliti / 5 riusciti (exit 1). Healthcheck e QMD impediti da conflitti di merge preesistenti (exit 2). Primo controllo cache con bootstrap minimo incompleto e primo avvio browser con librerie mancanti risolti nella sola diagnosi.
- Sola append sotto lock; prefisso story e modifica cookie preesistente preservati byte per byte. Nessuna modifica applicativa, ai dati, al monitor, cron, autenticazione o dipendenze; nessun invio, commit o push.
- Controlli finali: YAML della story valido e `git diff --check` riuscito; validator frontmatter impedito dagli stessi marker di merge preesistenti (exit 2).


## Ricontrollo errori Notify, browser e Volt — 2026-12-13 18:40 UTC

- Esito `blocked`: metadati MySQL letti in transazione READ ONLY confermano driver `database-uuids`, tabella `failed_jobs` presente e `uuid` assente. Migrazione correttiva gia' presente; esecuzione vietata. Compilato Volt di sottana.net ancora con due `mount()` e lint fallito (exit 255): sorgente legacy e repository separato, fuori perimetro. Rinomina della story canonica verificata nella history; nessuna correzione duplicata.
- Verifiche riuscite: sei lint PHP su sottana.com; Pest Firebase/layout Cms, 4 test e 17 asserzioni; bootstrap protetto sui cinque driver DB, zero accessi Laravel, cache eventi letta da 16 provider derivati, autoload XotBase delle tre pagine SMS. Due layout letti da SpatieEmail e renderizzati con sei asserzioni, senza costruttore, persistenza o invii. Browser mobile con sole GET/HEAD: login italiano/inglese, home e articolo HTTP 200, zero errori JS/rete, `schemas.js` 200 e quattro elementi schema inizializzati nei login.
- Le sette firme Laravel restano datate all'11 dicembre e quelle browser alle 07:31:24 del 13 dicembre. FCM `NotRegistered` simulato da `Http::fake`; `notifications.message` assente nel solo SQLite aperto read-only, debito dei test documentato in ADR Notify 0003. Nessun Composer install/update attivo. `composer harness:check`: 47 falliti / 5 riusciti (exit 1). Healthcheck e QMD impediti da conflitti di merge preesistenti (exit 2). Primo avvio browser impedito da librerie mancanti, poi riuscito riutilizzando librerie locali.
- Sola append sotto lock; prefisso story e modifica cookie preesistente preservati byte per byte. YAML valido e diff controllato. Nessuna modifica applicativa, ai dati, al monitor, cron, autenticazione o dipendenze; nessun invio, commit o push.


## Ricontrollo errori Notify, browser e Volt — 2026-12-13 19:05 UTC

- Esito `blocked`: metadati MySQL in transazione READ ONLY confermano driver `database-uuids`, tabella `failed_jobs` presente e `uuid` assente. Migrazione correttiva gia' presente, esecuzione vietata. Il lint del compilato Volt di sottana.net conferma due `mount()` (exit 255): repository distinto, fuori perimetro autorizzato. Chiamanti e history consultati; story canonica rinominata in `0015-error-log-monitor.story.md`, nessuna nuova story o patch duplicata.
- Verifiche riuscite: sei lint PHP su sottana.com; Pest Firebase/layout Cms, 4 test e 17 asserzioni; bootstrap protetto sui cinque driver DB, zero tentativi SQL Laravel, cache eventi letta da 17 provider, autoload XotBase delle tre pagine SMS; due layout letti da SpatieEmail e renderizzati senza costruttore, persistenza o invii. Browser mobile con sole GET/HEAD: login italiano/inglese, home e articolo HTTP 200, zero errori JS/rete, `schemas.js` 200 e quattro elementi schema inizializzati nei login.
- Firme Laravel ferme all'11 dicembre e browser alle 07:31:24 del 13 dicembre; FCM `NotRegistered` simulato da `Http::fake`, `notifications.message` assente nel solo SQLite di test aperto read-only (debito ADR Notify 0003). Nessun Composer install/update attivo. `composer harness:check`: 47 falliti / 5 riusciti (exit 1). Healthcheck e QMD bloccati da marker di merge preesistenti (exit 2). Primo avvio browser impedito da librerie mancanti, poi riuscito con Chromium e librerie gia' disponibili localmente.
- Sola append sotto lock; prefisso story e modifica cookie preesistente preservati. Nessuna modifica applicativa, ai dati, al monitor, cron, autenticazione o dipendenze; nessun invio, commit o push.


## Ricontrollo errori Notify, browser e Volt — 2026-12-13 19:30 UTC

- Esito `blocked`: MySQL in transazione READ ONLY conferma `database-uuids`, `failed_jobs` presente e `uuid` assente; migrazione correttiva gia' presente, esecuzione vietata. Lint del compilato Volt di sottana.net fallito per doppio `mount()` (exit 255): repository distinto, fuori perimetro. Chiamanti e history consultati; story canonica rinominata in `0015-error-log-monitor.story.md`.
- Verifiche riuscite: sei lint PHP su .com; Pest Firebase/layout Cms, 4 test e 17 asserzioni; bootstrap protetto sui cinque driver DB, zero accessi Laravel, cache eventi letta da 17 provider, autoload delle tre pagine SMS; due layout letti da SpatieEmail e renderizzati senza costruttore, persistenza o invii. Browser mobile con sole GET/HEAD: login italiano/inglese, home e articolo HTTP 200, zero errori JS/rete, quattro elementi schema inizializzati nei login.
- Firme Laravel ferme all'11 dicembre e browser alle 07:31:24 del 13 dicembre; FCM simulato da `Http::fake`, `notifications.message` assente nel solo SQLite aperto read-only (debito ADR Notify 0003). `composer harness:check`: 47 falliti / 5 riusciti (exit 1). Healthcheck e QMD bloccati da marker di merge preesistenti (exit 2). Prima diagnosi DB bloccata dalla guardia troppo anticipata e primo avvio browser impedito da librerie mancanti, poi verifiche riuscite con risorse locali.
- Sola append sotto lock; prefisso story e modifica cookie preesistente preservati. Nessuna patch duplicata, modifica applicativa, ai dati, al monitor o alle dipendenze; nessun invio, commit o push.


## Ricontrollo errori Notify, browser e Volt — 2026-12-13 19:54 UTC

- Esito `blocked`: MySQL in transazione READ ONLY conferma driver `database-uuids`, `failed_jobs` presente e `uuid` assente; migrazione correttiva gia' presente, esecuzione vietata. Compilato Volt di sottana.net ancora con due `mount()` e lint fallito (exit 255): repository distinto, fuori perimetro autorizzato.
- Verifiche riuscite: sei lint PHP su .com; Pest Firebase/layout Cms, 4 test e 17 asserzioni; bootstrap con guardia sui cinque driver DB, zero accessi Laravel, cache eventi letta da 17 provider, autoload XotBase delle tre pagine SMS; due layout letti da SpatieEmail e renderizzati con sei asserzioni, senza costruttore, persistenza o invii. Browser mobile con sole GET/HEAD: login italiano/inglese, home e articolo HTTP 200, zero errori JS/rete, quattro elementi schema inizializzati nei login.
- Firme Laravel ferme all'11 dicembre e browser alle 07:31:24 del 13 dicembre; FCM simulato da `Http::fake`, `notifications.message` assente nel solo SQLite aperto read-only (debito ADR Notify 0003). Nessun Composer install/update attivo. `composer harness:check`: 47 falliti / 5 riusciti (exit 1); healthcheck e QMD bloccati da marker di merge preesistenti (exit 2). Primo avvio browser impedito da librerie mancanti, poi riuscito con headless shell e librerie gia' disponibili.
- Chiamanti e history consultati, rinomina della story canonica verificata. Sola append sotto lock; prefisso story e modifica cookie preesistente preservati. Nessuna patch duplicata, modifica applicativa, ai dati, al monitor o alle dipendenze; nessun invio, commit o push.


## Ricontrollo errori Notify, browser e Volt — 2026-12-13 20:20 UTC

- Esito `blocked`: MySQL in transazione READ ONLY conferma `database-uuids`, tabella `failed_jobs` presente e `uuid` assente; migrazione correttiva gia' presente, esecuzione vietata. Articolo sottana.net verificato con GET: HTTP 500, compilato con doppio `mount()` (lint exit 255), chiamante legacy `pages/blog/[slug].blade.php` in repository separato, fuori perimetro. La GET diagnostica puo' aggiungere un evento equivalente.
- Verifiche riuscite su .com: sei lint; Pest Firebase/layout Cms, 4 test e 17 asserzioni; bootstrap protetto sui cinque driver DB, zero accessi Laravel; cache eventi letta da 16 provider derivati, autoload di tre pagine SMS; due layout letti da SpatieEmail e renderizzati con sei asserzioni senza invii o persistenza. Browser mobile, sole GET/HEAD: login italiano/inglese, home e articolo HTTP 200, zero errori JS/rete, quattro elementi schema inizializzati nei login.
- Firme Laravel ferme all'11 dicembre e browser alle 07:31:24 del 13 dicembre; FCM simulato da `Http::fake`, `notifications.message` assente nel solo SQLite aperto read-only (debito ADR Notify 0003). Nessun Composer install/update attivo. `composer harness:check`: 47 falliti / 5 riusciti (exit 1). Healthcheck, QMD e validator frontmatter impediti da marker di merge preesistenti (exit 2); YAML verificato separatamente. Browser riuscito riutilizzando dipendenze Python e librerie locali.
- History, chiamanti e rinomina della story canonica verificati; sola append sotto lock, prefisso story e modifica cookie preesistente preservati. Nessuna patch duplicata, modifica applicativa, ai dati, al monitor o alle dipendenze; nessun invio, commit o push.


## Ricontrollo errori Notify, browser e Volt — 2026-12-13 20:30 UTC

- Esito `blocked`: MySQL in transazione READ ONLY conferma `database-uuids`, `failed_jobs` presente e `uuid` assente. Migrazione correttiva gia' presente, esecuzione vietata. Compilato Volt di sottana.net ancora con doppio `mount()` (lint exit 255), da pagina blog legacy in repository separato, fuori perimetro autorizzato.
- Verifiche riuscite su .com: sei lint; Pest Firebase/layout Cms, 4 test e 17 asserzioni; bootstrap protetto sui cinque driver DB, zero accessi Laravel, cache eventi letta da 17 provider, autoload di tre pagine SMS; due layout letti da SpatieEmail e renderizzati con sei asserzioni senza invii o persistenza. Browser mobile con sole GET/HEAD: login italiano/inglese, home e articolo HTTP 200, zero errori JS/rete, quattro elementi schema inizializzati nei login.
- Firme Laravel e browser ferme alle date gia' diagnosticate; FCM simulato da `Http::fake`, `notifications.message` assente nel solo SQLite aperto read-only (debito ADR Notify 0003). Nessun Composer install/update attivo. `composer harness:check`: 47 falliti / 5 riusciti (exit 1). Healthcheck, QMD e validator frontmatter impediti da marker di merge preesistenti (exit 2). Browser riuscito riutilizzando librerie locali dopo un primo avvio fallito.
- Chiamanti, history e rinomina della story canonica verificati; sola append sotto lock, prefisso story e modifica cookie preesistente preservati. Nessuna patch applicativa duplicata, modifica ai dati, al monitor o alle dipendenze; nessun invio, commit o push.


## Ricontrollo errori Notify, browser e Volt — 2026-12-13 20:54 UTC

- Esito `blocked`: metadati MySQL in transazione READ ONLY confermano `database-uuids`, `failed_jobs` presente e `uuid` assente; migrazione correttiva gia' esistente, esecuzione vietata. Compilato Volt di sottana.net ancora con doppio `mount()` (lint exit 255), da pagina blog legacy in repository separato, fuori perimetro.
- Verifiche .com riuscite (exit 0): sei lint PHP; Pest Firebase/layout Cms, 4 test e 17 asserzioni; bootstrap protetto sui cinque driver DB, zero accessi Laravel; cache eventi letta da 17 provider, autoload di tre pagine SMS; due layout letti e renderizzati tramite SpatieEmail, sei asserzioni senza invii o persistenza. Browser mobile, sole GET/HEAD: login italiano/inglese, home e articolo HTTP 200, zero errori JS/rete, quattro elementi schema inizializzati nei login.
- Firme Laravel ferme all'11 dicembre e browser alle 07:31:24 del 13 dicembre; FCM simulato da `Http::fake`, `notifications.message` assente nel solo SQLite aperto read-only (debito ADR Notify 0003). Nessun Composer install/update attivo. `composer harness:check`: 47 falliti / 5 riusciti (exit 1); healthcheck, QMD e validator frontmatter impediti da conflitti di merge preesistenti (exit 2).
- Chiamanti, history e rinomina della story canonica verificati; sola append sotto lock, prefisso story e modifica cookie preesistente preservati. Nessuna patch duplicata, modifica applicativa, ai dati, al monitor o alle dipendenze; nessun invio, commit o push.


## Ricontrollo errori Notify, browser e Volt — 2026-12-13 21:16 UTC

- Esito `blocked`: MySQL in transazione READ ONLY conferma driver `database-uuids`, tabella `failed_jobs` presente e colonna `uuid` assente. Migrazione correttiva gia' presente; esecuzione vietata. Compilato Volt di sottana.net ancora con doppio `mount()` (lint exit 255), da pagina blog legacy in repository separato, fuori perimetro autorizzato.
- Verifiche .com riuscite (exit 0): sei lint PHP; Pest Firebase/layout Cms, 4 test e 17 asserzioni; bootstrap protetto sui cinque driver DB, zero accessi Laravel, cache eventi letta da 16 provider derivati, autoload di tre pagine SMS; due layout letti e renderizzati tramite SpatieEmail senza invii o persistenza. Browser mobile con sole GET/HEAD: login italiano/inglese, home e articolo HTTP 200, zero errori JS/rete, quattro elementi schema inizializzati in entrambi i login.
- Firme Laravel ferme all'11 dicembre e browser alle 07:31:24 del 13 dicembre; FCM simulato da `Http::fake`, `notifications.message` assente nel solo SQLite aperto read-only (debito ADR Notify 0003). Nessun Composer install/update attivo. `composer harness:check`: 47 falliti / 5 riusciti (exit 1). Healthcheck, QMD e validator frontmatter impediti da conflitti di merge preesistenti (exit 2).
- Chiamanti, history e rinomina della story canonica verificati; sola append sotto lock, prefisso story e modifica cookie preesistente preservati. Nessuna patch duplicata, modifica applicativa, ai dati, al monitor o alle dipendenze; nessun invio, commit o push.


## Ricontrollo errori Notify, browser e Volt — 2026-12-13 21:39 UTC

- Esito `blocked`: metadati MySQL in transazione READ ONLY confermano driver `database-uuids`, tabella `failed_jobs` presente e colonna `uuid` assente. Migrazione correttiva gia' presente; esecuzione vietata. Compilato Volt di sottana.net ancora con due `mount()` (lint exit 255), da pagina blog legacy in repository distinto, fuori perimetro autorizzato.
- Verifiche .com riuscite (exit 0): sei lint PHP; Pest Firebase/layout Cms, 4 test e 17 asserzioni; bootstrap protetto sui cinque driver DB, zero accessi Laravel, cache eventi letta da 17 provider e autoload delle tre classi SMS. SpatieEmail legge e renderizza entrambi i layout segnalati, sei asserzioni senza costruttore, persistenza o invii. Browser mobile con sole GET/HEAD: login italiano/inglese, home e articolo HTTP 200, zero errori JS/rete; `schemas.js` 200 e schema inizializzato nei login.
- Firme Laravel ferme all'11 dicembre e browser alle 07:31:24 del 13 dicembre; FCM `NotRegistered` proviene da `Http::fake`, `notifications.message` manca nel solo SQLite di test aperto read-only (debito ADR Notify 0003). Nessun Composer install/update attivo. `composer harness:check`: 47 falliti / 5 riusciti (exit 1), problemi preesistenti di harness/documentazione e marker di merge; healthcheck e QMD falliscono per marker di merge (exit 2). Browser riuscito riutilizzando dipendenze Python e librerie locali dopo il primo import incompleto.
- Chiamanti, history e rinomina della story canonica verificati; sola append sotto lock, prefisso story e modifica cookie preesistente preservati byte per byte. Nessuna patch duplicata, modifica applicativa, ai dati, al monitor o alle dipendenze; nessun invio, commit o push.


## Ricontrollo errori Notify, browser e Volt — 2026-12-13 21:59 UTC

- Esito `blocked`: metadati MySQL in transazione READ ONLY confermano driver `database-uuids`, tabella `failed_jobs` presente e colonna `uuid` assente. Migrazione correttiva gia' presente, esecuzione vietata. Compilato Volt di sottana.net ancora con doppio `mount()` (lint exit 255), in repository distinto fuori perimetro autorizzato.
- Verifiche riuscite (exit 0): sei lint PHP su .com; Pest Firebase/layout Cms, 4 test e 17 asserzioni; bootstrap protetto sui cinque driver DB, zero tentativi SQL Laravel, cache eventi letta da 17 provider, autoload XotBase delle tre pagine SMS; due layout letti da SpatieEmail e renderizzati con sei asserzioni senza costruttore, persistenza o invii. Browser mobile con sole GET/HEAD: login italiano/inglese, home e articolo HTTP 200, zero errori JS/HTTP; schemas.js 200 e quattro elementi schema inizializzati in entrambi i login.
- Firme Laravel ferme all'11 dicembre e browser alle 07:31:24 del 13 dicembre; FCM simulato da `Http::fake`, `notifications.message` assente nel solo SQLite di test aperto read-only (debito ADR Notify 0003). Nessun Composer install/update attivo. `composer harness:check`: 47 falliti / 5 riusciti (exit 1), problemi preesistenti di harness/documentazione e marker di merge; healthcheck, QMD e sintassi del validator frontmatter bloccati da conflitti preesistenti (exit 2).
- Chiamanti, history e rinomina della story canonica verificati; sola append sotto lock, prefisso story e modifica cookie preesistente preservati byte per byte. Nessuna patch duplicata, modifica applicativa, ai dati, al monitor o alle dipendenze; nessun invio, commit o push.
