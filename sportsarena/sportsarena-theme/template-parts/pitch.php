<?php
/**
 * Both starting line-ups drawn on a vertical pitch by formation (away team
 * in the top half, home team in the bottom half). Players are text chips
 * (shirt number + short name), no photos.
 * Args: lineups (array of {team, formation, start}), home (int), away (int).
 * Prints nothing when a formation does not match its eleven.
 *
 * @package SportsArena\Theme
 */

defined( 'ABSPATH' ) || exit;

$sportsarena_sides = array();
foreach ( (array) ( $args['lineups'] ?? array() ) as $sportsarena_lineup ) {
	$sportsarena_side  = 'away' === ( $sportsarena_lineup['team'] ?? '' ) ? 'away' : 'home';
	$sportsarena_shape = array_values( array_filter( array_map( 'intval', explode( '-', (string) ( $sportsarena_lineup['formation'] ?? '' ) ) ) ) );
	$sportsarena_start = array_values( (array) ( $sportsarena_lineup['start'] ?? array() ) );
	if ( ! $sportsarena_shape || 1 + array_sum( $sportsarena_shape ) !== count( $sportsarena_start ) ) {
		return;
	}
	$sportsarena_rows = array();
	$sportsarena_at   = 0;
	foreach ( array_merge( array( 1 ), $sportsarena_shape ) as $sportsarena_size ) {
		$sportsarena_row = array();
		foreach ( array_slice( $sportsarena_start, $sportsarena_at, $sportsarena_size ) as $sportsarena_player ) {
			$sportsarena_name = trim( sportsarena_text( (string) $sportsarena_player ) );
			$sportsarena_num  = '';
			if ( preg_match( '/^(\d{1,2})\s+(.+)$/u', $sportsarena_name, $sportsarena_match ) ) {
				$sportsarena_num  = $sportsarena_match[1];
				$sportsarena_name = $sportsarena_match[2];
			}
			$sportsarena_words = preg_split( '/\s+/u', $sportsarena_name );
			$sportsarena_row[] = array(
				'num'   => $sportsarena_num,
				'short' => (string) end( $sportsarena_words ),
				'full'  => $sportsarena_name,
			);
		}
		$sportsarena_rows[] = $sportsarena_row;
		$sportsarena_at    += $sportsarena_size;
	}
	$sportsarena_sides[ $sportsarena_side ] = array(
		'rows'      => $sportsarena_rows,
		'formation' => implode( '-', $sportsarena_shape ),
		'team'      => (int) ( $args[ $sportsarena_side ] ?? 0 ),
	);
}
if ( count( $sportsarena_sides ) < 2 ) {
	return;
}
?>
<div class="sa-pitch" role="img" aria-label="<?php esc_attr_e( 'التشكيلة على أرض الملعب', 'sportsarena-theme' ); ?>">
	<?php
	foreach ( array( 'away', 'home' ) as $sportsarena_side ) :
		$sportsarena_data = $sportsarena_sides[ $sportsarena_side ];
		// The away goalkeeper sits at the top edge, the home goalkeeper at the bottom.
		$sportsarena_rows = 'home' === $sportsarena_side ? array_reverse( $sportsarena_data['rows'] ) : $sportsarena_data['rows'];
		?>
		<div class="sa-pitch__half sa-pitch__half--<?php echo esc_attr( $sportsarena_side ); ?>">
			<span class="sa-pitch__label">
				<?php echo esc_html( $sportsarena_data['team'] ? get_the_title( $sportsarena_data['team'] ) : '' ); ?>
				<bdi dir="ltr"><?php echo esc_html( $sportsarena_data['formation'] ); ?></bdi>
			</span>
			<?php foreach ( $sportsarena_rows as $sportsarena_row ) : ?>
				<div class="sa-pitch__row">
					<?php foreach ( $sportsarena_row as $sportsarena_player ) : ?>
						<span class="sa-pitch__player" title="<?php echo esc_attr( $sportsarena_player['full'] ); ?>">
							<span class="sa-pitch__num"><?php echo esc_html( $sportsarena_player['num'] ); ?></span>
							<span class="sa-pitch__name"><?php echo esc_html( $sportsarena_player['short'] ); ?></span>
						</span>
					<?php endforeach; ?>
				</div>
			<?php endforeach; ?>
		</div>
	<?php endforeach; ?>
</div>
