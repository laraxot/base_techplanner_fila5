<?php

declare(strict_types=1);

namespace Modules\User\Models\Traits;

use Illuminate\Support\Arr;
use Illuminate\Support\Str;
use Modules\User\Models\Role;
use Modules\Xot\Actions\ListMainModuleCandidatesAction;
use Nwidart\Modules\Facades\Module as ModuleFacade;
use Nwidart\Modules\Laravel\Module;

trait HasModules
{
    /**
     * Moduli di cui l'utente ha il ruolo `<modulo>::admin`: sono i ruoli assegnati, non i pannelli raggiungibili
     * (AssignModuleCommand li mostra come selezione attuale). Per i pannelli raggiungibili: getAdministrableModules().
     *
     * @return array<string, Module>
     */
    public function getModules(): array
    {
        /** @var array<string, Module> $modules */
        $modules = ModuleFacade::getOrdered();

        /** @var array<string, Module> $filteredModules */
        $filteredModules = Arr::where($modules, function (Module $module, int|string $key): bool {
            // $name = $module->getName();
            $name = is_string($key) ? $key : (string) $key;
            $role_name = Str::of($name)->lower()->append('::admin')->toString();

            return $this->hasRole($role_name);
        });

        // Convert to array<string, Module> preserving string keys
        $result = [];
        foreach ($filteredModules as $key => $module) {
            if ($module instanceof Module) {
                $result[(string) $key] = $module;
            }
        }

        /** @var array<string, Module> $result */
        return $result;
    }

    /**
     * Come `canAccessPanel()`: il super-admin entra in ogni pannello di modulo, gli altri con `<modulo>::admin`.
     */
    public function canAdministerModule(string $moduleName): bool
    {
        if ($this->hasRole(Role::SUPER_ADMIN)) {
            return true;
        }

        return $this->hasRole(Str::lower($moduleName).'::admin');
    }

    /**
     * Pannelli di modulo che l'utente può aprire: per il super-admin tutti i moduli attivi con un pannello
     * (ListMainModuleCandidatesAction), per gli altri getModules(). Usato da dashboard, navigazione e widget.
     *
     * @return array<string, Module>
     */
    public function getAdministrableModules(): array
    {
        if (! $this->hasRole(Role::SUPER_ADMIN)) {
            return $this->getModules();
        }

        $withPanel = app(ListMainModuleCandidatesAction::class)->execute();

        /** @var array<string, Module> $modules */
        $modules = ModuleFacade::getOrdered();

        return array_filter(
            $modules,
            static fn (Module $module): bool => isset($withPanel[$module->getName()]),
        );
    }
}
