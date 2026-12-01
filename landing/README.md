# Landing de bakman

Sitio estático (Astro) independiente del resto del repo: no comparte dependencias, build ni imagen con la app Laravel.

## Desarrollo

```bash
cd landing
npm install
npm run dev        # http://localhost:4321
npm run build      # genera dist/
npm run preview    # sirve dist/ en local
```

Requiere Node >= 22.23.4.

## Dónde editar

| Qué | Dónde |
|---|---|
| Versión, URL del sitio, enlaces, imagen Docker | `src/config/site.ts` |
| Textos de funciones, pasos, requisitos, capturas | `src/config/content.ts` |
| Colores y tipografía (mismos tokens que la app) | `src/styles/global.css` |
| Secciones | `src/components/*.astro` |

**Capturas:** reemplaza los PNG de `src/assets/screens/` (mismo nombre, 1440 px de ancho). Astro genera las versiones WebP responsivas al compilar.

**Publicar una versión nueva:** cambia `version` en `src/config/site.ts` y reconstruye (ver abajo).

## Despliegue (homelab + Cloudflare Tunnel)

```bash
cd landing
docker compose up -d --build
```

Sirve nginx en `127.0.0.1:8080` (variables `LANDING_BIND` y `LANDING_PORT`). En Cloudflare Tunnel crea un *public hostname* que apunte a `http://localhost:8080` (o a `http://bakman-landing:80` si `cloudflared` comparte red de Docker con el contenedor).

Actualizar: `git pull && docker compose up -d --build`.

El contenedor es de solo lectura, sin privilegios nuevos, con cabeceras de seguridad y CSP estricta. Las fuentes van incluidas en el build (sin peticiones a terceros). El HTML se revalida siempre; los archivos de `/_astro/` llevan hash y se cachean un año. Healthcheck en `/healthz`.

> Antes de publicar, fija el dominio real en `SITE.url` (`src/config/site.ts`): se usa para el canonical y las etiquetas Open Graph.
