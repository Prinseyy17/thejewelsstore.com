<?php
/*
 * TJS inline scripts to cached files — 2026-12-18 (owner: "Start the script bundling"). Run Everywhere.
 * Our own small add-on scripts (WPCode/tjs-* blocks) were printed inline in every page: about 85-125 KB per page view,
 * re-sent with every page. This moves them into files the browser keeps for a year (uploads are served with
 * max-age=31536000), so the next page a visitor opens reuses them instead of downloading them again.
 * - Only our blocks in the <body> move (never <head>, never plugin/theme scripts, never JSON/config data).
 * - A block moves only if it is a self-contained function (an IIFE), so nothing it defines leaks or goes missing,
 *   it is 600 bytes or more, contains no '{"' data, and does not use document.currentScript or document.write.
 * - Each unbroken run of such blocks becomes ONE file, loaded at the position of the run as a normal (not deferred)
 *   script, so the order and timing of everything else stay the same. Each block is wrapped in try/catch so one
 *   failing add-on cannot stop the others (as when they were separate inline blocks).
 * - File names are a hash of the content: an edited snippet makes a new file; old files are never changed.
 *   If a file cannot be written the blocks stay inline. At most 30 new files per request, 300 in total.
 * - Not applied in wp-admin, the Customizer, the Elementor editor preview, feeds, REST, or with ?tjs_inline_js=1 (testing).
 * Files: wp-content/uploads/tjs-js/b-<hash>.js. Undo: deactivate this snippet and purge the cache.
 */
if ( ! function_exists( 'tjs_js_bundle_url' ) ) {
	function tjs_js_bundle_url( $code, &$made ) {
		static $base = null;
		if ( null === $base ) {
			$up = wp_get_upload_dir();
			if ( ! empty( $up['error'] ) ) {
				$base = false;
			} else {
				$dir  = trailingslashit( $up['basedir'] ) . 'tjs-js';
				$base = ( is_dir( $dir ) || wp_mkdir_p( $dir ) ) ? array( $dir, set_url_scheme( trailingslashit( $up['baseurl'] ) . 'tjs-js', 'https' ) ) : false;
			}
		}
		if ( ! $base ) {
			return false;
		}
		$hash = substr( md5( $code ), 0, 16 );
		$file = $base[0] . '/b-' . $hash . '.js';
		if ( ! file_exists( $file ) ) {
			if ( $made >= 30 ) {
				return false;
			}
			$existing = glob( $base[0] . '/b-*.js' );
			if ( is_array( $existing ) && count( $existing ) >= 300 ) {
				return false;
			}
			$tmp = $file . '.' . wp_generate_password( 8, false, false ) . '.tmp';
			if ( false === @file_put_contents( $tmp, $code, LOCK_EX ) || ! @rename( $tmp, $file ) ) {
				@unlink( $tmp );
				return false;
			}
			$made++;
		}
		return $base[1] . '/b-' . $hash . '.js';
	}

	function tjs_js_to_files( $html ) {
		if ( strlen( $html ) < 1000 || false === stripos( $html, '</html>' ) ) {
			return $html;
		}
		$head_end = stripos( $html, '</head>' );
		if ( false === $head_end || ! preg_match_all( '#<script\b([^>]*)>(.*?)</script>#is', $html, $mm, PREG_SET_ORDER | PREG_OFFSET_CAPTURE, $head_end ) ) {
			return $html;
		}
		$groups = array();
		$cur    = array();
		foreach ( $mm as $m ) {
			$attrs = $m[1][0];
			$js    = $m[2][0];
			$id    = preg_match( '#\bid=["\']([^"\']+)#i', $attrs, $im ) ? $im[1] : '';
			$ours  = 0 === strpos( $id, 'tjs' )
				|| preg_match( '#^\s*(?:/\*.*?\*/\s*)?\(\s*function\s*\([^)]*\)\s*\{\s*(?:[\'"]use strict[\'"])?;?\s*(?:if\s*\(\s*window\.__tjs|var\s+\w+\s*=\s*window\.tjs)#s', $js )
				|| preg_match( '#^\s*/\*\s*TJS#', $js );
			$iife  = preg_match( '#^\s*(?:/\*.*?\*/\s*)?[(!]\s*function\b.*\}\s*\)?\s*\(\s*(?:jQuery|window\.jQuery)?\s*\)\s*\)?\s*;?\s*$#s', $js );
			$ok    = $ours && $iife && ! preg_match( '#\b(?:src|type)\s*=#i', $attrs ) && strlen( $js ) >= 600
				&& false === strpos( $js, '{"' ) && false === strpos( $js, 'currentScript' ) && false === strpos( $js, 'document.write' );
			if ( $ok ) {
				$cur[] = array( 'off' => $m[0][1], 'len' => strlen( $m[0][0] ), 'js' => $js );
			} elseif ( $cur ) {
				$groups[] = $cur;
				$cur      = array();
			}
		}
		if ( $cur ) {
			$groups[] = $cur;
		}
		if ( ! $groups ) {
			return $html;
		}
		$made = 0;
		$reps = array();
		foreach ( $groups as $g ) {
			$parts = array();
			foreach ( $g as $t ) {
				$c = rtrim( trim( $t['js'] ) );
				if ( ';' !== substr( $c, -1 ) ) {
					$c .= ';';
				}
				$parts[] = 'try{' . $c . '}catch(e){window.console&&console.error(e)}';
			}
			$url = tjs_js_bundle_url( implode( "\n", $parts ), $made );
			if ( ! $url ) {
				continue;
			}
			foreach ( $g as $k => $t ) {
				$reps[] = array( $t['off'], $t['len'], 0 === $k ? '<script src="' . esc_url( $url ) . '" data-tjs-blocks="' . count( $g ) . '"></script>' : '' );
			}
		}
		usort( $reps, function ( $a, $b ) {
			return $b[0] - $a[0];
		} );
		foreach ( $reps as $r ) {
			$html = substr_replace( $html, $r[2], $r[0], $r[1] );
		}
		return $html;
	}
}

add_action( 'template_redirect', function () {
	if ( is_admin() || is_feed() || is_embed() || is_customize_preview() || isset( $_GET['elementor-preview'] ) || isset( $_GET['tjs_inline_js'] ) || ( defined( 'REST_REQUEST' ) && REST_REQUEST ) ) {
		return;
	}
	ob_start( 'tjs_js_to_files' );
}, -99990 );
