=== Carmo Product Image Slider ===
Contributors: carmopereira
Donate link: https://ko-fi.com/carmopereira
Tags: woocommerce, gallery, slider, carousel, lightbox
Requires at least: 6.9
Tested up to: 7.2
Stable tag: 0.1.19
Requires PHP: 8.2
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Replaces the WooCommerce product gallery with a Flickity carousel, a PhotoSwipe lightbox and an optional 4:5 gallery for phones.

== Description ==

Carmo Product Image Slider is a Gutenberg block for WooCommerce product pages.
It reads the current product's gallery images and displays them as a
[Flickity](https://flickity.metafizzy.co/) carousel; clicking any image opens
a full-size [PhotoSwipe](https://photoswipe.com/) lightbox.

Each product can also have a mobile gallery (4:5 images), shown instead of the
product gallery on screens up to 767px wide. Leave it empty to use the product
gallery everywhere.

The block only renders on singular WooCommerce product pages and only when
the product has gallery images assigned.

= Third-party libraries =

* [Flickity](https://flickity.metafizzy.co/) 3.0.0, GPLv3.
* [PhotoSwipe](https://photoswipe.com/) 5.4.4, MIT.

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

== Screenshots ==

1. Product gallery displayed as a Flickity carousel on a WooCommerce product page.
2. Full-size image opened in the PhotoSwipe lightbox.

== Changelog ==

= 0.1.19 =
* Replace Fancybox with PhotoSwipe 5 (MIT). Fancybox's licence does not allow it in free or open-source plugins.
* Require WooCommerce through the Requires Plugins header.

= 0.1.18 =
* Updates from GitHub releases for installs outside WordPress.org (the WordPress.org build leaves the updater out).

= 0.1.17 =
* Tested up to WordPress 7.2.
* Add languages/ with a translation template (.pot); the editor placeholder title is now in English so it can be translated.

= 0.1.16 =
* Accessibility: hidden slides are no longer focusable, and closing the lightbox moves the carousel to the last viewed image (fixes the "Blocked aria-hidden" browser warning).

= 0.1.15 =
* Update Flickity to 3.0.0 (page dots are now accessible buttons, smaller script).

= 0.1.14 =
* Update Fancybox to 6.1.15 (keeps image alt text in the lightbox, no accidental close after selecting text).

= 0.1.13 =
* New: optional mobile gallery (4:5) on the product edit screen, shown instead of the product gallery on screens up to 767px wide.

= 0.1.12 =
* Fix: no more layout shift when the carousel initialises; only the first image shows until Flickity is ready.
* Images now output width, height, srcset and sizes via wp_get_attachment_image().

= 0.1.11 =
* Security: escape block wrapper attributes and add direct-access guard to the render template.
* Code: follow WordPress Coding Standards (prefixed function and variable names).
* Build: plugin zip now ships the bundled Flickity and Fancybox assets.

= 0.1.7 =
* Initial release.

== Upgrade Notice ==

= 0.1.19 =
The lightbox is now PhotoSwipe instead of Fancybox, for licensing reasons. No settings to change.

= 0.1.11 =
Hardens output escaping in the block render template. Recommended for all users.
