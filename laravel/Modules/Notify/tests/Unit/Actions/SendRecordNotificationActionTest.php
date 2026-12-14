<?php

declare(strict_types=1);

namespace Modules\Notify\Tests\Unit\Actions;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\AnonymousNotifiable;
use Illuminate\Support\Facades\Notification;
use Modules\Notify\Actions\SendRecordNotificationAction;
use Modules\Notify\Enums\ChannelEnum;
use Modules\Notify\Enums\NotificationLogStatusEnum;
use Modules\Notify\Models\NotificationLog;
use Modules\Notify\Notifications\RecordNotification;
use Modules\Notify\Tests\TestCase;
use Modules\Xot\Actions\Cast\SafeEloquentCastAction;

uses(TestCase::class);
/**
 * @param  array<string, mixed>  $attributes
 */
function makeDummyRecordForNotify(array $attributes = []): Model
{
    return new class($attributes) extends Model
    {
        protected $guarded = [];

        /**
         * @param  array<string, mixed>  $attributes
         */
        public function __construct(array $attributes = [])
        {
            parent::__construct($attributes);
        }
    };
}

test('send record notification routes valid mail channel', function () {
    app()->instance(SafeEloquentCastAction::class, new class()
    {
        public function getStringAttribute(Model $record, string $attribute, string $default = ''): string
        {
            $value = $record->getAttribute($attribute);

            return is_string($value) ? $value : $default;
        }
    });

    Notification::fake();
    NotificationLog::query()->delete();

    $record = makeDummyRecordForNotify(['id' => 123, 'email' => 'record@example.test']);

    $queued = app(SendRecordNotificationAction::class)->execute(
        record: $record,
        mailTemplateSlug: 'template-slug',
        channels: [ChannelEnum::Mail],
    );

    expect($queued)->toBe([ChannelEnum::Mail]);

    Notification::assertSentOnDemand(
        RecordNotification::class,
        static function (RecordNotification $notification, array $channels, AnonymousNotifiable $notifiable): bool {
            return ($notifiable->routes['mail'] ?? null) === 'record@example.test';
        }
    );

    $log = NotificationLog::query()->first();
    expect($log)->not->toBeNull();
    expect($log?->channel)->toBe('mail');
    expect($log?->notifiable_id)->toBe('123');
    expect($log?->status)->toBe(NotificationLogStatusEnum::PENDING);
    expect($log?->template_id)->toBe('template-slug');
    expect($log?->data['recipient'] ?? null)->toBe('record@example.test');
    expect($log?->data['template_slug'] ?? null)->toBe('template-slug');
    expect($log?->data['queued_at'] ?? null)->not->toBeNull()
        ->and($log?->sent_at)->not->toBeNull();
})->group('NOTIFY-RECORD-INV-1', 'NOTIFY-RECORD-LOG-INV-1');

test('send record notification ignores non enum channels', function () {
    Notification::fake();
    NotificationLog::query()->delete();

    $record = makeDummyRecordForNotify(['id' => 99]);

    $queued = app(SendRecordNotificationAction::class)->execute(
        record: $record,
        mailTemplateSlug: 'template-slug',
        channels: ['mail'],
    );

    expect($queued)->toBe([]);
    Notification::assertNothingSent();
    expect(NotificationLog::query()->count())->toBe(0);
})->group('NOTIFY-RECORD-INV-3', 'NOTIFY-RECORD-LOG-INV-2');
