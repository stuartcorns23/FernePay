<?php
/**
 * Green "best deal" banner.
 *
 * @package FernePay
 */

?>
<section class="fp-banner">
	<div class="fp-container fp-banner__inner">
		<div>
			<h2 class="fp-banner__title"><?php echo esc_html( fernepay_mod( 'fp_banner_heading' ) ); ?></h2>
			<p class="fp-banner__sub"><?php echo esc_html( fernepay_mod( 'fp_banner_sub' ) ); ?></p>
		</div>
		<?php echo fernepay_speed_lines( 'fp-banner__speed' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
	</div>
</section>
