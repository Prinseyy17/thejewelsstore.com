<?php
/**
 * TheJewelsStore: prevent false sale presentation on the homepage.
 *
 * This is a reference copy of the rule installed through WPCode on
 * 21 September 2026. WPCode PHP snippets omit the opening PHP tag.
 */

add_filter( 'woocommerce_product_is_on_sale', function ( $is_on_sale, $product ) {
    if ( is_admin() || ! is_front_page() || ! $product instanceof WC_Product || ! $product->is_type( 'simple' ) ) {
        return $is_on_sale;
    }

    $regular_price = get_post_meta( $product->get_id(), '_regular_price', true );
    $sale_price    = get_post_meta( $product->get_id(), '_sale_price', true );

    if ( '' === $sale_price || ! is_numeric( $sale_price ) ) {
        return false;
    }

    if ( is_numeric( $regular_price ) && (float) $sale_price >= (float) $regular_price ) {
        return false;
    }

    return $is_on_sale;
}, 999, 2 );
