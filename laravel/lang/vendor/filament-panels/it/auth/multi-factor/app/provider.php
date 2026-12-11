<?php

declare(strict_types=1);

/*
 * Override versionato di `filament-panels` (it): solo le chiavi cambiate, il resto viene dal pacchetto.
 * Con la verifica in due passaggi facoltativa «Disabilitato» fa pensare a un'impostazione spenta dal sito: e' lo stato
 * di chi non l'ha ancora attivata. La cartella `lang/vendor` e' ignorata da git: questo file si aggiunge con `git add -f`.
 *
 * @see Modules/Xot/docs/adr/0047-mfa-mode-per-domain.md
 */
return [
    'management_schema' => [
        'actions' => [
            'messages' => [
                'enabled' => 'Attiva',
                'disabled' => 'Non attiva',
            ],
        ],
    ],
];
