<?php
/**
 * Homepage.
 *
 * Sections are in template-parts/home/ and their text is edited in
 * Appearance > Customize > Ferne Pay.
 *
 * @package FernePay
 */

get_header();

$fernepay_sections = apply_filters(
	'fernepay_home_sections',
	array( 'hero', 'trust', 'welcome', 'banner', 'benefits', 'services', 'steps', 'testimonials', 'quote', 'posts' )
);

foreach ( $fernepay_sections as $fernepay_section ) {
	get_template_part( 'template-parts/home/' . $fernepay_section );
}

get_footer();
