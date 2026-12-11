<?php
/**
 * Benefits list with the contract buy-out badge.
 *
 * @package FernePay
 */

$fp_benefits = fernepay_pairs( 'fp_benefits' );
?>
<section class="fp-section fp-benefits">
	<div class="fp-container fp-benefits__grid">
		<div>
			<?php if ( fernepay_mod( 'fp_benefits_heading' ) ) : ?>
				<h2 class="fp-section__title"><?php echo esc_html( fernepay_mod( 'fp_benefits_heading' ) ); ?></h2>
			<?php endif; ?>
			<ul class="fp-benefits__list">
				<?php foreach ( $fp_benefits as $fp_benefit ) : ?>
					<li class="fp-benefit">
						<?php echo fernepay_icon( 'tick', 'fp-benefit__tick' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						<p><strong><?php echo esc_html( $fp_benefit['title'] ); ?></strong><?php echo $fp_benefit['text'] ? ' &ndash; ' . esc_html( $fp_benefit['text'] ) : ''; ?></p>
					</li>
				<?php endforeach; ?>
			</ul>
		</div>
		<?php if ( fernepay_mod( 'fp_buyout_text' ) ) : ?>
			<div class="fp-buyout">
				<p class="fp-buyout__text"><?php echo esc_html( fernepay_mod( 'fp_buyout_text' ) ); ?></p>
				<?php if ( fernepay_mod( 'fp_buyout_small' ) ) : ?>
					<p class="fp-buyout__small"><?php echo esc_html( fernepay_mod( 'fp_buyout_small' ) ); ?></p>
				<?php endif; ?>
			</div>
		<?php endif; ?>
	</div>
</section>
