=== Image Popup ===
Contributors: lulubumps
Tags: popup, image, announcements, lightbox, notices
Requires at least: 6.7
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 1.2.2
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Display image-only notices on selected WordPress pages with automatic or manual dismissal and a responsive layout.

== Description ==

Image Popup by Lulubumps lets you show an image notice without a visual builder or a third-party service. Create a notice, select an image from your WordPress Media Library, choose where it appears, and publish it.

* Create and manage multiple image notices independently.
* Target selected published pages or the whole public website.
* Set automatic dismissal between 1 and 300 seconds, or choose manual dismissal.
* Visitors can always close the notice with its close button, backdrop, or Escape key.
* The responsive dialog keeps images in proportion on mobile and desktop.
* If several notices match a page, the most recently published eligible notice is displayed.
* The plugin interface is available in English, Spanish, Brazilian Portuguese and European Portuguese.
* No plugin cookies, tracking, external runtime requests, subscriptions or paid features.

The plugin is designed for public imagery. It is not a private media storage solution; WordPress media URLs can be publicly accessible. Images should not contain confidential information.

Source code, build instructions and issue tracking: https://github.com/lulubumps/image-popup

== Installation ==

1. Upload the image-popup folder to the /wp-content/plugins/ directory, or install the plugin ZIP through Plugins > Add New Plugin > Upload Plugin.
2. Activate Image Popup through the Plugins menu in WordPress.
3. Open Image Popups > Add image notice.
4. Choose an image, dismissal mode, duration and target pages.
5. Publish to activate the notice. Change it to a draft to disable it.

Requires a theme that calls wp_footer and a current browser with native HTML dialog support.

== Frequently Asked Questions ==

= Does the plugin support multiple notices? =

Yes. Create multiple campaigns; only the most recently published eligible notice appears when more than one matches the current page.

= Can I display an image on selected pages only? =

Yes. Select specific published pages in the campaign editor, or choose the entire public site. No notice appears when the selected-page list is empty.

= What image formats are supported? =

JPEG, PNG, GIF, WebP and AVIF, subject to WordPress and server support. SVG files are not accepted.

= Can a visitor close the notice before its timer ends? =

Yes. Visitors can always dismiss it manually. Selecting manual-only mode disables the automatic timer.

= Does the notice show again? =

Yes. An eligible notice can display on each new page load. The plugin does not store visitor tracking or dismissal cookies.

= Can I translate the plugin? =

Yes. It uses the WordPress localization API and includes gettext translation catalogs for Spanish and Portuguese, with English source strings. WordPress uses the site or user profile language as appropriate. Image pixels and user-provided content are not translated automatically.

= What permissions are required to manage notices? =

The plugin uses the manage_options capability. On a standard single-site WordPress installation, this means administrators manage notices; editors, authors, contributors and subscribers cannot manage them.

= Why is the popup not showing? =

Check that the campaign is published, unprotected by a password, has a valid image, and targets the current page. If page caching is enabled, clear the cache after changing a notice. Private pages, password-protected pages, previews, feeds and 404 pages are excluded.

= Will deleting the plugin delete my media or notices? =

No. Deactivating or deleting plugin files does not automatically delete notice data or images.

= Does the plugin collect personal data or contact external services? =

No. The plugin uses WordPress local functionality, does not add visitor tracking or cookies, and does not send data to third-party services. WordPress itself or other installed plugins may have their own data handling.

== Changelog ==

= 1.2.2 =
* Added the WordPress.org contributor username and updated directory metadata.
* Hardened submission sanitization and image markup escaping.
* Registered the bundled translation path for just-in-time loading. Requires WordPress 6.7 or newer.

= 1.2.1 =
* Verified the editor and public image popup in Spanish, English and Brazilian Portuguese at desktop and mobile viewports.
* Added WordPress.org readme and expanded integration tests for WordPress user roles, REST access and nonces.

= 1.2.0 =
* Added native translations for English, Spanish, Brazilian Portuguese and European Portuguese.
* Excluded password-protected campaigns; improved selection of the static posts page.
* Expanded permission, nonce, and frontend tests.

= 1.1.0 =
* Separated data, administration, frontend and template components.
* Hardened input validation, image eligibility and campaign authorization.
* Added automated checks and multilingual developer documentation.

= 1.0.0 =
* Initial release with image notices, page targeting and automatic or manual dismissal.

== Upgrade Notice ==

= 1.2.2 =
Improves output escaping, input sanitization and translation loading. Existing notices and images are preserved.
