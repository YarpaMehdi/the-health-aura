<?php
/**
 * My Account → Addresses (Reta — billing + shipping cards).
 *
 * @package Reta
 * @version 9.3.0
 */

defined( 'ABSPATH' ) || exit;

$customer_id = get_current_user_id();

if ( ! wc_ship_to_billing_address_only() && wc_shipping_enabled() ) {
	$get_addresses = apply_filters(
		'woocommerce_my_account_get_addresses',
		array(
			'billing'  => __( 'Billing Address', 'reta' ),
			'shipping' => __( 'Shipping Address', 'reta' ),
		),
		$customer_id
	);
} else {
	$get_addresses = apply_filters(
		'woocommerce_my_account_get_addresses',
		array(
			'billing' => __( 'Billing Address', 'reta' ),
		),
		$customer_id
	);
}

$col       = count( $get_addresses ) === 1 ? 'col-span-2' : '';
$icons_map = array(
	'billing'  => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/>',
	'shipping' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17a2 2 0 11-4 0 2 2 0 014 0zM19 17a2 2 0 11-4 0 2 2 0 014 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10a1 1 0 001 1h1m8-1a1 1 0 01-1 1H9m4-1V8a1 1 0 011-1h2.586a1 1 0 01.707.293l3.414 3.414a1 1 0 01.293.707V16a1 1 0 01-1 1h-1m-6-1a1 1 0 001 1h1"/>',
);
?>

<div class="reta-account-page space-y-6">

	<div class="rounded-2xl border border-[var(--color-border)] bg-[var(--color-bg-surface)] p-5 shadow-sm">
		<p class="flex items-start gap-3 text-sm text-[var(--color-text-muted)]">
			<svg class="mt-0.5 h-5 w-5 shrink-0 text-[var(--color-primary-600)] dark:text-[var(--color-primary-400)]" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
			<?php
			echo wp_kses_post(
				apply_filters(
					'woocommerce_my_account_my_address_description',
					__( 'The following addresses will be used on the checkout page by default.', 'reta' )
				)
			);
			?>
		</p>
	</div>

	<div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
		<?php
		foreach ( $get_addresses as $name => $address_title ) :
			$address     = wc_get_account_formatted_address( $name );
			$edit_url    = wc_get_endpoint_url( 'edit-address', $name );
			$has_address = (bool) $address;
			$icon        = isset( $icons_map[ $name ] ) ? $icons_map[ $name ] : $icons_map['billing'];
			?>
			<article class="<?php echo esc_attr( count( $get_addresses ) === 1 ? 'sm:col-span-2' : '' ); ?> rounded-2xl border border-[var(--color-border)] bg-[var(--color-bg-surface)] p-6 shadow-sm sm:p-8">
				<div class="flex items-start justify-between gap-3">
					<div class="flex items-center gap-3">
						<div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-[var(--color-primary-50)] text-[var(--color-primary-600)] dark:bg-[var(--color-primary-900)]/40 dark:text-[var(--color-primary-300)]">
							<svg class="h-5 w-5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><?php echo $icon; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></svg>
						</div>
						<h3 class="text-base font-semibold text-[var(--color-text-main)]"><?php echo esc_html( $address_title ); ?></h3>
					</div>
					<a href="<?php echo esc_url( $edit_url ); ?>" class="inline-flex items-center gap-1.5 rounded-lg border border-[var(--color-border)] bg-[var(--color-bg-surface)] px-3 py-1.5 text-xs font-medium text-[var(--color-text-main)] hover:bg-[var(--color-bg-body)]">
						<svg class="h-3.5 w-3.5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
						<?php echo $has_address ? esc_html__( 'Edit', 'reta' ) : esc_html__( 'Add', 'reta' ); ?>
					</a>
				</div>

				<?php if ( $has_address ) : ?>
					<address class="mt-5 not-italic text-sm leading-relaxed text-[var(--color-text-main)]">
						<?php echo wp_kses_post( $address ); ?>
					</address>
				<?php else : ?>
					<p class="mt-5 rounded-xl border border-dashed border-[var(--color-border)] bg-[var(--color-bg-body)]/60 p-4 text-sm text-[var(--color-text-muted)]">
						<?php
						/* translators: %s: address type */
						printf( esc_html__( 'You have not set up this %s yet.', 'reta' ), esc_html( strtolower( $address_title ) ) );
						?>
					</p>
				<?php endif; ?>
			</article>
		<?php endforeach; ?>
	</div>
</div>
