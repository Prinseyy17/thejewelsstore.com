/**
 * TJS Gold Quote — 2026-11-18 (WPCode PHP snippet, Run Everywhere). Owner: gold items show no price and get a quotation
 * on the product page; quotes lead to invoices.
 *
 * Flow:
 *  1. Quote products show "Price on request" instead of a price and can't be added to the cart. A quote form is printed
 *     after the add-to-cart area: ring size (rings only, same list as snippet "TJS Ring Size"), gold colour, karat,
 *     quantity, name, email, phone/WhatsApp, preferred reply channel, message.
 *  2. A request creates a WooCommerce order with status "Quote requested" (wc-tjs-quote), the product at 0, the choices
 *     as line-item meta and the message as the customer note. The store gets an email; the customer gets an
 *     acknowledgement. Spam: honeypot field + max 5 requests per IP per hour.
 *  3. The owner opens the order (it stays editable), enters the price, sets "Pending payment" and uses
 *     Order actions → "Send order details to customer": WooCommerce's email with a "Pay for this order" link
 *     (card / Tabby / bank transfer), with the PDF invoice attached (PDF Invoices & Packing Slips).
 *
 * Mode: tjs_quote_mode() 'test' = only the product IDs in tjs_quote_test_ids(); 'live' = every product in Gold (term 37)
 * that is not in Silver (term 73); 'poa' (since 23 Nov, owner: "Yes, price-on-request") = the test IDs plus every product
 * without a price (not Silver), switched on by TJS_QUOTE_POA_LIVE (while false: admins with ?tjs_quote_poa=1 only).
 * Adds body class tjs-has-quote; the phone buy bar's quote button then jumps to the form.
 * ?tjs_noquote=1 disables the front-end part (testing). Undo: deactivate.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! defined( 'TJS_QUOTE_POA_LIVE' ) ) {
	define( 'TJS_QUOTE_POA_LIVE', true ); /* live since 23 Nov after admin tests */
}

if ( ! function_exists( 'tjs_quote_mode' ) ) {
	function tjs_quote_mode() {
		return 'poa';
	}

	function tjs_quote_poa_enabled() {
		if ( TJS_QUOTE_POA_LIVE ) {
			return true;
		}
		return isset( $_GET['tjs_quote_poa'] ) && did_action( 'init' ) && current_user_can( 'manage_options' );
	}

	function tjs_quote_test_ids() {
		return array( 5383 );
	}

	function tjs_quote_applies( $product_id ) {
		$product_id = (int) $product_id;
		if ( ! $product_id || isset( $_GET['tjs_noquote'] ) ) {
			return false;
		}
		$product = wc_get_product( $product_id );
		if ( $product && $product->get_parent_id() ) {
			$product_id = $product->get_parent_id();
		}
		if ( 'poa' === tjs_quote_mode() ) {
			if ( in_array( $product_id, tjs_quote_test_ids(), true ) ) {
				return true;
			}
			if ( ! tjs_quote_poa_enabled() || has_term( 73, 'product_cat', $product_id ) ) {
				return false;
			}
			$p     = wc_get_product( $product_id );
			$price = $p ? (string) $p->get_price( 'edit' ) : '';
			return $p && ( '' === $price || (float) $price <= 0 );
		}
		if ( 'test' === tjs_quote_mode() ) {
			return in_array( $product_id, tjs_quote_test_ids(), true );
		}
		return has_term( 37, 'product_cat', $product_id ) && ! has_term( 73, 'product_cat', $product_id );
	}

	function tjs_quote_is_ring( $product_id ) {
		$terms = get_term_children( 43, 'product_cat' );
		$terms = is_wp_error( $terms ) ? array( 43 ) : array_merge( array( 43 ), $terms );
		return has_term( $terms, 'product_cat', (int) $product_id );
	}

	function tjs_quote_ring_sizes() {
		if ( function_exists( 'tjs_ring_size_options' ) ) {
			return tjs_ring_size_options();
		}
		return array( 'US 5 (EU 49)', 'US 6 (EU 52)', 'US 7 (EU 54)', 'US 8 (EU 57)', 'US 9 (EU 59)', 'US 10 (EU 62)', 'Not sure – help me choose' );
	}

	function tjs_quote_choices() {
		return array(
			'colour' => array( 'As shown', 'Yellow gold', 'White gold', 'Rose gold' ),
			'karat'  => array( 'As shown', '9K', '14K', '18K', '22K' ),
			'reply'  => array( 'WhatsApp', 'Email', 'Phone call' ),
			/* 24 Dec 2026, owner */
			'diamond' => array( 'Lab-Grown', 'Natural', 'Not sure, please advise' ),
			'cert'    => array( 'No certificate needed', 'Certified diamond' ),
		);
	}

	function tjs_quote_has_diamond( $product ) {
		return (bool) preg_match( '/diamond/i', $product->get_name() . ' ' . wp_strip_all_tags( $product->get_short_description() . ' ' . $product->get_description() ) );
	}

	function tjs_quote_form_html( $product ) {
		$pid     = $product->get_id();
		$choices = tjs_quote_choices();
		$opts    = function ( $list, $placeholder = '' ) {
			$h = '' !== $placeholder ? '<option value="">' . esc_html( $placeholder ) . '</option>' : '';
			foreach ( $list as $v ) {
				$h .= '<option value="' . esc_attr( $v ) . '">' . esc_html( $v ) . '</option>';
			}
			return $h;
		};
		$h  = '<section class="tjs-quote" id="tjsQuote" aria-labelledby="tjsQuoteTitle">';
		$h .= '<p class="tjs-quote__eyebrow">PERSONAL QUOTATION</p><h2 id="tjsQuoteTitle" class="tjs-quote__title">Request a quote</h2>';
		$h .= '<p class="tjs-quote__intro">Tell us your size and preferences. We\'ll reply with today\'s price and a secure payment link.</p>';
		$h .= '<form class="tjs-quote__form" novalidate>';
		$h .= '<input type="hidden" name="action" value="tjs_quote_request"><input type="hidden" name="product_id" value="' . esc_attr( $pid ) . '">';
		$h .= '<div class="tjs-quote__hp" aria-hidden="true"><label>Website <input type="text" name="tjs_quote_website" tabindex="-1" autocomplete="off"></label></div>';
		$h .= '<div class="tjs-quote__grid">';
		if ( tjs_quote_is_ring( $pid ) ) {
			$h .= '<label class="tjs-quote__field"><span>Ring size *</span><select name="ring_size" required>' . $opts( tjs_quote_ring_sizes(), 'Choose your size' ) . '</select><button type="button" class="tjs-quote__guide" data-tjs-size>Size guide</button></label>';
		}
		$h .= '<label class="tjs-quote__field"><span>Gold colour</span><select name="colour">' . $opts( $choices['colour'] ) . '</select></label>';
		$h .= '<label class="tjs-quote__field"><span>Karat</span><select name="karat">' . $opts( $choices['karat'] ) . '</select></label>';
		if ( tjs_quote_has_diamond( $product ) ) {
			$h .= '<label class="tjs-quote__field"><span>Diamond *</span><select name="diamond" required>' . $opts( $choices['diamond'], 'Lab-Grown or Natural' ) . '</select></label>';
			$h .= '<label class="tjs-quote__field"><span>Certified diamond</span><select name="cert">' . $opts( $choices['cert'] ) . '</select></label>';
		}
		$h .= '<label class="tjs-quote__field"><span>Quantity</span><input type="number" name="qty" value="1" min="1" max="20" inputmode="numeric"></label>';
		$h .= '<label class="tjs-quote__field"><span>Full name *</span><input type="text" name="name" required autocomplete="name"></label>';
		$h .= '<label class="tjs-quote__field"><span>Email *</span><input type="email" name="email" required autocomplete="email"></label>';
		$h .= '<label class="tjs-quote__field"><span>Phone / WhatsApp *</span><input type="tel" name="phone" required autocomplete="tel" placeholder="+971"></label>';
		$h .= '<label class="tjs-quote__field"><span>Preferred reply</span><select name="reply">' . $opts( $choices['reply'] ) . '</select></label>';
		$h .= '<label class="tjs-quote__field tjs-quote__field--wide"><span>Message (optional)</span><textarea name="message" rows="3" maxlength="1000" placeholder="Engraving, budget, delivery date…"></textarea></label>';
		$h .= '</div>';
		$h .= '<button type="submit" class="tjs-quote__submit">Request my quote</button>';
		$h .= '<p class="tjs-quote__status" role="status" aria-live="polite"></p>';
		$h .= '</form></section>';
		return $h;
	}
}

/* Custom order status "Quote requested". */
add_action( 'init', function () {
	register_post_status( 'wc-tjs-quote', array(
		'label'                     => 'Quote requested',
		'public'                    => false,
		'exclude_from_search'       => true,
		'show_in_admin_all_list'    => true,
		'show_in_admin_status_list' => true,
		/* translators: %s: count */
		'label_count'               => _n_noop( 'Quote requested <span class="count">(%s)</span>', 'Quote requested <span class="count">(%s)</span>' ),
	) );
} );
add_filter( 'wc_order_statuses', function ( $statuses ) {
	$out = array();
	foreach ( $statuses as $k => $v ) {
		if ( 'wc-pending' === $k ) {
			$out['wc-tjs-quote'] = 'Quote requested';
		}
		$out[ $k ] = $v;
	}
	if ( ! isset( $out['wc-tjs-quote'] ) ) {
		$out['wc-tjs-quote'] = 'Quote requested';
	}
	return $out;
} );
add_filter( 'wc_order_is_editable', function ( $editable, $order ) {
	return ( $order && $order->has_status( 'tjs-quote' ) ) ? true : $editable;
}, 10, 2 );

/* No price and no cart for quote products. */
add_filter( 'woocommerce_is_purchasable', function ( $purchasable, $product ) {
	return ( $product && tjs_quote_applies( $product->get_id() ) ) ? false : $purchasable;
}, 20, 2 );
add_filter( 'woocommerce_get_price_html', function ( $html, $product ) {
	return ( $product && tjs_quote_applies( $product->get_id() ) ) ? '<span class="tjs-price-on-request">Price on request</span>' : $html;
}, 20, 2 );

add_filter( 'body_class', function ( $classes ) {
	if ( function_exists( 'is_product' ) && is_product() && tjs_quote_applies( get_queried_object_id() ) ) {
		$classes[] = 'tjs-has-quote';
	}
	return $classes;
} );

/* Print the form after the add-to-cart widget (or after the price widget if there's none). */
add_action( 'template_redirect', function () {
	if ( is_admin() || ! function_exists( 'is_product' ) || ! is_product() ) {
		return;
	}
	$pid = get_queried_object_id();
	if ( ! tjs_quote_applies( $pid ) ) {
		return;
	}
	ob_start( function ( $html ) use ( $pid ) {
		if ( false !== strpos( $html, 'id="tjsQuote"' ) ) {
			return $html;
		}
		$product = wc_get_product( $pid );
		if ( ! $product ) {
			return $html;
		}
		foreach ( array( 'elementor-widget-rtsb-product-add-to-cart', 'elementor-widget-rtsb-product-price' ) as $widget ) {
			if ( ! preg_match( '#<div class="elementor-element elementor-element-[0-9a-f]+ [^"]*\b' . $widget . '\b[^"]*"#', $html, $m, PREG_OFFSET_CAPTURE ) ) {
				continue;
			}
			if ( ! preg_match_all( '#<(/?)div\b#i', $html, $tags, PREG_SET_ORDER | PREG_OFFSET_CAPTURE, $m[0][1] ) ) {
				continue;
			}
			$depth = 0;
			foreach ( $tags as $t ) {
				$depth += ( '/' === $t[1][0] ) ? -1 : 1;
				if ( 0 === $depth ) {
					$end = strpos( $html, '>', $t[0][1] );
					return substr_replace( $html, tjs_quote_form_html( $product ), $end + 1, 0 );
				}
			}
		}
		return $html;
	} );
}, 7 );

/* Handle a request. */
$tjs_quote_handler = function () {
	$fail = function ( $msg, $code = 400 ) {
		wp_send_json_error( array( 'message' => $msg ), $code );
	};
	if ( ! empty( $_POST['tjs_quote_website'] ) ) {
		wp_send_json_success( array( 'message' => 'Thank you.' ) );
	}
	$pid     = isset( $_POST['product_id'] ) ? absint( $_POST['product_id'] ) : 0;
	$product = $pid ? wc_get_product( $pid ) : null;
	if ( ! $product || ! tjs_quote_applies( $pid ) ) {
		$fail( 'This piece is not available for quotation.' );
	}
	$ip  = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '';
	$key = 'tjs_quote_rl_' . md5( $ip );
	$n   = (int) get_transient( $key );
	if ( $n >= 5 ) {
		$fail( 'Too many requests. Please try again later or message us on WhatsApp.', 429 );
	}
	$get     = function ( $k, $max = 200 ) {
		return isset( $_POST[ $k ] ) ? mb_substr( sanitize_text_field( wp_unslash( $_POST[ $k ] ) ), 0, $max ) : '';
	};
	$choices = tjs_quote_choices();
	$name    = $get( 'name', 120 );
	$email   = sanitize_email( $get( 'email', 160 ) );
	$phone   = preg_replace( '/[^0-9+ ()-]/', '', $get( 'phone', 40 ) );
	$colour  = in_array( $get( 'colour' ), $choices['colour'], true ) ? $get( 'colour' ) : 'As shown';
	$karat   = in_array( $get( 'karat' ), $choices['karat'], true ) ? $get( 'karat' ) : 'As shown';
	$reply   = in_array( $get( 'reply' ), $choices['reply'], true ) ? $get( 'reply' ) : 'WhatsApp';
	$qty     = max( 1, min( 20, absint( $get( 'qty', 4 ) ) ) );
	$message = isset( $_POST['message'] ) ? mb_substr( sanitize_textarea_field( wp_unslash( $_POST['message'] ) ), 0, 1000 ) : '';
	$diamond = '';
	$cert    = '';
	if ( tjs_quote_has_diamond( $product ) ) {
		$diamond = in_array( $get( 'diamond' ), $choices['diamond'], true ) ? $get( 'diamond' ) : '';
		$cert    = in_array( $get( 'cert' ), $choices['cert'], true ) ? $get( 'cert' ) : $choices['cert'][0];
		if ( '' === $diamond ) {
			$fail( 'Please choose lab-grown or natural diamonds.' );
		}
	}
	$size    = '';
	if ( tjs_quote_is_ring( $pid ) ) {
		$size = in_array( $get( 'ring_size' ), tjs_quote_ring_sizes(), true ) ? $get( 'ring_size' ) : '';
		if ( '' === $size ) {
			$fail( 'Please choose your ring size.' );
		}
	}
	if ( '' === $name || ! is_email( $email ) || strlen( preg_replace( '/\D/', '', $phone ) ) < 7 ) {
		$fail( 'Please enter your name, a valid email and a phone number.' );
	}
	set_transient( $key, $n + 1, HOUR_IN_SECONDS );

	$order = wc_create_order( array( 'created_via' => 'tjs-quote' ) );
	if ( is_wp_error( $order ) ) {
		$fail( 'Sorry, something went wrong. Please message us on WhatsApp.', 500 );
	}
	$item_id = $order->add_product( $product, $qty, array( 'subtotal' => 0, 'total' => 0 ) );
	$item    = $order->get_item( $item_id );
	if ( $item ) {
		if ( '' !== $size ) {
			$item->add_meta_data( 'Ring size', $size, true );
		}
		$item->add_meta_data( 'Gold colour', $colour, true );
		$item->add_meta_data( 'Karat', $karat, true );
		if ( '' !== $diamond ) {
			$item->add_meta_data( 'Diamond', $diamond, true );
			$item->add_meta_data( 'Certificate', $cert, true );
		}
		$item->save();
	}
	$parts = preg_split( '/\s+/', $name, 2 );
	$order->set_billing_first_name( $parts[0] );
	$order->set_billing_last_name( isset( $parts[1] ) ? $parts[1] : '' );
	$order->set_billing_email( $email );
	$order->set_billing_phone( $phone );
	$order->set_billing_country( 'AE' );
	$order->set_currency( get_woocommerce_currency() );
	$order->set_customer_note( trim( 'Preferred reply: ' . $reply . ( '' !== $message ? "\n\n" . $message : '' ) ) );
	$order->calculate_totals( false );
	$order->set_status( 'tjs-quote', 'Quote requested from the product page.' );
	$order->save();

	$reply_txt = ( 'WhatsApp' === $reply ) ? 'WhatsApp' : strtolower( $reply );
	$mailer  = WC()->mailer();
	$num     = $order->get_order_number();
	$summary = '<p><strong>' . esc_html( $product->get_name() ) . '</strong> × ' . (int) $qty . '</p><ul>'
		. ( '' !== $size ? '<li>Ring size: ' . esc_html( $size ) . '</li>' : '' )
		. '<li>Gold colour: ' . esc_html( $colour ) . '</li><li>Karat: ' . esc_html( $karat ) . '</li>'
		. ( '' !== $diamond ? '<li>Diamond: ' . esc_html( $diamond ) . '</li><li>Certificate: ' . esc_html( $cert ) . '</li>' : '' ) . '</ul>';
	$store_to = get_option( 'woocommerce_new_order_settings', array() );
	$store_to = ! empty( $store_to['recipient'] ) ? $store_to['recipient'] : get_option( 'admin_email' );
	$store_body = $summary
		. '<p>From: ' . esc_html( $name ) . '<br>Email: ' . esc_html( $email ) . '<br>Phone/WhatsApp: ' . esc_html( $phone ) . '<br>Preferred reply: ' . esc_html( $reply ) . '</p>'
		. ( '' !== $message ? '<p>Message:<br>' . nl2br( esc_html( $message ) ) . '</p>' : '' )
		. '<p><a href="' . esc_url( $order->get_edit_order_url() ) . '">Open quote #' . esc_html( $num ) . '</a> → enter the price, set "Pending payment", then Order actions → "Send order details to customer".</p>';
	$mailer->send( $store_to, 'New quote request #' . $num . ' — ' . $product->get_name(), $mailer->wrap_message( 'New quote request #' . $num, $store_body ), "Content-Type: text/html\r\n" );
	$cust_body = '<p>Hi ' . esc_html( $parts[0] ) . ',</p><p>Thank you for your quote request. We\'ll reply by ' . esc_html( $reply_txt ) . ' within 24 to 48 hours with today\'s price and a secure payment link.</p>'
		. $summary . '<p>Your reference: <strong>#' . esc_html( $num ) . '</strong></p>'
		. '<p>Questions? <a href="https://wa.me/971506513677">Message us on WhatsApp</a>.</p>';
	$mailer->send( $email, 'We received your quote request #' . $num, $mailer->wrap_message( 'Your quote request', $cust_body ), "Content-Type: text/html\r\n" );

	wp_send_json_success( array( 'message' => 'Thank you! Your quote request #' . $num . ' is with us. We\'ll reply by ' . $reply_txt . ' within 24 to 48 hours.' ) );
};
add_action( 'wp_ajax_tjs_quote_request', $tjs_quote_handler );
add_action( 'wp_ajax_nopriv_tjs_quote_request', $tjs_quote_handler );

/* Styles + submit script on quote products. */
add_action( 'wp_footer', function () {
	if ( ! function_exists( 'is_product' ) || ! is_product() || ! tjs_quote_applies( get_queried_object_id() ) ) {
		return;
	}
	?>
<style id="tjs-quote-css">
.tjs-quote{margin:24px 0;padding:24px;border:1px solid #e3d9c4;border-radius:18px;background:#fffdf8}
.tjs-quote__eyebrow{margin:0 0 6px;font-size:12px;font-weight:600;letter-spacing:.12em;color:#7A5A1C}
.tjs-quote__title{margin:0 0 8px;font-size:26px;line-height:1.2;color:#173B38}
.tjs-quote__intro{margin:0 0 18px;color:#4f5f5b;font-size:15px}
.tjs-quote__grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:14px 16px}
.tjs-quote__field{display:flex;flex-direction:column;gap:6px;margin:0}
.tjs-quote__field--wide{grid-column:1/-1}
.tjs-quote__field>span{font-size:12px;font-weight:600;letter-spacing:.06em;text-transform:uppercase;color:#173B38}
.tjs-quote input,.tjs-quote select,.tjs-quote textarea{width:100%;min-height:46px;padding:10px 14px;border:1px solid #cdd9d4;border-radius:12px;background:#fff;color:#173B38;font:inherit;font-size:15px}
.tjs-quote textarea{min-height:90px;resize:vertical}
.tjs-quote input:focus,.tjs-quote select:focus,.tjs-quote textarea:focus{outline:2px solid #1f7a6e;outline-offset:2px}
.tjs-quote__guide{align-self:flex-start;background:none!important;border:0!important;padding:0!important;color:#1f7a6e!important;font-size:13px!important;text-decoration:underline;cursor:pointer;min-height:auto!important;box-shadow:none!important}
.tjs-quote__submit{margin-top:18px;min-height:50px;padding:0 30px;border:0;border-radius:999px;background:#173B38;color:#fff;font-weight:600;letter-spacing:.06em;text-transform:uppercase;cursor:pointer}
.tjs-quote__submit[disabled]{opacity:.6;cursor:wait}
.tjs-quote__status{margin:12px 0 0;font-size:15px}
.tjs-quote__status.is-ok{color:#1f7a6e;font-weight:600}.tjs-quote__status.is-error{color:#b3261e}
.tjs-quote__hp{position:absolute!important;left:-9999px!important;width:1px;height:1px;overflow:hidden}
.tjs-quote .is-invalid{border-color:#b3261e}
.tjs-price-on-request{font-weight:600;color:#7A5A1C}
@media (max-width:767px){.tjs-quote{padding:18px}.tjs-quote__grid{grid-template-columns:1fr}.tjs-quote__submit{width:100%}}
</style>
<script id="tjs-quote-js">
(function () {
	var form = document.querySelector('#tjsQuote form'); if (!form) return;
	var bar = document.querySelector('.tjs-mobile-conversion--concierge a'); if (bar) { bar.setAttribute('href', '#tjsQuote'); bar.removeAttribute('target'); bar.removeAttribute('rel'); }
	var status = form.querySelector('.tjs-quote__status'), btn = form.querySelector('.tjs-quote__submit');
	form.addEventListener('submit', function (e) {
		e.preventDefault();
		var bad = []; form.querySelectorAll('[required]').forEach(function (f) { f.classList.remove('is-invalid'); if (!f.value || (f.type === 'email' && !/^\S+@\S+\.\S+$/.test(f.value))) { f.classList.add('is-invalid'); bad.push(f); } });
		if (bad.length) { status.className = 'tjs-quote__status is-error'; status.textContent = 'Please fill in the highlighted fields.'; bad[0].focus(); return; }
		btn.disabled = true; status.className = 'tjs-quote__status'; status.textContent = 'Sending…';
		fetch(<?php echo wp_json_encode( admin_url( 'admin-ajax.php' ) ); ?>, { method: 'POST', body: new FormData(form), credentials: 'same-origin' })
			.then(function (r) { return r.json(); })
			.then(function (j) {
				status.className = 'tjs-quote__status ' + (j.success ? 'is-ok' : 'is-error');
				status.textContent = (j.data && j.data.message) || (j.success ? 'Thank you!' : 'Sorry, something went wrong.');
				if (j.success) { form.querySelectorAll('input:not([type=hidden]),textarea').forEach(function (f) { if (f.name !== 'qty') f.value = ''; }); btn.disabled = true; } else { btn.disabled = false; }
			})
			.catch(function () { btn.disabled = false; status.className = 'tjs-quote__status is-error'; status.textContent = 'Network error. Please try again or message us on WhatsApp.'; });
	});
})();
</script>
	<?php
}, 30 );
