<?php

declare(strict_types=1);

use Modules\Notify\Enums\WhatsAppDriverEnum;
use Modules\Notify\Tests\TestCase;
use PHPUnit\Framework\Assert;

uses(TestCase::class);

/**
 * Prima era una classe PHPUnit con metodi senza prefisso `test`: non girava mai, e per questo
 * nessuno ha visto che i case (messagebird, infobip) non avevano Action (#424).
 */
test('cases are the drivers with a WhatsApp action', function (): void {
    Assert::assertSame(['twilio', 'vonage', 'facebook', '360dialog'], array_column(WhatsAppDriverEnum::cases(), 'value'));
});

test('options and labels cover every case', function (): void {
    Assert::assertSame(array_column(WhatsAppDriverEnum::cases(), 'value'), array_keys(WhatsAppDriverEnum::options()));
    Assert::assertSame(array_column(WhatsAppDriverEnum::cases(), 'value'), array_keys(WhatsAppDriverEnum::labels()));
});

test('isSupported accepts only enum drivers', function (): void {
    Assert::assertTrue(WhatsAppDriverEnum::isSupported('360dialog'));
    Assert::assertFalse(WhatsAppDriverEnum::isSupported('messagebird'));
});

test('default comes from notify.whatsapp.default with twilio as fallback', function (): void {
    config(['notify.whatsapp.default' => 'facebook']);
    Assert::assertSame(WhatsAppDriverEnum::FACEBOOK, WhatsAppDriverEnum::getDefault());

    config(['notify.whatsapp.default' => 'messagebird']);
    Assert::assertSame(WhatsAppDriverEnum::TWILIO, WhatsAppDriverEnum::getDefault());
});
