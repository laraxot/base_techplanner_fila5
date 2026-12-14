---
title: "«Seleziona tutti tranne …» nell'invio notifiche in blocco"
type: story
module: Notify
status: done
updated: 2026-12-14
issue: 434
---

# «Seleziona tutti tranne …» nell'invio notifiche in blocco

## Richiesta (Marco, 14/12/2026)

«Devo poter selezionare tutti e poi deselezionare uno, ad esempio tutti tranne il #927.»

## Analisi

- Filament v5 gestisce già «seleziona tutti» + spunte tolte: con `isTrackingDeselectedTableRecords` la query dei
  selezionati diventa «tutti i filtrati tranne i deselezionati» (`getSelectedTableRecordsQuery`, `whereKeyNot`).
  Verificato sulla lista clienti: 607 → 606 togliendo #927.
- Il limite è l'uso reale: per **trovare** #927 fra centinaia di righe si cerca o si filtra, e ogni ricerca/filtro
  chiama `deselectAllTableRecords()`. Non si disattiva: `canTrackDeselectedRecords()` richiede
  `deselectAllRecordsWhenFiltered`. Restava solo sfogliare le pagine a caccia della riga.

## Decisione

Campo **«Escludi»** nel modale di `SendRecordsNotificationBulkAction`: multiplo, cercabile, opzioni `#chiave · titolo`
dei soli record selezionati (si cerca per numero o per nome), `live`, con testo d'aiuto «Riceveranno la notifica N dei M
selezionati». Flusso: seleziona tutti → Invia notifiche → scrivi 927 → togli → invia. Le spunte tolte a mano nella
tabella continuano a valere. L'esclusione sta in `withoutExcludedRecords()` (statico, testato); `SendRecordsNotificationAction`
e il suo contratto non cambiano. Codice neutro: vale per ogni tabella che usa l'action, non solo per i clienti.

Scartato: filtro «Escludi» sulla tabella (va messo *prima* di selezionare, contro il modello mentale «tutti, poi tolgo»);
`deselectAllRecordsWhenFiltered(false)` (spegne il tracciamento dei deselezionati: peggio).

## Verifica

- `Modules/Notify/tests/Unit/Filament/Actions/SendRecordsNotificationBulkActionTest.php`: campo multiplo cercabile;
  esclusione con chiave stringa dal select, nessuna esclusione, chiave assente.
- Smoke Livewire in sola lettura su `ListClients` (nessun invio): 607 opzioni, `#927 · …` presente, aiuto
  «Riceveranno la notifica 606 dei 607 selezionati» con #927 escluso.
