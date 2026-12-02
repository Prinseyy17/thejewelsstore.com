/* 2 Dec (owner: "Start the lighter page design", step 1): stop loading files a page never uses (measured with CSS/JS coverage,
   then tested by swapping the change into the live pages in a test browser: smoke test, 47 screenshots, quick view).
   - WordPress block styles (138 KB, about 1% used) are dropped on the home page and WooCommerce pages; the blog keeps them.
   - The variation gallery (rtwpvg, 88 KB CSS + JS) and the dashicons font (58 KB; its magnifier is the gallery's zoom button)
     stay on product pages, product listings (Shop, categories, tags, product search) and the wishlist, where the gallery and
     ShopBuilder's quick view use them; elsewhere they are dropped for visitors who are not signed in.
   Undo: delete this block. */
add_action( 'wp_enqueue_scripts', 'tjs_lean_step1', 9999 );
add_action( 'wp_print_styles', 'tjs_lean_step1', 1 );
add_action( 'wp_print_footer_scripts', 'tjs_lean_step1', 1 );
function tjs_lean_step1() {
	if ( is_admin() || ! function_exists( 'is_woocommerce' ) ) {
		return;
	}
	if ( is_front_page() || is_woocommerce() || is_cart() || is_checkout() || is_account_page() ) {
		wp_dequeue_style( 'wp-block-library' );
	}
	$gallery = is_product() || is_shop() || is_product_taxonomy() || ( is_search() && 'product' === get_query_var( 'post_type' ) ) || is_page( 'wishlist' );
	if ( ! $gallery && ! is_user_logged_in() ) {
		wp_dequeue_style( 'dashicons' );
		wp_dequeue_style( 'rtwpvg' );
		wp_dequeue_script( 'rtwpvg' );
	}
}
