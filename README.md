# Carmo Product Image Slider

Gutenberg block that shows the WooCommerce product gallery as a
[Flickity](https://flickity.metafizzy.co/) carousel with a
[PhotoSwipe](https://photoswipe.com/) lightbox, plus an optional 4:5 gallery
for phones.

## Requirements

- WordPress 6.9+
- PHP 8.2+
- WooCommerce (the block only renders on singular product pages, inside the
  `$product` global)
- Node.js 18+ (build tooling only, not required at runtime)

## How it works

The block is a **dynamic block**: `render.php` runs on the front end and

1. bails out if there is no `WC_Product` in scope, or neither the product
   gallery nor the mobile gallery has images;
2. enqueues the bundled Flickity and PhotoSwipe assets (`assets/vendor/`) and
   `assets/js/slider.js`, only when the block renders;
3. prints one `a.carousel-cell` per image (with `data-pswp-width` /
   `data-pswp-height`) inside `div.carousel[data-flickity]`.

`assets/js/slider.js` opens PhotoSwipe from the carousel, keeps hidden slides
out of the focus order, and moves the carousel to the last viewed image when
the lightbox closes.

### Mobile gallery

The product edit screen has a **Mobile gallery (4:5)** box
(`includes/admin/class-mobile-gallery-meta-box.php`). When it has images, the
block prints a second carousel; CSS shows it up to 767px wide, and Flickity's
`watchCSS` only initialises the visible carousel. The IDs are stored in the
`_carmo_pislider_mobile_gallery` post meta.

### Updates

Installs from GitHub update from GitHub releases
(`includes/class-github-updater.php`). Development copies (symlink or `.git`)
are never updated. The WordPress.org build leaves the updater out.

## Project structure

```
carmo-product-image-slider.php   # Bootstrap: block, vendor assets, updater
includes/                        # Mobile gallery, meta box, GitHub updater
assets/js/slider.js              # Front-end glue (Flickity + PhotoSwipe, focus)
assets/admin/                    # Mobile gallery meta box script and styles
assets/vendor/                   # Flickity 3.0.0, PhotoSwipe 5.4.4
src/carmo-product-image-slider/  # Block source (block.json, edit.js, render.php, styles)
build/                           # Compiled block (generated, not in git)
languages/                       # Translation template (.pot)
scripts/                         # Version sync, symlink, vendor update check
```

## Development

```bash
npm install
npm start      # watch mode
npm run build  # production build; also bumps the patch version (prebuild)
```

- `npm run symlink`: symlink the plugin into a local WordPress install.
- `node scripts/check-vendor-updates.js`: compare bundled libraries with npm
  (also runs weekly in GitHub Actions and opens an issue when behind).

## Releasing

1. `npm run build` (bumps the version) and add the `== Changelog ==` entry.
2. Commit and push.
3. `git tag vX.Y.Z && git push origin vX.Y.Z`: the release workflow checks
   the versions, builds and publishes a GitHub release with the zip.

Zips by hand:

- `npm run plugin-zip`: GitHub build (with the updater).
- `npm run plugin-zip:wporg`: WordPress.org build (without the updater).

## License

GPL-2.0-or-later. Bundled: Flickity (GPLv3), PhotoSwipe (MIT).
