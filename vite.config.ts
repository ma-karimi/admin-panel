import fs from 'node:fs';
import path from 'node:path';
import { defineConfig, lazyPlugins } from 'vite-plus';
import laravel from 'laravel-vite-plugin';
import { bunny } from 'laravel-vite-plugin/fonts';
import tailwindcss from '@tailwindcss/vite';

function copyFrestAssets() {
    return {
        name: 'copy-frest-assets',
        buildStart() {
            const src = path.resolve('resources/frest/assets');
            const dest = path.resolve('public/assets');

            if (fs.existsSync(src)) {
                fs.rmSync(dest, { recursive: true, force: true });
                fs.cpSync(src, dest, { recursive: true });
            }
        },
    };
}

export default defineConfig({
    plugins: lazyPlugins(() => [
        copyFrestAssets(),
        laravel({
            input: ['resources/css/app.css', 'resources/sass/app.scss', 'resources/js/app.js'],
            refresh: true,
            fonts: [
                bunny('Instrument Sans', {
                    weights: [400, 500, 600],
                }),
            ],
        }),
        tailwindcss(),
    ]),
    server: {
        watch: {
            ignored: ['**/storage/framework/views/**'],
        },
    },
});
