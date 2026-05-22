<!DOCTYPE html>
<html <?php language_attributes(); ?> class="scroll-smooth">
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="profile" href="https://gmpg.org/xfn/11">
	<?php wp_head(); ?>
</head>

<body <?php body_class( 'min-h-screen flex flex-col' ); ?>>
<?php wp_body_open(); ?>

<div id="page" class="site flex-grow flex flex-col">
	<!-- Announcement Bar -->
	<div class="reta-announcement-bar">
		<div class="reta-announcement-track">
			<div class="reta-announcement-content">
				<span>All compounds listed are for laboratory and research purposes only. Not for human consumption</span>
				<span>All compounds listed are for laboratory and research purposes only. Not for human consumption</span>
				<span>All compounds listed are for laboratory and research purposes only. Not for human consumption</span>
				<span>All compounds listed are for laboratory and research purposes only. Not for human consumption</span>
			</div>
			<div class="reta-announcement-content" aria-hidden="true">
				<span>All compounds listed are for laboratory and research purposes only. Not for human consumption</span>
				<span>All compounds listed are for laboratory and research purposes only. Not for human consumption</span>
				<span>All compounds listed are for laboratory and research purposes only. Not for human consumption</span>
				<span>All compounds listed are for laboratory and research purposes only. Not for human consumption</span>
			</div>
		</div>
	</div>

	<header id="masthead" class="site-header sticky top-0 z-50 bg-[var(--color-bg-surface)] backdrop-blur-md border-b border-[var(--color-border)] transition-all duration-300">
		<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
			<div class="flex justify-between items-center h-20">
				
				<!-- Logo -->
				<div class="flex-shrink-0 flex items-center">
					<?php if ( has_custom_logo() ) : ?>
						<?php the_custom_logo(); ?>
					<?php else : ?>
						<a href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home" class="text-2xl font-bold text-[var(--color-primary-600)] tracking-tighter">
							<?php bloginfo( 'name' ); ?>
						</a>
					<?php endif; ?>
				</div>

				<!-- Navigation -->
				<nav id="site-navigation" class="hidden md:flex space-x-8">
					<?php
					wp_nav_menu( array(
						'theme_location' => 'primary',
						'menu_id'        => 'primary-menu',
						'container'      => false,
						'menu_class'     => 'flex items-center gap-6 lg:gap-8',
						'fallback_cb'    => false,
					) );
					?>
				</nav>

				<!-- User Actions -->
				<div class="header-user-actions flex items-center">
					<!-- Search -->
					<button id="search-toggle" type="button" aria-label="Search" class="header-action-btn text-[var(--color-text-muted)] hover:text-[var(--color-text-main)] transition-colors">
						<svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
							<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
						</svg>
					</button>

					<!-- Wishlist -->
					<?php if ( class_exists( 'WooCommerce' ) ) : ?>
						<a href="<?php echo esc_url( home_url( '/wishlist/' ) ); ?>" class="header-action-btn relative text-[var(--color-text-muted)] hover:text-[var(--color-text-main)] transition-colors group">
							<svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
								<path stroke-linecap="round" stroke-linejoin="round" d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12Z" />
							</svg>
							<span class="wishlist-count">
								<?php echo count( reta_get_wishlist_items() ); ?>
							</span>
						</a>
					<?php endif; ?>

					<!-- Cart -->
					<?php if ( class_exists( 'WooCommerce' ) ) : ?>
						<a href="<?php echo esc_url( wc_get_cart_url() ); ?>" class="header-cart-link header-action-btn relative text-[var(--color-text-muted)] hover:text-[var(--color-text-main)] transition-colors group">
							<svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
								<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
							</svg>
							<span class="cart-count">
								<?php echo esc_html( WC()->cart->get_cart_contents_count() ); ?>
							</span>
						</a>
					<?php endif; ?>
					<!-- Account -->
					<?php if ( class_exists( 'WooCommerce' ) ) : ?>
					<div class="relative group" id="user-menu-dropdown">
						<a href="<?php echo esc_url( wc_get_page_permalink( 'myaccount' ) ); ?>" class="header-action-btn text-[var(--color-text-muted)] hover:text-[var(--color-text-main)] transition-colors group">
							<svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
								<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
							</svg>
						</a>
						
						<div class="absolute right-0 mt-2 w-56 bg-[var(--color-bg-surface)] rounded-[1.5rem] shadow-[0_20px_50px_rgba(0,0,0,0.15)] border border-[var(--color-border)] py-3 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-300 transform translate-y-4 group-hover:translate-y-0 z-[60] overflow-hidden">
							<?php if ( is_user_logged_in() ) : ?>
								<div class="px-5 py-3 mb-2 border-b border-[var(--color-border)]/50">
									<p class="text-[10px] font-black text-[var(--color-text-muted)] uppercase tracking-widest"><?php esc_html_e( 'Welcome back,', 'reta' ); ?></p>
									<p class="text-sm font-black text-[var(--color-text-main)] truncate"><?php $current_user = wp_get_current_user(); echo esc_html( $current_user->display_name ); ?></p>
								</div>
								<a href="<?php echo esc_url( wc_get_page_permalink( 'myaccount' ) ); ?>" class="flex items-center gap-3 px-5 py-2.5 text-sm font-bold text-[var(--color-text-main)] hover:bg-[var(--color-text-muted)]/10 transition-colors">
									<svg class="w-4 h-4 text-[var(--color-text-muted)]" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
									<?php esc_html_e( 'My Account', 'reta' ); ?>
								</a>
								<a href="<?php echo esc_url( wc_get_endpoint_url( 'orders', '', wc_get_page_permalink( 'myaccount' ) ) ); ?>" class="flex items-center gap-3 px-5 py-2.5 text-sm font-bold text-[var(--color-text-main)] hover:bg-[var(--color-text-muted)]/10 transition-colors">
									<svg class="w-4 h-4 text-[var(--color-text-muted)]" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
									<?php esc_html_e( 'Orders', 'reta' ); ?>
								</a>
								<a href="<?php echo esc_url( home_url( '/wishlist/' ) ); ?>" class="flex items-center gap-3 px-5 py-2.5 text-sm font-bold text-[var(--color-text-main)] hover:bg-[var(--color-text-muted)]/10 transition-colors">
									<svg class="w-4 h-4 text-[var(--color-text-muted)]" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
									<?php esc_html_e( 'Wishlist', 'reta' ); ?>
								</a>
								<div class="mt-2 pt-2 border-t border-[var(--color-border)]/50">
									<a href="<?php echo esc_url( wp_logout_url( get_permalink() ) ); ?>" class="flex items-center gap-3 px-5 py-2.5 text-sm font-bold text-[var(--color-error)] hover:bg-[var(--color-error-light)]/20 transition-colors">
										<svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4-4H7m6 4v1h-2v1h-2v1h-2v1h-2v1H3"/></svg>
										<?php esc_html_e( 'Logout', 'reta' ); ?>
									</a>
								</div>
							<?php else : ?>
								<div class="px-5 py-2">
									<p class="text-xs font-bold text-[var(--color-text-muted)] mb-4"><?php esc_html_e( 'Sign in to your account', 'reta' ); ?></p>
									<a href="<?php echo esc_url( wc_get_page_permalink( 'myaccount' ) ); ?>" class="block w-full text-center px-4 py-2.5 bg-[var(--color-text-main)] text-[var(--color-bg-surface)] rounded-xl text-xs font-black uppercase tracking-widest hover:opacity-90 transition-all">
										<?php esc_html_e( 'Login / Register', 'reta' ); ?>
									</a>
								</div>
							<?php endif; ?>
						</div>
					</div>
					<?php endif; ?>
					
					<!-- Mobile menu button -->
					<button type="button" id="mobile-menu-toggle" class="md:hidden header-action-btn text-[var(--color-text-muted)] hover:text-[var(--color-text-main)]" aria-controls="mobile-menu" aria-expanded="false">
						<span class="sr-only">Open main menu</span>
						<svg class="block h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
							<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
						</svg>
					</button>
				</div>
			</div>
		</div>
	</header>

	<!-- Off-Canvas Mini Cart -->
	<div id="mini-cart-drawer" class="fixed inset-0 z-[100] pointer-events-none">
		<!-- Overlay -->
		<div class="mini-cart-overlay absolute inset-0 bg-black/40 backdrop-blur-md opacity-0 transition-all duration-300"></div>
		<!-- Drawer -->
		<div class="mini-cart-content absolute top-0 right-0 h-full w-full sm:w-[400px] bg-[var(--color-bg-surface)] shadow-2xl transform translate-x-full transition-transform duration-300 flex flex-col pointer-events-auto">
			<div class="p-6 border-b border-[var(--color-border)] flex justify-between items-center">
				<h2 class="text-xl font-bold text-[var(--color-text-main)]">Your Cart</h2>
				<button class="mini-cart-close text-[var(--color-text-muted)] hover:text-[var(--color-text-main)] transition-colors">
					<svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
				</button>
			</div>
			<div class="flex-grow overflow-y-auto p-6 bg-[var(--color-bg-body)]/50 widget_shopping_cart_content">
				<?php if ( class_exists( 'WooCommerce' ) ) { woocommerce_mini_cart(); } ?>
			</div>
		</div>
	</div>

	<!-- Mobile Menu Drawer -->
	<div id="mobile-menu" class="fixed inset-0 z-[99] pointer-events-none">
		<div class="mobile-menu-overlay absolute inset-0 bg-black/40 backdrop-blur-md opacity-0 transition-all duration-300"></div>
		<div class="mobile-menu-content absolute top-0 left-0 h-full w-full sm:w-[320px] bg-[var(--color-bg-surface)] shadow-2xl transform -translate-x-full transition-transform duration-300 flex flex-col pointer-events-auto">
			<div class="p-6 border-b border-[var(--color-border)]/50 flex justify-between items-center">
				<?php if ( has_custom_logo() ) : ?>
					<?php the_custom_logo(); ?>
				<?php else : ?>
					<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="text-xl font-bold text-[var(--color-primary-600)] tracking-tighter"><?php bloginfo( 'name' ); ?></a>
				<?php endif; ?>
				<button class="mobile-menu-close text-[var(--color-text-muted)] hover:text-[var(--color-text-main)] transition-colors" aria-label="<?php esc_attr_e( 'Close menu', 'reta' ); ?>">
					<svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
				</button>
			</div>
			<nav class="flex-grow overflow-y-auto p-6">
				<?php
				wp_nav_menu( array(
					'theme_location' => 'primary',
					'container'      => false,
					'menu_class'     => 'mobile-nav-menu space-y-1',
					'fallback_cb'    => false,
				) );
				?>
			</nav>
			<?php if ( class_exists( 'WooCommerce' ) ) : ?>
			<div class="p-6 border-t border-[var(--color-border)]/50 space-y-3">
				<a href="<?php echo esc_url( wc_get_page_permalink( 'myaccount' ) ); ?>" class="flex items-center gap-3 px-4 py-3 text-sm font-medium text-[var(--color-text-main)] rounded-lg hover:bg-[var(--color-bg-body)] transition-colors">
					<svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
					<?php esc_html_e( 'My Account', 'reta' ); ?>
				</a>
				<a href="<?php echo esc_url( wc_get_cart_url() ); ?>" class="flex items-center gap-3 px-4 py-3 text-sm font-medium text-[var(--color-text-main)] rounded-lg hover:bg-[var(--color-bg-body)] transition-colors">
					<svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
					<span class="mobile-cart-count"><?php printf( esc_html__( 'Cart (%d)', 'reta' ), WC()->cart->get_cart_contents_count() ); ?></span>
				</a>
			</div>
			<?php endif; ?>
		</div>
	</div>

	<!-- Search Overlay -->
	<div id="search-overlay" class="fixed inset-0 z-[101] pointer-events-none opacity-0 transition-opacity duration-300">
		<div class="search-overlay-bg absolute inset-0 bg-black/60 backdrop-blur-lg"></div>
		<div class="relative z-10 flex items-start justify-center pt-[20vh] px-4">
			<div class="w-full max-w-2xl transform translate-y-4 transition-transform duration-300 search-content">
				<form role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>" class="relative">
					<input type="search" name="s" value="" placeholder="<?php esc_attr_e( 'Search products…', 'reta' ); ?>" autocomplete="off" class="w-full h-16 pl-14 pr-14 text-lg bg-[var(--color-bg-surface)] rounded-2xl border-0 shadow-2xl focus:ring-2 focus:ring-[var(--color-primary-500)] text-[var(--color-text-main)] placeholder:text-[var(--color-text-muted)]" />
					<input type="hidden" name="post_type" value="product" />
					<svg class="absolute left-5 top-1/2 -translate-y-1/2 h-6 w-6 text-[var(--color-text-muted)]" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" /></svg>
					<button type="button" id="search-close" class="absolute right-4 top-1/2 -translate-y-1/2 p-1 text-[var(--color-text-muted)] hover:text-[var(--color-text-main)] transition-colors" aria-label="<?php esc_attr_e( 'Close search', 'reta' ); ?>">
						<svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
					</button>
				</form>
				<p class="mt-3 text-center text-sm text-white/60"><?php esc_html_e( 'Press ESC to close', 'reta' ); ?></p>
			</div>
		</div>
	</div>
