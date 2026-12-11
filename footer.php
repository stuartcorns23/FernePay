<?php
/**
 * Site footer.
 *
 * @package FernePay
 */

$fp_phone   = fernepay_mod( 'fp_phone' );
$fp_email   = fernepay_mod( 'fp_email' );
$fp_hours   = fernepay_mod( 'fp_hours' );
$fp_address = fernepay_lines( 'fp_address' );
?>
</main>

<footer class="fp-footer">
	<div class="fp-footer__cta">
		<div class="fp-container fp-footer__cta-inner">
			<p class="fp-footer__cta-text"><?php echo esc_html( fernepay_mod( 'fp_banner_sub' ) ); ?></p>
			<div class="fp-footer__cta-actions">
				<?php if ( $fp_phone ) : ?>
					<a class="fp-btn fp-btn--outline-light" href="<?php echo esc_url( fernepay_phone_href() ); ?>"><?php echo fernepay_icon( 'phone' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?> <?php echo esc_html( $fp_phone ); ?></a>
				<?php endif; ?>
				<a class="fp-btn fp-btn--white" href="<?php echo esc_url( is_front_page() ? '#quote' : home_url( '/#quote' ) ); ?>"><?php echo esc_html( fernepay_mod( 'fp_header_cta_text' ) ); ?></a>
			</div>
		</div>
	</div>

	<div class="fp-container fp-footer__grid">
		<div class="fp-footer__col fp-footer__col--brand">
			<?php fernepay_logo( 'light' ); ?>
			<p><?php echo esc_html( fernepay_mod( 'fp_footer_about' ) ); ?></p>
			<?php fernepay_card_badges(); ?>
		</div>

		<div class="fp-footer__col">
			<h2 class="fp-footer__title"><?php esc_html_e( 'Navigation', 'fernepay' ); ?></h2>
			<?php
			wp_nav_menu(
				array(
					'theme_location' => has_nav_menu( 'footer' ) ? 'footer' : 'primary',
					'container'      => false,
					'menu_class'     => 'fp-footer__menu',
					'fallback_cb'    => 'fernepay_menu_fallback',
					'depth'          => 1,
				)
			);
			?>
		</div>

		<div class="fp-footer__col">
			<h2 class="fp-footer__title"><?php esc_html_e( 'Where are we?', 'fernepay' ); ?></h2>
			<?php if ( $fp_address ) : ?>
				<address class="fp-footer__address">
					<?php echo fernepay_icon( 'pin' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					<span><?php echo implode( '<br />', array_map( 'esc_html', $fp_address ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
				</address>
			<?php endif; ?>
		</div>

		<div class="fp-footer__col">
			<h2 class="fp-footer__title"><?php esc_html_e( 'Get in touch', 'fernepay' ); ?></h2>
			<ul class="fp-footer__contact">
				<?php if ( $fp_phone ) : ?>
					<li><a href="<?php echo esc_url( fernepay_phone_href() ); ?>"><?php echo fernepay_icon( 'phone' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php echo esc_html( $fp_phone ); ?></a></li>
				<?php endif; ?>
				<?php if ( $fp_email ) : ?>
					<li><a href="<?php echo esc_url( 'mailto:' . antispambot( $fp_email ) ); ?>"><?php echo fernepay_icon( 'mail' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php echo esc_html( antispambot( $fp_email ) ); ?></a></li>
				<?php endif; ?>
				<?php if ( $fp_hours ) : ?>
					<li><?php echo esc_html( $fp_hours ); ?></li>
				<?php endif; ?>
			</ul>
			<?php fernepay_social_links(); ?>
		</div>
	</div>

	<div class="fp-footer__bottom">
		<div class="fp-container">
			<p>&copy; <?php echo esc_html( gmdate( 'Y' ) ); ?> <?php echo esc_html( fernepay_mod( 'fp_copyright' ) ); ?></p>
			<?php if ( fernepay_mod( 'fp_smallprint' ) ) : ?>
				<p class="fp-footer__smallprint"><?php echo nl2br( esc_html( fernepay_mod( 'fp_smallprint' ) ) ); ?></p>
			<?php endif; ?>
			<?php
			if ( function_exists( 'the_privacy_policy_link' ) ) {
				the_privacy_policy_link( '<p class="fp-footer__privacy">', '</p>' );
			}
			?>
		</div>
	</div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
