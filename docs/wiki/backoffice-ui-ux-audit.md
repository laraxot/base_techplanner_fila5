# Lane A — Techplanner back-office UI/UX audit (2026-12-28)

> Metodo BMAD + second brain. Sorgente reale: clone zorin fresco
> `/mnt/nas07/var/www/_bases/base_techplanner_fila5-ratman` HEAD `5504ef11`,
> letto read-only via SSH canonico (`-F ~/.ssh/config` + known_hosts/identity espliciti).
> 2 file dirty preesistenti nel clone (login Two, font css) NON toccati.
> Zero scritture GitHub, zero modifiche al clone. Census grezzi in `census/01..11`.
> Contesto ereditato (report 2026-12-27): manuals 25/27, boot sqlite, Pest 263,
> axe 0 solo su login guest, back office mai verificato visivamente.

## Verdetto

Il back è molto più avanti del "candidate" del 26/12: Filament **5.12.7 già in
composer.lock** (Livewire 4.4.13, PHP 8.4.28) — il residuo "5.12.5→5.12.7" è chiuso
nel lock, resta da provare a schermo. Dashboard reale con widget utili e cliccabili,
tabelle con default Xot solidi (striped, filtri persistenti/deferred, stackedOnMobile,
azioni view/edit/delete scopate da policy: `Modules/Xot/app/Filament/Traits/HasXotTable.php:268-288,377-412`).
I buchi veri: policy Control assente, i18n EN quasi assente, stati vuoti quasi assenti,
un widget orfano, form piatti senza sezioni/helper, icon-button senza tooltip,
nessuna prova WCAG sul back (target 44/focus/contrasto mai misurati).

**Percentuali oneste (solo back-office UI/UX): Sviluppo ~72% / Verificato ~25%.**
Verificato = census statico file:line di questa lane + Pest/axe ereditati (login);
screenshot/axe/screen-reader del back = 0. Nessuna chiusura 100%.

## Census in numeri (census/01,06)

- 20 moduli, 110 Resource totali; TechPlanner: 104 file Filament, 10 Resource,
  6 widget, 42 pagine (incl. duplicati), 1 panel.
- Tabelle TP censite 19 (10 resource + 7 relation manager + base + support):
  filtri in 6/19, `defaultSort` in 2/19, empty state esplicito in **1/19**
  (solo ContactMessagesTable.php:44-45), pagination options mai dichiarate
  (default Xot `getTablePaginated()=true`, HasXotTable.php:~725).
- Form TP 9: sezioni solo in ClientForm (6 riferimenti), `helperText` totale **1**
  (ControlForm.php:85, hardcoded IT), placeholder 0 ovunque.
- Widget TP 6: in dashboard 3 (VerificationOverview, DueDevices, TodayAppointments);
  fuori: ExpiringControls, ClientMap, Coordinates. `canView` in 0/6.
- Lang TP: it 58 file, en 17, de 17, es 9, fr 2. 41 file solo-it (census/09).
- Enum TP 6: **0/6** con `EnumTrait` prototipo Laraxot; 4 con getLabel manuale,
  2 senza HasLabel/HasColor/HasIcon (ContactMessageStatus, ContactOutcome).

## P0 — blocca fiducia/sicurezza UI

1. **ControlResource senza ControlPolicy.** `app/Models/Policies/` elenca 15 policy,
   nessuna `ControlPolicy.php` (census/03); ma EditControl espone DeleteAction
   (`ControlResource/Pages/EditControl.php:18`) e la tabella azioni view/edit/delete
   scopate da `canView/canEdit/canDelete` (HasXotTable.php:377-400). Da provare con
   test negativo: default-deny (controlli inaccessibili = funzione morta) o
   default-allow (buco). Patch già preparata in `25-p0/patches/S1-policy/ControlPolicy.php`:
   landarla con matrice ruolo×azione, poi screenshot negativi. UI onesta solo dopo.
2. **Panel EN con chiavi grezze.** `config/app.php:81-83` locale/fallback default `en`,
   ma `lang/en` TP ha 17 file contro 58 it; `dashboard.php`, `devices.php`,
   `appointments.php`, `controls.php` esistono solo in it (census/09-10) mentre i widget
   li usano (`VerificationOverviewWidget.php:40-59`, `DueDevicesWidget.php:35,44-50`).
   Utente con `users.lang=en` (middleware SetPanelLocaleFromUser, XotBasePanelProvider.php:140)
   vede `techplanner::dashboard.stats.overdue.label` a schermo. Fix: completare en
   almeno per dashboard/devices/appointments/controls + test che ogni chiave usata in
   Filament esista in it+en (guard anti-regressione, non traduzione a memoria).

## P1 — lavoro quotidiano

3. **Stati vuoti assenti.** 18/19 tabelle senza emptyState; default Xot
   `getTableEmptyStateActions()=[]` (HasXotTable.php:610-613) e nessun hook
   heading/description nel trait. Peggio nei widget: DueDevices/TodayAppointments
   vuoti = buona notizia ("nessuna verifica scaduta", "nessun appuntamento oggi")
   ma mostrano il vuoto generico Filament. Tre vuoti distinti (mai-dati / filtri /
   buona-notizia) con testi i18n: patch candidate 03.
4. **ExpiringControlsWidget orfano e muto.** Non in Dashboard.php (solo 3 widget),
   `sort=1` in conflitto con VerificationOverviewWidget sort=1, stat senza
   `->url()` né `->description()` (ExpiringControlsWidget.php:66-77) contro le 4 stat
   cliccabili di VerificationOverview (url filtrati, :44-59): numero non azionabile.
   Cache 900s (:31) = dato stantio senza indicazione; tabella assente → 4 stat a **0
   finto** grigio (:34-37), vietato dalla regola "niente numeri inventati": deve dire
   "da calcolare". Patch candidate 02 (montaggio + url + descrizioni) da decidere:
   controlli ≠ verifiche apparecchi, entrambi servono, ordine urgenze prima.
5. **Form piatti, semantica libera.** Sezioni solo ClientForm; Device/Appointment/
   LegalOffice form = lista campi senza raggruppamento né helper (census/06).
   `ControlForm.php:65-66`: status/result sono TextInput liberi maxLength 100 —
   stato di un controllo normativo digitato a mano = badge/filtri incoerenti;
   servono enum prototipo (HasLabel/Color/Icon + EnumTrait) o Select da valori reali
   censiti in DB, mai inventati. Checklist hardcoded IT :71-85 (label, opzioni
   OK/KO/N/A, addActionLabel, helperText) e MailTemplateForm.php:43,49 label
   hardcoded: uniche 8 occorrenze, patch candidate 01. Riuso: CompanySection
   (enum-driven, CompanySection.php:26-49) è il prototipo buono da estendere
   (Address/Contact section), non da duplicare.
6. **Panel: potenza a metà.** XotBasePanelProvider: brand/colori/logo via
   MetatagData (ApplyMetatagToPanelAction) — verificare che i colori siano Elephas
   teal #006d77 e non default; `globalSearch=false` (:43,117) senza opt-in scopato;
   niente `spa()` (solo XotBaseMainPanelProvider.php:58), niente
   `unsavedChangesAlerts()`, niente databaseNotifications (Notify dietro),
   `maxContentWidth('full')` (:115) = form larghissimi su desktop.
   Dark mode: default Filament attivo, mai provato su badge/stati scadenza.
7. **Icon-button senza nome accessibile dichiarato.** Azioni riga view/edit/delete/
   restore/forceDelete sono `iconButton()` (HasXotTable.php:377-400,
   TechPlannerBaseTable.php:58-59) con tooltip solo su detach (:412) e sulle azioni
   custom ClientsTable.php:242-263. Filament mette aria-label dal label azione
   (da verificare a schermo/screen reader), ma tooltip visivo assente = utenti
   low-literacy devono indovinare le icone, forceDelete incluso. Patch candidate 04.

## P2 — coerenza/qualità

8. **Enum fuori prototipo** (regola Marco 2026-12-23): 0/6 EnumTrait, chiavi
   `techplanner::appointment_status.enums.*` (AppointmentStatusEnum.php:22) invece di
   `<module>::<snake(ClassName)>.values.*`; ContactMessageStatus/ContactOutcome senza
   contratti Filament. Migrazione meccanica con test label/color/icon per valore.
9. **Duplicati e codice commentato.** `Filament/Resources/Pages/{Create,Edit,List,View}Device.php`
   duplicano `DeviceResource/Pages/*` (stessa classe logica, namespace diverso):
   discovery può registrarli entrambi. DevicesRelationManager: 74 righe commentate su
   117 (form/tabella vecchi in docblock, :47-112); AppointmentsRelationManager:54-56
   colonna commentata con label EN hardcoded. Cancellare (git ricorda) o ripristinare.
10. **Tabelle: ordinamento e filtri diseguali.** defaultSort solo ContactMessages
    (created_at desc) e DeviceVerifications; Controls/Devices/Appointments senza
    sort di default = ordine DB arbitrario proprio sulle liste di scadenza.
    Filtri 0 in MailTemplate/PhoneCall/LegalOffice/LegalRepresentative e in tutti i
    relation manager. Colonne: ClientsTable 20 colonne (toggleable ok), Devices 13.
    RecordActions BeforeColumns (HasXotTable) da validare con utenti reali.
11. **Widget senza canView e polling incoerente.** 0/6 canView: chi entra nel panel
    vede conteggi globali (scope ruolo da provare). VerificationOverview polling null
    (:24) bene; Due/Today table widget senza dichiarazione; ClientMap
    `isLazyLoaded=false` (:33) = mappa pesante subito, giustificare o lazy.
12. **Navigazione piatta.** Nessun navigationGroup/Sort/Badge in TP tranne badge
    ContactMessage (ContactMessageResource.php:35); label/gruppo/icona da lang
    (`control.php` navigation group `techplanner`, icon `techplanner-control` custom
    da verificare esista). 10 resource + moduli = sidebar lunga senza gruppi per
    lavoro (Agenda/Clienti/Apparecchi e scadenze/Verifiche/Amministrazione).
13. **AI: semantica buona, rifinitura no.** Confirm/cancel proposte AI:
    requiresConfirmation + visible per stato + icone/colori coerenti
    (AiActionProposalsTable.php:26-48) — prototipo giusto; mancano modalHeading/
    Description che nominino record e conseguenza, e notifica esito nell'azione.
    Completion.php:100,105,144 label EN hardcoded; FineTuning invece i18n+helper
    completo (:89-119): allineare Completion allo stesso standard.

## P3 — rifinitura

14. Commenti: qualità alta (perché, non cosa; HasXotTable esemplare), ma `@see .md`
    quasi assente in TP Filament (1 occorrenza, CompanySection.php:24 verso classe):
    i docblock lunghi (>12 righe: solo CompanySection) vanno in docs/wiki con @see.
15. Date: formati misti `d/m/Y`, `d/m/Y H:i`, `dateTime()` default (MailTemplatesTable.php:26)
    e `H:i` nel giro di oggi (giusto). Uniformare via config, relativo+assoluto sulle scadenze.
16. `placeholder('—')` diffuso bene; manca placeholder/helper sui campi con formato
    (fiscal_code, seriali, coordinate) — da lang, non hardcoded.

## WCAG 2.2 AA — stato onesto

Provato: axe 0 su login guest (ereditato), aria-label mappa (ClientMapWidget.php:198),
stati scadenza colore+testo data (DueDevices badge con data, VerificationOverview
icona+label+descrizione). **Non provato sul back**: target ≥44px (nessun theme
Filament TP/Elephas nel tree; css esistenti solo Two/TwentyOne/Sixteen, census/06),
focus visibile, contrasto badge warning/danger light+dark, screen reader su
icon-button e stat, scala di grigi stati. Gate in `qa-checklist.md`: nessuno di
questi va dichiarato senza misura su app reale con ruoli.

## Patch candidate (patches/, NON applicate, coordinatore sequenziale)

- `01-control-form-i18n.patch` — checklist ControlForm + MailTemplate label via lang it/en.
- `02-expiring-controls-widget.patch` — url filtrati, descrizioni, niente 0 finti, sort.
- `03-empty-states.patch` — hook empty heading/description in HasXotTable + testi TP widget/tabelle chiave.
- `04-icon-button-tooltip.patch` — tooltip i18n su view/edit/delete/restore/forceDelete.
Ogni patch: applicare su clone, Pest mirati + screenshot prima/dopo, un snapshot per unità.

## Second brain

Pagina wiki candidata in `wiki-back-office-ui.md` (da landare in docs/wiki del modulo
rispettando cap 100/10: TechPlanner docs 114 .md già sopra cap, consolidare prima).

— Rat-Man 🐀
