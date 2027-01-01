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
		if ( isset( $_GET['tjs_val'] ) ) {
			return false;
		}
		$d = ( new DateTime( 'now', new DateTimeZone( 'Asia/Dubai' ) ) )->format( 'Y-m-d' );
		return $d >= '2026-12-24' && $d <= '2027-01-02';
	}
	/* Valentine's gifts 2027 (owner, 1 Jan 2027: "Build it"): fills the same page (/holiday-specials/, short address /valentines/) from 1 February (owner, 1 Jan 2027:
	   "just ready it up for when February arrives") to 14 February, Dubai time, and takes the first homepage slide. Every piece takes 10 working days in total, so orders up to Friday 29 January arrive by
	   Friday 12 February; after that the page says so. No price cuts and no gift wrapping offer. ?tjs_val=1 shows it for checking (add &tjs_late=1 for the
	   wording after 29 January). tjs_vl_live() returning false keeps it off for customers altogether. */
	function tjs_vl_live() {
		return true;
	}
	function tjs_vl_on() {
		if ( isset( $_GET['tjs_val'] ) ) {
			return true;
		}
		$d = ( new DateTime( 'now', new DateTimeZone( 'Asia/Dubai' ) ) )->format( 'Y-m-d' );
		return tjs_vl_live() && $d >= '2027-02-01' && $d <= '2027-02-14';
	}
	function tjs_vl_late() {
		return isset( $_GET['tjs_late'] ) || ( new DateTime( 'now', new DateTimeZone( 'Asia/Dubai' ) ) )->format( 'Y-m-d' ) > '2027-01-29';
	}
	add_action( 'send_headers', function () {
		if ( isset( $_GET['tjs_val'] ) ) {
			header( 'X-Robots-Tag: noindex, nofollow', true );
		}
	} );
	function tjs_vl_words() {
		$late = tjs_vl_late();
		return array(
			'eyebrow' => '14 February',
			'title'   => 'Valentine’s gifts',
			'tile'    => 'For Valentine’s Day',
			'lead'    => 'Hearts, rubies and flowers, each made to order in gold. ' . ( $late ? 'New orders arrive after 14 February, so we made a card to give on the day.' : 'Order by Friday 29 January and it arrives in time.' ),
			'seo'     => 'Valentine’s Day Jewellery Gifts in Dubai | The Jewels Store',
			'desc'    => 'Heart pendants, ruby rings and floral diamond jewellery, made to order in gold with free UAE delivery.' . ( $late ? '' : ' Order by 29 January 2027 for Valentine’s Day.' ),
			'slide_k' => $late ? '14 February' : 'Order by 29 January',
			'slide_p' => 'Hearts, rubies and flowers, made to order in gold and delivered free across the UAE.',
		);
	}
	/* Phones: the homepage slide keeps the ring clear of the blue fade behind the words */
	add_action( 'wp_head', function () {
		if ( tjs_vl_on() && is_front_page() ) {
			echo '<style id="tjs-vl-hero">@media (max-width:767px){html body:not(#t0):not(#t1):not(#t2):not(#t3):not(#t4) .tjsh2 .hs-slide.side.vl .hs-media::after{background:linear-gradient(0deg,#6FCFC7 0%,#6FCFC7 42%,rgba(111,207,199,.6) 50%,rgba(111,207,199,0) 60%)!important}html body .tjsh2 .hs-slide.vl .hs-media video{transform:translateY(-13%)}}</style>';
		}
	}, 100050 );
	function tjs_vl_cards( $list ) {
		$out = '';
		foreach ( $list as $id => $tag ) {
			$p = wc_get_product( $id );
			if ( $p && 'publish' === $p->get_status() ) {
				$out .= tjs_cx_card( $p, $tag, $p->get_price_html(), get_permalink( $id ), 'View piece' );
			}
		}
		return '<div class="cx-grid">' . $out . '</div>';
	}
	function tjs_vl_html( $links, $ready ) {
		$late = tjs_vl_late();
		$html = '<style id="tjs-vl-css">' . <<<'TJSCSS'
.tjscx .vl-g{margin:0 0 60px}html body .tjscx .vl-g>p{margin:0 0 22px;max-width:56ch;font-size:17px}
.tjscx .vl-w{display:grid;grid-template-columns:minmax(0,1.25fr) minmax(0,.75fr);gap:28px 56px;align-items:center;margin:0 0 60px;padding:44px;border-radius:26px;background:#6FCFC7}
html body .tjscx .vl-w h2,html body .tjscx .vl-w p,html body .tjscx .vl-w a{color:#10353F!important}html body .tjscx .vl-w p{max-width:54ch;font-size:17px}
.tjscx .vl-w ul{list-style:none;margin:0;padding:0;border-top:1px solid rgba(16,53,63,.3)}.tjscx .vl-w li{margin:0;padding:0;border-bottom:1px solid rgba(16,53,63,.3)}
html body .tjscx .vl-w li a{display:flex;align-items:center;justify-content:space-between;gap:14px;min-height:54px;font-size:16px;font-weight:700;text-decoration:none!important}html body .tjscx .vl-w li a::after{content:"→";flex:none;transition:transform .2s}html body .tjscx .vl-w li a:hover::after{transform:translateX(4px)}html body .tjscx .vl-w a:focus-visible{outline:3px solid #10353F;outline-offset:3px}
html body .xm-card.xm-card.xm-card{box-shadow:inset 0 0 0 10px #10353F,inset 0 0 0 11.5px #E2BE62!important}
@media (max-width:767px){html body .tjscx[data-cx=holiday] .cx-hero.cx-hero{min-height:0}html body .tjscx[data-cx=holiday] .cx-hero .w{display:flex!important;flex-direction:column-reverse;gap:24px;padding:0 0 32px!important}html body .tjscx[data-cx=holiday] .cx-hero .copy{width:100%;box-sizing:border-box;padding:0 18px}html body .tjscx[data-cx=holiday] .cx-hero .frame{position:relative!important;inset:auto!important;width:100%;aspect-ratio:5/4!important}html body:not(#t0):not(#t1):not(#t2):not(#t3):not(#t4) .tjscx[data-cx=holiday] .cx-hero .frame::after{display:none!important}html body .tjscx[data-cx=holiday] .cx-hero video{object-position:50% 46%}.tjscx .vl .xm-l{display:grid;grid-template-columns:1fr 1fr}html body .tjscx .vl .xm-l a{justify-content:center;padding:0 8px;text-align:center}}
@media (max-width:900px){.tjscx .vl-g{margin-bottom:44px}.tjscx .vl-w{grid-template-columns:minmax(0,1fr);padding:30px 20px;margin-bottom:44px}}
@media (prefers-reduced-motion:reduce){html body .tjscx .vl-w li a::after{transition:none}}
TJSCSS
		. '</style><div class="xm vl">' . ( $links ? '<nav class="xm-l" aria-label="Shop by budget" style="margin-top:0">' . $links . '</nav>' : '' );
		foreach ( array(
			array( 'Hearts', 'Heart-shaped stones, and heart outlines set with diamonds.', array( 5000 => 'Pendant', 4935 => 'Ring', 4971 => 'Earrings', 5015 => 'Ring' ) ),
			array( 'In red', 'Ruby and berry-red stones, each inside a halo of small diamonds.', array( 5011 => 'Ring', 5017 => 'Ring', 6025 => 'Pendant', 5130 => 'Ring' ) ),
			array( 'Flowers that last', 'Petals and clovers in diamonds, pink stones and sculpted gold.', array( 6472 => 'Ring', 4992 => 'Pendant', 5222 => 'Pendant', 5550 => 'Ring' ) ),
		) as $g ) {
			$html .= '<section class="vl-g"><h2>' . esc_html( $g[0] ) . '</h2><p>' . esc_html( $g[1] ) . '</p>' . tjs_vl_cards( $g[2] ) . '</section>';
		}
		return $html
			. '<section class="vl-w"><div>' . ( $late ? '<h2>Ordering after 29 January?</h2><p>Every piece is made to order and takes 10 working days in total, from making till delivery, so it will arrive after Valentine’s Day. Print the card below and give it on the day.</p>' : '<h2>Order by Friday 29 January</h2><p>Every piece is made to order and takes 10 working days in total, from making till delivery. Order by then and it arrives before Valentine’s Day, with free UAE delivery.</p>' ) . '</div>'
			. '<ul><li><a href="' . esc_url( home_url( '/find-your-ring-size-at-home/' ) ) . '">Find a ring size</a></li><li><a href="' . esc_url( home_url( '/bespoke/' ) ) . '">Design your own piece</a></li><li><a href="' . esc_url( home_url( '/product-category/gift-items/' ) ) . '">See all gifts</a></li></ul></section>'
			. '<section class="xm-mk"><div><h2>Something to give on the day</h2><p class="big">A gift ordered today is delivered by <b id="xmD">' . esc_html( $ready ) . '</b>. If you want to tell them before it arrives, print this card.</p><form id="xmF"><div class="xm-f"><div><label for="xmTo">Who is it for?</label><input id="xmTo" type="text" maxlength="28" autocomplete="off" placeholder="Their name"></div><div><label for="xmBy">Who is it from?</label><input id="xmBy" type="text" maxlength="28" autocomplete="off" placeholder="Your name"></div></div><button class="xm-b" type="submit">Print the card</button></form></div><div class="xm-card" aria-live="polite"><span class="a" id="xmA">For you</span><span class="m">Happy Valentine’s Day</span><span class="z">Something special is being made for you.</span><span class="z" id="xmZ">With love</span><span class="s">The Jewels Store, Dubai</span></div></section>'
			. '<p class="tm">Working days are Monday to Friday, without public holidays. Our usual <a href="' . esc_url( home_url( '/terms-conditions/' ) ) . '">Terms &amp; Conditions</a> apply.</p></div>';
	}
	function tjs_xm_ny() {
		/* ?tjs_ny=1 shows the New Year version early, for checking only */
		return isset( $_GET['tjs_ny'] ) || ( new DateTime( 'now', new DateTimeZone( 'Asia/Dubai' ) ) )->format( 'Y-m-d' ) >= '2026-12-26';
	}
	/* 31 Dec 2026, owner: take the whole website off and put it live at 12:00 AM on 1 January 2027 (Dubai time). Until then visitors get a short page with
	   a countdown and code 503, which tells search engines it is only for a while. Staff who are signed in see the normal site. The payment company's
	   messages, the thank-you page after paying and robots.txt keep working. It opens again by itself; ?tjs_closed=1 shows the page for checking. */
	function tjs_closed_left() {
		return ( new DateTime( '2027-01-01 00:00:00', new DateTimeZone( 'Asia/Dubai' ) ) )->getTimestamp() - time();
	}
	add_action( 'template_redirect', function () {
		$left = tjs_closed_left();
		$look = isset( $_GET['tjs_closed'] );
		if ( ! $look && ( $left <= 0 || current_user_can( 'edit_posts' ) || is_robots() || isset( $_GET['wc-api'] ) || isset( $_GET['wc-ajax'] ) || ( function_exists( 'is_wc_endpoint_url' ) && is_wc_endpoint_url( 'order-received' ) ) ) ) {
			return;
		}
		$left = max( 0, $left );
		if ( ! $look ) {
			status_header( 503 );
			header( 'Retry-After: ' . max( 60, $left ) );
		}
		nocache_headers();
		header( 'Content-Type: text/html; charset=UTF-8' );
		$logo = content_url( '/uploads/2026/09/the-jewels-store-logo-primary.png' );
		$icon = content_url( '/uploads/2026/09/cropped-the-jewels-store-logo-primary-192x192.png' );
		$box  = '';
		foreach ( array( array( 'h', 'hours', intdiv( $left, 3600 ) ), array( 'm', 'minutes', intdiv( $left % 3600, 60 ) ), array( 's', 'seconds', $left % 60 ) ) as $u ) {
			$box .= '<div><b id="' . $u[0] . '">' . sprintf( '%02d', $u[2] ) . '</b><span>' . $u[1] . '</span></div>';
		}
		echo '<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Back at midnight | The Jewels Store</title><link rel="icon" href="' . esc_url( $icon ) . '">'
			. '<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Philosopher:wght@400;700&display=swap"><style>*{box-sizing:border-box}body{margin:0;min-height:100vh;min-height:100svh;display:grid;place-items:center;padding:32px 20px;background:#fff;color:#10353F;font:400 18px/1.55 Philosopher,Georgia,serif;text-align:center}main{width:100%;max-width:640px}img{display:block;width:min(300px,76vw);height:auto;margin:0 auto 36px}h1{margin:0 0 14px;font-size:clamp(38px,8vw,60px);line-height:1.08;font-weight:700;text-wrap:balance}p{margin:0 auto;max-width:30em;text-wrap:balance}.c{display:grid;grid-template-columns:repeat(3,1fr);margin:34px 0 32px;padding:26px 8px;border-radius:20px;background:#6FCFC7}.c div+div{border-left:1px solid rgba(16,53,63,.28)}.c b{display:block;font-size:clamp(42px,12vw,72px);line-height:1;font-variant-numeric:tabular-nums lining-nums}.c span{display:block;margin-top:8px;font-size:16px}a.w{display:inline-flex;align-items:center;min-height:52px;margin-top:20px;padding:0 30px;border-radius:999px;background:#10353F;color:hsl(0 0% 100%);font-weight:700;text-decoration:none}a.w:hover{background:#1b4e5b}a.w:focus-visible{outline:3px solid #6FCFC7;outline-offset:3px}</style></head><body><main>'
			. '<img src="' . esc_url( $logo ) . '" alt="The Jewels Store"><h1>Back at midnight</h1><p>Our website is closed for a few hours. It opens again at 12:00 AM on Friday 1 January 2027, Dubai time.</p>'
			. '<div class="c" role="timer" aria-label="Time left until the website opens">' . $box . '</div>'
			. '<p>Have a question or an order with us? We’re on WhatsApp.</p><a class="w" href="https://wa.me/971585273600">Message us on WhatsApp</a></main>'
			. '<script>(function(){var end=Date.now()+' . (int) $left . '*1000,look=' . ( $look ? 1 : 0 ) . ',gone=0;function p(n){return(n<10?"0":"")+n}function t(){var s=Math.max(0,Math.ceil((end-Date.now())/1000));document.getElementById("h").textContent=p(Math.floor(s/3600));document.getElementById("m").textContent=p(Math.floor(s%3600/60));document.getElementById("s").textContent=p(s%60);if(!s&&!gone&&!look){gone=1;setTimeout(function(){location.reload()},1000+Math.random()*4000)}}t();setInterval(t,1000)})();</script></body></html>';
		exit;
	}, -1000 );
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
	/* 28 Dec 2026 (owner: "For Holiday Specials, put these after the 'Gifts we'd choose'"): gifts first, then the three offer lines and the print card. */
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
.tjscx .xm-of{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:36px;margin:64px 0 44px}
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
html body .tjscx .xm p.tm a{color:#0B574C!important;text-decoration:underline;text-underline-offset:3px}html body .tjscx .xm p.tm{max-width:80ch;font-size:15px;color:#5B6C68}
@media (max-width:900px){.tjscx .xm-of{grid-template-columns:minmax(0,1fr);gap:22px;margin:44px 0 34px}.tjscx .xm-mk{grid-template-columns:minmax(0,1fr);gap:28px;padding:26px 18px;margin-bottom:46px}}
@media (max-width:420px){.tjscx .xm-f{grid-template-columns:minmax(0,1fr)}.xm-card .m{margin:10px 0 12px;font-size:21px}.xm-card .s{margin-top:12px}}
.xm-out{display:none!important}
@media print{html:has(body.xm-p),body.xm-p{height:auto!important;min-height:0!important;padding:0!important;background:#fff!important}body.xm-p>*:not(.xm-out){display:none!important}body.xm-p>.xm-out{display:flex!important;width:178mm;max-width:100%;margin:12mm auto 0;box-shadow:inset 0 0 0 10px #0B574C,inset 0 0 0 11.5px #E2BE62}}
TJSCSS;
		$js = <<<'TJSJS'
(function(){var f=document.getElementById('xmF'),q=function(i){return document.getElementById(i);};if(!f)return;
function up(){var t=q('xmTo').value.trim(),n=q('xmBy').value.trim();q('xmA').textContent=t?'For '+t:'For you';q('xmZ').textContent=n?'With love, '+n:'With love';}
f.addEventListener('input',up);f.addEventListener('submit',function(e){e.preventDefault();up();var o=document.querySelector('.xm-out');if(o)o.remove();o=document.querySelector('.xm-card').cloneNode(true);o.classList.add('xm-out');o.removeAttribute('aria-live');document.body.appendChild(o);document.body.classList.add('xm-p');window.print();});window.addEventListener('afterprint',function(){document.body.classList.remove('xm-p');});
try{q('xmD').textContent=(function(n){var d=new Date(Date.now()+144e5),k;while(n>0){d.setUTCDate(d.getUTCDate()+1);k=(d.getUTCMonth()+1)+'-'+d.getUTCDate();if(d.getUTCDay()%6&&k!=='1-1'&&k!=='12-2'&&k!=='12-3')n--;}return d.toLocaleDateString('en-GB',{weekday:'long',day:'numeric',month:'long',timeZone:'UTC'}).replace(',','');})(10);}catch(e){}up();})();
TJSJS;
		$due = new DateTime( 'now', new DateTimeZone( 'Asia/Dubai' ) );
		for ( $left = 10; $left > 0; ) {
			$due->modify( '+1 day' );
			if ( (int) $due->format( 'N' ) < 6 && ! in_array( $due->format( 'n-j' ), array( '1-1', '12-2', '12-3' ), true ) ) {
				$left--;
			}
		}
		$ready = $due->format( 'l j F' );
		if ( tjs_vl_on() && ! tjs_xm_on() ) {
			return '<style id="tjs-xm-css">' . $css . '</style>' . tjs_vl_html( $links, $ready ) . '<script id="tjs-xm-js">' . $js . '</script>';
		}
		return '<style id="tjs-xm-css">' . $css . '</style><div class="xm"><section><h2>Gifts we’d choose</h2><p class="big">Hearts, bows and small diamonds that are easy to wear every day.</p>' . ( $links ? '<nav class="xm-l" aria-label="Shop by budget">' . $links . '</nav>' : '' ) . '<div class="cx-grid">' . $cards . '</div></section>'
			. '<div class="xm-of"><div><h3>Free gift wrapping</h3><p>With every order until 2 January. There is no code to enter.</p></div><div><h3>A note in your own words</h3><p>Write your message in the order notes at checkout, and we’ll copy it out by hand.</p></div><div><h3>Free UAE delivery</h3><p>On every piece, to the address you choose.</p></div></div>'
			. '<section class="xm-mk"><div><h2>' . esc_html( $day ) . '</h2><p class="big">Every piece is made for you, so a gift ordered today is delivered by <b id="xmD">' . esc_html( $ready ) . '</b>. Until it arrives, print this card and give them that.</p><form id="xmF"><div class="xm-f"><div><label for="xmTo">Who is it for?</label><input id="xmTo" type="text" maxlength="28" autocomplete="off" placeholder="Mum"></div><div><label for="xmBy">Who is it from?</label><input id="xmBy" type="text" maxlength="28" autocomplete="off" placeholder="Your name"></div></div><button class="xm-b" type="submit">Print the card</button></form></div><div class="xm-card" aria-live="polite"><span class="a" id="xmA">For you</span><span class="m">' . ( $ny ? 'Happy New Year' : 'Merry Christmas' ) . '</span><span class="z">Something special is being made for you.</span><span class="z" id="xmZ">With love</span><span class="s">The Jewels Store, Dubai</span></div></section>'
			. '<p class="tm">Free gift wrapping and one handwritten note per order, on orders placed from 24 December 2026 to 2 January 2027, UAE time. Our usual <a href="' . esc_url( home_url( '/terms-conditions/' ) ) . '">Terms &amp; Conditions</a> apply.</p></div><script id="tjs-xm-js">' . $js . '</script>';
	}

	/* Short addresses for messages and posts */
	add_action( 'template_redirect', function () {
		$p = trim( (string) wp_parse_url( isset( $_SERVER['REQUEST_URI'] ) ? wp_unslash( $_SERVER['REQUEST_URI'] ) : '', PHP_URL_PATH ), '/' );
		if ( is_404() && tjs_vl_on() && in_array( $p, array( 'valentines', 'valentines-day', 'valentine' ), true ) ) {
			wp_safe_redirect( tjs_xm_url(), 302 );
			exit;
		}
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
.xm-snow{position:fixed;inset:0;z-index:9500;width:100%;height:100%;pointer-events:none}
html.tjs-snow .tjsh2 .hs-media::before,html.tjs-snow .tjscx .cx-hero .frame::before{display:none}
html body .xm-bar .xm-sn{position:absolute;right:12px;bottom:10px;z-index:2;display:flex;align-items:center;justify-content:center;width:40px;height:40px;min-width:0;min-height:0;margin:0;padding:0;border:1px solid rgba(242,200,75,.55);border-radius:50%;background:transparent;color:#FFF9EA;cursor:pointer;box-shadow:none}
html body .xm-bar .xm-sn:hover{background:rgba(242,200,75,.16);color:#FFF9EA}html body .xm-bar .xm-sn:focus-visible{outline:3px solid #F2C84B;outline-offset:2px}
.xm-bar .xm-sn svg{display:block;width:18px;height:18px;fill:none;stroke:currentColor;stroke-width:2;stroke-linecap:round}.xm-bar .xm-sn .b,.xm-bar .xm-sn.is-off .a{display:none}.xm-bar .xm-sn.is-off .b{display:block}
@media (max-width:767px){html body .xm-bar a{padding-left:50px;padding-right:50px}html body .xm-bar .xm-sn{right:8px;width:36px;height:36px}}
@media print{.xm-snow,.xm-sn{display:none}}
@media print{.xm-bar,.xm-fw{display:none}}
TJSCSS
		. '</style>';
	}, 100040 );
	/* Countdown to New Year under the header, homepage only (owner, 29 Dec: "make it like a Countdown animation for this", with the logo). The gold ring round the
	   emblem fills through each minute. In the last 10 seconds it fills the screen, then the emblem and fireworks. After midnight it says Happy New Year, and it goes
	   with the rest on 3 January. Times are Dubai time. Test: ?tjs_cd=15 (seconds to go). To remove it, make this function return ''. */
	function tjs_xm_countdown() {
		$logo = tjs_xm_ny() && is_front_page() ? wp_get_attachment_url( 7460 ) : '';
		if ( ! $logo ) {
			return '';
		}
		return '<style id="tjs-xm-cd">' . <<<'TJSCSS'
.xm-cd{position:relative;z-index:4;display:flex;align-items:center;justify-content:center;gap:36px;min-height:100px;padding:6px 24px;background:#FFF9EF;color:#0B574C;border-bottom:1px solid #EADFC6;overflow:hidden}
.xm-cd[hidden]{display:none!important}
.cd-e{position:relative;flex:none;width:86px;height:86px;border-radius:50%;background:#FFFDF8}
html body .cd-e img{position:absolute;left:17%;top:17%;width:66%;height:66%;max-width:none;object-fit:contain}
.cd-e svg{position:absolute;inset:0;width:100%;height:100%;overflow:visible;transform:rotate(-90deg)}
.cd-e circle{fill:none;stroke:#EADFC6;stroke-width:1.6}
.cd-e .p{stroke:#D9A62E;stroke-width:3;stroke-linecap:round;stroke-dasharray:60 60;transition:stroke-dashoffset .5s cubic-bezier(.3,1.4,.5,1)}
.cd-e .s{position:absolute;inset:0;transition:transform .5s cubic-bezier(.3,1.4,.5,1)}
.cd-e .s::before{content:"";position:absolute;left:50%;top:-5px;width:16px;height:16px;margin-left:-8px;background:#D9A62E;clip-path:polygon(50% 0,60% 40%,100% 50%,60% 60%,50% 100%,40% 60%,0 50%,40% 40%);animation:cdTw 1s ease-in-out infinite alternate}
@keyframes cdTw{from{transform:scale(.8)}to{transform:scale(1.25)}}
.xm-cd .cd-k{margin:0;font:700 14px/1.4 "DM Sans",system-ui,sans-serif;color:#5B6B66}
.xm-cd .cd-k b{display:block;font:400 28px/1.15 Philosopher,Georgia,serif;color:#0B4A41}
.xm-cd .cd-k em{font-style:normal}
.cd-n{display:flex;gap:10px}
.cd-n>span{display:flex;flex-direction:column;align-items:center;min-width:74px;padding:9px 8px 7px;border-radius:12px;background:#05302B;color:#D9E6E0;font:600 13px/1.2 "DM Sans",system-ui,sans-serif}
.cd-n b{display:flex;justify-content:center;height:38px;overflow:hidden;font:400 36px/38px Philosopher,Georgia,serif;font-variant-numeric:lining-nums tabular-nums;color:#F8DC8A}
.cd-n i{position:relative;display:block;width:.62em;height:38px;font-style:normal;text-align:center}
.cd-n i u{position:absolute;inset:0;text-decoration:none}
.cd-n i .o{animation:cdO .42s cubic-bezier(.5,0,.3,1) forwards}.cd-n i .n{animation:cdN .42s cubic-bezier(.5,0,.3,1) both}
@keyframes cdO{to{transform:translateY(-100%);opacity:0}}@keyframes cdN{from{transform:translateY(100%);opacity:0}}
.xm-cd.done .cd-n{display:none}.xm-cd.done .cd-e .p{stroke-dashoffset:0!important;animation:cdR 1.8s ease-out both}@keyframes cdR{from{stroke-dashoffset:60}}
@media (min-width:1280px){html body .xm-cd+#content .tjsh2 .hs-slide{min-height:clamp(440px,calc(100vh - 364px),720px);padding-top:30px;padding-bottom:104px}}
@media (max-width:767px){.xm-cd{gap:12px;min-height:104px;padding:10px 12px;display:grid;grid-template-columns:76px minmax(0,1fr);grid-template-rows:auto auto;row-gap:6px;justify-content:stretch}.cd-e{width:76px;height:76px;grid-row:1/3}.xm-cd .cd-k{align-self:end;font-size:12px}.xm-cd .cd-k b{display:inline;font-size:20px;margin-right:6px}.xm-cd .cd-k em{display:none}.cd-n{gap:5px;align-self:start}.cd-n>span{flex:1 1 0;min-width:0;padding:5px 2px 4px;border-radius:9px;font-size:12px}.cd-n b,.cd-n i{height:26px}.cd-n b{font-size:24px;line-height:26px}.xm-cd.done .cd-e{grid-row:1}.xm-cd.done .cd-k{align-self:center;font-size:14px}.xm-cd.done .cd-k b{display:block;font-size:24px}}
dialog.cd-big{position:fixed;inset:0;width:100%;height:100%;max-width:none;max-height:none;margin:0;padding:0;border:0;background:radial-gradient(circle at 50% 42%,#0E5A4F 0%,#05302B 62%,#031F1C 100%);color:#FFF9EA;overflow:hidden}
dialog.cd-big[open]{display:flex;flex-direction:column;align-items:center;justify-content:center;gap:26px;animation:cdF .5s ease both}@keyframes cdF{from{opacity:0}}
dialog.cd-big::backdrop{background:#05302B}
.cd-big .cd-e{width:min(62vw,300px);height:min(62vw,300px);background:#FFF9EF;box-shadow:0 0 0 10px rgba(242,200,75,.12),0 24px 70px rgba(0,0,0,.4);z-index:1}
.cd-big .cd-e .p{stroke:#F2C84B;stroke-width:3.4;stroke-dasharray:10 10;transition:none}.cd-big .cd-e.go .p{animation:cdD 1s linear both}@keyframes cdD{from{stroke-dashoffset:0}to{stroke-dashoffset:10}}
.cd-big .num{position:absolute;inset:0;display:flex;align-items:center;justify-content:center;font:400 min(34vw,164px)/1 Philosopher,Georgia,serif;font-variant-numeric:lining-nums;color:#0B574C;animation:cdP 1s cubic-bezier(.2,1.3,.4,1) both}
@keyframes cdP{0%{transform:scale(1.7);opacity:0}28%{transform:scale(1);opacity:1}80%{transform:scale(1);opacity:1}100%{transform:scale(.86);opacity:0}}
html body .cd-big img{opacity:0}html body .cd-big.end img{opacity:1;animation:cdI 1s cubic-bezier(.2,1.4,.4,1) both}@keyframes cdI{from{transform:scale(.4) rotate(-12deg);opacity:0}}
.cd-big.end .cd-e .p{stroke-dashoffset:0;animation:cdE 1.6s ease-out both}@keyframes cdE{from{stroke-dashoffset:10}}
html body .cd-big .msg{position:relative;z-index:1;min-height:84px;margin:0;padding:0 20px;text-align:center;font:400 clamp(34px,7vw,64px)/1.1 Philosopher,Georgia,serif;color:#F8DC8A}
html body .cd-big .msg small{display:block;margin-top:10px;font:600 16px/1.5 "DM Sans",system-ui,sans-serif;color:#FFF9EA}
html body .cd-big button{position:absolute;z-index:3;right:16px;top:16px;width:46px;height:46px;min-width:0;min-height:0;margin:0;padding:0;border:1px solid rgba(255,249,234,.55);border-radius:50%;background:rgba(3,31,28,.5);color:#FFF9EA;font:400 24px/1 system-ui,sans-serif;cursor:pointer}
html body .cd-big button:focus-visible{outline:3px solid #F2C84B;outline-offset:3px}
@media (prefers-reduced-motion:reduce){.xm-cd *,.xm-cd *::before,.cd-big,.cd-big *{animation:none!important;transition:none!important}}
@media print{.xm-cd{display:none}}
TJSCSS
		. '</style><section class="xm-cd" aria-label="New Year countdown"><div class="cd-e" aria-hidden="true"><svg viewBox="0 0 100 100"><circle cx="50" cy="50" r="47"/><circle class="p" cx="50" cy="50" r="47" pathLength="60"/></svg><span class="s"></span><img src="' . esc_url( $logo ) . '" alt="" width="360" height="360"></div><p class="cd-k"><b>New Year 2027</b><span><em>Counting down, </em>Dubai time</span></p><div class="cd-n" role="timer"><span><b data-u="d"></b>days</span><span><b data-u="h"></b>hours</span><span><b data-u="m"></b>minutes</span><span><b data-u="s"></b>seconds</span></div></section><script>' . <<<'TJSJS'
(function(){var B=document.querySelector('.xm-cd');if(!B)return;var Z=Date.UTC(2026,11,31,20),OFF=Date.UTC(2027,0,2,20),q=/[?&]tjs_cd=(\d{1,7})/.exec(location.search),add=q?Z-q[1]*1000-Date.now():0;
var still=matchMedia('(prefers-reduced-motion: reduce)').matches,E=B.querySelector('.cd-e'),R=E.querySelector('.p'),S=E.querySelector('.s'),N=B.querySelector('.cd-n'),big=null,last=-1,shown=0,turn=null,over=false;
function now(){return Date.now()+add;}
function put(u,v,min){var b=N.querySelector('[data-u='+u+']'),t=String(v);while(t.length<min)t='0'+t;if(b.getAttribute('data-v')===t)return;var p=b.getAttribute('data-v')||'';b.setAttribute('data-v',t);while(b.children.length>t.length)b.removeChild(b.lastChild);
for(var i=0;i<t.length;i++){var c=b.children[i];if(!c){c=document.createElement('i');b.appendChild(c);}var o=p.length===t.length?p.charAt(i):'';if(o===t.charAt(i))continue;c.textContent='';if(o&&!still){var w=document.createElement('u');w.className='o';w.textContent=o;c.appendChild(w);}var n=document.createElement('u');if(o&&!still)n.className='n';n.textContent=t.charAt(i);c.appendChild(n);}}
function done(){if(B.classList.contains('done'))return;B.classList.add('done');B.querySelector('.cd-k').innerHTML='<b>Happy New Year 2027</b><span>Wishing you a bright year from all of us</span>';S.style.transform='none';}
function free(){var a=document.activeElement;return!document.hidden&&!document.querySelector('dialog[open]')&&!(a&&/^(INPUT|TEXTAREA|SELECT)$/.test(a.tagName));}
function open(){shown=1;if(still||!window.HTMLDialogElement||!free())return;big=document.createElement('dialog');big.className='cd-big';big.setAttribute('aria-label','New Year countdown');var e=E.cloneNode(true),m=document.createElement('p'),x=document.createElement('button');e.querySelector('.s').remove();e.querySelector('.p').setAttribute('pathLength','10');e.querySelector('.p').removeAttribute('style');m.className='msg';m.setAttribute('role','status');x.type='button';x.setAttribute('aria-label','Close');x.textContent='\u00d7';x.onclick=function(){big.close();};big.appendChild(e);big.appendChild(m);big.appendChild(x);big.addEventListener('close',function(){big.remove();big=null;});document.body.appendChild(big);big.showModal();}
function beat(n){if(!big)return;var e=big.querySelector('.cd-e'),o=e.querySelector('.num');if(o)o.remove();o=document.createElement('span');o.className='num';o.textContent=n;e.appendChild(o);e.classList.remove('go');void e.offsetWidth;e.classList.add('go');}
function party(){if(!big)return;var e=big.querySelector('.cd-e'),o=e.querySelector('.num'),d=big;if(o)o.remove();e.classList.remove('go');big.classList.add('end');big.querySelector('.msg').innerHTML='Happy New Year 2027<small>From all of us at The Jewels Store</small>';if(window.tjsFire)window.tjsFire(big,big.firstChild,function(){return true;},9,true)();setTimeout(function(){if(d.open)d.close();},12000);}
function tick(){clearTimeout(turn);var t=now(),l=Math.ceil((Z-t)/1000);if(t>=OFF){B.hidden=true;return;}if(l<=0){if(!over){over=true;done();party();}turn=setTimeout(tick,60000);return;}
if(l!==last){var s=l%60;put('d',Math.floor(l/86400),1);put('h',Math.floor(l/3600)%24,2);put('m',Math.floor(l/60)%60,2);put('s',s,2);
/* the ring fills through each minute; the star rides its tip and never spins back */
var f=(60-s)%60,k=Math.floor((Z/1000-l)/60);R.style.strokeDashoffset=60-f;S.style.transform='rotate('+(((k-(tick.k===undefined?(tick.k=k):tick.k))*360)+f*6)+'deg)';
if(l<=10){if(!shown)open();beat(l);}last=l;}
turn=setTimeout(tick,Math.max(30,(Z-now())-(l-1)*1000+8));}
document.addEventListener('visibilitychange',function(){if(!document.hidden)tick();});tick();})();
TJSJS
		. '</script>';
	}
	add_action( 'template_redirect', function () {
		if ( ! tjs_xm_dress() || is_feed() || is_embed() ) {
			return;
		}
		$count = tjs_xm_countdown();
		ob_start( function ( $html ) use ( $count ) {
			$mark = '<div id="content"';
			$at   = strpos( $html, $mark );
			if ( false === $at || false !== strpos( $html, 'class="xm-bar"' ) ) {
				return $html;
			}
			$here = 0 === strpos( (string) wp_parse_url( isset( $_SERVER['REQUEST_URI'] ) ? wp_unslash( $_SERVER['REQUEST_URI'] ) : '', PHP_URL_PATH ), '/holiday-specials' );
			$text = ( tjs_xm_ny() ? 'Happy New Year! ' : '' ) . 'Free gift wrapping and a handwritten note until 2 January';
			$bar  = '<div class="xm-bar"><a href="' . esc_url( $here ? home_url( '/product-category/gift-items/' ) : tjs_xm_url() ) . '"><span>' . $text . '</span><b>' . ( $here ? 'Shop all gifts' : ( tjs_xm_ny() ? 'See New Year gifts' : 'See Christmas gifts' ) ) . '</b></a><button type="button" class="xm-sn" hidden><svg class="a" viewBox="0 0 24 24" aria-hidden="true"><path d="M8.5 5v14M15.5 5v14"/></svg><svg class="b" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 2.5v19M3.8 7.2l16.4 9.6M3.8 16.8l16.4-9.6M9.5 4l2.5 2.3L14.5 4M9.5 20l2.5-2.3 2.5 2.3"/></svg></button></div>';
			return substr_replace( $html, $bar . $count, $at, 0 );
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
function fire(box,before,live,secs,wide){var c=document.createElement('canvas'),x=c.getContext('2d'),P=[],Q=[],on=false,seen=true,next=0,last=0,t0=0,side=0,W=0,H=0;c.className='xm-fw';c.setAttribute('aria-hidden','true');box.insertBefore(c,before);
function size(){var d=Math.min(window.devicePixelRatio||1,1.5);W=c.clientWidth;H=c.clientHeight;c.width=W*d;c.height=H*d;x.setTransform(d,0,0,d,0,0);x.lineCap='round';}
function launch(){var m=W<768,u=[.44,.35,.5,.4,.47][side++%5],k=K[Math.floor(Math.random()*K.length)];Q.push({x:W*(m||wide?.12+.76*Math.random():u+(Math.random()-.5)*.05),y:H*(m?.1+.2*Math.random():.17+.24*Math.random()),t:0,T:.55+Math.random()*.2,k:k});}
function burst(q){var m=W<768,n=m?66:108,s=(m?200:330)*(.78+Math.random()*.44),k2=K[Math.floor(Math.random()*K.length)],i,a,v;for(i=0;i<n;i++){a=6.2832*i/n+Math.random()*.09;v=s*[1,.8,.52][i%3]*(.92+Math.random()*.16);P.push({x:q.x,y:q.y,u:Math.cos(a)*v,v:Math.sin(a)*v,t:0,T:1.35+Math.random()*.75,o:[],k:i%3<2?q.k:k2,w:Math.random()*6});}}
function frame(n){if(!on)return;var d=Math.min((n-last)/1000,.05),i,p,a,f,e;last=n;x.clearRect(0,0,W,H);x.globalCompositeOperation='lighter';if(n>next&&(!secs||n-t0<secs*1000)){launch();next=n+(wide?260:620)+Math.random()*420;}
for(i=Q.length;i--;){p=Q[i];p.t+=d;f=Math.min(p.t/p.T,1);e=1-Math.pow(1-f,2.4);a=H-(H-p.y)*e;x.strokeStyle='rgba(255,232,168,'+(.55*(1-f)+.12)+')';x.lineWidth=1.6;x.beginPath();x.moveTo(p.x,Math.min(H,a+26*(1-f)+4));x.lineTo(p.x,a);x.stroke();if(f>=1){Q.splice(i,1);burst(p);}}
f=Math.exp(-1.9*d);for(i=P.length;i--;){p=P[i];p.t+=d;if(p.t>=p.T){P.splice(i,1);continue;}p.u*=f;p.v=p.v*f+62*d;p.x+=p.u*d;p.y+=p.v*d;p.o.push(p.x,p.y);if(p.o.length>18)p.o.splice(0,2);a=1-Math.pow(p.t/p.T,2.2);if(p.t/p.T>.55)a*=.65+.35*Math.sin(p.t*24+p.w);x.strokeStyle='rgba('+p.k+','+(a*.42).toFixed(3)+')';x.lineWidth=1.5;x.beginPath();x.moveTo(p.o[0],p.o[1]);for(e=2;e<p.o.length;e+=2)x.lineTo(p.o[e],p.o[e+1]);x.stroke();x.fillStyle='rgba('+p.k+','+a.toFixed(3)+')';x.beginPath();x.arc(p.x,p.y,.7+1.1*a,0,6.2832);x.fill();}
if(secs&&n-t0>secs*1000&&!P.length&&!Q.length){x.clearRect(0,0,W,H);secs=-1;on=false;return;}requestAnimationFrame(frame);}
function look(){var w=seen&&!document.hidden&&secs>=0&&live();if(w===on)return;on=w;if(on){size();last=performance.now();if(!t0)t0=last;next=0;requestAnimationFrame(frame);}else{P=[];Q=[];x.clearRect(0,0,W,H);}}
if(window.IntersectionObserver)new IntersectionObserver(function(e){seen=e[0].isIntersecting;look();}).observe(box);window.addEventListener('resize',function(){if(on)size();});document.addEventListener('visibilitychange',look);return look;}
window.tjsFire=fire;
function start(){var h=document.querySelector('[data-tjs-hs]'),s=h&&h.querySelector('.hs-slide'),g=document.querySelector('.tjscx .cx-hero'),l;if(s){l=fire(s,s.querySelector('.w'),function(){return s.classList.contains('on')&&!h.classList.contains('is-paused');},0);new MutationObserver(l).observe(h,{attributes:true,subtree:true,attributeFilter:['class']});l();}
if(g)fire(g,null,function(){return true;},4)();}
if(document.readyState==='complete')start();else window.addEventListener('load',start,{once:true});})();
TJSJS
		. '</script>';
	}, 45 );

	/* Snow over every festive page, swirling like a snow globe (owner, 28 Dec: "make the snow global and interactive", "put more snow, make it like a
	   snow-globe"). The mouse sweeps the flakes along and scrolling shakes the globe. On the homepage only, a click or a tap sends up a firework. It takes no clicks itself, can be paused in the New Year bar (remembered), thins out on
	   slow computers, and never runs for visitors who switch motion off or save data. */
	add_action( 'wp_footer', function () {
		if ( ! tjs_xm_dress() ) {
			return;
		}
		echo '<script id="tjs-xm-snow">' . <<<'TJSJS'
(function(){if(window.__tjsSnow||matchMedia('(prefers-reduced-motion: reduce)').matches||(navigator.connection&&navigator.connection.saveData))return;window.__tjsSnow=1;
var root=document.documentElement,btn=document.querySelector('.xm-sn'),off=false,c,x,W=0,H=0,D=1,k=1,F=[],R=[],P=[],m={x:-1e4,y:-1e4,u:0,v:0,t:0},gust=0,sy=0,last=0,run=false,slow=0,cap=1,sw=1,home=document.body.classList.contains('home'),S=[],phone=matchMedia('(pointer:coarse)').matches;
try{off=localStorage.getItem('tjsSnow')==='off';}catch(e){}
/* soft white flakes with a faint green-grey shade under them, so they show on cream as well as on dark photos */
function sprite(n){var s=document.createElement('canvas'),q=s.getContext('2d'),g,i,a;s.width=s.height=64;if(n<2){a=n?.3:.52;g=q.createRadialGradient(33,36,0,33,36,28);g.addColorStop(0,'rgba(74,116,110,'+a+')');g.addColorStop(.62,'rgba(74,116,110,'+a*.62+')');g.addColorStop(1,'rgba(74,116,110,0)');q.fillStyle=g;q.fillRect(0,0,64,64);g=q.createRadialGradient(31,29,0,31,29,27);g.addColorStop(0,'rgba(255,255,255,'+(n?.85:1)+')');g.addColorStop(n?.35:.6,'rgba(255,255,255,'+(n?.62:.97)+')');g.addColorStop(1,'rgba(255,255,255,0)');q.fillStyle=g;q.fillRect(0,0,64,64);return s;}
q.translate(32,32);q.lineCap='round';for(a=0;a<2;a++){q.strokeStyle=a?'#fff':'rgba(96,134,128,.5)';q.lineWidth=a?4:7.5;for(i=0;i<6;i++){q.beginPath();q.moveTo(0,0);q.lineTo(0,-26);q.moveTo(-7,-22);q.lineTo(0,-15);q.lineTo(7,-22);q.stroke();q.rotate(Math.PI/3);}}return s;}
function flake(top){var z=Math.pow(Math.random(),2.1),n=z>.78?1:(Math.random()<.16&&z>.25?2:0);return{x:Math.random()*W,y:top?-20-Math.random()*60:Math.random()*H,z:z,r:(n===1?5+z*5:n===2?5+z*4:2+z*4.6),n:n,a:n===1?.62:.72+Math.random()*.25,q:n===2?1:.68+Math.random()*.32,p:Math.random()*6.28,o:Math.random()*6.28,s:(Math.random()-.5)*1.1,u:0,v:0};}
function size(){var b=c.getBoundingClientRect();W=b.width;H=b.height;D=Math.min(window.devicePixelRatio||1,phone?1.5:1.25);c.width=Math.round(W*D);c.height=Math.round(H*D);var n=Math.round(Math.max(130,Math.min(520,W*H/(phone?2100:2500)))*cap);while(F.length<n)F.push(flake(false));F.length=n;}
function shoot(px,py){if(R.length+P.length>520)return;var C=[[214,150,24],[12,138,112],[226,170,52],[200,48,78],[232,186,84]],i=Math.floor(Math.random()*C.length);R.push({x:px,y:py,x0:px+(Math.random()-.5)*90,t:0,T:Math.min(.52,.26+(H-py)/H*.3),k:C[i],j:C[(i+1+Math.floor(Math.random()*3))%C.length]});go();}
function burst(q){var n=phone?46:78,s=phone?170:255,i,a,v,f,d,e;for(i=0;i<n;i++){a=6.2832*i/n+Math.random()*.1;v=s*[1,.76,.48][i%3]*(.9+Math.random()*.2);P.push({x:q.x,y:q.y,u:Math.cos(a)*v,v:Math.sin(a)*v,t:0,T:.95+Math.random()*.6,o:[],k:i%3<2?q.k:q.j,w:Math.random()*6});}
for(i=0;i<F.length;i++){f=F[i];a=f.x-q.x;v=f.y-q.y;d=Math.sqrt(a*a+v*v)||1;if(d<260){e=(1-d/260)*330;f.u+=a/d*e;f.v+=v/d*e;}}}
function frame(now){if(!run)return;var dt=Math.min((now-last)/1000,.05),raw=now-last,t=now/1000,i,f,p,a,b,d,e,g,h,w;last=now;
/* slow computer: fewer flakes, then none */
slow=raw>34&&raw<400?slow+1:Math.max(0,slow-.5);if(slow>70){slow=0;cap*=.5;if(cap<.2){stop(true);return;}size();}
x.setTransform(D,0,0,D,0,0);x.clearRect(0,0,W,H);w=Math.sin(t*.23)*9+Math.sin(t*.071+1)*8;e=Math.exp(-3.2*dt);m.u*=e;m.v*=e;gust*=Math.exp(-2.4*dt);h=Math.sqrt(m.u*m.u+m.v*m.v);g=Math.exp(-1.6*dt);sw=Math.min(1,Math.max(.14,sw*Math.exp(-.3*dt)+h*dt*.0011));
if(!off)for(i=0;i<F.length;i++){f=F[i];if(h>12){a=f.x-m.x;b=f.y-m.y;d=Math.sqrt(a*a+b*b)||1;if(d<250){e=Math.pow(1-d/250,1.5)*dt*5.5;p=(m.u*b-m.v*a)>0?1:-1;f.u+=(m.u+p*-b/d*h*-.45)*e;f.v+=(m.v+p*a/d*h*-.45)*e;}}
/* snow globe: the whole screen turns and curls, hard after a shake (page opened, quick mouse, scrolling), gently when it settles */
p=(f.x/W-.5)*2;d=(f.y/H-.5)*2;e=sw*(.55+f.z*.8);a=e*(-d*170+Math.cos(f.y*.0075+t*.9+f.p*.4)*95+Math.cos(f.y*.017-t*1.4)*45);b=e*(p*150-sw*70+Math.sin(f.x*.0068-t*.8+f.p*.4)*105+Math.sin(f.x*.016+t*1.2)*45);f.u=a+(f.u-a)*g;f.v=b+(f.v-b)*g;b=Math.sqrt(f.u*f.u+f.v*f.v);if(b>560){f.u*=560/b;f.v*=560/b;}f.x+=(f.u+(w+Math.sin(t*.8+f.p)*13)*(.45+f.z))*dt;f.y+=(f.v+(26+58*f.z)+gust*(.3+f.z))*dt;f.o+=(f.s+b*.006)*dt;
if(f.y>H+24)F[i]=f=flake(true);else if(f.y<-40){f.y=H+20;f.x=Math.random()*W;}if(f.x<-24)f.x=W+20;else if(f.x>W+24)f.x=-20;
a=Math.cos(f.o)*f.r/32;b=Math.sin(f.o)*f.r/32;x.globalAlpha=f.a;x.setTransform(D*a,D*b,-D*b*f.q,D*a*f.q,D*f.x,D*f.y);x.drawImage(S[f.n],-32,-32);}
x.setTransform(D,0,0,D,0,0);x.globalAlpha=1;x.lineCap='round';
for(i=R.length;i--;){p=R[i];p.t+=dt;a=Math.min(p.t/p.T,1);b=1-Math.pow(1-a,2);d=p.x0+(p.x-p.x0)*b;e=H-(H-p.y)*b;x.strokeStyle='rgba('+p.k+','+(.75-.4*a)+')';x.lineWidth=2;x.beginPath();x.moveTo(d+(p.x0-p.x)*.05,Math.min(H,e+34*(1-a)+6));x.lineTo(d,e);x.stroke();if(a>=1){R.splice(i,1);burst(p);}}
g=Math.exp(-2.1*dt);for(i=P.length;i--;){p=P[i];p.t+=dt;if(p.t>=p.T){P.splice(i,1);continue;}p.u*=g;p.v=p.v*g+78*dt;p.x+=p.u*dt;p.y+=p.v*dt;p.o.push(p.x,p.y);if(p.o.length>16)p.o.splice(0,2);a=1-Math.pow(p.t/p.T,2.2);if(p.t/p.T>.55)a*=.65+.35*Math.sin(p.t*24+p.w);x.strokeStyle='rgba('+p.k+','+(a*.5).toFixed(3)+')';x.lineWidth=1.7;x.beginPath();x.moveTo(p.o[0],p.o[1]);for(b=2;b<p.o.length;b+=2)x.lineTo(p.o[b],p.o[b+1]);x.stroke();x.fillStyle='rgba('+p.k+','+a.toFixed(3)+')';x.beginPath();x.arc(p.x,p.y,1.1+1.3*a,0,6.2832);x.fill();x.fillStyle='rgba(255,250,232,'+(a*.9).toFixed(3)+')';x.beginPath();x.arc(p.x,p.y,.5+.5*a,0,6.2832);x.fill();}
if(off&&!P.length&&!R.length){stop();return;}requestAnimationFrame(frame);}
function go(){if(run||document.hidden)return;run=true;last=performance.now();requestAnimationFrame(frame);}
function stop(gone){run=false;if(x){x.setTransform(1,0,0,1,0,0);x.clearRect(0,0,c.width,c.height);}if(gone){off=true;root.classList.remove('tjs-snow');if(btn)btn.hidden=true;}}
function label(){if(!btn)return;btn.hidden=false;btn.setAttribute('aria-label',(off?'Start':'Pause')+' the snow'+(home?' and fireworks':''));btn.title=btn.getAttribute('aria-label');btn.classList.toggle('is-off',off);}
function start(){c=document.createElement('canvas');c.className='xm-snow';c.setAttribute('aria-hidden','true');document.body.appendChild(c);x=c.getContext('2d');if(!x){c.remove();return;}S=[sprite(0),sprite(1),sprite(2)];root.classList.add('tjs-snow');size();label();if(!off)go();
if(btn)btn.addEventListener('click',function(){off=!off;try{localStorage.setItem('tjsSnow',off?'off':'on');}catch(e){}label();sw=1;if(off){R=[];P=[];}else go();});
window.addEventListener('resize',size);document.addEventListener('visibilitychange',function(){if(document.hidden)run=false;else if(!off)go();});
var hx=0,hy=0,ht=0,dn=null;function at(e){var b=c.getBoundingClientRect(),z=W/(b.width||W);return[(e.clientX-b.left)*z,(e.clientY-b.top)*z];}
window.addEventListener('pointermove',function(e){if(off)return;var q=at(e),n=performance.now(),d=(n-ht)/1000;if(d>.004&&d<.15){m.u+=(Math.max(-1500,Math.min(1500,(q[0]-hx)/d))-m.u)*.35;m.v+=(Math.max(-1500,Math.min(1500,(q[1]-hy)/d))-m.v)*.35;}if(d>.004){hx=q[0];hy=q[1];ht=n;}m.x=q[0];m.y=q[1];},{passive:true});
sy=window.scrollY;window.addEventListener('scroll',function(){var n=window.scrollY,d=n-sy;sy=n;sw=Math.min(1,sw+Math.min(Math.abs(d),160)*.0016);if(Math.abs(d)<400)gust=Math.max(-260,Math.min(260,gust-d*1.1));},{passive:true});
if(!home)return;
/* homepage only: a click or a tap (not a scroll) sends up a firework; not while filling in a form, choosing options, or in the menu, search, basket or photo viewer */
window.addEventListener('pointerdown',function(e){dn=e.isPrimary&&e.button===0?{x:e.clientX,y:e.clientY,t:performance.now()}:null;},{passive:true});window.addEventListener('pointercancel',function(){dn=null;},{passive:true});
window.addEventListener('pointerup',function(e){var d=dn,g=e.target;dn=null;if(off||!d||!g||!g.closest||Math.abs(e.clientX-d.x)+Math.abs(e.clientY-d.y)>12||performance.now()-d.t>600)return;if(g.closest('form,input,select,textarea,label,iframe,video,[role=dialog],[aria-modal],.xm-sn,.tjs-nf,.pswp,.velvet-offcanvas-drawer,.rtsb-drawer-container,#masthead,#tjs-product-search-overlay,.tjs-size-modal,[class*=cookiez],[id*=cookiez],#wpadminbar'))return;var q=at(e);shoot(q[0],q[1]);},{passive:true});
}
function wait(){(window.requestIdleCallback||function(f){setTimeout(f,300);})(start,{timeout:1500});}
if(document.readyState==='complete')wait();else window.addEventListener('load',wait,{once:true});})();
TJSJS
		. '</script>';
	}, 46 );

	/* 28 Dec 2026 (owner: "Can you make a pop-up for the New Year? after 2nd of Jan, we take the festivities off"): shown once to each visitor, five seconds after a
	   page opens; not on the cart, checkout, account or New Year page. It ends after 2 January with everything else here (the script checks the date too, for pages
	   kept in a cache). See it again: ?tjs_pop=1. */
	add_action( 'wp_footer', function () {
		if ( ! tjs_xm_dress() || ! tjs_xm_ny() || is_page( 'holiday-specials' ) || ( function_exists( 'is_account_page' ) && is_account_page() ) ) {
			return;
		}
		echo '<style id="tjs-xm-pop-css">' . <<<'TJSCSS'
html body dialog.xm-pop{box-sizing:border-box;width:min(820px,calc(100% - 32px));max-width:none;max-height:calc(100dvh - 32px);margin:auto;padding:0;border:1px solid rgba(242,200,75,.6);border-radius:26px;background:radial-gradient(70% 90% at 90% 0%,rgba(38,176,152,.3),transparent 70%),linear-gradient(140deg,#05302B,#0A5148);color:#FFF9EA;overflow:hidden auto;box-shadow:0 40px 100px rgba(2,18,16,.55)}
html body dialog.xm-pop:not([open]){display:none}html body dialog.xm-pop[open]{display:grid;grid-template-columns:minmax(0,.86fr) minmax(0,1fr);animation:xmPop .45s cubic-bezier(.2,.8,.2,1)}
dialog.xm-pop::backdrop{background:rgba(3,20,18,.66);animation:xmFade .3s}@keyframes xmPop{from{opacity:0;transform:translateY(26px) scale(.97)}}@keyframes xmFade{from{opacity:0}}
.xm-pop:focus{outline:none}.xm-pop .im{position:relative;min-height:430px;overflow:hidden;background:#04211E}html body .xm-pop .im img{position:absolute;inset:0;width:100%;height:100%;max-width:none;object-fit:cover;object-position:50% 30%}
.xm-pop .tx{position:relative;display:flex;flex-direction:column;justify-content:center;padding:58px 40px 38px}.xm-pop .tx::before,.xm-pop .tx::after{content:"";position:absolute;left:0;right:0;top:0;height:34px;background:var(--l1) 50% 0/240px 34px repeat-x}.xm-pop .tx::after{background-image:var(--l2);animation:xmTw 2.6s ease-in-out infinite alternate}
html body .xm-pop .k{margin:0 0 10px;font:700 13px/1.4 "DM Sans",system-ui,sans-serif;letter-spacing:.12em;text-transform:uppercase;color:#F2C84B}
html body .xm-pop h2{margin:0 0 14px;padding:0;font:700 clamp(34px,4.4vw,46px)/1.08 Philosopher,Georgia,serif;color:#FFF9EA}html body .xm-pop h2::after{display:none}
html body .xm-pop p.t{margin:0 0 26px;font:500 17px/1.6 "DM Sans",system-ui,sans-serif;color:#E4EFEB}
html body .xm-pop .go{display:flex;align-items:center;justify-content:center;min-height:52px;padding:0 24px;border-radius:999px;background:linear-gradient(100deg,#F8E29A,#EFC04A 55%,#F6DA83);color:#10312D!important;font:700 16px/1.2 "DM Sans",system-ui,sans-serif;text-decoration:none!important}html body .xm-pop .go:hover{background:#FFDC6E}
html body .xm-pop button.no{min-height:48px;margin:8px 0 0;padding:0 20px;border:0;border-radius:999px;background:none!important;color:#FFF9EA!important;font:600 16px/1.2 "DM Sans",system-ui,sans-serif;letter-spacing:0;text-transform:none;text-decoration:underline;text-underline-offset:4px;box-shadow:none;cursor:pointer}
html body .xm-pop button.x{position:absolute;z-index:3;right:14px;top:14px;display:grid;place-items:center;width:44px;height:44px;min-width:0;min-height:0;margin:0;padding:0;border:1px solid rgba(255,249,234,.4);border-radius:50%;background:rgba(5,48,43,.82)!important;color:#FFF9EA!important;box-shadow:none;cursor:pointer}html body .xm-pop button.x:hover{background:#0B574C!important}html body .xm-pop button.x svg{width:18px;height:18px;fill:none;stroke:currentColor;stroke-width:2;stroke-linecap:round}
html body .xm-pop a:focus-visible,html body .xm-pop button:focus-visible{outline:3px solid #F2C84B;outline-offset:3px}
.xm-pop .fw{position:absolute;width:150px;height:150px;pointer-events:none;fill:none;stroke-width:2.4;stroke-linecap:round;stroke-dasharray:15 70;stroke-dashoffset:15;opacity:0;animation:xmBu 3.4s ease-out infinite}.xm-pop .fw.a{left:4%;top:5%;stroke:#F8DC84}.xm-pop .fw.b{right:2%;top:24%;width:110px;height:110px;stroke:#8FE3CF;animation-delay:1.1s}.xm-pop .fw.c{left:26%;top:38%;width:92px;height:92px;stroke:#FFF3D0;animation-delay:2.1s}
@keyframes xmBu{0%{stroke-dashoffset:15;opacity:0}6%{opacity:1}34%{stroke-dashoffset:-42;opacity:.9}52%,100%{stroke-dashoffset:-50;opacity:0}}
@media (max-width:700px){html body dialog.xm-pop{width:min(400px,calc(100% - 32px));border-radius:22px}html body dialog.xm-pop[open]{grid-template-columns:minmax(0,1fr)}.xm-pop .im{min-height:0;height:clamp(140px,28vh,220px)}html body .xm-pop .im img{object-position:100% 50%}.xm-pop .tx{padding:46px 22px 16px;text-align:center}html body .xm-pop h2{font-size:33px;margin-bottom:10px}html body .xm-pop p.t{font-size:16px;margin-bottom:18px}.xm-pop .fw{width:110px;height:110px}.xm-pop .fw.b,.xm-pop .fw.c{width:80px;height:80px}}
/* computers (owner, 28 Dec: "for PC's/Desktops, please put the pop-up somewhere else, but for mobile, keep it there"): a small card in the lower left corner, the page stays usable */
html body dialog.xm-pop.cn{position:fixed;inset:auto auto 22px 22px;z-index:9510;margin:0;width:470px;border-radius:20px;box-shadow:0 18px 50px rgba(2,18,16,.38)}html body dialog.xm-pop.cn[open]{grid-template-columns:148px minmax(0,1fr)}
.xm-pop.cn .im{min-height:0}.xm-pop.cn .tx{padding:46px 22px 14px}html body .xm-pop.cn .k{margin-bottom:5px}html body .xm-pop.cn h2{margin-bottom:8px;font-size:29px}html body .xm-pop.cn p.t{margin-bottom:14px;font-size:16px;line-height:1.5}html body .xm-pop.cn .go{min-height:46px}html body .xm-pop.cn button.no{min-height:44px;margin-top:2px}html body .xm-pop.cn button.x{right:9px;top:9px}
.xm-pop.cn .fw{width:92px;height:92px}.xm-pop.cn .fw.b,.xm-pop.cn .fw.c{width:66px;height:66px}
@media (prefers-reduced-motion:reduce){html body dialog.xm-pop[open],dialog.xm-pop::backdrop,.xm-pop .tx::after{animation:none}.xm-pop .fw{display:none}}
@media print{dialog.xm-pop{display:none!important}}
TJSCSS
		. '</style><dialog class="xm-pop" role="dialog" aria-labelledby="xmPopH" aria-describedby="xmPopT" tabindex="-1" autofocus><button type="button" class="x" aria-label="Close"><svg viewBox="0 0 20 20" aria-hidden="true"><path d="M4 4l12 12M16 4L4 16"/></svg></button><div class="im"><img data-src="https://thejewelsstore.com/wp-content/uploads/2026/12/tjs-hero-ribbon-pendant-tall-still.jpg" data-m="https://thejewelsstore.com/wp-content/uploads/2026/12/tjs-hero-ribbon-pendant-still.jpg" alt="A diamond ribbon pendant on teal silk" decoding="async"><svg class="fw a" viewBox="0 0 100 100" aria-hidden="true"><path d="M58.0 50.0L98.0 50.0M57.2 53.5L93.2 70.8M55.0 56.3L79.9 87.5M51.8 57.8L60.7 96.8M48.2 57.8L39.3 96.8M45.0 56.3L20.1 87.5M42.8 53.5L6.8 70.8M42.0 50.0L2.0 50.0M42.8 46.5L6.8 29.2M45.0 43.7L20.1 12.5M48.2 42.2L39.3 3.2M51.8 42.2L60.7 3.2M55.0 43.7L79.9 12.5M57.2 46.5L93.2 29.2"/></svg><svg class="fw b" viewBox="0 0 100 100" aria-hidden="true"><path d="M58.0 50.0L98.0 50.0M57.2 53.5L93.2 70.8M55.0 56.3L79.9 87.5M51.8 57.8L60.7 96.8M48.2 57.8L39.3 96.8M45.0 56.3L20.1 87.5M42.8 53.5L6.8 70.8M42.0 50.0L2.0 50.0M42.8 46.5L6.8 29.2M45.0 43.7L20.1 12.5M48.2 42.2L39.3 3.2M51.8 42.2L60.7 3.2M55.0 43.7L79.9 12.5M57.2 46.5L93.2 29.2"/></svg><svg class="fw c" viewBox="0 0 100 100" aria-hidden="true"><path d="M58.0 50.0L98.0 50.0M57.2 53.5L93.2 70.8M55.0 56.3L79.9 87.5M51.8 57.8L60.7 96.8M48.2 57.8L39.3 96.8M45.0 56.3L20.1 87.5M42.8 53.5L6.8 70.8M42.0 50.0L2.0 50.0M42.8 46.5L6.8 29.2M45.0 43.7L20.1 12.5M48.2 42.2L39.3 3.2M51.8 42.2L60.7 3.2M55.0 43.7L79.9 12.5M57.2 46.5L93.2 29.2"/></svg></div><div class="tx"><p class="k">Until 2 January</p><h2 id="xmPopH">Happy New Year.</h2><p class="t" id="xmPopT">Every order comes with free gift wrapping and a note written by hand in your own words.</p><a class="go" href="https://thejewelsstore.com/holiday-specials/">See New Year gifts</a><button type="button" class="no">Keep browsing</button></div></dialog><script id="tjs-xm-pop">' . <<<'TJSJS'
/* waits for the whole page: the speed plugin can run this before the pop-up exists */
(function(){function init(){var D=document.querySelector('dialog.xm-pop'),K='tjsNY27',force=/[?&]tjs_pop=1/.test(location.search),t0=Date.now(),seen=false,cn=false;
if(!D||!D.showModal||Date.now()>=Date.UTC(2027,0,2,20))return;
try{seen=!!localStorage.getItem(K);}catch(e){}if(seen&&!force)return;
function vis(e){return e&&e.getClientRects().length>0&&getComputedStyle(e).visibility!=='hidden';}
/* not while the cookie question is open (up to 20 s), while someone types, or over a menu, the search, the basket or a photo */
function busy(){var a=document.activeElement,h=document.getElementById('cookiez-banner'),r=h&&h.shadowRoot,b=r&&[].some.call(r.querySelectorAll('*'),function(e){return e.offsetHeight>90&&vis(e);});
return document.hidden||(a&&/^(INPUT|TEXTAREA|SELECT)$/.test(a.tagName))||(b&&Date.now()-t0<20000)||[].some.call(document.querySelectorAll('dialog[open],[aria-modal=true],.pswp--open'),function(e){return e!==D&&vis(e);});}
function open(){if(D.open)return;if(busy()&&!force){setTimeout(open,1500);return;}var i=D.querySelector('img');if(!i.src)i.src=i.getAttribute(window.innerWidth<=700?'data-m':'data-src');if(window.innerWidth>=1024){cn=true;D.classList.add('cn');D.setAttribute('open','');}else{D.showModal();D.focus();}try{localStorage.setItem(K,'1');}catch(e){}}
D.addEventListener('click',function(e){if((e.target===D&&!cn)||e.target.closest('.x,.no'))D.close();});document.addEventListener('keydown',function(e){if(cn&&D.open&&e.key==='Escape')D.close();});
function go(){setTimeout(open,force?300:5000);}if(document.readyState==='complete')go();else window.addEventListener('load',go,{once:true});}
if(document.readyState==='loading')document.addEventListener('DOMContentLoaded',init,{once:true});else init();})();
TJSJS
		. '</script>';
	}, 47 );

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
