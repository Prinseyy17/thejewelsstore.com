
/* 3 Dec (owner: "Do all 3", lighter pages step 4): stop loading two files where nothing uses them.
   - WordPress block styles (138 KB): dropped on the home page and WooCommerce pages (shop, categories, product search,
     products, cart, checkout). Nothing there is built from blocks; the blog posts are, and keep them.
   - Swiper slider files (140 KB JS + CSS): dropped on cart and checkout only. Product pages (gallery, related products)
     and every product listing (ShopBuilder's quick view gallery) still need them.
   Tested first with an alternating with/without test on a throttled phone, then live. Undo: delete this block. */
add_action( 'wp_enqueue_scripts', 'tjs_lean_step4', 9999 );
add_action( 'wp_print_styles', 'tjs_lean_step4', 1 );
add_action( 'wp_print_footer_scripts', 'tjs_lean_step4', 1 );
function tjs_lean_step4() {
	if ( is_admin() || ! function_exists( 'is_woocommerce' ) || isset( $_GET['elementor-preview'] ) ) {
		return;
	}
	if ( is_front_page() || is_woocommerce() || is_cart() || is_checkout() ) {
		wp_dequeue_style( 'wp-block-library' );
	}
	if ( is_cart() || is_checkout() ) {
		wp_dequeue_script( 'swiper' );
		wp_dequeue_style( 'swiper' );
	}
}
