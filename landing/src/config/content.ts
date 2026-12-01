// Contenido de la página separado del marcado: editar aquí, no en los componentes.
import dashboard from '../assets/screens/dashboard.png';
import monitor from '../assets/screens/monitor.png';
import lab from '../assets/screens/lab.png';

export const screens = [
  { id: 'dashboard', label: 'Dashboard', caption: 'Estado general, ejecuciones recientes y lo que requiere atención.', src: dashboard },
  { id: 'monitor', label: 'Monitor', caption: 'Última ejecución, último éxito y próxima de cada job.', src: monitor },
  { id: 'lab', label: 'Lab', caption: 'Servicios por máquina con su estado en vivo.', src: lab },
];

export const features = [
  { icon: 'clock', title: 'Jobs', text: 'Tareas con cron, incluso varias expresiones por job. Retención por job y un log por ejecución.' },
  { icon: 'database', title: 'Bases de datos', text: 'Dump comprimido de MySQL o MariaDB, completo, solo estructura o por tablas.' },
  { icon: 'folder', title: 'Archivos', text: 'tar.gz de rutas remotas por SSH, sin agentes en los servidores.' },
  { icon: 'terminal', title: 'Scripts', text: 'Ejecuta un comando remoto por SSH, como un script Python con su venv, y guarda su salida.' },
  { icon: 'swap', title: 'Migración', text: 'Dump y restore entre servidores, comparación de esquemas y datos, y sincronización.' },
  { icon: 'grid', title: 'Lab', text: 'Tarjetas de servicios por máquina con estado en vivo. Autodescubrimiento opcional vía Portainer.' },
  { icon: 'alert', title: 'Avisos', text: 'Notificación cuando un job falla, se atrasa o se cuelga, vía ntfy.' },
  { icon: 'disk', title: 'Almacenamiento', text: 'Explorador de solo lectura de los discos de backups, con descarga.' },
];

export const steps = [
  { n: '1', title: 'Descargar', text: 'Dos archivos, sin clonar el código.' },
  { n: '2', title: 'Configurar', text: 'Base de datos, Redis y credenciales en el .env.' },
  { n: '3', title: 'Iniciar', text: 'Un comando. Las migraciones se aplican solas.' },
];

export const processes = [
  { name: 'web', text: 'Interfaz y API.' },
  { name: 'scheduler', text: 'Lanza los jobs según su cron.' },
  { name: 'queue', text: 'Los ejecuta uno a uno.' },
];

export const requirements = [
  'Docker y Docker Compose',
  'MySQL 8 o MariaDB 10.6+',
  'Redis 6+',
  'Acceso SSH por clave a tus servidores',
];
