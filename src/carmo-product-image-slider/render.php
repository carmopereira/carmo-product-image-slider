<?php
/**
 * Renders the Product Image Slider block on the front end.
 *
 * @var array    $attributes The block attributes.
 * @var string   $content    The block default content.
 * @var WP_Block $block      The block instance.
 */

declare(strict_types=1);

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

global $product;

if ( ! $product instanceof WC_Product ) {
	return;
}

$carmo_pislider_gallery_image_ids = $product->get_gallery_image_ids();

if ( empty( $carmo_pislider_gallery_image_ids ) ) {
	return;
}

// Enqueue vendor assets (Flickity + Fancybox).
carmo_product_image_slider_enqueue_vendor_assets();

$carmo_pislider_flickity_options = wp_json_encode(
	array(
		'cellAlign' => 'left',
		'contain'   => true,
		'wrapAround' => true,
		'pageDots'  => true,
		'prevNextButtons' => true,
	)
);
?>
<div <?php echo wp_kses_data( get_block_wrapper_attributes() ); ?>>
	<div class="carousel" data-flickity='<?php echo esc_attr( $carmo_pislider_flickity_options ); ?>'>
		<?php foreach ( $carmo_pislider_gallery_image_ids as $carmo_pislider_image_id ) :
			$carmo_pislider_full_url  = wp_get_attachment_image_url( (int) $carmo_pislider_image_id, 'full' );
			$carmo_pislider_thumb_url = wp_get_attachment_image_url( (int) $carmo_pislider_image_id, 'large' );
			$carmo_pislider_alt_text  = get_post_meta( (int) $carmo_pislider_image_id, '_wp_attachment_image_alt', true );

			if ( ! $carmo_pislider_full_url ) {
				continue;
			}
		?>
			<a class="carousel-cell" data-fancybox="gallery" href="<?php echo esc_url( $carmo_pislider_full_url ); ?>">
				<img src="<?php echo esc_url( $carmo_pislider_thumb_url ); ?>" alt="<?php echo esc_attr( $carmo_pislider_alt_text ); ?>" />
			</a>
		<?php endforeach; ?>
	</div>
</div>
