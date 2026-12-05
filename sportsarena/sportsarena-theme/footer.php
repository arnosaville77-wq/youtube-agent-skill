<?php
/**
 * Site footer with the required pages (About, Contact, Privacy, Terms, Disclaimer).
 *
 * @package SportsArena\Theme
 */

defined( 'ABSPATH' ) || exit;

$sportsarena_consent = get_option( 'sportsarena_consent', array() );
?>
</main>

<footer class="sa-footer">
	<div class="sa-container sa-footer__inner">
		<div class="sa-footer__about">
			<a class="sa-brand__name" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php bloginfo( 'name' ); ?></a>
			<p><?php bloginfo( 'description' ); ?></p>
			<p class="sa-footer__note"><?php esc_html_e( 'نعرض النتائج والمواعيد والإحصائيات والأخبار فقط، ولا نقدّم أي بث مباشر أو روابط بث للمباريات.', 'sportsarena-theme' ); ?></p>
		</div>
		<nav class="sa-footer__nav" aria-label="<?php esc_attr_e( 'روابط الموقع', 'sportsarena-theme' ); ?>">
			<?php
			if ( has_nav_menu( 'footer' ) ) {
				wp_nav_menu(
					array(
						'theme_location' => 'footer',
						'container'      => false,
						'menu_class'     => 'sa-footer__menu',
						'depth'          => 1,
					)
				);
			} else {
				sportsarena_theme_required_links();
			}
			?>
			<?php if ( empty( $sportsarena_consent['mode'] ) || 'builtin' === $sportsarena_consent['mode'] ) : ?>
				<p><a href="#" class="sa-consent-open"><?php esc_html_e( 'إعدادات الخصوصية', 'sportsarena-theme' ); ?></a></p>
			<?php endif; ?>
		</nav>
		<?php sportsarena_theme_language_list(); ?>
	</div>
	<div class="sa-container sa-footer__copy">
		<?php
		/* translators: 1: year, 2: site name. */
		printf( esc_html__( '© %1$s %2$s. جميع الحقوق محفوظة.', 'sportsarena-theme' ), esc_html( wp_date( 'Y' ) ), esc_html( get_bloginfo( 'name' ) ) );
		?>
	</div>
</footer>

<?php if ( sportsarena_theme_core() ) : ?>
	<?php
	$sportsarena_tab_live  = count( \SportsArena\Core\Repository::live_matches( 100 ) );
	$sportsarena_tab_news  = sportsarena_theme_news_page();
	$sportsarena_tab_items = array(
		array( home_url( '/' ), __( 'الرئيسية', 'sportsarena-theme' ), sportsarena_theme_icon( 'home', 22 ), is_front_page() ),
		array( sportsarena_live_url(), __( 'مباشر', 'sportsarena-theme' ), '<span class="sa-tabbar__dot" aria-hidden="true"></span>', (bool) get_query_var( 'sa_live' ), $sportsarena_tab_live ),
		array( sportsarena_favorites_url(), __( 'مفضلتي', 'sportsarena-theme' ), sportsarena_theme_icon( 'star', 22 ), (bool) get_query_var( 'sa_fav' ) ),
		array( (string) get_post_type_archive_link( 'competition' ), __( 'البطولات', 'sportsarena-theme' ), sportsarena_theme_icon( 'trophy', 22 ), is_post_type_archive( 'competition' ) || is_singular( 'competition' ) ),
	);
	if ( $sportsarena_tab_news ) {
		$sportsarena_tab_items[] = array( get_permalink( $sportsarena_tab_news ), __( 'الأخبار', 'sportsarena-theme' ), sportsarena_theme_icon( 'news', 22 ), is_page( $sportsarena_tab_news ) || is_singular( 'post' ) || is_category() );
	}
	?>
	<nav class="sa-tabbar" aria-label="<?php esc_attr_e( 'التنقل السريع', 'sportsarena-theme' ); ?>">
		<?php foreach ( $sportsarena_tab_items as $sportsarena_tab ) : ?>
			<a class="sa-tabbar__item" href="<?php echo esc_url( $sportsarena_tab[0] ); ?>"<?php echo $sportsarena_tab[3] ? ' aria-current="page"' : ''; ?>>
				<span class="sa-tabbar__icon"><?php echo $sportsarena_tab[2]; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Static SVG. ?><?php echo ! empty( $sportsarena_tab[4] ) ? '<span class="sa-tabbar__count">' . esc_html( (string) $sportsarena_tab[4] ) . '</span>' : ''; ?></span>
				<span class="sa-tabbar__label"><?php echo esc_html( $sportsarena_tab[1] ); ?></span>
			</a>
		<?php endforeach; ?>
	</nav>
<?php endif; ?>

<?php wp_footer(); ?>
</body>
</html>
