<?php
/**
 * Ferne Pay theme functions.
 *
 * @package FernePay
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'FERNEPAY_VERSION', '1.0.0' );
define( 'FERNEPAY_DIR', get_template_directory() );
define( 'FERNEPAY_URI', get_template_directory_uri() );

require FERNEPAY_DIR . '/inc/template-tags.php';
require FERNEPAY_DIR . '/inc/customizer.php';
require FERNEPAY_DIR . '/inc/testimonials.php';
require FERNEPAY_DIR . '/inc/enquiry-form.php';

/**
 * Theme setup.
 */
function fernepay_setup() {
	load_theme_textdomain( 'fernepay', FERNEPAY_DIR . '/languages' );

	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'align-wide' );
	add_theme_support( 'editor-styles' );
	add_theme_support(
		'html5',
		array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script', 'navigation-widgets' )
	);
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 120,
			'width'       => 560,
			'flex-height' => true,
			'flex-width'  => true,
		)
	);

	add_theme_support(
		'editor-color-palette',
		array(
			array(
				'name'  => __( 'Ferne Green', 'fernepay' ),
				'slug'  => 'ferne-green',
				'color' => '#3db54a',
			),
			array(
				'name'  => __( 'Ferne Blue', 'fernepay' ),
				'slug'  => 'ferne-blue',
				'color' => '#0066ad',
			),
			array(
				'name'  => __( 'Bright Blue', 'fernepay' ),
				'slug'  => 'ferne-bright-blue',
				'color' => '#1e88e5',
			),
			array(
				'name'  => __( 'Charcoal', 'fernepay' ),
				'slug'  => 'ferne-charcoal',
				'color' => '#2f3337',
			),
			array(
				'name'  => __( 'Light Grey', 'fernepay' ),
				'slug'  => 'ferne-light',
				'color' => '#f3f6f8',
			),
			array(
				'name'  => __( 'White', 'fernepay' ),
				'slug'  => 'white',
				'color' => '#ffffff',
			),
		)
	);

	add_editor_style( 'assets/css/editor.css' );

	register_nav_menus(
		array(
			'primary' => __( 'Primary menu', 'fernepay' ),
			'footer'  => __( 'Footer menu', 'fernepay' ),
		)
	);

	add_image_size( 'fernepay-card', 640, 420, true );
}
add_action( 'after_setup_theme', 'fernepay_setup' );

/**
 * Content width.
 */
function fernepay_content_width() {
	$GLOBALS['content_width'] = 780;
}
add_action( 'after_setup_theme', 'fernepay_content_width', 0 );

/**
 * Enqueue front-end assets.
 */
function fernepay_assets() {
	wp_enqueue_style(
		'fernepay-fonts',
		'https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap',
		array(),
		null
	);
	wp_enqueue_style( 'fernepay-main', FERNEPAY_URI . '/assets/css/main.css', array(), FERNEPAY_VERSION );
	wp_enqueue_script( 'fernepay-main', FERNEPAY_URI . '/assets/js/main.js', array(), FERNEPAY_VERSION, true );

	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'fernepay_assets' );

/**
 * Preconnect to Google Fonts.
 *
 * @param array  $urls          URLs to print for resource hints.
 * @param string $relation_type The relation type the URLs are printed for.
 * @return array
 */
function fernepay_resource_hints( $urls, $relation_type ) {
	if ( 'preconnect' === $relation_type ) {
		$urls[] = array(
			'href' => 'https://fonts.gstatic.com',
			'crossorigin',
		);
	}
	return $urls;
}
add_filter( 'wp_resource_hints', 'fernepay_resource_hints', 10, 2 );

/**
 * Widget areas.
 */
function fernepay_widgets_init() {
	register_sidebar(
		array(
			'name'          => __( 'Blog sidebar', 'fernepay' ),
			'id'            => 'sidebar-1',
			'description'   => __( 'Shown beside blog posts and archives.', 'fernepay' ),
			'before_widget' => '<section id="%1$s" class="widget %2$s">',
			'after_widget'  => '</section>',
			'before_title'  => '<h2 class="widget-title">',
			'after_title'   => '</h2>',
		)
	);
}
add_action( 'widgets_init', 'fernepay_widgets_init' );

/**
 * Add a class to the body so styles can tell a sidebar is present.
 *
 * @param array $classes Body classes.
 * @return array
 */
function fernepay_body_classes( $classes ) {
	if ( is_front_page() ) {
		$classes[] = 'fp-front';
	}
	return $classes;
}
add_filter( 'body_class', 'fernepay_body_classes' );

/**
 * Shorter excerpts for cards.
 *
 * @return int
 */
function fernepay_excerpt_length() {
	return 22;
}
add_filter( 'excerpt_length', 'fernepay_excerpt_length' );

/**
 * Excerpt "more" string.
 *
 * @return string
 */
function fernepay_excerpt_more() {
	return '&hellip;';
}
add_filter( 'excerpt_more', 'fernepay_excerpt_more' );

/**
 * Custom menu links that point at a homepage section (e.g. /#services) all
 * match the homepage URL, so WordPress marks them as "current". Undo that.
 *
 * @param array   $classes Menu item classes.
 * @param WP_Post $item    Menu item.
 * @return array
 */
function fernepay_anchor_menu_classes( $classes, $item ) {
	if ( isset( $item->url ) && false !== strpos( $item->url, '#' ) ) {
		$classes = array_diff( $classes, array( 'current-menu-item', 'current_page_item', 'current-menu-ancestor' ) );
	}
	return $classes;
}
add_filter( 'nav_menu_css_class', 'fernepay_anchor_menu_classes', 10, 2 );
