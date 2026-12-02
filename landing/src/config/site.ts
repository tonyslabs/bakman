// Única fuente de verdad del sitio. Para publicar una versión nueva basta
// con cambiar `version` (y `url` si cambia el dominio) y reconstruir.
export const SITE = {
  name: 'bakman',
  fullName: 'Backend Manager',
  url: 'https://bakmanager.drskxll.io',
  tagline: 'Backups, cron jobs y el estado de tus servidores, sin abrir 10 terminales.',
  version: '1.2.2',
  license: 'MIT',
  repo: 'https://github.com/tonyslabs/bakman',
  image: 'ghcr.io/tonyslabs/bakman',
} as const;

// App móvil (Android). El APK se sube como asset del release del mismo repo.
export const APP = {
  version: '1.2.0',
  file: 'bakman-1.2.0.apk',
  size: '',
} as const;

export const LINKS = {
  repo: SITE.repo,
  releases: `${SITE.repo}/releases`,
  changelog: `${SITE.repo}/blob/main/CHANGELOG.md`,
  docs: `${SITE.repo}#readme`,
  issues: `${SITE.repo}/issues`,
  apk: `${SITE.repo}/releases/download/v${APP.version}/${APP.file}`,
} as const;
