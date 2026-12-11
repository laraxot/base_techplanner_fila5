<?php

declare(strict_types=1);

namespace Modules\Notify\Enums;

use Filament\Support\Contracts\HasLabel;
use Modules\Xot\Traits\EnumTrait;

/**
 * Mailer selezionabili per l'invio email (chiavi di `config('mail.mailers')`).
 *
 * `CUSTOM_SMTP` non esiste in config: e' un mailer SMTP costruito a runtime con i parametri
 * digitati nel cluster Test (ex TestSmtpPage), per provare un server prima di metterlo in `.env`.
 *
 * @see ../../docs/adr/0006-test-cluster-sends-synchronously-from-enums.md
 */
enum MailerEnum: string implements HasLabel
{
    use EnumTrait;

    case SMTP = 'smtp';
    case MAILTRAP = 'mailtrap';
    case MAILJET = 'mailjet';
    case SES = 'ses';
    case POSTMARK = 'postmark';
    case RESEND = 'resend';
    case SENDMAIL = 'sendmail';
    case LOG = 'log';
    case CUSTOM_SMTP = 'custom-smtp';

    /**
     * Chiavi di configurazione che devono avere un valore perche' il mailer possa inviare.
     *
     * @return list<string>
     */
    public function requiredConfigKeys(): array
    {
        return match ($this) {
            self::SMTP => ['mail.mailers.smtp.host'],
            self::MAILTRAP => ['services.mailtrap-sdk.host', 'services.mailtrap-sdk.apiKey'],
            self::MAILJET => ['services.mailjet.key', 'services.mailjet.secret'],
            self::SES => ['services.ses.key', 'services.ses.secret', 'services.ses.region'],
            self::POSTMARK => ['services.postmark.token'],
            self::RESEND => ['services.resend.key'],
            self::SENDMAIL => ['mail.mailers.sendmail.path'],
            self::LOG, self::CUSTOM_SMTP => [],
        };
    }

    /**
     * Configurazione mancante (nomi delle chiavi, mai i valori).
     *
     * @return list<string>
     */
    public function missingConfiguration(): array
    {
        if ($this === self::CUSTOM_SMTP) {
            return [];
        }

        $missing = is_array(config('mail.mailers.'.$this->value)) ? [] : ['mail.mailers.'.$this->value];

        foreach ($this->requiredConfigKeys() as $key) {
            if (blank(config($key))) {
                $missing[] = $key;
            }
        }

        return $missing;
    }

    public function isConfigured(): bool
    {
        return $this->missingConfiguration() === [];
    }

    /**
     * Il mailer di `config('mail.default')`, se e' uno di quelli gestiti.
     */
    public static function fromDefault(): ?self
    {
        $default = config('mail.default');

        return is_string($default) ? self::tryFrom($default) : null;
    }

    /**
     * Opzioni per una Select: etichetta tradotta, con l'avviso se il mailer non e' configurato.
     *
     * @return array<string, string>
     */
    public static function selectOptions(): array
    {
        $options = [];
        foreach (self::cases() as $case) {
            $options[$case->value] = $case->isConfigured()
                ? $case->getLabel()
                : $case->getLabel().' — '.__('notify::mailer_enum.not_configured');
        }

        return $options;
    }
}
