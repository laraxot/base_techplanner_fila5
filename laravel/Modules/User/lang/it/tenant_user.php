<?php

declare(strict_types=1);

return [
    'navigation' => [
        'name' => 'Utente Tenant',
        'plural' => 'Utenti Tenant',
        'label' => 'Utenti Tenant',
        'group' => [
            'name' => 'Tenant',
            'description' => 'Gestione degli utenti associati ai tenant',
        ],
        'sort' => 87,
        'icon' => 'heroicon-o-building-office',
    ],
    'label' => 'Utente del tenant',
    'plural_label' => 'Utenti del tenant',
    'fields' => [
        'edit' => [
            'label' => 'Modifica utente del tenant',
        ],
        'delete' => [
            'label' => 'Rimuovi utente dal tenant',
            'icon' => 'delete',
        ],
        'resetColumnManager' => [
            'icon' => 'resetColumnManager',
        ],
        'createAnother' => [
            'icon' => 'createAnother',
        ],
        'save' => [
            'icon' => 'save',
        ],
        'applyFilters' => [
            'icon' => 'applyFilters',
        ],
        'openFilters' => [
            'icon' => 'openFilters',
        ],
        'resetFilters' => [
            'icon' => 'resetFilters',
        ],
        'applyTableColumnManager' => [
            'icon' => 'applyTableColumnManager',
        ],
        'openColumnManager' => [
            'icon' => 'openColumnManager',
        ],
    ],
];
