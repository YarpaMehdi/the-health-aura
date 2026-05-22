<?php
/**
 * WooCommerce setup and overrides.
 *
 * @package Reta
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

// Remove default WooCommerce wrapper
remove_action( 'woocommerce_before_main_content', 'woocommerce_output_content_wrapper', 10 );
remove_action( 'woocommerce_after_main_content', 'woocommerce_output_content_wrapper_end', 10 );

// Remove default WooCommerce result count and ordering UI (we built our own)
remove_action( 'woocommerce_before_shop_loop', 'woocommerce_result_count', 20 );
remove_action( 'woocommerce_before_shop_loop', 'woocommerce_catalog_ordering', 30 );

// Add Reta wrappers. Skipped on single-product where the template renders its own
// full-width section with its own container.
add_action( 'woocommerce_before_main_content', 'reta_wrapper_start', 10 );
function reta_wrapper_start() {
	if ( function_exists( 'is_product' ) && is_product() ) {
		echo '<main id="primary" class="site-main">';
		return;
	}
	echo '<main id="primary" class="site-main mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-12">';
}

add_action( 'woocommerce_after_main_content', 'reta_wrapper_end', 10 );
function reta_wrapper_end() {
	echo '</main>';
}

// Force the cart and checkout WP pages to render the classic shortcodes instead of
// the WooCommerce React-based blocks (woocommerce/cart, woocommerce/checkout).
// The shortcodes load our customised cart.php / form-checkout.php templates; the
// blocks render their own JS-driven UI that ignores PHP template overrides.
add_filter( 'the_content', 'reta_force_woo_shortcode', 5 );
function reta_force_woo_shortcode( $content ) {
	if ( ! function_exists( 'is_cart' ) || ! in_the_loop() || ! is_main_query() ) {
		return $content;
	}
	if ( is_cart() ) {
		return '[woocommerce_cart]';
	}
	if ( is_checkout() ) {
		return '[woocommerce_checkout]';
	}
	return $content;
}

// Buy Now: when the add-to-cart form was submitted with reta_buy_now=1,
// send the user straight to checkout after the product (and its variation) is added.
add_filter( 'woocommerce_add_to_cart_redirect', 'reta_buy_now_redirect', 10, 1 );
function reta_buy_now_redirect( $url ) {
	if ( ! empty( $_REQUEST['reta_buy_now'] ) ) {
		return wc_get_checkout_url();
	}
	return $url;
}

// On single product pages, restyle WooCommerce's default breadcrumb to match the
// shop archive's chevron-separated breadcrumb and wrap it in our page container.
// archive-product.php passes its own args so this filter only affects single product.
add_filter( 'woocommerce_breadcrumb_defaults', 'reta_breadcrumb_defaults' );
function reta_breadcrumb_defaults( $defaults ) {
	if ( ! function_exists( 'is_product' ) || ! is_product() ) {
		return $defaults;
	}
	return array(
		'delimiter'   => '<svg class="mx-1 h-4 w-4 text-gray-400 rtl:rotate-180" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24"><path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m9 5 7 7-7 7"/></svg>',
		'wrap_before' => '<nav class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 pt-8 flex" aria-label="Breadcrumb"><ol class="inline-flex items-center space-x-1 md:space-x-2 rtl:space-x-reverse">',
		'wrap_after'  => '</ol></nav>',
		'before'      => '<li class="inline-flex items-center text-sm font-medium text-gray-700 hover:text-primary-600 dark:text-gray-400 dark:hover:text-white">',
		'after'       => '</li>',
		'home'        => _x( 'Home', 'breadcrumb', 'woocommerce' ),
	);
}

// Remove sidebar from single product
add_action( 'wp', 'reta_remove_sidebar_product_pages' );
function reta_remove_sidebar_product_pages() {
	if ( is_product() ) {
		remove_action( 'woocommerce_sidebar', 'woocommerce_get_sidebar', 10 );
	}
}

// Add fragment to update cart count
add_filter( 'woocommerce_add_to_cart_fragments', 'reta_cart_count_fragments', 10, 1 );
function reta_cart_count_fragments( $fragments ) {
	if ( ! WC()->cart ) {
		return $fragments;
	}
	$fragments['span.cart-count'] = '<span class="cart-count absolute -top-2 -right-2 bg-primary-700 text-white text-[10px] font-bold rounded-full h-5 w-5 flex items-center justify-center group-hover:scale-110 transition-transform">' . esc_html( WC()->cart->get_cart_contents_count() ) . '</span>';
	$fragments['span.mobile-cart-count'] = '<span class="mobile-cart-count">' . sprintf( esc_html__( 'Cart (%d)', 'reta' ), WC()->cart->get_cart_contents_count() ) . '</span>';
	return $fragments;
}

/**
 * Get custom product tabs data.
 * Assuming a repeater field 'custom_tabs' (Title, Content).
 */
function reta_get_custom_product_tabs( $product_id ) {
	$tabs = array();

	// Check our custom native meta first
	$custom_meta_tabs = get_post_meta( $product_id, '_reta_custom_tabs', true );
	if ( is_array( $custom_meta_tabs ) && ! empty( $custom_meta_tabs ) ) {
		foreach ( $custom_meta_tabs as $tab ) {
			if ( ! empty( $tab['title'] ) && ! empty( $tab['content'] ) ) {
				$tabs[] = array(
					'title'   => $tab['title'],
					'content' => $tab['content'],
				);
			}
		}
	}

	// Fallback to ACF if the user still has old data there (optional safety)
	if ( empty( $tabs ) && function_exists( 'get_field' ) ) {
		$acf_tabs = get_field( 'custom_tabs', $product_id );
		if ( $acf_tabs ) {
			foreach ( $acf_tabs as $tab ) {
				if ( ! empty( $tab['title'] ) && ! empty( $tab['content'] ) ) {
					$tabs[] = array(
						'title'   => $tab['title'],
						'content' => $tab['content'],
					);
				}
			}
		}
	}

	// Fallback/Standard Product Tabs (Description, Additional Info, Reviews) if no custom tabs
	if ( empty( $tabs ) ) {
		global $product;
		if ( ! $product ) {
			$product = wc_get_product( $product_id );
		}
		
		if ( $product ) {
			$standard_tabs = apply_filters( 'woocommerce_product_tabs', array() );
			foreach ( $standard_tabs as $key => $tab ) {
				ob_start();
				call_user_func( $tab['callback'], $key, $tab );
				$content = ob_get_clean();

				$tabs[] = array(
					'title'   => $tab['title'],
					'content' => $content,
				);
			}
		}
	}

	return $tabs;
}

/**
 * Remove default related products to render our custom carousel.
 */
remove_action( 'woocommerce_after_single_product_summary', 'woocommerce_output_related_products', 20 );

function reta_render_related_products_carousel() {
	global $product;

	if ( ! $product ) {
		return;
	}

	$related = wc_get_related_products( $product->get_id(), 8 );

	if ( empty( $related ) ) {
		return;
	}

	$args = array(
		'post_type'      => 'product',
		'posts_per_page' => 8,
		'post__in'       => $related,
		'orderby'        => 'post__in',
	);

	$products = new WP_Query( $args );

	if ( $products->have_posts() ) : ?>
		<div class="related-products-wrapper">
			<div class="flex items-center justify-between mb-5 lg:mb-5">
				<h2 class="text-3xl font-bold text-gray-900 dark:text-white"><?php esc_html_e( 'You May Also Like', 'reta' ); ?></h2>
				<div class="flex gap-2">
					<button class="related-prev p-3 rounded-full bg-white dark:bg-gray-700 text-gray-900 dark:text-white shadow-sm hover:bg-primary-600 hover:text-white transition-all disabled:opacity-50">
						<svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
					</button>
					<button class="related-next p-3 rounded-full bg-white dark:bg-gray-700 text-gray-900 dark:text-white shadow-sm hover:bg-primary-600 hover:text-white transition-all disabled:opacity-50">
						<svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
					</button>
				</div>
			</div>

			<div class="swiper related-products-swiper overflow-visible">
				<div class="swiper-wrapper">
					<?php while ( $products->have_posts() ) : $products->the_post(); ?>
						<div class="swiper-slide h-auto">
							<?php wc_get_template_part( 'content', 'product' ); ?>
						</div>
					<?php endwhile; ?>
				</div>
			</div>
		</div>
		<?php
		wp_reset_postdata();
	endif;
}

// Preserve drawer wrapper classes when WooCommerce replaces the mini-cart via AJAX fragments.
// Without this, add/remove-to-cart strips p-6/flex-grow/overflow-y-auto from the parent div,
// causing the subtotal to sit flush against the drawer edge.
add_filter( 'woocommerce_add_to_cart_fragments', 'reta_mini_cart_fragment', 999, 1 );
function reta_mini_cart_fragment( $fragments ) {
	ob_start();
	?>
	<div class="flex-grow overflow-y-auto p-6 bg-body/50 widget_shopping_cart_content">
		<?php woocommerce_mini_cart(); ?>
	</div>
	<?php
	$fragments['div.widget_shopping_cart_content'] = ob_get_clean();
	return $fragments;
}

// Change default WooCommerce columns to 3
add_filter( 'loop_shop_columns', 'reta_loop_columns', 20 );
function reta_loop_columns() {
	return 3;
}

// 6 products per page — drives the infinite scroll batches.
add_filter( 'loop_shop_per_page', 'reta_loop_per_page', 999 );
function reta_loop_per_page() {
	return 6;
}

/**
 * Get currently active product category slugs from URL filter or category archive.
 *
 * @return string[] Unique list of slugs.
 */
function reta_get_active_filter_cats() {
	$slugs = array();

	if ( ! empty( $_GET['filter_cat'] ) ) {
		$raw   = wp_unslash( $_GET['filter_cat'] );
		$slugs = array_filter( array_map( 'sanitize_title', array_map( 'trim', explode( ',', $raw ) ) ) );
	}

	if ( function_exists( 'is_product_category' ) && is_product_category() ) {
		$current = get_queried_object();
		if ( $current && isset( $current->slug ) && ! in_array( $current->slug, $slugs, true ) ) {
			$slugs[] = $current->slug;
		}
	}

	return array_values( array_unique( $slugs ) );
}

/**
 * Build a /shop/ URL with the given category slug toggled in or out of the active filter set.
 * Preserves the current orderby value.
 */
function reta_toggle_filter_cat_url( $slug ) {
	$active = reta_get_active_filter_cats();

	if ( in_array( $slug, $active, true ) ) {
		$new = array_values( array_diff( $active, array( $slug ) ) );
	} else {
		$new = array_merge( $active, array( $slug ) );
	}

	$shop_url = wc_get_page_permalink( 'shop' );

	if ( empty( $new ) ) {
		$url = $shop_url;
	} else {
		$url = add_query_arg( 'filter_cat', implode( ',', $new ), $shop_url );
	}

	if ( ! empty( $_GET['orderby'] ) ) {
		$url = add_query_arg( 'orderby', sanitize_text_field( wp_unslash( $_GET['orderby'] ) ), $url );
	}

	return $url;
}

/**
 * Apply multi-category filter to the main shop query when filter_cat is present.
 */
add_action( 'pre_get_posts', 'reta_apply_filter_cat_query' );
function reta_apply_filter_cat_query( $query ) {
	if ( is_admin() || ! $query->is_main_query() ) {
		return;
	}
	if ( ! function_exists( 'is_shop' ) || ! is_shop() ) {
		return;
	}
	if ( empty( $_GET['filter_cat'] ) ) {
		return;
	}

	$slugs = array_filter( array_map( 'sanitize_title', explode( ',', wp_unslash( $_GET['filter_cat'] ) ) ) );
	if ( empty( $slugs ) ) {
		return;
	}

	$tax_query   = (array) $query->get( 'tax_query' );
	$tax_query[] = array(
		'taxonomy' => 'product_cat',
		'field'    => 'slug',
		'terms'    => $slugs,
		'operator' => 'IN',
	);
	$query->set( 'tax_query', $tax_query );
}

/**
 * Apply sorting to the WooCommerce product query via SQL clauses.
 * This is the most reliable approach since it directly modifies the final SQL.
 */
add_filter( 'posts_clauses', 'reta_orderby_price_clauses', 999, 2 );
function reta_orderby_price_clauses( $clauses, $query ) {
	global $wpdb;

	if ( is_admin() || ! $query->is_main_query() ) {
		return $clauses;
	}

	if ( ! isset( $_GET['orderby'] ) ) {
		return $clauses;
	}

	// Only apply on shop/product archive pages
	if ( ! is_shop() && ! is_product_category() && ! is_product_tag() ) {
		return $clauses;
	}

	$orderby = sanitize_text_field( $_GET['orderby'] );

	switch ( $orderby ) {
		case 'price':
			$clauses['join']    .= " LEFT JOIN {$wpdb->postmeta} AS price_meta ON ({$wpdb->posts}.ID = price_meta.post_id AND price_meta.meta_key = '_price') ";
			$clauses['orderby']  = "CAST(price_meta.meta_value AS DECIMAL(10,2)) ASC, {$wpdb->posts}.post_title ASC";
			break;

		case 'price-desc':
			$clauses['join']    .= " LEFT JOIN {$wpdb->postmeta} AS price_meta ON ({$wpdb->posts}.ID = price_meta.post_id AND price_meta.meta_key = '_price') ";
			$clauses['orderby']  = "CAST(price_meta.meta_value AS DECIMAL(10,2)) DESC, {$wpdb->posts}.post_title ASC";
			break;

		case 'popularity':
			$clauses['join']    .= " LEFT JOIN {$wpdb->postmeta} AS sales_meta ON ({$wpdb->posts}.ID = sales_meta.post_id AND sales_meta.meta_key = 'total_sales') ";
			$clauses['orderby']  = "CAST(sales_meta.meta_value AS UNSIGNED) DESC, {$wpdb->posts}.post_title ASC";
			break;

		case 'rating':
			$clauses['join']    .= " LEFT JOIN {$wpdb->postmeta} AS rating_meta ON ({$wpdb->posts}.ID = rating_meta.post_id AND rating_meta.meta_key = '_wc_average_rating') ";
			$clauses['orderby']  = "CAST(rating_meta.meta_value AS DECIMAL(3,2)) DESC, {$wpdb->posts}.post_title ASC";
			break;

		case 'date':
			$clauses['orderby'] = "{$wpdb->posts}.post_date DESC";
			break;
	}

	return $clauses;
}

/**
 * Move payment.php out of the order_review (right sidebar) so it only renders
 * once — in our form-checkout.php left column. Without this, the default WC
 * action chain renders payment options twice (left column + sidebar).
 *
 * Also drop the default thankyou order-details renderer — our custom thankyou.php
 * renders order/order-details.php and order/order-details-customer.php manually
 * (each in its own card) so the standard hook would cause duplicate output.
 */
add_action( 'init', 'reta_relocate_checkout_payment', 99 );
function reta_relocate_checkout_payment() {
	remove_action( 'woocommerce_checkout_order_review', 'woocommerce_checkout_payment', 20 );
	remove_action( 'woocommerce_thankyou', 'woocommerce_order_details_table', 10 );
}

/**
 * Status badge HTML for an order. Used on the thank-you page hero and inside
 * the my-account orders list. Color is mapped per status; falls back to gray
 * for unknown / custom statuses so plugin-registered statuses still render.
 *
 * @param WC_Order $order Order.
 * @param string   $size  'sm' | 'md' | 'lg'.
 */
function reta_order_status_badge( $order, $size = 'md' ) {
	if ( ! $order instanceof WC_Order ) {
		return '';
	}

	$status = $order->get_status();
	$colors = array(
		'pending'    => 'bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-200',
		'on-hold'    => 'bg-orange-100 text-orange-800 dark:bg-orange-900 dark:text-orange-200',
		'processing' => 'bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-200',
		'completed'  => 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200',
		'failed'     => 'bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-200',
		'cancelled'  => 'bg-gray-200 text-gray-700 dark:bg-gray-700 dark:text-gray-200',
		'refunded'   => 'bg-purple-100 text-purple-800 dark:bg-purple-900 dark:text-purple-200',
	);
	$color = isset( $colors[ $status ] ) ? $colors[ $status ] : 'bg-gray-100 text-gray-800 dark:bg-gray-700 dark:text-gray-200';

	$size_class = 'px-2.5 py-0.5 text-xs';
	if ( 'lg' === $size ) {
		$size_class = 'px-3 py-1.5 text-sm';
	} elseif ( 'sm' === $size ) {
		$size_class = 'px-2 py-0.5 text-[11px]';
	}

	return sprintf(
		'<span class="inline-flex items-center gap-1.5 rounded-full font-medium %1$s %2$s"><span aria-hidden="true" class="h-1.5 w-1.5 rounded-full bg-current"></span>%3$s</span>',
		esc_attr( $size_class ),
		esc_attr( $color ),
		esc_html( wc_get_order_status_name( $status ) )
	);
}

/**
 * Order-progress timeline HTML (Confirmed → Processing → Shipped → Delivered).
 *
 * The "current" step is derived from the order status. Failed / cancelled /
 * refunded orders intentionally short-circuit upstream; this function should
 * only be called for live order states.
 *
 * @param WC_Order $order Order.
 */
function reta_order_timeline( $order ) {
	if ( ! $order instanceof WC_Order ) {
		return '';
	}

	$status      = $order->get_status();
	$current_idx = 0; // confirmed.
	if ( 'processing' === $status || 'on-hold' === $status ) {
		$current_idx = 1;
	}
	if ( 'shipped' === $status || 'wc-shipped' === $status ) {
		$current_idx = 2;
	}
	if ( 'completed' === $status ) {
		$current_idx = 3;
	}

	$steps = array(
		array(
			'label' => __( 'Confirmed', 'reta' ),
			'icon'  => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>',
		),
		array(
			'label' => __( 'Processing', 'reta' ),
			'icon'  => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>',
		),
		array(
			'label' => __( 'Shipped', 'reta' ),
			'icon'  => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h11M9 21V3m0 18l-3-3m3 3l3-3m6-12l3 3m-3-3v18m0-18h2a2 2 0 012 2v12a2 2 0 01-2 2h-2"/>',
		),
		array(
			'label' => __( 'Delivered', 'reta' ),
			'icon'  => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>',
		),
	);

	ob_start();
	?>
	<div class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-700 dark:bg-gray-800 sm:p-8">
		<h3 class="mb-6 text-lg font-semibold text-gray-900 dark:text-white"><?php esc_html_e( 'Order Progress', 'reta' ); ?></h3>
		<ol class="reta-timeline relative grid grid-cols-2 gap-y-8 sm:grid-cols-4 sm:gap-y-0">
			<?php foreach ( $steps as $i => $step ) :
				$is_done    = $i <= $current_idx;
				$is_current = $i === $current_idx;
				?>
				<li class="reta-timeline-step flex flex-col items-center text-center">
					<?php if ( $i < count( $steps ) - 1 ) : ?>
						<span aria-hidden="true" class="reta-timeline-line absolute top-5 hidden h-0.5 sm:block <?php echo $i < $current_idx ? 'bg-primary-600' : 'bg-gray-200 dark:bg-gray-700'; ?>" style="left: calc(<?php echo (int) $i; ?> * 25% + 12.5% + 1.25rem); width: calc(25% - 2.5rem);"></span>
					<?php endif; ?>
					<span class="reta-timeline-dot z-10 mb-3 flex h-10 w-10 items-center justify-center rounded-full ring-4 <?php echo $is_done ? 'bg-primary-600 text-white ring-primary-100 dark:ring-primary-900' : 'bg-gray-100 text-gray-400 ring-gray-50 dark:bg-gray-700 dark:text-gray-500 dark:ring-gray-800'; ?>">
						<svg class="h-5 w-5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><?php echo $step['icon']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></svg>
					</span>
					<span class="text-sm font-medium <?php echo $is_done ? 'text-gray-900 dark:text-white' : 'text-gray-500 dark:text-gray-400'; ?>"><?php echo esc_html( $step['label'] ); ?></span>
					<?php if ( $is_current ) : ?>
						<span class="mt-1 text-xs text-primary-600 dark:text-primary-400"><?php esc_html_e( 'Current', 'reta' ); ?></span>
					<?php endif; ?>
				</li>
			<?php endforeach; ?>
		</ol>
	</div>
	<?php
	return ob_get_clean();
}

/**
 * Render the delivery methods card grid for the checkout left column.
 *
 * Iterates WC()->shipping->get_packages() and outputs each available rate as a
 * Flowbite-style radio card. The chosen rate is read from the session.
 *
 * Output is registered as the `.reta-delivery-methods` fragment below so the
 * standard update_order_review AJAX call refreshes the cards when address /
 * country / state changes.
 */
function reta_render_delivery_methods() {
	if ( ! WC()->cart || ! WC()->cart->needs_shipping() || ! WC()->cart->show_shipping() ) {
		return;
	}

	$packages = WC()->shipping()->get_packages();
	if ( empty( $packages ) ) {
		return;
	}

	$chosen_methods = WC()->session->get( 'chosen_shipping_methods', array() );

	foreach ( $packages as $i => $package ) :
		$rates  = $package['rates'];
		$chosen = isset( $chosen_methods[ $i ] ) ? $chosen_methods[ $i ] : '';
		?>
		<div class="grid grid-cols-1 gap-4 md:grid-cols-3" data-package-index="<?php echo esc_attr( $i ); ?>">
			<?php
			if ( empty( $rates ) ) :
				?>
				<div class="md:col-span-3 rounded-lg border border-yellow-200 bg-yellow-50 p-4 text-sm text-yellow-800 dark:border-yellow-800 dark:bg-yellow-900 dark:text-yellow-100">
					<?php
					echo wp_kses_post(
						apply_filters(
							'woocommerce_no_shipping_available_html',
							__( 'There are no shipping options available. Please ensure that your address has been entered correctly, or contact us if you need any help.', 'woocommerce' )
						)
					);
					?>
				</div>
				<?php
			else :
				foreach ( $rates as $rate ) :
					$rate_id     = $rate->get_id();
					$input_id    = 'shipping_method_' . $i . '_' . sanitize_html_class( $rate_id );
					$desc_id     = $input_id . '_text';
					$rate_label  = wc_cart_totals_shipping_method_label( $rate );
					$rate_cost   = $rate->cost;
					$method_meta = $rate->get_meta_data();
					$is_chosen   = ( $rate_id === $chosen );
					?>
					<div class="reta-delivery-method-card rounded-lg border border-gray-200 bg-gray-50 p-4 dark:border-gray-700 dark:bg-gray-800">
						<div class="flex items-start">
							<div class="flex h-5 items-center">
								<input id="<?php echo esc_attr( $input_id ); ?>" type="radio" name="shipping_method[<?php echo esc_attr( $i ); ?>]" value="<?php echo esc_attr( $rate_id ); ?>" class="shipping_method h-4 w-4 border-gray-300 bg-white text-primary-600 focus:ring-2 focus:ring-primary-600 dark:border-gray-600 dark:bg-gray-700 dark:ring-offset-gray-800 dark:focus:ring-primary-600" <?php checked( $is_chosen, true ); ?> aria-describedby="<?php echo esc_attr( $desc_id ); ?>" />
							</div>
							<div class="ms-4 text-sm">
								<label for="<?php echo esc_attr( $input_id ); ?>" class="font-medium leading-none text-gray-900 dark:text-white cursor-pointer">
									<?php echo wp_kses_post( $rate_label ); ?>
								</label>
								<?php if ( ! empty( $method_meta ) ) : ?>
									<p id="<?php echo esc_attr( $desc_id ); ?>" class="mt-1 text-xs font-normal text-gray-500 dark:text-gray-400">
										<?php
										foreach ( $method_meta as $meta_key => $meta_value ) {
											echo esc_html( $meta_key ) . ': ' . esc_html( is_scalar( $meta_value ) ? $meta_value : wp_json_encode( $meta_value ) ) . ' ';
										}
										?>
									</p>
								<?php endif; ?>
							</div>
						</div>
					</div>
					<?php
				endforeach;
			endif;
			?>
		</div>
		<?php
	endforeach;
}

/**
 * Register `.reta-delivery-methods` as a checkout AJAX fragment so WC's
 * update_order_review automatically refreshes the cards when the address /
 * country / state changes (rates may shift, e.g. free-shipping unlocks).
 */
add_filter( 'woocommerce_update_order_review_fragments', 'reta_checkout_fragments' );
function reta_checkout_fragments( $fragments ) {
	ob_start();
	?>
	<div class="reta-delivery-methods">
		<?php reta_render_delivery_methods(); ?>
	</div>
	<?php
	$fragments['.reta-delivery-methods'] = ob_get_clean();
	return $fragments;
}

/**
 * Unified coupon section (cart + checkout).
 *
 * Renders a labelled input + Apply button + inline message area + the list of
 * already-applied coupons (each with a Remove × button). The same markup is
 * reused by reta_ajax_apply_coupon / reta_ajax_remove_coupon to refresh the
 * section in place over AJAX, and by the checkout fragment filter so WC's
 * standard update_checkout AJAX picks up coupon changes too.
 *
 * @param string $context 'cart' or 'checkout'.
 */
function reta_render_coupon_section( $context = 'cart' ) {
	if ( ! wc_coupons_enabled() ) {
		return;
	}

	$applied  = ( WC()->cart instanceof WC_Cart ) ? WC()->cart->get_applied_coupons() : array();
	$input_id = 'reta-coupon-code-' . sanitize_html_class( $context );
	?>
	<div class="reta-coupon-section space-y-4 rounded-lg border border-gray-200 bg-white p-4 shadow-sm dark:border-gray-700 dark:bg-gray-800 sm:p-6" data-context="<?php echo esc_attr( $context ); ?>">
		<div>
			<label for="<?php echo esc_attr( $input_id ); ?>" class="mb-2 block text-sm font-medium text-gray-900 dark:text-white">
				<?php esc_html_e( 'Have a voucher or gift card?', 'reta' ); ?>
			</label>
			<div class="flex flex-col gap-2 sm:flex-row">
				<input type="text" id="<?php echo esc_attr( $input_id ); ?>" class="reta-coupon-input block w-full rounded-lg border border-gray-300 bg-gray-50 p-2.5 text-sm text-gray-900 focus:border-primary-500 focus:ring-primary-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:placeholder:text-gray-400" placeholder="<?php esc_attr_e( 'Enter code', 'reta' ); ?>" autocomplete="off" maxlength="40" />
				<button type="button" class="reta-coupon-apply inline-flex shrink-0 items-center justify-center gap-2 rounded-lg bg-primary-700 px-5 py-2.5 text-sm font-medium text-white hover:bg-primary-800 focus:outline-none focus:ring-4 focus:ring-primary-300 disabled:cursor-not-allowed disabled:opacity-60 dark:bg-primary-600 dark:hover:bg-primary-700">
					<span class="reta-coupon-apply-text"><?php esc_html_e( 'Apply Code', 'reta' ); ?></span>
					<svg class="reta-coupon-spinner hidden h-4 w-4 animate-spin" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
						<circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
						<path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"></path>
					</svg>
				</button>
			</div>
			<div class="reta-coupon-message mt-2 hidden text-sm" role="status" aria-live="polite"></div>
		</div>

		<?php if ( ! empty( $applied ) ) : ?>
			<ul class="reta-coupon-applied space-y-2">
				<?php
				foreach ( $applied as $code ) :
					$discount_amount = WC()->cart->get_coupon_discount_amount( $code, WC()->cart->display_cart_ex_tax );
					?>
					<li class="flex items-center justify-between gap-3 rounded-lg border border-green-200 bg-green-50 p-3 dark:border-green-800 dark:bg-green-900/20" data-code="<?php echo esc_attr( $code ); ?>">
						<div class="flex min-w-0 items-center gap-3">
							<svg class="h-5 w-5 shrink-0 text-green-600 dark:text-green-400" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
								<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>
							</svg>
							<div class="min-w-0">
								<p class="truncate text-sm font-semibold uppercase tracking-wide text-gray-900 dark:text-white"><?php echo esc_html( $code ); ?></p>
								<p class="text-xs font-medium text-green-700 dark:text-green-300">
									<?php
									/* translators: %s: discount amount */
									printf( esc_html__( '-%s discount', 'reta' ), wp_kses_post( wc_price( $discount_amount ) ) );
									?>
								</p>
							</div>
						</div>
						<button type="button" class="reta-coupon-remove inline-flex h-7 w-7 shrink-0 items-center justify-center rounded-full text-gray-500 transition hover:bg-white hover:text-red-600 focus:outline-none focus:ring-2 focus:ring-red-300 disabled:cursor-not-allowed disabled:opacity-60 dark:hover:bg-gray-700 dark:hover:text-red-400" aria-label="<?php echo esc_attr( sprintf( __( 'Remove coupon %s', 'reta' ), $code ) ); ?>">
							<svg class="h-4 w-4" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
						</button>
					</li>
					<?php
				endforeach;
				?>
			</ul>
		<?php endif; ?>
	</div>
	<?php
}

/**
 * Cart-page Order Summary card. Extracted into a helper so the AJAX coupon
 * apply/remove handlers can return refreshed totals HTML and the JS can swap
 * the card in place. The wrapping `.reta-cart-summary-card` class is the
 * stable hook for that swap.
 */
function reta_render_cart_summary() {
	$cart = WC()->cart;
	if ( ! $cart instanceof WC_Cart ) {
		return;
	}

	$subtotal_value = (float) $cart->get_subtotal();
	$discount_value = (float) $cart->get_discount_total();
	$shipping_value = (float) $cart->get_shipping_total();
	$tax_value      = (float) $cart->get_total_tax();
	?>
	<div class="reta-cart-summary-card space-y-4 rounded-lg border border-border bg-surface p-4 shadow-sm sm:p-6">
		<p class="text-xl font-semibold text-main"><?php esc_html_e( 'Order summary', 'reta' ); ?></p>

		<div class="space-y-4">
			<div class="space-y-2">
				<dl class="flex items-center justify-between gap-4">
					<dt class="text-base font-normal text-muted"><?php esc_html_e( 'Original price', 'reta' ); ?></dt>
					<dd class="text-base font-medium text-main"><?php echo wp_kses_post( wc_price( $subtotal_value ) ); ?></dd>
				</dl>

				<?php if ( $discount_value > 0 ) : ?>
					<dl class="flex items-center justify-between gap-4">
						<dt class="text-base font-normal text-muted"><?php esc_html_e( 'Savings', 'reta' ); ?></dt>
						<dd class="text-base font-medium text-green-600">-<?php echo wp_kses_post( wc_price( $discount_value ) ); ?></dd>
					</dl>
				<?php endif; ?>

				<?php if ( $cart->needs_shipping() && $shipping_value > 0 ) : ?>
					<dl class="flex items-center justify-between gap-4">
						<dt class="text-base font-normal text-muted"><?php esc_html_e( 'Shipping', 'reta' ); ?></dt>
						<dd class="text-base font-medium text-main"><?php echo wp_kses_post( wc_price( $shipping_value ) ); ?></dd>
					</dl>
				<?php endif; ?>

				<?php if ( wc_tax_enabled() && $tax_value > 0 ) : ?>
					<dl class="flex items-center justify-between gap-4">
						<dt class="text-base font-normal text-muted"><?php esc_html_e( 'Tax', 'reta' ); ?></dt>
						<dd class="text-base font-medium text-main"><?php echo wp_kses_post( wc_price( $tax_value ) ); ?></dd>
					</dl>
				<?php endif; ?>
			</div>

			<dl class="flex items-center justify-between gap-4 border-t border-border pt-2">
				<dt class="text-base font-bold text-main"><?php esc_html_e( 'Total', 'reta' ); ?></dt>
				<dd class="text-base font-bold text-main"><?php echo wp_kses_post( $cart->get_total() ); ?></dd>
			</dl>
		</div>

		<a href="<?php echo esc_url( wc_get_checkout_url() ); ?>" class="flex w-full items-center justify-center rounded-lg bg-primary-700 px-5 py-2.5 text-sm font-medium text-white hover:bg-primary-800 focus:outline-none focus:ring-4 focus:ring-primary-300 transition-colors">
			<?php esc_html_e( 'Proceed to Checkout', 'reta' ); ?>
		</a>

		<div class="flex items-center justify-center gap-2">
			<span class="text-sm font-normal text-muted"><?php esc_html_e( 'or', 'reta' ); ?></span>
			<a href="<?php echo esc_url( apply_filters( 'woocommerce_continue_shopping_redirect', wc_get_page_permalink( 'shop' ) ) ); ?>" class="inline-flex items-center gap-2 text-sm font-medium text-primary-700 underline hover:no-underline">
				<?php esc_html_e( 'Continue Shopping', 'reta' ); ?>
				<svg class="h-5 w-5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 12H5m14 0-4 4m4-4-4-4" /></svg>
			</a>
		</div>
	</div>
	<?php
}

/**
 * AJAX: apply a coupon on cart or checkout. Validates via WooCommerce's own
 * apply_coupon() (so usage limits, expiry, restrictions, min/max spend, email
 * restrictions etc. are enforced exactly like in the standard flow) and
 * returns the refreshed coupon section + cart summary HTML.
 */
add_action( 'wp_ajax_reta_apply_coupon', 'reta_ajax_apply_coupon' );
add_action( 'wp_ajax_nopriv_reta_apply_coupon', 'reta_ajax_apply_coupon' );
function reta_ajax_apply_coupon() {
	check_ajax_referer( 'reta-coupon', 'nonce' );

	if ( ! wc_coupons_enabled() ) {
		wp_send_json_error( array( 'message' => __( 'Coupons are currently disabled.', 'reta' ) ), 400 );
	}

	if ( ! WC()->cart instanceof WC_Cart ) {
		wp_send_json_error( array( 'message' => __( 'Cart is not available.', 'reta' ) ), 400 );
	}

	if ( WC()->cart->is_empty() ) {
		wp_send_json_error( array( 'message' => __( 'Your cart is empty.', 'reta' ) ), 400 );
	}

	$raw  = isset( $_POST['coupon_code'] ) ? wp_unslash( $_POST['coupon_code'] ) : '';
	$code = function_exists( 'wc_format_coupon_code' ) ? wc_format_coupon_code( $raw ) : strtolower( trim( wc_clean( $raw ) ) );
	if ( '' === $code ) {
		wp_send_json_error( array( 'message' => __( 'Please enter a coupon code.', 'reta' ) ), 400 );
	}

	if ( WC()->cart->has_discount( $code ) ) {
		wp_send_json_error( array( 'message' => __( 'This coupon has already been applied.', 'reta' ) ), 400 );
	}

	// Clear any pre-existing notices so we can read only what apply_coupon writes.
	wc_clear_notices();

	$applied = WC()->cart->apply_coupon( $code );

	if ( ! $applied ) {
		$errors = wc_get_notices( 'error' );
		wc_clear_notices();
		$msg = ! empty( $errors )
			? implode( ' ', array_map( static function ( $n ) { return wp_strip_all_tags( $n['notice'] ); }, $errors ) )
			: __( 'Coupon could not be applied.', 'reta' );
		wp_send_json_error( array( 'message' => $msg ), 400 );
	}

	WC()->cart->calculate_totals();

	$success = wc_get_notices( 'success' );
	wc_clear_notices();
	$msg = ! empty( $success )
		? wp_strip_all_tags( $success[0]['notice'] )
		: sprintf( __( 'Coupon "%s" applied.', 'reta' ), $code );

	wp_send_json_success( reta_coupon_response_payload( $msg ) );
}

/**
 * AJAX: remove a previously-applied coupon by code.
 */
add_action( 'wp_ajax_reta_remove_coupon', 'reta_ajax_remove_coupon' );
add_action( 'wp_ajax_nopriv_reta_remove_coupon', 'reta_ajax_remove_coupon' );
function reta_ajax_remove_coupon() {
	check_ajax_referer( 'reta-coupon', 'nonce' );

	if ( ! WC()->cart instanceof WC_Cart ) {
		wp_send_json_error( array( 'message' => __( 'Cart is not available.', 'reta' ) ), 400 );
	}

	$raw  = isset( $_POST['coupon_code'] ) ? wp_unslash( $_POST['coupon_code'] ) : '';
	$code = function_exists( 'wc_format_coupon_code' ) ? wc_format_coupon_code( $raw ) : strtolower( trim( wc_clean( $raw ) ) );
	if ( '' === $code ) {
		wp_send_json_error( array( 'message' => __( 'No coupon to remove.', 'reta' ) ), 400 );
	}

	if ( ! WC()->cart->has_discount( $code ) ) {
		wp_send_json_error( array( 'message' => __( 'That coupon is not applied.', 'reta' ) ), 400 );
	}

	wc_clear_notices();
	WC()->cart->remove_coupon( $code );
	WC()->cart->calculate_totals();

	$msg = sprintf( __( 'Coupon "%s" removed.', 'reta' ), $code );

	wp_send_json_success( reta_coupon_response_payload( $msg ) );
}

/**
 * Build the JSON payload for both apply / remove handlers — a flash message
 * plus pre-rendered section + cart summary HTML so the JS can swap markup
 * without making a second round trip.
 */
function reta_coupon_response_payload( $message ) {
	$context = isset( $_POST['context'] ) ? sanitize_key( wp_unslash( $_POST['context'] ) ) : 'cart';
	if ( ! in_array( $context, array( 'cart', 'checkout' ), true ) ) {
		$context = 'cart';
	}

	ob_start();
	reta_render_coupon_section( $context );
	$section_html = ob_get_clean();

	$cart_summary_html = '';
	if ( 'cart' === $context ) {
		ob_start();
		reta_render_cart_summary();
		$cart_summary_html = ob_get_clean();
	}

	return array(
		'message'           => $message,
		'context'           => $context,
		'section_html'      => $section_html,
		'cart_summary_html' => $cart_summary_html,
	);
}

/**
 * Register the checkout coupon section as an order-review fragment so WC's
 * standard update_checkout AJAX refreshes it whenever the order review is
 * recalculated (address change, shipping pick, etc.).
 */
add_filter( 'woocommerce_update_order_review_fragments', 'reta_checkout_coupon_section_fragment' );
function reta_checkout_coupon_section_fragment( $fragments ) {
	ob_start();
	reta_render_coupon_section( 'checkout' );
	$fragments['.reta-coupon-section[data-context="checkout"]'] = ob_get_clean();
	return $fragments;
}

/**
 * Localise the coupon AJAX endpoint + nonce on cart and checkout pages.
 */
add_action( 'wp_enqueue_scripts', 'reta_localise_coupon_endpoint', 30 );
function reta_localise_coupon_endpoint() {
	$on_cart     = function_exists( 'is_cart' ) && is_cart();
	$on_checkout = function_exists( 'is_checkout' ) && is_checkout();
	if ( ! $on_cart && ! $on_checkout ) {
		return;
	}
	wp_localize_script(
		'reta-main',
		'retaCoupon',
		array(
			'ajax_url' => admin_url( 'admin-ajax.php' ),
			'nonce'    => wp_create_nonce( 'reta-coupon' ),
			'i18n'     => array(
				'enter_code'    => __( 'Please enter a coupon code.', 'reta' ),
				'network_error' => __( 'Network error. Please try again.', 'reta' ),
				'generic_apply' => __( 'Coupon could not be applied.', 'reta' ),
				'generic_rem'   => __( 'Could not remove coupon.', 'reta' ),
			),
		)
	);
}

/**
 * Checkout: enforce a tighter billing/shipping field sequence and the
 * two-column-where-applicable layout.
 *
 * Sequence (matches the design spec):
 *   row 1 — first_name (½) | last_name (½)
 *   row 2 — email      (½) | phone     (½)   (billing only)
 *   row 3 — address_1  (full)
 *   row 3b— address_2  (full, optional unit/apt — kept for usability)
 *   row 4 — country    (½) | city      (½)
 *   row 5 — state      (½) | postcode  (½)
 *
 * The 2-col grid is driven by .form-row-first / .form-row-last / .form-row-wide
 * classes, which the existing CSS in input.css maps onto a `grid-cols-2`
 * layout (collapsing to 1 col on < sm). Setting `priority` here controls the
 * order WC renders fields in via WC()->checkout->get_checkout_fields().
 *
 * Why the filter instead of a custom template: form-billing.php iterates over
 * the *filtered* field list and calls woocommerce_form_field() per entry. A
 * filter keeps WC's automatic country → state cascade, validation, and
 * autocomplete attributes intact — a bespoke template would have to re-implement
 * them. The `company` field is dropped since it isn't in the spec.
 */
add_filter( 'woocommerce_checkout_fields', 'reta_reorder_checkout_fields', 99 );
function reta_reorder_checkout_fields( $fields ) {
	$layout = array(
		'first_name' => array( 'priority' => 10, 'layout' => 'form-row-first' ),
		'last_name'  => array( 'priority' => 20, 'layout' => 'form-row-last' ),
		'email'      => array( 'priority' => 30, 'layout' => 'form-row-first' ),
		'phone'      => array( 'priority' => 40, 'layout' => 'form-row-last' ),
		'address_1'  => array( 'priority' => 50, 'layout' => 'form-row-wide' ),
		'address_2'  => array( 'priority' => 55, 'layout' => 'form-row-wide' ),
		'country'    => array( 'priority' => 60, 'layout' => 'form-row-first' ),
		'city'       => array( 'priority' => 70, 'layout' => 'form-row-last' ),
		'state'      => array( 'priority' => 80, 'layout' => 'form-row-first' ),
		'postcode'   => array( 'priority' => 90, 'layout' => 'form-row-last' ),
	);

	foreach ( array( 'billing', 'shipping' ) as $section ) {
		if ( ! isset( $fields[ $section ] ) ) {
			continue;
		}

		// Drop the company field — not in the spec.
		unset( $fields[ $section ][ $section . '_company' ] );

		foreach ( $layout as $key => $cfg ) {
			$field_id = $section . '_' . $key;
			if ( ! isset( $fields[ $section ][ $field_id ] ) ) {
				continue;
			}
			$fields[ $section ][ $field_id ]['priority'] = $cfg['priority'];
			$fields[ $section ][ $field_id ]             = reta_set_field_layout_class( $fields[ $section ][ $field_id ], $cfg['layout'] );
		}
	}

	return $fields;
}

/**
 * Replace the layout slot class on a checkout field while preserving every
 * other class WC has attached (notably `address-field` and
 * `update_totals_on_change`, which drive the country/state/postcode cascade).
 */
function reta_set_field_layout_class( $field, $layout ) {
	$existing = isset( $field['class'] ) && is_array( $field['class'] ) ? $field['class'] : array();
	$existing = array_diff( $existing, array( 'form-row-first', 'form-row-last', 'form-row-wide' ) );
	$existing[] = $layout;
	$field['class'] = array_values( array_unique( $existing ) );
	return $field;
}

/**
 * Mirror the field layout into the country locale array so WooCommerce's
 * address-i18n.js reapplies the same classes on country change / page load.
 *
 * Without this, the JS reads classes from wc_address_i18n_params.locale and
 * overwrites our server-rendered `form-row-first`/`form-row-last` with the
 * defaults (`form-row-wide`), collapsing country/city/state/postcode rows
 * back to single columns.
 *
 * Two hooks are needed because WC builds the locale in stages:
 *   1. woocommerce_get_country_locale       — handles per-country overrides
 *      (HU, JP, IR, …) that ship their own `class` arrays.
 *   2. woocommerce_get_country_locale_base  — runs LAST against `default` and
 *      the shop's base country, after WC has overwritten `default` from
 *      get_default_address_fields() (class-wc-countries.php:1700).
 */
function reta_address_layout_classes() {
	return array(
		'address_1' => array( 'form-row-wide', 'address-field' ),
		'address_2' => array( 'form-row-wide', 'address-field' ),
		'city'      => array( 'form-row-last', 'address-field' ),
		'state'     => array( 'form-row-first', 'address-field' ),
		'postcode'  => array( 'form-row-last', 'address-field' ),
	);
}

add_filter( 'woocommerce_get_country_locale', 'reta_normalize_country_locale_classes', 99 );
function reta_normalize_country_locale_classes( $locale ) {
	$target = reta_address_layout_classes();
	foreach ( $locale as $code => $entry ) {
		if ( ! is_array( $entry ) || 'default' === $code ) {
			continue;
		}
		foreach ( $target as $field => $classes ) {
			if ( isset( $entry[ $field ]['class'] ) ) {
				$entry[ $field ]['class'] = $classes;
			}
		}
		$locale[ $code ] = $entry;
	}
	return $locale;
}

add_filter( 'woocommerce_get_country_locale_base', 'reta_normalize_locale_base_classes' );
function reta_normalize_locale_base_classes( $entry ) {
	if ( ! is_array( $entry ) ) {
		return $entry;
	}
	foreach ( reta_address_layout_classes() as $field => $classes ) {
		if ( ! isset( $entry[ $field ] ) || ! is_array( $entry[ $field ] ) ) {
			$entry[ $field ] = array();
		}
		$entry[ $field ]['class'] = $classes;
	}
	return $entry;
}

/**
 * My Account → Orders status filter.
 *
 * orders.php's filter form posts ?filter_status=processing|completed|... back
 * to itself; this hook narrows the query so the result list reflects it.
 */
add_filter( 'woocommerce_my_account_my_orders_query', 'reta_filter_my_account_orders' );
function reta_filter_my_account_orders( $args ) {
	if ( empty( $_GET['filter_status'] ) ) {
		return $args;
	}
	$status = sanitize_key( wp_unslash( $_GET['filter_status'] ) );
	$valid  = array( 'processing', 'on-hold', 'completed', 'pending', 'failed', 'cancelled', 'refunded' );
	if ( in_array( $status, $valid, true ) ) {
		$args['status'] = array( $status );
	}
	return $args;
}
