---
title: "Tocco natalizio su sottana.com: avviso delle feste che sparisce da solo"
type: story
theme: Two
status: done
updated: 2026-12-14
issue: 63
tags: [natale, feste, chiusura, home, contatti, blocco]
---

# Tocco natalizio su sottana.com: avviso delle feste che sparisce da solo

## Scopo

Dare al sito un tocco di Natale coerente con le email delle feste (story [0015](0015-mail-layouts-natale-2026.story.md)):
stessa mascotte, stesse date di chiusura, e un'informazione utile per chi deve contattare lo studio.

## Decisione

- Blocco `pub_theme::components.blocks.seasonal.notice`: elefante con il cappello da Babbo Natale (SVG animato con la neve,
  che si ferma con `prefers-reduced-motion`), auguri, date di chiusura, «Aggiungi la chiusura al calendario» (`.ics` già
  pubblicato) e «Scrivici». Visibile solo fra `visible_from` 2026-12-01 e `visible_until` 2027-01-07 (ora italiana): dall'8
  gennaio sparisce senza interventi.
- Su home (dopo l'hero), contatti e contacts, IT ed EN, nelle due copie del contenuto.
- Stile in CSS locale: il CSS compilato del tema non contiene colori arbitrari né varianti responsive che nessun altro blocco
  usa (prima prova: pulsante dorato invisibile e immagine enorme su desktop, corretti).
- Niente barra fissa sopra l'header: l'header è fisso e il layout ha il padding calcolato su di lui.

## Accettazione

- [x] Visto dal vivo su mobile e desktop (IT/EN).
- [x] Test `Modules/TechPlanner/tests/Feature/SeasonalNoticeTest.php`: visibile il primo e l'ultimo giorno, assente il giorno
  prima e il giorno della riapertura; date del testo = date del file `.ics`.
- [ ] Per il Natale 2027: aggiornare date, testo e `.ics`, oppure togliere i blocchi (restano invisibili comunque).

## Verifica

`APP_CONFIG_CACHE=<config senza cache> php artisan test Modules/TechPlanner/tests` (185 verdi).

## Correzione date (14/12/2026, #430)

Marco ha confermato le date: **in ferie da giovedì 24 dicembre 2026 a mercoledì 6 gennaio 2027 compresi, rientro giovedì 7 gennaio 2027**.
L'ipotesi precedente («chiuso fino al 7, riapre venerdì 8») è stata corretta ovunque: layout `natale-2026-1..7` (rigenerati da
`gen_layouts.py`), cartello della scena `elephant-santa-chiusura`, `chiusura-feste-2026.ics` (DTEND 20270107, SEQUENCE 1),
avviso e neve del sito (`visible_until` 2027-01-06, IT ed EN, tenant e copia nel modulo TechPlanner) e relativi test.
