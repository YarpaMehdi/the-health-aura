<?php
/**
 * My Account → Edit Account (Reta — grouped Personal / Email / Password cards).
 *
 * @package Reta
 * @version 10.5.0
 */

defined( 'ABSPATH' ) || exit;

do_action( 'woocommerce_before_edit_account_form' );
?>

<form class="woocommerce-EditAccountForm edit-account space-y-6" action="" method="post" <?php do_action( 'woocommerce_edit_account_form_tag' ); ?>>

	<?php do_action( 'woocommerce_edit_account_form_start' ); ?>

	<!-- Personal Information -->
	<section class="rounded-2xl border border-[var(--color-border)] bg-[var(--color-bg-surface)] p-6 shadow-sm sm:p-8">
		<header class="mb-5 flex items-center gap-3">
			<div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-[var(--color-primary-50)] text-[var(--color-primary-600)] dark:bg-[var(--color-primary-900)]/40 dark:text-[var(--color-primary-300)]">
				<svg class="h-5 w-5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
			</div>
			<div>
				<h3 class="text-base font-semibold text-[var(--color-text-main)]"><?php esc_html_e( 'Personal Information', 'reta' ); ?></h3>
				<p class="text-xs text-[var(--color-text-muted)]"><?php esc_html_e( 'Update your name and how it appears across the store.', 'reta' ); ?></p>
			</div>
		</header>

		<div class="grid grid-cols-1 gap-4 sm:grid-cols-2 my-account-address-section">
			<p class="form-row form-row-first">
				<label for="account_first_name"><?php esc_html_e( 'First name', 'reta' ); ?>&nbsp;<span class="required" aria-hidden="true">*</span></label>
				<input type="text" class="woocommerce-Input woocommerce-Input--text input-text" name="account_first_name" id="account_first_name" autocomplete="given-name" value="<?php echo esc_attr( $user->first_name ); ?>" />
			</p>

			<p class="form-row form-row-last">
				<label for="account_last_name"><?php esc_html_e( 'Last name', 'reta' ); ?>&nbsp;<span class="required" aria-hidden="true">*</span></label>
				<input type="text" class="woocommerce-Input woocommerce-Input--text input-text" name="account_last_name" id="account_last_name" autocomplete="family-name" value="<?php echo esc_attr( $user->last_name ); ?>" />
			</p>

			<p class="form-row form-row-wide">
				<label for="account_display_name"><?php esc_html_e( 'Display name', 'reta' ); ?>&nbsp;<span class="required" aria-hidden="true">*</span></label>
				<input type="text" class="woocommerce-Input woocommerce-Input--text input-text" name="account_display_name" id="account_display_name" value="<?php echo esc_attr( $user->display_name ); ?>" />
				<span class="mt-1 block text-xs text-[var(--color-text-muted)]"><?php esc_html_e( 'Shown in the account section and in product reviews.', 'reta' ); ?></span>
			</p>

			<p class="form-row form-row-wide">
				<label for="account_email"><?php esc_html_e( 'Email address', 'reta' ); ?>&nbsp;<span class="required" aria-hidden="true">*</span></label>
				<input type="email" class="woocommerce-Input woocommerce-Input--email input-text" name="account_email" id="account_email" autocomplete="email" value="<?php echo esc_attr( $user->user_email ); ?>" />
			</p>
		</div>
	</section>

	<!-- Email -->
	<!-- <section class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-700 dark:bg-gray-800 sm:p-8">
		<header class="mb-5 flex items-center gap-3">
			<div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-blue-50 text-blue-600 dark:bg-blue-900/40 dark:text-blue-300">
				<svg class="h-5 w-5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
			</div>
			<div>
				<h3 class="text-base font-semibold text-gray-900 dark:text-white"><?php esc_html_e( 'Email', 'reta' ); ?></h3>
				<p class="text-xs text-gray-500 dark:text-gray-400"><?php esc_html_e( 'Used for order receipts, password resets, and account communication.', 'reta' ); ?></p>
			</div>
		</header>

		<p class="form-row form-row-wide">
			<label for="account_email"><?php esc_html_e( 'Email address', 'reta' ); ?>&nbsp;<span class="required" aria-hidden="true">*</span></label>
			<input type="email" class="woocommerce-Input woocommerce-Input--email input-text" name="account_email" id="account_email" autocomplete="email" value="<?php echo esc_attr( $user->user_email ); ?>" />
		</p>
	</section> -->

	<!-- Password -->
	<section class="rounded-2xl border border-[var(--color-border)] bg-[var(--color-bg-surface)] p-6 shadow-sm sm:p-8">
		<header class="mb-5 flex items-center gap-3">
			<div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-[var(--color-warning-light)] text-[var(--color-warning-dark)] dark:bg-[var(--color-warning-dark)]/40 dark:text-[var(--color-warning-light)]">
				<svg class="h-5 w-5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m0 4h.01M5 11V7a7 7 0 0114 0v4M5 11h14a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2z"/></svg>
			</div>
			<div>
				<h3 class="text-base font-semibold text-[var(--color-text-main)]"><?php esc_html_e( 'Change Password', 'reta' ); ?></h3>
				<p class="text-xs text-[var(--color-text-muted)]"><?php esc_html_e( 'Leave the password fields blank to keep your current one.', 'reta' ); ?></p>
			</div>
		</header>

		<fieldset class="space-y-4">
			<legend class="sr-only"><?php esc_html_e( 'Password change', 'reta' ); ?></legend>

			<p class="form-row form-row-wide">
				<label for="password_current"><?php esc_html_e( 'Current password', 'reta' ); ?> <span class="text-xs font-normal text-[var(--color-text-muted)]">(<?php esc_html_e( 'leave blank to leave unchanged', 'reta' ); ?>)</span></label>
				<input type="password" class="woocommerce-Input woocommerce-Input--password input-text" name="password_current" id="password_current" autocomplete="off" />
			</p>

			<p class="form-row form-row-wide">
				<label for="password_1"><?php esc_html_e( 'New password', 'reta' ); ?> <span class="text-xs font-normal text-[var(--color-text-muted)]">(<?php esc_html_e( 'leave blank to leave unchanged', 'reta' ); ?>)</span></label>
				<input type="password" class="woocommerce-Input woocommerce-Input--password input-text" name="password_1" id="password_1" autocomplete="new-password" />
			</p>

			<p class="form-row form-row-wide">
				<label for="password_2"><?php esc_html_e( 'Confirm new password', 'reta' ); ?></label>
				<input type="password" class="woocommerce-Input woocommerce-Input--password input-text" name="password_2" id="password_2" autocomplete="new-password" />
			</p>
		</fieldset>
	</section>

	<?php do_action( 'woocommerce_edit_account_form' ); ?>

	<!-- Save bar -->
	<div class="sticky bottom-4 z-10 flex flex-col-reverse items-stretch gap-3 rounded-2xl border border-[var(--color-border)] bg-[var(--color-bg-surface)] p-4 shadow-md sm:flex-row sm:items-center sm:justify-end">
		<a href="<?php echo esc_url( wc_get_account_endpoint_url( 'dashboard' ) ); ?>" class="inline-flex items-center justify-center rounded-lg border border-[var(--color-border)] bg-[var(--color-bg-surface)] px-5 py-2.5 text-sm font-medium text-[var(--color-text-main)] hover:bg-[var(--color-bg-body)]">
			<?php esc_html_e( 'Cancel', 'reta' ); ?>
		</a>
		<?php wp_nonce_field( 'save_account_details', 'save-account-details-nonce' ); ?>
		<button type="submit" class="woocommerce-Button button !flex items-center justify-center gap-2 rounded-lg bg-[var(--color-primary-700)] px-5 py-2.5 text-sm font-medium text-white hover:bg-[var(--color-primary-800)] focus:outline-none focus:ring-4 focus:ring-[var(--color-primary-300)] dark:bg-[var(--color-primary-600)] dark:hover:bg-[var(--color-primary-700)]" name="save_account_details" value="<?php esc_attr_e( 'Save changes', 'reta' ); ?>">
			<svg class="h-4 w-4" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
			<?php esc_html_e( 'Save changes', 'reta' ); ?>
		</button>
		<input type="hidden" name="action" value="save_account_details" />
	</div>

	<?php do_action( 'woocommerce_edit_account_form_end' ); ?>
</form>

<?php do_action( 'woocommerce_after_edit_account_form' ); ?>
