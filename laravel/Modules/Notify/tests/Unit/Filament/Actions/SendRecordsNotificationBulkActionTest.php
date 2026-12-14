<?php

declare(strict_types=1);

namespace Modules\Notify\Tests\Unit\Filament\Actions;

use Closure;
use Filament\Forms\Components\Select;
use Illuminate\Database\Eloquent\Collection as EloquentCollection;
use Illuminate\Database\Eloquent\Model;
use Modules\Notify\Actions\SendRecordsNotificationAction;
use Modules\Notify\Filament\Actions\SendRecordsNotificationBulkAction;
use Modules\Notify\Filament\Forms\Components\ChannelCheckboxList;
use Modules\Notify\Filament\Forms\Components\MailTemplateSelect;
use Modules\Notify\Tests\Fixtures\SendRecordsNotificationBulkActionSpy;
use Modules\Notify\Tests\TestCase;
use Modules\Xot\Tests\XotBasePest;
use PHPUnit\Framework\Assert;

uses(TestCase::class);
/**
 * @param  array<string, mixed>  $attributes
 */
function makeDummyNotifyBulkModel(array $attributes = []): Model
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

test('send records notification bulk action exposes expected schema components', function (): void {
    $action = SendRecordsNotificationBulkAction::make();
    $reflection = new \ReflectionClass(SendRecordsNotificationBulkAction::class);
    $prop = $reflection->getProperty('schema');
    $prop->setAccessible(true);
    $schemaResolver = $prop->getValue($action);

    if ($schemaResolver instanceof Closure) {
        $schema = $schemaResolver();
    } elseif (is_array($schemaResolver)) {
        $schema = $schemaResolver;
    } else {
        $schema = [];
    }

    $schema = XotBasePest::assertArray($schema);
    Assert::assertArrayHasKey('mail_template_slug', $schema);
    Assert::assertArrayHasKey('channels', $schema);
    Assert::assertInstanceOf(MailTemplateSelect::class, $schema['mail_template_slug']);
    Assert::assertInstanceOf(ChannelCheckboxList::class, $schema['channels']);
    Assert::assertSame('mail_template_slug', $schema['mail_template_slug']->getName());
    Assert::assertSame('channels', $schema['channels']->getName());
});

test('send records notification bulk action delegates to send records action', function (): void {
    $spy = new SendRecordsNotificationBulkActionSpy();
    app()->instance(SendRecordsNotificationAction::class, $spy);

    $action = SendRecordsNotificationBulkAction::make();
    $reflection = new \ReflectionClass(SendRecordsNotificationBulkAction::class);
    $prop = $reflection->getProperty('action');
    $prop->setAccessible(true);
    $callback = $prop->getValue($action);
    Assert::assertInstanceOf(Closure::class, $callback);

    $records = new EloquentCollection([
        makeDummyNotifyBulkModel(['id' => 1]),
        makeDummyNotifyBulkModel(['id' => 2])]);

    $callback($records, [
        'mail_template_slug' => 'template-a',
        'channels' => ['mail', 'sms']]);

    Assert::assertNotNull($spy->received);
    Assert::assertSame(2, $spy->received['count']);
    Assert::assertSame('template-a', $spy->received['slug']);
    Assert::assertSame(['mail', 'sms'], $spy->received['channels']);
});

/*
 * «Seleziona tutti tranne uno»: Filament azzera la selezione a ogni ricerca o filtro, quindi per escludere
 * il cliente #927 da 916 selezionati non basta cercarlo e togliere la spunta. Il modale offre un campo
 * «Escludi» sui record selezionati; quelli scelti lì non ricevono la notifica.
 */
test('send records notification bulk action offers a searchable multiple exclusion field', function (): void {
    $action = SendRecordsNotificationBulkAction::make();
    $prop = (new \ReflectionClass(SendRecordsNotificationBulkAction::class))->getProperty('schema');
    $schema = XotBasePest::assertArray($prop->getValue($action));

    Assert::assertArrayHasKey('excluded_record_ids', $schema);
    $field = $schema['excluded_record_ids'];
    Assert::assertInstanceOf(Select::class, $field);
    Assert::assertTrue($field->isMultiple());
    Assert::assertTrue($field->isSearchable());
});

test('send records notification bulk action skips the excluded records', function (?array $excluded, array $expectedKeys): void {
    $spy = new SendRecordsNotificationBulkActionSpy();
    app()->instance(SendRecordsNotificationAction::class, $spy);

    $callback = (new \ReflectionClass(SendRecordsNotificationBulkAction::class))->getProperty('action')
        ->getValue(SendRecordsNotificationBulkAction::make());
    Assert::assertInstanceOf(Closure::class, $callback);

    $records = new EloquentCollection([
        makeDummyNotifyBulkModel(['id' => 1]),
        makeDummyNotifyBulkModel(['id' => 927]),
        makeDummyNotifyBulkModel(['id' => 3])]);

    $callback($records, ['mail_template_slug' => 'template-a', 'channels' => ['mail'], 'excluded_record_ids' => $excluded]);

    Assert::assertNotNull($spy->received);
    Assert::assertSame($expectedKeys, $spy->received['keys']);
})->with([
    'none excluded' => [[], [1, 927, 3]],
    'one excluded, key as string from the select' => [['927'], [1, 3]],
    'missing key from the form' => [null, [1, 927, 3]],
]);
