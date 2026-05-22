<?php
/**
 * Enqueue scripts and styles.
 *
 * @package Reta
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

function reta_scripts() {
	// Enqueue main stylesheet (compiled Tailwind CSS)
	wp_enqueue_style( 'reta-style', RETA_URI . '/assets/css/style.css', array(), filemtime( RETA_DIR . '/assets/css/style.css' ) );

	// Theme root style.css — loaded after Tailwind so hand-written rules can
	// override compiled utilities. WP requires this file for the theme header
	// metadata regardless; enqueueing makes its CSS active on the front end too.
	wp_enqueue_style( 'reta-root', get_stylesheet_uri(), array( 'reta-style' ), filemtime( RETA_DIR . '/style.css' ) );

	// Enqueue Google Fonts
	wp_enqueue_style( 'reta-fonts', 'https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&family=Outfit:wght@400;500;600;700;800;900&display=swap', array(), null );

	// Flowbite UI
	wp_enqueue_script( 'flowbite', 'https://cdnjs.cloudflare.com/ajax/libs/flowbite/2.3.0/flowbite.min.js', array(), null, true );

	// Custom Main JS
	wp_enqueue_script( 'reta-main', RETA_URI . '/assets/js/main.js', array( 'jquery' ), filemtime( RETA_DIR . '/assets/js/main.js' ), true );

	// Localize script for AJAX
	wp_localize_script( 'reta-main', 'reta_ajax', array(
		'ajaxurl' => admin_url( 'admin-ajax.php' ),
		'nonce'   => wp_create_nonce( 'reta-ajax-nonce' ),
	) );

	// Enqueue WooCommerce Scripts for AJAX functionality
	if ( class_exists( 'WooCommerce' ) ) {
		wp_enqueue_script( 'wc-add-to-cart' );
		wp_enqueue_script( 'wc-add-to-cart-variation' );
	}

	// Dosage Calculator (only if shortcode is present)
	global $post;
	if ( is_a( $post, 'WP_Post' ) && has_shortcode( $post->post_content, 'reta_dosage_calculator' ) ) {
		wp_enqueue_script( 'reta-dosage-calculator', RETA_URI . '/assets/js/dosage-calculator.js', array( 'jquery' ), RETA_VERSION, true );
	}

	// Swiper for the single-product gallery and front-page carousel.
	if ( ( function_exists( 'is_product' ) && is_product() ) || is_front_page() || is_home() ) {
		wp_enqueue_style( 'swiper', 'https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css', array(), '11' );
		wp_enqueue_script( 'swiper', 'https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js', array(), '11', true );
	}
}
add_action( 'wp_enqueue_scripts', 'reta_scripts' );
