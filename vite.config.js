import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import tailwindcss from '@tailwindcss/vite';

export default defineConfig({
    plugins: [
        laravel({
            input: 
            [
                'resources/css/app.css', 
                'resources/js/app.js',
                'resources/css/accueil.css',
                'resources/css/public-tailwind.css',
                'resources/js/accueil.js',
                'resources/js/bibliothecaire/memoire-import.js',
            ],
            refresh: true,
        }),
        tailwindcss()
    ],
});
