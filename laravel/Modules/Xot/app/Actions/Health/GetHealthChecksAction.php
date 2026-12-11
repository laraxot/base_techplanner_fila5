<?php

declare(strict_types=1);

namespace Modules\Xot\Actions\Health;

use Laraxot\SmtpHealthCheck\SmtpCheck;
use Spatie\CpuLoadHealthCheck\CpuLoadCheck;
use Spatie\Health\Checks\Check;
use Spatie\Health\Checks\Checks\CacheCheck;
use Spatie\Health\Checks\Checks\DatabaseCheck;
use Spatie\Health\Checks\Checks\DatabaseConnectionCountCheck;
use Spatie\Health\Checks\Checks\DatabaseSizeCheck;
use Spatie\Health\Checks\Checks\DatabaseTableSizeCheck;
use Spatie\Health\Checks\Checks\DebugModeCheck;
use Spatie\Health\Checks\Checks\EnvironmentCheck;
use Spatie\Health\Checks\Checks\FlareErrorOccurrenceCountCheck;
use Spatie\Health\Checks\Checks\HorizonCheck;
use Spatie\Health\Checks\Checks\OptimizedAppCheck;
use Spatie\Health\Checks\Checks\QueueCheck;
use Spatie\Health\Checks\Checks\RedisCheck;
use Spatie\Health\Checks\Checks\RedisMemoryUsageCheck;
use Spatie\Health\Checks\Checks\ScheduleCheck;
use Spatie\Health\Checks\Checks\UsedDiskSpaceCheck;
use Spatie\QueueableAction\QueueableAction;
use Spatie\SecurityAdvisoriesHealthCheck\SecurityAdvisoriesCheck;

/**
 * I controlli di salute dell'applicazione, in un posto solo.
 *
 * Prima l'elenco stava dentro `HealthPage::refresh()`: i controlli giravano solo quando qualcuno
 * premeva «refresh», e `health:check` da cron non ne trovava nessuno. Ora li registra
 * `XotServiceProvider` all'avvio, la pagina li legge da qui e lo scheduling li fa girare da solo
 * (REQ-29 della gara Viveracqua, module_quaeris_fila5#167).
 */
class GetHealthChecksAction
{
    use QueueableAction;

    /**
     * @return array<int, Check>
     */
    public function execute(): array
    {
        /** @var array<int, Check> $checks */
        $checks = [
            OptimizedAppCheck::new(),
            DebugModeCheck::new(),
            EnvironmentCheck::new(),
            UsedDiskSpaceCheck::new(),
            DatabaseCheck::new(),
            DatabaseSizeCheck::new(),
            DatabaseTableSizeCheck::new(),
            CacheCheck::new(),
            DatabaseConnectionCountCheck::new(),
            FlareErrorOccurrenceCountCheck::new(),
            HorizonCheck::new(),
            // Checks\MeiliSearchCheck::new(),
            QueueCheck::new(),
            RedisCheck::new(),
            ScheduleCheck::new(),
            RedisMemoryUsageCheck::new(),
            // Checks\PingCheck::new()->url('https://google.com')->name('Google'),
        ];
        if (class_exists(CpuLoadCheck::class)) {
            $checks[] = CpuLoadCheck::new();
        }
        if (class_exists(SecurityAdvisoriesCheck::class)) {
            $checks[] = SecurityAdvisoriesCheck::new();
        }
        if (class_exists(SmtpCheck::class)) {
            $checks[] = SmtpCheck::new();
        }

        // CpuLoadCheck, SecurityAdvisoriesCheck, and SmtpCheck are optional packages;
        // filter to only actual Check instances so the array type is guaranteed.
        /** @var array<int, Check> $filteredChecks */
        $filteredChecks = [];
        foreach ($checks as $check) {
            if ($check instanceof Check) {
                $filteredChecks[] = $check;
            }
        }

        return $filteredChecks;
    }
}
