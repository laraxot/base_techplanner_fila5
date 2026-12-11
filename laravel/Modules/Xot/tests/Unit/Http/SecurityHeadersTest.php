<?php

declare(strict_types=1);

use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Route;
use Modules\Xot\Tests\TestCase;

/*
 * Header di sicurezza su pannelli e API (REQ-33 della gara Viveracqua, module_quaeris_fila5#76).
 * Prima SecurityMiddleware stava solo sul gruppo `web`: le pagine dei pannelli Filament (che
 * dichiarano la propria lista di middleware) e le API ne restavano senza.
 */

uses(TestCase::class);

test('la pagina di login del pannello Quaeris porta gli header di sicurezza', function (): void {
    $response = $this->get('/quaeris/admin/login');

    $response->assertOk()
        ->assertHeader('X-Frame-Options', 'DENY')
        ->assertHeader('X-Content-Type-Options', 'nosniff')
        ->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin');

    expect((string) $response->headers->get('Content-Security-Policy'))->toContain("frame-ancestors 'none'")
        // COEP require-corp bloccava le immagini di altre origini che la CSP ammette.
        ->and($response->headers->has('Cross-Origin-Embedder-Policy'))->toBeFalse();
});

test('anche una risposta delle API porta gli header, senza il controllo CSRF delle pagine', function (): void {
    // Una rotta del gruppo `api` registrata qui: si prova il gruppo, non Passport (che nei test
    // non ha le chiavi). Una POST senza token CSRF: con SecurityMiddleware sulle API sarebbe 419.
    Route::middleware('api')->post('/api/xot-security-headers-probe', static fn (): JsonResponse => response()->json(['ok' => true]));

    $this->postJson('/api/xot-security-headers-probe')
        ->assertOk()
        ->assertHeader('X-Content-Type-Options', 'nosniff')
        ->assertHeader('X-Frame-Options', 'DENY');
});
