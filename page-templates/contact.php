<?php
/**
 * Template Name: Contact page
 *
 * Page content on the left, contact details and the enquiry form on the right.
 *
 * @package FernePay
 */

get_header();

while ( have_posts() ) :
	the_post();
	fernepay_page_header( get_the_title(), has_excerpt() ? esc_html( get_the_excerpt() ) : '' );
	$fp_address = fernepay_lines( 'fp_address' );
	?>
	<section class="fp-section fp-quote fp-quote--page" id="quote">
		<div class="fp-container fp-quote__grid">
			<div class="fp-quote__intro">
				<div class="fp-prose"><?php the_content(); ?></div>
				<ul class="fp-quote__contact">
					<?php if ( fernepay_mod( 'fp_phone' ) ) : ?>
						<li><a href="<?php echo esc_url( fernepay_phone_href() ); ?>"><?php echo fernepay_icon( 'phone' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><span><small><?php esc_html_e( 'Call us', 'fernepay' ); ?></small><?php echo esc_html( fernepay_mod( 'fp_phone' ) ); ?></span></a></li>
					<?php endif; ?>
					<?php if ( fernepay_mod( 'fp_email' ) ) : ?>
						<li><a href="<?php echo esc_url( 'mailto:' . antispambot( fernepay_mod( 'fp_email' ) ) ); ?>"><?php echo fernepay_icon( 'mail' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><span><small><?php esc_html_e( 'Email us', 'fernepay' ); ?></small><?php echo esc_html( antispambot( fernepay_mod( 'fp_email' ) ) ); ?></span></a></li>
					<?php endif; ?>
					<?php if ( $fp_address ) : ?>
						<li><span class="fp-quote__addr"><?php echo fernepay_icon( 'pin' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><span><small><?php esc_html_e( 'Find us', 'fernepay' ); ?></small><?php echo implode( ', ', array_map( 'esc_html', $fp_address ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span></span></li>
					<?php endif; ?>
				</ul>
			</div>
			<div class="fp-quote__form">
				<h2 class="fp-quote__form-title"><?php echo esc_html( fernepay_mod( 'fp_quote_heading' ) ); ?></h2>
				<?php fernepay_enquiry_form(); ?>
			</div>
		</div>
	</section>
	<?php
endwhile;

get_footer();
