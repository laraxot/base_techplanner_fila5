<?php

declare(strict_types=1);

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Router;
use Modules\Xot\Http\Middleware\SecurityHeadersMiddleware;
use Modules\Xot\Tests\TestCase;

uses(TestCase::class);

/*
 * Audit #449: il sito pubblico rispondeva senza nessun header di sicurezza, solo i pannelli li avevano.
 */
it('is registered on the web group with the site policy', function (): void {
    expect(app(Router::class)->getMiddlewareGroups()['web'] ?? [])
        ->toContain(SecurityHeadersMiddleware::class.':'.SecurityHeadersMiddleware::SITE);
});

it('protects the public site without committing the subdomains of the customer to HSTS', function (): void {
    $response = (new SecurityHeadersMiddleware())->handle(
        Request::create('https://example.test/it'),
        static fn (): Response => new Response('ok'),
        SecurityHeadersMiddleware::SITE,
    );

    expect($response->headers->get('Strict-Transport-Security'))->toBe('max-age=31536000')
        ->and($response->headers->get('X-Frame-Options'))->toBe('SAMEORIGIN')
        ->and($response->headers->get('X-Content-Type-Options'))->toBe('nosniff')
        ->and($response->headers->get('Content-Security-Policy'))
        ->toContain("frame-ancestors 'self'", "object-src 'none'", "form-action 'self' https:", "frame-src 'self' https:", 'https://fonts.bunny.net');
});

it('keeps a policy the response already carries', function (): void {
    $response = (new SecurityHeadersMiddleware())->handle(
        Request::create('http://example.test/file'),
        static fn (): Response => new Response('ok', 200, ['Content-Security-Policy' => 'sandbox']),
        SecurityHeadersMiddleware::SITE,
    );

    expect($response->headers->get('Content-Security-Policy'))->toBe('sandbox')
        ->and($response->headers->has('Strict-Transport-Security'))->toBeFalse();
});

it('leaves the stricter policy of the panels as it was', function (): void {
    $response = (new SecurityHeadersMiddleware())->handle(Request::create('https://example.test/admin'), static fn (): Response => new Response('ok'));

    expect($response->headers->get('X-Frame-Options'))->toBe('DENY')
        ->and($response->headers->get('Content-Security-Policy'))->toContain("frame-src 'none'", "frame-ancestors 'none'");
});
