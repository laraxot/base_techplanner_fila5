<?php

declare(strict_types=1);

return [
    'sections' => [
        'title' => [
            'title' => 'Posizione di riferimento',
            'description' => 'Punto da cui calcolare la distanza dei clienti. Si può anche scegliere sulla mappa: clicca un cliente e poi «Usa come origine».',
        ],
    ],
    'actions' => [
        'update_button' => [
            'label' => 'Aggiorna posizione',
        ],
    ],
    'fields' => [
        'latitude' => ['label' => 'Latitudine', 'placeholder' => 'es. 45.4064'],
        'longitude' => ['label' => 'Longitudine', 'placeholder' => 'es. 11.8768'],
    ],
    'notifications' => [
        'invalid' => ['title' => 'Coordinate non valide', 'body' => 'Latitudine tra -90 e 90, longitudine tra -180 e 180.'],
        'updated' => ['title' => 'Coordinate aggiornate', 'body' => 'La tabella è stata ordinata in base alla distanza dalle coordinate impostate.'],
    ],
];
