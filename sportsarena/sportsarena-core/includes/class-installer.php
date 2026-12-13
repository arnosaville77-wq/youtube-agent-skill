<?php
/**
 * Activation / deactivation / schema upgrades.
 *
 * @package SportsArena\Core
 */

namespace SportsArena\Core;

defined( 'ABSPATH' ) || exit;

/**
 * Installer.
 */
final class Installer {

	const DB_VERSION        = '1.0.0';
	const DB_VERSION_OPTION = 'sportsarena_db_version';

	/**
	 * Plugin activation.
	 *
	 * @return void
	 */
	public static function activate() {
		self::create_tables();
		add_option( Options::GENERAL, Options::general_defaults() );
		add_option( Options::ADS, Options::ads_defaults() );
		add_option( Options::CONSENT, Options::consent_defaults() );

		( new Post_Types() )->register();
		( new Rewrites() )->add_rules();
		Data\Sync::schedule_events();
		News_Sections::create();
		Pages::create_required_pages();
		flush_rewrite_rules();
	}

	/**
	 * Plugin deactivation: remove scheduled events, keep all data.
	 *
	 * @return void
	 */
	public static function deactivate() {
		Data\Sync::unschedule_events();
		wp_clear_scheduled_hook( Logo_Cache::HOOK );
		flush_rewrite_rules();
	}

	/**
	 * Run schema upgrades when the stored version is older.
	 *
	 * @return void
	 */
	public static function maybe_upgrade() {
		if ( get_option( self::DB_VERSION_OPTION ) !== self::DB_VERSION ) {
			self::create_tables();
		}
		if ( ! get_option( 'sportsarena_posts_language' ) ) {
			// News written before multilingual mode belong to the site language.
			Languages::tag_existing_posts();
			update_option( 'sportsarena_posts_language', 1, false );
		}
		if ( ! get_option( 'sportsarena_logos_on' ) ) {
			// Club and competition crests are shown by default (once; the
			// setting can still be turned off afterwards).
			$general = get_option( Options::GENERAL );
			if ( is_array( $general ) && empty( $general['allow_logos'] ) ) {
				$general['allow_logos'] = 1;
				update_option( Options::GENERAL, $general );
			}
			update_option( 'sportsarena_logos_on', 1, false );
		}
		if ( ! get_option( 'sportsarena_comp_logos' ) ) {
			// Competitions created before the emblem catalogue get theirs.
			Data\Competition_Logos::backfill();
			update_option( 'sportsarena_comp_logos', 1, false );
		}
		if ( ! get_option( 'sportsarena_club_crests' ) ) {
			// Demo clubs used to point at an unlicensed crest library whose
			// images do not always load; they now use the site's own crests.
			self::drop_external_demo_logos();
			update_option( 'sportsarena_club_crests', 1, false );
		}
		if ( ! get_option( 'sportsarena_official_logos' ) ) {
			// The site owner approved the official logos: every club and
			// competition gets its official logo and it shows right away.
			// Logos can still be rejected one by one on the review page, or
			// the approval step turned back on in the settings.
			$general = get_option( Options::GENERAL );
			if ( is_array( $general ) ) {
				$general['review_logos'] = 0;
				$general['allow_logos']  = 1;
				update_option( Options::GENERAL, $general );
			}
			Data\Competition_Logos::backfill();
			Data\Club_Logos::backfill();
			Repository::bump_version();
			update_option( 'sportsarena_official_logos', 1, false );
		}
	}

	/**
	 * Remove logo URLs of the old demo crest library from teams and
	 * competitions (and their cached copies).
	 *
	 * @return void
	 */
	private static function drop_external_demo_logos() {
		$ids = get_posts(
			array(
				'post_type'        => array( 'team', 'competition' ),
				'post_status'      => 'any',
				'posts_per_page'   => -1,
				'fields'           => 'ids',
				'no_found_rows'    => true,
				'suppress_filters' => true,
				'sa_all_languages' => true,
				'meta_query'       => array( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_query -- One-time migration.
					array(
						'key'     => '_sa_logo_url',
						'value'   => 'football-logos.cc',
						'compare' => 'LIKE',
					),
				),
			)
		);
		foreach ( $ids as $id ) {
			delete_post_meta( $id, '_sa_logo_url' );
			delete_post_meta( $id, '_sa_logo_local' );
		}
		Data\Competition_Logos::backfill();
	}

	/**
	 * Create (or update) the custom tables via dbDelta.
	 *
	 * Tables:
	 * - {prefix}sa_logs:  internal sync / error log shown in the dashboard.
	 * - {prefix}sa_cache: raw API responses (long lived, survives object cache flushes).
	 *
	 * @return void
	 */
	public static function create_tables() {
		global $wpdb;
		require_once ABSPATH . 'wp-admin/includes/upgrade.php';

		$charset = $wpdb->get_charset_collate();
		$logs    = $wpdb->prefix . 'sa_logs';
		$cache   = $wpdb->prefix . 'sa_cache';

		dbDelta(
			"CREATE TABLE {$logs} (
				id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
				created_at datetime NOT NULL,
				level varchar(10) NOT NULL DEFAULT 'info',
				source varchar(60) NOT NULL DEFAULT '',
				message text NOT NULL,
				context longtext NULL,
				PRIMARY KEY  (id),
				KEY level (level),
				KEY created_at (created_at)
			) {$charset};"
		);

		dbDelta(
			"CREATE TABLE {$cache} (
				cache_key char(32) NOT NULL,
				provider varchar(40) NOT NULL DEFAULT '',
				endpoint varchar(191) NOT NULL DEFAULT '',
				payload longtext NOT NULL,
				expires_at int(10) unsigned NOT NULL DEFAULT 0,
				updated_at int(10) unsigned NOT NULL DEFAULT 0,
				PRIMARY KEY  (cache_key),
				KEY expires_at (expires_at)
			) {$charset};"
		);

		update_option( self::DB_VERSION_OPTION, self::DB_VERSION );
	}
}
