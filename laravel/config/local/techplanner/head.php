<?php

declare(strict_types=1);

/*
 * <head> di sottana.com (Cms ResolveRobotsPolicyAction / ComposeDocumentTitleAction).
 *
 * noindex_slugs: copie di pagine che rispondono anche con un altro slug. Il redirect 301 degli alias
 * (Seo SeoConfigData::pathAliases + RedirectToCanonicalPath) è spento in SeoServiceProvider dal 2026-12-10:
 * finché resta spento queste copie non devono entrare nell'indice in concorrenza con la pagina vera.
 * about → chi-siamo, faqs → faq, contatti → contacts, cookie → cookies. Issue #63.
 */
return [
    'noindex_slugs' => ['about', 'faqs', 'contatti', 'cookie'],
];
