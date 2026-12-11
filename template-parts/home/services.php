<?php
/**
 * Services cards.
 *
 * @package FernePay
 */

$fp_icons    = array( 1 => 'terminal', 2 => 'online', 3 => 'pos', 4 => 'contract' );
$fp_services = array();
foreach ( $fp_icons as $fp_i => $fp_icon ) {
	$fp_title = fernepay_mod( "fp_service_{$fp_i}_title" );
	if ( $fp_title ) {
		$fp_services[] = array(
			'icon'  => $fp_icon,
			'title' => $fp_title,
			'text'  => fernepay_mod( "fp_service_{$fp_i}_text" ),
			'url'   => fernepay_mod( "fp_service_{$fp_i}_url" ),
		);
	}
}
if ( ! $fp_services ) {
	return;
}
?>
<section class="fp-section fp-services" id="services">
	<div class="fp-container">
		<div class="fp-section__head">
			<?php fernepay_tab_heading( fernepay_mod( 'fp_services_heading' ) ); ?>
			<?php if ( fernepay_mod( 'fp_services_intro' ) ) : ?>
				<p class="fp-section__intro"><?php echo esc_html( fernepay_mod( 'fp_services_intro' ) ); ?></p>
			<?php endif; ?>
		</div>
		<div class="fp-cards-grid">
			<?php foreach ( $fp_services as $fp_service ) : ?>
				<article class="fp-card">
					<?php echo fernepay_icon( $fp_service['icon'], 'fp-card__icon' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					<h3 class="fp-card__title"><?php echo esc_html( $fp_service['title'] ); ?></h3>
					<p class="fp-card__text"><?php echo esc_html( $fp_service['text'] ); ?></p>
					<a class="fp-card__link" href="<?php echo esc_url( $fp_service['url'] ? $fp_service['url'] : '#quote' ); ?>">
						<?php echo $fp_service['url'] ? esc_html__( 'Learn more', 'fernepay' ) : esc_html__( 'Get a quote', 'fernepay' ); ?>
						<?php echo fernepay_icon( 'arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						<span class="screen-reader-text"><?php echo esc_html( $fp_service['title'] ); ?></span>
					</a>
				</article>
			<?php endforeach; ?>
		</div>
	</div>
</section>
