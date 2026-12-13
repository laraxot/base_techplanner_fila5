---
title: "Issue #167 — Runbook uptime e richiesta formale al fornitore"
issue: https://github.com/laraxot/module_quaeris_fila5/issues/167
status: external-blocked
owner: Xot
related_story: docs/stories/0196-issue-167-health-history-and-uptime-evidence.story.md
---

# Issue #167 — Runbook uptime e richiesta formale al fornitore

REQ-29: disponibilità ≥ 99,5% annua escluse le manutenzioni programmate comunicate
(43,8 ore di fermo tollerate/anno). La parte infrastrutturale non si implementa dal repo:
si ottiene per iscritto. Serve un osservatore fuori dal server che conservi la misura per
almeno 13 mesi e un metodo di calcolo dichiarato accanto al dato.

## Stato verificato

- Check registrati all'avvio (`XotServiceProvider` + `GetHealthChecksAction`), non più solo
  dal pulsante del pannello.
- Scheduling in `laravel/routes/console.php:36-37`: `health:check` ogni 5 minuti, heartbeat
  ogni minuto.
- Endpoint per monitor esterno: `GET /health` (esito dei check salvati), accanto a `/up`.
- Storico: `config/health.php:22` conserva 400 giorni di default (oltre i 13 mesi richiesti);
  test esistente `HealthChecksScheduleTest` congela il minimo di 395 giorni.
- Residui: `HEALTH_ALERT_EMAIL` default `ops@example.com` (`config/health.php:70`) e nessun
  monitor di uptime esterno configurato (la parola `uptime` non compare nei config).

## Metodo di calcolo della disponibilità dichiarata (proposta)

- **Sorgente**: monitor esterno che interroga `GET /health` (tocca il DB) a intervalli
  regolari; lo storico interno (400 giorni) è evidenza di supporto, non la misura dichiarata.
- **Formula**: (minuti totali del periodo − minuti di indisponibilità − minuti di manutenzione
  programmata comunicata) / (minuti totali − minuti di manutenzione) × 100.
- **Finestre escluse**: solo manutenzioni programmate preventivamente comunicate, con ticket
  e finestra dichiarati prima dell'intervento.
- **Arrotondamento**: due decimali; soglia di conformità 99,50%.
- Il metodo va scritto accanto al dato in ogni report mensile.

## Template di richiesta formale al fornitore di hosting

> Oggetto: evidenza di disponibilità piattaforma — requisito di gara 99,5% annuo
>
> In riferimento al capitolato (REQ-29: disponibilità non inferiore al 99,5% su base annua,
> escluse le finestre di manutenzione programmata preventivamente comunicate), chiediamo:
> 1. disponibilità garantita su base annua e obiettivo contrattuale;
> 2. finestre e criteri di esclusione per la manutenzione programmata;
> 3. penali o rimedi in caso di mancato raggiungimento;
> 4. metodo di misura adottato (sorgente, intervallo di campionamento, arrotondamenti);
> 5. disponibilità a fornire report mensile/annuale della misura.
> La risposta sarà allegata all'offerta tecnica.

## Condizione di completamento (blocco esterno)

Monitor esterno attivo su `/health` con storico ≥ 13 mesi e report mensile + SLA scritto del
fornitore allegato all'offerta + `HEALTH_ALERT_EMAIL` reale in produzione + metodo pubblicato.
Fino ad allora l'issue resta aperta come external-blocked; nessun codice aggiuntivo nel repo.
