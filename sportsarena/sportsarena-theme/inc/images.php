<?php
/**
 * Images: WebP generation for uploads, lazy loading with explicit sizes.
 *
 * WordPress already adds width/height and loading="lazy" to content and
 * attachment images; the helpers below keep the same behaviour for theme
 * cards and make the first (LCP) image eager with fetchpriority="high".
 *
 * @package SportsArena\Theme
 */

defined( 'ABSPATH' ) || exit;

/**
 * Generate WebP sub-sizes for JPEG/PNG uploads when the server supports it.
 *
 * @param array $formats Output formats.
 * @return array
 */
function sportsarena_theme_webp_output( $formats ) {
	if ( wp_image_editor_supports( array( 'mime_type' => 'image/webp' ) ) ) {
		$formats['image/jpeg'] = 'image/webp';
		$formats['image/png']  = 'image/webp';
	}
	return $formats;
}
add_filter( 'image_editor_output_format', 'sportsarena_theme_webp_output' );

/**
 * Card image: the featured image, or an automatic one (see
 * sportsarena_theme_auto_image()) with the same fixed dimensions.
 *
 * @param int    $post_id Post ID.
 * @param string $size    Image size.
 * @param bool   $eager   Load eagerly (above the fold / LCP).
 * @return string
 */
function sportsarena_theme_card_image( $post_id, $size = 'sportsarena-card', $eager = false ) {
	if ( has_post_thumbnail( $post_id ) ) {
		$attrs = array(
			'class'    => 'sa-card__img',
			'loading'  => $eager ? 'eager' : 'lazy',
			'decoding' => 'async',
		);
		if ( $eager ) {
			$attrs['fetchpriority'] = 'high';
		}
		return get_the_post_thumbnail( $post_id, $size, $attrs );
	}
	return sportsarena_theme_auto_image( $post_id );
}

/**
 * Automatic image for a news post without a featured image: the site
 * colours, the logos of up to two linked teams (logos only appear when the
 * plugin setting allows them, otherwise a neutral shield) or the sport icon,
 * and the section name.
 *
 * @param int $post_id Post ID.
 * @return string
 */
function sportsarena_theme_auto_image( $post_id ) {
	$teams = array_slice( array_filter( array_map( 'intval', (array) get_post_meta( $post_id, '_sa_team_id' ) ) ), 0, 2 );
	$sport = get_the_terms( $post_id, 'sport' );
	$slug  = $sport && ! is_wp_error( $sport ) ? $sport[0]->slug : 'football';
	$cats  = get_the_category( $post_id );
	$tag   = $cats ? $cats[0]->name : ( $sport && ! is_wp_error( $sport ) ? $sport[0]->name : '' );

	$art = '';
	if ( $teams && function_exists( 'sportsarena_team_logo' ) ) {
		foreach ( $teams as $i => $team ) {
			if ( $i ) {
				$art .= '<span class="sa-auto__vs">VS</span>';
			}
			$art .= '<span class="sa-auto__logo">' . sportsarena_team_logo( $team, 56 ) . '</span>';
		}
	} else {
		$art = '<span class="sa-auto__sport">' . sportsarena_theme_sport_icon( $slug, 48 ) . '</span>';
	}
	return '<span class="sa-card__img sa-auto" aria-hidden="true"><span class="sa-auto__art">' . $art . '</span>'
		. ( '' !== $tag ? '<span class="sa-auto__tag">' . esc_html( $tag ) . '</span>' : '' ) . '</span>';
}
