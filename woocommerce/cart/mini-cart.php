<?php
/**
 * Mini-cart (Custom Reta Override)
 *
 * @see     https://woocommerce.com/document/template-structure/
 * @package WooCommerce\Templates
 * @version 10.0.0
 */

defined( 'ABSPATH' ) || exit;

do_action( 'woocommerce_before_mini_cart' ); ?>

<?php if ( WC()->cart && ! WC()->cart->is_empty() ) : ?>

	<div class="woocommerce-mini-cart cart_list product_list_widget <?php echo esc_attr( $args['list_class'] ); ?> space-y-0">
		<?php
		do_action( 'woocommerce_before_mini_cart_contents' );

		foreach ( WC()->cart->get_cart() as $cart_item_key => $cart_item ) {
			$_product   = apply_filters( 'woocommerce_cart_item_product', $cart_item['data'], $cart_item, $cart_item_key );
			$product_id = apply_filters( 'woocommerce_cart_item_product_id', $cart_item['product_id'], $cart_item, $cart_item_key );

			if ( $_product && $_product->exists() && $cart_item['quantity'] > 0 && apply_filters( 'woocommerce_widget_cart_item_visible', true, $cart_item, $cart_item_key ) ) {
				$product_name      = apply_filters( 'woocommerce_cart_item_name', $_product->get_name(), $cart_item, $cart_item_key );
				$thumbnail         = apply_filters( 'woocommerce_cart_item_thumbnail', $_product->get_image(), $cart_item, $cart_item_key );
				$product_price     = apply_filters( 'woocommerce_cart_item_price', WC()->cart->get_product_price( $_product ), $cart_item, $cart_item_key );
				$product_permalink = apply_filters( 'woocommerce_cart_item_permalink', $_product->is_visible() ? $_product->get_permalink( $cart_item ) : '', $cart_item, $cart_item_key );
				?>
				<div class="woocommerce-mini-cart-item <?php echo esc_attr( apply_filters( 'woocommerce_mini_cart_item_class', 'mini_cart_item', $cart_item, $cart_item_key ) ); ?> flex items-center gap-4 py-4 border-b border-border last:border-0">
					<!-- Thumbnail -->
					<div class="flex-shrink-0 w-16 h-16 rounded-lg overflow-hidden bg-body">
						<?php if ( ! empty( $product_permalink ) ) : ?>
							<a href="<?php echo esc_url( $product_permalink ); ?>" class="block w-full h-full">
								<?php echo preg_replace( '/class="/', 'class="w-full h-full object-cover ', $thumbnail, 1 ); ?>
							</a>
						<?php else : ?>
							<?php echo preg_replace( '/class="/', 'class="w-full h-full object-cover ', $thumbnail, 1 ); ?>
						<?php endif; ?>
					</div>

					<!-- Product Info -->
					<div class="flex-grow min-w-0">
						<?php if ( ! empty( $product_permalink ) ) : ?>
							<a href="<?php echo esc_url( $product_permalink ); ?>" class="block text-sm font-semibold text-main hover:text-primary-600 truncate transition-colors">
								<?php echo wp_kses_post( $product_name ); ?>
							</a>
						<?php else : ?>
							<span class="block text-sm font-semibold text-main truncate">
								<?php echo wp_kses_post( $product_name ); ?>
							</span>
						<?php endif; ?>
						<?php echo wc_get_formatted_cart_item_data( $cart_item ); ?>
						<div class="mt-1 text-sm text-muted">
							<?php echo $cart_item['quantity']; ?> &times; <?php echo $product_price; ?>
						</div>
					</div>

					<!-- Remove Button -->
					<div class="flex-shrink-0">
						<?php
						echo apply_filters(
							'woocommerce_cart_item_remove_link',
							sprintf(
								'<a role="button" href="%s" class="remove remove_from_cart_button flex items-center justify-center w-8 h-8 rounded-full text-muted hover:text-red-500 hover:bg-red-50 transition-colors" aria-label="%s" data-product_id="%s" data-cart_item_key="%s" data-product_sku="%s" data-success_message="%s"><svg class="w-4 h-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" /></svg></a>',
								esc_url( wc_get_cart_remove_url( $cart_item_key ) ),
								esc_attr( sprintf( __( 'Remove %s from cart', 'woocommerce' ), wp_strip_all_tags( $product_name ) ) ),
								esc_attr( $product_id ),
								esc_attr( $cart_item_key ),
								esc_attr( $_product->get_sku() ),
								esc_attr( sprintf( __( '&ldquo;%s&rdquo; has been removed from your cart', 'woocommerce' ), wp_strip_all_tags( $product_name ) ) )
							),
							$cart_item_key
						);
						?>
					</div>
				</div>
				<?php
			}
		}

		do_action( 'woocommerce_mini_cart_contents' );
		?>
	</div>

	<!-- Subtotal -->
	<div class="woocommerce-mini-cart__total total flex items-center justify-between border-t border-border pt-4 mt-4 px-0">
		<span class="text-base font-semibold text-main">Subtotal:</span>
		<span class="text-base font-bold text-main">
			<?php echo WC()->cart->get_cart_subtotal(); ?>
		</span>
	</div>

	<?php do_action( 'woocommerce_widget_shopping_cart_before_buttons' ); ?>

	<!-- Action Buttons -->
	<div class="woocommerce-mini-cart__buttons buttons mt-4 flex flex-col gap-2">
		<a href="<?php echo esc_url( wc_get_cart_url() ); ?>" class="block w-full text-center py-3 px-4 rounded-lg border border-border text-sm font-semibold text-muted hover:bg-muted/5 transition-colors">
			View cart
		</a>
		<a href="<?php echo esc_url( wc_get_checkout_url() ); ?>" class="block w-full text-center py-3 px-4 rounded-lg bg-primary-600 text-sm font-semibold text-white hover:bg-primary-700 shadow-sm transition-colors">
			Checkout
		</a>
	</div>

	<?php do_action( 'woocommerce_widget_shopping_cart_after_buttons' ); ?>

<?php else : ?>

	<div class="flex flex-col items-center justify-center py-12 text-center">
		<svg class="w-16 h-16 text-muted/40 mb-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1" stroke="currentColor">
			<path stroke-linecap="round" stroke-linejoin="round" d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 0 0-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 0 0-16.536-1.84M7.5 14.25 5.106 5.272M6 20.25a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Zm12.75 0a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Z" />
		</svg>
		<p class="text-muted font-medium"><?php esc_html_e( 'Your cart is empty.', 'woocommerce' ); ?></p>
		<a href="<?php echo esc_url( wc_get_page_permalink( 'shop' ) ); ?>" class="mt-4 inline-flex items-center text-sm font-semibold text-primary-600 hover:text-primary-700 transition-colors">
			Continue Shopping
			<svg class="ml-1 w-4 h-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" /></svg>
		</a>
	</div>

<?php endif; ?>

<?php do_action( 'woocommerce_after_mini_cart' ); ?>
