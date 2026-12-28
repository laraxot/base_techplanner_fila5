# Prototipo minimo docs/manuals — Techplanner (lane B)

Ogni modulo/tema: `docs/manuals/` con **core obbligatorio 4 file** +
**1 file per ruolo provato**. Niente inventato.

## File minimi

| File | Obbligo | Contenuto minimo |
|---|---|---|
| `docs/manuals/README.md` | sempre | responsabilita'/confine, tabella pagine, ruoli provati vs ASSENTE/DA VERIFICARE, cap docs n/100 e n/10, screenshot fatti/attesi con denominatore |
| `docs/manuals/manuale-guest.md` | sempre | guest **non loggato**: compiti provati o ASSENTE motivata (cercato/dove/esito) + negativi senza login |
| `docs/manuals/manuale-<ruolo>.md` | solo ruoli **provati** | seeder/policy/route citati nel README; utente/admin/superadmin **non** automatici: senza prova nessun file, riga ASSENTE nel README |
| `docs/manuals/checklist-screenshot.md` | sempre | denominatore unita', ID, ruolo, route reale, viewport, PASS; prototipo/mockup non contano |
| `docs/manuals/screenshots/README.md` | sempre (manifest) | file/route/ruolo/viewport/tema/commit/seed/sha256; vuoto dichiarato se 0 reali |

Template in `prototipo/docs/manuals/` (il file ruolo e' template da
rinominare solo a ruolo provato, altrimenti cancellare dalla patch).
Legacy 6 pagine (README+utente+admin+superadmin+checklist+manifest,
come landate Blog/Comment/DbForge 2026-12-27): si **aggiunge** la pagina
guest (+1 `.md`) e si auditano i ruoli esistenti contro le prove;
mai sovrascrivere manuals piu' ricchi, fusione non affiancamento.

## Cap e semantica AI

- `docs/` per modulo/tema: **max 100 `.md` ricorsivi, max 10
  sottocartelle dirette**; guard prima dello snapshot, conteggio
  registrato nel README manuals. Oltre cap: consolidamento lossless
  BMAD/second brain in `docs/wiki/` (merge verbatim con provenienza+
  sha256, link riscritti), mai perdere conoscenza, mai landare oltre.
- Nomi semantici kebab-case, **senza date/timestamp** nel filename
  (la data vive nel contenuto/manifest); una pagina = un compito/
  concetto; H1 unico; scopo/pubblico/evidenze/stato in testa:
  leggibile da umano e da AI senza contesto esterno.
- Link relativi verificati 0 rotti; rimandi al brick proprietario
  invece di duplicare (canali in Notify, documenti in Media, ecc.).
- Commenti lunghi nel codice: **vietati inline**. Docblock corto +
  `@see docs/wiki/<pagina-semantica>.md` (o `docs/manuals/...` per
  comportamento utente); la pagina `.md` e' la fonte canonica.
  Esempio: `/** @see docs/wiki/scadenze-promemoria.md */`.
- Enum/label: mai hardcoded nei manuali come verita': citare la chiave
  di traduzione del prototipo Laraxot o l'etichetta UI provata da
  screenshot; se non provata, [DA VERIFICARE].

## Screenshot reali

Solo app reale seed running, controllo visivo 100%, alt+didascalia,
manifest con sha256. Denominatore sempre: unita' e aggregato
(27 unita' = 173 attesi, ADR-014). Cattura reale ma superficie vuota/
non conforme = evidenza dichiarata, **non PASS** (vedi 6 guest Two).
