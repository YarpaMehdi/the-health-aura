<?php
/**
 * The Template for displaying product archives, including the main shop page which is a post type archive
 *
 * @see https://woocommerce.com/document/template-structure/
 * @package WooCommerce\Templates
 * @version 9.4.0
 */

defined( 'ABSPATH' ) || exit;

get_header( 'shop' );

// Current sort
$current_orderby = isset( $_GET['orderby'] ) ? sanitize_text_field( wp_unslash( $_GET['orderby'] ) ) : 'menu_order';
$sort_options = array(
	'menu_order' => 'Default',
	'popularity' => 'Most Popular',
	'date'       => 'Newest',
	'price'      => 'Price: Low to High',
	'price-desc' => 'Price: High to Low',
	'rating'     => 'Top Rated',
);
$sort_label = isset( $sort_options[ $current_orderby ] ) ? $sort_options[ $current_orderby ] : 'Sort';

// Categories — multi-select via ?filter_cat=slug1,slug2
$product_categories = get_terms( array(
	'taxonomy'   => 'product_cat',
	'hide_empty' => true,
	'orderby'    => 'name',
	'order'      => 'ASC',
) );
$active_cat_slugs = reta_get_active_filter_cats();
$active_count     = count( $active_cat_slugs );
$is_all_active    = empty( $active_cat_slugs );
$shop_url         = wc_get_page_permalink( 'shop' );

// "All" link clears filter_cat but preserves orderby.
$all_url = $shop_url;
if ( ! empty( $_GET['orderby'] ) ) {
	$all_url = add_query_arg( 'orderby', sanitize_text_field( wp_unslash( $_GET['orderby'] ) ), $all_url );
}
?>

<section class="bg-[var(--color-bg-body)] py-8 antialiased md:py-12">
	<div class="mx-auto max-w-screen-xl px-4 2xl:px-0">
	
	<!-- Shop Header -->
	<div class="mb-4 items-end justify-between space-y-4 sm:flex sm:space-y-0 md:mb-8">
		<div>
			<nav class="flex" aria-label="Breadcrumb">
				<?php
				woocommerce_breadcrumb( array(
					'wrap_before' => '<ol class="inline-flex items-center space-x-1 md:space-x-2 rtl:space-x-reverse">',
					'wrap_after'  => '</ol>',
					'before'      => '<li class="inline-flex items-center mb-0 text-sm font-medium text-[var(--color-text-muted)] hover:text-[var(--color-primary-600)]">',
					'after'       => '</li>',
					'delimiter'   => '<svg class="mx-1 h-4 w-4 text-[var(--color-text-muted)]/60 rtl:rotate-180" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24"><path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m9 5 7 7-7 7" /></svg>',
				) );
				?>
			</nav>
			<?php if ( apply_filters( 'woocommerce_show_page_title', true ) ) : ?>
				<h2 class="mt-3 text-xl font-semibold text-[var(--color-text-main)] sm:text-2xl"><?php woocommerce_page_title(); ?></h2>
			<?php endif; ?>
			<?php do_action( 'woocommerce_archive_description' ); ?>
		</div>

		<!-- Filter & Sort Buttons -->
		<div class="flex items-center space-x-4">
			<!-- Filters Button -->
			<button data-modal-toggle="filterModal" data-modal-target="filterModal" type="button" class="flex w-full items-center justify-center rounded-lg border border-[var(--color-border)] bg-[var(--color-bg-surface)] px-3 py-2 text-sm font-medium text-[var(--color-text-main)] hover:bg-[var(--color-text-muted)]/5 hover:text-[var(--color-primary-700)] focus:z-10 focus:outline-none focus:ring-4 focus:ring-[var(--color-primary-100)] sm:w-auto">
				<svg class="-ms-0.5 me-2 h-4 w-4" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
					<path stroke="currentColor" stroke-linecap="round" stroke-width="2" d="M18.796 4H5.204a1 1 0 0 0-.753 1.659l5.302 6.058a1 1 0 0 1 .247.659v4.874a.5.5 0 0 0 .2.4l3 2.25a.5.5 0 0 0 .8-.4v-7.124a1 1 0 0 1 .247-.659l5.302-6.059c.566-.646.106-1.658-.753-1.658Z" />
				</svg>
				Filters
				<?php if ( $active_count > 0 ) : ?>
					<span class="ms-1.5 inline-flex h-5 w-5 items-center justify-center rounded-full bg-[var(--color-primary-100)] text-xs font-semibold text-[var(--color-primary-800)] dark:bg-[var(--color-primary-900)] dark:text-[var(--color-primary-300)]"><?php echo esc_html( $active_count ); ?></span>
				<?php endif; ?>
				<svg class="-me-0.5 ms-2 h-4 w-4" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
					<path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m19 9-7 7-7-7" />
				</svg>
			</button>

			<!-- Sort Dropdown -->
			<button id="sortDropdownButton1" data-dropdown-toggle="dropdownSort1" type="button" class="flex w-full items-center justify-center rounded-lg border border-[var(--color-border)] bg-[var(--color-bg-surface)] px-3 py-2 text-sm font-medium text-[var(--color-text-main)] hover:bg-[var(--color-text-muted)]/5 hover:text-[var(--color-primary-700)] focus:z-10 focus:outline-none focus:ring-4 focus:ring-[var(--color-primary-100)] sm:w-auto">
				<svg class="-ms-0.5 me-2 h-4 w-4" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
					<path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 4v16M7 4l3 3M7 4 4 7m9-3h6l-6 6h6m-6.5 10 3.5-7 3.5 7M14 18h4" />
				</svg>
				<?php echo esc_html( $sort_label ); ?>
				<svg class="-me-0.5 ms-2 h-4 w-4" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
					<path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m19 9-7 7-7-7" />
				</svg>
			</button>
			<div id="dropdownSort1" class="z-50 hidden w-48 divide-y divide-[var(--color-border)] rounded-lg bg-[var(--color-bg-surface)] shadow-lg" data-popper-placement="bottom">
				<ul class="p-2 mb-0 text-left text-sm font-medium text-[var(--color-text-muted)]" aria-labelledby="sortDropdownButton1">
					<?php foreach ( $sort_options as $key => $label ) :
						$is_active = ( $current_orderby === $key );
						$sort_url  = add_query_arg( 'orderby', $key );
					?>
					<li>
						<a href="<?php echo esc_url( $sort_url ); ?>" class="sort-link group inline-flex w-full items-center rounded-md px-3 py-2 text-sm transition-colors <?php echo $is_active ? 'bg-[var(--color-primary-50)] text-[var(--color-primary-700)] font-semibold' : 'text-[var(--color-text-muted)] hover:bg-[var(--color-text-muted)]/5 hover:text-[var(--color-text-main)]'; ?>">
							<?php if ( $is_active ) : ?>
								<svg class="me-2 h-4 w-4 flex-shrink-0 text-[var(--color-primary-600)]" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" /></svg>
							<?php endif; ?>
							<?php echo esc_html( $label ); ?>
						</a>
					</li>
					<?php endforeach; ?>
				</ul>
			</div>
		</div>
	</div>

	<!-- Active Filters Bar -->
	<?php if ( ! empty( $active_cat_slugs ) ) : ?>
	<div id="active-filters-bar" class="mb-6 flex flex-wrap items-center gap-2">
		<span class="text-sm text-[var(--color-text-muted)]">Active:</span>
		<?php foreach ( $active_cat_slugs as $active_slug ) :
			$active_term = get_term_by( 'slug', $active_slug, 'product_cat' );
			if ( ! $active_term ) {
				continue;
			}
			$remove_url = reta_toggle_filter_cat_url( $active_slug );
		?>
		<span class="inline-flex items-center gap-1.5 rounded-full bg-[var(--color-primary-100)] px-3 py-1 text-sm font-medium text-[var(--color-primary-800)] dark:bg-[var(--color-primary-900)]/40 dark:text-[var(--color-primary-300)]">
			<?php echo esc_html( $active_term->name ); ?>
			<a href="<?php echo esc_url( $remove_url ); ?>" class="filter-cat-link inline-flex items-center rounded-full hover:bg-[var(--color-primary-200)] dark:hover:bg-[var(--color-primary-800)] p-0.5 transition-colors" aria-label="<?php echo esc_attr( sprintf( __( 'Remove %s filter', 'reta' ), $active_term->name ) ); ?>">
				<svg class="h-3.5 w-3.5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" /></svg>
			</a>
		</span>
		<?php endforeach; ?>
		<?php if ( count( $active_cat_slugs ) > 1 ) : ?>
		<a href="<?php echo esc_url( $all_url ); ?>" class="filter-cat-link text-sm text-[var(--color-text-muted)] underline hover:text-[var(--color-primary-700)]">Clear all</a>
		<?php endif; ?>
	</div>
	<?php endif; ?>

		<div id="shop-loop-container" class="mt-6">
			<?php
			if ( woocommerce_product_loop() ) {
				do_action( 'woocommerce_before_shop_loop' );

				woocommerce_product_loop_start();

				if ( wc_get_loop_prop( 'total' ) ) {
					while ( have_posts() ) {
						the_post();
						do_action( 'woocommerce_shop_loop' );
						wc_get_template_part( 'content', 'product' );
					}
				}

				woocommerce_product_loop_end();

				// Standard pagination — kept for the no-JS fallback. JS hides this and replaces it
				// with the infinite-scroll UI below.
				?>
				<div class="pagination-wrapper mt-8 text-center w-full">
					<?php do_action( 'woocommerce_after_shop_loop' ); ?>
				</div>

				<!-- Infinite-scroll UI: shown by JS, drives load-more / sentinel observer. -->
				<div class="infinite-scroll-area mt-8 hidden flex-col items-center gap-4">
					<div class="infinite-scroll-spinner hidden items-center gap-3 text-sm text-[var(--color-text-muted)]">
						<svg class="h-5 w-5 animate-spin text-[var(--color-primary-600)]" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
							<circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
							<path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 0 1 8-8v4a4 4 0 0 0-4 4H4z"></path>
						</svg>
						<span>Loading more products…</span>
					</div>
					<!-- <button type="button" class="load-more-btn inline-flex items-center justify-center rounded-lg border border-[var(--color-border)] bg-[var(--color-bg-surface)] px-6 py-2.5 text-sm font-medium text-[var(--color-text-main)] hover:bg-[var(--color-text-muted)]/5 hover:text-[var(--color-primary-700)] focus:outline-none focus:ring-4 focus:ring-[var(--color-primary-100)] transition-colors">
						Load more
					</button> -->
					<p class="no-more-products hidden text-sm text-[var(--color-text-muted)]">You've reached the end.</p>
					<div class="infinite-scroll-sentinel h-px w-full" aria-hidden="true"></div>
				</div>
				<div class="sr-only" aria-live="polite" aria-atomic="true" id="infinite-scroll-status"></div>
				<?php
			} else {
				// Custom empty state.
				?>
				<div class="reta-no-products mx-auto max-w-md text-center py-16">
					<svg class="mx-auto h-16 w-16 text-[var(--color-text-muted)]/40 mb-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
						<path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
					</svg>
					<h3 class="text-xl font-semibold text-[var(--color-text-main)] mb-2"><?php esc_html_e( 'No products found', 'reta' ); ?></h3>
					<p class="text-[var(--color-text-muted)] mb-6"><?php esc_html_e( 'Try adjusting your filters or browse all products.', 'reta' ); ?></p>
					<a href="<?php echo esc_url( $shop_url ); ?>" class="filter-cat-link inline-flex items-center justify-center rounded-lg bg-[var(--color-primary-700)] px-5 py-2.5 text-sm font-medium text-white hover:bg-[var(--color-primary-800)] focus:outline-none focus:ring-4 focus:ring-[var(--color-primary-300)] transition-colors">
						<?php esc_html_e( 'View all products', 'reta' ); ?>
					</a>
				</div>
				<?php
			}
			?>
		</div>
	</div>
  
  <!-- Filter Modal -->
  <div id="filterModal" tabindex="-1" aria-hidden="true" class="fixed left-0 right-0 top-0 z-50 hidden h-modal w-full overflow-y-auto overflow-x-hidden p-4 md:inset-0 md:h-full">
    <div class="relative h-full w-full max-w-xl md:h-auto">
      <!-- Modal content -->
      <div class="relative rounded-lg bg-[var(--color-bg-surface)] shadow-xl">
        <!-- Modal header -->
        <div class="flex items-center justify-between rounded-t border-b border-[var(--color-border)] p-4 md:p-5">
          <h3 class="text-lg font-semibold text-[var(--color-text-main)]">Filters</h3>
          <button type="button" class="ml-auto inline-flex items-center rounded-lg bg-transparent p-1.5 text-sm text-[var(--color-text-muted)] hover:bg-[var(--color-text-muted)]/5 hover:text-[var(--color-text-main)]" data-modal-toggle="filterModal">
            <svg class="h-5 w-5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
              <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18 17.94 6M18 18 6.06 6" />
            </svg>
            <span class="sr-only">Close modal</span>
          </button>
        </div>

        <!-- Modal body -->
        <div id="filterModalBody" class="p-4 md:p-5">

          <!-- Category Filter -->
          <div class="mb-6">
            <h4 class="mb-3 flex items-center text-sm font-semibold uppercase tracking-wider text-[var(--color-text-muted)]">
              <svg class="me-2 h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6A2.25 2.25 0 0 1 6 3.75h2.25A2.25 2.25 0 0 1 10.5 6v2.25a2.25 2.25 0 0 1-2.25 2.25H6a2.25 2.25 0 0 1-2.25-2.25V6ZM3.75 15.75A2.25 2.25 0 0 1 6 13.5h2.25a2.25 2.25 0 0 1 2.25 2.25V18a2.25 2.25 0 0 1-2.25 2.25H6A2.25 2.25 0 0 1 3.75 18v-2.25ZM13.5 6a2.25 2.25 0 0 1 2.25-2.25H18A2.25 2.25 0 0 1 20.25 6v2.25A2.25 2.25 0 0 1 18 10.5h-2.25a2.25 2.25 0 0 1-2.25-2.25V6ZM13.5 15.75a2.25 2.25 0 0 1 2.25-2.25H18a2.25 2.25 0 0 1 2.25 2.25V18A2.25 2.25 0 0 1 18 20.25h-2.25a2.25 2.25 0 0 1-2.25-2.25v-2.25Z" /></svg>
              Categories
            </h4>
            <div class="grid grid-cols-2 gap-2 md:grid-cols-3">
              <?php if ( $product_categories && ! is_wp_error( $product_categories ) ) : ?>
                <!-- All Products -->
                <a href="<?php echo esc_url( $all_url ); ?>" class="filter-cat-link flex items-center justify-between rounded-lg border px-3 py-2.5 text-sm font-medium transition-all duration-200 <?php echo $is_all_active ? 'border-[var(--color-primary-500)] bg-[var(--color-primary-50)] text-[var(--color-primary-700)]' : 'border border-[var(--color-border)] bg-[var(--color-bg-surface)] text-[var(--color-text-main)] hover:border-[var(--color-primary-300)] hover:bg-[var(--color-text-muted)]/5'; ?>"<?php echo $is_all_active ? ' aria-current="true"' : ''; ?>>
                  <span class="inline-flex items-center gap-1.5">
                    <?php if ( $is_all_active ) : ?>
                      <svg class="h-4 w-4 flex-shrink-0 text-[var(--color-primary-600)]" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" /></svg>
                    <?php endif; ?>
                    All
                  </span>
                  <span class="ml-1 rounded-full bg-[var(--color-bg-body)] px-2 py-0.5 text-xs text-[var(--color-text-muted)]"><?php echo esc_html( wp_count_posts( 'product' )->publish ); ?></span>
                </a>

                <?php foreach ( $product_categories as $cat ) :
                  if ( $cat->parent !== 0 ) continue; // Only show top-level categories
                  $is_active  = in_array( $cat->slug, $active_cat_slugs, true );
                  $toggle_url = reta_toggle_filter_cat_url( $cat->slug );
                ?>
                <a href="<?php echo esc_url( $toggle_url ); ?>" class="filter-cat-link flex items-center justify-between rounded-lg border px-3 py-2.5 text-sm font-medium transition-all duration-200 <?php echo $is_active ? 'border-[var(--color-primary-500)] bg-[var(--color-primary-50)] text-[var(--color-primary-700)]' : 'border border-[var(--color-border)] bg-[var(--color-bg-surface)] text-[var(--color-text-main)] hover:border-[var(--color-primary-300)] hover:bg-[var(--color-text-muted)]/5'; ?>" aria-pressed="<?php echo $is_active ? 'true' : 'false'; ?>">
                  <span class="inline-flex items-center gap-1.5">
                    <?php if ( $is_active ) : ?>
                      <svg class="h-4 w-4 flex-shrink-0 text-[var(--color-primary-600)]" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" /></svg>
                    <?php endif; ?>
                    <?php echo esc_html( $cat->name ); ?>
                  </span>
                  <span class="ml-1 rounded-full bg-[var(--color-bg-body)] px-2 py-0.5 text-xs text-[var(--color-text-muted)]"><?php echo esc_html( $cat->count ); ?></span>
                </a>
                <?php endforeach; ?>
              <?php endif; ?>
            </div>
          </div>

          <!-- Sort Options in Filter Modal -->
          <div>
            <h4 class="mb-3 flex items-center text-sm font-semibold uppercase tracking-wider text-[var(--color-text-muted)]">
              <svg class="me-2 h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M3 7.5 7.5 3m0 0L12 7.5M7.5 3v13.5m13.5 0L16.5 21m0 0L12 16.5m4.5 4.5V7.5" /></svg>
              Sort By
            </h4>
            <div class="grid grid-cols-2 gap-2">
              <?php foreach ( $sort_options as $key => $label ) :
                $is_active = ( $current_orderby === $key );
                $sort_url  = add_query_arg( 'orderby', $key );
              ?>
              <a href="<?php echo esc_url( $sort_url ); ?>" class="sort-link flex items-center rounded-lg border px-3 py-2.5 text-sm font-medium transition-all duration-200 <?php echo $is_active ? 'border-[var(--color-primary-500)] bg-[var(--color-primary-50)] text-[var(--color-primary-700)]' : 'border border-[var(--color-border)] bg-[var(--color-bg-surface)] text-[var(--color-text-main)] hover:border-[var(--color-primary-300)] hover:bg-[var(--color-text-muted)]/5'; ?>">
                <?php if ( $is_active ) : ?>
                  <svg class="me-2 h-4 w-4 flex-shrink-0 text-[var(--color-primary-600)]" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" /></svg>
                <?php endif; ?>
                <?php echo esc_html( $label ); ?>
              </a>
              <?php endforeach; ?>
            </div>
          </div>

        </div>

        <!-- Modal footer -->
        <div class="flex items-center justify-between rounded-b border-t border-[var(--color-border)] p-4 md:p-5">
          <span class="text-sm text-[var(--color-text-muted)]">
            <?php
            $total = wc_get_loop_prop( 'total' );
            if ( $total === null || $total === false ) {
                $total = wp_count_posts( 'product' )->publish;
            }
            printf( esc_html__( 'Showing %s products', 'reta' ), '<strong>' . esc_html( $total ) . '</strong>' );
            ?>
          </span>
          <a href="<?php echo esc_url( $shop_url ); ?>" class="rounded-lg border border-[var(--color-border)] bg-[var(--color-bg-surface)] px-5 py-2.5 text-sm font-medium text-[var(--color-text-main)] hover:bg-[var(--color-text-muted)]/5 hover:text-[var(--color-primary-700)] focus:z-10 focus:outline-none focus:ring-4 focus:ring-[var(--color-primary-100)] transition-colors">Reset All</a>
        </div>
      </div>
    </div>
  </div>
</section>

<?php
get_footer( 'shop' );
