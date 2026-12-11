<?php
/**
 * Enquiry / quote section.
 *
 * @package FernePay
 */

$fp_phone = fernepay_mod( 'fp_phone' );
$fp_email = fernepay_mod( 'fp_email' );
?>
<section class="fp-section fp-quote" id="quote">
	<div class="fp-container fp-quote__grid">
		<div class="fp-quote__intro">
			<h2 class="fp-section__title"><?php echo esc_html( fernepay_mod( 'fp_quote_heading' ) ); ?></h2>
			<p><?php echo esc_html( fernepay_mod( 'fp_quote_text' ) ); ?></p>
			<ul class="fp-quote__contact">
				<?php if ( $fp_phone ) : ?>
					<li><a href="<?php echo esc_url( fernepay_phone_href() ); ?>"><?php echo fernepay_icon( 'phone' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><span><small><?php esc_html_e( 'Call us', 'fernepay' ); ?></small><?php echo esc_html( $fp_phone ); ?></span></a></li>
				<?php endif; ?>
				<?php if ( $fp_email ) : ?>
					<li><a href="<?php echo esc_url( 'mailto:' . antispambot( $fp_email ) ); ?>"><?php echo fernepay_icon( 'mail' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><span><small><?php esc_html_e( 'Email us', 'fernepay' ); ?></small><?php echo esc_html( antispambot( $fp_email ) ); ?></span></a></li>
				<?php endif; ?>
			</ul>
			<?php fernepay_card_badges(); ?>
		</div>
		<div class="fp-quote__form">
			<?php fernepay_enquiry_form(); ?>
		</div>
	</div>
</section>
