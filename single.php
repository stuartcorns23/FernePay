<?php
/**
 * Single post.
 *
 * @package FernePay
 */

get_header();

while ( have_posts() ) :
	the_post();
	fernepay_page_header( get_the_title(), esc_html( get_the_date() ) );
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
			<footer class="fp-entry__meta">
				<?php the_category( ', ' ); ?>
				<?php the_tags( '<span class="fp-entry__tags">', ', ', '</span>' ); ?>
			</footer>
		</article>
		<?php
		the_post_navigation(
			array(
				'prev_text' => '<span class="fp-nav-label">' . esc_html__( 'Previous', 'fernepay' ) . '</span> %title',
				'next_text' => '<span class="fp-nav-label">' . esc_html__( 'Next', 'fernepay' ) . '</span> %title',
			)
		);
		if ( comments_open() || get_comments_number() ) {
			comments_template();
		}
		?>
	</div>
	<?php
endwhile;

get_footer();
