<?php

declare(strict_types=1);

namespace Modules\Notify\Filament\Clusters\Test\Pages;

use Modules\Notify\Filament\Clusters\Test;
use Modules\Xot\Filament\Pages\XotBasePage;
use Modules\Xot\Filament\Traits\SuperAdminOnlyTrait;

/**
 * Entry point for the Notify Slack test page.
 *
 * @see ../../../../../docs/notification_channels_implementation.md
 */

class SlackNotification extends XotBasePage
{
    use SuperAdminOnlyTrait;


    protected static ?string $cluster = Test::class;
}
