/**
 * Vite build for the theme.
 *
 * npm run dev   -> dev server on :5173 with hot reload; writes .vite-hot so WordPress
 *                  (inc/Core/Assets.php) loads assets from it. PHP changes reload the page.
 * npm run build -> dist/ (hashed files + .vite/manifest.json), src/images and src/fonts
 *                  copied as-is, unused CSS removed (postcss.config.js).
 */

import { defineConfig } from 'vite';
import fs from 'node:fs';
import path from 'node:path';

const root = import.meta.dirname;
const hotFile = path.join(root, '.vite-hot');
const port = 5173;

/** Tells WordPress the dev server is running, and reloads the page when a PHP file changes. */
function wordpress() {
  const removeHot = () => fs.rmSync(hotFile, { force: true });
  return {
    name: 'wordpress',
    configureServer(server) {
      server.httpServer?.once('listening', () => fs.writeFileSync(hotFile, `http://localhost:${port}`));
      ['exit', 'SIGINT', 'SIGTERM', 'SIGHUP'].forEach((event) =>
        process.on(event, () => {
          removeHot();
          if (event !== 'exit') process.exit();
        }),
      );
      server.watcher.add(path.join(root, '**/*.php'));
      server.watcher.on('change', (file) => {
        if (file.endsWith('.php')) server.ws.send({ type: 'full-reload' });
      });
    },
  };
}

/** Static files referenced from PHP (logo, icons, fonts) keep their names in dist/. */
function copyStatic() {
  return {
    name: 'copy-static',
    apply: 'build',
    closeBundle() {
      for (const dir of ['images', 'fonts']) {
        const from = path.join(root, 'src', dir);
        if (fs.existsSync(from)) {
          fs.cpSync(from, path.join(root, 'dist', dir), {
            recursive: true,
            filter: (file) => !path.basename(file).startsWith('.'),
          });
        }
      }
    },
  };
}

export default defineConfig(({ command }) => ({
  // Relative URLs in the built CSS/JS, so the theme works in any folder or domain.
  base: command === 'build' ? './' : '/',
  publicDir: false,
  plugins: [wordpress(), copyStatic()],
  server: {
    host: 'localhost',
    port,
    strictPort: true,
    cors: true,
    origin: `http://localhost:${port}`,
  },
  css: {
    preprocessorOptions: {
      scss: {
        loadPaths: [path.join(root, 'node_modules')],
        quietDeps: true,
        // Bootstrap 5.3 still uses @import; silence until Bootstrap 6.
        silenceDeprecations: ['import', 'global-builtin', 'color-functions', 'if-function'],
      },
    },
  },
  build: {
    outDir: 'dist',
    emptyOutDir: true,
    manifest: true,
    assetsDir: '',
    rollupOptions: {
      input: 'src/js/main.js',
      output: {
        entryFileNames: 'js/[name]-[hash].js',
        chunkFileNames: 'js/[name]-[hash].js',
        assetFileNames: (asset) =>
          (asset.names?.[0] ?? '').endsWith('.css') ? 'css/[name]-[hash][extname]' : 'assets/[name]-[hash][extname]',
      },
    },
  },
}));
