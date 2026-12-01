import { defineConfig } from 'astro/config';
import { SITE } from './src/config/site.ts';

// Sitio 100 % estático: `astro build` genera `dist/`, que sirve nginx (ver Dockerfile).
export default defineConfig({
  site: SITE.url,
  output: 'static',
  compressHTML: true,
  build: { inlineStylesheets: 'auto' },
  devToolbar: { enabled: false },
});
