<?php

declare(strict_types=1);

return [
    'stats' => [
        'waiting' => ['label' => 'Job in attesa', 'description' => ':running in esecuzione ora'],
        'failed' => ['label' => 'Job falliti', 'some' => 'Apri per vedere errore e cosa fare', 'none' => 'Nessun errore'],
        'last_import' => ['label' => 'Ultima importazione', 'none' => 'Nessuna'],
    ],
    'actions' => [
        'profile' => ['label' => 'profile', 'icon' => 'profile', 'tooltip' => 'profile'],
        'logout' => ['label' => 'logout', 'icon' => 'logout', 'tooltip' => 'logout'],
    ],
];
