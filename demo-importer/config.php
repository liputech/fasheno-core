<?php
/**
 * Theme Demo Configuration File
 *
 * This file contains the configuration for the demo importer.
 *
 * @package RT\Fasheno\DemoImporter
 */

// Do not allow directly accessing this file.
if ( ! defined( 'ABSPATH' ) ) {
	exit( 'This script cannot be accessed directly.' );
}

return [
	// Basic theme information.
	'blog_slug' => 'blog',
	'demo_url'  => 'https://www.radiustheme.com/demo/wordpress/themes/fasheno/',
	'menus'     => [ 'primary' => 'Main Menu' ],

	// File paths.
	// Either a path relative to this demo-importer directory (bundled zip)
	// or a full remote URL to a CDN-hosted demo-content.zip.
	'demo_content_zip' => 'https://radiustheme.net/demo-content/fasheno/demo-content.zip',

	// Demo variants.
	'demo_variants' => [
		'home-01' => [
			'name'    => 'Default Home',
			'preview' => 'screenshots/1.png',
			'url'     => '',
		],
		'home-02' => [
			'name'    => 'Fashion Home 02',
			'preview' => 'screenshots/2.png',
			'url'     => 'home-02/',
		],
		'home-03' => [
			'name'    => 'Fashion Home 03',
			'preview' => 'screenshots/3.png',
			'url'     => 'home-03/',
		],
		'home-04' => [
			'name'    => 'Fashion Home 04',
			'preview' => 'screenshots/4.png',
			'url'     => 'home-04/',
		],
		'home-05' => [
			'name'    => 'Fashion Home 05',
			'preview' => 'screenshots/5.png',
			'url'     => 'home-05/',
		],
		'home-06' => [
			'name'    => 'Fashion Home 06',
			'preview' => 'screenshots/6.png',
			'url'     => 'home-06/',
		],
		'home-07' => [
			'name'    => 'Fashion Home 07',
			'preview' => 'screenshots/7.png',
			'url'     => 'home-07/',
		],
	],

	// Additional settings.
	// Only options we hold a genuine Fasheno export for are listed here.
	'settings_json'     => [
	    'fluentform_global_form_settings',
		'bcn_options',
		'rtsb_extra_settings',
		'rtsb_settings',
		'rtsb_template_settings',
		'rtwpvg',
		'rtwpvs',
	],
	'fluent_forms_json' => 'fluentform',

	// WordPress repository plugins.
	'wp_plugins'        => [
		'breadcrumb-navxt'               => 'Breadcrumb NavXT',
		'elementor'                      => 'Elementor Page Builder',
		'fluentform'                     => 'WP Fluent Forms',
		'shopbuilder'                    => 'ShopBuilder - Elementor WooCommerce Builder Addons',
		'woocommerce'                    => 'WooCommerce',
		'woo-product-variation-swatches' => 'Variation Swatches for WooCommerce',
		'woo-product-variation-gallery'  => 'Variation Images Gallery for WooCommerce',
	],

	// Bundled/Premium plugins.
	'bundled_plugins'     => [
		'rt-framework'                       => [
			'name' => 'RT Framework',
			'file' => 'plugin-bundle/rt-framework.zip',
		],
		'shopbuilder-pro'                    => [
			'name' => 'ShopBuilder Pro',
			'file' => 'plugin-bundle/shopbuilder-pro.zip',
		],
		'woo-product-variation-swatches-pro' => [
			'name' => 'WooCommerce Variation Swatches Pro',
			'file' => 'plugin-bundle/woo-product-variation-swatches-pro.zip',
		],
		'woo-product-variation-gallery-pro'  => [
			'name' => 'WooCommerce Variation Images Gallery Pro',
			'file' => 'plugin-bundle/woo-product-variation-gallery-pro.zip',
		],
	],

	// Enable/disable import features.
	'features' => [
		'woo_support'     => true,
		'elementor_fixes' => true,
	],

 // Elementor data fixes.
    'elementor_fixes'     => [
        'rtsb-product-categories-general' => [
            'include_cats',
            'repeater_category_custom_images_fields' =>'category_item_id',
        ],
        'rtsb-products-slider' => [ 'filter_categories' ],
        'rtsb-products-list' => [ 'filter_categories' ],
        'rtsb-products-grid' => [ 'filter_categories' ],
        'rtsb-products-single-category' => [
            'select_cat',
            'repeater_category_custom_images_fields' =>'category_item_id',
        ],
        'rtsb-category-showcase-tabs' => [
            'include_cats',
            'repeater_category_custom_images_fields' =>'category_item_id',
        ],
    ],

	// WooCommerce attribute type.
	'attribute_type' => [
		'color' => [
			'type' => 'color',
		],
		'size'  => [
			'type' => 'button',
		],
		'brand' => [
			'type' => 'button',
		],
	],

	// Pre-import options.
	'pre_import_options' => [
		'elementor_experiment-e_font_icon_svg' => 'inactive',
	],

	// Post-import options.
	'post_import_options' => [
		'elementor_unfiltered_files_upload' => true,
		'posts_per_page'                    => 8,
	],
];
