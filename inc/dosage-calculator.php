<?php
/**
 * Reta Dosage Calculator Shortcode
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register the shortcode [reta_dosage_calculator]
 */
add_shortcode( 'reta_dosage_calculator', 'reta_dosage_calculator_render' );

/**
 * Add custom fields to WooCommerce Product Data tab
 */
add_action( 'woocommerce_product_options_general_product_data', 'reta_add_dosage_fields' );
function reta_add_dosage_fields() {
	echo '<div class="options_group">';
	
	woocommerce_wp_checkbox( array(
		'id'          => '_reta_calc_enabled',
		'label'       => __( 'Enable in Dosage Calculator', 'reta' ),
		'description' => __( 'Check this to show this product in the dosage calculator.', 'reta' )
	) );

	woocommerce_wp_text_input( array(
		'id'          => '_reta_mg_per_klik',
		'label'       => __( 'MG per Klik', 'reta' ),
		'description' => __( 'Example: 0.1666', 'reta' ),
		'type'        => 'number',
		'custom_attributes' => array(
			'step' => 'any',
			'min'  => '0'
		)
	) );

	woocommerce_wp_text_input( array(
		'id'          => '_reta_max_dose',
		'label'       => __( 'Max Dose (mg)', 'reta' ),
		'description' => __( 'Example: 10', 'reta' ),
		'type'        => 'number',
		'custom_attributes' => array(
			'step' => 'any',
			'min'  => '0'
		)
	) );

	woocommerce_wp_checkbox( array(
		'id'          => '_reta_is_recommended',
		'label'       => __( 'Is Recommended', 'reta' ),
		'description' => __( 'Show a recommended notice for this product.', 'reta' )
	) );

	echo '</div>';
}

/**
 * Save custom fields
 */
add_action( 'woocommerce_process_product_meta', 'reta_save_dosage_fields' );
function reta_save_dosage_fields( $post_id ) {
	$calc_enabled = isset( $_POST['_reta_calc_enabled'] ) ? 'yes' : 'no';
	update_post_meta( $post_id, '_reta_calc_enabled', $calc_enabled );

	if ( isset( $_POST['_reta_mg_per_klik'] ) ) {
		update_post_meta( $post_id, '_reta_mg_per_klik', sanitize_text_field( $_POST['_reta_mg_per_klik'] ) );
	}

	if ( isset( $_POST['_reta_max_dose'] ) ) {
		update_post_meta( $post_id, '_reta_max_dose', sanitize_text_field( $_POST['_reta_max_dose'] ) );
	}

	$is_recommended = isset( $_POST['_reta_is_recommended'] ) ? 'yes' : 'no';
	update_post_meta( $post_id, '_reta_is_recommended', $is_recommended );
}

function reta_dosage_calculator_render() {
	// Query WooCommerce products
	$args = array(
		'post_type'      => 'product',
		'posts_per_page' => -1,
		'post_status'    => 'publish',
	);

	$query = new WP_Query( $args );
	$products_data = array();

	if ( $query->have_posts() ) {
		while ( $query->have_posts() ) {
			$query->the_post();
			global $product;
			
			$id = get_the_ID();
			$product = wc_get_product($id);
			if (!$product) continue;


			// Ensure product is variable
			if ( ! $product->is_type('variable') ) {
				continue;
			}

			$variations = $product->get_available_variations();
			if ( empty( $variations ) ) {
				continue;
			}

			$strengths = array();
			foreach ( $variations as $variation_data ) {
				$var_id = $variation_data['variation_id'];
				$var_obj = wc_get_product( $var_id );
				if ( ! $var_obj ) continue;

				// Extract strength from variation attributes or name
				$strength_val = '';
				foreach ( $variation_data['attributes'] as $attr_name => $attr_value ) {
					$attr_name_lower = strtolower( $attr_name );
					if ( 
						strpos( $attr_name_lower, 'strength' ) !== false || 
						strpos( $attr_name_lower, 'dosage' ) !== false || 
						strpos( $attr_name_lower, 'dose' ) !== false ||
						preg_match( '/\d+\s*mg/i', $attr_value )
					) {
						$strength_val = $attr_value;
						break;
					}
				}
				
				if ( empty( $strength_val ) ) {
					$var_name = $var_obj->get_name();
					if ( preg_match( '/(\d+)\s*mg/i', $var_name, $m ) ) {
						$strength_val = $m[1] . 'mg';
					}
				}

				if ( ! empty( $strength_val ) ) {
					if ( preg_match( '/(\d+)/', $strength_val, $m ) ) {
						$val_mg = intval( $m[1] );
						if ( $val_mg > 0 ) {
							$strengths[] = array(
								'id' => $var_id,
								'strength' => $val_mg,
								'price_html' => $var_obj->get_price_html(),
								'img' => get_the_post_thumbnail_url( $var_id, 'medium' ) ?: get_the_post_thumbnail_url( $id, 'medium' ),
							);
						}
					}
				}
			}

			// Skip if no valid strengths found in variations
			if ( empty( $strengths ) ) {
				continue;
			}

			$max_dose = get_post_meta( $id, '_reta_max_dose', true );
			if ( empty( $max_dose ) ) $max_dose = 10;

			$products_data[] = array(
				'id'           => $id,
				'name'         => $product->get_name(),
				'category'     => implode( ', ', wp_get_post_terms( $id, 'product_cat', array( 'fields' => 'names' ) ) ),
				'url'          => get_permalink(),
				'img'          => get_the_post_thumbnail_url( $id, 'medium' ),
				'price_html'   => $product->get_price_html(),
				'max_dose'     => $max_dose,
				'recommended'  => get_post_meta( $id, '_reta_is_recommended', true ) === 'yes',
				'enabled'      => true,
				'strengths'    => $strengths,
			);
		}
		wp_reset_postdata();
	}

	// Localize script with dynamic data
	wp_localize_script( 'reta-dosage-calculator', 'reta_calc_data', array(
		'products' => $products_data
	) );

	ob_start();
	?>
	<div id="reta-dosage-calculator" class="reta-dosage-calculator  mx-auto my-12">
		<?php if ( empty( $products_data ) ) : ?>
			<div class="text-center py-12 bg-surface rounded-2xl border border-border/50">
				<svg class="w-16 h-16 text-muted mx-auto mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4" /></svg>
				<h3 class="text-xl font-bold text-main mb-2"><?php esc_html_e( 'No products found', 'reta' ); ?></h3>
				<p class="text-muted"><?php esc_html_e( 'Please enable some products for the calculator in the WooCommerce product settings.', 'reta' ); ?></p>
			</div>
		<?php else : ?>
			<div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-10 items-start">
				
				<!-- Left Column: Inputs (col-span-7) -->
				<div class="lg:col-span-7 space-y-8 bg-surface rounded-[2rem] border border-border/50 p-6 sm:p-10 shadow-sm">
					<!-- Product Selection -->
					<div class="space-y-3">
						<label class="text-[10px] font-black text-muted uppercase tracking-[0.2em]"><?php esc_html_e( '1. Choose your product', 'reta' ); ?></label>
						<div class="relative" id="reta-calc-product-dropdown">
							<button type="button" class="w-full flex items-center justify-between px-6 py-4.5 rounded-xl bg-body/30 border border-border text-main font-bold transition-all hover:border-primary-500 focus:outline-none focus:ring-2 focus:ring-primary-500/20" id="reta-calc-product-trigger">
								<span id="reta-calc-selected-product-name"><?php esc_html_e( 'Select a Product', 'reta' ); ?></span>
								<svg class="w-4 h-4 transition-transform duration-300" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7" /></svg>
							</button>
							<div class="absolute z-50 w-full mt-2 bg-surface border border-border rounded-2xl shadow-[0_15px_30px_rgba(0,0,0,0.08)] hidden" id="reta-calc-product-options">
								<div class="p-2 space-y-1 max-h-80 overflow-y-auto scrollbar-hide">
									<!-- Options injected via JS -->
								</div>
							</div>
						</div>
					</div>

					<!-- Strength Selection -->
					<div class="space-y-3">
						<div class="flex items-center justify-between">
							<label class="text-[10px] font-black text-muted uppercase tracking-[0.2em]"><?php esc_html_e( '2. Pen Strength', 'reta' ); ?></label>
							<span class="text-[9px] font-bold text-muted bg-muted/10 px-2.5 py-0.5 rounded-full border border-border/50"><?php esc_html_e( 'Pen Capacity: 240 Kliks', 'reta' ); ?></span>
						</div>
						<div class="grid grid-cols-3 gap-2" id="reta-calc-strength-select">
							<!-- Injected dynamically via JS -->
						</div>
					</div>

					<!-- Target Dose & Input Mode -->
					<div class="space-y-4 pt-4 border-t border-border/50">
						<div class="flex items-center justify-between">
							<label class="text-[10px] font-black text-muted uppercase tracking-[0.2em]"><?php esc_html_e( '3. Target Dose', 'reta' ); ?></label>
							<div class="flex p-1 bg-body/50 border border-border/30 rounded-xl w-fit">
								<button type="button" class="calc-mode-btn active" data-mode="mg"><?php esc_html_e( 'MG', 'reta' ); ?></button>
								<button type="button" class="calc-mode-btn" data-mode="kliks"><?php esc_html_e( 'KLIKS', 'reta' ); ?></button>
							</div>
						</div>

						<div class="space-y-4">
							<!-- Input box -->
							<div class="relative flex items-center bg-body/25 border border-border rounded-xl focus-within:border-primary-500 focus-within:ring-2 focus-within:ring-primary-500/20 transition-all px-5 py-4" id="reta-calc-input-wrapper">
								<input type="number" id="reta-calc-main-input" step="0.01" class="w-full bg-transparent border-0 p-0 text-3xl font-extrabold text-main placeholder:text-border focus:outline-none focus:ring-0" placeholder="0.00" style="border: none !important; box-shadow: none !important; outline: none !important; -moz-appearance: textfield;">
								<span class="text-sm font-black text-muted uppercase tracking-widest pl-4 border-l border-border/80" id="reta-calc-input-unit">mg</span>
							</div>
							
							<!-- Quick selects -->
							<div class="flex flex-wrap gap-2" id="reta-calc-quick-select">
								<!-- Injected dynamically via JS -->
							</div>
						</div>
					</div>
				</div>

				<!-- Right Column: Results Card (col-span-5) -->
				<div class="lg:col-span-5 lg:sticky lg:top-28 space-y-6">
					<div class="bg-surface rounded-[2rem] border border-border p-6 sm:p-8 shadow-sm space-y-6">
						<!-- Product Preview -->
						<div class="flex items-center gap-4 pb-5 border-b border-border/50" id="reta-calc-product-preview">
							<div class="w-16 h-16 rounded-xl bg-body/30 p-1.5 flex items-center justify-center overflow-hidden border border-border/80 shrink-0">
								<img src="" alt="" class="w-full h-full object-contain hidden" id="reta-calc-preview-img">
								<div class="text-muted" id="reta-calc-preview-placeholder">
									<svg class="w-8 h-8" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" /></svg>
								</div>
							</div>
							<div class="space-y-1">
								<span class="inline-block px-2 py-0.5 rounded-full bg-primary-50 text-[9px] font-extrabold text-primary-600 uppercase tracking-wider border border-primary-100/50" id="reta-calc-preview-cat"><?php esc_html_e( 'Peptides', 'reta' ); ?></span>
								<h4 class="text-base font-bold text-main leading-tight" id="reta-calc-preview-name"><?php esc_html_e( 'Product Name', 'reta' ); ?></h4>
								<div class="text-sm font-semibold text-main/80" id="reta-calc-preview-price"></div>
							</div>
						</div>

						<!-- Recommended Notice -->
						<div class="p-4 rounded-xl bg-[#F3CB1E]/10 border-l-4 border-[#F3CB1E] hidden transition-all animate-slide-up" id="reta-calc-notice">
							<div class="flex gap-3">
								<svg class="w-5 h-5 text-[#F3CB1E] shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1 15h-2v-6h2v6zm0-8h-2V7h2v2z"/></svg>
								<p class="text-xs font-semibold text-main leading-relaxed">
									<?php esc_html_e( 'The recommended dosage is 0.25mg per week. After 4 weeks increase to 0.5mg per week.', 'reta' ); ?>
								</p>
							</div>
						</div>

						<!-- Calculated Output -->
						<div class="space-y-4">
							<div class="flex items-end justify-between">
								<span class="text-[10px] font-black text-muted uppercase tracking-widest"><?php esc_html_e( 'Calculated Output', 'reta' ); ?></span>
								<div class="text-right">
									<span class="text-4xl font-extrabold text-main transition-all" id="reta-calc-result-value">0</span>
									<span class="text-sm font-bold text-muted uppercase ml-1" id="reta-calc-result-unit">kliks</span>
								</div>
							</div>
							
							<!-- Interactive Slider -->
							<div class="relative py-2">
								<input type="range" id="reta-calc-slider" min="0" max="240" value="0" step="1" class="reta-custom-range">
								<div class="flex justify-between mt-2 text-[9px] font-black text-muted uppercase tracking-widest opacity-60">
									<span>0 <span id="reta-calc-slider-unit">kliks</span></span>
									<span>Max Pen Cycle (<span id="reta-calc-slider-max">240 kliks</span>)</span>
								</div>
							</div>
						</div>

						<!-- Personalized Protocol Details & Add to Cart -->
						<div id="reta-calc-bottom-result" class="space-y-5 pt-4 border-t border-border/50 hidden animate-slide-up">
							<div class="space-y-1">
								<span class="text-[9px] font-black text-muted uppercase tracking-[0.2em]"><?php esc_html_e( 'Your Personalized Protocol', 'reta' ); ?></span>
								<p class="text-xs text-muted leading-relaxed">
									<?php esc_html_e( 'Set your pen to', 'reta' ); ?> 
									<span class="font-extrabold text-main underline decoration-2 decoration-[#F3CB1E] underline-offset-2" id="reta-calc-final-kliks">0 kliks</span>
									<?php esc_html_e( 'per application of', 'reta' ); ?> 
									<span id="reta-calc-final-product" class="font-semibold text-main">Product</span> @ <span id="reta-calc-final-dose" class="font-extrabold text-primary-600">0.00mg</span>.
								</p>
							</div>

							<!-- Metrics Grid -->
							<div class="grid grid-cols-2 gap-2 text-left">
								<div class="p-3 bg-body/20 rounded-lg border border-border/50">
									<span class="text-[9px] font-bold text-muted uppercase tracking-wider block mb-0.5"><?php esc_html_e( 'Required Clicks', 'reta' ); ?></span>
									<span class="text-xs font-black text-main" id="reta-calc-detail-kliks">0 kliks</span>
								</div>
								<div class="p-3 bg-body/20 rounded-lg border border-border/50">
									<span class="text-[9px] font-bold text-muted uppercase tracking-wider block mb-0.5"><?php esc_html_e( 'Equivalent mg', 'reta' ); ?></span>
									<span class="text-xs font-black text-main" id="reta-calc-detail-mg">0.00 mg</span>
								</div>
								<div class="p-3 bg-body/20 rounded-lg border border-border/50">
									<span class="text-[9px] font-bold text-muted uppercase tracking-wider block mb-0.5"><?php esc_html_e( 'mg per click', 'reta' ); ?></span>
									<span class="text-xs font-black text-main" id="reta-calc-detail-mg-per-click">0.000 mg</span>
								</div>
								<div class="p-3 bg-body/20 rounded-lg border border-border/50">
									<span class="text-[9px] font-bold text-muted uppercase tracking-wider block mb-0.5"><?php esc_html_e( 'Pen Strength', 'reta' ); ?></span>
									<span class="text-xs font-black text-main" id="reta-calc-detail-strength">0 mg</span>
								</div>
							</div>

							<button type="button" id="reta-calc-shop-btn" class="w-full group relative inline-flex items-center justify-center px-6 py-3.5 font-bold text-white transition-all duration-300 bg-main rounded-xl hover:bg-main/90 active:scale-98 shadow-md hover:shadow-lg">
								<span class="relative flex items-center justify-center gap-2 text-sm uppercase tracking-wider">
									<?php esc_html_e( 'PURCHASE THIS PRODUCT', 'reta' ); ?>
									<svg class="w-4 h-4 transition-transform group-hover:translate-x-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M17 8l4 4m0 0l-4 4m4-4H3" /></svg>
								</span>
							</button>
						</div>
					</div>
				</div>

			</div>
		<?php endif; ?>
	</div>
	<?php
	return ob_get_clean();
}
