---
title: 'Quota milestone, issue e discussion su module_techplanner_fila5'
type: chore
ticket: ''
created: '2026-12-02'
status: built
baseline_revision: '3867c8f'
route: oneshot
route_source: auto
risk: medium
review: quick
review_source: pinned
lenses_ran: [quick]
review_loop_iteration: 0
context: []
---

<frozen-after-approval reason="human-owned intent — do not modify unless human renegotiates">

## Intent

**Problem:** `laraxot/module_techplanner_fila5` deve avere almeno 10 milestone, ognuna con almeno 10 issue e 10 discussion. Il 2026-12-02 altri processi stavano gia' creando milestone, issue e poi discussion; la funzione Discussions era spenta.

**Approach:** Non duplicare il lavoro altrui: attivare Discussions, chiudere in modo reversibile le copie identiche di issue, verificare i conteggi via GraphQL e, mentre gli altri pubblicano, coprire un punto reale del backlog (issue #24, casi limite di partita IVA e codice fiscale). Segnale di successo: ogni milestone ha >= 10 issue e >= 10 discussion collegate; i test delle due regole passano.

</frozen-after-approval>

## Implementation Notes

- Nome file diverso da `plan-github-milestones-issues-discussions.md`: quello e' stato riscritto da un'altra sessione, che lavora sul repo `base_techplanner_fila5` (non toccato qui).
- Istruzione utente 2026-12-02: "non devi mai fermarti, c'e' molto da fare fa altro". Scelte aperte risolte col default reversibile.
- Il workflow `TechPlanner roadmap coverage` e la sessione Claude cloud non sono stati fermati ne' modificati; il workflow non e' stato rilanciato perche' l'elenco REST in ritardo (181 issue contro 230) causa doppioni.
- Chiuse come `not_planned`, etichetta `duplicate`, milestone rimossa: 45 issue con titolo e corpo identici, senza commenti, create dal workflow. Elenco in `dedupe-applied.txt` nello scratchpad; si riaprono singolarmente.
- Create 4 discussion sulla milestone #3 prima di scoprire la coda dell'altra sessione (numeri 271, 274, 277, 280); script fermato, discussion poi chiuse come `DUPLICATE`.
- Serie di milestone sovrapposte lasciate: unirle e' una decisione del titolare.
- `tests/Feature/ClientDataQualityTest.php` (modulo TechPlanner): 45 test passati, PHPStan senza errori sul file e sul modulo. Pint ha rimosso un import inutilizzato.
- Rilevato, non modificato: `00000000000` e' accettato come partita IVA.
- La suite del modulo ha mostrato una pagina inesistente che rispondeva 500: l'include in `Themes/Two/resources/views/errors/404.blade.php` ora passa `stylesheet`. Suite dopo la correzione: 157 passati, 1 saltato.
- Gate: `composer harness:check` 43 passati. PHPMD su `app/Rules`: 2 avvisi su `$attribute` (firma di `ValidationRule`). PHPInsights su `app/Rules`: complessita' sotto soglia, codice non modificato. L'issue #24 resta aperta.
- Il gate delle story MADR (`BmadStoriesAreMadrFormatTest`) e' rosso per story preesistenti; la story nuova non compare tra gli errori.
- Story: `laravel/Modules/TechPlanner/docs/bmad/stories/0002-github-roadmap-quota-and-edge-case-tests.story.md`.
- Nessun commit ne' push: si fanno su richiesta dell'utente.

## Review Triage Log

- Quota discussion non raggiunta alle 16:22 -- `false` alla verifica finale: pubblicazione conclusa con successo (200 create), 20 milestone con >= 10 issue e >= 10 discussion.
- Due casi negativi con anche il carattere di controllo errato -- `medium`, patch: ricalcolati (`...562A`, `...562R`).
- Caso "non stringa" debole -- `medium`, patch: entrambe le regole, valore `99999999990`.
- `00000000000` accettato -- `medium`, defer.
- Gate di issue #24 e di `AGENTS.md` non registrati -- `medium`, patch per harness, suite e PHPStan; PHPMD e PHPInsights non verdi, defer.
- Story BMad assente -- `medium`, patch: story 0002.
- `quota.py tracks()` duplica la coda altrui -- `low`, respinto: script usa e getta nello scratchpad, non si rilancia; le 4 discussion sono chiuse.
- `wait_for_workflows()`/`extras()` possono eccedere -- `low`, respinto: `extras` non e' mai stato eseguito.
- Docstring falsa: il workflow ricrea comunque -- `medium`, defer: la correzione tocca un workflow altrui, decide il titolare.
- Buchi nel controllo di concorrenza di `quota.py` -- `low`, respinto: script non si rilancia.
- Conteggio `created` impreciso -- `low`, respinto: stessa ragione.
- `IndexError` senza argomenti -- `low`, respinto: stessa ragione.

## Verification

**Commands:**
- `cd laravel && ./vendor/bin/pest Modules/TechPlanner/tests/Feature/ClientDataQualityTest.php` -- expected: tutti passati.

**Manual checks (if no CLI):**
- Conteggio GraphQL per milestone: issue >= 10, discussion che contengono l'URL della milestone >= 10, nessun titolo di discussion ripetuto.
