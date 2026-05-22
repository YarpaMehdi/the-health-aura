<?php
/**
 * Template Name: Wishlist Page
 */

get_header(); ?>

<div id="primary" class="content-area">
	<main id="main" class="site-main py-10 lg:py-16 bg-body/30 min-h-[60vh]">
		<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
			
			<header class="mb-10 lg:mb-16 text-center">
				<h1 class="text-4xl font-extrabold text-main tracking-tight sm:text-5xl">
					<?php esc_html_e( 'My Wishlist', 'reta' ); ?>
				</h1>
				<p class="mt-4 text-lg text-muted max-w-2xl mx-auto">
					<?php esc_html_e( 'Keep track of the products you love. Add them to your wishlist and buy them whenever you\'re ready.', 'reta' ); ?>
				</p>
			</header>

			<div id="reta-wishlist-content">
				<?php
				$wishlist_items = reta_get_wishlist_items();

				if ( ! empty( $wishlist_items ) ) : ?>
					<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-3 gap-6 lg:gap-8">
						<?php
						foreach ( $wishlist_items as $product_id ) :
							$post = get_post( $product_id );
							if ( ! $post ) continue;
							setup_postdata( $post );
							wc_get_template_part( 'content', 'product' );
						endforeach;
						wp_reset_postdata();
						?>
					</div>
				<?php else : ?>
					<div class="text-center py-20 bg-surface rounded-2xl border border-border/50 shadow-sm">
						<div class="mb-6 inline-flex items-center justify-center w-20 h-20 rounded-full bg-red-50 text-red-500">
							<svg class="w-10 h-10" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
								<path stroke-linecap="round" stroke-linejoin="round" d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12Z" />
							</svg>
						</div>
						<h2 class="text-2xl font-bold text-main mb-2"><?php esc_html_e( 'Your wishlist is empty', 'reta' ); ?></h2>
						<p class="text-muted mb-8"><?php esc_html_e( 'You haven\'t added any products to your wishlist yet.', 'reta' ); ?></p>
						<a href="<?php echo esc_url( wc_get_page_permalink( 'shop' ) ); ?>" class="inline-flex items-center justify-center px-8 py-4 rounded-full bg-primary-600 text-white font-semibold hover:bg-primary-700 shadow-sm transition-all">
							<?php esc_html_e( 'Explore Shop', 'reta' ); ?>
						</a>
					</div>
				<?php endif; ?>
			</div>

		</div>
	</main>
</div>

<?php
get_footer();
