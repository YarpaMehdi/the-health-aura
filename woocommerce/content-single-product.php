<?php
/**
 * The template for displaying product content in the single-product.php template
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/content-single-product.php.
 *
 * HOWEVER, on occasion WooCommerce will need to update template files and you
 * (the theme developer) will need to copy the new files to your theme to
 * maintain compatibility. We try to do this as little as possible, but it does
 * happen. When this occurs the version of the template file will be bumped and
 * the readme will list any important changes.
 *
 * @see     https://woocommerce.com/document/template-structure/
 * @package WooCommerce\Templates
 * @version 3.6.0
 */

defined( 'ABSPATH' ) || exit;

global $product;

if ( empty( $product ) || ! $product->is_visible() ) {
	return;
}

// Build category trail (max 2 levels) for the breadcrumb-style label.
$category_terms = wc_get_product_terms( $product->get_id(), 'product_cat', array( 'fields' => 'all' ) );
$category_trail = array();
if ( $category_terms && ! is_wp_error( $category_terms ) ) {
	foreach ( array_slice( $category_terms, 0, 2 ) as $term ) {
		$category_trail[] = array(
			'name' => $term->name,
			'url'  => get_term_link( $term ),
		);
	}
}

// Compose the gallery: featured image first, then gallery images.
$gallery_image_ids = $product->get_gallery_image_ids();
$main_image_id     = $product->get_image_id();
$all_image_ids     = array_filter( array_merge( array( $main_image_id ), $gallery_image_ids ) );
?>

<!-- 1. Main Product Section (Gallery + Purchase Info) -->
<section class="py-10 lg:py-16 antialiased">
	<div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
		<?php do_action( 'woocommerce_before_single_product' ); ?>

		<div id="product-<?php the_ID(); ?>" <?php wc_product_class( 'grid grid-cols-1 items-start lg:grid-cols-2 gap-8 lg:gap-16', $product ); ?>>
			
			<!-- Gallery (left) -->
			<?php if ( ! empty( $all_image_ids ) ) : ?>
			<div class="reta-product-gallery">
				<!-- Main slider -->
				<div class="relative group">
					<div class="swiper product-prev mb-4 rounded-2xl overflow-hidden bg-[var(--color-bg-body)]/60">
						<div class="swiper-wrapper">
							<?php foreach ( $all_image_ids as $image_id ) : ?>
								<div class="swiper-slide flex items-center justify-center">
									<?php
									echo wp_get_attachment_image(
										$image_id,
										'large',
										false,
										array(
											'class' => 'mx-auto object-cover w-full h-auto max-h-[520px]',
											'loading' => 'lazy',
										)
									);
									?>
								</div>
							<?php endforeach; ?>
						</div>
						
						<!-- Navigation Arrows -->
						<div class="swiper-button-prev !text-[var(--color-text-main)] !w-10 !h-10 bg-[var(--color-bg-surface)]/80 backdrop-blur-sm rounded-full after:!text-lg opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
						<div class="swiper-button-next !text-[var(--color-text-main)] !w-10 !h-10 bg-[var(--color-bg-surface)]/80 backdrop-blur-sm rounded-full after:!text-lg opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
					</div>
				</div>

				<!-- Thumbnails -->
				<?php if ( count( $all_image_ids ) > 1 ) : ?>
				<div class="swiper product-thumb">
					<div class="swiper-wrapper">
						<?php foreach ( $all_image_ids as $image_id ) : ?>
							<div class="swiper-slide cursor-pointer">
								<?php
								echo wp_get_attachment_image(
									$image_id,
									'thumbnail',
									false,
									array(
										'class' => 'rounded-lg w-full h-auto object-cover border-2 border-transparent transition-colors',
										'loading' => 'lazy',
									)
								);
								?>
							</div>
						<?php endforeach; ?>
					</div>
				</div>
				<?php endif; ?>
			</div>
			<?php endif; ?>

			<!-- Details (Right) -->
			<div class="reta-pro-detail w-full flex flex-col justify-center order-last lg:order-none">

				<!-- Category trail -->
				<?php if ( ! empty( $category_trail ) ) : ?>
				<p class="font-medium text-sm text-[var(--color-primary-600)] mb-4">
					<?php
					$links = array();
					foreach ( $category_trail as $crumb ) {
						$links[] = sprintf( '<a href="%s" class="hover:underline">%s</a>', esc_url( $crumb['url'] ), esc_html( $crumb['name'] ) );
					}
					echo wp_kses_post( implode( ' &nbsp;/&nbsp; ', $links ) );
					?>
				</p>
				<?php endif; ?>

				<h1 class="mb-2 font-bold text-3xl leading-10 text-[var(--color-text-main)]">
					<?php the_title(); ?>
				</h1>

				<?php
				$rating_count   = (int) $product->get_review_count();
				$average        = (float) $product->get_average_rating();
				$is_variable    = $product->is_type( 'variable' );
				$show_top_price = ! $is_variable;
				?>
				<?php if ( $show_top_price || $rating_count > 0 ) : ?>
				<div class="flex flex-col sm:flex-row sm:items-center mb-6">
					<?php if ( $show_top_price ) : ?>
					<div class="font-semibold text-2xl leading-9 text-[var(--color-text-main)] sm:pr-5 sm:border-r border-[var(--color-border)] sm:mr-5">
						<?php echo wp_kses_post( $product->get_price_html() ); ?>
					</div>
					<?php endif; ?>
					<?php if ( $rating_count > 0 ) :
						$rating = round( $average );
					?>
					<div class="flex items-center gap-2 mt-2 sm:mt-0">
						<div class="flex items-center gap-0.5" aria-label="<?php echo esc_attr( sprintf( __( '%s out of 5 stars', 'reta' ), $average ) ); ?>">
							<?php for ( $i = 1; $i <= 5; $i++ ) : ?>
								<svg class="w-5 h-5 <?php echo $i <= $rating ? 'text-yellow-400' : 'text-[var(--color-text-muted)]/40'; ?>" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
									<path d="M9.10326 2.31699C9.47008 1.57374 10.5299 1.57374 10.8967 2.31699L12.7063 5.98347C12.8519 6.27862 13.1335 6.48319 13.4592 6.53051L17.5054 7.11846C18.3256 7.23765 18.6531 8.24562 18.0596 8.82416L15.1318 11.6781C14.8961 11.9079 14.7885 12.2389 14.8442 12.5632L15.5353 16.5931C15.6754 17.41 14.818 18.033 14.0844 17.6473L10.4653 15.7446C10.174 15.5915 9.82598 15.5915 9.53466 15.7446L5.91562 17.6473C5.18199 18.033 4.32456 17.41 4.46467 16.5931L5.15585 12.5632C5.21148 12.2389 5.10393 11.9079 4.86825 11.6781L1.94038 8.82416C1.34687 8.24562 1.67438 7.23765 2.4946 7.11846L6.54081 6.53051C6.86652 6.48319 7.14808 6.27862 7.29374 5.98347L9.10326 2.31699Z" />
								</svg>
							<?php endfor; ?>
						</div>
						<span class="text-sm text-[var(--color-text-muted)]">
							<?php
							printf(
								esc_html( _n( '%s review', '%s reviews', $rating_count, 'reta' ) ),
								esc_html( number_format_i18n( $rating_count ) )
							);
							?>
						</span>
					</div>
					<?php endif; ?>
				</div>
				<?php endif; ?>

				<?php
				$short_description = $product->get_short_description() ? $product->get_short_description() : wp_trim_words( $product->get_description(), 35 );
				if ( $short_description ) :
				?>
				<div class="text-[var(--color-text-muted)] text-base mb-8 leading-relaxed">
					<?php echo wp_kses_post( wpautop( $short_description ) ); ?>
				</div>
				<?php endif; ?>

				<div class="reta-product-form">
					<?php woocommerce_template_single_add_to_cart(); ?>
				</div>

				<div class="reta-action-row mt-4 flex items-center gap-3">
					<?php echo reta_wishlist_button( null, 'p-4 rounded-full bg-[var(--color-primary-50)] hover:bg-[var(--color-primary-100)]' ); ?>
					<?php echo reta_share_button( null, 'p-4 rounded-full bg-[var(--color-primary-50)] hover:bg-[var(--color-primary-100)]' ); ?>
					<button type="button" class="reta-buy-now flex-1 px-5 py-4 rounded-full bg-[var(--color-primary-600)] text-white font-semibold text-lg shadow-sm hover:bg-[var(--color-primary-700)] hover:shadow-[var(--color-primary-400)] transition-all">
						<?php esc_html_e( 'Buy Now', 'reta' ); ?>
					</button>
				</div>
			</div>
		</div>
	</div>
</section>

<!-- 2. Product Information Tabs Section -->
<?php
$custom_tabs = reta_get_custom_product_tabs( get_the_ID() );
if ( ! empty( $custom_tabs ) ) :
?>
<section class="bg-[var(--color-bg-body)]/30 py-8 lg:py-12">
	<div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

		<!-- Desktop Tabs (Visible on md+) -->
		<div class="hidden md:block">
			<div class="border-b border-[var(--color-border)] mb-12">
				<ul class="flex flex-wrap -mb-px text-xs font-bold uppercase tracking-widest text-center" id="product-tabs" data-tabs-toggle="#product-tabs-content" role="tablist">
					<?php foreach ( $custom_tabs as $index => $tab ) : ?>
					<li class="me-12" role="presentation">
						<button class="inline-block pb-5 border-b-2 border-transparent transition-all duration-300 text-[var(--color-text-muted)] hover:text-[var(--color-text-main)] aria-selected:border-[var(--color-primary-600)] aria-selected:text-[var(--color-text-main)]" 
							id="tab-<?php echo esc_attr( $index ); ?>" 
							data-tabs-target="#content-<?php echo esc_attr( $index ); ?>" 
							type="button" role="tab" 
							aria-controls="content-<?php echo esc_attr( $index ); ?>" 
							aria-selected="<?php echo 0 === $index ? 'true' : 'false'; ?>">
							<?php echo esc_html( $tab['title'] ); ?>
						</button>
					</li>
					<?php endforeach; ?>
				</ul>
			</div>
			<div id="product-tabs-content">
				<?php foreach ( $custom_tabs as $index => $tab ) : ?>
				<div class="hidden animate-fade-in" id="content-<?php echo esc_attr( $index ); ?>" role="tabpanel" aria-labelledby="tab-<?php echo esc_attr( $index ); ?>">
					<div class="prose prose-lg prose-blue max-w-none leading-relaxed text-[var(--color-text-muted)]">
						<?php echo wp_kses_post( apply_filters( 'the_content', $tab['content'] ) ); ?>
					</div>
				</div>
				<?php endforeach; ?>
			</div>
		</div>

		<!-- Mobile Accordion (Visible on <md) -->
		<div class="md:hidden divide-y divide-[var(--color-border)]" id="product-accordion" data-accordion="collapse" data-active-classes="text-[var(--color-primary-600)]" data-inactive-classes="text-[var(--color-text-main)]">
			<?php foreach ( $custom_tabs as $index => $tab ) : ?>
			<div class="py-2">
				<h2 id="accordion-heading-<?php echo esc_attr( $index ); ?>">
					<button type="button" class="flex items-center justify-between w-full py-5 font-bold text-lg transition-all gap-3" data-accordion-target="#accordion-body-<?php echo esc_attr( $index ); ?>" aria-expanded="<?php echo 0 === $index ? 'true' : 'false'; ?>" aria-controls="accordion-body-<?php echo esc_attr( $index ); ?>">
						<span><?php echo esc_html( $tab['title'] ); ?></span>
						<span class="w-8 h-8 rounded-full bg-[var(--color-bg-body)] flex items-center justify-center transition-transform duration-300" data-accordion-icon>
							<svg class="w-3 h-3" fill="none" viewBox="0 0 10 6" xmlns="http://www.w3.org/2000/svg">
								<path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 1 5 5 1 1"/>
							</svg>
						</span>
					</button>
				</h2>
				<div id="accordion-body-<?php echo esc_attr( $index ); ?>" class="hidden" aria-labelledby="accordion-heading-<?php echo esc_attr( $index ); ?>">
					<div class="pb-8 pt-2">
						<div class="prose prose-blue max-w-none text-[var(--color-text-muted)]">
							<?php echo wp_kses_post( apply_filters( 'the_content', $tab['content'] ) ); ?>
						</div>
					</div>
				</div>
			</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>
<?php endif; ?>

<!-- 3. Related Products Carousel Section -->
<section class="py-6 lg:py-10 bg-[var(--color-bg-body)]/30">
	<div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
		<?php reta_render_related_products_carousel(); ?>
		<?php do_action( 'woocommerce_after_single_product' ); ?>
	</div>
</section>
