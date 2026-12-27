<?php

declare(strict_types=1);

return [
    'navigation' => [
        'label' => 'Inviti ai team',
        'group' => 'Team',
        'icon' => 'heroicon-o-envelope',
        'sort' => 34,
    ],
    'label' => 'Invito al team',
    'plural_label' => 'Inviti ai team',
    'fields' => [
        'id' => [
            'label' => 'Identificativo',
            'tooltip' => 'Identificativo univoco del record',
            'helper_text' => '',
            'description' => '',
        ],
        'created_at' => [
            'label' => 'Data Creazione',
            'tooltip' => '',
            'helper_text' => '',
            'description' => '',
        ],
        'updated_at' => [
            'label' => 'Ultima Modifica',
            'tooltip' => '',
            'helper_text' => '',
            'description' => '',
        ],
    ],
    'actions' => [
        'create' => [
            'label' => 'Nuovo invito al team',
        ],
        'edit' => [
            'label' => 'Modifica invito',
        ],
        'delete' => [
            'label' => 'Elimina invito',
        ],
    ],
];
