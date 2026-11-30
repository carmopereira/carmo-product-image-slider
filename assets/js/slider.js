/* global Flickity, Fancybox */
/**
 * Front-end glue between Flickity and Fancybox.
 *
 * Flickity marks off-screen cells with aria-hidden, but our cells are links,
 * so they stay focusable: Tab walks into hidden slides, and closing the
 * lightbox on another image puts focus back on a hidden cell. Browsers flag
 * that ("Blocked aria-hidden on an element because its descendant retained
 * focus") and screen-reader users lose their place.
 */
( function () {
	'use strict';

	const CAROUSEL_SELECTOR = '.wp-block-create-block-carmo-product-image-slider .carousel';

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

			if ( el.contains( document.activeElement ) ) {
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
		flkty.cells.forEach( ( cell ) => cell.element.removeAttribute( 'tabindex' ) );
	}

	function initCarousels() {
		document.querySelectorAll( CAROUSEL_SELECTOR ).forEach( ( element ) => {
			const flkty = Flickity.data( element );

			if ( ! flkty ) {
				return;
			}

			// 'select' fires synchronously right after Flickity updates
			// aria-hidden, so focus is fixed before the browser checks it.
			flkty.on( 'select', () => syncFocusable( flkty ) );
			flkty.on( 'deactivate', () => clearFocusable( flkty ) );

			if ( flkty.isActive ) {
				syncFocusable( flkty );
			}
		} );
	}

	function initLightbox() {
		Fancybox.bind( '[data-fancybox]', {
			on: {
				// Before Fancybox puts focus back on the image's link, move the
				// carousel to that image so the link is visible and focusable.
				close( fancybox ) {
					const slide = fancybox.getSlide();
					const trigger = slide && slide.triggerEl;
					const carousel = trigger && trigger.closest( '.carousel' );
					const flkty = carousel && Flickity.data( carousel );

					if ( ! flkty || ! flkty.isActive ) {
						return;
					}

					const index = flkty.cells.findIndex( ( cell ) => cell.element === trigger );

					if ( index > -1 ) {
						flkty.select( index, false, true );
					}
				},
			},
		} );
	}

	function init() {
		if ( typeof Flickity !== 'undefined' ) {
			initCarousels();
		}

		if ( typeof Fancybox !== 'undefined' ) {
			initLightbox();
		}
	}

	// Flickity auto-initialises [data-flickity] on DOMContentLoaded; this
	// script loads after it, so this listener runs after that.
	if ( document.readyState === 'loading' ) {
		document.addEventListener( 'DOMContentLoaded', init );
	} else {
		init();
	}
} )();
