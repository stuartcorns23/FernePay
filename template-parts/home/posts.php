<?php
/**
 * Latest blog posts (only shown when there are posts and the homepage is a static page).
 *
 * @package FernePay
 */

if ( 'page' !== get_option( 'show_on_front' ) ) {
	return;
}

$fp_posts = new WP_Query(
	array(
		'post_type'           => 'post',
		'posts_per_page'      => 3,
		'ignore_sticky_posts' => true,
		'no_found_rows'       => true,
	)
);
if ( ! $fp_posts->have_posts() ) {
	return;
}
$fp_blog_url = get_option( 'page_for_posts' ) ? get_permalink( get_option( 'page_for_posts' ) ) : '';
?>
<section class="fp-section fp-latest">
	<div class="fp-container">
		<div class="fp-section__head fp-section__head--row">
			<?php fernepay_tab_heading( __( 'Latest news', 'fernepay' ) ); ?>
			<?php if ( $fp_blog_url ) : ?>
				<a class="fp-link-arrow" href="<?php echo esc_url( $fp_blog_url ); ?>"><?php esc_html_e( 'View all posts', 'fernepay' ); ?> <?php echo fernepay_icon( 'arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a>
			<?php endif; ?>
		</div>
		<div class="fp-posts-grid">
			<?php
			while ( $fp_posts->have_posts() ) {
				$fp_posts->the_post();
				get_template_part( 'template-parts/content', 'card' );
			}
			wp_reset_postdata();
			?>
		</div>
	</div>
</section>
