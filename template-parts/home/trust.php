<?php
/**
 * Trust strip under the hero.
 *
 * @package FernePay
 */

$fp_items = fernepay_lines( 'fp_trust_items' );
if ( ! $fp_items ) {
	return;
}
?>
<section class="fp-trust" aria-label="<?php esc_attr_e( 'Why Ferne Pay', 'fernepay' ); ?>">
	<div class="fp-container">
		<ul class="fp-trust__list">
			<?php foreach ( $fp_items as $fp_item ) : ?>
				<li><?php echo fernepay_icon( 'check' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php echo esc_html( $fp_item ); ?></li>
			<?php endforeach; ?>
		</ul>
	</div>
</section>
