<?php
/**
 * AJAX functions for the theme.
 *
 * @package Reta
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

// AJAX Add to Cart
add_action( 'wp_ajax_reta_add_to_cart', 'reta_ajax_add_to_cart' );
add_action( 'wp_ajax_nopriv_reta_add_to_cart', 'reta_ajax_add_to_cart' );

function reta_ajax_add_to_cart() {
	check_ajax_referer( 'reta-ajax-nonce', 'nonce' );

	$product_id   = isset( $_POST['product_id'] ) ? absint( $_POST['product_id'] ) : 0;
	if ( ! $product_id && isset( $_POST['add-to-cart'] ) ) {
		$product_id = absint( $_POST['add-to-cart'] );
	}

	$quantity     = empty( $_POST['quantity'] ) ? 1 : wc_stock_amount( wp_unslash( $_POST['quantity'] ) );
	$variation_id = isset( $_POST['variation_id'] ) ? absint( $_POST['variation_id'] ) : 0;
	$variation    = array();

	// Gather variation attributes
	foreach ( $_POST as $key => $value ) {
		if ( strpos( $key, 'attribute_' ) === 0 ) {
			$variation[ sanitize_title( $key ) ] = clean( wp_unslash( $value ) );
		}
	}

	$product_id        = apply_filters( 'woocommerce_add_to_cart_product_id', $product_id );
	$product_status    = get_post_status( $product_id );

	if ( 'publish' !== $product_status ) {
		wp_send_json( array(
			'error'       => true,
			'message'     => esc_html__( 'Product is not available.', 'reta' ),
			'product_url' => apply_filters( 'woocommerce_cart_redirect_after_error', get_permalink( $product_id ), $product_id ),
		) );
		wp_die();
	}

	$passed_validation = apply_filters( 'woocommerce_add_to_cart_validation', true, $product_id, $quantity, $variation_id, $variation );

	if ( $passed_validation && WC()->cart->add_to_cart( $product_id, $quantity, $variation_id, $variation ) ) {

		do_action( 'woocommerce_ajax_added_to_cart', $product_id );

		if ( 'yes' === get_option( 'woocommerce_cart_redirect_after_add' ) ) {
			wc_add_to_cart_message( array( $product_id => $quantity ), true );
		}

		WC_AJAX::get_refreshed_fragments();
	} else {
		// Collect WooCommerce validation notices
		$notices = wc_get_notices( 'error' );
		$error_message = '';
		if ( ! empty( $notices ) ) {
			foreach ( $notices as $notice ) {
				$error_message .= html_entity_decode( strip_tags( $notice['notice'] ) ) . ' ';
			}
			wc_clear_notices();
		} else {
			$error_message = esc_html__( 'Could not add product to cart.', 'reta' );
		}

		wp_send_json( array(
			'error'       => true,
			'message'     => $error_message,
			'product_url' => apply_filters( 'woocommerce_cart_redirect_after_error', get_permalink( $product_id ), $product_id ),
		) );
	}
	wp_die();
}
