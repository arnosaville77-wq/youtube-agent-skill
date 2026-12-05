<?php
/**
 * Sport page (/sport/basketball/): today's matches in the match centre
 * (status tabs, favourites), the sport's competitions and news.
 *
 * @package SportsArena\Theme
 */

defined( 'ABSPATH' ) || exit;

get_header();

$sportsarena_term   = get_queried_object();
$sportsarena_today  = \SportsArena\Core\Rewrites::resolve_day( 'today' );
$sportsarena_groups = \SportsArena\Core\Repository::matches_by_competition( $sportsarena_today, $sportsarena_term->slug );
$sportsarena_comps  = \SportsArena\Core\Repository::competitions( 20, $sportsarena_term->slug );
?>
<div class="sa-container sa-layout">
	<div class="sa-content">
		<header class="sa-page-head sa-sporthead">
			<span class="sa-sporthead__icon" aria-hidden="true"><?php echo sportsarena_theme_sport_icon( $sportsarena_term->slug, 28 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Static SVG. ?></span>
			<div>
				<h1 class="sa-page-title"><?php single_term_title(); ?></h1>
				<?php the_archive_description( '<div class="sa-page-desc">', '</div>' ); ?>
			</div>
		</header>

		<?php
		get_template_part(
			'template-parts/match-center',
			null,
			array(
				'groups' => $sportsarena_groups,
				'title'  => __( 'مباريات اليوم', 'sportsarena-theme' ),
				'tag'    => 'h2',
				'empty'  => __( 'لا توجد مباريات اليوم في هذه الرياضة.', 'sportsarena-theme' ),
			)
		);
		?>

		<?php if ( $sportsarena_comps ) : ?>
			<section class="sa-section">
				<h2 class="sa-section__title"><?php esc_html_e( 'البطولات', 'sportsarena-theme' ); ?></h2>
				<ul class="sa-chips">
					<?php foreach ( $sportsarena_comps as $sportsarena_comp ) : ?>
						<li><a class="sa-chips__logo" href="<?php echo esc_url( get_permalink( $sportsarena_comp ) ); ?>"><?php echo sportsarena_competition_logo( $sportsarena_comp, 20 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped in helper. ?><?php echo esc_html( get_the_title( $sportsarena_comp ) ); ?></a></li>
					<?php endforeach; ?>
				</ul>
			</section>
		<?php endif; ?>

		<?php
		$sportsarena_news = new WP_Query(
			array(
				'post_type'      => 'post',
				'posts_per_page' => 6,
				'no_found_rows'  => true,
				// phpcs:ignore WordPress.DB.SlowDBQuery.slow_query_tax_query -- Single term.
				'tax_query'      => array(
					array(
						'taxonomy' => 'sport',
						'terms'    => $sportsarena_term->term_id,
					),
				),
			)
		);
		if ( $sportsarena_news->have_posts() ) :
			?>
			<section class="sa-section">
				<h2 class="sa-section__title"><?php esc_html_e( 'آخر الأخبار', 'sportsarena-theme' ); ?></h2>
				<div class="sa-cards">
					<?php
					while ( $sportsarena_news->have_posts() ) :
						$sportsarena_news->the_post();
						get_template_part( 'template-parts/post-card' );
					endwhile;
					wp_reset_postdata();
					?>
				</div>
			</section>
		<?php endif; ?>
	</div>
	<?php get_sidebar(); ?>
</div>
<?php
get_footer();
