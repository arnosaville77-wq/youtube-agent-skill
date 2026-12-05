<?php
/**
 * Built-in list of official club crests: the API-Football team id of
 * well-known clubs, so their official crest (the same image API-Football
 * sends with its data) can be prepared for review without an API key.
 * Clubs not listed get their official crest from the provider data once
 * an API-Football key is entered.
 *
 * Nothing here is shown on the site by itself: every crest waits on the
 * «مراجعة الشعارات» page until the site owner approves it.
 *
 * @package SportsArena\Core
 */

namespace SportsArena\Core\Data;

defined( 'ABSPATH' ) || exit;

/**
 * Official club crest catalogue.
 */
final class Club_Logos {

	/**
	 * Image address of a team crest by API-Football team id.
	 */
	const BASE = 'https://media.api-sports.io/football/teams/%d.png';

	/**
	 * Club name (as in Club_Crests::catalogue()) => API-Football team id.
	 *
	 * @return array<string,int>
	 */
	public static function ids() {
		return array(
			// England.
			'Arsenal'                  => 42,
			'Aston Villa'              => 66,
			'Bournemouth'              => 35,
			'Brentford'                => 55,
			'Brighton'                 => 51,
			'Burnley'                  => 44,
			'Chelsea'                  => 49,
			'Crystal Palace'           => 52,
			'Everton'                  => 45,
			'Fulham'                   => 36,
			'Leeds United'             => 63,
			'Leicester'                => 46,
			'Liverpool'                => 40,
			'Manchester City'          => 50,
			'Manchester United'        => 33,
			'Newcastle'                => 34,
			'Nottingham Forest'        => 65,
			'Southampton'              => 41,
			'Sunderland'               => 746,
			'Tottenham'                => 47,
			'West Ham'                 => 48,
			'Wolves'                   => 39,
			'Coventry City'            => 1346,
			'Ipswich Town'             => 57,
			'Hull City'                => 64,
			'Norwich'                  => 71,
			'Watford'                  => 38,
			'West Brom'                => 60,
			'Middlesbrough'            => 70,
			'Blackburn'                => 67,
			'Cardiff'                  => 43,
			'Derby'                    => 69,
			'Luton'                    => 1359,
			'Millwall'                 => 58,
			'Preston'                  => 59,
			'QPR'                      => 72,
			'Sheffield Utd'            => 62,
			'Sheffield Wednesday'      => 74,
			'Stoke City'               => 75,
			'Swansea'                  => 76,
			// Spain.
			'Real Madrid'              => 541,
			'Barcelona'                => 529,
			'Atletico Madrid'          => 530,
			'Athletic Club'            => 531,
			'Valencia'                 => 532,
			'Villarreal'               => 533,
			'Las Palmas'               => 534,
			'Malaga'                   => 535,
			'Sevilla'                  => 536,
			'Leganes'                  => 537,
			'Celta Vigo'               => 538,
			'Levante'                  => 539,
			'Espanyol'                 => 540,
			'Alaves'                   => 542,
			'Real Betis'               => 543,
			'Deportivo La Coruna'      => 544,
			'Eibar'                    => 545,
			'Getafe'                   => 546,
			'Girona'                   => 547,
			'Real Sociedad'            => 548,
			'Granada CF'               => 715,
			'Real Oviedo'              => 718,
			'Valladolid'               => 720,
			'Almeria'                  => 723,
			'Cadiz'                    => 724,
			'Osasuna'                  => 727,
			'Rayo Vallecano'           => 728,
			'Elche'                    => 797,
			'Mallorca'                 => 798,
			// Italy.
			'Lazio'                    => 487,
			'Sassuolo'                 => 488,
			'AC Milan'                 => 489,
			'Cagliari'                 => 490,
			'Napoli'                   => 492,
			'Udinese'                  => 494,
			'Genoa'                    => 495,
			'Juventus'                 => 496,
			'AS Roma'                  => 497,
			'Sampdoria'                => 498,
			'Atalanta'                 => 499,
			'Bologna'                  => 500,
			'Fiorentina'               => 502,
			'Torino'                   => 503,
			'Hellas Verona'            => 504,
			'Inter'                    => 505,
			'Empoli'                   => 511,
			'Frosinone'                => 512,
			'Salernitana'              => 514,
			'Spezia'                   => 515,
			'Venezia'                  => 517,
			'Cremonese'                => 520,
			'Parma'                    => 523,
			'Pisa'                     => 801,
			'Lecce'                    => 867,
			'Como'                     => 895,
			'Monza'                    => 1579,
			// Germany.
			'Bayern Munich'            => 157,
			'Fortuna Düsseldorf'       => 158,
			'Hertha Berlin'            => 159,
			'Freiburg'                 => 160,
			'Wolfsburg'                => 161,
			'Werder Bremen'            => 162,
			'Borussia Monchengladbach' => 163,
			'Mainz 05'                 => 164,
			'Borussia Dortmund'        => 165,
			'Hannover 96'              => 166,
			'Hoffenheim'               => 167,
			'Bayer Leverkusen'         => 168,
			'Eintracht Frankfurt'      => 169,
			'Augsburg'                 => 170,
			'VfB Stuttgart'            => 172,
			'RB Leipzig'               => 173,
			'Schalke 04'               => 174,
			'Hamburger SV'             => 175,
			'Bochum'                   => 176,
			'Heidenheim'               => 180,
			'Darmstadt'                => 181,
			'Union Berlin'             => 182,
			'Paderborn'                => 185,
			'St. Pauli'                => 186,
			'Holstein Kiel'            => 191,
			'FC Koln'                  => 192,
			// France.
			'Angers'                   => 77,
			'Bordeaux'                 => 78,
			'Lille'                    => 79,
			'Lyon'                     => 80,
			'Marseille'                => 81,
			'Montpellier'              => 82,
			'Nantes'                   => 83,
			'Nice'                     => 84,
			'Paris Saint Germain'      => 85,
			'Monaco'                   => 91,
			'Reims'                    => 93,
			'Rennes'                   => 94,
			'Strasbourg'               => 95,
			'Toulouse'                 => 96,
			'Lorient'                  => 97,
			'Clermont Foot'            => 99,
			'Brest'                    => 106,
			'Auxerre'                  => 108,
			'Troyes'                   => 110,
			'Le Havre'                 => 111,
			'Metz'                     => 112,
			'Paris FC'                 => 114,
			'Lens'                     => 116,
			'Saint Etienne'            => 1063,
			// Netherlands, Portugal, Turkey, Belgium, Scotland.
			'Ajax'                     => 194,
			'PSV Eindhoven'            => 197,
			'AZ Alkmaar'               => 201,
			'Feyenoord'                => 209,
			'FC Twente'                => 415,
			'Benfica'                  => 211,
			'FC Porto'                 => 212,
			'SC Braga'                 => 217,
			'Guimaraes'                => 224,
			'Sporting CP'              => 228,
			'Besiktas'                 => 549,
			'Basaksehir'               => 564,
			'Fenerbahce'               => 611,
			'Galatasaray'              => 645,
			'Trabzonspor'              => 998,
			'Anderlecht'               => 554,
			'Club Brugge'              => 569,
			'Gent'                     => 631,
			'Standard Liege'           => 733,
			'Antwerp'                  => 740,
			'Genk'                     => 742,
			'Celtic'                   => 247,
			'Hibernian'                => 249,
			'Aberdeen'                 => 252,
			'Hearts'                   => 254,
			'Rangers'                  => 257,
			// Saudi Arabia and Egypt.
			'Al-Ahli Jeddah'           => 2929,
			'Al-Hilal Saudi FC'        => 2932,
			'Al-Shabab'                => 2934,
			'Al-Ittihad FC'            => 2938,
			'Al-Nassr'                 => 2939,
			'Al Ahly'                  => 1029,
			'Zamalek SC'               => 1040,
		);
	}

	/**
	 * Official crest address for a club name, or '' when not listed.
	 *
	 * @param string $name Club name (English, as the provider sends it).
	 * @return string
	 */
	public static function url( $name ) {
		$ids = self::ids();
		$key = Club_Crests::canonical( $name );
		return isset( $ids[ $key ] ) ? sprintf( self::BASE, $ids[ $key ] ) : '';
	}

	/**
	 * Official crest address for a team post (football only).
	 *
	 * @param int $team_id Team ID.
	 * @return string
	 */
	public static function for_team( $team_id ) {
		$terms = get_the_terms( $team_id, 'sport' );
		if ( $terms && ! is_wp_error( $terms ) && 'football' !== $terms[0]->slug ) {
			return '';
		}
		$name = (string) get_post_meta( $team_id, '_sa_name_en', true );
		return self::url( '' !== $name ? $name : get_the_title( $team_id ) );
	}

	/**
	 * Give every listed club with no crest yet its official crest address.
	 * The crests then wait for approval on the review page.
	 *
	 * @return int Number of clubs updated.
	 */
	public static function backfill() {
		$ids   = get_posts(
			array(
				'post_type'        => 'team',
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
			$url = self::for_team( $id );
			if ( '' !== $url ) {
				update_post_meta( $id, '_sa_logo_url', esc_url_raw( $url ) );
				++$count;
			}
		}
		return $count;
	}
}
