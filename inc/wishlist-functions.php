<?php
/**
 * Reta Wishlist Functions
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Get wishlist items for a user or guest
 */
function reta_get_wishlist_items() {
	if ( is_user_logged_in() ) {
		$items = get_user_meta( get_current_user_id(), '_reta_wishlist', true );
		return is_array( $items ) ? $items : array();
	} else {
		if ( isset( $_COOKIE['reta_wishlist'] ) ) {
			$items = json_decode( stripslashes( $_COOKIE['reta_wishlist'] ), true );
			return is_array( $items ) ? $items : array();
		}
	}
	return array();
}

/**
 * Update wishlist items
 */
function reta_update_wishlist_items( $items ) {
	$items = array_unique( array_filter( array_map( 'absint', $items ) ) );
	
	if ( is_user_logged_in() ) {
		update_user_meta( get_current_user_id(), '_reta_wishlist', $items );
	} else {
		// Set cookie for 30 days
		setcookie( 'reta_wishlist', json_encode( $items ), time() + ( 30 * DAY_IN_SECONDS ), COOKIEPATH, COOKIE_DOMAIN );
	}
}

/**
 * AJAX: Add to wishlist
 */
add_action( 'wp_ajax_reta_add_to_wishlist', 'reta_ajax_add_to_wishlist' );
add_action( 'wp_ajax_nopriv_reta_add_to_wishlist', 'reta_ajax_add_to_wishlist' );
function reta_ajax_add_to_wishlist() {
	check_ajax_referer( 'reta_wishlist_nonce', 'nonce' );

	$product_id = isset( $_POST['product_id'] ) ? absint( $_POST['product_id'] ) : 0;
	if ( ! $product_id ) {
		wp_send_json_error( array( 'message' => 'Invalid product ID' ) );
	}

	$items = reta_get_wishlist_items();
	if ( ! in_array( $product_id, $items ) ) {
		$items[] = $product_id;
		reta_update_wishlist_items( $items );
	}

	wp_send_json_success( array(
		'count' => count( $items ),
		'message' => 'Product added to wishlist'
	) );
}

/**
 * AJAX: Remove from wishlist
 */
add_action( 'wp_ajax_reta_remove_from_wishlist', 'reta_ajax_remove_from_wishlist' );
add_action( 'wp_ajax_nopriv_reta_remove_from_wishlist', 'reta_ajax_remove_from_wishlist' );
function reta_ajax_remove_from_wishlist() {
	check_ajax_referer( 'reta_wishlist_nonce', 'nonce' );

	$product_id = isset( $_POST['product_id'] ) ? absint( $_POST['product_id'] ) : 0;
	if ( ! $product_id ) {
		wp_send_json_error( array( 'message' => 'Invalid product ID' ) );
	}

	$items = reta_get_wishlist_items();
	$items = array_diff( $items, array( $product_id ) );
	reta_update_wishlist_items( $items );

	wp_send_json_success( array(
		'count' => count( $items ),
		'message' => 'Product removed from wishlist'
	) );
}

/**
 * Merge guest wishlist into user meta upon login
 */
add_action( 'wp_login', 'reta_merge_wishlist_on_login', 10, 2 );
function reta_merge_wishlist_on_login( $user_login, $user ) {
	if ( isset( $_COOKIE['reta_wishlist'] ) ) {
		$guest_items = json_decode( stripslashes( $_COOKIE['reta_wishlist'] ), true );
		if ( is_array( $guest_items ) ) {
			$user_items = get_user_meta( $user->ID, '_reta_wishlist', true );
			if ( ! is_array( $user_items ) ) {
				$user_items = array();
			}
			$merged_items = array_unique( array_merge( $user_items, $guest_items ) );
			update_user_meta( $user->ID, '_reta_wishlist', $merged_items );
			
			// Clear cookie
			setcookie( 'reta_wishlist', '', time() - 3600, COOKIEPATH, COOKIE_DOMAIN );
		}
	}
}

/**
 * Get wishlist button HTML
 */
function reta_wishlist_button( $product_id = null, $class = '' ) {
	if ( ! $product_id ) {
		global $product;
		$product_id = $product->get_id();
	}

	$items = reta_get_wishlist_items();
	$is_in_wishlist = in_array( $product_id, $items );
	$active_class = $is_in_wishlist ? 'active' : '';
	$icon_fill = $is_in_wishlist ? 'currentColor' : 'none';
	$btn_class = $class ? $class : 'w-10 h-10 rounded-full bg-surface hover:scale-110';
	$icon_size = strpos($class, 'p-4') !== false ? 'w-6 h-6' : 'w-5 h-5';

	ob_start();
	?>
	<button type="button" 
			class="reta-wishlist-btn <?php echo esc_attr( $active_class ); ?> <?php echo esc_attr( $btn_class ); ?> group flex items-center justify-center transition-all duration-300"
			data-product-id="<?php echo esc_attr( $product_id ); ?>"
			data-nonce="<?php echo wp_create_nonce( 'reta_wishlist_nonce' ); ?>"
			aria-label="<?php esc_attr_e( 'Add to wishlist', 'reta' ); ?>">
		<svg class="<?php echo esc_attr( $icon_size ); ?> <?php echo $is_in_wishlist ? 'text-red-500' : 'text-muted group-hover:text-red-500'; ?> transition-colors" 
			 fill="<?php echo esc_attr( $icon_fill ); ?>" 
			 viewBox="0 0 24 24" 
			 stroke="currentColor" 
			 stroke-width="2">
			<path stroke-linecap="round" stroke-linejoin="round" d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12Z" />
		</svg>
	</button>
	<?php
	return ob_get_clean();
}

/**
 * Admin Side: Show wishlist count for users
 */
add_filter( 'manage_users_columns', 'reta_add_wishlist_column' );
function reta_add_wishlist_column( $columns ) {
	$columns['reta_wishlist_count'] = 'Wishlist Items';
	return $columns;
}

add_filter( 'manage_users_custom_column', 'reta_show_wishlist_count', 10, 3 );
function reta_show_wishlist_count( $value, $column_name, $user_id ) {
	if ( 'reta_wishlist_count' === $column_name ) {
		$items = get_user_meta( $user_id, '_reta_wishlist', true );
		if ( is_array( $items ) ) {
			return count( $items );
		}
		return '0';
	}
	return $value;
}

/**
 * Admin Side: Display wishlist items in user profile
 */
add_action( 'show_user_profile', 'reta_show_user_wishlist_in_profile' );
add_action( 'edit_user_profile', 'reta_show_user_wishlist_in_profile' );
function reta_show_user_wishlist_in_profile( $user ) {
	$items = get_user_meta( $user->ID, '_reta_wishlist', true );
	?>
	<h3><?php esc_html_e( 'User Wishlist', 'reta' ); ?></h3>
	<table class="form-table">
		<tr>
			<th><label><?php esc_html_e( 'Products in Wishlist', 'reta' ); ?></label></th>
			<td>
				<?php if ( ! empty( $items ) && is_array( $items ) ) : ?>
					<ul style="list-style: disc; padding-left: 20px;">
						<?php foreach ( $items as $product_id ) : 
							$product = wc_get_product( $product_id );
							if ( $product ) : ?>
								<li>
									<a href="<?php echo get_edit_post_link( $product_id ); ?>">
										<?php echo esc_html( $product->get_name() ); ?>
									</a>
									(SKU: <?php echo esc_html( $product->get_sku() ); ?>)
								</li>
							<?php endif;
						endforeach; ?>
					</ul>
				<?php else : ?>
					<p><?php esc_html_e( 'No items in wishlist.', 'reta' ); ?></p>
				<?php endif; ?>
			</td>
		</tr>
	</table>
	<?php
}
