<?php
// This file is generated. Do not modify it manually.
return array(
	'carmo-product-image-slider' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'create-block/carmo-product-image-slider',
		'version' => '0.1.7',
		'title' => 'Carmo Product Image Slider',
		'category' => 'woocommerce',
		'icon' => 'images-alt2',
		'description' => 'Displays a Flickity carousel with Fancybox lightbox for WooCommerce product gallery images.',
		'example' => array(
			
		),
		'supports' => array(
			'html' => false,
			'spacing' => array(
				'margin' => true,
				'padding' => true
			)
		),
		'textdomain' => 'carmo-product-image-slider',
		'editorScript' => 'file:./index.js',
		'editorStyle' => 'file:./index.css',
		'style' => 'file:./style-index.css',
		'render' => 'file:./render.php'
	)
);
