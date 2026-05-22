<?php
/**
 * Login Form
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/myaccount/form-login.php.
 *
 * HOWEVER, on occasion WooCommerce will need to update template files and you
 * (the theme developer) will need to copy the new files to your theme to
 * maintain compatibility. We try to do this as little as possible, but it does
 * happen. When this occurs the version of the template file will be bumped and
 * the readme will list any important changes.
 *
 * @see     https://woocommerce.com/document/template-structure/
 * @package WooCommerce\Templates
 * @version 9.9.0
 */

defined( 'ABSPATH' ) || exit;

do_action( 'woocommerce_before_customer_login_form' );

$registration_enabled = 'yes' === get_option( 'woocommerce_enable_myaccount_registration' );
$grid_class           = $registration_enabled ? 'lg:grid-cols-2' : 'lg:grid-cols-1';
?>

<div class="reta-login mx-auto max-w-xl py-12 lg:py-20">
	<div class="reta-flip-container relative <?php echo $registration_enabled ? 'has-flip' : ''; ?>">
		<div class="reta-flip-inner relative w-full transition-all duration-700">
			
			<!-- Front: Login -->
			<div class="reta-flip-front <?php echo $registration_enabled ? 'is-flippable' : ''; ?>">
				<section class="flex flex-col rounded-2xl border border-[var(--color-border)] bg-[var(--color-bg-surface)] p-6 shadow-xl sm:p-10 h-full">
					<header class="mb-5 flex items-center gap-4">
						<div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-[var(--color-primary-100)] text-[var(--color-primary-600)]">
							<svg class="h-6 w-6" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"/></svg>
						</div>
						<div>
							<h2 class="text-xl font-bold text-[var(--color-text-main)] sm:text-2xl"><?php esc_html_e( 'Welcome back', 'reta' ); ?></h2>
							<p class="text-sm text-[var(--color-text-muted)]"><?php esc_html_e( 'Sign in to access your orders and account.', 'reta' ); ?></p>
						</div>
					</header>

					<form class="woocommerce-form woocommerce-form-login login space-y-6 flex-grow" method="post">
						<?php do_action( 'woocommerce_login_form_start' ); ?>

						<div class="space-y-4">
							<p class="form-row form-row-wide">
								<label class="block mb-2 text-sm font-semibold text-[var(--color-text-main)]" for="username"><?php esc_html_e( 'Username or email address', 'reta' ); ?>&nbsp;<span class="required" aria-hidden="true">*</span></label>
								<input type="text" class="woocommerce-Input woocommerce-Input--text input-text w-full rounded-xl border-[var(--color-border)] focus:border-[var(--color-primary-500)] focus:ring-[var(--color-primary-500)] py-3" name="username" id="username" autocomplete="username" value="<?php echo ( ! empty( $_POST['username'] ) ) ? esc_attr( wp_unslash( $_POST['username'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Missing ?>" />
							</p>

							<p class="form-row form-row-wide">
								<label class="block mb-2 text-sm font-semibold text-[var(--color-text-main)]" for="password"><?php esc_html_e( 'Password', 'reta' ); ?>&nbsp;<span class="required" aria-hidden="true">*</span></label>
								<input class="woocommerce-Input woocommerce-Input--text input-text w-full rounded-xl border-[var(--color-border)] focus:border-[var(--color-primary-500)] focus:ring-[var(--color-primary-500)] py-3" type="password" name="password" id="password" autocomplete="current-password" />
							</p>
						</div>

						<?php do_action( 'woocommerce_login_form' ); ?>

						<div class="flex items-center justify-between">
							<label class="woocommerce-form__label woocommerce-form__label-for-checkbox woocommerce-form-login__rememberme inline-flex items-center gap-2 cursor-pointer group">
								<input class="woocommerce-form__input woocommerce-form__input-checkbox h-4 w-4 rounded border-[var(--color-border)] text-[var(--color-primary-600)] focus:ring-[var(--color-primary-600)]" name="rememberme" type="checkbox" id="rememberme" value="forever" /> 
								<span class="text-sm text-[var(--color-text-muted)] group-hover:text-[var(--color-text-main)] transition-colors"><?php esc_html_e( 'Remember me', 'reta' ); ?></span>
							</label>
							<a href="<?php echo esc_url( wp_lostpassword_url() ); ?>" class="text-sm font-semibold text-[var(--color-primary-600)] hover:text-[var(--color-primary-700)] transition-colors"><?php esc_html_e( 'Forgot password?', 'reta' ); ?></a>
						</div>

						<?php wp_nonce_field( 'woocommerce-login', 'woocommerce-login-nonce' ); ?>

						<div class="pt-2">
							<button type="submit" class="woocommerce-button button woocommerce-form-login__submit !flex w-full h-[56px] items-center justify-center gap-3 rounded-xl bg-[var(--color-text-main)] px-8 text-sm font-bold uppercase tracking-widest text-[var(--color-bg-surface)] hover:bg-[var(--color-primary-700)] transition-all duration-300 shadow-lg shadow-[var(--color-border)]" name="login" value="<?php esc_attr_e( 'Log in', 'reta' ); ?>">
								<svg class="h-4 w-4" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M11 16l-4-4m0 0l4-4m-4 4h14"/></svg>
								<?php esc_html_e( 'Log in', 'reta' ); ?>
							</button>
						</div>

						<?php do_action( 'woocommerce_login_form_end' ); ?>
					</form>

					<?php if ( $registration_enabled ) : ?>
					<div class="text-center border-t border-[var(--color-border)] pt-4">
						<p class="text-sm text-[var(--color-text-muted)]">
							<?php esc_html_e( "Don't have an account?", 'reta' ); ?>
							<button type="button" class="reta-switch-to-register font-bold text-[var(--color-primary-600)] hover:text-[var(--color-primary-700)] transition-colors ml-1 underline underline-offset-4 decoration-[var(--color-primary-200)] hover:decoration-[var(--color-primary-500)]">
								<?php esc_html_e( 'Sign Up', 'reta' ); ?>
							</button>
						</p>
					</div>
					<?php endif; ?>
				</section>
			</div>

			<?php if ( $registration_enabled ) : ?>
			<!-- Back: Register -->
			<div class="reta-flip-back">
				<section class="flex flex-col rounded-2xl border border-[var(--color-border)] bg-[var(--color-bg-surface)] p-6 shadow-xl sm:p-10 h-full">
					<header class="mb-5 flex items-center gap-4">
						<div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-[var(--color-success-light)] text-[var(--color-success)]">
							<svg class="h-6 w-6" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/></svg>
						</div>
						<div>
							<h2 class="text-xl font-bold text-[var(--color-text-main)] sm:text-2xl"><?php esc_html_e( 'Create an account', 'reta' ); ?></h2>
							<p class="text-sm text-[var(--color-text-muted)]"><?php esc_html_e( 'Track orders, save addresses, and check out faster.', 'reta' ); ?></p>
						</div>
					</header>

					<form method="post" class="woocommerce-form woocommerce-form-register register space-y-6 flex-grow" <?php do_action( 'woocommerce_register_form_tag' ); ?>>

						<?php do_action( 'woocommerce_register_form_start' ); ?>

						<div class="space-y-4">
							<?php if ( 'no' === get_option( 'woocommerce_registration_generate_username' ) ) : ?>
								<p class="form-row form-row-wide">
									<label class="block mb-2 text-sm font-semibold text-[var(--color-text-main)]" for="reg_username"><?php esc_html_e( 'Username', 'reta' ); ?>&nbsp;<span class="required" aria-hidden="true">*</span></label>
									<input type="text" class="woocommerce-Input woocommerce-Input--text input-text w-full rounded-xl border-[var(--color-border)] focus:border-[var(--color-primary-500)] focus:ring-[var(--color-primary-500)] py-3" name="username" id="reg_username" autocomplete="username" value="<?php echo ( ! empty( $_POST['username'] ) ) ? esc_attr( wp_unslash( $_POST['username'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Missing ?>" />
								</p>
							<?php endif; ?>

							<p class="form-row form-row-wide">
								<label class="block mb-2 text-sm font-semibold text-[var(--color-text-main)]" for="reg_email"><?php esc_html_e( 'Email address', 'reta' ); ?>&nbsp;<span class="required" aria-hidden="true">*</span></label>
								<input type="email" class="woocommerce-Input woocommerce-Input--text input-text w-full rounded-xl border-[var(--color-border)] focus:border-[var(--color-primary-500)] focus:ring-[var(--color-primary-500)] py-3" name="email" id="reg_email" autocomplete="email" value="<?php echo ( ! empty( $_POST['email'] ) ) ? esc_attr( wp_unslash( $_POST['email'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Missing ?>" />
							</p>

							<?php if ( 'no' === get_option( 'woocommerce_registration_generate_password' ) ) : ?>
								<p class="form-row form-row-wide">
									<label class="block mb-2 text-sm font-semibold text-[var(--color-text-main)]" for="reg_password"><?php esc_html_e( 'Password', 'reta' ); ?>&nbsp;<span class="required" aria-hidden="true">*</span></label>
									<input type="password" class="woocommerce-Input woocommerce-Input--text input-text w-full rounded-xl border-[var(--color-border)] focus:border-[var(--color-primary-500)] focus:ring-[var(--color-primary-500)] py-3" name="password" id="reg_password" autocomplete="new-password" />
								</p>
							<?php else : ?>
								<p class="rounded-xl border border-[var(--color-info-dark)]/20 bg-[var(--color-info-light)] p-4 text-sm text-[var(--color-info-dark)]"><?php esc_html_e( 'A link to set a new password will be sent to your email address.', 'reta' ); ?></p>
							<?php endif; ?>
						</div>

						<?php do_action( 'woocommerce_register_form' ); ?>

						<div class="pt-2">
							<?php wp_nonce_field( 'woocommerce-register', 'woocommerce-register-nonce' ); ?>
							<button type="submit" class="woocommerce-Button woocommerce-button button woocommerce-form-register__submit !flex w-full h-[56px] items-center justify-center gap-3 rounded-xl bg-[var(--color-text-main)] px-8 text-sm font-bold uppercase tracking-widest text-[var(--color-bg-surface)] hover:bg-[var(--color-primary-700)] transition-all duration-300 shadow-lg shadow-[var(--color-border)]" name="register" value="<?php esc_attr_e( 'Create account', 'reta' ); ?>">
								<?php esc_html_e( 'Create account', 'reta' ); ?>
								<svg class="h-4 w-4" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/></svg>
							</button>
						</div>

						<?php do_action( 'woocommerce_register_form_end' ); ?>
					</form>

					<div class="text-center border-t border-[var(--color-border)] pt-4">
						<p class="text-sm text-[var(--color-text-muted)]">
							<?php esc_html_e( "Already have an account?", 'reta' ); ?>
							<button type="button" class="reta-switch-to-login font-bold text-[var(--color-primary-600)] hover:text-[var(--color-primary-700)] transition-colors ml-1 underline underline-offset-4 decoration-[var(--color-primary-200)] hover:decoration-[var(--color-primary-500)]">
								<?php esc_html_e( 'Log in', 'reta' ); ?>
							</button>
						</p>
					</div>
				</section>
			</div>
			<?php endif; ?>
		</div>
	</div>
</div>
</div>

<?php do_action( 'woocommerce_after_customer_login_form' ); ?>
