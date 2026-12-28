# Tema Elephas — nota second brain

## Decisione
Front office Techplanner con brand Sottana Service, struttura ispirata a
sottana.com: header chiaro logo+nav+CTA, hero ampio, card servizi a griglia,
sezioni alternate, footer teal scuro.

## Brand
Off-white `#f7f7f7`, ink `#141414`, teal `#006d77` (bianco sopra: 6.08:1),
teal scuro `#00565e` (8.42:1), navy `#0b3b5e` secondario (11.66:1).
Logo elefantino linea nera: asset brand di Marco
(`~/workspace/studio-sottana/logo-profilo.jpg`), copiato in
`resources/images/logo.jpg` e nel prototipo.

## Confini
- Scaffold locale plausibile Laraxot; nome pacchetto, `theme.json`, build e
  sintassi Volt/Folio **DA VERIFICARE su clone**.
- Niente Controllers; contatti solo placeholder demo etichettati.
- Verificato app = 0% finché non gira su clone con collaudo reale.

## Verifica G8 (2026-12-28, clone fresco base dev)
- Montato come tree regolare `laravel/Themes/Elephas` + symlink
  `public_html/themes/Elephas -> ../../laravel/Themes/Elephas/public`
  (come Two/Sixteen). `pub_theme=Elephas` in `config/localhost/xra.php`.
- Namespace runtime: traduzioni/componenti `pub_theme::` (CmsServiceProvider),
  non `theme::`/`elephas::`. Layouts `components/layouts/{app,guest,auth,base,main}`
  richiesti dalle pagine modulo (auth Volt): senza, login 500 su layout UI.
- Build Vite tema OK, manifest+asset in `public/` (tracciati come Two).
- Guest IT/EN home/agenda/scheda 200, login 200, login demo admin/cittadino OK,
  admin MFA setup, cittadino negato su /admin. Axe 0 violazioni (home/agenda/login),
  Lighthouse home 100/100/100/100. Screenshot reali in workspace Rat-Man
  `hidden_files/2026-12-28/screenshots-g8/`.
- Residui: logo binario `logo.jpg` assente (header usa SVG elefantino inline,
  favicon da landare); dati pagine sintetici, non collegati a TechPlanner;
  MenuSeeder Cms rotto (factory Sushi, colonna name assente).
