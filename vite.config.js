import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import vue from '@vitejs/plugin-vue';

export default defineConfig({
    plugins: [
        vue(),
        laravel({
            input: [
                'public/css/main.scss',
                'public/fonts/icons/style.css',
                'public/css/auth.css',
                'public/css/cabinet.css',

                'resources/js/app.js',
                'public/js/sliders.js',
                'public/js/filter.js',
                'public/js/map.js',
                'public/js/catalog_menu.js',
                'public/js/snow.js',
            ],
            refresh: true,
        }),
    ],
});
