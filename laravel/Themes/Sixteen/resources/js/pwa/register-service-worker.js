/**
 * Registra il service worker di FixCity (`/sw.js`): sito installabile e pagina offline.
 * Non nell'app NativePHP (pagine servite da `php://` o da 127.0.0.1 sul telefono): li' l'app e' gia' installata.
 * @see ../../../docs/pwa.md
 *
 * @param {{ nav?: Navigator, loc?: Location, win?: Window }} [env]
 * @returns {boolean} true se la registrazione e' partita
 */
export function registerServiceWorker({ nav = globalThis.navigator, loc = globalThis.location, win = globalThis } = {}) {
    if (!nav?.serviceWorker || !loc || win.isSecureContext === false) {
        return false;
    }
    if (loc.protocol === 'php:' || loc.hostname === '127.0.0.1') {
        return false;
    }
    const register = () => nav.serviceWorker.register('/sw.js', { scope: '/' }).catch(() => {});
    if (typeof win.addEventListener === 'function' && win.document?.readyState !== 'complete') {
        win.addEventListener('load', register, { once: true });
    } else {
        register();
    }
    return true;
}
