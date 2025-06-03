import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';

export default defineConfig({
    plugins: [
        laravel({
            input: [
                'resources/css/app.css',
                'resources/js/app.js',
            ],
            refresh: true,
        }),
    ],
    build: {
        outDir: 'public/build',
        emptyOutDir: true,
        cssMinify: true,
        cssCodeSplit: true,
    },
    server: {
        https: false,
    },
    // Force HTTPS for all assets
    base: process.env.APP_URL ? process.env.APP_URL : '/'
});
