/* global Flickity, PhotoSwipe, PhotoSwipeLightbox */
/**
 * Front-end glue between Flickity and PhotoSwipe.
 *
 * - Each carousel gets its own PhotoSwipe gallery (desktop and mobile
 *   galleries stay separate).
 * - Flickity marks off-screen cells with aria-hidden, but the cells are
 *   links, so they would stay focusable: Tab would walk into hidden slides
 *   and focus could land on a hidden cell ("Blocked aria-hidden on an
 *   element because its descendant retained focus"). Only the selected cell
 *   is kept focusable.
 * - Closing the lightbox moves the carousel to the image that was being
 *   viewed, so the zoom-out lands on a visible thumbnail.
 */
( function () {
	'use strict';

	const CAROUSEL_SELECTOR =
		'.wp-block-create-block-carmo-product-image-slider .carousel';

	/**
	 * Only the selected cell(s) can take focus. If focus is on a cell that
	 * just got hidden, move it to the selected cell.
	 *
	 * @param {Flickity} flkty Carousel instance.
	 */
	function syncFocusable( flkty ) {
		const selected = flkty.selectedElements || [];
		let focusWasHidden = false;

		flkty.cells.forEach( ( cell ) => {
			const el = cell.element;

			if ( selected.includes( el ) ) {
				el.removeAttribute( 'tabindex' );
				return;
			}

			el.setAttribute( 'tabindex', '-1' );

			if ( el.contains( el.ownerDocument.activeElement ) ) {
				focusWasHidden = true;
			}
		} );

		if ( focusWasHidden && flkty.selectedElement ) {
			flkty.selectedElement.focus( { preventScroll: true } );
		}
	}

	/**
	 * Restores normal focusability when a carousel is switched off (watchCSS).
	 *
	 * @param {Flickity} flkty Carousel instance.
	 */
	function clearFocusable( flkty ) {
		flkty.cells.forEach( ( cell ) =>
			cell.element.removeAttribute( 'tabindex' )
		);
	}

	/**
	 * Wires focus handling for one carousel.
	 *
	 * @param {Flickity} flkty Carousel instance.
	 */
	function initFocus( flkty ) {
		// 'select' fires synchronously right after Flickity updates
		// aria-hidden, so focus is fixed before the browser checks it.
		flkty.on( 'select', () => syncFocusable( flkty ) );
		flkty.on( 'deactivate', () => clearFocusable( flkty ) );

		if ( flkty.isActive ) {
			syncFocusable( flkty );
		}
	}

	/**
	 * Opens PhotoSwipe from the carousel's links.
	 *
	 * @param {HTMLElement}   element Carousel element.
	 * @param {Flickity|null} flkty   Carousel instance, if Flickity loaded.
	 */
	function initLightbox( element, flkty ) {
		const lightbox = new PhotoSwipeLightbox( {
			gallery: element,
			children: 'a.carousel-cell',
			pswpModule: PhotoSwipe,
			// Focus is handed back below, to the cell that is visible then.
			returnFocus: false,
		} );

		let focusWasInCarousel = false;

		lightbox.on( 'beforeOpen', () => {
			focusWasInCarousel = element.contains(
				element.ownerDocument.activeElement
			);
		} );

		// Show the image that was open, before the zoom-out animation
		// measures the thumbnail it shrinks into.
		lightbox.on( 'close', () => {
			if ( flkty && flkty.isActive && lightbox.pswp ) {
				flkty.select( lightbox.pswp.currIndex, false, true );
			}
		} );

		lightbox.on( 'destroy', () => {
			if ( focusWasInCarousel && flkty && flkty.selectedElement ) {
				flkty.selectedElement.focus( { preventScroll: true } );
			}
		} );

		// A mouse drag on the carousel ends with a click on a link: that
		// click must not open the lightbox. Capture runs before PhotoSwipe's
		// own click handler on the same element.
		if ( flkty ) {
			let justDragged = false;

			flkty.on( 'dragStart', () => {
				justDragged = true;
			} );
			flkty.on( 'dragEnd', () => {
				window.setTimeout( () => {
					justDragged = false;
				}, 0 );
			} );

			element.addEventListener(
				'click',
				( event ) => {
					if ( justDragged ) {
						event.preventDefault();
						event.stopImmediatePropagation();
					}
				},
				true
			);
		}

		lightbox.init();
	}

	function init() {
		const hasFlickity = typeof Flickity !== 'undefined';
		const hasPhotoSwipe =
			typeof PhotoSwipe !== 'undefined' &&
			typeof PhotoSwipeLightbox !== 'undefined';

		document.querySelectorAll( CAROUSEL_SELECTOR ).forEach( ( element ) => {
			const flkty = hasFlickity ? Flickity.data( element ) : null;

			if ( flkty ) {
				initFocus( flkty );
			}

			// Without PhotoSwipe the links still open the full-size image.
			if ( hasPhotoSwipe ) {
				initLightbox( element, flkty || null );
			}
		} );
	}

	// Flickity auto-initialises [data-flickity] on DOMContentLoaded; this
	// script loads after it, so this listener runs after that.
	if ( document.readyState === 'loading' ) {
		document.addEventListener( 'DOMContentLoaded', init );
	} else {
		init();
	}
} )();
