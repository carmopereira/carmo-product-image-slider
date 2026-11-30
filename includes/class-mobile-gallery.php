<?php
/**
 * Mobile gallery data access.
 *
 * @package CarmoProductImageSlider
 */

declare(strict_types=1);

namespace CarmoProductImageSlider;

defined( 'ABSPATH' ) || exit;

/**
 * Reads and writes the product's mobile-only (4:5) gallery.
 *
 * Stored like WooCommerce's own gallery: a comma-separated list of
 * attachment IDs in a single post meta value.
 */
final class Mobile_Gallery {

	public const META_KEY = '_carmo_pislider_mobile_gallery';

	/**
	 * Returns the mobile gallery attachment IDs for a product, in order.
	 *
	 * @param int $product_id Product post ID.
	 * @return int[]
	 */
	public static function get_ids( int $product_id ): array {
		$raw = (string) get_post_meta( $product_id, self::META_KEY, true );

		return self::sanitize_ids( $raw );
	}

	/**
	 * Saves the mobile gallery attachment IDs for a product.
	 *
	 * @param int    $product_id Product post ID.
	 * @param string $raw        Comma-separated attachment IDs.
	 */
	public static function save_ids( int $product_id, string $raw ): void {
		$ids = self::sanitize_ids( $raw );

		if ( empty( $ids ) ) {
			delete_post_meta( $product_id, self::META_KEY );
			return;
		}

		update_post_meta( $product_id, self::META_KEY, implode( ',', $ids ) );
	}

	/**
	 * Turns a comma-separated string into unique, existing image attachment IDs.
	 *
	 * @param string $raw Comma-separated attachment IDs.
	 * @return int[]
	 */
	public static function sanitize_ids( string $raw ): array {
		$ids = array_map( 'absint', explode( ',', $raw ) );
		$ids = array_filter( $ids, static fn ( int $id ): bool => $id > 0 && wp_attachment_is_image( $id ) );

		return array_values( array_unique( $ids ) );
	}
}
