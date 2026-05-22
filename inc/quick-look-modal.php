<?php
/**
 * Global Quick Look Modal Logic
 *
 * @package Reta
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Render the single global quick look modal shell in the footer.
 */
add_action( 'wp_footer', function() {
	?>
	<!-- Global Quick Look Modal -->
	<div id="quickLookModal" tabindex="-1" aria-hidden="true" class="fixed inset-0 z-[100] hidden w-full p-4 overflow-x-hidden overflow-y-auto h-full">
		<div class="relative w-full max-w-4xl mx-auto my-4 md:my-10">
			<!-- Modal content -->
			<div class="relative bg-[var(--color-bg-surface)] rounded-lg shadow-xl overflow-hidden min-h-[400px]">
				<!-- Modal header -->
				<button type="button" class="absolute top-4 right-4 text-[var(--color-text-muted)] bg-transparent hover:bg-[var(--color-bg-body)] hover:text-[var(--color-text-main)] rounded-lg text-sm w-8 h-8 ml-auto inline-flex justify-center items-center z-10" data-quick-look-hide="quickLookModal">
					<svg class="w-3 h-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 14 14">
						<path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6"/>
					</svg>
					<span class="sr-only">Close modal</span>
				</button>
				
				<!-- Modal content container -->
				<div id="quickLookModalContent" class="transition-opacity duration-300">
					<!-- AJAX content will be injected here -->
				</div>

				<!-- Loading spinner -->
				<div id="quickLookModalLoader" class="absolute inset-0 flex items-center justify-center bg-[var(--color-bg-surface)]/80 z-20 hidden">
					<div class="inline-block h-8 w-8 animate-spin rounded-full border-4 border-solid border-[var(--color-primary-600)] border-r-transparent align-[-0.125em] motion-reduce:animate-[spin_1.5s_linear_infinite]" role="status">
						<span class="!absolute !-m-px !h-px !w-px !overflow-hidden !whitespace-nowrap !border-0 !p-0 ![clip:rect(0,0,0,0)]">Loading...</span>
					</div>
				</div>
			</div>
		</div>
	</div>
	<?php
}, 100 );

/**
 * AJAX handler for fetching product quick look content.
 */
add_action( 'wp_ajax_reta_get_product_quick_look', 'reta_get_product_quick_look' );
add_action( 'wp_ajax_nopriv_reta_get_product_quick_look', 'reta_get_product_quick_look' );

function reta_get_product_quick_look() {
	if ( ! isset( $_GET['product_id'] ) ) {
		wp_send_json_error( 'Missing product ID' );
	}

	$product_id = absint( $_GET['product_id'] );
	$product = wc_get_product( $product_id );

	if ( ! $product ) {
		wp_send_json_error( 'Product not found' );
	}

	ob_start();
	
	$product_url = apply_filters( 'woocommerce_loop_product_link', get_the_permalink( $product_id ), $product );
	?>
	<div class="p-6 md:p-10">
		<div class="grid grid-cols-1 md:grid-cols-2 gap-8 md:gap-12">
			<!-- Image Gallery -->
			<div class="flex flex-col gap-3">
				<?php
				$attachment_ids = $product->get_gallery_image_ids();
				$all_images = array();
				$slider_id = 'ql-slider-' . $product->get_id();
				
				// Add featured image first
				if ( $product->get_image_id() ) {
					$all_images[] = $product->get_image_id();
				}
				
				// Add gallery images
				if ( $attachment_ids ) {
					$all_images = array_merge($all_images, $attachment_ids);
				}
				?>
				<!-- Main Image -->
				<div class="bg-[var(--color-bg-body)] rounded-lg p-6 relative group overflow-hidden flex items-center justify-center min-h-[300px]">
					<?php if ( count($all_images) <= 1 ) {
						echo $product->get_image( 'woocommerce_single', array( 'class' => 'max-w-full h-auto object-contain max-h-80 mix-blend-multiply dark:mix-blend-normal' ) );
					} else { ?>
						<div id="<?php echo esc_attr($slider_id); ?>" class="flex overflow-x-hidden snap-x snap-mandatory scroll-smooth scrollbar-hide w-full items-center">
							<?php foreach ( $all_images as $image_id ) { ?>
								<div class="w-full flex-shrink-0 snap-center flex justify-center items-center">
									<?php echo wp_get_attachment_image( $image_id, 'woocommerce_single', false, array( 'class' => 'max-w-full h-auto object-contain max-h-80 mix-blend-multiply dark:mix-blend-normal select-none pointer-events-none' ) ); ?>
								</div>
							<?php } ?>
						</div>
						<!-- Prev / Next Arrows -->
						<button type="button" class="absolute top-1/2 left-2 -translate-y-1/2 flex items-center justify-center w-9 h-9 rounded-full bg-[var(--color-bg-surface)]/80 text-[var(--color-text-main)] shadow hover:bg-[var(--color-bg-surface)] focus:outline-none transition-opacity opacity-0 group-hover:opacity-100" onclick="document.getElementById('<?php echo esc_attr($slider_id); ?>').scrollBy({left:-document.getElementById('<?php echo esc_attr($slider_id); ?>').clientWidth,behavior:'smooth'})">
							<svg class="w-4 h-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 14 10"><path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 5H1m0 0 4 4M1 5l4-4"/></svg>
						</button>
						<button type="button" class="absolute top-1/2 right-2 -translate-y-1/2 flex items-center justify-center w-9 h-9 rounded-full bg-[var(--color-bg-surface)]/80 text-[var(--color-text-main)] shadow hover:bg-[var(--color-bg-surface)] focus:outline-none transition-opacity opacity-0 group-hover:opacity-100" onclick="document.getElementById('<?php echo esc_attr($slider_id); ?>').scrollBy({left:document.getElementById('<?php echo esc_attr($slider_id); ?>').clientWidth,behavior:'smooth'})">
							<svg class="w-4 h-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 14 10"><path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M1 5h12m0 0L9 1m4 4L9 9"/></svg>
						</button>
					<?php } ?>
				</div>

				<?php if ( count($all_images) > 1 ) : ?>
				<!-- Thumbnails -->
				<div class="flex gap-2 overflow-x-hidden scrollbar-hide">
					<?php foreach ( $all_images as $index => $image_id ) : ?>
						<button type="button" class="flex-shrink-0 w-16 h-16 rounded-lg overflow-hidden border-2 border-transparent hover:border-[var(--color-primary-400)] focus:border-[var(--color-primary-500)] focus:outline-none transition-all duration-200 bg-[var(--color-bg-body)] gallery-thumb <?php echo $index === 0 ? 'border-[var(--color-primary-500)] ring-1 ring-[var(--color-primary-300)]' : ''; ?>" onclick="document.getElementById('<?php echo esc_attr($slider_id); ?>').scrollTo({left:<?php echo $index; ?>*document.getElementById('<?php echo esc_attr($slider_id); ?>').clientWidth,behavior:'smooth'})">
							<?php echo wp_get_attachment_image( $image_id, 'thumbnail', false, array( 'class' => 'w-full h-full object-cover' ) ); ?>
						</button>
					<?php endforeach; ?>
				</div>
				<?php endif; ?>
			</div>
			<!-- Details -->
			<div class="flex flex-col text-left">
				<h3 class="text-3xl font-bold text-[var(--color-text-main)] mb-2"><?php echo wp_kses_post( $product->get_name() ); ?></h3>
				<div class="text-2xl font-normal text-[var(--color-text-main)] mb-4"><?php echo $product->get_price_html(); ?></div>
				
				<!-- Rating -->
				<div class="flex items-center mb-6">
					<div class="flex items-center space-x-1 text-[var(--color-text-muted)]">
						<!-- Render stars based on rating -->
						<?php
						$rating = round( $product->get_average_rating() );
						for ( $i = 1; $i <= 5; $i++ ) {
							if ( $i <= $rating ) {
								echo '<svg class="w-5 h-5 text-yellow-400" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 24 24"><path d="M13.8 4.2a2 2 0 0 0-3.6 0L8.4 8.4l-4.6.3a2 2 0 0 0-1.1 3.5l3.5 3-1 4.4c-.5 1.7 1.4 3 2.9 2.1l3.9-2.3 3.9 2.3c1.5 1 3.4-.4 3-2.1l-1-4.4 3.4-3a2 2 0 0 0-1.1-3.5l-4.6-.3-1.8-4.2Z" /></svg>';
							} else {
								echo '<svg class="w-5 h-5 text-gray-300 dark:text-gray-600" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 24 24"><path d="M13.8 4.2a2 2 0 0 0-3.6 0L8.4 8.4l-4.6.3a2 2 0 0 0-1.1 3.5l3.5 3-1 4.4c-.5 1.7 1.4 3 2.9 2.1l3.9-2.3 3.9 2.3c1.5 1 3.4-.4 3-2.1l-1-4.4 3.4-3a2 2 0 0 0-1.1-3.5l-4.6-.3-1.8-4.2Z" /></svg>';
							}
						}
						?>
					</div>
				</div>

				<div class="text-[var(--color-text-muted)] text-base mb-8 leading-relaxed">
					<?php echo apply_filters( 'woocommerce_short_description', $product->get_short_description() ? $product->get_short_description() : wp_trim_words( $product->get_description(), 30 ) ); ?>
				</div>

				<div class="mt-auto quick-look-add-to-cart reta-product-form">
					<?php
					// Temporarily set global post/product to this product so single templates work
					global $post, $product;
					$original_post = $post;
					$original_product = $product;
					
					$post = get_post( $product_id );
					$product = wc_get_product( $product_id );
					setup_postdata( $post );

					// Output the actual single product add to cart form (handles variations)
					woocommerce_template_single_add_to_cart();

					// Restore globals
					$post = $original_post;
					$product = $original_product;
					if ( $post ) {
						setup_postdata( $post );
					} else {
						wp_reset_postdata();
					}
					?>
					
					<div class="mt-4 text-center">
						<a href="<?php echo esc_url( $product_url ); ?>" class="text-sm font-medium text-[var(--color-primary-600)] hover:text-[var(--color-primary-800)] hover:underline">View full details</a>
					</div>
				</div>
			</div>
		</div>
	</div>
	<?php
	$html = ob_get_clean();
	wp_send_json_success( $html );
}
