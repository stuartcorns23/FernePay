<?php
/**
 * How it works.
 *
 * @package FernePay
 */

$fp_steps = fernepay_pairs( 'fp_steps' );
if ( ! $fp_steps ) {
	return;
}
?>
<section class="fp-section fp-steps" id="how-it-works">
	<div class="fp-container">
		<h2 class="fp-section__title fp-section__title--center"><?php echo esc_html( fernepay_mod( 'fp_steps_heading' ) ); ?></h2>
		<ol class="fp-steps__list">
			<?php foreach ( $fp_steps as $fp_n => $fp_step ) : ?>
				<li class="fp-step">
					<span class="fp-step__num" aria-hidden="true"><?php echo esc_html( $fp_n + 1 ); ?></span>
					<h3 class="fp-step__title"><?php echo esc_html( $fp_step['title'] ); ?></h3>
					<p><?php echo esc_html( $fp_step['text'] ); ?></p>
				</li>
			<?php endforeach; ?>
		</ol>
	</div>
</section>
