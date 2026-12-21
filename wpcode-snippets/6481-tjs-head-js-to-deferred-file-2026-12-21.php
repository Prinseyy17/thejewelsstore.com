<?php
/*
 * TJS head scripts to one deferred file — 2026-12-21 (owner: "Do the small clean-ups"). Run Everywhere.
 * Four of our own add-on scripts were printed inline in the <head> of every page (about 17 KB), where the browser has
 * to read and run them before it can draw anything, and they were re-sent with every page:
 *   - the trust tools (window.__tjsTrustPatch), the phone-number/footer fixes (id tjs-fix-0912b-js),
 *   - the product search and filter runtime (id tjs-product-discovery-runtime), the category list ("Shop All" ...).
 * All four only start their work once the page has been read (DOMContentLoaded or later), so they can safely load as one
 * cached file with "defer": the browser fetches it in parallel, keeps it for a year, and runs it just before
 * DOMContentLoaded, in the same order. Each block is wrapped in try/catch so one failing add-on cannot stop the others.
 * Scripts that must run early (cookie banner hooks, currency guard, lazy-cards, Google tags, WooCommerce data) stay inline.
 * Needs snippet 6465 (it provides tjs_js_bundle_url); without it nothing changes.
 * MODE 'test': only with ?tjs_head_js=1. MODE 'on': every guest page. ?tjs_head_inline=1 always shows the old way.
 * Not applied in wp-admin, the Customizer, the Elementor editor preview, feeds or REST.
 * Undo: deactivate this snippet and purge the cache.
 */
if ( ! defined( 'TJS_HEAD_JS_MODE' ) ) {
	define( 'TJS_HEAD_JS_MODE', 'on' );
}

if ( ! function_exists( 'tjs_head_js_to_file' ) ) {
	function tjs_head_js_to_file( $html ) {
		if ( ! function_exists( 'tjs_js_bundle_url' ) || strlen( $html ) < 1000 || false === stripos( $html, '</html>' ) ) {
			return $html;
		}
		$head_end = stripos( $html, '</head>' );
		if ( false === $head_end ) {
			return $html;
		}
		$head = substr( $html, 0, $head_end );
		if ( ! preg_match_all( '#<script\b([^>]*)>(.*?)</script>#is', $head, $mm, PREG_SET_ORDER | PREG_OFFSET_CAPTURE ) ) {
			return $html;
		}
		$found = array();
		foreach ( $mm as $m ) {
			$attrs = $m[1][0];
			$js    = $m[2][0];
			if ( preg_match( '#\b(?:src|type)\s*=#i', $attrs ) || false !== strpos( $js, 'currentScript' ) || false !== strpos( $js, 'document.write' ) ) {
				continue;
			}
			$id  = preg_match( '#\bid=["\']([^"\']+)#i', $attrs, $im ) ? $im[1] : '';
			$hit = ( 'tjs-fix-0912b-js' === $id || 'tjs-product-discovery-runtime' === $id )
				|| ( '' === $id && false !== strpos( $js, 'window.__tjsTrustPatch' ) )
				|| ( '' === $id && preg_match( '#^\s*\(\(\)\s*=>\s*\{\s*const categories\s*=\s*\[\s*\[\'Shop All\'#', $js ) );
			if ( $hit ) {
				$found[] = array( 'off' => $m[0][1], 'len' => strlen( $m[0][0] ), 'js' => $js );
			}
		}
		if ( ! $found ) {
			return $html;
		}
		$parts = array();
		foreach ( $found as $t ) {
			$c = trim( $t['js'] );
			if ( ';' !== substr( $c, -1 ) ) {
				$c .= ';';
			}
			$parts[] = 'try{' . $c . '}catch(e){window.console&&console.error(e)}';
		}
		$made = 0;
		$url  = tjs_js_bundle_url( "/* TJS head add-ons, deferred */\n" . implode( "\n", $parts ), $made );
		if ( ! $url ) {
			return $html;
		}
		for ( $k = count( $found ) - 1; $k >= 0; $k-- ) {
			$t    = $found[ $k ];
			$rep  = 0 === $k ? '<script src="' . esc_url( $url ) . '" defer data-tjs-head-blocks="' . count( $found ) . '"></script>' : '';
			$html = substr_replace( $html, $rep, $t['off'], $t['len'] );
		}
		return $html;
	}
}

add_action( 'template_redirect', function () {
	if ( is_admin() || is_feed() || is_embed() || is_customize_preview() || isset( $_GET['elementor-preview'] ) || isset( $_GET['tjs_head_inline'] ) || ( defined( 'REST_REQUEST' ) && REST_REQUEST ) ) {
		return;
	}
	if ( 'on' !== TJS_HEAD_JS_MODE && ! isset( $_GET['tjs_head_js'] ) ) {
		return;
	}
	ob_start( 'tjs_head_js_to_file' );
}, -99989 );
