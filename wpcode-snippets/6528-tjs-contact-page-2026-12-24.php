/**
 * TJS Contact page — 2026-12-24 (WPCode PHP snippet, Run Everywhere). Owner: "Layout for Contact Us page should not be too
 * crowded", with one phone number only. Replaces the content of the Contact page (Elementor page 28) with one short panel;
 * the other numbers in the footer and menu are hidden on this page only. Undo: deactivate (the old page comes back).
 */
if ( ! function_exists( 'tjs_contact_html' ) ) {
	function tjs_contact_html() {
		$n   = '+971 58 527 3600';
		$tel = preg_replace( '/[^0-9]/', '', $n );
		return '<style id="tjs-contact-css">
.tjs-ct{max-width:920px;margin:0 auto;padding:clamp(40px,7vw,88px) 20px;color:#173B38;font-family:"DM Sans",system-ui,sans-serif;text-align:center}
.tjs-ct h1{margin:0 0 14px;font-family:Philosopher,"Cormorant Garamond",Georgia,serif;font-weight:700;font-size:clamp(38px,5vw,58px);line-height:1.08;color:#173B38}
.tjs-ct .ld{max-width:46ch;margin:0 auto 30px;font-size:18px;line-height:1.6;color:#45605B}
.tjs-ct .ph{display:inline-block;margin:0 0 24px;font-family:Philosopher,"Cormorant Garamond",Georgia,serif;font-size:clamp(30px,5.4vw,46px);line-height:1.2;color:#173B38!important;text-decoration:none!important;white-space:nowrap;font-variant-numeric:lining-nums}
.tjs-ct .bt{display:flex;flex-wrap:wrap;gap:12px;justify-content:center}
.tjs-ct .bt a{display:inline-flex;align-items:center;justify-content:center;min-height:52px;padding:0 30px;border-radius:999px;font-size:15px;font-weight:700;text-decoration:none!important;border:1.5px solid #173B38;color:#173B38!important}
.tjs-ct .bt a.p{background:#173B38;color:#fff!important}
.tjs-ct dl{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:32px;max-width:640px;margin:56px auto 0;padding-top:36px;border-top:1px solid rgba(184,135,60,.35);text-align:left}
.tjs-ct dt{margin:0 0 6px;font-size:16px;font-weight:700;color:#173B38}
.tjs-ct dd{margin:0;font-size:16px;line-height:1.6;color:#45605B}
.tjs-ct dd a{color:#1F6F63!important;font-weight:700;text-decoration:underline;text-underline-offset:3px}
.tjs-ct .lic{margin:40px 0 0;font-size:13px;line-height:1.6;color:#5C6F6B}
@media (max-width:600px){.tjs-ct dl{grid-template-columns:1fr;gap:24px;margin-top:40px;text-align:center}.tjs-ct .bt a{width:100%}}
body.page-id-28 footer li:has(>a[href^="tel:"]),body.page-id-28 .offcanvas-info li:has(>a[href^="tel:"]){display:none!important}
</style><section class="tjs-ct"><h1>Contact us</h1><p class="ld">Call or message us about a piece, a custom design or a repair.</p>'
			. '<a class="ph" href="tel:+' . $tel . '">' . esc_html( $n ) . '</a>'
			. '<div class="bt"><a class="p" href="https://wa.me/' . $tel . '" target="_blank" rel="noopener">Chat on WhatsApp</a><a href="tel:+' . $tel . '">Call us</a></div>'
			. '<dl><div><dt>Visit us</dt><dd><strong>By appointment only</strong><br>Gold Souq, Al Ras, Deira, Dubai<br><a href="https://www.google.com/maps/search/?api=1&amp;query=' . rawurlencode( 'Gold Souk, Al Ras, Deira, Dubai' ) . '" target="_blank" rel="noopener">Get directions</a></dd></div>'
			. '<div><dt>Opening hours</dt><dd>Monday to Friday<br>11:00 to 20:00</dd></div></dl>'
			. '<p class="lic">Operated by RAYD TRADING L.L.C. Dubai trade licence no. 659500</p></section>';
	}
}
add_filter( 'elementor/frontend/the_content', function ( $content ) {
	return is_page( 28 ) && false !== strpos( $content, 'elementor-element-875e0d1' ) ? tjs_contact_html() : $content;
}, 30 );
