<?php

declare(strict_types=1);

namespace Modules\Comment\Tests;

use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\DB;
use Modules\User\Models\User;
use Modules\Xot\Tests\XotBaseTestCase;

abstract class TestCase extends XotBaseTestCase
{
    use DatabaseTransactions;

    /** @var list<string> */
    protected $connectionsToTransact = ['sqlite', 'user', 'comment', 'media'];

    protected function setUp(): void
    {
        // Prima di parent::setUp(): DatabaseTransactions apre subito la transazione su `user`, che senza
        // DB_DATABASE_USER e' una connessione mysql verso nessun server ("Connection refused"). Il ripiego su
        // sqlite condiviso va applicato prima, come nei TestCase di Media ed Employee.
        $this->prepareSharedSqliteForTesting();

        parent::setUp();

        $database = self::sharedSqlitePath();

        /** @var array<string, array<string, mixed>> $connections */
        $connections = config('database.connections', []);

        foreach (array_keys($connections) as $connection) {
            if (config("database.connections.{$connection}.driver") !== 'sqlite') {
                continue;
            }

            $this->app['config']->set("database.connections.{$connection}.database", $database);
            DB::purge($connection);
        }

        config(['auth.providers.users.model' => User::class]);
    }
}
