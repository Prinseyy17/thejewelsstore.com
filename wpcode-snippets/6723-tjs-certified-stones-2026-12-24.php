/**
 * TJS Certified stones, 2026-12-24. Owner: "upload few IGI like this way" and, for the prices, "Price on request".
 * Page /certified-diamonds/ (shortcode [tjs_stones]): loose lab-grown stones in stock, each with its IGI report number. No prices, no stock counts.
 * Never put the purchase rates, supplier names or box notes of the stock list here.
 * To change the list: edit tjs_stones_list(). A sold stone: delete its line. Photo: add the media id as the last value. Undo: deactivate, and set the page to draft.
 */
if ( ! function_exists( 'tjs_stones_list' ) ) {
	/* shape, carat, colour, clarity, size in mm, IGI report number, photo (media id, 0 = drawing) */
	function tjs_stones_list() {
		return array(
			array( 'Round', '1.56', 'D', 'VVS2', '7.36 – 7.39 × 4.61', 'LG760523824', 0 ),
			array( 'Oval', '2.02', 'E', 'VVS2', '9.66 × 6.93 × 4.41', 'LG813641190', 0 ),
			array( 'Pear', '1.94', 'D', 'VS1', '11.34 × 6.95 × 4.21', 'LG733536372', 0 ),
			array( 'Emerald', '1.10', 'D', 'VVS1', '7.45 × 4.86 × 3.02', 'LG715534782', 0 ),
			array( 'Radiant', '1.38', 'D', 'VVS2', '7.70 × 5.39 × 3.61', 'LG835619354', 0 ),
			array( 'Cushion', '1.70', 'D', 'VVS2', '6.93 × 6.55 × 4.52', 'LG737552453', 0 ),
			array( 'Princess', '1.60', 'D', 'VVS2', '6.37 × 6.30 × 4.62', 'LG708560389', 0 ),
			array( 'Marquise', '1.25', 'E', 'VS1', '11.37 × 5.71 × 3.47', 'LG737570323', 0 ),
			array( 'Heart', '1.52', 'E', 'VVS2', '7.14 × 7.78 × 4.82', 'LG779611673', 0 ),
			array( 'Asscher', '1.58', 'E', 'VVS1', '6.52 × 6.52 × 4.06', 'LG737531236', 0 ),
		);
	}
	function tjs_stones_wa( $text ) {
		return 'https://wa.me/971506513677?text=' . rawurlencode( $text );
	}
	add_shortcode( 'tjs_stones', function () {
		$paths = function_exists( 'tjs_go_shape_paths' ) ? tjs_go_shape_paths() : array();
		$cards = '';
		foreach ( tjs_stones_list() as $s ) {
			$pic = $s[6] ? wp_get_attachment_image( (int) $s[6], 'woocommerce_thumbnail', false, array( 'alt' => $s[0] . ' diamond, ' . $s[1] . ' ct' ) ) : '';
			if ( ! $pic && isset( $paths[ $s[0] ] ) ) {
				$d   = esc_attr( $paths[ $s[0] ] );
				$pic = '<svg viewBox="0 0 100 100" aria-hidden="true" focusable="false"><path d="' . $d . '"/><path class="t" d="' . $d . '" transform="translate(50 50) scale(.56) translate(-50 -50)"/></svg>';
			}
			$ask    = 'Hello, I would like a price for this diamond: ' . $s[0] . ', ' . $s[1] . ' ct, colour ' . $s[2] . ', clarity ' . $s[3] . ', IGI report ' . $s[5] . '.';
			$cards .= '<li><div class="pic">' . $pic . '</div><h2>' . esc_html( $s[1] . ' ct ' . $s[0] ) . '</h2><p class="ty">Lab-Grown diamond</p><dl><div><dt>Colour</dt><dd>' . esc_html( $s[2] ) . '</dd></div><div><dt>Clarity</dt><dd>' . esc_html( $s[3] ) . '</dd></div><div class="w"><dt>Size</dt><dd>' . esc_html( $s[4] ) . ' mm</dd></div><div class="w"><dt>IGI report</dt><dd>' . esc_html( $s[5] ) . '</dd></div></dl><p class="pr">Price on request</p><a class="ask" href="' . esc_url( tjs_stones_wa( $ask ) ) . '" target="_blank" rel="noopener" aria-label="' . esc_attr( 'Ask for a price on WhatsApp: ' . $s[1] . ' ct ' . $s[0] ) . '">Ask for a price</a></li>';
		}
		$css = <<<'TJSCSS'
.tjs-st{--ink:#173B38;--g:#0B574C;max-width:1360px;margin:0 auto;padding:40px 47px 72px;font-family:"DM Sans",system-ui,sans-serif;color:var(--ink)}
.tjs-st *{box-sizing:border-box}
.tjs-st header{padding:44px 28px;border-radius:22px;background:linear-gradient(110deg,#05302B,#0B574C 70%,#13705F);color:#fff;text-align:center}
html body .tjs-st h1{margin:0 0 12px;font-family:Philosopher,Georgia,serif;font-size:clamp(34px,4.4vw,52px);font-weight:700;line-height:1.1;color:#fff}
html body .tjs-st header p{max-width:62ch;margin:0 auto;font-size:17px;line-height:1.6;color:#F1F8F5}
.tjs-st ul{display:grid;grid-template-columns:repeat(5,minmax(0,1fr));gap:18px;margin:32px 0 0;padding:0;list-style:none}
.tjs-st li{display:flex;flex-direction:column;margin:0;padding:16px;border:1px solid rgba(217,177,84,.45);border-radius:20px;background:#FFFDF8}
.tjs-st .pic{display:flex;align-items:center;justify-content:center;height:150px;margin-bottom:16px;border-radius:14px;overflow:hidden;background:linear-gradient(145deg,#E4F0EC,#F8F4EA)}
.tjs-st .pic svg{width:92px;height:92px;fill:rgba(255,255,255,.75);stroke:#0B574C;stroke-width:2.4;stroke-linejoin:round}.tjs-st .pic .t{fill:none;stroke-width:2.6;opacity:.55}
.tjs-st .pic img{width:100%;height:100%;object-fit:cover}
html body .tjs-st h2{margin:0;font-family:"DM Sans",system-ui,sans-serif;font-size:20px;font-weight:700;line-height:1.25;letter-spacing:0;text-transform:none;color:var(--ink)}
html body .tjs-st .ty{margin:4px 0 14px;font-size:15px;line-height:1.4;color:#45605B}
.tjs-st dl{display:grid;grid-template-columns:1fr 1fr;gap:10px 12px;margin:0 0 16px;padding-top:14px;border-top:1px solid #E6DCC8}
.tjs-st dl .w{grid-column:1/-1}.tjs-st dt{margin:0;font-size:14px;font-weight:400;line-height:1.35;color:#5B6C68}.tjs-st dd{margin:0;font-size:15px;font-weight:600;line-height:1.35;overflow-wrap:anywhere}
html body .tjs-st .pr{margin:auto 0 12px;font-size:16px;font-weight:700}
html body .tjs-st .ask{display:flex;align-items:center;justify-content:center;min-height:48px;padding:0 12px;border-radius:999px;background:var(--g);color:#fff!important;font-size:15px;font-weight:700;text-align:center;text-decoration:none!important}
html body .tjs-st .ask:hover{background:#05302B}html body .tjs-st a:focus-visible{outline:3px solid #B8873C;outline-offset:3px}
.tjs-st .nt{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:28px;margin-top:44px}
html body .tjs-st .nt h3{margin:0 0 6px;font-family:"DM Sans",system-ui,sans-serif;font-size:18px;font-weight:700;color:var(--ink)}html body .tjs-st .nt p{margin:0;font-size:16px;line-height:1.6;color:#45605B}
html body .tjs-st .nt a{color:#0B574C!important;font-weight:700;text-decoration:underline;text-underline-offset:3px}
@media (max-width:1199px){.tjs-st ul{grid-template-columns:repeat(4,minmax(0,1fr))}}@media (max-width:1023px){.tjs-st{padding:24px 24px 56px}.tjs-st ul{grid-template-columns:repeat(3,minmax(0,1fr))}.tjs-st .nt{grid-template-columns:1fr;gap:22px}}
@media (max-width:639px){.tjs-st{padding:20px 12px 48px}.tjs-st header{padding:28px 18px}html body .tjs-st header p{font-size:16px}.tjs-st ul{grid-template-columns:repeat(2,minmax(0,1fr));gap:10px;margin-top:20px}.tjs-st li{padding:10px 10px 12px;border-radius:16px}.tjs-st .pic{height:116px;margin-bottom:12px}.tjs-st .pic svg{width:74px;height:74px}html body .tjs-st h2{font-size:18px}.tjs-st .nt{padding:0 6px}}
TJSCSS;
		return '<style id="tjs-st-css">' . $css . '</style><div class="tjs-st"><header><h1>Certified Diamonds</h1><p>Loose lab-grown diamonds, each with its own IGI report. Choose one to buy on its own, or have it set in a ring, earrings or a pendant.</p></header><ul>' . $cards . '</ul><div class="nt"><div><h3>Ask before you choose</h3><p>We confirm the price and that the diamond is still available, and can show it to you on a live video.</p></div><div><h3>Have it set in gold</h3><p>Tell us the piece you have in mind and we’ll design it around your diamond. <a href="' . esc_url( home_url( '/bespoke/?piece=ring&start=diamond' ) ) . '">Start your design</a></p></div><div><h3>Check the report</h3><p>Every number above is an IGI grading report. <a href="' . esc_url( home_url( '/diamond-grading-report-explained/' ) ) . '">How to read a grading report</a></p></div></div></div>';
	} );
}
