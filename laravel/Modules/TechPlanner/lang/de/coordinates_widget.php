<?php

declare(strict_types=1);

return [
    'sections' => [
        'title' => [
            'title' => 'Referenzposition',
            'description' => 'Punkt, von dem aus die Entfernung der Kunden berechnet wird. Er kann auch auf der Karte gewählt werden: einen Kunden anklicken, dann „Als Ursprung verwenden“.',
        ],
    ],
    'actions' => [
        'update_button' => [
            'label' => 'Position aktualisieren',
        ],
    ],
    'fields' => [
        'latitude' => ['label' => 'Breitengrad', 'placeholder' => 'z. B. 45.4064'],
        'longitude' => ['label' => 'Längengrad', 'placeholder' => 'z. B. 11.8768'],
    ],
    'notifications' => [
        'invalid' => ['title' => 'Ungültige Koordinaten', 'body' => 'Der Breitengrad muss zwischen -90 und 90 und der Längengrad zwischen -180 und 180 liegen.'],
        'updated' => ['title' => 'Koordinaten aktualisiert', 'body' => 'Die Tabelle wurde nach Entfernung von den ausgewählten Koordinaten sortiert.'],
    ],
];
