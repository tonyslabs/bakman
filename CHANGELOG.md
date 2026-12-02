# Changelog

Formato basado en [Keep a Changelog](https://keepachangelog.com/es-ES/1.1.0/); versionado [SemVer](https://semver.org/lang/es/).

## [1.2.2] - 2026-12-02

### Corrige
- Los backups de archivos y sistema que fallaban mostraban solo "ssh/tar falló:" sin motivo, porque el stderr de `tar` se descartaba en el servidor. Ahora el run muestra el código de salida y los errores reales (p. ej. `Permiso denegado` en un archivo), sin el ruido habitual de tar y ssh y con un tope de largo.

## [1.2.1] - 2026-12-02

### Corrige
- SSH → Targets mostraba `{{ $target->hostname }}` literal en la columna Conexión en vez de `usuario@host:puerto`.

## [1.2.0] - 2026-12-02

### Añade
- Ícono propio (una B y una M en matriz de puntos, con el punto rojo de la marca) como favicon de la web (`favicon.svg`, `favicon.ico`, `apple-touch-icon`) y de la landing.
- App móvil para Android, descargable como APK desde este release (`bakman-1.2.0.apk`): dashboard, monitor, detalle de cada job con historial y ejecución manual, y log de los scripts. Se conecta a tu propio servidor bakman por la API v1.
- La landing muestra capturas de la web (dashboard, monitor, jobs, bases de datos, almacenamiento y lab) y de la app móvil, con el botón de descarga del APK.

### Cambia
- Capturas del README actualizadas.

## [1.1.0] - 2026-12-01

### Cambia
- Rediseño de la interfaz: títulos cortos y neutros, tema oscuro unificado y tipografía propia, sobre la misma base visual.
- Capturas de pantalla en el README.

### Añade
- Landing estática independiente en `landing/` (Astro), con su propio Dockerfile y workflow.

## [1.0.0] - 2026-11-27

Primera versión pública.

### Incluye
- Dashboard con estado general, jobs fallidos/atrasados/colgados y uso de disco.
- Jobs programados con cron: copia de bases de datos (`mysqldump`), archivos por SSH (`tar.gz`) y scripts remotos con log por ejecución. Retención por job.
- Módulo Database: conexiones, migraciones entre servidores, comparación y sincronización de esquemas y datos.
- Almacenamiento multi-disco: explorador de solo lectura con descarga.
- Lab: tarjetas de servicios por máquina, con autodescubrimiento desde Portainer.
- Ajustes en la web (Portainer, ntfy, zona horaria, rutas y timeouts) sin reiniciar el contenedor.
- Avisos de jobs por ntfy.
- API v1 con Sanctum (dashboard, jobs, runs y logs).
- Imagen Docker `ghcr.io/tonyslabs/bakman` (`linux/amd64`, `linux/arm64`) y `docker-compose.yml` genérico: usa tu propia MariaDB/MySQL y Redis.

[1.2.2]: https://github.com/tonyslabs/bakman/releases/tag/v1.2.2
[1.2.1]: https://github.com/tonyslabs/bakman/releases/tag/v1.2.1
[1.2.0]: https://github.com/tonyslabs/bakman/releases/tag/v1.2.0
[1.1.0]: https://github.com/tonyslabs/bakman/releases/tag/v1.1.0
[1.0.0]: https://github.com/tonyslabs/bakman/releases/tag/v1.0.0
