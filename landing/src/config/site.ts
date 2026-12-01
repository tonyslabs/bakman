// Única fuente de verdad del sitio. Para publicar una versión nueva basta
// con cambiar `version` (y `url` si cambia el dominio) y reconstruir.
export const SITE = {
  name: 'bakman',
  fullName: 'Backend Manager',
  url: 'https://bakman.example.com', // TODO: dominio real expuesto por Cloudflare Tunnel
  tagline: 'Backups, cron jobs y el estado de tus servidores, sin abrir 10 terminales.',
  version: '1.0.0',
  license: 'MIT',
  repo: 'https://github.com/tonyslabs/bakman',
  image: 'ghcr.io/tonyslabs/bakman',
} as const;

export const LINKS = {
  repo: SITE.repo,
  releases: `${SITE.repo}/releases`,
  changelog: `${SITE.repo}/blob/main/CHANGELOG.md`,
  docs: `${SITE.repo}#readme`,
  issues: `${SITE.repo}/issues`,
} as const;
