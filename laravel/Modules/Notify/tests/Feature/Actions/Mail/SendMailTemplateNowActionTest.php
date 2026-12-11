<?php

declare(strict_types=1);

use Illuminate\Database\Eloquent\Model;
use Illuminate\Mail\Transport\ArrayTransport;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Queue;
use Modules\Notify\Actions\Mail\SendMailTemplateNowAction;
use Modules\Notify\Filament\Clusters\Test\Pages\SendSpatieEmailPage;
use Modules\Notify\Tests\TestCase;
use PHPUnit\Framework\Assert;
use Symfony\Component\Mailer\Exception\TransportException;
use Symfony\Component\Mailer\SentMessage;
use Symfony\Component\Mailer\Transport\AbstractTransport;

uses(TestCase::class);

/**
 * Story Notify unify-test-email-pages: dal cluster Test l'email "non arrivava" senza errori
 * perche' RecordNotification e' ShouldQueue e nessun worker elaborava la coda `database`.
 * L'Action invia in modo sincrono: o il server accetta il messaggio, o l'eccezione risale.
 */
function sendMailTemplateNowRecord(): Model
{
    return new class() extends Model
    {
        protected $guarded = [];

        protected $attributes = ['first_name' => 'Pest', 'last_name' => 'Tester'];
    };
}

it('sends synchronously through the chosen mailer without touching the queue', function (): void {
    Queue::fake();
    config(['mail.mailers.array' => ['transport' => 'array']]);

    $result = app(SendMailTemplateNowAction::class)->execute(
        sendMailTemplateNowRecord(),
        'pest-send-now-'.uniqid(),
        'pest@example.com',
        'array',
    );

    Queue::assertNothingPushed();
    Assert::assertSame('array', $result['mailer']);
    Assert::assertSame('pest@example.com', $result['recipient']);

    /** @var ArrayTransport $transport */
    $transport = Mail::mailer('array')->getSymfonyTransport();
    $messages = $transport->messages();
    Assert::assertCount(1, $messages);
    $sent = $messages->first();
    Assert::assertInstanceOf(SentMessage::class, $sent);
    Assert::assertSame('pest@example.com', $sent->getEnvelope()->getRecipients()[0]->getAddress());
});

it('rejects a mailer that is not configured, listing the available ones', function (): void {
    expect(fn () => app(SendMailTemplateNowAction::class)->execute(
        sendMailTemplateNowRecord(),
        'pest-send-now',
        'pest@example.com',
        'does-not-exist',
    ))->toThrow(InvalidArgumentException::class, 'Mailer [does-not-exist] non configurato');
});

it('rejects an empty recipient', function (): void {
    expect(fn () => app(SendMailTemplateNowAction::class)->execute(
        sendMailTemplateNowRecord(),
        'pest-send-now',
        '  ',
    ))->toThrow(InvalidArgumentException::class, 'Destinatario mancante');
});

it('lets a transport failure reach the caller instead of swallowing it', function (): void {
    Mail::extend('pest-failing', static fn (): AbstractTransport => new class() extends AbstractTransport
    {
        protected function doSend(SentMessage $message): void
        {
            throw new TransportException('535 Authentication failed');
        }

        public function __toString(): string
        {
            return 'pest-failing://';
        }
    });
    config(['mail.mailers.pest-failing' => ['transport' => 'pest-failing']]);

    expect(fn () => app(SendMailTemplateNowAction::class)->execute(
        sendMailTemplateNowRecord(),
        'pest-send-now-'.uniqid(),
        'pest@example.com',
        'pest-failing',
    ))->toThrow(TransportException::class, '535 Authentication failed');
});

it('flags a default mailer missing from config/mail.php in the page diagnostics', function (): void {
    config(['mail.default' => 'mailtrap', 'queue.default' => 'sync']);

    $diagnostics = (new ReflectionClass(SendSpatieEmailPage::class))->newInstanceWithoutConstructor()->diagnostics();

    Assert::assertCount(1, $diagnostics['problems']);
    Assert::assertStringContainsString('mailtrap', $diagnostics['problems'][0]);
});
