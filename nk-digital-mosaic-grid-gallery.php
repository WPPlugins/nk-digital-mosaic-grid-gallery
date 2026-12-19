<?php
/**
 * Plugin Name:       NK Digital Mosaic Grid Gallery for Elementor
 * Description:       An Elementor widget that builds a mosaic (bento grid) gallery image by image: four cell sizes, precise cropping, hover overlay and a built-in lightbox.
 * Version:           1.0.4
 * Requires at least: 6.0
 * Requires PHP:      8.0
 * Requires Plugins:  elementor
 * Author:            NK Digital & Services
 * Author URI:        https://nkaydigit.com
 * License:           GPLv2 or later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       nk-digital-mosaic-grid-gallery
 * Domain Path:       /languages
 *
 * @package MosaicGridGallery
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'MOSAIC_GRID_GALLERY_VERSION', '1.0.4' );
define( 'MOSAIC_GRID_GALLERY_PATH', plugin_dir_path( __FILE__ ) );
define( 'MOSAIC_GRID_GALLERY_URL', plugin_dir_url( __FILE__ ) );

require_once MOSAIC_GRID_GALLERY_PATH . 'admin/admin-page.php';

/**
 * Tells the administrator that Elementor is required, instead of failing silently.
 */
function mosaic_grid_gallery_elementor_missing_notice() {
	if ( ! current_user_can( 'activate_plugins' ) ) {
		return;
	}
	echo '<div class="notice notice-warning is-dismissible"><p>'
		. esc_html__( 'NK Digital Mosaic Grid Gallery needs the Elementor plugin (the free version is enough).', 'nk-digital-mosaic-grid-gallery' )
		. '</p></div>';
}

add_action(
	'plugins_loaded',
	static function () {
		if ( ! did_action( 'elementor/loaded' ) ) {
			add_action( 'admin_notices', 'mosaic_grid_gallery_elementor_missing_notice' );
		}
	}
);

/**
 * Registers the Elementor widget.
 */
add_action(
	'elementor/widgets/register',
	static function ( $widgets_manager ) {
		require_once MOSAIC_GRID_GALLERY_PATH . 'includes/class-mosaic-grid-widget.php';
		$widgets_manager->register( new Mosaic_Grid_Widget() );
	}
);

/**
 * Registers the assets; the widget enqueues them only where it is used.
 */
add_action(
	'wp_enqueue_scripts',
	static function () {
		wp_register_style( 'mosaic-grid-gallery', MOSAIC_GRID_GALLERY_URL . 'assets/mosaic-grid-gallery.css', array(), MOSAIC_GRID_GALLERY_VERSION );
		wp_register_script( 'mosaic-grid-gallery', MOSAIC_GRID_GALLERY_URL . 'assets/mosaic-grid-gallery.js', array(), MOSAIC_GRID_GALLERY_VERSION, true );
	}
);
