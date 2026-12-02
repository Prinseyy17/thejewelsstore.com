<?php
/**
 * TJS Logo Image Sizes — 2026-11-11
 *
 * The theme prints the logo four times (desktop, mobile, light/home and menu-drawer) from the 2172px file, with
 * sizes="(max-width: 2172px) 100vw, 2172px", so browsers fetched the 1536px or full file (57–127 KB) for a logo
 * shown about 120–320px wide. This gives all four the same, realistic "sizes", so browsers pick the 300px or 600px
 * file from the existing srcset (6–14 KB), and one file serves all four.
 *
 * WPCode: PHP snippet, Auto Insert, Frontend Only. (Omit the opening PHP tag when pasting.)
 * Works together with the edits to snippet 4891 on the same day (see the audit notes). Undo: deactivate this snippet.
 */
add_filter( 'wp_get_attachment_image_attributes', function ( $attr ) {
	$logo_ids = array( 'rt-site-logo', 'rt-mobile-logo', 'rt-light-logo', 'rt-canva-light-logo' );
	if ( isset( $attr['id'] ) && in_array( $attr['id'], $logo_ids, true ) && ! empty( $attr['srcset'] ) ) {
		$attr['sizes'] = '(max-width: 767px) 200px, 300px';
	}
	return $attr;
}, 20 );
