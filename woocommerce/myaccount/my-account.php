<?php
/**
 * My Account wrapper (Reta — modern dashboard layout).
 *
 * Two-column on >= lg: sticky sidebar nav + content. Stacked on smaller
 * widths. The page title + breadcrumb adapts to the current endpoint so
 * Dashboard / Orders / Account details all read correctly.
 *
 * @package Reta
 * @version 3.5.0
 */

defined( 'ABSPATH' ) || exit;

$endpoint   = WC()->query->get_current_endpoint();
$menu_items = wc_get_account_menu_items();
$title      = '' === $endpoint ? __( 'Dashboard', 'reta' ) : ( isset( $menu_items[ $endpoint ] ) ? $menu_items[ $endpoint ] : ucwords( str_replace( '-', ' ', $endpoint ) ) );

if ( 'view-order' === $endpoint && isset( $wp->query_vars['view-order'] ) ) {
	/* translators: %s: order number */
	$title = sprintf( __( 'Order #%s', 'reta' ), absint( $wp->query_vars['view-order'] ) );
}
?>

<section class="bg-[var(--color-bg-body)] py-8 antialiased md:py-12 reta-account">
	<div class="mx-auto max-w-screen-xl px-4 2xl:px-0">

		<!-- Page header / breadcrumb -->
		<div class="mb-6 flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
			<div>
				<nav class="text-sm" aria-label="Breadcrumb">
					<ol class="flex items-center gap-1.5 text-[var(--color-text-muted)]">
						<li><a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="hover:text-[var(--color-primary-700)] dark:hover:text-[var(--color-primary-400)]"><?php esc_html_e( 'Home', 'reta' ); ?></a></li>
						<li aria-hidden="true">
							<svg class="h-3 w-3" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
						</li>
						<li><a href="<?php echo esc_url( wc_get_page_permalink( 'myaccount' ) ); ?>" class="hover:text-[var(--color-primary-700)] dark:hover:text-[var(--color-primary-400)]"><?php esc_html_e( 'My Account', 'reta' ); ?></a></li>
						<?php if ( $endpoint ) : ?>
							<li aria-hidden="true">
								<svg class="h-3 w-3" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
							</li>
							<li class="text-[var(--color-text-main)]"><?php echo esc_html( $title ); ?></li>
						<?php endif; ?>
					</ol>
				</nav>
				<h1 class="mt-1 text-2xl font-bold text-[var(--color-text-main)] sm:text-3xl"><?php echo esc_html( $title ); ?></h1>
			</div>
		</div>

		<?php do_action( 'woocommerce_before_account_navigation' ); ?>

		<div class="grid grid-cols-1 gap-6 lg:grid-cols-[16rem_minmax(0,1fr)]">

			<aside class="reta-account-aside lg:sticky lg:top-24 lg:self-start">
				<?php do_action( 'woocommerce_account_navigation' ); ?>
			</aside>

			<main class="woocommerce-MyAccount-content !w-full min-w-0">
				<?php do_action( 'woocommerce_account_content' ); ?>
			</main>

		</div>
	</div>
</section>
