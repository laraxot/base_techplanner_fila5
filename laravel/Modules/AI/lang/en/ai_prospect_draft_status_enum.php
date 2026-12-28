<?php

declare(strict_types=1);

return [
    'values' => [
        'draft' => [
            'label' => 'Draft',
            'color' => 'gray',
            'icon' => 'heroicon-o-pencil',
        ],
        'pending_review' => [
            'label' => 'Pending review',
            'color' => 'warning',
            'icon' => 'heroicon-o-clock',
        ],
        'reviewed' => [
            'label' => 'Reviewed',
            'color' => 'info',
            'icon' => 'heroicon-o-eye',
        ],
        'sent' => [
            'label' => 'Sent',
            'color' => 'success',
            'icon' => 'heroicon-o-paper-airplane',
        ],
        'suppressed' => [
            'label' => 'Suppressed',
            'color' => 'danger',
            'icon' => 'heroicon-o-no-symbol',
        ],
    ],
];
