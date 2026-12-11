<?php
/**
 * Welcome / about section. Uses the static front page's content when there is any.
 *
 * @package FernePay
 */

$fp_content = '';
if ( 'page' === get_option( 'show_on_front' ) && have_posts() ) {
	the_post();
	if ( '' !== trim( get_the_content() ) ) {
		$fp_content = apply_filters( 'the_content', get_the_content() ); // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound
	}
	rewind_posts();
}
if ( '' === $fp_content ) {
	$fp_content = wpautop( esc_html( fernepay_mod( 'fp_welcome_text' ) ) );
}

$fp_image_url = fernepay_mod( 'fp_welcome_image' );
if ( ! $fp_image_url && 'page' === get_option( 'show_on_front' ) && has_post_thumbnail( get_option( 'page_on_front' ) ) ) {
	$fp_image_url = get_the_post_thumbnail_url( get_option( 'page_on_front' ), 'large' );
}
?>
<section class="fp-section fp-welcome" id="about">
	<div class="fp-container fp-welcome__grid">
		<div class="fp-welcome__text">
			<?php fernepay_tab_heading( fernepay_mod( 'fp_welcome_heading' ) ); ?>
			<div class="fp-prose">
				<?php echo wp_kses_post( $fp_content ); ?>
			</div>
		</div>
		<div class="fp-welcome__media">
			<?php if ( $fp_image_url ) : ?>
				<img src="<?php echo esc_url( $fp_image_url ); ?>" alt="" loading="lazy" />
			<?php else : ?>
				<div class="fp-welcome__panel">
					<?php echo fernepay_icon( 'mark', 'fp-welcome__mark' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					<p class="fp-welcome__panel-title"><?php echo esc_html( fernepay_mod( 'fp_banner_sub' ) ); ?></p>
					<?php
					$fp_phone = fernepay_mod( 'fp_phone' );
					if ( $fp_phone ) :
						?>
						<a class="fp-welcome__panel-phone" href="<?php echo esc_url( fernepay_phone_href() ); ?>"><?php echo fernepay_icon( 'phone' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php echo esc_html( $fp_phone ); ?></a>
					<?php endif; ?>
				</div>
			<?php endif; ?>
		</div>
	</div>
</section>
