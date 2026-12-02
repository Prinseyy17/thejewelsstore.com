/**
 * TJS Currency Session Guard — 2026-11-13 (WPCode PHP snippet, Run Everywhere).
 * Lets guest pages be served from SiteGround's cache without ever showing a USD shopper AED prices.
 * Why: SiteGround strips request cookies on cacheable URLs, and its bypass list is global (WooCommerce cookies such as
 * wp_woocommerce_session_* and woocommerce_items_in_cart); a custom bypass for wcu_current_currency isn't possible
 * (SiteGround support, 13 Nov 2026).
 * 1) Server: when the active currency (?currency= or the wcu_current_currency cookie) is not AED and the visitor has no
 *    WooCommerce session yet, start one. SiteGround then bypasses the cache for that visitor, so their pages are built
 *    fresh with the right currency.
 * 2) Browser safety net: if the currency cookie says e.g. USD but the page was built in AED (cached copy, session expired),
 *    reload once with ?currency=USD (query-string pages are never cached), which also restarts the session.
 * Undo: deactivate this snippet (and snippet 5360 "TJS Guest Page Cache").
 */
add_action( 'wp_loaded', function () {
	if ( is_admin() || wp_doing_ajax() || ! function_exists( 'WC' ) || ! WC()->session ) {
		return;
	}
	$raw = isset( $_GET['currency'] ) ? wp_unslash( $_GET['currency'] ) : ( isset( $_COOKIE['wcu_current_currency'] ) ? wp_unslash( $_COOKIE['wcu_current_currency'] ) : '' );
	$cur = strtoupper( preg_replace( '/[^A-Za-z]/', '', (string) $raw ) );
	if ( '' === $cur || 'AED' === $cur || 3 !== strlen( $cur ) ) {
		return;
	}
	if ( WC()->session->has_session() ) {
		return;
	}
	WC()->session->set_customer_session_cookie( true );
}, 20 );

add_action( 'wp_head', function () {
	if ( is_admin() ) {
		return;
	}
	echo '<script id="tjs-currency-guard">(function(){try{var m=document.cookie.match(/(?:^|;\s*)wcu_current_currency=([A-Za-z]{3})/);if(!m)return;var want=m[1].toUpperCase();if(want==="AED"||/[?&]currency=/.test(location.search))return;var key="tjsCurGuard:"+location.pathname;try{if(sessionStorage.getItem(key)===want)return;}catch(e){}function check(){var li=document.querySelector("li.wcuCurrent[data-currency]");if(!li)return;var shown=(li.getAttribute("data-currency")||"").toUpperCase();if(shown&&shown!==want){try{sessionStorage.setItem(key,want);}catch(e){}var u=new URL(location.href);u.searchParams.set("currency",want);location.replace(u.toString());}}if(document.readyState==="loading"){document.addEventListener("DOMContentLoaded",check);}else{check();}}catch(e){}})();</script>' . "\n";
}, 1 );
