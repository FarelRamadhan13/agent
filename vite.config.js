import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';

export default defineConfig({
    server: {
        host: '127.0.0.1',        // agar bisa diakses dari luar (termasuk ngrok)
        port: 5173,             // default port vite
        strictPort: true,
        cors: true,             // 🟢 aktifkan CORS
    },

    plugins: [
        laravel({
            input: ['resources/css/app.css', 'resources/js/app.js'],
            refresh: true,
        }),
    ],
});
