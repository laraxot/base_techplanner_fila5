<?php

declare(strict_types=1);

namespace Modules\Gdpr\Tests\Unit;

use Illuminate\Http\Response;
use Modules\Gdpr\Http\Middleware\InjectCookieBanner;
use Modules\Gdpr\Tests\TestCase;
use PHPUnit\Framework\Assert;
use ReflectionMethod;

uses(TestCase::class);

/**
 * Un layout puo' stampare la barra al suo posto per non spostare la pagina dopo il primo disegno (issue #449): il middleware non ne aggiunge
 * una seconda, e chi non la stampa continua a riceverla a fine pagina.
 */
test('the banner is not injected twice when the layout already prints it', function (): void {
    $inject = new ReflectionMethod(InjectCookieBanner::class, 'addCookieConsentScriptToResponse');
    $own = '<html><body><section data-cookiebar="info"></section></body></html>';

    $kept = $inject->invoke(new InjectCookieBanner(), new Response($own));
    $added = $inject->invoke(new InjectCookieBanner(), new Response('<html><body><p>ciao</p></body></html>'));

    Assert::assertInstanceOf(Response::class, $kept);
    Assert::assertInstanceOf(Response::class, $added);
    Assert::assertSame($own, $kept->getContent());
    Assert::assertStringContainsString('data-cookiebar=', (string) $added->getContent());
});

test('the bar printed by the layout is born in the page flow', function (): void {
    $html = view('cookie-consent::index', ['inFlow' => true])->render();

    Assert::assertStringContainsString('data-in-flow="1" data-layout="flow"', $html);
    Assert::assertStringNotContainsString('data-in-flow="1"', view('cookie-consent::index')->render());
});
