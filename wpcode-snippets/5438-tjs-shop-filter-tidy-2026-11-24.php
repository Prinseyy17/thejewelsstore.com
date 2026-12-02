/**
 * TJS Shop Filter Tidy — 2026-11-24 (WPCode PHP snippet, Run Everywhere). Owner: "the filter not working properly … please fix".
 * 1) Active-filter tags on the shop read "Product Gold Purity: 18K" — WooCommerce names attribute taxonomies "Product <name>".
 *    On the front end they now read "Gold purity", "Metal colour", "Diamond shape", "Diamond origin" (matching the filter
 *    titles), and the category tag reads "Jewellery type". Admin screens keep WooCommerce's own names.
 * 2) The product grid shows 16 pieces at a time (Load more adds the next ones) but the count said "Showing 1–24 of 98".
 *    WooCommerce's page size is set to 16 so the count, the first page and each Load more step all match.
 * Undo: deactivate.
 */
if ( ! defined( 'ABSPATH' ) ) {
	return;
}

add_filter( 'register_taxonomy_args', function ( $args, $taxonomy ) {
	if ( is_admin() ) {
		return $args;
	}
	if ( 0 === strpos( $taxonomy, 'pa_' ) && ! empty( $args['labels']['name'] ) ) {
		$name                   = preg_replace( '/^Product\s+/i', '', (string) $args['labels']['name'] );
		$args['labels']['name'] = ucfirst( strtolower( $name ) );
	} elseif ( 'product_cat' === $taxonomy && isset( $args['labels'] ) && is_array( $args['labels'] ) ) {
		$args['labels']['name'] = 'Jewellery type';
	}
	return $args;
}, 10, 2 );

/*
 * 3) 24 Nov (later): Load more and filter updates ask ShopBuilder for pages of 24 (its own default), while the first
 *    page showed 16, so Load more skipped pieces 17–24 ("Showing 1–48" with 40 shown). The shop, category, tag and
 *    search pages now load 24 at first as well (and the count says 1–24), so every step is 24 (divides into 2, 3 and 4 columns).
 *    Preview before switching on: TJS_SHOP_PAGE_24_LIVE false + admin ?tjs_pp=1.
 */
if ( ! defined( 'TJS_SHOP_PAGE_24_LIVE' ) ) define( 'TJS_SHOP_PAGE_24_LIVE', true );
function tjs_shop_page_24_on() {
	if ( TJS_SHOP_PAGE_24_LIVE ) return true;
	return isset( $_GET['tjs_pp'] ) && function_exists( 'current_user_can' ) && current_user_can( 'manage_options' );
}

add_filter( 'loop_shop_per_page', function () {
	return tjs_shop_page_24_on() ? 24 : 16;
}, 99 );

// ShopBuilder's grid sizes its first page as WooCommerce "products per row" x "rows per page" (Customizer: 4 x 4 = 16);
// its Load more and filter updates use 24. Six rows makes the first page 24 too. Front end and its AJAX only.
add_filter( 'pre_option_woocommerce_catalog_rows', function ( $v ) {
	if ( is_admin() && ! wp_doing_ajax() ) return $v;
	return tjs_shop_page_24_on() ? 6 : $v;
} );
