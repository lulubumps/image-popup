# Arquitectura y referencia del código

## Componentes

| Archivo | Responsabilidad |
| --- | --- |
| image-popup.php | Header de WordPress, constantes de versión/rutas, require_once y registro de hooks. |
| includes/class-lbp-config.php | Registro del post type, autorización, datos y validación. |
| includes/class-lbp-admin.php | Metabox, nonce por aviso, guardado con permisos y carga de biblioteca multimedia. |
| includes/class-lbp-frontend.php | Evaluación del contexto, búsqueda de avisos publicados por lotes de 50, selección y renderizado. |
| templates/admin-settings.php | Formulario y lista de páginas; salida escapada. |
| templates/popup.php | Dialog nativo con imagen y cierre accesible. |
| assets/admin.js | Selector WP Media, previsualización, búsqueda y modo de cierre. |
| assets/admin.css | Estilos del editor, limitados a los controles propios. |
| assets/popup.js | Máquina de estados: espera de imagen, apertura, temporizador, cierre, restitución de foco. |
| assets/popup.css | Fondo, imagen ajustable, cierre accesible y límites de viewport. |

## Ciclo de ejecución

1. WordPress carga el archivo principal y registra los hooks.
2. init registra lbp_image_popup (no público, sin REST, exportación ni navegación).
3. En el editor, add_meta_boxes agrega los campos; admin_enqueue_scripts carga los recursos locales y WP Media.
4. save_post valida capacidad, nonce específico, tipo y autosave/revisión. Normaliza y almacena metadatos.
5. En frontend, wp_enqueue_scripts excluye contextos sensibles y selecciona el aviso más reciente válido; solo entonces carga los recursos.
6. wp_footer imprime la plantilla. El JavaScript espera la imagen, abre el dialog y programa el cierre si corresponde.

## Datos y compatibilidad

Post type: lbp_image_popup. Meta key: _lbp_popup_config. La clave y los valores compatibles con 1.0 se conservan; no se escribe una tabla nueva.

| Clave | Tipo | Regla |
| --- | --- | --- |
| image | int | ID positivo de attachment raster elegible, o 0. |
| scope | string | selected (predeterminado) o all. |
| pages | int[] | IDs únicos de páginas publicadas. |
| seconds | int | 1–300, predeterminado 8. |
| mode | string | both (predeterminado) o manual. |

No se registran endpoints, tablas, cron, tokens, cookies ni opciones globales. La selección de páginas se evalúa en PHP; nunca se confía en JavaScript para autorizaciones. Las imágenes son recursos de la biblioteca de WordPress y pueden ser públicas por diseño de WordPress: el plugin no provee almacenamiento privado.

## Contratos de métodos

- LBP_Config::register(): define capacidades y visibilidad del CPT.
- LBP_Config::get(id): obtiene y normaliza los metadatos.
- LBP_Config::id(value): valida identificadores positivos sin coerciones de arrays.
- LBP_Config::normalize(raw): canoniza el esquema, comprueba los objetos y limita duración.
- LBP_Config::valid_image(id): verifica tipo, MIME, estado y padre no confidencial.
- LBP_Config::matches(config): revisa alcance y página consultada.
- LBP_Admin::init(): hooks administrativos.
- LBP_Admin::metabox(): registra la caja de configuración.
- LBP_Admin::fields(post): genera nonce y pasa datos a la plantilla.
- LBP_Admin::save(id, post): verifica autorización e intención y guarda solo esquema permitido.
- LBP_Admin::admin_assets(hook): carga assets en el editor correspondiente.
- LBP_Frontend::init(): hooks públicos.
- LBP_Frontend::front_assets(): selección y carga condicionada.
- LBP_Frontend::render(): comprueba de nuevo la imagen y renderiza.

## Internacionalización

El bootstrap registra el dominio image-popup y la carpeta languages/ en init (prioridad 0), antes del registro de etiquetas. Todas las cadenas del plugin usan funciones gettext de WordPress y se escapan según el contexto. Los PO son el origen editable, el POT incluye las 26 cadenas y los MO son compilados reproducibles; scripts/build-translations.py comprueba cobertura y lectura binaria. WordPress administra sus propias cadenas de núcleo y la selección del locale; la imagen y su texto alternativo son contenido del usuario.

## Mantenimiento

Mantener funciones de validación en el modelo; evitar HTML y reglas de negocio en bootstrap. No modificar el slug ni la clave de metadatos sin migración explícita. Escapar la salida según contexto, no concatenar HTML con texto sin escapar y no agregar dependencias o servicios externos sin revisión. Al modificar un asset, incrementar la versión para invalidar cachés.
