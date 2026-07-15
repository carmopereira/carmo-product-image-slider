<?php
/**
 * Plugin Name:       Carmo Product Image Slider
 * Description:       Displays a Flickity carousel with Fancybox lightbox for WooCommerce product gallery images.
 * Version:           0.1.7
 * Requires at least: 6.9
 * Requires PHP:      8.2
 * Author:            carmoopereira
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       carmo-product-image-slider
 *
 * @package CarmoProductImageSlider
 */

declare(strict_types=1);

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'CARMO_PISLIDER_PLUGIN_FILE', __FILE__ );

/**
 * Registers the block type(s) from the build metadata.
 */
function create_block_carmo_product_image_slider_block_init(): void {
	wp_register_block_types_from_metadata_collection( __DIR__ . '/build', __DIR__ . '/build/blocks-manifest.php' );
}
add_action( 'init', 'create_block_carmo_product_image_slider_block_init' );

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

	// Initialize Fancybox after scripts load.
	wp_add_inline_script(
		'fancybox',
		'document.addEventListener("DOMContentLoaded", function() { if (typeof Fancybox !== "undefined") { Fancybox.bind("[data-fancybox]"); } });'
	);
}
