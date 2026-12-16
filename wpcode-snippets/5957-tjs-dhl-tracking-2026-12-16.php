/**
 * TJS DHL tracking — 2026-12-16 (WPCode PHP snippet, location: Run Everywhere).
 * Owner: "Yes, build tracking". Adds a "DHL tracking" box to the order screen in wp-admin. Type the DHL tracking number and
 * press Update: the number is kept on the order, shown on the customer's order page and in their order emails, and, if the
 * box is ticked, emailed to the customer once with a link to DHL's tracking page.
 * No DHL account details or API keys are used. Nothing is booked with DHL.
 * Order metas: _tjs_dhl_tracking (number), _tjs_dhl_emailed (number|date of the last email).
 * "Preview email" opens the email in a new tab and sends nothing. Undo: deactivate; the numbers stay on the orders.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'tjs_dhl_clean' ) ) {

	/* DHL Express waybill: 10 digits. Piece numbers: JD / JJD followed by digits. Anything else returns ''. */
	function tjs_dhl_clean( $raw ) {
		$n = strtoupper( preg_replace( '/[\s\-]+/', '', (string) $raw ) );
		return preg_match( '/^(?:\d{10}|J?JD\d{10,30})$/', $n ) ? $n : '';
	}

	function tjs_dhl_number( $order ) {
		return is_a( $order, 'WC_Order' ) ? tjs_dhl_clean( $order->get_meta( '_tjs_dhl_tracking' ) ) : '';
	}

	function tjs_dhl_url( $number ) {
		return 'https://www.dhl.com/ae-en/home/tracking/tracking-express.html?submit=1&tracking-id=' . rawurlencode( $number );
	}

	function tjs_dhl_box_html( $number ) {
		return '<div class="tjs-dhl-track" style="margin:0 0 20px;padding:14px 18px;background:#FFF9EE;border:1px solid #ECE3D2;border-radius:12px;color:#173B38">'
			. '<p style="margin:0 0 6px"><strong>Your parcel is with DHL Express</strong></p>'
			. '<p style="margin:0 0 6px">Tracking number: ' . esc_html( $number ) . '</p>'
			. '<p style="margin:0"><a href="' . esc_url( tjs_dhl_url( $number ) ) . '" target="_blank" rel="noopener" style="color:#0B5A4F;font-weight:700;text-decoration:underline">Track your parcel</a></p></div>';
	}

	function tjs_dhl_email_subject( $order ) {
		return sprintf( 'Your order #%s is on its way', $order->get_order_number() );
	}

	function tjs_dhl_email_html( $order, $number ) {
		$name = trim( (string) $order->get_billing_first_name() );
		$body = '<p>' . ( '' !== $name ? 'Hello ' . esc_html( $name ) . ',' : 'Hello,' ) . '</p>'
			. '<p>Your order #' . esc_html( $order->get_order_number() ) . ' from The Jewels Store has been handed to DHL Express.</p>'
			. tjs_dhl_box_html( $number )
			. '<p>It can take a few hours before DHL shows the first update. Please have someone available to receive the parcel.</p>'
			. '<p>Questions? <a href="' . esc_url( home_url( '/contact-us/' ) ) . '">Contact us</a> and we will help.</p>';
		return WC()->mailer()->wrap_message( 'Your order is on its way', $body );
	}

	function tjs_dhl_metabox( $post_or_order ) {
		$order = is_a( $post_or_order, 'WP_Post' ) ? wc_get_order( $post_or_order->ID ) : $post_or_order;
		if ( ! is_a( $order, 'WC_Order' ) ) {
			return;
		}
		$number = tjs_dhl_number( $order );
		$sent   = explode( '|', (string) $order->get_meta( '_tjs_dhl_emailed' ) );
		$done   = '' !== $number && $sent[0] === $number;
		wp_nonce_field( 'tjs_dhl_save', 'tjs_dhl_nonce' );
		echo '<p><label for="tjs_dhl_tracking">DHL tracking number</label><input type="text" id="tjs_dhl_tracking" name="tjs_dhl_tracking" value="' . esc_attr( $number ) . '" autocomplete="off" style="width:100%" placeholder="10 digits"></p>';
		echo '<p><label><input type="checkbox" name="tjs_dhl_email" value="1"' . ( $done ? '' : ' checked' ) . '> Email the tracking link to the customer</label></p>';
		echo '<p class="description">Press Update to save' . ( $done ? '. Already emailed on ' . esc_html( isset( $sent[1] ) ? $sent[1] : '' ) . '. Tick the box to send it again.' : ' and send.' ) . '</p>';
		$preview = wp_nonce_url( admin_url( 'admin-ajax.php?action=tjs_dhl_preview&order=' . ( '' !== $number ? $order->get_id() : 'sample' ) ), 'tjs_dhl_preview' );
		echo '<p>' . ( '' !== $number ? '<a href="' . esc_url( tjs_dhl_url( $number ) ) . '" target="_blank" rel="noopener">Open in DHL</a> | ' : '' )
			. '<a href="' . esc_url( $preview ) . '" target="_blank" rel="noopener">' . ( '' !== $number ? 'Preview email' : 'See a sample email' ) . '</a></p>';
	}

	function tjs_dhl_allowed( $order_id ) {
		return isset( $_POST['tjs_dhl_nonce'], $_POST['tjs_dhl_tracking'] )
			&& wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['tjs_dhl_nonce'] ) ), 'tjs_dhl_save' )
			&& current_user_can( 'edit_shop_orders' ) && $order_id;
	}
}

add_action( 'add_meta_boxes', function () {
	$screens = array( 'shop_order' );
	if ( function_exists( 'wc_get_page_screen_id' ) ) {
		$screens[] = wc_get_page_screen_id( 'shop-order' );
	}
	foreach ( array_unique( $screens ) as $screen ) {
		add_meta_box( 'tjs-dhl-tracking', 'DHL tracking', 'tjs_dhl_metabox', $screen, 'side', 'high' );
	}
} );

/* Step 1, before WooCommerce saves the status: keep the number, so a "Completed" email sent by the same Update shows it. */
add_action( 'woocommerce_process_shop_order_meta', function ( $order_id ) {
	if ( ! tjs_dhl_allowed( $order_id ) ) {
		return;
	}
	$order = wc_get_order( $order_id );
	if ( ! $order ) {
		return;
	}
	$raw = trim( sanitize_text_field( wp_unslash( $_POST['tjs_dhl_tracking'] ) ) );
	$new = tjs_dhl_clean( $raw );
	$old = tjs_dhl_number( $order );
	if ( '' !== $raw && '' === $new ) {
		$order->add_order_note( 'DHL tracking number not saved: "' . esc_html( mb_substr( $raw, 0, 40 ) ) . '" is not a DHL Express number (10 digits expected). No email was sent.' );
		return;
	}
	if ( $new === $old ) {
		return;
	}
	if ( '' === $new ) {
		$order->delete_meta_data( '_tjs_dhl_tracking' );
		$order->add_order_note( 'DHL tracking number removed.' );
	} else {
		$order->update_meta_data( '_tjs_dhl_tracking', $new );
		$order->add_order_note( 'DHL tracking number saved: ' . $new );
	}
	$order->save();
}, 5 );

/* Step 2, after WooCommerce has saved: send the email once. */
add_action( 'woocommerce_process_shop_order_meta', function ( $order_id ) {
	if ( ! tjs_dhl_allowed( $order_id ) || empty( $_POST['tjs_dhl_email'] ) ) {
		return;
	}
	$order  = wc_get_order( $order_id );
	$number = tjs_dhl_number( $order );
	if ( '' === $number || tjs_dhl_clean( sanitize_text_field( wp_unslash( $_POST['tjs_dhl_tracking'] ) ) ) !== $number ) {
		return;
	}
	$to = $order->get_billing_email();
	if ( ! is_email( $to ) ) {
		$order->add_order_note( 'DHL tracking email not sent: this order has no customer email address.' );
		return;
	}
	if ( ! empty( $GLOBALS['tjs_dhl_in_email'][ $order->get_id() ] ) ) {
		$ok   = true;
		$note = 'DHL tracking link included in the order completed email.';
	} else {
		$ok   = WC()->mailer()->send( $to, tjs_dhl_email_subject( $order ), tjs_dhl_email_html( $order, $number ) );
		$note = $ok ? 'DHL tracking link emailed to the customer.' : 'DHL tracking email could not be sent.';
	}
	if ( $ok ) {
		$order->update_meta_data( '_tjs_dhl_emailed', $number . '|' . wp_date( 'j M Y, H:i' ) );
		$order->save();
	}
	$order->add_order_note( $note );
}, 60 );

/* Customer's order emails: only when a number is on the order. */
add_action( 'woocommerce_email_before_order_table', function ( $order, $to_admin, $plain, $email = null ) {
	$number = $to_admin ? '' : tjs_dhl_number( $order );
	if ( '' === $number ) {
		return;
	}
	if ( is_object( $email ) && isset( $email->id ) && 'customer_completed_order' === $email->id ) {
		$GLOBALS['tjs_dhl_in_email'][ $order->get_id() ] = true;
	}
	if ( $plain ) {
		echo "\nYour parcel is with DHL Express\nTracking number: " . esc_html( $number ) . "\nTrack it: " . esc_url_raw( tjs_dhl_url( $number ) ) . "\n\n";
	} else {
		echo tjs_dhl_box_html( $number ); // phpcs:ignore WordPress.Security.EscapeOutput
	}
}, 5, 4 );

/* Customer's order page. */
add_action( 'woocommerce_order_details_before_order_table', function ( $order ) {
	$number = tjs_dhl_number( $order );
	if ( '' !== $number ) {
		echo '<style>.tjs-dhl-track~.tjs-making{display:none!important}</style>'; /* already made and sent */
		echo tjs_dhl_box_html( $number ); // phpcs:ignore WordPress.Security.EscapeOutput
	}
}, 5 );

/* Admin only: shows the email, sends nothing. */
add_action( 'wp_ajax_tjs_dhl_preview', function () {
	check_admin_referer( 'tjs_dhl_preview' );
	if ( ! current_user_can( 'edit_shop_orders' ) || ! isset( $_GET['order'] ) ) {
		wp_die( 'Not allowed.' );
	}
	if ( 'sample' === $_GET['order'] ) { /* made-up order, never saved */
		$order = new WC_Order();
		$order->set_billing_first_name( 'Sample' );
		$order->update_meta_data( '_tjs_dhl_tracking', '1234567890' );
	} else {
		$order = wc_get_order( absint( $_GET['order'] ) );
	}
	if ( ! is_a( $order, 'WC_Order' ) || '' === tjs_dhl_number( $order ) ) {
		wp_die( 'No DHL tracking number on this order.' );
	}
	$html = tjs_dhl_email_html( $order, tjs_dhl_number( $order ) );
	$mail = new WC_Email(); /* adds the same styles WooCommerce adds when it sends */
	echo $mail->style_inline( $html ); // phpcs:ignore WordPress.Security.EscapeOutput
	exit;
} );
