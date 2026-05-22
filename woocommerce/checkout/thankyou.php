<?php
/**
 * Thankyou page
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/checkout/thankyou.php.
 *
 * HOWEVER, on occasion WooCommerce will need to update template files and you
 * (the theme developer) will need to copy the new files to your theme to
 * maintain compatibility. We try to do this as little as possible, but it does
 * happen. When this occurs the version of the template file will be bumped and
 * the readme will list any important changes.
 *
 * @see https://woocommerce.com/document/template-structure/
 * @package WooCommerce\Templates
 * @version 8.1.0
 */

defined( 'ABSPATH' ) || exit;

/* ----------------------------------------------------------------------
 * Fallback: no order in scope (invalid key, expired link, etc.).
 * ---------------------------------------------------------------------- */
if ( ! $order ) :
	?>
	<section class="bg-[var(--color-bg-body)] py-12 antialiased md:py-20">
		<div class="mx-auto max-w-2xl px-4 text-center">
			<div class="mx-auto mb-6 flex h-16 w-16 items-center justify-center rounded-full bg-[var(--color-primary-50)] ring-8 ring-[var(--color-primary-50)]/50 dark:bg-[var(--color-primary-900)] dark:ring-[var(--color-primary-900)]/40">
				<svg class="h-8 w-8 text-[var(--color-primary-600)] dark:text-[var(--color-primary-300)]" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
			</div>
			<h1 class="text-2xl font-bold text-[var(--color-text-main)] sm:text-3xl"><?php echo esc_html( apply_filters( 'woocommerce_thankyou_order_received_text', __( 'Thank you. Your order has been received.', 'reta' ), null ) ); ?></h1>
			<p class="mt-3 text-base text-[var(--color-text-muted)]"><?php esc_html_e( 'We appreciate your business and will be in touch shortly.', 'reta' ); ?></p>
			<a href="<?php echo esc_url( wc_get_page_permalink( 'shop' ) ); ?>" class="mt-8 inline-flex items-center justify-center rounded-lg bg-[var(--color-primary-700)] px-5 py-2.5 text-sm font-medium text-white hover:bg-[var(--color-primary-800)] focus:outline-none focus:ring-4 focus:ring-[var(--color-primary-300)] dark:bg-[var(--color-primary-600)] dark:hover:bg-[var(--color-primary-700)] dark:focus:ring-[var(--color-primary-800)]">
				<?php esc_html_e( 'Continue Shopping', 'reta' ); ?>
			</a>
		</div>
	</section>
	<?php
	return;
endif;

/* ----------------------------------------------------------------------
 * Derive view state from the order.
 * ---------------------------------------------------------------------- */
$status         = $order->get_status();
$needs_payment  = $order->needs_payment();
$payment_method = $order->get_payment_method();
$is_failed      = ( 'failed' === $status );
$is_cancelled   = ( 'cancelled' === $status );
$is_refunded    = ( 'refunded' === $status );
$is_pending     = ( 'pending' === $status || 'on-hold' === $status );
$is_success     = ( ! $is_failed && ! $is_cancelled && ! $is_refunded && ! $is_pending && ! $needs_payment );

if ( $is_failed || ( $needs_payment && ! $is_pending ) ) {
	$variant   = 'error';
	$title     = __( 'Payment Failed', 'reta' );
	$subtitle  = __( "We couldn't process your payment. Don't worry — no charge has been made and you can retry below.", 'reta' );
} elseif ( $is_cancelled ) {
	$variant  = 'warning';
	$title    = __( 'Order Cancelled', 'reta' );
	$subtitle = __( 'This order has been cancelled. If this was a mistake, please contact us or place a new order.', 'reta' );
} elseif ( $is_refunded ) {
	$variant  = 'info';
	$title    = __( 'Order Refunded', 'reta' );
	$subtitle = __( 'A refund has been issued for this order. It may take a few business days to appear on your statement.', 'reta' );
} elseif ( $is_pending || $needs_payment ) {
	$variant  = 'pending';
	$title    = __( 'Payment Pending', 'reta' );
	$subtitle = __( "Your order is waiting for payment confirmation. We'll process it as soon as the payment is received.", 'reta' );
} else {
	$variant  = 'success';
	$title    = __( 'Thank you for your order!', 'reta' );
	/* translators: %s: customer first name. */
	$greeting = $order->get_billing_first_name() ? sprintf( __( 'Hi %s, ', 'reta' ), esc_html( $order->get_billing_first_name() ) ) : '';
	$subtitle = $greeting . sprintf(
		/* translators: %s: customer email. */
		__( "we've received your order and a confirmation has been sent to %s.", 'reta' ),
		'<strong>' . esc_html( $order->get_billing_email() ) . '</strong>'
	);
}

$variant_styles = array(
	'success' => array(
		'bg'   => 'bg-[var(--color-success-light)] dark:bg-[var(--color-success-dark)]/20',
		'ring' => 'ring-[var(--color-success-light)]/60 dark:ring-[var(--color-success-dark)]/40',
		'icon' => 'text-[var(--color-success)] dark:text-[var(--color-success)]/80',
		'svg'  => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>',
	),
	'error'   => array(
		'bg'   => 'bg-[var(--color-error-light)] dark:bg-[var(--color-error-dark)]/20',
		'ring' => 'ring-[var(--color-error-light)]/60 dark:ring-[var(--color-error-dark)]/40',
		'icon' => 'text-[var(--color-error)] dark:text-[var(--color-error)]/80',
		'svg'  => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>',
	),
	'warning' => array(
		'bg'   => 'bg-[var(--color-warning-light)] dark:bg-[var(--color-warning-dark)]/20',
		'ring' => 'ring-[var(--color-warning-light)]/60 dark:ring-[var(--color-warning-dark)]/40',
		'icon' => 'text-[var(--color-warning)] dark:text-[var(--color-warning)]/80',
		'svg'  => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>',
	),
	'pending' => array(
		'bg'   => 'bg-[var(--color-warning-light)] dark:bg-[var(--color-warning-dark)]/20',
		'ring' => 'ring-[var(--color-warning-light)]/60 dark:ring-[var(--color-warning-dark)]/40',
		'icon' => 'text-[var(--color-warning)] dark:text-[var(--color-warning)]/80',
		'svg'  => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>',
	),
	'info'    => array(
		'bg'   => 'bg-[var(--color-info-light)] dark:bg-[var(--color-info-dark)]/20',
		'ring' => 'ring-[var(--color-info-light)]/60 dark:ring-[var(--color-info-dark)]/40',
		'icon' => 'text-[var(--color-info)] dark:text-[var(--color-info)]/80',
		'svg'  => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>',
	),
);
$v = $variant_styles[ $variant ];

$account_url        = wc_get_page_permalink( 'myaccount' );
$shop_url           = wc_get_page_permalink( 'shop' );
$retry_payment_url  = $needs_payment ? $order->get_checkout_payment_url() : '';
?>

<section class="bg-[var(--color-bg-body)] py-8 antialiased md:py-16 reta-thankyou">
	<div class="mx-auto max-w-screen-xl space-y-6 px-4 2xl:px-0">

		<!-- HERO ------------------------------------------------------------ -->
		<div class="rounded-2xl border border-[var(--color-border)] bg-[var(--color-bg-surface)] p-6 shadow-sm sm:p-10">
			<div class="text-center">
				<div class="mx-auto mb-6 flex h-16 w-16 items-center justify-center rounded-full ring-8 <?php echo esc_attr( $v['bg'] . ' ' . $v['ring'] ); ?>">
					<svg class="h-8 w-8 <?php echo esc_attr( $v['icon'] ); ?>" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><?php echo $v['svg']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></svg>
				</div>

				<h1 class="text-2xl font-bold text-[var(--color-text-main)] sm:text-3xl"><?php echo esc_html( $title ); ?></h1>
				<p class="mx-auto mt-3 max-w-xl text-base text-[var(--color-text-muted)]"><?php echo wp_kses_post( $subtitle ); ?></p>

				<div class="mt-4">
					<?php echo reta_order_status_badge( $order, 'lg' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				</div>

				<!-- CTAs -->
				<div class="mt-8 flex flex-col items-center justify-center gap-3 sm:flex-row sm:gap-4 reta-no-print">
					<?php if ( $retry_payment_url ) : ?>
						<a href="<?php echo esc_url( $retry_payment_url ); ?>" class="inline-flex items-center justify-center gap-2 rounded-lg bg-[var(--color-primary-700)] px-5 py-2.5 text-sm font-medium text-white hover:bg-[var(--color-primary-800)] focus:outline-none focus:ring-4 focus:ring-[var(--color-primary-300)] dark:bg-[var(--color-primary-600)] dark:hover:bg-[var(--color-primary-700)]">
							<svg class="h-4 w-4" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
							<?php esc_html_e( 'Retry Payment', 'reta' ); ?>
						</a>
					<?php elseif ( $is_cancelled ) : ?>
						<a href="<?php echo esc_url( $shop_url ); ?>" class="inline-flex items-center justify-center gap-2 rounded-lg bg-[var(--color-primary-700)] px-5 py-2.5 text-sm font-medium text-white hover:bg-[var(--color-primary-800)] focus:outline-none focus:ring-4 focus:ring-[var(--color-primary-300)] dark:bg-[var(--color-primary-600)] dark:hover:bg-[var(--color-primary-700)]">
							<?php esc_html_e( 'Place a New Order', 'reta' ); ?>
						</a>
					<?php else : ?>
						<a href="<?php echo esc_url( $shop_url ); ?>" class="inline-flex items-center justify-center gap-2 rounded-lg bg-[var(--color-primary-700)] px-5 py-2.5 text-sm font-medium text-white hover:bg-[var(--color-primary-800)] focus:outline-none focus:ring-4 focus:ring-[var(--color-primary-300)] dark:bg-[var(--color-primary-600)] dark:hover:bg-[var(--color-primary-700)]">
							<svg class="h-4 w-4" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
							<?php esc_html_e( 'Continue Shopping', 'reta' ); ?>
						</a>
					<?php endif; ?>

					<?php if ( $account_url ) : ?>
						<a href="<?php echo esc_url( $account_url ); ?>" class="inline-flex items-center justify-center gap-2 rounded-lg border border-[var(--color-border)] bg-[var(--color-bg-surface)] px-5 py-2.5 text-sm font-medium text-[var(--color-text-main)] hover:bg-[var(--color-bg-body)] hover:text-[var(--color-primary-700)]">
							<svg class="h-4 w-4" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
							<?php esc_html_e( 'My Account', 'reta' ); ?>
						</a>
					<?php endif; ?>

					<button type="button" onclick="window.print()" class="inline-flex items-center justify-center gap-2 rounded-lg border border-[var(--color-border)] bg-[var(--color-bg-surface)] px-5 py-2.5 text-sm font-medium text-[var(--color-text-main)] hover:bg-[var(--color-bg-body)] hover:text-[var(--color-primary-700)]">
						<svg class="h-4 w-4" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
						<?php esc_html_e( 'Print Receipt', 'reta' ); ?>
					</button>
				</div>
			</div>
		</div>

		<!-- ORDER INFO GRID ------------------------------------------------- -->
		<div class="rounded-2xl border border-[var(--color-border)] bg-[var(--color-bg-surface)] p-6 shadow-sm sm:p-8">
			<dl class="grid grid-cols-2 gap-x-6 gap-y-5 sm:grid-cols-4">
				<div>
					<dt class="text-xs font-medium uppercase tracking-wide text-[var(--color-text-muted)]"><?php esc_html_e( 'Order Number', 'reta' ); ?></dt>
					<dd class="mt-1 text-base font-semibold text-[var(--color-text-main)]">#<?php echo esc_html( $order->get_order_number() ); ?></dd>
				</div>
				<div>
					<dt class="text-xs font-medium uppercase tracking-wide text-[var(--color-text-muted)]"><?php esc_html_e( 'Date', 'reta' ); ?></dt>
					<dd class="mt-1 text-base font-semibold text-[var(--color-text-main)]"><?php echo esc_html( wc_format_datetime( $order->get_date_created() ) ); ?></dd>
				</div>
				<div>
					<dt class="text-xs font-medium uppercase tracking-wide text-[var(--color-text-muted)]"><?php esc_html_e( 'Email', 'reta' ); ?></dt>
					<dd class="mt-1 break-all text-base font-semibold text-[var(--color-text-main)]"><?php echo esc_html( $order->get_billing_email() ); ?></dd>
				</div>
				<div>
					<dt class="text-xs font-medium uppercase tracking-wide text-[var(--color-text-muted)]"><?php esc_html_e( 'Total', 'reta' ); ?></dt>
					<dd class="mt-1 text-base font-semibold text-[var(--color-text-main)]"><?php echo wp_kses_post( $order->get_formatted_order_total() ); ?></dd>
				</div>
				<?php if ( $order->get_payment_method_title() ) : ?>
					<div class="sm:col-span-4">
						<dt class="text-xs font-medium uppercase tracking-wide text-[var(--color-text-muted)]"><?php esc_html_e( 'Payment Method', 'reta' ); ?></dt>
						<dd class="mt-1 text-base font-semibold text-[var(--color-text-main)]"><?php echo esc_html( $order->get_payment_method_title() ); ?></dd>
					</div>
				<?php endif; ?>
			</dl>
		</div>

		<!-- PAYMENT-METHOD INSTRUCTIONS (BACS, COD, etc.) ------------------- -->
		<?php
		ob_start();
		do_action( 'woocommerce_thankyou_' . $payment_method, $order->get_id() );
		$payment_instructions = trim( ob_get_clean() );
		if ( $payment_instructions ) : ?>
			<div class="rounded-2xl border border-[var(--color-info-dark)]/20 bg-[var(--color-info-light)] p-6 shadow-sm dark:border-[var(--color-info-dark)]/30 dark:bg-[var(--color-info-dark)]/10 sm:p-8">
				<div class="flex items-start gap-4">
					<div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-[var(--color-info-dark)]/10 dark:bg-[var(--color-info-dark)]/20">
						<svg class="h-5 w-5 text-[var(--color-info-dark)] dark:text-[var(--color-info-light)]" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
					</div>
					<div class="min-w-0 flex-1">
						<h3 class="text-lg font-semibold text-[var(--color-text-main)]"><?php esc_html_e( 'Payment Instructions', 'reta' ); ?></h3>
						<div class="reta-payment-instructions mt-2 text-sm text-[var(--color-text-main)]"><?php echo $payment_instructions; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>
					</div>
				</div>
			</div>
		<?php endif; ?>

		<!-- TIMELINE (only for live, non-failed/cancelled orders) ----------- -->
		<?php if ( $is_success || $is_pending ) : ?>
			<?php echo reta_order_timeline( $order ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>

			<?php
			// Estimated delivery for orders that ship something physical.
			if ( $order->needs_shipping_address() ) :
				$ordered_ts  = $order->get_date_created() ? $order->get_date_created()->getTimestamp() : current_time( 'timestamp' );
				$earliest_ts = strtotime( '+3 days', $ordered_ts );
				$latest_ts   = strtotime( '+7 days', $ordered_ts );
				$earliest    = date_i18n( get_option( 'date_format' ), $earliest_ts );
				$latest      = date_i18n( get_option( 'date_format' ), $latest_ts );
				?>
				<div class="rounded-2xl border border-[var(--color-border)] bg-[var(--color-bg-surface)] p-6 shadow-sm sm:p-8 reta-no-print">
					<div class="flex items-center gap-4">
						<div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-full bg-[var(--color-primary-50)] dark:bg-[var(--color-primary-900)]">
							<svg class="h-6 w-6 text-[var(--color-primary-600)] dark:text-[var(--color-primary-300)]" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17a2 2 0 11-4 0 2 2 0 014 0zM19 17a2 2 0 11-4 0 2 2 0 014 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10a1 1 0 001 1h1m8-1a1 1 0 01-1 1H9m4-1V8a1 1 0 011-1h2.586a1 1 0 01.707.293l3.414 3.414a1 1 0 01.293.707V16a1 1 0 01-1 1h-1m-6-1a1 1 0 001 1h1M5 17a2 2 0 104 0m-4 0a2 2 0 114 0m6 0a2 2 0 104 0m-4 0a2 2 0 114 0"/></svg>
						</div>
						<div>
							<h3 class="text-base font-semibold text-[var(--color-text-main)]"><?php esc_html_e( 'Estimated Delivery', 'reta' ); ?></h3>
							<p class="mt-1 text-sm text-[var(--color-text-muted)]">
								<?php
								/* translators: 1: earliest date, 2: latest date. */
								printf( esc_html__( 'Between %1$s and %2$s', 'reta' ), '<strong>' . esc_html( $earliest ) . '</strong>', '<strong>' . esc_html( $latest ) . '</strong>' );
								?>
							</p>
						</div>
					</div>
				</div>
			<?php endif; ?>
		<?php endif; ?>

		<!-- HELP / RETRY (failed, cancelled, pending) ----------------------- -->
		<?php if ( $is_failed || $is_cancelled || $needs_payment ) : ?>
			<div class="rounded-2xl border border-[var(--color-error-dark)]/20 bg-[var(--color-error-light)] p-6 shadow-sm dark:border-[var(--color-error-dark)]/30 dark:bg-[var(--color-error-dark)]/10 sm:p-8">
				<div class="flex items-start gap-4">
					<div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-[var(--color-error-dark)]/10 dark:bg-[var(--color-error-dark)]/20">
						<svg class="h-5 w-5 text-[var(--color-error-dark)] dark:text-[var(--color-error-light)]" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
					</div>
					<div class="min-w-0 flex-1">
						<h3 class="text-lg font-semibold text-[var(--color-text-main)]"><?php esc_html_e( 'What might have gone wrong?', 'reta' ); ?></h3>
						<ul class="mt-3 space-y-2 text-sm text-[var(--color-text-main)]">
							<li class="flex gap-2"><span aria-hidden="true">•</span><?php esc_html_e( 'Insufficient funds or your card has reached its limit.', 'reta' ); ?></li>
							<li class="flex gap-2"><span aria-hidden="true">•</span><?php esc_html_e( 'Card details entered incorrectly (number, expiry, or CVV).', 'reta' ); ?></li>
							<li class="flex gap-2"><span aria-hidden="true">•</span><?php esc_html_e( 'Your bank declined the transaction — try a different card or contact your bank.', 'reta' ); ?></li>
							<li class="flex gap-2"><span aria-hidden="true">•</span><?php esc_html_e( 'A temporary network issue interrupted the payment.', 'reta' ); ?></li>
						</ul>
						<p class="mt-4 text-sm text-[var(--color-text-muted)]">
							<?php
							/* translators: %s: support contact email/link */
							printf(
								esc_html__( "Still stuck? %s and we'll get it sorted.", 'reta' ),
								'<a href="' . esc_url( get_permalink( wc_get_page_id( 'myaccount' ) ) ) . '" class="font-medium text-[var(--color-primary-700)] underline hover:no-underline dark:text-[var(--color-primary-400)]">' . esc_html__( 'Contact support', 'reta' ) . '</a>'
							);
							?>
						</p>
					</div>
				</div>
			</div>
		<?php endif; ?>

		<!-- ORDER ITEMS ----------------------------------------------------- -->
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

		<!-- CUSTOMER (BILLING + SHIPPING) ----------------------------------- -->
		<?php
		if ( $order->get_billing_first_name() ) {
			wc_get_template(
				'order/order-details-customer.php',
				array( 'order' => $order )
			);
		}
		?>

		<!-- Plugin hookline (PDF invoices, post-checkout upsells, etc.) ----- -->
		<?php do_action( 'woocommerce_thankyou', $order->get_id() ); ?>

	</div>
</section>
