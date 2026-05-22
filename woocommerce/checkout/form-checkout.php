<?php
/**
 * Checkout Form
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/checkout/form-checkout.php.
 *
 * HOWEVER, on occasion WooCommerce will need to update template files and you
 * (the theme developer) will need to copy the new files to your theme to
 * maintain compatibility. We try to do this as little as possible, but it does
 * happen. When this occurs the version of the template file will be bumped and
 * the readme will list any important changes.
 *
 * @see https://woocommerce.com/document/template-structure/
 * @package WooCommerce\Templates
 * @version 9.4.0
 */

defined( 'ABSPATH' ) || exit;

do_action( 'woocommerce_before_checkout_form', $checkout );

if ( ! $checkout->is_registration_enabled() && $checkout->is_registration_required() && ! is_user_logged_in() ) {
	echo esc_html( apply_filters( 'woocommerce_checkout_must_be_logged_in_message', __( 'You must be logged in to checkout.', 'woocommerce' ) ) );
	return;
}

$cart_url     = wc_get_cart_url();
$checkout_url = wc_get_checkout_url();
?>

<section class="bg-[var(--color-bg-body)] py-8 antialiased md:py-16">
	<form name="checkout" method="post" class="checkout woocommerce-checkout mx-auto max-w-screen-xl px-4 2xl:px-0" action="<?php echo esc_url( $checkout_url ); ?>" enctype="multipart/form-data">

		<!-- Stepper -->
		<ol class="items-center flex w-full max-w-2xl text-center text-sm font-medium text-[var(--color-text-muted)] sm:text-base">
			<li class="after:border-1 flex items-center text-[var(--color-primary-700)] after:mx-6 after:hidden after:h-1 after:w-full after:border-b after:border-[var(--color-border)] sm:after:inline-block sm:after:content-[''] md:w-full xl:after:mx-10">
				<a href="<?php echo esc_url( $cart_url ); ?>" class="flex items-center after:mx-2 after:text-[var(--color-text-muted)]/40 after:content-['/'] sm:after:hidden">
					<svg class="me-2 h-4 w-4 sm:h-5 sm:w-5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24"><path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.5 11.5 11 14l4-4m6 2a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" /></svg>
					<?php esc_html_e( 'Cart', 'reta' ); ?>
				</a>
			</li>
			<li class="after:border-1 flex items-center text-[var(--color-primary-700)] after:mx-6 after:hidden after:h-1 after:w-full after:border-b after:border-[var(--color-border)] sm:after:inline-block sm:after:content-[''] md:w-full xl:after:mx-10">
				<span class="flex items-center after:mx-2 after:text-[var(--color-text-muted)]/40 after:content-['/'] sm:after:hidden">
					<svg class="me-2 h-4 w-4 sm:h-5 sm:w-5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24"><path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.5 11.5 11 14l4-4m6 2a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" /></svg>
					<?php esc_html_e( 'Checkout', 'reta' ); ?>
				</span>
			</li>
			<li class="flex shrink-0 items-center">
				<svg class="me-2 h-4 w-4 sm:h-5 sm:w-5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24"><path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.5 11.5 11 14l4-4m6 2a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" /></svg>
				<?php esc_html_e( 'Order summary', 'reta' ); ?>
			</li>
		</ol>

		<div class="mt-6 sm:mt-8 flex flex-col-reverse lg:flex-row lg:items-start lg:gap-12 xl:gap-16">

			<!-- LEFT COLUMN -->
			<div class="min-w-0 flex-1 space-y-8" id="customer_details">

				<?php if ( $checkout->get_checkout_fields() ) : ?>

					<?php do_action( 'woocommerce_checkout_before_customer_details' ); ?>

					<!-- 1. Delivery Details (billing fields) -->
					<div class="reta-checkout-billing space-y-4">
						<?php do_action( 'woocommerce_checkout_billing' ); ?>
					</div>

					<!-- Shipping (different address) — only renders if user enables it -->
					<div class="reta-checkout-shipping space-y-4">
						<?php do_action( 'woocommerce_checkout_shipping' ); ?>
					</div>

					<?php do_action( 'woocommerce_checkout_after_customer_details' ); ?>

				<?php endif; ?>

				<!-- 2. Payment (auto-updated via .woocommerce-checkout-payment fragment) -->
				<?php
				if ( WC()->cart->needs_payment() ) {
					wc_get_template( 'checkout/payment.php' );
				}
				?>

				<!-- 3. Delivery Methods (auto-updated via .reta-delivery-methods fragment) -->
				<?php if ( WC()->cart->needs_shipping() && WC()->cart->show_shipping() ) : ?>
					<div class="space-y-4">
						<h3 class="text-xl font-semibold text-[var(--color-text-main)]"><?php esc_html_e( 'Delivery Methods', 'reta' ); ?></h3>
						<div class="reta-delivery-methods">
							<?php reta_render_delivery_methods(); ?>
						</div>
					</div>
				<?php endif; ?>

				<!-- 4. Voucher / coupon (auto-updated via .reta-coupon-section fragment) -->
				<?php reta_render_coupon_section( 'checkout' ); ?>
			</div>

			<!-- RIGHT COLUMN — order summary + place order -->
			<div class="mt-6 w-full sm:mt-8 lg:mt-0 lg:max-w-xs xl:max-w-md lg:sticky lg:top-24 lg:z-10">
				<div id="order_review" class="woocommerce-checkout-review-order">
					<?php do_action( 'woocommerce_checkout_order_review' ); ?>
				</div>
			</div>

		</div>
	</form>
</section>

<?php do_action( 'woocommerce_after_checkout_form', $checkout ); ?>
