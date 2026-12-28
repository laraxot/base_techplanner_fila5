<?php

declare(strict_types=1);

return [
    'values' => [
        'csv' => [
            'label' => 'File CSV',
            'color' => 'gray',
            'icon' => 'heroicon-o-document-text',
            'description' => 'Dati importati da un file CSV',
        ],
        'osm' => [
            'label' => 'OpenStreetMap',
            'color' => 'info',
            'icon' => 'heroicon-o-map',
            'description' => 'Dati della mappa aperta OpenStreetMap',
        ],
        'public_listing' => [
            'label' => 'Elenco pubblico',
            'color' => 'info',
            'icon' => 'heroicon-o-list-bullet',
            'description' => 'Elenco o registro consultabile da chiunque',
        ],
        'website_signals' => [
            'label' => 'Sito web',
            'color' => 'primary',
            'icon' => 'heroicon-o-globe-alt',
            'description' => 'Segnali letti sul sito dell’azienda',
        ],
        'email_verification' => [
            'label' => 'Verifica email',
            'color' => 'success',
            'icon' => 'heroicon-o-envelope-open',
            'description' => 'Esito del controllo sull’indirizzo email',
        ],
    ],
];
