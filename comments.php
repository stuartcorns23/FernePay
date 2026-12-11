<?php
/**
 * Comments.
 *
 * @package FernePay
 */

if ( post_password_required() ) {
	return;
}
?>
<section id="comments" class="fp-comments">
	<?php if ( have_comments() ) : ?>
		<h2 class="fp-comments__title"><?php esc_html_e( 'Comments', 'fernepay' ); ?></h2>
		<ol class="fp-comments__list">
			<?php
			wp_list_comments(
				array(
					'style'      => 'ol',
					'short_ping' => true,
				)
			);
			?>
		</ol>
		<?php the_comments_navigation(); ?>
	<?php endif; ?>
	<?php comment_form(); ?>
</section>
