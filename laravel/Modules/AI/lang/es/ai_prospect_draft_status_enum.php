<?php

declare(strict_types=1);

return [
    'values' => [
        'draft' => [
            'label' => 'Borrador',
            'color' => 'gray',
            'icon' => 'heroicon-o-pencil',
        ],
        'pending_review' => [
            'label' => 'Por revisar',
            'color' => 'warning',
            'icon' => 'heroicon-o-clock',
        ],
        'reviewed' => [
            'label' => 'Revisado',
            'color' => 'info',
            'icon' => 'heroicon-o-eye',
        ],
        'sent' => [
            'label' => 'Enviado',
            'color' => 'success',
            'icon' => 'heroicon-o-paper-airplane',
        ],
        'suppressed' => [
            'label' => 'Bloqueado',
            'color' => 'danger',
            'icon' => 'heroicon-o-no-symbol',
        ],
    ],
];
