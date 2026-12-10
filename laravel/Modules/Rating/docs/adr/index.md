---
title: "INDEX ADR — Rating"
type: index
owner: Rating
updated: 2026-11-25
qmd: "Rating ADR INDEX stato decisioni"
---

# INDEX ADR — Rating

| ADR | Stato | Sintesi |
|---|---|---|
| [0001](0001-model-contracts-live-in-models-contracts.md) | accepted | I contratti dei model stanno in `Models/Contracts` |
| [0002](0002-rating-morph-options-and-votes-same-pivot.md) | accepted | Opzioni e voti nella stessa pivot `rating_morph`, distinti da `user_id` nullo |
| [0003](0003-rating-host-export-includes-everything-compila-shows.md) | accepted | L'export di una lista di schede valutate contiene tutto quello che mostra /compila (catalogo unico `RatingData`, guardia automatica) |
| [0004](0004-xls-one-sheet-per-worker-type.md) | accepted | Lista mista: target = un foglio Excel per `type` (anno×type); stopgap foglio unico + colonna type |
| [0006-rating-morph-model-type-dual-form-permanent](0006-rating-morph-model-type-dual-form-permanent.md) | accepted | `model_type` alias+FQCN permanente: mai normalizzare, leggere via `ratings_by_id` |
| [0007-form-extra-attributes-si-uniscono](0007-form-extra-attributes-si-uniscono.md) | accepted | Il form unisce `extra_attributes` a quelli salvati: modificare il testo non cancella peso/kind/conversione |

Voci storiche senza file (non ancora scritte come ADR numerati): `rating-is-polymorphic`
(accepted), `rating-is-domain-feedback` (proposed).

Formato e regole: [README](README.md).
