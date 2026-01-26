import { defineConfig } from 'vite';
import { renameSync, existsSync, readdirSync } from 'fs';
import path from 'path';
import { sync as globSync } from 'glob'; // Исправленный импорт glob

export default defineConfig({
    build: {
        outDir: 'public/build',
        assetsDir: '',
        manifest: true,
        rollupOptions: {
            // Динамически находим все файлы в resources/js
            input: globSync('resources/js/**/*.js').reduce((entries, file) => {
                const name = path.basename(file, '.js'); // Используем имя файла как ключ
                entries[name] = file; // Добавляем файл как точку входа
                return entries;
            }, {}),
            output: {
                entryFileNames: '[name]-[hash].js',
            },
        },
    },
    plugins: [
        {
            name: 'move-js-files',
            closeBundle() {
                const manifestPath = 'public/build/manifest.json';
                const jsFilesDir = 'public/build';
                const targetDir = '/var/www/LoveBot/public/build';

                const files = readdirSync(jsFilesDir);
                files.forEach((file) => {
                    if (file.endsWith('.js')) {
                        const oldPath = path.join(jsFilesDir, file);
                        const newPath = path.join(targetDir, file);
                        if (existsSync(oldPath)) {
                            renameSync(oldPath, newPath);
                        }
                    }
                });

                if (existsSync(manifestPath)) {
                    const newManifestPath = '/var/www/LoveBot/public/build/manifest.json';
                    renameSync(manifestPath, newManifestPath);
                }
            },
        },
    ],
});











