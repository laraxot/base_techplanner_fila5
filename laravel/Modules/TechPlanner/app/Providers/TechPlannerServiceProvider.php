<?php

declare(strict_types=1);

namespace Modules\TechPlanner\Providers;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Support\Facades\Gate;
use Modules\TechPlanner\Models\Control;
use Modules\TechPlanner\Models\Policies\ControlPolicy;
use Modules\Xot\Providers\XotBaseServiceProvider;

class TechPlannerServiceProvider extends XotBaseServiceProvider
{
    public string $name = 'TechPlanner';

    protected string $module_dir = __DIR__;

    protected string $module_ns = __NAMESPACE__;

    public function boot(): void
    {
        parent::boot();

        // I controlli letti dal database sono istanze dei figli Parental (RxControl, IntraoralControl, ...): Laravel cerca una
        // policy con il nome del figlio e non la trova, quindi Filament consentiva tutto. La registrazione esplicita vale per
        // Control e per ogni sua sottoclasse.
        Gate::policy(Control::class, ControlPolicy::class);
    }

    public function register(): void
    {
        parent::register();

        // Digest giornaliero dei controlli in scadenza: risolto solo in contesto
        // console (schedule:run / schedule:work), mai nelle richieste HTTP.
        $this->callAfterResolving(Schedule::class, function (Schedule $schedule): void {
            $schedule->command('techplanner:controls:expiring-reminder')->dailyAt('07:00');
            $schedule->command('techplanner:appointments:reminders')->dailyAt('08:00');
        });
    }
}
