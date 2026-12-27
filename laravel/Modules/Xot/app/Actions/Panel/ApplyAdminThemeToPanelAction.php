<?php

declare(strict_types=1);

namespace Modules\Xot\Actions\Panel;

use Filament\Panel;
use Illuminate\Support\Facades\File;
use Spatie\QueueableAction\QueueableAction;

use function Safe\json_decode;

/**
 * Applica ai pannelli il tema Filament compilato del dominio (`xra.php` → `XotData::$adm_theme`).
 *
 * Filament 5 compila solo le classi Tailwind che trova nelle `@source` del tema: senza tema le viste custom dei moduli
 * (widget, colonne, pagine) perdono gli stili. Il tema vive in `Themes/<adm_theme>/resources/css/filament/admin/theme.css`
 * ed è servito, come gli asset del front office, da `public_html/themes/<adm_theme>` (symlink a `Themes/<adm_theme>/public`).
 *
 * @contract docs/contracts/apply-admin-theme-to-panel-action.md
 */
final class ApplyAdminThemeToPanelAction
{
    use QueueableAction;

    public const string ENTRY = 'resources/css/filament/admin/theme.css';

    public function execute(Panel $panel, ?string $theme): Panel
    {
        if ($theme === null || $theme === '') {
            return $panel;
        }

        $buildDirectory = 'themes/'.$theme;
        if (! $this->isBuilt($buildDirectory)) {
            return $panel;
        }

        return $panel->viteTheme(self::ENTRY, $buildDirectory);
    }

    /**
     * Il helper Vite di Laravel lancia un'eccezione se il manifest manca o non ha la voce: un tema dichiarato ma non
     * ancora compilato lascia il pannello con il CSS di Filament invece di romperlo.
     */
    private function isBuilt(string $buildDirectory): bool
    {
        $manifest = public_path($buildDirectory.'/manifest.json');
        if (! File::exists($manifest)) {
            return false;
        }

        $entries = json_decode(File::get($manifest), true);

        return is_array($entries) && array_key_exists(self::ENTRY, $entries);
    }
}
