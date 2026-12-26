---
title: "Pest per modulo: misura, cause dei fallimenti, correzioni"
type: audit
status: in-progress
created: 2026-12-26
updated: 2026-12-26
issue: 446
tags: [pest, test, audit, moduli, sqlite]
related:
  - ../stories/0019-porta-tutto-al-top.story.md
---

# Pest per modulo

Misura di `laravel/Modules/*/tests`, un modulo alla volta, sulla macchina di lavoro dell'agente (2 core, PHP 8.4,
nessun MySQL/MariaDB in ascolto). Comando:

```bash
cd laravel && timeout 900 php -d memory_limit=2G vendor/bin/pest Modules/<M>/tests < /dev/null
```

Per Xot sono escluse `tests/Unit/Docs` e `tests/Unit/Harness` (di un altro agente nella stessa story). Xot intero
esaurisce 2 GB dentro `tests/Arch` (parser PHP su tutto il codice): è misurato in due lotti, `Arch`+`Architecture` con
`memory_limit=5G`.

## Risultati

"Prima" = prima corsa, con il db di test locale (`database/test_data.sqlite`, non versionato) senza la maggior parte
delle tabelle. "Dopo" = dopo le correzioni sotto e dopo aver migrato in locale tutte le migrazioni dei moduli in quel
file (`DB_DATABASE=$PWD/database/test_data.sqlite php artisan migrate --env=testing --database=sqlite
--path=Modules/<M>/database/migrations`).

| Modulo | Prima | Dopo |
|---|---|---|
| AI | 1173 passed | invariato |
| Activity | 134 failed, 4 risky, 21 skipped, 406 passed | 8 failed, 4 risky, 21 skipped, 532 passed |
| Blog | 38 failed, 8 passed | 35 failed, 11 passed |
| Cms | 158 failed, 7 risky, 48 todos, 61 skipped, 656 passed | 131 failed, 7 risky, 48 todos, 62 skipped, 682 passed |
| Comment | 65 failed, 3 passed | 29 failed, 39 passed |
| DbForge | nessun test | — |
| Employee | EmployeeTest: 18 failed (misurato prima della correzione) | 71 passed |
| Gdpr | 36 failed, 3 risky, 27 skipped, 192 passed | 5 failed, 3 risky, 24 skipped, 226 passed |
| Geo | 26 failed, 3 risky, 9 todos, 9 skipped, 715 passed | 1 failed, 4 risky, 9 todos, 9 skipped, 739 passed |
| Job | 48 failed, 379 passed | 427 passed |
| Lang | 22 failed, 1 risky, 1 skipped, 255 passed | 7 failed, 1 risky, 1 skipped, 270 passed |
| Media | 309 failed (0 assertions) | 9 failed, 2 todos, 5 skipped, 293 passed |
| Notify | 243 failed, 1 risky, 2 skipped, 788 passed | 71 failed, 1 risky, 2 skipped, 960 passed |
| Rating | 2 failed, 8 skipped, 181 passed | 2 failed, 6 skipped, 183 passed |
| Seo | 9 failed, 94 passed | 2 failed, 101 passed |
| TechPlanner | 1 skipped, 233 passed | invariato |
| Tenant | 165 failed, 11 skipped, 116 passed | 66 failed, 11 skipped, 215 passed |
| UI | 3 failed, 1 risky, 120 skipped, 257 passed | invariato |
| User | 91 failed, 25 risky, 6 todos, 61 skipped, 1552 passed | 84 failed, 25 risky, 6 todos, 57 skipped, 1563 passed |
| Xot (senza Arch) | fatal: memoria esaurita in `tests/Arch` | 177 failed, 14 risky, 6 incomplete, 5 todos, 84 skipped, 1175 passed |
| Xot `Arch`+`Architecture` (5 GB) | — | 1 deprecated, 8 failed, 32 passed |

## Bug veri corretti (con il test che li prova)

| Dove | Bug | Prova |
|---|---|---|
| Employee | Nessuna migrazione creava su `users` le colonne del dipendente (`employee_code`, `personal_data`, ...) che modello, factory e `TimeClock` scrivono (ADR Employee 0002): `Employee::create()` falliva. Migrazione additiva `add_employee_columns_to_users_table`; la factory riempie `users.email`/`name` da `contact_data`/`personal_data`. | `Modules/Employee/tests/Unit/Models/EmployeeTest.php` (18) |
| Xot | `filament:optimize-memory` leggeva `option('verbose')`, che esiste solo dentro l'applicazione Artisan: ora `output->isVerbose()`. | `XotExecuteCoverage50Test`, `XotCommandsActionsHundredCoverageTest` |
| Xot | Il docblock `@method make(string ...)` di `XotBaseGroup` copriva la firma vera di Filament (`make(array\|Closure $schema)`). | `XotAggressiveSweepAbstractStubsTest` (7 stub su 7) |
| Tenant | `GetTenantNameAction` con host vuoto restituiva `''` invece di `localhost` (TENANT-NAME-INV-1). | `Modules/Tenant/tests/Unit/Actions/GetTenantNameActionTest.php` |
| Contenuti sottana.net | `config/net/sottana1/database/content/pages/contatti.json` con virgola finale: JSON non valido, pagina contatti illeggibile. | `Modules/Cms/tests/Unit/Content/ContentIntegrityGuardTest.php` |

## Cause dei fallimenti corrette nei test (non nel prodotto)

- File di test senza `uses(TestCase::class)` che usano `$this`/`app()`/`config()`: EmployeeTest, 10 file Tenant
  `Actions`/`Datas`, 4 file Tenant Sushi (un boot fallito lasciava il modello "in booting" e faceva cadere tutti i
  test Sushi successivi del processo).
- Transazione aperta su una connessione mysql senza server: Comment e Cms facevano il ripiego su sqlite dopo
  `parent::setUp()` (o mai), Media e Blog avvolgevano `mysql`/`mariadb`. Nuovo trait
  `Modules/Xot/tests/Support/TransactsReachableConnections.php` (include `DatabaseTransactions`, avvolge solo le
  connessioni configurate e raggiungibili); Cms ora ha anche `DatabaseTransactions`.
- Fixture rotte: `TestActivityModel` aveva perso `$table`/`$fillable` in b680f655f; vista mancante per lo stub
  `XotAbsViewColumn3` (ora in `Modules/Xot/tests/Fixtures/views`, registrata solo nel test).

## Solo ambiente (non bug)

- Tabelle mancanti nel db di test locale: risolte migrando in locale (vedi sopra). Restano `no such table: tenants`
  (Tenant, 32) anche dopo la migrazione del modulo.
- `spatie/laravel-comments` non installato (`Spatie\Comments\...` not found): Comment, 29.
- Test Blog che estendono `Tests\TestCase` (radice, db `:memory:` senza tabelle) invece del TestCase del modulo: 21
  `no such table: articles` + 14 `Connection refused`. Violano la regola "test solo nel TestCase del modulo".
- Xot `tests/Arch` richiede più di 2 GB.

## Aperti (non corretti, da decidere o da analizzare)

- `ContentIntegrityGuardTest`: `config/net/sottana1/database/content/pages/1.json` e `home.json` dichiarano entrambi
  lo slug `home`. Quale tenere è una scelta di contenuto.
- Notify: `notifications has no column named message`/`tenant_id`, `contacts has no column named email` (28): la
  tabella `notifications` nel db di test ha lo schema di un altro modulo. Da verificare quale migrazione vince.
- Xot: `ValidationMessagesTest` (61), `EveryModuleHasSettingPageTest` (17), `PublicAssetsAreSymlinkedTest` (11),
  `NoServicesTest` (7): guardie di progetto, non analizzate.
- Tenant: 12 asserzioni Sushi (ordine dei record, file JSON) e test su `tenants`.
- User (84), Cms (131: status HTTP, componenti Livewire senza `save`), Gdpr, Lang, Media, Rating (un test legge
  `Modules/IndennitaResponsabilita`, modulo di un altro progetto), Seo, UI: non analizzati per limite di tempo.
- Debito ADR Employee 0003 confermato dal codice: `departments.manager_id` è `unsignedBigInteger` ma punta a un utente
  UUID.
- `Employee::$fillable` sostituisce quello di `User`: `email`, `name`, `password` non sono assegnabili in massa su un
  `Employee` (la factory funziona perché le factory scrivono senza guardia).
- Documentazione UI (`Modules/UI/docs/roadmap.md`, `architecture.md`) mostra `LocationSelector::make('location')`, che
  con la firma di `Group::make()` lancia TypeError.
- Il contratto `Modules/Tenant/docs/contracts/get-tenant-name-action.md` descrive ancora come "limite noto" il nome
  vuoto con host vuoto, ora corretto.
