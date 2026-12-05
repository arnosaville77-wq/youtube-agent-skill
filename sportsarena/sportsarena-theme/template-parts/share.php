<?php
/**
 * Share links for the current post or match: WhatsApp, Facebook, X,
 * Telegram and copy link. Plain links, no third-party scripts or tracking.
 *
 * @package SportsArena\Theme
 */

defined( 'ABSPATH' ) || exit;

$sportsarena_url   = (string) wp_get_canonical_url();
$sportsarena_url   = '' !== $sportsarena_url ? $sportsarena_url : (string) get_permalink();
$sportsarena_title = wp_strip_all_tags( get_the_title() );
$sportsarena_text  = rawurlencode( $sportsarena_title . ' ' . $sportsarena_url );
$sportsarena_links = array(
	'whatsapp' => array( 'WhatsApp', 'https://wa.me/?text=' . $sportsarena_text, '<path d="M12 3a9 9 0 0 0-7.8 13.5L3 21l4.6-1.2A9 9 0 1 0 12 3z" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/><path d="M8.6 8.2c.2-.5.5-.5.8-.5h.5c.2 0 .4 0 .6.5l.8 1.9c.1.2 0 .4-.1.6l-.5.6c-.1.1-.2.3 0 .5.4.7 1 1.4 1.7 1.9.5.4 1 .6 1.3.7.2.1.4 0 .5-.1l.6-.8c.2-.2.4-.2.6-.1l1.8.9c.2.1.4.2.4.4 0 .3-.1 1-.6 1.4-.5.5-1.3.8-2 .7-1.1-.1-2.6-.7-4-2-1.6-1.4-2.4-3-2.6-4-.2-.9.1-1.6.2-1.7z" fill="currentColor"/>' ),
	'facebook' => array( 'Facebook', 'https://www.facebook.com/sharer/sharer.php?u=' . rawurlencode( $sportsarena_url ), '<path d="M14 8h2.5V4.6H14c-2.3 0-3.8 1.6-3.8 4V11H8v3.4h2.2V21h3.4v-6.6h2.5l.4-3.4h-2.9V8.9c0-.6.3-.9.9-.9z" fill="currentColor"/>' ),
	'x'        => array( 'X', 'https://twitter.com/intent/tweet?url=' . rawurlencode( $sportsarena_url ) . '&text=' . rawurlencode( $sportsarena_title ), '<path d="M4 4h4.3l4 5.5L17 4h2.6l-6 7 6.6 9h-4.3l-4.3-5.9L6.6 20H4l6.5-7.6z" fill="currentColor"/>' ),
	'telegram' => array( 'Telegram', 'https://t.me/share/url?url=' . rawurlencode( $sportsarena_url ) . '&text=' . rawurlencode( $sportsarena_title ), '<path d="M20.5 4.5 3.6 11c-.9.4-.8 1.6.1 1.9l4.2 1.3 1.6 5c.2.7 1.1.9 1.6.3l2.3-2.4 4.4 3.2c.6.4 1.4.1 1.6-.6l2.6-12.8c.2-1-.7-1.8-1.5-1.4zM9.8 14l7.4-6.6-5.6 7.6-.3 2.7z" fill="currentColor"/>' ),
);
?>
<div class="sa-share" role="group" aria-label="<?php esc_attr_e( 'مشاركة', 'sportsarena-theme' ); ?>">
	<span class="sa-share__label"><?php esc_html_e( 'مشاركة:', 'sportsarena-theme' ); ?></span>
	<?php foreach ( $sportsarena_links as $sportsarena_key => $sportsarena_link ) : ?>
		<a class="sa-share__btn sa-share__btn--<?php echo esc_attr( $sportsarena_key ); ?>" href="<?php echo esc_url( $sportsarena_link[1] ); ?>" target="_blank" rel="noopener nofollow" title="<?php echo esc_attr( $sportsarena_link[0] ); ?>">
			<svg width="18" height="18" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><?php echo $sportsarena_link[2]; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Static SVG. ?></svg>
			<span class="screen-reader-text"><?php echo esc_html( $sportsarena_link[0] ); ?></span>
		</a>
	<?php endforeach; ?>
	<button type="button" class="sa-share__btn sa-share__btn--copy" data-sa-copy="<?php echo esc_url( $sportsarena_url ); ?>" data-sa-copied="<?php esc_attr_e( 'تم النسخ', 'sportsarena-theme' ); ?>" title="<?php esc_attr_e( 'نسخ الرابط', 'sportsarena-theme' ); ?>">
		<svg width="18" height="18" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M10 14a4 4 0 0 0 5.7 0l3-3a4 4 0 0 0-5.7-5.7l-1 1M14 10a4 4 0 0 0-5.7 0l-3 3a4 4 0 0 0 5.7 5.7l1-1" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
		<span class="sa-share__copy-text"><?php esc_html_e( 'نسخ الرابط', 'sportsarena-theme' ); ?></span>
	</button>
</div>
