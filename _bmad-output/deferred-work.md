- source_plan: `_bmad-output/plan-module-techplanner-github-quota.md`
  summary: `ItalianVatNumberRule::isValid()` accetta `00000000000` come partita IVA (e `ItalianFiscalCodeRule` lo accetta per la stessa via).
  evidence: la somma di Luhn di dieci zeri da' cifra di controllo 0; rifiutarlo cambia il comportamento su dati gia' salvati o importati (eventuali segnaposto a zeri non sarebbero piu' salvabili), quindi serve la decisione del titolare.

- source_plan: `_bmad-output/plan-module-techplanner-github-quota.md`
  summary: PHPMD e PHPInsights non sono verdi su `Modules/TechPlanner/app/Rules`, quindi l'issue #24 resta aperta.
  evidence: PHPMD segnala `UnusedFormalParameter` su `$attribute` (imposto dalla firma di `ValidationRule`); PHPInsights da' complessita' sotto soglia su codice non modificato.

- source_plan: `_bmad-output/plan-module-techplanner-github-quota.md`
  summary: il workflow `TechPlanner roadmap coverage` va disattivato o allineato ai titoli delle discussion pubblicate dalla coda.
  evidence: parte con `workflow_dispatch` o con push su `dev` di `bashscripts/github-ops/` o del suo file; cerca chiavi `[TP-...]` assenti nei titoli della coda e ora Discussions e' attiva.
