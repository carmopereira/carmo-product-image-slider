=== Carmo Product Image Slider ===
Contributors:      carmoopereira
Tags:               woocommerce, gallery, slider, carousel, lightbox
Requires at least:  6.9
Tested up to:       7.0
Requires PHP:       8.2
Stable tag:         0.1.7
License:            GPL-2.0-or-later
License URI:        https://www.gnu.org/licenses/gpl-2.0.html

Replaces the WooCommerce product gallery with a Flickity carousel and a Fancybox lightbox.

== Description ==

Carmo Product Image Slider is a Gutenberg block for WooCommerce product pages.
It reads the current product's gallery images and displays them as a
[Flickity](https://flickity.metafizzy.co/) carousel; clicking any image opens
a full-size [Fancybox](https://fancyapps.com/fancybox/) lightbox.

The block only renders on singular WooCommerce product pages and only when
the product has gallery images assigned.

== Installation ==

1. Upload the plugin files to the `/wp-content/plugins/carmo-product-image-slider` directory, or install the plugin through the WordPress plugins screen directly.
2. Activate the plugin through the 'Plugins' screen in WordPress.
3. Make sure WooCommerce is active.
4. Add the "Carmo Product Image Slider" block to your product template (e.g. via the Site Editor or a product template part).

== Frequently Asked Questions ==

= Why doesn't the block show anything in the editor? =

The block renders its markup server-side (dynamic block), based on the
product being viewed. The editor only shows a placeholder; check the front
end of a product page with gallery images to see it in action.

= Why doesn't the slider appear on a product? =

The block only renders when there is an active WooCommerce product in scope
and that product has at least one gallery image set.

== Changelog ==

= 0.1.7 =
* Current release.
