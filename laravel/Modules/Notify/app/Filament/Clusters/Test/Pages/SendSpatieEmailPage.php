<?php

declare(strict_types=1);

namespace Modules\Notify\Filament\Clusters\Test\Pages;

use Exception;
use Filament\Actions\Action;
use Filament\Facades\Filament;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification as FilamentNotification;
use Filament\Schemas\Components\Callout;
use Filament\Schemas\Components\Component;
use Filament\Schemas\Schema;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Modules\Notify\Actions\Mail\SendMailTemplateNowAction;
use Modules\Notify\Filament\Clusters\Test;
use Modules\Notify\Filament\Forms\Components\MailTemplateSelect;
use Modules\Notify\Notifications\RecordNotification;
use Modules\Xot\Filament\Pages\XotBasePage;
use Modules\Xot\Filament\Traits\SuperAdminOnlyTrait;
use Throwable;
use Webmozart\Assert\Assert;

/**
 * Pagina unica di prova email del cluster Test: template spatie/laravel-database-mail-templates,
 * mailer a scelta, invio sincrono ed esito (o errore) mostrato all'utente.
 *
 * SendEmail, SendEmailPage e SendAwsEmailPage reindirizzano qui.
 *
 * @property Schema $emailForm
 *
 * @see ../../../../../docs/contracts/send-mail-template-now-action.md
 */
class SendSpatieEmailPage extends XotBasePage
{
    use SuperAdminOnlyTrait;

    /** @var array<string, mixed>|null */
    public ?array $emailData = [];

    protected static ?string $cluster = Test::class;

    public function mount(): void
    {
        $mailer = request()->query('mailer');
        $user = $this->getUser();
        $email = $user->getAttribute('email');

        $this->emailForm->fill([
            'recipient' => is_string($email) ? $email : null,
            'mailer' => is_string($mailer) && in_array($mailer, SendMailTemplateNowAction::availableMailers(), true)
                ? $mailer
                : config('mail.default'),
        ]);
    }

    /** @return array<int|string, string|Schema> */
    protected function getForms(): array
    {
        return ['emailForm'];
    }

    public function emailForm(Schema $schema): Schema
    {
        return $schema->components($this->getEmailFormSchema())->model($this->getUser())->statePath('emailData');
    }

    /**
     * @return array<string, Component|TextInput|Select|RichEditor>
     */
    public function getEmailFormSchema(): array
    {
        $mailers = SendMailTemplateNowAction::availableMailers();
        $diagnostics = $this->diagnostics();

        return [
            'diagnostics' => Callout::make(__('notify::send_spatie_email.diagnostics.title'))
                ->description(implode(' · ', [...$diagnostics['lines'], ...$diagnostics['problems']]))
                ->color($diagnostics['problems'] === [] ? 'info' : 'warning'),
            'recipient' => TextInput::make('recipient')->email()->required(),
            'mailer' => Select::make('mailer')
                ->options(array_combine($mailers, $mailers))
                ->required(),
            'mail_template_slug' => MailTemplateSelect::make('mail_template_slug'),
            'body_html' => RichEditor::make('body_html'),
        ];
    }

    public function sendEmail(): void
    {
        abort_unless(static::canAccess(), 403);

        $data = $this->emailForm->getState();
        Assert::string($recipient = $data['recipient'] ?? null);
        Assert::string($slug = $data['mail_template_slug'] ?? null);
        $mailer = $data['mailer'] ?? null;

        try {
            $result = app(SendMailTemplateNowAction::class)->execute(
                $this->getUser(),
                $slug,
                $recipient,
                is_string($mailer) ? $mailer : null,
                $data,
            );
        } catch (Throwable $e) {
            report($e);

            FilamentNotification::make()
                ->danger()
                ->persistent()
                ->title(__('notify::send_spatie_email.notifications.error.title'))
                ->body(class_basename($e).': '.$e->getMessage())
                ->send();

            return;
        }

        FilamentNotification::make()
            ->success()
            ->title(__('notify::send_spatie_email.notifications.sent.title'))
            ->body(__('notify::send_spatie_email.notifications.sent.body', [
                'recipient' => $result['recipient'],
                'mailer' => $result['mailer'],
                'message_id' => $result['message_id'] ?? '-',
            ]))
            ->send();
    }

    /**
     * Stato della configurazione email, mostrato sopra il form.
     *
     * @return array{lines: list<string>, problems: list<string>}
     */
    public function diagnostics(): array
    {
        $default = config('mail.default');
        $default = is_string($default) ? $default : '?';
        $from = config('mail.from.address');
        $queue = config('queue.default');
        $queue = is_string($queue) ? $queue : '?';

        $lines = [
            __('notify::send_spatie_email.diagnostics.default_mailer', ['mailer' => $default]),
            __('notify::send_spatie_email.diagnostics.from', ['from' => is_string($from) ? $from : '-']),
            __('notify::send_spatie_email.diagnostics.queue', ['queue' => $queue]),
        ];
        $problems = [];

        if (! in_array($default, SendMailTemplateNowAction::availableMailers(), true)) {
            $problems[] = __('notify::send_spatie_email.diagnostics.default_mailer_missing', ['mailer' => $default]);
        }

        if ($queue === 'database') {
            try {
                $pending = DB::table(is_string($t = config('queue.connections.database.table')) ? $t : 'jobs')
                    ->where('payload', 'like', '%'.class_basename(RecordNotification::class).'%')
                    ->count();
            } catch (Throwable) {
                $pending = 0;
            }
            if ($pending > 0) {
                $problems[] = __('notify::send_spatie_email.diagnostics.pending_jobs', ['count' => $pending]);
            }
        }

        return ['lines' => array_map(strval(...), $lines), 'problems' => array_map(strval(...), $problems)];
    }

    /** @return array<string, Action> */
    protected function getEmailFormActions(): array
    {
        return [
            'submit' => Action::make('emailFormActions')->submit('emailFormActions')];
    }

    protected function getUser(): Authenticatable&Model
    {
        $user = Filament::auth()->user();

        if (! ($user instanceof Model)) {
            throw new Exception(
                'The authenticated user object must be an Eloquent model to allow the profile page to update it.',
            );
        }

        return $user;
    }
}
