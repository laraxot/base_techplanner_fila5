<?php

declare(strict_types=1);

return [
    'values' => [
        'csv' => [
            'label' => 'CSV file',
            'color' => 'gray',
            'icon' => 'heroicon-o-document-text',
            'description' => 'Data imported from a CSV file',
        ],
        'osm' => [
            'label' => 'OpenStreetMap',
            'color' => 'info',
            'icon' => 'heroicon-o-map',
            'description' => 'Data from the open map OpenStreetMap',
        ],
        'public_listing' => [
            'label' => 'Public listing',
            'color' => 'info',
            'icon' => 'heroicon-o-list-bullet',
            'description' => 'Listing or register anyone can consult',
        ],
        'website_signals' => [
            'label' => 'Website',
            'color' => 'primary',
            'icon' => 'heroicon-o-globe-alt',
            'description' => 'Signals read on the company website',
        ],
        'email_verification' => [
            'label' => 'Email verification',
            'color' => 'success',
            'icon' => 'heroicon-o-envelope-open',
            'description' => 'Result of the email address check',
        ],
    ],
];
