<?php

declare(strict_types=1);

namespace Modules\Xot\Http\Middleware;

use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Header di sicurezza (CSP, HSTS, X-Frame-Options, ...) su ogni risposta, e nient'altro.
 *
 * Separati da `SecurityMiddleware` perche' servono anche dove quella non puo' stare
 * (REQ-33 della gara Viveracqua, module_quaeris_fila5#76):
 * - i **pannelli Filament** dichiarano la propria lista di middleware, senza il gruppo `web`,
 *   quindi `SecurityMiddleware` registrata su `web` non arrivava alle loro pagine;
 * - le **rotte API**, dove `SecurityMiddleware` romperebbe tutto: impone il token CSRF sulle
 *   POST, che un client con `client_credentials` non ha;
 * - il **sito pubblico** (gruppo `web`, da `RouteServiceProvider`), che dal 2026-12 non aveva piu' nessun header (issue #449).
 *
 * Niente `Cross-Origin-Embedder-Policy: require-corp`: blocca ogni immagine o font di un'altra
 * origine che non mandi `Cross-Origin-Resource-Policy`, cioe' proprio quello che la CSP ammette
 * (`img-src https:`), e serve solo a chi usa `SharedArrayBuffer`. Era il rischio segnalato in #76.
 */
class SecurityHeadersMiddleware
{
    /** Parametro di rotta del sito pubblico: `SecurityHeadersMiddleware::class.':'.self::SITE`. */
    public const string SITE = 'site';

    /**
     * @param  \Closure(Request): Response  $next
     */
    public function handle(Request $request, \Closure $next, string $scope = ''): Response
    {
        $response = $next($request);

        if ($scope === self::SITE) {
            self::applyToSite($response, $request);
        } else {
            self::apply($response, $request);
        }

        return $response;
    }

    /**
     * Stessi header dei pannelli, con quattro differenze che il sito pubblico richiede.
     *
     * - la CSP ammette i font e i video incorporati usati dai temi e il ritorno dei consensi OAuth verso il client (`form-action`);
     * - il sito puo' stare in un iframe dello stesso dominio, non di altri;
     * - HSTS vale per il solo host: `includeSubDomains; preload` impegna tutti i sottodomini del cliente ed e' una scelta sua;
     * - una CSP gia' messa dalla risposta non si tocca.
     */
    public static function applyToSite(Response $response, Request $request): void
    {
        $ownPolicy = $response->headers->get('Content-Security-Policy');
        self::apply($response, $request);

        $response->headers->set('Content-Security-Policy', $ownPolicy ?? self::siteContentSecurityPolicy($request->secure()));
        $response->headers->set('X-Frame-Options', 'SAMEORIGIN');
        if ($request->secure()) {
            $response->headers->set('Strict-Transport-Security', 'max-age=31536000');
        }
    }

    public static function siteContentSecurityPolicy(bool $secure = false): string
    {
        return strtr(self::contentSecurityPolicy($secure), [
            "style-src 'self' 'unsafe-inline'" => "style-src 'self' 'unsafe-inline' https://fonts.bunny.net https://rsms.me https://unpkg.com",
            "font-src 'self'" => "font-src 'self' data: https://fonts.bunny.net https://rsms.me",
            "frame-src 'none'" => "frame-src 'self' https:",
            "form-action 'self'" => "form-action 'self' https:",
            "frame-ancestors 'none'" => "frame-ancestors 'self'",
        ]);
    }

    public static function apply(Response $response, Request $request): void
    {
        $secure = $request->secure();

        $response->headers->set('Content-Security-Policy', self::contentSecurityPolicy($secure));

        // Solo su HTTPS: su HTTP il browser lo ignora, e dietro proxy aggressivi forzerebbe
        // comunque l'upgrade delle richieste.
        if ($secure) {
            $response->headers->set('Strict-Transport-Security', 'max-age=31536000; includeSubDomains; preload');
        }

        $response->headers->set('X-Frame-Options', 'DENY');
        $response->headers->set('X-Content-Type-Options', 'nosniff');
        $response->headers->set('X-XSS-Protection', '1; mode=block');
        $response->headers->set('Referrer-Policy', 'strict-origin-when-cross-origin');
        $response->headers->set('Permissions-Policy', self::permissionsPolicy());
        $response->headers->set('Cross-Origin-Opener-Policy', 'same-origin');
        $response->headers->set('Cross-Origin-Resource-Policy', 'same-origin');
    }

    public static function contentSecurityPolicy(bool $secure = false): string
    {
        $csp = [
            "default-src 'self'",
            "script-src 'self' 'unsafe-inline' 'unsafe-eval' https://cdn.jsdelivr.net https://unpkg.com",
            "style-src 'self' 'unsafe-inline' https://fonts.googleapis.com https://cdn.jsdelivr.net",
            "font-src 'self' https://fonts.gstatic.com https://cdn.jsdelivr.net",
            "img-src 'self' data: https: blob:",
            "media-src 'self' blob:",
            "connect-src 'self' https: wss:",
            "frame-src 'none'",
            "object-src 'none'",
            "base-uri 'self'",
            "form-action 'self'",
            "frame-ancestors 'none'",
        ];

        // Solo in HTTPS: altrimenti il browser aggiornerebbe le sotto-risorse a https:// e il
        // server HTTP locale risponderebbe con connessione chiusa (ERR_CONNECTION_CLOSED).
        if ($secure) {
            $csp[] = 'upgrade-insecure-requests';
            $csp[] = 'block-all-mixed-content';
        }

        return implode('; ', $csp);
    }

    public static function permissionsPolicy(): string
    {
        return implode(', ', [
            'camera=()',
            'microphone=()',
            'geolocation=(self)',
            'payment=()',
            'usb=()',
            'magnetometer=()',
            'gyroscope=()',
            'accelerometer=()',
            'autoplay=()',
            'display-capture=()',
            'fullscreen=(self)',
            'gamepad=()',
            'midi=()',
            'screen-wake-lock=()',
            'xr-spatial-tracking=()',
        ]);
    }
}
