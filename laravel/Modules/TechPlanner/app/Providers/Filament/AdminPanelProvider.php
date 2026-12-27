<?php

declare(strict_types=1);

namespace Modules\TechPlanner\Providers\Filament;

use Filament\Panel;
use Modules\Lang\Providers\Filament\LangBasePanelProvider;
use Override;

/**
 * Pannello di lavoro di TechPlanner (`/techplanner/admin`): segreteria e tecnici ci passano la giornata.
 *
 * Rispetto al default XotBase accende, solo qui:
 * - la ricerca globale (Ctrl/Cmd+K) su clienti, apparecchi e referenti, che hanno attributi di ricerca dichiarati;
 * - l'avviso di modifiche non salvate, perché le schede cliente e apparecchio sono lunghe;
 * - la campanella delle notifiche nel database (`notifications`): `techplanner:controls:expiring-reminder` scrive
 * sul canale `database`; la campanella mostra solo le notifiche in formato Filament.
 *
 * @see docs/audits/ui-ux-back-office.md
 */
class AdminPanelProvider extends LangBasePanelProvider
{
    protected string $module = 'TechPlanner';

    protected bool $globalSearch = true;

    #[Override]
    public function panel(Panel $panel): Panel
    {
        return parent::panel($panel)
            ->globalSearchKeyBindings(['command+k', 'ctrl+k'])
            ->unsavedChangesAlerts()
            ->databaseNotifications();
    }
}
