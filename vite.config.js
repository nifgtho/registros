import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import vue from '@vitejs/plugin-vue';
import path from 'path'; // Importa path para resolver rutas

export default defineConfig({
    plugins: [
        laravel({
            input: ['resources/css/app.css', 'resources/js/app.js'],
            refresh: true,
        }),
        vue({
            template: {
                transformAssetUrls: {
                    base: null,
                    includeAbsolute: false,
                },
            },
        }),
    ],
    resolve: {
        alias: {
            '@': path.resolve(__dirname, 'resources/js'), // Aquí defines '@' para resources/js
        },
    },
    
    server: {
        host: '0.0.0.0',   // acepta conexiones desde fuera
        port: 5173,        // o el puerto que uses
        hmr: {
            host: '192.168.0.59', // tu IP local (no localhost)
        },
    },
});

