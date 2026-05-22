<?php
/**
 * My Account → View Order (Reta — modern hero + reuses order-details.php).
 *
 * The order details and customer details cards are rendered through our
 * already-styled order/order-details.php and order/order-details-customer.php
 * overrides. This template just adds the hero/status/timeline shell on top.
 *
 * @package Reta
 * @version 10.6.0
 */

defined( 'ABSPATH' ) || exit;

$status         = $order->get_status();
$is_failed      = ( 'failed' === $status );
$is_cancelled   = ( 'cancelled' === $status );
$is_refunded    = ( 'refunded' === $status );
$is_pending     = ( 'pending' === $status || 'on-hold' === $status );
$needs_payment  = $order->needs_payment();
$payment_method = $order->get_payment_method();
$retry_url      = $needs_payment ? $order->get_checkout_payment_url() : '';
?>

<div class="reta-account-page space-y-6">

	<!-- Order header card -->
	<div class="rounded-2xl border border-[var(--color-border)] bg-[var(--color-bg-surface)] p-6 shadow-sm sm:p-8">
		<div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
			<div class="min-w-0">
				<div class="flex items-center gap-3">
					<h2 class="text-lg font-semibold text-[var(--color-text-main)] sm:text-xl">
						<?php
						/* translators: %s: order number */
						printf( esc_html__( 'Order #%s', 'reta' ), esc_html( $order->get_order_number() ) );
						?>
					</h2>
					<?php echo reta_order_status_badge( $order ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				</div>
				<p class="mt-1 text-sm text-[var(--color-text-muted)]">
					<?php
					/* translators: 1: order date, 2: order email */
					printf(
						esc_html__( 'Placed on %1$s · %2$s', 'reta' ),
						'<span class="font-medium text-[var(--color-text-main)]">' . esc_html( wc_format_datetime( $order->get_date_created() ) ) . '</span>',
						'<span class="font-medium text-[var(--color-text-main)]">' . esc_html( $order->get_billing_email() ) . '</span>'
					);
					?>
				</p>
			</div>

			<div class="flex flex-wrap items-center gap-2 reta-no-print">
				<?php if ( $retry_url ) : ?>
					<a href="<?php echo esc_url( $retry_url ); ?>" class="inline-flex items-center gap-2 rounded-lg bg-[var(--color-primary-700)] px-4 py-2 text-sm font-medium text-white hover:bg-[var(--color-primary-800)] focus:outline-none focus:ring-4 focus:ring-[var(--color-primary-300)] dark:bg-[var(--color-primary-600)] dark:hover:bg-[var(--color-primary-700)]">
						<?php esc_html_e( 'Pay for order', 'reta' ); ?>
					</a>
				<?php endif; ?>
				<button type="button" onclick="window.print()" class="inline-flex items-center gap-2 rounded-lg border border-[var(--color-border)] bg-[var(--color-bg-surface)] px-4 py-2 text-sm font-medium text-[var(--color-text-main)] hover:bg-[var(--color-bg-body)]">
					<svg class="h-4 w-4" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
					<?php esc_html_e( 'Print', 'reta' ); ?>
				</button>
			</div>
		</div>
	</div>

	<?php
	// Payment-method-specific instructions (BACS, COD, etc.).
	ob_start();
	do_action( 'woocommerce_thankyou_' . $payment_method, $order->get_id() );
	$payment_instructions = trim( ob_get_clean() );
	if ( $payment_instructions ) :
		?>
		<div class="rounded-2xl border border-[var(--color-info-dark)]/20 bg-[var(--color-info-light)]/60 p-6 shadow-sm sm:p-8">
			<div class="flex items-start gap-4">
				<div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-[var(--color-info-light)]">
					<svg class="h-5 w-5 text-[var(--color-info-dark)]" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
				</div>
				<div class="min-w-0 flex-1">
					<h3 class="text-lg font-semibold text-[var(--color-text-main)]"><?php esc_html_e( 'Payment Instructions', 'reta' ); ?></h3>
					<div class="reta-payment-instructions mt-2 text-sm text-[var(--color-text-main)]"><?php echo $payment_instructions; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>
				</div>
			</div>
		</div>
	<?php endif; ?>

	<!-- Timeline (only for live, non-failed/cancelled/refunded orders) -->
	<?php if ( ! $is_failed && ! $is_cancelled && ! $is_refunded ) : ?>
		<?php echo reta_order_timeline( $order ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
	<?php endif; ?>

	<!-- Customer order notes -->
	<?php
	$notes = isset( $notes ) ? $notes : $order->get_customer_order_notes();
	if ( ! empty( $notes ) ) :
	?>
		<div class="rounded-2xl border border-[var(--color-border)] bg-[var(--color-bg-surface)] p-6 shadow-sm sm:p-8">
			<h2 class="text-lg font-semibold text-[var(--color-text-main)]"><?php esc_html_e( 'Order Updates', 'reta' ); ?></h2>
			<ol class="reta-order-notes mt-4 space-y-3">
				<?php foreach ( $notes as $note ) : ?>
					<li class="flex gap-4 rounded-xl border border-[var(--color-border)] bg-[var(--color-bg-body)]/50 p-4">
						<div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-[var(--color-primary-100)] text-[var(--color-primary-700)] dark:bg-[var(--color-primary-900)]/40 dark:text-[var(--color-primary-300)]">
							<svg class="h-4 w-4" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
						</div>
						<div class="min-w-0 flex-1">
							<div class="text-sm text-[var(--color-text-main)]"><?php echo wp_kses_post( wpautop( wptexturize( $note->comment_content ) ) ); ?></div>
							<time datetime="<?php echo esc_attr( mysql2date( 'c', $note->comment_date_gmt ) ); ?>" class="mt-1 block text-xs text-[var(--color-text-muted)]">
								<?php echo esc_html( date_i18n( get_option( 'date_format' ) . ' ' . get_option( 'time_format' ), strtotime( $note->comment_date ) ) ); ?>
							</time>
						</div>
					</li>
				<?php endforeach; ?>
			</ol>
		</div>
	<?php endif; ?>

	<!-- Order items (uses our overridden order/order-details.php) -->
	<?php
	wc_get_template(
		'order/order-details.php',
		array(
			'order_id'              => $order->get_id(),
			'show_customer_details' => false,
			'show_purchase_note'    => true,
			'show_downloads'        => $order->has_downloadable_item(),
		)
	);
	?>

	<!-- Customer details -->
	<?php
	if ( $order->get_billing_first_name() ) {
		wc_get_template(
			'order/order-details-customer.php',
			array( 'order' => $order )
		);
	}
	?>
</div>
