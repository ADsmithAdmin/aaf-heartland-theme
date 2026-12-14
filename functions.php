<?php
/**
 * AAF Heartland theme setup.
 *
 * @package AAF_Heartland
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'AAF_THEME_VERSION', '1.2.48' );

require get_template_directory() . '/inc/helpers.php';
require get_template_directory() . '/inc/customizer.php';
require get_template_directory() . '/inc/directory.php';
require get_template_directory() . '/inc/board.php';
require get_template_directory() . '/inc/updater.php';

/**
 * Theme supports and the menu location.
 */
add_action(
	'after_setup_theme',
	function () {
		add_theme_support( 'title-tag' );
		add_theme_support( 'post-thumbnails' );
		add_theme_support( 'responsive-embeds' );
		add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script', 'navigation-widgets' ) );
		register_nav_menus(
			array(
				'primary' => __( 'Main navigation', 'aaf-heartland' ),
			)
		);
	}
);

/**
 * Styles and scripts. The Awards page adds its own stylesheet and script.
 */
add_action(
	'wp_enqueue_scripts',
	function () {
		$uri = get_template_directory_uri();
		$ver = AAF_THEME_VERSION;

		wp_enqueue_style( 'aaf-fonts', 'https://fonts.googleapis.com/css2?family=Big+Shoulders+Display:wght@700;800;900&family=DM+Mono:wght@400;500&family=Hanken+Grotesk:wght@400;500;600;700&display=swap', array(), null ); // phpcs:ignore WordPress.WP.EnqueuedResourceParameters.MissingVersion
		wp_enqueue_style( 'aaf-site', $uri . '/css/styles.css', array( 'aaf-fonts' ), $ver );
		wp_enqueue_style( 'aaf-wp', $uri . '/css/wp.css', array( 'aaf-site' ), $ver );
		wp_enqueue_script( 'aaf-main', $uri . '/js/main.js', array(), $ver, array( 'in_footer' => true, 'strategy' => 'defer' ) );

		if ( 'directory' === aaf_view() ) {
			wp_enqueue_script( 'aaf-directory', $uri . '/js/directory.js', array(), $ver, array( 'in_footer' => true, 'strategy' => 'defer' ) );
		}

		if ( 'awards' === aaf_view() ) {
			wp_enqueue_style( 'aaf-awards', $uri . '/css/awards.css', array( 'aaf-site' ), $ver );
			wp_enqueue_script( 'aaf-awards', $uri . '/js/awards.js', array(), $ver, array( 'in_footer' => true, 'strategy' => 'defer' ) );
		}

		// The designed pages don't use blocks; skip the block library's CSS there.
		if ( aaf_is_designed_view() ) {
			foreach ( array( 'wp-block-library', 'wp-block-library-theme', 'classic-theme-styles', 'global-styles' ) as $handle ) {
				wp_dequeue_style( $handle );
			}
		}
	},
	20
);

/**
 * Connect early to Google Fonts.
 */
add_filter(
	'wp_resource_hints',
	function ( $urls, $relation ) {
		if ( 'preconnect' === $relation ) {
			$urls[] = 'https://fonts.googleapis.com';
			$urls[] = array(
				'href'        => 'https://fonts.gstatic.com',
				'crossorigin' => 'anonymous',
			);
		}
		return $urls;
	},
	10,
	2
);

/**
 * Early <head> output: the "js" flag the animations rely on, theme colour, description,
 * favicon fallback, and the Awards page's font preloads.
 */
add_action(
	'wp_head',
	function () {
		echo "<script>document.documentElement.classList.add('js');</script>\n";

		$view = aaf_view();
		echo '<meta name="theme-color" content="' . ( 'awards' === $view ? '#223b65' : '#0a0809' ) . '">' . "\n";

		$seo_plugin = defined( 'WPSEO_VERSION' ) || defined( 'RANK_MATH_VERSION' ) || defined( 'AIOSEO_VERSION' ) || defined( 'SEOPRESS_VERSION' );
		$descriptions = array(
			'home'    => "AAF Heartland is the local chapter of the American Advertising Federation for Southwest Missouri, Southeast Kansas and the Ozarks. Join, enter the American Advertising Awards, and meet the people who make the region's work.",
			'about'   => 'AAF Heartland is the local chapter of the American Advertising Federation. Read our mission, what the AAF does, and meet our board.',
			'awards'  => "Let's Make It Weird: the 2027 AAF Heartland American Advertising Awards, Saturday, March 6, 2027 at The Diamond Room in Springfield. Rules, forwards, duplicates and sponsorships.",
			'contact'   => 'Contact the AAF Heartland board about membership, the American Advertising Awards, sponsorships or getting involved.',
			'directory' => 'The AAF Heartland member directory: agencies, studios, freelancers and students in Southwest Missouri, Southeast Kansas and the Ozarks.',
		);
		if ( ! $seo_plugin && isset( $descriptions[ $view ] ) ) {
			echo '<meta name="description" content="' . esc_attr( $descriptions[ $view ] ) . '">' . "\n";
			if ( 'home' === $view ) {
				echo '<meta property="og:title" content="AAF Heartland">' . "\n";
				echo '<meta property="og:description" content="The unifying voice for advertising in Southwest Missouri, Southeast Kansas and the Ozarks.">' . "\n";
				echo '<meta property="og:type" content="website">' . "\n";
			}
		}

		if ( ! has_site_icon() ) {
			echo '<link rel="icon" href="' . esc_url( aaf_asset( 'assets/favicon.png' ) ) . '">' . "\n";
		}

		// The navigation's poster capitals, on every page.
		echo '<link rel="preload" href="' . esc_url( aaf_asset( 'fonts/gotham-medium.woff2' ) ) . '" as="font" type="font/woff2" crossorigin>' . "\n";

		if ( 'awards' === $view ) {
			// Only the lettering used near the top of the page. The script face
			// (Divine Rhapsody) first appears below the hero, so it loads in turn.
			foreach ( array( 'fibra-one-alt' ) as $font ) {
				echo '<link rel="preload" href="' . esc_url( aaf_asset( 'fonts/' . $font . '.woff2' ) ) . '" as="font" type="font/woff2" crossorigin>' . "\n";
			}
		}
	},
	1
);

/**
 * Body classes. On the designed pages, drop Elementor's site-kit class so Elementor's
 * global fonts and colours can't restyle this theme's pages. The Awards page gets "weird".
 */
add_filter(
	'body_class',
	function ( $classes ) {
		if ( aaf_is_designed_view() ) {
			$classes   = array_values(
				array_filter(
					$classes,
					function ( $c ) {
						return 0 !== strpos( $c, 'elementor-kit-' );
					}
				)
			);
			$classes[] = 'aaf-designed';
		}
		if ( 'awards' === aaf_view() ) {
			$classes[] = 'weird';
		}
		return $classes;
	},
	99
);

/**
 * Keep the designed pages on this theme's templates.
 *
 * The About, Awards and Contact designs apply to a page that has the slug about, awards
 * or contact (see page-about.php etc.) or that has the "AAF ..." template chosen in the
 * editor. A page builder can still swap in its own template afterwards (Elementor does
 * this for pages set to "Elementor Canvas" or "Elementor Full Width"), so this runs last
 * and puts the theme's template back for the front page, for pages that chose an AAF
 * template, and for the about/awards/contact slugs. The builder's own editor preview is
 * left alone.
 */
add_filter(
	'template_include',
	function ( $template ) {
		if ( isset( $_GET['elementor-preview'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
			return $template;
		}
		if ( is_front_page() ) {
			$front = locate_template( 'front-page.php' );
			return $front ? $front : $template;
		}
		if ( is_page() ) {
			$assigned = get_page_template_slug();
			$ours     = array( 'page-templates/template-about.php', 'page-templates/template-awards.php', 'page-templates/template-contact.php', 'page-templates/template-directory.php' );
			if ( in_array( $assigned, $ours, true ) ) {
				$found = locate_template( $assigned );
				return $found ? $found : $template;
			}
			// A page with the slug about, awards, contact or member-directory whose template
			// is the default or one of Elementor's gets the design too.
			$slug = get_post_field( 'post_name', get_queried_object_id() );
			if ( in_array( $slug, array( 'about', 'awards', 'contact', 'member-directory' ), true ) && ( '' === $assigned || 'default' === $assigned || 0 === strpos( $assigned, 'elementor_' ) ) ) {
				$found = locate_template( 'page-' . $slug . '.php' );
				return $found ? $found : $template;
			}
		}
		return $template;
	},
	999
);

/**
 * Leave plugins' own files out of the designed pages.
 *
 * WooCommerce, Constant Contact (with Google reCAPTCHA), Event Tickets, the Business
 * Directory plugin and Elementor load their styles and scripts on every page. The
 * designed pages (Home, About, Awards, Contact, Member Directory) don't use them, so
 * they are dropped there (with WooCommerce's visitor-tracking cookies); every other
 * page keeps them. The Contact page keeps everything when a contact form shortcode
 * is set, since that form's plugin needs its files.
 *
 * To keep one of these on the designed pages, remove its entry with the
 * 'aaf_skip_plugin_assets' filter; return an empty array to turn this off.
 */
function aaf_skip_plugin_assets() {
	if ( is_admin() || ! aaf_is_designed_view() ) {
		return;
	}
	if ( 'contact' === aaf_view() && '' !== trim( (string) aaf_opt( 'contact_form_shortcode' ) ) ) {
		return;
	}
	$patterns = apply_filters(
		'aaf_skip_plugin_assets',
		array(
			'/plugins/woocommerce/',
			'/plugins/advanced-product-fields-for-woocommerce',
			'/plugins/event-tickets',
			'/plugins/the-events-calendar/',
			'/plugins/constant-contact-forms/',
			'/plugins/business-directory-plugin/',
			'/plugins/elementor/',
			'/plugins/elementor-pro/',
			'google.com/recaptcha',
			'gstatic.com/recaptcha',
		)
	);
	if ( empty( $patterns ) ) {
		return;
	}
	foreach ( array( wp_scripts(), wp_styles() ) as $deps ) {
		foreach ( (array) $deps->queue as $handle ) {
			$src = isset( $deps->registered[ $handle ] ) ? (string) $deps->registered[ $handle ]->src : '';
			if ( '' === $src ) {
				continue;
			}
			foreach ( $patterns as $pattern ) {
				if ( false !== strpos( $src, $pattern ) ) {
					if ( $deps instanceof WP_Scripts ) {
						wp_dequeue_script( $handle );
					} else {
						wp_dequeue_style( $handle );
					}
					break;
				}
			}
		}
	}
}
add_action( 'wp_enqueue_scripts', 'aaf_skip_plugin_assets', 9999 );
add_action( 'wp_print_styles', 'aaf_skip_plugin_assets', 0 );
add_action( 'wp_print_scripts', 'aaf_skip_plugin_assets', 0 );
add_action( 'wp_print_footer_scripts', 'aaf_skip_plugin_assets', 0 );

/**
 * No emoji script on the designed pages: browsers draw emoji themselves.
 */
add_action(
	'wp_head',
	function () {
		if ( ! aaf_is_designed_view() ) {
			return;
		}
		remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
		remove_action( 'wp_print_styles', 'print_emoji_styles' );
		remove_action( 'wp_enqueue_scripts', 'wp_enqueue_emoji_styles' );
		wp_dequeue_style( 'wp-emoji-styles' );
	},
	0
);
