import { __ } from '@wordpress/i18n';
import { useBlockProps } from '@wordpress/block-editor';
import { Placeholder } from '@wordpress/components';
import './editor.scss';

export default function Edit() {
	return (
		<div { ...useBlockProps() }>
			<Placeholder
				icon="images-alt2"
				label={ __(
					'Slider de Imagens do Produto',
					'carmo-product-image-slider'
				) }
				instructions={ __(
					'This block displays the product gallery images as a Flickity carousel with Fancybox lightbox. It will render on the front end for WooCommerce products.',
					'carmo-product-image-slider'
				) }
			/>
		</div>
	);
}
