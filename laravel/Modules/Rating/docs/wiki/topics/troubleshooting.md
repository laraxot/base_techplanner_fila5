---
title: "Topic troubleshooting"
type: digest
status: active
qmd: "digest ceiling 100 troubleshooting"
---

# Topic troubleshooting

Sintesi automatica di 3 documenti (chiave `troubleshooting`).

## Troubleshooting – Rating

_Fonte: `bmad/TROUBLESHOOTING.md`_

# Troubleshooting – Rating

**Last updated:** 2026-07-28

---

## Error Categories

### 1. Calculation Errors

#### Error Pattern: "Invalid rating value: expected numeric, got string"

**Cause:**
- Rating value not cast to numeric in model
- Form submission with non-numeric string
- Migration missing column type definition

**Solution:**

```php
// Step 1: Verify model casts
class Rating extends BaseRating
{
    protected $casts = [
        'value' => 'float',  // Ensure numeric cast
        'title' => 'string',
    ];
}

## Troubleshooting – Rating

_Fonte: `bmad/troubleshooting.md`_

See canonical documentation: ../../../Themes/docs/shared-components/.gitkeep-Modules

---

<!-- Merged from TROUBLESHOOTING.md, which collided with this file on case-insensitive filesystems. -->

---
title: "Troubleshooting – Rating"
type: guide
tags: [troubleshooting, debugging, rating]
created: 2026-07-28
updated: 2026-07-28
qmd: "rating troubleshooting"
related:
  - "./PATTERNS.md"
  - "./architecture.md"
  - "./wiki/troubleshooting/"
---

# Troubleshooting – Rating

**Last updated:** 2026-07-28

---

## Error Categories

### 1. Calculation Errors

## Troubleshooting – Rating

_Fonte: `troubleshooting.md`_

See canonical documentation: ../../../Themes/docs/shared-components/.gitkeep-Modules

---

<!-- Merged from TROUBLESHOOTING.md, which collided with this file on case-insensitive filesystems. -->

---
title: "Troubleshooting – Rating"
type: guide
tags: [troubleshooting, debugging, rating]
created: 2026-07-28
updated: 2026-07-28
qmd: "rating troubleshooting"
related:
  - "./PATTERNS.md"
  - "./architecture.md"
  - "./wiki/troubleshooting/"
---

# Troubleshooting – Rating

**Last updated:** 2026-07-28

---

## Error Categories

### 1. Calculation Errors
