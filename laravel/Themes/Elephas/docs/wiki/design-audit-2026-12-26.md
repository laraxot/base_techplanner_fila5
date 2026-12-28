# Design audit Elephas 2026-12-26 (BMAD + second brain)

Fonti criteri (solo criteri, nessuna installazione/esecuzione): UI/UX Pro Max
(MIT), Taste Skill (MIT), Impeccable (Apache-2.0). Gerarchia: brand
sottana.com (teal #006d77 + elefantino) > Laraxot > WCAG 2.2 AA > anti-slop
> cataloghi generici.

Fix applicati allo scaffold: focus visibile su scuro, target footer 44px,
tabella mobile con affordance e prima colonna sticky, header mobile 2 righe,
pagine Blade allineate al prototipo (filtri, sintesi scadenze, scheda),
stringhe in lang/it/theme.php, slot card senza p annidati, hero 2 colonne con
prossime scadenze, stati form, time datetime, skip-link con target.

Misure prototipo locale: axe 0 violazioni (3 pagine), Lighthouse
100/100/100/100 home+agenda mobile+desktop, overflowX 0 su 15 combinazioni,
target <44px 0 @375. Prototipo statico: non predice app Laravel/Vite.

Percentuali: prototipo Sviluppo 95 / Verificato 90; scaffold 90 / 10;
front app reale n.m. / 0 finche mount Vite/Folio/Volt non provato su clone.
Back Filament: target 5.12.7 se stack regge, altrimenti gradini ufficiali;
audit locale nel pacchetto 24-design-audit (base Techplanner).

— Rat-Man
