<?php
/**
 * Theme updates from GitHub releases.
 *
 * Publish a GitHub release tagged vX.Y.Z (matching "Version: X.Y.Z" in style.css).
 * The release workflow attaches prego.zip, and every site running this theme is
 * offered the update under Dashboard → Updates and Appearance → Themes.
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }

define( 'PREGO_GH_REPO', 'zaheerabas/prego-industries' );
define( 'PREGO_GH_ASSET', 'prego.zip' );

/** Latest release info from GitHub, cached (6 h, or 1 h after a failed check). */
function prego_gh_release() {
	$rel = get_site_transient( 'prego_gh_release' );
	if ( false !== $rel ) { return $rel; }
	$rel = array();
	$res = wp_remote_get(
		'https://api.github.com/repos/' . PREGO_GH_REPO . '/releases/latest',
		array(
			'timeout' => 10,
			'headers' => array(
				'Accept'     => 'application/vnd.github+json',
				'User-Agent' => 'prego-theme/' . PREGO_VER,
			),
		)
	);
	if ( ! is_wp_error( $res ) && 200 === wp_remote_retrieve_response_code( $res ) ) {
		$body = json_decode( wp_remote_retrieve_body( $res ), true );
		$zip  = '';
		foreach ( isset( $body['assets'] ) ? (array) $body['assets'] : array() as $a ) {
			if ( isset( $a['name'], $a['browser_download_url'] ) && PREGO_GH_ASSET === $a['name'] ) { $zip = $a['browser_download_url']; }
		}
		if ( $zip && ! empty( $body['tag_name'] ) ) {
			$rel = array(
				'version' => ltrim( (string) $body['tag_name'], 'vV' ),
				'package' => $zip,
				'url'     => isset( $body['html_url'] ) ? $body['html_url'] : 'https://github.com/' . PREGO_GH_REPO . '/releases',
			);
		}
	}
	set_site_transient( 'prego_gh_release', $rel, $rel ? 6 * HOUR_IN_SECONDS : HOUR_IN_SECONDS );
	return $rel;
}

/* Offer the update when the latest release is newer than the installed theme. */
add_filter( 'pre_set_site_transient_update_themes', function ( $transient ) {
	if ( ! is_object( $transient ) ) { return $transient; }
	$slug = get_template();
	$cur  = wp_get_theme( $slug )->get( 'Version' );
	$rel  = prego_gh_release();
	$item = array( 'theme' => $slug, 'url' => 'https://github.com/' . PREGO_GH_REPO, 'requires' => '6.4', 'requires_php' => '7.4' );
	if ( $rel && version_compare( $rel['version'], $cur, '>' ) ) {
		$transient->response[ $slug ] = array_merge( $item, array( 'new_version' => $rel['version'], 'url' => $rel['url'], 'package' => $rel['package'] ) );
	} else {
		unset( $transient->response[ $slug ] );
		$transient->no_update[ $slug ] = $item + array( 'new_version' => $cur, 'package' => '' );
	}
	return $transient;
} );

/* Never ask WordPress.org about this theme: a theme there with the same folder name must not replace it. */
add_filter( 'http_request_args', function ( $args, $url ) {
	if ( false === strpos( $url, '://api.wordpress.org/themes/update-check/' ) || empty( $args['body']['themes'] ) ) { return $args; }
	$themes = json_decode( $args['body']['themes'], true );
	if ( is_array( $themes ) && isset( $themes['themes'][ get_template() ] ) ) {
		unset( $themes['themes'][ get_template() ] );
		$args['body']['themes'] = wp_json_encode( $themes );
	}
	return $args;
}, 10, 2 );

/* Keep the installed folder name when the zip's top folder is named differently. */
add_filter( 'upgrader_source_selection', function ( $source, $remote_source, $upgrader, $extra = array() ) {
	global $wp_filesystem;
	$slug = get_template();
	if ( empty( $extra['theme'] ) || $extra['theme'] !== $slug || ! $wp_filesystem ) { return $source; }
	$want = trailingslashit( $remote_source ) . $slug . '/';
	if ( untrailingslashit( $source ) === untrailingslashit( $want ) ) { return $source; }
	return $wp_filesystem->move( $source, $want, true ) ? $want : $source;
}, 10, 4 );

/* "Check again" on Dashboard → Updates also re-checks GitHub. */
add_action( 'load-update-core.php', function () {
	if ( isset( $_GET['force-check'] ) ) { delete_site_transient( 'prego_gh_release' ); } // phpcs:ignore WordPress.Security.NonceVerification.Recommended
} );
