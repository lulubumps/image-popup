# Changelog

## 1.2.2 — 2026-12-22

- Actualiza metadatos de WordPress.org y añade el contributor lulubumps.
- Escapa el HTML de imagen al renderizar y sanitiza datos de formularios.
- Registra las traducciones locales para su carga bajo demanda. Requiere WordPress 6.7 o posterior.
- Amplía la matriz de integración a WordPress 7.2 y añade Plugin Check.

## 1.2.1 — 2026-12-22
- Añade readme.txt conforme al formato del directorio oficial de WordPress.
- Comprueba en WordPress 7.1.5 la interfaz española, inglesa y portuguesa brasileña y el popup en escritorio y móvil.
- Añade integración en WordPress aislado: roles reales, nonces, REST y rutas de administración mediante HTTP.
- Sin cambios en el esquema de los avisos.

## 1.2.0 — 2026-12-22
- Internacionalización nativa y 26 textos traducibles: inglés, español, portugués de Brasil y Portugal.
- Incluye POT, PO y MO, con generación y comprobación reproducible.
- Excluye campañas protegidas por contraseña, incluso si un filtro altera la consulta.
- Permite seleccionar la página estática de entradas y excluye índices de entradas protegidos.
- Añade pruebas de autorización, nonce, contextos públicos y paginación.
- Documenta pruebas reales de 1.1 en WordPress y vista móvil.

## 1.1.0 — 2026-12-22
- Refactor: bootstrap, modelo de datos, administrador, frontend y plantillas separados.
- Preserva el esquema de metadatos de 1.0.
- Endurece nonces por aviso, capacidades, IDs, referencias de páginas y validación de adjuntos.
- Excluye contenido privado o protegido y restringe exportación/navegación del CPT.
- Consulta de avisos en lotes.
- Documentación en español, inglés y portugués; referencia de arquitectura y plan de pruebas.
- Agrega tests unitarios JavaScript/PHP y workflow de validación.

## 1.0.0 — 2026-12-22
- Versión inicial: avisos de imagen, selección de páginas, duración y cierre manual.
