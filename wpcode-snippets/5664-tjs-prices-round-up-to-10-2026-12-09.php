/**
 * TJS Prices round up to 10 — 2026-12-09 (WPCode PHP snippet, Run Everywhere). Owner: "For the pricing of everything,
 * round it always up" → "Next 10 AED".
 *
 * Every product price, as the shop shows it, is rounded UP to the next 10 AED: 2,428.87 → 2,430, 2,430.00 stays 2,430.
 * Prices are stored with VAT included and shown without it ("+ VAT"), so the price without VAT is rounded and VAT is
 * added back (2,430 + 5 % = 2,551.50 stored, 2,430.00 shown, 121.50 VAT at checkout).
 * Applied when WooCommerce reads a price for the shop (shop cards, product page, cart, checkout, orders, product feeds,
 * schema), not to the number saved in the product, so the daily gold pricing (snippet 5629) keeps working and switching
 * this snippet off restores the exact prices. The gold options on the product page (snippet 5635) use the same rounding.
 * Prices of 0 or empty (price on request) are untouched.
 * USD (owner: "Yes, next $10"): when a visitor picks another currency in the WBW currency switcher, the converted price
 * is rounded up to the next 10 in that currency as well, by a second pass that runs after the conversion.
 * No ".00" (owner: "Hide the .00 decimals on prices"): whole amounts show without decimals (2,430 AED, $670); amounts
 * with fils or cents keep them (2,551.50 incl. VAT). Display only: the amounts charged are unchanged.
 * 21 Dec 2026 (owner: "Do all three", Google Merchant Center "Misrepresentation"): the shop now shows prices WITH VAT
 * (WooCommerce tax display "incl"), the same figure Google receives. The rounding still works on the price before VAT,
 * so every amount charged stays exactly as before (2,430 before VAT → 2,551.50 shown and charged). The top bar now says
 * VAT is included.
 * 21 Dec 2026, later (owner: "Round up to the nearest tenth the prices in the website"): the price as shown, now WITH VAT,
 * rounds UP to the next 10 AED again (2,551.50 → 2,560; 5,250 stays 5,250). Some amounts charged rise by up to 9.50 AED.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'tjs_ru10' ) ) {

	function tjs_ru10( $price, $product ) {
		if ( '' === $price || null === $price || ! is_numeric( $price ) || (float) $price <= 0 || ! is_object( $product ) ) {
			return $price;
		}
		$p   = (float) $price;
		$vat = 1;
		if ( function_exists( 'wc_tax_enabled' ) && wc_tax_enabled() && class_exists( 'WC_Tax' ) ) {
			$shown_excl = 'excl' === get_option( 'woocommerce_tax_display_shop' );
			$rates      = WC_Tax::get_base_tax_rates( $product->get_tax_class( 'edit' ) );
			$rate       = 1 + array_sum( WC_Tax::calc_tax( 100, $rates, false ) ) / 100;
			if ( wc_prices_include_tax() && $shown_excl ) {
				$vat = $rate;          // stored with VAT, shown without: round the shown figure (with VAT shown, $vat stays 1: the VAT-inclusive price is rounded)
			} elseif ( ! wc_prices_include_tax() && ! $shown_excl ) {
				$vat = 1 / $rate;      // stored without VAT, shown with it
			}
		}
		$shown = round( $p / $vat, 2 );
		$shown = ceil( $shown / 10 - 1e-9 ) * 10;
		return (string) round( $shown * $vat, 2 );
	}

	foreach ( array( 'woocommerce_product_get_price', 'woocommerce_product_get_regular_price', 'woocommerce_product_get_sale_price',
		'woocommerce_product_variation_get_price', 'woocommerce_product_variation_get_regular_price', 'woocommerce_product_variation_get_sale_price' ) as $tjs_ru10_hook ) {
		add_filter( $tjs_ru10_hook, 'tjs_ru10', 1, 2 );
	}
	unset( $tjs_ru10_hook );

	/* After the currency switcher has converted the price: round again in the visitor's currency (USD → next $10). */
	function tjs_ru10_fx( $price, $product ) {
		if ( ! function_exists( 'get_woocommerce_currency' ) || get_woocommerce_currency() === get_option( 'woocommerce_currency' ) ) {
			return $price;
		}
		return tjs_ru10( $price, $product );
	}
	foreach ( array( 'woocommerce_product_get_price', 'woocommerce_product_get_regular_price', 'woocommerce_product_get_sale_price',
		'woocommerce_product_variation_get_price', 'woocommerce_product_variation_get_regular_price', 'woocommerce_product_variation_get_sale_price' ) as $tjs_ru10_hook ) {
		add_filter( $tjs_ru10_hook, 'tjs_ru10_fx', PHP_INT_MAX - 10, 2 );
	}
	unset( $tjs_ru10_hook );

	add_filter( 'woocommerce_price_trim_zeros', '__return_true' );

	/* 21 Dec 2026: the theme's top bar (Customizer "rt_topbar_shiping") said "5% VAT Added at Checkout"; prices now include it. */
	add_filter( 'theme_mod_rt_topbar_shiping', function ( $text ) {
		return is_string( $text ) ? str_replace( '5% VAT Added at Checkout', 'Prices include 5% VAT', $text ) : $text;
	} );
}
