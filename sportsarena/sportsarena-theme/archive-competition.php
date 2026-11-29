<?php
/**
 * Competitions directory (/competitions/): every competition grouped by
 * country (international ones first), with its logo, the current leader and
 * quick links to its matches and standings. Sport chips filter the list.
 *
 * @package SportsArena\Theme
 */

defined( 'ABSPATH' ) || exit;

get_header();

$sportsarena_ids    = sportsarena_theme_core() ? \SportsArena\Core\Repository::competitions( 200 ) : array();
$sportsarena_groups = array();
$sportsarena_sports = array();
foreach ( $sportsarena_ids as $sportsarena_comp ) {
	$sportsarena_country = sportsarena_theme_country_label( $sportsarena_comp );
	$sportsarena_key     = '' !== $sportsarena_country ? $sportsarena_country : '';
	if ( ! isset( $sportsarena_groups[ $sportsarena_key ] ) ) {
		$sportsarena_groups[ $sportsarena_key ] = array(
			'flag'  => '' !== $sportsarena_country ? sportsarena_flag( sportsarena_country_of( $sportsarena_comp ), 22 ) : '',
			'comps' => array(),
		);
	}
	$sportsarena_terms = get_the_terms( $sportsarena_comp, 'sport' );
	$sportsarena_sport = $sportsarena_terms && ! is_wp_error( $sportsarena_terms ) ? $sportsarena_terms[0] : null;
	if ( $sportsarena_sport ) {
		$sportsarena_sports[ $sportsarena_sport->slug ] = $sportsarena_sport->name;
	}
	$sportsarena_groups[ $sportsarena_key ]['comps'][] = array(
		'id'    => $sportsarena_comp,
		'sport' => $sportsarena_sport ? $sportsarena_sport->slug : '',
	);
}
// International competitions first, then countries in the order of their top competition.
if ( isset( $sportsarena_groups[''] ) ) {
	$sportsarena_groups = array( '' => $sportsarena_groups[''] ) + $sportsarena_groups;
}
?>
<div class="sa-container sa-layout">
	<div class="sa-content">
		<header class="sa-page-head">
			<h1 class="sa-page-title"><?php esc_html_e( 'البطولات', 'sportsarena-theme' ); ?></h1>
			<p class="sa-page-desc"><?php esc_html_e( 'كل البطولات والدوريات: المباريات والنتائج وجداول الترتيب والهدافون.', 'sportsarena-theme' ); ?></p>
		</header>

		<?php if ( ! $sportsarena_groups ) : ?>
			<p class="sa-empty"><?php esc_html_e( 'لا توجد بطولات بعد.', 'sportsarena-theme' ); ?></p>
		<?php else : ?>
			<section class="sa-dir" data-sa-mc>
				<?php if ( count( $sportsarena_sports ) > 1 ) : ?>
					<div class="sa-mc__sports sa-dir__sports" role="tablist" aria-label="<?php esc_attr_e( 'تصفية حسب الرياضة', 'sportsarena-theme' ); ?>">
						<button type="button" role="tab" class="sa-chip" aria-selected="true" data-sa-filter=""><?php esc_html_e( 'كل الرياضات', 'sportsarena-theme' ); ?></button>
						<?php foreach ( $sportsarena_sports as $sportsarena_slug => $sportsarena_name ) : ?>
							<button type="button" role="tab" class="sa-chip" aria-selected="false" data-sa-filter="<?php echo esc_attr( $sportsarena_slug ); ?>"><?php echo sportsarena_theme_sport_icon( $sportsarena_slug, 16 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Static SVG. ?><?php echo esc_html( $sportsarena_name ); ?></button>
						<?php endforeach; ?>
					</div>
				<?php endif; ?>

				<div class="sa-dir__grid">
					<?php foreach ( $sportsarena_groups as $sportsarena_country => $sportsarena_group ) : ?>
						<section class="sa-dir__country">
							<h2 class="sa-dir__title">
								<?php
								if ( $sportsarena_group['flag'] ) {
									echo $sportsarena_group['flag']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped in helper.
								} else {
									echo sportsarena_theme_icon( 'trophy', 18 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Static SVG.
								}
								?>
								<span><?php echo esc_html( '' !== $sportsarena_country ? $sportsarena_country : __( 'بطولات دولية', 'sportsarena-theme' ) ); ?></span>
							</h2>
							<ul class="sa-dir__list" role="list">
								<?php
								foreach ( $sportsarena_group['comps'] as $sportsarena_item ) :
									$sportsarena_comp   = $sportsarena_item['id'];
									$sportsarena_table  = \SportsArena\Core\Repository::standings( $sportsarena_comp );
									$sportsarena_leader = $sportsarena_table ? $sportsarena_table[0] : null;
									?>
									<li class="sa-dir__item" data-sa-sport="<?php echo esc_attr( $sportsarena_item['sport'] ); ?>">
										<a class="sa-dir__comp" href="<?php echo esc_url( get_permalink( $sportsarena_comp ) ); ?>">
											<?php echo sportsarena_competition_logo( $sportsarena_comp, 32 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped in helper. ?>
											<span class="sa-dir__name">
												<strong><?php echo esc_html( get_the_title( $sportsarena_comp ) ); ?></strong>
												<?php if ( $sportsarena_leader && ! empty( $sportsarena_leader['team']['post_id'] ) ) : ?>
													<small>
														<?php
														/* translators: 1: team, 2: points. */
														echo esc_html( sprintf( __( 'المتصدر: %1$s (%2$d نقطة)', 'sportsarena-theme' ), get_the_title( (int) $sportsarena_leader['team']['post_id'] ), (int) $sportsarena_leader['points'] ) );
														?>
													</small>
												<?php endif; ?>
											</span>
										</a>
										<span class="sa-dir__links">
											<a href="<?php echo esc_url( sportsarena_competition_tab_url( $sportsarena_comp, 'matches' ) ); ?>"><?php esc_html_e( 'المباريات', 'sportsarena-theme' ); ?></a>
											<?php if ( $sportsarena_table ) : ?>
												<a href="<?php echo esc_url( sportsarena_competition_tab_url( $sportsarena_comp, 'standings' ) ); ?>"><?php esc_html_e( 'الترتيب', 'sportsarena-theme' ); ?></a>
											<?php endif; ?>
										</span>
									</li>
								<?php endforeach; ?>
							</ul>
						</section>
					<?php endforeach; ?>
				</div>
			</section>
		<?php endif; ?>
	</div>
	<?php get_sidebar(); ?>
</div>
<?php
get_footer();
