<?php
/**
 * Team page: league position, recent form, next (or live) match, upcoming
 * matches, results, the standings around the team and related news.
 *
 * @package SportsArena\Theme
 */

defined( 'ABSPATH' ) || exit;

get_header();

while ( have_posts() ) :
	the_post();
	$sportsarena_id      = get_the_ID();
	$sportsarena_country = get_the_terms( $sportsarena_id, 'country' );
	$sportsarena_venue   = (string) get_post_meta( $sportsarena_id, '_sa_venue', true );
	$sportsarena_founded = (string) get_post_meta( $sportsarena_id, '_sa_founded', true );
	?>
<div class="sa-container sa-layout">
	<article class="sa-content">
		<header class="sa-entity">
			<?php echo sportsarena_team_logo( $sportsarena_id, 72 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped in helper. ?>
			<div class="sa-entity__body">
				<h1 class="sa-page-title"><?php the_title(); ?></h1>
				<p class="sa-entity__meta">
					<?php if ( $sportsarena_country && ! is_wp_error( $sportsarena_country ) ) : ?>
						<span class="sa-country"><?php echo sportsarena_flag( sportsarena_country_of( $sportsarena_id ), 20 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped in helper. ?> <?php echo esc_html( $sportsarena_country[0]->name ); ?></span>
					<?php endif; ?>
					<?php if ( $sportsarena_venue ) : ?>
						<span><?php esc_html_e( 'الملعب:', 'sportsarena-theme' ); ?> <?php echo esc_html( $sportsarena_venue ); ?></span>
					<?php endif; ?>
					<?php if ( $sportsarena_founded ) : ?>
						<span><?php esc_html_e( 'التأسيس:', 'sportsarena-theme' ); ?> <?php echo esc_html( $sportsarena_founded ); ?></span>
					<?php endif; ?>
				</p>
			</div>
			<?php echo sportsarena_theme_fav_button( 'team', $sportsarena_id, get_the_title(), get_permalink() ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped in helper. ?>
		</header>

		<?php
		$sportsarena_standing = \SportsArena\Core\Repository::team_standing( $sportsarena_id );
		$sportsarena_past     = \SportsArena\Core\Repository::team_matches( $sportsarena_id, 'past', 10 );
		$sportsarena_next     = \SportsArena\Core\Repository::team_matches( $sportsarena_id, 'upcoming', 8 );
		$sportsarena_form     = array();
		foreach ( array_slice( $sportsarena_past, 0, 5 ) as $sportsarena_match_id ) {
			$sportsarena_fm = sportsarena_match( $sportsarena_match_id );
			if ( null === $sportsarena_fm['home_score'] ) {
				continue;
			}
			$sportsarena_mine   = (int) $sportsarena_fm['home'] === $sportsarena_id ? (int) $sportsarena_fm['home_score'] : (int) $sportsarena_fm['away_score'];
			$sportsarena_theirs = (int) $sportsarena_fm['home'] === $sportsarena_id ? (int) $sportsarena_fm['away_score'] : (int) $sportsarena_fm['home_score'];
			$sportsarena_form[] = array(
				'result' => $sportsarena_mine > $sportsarena_theirs ? 'w' : ( $sportsarena_mine < $sportsarena_theirs ? 'l' : 'd' ),
				'url'    => $sportsarena_fm['url'],
				'title'  => get_the_title( $sportsarena_match_id ) . ' ' . $sportsarena_fm['home_score'] . '-' . $sportsarena_fm['away_score'],
			);
		}
		$sportsarena_letters = array(
			'w' => __( 'ف', 'sportsarena-theme' ),
			'd' => __( 'ت', 'sportsarena-theme' ),
			'l' => __( 'خ', 'sportsarena-theme' ),
		);
		?>
		<?php if ( $sportsarena_standing || $sportsarena_form ) : ?>
			<div class="sa-teamsum">
				<?php if ( $sportsarena_standing ) : ?>
					<a class="sa-teamsum__card" href="<?php echo esc_url( sportsarena_competition_tab_url( $sportsarena_standing['competition'], 'standings' ) ); ?>">
						<span class="sa-teamsum__label"><?php esc_html_e( 'المركز', 'sportsarena-theme' ); ?></span>
						<strong class="sa-teamsum__big">#<?php echo esc_html( (string) $sportsarena_standing['row']['rank'] ); ?></strong>
						<span class="sa-teamsum__comp"><?php echo sportsarena_competition_logo( $sportsarena_standing['competition'], 18 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped in helper. ?><?php echo esc_html( get_the_title( $sportsarena_standing['competition'] ) ); ?></span>
					</a>
					<div class="sa-teamsum__card">
						<span class="sa-teamsum__label"><?php esc_html_e( 'النقاط', 'sportsarena-theme' ); ?></span>
						<strong class="sa-teamsum__big"><?php echo esc_html( (string) $sportsarena_standing['row']['points'] ); ?></strong>
						<span class="sa-teamsum__comp">
							<?php
							/* translators: 1: played, 2: wins, 3: draws, 4: losses. */
							echo esc_html( sprintf( __( 'لعب %1$d · فاز %2$d · تعادل %3$d · خسر %4$d', 'sportsarena-theme' ), (int) $sportsarena_standing['row']['played'], (int) $sportsarena_standing['row']['win'], (int) $sportsarena_standing['row']['draw'], (int) $sportsarena_standing['row']['lose'] ) );
							?>
						</span>
					</div>
				<?php endif; ?>
				<?php if ( $sportsarena_form ) : ?>
					<div class="sa-teamsum__card">
						<span class="sa-teamsum__label"><?php esc_html_e( 'آخر المباريات', 'sportsarena-theme' ); ?></span>
						<ol class="sa-form" role="list">
							<?php foreach ( $sportsarena_form as $sportsarena_f ) : ?>
								<li><a class="sa-form__item sa-form__item--<?php echo esc_attr( $sportsarena_f['result'] ); ?>" href="<?php echo esc_url( $sportsarena_f['url'] ); ?>" title="<?php echo esc_attr( $sportsarena_f['title'] ); ?>"><?php echo esc_html( $sportsarena_letters[ $sportsarena_f['result'] ] ); ?></a></li>
							<?php endforeach; ?>
						</ol>
						<span class="sa-teamsum__comp"><?php esc_html_e( 'الأحدث على اليمين', 'sportsarena-theme' ); ?></span>
					</div>
				<?php endif; ?>
			</div>
		<?php endif; ?>

		<?php if ( $sportsarena_next ) : ?>
			<?php $sportsarena_first = sportsarena_match( $sportsarena_next[0] ); ?>
			<section class="sa-section">
				<h2 class="sa-section__title"><?php echo esc_html( sportsarena_is_live( $sportsarena_first ) ? __( 'مباشر الآن', 'sportsarena-theme' ) : __( 'المباراة القادمة', 'sportsarena-theme' ) ); ?></h2>
				<ul class="sa-bigcards sa-bigcards--one" role="list">
					<?php get_template_part( 'template-parts/big-match-card', null, array( 'id' => $sportsarena_next[0] ) ); ?>
				</ul>
			</section>
		<?php endif; ?>

		<?php if ( get_the_content() ) : ?>
			<div class="sa-box sa-prose"><?php the_content(); ?></div>
		<?php endif; ?>

		<?php if ( count( $sportsarena_next ) > 1 ) : ?>
		<section class="sa-section">
			<h2 class="sa-section__title"><?php esc_html_e( 'المباريات القادمة', 'sportsarena-theme' ); ?></h2>
			<?php sportsarena_theme_match_rows( array_slice( $sportsarena_next, 1 ) ); ?>
		</section>
		<?php endif; ?>

		<section class="sa-section">
			<h2 class="sa-section__title"><?php esc_html_e( 'نتائج المباريات السابقة', 'sportsarena-theme' ); ?></h2>
			<?php sportsarena_theme_match_rows( $sportsarena_past, __( 'لا توجد نتائج سابقة مسجلة.', 'sportsarena-theme' ) ); ?>
		</section>

		<?php if ( $sportsarena_standing ) : ?>
			<section class="sa-section">
				<div class="sa-section__head">
					<h2 class="sa-section__title"><?php echo esc_html( get_the_title( $sportsarena_standing['competition'] ) ); ?></h2>
					<a class="sa-more" href="<?php echo esc_url( sportsarena_competition_tab_url( $sportsarena_standing['competition'], 'standings' ) ); ?>"><?php esc_html_e( 'الجدول كاملاً', 'sportsarena-theme' ); ?></a>
				</div>
				<?php
				get_template_part(
					'template-parts/standings-table',
					null,
					array(
						'competition' => $sportsarena_standing['competition'],
						'highlight'   => $sportsarena_id,
						'around'      => 2,
					)
				);
				?>
			</section>
		<?php endif; ?>

		<?php
		$sportsarena_news = sportsarena_related_news( array( $sportsarena_id ), array(), 6 );
		if ( $sportsarena_news ) :
			?>
			<section class="sa-section">
				<h2 class="sa-section__title">
					<?php
					/* translators: %s: team. */
					echo esc_html( sprintf( __( 'آخر أخبار %s', 'sportsarena-theme' ), get_the_title() ) );
					?>
				</h2>
				<div class="sa-cards sa-cards--compact">
					<?php
					global $post;
					foreach ( $sportsarena_news as $sportsarena_news_id ) {
						$post = get_post( $sportsarena_news_id ); // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited -- Restored below.
						setup_postdata( $post );
						get_template_part( 'template-parts/post-card', null, array( 'compact' => true ) );
					}
					wp_reset_postdata();
					?>
				</div>
			</section>
		<?php endif; ?>
	</article>
	<?php get_sidebar(); ?>
</div>
	<?php
endwhile;

get_footer();
