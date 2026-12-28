<?php

declare(strict_types=1);

return [
    'values' => [
        'csv' => [
            'label' => 'Archivo CSV',
            'color' => 'gray',
            'icon' => 'heroicon-o-document-text',
            'description' => 'Datos importados de un archivo CSV',
        ],
        'osm' => [
            'label' => 'OpenStreetMap',
            'color' => 'info',
            'icon' => 'heroicon-o-map',
            'description' => 'Datos del mapa abierto OpenStreetMap',
        ],
        'public_listing' => [
            'label' => 'Listado público',
            'color' => 'info',
            'icon' => 'heroicon-o-list-bullet',
            'description' => 'Listado o registro que cualquiera puede consultar',
        ],
        'website_signals' => [
            'label' => 'Sitio web',
            'color' => 'primary',
            'icon' => 'heroicon-o-globe-alt',
            'description' => 'Señales leídas en el sitio web de la empresa',
        ],
        'email_verification' => [
            'label' => 'Verificación de correo',
            'color' => 'success',
            'icon' => 'heroicon-o-envelope-open',
            'description' => 'Resultado de la comprobación del correo',
        ],
    ],
];
