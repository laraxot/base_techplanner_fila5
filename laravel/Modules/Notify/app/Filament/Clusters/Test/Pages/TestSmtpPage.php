<?php

declare(strict_types=1);

namespace Modules\Notify\Filament\Clusters\Test\Pages;

use Exception;
use Filament\Actions\Action;
use Filament\Facades\Filament;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Arr;
use Modules\Notify\Datas\EmailData;
use Modules\Notify\Datas\SmtpData;
use Modules\Notify\Filament\Clusters\Test;
use Modules\Xot\Datas\XotData;
use Modules\Xot\Filament\Pages\XotBasePage;
use Modules\Xot\Filament\Traits\SuperAdminOnlyTrait;
use Webmozart\Assert\Assert;

/**
 * @property Schema $emailForm
 */
class TestSmtpPage extends XotBasePage
{
    use SuperAdminOnlyTrait;

    /** @var array<string, mixed>|null */
    public ?array $emailData = [];

    public ?string $error_message = null;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-paper-airplane';

<<<<<<< HEAD
    protected string $view = 'notify::filament.pages.send-email';

=======
>>>>>>> laraxot/dev
    protected static ?string $cluster = Test::class;

    public function mount(): void
    {
        $this->fillForms();
    }

    public function emailForm(Schema $schema): Schema
    {
        Assert::isArray($mail_config = config('mail'));
        $smtpConfig = Arr::get($mail_config, 'mailers.smtp');
        Assert::isArray($smtpConfig, 'Config mail.mailers.smtp mancante: impossibile precompilare il form SMTP');

        $this->emailData['subject'] = 'test';
        $defaultEmail = XotData::make()->super_admin;

        return $schema->components([
            Section::make('SMTP')
                ->schema([
                    TextInput::make('host')->default(Arr::get($smtpConfig, 'host')),
                    TextInput::make('port')->numeric()->default(Arr::get($smtpConfig, 'port')),
                    TextInput::make('username')->default(Arr::get($smtpConfig, 'username')),
                    // Il segreto SMTP non viene mai precompilato nel browser: va digitato per il test.
<<<<<<< HEAD
=======
                    // Non usare ->default() né fill() sulla password (base_quaeris_fila5#284).
>>>>>>> laraxot/dev
                    TextInput::make('password')->password()->revealable(),
                    // Laravel 11+ usa `scheme`, le config legacy `encryption`.
                    TextInput::make('encryption')->default(Arr::get($smtpConfig, 'scheme', Arr::get($smtpConfig, 'encryption'))),
                ])
                ->columns(3),
            Section::make('MAIL')
                ->schema([
                    TextInput::make('from_email')
                        ->default(config('mail.from.address', $defaultEmail))
                        ->email()
                        ->required(),
                    TextInput::make('from')->default(config('mail.from.name')),
                    TextInput::make('recipient')
                        ->default($defaultEmail)
                        ->email()
                        ->required(),
                    TextInput::make('subject')->default('test')->required(),
                    RichEditor::make('body_html')
                        ->default('test body')
                        ->required()
                        ->columnSpanFull()])
                ->columns(3)])->statePath('emailData');
    }

    public function sendEmail(): void
    {
        abort_unless(static::canAccess(), 403);

        $data = $this->emailForm->getState();
        $smtp = SmtpData::from($data);
        $emailData = EmailData::from($data);
<<<<<<< HEAD
        // dddx([
        //    'a' => $emailData,
        // 'b' => EmailData::make(),
        // ]);
=======
>>>>>>> laraxot/dev
        $smtp->send($emailData);

        Notification::make()
            ->success()
            ->title(__('Controlla il tuo client di posta'))
            ->send();
    }

<<<<<<< HEAD
=======
    /** @return array<int|string, string|Schema> */
>>>>>>> laraxot/dev
    protected function getForms(): array
    {
        return ['emailForm'];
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
                'L\'utente autenticato deve essere un modello Eloquent per consentire l\'aggiornamento della pagina del profilo.',
            );
        }

        return $user;
    }

    protected function fillForms(): void
    {
<<<<<<< HEAD
        Assert::isArray($mail_config = config('mail'));
        Assert::isArray($smtpConfig = Arr::get($mail_config, 'mailers.smtp'));

        // Convertiamo l'array generico in un array<string, mixed>
        $typedConfig = [];
        foreach ($smtpConfig as $key => $value) {
=======
        $this->emailForm->fill($this->smtpFormState());
    }

    /**
     * La configurazione SMTP con cui si precompila il form, senza i segreti.
     *
     * Sta in un metodo proprio, e non dentro `fillForms()`, perche' e' l'unica parte
     * che si possa verificare senza montare un pannello Filament: il test
     * `TestSmtpPagePasswordNotPrefilledTest` la chiama direttamente, senza database.
     *
     * @return array<string, mixed>
     */
    private function smtpFormState(): array
    {
        Assert::isArray($mail_config = config('mail'));
        Assert::isArray($smtpConfig = Arr::get($mail_config, 'mailers.smtp'));

        // I segreti NON entrano nello stato del form.
        //
        // Il campo `password` del form non ha `->default()` proprio per questo (vedi il
        // commento in `emailForm()`), ma quella precauzione da sola non bastava: `fill()`
        // scrive lo stato di OGNI chiave che gli si passa, e `mail.mailers.smtp` contiene
        // `password` (config/mail.php:49, da `MAIL_PASSWORD`). Il segreto arrivava quindi
        // nello stato Livewire da qui, e `->revealable()` lo mostrava in chiaro con un
        // clic: e' cosi' che e' finito in uno screenshot pubblicato su tre repository
        // pubblici (#284).
        //
        // Il campo resta `revealable()`: serve a chi la digita per controllare di non
        // aver sbagliato, e una password che l'utente ha appena scritto non e' un segreto
        // che gli si nasconde. Il difetto era la precompilazione, non la rivelazione.
        //
        // Lo stato Livewire non e' un posto privato: viaggia al browser a ogni update e
        // finisce in qualunque cattura dello schermo, log del browser o sessione
        // condivisa. Una password che serve solo al momento dell'invio si digita.
        $safeConfig = Arr::except($smtpConfig, ['password', 'pass', 'secret']);

        $typedConfig = [];
        foreach ($safeConfig as $key => $value) {
>>>>>>> laraxot/dev
            if (is_string($key)) {
                $typedConfig[$key] = $value;
            }
        }

<<<<<<< HEAD
        $this->emailForm->fill($typedConfig);
=======
        return $typedConfig;
>>>>>>> laraxot/dev
    }
}
