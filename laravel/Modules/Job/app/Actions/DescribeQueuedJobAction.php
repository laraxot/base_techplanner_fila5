<?php

declare(strict_types=1);

namespace Modules\Job\Actions;

use Illuminate\Support\Carbon;
use Modules\Job\Models\Job;
use Safe\Exceptions\JsonException;
use Spatie\QueueableAction\QueueableAction;

use function Safe\json_decode;
use function Safe\preg_match;

/**
 * Traduce una riga della coda `database` (tabella `jobs`) in parole: che job, per chi e in che stato.
 *
 * Lo stato segue le query di `Illuminate\Queue\DatabaseQueue`: un worker prende un job se `reserved_at` è
 * nullo e `available_at` è passato (`isAvailable`), oppure se è riservato da più di `retry_after` secondi
 * (`isReservedButExpired`), cioè il worker che lo aveva preso non l'ha chiuso. Non deserializza il payload.
 */
class DescribeQueuedJobAction
{
    use QueueableAction;

    public const string STATE_RUNNING = 'running';

    public const string STATE_EXPIRED = 'expired';

    public const string STATE_WAITING = 'waiting';

    public const string STATE_DELAYED = 'delayed';

    /**
     * @return array{job: string, target: string|null, state: string, max_tries: int|null, timeout: int|null, retry_after: int}
     */
    public function execute(Job $job, ?Carbon $now = null): array
    {
        $now ??= Carbon::now();
        $attributes = $job->getAttributes();
        $payload = $this->payload($attributes['payload'] ?? null);
        $displayName = $payload['displayName'] ?? null;
        $data = $payload['data'] ?? null;
        $command = is_array($data) && is_string($data['command'] ?? null) ? $data['command'] : '';

        $target = null;
        if (preg_match('/s:5:"class";s:\d+:"([^"]+)";s:2:"id";(?:a:\d+:\{i:0;)?(?:s:\d+:"([^"]+)"|i:(\d+))/', $command, $t) === 1) {
            $target = class_basename($t[1] ?? '').' '.(($t[2] ?? '') !== '' ? ($t[2] ?? '') : ($t[3] ?? ''));
        }

        $retryAfter = config('queue.connections.database.retry_after');
        $retryAfter = is_numeric($retryAfter) ? (int) $retryAfter : 90;

        return [
            'job' => is_string($displayName) && $displayName !== '' ? class_basename($displayName) : 'Job',
            'target' => $target,
            'state' => $this->state($attributes['reserved_at'] ?? null, $attributes['available_at'] ?? null, $now, $retryAfter),
            'max_tries' => is_int($payload['maxTries'] ?? null) ? $payload['maxTries'] : null,
            'timeout' => is_int($payload['timeout'] ?? null) ? $payload['timeout'] : null,
            'retry_after' => $retryAfter,
        ];
    }

    private function state(mixed $reservedAt, mixed $availableAt, Carbon $now, int $retryAfter): string
    {
        if (is_numeric($reservedAt) && (int) $reservedAt > 0) {
            return (int) $reservedAt <= $now->getTimestamp() - $retryAfter ? self::STATE_EXPIRED : self::STATE_RUNNING;
        }

        return is_numeric($availableAt) && (int) $availableAt > $now->getTimestamp() ? self::STATE_DELAYED : self::STATE_WAITING;
    }

    /**
     * @return array<string, mixed>
     */
    private function payload(mixed $raw): array
    {
        if (is_string($raw) && $raw !== '') {
            try {
                $raw = json_decode($raw, true);
            } catch (JsonException) {
                return [];
            }
        }
        if (! is_array($raw)) {
            return [];
        }
        $out = [];
        foreach ($raw as $key => $value) {
            $out[(string) $key] = $value;
        }

        return $out;
    }
}
