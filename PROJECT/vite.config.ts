// import { defineConfig, lazyPlugins } from 'vite-plus';
// import laravel from 'laravel-vite-plugin';
// import { bunny } from 'laravel-vite-plugin/fonts';
// import tailwindcss from '@tailwindcss/vite';

// export default defineConfig({
//     plugins: lazyPlugins(() => [
//         laravel({
//             input: ['resources/css/app.css', 'resources/js/app.js'],
//             refresh: true,
//             fonts: [
//                 bunny('Instrument Sans', {
//                     weights: [400, 500, 600],
//                 }),
//             ],
//         }),
//         tailwindcss(),
//     ]),
//     server: {
//         watch: {
//             ignored: ['**/storage/framework/views/**'],
//         },
//     },
// });

import { defineConfig, lazyPlugins } from 'vite-plus';
import laravel from 'laravel-vite-plugin';
import { bunny } from 'laravel-vite-plugin/fonts';
import tailwindcss from '@tailwindcss/vite';

export default defineConfig({
    plugins: lazyPlugins(() => [
        laravel({
            input: ['resources/css/app.css', 'resources/js/app.js'],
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
        host: '0.0.0.0', // Agar server Vite bisa diakses dari host Mac & Docker
        port: 5173,
        strictPort: true,
        hmr: {
            host: 'localhost', // Mengarahkan koneksi auto-refresh ke localhost Mac
        },
        watch: {
            usePolling: true, // Wajib untuk Docker di Mac agar perubahan file langsung terdeteksi
            ignored: ['**/storage/framework/views/**'], // Tetap pertahankan ignore bawaan Anda
        },
    },
});
