<?php

declare(strict_types=1);

namespace Modules\Notify\Enums;

use Modules\Notify\Actions\Telegram\SendBotmanTelegramAction;
use Modules\Notify\Actions\Telegram\SendNutgramTelegramAction;
use Modules\Notify\Actions\Telegram\SendOfficialTelegramAction;
use Modules\Notify\Contracts\TelegramProviderActionContract;
use Modules\Xot\Actions\Cast\SafeStringCastAction;
use Modules\Xot\Traits\EnumTrait;

/**
 * Driver Telegram: un case per ogni `Actions\Telegram\Send{Driver}TelegramAction` esistente.
 *
 * Prima i case (`telegram`, `botapi`, `laravel-telegram`) non corrispondevano a nessuna Action e
 * `TelegramActionFactory` leggeva `telegram.default` dal config dell'SDK (`mybot`): nessun
 * driver era risolvibile. Il default sta in `notify.telegram.default`.
 *
 * @see ../../docs/adr/0006-test-cluster-sends-synchronously-from-enums.md
 */
enum TelegramDriverEnum: string
{
    use EnumTrait;

    case OFFICIAL = 'official';
    case NUTGRAM = 'nutgram';
    case BOTMAN = 'botman';

    /**
     * @return class-string<TelegramProviderActionContract>
     */
    public function actionClass(): string
    {
        return match ($this) {
            self::OFFICIAL => SendOfficialTelegramAction::class,
            self::NUTGRAM => SendNutgramTelegramAction::class,
            self::BOTMAN => SendBotmanTelegramAction::class,
        };
    }

    /**
     * @return array<string, string>
     */
    public static function options(): array
    {
        return [
            self::OFFICIAL->value => 'Telegram Bot API',
            self::NUTGRAM->value => 'Nutgram',
            self::BOTMAN->value => 'BotMan'];
    }

    /**
     * @return array<string, string>
     */
    public static function labels(): array
    {
        $labels = [];
        foreach (self::cases() as $case) {
            $labels[$case->value] = SafeStringCastAction::cast(__('notify::telegram.drivers.'.$case->value));
        }

        return $labels;
    }

    public static function isSupported(string $driver): bool
    {
        return self::tryFrom($driver) !== null;
    }

    public static function getDefault(): self
    {
        $default = config('notify.telegram.default');

        return (is_string($default) ? self::tryFrom($default) : null) ?? self::OFFICIAL;
    }
}
