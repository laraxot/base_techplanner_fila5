---
title: "Integrità delle evidenze CI — LLM Wiki"
type: concept
tags: [second-brain, ecc, bmad, phpstan, ci, root-cause]
updated: 2026-12-16
qmd: "laraxot tests false green cache database bootstrap composer phpstan pint filament css"
---

# Integrità delle prove CI

## Problema ricorrente

Una pipeline può essere formalmente verde pur non avendo eseguito il comportamento richiesto: `|| true` converte il codice di uscita in zero, `continue-on-error` ignora errori, la mancanza di schema di test impedisce l'inizializzazione e un job non raggiunge la fase Pest.

## Evidenze verificate

- [PHPStan Modules L10 sul commit `04a9be1c`](https://github.com/laraxot/base_techplanner_fila5/actions/runs/49338570386): `[OK] No errors`. **Non implica** che tutti i test siano verdi.
- [TechPlanner CI sullo stesso commit](https://github.com/laraxot/base_techplanner_fila5/actions/runs/49338570545): `php artisan key:generate` ha tentato una lettura cache nel database SQLite inesistente; i test successivi sono stati saltati.
- [CI globale](https://github.com/laraxot/base_techplanner_fila5/actions/runs/49338570386): il comando Pest era terminato con `|| true` pur avendo registrato errore `SQLSTATE[42S02]` per tabella `cache` mancante; il job Pint ha registrato 1.386 errori; il tema Meetup non trovava CSS Filament.
- Al bootstrap Laravel può usare il cache store configurato `database` **prima** che sia creata la tabella `cache`; per test isolati usare `CACHE_STORE=array` e `SESSION_DRIVER=array`, senza cambiare la configurazione di produzione.
- Il CSS del tema `Themes/Meetup/resources/css/app.css` deve raggiungere `laravel/vendor` risalendo quattro directory, e il job di build deve prima installare i package PHP necessari.
- La configurazione PHPStan includeva un file baseline **vuoto**; l'include è stato rimosso dal commit `b5ec7f90`. I parametri `treatPhpDocTypesAsCertain: false` e `reportUnmatchedIgnoredErrors: false` restano debito di rigore da misurare. Il risultato L10 resta valido nel suo scope ma non autorizza dichiarazioni non misurate.

## Regola operativa

Prima di proclamare `done`:
1. Controllare **SHA**, data, comando effettivo, codice di uscita, job e step in GitHub Actions.
2. Non usare `|| true` nei gate Pest, PHPStan, Pint, build, harness. Gli skip intenzionali devono essere motivati e visibili.
3. Separare gli errori di ambiente, di stile, di tipi e di comportamento. Un `cache` mancante nella CI non va corretto cambiando la logica di dominio.
4. Non eseguire `migrate:fresh` in ambienti persistenti/produzione. Migrazioni CI soltanto su database effimeri.
5. Evitare duplicare hook o strumenti: riutilizzare i controlli Xot e gli strumenti già configurati.

## Conoscenza riutilizzabile

**Root cause:** cache database prima della migrazione → errore durante Artisan boot → nessun test eseguito. **Riparazione minima completa:** configurazione cache/session in memoria nel job di test; creare database SQLite effimero per l'eventuale bootstrap legacy; segnalare ogni test fallito realmente. Ripetere su runner per validare.

**Root cause build:** CSS richiamato dalla cartella del tema con `../../vendor` e composer non installato nel job → file mancanti. **Riparazione:** `../../../../vendor` e setup Composer nel job del tema; verificare che il package reale contenga il CSS richiamato.

**Trade-off:** il file `laravel/phpstan.neon` resta immutato fino a un run di prova che misura i cambiamenti di rigore e determina le root cause. Non abbassare il livello e non creare baseline.

## Diagnosi successive

- I test globali non riconoscono l'opzione `--no-interaction` inoltrata da Artisan a Pest; chiamare `php artisan test` e far propagare il vero codice di uscita.
- Il repository include test Sixteen/Fixcity per un host in cui `Modules/Fixcity` non esiste. Tenerli visibili con skip esplicito solo in quell'host; non cancellare test o simulare esecuzioni.
- Filament CSS proviene da `laravel/vendor`; il tema Meetup utilizza già `@tailwindcss/vite`, perciò l'ulteriore configurazione PostCSS importava un plugin npm non installato e due moduli locali inesistenti. Il [job Theme Build del run 49756749837](https://github.com/laraxot/base_techplanner_fila5/actions/runs/49756749837) risulta **success** dopo aver rimosso la configurazione obsoleta.
- `mcamara/laravel-localization v2.4.2` è formalmente compatibile via Composer con Laravel 13 ma il codice eseguito in `RouteTranslationsCacheCommand::buildRouteCacheFile` non è compatibile con la firma di Laravel 13.46.0. Trattare come **incompatibilità concreta** del package: [issue #442](https://github.com/laraxot/base_techplanner_fila5/issues/442), niente patch manuale al vendor o falsi successi.
- GitHub Actions con `cancel-in-progress` invalida le precedenti evidenze dopo commit ravvicinati: usare solo run del commit valutato e separare `cancelled`, `failed` e `success`.
- `bashscripts` alla root è un symlink al progetto `base_ptvx_fila5` e non è direttamente disponibile come cartella nel repository TechPlanner. Auditare i prompt solo dalla destinazione reale; non ricreare copie.

## Fonti e manutenzione

- [BMAD checkpoint della sessione](../bmad/0001-ci-evidence-integrity.story.md).
- [Issue qualità CI](https://github.com/laraxot/base_techplanner_fila5/issues/66), [issue Pint](https://github.com/laraxot/base_techplanner_fila5/issues/177).
- [PHPStan documentazione](https://phpstan.org/documentation), [Laravel testing](https://laravel.com/docs/13.x/testing), [Filament 5 styling](https://filamentphp.com/docs/5.x/styling/overview).

Rivedere questa pagina dopo ogni modifica ai workflow. Le prove sono del 14 dicembre 2026, quindi non sostituiscono il controllo della nuova esecuzione.
