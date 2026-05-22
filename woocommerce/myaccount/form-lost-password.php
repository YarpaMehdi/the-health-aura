<?php
/**
 * Lost password form
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/myaccount/form-lost-password.php.
 *
 * HOWEVER, on occasion WooCommerce will need to update template files and you
 * (the theme developer) will need to copy the new files to your theme to
 * maintain compatibility. We try to do this as little as possible, but it does
 * happen. When this occurs the version of the template file will be bumped and
 * the readme will list any important changes.
 *
 * @see https://woocommerce.com/document/template-structure/
 * @package WooCommerce\Templates
 * @version 9.2.0
 */

defined( 'ABSPATH' ) || exit;

do_action( 'woocommerce_before_lost_password_form' );
?>

<div class="reta-lost-password mx-auto max-w-md">
	<section class="rounded-2xl border border-[var(--color-border)] bg-[var(--color-bg-surface)] p-6 shadow-sm sm:p-8">
		<header class="mb-5 flex items-center gap-3">
			<div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-[var(--color-warning-light)] text-[var(--color-warning-dark)] dark:bg-[var(--color-warning-dark)]/40 dark:text-[var(--color-warning-light)]">
				<svg class="h-5 w-5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"/></svg>
			</div>
			<div>
				<h2 class="text-lg font-semibold text-[var(--color-text-main)] sm:text-xl"><?php esc_html_e( 'Reset your password', 'reta' ); ?></h2>
				<p class="text-sm text-[var(--color-text-muted)]"><?php echo esc_html( apply_filters( 'woocommerce_lost_password_message', __( 'Lost your password? Enter your username or email and we will send you a reset link.', 'reta' ) ) ); ?></p>
			</div>
		</header>

		<form method="post" class="woocommerce-ResetPassword lost_reset_password space-y-4">
			<p class="form-row form-row-wide">
				<label for="user_login"><?php esc_html_e( 'Username or email', 'reta' ); ?>&nbsp;<span class="required" aria-hidden="true">*</span></label>
				<input class="woocommerce-Input woocommerce-Input--text input-text" type="text" name="user_login" id="user_login" autocomplete="username" />
			</p>

			<?php do_action( 'woocommerce_lostpassword_form' ); ?>

			<input type="hidden" name="wc_reset_password" value="true" />
			<?php wp_nonce_field( 'lost_password', 'woocommerce-lost-password-nonce' ); ?>

			<button type="submit" class="woocommerce-Button button inline-flex w-full items-center justify-center gap-2 rounded-lg bg-[var(--color-primary-700)] px-5 py-2.5 text-sm font-medium text-white hover:bg-[var(--color-primary-800)] focus:outline-none focus:ring-4 focus:ring-[var(--color-primary-300)] dark:bg-[var(--color-primary-600)] dark:hover:bg-[var(--color-primary-700)]" value="<?php esc_attr_e( 'Reset password', 'reta' ); ?>">
				<?php esc_html_e( 'Send reset link', 'reta' ); ?>
				<svg class="h-4 w-4" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
			</button>

			<p class="text-center text-sm text-[var(--color-text-muted)]">
				<a href="<?php echo esc_url( wc_get_page_permalink( 'myaccount' ) ); ?>" class="font-medium text-[var(--color-primary-700)] hover:underline dark:text-[var(--color-primary-400)]"><?php esc_html_e( 'Back to login', 'reta' ); ?></a>
			</p>
		</form>
	</section>
</div>

<?php do_action( 'woocommerce_after_lost_password_form' ); ?>
