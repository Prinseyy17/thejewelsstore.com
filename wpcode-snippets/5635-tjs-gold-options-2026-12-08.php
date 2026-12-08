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

	/* ---------- Product page: picker ---------- */
	add_action( 'woocommerce_before_add_to_cart_quantity', function () {
		global $product;
		$a = tjs_go_applies( $product );
		if ( ! $a ) {
			return;
		}
		$def   = tjs_go_defaults( $a );
		$r     = tjs_go_rates();
		$shown = wc_get_price_to_display( $product );
		$data  = array(
			'g' => $a['g'], 'd' => $a['d'], 'c' => $a['c'], 'price' => $a['price'], 'r' => $r, 'def' => $def,
			'dec' => wc_get_price_decimals(), 'ds' => wc_get_price_decimal_separator(), 'ts' => wc_get_price_thousand_separator(),
		);
		$fmt_ct = function ( $x ) {
			return rtrim( rtrim( number_format( $x, 2, '.', '' ), '0' ), '.' );
		};
		echo '<div class="tjs-go" id="tjsGo" data-tjs-go="' . esc_attr( wp_json_encode( $data ) ) . '">';

		echo '<fieldset class="tjs-go__row"><legend>Metal: <span data-tjs-go-label="metal">' . esc_html( tjs_go_karats()[18] . ' ' . tjs_go_metals()[ $def['metal'] ] ) . '</span></legend><div class="tjs-go__swatches">';
		foreach ( tjs_go_metals() as $k => $l ) {
			echo '<label class="tjs-go__sw tjs-go__sw--' . esc_attr( $k ) . '" title="' . esc_attr( $l ) . '"><input type="radio" name="tjs_go_metal" value="' . esc_attr( $k ) . '"' . checked( $def['metal'], $k, false ) . ' data-label="' . esc_attr( $l ) . '"><span aria-hidden="true"></span><em class="screen-reader-text">' . esc_html( $l ) . '</em></label>';
		}
		echo '</div></fieldset>';

		echo '<fieldset class="tjs-go__row"><legend>Gold karat: <span data-tjs-go-label="karat">18K</span></legend><div class="tjs-go__pills">';
		foreach ( tjs_go_karats() as $k => $l ) {
			echo '<label class="tjs-go__pill"><input type="radio" name="tjs_go_karat" value="' . esc_attr( $k ) . '"' . checked( 18, $k, false ) . ' data-label="' . esc_attr( $l ) . '"><span>' . esc_html( $l ) . '</span></label>';
		}
		echo '</div></fieldset>';

		if ( $a['d'] > 0 ) {
			echo '<fieldset class="tjs-go__row"><legend>Diamond origin: <span data-tjs-go-label="origin">Natural</span></legend><div class="tjs-go__pills tjs-go__pills--wide">';
			foreach ( array( 'natural' => 'Natural', 'lab' => 'Lab-grown' ) as $k => $l ) {
				echo '<label class="tjs-go__pill"><input type="radio" name="tjs_go_origin" value="' . esc_attr( $k ) . '"' . checked( 'natural', $k, false ) . ' data-label="' . esc_attr( $l ) . '"><span>' . esc_html( $l ) . '</span></label>';
			}
			echo '</div></fieldset>';

			echo '<fieldset class="tjs-go__row"><legend>Total diamond weight: <span data-tjs-go-label="ct">' . esc_html( $fmt_ct( $def['ct'] ) ) . ' ct</span></legend><div class="tjs-go__pills">';
			foreach ( $a['ct_opts'] as $o ) {
				echo '<label class="tjs-go__pill"><input type="radio" name="tjs_go_ct" value="' . esc_attr( $o ) . '"' . checked( abs( $o - $def['ct'] ) < 0.001, true, false ) . ' data-label="' . esc_attr( $fmt_ct( $o ) . ' ct' ) . '"><span>' . esc_html( $fmt_ct( $o ) ) . ' ct</span></label>';
			}
			echo '</div></fieldset>';

			echo '<div class="tjs-go__selects"><label class="tjs-go__sel"><span>Diamond shape</span><select name="tjs_go_shape">';
			foreach ( tjs_go_shapes() as $s ) {
				echo '<option value="' . esc_attr( $s ) . '"' . selected( $def['shape'], $s, false ) . '>' . esc_html( $s ) . '</option>';
			}
			echo '</select></label>';
			if ( $a['ring'] ) {
				echo '<label class="tjs-go__sel"><span>Setting</span><select name="tjs_go_setting">';
				foreach ( tjs_go_settings() as $s ) {
					echo '<option value="' . esc_attr( $s ) . '">' . esc_html( $s ) . '</option>';
				}
				echo '</select></label>';
			}
			echo '</div>';
		}

		echo '<p class="tjs-go__price">Your price: <strong data-tjs-go-price>' . wp_kses_post( wc_price( $shown ) ) . '</strong>' . ( wc_tax_enabled() && 'excl' === get_option( 'woocommerce_tax_display_shop' ) ? ' <small>+ VAT</small>' : '' ) . '</p>';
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
.tjs-go{display:grid;gap:16px;margin:4px 0 18px;padding:18px 0 4px;border-top:1px solid rgba(11,102,90,.14);width:100%;flex:1 1 100%;font-family:"DM Sans",Manrope,system-ui,sans-serif;color:#13201e}
.tjs-go fieldset{border:0;margin:0;padding:0;min-width:0}
.tjs-go legend{padding:0;margin:0 0 9px;font-size:14px;font-weight:600;color:#13201e}
.tjs-go legend span{font-weight:400;color:#4f5f5b}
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
.tjs-go__pill:hover span{border-color:#9fb6b0}
.tjs-go__pill input:checked+span{border-color:#0b665a;background:#fff;box-shadow:inset 0 0 0 1px #0b665a;color:#0b3f39;font-weight:600}
.tjs-go__pill input:focus-visible+span{outline:2px solid #b8873c;outline-offset:2px}
.tjs-go__selects{display:grid;grid-template-columns:repeat(auto-fit,minmax(150px,1fr));gap:12px}
.tjs-go__sel{display:grid;gap:6px;font-size:14px;font-weight:600}
.tjs-go__sel select{min-height:44px;border:1px solid #d6dedb;border-radius:8px;padding:0 12px;background:#fff;font:400 14px/1.2 inherit;color:#13201e}
.tjs-go__price{margin:2px 0 0;font-size:15px;color:#26332f}
.tjs-go__price strong{font-size:20px;color:#0b3f39}
.tjs-go__note{margin:-8px 0 0;font-size:13px;color:#5d6b67}
form.cart .tjs-order-now{background:linear-gradient(100deg,#F8E29A 0%,#EDBE45 48%,#F7DC84 100%)!important;border:1px solid #E9C25A!important;color:#173B38!important;font-weight:800!important;letter-spacing:.06em;text-transform:uppercase}
form.cart .tjs-order-now:hover{filter:brightness(.97)}
@media (max-width:767px){form.cart .tjs-order-now{width:100%;margin-top:10px!important;margin-left:0!important}}
</style>
<script id="tjs-go-js">
(function(){
var box=document.getElementById('tjsGo');if(!box)return;
var D;try{D=JSON.parse(box.getAttribute('data-tjs-go'));}catch(e){return;}
var form=box.closest('form');if(!form)return;
var out=box.querySelector('[data-tjs-go-price]');
var amt=out&&out.querySelector('bdi')||out;
var walker=document.createTreeWalker(amt,NodeFilter.SHOW_TEXT,null),num=null,n;
while((n=walker.nextNode())){if(/\d/.test(n.nodeValue)){num=n;break;}}
var base=num?parseFloat(num.nodeValue.replace(new RegExp('\\'+D.ts,'g'),'').replace(D.ds,'.').replace(/[^\d.]/g,'')):0;
function f(k,o,ct){var r=D.r,dr=o==='lab'?r.labdia:r.dia;return (D.g*r.gold18*k/18+ct*dr+D.c*r.col+D.g*r.lab)*r.fx*r.mk;}
function val(nm,def){var el=form.querySelector('[name="'+nm+'"]:checked')||form.querySelector('select[name="'+nm+'"]');return el?el.value:def;}
function fmt(x){var p=x.toFixed(D.dec).split('.');p[0]=p[0].replace(/\B(?=(\d{3})+(?!\d))/g,D.ts);return p.join(D.ds);}
function upd(){
 var k=+val('tjs_go_karat',18),o=val('tjs_go_origin','natural'),ct=+val('tjs_go_ct',D.def.ct);
 var price=D.price+f(k,o,ct)-f(D.def.karat,D.def.origin,D.def.ct);
 if(num&&base>0)num.nodeValue=num.nodeValue.replace(/[\d.,\u00a0\s]*\d/,fmt(base*price/D.price));
 box.querySelectorAll('[data-tjs-go-label]').forEach(function(l){var nm=l.getAttribute('data-tjs-go-label');var el=form.querySelector('[name="tjs_go_'+nm+'"]:checked');if(!el)return;
  if(nm==='metal'){var kk=form.querySelector('[name="tjs_go_karat"]:checked');l.textContent=(kk?kk.getAttribute('data-label')+' ':'')+el.getAttribute('data-label');}else l.textContent=el.getAttribute('data-label');
  if(nm==='karat'){var m=box.querySelector('[data-tjs-go-label="metal"]'),mm=form.querySelector('[name="tjs_go_metal"]:checked');if(m&&mm)m.textContent=el.getAttribute('data-label')+' '+mm.getAttribute('data-label');}});
 box.querySelectorAll('.tjs-go__sw').forEach(function(s){s.classList.toggle('is-on',s.querySelector('input').checked);});
}
box.addEventListener('change',upd);upd();
})();
</script>
		<?php
	}, 30 );
}
