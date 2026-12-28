<?php

declare(strict_types=1);

return [
    'values' => [
        'csv' => [
            'label' => 'CSV-Datei',
            'color' => 'gray',
            'icon' => 'heroicon-o-document-text',
            'description' => 'Aus einer CSV-Datei importierte Daten',
        ],
        'osm' => [
            'label' => 'OpenStreetMap',
            'color' => 'info',
            'icon' => 'heroicon-o-map',
            'description' => 'Daten aus der offenen Karte OpenStreetMap',
        ],
        'public_listing' => [
            'label' => 'Öffentliches Verzeichnis',
            'color' => 'info',
            'icon' => 'heroicon-o-list-bullet',
            'description' => 'Für alle einsehbares Verzeichnis oder Register',
        ],
        'website_signals' => [
            'label' => 'Website',
            'color' => 'primary',
            'icon' => 'heroicon-o-globe-alt',
            'description' => 'Auf der Website des Unternehmens gelesene Signale',
        ],
        'email_verification' => [
            'label' => 'E-Mail-Prüfung',
            'color' => 'success',
            'icon' => 'heroicon-o-envelope-open',
            'description' => 'Ergebnis der Prüfung der E-Mail-Adresse',
        ],
    ],
];
