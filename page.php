<?php
/**
 * Default page template.
 *
 * @package FernePay
 */

get_header();

while ( have_posts() ) :
	the_post();
	fernepay_page_header( get_the_title(), has_excerpt() ? esc_html( get_the_excerpt() ) : '' );
	?>
	<div class="fp-container fp-page">
		<article id="post-<?php the_ID(); ?>" <?php post_class( 'fp-prose fp-entry' ); ?>>
			<?php
			if ( has_post_thumbnail() ) {
				the_post_thumbnail( 'large', array( 'class' => 'fp-entry__image' ) );
			}
			the_content();
			wp_link_pages();
			?>
		</article>
	</div>
	<?php
	if ( comments_open() || get_comments_number() ) {
		echo '<div class="fp-container fp-page">';
		comments_template();
		echo '</div>';
	}
endwhile;

get_footer();
