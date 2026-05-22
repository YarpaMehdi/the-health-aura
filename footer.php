<?php
/**
 * The template for displaying the footer
 *
 * @package Reta
 */

?>
	<footer id="colophon" class="site-footer bg-[var(--color-bg-surface)] border-t border-[var(--color-border)] mt-auto">
		<div class="max-w-7xl mx-auto py-12 px-4 sm:px-6 lg:py-16 lg:px-8">
			<div class="xl:grid xl:grid-cols-3 xl:gap-8">
				<div class="space-y-8 xl:col-span-1">
					<?php if ( has_custom_logo() ) : ?>
						<?php the_custom_logo(); ?>
					<?php else : ?>
						<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="text-2xl font-bold text-[var(--color-primary-600)] tracking-tighter">
							<?php bloginfo( 'name' ); ?>
						</a>
					<?php endif; ?>
					<p class="text-[var(--color-text-muted)] text-sm max-w-xs">
						<?php echo esc_html__( 'Premium goods for modern living. Designed with care and attention to detail.', 'reta' ); ?>
					</p>
				</div>
				<div class="mt-12 grid grid-cols-2 gap-8 xl:mt-0 xl:col-span-2">
					<div class="md:grid md:grid-cols-2 md:gap-8">
						<div>
							<h3 class="text-sm font-semibold text-[var(--color-text-muted)]/60 tracking-wider uppercase">
								<?php esc_html_e( 'Shop', 'reta' ); ?>
							</h3>
							<?php
							wp_nav_menu( array(
								'theme_location' => 'footer',
								'container'      => false,
								'menu_class'     => 'mt-4 space-y-4 text-sm text-[var(--color-text-muted)]',
								'fallback_cb'    => false,
							) );
							?>
						</div>
					</div>
				</div>
			</div>
			<div class="mt-12 border-t border-[var(--color-border)] pt-8 flex flex-col md:flex-row justify-between items-center">
				<p class="text-base text-[var(--color-text-muted)]/80 xl:text-center">
					&copy; <?php echo esc_html( date_i18n( 'Y' ) ); ?> <?php bloginfo( 'name' ); ?>. <?php esc_html_e( 'All rights reserved.', 'reta' ); ?>
				</p>
			</div>
		</div>
	</footer>
</div><!-- #page -->

<?php wp_footer(); ?>
</body>
</html>
