<?php
/**
 * Theme updates from GitHub releases.
 *
 * Every version tag (v1.2.3) publishes a release with two files:
 * realcanvas.zip and update.json (see .github/workflows/theme.yml).
 * WordPress asks this filter for updates because style.css has an
 * `Update URI` on github.com. Core compares versions and does the install.
 *
 * update.json is a plain release download, not an API call, so GitHub's API
 * rate limit doesn't apply. That only works while the repo is public.
 *
 * @package realcanvas
 */

defined( 'ABSPATH' ) || exit;

const REALCANVAS_REPO_URL = 'https://github.com/tohby/realcanvas';

add_filter( 'update_themes_github.com', function ( $update, $theme_data, $stylesheet ) {
	// Other themes may use github.com too: only answer for this one.
	if ( 'realcanvas' !== $stylesheet || REALCANVAS_REPO_URL !== ( $theme_data['UpdateURI'] ?? '' ) ) {
		return $update;
	}

	// An update replaces the whole folder. Never offer one on a git checkout:
	// it would delete the repository and any uncommitted work.
	if ( file_exists( get_theme_root( $stylesheet ) . '/' . $stylesheet . '/.git' ) ) {
		return $update;
	}

	$response = wp_remote_get( REALCANVAS_REPO_URL . '/releases/latest/download/update.json', array( 'timeout' => 10 ) );
	if ( 200 !== wp_remote_retrieve_response_code( $response ) ) {
		return $update;
	}

	$release = json_decode( wp_remote_retrieve_body( $response ), true );
	if ( ! is_array( $release ) || ! preg_match( '/^\d+\.\d+\.\d+$/', (string) ( $release['version'] ?? '' ) ) ) {
		return $update;
	}

	$version = $release['version'];
	return array(
		'theme'        => $stylesheet,
		'version'      => $version,
		'url'          => REALCANVAS_REPO_URL . '/releases/tag/v' . $version,
		'package'      => REALCANVAS_REPO_URL . '/releases/download/v' . $version . '/realcanvas.zip',
		'requires'     => (string) ( $release['requires'] ?? '' ),
		'requires_php' => (string) ( $release['requires_php'] ?? '' ),
	);
}, 10, 3 );
