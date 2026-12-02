/**
 * TJS Guest Page Cache — 2026-11-13 (WPCode PHP snippet, Run Everywhere).
 * Every guest page started a PHP session (PHPSESSID cookie), so SiteGround's dynamic cache skipped every page
 * ("SKIP_CACHE_SET_COOKIE") and each visit was built from scratch (~1.8 s server time).
 * For a clean first visit (GET, no query string, not logged in, no cart/session/currency cookie), this drops the
 * PHPSESSID cookie and marks the page cacheable, as snippet 4904 already did for the homepage.
 * Visitors who chose USD (cookie wcu_current_currency), have a cart, a session or are logged in are never
 * given a cacheable page.
 * TJS_GUEST_CACHE_PATHS limits it to listed paths while testing; set it to null to cover all guest pages.
 * Cart, checkout, my-account, wishlist and search are always excluded.
 * Undo: deactivate this snippet.
 */
/* 2026-11-13 (restore): SiteGround's File-Based Cache (wp-content/advanced-cache.php) has its own bypass-cookie list,
   which lacked the WooCommerce session and the currency cookie, so it served stored AED pages to USD shoppers with a session.
   Matching is by name prefix. The writer applies this filter on every request; the early reader uses wp-content/sgo-config.php,
   which Speed Optimizer rebuilds on any purge or File-Based Caching settings save. */
add_filter( 'sgo_bypass_cookies', function ( $cookies ) {
	return array_values( array_unique( array_merge( (array) $cookies, array( 'wp_woocommerce_session_', 'woocommerce_cart_hash', 'wcu_current_currency' ) ) ) );
} );

if ( ! defined( 'TJS_GUEST_CACHE_PATHS' ) ) {
	define( 'TJS_GUEST_CACHE_PATHS', serialize( null ) ); /* 2026-11-13 restore: all eligible guest pages (tested first on /product-category/kt-gold/14k-gold/). */
}
add_action( 'template_redirect', function () {
	if ( is_admin() || is_user_logged_in() || 'GET' !== strtoupper( isset( $_SERVER['REQUEST_METHOD'] ) ? $_SERVER['REQUEST_METHOD'] : '' ) || ! empty( $_SERVER['QUERY_STRING'] ) ) {
		return;
	}
	if ( is_front_page() || is_search() || is_404() || ( function_exists( 'is_cart' ) && ( is_cart() || is_checkout() || is_account_page() ) ) || is_page( array( 3558, 3555, 14 ) ) ) {
		return;
	}
	$path  = trailingslashit( (string) wp_parse_url( isset( $_SERVER['REQUEST_URI'] ) ? wp_unslash( $_SERVER['REQUEST_URI'] ) : '', PHP_URL_PATH ) );
	$paths = unserialize( TJS_GUEST_CACHE_PATHS );
	if ( is_array( $paths ) && ! in_array( $path, $paths, true ) ) {
		return;
	}
	$session = session_name();
	foreach ( array_keys( $_COOKIE ) as $c ) {
		if ( ( $session && $c === $session ) || 'wcu_current_currency' === $c || 'woocommerce_items_in_cart' === $c || 'woocommerce_cart_hash' === $c
			|| 0 === strpos( $c, 'wp_woocommerce_session_' ) || 0 === strpos( $c, 'wordpress_logged_in' ) || 0 === strpos( $c, 'comment_author' ) ) {
			return;
		}
	}
	if ( PHP_SESSION_ACTIVE === session_status() ) {
		session_write_close();
	}
	if ( headers_sent() ) {
		return;
	}
	$keep = array();
	foreach ( headers_list() as $h ) {
		if ( 0 === stripos( $h, 'Set-Cookie:' ) && ( ! $session || ! preg_match( '/^Set-Cookie:\s*' . preg_quote( $session, '/' ) . '=/i', $h ) ) ) {
			$keep[] = $h;
		}
	}
	header_remove( 'Set-Cookie' );
	foreach ( $keep as $h ) {
		header( $h, false );
	}
	header_remove( 'Expires' );
	header_remove( 'Pragma' );
	header_remove( 'Cache-Control' );
	header( 'Cache-Control: public, max-age=0, s-maxage=600, must-revalidate' ); /* server may cache; browsers must not keep an AED copy */
}, PHP_INT_MAX );
