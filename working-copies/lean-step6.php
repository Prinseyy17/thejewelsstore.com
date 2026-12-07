
/* 7 Dec (owner: "Do all please", lighter pages step 6). For visitors who are not signed in:
   A) Pages with no product gallery (same rule as step 5: everything except products, Shop, categories, tags, product
      search and the wishlist) stop loading WooCommerce's single-product scripts: photo zoom, the lightbox (+ its two
      stylesheets), the photo slider, the variation form and the single-product script. Nothing on those pages uses them.
   B) Cart and checkout stop loading ThemeHigh Multiple Addresses (its address book is only for signed-in customers) and
      what only it needs: eight jQuery UI widget scripts, its own copy of select2 and its stylesheets. WooCommerce's own
      selectWoo dropdown and its select2 styles stay.
   Tested with an alternating with/without test on a throttled phone before going live. Undo: delete this block. */
add_action( 'wp_enqueue_scripts', 'tjs_lean_step6', 9999 );
add_action( 'wp_print_scripts', 'tjs_lean_step6', 1 );
add_action( 'wp_print_styles', 'tjs_lean_step6', 1 );
add_action( 'wp_print_footer_scripts', 'tjs_lean_step6', 1 );
function tjs_lean_step6() {
	if ( is_admin() || is_user_logged_in() || ! function_exists( 'is_woocommerce' ) || isset( $_GET['elementor-preview'] ) ) {
		return;
	}
	$gallery = is_product() || is_shop() || is_product_taxonomy() || ( is_search() && 'product' === get_query_var( 'post_type' ) ) || is_page( 'wishlist' );
	if ( ! $gallery ) {
		foreach ( array( 'wc-flexslider', 'wc-zoom', 'wc-photoswipe', 'wc-photoswipe-ui-default', 'wc-single-product', 'wc-add-to-cart-variation' ) as $h ) {
			wp_dequeue_script( $h );
		}
		wp_dequeue_style( 'photoswipe' );
		wp_dequeue_style( 'photoswipe-default-skin' );
	}
	if ( is_cart() || is_checkout() ) {
		foreach ( array( 'thmaf-public-script', 'wc-select2', 'jquery-ui-accordion', 'jquery-ui-dialog', 'jquery-ui-button', 'jquery-ui-checkboxradio', 'jquery-ui-controlgroup', 'jquery-ui-draggable', 'jquery-ui-resizable', 'jquery-ui-mouse' ) as $h ) {
			wp_dequeue_script( $h );
		}
		foreach ( array( 'thmaf-public-style', 'thmaf-feather', 'jquery-ui-style' ) as $h ) {
			wp_dequeue_style( $h );
		}
	}
}
