import { defineConfig } from 'vite';
import { resolve } from 'path';

export default defineConfig(({ mode }) => ({
  base: './',
  build: {
    outDir: 'assets/dist',
    manifest: true,
    emptyOutDir: true,
    rollupOptions: {
      input: {
        main: resolve(__dirname, 'assets/src/js/main.js'),
        style: resolve(__dirname, 'assets/src/css/style.css'),
        admin: resolve(__dirname, 'assets/src/js/admin.js'),
        adminStyle: resolve(__dirname, 'assets/src/css/admin.css'),
      },
      output: {
        assetFileNames: (assetInfo) => {
          const ext = assetInfo.name.split('.').pop();
          if (ext === 'css') return 'css/[name].[hash].css';
          return `assets/[name].[hash].[ext]`;
        },
        chunkFileNames: 'js/[name].[hash].js',
        entryFileNames: 'js/[name].[hash].js',
      },
    },
    sourcemap: mode === 'development',
    minify: 'terser',
    terserOptions: { compress: { drop_console: true } },
  },
  css: {
    devSourcemap: true,
    postcss: { map: true },
  },
}));
