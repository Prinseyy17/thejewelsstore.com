<?php
/**
 * TJS Christmas and New Year, 2026-12-24. Owner: "Launch a New Year and Christmas page/promotions please, make something up for christmas".
 * Promotion, 24 December 2026 to 2 January 2027 (Dubai time): free gift wrapping and a handwritten note with every order. No price cuts: Dubai asks for a
 * permit for sales promotions, and "before" prices must be real ones.
 * Page: /holiday-specials/ (snippet 5668 asks tjs_xm_body() for its content while this runs); short addresses /christmas/ and /new-year/.
 * Also the festive look of the whole site (tjs_xm_dress), a line on product pages, the gift message at checkout, and a private note for staff on each order.
 * From 26 December the wording is New Year only. After 2 January everything here stops by itself. Undo: deactivate.
 */
if ( ! function_exists( 'tjs_xm_on' ) ) {
	function tjs_xm_on() {
		$d = ( new DateTime( 'now', new DateTimeZone( 'Asia/Dubai' ) ) )->format( 'Y-m-d' );
		return $d >= '2026-12-24' && $d <= '2027-01-02';
	}
	function tjs_xm_ny() {
		/* ?tjs_ny=1 shows the New Year version early, for checking only */
		return isset( $_GET['tjs_ny'] ) || ( new DateTime( 'now', new DateTimeZone( 'Asia/Dubai' ) ) )->format( 'Y-m-d' ) >= '2026-12-26';
	}
	function tjs_xm_url() {
		return home_url( '/holiday-specials/' );
	}
	/* Heading, lead and search words of the page */
	function tjs_xm_words() {
		$ny = tjs_xm_ny();
		return array(
			'eyebrow' => 'Until 2 January',
			'title'   => $ny ? 'New Year gifts' : 'Christmas & New Year gifts',
			'lead'    => 'Choose a piece and we’ll gift wrap it for free, with a note written by hand in your own words.',
			'seo'     => ( $ny ? 'New Year' : 'Christmas & New Year' ) . ' Jewellery Gifts in Dubai | The Jewels Store',
			'desc'    => 'Gold and diamond gifts with free gift wrapping, a handwritten note and free UAE delivery on orders until 2 January 2027.',
		);
	}
	function tjs_xm_body() {
		$ny    = tjs_xm_ny();
		$cards = '';
		foreach ( array( 5003 => 'Pendant', 5000 => 'Pendant', 4971 => 'Earrings', 4923 => 'Necklace', 4841 => 'Pendant', 4992 => 'Pendant', 4996 => 'Earrings', 4941 => 'Earrings' ) as $id => $tag ) {
			$p = wc_get_product( $id );
			if ( $p && 'publish' === $p->get_status() ) {
				$cards .= tjs_cx_card( $p, $tag, $p->get_price_html(), get_permalink( $id ), 'View piece' );
			}
		}
		$links = '';
		foreach ( function_exists( 'tjs_go_budget_links' ) ? tjs_go_budget_links() : array() as $l ) {
			$links .= '<a href="' . esc_url( $l[1] ) . '">' . esc_html( $l[0] ) . '</a>';
		}
		$day = $ny ? 'Something to give on the night' : 'Something to give on the day';
		$css = <<<'TJSCSS'
.tjscx .xm-of{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:36px;margin:0 0 60px}
html body .tjscx .xm h2{margin:0 0 12px;font-family:Philosopher,Georgia,serif;font-size:clamp(28px,3.2vw,38px);font-weight:700;line-height:1.15;color:#173B38}
html body .tjscx .xm h3{margin:0 0 6px;font-family:"DM Sans",system-ui,sans-serif;font-size:19px;font-weight:700;line-height:1.3;color:#173B38}
html body .tjscx .xm p{margin:0;font-size:16px;line-height:1.6;color:#45605B}html body .tjscx .xm p.big{max-width:56ch;font-size:17px}
.tjscx .xm-mk{display:grid;grid-template-columns:minmax(0,1fr) minmax(0,1fr);gap:56px;align-items:center;margin:0 0 64px;padding:44px;border:1px solid rgba(217,177,84,.5);border-radius:26px;background:#FFFDF8}
.tjscx .xm-f{display:grid;grid-template-columns:1fr 1fr;gap:14px;margin:24px 0 18px}.tjscx .xm-f label{display:block;margin:0 0 6px;font-size:15px;font-weight:700;color:#173B38}
html body .tjscx .xm-f input{width:100%;height:52px;margin:0;padding:0 14px;border:1.5px solid #B9C4C1!important;border-radius:14px!important;background:#fff;color:#173B38;font:500 16px/1.2 "DM Sans",system-ui,sans-serif;box-shadow:none}
html body .tjscx .xm-f input:focus-visible{outline:3px solid #B8873C;outline-offset:1px}
html body .tjscx .xm-b{display:inline-flex;align-items:center;justify-content:center;min-height:52px;padding:0 28px;border:0;border-radius:999px;background:#0B574C!important;color:#fff!important;font:700 16px/1.2 "DM Sans",system-ui,sans-serif;letter-spacing:0;text-transform:none;text-decoration:none!important;cursor:pointer}
html body .tjscx .xm-b:hover{background:#05302B!important}html body .tjscx .xm a:focus-visible,html body .tjscx .xm-b:focus-visible{outline:3px solid #B8873C;outline-offset:3px}
.xm-card{display:flex;flex-direction:column;justify-content:center;aspect-ratio:7/5;padding:8%;border-radius:16px;background:#0B574C;box-shadow:inset 0 0 0 10px #0B574C,inset 0 0 0 11.5px #E2BE62,0 20px 44px rgba(5,47,42,.22);color:#fff;text-align:center;overflow:hidden;-webkit-print-color-adjust:exact;print-color-adjust:exact}
.xm-card{position:relative}.xm-card::before{content:"";position:absolute;inset:14px;background:var(--fl) 50% 50%/260px 180px;opacity:.16}.xm-card span{position:relative;display:block;overflow-wrap:anywhere}.xm-card .a{font:600 16px/1.4 "DM Sans",system-ui,sans-serif;color:#FBE9B4}.xm-card .m{margin:14px 0 16px;font:700 clamp(23px,2.5vw,32px)/1.2 Philosopher,Georgia,serif}.xm-card .z+.z{margin-top:8px}.xm-card .z{font:500 16px/1.4 "DM Sans",system-ui,sans-serif}.xm-card .s{margin-top:18px;font:500 14px/1.4 "DM Sans",system-ui,sans-serif;color:#CFE4DD}
.tjscx .xm-l{display:flex;flex-wrap:wrap;gap:10px;margin:18px 0 26px}html body .tjscx .xm-l a{display:inline-flex;align-items:center;min-height:46px;padding:0 20px;border:1px solid rgba(11,87,76,.35);border-radius:999px;background:#fff;color:#173B38!important;font-size:15px;font-weight:600;text-decoration:none!important}html body .tjscx .xm-l a:hover{border-color:#0B574C;background:#F3F8F5}
.tjscx .xm-ny{display:flex;align-items:center;justify-content:space-between;gap:32px;margin:64px 0 36px;padding:40px 44px;border-radius:26px;background:#05302B}html body .tjscx .xm-ny h2{color:#fff}html body .tjscx .xm-ny p{max-width:56ch;color:#E6F0EC}html body .tjscx .xm-ny .xm-b{flex:none;background:#F2C84B!important;color:#173B38!important}html body .tjscx .xm-ny .xm-b:hover{background:#FFDC6E!important}
html body .tjscx .xm p.tm a{color:#0B574C!important;text-decoration:underline;text-underline-offset:3px}html body .tjscx .xm p.tm{max-width:80ch;font-size:15px;color:#5B6C68}
@media (max-width:900px){.tjscx .xm-of{grid-template-columns:minmax(0,1fr);gap:22px;margin-bottom:40px}.tjscx .xm-mk{grid-template-columns:minmax(0,1fr);gap:28px;padding:26px 18px;margin-bottom:46px}.tjscx .xm-ny{flex-direction:column;align-items:flex-start;gap:22px;margin-top:46px;padding:30px 22px}}
@media (max-width:420px){.tjscx .xm-f{grid-template-columns:minmax(0,1fr)}.xm-card .m{margin:10px 0 12px;font-size:21px}.xm-card .s{margin-top:12px}}
.xm-out{display:none!important}
@media print{html:has(body.xm-p),body.xm-p{height:auto!important;min-height:0!important;padding:0!important;background:#fff!important}body.xm-p>*:not(.xm-out){display:none!important}body.xm-p>.xm-out{display:flex!important;width:178mm;max-width:100%;margin:12mm auto 0;box-shadow:inset 0 0 0 10px #0B574C,inset 0 0 0 11.5px #E2BE62}}
TJSCSS;
		$js = <<<'TJSJS'
(function(){var f=document.getElementById('xmF'),q=function(i){return document.getElementById(i);};if(!f)return;
function up(){var t=q('xmTo').value.trim(),n=q('xmBy').value.trim();q('xmA').textContent=t?'For '+t:'For you';q('xmZ').textContent=n?'With love, '+n:'With love';}
f.addEventListener('input',up);f.addEventListener('submit',function(e){e.preventDefault();up();var o=document.querySelector('.xm-out');if(o)o.remove();o=document.querySelector('.xm-card').cloneNode(true);o.classList.add('xm-out');o.removeAttribute('aria-live');document.body.appendChild(o);document.body.classList.add('xm-p');window.print();});window.addEventListener('afterprint',function(){document.body.classList.remove('xm-p');});
try{q('xmD').textContent=new Date(Date.now()+10*864e5).toLocaleDateString('en-GB',{weekday:'long',day:'numeric',month:'long',timeZone:'Asia/Dubai'});}catch(e){}up();})();
TJSJS;
		$ready = wp_date( 'l j F', time() + 10 * DAY_IN_SECONDS, new DateTimeZone( 'Asia/Dubai' ) );
		return '<style id="tjs-xm-css">' . $css . '</style><div class="xm"><div class="xm-of"><div><h3>Free gift wrapping</h3><p>With every order until 2 January. There is no code to enter.</p></div><div><h3>A note in your own words</h3><p>Write your message in the order notes at checkout, and we’ll copy it out by hand.</p></div><div><h3>Free UAE delivery</h3><p>On every piece, to the address you choose.</p></div></div>'
			. '<section class="xm-mk"><div><h2>' . esc_html( $day ) . '</h2><p class="big">Every piece is made for you, so a gift ordered today is ready by <b id="xmD">' . esc_html( $ready ) . '</b>. Until it arrives, print this card and give them that.</p><form id="xmF"><div class="xm-f"><div><label for="xmTo">Who is it for?</label><input id="xmTo" type="text" maxlength="28" autocomplete="off" placeholder="Mum"></div><div><label for="xmBy">Who is it from?</label><input id="xmBy" type="text" maxlength="28" autocomplete="off" placeholder="Your name"></div></div><button class="xm-b" type="submit">Print the card</button></form></div><div class="xm-card" aria-live="polite"><span class="a" id="xmA">For you</span><span class="m">' . ( $ny ? 'Happy New Year' : 'Merry Christmas' ) . '</span><span class="z">Something special is being made for you.</span><span class="z" id="xmZ">With love</span><span class="s">The Jewels Store, Dubai</span></div></section>'
			. '<section><h2>Gifts we’d choose</h2><p class="big">Hearts, bows and small diamonds that are easy to wear every day.</p>' . ( $links ? '<nav class="xm-l" aria-label="Shop by budget">' . $links . '</nav>' : '' ) . '<div class="cx-grid">' . $cards . '</div></section>'
			. '<section class="xm-ny"><div><h2>New year, new life for old gold</h2><p>Have jewellery you no longer wear? Send us a photo and we’ll suggest how to repair it or turn it into something new.</p></div><a class="xm-b" href="' . esc_url( home_url( '/bespoke/' ) ) . '">Start with a photo</a></section>'
			. '<p class="tm">Free gift wrapping and one handwritten note per order, on orders placed from 24 December 2026 to 2 January 2027, UAE time. Our usual <a href="' . esc_url( home_url( '/terms-conditions/' ) ) . '">Terms &amp; Conditions</a> apply.</p></div><script id="tjs-xm-js">' . $js . '</script>';
	}

	/* Short addresses for messages and posts */
	add_action( 'template_redirect', function () {
		$p = trim( (string) wp_parse_url( isset( $_SERVER['REQUEST_URI'] ) ? wp_unslash( $_SERVER['REQUEST_URI'] ) : '', PHP_URL_PATH ), '/' );
		if ( is_404() && in_array( $p, array( 'christmas', 'new-year' ), true ) ) {
			wp_safe_redirect( tjs_xm_url(), 302 );
			exit;
		}
	}, 1 );

	/* The whole site (owner, 24 Dec: "Make everything festive right now"): lights under the header and on the footer, snowflakes on page headings, soft snow on
	   the homepage opening. From 26 December: gold lights, stars and sparkle. All of it sits behind the text, takes no clicks and stays still for visitors who
	   switch motion off. Not on cart and checkout. Test without it: ?tjs_plain=1. */
	function tjs_xm_dress() {
		return tjs_xm_on() && ! is_admin() && ! isset( $_GET['tjs_plain'] ) && ! isset( $_GET['elementor-preview'] ) && ! ( function_exists( 'is_checkout' ) && ( is_checkout() || is_cart() ) );
	}
	add_action( 'wp_head', function () {
		if ( ! tjs_xm_dress() ) {
			return;
		}
		$xmas = <<<'TJSCSS'
:root{--l1:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='240' height='34' viewBox='0 0 240 34'%3E%3Cpath d='M0 3Q60 21 120 3Q180 21 240 3' fill='none' stroke='%23BFA15A' stroke-width='1.4'/%3E%3Cg transform='translate(20 8.0)'%3E%3Crect x='-2' y='-1' width='4' height='4' fill='%23BFA15A'/%3E%3Cpath d='M0 3C5 7 5 14 0 17C-5 14 -5 7 0 3Z' fill='%23D8344A'/%3E%3C/g%3E%3Cg transform='translate(100 8.0)'%3E%3Crect x='-2' y='-1' width='4' height='4' fill='%23BFA15A'/%3E%3Cpath d='M0 3C5 7 5 14 0 17C-5 14 -5 7 0 3Z' fill='%2363C7A6'/%3E%3C/g%3E%3Cg transform='translate(180 12.0)'%3E%3Crect x='-2' y='-1' width='4' height='4' fill='%23BFA15A'/%3E%3Cpath d='M0 3C5 7 5 14 0 17C-5 14 -5 7 0 3Z' fill='%23F2C84B'/%3E%3C/g%3E%3C/svg%3E");--l2:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='240' height='34' viewBox='0 0 240 34'%3E%3Cg transform='translate(60 12.0)'%3E%3Crect x='-2' y='-1' width='4' height='4' fill='%23BFA15A'/%3E%3Cpath d='M0 3C5 7 5 14 0 17C-5 14 -5 7 0 3Z' fill='%23F2C84B'/%3E%3C/g%3E%3Cg transform='translate(140 8.0)'%3E%3Crect x='-2' y='-1' width='4' height='4' fill='%23BFA15A'/%3E%3Cpath d='M0 3C5 7 5 14 0 17C-5 14 -5 7 0 3Z' fill='%23D8344A'/%3E%3C/g%3E%3Cg transform='translate(220 8.0)'%3E%3Crect x='-2' y='-1' width='4' height='4' fill='%23BFA15A'/%3E%3Cpath d='M0 3C5 7 5 14 0 17C-5 14 -5 7 0 3Z' fill='%2363C7A6'/%3E%3C/g%3E%3C/svg%3E");--fl:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='260' height='180' viewBox='0 0 260 180'%3E%3Cg transform='translate(40 36)'%3E%3Cg fill='none' stroke='%23FFFFFF' stroke-width='1.6' stroke-linecap='round'%3E%3Cpath d='M0 -11V11M-9.5 -5.5L9.5 5.5M-9.5 5.5L9.5 -5.5M-3 -9L0 -6L3 -9M-3 9L0 6L3 9'/%3E%3C/g%3E%3C/g%3E%3Cg transform='translate(170 26) scale(.6)'%3E%3Cg fill='none' stroke='%23FFFFFF' stroke-width='1.6' stroke-linecap='round'%3E%3Cpath d='M0 -11V11M-9.5 -5.5L9.5 5.5M-9.5 5.5L9.5 -5.5M-3 -9L0 -6L3 -9M-3 9L0 6L3 9'/%3E%3C/g%3E%3C/g%3E%3Cg transform='translate(108 96) scale(.75)'%3E%3Cg fill='none' stroke='%23FFFFFF' stroke-width='1.6' stroke-linecap='round'%3E%3Cpath d='M0 -11V11M-9.5 -5.5L9.5 5.5M-9.5 5.5L9.5 -5.5M-3 -9L0 -6L3 -9M-3 9L0 6L3 9'/%3E%3C/g%3E%3C/g%3E%3Cg transform='translate(222 112)'%3E%3Cg fill='none' stroke='%23FFFFFF' stroke-width='1.6' stroke-linecap='round'%3E%3Cpath d='M0 -11V11M-9.5 -5.5L9.5 5.5M-9.5 5.5L9.5 -5.5M-3 -9L0 -6L3 -9M-3 9L0 6L3 9'/%3E%3C/g%3E%3C/g%3E%3Cg transform='translate(34 144) scale(.55)'%3E%3Cg fill='none' stroke='%23FFFFFF' stroke-width='1.6' stroke-linecap='round'%3E%3Cpath d='M0 -11V11M-9.5 -5.5L9.5 5.5M-9.5 5.5L9.5 -5.5M-3 -9L0 -6L3 -9M-3 9L0 6L3 9'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");--sn:radial-gradient(circle at 30px 40px,rgba(255,255,255,.9) 0 3px,transparent 3.8px),radial-gradient(circle at 120px 20px,rgba(255,255,255,.9) 0 2px,transparent 2.8px),radial-gradient(circle at 210px 70px,rgba(255,255,255,.9) 0 3.4px,transparent 4.2px),radial-gradient(circle at 70px 120px,rgba(255,255,255,.9) 0 2.2px,transparent 3px),radial-gradient(circle at 170px 150px,rgba(255,255,255,.9) 0 2.6px,transparent 3.4000000000000004px),radial-gradient(circle at 260px 130px,rgba(255,255,255,.9) 0 2px,transparent 2.8px),radial-gradient(circle at 20px 210px,rgba(255,255,255,.9) 0 2.6px,transparent 3.4000000000000004px),radial-gradient(circle at 110px 250px,rgba(255,255,255,.9) 0 3.2px,transparent 4px),radial-gradient(circle at 230px 230px,rgba(255,255,255,.9) 0 2.4px,transparent 3.2px),radial-gradient(circle at 150px 320px,rgba(255,255,255,.9) 0 2px,transparent 2.8px),radial-gradient(circle at 60px 330px,rgba(255,255,255,.9) 0 3px,transparent 3.8px),radial-gradient(circle at 280px 310px,rgba(255,255,255,.9) 0 3.2px,transparent 4px),radial-gradient(circle at 200px 370px,rgba(255,255,255,.9) 0 2.2px,transparent 3px),radial-gradient(circle at 20px 380px,rgba(255,255,255,.9) 0 2px,transparent 2.8px)}
TJSCSS;
		$ny = <<<'TJSCSS'
:root{--l1:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='240' height='34' viewBox='0 0 240 34'%3E%3Cpath d='M0 3Q60 21 120 3Q180 21 240 3' fill='none' stroke='%23BFA15A' stroke-width='1.4'/%3E%3Cg transform='translate(20 8.0)'%3E%3Crect x='-2' y='-1' width='4' height='4' fill='%23BFA15A'/%3E%3Cpath d='M0 3C5 7 5 14 0 17C-5 14 -5 7 0 3Z' fill='%23F2C84B'/%3E%3C/g%3E%3Cg transform='translate(100 8.0)'%3E%3Crect x='-2' y='-1' width='4' height='4' fill='%23BFA15A'/%3E%3Cpath d='M0 3C5 7 5 14 0 17C-5 14 -5 7 0 3Z' fill='%23E7B53A'/%3E%3C/g%3E%3Cg transform='translate(180 12.0)'%3E%3Crect x='-2' y='-1' width='4' height='4' fill='%23BFA15A'/%3E%3Cpath d='M0 3C5 7 5 14 0 17C-5 14 -5 7 0 3Z' fill='%23FFF4CF'/%3E%3C/g%3E%3C/svg%3E");--l2:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='240' height='34' viewBox='0 0 240 34'%3E%3Cg transform='translate(60 12.0)'%3E%3Crect x='-2' y='-1' width='4' height='4' fill='%23BFA15A'/%3E%3Cpath d='M0 3C5 7 5 14 0 17C-5 14 -5 7 0 3Z' fill='%23FFF4CF'/%3E%3C/g%3E%3Cg transform='translate(140 8.0)'%3E%3Crect x='-2' y='-1' width='4' height='4' fill='%23BFA15A'/%3E%3Cpath d='M0 3C5 7 5 14 0 17C-5 14 -5 7 0 3Z' fill='%23F2C84B'/%3E%3C/g%3E%3Cg transform='translate(220 8.0)'%3E%3Crect x='-2' y='-1' width='4' height='4' fill='%23BFA15A'/%3E%3Cpath d='M0 3C5 7 5 14 0 17C-5 14 -5 7 0 3Z' fill='%23E7B53A'/%3E%3C/g%3E%3C/svg%3E");--fl:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='260' height='180' viewBox='0 0 260 180'%3E%3Cg transform='translate(40 36)'%3E%3Cpath d='M0 -11L2.4 -2.4L11 0L2.4 2.4L0 11L-2.4 2.4L-11 0L-2.4 -2.4Z' fill='%23F2C84B'/%3E%3C/g%3E%3Cg transform='translate(170 26) scale(.6)'%3E%3Cpath d='M0 -11L2.4 -2.4L11 0L2.4 2.4L0 11L-2.4 2.4L-11 0L-2.4 -2.4Z' fill='%23F2C84B'/%3E%3C/g%3E%3Cg transform='translate(108 96) scale(.75)'%3E%3Cpath d='M0 -11L2.4 -2.4L11 0L2.4 2.4L0 11L-2.4 2.4L-11 0L-2.4 -2.4Z' fill='%23F2C84B'/%3E%3C/g%3E%3Cg transform='translate(222 112)'%3E%3Cpath d='M0 -11L2.4 -2.4L11 0L2.4 2.4L0 11L-2.4 2.4L-11 0L-2.4 -2.4Z' fill='%23F2C84B'/%3E%3C/g%3E%3Cg transform='translate(34 144) scale(.55)'%3E%3Cpath d='M0 -11L2.4 -2.4L11 0L2.4 2.4L0 11L-2.4 2.4L-11 0L-2.4 -2.4Z' fill='%23F2C84B'/%3E%3C/g%3E%3C/svg%3E");--sn:radial-gradient(circle at 30px 40px,rgba(246,212,110,.95) 0 3px,transparent 3.8px),radial-gradient(circle at 120px 20px,rgba(246,212,110,.95) 0 2px,transparent 2.8px),radial-gradient(circle at 210px 70px,rgba(246,212,110,.95) 0 3.4px,transparent 4.2px),radial-gradient(circle at 70px 120px,rgba(246,212,110,.95) 0 2.2px,transparent 3px),radial-gradient(circle at 170px 150px,rgba(246,212,110,.95) 0 2.6px,transparent 3.4000000000000004px),radial-gradient(circle at 260px 130px,rgba(246,212,110,.95) 0 2px,transparent 2.8px),radial-gradient(circle at 20px 210px,rgba(246,212,110,.95) 0 2.6px,transparent 3.4000000000000004px),radial-gradient(circle at 110px 250px,rgba(246,212,110,.95) 0 3.2px,transparent 4px),radial-gradient(circle at 230px 230px,rgba(246,212,110,.95) 0 2.4px,transparent 3.2px),radial-gradient(circle at 150px 320px,rgba(246,212,110,.95) 0 2px,transparent 2.8px),radial-gradient(circle at 60px 330px,rgba(246,212,110,.95) 0 3px,transparent 3.8px),radial-gradient(circle at 280px 310px,rgba(246,212,110,.95) 0 3.2px,transparent 4px),radial-gradient(circle at 200px 370px,rgba(246,212,110,.95) 0 2.2px,transparent 3px),radial-gradient(circle at 20px 380px,rgba(246,212,110,.95) 0 2px,transparent 2.8px)}
TJSCSS;
		echo '<style id="tjs-xm-dress">' . ( tjs_xm_ny() ? $ny : $xmas ) . <<<'TJSCSS'
.xm-bar{position:relative;z-index:5;background:#05302B;color:#FFF9EA;text-align:center}
.xm-bar::before,.xm-bar::after,footer.site-footer::after{content:"";position:absolute;left:0;right:0;top:0;height:34px;background:var(--l1) 50% 0/240px 34px repeat-x;pointer-events:none}
.xm-bar::after{background-image:var(--l2);animation:xmTw 2.6s ease-in-out infinite alternate}footer.site-footer::after{top:3px;z-index:1;background:var(--l1) 50% 0/240px 34px repeat-x,var(--l2) 50% 0/240px 34px repeat-x}
.xm-bar span{text-wrap:balance}@media (min-width:1280px){.xm-bar{margin-top:97px}#content.site-content{margin-top:0!important}}@keyframes xmTw{from{opacity:.35}to{opacity:1}}
footer.site-footer{position:relative}
html body .xm-bar a{display:flex;flex-wrap:wrap;align-items:center;justify-content:center;gap:2px 16px;min-height:78px;padding:34px 20px 12px;color:#FFF9EA!important;font:600 16px/1.4 "DM Sans",system-ui,sans-serif;text-decoration:none!important}
html body .xm-bar a b{color:#F2C84B;text-decoration:underline;text-underline-offset:4px}html body .xm-bar a:hover b{color:#FFE28A}html body .xm-bar a:focus-visible{outline:3px solid #F2C84B;outline-offset:-5px}
html body .tjs-page-heading:not(.x)::before{content:"";position:absolute;inset:0;z-index:0;display:block;width:auto;height:auto;margin:0;border:0;border-radius:inherit;background:var(--fl) 0 0/260px 180px;opacity:.2;pointer-events:none}
html body .tjs-page-heading>*{position:relative;z-index:1}
.tjsh2 .hs-media::before,.tjscx .cx-hero .frame::before{content:"";position:absolute;z-index:1;left:0;right:0;top:-400px;bottom:0;background:var(--sn);background-size:300px 400px;opacity:.75;animation:xmSn 14s linear infinite;pointer-events:none}
.tjsh2 .hs-media{isolation:isolate}.tjsh2 .hs-media::after{z-index:2}@media (max-width:767px){.tjscx .cx-hero .frame::before{opacity:.3}}@media (min-width:1280px){html body .tjsh2 .hs-slide{min-height:clamp(500px,calc(100vh - 264px),720px)}}@keyframes xmSn{to{transform:translateY(400px)}}
@media (max-width:767px){html body .xm-bar a{font-size:15px;min-height:88px;padding:36px 14px 12px}}
@media (prefers-reduced-motion:reduce){.xm-bar::after,.tjsh2 .hs-media::before,.tjscx .cx-hero .frame::before{animation:none!important}}
.xm-fw{position:absolute;inset:0;width:100%;height:100%;pointer-events:none}
@media print{.xm-bar,.xm-fw{display:none}}
TJSCSS
		. '</style>';
	}, 100040 );
	add_action( 'template_redirect', function () {
		if ( ! tjs_xm_dress() || is_feed() || is_embed() ) {
			return;
		}
		ob_start( function ( $html ) {
			$mark = '<div id="content"';
			$at   = strpos( $html, $mark );
			if ( false === $at || false !== strpos( $html, 'class="xm-bar"' ) ) {
				return $html;
			}
			$here = 0 === strpos( (string) wp_parse_url( isset( $_SERVER['REQUEST_URI'] ) ? wp_unslash( $_SERVER['REQUEST_URI'] ) : '', PHP_URL_PATH ), '/holiday-specials' );
			$text = ( tjs_xm_ny() ? 'Happy New Year! ' : '' ) . 'Free gift wrapping and a handwritten note until 2 January';
			$bar  = '<div class="xm-bar"><a href="' . esc_url( $here ? home_url( '/product-category/gift-items/' ) : tjs_xm_url() ) . '"><span>' . $text . '</span><b>' . ( $here ? 'Shop all gifts' : ( tjs_xm_ny() ? 'See New Year gifts' : 'See Christmas gifts' ) ) . '</b></a></div>';
			return substr_replace( $html, $bar, $at, 0 );
		} );
	}, 2 );

	/* Fireworks behind the words of the New Year banner on the homepage, and for a few seconds on the gifts page (owner, 26 Dec: "put fireworks on that New Year").
	   They take no clicks, stop with the banner's pause button, on other slides and off screen, and never run for visitors who switch motion off. */
	add_action( 'wp_footer', function () {
		if ( ! tjs_xm_dress() || ! tjs_xm_ny() || ! ( is_front_page() || is_page( 'holiday-specials' ) ) ) {
			return;
		}
		echo '<script id="tjs-xm-fw">' . <<<'TJSJS'
(function(){if(matchMedia('(prefers-reduced-motion: reduce)').matches)return;var K=[[242,200,75],[255,232,168],[255,253,246],[242,200,75],[127,224,196]];
/* box: where the canvas goes; before: it is put in front of this element's layer; live(): show now?; secs: stop after this long (0 = as long as live) */
function fire(box,before,live,secs){var c=document.createElement('canvas'),x=c.getContext('2d'),P=[],Q=[],on=false,seen=true,next=0,last=0,t0=0,side=0,W=0,H=0;c.className='xm-fw';c.setAttribute('aria-hidden','true');box.insertBefore(c,before);
function size(){var d=Math.min(window.devicePixelRatio||1,1.5);W=c.clientWidth;H=c.clientHeight;c.width=W*d;c.height=H*d;x.setTransform(d,0,0,d,0,0);x.lineCap='round';}
function launch(){var m=W<768,u=[.44,.35,.5,.4,.47][side++%5],k=K[Math.floor(Math.random()*K.length)];Q.push({x:W*(m?.18+.64*Math.random():u+(Math.random()-.5)*.05),y:H*(m?.1+.2*Math.random():.17+.24*Math.random()),t:0,T:.55+Math.random()*.2,k:k});}
function burst(q){var m=W<768,n=m?66:108,s=(m?200:330)*(.78+Math.random()*.44),k2=K[Math.floor(Math.random()*K.length)],i,a,v;for(i=0;i<n;i++){a=6.2832*i/n+Math.random()*.09;v=s*[1,.8,.52][i%3]*(.92+Math.random()*.16);P.push({x:q.x,y:q.y,u:Math.cos(a)*v,v:Math.sin(a)*v,t:0,T:1.35+Math.random()*.75,o:[],k:i%3<2?q.k:k2,w:Math.random()*6});}}
function frame(n){if(!on)return;var d=Math.min((n-last)/1000,.05),i,p,a,f,e;last=n;x.clearRect(0,0,W,H);x.globalCompositeOperation='lighter';if(n>next&&(!secs||n-t0<secs*1000)){launch();next=n+620+Math.random()*420;}
for(i=Q.length;i--;){p=Q[i];p.t+=d;f=Math.min(p.t/p.T,1);e=1-Math.pow(1-f,2.4);a=H-(H-p.y)*e;x.strokeStyle='rgba(255,232,168,'+(.55*(1-f)+.12)+')';x.lineWidth=1.6;x.beginPath();x.moveTo(p.x,Math.min(H,a+26*(1-f)+4));x.lineTo(p.x,a);x.stroke();if(f>=1){Q.splice(i,1);burst(p);}}
f=Math.exp(-1.9*d);for(i=P.length;i--;){p=P[i];p.t+=d;if(p.t>=p.T){P.splice(i,1);continue;}p.u*=f;p.v=p.v*f+62*d;p.x+=p.u*d;p.y+=p.v*d;p.o.push(p.x,p.y);if(p.o.length>18)p.o.splice(0,2);a=1-Math.pow(p.t/p.T,2.2);if(p.t/p.T>.55)a*=.65+.35*Math.sin(p.t*24+p.w);x.strokeStyle='rgba('+p.k+','+(a*.42).toFixed(3)+')';x.lineWidth=1.5;x.beginPath();x.moveTo(p.o[0],p.o[1]);for(e=2;e<p.o.length;e+=2)x.lineTo(p.o[e],p.o[e+1]);x.stroke();x.fillStyle='rgba('+p.k+','+a.toFixed(3)+')';x.beginPath();x.arc(p.x,p.y,.7+1.1*a,0,6.2832);x.fill();}
if(secs&&n-t0>secs*1000&&!P.length&&!Q.length){x.clearRect(0,0,W,H);secs=-1;on=false;return;}requestAnimationFrame(frame);}
function look(){var w=seen&&!document.hidden&&secs>=0&&live();if(w===on)return;on=w;if(on){size();last=performance.now();if(!t0)t0=last;next=0;requestAnimationFrame(frame);}else{P=[];Q=[];x.clearRect(0,0,W,H);}}
if(window.IntersectionObserver)new IntersectionObserver(function(e){seen=e[0].isIntersecting;look();}).observe(box);window.addEventListener('resize',function(){if(on)size();});document.addEventListener('visibilitychange',look);return look;}
function start(){var h=document.querySelector('[data-tjs-hs]'),s=h&&h.querySelector('.hs-slide'),g=document.querySelector('.tjscx .cx-hero'),l;if(s){l=fire(s,s.querySelector('.w'),function(){return s.classList.contains('on')&&!h.classList.contains('is-paused');},0);new MutationObserver(l).observe(h,{attributes:true,subtree:true,attributeFilter:['class']});l();}
if(g)fire(g,null,function(){return true;},4)();}
if(document.readyState==='complete')start();else window.addEventListener('load',start,{once:true});})();
TJSJS
		. '</script>';
	}, 45 );

	/* Product pages: one line under the ready-by date */
	add_action( 'woocommerce_before_add_to_cart_form', function () {
		if ( tjs_xm_on() ) {
			echo '<p class="tjs-xml" style="margin:10px 0 14px;font:500 15px/1.5 \'DM Sans\',system-ui,sans-serif;color:#45605B"><a href="' . esc_url( tjs_xm_url() ) . '" style="color:#0B574C;font-weight:700;text-decoration:underline;text-underline-offset:3px">Free gift wrapping and a handwritten note</a> on orders until 2 January.</p>';
		}
	}, 6 );

	/* Checkout: where the gift message goes, and a private note for staff on each order */
	add_filter( 'woocommerce_checkout_fields', function ( $f ) {
		if ( tjs_xm_on() && isset( $f['order']['order_comments'] ) ) {
			$f['order']['order_comments']['label']       = 'Order notes and gift message';
			$f['order']['order_comments']['placeholder'] = 'Is it a gift? Write the words for your handwritten note here.';
		}
		return $f;
	}, 99 );
	add_action( 'woocommerce_checkout_order_created', function ( $order ) {
		if ( tjs_xm_on() && $order instanceof WC_Order ) {
			$order->add_order_note( 'Christmas and New Year offer: gift wrap this order for free, and include a handwritten note if the customer left a message.' );
		}
	}, 20 );
}
