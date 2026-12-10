// Registrazione del service worker del sito (docs/pwa.md).
// cd laravel && node --test Themes/Sixteen/tests/js/register-service-worker.test.mjs
import { test } from 'node:test';
import assert from 'node:assert/strict';
import { registerServiceWorker } from '../../resources/js/pwa/register-service-worker.js';

const env = (loc, { secure = true, sw = true } = {}) => {
    const calls = [];
    return {
        calls,
        nav: sw ? { serviceWorker: { register: (url, opts) => { calls.push([url, opts.scope]); return Promise.resolve(); } } } : {},
        loc,
        win: { isSecureContext: secure, document: { readyState: 'complete' } },
    };
};

test('sul sito in HTTPS registra /sw.js su tutto il sito', () => {
    const e = env({ protocol: 'https:', hostname: 'roma.fixcity.eu' });
    assert.equal(registerServiceWorker(e), true);
    assert.deepEqual(e.calls, [['/sw.js', '/']]);
});

test('non nell\'app NativePHP, ne\' fuori da un contesto sicuro, ne\' senza supporto', () => {
    for (const [loc, opts] of [
        [{ protocol: 'php:', hostname: '127.0.0.1' }, {}],
        [{ protocol: 'http:', hostname: '127.0.0.1' }, {}],
        [{ protocol: 'http:', hostname: 'fixcity.eu' }, { secure: false }],
        [{ protocol: 'https:', hostname: 'fixcity.eu' }, { sw: false }],
    ]) {
        const e = env(loc, opts);
        assert.equal(registerServiceWorker(e), false, JSON.stringify(loc));
        assert.equal(e.calls.length, 0);
    }
});
