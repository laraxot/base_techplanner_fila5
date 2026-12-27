<?php

declare(strict_types=1);

return [
    'sections' => [
        'title' => [
            'title' => 'Posición de referencia',
            'description' => 'Punto desde el que se calcula la distancia de los clientes. También se puede elegir en el mapa: haz clic en un cliente y luego en «Usar como origen».',
        ],
    ],
    'actions' => [
        'update_button' => [
            'label' => 'Actualizar posición',
        ],
    ],
    'fields' => [
        'latitude' => ['label' => 'Latitud', 'placeholder' => 'p. ej. 45.4064'],
        'longitude' => ['label' => 'Longitud', 'placeholder' => 'p. ej. 11.8768'],
    ],
    'notifications' => [
        'invalid' => ['title' => 'Coordenadas no válidas', 'body' => 'La latitud debe estar entre -90 y 90 y la longitud entre -180 y 180.'],
        'updated' => ['title' => 'Coordenadas actualizadas', 'body' => 'La tabla se ordenó por distancia desde las coordenadas seleccionadas.'],
    ],
];
