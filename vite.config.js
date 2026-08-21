import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import compression from 'vite-plugin-compression';

export default defineConfig({
    plugins: [
        laravel({
            input: ['resources/css/app.css', 'resources/sass/app.scss', 'resources/js/app.js'],
            refresh: true,
        }),
        compression({
            algorithm: 'brotliCompress',
            ext: '.br',
        }),
        compression({
            algorithm: 'gzip',
            ext: '.gz',
        }),
    ],
    build: {
        rollupOptions: {
            output: {
                manualChunks: {
                    vendor: ['bootstrap', '@popperjs/core', 'axios', 'alpinejs'],
                },
            },
        },
    },
});
