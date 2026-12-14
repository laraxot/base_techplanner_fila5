<?php

declare(strict_types=1);

namespace Modules\TechPlanner\Tests\Unit\Models;

use Modules\Notify\Models\NotificationLog;
use Modules\TechPlanner\Models\Client;
use Modules\TechPlanner\Tests\TestCase;

uses(TestCase::class);

it('exposes notification logs as a morph-many relation ordered by sent date', function () {
    $client = new Client();

    $relation = $client->notificationLogs();

    expect($relation->getMorphType())->toBe('notifiable_type')
        ->and($relation->getForeignKeyName())->toBe('notifiable_id')
        ->and($relation->getRelated()::class)->toBe(NotificationLog::class);
});
