/**
 * TJS Gold Options — 2026-12-08 (WPCode PHP snippet, Run Everywhere). Owner: "Can you ADD this [a ring options picker:
 * metal, karat, diamond shape, carat, setting, natural / lab-grown], and add an ORDER NOW button along with this for the
 * per-piece pages, and use the calculation API that we used to change the price per gold karat and gold weight."
 * Owner's choices (8 Dec): karats 14K / 18K / 22K with 110 USD/g as the 18K rate, other karats by purity (x 14/18, x 22/18);
 * show metal colour, diamond origin, total diamond weight steps, shape and setting; lab-grown diamonds 75 USD/ct.
 *
 * On product pages of gold pieces priced by the Gold pricing formula (snippet 5629: products with a gold weight):
 *  - a picker above the quantity: metal colour (yellow / white / rose), karat (14K / 18K / 22K, default 18K) and, on
 *    pieces with diamonds, diamond origin (natural / lab-grown), total diamond weight (the piece's own weight plus a few
 *    standard steps), diamond shape and (rings) setting profile. A "Your price" line updates as choices change.
 *  - an "Order now" button next to Add to cart: adds the piece with the chosen options and goes straight to checkout.
 * Price = the listed price + ( formula with the chosen options - formula with the piece's own options ), so the default
 * choice always costs exactly the listed price. Formula (5629): ( gold g x gold rate x karat/18 + diamond ct x diamond rate
 * + colour stone ct x 100 + gold g x 30 ) x 3.675 x 1.4; gold rate follows the daily gold price; diamond rate 150 USD/ct
 * natural, lab-grown from Gold pricing settings ("labdia", default 75). Colour, shape and setting do not change the price.
 * The choices are checked again on the server, shown in the cart and saved on the order line.
 * 9 Dec (owner, after two ChatGPT design notes: "Build it, but don't do what you recommended [not to]"): the product title and
 * a "Your design" line follow the choices; one price (the theme's price at the top) updates live, with the total incl. VAT
 * under it; diamond shape as drawn icons and setting as buttons; on solitaires a to-scale drawing of each diamond weight;
 * a one-line explanation under metal, karat, origin and setting; Order now is the one main button (the WhatsApp quote
 * button becomes an outline, the old Buy now links that skipped the picker are hidden); every WhatsApp link on the page
 * carries the full design, price and a link that reopens the page with the same choices ("Copy link to this design" too,
 * ?tjs_go_*= / ?tjs_ring_size= in the URL pre-selects them); on phones the rows fold open one at a time and the bottom bar
 * shows the live price with Order now (instead of "Price on request").
 * 9 Dec (owner: "Build the six"): "Restore original" button; "Save this design" (kept in the shopper's browser, listed
 * under "Your saved designs"); a design number (TJS-<product>-<code>, the same for the same choices) in the design box,
 * the WhatsApp message, the cart and the order line; "Edit design" in the cart reopens the piece with its choices and
 * replaces that bag line when added again; a ring size helper (inside diameter in mm -> US size); and a "Changed from
 * the original" list with the price difference.
 * 9 Dec (owner's answers): karats 9K and 21K on every piece and 24K on plain gold only (priced by the same rule, gold
 * cost x karat/18); ChatGPT's carat ranges go live ("1 ct" = an actual weight of 0.98-1.08 ct) with an optional
 * "Guarantee at least" (price unchanged), shown on the page, in the cart and on the order; diamond colour and clarity as a
 * preference whose price is confirmed on WhatsApp (Add to cart and Order now give way to "Ask for a price on WhatsApp",
 * and the cart refuses such a design); "Find a design within your budget" suggests up to three versions of the piece.
 * Undo: deactivate this snippet (cart prices go back to the listed prices; nothing else depends on it).
 */
if ( ! function_exists( 'tjs_go_applies' ) ) {

	function tjs_go_karats() {
		return array( 9 => '9K', 14 => '14K', 18 => '18K', 21 => '21K', 22 => '22K', 24 => '24K' );
	}
	/* 24K is too soft to hold stones: offered only on plain gold pieces. */
	function tjs_go_karats_for( $a ) {
		$k = tjs_go_karats();
		/* 14 Dec (owner: "take off the 21K selection, its only 9K, 14K, 18K, 22K"): 21K is no longer offered. Its label stays above so older bag lines still read correctly. */
		/* Then (owner: "Yes, remove 24K"): 24K is no longer offered on any piece either. */
		unset( $k[21], $k[24] );
		return $k;
	}
	/* Diamond colour and clarity preferences: priced on WhatsApp, so a design with one cannot go in the cart. */
	function tjs_go_colors() {
		return array( 'std' => 'As listed', 'DEF' => 'D–F (colourless)', 'GH' => 'G–H (near colourless)', 'IJ' => 'I–J (faint warmth)' );
	}
	function tjs_go_clarities() {
		return array( 'std' => 'As listed', 'FLIF' => 'FL–IF (flawless)', 'VVS' => 'VVS1–VVS2', 'VS' => 'VS1–VS2', 'SI' => 'SI1–SI2' );
	}
	/* Accepted actual weight for each nominal diamond weight (owner, 9 Dec: use ChatGPT's table). */
	function tjs_go_ranges() {
		return array(
			'0.05' => array( 0.04, 0.06 ), '0.1' => array( 0.08, 0.12 ), '0.15' => array( 0.13, 0.17 ), '0.2' => array( 0.18, 0.22 ),
			'0.25' => array( 0.23, 0.28 ), '0.3' => array( 0.29, 0.34 ), '0.35' => array( 0.35, 0.37 ), '0.4' => array( 0.38, 0.44 ),
			'0.45' => array( 0.45, 0.47 ), '0.5' => array( 0.48, 0.55 ), '0.6' => array( 0.58, 0.65 ), '0.7' => array( 0.68, 0.73 ),
			'0.75' => array( 0.74, 0.79 ), '0.8' => array( 0.80, 0.85 ), '0.9' => array( 0.88, 0.97 ), '1' => array( 0.98, 1.08 ),
			'1.1' => array( 1.09, 1.19 ), '1.25' => array( 1.20, 1.34 ), '1.5' => array( 1.48, 1.60 ), '1.75' => array( 1.70, 1.85 ),
			'2' => array( 1.98, 2.15 ), '2.25' => array( 2.20, 2.39 ), '2.5' => array( 2.48, 2.65 ), '2.75' => array( 2.70, 2.89 ),
			'3' => array( 2.98, 3.20 ), '3.5' => array( 3.45, 3.70 ), '4' => array( 3.98, 4.25 ), '4.5' => array( 4.45, 4.70 ),
			'5' => array( 4.98, 5.30 ), '6' => array( 5.95, 6.35 ), '7' => array( 6.95, 7.40 ), '8' => array( 7.95, 8.45 ),
			'9' => array( 8.95, 9.50 ), '10' => array( 9.95, 10.50 ),
		);
	}
	function tjs_go_range( $ct ) {
		$r = tjs_go_ranges();
		$k = tjs_go_fct( $ct );
		return isset( $r[ $k ] ) ? $r[ $k ] : null;
	}
	function tjs_go_metals() {
		return array( 'yellow' => 'Yellow Gold', 'white' => 'White Gold', 'rose' => 'Rose Gold' );
	}
	function tjs_go_shapes() {
		return array( 'Round', 'Oval', 'Cushion', 'Princess', 'Emerald', 'Pear', 'Marquise', 'Heart', 'Radiant', 'Asscher', 'Baguette', 'Mixed' );
	}
	/* 9 Dec: "Mixed" is the piece's own mix of cuts, shown as "As designed". */
	function tjs_go_shape_label( $s ) {
		return 'Mixed' === $s ? 'As designed' : $s;
	}
	/* The shape a piece is listed with: two cuts in the name, "Mixed-Cut", or (when the name names no cut) two cuts in the description mean Mixed. */
	function tjs_go_shape_of( $product, $name ) {
		$list = implode( '|', array_diff( tjs_go_shapes(), array( 'Mixed' ) ) );
		/* 30 Dec 2026 (owner: shapes "by their main stone"): the piece's Diamond shape says it when there is exactly one; only then the name is read. */
		$own = wc_get_product_terms( $product->get_id(), 'pa_diamond-shape', array( 'fields' => 'names' ) );
		if ( ! is_wp_error( $own ) && 1 === count( $own ) ) {
			$own = str_replace( '-Cut', '', $own[0] );
			if ( in_array( $own, tjs_go_shapes(), true ) ) {
				return $own;
			}
		}
		$find = function ( $t ) use ( $list ) {
			preg_match_all( '/\b(' . $list . ')s?(?:-Cut)?\b/i', (string) $t, $m );
			return array_values( array_unique( array_map( 'ucfirst', array_map( 'strtolower', $m[1] ) ) ) );
		};
		if ( preg_match( '/\bmixed[- ]cut/i', $name ) || count( $find( $name ) ) > 1 ) {
			return 'Mixed';
		}
		if ( preg_match( '/\b(' . $list . ')(?:-Cut)?\b[^|]{0,30}\bDiamond/i', $name, $m ) ) {
			return ucfirst( strtolower( $m[1] ) );
		}
		if ( ! $find( $name ) ) {
			$d = $find( wp_strip_all_tags( $product->get_short_description() ) );
			if ( ! $d ) {
				$full = preg_split( '/Metal:/i', wp_strip_all_tags( $product->get_description() ) );
				$d    = $find( $full[0] );
			}
			if ( count( $d ) > 1 ) {
				return 'Mixed';
			}
		}
		return 'Round';
	}
	function tjs_go_settings() {
		return array( 'Standard', 'Low profile' );
	}

	/* 30 Dec 2026 (owner: titles say just "Gold", customers choose the colour): the colour a piece is photographed in comes from its Metal colour attribute, not its title. */
	function tjs_go_metal_of( $product ) {
		$t = wc_get_product_terms( $product->get_id(), 'pa_metal-colour', array( 'fields' => 'slugs' ) );
		$t = is_wp_error( $t ) || ! $t ? $product->get_name() : str_replace( '-', ' ', (string) reset( $t ) );
		return preg_match( '/\b(white|yellow|rose)\b/i', $t, $m ) ? strtolower( $m[1] ) : '';
	}

	/* 30 Dec 2026 (owner: "disable the diamond shape changer, enable these if its a changeable design"): only a piece ticked "Changeable design" on its product page
	   (solitaires, plain matching studs) offers another diamond shape or size. Every other piece is made with the stones in the design. */
	function tjs_go_changeable( $product ) {
		return 'yes' === $product->get_meta( '_tjs_changeable' );
	}

	/* 30 Dec 2026 (owner: "mention its only Pendant, no chain, we give an option where they can have a chain for the pendant or not"): everything in Pendants (52)
	   that is not also a necklace (39, which comes with its chain). A chain is 16 inch (about 1 g) or 18 inch (about 1.5 g), TJS_CHAIN_PRICE for either. */
	if ( ! defined( 'TJS_CHAIN_PRICE' ) ) {
		define( 'TJS_CHAIN_PRICE', 500 ); /* AED, VAT included */
	}
	function tjs_go_chains() {
		return array( '16' => '16 inch chain, approx. 1 g', '18' => '18 inch chain, approx. 1.5 g' );
	}
	/* 30 Dec 2026 (owner: "For these types of pendants, we will and must include chain"): a pendant fixed to its chain on both sides (tick on the product page).
	   Its price already holds the chain (snippet 5629); the customer only chooses the length. */
	function tjs_go_chain_incl( $product ) {
		return 'yes' === $product->get_meta( '_tjs_chain_incl' );
	}
	function tjs_go_is_pendant( $id ) {
		return has_term( 52, 'product_cat', $id ) && ! has_term( 39, 'product_cat', $id );
	}

	/* The piece's own measurements, or null when the options do not apply. */
	function tjs_go_applies( $product ) {
		if ( ! $product || ! is_a( $product, 'WC_Product' ) || ! $product->is_type( 'simple' ) || ! function_exists( 'tjs_gp_opts' ) ) {
			return null;
		}
		$g     = (float) $product->get_meta( '_tjs_gold_g' );
		$price = (float) $product->get_regular_price( 'edit' );
		if ( $g <= 0 || $price <= 0 || ! $product->is_purchasable() ) {
			return null;
		}
		$name = $product->get_name();
		$d    = (float) $product->get_meta( '_tjs_dia_ct' );
		$c    = (float) $product->get_meta( '_tjs_col_ct' );
		$shape = tjs_go_shape_of( $product, $name );
		$metal = tjs_go_metal_of( $product );
		$metal = $metal ? $metal : 'yellow';
		return array(
			'g'       => $g,
			'd'       => $d,
			'c'       => $c,
			'price'   => $price,
			'ring'    => (bool) preg_match( '/\bring\b/i', $name ),
			'metal'   => $metal,
			'shape'   => $shape,
			'chg'     => tjs_go_changeable( $product ),
			'pend'    => tjs_go_is_pendant( $product->get_id() ),
			'cinc'    => tjs_go_chain_incl( $product ),
			'ct_opts' => tjs_go_changeable( $product ) ? tjs_go_ct_options( $d ) : array(),
			/* 24 Dec 2026: also true for a piece with no recorded origin, so it opens on lab-grown at its listed price; natural is always an inquiry. */
			'lab'     => $d > 0 && ! tjs_go_is_natural( $product ),
			/* 14 Dec: the karat the piece is made in (its listed price is for this karat), preselected in the picker. */
			'k'       => function_exists( 'tjs_gp_karat' ) ? tjs_gp_karat( $product ) : 18,
		);
	}

	/* 10 Dec: a piece listed as lab-grown (Diamond Origin attribute, and not also natural) is sold only as lab-grown, at its listed price. */
	function tjs_go_is_lab( $product ) {
		$t = wc_get_product_terms( $product->get_id(), 'pa_diamond-origin', array( 'fields' => 'names' ) );
		$t = is_wp_error( $t ) ? '' : strtolower( implode( ' ', $t ) );
		return false !== strpos( $t, 'lab' ) && false === strpos( $t, 'natural' );
	}

	function tjs_go_is_natural( $product ) {
		$t = wc_get_product_terms( $product->get_id(), 'pa_diamond-origin', array( 'fields' => 'names' ) );
		$t = is_wp_error( $t ) ? '' : strtolower( implode( ' ', $t ) );
		return false !== strpos( $t, 'natural' ) && false === strpos( $t, 'lab' ); /* both words = made with either, as the customer chooses (so both filters find it) */
	}

	/* 24 Dec 2026, owner (evening): every natural diamond is price on request, until the owner sends the natural rate. 25 Dec: once WooCommerce > Gold pricing
	   has a natural rate, natural shows a price up to the weight limit set there, and stays on request above it. */
	function tjs_go_natural_ask( $s ) {
		if ( ! is_array( $s ) || ! isset( $s['origin'], $s['ct'] ) || 'natural' !== $s['origin'] || (float) $s['ct'] <= 0 ) {
			return false;
		}
		$r = tjs_go_rates();
		return $r['nat'] <= 0 || (float) $s['ct'] > $r['natmax'] + 1e-9;
	}

	/* Total diamond weights offered. 30 Dec 2026 (owner: "Fix the ranges to a fix from 1ct, till 8ct"): always 1 to 8 ct, after the piece's own weight as photographed and priced. */
	function tjs_go_ct_options( $d ) {
		if ( $d <= 0 ) {
			return array();
		}
		$own  = round( $d, 2 );
		$opts = array( 1.0, 2.0, 3.0, 4.0, 5.0, 6.0, 7.0, 8.0 );
		foreach ( $opts as $s ) {
			if ( abs( $s - $own ) < 0.001 ) {
				return $opts;
			}
		}
		return array_merge( array( $own ), $opts );
	}

	function tjs_go_rates() {
		$o = tjs_gp_opts();
		return array(
			'gold18' => tjs_gp_gold_rate( $o ),
			'dia'    => (float) $o['rates']['dia'],
			'labdia' => isset( $o['rates']['labdia'] ) ? (float) $o['rates']['labdia'] : 75.0,
			'col'    => (float) $o['rates']['col'],
			'lab'    => (float) $o['rates']['lab'],
			'fx'     => (float) $o['rates']['fx'],
			'mk'     => (float) $o['rates']['mk'],
			'mk2'    => isset( $o['rates']['mk2'] ) ? (float) $o['rates']['mk2'] : 0.0,
			'mk_at'  => isset( $o['rates']['mk_at'] ) ? (float) $o['rates']['mk_at'] : 0.0,
			'nat'    => isset( $o['rates']['nat'] ) ? (float) $o['rates']['nat'] : 0.0,
			'natmax' => isset( $o['rates']['nat_max'] ) ? (float) $o['rates']['nat_max'] : 1.0,
		);
	}

	/* The markup of a piece: set by its cost as listed (see tjs_gp_mk) and kept for all its versions, so a smaller or 9K version never costs more. */
	function tjs_go_mk( $a, $r, $natural = false ) {
		$k = isset( $a['k'] ) ? (int) $a['k'] : 18;
		if ( $natural && $r['nat'] > 0 ) {
			$r['dia'] = $r['nat']; /* the natural versions of a piece have their own, higher cost */
		}
		return function_exists( 'tjs_gp_mk' ) ? tjs_gp_mk( ( $a['g'] * $r['gold18'] * $k / 18 + $a['d'] * $r['dia'] + $a['c'] * $r['col'] + $a['g'] * $r['lab'] ) * $r['fx'], $r ) : $r['mk'];
	}

	/* Formula value (AED incl. VAT, unrounded) for given choices. */
	function tjs_go_formula( $a, $karat, $origin, $ct, $r ) {
		$nat   = 'natural' === $origin && $r['nat'] > 0;
		$drate = $nat ? $r['nat'] : ( 'lab' === $origin && empty( $a['lab'] ) ? $r['labdia'] : $r['dia'] ); /* 10 Dec: lab-grown pieces keep the diamond rate their listed price was worked out with */
		return ( $a['g'] * $r['gold18'] * $karat / 18 + $ct * $drate + $a['c'] * $r['col'] + $a['g'] * $r['lab'] ) * $r['fx'] * tjs_go_mk( $a, $r, $nat );
	}

	function tjs_go_defaults( $a ) {
		return array( 'metal' => $a['metal'], 'karat' => isset( $a['k'] ) ? (int) $a['k'] : 18, 'origin' => ! empty( $a['lab'] ) ? 'lab' : 'natural', 'ct' => $a['d'] > 0 ? round( $a['d'], 2 ) : 0, 'shape' => $a['shape'], 'setting' => 'Standard', 'min' => 0, 'color' => 'std', 'clarity' => 'std', 'chain' => ! empty( $a['cinc'] ) ? '16' : 'no' );
	}

	/* Read and check the choices from the request; anything missing or not offered falls back to the default. */
	function tjs_go_from_request( $a ) {
		$sel = tjs_go_defaults( $a );
		$get = function ( $k ) {
			return isset( $_REQUEST[ $k ] ) ? sanitize_text_field( wp_unslash( $_REQUEST[ $k ] ) ) : '';
		};
		if ( isset( tjs_go_metals()[ $get( 'tjs_go_metal' ) ] ) ) {
			$sel['metal'] = $get( 'tjs_go_metal' );
		}
		if ( isset( tjs_go_karats_for( $a )[ (int) $get( 'tjs_go_karat' ) ] ) ) {
			$sel['karat'] = (int) $get( 'tjs_go_karat' );
		}
		if ( $a['pend'] && isset( tjs_go_chains()[ $get( 'tjs_go_chain' ) ] ) ) {
			$sel['chain'] = $get( 'tjs_go_chain' );
		}
		if ( $a['d'] > 0 ) {
			if ( in_array( $get( 'tjs_go_origin' ), array( 'natural', 'lab' ), true ) ) {
				$sel['origin'] = $get( 'tjs_go_origin' );
			}
			$ct = round( (float) $get( 'tjs_go_ct' ), 2 );
			foreach ( $a['ct_opts'] as $o ) {
				if ( abs( $o - $ct ) < 0.001 ) {
					$sel['ct'] = $o;
				}
			}
			if ( $a['chg'] && in_array( $get( 'tjs_go_shape' ), tjs_go_shapes(), true ) ) {
				$sel['shape'] = $get( 'tjs_go_shape' );
			}
			if ( '1' === $get( 'tjs_go_min' ) && abs( $sel['ct'] - round( $a['d'], 2 ) ) > 0.001 && tjs_go_range( $sel['ct'] ) ) {
				$sel['min'] = 1;
			}
			if ( isset( tjs_go_colors()[ $get( 'tjs_go_color' ) ] ) ) {
				$sel['color'] = $get( 'tjs_go_color' );
			}
			if ( isset( tjs_go_clarities()[ $get( 'tjs_go_clarity' ) ] ) ) {
				$sel['clarity'] = $get( 'tjs_go_clarity' );
			}
		}
		return $sel;
	}

	/* Price for the choices: listed price + formula difference from the piece's own options. */
	function tjs_go_price( $a, $sel ) {
		$r   = tjs_go_rates();
		$def = tjs_go_defaults( $a );
		$dif = tjs_go_formula( $a, $sel['karat'], $sel['origin'], $sel['ct'], $r ) - tjs_go_formula( $a, $def['karat'], $def['origin'], $def['ct'], $r );
		$chn = ! empty( $a['pend'] ) && empty( $a['cinc'] ) && ! empty( $sel['chain'] ) && isset( tjs_go_chains()[ $sel['chain'] ] ) ? TJS_CHAIN_PRICE : 0;
		return round( $a['price'] + $dif + $chn + 1e-9, 2 );
	}

	function tjs_go_summary( $a, $sel ) {
		$out = array( 'Metal' => tjs_go_karats()[ $sel['karat'] ] . ' ' . tjs_go_metals()[ $sel['metal'] ] );
		if ( $a['pend'] ) {
			$cn           = tjs_go_chains();
			$out['Chain'] = isset( $sel['chain'], $cn[ $sel['chain'] ] ) ? $cn[ $sel['chain'] ] . ( $a['cinc'] ? ' (included)' : '' ) : 'Pendant only, no chain';
		}
		if ( $a['d'] > 0 && ! $a['chg'] ) {
			$out['Diamonds'] = ( 'lab' === $sel['origin'] ? 'Lab-grown' : 'Natural' ) . ', as designed';
		} elseif ( $a['d'] > 0 ) {
			$rg = abs( $sel['ct'] - round( $a['d'], 2 ) ) > 0.001 ? tjs_go_range( $sel['ct'] ) : null;
			$rt = '';
			if ( $rg ) {
				$rt = ! empty( $sel['min'] ) ? ' (at least ' . number_format( $sel['ct'], 2 ) . ' ct, up to ' . number_format( $rg[1], 2 ) . ' ct)' : ' (actual weight ' . number_format( $rg[0], 2 ) . '–' . number_format( $rg[1], 2 ) . ' ct)';
			}
			$out['Diamonds'] = rtrim( rtrim( number_format( $sel['ct'], 2, '.', '' ), '0' ), '.' ) . ' ct total' . $rt . ', ' . ( 'lab' === $sel['origin'] ? 'lab-grown' : 'natural' ) . ', ' . ( 'Mixed' === $sel['shape'] ? 'cuts as designed' : $sel['shape'] . ' shape' );
		}
		return $out;
	}

	function tjs_go_fct( $x ) {
		return rtrim( rtrim( number_format( (float) $x, 2, '.', '' ), '0' ), '.' );
	}

	/* Design number: the same choices always give the same number (the page script works it out the same way). */
	function tjs_go_code( $pid, $sel ) {
		$s = $sel['metal'] . '|' . $sel['karat'] . '|' . $sel['origin'] . '|' . tjs_go_fct( $sel['ct'] ) . '|' . $sel['shape'] . '|' . $sel['setting'];
		$s .= ( ! empty( $sel['min'] ) ? '|min' : '' ) . ( ! empty( $sel['color'] ) && 'std' !== $sel['color'] ? '|c:' . $sel['color'] : '' ) . ( ! empty( $sel['clarity'] ) && 'std' !== $sel['clarity'] ? '|q:' . $sel['clarity'] : '' ) . ( ! empty( $sel['chain'] ) && 'no' !== $sel['chain'] ? '|chain' . $sel['chain'] : '' );
		$h = 0;
		for ( $i = 0, $n = strlen( $s ); $i < $n; $i++ ) {
			$h = ( $h * 31 + ord( $s[ $i ] ) ) & 0xFFFFFFFF;
		}
		return 'TJS-' . (int) $pid . '-' . strtoupper( base_convert( (string) $h, 10, 36 ) );
	}

	/* 24 Dec: the bag shows the real photo of the chosen gold colour when the design has one (alt text ", in white gold" etc.). */
	add_filter( 'woocommerce_cart_item_thumbnail', function ( $html, $item ) {
		if ( empty( $item['tjs_go']['metal'] ) || empty( $item['data'] ) || ! is_object( $item['data'] ) ) {
			return $html;
		}
		$end = ', in ' . $item['tjs_go']['metal'] . ' gold';
		foreach ( $item['data']->get_gallery_image_ids() as $id ) {
			if ( false !== stripos( (string) get_post_meta( $id, '_wp_attachment_image_alt', true ), $end ) ) {
				return wp_get_attachment_image( $id, 'woocommerce_thumbnail' );
			}
		}
		return $html;
	}, 20, 2 );

	/* Link from a bag line back to the product page with its choices; adding again replaces that line. */
	function tjs_go_edit_url( $item ) {
		$s    = $item['tjs_go'];
		$args = array( 'tjs_go_metal' => $s['metal'], 'tjs_go_karat' => $s['karat'] );
		$a    = tjs_go_applies( wc_get_product( $item['product_id'] ) );
		if ( $a && $a['d'] > 0 ) {
			$args['tjs_go_origin'] = $s['origin'];
			$args['tjs_go_ct']     = tjs_go_fct( $s['ct'] );
			$args['tjs_go_shape']  = $s['shape'];
			if ( ! empty( $s['min'] ) ) {
				$args['tjs_go_min'] = 1;
			}
		}
		if ( ! empty( $item['tjs_ring_size'] ) ) {
			$args['tjs_ring_size'] = $item['tjs_ring_size'];
		}
		if ( ! empty( $item['key'] ) ) {
			$args['tjs_edit'] = $item['key'];
		}
		return add_query_arg( array_map( 'rawurlencode', array_map( 'strval', $args ) ), get_permalink( $item['product_id'] ) );
	}

	/* Outline of each diamond shape in a 100 x 100 box (shape icons and the size comparison both use these). */
	function tjs_go_shape_paths() {
		return array(
			'Round'    => 'M50 6A44 44 0 1 1 49.99 6Z',
			'Oval'     => 'M50 6A32 44 0 1 1 49.99 6Z',
			'Cushion'  => 'M30 10H70Q90 10 90 30V70Q90 90 70 90H30Q10 90 10 70V30Q10 10 30 10Z',
			'Princess' => 'M12 12H88V88H12Z',
			'Emerald'  => 'M32 6H68L78 16V84L68 94H32L22 84V16Z',
			'Pear'     => 'M50 4C64 26 80 44 80 64A30 30 0 0 1 20 64C20 44 36 26 50 4Z',
			'Marquise' => 'M50 4C74 30 74 70 50 96C26 70 26 30 50 4Z',
			'Heart'    => 'M50 90C20 66 8 50 8 32A21 21 0 0 1 50 24A21 21 0 0 1 92 32C92 50 80 66 50 90Z',
			'Radiant'  => 'M28 8H72L84 20V80L72 92H28L16 80V20Z',
			'Asscher'  => 'M28 10H72L90 28V72L72 90H28L10 72V28Z',
			'Baguette' => 'M36 6H64V94H36Z',
			'Mixed'    => 'M24 34A16 16 0 1 1 23.99 34Z M46 12H60V88H46Z M80 30C88 44 94 54 94 64A14 14 0 0 1 66 64C66 54 72 44 80 30Z',
		);
	}

	/* One-line explanations shown under a row for the option picked. */
	function tjs_go_hints() {
		return array(
			'metal'   => array(
				'yellow' => 'Classic warm gold.',
				'white'  => 'Gold mixed with white metals for a cool, silvery look.',
				'rose'   => 'Gold mixed with copper for a soft pink tone.',
			),
			'karat'   => array(
				9  => '37.5% gold. The lowest price and very hard-wearing, with a paler colour.',
				14 => '58.5% gold. Harder-wearing, at a lower price than 18K.',
				18 => '75% gold. The classic choice for fine jewellery.',
				21 => '87.5% gold. A rich, deep colour, popular in the Gulf; softer than 18K.',
				22 => '91.6% gold, yellow gold only. The richest colour; softer, so best for pieces worn with care. Priced on request on WhatsApp.',
				24 => '99.9% gold. Pure gold with the deepest colour; very soft, so only for plain gold pieces.',
			),
			'origin'  => array(
				'natural' => 'Mined from the earth. The traditional choice.',
				'lab'     => 'Grown in a laboratory with the same crystal structure as a mined diamond, for a lower price.',
			),
			'setting' => array(
				'Standard'    => 'The stone sits higher, so more light reaches it.',
				'Low profile' => 'The stone sits closer to the finger and is less likely to catch.',
			),
		);
	}

	/* Pages with the picker get a body class, so the styles below can adjust the rest of the product page. */
	add_filter( 'body_class', function ( $classes ) {
		if ( function_exists( 'is_product' ) && is_product() && tjs_go_applies( wc_get_product( get_queried_object_id() ) ) ) {
			$classes[] = 'tjs-go-page';
		}
		return $classes;
	} );

	/* ---------- Product page: picker ---------- */
	add_action( 'woocommerce_before_add_to_cart_quantity', function () {
		global $product;
		$a = tjs_go_applies( $product );
		if ( ! $a ) {
			return;
		}
		$def   = tjs_go_defaults( $a );
		$r     = tjs_go_rates();
		$mkn   = tjs_go_mk( $a, $r, true );
		$r['mk'] = tjs_go_mk( $a, $r );
		$natup = $r['nat'] > 0 ? $r['natmax'] : 0;
		if ( $natup > 0 ) {
			$r['mkn'] = $mkn;
		} else {
			unset( $r['nat'], $r['natmax'] );
		}
		unset( $r['mk2'], $r['mk_at'] );
		$hints = tjs_go_hints();
		if ( ! empty( $a['lab'] ) ) {
			$r['labdia']            = $r['dia'];
			$hints['origin']['lab'] = 'Grown in a laboratory with the same crystal structure as a mined diamond.';
		}
		$hints['origin']['natural'] = $natup > 0 ? 'Mined from the earth. Above ' . tjs_go_fct( $natup ) . ' ct in total, the price is on request.' : 'Mined from the earth. Price on request: please ask us on WhatsApp.';
		$paths = tjs_go_shape_paths();
		$excl  = wc_tax_enabled() && 'excl' === get_option( 'woocommerce_tax_display_shop' );
		/* 21 Dec 2026: prices are now shown with VAT (WooCommerce display "incl"); the rounding still works before VAT, as in snippet 5664, so 'vat' is the rate whenever prices are stored with VAT and 'incl' says the page shows them with it. */
		$incl  = wc_tax_enabled() && wc_prices_include_tax() && ! $excl;
		/* 21 Dec 2026, later: the price WITH VAT now rounds up to the next 10 AED (snippet 5664), so 'vat' is the rate only when the page shows prices without VAT; otherwise 1, and the page rounds the VAT-inclusive figure like the cart. */
		$vat   = $excl ? 1 + array_sum( WC_Tax::calc_tax( 100, WC_Tax::get_base_tax_rates( $product->get_tax_class() ), false ) ) / 100 : 1;
		/* 9 Dec: the currency switcher's rate for the visitor's currency (1 in AED), read by converting 1000 with snippet 5664's rounding switched off for a moment, so the page rounds USD the same way as the cart. */
		$fxr = 1;
		if ( function_exists( 'tjs_ru10_fx' ) && get_woocommerce_currency() !== get_option( 'woocommerce_currency' ) ) {
			remove_filter( 'woocommerce_product_get_price', 'tjs_ru10', 1 );
			remove_filter( 'woocommerce_product_get_price', 'tjs_ru10_fx', PHP_INT_MAX - 10 );
			$fxr = (float) apply_filters( 'woocommerce_product_get_price', '1000', $product ) / 1000;
			add_filter( 'woocommerce_product_get_price', 'tjs_ru10', 1, 2 );
			add_filter( 'woocommerce_product_get_price', 'tjs_ru10_fx', PHP_INT_MAX - 10, 2 );
			if ( $fxr <= 0 ) {
				$fxr = 1;
			}
		}
		$data  = array(
			'g' => $a['g'], 'd' => $a['d'], 'c' => $a['c'], 'price' => $a['price'], 'r' => $r, 'def' => $def,
			'dec' => wc_get_price_decimals(), 'ds' => wc_get_price_decimal_separator(), 'ts' => wc_get_price_thousand_separator(),
			'name' => $product->get_name(), 'sku' => $product->get_sku(), 'url' => get_permalink( $product->get_id() ),
			'ring' => $a['ring'], 'solo' => (bool) preg_match( '/solitaire/i', $product->get_name() ), 'vat' => round( $vat, 4 ), 'incl' => $incl, 'pit' => wc_prices_include_tax(), 'fxr' => round( $fxr, 6 ), 'off' => function_exists( 'tjs_cx_pct' ) ? (float) tjs_cx_pct( $product ) : 0,
			'paths' => $paths, 'pid' => $product->get_id(), 'ranges' => tjs_go_ranges(), 'lab' => ! empty( $a['lab'] ), 'chg' => $a['chg'], 'pend' => $a['pend'], 'chp' => $a['pend'] && ! $a['cinc'] ? TJS_CHAIN_PRICE : 0,
		);
		$fmt_ct = function ( $x ) {
			return rtrim( rtrim( number_format( $x, 2, '.', '' ), '0' ), '.' );
		};
		$svg = function ( $d ) {
			return '<svg viewBox="0 0 100 100" aria-hidden="true" focusable="false"><path d="' . esc_attr( $d ) . '"/><path class="t" d="' . esc_attr( $d ) . '" transform="translate(50 50) scale(.5) translate(-50 -50)"/></svg>';
		};
		/* A row: a heading that shows the current choice (on phones it opens and closes the row), the choices, a hint. */
		$row = function ( $key, $title, $label, $inner, $hint = false ) {
			echo '<fieldset class="tjs-go__row' . ( in_array( $key, array( 'grade', 'cert' ), true ) ? ' fx' : '' ) . '" data-row="' . esc_attr( $key ) . '"><legend><button type="button" class="tjs-go__head" aria-expanded="true"><span class="tjs-go__k">' . esc_html( $title ) . ':</span> <span class="tjs-go__v" data-tjs-go-label="' . esc_attr( $key ) . '">' . esc_html( $label ) . '</span></button></legend><div class="tjs-go__body">' . $inner . ( $hint ? '<p class="tjs-go__hint" data-tjs-go-hint="' . esc_attr( $key ) . '"></p>' : '' ) . '</div></fieldset>';
		};
		$pill = function ( $name, $value, $label, $on, $hint = '' ) {
			return '<label class="tjs-go__pill"><input type="radio" name="' . esc_attr( $name ) . '" value="' . esc_attr( $value ) . '"' . ( $on ? ' checked' : '' ) . ' data-label="' . esc_attr( $label ) . '"' . ( '' !== $hint ? ' data-hint="' . esc_attr( $hint ) . '"' : '' ) . '><span>' . esc_html( $label ) . '</span></label>';
		};

		$low = function_exists( 'tjs_go_from' ) ? tjs_go_from( $product ) : null;
		if ( $low ) {
			echo '<p class="tjs-lo-p">This design starts from <b>' . esc_html( $low['price'] ) . '</b> ' . esc_html( $low['with'] ) . '. <a rel="nofollow" href="' . esc_url( $low['url'] ) . '">See that version</a></p>';
		}
		echo '<div class="tjs-go" id="tjsGo" data-tjs-go="' . esc_attr( wp_json_encode( $data ) ) . '">';

		$in = '<div class="tjs-go__swatches">';
		foreach ( tjs_go_metals() as $k => $l ) {
			$in .= '<label class="tjs-go__sw tjs-go__sw--' . esc_attr( $k ) . '" title="' . esc_attr( $l ) . '"><input type="radio" name="tjs_go_metal" value="' . esc_attr( $k ) . '"' . checked( $def['metal'], $k, false ) . ' data-label="' . esc_attr( $l ) . '" data-hint="' . esc_attr( $hints['metal'][ $k ] ) . '"><span aria-hidden="true"></span><em class="screen-reader-text">' . esc_html( $l ) . '</em></label>';
		}
		$row( 'metal', 'Metal', tjs_go_karats()[ $def['karat'] ] . ' ' . tjs_go_metals()[ $def['metal'] ], $in . '</div>', true );

		$in = '<div class="tjs-go__pills">';
		foreach ( tjs_go_karats_for( $a ) as $k => $l ) {
			$in .= $pill( 'tjs_go_karat', $k, $l, (int) $def['karat'] === $k, $hints['karat'][ $k ] );
		}
		$row( 'karat', 'Gold karat', tjs_go_karats()[ $def['karat'] ], $in . '</div>', true );

		if ( $a['pend'] && $a['cinc'] ) {
			$in = '<div class="tjs-go__pills tjs-go__pills--wide">'
				. $pill( 'tjs_go_chain', '16', '16 inch chain', true, 'The chain is included in the price. Gold, approx. 1 g.' )
				. $pill( 'tjs_go_chain', '18', '18 inch chain', false, 'The chain is included in the price. Gold, approx. 1.5 g.' );
			$row( 'chain', 'Chain, included', '16 inch chain', $in . '</div>', true );
		} elseif ( $a['pend'] ) {
			$in = '<div class="tjs-go__pills tjs-go__pills--wide">'
				. $pill( 'tjs_go_chain', 'no', 'Pendant only', true, 'The price is for the pendant only. No chain is included; a chain in the photos is for display.' )
				. $pill( 'tjs_go_chain', '16', '16 inch chain', false, 'Adds a 16 inch gold chain, approx. 1 g, for ' . TJS_CHAIN_PRICE . ' AED.' )
				. $pill( 'tjs_go_chain', '18', '18 inch chain', false, 'Adds an 18 inch gold chain, approx. 1.5 g, for ' . TJS_CHAIN_PRICE . ' AED.' );
			$row( 'chain', 'Chain', 'Pendant only', $in . '</div>', true );
		}

		if ( $a['d'] > 0 ) {
			$in = '<div class="tjs-go__pills tjs-go__pills--wide">';
			/* 24 Dec 2026 (owner): every diamond piece offers Natural and Lab-Grown. Natural is priced on WhatsApp (tjs_go_natural_ask). */
			foreach ( array( 'natural' => 'Natural', 'lab' => 'Lab-Grown' ) as $k => $l ) {
				$in .= $pill( 'tjs_go_origin', $k, $l, $def['origin'] === $k, $hints['origin'][ $k ] );
			}
			$row( 'origin', 'Diamond origin', ! empty( $a['lab'] ) ? 'Lab-Grown' : 'Natural', $in . '</div>', true );

			if ( $a['chg'] ) {
			$in = '<div class="tjs-go__shapes">';
			$shl = array_filter( tjs_go_shapes(), function ( $s ) use ( $def ) {
				return ! in_array( $s, array( 'Baguette', 'Mixed' ), true ) || $s === $def['shape'];
			} );
			if ( 'Mixed' === $def['shape'] ) {
				$shl = array_merge( array( 'Mixed' ), array_diff( $shl, array( 'Mixed' ) ) );
			}
			foreach ( $shl as $s ) {
				$in .= '<label class="tjs-go__shape"><input type="radio" name="tjs_go_shape" value="' . esc_attr( $s ) . '"' . checked( $def['shape'], $s, false ) . ' data-label="' . esc_attr( tjs_go_shape_label( $s ) ) . '"><span>' . $svg( $paths[ $s ] ) . '<em>' . esc_html( tjs_go_shape_label( $s ) ) . '</em></span></label>';
			}
			$row( 'shape', 'Diamond shape', tjs_go_shape_label( $def['shape'] ), $in . '</div>' );

			$in = '<div class="tjs-go__pills">';
			foreach ( $a['ct_opts'] as $o ) {
				$in .= $pill( 'tjs_go_ct', $o, $fmt_ct( $o ) . ' ct', abs( $o - $def['ct'] ) < 0.001 );
			}
			$in .= '</div>';
			if ( $data['solo'] ) {
				$in .= '<div class="tjs-go__cmp" data-tjs-go-cmp></div><p class="tjs-go__cmpnote">Stones drawn to scale against each other. The actual size depends on the cut.</p>';
			}
			$in .= '<p class="tjs-go__range" data-tjs-go-range></p><label class="tjs-go__min tjs-go__minct" hidden><input type="checkbox" name="tjs_go_min" value="1"><span data-tjs-go-minlabel></span></label>';
			$row( 'ct', 'Diamond size', $fmt_ct( $def['ct'] ) . ' ct', $in );
			}

			$selbox = function ( $name, $opts, $label ) {
				$h = '<label class="tjs-go__sel"><span>' . esc_html( $label ) . '</span><select name="' . esc_attr( $name ) . '">';
				foreach ( $opts as $k => $l ) {
					$h .= '<option value="' . esc_attr( $k ) . '"' . ( 'std' === $k ? ' selected' : '' ) . '>' . esc_html( $l ) . '</option>';
				}
				return $h . '</select></label>';
			};
			$row( 'grade', 'Diamond colour and clarity', 'As listed', '<div class="tjs-go__sels">' . $selbox( 'tjs_go_color', tjs_go_colors(), 'Colour' ) . $selbox( 'tjs_go_clarity', tjs_go_clarities(), 'Clarity' ) . '</div>', true );

			/* 24 Dec 2026 (owner): every piece comes with a certificate, so there is no "No certificate" choice; the Specifications say "Certified". */

			/* Setting (Standard / Low profile) row removed 2026-12-14, owner: "Take this off for everything". Every piece is made in its standard setting. */
		}

		echo '<div class="tjs-go__sum"><p><span>Your design</span><b data-tjs-go-sum></b><small class="tjs-go__no" data-tjs-go-no></small></p><div class="tjs-go__diff" data-tjs-go-diff aria-live="polite"></div>'
			. '<div class="tjs-go__acts"><button type="button" class="tjs-go__copy" data-tjs-go-copy>Copy link to this design</button><button type="button" class="tjs-go__copy" data-tjs-go-save>Save this design</button><button type="button" class="tjs-go__copy" data-tjs-go-reset hidden>Restore original</button></div>'
			. '<input class="tjs-go__link" type="text" readonly hidden aria-label="Link to this design">'
			. '<details class="tjs-go__saved" data-tjs-go-saved hidden><summary>Your saved designs (<span></span>)</summary><ul></ul></details></div>';
		echo '<details class="tjs-go__budget" data-tjs-go-budget><summary>Find a design within your budget</summary><div class="tjs-go__bbody"><label for="tjsGoBudget">Your budget, total including VAT (<span data-tjs-go-cur>AED</span>)</label><div class="tjs-go__bin"><input id="tjsGoBudget" type="text" inputmode="decimal" autocomplete="off" placeholder="e.g. 5,000"><button type="button" class="tjs-go__bgo" data-tjs-go-bgo>Show options</button></div>'
			. ( $a['d'] > 0 && empty( $a['lab'] ) ? '<label class="tjs-go__min"><input type="checkbox" data-tjs-go-bnat> Natural diamonds only</label>' : '' ) . '<div class="tjs-go__bout" data-tjs-go-bout aria-live="polite"></div></div></details>';
		echo '<p class="tjs-go__note">Made to order in your chosen gold and diamonds. Prices follow the daily gold price.</p>';
		echo '</div>';
	}, 5 );

	/* ---------- Product page: Order now ---------- */
	add_action( 'woocommerce_after_add_to_cart_button', function () {
		global $product;
		if ( ! tjs_go_applies( $product ) ) {
			return;
		}
		echo '<button type="submit" name="add-to-cart" value="' . esc_attr( $product->get_id() ) . '" formaction="' . esc_url( add_query_arg( 'tjs_order_now', '1', $product->get_permalink() ) ) . '" class="button alt tjs-order-now">Order now</button>';
	} );

	add_filter( 'woocommerce_add_to_cart_redirect', function ( $url ) {
		if ( ! empty( $_REQUEST['tjs_order_now'] ) && ! wc_notice_count( 'error' ) ) {
			wc_clear_notices();
			return wc_get_checkout_url();
		}
		return $url;
	}, 99 );

	/* Colour or clarity preferences are priced on WhatsApp, so such a design cannot be added to the cart. */
	add_filter( 'woocommerce_add_to_cart_validation', function ( $ok, $product_id ) {
		$a = $ok ? tjs_go_applies( wc_get_product( $product_id ) ) : null;
		if ( $a && isset( $_REQUEST['tjs_go_karat'] ) ) {
			$s = tjs_go_from_request( $a );
			/* 22 Dec 2026 (owner: "For yellow gold, offer 22K only"; every 22K design is Price on request): 22K is a WhatsApp quote, never a cart line. */
			if ( 22 === (int) $s['karat'] ) {
				wc_add_notice( '22K is priced on request, so this design cannot be added to the cart. Please use "Ask for a price on WhatsApp".', 'error' );
				return false;
			}
			if ( $a['d'] > 0 && tjs_go_natural_ask( $s ) ) {
				wc_add_notice( 'Natural diamonds are priced on request, so this design cannot be added to the cart. Please use "Ask for a price on WhatsApp".', 'error' );
				return false;
			}
			if ( 'std' !== $s['color'] || 'std' !== $s['clarity'] ) {
				wc_add_notice( 'The price for a chosen diamond colour or clarity is confirmed on WhatsApp, so this design cannot be added to the cart. Please use "Ask for a price on WhatsApp".', 'error' );
				return false;
			}
		}
		return $ok;
	}, 20, 2 );

	/* ---------- Cart ---------- */
	add_filter( 'woocommerce_add_cart_item_data', function ( $data, $product_id ) {
		$a = tjs_go_applies( wc_get_product( $product_id ) );
		if ( $a && isset( $_REQUEST['tjs_go_karat'] ) ) {
			$data['tjs_go'] = tjs_go_from_request( $a );
		}
		return $data;
	}, 10, 2 );

	function tjs_go_apply_price( $item ) {
		if ( empty( $item['tjs_go'] ) || empty( $item['data'] ) ) {
			return $item;
		}
		$a = tjs_go_applies( wc_get_product( $item['data']->get_id() ) );
		if ( $a && ! $a['chg'] ) {
			/* a bag filled before 30 Dec can hold another shape or size of a piece that is now made as designed */
			$own            = tjs_go_defaults( $a );
			$item['tjs_go'] = array_merge( $item['tjs_go'], array( 'ct' => $own['ct'], 'shape' => $own['shape'], 'min' => 0 ) );
		}
		if ( $a ) {
			$item['data']->set_price( tjs_go_price( $a, $item['tjs_go'] ) );
		}
		return $item;
	}
	add_filter( 'woocommerce_add_cart_item', 'tjs_go_apply_price', 20 );
	add_filter( 'woocommerce_get_cart_item_from_session', function ( $item, $values ) {
		if ( ! empty( $values['tjs_go'] ) ) {
			$item['tjs_go'] = $values['tjs_go'];
		}
		return tjs_go_apply_price( $item );
	}, 20, 2 );
	/* 24 Dec 2026: a bag filled before today can hold natural diamonds at a price; it is now an inquiry, so that line leaves the bag with a note. */
	add_filter( 'woocommerce_pre_remove_cart_item_from_session', function ( $remove, $key, $values ) {
		if ( ! $remove && ! empty( $values['tjs_go'] ) && tjs_go_natural_ask( $values['tjs_go'] ) ) {
			wc_add_notice( 'Natural diamonds are now priced on request, so that piece was taken out of your cart. Please ask us for the price on WhatsApp.', 'notice' );
			return true;
		}
		return $remove;
	}, 10, 3 );
	add_action( 'woocommerce_before_calculate_totals', function ( $cart ) {
		if ( is_admin() && ! wp_doing_ajax() ) {
			return;
		}
		foreach ( $cart->get_cart() as $k => $item ) {
			tjs_go_apply_price( $item );
		}
	}, 20 );

	add_filter( 'woocommerce_get_item_data', function ( $item_data, $item ) {
		if ( ! empty( $item['tjs_go'] ) ) {
			$a = tjs_go_applies( wc_get_product( $item['product_id'] ) );
			if ( $a ) {
				foreach ( tjs_go_summary( $a, $item['tjs_go'] ) as $k => $v ) {
					$item_data[] = array( 'key' => $k, 'value' => $v );
				}
				$no          = tjs_go_code( $item['product_id'], $item['tjs_go'] );
				$item_data[] = array( 'key' => 'Design no.', 'value' => $no, 'display' => esc_html( $no ) . ' · <a class="tjs-go-editlink" href="' . esc_url( tjs_go_edit_url( $item ) ) . '">Edit design</a>' );
			}
		}
		return $item_data;
	}, 10, 2 );

	add_action( 'woocommerce_checkout_create_order_line_item', function ( $line, $key, $values ) {
		if ( ! empty( $values['tjs_go'] ) ) {
			$a = tjs_go_applies( wc_get_product( $values['product_id'] ) );
			if ( $a ) {
				foreach ( tjs_go_summary( $a, $values['tjs_go'] ) as $k => $v ) {
					$line->add_meta_data( $k, $v, true );
				}
				$line->add_meta_data( 'Design no.', tjs_go_code( $values['product_id'], $values['tjs_go'] ), true );
			}
		}
	}, 10, 3 );

	/* The cart page template shows no item details: show the design, its number and "Edit design" under the name. */
	add_filter( 'woocommerce_cart_item_name', function ( $name, $item, $key ) {
		if ( empty( $item['tjs_go'] ) || ! function_exists( 'is_cart' ) || ! is_cart() || false !== strpos( $name, 'tjs-cart-design' ) ) {
			return $name;
		}
		$a = tjs_go_applies( wc_get_product( $item['product_id'] ) );
		if ( ! $a ) {
			return $name;
		}
		$item['key'] = $key;
		return $name . '<div class="tjs-cart-design" style="margin-top:4px;font-size:13px;line-height:1.45;color:#4f5f5b">' . esc_html( implode( ' · ', tjs_go_summary( $a, $item['tjs_go'] ) ) ) . '<br>Design no. ' . esc_html( tjs_go_code( $item['product_id'], $item['tjs_go'] ) ) . ' · <a class="tjs-go-editlink" href="' . esc_url( tjs_go_edit_url( $item ) ) . '" style="color:#0b665a;text-decoration:underline">Edit design</a></div>';
	}, 20, 3 );

	/* "Edit design" from the bag: adding the piece again replaces the line it came from (same piece only). */
	add_action( 'woocommerce_add_to_cart', function ( $key, $product_id, $qty ) {
		$old = isset( $_REQUEST['tjs_edit'] ) ? sanitize_key( wp_unslash( $_REQUEST['tjs_edit'] ) ) : '';
		unset( $_REQUEST['tjs_edit'] );
		if ( '' === $old || ! function_exists( 'WC' ) || ! WC()->cart ) {
			return;
		}
		$item = WC()->cart->get_cart_item( $old );
		if ( ! $item || (int) $item['product_id'] !== (int) $product_id ) {
			return;
		}
		if ( $old === $key ) {
			WC()->cart->set_quantity( $key, max( 1, (int) $qty ), true );
		} else {
			WC()->cart->remove_cart_item( $old );
		}
	}, 20, 3 );

	/* ---------- Styles and script (product pages only) ---------- */
	add_action( 'wp_footer', function () {
		if ( ! function_exists( 'is_product' ) || ! is_product() ) {
			return;
		}
		?>
<style id="tjs-go-css">
.tjs-go{display:grid;gap:18px;margin:4px 0 18px;padding:18px 0 4px;border-top:1px solid rgba(11,102,90,.14);width:100%;flex:1 1 100%;font-family:"DM Sans",Manrope,system-ui,sans-serif;color:#13201e}
.tjs-go fieldset{border:0;margin:0;padding:0;min-width:0}
.tjs-go legend{padding:0;margin:0 0 9px;font-size:14px;color:#13201e}
.tjs-go__head{all:unset;display:inline;font:inherit;color:inherit;cursor:default}
.tjs-go__head:focus-visible{outline:2px solid #b8873c;outline-offset:2px}
.tjs-go__k{font-weight:600}
.tjs-go__v{font-weight:400;color:#4f5f5b}
.tjs-go input[type=radio]{position:absolute;opacity:0;width:1px;height:1px;pointer-events:none}
.tjs-go__swatches{display:flex;gap:12px;flex-wrap:wrap}
.tjs-go__sw{position:relative;display:inline-flex;width:44px;height:44px;border-radius:50%;padding:3px;border:1.5px solid transparent;cursor:pointer;transition:border-color .15s}
.tjs-go__sw span{display:block;width:100%;height:100%;border-radius:50%;box-shadow:inset 0 0 0 1px rgba(0,0,0,.06)}
.tjs-go__sw--yellow span{background:linear-gradient(135deg,#fff4c9 0%,#efd27a 45%,#d6ad4f 100%)}
.tjs-go__sw--white span{background:linear-gradient(135deg,#ffffff 0%,#e4e7e9 50%,#c7ccd0 100%)}
.tjs-go__sw--rose span{background:linear-gradient(135deg,#ffe3d6 0%,#f3b79d 50%,#df9478 100%)}
.tjs-go__sw:has(input:checked),.tjs-go__sw.is-on{border-color:#0b665a}
.tjs-go__sw:has(input:focus-visible){outline:2px solid #b8873c;outline-offset:2px}
.tjs-go__pills{display:flex;gap:8px;flex-wrap:wrap}
.tjs-go__pill{position:relative;cursor:pointer}
.tjs-go__pill span{display:inline-flex;align-items:center;justify-content:center;min-width:64px;min-height:42px;padding:0 14px;border:1px solid #d6dedb;border-radius:8px;background:#f6f8f7;font-size:14px;color:#26332f;transition:border-color .15s,background .15s}
.tjs-go__pills--wide .tjs-go__pill span{min-width:128px}
.tjs-go__pill:hover span,.tjs-go__shape:hover>span{border-color:#9fb6b0}
.tjs-go__pill input:checked+span{border-color:#0b665a;background:#fff;box-shadow:inset 0 0 0 1px #0b665a;color:#0b3f39;font-weight:600}
.tjs-go__pill input:focus-visible+span,.tjs-go__shape input:focus-visible+span{outline:2px solid #b8873c;outline-offset:2px}
.tjs-go__hint{margin:9px 0 0;font-size:13px;line-height:1.45;color:#5d6b67}
.tjs-go__hint:empty{display:none}
.tjs-go__shapes{display:grid;grid-template-columns:repeat(5,minmax(0,1fr));gap:8px;max-width:440px}
.tjs-go__shape{position:relative;cursor:pointer;min-width:0}
.tjs-go__shape>span{display:grid;justify-items:center;gap:5px;padding:9px 2px 7px;border:1px solid #d6dedb;border-radius:8px;background:#f6f8f7;font-size:12px;line-height:1.1;color:#26332f;transition:border-color .15s,background .15s}
.tjs-go__shape svg{width:28px;height:28px;fill:#fff;stroke:#62736e;stroke-width:5;stroke-linejoin:round;overflow:visible}
html body .tjs-go__shape svg path{fill:#fff}
html body .tjs-go__shape svg path.t{fill:none;stroke-width:6;opacity:.4}
.tjs-go__shape em{font-style:normal;max-width:100%;overflow:hidden;text-overflow:ellipsis}
/* 24 Dec 2026 (owner, with a Blue Nile screenshot): shape and size as open tiles on computers */
@media(min-width:1025px){.tjs-go__shapes{max-width:none;gap:10px}.tjs-go__shape>span{gap:10px;padding:16px 4px 12px;border-radius:6px;background:#fff;font-size:13px}.tjs-go__shape svg{width:44px;height:44px;stroke-width:3.4}.tjs-go__row[data-row="ct"] .tjs-go__pill span{min-width:66px;min-height:50px;border-radius:6px;background:#fff;font-size:15px}}
@media(max-width:767px){html body .tjs-go__shape em{font-size:12px;letter-spacing:-.01em}html body .tjs-go__shape>span{padding-left:0;padding-right:0}}
/* 5237 adds its own phone bar again when ours replaces it: only ours shows */
html body.tjs-go-page .tjs-mobile-conversion:not(.tjs-go-bar){display:none!important}
.tjs-go__shape input:checked+span{border-color:#0b665a;background:#fff;box-shadow:inset 0 0 0 1px #0b665a;color:#0b3f39;font-weight:600}
.tjs-go__shape input:checked+span svg{stroke:#0b665a}
html body .tjs-go__shape input:checked+span svg path:not(.t){fill:#e9f3f1}
.tjs-go__cmp{margin-top:12px;padding:14px 12px 10px;border-radius:10px;background:#f6f8f7}
.tjs-go__cmp svg{display:block;width:100%;max-width:400px;height:auto;margin:0 auto;overflow:visible}
.tjs-go__cmp g{cursor:pointer}
.tjs-go__cmp path{fill:#fff;stroke:#9fb6b0;stroke-width:1.3}
.tjs-go__cmp g.on path{fill:#e9f3f1;stroke:#0b665a;stroke-width:2.2}
.tjs-go__cmp text{font:15px "DM Sans",system-ui,sans-serif;fill:#5d6b67}
.tjs-go__cmp text.on{fill:#0b3f39;font-weight:700}
@media (max-width:767px){.tjs-go__cmp text{display:none}.tjs-go__cmp text.on{display:block;font-size:22px}}
.tjs-go__cmpnote{margin:6px 0 0;font-size:12px;line-height:1.4;color:#5d6b67}
.tjs-go__sum{display:grid;gap:10px;padding:12px 14px;border:1px solid rgba(11,102,90,.18);border-radius:10px;background:#fff}
.tjs-go [hidden],.tjs-rs-help[hidden],.tjs-rs-use[hidden]{display:none!important}
.tjs-go__no{display:block;margin-top:3px;font-size:12px;color:#5d6b67;letter-spacing:.02em}
.tjs-go__diff{font-size:13px;line-height:1.45;color:#3d4a46}
.tjs-go__diff ul{margin:3px 0 4px;padding-left:1.1em}
.tjs-go__diff li{margin:0}
.tjs-go__dp{display:block;font-weight:600;color:#0b3f39}
html body .tjs-go__dp .woocommerce-Price-amount,html body .tjs-go__dp .woocommerce-Price-amount *{font-size:13px!important;font-weight:600!important;color:inherit!important;letter-spacing:0!important}
.tjs-go__acts{display:flex;flex-wrap:wrap;gap:6px 18px}
.tjs-go__saved summary{cursor:pointer;font-size:13px;font-weight:600;color:#0b665a}
.tjs-go__saved ul{list-style:none;margin:8px 0 0;padding:0;display:grid;gap:8px}
.tjs-go__saved li{display:grid;grid-template-columns:minmax(0,1fr) auto;gap:2px 12px;margin:0;padding:8px 10px;border-radius:8px;background:#f6f8f7;font-size:12px;line-height:1.4;color:#4f5f5b}
.tjs-go__saved li a{font-size:13px;font-weight:600;color:#0b3f39;text-decoration:underline;text-underline-offset:2px;overflow-wrap:anywhere}
.tjs-go__saved li span{grid-column:1/-1}
.tjs-go__saved li button{all:unset;cursor:pointer;align-self:start;font-size:12px;color:#8a3b2e;text-decoration:underline;text-underline-offset:2px}
.tjs-go__saved li button:focus-visible{outline:2px solid #b8873c;outline-offset:2px}
.tjs-go__edit{margin:0;padding:10px 12px;border:1px solid #ecd9a0;border-radius:8px;background:#fdf6e3;font-size:13px;line-height:1.45;color:#4a3b12}
.tjs-rs-help{flex:0 0 100%;display:grid;gap:6px;max-width:440px;padding:12px 14px;border-radius:10px;background:#f6f8f7;font-size:13px;line-height:1.45;color:#3d4a46}
.tjs-rs-help p{margin:0}
.tjs-rs-help__in{display:flex;flex-wrap:wrap;align-items:center;gap:8px}
html body .tjs-rs-help input{width:120px;min-height:42px;padding:0 12px;border:1px solid #cdd9d4;border-radius:8px;background:#fff;font-size:15px;color:#173B38}
.tjs-rs-use{all:unset;cursor:pointer;display:inline-flex;align-items:center;min-height:40px;padding:0 14px;border:1px solid #0b665a;border-radius:8px;font-size:13px;font-weight:600;color:#0b665a}
.tjs-rs-use:focus-visible{outline:2px solid #b8873c;outline-offset:2px}
.tjs-rs-out:empty{display:none}
.tjs-go__range{margin:9px 0 0;font-size:13px;line-height:1.45;color:#3d4a46}
.tjs-go__range:empty{display:none}
.tjs-go__min{display:flex;align-items:center;gap:8px;margin-top:8px;font-size:13px;color:#26332f;cursor:pointer}
html body .tjs-go input[type=checkbox]{width:18px;height:18px;margin:0;accent-color:#0b665a;flex:none}
.tjs-go__sels{display:flex;flex-wrap:wrap;gap:10px}
.tjs-go__sel{display:grid;gap:4px;font-size:12px;color:#5d6b67}
html body .tjs-go__sel select{min-height:42px;min-width:190px;padding:0 10px;border:1px solid #d6dedb;border-radius:8px;background-color:#fff;font-size:14px;color:#26332f}
.tjs-go__budget{padding:0 14px;border:1px solid rgba(11,102,90,.18);border-radius:10px;background:#fff}
.tjs-go__budget summary{cursor:pointer;padding:12px 0;font-size:14px;font-weight:600;color:#0b665a}
.tjs-go__bbody{display:grid;gap:8px;padding:0 0 14px;font-size:13px;color:#3d4a46}
.tjs-go__bin{display:flex;flex-wrap:wrap;gap:8px}
html body .tjs-go__bin input{width:160px;min-height:42px;padding:0 12px;border:1px solid #cdd9d4;border-radius:8px;background:#fff;font-size:15px;color:#173B38}
html body .tjs-go .tjs-go__bgo,html body .tjs-go .tjs-go__buse{all:unset;cursor:pointer;display:inline-flex;align-items:center;min-height:40px;padding:0 14px;border:1px solid #0b665a!important;border-radius:8px;background:#fff!important;font-size:13px;font-weight:600;color:#0b665a!important;box-shadow:none!important}
.tjs-go .tjs-go__bgo:focus-visible,.tjs-go .tjs-go__buse:focus-visible{outline:2px solid #b8873c;outline-offset:2px}
.tjs-go__bout{display:grid;gap:8px}
.tjs-go__bout:empty{display:none}
.tjs-go__bout p{margin:0}
.tjs-go__bcard{display:grid;grid-template-columns:minmax(0,1fr) auto;gap:2px 12px;align-items:center;padding:10px 12px;border-radius:8px;background:#f6f8f7}
.tjs-go__bcard b{font-size:13px;color:#0b3f39}
.tjs-go__bcard span{grid-column:1;font-size:13px;color:#3d4a46}
html body .tjs-go__bcard b,html body .tjs-go__bcard span{line-height:1.4}
html body .tjs-go .tjs-go__bcard .tjs-go__buse{grid-row:1/span 3;grid-column:2}
html body .tjs-go__bcard .woocommerce-Price-amount,html body .tjs-go__bcard .woocommerce-Price-amount *{font-size:13px!important;font-weight:600!important;color:inherit!important;letter-spacing:0!important}
.tjs-go-ask{display:none!important}
html body.tjs-go-page:not(.tjs-x):not(.tjs-y):not(.tjs-z):not(.tjs-w) form.cart.tjs-go-quote .tjs-go-ask{display:flex!important;align-items:center;justify-content:center;width:100%;min-height:52px;margin-top:10px;border-radius:8px;background:#0b665a!important;color:#fff!important;font-weight:700;letter-spacing:.04em;text-transform:uppercase;text-decoration:none}
html body.tjs-go-page:not(.tjs-x):not(.tjs-y):not(.tjs-z):not(.tjs-w) form.cart.tjs-go-quote .single_add_to_cart_button,html body.tjs-go-page:not(.tjs-x):not(.tjs-y):not(.tjs-z):not(.tjs-w) form.cart.tjs-go-quote .tjs-order-now,html body.tjs-go-page:not(.tjs-x):not(.tjs-y):not(.tjs-z):not(.tjs-w) form.cart.tjs-go-quote .quantity{display:none!important}
/* The theme paints focused buttons gold: keep these text buttons plain. */
html body .tjs-go .tjs-go__copy,html body .tjs-go .tjs-go__copy:hover,html body .tjs-go .tjs-go__copy:focus,html body .tjs-go .tjs-go__copy:active{background:none!important;color:#0b665a!important;box-shadow:none!important;border:0!important}
html body .tjs-go__saved li button,html body .tjs-go__saved li button:hover,html body .tjs-go__saved li button:focus,html body .tjs-go__saved li button:active{background:none!important;color:#8a3b2e!important;box-shadow:none!important;border:0!important}
html body .tjs-rs-use,html body .tjs-rs-use:hover,html body .tjs-rs-use:focus,html body .tjs-rs-use:active{background:#fff!important;color:#0b665a!important;box-shadow:none!important}
.tjs-go__sum p{margin:0;min-width:0;font-size:14px;line-height:1.45;color:#26332f}
.tjs-go__sum p span{display:block;margin-bottom:2px;font-size:11px;letter-spacing:.1em;text-transform:uppercase;color:#5d6b67}
.tjs-go__sum b{font-weight:600}
.tjs-go__copy{all:unset;cursor:pointer;font-size:13px;font-weight:600;color:#0b665a;text-decoration:underline;text-underline-offset:3px}
.tjs-go__copy:focus-visible{outline:2px solid #b8873c;outline-offset:2px}
.tjs-go__link{width:100%;min-height:38px;border:1px solid #d6dedb;border-radius:6px;padding:0 10px;font-size:12px}
.tjs-go__note{margin:-8px 0 0;font-size:13px;color:#5d6b67}
.tjs-go-incl{display:block;margin-top:4px;font-size:14px;font-weight:400;color:#4f5f5b}
html body .tjs-go-incl .woocommerce-Price-amount,html body .tjs-go-incl .woocommerce-Price-amount *{font-size:14px!important;font-weight:600!important;color:inherit!important;letter-spacing:0!important}
form.cart .tjs-order-now{background:linear-gradient(100deg,#F8E29A 0%,#EDBE45 48%,#F7DC84 100%)!important;border:1px solid #E9C25A!important;color:#173B38!important;font-weight:800!important;letter-spacing:.06em;text-transform:uppercase}
form.cart .tjs-order-now:hover{filter:brightness(.97)}
/* Dark text on the gold Order now button: an Elementor add-to-cart rule was turning it cream (hard to read). */
html body.single-product.tjs-go-page:not(.tjs-x):not(.tjs-y):not(.tjs-z) form.cart button.button.alt.tjs-order-now,html body.single-product.tjs-go-page:not(.tjs-x):not(.tjs-y):not(.tjs-z) form.cart button.button.alt.tjs-order-now:hover,html body.single-product.tjs-go-page:not(.tjs-x):not(.tjs-y):not(.tjs-z) form.cart button.button.alt.tjs-order-now:focus{color:#173B38!important;-webkit-text-fill-color:#173B38!important;text-shadow:none!important}
/* One main button: Order now. WhatsApp stays available as a quieter outline button; the old Buy now links skipped the picker. */
html body.single-product.tjs-go-page:not(.tjs-x):not(.tjs-y):not(.tjs-z) #tjsProductTrust a[href*="wa.me"]{background:transparent!important;color:#173B38!important;border:1px solid rgba(23,59,56,.4)!important;box-shadow:none!important}
html body.tjs-go-page .tjs-buy-now,html body.tjs-go-page .tjs-buy-now--inline{display:none!important}
html body.tjs-go-page .tjs-go-bar strong{display:flex;align-items:baseline;gap:4px;flex-wrap:wrap}
html body.tjs-go-page .tjs-go-bar strong .woocommerce-price-suffix{font-size:11px;font-weight:500}
/* 24 Dec 2026: on computers the less-used choices start folded, each showing its current value. */
@media (min-width:768px){
.tjs-go .fx{border-top:1px solid rgba(11,102,90,.14);margin-bottom:-14px}
.tjs-go .fx legend{float:left;width:100%;margin:0}
.tjs-go .fx .tjs-go__head{display:flex;align-items:center;gap:8px;width:100%;min-height:50px;box-sizing:border-box;cursor:pointer}
.tjs-go .fx .tjs-go__v{margin-left:auto;text-align:right}
.tjs-go .fx .tjs-go__head::after{content:"";flex:none;width:8px;height:8px;margin:-4px 4px 0 4px;border-right:2px solid #0b665a;border-bottom:2px solid #0b665a;transform:rotate(45deg);transition:transform .2s}
.tjs-go .fx.is-open .tjs-go__head::after{transform:rotate(-135deg);margin-top:4px}
.tjs-go .fx:not(.is-open) .tjs-go__body{display:none}
.tjs-go .fx .tjs-go__body{clear:both;padding:2px 0 20px}
.tjs-go .fx+*:not(.fx){margin-top:14px}
}
@media (max-width:767px){
form.cart .tjs-order-now{width:100%;margin-top:10px!important;margin-left:0!important}
.tjs-go.is-fold{gap:0}
.tjs-go.is-fold .tjs-go__row{border-bottom:1px solid rgba(11,102,90,.12)}
.tjs-go.is-fold legend{float:left;width:100%;margin:0}
.tjs-go.is-fold .tjs-go__head{display:flex;align-items:center;gap:8px;width:100%;min-height:54px;box-sizing:border-box;cursor:pointer}
.tjs-go.is-fold .tjs-go__v{margin-left:auto;text-align:right}
.tjs-go.is-fold .tjs-go__head::after{content:"";flex:none;width:8px;height:8px;margin:-4px 4px 0 4px;border-right:2px solid #0b665a;border-bottom:2px solid #0b665a;transform:rotate(45deg);transition:transform .2s}
.tjs-go.is-fold .is-open .tjs-go__head::after{transform:rotate(-135deg);margin-top:4px}
.tjs-go.is-fold .tjs-go__row:not(.is-open) .tjs-go__body{display:none}
.tjs-go.is-fold .tjs-go__body{clear:both;padding:2px 0 18px}
.tjs-go.is-fold .tjs-go__sum{margin-top:16px}
.tjs-go.is-fold .tjs-go__note{margin:10px 0 0}
}
</style>
<script id="tjs-go-js">
(function(){
var box=document.getElementById('tjsGo');if(!box)return;
var D;try{D=JSON.parse(box.getAttribute('data-tjs-go'));}catch(e){return;}
var form=box.closest('form');if(!form)return;
var NAMES=['tjs_go_metal','tjs_go_karat','tjs_go_chain','tjs_go_origin','tjs_go_ct','tjs_go_shape','tjs_go_setting','tjs_go_min','tjs_go_color','tjs_go_clarity','tjs_ring_size'];
var METAL={yellow:'Yellow',white:'White',rose:'Rose'};
var phone=window.matchMedia('(max-width:767px)');
function q(s,r){return (r||document).querySelector(s);}
function qa(s,r){return Array.prototype.slice.call((r||document).querySelectorAll(s));}
function f(k,o,ct){var r=D.r,n=o==='natural'&&r.nat>0,dr=n?r.nat:o==='lab'?r.labdia:r.dia;return (D.g*r.gold18*k/18+ct*dr+D.c*r.col+D.g*r.lab)*r.fx*(n?r.mkn:r.mk);}
function inp(nm){return form.querySelector('[name="'+nm+'"]:checked')||form.querySelector('select[name="'+nm+'"]');}
function val(nm,def){var el=inp(nm);return el&&el.value!==''?el.value:def;}
function lab(nm){var el=inp(nm);if(!el)return '';if(el.tagName==='SELECT')return el.value?el.options[el.selectedIndex].text:'';return el.getAttribute('data-label')||el.value;}
/* 9 Dec: prices round UP to the next 10 AED as shown (before VAT when the shop shows prices without VAT), the same as snippet 'TJS Prices round up to 10'. */
function RU(x,pit){x=+x;if(!(x>0))return x;var e=pit?x/D.vat:x;e=Math.ceil(Math.round(e*100)/1000-1e-9)*10;return pit?Math.round(e*D.vat*100)/100:e;}
/* In another currency (USD from the currency switcher, rate D.fxr) the converted price also rounds UP to the next 10, exactly as the cart does (snippet 5664's second pass). */
function FXR(){return D.fxr&&Math.abs(D.fxr-1)>1e-6?+D.fxr:0;}
function FX(base,ratio){var pit=D.pit&&D.vat>1,e0=pit?Math.round(RU(D.price,pit)/D.vat*100)/100:RU(D.price,pit),r=FXR();if(!(r&&e0>0))return base*ratio;var v=Math.ceil(Math.round(e0*ratio*r*100)/1000-1e-9)*10;return D.incl?Math.round(v*D.vat*100)/100:v;}
function fct(x){return (+x).toFixed(2).replace(/\.?0+$/,'');}
function fmt(x){var p=x.toFixed(D.dec).split('.');p[0]=p[0].replace(/\B(?=(\d{3})+(?!\d))/g,D.ts);return /^0*$/.test(p[1]||'')?p[0]:p.join(D.ds);}
function numNode(el){var w=document.createTreeWalker(el,NodeFilter.SHOW_TEXT,null),n;while((n=w.nextNode())){if(/\d/.test(n.nodeValue))return n;}return null;}
function parse(s){return parseFloat(s.replace(new RegExp('\\'+D.ts,'g'),'').replace(D.ds,'.').replace(/[^\d.]/g,''));}
/* Scale a price shown on the page (in whatever currency it was rendered) by the change in the formula. */
function setAmt(el,ratio){var n=numNode(el);if(!n)return null;if(!el.getAttribute('data-tjs-base')){var b=parse(n.nodeValue);if(!(b>0))return null;el.setAttribute('data-tjs-base',b);}var v=FX(+el.getAttribute('data-tjs-base'),ratio);n.nodeValue=n.nodeValue.replace(/[\d.,\u00a0\s]*\d/,fmt(v));return v;}
function topP(){return q('.elementor-widget-rtsb-product-price p.price')||q('.summary p.price')||q('.product p.price');}
/* Prefill from a shared design link. */
(function(){if(!window.URLSearchParams)return;var s=new URLSearchParams(location.search);NAMES.forEach(function(k){var v=s.get(k);if(v===null)return;qa('[name="'+k+'"]',form).forEach(function(el){if(el.tagName==='SELECT'){if(qa('option',el).some(function(o){return o.value===v;}))el.value=v;}else if(el.value===v)el.checked=true;});});})();
var h1=q('h1.product_title'),t0=h1?h1.textContent:'';
function title(k,metal,ct,shape){if(!h1)return;var t=t0;
 if(/\b(Yellow|White|Rose)\s+Gold\b/i.test(t))t=t.replace(/\b(Yellow|White|Rose)(\s+Gold)\b/i,METAL[metal]+'$2');
 t=t.replace(/\b(9|10|14|18|21|22|24)K\b/,k+'K');
 if(D.d>0){t=t.replace(new RegExp('\\b'+D.def.shape+'((?:-Cut)?\\s+Diamond)','i'),shape+'$1');t=t.replace(/(\d+(?:\.\d+)?)\s?ct\b/i,function(m,n){return Math.abs(parseFloat(n)-D.def.ct)<0.005?fct(ct)+' ct':m;});}
 if(h1.textContent!==t)h1.textContent=t;}
function link(){var p=NAMES.map(function(n){var v=val(n,'');return v!==''&&v!=='std'?n+'='+encodeURIComponent(v):'';}).filter(Boolean);return D.url+(D.url.indexOf('?')<0?'?':'&')+p.join('&');}
function lines(){var o=val('tjs_go_origin','natural'),L=['Metal: '+lab('tjs_go_karat')+' '+lab('tjs_go_metal')];
 if(D.pend)L.push(chn()?'Chain: '+chn()+' inch, approx. '+(chn()==='16'?'1':'1.5')+' g':'Chain: pendant only, no chain');
 if(D.d>0&&!D.chg){L.push('Diamonds: '+(o==='lab'?'lab-grown':'natural')+', as designed');if(gq())L.push('Diamond preference: '+gradeText()+' (please confirm the price)');}
 else if(D.d>0){L.push('Diamonds: '+fct(val('tjs_go_ct',D.def.ct))+' ct total, '+(o==='lab'?'lab-grown':'natural')+', '+(val('tjs_go_shape',D.def.shape)==='Mixed'?'cuts as designed':val('tjs_go_shape',D.def.shape)+' shape'));var rt=rangeText();if(rt)L.push('Diamond weight: '+rt);if(gq())L.push('Diamond preference: '+gradeText()+' (please confirm the price)');}
 var rs=lab('tjs_ring_size');if(rs&&!/^Not sure/i.test(rs))L.push('Ring size: '+rs);else if(rs)L.push('Ring size: not sure yet, please help me choose');return L;}
function wa(price){var msg='Hello, I would like to order this piece as I designed it on your website:\n'+D.name+(D.sku?' (SKU '+D.sku+')':'')+'\nDesign no. '+code()+'\n'+lines().join('\n')+(price?'\nPrice shown: '+price:'')+'\nDesign link: '+link()+'\nPlease confirm availability, the final price and the delivery time. I would also like a live video.';
 qa('a[href*="wa.me/"]').forEach(function(a){a.href=a.href.split('?')[0]+'?text='+encodeURIComponent(msg);});
 var src=q('a[href*="wa.me/"]:not(.tjs-go-ask)'),ask=form.querySelector('.tjs-go-ask');if(ask&&src)ask.href=src.href.split('?')[0]+'?text='+encodeURIComponent(msg);}
function cmp(){var c=q('[data-tjs-go-cmp]',box);if(!c)return;var opts=qa('input[name="tjs_go_ct"]',form),d=D.paths[val('tjs_go_shape',D.def.shape)]||D.paths.Round,max=0,S=58,G=14,x=0,P=[];
 opts.forEach(function(o){max=Math.max(max,+o.value);});
 opts.forEach(function(o){var s=S*Math.cbrt(+o.value/max),on=o.checked?' class="on"':'';P.push('<g'+on+' data-ct="'+o.value+'" transform="translate('+(x+(S-s)/2).toFixed(2)+' '+((S-s)/2).toFixed(2)+') scale('+(s/100).toFixed(4)+')"><path d="'+d+'" vector-effect="non-scaling-stroke"/></g><text'+on+' x="'+(x+S/2)+'" y="'+(S+18)+'" text-anchor="middle">'+fct(o.value)+' ct</text>');x+=S+G;});
 c.innerHTML='<svg viewBox="0 0 '+(x-G)+' '+(S+22)+'" role="img" aria-label="Size of each diamond weight, drawn to scale">'+P.join('')+'</svg>';}
function bar(){var a=q('.tjs-mobile-conversion');if(!a){a=document.createElement('aside');document.body.appendChild(a);}
 if(!a.hasAttribute('data-tjs-go')){a.setAttribute('data-tjs-go','1');a.className='tjs-mobile-conversion tjs-mobile-conversion--instant tjs-go-bar';a.setAttribute('aria-label','Your price');a.innerHTML='<div class="tjs-mobile-conversion__copy"><small>YOUR PRICE</small><strong data-tjs-go-bar></strong></div><a href="#tjsGo" role="button">ORDER NOW</a>';
  a.querySelector('a').addEventListener('click',function(e){e.preventDefault();order();});}
 return a;}
function order(){if(quote()){var w=form.querySelector('.tjs-go-ask');if(w&&w.href)window.open(w.href,'_blank','noopener');return;}var rs=form.querySelector('select[name="tjs_ring_size"]');if(rs&&!rs.value){rs.scrollIntoView({behavior:'smooth',block:'center'});setTimeout(function(){rs.focus();if(rs.reportValidity)rs.reportValidity();},450);return;}
 var b=form.querySelector('.tjs-order-now');if(!b)return;if(form.requestSubmit)form.requestSubmit(b);else b.click();}
/* Design number: same choices, same number (the cart works it out the same way). */
function canon(){var dd=D.d>0;return [val('tjs_go_metal',D.def.metal),val('tjs_go_karat',18),dd?val('tjs_go_origin','natural'):'natural',dd?fct(val('tjs_go_ct',D.def.ct)):'0',dd?val('tjs_go_shape',D.def.shape):D.def.shape,dd&&D.ring?val('tjs_go_setting','Standard'):'Standard'].join('|')+(dd&&minOn()&&!isOwn(val('tjs_go_ct',D.def.ct))?'|min':'')+(dd&&val('tjs_go_color','std')!=='std'?'|c:'+val('tjs_go_color','std'):'')+(dd&&val('tjs_go_clarity','std')!=='std'?'|q:'+val('tjs_go_clarity','std'):'')+(chn()?'|chain'+chn():'');}
function code(){var s=canon(),h=0;for(var i=0;i<s.length;i++)h=(h*31+s.charCodeAt(i))>>>0;return 'TJS-'+D.pid+'-'+h.toString(36).toUpperCase();}
/* Changes from the original design, and Restore original. */
var ROWS=[['tjs_go_metal','Metal colour',D.def.metal],['tjs_go_karat','Gold karat',D.def.karat],['tjs_go_chain','Chain',D.def.chain||'no'],['tjs_go_origin','Diamond origin',D.def.origin],['tjs_go_ct','Diamond weight',D.def.ct],['tjs_go_shape','Diamond shape',D.def.shape],['tjs_go_setting','Setting',D.def.setting],['tjs_go_color','Diamond colour','std'],['tjs_go_clarity','Diamond clarity','std']];
function find(nm,v){return qa('input[name="'+nm+'"]',form).filter(function(i){return nm==='tjs_go_ct'?Math.abs(+i.value-+v)<0.001:i.value===String(v);})[0];}
function dl(nm,v){var sb=form.querySelector('select[name="'+nm+'"]');if(sb){var so=qa('option',sb).filter(function(x){return x.value===String(v);})[0];return so?so.text:String(v);}var el=find(nm,v);return el?el.getAttribute('data-label')||el.value:String(v);}
function restore(){ROWS.forEach(function(r){var sb=form.querySelector('select[name="'+r[0]+'"]');if(sb){sb.value=String(r[2]);return;}var el=find(r[0],r[2]);if(el)el.checked=true;});var mi=form.querySelector('input[name="tjs_go_min"]');if(mi)mi.checked=false;upd();}
function diff(am,shown){var df=q('[data-tjs-go-diff]',box),rt=q('[data-tjs-go-reset]',box),L=[];if(!df)return;
 ROWS.forEach(function(r){if(!form.querySelector('[name="'+r[0]+'"]'))return;var cur=val(r[0],String(r[2])),same=r[0]==='tjs_go_ct'?Math.abs(+cur-+r[2])<0.001:cur===String(r[2]);if(!same)L.push(r[1]+': '+dl(r[0],r[2])+' → '+lab(r[0]));});if(minOn())L.push('Diamond weight guaranteed: at least '+(+val('tjs_go_ct',D.def.ct)).toFixed(2)+' ct');
 df.textContent='';if(rt)rt.hidden=!L.length;
 if(!L.length){df.textContent='This is the original design.';return;}
 var t=document.createElement('span');t.textContent='Changed from the original:';df.appendChild(t);var ul=document.createElement('ul');L.forEach(function(x){var li=document.createElement('li');li.textContent=x;ul.appendChild(li);});df.appendChild(ul);
 if(am&&shown!==null){var base=+am.getAttribute('data-tjs-base'),dv=(Math.round(shown*100)-Math.round(base*100))/100,pp=document.createElement('span');pp.className='tjs-go__dp';
  if(Math.abs(dv)<0.005)pp.textContent='Same price as the original.';else{var c=am.cloneNode(true);c.removeAttribute('data-tjs-base');var n=numNode(c);if(n)n.nodeValue=n.nodeValue.replace(/[\d., \s]*\d/,fmt(Math.abs(dv)));pp.appendChild(document.createTextNode('Price: '));pp.appendChild(c);pp.appendChild(document.createTextNode((dv>0?' more':' less')+' than the original'+(D.vat>1?(D.incl?', incl. VAT.':', before VAT.'):'.')));}
  df.appendChild(pp);}}
/* Saved designs: kept in this browser only. */
var SK='tjs_saved_designs',lastPrice='';
function getSaved(){try{var a=JSON.parse(localStorage.getItem(SK)||'[]');return Array.isArray(a)?a.filter(function(x){return x&&typeof x.url==='string'&&x.url.indexOf(location.origin+'/')===0;}):[];}catch(e){return [];}}
function putSaved(a){try{localStorage.setItem(SK,JSON.stringify(a.slice(0,12)));return true;}catch(e){return false;}}
function renderSaved(){var d=q('[data-tjs-go-saved]',box);if(!d)return;var a=getSaved(),ul=q('ul',d);d.hidden=!a.length;q('summary span',d).textContent=a.length;ul.textContent='';
 a.forEach(function(x){var li=document.createElement('li'),l=document.createElement('a'),b=document.createElement('button'),s=document.createElement('span');l.href=x.url;l.textContent=x.name||'Saved design';b.type='button';b.setAttribute('data-tjs-go-rm',x.code||'');b.setAttribute('aria-label','Remove saved design '+(x.code||''));b.textContent='Remove';s.textContent=(x.sum||'')+(x.code?' · '+x.code:'');
  li.appendChild(l);li.appendChild(b);li.appendChild(s);if(x.price){var p=document.createElement('span');p.textContent='Price when saved: '+x.price;li.appendChild(p);}ul.appendChild(li);});}
function save(btn){var sb=q('[data-tjs-go-sum]',box),it={code:code(),name:h1?h1.textContent.trim():D.name,url:link(),sum:sb?sb.textContent:'',price:lastPrice,at:Date.now()},a=getSaved().filter(function(x){return x.code!==it.code;});a.unshift(it);
 if(putSaved(a)){btn.textContent='Saved on this device';renderSaved();var d=q('[data-tjs-go-saved]',box);if(d)d.open=true;}else btn.textContent='Saving is not available in this browser. Copy the link instead.';
 setTimeout(function(){btn.textContent='Save this design';},3000);}
function removeSaved(c){putSaved(getSaved().filter(function(x){return (x.code||'')!==c;}));renderSaved();}
/* Opened from "Edit design" in the bag: adding again replaces that bag line. */
function editNote(){if(!window.URLSearchParams)return;var k=new URLSearchParams(location.search).get('tjs_edit');if(!k||!/^[a-f0-9]{32}$/.test(k)||form.querySelector('input[name="tjs_edit"]'))return;
 var hi=document.createElement('input');hi.type='hidden';hi.name='tjs_edit';hi.value=k;form.appendChild(hi);
 var n=document.createElement('p');n.className='tjs-go__edit';n.textContent='You are changing a piece that is already in your bag. Add to cart or Order now will replace it.';box.insertBefore(n,box.firstChild);}
/* Ring size from the inside diameter of a ring that fits (US size = (mm - 11.63) / 0.8128, to the nearest half size). */
function sizeHelp(){var w=document.getElementById('tjsRingSize'),sel=document.getElementById('tjs_ring_size');if(!w||!sel||q('.tjs-rs-help',w))return;
 var t=document.createElement('button');t.type='button';t.className='tjs-ring-size__guide tjs-rs-toggle';t.setAttribute('aria-expanded','false');t.textContent='Measure a ring you own';
 var g=q('.tjs-ring-size__guide',w);if(g&&g.nextSibling)w.insertBefore(t,g.nextSibling);else w.appendChild(t);
 var p=document.createElement('div');p.className='tjs-rs-help';p.hidden=true;p.innerHTML='<p>Measure straight across the inside of a ring that fits the same finger, from edge to edge.</p><label for="tjsRsMm">Inside diameter (mm)</label><div class="tjs-rs-help__in"><input id="tjsRsMm" type="text" inputmode="decimal" autocomplete="off" placeholder="e.g. 17.3"><button type="button" class="tjs-rs-use" hidden></button></div><p class="tjs-rs-out" aria-live="polite"></p>';w.appendChild(p);
 var mm=q('#tjsRsMm',p),use=q('.tjs-rs-use',p),out=q('.tjs-rs-out',p),pick=null;
 t.addEventListener('click',function(){p.hidden=!p.hidden;t.setAttribute('aria-expanded',p.hidden?'false':'true');if(!p.hidden)mm.focus();});
 mm.addEventListener('keydown',function(e){if(e.key==='Enter'){e.preventDefault();if(pick)use.click();}});
 mm.addEventListener('input',function(){var d=parseFloat(mm.value.replace(',','.'));pick=null;use.hidden=true;
  if(!(d>0)){out.textContent='';return;}
  if(d<10||d>26){out.textContent='Please enter the width in millimetres. Most rings measure 14 to 22 mm inside.';return;}
  var s=Math.round((d-11.63)/0.8128*2)/2;
  if(s<4||s>11){out.textContent='That is about US '+s+', outside the sizes listed (US 4 to 11). Choose “Not sure – help me choose” and we will help you.';return;}
  pick=qa('option',sel).filter(function(o){return o.value.indexOf('US '+s+' (')===0;})[0]||null;if(!pick){out.textContent='';return;}
  out.textContent='That is about '+pick.text+'. Between two sizes? Choose the larger one.';use.textContent='Use '+pick.text;use.hidden=false;});
 use.addEventListener('click',function(){if(!pick)return;sel.value=pick.value;sel.dispatchEvent(new Event('change',{bubbles:true}));use.textContent=pick.text+' selected';});}
/* Carat ranges: a chosen weight other than the piece's own is sourced within the accepted range. */
function isOwn(ct){return Math.abs(+ct-D.def.ct)<0.001;}
function rng(ct){return D.ranges&&D.ranges[fct(ct)]||null;}
function minOn(){var m=form.querySelector('input[name="tjs_go_min"]');return !!(m&&m.checked);}
function rangeText(){var ct=+val('tjs_go_ct',D.def.ct);if(D.d<=0||isOwn(ct))return '';var r=rng(ct);if(!r)return '';return minOn()?'at least '+ct.toFixed(2)+' ct, up to '+(+r[1]).toFixed(2)+' ct':(+r[0]).toFixed(2)+'–'+(+r[1]).toFixed(2)+' ct';}
function rangeUI(){var p=q('[data-tjs-go-range]',box),mb=q('.tjs-go__minct',box),m=form.querySelector('input[name="tjs_go_min"]');if(!p)return;var ct=+val('tjs_go_ct',D.def.ct),own=isOwn(ct),r=rng(ct);
 if(own||!r){if(m)m.checked=false;if(mb)mb.hidden=true;p.textContent=own?fct(ct)+' ct is this piece’s own diamond weight.':'';return;}
 if(mb){mb.hidden=false;q('[data-tjs-go-minlabel]',box).textContent='Guarantee at least '+ct.toFixed(2)+' ct (same price)';}
 p.textContent='Actual weight: '+rangeText()+(D.solo?'':' in total')+'.';}
/* Colour and clarity preferences: priced on WhatsApp. */
/* 24 Dec 2026: natural diamonds are an inquiry (same rule as tjs_go_natural_ask). */
function nat1(o,ct){return D.d>0&&o==='natural'&&+ct>0&&!(D.r.nat>0&&+ct<=D.r.natmax+1e-9);}
function natQ(){return nat1(val('tjs_go_origin',D.def.origin),val('tjs_go_ct',D.def.ct));}
function gq(){return g0()||natQ();}
function g0(){return D.d>0&&(val('tjs_go_color','std')!=='std'||val('tjs_go_clarity','std')!=='std');}
/* 22 Dec 2026: 22K (yellow gold only) is priced on request, like a chosen diamond grade. */
function chn(){var c=val('tjs_go_chain','no');return c==='no'?'':c;}
function chp(){return chn()?+D.chp||0:0;}
function quote(){return +val('tjs_go_karat',18)===22||gq();}
function y22(){var m=val('tjs_go_metal',D.def.metal),p=form.querySelector('input[name="tjs_go_karat"][value="22"]');if(!p)return;var lb=p.closest('label'),on=m==='yellow';if(!on&&p.checked){var p18=form.querySelector('input[name="tjs_go_karat"][value="18"]');if(p18)p18.checked=true;}p.disabled=!on;if(lb)lb.hidden=!on;}
function gradeText(){var L=[];if(natQ())L.push('natural diamonds');if(g0())L.push(g0t());return L.join(', ');}
function g0t(){var L=[];if(val('tjs_go_color','std')!=='std')L.push(lab('tjs_go_color').replace(/\s*\(.*\)$/,'')+' colour');if(val('tjs_go_clarity','std')!=='std')L.push(lab('tjs_go_clarity').replace(/\s*\(.*\)$/,'')+' clarity');return L.join(', ');}
function askBtn(){var o=form.querySelector('.tjs-order-now');if(!o||form.querySelector('.tjs-go-ask'))return;var a=document.createElement('a');a.className='tjs-go-ask';a.target='_blank';a.rel='noopener';a.textContent='Ask for a price on WhatsApp';o.insertAdjacentElement('afterend',a);}
/* Budget: every karat, origin and weight of this piece, priced like the page; up to three suggestions. */
function money(v){var am=topP()&&topP().querySelector('.woocommerce-Price-amount'),s=document.createElement('span');if(!am){s.textContent=fmt(v);return s;}var c=am.cloneNode(true);c.removeAttribute('data-tjs-base');var n=numNode(c);if(n)n.nodeValue=n.nodeValue.replace(/[\d., \s]*\d/,fmt(v));s.appendChild(c);return s;}
function combos(){var r2=function(x){return Math.round(+(x*100).toPrecision(15))/100;},pit=D.pit&&D.vat>1,ex0=pit?r2(RU(D.price,pit)/D.vat):RU(D.price,pit),am=topP()&&topP().querySelector('.woocommerce-Price-amount'),base=am?+am.getAttribute('data-tjs-base'):0,F=base>0?base/(D.incl?r2(ex0*D.vat):ex0):1,nat=q('[data-tjs-go-bnat]',box);
 var K=qa('input[name="tjs_go_karat"]',form).map(function(i){return +i.value;}).filter(function(x){return x!==22;}),O=D.d>0&&!D.lab?(nat&&nat.checked?['natural']:['natural','lab']):[D.def.origin],C=D.d>0&&D.chg?qa('input[name="tjs_go_ct"]',form).map(function(i){return +i.value;}):[D.def.ct],L=[];
 K.forEach(function(k){O.forEach(function(o){C.forEach(function(ct){if(nat1(o,ct))return;var vi=RU(r2(D.price+chp()+f(k,o,ct)-f(D.def.karat,D.def.origin,D.def.ct)+1e-9),pit),inc=pit?vi:r2(vi*D.vat),ex=pit?r2(vi/D.vat):vi,exs=FXR()?Math.ceil(Math.round(ex*FXR()*100)/1000-1e-9)*10:ex*F;L.push({k:k,o:o,ct:ct,p:exs*inc/ex});});});});return L;}
function bdesc(x){return x.k+'K '+lab('tjs_go_metal')+(D.d>0?' · '+(D.chg?fct(x.ct)+' ct ':'')+(x.o==='lab'?'lab-grown':'natural'):'');}
function card(out,t,x){var d=document.createElement('div'),b=document.createElement('b'),u=document.createElement('button'),s=document.createElement('span'),p=document.createElement('span');d.className='tjs-go__bcard';b.textContent=t;u.type='button';u.className='tjs-go__buse';u.textContent='Use this design';s.textContent=bdesc(x);p.appendChild(money(x.p));if(D.vat>1)p.appendChild(document.createTextNode(' incl. VAT'));
 u.addEventListener('click',function(){[['tjs_go_karat',x.k],['tjs_go_origin',x.o],['tjs_go_ct',x.ct]].forEach(function(r){var el=find(r[0],r[1]);if(el)el.checked=true;});upd();u.textContent='Selected';});
 d.appendChild(b);d.appendChild(u);d.appendChild(s);d.appendChild(p);out.appendChild(d);}
function bud(){var out=q('[data-tjs-go-bout]',box),bi=q('#tjsGoBudget',box);if(!out||!bi)return;out.textContent='';var b=parseFloat(String(bi.value).replace(/[^\d.]/g,''));if(!(b>0))return;
 var all=combos(),fit=all.filter(function(x){return x.p<=b+0.005;}),chg=function(x){return (x.k!==+D.def.karat?1:0)+(x.o!==D.def.origin?1:0)+(isOwn(x.ct)?0:1);},nf=function(x){return x.o==='natural'?0:1;},picks=[],seen={};
 if(!fit.length){var lo=all.slice().sort(function(a,c){return a.p-c.p;})[0],m=document.createElement('p');m.textContent='No version of this piece fits that budget. The lowest price is:';out.appendChild(m);card(out,'Lowest price',lo);return;}
 picks.push(['Closest to the original',fit.slice().sort(function(a,c){return chg(a)-chg(c)||Math.abs(a.ct-D.def.ct)-Math.abs(c.ct-D.def.ct)||c.p-a.p;})[0]]);
 if(D.d>0&&D.chg)picks.push(['Largest diamond',fit.slice().sort(function(a,c){return c.ct-a.ct||nf(a)-nf(c)||c.k-a.k;})[0]]);
 picks.push(['Highest gold karat',fit.slice().sort(function(a,c){return c.k-a.k||Math.abs(a.ct-D.def.ct)-Math.abs(c.ct-D.def.ct)||nf(a)-nf(c);})[0]]);
 picks.forEach(function(pk){var key=pk[1].k+'|'+pk[1].o+'|'+pk[1].ct;if(seen[key]){seen[key].push(pk[0]);return;}seen[key]=[pk[0]];pk.push(seen[key]);});
 picks.forEach(function(pk){if(pk[2])card(out,pk[2].join(' · '),pk[1]);});}
function budInit(){var bi=q('#tjsGoBudget',box),bn=q('[data-tjs-go-bnat]',box);if(bi)bi.addEventListener('keydown',function(e){if(e.key==='Enter'){e.preventDefault();bud();}});if(bn)bn.addEventListener('change',function(){if(q('[data-tjs-go-bout]',box).childNodes.length)bud();});}
/* The "Metal" trust tile under the buttons (snippet 5537, from the description) follows the chosen karat and colour. */
function trust(){qa('.tjs-ai-grid > div').forEach(function(c){var s=c.querySelector('span'),b=c.querySelector('b');if(!s||!b||s.textContent!=='Metal')return;b.textContent=val('tjs_go_karat',18)+'K '+lab('tjs_go_metal').toLowerCase();});
 qa('.tjs-specs__row').forEach(function(r){var t=r.querySelector('dt'),v=r.querySelector('dd');if(t&&v&&t.textContent.trim()==='Metal')v.textContent=val('tjs_go_karat',18)+'K '+lab('tjs_go_metal');});}
function upd(){
 y22();
 var k=+val('tjs_go_karat',18),o=val('tjs_go_origin','natural'),ct=+val('tjs_go_ct',D.def.ct),m=val('tjs_go_metal',D.def.metal),sh=val('tjs_go_shape',D.def.shape);
 /* Same rounding as the cart: the price with the choices is rounded up to the next 10 AED as shown (without VAT), then VAT is added back (prices are stored with VAT). */
 var r2=function(x){return Math.round(+(x*100).toPrecision(15))/100;},pit=D.pit&&D.vat>1,vi=RU(r2(D.price+chp()+f(k,o,ct)-f(D.def.karat,D.def.origin,D.def.ct)+1e-9),pit);
 var ex=pit?r2(vi/D.vat):vi,ex0=pit?r2(RU(D.price,pit)/D.vat):RU(D.price,pit),inc=pit?vi:r2(vi*D.vat),ratio=ex/ex0;
 var tp=topP(),shown=null,priceText='',am=null;
 if(tp){am=tp.querySelector('.woocommerce-Price-amount');if(am)shown=setAmt(am,ratio);priceText=tp.textContent.replace(/\s+/g,' ').replace(/(\d)([A-Z$])/,'$1 $2').trim();
  if(shown&&D.vat>1&&!D.incl){var s=tp.parentNode.querySelector('.tjs-go-incl');if(!s){s=document.createElement('span');s.className='tjs-go-incl';tp.insertAdjacentElement('afterend',s);}
   var c=am.cloneNode(true);c.removeAttribute('data-tjs-base');var n=numNode(c);if(n)n.nodeValue=n.nodeValue.replace(/[\d.,\u00a0\s]*\d/,fmt(shown*inc/ex));s.innerHTML='';s.appendChild(c);s.appendChild(document.createTextNode(' incl. '+Math.round((D.vat-1)*100)+'% VAT'));
   priceText+=' ('+s.textContent.replace(/\s+/g,' ').replace(/(\d)([A-Z$])/,'$1 $2').trim()+')';}}
 /* 22 Dec 2026: 22K shows "Price on request" in place of a price. 24 Dec: so do natural diamonds. */
 var por=k===22||natQ();
 if(tp){var pe=tp.parentNode.querySelector('.tjs-go-por');if(por){if(!pe){pe=document.createElement('p');pe.className='price tjs-go-por';pe.textContent='Price on request';tp.insertAdjacentElement('afterend',pe);}tp.style.setProperty('display','none','important');pe.style.removeProperty('display');priceText='';}else{tp.style.removeProperty('display');if(pe)pe.style.setProperty('display','none','important');}}
 /* 9 Dec: on sale (snippet 5668): the sale price beside the crossed-out one follows the choices too, rounded the same way as the cart. */
 if(D.off>0&&tp){var ia=tp.querySelector('ins .woocommerce-Price-amount'),nn=ia&&numNode(ia);if(nn){var vr=r2(D.price+chp()+f(k,o,ct)-f(D.def.karat,D.def.origin,D.def.ct)+1e-9),vs=RU(r2(vr*(1-D.off/100)),pit),es=pit?r2(vs/D.vat):vs,fr=FXR();if(fr)es=Math.ceil(Math.round(es*fr*100)/1000-1e-9)*10;nn.nodeValue=nn.nodeValue.replace(/[\d.,\u00a0\s]*\d/,fmt(D.incl?es*inc/ex:es));var si=tp.parentNode.querySelector('.tjs-go-incl'),sa=si&&si.querySelector('.woocommerce-Price-amount'),ni=sa&&numNode(sa);if(ni)ni.nodeValue=ni.nodeValue.replace(/[\d.,\u00a0\s]*\d/,fmt(es*inc/ex));}}
 rangeUI();title(k,m,ct,sh);var qt=quote();form.classList.toggle('tjs-go-quote',qt);
 var cur=q('[data-tjs-go-cur]',box);if(cur&&am)cur.textContent=am.textContent.replace(/[\d.,\s ]/g,'')||'AED';
 box.querySelectorAll('[data-tjs-go-label]').forEach(function(l){var nm=l.getAttribute('data-tjs-go-label');l.textContent=nm==='metal'?lab('tjs_go_karat')+' '+lab('tjs_go_metal'):nm==='grade'?(g0()?g0t():'As listed'):lab('tjs_go_'+nm);});
 box.querySelectorAll('[data-tjs-go-hint]').forEach(function(h){var hn=h.getAttribute('data-tjs-go-hint');if(hn==='grade'){h.textContent=g0()?'The price for these grades is confirmed on WhatsApp, so Order now becomes a WhatsApp request.':'Optional. “As listed” keeps the diamonds described for this piece.';return;}var el=inp('tjs_go_'+hn);h.textContent=el&&el.getAttribute('data-hint')||'';});
 box.querySelectorAll('.tjs-go__sw').forEach(function(s){s.classList.toggle('is-on',s.querySelector('input').checked);});
 var sum=[lab('tjs_go_karat')+' '+lab('tjs_go_metal')+(k===22?' (price on request)':'')];
 if(D.pend)sum.push(chn()?'with '+(chn()==='18'?'an ':'a ')+chn()+' inch chain':'pendant only, no chain');
 if(D.d>0&&!D.chg){sum.push((o==='lab'?'lab-grown':'natural')+' diamonds, as designed');if(gq())sum.push(gradeText()+' (price on WhatsApp)');}
 else if(D.d>0){sum.push(fct(ct)+' ct '+(D.solo?'':'total ')+(o==='lab'?'lab-grown ':'natural ')+(sh==='Mixed'?'':sh+' ')+(D.solo?'diamond':'diamonds')+(sh==='Mixed'?', cuts as designed':''));if(minOn())sum.push('at least '+ct.toFixed(2)+' ct guaranteed');if(gq())sum.push(gradeText()+' (price on WhatsApp)');}
 var rs=lab('tjs_ring_size');if(rs&&!/^Not sure/i.test(rs))sum.push('Ring size '+rs);
 var sb=q('[data-tjs-go-sum]',box);if(sb)sb.textContent=sum.join(' · ');
 cmp();
 var b=bar(),bs=b.querySelector('[data-tjs-go-bar]');if(bs&&tp)bs.innerHTML=por?'Price on request':tp.innerHTML;var bl=b.querySelector('a');if(bl)bl.textContent=qt?'ASK ON WHATSAPP':'ORDER NOW';
 var no=q('[data-tjs-go-no]',box);if(no)no.textContent='Design no. '+code();
 diff(am,por?null:shown);lastPrice=priceText;trust();
 wa(priceText);
}
function fold(){var on=phone.matches;box.classList.toggle('is-fold',on);qa('.tjs-go__row',box).forEach(function(r){if(!on){if(!r.classList.contains('fx'))r.classList.add('is-open');else if(r.hasAttribute('data-fold')){r.removeAttribute('data-fold');r.classList.remove('is-open');}}else if(!r.hasAttribute('data-fold')){r.setAttribute('data-fold','1');r.classList.remove('is-open');}q('.tjs-go__head',r).setAttribute('aria-expanded',r.classList.contains('is-open')?'true':'false');});}
box.addEventListener('click',function(e){var h=e.target.closest('.tjs-go__head');if(h){var r=h.closest('.tjs-go__row'),open=!r.classList.contains('is-open');if(!box.classList.contains('is-fold')){if(r.classList.contains('fx')){r.classList.toggle('is-open',open);h.setAttribute('aria-expanded',open?'true':'false');}return;}qa('.tjs-go__row',box).forEach(function(x){x.classList.toggle('is-open',x===r&&open);q('.tjs-go__head',x).setAttribute('aria-expanded',x===r&&open?'true':'false');});return;}
 var g=e.target.closest('[data-tjs-go-cmp] g[data-ct]');if(g){var i=form.querySelector('input[name="tjs_go_ct"][value="'+g.getAttribute('data-ct')+'"]');if(i){i.checked=true;upd();}return;}
 if(e.target.closest('[data-tjs-go-bgo]')){bud();return;}
 var sv=e.target.closest('[data-tjs-go-save]');if(sv){save(sv);return;}
 if(e.target.closest('[data-tjs-go-reset]')){restore();return;}
 var rm=e.target.closest('[data-tjs-go-rm]');if(rm){removeSaved(rm.getAttribute('data-tjs-go-rm'));return;}
 var cp=e.target.closest('[data-tjs-go-copy]');if(cp){var u=link(),fi=q('.tjs-go__link',box);var shown=function(){fi.hidden=false;fi.value=u;fi.focus();fi.select();};
  if(navigator.clipboard&&navigator.clipboard.writeText){navigator.clipboard.writeText(u).then(function(){cp.textContent='Link copied';setTimeout(function(){cp.textContent='Copy link to this design';},2500);},shown);}else shown();}});
form.addEventListener('change',upd);
if(phone.addEventListener)phone.addEventListener('change',fold);
/* Keep the accessibility and cookie buttons above the phone price bar (snippet 4891 pins them 16px from the bottom). */
function lift(){var b=q('.tjs-go-bar'),cs=b&&getComputedStyle(b),h=cs&&cs.display!=='none'&&cs.position==='fixed'?Math.round(b.getBoundingClientRect().height)+12:16,ar=document.getElementById('ea11y-root'),cr=document.getElementById('cookiez-banner');
 [ar&&ar.shadowRoot&&ar.shadowRoot.querySelector('.ea11y-widget-open-button,.ea11y-widget-button'),cr&&cr.shadowRoot&&cr.shadowRoot.querySelector('.cc-reopen-wrapper')].forEach(function(e){if(!e)return;if(e.style.getPropertyValue('bottom')!==h+'px'||e.style.getPropertyPriority('bottom')!=='important')e.style.setProperty('bottom',h+'px','important');
  if(!e.hasAttribute('data-tjs-lift')){e.setAttribute('data-tjs-lift','1');new MutationObserver(lift).observe(e,{attributes:true,attributeFilter:['style']});}});}
window.addEventListener('resize',lift);window.addEventListener('load',lift);[300,1200,2500,5000,9000].forEach(function(t){setTimeout(lift,t);});
editNote();sizeHelp();renderSaved();askBtn();budInit();fold();upd();
[600,1500,3500,8000].forEach(function(t){setTimeout(trust,t);});window.addEventListener('load',function(){[0,900,2700].forEach(function(t){setTimeout(trust,t);});});
window.addEventListener('load',upd);[1600,3200].forEach(function(t){setTimeout(upd,t);});
})();
</script>
		<?php
	}, 30 );

	/* 14 Dec (owner: "When changing the gold color ... based on the gold karat as well, the jewelry color should change"; then "Gold pieces only"):
	 * on pieces photographed in yellow or rose gold, choosing another metal colour or karat tints the metal in the photos in the shopper's browser,
	 * marked "Colour preview". Diamonds (busy facets), coloured stones (saturated) and bright highlights are left alone. White-gold photos are not tinted
	 * (the tint is not convincing from white). Choosing the photographed metal and karat shows the real photos again. Undo: delete this block. */
	add_action( 'wp_footer', function () {
		if ( ! function_exists( 'is_product' ) || ! is_product() ) {
			return;
		}
		?>
<script id="tjs-tint-js">
// TJS metal tint: recolour the metal in a product photo to white, yellow or rose gold, with karat changing the depth.
// tjsTintPrep(img) -> prep (does the slow analysis once); tjsTint(prep, metal, karat) -> canvas.
// Metal is found as smooth (low-texture), not-background, not-too-colourful pixels; diamonds are left alone because their
// facets make the texture busy; coloured stones are left alone because they are saturated; bright highlights stay white.
(function () {
  const CREAM = [247, 239, 227];
  const mk = (w, h) => { const c = document.createElement('canvas'); c.width = w; c.height = h; return c; };
  const sm = (a, b, x) => { const t = Math.min(1, Math.max(0, (x - a) / (b - a))); return t * t * (3 - 2 * t); };
  // target metal colours (linear-ish multipliers on luminance) at 18K; karat scales how far from white the tint goes
  const BASE = { white: [0.97, 0.98, 1.0], yellow: [1.0, 0.80, 0.42], rose: [1.0, 0.70, 0.58] };
  const KAR = { 9: 0.55, 14: 0.78, 18: 1, 21: 1.18, 22: 1.28 };
  window.tjsTintPrep = function (img) {
    const W = img.naturalWidth || img.width, H = img.naturalHeight || img.height;
    const cv = mk(W, H), cx = cv.getContext('2d'); cx.drawImage(img, 0, 0);
    const id = cx.getImageData(0, 0, W, H), d = id.data, N = W * H;
    const L = new Float32Array(N), S = new Float32Array(N);
    for (let i = 0; i < N; i++) {
      const r = d[i * 4], g = d[i * 4 + 1], b = d[i * 4 + 2];
      L[i] = (0.2126 * r + 0.7152 * g + 0.0722 * b) / 255;
      const mx = Math.max(r, g, b), mn = Math.min(r, g, b); S[i] = mx ? (mx - mn) / mx : 0;
    }
    // local texture: mean absolute difference from a 2px-radius neighbourhood, then box-blurred
    const T = new Float32Array(N);
    for (let y = 2; y < H - 2; y++) for (let x = 2; x < W - 2; x++) {
      const i = y * W + x; let s = 0;
      s += Math.abs(L[i] - L[i - 2]) + Math.abs(L[i] - L[i + 2]) + Math.abs(L[i] - L[i - 2 * W]) + Math.abs(L[i] - L[i + 2 * W]);
      T[i] = s / 4;
    }
    const blur = (A, r) => { const B = new Float32Array(N), C = new Float32Array(N);
      for (let y = 0; y < H; y++) { let acc = 0; for (let x = -r; x < W; x++) { if (x + r < W) acc += A[y * W + x + r]; if (x - r - 1 >= 0) acc -= A[y * W + x - r - 1]; if (x >= 0) B[y * W + x] = acc / (2 * r + 1); } }
      for (let x = 0; x < W; x++) { let acc = 0; for (let y = -r; y < H; y++) { if (y + r < H) acc += B[(y + r) * W + x]; if (y - r - 1 >= 0) acc -= B[(y - r - 1) * W + x]; if (y >= 0) C[y * W + x] = acc / (2 * r + 1); } }
      return C; };
    const Tb = blur(T, Math.max(3, Math.round(W / 160)));
    // weight: how sure we are a pixel is metal
    const M = new Float32Array(N);
    for (let i = 0; i < N; i++) {
      const r = d[i * 4], g = d[i * 4 + 1], b = d[i * 4 + 2];
      const bg = Math.hypot(r - CREAM[0], g - CREAM[1], b - CREAM[2]);
      const notBg = sm(10, 30, bg);
      // shadow on the cream: same colour balance as the cream, only darker, and very soft
      const sum = r + g + b + 1, cr = Math.hypot(r / sum - 0.3458, g / sum - 0.3346, b / sum - 0.3178);
      const shadow = (1 - sm(0.006, 0.016, cr)) * (1 - sm(0.006, 0.02, Tb[i]));
      const smooth = 1 - sm(0.035, 0.075, Tb[i]);
      // gold can be fairly saturated (yellow up to ~0.55), coloured stones are more saturated or not warm
      const hueWarm = (r >= g && g >= b) ? 1 : (r >= b && g >= b ? 0.8 : 0.25);
      const notStone = 1 - sm(0.5, 0.7, S[i]);
      // coloured metal between small diamonds: busy texture, but clearly warm and tinted
      const warmMetal = sm(0.12, 0.22, S[i]) * hueWarm;
      M[i] = notBg * (1 - shadow) * notStone * Math.max(smooth * hueWarm, warmMetal);
    }
    const Mb = blur(M, 2);
    return { W, H, d: new Uint8ClampedArray(d), L, M: Mb };
  };
  window.tjsTint = function (prep, metal, karat) {
    const { W, H, d, L, M } = prep, N = W * H, k = KAR[karat] || 1, base = BASE[metal] || BASE.white;
    const tgt = base.map(c => 1 - (1 - c) * (metal === 'white' ? 1 : k));
    const out = new ImageData(W, H), o = out.data;
    for (let i = 0; i < N; i++) {
      const w = M[i] * (1 - sm(0.9, 0.99, L[i]));
      const l = L[i];
      // tone curve keeps metal shading: dark stays dark, mid gets the colour, top keeps a lighter tint
      for (let c = 0; c < 3; c++) {
        const tinted = 255 * Math.min(1, l * (tgt[c] + (1 - tgt[c]) * sm(0.6, 0.98, l) * 0.6) * 1.06);
        o[i * 4 + c] = d[i * 4 + c] * (1 - w) + tinted * w;
      }
      o[i * 4 + 3] = 255;
    }
    const cv = mk(W, H); cv.getContext('2d').putImageData(out, 0, 0); return cv;
  };
})();

(function(){
var box=document.getElementById('tjsGo'),form=box&&box.closest('form');if(!box||!form||!window.tjsTint)return;
var D;try{D=JSON.parse(box.getAttribute('data-tjs-go'));}catch(e){return;}
var def=D.def||{},canTint=def.metal==='yellow'||def.metal==='rose';
var wrap=document.querySelector('.rtwpvg-slider-wrapper');if(!wrap)return;
var items=[];/* one per photo: its slide and thumbnail images, originals, and the analysed photo once loaded */
[].forEach.call(document.querySelectorAll('.rtwpvg-slider .rtwpvg-gallery-image'),function(s){var m=s.className.match(/rtwpvg-gallery-image-id-(\d+)/),im=s.querySelector('img');if(!m||!im)return;
 var th=document.querySelector('.rtwpvg-thumbnail-image-'+m[1]+' img'),full=im.getAttribute('data-large_image')||im.getAttribute('data-src')||im.src;
 if(items.some(function(x){return x.id===m[1];})){items.filter(function(x){return x.id===m[1];})[0].imgs.push(im);return;}
 var alt=im.getAttribute('alt')||'',c=alt.match(/, in (yellow|white|rose) gold/i),w=alt.match(/, with ([a-z ]+)/i);
 items.push({id:m[1],full:full,imgs:[im],thumb:th,prep:null,urls:{},slide:s,col:c?c[1].toLowerCase():def.metal,stone:w?w[1].trim():'',side:/side|back/i.test(alt),scene:/, (worn|styled|camera photo)\b/i.test(alt),tinted:false});});
/* 24 Dec (owner: "if there is a color of that design that we have ... that should be the one showing"): a photo whose alt text says ", in white gold" (or yellow / rose)
 * is a real photo of that colour. Choosing the colour shows it, untouched; the computer tint is only for colours the design has not been photographed in.
 * Photos described as ", worn ...", ", styled ..." or ", camera photo" are never tinted (skin, stone and brass look like gold to it): the plain studio photo shows the preview. */
if(!items.length||(!canTint&&!items.some(function(x){return x.col!==def.metal;})))return;
items.forEach(function(it){it.imgs.concat(it.thumb?[it.thumb]:[]).forEach(function(i){i._o={src:i.getAttribute('src'),srcset:i.getAttribute('srcset'),large:i.getAttribute('data-large_image')};});});
var tag=document.createElement('span');tag.className='tjs-tint-tag';tag.textContent='Colour preview';tag.hidden=true;wrap.appendChild(tag);
var st=document.createElement('style');st.textContent='.rtwpvg-slider-wrapper{position:relative}.tjs-tint-tag{position:absolute;left:14px;top:14px;z-index:5;padding:5px 11px;border-radius:999px;background:rgba(255,253,248,.92);border:1px solid #e3d6bf;color:#5b4a2e;font-size:12px;font-weight:600;letter-spacing:.02em;pointer-events:none}';document.head.appendChild(st);
var val=function(n,d){var i=form.querySelector('input[name="'+n+'"]:checked');return i?i.value:d;};
var load=function(it){if(it.prep)return Promise.resolve(it.prep);return new Promise(function(res,rej){var im=new Image();im.onload=function(){try{it.prep=tjsTintPrep(im);res(it.prep);}catch(e){rej(e);}};im.onerror=rej;im.src=it.full;});};
var blob=function(cv){return new Promise(function(res){cv.toBlob(function(b){res(URL.createObjectURL(b));},'image/jpeg',.9);});};
var set=function(it,u){it.tinted=!!u;it.imgs.forEach(function(i){if(u){i.removeAttribute('srcset');i.setAttribute('src',u);i.setAttribute('data-large_image',u);}else{i.setAttribute('src',i._o.src);if(i._o.srcset)i.setAttribute('srcset',i._o.srcset);if(i._o.large)i.setAttribute('data-large_image',i._o.large);}});
 if(it.thumb){if(u){it.thumb.removeAttribute('srcset');it.thumb.setAttribute('src',u);}else{it.thumb.setAttribute('src',it.thumb._o.src);if(it.thumb._o.srcset)it.thumb.setAttribute('srcset',it.thumb._o.srcset);}}};
var turn=0,sld=document.querySelector('.rtwpvg-slider');
function cur(){var e=sld&&sld.querySelector('.swiper-slide-active');return items.filter(function(x){return x.slide===e;})[0]||items[0];}
function label(){var m=val('tjs_go_metal',def.metal),it=cur(),x='';
 if(it.tinted)x='Colour preview';else if(it.col!==m)x='Photo: '+it.col+' gold';else if(m!==def.metal)x='Real photo: '+m+' gold';
 if(x&&it.stone&&!it.tinted)x+=', with '+it.stone;tag.textContent=x;tag.hidden=!x;}
function show(c,fx){var now=cur();if(now.col===c&&!(fx&&now.scene))return;var L=items.filter(function(x){return x.col===c&&!(fx&&x.scene);}),to=L.filter(function(x){return x.side===now.side;})[0]||L[0];if(!to||!sld)return;
 var n=[].indexOf.call(sld.querySelectorAll('.swiper-slide'),to.slide);if(sld.swiper&&n>-1)sld.swiper.slideTo(n);}
function hook(){if(sld&&sld.swiper&&!sld._tjsC){sld._tjsC=1;sld.swiper.on('slideChangeTransitionEnd',label);}}
function go(){hook();var m=val('tjs_go_metal',def.metal),k=+val('tjs_go_karat',def.karat||18),me=++turn,key=m+k,real=items.some(function(x){return x.col===m;});
 if((m===def.metal&&k===+(def.karat||18))||(m!==def.metal&&real)||!canTint){var pv=cur().tinted;items.forEach(function(it){set(it,null);});if(pv&&m===def.metal&&items[0].scene&&sld&&sld.swiper)sld.swiper.slideTo(0);show(real?m:def.metal);label();return;}
 var T=items.filter(function(x){return x.col===def.metal&&!x.scene;});items.forEach(function(it){if(T.indexOf(it)<0)set(it,null);});show(def.metal,T.length>0);
 T.reduce(function(p,it){return p.then(function(){if(me!==turn)return;if(it.urls[key]){set(it,it.urls[key]);label();return;}
  return load(it).then(function(pr){if(me!==turn)return;return blob(tjsTint(pr,m,k)).then(function(u){it.urls[key]=u;if(me===turn){set(it,u);label();}});});});},Promise.resolve())
 .then(function(){if(me===turn)label();}).catch(function(){items.forEach(function(it){set(it,null);});label();});}
window.addEventListener('load',function(){setTimeout(hook,600);});
form.addEventListener('change',function(e){if(e.target&&(e.target.name==='tjs_go_metal'||e.target.name==='tjs_go_karat'))go();});
if(val('tjs_go_metal',def.metal)!==def.metal||+val('tjs_go_karat',def.karat||18)!==+(def.karat||18))window.addEventListener('load',go);
})();
</script>
		<?php
	}, 31 );

	/* 30 Dec 2026 (owner: "change all of the pendant images to have a chain or not, depends on the piece and on request"): photos follow the chain choice.
	   A photo belongs to "with a chain" when its alt text names a chain, unless it says "without a chain". */
	add_action( 'wp_footer', function () {
		if ( ! function_exists( 'is_product' ) || ! is_product() || ! tjs_go_is_pendant( get_queried_object_id() ) ) {
			return;
		}
		?>
<script id="tjs-chain-photos">
(function(){
var box=document.getElementById('tjsGo'),form=box&&box.closest('form'),sld=document.querySelector('.rtwpvg-slider');if(!form||!sld||!form.querySelector('input[name="tjs_go_chain"]'))return;
var opt=!!form.querySelector('input[name="tjs_go_chain"][value="no"]');
var S=[].map.call(sld.querySelectorAll('.rtwpvg-gallery-image'),function(s){var i=s.querySelector('img'),a=(i&&i.getAttribute('alt'))||'';return {s:s,c:/\bchain\b/i.test(a)&&!/without a chain/i.test(a),w:/\bworn\b/i.test(a)};});
if(!S.some(function(x){return x.c;}))return;
var st=document.createElement('style');st.textContent='.rtwpvg-gallery-image{position:relative}.tjs-chp{position:absolute;left:12px;bottom:12px;z-index:4;padding:5px 11px;border-radius:999px;background:rgba(255,253,248,.92);border:1px solid #e3d6bf;color:#38433f;font-size:12px;line-height:1.35;font-weight:600;pointer-events:none}@media (max-width:1279px){.tjs-chp{bottom:auto;top:12px}}';document.head.appendChild(st);
S.forEach(function(x){if(!x.c)return;x.t=document.createElement('span');x.t.className='tjs-chp';x.s.appendChild(x.t);});
function on(){var i=form.querySelector('input[name="tjs_go_chain"]:checked');return !!i&&i.value!=='no';}
function tags(){var y=on();S.forEach(function(x){if(x.t)x.t.textContent=!opt?'Chain included':y?'With a chain':'Chain sold separately';});}
function cur(){return S.filter(function(x){return x.s.classList.contains('swiper-slide-active');})[0]||S[0];}
function to(keep){var y=on();if(keep&&cur().c===y)return;var L=S.filter(function(x){return x.c===y;}),t=L.filter(function(x){return !x.w;})[0]||L[0];if(!t)return;var n=[].indexOf.call(sld.querySelectorAll('.swiper-slide'),t.s);if(sld.swiper&&n>-1)sld.swiper.slideTo(n);}
tags();form.addEventListener('change',function(e){if(e.target&&e.target.name==='tjs_go_chain'){tags();to(false);}});
window.addEventListener('load',function(){setTimeout(function(){to(true);},900);});
})();
</script>
		<?php
	}, 32 );

	/* 24 Dec: Price on request pieces photographed in more than one gold colour get colour buttons above the quote button; they show the real photo and fill in the quote form. */
	add_action( 'wp_footer', function () {
		if ( ! function_exists( 'is_product' ) || ! is_product() ) {
			return;
		}
		?>
<script id="tjs-real-colour-js">
(function(){
if(document.getElementById('tjsGo'))return;var sel=document.querySelector('select[name="colour"]'),sld=document.querySelector('.rtwpvg-slider'),h=document.querySelector('h1.product_title, .product_title, h1');if(!sel||!sld||!h)return;
var dm="<?php $tjs_mp = wc_get_product( get_queried_object_id() ); echo esc_js( $tjs_mp ? tjs_go_metal_of( $tjs_mp ) : '' ); ?>";if(!dm)return;
var S=[].map.call(sld.querySelectorAll('.rtwpvg-gallery-image'),function(s){var i=s.querySelector('img'),a=(i&&i.getAttribute('alt'))||'',c=a.match(/, in (yellow|white|rose) gold/i),w=a.match(/, with ([a-z ]+)/i);return {s:s,col:c?c[1].toLowerCase():dm,stone:w?w[1].trim():''};});
var C=['yellow','white','rose'].filter(function(c){return S.some(function(x){return x.col===c;});});if(C.length<2)return;
var st=document.createElement('style');st.textContent='.tjs-rc{margin:16px 0 18px}.tjs-rc p{margin:0 0 8px;font-size:15px;color:#3d3324}.tjs-rc div{display:flex;gap:12px;flex-wrap:wrap}.tjs-rc button{display:inline-flex;align-items:center;gap:9px;min-height:46px;padding:6px 16px 6px 8px;border:1px solid #d9ccb2;border-radius:999px;background:#fffdf8;color:#1b3a37;font:600 14px/1.2 inherit;font-family:inherit;cursor:pointer}.tjs-rc button:hover{background:#fffdf8;color:#1b3a37;border-color:#0b665a}.tjs-rc button[aria-pressed=true]{border-color:#0b665a;box-shadow:0 0 0 1px #0b665a}.tjs-rc button:focus-visible{outline:2px solid #0b665a;outline-offset:3px}.tjs-rc i{width:30px;height:30px;border-radius:50%;box-shadow:inset 0 0 0 1px rgba(0,0,0,.12)}.tjs-rc .yellow i{background:linear-gradient(135deg,#f6dc8b,#d2a63f)}.tjs-rc .white i{background:linear-gradient(135deg,#fbfbfa,#c9ccce)}.tjs-rc .rose i{background:linear-gradient(135deg,#f6cfbd,#d3917a)}.rtwpvg-slider-wrapper{position:relative}.tjs-tint-tag{position:absolute;left:14px;top:14px;z-index:5;padding:5px 11px;border-radius:999px;background:rgba(255,253,248,.92);border:1px solid #e3d6bf;color:#5b4a2e;font-size:12px;font-weight:600;letter-spacing:.02em;pointer-events:none}.tjs-tint-tag[hidden]{display:none}';document.head.appendChild(st);
var N={yellow:'Yellow gold',white:'White gold',rose:'Rose gold'},box=document.createElement('div');box.className='tjs-rc';box.setAttribute('role','group');box.setAttribute('aria-label','Gold colour');
box.innerHTML='<p><b>Gold colour:</b> <span aria-live="polite"></span></p><div>'+C.map(function(c){return '<button type="button" class="'+c+'" data-c="'+c+'"><i aria-hidden="true"></i>'+N[c]+'</button>';}).join('')+'</div>';
var after=document.querySelector('.woocommerce-product-details__short-description')||document.querySelector('.summary .price, p.price')||h;after.parentNode.insertBefore(box,after.nextSibling);
var tag=document.createElement('span');tag.className='tjs-tint-tag';tag.hidden=true;(document.querySelector('.rtwpvg-slider-wrapper')||sld).appendChild(tag);
var pick=dm;
function label(){var e=sld.querySelector('.swiper-slide-active'),x=S.filter(function(y){return y.s===e;})[0]||S[0],t='';if(x.col!==pick||pick!==dm)t=(x.col===pick?'Real photo: ':'Photo: ')+x.col+' gold';if(t&&x.stone)t+=', with '+x.stone;tag.textContent=t;tag.hidden=!t;}
function mark(){box.querySelector('span').textContent=N[pick];[].forEach.call(box.querySelectorAll('button'),function(b){b.setAttribute('aria-pressed',b.getAttribute('data-c')===pick?'true':'false');});}
function hook(){if(sld.swiper&&!sld._tjsC){sld._tjsC=1;sld.swiper.on('slideChangeTransitionEnd',label);}}
function go(c,fill){hook();pick=c;mark();var a=sld.querySelector('.swiper-slide-active'),cu=S.filter(function(x){return x.s===a;})[0],to=S.filter(function(x){return x.col===c;})[0];
 if(to&&(!cu||cu.col!==c)&&sld.swiper)sld.swiper.slideTo([].indexOf.call(sld.querySelectorAll('.swiper-slide'),to.s));
 if(fill&&[].some.call(sel.options,function(o){return o.value===N[c];}))sel.value=N[c];label();}
box.addEventListener('click',function(e){var b=e.target.closest('button');if(b)go(b.getAttribute('data-c'),true);});
sel.addEventListener('change',function(){var c=(sel.value.match(/^(yellow|white|rose)/i)||[''])[0].toLowerCase()||dm;if(C.indexOf(c)>-1)go(c,false);});
mark();window.addEventListener('load',function(){setTimeout(hook,600);});
})();
</script>
		<?php
	}, 31 );

	/* 14 Dec (owner: "fix the frame and description"): the metal in the product description follows the choice. */
	add_action( 'wp_footer', function () {
		if ( ! function_exists( 'is_product' ) || ! is_product() ) {
			return;
		}
		?>
<script id="tjs-desc-metal-js">
/* 14 Dec (owner: "fix the description"): the metal named in the description ("18K yellow gold") follows the chosen karat and colour; the listed choice puts the original text back. */
(function(){
var box=document.getElementById('tjsGo'),form=box&&box.closest('form');if(!box||!form)return;
var D;try{D=JSON.parse(box.getAttribute('data-tjs-go'));}catch(e){return;}
var def=D.def||{},dm=def.metal,dk=+(def.karat||18);if(!dm)return;
var NAMES={yellow:'yellow',white:'white',rose:'rose'};
var re=new RegExp('\\b(?:(\\d{1,2})K\\s+)?('+dm+')(\\s+gold)\\b','gi');
var nodes=[];
[].forEach.call(document.querySelectorAll('.woocommerce-product-details__short-description, .woocommerce-Tabs-panel--description'),function(root){
 var w=document.createTreeWalker(root,NodeFilter.SHOW_TEXT,null);var n;while((n=w.nextNode())){re.lastIndex=0;if(re.test(n.nodeValue)&&!/shown in/i.test(n.nodeValue))nodes.push({n:n,o:n.nodeValue});}});
if(!nodes.length)return;
var val=function(n,d){var i=form.querySelector('input[name="'+n+'"]:checked');return i?i.value:d;};
function cap(src,word){return src.charAt(0)===src.charAt(0).toUpperCase()?word.charAt(0).toUpperCase()+word.slice(1):word;}
function go(){var m=val('tjs_go_metal',dm),k=+val('tjs_go_karat',dk);
 nodes.forEach(function(x){if(m===dm&&k===dk){x.n.nodeValue=x.o;return;}
  x.n.nodeValue=x.o.replace(re,function(all,kk,metal,gold){return (kk?k+'K ':'')+cap(metal,NAMES[m]||m)+gold;});});}
form.addEventListener('change',function(e){if(e.target&&(e.target.name==='tjs_go_metal'||e.target.name==='tjs_go_karat'))go();});
go();window.addEventListener('load',go);
})();
</script>
		<?php
	}, 32 );

	/* 14 Dec (owner chose the free "shape preview drawing" after the AI photo test could not run): when a customer picks a
	 * different diamond shape, a small panel on the main photo shows the photographed shape and the chosen one, drawn to
	 * scale against each other by carat weight, labelled "Shape preview". The photo itself is never changed. */
	add_action( 'wp_footer', function () {
		if ( ! function_exists( 'is_product' ) || ! is_product() ) {
			return;
		}
		?>
<script id="tjs-shape-js">
(function(){
var box=document.getElementById('tjsGo'),form=box&&box.closest('form');if(!box||!form||!form.querySelector('input[name="tjs_go_shape"]'))return;
var D;try{D=JSON.parse(box.getAttribute('data-tjs-go'));}catch(e){return;}
var def=D.def||{},P=D.paths||{};if(!(D.d>0)||!def.shape||!P.Round)return;
var wrap=document.querySelector('.rtwpvg-slider-wrapper');if(!wrap)return;
var lab=function(s){return s==='Mixed'?'As designed':s;};
var val=function(n,d){var i=form.querySelector('input[name="'+n+'"]:checked');return i?i.value:d;};
var st=document.createElement('style');st.textContent='.rtwpvg-slider-wrapper{position:relative}.tjs-shp{position:absolute;left:14px;bottom:14px;z-index:5;display:flex;align-items:center;gap:10px;max-width:calc(100% - 28px);padding:8px 12px;border-radius:12px;background:rgba(255,253,248,.94);border:1px solid #e3d6bf;color:#3d3324;font-size:12px;line-height:1.25;pointer-events:none;box-shadow:0 2px 10px rgba(60,45,20,.08)}.tjs-shp[hidden]{display:none}.tjs-shp b{display:block;font-size:11px;letter-spacing:.06em;text-transform:uppercase;color:#7a6440;margin-bottom:2px}.tjs-shp figure{margin:0;display:grid;justify-items:center;gap:3px}.tjs-shp svg{display:block;overflow:visible}.tjs-shp svg path{fill:#fff;stroke:#7d8b87;stroke-width:4;stroke-linejoin:round}.tjs-shp svg path.t{fill:none;stroke-width:5;opacity:.45}.tjs-shp .on svg path{stroke:#0b665a;fill:#eef6f4}.tjs-shp figcaption{font-size:11px;color:#5d564a;white-space:nowrap}.tjs-shp .ar{color:#a08a63;font-size:15px}@media(max-width:767px){.tjs-shp{left:8px;bottom:8px;gap:7px;padding:6px 9px}.tjs-shp figcaption{font-size:10px}}';document.head.appendChild(st);
var el=document.createElement('div');el.className='tjs-shp';el.hidden=true;el.setAttribute('role','note');wrap.appendChild(el);
var svg=function(s,px){var d=P[s]||P.Round;return '<svg width="'+px.toFixed(1)+'" height="'+px.toFixed(1)+'" viewBox="0 0 100 100" aria-hidden="true"><path d="'+d+'"/><path class="t" d="'+d+'" transform="translate(50 50) scale(.5) translate(-50 -50)"/></svg>';};
var fct=function(x){return (+x).toFixed(2).replace(/\.?0+$/,'');};
function go(){var sh=val('tjs_go_shape',def.shape);if(sh===def.shape){el.hidden=true;return;}
 var c0=+def.ct||1,c1=+val('tjs_go_ct',c0)||c0,mx=Math.max(c0,c1),S=window.innerWidth<768?34:44,a=S*Math.cbrt(c0/mx),b=S*Math.cbrt(c1/mx);
 el.innerHTML='<div><b>Shape preview</b>Drawn to scale</div><figure>'+svg(def.shape,a)+'<figcaption>Photo: '+lab(def.shape)+'</figcaption></figure><span class="ar" aria-hidden="true">→</span><figure class="on">'+svg(sh,b)+'<figcaption>Yours: '+lab(sh)+', '+fct(c1)+' ct</figcaption></figure>';
 el.setAttribute('aria-label','Shape preview: the photo shows '+lab(def.shape)+'; your piece will be made with '+lab(sh)+' diamonds, '+fct(c1)+' ct.');el.hidden=false;}
form.addEventListener('change',function(e){if(e.target&&(e.target.name==='tjs_go_shape'||e.target.name==='tjs_go_ct'))go();});
go();window.addEventListener('load',go);
})();
</script>
		<?php
	}, 33 );
}

/* 30 Dec 2026: product edit page, for staff only: the "Changeable design" tick, and the stone details with carats that the shop no longer shows. */
if ( ! function_exists( 'tjs_go_staff_fields' ) ) {
	function tjs_go_staff_fields() {
		global $post;
		$n = $post ? (string) get_post_meta( $post->ID, '_tjs_stone_notes', true ) : '';
		echo '<div class="options_group"><input type="hidden" name="tjs_go_staff" value="1">';
		woocommerce_wp_checkbox( array( 'id' => '_tjs_changeable', 'label' => 'Changeable design', 'description' => 'Customers may choose another diamond shape and size (solitaires, plain studs).' ) );
		woocommerce_wp_checkbox( array( 'id' => '_tjs_show_g', 'label' => 'Same design, other size', 'description' => 'Shows the gold weight on the shop card. Tick it on every piece that shares the design.' ) );
		woocommerce_wp_checkbox( array( 'id' => '_tjs_chain_incl', 'label' => 'Chain included', 'description' => 'For a pendant fixed to its chain on both sides: adds the chain to the price, and customers choose 16 or 18 inch.' ) );
		if ( '' !== $n ) {
			echo '<p class="form-field"><label>Stone details (staff only)</label><span class="description" style="display:block;margin:0;white-space:pre-line">' . esc_html( $n ) . '</span></p>';
		}
		echo '</div>';
	}
	add_action( 'woocommerce_product_options_pricing', 'tjs_go_staff_fields', 20 );
	add_action( 'woocommerce_admin_process_product_object', function ( $product ) {
		if ( isset( $_POST['tjs_go_staff'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification -- WooCommerce verified the product form
			$product->update_meta_data( '_tjs_changeable', isset( $_POST['_tjs_changeable'] ) ? 'yes' : 'no' ); // phpcs:ignore WordPress.Security.NonceVerification
			$product->update_meta_data( '_tjs_show_g', isset( $_POST['_tjs_show_g'] ) ? 'yes' : 'no' ); // phpcs:ignore WordPress.Security.NonceVerification
			$product->update_meta_data( '_tjs_chain_incl', isset( $_POST['_tjs_chain_incl'] ) ? 'yes' : 'no' ); // phpcs:ignore WordPress.Security.NonceVerification
		}
	} );
}

/* 24 Dec 2026 (owner: "Yes, add both"): "From AED" prices and shop by budget. The lowest price a design can be ordered at online
   (9K or 14K, a smaller total diamond weight, lab-grown), rounded and converted by the same filters as the cart. The listed price stays the main price. */
if ( ! function_exists( 'tjs_go_from' ) ) {
	function tjs_go_lowest( $product ) {
		$a = tjs_go_applies( $product );
		if ( ! $a ) {
			return null;
		}
		$def  = tjs_go_defaults( $a );
		$best = null;
		foreach ( array_keys( tjs_go_karats_for( $a ) ) as $k ) {
			if ( 22 === (int) $k ) {
				continue; // 22K is priced on request
			}
			foreach ( $a['d'] > 0 && empty( $a['lab'] ) ? array( 'natural', 'lab' ) : array( $def['origin'] ) as $o ) {
				foreach ( $a['ct_opts'] ? $a['ct_opts'] : array( $def['ct'] ) as $ct ) {
					$s = array_merge( $def, array( 'karat' => (int) $k, 'origin' => $o, 'ct' => $ct ) );
					if ( tjs_go_natural_ask( $s ) ) {
						continue;
					}
					$p = tjs_go_price( $a, $s );
					if ( $p > 0 && ( ! $best || $p < $best['p'] ) ) {
						$best = array( 'p' => $p, 's' => $s );
					}
				}
			}
		}
		return $best ? array( 'p' => $best['p'], 's' => $best['s'], 'a' => $a, 'def' => $def ) : null;
	}
	function tjs_go_from( $product ) {
		$l = tjs_go_lowest( $product );
		if ( ! $l || $l['p'] > $l['a']['price'] * 0.95 ) {
			return null;
		}
		$v = (float) apply_filters( 'woocommerce_product_get_price', (string) $l['p'], $product );
		if ( $v <= 0 ) {
			return null;
		}
		$w = 'in ' . $l['s']['karat'] . 'K gold';
		$x = array();
		if ( abs( $l['s']['ct'] - $l['def']['ct'] ) > 0.001 ) {
			$x[] = 'smaller diamond size'; /* 30 Dec 2026 (owner): no carats in the shop */
		}
		if ( $l['s']['origin'] !== $l['def']['origin'] ) {
			$x[] = 'lab-grown';
		}
		$args = array( 'tjs_go_metal' => $l['s']['metal'], 'tjs_go_karat' => $l['s']['karat'] );
		if ( $l['a']['d'] > 0 ) {
			$args['tjs_go_origin'] = $l['s']['origin'];
			if ( $l['a']['chg'] ) {
				$args['tjs_go_ct'] = tjs_go_fct( $l['s']['ct'] );
			}
		}
		return array(
			'price' => number_format( $v, 0 ) . ' ' . get_woocommerce_currency(),
			'with'  => $w . ( $x ? ', ' . implode( ' ', $x ) : '' ),
			'url'   => add_query_arg( array_map( 'rawurlencode', array_map( 'strval', $args ) ), get_permalink( $product->get_id() ) ) . '#tjsGo',
		);
	}
	function tjs_go_budgets() {
		return array(
			'0-3000'     => 'Under 3,000 AED',
			'3000-5000'  => '3,000 to 5,000 AED',
			'5000-10000' => '5,000 to 10,000 AED',
			'10000-999999' => 'Over 10,000 AED',
		);
	}
	/* Pieces with a version inside a budget, cheapest first. In AED, whatever currency the visitor sees. */
	function tjs_go_budget_ids( $key ) {
		$map = get_transient( 'tjs_go_from_map' );
		if ( ! is_array( $map ) ) {
			$map = array();
			foreach ( wc_get_products( array( 'status' => 'publish', 'limit' => -1, 'visibility' => 'catalog' ) ) as $p ) {
				$l = tjs_go_lowest( $p );
				$t = (float) $p->get_regular_price( 'edit' );
				if ( $t > 0 && $p->is_purchasable() ) {
					$t = ceil( round( $t * 100 ) / 1000 - 1e-9 ) * 10;
					$map[ $p->get_id() ] = array( $l ? min( $t, ceil( round( $l['p'] * 100 ) / 1000 - 1e-9 ) * 10 ) : $t, $t );
				}
			}
			set_transient( 'tjs_go_from_map', $map, 10 * MINUTE_IN_SECONDS );
		}
		list( $lo, $hi ) = array_map( 'intval', explode( '-', $key ) );
		$in = array();
		foreach ( $map as $id => $v ) {
			if ( ( $lo ? $v[0] <= $hi : $v[0] < $hi ) && $v[1] >= $lo ) {
				$in[ $id ] = max( $v[0], $lo ) * 1000000 + $v[1];
			}
		}
		asort( $in );
		return array_keys( $in );
	}
	/* The shop's Load more button (ShopBuilder) asks through admin-ajax: the budget then comes from the page it was pressed on. */
	function tjs_go_is_more() {
		return wp_doing_ajax() && isset( $_REQUEST['action'] ) && 'rtsb_load_archive_template' === $_REQUEST['action'];
	}
	function tjs_go_budget_now() {
		$b = isset( $_GET['tjs_budget'] ) && is_string( $_GET['tjs_budget'] ) ? sanitize_text_field( wp_unslash( $_GET['tjs_budget'] ) ) : '';
		if ( '' === $b && tjs_go_is_more() ) {
			parse_str( (string) wp_parse_url( (string) wp_get_raw_referer(), PHP_URL_QUERY ), $rq );
			$b = isset( $rq['tjs_budget'] ) && is_string( $rq['tjs_budget'] ) ? $rq['tjs_budget'] : '';
		}
		return isset( tjs_go_budgets()[ $b ] ) ? $b : '';
	}
	/* Links for the shop bar and the homepage: label, address, chosen now. A budget with no pieces is left out. */
	function tjs_go_budget_links() {
		$out = array();
		$now = tjs_go_budget_now();
		foreach ( tjs_go_budgets() as $k => $l ) {
			if ( tjs_go_budget_ids( $k ) ) {
				$out[] = array( $l, add_query_arg( 'tjs_budget', $k, wc_get_page_permalink( 'shop' ) ), $now === $k );
			}
		}
		if ( $now ) {
			array_unshift( $out, array( 'All prices', wc_get_page_permalink( 'shop' ), false ) );
		}
		return $out;
	}
	foreach ( array( 'save_post_product', 'woocommerce_update_product' ) as $tjs_h ) {
		add_action( $tjs_h, function () { delete_transient( 'tjs_go_from_map' ); } );
	}
	$tjs_bq = function ( $q ) {
		$b = is_admin() && ! tjs_go_is_more() ? '' : tjs_go_budget_now();
		if ( ! $b ) {
			return;
		}
		$ids = tjs_go_budget_ids( $b );
		$had = array_filter( (array) $q->get( 'post__in' ) );
		$ids = $had ? array_values( array_intersect( $ids, $had ) ) : $ids;
		$q->set( 'post__in', $ids ? $ids : array( 0 ) );
		if ( empty( $_GET['orderby'] ) ) {
			$q->set( 'orderby', 'post__in' );
			$q->set( 'order', 'ASC' );
		}
	};
	add_action( 'woocommerce_product_query', $tjs_bq, 50 );
	add_action( 'pre_get_posts', function ( $q ) use ( $tjs_bq ) {
		$pt = (array) $q->get( 'post_type' );
		if ( tjs_go_is_more() && in_array( 'product', $pt, true ) && ! $q->get( 'tjs_map' ) && (int) $q->get( 'posts_per_page' ) > 0 ) {
			$tjs_bq( $q );
		}
	}, 50 );
	/* Shop, category and homepage cards: a second line under the listed price. */
	add_filter( 'woocommerce_get_price_html', function ( $html, $product ) {
		if ( ( is_admin() && ! tjs_go_is_more() ) || ! $product instanceof WC_Product || ! ( tjs_go_is_more() || is_front_page() || ( function_exists( 'tjs_is_listing' ) && tjs_is_listing() ) ) || false !== strpos( $html, 'request' ) ) {
			return $html;
		}
		/* 30 Dec 2026 (owner: "add the gold weight difference when the design is the same"): pieces that share a design show their gold weight, so the sizes can be told apart (tick on the product page). */
		$g = 'yes' === $product->get_meta( '_tjs_show_g' ) ? (float) $product->get_meta( '_tjs_gold_g' ) : 0;
		if ( $g > 0 ) {
			$html .= '<small class="tjs-lo tjs-lo-g">Approx. ' . esc_html( rtrim( rtrim( number_format( $g, 2, '.', '' ), '0' ), '.' ) ) . ' g gold</small>';
		}
		$l = tjs_go_from( $product );
		return $l ? $html . '<small class="tjs-lo">From ' . esc_html( $l['price'] ) . ' ' . esc_html( $l['with'] ) . '</small>' : $html;
	}, PHP_INT_MAX, 2 );
	/* 28 Dec 2026 (owner: "Add the 18K line"): a 22K design stays 22K and on request; its own page also shows what it costs in 18K, from the same calculator, so it follows the daily gold price. */
	add_filter( 'woocommerce_get_price_html', function ( $html, $product ) {
		if ( is_admin() || ! $product instanceof WC_Product || ! function_exists( 'tjs_gp_karat' ) || ! function_exists( 'is_product' ) || ! is_product() || (int) get_queried_object_id() !== $product->get_id() || false === strpos( $html, 'on request' ) || 22 !== tjs_gp_karat( $product ) ) {
			return $html;
		}
		$g = (float) $product->get_meta( '_tjs_gold_g_before_request' );
		if ( $g <= 0 || tjs_go_is_natural( $product ) ) {
			return $html;
		}
		$o = tjs_gp_opts();
		$v = tjs_gp_price( $g, (float) $product->get_meta( '_tjs_dia_ct' ), (float) $product->get_meta( '_tjs_col_ct' ), tjs_gp_gold_rate( $o ), $o );
		$v = (float) apply_filters( 'woocommerce_product_get_price', (string) $v, $product );
		return $v > 0 ? $html . '<span class="tjs-in18">Also available in 18K: <b>' . esc_html( number_format( $v, 0 ) . ' ' . get_woocommerce_currency() ) . '</b></span>' : $html;
	}, PHP_INT_MAX, 2 );
	add_action( 'wp_head', function () {
		echo '<style id="tjs-lo-css">html body .tjs-in18{display:block;margin:10px 0 0;font:500 16px/1.5 "DM Sans",system-ui,sans-serif;letter-spacing:0;color:#45605B}html body .tjs-in18 b{color:#034D49;font-weight:700}html body .tjs-lo{display:block;white-space:normal!important;flex:1 0 100%;max-width:100%;margin:6px 0 0;font:500 14px/1.4 "DM Sans",system-ui,sans-serif;letter-spacing:0;text-transform:none;color:#45605B}html body .tjs-lo-g{color:#034D49;font-weight:700}html body .tjs-lo-p{margin:0 0 16px;font-size:15px;line-height:1.5;color:#45605B}html body .tjs-lo-p b{color:#034D49;font-weight:700}html body .tjs-lo-p a{display:inline-block;padding:3px 0;color:#0B665A!important;font-weight:700;text-decoration:underline;text-underline-offset:3px}</style>';
	}, 60 );
}
