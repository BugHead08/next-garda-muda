import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import tailwindcss from '@tailwindcss/vite';

export default defineConfig({
    plugins: [
        laravel({
            input: [
                'resources/css/app.css',
                'resources/css/admin.css',
                'resources/js/app.js',
                'resources/js/organisasi.js',
                'resources/js/pendaftaran.js',
                'resources/images/Creative Idea 4.jpeg',
                'resources/images/Creative-Idea 1.jpeg',
                'resources/images/Creative-Idea 2.jpeg',
                'resources/images/Creative-Idea 3.jpeg',
                'resources/images/icon-calender.png',
                'resources/images/icon-creative-idea.png',
                'resources/images/icon-location.png',
                'resources/images/icon-sosial-public.png',
                'resources/images/karang-taruna.jpg',
                'resources/images/Sosial-Public 1.jpeg',
            ],
            refresh: true,
        }),
        tailwindcss(),
    ],
    server: {
        watch: {
            ignored: ['**/storage/framework/views/**'],
        },
    },
});