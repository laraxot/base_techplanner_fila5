<?php

declare(strict_types=1);

return [
    'navigation' => [
        'label' => 'Invio Email (Spatie]',
        'group' => 'Notifiche',
        'icon' => 'heroicon-o-paper-airplane',
    ],
    'actions' => [
        'emailFormActions' => [
            'icon' => 'emailFormActions',
        ],
        'logout' => [
            'icon' => 'logout',
        ],
        'profile' => [
            'icon' => 'profile',
        ],
        'save' => [
            'icon' => 'save',
        ],
    ],
    'fields' => [
        'body_html' => [
            'tooltip' => '',
        ],
        'subject' => [
            'tooltip' => '',
        ],
        'to' => [
            'tooltip' => '',
        ],
        'mail_templates' => [
            'label' => '',
            'tooltip' => '',
        ],
        'mail_template_slug' => [
            'tooltip' => '',
        ],
        'recipient' => [
            'tooltip' => '',
        ],
    ],
    'label' => 'Send Spatie Email',
    'plural_label' => 'Send Spatie Email (Plurale)',
];
