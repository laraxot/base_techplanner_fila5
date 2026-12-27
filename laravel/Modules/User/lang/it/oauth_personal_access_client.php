<?php

declare(strict_types=1);

return [
    'navigation' => [
        'label' => 'Client di accesso personale',
        'plural_label' => 'Client di accesso personale',
        'group' => 'OAuth',
        'icon' => 'heroicon-o-key',
        'sort' => 6,
    ],
    'label' => 'Client di accesso personale',
    'plural_label' => 'Client di accesso personale',
    'fields' => [
        'client_id' => [
            'label' => 'Client OAuth',
            'tooltip' => 'Client OAuth associato',
            'placeholder' => 'Seleziona un client OAuth',
            'helper_text' => 'Il client OAuth associato a questo personal access client',
            'description' => 'Client OAuth per personal access',
        ],
        'id' => [
            'label' => 'ID',
            'tooltip' => 'Identificativo univoco',
            'helper_text' => 'Identificativo univoco del personal access client',
            'description' => 'ID del personal access client',
        ],
        'created_at' => [
            'label' => 'Data Creazione',
            'tooltip' => 'Data di creazione',
            'helper_text' => 'Data e ora di creazione del personal access client',
            'description' => 'Timestamp di creazione',
        ],
        'updated_at' => [
            'label' => 'Data Aggiornamento',
            'tooltip' => 'Data di ultimo aggiornamento',
            'helper_text' => 'Data e ora dell\'ultimo aggiornamento',
            'description' => 'Timestamp di aggiornamento',
        ],
    ],
    'actions' => [
        'create' => [
            'label' => 'Nuovo client di accesso personale',
            'tooltip' => 'Crea un nuovo personal access client',
            'helper_text' => 'Crea un nuovo personal access client',
            'description' => 'Azione per creare',
            'success' => 'Client di accesso personale creato con successo',
            'error' => 'Errore durante la creazione del client di accesso personale',
        ],
        'edit' => [
            'label' => 'Modifica client di accesso personale',
            'tooltip' => 'Modifica il personal access client',
            'helper_text' => 'Modifica il personal access client',
            'description' => 'Azione per modificare',
            'success' => 'Client di accesso personale aggiornato con successo',
            'error' => 'Errore durante l\'aggiornamento del client di accesso personale',
        ],
        'delete' => [
            'label' => 'Elimina client di accesso personale',
            'tooltip' => 'Elimina il personal access client',
            'helper_text' => 'Elimina il personal access client',
            'description' => 'Azione per eliminare',
            'success' => 'Client di accesso personale eliminato con successo',
            'error' => 'Errore durante l\'eliminazione del client di accesso personale',
            'confirmation' => 'Sei sicuro di voler eliminare questo client di accesso personale?',
        ],
        'logout' => [
            'label' => 'Logout',
            'tooltip' => 'Disconnettiti',
            'helper_text' => 'Esci dall\'account',
            'description' => 'Azione di logout',
            'icon' => 'heroicon-o-arrow-right-on-rectangle',
        ],
    ],
    'messages' => [
        'created' => 'Client di accesso personale creato con successo',
        'updated' => 'Client di accesso personale aggiornato con successo',
        'deleted' => 'Client di accesso personale eliminato con successo',
    ],
];
