# WordPress Plugin Development Rules

General rules first, then what is specific to this plugin. Header and release
conventions shared by all plugins live in `../CLAUDE.md`.

## Requirements
- WordPress 6.9+
- PHP 8.2+ with `declare(strict_types=1);`
- WooCommerce (declared with `Requires Plugins: woocommerce`)
- Node.js 18+ for the build
- Follow WordPress PHP Coding Standards

## Security (Always)
- Sanitize all input
- Escape all output (`esc_html`, `esc_attr`, `esc_url`)
- Verify nonces for forms/AJAX
- Check user capabilities

## Code Structure
- OOP with single responsibility, one class per file
- Namespace `CarmoProductImageSlider` (`Admin\` for admin classes)
- File names follow WordPress: `includes/class-*.php`, loaded with
  `require_once` (no PSR-4 autoloader)
- Prefix globals, meta keys, handles and transients with `carmo_pislider` /
  `carmo-pislider-`
- Directories: `lowercase-with-hyphens/`

## WordPress Core
- Never modify core - use hooks only
- Use `wp_enqueue_script/style()` for assets
- Use the Options API for settings and transients for caching
- Implement i18n functions (text domain `carmo-product-image-slider`)

## Gutenberg Block
- Metadata in `block.json`, registered with
  `wp_register_block_types_from_metadata_collection()` from `build/`
- Dynamic block: `render.php`, no `save.js`; `edit.js` only shows a placeholder
- The block's own JS/CSS go through `block.json`. **Exception:** the vendor
  libraries and `assets/js/slider.js` are enqueued by hand from `render.php`
  (`carmo_product_image_slider_enqueue_vendor_assets()`), so they only load
  when the block renders. Keep it that way.
- No Interactivity API: the front end is plain JS on top of Flickity and
  PhotoSwipe.

## WooCommerce
- Use WC functions and CRUD (`wc_get_product()`, `$product->get_gallery_image_ids()`)
- WooCommerce's front-end CSS reaches everything on the page: e.g.
  `.woocommerce img { max-width: 100% }` collapsed the PhotoSwipe image, fixed
  with an inline `.pswp .pswp__img{max-width:none}`. Check the lightbox after
  any CSS change.
- WooCommerce registers its own PhotoSwipe 4 as `photoswipe` /
  `wc-photoswipe`. Ours uses `carmo-pislider-photoswipe*` handles; never reuse
  WooCommerce's.

## This plugin

### Front end
- `render.php` prints `div.carousel[data-flickity]` with one
  `a.carousel-cell` per image: `href` = full size, `data-pswp-width` /
  `data-pswp-height` from `wp_get_attachment_image_src( $id, 'full' )`, inner
  `<img>` from `wp_get_attachment_image( $id, 'large' )` (width/height avoid
  layout shift).
- `style.scss` hides every cell but the first until Flickity starts (no
  layout shift).
- `assets/js/slider.js`: one PhotoSwipe per carousel; on close, moves the
  carousel to the image viewed and returns focus; keeps only the selected cell
  focusable (Flickity sets `aria-hidden` on the others); a mouse drag must not
  open the lightbox. Without PhotoSwipe the links still open the image.

### Mobile gallery (4:5)
- Meta box `includes/admin/class-mobile-gallery-meta-box.php`; IDs stored
  comma-separated in post meta `_carmo_pislider_mobile_gallery`
  (`Mobile_Gallery`).
- With a mobile gallery, two carousels are printed (`carousel--desktop`,
  `carousel--mobile`). CSS swaps them at 767px, Flickity `watchCSS` only runs
  the visible one, and `loading=lazy` keeps the hidden one's images from
  downloading.

### Vendor libraries (`assets/vendor/`)
- Flickity 3.0.0 (GPLv3), PhotoSwipe 5.4.4 (MIT), copied from npm `dist/`.
- **Only GPLv2-compatible licences.** Fancybox was removed because its licence
  forbids free/open-source use.
- `.github/workflows/vendor-updates.yml` checks npm weekly
  (`scripts/check-vendor-updates.js`) and opens an issue when behind. Update
  the readme's library list and changelog when bumping one.

### Updates
- `includes/class-github-updater.php` updates GitHub installs from the latest
  GitHub release (public repo, no token). It skips development copies
  (symlink or `.git`) and removes any WordPress.org entry for the same
  basename.
- `.distignore` leaves the updater out of the WordPress.org build.

## Build and release
- `npm start`: watch mode.
- **`npm run build` bumps the patch version** (prebuild: `npm version patch`
  + `scripts/sync-version.js` → PHP header, `block.json`, readme
  `Stable tag`). Run it once per release, not to test a change; use
  `npm start` or `npx wp-scripts build --webpack-copy-php --blocks-manifest`
  for that.
- Release:
  1. `npm run build`.
  2. Add the `== Changelog ==` entry (and `== Upgrade Notice ==` if needed).
  3. Regenerate `languages/*.pot` if strings changed.
  4. Run Plugin Check (`/report`).
  5. Commit and push.
  6. `git tag vX.Y.Z && git push origin vX.Y.Z`.
  The release workflow checks that the tag, `Version`, `Stable tag` and
  changelog agree, builds without the bump and attaches
  `carmo-product-image-slider.zip` to a GitHub release.
- `npm run plugin-zip`: GitHub build. `npm run plugin-zip:wporg`: WordPress.org
  build (no updater).
- POT: `wp i18n make-pot . languages/carmo-product-image-slider.pot
  --exclude=node_modules,src,scripts,assets/vendor,languages --skip-audit`.

## Testing
- Test on a local WooCommerce site with `WP_DEBUG` on, with the plugin
  symlinked in (`npm run symlink`). Use one product with only a product
  gallery and one with a mobile 4:5 gallery, at 375px and 1280px wide.
- Local site **plugincheck** (WP 7.0, PHP 8.2): Plugin Check via `/report`.
- Lint: `npx wp-scripts lint-js assets/js assets/admin`.
- Do not change product data on a test site beyond what a test needs;
  products may hold real galleries.

## What NOT to Do
- ❌ Direct `$_POST`/`$_GET` without sanitization
- ❌ Unescaped output
- ❌ God classes/functions
- ❌ Bundling a library whose licence is not GPLv2-compatible
- ❌ Reusing WooCommerce's `photoswipe` handles
- ❌ Running `npm run build` just to test (it bumps the version)
