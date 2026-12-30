/**
 * TJS Gold Pricing — 2026-12-07 (WPCode PHP snippet, Run Everywhere). Owner: "Build it, with the daily gold price
 * fluctuations in mind".
 *
 * Owner's formula (USD → AED, then ×1.4):
 *   price (AED, VAT included) = ( gold g × gold rate + diamond ct × 150 + colour stone ct × 100 + gold g × 30 ) × 3.675 × 1.4
 * The gold rate follows the world gold price day by day:
 *   gold rate (USD/g) = 110 × ( today's gold price ÷ reference gold price )
 * The reference is the world price when this went live (7 Dec 2026), the day the owner's 110/g applied, so prices on
 * that day are exactly the owner's figures. Diamonds, colour stones, labour, the dollar rate and the ×1.4 stay fixed.
 *
 * Per product (WooCommerce › product › General tab): gold weight (g), diamonds (ct), colour stones (ct), saved as
 * _tjs_gold_g / _tjs_dia_ct / _tjs_col_ct. Only products with a gold weight are priced; everything else is untouched
 * (empty gold weight = manual price or price on request).
 *
 * Daily at 06:05 UAE: fetch the world gold price (gold-api.com, no key), cross-check it against a second public source
 * (a gap over 4 % = skip the day), refuse a jump of more than 8 % since the last accepted price (kept for the owner to
 * check), then save the new regular price on every weighted product that changed and purge the page cache. A failed
 * fetch retries hourly, up to 3 times; otherwise yesterday's prices simply stay.
 *
 * Settings, preview and "update now": WooCommerce › Gold pricing. Mode 'dry' = fetch and preview only; 'live' = write.
 * Undo: switch the snippet off (prices stay as last written; nothing else depends on it).
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'tjs_gp_opts' ) ) {

	function tjs_gp_defaults() {
		return array(
			'rates'    => array( 'gold' => 110, 'dia' => 150, 'col' => 100, 'lab' => 30, 'fx' => 3.675, 'mk' => 1.4, 'mk2' => 0, 'mk_at' => 0, 'labdia' => 75, 'nat' => 0, 'nat_max' => 1 ),
			'ref_spot' => 0,     // USD per troy ounce on the reference day; set by the first accepted fetch
			'spot'     => 0,     // last accepted world gold price, USD per troy ounce
			'spot_at'  => '',
			'mode'     => 'dry', // 'dry' = fetch + preview only; 'live' = write prices
			'max_move' => 8,     // % move vs the last accepted price above which the day is held for checking
			'last_run' => array(),
			'history'  => array(),
			'last_alert' => array(),
		);
	}

	function tjs_gp_opts() {
		$d = tjs_gp_defaults();
		$o = get_option( 'tjs_goldprice', array() );
		$o = is_array( $o ) ? array_merge( $d, $o ) : $d;
		$o['rates'] = array_merge( $d['rates'], is_array( $o['rates'] ) ? $o['rates'] : array() );
		return $o;
	}

	function tjs_gp_save( $o ) {
		update_option( 'tjs_goldprice', $o, false );
	}

	/* World gold price in USD per troy ounce, or WP_Error. */
	function tjs_gp_fetch_spot() {
		$r = wp_remote_get( 'https://api.gold-api.com/price/XAU', array( 'timeout' => 15, 'headers' => array( 'Accept' => 'application/json' ) ) );
		if ( is_wp_error( $r ) ) {
			return new WP_Error( 'feed', 'Gold price feed unreachable: ' . $r->get_error_message() );
		}
		$code = (int) wp_remote_retrieve_response_code( $r );
		$j    = json_decode( wp_remote_retrieve_body( $r ), true );
		$p    = ( is_array( $j ) && isset( $j['price'] ) ) ? (float) $j['price'] : 0;
		if ( 200 !== $code || $p < 500 || $p > 20000 ) {
			return new WP_Error( 'feed', 'Gold price feed gave no usable price (HTTP ' . $code . ').' );
		}
		/* Second public source as a check only (a futures price, normally within about 1-2 %). */
		$check = 0;
		$c     = wp_remote_get( 'https://query1.finance.yahoo.com/v8/finance/chart/GC=F?range=1d&interval=1d', array( 'timeout' => 10, 'headers' => array( 'User-Agent' => 'Mozilla/5.0' ) ) );
		if ( ! is_wp_error( $c ) && 200 === (int) wp_remote_retrieve_response_code( $c ) ) {
			$cj = json_decode( wp_remote_retrieve_body( $c ), true );
			if ( isset( $cj['chart']['result'][0]['meta']['regularMarketPrice'] ) ) {
				$check = (float) $cj['chart']['result'][0]['meta']['regularMarketPrice'];
			}
		}
		if ( $check > 0 && abs( $check / $p - 1 ) > 0.04 ) {
			return new WP_Error( 'feed', sprintf( 'The two gold price sources disagree by %.1f%% (%.2f vs %.2f USD/oz); prices left unchanged.', abs( $check / $p - 1 ) * 100, $p, $check ) );
		}
		return array(
			'price' => $p,
			'at'    => ( is_array( $j ) && ! empty( $j['updatedAt'] ) ) ? sanitize_text_field( $j['updatedAt'] ) : gmdate( 'c' ),
			'check' => $check,
		);
	}

	function tjs_gp_gold_rate( $o ) {
		if ( empty( $o['ref_spot'] ) || empty( $o['spot'] ) ) {
			return (float) $o['rates']['gold'];
		}
		return (float) $o['rates']['gold'] * ( (float) $o['spot'] / (float) $o['ref_spot'] );
	}

	/* 14 Dec (owner: "Yes, fix it" - 22K pieces listed at the 18K price): the gold rate is the 18K rate; $kf = karat / 18. */
	function tjs_gp_price( $g, $d, $c, $gold_rate, $o, $kf = 1 ) {
		$r   = $o['rates'];
		$usd = $g * $gold_rate * $kf + $d * (float) $r['dia'] + $c * (float) $r['col'] + $g * (float) $r['lab'];
		$aed = $usd * (float) $r['fx'];
		return round( $aed * tjs_gp_mk( $aed, $r ) + 1e-9, 2 );
	}

	/* 24 Dec 2026 (owner): two markups. A piece whose cost in AED reaches 'mk_at' uses 'mk2'; the rest use 'mk'. The figures are kept in the
	   settings page only (this code is public). mk2 or mk_at empty = one markup for all. */
	function tjs_gp_mk( $aed, $r ) {
		return ! empty( $r['mk2'] ) && ! empty( $r['mk_at'] ) && $aed >= (float) $r['mk_at'] ? (float) $r['mk2'] : (float) $r['mk'];
	}

	/* The karat a piece is made in, from its title (9K, 14K, 18K or 22K); 18K when the title names none. */
	function tjs_gp_karat( $p ) {
		return preg_match( '/\\b(9|14|18|22)\\s?K\\b/i', (string) $p->get_name(), $m ) ? (int) $m[1] : 18;
	}

	function tjs_gp_product_price( $p, $rate, $o ) {
		$g = (float) $p->get_meta( '_tjs_gold_g' );
		if ( $g <= 0 ) {
			return 0;
		}
		/* A piece recorded as natural uses the natural rate, up to the weight limit; otherwise its price is left alone (price on request). */
		$d = (float) $p->get_meta( '_tjs_dia_ct' );
		if ( $d > 0 && function_exists( 'tjs_go_is_natural' ) && tjs_go_is_natural( $p ) ) {
			if ( (float) $o['rates']['nat'] <= 0 || $d > (float) $o['rates']['nat_max'] + 1e-9 ) {
				return 0;
			}
			$o['rates']['dia'] = (float) $o['rates']['nat'];
		}
		/* 30 Dec 2026 (owner): a pendant that always comes with its chain carries the chain's price too (snippet 5635). */
		$ch = 'yes' === $p->get_meta( '_tjs_chain_incl' ) && defined( 'TJS_CHAIN_PRICE' ) ? (float) TJS_CHAIN_PRICE : 0;
		return tjs_gp_price( $g, $d, (float) $p->get_meta( '_tjs_col_ct' ), $rate, $o, tjs_gp_karat( $p ) / 18 ) + $ch;
	}

	/* Products that carry a gold weight. */
	function tjs_gp_products() {
		$q = new WP_Query(
			array(
				'post_type'      => 'product',
				'post_status'    => array( 'publish', 'private', 'draft', 'pending' ),
				'posts_per_page' => -1,
				'fields'         => 'ids',
				'no_found_rows'  => true,
				'meta_query'     => array( array( 'key' => '_tjs_gold_g', 'value' => 0, 'compare' => '>', 'type' => 'DECIMAL(10,3)' ) ),
			)
		);
		return array_map( 'intval', $q->posts );
	}

	/* Fetch today's gold price and (when $write) save every weighted product whose formula price changed. */
	function tjs_gp_run( $write, $force = false, $source = 'daily' ) {
		$o   = tjs_gp_opts();
		$log = array( 'at' => current_time( 'mysql' ), 'source' => $source, 'write' => $write ? 1 : 0 );
		$f   = tjs_gp_fetch_spot();
		if ( is_wp_error( $f ) ) {
			$log['msg']    = $f->get_error_message();
			$log['failed'] = 1;
			$o['last_run'] = $log;
			tjs_gp_save( $o );
			return $log;
		}
		$prev = (float) $o['spot'];
		$move = $prev > 0 ? ( $f['price'] / $prev - 1 ) * 100 : 0;
		if ( $prev > 0 && abs( $move ) > (float) $o['max_move'] && ! $force ) {
			$log['msg']    = sprintf( 'Gold moved %+.1f%% since the last accepted price (%.2f → %.2f USD/oz), more than the %s%% limit; prices left unchanged until checked (WooCommerce › Gold pricing › Update prices now, with "accept a big move" ticked).', $move, $prev, $f['price'], $o['max_move'] );
			$log['held']   = $f['price'];
			$o['last_run'] = $log;
			tjs_gp_save( $o );
			return $log;
		}
		if ( empty( $o['ref_spot'] ) ) {
			$o['ref_spot'] = $f['price'];
		}
		$o['spot']    = $f['price'];
		$o['spot_at'] = $f['at'];
		$rate         = tjs_gp_gold_rate( $o );
		$changed      = 0;
		$same         = 0;
		foreach ( tjs_gp_products() as $id ) {
			$p = wc_get_product( $id );
			if ( ! $p ) {
				continue;
			}
			$new = tjs_gp_product_price( $p, $rate, $o );
			if ( $new <= 0 ) {
				continue;
			}
			$cur = (string) $p->get_regular_price( 'edit' );
			if ( '' !== $cur && abs( (float) $cur - $new ) < 0.005 ) {
				$same++;
				continue;
			}
			$changed++;
			if ( $write ) {
				$p->set_regular_price( wc_format_decimal( $new, 2 ) );
				$p->save();
			}
		}
		if ( $write && $changed && function_exists( 'sg_cachepress_purge_cache' ) ) {
			sg_cachepress_purge_cache();
		}
		$log['ok']      = 1;
		$log['spot']    = $f['price'];
		$log['rate']    = round( $rate, 4 );
		$log['changed'] = $changed;
		$log['same']    = $same;
		$log['msg']     = sprintf( 'Gold %.2f USD/oz (%+.2f%% vs reference) → gold rate %.2f USD/g; %d price(s) %s, %d unchanged.', $f['price'], ( $f['price'] / $o['ref_spot'] - 1 ) * 100, $rate, $changed, $write ? 'updated' : 'would change', $same );
		$o['last_run']  = $log;
		array_unshift( $o['history'], array( 'at' => $log['at'], 'spot' => $f['price'], 'rate' => round( $rate, 4 ), 'changed' => $changed, 'write' => $log['write'] ) );
		$o['history'] = array_slice( $o['history'], 0, 90 );
		tjs_gp_save( $o );
		delete_transient( 'tjs_gp_retry' );
		return $log;
	}

	/* Alert email (added 7 Dec night): built from a run log that failed or was held. */
	function tjs_gp_alert_mail( $r ) {
		$o    = tjs_gp_opts();
		$site = wp_specialchars_decode( get_bloginfo( 'name' ), ENT_QUOTES );
		$held = ! empty( $r['held'] );
		$subj = sprintf( '[%s] Gold prices %s today', $site, $held ? 'held for checking' : 'not updated' );
		$b    = array();
		$b[]  = $held
			? 'The automatic gold price update did not change any product prices today, because gold moved more than the ' . $o['max_move'] . '% safety limit since the last accepted price.'
			: 'The automatic gold price update could not get today\'s gold price after 4 tries (06:05 and three hourly retries), so product prices were not updated.';
		$b[]  = '';
		$b[]  = 'What happened: ' . $r['msg'];
		$b[]  = '';
		$b[]  = $o['spot']
			? sprintf( 'Prices on the site are unchanged. They still use the last accepted gold price of %s USD/oz (feed time %s).', number_format( (float) $o['spot'], 2 ), $o['spot_at'] )
			: 'Prices on the site are unchanged.';
		$b[]  = '';
		$b[]  = 'Check it here: ' . admin_url( 'admin.php?page=tjs-gold-pricing' );
		$b[]  = $held
			? '- If the move is real, tick "Save the new prices" and "Accept a big move", then press "Fetch today\'s gold price". Until then each daily run will be held again while the move stays over the limit.'
			: '- Nothing needs doing if it is a short outage: the next daily run is at 06:05 UAE. To update sooner, tick "Save the new prices" and press "Fetch today\'s gold price" later.';
		$b[]  = '';
		$b[]  = '(Sent automatically by the Gold pricing snippet on ' . home_url( '/' ) . ' — run at ' . $r['at'] . ', UAE time.)';
		return array( 'to' => get_option( 'admin_email' ), 'subject' => $subj, 'body' => implode( "\n", $b ) );
	}

	function tjs_gp_send_alert( $r, $test = false ) {
		$m    = tjs_gp_alert_mail( $r );
		$sent = wp_mail( $m['to'], ( $test ? '[TEST] ' : '' ) . $m['subject'], ( $test ? "This is a test of the gold price alert. Nothing has gone wrong.\n\n" : '' ) . $m['body'] );
		$o    = tjs_gp_opts();
		$o['last_alert'] = array( 'at' => current_time( 'mysql' ), 'subject' => $m['subject'], 'sent' => $sent ? 1 : 0, 'test' => $test ? 1 : 0 );
		tjs_gp_save( $o );
		return $sent;
	}

	/* Daily run at 06:05 UAE; a failed fetch retries hourly, up to 3 times, then emails the alert. A held day emails at once. */
	add_action( 'tjs_gp_daily', function () {
		$o = tjs_gp_opts();
		$r = tjs_gp_run( 'live' === $o['mode'], false, 'daily' );
		if ( ! empty( $r['held'] ) ) {
			tjs_gp_send_alert( $r );
		} elseif ( ! empty( $r['failed'] ) ) {
			$n = (int) get_transient( 'tjs_gp_retry' );
			if ( $n < 3 ) {
				set_transient( 'tjs_gp_retry', $n + 1, 20 * HOUR_IN_SECONDS );
				wp_schedule_single_event( time() + HOUR_IN_SECONDS, 'tjs_gp_daily' );
			} else {
				delete_transient( 'tjs_gp_retry' );
				tjs_gp_send_alert( $r );
			}
		}
	} );
	add_action( 'init', function () {
		if ( ! wp_next_scheduled( 'tjs_gp_daily' ) ) {
			$t = new DateTime( 'tomorrow 06:05', new DateTimeZone( 'Asia/Dubai' ) );
			wp_schedule_event( $t->getTimestamp(), 'daily', 'tjs_gp_daily' );
		}
	} );

	/* Product fields (General tab, under the price). With a gold weight and live mode, saving sets the price. */
	add_action( 'woocommerce_product_options_pricing', function () {
		echo '<div class="options_group tjs-gp-fields"><p class="form-field"><strong>Gold price formula</strong><br><span class="description">With a gold weight here the regular price is set by the formula (and follows the daily gold price). Leave gold weight empty for a manual price or price on request.</span></p>';
		woocommerce_wp_text_input( array( 'id' => '_tjs_gold_g', 'label' => 'Gold weight (g)', 'data_type' => 'decimal' ) );
		woocommerce_wp_text_input( array( 'id' => '_tjs_dia_ct', 'label' => 'Diamonds (ct total)', 'data_type' => 'decimal' ) );
		woocommerce_wp_text_input( array( 'id' => '_tjs_col_ct', 'label' => 'Colour stones (ct total)', 'data_type' => 'decimal' ) );
		echo '</div>';
	} );
	add_action( 'woocommerce_admin_process_product_object', function ( $product ) {
		foreach ( array( '_tjs_gold_g', '_tjs_dia_ct', '_tjs_col_ct' ) as $k ) {
			if ( ! isset( $_POST[ $k ] ) ) { // phpcs:ignore WordPress.Security.NonceVerification -- WooCommerce verified the product form
				continue;
			}
			$v = wc_format_decimal( wc_clean( wp_unslash( $_POST[ $k ] ) ) ); // phpcs:ignore WordPress.Security.NonceVerification
			if ( '' === $v || (float) $v <= 0 ) {
				$product->delete_meta_data( $k );
			} else {
				$product->update_meta_data( $k, $v );
			}
		}
		$o = tjs_gp_opts();
		if ( 'live' === $o['mode'] ) {
			$new = tjs_gp_product_price( $product, tjs_gp_gold_rate( $o ), $o );
			if ( $new > 0 ) {
				$product->set_regular_price( wc_format_decimal( $new, 2 ) );
			}
		}
	}, 20 );

	/* Admin page: WooCommerce › Gold pricing. */
	add_action( 'admin_menu', function () {
		add_submenu_page( 'woocommerce', 'Gold pricing', 'Gold pricing', 'manage_woocommerce', 'tjs-gold-pricing', 'tjs_gp_page' );
	}, 99 );

	add_action( 'admin_post_tjs_gp_settings', function () {
		if ( ! current_user_can( 'manage_woocommerce' ) ) {
			wp_die( 'Not allowed.' );
		}
		check_admin_referer( 'tjs_gp_settings' );
		$o = tjs_gp_opts();
		foreach ( array_keys( $o['rates'] ) as $k ) {
			if ( isset( $_POST['rate_' . $k ] ) && (float) $_POST['rate_' . $k ] > 0 ) {
				$o['rates'][ $k ] = (float) wc_format_decimal( wp_unslash( $_POST['rate_' . $k ] ) );
			}
		}
		/* An empty natural rate is a choice too: natural diamonds go back to price on request. */
		if ( isset( $_POST['rate_nat'] ) && (float) $_POST['rate_nat'] <= 0 ) {
			$o['rates']['nat'] = 0;
		}
		if ( isset( $_POST['ref_spot'] ) && (float) $_POST['ref_spot'] > 0 ) {
			$o['ref_spot'] = (float) wc_format_decimal( wp_unslash( $_POST['ref_spot'] ) );
		}
		if ( isset( $_POST['max_move'] ) && (float) $_POST['max_move'] > 0 ) {
			$o['max_move'] = (float) wc_format_decimal( wp_unslash( $_POST['max_move'] ) );
		}
		if ( isset( $_POST['mode'] ) && in_array( $_POST['mode'], array( 'dry', 'live' ), true ) ) {
			$o['mode'] = sanitize_key( $_POST['mode'] );
		}
		tjs_gp_save( $o );
		wp_safe_redirect( admin_url( 'admin.php?page=tjs-gold-pricing&saved=1' ) );
		exit;
	} );

	add_action( 'admin_post_tjs_gp_run', function () {
		if ( ! current_user_can( 'manage_woocommerce' ) ) {
			wp_die( 'Not allowed.' );
		}
		check_admin_referer( 'tjs_gp_run' );
		$write = ! empty( $_POST['write'] );
		tjs_gp_run( $write, ! empty( $_POST['force'] ), $write ? 'manual update' : 'manual preview' );
		wp_safe_redirect( admin_url( 'admin.php?page=tjs-gold-pricing&ran=1' ) );
		exit;
	} );

	add_action( 'admin_post_tjs_gp_alert_test', function () {
		if ( ! current_user_can( 'manage_woocommerce' ) ) {
			wp_die( 'Not allowed.' );
		}
		check_admin_referer( 'tjs_gp_alert_test' );
		$sent = tjs_gp_send_alert( tjs_gp_sample_log( 'failed' ), true );
		wp_safe_redirect( admin_url( 'admin.php?page=tjs-gold-pricing&alert_test=' . ( $sent ? 'sent' : 'failed' ) ) );
		exit;
	} );

	/* Example run logs, for the alert preview and the test email. */
	function tjs_gp_sample_log( $kind ) {
		$o = tjs_gp_opts();
		$p = (float) $o['spot'];
		if ( 'held' === $kind ) {
			$n = round( $p * 1.1, 2 );
			return array( 'at' => current_time( 'mysql' ), 'held' => $n, 'msg' => sprintf( 'Gold moved %+.1f%% since the last accepted price (%.2f → %.2f USD/oz), more than the %s%% limit; prices left unchanged until checked (example).', 10, $p, $n, $o['max_move'] ) );
		}
		return array( 'at' => current_time( 'mysql' ), 'failed' => 1, 'msg' => 'Gold price feed unreachable: example error.' );
	}

	/* 25 Dec 2026 (owner: "Make the calculator conditional please"): the rules in plain words, and a box to try a piece against them. Nothing here changes a price on the site. */
	function tjs_gp_calc_box( $o, $rate ) {
		$r   = $o['rates'];
		$n   = function ( $x ) { return rtrim( rtrim( number_format( (float) $x, 2 ), '0' ), '.' ); };
		$two = ! empty( $r['mk2'] ) && ! empty( $r['mk_at'] );
		$nat = (float) $r['nat'] > 0;
		$l   = array();
		if ( $two ) {
			$l[] = array( 'Cost before markup is under ' . number_format( (float) $r['mk_at'] ) . ' AED', '× ' . $n( $r['mk'] ) );
			$l[] = array( 'Cost before markup is ' . number_format( (float) $r['mk_at'] ) . ' AED or more', '× ' . $n( $r['mk2'] ) );
		} else {
			$l[] = array( 'Every piece', '× ' . $n( $r['mk'] ) );
		}
		$l[] = array( 'Lab-grown diamonds', $n( $r['dia'] ) . ' USD per carat' );
		if ( $nat ) {
			$l[] = array( 'Natural diamonds, up to ' . $n( $r['nat_max'] ) . ' ct in total', $n( $r['nat'] ) . ' USD per carat' );
			$l[] = array( 'Natural diamonds, above ' . $n( $r['nat_max'] ) . ' ct in total', 'Price on request' );
		} else {
			$l[] = array( 'Natural diamonds, any weight', 'Price on request, until a natural rate is filled in under Settings' );
		}
		$l[] = array( '22K gold', 'Price on request' );
		$h = '<h2>Conditions</h2><table class="widefat striped" style="max-width:780px"><thead><tr><th>If</th><th>Then</th></tr></thead><tbody>';
		foreach ( $l as $x ) {
			$h .= '<tr><td>' . esc_html( $x[0] ) . '</td><td><b>' . esc_html( $x[1] ) . '</b></td></tr>';
		}
		$h .= '</tbody></table><h2>Try a piece</h2><p class="description">Works out the price only. It does not change the website.</p><div id="tjs-gp-calc" style="max-width:748px;background:#fff;border:1px solid #c3c4c7;padding:16px"><div style="display:flex;flex-wrap:wrap;gap:14px">';
		$h .= '<label>Gold weight (g)<br><input id="gpc-g" type="number" min="0" step="0.01" style="width:120px"></label><label>Karat<br><select id="gpc-k"><option value="18">18K</option><option value="14">14K</option><option value="9">9K</option><option value="22">22K</option></select></label>';
		$h .= '<label>Diamond type<br><select id="gpc-o"><option value="lab">Lab-Grown</option><option value="natural">Natural</option></select></label><label>Diamonds (ct total)<br><input id="gpc-d" type="number" min="0" step="0.01" style="width:120px"></label><label>Colour stones (ct)<br><input id="gpc-c" type="number" min="0" step="0.01" style="width:120px"></label></div>';
		$h .= '<div id="gpc-out" aria-live="polite" style="margin-top:14px"></div></div>';
		$j = array( 'gold' => $rate, 'dia' => (float) $r['dia'], 'nat' => (float) $r['nat'], 'max' => (float) $r['nat_max'], 'col' => (float) $r['col'], 'lab' => (float) $r['lab'], 'fx' => (float) $r['fx'], 'mk' => (float) $r['mk'], 'mk2' => (float) $r['mk2'], 'at' => (float) $r['mk_at'] );
		return $h . '<script>(function(){var R=' . wp_json_encode( $j ) . ',q=function(i){return document.getElementById("gpc-"+i);},F=function(x,d){return x.toLocaleString("en-US",{minimumFractionDigits:d,maximumFractionDigits:d});};function go(){var g=+q("g").value||0,k=+q("k").value,o=q("o").value,d=+q("d").value||0,c=+q("c").value||0,out=q("out"),why="";if(!(g>0)){out.textContent="Enter the gold weight to see the price.";return;}if(k===22)why="22K gold is priced on request.";else if(d>0&&o==="natural"&&!(R.nat>0))why="Natural diamonds are priced on request until a natural rate is filled in.";else if(d>0&&o==="natural"&&d>R.max+1e-9)why="Natural diamonds above "+R.max+" ct are priced on request.";if(why){out.innerHTML="<p style=\"font-size:20px;margin:0\"><b>Price on request</b></p><p style=\"margin:6px 0 0\"></p>";out.lastChild.textContent=why;return;}var dr=o==="natural"?R.nat:R.dia,L=[["Gold with making: "+g+" g × "+F(R.gold*k/18+R.lab,2),g*(R.gold*k/18+R.lab)]];if(d)L.push(["Diamonds: "+d+" ct × "+dr,d*dr]);if(c)L.push(["Colour stones: "+c+" ct × "+R.col,c*R.col]);var u=L.reduce(function(s,x){return s+x[1];},0),a=u*R.fx,t=R.mk2>0&&R.at>0,m=t&&a>=R.at?R.mk2:R.mk,p=Math.ceil(Math.round(a*m*100)/1000-1e-9)*10,T=document.createElement("table"),row=function(x,y,b){var r=T.insertRow();r.insertCell().textContent=x;var z=r.insertCell();z.textContent=y;z.style.cssText="text-align:right;padding-left:28px"+(b?";font-size:20px;font-weight:700":"");};L.forEach(function(x){row(x[0],F(x[1],2)+" USD");});row("Cost before markup",F(a,2)+" AED");row("Markup"+(t?" (cost is "+(a>=R.at?"at or above ":"under ")+F(R.at,0)+" AED)":""),"× "+m);row("Price, VAT included",F(p,0)+" AED",1);out.textContent="";out.appendChild(T);}["g","k","o","d","c"].forEach(function(i){q(i).addEventListener("input",go);});go();})();</script>';
	}

	function tjs_gp_page() {
		if ( ! current_user_can( 'manage_woocommerce' ) ) {
			return;
		}
		$o    = tjs_gp_opts();
		$rate = tjs_gp_gold_rate( $o );
		$next = wp_next_scheduled( 'tjs_gp_daily' );
		$lr   = $o['last_run'];
		echo '<div class="wrap"><h1>Gold pricing</h1>';
		echo '<p>Price (AED, VAT included) = ( gold g × <b>gold rate</b> + diamond ct × ' . esc_html( $o['rates']['dia'] ) . ' + colour stone ct × ' . esc_html( $o['rates']['col'] ) . ' + gold g × ' . esc_html( $o['rates']['lab'] ) . ' ) × ' . esc_html( $o['rates']['fx'] ) . ' × ' . esc_html( $o['rates']['mk'] ) . ( ! empty( $o['rates']['mk2'] ) && ! empty( $o['rates']['mk_at'] ) ? ' (× ' . esc_html( $o['rates']['mk2'] ) . ' when the cost before markup is ' . esc_html( number_format( (float) $o['rates']['mk_at'] ) ) . ' AED or more)' : '' ) . '<br>Gold rate = ' . esc_html( $o['rates']['gold'] ) . ' USD/g × ( today’s gold price ÷ reference gold price ).</p>';
		echo '<table class="widefat striped" style="max-width:780px"><tbody>';
		echo '<tr><th>Mode</th><td><b>' . ( 'live' === $o['mode'] ? 'Live — prices update daily' : 'Dry run — preview only, nothing is saved' ) . '</b></td></tr>';
		echo '<tr><th>Today’s gold price (last accepted)</th><td>' . ( $o['spot'] ? esc_html( number_format( $o['spot'], 2 ) ) . ' USD/oz (' . esc_html( number_format( $o['spot'] / 31.1034768, 2 ) ) . ' USD/g pure gold), feed time ' . esc_html( $o['spot_at'] ) : '—' ) . '</td></tr>';
		echo '<tr><th>Reference gold price</th><td>' . ( $o['ref_spot'] ? esc_html( number_format( $o['ref_spot'], 2 ) ) . ' USD/oz' : 'set by the first fetch' ) . '</td></tr>';
		echo '<tr><th>Gold rate used</th><td><b>' . esc_html( number_format( $rate, 2 ) ) . ' USD/g</b>' . ( $o['ref_spot'] && $o['spot'] ? ' (' . esc_html( sprintf( '%+.2f%%', ( $o['spot'] / $o['ref_spot'] - 1 ) * 100 ) ) . ' vs reference)' : '' ) . '</td></tr>';
		echo '<tr><th>Next daily run</th><td>' . ( $next ? esc_html( wp_date( 'j M Y H:i', $next, new DateTimeZone( 'Asia/Dubai' ) ) ) . ' (UAE)' : '—' ) . '</td></tr>';
		$la = $o['last_alert'];
		echo '<tr><th>Alert email</th><td>Sent to the site admin address (Settings › General: ' . esc_html( get_option( 'admin_email' ) ) . ') when the daily update cannot get a gold price after 4 tries, or is held by the % limit.' . ( $la ? '<br>Last alert: ' . esc_html( $la['at'] . ' · ' . ( $la['test'] ? 'test · ' : '' ) . $la['subject'] . ' · ' . ( $la['sent'] ? 'handed to the mail system' : 'mail system refused it' ) ) : '' ) . '</td></tr>';
		echo '<tr><th>Last run</th><td>' . ( $lr ? esc_html( $lr['at'] . ' · ' . $lr['source'] . ' · ' . $lr['msg'] ) : '—' ) . '</td></tr>';
		echo '</tbody></table>';

		echo tjs_gp_calc_box( $o, $rate ); // phpcs:ignore WordPress.Security.EscapeOutput -- built and escaped above
		echo '<h2>Run now</h2><form method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '">';
		wp_nonce_field( 'tjs_gp_run' );
		echo '<input type="hidden" name="action" value="tjs_gp_run"><label><input type="checkbox" name="write" value="1"> Save the new prices (otherwise preview only)</label> &nbsp; <label><input type="checkbox" name="force" value="1"> Accept a big move (over the ' . esc_html( $o['max_move'] ) . '% limit)</label> &nbsp; ';
		submit_button( 'Fetch today’s gold price', 'secondary', 'submit', false );
		echo '</form>';

		if ( isset( $_GET['alert_test'] ) ) {
			echo 'sent' === $_GET['alert_test'] ? '<div class="notice notice-success"><p>Test alert handed to the mail system. Check the admin inbox (and spam).</p></div>' : '<div class="notice notice-error"><p>The mail system refused the test alert; emails from this site may not be working.</p></div>';
		}
		echo '<h2>Alert email</h2><p><a href="' . esc_url( admin_url( 'admin.php?page=tjs-gold-pricing&alert_preview=failed#tjs-gp-alert' ) ) . '">Preview: feed failed</a> · <a href="' . esc_url( admin_url( 'admin.php?page=tjs-gold-pricing&alert_preview=held#tjs-gp-alert' ) ) . '">Preview: big move held</a></p>';
		if ( isset( $_GET['alert_preview'] ) ) {
			$m = tjs_gp_alert_mail( tjs_gp_sample_log( 'held' === $_GET['alert_preview'] ? 'held' : 'failed' ) );
			echo '<div id="tjs-gp-alert" style="max-width:780px;background:#fff;border:1px solid #c3c4c7;padding:12px 16px"><p><b>To:</b> ' . esc_html( $m['to'] ) . '<br><b>Subject:</b> ' . esc_html( $m['subject'] ) . '</p><pre style="white-space:pre-wrap;font:inherit;margin:0">' . esc_html( $m['body'] ) . '</pre></div>';
		}
		echo '<form method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '">';
		wp_nonce_field( 'tjs_gp_alert_test' );
		echo '<input type="hidden" name="action" value="tjs_gp_alert_test">';
		submit_button( 'Send a test alert', 'secondary', 'submit', false );
		echo '</form>';

		echo '<h2>Settings</h2><form method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '">';
		wp_nonce_field( 'tjs_gp_settings' );
		echo '<input type="hidden" name="action" value="tjs_gp_settings"><table class="form-table" style="max-width:780px"><tbody>';
		$labels = array( 'gold' => 'Gold, USD per gram at the reference price', 'dia' => 'Diamonds, USD per carat', 'col' => 'Colour stones, USD per carat', 'lab' => 'Labour, USD per gram', 'fx' => 'USD → AED', 'mk' => 'Markup (×)', 'mk2' => 'Markup for pieces at or above the cost below (×)', 'mk_at' => 'Cost before markup, in AED, from which that markup is used', 'labdia' => 'Lab-grown diamonds, USD per carat (gold options picker)', 'nat' => 'Natural diamonds, USD per carat (empty = price on request)', 'nat_max' => 'Natural diamonds: show a price up to this total weight, in ct' );
		foreach ( $labels as $k => $l ) {
			echo '<tr><th>' . esc_html( $l ) . '</th><td><input name="rate_' . esc_attr( $k ) . '" value="' . esc_attr( 'nat' === $k && (float) $o['rates'][ $k ] <= 0 ? '' : $o['rates'][ $k ] ) . '" size="8"></td></tr>';
		}
		echo '<tr><th>Reference gold price, USD/oz</th><td><input name="ref_spot" value="' . esc_attr( $o['ref_spot'] ) . '" size="10"> <span class="description">the world price at which the gold rate above applies</span></td></tr>';
		echo '<tr><th>Hold the day if gold moves more than (%)</th><td><input name="max_move" value="' . esc_attr( $o['max_move'] ) . '" size="4"></td></tr>';
		echo '<tr><th>Mode</th><td><select name="mode"><option value="dry"' . selected( $o['mode'], 'dry', false ) . '>Dry run (preview only)</option><option value="live"' . selected( $o['mode'], 'live', false ) . '>Live (update prices daily)</option></select></td></tr>';
		echo '</tbody></table>';
		submit_button( 'Save settings' );
		echo '</form>';

		if ( $o['history'] ) {
			echo '<h2>Recent runs</h2><table class="widefat striped" style="max-width:780px"><thead><tr><th>When</th><th>Gold USD/oz</th><th>Gold rate USD/g</th><th>Prices changed</th><th>Saved?</th></tr></thead><tbody>';
			foreach ( array_slice( $o['history'], 0, 14 ) as $h ) {
				echo '<tr><td>' . esc_html( $h['at'] ) . '</td><td>' . esc_html( number_format( $h['spot'], 2 ) ) . '</td><td>' . esc_html( number_format( $h['rate'], 2 ) ) . '</td><td>' . esc_html( $h['changed'] ) . '</td><td>' . ( $h['write'] ? 'yes' : 'preview' ) . '</td></tr>';
			}
			echo '</tbody></table>';
		}

		echo '<h2>Products priced by the formula</h2><table class="widefat striped"><thead><tr><th>ID</th><th>Product</th><th>Gold g</th><th>Diamond ct</th><th>Colour ct</th><th>Current price</th><th>Formula today</th></tr></thead><tbody>';
		$n = 0;
		foreach ( tjs_gp_products() as $id ) {
			$p = wc_get_product( $id );
			if ( ! $p ) {
				continue;
			}
			$n++;
			$new = tjs_gp_product_price( $p, $rate, $o );
			$cur = (string) $p->get_regular_price( 'edit' );
			$hl  = ( '' === $cur || abs( (float) $cur - $new ) >= 0.005 ) ? ' style="color:#b32d2e;font-weight:600"' : '';
			echo '<tr><td>' . esc_html( $id ) . '</td><td><a href="' . esc_url( get_edit_post_link( $id ) ) . '">' . esc_html( $p->get_name() ) . '</a>' . ( 'derived' === $p->get_meta( '_tjs_wt_src' ) ? ' <span class="description">(gold weight worked out from the old price)</span>' : '' ) . '</td><td>' . esc_html( $p->get_meta( '_tjs_gold_g' ) ) . '</td><td>' . esc_html( $p->get_meta( '_tjs_dia_ct' ) ) . '</td><td>' . esc_html( $p->get_meta( '_tjs_col_ct' ) ) . '</td><td>' . esc_html( $cur ) . '</td><td' . $hl . '>' . esc_html( number_format( $new, 2, '.', '' ) ) . '</td></tr>';
		}
		echo '</tbody></table><p>' . esc_html( $n ) . ' products. Red = differs from the current price (it will change at the next saved run).</p></div>';
	}
}
