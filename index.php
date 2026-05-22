<?php
/**
 * The main template file
 *
 * @package Reta
 */

get_header();
?>

	<main id="primary" class="site-main max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">

		<?php
		if ( have_posts() ) :

			if ( is_home() && ! is_front_page() ) :
				?>
				<header class="mb-12">
					<h1 class="text-4xl font-bold tracking-tight text-gray-900"><?php single_post_title(); ?></h1>
				</header>
				<?php
			endif;

			echo '<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">';
			
			/* Start the Loop */
			while ( have_posts() ) :
				the_post();
				?>
				<article id="post-<?php the_ID(); ?>" <?php post_class( 'bg-white rounded-lg shadow-sm border border-gray-100 overflow-hidden hover:shadow-md transition-shadow duration-300' ); ?>>
					<?php if ( has_post_thumbnail() ) : ?>
						<a href="<?php the_permalink(); ?>" class="block relative aspect-w-16 aspect-h-9 overflow-hidden">
							<?php the_post_thumbnail( 'large', array( 'class' => 'object-cover w-full h-full hover:scale-105 transition-transform duration-500' ) ); ?>
						</a>
					<?php endif; ?>
					<div class="p-6">
						<h2 class="text-xl font-semibold mb-2"><a href="<?php the_permalink(); ?>" class="text-gray-900 hover:text-primary-light"><?php the_title(); ?></a></h2>
						<div class="text-gray-500 text-sm mb-4">
							<?php echo get_the_date(); ?>
						</div>
						<div class="text-gray-600 line-clamp-3">
							<?php the_excerpt(); ?>
						</div>
					</div>
				</article>
				<?php
			endwhile;
			
			echo '</div>';

			the_posts_navigation( array(
				'prev_text' => '<span class="btn-secondary">&larr; Older</span>',
				'next_text' => '<span class="btn-secondary">Newer &rarr;</span>',
				'class'     => 'mt-12 flex justify-between'
			) );

		else :
			?>
			<div class="text-center py-20">
				<h2 class="text-2xl font-bold mb-4">Nothing Found</h2>
				<p class="text-gray-500">It seems we can't find what you're looking for.</p>
			</div>
			<?php
		endif;
		?>

	</main><!-- #main -->

<?php
get_footer();
