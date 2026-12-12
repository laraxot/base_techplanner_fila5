<?php

declare(strict_types=1);

/*
 * Impostazioni Seo di sottana.com (Modules/Seo SeoConfigData, letto dal file e non da config()).
 * indexnow_key: chiave pubblica IndexNow (Bing, Yandex, Seznam, Naver), servita in /{chiave}.txt.
 * Non è un segreto: il protocollo la pubblica. ADR Seo 0002, issue #63.
 * path_aliases: assente = default del modulo (about, contatti, cookie, faqs, home).
 */
return [
    'indexnow_key' => '1d657594e742e95a05515b6e1bdadc74',
];
