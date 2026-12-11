<?php

declare(strict_types=1);

namespace Modules\Notify\Filament\Clusters\Test\Pages;

/**
 * Unificata in SendSpatieEmailPage (template spatie/laravel-database-mail-templates):
 * il vecchio URL resta valido e reindirizza alla pagina unica.
 *
 * @see ../../../../../docs/stories/unify-test-email-pages.story.md
 */
class SendEmailPage extends SendSpatieEmailPage
{
    public static function shouldRegisterNavigation(): bool
    {
        return false;
    }

    public function mount(): void
    {
        abort_unless(static::canAccess(), 403);

        $this->redirect(SendSpatieEmailPage::getUrl([]));
    }
}
