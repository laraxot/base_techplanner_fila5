<?php

declare(strict_types=1);

namespace Modules\Xot\Filament\Pages;

use Filament\Panel;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Auth;
use Modules\Xot\Filament\Widgets\ModulesOverviewWidget;
use Nwidart\Modules\Laravel\Module;
use Webmozart\Assert\Assert;

/**
 * Class Modules\Xot\Filament\Pages\MainDashboard.
 */
class MainDashboard extends XotBaseDashboard
{
    // protected static string $routePath = 'main';

    protected static ?string $title = 'Main Dashboard';

    protected static ?int $navigationSort = 1;

    /**
     * Use the canonical slug so Filament resolves the home link to this page
     * at route name `filament.{panel}.pages.dashboard`.
     */
    public static function getSlug(?Panel $panel = null): string
    {
        unset($panel);

        return 'dashboard';
    }

    public function mount(): void
    {
        $user = Auth::user();
        Assert::notNull($user, '['.__LINE__.']['.class_basename($this).']');
        $modules = $user->getAdministrableModules();

        if (count($modules) === 0) {
            $url = '/'.app()->getLocale();
            redirect($url);

            return;
        }

        if (count($modules) === 1) {
            $module_first = Arr::first($modules);
            Assert::isInstanceOf($module_first, Module::class);
            $module_name = $module_first->getLowerName();
            $url = '/'.$module_name.'/admin';
            redirect($url);

            return;
        }

        // In tutti gli altri casi, mostra il dashboard con i link ai moduli
    }

    /**
     * Con due o più pannelli raggiungibili la dashboard mostra le schede dei moduli (mount() reindirizza negli altri casi).
     *
     * @return array<int, class-string<ModulesOverviewWidget>>
     */
    public function getWidgets(): array
    {
        return [ModulesOverviewWidget::class];
    }

    /**
     * Ottiene il numero di colonne per i widget.
     *
     * @return int|array<string, int|string|null>
     */
    public function getColumns(): int|array
    {
        return 1;
    }
}
