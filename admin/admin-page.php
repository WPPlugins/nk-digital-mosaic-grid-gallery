<?php
/**
 * Settings screen of NK Digital Mosaic Grid Gallery.
 *
 * Sober by design: no notice on other screens, nothing injected in the public
 * site, no account, no key, no network call. One page under Settings.
 *
 * @package MosaicGridGallery
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action(
	'admin_menu',
	static function () {
		add_options_page(
			__( 'NK Digital Mosaic Grid Gallery', 'nk-digital-mosaic-grid-gallery' ),
			__( 'NK Digital Mosaic Grid Gallery', 'nk-digital-mosaic-grid-gallery' ),
			'manage_options',
			'mosaic-grid-gallery',
			'mosaic_grid_gallery_render_admin_page'
		);
	}
);

/**
 * Renders the information page. It saves nothing: the plugin has no global
 * setting, everything is set in the widget.
 */
function mosaic_grid_gallery_render_admin_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	$elementor_active = did_action( 'elementor/loaded' ) || defined( 'ELEMENTOR_VERSION' );
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'NK Digital Mosaic Grid Gallery', 'nk-digital-mosaic-grid-gallery' ); ?></h1>
		<p><?php esc_html_e( 'This plugin has no global settings: everything is set in the widget, directly in the Elementor editor.', 'nk-digital-mosaic-grid-gallery' ); ?></p>

		<h2><?php esc_html_e( 'Status', 'nk-digital-mosaic-grid-gallery' ); ?></h2>
		<table class="widefat striped" style="max-width:640px;">
			<tbody>
				<tr>
					<td><?php esc_html_e( 'Elementor', 'nk-digital-mosaic-grid-gallery' ); ?></td>
					<td>
						<?php
						echo $elementor_active
							? esc_html__( 'active: the widget is available in the General category.', 'nk-digital-mosaic-grid-gallery' )
							: esc_html__( 'inactive: the widget cannot register until Elementor is activated.', 'nk-digital-mosaic-grid-gallery' );
						?>
					</td>
				</tr>
				<tr>
					<td><?php esc_html_e( 'Calls to external servers', 'nk-digital-mosaic-grid-gallery' ); ?></td>
					<td><?php esc_html_e( 'none', 'nk-digital-mosaic-grid-gallery' ); ?></td>
				</tr>
				<tr>
					<td><?php esc_html_e( 'Support', 'nk-digital-mosaic-grid-gallery' ); ?></td>
					<td><?php esc_html_e( 'WordPress.org support forum, answered within 48 business hours.', 'nk-digital-mosaic-grid-gallery' ); ?></td>
				</tr>
			</tbody>
		</table>

		<h2><?php esc_html_e( 'Pro version', 'nk-digital-mosaic-grid-gallery' ); ?></h2>
		<p style="max-width:640px;">
			<?php esc_html_e( 'The free version builds a mosaic from the images you pick, with nothing locked.', 'nk-digital-mosaic-grid-gallery' ); ?>
			<?php esc_html_e( 'A separate Pro add-on adds a second mode that fills the mosaic automatically from your posts: taxonomy filter, ordering, pagination, category badge and a "Read more" link.', 'nk-digital-mosaic-grid-gallery' ); ?>
		</p>
		<p style="max-width:640px;color:#555;">
			<?php esc_html_e( 'Nothing is required to use the free version: no account, no key, no connection.', 'nk-digital-mosaic-grid-gallery' ); ?>
		</p>
	</div>
	<?php
}
