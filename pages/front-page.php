<?php
/**
 * Template Name: Home
 *
 * @package Reta
 */

get_header();

$shop_url = class_exists('WooCommerce') ? esc_url( get_permalink( wc_get_page_id('shop') ) ) : '#';
?>

<main id="primary" class="site-main">

<!-- ═══ HERO ═══ -->
<section class="py-16 md:py-24 overflow-hidden bg-[var(--color-bg-body)]" id="home">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 lg:gap-20 items-center">

      <div class="reveal">
        <div class="mb-6"><span class="badge-forest">✦ Premium Clinical Formulations</span></div>
        <h1 class="font-display text-[clamp(2.6rem,5vw,4.5rem)] font-extrabold leading-[1.05] tracking-tighter text-[var(--color-text-main)] mb-6">
          Elevating<br/>your health <span class="text-[var(--color-primary-500)]">journey.</span>
        </h1>
        <p class="text-lg text-[var(--color-text-muted)] leading-relaxed mb-8 max-w-[480px]">
          Empowering better health outcomes through scientifically-backed products and personalised care — delivered discreetly to your door.
        </p>
        <div class="flex items-center gap-4 flex-wrap">
          <a href="<?php echo $shop_url; ?>" class="btn-forest">
            Start Your Transformation
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
          </a>
          <a href="<?php echo $shop_url; ?>" class="btn-secondary">Browse Treatments</a>
        </div>
        <div class="flex items-center gap-3 mt-6">
          <div class="flex -space-x-2">
            <?php foreach(['AK','SM','JR','FH','+'] as $av): ?>
            <div class="w-8 h-8 rounded-full border-2 border-[var(--color-bg-surface)] bg-[var(--color-primary-100)] flex items-center justify-center text-[0.65rem] font-semibold text-[var(--color-primary-600)]"><?php echo $av; ?></div>
            <?php endforeach; ?>
          </div>
          <p class="text-sm text-[var(--color-text-muted)]"><strong class="text-[var(--color-text-main)]">1,200+ verified reviews</strong> · Trusted by 20,000+ customers</p>
        </div>
      </div>

      <div class="relative reveal" style="transition-delay:.2s">
        <div class="fp-hero-visual">
          <!-- Background Image -->
          <div class="absolute inset-0 bg-cover bg-center" style="background-image: url('<?php echo esc_url( RETA_URI . '/assets/images/bannerimage.webp' ); ?>');"></div>
          <!-- Legibility Overlay -->
          <div class="absolute inset-0 bg-black/35"></div>
          
          <!-- Center Content -->
          <div class="absolute inset-0 flex flex-col items-center justify-center p-8 z-10">
            <div class="w-[140px] h-[140px] rounded-full border border-white/20 flex items-center justify-center mb-6 relative">
              <div class="absolute -inset-4 rounded-full border border-white/10"></div>
              <svg width="56" height="56" viewBox="0 0 24 24" fill="none" stroke="rgba(134,239,182,0.85)" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><path d="M9 12l2 2 4-4"/></svg>
            </div>
            <div class="text-center text-white">
              <h3 class="font-display text-2xl font-bold mb-2 text-white">Clinically Verified</h3>
              <p class="text-sm text-white/70">Third-party tested. Always.</p>
            </div>
          </div>
          
          <!-- Bottom Gradient Overlay & Text -->
          <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/25 to-transparent z-10"></div>
          <div class="relative z-20 p-6 w-full">
            <h4 class="font-display text-xl font-bold text-white mb-1"><?php bloginfo('name'); ?> Standard</h4>
            <p class="text-xs text-white/75">Premium formulations, independently verified</p>
          </div>
        </div>
        <div class="fp-float-card -bottom-6 -left-6 min-w-[175px]">
          <div class="text-[0.68rem] font-semibold uppercase tracking-widest text-[var(--color-text-muted)] mb-1">Best Seller</div>
          <div class="font-display text-xl font-bold text-[var(--color-text-main)]">Retatrutide 40 Mg</div>
          <div class="text-xs text-[var(--color-primary-600)] mt-0.5">★★★★★ 4.9 · 680 reviews</div>
        </div>
        <div class="fp-float-card top-6 -right-6">
          <div class="font-display text-4xl font-extrabold text-[var(--color-primary-500)] leading-none">94%</div>
          <div class="text-xs text-[var(--color-text-muted)] mt-1">Purity<br>Results in 30 days</div>
        </div>
      </div>

    </div>
  </div>
</section>

<!-- ═══ TRUST STRIP ═══ -->
<div class="bg-[var(--color-bg-surface)] border-y border-[var(--color-border)] py-5">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="flex items-center justify-center flex-wrap gap-0">
      <?php
      $trust_items = [
        ['Lab Tested Purity', '<path d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"/>'],
        ['Clinically Verified', '<path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>'],
        ['Independent Review', '<circle cx="12" cy="12" r="10"/><path d="M8 14s1.5 2 4 2 4-2 4-2M9 9h.01M15 9h.01"/>'],
        ['Discreet Delivery', '<rect x="1" y="3" width="15" height="13"/><polygon points="16 8 20 8 23 11 23 16 16 16 16 8"/><circle cx="5.5" cy="18.5" r="2.5"/><circle cx="18.5" cy="18.5" r="2.5"/>'],
        ['Transparent Pricing', '<path d="M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5"/>'],
      ];
      foreach ($trust_items as $i => $item):
        $border = $i < count($trust_items) - 1 ? 'border-r border-[var(--color-border)]' : '';
      ?>
      <div class="flex items-center gap-2 text-xs font-medium text-[var(--color-text-muted)] px-6 py-2 <?php echo $border; ?>">
        <svg class="w-[18px] h-[18px] text-[var(--color-primary-500)] flex-shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><?php echo $item[1]; ?></svg>
        <?php echo esc_html($item[0]); ?>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</div>

<!-- ═══ STATS ═══ -->
<section class="py-8 md:py-8 bg-[var(--color-bg-body)]" style="padding-bottom:0">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="text-center mb-10 reveal">
      <p class="text-xs font-semibold uppercase tracking-[.15em] text-[var(--color-primary-600)] mb-3">Our Impact</p>
      <h2 class="font-display text-[clamp(1.8rem,3.5vw,3rem)] font-bold tracking-tighter text-[var(--color-text-main)] leading-tight">Numbers that speak for themselves</h2>
    </div>
    <div class="grid grid-cols-2 md:grid-cols-4 gap-px bg-[var(--color-border)] rounded-3xl overflow-hidden border border-[var(--color-border)] reveal" style="transition-delay:.1s">
      <?php
      $stats = [['20K+','Active Customers'],['4.9★','Average Rating'],['1,200+','Verified Reviews'],['100%','Lab Certified Batches']];
      foreach ($stats as $s):
      ?>
      <div class="bg-[var(--color-bg-surface)] py-8 px-6 text-center">
        <div class="font-display text-[2.5rem] font-extrabold tracking-tighter text-[var(--color-primary-500)] leading-none"><?php echo $s[0]; ?></div>
        <div class="text-sm text-[var(--color-text-muted)] mt-2"><?php echo $s[1]; ?></div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ═══ FEATURED PRODUCTS CAROUSEL ═══ -->
<section class="py-8 md:py-8 bg-[var(--color-bg-body)]" id="products">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="flex items-end justify-between mb-10 gap-4 flex-wrap">
      <div class="reveal">
        <p class="text-xs font-semibold uppercase tracking-[.15em] text-[var(--color-primary-600)] mb-3">Top Formulations</p>
        <h2 class="font-display text-[clamp(1.8rem,3.5vw,3rem)] font-bold tracking-tighter text-[var(--color-text-main)] leading-tight">Popular products</h2>
      </div>
      <div class="flex items-center gap-3">
        <!-- Carousel Nav Arrows -->
        <button type="button" class="swiper-button-prev-fp w-10 h-10 rounded-full border border-[var(--color-border)] bg-[var(--color-bg-surface)] flex items-center justify-center text-[var(--color-text-muted)] hover:text-[var(--color-text-main)] hover:border-[var(--color-text-muted)] transition-all disabled:opacity-30 disabled:cursor-not-allowed z-10 relative">
          <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
        </button>
        <button type="button" class="swiper-button-next-fp w-10 h-10 rounded-full border border-[var(--color-border)] bg-[var(--color-bg-surface)] flex items-center justify-center text-[var(--color-text-muted)] hover:text-[var(--color-text-main)] hover:border-[var(--color-text-muted)] transition-all disabled:opacity-30 disabled:cursor-not-allowed z-10 relative">
          <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
        </button>
        <a href="<?php echo $shop_url; ?>" class="btn-secondary ml-2 hidden sm:inline-flex">View All →</a>
      </div>
    </div>

    <?php if ( class_exists('WooCommerce') ) :
      $carousel_products = new WP_Query( array(
        'post_type'      => 'product',
        'posts_per_page' => 10,
        'post_status'    => 'publish',
        'meta_key'       => 'total_sales',
        'orderby'        => 'meta_value_num',
        'order'          => 'DESC',
      ) );

      if ( $carousel_products->have_posts() ) :
    ?>
    <div class="relative reveal">
      <!-- Carousel Track -->
      <div class="swiper fp-product-carousel pb-12">
        <ul class="swiper-wrapper m-0 p-0 items-stretch" style="list-style:none;">
        <?php
        while ( $carousel_products->have_posts() ) :
          $carousel_products->the_post();
          global $product;
          $product = wc_get_product( get_the_ID() );
          if ( $product ) :
        ?>
        <li class="swiper-slide !h-auto rounded-lg border border-[var(--color-border)] bg-[var(--color-bg-surface)] p-6 shadow-sm flex flex-col">
          <?php
            // The inner card markup from content-product.php (lines 31–159)
            $product_url = apply_filters( 'woocommerce_loop_product_link', get_the_permalink(), $product );
            $image_size  = apply_filters( 'single_product_archive_thumbnail_size', 'woocommerce_thumbnail' );
          ?>
            <div class="h-56 w-full flex items-center justify-center overflow-hidden">
              <a href="<?php echo esc_url( $product_url ); ?>" class="block w-full h-full">
                <?php echo $product->get_image( $image_size, array( 'class' => 'mx-auto h-full w-full object-contain mix-blend-multiply dark:mix-blend-normal !my-0', 'loading' => 'lazy' ) ); ?>
              </a>
            </div>
            <div class="pt-6 flex flex-col flex-grow">
              <div class="mb-4 flex items-center justify-between gap-4">
                <?php if ( $product->is_on_sale() ) :
                  if ( $product->is_type('simple') || $product->is_type('external') ) {
                    $regular_price = (float) $product->get_regular_price();
                    $sale_price    = (float) $product->get_sale_price();
                    $sale_text = $regular_price > 0 ? sprintf( esc_html__('Up to %d%% off','reta'), round((($regular_price-$sale_price)/$regular_price)*100) ) : esc_html__('Sale','reta');
                  } elseif ( $product->is_type('variable') ) {
                    $percentages = array();
                    $prices = $product->get_variation_prices();
                    foreach($prices['price'] as $key=>$price){ if(isset($prices['regular_price'][$key])&&$prices['regular_price'][$key]>0&&$prices['regular_price'][$key]!==$price){ $percentages[]=round((($prices['regular_price'][$key]-$price)/$prices['regular_price'][$key])*100); }}
                    $sale_text = !empty($percentages) ? sprintf(esc_html__('Up to %d%% off','reta'),max($percentages)) : esc_html__('Sale','reta');
                  } else { $sale_text = esc_html__('Sale','reta'); }
                ?>
                  <span class="me-2 rounded bg-[var(--color-primary-100)] px-2.5 py-0.5 text-xs font-medium text-[var(--color-primary-800)] dark:bg-[var(--color-primary-900)] dark:text-[var(--color-primary-300)]"><?php echo esc_html($sale_text); ?></span>
                <?php else: ?><div></div><?php endif; ?>

                <div class="flex items-center justify-end gap-1">
                  <button type="button" 
                          data-quick-look-target="quickLookModal" 
                          data-product-id="<?php echo esc_attr($product->get_id()); ?>"
                          data-tooltip-target="tooltip-quick-look-<?php echo esc_attr($product->get_id()); ?>" 
                          class="rounded-lg p-2 text-[var(--color-text-muted)] hover:bg-[var(--color-bg-body)] hover:text-[var(--color-text-main)]">
                    <span class="sr-only">Quick look</span>
                    <svg class="h-5 w-5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><path stroke="currentColor" stroke-width="2" d="M21 12c0 1.2-4.03 6-9 6s-9-4.8-9-6c0-1.2 4.03-6 9-6s9 4.8 9 6Z"/><path stroke="currentColor" stroke-width="2" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z"/></svg>
                  </button>
                  <div id="tooltip-quick-look-<?php echo esc_attr($product->get_id()); ?>" role="tooltip" class="tooltip invisible absolute z-10 inline-block rounded-lg bg-[var(--color-text-main)] px-3 py-2 text-sm font-medium text-[var(--color-bg-surface)] opacity-0 shadow-sm transition-opacity duration-300" data-popper-placement="top">Quick look<div class="tooltip-arrow" data-popper-arrow=""></div></div>
                  <?php echo reta_wishlist_button(); ?>
                  <?php echo reta_share_button(); ?>
                </div>
              </div>

              <a href="<?php echo esc_url($product_url); ?>" class="text-lg font-semibold leading-tight text-[var(--color-text-main)] hover:underline"><?php echo wp_kses_post($product->get_name()); ?></a>

              <div class="mt-2 flex items-center gap-4">
                <div class="flex items-center gap-2">
                  <svg class="h-4 w-4 text-[var(--color-text-muted)]" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.56 10.536a2 2 0 0 1 0 2.828l-4.242 4.243a2 2 0 0 1-2.829 0l-4.243-4.243a2 2 0 0 1 0-2.828L9.904 4.88a2 2 0 0 1 1.414-.586h4.243a2 2 0 0 1 2 2v4.243a2 2 0 0 1-.586 1.414l-1.415 1.415ZM12.728 8.05a1.5 1.5 0 1 0-2.121-2.12 1.5 1.5 0 0 0 2.12 2.12Z"/></svg>
                  <p class="text-sm font-medium text-[var(--color-text-muted)] mb-0">
                    <?php
                      $categories = wc_get_product_terms($product->get_id(),'product_cat',array('fields'=>'names'));
                      echo ($categories && !is_wp_error($categories)) ? esc_html($categories[0]) : esc_html__('Product','reta');
                    ?>
                  </p>
                </div>
              </div>

              <div class="mt-auto pt-4 flex items-center justify-between gap-4">
                <div class="product-price text-md font-extrabold leading-tight text-[var(--color-text-main)]"><?php echo $product->get_price_html(); ?></div>
                <?php
                if ( $product->is_type('simple') && $product->is_purchasable() && $product->is_in_stock() ) {
                  echo sprintf('<a href="%s" data-quantity="1" data-product_id="%s" data-product_sku="%s" class="product_type_simple add_to_cart_button ajax_add_to_cart !m-0 !inline-flex items-center justify-center gap-2 shrink-0 rounded-lg bg-[var(--color-primary-700)] text-[var(--color-primary-50)] px-4 py-2.5 text-sm font-medium hover:bg-[var(--color-primary-800)] focus:outline-none focus:ring-4 focus:ring-[var(--color-primary-100)] transition-colors" aria-label="%s"><svg class="h-5 w-5" aria-hidden="true" fill="none" viewBox="0 0 24 24"><path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4h1.5L8 16m0 0h8m-8 0a2 2 0 1 0 0 4 2 2 0 0 0 0-4Zm8 0a2 2 0 1 0 0 4 2 2 0 0 0 0-4Zm.75-3H7.5M11 7H6.312M17 4v6m-3-3h6"/></svg><span>%s</span></a>',
                    esc_url($product->add_to_cart_url()), esc_attr($product->get_id()), esc_attr($product->get_sku()), esc_attr($product->add_to_cart_description()), esc_html($product->add_to_cart_text()));
                } else {
                  echo sprintf('<a href="%s" class="product_type_%s !m-0 !inline-flex items-center justify-center gap-2 shrink-0 rounded-lg bg-[var(--color-primary-700)] text-[var(--color-primary-50)] px-4 py-2.5 text-sm font-medium hover:bg-[var(--color-primary-800)] focus:outline-none focus:ring-4 focus:ring-[var(--color-primary-100)] transition-colors"><svg class="h-5 w-5" aria-hidden="true" fill="none" viewBox="0 0 24 24"><path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4h1.5L8 16m0 0h8m-8 0a2 2 0 1 0 0 4 2 2 0 0 0 0-4Zm8 0a2 2 0 1 0 0 4 2 2 0 0 0 0-4Zm.75-3H7.5M11 7H6.312M17 4v6m-3-3h6"/></svg><span>%s</span></a>',
                    esc_url($product->add_to_cart_url()), esc_attr($product->get_type()), esc_html($product->add_to_cart_text()));
                }
                ?>
              </div>
            </div>
        </li>
        <?php
          // Per-product modals are no longer rendered hidden in the loop. 
          // They are now loaded via AJAX into a single global modal.
          endif;
        endwhile;
        wp_reset_postdata();
        ?>
      </ul>

      <!-- Dot Indicators -->
      <!-- <div class="swiper-pagination-fp flex items-center justify-center gap-2 mt-6 absolute bottom-0 left-0 right-0 z-10"></div> -->
    </div>
    </div>
    <?php endif; endif; ?>

    <!-- Mobile View All -->
    <a href="<?php echo $shop_url; ?>" class="btn-secondary w-full justify-center sm:hidden">View All →</a>
  </div>
</section>

<!-- ═══ CATEGORIES ═══ -->
<?php if ( class_exists('WooCommerce') ) :
  $cats = get_terms(['taxonomy'=>'product_cat','hide_empty'=>true,'number'=>4,'orderby'=>'count','order'=>'DESC','exclude'=>[get_option('default_product_cat')]]);
  if ( !is_wp_error($cats) && !empty($cats) ) :
    $gradients = [
      'linear-gradient(135deg,#022C1E,#064E35)',
      'linear-gradient(135deg,#3a2a1a,#5c4030)',
      'linear-gradient(135deg,#1a1a2a,#2a2a4a)',
      'linear-gradient(135deg,#1a2a1a,#2a4a2a)',
    ];
?>
<section class="py-8 md:py-8 bg-[var(--color-bg-body)]" style="padding-top:2rem" id="categories">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="text-center mb-10 reveal">
      <p class="text-xs font-semibold uppercase tracking-[.15em] text-[var(--color-primary-600)] mb-3">Explore Solutions</p>
      <h2 class="font-display text-[clamp(1.8rem,3.5vw,3rem)] font-bold tracking-tighter text-[var(--color-text-main)] leading-tight">Find the right care for you</h2>
      <p class="text-base text-[var(--color-text-muted)] leading-relaxed max-w-[520px] mx-auto mt-4">Every formulation is safe, efficient, and clinically verified.</p>
    </div>
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 reveal" style="transition-delay:.1s">
      <?php foreach ($cats as $i => $cat):
        $link = get_term_link($cat);
        $grad = $gradients[$i % count($gradients)];
        
        // Map images from assets/images/
        $slug_lower = strtolower($cat->slug);
        $name_lower = strtolower($cat->name);
        
        $img_name = '';
        if (
            strpos($slug_lower, 'anti-aging') !== false || 
            strpos($slug_lower, 'anti-ageing') !== false || 
            strpos($name_lower, 'anti-aging') !== false || 
            strpos($name_lower, 'anti-ageing') !== false ||
            strpos($slug_lower, 'cellular') !== false ||
            strpos($name_lower, 'cellular') !== false
        ) {
            $img_name = 'anti-ageing.webp';
        } elseif (
            strpos($slug_lower, 'weight') !== false || 
            strpos($name_lower, 'weight') !== false
        ) {
            $img_name = 'Weight Management.webp';
        } elseif (
            strpos($slug_lower, 'strength') !== false || 
            strpos($slug_lower, 'recovery') !== false || 
            strpos($name_lower, 'strength') !== false || 
            strpos($name_lower, 'recovery') !== false
        ) {
            $img_name = 'strength and recovery.webp';
        }
        
        $img_url = '';
        if ($img_name) {
            $img_url = RETA_URI . '/assets/images/' . $img_name;
        }
      ?>
      <a href="<?php echo esc_url($link); ?>" class="fp-cat-card group">
        <?php if ($img_url) : ?>
          <div class="absolute inset-0 transition-transform duration-500 group-hover:scale-105 bg-cover bg-center" style="background-image: url('<?php echo esc_url($img_url); ?>');"></div>
          <div class="absolute inset-0 bg-black/30 transition-colors duration-500 group-hover:bg-black/40"></div>
        <?php else : ?>
          <div class="absolute inset-0 transition-transform duration-500 group-hover:scale-105" style="background:<?php echo $grad; ?>"></div>
        <?php endif; ?>
        <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/20 to-transparent"></div>
        <div class="absolute top-5 right-5 w-9 h-9 rounded-full bg-white/12 border border-white/20 flex items-center justify-center backdrop-blur-sm transition-all group-hover:bg-white/25">
          <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="rgba(255,255,255,0.8)" stroke-width="2.5"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
        </div>
        <div class="absolute bottom-0 left-0 right-0 p-6">
          <span class="inline-flex rounded-full px-3 py-1 text-[0.68rem] font-semibold uppercase tracking-widest bg-white/15 text-white/80 backdrop-blur-sm mb-2"><?php echo esc_html($cat->name); ?></span>
          <h3 class="font-display text-xl font-bold text-white tracking-tight mb-1"><?php echo esc_html($cat->name); ?></h3>
          <p class="text-xs text-white/60"><?php echo esc_html($cat->count); ?> products</p>
        </div>
      </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; endif; ?>

<!-- ═══ SCIENCE SECTION ═══ -->
<section class="py-8 md:py-8 bg-[var(--color-bg-body)]" id="science">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="fp-science-panel reveal">
      <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 lg:gap-20 items-center">
        <div>
          <p class="text-xs font-semibold uppercase tracking-[.15em] text-[var(--color-primary-400)] mb-3"><?php bloginfo('name'); ?> Standard</p>
          <h2 class="font-display text-[clamp(2rem,4vw,3.2rem)] font-extrabold tracking-tighter text-white leading-[1.05] mb-5">Science first.<br/><span class="text-[var(--color-primary-400)]">Always.</span></h2>
          <p class="text-base text-white/55 leading-relaxed mb-8">Science isn't just a buzzword — it's the foundation of everything we do, from ingredient sourcing to every single formulation we ship.</p>
          <a href="<?php echo $shop_url; ?>" class="btn-forest">
            Request Latest Lab Report
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
          </a>
        </div>
        <div class="space-y-3">
          <?php
          $features = [
            ['Third-Party Verification','Every batch independently tested. Certificates available on request.','<path d="M9 3H5a2 2 0 00-2 2v4m6-6h10a2 2 0 012 2v4M9 3v18m0 0h10a2 2 0 002-2V9M9 21H5a2 2 0 01-2-2V9m0 0h18"/>'],
            ['Mass Spectrometry Characterisation','Rigorous analytical standards to verify molecular identity and purity.','<circle cx="12" cy="12" r="10"/><path d="M12 8v4l3 3"/>'],
            ['Evidence-Based Formulations','We rely on peer-reviewed research and real-world outcomes.','<path d="M22 12h-4l-3 9L9 3l-3 9H2"/>'],
          ];
          foreach ($features as $f):
          ?>
          <div class="fp-sci-feature">
            <div class="fp-sci-icon">
              <svg class="w-[18px] h-[18px] text-[var(--color-primary-400)]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><?php echo $f[2]; ?></svg>
            </div>
            <div>
              <h4 class="text-sm font-semibold text-white mb-1"><?php echo esc_html($f[0]); ?></h4>
              <p class="text-xs text-white/45 leading-relaxed"><?php echo esc_html($f[1]); ?></p>
            </div>
          </div>
          <?php endforeach; ?>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ═══ REVIEWS ═══ -->
<section class="py-16 md:py-24" style="background:#faf7f2" id="reviews">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="flex items-center justify-between mb-10 flex-wrap gap-4 reveal">
      <div>
        <p class="text-xs font-semibold uppercase tracking-[.15em] text-[var(--color-primary-600)] mb-3">Customer Reviews</p>
        <h2 class="font-display text-[clamp(1.8rem,3.5vw,3rem)] font-bold tracking-tighter text-[var(--color-text-main)] leading-tight">Real people. Real results.</h2>
      </div>
      <a href="#" class="btn-secondary">Read all 1,200+ stories →</a>
    </div>
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
      <?php
      $reviews = [
        ['Amazing product! I\'ve tried everything over the years. The Health Aura is different — transparent ingredients, real results. Down 14lbs in 6 weeks.','Sarah A.','Birmingham','SA'],
        ['The recovery blend is genuinely impressive. Four weeks on AuraRecover and I\'m back training. Couldn\'t be happier.','Marcus R.','Manchester','MR'],
        ['Full ingredient disclosure, COAs published, discreet packaging. As someone who researches everything before buying, The Health Aura earns full trust.','Nadia K.','London','NK'],
      ];
      foreach ($reviews as $di => $r):
      ?>
      <div class="fp-review-card reveal" style="transition-delay:<?php echo $di * 0.1; ?>s">
        <div class="flex gap-0.5 mb-4">
          <?php for($s=0;$s<5;$s++): ?>
          <svg class="w-3.5 h-3.5 fill-[var(--color-warning)] text-[var(--color-warning)]" viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
          <?php endfor; ?>
        </div>
        <p class="text-sm text-[var(--color-text-muted)] leading-relaxed italic mb-5">"<?php echo esc_html($r[0]); ?>"</p>
        <div class="flex items-center gap-3 pt-4 border-t border-[var(--color-border)]">
          <div class="w-9 h-9 rounded-full bg-[var(--color-primary-50)] flex items-center justify-center text-xs font-bold text-[var(--color-primary-600)]"><?php echo $r[3]; ?></div>
          <div>
            <div class="text-sm font-semibold text-[var(--color-text-main)]"><?php echo esc_html($r[1]); ?></div>
            <div class="text-xs text-[var(--color-text-muted)]">Verified Customer · <?php echo esc_html($r[2]); ?></div>
          </div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
    <div class="flex items-center justify-between mt-10 pt-8 border-t border-[var(--color-border)] flex-wrap gap-4 reveal">
      <div class="flex items-center gap-3">
        <div>
          <div class="font-display text-2xl font-extrabold text-[var(--color-text-main)]">4.9 / 5</div>
          <div class="text-xs text-[var(--color-text-muted)]">Based on 1,200+ independent reviews</div>
        </div>
        <div class="flex gap-1 ml-4">
          <?php for($s=0;$s<5;$s++): ?>
          <svg class="w-[18px] h-[18px] fill-[var(--color-warning)] text-[var(--color-warning)]" viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
          <?php endfor; ?>
        </div>
      </div>
      <!-- <a href="#" class="btn-secondary">Load more reviews →</a> -->
    </div>
  </div>
</section>

<!-- ═══ COMMUNITY CTA ═══ -->
<section class="py-16 md:py-24 bg-[var(--color-bg-surface)]">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="fp-community-inner grid grid-cols-1 md:grid-cols-[1fr_auto] gap-10 items-center reveal">
      <div>
        <p class="text-[0.72rem] font-semibold uppercase tracking-[.15em] text-[var(--color-primary-300)]/70 mb-2">Community Growth</p>
        <h2 class="font-display text-[clamp(1.5rem,3vw,2.4rem)] font-extrabold text-white tracking-tight mb-3">Join our community.<br/>Get exclusive access.</h2>
        <p class="text-sm text-white/55 leading-relaxed max-w-[420px]">Get exclusive access to research updates, protocol guides, and member-only offers. Join 20,000+ customers on their health journey.</p>
      </div>
      <div>
        <div class="flex items-center gap-3 flex-col sm:flex-row min-w-[300px]">
          <!-- <input type="text" placeholder="Enter your email" class="fp-community-input flex-1 w-full" /> -->
          <button class="inline-flex items-center gap-2 rounded-full bg-white px-6 py-3 text-sm font-semibold text-[var(--color-primary-600)] whitespace-nowrap transition-all hover:bg-[var(--color-primary-50)] cursor-pointer border-none">
            Join Our Community
          </button>
        </div>
        <!-- <p class="text-[0.72rem] text-white/30 mt-3">No spam. Unsubscribe any time. Your data is kept private.</p> -->
      </div>
    </div>
  </div>
</section>

<!-- ═══ FINAL CTA ═══ -->
<section class="py-16 md:py-16 sm:py-8 bg-[var(--color-bg-body)] text-center" id="start">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="max-w-[600px] mx-auto reveal">
      <p class="text-xs font-semibold uppercase tracking-[.15em] text-[var(--color-primary-600)] mb-3">Start Today</p>
      <h2 class="font-display text-[clamp(2rem,4vw,3.2rem)] font-extrabold tracking-tighter text-[var(--color-text-main)] leading-[1.05] mb-5">Ready to start your health journey?</h2>
      <p class="text-base text-[var(--color-text-muted)] leading-relaxed mb-10">Your health journey is personal. We provide the tools, formulations, and support to make it successful — and science-backed every step of the way.</p>
      <div class="flex items-center justify-center gap-4 flex-wrap">
        <a href="<?php echo $shop_url; ?>" class="btn-forest">
          Start Your Transformation
          <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
        </a>
        <a href="#" class="btn-secondary">Speak to an Expert</a>
      </div>
    </div>
  </div>
</section>

<!-- ═══ LAB REPORTS ═══ -->
<section class="fp-lab-reports py-12 bg-[var(--color-bg-body)]">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="max-w-4xl mx-auto">
      <div class="fp-lab-reports-card reveal">
        <p class="section-eyebrow">Lab Reports</p>
        <div class="fp-lab-table-wrapper">
          <table class="fp-lab-table">
            <thead>
              <tr>
                <th>Peptide</th>
                <th>Lab</th>
                <th>Purity</th>
              </tr>
            </thead>
            <tbody>
              <tr>
                <td class="peptide-name">
                  <a href="<?php echo esc_url( home_url( '/science/' ) ); ?>">Retatrutide (RETAKLIK) 20mg</a>
                </td>
                <td>Janoshik</td>
                <td class="purity-val">99.071%</td>
              </tr>
              <tr>
                <td class="peptide-name">
                  <a href="<?php echo esc_url( home_url( '/science/' ) ); ?>">Retatrutide (RETAKLIK) 40mg</a>
                </td>
                <td>Janoshik</td>
                <td class="purity-val">99.278%</td>
              </tr>
              <tr>
                <td class="peptide-name">
                  <a href="<?php echo esc_url( home_url( '/science/' ) ); ?>">Retatrutide (RETAKLIK) 60mg</a>
                </td>
                <td>Janoshik</td>
                <td class="purity-val">99.452%</td>
              </tr>
            </tbody>
          </table>
        </div>
        <p class="footer-note">
          Full reports can be found on the <a href="<?php echo esc_url( home_url( '/science/' ) ); ?>">test results page</a>.
        </p>
      </div>
    </div>
  </div>
</section>

</main>





<?php get_footer(); ?>
