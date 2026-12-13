<?php
/**
 * Digital Asset Links for the Android app (Trusted Web Activity).
 *
 * Serves /.well-known/assetlinks.json from the package name and signing
 * certificate fingerprints entered in the dashboard, so the Play Store app
 * opens the site full screen without the browser bar. Fingerprints are
 * public data, not secrets.
 *
 * @package SportsArena\Core
 */

namespace SportsArena\Core;

defined( 'ABSPATH' ) || exit;

/**
 * App links.
 */
final class App_Links {

	/**
	 * Hook into WordPress.
	 *
	 * @return void
	 */
	public function register_hooks() {
		add_action( 'init', array( $this, 'serve' ), 0 );
	}

	/**
	 * Statement list, or an empty array when the app is not configured.
	 *
	 * @return array<int,array<string,mixed>>
	 */
	public static function statements() {
		$package = (string) Options::get( 'android_package' );
		$prints  = array_values( array_filter( preg_split( '/\s+/', (string) Options::get( 'android_sha256' ) ) ) );
		if ( '' === $package || ! $prints ) {
			return array();
		}
		return array(
			array(
				'relation' => array( 'delegate_permission/common.handle_all_urls' ),
				'target'   => array(
					'namespace'                => 'android_app',
					'package_name'             => $package,
					'sha256_cert_fingerprints' => $prints,
				),
			),
		);
	}

	/**
	 * Answer /.well-known/assetlinks.json before WordPress routes the request.
	 * Android only reads it at the domain root.
	 *
	 * @return void
	 */
	public function serve() {
		if ( empty( $_SERVER['REQUEST_URI'] ) ) {
			return;
		}
		$path = (string) wp_parse_url( esc_url_raw( wp_unslash( $_SERVER['REQUEST_URI'] ) ), PHP_URL_PATH );
		if ( '/.well-known/assetlinks.json' !== $path ) {
			return;
		}
		$statements = self::statements();
		if ( ! $statements ) {
			return; // Not configured: WordPress answers 404.
		}
		header( 'Content-Type: application/json; charset=utf-8' );
		header( 'Cache-Control: public, max-age=3600' );
		header( 'Access-Control-Allow-Origin: *' );
		echo wp_json_encode( $statements, JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT );
		exit;
	}
}
