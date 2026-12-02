/**
 * TJS UK Spelling — 2026-11-19 (WPCode PHP snippet, Run Everywhere; front end only).
 * Owner chose "Jewellery (UK)". Rewrites jewelry → jewellery and jeweler(s) → jeweller(s) (keeping UPPER / Title / lower case)
 * in what visitors read: text between tags (including <title>), the alt / title / aria-label / placeholder / data-tooltip
 * attributes, description / title meta tags, and name / description / headline values in JSON-LD.
 * Never touched: URLs and every other attribute (href, src, srcset, class, id, data-*), <script> (other than JSON-LD),
 * <style>, <textarea>, HTML comments, feeds, REST/AJAX responses, wp-admin.
 * Sources that travel elsewhere (tagline, category names/descriptions, product descriptions for the Google feed, blog posts)
 * were changed directly the same day; this catches the rest (Elementor templates, theme/plugin strings, scripts' HTML).
 * Runs on 'wp' at priority -100000 so its buffer is the outermost and sees the final page (snippet location: Run Everywhere).
 * Test switch while TJS_UK_SPELLING_MODE is 'test': ?tjs_uk=1 (admins). ?tjs_nouk=1 skips it. Undo: deactivate.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
if ( ! defined( 'TJS_UK_SPELLING_MODE' ) ) {
	define( 'TJS_UK_SPELLING_MODE', 'live' ); /* 'test' | 'live' — live since 19 Nov after admin tests */
}

if ( ! function_exists( 'tjs_uk_word' ) ) {
	function tjs_uk_word( $s ) {
		return preg_replace_callback( '/\b(jewel)(ry|ers|er)\b/i', function ( $m ) {
			$whole = $m[0];
			$map   = array( 'ry' => 'lery', 'er' => 'ler', 'ers' => 'lers' );
			$suf   = $map[ strtolower( $m[2] ) ];
			if ( strtoupper( $whole ) === $whole ) {
				return strtoupper( $m[1] . $suf );
			}
			return $m[1] . ( ctype_upper( $m[2][0] ) ? ucfirst( $suf ) : $suf );
		}, $s );
	}

	function tjs_uk_html( $html ) {
		if ( ! is_string( $html ) || false === stripos( $html, 'jewel' ) || false === stripos( $html, '<html' ) ) {
			return $html;
		}
		$parts = preg_split( '#(<script\b[^>]*>.*?</script>|<style\b[^>]*>.*?</style>|<textarea\b[^>]*>.*?</textarea>|<!--.*?-->|<[^>]+>)#is', $html, -1, PREG_SPLIT_DELIM_CAPTURE );
		if ( ! is_array( $parts ) ) {
			return $html;
		}
		foreach ( $parts as $i => $p ) {
			if ( '' === $p || false === stripos( $p, 'jewel' ) ) {
				continue;
			}
			if ( '<' !== $p[0] ) { /* text */
				$parts[ $i ] = tjs_uk_word( $p );
				continue;
			}
			if ( 0 === stripos( $p, '<script' ) ) {
				if ( preg_match( '#^<script[^>]*type=["\']application/ld\+json["\']#i', $p ) ) {
					$parts[ $i ] = preg_replace_callback( '#("(?:name|description|headline|alternateName|caption)"\s*:\s*")((?:[^"\\\\]|\\\\.)*)(")#', function ( $m ) {
						return $m[1] . tjs_uk_word( $m[2] ) . $m[3];
					}, $p );
				}
				continue;
			}
			if ( 0 === stripos( $p, '<style' ) || 0 === stripos( $p, '<textarea' ) || 0 === strpos( $p, '<!--' ) ) {
				continue;
			}
			/* a tag: only readable attributes */
			$p = preg_replace_callback( '#\s(alt|title|aria-label|placeholder|data-tooltip|data-original-title)=(["\'])(.*?)\2#is', function ( $m ) {
				return ' ' . $m[1] . '=' . $m[2] . tjs_uk_word( $m[3] ) . $m[2];
			}, $p );
			if ( 0 === stripos( $p, '<meta' ) && preg_match( '#\s(?:name|property)=["\'](?:description|og:title|og:description|og:site_name|twitter:title|twitter:description)["\']#i', $p ) ) {
				$p = preg_replace_callback( '#\scontent=(["\'])(.*?)\1#is', function ( $m ) {
					return ' content=' . $m[1] . tjs_uk_word( $m[2] ) . $m[1];
				}, $p );
			}
			$parts[ $i ] = $p;
		}
		return implode( '', $parts );
	}
}

/* Hooked on 'wp' (before every template_redirect output buffer) so this buffer is the outermost and sees the final page. */
add_action( 'wp', function () {
	if ( is_admin() || is_feed() || wp_doing_ajax() || ( defined( 'REST_REQUEST' ) && REST_REQUEST ) || isset( $_GET['tjs_nouk'] ) || isset( $_GET['elementor-preview'] ) || is_customize_preview() ) {
		return;
	}
	if ( 'live' !== TJS_UK_SPELLING_MODE && ! ( isset( $_GET['tjs_uk'] ) && current_user_can( 'manage_options' ) ) ) {
		return;
	}
	if ( ! headers_sent() ) {
		header( 'X-TJS-UK: on' );
	}
	/* Collect every chunk (other code may flush mid-page) and rewrite once at the end, so no tag is ever split. */
	ob_start( function ( $chunk, $phase ) {
		static $acc = '';
		$acc .= $chunk;
		if ( $phase & PHP_OUTPUT_HANDLER_FINAL ) {
			$out = tjs_uk_html( $acc );
			$acc = '';
			return $out;
		}
		return '';
	} );
}, -100000 );
