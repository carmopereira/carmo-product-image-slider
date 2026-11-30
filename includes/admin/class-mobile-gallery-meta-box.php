<?php
/**
 * Product edit screen meta box for the mobile gallery.
 *
 * @package CarmoProductImageSlider
 */

declare(strict_types=1);

namespace CarmoProductImageSlider\Admin;

use CarmoProductImageSlider\Mobile_Gallery;

defined( 'ABSPATH' ) || exit;

/**
 * Adds a "Mobile gallery (4:5)" box to the product sidebar, next to
 * WooCommerce's own "Product gallery" box.
 */
final class Mobile_Gallery_Meta_Box {

	private const NONCE_ACTION = 'carmo_pislider_save_mobile_gallery';
	private const NONCE_FIELD  = 'carmo_pislider_mobile_gallery_nonce';
	private const INPUT_NAME   = 'carmo_pislider_mobile_gallery';
	private const HANDLE       = 'carmo-pislider-mobile-gallery';

	/**
	 * Hooks the meta box into WordPress.
	 */
	public function register(): void {
		add_action( 'add_meta_boxes_product', array( $this, 'add_meta_box' ) );
		add_action( 'save_post_product', array( $this, 'save' ) );
		add_action( 'admin_enqueue_scripts', array( $this, 'enqueue_assets' ) );
	}

	/**
	 * Registers the meta box on the product edit screen.
	 */
	public function add_meta_box(): void {
		add_meta_box(
			'carmo-pislider-mobile-gallery',
			__( 'Mobile gallery (4:5)', 'carmo-product-image-slider' ),
			array( $this, 'render' ),
			'product',
			'side',
			'low'
		);
	}

	/**
	 * Outputs the meta box contents.
	 *
	 * @param \WP_Post $post Current product post.
	 */
	public function render( \WP_Post $post ): void {
		$ids = Mobile_Gallery::get_ids( (int) $post->ID );

		wp_nonce_field( self::NONCE_ACTION, self::NONCE_FIELD );
		?>
		<p class="description">
			<?php esc_html_e( 'Shown instead of the product gallery on phones. Leave empty to use the product gallery everywhere.', 'carmo-product-image-slider' ); ?>
		</p>
		<ul class="carmo-pislider-mobile-gallery__list">
			<?php foreach ( $ids as $id ) : ?>
				<li class="carmo-pislider-mobile-gallery__item" data-attachment-id="<?php echo esc_attr( (string) $id ); ?>">
					<?php echo wp_get_attachment_image( $id, 'thumbnail' ); ?>
					<button type="button" class="carmo-pislider-mobile-gallery__remove" aria-label="<?php esc_attr_e( 'Remove image', 'carmo-product-image-slider' ); ?>">&times;</button>
				</li>
			<?php endforeach; ?>
		</ul>
		<input type="hidden" class="carmo-pislider-mobile-gallery__input" name="<?php echo esc_attr( self::INPUT_NAME ); ?>" value="<?php echo esc_attr( implode( ',', $ids ) ); ?>" />
		<p>
			<button type="button" class="button carmo-pislider-mobile-gallery__add">
				<?php esc_html_e( 'Add mobile gallery images', 'carmo-product-image-slider' ); ?>
			</button>
		</p>
		<?php
	}

	/**
	 * Saves the mobile gallery when the product is saved.
	 *
	 * @param int $post_id Product post ID.
	 */
	public function save( int $post_id ): void {
		if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
			return;
		}

		if ( ! isset( $_POST[ self::NONCE_FIELD ] ) ) {
			return;
		}

		$nonce = sanitize_text_field( wp_unslash( $_POST[ self::NONCE_FIELD ] ) );

		if ( ! wp_verify_nonce( $nonce, self::NONCE_ACTION ) ) {
			return;
		}

		if ( ! current_user_can( 'edit_post', $post_id ) ) {
			return;
		}

		$raw = isset( $_POST[ self::INPUT_NAME ] )
			? sanitize_text_field( wp_unslash( $_POST[ self::INPUT_NAME ] ) )
			: '';

		Mobile_Gallery::save_ids( $post_id, $raw );
	}

	/**
	 * Loads the media modal and the meta box script on product edit screens.
	 *
	 * @param string $hook_suffix Current admin page.
	 */
	public function enqueue_assets( string $hook_suffix ): void {
		if ( ! in_array( $hook_suffix, array( 'post.php', 'post-new.php' ), true ) ) {
			return;
		}

		$screen = get_current_screen();

		if ( ! $screen || 'product' !== $screen->post_type ) {
			return;
		}

		$plugin_url = plugins_url( 'assets/admin/', CARMO_PISLIDER_PLUGIN_FILE );
		$plugin_dir = plugin_dir_path( CARMO_PISLIDER_PLUGIN_FILE ) . 'assets/admin/';

		wp_enqueue_media();

		wp_enqueue_style(
			self::HANDLE,
			$plugin_url . 'mobile-gallery.css',
			array(),
			(string) filemtime( $plugin_dir . 'mobile-gallery.css' )
		);

		wp_enqueue_script(
			self::HANDLE,
			$plugin_url . 'mobile-gallery.js',
			array( 'jquery', 'jquery-ui-sortable' ),
			(string) filemtime( $plugin_dir . 'mobile-gallery.js' ),
			true
		);

		wp_localize_script(
			self::HANDLE,
			'carmoPisliderMobileGallery',
			array(
				'frameTitle'  => __( 'Add images to the mobile gallery', 'carmo-product-image-slider' ),
				'frameButton' => __( 'Add to mobile gallery', 'carmo-product-image-slider' ),
				'removeLabel' => __( 'Remove image', 'carmo-product-image-slider' ),
			)
		);
	}
}
