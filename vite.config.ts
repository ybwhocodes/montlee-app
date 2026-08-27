import inertia from '@inertiajs/vite';
import { wayfinder } from '@laravel/vite-plugin-wayfinder';
import tailwindcss from '@tailwindcss/vite';
import vue from '@vitejs/plugin-vue';
import laravel from 'laravel-vite-plugin';
import { bunny } from 'laravel-vite-plugin/fonts';
import type { PluginOption } from 'vite';
import { defineConfig } from 'vite';
import dotenv from 'dotenv';

dotenv.config();


const wayfinderEnabled = process.env.WAYFINDER_ENABLED !== 'false';
const devServerUrl = process.env.VITE_DEV_SERVER_URL;
const devServerHost = devServerUrl;
const devServerPort = Number(process.env.VITE_DEV_SERVER_PORT);

const plugins: PluginOption[] = [
    laravel({
        input: ['resources/css/app.css', 'resources/js/app.ts'],
        refresh: true,
        fonts: [
            bunny('Instrument Sans', {
                weights: [400, 500, 600],
            }),
        ],
    }),
    inertia(),
    tailwindcss(),
    vue({
        template: {
            transformAssetUrls: {
                base: null,
                includeAbsolute: false,
            },
        },
    }),
];

if (wayfinderEnabled) {
    plugins.push(
        wayfinder({
            formVariants: true,
        }),
    );
}

export default defineConfig({
    plugins,
    server: {
        host: '0.0.0.0',
        port: 5173,
        strictPort: true,
        ...(devServerUrl ? { origin: devServerUrl } : {}),
        cors: {
            origin: [
                /^https?:\/\/localhost(:\d+)?$/,
                /^https?:\/\/127\.0\.0\.1(:\d+)?$/,
                /^https:\/\/[^/]+\.ngrok-free\.app$/,
            ],
        },
        hmr: {
            host: devServerHost,
            port: devServerPort,
            clientPort: devServerPort,
            protocol: devServerUrl?.startsWith('https://') ? 'wss' : 'ws',
        },
    },
});
