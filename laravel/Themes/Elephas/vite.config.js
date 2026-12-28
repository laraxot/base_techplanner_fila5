import { defineConfig } from 'vite'
import laravel from 'laravel-vite-plugin'
import tailwindcss from '@tailwindcss/vite'

export default defineConfig({
    plugins: [
        laravel({
            input: ['resources/css/app.css', 'resources/js/app.js'],
            buildDirectory: '.',
            manifest: 'manifest.json',
            refresh: true,
        }),
        tailwindcss(),
    ],
    // Asset compilati nel tema (./public), come Two/Zero/Sixteen:
    // la document root li vede via symlink public_html/themes/Elephas.
    publicDir: false,
    build: { outDir: './public', emptyOutDir: false },
})
