<?php
/**
 * Renders the Product Image Slider block on the front end.
 *
 * @var array    $attributes The block attributes.
 * @var string   $content    The block default content.
 * @var WP_Block $block      The block instance.
 */

declare(strict_types=1);

global $product;

if ( ! $product instanceof WC_Product ) {
	return;
}

$gallery_image_ids = $product->get_gallery_image_ids();

if ( empty( $gallery_image_ids ) ) {
	return;
}

// Enqueue vendor assets (Flickity + Fancybox).
carmo_product_image_slider_enqueue_vendor_assets();

$flickity_options = wp_json_encode(
	array(
		'cellAlign' => 'left',
		'contain'   => true,
		'wrapAround' => true,
		'pageDots'  => true,
		'prevNextButtons' => true,
	)
);
?>
<div <?php echo get_block_wrapper_attributes(); ?>>
	<div class="carousel" data-flickity='<?php echo esc_attr( $flickity_options ); ?>'>
		<?php foreach ( $gallery_image_ids as $image_id ) :
			$full_url  = wp_get_attachment_image_url( (int) $image_id, 'full' );
			$thumb_url = wp_get_attachment_image_url( (int) $image_id, 'large' );
			$alt_text  = get_post_meta( (int) $image_id, '_wp_attachment_image_alt', true );

			if ( ! $full_url ) {
				continue;
			}
		?>
			<a class="carousel-cell" data-fancybox="gallery" href="<?php echo esc_url( $full_url ); ?>">
				<img src="<?php echo esc_url( $thumb_url ); ?>" alt="<?php echo esc_attr( $alt_text ); ?>" />
			</a>
		<?php endforeach; ?>
	</div>
</div>
