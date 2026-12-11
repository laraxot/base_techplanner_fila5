---
id: gdpr-security-evidence-matrix
title: "Matrice evidenze di sicurezza per l'offerta (REQ-33)"
issue: "https://github.com/laraxot/module_quaeris_fila5/issues/112"
status: "evidence-draft"
date: 2026-12-11
---

# Matrice evidenze di sicurezza — dichiarabile / non dichiarabile / da fare

REQ-33 chiede «sistemi di sicurezza coerenti con le migliori pratiche» e non nomina
cifratura a riposo, WAF, penetration test, ISO 27001, SOC 2: li nomina la checklist.
Regola (discussione #108): si dichiara solo ciò che il repo prova o che il fornitore
attesta per iscritto; il resto è «da fare» o tace. Una voce dichiarata e falsa è peggio
di una voce assente.

## Matrice (stato misurato 2026-12-11)

| Voce | Dichiarabile | Evidenza |
|---|---|---|
| TLS in transito | **da attestare** | Nell'app non si vede: dipende da terminazione/hosting. Chiedere conferma scritta (vedi template sotto). |
| Cifratura a riposo DB/disco/backup | **da attestare** | Non visibile dal repo; dipende da hosting e piano backup (#73/#105). |
| Cifratura applicativa puntuale | **sì, circoscritta** | `Crypt::encrypt` solo in `Modules/Gdpr/app/Models/Event.php:178` (`payload`) e `:207` (`ip`). Nessun altro campo di dominio è cifrato dall'applicazione. |
| Header CSP/HSTS | **sì, con riserva** | `SecurityHeadersMiddleware` registrato: API in `laravel/bootstrap/app.php:33`, pannelli in `XotBasePanelProvider.php:134`. La verifica nel browser e la prova in produzione restano in #76: finché non è chiusa, in offerta si dice «header configurati», non «verificati». |
| WAF | **non dichiarabile** | Nessuna riga in codice/config/rotte: promessa del fornitore di hosting o lavoro da fare. |
| Penetration test periodici | **non dichiarabile** | Nessuna evidenza in repo. Da fare se la gara lo richiede davvero (decisione, non default). |
| Certificazioni hosting (ISO 27001, SOC 2…) | **da attestare** | Esistono come parole in documenti di roadmap: valgono solo le attestazioni del fornitore. |
| Certificazioni nostre | **non dichiarabile** | Come sopra: finché non esistono, non si dichiarano. |
| Password policy | **sì** | Policy attiva forte (min 8, maiuscole/minuscole/numeri/simboli, password non compromesse, scadenza 60 giorni provata per esecuzione in `PasswordExpiryFlowTest`). Dettaglio in #76. |
| Throttle login/API | **sì** | Filament rateLimit su login/reset/registrazione; limiter API Quaeris per client OAuth (`GetRateLimitKeyAction`, #162). |

## Domanda GDPR aperta (un solo punto, #112 ultimo bullet)

`Modules/Gdpr/app/Models/Event.php` è l'unico punto che cifra: sono esenti gli altri campi
con dati personali (recapiti dei contatti, token) in chiaro nel database. Se il GDPR
imponga cifratura applicativa anche lì è una decisione del DPO/titolare, non un fix di
questa issue: va posta una volta sola, con esito scritto, prima di dichiarare qualsiasi
cifratura oltre i due campi di `Event`.

## Template — richiesta formale al fornitore di hosting

Oggetto: attestazioni di sicurezza per offerta gara Viveracqua (programma piattaforma).

> In relazione alla piattaforma ospitata presso la vostra infrastruttura, ai fini della
> risposta alla gara Viveracqua Vi chiediamo conferma scritta, con riferimento all'ambiente
> di produzione e, ove esistente, di staging:
>
> 1. **TLS in transito**: versione minima e cifrari supportati; dove avviene la
>    terminazione TLS; eventuale HSTS forzato a livello di edge.
> 2. **Cifratura a riposo**: database, dischi/volume e backup (algoritmo e gestione chiavi);
>    regione di conservazione dei dati e dei backup.
> 3. **WAF**: presenza, modalità (rilevamento/blocco), copertura delle rotte applicative.
> 4. **Penetration test**: esiti degli ultimi test sull'infrastruttura ospitante e cadenza.
> 5. **Certificazioni**: ISO/IEC 27001, SOC 2 o equivalenti vigenti, con ente certificatore e
>    data di emissione; elenco dei sub-processor coinvolti nel trattamento.
> 6. **Schermatura e monitoraggio**: rilevamento intrusioni/log applicativi e tempi di
>    notifica in caso di incidente (#105, #166, #167).
>
> La risposta scritta (non una pagina di marketing) verrà allegata alla documentazione di
> gara come evidenza. In mancanza di un punto, Vi chiediamo di dichiararlo esplicitamente:
> una voce assente è negoziabile, una voce falsa no.

## Cosa resta da fare

- Inviare la richiesta, archiviare la risposta scritta e allineare questa matrice e lo
  stato REQ-33 in `docs/contracts/002-matrice-requisiti-gara.md`.
- Chiudere la verifica browser CSP/HSTS con #76 (test verdi + giro di prova).
- Decisione DPO sulla cifratura applicativa oltre `Event` (punto sopra).
- Aprire issue di codice solo per le voci «da fare» che la gara richiede davvero.
