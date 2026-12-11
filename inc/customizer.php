<?php
/**
 * Customizer settings: Appearance > Customize > Ferne Pay.
 *
 * @package FernePay
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register Customizer panels, sections and controls.
 *
 * @param WP_Customize_Manager $wp_customize Customizer manager.
 */
function fernepay_customize_register( $wp_customize ) {
	$defaults = fernepay_defaults();

	$wp_customize->add_panel(
		'fernepay',
		array(
			'title'    => __( 'Ferne Pay', 'fernepay' ),
			'priority' => 30,
		)
	);

	/*
	 * Each section lists [ key => [ label, type, description ] ].
	 * Types: text, textarea, url, email, image.
	 */
	$sections = array(
		'fernepay_contact'  => array(
			'title'  => __( 'Contact details', 'fernepay' ),
			'fields' => array(
				'fp_phone'     => array( __( 'Phone number', 'fernepay' ), 'text' ),
				'fp_email'     => array( __( 'Email address', 'fernepay' ), 'email' ),
				'fp_address'   => array( __( 'Address', 'fernepay' ), 'textarea', __( 'One line per row.', 'fernepay' ) ),
				'fp_hours'     => array( __( 'Opening hours', 'fernepay' ), 'text', __( 'Optional. Shown in the top bar and footer.', 'fernepay' ) ),
				'fp_facebook'  => array( __( 'Facebook URL', 'fernepay' ), 'url' ),
				'fp_instagram' => array( __( 'Instagram URL', 'fernepay' ), 'url' ),
				'fp_linkedin'  => array( __( 'LinkedIn URL', 'fernepay' ), 'url' ),
				'fp_x'         => array( __( 'X (Twitter) URL', 'fernepay' ), 'url' ),
			),
		),
		'fernepay_header'   => array(
			'title'  => __( 'Header', 'fernepay' ),
			'fields' => array(
				'fp_header_cta_text' => array( __( 'Header button text', 'fernepay' ), 'text' ),
				'fp_header_cta_url'  => array( __( 'Header button link', 'fernepay' ), 'text' ),
			),
		),
		'fernepay_hero'     => array(
			'title'  => __( 'Homepage: hero', 'fernepay' ),
			'fields' => array(
				'fp_hero_image'     => array( __( 'Background photo', 'fernepay' ), 'image', __( 'A wide photo, for example a customer paying by card. At least 1920px wide.', 'fernepay' ) ),
				'fp_hero_eyebrow'   => array( __( 'Small text above the heading', 'fernepay' ), 'text' ),
				'fp_hero_heading'   => array( __( 'Heading', 'fernepay' ), 'textarea' ),
				'fp_hero_text'      => array( __( 'Intro text', 'fernepay' ), 'textarea' ),
				'fp_hero_points'    => array( __( 'Bullet points', 'fernepay' ), 'textarea', __( 'One per line.', 'fernepay' ) ),
				'fp_hero_btn1_text' => array( __( 'Main button text', 'fernepay' ), 'text' ),
				'fp_hero_btn1_url'  => array( __( 'Main button link', 'fernepay' ), 'text' ),
				'fp_hero_btn2_text' => array( __( 'Second button text', 'fernepay' ), 'text' ),
				'fp_hero_btn2_url'  => array( __( 'Second button link', 'fernepay' ), 'text' ),
				'fp_savings_label'  => array( __( 'Savings badge: top line', 'fernepay' ), 'text' ),
				'fp_savings_value'  => array( __( 'Savings badge: figure', 'fernepay' ), 'text' ),
				'fp_savings_small'  => array( __( 'Savings badge: small print', 'fernepay' ), 'text' ),
				'fp_trust_items'    => array( __( 'Trust strip items', 'fernepay' ), 'textarea', __( 'One per line. Shown under the hero.', 'fernepay' ) ),
			),
		),
		'fernepay_welcome'  => array(
			'title'       => __( 'Homepage: welcome', 'fernepay' ),
			'description' => __( 'If your homepage is a static page with content, that content is shown here instead of the text below.', 'fernepay' ),
			'fields'      => array(
				'fp_welcome_heading' => array( __( 'Heading', 'fernepay' ), 'text' ),
				'fp_welcome_text'    => array( __( 'Text', 'fernepay' ), 'textarea', __( 'Leave a blank line between paragraphs.', 'fernepay' ) ),
				'fp_welcome_image'   => array( __( 'Image', 'fernepay' ), 'image' ),
			),
		),
		'fernepay_offer'    => array(
			'title'  => __( 'Homepage: banner and benefits', 'fernepay' ),
			'fields' => array(
				'fp_banner_heading'   => array( __( 'Banner heading', 'fernepay' ), 'text' ),
				'fp_banner_sub'       => array( __( 'Banner sub-heading', 'fernepay' ), 'text' ),
				'fp_benefits_heading' => array( __( 'Benefits heading', 'fernepay' ), 'text' ),
				'fp_benefits'         => array( __( 'Benefits', 'fernepay' ), 'textarea', __( 'One per line, as: Title | description', 'fernepay' ) ),
				'fp_buyout_text'      => array( __( 'Circle badge text', 'fernepay' ), 'text' ),
				'fp_buyout_small'     => array( __( 'Circle badge small print', 'fernepay' ), 'text' ),
			),
		),
		'fernepay_services' => array(
			'title'  => __( 'Homepage: services', 'fernepay' ),
			'fields' => array(
				'fp_services_heading' => array( __( 'Heading', 'fernepay' ), 'text' ),
				'fp_services_intro'   => array( __( 'Intro', 'fernepay' ), 'textarea' ),
			),
		),
		'fernepay_steps'    => array(
			'title'  => __( 'Homepage: how it works', 'fernepay' ),
			'fields' => array(
				'fp_steps_heading' => array( __( 'Heading', 'fernepay' ), 'text' ),
				'fp_steps'         => array( __( 'Steps', 'fernepay' ), 'textarea', __( 'One per line, as: Title | description', 'fernepay' ) ),
			),
		),
		'fernepay_reviews'  => array(
			'title'       => __( 'Homepage: testimonials', 'fernepay' ),
			'description' => __( 'Add and edit reviews under Testimonials in the admin menu.', 'fernepay' ),
			'fields'      => array(
				'fp_testimonials_heading' => array( __( 'Heading', 'fernepay' ), 'text' ),
			),
		),
		'fernepay_quote'    => array(
			'title'  => __( 'Enquiry form', 'fernepay' ),
			'fields' => array(
				'fp_quote_heading'  => array( __( 'Heading', 'fernepay' ), 'text' ),
				'fp_quote_text'     => array( __( 'Text', 'fernepay' ), 'textarea' ),
				'fp_form_recipient' => array( __( 'Send enquiries to', 'fernepay' ), 'email', __( 'Defaults to the site admin email.', 'fernepay' ) ),
				'fp_form_shortcode' => array( __( 'Form plugin shortcode', 'fernepay' ), 'text', __( 'Optional. Paste a Contact Form 7, WPForms or similar shortcode to use it instead of the built-in form.', 'fernepay' ) ),
			),
		),
		'fernepay_footer'   => array(
			'title'  => __( 'Footer', 'fernepay' ),
			'fields' => array(
				'fp_footer_about' => array( __( 'Short description', 'fernepay' ), 'textarea' ),
				'fp_copyright'    => array( __( 'Copyright text', 'fernepay' ), 'text', __( 'The year is added automatically.', 'fernepay' ) ),
				'fp_smallprint'   => array( __( 'Small print', 'fernepay' ), 'textarea', __( 'Optional, e.g. company number and registered office.', 'fernepay' ) ),
			),
		),
	);

	$priority = 10;
	foreach ( $sections as $section_id => $section ) {
		$wp_customize->add_section(
			$section_id,
			array(
				'title'       => $section['title'],
				'description' => isset( $section['description'] ) ? $section['description'] : '',
				'panel'       => 'fernepay',
				'priority'    => $priority,
			)
		);
		$priority += 10;

		foreach ( $section['fields'] as $key => $field ) {
			$type = $field[1];
			$wp_customize->add_setting(
				$key,
				array(
					'default'           => isset( $defaults[ $key ] ) ? $defaults[ $key ] : '',
					'sanitize_callback' => fernepay_sanitizer_for( $type ),
					'transport'         => 'refresh',
				)
			);

			$args = array(
				'label'       => $field[0],
				'section'     => $section_id,
				'description' => isset( $field[2] ) ? $field[2] : '',
			);

			if ( 'image' === $type ) {
				$wp_customize->add_control( new WP_Customize_Image_Control( $wp_customize, $key, $args ) );
			} else {
				$args['type'] = $type;
				$wp_customize->add_control( $key, $args );
			}
		}
	}

	// Services: four repeating cards.
	for ( $i = 1; $i <= 4; $i++ ) {
		$fields = array(
			"fp_service_{$i}_title" => array( sprintf( /* translators: %d: service number */ __( 'Service %d title', 'fernepay' ), $i ), 'text' ),
			"fp_service_{$i}_text"  => array( sprintf( /* translators: %d: service number */ __( 'Service %d text', 'fernepay' ), $i ), 'textarea' ),
			"fp_service_{$i}_url"   => array( sprintf( /* translators: %d: service number */ __( 'Service %d link (optional)', 'fernepay' ), $i ), 'url' ),
		);
		foreach ( $fields as $key => $field ) {
			$wp_customize->add_setting(
				$key,
				array(
					'default'           => isset( $defaults[ $key ] ) ? $defaults[ $key ] : '',
					'sanitize_callback' => fernepay_sanitizer_for( $field[1] ),
				)
			);
			$wp_customize->add_control(
				$key,
				array(
					'label'   => $field[0],
					'section' => 'fernepay_services',
					'type'    => $field[1],
				)
			);
		}
	}
}
add_action( 'customize_register', 'fernepay_customize_register' );

/**
 * Pick a sanitize callback for a control type.
 *
 * @param string $type Control type.
 * @return callable
 */
function fernepay_sanitizer_for( $type ) {
	switch ( $type ) {
		case 'url':
		case 'image':
			return 'esc_url_raw';
		case 'email':
			return 'sanitize_email';
		case 'textarea':
			return 'sanitize_textarea_field';
		default:
			return 'sanitize_text_field';
	}
}
