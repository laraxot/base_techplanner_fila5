<?php

declare(strict_types=1);

namespace Modules\Xot\Tests\Support;

use Illuminate\Database\DatabaseManager;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use PDOException;

/**
 * Per i TestCase con `DatabaseTransactions`: avvolge solo le connessioni dell'elenco che il progetto configura e che
 * rispondono, una volta per PDO.
 *
 * Gli elenchi sono condivisi fra progetti: `mysql`/`mariadb` sono la default altrove, qui puntano a un server che non
 * c'e', e aprirci la transazione faceva cadere ogni test del modulo con "Connection refused" dentro `setUp()`.
 * Una connessione irraggiungibile non puo' contenere righe del test, quindi saltarla non toglie isolamento.
 * Le connessioni di modulo che sono alias della stessa PDO (sqlite condiviso) ricevono una sola transazione.
 *
 * Include `DatabaseTransactions` (al posto suo, non accanto: il metodo del trait vince su quello del trait incluso).
 * Il TestCase che la usa dichiara `$connectionsToTransact` e chiama `prepareSharedSqliteForTesting()` prima di
 * `parent::setUp()`.
 */
trait TransactsReachableConnections
{
    use DatabaseTransactions;

    /**
     * @return list<string>
     */
    protected function connectionsToTransact()
    {
        /** @var list<string> $wanted */
        $wanted = $this->connectionsToTransact;

        $database = $this->app?->make('db');
        if (! $database instanceof DatabaseManager) {
            return $wanted;
        }

        /** @var array<string, mixed> $configured */
        $configured = config('database.connections', []);

        $names = [];
        $seen = [];
        foreach ($wanted as $name) {
            if (! \array_key_exists($name, $configured)) {
                continue;
            }

            $connection = $database->connection($name);
            try {
                $connection->getPdo();
            } catch (PDOException) {
                continue;
            }

            $id = spl_object_id($connection);
            if (isset($seen[$id])) {
                continue;
            }
            $seen[$id] = true;
            $names[] = $name;
        }

        return $names;
    }
}
