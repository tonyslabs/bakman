import { defineConfig } from 'astro/config';
import { SITE } from './src/config/site.ts';

// Sitio 100 % estático: `astro build` genera `dist/`, que sirve nginx (ver Dockerfile).
export default defineConfig({
  site: SITE.url,
  output: 'static',
  compressHTML: true,
  build: { inlineStylesheets: 'auto' },
  // Sin fuentes/imágenes incrustadas como data: URI, para poder mantener font-src 'self' en la CSP de nginx.
  vite: { build: { assetsInlineLimit: 0 } },
  devToolbar: { enabled: false },
});
