<?php

declare(strict_types=1);

namespace Modules\Notify\Tests\Support;

use Modules\Tenant\Actions\Config\GetTenantConfigArrayAction;

/**
 * Fa leggere a `NotifyConfigData::make()` un file tenant finto: il contenitore risolve
 * GetTenantConfigArrayAction, quindi basta sostituirla. Nessun file scritto in `config/{tenant}`.
 */
final class FakeTenantNotifyConfig
{
    /**
<<<<<<< HEAD
     * @param  array<string, mixed>  $config  contenuto di `config/{tenant}/notify.php`
=======
     * @param  array<string, bool|int|string>  $config  contenuto di `config/{tenant}/notify.php`
>>>>>>> laraxot/dev
     */
    public static function bind(array $config): void
    {
        app()->instance(GetTenantConfigArrayAction::class, new class($config) extends GetTenantConfigArrayAction
        {
            /**
<<<<<<< HEAD
             * @param  array<string, mixed>  $config
=======
             * @param  array<string, bool|int|string>  $config
>>>>>>> laraxot/dev
             */
            public function __construct(private readonly array $config) {}

            /**
<<<<<<< HEAD
             * @return array<string, mixed>
=======
             * @return array<string, bool|int|string>
>>>>>>> laraxot/dev
             */
            public function execute(string $name): array
            {
                return $name === 'notify' ? $this->config : [];
            }
        });
    }
}
