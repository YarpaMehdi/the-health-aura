<?php
/**
 * Order Customer Details (Reta — modern billing + shipping cards).
 *
 * Two address cards side-by-side on >= sm; stacked on mobile. Email and phone
 * are surfaced as discrete rows with icons rather than buried in the address
 * blob like WC's default template does.
 *
 * @package Reta
 * @version 8.7.0
 */

defined( 'ABSPATH' ) || exit;

$show_shipping = ! wc_ship_to_billing_address_only() && $order->needs_shipping_address();
?>

<section class="woocommerce-customer-details rounded-2xl border border-[var(--color-border)] bg-[var(--color-bg-surface)] p-6 shadow-sm sm:p-8">
	<h2 class="text-lg font-semibold text-[var(--color-text-main)] sm:text-xl"><?php esc_html_e( 'Customer Details', 'reta' ); ?></h2>

	<div class="mt-6 grid grid-cols-1 gap-6 <?php echo $show_shipping ? 'sm:grid-cols-2' : ''; ?>">

		<!-- Billing -->
		<div class="rounded-xl border border-[var(--color-border)] bg-[var(--color-bg-body)]/60 p-5">
			<div class="flex items-center gap-2">
				<svg class="h-5 w-5 text-[var(--color-primary-600)] dark:text-[var(--color-primary-400)]" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/></svg>
				<h3 class="text-sm font-semibold text-[var(--color-text-main)]"><?php esc_html_e( 'Billing Address', 'reta' ); ?></h3>
			</div>

			<address class="mt-3 not-italic text-sm leading-relaxed text-[var(--color-text-main)]">
				<?php echo wp_kses_post( $order->get_formatted_billing_address( esc_html__( 'No billing address provided.', 'reta' ) ) ); ?>
			</address>

			<?php if ( $order->get_billing_phone() ) : ?>
				<p class="mt-3 flex items-center gap-2 text-sm text-[var(--color-text-main)]">
					<svg class="h-4 w-4 shrink-0 text-[var(--color-text-muted)]" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
					<a href="tel:<?php echo esc_attr( $order->get_billing_phone() ); ?>" class="hover:text-[var(--color-primary-700)] dark:hover:text-[var(--color-primary-400)]"><?php echo esc_html( $order->get_billing_phone() ); ?></a>
				</p>
			<?php endif; ?>

			<?php if ( $order->get_billing_email() ) : ?>
				<p class="mt-2 flex items-center gap-2 text-sm text-[var(--color-text-main)]">
					<svg class="h-4 w-4 shrink-0 text-[var(--color-text-muted)]" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
					<a href="mailto:<?php echo esc_attr( $order->get_billing_email() ); ?>" class="break-all hover:text-[var(--color-primary-700)] dark:hover:text-[var(--color-primary-400)]"><?php echo esc_html( $order->get_billing_email() ); ?></a>
				</p>
			<?php endif; ?>
		</div>

		<!-- Shipping -->
		<?php if ( $show_shipping ) : ?>
			<div class="rounded-xl border border-[var(--color-border)] bg-[var(--color-bg-body)]/60 p-5">
				<div class="flex items-center gap-2">
					<svg class="h-5 w-5 text-[var(--color-primary-600)] dark:text-[var(--color-primary-400)]" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17a2 2 0 11-4 0 2 2 0 014 0zM19 17a2 2 0 11-4 0 2 2 0 014 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10a1 1 0 001 1h1m8-1a1 1 0 01-1 1H9m4-1V8a1 1 0 011-1h2.586a1 1 0 01.707.293l3.414 3.414a1 1 0 01.293.707V16a1 1 0 01-1 1h-1m-6-1a1 1 0 001 1h1"/></svg>
					<h3 class="text-sm font-semibold text-[var(--color-text-main)]"><?php esc_html_e( 'Shipping Address', 'reta' ); ?></h3>
				</div>

				<address class="mt-3 not-italic text-sm leading-relaxed text-[var(--color-text-main)]">
					<?php echo wp_kses_post( $order->get_formatted_shipping_address( esc_html__( 'No shipping address provided.', 'reta' ) ) ); ?>
				</address>

				<?php if ( $order->get_shipping_phone() ) : ?>
					<p class="mt-3 flex items-center gap-2 text-sm text-[var(--color-text-main)]">
						<svg class="h-4 w-4 shrink-0 text-[var(--color-text-muted)]" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
						<a href="tel:<?php echo esc_attr( $order->get_shipping_phone() ); ?>" class="hover:text-[var(--color-primary-700)] dark:hover:text-[var(--color-primary-400)]"><?php echo esc_html( $order->get_shipping_phone() ); ?></a>
					</p>
				<?php endif; ?>
			</div>
		<?php endif; ?>
	</div>

	<?php do_action( 'woocommerce_order_details_after_customer_details', $order ); ?>
</section>
