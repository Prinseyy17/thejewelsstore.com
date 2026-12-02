/**
 * TJS Blank Sale Price Fix — 2026-11-12 (WPCode PHP snippet, Run Everywhere).
 * A price filter (most likely the currency switcher, which converts every price for the USD/AED toggle) turned an empty
 * sale price into 0 when read. WooCommerce then treated all 69 priced products as "on sale" (price HTML read
 * "Original price was X. Current price is X."), and Google for WooCommerce rejected every product:
 * "[salePrice.value] Product must have a valid price and currency."
 * This runs last and keeps a blank stored sale price blank. Real sale prices are untouched.
 * Undo: deactivate this snippet.
 */
add_filter( 'woocommerce_product_get_sale_price', 'tjs_keep_blank_sale_price', PHP_INT_MAX, 2 );
add_filter( 'woocommerce_product_variation_get_sale_price', 'tjs_keep_blank_sale_price', PHP_INT_MAX, 2 );
if ( ! function_exists( 'tjs_keep_blank_sale_price' ) ) {
	function tjs_keep_blank_sale_price( $price, $product ) {
		if ( $product instanceof WC_Product && '' === (string) $product->get_sale_price( 'edit' ) ) {
			return '';
		}
		return $price;
	}
}
