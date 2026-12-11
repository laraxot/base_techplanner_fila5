---
title: "Topic filament-widget"
type: digest
status: active
qmd: "digest ceiling 100 filament-widget"
---

# Topic filament-widget

Sintesi automatica di 5 documenti (chiave `filament-widget`).

## Best Practices: Widget Filament

_Fonte: `filament-widget-best-practices.md`_

# Best Practices: Widget Filament

## Riferimenti
- [Integrazione Widget](filament-widget-integration.md)
- [Testing Widget](filament-widget-testing.md)
- [Gestione Errori](error-handling-process.md)

## Struttura Widget

### 1. Organizzazione File
```php
// Struttura corretta
Modules/
  User/
    Filament/
      Widgets/
        LoginWidget.php
    resources/
      views/
        widgets/
          auth/
            login-widget.blade.php
    Tests/
      Unit/
        Filament/
          Widgets/
            LoginWidgetTest.php
      Feature/
        LoginTest.php
```

## Errori Comuni: Widget Filament

_Fonte: `filament-widget-common-errors.md`_

# Errori Comuni: Widget Filament

## Riferimenti
- [Best Practices Widget](filament-widget-best-practices.md)
- [Processo Gestione Errori](error-handling-process.md)

## Errori di Implementazione

### 1. Metodi Statici
```php
// ❌ Errore: Tentativo di rendere statico un metodo non statico della classe base
public static function getFormSchema(): array
{
    // ...
}

// ✅ Corretto: Mantenere la stessa visibilità del metodo nella classe base
public function getFormSchema(): array
{
    // ...
}
```

#### Cause Comuni
- Non verificare la definizione del metodo nella classe base
- Assumere che i metodi possano essere resi statici
- Non seguire il principio di Liskov Substitution

#### Soluzione
1. Verificare sempre la definizione del metodo nella classe base

## Integrazione Widget Filament

_Fonte: `filament-widget-integration.md`_

# Integrazione Widget Filament

## Riferimenti
- [Documentazione Filament Widgets](https://filamentphp.com/docs/3.x/widgets/adding-a-widget-to-a-blade-view)
- [Analisi LoginWidget](filament-login-widget-code-analysis.md)
- [File Correlati](filament-login-widget-related-files.md)

## Analisi Implementazione Widget

### 1. Struttura Base Widget
```php
namespace Modules\User\Filament\Widgets;

use Filament\Widgets\Widget;
use XotBaseWidget;

class LoginWidget extends XotBaseWidget
{
    protected static string $view = 'user::widgets.auth.login-widget';
    
    protected int | string | array $columnSpan = 'full';
}
```

### 2. Integrazione in Blade View
```php
// resources/views/auth/login.blade.php
<div>
    @livewire(\Modules\User\Filament\Widgets\LoginWidget::class)
</div>

## Proprietà dei Widget Filament

_Fonte: `filament-widget-properties.md`_

# Proprietà dei Widget Filament

## Riferimenti
- [Best Practices Widget](filament-widget-best-practices.md)
- [Errori Comuni](filament-widget-common-errors.md)

## Proprietà Statiche vs Non Statiche

### View Property
La proprietà `$view` nei widget Filament deve essere definita come statica e deve seguire specifiche regole:

```php
// ❌ Errore: Definizione incompleta
protected static string $view;

// ❌ Errore: Namespace non corretto
protected static string $view = 'user::widgets.auth.login';

// ✅ Corretto: Definizione completa con namespace corretto
protected static string $view = 'user::filament.widgets.auth.login';
```

#### Regole per la View
1. **Tipo**: Deve essere `string`
2. **Visibilità**: Deve essere `protected static`
3. **Namespace**: Deve seguire il pattern `{module}::filament.widgets.{type}`
4. **Inizializzazione**: Deve essere inizializzata al momento della dichiarazione

#### Struttura delle Cartelle
```

## Testing Widget Filament

_Fonte: `filament-widget-testing.md`_

# Testing Widget Filament

## Riferimenti
- [Integrazione Widget](filament-widget-integration.md)
- [Analisi LoginWidget](filament-login-widget-code-analysis.md)

## Implementazione Test

### 1. Test Unitari
```php
namespace Modules\User\Tests\Unit\Filament\Widgets;

use Tests\TestCase;
use Livewire\Livewire;
use Modules\User\Filament\Widgets\LoginWidget;

class LoginWidgetTest extends TestCase
{
    /** @test */
    public function it_can_render_login_widget()
    {
        Livewire::test(LoginWidget::class)
            ->assertViewIs('user::widgets.auth.login-widget')
            ->assertSee('Email')
            ->assertSee('Password')
            ->assertSee('Accedi');
    }

    /** @test */
    public function it_validates_required_fields()
