/* global jQuery, carmoPisliderMobileGallery */
( function ( $ ) {
	'use strict';

	const l10n = carmoPisliderMobileGallery;
	let frame = null;

	function syncInput( $box ) {
		const ids = $box
			.find( '.carmo-pislider-mobile-gallery__item' )
			.map( function () {
				return $( this ).data( 'attachment-id' );
			} )
			.get();

		$box.find( '.carmo-pislider-mobile-gallery__input' ).val(
			ids.join( ',' )
		);
	}

	function buildItem( attachment ) {
		const sizes = attachment.sizes || {};
		const thumb = sizes.thumbnail ||
			sizes.medium ||
			sizes.full || { url: attachment.url };

		const $item = $(
			'<li class="carmo-pislider-mobile-gallery__item"></li>'
		).attr( 'data-attachment-id', attachment.id );

		$( '<img />' )
			.attr( { src: thumb.url, alt: attachment.alt || '' } )
			.appendTo( $item );

		$(
			'<button type="button" class="carmo-pislider-mobile-gallery__remove">&times;</button>'
		)
			.attr( 'aria-label', l10n.removeLabel )
			.appendTo( $item );

		return $item;
	}

	$( function () {
		const $box = $( '#carmo-pislider-mobile-gallery' );

		if ( ! $box.length ) {
			return;
		}

		const $list = $box.find( '.carmo-pislider-mobile-gallery__list' );

		$list.sortable( {
			items: '.carmo-pislider-mobile-gallery__item',
			cursor: 'move',
			tolerance: 'pointer',
			update() {
				syncInput( $box );
			},
		} );

		$box.on(
			'click',
			'.carmo-pislider-mobile-gallery__remove',
			function ( event ) {
				event.preventDefault();
				$( this )
					.closest( '.carmo-pislider-mobile-gallery__item' )
					.remove();
				syncInput( $box );
			}
		);

		$box.on(
			'click',
			'.carmo-pislider-mobile-gallery__add',
			function ( event ) {
				event.preventDefault();

				if ( ! frame ) {
					frame = wp.media( {
						title: l10n.frameTitle,
						button: { text: l10n.frameButton },
						library: { type: 'image' },
						multiple: 'add',
					} );

					frame.on( 'select', function () {
						const existing = $list
							.find( '.carmo-pislider-mobile-gallery__item' )
							.map( function () {
								return String(
									$( this ).data( 'attachment-id' )
								);
							} )
							.get();

						frame
							.state()
							.get( 'selection' )
							.each( function ( model ) {
								const attachment = model.toJSON();

								if (
									existing.indexOf(
										String( attachment.id )
									) === -1
								) {
									$list.append( buildItem( attachment ) );
								}
							} );

						syncInput( $box );
					} );
				}

				frame.open();
			}
		);
	} );
} )( jQuery );
