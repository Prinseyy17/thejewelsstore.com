/**
 * TJS Product Specifications — 2026-11-23 (WPCode PHP snippet, location: Run Everywhere).
 * Owner (redesign plan, product pages): "Table near the top". Prints a Specifications table in the product details column,
 * just above the SKU/share area (Elementor product template 434, widget d71378e), built from data already in the store:
 *  - attributes added on 23 Nov: Gold purity (pa_gold-purity), Metal colour (pa_metal-colour), Diamond shape
 *    (pa_diamond-shape), Diamond origin (pa_diamond-origin);
 *  - labelled lines in the product description: Gold weight, Total diamond/stone weight, (Total) diamond count,
 *    Centre/Main stone, Certification / Certificate no.;
 *  - the SKU.
 * Rows without data are left out; the table needs at least two rows. Internal lines (Guide price, Job number) are never shown.
 * Server-rendered (no layout jump). Adds body class "tjs-has-specs" (CSS in snippet 5391 then hides the old SKU line and the
 * lower "Piece details" box).
 * Mode TJS_SPECS_MODE: 'test' = admins with ?tjs_specs=1 only; 'live' = everyone. ?tjs_nospecs=1 skips it. Undo: deactivate.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
if ( ! defined( 'TJS_SPECS_MODE' ) ) {
	define( 'TJS_SPECS_MODE', 'live' ); /* live since 23 Nov after admin tests */
}

if ( ! function_exists( 'tjs_specs_enabled' ) ) {
	function tjs_specs_enabled() {
		if ( is_admin() || isset( $_GET['tjs_nospecs'] ) ) {
			return false;
		}
		if ( 'live' === TJS_SPECS_MODE ) {
			return true;
		}
		return isset( $_GET['tjs_specs'] ) && current_user_can( 'manage_options' );
	}

	function tjs_specs_rows( $product ) {
		$id    = $product->get_id();
		$names = function ( $tax ) use ( $id ) {
			$t = wc_get_product_terms( $id, $tax, array( 'fields' => 'names' ) );
			return is_wp_error( $t ) ? array() : array_values( array_filter( $t ) );
		};
		$text = (string) $product->get_description();
		$text = preg_replace( '#<\s*(br|/p|/li|/div|/h[1-6])\b[^>]*>#i', "\n", $text );
		$text = html_entity_decode( wp_strip_all_tags( $text ), ENT_QUOTES, get_bloginfo( 'charset' ) );
		$line = function ( $re ) use ( $text ) {
			if ( preg_match( '/^[\s\x{2022}\x{2013}\x{2014}\-*]*' . $re . '\s*:\s*(.+?)\s*$/imu', $text, $m ) ) {
				$v = rtrim( trim( $m[1] ), '.' );
				return ( '' !== $v && mb_strlen( $v ) <= 90 ) ? $v : '';
			}
			return '';
		};
		$rows   = array();
		$purity = $names( 'pa_gold-purity' );
		$colour = $names( 'pa_metal-colour' );
		if ( $purity || $colour ) {
			$metal = trim( implode( ' / ', $purity ) . ' ' . ( $colour ? implode( ' / ', $colour ) : 'gold' ) );
			$rows['Metal'] = $metal;
		}
		$gw = $line( '(?:gold|gross|net)\s+weight' );
		if ( $gw ) {
			/* 24 Dec 2026 (owner: an approximate weight for everything, nothing per karat). */
			$rows['Gold weight'] = preg_match( '/\d+(?:\.\d+)?/', $gw, $gn ) ? 'Approx. ' . $gn[0] . ' g' : preg_replace( '/\s*grams?\b/i', ' g', $gw );
		}
		$mw = $gw ? '' : $line( 'metal\s+weight' );
		if ( $mw && preg_match( '/\d+(?:\.\d+)?/', $mw, $mn ) ) {
			$rows['Metal weight'] = 'Approx. ' . $mn[0] . ' g';
		}
		/* 30 Dec 2026 (owner: pendants are sold without a chain) */
		if ( function_exists( 'tjs_go_is_pendant' ) && tjs_go_is_pendant( $id ) ) {
			$rows['Chain'] = function_exists( 'tjs_go_chain_incl' ) && tjs_go_chain_incl( $product ) ? 'Included, 16 or 18 inch' : 'Pendant only (16 or 18 inch chain can be added)';
		} elseif ( has_term( 39, 'product_cat', $id ) && false !== stripos( get_the_title( $id ), 'pendant necklace' ) ) {
			/* 31 Dec 2026: a pendant necklace is one finished piece, so no chain is chosen or added. */
			$rows['Chain'] = 'Included, the necklace comes on its own chain';
		}
		$shape = $names( 'pa_diamond-shape' );
		if ( $shape ) {
			$rows['Diamond shape'] = implode( ', ', $shape );
		}
		$origin = $names( 'pa_diamond-origin' );
		/* 28 Dec 2026 (owner: "put all of it as Lab-Grown, put Natural Diamonds Per Request"). Only a piece recorded as natural alone says so. */
		$lab = 'Lab-Grown (Natural Diamonds Per Request)';
		if ( $origin ) {
			$rows['Diamonds'] = preg_grep( '/lab/i', $origin ) ? $lab : implode( ', ', $origin );
		} elseif ( ! has_term( 73, 'product_cat', $id ) && preg_match( '/diamond/i', $product->get_name() . ' ' . $text ) ) {
			$rows['Diamonds'] = $lab;
		}
		/* 30 Dec 2026 (owner: "Don't mention the diamond carats anymore"): the table says which stones are in the design and how many, never their weight. */
		/* Later that day (owner: "put the approx diamond pieces in the specifications"): every stone line of the description, with its approximate number of pieces. */
		$dn = array();
		$sl = array();
		if ( preg_match_all( '/^[\s\x{2022}\x{2013}\x{2014}\-*]*([^:\n]{3,40}?)\s*:\s*(.+?)\s*$/imu', $text, $sm, PREG_SET_ORDER ) ) {
			foreach ( $sm as $m ) {
				if ( ! preg_match( '/diamond|stone|pearl|onyx|ruby|rubies|sapphire|tanzanite|garnet|accent/i', $m[1] ) || preg_match( '/count|weight|^total|^(?:diamond|stone)s?\s+(?:shapes?|cuts?|origin|type|quality|colou?r|clarity)/i', $m[1] ) ) {
					continue;
				}
				$v = trim( preg_replace( '/,?\s*\b\d+(?:\.\d+)?\s*-?(?:ct|carats?)\b(?:\s+total)?/i', '', $m[2] ), " ,.\t" );
				$v = preg_replace( '/\bpcs\b/i', 'pieces', $v );
				if ( '' === $v || mb_strlen( $v ) > 90 ) {
					continue;
				}
				if ( preg_match( '/\b(\d+)\s+(?:round\s+)?(?:pieces?|stones?|diamonds?)\b/i', $v, $n ) ) {
					$dn[] = (int) $n[1];
					if ( (int) $n[1] > 6 ) { /* a handful of stones is an exact number */
						$v = preg_replace( '/\b' . $n[1] . '\b/', 'approx. ' . $n[1], $v, 1 );
					}
				}
				$sl[ preg_match( '/^diamonds?$/i', $m[1] ) ? 'Diamond details' : ucfirst( $m[1] ) ] = ucfirst( $v );
			}
		}
		$rows += $sl;
		$dc = $line( '(?:total\s+)?diamond\s+count' );
		$dc = $dc ? $dc : $line( 'total\s+diamonds' );
		if ( $dc && preg_match( '/\d+/', $dc, $n ) && ! in_array( (int) $n[0], $dn, true ) ) {
			$rows['Total diamonds'] = ( (int) $n[0] > 6 ? 'Approx. ' : '' ) . $n[0] . ( 1 === (int) $n[0] ? ' piece' : ' pieces' );
		}
		$sc = $dc ? '' : $line( 'total\s+stones' );
		if ( $sc && preg_match( '/\d+/', $sc, $n ) && ! in_array( (int) $n[0], $dn, true ) ) {
			$rows['Total stones'] = ( (int) $n[0] > 6 ? 'Approx. ' : '' ) . $n[0] . ( 1 === (int) $n[0] ? ' piece' : ' pieces' );
		}
		if ( false !== stripos( $text, 'picture is an illustration' ) ) {
			$rows['Picture'] = 'Illustration of the design; small details may differ';
		}
		$cert = $line( '(?:certification|certificates?(?:\s+(?:nos?\.?|numbers?|references?))?)' );
		if ( $cert && preg_match( '/\d{5,}/', $cert ) ) {
			$rows[ preg_match_all( '/\d{5,}/', $cert ) > 1 ? 'Certificate nos.' : 'Certificate no.' ] = $cert;
		} else {
			/* 24 Dec 2026 (owner: "Certifications just say Certified"; every piece comes with a certificate; never in the title). */
			$rows['Certification'] = 'Certified';
		}
		if ( $product->get_sku() ) {
			$rows['SKU'] = $product->get_sku();
		}
		return $rows;
	}

	function tjs_specs_html( $product ) {
		$rows = tjs_specs_rows( $product );
		if ( count( $rows ) < 2 ) {
			return '';
		}
		$h = '<section class="tjs-specs" aria-labelledby="tjsSpecsTitle"><h2 id="tjsSpecsTitle" class="tjs-specs__title">Specifications</h2><dl class="tjs-specs__list">';
		foreach ( $rows as $k => $v ) {
			$h .= '<div class="tjs-specs__row"><dt>' . esc_html( $k ) . '</dt><dd>' . esc_html( $v ) . '</dd></div>';
		}
		return $h . '</dl></section>';
	}
}

/* 30 Dec 2026 (owner: "Take this off now"): no Description section under the product; what customers need is in the Specifications. The text itself stays on the
   product (staff, Google). When no other tab is left, its empty band is hidden too. */
add_filter( 'woocommerce_product_tabs', function ( $tabs ) {
	unset( $tabs['description'] );
	return $tabs;
}, 9999 );
add_action( 'wp_head', function () {
	if ( function_exists( 'is_product' ) && is_product() ) {
		echo '<style id="tjs-no-desc">body.single-product .elementor-element-74aa08d:not(:has(.woocommerce-tabs li)){display:none!important}</style>';
	}
}, 99 );

add_filter( 'body_class', function ( $classes ) {
	if ( function_exists( 'is_product' ) && is_product() && tjs_specs_enabled() ) {
		$p = wc_get_product( get_queried_object_id() );
		if ( $p && count( tjs_specs_rows( $p ) ) >= 2 ) {
			$classes[] = 'tjs-has-specs';
		}
	}
	return $classes;
} );

add_action( 'template_redirect', function () {
	if ( ! function_exists( 'is_product' ) || ! is_product() || ! tjs_specs_enabled() ) {
		return;
	}
	$pid = get_queried_object_id();
	ob_start( function ( $html ) use ( $pid ) {
		if ( false !== strpos( $html, 'class="tjs-specs"' ) ) {
			return $html;
		}
		$product = wc_get_product( $pid );
		if ( ! $product ) {
			return $html;
		}
		$table = tjs_specs_html( $product );
		if ( '' === $table ) {
			return $html;
		}
		/* Price-on-request pieces (quote form from snippet 5384 follows the add-to-cart widget): table goes before that widget,
		   so it sits above the form. Other pieces: before the SKU/meta widget; fall back to after the short description. */
		if ( function_exists( 'tjs_quote_applies' ) && tjs_quote_applies( $pid ) && preg_match( '#<div class="elementor-element elementor-element-[0-9a-f]+ [^"]*\belementor-widget-rtsb-product-add-to-cart\b#', $html, $m, PREG_OFFSET_CAPTURE ) ) {
			return substr_replace( $html, $table, $m[0][1], 0 );
		}
		if ( preg_match( '#<div class="elementor-element elementor-element-d71378e\b#', $html, $m, PREG_OFFSET_CAPTURE ) ) {
			return substr_replace( $html, $table, $m[0][1], 0 );
		}
		if ( preg_match( '#<div class="rtsb-short-description[^"]*"[^>]*>.*?</div>#s', $html, $m, PREG_OFFSET_CAPTURE ) ) {
			$at = $m[0][1] + strlen( $m[0][0] );
			return substr_replace( $html, $table, $at, 0 );
		}
		return $html;
	} );
}, 20 );

/* 24 Dec 2026 (owner: the product page always links to the Terms & Conditions; weights are approximate, not per karat).
   Pieces ordered online: under the order buttons. Price-on-request pieces: under the quote form. */
if ( ! function_exists( 'tjs_terms_line' ) ) {
	function tjs_terms_line() {
		return '<p class="tjs-tc">Please read our <a href="' . esc_url( home_url( '/terms-conditions/' ) ) . '">Terms &amp; Conditions</a> before ordering.</p>';
	}
}
add_action( 'woocommerce_after_add_to_cart_form', function () {
	if ( function_exists( 'is_product' ) && is_product() ) {
		echo tjs_terms_line(); // phpcs:ignore
	}
}, 20 );
add_action( 'template_redirect', function () {
	if ( ! function_exists( 'is_product' ) || ! is_product() ) {
		return;
	}
	ob_start( function ( $html ) {
		$h = preg_replace( '#(gold\s+weight\s*:?\s*(?:</strong>)?\s*)(\d+(?:\.\d+)?)\s*(?:grams?|g)\b(?:\s+in\s+\d+K;\s*a\s+little\s+more\s+in\s+\d+K)?#i', '$1approx. $2 g', $html );
		$html = is_string( $h ) ? $h : $html;
		if ( false === strpos( $html, 'class="tjs-tc"' ) && preg_match( '#<div class="elementor-element elementor-element-d71378e\b#', $html, $m, PREG_OFFSET_CAPTURE ) ) {
			$html = substr_replace( $html, tjs_terms_line(), $m[0][1], 0 );
		}
		return $html;
	} );
}, 21 );

add_action( 'wp_head', function () {
	if ( ! function_exists( 'is_product' ) || ! is_product() || ! tjs_specs_enabled() ) {
		return;
	}
	echo '<style id="tjs-specs-css">'
		. 'html body .tjs-specs{margin:18px 0 6px;padding:18px 20px 8px;background:#fff;border:1px solid #ECE3D2;border-radius:16px}'
		. 'html body .tjs-specs__title{margin:0 0 8px!important;font-family:"DM Sans",system-ui,sans-serif!important;font-size:12px!important;font-weight:700!important;letter-spacing:.14em!important;text-transform:uppercase;color:#7A5A1C!important}'
		. '@media (max-width:1023px){body.single-product .elementor-434 .elementor-element-5d184aa>.tjs-tc{order:5}}'
		. 'html body .tjs-tc{margin:14px 0 6px!important;font-size:14px;line-height:1.5;color:#45605B}html body .tjs-tc a{color:#0B574C!important;font-weight:600;text-decoration:underline!important;text-underline-offset:3px}'
		. 'html body .tjs-specs__list{margin:0;padding:0}'
		. 'html body .tjs-specs__row{display:grid;grid-template-columns:minmax(120px,40%) 1fr;gap:12px;padding:10px 0;border-top:1px solid #F1EADB}'
		. 'html body .tjs-specs__row:first-child{border-top:0}'
		. 'html body .tjs-specs dt{margin:0;font-size:14px;color:#45605B;font-weight:500}'
		. 'html body .tjs-specs dd{margin:0;font-size:15px;color:#173B38;font-weight:600;overflow-wrap:anywhere}'
		. '@media (max-width:767px){html body .tjs-specs{padding:14px 16px 6px}html body .tjs-specs__row{grid-template-columns:42% 1fr}}'
		. '</style>' . "\n";
}, 50 );
