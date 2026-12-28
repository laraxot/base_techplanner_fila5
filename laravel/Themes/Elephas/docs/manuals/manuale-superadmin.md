# Manuale superadmin — Tema Elephas

## A chi serve
Chi monta e mantiene il tema nel base Laraxot.

## Montaggio (DA VERIFICARE su clone)
1. Convenzione nome pacchetto: ipotesi `laraxot/theme-elephas`.
2. Schema e registrazione `theme.json` nel base.
3. Build asset Vite/Tailwind: entry `resources/css/app.css`, token in
   `resources/css/tokens.css`.
4. Sintassi Folio/Volt delle pagine e namespace traduzioni `theme::theme`.
5. Asset brand: `resources/images/logo.jpg` (elefantino, asset di Marco).

## Regole
- Niente `Http/Controllers`: front office Folio + Volt + Laraxot.
- Token semantici soltanto nei componenti; contrasti AA verificati in QA.
- Docs del tema entro il cap di 100 file .md (conteggio in QA).
- Screenshot manuali ricatturati dall'app reale dopo il montaggio;
  quelli attuali sono del prototipo statico con dati sintetici.
