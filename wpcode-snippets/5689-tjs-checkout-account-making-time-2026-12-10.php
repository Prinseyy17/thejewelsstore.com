/**
 * TJS Checkout, account and making time, 2026-12-10. Owner: "Declare that every order will take 10 days in making till end",
 * "remake the checkout page", "the account page, please make it function properly", "Terms and Conditions in Checkout ... a pop-out".
 * 1. Making time (TJS_MAKING_DAYS): product pages, bag, checkout, order page, order emails, FAQ page.
 * 2. Checkout: details and payment on the left, the order (with photos) on the right; on phones the order folds away at the top.
 * 3. Checkout terms open in a pop-up with "I agree".
 * 4. Account: one layout for every account page (some fell into the blog layout), no duplicate title, a menu that fits,
 *    no Downloads / Payment methods (nothing uses them), shortcuts on the dashboard, customers choose a password when registering.
 * Live 10 Dec. Preview mode: TJS_CO2_LIVE false + cookie tjs_co2=preview. Undo: deactivate (snippet 5237's checkout box returns).
 */
if ( ! defined( 'TJS_CO2_LIVE' ) ) {
	define( 'TJS_CO2_LIVE', true );
}
if ( ! defined( 'TJS_MAKING_DAYS' ) ) {
	define( 'TJS_MAKING_DAYS', 10 );
}
if ( ! function_exists( 'tjs_co2_on' ) ) {
	function tjs_co2_on() {
		return TJS_CO2_LIVE || ( isset( $_COOKIE['tjs_co2'] ) && 'preview' === $_COOKIE['tjs_co2'] );
	}
	function tjs_making_text() {
		return sprintf( 'Every order takes %d days to make, from order to finish.', TJS_MAKING_DAYS );
	}
	function tjs_co2_is_checkout() {
		return function_exists( 'is_checkout' ) && is_checkout() && ! is_wc_endpoint_url( 'order-received' ) && ! is_wc_endpoint_url( 'order-pay' );
	}

	add_filter( 'body_class', function ( $c ) {
		if ( tjs_co2_on() ) {
			$c[] = 'tjs-co2';
		}
		return $c;
	} );

	/* ---------- 1. Making time ---------- */
	add_action( 'woocommerce_after_add_to_cart_form', function () {
		if ( tjs_co2_on() ) {
			echo '<p class="tjs-making"><b>Made in ' . (int) TJS_MAKING_DAYS . ' days</b><span>' . esc_html( tjs_making_text() ) . '</span></p>';
		}
	}, 20 );
	$tjs_making_row = function () {
		if ( tjs_co2_on() ) {
			echo '<tr class="tjs-making-row"><th>Making time</th><td data-title="Making time">' . (int) TJS_MAKING_DAYS . ' days</td></tr>';
		}
	};
	add_action( 'woocommerce_review_order_after_order_total', $tjs_making_row );
	add_action( 'woocommerce_cart_totals_after_order_total', $tjs_making_row );
	add_action( 'woocommerce_order_details_before_order_table', function ( $order ) {
		if ( tjs_co2_on() && $order && $order->has_status( array( 'pending', 'on-hold', 'processing' ) ) ) {
			echo '<p class="tjs-making"><b>Made in ' . (int) TJS_MAKING_DAYS . ' days</b><span>' . esc_html( tjs_making_text() ) . '</span></p>';
		}
	} );
	add_action( 'woocommerce_email_before_order_table', function ( $order, $to_admin, $plain ) {
		if ( ! TJS_CO2_LIVE || $to_admin || ! $order || ! $order->has_status( array( 'on-hold', 'processing' ) ) ) {
			return;
		}
		echo $plain ? esc_html( tjs_making_text() ) . "\n\n" : '<p><strong>' . esc_html( tjs_making_text() ) . '</strong></p>';
	}, 5, 3 );
	/* FAQ page: a question about it, copied from the invoice question's card. */
	add_filter( 'elementor/frontend/the_content', function ( $html ) {
		if ( ! tjs_co2_on() || ! is_page( 'faqs' ) || false !== strpos( $html, 'How long does my order take?' ) ) {
			return $html;
		}
		return preg_replace_callback( '#<article\b[^>]*elementor-element-60d9282\b[^>]*>.*?</article>#s', function ( $m ) {
			$new = preg_replace( '/ data-(interaction-)?id="[^"]*"/', '', $m[0] );
			$new = preg_replace( '#(<h3\b[^>]*>).*?(</h3>)#s', '$1How long does my order take?$2', $new );
			$new = preg_replace_callback( '#(<p\b[^>]*>).*?(</p>)#s', function ( $p ) {
				return $p[1] . esc_html( tjs_making_text() ) . ' UAE delivery is free.' . $p[2];
			}, $new );
			return $new . $m[0];
		}, $html, 1 );
	} );

	/* ---------- 1b. Sale policy (16 Dec, owner: "Yes, with faulty rule"). Same words on product pages, bag, checkout, the
	   Returns page, FAQ, Terms and the footer: change them together. ---------- */
	function tjs_sale_policy_text() {
		return 'After payment, we do not offer refunds. We can repair or re-purpose your piece. If a piece arrives faulty, your rights under UAE law still apply.';
	}
	function tjs_sale_policy_html() {
		return '<p class="tjs-making tjs-sale-policy"><b>All sales are final</b><span>' . esc_html( tjs_sale_policy_text() ) . ' <a href="' . esc_url( home_url( '/products-returns/' ) ) . '">Returns &amp; repairs</a></span></p>';
	}
	add_action( 'woocommerce_after_add_to_cart_form', function () {
		echo tjs_sale_policy_html();
	}, 21 );
	add_action( 'woocommerce_proceed_to_checkout', function () {
		echo tjs_sale_policy_html();
	}, 5 );
	/* Order emails to the customer that confirm a sale. Not on refund, cancelled or failed emails, nor orders from before the policy. */
	add_action( 'woocommerce_email_after_order_table', function ( $order, $to_admin, $plain, $email = null ) {
		$ids = array( 'customer_on_hold_order', 'customer_processing_order', 'customer_completed_order', 'customer_invoice' );
		if ( $to_admin || ! is_a( $order, 'WC_Order' ) || ! is_object( $email ) || ! in_array( $email->id, $ids, true ) ) {
			return;
		}
		$made = $order->get_date_created();
		if ( $made && $made->date( 'Y-m-d' ) < '2026-12-16' ) {
			return;
		}
		$link = home_url( '/products-returns/' );
		if ( $plain ) {
			echo "\nAll sales are final. " . esc_html( tjs_sale_policy_text() ) . "\nReturns & repairs: " . esc_url_raw( $link ) . "\n\n";
			return;
		}
		echo '<div style="margin:0 0 24px;padding:14px 18px;background:#FFF9EE;border:1px solid #ECE3D2;border-radius:12px;color:#173B38"><p style="margin:0 0 6px"><strong>All sales are final</strong></p><p style="margin:0">'
			. esc_html( tjs_sale_policy_text() ) . ' <a href="' . esc_url( $link ) . '" style="color:#0B5A4F;text-decoration:underline">Returns &amp; repairs</a></p></div>';
	}, 15, 4 );
	/* The old Money-back Guarantee page is a draft now; its address leads to the Returns page. */
	add_action( 'template_redirect', function () {
		$path = trim( (string) wp_parse_url( isset( $_SERVER['REQUEST_URI'] ) ? wp_unslash( $_SERVER['REQUEST_URI'] ) : '', PHP_URL_PATH ), '/' );
		if ( 'money-back-guarantee' === $path && ! is_preview() ) {
			wp_safe_redirect( home_url( '/products-returns/' ), 301 );
			exit;
		}
	}, 0 );

	/* ---------- 2. Checkout ---------- */
	add_filter( 'woocommerce_cart_item_name', function ( $name, $item ) {
		if ( ! tjs_co2_on() || ! tjs_co2_is_checkout() || empty( $item['data'] ) || false !== strpos( $name, 'tjs-co-thumb' ) ) {
			return $name;
		}
		return '<span class="tjs-co-thumb">' . $item['data']->get_image( 'woocommerce_gallery_thumbnail', array( 'alt' => '' ) ) . '</span><span class="tjs-co-name">' . $name . '</span>';
	}, 30, 2 );
	add_action( 'woocommerce_review_order_before_payment', function () {
		if ( ! tjs_co2_on() ) {
			return;
		}
		$i = array(
			'clock'  => '<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3.2 2"/>',
			'truck'  => '<path d="M2.5 6.5h11v10h-11zM13.5 10h4l3 3.2v3.3h-7z"/><circle cx="7" cy="17.5" r="1.8"/><circle cx="17" cy="17.5" r="1.8"/>',
			'lock'   => '<rect x="5" y="11" width="14" height="9.5" rx="2"/><path d="M8 11V8a4 4 0 0 1 8 0v3"/>',
			'return' => '<path d="M4 9h10a5.5 5.5 0 0 1 0 11H8"/><path d="M7.5 5.5 4 9l3.5 3.5"/>',
		);
		$l = array(
			array( 'clock', 'Made in ' . TJS_MAKING_DAYS . ' days', tjs_making_text() ),
			array( 'truck', 'Free UAE delivery', 'Tracked and carefully packed.' ),
			array( 'lock', 'Secure payment', 'Card, Tabby or bank transfer. Nothing is submitted until you press Place order.' ),
			array( 'return', 'All sales are final', tjs_sale_policy_text() ),
		);
		echo '<ul class="tjs-co-trust">';
		foreach ( $l as $x ) {
			echo '<li><svg viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . $i[ $x[0] ] . '</svg><div><b>' . esc_html( $x[1] ) . '</b><span>' . esc_html( $x[2] ) . '</span></div></li>';
		}
		echo '</ul>';
	}, 6 );

	/* ---------- 4. Account ---------- */
	add_filter( 'woocommerce_account_menu_items', function ( $items ) {
		if ( tjs_co2_on() ) {
			unset( $items['downloads'], $items['payment-methods'] );
		}
		return $items;
	}, 999 );
	add_filter( 'pre_option_woocommerce_registration_generate_password', function ( $v ) {
		if ( ! tjs_co2_on() || is_admin() ) {
			return $v;
		}
		if ( isset( $_POST['register'] ) || ( did_action( 'wp' ) && function_exists( 'is_account_page' ) && is_account_page() ) ) {
			return 'no';
		}
		return $v;
	} );
	add_action( 'woocommerce_before_lost_password_form', function () {
		if ( tjs_co2_on() ) {
			echo '<h1 class="tjs-acc-h">Reset your password</h1>';
		}
	} );
	add_action( 'woocommerce_before_lost_password_confirmation_message', function () {
		if ( tjs_co2_on() ) {
			echo '<h1 class="tjs-acc-h">Check your email</h1>';
		}
	} );
	add_action( 'woocommerce_before_reset_password_form', function () {
		if ( tjs_co2_on() ) {
			echo '<h1 class="tjs-acc-h">Choose a new password</h1>';
		}
	} );
	add_filter( 'elementor/widget/render_content', function ( $html, $widget ) {
		if ( ! tjs_co2_on() || ! function_exists( 'is_account_page' ) || ! is_account_page() ) {
			return $html;
		}
		if ( 'rtsb-account-login' === $widget->get_name() && ! is_user_logged_in() ) {
			return '<header class="tjs-acc-intro"><h1>Your account</h1><p>Log in to see your orders and saved addresses, or register in a moment.</p></header>' . $html;
		}
		if ( 'rtsb-account-dashboard' === $widget->get_name() ) {
			$l = array(
				array( wc_get_account_endpoint_url( 'orders' ), 'Your orders', 'See what you have ordered and its status' ),
				array( wc_get_account_endpoint_url( 'edit-address' ), 'Addresses', 'Where we deliver and bill' ),
				array( wc_get_account_endpoint_url( 'edit-account' ), 'Your details', 'Name, email and password' ),
				array( home_url( '/wishlist/' ), 'Wishlist', 'Pieces you have saved' ),
			);
			$html .= '<div class="tjs-acc-cards">';
			foreach ( $l as $x ) {
				$html .= '<a href="' . esc_url( $x[0] ) . '"><b>' . esc_html( $x[1] ) . '</b><span>' . esc_html( $x[2] ) . '</span></a>';
			}
			$html .= '</div>';
		}
		return $html;
	}, 10, 2 );

	/* ---------- Styles ---------- */
	add_action( 'wp_head', function () {
		if ( ! tjs_co2_on() || ! function_exists( 'is_woocommerce' ) ) {
			return;
		}
		echo '<style id="tjs-making-css">.tjs-making{display:flex;flex-wrap:wrap;gap:2px 10px;margin:14px 0 0!important;padding:12px 16px;border:1px solid #E4DAC6;border-left:3px solid #B8873C;border-radius:12px;background:#FFFDF8;font-size:15px;line-height:1.45;color:#45605B}.tjs-making b{color:#034D49;font-weight:700}.tjs-making-row th,.tjs-making-row td{color:#7A5A1C!important}.tjs-sale-policy a{color:#7A5A1C!important;text-decoration:underline!important}.wc-proceed-to-checkout .tjs-sale-policy{margin:0 0 16px!important}.tjs-footer-links+.tjs-footer-policy,.tjs-footer-policy{margin:14px 0 0!important;padding:12px 0 0!important;border-top:1px solid rgba(255,249,240,.22);font-size:14px!important;line-height:1.55!important}</style>';
		if ( is_checkout() ) {
			?>
<style id="tjs-co2-css">
html body.tjs-co2:not(#x):not(#y) .elementor-3570{--ink:#14231F;--deep:#034D49;--teal:#0B665A;--gold:#B8873C;--line:#E4DAC6;--soft:#4A5B57}
/* Title and steps */
html body.tjs-co2:not(#x):not(#y) .elementor-3570 .elementor-element-557864f{text-align:center;width:100%}
html body.tjs-co2:not(#x):not(#y) .elementor-3570 .elementor-element-557864f h1{text-align:center!important;font-size:clamp(34px,4vw,48px)!important;margin:0!important}
html body.tjs-co2:not(#x):not(#y) .tjs-co-steps{list-style:none!important;display:flex;justify-content:center;gap:12px;margin:14px 0 0!important;padding:0!important;font-size:14px;color:#5C6B67}
html body.tjs-co2:not(#x):not(#y) .tjs-co-steps li{display:flex;align-items:center;gap:12px;margin:0!important;white-space:nowrap}
html body.tjs-co2:not(#x):not(#y) .tjs-co-steps li+li::before{content:"";width:34px;height:1px;background:#CDBB92}
html body.tjs-co2:not(#x):not(#y) .tjs-co-steps a{color:#0B665A!important;text-decoration:underline;text-underline-offset:4px}
html body.tjs-co2:not(#x):not(#y) .tjs-co-steps [aria-current]{color:#034D49;font-weight:700}
html body.tjs-co2:not(#x):not(#y) .elementor-3570 .elementor-element-ad26b11{margin-bottom:8px!important}
/* Details and payment left, the order right */
html body.tjs-co2:not(#x):not(#y) .elementor-3570 .elementor-element-993f829>.elementor-container{display:grid!important;grid-template-columns:minmax(0,1fr) minmax(360px,420px);grid-template-rows:auto auto auto auto 1fr;gap:20px 32px;max-width:1180px!important;margin:0 auto!important;align-items:start}
html body.tjs-co2:not(#x):not(#y) .elementor-3570 .elementor-element-691c68a,html body.tjs-co2:not(#x):not(#y) .elementor-3570 .elementor-element-691c68a>.elementor-widget-wrap,html body.tjs-co2:not(#x):not(#y) .elementor-3570 .elementor-element-d03adc1,html body.tjs-co2:not(#x):not(#y) .elementor-3570 .elementor-element-d03adc1>.elementor-widget-wrap{display:contents!important}
html body.tjs-co2:not(#x):not(#y) .elementor-3570 .elementor-element-993f829 .elementor-widget{width:100%!important;margin:0!important;min-width:0}
html body.tjs-co2:not(#x):not(#y) .elementor-3570 .elementor-element-a5cfcca{grid-column:1;grid-row:1}
html body.tjs-co2:not(#x):not(#y) .elementor-3570 .elementor-element-7936556{grid-column:1;grid-row:2}
html body.tjs-co2:not(#x):not(#y) .elementor-3570 .elementor-element-4f2284d{grid-column:1;grid-row:3}
html body.tjs-co2:not(#x):not(#y) .elementor-3570 .elementor-element-e8954bf{grid-column:1;grid-row:4}
html body.tjs-co2:not(#x):not(#y) .elementor-3570 .elementor-element-99ca425{grid-column:2;grid-row:1/span 5;position:sticky;top:24px}
/* Cards */
html body.tjs-co2:not(#x):not(#y) .elementor-3570 .rtsb-form-billing,html body.tjs-co2:not(#x):not(#y) .elementor-3570 .rtsb-form-order-note,html body.tjs-co2:not(#x):not(#y) .elementor-3570 .rtsb-form-shipping,html body.tjs-co2:not(#x):not(#y) .elementor-3570 #payment,html body.tjs-co2:not(#x):not(#y) .elementor-3570 .rtsb-checkout-order-review{background:#fff!important;border:1px solid var(--line)!important;border-radius:20px!important;box-shadow:0 10px 30px rgba(3,77,73,.06)!important;padding:28px 30px!important;margin:0!important;box-sizing:border-box}
html body.tjs-co2:not(#x):not(#y) .elementor-3570 .woocommerce-shipping-fields,html body.tjs-co2:not(#x):not(#y) .elementor-3570 .woocommerce-additional-fields{border:0!important;padding:0!important;margin:0!important;background:transparent!important}
html body.tjs-co2:not(#x):not(#y) .elementor-3570 .rtsb-form-shipping{padding:20px 30px!important}
html body.tjs-co2:not(#x):not(#y) .elementor-3570 .woocommerce-billing-fields>h3,html body.tjs-co2:not(#x):not(#y) .elementor-3570 #order_review_heading,html body.tjs-co2:not(#x):not(#y) .elementor-3570 #payment::before{font-size:26px!important;line-height:1.2!important;color:var(--deep)!important;margin:0 0 20px!important;padding:0!important}
html body.tjs-co2:not(#x):not(#y) .elementor-3570 .form-row input.input-text,html body.tjs-co2:not(#x):not(#y) .elementor-3570 .form-row select,html body.tjs-co2:not(#x):not(#y) .elementor-3570 .form-row textarea{border-radius:12px!important;background:#FFFDF8!important}
html body.tjs-co2:not(#x):not(#y) .elementor-3570 .form-row input.input-text:focus,html body.tjs-co2:not(#x):not(#y) .elementor-3570 .form-row select:focus,html body.tjs-co2:not(#x):not(#y) .elementor-3570 .form-row textarea:focus{border-color:var(--teal)!important;box-shadow:0 0 0 3px rgba(11,102,90,.16)!important;outline:0!important;background:#fff!important}
/* The order */
html body.tjs-co2:not(#x):not(#y) .elementor-3570 .rtsb-checkout-order-review{border-top:3px solid var(--gold)!important}
html body.tjs-co2:not(#x):not(#y) .elementor-3570 #order_review thead{display:none!important}
html body.tjs-co2:not(#x):not(#y) .elementor-3570 #order_review tr.cart_item td.product-name{position:relative;padding:4px 12px 18px 88px!important;min-height:76px;font-size:15px!important;vertical-align:top!important}
html body.tjs-co2:not(#x):not(#y) .elementor-3570 #order_review tr.cart_item td.product-total{padding:4px 0 18px!important;vertical-align:top!important;white-space:nowrap}
html body.tjs-co2:not(#x):not(#y) .elementor-3570 #order_review tr.cart_item+tr.cart_item td{padding-top:18px!important}
html body.tjs-co2:not(#x):not(#y) .elementor-3570 .tjs-co-thumb{position:absolute;left:0;top:4px;width:72px}
html body.tjs-co2:not(#x):not(#y) .elementor-3570 tr.cart_item+tr.cart_item .tjs-co-thumb{top:18px}
html body.tjs-co2:not(#x):not(#y) .elementor-3570 .tjs-co-thumb img{display:block;width:72px!important;height:72px!important;object-fit:cover;border-radius:12px;border:1px solid var(--line);background:#FFF9F0;margin:0!important}
html body.tjs-co2:not(#x):not(#y) .elementor-3570 .tjs-co-name{font-weight:600}
html body.tjs-co2:not(#x):not(#y) .elementor-3570 #order_review dl.variation{display:block!important;margin:8px 0 0!important;font-size:13.5px!important;line-height:1.55!important;color:var(--soft)!important}
html body.tjs-co2:not(#x):not(#y) .elementor-3570 #order_review dl.variation dt{display:inline!important;float:none!important;margin:0!important;padding:0!important;font-weight:600!important;font-size:inherit!important;color:inherit!important}
html body.tjs-co2:not(#x):not(#y) .elementor-3570 #order_review dl.variation dd{display:inline!important;float:none!important;margin:0!important;padding:0!important;font-size:inherit!important;color:inherit!important}
html body.tjs-co2:not(#x):not(#y) .elementor-3570 #order_review dl.variation dd p{display:inline!important;margin:0!important;font-size:inherit!important;line-height:inherit!important;color:inherit!important}
html body.tjs-co2:not(#x):not(#y) .elementor-3570 #order_review dl.variation dd::after{content:"";display:block}
html body.tjs-co2:not(#x):not(#y) .elementor-3570 #order_review dl.variation a{color:#7A5A1C!important;text-decoration:underline}
html body.tjs-co2:not(#x):not(#y) .elementor-3570 #order_review .tjs-making-row th,html body.tjs-co2:not(#x):not(#y) .elementor-3570 #order_review .tjs-making-row td{border:0!important;padding:12px 14px!important;background:#FFF6E3!important;font-weight:700!important;font-size:14px!important;text-transform:none!important;letter-spacing:0!important}
html body.tjs-co2:not(#x):not(#y) .elementor-3570 #order_review .tjs-making-row th{border-radius:12px 0 0 12px}
html body.tjs-co2:not(#x):not(#y) .elementor-3570 #order_review .tjs-making-row td{border-radius:0 12px 12px 0;text-align:right!important}
html body.tjs-co2:not(#x):not(#y) .elementor-3570 #order_review .order-total th,html body.tjs-co2:not(#x):not(#y) .elementor-3570 #order_review .order-total td{vertical-align:middle!important;padding-bottom:18px!important}
.tjs-co-fold{display:none}
/* Payment and place order */
html body.tjs-co2:not(#x):not(#y) .elementor-3570 .rtsb-checkout-payment{display:flex!important;flex-direction:column;gap:20px}
html body.tjs-co2:not(#x):not(#y) .elementor-3570 #payment{order:1}
html body.tjs-co2:not(#x):not(#y) .elementor-3570 .tjs-co-trust{order:2;list-style:none!important;display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:18px 24px;margin:0!important;padding:4px 6px!important}
html body.tjs-co2:not(#x):not(#y) .tjs-co-trust li{display:flex;gap:12px;margin:0!important;color:#0B665A}
html body.tjs-co2:not(#x):not(#y) .tjs-co-trust svg{flex:0 0 24px;margin-top:1px;color:#8C6228}
html body.tjs-co2:not(#x):not(#y) .tjs-co-trust b{display:block;font-size:15px;line-height:1.35;color:#034D49}
html body.tjs-co2:not(#x):not(#y) .tjs-co-trust span{display:block;font-size:13.5px;line-height:1.5;color:#4A5B57}
html body.tjs-co2:not(#x):not(#y) .elementor-3570 #payment li.wc_payment_method{border-radius:14px!important}
html body.tjs-co2:not(#x):not(#y) .elementor-3570 #payment li.wc_payment_method:has(>input:checked){border-color:var(--teal)!important;box-shadow:0 0 0 1px var(--teal)!important}
html body.tjs-co2:not(#x):not(#y) .elementor-3570 #payment #place_order{min-height:60px!important;border-radius:999px!important;background:linear-gradient(135deg,#0B665A,#034D49)!important;font-size:17px!important;letter-spacing:.04em!important;margin-top:18px!important}
html body.tjs-co2:not(#x):not(#y) .elementor-3570 #payment #place_order:hover{background:#034D49!important}
html body.tjs-co2:not(#x):not(#y) .elementor-3570 #payment .woocommerce-terms-and-conditions{display:none!important}
html body.tjs-co2:not(#x):not(#y) .tjs-co-trust svg,html body.tjs-co2:not(#x):not(#y) .tjs-co-trust svg *{fill:none!important}
html body.tjs-co2:not(#x):not(#y) .elementor-3570 #order_review table,html body.tjs-co2:not(#x):not(#y) .elementor-3570 #order_review tbody,html body.tjs-co2:not(#x):not(#y) .elementor-3570 #order_review tfoot,html body.tjs-co2:not(#x):not(#y) .elementor-3570 #order_review tr.cart_item,html body.tjs-co2:not(#x):not(#y) .elementor-3570 #order_review tr.cart_item td{display:block!important;width:100%!important;box-sizing:border-box}
html body.tjs-co2:not(#x):not(#y) .elementor-3570 #order_review tr.cart_item td.product-name{padding:4px 0 6px 88px!important;border:0!important}
html body.tjs-co2:not(#x):not(#y) .elementor-3570 #order_review tr.cart_item td.product-total{padding:0 0 18px 88px!important;text-align:left!important;border:0!important}
html body.tjs-co2:not(#x):not(#y) .elementor-3570 #order_review tr.cart_item+tr.cart_item{border-top:1px solid #E4DAC6}
html body.tjs-co2:not(#x):not(#y) .elementor-3570 #order_review tr.cart_item+tr.cart_item td.product-name{padding-top:18px!important}
html body.tjs-co2:not(#x):not(#y) .elementor-3570 #order_review tr.cart_item+tr.cart_item td.product-total{padding-top:0!important}
html body.tjs-co2:not(#x):not(#y) .elementor-3570 #order_review tfoot tr{display:flex!important;justify-content:space-between;align-items:center;gap:16px;border-top:1px solid #E4DAC6}
html body.tjs-co2:not(#x):not(#y) .elementor-3570 #order_review tfoot tr th,html body.tjs-co2:not(#x):not(#y) .elementor-3570 #order_review tfoot tr td{display:block!important;width:auto!important;border:0!important;padding:14px 0!important}
html body.tjs-co2:not(#x):not(#y) .elementor-3570 #order_review tfoot tr td{text-align:right!important}
html body.tjs-co2:not(#x):not(#y) .elementor-3570 #order_review tfoot tr.tjs-making-row{border:0;border-radius:12px;background:#FFF6E3}
html body.tjs-co2:not(#x):not(#y) .elementor-3570 #order_review tfoot tr.tjs-making-row th,html body.tjs-co2:not(#x):not(#y) .elementor-3570 #order_review tfoot tr.tjs-making-row td{padding:12px 14px!important;background:none!important}
/* Terms pop-up */
dialog.tjs-terms{width:min(680px,calc(100vw - 32px));max-width:none;max-height:min(80vh,760px);margin:auto;padding:0;border:0;border-radius:20px;background:#FFFDF8;color:#14231F;box-shadow:0 30px 80px rgba(3,40,36,.35);overflow:hidden;font-family:"DM Sans",sans-serif}
dialog.tjs-terms[open]{display:flex;flex-direction:column}
dialog.tjs-terms::backdrop{background:rgba(3,40,36,.55)}
.tjs-terms__top{display:flex;align-items:center;justify-content:space-between;gap:16px;padding:20px 24px;border-bottom:1px solid #E4DAC6}
.tjs-terms__top h2{margin:0!important;font-size:24px!important;line-height:1.2!important;color:#034D49!important}
.tjs-terms__x{flex:0 0 44px;width:44px;height:44px;border:1px solid #E4DAC6!important;border-radius:50%!important;background:#fff!important;color:#034D49!important;font-size:24px!important;line-height:1!important;padding:0!important;cursor:pointer}
.tjs-terms__body{flex:1 1 auto;min-height:0;overflow:auto;padding:8px 24px 24px;font-size:15px;line-height:1.65;overscroll-behavior:contain}
.tjs-terms__body h2,.tjs-terms__body h3{font-size:17px!important;line-height:1.35!important;margin:22px 0 6px!important;color:#034D49!important}
.tjs-terms__body p{margin:0 0 10px!important;font-size:15px!important;color:#33443F!important}
.tjs-terms__foot{display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:12px;padding:16px 24px;border-top:1px solid #E4DAC6;background:#fff}
.tjs-terms__foot a{color:#0B665A!important;text-decoration:underline;font-size:14px}
.tjs-terms__ok{min-height:48px;padding:0 28px!important;border:0!important;border-radius:999px!important;background:#0B665A!important;color:#fff!important;font-size:16px!important;font-weight:700!important;cursor:pointer}
.tjs-terms button:focus-visible,.tjs-terms a:focus-visible{outline:3px solid #B8873C!important;outline-offset:2px}
html.tjs-terms-open{overflow:hidden}
@media (max-width:1023px){
html body.tjs-co2:not(#x):not(#y) .elementor-3570 .elementor-element-993f829>.elementor-container{display:flex!important;flex-direction:column;gap:16px;align-items:stretch}
html body.tjs-co2:not(#x):not(#y) .elementor-3570 .elementor-element-99ca425{order:-1;position:static}
html body.tjs-co2:not(#x):not(#y) .elementor-3570 #order_review_heading{display:none!important}
html body.tjs-co2:not(#x):not(#y) .elementor-3570 .tjs-co-fold{display:flex!important;align-items:center;justify-content:space-between;gap:12px;width:100%;min-height:44px;margin:0!important;padding:0!important;border:0!important;background:none!important;color:#034D49!important;font:700 16px/1.3 "DM Sans",sans-serif!important;text-transform:none!important;letter-spacing:0!important;box-shadow:none!important;cursor:pointer}
.tjs-co-fold i{display:inline-block;width:9px;height:9px;margin-left:8px;border:solid #8C6228;border-width:0 2px 2px 0;transform:translateY(-3px) rotate(45deg);transition:transform .2s}
.tjs-co-fold[aria-expanded=true] i{transform:translateY(2px) rotate(225deg)}
html body.tjs-co2:not(#x):not(#y) .elementor-3570 .tjs-co-folded #order_review{display:none!important}
html body.tjs-co2:not(#x):not(#y) .elementor-3570 #order_review{margin-top:16px!important}
}
@media (max-width:767px){
html body.tjs-co2:not(#x):not(#y) .elementor-3570 .rtsb-form-billing,html body.tjs-co2:not(#x):not(#y) .elementor-3570 .rtsb-form-order-note,html body.tjs-co2:not(#x):not(#y) .elementor-3570 #payment,html body.tjs-co2:not(#x):not(#y) .elementor-3570 .rtsb-checkout-order-review{padding:20px 18px!important;border-radius:16px!important}
html body.tjs-co2:not(#x):not(#y) .elementor-3570 .rtsb-checkout-order-review{padding:10px 18px!important}
html body.tjs-co2:not(#x):not(#y) .elementor-3570 .rtsb-form-shipping{padding:16px 18px!important;border-radius:16px!important}
html body.tjs-co2:not(#x):not(#y) .elementor-3570 .tjs-co-trust{grid-template-columns:1fr;gap:14px}
html body.tjs-co2:not(#x):not(#y) .tjs-co-steps{gap:8px;font-size:13px}
html body.tjs-co2:not(#x):not(#y) .tjs-co-steps li{gap:8px}
html body.tjs-co2:not(#x):not(#y) .tjs-co-steps li+li::before{width:14px}
.tjs-terms__top,.tjs-terms__foot{padding:14px 18px}.tjs-terms__body{padding:4px 18px 18px}.tjs-terms__ok{flex:1 1 100%;order:-1}
}
@media (prefers-reduced-motion:reduce){.tjs-co-fold i{transition:none}}
</style>
			<?php
		}
		if ( is_account_page() ) {
			?>
<style id="tjs-acc2-css">
/* Same frame on every account page */
html body.tjs-co2.woocommerce-account:not(#x):not(#y) #content.site-content{padding-top:28px!important;padding-bottom:72px!important}
html body.tjs-co2.woocommerce-account:not(#x):not(#y) .rtsb-top-spacing-160{padding-top:0!important}
html body.tjs-co2.woocommerce-account:not(#x):not(#y) #sidebar{display:none!important}
html body.tjs-co2.woocommerce-account:not(#x):not(#y) #primary>.container{max-width:1180px!important;width:100%!important;padding:0 24px!important;margin:0 auto!important}
html body.tjs-co2.woocommerce-account:not(#x):not(#y) #primary>.container>.row>*{flex:0 0 100%!important;max-width:100%!important;width:100%!important}
html body.tjs-co2.woocommerce-account:not(#x):not(#y) .elementor-top-section>.elementor-container{max-width:1180px!important;margin:0 auto!important;padding:0 24px!important;box-sizing:border-box}
html body.tjs-co2.woocommerce-account:not(#x):not(#y) .elementor-inner-section{border:0!important;box-shadow:none!important;background:transparent!important;padding:0!important;margin:0!important}
html body.tjs-co2.woocommerce-account:not(#x):not(#y) .elementor-column>.elementor-widget-wrap{padding:0!important;border:0!important}
html body.tjs-co2.woocommerce-account.logged-in:not(#x):not(#y) .elementor-col-33 .elementor-widget-heading{display:none!important}
html body.tjs-co2.woocommerce-account:not(#x):not(#y) .tjs-page-heading{margin:0 0 16px!important;padding:0!important;border:0!important;background:none!important;box-shadow:none!important;text-align:left!important}
html body.tjs-co2.woocommerce-account:not(#x):not(#y) .tjs-page-heading p{margin:0 0 4px!important;text-align:left!important;color:#7A5A1C!important;font-size:13px!important}
html body.tjs-co2.woocommerce-account:not(#x):not(#y) .tjs-page-heading h1{margin:0!important;text-align:left!important;font-size:clamp(28px,3vw,36px)!important;line-height:1.15!important}
/* Menu */
html body.tjs-co2.woocommerce-account:not(#x):not(#y) .woocommerce-MyAccount-navigation{width:100%!important;max-width:none!important;float:none!important;padding:10px!important;overflow:visible!important;border:1px solid #E4DAC6!important;border-radius:18px!important;background:#fff!important}
html body.tjs-co2.woocommerce-account:not(#x):not(#y) .woocommerce-MyAccount-navigation ul{display:flex!important;flex-direction:column;gap:4px!important;min-width:0!important;width:auto!important;margin:0!important;padding:0!important}
html body.tjs-co2.woocommerce-account:not(#x):not(#y) .woocommerce-MyAccount-navigation li{margin:0!important;padding:0!important;border:0!important;background:none!important;display:block!important;width:auto!important}
html body.tjs-co2.woocommerce-account:not(#x):not(#y) .woocommerce-MyAccount-navigation li>.icon,html body.tjs-co2.woocommerce-account:not(#x):not(#y) .woocommerce-MyAccount-navigation li>.icon *{display:none!important}
html body.tjs-co2.woocommerce-account:not(#x):not(#y) .woocommerce-MyAccount-navigation-link--downloads,html body.tjs-co2.woocommerce-account:not(#x):not(#y) .woocommerce-MyAccount-navigation-link--payment-methods{display:none!important}
html body.tjs-co2.woocommerce-account:not(#x):not(#y) .woocommerce-MyAccount-navigation li a{display:flex!important;align-items:center;min-height:46px!important;padding:8px 16px!important;border-radius:12px!important;font-size:16px!important;font-weight:600!important;white-space:nowrap}
html body.tjs-co2.woocommerce-account:not(#x):not(#y) .woocommerce-MyAccount-navigation li:not(.is-active) a:hover{background:#EEF6F3!important;color:#034D49!important}
html body.tjs-co2.woocommerce-account:not(#x):not(#y) .woocommerce-MyAccount-navigation li.is-active a{background:#0B665A!important;color:#fff!important}
/* Content card */
html body.tjs-co2.woocommerce-account.logged-in:not(#x):not(#y) .elementor-col-66>.elementor-widget-wrap,html body.tjs-co2.woocommerce-account.logged-in:not(#x):not(#y) .entry-content>.woocommerce>.woocommerce-MyAccount-content{background:#fff!important;border:1px solid #E4DAC6!important;border-radius:20px!important;box-shadow:0 10px 30px rgba(3,77,73,.06)!important;padding:30px 32px!important;box-sizing:border-box;align-content:flex-start;width:100%!important;float:none!important;min-width:0}
html body.tjs-co2.woocommerce-account.logged-in:not(#x):not(#y) .elementor-col-66 .elementor-widget,html body.tjs-co2.woocommerce-account.logged-in:not(#x):not(#y) .elementor-col-66 .rtsb-myacount-page,html body.tjs-co2.woocommerce-account.logged-in:not(#x):not(#y) .elementor-col-66 form.woocommerce-EditAccountForm{border:0!important;box-shadow:none!important;background:none!important;padding:0!important;margin:0!important;width:100%!important}
html body.tjs-co2.woocommerce-account.logged-in:not(#x):not(#y) .elementor-col-66 h2{font-size:26px!important;color:#034D49!important;margin:0 0 18px!important}
html body.tjs-co2.woocommerce-account:not(#x):not(#y) .woocommerce-MyAccount-content>.wc-block-components-notice-banner,html body.tjs-co2.woocommerce-account:not(#x):not(#y) .wc-block-components-notice-banner{border-radius:12px!important;margin:0 0 18px!important;font-size:16px!important}
html body.tjs-co2.woocommerce-account:not(#x):not(#y) .wc-block-components-notice-banner>svg{background:none!important;flex:0 0 24px}
html body.tjs-co2.woocommerce-account:not(#x):not(#y) .woocommerce-Address{width:100%!important;float:none!important;padding:20px!important;border:1px solid #E4DAC6;border-radius:16px;background:#FFFDF8;box-sizing:border-box}
html body.tjs-co2.woocommerce-account:not(#x):not(#y) .woocommerce-Address-title{display:flex!important;justify-content:space-between;align-items:center;gap:12px;margin-bottom:10px}
html body.tjs-co2.woocommerce-account:not(#x):not(#y) .woocommerce-Address-title h3{margin:0!important;font-size:20px!important}
html body.tjs-co2.woocommerce-account:not(#x):not(#y) .woocommerce-Address-title a{float:none!important;color:#0B665A!important;text-decoration:underline}
html body.tjs-co2.woocommerce-account:not(#x):not(#y) .rtsb-myacount-page table.shop_table{width:100%!important}
.tjs-acc-cards{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:14px;margin-top:24px}
html body .tjs-acc-cards a{display:block;padding:18px 20px;border:1px solid #E4DAC6;border-radius:16px;background:#FFFDF8;color:#4A5B57!important;text-decoration:none!important;transition:border-color .2s,transform .2s}
html body .tjs-acc-cards a:hover{border-color:#0B665A;transform:translateY(-2px)}
.tjs-acc-cards b{display:block;font-size:17px;color:#034D49}.tjs-acc-cards span{display:block;font-size:14px;line-height:1.45}
html body.tjs-co2.woocommerce-account:not(#x):not(#y) .elementor-widget-rtsb-account-dashboard .rtsb-myacount-page>p:nth-of-type(2){display:none!important}
html body.tjs-co2.woocommerce-account:not(#x):not(#y) .elementor-top-section{padding-top:24px!important}
html body.tjs-co2.woocommerce-account:not(#x):not(#y) mark{background:none!important;color:#034D49!important;font-weight:700;padding:0!important}
html body.tjs-co2.woocommerce-account:not(#x):not(#y) .elementor-widget-rtsb-account-order-download:not(:has(.rtsb-myacount-page>*)),html body.tjs-co2.woocommerce-account:not(#x):not(#y) .elementor-widget-rtsb-account-order-note:not(:has(.rtsb-myacount-page>*)),html body.tjs-co2.woocommerce-account:not(#x):not(#y) .elementor-widget-rtsb-account-order-again:not(:has(.rtsb-myacount-page>*)){display:none!important}
html body.tjs-co2.woocommerce-account:not(#x):not(#y) .rtsb-myacount-page .tjs-making{margin:8px 0 22px!important}
html body.tjs-co2.woocommerce-account:not(#x):not(#y) .table-cell-order-actions{white-space:nowrap}
html body.tjs-co2.woocommerce-account:not(#x):not(#y) .table-cell-order-actions a.button{display:inline-flex!important;align-items:center;justify-content:center;width:auto!important;height:auto!important;min-height:40px!important;margin:2px 6px 2px 0!important;padding:8px 18px!important;border:1px solid #0B665A!important;border-radius:999px!important;background:#0B665A!important;color:#fff!important;font-size:14px!important;line-height:1.2!important;text-indent:0!important}
html body.tjs-co2.woocommerce-account:not(#x):not(#y) .table-cell-order-actions a.button span{display:inline!important;visibility:visible!important;opacity:1!important;position:static!important;width:auto!important;height:auto!important;clip:auto!important;font-size:14px!important;color:inherit!important;background:none!important}
html body.tjs-co2.woocommerce-account:not(#x):not(#y) .table-cell-order-actions a.button::before,html body.tjs-co2.woocommerce-account:not(#x):not(#y) .table-cell-order-actions a.button::after{content:none!important}
html body.tjs-co2.woocommerce-account:not(#x):not(#y) .table-cell-order-actions a.button.invoice{background:#fff!important;color:#0B665A!important}
html body.tjs-co2.woocommerce-account:not(#x):not(#y) .order-status-data{background:#FFF6E3!important;color:#7A5A1C!important;border:1px solid #E7CF9C!important;border-radius:999px!important;font-weight:700}
html body.tjs-co2.woocommerce-account:not(#x):not(#y) .rtsb-wc-address.woocommerce-MyAccount-content{padding:0!important;border:0!important;background:none!important;box-shadow:none!important;width:100%!important;float:none!important}
html body.tjs-co2.woocommerce-account:not(#x):not(#y) .address-description p{margin:0 0 18px!important}
html body.tjs-co2.woocommerce-account:not(#x):not(#y) .elementor-col-66 .elementor-inner-section .elementor-column-gap-default:has(>.elementor-col-50){display:grid!important;grid-template-columns:repeat(auto-fit,minmax(240px,1fr));gap:18px}
html body.tjs-co2.woocommerce-account:not(#x):not(#y) .elementor-col-66 .elementor-inner-section .elementor-col-50{width:100%!important;max-width:none!important}
html body.tjs-co2.woocommerce-account:not(#x):not(#y) .woocommerce-Address-title h3{text-align:left!important}
html body.tjs-co2.woocommerce-account:not(#x):not(#y) .rtsb-myacount-page table.shop_table th,html body.tjs-co2.woocommerce-account:not(#x):not(#y) .rtsb-myacount-page table.shop_table tr,html body.tjs-co2.woocommerce-account:not(#x):not(#y) .rtsb-myacount-page table.shop_table tfoot td{background:#FFFDF8!important}
html body.tjs-co2.woocommerce-account:not(#x):not(#y) .rtsb-myacount-page a.order-actions-button{display:inline-flex!important;padding:9px 20px!important;border:1px solid #0B665A!important;border-radius:999px!important;background:#fff!important;color:#0B665A!important}
html body.tjs-co2.woocommerce-account:not(#x):not(#y) .elementor-widget-rtsb-account-order-status::after,html body.tjs-co2.woocommerce-account:not(#x):not(#y) .elementor-widget-rtsb-account-order-status *::after,html body.tjs-co2.woocommerce-account:not(#x):not(#y) .elementor-widget-rtsb-account-order-status::before,html body.tjs-co2.woocommerce-account:not(#x):not(#y) .elementor-widget-rtsb-account-order-status *::before{content:none!important}
html body.tjs-co2.woocommerce-account:not(#x):not(#y) .woocommerce-column__title{margin:26px 0 14px!important}
@media (max-width:767px){html body.tjs-co2.woocommerce-account:not(#x):not(#y) .rtsb-account-table td{padding-left:14px!important;padding-right:14px!important}}
/* Login and register */
html body.tjs-co2:not(#x):not(#y) .tjs-acc-intro{text-align:center;margin:0 auto 28px;max-width:560px}
html body.tjs-co2:not(#x):not(#y) .tjs-acc-intro h1,html body.tjs-co2:not(#x):not(#y) .tjs-acc-h{margin:0 0 8px!important;font-size:clamp(32px,4vw,44px)!important;line-height:1.15!important;color:#034D49!important}
html body.tjs-co2:not(#x):not(#y) .tjs-acc-intro p{margin:0!important;font-size:16px;color:#4A5B57!important}
html body.tjs-co2.woocommerce-account:not(#x):not(#y):not(.logged-in) #customer_login{display:grid!important;grid-template-columns:repeat(2,minmax(0,1fr));gap:28px;max-width:980px;margin:0 auto!important;align-items:stretch}
html body.tjs-co2.woocommerce-account:not(#x):not(#y):not(.logged-in) #customer_login::before,html body.tjs-co2.woocommerce-account:not(#x):not(#y):not(.logged-in) #customer_login::after{content:none!important;display:none!important}
html body.tjs-co2.woocommerce-account:not(#x):not(#y):not(.logged-in) #customer_login>div{width:100%!important;max-width:none!important;float:none!important;border:1px solid #E4DAC6!important;border-radius:20px!important;background:#fff!important;box-shadow:0 10px 30px rgba(3,77,73,.06);padding:30px 32px!important;margin:0!important;box-sizing:border-box}
html body.tjs-co2.woocommerce-account:not(#x):not(#y):not(.logged-in) #customer_login>div::before,html body.tjs-co2.woocommerce-account:not(#x):not(#y):not(.logged-in) #customer_login>div::after{content:none!important;display:none!important}
html body.tjs-co2.woocommerce-account:not(#x):not(#y):not(.logged-in) #customer_login h2{font-size:26px!important;margin:0 0 18px!important;color:#034D49!important}
html body.tjs-co2.woocommerce-account:not(#x):not(#y):not(.logged-in) #customer_login form{border:0!important;box-shadow:none!important;background:none!important;padding:0!important;margin:0!important}
html body.tjs-co2.woocommerce-account:not(#x):not(#y):not(.logged-in) #customer_login .form-row{padding:0!important;margin:0 0 18px!important}
html body.tjs-co2.woocommerce-account:not(#x):not(#y):not(.logged-in) #customer_login button[type=submit]{width:100%!important;min-height:54px!important;margin:12px 0 0!important}
/* Reset password */
html body.tjs-co2.woocommerce-lost-password:not(#x):not(#y) .entry-content>.woocommerce{max-width:560px;margin:0 auto;padding:34px 34px 30px;border:1px solid #E4DAC6;border-radius:20px;background:#fff;box-shadow:0 10px 30px rgba(3,77,73,.06);box-sizing:border-box}
html body.tjs-co2.woocommerce-lost-password:not(#x):not(#y) .entry-content form{border:0!important;box-shadow:none!important;padding:0!important;margin:0!important;background:none!important}
html body.tjs-co2.woocommerce-lost-password:not(#x):not(#y) .entry-content form .form-row{width:100%!important;float:none!important;padding:0!important;margin:0 0 16px!important}
html body.tjs-co2.woocommerce-lost-password:not(#x):not(#y) .entry-content form button[type=submit]{width:100%!important;min-height:54px!important}
@media (min-width:1024px){
html body.tjs-co2.woocommerce-account.logged-in:not(#x):not(#y) .elementor-top-section>.elementor-container,html body.tjs-co2.woocommerce-account.logged-in:not(#x):not(#y) #primary .entry-content>.woocommerce:has(>.rtsb-custom-wc-nav){display:grid!important;grid-template-columns:260px minmax(0,1fr);gap:0 36px;align-items:start}
html body.tjs-co2.woocommerce-account.logged-in:not(#x):not(#y) .elementor-top-section>.elementor-container>.elementor-top-column{width:100%!important;max-width:none!important;min-width:0}
html body.tjs-co2.woocommerce-account.logged-in:not(#x):not(#y) #primary .entry-content>.woocommerce>.tjs-page-heading,html body.tjs-co2.woocommerce-account.logged-in:not(#x):not(#y) #primary .entry-content>.woocommerce>.rtsb-custom-wc-nav{grid-column:1}
html body.tjs-co2.woocommerce-account.logged-in:not(#x):not(#y) #primary .entry-content>.woocommerce>.woocommerce-MyAccount-content{grid-column:2;grid-row:1/span 3}
}
@media (max-width:1023px){
html body.tjs-co2.woocommerce-account:not(#x):not(#y) .elementor-top-section>.elementor-container{display:block!important}
html body.tjs-co2.woocommerce-account:not(#x):not(#y) .elementor-top-section>.elementor-container>.elementor-top-column{width:100%!important;max-width:100%!important}
html body.tjs-co2.woocommerce-account:not(#x):not(#y) .woocommerce-MyAccount-navigation{margin-bottom:20px!important}
html body.tjs-co2.woocommerce-account:not(#x):not(#y) .woocommerce-MyAccount-navigation ul{flex-direction:row;flex-wrap:wrap}
html body.tjs-co2.woocommerce-account:not(#x):not(#y) .woocommerce-MyAccount-navigation li{flex:1 1 auto!important}
html body.tjs-co2.woocommerce-account:not(#x):not(#y) .woocommerce-MyAccount-navigation li a{justify-content:center;padding:8px 14px!important;font-size:15px!important}
}
@media (max-width:767px){
html body.tjs-co2.woocommerce-account:not(#x):not(#y) #content.site-content{padding-top:24px!important}
html body.tjs-co2.woocommerce-account:not(#x):not(#y) .elementor-top-section>.elementor-container,html body.tjs-co2.woocommerce-account:not(#x):not(#y) #primary>.container{padding:0 16px!important}
html body.tjs-co2.woocommerce-account:not(#x):not(#y):not(.logged-in) #customer_login{grid-template-columns:1fr;gap:18px}
html body.tjs-co2.woocommerce-account:not(#x):not(#y):not(.logged-in) #customer_login>div{padding:22px 18px!important}
html body.tjs-co2.woocommerce-account.logged-in:not(#x):not(#y) .elementor-col-66>.elementor-widget-wrap,html body.tjs-co2.woocommerce-account.logged-in:not(#x):not(#y) .entry-content>.woocommerce>.woocommerce-MyAccount-content,html body.tjs-co2.woocommerce-lost-password:not(#x):not(#y) .entry-content>.woocommerce{padding:22px 18px!important}
.tjs-acc-cards{grid-template-columns:1fr}
}
</style>
			<?php
		}
	}, 100000 );

	/* ---------- Checkout script: terms pop-up (3) and the folding order on phones ---------- */
	add_action( 'wp_footer', function () {
		if ( ! tjs_co2_on() || ! tjs_co2_is_checkout() ) {
			return;
		}
		?>
<script id="tjs-co2-js">
(function(){
var d=document,dlg,last;
function build(src,href){
 dlg=d.createElement('dialog');dlg.className='tjs-terms';dlg.setAttribute('aria-labelledby','tjsTermsH');
 dlg.innerHTML='<div class="tjs-terms__top"><h2 id="tjsTermsH">Terms and conditions</h2><button type="button" class="tjs-terms__x" aria-label="Close">×</button></div><div class="tjs-terms__body" tabindex="0"></div><div class="tjs-terms__foot"><a target="_blank" rel="noopener">Open the full page</a><button type="button" class="tjs-terms__ok">I agree</button></div>';
 var b=dlg.querySelector('.tjs-terms__body');b.innerHTML=src.innerHTML;
 [].forEach.call(b.querySelectorAll('[id]'),function(e){e.removeAttribute('id');});
 var h=b.querySelector('h1');if(h){var p=h.previousElementSibling;if(p&&/legal information/i.test(p.textContent))p.remove();h.remove();}
 dlg.querySelector('.tjs-terms__foot a').href=href;
 dlg.querySelector('.tjs-terms__x').onclick=function(){dlg.close();};
 dlg.querySelector('.tjs-terms__ok').onclick=function(){var t=d.getElementById('terms');if(t){if(!t.checked)t.click();last=t;}dlg.close();};
 dlg.addEventListener('click',function(e){if(e.target===dlg)dlg.close();});
 dlg.addEventListener('close',function(){d.documentElement.classList.remove('tjs-terms-open');if(last&&last.focus)last.focus();});
 d.body.appendChild(dlg);
}
/* Runs before WooCommerce's own handler, which unfolded the terms inside the form. */
d.addEventListener('click',function(e){
 var a=e.target.closest&&e.target.closest('a.woocommerce-terms-and-conditions-link');if(!a||!window.HTMLDialogElement)return;
 var src=d.querySelector('.woocommerce-terms-and-conditions');if(!src||!src.textContent.trim())return;
 e.preventDefault();e.stopImmediatePropagation();last=a;if(!dlg)build(src,a.href);
 dlg.showModal();d.documentElement.classList.add('tjs-terms-open');dlg.querySelector('.tjs-terms__body').scrollTop=0;
},true);
function fold(){
 var w=d.querySelector('.rtsb-checkout-order-review');if(!w)return;var b=w.querySelector('.tjs-co-fold');
 if(!b){b=d.createElement('button');b.type='button';b.className='tjs-co-fold';b.setAttribute('aria-expanded','false');b.setAttribute('aria-controls','order_review');b.innerHTML='<span>Your order<i aria-hidden="true"></i></span><b></b>';w.insertBefore(b,w.firstChild);w.classList.add('tjs-co-folded');
  b.onclick=function(){var o=w.classList.toggle('tjs-co-folded');b.setAttribute('aria-expanded',o?'false':'true');};}
 var t=w.querySelector('.order-total .amount');if(t)b.lastChild.textContent=t.textContent.replace(/\s+/g,' ').trim().replace(/(\d)([A-Z])/,'$1 $2');
}
var h=d.querySelector('.elementor-element-557864f');if(h&&!d.querySelector('.tjs-co-steps'))h.insertAdjacentHTML('beforeend','<ol class="tjs-co-steps" aria-label="Checkout steps"><li><a href="<?php echo esc_url( wc_get_cart_url() ); ?>">Bag</a></li><li aria-current="step">Details and payment</li><li>Order placed</li></ol>');
fold();if(window.jQuery)jQuery(d.body).on('updated_checkout',fold);
})();
</script>
		<?php
	}, 100 );
	/* ---------- 5. Order placed page, 2026-12-11 ----------
	 * ShopBuilder's thank-you template never prints the bank details, so a bank-transfer order shows them here
	 * (and on the order's account page) while it waits for payment. Account comes from WooCommerce > Payments > Bank transfer. */
	add_action( 'woocommerce_order_details_before_order_table', function ( $order ) {
		static $done = false;
		if ( $done || ! tjs_co2_on() || ! is_a( $order, 'WC_Order' ) || 'bacs' !== $order->get_payment_method() || ! $order->has_status( 'on-hold' ) ) {
			return;
		}
		$accounts = array_filter( (array) get_option( 'woocommerce_bacs_accounts', array() ), 'is_array' );
		if ( ! $accounts ) {
			return;
		}
		$done  = true;
		$total = number_format( (float) $order->get_total(), wc_get_price_decimals() );
		$total = preg_replace( '/\.0+$/', '', $total ) . ' ' . $order->get_currency();
		echo '<section class="tjs-bank" aria-label="Bank transfer details"><h2>Pay by bank transfer</h2>';
		echo '<p>Please transfer <b translate="no">' . esc_html( $total ) . '</b> to this account, with your order number <b>' . esc_html( $order->get_order_number() ) . '</b> as the payment reference.</p>';
		foreach ( $accounts as $a ) {
			$rows = array(
				'Account name'   => 'account_name',
				'Bank'           => 'bank_name',
				'Account number' => 'account_number',
				'IBAN'           => 'iban',
				'SWIFT / BIC'    => 'bic',
			);
			echo '<dl translate="no">';
			foreach ( $rows as $label => $key ) {
				$v = isset( $a[ $key ] ) ? trim( (string) $a[ $key ] ) : '';
				if ( '' === $v ) {
					continue;
				}
				if ( 'iban' === $key ) {
					$v = trim( chunk_split( preg_replace( '/\s+/', '', $v ), 4, ' ' ) );
				}
				echo '<div><dt>' . esc_html( $label ) . '</dt><dd><span>' . esc_html( $v ) . '</span>';
				if ( in_array( $key, array( 'account_number', 'iban' ), true ) ) {
					echo '<button type="button" class="tjs-bank-copy" data-copy="' . esc_attr( preg_replace( '/\s+/', '', $v ) ) . '" aria-label="' . esc_attr( 'Copy ' . $label ) . '">Copy</button>';
				}
				echo '</dd></div>';
			}
			echo '</dl>';
		}
		echo '</section>';
	}, 5 );
	add_action( 'wp_head', function () {
		if ( ! tjs_co2_on() || ! function_exists( 'is_wc_endpoint_url' ) || ! ( is_wc_endpoint_url( 'order-received' ) || is_wc_endpoint_url( 'view-order' ) ) ) {
			return;
		}
		?>
<style id="tjs-placed-css">
.tjs-bank{margin:8px 0 18px;padding:22px 24px;border:1px solid #E7CF9C;border-radius:16px;background:#FFF6E3;color:#1F2F2C;box-sizing:border-box;font-size:16px;line-height:1.5}
html body.tjs-co2:not(#x):not(#y) .tjs-bank h2{margin:0 0 6px!important;font-size:22px!important;line-height:1.2!important;color:#034D49!important;text-align:left!important}
html body.tjs-co2:not(#x):not(#y) .tjs-bank p{margin:0 0 14px!important;font-size:16px!important;color:#1F2F2C!important;text-align:left!important}
.tjs-bank dl{margin:0;background:#fff;border:1px solid #E4DAC6;border-radius:12px;overflow:hidden}
.tjs-bank dl+dl{margin-top:12px}
.tjs-bank dl div{display:grid;grid-template-columns:150px minmax(0,1fr);gap:4px 16px;align-items:center;padding:10px 16px}
.tjs-bank dl div+div{border-top:1px solid #EFE7D8}
.tjs-bank dt{margin:0;font-size:14px;font-weight:500;color:#5C6B67}
.tjs-bank dd{margin:0;display:flex;align-items:center;justify-content:space-between;gap:12px;font-weight:700;min-width:0}
.tjs-bank dd span{overflow-wrap:anywhere;min-width:0}
html body.tjs-co2:not(#x):not(#y) .tjs-bank-copy{flex:0 0 auto;min-height:44px!important;min-width:84px;width:auto!important;padding:6px 16px!important;border:1px solid #0B665A!important;border-radius:999px!important;background:#fff!important;color:#0B665A!important;font-size:14px!important;font-weight:600!important;line-height:1.2!important;box-shadow:none!important;text-transform:none!important;letter-spacing:0!important}
html body.tjs-co2:not(#x):not(#y) .tjs-bank-copy:hover{background:#0B665A!important;color:#fff!important}
@media (max-width:600px){.tjs-bank{padding:18px 16px}.tjs-bank dl div{grid-template-columns:1fr;padding:10px 14px}}
html body.tjs-co2.woocommerce-order-received:not(#x):not(#y) .elementor-523>.elementor-top-section{padding-top:32px!important;padding-bottom:72px!important;margin-top:0!important}
html body.tjs-co2.woocommerce-order-received:not(#x):not(#y) .elementor-523>.elementor-top-section>.elementor-container{max-width:860px!important;margin:0 auto!important}
html body.tjs-co2.woocommerce-order-received:not(#x):not(#y) .elementor-element-ddfd205{border:1px solid #E4DAC6!important;border-radius:22px!important;background:#fff!important;box-shadow:0 10px 30px rgba(3,77,73,.06)!important;padding:40px!important}
html body.tjs-co2.woocommerce-order-received:not(#x):not(#y) .elementor-element-ddfd205 .elementor-inner-section,html body.tjs-co2.woocommerce-order-received:not(#x):not(#y) .elementor-element-ddfd205 .elementor-widget-wrap{padding:0!important;margin-top:0!important;border:0!important}
html body.tjs-co2.woocommerce-order-received:not(#x):not(#y) .woocommerce-thankyou-order-received{margin:0!important;font-family:Philosopher,Georgia,serif!important;font-weight:700!important;font-size:clamp(28px,4vw,38px)!important;line-height:1.2!important;color:#034D49!important;text-align:center!important;text-wrap:balance}
html body.tjs-co2.woocommerce-order-received:not(#x):not(#y) .elementor-element-f49aa21{margin:0!important}
html body.tjs-co2.woocommerce-order-received:not(#x):not(#y) .elementor-element-f49aa21 p{max-width:56ch;margin:0 auto!important;font-size:16px!important;line-height:1.6!important;color:#5C6B67!important;text-align:center!important}
html body.tjs-co2.woocommerce-order-received:not(#x):not(#y) .elementor-element-b13803d>.elementor-container{display:flex!important;flex-wrap:wrap!important;justify-content:center;gap:6px 32px;max-width:none!important;padding:16px 0!important}
html body.tjs-co2.woocommerce-order-received:not(#x):not(#y) .elementor-element-b13803d .elementor-column{width:auto!important;flex:0 0 auto!important}
html body.tjs-co2.woocommerce-order-received:not(#x):not(#y) .elementor-element-b13803d ul{margin:0!important;padding:0!important;border:0!important}
html body.tjs-co2.woocommerce-order-received:not(#x):not(#y) .elementor-element-b13803d li{margin:0!important;padding:0!important;border:0!important;font-size:16px!important;line-height:1.5!important;font-weight:400!important;color:#5C6B67!important;text-transform:none!important}
html body.tjs-co2.woocommerce-order-received:not(#x):not(#y) .elementor-element-b13803d li strong{display:inline!important;font-size:16px!important;font-weight:700!important;color:#034D49!important}
html body.tjs-co2.woocommerce-order-received:not(#x):not(#y) .elementor-element-517c75e .tjs-making{margin:0 0 18px!important}
html body.tjs-co2.woocommerce-order-received:not(#x):not(#y) table.order_details{width:100%!important;margin:0!important;border:1px solid #E4DAC6!important;border-radius:14px!important;border-collapse:separate!important;border-spacing:0!important;overflow:hidden;background:#fff!important}
html body.tjs-co2.woocommerce-order-received:not(#x):not(#y) table.order_details th,html body.tjs-co2.woocommerce-order-received:not(#x):not(#y) table.order_details td{padding:13px 18px!important;border:0!important;border-top:1px solid #EFE7D8!important;background:#fff!important;font-size:16px!important;line-height:1.45!important;color:#1F2F2C!important;text-align:left!important;vertical-align:middle!important;overflow-wrap:anywhere}
html body.tjs-co2.woocommerce-order-received:not(#x):not(#y) table.order_details tr>:last-child{width:46%!important}
html body.tjs-co2.woocommerce-order-received:not(#x):not(#y) table.order_details thead th{border-top:0!important;background:#FFFDF8!important;font-size:14px!important;font-weight:600!important;color:#5C6B67!important}
html body.tjs-co2.woocommerce-order-received:not(#x):not(#y) table.order_details tfoot th{font-weight:500!important;color:#5C6B67!important}
html body.tjs-co2.woocommerce-order-received:not(#x):not(#y) table.order_details a:not(.button){color:#034D49!important;font-weight:600}
html body.tjs-co2.woocommerce-order-received:not(#x):not(#y) table.order_details a.order-actions-button{display:inline-flex!important;align-items:center;margin:0!important;height:auto!important;min-height:44px;white-space:nowrap!important;line-height:1.2!important;padding:8px 22px!important;border:1px solid #0B665A!important;border-radius:999px!important;background:#fff!important;color:#0B665A!important;font-size:15px!important;font-weight:600!important}
html body.tjs-co2.woocommerce-order-received:not(#x):not(#y) table.order_details a.order-actions-button:hover{background:#0B665A!important;color:#fff!important}
html body.tjs-co2.woocommerce-order-received:not(#x):not(#y) .elementor-element-7bba05e{margin-top:20px!important}
html body.tjs-co2.woocommerce-order-received:not(#x):not(#y) .elementor-element-7bba05e>.elementor-container{display:grid!important;grid-template-columns:repeat(auto-fit,minmax(240px,1fr));gap:18px;max-width:none!important}
html body.tjs-co2.woocommerce-order-received:not(#x):not(#y) .elementor-element-7bba05e>.elementor-container>.elementor-column{width:100%!important;max-width:none!important}
html body.tjs-co2.woocommerce-order-received:not(#x):not(#y) .elementor-element-7bba05e .woocommerce-customer-details{height:100%;margin:0!important;padding:20px!important;border:1px solid #E4DAC6!important;border-radius:16px!important;background:#FFFDF8!important;box-sizing:border-box}
html body.tjs-co2.woocommerce-order-received:not(#x):not(#y) .elementor-element-7bba05e .elementor-widget-container{height:100%;margin:0!important;padding:0!important}
html body.tjs-co2.woocommerce-order-received:not(#x):not(#y) .woocommerce-customer-details h2{margin:0 0 8px!important;padding:0!important;border:0!important;background:none!important;font-family:Philosopher,Georgia,serif!important;font-size:20px!important;line-height:1.2!important;color:#034D49!important;text-align:left!important}
html body.tjs-co2.woocommerce-order-received:not(#x):not(#y) .woocommerce-customer-details address{margin:0!important;padding:0!important;border:0!important;font-size:16px!important;font-style:normal!important;line-height:1.55!important;color:#1F2F2C!important;overflow-wrap:anywhere}
html body.tjs-co2.woocommerce-order-received:not(#x):not(#y) .woocommerce-customer-details address p{margin:4px 0 0!important}
@media (max-width:1024px){html body.tjs-co2.woocommerce-order-received:not(#x):not(#y) .elementor-523>.elementor-top-section{padding-top:84px!important}}
@media (max-width:600px){html body.tjs-co2.woocommerce-order-received:not(#x):not(#y) .elementor-element-ddfd205{padding:24px 16px!important}html body.tjs-co2.woocommerce-order-received:not(#x):not(#y) table.order_details th,html body.tjs-co2.woocommerce-order-received:not(#x):not(#y) table.order_details td{padding:12px!important}}
</style>
		<?php
	}, 120 );
	add_action( 'wp_footer', function () {
		if ( ! tjs_co2_on() || ! function_exists( 'is_wc_endpoint_url' ) || ! ( is_wc_endpoint_url( 'order-received' ) || is_wc_endpoint_url( 'view-order' ) ) ) {
			return;
		}
		?>
<script id="tjs-placed-js">
document.addEventListener('click',function(e){var b=e.target.closest&&e.target.closest('.tjs-bank-copy');if(!b)return;
function pick(){var r=document.createRange(),s=getSelection();r.selectNodeContents(b.previousElementSibling);s.removeAllRanges();s.addRange(r);}
if(!navigator.clipboard){pick();return;}
navigator.clipboard.writeText(b.dataset.copy).then(function(){b.textContent='Copied';setTimeout(function(){b.textContent='Copy';},2000);},pick);});
</script>
		<?php
	}, 100 );

	/* 6. Card payment notice, 2026-12-14. Owner: after a customer picks Card or Online Payment, show in red that the method is not ready and point to bank transfer.
	 * The PayTabs plugin prints its own description (no WooCommerce hook), so a script adds the note to its box; WooCommerce shows that box only for the chosen method,
	 * and redraws it when the order updates, so the script adds it again each time. Undo: delete this block. */
	add_action( 'wp_footer', function () {
		if ( ! function_exists( 'tjs_co2_is_checkout' ) || ! tjs_co2_is_checkout() ) {
			return;
		}
		?>
<script id="tjs-pay-note-js">
(function(){var T="This method is under process. You are welcome to settle by bank transfer.";
function add(){var b=document.querySelector(".payment_box.payment_method_paytabs_all");if(!b||b.querySelector(".tjs-pay-note"))return;
var p=document.createElement("p");p.className="tjs-pay-note";p.setAttribute("role","alert");p.textContent=T;p.style.cssText="color:#b3261e;font-weight:600;margin:10px 0 0";b.appendChild(p);}
add();document.addEventListener("change",function(e){if(e.target&&e.target.name==="payment_method")add();});
if(window.jQuery)jQuery(document.body).on("updated_checkout payment_method_selected",add);})();
</script>
		<?php
	}, 120 );
}

/* 7. Bank transfer details at checkout, 2026-12-14. Owner: "Put this in the bank transfer segment please".
   Shows the company and bank details from the Bank transfer "Instructions" setting (WooCommerce > Settings > Payments)
   inside the Bank Transfer option at checkout, so customers see them before ordering. Nothing is hard-coded here:
   edit the Instructions setting to change them. */
add_filter( 'woocommerce_gateway_description', function ( $desc, $id ) {
	if ( 'bacs' !== $id || is_admin() || ! function_exists( 'WC' ) || ! WC()->payment_gateways() ) {
		return $desc;
	}
	$gws = WC()->payment_gateways()->payment_gateways();
	$ins = isset( $gws['bacs'] ) ? trim( (string) $gws['bacs']->get_option( 'instructions' ) ) : '';
	if ( '' === $ins ) {
		return $desc;
	}
	return "Pay by bank transfer to the account below. Please use your order number as the payment reference; you will see it as soon as your order is placed.\n\n" . $ins;
}, 20, 2 );
