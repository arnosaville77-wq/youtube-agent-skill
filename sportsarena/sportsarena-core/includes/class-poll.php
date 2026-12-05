<?php
/**
 * "Who will win?" fan poll on match pages.
 *
 * Votes are counted per match (home / draw / away) and close at kick-off.
 * One vote per visitor and match: the browser remembers it, and a short-lived
 * transient keyed on a salted hash of the IP address blocks repeats (the
 * address itself is never stored).
 *
 * @package SportsArena\Core
 */

namespace SportsArena\Core;

defined( 'ABSPATH' ) || exit;

/**
 * Poll.
 */
final class Poll {

	/**
	 * Post meta: JSON vote counts.
	 */
	const META = '_sa_votes';

	/**
	 * Allowed answers.
	 */
	const CHOICES = array( 'home', 'draw', 'away' );

	/**
	 * Hook into WordPress.
	 *
	 * @return void
	 */
	public function register_hooks() {
		add_action( 'rest_api_init', array( $this, 'routes' ) );
	}

	/**
	 * Register GET (results) and POST (vote) on /sportsarena/v1/vote.
	 *
	 * @return void
	 */
	public function routes() {
		$match = array(
			'type'              => 'integer',
			'required'          => true,
			'sanitize_callback' => 'absint',
		);
		register_rest_route(
			Rest::NAMESPACE,
			'/vote',
			array(
				array(
					'methods'             => \WP_REST_Server::READABLE,
					'callback'            => array( $this, 'results' ),
					'permission_callback' => '__return_true',
					'args'                => array( 'match' => $match ),
				),
				array(
					'methods'             => \WP_REST_Server::CREATABLE,
					'callback'            => array( $this, 'vote' ),
					'permission_callback' => '__return_true',
					'args'                => array(
						'match'  => $match,
						'choice' => array(
							'type'     => 'string',
							'required' => true,
							'enum'     => self::CHOICES,
						),
					),
				),
			)
		);
	}

	/**
	 * Vote counts of a match.
	 *
	 * @param int $match_id Match ID.
	 * @return array{home:int,draw:int,away:int}
	 */
	public static function counts( $match_id ) {
		$stored = json_decode( (string) get_post_meta( $match_id, self::META, true ), true );
		$counts = array();
		foreach ( self::CHOICES as $choice ) {
			$counts[ $choice ] = max( 0, (int) ( $stored[ $choice ] ?? 0 ) );
		}
		return $counts;
	}

	/**
	 * Whether voting is still open (before kick-off).
	 *
	 * @param int $match_id Match ID.
	 * @return bool
	 */
	public static function is_open( $match_id ) {
		return 'scheduled' === (string) get_post_meta( $match_id, '_sa_status', true )
			&& (int) get_post_meta( $match_id, '_sa_kickoff', true ) > time();
	}

	/**
	 * Valid public match.
	 *
	 * @param int $match_id Match ID.
	 * @return bool
	 */
	private static function valid( $match_id ) {
		return $match_id && Post_Types::MATCH === get_post_type( $match_id ) && 'publish' === get_post_status( $match_id );
	}

	/**
	 * Response body.
	 *
	 * @param int  $match_id Match ID.
	 * @param bool $counted  Whether this request's vote was counted.
	 * @return \WP_REST_Response
	 */
	private static function response( $match_id, $counted = false ) {
		$counts   = self::counts( $match_id );
		$response = new \WP_REST_Response(
			array(
				'counts'  => $counts,
				'total'   => array_sum( $counts ),
				'open'    => self::is_open( $match_id ),
				'counted' => $counted,
			)
		);
		$response->header( 'Cache-Control', 'no-store' );
		return $response;
	}

	/**
	 * GET results.
	 *
	 * @param \WP_REST_Request $request Request.
	 * @return \WP_REST_Response|\WP_Error
	 */
	public function results( $request ) {
		$match_id = (int) $request['match'];
		if ( ! self::valid( $match_id ) ) {
			return new \WP_Error( 'sa_no_match', 'Unknown match.', array( 'status' => 404 ) );
		}
		return self::response( $match_id );
	}

	/**
	 * POST a vote.
	 *
	 * @param \WP_REST_Request $request Request.
	 * @return \WP_REST_Response|\WP_Error
	 */
	public function vote( $request ) {
		$match_id = (int) $request['match'];
		$choice   = (string) $request['choice'];
		if ( ! self::valid( $match_id ) || ! in_array( $choice, self::CHOICES, true ) ) {
			return new \WP_Error( 'sa_no_match', 'Unknown match.', array( 'status' => 404 ) );
		}
		if ( ! self::is_open( $match_id ) ) {
			return self::response( $match_id );
		}
		$ip  = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '';
		$key = 'sa_vote_' . md5( wp_salt( 'nonce' ) . '|' . $ip . '|' . $match_id );
		if ( get_transient( $key ) ) {
			return self::response( $match_id );
		}
		set_transient( $key, 1, DAY_IN_SECONDS );
		$counts            = self::counts( $match_id );
		$counts[ $choice ] = $counts[ $choice ] + 1;
		update_post_meta( $match_id, self::META, wp_json_encode( $counts ) );
		return self::response( $match_id, true );
	}
}
