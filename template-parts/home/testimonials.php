<?php
/**
 * Testimonials.
 *
 * @package FernePay
 */

$fp_items = fernepay_get_testimonials( 6 );
$fp_count = count( $fp_items );
?>
<section class="fp-section fp-reviews" id="reviews">
	<div class="fp-container">
		<?php fernepay_tab_heading( fernepay_mod( 'fp_testimonials_heading' ) ); ?>

		<div class="fp-reviews__grid fp-reviews__grid--<?php echo esc_attr( min( $fp_count, 3 ) ); ?>">
			<?php foreach ( $fp_items as $fp_item ) : ?>
				<figure class="fp-review">
					<?php echo fernepay_icon( 'quote', 'fp-review__mark' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					<div class="fp-review__stars" aria-label="<?php esc_attr_e( 'Five stars', 'fernepay' ); ?>" role="img">
						<?php echo str_repeat( fernepay_icon( 'star' ), 5 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					</div>
					<blockquote>
						<?php if ( $fp_item['headline'] ) : ?>
							<p class="fp-review__headline">&ldquo;<?php echo esc_html( $fp_item['headline'] ); ?>&rdquo;</p>
						<?php endif; ?>
						<div class="fp-review__quote"><?php echo wp_kses_post( $fp_item['quote'] ); ?></div>
					</blockquote>
					<figcaption class="fp-review__by">
						<?php if ( $fp_item['image'] ) : ?>
							<span class="fp-review__avatar"><?php echo wp_kses_post( $fp_item['image'] ); ?></span>
						<?php endif; ?>
						<span>
							<strong><?php echo esc_html( $fp_item['name'] ); ?></strong>
							<?php if ( $fp_item['business'] ) : ?>
								<span class="fp-review__biz"><?php echo esc_html( $fp_item['business'] ); ?></span>
							<?php endif; ?>
						</span>
					</figcaption>
				</figure>
			<?php endforeach; ?>
		</div>
	</div>
</section>
