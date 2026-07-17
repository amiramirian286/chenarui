import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import tailwindcss from '@tailwindcss/vite';
import vue from '@vitejs/plugin-vue';

export default defineConfig({
    plugins: [
        laravel({
            input: ['resources/css/app.css', 'resources/js/app.js'],
            refresh: true,
        }),
        vue(),
        tailwindcss(),
    ],
    server: {
        host: true, // یا '0.0.0.0' تا روی شبکه محلی گوش بدهد
        cors: true, // فعال کردن CORS برای دسترسی بدون مشکل مرورگر
        hmr: {
            host: '192.168.21.102', // آی‌پی سیستم خودتان که پروژه لاراول روی آن باز است
        },
    },
});
