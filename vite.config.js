import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import inertia from '@inertiajs/vite';
import vue from '@vitejs/plugin-vue';

export default defineConfig({
    plugins: [
        laravel({
            input: 'resources/js/app.js',
            refresh: true,
        }),
        vue(),
        inertia(),
    ],
    server: {
        origin: 'http://localhost:5173',
        host: '0.0.0.0',
        port: 5173,
        strictPort: true,
        cors: true,
    },
    resolve: {
        alias: {
            '@': '/resources/js',
        },
    },
});