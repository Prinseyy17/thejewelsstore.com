/**
 * TJS Collections, Offers & Holiday Specials — 2026-12-09 (WPCode PHP snippet, Run Everywhere).
 * Owner's list: homepage hero links, each to its own page with its own video: a 21K–22K higher-purity gold page,
 * a discounted-jewellery page and a holiday-specials page; sales on specific pieces (e.g. solitaire rings) and on
 * specific pieces for specific holidays (Christmas, Ramadan, ...). Owner: "Build it, no live sale yet"; holidays:
 * Christmas & New Year, Ramadan & Eid al-Fitr, Eid al-Adha, UAE National Day. Videos: Pexels (free licence), Media
 * 5665 (molten gold), 5666 (gift wrap), 5667 (gold bokeh).
 *
 * 1. Sales: WooCommerce › Sales & holidays. Each rule = pieces (product IDs, words in the name such as "solitaire",
 *    or cat:category-slug, comma-separated), % off, and when (always, or during one holiday), with an on/off switch.
 *    Nothing is discounted until a rule is switched on. The sale price is the price minus the %, then rounded up to the
 *    next 10 like every price (snippet 5664), so the shop shows the usual crossed-out price. The highest % wins.
 *    Holiday dates are editable there (Ramadan and the Eids follow the moon: update them each year).
 * 2. Pages: [tjs_cx page="purity|offers|holiday"] — a video hero and the pieces: 22K = the real 22K pieces (category
 *    22k-gold), each Price on request (22 Dec 2026; before, 18K pieces with a calculated 22K price); Offers = pieces on sale now;
 *    Holiday specials = the holiday running now (or the next ones, with dates) and its pieces.
 * 3. Homepage: tjs_cx_home_tiles() prints the three video tiles under the hero (called from snippet 5388).
 * The page cache is purged when a holiday starts or ends, and when the settings are saved.
 * Undo: switch the snippet off (prices go back to normal; the pages show their shortcode text until removed).
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'tjs_cx_opts' ) ) {

	function tjs_cx_holiday_defaults() {
		return array(
			'xmas'    => array( 'name' => 'Christmas & New Year', 'from' => '2026-12-15', 'to' => '2027-01-02' ),
			'ramadan' => array( 'name' => 'Ramadan & Eid al-Fitr', 'from' => '2027-02-08', 'to' => '2027-03-12' ),
			'adha'    => array( 'name' => 'Eid al-Adha', 'from' => '2027-05-15', 'to' => '2027-05-19' ),
			'uae'     => array( 'name' => 'UAE National Day', 'from' => '2027-11-30', 'to' => '2027-12-03' ),
		);
	}

	function tjs_cx_opts() {
		$o = get_option( 'tjs_cx', array() );
		$o = is_array( $o ) ? $o : array();
		$h = tjs_cx_holiday_defaults();
		foreach ( $h as $k => $d ) {
			if ( ! empty( $o['holidays'][ $k ]['from'] ) ) {
				$h[ $k ]['from'] = $o['holidays'][ $k ]['from'];
			}
			if ( ! empty( $o['holidays'][ $k ]['to'] ) ) {
				$h[ $k ]['to'] = $o['holidays'][ $k ]['to'];
			}
		}
		$rules = isset( $o['rules'] ) && is_array( $o['rules'] ) ? $o['rules'] : array(
			array( 'label' => 'Solitaire rings', 'match' => 'solitaire', 'pct' => 10, 'when' => 'always', 'on' => 0 ),
		);
		return array( 'holidays' => $h, 'rules' => $rules );
	}

	function tjs_cx_today() {
		return wp_date( 'Y-m-d' );
	}

	/* Holiday key running today, or ''. */
	function tjs_cx_active_holiday() {
		static $a = null;
		if ( null !== $a ) {
			return $a;
		}
		$a = '';
		$t = tjs_cx_today();
		foreach ( tjs_cx_opts()['holidays'] as $k => $h ) {
			if ( $h['from'] <= $t && $t <= $h['to'] ) {
				$a = $k;
				break;
			}
		}
		return $a;
	}

	function tjs_cx_rule_live( $r ) {
		if ( empty( $r['on'] ) || (float) $r['pct'] <= 0 ) {
			return false;
		}
		return 'always' === $r['when'] || $r['when'] === tjs_cx_active_holiday();
	}

	function tjs_cx_rule_matches( $r, $product ) {
		$id   = $product->get_parent_id() ? $product->get_parent_id() : $product->get_id();
		$name = strtolower( $product->get_name() );
		foreach ( array_filter( array_map( 'trim', explode( ',', (string) $r['match'] ) ) ) as $tok ) {
			if ( ctype_digit( $tok ) && (int) $tok === $id ) {
				return true;
			}
			if ( 0 === strpos( $tok, 'cat:' ) && has_term( substr( $tok, 4 ), 'product_cat', $id ) ) {
				return true;
			}
			if ( ! ctype_digit( $tok ) && 0 !== strpos( $tok, 'cat:' ) && false !== strpos( $name, strtolower( $tok ) ) ) {
				return true;
			}
		}
		return false;
	}

	/* % off for a product right now (0 = none). $holiday = only rules for that holiday (for the holiday page). */
	function tjs_cx_pct( $product, $holiday = null ) {
		static $cache = array();
		if ( ! is_object( $product ) ) {
			return 0;
		}
		$key = $product->get_id() . '|' . ( null === $holiday ? '' : $holiday );
		if ( isset( $cache[ $key ] ) ) {
			return $cache[ $key ];
		}
		$best = 0;
		foreach ( tjs_cx_opts()['rules'] as $r ) {
			$ok = null === $holiday ? tjs_cx_rule_live( $r ) : ( ! empty( $r['on'] ) && $r['when'] === $holiday && (float) $r['pct'] > 0 );
			if ( $ok && tjs_cx_rule_matches( $r, $product ) ) {
				$best = max( $best, min( 90, (float) $r['pct'] ) );
			}
		}
		return $cache[ $key ] = $best;
	}

	/* Sale price and price, before the rounding (snippet 5664, priority 1) and the currency switcher. */
	function tjs_cx_sale_price( $sale, $product ) {
		$pct = tjs_cx_pct( $product );
		if ( $pct <= 0 ) {
			return $sale;
		}
		$reg = (float) $product->get_regular_price( 'edit' );
		return $reg > 0 ? (string) round( $reg * ( 1 - $pct / 100 ), 2 ) : $sale;
	}
	function tjs_cx_price( $price, $product ) {
		$pct = tjs_cx_pct( $product );
		if ( $pct <= 0 || '' === $price || ! is_numeric( $price ) || (float) $price <= 0 ) {
			return $price;
		}
		return (string) round( (float) $price * ( 1 - $pct / 100 ), 2 );
	}
	foreach ( array( 'woocommerce_product_get_sale_price', 'woocommerce_product_variation_get_sale_price' ) as $tjs_cx_h ) {
		add_filter( $tjs_cx_h, 'tjs_cx_sale_price', 0, 2 );
	}
	foreach ( array( 'woocommerce_product_get_price', 'woocommerce_product_variation_get_price' ) as $tjs_cx_h ) {
		add_filter( $tjs_cx_h, 'tjs_cx_price', 0, 2 );
	}
	unset( $tjs_cx_h );

	/* Purge the page cache when a holiday starts or ends (checked hourly), so cached pages show the right prices. */
	function tjs_cx_purge() {
		if ( function_exists( 'sg_cachepress_purge_everything' ) ) {
			sg_cachepress_purge_everything();
		} elseif ( function_exists( 'sg_cachepress_purge_cache' ) ) {
			sg_cachepress_purge_cache();
		}
	}
	add_action( 'init', function () {
		if ( ! wp_next_scheduled( 'tjs_cx_hourly' ) ) {
			wp_schedule_event( time() + 300, 'hourly', 'tjs_cx_hourly' );
		}
	} );
	add_action( 'tjs_cx_hourly', function () {
		$now = tjs_cx_active_holiday() . ( tjs_cx_is_new_year() ? '|ny' : '' );
		if ( get_option( 'tjs_cx_last_holiday', '' ) !== $now ) {
			update_option( 'tjs_cx_last_holiday', $now, false );
			tjs_cx_purge();
		}
	} );

	/* ---------- Settings: WooCommerce › Sales & holidays ---------- */
	add_action( 'admin_menu', function () {
		add_submenu_page( 'woocommerce', 'Sales & holidays', 'Sales & holidays', 'manage_woocommerce', 'tjs-sales', 'tjs_cx_page' );
	}, 60 );

	add_action( 'admin_post_tjs_cx_save', function () {
		if ( ! current_user_can( 'manage_woocommerce' ) || ! check_admin_referer( 'tjs_cx_save' ) ) {
			wp_die( 'Not allowed.' );
		}
		$in  = wp_unslash( $_POST );
		$out = array( 'holidays' => array(), 'rules' => array() );
		foreach ( tjs_cx_holiday_defaults() as $k => $d ) {
			$f = isset( $in['h'][ $k ]['from'] ) ? sanitize_text_field( $in['h'][ $k ]['from'] ) : $d['from'];
			$t = isset( $in['h'][ $k ]['to'] ) ? sanitize_text_field( $in['h'][ $k ]['to'] ) : $d['to'];
			$out['holidays'][ $k ] = array(
				'from' => preg_match( '/^\d{4}-\d{2}-\d{2}$/', $f ) ? $f : $d['from'],
				'to'   => preg_match( '/^\d{4}-\d{2}-\d{2}$/', $t ) ? $t : $d['to'],
			);
		}
		$whens = array_merge( array( 'always' ), array_keys( tjs_cx_holiday_defaults() ) );
		foreach ( ( isset( $in['r'] ) && is_array( $in['r'] ) ? $in['r'] : array() ) as $r ) {
			$match = isset( $r['match'] ) ? sanitize_text_field( $r['match'] ) : '';
			if ( '' === trim( $match ) ) {
				continue;
			}
			$out['rules'][] = array(
				'label' => isset( $r['label'] ) ? sanitize_text_field( $r['label'] ) : '',
				'match' => $match,
				'pct'   => max( 0, min( 90, (float) ( isset( $r['pct'] ) ? $r['pct'] : 0 ) ) ),
				'when'  => isset( $r['when'] ) && in_array( $r['when'], $whens, true ) ? $r['when'] : 'always',
				'on'    => empty( $r['on'] ) ? 0 : 1,
			);
		}
		update_option( 'tjs_cx', $out, false );
		tjs_cx_purge();
		wp_safe_redirect( admin_url( 'admin.php?page=tjs-sales&saved=1' ) );
		exit;
	} );

	function tjs_cx_page() {
		$o     = tjs_cx_opts();
		$rules = $o['rules'];
		$rules[] = array( 'label' => '', 'match' => '', 'pct' => '', 'when' => 'always', 'on' => 0 );
		$rules[] = array( 'label' => '', 'match' => '', 'pct' => '', 'when' => 'always', 'on' => 0 );
		$act   = tjs_cx_active_holiday();
		echo '<div class="wrap"><h1>Sales &amp; holidays</h1>';
		if ( isset( $_GET['saved'] ) ) {
			echo '<div class="notice notice-success"><p>Saved. The page cache was cleared.</p></div>';
		}
		echo '<p>Each sale applies to the pieces it names: product IDs, words in the product name (for example <code>solitaire</code>), or <code>cat:category-slug</code>, separated by commas. The sale price is the price minus the %, rounded up to the next 10 AED like every price. Only rules that are switched on count; the highest % wins. Pages: <a href="' . esc_url( home_url( '/offers/' ) ) . '" target="_blank">Offers</a> · <a href="' . esc_url( home_url( '/holiday-specials/' ) ) . '" target="_blank">Holiday specials</a> · <a href="' . esc_url( home_url( '/higher-purity-gold/' ) ) . '" target="_blank">21K &amp; 22K gold</a>.</p>';
		echo '<form method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '"><input type="hidden" name="action" value="tjs_cx_save">';
		wp_nonce_field( 'tjs_cx_save' );
		echo '<h2>Sales</h2><table class="widefat striped" style="max-width:1100px"><thead><tr><th>On</th><th>Name (for you)</th><th>Pieces</th><th>% off</th><th>When</th><th>Pieces now</th></tr></thead><tbody>';
		foreach ( $rules as $i => $r ) {
			$n = '';
			if ( '' !== $r['match'] ) {
				$c = 0;
				foreach ( wc_get_products( array( 'status' => 'publish', 'limit' => -1 ) ) as $p ) {
					if ( tjs_cx_rule_matches( $r, $p ) ) {
						$c++;
					}
				}
				$n = $c . ( tjs_cx_rule_live( $r ) ? ' · live now' : '' );
			}
			echo '<tr><td><input type="checkbox" name="r[' . (int) $i . '][on]" value="1"' . checked( ! empty( $r['on'] ), true, false ) . '></td>';
			echo '<td><input type="text" name="r[' . (int) $i . '][label]" value="' . esc_attr( $r['label'] ) . '"></td>';
			echo '<td><input type="text" class="regular-text" name="r[' . (int) $i . '][match]" value="' . esc_attr( $r['match'] ) . '" placeholder="solitaire, 4844, cat:rings"></td>';
			echo '<td><input type="number" min="0" max="90" step="1" style="width:70px" name="r[' . (int) $i . '][pct]" value="' . esc_attr( $r['pct'] ) . '"></td><td><select name="r[' . (int) $i . '][when]"><option value="always">Always</option>';
			foreach ( $o['holidays'] as $k => $h ) {
				echo '<option value="' . esc_attr( $k ) . '"' . selected( $r['when'], $k, false ) . '>During ' . esc_html( $h['name'] ) . '</option>';
			}
			echo '</select></td><td>' . esc_html( $n ) . '</td></tr>';
		}
		echo '</tbody></table><p class="description">Clear the Pieces box to delete a rule. Two empty rows are added each time you save.</p>';
		echo '<h2>Holiday dates</h2><table class="widefat striped" style="max-width:700px"><thead><tr><th>Holiday</th><th>From</th><th>To</th><th></th></tr></thead><tbody>';
		foreach ( $o['holidays'] as $k => $h ) {
			echo '<tr><td>' . esc_html( $h['name'] ) . '</td><td><input type="date" name="h[' . esc_attr( $k ) . '][from]" value="' . esc_attr( $h['from'] ) . '"></td><td><input type="date" name="h[' . esc_attr( $k ) . '][to]" value="' . esc_attr( $h['to'] ) . '"></td><td>' . ( $act === $k ? '<b>Running now</b>' : '' ) . '</td></tr>';
		}
		echo '</tbody></table><p class="description">Ramadan and the Eids follow the moon: check the dates each year.</p>';
		submit_button( 'Save' );
		echo '</form></div>';
	}

	/* ---------- Pages and homepage tiles ---------- */
	/* 22 Dec 2026, owner: swap the holiday banner for a New Year one on 26 Dec. From 26 Dec to 2 Jan (Dubai time) the
	   holiday tile and page read "New Year"; the hourly check below purges the cache when this starts and ends. */
	function tjs_cx_is_new_year() {
		$md = ( new DateTime( 'now', new DateTimeZone( 'Asia/Dubai' ) ) )->format( 'md' );
		return $md >= '1226' || $md <= '0102';
	}

	/* 24 Dec 2026: the page videos match the homepage slides: 22K necklace 6686, wrapped gifts 6539, gift wrapping 5691 (New Year). */
	function tjs_cx_pages() {
		$pages = array(
			'purity'  => array( 'url' => home_url( '/higher-purity-gold/' ), 'video' => 6686, 'eyebrow' => 'Higher purity gold', 'title' => '22K gold', 'tile' => 'Our 22K pieces', 'lead' => 'Richer colour, more gold in every gram. Our 22K pieces, each priced on request.' ),
			'offers'  => array( 'url' => home_url( '/offers/' ), 'video' => 5691, 'eyebrow' => 'Offers', 'title' => 'Jewellery on offer', 'tile' => 'Pieces on offer', 'lead' => 'Selected pieces at a special price, for a limited time.' ),
			'holiday' => array( 'url' => home_url( '/holiday-specials/' ), 'video' => 6539, 'eyebrow' => 'Holiday specials', 'title' => 'Holiday specials', 'tile' => 'Gifts for the season', 'lead' => 'Gifts for Christmas & New Year, Ramadan & Eid, Eid al-Adha and UAE National Day.' ),
		);
		$pages['bullion'] = array( 'url' => home_url( '/gold-bullion/' ), 'video' => 5690, 'eyebrow' => 'PAMP · RG Refinery · Rizan', 'title' => 'Buy Gold', 'tile' => 'Buy Gold', 'lead' => 'Buy or sell PAMP, RG Refinery and Rizan gold bullion in Dubai. Choose a brand and size, and we reply with a price based on the day\'s gold rate.' );
		if ( tjs_cx_is_new_year() ) {
			$pages['holiday']['eyebrow'] = 'New Year';
			$pages['holiday']['video']   = 5691;
			$pages['holiday']['tile']    = 'Gifts for the New Year';
		}
		/* 24 Dec 2026: the Christmas and New Year promotion (its own snippet, tjs_xm_*) fills this page until 2 January. */
		if ( function_exists( 'tjs_xm_on' ) && tjs_xm_on() ) {
			$xm                          = tjs_xm_words();
			$pages['holiday']['eyebrow'] = $xm['eyebrow'];
			$pages['holiday']['title']   = $xm['title'];
			$pages['holiday']['lead']    = $xm['lead'];
		}
		/* 1 Jan 2027: Valentine's gifts (snippet 6726, tjs_vl_*) fill this page from 1 to 14 February. */
		if ( function_exists( 'tjs_vl_on' ) && tjs_vl_on() && ! tjs_xm_on() ) {
			$pages['holiday'] = array_merge( $pages['holiday'], array_intersect_key( tjs_vl_words(), array( 'eyebrow' => 1, 'title' => 1, 'tile' => 1, 'lead' => 1 ) ), array( 'video' => 8173 ) );
		}
		/* 24 Dec 2026 (owner: "Offers Page take off for now as we don't have any"): page 5670 is a draft. Publish it again to bring Offers back. */
		if ( 'publish' !== get_post_status( 5670 ) ) {
			unset( $pages['offers'] );
		}
		return $pages;
	}

	/* While Offers is off, old links to it open the shop. */
	add_action( 'template_redirect', function () {
		if ( is_404() && 'offers' === trim( (string) wp_parse_url( isset( $_SERVER['REQUEST_URI'] ) ? wp_unslash( $_SERVER['REQUEST_URI'] ) : '', PHP_URL_PATH ), '/' ) ) {
			wp_safe_redirect( home_url( '/shop/' ), 302 );
			exit;
		}
	}, 1 );

	function tjs_cx_video_url( $id ) {
		$u = wp_get_attachment_url( $id );
		return $u ? $u : '';
	}

	function tjs_cx_css() {
		static $done = false;
		if ( $done ) {
			return '';
		}
		$done = true;
		return '<style id="tjs-cx-css">
.tjscx{--ink:#173B38;--deep:#05302B;--gold:#F2C84B;--gold-ink:#7A5A1C;--cream:#FBF7EF;--line:#ECE3D2;background:var(--cream);color:var(--ink);font-family:"DM Sans",system-ui,sans-serif}
.tjscx .w{max-width:1240px;margin:0 auto;padding:0 40px}
.tjscx .serif{font-family:Philosopher,"Cormorant Garamond",Georgia,serif;font-weight:700}
.tjscx .eyebrow{margin:0 0 10px;font-size:12px;font-weight:700;letter-spacing:.16em;text-transform:uppercase;color:var(--gold-ink)}
.tjscx .cx-hero{position:relative;overflow:hidden;background:var(--deep);color:#fff}
.tjscx .cx-hero .w{display:grid;grid-template-columns:minmax(0,1.15fr) minmax(0,.85fr);gap:48px;align-items:center;padding-top:56px;padding-bottom:56px}
.tjscx .cx-hero .frame{position:relative;aspect-ratio:4/5;max-height:560px;width:100%;max-width:440px;justify-self:end;border-radius:28px;overflow:hidden;background:#0B3F38;box-shadow:0 30px 60px -30px rgba(0,0,0,.6)}
.tjscx .cx-hero video{position:absolute;inset:0;width:100%;height:100%;object-fit:cover;view-transition-name:var(--vt,none)}
.tjscx .cx-hero .copy{position:relative;z-index:1}
.tjscx .cx-hero .eyebrow{color:#FBE9B4}
.tjscx .cx-hero h1{font-size:clamp(36px,5vw,60px);line-height:1.05;margin:0 0 14px;color:#fff;text-wrap:balance}
.tjscx .cx-hero p.lead{max-width:56ch;font-size:18px;line-height:1.55;margin:0;color:#F3EEE3}
.tjscx .cx-body{padding:56px 0 72px}
.tjscx .cx-note{max-width:70ch;font-size:16px;line-height:1.6;margin:0 0 28px}
.tjscx .cx-grid{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:20px}
.tjscx .card{background:#fff;border-radius:18px;overflow:hidden;border:1px solid var(--line);display:flex;flex-direction:column}
.tjscx .card img{width:100%;aspect-ratio:1/1;object-fit:cover;display:block;background:#F4EEE2}
.tjscx .card .b{padding:16px;display:flex;flex-direction:column;gap:6px;flex-grow:1}
.tjscx .card .t{font-size:12px;font-weight:700;letter-spacing:.1em;color:var(--gold-ink);text-transform:uppercase}
.tjscx .card .n{font-size:15px;font-weight:600;line-height:1.35;text-decoration:none;color:var(--ink)}
.tjscx .card .p{font-size:15px;font-weight:700}
.tjscx .card .p del{opacity:.55;font-weight:500;margin-right:6px}
.tjscx .card .p ins{text-decoration:none}
.tjscx .card .go{margin-top:auto;display:inline-flex;justify-content:center;align-items:center;min-height:44px;border-radius:999px;font-size:13px;font-weight:700;letter-spacing:.06em;text-decoration:none;background:var(--ink);color:#fff}
.tjscx .badge{align-self:flex-start;background:var(--gold);color:var(--ink);font-size:12px;font-weight:800;letter-spacing:.06em;border-radius:999px;padding:3px 10px}
.tjscx .empty{background:#fff;border:1px solid var(--line);border-radius:18px;padding:28px;max-width:720px}
.tjscx .empty h2{margin:0 0 8px;font-size:26px}
.tjscx .empty p{margin:0 0 16px;line-height:1.6}
.tjscx .hol{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:14px;margin:0 0 32px}
.tjscx .hol div{background:#fff;border:1px solid var(--line);border-radius:14px;padding:14px 16px}
.tjscx .hol b{display:block;font-size:15px}
.tjscx .hol span{font-size:13px;color:#4A5F5C}
.tjscx .hol .now{border-color:var(--gold);box-shadow:0 0 0 2px rgba(242,200,75,.45)}
.tjscx .btn{display:inline-flex;align-items:center;justify-content:center;min-height:52px;padding:0 28px;border-radius:999px;font-weight:700;font-size:14px;letter-spacing:.08em;text-transform:uppercase;text-decoration:none;background:var(--ink);color:#fff!important}
.tjscx .bu{display:grid;grid-template-columns:minmax(0,1.1fr) minmax(0,.9fr);gap:56px;align-items:start}
.tjscx .bu form{background:#fff;border:1px solid var(--line);border-radius:22px;padding:32px}
.tjscx .bu h2{margin:0 0 18px;font-size:30px;line-height:1.15;color:var(--ink)}
.tjscx .bu fieldset{border:0;margin:0 0 20px;padding:0;display:grid;grid-template-columns:1fr 1fr;gap:10px}
.tjscx .bu fieldset.b3{grid-template-columns:repeat(3,minmax(0,1fr))}
.tjscx .bu legend,.tjscx .bu .f>label{display:block;margin:0 0 8px;padding:0;font-size:15px;font-weight:700;color:var(--ink)}
.tjscx .bu .o{position:relative;display:block;margin:0;cursor:pointer}
.tjscx .bu .o input{position:absolute;inset:0;width:100%;height:100%;margin:0;opacity:0;cursor:pointer}
.tjscx .bu .o span{display:flex;align-items:center;justify-content:center;min-height:52px;padding:0 12px;border:1.5px solid #B9C4C1;border-radius:14px;font-size:16px;font-weight:700;text-align:center;color:var(--ink)}
.tjscx .bu .o input:checked+span{background:var(--ink);border-color:var(--ink);color:#fff}
.tjscx .bu .o input:focus-visible+span{outline:3px solid var(--gold);outline-offset:2px}
.tjscx .bu .f{margin:0 0 20px}
.tjscx .bu .r{display:grid;grid-template-columns:minmax(0,1fr) 130px;gap:10px}
html body .tjscx .bu .f input,html body .tjscx .bu .f select{width:100%;height:52px;margin:0;padding:0 14px;border:1.5px solid #B9C4C1!important;border-radius:14px!important;background-color:#fff;color:var(--ink);font:500 16px/1.2 "DM Sans",system-ui,sans-serif;box-shadow:none}
html body .tjscx .bu .f input:focus-visible,html body .tjscx .bu .f select:focus-visible{outline:3px solid var(--gold);outline-offset:1px}
html body .tjscx .bu button{width:100%;min-height:54px;border:0;border-radius:999px;background:var(--ink)!important;color:#fff!important;font:700 16px/1.2 "DM Sans",system-ui,sans-serif;letter-spacing:0;text-transform:none;cursor:pointer}
.tjscx .bu .s{margin:12px 0 0;font-size:14px;line-height:1.5;color:#4A5F5C}
.tjscx .bu dl{margin:0}
.tjscx .bu dt{margin:0 0 6px;font-size:18px;font-weight:700;color:var(--ink)}
.tjscx .bu dd{margin:0 0 24px;max-width:48ch;font-size:16px;line-height:1.6;color:#45605B}
.tjscx .bu dd a{color:#1F6F63!important;font-weight:700;text-decoration:underline;text-underline-offset:3px}
.tjscx .bu.has-pic{grid-template-rows:auto 1fr;row-gap:32px}
.tjscx .bu.has-pic .pic{grid-column:2;grid-row:1}.tjscx .bu.has-pic form{grid-column:1;grid-row:1/3}.tjscx .bu.has-pic dl{grid-column:2;grid-row:2}
.tjscx .bu .pic{margin:0}
.tjscx .bu .pic img{display:block;width:100%;height:auto;aspect-ratio:4/3;object-fit:cover;border-radius:22px;background:#12453D;transition:opacity .14s ease-out}
.tjscx .bu .pic img[src*="tjs-gold-"]{object-fit:contain;background:#fff}
.tjscx .bu .pic img.sw{opacity:.25}
.tjscx .bu .pic figcaption{margin:14px 0 0}
.tjscx .bu .pic b{display:block;font-size:18px;line-height:1.35;color:var(--ink)}
.tjscx .bu .pic span{display:block;margin:4px 0 0;font-size:14px;line-height:1.5;color:#4A5F5C}
@media (prefers-reduced-motion:reduce){.tjscx .bu .pic img{transition:none}}
@media (max-width:900px){.tjscx .bu.has-pic>*{grid-column:1!important;grid-row:auto!important}.tjscx .bu.has-pic{row-gap:22px}.tjscx .bu .pic img{aspect-ratio:16/10}.tjscx .bu.has-pic dl{margin-top:14px}.tjscx .bu{grid-template-columns:minmax(0,1fr);gap:36px}.tjscx .bu form{padding:22px 18px}}
@media (max-width:1024px){.tjscx .cx-grid{grid-template-columns:repeat(3,minmax(0,1fr))}.tjscx .hol{grid-template-columns:repeat(2,minmax(0,1fr))}}
@media (max-width:767px){.tjscx .cx-hero .w{display:block;padding-top:220px;padding-bottom:36px}.tjscx .cx-hero .frame{position:absolute;inset:0;max-width:none;max-height:none;aspect-ratio:auto;border-radius:0;box-shadow:none}.tjscx .cx-hero .frame::after{content:"";position:absolute;inset:0;background:linear-gradient(0deg,rgba(4,38,34,.95) 0%,rgba(4,38,34,.55) 50%,rgba(4,38,34,.1) 100%)}.tjscx .w{padding:0 18px}.tjscx .cx-grid{grid-template-columns:repeat(2,minmax(0,1fr));gap:12px}.tjscx .card .b{padding:12px}.tjscx .card .n{font-size:14px}.tjscx .cx-hero{min-height:min(72vh,560px)}.tjscx .cx-hero p.lead{font-size:16px}.tjscx .cx-body{padding:36px 0 56px}}
.tjsh2 .cx-tiles{display:flex;gap:16px;height:clamp(280px,34vw,400px)}
.tjsh2 .cx-tile{position:relative;flex:1 1 0;min-width:0;border-radius:22px;overflow:hidden;background:#05302B;color:#fff;text-decoration:none;display:flex;align-items:flex-end;transition:flex-grow .5s cubic-bezier(.2,.8,.2,1)}
.tjsh2 .cx-tile video{position:absolute;inset:0;width:100%;height:100%;object-fit:cover;transition:transform .8s cubic-bezier(.2,.8,.2,1)}
.tjsh2 .cx-tile::after{content:"";position:absolute;inset:0;background:linear-gradient(0deg,rgba(4,38,34,.86) 0%,rgba(4,38,34,.2) 60%,rgba(4,38,34,.05) 100%)}
.tjsh2 .cx-tile .c{position:relative;z-index:1;padding:22px}
.tjsh2 .cx-tile .k{display:block;font-size:12px;font-weight:700;letter-spacing:.16em;text-transform:uppercase;color:#FBE9B4;margin-bottom:6px}
.tjsh2 .cx-tile b{display:block;font-family:Philosopher,"Cormorant Garamond",Georgia,serif;font-size:clamp(20px,2.2vw,28px);line-height:1.15}
.tjsh2 .cx-tile .go{display:inline-block;margin-top:10px;font-size:13px;font-weight:700;letter-spacing:.06em;color:#FBE9B4}
@media (hover:hover) and (min-width:768px){.tjsh2 .cx-tiles:hover .cx-tile{flex-grow:.8}.tjsh2 .cx-tiles .cx-tile:hover,.tjsh2 .cx-tiles .cx-tile:focus-visible{flex-grow:1.6}.tjsh2 .cx-tile:hover video{transform:scale(1.04)}}
@media (max-width:767px){.tjsh2 .cx-tiles{flex-direction:column;height:auto}.tjsh2 .cx-tile{min-height:180px}}
@media (prefers-reduced-motion:reduce){.tjsh2 .cx-tile,.tjsh2 .cx-tile video{transition:none}}
</style>';
	}

	/* Videos load and play only while visible; still frame when the visitor prefers less motion or saves data. */
	function tjs_cx_video_js() {
		static $done = false;
		if ( $done ) {
			return '';
		}
		$done = true;
		return '<script id="tjs-cx-video">(function(){var rm=window.matchMedia&&matchMedia("(prefers-reduced-motion: reduce)").matches,sd=navigator.connection&&navigator.connection.saveData;var vs=[].slice.call(document.querySelectorAll("video[data-cx-src]"));if(!vs.length)return;function load(v){if(!v.src){v.src=v.getAttribute("data-cx-src");}}
if(!("IntersectionObserver" in window)){vs.forEach(function(v){load(v);if(!rm&&!sd){var p=v.play();if(p&&p.catch)p.catch(function(){});}});return;}
var io=new IntersectionObserver(function(es){es.forEach(function(e){var v=e.target;if(e.isIntersecting){load(v);if(rm||sd){v.preload="metadata";return;}var p=v.play();if(p&&p.catch)p.catch(function(){});}else if(!v.paused){v.pause();}});},{rootMargin:"0px"});vs.forEach(function(v){io.observe(v);});})();</script>';
	}

	function tjs_cx_home_tiles() {
		$h = '';
		foreach ( tjs_cx_pages() as $k => $p ) {
			$h .= '<a class="cx-tile" href="' . esc_url( $p['url'] ) . '" data-cx="' . esc_attr( $k ) . '"><video muted loop playsinline preload="none" disablepictureinpicture aria-hidden="true" tabindex="-1" data-cx-src="' . esc_url( tjs_cx_video_url( $p['video'] ) ) . '" style="view-transition-name:none"></video><span class="c"><span class="k">' . esc_html( $p['eyebrow'] ) . '</span><b>' . esc_html( $p['tile'] ) . '</b><span class="go">Explore →</span></span></a>';
		}
		return tjs_cx_css() . '<section class="sec" id="tjsh2-collections" style="padding-bottom:16px"><div class="w"><div class="head"><div><p class="eyebrow">Collections</p><h2 class="serif">Purity, offers &amp; seasons</h2></div></div><div class="cx-tiles">' . $h . '</div></div></section>' . tjs_cx_video_js();
	}

	function tjs_cx_card( $p, $tag, $price_html, $url, $cta, $badge = '' ) {
		$img = wp_get_attachment_image_url( $p->get_image_id(), 'woocommerce_thumbnail' );
		return '<article class="card"><a href="' . esc_url( $url ) . '" tabindex="-1" aria-hidden="true"><img src="' . esc_url( $img ? $img : wc_placeholder_img_src() ) . '" alt="' . esc_attr( $p->get_name() ) . '" loading="lazy" decoding="async" width="600" height="600"></a><div class="b">'
			. ( $badge ? '<span class="badge">' . esc_html( $badge ) . '</span>' : '' )
			. '<span class="t">' . esc_html( $tag ) . '</span><a class="n" href="' . esc_url( $url ) . '">' . esc_html( '22K gold' === $tag ? trim( preg_replace( '/\b(9|14|18)K\s+/i', '', $p->get_name() ) ) : $p->get_name() ) . '</a><span class="p">' . wp_kses_post( $price_html ) . '</span><a class="go" href="' . esc_url( $url ) . '">' . esc_html( $cta ) . '</a></div></article>';
	}

	function tjs_cx_products() {
		return wc_get_products( array( 'status' => 'publish', 'limit' => -1, 'visibility' => 'catalog', 'orderby' => 'date', 'order' => 'DESC' ) );
	}

	/* 22 Dec 2026 (owner: "I want right thing on right category"): the 22K page lists only the real 22K pieces (category 22k-gold),
	   each "Price on request" like every 22K design. It no longer shows 18K pieces with a calculated 22K price. */
	function tjs_cx_purity_cards() {
		$out = '';
		$ps  = wc_get_products( array( 'status' => 'publish', 'limit' => 24, 'visibility' => 'catalog', 'category' => array( '22k-gold' ), 'orderby' => 'date', 'order' => 'DESC' ) );
		foreach ( $ps as $p ) {
			$out .= tjs_cx_card( $p, '22K gold', 'Price on request', get_permalink( $p->get_id() ), 'View piece' );
		}
		return $out;
	}

	function tjs_cx_sale_cards( $holiday = null ) {
		$out = '';
		foreach ( tjs_cx_products() as $p ) {
			$pct = tjs_cx_pct( $p, $holiday );
			if ( $pct <= 0 || (float) $p->get_regular_price() <= 0 ) {
				continue;
			}
			$out .= tjs_cx_card( $p, $p->is_on_sale() ? 'On offer' : 'Coming soon', $p->get_price_html(), get_permalink( $p->get_id() ), 'View piece', round( $pct ) . '% off' );
		}
		return $out;
	}

	add_shortcode( 'tjs_cx', function ( $atts ) {
		$atts  = shortcode_atts( array( 'page' => 'purity' ), $atts );
		$pages = tjs_cx_pages();
		$k     = isset( $pages[ $atts['page'] ] ) ? $atts['page'] : 'purity';
		$pg    = $pages[ $k ];
		$wa    = 'https://wa.me/971585273600';
		$body  = '';
		if ( 'bullion' === $k ) {
			/* 24 Dec 2026 (owner: "Add Gold Bullions", then "Take off gold bars and just do Gold Bullions, do PAMP", then RG Refinery and Rizan too): an enquiry
			   page, no prices and no stock list. The form opens WhatsApp with the answers written out; nothing is stored. The licence lists
			   "Trading of raw Gold and Precious Metals". Don't call the store an official dealer of a brand, or use a brand's logo or photos,
			   unless the owner has that agreement. */
			$brands = '';
			foreach ( array( 'PAMP', 'RG Refinery', 'Rizan' ) as $bi => $bn ) {
				$brands .= '<label class="o"><input type="radio" name="brand" value="' . esc_attr( $bn ) . '"' . ( 0 === $bi ? ' checked' : '' ) . '><span>' . esc_html( $bn ) . '</span></label>';
			}
			/* 28 Dec 2026 (owner: "provide images for it, and show it when picking"): our own pictures of plain, unbranded bullion, one per size
			   (made with site-checks/lib/bullion.mjs). To show a brand's real photo, add its media id to $bown, e.g. 'PAMP' => array( '10 g' => 1234 ). */
			$bpic = array( '1 g' => 7330, '2.5 g' => 7332, '5 g' => 7335, '10 g' => 7329, '½ oz (15.6 g)' => 7338, '20 g' => 7333, '2 tola (23.3 g)' => 7337, '1 oz (31.1 g)' => 7331, '50 g' => 7334, '100 g' => 7328, 'Another size' => 7336 );
			/* 29 Dec 2026: the owner sent PAMP's and RG Refinery's product photos and confirmed the store can show them. One photo per brand, for every size. */
			$bown  = array( 'PAMP' => array_fill_keys( array_keys( $bpic ), 7405 ), 'RG Refinery' => array_fill_keys( array_keys( $bpic ), 7406 ), 'Rizan' => array() );
			$bnote = array( 'PAMP' => 'The photo shows the design. Your size and card may look a little different.', 'RG Refinery' => 'The photo shows the 15 g piece. Other sizes look a little different.' );
			$burl = array();
			foreach ( array( '' => $bpic ) + $bown as $bn => $set ) {
				foreach ( $set as $bs => $bid ) {
					$bu = wp_get_attachment_image_url( $bid, 'full' );
					if ( $bu ) {
						$burl[ $bn . '|' . $bs ] = $bu;
					}
				}
			}
			/* Sizes sold for one brand only: the script below lists them only while that brand is picked. */
			$bonly = array( '½ oz (15.6 g)' => 'Rizan', '2 tola (23.3 g)' => 'Rizan' );
			$sizes = '';
			foreach ( array( '1 g', '2.5 g', '5 g', '10 g', '½ oz (15.6 g)', '20 g', '2 tola (23.3 g)', '1 oz (31.1 g)', '50 g', '100 g', 'Another size' ) as $bs ) {
				$sizes .= '<option' . ( '10 g' === $bs ? ' selected' : '' ) . ( isset( $bonly[ $bs ] ) ? ' data-only="' . esc_attr( $bonly[ $bs ] ) . '"' : '' ) . '>' . esc_html( $bs ) . '</option>';
			}
			$bnow = isset( $burl['PAMP|10 g'] ) ? $burl['PAMP|10 g'] : ( isset( $burl['|10 g'] ) ? $burl['|10 g'] : '' );
			$fig  = $bnow ? '<figure class="pic" id="tjsBuPic" data-pics="' . esc_attr( wp_json_encode( $burl ) ) . '" data-notes="' . esc_attr( wp_json_encode( $bnote ) ) . '"><img src="' . esc_url( $bnow ) . '" width="1200" height="900" alt="PAMP gold bullion, 10 g" decoding="async"><figcaption><b aria-live="polite">PAMP, 10 g</b><span data-t="An illustration of the size, not the brand\'s own design. Ask us for photos of the actual piece.">' . esc_html( $bnote['PAMP'] ) . '</span></figcaption></figure>' : '';
			$body = '<div class="bu' . ( $fig ? ' has-pic' : '' ) . '">' . $fig . '<form action="' . esc_url( $wa ) . '" method="get" target="_blank" id="tjsBullion"><h2 class="serif">Ask for a price</h2>'
				. '<input type="hidden" name="text" value="Hello, I would like to ask about gold bullion.">'
				. '<fieldset><legend>I want to</legend><label class="o"><input type="radio" name="deal" value="buy" checked><span>Buy</span></label><label class="o"><input type="radio" name="deal" value="sell"><span>Sell</span></label></fieldset>'
				. '<fieldset class="b3"><legend>Brand</legend>' . $brands . '</fieldset>'
				. '<div class="f"><label for="tjsBuS">Size of each piece</label><select id="tjsBuS">' . $sizes . '</select></div>'
				. '<div class="f"><label for="tjsBuQ">How many</label><input id="tjsBuQ" type="text" inputmode="numeric" autocomplete="off" maxlength="4" value="1"></div>'
				. '<button type="submit">Ask on WhatsApp</button><p class="s">Opens WhatsApp with your answers filled in. You can edit the message before sending.</p></form>'
				. '<dl><dt>Buying from us</dt><dd>Choose the brand and size you want. We confirm what is available and the price before you decide.</dd>'
				. '<dt>Selling to us</dt><dd>Send photos of the front, the back and the sealed certificate card, if you have it. We check the bullion in person before we agree a price.</dd>'
				. '<dt>How it is priced</dt><dd>Gold bullion follows the day\'s gold rate, so every price is a personal quote and is confirmed on the day.</dd>'
				. '<dt>Visiting us</dt><dd>By appointment only, at Gold Souq, Al Ras, Deira, Dubai. Please bring your Emirates ID or passport, as UAE rules for gold dealers can require it. <a href="' . esc_url( home_url( '/contact-us/' ) ) . '">Contact us</a></dd>'
				. '<dt>Licensed in Dubai</dt><dd style="margin-bottom:0">RAYD TRADING L.L.C, trade licence no. 659500, licensed for trading raw gold and precious metals.</dd></dl></div>'
				. '<script id="tjs-bullion-js">(function(){var f=document.getElementById("tjsBullion");if(!f)return;function g(i){return document.getElementById(i).value.trim();}f.addEventListener("submit",function(){var d=f.querySelector("[name=deal]:checked").value,s=g("tjsBuS"),n=parseInt(g("tjsBuQ"),10),b=f.querySelector("[name=brand]:checked").value;f.elements.text.value="Hello, I would like to "+d+" "+b+" gold bullion. Size: "+s.toLowerCase()+". Quantity: "+(n>0?n:1)+". Could you send me a price?";var r=f.querySelectorAll("[name=deal],[name=brand]");r.forEach(function(x){x.disabled=true;});setTimeout(function(){r.forEach(function(x){x.disabled=false;});},0);});'
				. 'var S=document.getElementById("tjsBuS"),A=[].slice.call(S.options);function fit(){var b=f.querySelector("[name=brand]:checked").value,v=S.value;S.textContent="";A.forEach(function(o){if((o.getAttribute("data-only")||b)===b)S.appendChild(o);});S.value=v;if(S.value!==v)S.value="10 g";}f.addEventListener("change",function(e){if(e.target.name==="brand")fit();});window.addEventListener("pageshow",fit);fit();'
				. 'var P=document.getElementById("tjsBuPic");if(!P)return;var M=JSON.parse(P.getAttribute("data-pics")),m=P.querySelector("img"),c=P.querySelector("b"),t=P.querySelector("span"),T=t.getAttribute("data-t"),N=JSON.parse(P.getAttribute("data-notes")),k=0;function pick(){var b=f.querySelector("[name=brand]:checked").value,s=g("tjsBuS"),own=M[b+"|"+s],u=own||M["|"+s],n=++k;c.textContent=b+", "+(s==="Another size"?"another size":s);t.textContent=own?(N[b]||""):T;m.alt=b+" gold bullion, "+s.toLowerCase()+(own?"":", illustration");if(!u||m.src===u)return;var i=new Image();i.onload=function(){if(n!==k)return;m.classList.add("sw");setTimeout(function(){if(n===k)m.src=u;m.classList.remove("sw");},140);};i.src=u;}'
				. 'f.addEventListener("change",pick);f.addEventListener("focusin",function(){if(P.w)return;P.w=1;Object.keys(M).forEach(function(q){(new Image()).src=M[q];});});window.addEventListener("pageshow",pick);pick();})();</script>';
		} elseif ( 'purity' === $k ) {
			$cards = tjs_cx_purity_cards();
			$body  = '<p class="cx-note">22K is 91.6% gold, against 75% for 18K: a deeper, warmer yellow and more gold in every gram. Every 22K piece is priced on request: open a piece to ask for a personal quotation with a live video. Higher-purity gold is softer, so we recommend it for pieces that are not worn every day against hard surfaces.</p>'
				. ( $cards ? '<div class="cx-grid">' . $cards . '</div><a class="btn" href="' . esc_url( home_url( '/product-category/kt-gold/22k-gold/' ) ) . '" style="margin-top:28px">Shop all 22K gold</a>' : '<div class="empty"><h2 class="serif">Coming soon</h2><p>Message us on WhatsApp and we will quote any piece in 22K.</p><a class="btn" href="' . esc_url( $wa ) . '">WhatsApp us</a></div>' );
		} elseif ( 'offers' === $k ) {
			$cards = tjs_cx_sale_cards();
			$body  = $cards ? '<div class="cx-grid">' . $cards . '</div>' : '<div class="empty"><h2 class="serif">No offers right now</h2><p>New offers appear here first. Browse the full collection in the meantime, or ask us on WhatsApp about a piece you love.</p><a class="btn" href="' . esc_url( home_url( '/shop/' ) ) . '">Shop all jewellery</a></div>';
		} elseif ( function_exists( 'tjs_xm_on' ) && ( tjs_xm_on() || tjs_vl_on() ) ) {
			$body = tjs_xm_body();
		} else {
			$act  = tjs_cx_active_holiday();
			$hols = tjs_cx_opts()['holidays'];
			$cards = $act ? tjs_cx_sale_cards( $act ) : '';
			if ( ! $cards ) {
				$act = ''; // 2026-12-21 (owner: "Hide the Holiday Specials wording"): with no pieces on offer, no "On now" tag and no "specials are on their way" line.
			}
			$list = '';
			foreach ( $hols as $hk => $h ) {
				$list .= '<div class="' . ( $act === $hk ? 'now' : '' ) . '"><b>' . esc_html( $h['name'] ) . '</b><span>' . ( $act === $hk ? 'On now · until ' : '' ) . esc_html( $act === $hk ? wp_date( 'j M', strtotime( $h['to'] ) ) : wp_date( 'j M', strtotime( $h['from'] ) ) . ' – ' . wp_date( 'j M Y', strtotime( $h['to'] ) ) ) . '</span></div>';
			}
			$body  = '<div class="hol">' . $list . '</div>'
				. ( $cards ? '<h2 class="serif" style="font-size:30px;margin:0 0 18px">' . esc_html( $hols[ $act ]['name'] ) . ' specials</h2><div class="cx-grid">' . $cards . '</div>'
					: '<div class="empty"><p>Every piece in the shop comes with free delivery across the UAE.</p><a class="btn" href="' . esc_url( home_url( '/shop/' ) ) . '">Shop all jewellery</a></div>' );
		}
		return tjs_cx_css() . '<div class="tjscx" data-cx="' . esc_attr( $k ) . '"><section class="cx-hero" style="--vt:cx-' . esc_attr( $k ) . '"><div class="w"><div class="copy"><p class="eyebrow">' . esc_html( $pg['eyebrow'] ) . '</p><h1 class="serif">' . esc_html( $pg['title'] ) . '</h1><p class="lead">' . esc_html( $pg['lead'] ) . '</p></div><div class="frame"><video muted loop playsinline autoplay preload="metadata" disablepictureinpicture aria-hidden="true" tabindex="-1" data-cx-src="' . esc_url( tjs_cx_video_url( $pg['video'] ) ) . '"></video></div></div></section><section class="cx-body"><div class="w">' . $body . '</div></section></div>' . tjs_cx_video_js();
	} );
}
