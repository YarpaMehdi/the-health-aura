<?php
/**
 * My Account → Orders
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/myaccount/orders.php.
 *
 * HOWEVER, on occasion WooCommerce will need to update template files and you
 * (the theme developer) will need to copy the new files to your theme to
 * maintain compatibility. We try to do this as little as possible, but it does
 * happen. When this occurs the version of the template file will be bumped and
 * the readme will list any important changes.
 *
 * @see     https://woocommerce.com/document/template-structure/
 * @package WooCommerce\Templates
 * @version 9.5.0
 */

defined( 'ABSPATH' ) || exit;

$current_status = isset( $_GET['filter_status'] ) ? sanitize_key( wp_unslash( $_GET['filter_status'] ) ) : '';
$shop_url       = wc_get_page_permalink( 'shop' );
$status_options = array(
	''           => __( 'All orders', 'reta' ),
	'processing' => __( 'Processing', 'reta' ),
	'on-hold'    => __( 'On hold', 'reta' ),
	'completed'  => __( 'Completed', 'reta' ),
	'pending'    => __( 'Pending payment', 'reta' ),
	'failed'     => __( 'Failed', 'reta' ),
	'cancelled'  => __( 'Cancelled', 'reta' ),
	'refunded'   => __( 'Refunded', 'reta' ),
);
?>

<div class="reta-account-page space-y-6">

	<!-- Filter bar -->
	<div class="rounded-2xl border border-[var(--color-border)] bg-[var(--color-bg-surface)] p-4 shadow-sm sm:p-5">
		<form method="get" class="flex flex-col items-stretch gap-3 sm:flex-row sm:items-end">
			<div class="flex-1">
				<label for="reta-orders-filter-status" class="mb-1.5 block text-xs font-medium uppercase tracking-wide text-[var(--color-text-muted)]"><?php esc_html_e( 'Filter by status', 'reta' ); ?></label>
				<select id="reta-orders-filter-status" name="filter_status" class="block w-full rounded-lg border border-[var(--color-border)] bg-[var(--color-bg-body)] p-2.5 text-sm text-[var(--color-text-main)] focus:border-[var(--color-primary-500)] focus:ring-[var(--color-primary-500)]">
					<?php foreach ( $status_options as $value => $option_label ) : ?>
						<option value="<?php echo esc_attr( $value ); ?>" <?php selected( $current_status, $value ); ?>><?php echo esc_html( $option_label ); ?></option>
					<?php endforeach; ?>
				</select>
			</div>
			<div class="flex gap-2 sm:shrink-0">
				<button type="submit" class="inline-flex items-center justify-center gap-2 rounded-lg bg-[var(--color-primary-700)] px-4 py-2.5 text-sm font-medium text-white hover:bg-[var(--color-primary-800)] focus:outline-none focus:ring-4 focus:ring-[var(--color-primary-300)] dark:bg-[var(--color-primary-600)] dark:hover:bg-[var(--color-primary-700)]">
					<svg class="h-4 w-4" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"/></svg>
					<?php esc_html_e( 'Apply', 'reta' ); ?>
				</button>
				<?php if ( $current_status ) : ?>
					<a href="<?php echo esc_url( wc_get_account_endpoint_url( 'orders' ) ); ?>" class="inline-flex items-center justify-center gap-2 rounded-lg border border-[var(--color-border)] bg-[var(--color-bg-surface)] px-4 py-2.5 text-sm font-medium text-[var(--color-text-main)] hover:bg-[var(--color-bg-body)]">
						<?php esc_html_e( 'Clear', 'reta' ); ?>
					</a>
				<?php endif; ?>
			</div>
		</form>
	</div>

	<?php if ( $has_orders ) : ?>

		<!-- Orders table -->
		<div class="rounded-2xl border border-[var(--color-border)] bg-[var(--color-bg-surface)] shadow-sm">
			<div class="overflow-x-auto">
				<table class="reta-orders-table w-full text-sm">
					<thead>
						<tr class="border-b border-[var(--color-border)] text-left">
							<th class="px-6 py-3 text-xs font-medium uppercase tracking-wide text-[var(--color-text-muted)]"><?php esc_html_e( 'Order', 'reta' ); ?></th>
							<th class="px-6 py-3 text-xs font-medium uppercase tracking-wide text-[var(--color-text-muted)]"><?php esc_html_e( 'Date', 'reta' ); ?></th>
							<th class="px-6 py-3 text-xs font-medium uppercase tracking-wide text-[var(--color-text-muted)]"><?php esc_html_e( 'Status', 'reta' ); ?></th>
							<th class="px-6 py-3 text-right text-xs font-medium uppercase tracking-wide text-[var(--color-text-muted)]"><?php esc_html_e( 'Total', 'reta' ); ?></th>
							<th class="px-6 py-3"><span class="sr-only"><?php esc_html_e( 'Actions', 'reta' ); ?></span></th>
						</tr>
					</thead>
					<tbody class="divide-y divide-[var(--color-border)]">
						<?php foreach ( $customer_orders->orders as $customer_order ) :
							$order      = wc_get_order( $customer_order );
							$item_count = $order->get_item_count();
							$view_url   = $order->get_view_order_url();
							$can_pay    = $order->needs_payment();
							?>
							<tr class="transition hover:bg-[var(--color-bg-body)]">
								<td class="px-6 py-4">
									<a href="<?php echo esc_url( $view_url ); ?>" class="font-semibold text-[var(--color-text-main)] hover:text-[var(--color-primary-700)]">
										#<?php echo esc_html( $order->get_order_number() ); ?>
									</a>
								</td>
								<td class="px-6 py-4 text-[var(--color-text-muted)]">
									<time datetime="<?php echo esc_attr( $order->get_date_created()->date( 'c' ) ); ?>">
										<?php echo esc_html( wc_format_datetime( $order->get_date_created(), get_option( 'date_format' ) ) ); ?>
									</time>
								</td>
								<td class="px-6 py-4"><?php echo reta_order_status_badge( $order ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></td>
								<td class="px-6 py-4 text-right">
									<span class="font-medium text-[var(--color-text-main)]"><?php echo wp_kses_post( $order->get_formatted_order_total() ); ?></span>
									<span class="ms-1 text-xs text-[var(--color-text-muted)]">
										<?php
										/* translators: %d: number of items in order */
										echo esc_html( sprintf( _n( 'for %d item', 'for %d items', $item_count, 'reta' ), $item_count ) );
										?>
									</span>
								</td>
								<td class="px-6 py-4 text-right">
									<div class="flex items-center justify-end gap-2">
										<?php if ( $can_pay ) : ?>
											<a href="<?php echo esc_url( $order->get_checkout_payment_url() ); ?>" class="inline-flex items-center gap-1 rounded-lg bg-[var(--color-primary-700)] px-3 py-1.5 text-xs font-medium text-white hover:bg-[var(--color-primary-800)] dark:bg-[var(--color-primary-600)] dark:hover:bg-[var(--color-primary-700)]">
												<?php esc_html_e( 'Pay', 'reta' ); ?>
											</a>
										<?php endif; ?>
										<a href="<?php echo esc_url( $view_url ); ?>" class="inline-flex items-center gap-1 rounded-lg border border-[var(--color-border)] bg-[var(--color-bg-surface)] px-3 py-1.5 text-xs font-medium text-[var(--color-text-main)] hover:bg-[var(--color-bg-body)]">
											<?php esc_html_e( 'View', 'reta' ); ?>
											<svg class="h-3.5 w-3.5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
										</a>
									</div>
								</td>
							</tr>
						<?php endforeach; ?>
					</tbody>
				</table>
			</div>
		</div>

		<?php if ( 1 < $customer_orders->max_num_pages ) : ?>
			<nav class="flex items-center justify-between gap-3" aria-label="<?php esc_attr_e( 'Orders pagination', 'reta' ); ?>">
				<?php if ( 1 !== $current_page ) : ?>
					<a class="inline-flex items-center gap-2 rounded-lg border border-[var(--color-border)] bg-[var(--color-bg-surface)] px-4 py-2 text-sm font-medium text-[var(--color-text-main)] hover:bg-[var(--color-bg-body)]" href="<?php echo esc_url( wc_get_endpoint_url( 'orders', $current_page - 1 ) ); ?>">
						<svg class="h-4 w-4" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
						<?php esc_html_e( 'Previous', 'reta' ); ?>
					</a>
				<?php else : ?>
					<span></span>
				<?php endif; ?>

				<span class="text-sm text-[var(--color-text-muted)]">
					<?php
					/* translators: 1: current page, 2: total pages */
					printf( esc_html__( 'Page %1$d of %2$d', 'reta' ), (int) $current_page, (int) $customer_orders->max_num_pages );
					?>
				</span>

				<?php if ( intval( $customer_orders->max_num_pages ) !== $current_page ) : ?>
					<a class="inline-flex items-center gap-2 rounded-lg border border-[var(--color-border)] bg-[var(--color-bg-surface)] px-4 py-2 text-sm font-medium text-[var(--color-text-main)] hover:bg-[var(--color-bg-body)]" href="<?php echo esc_url( wc_get_endpoint_url( 'orders', $current_page + 1 ) ); ?>">
						<?php esc_html_e( 'Next', 'reta' ); ?>
						<svg class="h-4 w-4" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
					</a>
				<?php else : ?>
					<span></span>
				<?php endif; ?>
			</nav>
		<?php endif; ?>

	<?php else : ?>

		<!-- Empty state -->
		<div class="rounded-2xl border border-dashed border-[var(--color-border)] bg-[var(--color-bg-surface)] p-10 text-center shadow-sm sm:p-16">
			<div class="mx-auto mb-4 flex h-14 w-14 items-center justify-center rounded-full bg-[var(--color-primary-50)] ring-8 ring-[var(--color-primary-50)]/50 dark:bg-[var(--color-primary-900)]/40 dark:ring-[var(--color-primary-900)]/20">
				<svg class="h-7 w-7 text-[var(--color-primary-600)] dark:text-[var(--color-primary-300)]" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
			</div>
			<h3 class="text-lg font-semibold text-[var(--color-text-main)]">
				<?php
				if ( $current_status ) {
					/* translators: %s: order status label */
					printf( esc_html__( 'No %s orders', 'reta' ), esc_html( strtolower( $status_options[ $current_status ] ?? $current_status ) ) );
				} else {
					esc_html_e( 'No orders yet', 'reta' );
				}
				?>
			</h3>
			<p class="mt-2 text-sm text-[var(--color-text-muted)]"><?php esc_html_e( "When you place your first order, it'll appear here.", 'reta' ); ?></p>
			<a href="<?php echo esc_url( $shop_url ); ?>" class="mt-6 inline-flex items-center gap-2 rounded-lg bg-[var(--color-primary-700)] px-5 py-2.5 text-sm font-medium text-white hover:bg-[var(--color-primary-800)] focus:outline-none focus:ring-4 focus:ring-[var(--color-primary-300)] dark:bg-[var(--color-primary-600)] dark:hover:bg-[var(--color-primary-700)]">
				<svg class="h-4 w-4" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17"/></svg>
				<?php esc_html_e( 'Browse products', 'reta' ); ?>
			</a>
		</div>

	<?php endif; ?>

</div>
