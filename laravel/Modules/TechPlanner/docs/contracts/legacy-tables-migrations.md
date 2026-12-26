---
title: "Contratto di framework — migrazioni che allineano le tabelle legacy"
type: framework-contract
contract: "Modules/TechPlanner/database/migrations"
module: TechPlanner
status: active
created: 2026-12-26
updated: 2026-12-26
qmd: "TechPlanner migrazioni tabelle legacy device_verifications medical_directors colonne mancanti tableUpdate dati sacri"
---

# Migrazioni che allineano le tabelle legacy

Un ambiente può avere `device_verifications` o `medical_directors` nella forma vecchia: `tableCreate()` non tocca una
tabella esistente, quindi le colonne nuove arrivano da una seconda migrazione con `tableUpdate()`, sempre nullable e senza
togliere nulla (dati sacri). Coppie di migrazioni: `2026_11_05_220010_create_device_verifications_table.php` +
`2026_12_10_000001_align_device_verifications_schema.php`; `2026_11_05_220020_create_medical_directors_table.php` +
`2026_12_10_000002_align_medical_directors_schema.php`. Scritto il 2026-12-26 dai test
`tests/Feature/DeviceVerificationsLegacyTableTest.php` e `tests/Feature/MedicalDirectorsLegacyTableTest.php`.

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| TECHPLANNER-DEVICE-VERIFICATIONS-LEGACY-INV-1 | La migrazione aggiunge le colonne mancanti a una `device_verifications` già esistente. | `TECHPLANNER-DEVICE-VERIFICATIONS-LEGACY-INV-1` |
| TECHPLANNER-DEVICE-VERIFICATIONS-LEGACY-INV-2 | Non toglie mai una colonna né una riga della tabella esistente. | `TECHPLANNER-DEVICE-VERIFICATIONS-LEGACY-INV-2` |
| TECHPLANNER-DEVICE-VERIFICATIONS-LEGACY-INV-3 | Può girare due volte sulla stessa tabella. | `TECHPLANNER-DEVICE-VERIFICATIONS-LEGACY-INV-3` |
| TECHPLANNER-DEVICE-VERIFICATIONS-LEGACY-INV-4 | La query dei dispositivi in scadenza della dashboard (`DueDevicesWidget`) gira sulla tabella legacy migrata. | `TECHPLANNER-DEVICE-VERIFICATIONS-LEGACY-INV-4` |
| TECHPLANNER-MEDICAL-DIRECTORS-LEGACY-INV-1 | La migrazione aggiunge le colonne mancanti a una `medical_directors` già esistente. | `TECHPLANNER-MEDICAL-DIRECTORS-LEGACY-INV-1` |
| TECHPLANNER-MEDICAL-DIRECTORS-LEGACY-INV-2 | Non toglie mai una colonna né una riga della tabella esistente. | `TECHPLANNER-MEDICAL-DIRECTORS-LEGACY-INV-2` |
| TECHPLANNER-MEDICAL-DIRECTORS-LEGACY-INV-3 | Può girare due volte sulla stessa tabella. | `TECHPLANNER-MEDICAL-DIRECTORS-LEGACY-INV-3` |
| TECHPLANNER-MEDICAL-DIRECTORS-LEGACY-INV-4 | Un medico autorizzato si salva con tutti i campi del form. | `TECHPLANNER-MEDICAL-DIRECTORS-LEGACY-INV-4` |
