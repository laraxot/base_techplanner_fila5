---
title: "ADR — integrazioni Geo come Actions"
type: decision
status: accepted
module: Geo
created: 2026-11-23
updated: 2026-11-23
---

# Integrazioni Geo come Actions

## Contesto

`BaseGeoService` era una base astratta non referenziata dal codice di
produzione. Le integrazioni operative sono già esposte dalle Queueable Actions
in `app/Actions`, mentre la regola architetturale del progetto vieta di
aggiungere use case nelle cartelle `app/Services`.

## Driver della decisione

Riportati dalla versione numerata [0004-no-service-geo-integrations](0004-no-service-geo-integrations.md), che registra la stessa decisione.

- La regola architetturale vieta use case in `app/Services`: una base lì è una violazione, non un'eccezione.
- Una classe astratta senza chiamanti verificati inganna chi la legge e suggerisce un'estensione che non esiste.
- Le integrazioni esistenti sono già Queueable Actions con contratto: il punto di estensione c'è già.

## Decisione

Il codice morto `BaseGeoService` viene rimosso. Le responsabilità HTTP,
cache, rate limiting e trasformazione delle risposte restano nelle Actions
owner, ciascuna con il proprio contratto in `docs/contracts/`.

## Alternative scartate

- Conservare la classe come base futura: avrebbe mantenuto una violazione
  architetturale senza chiamanti verificati.
- Spostarla in `Support`: avrebbe solo nascosto la responsabilità condivisa
  senza risolvere l'assenza di un contratto concreto.
- Reintrodurre un Service wrapper: duplicava le Actions esistenti.

## Conseguenze

- `Modules/Geo/app/Services` non contiene più questa base obsoleta.
- Le nuove integrazioni devono essere Queueable Actions e documentare input,
  output, invarianti, effetti collaterali, errori e limiti.
- I consumer legacy devono migrare verso l'Action specifica, non verso una
  nuova classe base generica.

## Verifica

- `Modules/Xot/tests/Arch/ArchitectureTest.php`, regola «a use case is an Action, not a Service» (`vendor/bin/pest --testsuite=Arch`
  da `laravel/`): nessuna classe nel namespace `Modules\Geo\Services` oltre a quelle elencate come debito nella chiave `services`
  di `Modules/Geo/tests/Arch/debt.php`.
- Stato al 2026-12-26: `BaseGeoService` non esiste piu'. Il file e' stato cancellato nel commit `fd2cb9573` (2026-12-10) insieme a
  `GeoDataService`, `GeoDataValidator` e `HereService`; il commit non ha un messaggio descrittivo, il motivo e' scritto nel commento
  della chiave `services` di `Modules/Geo/tests/Arch/debt.php` (classe astratta, soli membri protected, nessuna sottoclasse,
  successore `Modules/Geo/app/Actions/GoogleMaps/GoogleMapsHttpAction.php`). La rimozione descritta nella Decisione e' quindi
  completata per questa classe.
- Debito che resta: `GeoService`, `GeocodingService`, `GoogleMapsService` e `MapService` sono ancora in `app/Services` ed elencate
  in `debt.php`; quando spariranno la chiave `services` diventera' `[]`. Il nome `Modules\Geo\Services\BaseGeoService` e' ancora
  nella lista `security` dello stesso file (riga 24): voce rimasta dopo la cancellazione, da togliere.
