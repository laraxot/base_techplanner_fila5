---
title: "Contratto — ApplyAdminThemeToPanelAction"
type: contract
action: "Modules\\Xot\\Actions\\Panel\\ApplyAdminThemeToPanelAction"
module: Xot
status: active
created: 2026-12-27
updated: 2026-12-27
qmd: "contratto tema Filament pannello viteTheme adm_theme xra.php Tailwind source classi viste custom manifest public_html themes"
---

# ApplyAdminThemeToPanelAction

Contratto di comportamento (regola: `Modules/Xot/docs/rules/action-behavioral-contract.md`). Sorgente:
`app/Actions/Panel/ApplyAdminThemeToPanelAction.php`. Perché: Filament 5 compila solo le classi Tailwind che trova nelle
`@source` del tema; senza un tema le viste custom dei moduli perdono gli stili (audit UI/UX del back office, issue #447:
il widget dei moduli mostrava un'icona grande quanto la pagina).

## Input

- `Panel $panel`: il pannello da configurare.
- `?string $theme`: il tema del dominio, `XotData::make()->adm_theme` (chiave `adm_theme` di `xra.php`).

## Output

- Lo stesso `Panel`: invariato se il tema non è dichiarato o non è compilato; altrimenti con
  `viteTheme('resources/css/filament/admin/theme.css', 'themes/<adm_theme>')`.

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| XOT-ADM-THEME-INV-1 | Senza `adm_theme` (null o stringa vuota) il pannello resta sul CSS di Filament. | `XOT-ADM-THEME-INV-1` |
| XOT-ADM-THEME-INV-2 | Un tema dichiarato ma non compilato (manifest assente o senza la voce del tema) non rompe il pannello: resta il CSS di Filament. | `XOT-ADM-THEME-INV-2` |
| XOT-ADM-THEME-INV-3 | Un tema compilato si applica dal build directory `themes/<adm_theme>`, lo stesso del front office (symlink `public_html/themes/<Tema>` → `Themes/<Tema>/public`). | `XOT-ADM-THEME-INV-3` |

## Effetti collaterali

- Legge `public_html/themes/<adm_theme>/manifest.json`; nessuna scrittura.

## Errori

- Nessuno verso il chiamante: un manifest mancante o incompleto lascia il pannello invariato (INV-2). Un manifest che
  non è JSON valido fa fallire `Safe\json_decode`: è un errore di build da vedere, non da nascondere.

## Non fa

- Non compila il tema: si compila con `npm run build` dentro `Themes/<adm_theme>`.
