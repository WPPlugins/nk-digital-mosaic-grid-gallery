=== NK Digital Mosaic Grid Gallery for Elementor ===
Contributors: nkdigital
Tags: gallery, elementor, mosaic, grid, lightbox
Requires at least: 6.0
Tested up to: 7.2
Requires PHP: 8.0
Stable tag: 1.0.4
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

An Elementor widget that builds a mosaic gallery image by image: four cell sizes, precise cropping, hover overlay and a built-in lightbox.

== Description ==

NK Digital Mosaic Grid Gallery adds **one Elementor widget** that composes a mosaic (bento grid) gallery from the images you pick, one by one.

The widget is complete: nothing is reserved, nothing is locked.

* **Cells**: image, title, link, orientation, and **four sizes** (small, normal, large, hero) to compose the mosaic.
* **Cropping**: subject position on **nine points**, zoom, and separate height multipliers for desktop and tablet.
* **Grid**: number of columns per device, dense packing, gap, corner radius.
* **Hover overlay**: three overlay styles, with separate opacities on desktop and mobile.
* **Lightbox**: built in, no external library.
* **Titles**: typography, color, alignment, padding.

= What this plugin does not do =

It contacts no server. No data leaves your site: the plugin calls no API, loads no font and no script from a third-party domain, and creates no database table.

= Elementor is required =

This plugin is an Elementor widget. WordPress asks you to install Elementor first; if Elementor is not active, the plugin says so on the admin screens and causes no error.

= Support =

Requests posted on the support forum are answered within **48 business hours**.

= Pro add-on =

A separate Pro add-on, hosted outside WordPress.org, adds a second mode that fills the mosaic automatically from your posts (or any public post type): taxonomy filter, ordering, pagination, category badge and a "Read more" link. The free plugin works fully on its own and never requires it.

= For developers =

The widget exposes three hooks:

* `mosaic_grid_gallery_modes` (filter): the list of source modes shown in the widget.
* `mosaic_grid_gallery_register_controls` (action): runs with the widget and a location (`content` or `style`) to add controls.
* `mosaic_grid_gallery_pre_render` (filter): return `true` after rendering another mode yourself.

== Installation ==

1. Install and activate Elementor.
2. Install NK Digital Mosaic Grid Gallery from the Plugins screen, then activate it.
3. In the Elementor editor, search for the "NK Digital Mosaic Grid Gallery" widget in the General category.

== Frequently Asked Questions ==

= Does the plugin work without Elementor? =

No. It is an Elementor widget: without Elementor active, it does not register and says so on the admin screens.

= Do my images leave my site? =

No. The plugin sends no request to any external server. Images stay in your media library and are served by your site.

= How many images can a mosaic hold? =

The plugin sets no limit. The practical limit is the reading comfort of the page.

= Does the lightbox need a third-party library? =

No, it is included in the plugin.

= Which fonts does it use? =

Your theme's fonts, or the typography you set in the widget. The plugin loads no web font.

== Screenshots ==

1. A mosaic built from cells of four sizes (hero, large, normal, small).
2. The same mosaic with a wider gap and larger rounded corners.
3. The same mosaic on a tablet-width screen: columns and spans adapt.

== Changelog ==

= 1.0.4 =
* Plugin renamed "NK Digital Mosaic Grid Gallery for Elementor"; text domain aligned with the new slug (nk-digital-mosaic-grid-gallery).
* The per-widget CSS is now added with wp_add_inline_style() instead of an inline style tag.

= 1.0.3 =
* Text domain aligned with the plugin slug (nk-mosaic-grid-gallery).

= 1.0.2 =
* Fix: with automatic packing (dense) on, the mosaic no longer leaves empty cells. Dense packing only moves cells, it never resizes them, so a gap that no remaining cell fits stayed empty; a neighbouring cell now grows into each gap, and the layout is computed again when the window is resized. Phones (one column) and packing off are unchanged.

= 1.0.1 =
* Fix: with Elementor, each image fills its whole cell again, centred (an Elementor rule left a band under the image or cropped it from the top).
* Fix: on phones (below 768 px), the mobile overlay opacity setting is applied (the rule was overridden by the overlay inline style).

= 1.0.0 =
* First release on WordPress.org.
