<?php
/**
 * Homepage hero.
 *
 * @package FernePay
 */

$fp_image  = fernepay_mod( 'fp_hero_image' );
$fp_points = fernepay_lines( 'fp_hero_points' );
$fp_style  = $fp_image ? ' style="--fp-hero-image:url(' . esc_url( $fp_image ) . ')"' : '';
?>
<section class="fp-hero<?php echo $fp_image ? ' fp-hero--photo' : ''; ?>"<?php echo $fp_style; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<div class="fp-hero__wedge" aria-hidden="true"></div>
	<div class="fp-container fp-hero__inner">
		<div class="fp-hero__content">
			<?php if ( fernepay_mod( 'fp_hero_eyebrow' ) ) : ?>
				<p class="fp-eyebrow"><?php echo esc_html( fernepay_mod( 'fp_hero_eyebrow' ) ); ?></p>
			<?php endif; ?>
			<h1 class="fp-hero__title"><?php echo esc_html( fernepay_mod( 'fp_hero_heading' ) ); ?></h1>
			<?php if ( fernepay_mod( 'fp_hero_text' ) ) : ?>
				<p class="fp-hero__text"><?php echo esc_html( fernepay_mod( 'fp_hero_text' ) ); ?></p>
			<?php endif; ?>

			<?php if ( $fp_points ) : ?>
				<ul class="fp-hero__points">
					<?php foreach ( $fp_points as $fp_point ) : ?>
						<li><?php echo fernepay_icon( 'check' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php echo esc_html( $fp_point ); ?></li>
					<?php endforeach; ?>
				</ul>
			<?php endif; ?>

			<div class="fp-hero__actions">
				<?php if ( fernepay_mod( 'fp_hero_btn1_text' ) ) : ?>
					<a class="fp-btn fp-btn--green fp-btn--lg" href="<?php echo esc_url( fernepay_mod( 'fp_hero_btn1_url' ) ); ?>"><?php echo esc_html( fernepay_mod( 'fp_hero_btn1_text' ) ); ?> <?php echo fernepay_icon( 'arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a>
				<?php endif; ?>
				<?php if ( fernepay_mod( 'fp_hero_btn2_text' ) ) : ?>
					<a class="fp-btn fp-btn--outline-light fp-btn--lg" href="<?php echo esc_url( fernepay_mod( 'fp_hero_btn2_url' ) ); ?>"><?php echo esc_html( fernepay_mod( 'fp_hero_btn2_text' ) ); ?></a>
				<?php endif; ?>
			</div>
		</div>

		<div class="fp-hero__visual">
			<?php if ( ! $fp_image ) : ?>
				<?php get_template_part( 'template-parts/hero-illustration' ); ?>
			<?php endif; ?>

			<?php if ( fernepay_mod( 'fp_savings_value' ) ) : ?>
				<div class="fp-badge fp-hero__badge">
					<span class="fp-badge__label"><?php echo esc_html( fernepay_mod( 'fp_savings_label' ) ); ?></span>
					<span class="fp-badge__value"><?php echo esc_html( fernepay_mod( 'fp_savings_value' ) ); ?></span>
					<?php if ( fernepay_mod( 'fp_savings_small' ) ) : ?>
						<span class="fp-badge__small"><?php echo esc_html( fernepay_mod( 'fp_savings_small' ) ); ?></span>
					<?php endif; ?>
				</div>
			<?php endif; ?>

			<div class="fp-hero__cards"><?php fernepay_card_badges(); ?></div>
		</div>
	</div>
</section>
