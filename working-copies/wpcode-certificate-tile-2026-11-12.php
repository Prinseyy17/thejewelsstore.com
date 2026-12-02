/**
 * TJS Certificate Tile — 2026-11-12 (WPCode PHP snippet, Run Everywhere).
 * On product pages whose description lists a certificate number ("Certification: …", "Certificate No.: …",
 * "IGI certification: …", "Certification/reference: …", "Certificate reference(s): …"), the trust tile that reads
 * "VERIFIED DETAILS / Specifications listed in full" becomes "CERTIFIED / Certificate no. …".
 * "IGI" is added only when the product title or description names IGI. Products without a number keep the generic tile.
 * Undo: deactivate this snippet.
 */
if ( ! function_exists( 'tjs_cert_numbers_for_product' ) ) {
	function tjs_cert_numbers_for_product( $product ) {
		$text = wp_strip_all_tags( $product->get_description() . ' ' . $product->get_short_description() );
		$text = preg_replace( '/\s+/u', ' ', $text );
		$nums = array();
		if ( preg_match_all( '/certificat(?:e|ion)s?(?:\s*\/\s*references?|\s+references?|\s+nos?\.?|\s+numbers?)?\s*[:.]?\s*(?:(?:IGI|GIA|HRD)\s+)?((?:(?:LG)?\d{6,14}(?:\s*(?:,|and|&)\s*)?)+)/iu', $text, $m ) ) {
			foreach ( $m[1] as $group ) {
				if ( preg_match_all( '/(?:LG)?\d{6,14}/i', $group, $n ) ) {
					$nums = array_merge( $nums, $n[0] );
				}
			}
		}
		$nums = array_values( array_unique( $nums ) );
		$igi  = (bool) preg_match( '/\bIGI\b/', $product->get_name() . ' ' . $text );
		return array( $nums, $igi );
	}
}

add_action( 'wp_footer', function () {
	if ( ! function_exists( 'is_product' ) || ! is_product() ) {
		return;
	}
	$product = wc_get_product( get_queried_object_id() );
	if ( ! $product ) {
		return;
	}
	list( $nums, $igi ) = tjs_cert_numbers_for_product( $product );
	if ( empty( $nums ) ) {
		return;
	}
	$prefix = $igi ? 'IGI certificate' : 'Certificate';
	$line   = count( $nums ) === 1 ? $prefix . ' no. ' . $nums[0] : $prefix . ' nos. ' . implode( ', ', $nums );
	$data   = wp_json_encode( array( 'b' => 'CERTIFIED', 's' => $line ) );
	echo '<script id="tjs-certificate-tile">(function(){var t=' . $data . ';var q=0;function apply(){q=0;document.querySelectorAll("#tjsProductTrust .tjs-trust-grid>div").forEach(function(d){var b=d.querySelector("b"),s=d.querySelector("span");if(!b||!s)return;var k=b.textContent.trim().toUpperCase();if(k!=="VERIFIED DETAILS"&&k!=="CERTIFIED")return;if(b.textContent!==t.b)b.textContent=t.b;if(s.textContent!==t.s)s.textContent=t.s;});}function later(){if(!q){q=1;(window.requestAnimationFrame||setTimeout)(apply);}}apply();document.addEventListener("DOMContentLoaded",apply);if(window.MutationObserver){new MutationObserver(later).observe(document.documentElement,{childList:true,subtree:true});}})();</script>';
}, 999 );
