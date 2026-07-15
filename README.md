# Carmo Product Image Slider

Gutenberg block that replaces the default WooCommerce product gallery with a
[Flickity](https://flickity.metafizzy.co/) carousel and a
[Fancybox](https://fancyapps.com/fancybox/) lightbox for the product gallery
images.

## Requirements

- WordPress 6.9+
- PHP 8.2+
- WooCommerce (the block only renders on singular product pages, inside the
  `$product` global)
- Node.js 18+ (build tooling only, not required at runtime)

## How it works

The block is a **dynamic block** — `render.php` runs on the front end and:

1. Bails out early if there is no `WC_Product` in scope or the product has no
   gallery images (`$product->get_gallery_image_ids()`).
2. Enqueues the bundled Flickity and Fancybox assets
   (`assets/vendor/`) only when the block actually renders.
3. Prints one `<a data-fancybox="gallery">` per gallery image inside a
   `div.carousel[data-flickity]`, so Flickity and Fancybox both initialize
   from data attributes — no extra JS is shipped for the front end besides the
   vendor libraries themselves (`view.js` is intentionally empty).

In the editor, `edit.js` only shows a `Placeholder` explaining that the real
markup is rendered server-side.

## Project structure

```
carmo-product-image-slider.php   # Plugin bootstrap: registers the block, enqueues vendor assets
assets/vendor/                   # Bundled Flickity 2.3.0 + Fancybox (@fancyapps/ui) 6.1.10
src/carmo-product-image-slider/  # Block source (block.json, edit.js, render.php, styles)
build/                           # Compiled block output (generated, do not edit by hand)
scripts/                         # Release helpers (version sync, git commit+push, symlink)
```

## Development

```bash
npm install
npm start     # watch mode
npm run build # production build to /build
```

Useful scripts:

- `npm run symlink` — symlinks the plugin into a local WordPress install for
  testing (see `scripts/create-symlink.js`).
- `npm run updateGIT` — interactive `git add/commit/push` helper.
- `npm version patch` (via `prebuild`) — bumps the version in `package.json`
  and syncs it into the plugin header and `block.json`
  (`scripts/sync-version.js`).

## Releasing

```bash
npm run build
npm run plugin-zip
```

This produces a distributable zip via `@wordpress/scripts`.

## License

GPL-2.0-or-later
