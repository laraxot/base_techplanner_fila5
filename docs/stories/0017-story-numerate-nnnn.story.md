---
title: "Tutte le story numerate NNNN- in ogni cartella"
type: story
status: done
created: 2026-12-13
updated: 2026-12-13
issue: 428
tags: [bmad, story, naming, second-brain, adr-0055]
qmd: "story numerate NNNN rinomina 588 story docs/stories moduli temi ADR Xot 0055 gate StoryFilenamesAreNumberedTest"
related:
  - ../../laravel/Modules/Xot/docs/adr/0055-story-sempre-numerate-nnnn.md
  - ../../laravel/Modules/Xot/tests/Unit/Docs/StoryFilenamesAreNumberedTest.php
---

# Tutte le story numerate NNNN- in ogni cartella

## Context and Problem Statement

Marco, 2026-12-13: «tutte le stories devono partire con un numero NNNN, percio' poteva essere
docs/stories/0006-error-log-monitor.story.md». Il gate di ADR Xot 0040 guardava solo `docs/bmad/stories`; nelle
cartelle usate davvero (`docs/stories` di root, moduli e temi) c'erano 588 file senza numero.

## Decision Drivers

* Ordine di Marco, valido per tutte le story (principio, non il solo file citato).
* Nessun link rotto nel second brain.
* Niente file cancellati, niente modifiche altrui nel commit.

## Considered Options

* Rinominare solo `docs/stories/error-log-monitor.story.md`.
* Rinominare tutte le story, aggiornare i riferimenti, mettere un gate.

## Decision Outcome

Chosen option: "Rinominare tutte le story", because la regola è generale e senza gate il debito ritorna.
Decisione registrata in [ADR Xot 0055](../../laravel/Modules/Xot/docs/adr/0055-story-sempre-numerate-nnnn.md).

Fatto:

* 588 file in 35 cartelle rinominati con `git mv` a `NNNN-slug` (prossimo numero libero per cartella, in ordine di
  creazione: `created:` della frontmatter, poi primo commit). Il `.dev.md` prende il numero della sua story; le
  note non-story (`continuazione-domani.md`) prendono il numero ma restano `.md`.
* 432 file con riferimenti aggiornati (percorso relativo risolto; nome nudo solo se univoco nel modulo o tema).
* 4 numeri già doppi nella stessa cartella rinumerati (Notify 0123, Rating 0106, Xot 0238 e 0239).
* `Modules/AI/docs/bmad/dashboard-provider-docs.story.md` spostata in `stories/0002-...`.
* `docs/stories/error-log-monitor.story.md` → `0015-error-log-monitor.story.md`: aveva modifiche non committate di
  un altro agente, restano nel working tree e non entrano nel commit.

### Consequences

* Good, because ogni story ha un ID ordinabile; il gate `BmadStoriesAreMadrFormatTest` (basename) torna verde.
* Bad, because i link esterni (chat, issue) ai vecchi nomi non funzionano più.

### Confirmation

* `cd laravel && vendor/bin/pest Modules/Xot/tests/Unit/Docs/StoryFilenamesAreNumberedTest.php` (3 verdi).
* `composer harness:check`: 47 falliti prima e dopo (debito preesistente, non dipende da questa rinomina).

## Da decidere (Marco)

Copie identiche nella stessa cartella, ora con due numeri diversi: tenerne una sola?

- `laravel/Modules/Lang/docs/bmad/stories`: `0034-quality-gates-phpstan-swarm.story.md` = `0035-quality-gates-phpstan-swarm-23.story.md`
- `laravel/Modules/Lang/docs/bmad/stories`: `0034-quality-gates-phpstan-swarm.story.md` = `0036-quality-gates-phpstan-swarm.story.md`
- `laravel/Modules/Lang/docs/bmad/stories`: `0039-module-bmad-audit.story.md` = `0040-module-bmad-audit-lang-baseline-analisi-completa.story.md`
- `laravel/Modules/Lang/docs/bmad/stories`: `0043-lang-phpstan-l10.story.md` = `0045-lang-phpstan-l10.story.md`
- `laravel/Modules/Lang/docs/bmad/stories`: `0050-docs-consolidation.story.md` = `0052-docs-consolidation-06.story.md`
- `laravel/Modules/Lang/docs/stories`: `0048-continuation.story.md` = `0049-continuation-11.story.md`
- `laravel/Modules/Lang/docs/stories`: `0048-continuation.story.md` = `0050-continuation.story.md`
- `laravel/Modules/Lang/docs/stories`: `0055-2-10-phpstan-cluster2-lang-pdnd-ui.story.md` = `0056-phpstan-cluster2-lang-pdnd-ui.story.md`
- `laravel/Modules/Lang/docs/stories`: `0055-2-10-phpstan-cluster2-lang-pdnd-ui.story.md` = `0057-phpstan-cluster2-lang-pdnd-ui-06.story.md`
- `laravel/Modules/Lang/docs/stories`: `0055-2-10-phpstan-cluster2-lang-pdnd-ui.story.md` = `0058-phpstan-cluster2-lang-pdnd-ui.story.md`
- `laravel/Modules/Lang/docs/stories`: `0061-services-to-actions-lang.story.md` = `0062-services-to-actions-lang.story.md`
- `laravel/Modules/Media/docs/bmad/stories`: `0021-quality-gates-phpstan-swarm.story.md` = `0023-quality-gates-phpstan-swarm.story.md`
- `laravel/Modules/Media/docs/bmad/stories`: `0031-cleanup-media.story.md` = `0032-cleanup-media.story.md`
- `laravel/Modules/Media/docs/stories`: `0035-continuation.story.md` = `0036-continuation-11.story.md`
- `laravel/Modules/Media/docs/stories`: `0035-continuation.story.md` = `0037-continuation.story.md`
- `laravel/Modules/Media/docs/stories`: `0039-media-docs-conflict-marker-cleanup.story.md` = `0041-media-docs-conflict-marker-cleanup.story.md`
- `laravel/Modules/Media/docs/stories`: `0043-media-phpstan-swarm-15-pest-uses-group.story.md` = `0044-media-phpstan-swarm-pest-uses-group.story.md`
- `laravel/Modules/Media/docs/stories`: `0045-media-quality-gate.story.md` = `0046-media-quality-gate-04.story.md`
- `laravel/Modules/Media/docs/stories`: `0045-media-quality-gate.story.md` = `0047-media-quality-gate.story.md`
- `laravel/Modules/Media/docs/stories`: `0051-services-to-actions-media.story.md` = `0052-services-to-actions-media.story.md`
- `laravel/Modules/UI/docs/bmad/stories`: `0028-ui-guest-header-ux.story.md` = `0030-ui-guest-header-ux-2.story.md`
- `laravel/Modules/UI/docs/stories`: `0030-continuation-2.story.md` = `0031-continuation.story.md`
- `laravel/Modules/User/docs/bmad/stories`: `0180-phpstan-l10-user-lang-fix.story.md` = `0181-phpstan-l10-user-lang-fix.story.md`
- `laravel/Modules/User/docs/stories`: `0206-scritture-dentro-accessor-nei-moduli-condivisi.story.md` = `0207-scritture-dentro-accessor-nei-moduli-condivisi.story.md`
- `laravel/Modules/User/docs/stories`: `0197-assert-isinstanceof-usercontract-audit.story.md` = `0208-assert-isinstanceof-usercontract-audit-21.story.md`
- `laravel/Modules/User/docs/stories`: `0200-cache-store-env-var-test-infra.story.md` = `0212-cache-store-env-var-test-infra-21.story.md`

Riferimenti ai vecchi nomi rimasti (nome presente in più cartelle, non risolvibile con certezza):

- `_bmad-output/github-seed/manifest.json`: `01.Notify-phpstan-fix.story.md`, `head-sixteen-layout-migration.story.md`, `user-profile-volt-instanceof-wrong-user-class.md`
- `bmad/v6/templates/sprint-status.template.yaml`: `story-001.md`
- `docs/stories/0001-all-modules-phpstan-zero-errors.story.md`: `phpstan-zero-errors-user.story.md`
- `docs/stories/0015-error-log-monitor.story.md`: `error-log-monitor.story.md`
- `docs/wiki/log.md`: `blocks-json-contract-and-share.story.md`
- `laravel/Modules/Cms/docs/merge-conflict-marker-cleanup.md`: `quality-gate-closure.story.md`
- `laravel/Modules/Cms/docs/stories/0024-head-sixteen-layout-migration.story.md`: `seo-head-component.story.md`
- `laravel/Modules/Geo/docs/stories/0002-geo-phpstan-fix.story.md`: `01.Notify-phpstan-fix.story.md`, `7.4.phpstan-canonical-schemas-static-call-fix.story.md`
- `laravel/Modules/Media/docs/digests/overflow-history.md`: `phpstan-conflict-markers-bootstrap.story.md`, `phpstan-modules-zero.story.md`
- `laravel/Modules/Notify/docs/stories/0043-notify-phpstan-fix.story.md`: `01.Geo-phpstan-fix.story.md`
- `laravel/Modules/Notify/docs/stories/0051-audit-qualita.story.md`: `continuation-11.story.md`
- `laravel/Modules/UI/docs/digests/overflow-history.md`: `docs-index-audit.story.md`
- `laravel/Modules/UI/docs/stories/0024-ui-root-md-file-limit-audit.story.md`: `docs-index-audit.story.md`
- `laravel/Modules/User/docs/digests/overflow-history.md`: `7.2.phpstan-test-harness-contracts.story.md`
- `laravel/Modules/User/docs/stories/0194-user-test-igiene-phpunit-testcase-e-svuotati.story.md`: `7.2.phpstan-test-harness-contracts.story.md`
- `laravel/Modules/User/docs/stories/0195-user-test-senza-refresh-database.story.md`: `7.2.phpstan-test-harness-contracts.story.md`
- `laravel/Modules/User/docs/stories/0198-auth-pages-i18n-en-de-es.story.md`: `map-controls-i18n-it-en-de-es.story.md`
- `laravel/Modules/Xot/docs/stories/0179-phpstan-cleanup-xot-app.story.md`: `phpstan-ignore-removal.story.md`
- `laravel/Modules/Xot/tests/Unit/Harness/GuardTest.php`: `story.md`
- `laravel/Themes/Sixteen/docs/bmad/stories/0003-registro-completo.md`: `docs-index-audit.story.md`
- `laravel/Themes/Zero/docs/stories/0006-docs-theme-zero-audit.story.md`: `docs-index-audit.story.md`
