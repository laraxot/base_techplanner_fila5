<?php

declare(strict_types=1);

return [
    'sections' => [
        'title' => [
            'title' => 'Reference Position',
            'description' => 'Point used to compute the distance of each client. You can also pick it on the map: click a client, then “Use as origin”.',
        ],
    ],
    'actions' => [
        'update_button' => [
            'label' => 'Update Position',
        ],
    ],
    'fields' => [
        'latitude' => ['label' => 'Latitude', 'placeholder' => 'e.g. 45.4064'],
        'longitude' => ['label' => 'Longitude', 'placeholder' => 'e.g. 11.8768'],
    ],
    'notifications' => [
        'invalid' => ['title' => 'Invalid coordinates', 'body' => 'Latitude must be between -90 and 90; longitude between -180 and 180.'],
        'updated' => ['title' => 'Coordinates updated', 'body' => 'The table was sorted by distance from the selected coordinates.'],
    ],
];
