<?php
/**
 * Fallback template: blog index, archives and search results.
 *
 * @package FernePay
 */

get_header();

if ( is_home() && ! is_front_page() ) {
	$fp_title = single_post_title( '', false );
	$fp_sub   = '';
} elseif ( is_search() ) {
	/* translators: %s: search query */
	$fp_title = sprintf( __( 'Search results for &ldquo;%s&rdquo;', 'fernepay' ), esc_html( get_search_query() ) );
	$fp_sub   = '';
} elseif ( is_archive() ) {
	$fp_title = get_the_archive_title();
	$fp_sub   = get_the_archive_description();
} else {
	$fp_title = __( 'News', 'fernepay' );
	$fp_sub   = '';
}

fernepay_page_header( $fp_title, $fp_sub );
?>
<div class="fp-container fp-layout<?php echo is_active_sidebar( 'sidebar-1' ) ? ' fp-layout--sidebar' : ''; ?>">
	<div class="fp-layout__main">
		<?php if ( have_posts() ) : ?>
			<div class="fp-posts-grid fp-posts-grid--archive">
				<?php
				while ( have_posts() ) {
					the_post();
					get_template_part( 'template-parts/content', 'card' );
				}
				?>
			</div>
			<?php
			the_posts_pagination(
				array(
					'prev_text' => __( 'Previous', 'fernepay' ),
					'next_text' => __( 'Next', 'fernepay' ),
				)
			);
			?>
		<?php else : ?>
			<div class="fp-prose">
				<p><?php esc_html_e( 'Nothing was found here. Try a search instead.', 'fernepay' ); ?></p>
				<?php get_search_form(); ?>
			</div>
		<?php endif; ?>
	</div>
	<?php if ( is_active_sidebar( 'sidebar-1' ) ) : ?>
		<aside class="fp-layout__side"><?php dynamic_sidebar( 'sidebar-1' ); ?></aside>
	<?php endif; ?>
</div>
<?php
get_footer();
