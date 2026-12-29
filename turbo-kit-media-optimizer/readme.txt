=== Turbo Kit Media Optimizer ===
Contributors:       safi3487
Tags:               webp, image optimization, compress images, media optimizer, convert images
Requires at least:  5.8
Tested up to:       7.2
Requires PHP:       7.4
Stable tag:         1.1.2
License:            GPLv2 or later
License URI:        https://www.gnu.org/licenses/gpl-2.0.html

Convert images to WebP, compress them under a target size, bulk optimize your library and find unused images. Runs on your own server.

== Description ==

**Turbo Kit Media Optimizer** is a free image optimization plugin for WordPress. It converts your images to WebP format, compresses them to your target file size, and includes an unused image finder to clean up your media library.

= ✨ Key Features =

* **Auto WebP Conversion** — New image uploads are automatically converted to WebP on the fly
* **Bulk Optimizer** — Convert your entire existing media library with a real-time progress bar
* **Smart Compression** — Iteratively reduces quality until your target file size is hit (default 100KB)
* **Thumbnail Conversion** — All registered WordPress image sizes are converted too
* **Unused Image Finder** — Checks post content, post meta (including serialized and JSON data from page builders and ACF), term meta, options, theme mods, widgets and profile images. An image is listed only when neither its ID nor any of its file names is found, and the list is checked again on the server before anything is deleted
* **Setup Wizard** — On first install, a beautiful animated wizard checks your server and guides you through setup
* **Clear Dashboard** — Stat cards, activity log and real-time progress
* **Keep Originals Option** — Optionally keep your original JPG/PNG files alongside WebP versions
* **Reset & Re-optimize** — Reset optimization status and re-process any or all images

= 🖥 Server Requirements =

* **Imagick** PHP extension (recommended — best quality)
* OR **GD** library with WebP support (fallback)
* PHP 7.4 or higher
* WordPress 5.8 or higher

= 🔒 Privacy & Safety =

* No data is sent to external servers and no external files are loaded
* All processing happens on your own server with Imagick or GD
* No tracking, no analytics, no phone home
* Deleting the plugin removes its settings, log table and status data (converted images stay in your Media Library)

== Installation ==

1. Upload the `turbo-kit-media-optimizer` folder to `/wp-content/plugins/`
2. Activate the plugin through the **Plugins** menu in WordPress
3. The setup wizard will launch automatically — follow the 3 steps
4. Go to **⚡ Turbo Kit** in the admin menu to access the dashboard

== Frequently Asked Questions ==

= Does this work with Elementor? =
Yes. The plugin works independently of your page builder. WebP images are served to any browser that supports them.

= Will my existing images be converted automatically? =
No — existing images need to be processed using the Bulk Optimizer tool in the dashboard. Only new uploads are converted automatically (if the setting is on).

= What if my server does not support Imagick or GD? =
The setup wizard will detect this and warn you. You can still install the plugin — once you enable the library from your hosting panel, it will work.

= Is the original file deleted? =
Only if you turn off the "Keep Originals" setting. By default, original files are kept. Turn it off only if your posts don't link to the old JPG/PNG files directly, because those links will break once the originals are deleted.

= Can I undo the optimization? =
You can use the "Reset All" button to clear the optimization status, but the original files are only recoverable if you had "Keep Originals" enabled.

= Is this safe for a live site? =
Yes. The plugin processes images on your server without any downtime. The bulk optimizer uses small batches (5 images at a time) to prevent timeouts.

== Screenshots ==

1. Setup wizard — animated server check
2. Setup wizard — configure settings
3. Main dashboard — stat cards and bulk optimizer
4. Unused images finder — scan results grid
5. Settings panel with toggle switches

== Changelog ==

= 1.1.2 =
* Author details updated

= 1.1.1 =
* WebP files never overwrite an existing file; a free file name is used instead
* Unused image finder now also checks options, theme mods, widgets, term meta and serialized or JSON data, and re-checks each image on the server before deleting
* New tkmo_attachment_in_use filter to protect images from the unused list

= 1.1.0 =
* Renamed from "WP Turbo Kit" to "Turbo Kit Media Optimizer"; settings carry over from the older build
* Removed the built-in GitHub updater; updates now come from WordPress.org
* Admin screen no longer loads Google Fonts
* Escaped all admin output and secured the "Re-run Setup" link with a nonce
* Added uninstall cleanup
* Uses dbDelta for the log table and wp_delete_file for file removal

= 1.0.0 =
* Initial release
* Auto WebP conversion on upload
* Bulk optimizer with progress bar
* Unused image scanner and deleter
* Animated setup wizard
* Premium dashboard UI

== Upgrade Notice ==

= 1.1.1 =
Safer WebP file names and a more careful unused image finder.

= 1.1.0 =
Security hardening and WordPress.org readiness. No settings change.

= 1.0.0 =
Initial release. No upgrade steps required.
