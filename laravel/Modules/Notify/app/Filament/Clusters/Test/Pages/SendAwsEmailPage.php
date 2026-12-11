<?php

declare(strict_types=1);

namespace Modules\Notify\Filament\Clusters\Test\Pages;

use Filament\Panel;

/**
 * Unificata in SendSpatieEmailPage (template spatie/laravel-database-mail-templates):
 * il vecchio URL resta valido e reindirizza alla pagina unica con il mailer `ses` preselezionato.
 *
 * @see ../../../../../docs/stories/unify-test-email-pages.story.md
 */
class SendAwsEmailPage extends SendSpatieEmailPage
{
    public static function shouldRegisterNavigation(): bool
    {
        return false;
    }

    public static function getSlug(?Panel $panel = null): string
    {
        return 'send-aws-email-page';
    }

    public function mount(): void
    {
        abort_unless(static::canAccess(), 403);

        $this->redirect(SendSpatieEmailPage::getUrl(['mailer' => 'ses']));
    }
}
