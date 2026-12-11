<?php
/**
 * Site header.
 *
 * @package AAF_Heartland
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
	<a class="skip-link" href="#main"><?php esc_html_e( 'Skip to content', 'aaf-heartland' ); ?></a>
	<!-- Liquid-glass filter for the event ticket: noise that bends whatever sits behind the card -->
	<svg width="0" height="0" style="position: absolute" aria-hidden="true" focusable="false">
		<filter id="lg" x="0" y="0" width="100%" height="100%" color-interpolation-filters="sRGB">
			<feTurbulence type="fractalNoise" baseFrequency="0.005 0.008" numOctaves="2" seed="7" result="n"/>
			<feDisplacementMap in="SourceGraphic" in2="n" scale="70" xChannelSelector="R" yChannelSelector="G"/>
		</filter>
	</svg>

	<header class="site-header">
		<div class="wrap">
			<a class="brand" href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="<?php esc_attr_e( 'AAF Heartland home', 'aaf-heartland' ); ?>"><span class="logo" aria-hidden="true"></span></a>
			<button class="nav-toggle" type="button" aria-expanded="false" aria-controls="site-nav" aria-label="<?php esc_attr_e( 'Open menu', 'aaf-heartland' ); ?>">
				<svg class="icon-open" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="M4 7h16M4 12h16M4 17h16"/></svg>
				<svg class="icon-close" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="M6 6l12 12M18 6 6 18"/></svg>
			</button>
			<nav class="nav" id="site-nav" aria-label="<?php esc_attr_e( 'Main', 'aaf-heartland' ); ?>">
<?php aaf_nav_links(); ?>
				<a class="btn btn-sm" href="<?php echo esc_url( home_url( '/#membership' ) ); ?>"><?php esc_html_e( 'Join AAF', 'aaf-heartland' ); ?></a>
			</nav>
		</div>
	</header>
