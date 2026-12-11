<?php
/**
 * Site header.
 *
 * @package FernePay
 */

$fp_phone = fernepay_mod( 'fp_phone' );
$fp_email = fernepay_mod( 'fp_email' );
$fp_hours = fernepay_mod( 'fp_hours' );
?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>" />
	<meta name="viewport" content="width=device-width, initial-scale=1" />
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link screen-reader-text" href="#content"><?php esc_html_e( 'Skip to content', 'fernepay' ); ?></a>

<div class="fp-topbar">
	<div class="fp-container fp-topbar__inner">
		<p class="fp-topbar__tag"><?php echo esc_html( fernepay_mod( 'fp_banner_sub' ) ); ?></p>
		<ul class="fp-topbar__contact">
			<?php if ( $fp_hours ) : ?>
				<li class="fp-topbar__hours"><?php echo esc_html( $fp_hours ); ?></li>
			<?php endif; ?>
			<?php if ( $fp_phone ) : ?>
				<li><a href="<?php echo esc_url( fernepay_phone_href() ); ?>"><?php echo fernepay_icon( 'phone' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><span class="fp-topbar__label"><?php esc_html_e( 'Tel:', 'fernepay' ); ?></span> <?php echo esc_html( $fp_phone ); ?></a></li>
			<?php endif; ?>
			<?php if ( $fp_email ) : ?>
				<li><a href="<?php echo esc_url( 'mailto:' . antispambot( $fp_email ) ); ?>"><?php echo fernepay_icon( 'mail' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><span class="fp-topbar__label"><?php esc_html_e( 'Email:', 'fernepay' ); ?></span> <?php echo esc_html( antispambot( $fp_email ) ); ?></a></li>
			<?php endif; ?>
		</ul>
	</div>
</div>

<header class="fp-header" id="masthead">
	<div class="fp-container fp-header__inner">
		<div class="fp-header__brand">
			<?php fernepay_logo(); ?>
		</div>

		<button class="fp-nav-toggle" type="button" aria-expanded="false" aria-controls="fp-nav">
			<span class="fp-nav-toggle__open"><?php echo fernepay_icon( 'menu' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
			<span class="fp-nav-toggle__close"><?php echo fernepay_icon( 'close' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
			<span class="screen-reader-text"><?php esc_html_e( 'Menu', 'fernepay' ); ?></span>
		</button>

		<nav class="fp-nav" id="fp-nav" aria-label="<?php esc_attr_e( 'Primary', 'fernepay' ); ?>">
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'primary',
					'container'      => false,
					'menu_class'     => 'fp-menu',
					'fallback_cb'    => 'fernepay_menu_fallback',
					'depth'          => 2,
				)
			);
			?>
			<?php if ( fernepay_mod( 'fp_header_cta_text' ) ) : ?>
				<a class="fp-btn fp-btn--green fp-nav__cta" href="<?php echo esc_url( fernepay_mod( 'fp_header_cta_url' ) ); ?>"><?php echo esc_html( fernepay_mod( 'fp_header_cta_text' ) ); ?></a>
			<?php endif; ?>
		</nav>
	</div>
</header>

<main id="content" class="fp-main">
