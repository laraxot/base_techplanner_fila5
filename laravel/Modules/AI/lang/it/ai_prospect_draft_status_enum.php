<?php

declare(strict_types=1);

return [
    'values' => [
        'draft' => [
            'label' => 'Bozza',
            'color' => 'gray',
            'icon' => 'heroicon-o-pencil',
        ],
        'pending_review' => [
            'label' => 'Da rivedere',
            'color' => 'warning',
            'icon' => 'heroicon-o-clock',
        ],
        'reviewed' => [
            'label' => 'Rivista',
            'color' => 'info',
            'icon' => 'heroicon-o-eye',
        ],
        'sent' => [
            'label' => 'Inviata',
            'color' => 'success',
            'icon' => 'heroicon-o-paper-airplane',
        ],
        'suppressed' => [
            'label' => 'Bloccata',
            'color' => 'danger',
            'icon' => 'heroicon-o-no-symbol',
        ],
    ],
];
