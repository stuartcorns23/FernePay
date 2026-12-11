<?php
/**
 * Helper functions used in templates.
 *
 * @package FernePay
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Default values for every Customizer setting. Templates read settings through
 * fernepay_mod() so a fresh install shows sensible Ferne Pay content.
 *
 * @return array
 */
function fernepay_defaults() {
	static $defaults = null;
	if ( null !== $defaults ) {
		return $defaults;
	}

	$defaults = array(
		// Contact details.
		'fp_phone'              => '07334 343343',
		'fp_email'              => 'info@fernepay.co.uk',
		'fp_address'            => "Ferne Pay\n85 Kingsway Road\nWolverhampton\nWV10 0SU",
		'fp_hours'              => '',
		'fp_facebook'           => '',
		'fp_instagram'          => '',
		'fp_linkedin'           => '',
		'fp_x'                  => '',

		// Header.
		'fp_header_cta_text'    => __( 'Get a free quote', 'fernepay' ),
		'fp_header_cta_url'     => '#quote',

		// Hero.
		'fp_hero_eyebrow'       => __( 'Card payments for UK businesses', 'fernepay' ),
		'fp_hero_heading'       => __( 'Are you getting the best deal from your merchant services provider?', 'fernepay' ),
		'fp_hero_text'          => __( 'We do the leg work so you don\'t have to. Ferne Pay reviews what you pay today, compares the market and moves you to a better deal.', 'fernepay' ),
		'fp_hero_points'        => implode(
			"\n",
			array(
				__( 'Save up to 70% on your card processing costs', 'fernepay' ),
				__( 'We will buy out your existing contract*', 'fernepay' ),
				__( 'A local account manager who is always on hand', 'fernepay' ),
			)
		),
		'fp_hero_btn1_text'     => __( 'See what you could save', 'fernepay' ),
		'fp_hero_btn1_url'      => '#quote',
		'fp_hero_btn2_text'     => __( 'How it works', 'fernepay' ),
		'fp_hero_btn2_url'      => '#how-it-works',
		'fp_hero_image'         => '',
		'fp_savings_label'      => __( 'Save up to', 'fernepay' ),
		'fp_savings_value'      => '70%',
		'fp_savings_small'      => __( 'T&Cs apply', 'fernepay' ),

		// Trust strip.
		'fp_trust_items'        => implode(
			"\n",
			array(
				__( 'Independent UK broker', 'fernepay' ),
				__( 'Based in Wolverhampton', 'fernepay' ),
				__( 'Free, no-obligation statement review', 'fernepay' ),
				__( 'Visa, Mastercard & Amex', 'fernepay' ),
			)
		),

		// Welcome.
		'fp_welcome_heading'    => __( 'Welcome to Ferne Pay', 'fernepay' ),
		'fp_welcome_text'       => implode(
			"\n\n",
			array(
				__( 'Ferne Pay helps businesses across the UK take card payments for less. Card processing charges are often hard to compare, and many businesses stay on rates that no longer suit them simply because switching feels like hard work.', 'fernepay' ),
				__( 'That is where we come in. Send us a recent merchant statement and we will look at exactly what you are paying, compare it with what is available, and come back to you with a clear recommendation.', 'fernepay' ),
				__( 'If you decide to move, we handle the paperwork and the changeover, and your account manager stays on hand afterwards should you need them.', 'fernepay' ),
			)
		),
		'fp_welcome_image'      => '',

		// Banner.
		'fp_banner_heading'     => __( 'Are you getting the best deal from your provider?', 'fernepay' ),
		'fp_banner_sub'         => __( 'We do the leg work so you don\'t have to!', 'fernepay' ),

		// Benefits.
		'fp_benefits_heading'   => __( 'Why businesses switch to Ferne Pay', 'fernepay' ),
		'fp_benefits'           => implode(
			"\n",
			array(
				__( 'Lower fees | We compare rates across providers and show you, line by line, where you could save.', 'fernepay' ),
				__( 'A seamless switch | We take care of the paperwork and the changeover so your takings are not disrupted.', 'fernepay' ),
				__( 'Ongoing support | Your account manager is a real person you can call whenever you need help.', 'fernepay' ),
			)
		),
		'fp_buyout_text'        => __( 'We will buy out your existing contract', 'fernepay' ),
		'fp_buyout_small'       => __( 'T&Cs apply', 'fernepay' ),

		// Services.
		'fp_services_heading'   => __( 'Our services', 'fernepay' ),
		'fp_services_intro'     => __( 'Whether you trade over the counter, on the move or online, we will find the right way for you to take payments.', 'fernepay' ),
		'fp_service_1_title'    => __( 'Card machines', 'fernepay' ),
		'fp_service_1_text'     => __( 'Countertop, portable and mobile card terminals, including contactless, Apple Pay and Google Pay.', 'fernepay' ),
		'fp_service_1_url'      => '',
		'fp_service_2_title'    => __( 'Online payments', 'fernepay' ),
		'fp_service_2_text'     => __( 'Payment gateways, pay-by-link and virtual terminals so customers can pay you online or over the phone.', 'fernepay' ),
		'fp_service_2_url'      => '',
		'fp_service_3_title'    => __( 'EPOS systems', 'fernepay' ),
		'fp_service_3_text'     => __( 'Point-of-sale systems for retail and hospitality that work hand in hand with your card payments.', 'fernepay' ),
		'fp_service_3_url'      => '',
		'fp_service_4_title'    => __( 'Contract buy-out', 'fernepay' ),
		'fp_service_4_text'     => __( 'Tied into a contract that no longer works for you? Ask us about buying out your existing agreement.', 'fernepay' ),
		'fp_service_4_url'      => '',

		// How it works.
		'fp_steps_heading'      => __( 'How it works', 'fernepay' ),
		'fp_steps'              => implode(
			"\n",
			array(
				__( 'Send us a statement | Share a recent merchant statement, or simply tell us what you pay now.', 'fernepay' ),
				__( 'We compare the market | We review your costs and find the deal that suits your business best.', 'fernepay' ),
				__( 'Switch and save | Happy with the quote? We handle the switch while you get on with running your business.', 'fernepay' ),
			)
		),

		// Testimonials.
		'fp_testimonials_heading' => __( 'What our customers say', 'fernepay' ),

		// Quote / enquiry.
		'fp_quote_heading'      => __( 'Contact your local Account Manager today', 'fernepay' ),
		'fp_quote_text'         => __( 'Tell us a little about your business and we will be in touch to show you what you could save. There is no cost and no obligation.', 'fernepay' ),
		'fp_form_shortcode'     => '',
		'fp_form_recipient'     => '',

		// Footer.
		'fp_footer_about'       => __( 'Independent card payment and merchant services specialists. We do the leg work so you don\'t have to.', 'fernepay' ),
		'fp_copyright'          => __( 'Ferne Pay. All rights reserved.', 'fernepay' ),
		'fp_smallprint'         => '',
	);

	return $defaults;
}

/**
 * Read a theme setting with its Ferne Pay default.
 *
 * @param string $key Setting key.
 * @return string
 */
function fernepay_mod( $key ) {
	$defaults = fernepay_defaults();
	$default  = isset( $defaults[ $key ] ) ? $defaults[ $key ] : '';
	return get_theme_mod( $key, $default );
}

/**
 * Split a textarea setting into non-empty lines.
 *
 * @param string $key Setting key.
 * @return array
 */
function fernepay_lines( $key ) {
	$lines = preg_split( '/\r\n|\r|\n/', (string) fernepay_mod( $key ) );
	return array_values( array_filter( array_map( 'trim', $lines ) ) );
}

/**
 * Split "Title | text" lines into pairs.
 *
 * @param string $key Setting key.
 * @return array[] Each item has 'title' and 'text'.
 */
function fernepay_pairs( $key ) {
	$items = array();
	foreach ( fernepay_lines( $key ) as $line ) {
		$parts   = array_map( 'trim', explode( '|', $line, 2 ) );
		$items[] = array(
			'title' => $parts[0],
			'text'  => isset( $parts[1] ) ? $parts[1] : '',
		);
	}
	return $items;
}

/**
 * A tel: link for the configured phone number.
 *
 * @return string
 */
function fernepay_phone_href() {
	return 'tel:' . preg_replace( '/[^0-9+]/', '', fernepay_mod( 'fp_phone' ) );
}

/**
 * Print the site logo: the Custom Logo if one is set, otherwise the bundled
 * Ferne Pay mark with an HTML wordmark.
 *
 * @param string $variant 'default' or 'light' (for dark backgrounds).
 */
function fernepay_logo( $variant = 'default' ) {
	if ( 'default' === $variant && has_custom_logo() ) {
		the_custom_logo();
		return;
	}
	?>
	<a class="fp-logo fp-logo--<?php echo esc_attr( $variant ); ?>" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home">
		<?php echo fernepay_icon( 'mark', 'fp-logo__mark' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
		<span class="fp-logo__word"><span class="fp-logo__ferne">Ferne</span><span class="fp-logo__pay">Pay</span></span>
		<span class="screen-reader-text"><?php bloginfo( 'name' ); ?></span>
	</a>
	<?php
}

/**
 * Decorative "speed lines" taken from the logo, used beside section headings.
 *
 * @param string $class Extra class.
 * @return string SVG markup.
 */
function fernepay_speed_lines( $class = '' ) {
	return '<svg class="fp-speed ' . esc_attr( $class ) . '" viewBox="0 0 120 60" aria-hidden="true" focusable="false">'
		. '<rect x="30" y="0" width="70" height="10" rx="5"/>'
		. '<rect x="0" y="16" width="70" height="10" rx="5"/><rect x="80" y="16" width="40" height="10" rx="5"/>'
		. '<rect x="20" y="32" width="80" height="10" rx="5"/>'
		. '<rect x="40" y="48" width="70" height="10" rx="5"/></svg>';
}

/**
 * Inline SVG icons.
 *
 * @param string $name  Icon name.
 * @param string $class Extra class.
 * @return string SVG markup.
 */
function fernepay_icon( $name, $class = '' ) {
	$icons = array(
		'mark'     => '<svg viewBox="0 0 161 123" aria-hidden="true" focusable="false"><path fill="#3db54a" d="M161,61.4c0,3.6-1.7,6.7-4.3,8.7l-1.5.9-77,49.4-2.1,1.4c-1.5.7-3.1,1.1-4.8,1.1-6.1,0-11-4.9-11-11v-8.3h-24.1c-1.2,0-2.2-1-2.2-2.2v-2.8c0-1.2,1-2.2,2.2-2.2h37.8c1.8,0,3.3-1.5,3.3-3.3v-16.7c0-4.2,3.4-7.6,7.6-7.6h0s22.2,0,22.2,0c3.7,0,6.7-3,6.7-6.7s-.8-3.7-2.1-5c-1.3-1.3-3.1-2.1-5-2.1h-22.3c-4-.2-7.2-3.5-7.2-7.6s3.1-7.2,7-7.5h0s23.2,0,23.2,0c3.7,0,6.7-3,6.7-6.7s-.8-3.7-2.1-5c-1.3-1.3-3-2.1-5-2.1H39.3c-1.2,0-2.2-1-2.2-2.2v-2.8c0-1.2,1-2.2,2.2-2.2h21v-8.3c0-6.1,4.9-11,11-11s3.9.5,5.5,1.5l.8.5,77.6,49.8,1.5.9c2.6,2,4.3,5.2,4.3,8.7Z"/><g fill="#3db54a"><path d="M59.3,39.3c0,1.4-1.1,2.4-2.5,2.4H23.1c-1.4,0-2.7-1.1-2.7-2.4v-3.7c0-1.4,1.3-2.4,2.7-2.4h33.6c1.4,0,2.5,1.1,2.5,2.4v3.7Z"/><path d="M59.3,51.7c0-1.4-1.1-2.6-2.5-2.6H11.1c-1.4,0-2.6,1.2-2.6,2.6v3.1c0,1.4,1.2,2.4,2.6,2.4h45.7c1.4,0,2.5-1.1,2.5-2.4v-3.1Z"/><path d="M14.4,70.6c0,1.4-1.3,2.6-2.7,2.6H2.6c-1.4,0-2.6-1.2-2.6-2.6v-2.1c0-1.4,1.2-2.4,2.6-2.4h9.1c1.4,0,2.7,1.1,2.7,2.4v2.1Z"/><path d="M59.3,72c0,1.4-1.1,2.5-2.5,2.5H23.1c-1.4,0-2.7-1.1-2.7-2.5v-3.5c0-1.4,1.3-2.4,2.7-2.4h33.6c1.4,0,2.5,1.1,2.5,2.4v3.5Z"/><path d="M31.4,87.3c0,1.4-1,2.5-2.4,2.5h-8.9c-1.4,0-2.6-1.1-2.6-2.5v-2.1c0-1.4,1.2-2.5,2.6-2.5h8.9c1.4,0,2.4,1.1,2.4,2.5v2.1Z"/><path d="M59.3,87.3c0,1.4-1.1,2.5-2.5,2.5h-15.6c-1.4,0-2.6-1.1-2.6-2.5v-2.1c0-1.4,1.2-2.5,2.6-2.5h15.6c1.4,0,2.5,1.1,2.5,2.5v2.1Z"/></g></svg>',
		'phone'    => '<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path fill="currentColor" d="M6.6 10.8a15.1 15.1 0 0 0 6.6 6.6l2.2-2.2c.3-.3.7-.4 1-.2 1.1.4 2.3.6 3.6.6.6 0 1 .4 1 1V20c0 .6-.4 1-1 1A17 17 0 0 1 3 4c0-.6.4-1 1-1h3.5c.6 0 1 .4 1 1 0 1.3.2 2.5.6 3.6.1.3 0 .7-.2 1l-2.3 2.2Z"/></svg>',
		'mail'     => '<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path fill="currentColor" d="M20 4H4a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V6a2 2 0 0 0-2-2Zm0 4-8 5-8-5V6l8 5 8-5v2Z"/></svg>',
		'pin'      => '<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path fill="currentColor" d="M12 2a7 7 0 0 0-7 7c0 5.3 7 13 7 13s7-7.7 7-13a7 7 0 0 0-7-7Zm0 9.5A2.5 2.5 0 1 1 12 6.5a2.5 2.5 0 0 1 0 5Z"/></svg>',
		'check'    => '<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path fill="currentColor" d="M9 16.2 4.8 12l-1.4 1.4L9 19 21 7l-1.4-1.4L9 16.2Z"/></svg>',
		'tick'     => '<svg viewBox="0 0 48 36" aria-hidden="true" focusable="false"><path fill="currentColor" d="M2 20c5-1 9 2 14 9C23 16 34 6 46 1c-12 9-21 20-28 33-1 1-3 1-4 0C11 28 7 23 2 20Z"/></svg>',
		'arrow'    => '<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path fill="currentColor" d="M13.2 5.3 11.8 6.7l4.3 4.3H4v2h12.1l-4.3 4.3 1.4 1.4L20 12l-6.8-6.7Z"/></svg>',
		'terminal' => '<svg viewBox="0 0 48 48" aria-hidden="true" focusable="false"><rect x="11" y="3" width="26" height="42" rx="5" fill="none" stroke="currentColor" stroke-width="3"/><rect x="16" y="8" width="16" height="11" rx="2" fill="currentColor" opacity=".25"/><g fill="currentColor"><circle cx="18" cy="25" r="2"/><circle cx="24" cy="25" r="2"/><circle cx="30" cy="25" r="2"/><circle cx="18" cy="31" r="2"/><circle cx="24" cy="31" r="2"/><circle cx="30" cy="31" r="2"/><circle cx="18" cy="37" r="2"/><circle cx="24" cy="37" r="2"/><circle cx="30" cy="37" r="2"/></g></svg>',
		'online'   => '<svg viewBox="0 0 48 48" aria-hidden="true" focusable="false"><rect x="3" y="7" width="42" height="28" rx="4" fill="none" stroke="currentColor" stroke-width="3"/><path d="M16 42h16M24 35v7" stroke="currentColor" stroke-width="3" stroke-linecap="round"/><rect x="12" y="15" width="24" height="13" rx="2" fill="currentColor" opacity=".25"/><path d="M12 20h24" stroke="currentColor" stroke-width="3"/></svg>',
		'pos'      => '<svg viewBox="0 0 48 48" aria-hidden="true" focusable="false"><rect x="6" y="5" width="36" height="24" rx="3" fill="none" stroke="currentColor" stroke-width="3"/><path d="M18 29l-3 9h18l-3-9" fill="none" stroke="currentColor" stroke-width="3" stroke-linejoin="round"/><path d="M10 43h28" stroke="currentColor" stroke-width="3" stroke-linecap="round"/><path d="M12 22l6-6 5 4 8-9" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/></svg>',
		'contract' => '<svg viewBox="0 0 48 48" aria-hidden="true" focusable="false"><path d="M12 4h17l9 9v31H12z" fill="none" stroke="currentColor" stroke-width="3" stroke-linejoin="round"/><path d="M29 4v9h9" fill="none" stroke="currentColor" stroke-width="3" stroke-linejoin="round"/><path d="M18 22h14M18 28h14" stroke="currentColor" stroke-width="3" stroke-linecap="round"/><path d="M18 36l3 3 7-7" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/></svg>',
		'quote'    => '<svg viewBox="0 0 48 48" aria-hidden="true" focusable="false"><path fill="currentColor" d="M6 34c0-9 4-18 13-22l2 4c-5 3-7 7-7 10h6v12H6v-4Zm22 0c0-9 4-18 13-22l2 4c-5 3-7 7-7 10h6v12H28v-4Z"/></svg>',
		'star'     => '<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path fill="currentColor" d="m12 17.3 6.2 3.7-1.7-7 5.5-4.8-7.2-.6L12 2 9.2 8.6 2 9.2l5.5 4.8-1.7 7z"/></svg>',
		'facebook' => '<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path fill="currentColor" d="M14 8V6c0-.8.2-1.3 1.4-1.3H17V1.2C16.7 1.1 15.6 1 14.3 1 11.6 1 10 2.6 10 5.6V8H7v3.6h3V23h4V11.6h3l.5-3.6H14Z"/></svg>',
		'instagram' => '<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path fill="currentColor" d="M12 7a5 5 0 1 0 0 10 5 5 0 0 0 0-10Zm0 8.2a3.2 3.2 0 1 1 0-6.4 3.2 3.2 0 0 1 0 6.4ZM17.3 5.5a1.2 1.2 0 1 0 0 2.4 1.2 1.2 0 0 0 0-2.4ZM21.9 7c-.1-1.6-.4-3-1.6-4.2C19.1 1.6 17.6 1.2 16 1.1 14.4 1 9.6 1 8 1.1c-1.6.1-3 .4-4.2 1.6C2.6 3.9 2.2 5.4 2.1 7 2 8.6 2 13.4 2.1 15c.1 1.6.4 3 1.6 4.2 1.2 1.2 2.6 1.6 4.2 1.6 1.6.1 6.4.1 8 0 1.6-.1 3-.4 4.2-1.6 1.2-1.2 1.6-2.6 1.6-4.2.1-1.6.1-6.4.2-8Zm-2.1 9.7a3.2 3.2 0 0 1-1.8 1.8c-1.3.5-4.3.4-5.7.4s-4.4.1-5.7-.4a3.2 3.2 0 0 1-1.8-1.8c-.5-1.3-.4-4.3-.4-5.7s-.1-4.4.4-5.7a3.2 3.2 0 0 1 1.8-1.8c1.3-.5 4.3-.4 5.7-.4s4.4-.1 5.7.4a3.2 3.2 0 0 1 1.8 1.8c.5 1.3.4 4.3.4 5.7s.1 4.4-.4 5.7Z"/></svg>',
		'linkedin' => '<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path fill="currentColor" d="M4.98 3.5a2.5 2.5 0 1 1 0 5 2.5 2.5 0 0 1 0-5ZM3 9.5h4V21H3V9.5Zm6.5 0h3.8v1.6h.1c.5-1 1.8-2 3.8-2 4 0 4.8 2.6 4.8 6V21h-4v-5.1c0-1.2 0-2.8-1.7-2.8s-2 1.3-2 2.7V21h-4V9.5Z"/></svg>',
		'x'        => '<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path fill="currentColor" d="M17.8 2H21l-7 8 8.2 12h-6.4l-5-7.3L5 22H1.8l7.5-8.6L1.4 2H8l4.5 6.6L17.8 2Zm-1.1 18h1.8L7.4 3.9H5.5L16.7 20Z"/></svg>',
		'menu'     => '<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path fill="currentColor" d="M3 6h18v2H3zM3 11h18v2H3zM3 16h18v2H3z"/></svg>',
		'close'    => '<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path fill="currentColor" d="m6.4 5 5.6 5.6L17.6 5 19 6.4 13.4 12l5.6 5.6-1.4 1.4-5.6-5.6L6.4 19 5 17.6l5.6-5.6L5 6.4z"/></svg>',
	);

	if ( ! isset( $icons[ $name ] ) ) {
		return '';
	}

	return '<span class="fp-icon fp-icon--' . esc_attr( $name ) . ( $class ? ' ' . esc_attr( $class ) : '' ) . '">' . $icons[ $name ] . '</span>';
}

/**
 * Card scheme badges (text-based, so no third-party artwork is bundled).
 */
function fernepay_card_badges() {
	?>
	<ul class="fp-cards" aria-label="<?php esc_attr_e( 'Accepted cards', 'fernepay' ); ?>">
		<li class="fp-cards__item fp-cards__item--visa">VISA</li>
		<li class="fp-cards__item fp-cards__item--mc"><span></span><span></span><em>mastercard</em></li>
		<li class="fp-cards__item fp-cards__item--amex">AMEX</li>
	</ul>
	<?php
}

/**
 * Green tab section heading as used on the mockup.
 *
 * @param string $text Heading text.
 * @param string $tag  Heading tag.
 * @param string $id   Optional id attribute.
 */
function fernepay_tab_heading( $text, $tag = 'h2', $id = '' ) {
	printf(
		'<%1$s class="fp-tab-heading"%3$s><span>%2$s</span>%4$s</%1$s>',
		tag_escape( $tag ),
		esc_html( $text ),
		$id ? ' id="' . esc_attr( $id ) . '"' : '',
		fernepay_speed_lines() // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	);
}

/**
 * Social links from the Customizer.
 */
function fernepay_social_links() {
	$networks = array(
		'fp_facebook'  => array( 'facebook', 'Facebook' ),
		'fp_instagram' => array( 'instagram', 'Instagram' ),
		'fp_linkedin'  => array( 'linkedin', 'LinkedIn' ),
		'fp_x'         => array( 'x', 'X' ),
	);
	$out      = '';
	foreach ( $networks as $key => $network ) {
		$url = fernepay_mod( $key );
		if ( $url ) {
			$out .= sprintf(
				'<li><a href="%1$s" target="_blank" rel="noopener"><span class="screen-reader-text">%2$s</span>%3$s</a></li>',
				esc_url( $url ),
				esc_html( $network[1] ),
				fernepay_icon( $network[0] )
			);
		}
	}
	if ( $out ) {
		echo '<ul class="fp-social">' . $out . '</ul>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	}
}

/**
 * Fallback for the primary menu when none is assigned.
 */
function fernepay_menu_fallback() {
	$links = array(
		home_url( '/' )                => __( 'Home', 'fernepay' ),
		home_url( '/#about' )          => __( 'About Us', 'fernepay' ),
		home_url( '/#services' )       => __( 'Services', 'fernepay' ),
		home_url( '/#reviews' )        => __( 'Reviews', 'fernepay' ),
		home_url( '/#quote' )          => __( 'Contact Us', 'fernepay' ),
	);
	echo '<ul class="fp-menu">';
	foreach ( $links as $url => $label ) {
		printf( '<li class="menu-item"><a href="%1$s">%2$s</a></li>', esc_url( $url ), esc_html( $label ) );
	}
	echo '</ul>';
}

/**
 * Header band shown at the top of inner pages.
 *
 * @param string $title    Title.
 * @param string $subtitle Optional subtitle.
 */
function fernepay_page_header( $title, $subtitle = '' ) {
	?>
	<header class="fp-page-header">
		<div class="fp-container">
			<h1 class="fp-page-header__title"><?php echo wp_kses_post( $title ); ?></h1>
			<?php if ( $subtitle ) : ?>
				<p class="fp-page-header__sub"><?php echo wp_kses_post( $subtitle ); ?></p>
			<?php endif; ?>
		</div>
		<?php echo fernepay_speed_lines( 'fp-page-header__speed' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
	</header>
	<?php
}
