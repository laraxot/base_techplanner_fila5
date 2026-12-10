---
title: "Overflow history (ceiling 100)"
type: digest
status: active
qmd: "digest ceiling 100 overflow-history"
---

# Overflow history (ceiling 100)

Overflow force-cap: 4 file oltre target 100.

### `contracts/INDEX.md` — User behavioral contract index

title: "INDEX contratti — User"
type: index
module: User
status: active
created: 2026-11-27
updated: 2026-11-27
qmd: "user contracts index machine readable"
---

# User behavioral contract index

Inventario machine-readable dei contratti di comportamento del modulo **User**.
Ogni file `type: contract` in questa cartella e' elencato qui; la tabella di lavoro
e le coperture dei group Pest sono in [index.md](index.md).

## Contratti

- [analyze-socialite-email-domain-action](analyze-socialite-email-domain-action.md)
- [authentication-log-query-action](authentication-log-query-action.md)
- [build-active-user-provider-action](build-active-user-provider-action.md)

### `contracts/index.md` — Indice operativo dei contratti — User


# Indice operativo dei contratti — User

Registro dei 78 contratti `type: contract` presenti in questa cartella (ADR 0012 di Xot). Ogni file ha le sei sezioni
canoniche (`Input`, `Output`, `Invarianti`, `Effetti collaterali`, `Errori`, `Non fa`) e il marker `action:`; la classe
implementatrice rimanda al file con `@contract docs/contracts/<file>.md`. Copertura = invarianti il cui group Pest
esiste davvero in `tests/` del modulo (conteggio del 2026-11-27). Comandi da `laravel/`; un gruppo = una promessa:
`vendor/bin/pest Modules/User/tests --group=<ID>`.

## Accesso social e provider OAuth

| Operazione | Contratto | Classe | Invarianti | Copertura | Comando di esempio |
|---|---|---|---|---|---|
| AnalyzeSocialiteEmailDomainAction | [analyze-socialite-email-domain-action.md](analyze-socia

### `manuals/README.md` — Manuali utente — modulo User


# Manuali utente — modulo User

Manuali per figura, in italiano, con screenshot reali dell'istanza di
prova (`assets/`, metadati in `../screenshots.json`). Le pagine pubbliche
del frontoffice finale appartengono al tema ospitante: i manuali qui
documentano le capacità del modulo e le schermate del pannello
`/user/admin`.

| Manuale | Pubblico | Contenuto |
|---|---|---|
| [manuale-utente-frontoffice.md](./manuale-utente-frontoffice.md) | Cittadino / utente finale | Registrazione, accesso, recupero password, verifica email, dispositivi e cronologia accessi lato self-service |
| [manuale-admin.md](./manuale-admin.md) | Amministratore di tenant | Lavoro quotidiano nel pannello: utenti, ruoli, permessi, team, tenant, audit |
| [manuale-super-admin.md](./manuale-super-admin.md) | Super admin /

### `wiki/topics/index.md` — Topic index


# Topic index

Sintesi automatica di 3 documenti (chiave `index`).

## Indice degli ADR — User

_Fonte: `adr/index.md`_

# Indice degli ADR — User

| ADR | Stato | Perché | Conferma |
|---|---|---|---|
| [0001-auth-submission-throttle-before-validation](0001-auth-submission-throttle-before-validation.md) | accepted | Registrazione e recupero password contano ogni invio per IP ed email, prima di validare; chiavi hashate. | Sì: `--group=USER-AUTH-THROTTLE-INV-1..4`; l'ordine nei widget è solo revisione |
| [0002-authentication-log-never-breaks-login](0002-authentication-log-never-breaks-login.md) | accepted | Il registro degli accessi sta sulla connessione `user`; tabella o connessione assenti sono un warning, mai un 500. | Parziale: test source-level, group `USER-AUTHLOG-INV-1`, `-3`; il r
