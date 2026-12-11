<?php
/**
 * Template Name: Full width (no title band)
 *
 * For pages built entirely with blocks.
 *
 * @package FernePay
 */

get_header();

while ( have_posts() ) :
	the_post();
	?>
	<article id="post-<?php the_ID(); ?>" <?php post_class( 'fp-full fp-prose' ); ?>>
		<?php the_content(); ?>
	</article>
	<?php
endwhile;

get_footer();
