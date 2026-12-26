---
status: "accepted"
date: 2026-12-09
decision-makers: [Zero]
title: "ADR — Il tema Zero è solo presentazione guest"
type: decision
theme: Zero
qmd: "ADR Zero 0001 tema presentazione guest niente dominio ordine MADR"
related:
  - ./0002-theme-as-dress-no-php.md
---

# Il tema Zero è solo presentazione guest

## Context and Problem Statement

Zero è il tema pubblico (guest) servito ai tenant tramite `pub_theme`. Si era posta la domanda se il tema potesse contenere logica del dominio ordini. Il tema deve contenere solo presentazione o anche parti del dominio?

## Decision Drivers

* Il tema deve restare riusabile fra tenant e installazioni diverse (motivo dichiarato nella Decision Outcome).
* Altri driver non documentati al momento della decisione.

## Considered Options

* Solo presentazione guest; il dominio (ordini compresi) sta nei moduli
* Il tema include parti del dominio ordini

## Decision Outcome

Chosen option: "Solo presentazione guest; il dominio (ordini compresi) sta nei moduli", because il tema deve restare riusabile fra tenant e installazioni diverse.

### Consequences

* Good, because il tema si riusa senza portarsi dietro logica di dominio.
* Bad, because ogni dato o interazione che serve alle viste va esposto da un modulo.

### Confirmation

* `Themes/Zero/tests/Unit/ThemeBoundariesTest.php`, test `the theme ships no PHP classes` (`vendor/bin/pest Themes/Zero/tests` da
  `laravel/`): nessun file `.php` in `app/` o `src/` del tema, quindi nessuna classe di dominio nel tema. È la conferma
  dell'[ADR 0002](./0002-theme-as-dress-no-php.md), che sviluppa questa decisione.
* Solo revisione: che le Blade non contengano query, modelli o logica del dominio ordini non è coperto da un test.

## More Information

* La regola completa (niente classi PHP nel tema, dati e interazioni dai moduli) è in [ADR 0002](./0002-theme-as-dress-no-php.md), che sviluppa questa decisione.
* Convertito in MADR 4.0.0 il 2026-12-09 (Xot ADR 0049); prima conteneva solo il titolo e una riga.
