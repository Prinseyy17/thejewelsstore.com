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
 * Undo: deactivate this snippet (cart prices go back to the listed prices; nothing else depends on it).
 */
if ( ! function_exists( 'tjs_go_applies' ) ) {

	function tjs_go_karats() {
		return array( 14 => '14K', 18 => '18K', 22 => '22K' );
	}
	function tjs_go_metals() {
		return array( 'yellow' => 'Yellow Gold', 'white' => 'White Gold', 'rose' => 'Rose Gold' );
	}
	function tjs_go_shapes() {
		return array( 'Round', 'Oval', 'Cushion', 'Princess', 'Emerald', 'Pear', 'Marquise', 'Heart', 'Radiant', 'Asscher' );
	}
	function tjs_go_settings() {
		return array( 'Standard', 'Low profile' );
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
		$shape = 'Round';
		if ( preg_match( '/\b(' . implode( '|', tjs_go_shapes() ) . ')(?:-Cut)?\b[^|]{0,30}\bDiamond/i', $name, $m ) ) {
			$shape = ucfirst( strtolower( $m[1] ) );
		}
		$metal = 'yellow';
		if ( preg_match( '/\bwhite\b/i', $name ) ) {
			$metal = 'white';
		} elseif ( preg_match( '/\brose\b/i', $name ) ) {
			$metal = 'rose';
		}
		return array(
			'g'       => $g,
			'd'       => $d,
			'c'       => $c,
			'price'   => $price,
			'ring'    => (bool) preg_match( '/\bring\b/i', $name ),
			'metal'   => $metal,
			'shape'   => $shape,
			'ct_opts' => tjs_go_ct_options( $d ),
		);
	}

	/* Total diamond weights offered: the piece's own weight plus standard steps around it. */
	function tjs_go_ct_options( $d ) {
		if ( $d <= 0 ) {
			return array();
		}
		$own  = round( $d, 2 );
		$lo   = max( 0.25, $own / 2 );
		$hi   = max( $own * 3, 1 );
		$opts = array( $own );
		foreach ( array( 0.25, 0.5, 0.75, 1, 1.5, 2, 3, 4, 5 ) as $s ) {
			if ( $s >= $lo - 1e-9 && $s <= $hi + 1e-9 && abs( $s - $own ) > 0.04 ) {
				$opts[] = $s;
			}
		}
		sort( $opts );
		return array_values( array_unique( array_map( function ( $x ) { return round( $x, 2 ); }, $opts ) ) );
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
		);
	}

	/* Formula value (AED incl. VAT, unrounded) for given choices. */
	function tjs_go_formula( $a, $karat, $origin, $ct, $r ) {
		$drate = 'lab' === $origin ? $r['labdia'] : $r['dia'];
		return ( $a['g'] * $r['gold18'] * $karat / 18 + $ct * $drate + $a['c'] * $r['col'] + $a['g'] * $r['lab'] ) * $r['fx'] * $r['mk'];
	}

	function tjs_go_defaults( $a ) {
		return array( 'metal' => $a['metal'], 'karat' => 18, 'origin' => 'natural', 'ct' => $a['d'] > 0 ? round( $a['d'], 2 ) : 0, 'shape' => $a['shape'], 'setting' => 'Standard' );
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
		if ( isset( tjs_go_karats()[ (int) $get( 'tjs_go_karat' ) ] ) ) {
			$sel['karat'] = (int) $get( 'tjs_go_karat' );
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
			if ( in_array( $get( 'tjs_go_shape' ), tjs_go_shapes(), true ) ) {
				$sel['shape'] = $get( 'tjs_go_shape' );
			}
			if ( $a['ring'] && in_array( $get( 'tjs_go_setting' ), tjs_go_settings(), true ) ) {
				$sel['setting'] = $get( 'tjs_go_setting' );
			}
		}
		return $sel;
	}

	/* Price for the choices: listed price + formula difference from the piece's own options. */
	function tjs_go_price( $a, $sel ) {
		$r   = tjs_go_rates();
		$def = tjs_go_defaults( $a );
		$dif = tjs_go_formula( $a, $sel['karat'], $sel['origin'], $sel['ct'], $r ) - tjs_go_formula( $a, $def['karat'], $def['origin'], $def['ct'], $r );
		return round( $a['price'] + $dif + 1e-9, 2 );
	}

	function tjs_go_summary( $a, $sel ) {
		$out = array( 'Metal' => tjs_go_karats()[ $sel['karat'] ] . ' ' . tjs_go_metals()[ $sel['metal'] ] );
		if ( $a['d'] > 0 ) {
			$out['Diamonds'] = rtrim( rtrim( number_format( $sel['ct'], 2, '.', '' ), '0' ), '.' ) . ' ct total, ' . ( 'lab' === $sel['origin'] ? 'lab-grown' : 'natural' ) . ', ' . $sel['shape'] . ' shape';
			if ( $a['ring'] ) {
				$out['Setting'] = $sel['setting'];
			}
		}
		return $out;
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
				14 => '58.5% gold. Harder-wearing, and the lowest price.',
				18 => '75% gold. The classic choice for fine jewellery.',
				22 => '91.6% gold. The richest colour; softer, so best for pieces worn with care.',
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
		$hints = tjs_go_hints();
		$paths = tjs_go_shape_paths();
		$excl  = wc_tax_enabled() && 'excl' === get_option( 'woocommerce_tax_display_shop' );
		$vat   = $excl ? 1 + array_sum( WC_Tax::calc_tax( 100, WC_Tax::get_base_tax_rates( $product->get_tax_class() ), false ) ) / 100 : 1;
		$data  = array(
			'g' => $a['g'], 'd' => $a['d'], 'c' => $a['c'], 'price' => $a['price'], 'r' => $r, 'def' => $def,
			'dec' => wc_get_price_decimals(), 'ds' => wc_get_price_decimal_separator(), 'ts' => wc_get_price_thousand_separator(),
			'name' => $product->get_name(), 'sku' => $product->get_sku(), 'url' => get_permalink( $product->get_id() ),
			'ring' => $a['ring'], 'solo' => (bool) preg_match( '/solitaire/i', $product->get_name() ), 'vat' => round( $vat, 4 ), 'pit' => wc_prices_include_tax(),
			'paths' => $paths,
		);
		$fmt_ct = function ( $x ) {
			return rtrim( rtrim( number_format( $x, 2, '.', '' ), '0' ), '.' );
		};
		$svg = function ( $d ) {
			return '<svg viewBox="0 0 100 100" aria-hidden="true" focusable="false"><path d="' . esc_attr( $d ) . '"/><path class="t" d="' . esc_attr( $d ) . '" transform="translate(50 50) scale(.5) translate(-50 -50)"/></svg>';
		};
		/* A row: a heading that shows the current choice (on phones it opens and closes the row), the choices, a hint. */
		$row = function ( $key, $title, $label, $inner, $hint = false ) {
			echo '<fieldset class="tjs-go__row" data-row="' . esc_attr( $key ) . '"><legend><button type="button" class="tjs-go__head" aria-expanded="true"><span class="tjs-go__k">' . esc_html( $title ) . ':</span> <span class="tjs-go__v" data-tjs-go-label="' . esc_attr( $key ) . '">' . esc_html( $label ) . '</span></button></legend><div class="tjs-go__body">' . $inner . ( $hint ? '<p class="tjs-go__hint" data-tjs-go-hint="' . esc_attr( $key ) . '"></p>' : '' ) . '</div></fieldset>';
		};
		$pill = function ( $name, $value, $label, $on, $hint = '' ) {
			return '<label class="tjs-go__pill"><input type="radio" name="' . esc_attr( $name ) . '" value="' . esc_attr( $value ) . '"' . ( $on ? ' checked' : '' ) . ' data-label="' . esc_attr( $label ) . '"' . ( '' !== $hint ? ' data-hint="' . esc_attr( $hint ) . '"' : '' ) . '><span>' . esc_html( $label ) . '</span></label>';
		};

		echo '<div class="tjs-go" id="tjsGo" data-tjs-go="' . esc_attr( wp_json_encode( $data ) ) . '">';

		$in = '<div class="tjs-go__swatches">';
		foreach ( tjs_go_metals() as $k => $l ) {
			$in .= '<label class="tjs-go__sw tjs-go__sw--' . esc_attr( $k ) . '" title="' . esc_attr( $l ) . '"><input type="radio" name="tjs_go_metal" value="' . esc_attr( $k ) . '"' . checked( $def['metal'], $k, false ) . ' data-label="' . esc_attr( $l ) . '" data-hint="' . esc_attr( $hints['metal'][ $k ] ) . '"><span aria-hidden="true"></span><em class="screen-reader-text">' . esc_html( $l ) . '</em></label>';
		}
		$row( 'metal', 'Metal', tjs_go_karats()[18] . ' ' . tjs_go_metals()[ $def['metal'] ], $in . '</div>', true );

		$in = '<div class="tjs-go__pills">';
		foreach ( tjs_go_karats() as $k => $l ) {
			$in .= $pill( 'tjs_go_karat', $k, $l, 18 === $k, $hints['karat'][ $k ] );
		}
		$row( 'karat', 'Gold karat', '18K', $in . '</div>', true );

		if ( $a['d'] > 0 ) {
			$in = '<div class="tjs-go__pills tjs-go__pills--wide">';
			foreach ( array( 'natural' => 'Natural', 'lab' => 'Lab-grown' ) as $k => $l ) {
				$in .= $pill( 'tjs_go_origin', $k, $l, 'natural' === $k, $hints['origin'][ $k ] );
			}
			$row( 'origin', 'Diamond origin', 'Natural', $in . '</div>', true );

			$in = '<div class="tjs-go__shapes">';
			foreach ( tjs_go_shapes() as $s ) {
				$in .= '<label class="tjs-go__shape"><input type="radio" name="tjs_go_shape" value="' . esc_attr( $s ) . '"' . checked( $def['shape'], $s, false ) . ' data-label="' . esc_attr( $s ) . '"><span>' . $svg( $paths[ $s ] ) . '<em>' . esc_html( $s ) . '</em></span></label>';
			}
			$row( 'shape', 'Diamond shape', $def['shape'], $in . '</div>' );

			$in = '<div class="tjs-go__pills">';
			foreach ( $a['ct_opts'] as $o ) {
				$in .= $pill( 'tjs_go_ct', $o, $fmt_ct( $o ) . ' ct', abs( $o - $def['ct'] ) < 0.001 );
			}
			$in .= '</div>';
			if ( $data['solo'] ) {
				$in .= '<div class="tjs-go__cmp" data-tjs-go-cmp></div><p class="tjs-go__cmpnote">Stones drawn to scale against each other. The actual size depends on the cut.</p>';
			}
			$row( 'ct', 'Total diamond weight', $fmt_ct( $def['ct'] ) . ' ct', $in );

			if ( $a['ring'] ) {
				$in = '<div class="tjs-go__pills tjs-go__pills--wide">';
				foreach ( tjs_go_settings() as $s ) {
					$in .= $pill( 'tjs_go_setting', $s, $s, 'Standard' === $s, $hints['setting'][ $s ] );
				}
				$row( 'setting', 'Setting', 'Standard', $in . '</div>', true );
			}
		}

		echo '<div class="tjs-go__sum"><p><span>Your design</span><b data-tjs-go-sum></b></p><button type="button" class="tjs-go__copy" data-tjs-go-copy>Copy link to this design</button><input class="tjs-go__link" type="text" readonly hidden aria-label="Link to this design"></div>';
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
			}
		}
	}, 10, 3 );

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
.tjs-go__cmp text{font:12px "DM Sans",system-ui,sans-serif;fill:#5d6b67}
.tjs-go__cmp text.on{fill:#0b3f39;font-weight:700}
.tjs-go__cmpnote{margin:6px 0 0;font-size:12px;line-height:1.4;color:#5d6b67}
.tjs-go__sum{display:flex;flex-wrap:wrap;align-items:flex-end;justify-content:space-between;gap:8px 16px;padding:12px 14px;border:1px solid rgba(11,102,90,.18);border-radius:10px;background:#fff}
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
/* One main button: Order now. WhatsApp stays available as a quieter outline button; the old Buy now links skipped the picker. */
html body.single-product.tjs-go-page:not(.tjs-x):not(.tjs-y):not(.tjs-z) #tjsProductTrust a[href*="wa.me"]{background:transparent!important;color:#173B38!important;border:1px solid rgba(23,59,56,.4)!important;box-shadow:none!important}
html body.tjs-go-page .tjs-buy-now,html body.tjs-go-page .tjs-buy-now--inline{display:none!important}
html body.tjs-go-page .tjs-go-bar strong{display:flex;align-items:baseline;gap:4px;flex-wrap:wrap}
html body.tjs-go-page .tjs-go-bar strong .woocommerce-price-suffix{font-size:11px;font-weight:500}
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
var NAMES=['tjs_go_metal','tjs_go_karat','tjs_go_origin','tjs_go_ct','tjs_go_shape','tjs_go_setting','tjs_ring_size'];
var METAL={yellow:'Yellow',white:'White',rose:'Rose'};
var phone=window.matchMedia('(max-width:767px)');
function q(s,r){return (r||document).querySelector(s);}
function qa(s,r){return Array.prototype.slice.call((r||document).querySelectorAll(s));}
function f(k,o,ct){var r=D.r,dr=o==='lab'?r.labdia:r.dia;return (D.g*r.gold18*k/18+ct*dr+D.c*r.col+D.g*r.lab)*r.fx*r.mk;}
function inp(nm){return form.querySelector('[name="'+nm+'"]:checked')||form.querySelector('select[name="'+nm+'"]');}
function val(nm,def){var el=inp(nm);return el&&el.value!==''?el.value:def;}
function lab(nm){var el=inp(nm);if(!el)return '';if(el.tagName==='SELECT')return el.value?el.options[el.selectedIndex].text:'';return el.getAttribute('data-label')||el.value;}
function fct(x){return (+x).toFixed(2).replace(/\.?0+$/,'');}
function fmt(x){var p=x.toFixed(D.dec).split('.');p[0]=p[0].replace(/\B(?=(\d{3})+(?!\d))/g,D.ts);return p.join(D.ds);}
function numNode(el){var w=document.createTreeWalker(el,NodeFilter.SHOW_TEXT,null),n;while((n=w.nextNode())){if(/\d/.test(n.nodeValue))return n;}return null;}
function parse(s){return parseFloat(s.replace(new RegExp('\\'+D.ts,'g'),'').replace(D.ds,'.').replace(/[^\d.]/g,''));}
/* Scale a price shown on the page (in whatever currency it was rendered) by the change in the formula. */
function setAmt(el,ratio){var n=numNode(el);if(!n)return null;if(!el.getAttribute('data-tjs-base')){var b=parse(n.nodeValue);if(!(b>0))return null;el.setAttribute('data-tjs-base',b);}var v=+el.getAttribute('data-tjs-base')*ratio;n.nodeValue=n.nodeValue.replace(/[\d.,\u00a0\s]*\d/,fmt(v));return v;}
function topP(){return q('.elementor-widget-rtsb-product-price p.price')||q('.summary p.price')||q('.product p.price');}
/* Prefill from a shared design link. */
(function(){if(!window.URLSearchParams)return;var s=new URLSearchParams(location.search);NAMES.forEach(function(k){var v=s.get(k);if(v===null)return;qa('[name="'+k+'"]',form).forEach(function(el){if(el.tagName==='SELECT'){if(qa('option',el).some(function(o){return o.value===v;}))el.value=v;}else if(el.value===v)el.checked=true;});});})();
var h1=q('h1.product_title'),t0=h1?h1.textContent:'';
function title(k,metal,ct,shape){if(!h1)return;var t=t0;
 if(/\b(Yellow|White|Rose)\s+Gold\b/i.test(t))t=t.replace(/\b(Yellow|White|Rose)(\s+Gold)\b/i,METAL[metal]+'$2');else if(metal!=='yellow')t=t.replace(/\b(\d{1,2}K)\s+Gold\b/i,'$1 '+METAL[metal]+' Gold');
 t=t.replace(/\b(9|10|14|18|21|22|24)K\b/,k+'K');
 if(D.d>0){t=t.replace(new RegExp('\\b'+D.def.shape+'((?:-Cut)?\\s+Diamond)','i'),shape+'$1');t=t.replace(/(\d+(?:\.\d+)?)\s?ct\b/i,function(m,n){return Math.abs(parseFloat(n)-D.def.ct)<0.005?fct(ct)+' ct':m;});}
 if(h1.textContent!==t)h1.textContent=t;}
function link(){var p=NAMES.map(function(n){var v=val(n,'');return v!==''?n+'='+encodeURIComponent(v):'';}).filter(Boolean);return D.url+(D.url.indexOf('?')<0?'?':'&')+p.join('&');}
function lines(){var o=val('tjs_go_origin','natural'),L=['Metal: '+lab('tjs_go_karat')+' '+lab('tjs_go_metal')];
 if(D.d>0){L.push('Diamonds: '+fct(val('tjs_go_ct',D.def.ct))+' ct total, '+(o==='lab'?'lab-grown':'natural')+', '+val('tjs_go_shape',D.def.shape)+' shape');if(D.ring)L.push('Setting: '+val('tjs_go_setting','Standard'));}
 var rs=lab('tjs_ring_size');if(rs&&!/^Not sure/i.test(rs))L.push('Ring size: '+rs);else if(rs)L.push('Ring size: not sure yet, please help me choose');return L;}
function wa(price){var msg='Hello, I would like to order this piece as I designed it on your website:\n'+D.name+(D.sku?' (SKU '+D.sku+')':'')+'\n'+lines().join('\n')+(price?'\nPrice shown: '+price:'')+'\nDesign link: '+link()+'\nPlease confirm availability, the final price and the delivery time. I would also like a live video.';
 qa('a[href*="wa.me/"]').forEach(function(a){a.href=a.href.split('?')[0]+'?text='+encodeURIComponent(msg);});}
function cmp(){var c=q('[data-tjs-go-cmp]',box);if(!c)return;var opts=qa('input[name="tjs_go_ct"]',form),d=D.paths[val('tjs_go_shape',D.def.shape)]||D.paths.Round,max=0,S=58,G=14,x=0,P=[];
 opts.forEach(function(o){max=Math.max(max,+o.value);});
 opts.forEach(function(o){var s=S*Math.cbrt(+o.value/max),on=o.checked?' class="on"':'';P.push('<g'+on+' data-ct="'+o.value+'" transform="translate('+(x+(S-s)/2).toFixed(2)+' '+((S-s)/2).toFixed(2)+') scale('+(s/100).toFixed(4)+')"><path d="'+d+'" vector-effect="non-scaling-stroke"/></g><text'+on+' x="'+(x+S/2)+'" y="'+(S+18)+'" text-anchor="middle">'+fct(o.value)+' ct</text>');x+=S+G;});
 c.innerHTML='<svg viewBox="0 0 '+(x-G)+' '+(S+22)+'" role="img" aria-label="Size of each diamond weight, drawn to scale">'+P.join('')+'</svg>';}
function bar(){var a=q('.tjs-mobile-conversion');if(!a){a=document.createElement('aside');document.body.appendChild(a);}
 if(!a.hasAttribute('data-tjs-go')){a.setAttribute('data-tjs-go','1');a.className='tjs-mobile-conversion tjs-mobile-conversion--instant tjs-go-bar';a.setAttribute('aria-label','Your price');a.innerHTML='<div class="tjs-mobile-conversion__copy"><small>YOUR PRICE</small><strong data-tjs-go-bar></strong></div><a href="#tjsGo" role="button">ORDER NOW</a>';
  a.querySelector('a').addEventListener('click',function(e){e.preventDefault();order();});}
 return a;}
function order(){var rs=form.querySelector('select[name="tjs_ring_size"]');if(rs&&!rs.value){rs.scrollIntoView({behavior:'smooth',block:'center'});setTimeout(function(){rs.focus();if(rs.reportValidity)rs.reportValidity();},450);return;}
 var b=form.querySelector('.tjs-order-now');if(!b)return;if(form.requestSubmit)form.requestSubmit(b);else b.click();}
function upd(){
 var k=+val('tjs_go_karat',18),o=val('tjs_go_origin','natural'),ct=+val('tjs_go_ct',D.def.ct),m=val('tjs_go_metal',D.def.metal),sh=val('tjs_go_shape',D.def.shape);
 /* Same rounding as the cart: the price with the choices is rounded including VAT (prices are stored with VAT), then shown without it. */
 var r2=function(x){return Math.round(+(x*100).toPrecision(15))/100;},pit=D.pit&&D.vat>1,vi=r2(D.price+f(k,o,ct)-f(D.def.karat,D.def.origin,D.def.ct)+1e-9);
 var ex=pit?r2(vi/D.vat):vi,ex0=pit?r2(D.price/D.vat):D.price,inc=pit?vi:r2(vi*D.vat),ratio=ex/ex0;
 var tp=topP(),shown=null,priceText='';
 if(tp){var am=tp.querySelector('.woocommerce-Price-amount');if(am)shown=setAmt(am,ratio);priceText=tp.textContent.replace(/\s+/g,' ').replace(/(\d)([A-Z$])/,'$1 $2').trim();
  if(shown&&D.vat>1){var s=tp.parentNode.querySelector('.tjs-go-incl');if(!s){s=document.createElement('span');s.className='tjs-go-incl';tp.insertAdjacentElement('afterend',s);}
   var c=am.cloneNode(true);c.removeAttribute('data-tjs-base');var n=numNode(c);if(n)n.nodeValue=n.nodeValue.replace(/[\d.,\u00a0\s]*\d/,fmt(shown/ratio*inc/ex0));s.innerHTML='';s.appendChild(c);s.appendChild(document.createTextNode(' incl. '+Math.round((D.vat-1)*100)+'% VAT'));
   priceText+=' ('+s.textContent.replace(/\s+/g,' ').replace(/(\d)([A-Z$])/,'$1 $2').trim()+')';}}
 title(k,m,ct,sh);
 box.querySelectorAll('[data-tjs-go-label]').forEach(function(l){var nm=l.getAttribute('data-tjs-go-label');l.textContent=nm==='metal'?lab('tjs_go_karat')+' '+lab('tjs_go_metal'):lab('tjs_go_'+nm);});
 box.querySelectorAll('[data-tjs-go-hint]').forEach(function(h){var el=inp('tjs_go_'+h.getAttribute('data-tjs-go-hint'));h.textContent=el&&el.getAttribute('data-hint')||'';});
 box.querySelectorAll('.tjs-go__sw').forEach(function(s){s.classList.toggle('is-on',s.querySelector('input').checked);});
 var sum=[lab('tjs_go_karat')+' '+lab('tjs_go_metal')];
 if(D.d>0){sum.push(fct(ct)+' ct '+(D.solo?'':'total ')+(o==='lab'?'lab-grown ':'natural ')+sh+(D.solo?' diamond':' diamonds'));if(D.ring)sum.push(val('tjs_go_setting','Standard')+' setting');}
 var rs=lab('tjs_ring_size');if(rs&&!/^Not sure/i.test(rs))sum.push('Ring size '+rs);
 var sb=q('[data-tjs-go-sum]',box);if(sb)sb.textContent=sum.join(' · ');
 cmp();
 var b=bar(),bs=b.querySelector('[data-tjs-go-bar]');if(bs&&tp)bs.innerHTML=tp.innerHTML;
 wa(priceText);
}
function fold(){var on=phone.matches;box.classList.toggle('is-fold',on);qa('.tjs-go__row',box).forEach(function(r){if(!on)r.classList.add('is-open');else if(!r.hasAttribute('data-fold')){r.setAttribute('data-fold','1');r.classList.remove('is-open');}q('.tjs-go__head',r).setAttribute('aria-expanded',r.classList.contains('is-open')?'true':'false');});}
box.addEventListener('click',function(e){var h=e.target.closest('.tjs-go__head');if(h){if(!box.classList.contains('is-fold'))return;var r=h.closest('.tjs-go__row'),open=!r.classList.contains('is-open');qa('.tjs-go__row',box).forEach(function(x){x.classList.toggle('is-open',x===r&&open);q('.tjs-go__head',x).setAttribute('aria-expanded',x===r&&open?'true':'false');});return;}
 var g=e.target.closest('[data-tjs-go-cmp] g[data-ct]');if(g){var i=form.querySelector('input[name="tjs_go_ct"][value="'+g.getAttribute('data-ct')+'"]');if(i){i.checked=true;upd();}return;}
 var cp=e.target.closest('[data-tjs-go-copy]');if(cp){var u=link(),fi=q('.tjs-go__link',box);var shown=function(){fi.hidden=false;fi.value=u;fi.focus();fi.select();};
  if(navigator.clipboard&&navigator.clipboard.writeText){navigator.clipboard.writeText(u).then(function(){cp.textContent='Link copied';setTimeout(function(){cp.textContent='Copy link to this design';},2500);},shown);}else shown();}});
form.addEventListener('change',upd);
if(phone.addEventListener)phone.addEventListener('change',fold);
fold();upd();
window.addEventListener('load',upd);[1600,3200].forEach(function(t){setTimeout(upd,t);});
})();
</script>
		<?php
	}, 30 );
}
