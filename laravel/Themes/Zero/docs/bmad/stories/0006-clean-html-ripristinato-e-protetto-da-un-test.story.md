---
title: "clean.html ripristinato da master e protetto da un test"
status: done
date: 2026-12-10
module: Themes/Zero
issues:
  - laraxot/base_quaeris_fila5#315
related:
  - ../../README.md
qmd: "clean.html mail layout tema Zero inviti automatici html_layout_path SpatieEmail getMailHtmlLayoutPath cancellato dev master ripristino MailLayoutsTest"
---

# clean.html ripristinato da master e protetto da un test

## Context and Problem Statement

`resources/mail-layouts/clean.html` e' il layout HTML usato dagli inviti automatici: in produzione lo sfondo `#f8fafc`
dell'invito SMAT e' il suo (verificato il 01/12). C'e' su `origin/master` della root, invariato dal 22/09, ma manca su
`dev`. Nel tema e' stato cancellato dai commit di sincronizzazione `.` `cb22710c` (04/11) e `1d3e0071` (13/11) e dal
merge `31e52486` (04/11); nella root da `1d46494e10` (03/11, pull dei moduli). In `cb22710c` i soli file cancellati fuori
da `docs/` erano questo e `resources/js/pages/auth-login.js`: sembra l'effetto di una copia di lavoro senza il file, ma
non e' dimostrabile.

Senza il file, un modello e-mail con `html_layout_path = clean.html` non trova il layout:
`XotData::getMailHtmlLayoutPath()` lo cerca nel tema e poi in Notify, dove non c'e', e `SpatieEmail` fallisce con
`Safe\file_get_contents`. L'invito non parte. Un merge da `dev` a `master` porterebbe la cancellazione in produzione.
Come si ripristina il file e si evita che la prossima sincronizzazione lo cancelli di nuovo senza che nessuno se ne accorga?

## Decision Drivers

- In produzione il layout deve restare identico: niente modifiche al contenuto.
- La perdita deve emergere da un test, non dagli inviti che non partono.
- Il test non deve dipendere dal database ne' dall'app, come `ThemeBoundariesTest`.

## Considered Options

- Ripristinare il file da `origin/master` e aggiungere un test sui layout del tema.
- Ripristinare solo il file.
- Spostare il layout in Notify, dove `getMailHtmlLayoutPath()` lo troverebbe come ripiego.

## Decision Outcome

Chosen option: "ripristinare il file da `origin/master` e aggiungere un test", because il file torna identico a quello in
produzione e il test rende visibile una nuova cancellazione. Spostarlo in Notify cambierebbe la posizione di un file in
uso senza bisogno, e Notify ha gia' una storia azzerata piu' volte.

- `resources/mail-layouts/clean.html` ripristinato con `git show origin/master:...`: blob `d72c4de5`, lo stesso che il
  tema aveva prima della cancellazione.
- `tests/Unit/MailLayoutsTest.php`: per `base.html`, `christmas-professional.html` e `clean.html` controlla che il file
  esista e che contenga esattamente un `{{{ body }}}`, il punto in cui il pacchetto delle e-mail inserisce il testo del
  modello.
- `docs/README.md`: `clean.html` nell'elenco dei layout; il link a `bmad/mail-layouts.md`, cancellata il 01/12
  (`9b6d52b5`), sostituito con questa story.

### Consequences

- Good, because gli inviti con `clean.html` funzionano anche su `dev`, e un merge verso `master` non toglie piu' il file.
- Good, because una nuova cancellazione fa fallire `MailLayoutsTest` invece di bloccare gli inviti in silenzio.
- Bad, because il test elenca i layout a mano: un layout nuovo usato dai modelli va aggiunto al dataset.
- Neutral, because il `<title>` di `clean.html` contiene `{{ $subject }}` invece di `{{ subject }}` come gli altri due
  layout: c'era gia' in produzione e riguarda solo il titolo, non il corpo dell'e-mail. Il file resta com'e'.

### Confirmation

- `git hash-object resources/mail-layouts/clean.html` = `d72c4de5b139d6c78d60a2f43a44c49222744d2f`, uguale a
  `origin/master`.
- Pest `MailLayoutsTest`: 6/6 con il file. Con `clean.html` spostato via per prova: 2 falliti, gli altri 4 verdi; il file
  e' stato rimesso e l'hash ricontrollato.
- Pint, PHPStan, PHPMD e PHPInsights sul test: nessun avviso.
