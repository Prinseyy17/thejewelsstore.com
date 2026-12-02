/**
 * TJS Lean Web Fonts — 2026-11-24 (WPCode PHP snippet, Run Everywhere; front end only).
 * Owner: "Yes, trim fonts". The theme (velvet-gfonts: Comfortaa, El Messiri, Philosopher) and Elementor (Roboto, Roboto Slab,
 * Philosopher, DM Sans — every weight and italic) each requested Google Fonts; SiteGround Optimizer merged them into one inline
 * block that points at old-style .ttf files (one file per weight), so a page downloaded 7–8 DM Sans/Philosopher files (~170 KB).
 * This snippet stops those font stylesheets and prints compact rules instead: DM Sans as one variable WOFF2 file (all weights,
 * upright + italic), Philosopher 400 and 700 WOFF2 — Latin and Latin Extended only (the browser downloads a file only when a
 * character needs it). It also preloads the main DM Sans file, and points the cookie banner (Cookiez, drawn in its own shadow
 * DOM) at DM Sans so it no longer downloads Noto Sans (35 KB). The "Manrope" alias (snippet 5285) points at the same DM Sans file.
 * Comfortaa, El Messiri, Roboto and Roboto Slab are not used on the site (the accessibility widget brings its own Roboto).
 * TJS_LEAN_FONTS_LIVE: while false, only admins with ?tjs_lean_fonts=1 get it. ?tjs_fonts_off=1 skips it. Undo: deactivate.
 */
if ( ! defined( 'ABSPATH' ) ) {
	return;
}
if ( ! defined( 'TJS_LEAN_FONTS_LIVE' ) ) {
	define( 'TJS_LEAN_FONTS_LIVE', true );
}

if ( ! function_exists( 'tjs_lean_fonts_on' ) ) {
	function tjs_lean_fonts_on() {
		if ( is_admin() || wp_doing_ajax() || ( defined( 'REST_REQUEST' ) && REST_REQUEST ) || isset( $_GET['tjs_fonts_off'] ) ) {
			return false;
		}
		if ( TJS_LEAN_FONTS_LIVE ) {
			return true;
		}
		return isset( $_GET['tjs_lean_fonts'] ) && did_action( 'init' ) && current_user_can( 'manage_options' );
	}
}

/* Elementor: do not print its Google Fonts stylesheets. */
add_filter( 'elementor/frontend/print_google_fonts', function ( $print ) {
	return tjs_lean_fonts_on() ? false : $print;
}, 99 );

/* Theme and any Elementor Google Fonts handle that is still queued. */
$tjs_lean_fonts_dequeue = function () {
	if ( ! tjs_lean_fonts_on() ) {
		return;
	}
	global $wp_styles;
	if ( ! $wp_styles instanceof WP_Styles ) {
		return;
	}
	foreach ( (array) $wp_styles->queue as $handle ) {
		$src = isset( $wp_styles->registered[ $handle ] ) ? (string) $wp_styles->registered[ $handle ]->src : '';
		if ( 'velvet-gfonts' === $handle || 0 === strpos( $handle, 'elementor-gf-' ) || false !== strpos( $src, 'fonts.googleapis.com' ) ) {
			wp_dequeue_style( $handle );
		}
	}
};
add_action( 'wp_enqueue_scripts', $tjs_lean_fonts_dequeue, 9999 );
add_action( 'wp_print_styles', $tjs_lean_fonts_dequeue, 9999 );
add_action( 'wp_print_footer_scripts', $tjs_lean_fonts_dequeue, 1 );

add_action( 'wp_head', function () {
	if ( ! tjs_lean_fonts_on() ) {
		return;
	}
	?>
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link rel="preload" href="https://fonts.gstatic.com/s/dmsans/v17/rP2Yp2ywxg089UriI5-g4vlH9VoD8Cmcqbu0-K4.woff2" as="font" type="font/woff2" crossorigin>
<style id="tjs-lean-fonts">
/* latin-ext */ @font-face { font-family: 'DM Sans'; font-style: italic; font-weight: 100 1000; font-display: swap; src: url(https://fonts.gstatic.com/s/dmsans/v17/rP2Wp2ywxg089UriCZaSExd86J3t9jz86MvyyKK58VXh.woff2) format('woff2'); unicode-range: U+0100-02BA, U+02BD-02C5, U+02C7-02CC, U+02CE-02D7, U+02DD-02FF, U+0304, U+0308, U+0329, U+1D00-1DBF, U+1E00-1E9F, U+1EF2-1EFF, U+2020, U+20A0-20AB, U+20AD-20C4, U+2113, U+2C60-2C7F, U+A720-A7FF; }
/* latin */ @font-face { font-family: 'DM Sans'; font-style: italic; font-weight: 100 1000; font-display: swap; src: url(https://fonts.gstatic.com/s/dmsans/v17/rP2Wp2ywxg089UriCZaSExd86J3t9jz86MvyyKy58Q.woff2) format('woff2'); unicode-range: U+0000-00FF, U+0131, U+0152-0153, U+02BB-02BC, U+02C6, U+02DA, U+02DC, U+0304, U+0308, U+0329, U+2000-206F, U+20AC, U+2122, U+2191, U+2193, U+2212, U+2215, U+FEFF, U+FFFD; }
/* latin-ext */ @font-face { font-family: 'DM Sans'; font-style: normal; font-weight: 100 1000; font-display: swap; src: url(https://fonts.gstatic.com/s/dmsans/v17/rP2Yp2ywxg089UriI5-g4vlH9VoD8Cmcqbu6-K6h9Q.woff2) format('woff2'); unicode-range: U+0100-02BA, U+02BD-02C5, U+02C7-02CC, U+02CE-02D7, U+02DD-02FF, U+0304, U+0308, U+0329, U+1D00-1DBF, U+1E00-1E9F, U+1EF2-1EFF, U+2020, U+20A0-20AB, U+20AD-20C4, U+2113, U+2C60-2C7F, U+A720-A7FF; }
/* latin */ @font-face { font-family: 'DM Sans'; font-style: normal; font-weight: 100 1000; font-display: swap; src: url(https://fonts.gstatic.com/s/dmsans/v17/rP2Yp2ywxg089UriI5-g4vlH9VoD8Cmcqbu0-K4.woff2) format('woff2'); unicode-range: U+0000-00FF, U+0131, U+0152-0153, U+02BB-02BC, U+02C6, U+02DA, U+02DC, U+0304, U+0308, U+0329, U+2000-206F, U+20AC, U+2122, U+2191, U+2193, U+2212, U+2215, U+FEFF, U+FFFD; }
/* latin-ext */ @font-face { font-family: 'Philosopher'; font-style: normal; font-weight: 400; font-display: swap; src: url(https://fonts.gstatic.com/s/philosopher/v21/vEFV2_5QCwIS4_Dhez5jcWBgT00k0w.woff2) format('woff2'); unicode-range: U+0100-02BA, U+02BD-02C5, U+02C7-02CC, U+02CE-02D7, U+02DD-02FF, U+0304, U+0308, U+0329, U+1D00-1DBF, U+1E00-1E9F, U+1EF2-1EFF, U+2020, U+20A0-20AB, U+20AD-20C4, U+2113, U+2C60-2C7F, U+A720-A7FF; }
/* latin */ @font-face { font-family: 'Philosopher'; font-style: normal; font-weight: 400; font-display: swap; src: url(https://fonts.gstatic.com/s/philosopher/v21/vEFV2_5QCwIS4_Dhez5jcWBuT00.woff2) format('woff2'); unicode-range: U+0000-00FF, U+0131, U+0152-0153, U+02BB-02BC, U+02C6, U+02DA, U+02DC, U+0304, U+0308, U+0329, U+2000-206F, U+20AC, U+2122, U+2191, U+2193, U+2212, U+2215, U+FEFF, U+FFFD; }
/* latin-ext */ @font-face { font-family: 'Philosopher'; font-style: normal; font-weight: 700; font-display: swap; src: url(https://fonts.gstatic.com/s/philosopher/v21/vEFI2_5QCwIS4_Dhez5jcWjValgV8tenXg.woff2) format('woff2'); unicode-range: U+0100-02BA, U+02BD-02C5, U+02C7-02CC, U+02CE-02D7, U+02DD-02FF, U+0304, U+0308, U+0329, U+1D00-1DBF, U+1E00-1E9F, U+1EF2-1EFF, U+2020, U+20A0-20AB, U+20AD-20C4, U+2113, U+2C60-2C7F, U+A720-A7FF; }
/* latin */ @font-face { font-family: 'Philosopher'; font-style: normal; font-weight: 700; font-display: swap; src: url(https://fonts.gstatic.com/s/philosopher/v21/vEFI2_5QCwIS4_Dhez5jcWjValgb8tc.woff2) format('woff2'); unicode-range: U+0000-00FF, U+0131, U+0152-0153, U+02BB-02BC, U+02C6, U+02DA, U+02DC, U+0304, U+0308, U+0329, U+2000-206F, U+20AC, U+2122, U+2191, U+2193, U+2212, U+2215, U+FEFF, U+FFFD; }
</style>
<script id="tjs-banner-font">(function(){var a=Element.prototype.attachShadow;if(!a)return;Element.prototype.attachShadow=function(o){var r=a.call(this,o),h=this;function add(){if(h.id==='cookiez-banner'&&!r.getElementById('tjs-cc-font')){var s=document.createElement('style');s.id='tjs-cc-font';s.textContent='.cc-root{font-family:"DM Sans",sans-serif!important}';r.appendChild(s);}}try{add();Promise.resolve().then(add);}catch(e){}return r;};})();</script>
	<?php
}, 1 );
