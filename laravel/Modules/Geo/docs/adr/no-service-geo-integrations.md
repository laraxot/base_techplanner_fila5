---
title: "Stub — integrazioni Geo come Actions (superseded)"
type: decision
status: superseded
module: Geo
created: 2026-11-23
updated: 2026-12-26
superseded_by: ./0004-no-service-geo-integrations.md
qmd: "stub superseded ADR Geo no-service-geo-integrations → 0004-no-service-geo-integrations"
---

# Stub — integrazioni Geo come Actions (superseded)

STUB → [0004-no-service-geo-integrations.md](0004-no-service-geo-integrations.md)

## Contesto

Questo file era una copia senza numero della decisione registrata in `0004-no-service-geo-integrations.md`. Il canone dei moduli usa basename
`NNNN-slug.md` (`AdrFilenamesAreNumberedTest`) e un solo ADR vivo per decisione, come già fatto per
`Geo/docs/adr/geo-uses-proxy-for-osm.md`.

## Driver della decisione

- Un solo ADR vivo per la stessa decisione (DRY): le due copie divergevano nel tempo.
- I link storici al nome senza numero devono continuare a funzionare.

## Alternative scartate

- Tenere due ADR vivi sulla stessa decisione: doppia fonte di verità.
- Cancellare il file: rompe i link al nome senza numero (e i file non si cancellano).
- Rinominarlo con `git mv` al prossimo numero libero: duplicherebbe la stessa decisione sotto due numeri.

## Decisione

Questo file è **superseded**. Canonico: [0004-no-service-geo-integrations.md](0004-no-service-geo-integrations.md). Le righe che c'erano solo qui sono state riportate nel
canonico il 2026-12-26; il testo precedente resta nella storia Git di questo percorso.

## Conseguenze

- Pro: un solo ADR da aggiornare; il nome senza numero resta un puntatore.
- Contro: chi apre questo file deve seguire il link al canonico.

## Conferma

- `cd laravel && vendor/bin/pest Modules/Xot/tests/Unit/Docs/AdrFilenamesAreNumberedTest.php`: accetta questo file solo come
  stub (`status: superseded`).
