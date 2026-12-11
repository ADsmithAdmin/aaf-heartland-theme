<?php
/**
 * Theme updates from GitHub.
 *
 * Each new version of the theme is published as a release on GitHub, with the theme
 * zip (aaf-heartland.zip) attached. This checks the latest release a few times a day;
 * when its version is newer than the one installed, WordPress shows "Update available"
 * for the theme in Dashboard > Updates and Appearance > Themes, like any other theme.
 * Updating keeps all Customizer settings and members, as uploading the zip does.
 *
 * @package AAF_Heartland
 */

defined( 'ABSPATH' ) || exit;

/**
 * The GitHub repository releases come from, as "owner/name". To turn update checks
 * off, add define( 'AAF_UPDATE_REPO', '' ); to wp-config.php.
 */
if ( ! defined( 'AAF_UPDATE_REPO' ) ) {
	define( 'AAF_UPDATE_REPO', 'ADsmithAdmin/aaf-heartland-theme' );
}

/**
 * The latest release: array( version, package, url ), or an empty array when there is
 * none or GitHub can't be reached. Cached for three hours (one hour after a failure).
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
		'https://api.github.com/repos/' . AAF_UPDATE_REPO . '/releases/latest',
		array(
			'timeout' => 10,
			'headers' => array(
				'Accept'     => 'application/vnd.github+json',
				'User-Agent' => 'AAF-Heartland-theme',
			),
		)
	);
	if ( ! is_wp_error( $response ) && 200 === (int) wp_remote_retrieve_response_code( $response ) ) {
		$data    = json_decode( (string) wp_remote_retrieve_body( $response ), true );
		$version = is_array( $data ) && isset( $data['tag_name'] ) ? ltrim( (string) $data['tag_name'], 'vV' ) : '';
		$package = '';
		foreach ( (array) ( is_array( $data ) && isset( $data['assets'] ) ? $data['assets'] : array() ) as $asset ) {
			if ( isset( $asset['name'], $asset['browser_download_url'] ) && 'aaf-heartland.zip' === $asset['name'] ) {
				$package = (string) $asset['browser_download_url'];
				break;
			}
		}
		if ( '' !== $version && '' !== $package && preg_match( '/^\d+(\.\d+)*$/', $version ) ) {
			$release = array(
				'version' => $version,
				'package' => $package,
				'url'     => isset( $data['html_url'] ) ? (string) $data['html_url'] : 'https://github.com/' . AAF_UPDATE_REPO . '/releases',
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
