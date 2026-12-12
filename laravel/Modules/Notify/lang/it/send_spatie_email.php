<?php

declare(strict_types=1);

return [
    'navigation' => [
        'label' => 'Invio Email (Spatie)',
        'group' => 'Notifiche',
        'icon' => 'heroicon-o-paper-airplane',
    ],
    'actions' => [
        'emailFormActions' => [
            'icon' => 'emailFormActions',
            'label' => 'emailFormActions',
        ],
        'logout' => [
            'icon' => 'logout',
            'label' => 'logout',
        ],
        'profile' => [
            'icon' => 'profile',
            'label' => 'profile',
        ],
        'save' => [
            'icon' => 'save',
        ],
    ],
    'fields' => [
        'body_html' => [
            'tooltip' => '',
            'label' => 'body_html',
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
            'label' => 'Destinatario',
            'tooltip' => '',
        ],
        'mailer' => [
            'label' => 'Mailer',
            'helper_text' => 'Trasporto usato per questo invio (smtp, ses, log...). Default da config/mail.php.',
        ],
    ],
    'label' => 'Send Spatie Email',
    'plural_label' => 'Send Spatie Email (Plurale)',
];
