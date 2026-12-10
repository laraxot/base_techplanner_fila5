<?php

declare(strict_types=1);

namespace Modules\Geo\Actions\Geolocation;

use Illuminate\Support\Facades\Log;

/**
 * Esito anonimo di una richiesta di posizione dal browser, scritto nel log: serve a sapere su quali telefoni e browser
 * la geolocalizzazione fallisce davvero, cosa che nessuna emulazione garantisce.
 *
 * Mai coordinate, mai IP, mai utente: solo esito, codice d'errore, precisione arrotondata, durata, stato del permesso e
 * user agent (che dice browser e modello). Valori fuori elenco diventano null, i numeri sono limitati.
 *
 * @see ../../../docs/contracts/record-geolocation-report-action.md
 * @see ../../../docs/adr/0006-mobile-geolocation-strategy.md
 */
final class RecordGeolocationReportAction
{
    private const OUTCOMES = ['precise', 'approximate', 'error'];

    private const STAGES = ['fast', 'precise', 'refine'];

    private const PERMISSIONS = ['granted', 'prompt', 'denied', 'unknown'];

    /**
     * @param  array<array-key, mixed>  $input  corpo JSON inviato dalla pagina
     * @return array{outcome: string, error_code: ?int, accuracy_m: ?int, stage: ?string, permission: ?string, duration_ms: ?int, in_app: bool, native: bool, explicit: bool, user_agent: string}|null null se l'esito non e' riconoscibile (niente da scrivere)
     */
    public function execute(array $input, ?string $userAgent): ?array
    {
        $outcome = $this->oneOf($input['outcome'] ?? null, self::OUTCOMES);
        if ($outcome === null) {
            return null;
        }

        $errorCode = $this->integer($input['error_code'] ?? null, 1, 3);
        $record = [
            'outcome' => $outcome,
            'error_code' => $outcome === 'error' ? $errorCode : null,
            'accuracy_m' => $this->roundedAccuracy($input['accuracy'] ?? null),
            'stage' => $this->oneOf($input['stage'] ?? null, self::STAGES),
            'permission' => $this->oneOf($input['permission'] ?? null, self::PERMISSIONS),
            'duration_ms' => $this->integer($input['duration_ms'] ?? null, 0, 120000),
            'in_app' => ($input['in_app'] ?? false) === true,
            'native' => ($input['native'] ?? false) === true,
            'explicit' => ($input['explicit'] ?? false) === true,
            'user_agent' => mb_substr(trim((string) $userAgent), 0, 300),
        ];

        Log::info('geo.location_report', $record);

        return $record;
    }

    /**
     * @param  list<string>  $allowed
     */
    private function oneOf(mixed $value, array $allowed): ?string
    {
        return is_string($value) && in_array($value, $allowed, true) ? $value : null;
    }

    private function integer(mixed $value, int $min, int $max): ?int
    {
        if (! is_int($value) && ! (is_float($value) && is_finite($value))) {
            return null;
        }
        $number = (int) round($value);

        return $number >= $min && $number <= $max ? $number : null;
    }

    /** Precisione a due cifre significative (8, 65, 3000): basta a capire il caso, non localizza nessuno. */
    private function roundedAccuracy(mixed $value): ?int
    {
        $meters = $this->integer($value, 0, 1000000);
        if ($meters === null || $meters < 100) {
            return $meters;
        }
        $magnitude = 10 ** ((int) floor(log10($meters)) - 1);

        return (int) (round($meters / $magnitude) * $magnitude);
    }
}
