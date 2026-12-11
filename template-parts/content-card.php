<?php
/**
 * Post card used in archives and the homepage.
 *
 * @package FernePay
 */

?>
<article id="post-<?php the_ID(); ?>" <?php post_class( 'fp-post-card' ); ?>>
	<a class="fp-post-card__media" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
		<?php
		if ( has_post_thumbnail() ) {
			the_post_thumbnail( 'fernepay-card' );
		} else {
			echo fernepay_speed_lines( 'fp-post-card__placeholder' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		}
		?>
	</a>
	<div class="fp-post-card__body">
		<p class="fp-post-card__date"><?php echo esc_html( get_the_date() ); ?></p>
		<h3 class="fp-post-card__title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
		<div class="fp-post-card__excerpt"><?php the_excerpt(); ?></div>
		<a class="fp-link-arrow" href="<?php the_permalink(); ?>"><?php esc_html_e( 'Read more', 'fernepay' ); ?> <?php echo fernepay_icon( 'arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><span class="screen-reader-text"> <?php the_title(); ?></span></a>
	</div>
</article>
