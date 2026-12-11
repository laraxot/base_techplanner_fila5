<?php

declare(strict_types=1);

return [
    'navigation' => [
        'label' => 'Invio Email (Spatie)',
        'group' => 'Notifiche',
        'icon' => 'heroicon-o-paper-airplane',
    ],
    'diagnostics' => [
        'title' => 'Email configuration',
        'default_mailer' => 'Default mailer: :mailer',
        'from' => 'From: :from',
        'queue' => 'Queue: :queue',
        'default_mailer_missing' => 'WARNING: default mailer ":mailer" is not defined in config/mail.php.',
        'pending_jobs' => 'WARNING: :count email notifications stuck in the queue (no queue worker running?). This page sends without the queue.',
    ],
    'notifications' => [
        'sent' => [
            'title' => 'Email accepted by the mail server',
            'body' => 'Recipient: :recipient · mailer: :mailer · Message-ID: :message_id. If it does not arrive, check spam.',
        ],
        'error' => [
            'title' => 'Sending failed',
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
    ],
    'label' => 'Missing Label',
    'plural_label' => 'Missing Plural label',
    'actions' => [
        'emailFormActions' => [
            'label' => 'emailFormActions',
        ],
    ],
];
