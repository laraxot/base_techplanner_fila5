<?php

declare(strict_types=1);

use Modules\Notify\Enums\TelegramDriverEnum;
use Modules\Notify\Tests\TestCase;
use PHPUnit\Framework\Assert;

uses(TestCase::class);

/**
 * I case erano `telegram`, `botapi`, `laravel-telegram`: nessuno corrispondeva a una Action
 * (`Send{Official,Nutgram,Botman}TelegramAction`) e questo test fissava proprio quei valori (#424).
 */
test('cases are the drivers with a Telegram action', function (): void {
    Assert::assertSame(['official', 'nutgram', 'botman'], array_column(TelegramDriverEnum::cases(), 'value'));
});

test('options and labels cover every case', function (): void {
    Assert::assertSame(array_column(TelegramDriverEnum::cases(), 'value'), array_keys(TelegramDriverEnum::options()));
    Assert::assertSame(array_column(TelegramDriverEnum::cases(), 'value'), array_keys(TelegramDriverEnum::labels()));
    Assert::assertStringNotContainsString('drivers.', TelegramDriverEnum::labels()['official']);
});

test('isSupported accepts only enum drivers', function (): void {
    Assert::assertTrue(TelegramDriverEnum::isSupported('nutgram'));
    Assert::assertFalse(TelegramDriverEnum::isSupported('botapi'));
});

test('default comes from notify.telegram.default, not from the SDK telegram.default', function (): void {
    config(['telegram.default' => 'mybot', 'notify.telegram.default' => 'botman']);
    Assert::assertSame(TelegramDriverEnum::BOTMAN, TelegramDriverEnum::getDefault());

    config(['notify.telegram.default' => 'mybot']);
    Assert::assertSame(TelegramDriverEnum::OFFICIAL, TelegramDriverEnum::getDefault());
});
