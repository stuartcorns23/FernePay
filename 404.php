<?php
/**
 * Not found.
 *
 * @package FernePay
 */

get_header();
fernepay_page_header( __( 'Page not found', 'fernepay' ), __( 'Sorry, we couldn&rsquo;t find the page you were looking for.', 'fernepay' ) );
?>
<div class="fp-container fp-page fp-prose">
	<p><a class="fp-btn fp-btn--green" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Back to the homepage', 'fernepay' ); ?></a></p>
	<?php get_search_form(); ?>
</div>
<?php
get_footer();
