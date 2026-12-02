function tjs_close_active_php_session() {
    if ( PHP_SESSION_ACTIVE === session_status() ) {
        session_write_close();
    }
}
add_action( 'init', 'tjs_close_active_php_session', PHP_INT_MAX );
add_action( 'admin_init', 'tjs_close_active_php_session', PHP_INT_MAX );
add_action( 'wp_loaded', 'tjs_close_active_php_session', PHP_INT_MAX );

// SiteGround Ultrafast PHP has OPcache enabled, but restricts runtime status detection.
function tjs_remove_false_opcache_health_test( $tests ) {
    foreach ( array( 'php_opcache', 'opcode_cache' ) as $test_key ) {
        unset( $tests['direct'][ $test_key ], $tests['async'][ $test_key ] );
    }
    return $tests;
}
add_filter( 'site_status_tests', 'tjs_remove_false_opcache_health_test', 99 );

// Allow SiteGround to cache only clean, anonymous homepage requests.
function tjs_enable_anonymous_homepage_cache() {
    if (
        is_admin()
        || ! is_front_page()
        || is_user_logged_in()
        || 'GET' !== strtoupper( isset( $_SERVER['REQUEST_METHOD'] ) ? $_SERVER['REQUEST_METHOD'] : '' )
        || ! empty( $_SERVER['QUERY_STRING'] )
    ) {
        return;
    }

    $session_cookie_name = session_name();

    if ( ! empty( $session_cookie_name ) && isset( $_COOKIE[ $session_cookie_name ] ) ) {
        return;
    }

    foreach ( array_keys( $_COOKIE ) as $cookie_name ) {
        if (
            'woocommerce_items_in_cart' === $cookie_name
            || 0 === strpos( $cookie_name, 'wp_woocommerce_session_' )
        ) {
            return;
        }
    }

    if ( PHP_SESSION_ACTIVE === session_status() ) {
        session_write_close();
    }

    if ( headers_sent() ) {
        return;
    }

    $preserved_cookie_headers = array();
    $session_cookie_pattern   = '/^Set-Cookie:\s*' . preg_quote( $session_cookie_name, '/' ) . '=/i';

    foreach ( headers_list() as $header_line ) {
        if (
            0 === stripos( $header_line, 'Set-Cookie:' )
            && ( empty( $session_cookie_name ) || ! preg_match( $session_cookie_pattern, $header_line ) )
        ) {
            $preserved_cookie_headers[] = $header_line;
        }
    }

    header_remove( 'Set-Cookie' );

    foreach ( $preserved_cookie_headers as $cookie_header ) {
        header( $cookie_header, false );
    }

    header_remove( 'Expires' );
    header_remove( 'Pragma' );
    header_remove( 'Cache-Control' );
    header( 'Cache-Control: public, max-age=600' );
}
/* 2026-11-13: disabled. Marking the homepage cacheable makes SiteGround's NGINX strip request cookies for "/", so visitors who chose USD
   (cookie wcu_current_currency) were shown AED prices. The homepage is excluded from SiteGround caching anyway, so this gave no speed. */
// add_action( 'template_redirect', 'tjs_enable_anonymous_homepage_cache', PHP_INT_MAX );

/* 2026-11-13: the homepage HTML at the bare URL "/" ignores the visitor's currency cookie (the same page with any query string
   converts correctly). The old "TJS Homepage Fresh View" plugin redirected EVERY visitor (and Google) to /?tjs_fresh=1, which hurt
   search. Now only visitors who picked a non-AED currency are sent to /?currency=XXX; Google and first-time visitors get "/" directly. */
add_action( 'template_redirect', function () {
	if ( is_admin() || ! is_front_page() || ! empty( $_SERVER['QUERY_STRING'] ) || 'GET' !== strtoupper( isset( $_SERVER['REQUEST_METHOD'] ) ? $_SERVER['REQUEST_METHOD'] : '' ) ) {
		return;
	}
	$currency = isset( $_COOKIE['wcu_current_currency'] ) ? strtoupper( preg_replace( '/[^A-Za-z]/', '', wp_unslash( $_COOKIE['wcu_current_currency'] ) ) ) : '';
	if ( '' === $currency || 'AED' === $currency || strlen( $currency ) !== 3 ) {
		return;
	}
	nocache_headers();
	wp_safe_redirect( home_url( '/?currency=' . $currency ), 302 );
	exit;
}, 1 );

// Hide update offers for the two active premium add-ons that have no valid update license.
function tjs_hide_unlicensed_premium_update_offers( $transient ) {
    if ( ! is_object( $transient ) || empty( $transient->response ) ) {
        return $transient;
    }

    foreach (
        array(
            'shopbuilder-pro/shopbuilder-pro.php',
            'woo-product-variation-swatches-pro/woo-product-variation-swatches-pro.php',
        ) as $plugin_file
    ) {
        unset( $transient->response[ $plugin_file ] );
    }

    return $transient;
}
add_filter( 'site_transient_update_plugins', 'tjs_hide_unlicensed_premium_update_offers', PHP_INT_MAX );
