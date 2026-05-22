<?php
/**
 * The template for displaying product content within loops
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/content-product.php.
 *
 * HOWEVER, on occasion WooCommerce will need to update template files and you
 * (the theme developer) will need to copy the new files to your theme to
 * maintain compatibility. We try to do this as little as possible, but it does
 * happen. When this occurs the version of the template file will be bumped and
 * the readme will list any important changes.
 *
 * @see     https://woocommerce.com/document/template-structure/
 * @package WooCommerce\Templates
 * @version 9.4.0
 */

defined( 'ABSPATH' ) || exit;

global $product;

// Ensure visibility.
if ( empty( $product ) || ! $product->is_visible() ) {
	return;
}

$product_url = apply_filters( 'woocommerce_loop_product_link', get_the_permalink(), $product );
$image_size = apply_filters( 'single_product_archive_thumbnail_size', 'woocommerce_thumbnail' );
?>
<li <?php wc_product_class( '!w-full !m-0 !p-0 !float-none !block h-full flex flex-col', $product ); ?>>
	<div class="rounded-lg border border-[var(--color-border)] bg-[var(--color-bg-surface)] p-6 shadow-sm h-full flex flex-col">
		<div class="h-56 w-full flex items-center justify-center overflow-hidden">
			<a href="<?php echo esc_url( $product_url ); ?>" class="block w-full h-full">
				<?php echo $product->get_image( $image_size, array( 'class' => 'mx-auto h-full w-full object-contain mix-blend-multiply dark:mix-blend-normal !my-0', 'loading' => 'lazy' ) ); ?>
			</a>
		</div>
		<div class="pt-6 flex flex-col flex-grow">
			<div class="mb-4 flex items-center justify-between gap-4">
				<?php if ( $product->is_on_sale() ) : ?>
					<?php 
						if ( $product->is_type( 'simple' ) || $product->is_type( 'external' ) ) {
							$regular_price  = (float) $product->get_regular_price();
							$sale_price     = (float) $product->get_sale_price();
							if ( $regular_price > 0 ) {
								$percentage = round( ( ( $regular_price - $sale_price ) / $regular_price ) * 100 );
								$sale_text = sprintf( esc_html__( 'Up to %d%% off', 'reta' ), $percentage );
							} else {
								$sale_text = esc_html__( 'Sale', 'reta' );
							}
						} elseif ( $product->is_type( 'variable' ) ) {
							$percentages = array();
							$prices = $product->get_variation_prices();
							foreach( $prices['price'] as $key => $price ) {
								if ( isset( $prices['regular_price'][$key] ) && $prices['regular_price'][$key] > 0 && $prices['regular_price'][$key] !== $price ) {
									$percentages[] = round( ( ( $prices['regular_price'][$key] - $price ) / $prices['regular_price'][$key] ) * 100 );
								}
							}
							if ( ! empty( $percentages ) ) {
								$sale_text = sprintf( esc_html__( 'Up to %d%% off', 'reta' ), max( $percentages ) );
							} else {
								$sale_text = esc_html__( 'Sale', 'reta' );
							}
						} else {
							$sale_text = esc_html__( 'Sale', 'reta' );
						}
					?>
					<span class="me-2 rounded bg-[var(--color-primary-100)] px-2.5 py-0.5 text-xs font-medium text-[var(--color-primary-800)] dark:bg-[var(--color-primary-900)] dark:text-[var(--color-primary-300)]"> <?php echo esc_html( $sale_text ); ?> </span>
				<?php else: ?>
					<div></div>
				<?php endif; ?>

				<div class="flex items-center justify-end gap-1">
					<button type="button" 
							data-quick-look-target="quickLookModal" 
							data-product-id="<?php echo esc_attr( $product->get_id() ); ?>"
							data-tooltip-target="tooltip-quick-look-<?php echo esc_attr( $product->get_id() ); ?>" 
							class="rounded-lg p-2 text-[var(--color-text-muted)] hover:bg-[var(--color-bg-body)] hover:text-[var(--color-text-main)]">
						<span class="sr-only"> Quick look </span>
						<svg class="h-5 w-5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
							<path stroke="currentColor" stroke-width="2" d="M21 12c0 1.2-4.03 6-9 6s-9-4.8-9-6c0-1.2 4.03-6 9-6s9 4.8 9 6Z" />
							<path stroke="currentColor" stroke-width="2" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
						</svg>
					</button>
					<div id="tooltip-quick-look-<?php echo esc_attr( $product->get_id() ); ?>" role="tooltip" class="tooltip invisible absolute z-10 inline-block rounded-lg bg-[var(--color-text-main)] px-3 py-2 text-sm font-medium text-[var(--color-bg-surface)] opacity-0 shadow-sm transition-opacity duration-300" data-popper-placement="top">
						Quick look
						<div class="tooltip-arrow" data-popper-arrow=""></div>
					</div>

					<?php echo reta_wishlist_button(); ?>
					<?php echo reta_share_button(); ?>
				</div>
			</div>

			<a href="<?php echo esc_url( $product_url ); ?>" class="text-lg font-semibold leading-tight text-[var(--color-text-main)] hover:underline">
				<?php echo wp_kses_post( $product->get_name() ); ?>
			</a>

			<!-- <div class="mt-2 flex items-center gap-2">
				<?php
				$rating_count = $product->get_rating_count();
				$average      = $product->get_average_rating();
				$rating       = round( $average );
				?>
				<div class="flex items-center">
					<?php
					for ( $i = 1; $i <= 5; $i++ ) {
						if ( $i <= $rating ) {
							echo '<svg class="h-4 w-4 text-yellow-400" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 24 24"><path d="M13.8 4.2a2 2 0 0 0-3.6 0L8.4 8.4l-4.6.3a2 2 0 0 0-1.1 3.5l3.5 3-1 4.4c-.5 1.7 1.4 3 2.9 2.1l3.9-2.3 3.9 2.3c1.5 1 3.4-.4 3-2.1l-1-4.4 3.4-3a2 2 0 0 0-1.1-3.5l-4.6-.3-1.8-4.2Z" /></svg>';
						} else {
							echo '<svg class="h-4 w-4 text-gray-300 dark:text-gray-600" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 24 24"><path d="M13.8 4.2a2 2 0 0 0-3.6 0L8.4 8.4l-4.6.3a2 2 0 0 0-1.1 3.5l3.5 3-1 4.4c-.5 1.7 1.4 3 2.9 2.1l3.9-2.3 3.9 2.3c1.5 1 3.4-.4 3-2.1l-1-4.4 3.4-3a2 2 0 0 0-1.1-3.5l-4.6-.3-1.8-4.2Z" /></svg>';
						}
					}
					?>
				</div>
				<p class="text-sm font-medium text-[var(--color-text-main)] dark:text-white"><?php echo esc_html( $average ?: '0.0' ); ?></p>
				<p class="text-sm font-medium text-[var(--color-text-muted)]">(<?php echo esc_html( $rating_count ); ?>)</p>
			</div> -->

			<div class="mt-2 flex items-center gap-4">
				<div class="flex items-center gap-2">
					<svg class="h-4 w-4 text-[var(--color-text-muted)]" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
						<path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.56 10.536a2 2 0 0 1 0 2.828l-4.242 4.243a2 2 0 0 1-2.829 0l-4.243-4.243a2 2 0 0 1 0-2.828L9.904 4.88a2 2 0 0 1 1.414-.586h4.243a2 2 0 0 1 2 2v4.243a2 2 0 0 1-.586 1.414l-1.415 1.415ZM12.728 8.05a1.5 1.5 0 1 0-2.121-2.12 1.5 1.5 0 0 0 2.12 2.12Z"/>
					</svg>
					<p class="text-sm font-medium text-[var(--color-text-muted)]">
						<?php 
							$categories = wc_get_product_terms( $product->get_id(), 'product_cat', array( 'fields' => 'names' ) );
							if ( $categories && ! is_wp_error( $categories ) ) {
								echo esc_html( $categories[0] );
							} else {
								echo esc_html__( 'Product', 'reta' );
							}
						?>
					</p>
				</div>
			</div>

			<div class="mt-auto pt-4 flex items-center justify-between gap-4">
				<div class="product-price text-md font-extrabold leading-tight text-[var(--color-text-main)]">
					<?php echo $product->get_price_html(); ?>
				</div>

				<?php
			if ( $product->is_type( 'simple' ) && $product->is_purchasable() && $product->is_in_stock() ) {
				echo sprintf(
					'<a href="%s" data-quantity="1" data-product_id="%s" data-product_sku="%s" class="product_type_simple add_to_cart_button ajax_add_to_cart !m-0 !inline-flex items-center justify-center gap-2 shrink-0 rounded-lg bg-[var(--color-primary-700)] text-[var(--color-primary-50)] px-4 py-2.5 text-sm font-medium hover:bg-[var(--color-primary-800)] focus:outline-none focus:ring-4 focus:ring-[var(--color-primary-100)] transition-colors" aria-label="%s"><svg class="h-5 w-5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24"><path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4h1.5L8 16m0 0h8m-8 0a2 2 0 1 0 0 4 2 2 0 0 0 0-4Zm8 0a2 2 0 1 0 0 4 2 2 0 0 0 0-4Zm.75-3H7.5M11 7H6.312M17 4v6m-3-3h6" /></svg><span>%s</span></a>',
					esc_url( $product->add_to_cart_url() ),
					esc_attr( $product->get_id() ),
					esc_attr( $product->get_sku() ),
					esc_attr( $product->add_to_cart_description() ),
					esc_html( $product->add_to_cart_text() )
				);
			} else {
				echo sprintf(
					'<a href="%s" class="product_type_%s !m-0 !inline-flex items-center justify-center gap-2 shrink-0 rounded-lg bg-[var(--color-primary-700)] text-[var(--color-primary-50)] px-4 py-2.5 text-sm font-medium hover:bg-[var(--color-primary-800)] focus:outline-none focus:ring-4 focus:ring-[var(--color-primary-100)] transition-colors"><svg class="h-5 w-5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24"><path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4h1.5L8 16m0 0h8m-8 0a2 2 0 1 0 0 4 2 2 0 0 0 0-4Zm8 0a2 2 0 1 0 0 4 2 2 0 0 0 0-4Zm.75-3H7.5M11 7H6.312M17 4v6m-3-3h6" /></svg><span>%s</span></a>',
					esc_url( $product->add_to_cart_url() ),
					esc_attr( $product->get_type() ),
					esc_html( $product->add_to_cart_text() )
				);
			}
			?>
			</div>
		</div>
	</div>
</li>
<?php
// Per-product modals are no longer rendered hidden in the loop. 
// They are now loaded via AJAX into a single global modal.
?>
