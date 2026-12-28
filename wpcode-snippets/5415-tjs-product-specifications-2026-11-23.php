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
		$shape = $names( 'pa_diamond-shape' );
		if ( $shape ) {
			$rows['Diamond shape'] = implode( ', ', $shape );
		}
		$origin = $names( 'pa_diamond-origin' );
		/* 24 Dec 2026 (owner: the specifications must say lab-grown or natural). Pieces with no recorded origin are made with either, as the customer chooses. */
		if ( count( $origin ) > 1 ) {
			$rows['Diamonds'] = 'Natural or Lab-Grown (your choice)';
		} elseif ( $origin ) {
			$rows['Diamonds'] = implode( ', ', $origin );
		} elseif ( ! has_term( 73, 'product_cat', $id ) && preg_match( '/diamond/i', $product->get_name() . ' ' . $text ) ) {
			$rows['Diamonds'] = 'Natural or Lab-Grown (your choice)';
		}
		/* 16 Dec (owner: "Yes, fix them"): the label follows the description, so coloured stones are not shown as diamond weight. */
		$tw = $line( 'total\s+diamond\s+weight' );
		$sw = $tw ? '' : $line( 'total\s+stone\s+weight' );
		if ( ! $tw && ! $sw ) {
			$tw = $line( 'diamond\s+weight' );
		}
		if ( $tw ) {
			$rows['Total diamond weight'] = $tw;
		} elseif ( $sw ) {
			$rows['Total stone weight'] = $sw;
		} elseif ( preg_match( '/\b([0-9]+(?:\.[0-9]+)?)\s*ct\b/i', $product->get_name(), $nm ) && false !== stripos( $product->get_name(), 'diamond' ) ) {
			$rows['Diamond weight'] = $nm[1] . ' ct';
		}
		$dc = $line( '(?:total\s+)?diamond\s+count' );
		if ( $dc ) {
			$rows['Diamond count'] = $dc;
		}
		$cs = $line( '(?:centre|center|main)\s+stone' );
		if ( $cs ) {
			$rows['Centre stone'] = $cs;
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
