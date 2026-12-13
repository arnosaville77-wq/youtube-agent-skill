<?php
/**
 * Live matches page (/live/): every match in play, grouped by competition,
 * updated in place by the live updater (scores, minute, scorers). When
 * nothing is live, the rest of today's matches are listed.
 *
 * @package SportsArena\Theme
 */

defined( 'ABSPATH' ) || exit;

get_header();

$sportsarena_live   = \SportsArena\Core\Repository::live_matches( 100 );
$sportsarena_groups = array();
foreach ( $sportsarena_live as $sportsarena_match_id ) {
	$sportsarena_comp = (int) get_post_meta( $sportsarena_match_id, '_sa_competition', true );
	if ( ! isset( $sportsarena_groups[ $sportsarena_comp ] ) ) {
		$sportsarena_groups[ $sportsarena_comp ] = array(
			'competition' => $sportsarena_comp,
			'matches'     => array(),
		);
	}
	$sportsarena_groups[ $sportsarena_comp ]['matches'][] = $sportsarena_match_id;
}
uasort(
	$sportsarena_groups,
	static function ( $a, $b ) {
		$pa = $a['competition'] ? \SportsArena\Core\Repository::competition_priority( $a['competition'] ) : PHP_INT_MAX;
		$pb = $b['competition'] ? \SportsArena\Core\Repository::competition_priority( $b['competition'] ) : PHP_INT_MAX;
		return $pa <=> $pb;
	}
);
?>
<div class="sa-container sa-layout">
	<div class="sa-content">
		<?php if ( $sportsarena_groups ) : ?>
			<?php
			get_template_part(
				'template-parts/match-center',
				null,
				array(
					'groups' => array_values( $sportsarena_groups ),
					'title'  => __( 'المباريات المباشرة الآن', 'sportsarena-theme' ),
					'tabs'   => false,
				)
			);
			?>
			<p class="sa-page-desc sa-mc__desc"><?php esc_html_e( 'النتائج والدقائق وأصحاب الأهداف تتحدّث تلقائياً بدون إعادة تحميل الصفحة. أعد فتح الصفحة لرؤية المباريات التي بدأت للتو.', 'sportsarena-theme' ); ?></p>
		<?php else : ?>
			<header class="sa-page-head">
				<h1 class="sa-page-title"><?php esc_html_e( 'المباريات المباشرة الآن', 'sportsarena-theme' ); ?></h1>
			</header>
			<p class="sa-empty"><?php esc_html_e( 'لا توجد مباريات جارية في هذه اللحظة.', 'sportsarena-theme' ); ?></p>
			<?php
			$sportsarena_today = \SportsArena\Core\Rewrites::resolve_day( 'today' );
			$sportsarena_rest  = $sportsarena_today ? \SportsArena\Core\Repository::matches_by_competition( $sportsarena_today ) : array();
			if ( $sportsarena_rest ) {
				get_template_part(
					'template-parts/match-center',
					null,
					array(
						'groups' => $sportsarena_rest,
						'date'   => $sportsarena_today,
						'title'  => __( 'مباريات اليوم', 'sportsarena-theme' ),
						'tag'    => 'h2',
					)
				);
			}
			?>
		<?php endif; ?>
	</div>
	<?php get_sidebar(); ?>
</div>
<?php
get_footer();
