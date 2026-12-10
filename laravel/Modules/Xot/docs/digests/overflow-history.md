---
title: "Overflow history (ceiling 100)"
type: digest
status: active
qmd: "digest ceiling 100 overflow-history"
---

# Overflow history (ceiling 100)

Overflow force-cap: 3 file oltre target 100.

### `architecture/readme.md` — Architettura Xot

# Architettura Xot

## Classi Base

### XotBaseModel

Modello base per tutti i moduli.

```php
namespace Modules\Xot\Models;

abstract class XotBaseModel extends Model
{
    use Updater;
    
    protected function casts(): array
    {
        return [
            'created_at' => 'datetime',
            'updated_at' => 'datetime',

### `bmad/index.md` — Xot Module — Documentation Index


# Xot Module — Documentation Index

## Scopo

Xot fornisce fondazioni Laraxot, classi base, contratti e regole condivise.

## Architettura e regole

- [purpose.md](purpose.md) — responsabilità del modulo
- [architecture.md](architecture.md) — architettura tecnica
- [wiki/rules/](../wiki/rules/) — regole e convenzioni
- [wiki/patterns/](../wiki/patterns/) — pattern riusabili, quando presenti

## BMAD e conoscenza

- [stories/](stories/) — story BMAD del modulo
- [brainstorming.md](brainstorming.md) — esplorazione opportunità
- [wiki/](../wiki/) — knowledge base
- [raw/](../raw/) — note grezze, se presenti

### `wiki/readme.md` — LLM Wiki (module)

# LLM Wiki (module)

Questa cartella contiene la wiki curata del modulo **Xot** per uso LLM.

Usa `docs/` come sorgente raw e `docs/wiki/` come livello compilato/sintetico.

## Cosa mettere qui

- sintesi riusabili
- convenzioni e guardrail del modulo
- pagine indice e log cronologico

## Struttura consigliata

- `docs/raw/` sorgenti originali (se presenti)
- `docs/wiki/` pagine compilate per LLM
- `docs/wiki/index.md` indice
- `docs/wiki/log.md` log append-only

QMD: [https://github.com/tobi/qmd](https://github.com/tobi/qmd)
