<?php
/**
 * Testimonials post type.
 *
 * Title = customer name, content = the quote, excerpt = a short headline,
 * and a "Business name" field. The featured image is used as the customer photo or logo.
 *
 * @package FernePay
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register the post type.
 */
function fernepay_register_testimonials() {
	register_post_type(
		'fp_testimonial',
		array(
			'labels'        => array(
				'name'               => __( 'Testimonials', 'fernepay' ),
				'singular_name'      => __( 'Testimonial', 'fernepay' ),
				'add_new_item'       => __( 'Add testimonial', 'fernepay' ),
				'edit_item'          => __( 'Edit testimonial', 'fernepay' ),
				'new_item'           => __( 'New testimonial', 'fernepay' ),
				'all_items'          => __( 'All testimonials', 'fernepay' ),
				'search_items'       => __( 'Search testimonials', 'fernepay' ),
				'not_found'          => __( 'No testimonials found.', 'fernepay' ),
				'enter_title_here'   => __( 'Customer name', 'fernepay' ),
				'featured_image'     => __( 'Customer photo or logo', 'fernepay' ),
				'set_featured_image' => __( 'Set customer photo or logo', 'fernepay' ),
			),
			'public'        => false,
			'show_ui'       => true,
			'show_in_rest'  => true,
			'menu_icon'     => 'dashicons-format-quote',
			'menu_position' => 21,
			'supports'      => array( 'title', 'editor', 'excerpt', 'thumbnail', 'page-attributes' ),
		)
	);

	register_post_meta(
		'fp_testimonial',
		'fp_business',
		array(
			'type'              => 'string',
			'single'            => true,
			'show_in_rest'      => true,
			'sanitize_callback' => 'sanitize_text_field',
			'auth_callback'     => function () {
				return current_user_can( 'edit_posts' );
			},
		)
	);
}
add_action( 'init', 'fernepay_register_testimonials' );

/**
 * Meta box for the business name (works in both editors).
 */
function fernepay_testimonial_meta_box() {
	add_meta_box(
		'fp_testimonial_business',
		__( 'Business name', 'fernepay' ),
		'fernepay_testimonial_meta_box_html',
		'fp_testimonial',
		'side'
	);
}
add_action( 'add_meta_boxes', 'fernepay_testimonial_meta_box' );

/**
 * Meta box markup.
 *
 * @param WP_Post $post Post.
 */
function fernepay_testimonial_meta_box_html( $post ) {
	wp_nonce_field( 'fp_testimonial_save', 'fp_testimonial_nonce' );
	printf(
		'<label class="screen-reader-text" for="fp_business">%1$s</label><input type="text" id="fp_business" name="fp_business" value="%2$s" class="widefat" placeholder="%3$s" />',
		esc_html__( 'Business name', 'fernepay' ),
		esc_attr( get_post_meta( $post->ID, 'fp_business', true ) ),
		esc_attr__( 'e.g. Party Angels', 'fernepay' )
	);
}

/**
 * Save the business name.
 *
 * @param int $post_id Post ID.
 */
function fernepay_testimonial_save( $post_id ) {
	if ( ! isset( $_POST['fp_testimonial_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['fp_testimonial_nonce'] ) ), 'fp_testimonial_save' ) ) {
		return;
	}
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}
	if ( isset( $_POST['fp_business'] ) ) {
		update_post_meta( $post_id, 'fp_business', sanitize_text_field( wp_unslash( $_POST['fp_business'] ) ) );
	}
}
add_action( 'save_post_fp_testimonial', 'fernepay_testimonial_save' );

/**
 * Testimonials to show. Falls back to the client's existing review until real ones are added.
 *
 * @param int $limit Max items.
 * @return array[] Items with name, business, headline, quote (HTML), image (HTML).
 */
function fernepay_get_testimonials( $limit = 6 ) {
	$items = array();
	$query = new WP_Query(
		array(
			'post_type'      => 'fp_testimonial',
			'posts_per_page' => $limit,
			'orderby'        => array(
				'menu_order' => 'ASC',
				'date'       => 'DESC',
			),
			'no_found_rows'  => true,
		)
	);

	foreach ( $query->posts as $post ) {
		$items[] = array(
			'name'     => get_the_title( $post ),
			'business' => get_post_meta( $post->ID, 'fp_business', true ),
			'headline' => has_excerpt( $post ) ? get_the_excerpt( $post ) : '',
			'quote'    => apply_filters( 'the_content', $post->post_content ), // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound
			'image'    => get_the_post_thumbnail( $post, 'thumbnail' ),
		);
	}

	if ( empty( $items ) ) {
		$items[] = array(
			'name'     => 'Stacey Dixon',
			'business' => 'Party Angels',
			'headline' => __( 'I couldn\'t be happier with the service I received from Ferne Pay!', 'fernepay' ),
			'quote'    => wpautop(
				__( 'We saved 42% compared to our previous supplier, the swap over was seamless and everything was taken care of for us. Our Account Manager is always on hand should we need them. It\'s a real relief to be working with an honest and knowledgeable company who have my business\'s best interests at heart.', 'fernepay' )
			),
			'image'    => '',
		);
	}

	return $items;
}
