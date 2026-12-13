<?php
/**
 * "Crest review" page: the official club crests sent by the data provider
 * are prepared first (clubs of every followed league are fetched with their
 * crests and the images are downloaded to the site), then shown here side by
 * side with the site's own crest. A crest appears on the site only after the
 * site owner approves it; until then the club keeps the site's own crest.
 *
 * @package SportsArena\Core
 */

namespace SportsArena\Core\Admin;

use SportsArena\Core\Data\Club_Crests;
use SportsArena\Core\Data\Importer;
use SportsArena\Core\Data\Provider_Registry;
use SportsArena\Core\Logger;
use SportsArena\Core\Logo_Cache;
use SportsArena\Core\Options;
use SportsArena\Core\Post_Types;
use SportsArena\Core\Repository;

defined( 'ABSPATH' ) || exit;

/**
 * Crest review.
 */
final class Logo_Review {

	/**
	 * Post meta: '1' approved, '0' rejected, missing = waiting for review.
	 */
	const META = '_sa_logo_ok';

	/**
	 * Admin page slug.
	 */
	const PAGE = 'sportsarena-logos';

	/**
	 * Crests per page.
	 */
	const PER_PAGE = 120;

	/**
	 * Hook into WordPress.
	 *
	 * @return void
	 */
	public function register_hooks() {
		add_action( 'admin_post_sportsarena_logos_prepare', array( $this, 'prepare' ) );
		add_action( 'admin_post_sportsarena_logos_download', array( $this, 'download' ) );
		add_action( 'admin_post_sportsarena_logos_decide', array( $this, 'decide' ) );
	}

	/**
	 * Whether the official logo of a post may be shown on the site.
	 * By default every official logo shows and only the ones rejected on
	 * the review page are hidden. With the review setting on, club crests
	 * and competition emblems show only once approved.
	 *
	 * @param int $post_id Team or competition ID.
	 * @return bool
	 */
	public static function approved( $post_id ) {
		if ( ! in_array( get_post_type( $post_id ), array( Post_Types::TEAM, Post_Types::COMPETITION ), true ) ) {
			return true;
		}
		$decision = (string) get_post_meta( $post_id, self::META, true );
		if ( ! Options::get( 'review_logos' ) ) {
			return '0' !== $decision;
		}
		return '1' === $decision;
	}

	/**
	 * Verify capability and nonce.
	 *
	 * @param string $action Nonce action.
	 * @return void
	 */
	private function verify( $action ) {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'ليست لديك صلاحية.', 'sportsarena-core' ), 403 );
		}
		check_admin_referer( $action );
	}

	/**
	 * Back to the review page with a result message.
	 *
	 * @param string $status Status tab.
	 * @param string $notice Message code.
	 * @param int    $count  Number for the message.
	 * @param string $kind   teams|competitions.
	 * @return never
	 */
	private function back( $status, $notice, $count = 0, $kind = 'teams' ) {
		wp_safe_redirect(
			add_query_arg(
				array(
					'page'      => self::PAGE,
					'kind'      => 'competitions' === $kind ? 'competitions' : 'teams',
					'status'    => $status,
					'sa_notice' => $notice,
					'sa_count'  => (int) $count,
				),
				admin_url( 'admin.php' )
			)
		);
		exit;
	}

	/**
	 * Prepare: give every competition its official emblem (built-in
	 * catalogue, no API request), fetch every club of the followed leagues
	 * with its official crest (one API request per league, needs the
	 * API-Football key), then download a first batch of images to the site.
	 *
	 * @return void
	 */
	public function prepare() {
		$this->verify( 'sportsarena_logos_prepare' );
		$kind = self::posted_kind();
		\SportsArena\Core\Data\Competition_Logos::backfill();
		$builtin  = \SportsArena\Core\Data\Club_Logos::backfill();
		$provider = Provider_Registry::get( 'api-football' );
		if ( ! $provider || ! $provider->is_configured() || ! method_exists( $provider, 'get_teams' ) ) {
			if ( Logo_Cache::enabled() ) {
				Logo_Cache::run( 40 );
			}
			if ( 'competitions' === $kind ) {
				$this->back( 'pending', 'prepared_comps', self::query( 'pending', 1, 1, $kind )['total'], $kind );
			}
			Logger::info( 'logos', sprintf( 'Prepared official crests of %d clubs from the built-in list.', $builtin ) );
			$this->back( 'pending', 'prepared_builtin', self::query( 'pending', 1, 1, $kind )['total'], $kind );
		}
		$importer = new Importer( $provider->get_id() );
		$clubs    = 0;
		$failed   = 0;
		foreach ( $provider->get_tracked_competitions() as $league_id => $season ) {
			$teams = $provider->get_teams( (string) $league_id, (string) $season );
			if ( is_wp_error( $teams ) ) {
				++$failed;
				Logger::warning( 'logos', $teams->get_error_message(), array( 'league' => $league_id ) );
				continue;
			}
			$clubs += $importer->save_teams( $teams, 'football' );
		}
		Logger::info( 'logos', sprintf( 'Prepared official crests of %d clubs (%d leagues failed).', $clubs, $failed ) );
		if ( Logo_Cache::enabled() ) {
			Logo_Cache::run( 40 );
		}
		if ( 'competitions' === $kind ) {
			$this->back( 'pending', 'prepared_comps', self::query( 'pending', 1, 1, $kind )['total'], $kind );
		}
		$this->back( 'pending', $failed ? 'prepared_partly' : 'prepared', $clubs );
	}

	/**
	 * Download the next batch of crest images to the site.
	 *
	 * @return void
	 */
	public function download() {
		$this->verify( 'sportsarena_logos_download' );
		$done = Logo_Cache::enabled() ? Logo_Cache::run( 60 ) : 0;
		$this->back( 'pending', 'downloaded', $done, self::posted_kind() );
	}

	/**
	 * Approve or reject crests.
	 *
	 * @return void
	 */
	public function decide() {
		$this->verify( 'sportsarena_logos_decide' );
		// phpcs:disable WordPress.Security.NonceVerification.Missing -- Verified in verify().
		$decision = isset( $_POST['decision'] ) ? sanitize_key( wp_unslash( $_POST['decision'] ) ) : '';
		$status   = isset( $_POST['status'] ) ? sanitize_key( wp_unslash( $_POST['status'] ) ) : 'pending';
		$ids      = isset( $_POST['ids'] ) ? array_map( 'absint', (array) wp_unslash( $_POST['ids'] ) ) : array();
		// phpcs:enable WordPress.Security.NonceVerification.Missing
		$kind = self::posted_kind();
		if ( 'approve_all' === $decision ) {
			$ids      = self::query( 'pending', -1, 1, $kind )['ids'];
			$decision = 'approve';
		}
		$value = 'approve' === $decision ? '1' : ( 'reject' === $decision ? '0' : '' );
		$count = 0;
		foreach ( array_filter( $ids ) as $id ) {
			if ( self::post_type( $kind ) !== get_post_type( $id ) ) {
				continue;
			}
			if ( '' === $value ) {
				delete_post_meta( $id, self::META );
			} else {
				update_post_meta( $id, self::META, $value );
			}
			++$count;
		}
		Repository::bump_version();
		$this->back( in_array( $status, array( 'pending', 'approved', 'rejected' ), true ) ? $status : 'pending', 'decided_' . ( '' === $value ? 'reset' : $decision ), $count, $kind );
	}

	/**
	 * List type sent with a form: clubs or competitions.
	 *
	 * @return string teams|competitions.
	 */
	private static function posted_kind() {
		// phpcs:ignore WordPress.Security.NonceVerification.Missing -- Checked by the caller's verify().
		$kind = isset( $_POST['kind'] ) ? sanitize_key( wp_unslash( $_POST['kind'] ) ) : '';
		return 'competitions' === $kind ? 'competitions' : 'teams';
	}

	/**
	 * Post type of a review list.
	 *
	 * @param string $kind teams|competitions.
	 * @return string
	 */
	private static function post_type( $kind ) {
		return 'competitions' === $kind ? Post_Types::COMPETITION : Post_Types::TEAM;
	}

	/**
	 * Clubs or competitions with an official logo in a review state.
	 *
	 * @param string $status pending|approved|rejected.
	 * @param int    $limit  Per page (-1 for all).
	 * @param int    $page   Page number.
	 * @param string $kind   teams|competitions.
	 * @return array{ids:int[],total:int}
	 */
	private static function query( $status, $limit = self::PER_PAGE, $page = 1, $kind = 'teams' ) {
		$meta = array(
			array(
				'key'     => '_sa_logo_url',
				'value'   => '',
				'compare' => '!=',
			),
		);
		if ( 'pending' === $status ) {
			$meta[] = array(
				'key'     => self::META,
				'compare' => 'NOT EXISTS',
			);
		} else {
			$meta[] = array(
				'key'   => self::META,
				'value' => 'approved' === $status ? '1' : '0',
			);
		}
		$query = new \WP_Query(
			array(
				'post_type'        => self::post_type( $kind ),
				'post_status'      => 'publish',
				'posts_per_page'   => $limit,
				'paged'            => max( 1, (int) $page ),
				'fields'           => 'ids',
				'orderby'          => 'title',
				'order'            => 'ASC',
				'suppress_filters' => true,
				'sa_all_languages' => true,
				'meta_query'       => $meta, // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_query -- Admin page.
			)
		);
		return array(
			'ids'   => array_map( 'intval', $query->posts ),
			'total' => (int) $query->found_posts,
		);
	}

	/**
	 * URL of the official crest as prepared (local copy first).
	 *
	 * @param int $team_id Team ID.
	 * @return string
	 */
	private static function official_url( $team_id ) {
		$local = (string) get_post_meta( $team_id, '_sa_logo_local', true );
		if ( '' !== $local ) {
			$uploads = wp_upload_dir( null, false );
			return trailingslashit( $uploads['baseurl'] ) . ltrim( $local, '/' );
		}
		return (string) get_post_meta( $team_id, '_sa_logo_url', true );
	}

	/**
	 * The site's own image for a club (its crest) or a competition (its
	 * country flag, or the trophy badge for international events).
	 *
	 * @param int $post_id Team or competition ID.
	 * @return string
	 */
	private static function own_url( $post_id ) {
		if ( Post_Types::TEAM === get_post_type( $post_id ) ) {
			return Club_Crests::for_team( $post_id );
		}
		$code = \SportsArena\Core\Data\Countries::code( sportsarena_country_of( $post_id ) );
		if ( $code && file_exists( SPORTSARENA_CORE_DIR . 'assets/flags/' . $code . '.png' ) ) {
			return SPORTSARENA_CORE_URL . 'assets/flags/' . $code . '.png';
		}
		return 'data:image/svg+xml,' . rawurlencode( sportsarena_competition_badge_svg( $post_id ) );
	}

	/**
	 * Result message.
	 *
	 * @param string $code  Message code.
	 * @param int    $count Number.
	 * @return array{0:string,1:string} Class and text.
	 */
	private static function notice( $code, $count ) {
		switch ( $code ) {
			case 'no_key':
				return array( 'error', __( 'أدخل مفتاح API-Football في «البيانات والمزامنة» أولاً: الشعارات الرسمية تأتي مع بيانات المزوّد.', 'sportsarena-core' ) );
			case 'prepared':
				/* translators: %s: number of clubs. */
				return array( 'success', sprintf( __( 'حُضّرت الشعارات الرسمية لـ %s نادياً. راجعها أدناه ثم اعتمدها.', 'sportsarena-core' ), number_format_i18n( $count ) ) );
			case 'prepared_builtin':
				/* translators: %s: number of clubs. */
				return array( 'success', sprintf( __( 'حُضّرت الشعارات الرسمية لـ %s نادياً من الدليل المدمج. راجعها أدناه ثم اعتمدها. لإحضار شعارات بقية الأندية أدخل مفتاح API-Football ثم اضغط «تحضير الشعارات الرسمية» مرة أخرى.', 'sportsarena-core' ), number_format_i18n( $count ) ) );
			case 'prepared_comps':
				/* translators: %s: number of competitions. */
				return array( 'success', sprintf( __( 'حُضّرت الشعارات الرسمية لـ %s بطولة. راجعها أدناه ثم اعتمدها.', 'sportsarena-core' ), number_format_i18n( $count ) ) );
			case 'prepared_partly':
				/* translators: %s: number of clubs. */
				return array( 'warning', sprintf( __( 'حُضّرت الشعارات لـ %s نادياً، وتعذّر جلب بعض الدوريات (التفاصيل في السجل). أعد المحاولة لاحقاً.', 'sportsarena-core' ), number_format_i18n( $count ) ) );
			case 'downloaded':
				/* translators: %s: number of crests. */
				return array( 'success', sprintf( __( 'نُزّل %s شعاراً إلى موقعك.', 'sportsarena-core' ), number_format_i18n( $count ) ) );
			case 'decided_approve':
				/* translators: %s: number of crests. */
				return array( 'success', sprintf( __( 'اعتُمد %s شعاراً، وأصبح ظاهراً في الموقع.', 'sportsarena-core' ), number_format_i18n( $count ) ) );
			case 'decided_reject':
				/* translators: %s: number of crests. */
				return array( 'success', sprintf( __( 'رُفض %s شعاراً، وتبقى هذه الأندية بشعار الموقع الخاص.', 'sportsarena-core' ), number_format_i18n( $count ) ) );
			case 'decided_reset':
				/* translators: %s: number of crests. */
				return array( 'success', sprintf( __( 'أُعيد %s شعاراً إلى قائمة الانتظار.', 'sportsarena-core' ), number_format_i18n( $count ) ) );
		}
		return array( '', '' );
	}

	/**
	 * Render the page.
	 *
	 * @return void
	 */
	public function page() {
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}
		// phpcs:disable WordPress.Security.NonceVerification.Recommended -- Read-only view parameters.
		$status = isset( $_GET['status'] ) ? sanitize_key( wp_unslash( $_GET['status'] ) ) : 'pending';
		$paged  = isset( $_GET['paged'] ) ? max( 1, absint( $_GET['paged'] ) ) : 1;
		$code   = isset( $_GET['sa_notice'] ) ? sanitize_key( wp_unslash( $_GET['sa_notice'] ) ) : '';
		$count  = isset( $_GET['sa_count'] ) ? absint( $_GET['sa_count'] ) : 0;
		$kind   = isset( $_GET['kind'] ) && 'competitions' === sanitize_key( wp_unslash( $_GET['kind'] ) ) ? 'competitions' : 'teams';
		// phpcs:enable WordPress.Security.NonceVerification.Recommended
		if ( ! in_array( $status, array( 'pending', 'approved', 'rejected' ), true ) ) {
			$status = 'pending';
		}
		$tabs                 = array(
			'pending'  => Options::get( 'review_logos' ) ? __( 'بانتظار موافقتك', 'sportsarena-core' ) : __( 'لم تُراجَع بعد (ظاهرة)', 'sportsarena-core' ),
			'approved' => __( 'معتمدة (ظاهرة في الموقع)', 'sportsarena-core' ),
			'rejected' => __( 'مرفوضة', 'sportsarena-core' ),
		);
		$list                 = self::query( $status, self::PER_PAGE, $paged, $kind );
		$kinds                = array(
			'teams'        => __( 'الأندية', 'sportsarena-core' ),
			'competitions' => __( 'البطولات', 'sportsarena-core' ),
		);
		$base                 = add_query_arg( 'kind', $kind, admin_url( 'admin.php?page=' . self::PAGE ) );
		$provider             = Provider_Registry::get( 'api-football' );
		$has_key              = $provider && $provider->is_configured();
		list( $class, $text ) = self::notice( $code, $count );
		$button               = static function ( $action, $label, $type = 'secondary' ) use ( $kind ) {
			?>
			<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" style="display:inline-block;margin-inline-end:8px">
				<input type="hidden" name="action" value="<?php echo esc_attr( $action ); ?>">
				<input type="hidden" name="kind" value="<?php echo esc_attr( $kind ); ?>">
				<?php wp_nonce_field( $action ); ?>
				<?php submit_button( $label, $type, 'submit', false ); ?>
			</form>
			<?php
		};
		?>
		<div class="wrap sa-admin sa-logo-review">
			<h1><?php esc_html_e( 'مراجعة الشعارات الرسمية', 'sportsarena-core' ); ?></h1>
			<p>
				<?php foreach ( $kinds as $key => $label ) : ?>
					<a class="button<?php echo $key === $kind ? ' button-primary' : ''; ?>" href="<?php echo esc_url( add_query_arg( 'kind', $key, admin_url( 'admin.php?page=' . self::PAGE ) ) ); ?>"><?php echo esc_html( $label ); ?></a>
				<?php endforeach; ?>
			</p>
			<?php if ( $text ) : ?>
				<div class="notice notice-<?php echo esc_attr( $class ); ?> is-dismissible"><p><?php echo esc_html( $text ); ?></p></div>
			<?php endif; ?>
			<p><?php esc_html_e( 'شعارات البطولات وأشهر الأندية (نحو 180 نادياً) تأتي من الدليل المدمج في الإضافة فلا تحتاج مفتاحاً. شعارات بقية الأندية تأتي مع بيانات API-Football بعد إدخال مفتاحه.', 'sportsarena-core' ); ?></p>
			<p><?php esc_html_e( '1) «تحضير الشعارات» يجلب كل أندية الدوريات التي تتابعها مع شعاراتها الرسمية من API-Football (طلب واحد لكل دوري) وينزّلها إلى موقعك. 2) راجعها هنا: الشعار الرسمي بجانب شعار الموقع الحالي. 3) اعتمد ما تريد، فيظهر في كل أماكن الموقع. ما لم تعتمده لا يظهر، ويبقى النادي بشعار الموقع الخاص.', 'sportsarena-core' ); ?></p>
			<p class="description"><?php esc_html_e( 'شعارات الأندية علامات تجارية مملوكة لأصحابها. اعتمدها إذا كانت خطة المزوّد تسمح بعرضها، واحذف أي شعار إذا طلب صاحبه.', 'sportsarena-core' ); ?></p>
			<?php if ( ! $has_key && 'teams' === $kind ) : ?>
				<div class="notice notice-warning inline"><p>
					<?php esc_html_e( 'لم يُدخل مفتاح API-Football بعد: سيُحضَّر الآن ما في الدليل المدمج فقط. لإحضار كل الأندية أدخل المفتاح في صفحة «البيانات والمزامنة» ثم عد إلى هنا.', 'sportsarena-core' ); ?>
					<a href="<?php echo esc_url( admin_url( 'admin.php?page=sportsarena' ) ); ?>"><?php esc_html_e( 'فتح الإعدادات', 'sportsarena-core' ); ?></a>
				</p></div>
			<?php endif; ?>
			<?php if ( ! Options::get( 'review_logos' ) ) : ?>
				<div class="notice notice-info inline"><p><?php esc_html_e( 'الشعارات الرسمية ظاهرة الآن في الموقع دون انتظار موافقة. ارفض أي شعار لا تريده فيختفي ويحل محله شعار الموقع الخاص. لتشترط الموافقة قبل ظهور أي شعار فعّل «اعتماد الشعارات الرسمية قبل ظهورها» في الإعدادات.', 'sportsarena-core' ); ?></p></div>
			<?php endif; ?>
			<?php if ( ! Options::get( 'allow_logos' ) ) : ?>
				<div class="notice notice-warning inline"><p><?php esc_html_e( 'خيار «عرض شعارات المزوّد» متوقف، فلن يظهر أي شعار معتمد حتى تفعّله.', 'sportsarena-core' ); ?></p></div>
			<?php endif; ?>
			<p>
				<?php
				$button( 'sportsarena_logos_prepare', __( 'تحضير الشعارات الرسمية', 'sportsarena-core' ), 'primary' );
				$button( 'sportsarena_logos_download', __( 'تنزيل الدفعة التالية إلى الموقع', 'sportsarena-core' ) );
				?>
			</p>

			<h2 class="nav-tab-wrapper">
				<?php foreach ( $tabs as $key => $label ) : ?>
					<a class="nav-tab<?php echo $key === $status ? ' nav-tab-active' : ''; ?>" href="<?php echo esc_url( add_query_arg( 'status', $key, $base ) ); ?>">
						<?php echo esc_html( $label ); ?> (<?php echo esc_html( number_format_i18n( self::query( $key, 1, 1, $kind )['total'] ) ); ?>)
					</a>
				<?php endforeach; ?>
			</h2>

			<?php if ( ! $list['ids'] ) : ?>
				<p><?php echo 'pending' === $status ? esc_html__( 'لا توجد شعارات بانتظار المراجعة. اضغط «تحضير الشعارات الرسمية» لجلبها.', 'sportsarena-core' ) : esc_html__( 'لا شيء هنا.', 'sportsarena-core' ); ?></p>
			<?php else : ?>
				<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
					<input type="hidden" name="action" value="sportsarena_logos_decide">
					<input type="hidden" name="status" value="<?php echo esc_attr( $status ); ?>">
					<input type="hidden" name="kind" value="<?php echo esc_attr( $kind ); ?>">
					<?php wp_nonce_field( 'sportsarena_logos_decide' ); ?>
					<p>
						<?php if ( 'approved' !== $status ) : ?>
							<button type="submit" name="decision" value="approve" class="button button-primary"><?php esc_html_e( 'اعتماد المحدد', 'sportsarena-core' ); ?></button>
						<?php endif; ?>
						<?php if ( 'rejected' !== $status ) : ?>
							<button type="submit" name="decision" value="reject" class="button"><?php esc_html_e( 'رفض المحدد', 'sportsarena-core' ); ?></button>
						<?php endif; ?>
						<?php if ( 'pending' !== $status ) : ?>
							<button type="submit" name="decision" value="reset" class="button"><?php esc_html_e( 'إعادة المحدد إلى الانتظار', 'sportsarena-core' ); ?></button>
						<?php else : ?>
							<button type="submit" name="decision" value="approve_all" class="button"><?php esc_html_e( 'اعتماد كل الشعارات المنتظرة', 'sportsarena-core' ); ?></button>
						<?php endif; ?>
					</p>
					<div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(170px,1fr));gap:10px">
						<?php foreach ( $list['ids'] as $team_id ) : ?>
							<?php
							$name    = get_the_title( $team_id );
							$country = (string) get_post_meta( $team_id, '_sa_country_en', true );
							?>
							<label style="display:block;background:#fff;border:1px solid #dcdcde;border-radius:8px;padding:10px;text-align:center;cursor:pointer">
								<span style="display:flex;justify-content:center;align-items:center;gap:12px;height:72px">
									<img src="<?php echo esc_url( self::official_url( $team_id ) ); ?>" width="64" height="64" alt="" loading="lazy" style="object-fit:contain" title="<?php esc_attr_e( 'الشعار الرسمي', 'sportsarena-core' ); ?>">
									<img src="<?php echo esc_url( self::own_url( $team_id ), array( 'http', 'https', 'data' ) ); ?>" width="32" height="32" alt="" loading="lazy" style="opacity:.7" title="<?php esc_attr_e( 'شعار الموقع الحالي', 'sportsarena-core' ); ?>">
								</span>
								<input type="checkbox" name="ids[]" value="<?php echo esc_attr( (string) $team_id ); ?>">
								<strong><?php echo esc_html( $name ); ?></strong>
								<?php if ( '' !== $country ) : ?>
									<br><span class="description"><?php echo esc_html( \SportsArena\Core\Data\Names::localize( $country ) ); ?></span>
								<?php endif; ?>
							</label>
						<?php endforeach; ?>
					</div>
				</form>
				<?php
				$pages = (int) ceil( $list['total'] / self::PER_PAGE );
				if ( $pages > 1 ) {
					echo '<p>';
					echo wp_kses_post(
						paginate_links(
							array(
								'base'    => add_query_arg(
									array(
										'paged'  => '%#%',
										'kind'   => $kind,
										'status' => $status,
									),
									admin_url( 'admin.php?page=' . self::PAGE )
								),
								'format'  => '',
								'current' => $paged,
								'total'   => $pages,
							)
						)
					);
					echo '</p>';
				}
				?>
			<?php endif; ?>
		</div>
		<?php
	}
}
