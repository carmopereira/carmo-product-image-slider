<?php
/**
 * Plugin Name:       Carmo Product Image Slider
 * Plugin URI:        https://github.com/carmopereira/carmo-product-image-slider
 * Description:       Displays a Flickity carousel with PhotoSwipe lightbox for WooCommerce product gallery images.
 * Version:           0.1.19
 * Requires at least: 6.9
 * Requires PHP:      8.2
 * Requires Plugins:  woocommerce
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
 * Enqueues Flickity and PhotoSwipe vendor assets.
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

	// PhotoSwipe 5 (MIT). Prefixed handles: WooCommerce registers its own
	// PhotoSwipe 4 under "photoswipe".
	wp_enqueue_style(
		'carmo-pislider-photoswipe',
		$plugin_url . 'photoswipe.css',
		array(),
		(string) filemtime( $plugin_dir . 'photoswipe.css' )
	);

	// WooCommerce's ".woocommerce img { max-width: 100% }" has the same
	// specificity as PhotoSwipe's reset, loads later and squeezes the
	// lightbox image to 0px wide.
	wp_add_inline_style( 'carmo-pislider-photoswipe', '.pswp .pswp__img{max-width:none}' );

	wp_enqueue_script(
		'carmo-pislider-photoswipe',
		$plugin_url . 'photoswipe.umd.min.js',
		array(),
		(string) filemtime( $plugin_dir . 'photoswipe.umd.min.js' ),
		true
	);

	wp_enqueue_script(
		'carmo-pislider-photoswipe-lightbox',
		$plugin_url . 'photoswipe-lightbox.umd.min.js',
		array( 'carmo-pislider-photoswipe' ),
		(string) filemtime( $plugin_dir . 'photoswipe-lightbox.umd.min.js' ),
		true
	);

	// Opens PhotoSwipe from the carousel and keeps hidden cells out of the focus order.
	$plugin_js_url = plugins_url( 'assets/js/', CARMO_PISLIDER_PLUGIN_FILE );
	$plugin_js_dir = plugin_dir_path( CARMO_PISLIDER_PLUGIN_FILE ) . 'assets/js/';

	wp_enqueue_script(
		'carmo-product-image-slider',
		$plugin_js_url . 'slider.js',
		array( 'flickity', 'carmo-pislider-photoswipe-lightbox' ),
		(string) filemtime( $plugin_js_dir . 'slider.js' ),
		true
	);
}
