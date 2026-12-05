<?php
/**
 * Demo (seed) data so the site can be previewed before connecting an API.
 * Everything created here is flagged with _sa_demo = 1 and can be removed
 * from Tools > "حذف البيانات التجريبية" or `wp sportsarena unseed`.
 *
 * @package SportsArena\Core
 */

namespace SportsArena\Core;

use SportsArena\Core\Data\Importer;
use SportsArena\Core\Data\Names;

defined( 'ABSPATH' ) || exit;

/**
 * Seeder.
 */
final class Seeder {

	const PROVIDER = 'demo';

	/**
	 * Competitions: key => array( name, country, sport, priority, teams[] ).
	 *
	 * @return array<string,array>
	 */
	private static function competitions() {
		return array(
			'ucl'    => array( 'UEFA Champions League', 'World', 'football', 1, array( 'Real Madrid', 'Manchester City', 'Bayern Munich', 'Paris Saint Germain', 'Inter', 'Arsenal' ) ),
			'pl'     => array( 'Premier League', 'England', 'football', 2, array( 'Liverpool', 'Arsenal', 'Manchester City', 'Chelsea', 'Manchester United', 'Tottenham', 'Newcastle', 'Aston Villa', 'Brighton', 'Everton', 'Bournemouth', 'Brentford', 'Crystal Palace', 'Fulham', 'Nottingham Forest', 'Leeds United', 'Sunderland', 'Coventry City', 'Ipswich Town', 'Hull City' ) ),
			'laliga' => array( 'La Liga', 'Spain', 'football', 3, array( 'Real Madrid', 'Barcelona', 'Atletico Madrid', 'Sevilla', 'Real Sociedad', 'Villarreal', 'Real Betis', 'Valencia', 'Athletic Club', 'Celta Vigo', 'Osasuna', 'Getafe', 'Rayo Vallecano', 'Espanyol', 'Alaves', 'Elche', 'Levante', 'Malaga', 'Racing Santander', 'Deportivo La Coruna' ) ),
			'spl'    => array( 'Pro League', 'Saudi Arabia', 'football', 4, array( 'Al-Hilal Saudi FC', 'Al-Nassr', 'Al-Ittihad FC', 'Al-Ahli Jeddah', 'Al-Shabab', 'Al-Taawoun', 'Al-Qadsiah', 'Al-Ettifaq', 'Al-Fateh', 'Al-Khaleej', 'Al-Fayha', 'Al-Riyadh', 'Al-Kholood', 'Al-Hazem', 'Neom', 'Diriyah', 'Abha', 'Al-Faisaly' ) ),
			'egy'    => array( 'Premier League', 'Egypt', 'football', 5, array( 'Al Ahly', 'Zamalek SC', 'Pyramids FC', 'Al Masry', 'Ceramica Cleopatra', 'ZED FC', 'Smouha', 'ENPPI', 'National Bank of Egypt', 'Al Ittihad Alexandria', 'Al Mokawloon Al Arab', 'Modern Sport', 'El Gouna', 'Petrojet', 'Talaea El Gaish', 'Ghazl El Mahalla', 'Wadi Degla', 'El Qanah', 'Abu Qir Semad', 'Asyut Petroleum' ) ),
			'botola' => array( 'Botola Pro', 'Morocco', 'football', 6, array( 'Wydad AC', 'Raja Casablanca', 'AS FAR', 'RS Berkane', 'FUS Rabat', 'Maghreb Fez', 'Hassania Agadir', 'IR Tanger', 'Union Touarga', 'COD Meknes', 'Difaa El Jadida', 'RCA Zemamra', 'Kawkab Marrakech', 'Moghreb Tetouan', 'Amal Tiznit', 'Widad Temara' ) ),
			'ligue1' => array( 'Ligue 1', 'France', 'football', 7, array( 'Paris Saint Germain', 'Marseille', 'Monaco', 'Lyon', 'Lille', 'Nice', 'Lens', 'Rennes', 'Strasbourg', 'Brest', 'Toulouse', 'Auxerre', 'Angers', 'Le Havre', 'Lorient', 'Paris FC', 'Le Mans', 'Troyes' ) ),
			'seriea' => array( 'Serie A', 'Italy', 'football', 8, array( 'Inter', 'Napoli', 'Juventus', 'AC Milan', 'Atalanta', 'AS Roma', 'Lazio', 'Fiorentina', 'Bologna', 'Torino', 'Como', 'Udinese', 'Genoa', 'Cagliari', 'Parma', 'Lecce', 'Sassuolo', 'Venezia', 'Monza', 'Frosinone' ) ),
			'bund'   => array( 'Bundesliga', 'Germany', 'football', 9, array( 'Bayern Munich', 'Bayer Leverkusen', 'Borussia Dortmund', 'RB Leipzig', 'Eintracht Frankfurt', 'VfB Stuttgart', 'Freiburg', 'Werder Bremen', 'Borussia Monchengladbach', 'Hoffenheim', 'Mainz 05', 'Union Berlin', 'Augsburg', 'FC Koln', 'Hamburger SV', 'Schalke 04', 'Paderborn', 'Elversberg' ) ),
			'nba'    => array( 'NBA', 'USA', 'basketball', 10, array( 'Los Angeles Lakers', 'Boston Celtics', 'Golden State Warriors', 'Denver Nuggets' ) ),
			'atp'    => array( 'ATP Finals', 'World', 'tennis', 12, array( 'Carlos Alcaraz', 'Jannik Sinner', 'Novak Djokovic', 'Alexander Zverev' ) ),
		);
	}

	/**
	 * Real country of demo teams / athletes (competition country otherwise).
	 *
	 * @param string $name     Team name.
	 * @param string $fallback Competition country.
	 * @return string
	 */
	private static function team_country( $name, $fallback ) {
		$map = array(
			'Real Madrid'         => 'Spain',
			'Manchester City'     => 'England',
			'Bayern Munich'       => 'Germany',
			'Paris Saint Germain' => 'France',
			'Inter'               => 'Italy',
			'Arsenal'             => 'England',
			'Carlos Alcaraz'      => 'Spain',
			'Jannik Sinner'       => 'Italy',
			'Novak Djokovic'      => 'Serbia',
			'Alexander Zverev'    => 'Germany',
		);
		return $map[ $name ] ?? $fallback;
	}

	/**
	 * Last-five form of a demo table row, in line with its record (W/D/L).
	 *
	 * @param int $i    Table position (0-based).
	 * @param int $win  Wins out of 10.
	 * @param int $draw Draws out of 10.
	 * @return string
	 */
	private static function demo_form( $i, $win, $draw ) {
		$form = '';
		for ( $k = 0; $k < 5; $k++ ) {
			$r     = ( $i * 7 + $k * 3 ) % 10;
			$form .= $r < $win ? 'W' : ( $r < $win + $draw ? 'D' : 'L' );
		}
		return $form;
	}

	/**
	 * Qualification / relegation note of a demo table row, worded like the
	 * provider's ("Promotion - Champions League", "Relegation").
	 *
	 * @param int $i     Table position (0-based).
	 * @param int $count Teams in the table.
	 * @return string
	 */
	private static function demo_zone( $i, $count ) {
		$top = max( 1, (int) round( $count / 5 ) );
		if ( $i < $top ) {
			return 'Promotion - Champions League (Group Stage)';
		}
		if ( $i === $top ) {
			return 'Promotion - Europa League (Group Stage)';
		}
		if ( $count >= 6 && $i >= $count - 2 ) {
			return 'Relegation';
		}
		return '';
	}

	/**
	 * Fictional player names for demo lineups and scorers.
	 *
	 * @return string[]
	 */
	public static function player_names() {
		// Stored in Latin script like provider data; shown in Arabic on Arabic pages (see Languages::text()).
		// 0-10 home starters, 11-21 away starters, 22-27 substitutes (see Demo_Clock).
		return array( 'Ahmed Salem', 'Youssef Ali', 'Mohamed Hassan', 'Omar Khaled', 'Karim Nasser', 'Sami Fouad', 'Ziad Mansour', 'Majed Adel', 'Hisham Reda', 'Tarek Gamal', 'Nabil Fares', 'Rami Saeed', 'Basel Mourad', 'Walid Kamal', 'Faisal Nader', 'Gamal Issa', 'Adam Bennani', 'Ilyas Haddad', 'Hamza Tazi', 'Anas Rahimi', 'Bilal Saidi', 'Mehdi Alaoui', 'Amine Chraibi', 'Yassine Fassi', 'Khalil Amrani', 'Nizar Kabbaj', 'Soufiane Idrissi', 'Reda Bennis' );
	}

	/**
	 * Create the demo data (idempotent: existing demo posts are reused).
	 *
	 * @return int Number of matches created/updated.
	 */
	public static function seed() {
		$importer = new Importer( self::PROVIDER );
		$comps    = self::competitions();
		$today    = new \DateTimeImmutable( 'today', wp_timezone() );
		$matches  = array();
		$n        = 0;

		$make = static function ( $comp_key, $home, $away, $kickoff, $round, array $extra = array() ) use ( $comps, &$n ) {
			$c = $comps[ $comp_key ];
			++$n;
			return array_merge(
				array(
					'external_id' => 'demo-' . $comp_key . '-' . sanitize_title( $home . '-' . $away ) . '-' . gmdate( 'Ymd', $kickoff ),
					'sport'       => $c[2],
					'kickoff'     => $kickoff,
					'status'      => 'scheduled',
					'status_raw'  => 'NS',
					'elapsed'     => null,
					'home'        => array(
						'external_id' => 'demo-team-' . sanitize_title( $home ),
						'name'        => $home,
						'logo'        => '',
						'country'     => self::team_country( $home, $c[1] ),
					),
					'away'        => array(
						'external_id' => 'demo-team-' . sanitize_title( $away ),
						'name'        => $away,
						'logo'        => '',
						'country'     => self::team_country( $away, $c[1] ),
					),
					'score'       => array(
						'home' => null,
						'away' => null,
					),
					'competition' => array(
						'external_id' => 'demo-comp-' . $comp_key,
						'name'        => $c[0],
						'country'     => $c[1],
						'logo'        => '',
						'season'      => '2026',
						'round'       => $round,
						'type'        => 'league',
					),
					'venue'       => '',
					'city'        => '',
					'referee'     => '',
					'events'      => array(),
					'lineups'     => array(),
					'statistics'  => array(),
				),
				$extra
			);
		};

		$at = static function ( \DateTimeImmutable $day, $time ) {
			return $day->modify( $time )->getTimestamp();
		};

		$yesterday = $today->modify( '-1 day' );
		$tomorrow  = $today->modify( '+1 day' );

		// Yesterday: finished results.
		$matches[] = $make(
			'pl',
			'Liverpool',
			'Chelsea',
			$at( $yesterday, '18:30' ),
			'Regular Season - 9',
			array(
				'status'     => 'finished',
				'status_raw' => 'FT',
				'score'      => array(
					'home' => 2,
					'away' => 1,
				),
				'venue'      => 'Anfield',
				'city'       => 'Liverpool',
			)
		);
		$matches[] = $make(
			'laliga',
			'Atletico Madrid',
			'Sevilla',
			$at( $yesterday, '21:00' ),
			'Regular Season - 10',
			array(
				'status'     => 'finished',
				'status_raw' => 'FT',
				'score'      => array(
					'home' => 1,
					'away' => 1,
				),
				'venue'      => 'Metropolitano',
				'city'       => 'Madrid',
			)
		);
		$matches[] = $make(
			'spl',
			'Al-Hilal Saudi FC',
			'Al-Ittihad FC',
			$at( $yesterday, '20:00' ),
			'Regular Season - 7',
			array(
				'status'     => 'finished',
				'status_raw' => 'FT',
				'score'      => array(
					'home' => 3,
					'away' => 0,
				),
				'venue'      => 'Kingdom Arena',
				'city'       => 'Riyadh',
			)
		);
		$matches[] = $make(
			'egy',
			'Al Ahly',
			'Pyramids FC',
			$at( $yesterday, '19:00' ),
			'Regular Season - 8',
			array(
				'status'     => 'finished',
				'status_raw' => 'FT',
				'score'      => array(
					'home' => 2,
					'away' => 2,
				),
				'venue'      => 'Cairo International Stadium',
				'city'       => 'Cairo',
			)
		);

		// Today: kick-offs spread over the day. Demo_Clock plays them out live
		// (minute, goals, cards) and moves the whole demo to each new day.
		$featured  = $at( $today, '22:00' );
		$today_set = array(
			array( 'egy', 'Zamalek SC', 'Al Masry', '11:00', 1, 0 ),
			array( 'seriea', 'Juventus', 'AC Milan', '12:30', 1, 0 ),
			array( 'ucl', 'Manchester City', 'Inter', '13:30', 2, 0 ),
			array( 'pl', 'Arsenal', 'Manchester United', '15:00', 1, 1 ),
			array( 'bund', 'Borussia Dortmund', 'RB Leipzig', '16:30', 3, 1 ),
			array( 'pl', 'Tottenham', 'Newcastle', '17:30', 0, 2 ),
			array( 'spl', 'Al-Nassr', 'Al-Ahli Jeddah', '18:00', 2, 1 ),
			array( 'ligue1', 'Marseille', 'Lyon', '19:45', 2, 2 ),
			array( 'botola', 'Wydad AC', 'Raja Casablanca', '20:00', 1, 1 ),
			array( 'ucl', 'Bayern Munich', 'Paris Saint Germain', '21:00', 3, 2 ),
		);
		foreach ( $today_set as $row ) {
			$matches[] = $make( $row[0], $row[1], $row[2], $at( $today, $row[3] ), 'Regular Season - 10', array( '_final' => array( $row[4], $row[5] ) ) );
		}
		// Featured clásico with lineups and statistics.
		$matches[] = $make(
			'laliga',
			'Real Madrid',
			'Barcelona',
			$featured,
			'Regular Season - 10',
			array(
				'_final'  => array( 2, 1 ),
				'venue'   => 'Santiago Bernabéu',
				'city'    => 'Madrid',
				'referee' => 'Hassan Idrissi',
			)
		);
		$matches[] = $make( 'nba', 'Los Angeles Lakers', 'Boston Celtics', $at( $today, '19:30' ), 'Regular Season', array( '_final' => array( 112, 106 ) ) );
		$matches[] = $make( 'atp', 'Carlos Alcaraz', 'Jannik Sinner', $at( $today, '14:00' ), 'Group Stage', array( '_final' => array( 2, 1 ) ) );

		// Tomorrow.
		$tomorrow_set = array(
			array( 'ucl', 'Real Madrid', 'Arsenal', '22:00' ),
			array( 'pl', 'Aston Villa', 'Brighton', '16:00' ),
			array( 'laliga', 'Villarreal', 'Real Betis', '19:00' ),
			array( 'spl', 'Al-Shabab', 'Al-Taawoun', '17:00' ),
			array( 'nba', 'Golden State Warriors', 'Denver Nuggets', '04:30' ),
			array( 'ligue1', 'Monaco', 'Paris Saint Germain', '20:00' ),
			array( 'seriea', 'Napoli', 'Inter', '19:45' ),
			array( 'bund', 'Bayer Leverkusen', 'Bayern Munich', '18:30' ),
		);
		foreach ( $tomorrow_set as $row ) {
			$matches[] = $make( $row[0], $row[1], $row[2], $at( $tomorrow, $row[3] ), 'Regular Season - 11' );
		}

		// Older meetings for the head-to-head section.
		$meetings = array(
			array( 60, 'Barcelona', 'Real Madrid', 1, 2 ),
			array( 200, 'Real Madrid', 'Barcelona', 3, 1 ),
			array( 380, 'Barcelona', 'Real Madrid', 0, 0 ),
		);
		foreach ( $meetings as $meeting ) {
			$kickoff   = $at( $today->modify( '-' . $meeting[0] . ' days' ), '21:00' );
			$matches[] = $make(
				'laliga',
				$meeting[1],
				$meeting[2],
				$kickoff,
				'Regular Season',
				array(
					'status'     => 'finished',
					'status_raw' => 'FT',
					'score'      => array(
						'home' => $meeting[3],
						'away' => $meeting[4],
					),
				)
			);
		}

		$count = 0;
		foreach ( $matches as $match ) {
			$post_id = $importer->import_match( $match );
			if ( ! $post_id ) {
				continue;
			}
			++$count;
			update_post_meta( $post_id, '_sa_demo', 1 );
			if ( isset( $match['_final'] ) ) {
				update_post_meta( $post_id, Demo_Clock::FINAL, wp_json_encode( $match['_final'] ) );
			}
			if ( 'football' === $match['sport'] ) {
				update_post_meta( $post_id, '_sa_tv', 'beIN Sports' );
			}
		}

		// Featured match preview text written "by the editor".
		$featured_id = $importer->find( Post_Types::MATCH, 'demo-laliga-real-madrid-barcelona-' . gmdate( 'Ymd', $featured ) );
		if ( $featured_id && '' === get_post_field( 'post_content', $featured_id ) ) {
			self::set_demo_text( $featured_id, 'preview' );
		}

		self::seed_tables( $importer, $comps );
		self::flag_demo_entities();
		self::seed_news( $importer );
		Demo_Clock::build_plans( self::player_names() );
		Demo_Clock::tick();
		Repository::bump_version();

		Logger::info( 'seeder', sprintf( 'Demo data created: %d matches.', $count ) );
		return $count;
	}

	/**
	 * Standings and scorers for the main demo competitions.
	 *
	 * @param Importer $importer Importer.
	 * @param array    $comps    Competitions.
	 * @return void
	 */
	private static function seed_tables( Importer $importer, array $comps ) {
		$players = array_slice( self::player_names(), 8, 8 );
		foreach ( array( 'pl', 'laliga', 'spl', 'egy', 'botola', 'ligue1', 'seriea', 'bund' ) as $key ) {
			$teams = $comps[ $key ][4];
			$rows  = array();
			foreach ( $teams as $i => $name ) {
				// Points fall steadily from the leader to the last club.
				$played = 10;
				$target = (int) round( 26 - $i * 24 / max( 1, count( $teams ) - 1 ) );
				$win    = min( $played, intdiv( $target, 3 ) );
				$draw   = min( $played - $win, $target - 3 * $win );
				$lose   = $played - $win - $draw;
				$gf     = max( 3, 24 - $i );
				$ga     = 6 + $i;
				$rows[] = array(
					'group'         => '',
					'rank'          => $i + 1,
					'team'          => array(
						'external_id' => 'demo-team-' . sanitize_title( $name ),
						'name'        => $name,
						'logo'        => '',
					),
					'played'        => $played,
					'win'           => $win,
					'draw'          => $draw,
					'lose'          => $lose,
					'goals_for'     => $gf,
					'goals_against' => $ga,
					'goal_diff'     => $gf - $ga,
					'points'        => $win * 3 + $draw,
					'form'          => self::demo_form( $i, $win, $draw ),
					'description'   => self::demo_zone( $i, count( $teams ) ),
				);
				// Make sure every team in the table has a page: one past match per pair of clubs.
				if ( 1 === $i % 2 ) {
					continue;
				}
				$importer->import_match(
					array(
						'external_id' => 'demo-placeholder-' . $key . '-' . $i,
						'sport'       => 'football',
						'kickoff'     => time() - ( 20 + $i ) * DAY_IN_SECONDS,
						'status'      => 'finished',
						'status_raw'  => 'FT',
						'elapsed'     => null,
						'home'        => $rows[ $i ]['team'] + array( 'country' => $comps[ $key ][1] ),
						'away'        => array(
							'external_id' => 'demo-team-' . sanitize_title( $teams[ ( $i + 1 ) % count( $teams ) ] ),
							'name'        => $teams[ ( $i + 1 ) % count( $teams ) ],
							'logo'        => '',
							'country'     => $comps[ $key ][1],
						),
						'score'       => array(
							'home' => ( $i + 1 ) % 3,
							'away' => $i % 2,
						),
						'competition' => array(
							'external_id' => 'demo-comp-' . $key,
							'name'        => $comps[ $key ][0],
							'country'     => $comps[ $key ][1],
							'logo'        => '',
							'season'      => '2026',
							'round'       => 'Regular Season - ' . ( 9 - min( 8, $i ) ),
							'type'        => 'league',
						),
						'venue'       => '',
						'city'        => '',
						'referee'     => '',
						'events'      => array(),
						'lineups'     => array(),
						'statistics'  => array(),
					)
				);
			}
			$scorers = array();
			foreach ( $players as $i => $player ) {
				$scorers[] = array(
					'rank'    => $i + 1,
					'player'  => $player,
					'team'    => $teams[ $i % count( $teams ) ],
					'goals'   => 12 - $i,
					'assists' => 3 + ( $i % 4 ),
					'played'  => 10,
				);
			}
			$importer->save_tables( 'demo-comp-' . $key, '2026', $rows, $scorers );

			$comp_id = $importer->find( Post_Types::COMPETITION, 'demo-comp-' . $key );
			if ( $comp_id ) {
				update_post_meta( $comp_id, '_sa_priority', $comps[ $key ][3] );
				if ( '' === get_post_field( 'post_excerpt', $comp_id ) ) {
					self::set_demo_text( $comp_id, 'intro' );
				}
			}
		}
	}

	/**
	 * Flag every demo team / competition / match.
	 *
	 * @return void
	 */
	private static function flag_demo_entities() {
		$ids = get_posts(
			array(
				'post_type'      => array( Post_Types::MATCH, Post_Types::TEAM, Post_Types::COMPETITION ),
				'post_status'    => 'any',
				'posts_per_page' => -1,
				'fields'         => 'ids',
				'meta_key'       => '_sa_provider', // phpcs:ignore WordPress.DB.SlowDBQuery.slow_query_meta_key -- One-off seeding.
				'meta_value'     => self::PROVIDER, // phpcs:ignore WordPress.DB.SlowDBQuery.slow_query_meta_value -- One-off seeding.
			)
		);
		foreach ( $ids as $id ) {
			update_post_meta( $id, '_sa_demo', 1 );
		}
	}

	/**
	 * Demo text of a match preview or competition introduction, in the
	 * current language.
	 *
	 * @param string $key     preview|intro.
	 * @param int    $post_id Post ID.
	 * @return string Block markup.
	 */
	private static function demo_html( $key, $post_id ) {
		if ( 'preview' === $key ) {
			$paragraphs = array(
				__( 'معاينة تجريبية: يستضيف ريال مدريد غريمه التقليدي برشلونة في قمة الجولة العاشرة من الدوري الإسباني، في مواجهة تحمل أهمية كبيرة في صراع الصدارة.', 'sportsarena-core' ),
				__( 'يدخل الفريقان المباراة بمعنويات مرتفعة بعد نتائج إيجابية في الجولات الأخيرة، ويُتوقع أن يعتمد كل مدرب على تشكيلته الأساسية. هذا النص مثال على قسم «المعاينة/التحليل» الذي يكتبه المحرر من لوحة التحكم.', 'sportsarena-core' ),
			);
		} else {
			/* translators: %s: competition. */
			$paragraphs = array( sprintf( __( 'صفحة %s: تابع جدول الترتيب ومواعيد المباريات ونتائجها وقائمة الهدافين. (محتوى تجريبي يمكن تعديله من لوحة التحكم.)', 'sportsarena-core' ), get_the_title( $post_id ) ) );
		}
		$html = '';
		foreach ( $paragraphs as $paragraph ) {
			$html .= "<!-- wp:paragraph -->\n<p>" . esc_html( $paragraph ) . "</p>\n<!-- /wp:paragraph -->\n\n";
		}
		return trim( $html );
	}

	/**
	 * Store a generated demo text and remember it, so other languages can
	 * show it translated until the editor changes it.
	 *
	 * @param int    $post_id Post ID.
	 * @param string $key     preview|intro.
	 * @return void
	 */
	private static function set_demo_text( $post_id, $key ) {
		wp_update_post(
			array(
				'ID'           => $post_id,
				'post_content' => self::demo_html( $key, $post_id ),
			)
		);
		update_post_meta( $post_id, '_sa_demo_text', $key );
		update_post_meta( $post_id, '_sa_demo_hash', md5( (string) get_post_field( 'post_content', $post_id ) ) );
	}

	/**
	 * Demo text of a post in the current language, null when the post has
	 * none or the editor changed it.
	 *
	 * @param \WP_Post $post Post.
	 * @return string|null
	 */
	public static function demo_text( $post ) {
		$key = (string) get_post_meta( $post->ID, '_sa_demo_text', true );
		if ( '' === $key || md5( $post->post_content ) !== get_post_meta( $post->ID, '_sa_demo_hash', true ) ) {
			return null;
		}
		return self::demo_html( $key, $post->ID );
	}

	/**
	 * Demo news in every enabled language, linked as translations.
	 *
	 * @param Importer $importer Importer.
	 * @return void
	 */
	private static function seed_news( Importer $importer ) {
		$sections = News_Sections::create();
		$codes    = Languages::multilingual() ? Languages::enabled() : array( Languages::default_code() );
		foreach ( $codes as $code ) {
			Languages::run_in(
				$code,
				static function () use ( $importer, $sections, $code ) {
					self::seed_news_in( $importer, $sections, $code );
				}
			);
		}
	}

	/**
	 * Demo news posts in one language, linked to teams / competitions.
	 *
	 * @param Importer $importer Importer.
	 * @param array    $sections Section slug => category ID.
	 * @param string   $code     Language code.
	 * @return void
	 */
	private static function seed_news_in( Importer $importer, array $sections, $code ) {
		$news = array(
			array( __( 'ريال مدريد يستعد لقمة الكلاسيكو أمام برشلونة', 'sportsarena-core' ), array( 'Real Madrid', 'Barcelona' ), 'laliga', 'football-news' ),
			array( __( 'ليفربول يواصل انتصاراته ويعزز موقعه في صدارة الدوري الإنجليزي', 'sportsarena-core' ), array( 'Liverpool', 'Chelsea' ), 'pl', 'football-news' ),
			array( __( 'الهلال يكتسح الاتحاد بثلاثية نظيفة في دوري روشن', 'sportsarena-core' ), array( 'Al-Hilal Saudi FC', 'Al-Ittihad FC' ), 'spl', 'football-news' ),
			array( __( 'تعادل مثير بين الأهلي وبيراميدز في الدوري المصري', 'sportsarena-core' ), array( 'Al Ahly', 'Pyramids FC' ), 'egy', 'football-news' ),
			array( __( 'بايرن ميونخ وباريس سان جيرمان في مواجهة نارية بدوري الأبطال', 'sportsarena-core' ), array( 'Bayern Munich', 'Paris Saint Germain' ), 'ucl', 'football-news' ),
			array( __( 'ديربي الدار البيضاء: الوداد والرجاء في قمة البطولة المغربية', 'sportsarena-core' ), array( 'Wydad AC', 'Raja Casablanca' ), 'botola', 'football-news' ),
			array( __( 'ليكرز يتفوق على سلتيكس في قمة مثيرة بالدوري الأمريكي', 'sportsarena-core' ), array( 'Los Angeles Lakers', 'Boston Celtics' ), 'nba', 'basketball-news' ),
			array( __( 'ألكاراز وسينر في مواجهة جديدة بالبطولة الختامية', 'sportsarena-core' ), array( 'Carlos Alcaraz', 'Jannik Sinner' ), 'atp', 'tennis-news' ),
			array( __( 'الهلال يقترب من حسم صفقة جديدة في الميركاتو الشتوي', 'sportsarena-core' ), array( 'Al-Hilal Saudi FC', 'Al-Nassr' ), 'spl', 'transfers' ),
			array( __( 'تحليل: كيف يحسم خط الوسط مباريات الكلاسيكو؟', 'sportsarena-core' ), array( 'Real Madrid', 'Barcelona' ), 'laliga', 'analysis' ),
		);

		foreach ( $news as $i => $item ) {
			$existing = get_posts(
				array(
					'post_type'      => 'post',
					'title'          => $item[0],
					'posts_per_page' => 1,
					'fields'         => 'ids',
					'post_status'    => 'any',
				)
			);
			if ( $existing ) {
				continue;
			}
			$teams      = array_map( array( Names::class, 'localize' ), $item[1] );
			$content    = '';
			$paragraphs = array();
			foreach (
				array(
					/* translators: 1: first team, 2: second team. */
					sprintf( __( 'خبر تجريبي: تتجه الأنظار إلى مواجهة %1$s و%2$s، حيث يسعى كل فريق إلى تحقيق نتيجة إيجابية تعزز حظوظه هذا الموسم.', 'sportsarena-core' ), $teams[0], $teams[1] ),
					/* translators: %s: team. */
					sprintf( __( 'وأكد الجهاز الفني لفريق %s جاهزية اللاعبين بعد سلسلة من الحصص التدريبية المكثفة، مع عودة بعض العناصر الأساسية من الإصابة.', 'sportsarena-core' ), $teams[0] ),
					/* translators: %s: team. */
					sprintf( __( 'في المقابل، يدخل %s اللقاء بطموح كبير، معتمداً على الانضباط الدفاعي والهجمات المرتدة السريعة.', 'sportsarena-core' ), $teams[1] ),
					__( 'ويرى المحللون أن خط الوسط سيكون مفتاح المباراة، وأن الفريق الأكثر استحواذاً على الكرة سيملك الأفضلية في الشوط الثاني.', 'sportsarena-core' ),
					__( 'هذا المحتوى تجريبي لعرض شكل صفحة الخبر، ويمكن حذفه من لوحة التحكم > SportsArena > الأدوات.', 'sportsarena-core' ),
				) as $paragraph
			) {
				$paragraphs[] = $paragraph;
			}
			if ( 'analysis' === $item[3] ) {
				// A longer article (shows the second in-article ad slot).
				$paragraphs[] = __( 'تكتيكياً، يميل الفريقان إلى الضغط العالي في الدقائق الأولى، ما يجعل الكرات الثانية والتحولات السريعة عاملاً حاسماً.', 'sportsarena-core' );
				$paragraphs[] = __( 'وتشير الأرقام إلى أن الفريق الذي يسجل أولاً في هذه المواجهة فاز في أغلب المباريات الأخيرة بينهما.', 'sportsarena-core' );
				$paragraphs[] = __( 'أما بدنياً، فقد يكون عمق دكة البدلاء هو الفارق في آخر عشرين دقيقة.', 'sportsarena-core' );
				$paragraphs[] = __( 'في المحصلة، تبقى التفاصيل الصغيرة وتركيز اللاعبين في الكرات الثابتة مفتاح الحسم.', 'sportsarena-core' );
			}
			foreach ( $paragraphs as $paragraph ) {
				$content .= "<!-- wp:paragraph -->\n<p>" . esc_html( $paragraph ) . "</p>\n<!-- /wp:paragraph -->\n\n";
			}
			$post_id = wp_insert_post(
				array(
					'post_type'     => 'post',
					'post_status'   => 'publish',
					'post_title'    => $item[0],
					'post_content'  => $content,
					/* translators: 1: first team, 2: second team. */
					'post_excerpt'  => sprintf( __( 'آخر أخبار %1$s و%2$s قبل المواجهة المرتقبة.', 'sportsarena-core' ), $teams[0], $teams[1] ),
					'post_category' => ! empty( $sections[ $item[3] ] ) ? array( $sections[ $item[3] ] ) : array(),
					'post_date'     => wp_date( 'Y-m-d H:i:s', time() - ( $i * 3 + 1 ) * HOUR_IN_SECONDS ),
				)
			);
			if ( ! $post_id || is_wp_error( $post_id ) ) {
				continue;
			}
			update_post_meta( $post_id, '_sa_demo', 1 );
			update_post_meta( $post_id, Languages::META, $code );
			update_post_meta( $post_id, Languages::GROUP, $i + 1 );
			// Category => sport sync ran on save (News_Sections::sync_terms).
			foreach ( $item[1] as $team_name ) {
				$team_id = $importer->find( Post_Types::TEAM, 'demo-team-' . sanitize_title( $team_name ) );
				if ( $team_id ) {
					add_post_meta( $post_id, '_sa_team_id', $team_id );
				}
			}
			$comp_id = $importer->find( Post_Types::COMPETITION, 'demo-comp-' . $item[2] );
			if ( $comp_id ) {
				add_post_meta( $post_id, '_sa_competition_id', $comp_id );
			}
		}
	}

	/**
	 * Whether demo content exists.
	 *
	 * @return bool
	 */
	public static function has_demo() {
		return (bool) get_posts(
			array(
				'post_type'      => array( 'post', Post_Types::MATCH, Post_Types::TEAM, Post_Types::COMPETITION ),
				'post_status'    => 'any',
				'posts_per_page' => 1,
				'fields'         => 'ids',
				'no_found_rows'  => true,
				'meta_key'       => '_sa_demo', // phpcs:ignore WordPress.DB.SlowDBQuery.slow_query_meta_key -- Single lookup.
				'meta_value'     => '1', // phpcs:ignore WordPress.DB.SlowDBQuery.slow_query_meta_value -- Single lookup.
			)
		);
	}

	/**
	 * Remove all demo content.
	 *
	 * @return int Deleted posts.
	 */
	public static function unseed() {
		$ids = get_posts(
			array(
				'post_type'        => array( 'post', Post_Types::MATCH, Post_Types::TEAM, Post_Types::COMPETITION ),
				'post_status'      => 'any',
				'posts_per_page'   => -1,
				'fields'           => 'ids',
				'sa_all_languages' => true,
				'meta_key'         => '_sa_demo', // phpcs:ignore WordPress.DB.SlowDBQuery.slow_query_meta_key -- One-off cleanup.
				'meta_value'       => '1', // phpcs:ignore WordPress.DB.SlowDBQuery.slow_query_meta_value -- One-off cleanup.
			)
		);
		foreach ( $ids as $id ) {
			wp_delete_post( $id, true );
		}
		delete_option( Demo_Clock::DAY );
		delete_option( Demo_Clock::VERSION_OPTION );
		Repository::bump_version();
		Logger::info( 'seeder', sprintf( 'Demo data removed: %d posts.', count( $ids ) ) );
		return count( $ids );
	}
}
