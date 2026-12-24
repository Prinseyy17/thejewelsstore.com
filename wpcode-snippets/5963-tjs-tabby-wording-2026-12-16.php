/**
 * TJS Tabby wording follows the Tabby switch — 2026-12-16 (WPCode PHP snippet, location: Run Everywhere).
 * Owner: "Hide Tabby for now", then "Yes, remove them" (the other mentions on the site).
 * While "PayTabs - Tabby" is off in WooCommerce > Settings > Payments, public pages are printed without the Tabby wording, and
 * the payment strip (media 5252) is shown as media 5962 (Visa, Mastercard, bank transfer). Nothing stored is changed: switch
 * Tabby on, purge the cache, and the wording and the logo are back. Covers text, Google descriptions and JSON-LD.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'tjs_no_tabby' ) ) {
	function tjs_tabby_is_off() {
		$s = get_option( 'woocommerce_paytabs_tabby_settings', array() );
		return ! is_array( $s ) || ! isset( $s['enabled'] ) || 'yes' !== $s['enabled'];
	}

	function tjs_no_tabby( $html ) {
		if ( ! is_string( $html ) || false === stripos( $html, 'tabby' ) ) {
			return $html;
		}
		$strip = '<img src="' . esc_url( content_url( '/uploads/2026/12/accepted-payment-methods-visa-mastercard-bank.png' ) ) . '" width="681" height="96" alt="Accepted payment methods: Visa, Mastercard and bank transfer" class="attachment-full size-full wp-image-5962" style="width:227px;max-width:100%;height:auto" loading="lazy" decoding="async">';
		$new   = preg_replace( '#<img\b[^>]*accepted-payment-methods-visa-mastercard-tabby-bank[^>]*>#', $strip, $html );
		$html  = is_string( $new ) ? $new : $html;
		return str_replace(
			array( ' and Tabby instalments on priced pieces', ' and Tabby instalments', 'Card, Tabby instalments or bank transfer', 'Card, Tabby or bank transfer', 'Pay online by card, choose Tabby when available, or use bank transfer.' ),
			array( '', '', 'Card or bank transfer', 'Card or bank transfer', 'Pay online by card or use bank transfer.' ),
			$html
		);
	}
}

/* 2026-12-24, owner: "Take this off now" (Bank Transfer at checkout). While it is switched off in WooCommerce > Settings > Payments,
   the site does not offer it anywhere. Nothing stored is changed: switch it on and the wording comes back. */
if ( ! function_exists( 'tjs_pay_words' ) ) {
	function tjs_bank_is_off() {
		$s = get_option( 'woocommerce_bacs_settings', array() );
		return ! is_array( $s ) || ! isset( $s['enabled'] ) || 'yes' !== $s['enabled'];
	}

	function tjs_pay_words( $html ) {
		if ( tjs_tabby_is_off() ) {
			$html = tjs_no_tabby( $html );
		}
		if ( ! is_string( $html ) || ! tjs_bank_is_off() || ( false === stripos( $html, 'bank transfer' ) && false === strpos( $html, 'mastercard-bank' ) ) ) {
			return $html;
		}
		$strip = '<img src="' . esc_url( content_url( '/uploads/2026/12/accepted-payment-methods-visa-mastercard.png' ) ) . '" width="330" height="96" alt="Accepted payment methods: Visa and Mastercard" class="attachment-full size-full wp-image-6722" style="width:110px;max-width:100%;height:auto" loading="lazy" decoding="async">';
		$new   = preg_replace( '#<img\b[^>]*accepted-payment-methods-visa-mastercard-bank[^>]*>#', $strip, $html );
		$html  = is_string( $new ) ? $new : $html;
		return str_replace(
			array( 'Card or bank transfer', 'Pay online by card or use bank transfer.', ', or by bank transfer' ),
			array( 'Card payment', 'Pay online by card.', '' ),
			$html
		);
	}
}

add_action( 'template_redirect', function () {
	if ( tjs_tabby_is_off() || tjs_bank_is_off() ) {
		ob_start( 'tjs_pay_words' );
	}
}, 0 );

/* Descriptions AIOSEO writes to files such as /llms.txt, which are not printed through a page. */
add_filter( 'aioseo_description', function ( $text ) {
	return tjs_pay_words( $text );
}, 999 );
