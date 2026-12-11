<?php
/**
 * Plugin Name:       Carmo Product Image Slider
 * Plugin URI:        https://github.com/carmopereira/carmo-product-image-slider
 * Description:       Displays a Flickity carousel with Fancybox lightbox for WooCommerce product gallery images.
 * Version:           0.1.18
 * Requires at least: 6.9
 * Requires PHP:      8.2
 * Author:            João Carmo Pereira
 * Author URI:        https://profiles.wordpress.org/carmopereira/
 * License:           GPLv2 or later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       carmo-product-image-slider
 * Domain Path:       /languages
 *
 * @package CarmoProductImageSlider
 */

declare(strict_types=1);

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'CARMO_PISLIDER_PLUGIN_FILE', __FILE__ );

require_once __DIR__ . '/includes/class-mobile-gallery.php';

if ( is_admin() ) {
	require_once __DIR__ . '/includes/admin/class-mobile-gallery-meta-box.php';
	( new CarmoProductImageSlider\Admin\Mobile_Gallery_Meta_Box() )->register();
}

// Updates from GitHub releases. The WordPress.org build leaves this file out
// (.distignore, npm run plugin-zip:wporg), so that copy updates from the directory.
if ( file_exists( __DIR__ . '/includes/class-github-updater.php' ) ) {
	require_once __DIR__ . '/includes/class-github-updater.php';
	( new CarmoProductImageSlider\GitHub_Updater( __FILE__, 'carmopereira/carmo-product-image-slider' ) )->register();
}

/**
 * Registers the block type(s) from the build metadata.
 */
function carmo_product_image_slider_block_init(): void {
	wp_register_block_types_from_metadata_collection( __DIR__ . '/build', __DIR__ . '/build/blocks-manifest.php' );
}
add_action( 'init', 'carmo_product_image_slider_block_init' );

/**
 * Enqueues Flickity and Fancybox vendor assets.
 * Called from render.php so it only loads when the block is actually rendered.
 */
function carmo_product_image_slider_enqueue_vendor_assets(): void {
	$plugin_url = plugins_url( 'assets/vendor/', CARMO_PISLIDER_PLUGIN_FILE );
	$plugin_dir = plugin_dir_path( CARMO_PISLIDER_PLUGIN_FILE ) . 'assets/vendor/';

	// Flickity CSS.
	wp_enqueue_style(
		'flickity',
		$plugin_url . 'flickity.css',
		array(),
		filemtime( $plugin_dir . 'flickity.css' )
	);

	// Flickity JS.
	wp_enqueue_script(
		'flickity',
		$plugin_url . 'flickity.pkgd.min.js',
		array(),
		filemtime( $plugin_dir . 'flickity.pkgd.min.js' ),
		true
	);

	// Fancybox CSS.
	wp_enqueue_style(
		'fancybox',
		$plugin_url . 'fancybox.css',
		array(),
		filemtime( $plugin_dir . 'fancybox.css' )
	);

	// Fancybox JS.
	wp_enqueue_script(
		'fancybox',
		$plugin_url . 'fancybox.umd.js',
		array(),
		filemtime( $plugin_dir . 'fancybox.umd.js' ),
		true
	);

	// Binds Fancybox and keeps hidden carousel cells out of the focus order.
	$plugin_js_url = plugins_url( 'assets/js/', CARMO_PISLIDER_PLUGIN_FILE );
	$plugin_js_dir = plugin_dir_path( CARMO_PISLIDER_PLUGIN_FILE ) . 'assets/js/';

	wp_enqueue_script(
		'carmo-product-image-slider',
		$plugin_js_url . 'slider.js',
		array( 'flickity', 'fancybox' ),
		(string) filemtime( $plugin_js_dir . 'slider.js' ),
		true
	);
}
