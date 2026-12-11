<?php

declare(strict_types=1);

namespace Modules\Notify\Actions\Mail;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\AnonymousNotifiable;
use Illuminate\Support\Facades\Mail;
use InvalidArgumentException;
use Modules\Notify\Notifications\RecordNotification;
use Spatie\QueueableAction\QueueableAction;

/**
 * Invia subito (senza coda) un template spatie/laravel-database-mail-templates con il mailer scelto.
 *
 * Costruisce il messaggio con `RecordNotification::toMail()`, lo stesso codice del percorso di
 * produzione, ma lo spedisce in modo sincrono: un errore di trasporto arriva al chiamante invece
 * di restare in un job che nessun worker elabora.
 *
 * @contract docs/contracts/send-mail-template-now-action.md
 */
class SendMailTemplateNowAction
{
    use QueueableAction;

    /**
     * @param  array<string, mixed>  $data
     * @return array{mailer: string, recipient: string, message_id: string|null}
     *
     * @throws InvalidArgumentException destinatario vuoto o mailer non configurato
     */
    public function execute(Model $record, string $slug, string $recipient, ?string $mailer = null, array $data = []): array
    {
        if (trim($recipient) === '') {
            throw new InvalidArgumentException('Destinatario mancante.');
        }

        $mailerName = $mailer ?? config('mail.default');
        if (! is_string($mailerName) || ! is_array(config('mail.mailers.'.$mailerName))) {
            throw new InvalidArgumentException(sprintf(
                'Mailer [%s] non configurato in config/mail.php (mailers disponibili: %s).',
                is_string($mailerName) ? $mailerName : '?',
                implode(', ', self::availableMailers()),
            ));
        }

        $notifiable = (new AnonymousNotifiable())->route('mail', $recipient);
        $mailable = (new RecordNotification($record, $slug))->mergeData($data)->toMail($notifiable);

        $sent = Mail::mailer($mailerName)->send($mailable);

        return [
            'mailer' => $mailerName,
            'recipient' => $recipient,
            'message_id' => $sent?->getMessageId(),
        ];
    }

    /**
     * @return list<string>
     */
    public static function availableMailers(): array
    {
        $mailers = config('mail.mailers');

        return is_array($mailers) ? array_values(array_filter(array_keys($mailers), is_string(...))) : [];
    }
}
