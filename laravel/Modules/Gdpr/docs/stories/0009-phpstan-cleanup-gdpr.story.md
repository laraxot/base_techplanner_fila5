---
title: "[STORY] PHPStan cleanup — Gdpr"
type: story
module: Gdpr
status: done
priority: medium
created: 2026-10-06
updated: 2026-10-06
tags: [phpstan, cleanup, bmad, gdpr]
date_originale_nome_file: 2026-10-06
---

# [STORY] PHPStan cleanup — Gdpr

## User Request

«sistema tutte le segnalazioni di phpstan [...] concentrati sullo scopo/funzionalità, non sull'errore; aumenta la qualità del codice; usa enum al posto delle costanti».

Perimetro: segnalazioni PHPStan (level max) del modulo Gdpr. Errori di partenza: 4 `variable.unused` nei test (GdprBusinessLogicTest x3, RegisterWidgetTest x1). Nessuna modifica al codice applicativo.

## Analysis

**Scopo del codice.** Il modulo gestisce consensi (`Consent`), trattamenti (`Treatment`) ed eventi di audit (`Event`); `SaveGdprConsentsAction` salva i consensi della
registrazione mappando `privacy_accepted -> privacy_policy`, `terms_accepted -> terms_conditions`, `marketing_consent -> marketing_consent`.

- **`GdprBusinessLogicTest`** ('can track gdpr audit trail', 'can handle consents with different treatments'): le righe `Consent::create()` servono solo per
  l'effetto sul DB, poi i test interrogano `Consent::where(...)`. Le variabili non servivano: ora le create non assegnano nulla (nel working tree era stato aggiunto il prefisso `$_`,
  che zittisce PHPStan senza correggere nulla).
- **`RegisterWidgetTest`** ('saves gdpr consents for a user when treatments exist'): il trattamento `terms_conditions` veniva creato e `terms_accepted => true` passato all'action, ma l'esito
  del consenso "terms" **non veniva mai verificato** (solo privacy e marketing). Aggiunta l'asserzione: il consenso terms e' accettato (`accepted_at` valorizzato), con lo stesso
  schema condizionale dei due controlli esistenti.

## Acceptance Criteria

- [x] Nessuna variabile inutilizzata nei test segnalati ne' prefissi `$_` usati per zittire PHPStan
- [x] Il test di `SaveGdprConsentsAction` verifica anche il consenso `terms_conditions`
- [x] PHPStan: 0 errori sul modulo Gdpr (run per path e run completo)

## GitHub (tracciamento)

- Issue: TODO (gh non installato su questa macchina)
- Discussion: TODO

Dev story: [phpstan-cleanup-gdpr.dev.md](./phpstan-cleanup-gdpr.dev.md)

## Segnalazione `typeCoverage.paramTypeCoverage` nel test della config Data (1)

`tests/Unit/Datas/GdprConfigDataTest.php`, test «the cookie inventory states the consent duration saved in the tenant file»:
`collect($inventory->cookies)->first(static fn ($cookie): bool => $cookie->name === $consentName)`.

- Scopo: trovare nell'inventario il cookie del consenso (nome da `cookie-consent.cookie_key`) per controllare che la sua durata
  riporti i 365 giorni salvati nel file del tenant.
- Tipo reale: `GetCookieInventoryAction::execute()` ritorna `CookieInventoryData` e `$cookies` e' `list<CookieData>`, un array PHP
  semplice. `collect()` di un array di oggetti li lascia oggetti (diverso dal caso `DataCollection`, che e' `Arrayable` e verrebbe
  appiattita in array). La closure riceve quindi `Modules\Gdpr\Datas\CookieData`, che ha `name`, `category`, `purpose`, `duration`.
- Fix: `static fn (CookieData $cookie): bool => ...` piu' `use Modules\Gdpr\Datas\CookieData;`. Nessun altro cambio.

Verifica:

- `php -l`, Pint: ok. `phpstan analyse` sul file, neon privato: exit 0, `[OK] No errors`.
- Pest `--test-directory=Modules/Gdpr/tests` sul file: 4 passati, 6 asserzioni, exit 0 (dopo l'edit; il test non fallisce per il tipo,
  quindi la closure riceve davvero `CookieData`).
- `typeCoverage.paramTypeCoverage` si vede solo nel run `Modules` intero: lo esegue il coordinatore.
