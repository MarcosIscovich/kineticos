import { defineConfig } from 'vite';
import vue from '@vitejs/plugin-vue';
import tailwindcss from '@tailwindcss/vite';
import path from 'path';

export default defineConfig({
    plugins: [
        vue(),
        tailwindcss(),
    ],
    publicDir: 'public',
    build: {
        outDir: path.resolve(__dirname, '../site'),
        emptyOutDir: false,
        rollupOptions: {
            input: path.resolve(__dirname, 'index.html'),
        },
    },
});
