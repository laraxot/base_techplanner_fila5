<p align="center">
  <strong>Sixteen</strong><br>
  <sub>Tema front-office per applicazioni civiche, con design system PA e stack Tailwind</sub>
</p>

<p align="center">
  <img src="https://img.shields.io/badge/PHP-%3E%3D8.4-777BB4?logo=php&logoColor=white" alt="PHP >= 8.4">
  <img src="https://img.shields.io/badge/Laravel-13-FF2D20?logo=laravel&logoColor=white" alt="Laravel 13">
  <img src="https://img.shields.io/badge/Filament-5-ffab00" alt="Filament 5">
  <img src="https://img.shields.io/badge/license-MIT-yellow.svg" alt="MIT">
  <img src="https://img.shields.io/badge/PRs-welcome-brightgreen.svg" alt="PRs welcome">
</p>

**Sixteen** è un pacchetto Composer autonomo (`laraxot/theme_sixteen_fila5`) che fornisce il tema del front office pubblico per applicazioni civiche. È pensato per contesti di PA e per enti locali: l'applicazione ospitante fornisce contenuti, configurazione del tenant e integrazioni di dominio, mentre il tema gestisce layout, componenti e presentazione.

## Cosa fa

- **Tema front-office completo**: pagine Blade/Folio, layout, componenti UI e sezioni riutilizzabili per il portale pubblico.
- **Design system PA**: resa ispirata alle Linee Guida di Design per i Servizi Digitali della Pubblica Amministrazione (Design Comuni), con componenti `design-comuni`, `agid` e `bootstrap-italia`.
- **Stack frontend**: Tailwind CSS, Alpine.js, Lit e DaisyUI/Flowbite, con bundle Vite dedicati (incluso `map-lit` per le mappe).
- **Internazionale**: cataloghi di traduzione `it`, `en`, `de` ed `es`.
- **Integrazione moduli**: compone le viste fornite dai moduli dell'applicazione ospitante senza possedere logica di dominio.
- **Asset Vite**: build degli asset in `public/` del pacchetto (`npm run build`), serviti dall'applicazione ospitante.

## Installazione

Il tema è installato come dipendenza Composer nell'applicazione ospitante:

```bash
composer require laraxot/theme_sixteen_fila5
```

Poi si attiva il tema nella configurazione dell'applicazione e si compilano gli asset:

```bash
npm install
npm run build   # in directory del tema; output in public/
npm run dev     # sviluppo con hot reload
npm test        # test Jest
```

## Storia del pacchetto

Sixteen è il tema front-office di riferimento della famiglia Laraxot e la base da cui è nato **Civic** (`laraxot/theme_civic_fila5`), un tema autonomo evoluto per i contesti Italia e Malta. I due pacchetti sono indipendenti: questo repository non dipende da Civic né da alcun progetto ospitante specifico.

## Documentazione

- [Guida tecnica e indice della documentazione](docs/README.md)
- [Panoramica in inglese](docs/readme-en.md)
- [Indice operativo](docs/00-INDEX.md)
- [Decisioni architetturali (ADR)](docs/adr/README.md)
- [Contratti delle azioni](docs/contracts/README.md)

## Sviluppo e contributi

- Lavoro sul branch **`dev`**; i commit seguono [Conventional Commits](https://www.conventionalcommits.org/) e citano sempre il numero dell'issue GitHub (`#N`) nel titolo o nel corpo.
- Le modifiche vanno verificate con i test del tema nel contesto dell'applicazione ospitante (Jest, test Pest/PHPUnit e smoke test disponibili in `package.json` e `tests/`).
- Le pull request sono benvenute.

**Licenza:** [MIT](LICENSE)
