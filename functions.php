<?php
/**
 * Reta functions and definitions
 *
 * @package Reta
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

define( 'RETA_VERSION', '1.0.0' );
define( 'RETA_DIR', get_template_directory() );
define( 'RETA_URI', get_template_directory_uri() );

// Theme Setup
function reta_setup() {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'custom-logo' );
	add_theme_support( 'woocommerce', array(
		'thumbnail_image_width' => 600,
		'gallery_thumbnail_image_width' => 150,
		'single_image_width'    => 800,
	) );
	add_theme_support( 'wc-product-gallery-zoom' );
	add_theme_support( 'wc-product-gallery-lightbox' );
	add_theme_support( 'wc-product-gallery-slider' );
	
	register_nav_menus( array(
		'primary' => esc_html__( 'Primary Menu', 'reta' ),
		'footer'  => esc_html__( 'Footer Menu', 'reta' ),
	) );
}
add_action( 'after_setup_theme', 'reta_setup' );

// Include necessary files
require_once RETA_DIR . '/inc/enqueue.php';
require_once RETA_DIR . '/inc/woocommerce-setup.php';
require_once RETA_DIR . '/inc/ajax-functions.php';
require_once RETA_DIR . '/inc/custom-tabs-meta.php';
require_once RETA_DIR . '/inc/wishlist-functions.php';
require_once RETA_DIR . '/inc/share-functions.php';
require_once RETA_DIR . '/inc/dosage-calculator.php';
require_once RETA_DIR . '/inc/quick-look-modal.php';


