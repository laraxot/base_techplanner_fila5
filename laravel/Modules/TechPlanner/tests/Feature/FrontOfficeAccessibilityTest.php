<?php

declare(strict_types=1);

use BladeUI\Icons\Exceptions\SvgNotFound;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Str;
use Modules\TechPlanner\Tests\TestCase;

use function Safe\file_get_contents;
use function Safe\json_decode;

uses(TestCase::class);

/*
 * Audit UI/UX del front office di sottana.com (tema Two, issue #447, docs/audits/ui-ux-front-office.md).
 * Fissa nell'HTML renderizzato le promesse di accessibilita' che l'audit ha verificato o corretto:
 * landmark, skip link, lingua, nome accessibile del selettore lingua, etichette del modulo contatti,
 * icone dei blocchi risolte davvero (prima finivano tutte sul fulmine di ripiego).
 */

function frontOfficeDom(string $html): DOMXPath
{
    if ($html === '') {
        throw new RuntimeException('Pagina vuota');
    }
    $dom = new DOMDocument();
    libxml_use_internal_errors(true);
    $dom->loadHTML($html);
    libxml_clear_errors();

    return new DOMXPath($dom);
}

/** @return list<DOMElement> */
function frontOfficeNodes(DOMXPath $xpath, string $query): array
{
    $nodes = $xpath->query($query);
    if ($nodes === false) {
        throw new RuntimeException('XPath non valida: '.$query);
    }

    return array_values(array_filter(iterator_to_array($nodes), static fn (mixed $node): bool => $node instanceof DOMElement));
}

it('renders the home with language, skip link and landmarks', function (): void {
    $html = (string) $this->get('/it')->assertOk()->getContent();
    $xpath = frontOfficeDom($html);

    expect(count(frontOfficeNodes($xpath, '//html[@lang="it"]')))->toBe(1)
        ->and(count(frontOfficeNodes($xpath, '//a[@href="#main-content"]')))->toBeGreaterThanOrEqual(1)
        ->and(count(frontOfficeNodes($xpath, '//main[@id="main-content"]')))->toBe(1)
        ->and(count(frontOfficeNodes($xpath, '//header[@role="banner"]')))->toBe(1)
        ->and(count(frontOfficeNodes($xpath, '//nav[@aria-label]')))->toBeGreaterThanOrEqual(1)
        ->and(count(frontOfficeNodes($xpath, '//footer')))->toBeGreaterThanOrEqual(1)
        ->and(count(frontOfficeNodes($xpath, '//h1')))->toBe(1);
});

it('gives the language switcher an accessible name that starts with its visible text (WCAG 2.5.3)', function (): void {
    $xpath = frontOfficeDom((string) $this->get('/it')->getContent());
    $buttons = frontOfficeNodes($xpath, '//button[@x-ref="langBtn" or @x-ref="mLangBtn"]');

    expect($buttons)->toHaveCount(2);
    foreach ($buttons as $button) {
        expect($button->getAttribute('aria-label'))->toStartWith('IT');
    }
});

it('keeps the home headings in order: the why-critical points are h3 under their h2', function (): void {
    $xpath = frontOfficeDom((string) $this->get('/it')->getContent());
    $headings = frontOfficeNodes($xpath, '//main//h1 | //main//h2 | //main//h3 | //main//h4 | //main//h5 | //main//h6');

    expect($headings)->not->toBeEmpty();
    $previous = 1;
    foreach ($headings as $heading) {
        $level = (int) substr($heading->nodeName, 1);
        expect($level - $previous)->toBeLessThanOrEqual(1, 'Salto da h'.$previous.' a h'.$level.': '.trim($heading->textContent));
        $previous = $level;
    }
});

it('labels every visible field of the contact form', function (): void {
    $xpath = frontOfficeDom((string) $this->get('/it/contacts')->assertOk()->getContent());
    $fields = frontOfficeNodes($xpath, '//main//form//input[not(@type="hidden")] | //main//form//select | //main//form//textarea');

    expect($fields)->not->toBeEmpty();
    foreach ($fields as $field) {
        $id = $field->getAttribute('id');
        $labelled = $field->getAttribute('aria-label') !== '' || ($id !== '' && count(frontOfficeNodes($xpath, '//label[@for="'.$id.'"]')) === 1);
        expect($labelled)->toBeTrue('Campo senza etichetta: '.$field->getAttribute('name'));
    }
});

it('names only icons that exist in the blocks that render them through ui.icon', function (): void {
    $root = dirname(__DIR__, 2).'/config/database/content/pages';
    $views = ['services.grid', 'why-critical.grid', 'what-we-do.checklist'];
    $missing = [];

    $walk = function (mixed $node, ?string $view) use (&$walk, &$missing, $views): void {
        if (! is_array($node)) {
            return;
        }
        $view = is_string($node['view'] ?? null) ? $node['view'] : $view;
        $inScope = $view !== null && in_array(str_replace('pub_theme::components.blocks.', '', $view), $views, true);
        if ($inScope && is_string($node['icon'] ?? null)) {
            try {
                svg($node['icon']);
            } catch (SvgNotFound) {
                $missing[] = $node['icon'];
            }
        }
        foreach ($node as $child) {
            $walk($child, $view);
        }
    };

    $files = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($root, FilesystemIterator::SKIP_DOTS));
    foreach ($files as $file) {
        if ($file instanceof SplFileInfo && $file->getExtension() === 'json') {
            $walk(json_decode(file_get_contents($file->getPathname()), true), null);
        }
    }

    expect($missing)->toBe([]);
});

it('renders the named icon, or a neutral fallback for an unknown name, always hidden from screen readers', function (): void {
    $named = Blade::render('<x-pub_theme::ui.icon name="heroicon-o-scale" class="w-6 h-6" />');
    $unknown = Blade::render('<x-pub_theme::ui.icon name="heroicon-o-non-esiste" class="w-6 h-6" />');

    expect($named)->toContain('aria-hidden="true"')->toContain('class="w-6 h-6"')
        ->and($unknown)->toContain('aria-hidden="true"')
        ->and($named)->not->toBe($unknown)
        ->and($unknown)->toBe(Blade::render('<x-pub_theme::ui.icon name="heroicon-o-check-circle" class="w-6 h-6" />'));
});

it('does not paint the blog hero in the off-brand purple gradient', function (): void {
    $html = Blade::render('<x-pub_theme::blocks.hero.blog title="Blog" subtitle="Guide" search_placeholder="" />');

    expect($html)->toContain('from-blue-900')->not->toContain('purple');
});

it('returns focus to the menu button when Escape closes the mobile menu (WCAG 2.4.3)', function (): void {
    $html = (string) $this->get('/it')->getContent();
    $xpath = frontOfficeDom($html);
    $toggle = frontOfficeNodes($xpath, '//button[@data-mobile-nav-toggle]');
    $panel = frontOfficeNodes($xpath, '//nav[@id="mobile-menu"]');
    // DOMDocument scarta gli attributi Alpine con "@": il gestore di Esc si legge dal tag di apertura del pannello
    $panelTag = Str::before(Str::after($html, 'id="mobile-menu"'), '>');

    expect($toggle)->toHaveCount(1)
        ->and($toggle[0]->getAttribute('x-ref'))->toBe('mobileToggle')
        ->and($toggle[0]->getAttribute('aria-controls'))->toBe('mobile-menu')
        ->and($panel)->toHaveCount(1)
        ->and($panelTag)->toContain('@keydown.escape.window="if (mobileOpen) { mobileOpen = false; $refs.mobileToggle.focus(); }"');
});
