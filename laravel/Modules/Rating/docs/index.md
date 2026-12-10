---
title: "Rating Module"
type: note
tags: [rating, documentation, module]
created: 2026-05-13
updated: 2026-11-17
qmd: "rating modulo documentazione voti polimorfici utenti aggregazioni filament multilingua phpstan"
issues:
  - "https://github.com/laraxot/platform/issues/272"
discussions:
  - "https://github.com/laraxot/platform/discussions/273"
---

# Rating Module

Sistema di valutazione polimorfico per entità diverse, con filtraggio e aggregazioni.

## Funzionalità

- Rating numerici 1–5, commenti opzionali e modifica del voto esistente.
- Relazioni polimorfiche, autore del voto e prevenzione dei duplicati.
- Filtri, media, conteggi, distribuzione e trend.
- Interfaccia admin Filament, responsive UI e traduzioni IT/EN.
- Validazione del valore, autorizzazione, privacy/GDPR e indici su tipo/id/autore.

## Architettura

Il modulo usa `XotBaseModel` e `XotBaseResource`, `HasRating`/`HasRatingContract` sui modelli rateable e Actions per lettura e aggregazione. Le relazioni principali sono `Rating`, `RatingMorph` e il pivot polimorfico; le risorse Filament gestiscono rating, filtri e aggregazioni.

Per i dettagli PHPStan e i contratti consultare:

- [PHPStan fixes](phpstan-fixes.md)
- [Generic MorphToMany troubleshooting](wiki/troubleshooting/phpstan-generic-limitation-morphtomany.md)
- [Best practices](best-practices.md)
- [Architecture](architecture.md)
- [Contracts](contracts/README.md)
- [ADR](adr/README.md)

## Moduli correlati

- [User](../../User/docs/)
- [Activity](../../Activity/docs/)
- [Notify](../../Notify/docs/)
- [Xot](../../Xot/docs/)
- Product, quando presente nell'applicazione.

## Documentazione

- [README](README.md)
- [BMAD](bmad/index.md)
- [LLM Wiki](llm-wiki/index.md)
- [Roadmap](roadmap/README.md)
- [Wiki](wiki/index.md)
- [Redundancy audit](redundancy-audit.md)

## Regole architetturali

- **No Http Controllers:** usare Folio + Actions per gli endpoint HTTP e Filament per l'admin.
- Estendere le basi Xot, non Filament direttamente.
- Non aggiungere `@phpstan-ignore` per nascondere errori; verificare con PHPStan max.
- Test nel modulo e database di test dedicato; mai `RefreshDatabase`.

## Verifica rapida

```bash
php artisan module:enable Rating
php artisan migrate
```

### Query Aggregazioni
```php
// Media rating
$avgRating = Rating::where('rateable_type', Product::class)
    ->where('rateable_id', $productId)
    ->average('rating');

// Distribuzione voti (per histogram)
$distribution = Rating::where('rateable_type', Product::class)
    ->where('rateable_id', $productId)
    ->groupBy('rating')
    ->selectRaw('rating, count(*) as count')
    ->get();
```

## Best Practices

### Data Quality
- Validate rating value in range [1, 5]
- Check user authorization prima di allow rating
- Prevent duplicate rating da stesso user (update existing)
- Sanitize commenti (no spam, no profanity)

### Performance
- Index su `rateable_type`, `rateable_id`, `user_id`
- Cache media rating per entità
- Paginate rating lists (20 per pagina)
- Lazy load commenti dettagliati

### User Experience
- Star UI feedback (hover highlight)
- Validazione real-time
- Success message post-submit
- Loading state durante submit

### Privacy
- Mostrar nome autore opzionale
- Option per rating anonimo
- Respect user privacy settings
- GDPR compliance (cancellazione dati utente)

## Related Modules

- [User Module](../../User/docs/) - Autori rating
- [Product Module](../Product/docs/) - Prodotti (se exists)
- [Activity Module](../../Activity/docs/) - Activity logging
- [Notify Module](../../Notify/docs/) - Notifiche rating
- [Xot Module](../../Xot/docs/) - Base classes

## Troubleshooting

**Duplicate rating error**
- Verificare constraint unique su (user_id, rateable_type, rateable_id)
- Implementare find-or-create pattern per updates
- Check model method `hasRatedBy($user)`

**Cache not updating dopo nuovo rating**
- Invalidare cache in event listener
- Verificare cache key pattern
- Force clear: `php artisan cache:clear`

**Rating not visible nel frontend**
- Check visibility query scopes
- Verify eager loading relazioni
- Ensure policy autorizzazione consente read

## Documentation

Vedi anche:
- [README](README.md) - Panoramica
- [PRD](bmad/prd.md) - Product requirements
- [Architecture Rules](architecture-rules.md) - Regole architetturali
- [Best Practices](best-practices.md) - Pattern consolidati
- [PHPStan Fixes](phpstan-fixes.md) - Conformità statica

---

**Status**: Active Development  
**PHPStan Level**: Target Level 9  
**Translation**: IT/EN ✅  
**Last Updated**: 2026-05-13

## Mappa delle cartelle

Elenco generato dall'audit qualita' (issue #64): ogni cartella di `docs/` con il numero di file `.md`.
Le cartelle di import grezzo (`raw/`, `root-*-files/`), immagini e log sono escluse.

| Cartella | File .md |
|---|---|
| [`llm-wiki/`](llm-wiki/index.md) | 6 |
| [`roadmap/`](roadmap/README.md) | 7 |
| [`wiki/`](wiki/index.md) | 24 |

## Contenuto fuso da `index.md`

# Documentation Index

Modulo: Rating

## File disponibili

<!-- auto-generato: elencare i file .md presenti -->

## ⚠️ Architectural Rules

- **[No Http Controllers — Folio + Actions + Filament](../../../../docs/wiki/rules/no-controllers-rule.md)** — Absolute rule: Rating module must NOT use Http\Controllers. Rating HTTP endpoints use Folio + Actions. Admin uses Filament.
