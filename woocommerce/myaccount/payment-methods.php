<?php
/**
 * My Account → Payment Methods (Reta — modern saved-cards list).
 *
 * @package Reta
 * @version 8.9.0
 */

defined( 'ABSPATH' ) || exit;

$saved_methods    = wc_get_customer_saved_methods_list( get_current_user_id() );
$has_methods      = (bool) $saved_methods;
$add_method_url   = wc_get_endpoint_url( 'add-payment-method' );
?>

<div class="reta-account-page space-y-6">

	<?php if ( $has_methods ) : ?>

		<div class="rounded-2xl border border-[var(--color-border)] bg-[var(--color-bg-surface)] shadow-sm dark:border-gray-700 dark:bg-gray-800">
			<div class="overflow-x-auto">
				<table class="reta-payment-methods-table w-full text-sm">
					<thead>
						<tr class="border-b border-[var(--color-border)] text-left dark:border-gray-700">
							<th class="px-6 py-3 text-xs font-medium uppercase tracking-wide text-[var(--color-text-muted)] dark:text-gray-400"><?php esc_html_e( 'Method', 'reta' ); ?></th>
							<th class="px-6 py-3 text-xs font-medium uppercase tracking-wide text-[var(--color-text-muted)] dark:text-gray-400"><?php esc_html_e( 'Expires', 'reta' ); ?></th>
							<th class="px-6 py-3"><span class="sr-only"><?php esc_html_e( 'Actions', 'reta' ); ?></span></th>
						</tr>
					</thead>
					<tbody class="divide-y divide-gray-100 dark:divide-gray-700">
						<?php foreach ( $saved_methods as $type => $methods ) : ?>
							<?php foreach ( $methods as $method ) : ?>
								<tr class="hover:bg-[var(--color-bg-body)] dark:hover:bg-gray-700/30">
									<td class="px-6 py-4">
										<div class="flex items-center gap-3">
											<div class="flex h-9 w-12 shrink-0 items-center justify-center rounded border border-[var(--color-border)] bg-[var(--color-bg-body)] text-xs font-semibold uppercase text-[var(--color-text-muted)] dark:border-gray-600 dark:bg-gray-700 dark:text-gray-200">
												<?php echo esc_html( ! empty( $method['method']['brand'] ) ? substr( $method['method']['brand'], 0, 4 ) : strtoupper( $type ) ); ?>
											</div>
											<div>
												<p class="font-medium text-[var(--color-text-main)] dark:text-white">
													<?php
													if ( ! empty( $method['method']['last4'] ) ) {
														/* translators: 1: brand, 2: last 4 digits */
														printf( esc_html__( '%1$s ending in %2$s', 'reta' ), esc_html( $method['method']['brand'] ?: $type ), esc_html( $method['method']['last4'] ) );
													} else {
														esc_html_e( 'Saved method', 'reta' );
													}
													?>
												</p>
												<?php if ( ! empty( $method['is_default'] ) ) : ?>
													<span class="mt-0.5 inline-flex items-center rounded-full bg-green-100 px-2 py-0.5 text-[11px] font-medium text-green-800 dark:bg-green-900 dark:text-green-200"><?php esc_html_e( 'Default', 'reta' ); ?></span>
												<?php endif; ?>
											</div>
										</div>
									</td>
									<td class="px-6 py-4 text-[var(--color-text-muted)] dark:text-gray-300">
										<?php echo ! empty( $method['expires'] ) ? esc_html( $method['expires'] ) : '&mdash;'; ?>
									</td>
									<td class="px-6 py-4">
										<div class="flex items-center justify-end gap-2">
											<?php foreach ( $method['actions'] as $key => $action ) : ?>
												<a href="<?php echo esc_url( $action['url'] ); ?>" class="inline-flex items-center gap-1 rounded-lg border border-[var(--color-border)] bg-[var(--color-bg-surface)] px-3 py-1.5 text-xs font-medium text-[var(--color-text-main)] hover:bg-[var(--color-bg-body)] dark:border-gray-600 dark:bg-gray-700 dark:text-gray-200 dark:hover:bg-gray-600 <?php echo 'delete' === $key ? '!border-red-200 !text-red-600 hover:!bg-red-50 dark:!border-red-800 dark:!text-red-400 dark:hover:!bg-red-900/30' : ''; ?>"><?php echo esc_html( $action['name'] ); ?></a>
											<?php endforeach; ?>
										</div>
									</td>
								</tr>
							<?php endforeach; ?>
						<?php endforeach; ?>
					</tbody>
				</table>
			</div>
		</div>

	<?php else : ?>

		<div class="rounded-2xl border border-dashed border-[var(--color-border)] bg-[var(--color-bg-surface)] p-10 text-center shadow-sm dark:border-gray-700 dark:bg-gray-800 sm:p-16">
			<div class="mx-auto mb-4 flex h-14 w-14 items-center justify-center rounded-full bg-[var(--color-primary-50)] ring-8 ring-[var(--color-primary-50)]/50 dark:bg-[var(--color-primary-900)]/40 dark:ring-[var(--color-primary-900)]/20">
				<svg class="h-7 w-7 text-[var(--color-primary-600)] dark:text-[var(--color-primary-300)]" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/></svg>
			</div>
			<h3 class="text-lg font-semibold text-[var(--color-text-main)] dark:text-white"><?php esc_html_e( 'No saved payment methods', 'reta' ); ?></h3>
			<p class="mt-2 text-sm text-[var(--color-text-muted)] dark:text-gray-400"><?php esc_html_e( 'Add a payment method to check out faster next time.', 'reta' ); ?></p>
		</div>

	<?php endif; ?>

	<?php if ( wc_get_page_id( 'myaccount' ) && ! empty( $add_method_url ) ) : ?>
		<div class="flex justify-end">
			<a class="inline-flex items-center gap-2 rounded-lg bg-[var(--color-primary-700)] px-4 py-2 text-sm font-medium text-white hover:bg-[var(--color-primary-800)] focus:outline-none focus:ring-4 focus:ring-[var(--color-primary-300)] dark:bg-[var(--color-primary-600)] dark:hover:bg-[var(--color-primary-700)]" href="<?php echo esc_url( $add_method_url ); ?>">
				<svg class="h-4 w-4" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg>
				<?php esc_html_e( 'Add payment method', 'reta' ); ?>
			</a>
		</div>
	<?php endif; ?>

</div>
