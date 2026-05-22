<?php
/**
 * Pay for order form
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/checkout/form-pay.php.
 *
 * HOWEVER, on occasion WooCommerce will need to update template files and you
 * (the theme developer) will need to copy the new files to your theme to
 * maintain compatibility. We try to do this as little as possible, but it does
 * happen. When this occurs the version of the template file will be bumped and
 * the readme will list any important changes.
 *
 * @see https://woocommerce.com/document/template-structure/
 * @package WooCommerce\Templates
 * @version 8.2.0
 */

defined( 'ABSPATH' ) || exit;

$totals = $order->get_order_item_totals();
?>

<section class="bg-[var(--color-bg-body)] py-12 antialiased dark:bg-[var(--color-bg-body)] md:py-20">
	<div class="mx-auto max-w-4xl px-4 2xl:px-0">
		
		<!-- Header -->
		<header class="mb-10 text-center">
			<h1 class="text-3xl font-bold text-[var(--color-text-main)] sm:text-4xl"><?php esc_html_e( 'Complete Your Payment', 'reta' ); ?></h1>
			<p class="mt-4 text-base text-[var(--color-text-muted)]">
				<?php printf( esc_html__( 'Please review your order #%s and select a payment method below.', 'reta' ), '<span class="font-bold text-[var(--color-text-main)]">' . esc_html( $order->get_order_number() ) . '</span>' ); ?>
			</p>
		</header>

		<form id="order_review" method="post" class="space-y-8">
			
			<!-- Order Summary Card -->
			<div class="overflow-hidden rounded-2xl border border-[var(--color-border)] bg-[var(--color-bg-surface)] shadow-sm dark:border-[var(--color-border)] dark:bg-[var(--color-bg-surface)]">
				<div class="border-b border-[var(--color-border)] bg-[var(--color-bg-body)]/50 px-6 py-4 dark:border-[var(--color-border)] dark:bg-[var(--color-bg-body)]/50">
					<h2 class="text-lg font-bold text-[var(--color-text-main)]"><?php esc_html_e( 'Order Summary', 'reta' ); ?></h2>
				</div>
				
				<div class="divide-y divide-[var(--color-border)]">
					<?php foreach ( $order->get_items() as $item_id => $item ) : ?>
						<div class="flex items-center justify-between px-6 py-5">
							<div class="flex items-center gap-4">
								<div class="flex h-10 w-10 items-center justify-center rounded-lg bg-[var(--color-primary-50)] text-[var(--color-primary-700)] dark:bg-[var(--color-primary-900)]/30 dark:text-[var(--color-primary-400)]">
									<span class="text-sm font-bold"><?php echo esc_html( $item->get_quantity() ); ?>x</span>
								</div>
								<div>
									<h3 class="text-sm font-semibold text-[var(--color-text-main)]"><?php echo esc_html( $item->get_name() ); ?></h3>
									<?php
									$product = $item->get_product();
									if ( $product ) : 
										wc_display_item_meta( $item );
									endif; 
									?>
								</div>
							</div>
							<div class="text-sm font-bold text-[var(--color-text-main)]">
								<?php echo wp_kses_post( $order->get_formatted_line_subtotal( $item ) ); ?>
							</div>
						</div>
					<?php endforeach; ?>
				</div>

				<!-- Totals Footer -->
				<div class="bg-[var(--color-bg-body)]/30 px-6 py-6 dark:bg-[var(--color-bg-body)]/30">
					<div class="space-y-3">
						<?php foreach ( $totals as $total ) : ?>
							<div class="flex items-center justify-between">
								<span class="text-sm <?php echo strpos( $total['label'], 'Total' ) !== false ? 'text-lg font-bold text-[var(--color-text-main)]' : 'text-[var(--color-text-muted)]'; ?>">
									<?php echo wp_kses_post( $total['label'] ); ?>
								</span>
								<span class="text-sm <?php echo strpos( $total['label'], 'Total' ) !== false ? 'text-lg font-bold text-[var(--color-text-main)]' : 'font-semibold text-[var(--color-text-main)]'; ?>">
									<?php echo wp_kses_post( $total['value'] ); ?>
								</span>
							</div>
						<?php endforeach; ?>
					</div>
				</div>
			</div>

			<!-- Payment Card -->
			<div class="rounded-2xl border border-[var(--color-border)] bg-[var(--color-bg-surface)] p-6 shadow-sm dark:border-[var(--color-border)] dark:bg-[var(--color-bg-surface)] sm:p-10">
				<div class="mb-8 flex items-center gap-4">
					<div class="flex h-12 w-12 items-center justify-center rounded-xl bg-[var(--color-success-light)] text-[var(--color-success)] dark:bg-[var(--color-success-dark)]/30 dark:text-[var(--color-success-light)]">
						<svg class="h-6 w-6" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/></svg>
					</div>
					<div>
						<h2 class="text-xl font-bold text-[var(--color-text-main)]"><?php esc_html_e( 'Payment Method', 'reta' ); ?></h2>
						<p class="text-sm text-[var(--color-text-muted)]"><?php esc_html_e( 'Securely complete your transaction.', 'reta' ); ?></p>
					</div>
				</div>

				<div id="payment" class="woocommerce-checkout-payment">
					<?php if ( $order->needs_payment() ) : ?>
						<ul class="wc_payment_methods payment_methods methods space-y-4">
							<?php
							if ( ! empty( $available_gateways ) ) {
								foreach ( $available_gateways as $gateway ) {
									wc_get_template( 'checkout/payment-method.php', array( 'gateway' => $gateway ) );
								}
							} else {
								echo '<li class="woocommerce-notice woocommerce-notice--info woocommerce-info">' . apply_filters( 'woocommerce_no_available_payment_methods_message', esc_html__( 'Sorry, it seems that there are no available payment methods for your location. Please contact us if you require assistance or wish to make alternate arrangements.', 'reta' ) ) . '</li>'; // @codingStandardsIgnoreLine
							}
							?>
						</ul>
					<?php endif; ?>

					<div class="mt-10 border-t border-[var(--color-border)] pt-8 dark:border-[var(--color-border)]">
						<input type="hidden" name="woocommerce_pay" value="1" />

						<?php wp_nonce_field( 'woocommerce-pay', 'woocommerce-pay-nonce' ); ?>

						<?php
						$pay_button_text = apply_filters( 'woocommerce_pay_order_button_text', esc_html__( 'Pay for Order', 'reta' ) );
						?>

						<button type="submit" class="button alt flex w-full h-[56px] items-center justify-center rounded-xl bg-[var(--color-text-main)] px-8 text-base font-bold uppercase tracking-widest text-white hover:bg-black transition-all duration-300 shadow-lg shadow-[var(--color-border)]/50 dark:shadow-none dark:bg-[var(--color-primary-600)] dark:hover:bg-[var(--color-primary-700)]" id="place_order" value="<?php echo esc_attr( $pay_button_text ); ?>" data-value="<?php echo esc_attr( $pay_button_text ); ?>">
							<?php echo esc_html( $pay_button_text ); ?>
						</button>
					</div>
				</div>
			</div>

		</form>
	</div>
</section>
