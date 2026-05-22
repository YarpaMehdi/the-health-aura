<?php
/**
 * Review order table
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/checkout/review-order.php.
 *
 * HOWEVER, on occasion WooCommerce will need to update template files and you
 * (the theme developer) will need to copy the new files to your theme to
 * maintain compatibility. We try to do this as little as possible, but it does
 * happen. When this occurs the version of the template file will be bumped and
 * the readme will list any important changes.
 *
 * @see https://woocommerce.com/document/template-structure/
 * @package WooCommerce\Templates
 * @version 5.2.0
 */

defined( 'ABSPATH' ) || exit;

$cart              = WC()->cart;
$subtotal_value    = (float) $cart->get_subtotal();
$discount_value    = (float) $cart->get_discount_total();
$shipping_value    = (float) $cart->get_shipping_total();
$tax_value         = (float) $cart->get_total_tax();
$order_button_text = apply_filters( 'woocommerce_order_button_text', __( 'Proceed to Payment', 'reta' ) );
?>

<div class="woocommerce-checkout-review-order-table space-y-6">

	<div class="flow-root">
		<div class="-my-3 divide-y divide-[var(--color-border)]">

			<dl class="flex items-center justify-between gap-4 py-3">
				<dt class="text-base font-normal text-[var(--color-text-muted)]"><?php esc_html_e( 'Subtotal', 'reta' ); ?></dt>
				<dd class="text-base font-medium text-[var(--color-text-main)]"><?php echo wp_kses_post( wc_price( $subtotal_value ) ); ?></dd>
			</dl>

			<dl class="flex items-center justify-between gap-4 py-3">
				<dt class="text-base font-normal text-[var(--color-text-muted)]"><?php esc_html_e( 'Savings', 'reta' ); ?></dt>
				<dd class="text-base font-medium <?php echo $discount_value > 0 ? 'text-green-500' : 'text-[var(--color-text-main)]'; ?>">
					<?php
					if ( $discount_value > 0 ) {
						echo '-' . wp_kses_post( wc_price( $discount_value ) );
					} else {
						echo '0';
					}
					?>
				</dd>
			</dl>

			<?php if ( $cart->needs_shipping() ) : ?>
				<dl class="flex items-center justify-between gap-4 py-3">
					<dt class="text-base font-normal text-[var(--color-text-muted)]"><?php esc_html_e( 'Shipping', 'reta' ); ?></dt>
					<dd class="text-base font-medium text-[var(--color-text-main)]">
						<?php
						if ( $shipping_value > 0 ) {
							echo wp_kses_post( wc_price( $shipping_value ) );
						} else {
							esc_html_e( 'Free', 'reta' );
						}
						?>
					</dd>
				</dl>
			<?php endif; ?>

			<?php if ( wc_tax_enabled() && ! WC()->cart->display_prices_including_tax() ) : ?>
				<dl class="flex items-center justify-between gap-4 py-3">
					<dt class="text-base font-normal text-[var(--color-text-muted)]"><?php esc_html_e( 'Tax', 'reta' ); ?></dt>
					<dd class="text-base font-medium text-[var(--color-text-main)]"><?php echo wp_kses_post( wc_price( $tax_value ) ); ?></dd>
				</dl>
			<?php endif; ?>

			<?php
			// Custom fees (e.g. payment processing fees).
			foreach ( $cart->get_fees() as $fee ) :
				?>
				<dl class="flex items-center justify-between gap-4 py-3">
					<dt class="text-base font-normal text-[var(--color-text-muted)]"><?php echo esc_html( $fee->name ); ?></dt>
					<dd class="text-base font-medium text-[var(--color-text-main)]"><?php wc_cart_totals_fee_html( $fee ); ?></dd>
				</dl>
				<?php
			endforeach;
			?>

			<dl class="flex items-center justify-between gap-4 py-3">
				<dt class="text-base font-bold text-[var(--color-text-main)]"><?php esc_html_e( 'Total', 'reta' ); ?></dt>
				<dd class="text-base font-bold text-[var(--color-text-main)]"><?php echo wp_kses_post( $cart->get_total() ); ?></dd>
			</dl>
		</div>
	</div>

	<div class="fixed bottom-0 left-0 right-0 z-[100] border-t border-[var(--color-border)]/50 bg-[var(--color-bg-surface)]/80 p-4 backdrop-blur-md dark:bg-[var(--color-bg-body)]/80 lg:static lg:z-auto lg:border-none lg:bg-transparent lg:p-0 lg:backdrop-blur-none">
		<div class="mx-auto max-w-screen-xl lg:mx-0">
			<?php do_action( 'woocommerce_review_order_before_submit' ); ?>

			<?php
			if ( apply_filters( 'woocommerce_checkout_show_terms', true ) && function_exists( 'wc_terms_and_conditions_checkbox_enabled' ) ) {
				wc_get_template( 'checkout/terms.php' );
			}
			?>

			<button type="submit" class="reta-place-order mt-1 flex w-full h-[56px] items-center justify-center rounded-xl bg-[var(--color-primary-700)] px-8 text-sm font-bold uppercase tracking-widest text-white hover:bg-black transition-all duration-300 shadow-lg shadow-[var(--color-border)]/50 dark:shadow-none dark:bg-[var(--color-primary-600)] dark:hover:bg-[var(--color-primary-700)] disabled:opacity-60" name="woocommerce_checkout_place_order" id="place_order" value="<?php echo esc_attr( $order_button_text ); ?>" data-value="<?php echo esc_attr( $order_button_text ); ?>">
				<?php echo esc_html( $order_button_text ); ?>
			</button>

			<?php do_action( 'woocommerce_review_order_after_submit' ); ?>
		</div>
	</div>

	<?php wp_nonce_field( 'woocommerce-process_checkout', 'woocommerce-process-checkout-nonce' ); ?>

	<?php if ( ! is_user_logged_in() && WC()->checkout->is_registration_required() ) : ?>
		<div class="mt-4">
			<p class="text-sm font-normal text-[var(--color-text-muted)]">
				<?php esc_html_e( 'One or more items in your cart require an account.', 'reta' ); ?>
				<a href="<?php echo esc_url( wc_get_page_permalink( 'myaccount' ) ); ?>" class="font-medium text-[var(--color-primary-700)] underline hover:no-underline dark:text-[var(--color-primary-500)]"><?php esc_html_e( 'Sign in or create an account now.', 'reta' ); ?></a>
			</p>
		</div>
	<?php endif; ?>
</div>
