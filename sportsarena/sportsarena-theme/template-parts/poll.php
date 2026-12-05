<?php
/**
 * "Who will win?" fan poll. Open before kick-off; afterwards it shows the
 * final split. Counts are fetched by app.js so cached pages stay current.
 * Args: id (int match), home (int), away (int).
 *
 * @package SportsArena\Theme
 */

defined( 'ABSPATH' ) || exit;

if ( ! class_exists( '\SportsArena\Core\Poll' ) ) {
	return;
}
$sportsarena_id   = (int) ( $args['id'] ?? 0 );
$sportsarena_home = (int) ( $args['home'] ?? 0 );
$sportsarena_away = (int) ( $args['away'] ?? 0 );
if ( ! $sportsarena_id || ! $sportsarena_home || ! $sportsarena_away ) {
	return;
}
$sportsarena_open   = \SportsArena\Core\Poll::is_open( $sportsarena_id );
$sportsarena_counts = \SportsArena\Core\Poll::counts( $sportsarena_id );
$sportsarena_total  = array_sum( $sportsarena_counts );
if ( ! $sportsarena_open && ! $sportsarena_total ) {
	return;
}
$sportsarena_choices = array(
	'home' => get_the_title( $sportsarena_home ),
	'draw' => __( 'تعادل', 'sportsarena-theme' ),
	'away' => get_the_title( $sportsarena_away ),
);
?>
<section id="sa-poll" class="sa-box sa-poll" data-sa-vote="<?php echo esc_attr( (string) $sportsarena_id ); ?>" data-sa-vote-open="<?php echo $sportsarena_open ? '1' : '0'; ?>">
	<h2 class="sa-box__title"><?php esc_html_e( 'من سيفوز؟', 'sportsarena-theme' ); ?></h2>
	<div class="sa-poll__options">
		<?php foreach ( $sportsarena_choices as $sportsarena_key => $sportsarena_label ) : ?>
			<?php $sportsarena_pct = $sportsarena_total ? round( 100 * $sportsarena_counts[ $sportsarena_key ] / $sportsarena_total ) : 0; ?>
			<button type="button" class="sa-poll__option" data-sa-choice="<?php echo esc_attr( $sportsarena_key ); ?>" style="--sa-pct:<?php echo esc_attr( (string) $sportsarena_pct ); ?>%"<?php echo $sportsarena_open ? '' : ' disabled'; ?>>
				<span class="sa-poll__label"><?php echo esc_html( $sportsarena_label ); ?></span>
				<span class="sa-poll__pct" data-sa-pct><?php echo $sportsarena_total ? esc_html( $sportsarena_pct . '%' ) : ''; ?></span>
			</button>
		<?php endforeach; ?>
	</div>
	<p class="sa-poll__note" data-sa-vote-note>
		<?php
		if ( $sportsarena_open ) {
			esc_html_e( 'اختر توقعك قبل انطلاق المباراة.', 'sportsarena-theme' );
		} else {
			/* translators: %s: number of votes. */
			echo esc_html( sprintf( _n( 'انتهى التصويت: %s صوت.', 'انتهى التصويت: %s صوتاً.', $sportsarena_total, 'sportsarena-theme' ), number_format_i18n( $sportsarena_total ) ) );
		}
		?>
	</p>
</section>
