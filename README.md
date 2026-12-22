# Image Popup para WordPress

![Version](https://img.shields.io/badge/version-1.2.0-blue)
![WordPress](https://img.shields.io/badge/WordPress-6.2%2B-21759b)
![PHP](https://img.shields.io/badge/PHP-7.4%2B-777bb4)
![License](https://img.shields.io/badge/license-GPL--2.0%2B-green)

**Español** · [English](docs/README.en.md) · [Português](docs/README.pt.md)

Un plugin ligero y gratuito para mostrar avisos exclusivamente con imágenes en WordPress. Desarrollado y mantenido por [Lulubumps](https://github.com/lulubumps).

## Características

| Función | Descripción |
| --- | --- |
| Biblioteca de medios | Selecciona o sube imágenes desde WordPress. |
| Varios avisos | Crea, publica, edita y desactiva avisos individualmente. |
| Selección de páginas | Elige páginas publicadas específicas o todo el sitio público. |
| Cierre automático | Duración de 1 a 300 segundos desde que carga la imagen. |
| Cierre manual | Botón visible, clic en el fondo o tecla Esc. |
| Responsive | Conserva la proporción de la imagen en móviles y escritorio. |
| Privacidad | Sin cookies propias, rastreo, CDN ni llamadas a servicios externos durante la ejecución. |

## Instalación

1. Descarga el [ZIP del código fuente](https://github.com/lulubumps/image-popup/archive/refs/heads/main.zip).
2. En WordPress, abre **Plugins → Añadir plugin → Subir plugin**.
3. Selecciona el ZIP, instala y activa **Image Popup**.
4. En el menú **Avisos de imagen → Añadir aviso**, crea tu primer aviso.

Requisitos: WordPress 6.2+, PHP 7.4+ y navegador moderno con soporte HTML dialog. El tema debe implementar wp_footer. Los formatos JPEG, PNG, GIF, WebP y AVIF dependen del soporte del servidor. No se admiten SVG ni archivos no gráficos.

## Cómo configurar un aviso

| Campo | Qué hace |
| --- | --- |
| Título | Identificación interna; no se muestra al visitante. |
| Imagen | Archivo de la biblioteca de medios. Añade texto alternativo descriptivo en la biblioteca. |
| Modo de cierre | Automático y manual, o solo manual. |
| Duración | Segundos; se ignora en modo manual. |
| Dónde mostrarlo | Páginas seleccionadas o todo el sitio público. |
| Publicación | Publicado = habilitado; borrador = desactivado. |

Cuando coinciden varios avisos, se muestra el publicado más recientemente. Si no hay páginas seleccionadas en modo específico, no se muestra nada. Cada nueva carga de una página elegible puede abrir el aviso otra vez. Las páginas privadas, protegidas con contraseña, vistas previas, feeds y errores 404 están excluidas.

## Estructura del repositorio

```text
image-popup/
├── image-popup.php       # Punto de entrada, constantes y registro de hooks
├── includes/            # Modelo, administración y lógica pública
├── templates/           # Plantillas PHP con salida escapada
├── assets/              # CSS y JavaScript separados por contexto
├── tests/               # Pruebas unitarias sin dependencias externas
├── languages/           # Catálogos PO/MO y plantilla POT
├── docs/                # Documentación técnica y traducciones
├── .github/workflows/   # Validación automática
├── SECURITY.md          # Política y resultados de revisión
├── CHANGELOG.md         # Historial de versiones
└── LICENSE              # GPL-2.0-or-later
```

- [Arquitectura y documentación técnica](docs/ARCHITECTURE.md)
- [Seguridad y modelo de amenazas](SECURITY.md)
- [Plan de pruebas en WordPress](docs/TESTING.md)
- [Historial de cambios](CHANGELOG.md)

## Actualización y solución de problemas

La versión 1.2 conserva el tipo de contenido y los metadatos de 1.0. No hace falta migración. Haz una copia de seguridad y sube el nuevo ZIP para reemplazar la versión instalada; conserva el mismo directorio del plugin cuando actualices. Si WordPress instaló el ZIP de GitHub con carpeta image-popup-main, utiliza ese mismo nombre de carpeta al reemplazarlo.

Si un aviso no aparece, comprueba la publicación, la imagen válida, la selección de páginas, la compatibilidad del tema y la caché. Vacía la caché de páginas tras modificar avisos. Desactivar el plugin no borra avisos ni imágenes. La desinstalación tampoco elimina datos automáticamente.

## Idiomas

La interfaz se traduce automáticamente según el idioma del sitio y el perfil de WordPress. Incluye inglés (idioma fuente), español (España, Chile y otras variantes latinoamericanas), portugués de Brasil y de Portugal. Los textos de las imágenes no se traducen.

Los archivos editables PO y la plantilla POT están en [languages/](languages/). Usa Poedit, Loco Translate o el flujo gettext de WordPress. Para regenerar los binarios MO: python3 scripts/build-translations.py.

## Desarrollo

```bash
php -l image-popup.php
php tests/config-test.php
node --check assets/admin.js
node --test tests/popup.test.js
```

Las pruebas unitarias usan dobles de WordPress o del DOM; no sustituyen las pruebas de integración.

## Licencia y autor

GPL-2.0-or-later. © Lulubumps. [Código fuente](https://github.com/lulubumps/image-popup).
