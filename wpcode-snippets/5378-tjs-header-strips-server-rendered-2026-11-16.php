/**
 * TJS Header Strips, server-rendered — 2026-11-16 (WPCode PHP snippet, Run Everywhere).
 * Owner's choice (16 Nov): keep the "FREE UAE DELIVERY · SECURE PAYMENTS · …" strip under the header on phones.
 * Before: three scripts added and removed two strips after the page had rendered — the body-box "Buying Experience"
 * script (addDeliveryPromise → #tjsDeliveryPromise after the header), snippet 4891 (applyLayout → .tjs-announcement
 * above the header) and the footer "__tjsUtilityPatch2" (removed the delivery strip whenever the announcement existed,
 * and relabelled the announcement). Each insertion/removal moved the page (layout shift), and the end result depended
 * on which script finished first (slow phones lost the strip).
 * Now both strips are printed in their final form, in the same places the scripts put them; each script sees them and
 * does nothing. CSS (unchanged) decides which one shows at each width:
 *   home: announcement on phone/desktop, announcement + delivery strip at tablet width;
 *   other pages: delivery strip on phone/tablet, announcement on desktop.
 * The delivery strip is not printed on the WooCommerce checkout (the scripts skip it there too).
 * ?tjs_nostrip=1 skips this (testing). Undo: deactivate this snippet.
 */
if ( ! defined( 'TJS_STRIP_PATHS' ) ) {
	define( 'TJS_STRIP_PATHS', serialize( null ) ); /* 2026-11-16: all pages (tested first on / and /shop/). */
}

/* v5 (2026-11-17): product trust block printed in place. The site script mountTrustTools (global footer box) inserted
   #tjsProductTrust after the price widget only once the price had become visible (after ShopBuilder's reveal), about
   4-9 s into a load, which pushed add-to-cart ~350 px down (desktop layout shift ~0.06). The same first version is
   printed here right after the price widget, with the same WhatsApp text (title from .product_title, SKU from .sku,
   encoded like encodeURIComponent). mountTrustTools sees it and skips its insert; the certificate, quote-only and
   concierge scripts adjust it exactly as before. ?tjs_notrust=1 disables it. */
if ( ! function_exists( 'tjs_strips_add_product_trust' ) ) {
	function tjs_strips_add_product_trust( $html ) {
		if ( ! preg_match( '#<div class="elementor-element elementor-element-[0-9a-f]+ [^"]*\belementor-widget-rtsb-product-price\b[^"]*"#', $html, $m, PREG_OFFSET_CAPTURE ) ) {
			return $html;
		}
		if ( ! preg_match_all( '#<(/?)div\b#i', $html, $tags, PREG_SET_ORDER | PREG_OFFSET_CAPTURE, $m[0][1] ) ) {
			return $html;
		}
		$depth = 0;
		$end   = false;
		foreach ( $tags as $t ) {
			$depth += ( '/' === $t[1][0] ) ? -1 : 1;
			if ( 0 === $depth ) {
				$end = strpos( $html, '>', $t[0][1] );
				break;
			}
		}
		if ( false === $end ) {
			return $html;
		}
		$text = function ( $pattern ) use ( $html ) {
			return preg_match( $pattern, $html, $x ) ? trim( html_entity_decode( wp_strip_all_tags( $x[1] ), ENT_QUOTES, 'UTF-8' ) ) : '';
		};
		$title = $text( '#<[a-z0-9]+\b[^>]*\bclass="(?:[^"]*\s)?product_title(?:\s[^"]*)?"[^>]*>(.*?)</[a-z0-9]+>#is' );
		$sku   = $text( '#<[a-z0-9]+\b[^>]*\bclass="(?:[^"]*\s)?sku(?:\s[^"]*)?"[^>]*>(.*?)</[a-z0-9]+>#is' );
		if ( '' === $title ) {
			return $html;
		}
		$msg  = 'Hello, I would like to ask about ' . $title . ( '' !== $sku ? ' (SKU ' . $sku . ')' : '' ) . '.';
		$href = 'https://wa.me/971506513677?text=' . strtr( rawurlencode( $msg ), array( '%21' => '!', '%2A' => '*', '%27' => "'", '%28' => '(', '%29' => ')' ) );
		$box  = '<div id="tjsProductTrust" class="tjs-product-trust"><div class="tjs-trust-grid"><div><b>FINE JEWELLERY</b><span>Materials listed transparently</span></div><div><b>VERIFIED DETAILS</b><span>Specifications listed in full</span></div><div><b>FREE UAE DELIVERY</b><span>Tracked and carefully packed</span></div><div><b>SHOP SECURELY</b><span>Protected payment checkout</span></div></div><div class="tjs-product-tools"><button type="button" class="tjs-tool-button" data-tjs-size>FIND YOUR SIZE</button><a class="tjs-tool-button tjs-whatsapp-button" target="_blank" rel="noopener" href="' . esc_attr( $href ) . '">ASK ABOUT THIS PIECE</a><button type="button" class="tjs-tool-button tjs-remind-button" data-tjs-remind>SAVE TO WISHLIST &amp; ENABLE REMINDER</button></div></div>';
		return substr_replace( $html, $box, $end + 1, 0 );
	}
}

add_action( 'template_redirect', function () {
	if ( is_admin() || is_feed() || is_embed() || is_customize_preview() || isset( $_GET['elementor-preview'] ) || isset( $_GET['tjs_nostrip'] ) || ( defined( 'REST_REQUEST' ) && REST_REQUEST ) ) {
		return;
	}
	$paths = unserialize( TJS_STRIP_PATHS );
	if ( is_array( $paths ) ) {
		$path = trailingslashit( (string) wp_parse_url( isset( $_SERVER['REQUEST_URI'] ) ? wp_unslash( $_SERVER['REQUEST_URI'] ) : '', PHP_URL_PATH ) );
		if ( ! in_array( $path, $paths, true ) ) {
			return;
		}
	}
	ob_start( function ( $html ) {
		$start = stripos( $html, '<header id="masthead"' );
		if ( false === $start ) {
			return $html;
		}
		if ( false === strpos( $html, 'class="tjs-announcement"' ) ) {
			$ann  = '<div class="tjs-announcement" aria-label="Shopping promises"><span>Free UAE delivery</span><span>Secure payments</span><span>Returns &amp; exchanges</span></div>';
			$html = substr_replace( $html, $ann, $start, 0 );
			$start += strlen( $ann );
		}
		$checkout = (bool) preg_match( '#<body\b[^>]*\bclass="[^"]*\bwoocommerce-checkout\b#i', $html );
		$end      = strpos( $html, '</header><!-- #masthead -->', $start );
		if ( ! $checkout && false !== $end && false === strpos( $html, 'id="tjsDeliveryPromise"' ) ) {
			$del  = '<div id="tjsDeliveryPromise" class="tjs-delivery-promise" role="note"><span>FREE UAE DELIVERY</span><i></i><span>SECURE PAYMENTS</span><i></i><span>RETURNS &amp; EXCHANGES</span></div>';
			$html = substr_replace( $html, $del, $end + strlen( '</header>' ), 0 );
		}
		/* v2: the Customizer gives body.has-sticky-header 72/74 px top padding and then removes it with
		   body.has-sticky-header:has(.fixed-header-space){padding-top:0!important}, which only matches once the browser has
		   parsed the theme's header spacer, so content first rendered 72 px low and then jumped. Mark the body server-side when
		   the spacer is present, so the same padding:0 applies from the first paint (CSS below). */
		if ( false !== strpos( $html, 'class="fixed-header-space"' ) ) {
			$html = preg_replace( '#(<body\b[^>]*\bclass=")#i', '$1tjs-has-header-space ', $html, 1 );
		}
		/* v6 (7 Dec 2026): "is AED the selected currency?" as a body class, read from the currency switcher in the page being
		   sent (it marks the current currency with wcuCurrent), so our CSS no longer needs the page-wide
		   body:has(#wcuCurrencySwitcherSimpleClassic li.wcuCurrent[data-currency="AED"]) check, which phones re-check on every
		   restyle. Undo: delete this block (and put the :has() selectors back in 4902, 5231). */
		if ( false !== strpos( $html, '<li class="wcuCurrent" data-currency="AED">' ) ) {
			$html = preg_replace( '#(<body\b[^>]*\bclass=")#i', '$1tjs-aed-now ', $html, 1 );
		}
		/* v4 (2026-11-17): the footer's old logo image widget 4c59aad is hidden by the footer brand script (snippet 4891), which
		   only needs the widget as an anchor to insert the brand after it; its 150/300 px logo image was still downloaded on
		   every page. Drop that <img> and keep the empty widget (hidden from the first paint by the CSS below). */
		$html = preg_replace( '#(<div class="elementor-element elementor-element-4c59aad\b[^>]*>)\s*<img\b[^>]*\bwp-image-4398\b[^>]*>#', '$1', $html, 1 );
		/* v5: product trust block in place from the first paint (see tjs_strips_add_product_trust above). */
		if ( ! isset( $_GET['tjs_notrust'] ) && false === strpos( $html, 'id="tjsProductTrust"' ) && preg_match( '#<body\b[^>]*\bclass="[^"]*\bsingle-product\b#i', $html ) ) {
			$html = tjs_strips_add_product_trust( $html );
		}
		return $html;
	} );
}, 5 );

/* v2: header spacing from the first paint (same values the scripts/:has rule reach later; scripts' inline !important
   styles still override, so the homepage header still moves up on scroll). */
add_action( 'wp_head', function () {
	if ( isset( $_GET['tjs_nostrip'] ) ) {
		return;
	}
	echo '<style id="tjs-header-first-paint">'
		. 'html body.has-sticky-header.tjs-has-header-space{padding-top:0!important}'
		. 'html body.home:not(.admin-bar) #masthead.site-header{top:34px!important}'
		. 'footer .elementor-element-4c59aad,.site-footer .elementor-element-4c59aad{display:none!important}'
		. '</style>' . "\n";
}, 99 );

/* v3 (2026-11-17): phone product gallery from the first paint. In product template 434 the gallery's container
   11c5887 is "column + wrap" on phones; while the page is still loading Chrome sizes the gallery widget inside it
   at ~46px, so the product details start ~320px too high and drop once the sticky-sidebar script runs (layout
   shift ~0.31). The container has a single child, so no-wrap gives the identical final layout (checked by toggling
   at 390/900/1440: 0 element boxes change) and the right height from the start. ?tjs_nogallery=1 disables it. */
add_action( 'wp_head', function () {
	if ( isset( $_GET['tjs_nogallery'] ) || ! function_exists( 'is_product' ) || ! is_product() ) {
		return;
	}
	echo '<style id="tjs-product-gallery-first-paint">body .e-con.elementor-element-11c5887{flex-wrap:nowrap!important}</style>' . "\n";
}, 99 );
/* v6 (2026-11-18, owner approved "Yes, apply it"): text and layout grow on large screens. The theme sets most sizes in
   fixed px, and content stops at 1340 px, so on big monitors the site stayed laptop-sized with wide empty margins.
   From 1600 px wide the whole 1440 design is scaled up in steps (text, spacing and images together, proportions kept):
   1.08 / 1.15 / 1.22 (1920) / 1.32 / 1.42 (2560+). Phones, tablets and laptops up to 1599 px are unchanged.
   Skipped in the Elementor editor and Customizer; ?tjs_noscale=1 disables it for testing. */
add_action( 'wp_head', function () {
	if ( isset( $_GET['tjs_noscale'] ) || isset( $_GET['elementor-preview'] ) || is_customize_preview() ) {
		return;
	}
	echo '<style id="tjs-large-screen-scale">@media (min-width:1280px){html{zoom:1.04}}@media (min-width:1366px){html{zoom:1.06}}@media (min-width:1440px){html{zoom:1.08}}@media (min-width:1536px){html{zoom:1.11}}@media (min-width:1600px){html{zoom:1.13}}@media (min-width:1760px){html{zoom:1.18}}@media (min-width:1920px){html{zoom:1.25}}@media (min-width:2240px){html{zoom:1.35}}@media (min-width:2560px){html{zoom:1.45}}</style>' . "\n";
}, 1 );
