/**
 * TJS Inline CSS to Cached Files — 2026-11-13, v2 2026-11-16 (WPCode PHP snippet, Run Everywhere).
 * Our site-wide style fixes (WPCode CSS snippets, Customizer "Additional CSS", tjs-* blocks) were printed inline in every
 * page: about 350 KB raw / 63 KB compressed per page view, re-sent on every page and stored in every cached page.
 * This moves them into files the browser keeps for a year (SiteGround serves /wp-content/uploads with max-age=31536000).
 * - In <head>: each unbroken run of inline <style> blocks that contains our blocks is combined into ONE file, placed at the
 *   position of the run's first block, in the original order. A run is broken by any other stylesheet (<link>), a block
 *   with a media attribute, relative url() or @charset, or a block starting with @import (only valid at the top of a file).
 *   Since no other stylesheet sits inside a run, the cascade order is unchanged. Moved blocks with an id leave an empty
 *   <style id="…"> placeholder so getElementById() still finds them.
 * - In <body>: each of our blocks (1 KB or more) becomes its own file at the same position (scripts there may measure layout).
 * - File names are a hash of the content: editing a snippet produces a new file automatically; old files are never
 *   changed, so cached pages always point at the CSS they were built with.
 * - Plugin/theme blocks are never the reason a file is made, and anything inside <script> is left alone.
 * - If a file cannot be written, the blocks stay inline. At most 20 new files per request, 400 in total.
 * - Not applied in wp-admin, the Customizer, the Elementor editor preview, feeds, REST, or with ?tjs_inline_css=1 (testing).
 * Files: wp-content/uploads/tjs-css/. Undo: deactivate this snippet (pages go back to inline CSS) and purge the cache.
 */
if ( ! defined( 'TJS_CSS_FILE_PATHS' ) ) {
	define( 'TJS_CSS_FILE_PATHS', serialize( null ) ); /* 2026-11-16 v2: all pages (tested first on /about-us/). */
}

if ( ! function_exists( 'tjs_css_file_url' ) ) {
	function tjs_css_file_url( $css, &$made ) {
		static $base = null;
		if ( null === $base ) {
			$up = wp_get_upload_dir();
			if ( ! empty( $up['error'] ) ) {
				$base = false;
			} else {
				$dir = trailingslashit( $up['basedir'] ) . 'tjs-css';
				$base = ( is_dir( $dir ) || wp_mkdir_p( $dir ) ) ? array( $dir, set_url_scheme( trailingslashit( $up['baseurl'] ) . 'tjs-css', 'https' ) ) : false;
			}
		}
		if ( ! $base ) {
			return false;
		}
		$hash = substr( md5( $css ), 0, 16 );
		$file = $base[0] . '/' . $hash . '.css';
		if ( ! file_exists( $file ) ) {
			if ( $made >= 20 ) {
				return false;
			}
			$existing = glob( $base[0] . '/*.css' );
			if ( is_array( $existing ) && count( $existing ) >= 400 ) {
				return false;
			}
			$tmp = $file . '.' . wp_generate_password( 8, false, false ) . '.tmp';
			if ( false === @file_put_contents( $tmp, '@charset "UTF-8";' . "\n" . $css, LOCK_EX ) || ! @rename( $tmp, $file ) ) {
				@unlink( $tmp );
				return false;
			}
			$made++;
		}
		return $base[1] . '/' . $hash . '.css';
	}

	function tjs_css_to_files( $html ) {
		if ( strlen( $html ) < 1000 || false === stripos( $html, '<style' ) || false === stripos( $html, '</html>' ) ) {
			return $html;
		}
		/* 2026-11-16 v3: the homepage CSS (Elementor HTML widget edb08e7, <style id="tjs-homepage-css">) sat in the body AFTER the
		   hero, so the hero was first drawn without its layout rules and then jumped (layout shift 0.22–0.35). No other stylesheet
		   sits between </head> and that block, so moving it to the end of <head> keeps its order among parsed stylesheets.
		   ?tjs_nomove=1 keeps the old placement (for testing). */
		if ( ! isset( $_GET['tjs_nomove'] ) && function_exists( 'is_front_page' ) && is_front_page() && preg_match( '#<style id="tjs-homepage-css">.*?</style>#is', $html, $hm, PREG_OFFSET_CAPTURE ) ) {
			$head_end = stripos( $html, '</head>' );
			if ( false !== $head_end && $hm[0][1] > $head_end ) {
				$html = substr_replace( $html, '', $hm[0][1], strlen( $hm[0][0] ) );
				$html = substr_replace( $html, $hm[0][0], $head_end, 0 );
			}
		}
		/* 2026-11-16 v4: Elementor prints the CSS of templates rendered after <head> (e.g. post-486 shop template, post-3019
		   footer, post-434 product template) as <link>s near the END of the body, so content above them was drawn without
		   their rules and then jumped (shop desktop: section padding 60px arrived late, layout shift ~0.2). Move those links,
		   in order, to the end of <head>. ?tjs_nomove=1 keeps the old placement (for testing). */
		/* 2026-11-17 v5: generalised — every stylesheet still in the body (Elementor template/widget CSS, WooCurrency CSS,
		   small inline blocks, our late files such as tjs-site-consistency-repair whose #content padding arrived ~7 s late
		   on product pages) moves, in its original order, to the end of <head>. Their order relative to each other and to the
		   head stylesheets is unchanged. Anything inside <script> or <noscript> is left alone. */
		if ( ! isset( $_GET['tjs_nomove'] ) ) {
			$head_end = stripos( $html, '</head>' );
			if ( false !== $head_end && preg_match_all( '#<script\b[^>]*>.*?</script>|<noscript\b[^>]*>.*?</noscript>|<link\b[^>]*>|<style\b[^>]*>.*?</style>#is', $html, $lm, PREG_OFFSET_CAPTURE, $head_end ) ) {
				$move = array();
				foreach ( $lm[0] as $l ) {
					if ( 0 === stripos( $l[0], '<style' ) || ( 0 === stripos( $l[0], '<link' ) && preg_match( '#\brel\s*=\s*["\']?stylesheet\b#i', $l[0] ) ) ) {
						$move[] = $l;
					}
				}
				if ( $move ) {
					$moved = '';
					foreach ( array_reverse( $move ) as $l ) {
						$html  = substr_replace( $html, '', $l[1], strlen( $l[0] ) );
						$moved = $l[0] . $moved;
					}
					$head_end = stripos( $html, '</head>' );
					$html     = substr_replace( $html, $moved, $head_end, 0 );
				}
			}
		}
		if ( ! preg_match_all( '#<script\b[^>]*>.*?</script>|<noscript\b[^>]*>.*?</noscript>|<style\b([^>]*)>(.*?)</style>|<link\b[^>]*>|</head>#is', $html, $mm, PREG_SET_ORDER | PREG_OFFSET_CAPTURE ) ) {
			return $html;
		}
		$tokens = array();
		$in_head = true;
		foreach ( $mm as $m ) {
			$raw = $m[0][0];
			$off = $m[0][1];
			if ( 0 === stripos( $raw, '<script' ) ) {
				continue;
			}
			if ( 0 === stripos( $raw, '<noscript' ) ) {
				$tokens[] = array( 't' => 'link', 'head' => $in_head, 'off' => $off, 'len' => strlen( $raw ) ); /* breaks a run; never touched */
				continue;
			}
			if ( 0 === stripos( $raw, '</head' ) ) {
				$in_head = false;
				continue;
			}
			if ( 0 === stripos( $raw, '<link' ) ) {
				if ( preg_match( '#\brel\s*=\s*["\']?[^"\'>]*\bstylesheet\b#i', $raw ) ) {
					$tokens[] = array( 't' => 'link', 'head' => $in_head, 'off' => $off, 'len' => strlen( $raw ) );
				}
				continue;
			}
			$attrs = $m[1][0];
			$css   = $m[2][0];
			$id    = preg_match( '#\bid=["\']([^"\']+)#i', $attrs, $im ) ? $im[1] : '';
			$ours  = ( '' === $id && false !== stripos( $attrs, 'wpcode-css-snippet' ) ) || 0 === strpos( $id, 'tjs-' ) || 'wp-custom-css' === $id;
			$ok    = ! preg_match( '#\bmedia\s*=#i', $attrs ) && ! preg_match( '#url\(\s*(?![\'"]?(?:data:|https?:|/|\#))#i', $css ) && false === stripos( $css, '@charset' );
			$tokens[] = array(
				't'      => 'style',
				'head'   => $in_head,
				'off'    => $off,
				'len'    => strlen( $raw ),
				'id'     => $id,
				'css'    => $css,
				'ok'     => $ok,
				'big'    => $ours && $ok && strlen( $css ) >= 1024,
				'import' => (bool) preg_match( '#^\s*(?:/\*.*?\*/\s*)*@import#is', $css ),
			);
		}
		// Build groups.
		$groups = array();
		$cur    = array();
		$close  = function () use ( &$cur, &$groups ) {
			$last = -1;
			foreach ( $cur as $k => $t ) {
				if ( $t['big'] ) {
					$last = $k;
				}
			}
			if ( $last >= 0 ) {
				$groups[] = array_slice( $cur, 0, $last + 1 );
			}
			$cur = array();
		};
		foreach ( $tokens as $t ) {
			if ( ! $t['head'] ) {
				$close();
				if ( 'style' === $t['t'] && $t['big'] ) {
					$groups[] = array( $t );
				}
				continue;
			}
			if ( 'link' === $t['t'] || ! $t['ok'] ) {
				$close();
				continue;
			}
			if ( $cur && $t['import'] ) {
				$close();
			}
			if ( ! $cur && ! $t['big'] ) {
				continue;
			}
			$cur[] = $t;
		}
		$close();
		if ( ! $groups ) {
			return $html;
		}
		// Replacements (applied from the end so offsets stay valid).
		$made = 0;
		$reps = array();
		foreach ( $groups as $g ) {
			$css = '';
			foreach ( $g as $k => $t ) {
				$css .= ( $k ? "\n" : '' ) . $t['css'];
			}
			$url = tjs_css_file_url( $css, $made );
			if ( ! $url ) {
				continue;
			}
			foreach ( $g as $k => $t ) {
				if ( 0 === $k ) {
					$rep = '<link rel="stylesheet"' . ( '' !== $t['id'] ? ' id="' . esc_attr( $t['id'] ) . '"' : '' ) . ' href="' . esc_url( $url ) . '" data-tjs-inline-bytes="' . strlen( $css ) . '" data-tjs-blocks="' . count( $g ) . '">';
				} else {
					$rep = '' !== $t['id'] ? '<style id="' . esc_attr( $t['id'] ) . '" data-tjs-moved="1"></style>' : '';
				}
				$reps[] = array( $t['off'], $t['len'], $rep );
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
	if ( is_admin() || is_feed() || is_embed() || is_customize_preview() || isset( $_GET['elementor-preview'] ) || isset( $_GET['tjs_inline_css'] ) || ( defined( 'REST_REQUEST' ) && REST_REQUEST ) ) {
		return;
	}
	$paths = unserialize( TJS_CSS_FILE_PATHS );
	if ( is_array( $paths ) ) {
		$path = trailingslashit( (string) wp_parse_url( isset( $_SERVER['REQUEST_URI'] ) ? wp_unslash( $_SERVER['REQUEST_URI'] ) : '', PHP_URL_PATH ) );
		if ( ! in_array( $path, $paths, true ) ) {
			return;
		}
	}
	ob_start( 'tjs_css_to_files' );
}, -100000 );
