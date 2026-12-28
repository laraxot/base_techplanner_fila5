# Elephas — tema frontend Techplanner

Tema front office per Techplanner con brand **Sottana Service**: off-white `#f7f7f7`,
ink `#141414`, teal primario `#006d77`, teal scuro `#00565e`, navy secondario `#0b3b5e`,
logo elefantino a linea nera (`resources/images/logo.jpg`, asset brand di Marco).

> **Stato onesto (2026-12-26):** tema nato da ADR-014 Accepted (Marco). Convenzioni
> verificate sul tema Two reale: repo `laraxot/theme_elephas_fila5`, pacchetto
> `laraxot/theme-elephas`, namespace `Themes\Elephas\` in `app/`, provider,
> `theme.json`/`config/theme.php`/`vite.config.js` allineati. Two è generico e
> condiviso (brand dell'app ospite): non contaminato. App reale non ancora
> montata/collaudata, build Vite e sintassi Folio/Volt da provare nel base:
> Verificato app = 0%, screenshot reali 0. Niente `Http/Controllers`.

## Struttura
- `resources/css/tokens.css` — token semantici brand + stati.
- `resources/css/app.css` — componenti (header, hero, card, badge, tabelle, footer).
- `resources/views/components/` — layout, header, footer, cta, card (Blade semplici).
- `resources/views/pages/` — pagine Folio: `index`, `agenda`, `scheda-cliente`
  (commento Volt in testa, sintassi DA VERIFICARE su clone).
- `lang/it/theme.php` — stringhe IT.
- `docs/manuals/` — manuali utente/admin/superadmin + screenshot **del prototipo
  statico** (dati sintetici, non app reale).
- `docs/wiki/tema-elephas.md` — nota second brain.

## Accessibilità (target)
WCAG 2.2 AA: contrasti calcolati in QA (bianco/teal 6.08:1, bianco/teal-scuro
8.42:1, bianco/navy 11.66:1, ink/off-white 17.20:1), focus visibile, target
minimi 44px, `prefers-reduced-motion`, `forced-colors`, skip link, landmark,
badge con testo+colore (mai solo colore).

## Contatti nel prototipo
Placeholder demo etichettati: nessun indirizzo, PEC o telefono reale.
