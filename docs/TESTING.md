# Plan de pruebas

## Pruebas locales

- node --check assets/admin.js y node --check assets/popup.js: sintaxis.
- node --test tests/popup.test.js: 6 casos de temporización, cierre manual, cancelación, carga fallida, fondo y duración inválida.
- php tests/config-test.php: 11 casos del modelo con stubs (IDs, adjuntos, privacidad, duración, alcance).
- find . -name '*.php' -print0 | xargs -0 -n1 php -l: sintaxis PHP.

## Pruebas de integración en iglesia.local

Ejecutar sobre un entorno de pruebas y devolver los avisos de prueba a borrador.

| Caso | Resultado esperado |
| --- | --- |
| Instalación nueva | Activación sin errores PHP y menú Image Popups. |
| Actualización 1.0 → 1.1 | Conserva campañas e imágenes válidas, sin migración. |
| Crear aviso | Selección y previsualización de raster, guardado correcto. |
| Cierre automático | Cierra tras la duración configurada, contada desde la carga. |
| Cierre manual | Permanece abierto hasta botón, fondo o Escape. |
| Página no elegida | No se imprime el dialog ni se cargan los assets públicos. |
| Todo el sitio | Visible en páginas públicas elegibles. |
| Borrador y papelera | No se muestran. |
| Más de 50 avisos | Selección continúa en el lote siguiente, sin bucle. |
| Imagen eliminada o inválida | No se muestra; el sitio funciona normalmente. |
| Admin frente a editor/suscriptor | Solo quien tiene manage_options puede gestionar campañas. |
| Nonce ausente, inválido o de otro aviso | No cambia la configuración. |
| ID negativo, array o referencia no válida | No se acepta como ID válido. |
| Adjuntos de contenido privado/protegido | Se rechazan; adjuntos propios de campaña son aceptados. |
| REST y URL directa | CPT no expuesto como ruta pública. |
| Vista privada, protegida, preview, 404 y feed | No hay aviso. |
| Móvil, teclado y lectores de pantalla | Imagen contenida, cierre visible, foco restaurado. |
| Caché | Purgar caché tras edición, verificar salida actualizada. |

## Estado de la revisión

Los 6 tests JavaScript locales se ejecutaron y pasaron. El intérprete PHP no está instalado en el entorno local de desarrollo; el lint PHP, el harness de 11 casos y los checks JavaScript fueron ejecutados en [GitHub Actions (run #1)](https://github.com/lulubumps/image-popup/actions/runs/51114886852) con estado Success. La ejecución reportó una advertencia de deprecación de Node 20 en checkout, por lo que la acción se actualizó a v7.0.1 anclada por SHA. Las pruebas end-to-end de la versión 1.1 requieren instalar el ZIP y usar una instancia WordPress.
