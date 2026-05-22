<?php
/**
 * Checkout Payment Section
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/checkout/payment.php.
 *
 * HOWEVER, on occasion WooCommerce will need to update template files and you
 * (the theme developer) will need to copy the new files to your theme to
 * maintain compatibility. We try to do this as little as possible, but it does
 * happen. When this occurs the version of the template file will be bumped and
 * the readme will list any important changes.
 *
 * @see     https://woocommerce.com/document/template-structure/
 * @package WooCommerce\Templates
 * @version 9.8.0
 */

defined( 'ABSPATH' ) || exit;

if ( ! is_ajax() ) {
	do_action( 'woocommerce_review_order_before_payment' );
}

$available_gateways = WC()->payment_gateways()->get_available_payment_gateways();
?>

<div id="payment" class="woocommerce-checkout-payment space-y-4 !bg-transparent">
	<h3 class="text-xl font-semibold text-[var(--color-text-main)]"><?php esc_html_e( 'Payment', 'reta' ); ?></h3>

	<?php if ( WC()->cart->needs_payment() ) : ?>
		<?php if ( ! empty( $available_gateways ) ) : ?>
			<ul class="wc_payment_methods payment_methods methods grid grid-cols-1 gap-4 list-none p-0 m-0">
				<?php
				foreach ( $available_gateways as $gateway ) :
					$gateway_id   = $gateway->id;
					$is_chosen    = $gateway->chosen;
					$has_fields   = $gateway->has_fields() || $gateway->get_description();
					$input_id     = 'payment_method_' . $gateway_id;
					$desc_id      = $input_id . '_text';
					$gateway_name = $gateway->get_title();
					$description  = $gateway->get_description();
					?>
					<li class="wc_payment_method payment_method_<?php echo esc_attr( $gateway_id ); ?> rounded-lg border border-[var(--color-border)] bg-[var(--color-bg-body)] p-4 dark:border-[var(--color-border)] dark:bg-[var(--color-bg-surface)]">
						<div class="flex items-start">
							<div class="flex h-5 items-center">
								<input id="<?php echo esc_attr( $input_id ); ?>" type="radio" class="input-radio h-4 w-4 border-[var(--color-border)] bg-[var(--color-bg-surface)] text-[var(--color-primary-600)] focus:ring-2 focus:ring-[var(--color-primary-600)] dark:border-[var(--color-border)] dark:bg-[var(--color-bg-body)] dark:ring-offset-[var(--color-bg-surface)] dark:focus:ring-[var(--color-primary-600)]" name="payment_method" value="<?php echo esc_attr( $gateway_id ); ?>" <?php checked( $is_chosen, true ); ?> aria-describedby="<?php echo esc_attr( $desc_id ); ?>" data-order_button_text="<?php echo esc_attr( $gateway->order_button_text ); ?>" />
							</div>
							<div class="ms-4 text-sm">
								<label for="<?php echo esc_attr( $input_id ); ?>" class="font-medium leading-none text-[var(--color-text-main)] cursor-pointer"><?php echo wp_kses_post( $gateway_name ); ?>
									<?php echo wp_kses_post( $gateway->get_icon() ); ?>
								</label>
								<?php if ( $description ) : ?>
									<p id="<?php echo esc_attr( $desc_id ); ?>" class="mt-1 text-xs font-normal text-[var(--color-text-muted)]"><?php echo wp_kses_post( wpautop( wptexturize( $description ) ) ); ?></p>
								<?php endif; ?>
							</div>
						</div>

						<?php if ( $has_fields || $gateway->has_fields() ) : ?>
							<div class="payment_box payment_method_<?php echo esc_attr( $gateway_id ); ?> mt-4 <?php echo $is_chosen ? '' : 'hidden'; ?>" style="<?php echo $is_chosen ? '' : 'display:none;'; ?>">
								<?php $gateway->payment_fields(); ?>
							</div>
						<?php endif; ?>
					</li>
					<?php
				endforeach;
				?>
			</ul>
		<?php else : ?>
			<div class="rounded-lg border border-[var(--color-warning-dark)]/20 bg-[var(--color-warning-light)] p-4 text-sm text-[var(--color-warning-dark)] dark:border-[var(--color-warning-dark)]/30 dark:bg-[var(--color-warning-dark)]/10 dark:text-[var(--color-warning-light)]">
				<?php
				if ( WC()->customer->get_billing_country() ) {
					esc_html_e( 'Sorry, it seems that there are no available payment methods for your state. Please contact us if you require assistance or wish to make alternate arrangements.', 'woocommerce' );
				} else {
					esc_html_e( 'Please fill in your details above to see available payment methods.', 'woocommerce' );
				}
				?>
			</div>
		<?php endif; ?>
	<?php else : ?>
		<noscript>
			<?php
			/* translators: $1 and $2 opening and closing emphasis tags respectively */
			printf( esc_html__( 'Since your browser does not support JavaScript, or it is disabled, please ensure you click the %1$sUpdate Totals%2$s button before placing your order. You may be charged more than the amount stated above if you fail to do so.', 'woocommerce' ), '<em>', '</em>' );
			?>
			<br/>
			<button type="submit" class="button alt<?php echo esc_attr( wc_wp_theme_get_column_widths_inline_style() ); ?>" name="woocommerce_checkout_update_totals" value="<?php esc_attr_e( 'Update totals', 'woocommerce' ); ?>"><?php esc_html_e( 'Update totals', 'woocommerce' ); ?></button>
		</noscript>
	<?php endif; ?>
</div>
