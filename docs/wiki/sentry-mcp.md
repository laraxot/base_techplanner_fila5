# Sentry + MCP Techplanner — ADR e runbook fix immediato

Decisione Marco 2026-12-30: collegare Sentry, configurare MCP per correggere
l'errore appena appare senza aspettare, per Rat-Man e tutti gli altri coding
agent. Nessuna conferma per git add/commit/pull/merge/rebase/push ordinati.

## Configurazione

- Progetto `techplanner-laravel`, org `quaeris` (EU), solo Error Monitoring.
- SDK `sentry/sentry-laravel:^4.32` dichiarato in `Modules/Xot/composer.json`
  (root composer magro: ogni brick dichiara le proprie dipendenze).
- DSN solo in env server/zorin (`SENTRY_LARAVEL_DSN`), mai repo/chat.
  `SENTRY_RELEASE` = SHA deploy, `SENTRY_ENVIRONMENT` = ambiente.
- Privacy strict in `laravel/config/sentry.php`: `send_default_pii=false`,
  traces/profiles 0, `max_request_body_size='never'`, breadcrumb
  logs/SQL/bindings/http/cache/notifications off, `before_send` rimuove
  query string, header, cookie, body, env e utente.
- Bootstrap: `Integration::handles` guardato da `class_exists`, così il codice
  non si rompe prima che `composer update` installi l'SDK sul server.

## MCP per tutti gli agenti

- `.mcp.json` portabile (nessun segreto, nessun path assoluto) con server
  `sentry` remoto OAuth scopato:
  `https://mcp.sentry.dev/mcp/quaeris/techplanner-laravel`
- Ogni agente si autentica col proprio OAuth al primo connect; consenso solo
  Inspect/read (niente write/admin). Verifica con query read-only sulle issue
  del progetto prima di dichiararlo attivo: built/configured/authorized/
  answering sono stati diversi.
- Claude Code: `claude mcp add --transport http sentry <url>` poi `/mcp`.
  Codex: `codex mcp add sentry --url <url>`. Altri agenti: remote MCP dove
  supportato, altrimenti questo runbook come prompt.

## Watcher e fix immediato

1. Trigger: webhook Sentry (issue created/regression) con firma HMAC
   verificata, ack immediato e lavoro in coda; fallback polling API EU ogni
   15 minuti con token read-only solo in secret manager.
2. Dedupe per project+issue+fingerprint, una lane per issue, lease con
   scadenza, stop su GitHub 429, storm mode sopra 20 issue/10 min.
3. Pipeline: triage MCP Inspect → riproduci con test → fix causa radice e
   casi simili → Pest/PHPStan/Pint verdi → snapshot su `dev`,
   pull --rebase/merge/push senza force, mai sweep WIP → verifica assenza
   regressione sulla nuova release prima di resolve.
4. Auto-fix solo allowlist (causa localizzata, test rosso→verde, pochi file;
   mai migration/auth/tenant/privacy/pagamenti/dipendenze senza revisione).
   Mai auto-merge/deploy senza gate verdi.
5. Ogni interazione issue: percentuale Sviluppo/Verificato separate e firma.

## Attivazione server (checklist)

- [ ] Progetto Sentry creato, DSN in env server, alert nuova issue/regressione
- [ ] `composer update sentry/sentry-laravel` + lock committato
- [ ] `php artisan sentry:test`, evento visibile, poi resolve
- [ ] Errori aperti letti via MCP, fix causa radice, smoke front/back
- [ ] OAuth MCP approvato da Marco per Rat-Man e agenti (Inspect only)
