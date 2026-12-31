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
 * - 2026-12-31: files no page has used for 3 days are removed daily, and when the limit is reached (see tjs_css_tidy).
 * - Not applied in wp-admin, the Customizer, the Elementor editor preview, feeds, REST, or with ?tjs_inline_css=1 (testing).
 * Files: wp-content/uploads/tjs-css/. Undo: deactivate this snippet (pages go back to inline CSS) and purge the cache.
 */
if ( ! defined( 'TJS_CSS_FILE_PATHS' ) ) {
	define( 'TJS_CSS_FILE_PATHS', serialize( null ) ); /* 2026-11-16 v2: all pages (tested first on /about-us/). */
}

/* 2026-12-31 (owner: "Fix the speed"): the folder had filled up to the 400-file limit, so every page carried its styles inline.
   A file is marked as used (touched) at most once a day when a page needs it; files unused for 3 days are removed.
   Stored pages live 12 hours at most, so none can point at a removed file, and a file that is needed again is simply remade.
   Only names this snippet makes (16 hex characters) are looked at.
   Admin check: admin-ajax.php?action=tjs_css_tidy with a REST nonce lists the files; a POST with do=1 removes the unused ones. */
if ( ! function_exists( 'tjs_css_tidy' ) ) {
	function tjs_css_tidy( $days = 3, $delete = true ) {
		$up  = wp_get_upload_dir();
		$out = array( 'files' => array(), 'old' => 0, 'old_kb' => 0, 'removed' => 0, 'failed' => 0 );
		if ( ! empty( $up['error'] ) ) {
			return $out;
		}
		$cut = time() - max( 2, (int) $days ) * DAY_IN_SECONDS;
		foreach ( (array) glob( trailingslashit( $up['basedir'] ) . 'tjs-css/*.css' ) as $f ) {
			$name = basename( $f );
			if ( ! preg_match( '/^[0-9a-f]{16}\.css$/', $name ) || is_link( $f ) ) {
				continue;
			}
			clearstatcache( true, $f );
			$t = (int) @filemtime( $f );
			$b = (int) @filesize( $f );
			$out['files'][] = array( $name, $t, $b );
			if ( ! $t || $t >= $cut ) {
				continue;
			}
			$out['old']++;
			$out['old_kb'] += (int) round( $b / 1024 );
			if ( $delete ) {
				$out[ @unlink( $f ) ? 'removed' : 'failed' ]++;
			}
		}
		return $out;
	}
	add_action( 'tjs_css_tidy_daily', function () {
		tjs_css_tidy( 3 );
	} );
	add_action( 'init', function () {
		if ( ! wp_next_scheduled( 'tjs_css_tidy_daily' ) ) {
			wp_schedule_event( time() + DAY_IN_SECONDS, 'daily', 'tjs_css_tidy_daily' );
		}
	} );
	add_action( 'wp_ajax_tjs_css_tidy', function () {
		if ( ! current_user_can( 'manage_options' ) || ! check_ajax_referer( 'wp_rest', '_wpnonce', false ) ) {
			wp_send_json_error( null, 403 );
		}
		$do = 'POST' === $_SERVER['REQUEST_METHOD'] && isset( $_POST['do'] ) && '1' === $_POST['do'];
		wp_send_json_success( tjs_css_tidy( 3, $do ) );
	} );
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
				if ( ! get_transient( 'tjs_css_tidied' ) ) {
					set_transient( 'tjs_css_tidied', 1, HOUR_IN_SECONDS );
					if ( ! wp_next_scheduled( 'tjs_css_tidy_daily', array( 'full' ) ) ) {
						wp_schedule_single_event( time(), 'tjs_css_tidy_daily', array( 'full' ) );
					}
				}
				return false;
			}
			$tmp = $file . '.' . wp_generate_password( 8, false, false ) . '.tmp';
			if ( false === @file_put_contents( $tmp, '@charset "UTF-8";' . "\n" . $css, LOCK_EX ) || ! @rename( $tmp, $file ) ) {
				@unlink( $tmp );
				return false;
			}
			$made++;
		} elseif ( (int) @filemtime( $file ) < time() - DAY_IN_SECONDS ) {
			@touch( $file );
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
			$url = tjs_css_file_url( tjs_css_slim_on() ? tjs_css_slim( $css ) : $css, $made );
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

/* 2026-12-04 (owner: "Do 1, 2, and 3": tidy our style fixes). Before a combined file is written: comments are removed,
   spacing is squeezed, and selectors naming page parts that no longer exist anywhere on the site are dropped (35 old
   Elementor element ids and menu item 4622, checked against a full content export on 4 Dec that includes private, draft
   and binned posts). Text in quotes is never changed. Rules for the private old "Home Page" (page 1317) are kept.
   Tested offline first: the browser reads the result as exactly the same rules minus those selectors.
   Files get new names (a name is a hash of the content); old files stay for pages cached before the change.
   ?tjs_css_full=1 builds the files as before (for testing). Undo: make tjs_css_slim_on() return false and purge the cache. */
if ( ! function_exists( 'tjs_css_slim' ) ) {
	function tjs_css_slim_on() {
		return ! isset( $_GET['tjs_css_full'] );
	}
	function tjs_css_split_top( $sel ) {
		$out = array();
		$d   = 0;
		$st  = 0;
		$n   = strlen( $sel );
		for ( $i = 0; $i < $n; $i++ ) {
			$c = $sel[ $i ];
			if ( '(' === $c || '[' === $c ) {
				$d++;
			} elseif ( ')' === $c || ']' === $c ) {
				$d--;
			} elseif ( ',' === $c && 0 === $d ) {
				$out[] = substr( $sel, $st, $i - $st );
				$st    = $i + 1;
			}
		}
		$out[] = substr( $sel, $st );
		return $out;
	}
	function tjs_css_prune_list( $s, $re ) {
		$out = '';
		$i   = 0;
		$n   = strlen( $s );
		while ( $i < $n ) {
			$o = strpos( $s, '{', $i );
			if ( false === $o ) {
				$out .= substr( $s, $i );
				break;
			}
			$semi = strpos( $s, ';', $i );
			$cl   = strpos( $s, '}', $i );
			if ( false !== $cl && $cl < $o ) {
				$out .= substr( $s, $i, $cl - $i + 1 );
				$i    = $cl + 1;
				continue;
			}
			if ( false !== $semi && $semi < $o ) {
				$out .= substr( $s, $i, $semi - $i + 1 );
				$i    = $semi + 1;
				continue;
			}
			$d = 0;
			for ( $j = $o; $j < $n; $j++ ) {
				if ( '{' === $s[ $j ] ) {
					$d++;
				} elseif ( '}' === $s[ $j ] ) {
					$d--;
					if ( 0 === $d ) {
						break;
					}
				}
			}
			if ( $j >= $n ) {
				$out .= substr( $s, $i );
				break;
			}
			$pre  = substr( $s, $i, $o - $i );
			$body = substr( $s, $o + 1, $j - $o - 1 );
			$i    = $j + 1;
			$tp   = ltrim( $pre );
			if ( '' !== $tp && '@' === $tp[0] ) {
				if ( preg_match( '#^@(media|supports|container|layer|document)\b#i', $tp ) ) {
					$inner = tjs_css_prune_list( $body, $re );
					if ( '' === trim( $inner ) ) {
						continue;
					}
					$out .= $pre . '{' . $inner . '}';
				} else {
					$out .= $pre . '{' . $body . '}';
				}
				continue;
			}
			$parts = tjs_css_split_top( $pre );
			$kept  = array();
			foreach ( $parts as $p ) {
				if ( ! preg_match( $re, $p ) ) {
					$kept[] = $p;
				}
			}
			if ( ! $kept ) {
				continue;
			}
			$out .= ( count( $kept ) === count( $parts ) ? $pre : implode( ',', $kept ) ) . '{' . $body . '}';
		}
		return $out;
	}
	function tjs_css_slim( $css ) {
		$keep = array();
		$s    = preg_replace_callback( '#"(?:[^"\\\\\n]|\\\\.)*"|\'(?:[^\'\\\\\n]|\\\\.)*\'|/\*.*?\*/#s', function ( $m ) use ( &$keep ) {
			if ( '/' === $m[0][0] ) {
				return ' ';
			}
			$keep[] = $m[0];
			return "\x01" . ( count( $keep ) - 1 ) . "\x02";
		}, $css );
		if ( null === $s || false !== strpos( $s, '/*' ) || false !== strpos( $css, "\x01" ) ) {
			return $css;
		}
		$s = preg_replace( '#\s+#', ' ', $s );
		$s = preg_replace( '#\s*([{};,>])\s*#', '$1', $s );
		$s = preg_replace( '#:\s+#', ':', $s );
		$s = preg_replace( '#\s+!important#i', '!important', $s );
		$s = str_replace( ';}', '}', $s );
		$s = tjs_css_prune_list( $s, '#[.\#](?:elementor-element-(?:0aa3ed2|0b79726|21a6551|25a7fff|2a44b52|2d30709|373ef39|39164ff|3e086e8|429f668|512c31e|56c977b|58029a0|6711beb|67451d9|7a8339d|7ec6755|8d8bdd4|9c36918|9c7e456|a0b2fe4|b2c0878|b613e1a|b87419f|cb9daad|ceb4cb8|ceba158|cf56a9f|dad6026|ddc5051|e55e355|e59f1c6|f84f1fc|fb8e05b|fbc5930)|menu-item-4622)(?![\w-])#' );
		$s = preg_replace_callback( "#\x01(\\d+)\x02#", function ( $m ) use ( $keep ) {
			return $keep[ (int) $m[1] ];
		}, $s );
		$s = trim( (string) $s );
		return '' === $s ? $css : $s;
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
