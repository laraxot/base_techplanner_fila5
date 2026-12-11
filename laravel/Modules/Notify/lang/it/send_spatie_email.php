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
        ],
        'save' => [
            'icon' => 'save',
        ],
    ],
    'diagnostics' => [
        'title' => 'Configurazione email',
        'default_mailer' => 'Mailer predefinito: :mailer',
        'from' => 'Mittente: :from',
        'queue' => 'Coda: :queue',
        'default_mailer_missing' => 'ATTENZIONE: il mailer predefinito ":mailer" non e\' definito in config/mail.php.',
        'pending_jobs' => 'ATTENZIONE: :count notifiche email ferme in coda (nessun queue worker attivo?). Questa pagina invia senza coda.',
    ],
    'notifications' => [
        'sent' => [
            'title' => 'Email accettata dal server di posta',
            'body' => 'Destinatario: :recipient · mailer: :mailer · Message-ID: :message_id. Se non arriva, controlla lo spam.',
        ],
        'error' => [
            'title' => 'Invio non riuscito',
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
