<?php
/**
 * Theme updates from GitHub.
 *
 * Each new version of the theme is pushed to GitHub with a version tag (v1.2.24 and
 * so on). This reads the version in style.css on GitHub a few times a day; when it is
 * newer than the one installed, WordPress shows "Update available" for the theme in
 * Dashboard > Updates and Appearance > Themes, like any other theme, and installs the
 * matching tag's zip. Updating keeps all Customizer settings and members, as
 * uploading the zip does.
 *
 * @package AAF_Heartland
 */

defined( 'ABSPATH' ) || exit;

/**
 * The GitHub repository updates come from, as "owner/name". To turn update checks
 * off, add define( 'AAF_UPDATE_REPO', '' ); to wp-config.php.
 */
if ( ! defined( 'AAF_UPDATE_REPO' ) ) {
	define( 'AAF_UPDATE_REPO', 'ADsmithAdmin/aaf-heartland-theme' );
}

/**
 * The newest version on GitHub: array( version, package, url ), or an empty array
 * when GitHub can't be reached. Cached for three hours (one hour after a failure).
 *
 * @return array
 */
function aaf_update_latest_release() {
	if ( '' === AAF_UPDATE_REPO ) {
		return array();
	}
	$cached = get_site_transient( 'aaf_theme_release' );
	if ( is_array( $cached ) ) {
		return $cached;
	}

	$release  = array();
	$response = wp_remote_get(
		'https://raw.githubusercontent.com/' . AAF_UPDATE_REPO . '/main/style.css',
		array(
			'timeout' => 10,
			'headers' => array( 'User-Agent' => 'AAF-Heartland-theme' ),
		)
	);
	if ( ! is_wp_error( $response ) && 200 === (int) wp_remote_retrieve_response_code( $response ) ) {
		$head = substr( (string) wp_remote_retrieve_body( $response ), 0, 4096 );
		if ( false !== strpos( $head, 'Theme Name: AAF Heartland' ) && preg_match( '/^[ \t\/*#@]*Version:\s*(\d+(?:\.\d+)*)\s*$/mi', $head, $m ) ) {
			$release = array(
				'version' => $m[1],
				'package' => 'https://github.com/' . AAF_UPDATE_REPO . '/archive/refs/tags/v' . $m[1] . '.zip',
				'url'     => 'https://github.com/' . AAF_UPDATE_REPO . '/commits/v' . $m[1],
			);
		}
	}
	set_site_transient( 'aaf_theme_release', $release, $release ? 3 * HOUR_IN_SECONDS : HOUR_IN_SECONDS );
	return $release;
}

/**
 * Tell WordPress about a newer release when it checks for theme updates.
 *
 * @param mixed $transient The update_themes transient.
 * @return mixed
 */
function aaf_update_check( $transient ) {
	if ( ! is_object( $transient ) || '' === AAF_UPDATE_REPO ) {
		return $transient;
	}
	$slug      = get_template();
	$installed = (string) wp_get_theme( $slug )->get( 'Version' );
	$release   = aaf_update_latest_release();
	if ( ! $release ) {
		return $transient;
	}
	$item = array(
		'theme'        => $slug,
		'new_version'  => $release['version'],
		'url'          => $release['url'],
		'package'      => $release['package'],
		'requires'     => '6.3',
		'requires_php' => '7.4',
	);
	if ( version_compare( $release['version'], $installed, '>' ) ) {
		if ( ! isset( $transient->response ) || ! is_array( $transient->response ) ) {
			$transient->response = array();
		}
		$transient->response[ $slug ] = $item;
	} else {
		// Up to date. Listing it here also lets the auto-update toggle show for the theme.
		if ( isset( $transient->response[ $slug ] ) ) {
			unset( $transient->response[ $slug ] );
		}
		if ( ! isset( $transient->no_update ) || ! is_array( $transient->no_update ) ) {
			$transient->no_update = array();
		}
		$item['new_version']           = $installed;
		$transient->no_update[ $slug ] = $item;
	}
	return $transient;
}
add_filter( 'pre_set_site_transient_update_themes', 'aaf_update_check' );

/**
 * Ask GitHub afresh after "Check again" in Dashboard > Updates, and after an update.
 */
function aaf_update_forget_release() {
	delete_site_transient( 'aaf_theme_release' );
}
add_action( 'delete_site_transient_update_themes', 'aaf_update_forget_release' );
add_action( 'upgrader_process_complete', 'aaf_update_forget_release', 9 );
add_action(
	'load-update-core.php',
	function () {
		if ( ! empty( $_GET['force-check'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification -- only clears a cache
			aaf_update_forget_release();
		}
	},
	0
);

/**
 * GitHub's zips unpack to a folder named after the repository and version
 * (aaf-heartland-theme-1.2.24). Rename it to the theme's own folder, so WordPress
 * updates this theme instead of installing a second copy. This also covers an older
 * version's zip downloaded from GitHub and uploaded by hand.
 *
 * @param string|WP_Error $source        Unpacked folder.
 * @param string          $remote_source Its parent (WordPress's working folder).
 * @param object          $upgrader      The upgrader.
 * @param array           $hook_extra    What is being installed or updated.
 * @return string|WP_Error
 */
function aaf_update_fix_folder( $source, $remote_source, $upgrader = null, $hook_extra = array() ) {
	global $wp_filesystem;
	if ( is_wp_error( $source ) || ! is_string( $source ) ) {
		return $source;
	}
	$style = rtrim( $source, '/\\' ) . '/style.css';
	$head  = is_readable( $style ) ? (string) file_get_contents( $style, false, null, 0, 4096 ) : '';
	if ( false === strpos( $head, 'Theme Name: AAF Heartland' ) ) {
		return $source; // Not this theme: leave it alone.
	}
	$folder  = ( is_array( $hook_extra ) && ! empty( $hook_extra['theme'] ) ) ? (string) $hook_extra['theme'] : 'aaf-heartland';
	$desired = rtrim( $remote_source, '/\\' ) . '/' . $folder;
	if ( rtrim( $source, '/\\' ) === $desired ) {
		return $source;
	}
	if ( $wp_filesystem && $wp_filesystem->move( rtrim( $source, '/\\' ), $desired, true ) ) {
		return $desired . '/';
	}
	return new WP_Error( 'aaf_update_folder', 'The theme folder could not be renamed during the update.' );
}
add_filter( 'upgrader_source_selection', 'aaf_update_fix_folder', 10, 4 );
