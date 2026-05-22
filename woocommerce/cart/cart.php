<?php
/**
 * Cart Page
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/cart/cart.php.
 *
 * HOWEVER, on occasion WooCommerce will need to update template files and you
 * (the theme developer) will need to copy the new files to your theme to
 * maintain compatibility. We try to do this as little as possible, but it does
 * happen. When this occurs the version of the template file will be bumped and
 * the readme will list any important changes.
 *
 * @see     https://woocommerce.com/document/template-structure/
 * @package WooCommerce\Templates
 * @version 10.1.0
 */

defined( 'ABSPATH' ) || exit;

do_action( 'woocommerce_before_cart' );

$cart           = WC()->cart;
$subtotal_value = (float) $cart->get_subtotal();
$discount_value = (float) $cart->get_discount_total();
$shipping_value = (float) $cart->get_shipping_total();
$tax_value      = (float) $cart->get_total_tax();
?>

<div id="reta-cart-page-wrapper">
<section class="bg-[var(--color-bg-body)] py-8 antialiased md:py-16">
	<div class="mx-auto max-w-screen-xl px-4 2xl:px-0">

		<h2 class="text-xl font-semibold text-[var(--color-text-main)] sm:text-2xl"><?php esc_html_e( 'Shopping Cart', 'reta' ); ?></h2>

		<form class="woocommerce-cart-form mt-6 sm:mt-8 md:gap-6 lg:flex lg:items-start xl:gap-8" action="<?php echo esc_url( wc_get_cart_url() ); ?>" method="post">

			<!-- Items -->
			<div class="mx-auto w-full flex-none lg:max-w-2xl xl:max-w-4xl">
				<div class="space-y-6 woocommerce-cart-form__contents">

					<?php do_action( 'woocommerce_before_cart_contents' ); ?>

					<?php
					foreach ( $cart->get_cart() as $cart_item_key => $cart_item ) :
						$_product   = apply_filters( 'woocommerce_cart_item_product', $cart_item['data'], $cart_item, $cart_item_key );
						$product_id = apply_filters( 'woocommerce_cart_item_product_id', $cart_item['product_id'], $cart_item, $cart_item_key );

						if ( ! $_product || ! $_product->exists() || $cart_item['quantity'] <= 0 || ! apply_filters( 'woocommerce_cart_item_visible', true, $cart_item, $cart_item_key ) ) {
							continue;
						}

						$product_permalink = apply_filters( 'woocommerce_cart_item_permalink', $_product->is_visible() ? $_product->get_permalink( $cart_item ) : '', $cart_item, $cart_item_key );
						$thumbnail         = apply_filters( 'woocommerce_cart_item_thumbnail', $_product->get_image( 'thumbnail', array( 'class' => 'h-20 w-20 object-contain' ) ), $cart_item, $cart_item_key );
						$line_subtotal     = apply_filters( 'woocommerce_cart_item_subtotal', $cart->get_product_subtotal( $_product, $cart_item['quantity'] ), $cart_item, $cart_item_key );
						$remove_url        = wc_get_cart_remove_url( $cart_item_key );
						$qty_input_id      = 'reta-qty-' . sanitize_html_class( $cart_item_key );

						$is_individual = $_product->is_sold_individually();
						$min_qty       = $is_individual ? 1 : 0;
						$max_qty       = $_product->get_max_purchase_quantity();
						?>
						<div class="rounded-lg border border-[var(--color-border)] bg-[var(--color-bg-surface)] p-4 shadow-sm md:p-6 <?php echo esc_attr( apply_filters( 'woocommerce_cart_item_class', 'cart_item', $cart_item, $cart_item_key ) ); ?>">
							<div class="space-y-4 md:flex md:items-center md:justify-between md:gap-6 md:space-y-0">

								<!-- Thumbnail -->
								<a href="<?php echo esc_url( $product_permalink ); ?>" class="shrink-0 md:order-1">
									<?php echo $thumbnail; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
								</a>

								<label for="<?php echo esc_attr( $qty_input_id ); ?>" class="sr-only"><?php esc_html_e( 'Choose quantity:', 'reta' ); ?></label>

								<!-- Qty + line price -->
								<div class="flex items-center justify-between md:order-3 md:justify-end">
									<div class="flex items-center reta-cart-qty">
										<button type="button" class="reta-qty-decrement inline-flex h-5 w-5 shrink-0 items-center justify-center rounded-md border border-[var(--color-border)] bg-[var(--color-bg-body)] hover:bg-[var(--color-text-muted)]/10 focus:outline-none focus:ring-2 focus:ring-[var(--color-primary-100)]" aria-label="<?php esc_attr_e( 'Decrease quantity', 'reta' ); ?>">
											<svg class="h-2.5 w-2.5 text-[var(--color-text-main)]" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 18 2"><path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M1 1h16" /></svg>
										</button>
										<input type="number" id="<?php echo esc_attr( $qty_input_id ); ?>" name="cart[<?php echo esc_attr( $cart_item_key ); ?>][qty]" value="<?php echo esc_attr( $cart_item['quantity'] ); ?>" class="qty input-text w-12 shrink-0 border-0 bg-transparent text-center text-sm font-medium text-[var(--color-text-main)] focus:outline-none focus:ring-0" min="<?php echo esc_attr( $min_qty ); ?>"<?php echo $max_qty > 0 ? ' max="' . esc_attr( $max_qty ) . '"' : ''; ?> step="1" inputmode="numeric" required>
										<button type="button" class="reta-qty-increment inline-flex h-5 w-5 shrink-0 items-center justify-center rounded-md border border-[var(--color-border)] bg-[var(--color-bg-body)] hover:bg-[var(--color-text-muted)]/10 focus:outline-none focus:ring-2 focus:ring-[var(--color-primary-100)]" aria-label="<?php esc_attr_e( 'Increase quantity', 'reta' ); ?>">
											<svg class="h-2.5 w-2.5 text-[var(--color-text-main)]" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 18 18"><path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 1v16M1 9h16" /></svg>
										</button>
									</div>
									<div class="text-end md:order-4 md:w-32">
										<p class="text-base font-bold text-[var(--color-text-main)]"><?php echo $line_subtotal; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></p>
									</div>
								</div>

								<!-- Title + actions -->
								<div class="w-full min-w-0 flex-1 space-y-4 md:order-2 md:max-w-md">
									<a href="<?php echo esc_url( $product_permalink ); ?>" class="text-base font-medium text-[var(--color-text-main)] hover:underline">
										<?php echo wp_kses_post( apply_filters( 'woocommerce_cart_item_name', $_product->get_name(), $cart_item, $cart_item_key ) ); ?>
									</a>
									<?php
									// Variation/attribute meta
									$item_data_html = wc_get_formatted_cart_item_data( $cart_item );
									if ( $item_data_html ) {
										echo '<div class="text-sm text-[var(--color-text-muted)]">' . $item_data_html . '</div>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
									}
									?>

									<div class="flex items-center gap-4">
										<button type="button" class="add-to-wishlist inline-flex items-center text-sm font-medium text-[var(--color-text-muted)] hover:text-[var(--color-text-main)] hover:underline" data-product-id="<?php echo esc_attr( $product_id ); ?>">
											<svg class="me-1.5 h-5 w-5 heart-icon" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24"><path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12.01 6.001C6.5 1 1 8 5.782 13.001L12.011 20l6.23-7C23 8 17.5 1 12.01 6.002Z" /></svg>
											<?php esc_html_e( 'Add to Favorites', 'reta' ); ?>
										</button>

										<a href="<?php echo esc_url( $remove_url ); ?>" class="reta-remove-item text-xs font-medium text-red-600 dark:text-red-500" data-product_id="<?php echo esc_attr( $product_id ); ?>" data-product_sku="<?php echo esc_attr( $_product->get_sku() ); ?>" aria-label="<?php echo esc_attr( sprintf( __( 'Remove %s from cart', 'reta' ), wp_strip_all_tags( $_product->get_name() ) ) ); ?>">
											<?php esc_html_e( 'Remove', 'reta' ); ?>
										</a>
									</div>
								</div>
							</div>
						</div>
						<?php
					endforeach;

					do_action( 'woocommerce_cart_contents' );
					do_action( 'woocommerce_after_cart_contents' );
					?>
				</div>
			</div>

			<!-- Order summary + voucher -->
			<div class="mx-auto mt-6 max-w-4xl flex-1 space-y-6 lg:mt-0 lg:w-full">
				<?php reta_render_cart_summary(); ?>
				<?php reta_render_coupon_section( 'cart' ); ?>
			</div>

			<!-- Hidden update_cart trigger so qty change auto-submits via main.js initCart() -->
			<button type="submit" name="update_cart" value="1" class="sr-only" tabindex="-1" aria-hidden="true"><?php esc_html_e( 'Update cart', 'reta' ); ?></button>
			<?php wp_nonce_field( 'woocommerce-cart', 'woocommerce-cart-nonce' ); ?>

		</form>

	</div>
</section>
</div>

<?php do_action( 'woocommerce_after_cart' ); ?>
