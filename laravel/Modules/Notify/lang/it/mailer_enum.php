<?php

declare(strict_types=1);

return [
    'values' => [
        'smtp' => [
            'label' => 'SMTP (.env)',
        ],
        'mailtrap' => [
            'label' => 'Mailtrap',
        ],
        'mailjet' => [
            'label' => 'Mailjet',
        ],
        'mailgun' => [
            'label' => 'Mailgun',
        ],
        'ses' => [
            'label' => 'Amazon SES',
        ],
        'postmark' => [
            'label' => 'Postmark',
        ],
        'resend' => [
            'label' => 'Resend',
        ],
        'sendmail' => [
            'label' => 'Sendmail',
        ],
        'log' => [
            'label' => 'Log (nessun invio reale)',
        ],
        'custom-smtp' => [
            'label' => 'SMTP personalizzato',
        ],
    ],
    'not_configured' => 'non configurato',
];
