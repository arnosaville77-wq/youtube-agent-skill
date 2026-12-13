<?php
/**
 * Favourites page (/favorites/): the visitor's starred matches, the next and
 * last match of each starred team and the coming matches of each starred
 * competition. Built from the browser's favourites (no account), never cached
 * and never indexed.
 *
 * @package SportsArena\Theme
 */

defined( 'ABSPATH' ) || exit;

get_header();

$sportsarena_favs = sportsarena_theme_cookie_favs();
$sportsarena_any  = $sportsarena_favs['match'] || $sportsarena_favs['team'] || $sportsarena_favs['competition'];
?>
<div class="sa-container sa-layout">
	<div class="sa-content" data-sa-favpage>
		<header class="sa-page-head sa-sporthead">
			<span class="sa-sporthead__icon sa-sporthead__icon--star" aria-hidden="true"><?php echo sportsarena_theme_icon( 'star', 26 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Static SVG. ?></span>
			<div>
				<h1 class="sa-page-title"><?php esc_html_e( 'مفضلتي', 'sportsarena-theme' ); ?></h1>
				<p class="sa-page-desc"><?php esc_html_e( 'مبارياتك وفرقك وبطولاتك في مكان واحد. بدون تسجيل: المفضلة محفوظة في متصفحك فقط.', 'sportsarena-theme' ); ?></p>
			</div>
		</header>

		<?php if ( ! $sportsarena_any ) : ?>
			<div class="sa-favempty">
				<span class="sa-favempty__icon" aria-hidden="true"><?php echo sportsarena_theme_icon( 'star', 40 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Static SVG. ?></span>
				<p><?php esc_html_e( 'لم تضف شيئاً إلى المفضلة بعد. اضغط النجمة بجانب أي مباراة أو بطولة، أو في صفحة أي فريق، لتجده هنا.', 'sportsarena-theme' ); ?></p>
				<a class="sa-button" href="<?php echo esc_url( sportsarena_day_url( 'today' ) ); ?>"><?php esc_html_e( 'مباريات اليوم', 'sportsarena-theme' ); ?></a>
			</div>
		<?php endif; ?>

		<?php
		if ( $sportsarena_favs['match'] ) :
			$sportsarena_ids = array_values(
				array_filter(
					$sportsarena_favs['match'],
					static function ( $id ) {
						return 'match' === get_post_type( $id ) && 'publish' === get_post_status( $id );
					}
				)
			);
			usort(
				$sportsarena_ids,
				static function ( $a, $b ) {
					$ma   = sportsarena_match( $a );
					$mb   = sportsarena_match( $b );
					$rank = static function ( $m ) {
						return sportsarena_is_live( $m ) ? 0 : ( 'finished' === $m['status'] ? 2 : 1 );
					};
					if ( $rank( $ma ) !== $rank( $mb ) ) {
						return $rank( $ma ) <=> $rank( $mb );
					}
					return 2 === $rank( $ma ) ? $mb['kickoff'] <=> $ma['kickoff'] : $ma['kickoff'] <=> $mb['kickoff'];
				}
			);
			if ( $sportsarena_ids ) :
				?>
				<section class="sa-section">
					<h2 class="sa-section__title"><?php esc_html_e( 'مبارياتي', 'sportsarena-theme' ); ?></h2>
					<?php sportsarena_theme_match_rows( $sportsarena_ids ); ?>
				</section>
				<?php
			endif;
		endif;
		?>

		<?php if ( $sportsarena_favs['team'] ) : ?>
			<section class="sa-section">
				<h2 class="sa-section__title"><?php esc_html_e( 'فرقي', 'sportsarena-theme' ); ?></h2>
				<div class="sa-favteams">
					<?php foreach ( $sportsarena_favs['team'] as $sportsarena_team ) : ?>
						<?php
						if ( 'team' !== get_post_type( $sportsarena_team ) ) {
							continue;
						}
						$sportsarena_next = \SportsArena\Core\Repository::team_matches( $sportsarena_team, 'upcoming', 1 );
						$sportsarena_last = \SportsArena\Core\Repository::team_matches( $sportsarena_team, 'past', 1 );
						?>
						<article class="sa-favteam">
							<h3 class="sa-favteam__head">
								<a href="<?php echo esc_url( get_permalink( $sportsarena_team ) ); ?>"><?php echo sportsarena_team_logo( $sportsarena_team, 28 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped in helper. ?><span><?php echo esc_html( get_the_title( $sportsarena_team ) ); ?></span></a>
								<?php echo sportsarena_theme_fav_button( 'team', $sportsarena_team, get_the_title( $sportsarena_team ), get_permalink( $sportsarena_team ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped in helper. ?>
							</h3>
							<?php sportsarena_theme_match_rows( array_merge( $sportsarena_next, $sportsarena_last ), __( 'لا توجد مباريات مسجلة.', 'sportsarena-theme' ) ); ?>
						</article>
					<?php endforeach; ?>
				</div>
			</section>
		<?php endif; ?>

		<?php if ( $sportsarena_favs['competition'] ) : ?>
			<section class="sa-section">
				<h2 class="sa-section__title"><?php esc_html_e( 'بطولاتي', 'sportsarena-theme' ); ?></h2>
				<?php foreach ( $sportsarena_favs['competition'] as $sportsarena_comp ) : ?>
					<?php
					if ( 'competition' !== get_post_type( $sportsarena_comp ) ) {
						continue;
					}
					?>
					<div class="sa-group">
						<div class="sa-group__head">
							<?php echo sportsarena_theme_fav_button( 'competition', $sportsarena_comp, get_the_title( $sportsarena_comp ), get_permalink( $sportsarena_comp ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped in helper. ?>
							<h3 class="sa-group__title"><a href="<?php echo esc_url( get_permalink( $sportsarena_comp ) ); ?>"><?php echo sportsarena_competition_logo( $sportsarena_comp, 20 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped in helper. ?><span class="sa-group__name"><?php echo esc_html( get_the_title( $sportsarena_comp ) ); ?></span></a></h3>
							<a class="sa-group__table" href="<?php echo esc_url( sportsarena_competition_tab_url( $sportsarena_comp, 'standings' ) ); ?>"><?php esc_html_e( 'الترتيب', 'sportsarena-theme' ); ?></a>
						</div>
						<?php sportsarena_theme_match_rows( \SportsArena\Core\Repository::competition_matches( $sportsarena_comp, 'upcoming', 3 ), __( 'لا توجد مباريات قادمة.', 'sportsarena-theme' ), false ); ?>
					</div>
				<?php endforeach; ?>
			</section>
		<?php endif; ?>
	</div>
	<?php get_sidebar(); ?>
</div>
<?php
get_footer();
