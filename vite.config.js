import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import tailwindcss from '@tailwindcss/vite';

export default defineConfig({
    plugins: [
        laravel({
            input: [
                'resources/css/app.css',
                'resources/js/app.js',
                'resources/js/sales/index.js',
                'resources/js/sales/create.js',
                'resources/js/sales/edit.js',
                'resources/js/sales/trash.js'
            ],
            refresh: true,
        }),
        tailwindcss(),
    ],
});
