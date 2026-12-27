---
title: "Documentazione del progetto TechPlanner (sottana.com)"
type: index
status: active
updated: 2026-12-26
qmd: "docs radice indice techplanner sottana.com cartelle architettura regole filament phpstan qualita deployment git report moduli temi"
---

# TechPlanner Laravel Application Documentation

## Indice della documentazione

Riordinata il 2026-12-26 (story [0019](stories/0019-porta-tutto-al-top.story.md), issue #446): i file sciolti
della radice sono stati spostati per argomento con `git mv` e nomi kebab-case, senza cambiarne il contenuto
salvo i link. Ogni cartella ha il suo `README.md` con l'elenco dei file.

### Punti d'ingresso

- [manuale-utente-techplanner.md](manuale-utente-techplanner.md) — manuale d'uso (bozza)
- [memento.md](memento.md) — promemoria della struttura del progetto
- [changelog.md](changelog.md) — changelog
- Documentazione di ogni modulo e tema: `laravel/Modules/<Modulo>/docs/`, `laravel/Themes/<Tema>/docs/`

### Per argomento

| Cartella | Contenuto |
|---|---|
| [architecture/](architecture/README.md) | Architettura, multi-tenant, classi base, regole ed errori XotBase |
| [rules/](rules/README.md) | Regole di sviluppo storiche (molte sovrapposte; la fonte corrente e' `AGENTS.md`) |
| [filament/](filament/README.md) | Filament: resource, colonne, form, navigazione, widget, upgrade v4 |
| [development/](development/README.md) | Testing, cast dei modelli, note di sviluppo |
| [modules/](modules/README.md) | Indici e documenti trasversali sui moduli |
| [themes/](themes/README.md) | Componenti dei temi, `pub_theme::`, risoluzione delle view |
| [phpstan/](phpstan/README.md) | Report delle campagne PHPStan (storici) |
| [quality/](quality/README.md) | Report di qualita' del codice (storici) |
| [deployment/](deployment/README.md) | Ambienti, deployment, SSL, server |
| [git/](git/README.md) | Conflitti git, Git LFS, oggetti dei repository |
| [session-reports/](session-reports/README.md) | Report di sessione (storici) |
| [documentation/](documentation/README.md) | Standard e indici storici della documentazione |
| [project/](project/README.md) | Panoramica, piano, milestone GitHub, server MCP |
| [seo/](seo/README.md) | Parole chiave, posizionamento, URL PageSpeed |
| [array-parameters-census/](array-parameters-census/README.md) | Censimento dei metodi con parametri `array` |

### Governance e lavoro in corso

| Cartella | Contenuto |
|---|---|
| [adr/](adr/README.md) | Decisioni architetturali del progetto |
| [contracts/](contracts/README.md) | Contratti del progetto |
| [stories/](stories/) | Story BMAD numerate (`NNNN-slug.story.md`) |
| [audits/](audits/) | Audit: Pest per modulo, audit completo del progetto, ownership della wiki condivisa |
| [audit/](audit/README.md) | Audit TechPlanner del 2026-11-05 |
| [bmad/](bmad/) | Story e incidenti BMAD |
| [wiki/](wiki/index.md) | Second brain: link alla wiki di `bashscripts` |
| [chat/](chat/) | Archivio in sola lettura (dal 2026-10-27) |

### Altre cartelle (non riordinate in questo passaggio)

`bug-fixes/`, `critical_fixes/`, `critical_rules/`, `fixes/`, `git-conflict-resolution/`, `git-conflicts/`,
`handoff/`, `migration/`, `patterns/`, `research/`, `shared/`, `updates/`, `_DOCS_TEMPLATE/`.
`project_docs/` e `refactored/` contengono in gran parte copie di file che stavano in radice: vanno
confrontate e unite prima di decidere cosa tenere.

### Copie in attesa di decisione

Questi cinque file in radice sono copie (identiche, o con soli percorsi assoluti e spazi diversi) di file con lo
stesso nome in [filament/](filament/README.md); hanno `status: superseded` nel frontmatter. Non sono stati
cancellati: serve l'ok di Marco.

- [filament-column-implementation-critical-errors.md](filament/filament-column-implementation-critical-errors.md)
- [filament-contact-columns-best-practices.md](filament/filament-contact-columns-best-practices.md)
- [filament-provider-rules.md](filament/filament-provider-rules.md)
- [filament-viewcolumn-vs-textcolumn-patterns.md](filament/filament-viewcolumn-vs-textcolumn-patterns.md)
- [filament-widgets-vs-livewire-critical-error.md](filament/filament-widgets-vs-livewire-critical-error.md)


## Project Overview

This is a comprehensive Laravel application built using a modular architecture with Filament for admin interfaces and multi-tenant support.

## 🚨 CRITICAL DEVELOPMENT RULES - READ FIRST

### 1. XotBase/LangBase Extension Rule (MANDATORY)
**NEVER extend Filament classes directly. ALWAYS extend XotBase OR LangBase abstract classes.**

⚠️ **CRITICAL**: Check if module is multilingual FIRST!

```php
// ❌ WRONG
use Filament\Resources\Pages\ListRecords;
class MyPage extends ListRecords { }

// ✅ FOR NON-MULTILINGUAL MODULES
use Modules\Xot\Filament\Resources\Pages\XotBaseListRecords;
class MyPage extends XotBaseListRecords { }

// ✅ FOR MULTILINGUAL MODULES (Cms, Blog, News)
use Modules\Lang\Filament\Resources\Pages\LangBaseListRecords;
class MyPage extends LangBaseListRecords { }
```

### 2. Method Signature Rule (CRITICAL)
**ALWAYS match parent/trait method signatures exactly - static vs non-static matters!**

### 3. Abstract Method Rule
**ALL abstract methods from parent classes and traits MUST be implemented.**

## Architecture

### Modular Structure
The application is built using Nwidart Laravel Modules package with the following modules:

#### Core Modules
- **Xot**: Core module providing base classes and shared functionality
- **User**: User management and authentication
- **Tenant**: Multi-tenant support and data isolation
- **Lang**: Internationalization and language management

#### Business Logic Modules
- **TechPlanner**: Main business logic module
- **Employee**: Employee management features
- **Chart**: Data visualization and reporting
- **Activity**: Activity logging and tracking
- **Job**: Background job management

#### Support Modules
- **UI**: User interface components and Filament customizations
- **Geo**: Geographic functionality and location services
- **Media**: File and media management
- **Notify**: Notification and email systems
- **Cms**: Content management system
- **Gdpr**: GDPR compliance features

### Key Technologies

- **Laravel 11**: PHP framework with modern features
- **Filament 3**: Modern admin interface builder
- **Livewire**: Dynamic frontend components
- **Multi-tenancy**: Isolated data per tenant using spatie/multitenancy
- **Sushi Models**: In-memory Eloquent models from JSON files
- **Spatie Packages**: Laravel permissions, media library, model states

## Development Guidelines

### Code Quality Standards
- Follow PSR-12 coding standards
- Use PHPStan level 10 for static analysis
- Implement proper type hints and return types
- Use strict typing (`declare(strict_types=1)`)
- Write comprehensive tests using Pest

### Translation Standards
- **Always implement missing keys in all three languages** (Italian, English, German)
- **Never mix different languages** in a single translation
- **Use consistent terminology** throughout the system
- **For file upload fields**: placeholder should indicate the action (e.g., "Upload Invoice") NOT the content

### File and Folder Structure
- **In docs folders**: use only lowercase characters, exception README.md
- **In Blade templates**: use `@lang` instead of `@trans`
- Each module follows consistent structure with app/, docs/, tests/, etc.

## Getting Started

### Prerequisites
- PHP 8.2+
- Composer
- Node.js & npm
- MySQL/PostgreSQL database
- Redis (optional, for caching)

### Installation
1. Clone the repository
2. Run `composer install`
3. Run `npm install`
4. Copy `.env.example` to `.env` and configure
5. Run migrations: `php artisan migrate`
6. Seed database: `php artisan db:seed`
7. Generate key: `php artisan key:generate`

### Development Commands
- `php artisan serve` - Start development server
- `npm run dev` - Start asset compilation with Vite
- `php artisan test` - Run Pest test suite
- `vendor/bin/phpstan analyse` - Run PHPStan static analysis
- `php artisan module:make-command CommandName ModuleName` - Create new module command

### Deployment e validazione (sottana.net)
- Sito in produzione: https://sottana.net
- Push su branch `master` attiva l’auto-deploy
- Dopo modifiche: verificare su produzione le pagine coinvolte (es. [deployment-and-validation.md](deployment/deployment-and-validation.md))

## 🔍 Pre-Implementation Checklist

**Before ANY Filament implementation:**

### Critical Checks
- [ ] Read [`claude-code-rules.md`](./claude-code-rules.md)
- [ ] **🚨 MULTILINGUAL CHECK**: Is the module multilingual? (Use LangBase* if yes, XotBase* if no)
- [ ] Verify XotBase class exists for the Filament class you need
- [ ] Check abstract methods that need implementation
- [ ] Verify method signatures match parent/trait exactly

### Implementation Checks
- [ ] Using XotBase class instead of direct Filament class
- [ ] All abstract methods implemented
- [ ] Method signatures match (especially static vs non-static)
- [ ] No PHP fatal errors when loading page

### Quality Checks
- [ ] Page loads successfully
- [ ] Functionality works as expected
- [ ] Caches cleared if needed
- [ ] New errors documented if encountered

## Testing

The application uses Pest for testing with comprehensive coverage:

### Test Structure
- **Unit Tests**: Models, services, and actions
- **Feature Tests**: HTTP endpoints and workflows
- **Integration Tests**: Module interactions
- **Browser Tests**: End-to-end user flows

### Running Tests
```bash
# Run all tests
php artisan test

# Run specific module tests
php artisan test --filter="User"

# Run with coverage
php artisan test --coverage
```

## 📚 Documentation Structure (storica)

> Struttura scritta prima del riordino: molte cartelle e file citati qui sotto non esistono nel repository
> (verificato il 2026-12-26). L'indice corrente e' [Indice della documentazione](#indice-della-documentazione).

### 🏛️ Core Concepts (Start Here)
- [`PROJECT_ARCHITECTURE_OVERVIEW.md`](./PROJECT_ARCHITECTURE_OVERVIEW.md) - A comprehensive overview of the entire project architecture, including the modular design, multi-tenancy, and key technologies.
- [`MODULES_OVERVIEW.md`](./MODULES_OVERVIEW.md) - A high-level summary of the purpose and role of each module in the application.

### 🚨 Essential Documentation (READ FIRST)
- [`claude-code-rules.md`](./claude-code-rules.md) - **CRITICAL**: Essential development rules that must never be broken
- [`xotbase-extension-rules.md`](./xotbase-extension-rules.md) - Quick reference for XotBase/LangBase extension patterns

### 🏗️ Architecture Documentation
- [`architecture/`](./architecture/) - System architecture, design patterns, and extension rules
  - [`filament-extension-rules.md`](./architecture/filament-extension-rules.md) - Complete Filament extension patterns
  - [`module-icons-system.md`](./architecture/module-icons-system.md) - Module icon system documentation
  - [`module-namespaces.md`](./architecture/module-namespaces.md) - Module namespace conventions
  - [`filament_widget_vs_livewire_critical_rule.md`](./architecture/filament_widget_vs_livewire_critical_rule.md) - Widget vs Livewire usage rules

### 🛡️ Error Prevention Documentation
- [`error-prevention/`](./error-prevention/) - Critical error pattern analysis and prevention strategies
  - [`filament-xotbase-patterns.md`](./error-prevention/filament-xotbase-patterns.md) - XotBase implementation patterns
  - [`xotbase-resource-rules.md`](./error-prevention/xotbase-resource-rules.md) - XotBase resource-specific rules
  - [`method-signature-errors.md`](./error-prevention/method-signature-errors.md) - Method signature error prevention
  - [`complete-xotbase-abstract-methods.md`](./error-prevention/complete-xotbase-abstract-methods.md) - Abstract method requirements
  - [`multilingual-pattern-analysis.md`](./error-prevention/multilingual-pattern-analysis.md) - Multilingual module analysis
  - [`multilingual-detection-commands.md`](./error-prevention/multilingual-detection-commands.md) - Commands for multilingual detection
  - [`lessons-learned-fatalerror-prevention.md`](./error-prevention/lessons-learned-fatalerror-prevention.md) - Fatal error prevention lessons

### 🎯 Development Patterns
- [`patterns/`](./patterns/) - Reusable code patterns and best practices
  - [`actions.md`](./patterns/actions.md) - Action implementation patterns
  - [`queueable-actions.md`](./patterns/queueable-actions.md) - Queueable action patterns
  - [`language-file-patterns.md`](./patterns/language-file-patterns.md) - Translation file patterns
  - [`module-config-patterns.md`](./patterns/module-config-patterns.md) - Module configuration patterns
  - [`filament-composite-columns-best-practices.md`](./patterns/filament-composite-columns-best-practices.md) - Filament column best practices

### 🔬 Code Quality Documentation
- [`code-quality/`](./code-quality/) - PHPStan, testing, and code quality guidelines
  - [`phpstan-comprehensive-guide.md`](./code-quality/phpstan-comprehensive-guide.md) - Complete PHPStan level 10 compliance guide
  - [`phpstan-error-analysis-guide.md`](./code-quality/phpstan-error-analysis-guide.md) - PHPStan error analysis and resolution
  - [`model-casting-deprecated-rules.md`](./code-quality/model-casting-deprecated-rules.md) - Model casting modernization rules
  - [`model_casting_critical_migration.md`](./code-quality/model_casting_critical_migration.md) - Critical casting migration guide

### 🏢 Business Logic Documentation
- [`business-logic/`](./business-logic/) - Business-specific implementations and solutions
  - [`homepage-comprehensive-documentation.md`](./business-logic/homepage-comprehensive-documentation.md) - Complete homepage implementation guide

### 📊 Analysis Documentation
- [`analysis/`](./analysis/) - Technical analysis, implementation studies, and architectural reviews
  - Various analysis files for specific implementations and corrections

### 🎯 Site Replication Documentation
- [`site-replication-complete-summary.md`](./session-reports/site-replication-complete-summary.md) - ⭐ NEW: Complete summary of site replication from target site
- [`site-comparison-analysis.md`](./session-reports/site-comparison-analysis.md) - Analysis of differences between sites
- [`site-comparison.md`](./session-reports/site-comparison.md) - Site comparison overview

### 🔧 Maintenance and Troubleshooting
- [`maintenance/`](./maintenance/) - Maintenance procedures and operational guides
  - [`git-merge-conflicts.md`](./maintenance/git-merge-conflicts.md) - Git conflict resolution procedures
- [`troubleshooting/`](./troubleshooting/) - Common issues and solutions
  - [`homepage-visibility-issues.md`](./troubleshooting/homepage-visibility-issues.md) - Homepage troubleshooting
  - [`encryption_error_fix.md`](./troubleshooting/encryption_error_fix.md) - Encryption error solutions

## 🚨 Most Common Fatal Errors

1. **"Cannot make non static method... static"** → Method signature mismatch
2. **"Class contains N abstract method"** → Missing abstract method implementation  
3. **"Method...::route does not exist"** → Incorrect route usage on Page classes

**Solution**: Check [`error-prevention/`](./error-prevention/) documentation for detailed fixes.

## Deployment

### Environment Configuration
- Production: Optimized for performance and security
- Staging: Mirror of production for testing
- Development: Debug mode enabled with detailed logging

### Deployment Steps
1. Run `composer install --optimize-autoloader --no-dev`
2. Run `npm run build`
3. Clear and cache configurations
4. Run migrations
5. Set proper file permissions

## Contributing

1. Follow established code standards and architecture rules
2. Write comprehensive tests for new features
3. Update documentation for significant changes
4. Use conventional commits format
5. Create clear and detailed pull requests
6. Ensure PHPStan level 10 compliance

## Support and Troubleshooting

For technical issues:
1. Check module-specific documentation in `Modules/*/docs/`
2. Review error prevention guides in `docs/error-prevention/`
3. Consult architecture documentation for design patterns
4. Review git conflict resolution procedures

## License

This project is proprietary software. All rights reserved. 