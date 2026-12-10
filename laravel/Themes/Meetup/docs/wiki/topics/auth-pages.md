---
title: "Topic auth-pages"
type: digest
status: active
qmd: "digest ceiling 100 auth-pages"
---

# Topic auth-pages

Sintesi automatica di 3 documenti (chiave `auth-pages`).

## Auth Pages - UI/UX Guidelines

_Fonte: `auth-pages-design.md`_

# Auth Pages - UI/UX Guidelines

## Overview

This document describes the design patterns and best practices for authentication pages (login, register, password reset) in the Meetup theme.

## URL Structure

All auth pages must be under `/auth/` prefix:

- Login: `/it/auth/login` or `/en/auth/login`
- Register: `/it/auth/register` or `/en/auth/register`
- Password Reset: `/it/auth/password/reset` or `/en/auth/password/reset`

## UI/UX Best Practices

### Visual Design

1. **Split Layout**: Image/branding on one side, form on the other
2. **Clear Typography**: Large headings, readable body text
3. **Brand Colors**: Use theme red (#EF4444) for primary actions
4. **Whitespace**: Generous padding and margins
5. **Input Design**: Floating labels, clear focus states
6. **Error States**: Red borders, helpful error messages
7. **Loading States**: Spinners or loading text on submit

### Animations

1. **Page Load**: Fade-in for form container
2. **Input Focus**: Smooth border color transition

## SEO Guidelines for Auth Pages

_Fonte: `auth-pages-seo.md`_

# SEO Guidelines for Auth Pages

## Meta Tags

Every auth page must have unique meta tags:

```blade
<x-layouts.app>
    <x-slot name="title">
        {{ __('gdpr::register.title') }} - LaravelPizza
    </x-slot>

    <x-slot name="description">
        {{ __('gdpr::register.subtitle') }}
    </x-slot>
</x-layouts.app>
```

## Requirements

### Title
- Unique per page
- Include brand name
- Max 60 characters

### Description
- Unique per page
- Include primary keyword
- Max 160 characters

## Auth Pages UI/UX Guidelines

_Fonte: `auth-pages-uiux.md`_

# Auth Pages UI/UX Guidelines

## Overview

This document defines the design standards for authentication pages (login, register, password reset).

## Layout Principles

### Mobile-First
- Form always full-width on mobile/tablet
- Side-by-side layout only on desktop (>1024px)
- Touch targets minimum 44×44px

### Responsive Breakpoints
```css
/* Mobile: 0-639px */
.sm: /* 640px+ */
.md: /* 768px+ */
.lg: /* 1024px+ */
.xl: /* 1280px+ */
```

## Color Palette

| Purpose | Color | Usage |
|---------|-------|-------|
| Primary | red-500/red-600 | CTAs, accents |
| Background | slate-900/slate-800 | Dark mode |
| Surface | slate-800/white | Cards, forms |
| Text | white/slate-300 | Content |
