<?php
/**
 * Empty cart page
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/cart/cart-empty.php.
 *
 * HOWEVER, on occasion WooCommerce will need to update template files and you
 * (the theme developer) will need to copy the new files to your theme to
 * maintain compatibility. We try to do this as little as possible, but it does
 * happen. When this occurs the version of the template file will be bumped and
 * the readme will list any important changes.
 *
 * @see     https://woocommerce.com/document/template-structure/
 * @package WooCommerce\Templates
 * @version 7.0.1
 */

defined( 'ABSPATH' ) || exit;
?>

<div id="reta-cart-page-wrapper">
<section class="bg-body py-8 antialiased md:py-16">
	<div class="mx-auto max-w-screen-xl px-4 2xl:px-0">
		<h2 class="text-xl font-semibold text-main sm:text-2xl"><?php esc_html_e( 'Shopping Cart', 'reta' ); ?></h2>

		<div class="mx-auto mt-8 max-w-lg rounded-lg border border-border bg-surface p-8 text-center shadow-sm sm:p-12">
			<svg class="mx-auto mb-4 h-16 w-16 text-muted/40" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
				<path stroke-linecap="round" stroke-linejoin="round" d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 0 0-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 0 0-16.536-1.84M7.5 14.25 5.106 5.272M6 20.25a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Zm12.75 0a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Z" />
			</svg>
			<h3 class="mb-2 text-lg font-semibold text-main"><?php esc_html_e( 'Your cart is empty', 'reta' ); ?></h3>
			<p class="mb-6 text-sm text-muted"><?php esc_html_e( 'Looks like you haven\'t added anything yet. Browse the shop to find something you like.', 'reta' ); ?></p>
			<a href="<?php echo esc_url( apply_filters( 'woocommerce_return_to_shop_redirect', wc_get_page_permalink( 'shop' ) ) ); ?>" class="inline-flex items-center justify-center rounded-lg bg-primary-700 px-5 py-2.5 text-sm font-medium text-white hover:bg-primary-800 focus:outline-none focus:ring-4 focus:ring-primary-300 transition-colors">
				<?php esc_html_e( 'Continue Shopping', 'reta' ); ?>
			</a>
		</div>
	</div>
</section>
</div>

<?php
// Suppress WC's default "cart-empty" notice — our card above already covers it.
remove_action( 'woocommerce_cart_is_empty', 'wc_empty_cart_message', 10 );

// Still fire the action so other plugins (cross-sells, restore-cart) can hook in.
do_action( 'woocommerce_cart_is_empty' );
