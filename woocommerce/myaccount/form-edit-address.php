<?php
/**
 * My Account → Edit Address (Reta — single styled form card).
 *
 * Renders WooCommerce's address fields ($address) inside a Flowbite-style
 * card. The CSS in input.css restyles `<p class="form-row">` markup so each
 * field looks like a proper input.
 *
 * @package Reta
 * @version 9.3.0
 */

defined( 'ABSPATH' ) || exit;

do_action( 'woocommerce_before_edit_address_form' );

$type_label = 'shipping' === $load_address ? __( 'Shipping Address', 'reta' ) : __( 'Billing Address', 'reta' );
$icon       = 'shipping' === $load_address
	? '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17a2 2 0 11-4 0 2 2 0 014 0zM19 17a2 2 0 11-4 0 2 2 0 014 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10a1 1 0 001 1h1m8-1a1 1 0 01-1 1H9m4-1V8a1 1 0 011-1h2.586a1 1 0 01.707.293l3.414 3.414a1 1 0 01.293.707V16a1 1 0 01-1 1h-1m-6-1a1 1 0 001 1h1"/>'
	: '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/>';
?>

<form class="reta-edit-address-form woocommerce-EditAccountForm edit-account space-y-6" method="post">

	<section class="rounded-2xl border border-[var(--color-border)] bg-[var(--color-bg-surface)] p-6 shadow-sm sm:p-8">
		<header class="mb-5 flex items-center gap-3">
			<div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-[var(--color-primary-50)] text-[var(--color-primary-600)] dark:bg-[var(--color-primary-900)]/40 dark:text-[var(--color-primary-300)]">
				<svg class="h-5 w-5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><?php echo $icon; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></svg>
			</div>
			<div>
				<h3 class="text-base font-semibold text-[var(--color-text-main)]">
					<?php echo apply_filters( 'woocommerce_my_account_edit_address_title', esc_html( $type_label ), $load_address ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				</h3>
				<p class="text-xs text-[var(--color-text-muted)]"><?php esc_html_e( 'Used by default at checkout. You can change it any time.', 'reta' ); ?></p>
			</div>
		</header>

		<div class="woocommerce-address-fields__field-wrapper grid grid-cols-1 gap-4 sm:grid-cols-2 my-account-address-section">
			<?php
			foreach ( $address as $key => $field ) :
				woocommerce_form_field( $key, $field, wc_get_post_data_by_key( $key, $field['value'] ) );
			endforeach;

			do_action( 'woocommerce_after_edit_address_form_' . $load_address );
			?>
		</div>
	</section>

	<div class="sticky bottom-4 z-10 flex flex-col-reverse items-stretch gap-3 rounded-2xl border border-[var(--color-border)] bg-[var(--color-bg-surface)] p-4 shadow-md sm:flex-row sm:items-center sm:justify-end">
		<a href="<?php echo esc_url( wc_get_account_endpoint_url( 'edit-address' ) ); ?>" class="inline-flex items-center justify-center rounded-lg border border-[var(--color-border)] bg-[var(--color-bg-surface)] px-5 py-2.5 text-sm font-medium text-[var(--color-text-main)] hover:bg-[var(--color-bg-body)]">
			<?php esc_html_e( 'Cancel', 'reta' ); ?>
		</a>
		<?php wp_nonce_field( 'woocommerce-edit_address', 'woocommerce-edit-address-nonce' ); ?>
		<button type="submit" class="woocommerce-Button button !flex items-center justify-center gap-2 rounded-lg bg-[var(--color-primary-700)] px-5 py-2.5 text-sm font-medium text-white hover:bg-[var(--color-primary-800)] focus:outline-none focus:ring-4 focus:ring-[var(--color-primary-300)] dark:bg-[var(--color-primary-600)] dark:hover:bg-[var(--color-primary-700)]" name="save_address" value="<?php esc_attr_e( 'Save address', 'reta' ); ?>">
			<svg class="h-4 w-4" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
			<?php esc_html_e( 'Save address', 'reta' ); ?>
		</button>
		<input type="hidden" name="action" value="edit_address" />
	</div>

</form>

<?php do_action( 'woocommerce_after_edit_address_form' ); ?>
