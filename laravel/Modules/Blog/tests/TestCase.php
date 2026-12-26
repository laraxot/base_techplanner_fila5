<?php

declare(strict_types=1);

namespace Modules\Blog\Tests;

use Modules\Xot\Tests\Support\TransactsReachableConnections;
use Modules\Xot\Tests\XotBaseTestCase;

/**
 * Base test case for Blog module.
 *
 * DatabaseTransactions only — never RefreshDatabase (shared MariaDB `*_test`
 * hosts the host project's own tables, e.g. `categories`/`tickets`; migrate:fresh would
 * replace them with Blog schema). Project connections are not listed here: the module is
 * shared and a connection that does not exist in a project breaks every test (see User TestCase).
 */
abstract class TestCase extends XotBaseTestCase
{
    use TransactsReachableConnections;

    /** @var list<string> */
    protected $connectionsToTransact = ['blog', 'mariadb', 'user'];

    protected function setUp(): void
    {
        // Prima di parent::setUp(): DatabaseTransactions apre subito la transazione su `user`, che senza
        // DB_DATABASE_USER e' mysql verso nessun server. Il ripiego su sqlite condiviso va applicato prima.
        $this->prepareSharedSqliteForTesting();

        parent::setUp();
    }
}
