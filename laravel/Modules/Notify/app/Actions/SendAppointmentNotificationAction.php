<?php

declare(strict_types=1);
// This file references project models (Appointment, Patient) that do not exist in this module

namespace Modules\Notify\Actions;

use Exception;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Log;
// use Modules\<Progetto>\Models\Appointment;
// use Modules\<Progetto>\Models\Patient;
use Spatie\QueueableAction\QueueableAction;

/**
 * @see docs/contracts/send-appointment-notification-action.md
 *
 * @contract docs/contracts/send-appointment-notification-action.md
 */
class SendAppointmentNotificationAction
{
    use QueueableAction;

    /**
     * Numero massimo di tentativi per l'invio della notifica.
     */
    public int $tries = 3;

    /**
     * Invia una notifica relativa a un appuntamento.
     *
     * @param  Model  $appointment  L'appuntamento a cui si riferisce la notifica
     * @param  string  $type  Il tipo di notifica (confermato, annullato, promemoria, ecc.)
     * @param  array<string, mixed>  $additionalData  Dati aggiuntivi per la notifica
     */
    public function execute(
        Model $appointment,
        string $type,
        array $additionalData = []
    ): bool {
        try {
            // Patient::with('user')->find($appointment->patient_id); — modello non disponibile in questo progetto

            // Since patient models are not available in this project,
            // we return early with logging
            Log::debug('Notification service not fully implemented - missing Patient models', [
                'type' => $type,
                'additional_data' => $additionalData]);

            return false;
        } catch (Exception $e) {
            Log::error('Errore nell\'invio della notifica di appuntamento', [
                'type' => $type,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()]);

            return false;
        }
    }
}
