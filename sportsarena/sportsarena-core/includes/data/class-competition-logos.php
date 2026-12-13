<?php
/**
 * Built-in emblem catalogue for well-known competitions (world, continental,
 * national leagues and cups), so a competition always has its own emblem
 * even when it was created by hand, by a provider that sends none, or by
 * the demo data. Emblems are the API-Sports league images (the same ones
 * API-Football sends with its data), looked up by English name + country.
 *
 * @package SportsArena\Core
 */

namespace SportsArena\Core\Data;

defined( 'ABSPATH' ) || exit;

/**
 * Competition emblem catalogue.
 */
final class Competition_Logos {

	/**
	 * Football: "name|country" (country '' = any) => API-Football league id.
	 *
	 * @return array<string,int>
	 */
	private static function football() {
		return array(
			// World and continental (national teams).
			'world cup|'                           => 1,
			'fifa world cup|'                      => 1,
			'euro championship|'                   => 4,
			'uefa european championship|'          => 4,
			'uefa nations league|'                 => 5,
			'africa cup of nations|'               => 6,
			'asian cup|'                           => 7,
			'afc asian cup|'                       => 7,
			'copa america|'                        => 9,
			'friendlies|'                          => 10,
			'olympics men|'                        => 480,
			'gold cup|'                            => 22,
			'concacaf gold cup|'                   => 22,
			// Clubs: continental and world.
			'uefa champions league|'               => 2,
			'uefa europa league|'                  => 3,
			'uefa europa conference league|'       => 848,
			'uefa conference league|'              => 848,
			'uefa super cup|'                      => 531,
			'fifa club world cup|'                 => 15,
			'club world cup|'                      => 15,
			'caf champions league|'                => 12,
			'caf confederation cup|'               => 20,
			'afc champions league|'                => 17,
			'afc champions league elite|'          => 17,
			'copa libertadores|'                   => 13,
			'copa sudamericana|'                   => 11,
			'concacaf champions cup|'              => 16,
			// England.
			'premier league|england'               => 39,
			'championship|england'                 => 40,
			'league one|england'                   => 41,
			'league two|england'                   => 42,
			'fa cup|england'                       => 45,
			'league cup|england'                   => 48,
			'efl cup|england'                      => 48,
			'community shield|england'             => 528,
			// Spain.
			'la liga|spain'                        => 140,
			'segunda división|spain'               => 141,
			'segunda division|spain'               => 141,
			'copa del rey|spain'                   => 143,
			'super cup|spain'                      => 556,
			'supercopa de españa|spain'            => 556,
			// Italy.
			'serie a|italy'                        => 135,
			'serie b|italy'                        => 136,
			'coppa italia|italy'                   => 137,
			'super cup|italy'                      => 547,
			'supercoppa italiana|italy'            => 547,
			// Germany.
			'bundesliga|germany'                   => 78,
			'2. bundesliga|germany'                => 79,
			'dfb pokal|germany'                    => 81,
			'super cup|germany'                    => 529,
			// France.
			'ligue 1|france'                       => 61,
			'ligue 2|france'                       => 62,
			'coupe de france|france'               => 66,
			'trophée des champions|france'         => 526,
			// Other European leagues.
			'eredivisie|netherlands'               => 88,
			'knvb beker|netherlands'               => 90,
			'primeira liga|portugal'               => 94,
			'liga portugal|portugal'               => 94,
			'taça de portugal|portugal'            => 96,
			'süper lig|turkey'                     => 203,
			'super lig|turkey'                     => 203,
			'jupiler pro league|belgium'           => 144,
			'premiership|scotland'                 => 179,
			'super league|switzerland'             => 207,
			'bundesliga|austria'                   => 218,
			'superliga|denmark'                    => 119,
			'eliteserien|norway'                   => 103,
			'allsvenskan|sweden'                   => 113,
			'super league 1|greece'                => 197,
			'premier league|russia'                => 235,
			'premier league|ukraine'               => 333,
			'ekstraklasa|poland'                   => 106,
			'czech liga|czech-republic'            => 345,
			// Arab and African leagues and cups.
			'pro league|saudi-arabia'              => 307,
			'pro league|saudi arabia'              => 307,
			'saudi pro league|'                    => 307,
			'premier league|egypt'                 => 233,
			'botola pro|morocco'                   => 200,
			'ligue 1|tunisia'                      => 202,
			'ligue 1|algeria'                      => 186,
			'stars league|qatar'                   => 305,
			'qsl|qatar'                            => 305,
			'pro league|united-arab-emirates'      => 301,
			'uae pro league|'                      => 301,
			// The Americas and Asia.
			'serie a|brazil'                       => 71,
			'liga profesional argentina|argentina' => 128,
			'major league soccer|usa'              => 253,
			'mls|usa'                              => 253,
			'liga mx|mexico'                       => 262,
			'j1 league|japan'                      => 98,
			'k league 1|south-korea'               => 292,
			'super league|china'                   => 169,
			'a-league|australia'                   => 188,
		);
	}

	/**
	 * Basketball: "name|country" => API-Basketball league id.
	 *
	 * @return array<string,int>
	 */
	private static function basketball() {
		return array(
			'nba|usa'     => 12,
			'nba|'        => 12,
			'euroleague|' => 120,
		);
	}

	/**
	 * Emblem URL of a competition from its English name and country, or ''.
	 *
	 * @param string $name    English name (as sent by the provider).
	 * @param string $country English country ('World' for international).
	 * @param string $sport   Sport slug.
	 * @return string
	 */
	public static function url( $name, $country = '', $sport = 'football' ) {
		$name    = self::key( $name );
		$country = self::key( $country );
		if ( '' === $name ) {
			return '';
		}
		$map  = 'basketball' === $sport ? self::basketball() : ( 'football' === $sport ? self::football() : array() );
		$keys = array( $name . '|' . $country, $name . '|' . str_replace( ' ', '-', $country ), $name . '|' );
		foreach ( $keys as $key ) {
			if ( isset( $map[ $key ] ) ) {
				return 'https://media.api-sports.io/' . $sport . '/leagues/' . $map[ $key ] . '.png';
			}
		}
		return '';
	}

	/**
	 * Emblem URL for an existing competition post, or ''.
	 *
	 * @param int $post_id Competition ID.
	 * @return string
	 */
	public static function for_post( $post_id ) {
		$terms = get_the_terms( $post_id, 'sport' );
		$sport = $terms && ! is_wp_error( $terms ) ? $terms[0]->slug : 'football';
		$name  = (string) get_post_meta( $post_id, '_sa_name_en', true );
		return self::url( '' !== $name ? $name : get_the_title( $post_id ), (string) get_post_meta( $post_id, '_sa_country_en', true ), $sport );
	}

	/**
	 * Give every competition without an emblem its catalogue emblem.
	 *
	 * @return int Number of competitions updated.
	 */
	public static function backfill() {
		$ids   = get_posts(
			array(
				'post_type'        => 'competition',
				'post_status'      => 'any',
				'posts_per_page'   => -1,
				'fields'           => 'ids',
				'no_found_rows'    => true,
				'suppress_filters' => true,
				'sa_all_languages' => true,
			)
		);
		$count = 0;
		foreach ( $ids as $id ) {
			if ( '' !== (string) get_post_meta( $id, '_sa_logo_url', true ) ) {
				continue;
			}
			$url = self::for_post( $id );
			if ( '' !== $url ) {
				update_post_meta( $id, '_sa_logo_url', esc_url_raw( $url ) );
				++$count;
			}
		}
		return $count;
	}

	/**
	 * Normalized lookup key.
	 *
	 * @param string $text Text.
	 * @return string
	 */
	private static function key( $text ) {
		return trim( preg_replace( '/\s+/', ' ', mb_strtolower( (string) $text ) ) );
	}
}
