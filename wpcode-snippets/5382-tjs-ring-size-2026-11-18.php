/**
 * TJS Ring Size — 2026-11-18 (WPCode PHP snippet, Run Everywhere). Owner: "for jewelry sizes, it should have and should be there".
 * Adds a required ring-size choice to every product in Rings (term 43) and its sub-categories:
 *  - product page: a select before the quantity (with a link to the existing "Find your size" guide);
 *  - validation: a ring can't be added without a size (form, ?add-to-cart links and AJAX all checked);
 *  - the size is stored on the cart item (separate lines per size), shown in cart/checkout, saved on the order line
 *    as "Ring size", so it appears in admin, order emails and invoices;
 *  - the site's "Buy now" links (#tjsBuyNowInline and the phone buy bar) carry the chosen size, or scroll to the
 *    field when none is chosen;
 *  - loop/grid "Add to cart" buttons on rings become "Choose size" links to the product page.
 * Edit the sizes in tjs_ring_size_options(). ?tjs_noringsize=1 hides it (testing). Undo: deactivate this snippet.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'tjs_ring_size_options' ) ) {
	function tjs_ring_size_options() {
		return array(
			'US 4 (EU 47)', 'US 4.5 (EU 48)', 'US 5 (EU 49)', 'US 5.5 (EU 50.5)', 'US 6 (EU 52)', 'US 6.5 (EU 53)',
			'US 7 (EU 54)', 'US 7.5 (EU 55.5)', 'US 8 (EU 57)', 'US 8.5 (EU 58)', 'US 9 (EU 59)', 'US 9.5 (EU 60.5)',
			'US 10 (EU 62)', 'US 10.5 (EU 63.5)', 'US 11 (EU 65)',
			'Not sure – help me choose',
		);
	}

	function tjs_ring_size_active() {
		return ! isset( $_GET['tjs_noringsize'] );
	}

	function tjs_ring_size_applies( $product_id ) {
		static $cache = array();
		$product_id = (int) $product_id;
		if ( ! $product_id ) {
			return false;
		}
		$product = wc_get_product( $product_id );
		if ( $product && $product->get_parent_id() ) {
			$product_id = $product->get_parent_id();
		}
		if ( isset( $cache[ $product_id ] ) ) {
			return $cache[ $product_id ];
		}
		$terms = get_term_children( 43, 'product_cat' );
		$terms = is_wp_error( $terms ) ? array( 43 ) : array_merge( array( 43 ), $terms );
		/* 2026-11-18: silver rings too (Silver Rings, term 225, and any sub-categories). */
		$silver = get_term_children( 225, 'product_cat' );
		$terms  = array_merge( $terms, array( 225 ), is_wp_error( $silver ) ? array() : $silver );
		return $cache[ $product_id ] = has_term( $terms, 'product_cat', $product_id );
	}

	function tjs_ring_size_from_request() {
		$raw = isset( $_REQUEST['tjs_ring_size'] ) ? sanitize_text_field( wp_unslash( $_REQUEST['tjs_ring_size'] ) ) : '';
		return in_array( $raw, tjs_ring_size_options(), true ) ? $raw : '';
	}
}

/* Product page field. */
add_action( 'woocommerce_before_add_to_cart_quantity', function () {
	global $product;
	if ( ! tjs_ring_size_active() || ! $product || ! tjs_ring_size_applies( $product->get_id() ) ) {
		return;
	}
	$current = tjs_ring_size_from_request();
	echo '<div class="tjs-ring-size" id="tjsRingSize">';
	echo '<label for="tjs_ring_size">Ring size <span aria-hidden="true">*</span></label>';
	echo '<select id="tjs_ring_size" name="tjs_ring_size" required aria-required="true"><option value="">Choose your size</option>';
	foreach ( tjs_ring_size_options() as $opt ) {
		echo '<option value="' . esc_attr( $opt ) . '"' . selected( $current, $opt, false ) . '>' . esc_html( $opt ) . '</option>';
	}
	echo '</select>';
	echo '<button type="button" class="tjs-ring-size__guide" data-tjs-size>Size guide</button>';
	echo '<p class="tjs-ring-size__msg" role="alert" hidden>Please choose your ring size.</p>';
	echo '</div>';
} );

/* Server-side check for every add-to-cart path. */
add_filter( 'woocommerce_add_to_cart_validation', function ( $passed, $product_id ) {
	if ( $passed && tjs_ring_size_active() && tjs_ring_size_applies( $product_id ) && '' === tjs_ring_size_from_request() ) {
		wc_add_notice( 'Please choose your ring size on the product page before adding this ring.', 'error' );
		return false;
	}
	return $passed;
}, 10, 2 );

add_filter( 'woocommerce_add_cart_item_data', function ( $data, $product_id ) {
	if ( tjs_ring_size_applies( $product_id ) ) {
		$size = tjs_ring_size_from_request();
		if ( '' !== $size ) {
			$data['tjs_ring_size'] = $size;
		}
	}
	return $data;
}, 10, 2 );

add_filter( 'woocommerce_get_item_data', function ( $item_data, $cart_item ) {
	if ( ! empty( $cart_item['tjs_ring_size'] ) ) {
		$item_data[] = array( 'key' => 'Ring size', 'value' => $cart_item['tjs_ring_size'] );
	}
	return $item_data;
}, 10, 2 );

/* The ShopBuilder cart table doesn't print item data, so show the size under the name on the cart page. */
add_filter( 'woocommerce_cart_item_name', function ( $name, $cart_item ) {
	if ( ! empty( $cart_item['tjs_ring_size'] ) && function_exists( 'is_cart' ) && is_cart() && false === strpos( $name, 'tjs-cart-size' ) ) {
		$name .= '<div class="tjs-cart-size" style="margin-top:4px;font-size:13px;color:#4f5f5b">Ring size: ' . esc_html( $cart_item['tjs_ring_size'] ) . '</div>';
	}
	return $name;
}, 20, 2 );

add_action( 'woocommerce_checkout_create_order_line_item', function ( $item, $cart_item_key, $values ) {
	if ( ! empty( $values['tjs_ring_size'] ) ) {
		$item->add_meta_data( 'Ring size', $values['tjs_ring_size'], true );
	}
}, 10, 3 );

/* Grid/loop buttons on rings: link to the product page so a size is chosen first. */
add_filter( 'woocommerce_product_supports', function ( $supports, $feature, $product ) {
	if ( 'ajax_add_to_cart' === $feature && tjs_ring_size_active() && $product && ! is_admin() && tjs_ring_size_applies( $product->get_id() ) ) {
		return false;
	}
	return $supports;
}, 10, 3 );
add_filter( 'woocommerce_product_add_to_cart_url', function ( $url, $product ) {
	if ( tjs_ring_size_active() && $product && $product->is_purchasable() && tjs_ring_size_applies( $product->get_id() ) ) {
		return get_permalink( $product->get_id() );
	}
	return $url;
}, 10, 2 );
add_filter( 'woocommerce_product_add_to_cart_text', function ( $text, $product ) {
	if ( tjs_ring_size_active() && $product && $product->is_purchasable() && $product->is_in_stock() && tjs_ring_size_applies( $product->get_id() ) ) {
		return 'Choose size';
	}
	return $text;
}, 10, 2 );

/* Styles + the "Buy now" links. */
add_action( 'wp_footer', function () {
	if ( ! tjs_ring_size_active() || ! function_exists( 'is_product' ) || ! is_product() ) {
		return;
	}
	global $post;
	if ( ! $post || ! tjs_ring_size_applies( $post->ID ) ) {
		return;
	}
	?>
<style id="tjs-ring-size-css">
.tjs-ring-size{flex:0 0 100%;width:100%;display:flex;flex-wrap:wrap;align-items:center;gap:8px 14px;margin:0 0 16px}
.tjs-ring-size label{flex:0 0 100%;margin:0;font-size:13px;font-weight:600;letter-spacing:.06em;text-transform:uppercase;color:#173B38}
.tjs-ring-size select{min-height:48px;min-width:240px;padding:0 40px 0 16px;border:1px solid #cdd9d4;border-radius:12px;background-color:#fff;color:#173B38;font:inherit;font-size:15px;cursor:pointer}
.tjs-ring-size select:focus{outline:2px solid #1f7a6e;outline-offset:2px}
.tjs-ring-size__guide{background:none!important;border:0!important;padding:4px 0!important;color:#1f7a6e!important;font-size:14px!important;text-decoration:underline;text-underline-offset:3px;cursor:pointer;min-height:auto!important;box-shadow:none!important}
.tjs-ring-size__msg{flex:0 0 100%;margin:0;color:#b3261e;font-size:13px}
.tjs-ring-size.is-missing select{border-color:#b3261e;box-shadow:0 0 0 3px rgba(179,38,30,.12)}
@media (max-width:767px){.tjs-ring-size select{flex:1 1 100%;min-width:0}}
</style>
<script id="tjs-ring-size-js">
(function () {
	function field() { return document.getElementById('tjs_ring_size'); }
	function wrap() { return document.getElementById('tjsRingSize'); }
	function missing(show) {
		var w = wrap(); if (!w) return;
		w.classList.toggle('is-missing', show);
		var m = w.querySelector('.tjs-ring-size__msg'); if (m) m.hidden = !show;
	}
	document.addEventListener('change', function (e) { if (e.target && e.target.id === 'tjs_ring_size' && e.target.value) missing(false); });
	document.addEventListener('submit', function (e) {
		var f = field(); if (!f || !e.target.contains(f)) return;
		if (!f.value) { e.preventDefault(); missing(true); f.focus(); }
	}, true);
	document.addEventListener('click', function (e) {
		var a = e.target.closest && e.target.closest('#tjsBuyNowInline, .tjs-mobile-conversion a[href*="add-to-cart="]');
		var f = field(); if (!a || !f) return;
		if (!f.value) {
			e.preventDefault(); e.stopPropagation(); missing(true);
			wrap().scrollIntoView({ behavior: 'smooth', block: 'center' }); setTimeout(function () { f.focus(); }, 350);
			return;
		}
		var href = a.getAttribute('href').replace(/([?&])tjs_ring_size=[^&]*&?/, '$1').replace(/[?&]$/, '');
		a.setAttribute('href', href + (href.indexOf('?') > -1 ? '&' : '?') + 'tjs_ring_size=' + encodeURIComponent(f.value));
	}, true);
})();
</script>
	<?php
}, 30 );
