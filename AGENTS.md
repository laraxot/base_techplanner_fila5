# AGENTS.md — On-Demand Stub

Regole, skill e memorie vivono solo in `docs/wiki/`. Caricamento on-demand via QMD.

## Read First

1. [Bootstrap compatto](bashscripts/ai/wiki/concepts/agents-harness-tooling.md#agent-bootstrap-compact)
2. [Trigger Map](bashscripts/ai/wiki/rules/00-TRIGGER_MAP.md) — una riga per task
3. `bashscripts/docs/second-brain-healthcheck.sh "<topic>"`
4. `bashscripts/docs/llm-wiki-qmd.sh search "<topic>" -n 5 --files`
5. Prompt harness: [bashscripts/tools/prompts/llm-wiki.txt](bashscripts/tools/prompts/llm-wiki.txt)

## Laravel app

- [laravel/AGENTS.md](laravel/AGENTS.md) — entrypoint codice PHP/Filament
- PHPStan L10, Pest, XotBase — dettagli in wiki, non qui

## Critical (always)

- **Harness** ([guida](laravel/Modules/Xot/docs/concepts/agent-harness-guide.md)): prima di toccare un modulo/tema leggi il suo `docs/adr/README.md` (perché) e `docs/contracts/README.md` (cosa promette); un'Action con effetti collaterali ha `@contract` nel docblock: leggilo prima di cambiarla, aggiornalo nello stesso commit. Prima di dire «fatto»: `cd laravel && composer harness:check` + test del pacchetto. Se `.harness/bin/guard` blocca, fai ciò che dice o fermati con `[ATTESA-UMANO]: <domanda>`
- Mai Controllers FO — Folio + Volt + Laraxot
- Mai estendere Filament diretto — XotBase / LangBase
- Mai `RefreshDatabase` — `.env.testing` SQLite
- Committa e pusha su `dev` da solo, senza aspettare la richiesta, quando un blocco di lavoro è verificato (test verdi). Mai segreti, `.env` o file locali/demo nel commit
- Commit degli agenti AI: ognuno cita la GitHub issue a cui appartiene (`Refs #<n>` o `Closes #<n>` nel messaggio); se non esiste, aprila prima di committare. Vale per gli agenti, non per i commit di Marco. Niente git hook nel progetto: i controlli automatici, se servono, vanno in GitHub Actions.
- Test solo nella cartella `tests/` del modulo (`laravel/Modules/<Modulo>/tests`): mai in `laravel/tests/`
- `public_html` è la document root (non si cancella). Asset solo via symlink relativi: `public_html/themes/<Tema>` → `../../laravel/Themes/<Tema>/public`, `public_html/assets/<modulo minuscolo>` → `../../laravel/Modules/<Modulo>/public`; link creati con `php artisan xot:module-link` / `xot:theme-link` (o da `deploy.sh`) e versionati con `git add -f`; `.gitignore` accanto con `<nome>/` (ignora le copie vere) e `<nome>`. `AssetAction` non copia: i file vanno in `Modules/<Modulo>/public`. Niente `npm run copy`. Dettagli: `laravel/Modules/Xot/docs/wiki/concepts/public-html-symlink-assets.md`
- Stesso task multi-agente → una BMAD story canonica nell'owner corretto (`docs/stories/`, `Modules/*/docs/stories/` o `Themes/*/docs/stories/`), nome `NNNN-slug.story.md` col prossimo numero libero della cartella (ADR Xot 0055) + lock + issue GitHub (`git remote -v`). `docs/chat/` è solo storico legacy.

## Condotta dell'agente (Karpathy, adattata)

Origine: `multica-ai/andrej-karpathy-skills`, 4 principi contro gli errori tipici degli LLM. Qui valgono così; se confliggono, prevale «Critical» sopra.

1. **Pensa prima di scrivere.** Dichiara le assunzioni; con più letture possibili nominale e scegli la più semplice. Se qualcosa non è chiaro, scegli il default reversibile e prosegui (ordine permanente: niente conferme). Ti fermi solo per ciò che non si disfa (dati, produzione, segreti, cancellazioni) con `[ATTESA-UMANO]: <domanda>`.
2. **Semplicità.** Il minimo che risolve: niente funzioni, config o astrazioni non richieste. Le astrazioni che impone l'architettura (Actions, XotBase, Folio/Volt, Data) non sono speculative: si usano.
3. **Modifiche chirurgiche.** Ogni riga cambiata risale alla richiesta; il codice morto altrui si segnala, non si toglie; mai cancellare file. Le pulizie (ridondanza, DRY, docs) sono blocchi dichiarati con la propria story, non righe infilate in un altro diff. Pint solo sui file propri: `--dirty` (regola Boost) riformatta i file degli altri agenti.
4. **Obiettivi verificabili.** Trasforma il compito in un controllo eseguibile (Pest, PHPStan a 0) e cicla finché passa; «fatto» solo con l'output. Bug: prima il test che lo riproduce.

Funziona se: diff piccoli, meno riscritture, domande solo dove il dato è irreversibile. Fonte unica, da leggere prima di scrivere codice: [karpathy-guidelines](bashscripts/ai/wiki/rules/karpathy-guidelines.md).

@laravel/CLAUDE.md
