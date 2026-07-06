import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import tailwindcss from '@tailwindcss/vite';

export default defineConfig({
    plugins: [
        laravel({
            input: ['resources/css/site.css'],
            refresh: true,
        }),
        tailwindcss(),
    ],
    build: {
        outDir: 'public',
        emptyOutDir: false,
        rollupOptions: {
            output: {
                assetFileNames: (info) => {
                    if (info.name && info.name.endsWith('.css')) {
                        return 'css/site.css';
                    }
                    return 'assets/[name]-[hash][extname]';
                },
            },
        },
    },
});
