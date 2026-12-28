<?php

declare(strict_types=1);

return [
    'values' => [
        'draft' => [
            'label' => 'Entwurf',
            'color' => 'gray',
            'icon' => 'heroicon-o-pencil',
        ],
        'pending_review' => [
            'label' => 'Zu prüfen',
            'color' => 'warning',
            'icon' => 'heroicon-o-clock',
        ],
        'reviewed' => [
            'label' => 'Geprüft',
            'color' => 'info',
            'icon' => 'heroicon-o-eye',
        ],
        'sent' => [
            'label' => 'Gesendet',
            'color' => 'success',
            'icon' => 'heroicon-o-paper-airplane',
        ],
        'suppressed' => [
            'label' => 'Gesperrt',
            'color' => 'danger',
            'icon' => 'heroicon-o-no-symbol',
        ],
    ],
];
