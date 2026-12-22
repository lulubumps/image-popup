# Image Popup for WordPress

[Español](../README.md) · **English** · [Português](README.pt.md)

A lightweight, free plugin by [Lulubumps](https://github.com/lulubumps) for displaying image-only notices on WordPress websites.

## Features

| Feature | Description |
| --- | --- |
| Media Library | Select or upload images using WordPress. |
| Multiple notices | Create, publish, edit and disable notices independently. |
| Page targeting | Choose specific published pages or the entire public site. |
| Automatic dismissal | 1–300 seconds, starting when the image loads. |
| Manual dismissal | Close button, backdrop click or Escape key. |
| Responsive | Preserves aspect ratio on mobile and desktop. |
| Privacy | No plugin cookies, tracking, CDN or external service calls at runtime. |

## Installation

1. Download the [source ZIP](https://github.com/lulubumps/image-popup/archive/refs/heads/main.zip).
2. Open **Plugins → Add New Plugin → Upload Plugin** in WordPress.
3. Upload the ZIP, install and activate **Image Popup**.
4. Open **Image Popups → Add notice** in the admin menu.

Requires WordPress 6.2+, PHP 7.4+, a modern browser supporting HTML dialog and a theme implementing wp_footer. JPEG, PNG, GIF, WebP and AVIF support depends on the server. SVG and non-image files are rejected.

## Configure a notice

| Field | Description |
| --- | --- |
| Title | Internal identification only; not displayed to visitors. |
| Image | Media Library attachment; add descriptive alternative text in the Library. |
| Dismissal mode | Automatic and manual, or manual only. |
| Duration | Seconds; ignored in manual mode. |
| Targeting | Specific pages or the entire public site. |
| Publish status | Published = enabled; draft = disabled. |

If multiple notices match, the newest published one wins. Empty page selection matches nothing. Every eligible page load may show the notice again. Private and password-protected pages, previews, feeds and 404s are excluded.

## Repository layout

- image-popup.php — bootstrap, constants and hooks.
- includes/ — data model, administration and frontend logic.
- templates/ — escaped PHP markup.
- assets/ — scoped admin and public JavaScript/CSS.
- tests/ — dependency-free unit tests.
- docs/ — technical documentation and translations.
- .github/workflows/ — automated validation.

[Architecture](ARCHITECTURE.md) · [Security](../SECURITY.md) · [WordPress test plan](TESTING.md) · [Changelog](../CHANGELOG.md)

## Updating and troubleshooting

Version 1.2 preserves the 1.0 post type and metadata; no data migration is required. Back up the site, then install the updated ZIP using the same plugin directory (including image-popup-main if that was the original GitHub ZIP directory).

Check publication status, valid image, page selection, theme compatibility and page cache if a notice is missing. Purge page caches after campaign changes. Deactivation or uninstallation does not automatically delete campaign data or media.

## Languages

WordPress automatically uses the site or user profile locale. English is the source language; the plugin bundles Spanish (Spain, Chile and other Latin American locales), Brazilian Portuguese and European Portuguese. Image content is not translated. Edit PO catalogs or use the POT template in [languages/](../languages/); regenerate MO files with python3 scripts/build-translations.py.

## Development

Run php -l image-popup.php, php tests/config-test.php, node --check assets/admin.js and node --test tests/popup.test.js. Unit tests use stubs and do not replace live integration tests.

## License

GPL-2.0-or-later. © Lulubumps.
