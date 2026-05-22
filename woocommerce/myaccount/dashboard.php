<?php
/**
 * My Account dashboard.
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/myaccount/dashboard.php.
 *
 * HOWEVER, on occasion WooCommerce will need to update template files and you
 * (the theme developer) will need to copy the new files to your theme to
 * maintain compatibility. We try to do this as little as possible, but it does
 * happen. When this occurs the version of the template file will be bumped and
 * the readme will list any important changes.
 *
 * @see     https://woocommerce.com/document/template-structure/
 * @package WooCommerce\Templates
 * @version 4.4.0
 */

defined( 'ABSPATH' ) || exit;

$user_id      = get_current_user_id();
$total_orders = (int) wc_get_customer_order_count( $user_id );
$total_spent  = (float) wc_get_customer_total_spent( $user_id );

$processing_count = $user_id ? count(
	wc_get_orders(
		array(
			'customer' => $user_id,
			'status'   => array( 'processing' ),
			'limit'    => -1,
			'return'   => 'ids',
		)
	)
) : 0;

$completed_count = $user_id ? count(
	wc_get_orders(
		array(
			'customer' => $user_id,
			'status'   => array( 'completed' ),
			'limit'    => -1,
			'return'   => 'ids',
		)
	)
) : 0;

$recent_orders = $user_id ? wc_get_orders(
	array(
		'customer' => $user_id,
		'limit'    => 5,
		'orderby'  => 'date',
		'order'    => 'DESC',
	)
) : array();

$first_name   = $current_user->first_name ?: $current_user->display_name;
$shop_url     = wc_get_page_permalink( 'shop' );
$orders_url   = wc_get_account_endpoint_url( 'orders' );
$account_url  = wc_get_account_endpoint_url( 'edit-account' );
$address_url  = wc_get_account_endpoint_url( 'edit-address' );
?>

<div class="reta-account-page space-y-6">

	<!-- Greeting card -->
	<div class="rounded-2xl border border-[var(--color-border)] bg-gradient-to-br from-[var(--color-primary-50)] via-[var(--color-bg-surface)] to-[var(--color-bg-surface)] p-6 shadow-sm dark:from-[var(--color-primary-900)]/30 sm:p-8">
		<div class="flex flex-col items-start justify-between gap-4 sm:flex-row sm:items-center">
			<div class="min-w-0">
				<p class="text-sm font-medium text-[var(--color-primary-700)] dark:text-[var(--color-primary-300)]"><?php echo esc_html( wp_date( 'l, F j' ) ); ?></p>
				<h2 class="mt-1 text-xl font-bold text-[var(--color-text-main)] sm:text-2xl">
					<?php
					/* translators: %s: customer first name */
					printf( esc_html__( 'Welcome back, %s 👋', 'reta' ), esc_html( $first_name ) );
					?>
				</h2>
				<p class="mt-1 text-sm text-[var(--color-text-muted)]"><?php esc_html_e( 'Here\'s what\'s happening with your account.', 'reta' ); ?></p>
			</div>
			<a href="<?php echo esc_url( $shop_url ); ?>" class="inline-flex shrink-0 items-center gap-2 rounded-lg bg-[var(--color-primary-700)] px-4 py-2 text-sm font-medium text-white hover:bg-[var(--color-primary-800)] focus:outline-none focus:ring-4 focus:ring-[var(--color-primary-300)] dark:bg-[var(--color-primary-600)] dark:hover:bg-[var(--color-primary-700)]">
				<svg class="h-4 w-4" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
				<?php esc_html_e( 'Continue Shopping', 'reta' ); ?>
			</a>
		</div>
	</div>

	<!-- Stat cards -->
	<div class="grid grid-cols-2 gap-4 md:grid-cols-4">
		<?php
		$stats = array(
			array(
				'label' => __( 'Total Orders', 'reta' ),
				'value' => number_format_i18n( $total_orders ),
				'icon'  => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>',
				'tone'  => 'bg-[var(--color-info-light)] text-[var(--color-info-dark)] dark:bg-[var(--color-info-dark)]/40 dark:text-[var(--color-info-light)]',
			),
			array(
				'label' => __( 'Processing', 'reta' ),
				'value' => number_format_i18n( $processing_count ),
				'icon'  => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>',
				'tone'  => 'bg-[var(--color-warning-light)] text-[var(--color-warning-dark)] dark:bg-[var(--color-warning-dark)]/40 dark:text-[var(--color-warning-light)]',
			),
			array(
				'label' => __( 'Completed', 'reta' ),
				'value' => number_format_i18n( $completed_count ),
				'icon'  => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>',
				'tone'  => 'bg-[var(--color-success-light)] text-[var(--color-success)] dark:bg-[var(--color-success-dark)]/40 dark:text-[var(--color-success-light)]',
			),
			array(
				'label' => __( 'Total Spent', 'reta' ),
				'value' => wp_strip_all_tags( wc_price( $total_spent ) ),
				'icon'  => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>',
				'tone'  => 'bg-[var(--color-primary-50)] text-[var(--color-primary-600)] dark:bg-[var(--color-primary-900)]/40 dark:text-[var(--color-primary-300)]',
			),
		);

		foreach ( $stats as $stat ) :
			?>
			<div class="rounded-2xl border border-[var(--color-border)] bg-[var(--color-bg-surface)] p-4 shadow-sm transition hover:shadow-md sm:p-5">
				<div class="flex h-10 w-10 items-center justify-center rounded-lg <?php echo esc_attr( $stat['tone'] ); ?>">
					<svg class="h-5 w-5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><?php echo $stat['icon']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></svg>
				</div>
				<p class="mt-4 text-xs font-medium uppercase tracking-wide text-[var(--color-text-muted)]"><?php echo esc_html( $stat['label'] ); ?></p>
				<p class="mt-1 text-xl font-bold text-[var(--color-text-main)] sm:text-2xl"><?php echo esc_html( $stat['value'] ); ?></p>
			</div>
		<?php endforeach; ?>
	</div>

	<!-- Recent orders -->
	<div class="rounded-2xl border border-[var(--color-border)] bg-[var(--color-bg-surface)] p-6 shadow-sm sm:p-8">
		<div class="flex items-center justify-between gap-4">
			<h3 class="text-lg font-semibold text-[var(--color-text-main)]"><?php esc_html_e( 'Recent Orders', 'reta' ); ?></h3>
			<?php if ( ! empty( $recent_orders ) ) : ?>
				<a href="<?php echo esc_url( $orders_url ); ?>" class="inline-flex items-center gap-1 text-sm font-medium text-[var(--color-primary-700)] hover:underline dark:text-[var(--color-primary-400)]">
					<?php esc_html_e( 'View all', 'reta' ); ?>
					<svg class="h-4 w-4" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
				</a>
			<?php endif; ?>
		</div>

		<?php if ( empty( $recent_orders ) ) : ?>
			<div class="mt-6 rounded-xl border border-dashed border-[var(--color-border)] bg-[var(--color-bg-body)]/60 p-10 text-center">
				<div class="mx-auto mb-4 flex h-12 w-12 items-center justify-center rounded-full bg-[var(--color-primary-50)] dark:bg-[var(--color-primary-900)]/40">
					<svg class="h-6 w-6 text-[var(--color-primary-600)] dark:text-[var(--color-primary-300)]" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
				</div>
				<h4 class="text-sm font-semibold text-[var(--color-text-main)]"><?php esc_html_e( 'No orders yet', 'reta' ); ?></h4>
				<p class="mt-1 text-sm text-[var(--color-text-muted)]"><?php esc_html_e( "When you place your first order, it'll show up here.", 'reta' ); ?></p>
				<a href="<?php echo esc_url( $shop_url ); ?>" class="mt-4 inline-flex items-center gap-2 rounded-lg bg-[var(--color-primary-700)] px-4 py-2 text-sm font-medium text-white hover:bg-[var(--color-primary-800)]">
					<?php esc_html_e( 'Browse products', 'reta' ); ?>
				</a>
			</div>
		<?php else : ?>
			<div class="mt-4 overflow-x-auto">
				<table class="reta-orders-table w-full text-sm">
					<thead>
						<tr class="border-b border-[var(--color-border)] text-left">
							<th class="py-3 pe-4 text-xs font-medium uppercase tracking-wide text-[var(--color-text-muted)]"><?php esc_html_e( 'Order', 'reta' ); ?></th>
							<th class="py-3 px-4 text-xs font-medium uppercase tracking-wide text-[var(--color-text-muted)]"><?php esc_html_e( 'Date', 'reta' ); ?></th>
							<th class="py-3 px-4 text-xs font-medium uppercase tracking-wide text-[var(--color-text-muted)]"><?php esc_html_e( 'Status', 'reta' ); ?></th>
							<th class="py-3 px-4 text-right text-xs font-medium uppercase tracking-wide text-[var(--color-text-muted)]"><?php esc_html_e( 'Total', 'reta' ); ?></th>
							<th class="py-3 ps-4 text-xs font-medium uppercase tracking-wide text-[var(--color-text-muted)]"><span class="sr-only"><?php esc_html_e( 'Actions', 'reta' ); ?></span></th>
						</tr>
					</thead>
					<tbody class="divide-y divide-[var(--color-border)]">
						<?php foreach ( $recent_orders as $order ) :
							$item_count = $order->get_item_count();
							?>
							<tr class="hover:bg-[var(--color-bg-body)]/50">
								<td class="py-4 pe-4">
									<a href="<?php echo esc_url( $order->get_view_order_url() ); ?>" class="font-medium text-[var(--color-text-main)] hover:text-[var(--color-primary-700)]">#<?php echo esc_html( $order->get_order_number() ); ?></a>
								</td>
								<td class="py-4 px-4 text-[var(--color-text-muted)]">
									<?php echo esc_html( wc_format_datetime( $order->get_date_created(), get_option( 'date_format' ) ) ); ?>
								</td>
								<td class="py-4 px-4"><?php echo reta_order_status_badge( $order ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></td>
								<td class="py-4 px-4 text-right font-medium text-[var(--color-text-main)]"><?php echo wp_kses_post( $order->get_formatted_order_total() ); ?>
									<span class="block text-xs font-normal text-[var(--color-text-muted)]">
										<?php
										/* translators: %d: number of items in order */
										printf( esc_html( _n( '%d item', '%d items', $item_count, 'reta' ) ), (int) $item_count );
										?>
									</span>
								</td>
								<td class="py-4 ps-4 text-right">
									<a href="<?php echo esc_url( $order->get_view_order_url() ); ?>" class="inline-flex items-center gap-1 rounded-lg border border-[var(--color-border)] bg-[var(--color-bg-surface)] px-3 py-1.5 text-xs font-medium text-[var(--color-text-main)] hover:bg-[var(--color-bg-body)]">
										<?php esc_html_e( 'View', 'reta' ); ?>
										<svg class="h-3.5 w-3.5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
									</a>
								</td>
							</tr>
						<?php endforeach; ?>
					</tbody>
				</table>
			</div>
		<?php endif; ?>
	</div>

	<!-- Quick actions -->
	<div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
		<?php
		$actions = array(
			array(
				'href'     => $account_url,
				'title'    => __( 'Account Details', 'reta' ),
				'subtitle' => __( 'Update your name, email, and password.', 'reta' ),
				'icon'     => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>',
			),
			array(
				'href'     => $address_url,
				'title'    => __( 'Addresses', 'reta' ),
				'subtitle' => __( 'Manage billing and shipping addresses.', 'reta' ),
				'icon'     => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a2 2 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>',
			),
			array(
				'href'     => $orders_url,
				'title'    => __( 'Order History', 'reta' ),
				'subtitle' => __( 'Review past orders and track shipments.', 'reta' ),
				'icon'     => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>',
			),
		);

		foreach ( $actions as $a ) :
			?>
			<a href="<?php echo esc_url( $a['href'] ); ?>" class="group flex items-start gap-4 rounded-2xl border border-[var(--color-border)] bg-[var(--color-bg-surface)] p-5 shadow-sm transition hover:border-[var(--color-primary-300)] hover:shadow-md">
				<div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-[var(--color-primary-50)] text-[var(--color-primary-600)] transition group-hover:bg-[var(--color-primary-100)] dark:bg-[var(--color-primary-900)]/40 dark:text-[var(--color-primary-300)]">
					<svg class="h-5 w-5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><?php echo $a['icon']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></svg>
				</div>
				<div class="min-w-0 flex-1">
					<p class="text-sm font-semibold text-[var(--color-text-main)] group-hover:text-[var(--color-primary-700)]"><?php echo esc_html( $a['title'] ); ?></p>
					<p class="mt-1 text-xs text-[var(--color-text-muted)]"><?php echo esc_html( $a['subtitle'] ); ?></p>
				</div>
				<svg class="h-4 w-4 shrink-0 text-[var(--color-text-muted)] transition group-hover:translate-x-0.5 group-hover:text-[var(--color-primary-700)]" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
			</a>
		<?php endforeach; ?>
	</div>

	<?php
	/**
	 * Allow plugins to inject extra content into the dashboard tab.
	 */
	do_action( 'woocommerce_account_dashboard' );
	?>
</div>
