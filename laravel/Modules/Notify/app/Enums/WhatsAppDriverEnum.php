<?php

declare(strict_types=1);

namespace Modules\Notify\Enums;

use Modules\Notify\Actions\WhatsApp\Send360dialogWhatsAppAction;
use Modules\Notify\Actions\WhatsApp\SendFacebookWhatsAppAction;
use Modules\Notify\Actions\WhatsApp\SendTwilioWhatsAppAction;
use Modules\Notify\Actions\WhatsApp\SendVonageWhatsAppAction;
use Modules\Notify\Contracts\WhatsAppProviderActionContract;
use Modules\Xot\Actions\Cast\SafeStringCastAction;
use Modules\Xot\Traits\EnumTrait;

/**
 * Driver WhatsApp: un case per ogni `Actions\WhatsApp\Send{Driver}WhatsAppAction` esistente.
 *
 * Prima l'enum elencava `messagebird` e `infobip` (senza Action: scelti nella pagina, fallivano)
 * e mancavano `facebook` e `360dialog` (con Action, ma non selezionabili).
 *
 * @see ../../docs/adr/0006-test-cluster-sends-synchronously-from-enums.md
 */
enum WhatsAppDriverEnum: string
{
    use EnumTrait;

    case TWILIO = 'twilio';
    case VONAGE = 'vonage';
    case FACEBOOK = 'facebook';
    case DIALOG360 = '360dialog';

    /**
     * @return class-string<WhatsAppProviderActionContract>
     */
    public function actionClass(): string
    {
        return match ($this) {
            self::TWILIO => SendTwilioWhatsAppAction::class,
            self::VONAGE => SendVonageWhatsAppAction::class,
            self::FACEBOOK => SendFacebookWhatsAppAction::class,
            self::DIALOG360 => Send360dialogWhatsAppAction::class,
        };
    }

    /**
     * @return array<string, string>
     */
    public static function options(): array
    {
        return [
            self::TWILIO->value => 'Twilio',
            self::VONAGE->value => 'Vonage',
            self::FACEBOOK->value => 'Meta (Facebook) Cloud API',
            self::DIALOG360->value => '360dialog'];
    }

    /**
     * @return array<string, string>
     */
    public static function labels(): array
    {
        $labels = [];
        foreach (self::cases() as $case) {
            $labels[$case->value] = SafeStringCastAction::cast(__('notify::whatsapp.drivers.'.$case->value));
        }

        return $labels;
    }

    public static function isSupported(string $driver): bool
    {
        return self::tryFrom($driver) !== null;
    }

    public static function getDefault(): self
    {
        $default = config('notify.whatsapp.default');

        return (is_string($default) ? self::tryFrom($default) : null) ?? self::TWILIO;
    }
}
