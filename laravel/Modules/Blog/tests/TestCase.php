<?php

declare(strict_types=1);

namespace Modules\Blog\Tests;

use Illuminate\Foundation\Testing\DatabaseTransactions;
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
    use DatabaseTransactions;

    /** @var list<string> */
    protected $connectionsToTransact = ['blog', 'mariadb', 'user'];
}
