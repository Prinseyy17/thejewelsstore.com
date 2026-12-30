/**
 * TJS Customer reviews — 2026-12-22 (WPCode PHP snippet, Run Everywhere).
 * Owner: "Set up the customer reviews", then "Both" (online orders and shop/WhatsApp customers).
 * 1. Page /leave-a-review/ holds [tjs_reviews]. With the link from the review email (?o=ORDER&k=ORDER_KEY) the buyer rates each
 *    piece of that order without an account. Each review is saved as a verified-owner WooCommerce review, held for approval in
 *    Products > Reviews. Without a link the page shows the "Review us on Google" button for shop and WhatsApp customers.
 * 2. Review email: 7 days after an order is marked Completed, one email with a link per piece. On since 22 Dec (owner: "Switch it on").
 *    To stop it, set option tjs_rv_enabled to "no".
 * 3. Preview for shop managers: /?tjs_rv_preview=ORDER_ID shows that email; nothing is sent.
 * Google listing: "Rayd Trading LLC", Al Ras (place ID below).
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'tjs_rv_google_url' ) ) {

	function tjs_rv_google_url() {
		return 'https://search.google.com/local/writereview?placeid=ChIJawqSbMJDXz4ROk1pkZUyUIg';
	}

	/* The same listing on a map (its number comes from the place ID above). */
	function tjs_rv_map_url( $embed = false ) {
		return 'https://www.google.com/maps?cid=9822406405266165050&hl=en' . ( $embed ? '&z=16&output=embed' : '' );
	}

	function tjs_rv_page_url() {
		$page = get_page_by_path( 'leave-a-review' );
		return $page ? get_permalink( $page ) : home_url( '/leave-a-review/' );
	}

	function tjs_rv_link( $order ) {
		return add_query_arg( array( 'o' => $order->get_id(), 'k' => $order->get_order_key() ), tjs_rv_page_url() );
	}

	/* The order named by the link, or null. Shop managers may open an order that is not completed yet, to test. */
	function tjs_rv_order_from_request() {
		$oid = isset( $_GET['o'] ) ? absint( $_GET['o'] ) : 0;
		$key = isset( $_GET['k'] ) ? sanitize_text_field( wp_unslash( $_GET['k'] ) ) : '';
		if ( ! $oid || '' === $key || ! function_exists( 'wc_get_order' ) ) {
			return null;
		}
		$order = wc_get_order( $oid );
		if ( ! $order || ! hash_equals( (string) $order->get_order_key(), $key ) ) {
			return null;
		}
		if ( ! $order->has_status( 'completed' ) && ! current_user_can( 'manage_woocommerce' ) ) {
			return null;
		}
		return $order;
	}

	function tjs_rv_products( $order ) {
		$out = array();
		foreach ( $order->get_items() as $item ) {
			$pid = (int) $item->get_product_id();
			if ( $pid && ! isset( $out[ $pid ] ) && 'product' === get_post_type( $pid ) ) {
				$out[ $pid ] = $item->get_name();
			}
		}
		return $out;
	}

	function tjs_rv_done( $order ) {
		$d = $order->get_meta( '_tjs_rv_done' );
		return is_array( $d ) ? array_map( 'intval', $d ) : array();
	}

	/* The page is personal when it carries an order link: never cache it, never index it. */
	add_action( 'template_redirect', function () {
		if ( is_page( 'leave-a-review' ) && isset( $_GET['o'] ) ) {
			if ( ! defined( 'DONOTCACHEPAGE' ) ) {
				define( 'DONOTCACHEPAGE', true );
			}
			nocache_headers();
		}
	}, 1 );
	add_filter( 'wp_robots', function ( $robots ) {
		if ( is_page( 'leave-a-review' ) ) {
			$robots['noindex'] = true;
		}
		return $robots;
	} );
	/* AIOSEO writes the robots tag itself: keep this page out of search results and the sitemap. */
	add_filter( 'aioseo_robots_meta', function ( $meta ) {
		if ( is_page( 'leave-a-review' ) ) {
			$meta['noindex'] = 'noindex';
			$meta['nofollow'] = 'nofollow';
		}
		return $meta;
	} );
	add_filter( 'aioseo_sitemap_exclude_posts', function ( $ids ) {
		$page = get_page_by_path( 'leave-a-review' );
		if ( $page ) {
			$ids[] = $page->ID;
		}
		return $ids;
	} );

	/* Save a review sent from the page. */
	add_action( 'template_redirect', function () {
		if ( 'POST' !== ( isset( $_SERVER['REQUEST_METHOD'] ) ? $_SERVER['REQUEST_METHOD'] : '' ) || empty( $_POST['tjs_rv_submit'] ) ) {
			return;
		}
		$order = tjs_rv_order_from_request();
		if ( ! $order ) {
			wp_safe_redirect( tjs_rv_page_url() );
			exit;
		}
		$pid    = isset( $_POST['tjs_rv_product'] ) ? absint( $_POST['tjs_rv_product'] ) : 0;
		$items  = tjs_rv_products( $order );
		$done   = tjs_rv_done( $order );
		$rating = isset( $_POST['tjs_rv_rating'] ) ? absint( $_POST['tjs_rv_rating'] ) : 0;
		$text   = isset( $_POST['tjs_rv_text'] ) ? trim( sanitize_textarea_field( wp_unslash( $_POST['tjs_rv_text'] ) ) ) : '';
		$back   = tjs_rv_link( $order );
		if ( ! isset( $items[ $pid ] ) || in_array( $pid, $done, true ) ) {
			wp_safe_redirect( $back );
			exit;
		}
		if ( $rating < 1 || $rating > 5 ) {
			wp_safe_redirect( add_query_arg( 'tjs_rv_err', $pid, $back ) . '#rv-' . $pid );
			exit;
		}
		$first = trim( (string) $order->get_billing_first_name() );
		$last  = trim( (string) $order->get_billing_last_name() );
		$name  = '' !== $first ? $first . ( '' !== $last ? ' ' . mb_substr( $last, 0, 1 ) . '.' : '' ) : 'Customer';
		$cid   = wp_insert_comment( array(
			'comment_post_ID'      => $pid,
			'comment_author'       => $name,
			'comment_author_email' => $order->get_billing_email(),
			'comment_content'      => mb_substr( $text, 0, 2000 ),
			'comment_type'         => 'review',
			'comment_approved'     => 0,
			'user_id'              => (int) $order->get_customer_id(),
			'comment_agent'        => 'tjs-review-link',
		) );
		if ( $cid ) {
			add_comment_meta( $cid, 'rating', $rating, true );
			add_comment_meta( $cid, 'verified', 1, true );
			add_comment_meta( $cid, 'tjs_rv_order', $order->get_id(), true );
			$done[] = $pid;
			$order->update_meta_data( '_tjs_rv_done', $done );
			$order->save();
			wp_notify_moderator( $cid );
		}
		wp_safe_redirect( add_query_arg( 'tjs_rv_ok', $pid, $back ) . '#rv-' . $pid );
		exit;
	} );

	function tjs_rv_css() {
		return '<style id="tjs-rv">.tjs-rv{max-width:760px;margin:0 auto;padding:48px 16px 64px;display:grid;gap:28px}.tjs-rv h2{margin:0 0 6px}.tjs-rv p{margin:0 0 10px}'
			. '.tjs-rv-item{display:grid;grid-template-columns:96px minmax(0,1fr);gap:16px;padding:18px;border:1px solid rgba(5,100,91,.16);border-radius:14px;background:#fff;margin-top:14px}'
			. '.tjs-rv-item img{width:96px;height:96px;object-fit:cover;border-radius:10px}.tjs-rv-item h3{font-size:1.05rem;margin:0 0 8px}'
			. '.tjs-rv-stars{border:0;padding:0;margin:0 0 10px;display:flex;flex-direction:row-reverse;justify-content:flex-end;gap:4px}'
			. '.tjs-rv-stars legend{width:100%;margin-bottom:4px;font-weight:600}.tjs-rv-stars input{position:absolute;opacity:0;width:1px;height:1px}'
			. '.tjs-rv-stars label{font-size:30px;line-height:1;color:#cfd6d3;cursor:pointer}.tjs-rv-stars input:checked~label,.tjs-rv-stars label:hover,.tjs-rv-stars label:hover~label{color:#c89a2b}'
			. '.tjs-rv-stars input:focus-visible+label{outline:2px solid #087e7a;outline-offset:2px}'
			. '.tjs-rv-lbl{display:block;font-weight:600;margin:4px 0}.tjs-rv textarea{width:100%;box-sizing:border-box;border:1px solid #cfd6d3;border-radius:10px;padding:10px;font:inherit}'
			. '.tjs-rv-btn{display:inline-block;margin-top:10px;padding:12px 22px;border:0;border-radius:999px;background:#05645b;color:#fff!important;font-weight:700;text-decoration:none;cursor:pointer}'
			. '.tjs-rv-thanks{color:#05645b;font-weight:600}.tjs-rv-err{color:#a1281e;font-weight:600}.tjs-rv-note{padding:12px 14px;border-radius:10px;background:#f5fbf9}'
			. '.tjs-rv-google{padding:22px;border-radius:14px;background:#f5fbf9;border-left:4px solid #c89a2b}'
			. '.tjs-rv-google .tjs-rv-btn+.tjs-rv-btn{margin-left:10px;background:#fff;color:#05645b!important;box-shadow:inset 0 0 0 1.5px #05645b}.tjs-rv-map{display:block;width:100%;height:340px;margin-top:20px;border:0;border-radius:12px;background:#e6efec}'
			. '@media (max-width:480px){.tjs-rv-google .tjs-rv-btn{display:block;text-align:center}.tjs-rv-google .tjs-rv-btn+.tjs-rv-btn{margin-left:0}.tjs-rv-map{height:280px}.tjs-rv-item{grid-template-columns:64px minmax(0,1fr);gap:12px;padding:14px}.tjs-rv-item img{width:64px;height:64px}}</style>';
	}

	add_shortcode( 'tjs_reviews', function () {
		$h     = tjs_rv_css() . '<div class="tjs-rv">';
		$order = tjs_rv_order_from_request();
		if ( isset( $_GET['o'] ) && ! $order ) {
			$h .= '<p class="tjs-rv-note">This review link is not valid any more. You can still review our shop on Google below, or message us on WhatsApp.</p>';
		}
		if ( $order ) {
			$items = tjs_rv_products( $order );
			$done  = tjs_rv_done( $order );
			$ok    = isset( $_GET['tjs_rv_ok'] ) ? absint( $_GET['tjs_rv_ok'] ) : 0;
			$err   = isset( $_GET['tjs_rv_err'] ) ? absint( $_GET['tjs_rv_err'] ) : 0;
			$h    .= '<section class="tjs-rv-order"><h2>Review your pieces</h2><p>Order ' . esc_html( $order->get_order_number() ) . '. Your review appears on the piece’s page once we have checked it.</p>';
			foreach ( $items as $pid => $name ) {
				$h .= '<div class="tjs-rv-item" id="rv-' . $pid . '">' . get_the_post_thumbnail( $pid, 'woocommerce_thumbnail', array( 'loading' => 'lazy' ) ) . '<div class="tjs-rv-body"><h3>' . esc_html( $name ) . '</h3>';
				if ( in_array( $pid, $done, true ) ) {
					$h .= '<p class="tjs-rv-thanks">' . ( $ok === $pid ? 'Thank you! ' : '' ) . 'Your review of this piece has been received.</p>';
				} else {
					$h .= '<form method="post" action="' . esc_url( tjs_rv_link( $order ) ) . '#rv-' . $pid . '">';
					if ( $err === $pid ) {
						$h .= '<p class="tjs-rv-err">Please choose from 1 to 5 stars.</p>';
					}
					$h .= '<fieldset class="tjs-rv-stars"><legend>Your rating</legend>';
					for ( $i = 5; $i >= 1; $i-- ) {
						$h .= '<input type="radio" id="s' . $pid . '-' . $i . '" name="tjs_rv_rating" value="' . $i . '" required><label for="s' . $pid . '-' . $i . '" title="' . $i . ' star' . ( $i > 1 ? 's' : '' ) . '">★</label>';
					}
					$h .= '</fieldset><label class="tjs-rv-lbl" for="t' . $pid . '">Your review (optional)</label><textarea id="t' . $pid . '" name="tjs_rv_text" rows="4" maxlength="2000" placeholder="How does it look and feel? How was our service?"></textarea>'
						. '<input type="hidden" name="tjs_rv_product" value="' . $pid . '"><button type="submit" name="tjs_rv_submit" value="1" class="tjs-rv-btn">Send review</button></form>';
				}
				$h .= '</div></div>';
			}
			$h .= '</section>';
		}
		$h .= '<section class="tjs-rv-google"><h2>Visited our shop in Al Ras?</h2><p>Tell others about your visit on Google. It takes a minute and helps other customers find us.</p>'
			/* 30 Dec 2026 (owner): customers who don't know the company name thought the Google link was wrong. */
			. '<p class="tjs-rv-who"><strong>The Jewels Store is run by RAYD TRADING L.L.C.</strong> On Google you will see our company name, <strong>Rayd Trading LLC</strong>. It is the same shop.</p>'
			. '<a class="tjs-rv-btn" href="' . esc_url( tjs_rv_google_url() ) . '" target="_blank" rel="noopener">Review us on Google</a><a class="tjs-rv-btn" href="' . esc_url( tjs_rv_map_url() ) . '" target="_blank" rel="noopener">Open in Google Maps</a>'
			. '<iframe class="tjs-rv-map" src="' . esc_url( tjs_rv_map_url( true ) ) . '" title="Map: The Jewels Store (Rayd Trading LLC), Al Ras, Deira, Dubai" loading="lazy" allowfullscreen referrerpolicy="no-referrer-when-downgrade"></iframe></section></div>';
		return $h;
	} );

	/* ---------- Review email ---------- */
	function tjs_rv_email_html( $order ) {
		$rows = '';
		foreach ( tjs_rv_products( $order ) as $pid => $name ) {
			$rows .= '<tr><td style="padding:10px 0;border-bottom:1px solid #e6efec">' . esc_html( $name ) . '</td><td style="padding:10px 0 10px 12px;border-bottom:1px solid #e6efec;text-align:right;white-space:nowrap"><a href="' . esc_url( tjs_rv_link( $order ) . '#rv-' . $pid ) . '" style="color:#087e7a;font-weight:bold">Review this piece</a></td></tr>';
		}
		$first = trim( (string) $order->get_billing_first_name() );
		$body  = '<p>Hi ' . esc_html( '' !== $first ? $first : 'there' ) . ',</p>'
			. '<p>Thank you for your order ' . esc_html( $order->get_order_number() ) . '. We hope you love your jewellery.</p>'
			. '<p>Could you spare a minute to tell other customers what you think? Your review helps them choose.</p>'
			. '<table width="100%" cellpadding="0" cellspacing="0" style="margin:12px 0 18px">' . $rows . '</table>'
			. '<p>If you have a moment, you can also <a href="' . esc_url( tjs_rv_google_url() ) . '" style="color:#087e7a">review our shop on Google</a> (listed as Rayd Trading LLC).</p>'
			. '<p>If anything isn’t right with your piece, reply to this email or message us on WhatsApp and we’ll help.</p>'
			. '<p>The Jewels Store team</p>';
		return WC()->mailer()->wrap_message( 'How is your piece?', $body );
	}

	add_action( 'woocommerce_order_status_completed', function ( $order_id ) {
		if ( 'no' === get_option( 'tjs_rv_enabled', 'yes' ) || ! function_exists( 'as_schedule_single_action' ) ) {
			return;
		}
		$args = array( (int) $order_id );
		if ( ! as_next_scheduled_action( 'tjs_rv_send', $args, 'tjs-reviews' ) ) {
			as_schedule_single_action( time() + 7 * DAY_IN_SECONDS, 'tjs_rv_send', $args, 'tjs-reviews' );
		}
	} );

	add_action( 'tjs_rv_send', function ( $order_id ) {
		if ( 'no' === get_option( 'tjs_rv_enabled', 'yes' ) ) {
			return;
		}
		$order = wc_get_order( $order_id );
		if ( ! $order || ! $order->has_status( 'completed' ) || $order->get_meta( '_tjs_rv_sent' ) || ! $order->get_billing_email() || ! tjs_rv_products( $order ) ) {
			return;
		}
		$sent = WC()->mailer()->send( $order->get_billing_email(), 'How is your piece from The Jewels Store?', tjs_rv_email_html( $order ) );
		if ( $sent ) {
			$order->update_meta_data( '_tjs_rv_sent', current_time( 'mysql' ) );
			$order->add_order_note( 'Review request email sent.' );
			$order->save();
		}
	} );

	add_action( 'template_redirect', function () {
		if ( empty( $_GET['tjs_rv_preview'] ) || ! current_user_can( 'manage_woocommerce' ) ) {
			return;
		}
		$order = wc_get_order( absint( $_GET['tjs_rv_preview'] ) );
		if ( ! $order ) {
			wp_die( 'No such order.' );
		}
		nocache_headers();
		echo tjs_rv_email_html( $order ); // phpcs:ignore
		exit;
	} );
}
