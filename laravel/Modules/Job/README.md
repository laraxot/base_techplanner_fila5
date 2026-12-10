---
title: "Job — Monitor Code e Scheduler"
type: module-readme
module: Job
status: active
created: 2026-09-14
updated: 2026-10-07
tags: [module, laraxot, job, queue, async, retries, scheduler]
qmd: "job queue async actions retries scheduler module documentation"
issues:
  - "https://github.com/laraxot/module_job_fila5/issues/54"
  - "https://github.com/laraxot/module_job_fila5/issues/59"
discussions:
  - "https://github.com/laraxot/module_job_fila5/discussions/55"
related:
  - "./docs/"
  - "./docs/architecture.md"
  - "./docs/bmad/livewire-inventory.md"
  - "./docs/stories/12.1.retire-job-http-livewire.story.md"
  - "./docs/stories/02.job-merge-conflict-resolution.story.md"
sources: []
---

<p align="center">
  <h1 align="center">Job</h1>
  <p align="center"><em>Monitor delle code Laravel e scheduler di task persistiti su database.</em></p>
</p>

<p align="center">
  <a href="https://www.php.net/"><img src="https://img.shields.io/badge/PHP-%5E8.3-777BB4?logo=php&logoColor=white" alt="PHP ^8.3"></a>
  <a href="https://laravel.com/"><img src="https://img.shields.io/badge/Laravel-13-FF2D20?logo=laravel&logoColor=white" alt="Laravel 13"></a>
  <a href="https://filamentphp.com/"><img src="https://img.shields.io/badge/Filament-5-ffab00?logo=laravel&logoColor=white" alt="Filament 5"></a>
  <a href="LICENSE"><img src="https://img.shields.io/badge/License-MIT-green.svg" alt="License MIT"></a>
  <a href="https://github.com/laraxot/module_job_fila5/pulls"><img src="https://img.shields.io/badge/PRs-welcome-brightgreen.svg" alt="PRs welcome"></a>
</p>

<p align="center">
  <img src="https://raw.githubusercontent.com/laraxot/module_job_fila5/dev/docs/manuals/assets/job-admin-dashboard.webp" width="880" alt="Dashboard Job nel pannello Filament">
</p>

Modulo Composer standalone che estende il sistema di code di Laravel con
monitoraggio, scheduling su database e UI di amministrazione. È pensato per
essere installato in qualsiasi applicazione Laravel dell'ecosistema Laraxot:
il progetto ospitante decide branding, ruoli, notifiche e configurazione.

## Cosa fa

- **Monitor delle code** — viste Filament su `jobs`, `failed_jobs`,
  `job_batches`, job in attesa e `JobManager` per il tracciamento delle
  esecuzioni.
- **Scheduler su database** — modelli `Schedule`, `ScheduleHistory` e `Task`
  (cron, comando, opzioni, stato) con azioni accodabili.
- **Import/Export** — risorse Filament su `imports`, `exports` e
  `failed_import_rows`.
- **Retry e stato** — gestione dei fallimenti e dello stato dei job.
- **Widget dashboard** — `JobStatusWidget`, `ScheduleStatusWidget`,
  `QueueListenWidget`, `ClockWidget` e pagina `JobMonitor`.
- **Connessione dedicata** — i modelli usano la connessione database `job`
  (`Modules\Job\Models\BaseModel::$connection`), configurabile dall'host.

## Documentazione

- [Indice documentazione](docs/index.md) · [README docs](docs/README.md)
- [Manuale utente](docs/manuals/manuale-utente.md)
- [Contratti](docs/contracts/) · [ADR](docs/adr/) · [Story BMAD](docs/stories/)

Ultimo esito noto: PHPStan su `Modules/Job` exit 0 dopo la risoluzione dei marker
di merge (story [02.Job-merge-conflict-resolution](docs/stories/0002-job-merge-conflict-resolution.story.md)).

- Branch di lavoro: `dev`. I test girano nel contesto dell'app Laravel
  ospitante (`vendor/bin/pest Modules/Job`, `phpstan analyse Modules/Job`).
- La documentazione resta sotto `docs/` (massimo 100 file `.md`); le decisioni
  vanno in `docs/adr/` e i contratti in `docs/contracts/`.

## Contribuire

Issue e pull request su
[GitHub](https://github.com/laraxot/module_job_fila5). I commit seguono
[Conventional Commits](https://www.conventionalcommits.org/) e citano sempre
l'issue di riferimento (`#N`).
