<?php
/**
 * The template for displaying singular pages.
 *
 * For WooCommerce cart/checkout pages we let the_content() run untouched so the
 * cart and checkout shortcodes (or blocks) render full-bleed inside their own
 * container. Other pages get a constrained max-width wrapper with the title.
 *
 * @package Reta
 */

$reta_is_wc_full_bleed = ( function_exists( 'is_cart' ) && is_cart() )
	|| ( function_exists( 'is_checkout' ) && is_checkout() )
	|| ( function_exists( 'is_account_page' ) && is_account_page() );

get_header();
?>

<main id="primary" class="site-main">
	<?php if ( $reta_is_wc_full_bleed ) : ?>
		<?php
		while ( have_posts() ) :
			the_post();
			the_content();
		endwhile;
		?>
	<?php else : ?>
		<div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-12">
			<?php
			while ( have_posts() ) :
				the_post();
				?>
				<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
					<header class="mb-8">
						<h1 class="text-4xl font-bold text-[var(--color-text-main)]"><?php the_title(); ?></h1>
					</header>
					<div class="prose max-w-none">
						<?php the_content(); ?>
					</div>
				</article>
				<?php
			endwhile;
			?>
		</div>
	<?php endif; ?>
</main>

<?php get_footer(); ?>
