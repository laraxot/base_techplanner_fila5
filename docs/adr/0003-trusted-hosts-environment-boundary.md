---
title: "ADR — confine ambientale degli host attendibili"
type: decision
status: accepted
created: 2026-12-10
updated: 2026-12-10
decision-makers: [team Laraxot]
tags: [security, http, trusted-hosts, development]
qmd: "TrustHosts host header injection APP_ENV APP_URL development production canonical url"
---

# Confine ambientale degli host attendibili

## Contesto

L'applicazione abilita `trustHosts()` in `bootstrap/app.php`. In produzione
Laravel costruisce la whitelist dall'host di `APP_URL`; una richiesta LAN con
`Host: 192.168.1.40:8000` e `APP_URL=http://techplanner.local` viene quindi
rifiutata con `Untrusted Host` e convertita in HTTP 400 prima del routing.

## Driver della decisione

- impedire Host-header injection e URL canonici costruiti da host arbitrari;
- consentire lo sviluppo via IP LAN senza inserire IP privati nel codice;
- mantenere `APP_URL` come sorgente degli URL canonici in produzione;
- rendere il comportamento riproducibile al riavvio del processo PHP.

## Alternative considerate

- rimuovere `trustHosts()`: scartata, riapre il vettore di sicurezza;
- aggiungere `192.168.1.40` nel codice: scartata, lega la produzione a un IP
  privato e non risolve il problema degli host per ambiente;
- usare l'IP come `APP_URL`: possibile, ma altera canonical, sitemap e link;
- usare `APP_ENV=local` per il server di sviluppo: scelta adottata.

## Decisione

`trustHosts()` resta attivo nel codice. Il server di sviluppo LAN deve essere
avviato con `APP_ENV=local`; ogni processo già in esecuzione deve essere
riavviato, perché conserva l'ambiente ricevuto all'avvio. In produzione,
`APP_URL` deve essere il dominio pubblico reale e gli alias devono essere
dichiarati esplicitamente tramite la configurazione degli host attendibili.

## Conseguenze

- Positiva: l'IP LAN funziona in sviluppo senza indebolire la produzione.
- Positiva: i redirect canonici restano basati sul dominio configurato.
- Negativa: un vecchio processo PHP può continuare a restituire 400 finché non
  viene riavviato.
- Negativa: `APP_ENV=local` disabilita altre protezioni e non va usato in
  produzione.

## Verifica

Con `APP_ENV=local`, dopo il riavvio di `artisan serve` su `192.168.1.40:8000`:

```text
GET /    -> 302 verso /it
GET /it  -> 200
GET /up  -> 200
```

Con il processo precedente (`APP_ENV=production`) la stessa richiesta produceva
`SuspiciousOperationException: Untrusted Host "192.168.1.40"` e HTTP 400.
