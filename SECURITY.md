# Seguridad / Security

## Reportar vulnerabilidades

Usa [GitHub Security Advisories](https://github.com/lulubumps/image-popup/security/advisories) si está disponible la opción privada de reporte. Si no, solicita un canal privado al mantenedor sin publicar exploits, credenciales o datos personales en Issues.

## Alcance y metodología

Revisión manual basada en el enfoque de [Cloudflare Security Audit Skill](https://github.com/cloudflare/security-audit-skill): inventario de superficies de ataque, fronteras de confianza, revisión del flujo de datos, mitigaciones, pruebas reproducibles y registro de limitaciones. No se afirma haber ejecutado el flujo completo de auditoría independiente de Cloudflare.

Amenazas: visitante anónimo, usuario autenticado sin permisos administrativos, solicitud CSRF, configuración manipulada, adjuntos inválidos y exposición accidental de contenido. Un administrador con manage_options es un actor de confianza capaz de publicar imágenes. WordPress, PHP, el tema y otros plugins quedan fuera de este alcance.

| ID | Riesgo identificado en 1.0 | Cambio en 1.1 | Evidencia |
| --- | --- | --- | --- |
| IP-01 | IDs negativos o coerción permisiva mediante absint | Valida enteros positivos y referencias | Corrección por inspección; test PHP en CI |
| IP-02 | Nonce compartido entre avisos | Nonce específico del ID y edit_post | Corrección por inspección; integración pendiente |
| IP-03 | Imagen de contenido privado o protegido seleccionable | Comprueba padre, estado y tipo visible; excepción explícita para adjuntos propios de campaña | Corrección por inspección; test PHP en CI |
| IP-04 | Alcance/metadata persistida no normalizada | Validación nuevamente al leer, scope falla cerrado | Corrección por inspección; test PHP en CI |
| IP-05 | CPT interno disponible para exportaciones y posibles menús | can_export, show_in_nav_menus, show_in_admin_bar desactivados | Configuración revisada |
| IP-06 | Consulta sin límite de todos los avisos | Lotes de 50 con offset explícito | Revisión estática; prueba de integración pendiente |

## Controles

- CRUD requiere manage_options y guardado requiere capacidad edit_post e intención mediante nonce.
- No hay endpoints propios, consultas SQL manuales, paquetes runtime externos, secretos ni actualización remota automática.
- Carga de archivos delegada a WordPress; allowlist de MIME raster; archivos SVG rechazados.
- Salida escapada con funciones WordPress y DOM seguro sin innerHTML.
- No hay REST ni rutas públicas para el CPT. Las páginas privadas y con contraseña están excluidas.
- Los assets se sirven desde el propio plugin. Las insignias externas del README son documentación y no parte del runtime.

## Estado de verificación

- Confirmado mediante código: controles anteriores y correcciones.
- Ejecutado: sintaxis JavaScript y seis pruebas unitarias del dialog localmente; [GitHub Actions run #1](https://github.com/lulubumps/image-popup/actions/runs/51114886852) completó con éxito el lint PHP, los 11 casos unitarios de PHP y los checks JavaScript.
- Pendiente: verificación independiente de autorización y CSRF, integración en WordPress, caché, compatibilidad entre versiones y navegadores.
- Limitación: las URLs de archivos multimedia que WordPress almacena pueden seguir siendo públicas incluso si su contenido padre es privado. Este plugin no es un sistema de almacenamiento protegido y no debe usarse para publicar imágenes confidenciales.
- Mantener WordPress, PHP, temas y otros plugins actualizados. No se garantiza ausencia de vulnerabilidades.

## Despliegue

Repositorio público sin configuraciones locales. No publicar wp-config.php, backups, logs, bases de datos, credenciales ni archivos multimedia privados. El workflow usa permisos de solo lectura y checkout anclado al SHA de una versión oficial (v7.0.1), sin secretos ni despliegue automático. La ejecución inicial advirtió sobre una versión antigua de Node utilizada por checkout y se actualizó la acción.

## Revisión 1.2.0

- IP-07: una campaña publicada con contraseña podía entrar en la selección de 1.1 por inspección del código. En 1.2 se excluye en la consulta y se comprueba el estado y contraseña de nuevo antes de elegirla. Prueba de regresión PHP en CI.
- IP-08: selección de la página de entradas estática no coincidía con is_page(). Se añadió soporte explícito y se excluye un índice protegido o no publicado.
- Se agregaron diez casos de autorización/nonce y siete casos de contexto frontend y lotes mediante stubs WordPress. No reemplazan roles y nonces reales.
- Pruebas de rutas directas/REST y ausencia de assets en 404 y página no seleccionada confirmadas en 1.1 con sesión administrativa. Consulta [la matriz de pruebas](docs/TESTING.md) para evidencias y limitaciones.

## Revisión 1.2.1

- Pruebas manuales de tres idiomas y dos tamaños de pantalla en iglesia.local (WordPress 7.1.5), con cierre automático/manual; configuración original restaurada.
- Pruebas nuevas de roles y nonces usando WordPress real en CI, con inicio de sesión HTTP y rutas de administración. Las credenciales estáticas del servicio MySQL son exclusivamente fixtures aislados en el runner; las contraseñas de usuarios de prueba se generan aleatoriamente y el archivo temporal no se publica.
- readme.txt conforme al formato de WordPress.org. No se ha enviado el plugin al directorio ni ejecutado una auditoría integral independiente de Cloudflare.

- Resultado confirmado en [GitHub Actions #4](https://github.com/lulubumps/image-popup/actions/runs/51133245518): validación y ambas instalaciones de WordPress completaron con éxito. Se corrigió además la definición duplicada de ABSPATH del fixture CI; no afectaba el runtime del plugin.
