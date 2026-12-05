<?php
/**
 * "Start here" dashboard widget: the steps left before the site goes live
 * (identity, data provider, real cron, original content, AdSense), each with
 * its status and a link to the screen that sets it.
 *
 * @package SportsArena\Core
 */

namespace SportsArena\Core\Admin;

use SportsArena\Core\Options;
use SportsArena\Core\Seeder;

defined( 'ABSPATH' ) || exit;

/**
 * Setup checklist.
 */
final class Setup_Checklist {

	/**
	 * Hook into WordPress.
	 *
	 * @return void
	 */
	public function register_hooks() {
		add_action( 'wp_dashboard_setup', array( $this, 'add_widget' ) );
	}

	/**
	 * Register the widget at the top of the dashboard.
	 *
	 * @return void
	 */
	public function add_widget() {
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}
		wp_add_dashboard_widget( 'sportsarena_setup', __( 'SportsArena: خطوات إطلاق الموقع', 'sportsarena-core' ), array( $this, 'render' ), null, null, 'normal', 'high' );
	}

	/**
	 * Steps: label, done, link, link label.
	 *
	 * @return array<int,array{0:string,1:bool,2:string,3:string}>
	 */
	public static function steps() {
		$name     = (string) get_option( 'blogname' );
		$original = (int) count(
			get_posts(
				array(
					'post_type'        => 'post',
					'post_status'      => 'publish',
					'posts_per_page'   => 25,
					'fields'           => 'ids',
					'no_found_rows'    => true,
					'sa_all_languages' => true,
					// phpcs:ignore WordPress.DB.SlowDBQuery.slow_query_meta_query -- Dashboard only, 25 rows.
					'meta_query'       => array(
						array(
							'key'     => '_sa_demo',
							'compare' => 'NOT EXISTS',
						),
					),
				)
			)
		);
		$key      = (string) Options::get( 'api_football_key' );
		$ads      = Options::ads();
		return array(
			array( __( 'اسم الموقع ووصفه', 'sportsarena-core' ), '' !== $name && ! in_array( $name, array( 'My WordPress Website', 'WordPress', 'SportsArena' ), true ), admin_url( 'options-general.php' ), __( 'الإعدادات العامة', 'sportsarena-core' ) ),
			array( __( 'شعار الموقع أو أيقونته', 'sportsarena-core' ), has_site_icon() || has_custom_logo(), admin_url( 'customize.php?autofocus[section]=title_tagline' ), __( 'هوية الموقع', 'sportsarena-core' ) ),
			array( __( 'ألوان الموقع (اختياري)', 'sportsarena-core' ), false !== get_theme_mod( 'sportsarena_palette', false ), admin_url( 'customize.php?autofocus[section]=colors' ), __( 'الألوان', 'sportsarena-core' ) ),
			array( __( 'الموقع على HTTPS', 'sportsarena-core' ), str_starts_with( (string) get_option( 'home' ), 'https://' ), admin_url( 'options-general.php' ), __( 'الإعدادات العامة', 'sportsarena-core' ) ),
			array( __( 'مفتاح API-Football للبيانات الحقيقية', 'sportsarena-core' ), '' !== $key, admin_url( 'admin.php?page=' . Settings::SLUG ), __( 'البيانات والمزامنة', 'sportsarena-core' ) ),
			array( __( 'عرض شعارات الأندية والبطولات', 'sportsarena-core' ), (bool) Options::get( 'allow_logos' ), admin_url( 'admin.php?page=' . Settings::SLUG ), __( 'البيانات والمزامنة', 'sportsarena-core' ) ),
			array( __( 'تفعيل المزامنة', 'sportsarena-core' ), (bool) Options::get( 'sync_enabled' ), admin_url( 'admin.php?page=' . Settings::SLUG ), __( 'البيانات والمزامنة', 'sportsarena-core' ) ),
			array( __( 'Cron حقيقي على الاستضافة (لتحديث النتائج كل دقيقة)', 'sportsarena-core' ), defined( 'DISABLE_WP_CRON' ) && DISABLE_WP_CRON, admin_url( 'admin.php?page=' . Settings::SLUG ), __( 'الشرح في README', 'sportsarena-core' ) ),
			array( __( 'حذف البيانات التجريبية', 'sportsarena-core' ), ! Seeder::has_demo(), admin_url( 'admin.php?page=' . Settings::SLUG . '-tools' ), __( 'الأدوات', 'sportsarena-core' ) ),
			/* translators: %d: number of original posts. */
			array( sprintf( __( '25 خبراً أصلياً على الأقل (لديك %d)', 'sportsarena-core' ), $original ), $original >= 25, admin_url( 'post-new.php' ), __( 'خبر جديد', 'sportsarena-core' ) ),
			array( __( 'معرّف ناشر AdSense', 'sportsarena-core' ), '' !== (string) ( $ads['publisher_id'] ?? '' ), admin_url( 'admin.php?page=' . Settings::SLUG . '-ads' ), __( 'الإعلانات', 'sportsarena-core' ) ),
		);
	}

	/**
	 * Widget body.
	 *
	 * @return void
	 */
	public function render() {
		$steps = self::steps();
		$done  = count( array_filter( array_column( $steps, 1 ) ) );
		$total = count( $steps );
		?>
		<p>
			<?php
			/* translators: 1: steps done, 2: total steps. */
			echo esc_html( sprintf( __( 'أنجزت %1$d من %2$d خطوات.', 'sportsarena-core' ), $done, $total ) );
			?>
		</p>
		<div style="height:8px;border-radius:999px;background:#e5e7eb;overflow:hidden;margin-bottom:12px"><div style="height:100%;width:<?php echo esc_attr( (string) round( 100 * $done / max( 1, $total ) ) ); ?>%;background:#16a34a"></div></div>
		<ul style="margin:0">
			<?php foreach ( $steps as $step ) : ?>
				<li style="display:flex;align-items:center;gap:8px;padding:6px 0;border-bottom:1px solid #f0f0f1">
					<span class="dashicons <?php echo esc_attr( $step[1] ? 'dashicons-yes-alt' : 'dashicons-marker' ); ?>" style="color:<?php echo esc_attr( $step[1] ? '#16a34a' : '#b45309' ); ?>" aria-hidden="true"></span>
					<span style="flex:1"><?php echo esc_html( $step[0] ); ?></span>
					<?php if ( ! $step[1] ) : ?>
						<a href="<?php echo esc_url( $step[2] ); ?>"><?php echo esc_html( $step[3] ); ?></a>
					<?php endif; ?>
				</li>
			<?php endforeach; ?>
		</ul>
		<p style="margin-bottom:0">
			<a class="button" href="<?php echo esc_url( admin_url( 'admin.php?page=' . Settings::SLUG . '-adsense-check' ) ); ?>"><?php esc_html_e( 'فحص جاهزية AdSense الكامل', 'sportsarena-core' ); ?></a>
		</p>
		<?php
	}
}
