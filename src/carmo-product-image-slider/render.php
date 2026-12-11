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

$carmo_pislider_gallery_image_ids = array_map( 'intval', $product->get_gallery_image_ids() );
$carmo_pislider_mobile_image_ids  = CarmoProductImageSlider\Mobile_Gallery::get_ids( $product->get_id() );

if ( empty( $carmo_pislider_gallery_image_ids ) && empty( $carmo_pislider_mobile_image_ids ) ) {
	return;
}

// Enqueue vendor assets (Flickity + PhotoSwipe).
carmo_product_image_slider_enqueue_vendor_assets();

$carmo_pislider_has_mobile = ! empty( $carmo_pislider_mobile_image_ids );

$carmo_pislider_flickity_options = array(
	'cellAlign'       => 'left',
	'contain'         => true,
	'wrapAround'      => true,
	'pageDots'        => true,
	'prevNextButtons' => true,
);

// With a mobile gallery there are two carousels; CSS media queries decide
// which one is shown, and watchCSS makes Flickity only run on that one.
if ( $carmo_pislider_has_mobile ) {
	$carmo_pislider_flickity_options['watchCSS'] = true;
}

$carmo_pislider_carousels = array(
	array(
		'ids'   => $carmo_pislider_gallery_image_ids,
		'class' => $carmo_pislider_has_mobile ? 'carousel carousel--desktop' : 'carousel',
	),
);

if ( $carmo_pislider_has_mobile ) {
	$carmo_pislider_carousels[] = array(
		'ids'   => $carmo_pislider_mobile_image_ids,
		'class' => 'carousel carousel--mobile',
	);
}

// The hidden carousel's images must not download: lazy images inside a
// display:none parent are never fetched, so force lazy when both exist.
$carmo_pislider_image_attr = $carmo_pislider_has_mobile ? array( 'loading' => 'lazy' ) : array();
?>
<div <?php echo wp_kses_data( get_block_wrapper_attributes() ); ?>>
	<?php foreach ( $carmo_pislider_carousels as $carmo_pislider_carousel ) :
		if ( empty( $carmo_pislider_carousel['ids'] ) ) {
			continue;
		}
	?>
	<div class="<?php echo esc_attr( $carmo_pislider_carousel['class'] ); ?>" data-flickity='<?php echo esc_attr( (string) wp_json_encode( $carmo_pislider_flickity_options ) ); ?>'>
		<?php foreach ( $carmo_pislider_carousel['ids'] as $carmo_pislider_image_id ) :
			// Full-size URL and dimensions: PhotoSwipe needs the size up front.
			$carmo_pislider_full = wp_get_attachment_image_src( $carmo_pislider_image_id, 'full' );

			if ( ! $carmo_pislider_full ) {
				continue;
			}

			// Outputs width, height, srcset, sizes and alt so the browser
			// reserves the image's space before it loads.
			$carmo_pislider_image_html = wp_get_attachment_image( $carmo_pislider_image_id, 'large', false, $carmo_pislider_image_attr );
		?>
			<a class="carousel-cell" href="<?php echo esc_url( $carmo_pislider_full[0] ); ?>" data-pswp-width="<?php echo esc_attr( (string) $carmo_pislider_full[1] ); ?>" data-pswp-height="<?php echo esc_attr( (string) $carmo_pislider_full[2] ); ?>">
				<?php echo wp_kses_post( $carmo_pislider_image_html ); ?>
			</a>
		<?php endforeach; ?>
	</div>
	<?php endforeach; ?>
</div>
