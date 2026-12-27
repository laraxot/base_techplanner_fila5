<?php

declare(strict_types=1);

/*
 * GenericNotification: pulsante della notifica nella campanella Filament quando i dati non portano action_text
 * (con action_text vale quello). Senza questa chiave AutoLabelAction scriveva il segnaposto «open».
 */
return [
    'actions' => [
        'open' => [
            'label' => 'Открыть',
        ],
    ],
];
