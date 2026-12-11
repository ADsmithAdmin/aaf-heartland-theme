<?php
/**
 * Small helpers used by the templates.
 *
 * @package AAF_Heartland
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Default value for every theme setting (Appearance > Customize > AAF Heartland).
 *
 * @return array
 */
function aaf_defaults() {
	return array(
		// Intuit payment links. Empty = the button goes to the Contact page instead.
		'pay_student'            => 'https://connect.intuit.com/portal/app/CommerceNetwork/view/scs-v1-1c963f823a484b3791334081dca94654f24be370d0d64d9ab38a2d11952b2d71dd1cd63d9b1c43f9b8e3c5d18727ced6?locale=EN_US&cta=saveandcopylink',
		'pay_pro'                => 'https://connect.intuit.com/portal/app/CommerceNetwork/view/scs-v1-360169e8040e497cbaab159b5ede16a85d677b3ec82d4994aaf1f5340336929d58e78eadbd9645538a348ad19ba0bb5c-1?locale=EN_US&cta=saveandcopylink',
		'pay_bronze'             => 'https://connect.intuit.com/portal/app/CommerceNetwork/view/scs-v1-61be4b4b961848f684262c454a4d37582ecc7d7123fc4a6fad0a8b5213044ac2cc41590cfcf24e97910ae6674779f5d8-1?locale=EN_US&cta=saveandcopylink',
		'pay_silver'             => 'https://connect.intuit.com/portal/app/CommerceNetwork/view/scs-v1-58bce23394254a98b3f7c540a481ca7b8e67b0d7a71e4bd8ba0d9e1cbd5fa8d7633bcad862344c7880ff93d77db8956c-1?locale=EN_US&cta=saveandcopylink',
		'pay_gold'               => 'https://connect.intuit.com/portal/app/CommerceNetwork/view/scs-v1-a0d73c42dc8e47fbaeef53e979b56d9981bdc4efd200432e87c340d6114d89c3f5d740dac1084a94b2a69b08de474ee4-0?locale=EN_US&cta=saveandcopylink',
		'pay_pro_forward'        => '',
		'pay_student_forward'    => '',
		'pay_silver_dup'         => 'https://connect.intuit.com/portal/app/CommerceNetwork/view/scs-v1-148d0da023ee4f23bcfaa03765c9f8c2c5e4fc1504774da9bfbdd566c45552f6bef8321f06db4b3cbee70410b9c1da8e-1?locale=EN_US&cta=saveandcopylink',
		'pay_gold_dup'           => 'https://connect.intuit.com/portal/app/CommerceNetwork/view/scs-v1-63a37529b4b94499a887355833d651252f3439a3f30d436783652a57c7c2d83683842dd1553c4eae8b660c6a186862d4-0?locale=EN_US&cta=saveandcopylink',
		'pay_new_tab'            => true,

		// Event and documents.
		'event_datetime'         => '2027-03-06T19:15:00-06:00',
		// Entry sites. Clear both and the pages go back to "Entries open soon".
		'enter_pro_url'          => 'https://enter.americanadvertisingawards.com/a/organizations/09-JOP/solicitations/65/home',
		'enter_student_url'      => 'https://enter.americanadvertisingawards.com/a/organizations/09-JOP/solicitations/64/home',
		'rules_pro_pdf'          => 'https://aafheartland.com/wp-content/uploads/2026/11/235-27-AAA-Pro-Rules1-003.pdf',
		'rules_student_pdf'      => 'https://aafheartland.com/wp-content/uploads/2026/11/235-27-AAA-Student-Rules1.pdf',
		'sponsor_packet_pdf'     => 'https://aafheartland.com/wp-content/uploads/2026/01/ADDY-26-Sponsor-Form.pdf',

		// Contact and social.
		'board_email'            => 'board@aafheartland.com',
		'contact_form_shortcode' => '',
		'directory_url'          => '',
		'facebook_url'           => 'https://www.facebook.com/AAFHeartland',
		'linkedin_url'           => 'https://www.linkedin.com/company/american-advertising-federation-heartland',
		'x_url'                  => 'https://twitter.com/aafheartland',

		// Last year's show.
		'recap_book_url'         => 'https://indd.adobe.com/view/517f80cf-3d7e-4411-9650-d4156f917d0b',
		'recap_photos_url'       => 'https://www.facebook.com/share/p/1AraDKBuu2/',
		'recap_flickr_url'       => 'https://flic.kr/s/aHBqjCMGY1',
	);
}

/**
 * Read a theme setting, falling back to its default.
 *
 * Settings the pages cannot do without (showtime, rules PDFs, sponsor packet, board
 * email, recap links) fall back to their default when cleared, so a page never shows
 * an empty link. Payment, social and directory links may be cleared on purpose: an
 * empty payment link sends that button to the Contact page, and an empty social or
 * directory link hides it.
 *
 * @param string $key Setting name without the "aaf_" prefix.
 * @return mixed
 */
function aaf_opt( $key ) {
	$defaults = aaf_defaults();
	$default  = isset( $defaults[ $key ] ) ? $defaults[ $key ] : '';
	$value    = get_theme_mod( 'aaf_' . $key, $default );
	$required = array( 'event_datetime', 'rules_pro_pdf', 'rules_student_pdf', 'sponsor_packet_pdf', 'board_email', 'recap_book_url', 'recap_photos_url', 'recap_flickr_url' );
	if ( in_array( $key, $required, true ) && '' === trim( (string) $value ) ) {
		return $default;
	}
	return $value;
}

/**
 * The board's email address.
 *
 * @return string
 */
function aaf_email() {
	$email = sanitize_email( (string) aaf_opt( 'board_email' ) );
	return $email ? $email : 'board@aafheartland.com';
}

/**
 * URL of a file inside the theme (images, fonts).
 *
 * @param string $path Path relative to the theme folder.
 * @return string
 */
function aaf_asset( $path ) {
	return get_theme_file_uri( $path );
}

/**
 * Which designed view is being rendered: home, about, awards, contact, or page.
 * Each template sets it before calling get_header().
 *
 * @param string|null $view Set the view when given.
 * @return string
 */
function aaf_view( $view = null ) {
	static $current = '';
	if ( null !== $view ) {
		$current = (string) $view;
	}
	return $current;
}

/**
 * True on the custom-designed pages.
 *
 * @return bool
 */
function aaf_is_designed_view() {
	return in_array( aaf_view(), array( 'home', 'about', 'awards', 'contact', 'directory' ), true );
}

/**
 * Link to one of the designed pages. Finds the page that uses the matching
 * template first, then a page with that slug, then falls back to /slug/.
 *
 * @param string $name about | awards | contact.
 * @param string $hash Optional anchor without the #.
 * @return string
 */
function aaf_page_url( $name, $hash = '' ) {
	static $cache = array();
	if ( ! isset( $cache[ $name ] ) ) {
		$url   = '';
		$pages = get_pages(
			array(
				'meta_key'    => '_wp_page_template', // phpcs:ignore WordPress.DB.SlowDBQuery
				'meta_value'  => 'page-templates/template-' . $name . '.php', // phpcs:ignore WordPress.DB.SlowDBQuery
				'number'      => 1,
				'post_status' => 'publish',
			)
		);
		if ( ! empty( $pages ) ) {
			$url = get_permalink( $pages[0] );
		}
		if ( ! $url ) {
			$page = get_page_by_path( $name );
			if ( $page && 'publish' === $page->post_status ) {
				$url = get_permalink( $page );
			}
		}
		$cache[ $name ] = $url ? $url : home_url( '/' . $name . '/' );
	}
	return $cache[ $name ] . ( $hash ? '#' . $hash : '' );
}

/**
 * Entry site for professional ('pro') or student ('student') entries, or ''.
 *
 * @param string $who pro | student.
 * @return string
 */
function aaf_entry_url( $who ) {
	return trim( (string) aaf_opt( 'enter_' . $who . '_url' ) );
}

/**
 * Whether entries are open: true once either entry link is set in the Customizer.
 *
 * @return bool
 */
function aaf_entries_open() {
	return '' !== aaf_entry_url( 'pro' ) || '' !== aaf_entry_url( 'student' );
}

/**
 * Print the "Enter professional work" and "Enter student work" buttons, each only
 * when its entry link is set. They open the entry site in a new tab.
 *
 * @param string $pro_class     Classes for the professional button.
 * @param string $student_class Classes for the student button.
 */
function aaf_entry_buttons( $pro_class = 'btn', $student_class = 'btn' ) {
	$buttons = array(
		'pro'     => array( $pro_class, 'Enter professional work' ),
		'student' => array( $student_class, 'Enter student work' ),
	);
	foreach ( $buttons as $who => $b ) {
		$url = aaf_entry_url( $who );
		if ( '' !== $url ) {
			printf( '<a class="%1$s" href="%2$s" target="_blank" rel="noopener">%3$s</a>', esc_attr( $b[0] ), esc_url( $url ), esc_html( $b[1] ) );
		}
	}
}

/**
 * Print href (and target/rel) for a payment button. Uses the Intuit link from the
 * Customizer; when none is set yet, the button goes to the Contact page instead.
 *
 * @param string $key student | pro | bronze | silver | gold | pro_forward | student_forward | silver_dup | gold_dup.
 */
function aaf_pay_attrs( $key ) {
	$url = trim( (string) aaf_opt( 'pay_' . $key ) );
	if ( '' === $url ) {
		echo 'href="' . esc_url( aaf_page_url( 'contact' ) ) . '"';
		return;
	}
	echo 'href="' . esc_url( $url ) . '"';
	if ( aaf_opt( 'pay_new_tab' ) ) {
		echo ' target="_blank" rel="noopener"';
	}
}

/**
 * Member directory link, or '' to hide it. Uses the Customizer setting when it is set;
 * otherwise the published page that uses the "AAF Member Directory" template, or the
 * page at /member-directory/.
 *
 * @return string
 */
function aaf_directory_url() {
	static $url = null;
	if ( null === $url ) {
		$url = trim( (string) aaf_opt( 'directory_url' ) );
		if ( '' === $url ) {
			$pages = get_pages(
				array(
					'meta_key'    => '_wp_page_template', // phpcs:ignore WordPress.DB.SlowDBQuery
					'meta_value'  => 'page-templates/template-directory.php', // phpcs:ignore WordPress.DB.SlowDBQuery
					'number'      => 1,
					'post_status' => 'publish',
				)
			);
			if ( ! empty( $pages ) ) {
				$url = get_permalink( $pages[0] );
			} else {
				$page = get_page_by_path( 'member-directory' );
				$url  = ( $page && 'publish' === $page->post_status ) ? get_permalink( $page ) : '';
			}
		}
	}
	return $url;
}

/**
 * Privacy policy link (WordPress setting first, then /privacy-policy/).
 *
 * @return string
 */
function aaf_privacy_url() {
	$url = function_exists( 'get_privacy_policy_url' ) ? get_privacy_policy_url() : '';
	return $url ? $url : home_url( '/privacy-policy/' );
}

/**
 * The main navigation links. Uses the menu assigned to "Main navigation" under
 * Appearance > Menus when there is one; otherwise About, Awards, Directory, Contact.
 * There is no Home link: the logo goes home.
 */
function aaf_nav_links() {
	$links     = array();
	$locations = get_nav_menu_locations();

	if ( ! empty( $locations['primary'] ) ) {
		$items = wp_get_nav_menu_items( $locations['primary'] );
		if ( $items ) {
			if ( function_exists( '_wp_menu_item_classes_by_context' ) ) {
				_wp_menu_item_classes_by_context( $items );
			}
			foreach ( $items as $item ) {
				if ( (int) $item->menu_item_parent ) {
					continue; // The header shows top-level items only.
				}
				$classes = (array) $item->classes;
				$links[] = array(
					'url'     => $item->url,
					'label'   => $item->title,
					'current' => in_array( 'current-menu-item', $classes, true ) || in_array( 'current_page_item', $classes, true ),
				);
			}
		}
	}

	if ( empty( $links ) ) {
		$view  = aaf_view();
		$links = array(
			array( 'url' => aaf_page_url( 'about' ), 'label' => 'About', 'current' => 'about' === $view ),
			array( 'url' => aaf_page_url( 'awards' ), 'label' => 'Awards', 'current' => 'awards' === $view ),
		);
		if ( aaf_directory_url() ) {
			$links[] = array( 'url' => aaf_directory_url(), 'label' => 'Directory', 'current' => 'directory' === $view );
		}
		$links[] = array( 'url' => aaf_page_url( 'contact' ), 'label' => 'Contact', 'current' => 'contact' === $view );
	}

	foreach ( $links as $link ) {
		printf(
			"\t\t\t\t<a href=\"%s\"%s>%s</a>\n",
			esc_url( $link['url'] ),
			$link['current'] ? ' aria-current="page"' : '',
			esc_html( $link['label'] )
		);
	}
}
