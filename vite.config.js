import { defineConfig, loadEnv } from 'vite';
import laravel from 'laravel-vite-plugin';

export default defineConfig(({ mode }) => {
    const env = loadEnv(mode, process.cwd(), '');
    /** IP komputer di WiFi (tanpa http), contoh: 192.168.1.50 — wajib diisi jika akses dari HP saat `npm run dev` */
    const lan = env.VITE_DEV_SERVER_PUBLIC?.trim();

    return {
        plugins: [
            laravel({
                input: ['resources/css/app.css', 'resources/js/app.js'],
                refresh: true,
            }),
        ],
        server: lan
            ? {
                  host: '0.0.0.0',
                  port: 5173,
                  strictPort: true,
                  origin: `http://${lan}:5173`,
                  hmr: { host: lan, clientPort: 5173 },
              }
            : {
                  host: 'localhost',
                  port: 5173,
                  strictPort: true,
              },
    };
});
