<?php
/**
 * Standings table. Args: competition (int), limit (int, 0 = all),
 * highlight (team ID or list of IDs, their rows are marked), around (int:
 * only this many rows above and below the first highlighted team).
 *
 * @package SportsArena\Theme
 */

defined( 'ABSPATH' ) || exit;

$sportsarena_rows  = \SportsArena\Core\Repository::standings( (int) ( $args['competition'] ?? 0 ) );
$sportsarena_limit = (int) ( $args['limit'] ?? 0 );
$sportsarena_marks = array_filter( array_map( 'intval', (array) ( $args['highlight'] ?? array() ) ) );
$sportsarena_mark  = $sportsarena_marks ? (int) reset( $sportsarena_marks ) : 0;
$sportsarena_round = (int) ( $args['around'] ?? 0 );
if ( ! $sportsarena_rows ) {
	echo '<p class="sa-empty">' . esc_html__( 'جدول الترتيب غير متوفر حالياً.', 'sportsarena-theme' ) . '</p>';
	return;
}
$sportsarena_groups = array();
$sportsarena_zones  = array();
$sportsarena_form   = false;
foreach ( $sportsarena_rows as $sportsarena_row ) {
	$sportsarena_groups[ (string) ( $sportsarena_row['group'] ?? '' ) ][] = $sportsarena_row;
	$sportsarena_form = $sportsarena_form || '' !== (string) ( $sportsarena_row['form'] ?? '' );
}
foreach ( $sportsarena_groups as $sportsarena_group => $sportsarena_list ) :
	if ( $sportsarena_mark && $sportsarena_round ) {
		$sportsarena_at = 0;
		foreach ( $sportsarena_list as $sportsarena_i => $sportsarena_row ) {
			if ( (int) ( $sportsarena_row['team']['post_id'] ?? 0 ) === $sportsarena_mark ) {
				$sportsarena_at = $sportsarena_i;
			}
		}
		$sportsarena_from = max( 0, min( $sportsarena_at - $sportsarena_round, count( $sportsarena_list ) - ( 2 * $sportsarena_round + 1 ) ) );
		$sportsarena_list = array_slice( $sportsarena_list, $sportsarena_from, 2 * $sportsarena_round + 1 );
	} elseif ( $sportsarena_limit ) {
		$sportsarena_list = array_slice( $sportsarena_list, 0, $sportsarena_limit );
	}
	?>
	<div class="sa-table-wrap">
		<table class="sa-table sa-standings">
			<?php if ( '' !== $sportsarena_group && count( $sportsarena_groups ) > 1 ) : ?>
				<caption><?php echo esc_html( $sportsarena_group ); ?></caption>
			<?php endif; ?>
			<thead>
				<tr>
					<th scope="col">#</th>
					<th scope="col" class="sa-table__team"><?php esc_html_e( 'الفريق', 'sportsarena-theme' ); ?></th>
					<th scope="col"><abbr title="<?php esc_attr_e( 'لعب', 'sportsarena-theme' ); ?>"><?php esc_html_e( 'ل', 'sportsarena-theme' ); ?></abbr></th>
					<th scope="col" class="sa-hide-xs"><abbr title="<?php esc_attr_e( 'فاز', 'sportsarena-theme' ); ?>"><?php esc_html_e( 'ف', 'sportsarena-theme' ); ?></abbr></th>
					<th scope="col" class="sa-hide-xs"><abbr title="<?php esc_attr_e( 'تعادل', 'sportsarena-theme' ); ?>"><?php esc_html_e( 'ت', 'sportsarena-theme' ); ?></abbr></th>
					<th scope="col" class="sa-hide-xs"><abbr title="<?php esc_attr_e( 'خسر', 'sportsarena-theme' ); ?>"><?php esc_html_e( 'خ', 'sportsarena-theme' ); ?></abbr></th>
					<th scope="col" class="sa-hide-sm"><abbr title="<?php esc_attr_e( 'له / عليه', 'sportsarena-theme' ); ?>">+/-</abbr></th>
					<th scope="col"><abbr title="<?php esc_attr_e( 'فارق الأهداف', 'sportsarena-theme' ); ?>"><?php esc_html_e( 'فارق', 'sportsarena-theme' ); ?></abbr></th>
					<th scope="col"><?php esc_html_e( 'النقاط', 'sportsarena-theme' ); ?></th>
					<?php if ( $sportsarena_form ) : ?>
						<th scope="col" class="sa-standings__form"><?php esc_html_e( 'آخر 5', 'sportsarena-theme' ); ?></th>
					<?php endif; ?>
				</tr>
			</thead>
			<tbody>
			<?php foreach ( $sportsarena_list as $sportsarena_row ) : ?>
				<?php
				$sportsarena_team = (int) ( $sportsarena_row['team']['post_id'] ?? 0 );
				$sportsarena_zone = sportsarena_theme_zone( (string) ( $sportsarena_row['description'] ?? '' ) );
				$sportsarena_cur  = $sportsarena_team && in_array( $sportsarena_team, $sportsarena_marks, true );
				if ( $sportsarena_zone ) {
					$sportsarena_zones[ $sportsarena_zone ] = true;
				}
				$sportsarena_class = trim( ( $sportsarena_cur ? 'is-current' : '' ) . ( $sportsarena_zone ? ' sa-zone--' . $sportsarena_zone : '' ) );
				?>
				<tr<?php echo $sportsarena_class ? ' class="' . esc_attr( $sportsarena_class ) . '"' : ''; ?><?php echo $sportsarena_cur ? ' aria-current="true"' : ''; ?>>
					<td class="sa-standings__rank"><?php echo esc_html( (string) $sportsarena_row['rank'] ); ?></td>
					<td class="sa-table__team">
						<?php if ( $sportsarena_team ) : ?>
							<a href="<?php echo esc_url( get_permalink( $sportsarena_team ) ); ?>"><?php echo sportsarena_team_logo( $sportsarena_team, 20 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped in helper. ?> <?php echo esc_html( get_the_title( $sportsarena_team ) ); ?></a>
						<?php else : ?>
							<?php echo esc_html( $sportsarena_row['team']['name'] ?? '' ); ?>
						<?php endif; ?>
					</td>
					<td><?php echo esc_html( (string) $sportsarena_row['played'] ); ?></td>
					<td class="sa-hide-xs"><?php echo esc_html( (string) $sportsarena_row['win'] ); ?></td>
					<td class="sa-hide-xs"><?php echo esc_html( (string) $sportsarena_row['draw'] ); ?></td>
					<td class="sa-hide-xs"><?php echo esc_html( (string) $sportsarena_row['lose'] ); ?></td>
					<td class="sa-hide-sm" dir="ltr"><?php echo esc_html( $sportsarena_row['goals_for'] . ':' . $sportsarena_row['goals_against'] ); ?></td>
					<td dir="ltr"><?php echo esc_html( (string) $sportsarena_row['goal_diff'] ); ?></td>
					<td><strong><?php echo esc_html( (string) $sportsarena_row['points'] ); ?></strong></td>
					<?php if ( $sportsarena_form ) : ?>
						<td class="sa-standings__form"><?php echo sportsarena_theme_form_html( (string) ( $sportsarena_row['form'] ?? '' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped in helper. ?></td>
					<?php endif; ?>
				</tr>
			<?php endforeach; ?>
			</tbody>
		</table>
	</div>
	<?php
endforeach;
if ( $sportsarena_zones ) :
	?>
	<ul class="sa-zones" role="list">
		<?php foreach ( array_intersect_key( sportsarena_theme_zone_labels(), $sportsarena_zones ) as $sportsarena_zone => $sportsarena_label ) : ?>
			<li><span class="sa-zones__dot sa-zone--<?php echo esc_attr( $sportsarena_zone ); ?>" aria-hidden="true"></span><?php echo esc_html( $sportsarena_label ); ?></li>
		<?php endforeach; ?>
	</ul>
	<?php
endif;
