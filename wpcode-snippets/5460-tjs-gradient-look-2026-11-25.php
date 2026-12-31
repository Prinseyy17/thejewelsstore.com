/**
 * TJS Gradient Look, 2026-11-25 (owner: "gradient in the background ... pretty and not bland", "Don't make the home page too long").
 * Styles only. ?tjs_nograd=1 skips it. Undo: deactivate.
 */
if ( ! defined( 'TJS_GRADIENT_LOOK_LIVE' ) ) define( 'TJS_GRADIENT_LOOK_LIVE', true );
add_action( 'wp_head', function () {
	if ( ! TJS_GRADIENT_LOOK_LIVE || is_admin() || isset( $_GET['tjs_nograd'] ) || isset( $_GET['elementor-preview'] ) || is_customize_preview() ) return;
	?>
<style id="tjs-gradient-look">
/* ===== TJS gradient look, 25 Nov 2026 ===== */
/* Page background: champagne, jade and rose light on ivory. A fixed layer (background-attachment:fixed is slow on phones). */
html body{background-color:#FBF5E9!important}
html body::before{content:"";position:fixed;left:0;top:0;width:100%;height:100vh;height:100lvh;z-index:-1;pointer-events:none;background:radial-gradient(60% 52% at 6% 2%,rgba(246,205,96,.36),transparent 70%),radial-gradient(52% 58% at 102% 20%,rgba(38,160,143,.30),transparent 70%),radial-gradient(56% 52% at 92% 104%,rgba(226,150,124,.30),transparent 70%),radial-gradient(54% 56% at -4% 98%,rgba(30,138,124,.26),transparent 70%),linear-gradient(140deg,#FFF6E1 0%,#F7FBF6 48%,#FCEFE6 100%)}
@media print{html body::before{display:none}}
/* Header: a gold hairline */
html body #masthead{border-bottom-color:transparent!important;background:linear-gradient(100deg,rgba(255,251,240,.97),rgba(248,252,249,.97) 60%,rgba(255,249,238,.97))!important;box-shadow:0 1px 0 #E3C069,0 10px 26px rgba(23,59,56,.07)!important}
/* Deep emerald heroes with a faceted-diamond line */
.tjsh2 .hero,html body .tjs-page-heading.tjs-archive-heading,html body .elementor-element.elementor-element-44ec8b0.elementor-element-44ec8b0,html body .elementor-element.elementor-element-05af35a.elementor-element-05af35a{position:relative;overflow:hidden;background:radial-gradient(30% 60% at 92% 2%,rgba(255,226,150,.12),transparent 70%),radial-gradient(60% 100% at 84% 10%,rgba(38,176,152,.28),transparent 70%),radial-gradient(55% 95% at 4% 104%,rgba(26,160,142,.30),transparent 70%),linear-gradient(125deg,#05302B 0%,#0A5148 52%,#0B6257 100%)!important;border-color:rgba(246,222,151,.45)!important}
.tjsh2 .hero::after,html body .tjs-page-heading.tjs-archive-heading::after,html body .elementor-element.elementor-element-44ec8b0.elementor-element-44ec8b0::after,html body .elementor-element.elementor-element-05af35a.elementor-element-05af35a::after{content:"";position:absolute;pointer-events:none;background:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 200 200'%3E%3Cpath d='M196.0 100.0L188.7 136.7L167.9 167.9L136.7 188.7L100.0 196.0L63.3 188.7L32.1 167.9L11.3 136.7L4.0 100.0L11.3 63.3L32.1 32.1L63.3 11.3L100.0 4.0L136.7 11.3L167.9 32.1L188.7 63.3ZM144.0 100.0L131.1 131.1L100.0 144.0L68.9 131.1L56.0 100.0L68.9 68.9L100.0 56.0L131.1 68.9ZM144.0 100.0L164.7 126.8L131.1 131.1M164.7 126.8L188.7 136.7M164.7 126.8L196.0 100.0M164.7 126.8L167.9 167.9M144.0 100.0L196.0 100.0M131.1 131.1L126.8 164.7L100.0 144.0M126.8 164.7L136.7 188.7M126.8 164.7L167.9 167.9M126.8 164.7L100.0 196.0M131.1 131.1L167.9 167.9M100.0 144.0L73.2 164.7L68.9 131.1M73.2 164.7L63.3 188.7M73.2 164.7L100.0 196.0M73.2 164.7L32.1 167.9M100.0 144.0L100.0 196.0M68.9 131.1L35.3 126.8L56.0 100.0M35.3 126.8L11.3 136.7M35.3 126.8L32.1 167.9M35.3 126.8L4.0 100.0M68.9 131.1L32.1 167.9M56.0 100.0L35.3 73.2L68.9 68.9M35.3 73.2L11.3 63.3M35.3 73.2L4.0 100.0M35.3 73.2L32.1 32.1M56.0 100.0L4.0 100.0M68.9 68.9L73.2 35.3L100.0 56.0M73.2 35.3L63.3 11.3M73.2 35.3L32.1 32.1M73.2 35.3L100.0 4.0M68.9 68.9L32.1 32.1M100.0 56.0L126.8 35.3L131.1 68.9M126.8 35.3L136.7 11.3M126.8 35.3L100.0 4.0M126.8 35.3L167.9 32.1M100.0 56.0L100.0 4.0M131.1 68.9L164.7 73.2L144.0 100.0M164.7 73.2L188.7 63.3M164.7 73.2L167.9 32.1M164.7 73.2L196.0 100.0M131.1 68.9L167.9 32.1' fill='none' stroke='%23F6DE97' stroke-width='.7'/%3E%3C/svg%3E") center/contain no-repeat!important;opacity:.22;width:620px;height:620px;right:-150px;top:-190px}
.tjsh2 .hero>*,html body .tjs-page-heading.tjs-archive-heading>*,html body .elementor-element.elementor-element-44ec8b0.elementor-element-44ec8b0>*,html body .elementor-element.elementor-element-05af35a.elementor-element-05af35a>*{position:relative;z-index:1}
html body .tjs-page-heading.tjs-archive-heading::after{width:340px;height:340px;right:-60px;top:-90px;opacity:.3;display:block}
html body .tjs-page-heading.tjs-archive-heading{box-shadow:0 18px 40px rgba(6,60,54,.18)!important}
.tjsh2 .hero h1,html body .tjs-page-heading.tjs-archive-heading h1,html body .elementor-element.elementor-element-44ec8b0.elementor-element-44ec8b0 h1,html body .elementor-element.elementor-element-05af35a.elementor-element-05af35a h1{color:#FFF9EA!important}
html body .tjs-page-heading.tjs-archive-heading p,html body .elementor-element.elementor-element-44ec8b0.elementor-element-44ec8b0 p,html body .elementor-element.elementor-element-05af35a.elementor-element-05af35a p,.tjsh2 .hero .lead,.tjsh2 .hero .small{color:#F1F8F5!important}
html body .tjs-page-heading.tjs-page-heading.tjs-archive-heading>p:first-child,html body .elementor-element.elementor-element-44ec8b0.elementor-element-44ec8b0>div>p:first-child,html body .elementor-element.elementor-element-05af35a.elementor-element-05af35a>div>p:first-child,.tjsh2 .hero .eyebrow{color:#FBE9B4!important}
html body .tjs-page-heading.tjs-archive-heading p a{color:#F6DE97!important}
@supports ((-webkit-background-clip:text) or (background-clip:text)){.tjsh2 .hero h1{background:linear-gradient(100deg,#FFFDF6 20%,#F8E29A 88%);-webkit-background-clip:text;background-clip:text;-webkit-text-fill-color:transparent;padding-bottom:.06em}}
html body .elementor-element.elementor-element-44ec8b0.elementor-element-44ec8b0 a:first-child,html body .elementor-element.elementor-element-05af35a.elementor-element-05af35a a:first-child{background:linear-gradient(100deg,#F8E29A 0%,#EDBE45 48%,#F7DC84 100%)!important;border-color:transparent!important;color:#173B38!important}
html body .elementor-element.elementor-element-44ec8b0.elementor-element-44ec8b0 a:nth-child(2),html body .elementor-element.elementor-element-05af35a.elementor-element-05af35a a:nth-child(2){color:#FFF9EA!important;border-color:rgba(246,222,151,.75)!important;background:transparent!important}
/* Homepage */
html body .tjsh2{background:transparent!important}
html body .tjsh2 .hero .btn-dark{background:#FFFDF6!important;border-color:#FFFDF6!important;color:#0A4A42!important}
html body .tjsh2 .btn-gold,html body .tjsh2 .card .go.y,html body .tjsh2 .bar a.btn-gold{background:linear-gradient(100deg,#F8E29A 0%,#EDBE45 48%,#F7DC84 100%)!important;border-color:#E9C25A!important}
html body .tjsh2 .sec .btn-dark,html body .tjsh2 .bar a.btn-dark{background:linear-gradient(120deg,#0D7265 0%,#0A554C 50%,#063C36 100%)!important;border-color:transparent!important}
.tjsh2 .media .gd,.tjsh2 .media .sv{border:3px solid rgba(255,250,235,.9)!important;box-shadow:0 26px 60px rgba(0,0,0,.34)!important}
.tjsh2 .sec h2.serif::after,.tjsh2 .sec>.w>.head h3.serif::after{content:"";display:block;width:64px;height:3px;margin-top:8px;border-radius:3px;background:linear-gradient(90deg,#D9A52E,#F6DE97)}
.tjsh2 .faq h2.serif::after{margin-left:auto;margin-right:auto}
html body .tjsh2 .story{background:linear-gradient(110deg,rgba(255,253,246,.82),rgba(232,245,240,.82))!important;border-color:rgba(217,165,46,.28)!important}
.tjsh2 .cat,.tjsh2 .card,.tjsh2 .step,.tjsh2 .vals li{border-color:rgba(217,177,84,.45)!important;box-shadow:0 10px 26px rgba(23,59,56,.08);transition:transform .35s ease,box-shadow .35s ease}
.tjsh2 .card,.tjsh2 .step,.tjsh2 .vals li{background:linear-gradient(165deg,#FFFFFF 20%,#FFF6E2 100%)!important}
.tjsh2 .step .num{background:linear-gradient(100deg,#F8E29A 0%,#EDBE45 48%,#F7DC84 100%)!important;color:#173B38!important;box-shadow:0 6px 14px rgba(217,165,46,.35)}
html body .tjsh2 .trust{background:radial-gradient(30% 60% at 92% 2%,rgba(255,226,150,.12),transparent 70%),radial-gradient(60% 100% at 84% 10%,rgba(38,176,152,.28),transparent 70%),radial-gradient(55% 95% at 4% 104%,rgba(26,160,142,.30),transparent 70%),linear-gradient(125deg,#05302B 0%,#0A5148 52%,#0B6257 100%)!important}
.tjsh2 .trust b{color:#FBE9B4!important}
.tjsh2 .style{background:linear-gradient(110deg,#FFF7E0 0%,#FFFFFF 45%,#E3F3EE 100%)!important;border-color:rgba(217,177,84,.45)!important;box-shadow:0 14px 34px rgba(23,59,56,.09)}
html body .tjsh2 .btn-wa{background:linear-gradient(120deg,#1B7D6E,#0E5F53)!important}
.tjsh2 details{background:rgba(255,255,255,.82);border:1px solid rgba(217,177,84,.45)!important;border-radius:16px;padding:14px 20px!important;margin-bottom:10px}
.tjsh2 details[open]{background:linear-gradient(165deg,#FFFFFF,#FFF6E2)}
/* Shop, category, search, related */
html body .rtsb-grid-item.rtsb-grid-item{background:linear-gradient(175deg,#FFFFFF 40%,#FFF5DF 100%)!important;border-color:rgba(217,177,84,.45)!important;transition:transform .35s ease,box-shadow .35s ease!important}
html body .rtsb-grid-item .rtsb-product-content.rtsb-product-content{background:transparent!important}
/* Product, cart, checkout */
html body.single-product .elementor-434 .sidebar-sticky,html body.single-product .rtsb-product-tabs{border-color:rgba(217,177,84,.45)!important}
html body.single-product #tjsRetailValue{background:linear-gradient(165deg,#FFFFFF,#FFF6E2)!important;border-color:rgba(217,177,84,.45)!important}
html body.single-product:not(.x1):not(.x2):not(.x3):not(.x4) .single_add_to_cart_button.button.alt.alt.alt.alt,html body:not(.x1):not(.x2):not(.x3) .wc-proceed-to-checkout a.checkout-button.checkout-button.button.alt,html body #place_order:not(#x1):not(#x2){background:linear-gradient(120deg,#0D7265 0%,#0A554C 50%,#063C36 100%)!important;border-color:transparent!important;color:#fff!important}
html body.single-product:not(.x1):not(.x2):not(.x3) #tjsBuyNowInline{background:linear-gradient(100deg,#F8E29A 0%,#EDBE45 48%,#F7DC84 100%)!important;border-color:#E9C25A!important}
/* FAQ and About blocks */
html body .elementor-element.elementor-element-383305b.elementor-element-383305b,html body .elementor-element.elementor-element-20f7a10.elementor-element-20f7a10{background:radial-gradient(30% 60% at 92% 2%,rgba(255,226,150,.12),transparent 70%),radial-gradient(60% 100% at 84% 10%,rgba(38,176,152,.28),transparent 70%),radial-gradient(55% 95% at 4% 104%,rgba(26,160,142,.30),transparent 70%),linear-gradient(125deg,#05302B 0%,#0A5148 52%,#0B6257 100%)!important;border:1px solid rgba(246,222,151,.4)!important}
html body.page article.elementor-element.e-con.e-atomic-element{background:linear-gradient(165deg,#FFFFFF 30%,#FFF6E2 100%)!important;border-color:rgba(217,177,84,.45)!important}
html body .elementor-element-20f7a10>div{justify-content:center!important}
html body .elementor-element-383305b>p:first-child,html body .elementor-element-20f7a10>p:first-child{color:#FBE9B4!important}
/* Text that needs to stay readable on the tint */
html body .rtsb-archive-filters .rtsb-count.rtsb-count{color:#50605C!important}
html body.single-product .review-count:not(#x1){color:#50605C!important}
html body p.e-255463c-9300dc4,html body p.e-0d86413-212f100,html body p.e-ae56fae-a669c6f,html body p.e-32132f8-afae350,html body p.e-65a4ed2-79c5b2c,html body p.e-93a58fd-1adfc01,html body p.e-81feeac-c8393d9{color:#7A5A1C!important}
html body p.e-988ae0f-127a2f0,html body p.e-3a27021-b40bd5f,html body p.e-ffdd9ae-e4cbd63{color:#45605B!important}
html body p.e-ffdd9ae-e4cbd63 strong{color:#0A4A42!important}
/* Contact */
html body .elementor-28 .elementor-element-5d35ca1,html body .elementor-28 .elementor-element-875e0d1{background:linear-gradient(165deg,#FFFFFF 25%,#FFF6E2 100%)!important;border:1px solid rgba(217,177,84,.45)!important;border-radius:24px!important;box-shadow:0 14px 34px rgba(23,59,56,.09)!important}
html body .elementor-28 .elementor-element-5d35ca1 .info-box svg,html body .elementor-28 .elementor-element-5d35ca1 .info-box i{color:#B98522!important;fill:#B98522!important}
/* Footer */
html body .site-footer .elementor-element.elementor-element-eddc989.e-con{border-top:3px solid #E3B84A!important;border-image:linear-gradient(90deg,#B98522,#F8E29A 50%,#B98522) 1!important;background:radial-gradient(50% 110% at 92% 0%,rgba(38,176,152,.34),transparent 70%),linear-gradient(130deg,#0C6C60 0%,#05302B 100%)!important}
/* 28 Dec 2026: on phones the footer's Shop and Help lists sit side by side, so it is shorter. */
@media (max-width:767px){html body .site-footer .elementor-element-60849d1>.e-con-inner{display:flex!important;flex-flow:row wrap!important;gap:22px 0!important}html body .site-footer .elementor-element-fce1796.elementor-element-fce1796,html body .site-footer .elementor-element-4e9ff78.elementor-element-4e9ff78{width:100%!important;flex:0 0 100%!important}html body .site-footer .elementor-element-1af8f20.elementor-element-1af8f20,html body .site-footer .elementor-element-6924963.elementor-element-6924963{width:50%!important;flex:0 0 50%!important;max-width:50%!important}}
/* Homepage length (owner: "Don't make the home page too long") */
.tjsh2 .sec.sec{padding:38px 0}
.tjsh2 .hero.hero{padding:44px 0}
.tjsh2 .head.head{margin-bottom:18px}
.tjsh2 .trust.trust{padding:32px 0}
.tjsh2 .style.style{padding:24px 28px}
.tjsh2 .step.step{padding:20px 22px;gap:8px}
.tjsh2 .vals.vals{gap:10px}.tjsh2 .vals.vals li{padding:14px 18px}
/* 15 Dec: category cards show the whole photo with the label under it */
.tjsh2 .cat.cat{display:flex;flex-direction:column;background:#F7EFE3}.tjsh2 .cat.cat img{object-fit:cover;background:#F7EFE3}.tjsh2 .cat.cat .cl{position:static;flex:1 0 auto;background:#FFFDF8;border-radius:0;padding:14px 20px}
@media (min-width:768px){.tjsh2 .media.media{height:440px}.tjsh2 .cat.cat img{aspect-ratio:4/3}.tjsh2 .card.card>a img{aspect-ratio:5/4}}
@media (min-width:992px){.tjsh2 .faq.faq{max-width:1240px;display:grid;grid-template-columns:1fr 1fr;column-gap:16px;align-items:start}.tjsh2 .faq.faq>:not(details){grid-column:1/-1}}
@media (max-width:767px){.tjsh2 .sec.sec{padding:28px 0}.tjsh2 .hero.hero{padding:24px 0 28px}.tjsh2 .hero.hero .w{gap:18px}.tjsh2 .media.media{height:300px}.tjsh2 .cat.cat img{aspect-ratio:1/1}.tjsh2 .cat.cat .cl{padding:10px 12px}.tjsh2 .card.card>a img{aspect-ratio:6/5}.tjsh2 .step.step{display:grid;grid-template-columns:40px 1fr;column-gap:14px;row-gap:4px;padding:16px}.tjsh2 .step.step .num{grid-row:1/3}.tjsh2 .grid3.grid3{gap:12px}.tjsh2 .trust.trust{padding:24px 0}.tjsh2 .trust.trust .w{gap:12px}.tjsh2 .style.style{padding:18px}.tjsh2 .vals.vals li{padding:12px 16px}}
@media (hover:hover) and (min-width:992px){
.tjsh2 .cat:hover,.tjsh2 .card:hover,.tjsh2 .step:hover,html body .rtsb-grid-item.rtsb-grid-item:hover{transform:translateY(-6px);box-shadow:0 22px 44px rgba(23,59,56,.16),0 0 0 1px rgba(227,184,74,.8)!important}
}
@media (max-width:767px){
.tjsh2 .hero::after{width:380px;height:380px;right:-150px;top:-110px}
html body .elementor-element.elementor-element-44ec8b0.elementor-element-44ec8b0::after,html body .elementor-element.elementor-element-05af35a.elementor-element-05af35a::after{width:320px;height:320px;right:-130px;top:-110px}
html body .tjs-page-heading.tjs-archive-heading::after{width:230px;height:230px;right:-70px;top:-60px;opacity:.16}
}
@media (prefers-reduced-motion:reduce){.tjsh2 .cat,.tjsh2 .card,.tjsh2 .step,html body .rtsb-grid-item.rtsb-grid-item{transition:none!important}}
@media (forced-colors:active){html body::before{display:none}.tjsh2 .hero h1{-webkit-text-fill-color:currentColor;background:none}}
</style>
	<?php
}, 100001 );
/*
 * TJS house colours, 31 Dec 2026 (owner's colour plan, "70 / 20 / 7 / 3"): page ivory #F7F3EA; deep teal #0E3B39 for structure, headings and buttons;
 * Tiffany-style blue #81D8D0 only as an accent (heading rules, hover, selected options, tags, seasonal strip, gift wrapping); muted gold #C6A15B
 * for hairlines and labels (#7D5F25, the same gold deeper, where it is text on a light ground). One layer over the finished page, so the page
 * snippets keep their own greens and golds and this can be switched off in one place. Metal colour swatches and photos are left alone.
 * "DM Sans" and "Manrope", the body fonts named all over the site, load Philosopher (owner, same day).
 * Runs just inside "Inline CSS to Cached Files" (-100000). TJS_TEAL_LIVE false: only with ?tjs_blue=3. ?tjs_blue=0 shows the old look.
 */
if ( ! defined( 'TJS_TEAL_LIVE' ) ) define( 'TJS_TEAL_LIVE', true );
/* Second plan, same day (owner): the blue leads (header, bands, packaging strip), pale tint pages, white product page, deep teal strip above the
 * header. Live 31 Dec 2026 in #6FCFC7 (owner). The festive items and the dark homepage banner stay until the owner says otherwise. */
if ( ! defined( 'TJS_LEAD_LIVE' ) ) define( 'TJS_LEAD_LIVE', true );
/* Third plan, same day (owner): crisp white page and header, every green surface in the blue, text in dark blue ink #10353F.
 * TJS_CRISP_LIVE false: only with ?tjs_blue=6. */
if ( ! defined( 'TJS_CRISP_LIVE' ) ) define( 'TJS_CRISP_LIVE', true );
/* A slightly greener blue, #6FCFC7: private with ?tjs_blue=5; true here makes it the shade everyone sees. */
if ( ! defined( 'TJS_LEAD_DEEPER' ) ) define( 'TJS_LEAD_DEEPER', true );
if ( ! function_exists( 'tjs_teal_page' ) ) {
	define( 'TJS_TEAL_RX', '/#([0-9a-f]{8}|[0-9a-f]{6}|[0-9a-f]{3})(?![0-9a-z_-])|rgba?\(\s*(\d+)[\s,]+(\d+)[\s,]+(\d+)(?:\s*[,\/]\s*([\d.]+))?\s*\)/i' );
	function tjs_teal_parse( $m ) {
		if ( isset( $m[1] ) && '' !== $m[1] ) {
			$h = $m[1];
			if ( 3 === strlen( $h ) ) $h = $h[0] . $h[0] . $h[1] . $h[1] . $h[2] . $h[2];
			return array( hexdec( substr( $h, 0, 2 ) ), hexdec( substr( $h, 2, 2 ) ), hexdec( substr( $h, 4, 2 ) ), 8 === strlen( $h ) ? round( hexdec( substr( $h, 6, 2 ) ) / 255, 3 ) : 1 );
		}
		return array( (int) $m[2], (int) $m[3], (int) $m[4], isset( $m[5] ) && '' !== $m[5] ? (float) $m[5] : 1 );
	}
	function tjs_teal_kind( $c ) {
		$l = ( max( $c[0], $c[1], $c[2] ) + min( $c[0], $c[1], $c[2] ) ) / 510;
		if ( $c[0] >= $c[1] - 2 && $c[1] >= $c[2] - 2 && $c[0] - $c[2] >= 3 ) {
			if ( $l > .86 && $c[0] - $c[2] <= 60 ) return array( 'cream', $l );
			if ( $c[0] - $c[2] >= 60 && $c[1] - $c[2] >= 25 && $c[1] > $c[0] * .58 ) return array( 'gold', $l );
		}
		$green = max( $c[0], $c[1], $c[2] ) - min( $c[0], $c[1], $c[2] ) >= 10 && $c[1] >= $c[0] + 8 && $c[2] >= $c[0] + 3 && $c[1] >= $c[2] - 8 && $c[2] >= $c[1] * .55;
		return array( $green ? 'green' : '', $l );
	}
	function tjs_teal_val( $p, $v, $hover, $dark ) {
		if ( preg_match( '/shadow|filter/', $p ) ) return $v;
		$text = 'color' === $p || '-webkit-text-fill-color' === $p;
		$bg   = 0 === strpos( $p, 'background' ) || 'scrollbar-color' === $p;
		return (string) preg_replace_callback( TJS_TEAL_RX, function ( $m ) use ( $text, $bg, $hover, $dark ) {
			$c = tjs_teal_parse( $m );
			list( $k, $l ) = tjs_teal_kind( $c );
			if ( '' === $k ) return $m[0];
			$to = '';
			if ( $text ) {
				if ( 'green' === $k && $l < .45 ) $to = $c[0] > 50 ? '74,99,97' : '14,59,57';
				if ( 'gold' === $k ) $to = $l > .7 ? '247,243,234' : ( $dark || $l > .58 ? '198,161,91' : '125,95,37' );
			} elseif ( $bg ) {
				if ( 'cream' === $k ) $to = '255,255,255';
				elseif ( 'gold' === $k ) $to = $hover && $c[3] > .9 ? '129,216,208' : '198,161,91';
				elseif ( $l > .85 ) $to = '238,248,246';
				elseif ( $l > .45 ) $to = '129,216,208';
				else $to = $hover && $c[3] > .9 ? '129,216,208' : '14,59,57';
			} else {
				if ( 'gold' === $k ) $to = '198,161,91';
				elseif ( 'green' === $k && $l < .6 ) $to = '14,59,57';
			}
			return '' === $to ? $m[0] : ( $c[3] >= 1 ? 'rgb(' . $to . ')' : 'rgba(' . $to . ',' . $c[3] . ')' );
		}, $v );
	}
	function tjs_teal_css( $css, $vars ) {
		return (string) preg_replace_callback( '/([^{}]*)\{([^{}]*)\}/', function ( $m ) use ( $vars ) {
			$body = $m[2];
			if ( ! preg_match( '/#[0-9a-f]{3}|rgba?\(|var\(/i', $body ) || preg_match( '/sw--|swatch|__sw\b/', $m[1] ) ) return $m[0];
			if ( $vars && false !== strpos( $body, 'var(' ) ) {
				$body = (string) preg_replace_callback( '/var\(\s*(--[\w-]+)\s*(?:,[^()]*)?\)/', function ( $x ) use ( $vars ) {
					return isset( $vars[ $x[1] ] ) ? $vars[ $x[1] ] : $x[0];
				}, $body );
			}
			$rows = preg_split( '/;(?![^(]*\))/', $body );
			if ( ! $rows ) return $m[0];
			$hover = false !== strpos( $m[1], ':hover' );
			$dark  = false;
			$lit   = false;
			foreach ( $rows as $d ) {
				if ( ! preg_match( '/^\s*background(?:-color|-image)?\s*:(.*)$/is', $d, $i ) || ! preg_match_all( TJS_TEAL_RX, $i[1], $all, PREG_SET_ORDER ) ) continue;
				foreach ( $all as $x ) {
					$c = tjs_teal_parse( $x );
					list( $k, $l ) = tjs_teal_kind( $c );
					if ( 'green' === $k && $l < .45 && $c[3] > .5 ) $dark = true;
					if ( $hover && $c[3] > .9 && ( 'gold' === $k || ( 'green' === $k && $l < .45 ) ) ) $lit = true;
				}
			}
			$out = array();
			foreach ( $rows as $d ) {
				$k = strpos( $d, ':' );
				$p = false === $k ? '' : strtolower( trim( substr( $d, 0, $k ) ) );
				if ( '' === $p || 0 === strpos( $p, '--' ) ) {
					$out[] = $d;
				} elseif ( $lit && ( 'color' === $p || '-webkit-text-fill-color' === $p ) ) {
					$out[] = $p . ':rgb(14,59,57)' . ( false !== strpos( $d, '!important' ) ? '!important' : '' );
				} else {
					$out[] = substr( $d, 0, $k + 1 ) . tjs_teal_val( $p, substr( $d, $k + 1 ), $hover, $dark );
				}
			}
			if ( $lit && ! preg_match( '/(?:^|;)\s*color\s*:/i', $body ) ) $out[] = 'color:rgb(14,59,57)!important';
			return $m[1] . '{' . implode( ';', $out ) . '}';
		}, $css );
	}
	function tjs_teal_page( $html ) {
		if ( strlen( $html ) < 1000 || false === stripos( $html, '</head>' ) || false === stripos( $html, '</html>' ) ) return $html;
		$vars = array();
		$mixed = array();
		if ( preg_match_all( '/(--[\w-]+)\s*:\s*([^;}]+)/', $html, $all, PREG_SET_ORDER ) ) {
			foreach ( $all as $m ) {
				if ( ! preg_match( '/^--(tjs|teal|green|gold)|^--[a-z]{1,8}$/', $m[1] ) ) continue;
				$v = trim( $m[2] );
				if ( ! preg_match( TJS_TEAL_RX, $v, $c ) || $c[0] !== $v ) continue;
				if ( isset( $vars[ $m[1] ] ) && strtolower( $vars[ $m[1] ] ) !== strtolower( $v ) ) $mixed[ $m[1] ] = 1;
				$vars[ $m[1] ] = $v;
			}
			$vars = array_diff_key( $vars, $mixed );
		}
		$new = preg_replace_callback( '#(<style\b[^>]*>)(.*?)(</style>)#is', function ( $m ) use ( $vars ) {
			$css = (string) preg_replace( '/@font-face\s*\{\s*font-family:\s*[\'"]?(?:DM Sans|Manrope)[\'"]?[^}]*\}/i', '', $m[2] );
			$out = tjs_teal_css( $css, $vars );
			return $m[1] . ( '' === $out ? $m[2] : $out ) . $m[3];
		}, $html );
		if ( ! $new ) return $html;
		$new2 = preg_replace_callback( '/<(?!script)([a-z][^>]*?) style="([^"]*)"/i', function ( $m ) use ( $vars ) {
			$c = tjs_teal_css( '{' . $m[2] . '}', $vars );
			return '<' . $m[1] . ' style="' . ( strlen( $c ) > 2 ? substr( $c, 1, -1 ) : $m[2] ) . '"';
		}, $new );
		$new  = $new2 ? $new2 : $new;
		$new2 = preg_replace_callback( '/ (fill|stroke)="(#[0-9a-f]{3,8})"/i', function ( $m ) {
			return ' ' . $m[1] . '="' . tjs_teal_val( 'fill', $m[2], false, false ) . '"';
		}, $new );
		$new  = $new2 ? $new2 : $new;
		$new  = str_replace( 'https://fonts.gstatic.com/s/dmsans/v17/rP2Yp2ywxg089UriI5-g4vlH9VoD8Cmcqbu0-K4.woff2', 'https://fonts.gstatic.com/s/philosopher/v21/vEFV2_5QCwIS4_Dhez5jcWBuT00.woff2', $new );
		/* Titles: "Lab-Grown" stays on one line. */
		$new2 = preg_replace( '/(<(?:h[1-6]|a|p|span|b)\b[^>]*>[^<>]*?)\b(Lab-Grown)(?= Diamond[^<>]*<\/)/', '$1<span style="white-space:nowrap">$2</span>', $new );
		$new  = $new2 ? $new2 : $new;
		$new2 = preg_replace_callback( '/var cookiezBannerSettings = \{[^\n]*/', function ( $m ) {
			return str_ireplace( '#173B38', '#0E3B39', $m[0] );
		}, $new );
		$new  = $new2 ? $new2 : $new;
		$at   = stripos( $new, '</head>' );
		$new  = substr_replace( $new, '<style id="tjs-house-colours">' . tjs_teal_extra() . '</style>', $at, 0 );
		$q = isset( $_GET['tjs_blue'] ) ? (string) $_GET['tjs_blue'] : '';
		if ( ! TJS_LEAD_LIVE && '4' !== $q && '5' !== $q && '6' !== $q ) return $new;
		$new = tjs_lead_page( $new );
		$new = '5' === $q || '6' === $q || ( TJS_LEAD_DEEPER && '4' !== $q ) ? str_ireplace( array( '#81D8D0', '129,216,208' ), array( '#6FCFC7', '111,207,199' ), $new ) : $new;
		return '6' === $q || ( TJS_CRISP_LIVE && '4' !== $q && '5' !== $q ) ? tjs_crisp_page( $new ) : $new;
	}
	function tjs_crisp_css( $css ) {
		return (string) preg_replace_callback( '/([^{}]*)\{([^{}]*)\}/', function ( $m ) {
			if ( ! preg_match( '/#[0-9a-f]{3}|rgba?\(/i', $m[2] ) || preg_match( '/sw--|swatch|__sw\b/', $m[1] ) ) return $m[0];
			$rows  = preg_split( '/;(?![^(]*\))/', $m[2] );
			$hover = false !== strpos( $m[1], ':hover' );
			$flip  = false;
			foreach ( $rows as $d ) {
				if ( $hover && preg_match( '/^\s*background(?:-color)?\s*:\s*(?:#6FCFC7|rgb\(111,207,199\))/i', $d ) ) $flip = true;
			}
			$out = array();
			foreach ( $rows as $d ) {
				$k = strpos( $d, ':' );
				$p = false === $k ? '' : strtolower( trim( substr( $d, 0, $k ) ) );
				if ( '' === $p || preg_match( '/shadow|filter/', $p ) ) {
					$out[] = $d;
					continue;
				}
				$text  = 'color' === $p || '-webkit-text-fill-color' === $p;
				$bg    = 0 === strpos( $p, 'background' );
				$out[] = substr( $d, 0, $k + 1 ) . preg_replace_callback( TJS_TEAL_RX, function ( $x ) use ( $text, $bg, $flip ) {
					$c = tjs_teal_parse( $x );
					$n = $c[0] . ',' . $c[1] . ',' . $c[2];
					$l = ( max( $c[0], $c[1], $c[2] ) + min( $c[0], $c[1], $c[2] ) ) / 510;
					$to = '';
					if ( $text ) {
						if ( $flip ) $to = '255,255,255';
						elseif ( $l > .5 || '14,59,57' === $n ) $to = '16,53,63';
						if ( ! $flip && $c[3] < 1 && $c[3] > 0 ) $c[3] = max( .82, $c[3] );
					} elseif ( $bg ) {
						if ( '14,59,57' === $n ) $to = '111,207,199';
						elseif ( '111,207,199' === $n && $flip ) $to = '16,53,63';
						elseif ( '223,245,242' === $n || '247,243,234' === $n ) $to = '255,255,255';
					} elseif ( '14,59,57' === $n ) {
						$to = '16,53,63';
					}
					return '' === $to || 0 == $c[3] ? $x[0] : ( $c[3] >= 1 ? 'rgb(' . $to . ')' : 'rgba(' . $to . ',' . $c[3] . ')' );
				}, substr( $d, $k + 1 ) );
			}
			return $m[1] . '{' . implode( ';', $out ) . '}';
		}, $css );
	}
	function tjs_crisp_page( $html ) {
		$new = preg_replace_callback( '#(<style\b[^>]*>)(.*?)(</style>)#is', function ( $m ) {
			$out = tjs_crisp_css( $m[2] );
			return $m[1] . ( '' === $out ? $m[2] : $out ) . $m[3];
		}, $html );
		if ( ! $new ) return $html;
		$new2 = preg_replace_callback( '/<(?!script)([a-z][^>]*?) style="([^"]*)"/i', function ( $m ) {
			$c = tjs_crisp_css( '{' . $m[2] . '}' );
			return '<' . $m[1] . ' style="' . ( strlen( $c ) > 2 ? substr( $c, 1, -1 ) : $m[2] ) . '"';
		}, $new );
		$new  = $new2 ? $new2 : $new;
		/* links that took a detour through a redirect */
		$new  = str_replace( 'thejewelsstore.com/product-category/sets/', 'thejewelsstore.com/product-category/combos/', $new );
		return substr_replace( $new, '<style id="tjs-crisp">' . tjs_crisp_extra() . '</style>', stripos( $new, '</head>' ), 0 );
	}
	function tjs_crisp_extra() {
		return <<<'TJSCRISP'
html,html body,html body #page,html body #content,html body .site-content,html body.single-product #page{background:#fff!important}
html body:not(#t0):not(#t1):not(#t2):not(#t3) #masthead,html body:not(#t0):not(#t1):not(#t2):not(#t3) .main-header-section,html body:not(#t0):not(#t1):not(#t2):not(#t3) .main-header-section.tjs-scrolled{background:#fff!important}
html body:not(#t0):not(#t1):not(#t2):not(#t3) #masthead .site-branding img{filter:none!important}
@media (min-width:1280px){html body:not(#t0):not(#t1):not(#t2):not(#t3) .velvet-navigation{border-top-color:rgba(16,53,63,.12)!important}html body:not(#t0):not(#t1):not(#t2):not(#t3) #masthead .velvet-navigation .menu-primary-menu-container>ul>li>a::after{background-color:#6FCFC7!important;height:3px}}
html body:not(#t0):not(#t1):not(#t2):not(#t3) .main-header-section{box-shadow:0 1px 0 rgba(16,53,63,.1)!important}
html body:not(#t0):not(#t1):not(#t2):not(#t3) #tjsh2-cats,html body:not(#t0):not(#t1):not(#t2):not(#t3) .xm-cd{background:#fff!important}
html body:not(#t0):not(#t1):not(#t2):not(#t3) #tjsh2-cats h2.serif::after{background:#6FCFC7!important}
html body:not(#t0):not(#t1):not(#t2):not(#t3) .tjs-wrap{background:#EAF8F6!important}
html body:not(#t0):not(#t1):not(#t2):not(#t3) .tjsh2 .hero :is(.btn-gold,.btn-ink,.go){background:#10353F!important;border-color:#10353F!important;color:#fff!important;-webkit-text-fill-color:#fff!important}
html body:not(#t0):not(#t1):not(#t2):not(#t3) .tjsh2 .wb-old :is(.btn-gold,.btn-ink,.go){background:#10353F!important;border-color:#10353F!important;color:#fff!important;-webkit-text-fill-color:#fff!important}
html body:not(#t0):not(#t1):not(#t2):not(#t3) footer.site-footer :is(.btn-gold,.btn-ink,.go){background:#10353F!important;border-color:#10353F!important;color:#fff!important;-webkit-text-fill-color:#fff!important}
html body:not(#t0):not(#t1):not(#t2):not(#t3) .tjscx .cx-hero :is(.btn-gold,.btn-ink,.go){background:#10353F!important;border-color:#10353F!important;color:#fff!important;-webkit-text-fill-color:#fff!important}
html body:not(#t0):not(#t1):not(#t2):not(#t3) .xm-of :is(.btn-gold,.btn-ink,.go){background:#10353F!important;border-color:#10353F!important;color:#fff!important;-webkit-text-fill-color:#fff!important}
html body:not(#t0):not(#t1):not(#t2):not(#t3) dialog.xm-pop .tx :is(.btn-gold,.btn-ink,.go){background:#10353F!important;border-color:#10353F!important;color:#fff!important;-webkit-text-fill-color:#fff!important}
html body:not(#t0):not(#t1):not(#t2):not(#t3) .tjsh2 .wb-old a{background:#10353F!important;border-color:#10353F!important;color:#fff!important}
html body:not(#t0):not(#t1):not(#t2):not(#t3) .tjsh2 .hero .btn-dark{background:transparent!important;border-color:#10353F!important;color:#10353F!important;-webkit-text-fill-color:#10353F!important}
@media (hover:hover){html body:not(#t0):not(#t1):not(#t2):not(#t3) .tjsh2 .hero :is(.btn-gold,.btn-dark):hover,html body:not(#t0):not(#t1):not(#t2):not(#t3) .tjsh2 .wb-old a:hover{background:#fff!important;border-color:#fff!important;color:#10353F!important;-webkit-text-fill-color:#10353F!important}}
html body:not(#t0):not(#t1):not(#t2):not(#t3) .tjsh2 .hero.hs .hs-h,html body:not(#t0):not(#t1):not(#t2):not(#t3) .tjsh2 .hero.hs :is(p,.eyebrow,.hs-links a){color:#10353F!important;-webkit-text-fill-color:#10353F!important}
html body:not(#t0):not(#t1):not(#t2):not(#t3) footer.site-footer :is(h1,h2,h3,h4,h5,h6,a,a span,p,li,span){color:#10353F!important}
html body:not(#t0):not(#t1):not(#t2):not(#t3) footer.site-footer .tjs-final-footer-mark{filter:brightness(0) opacity(.86)!important}
html body:not(#t0):not(#t1):not(#t2):not(#t3) .e-heading-base,html body:not(#t0):not(#t1):not(#t2):not(#t3) .e-paragraph-base{color:#10353F!important;-webkit-text-fill-color:#10353F!important;background-image:none!important}
html body:not(#t0):not(#t1):not(#t2):not(#t3) #masthead .rt-crose,html body:not(#t0):not(#t1):not(#t2):not(#t3) #masthead .rt-crose :is(svg,svg *,i){color:#10353F!important;stroke:#10353F!important}
html body dialog.xm-pop::backdrop{background:rgba(16,53,63,.6)!important}
html body:not(#t0):not(#t1):not(#t2):not(#t3) button.tjs-order-now.tjs-order-now{border-radius:999px!important}
html body:not(#t0):not(#t1):not(#t2):not(#t3) .tjs-tc{margin:8px 0 4px!important;font-size:12.5px!important;line-height:1.4!important}
html body:not(#t0):not(#t1):not(#t2):not(#t3) .tjs-product-assurance.tjs-ai{padding:10px!important;gap:6px!important;background:#fff!important;border-color:rgba(16,53,63,.14)!important;border-radius:14px!important}
html body:not(#t0):not(#t1):not(#t2):not(#t3) .tjs-ai-grid{gap:6px!important;margin:0!important}
html body:not(#t0):not(#t1):not(#t2):not(#t3) .tjs-ai-grid>div{gap:7px!important;padding:7px 8px!important;border-radius:10px!important;border-color:rgba(16,53,63,.1)!important}
html body:not(#t0):not(#t1):not(#t2):not(#t3) .tjs-ai-grid svg{flex:0 0 26px!important;width:26px!important;height:26px!important;padding:5px!important;background:#EAF8F6!important}
html body:not(#t0):not(#t1):not(#t2):not(#t3) .tjs-ai-grid b{font-size:13px!important;line-height:1.2!important}
html body:not(#t0):not(#t1):not(#t2):not(#t3) .tjs-ai-grid span{margin-top:1px!important;font-size:12px!important;line-height:1.25!important}
html body:not(#t0):not(#t1):not(#t2):not(#t3) .tjs-product-assurance__links{margin:0!important;padding:6px 2px 0!important}
html body:not(#t0):not(#t1):not(#t2):not(#t3) .tjs-product-assurance__links a{font-size:13px!important}
@media (max-width:767px){html body .tjsh2 .pad{display:none!important}}
html body:not(#t0):not(#t1):not(#t2):not(#t3) #tjsWhatsappFloat,html body:not(#t0):not(#t1):not(#t2):not(#t3) #tjsWhatsappFloat :is(svg,svg *){color:#10353F!important}
html body:not(#t0):not(#t1):not(#t2):not(#t3) #tjsWhatsappFloat svg [fill]:not([fill=none]){fill:#10353F!important}
@media (max-width:767px){html body:not(#t0):not(#t1):not(#t2):not(#t3) .tjsh2 .hs-slide .hs-media::after{background:linear-gradient(0deg,rgb(111,207,199) 0%,rgba(111,207,199,.94) 44%,rgba(111,207,199,.72) 60%,rgba(111,207,199,0) 82%)!important}}
html body:not(#t0):not(#t1):not(#t2):not(#t3) .elementor-element-8af2637,html body:not(#t0):not(#t1):not(#t2):not(#t3) .elementor-element-5737269{background:#6FCFC7!important}
html body:not(#t0):not(#t1):not(#t2):not(#t3) a[class*="e-27d04a9"],html body:not(#t0):not(#t1):not(#t2):not(#t3) a[class*="e-bad5db9"],html body:not(#t0):not(#t1):not(#t2):not(#t3) a[class*="e-cd42cf2"],html body:not(#t0):not(#t1):not(#t2):not(#t3) a[class*="e-a47acf9"],html body:not(#t0):not(#t1):not(#t2):not(#t3) a[class*="e-708d3f8"],html body:not(#t0):not(#t1):not(#t2):not(#t3) a[class*="e-811d573"],html body:not(#t0):not(#t1):not(#t2):not(#t3) a[class*="e-a10f16b"],html body:not(#t0):not(#t1):not(#t2):not(#t3) a.wb-go,html body:not(#t0):not(#t1):not(#t2):not(#t3) .tr>a{background:#10353F!important;border-color:#10353F!important;color:#fff!important;-webkit-text-fill-color:#fff!important}
@media (hover:hover){html body:not(#t0):not(#t1):not(#t2):not(#t3) a[class*="e-27d04a9"]:hover,html body:not(#t0):not(#t1):not(#t2):not(#t3) a[class*="e-bad5db9"]:hover,html body:not(#t0):not(#t1):not(#t2):not(#t3) a[class*="e-cd42cf2"]:hover,html body:not(#t0):not(#t1):not(#t2):not(#t3) a[class*="e-a47acf9"]:hover,html body:not(#t0):not(#t1):not(#t2):not(#t3) a[class*="e-708d3f8"]:hover,html body:not(#t0):not(#t1):not(#t2):not(#t3) a[class*="e-811d573"]:hover,html body:not(#t0):not(#t1):not(#t2):not(#t3) a[class*="e-a10f16b"]:hover,html body:not(#t0):not(#t1):not(#t2):not(#t3) a.wb-go:hover,html body:not(#t0):not(#t1):not(#t2):not(#t3) .tr>a:hover{background:#fff!important;border-color:#10353F!important;color:#10353F!important;-webkit-text-fill-color:#10353F!important}}
TJSCRISP;
	}
	function tjs_lead_page( $html ) {
		$head = strpos( $html, '<header id="masthead"' );
		if ( false === $head ) return $html;
		$bar  = '<p>Free UAE delivery. 10 working days total, from making till delivery.</p>';
		$gift = false;
		$from = strpos( $html, '<div class="xm-bar">' );
		if ( false !== $from ) {
			$to = strpos( $html, '</button></div>', $from );
			if ( false !== $to ) {
				$to  += 15;
				$bar  = substr( $html, $from, $to - $from );
				$html = substr_replace( $html, '', $from, $to - $from );
				$gift = true;
			}
		}
		$js   = "<script>(function(){var s=document.querySelector('.tjs-top'),h=document.documentElement,f=function(){h.style.setProperty('--tt',Math.max(0,s.offsetHeight-window.pageYOffset)+'px')};f();addEventListener('scroll',f,{passive:true});addEventListener('resize',f);addEventListener('load',f)})()</script>";
		$head = strpos( $html, '<header id="masthead"' );
		$html = substr_replace( $html, '<div class="tjs-top">' . $bar . '</div>' . $js, $head, 0 );
		$foot = strpos( $html, '<footer class="site-footer' );
		if ( false !== $foot && preg_match( '/<body\b[^>]*\bsingle-product\b/', $html ) ) {
			$cells = $gift
				? '<div><h3>Free gift wrapping</h3><p>With every order until 2 January. There is no code to enter.</p></div><div><h3>A note in your own words</h3><p>Write your message in the order notes at checkout, and we’ll copy it out by hand.</p></div>'
				: '<div><h3>Made to order</h3><p>Every order takes 10 working days total, from making till delivery.</p></div>';
			$html  = substr_replace( $html, '<section class="tjs-wrap" aria-label="Wrapping and delivery"><div>' . $cells . '<div><h3>Free UAE delivery</h3><p>On every piece, to the address you choose.</p></div></div></section>', $foot, 0 );
		}
		return substr_replace( $html, '<style id="tjs-lead">' . tjs_lead_extra() . '</style>', stripos( $html, '</head>' ), 0 );
	}
	function tjs_lead_extra() {
		return <<<'TJSLEAD'
html,html body,html body #page,html body #content,html body .site-content{background:#DFF5F2!important}
html body.single-product,html body.single-product #page,html body.single-product #content{background:#fff!important}
.tjs-top{position:relative;z-index:6;background:#0E3B39}#masthead.site-header.site-header{margin-top:var(--tt,0px)!important}
.tjs-top>p{margin:0;padding:9px 18px;color:#F7F3EA;font:600 15px/1.35 Philosopher,Georgia,serif;text-align:center}
html body:not(#t0):not(#t1):not(#t2) .tjs-top .xm-bar{margin-top:0!important;background:#0E3B39!important;box-shadow:none!important}
html body:not(#t0):not(#t1):not(#t2) .tjs-top .xm-bar :is(a,span,b,button){color:#F7F3EA!important}
html body:not(#t0):not(#t1):not(#t2) .tjs-top .xm-bar button{border-color:#F7F3EA!important;background:transparent!important}
@media (min-width:1280px){html body .fixed-header-space+.xm-cd{margin-top:97px}html body .fixed-header-space+#content.site-content{margin-top:97px!important}}
html body:not(#t0):not(#t1):not(#t2) #masthead,html body:not(#t0):not(#t1):not(#t2) .main-header-section,html body:not(#t0):not(#t1):not(#t2) .main-header-section.tjs-scrolled{background:#81D8D0!important;border-color:transparent!important}
html body:not(#t0):not(#t1):not(#t2) #masthead .site-branding img{filter:brightness(.56) saturate(1.1)}
@media (min-width:1280px){html body:not(#t0):not(#t1):not(#t2) #masthead .velvet-navigation .menu-primary-menu-container>ul>li>a{color:#0E3B39!important}html body:not(#t0):not(#t1):not(#t2) #masthead .velvet-navigation .menu-primary-menu-container>ul>li:hover>a,html body:not(#t0):not(#t1):not(#t2) #masthead .velvet-navigation .menu-primary-menu-container>ul>li:focus-within>a,html body:not(#t0):not(#t1):not(#t2) #masthead .velvet-navigation .menu-primary-menu-container>ul>li.is-open>a{color:#0E3B39!important}html body:not(#t0):not(#t1):not(#t2) #masthead .velvet-navigation .menu-primary-menu-container>ul>li>a::after{background-color:#0E3B39!important}html body:not(#t0):not(#t1):not(#t2) .velvet-navigation{border-top-color:rgba(14,59,57,.22)!important}}
html body:not(#t0):not(#t1):not(#t2) #tjsh2-cats,html body:not(#t0):not(#t1):not(#t2) .tjs-page-heading{background:#81D8D0!important}
html body:not(#t0):not(#t1):not(#t2) .tjs-page-heading{border-color:transparent!important}
html body:not(#t0):not(#t1):not(#t2) .tjs-page-heading :is(h1,p,a,span){color:#0E3B39!important}
html body:not(#t0):not(#t1):not(#t2) #tjsh2-cats .head :is(h2,a){color:#0E3B39!important}
html body:not(#t0):not(#t1):not(#t2) #tjsh2-cats h2.serif::after{background:#0E3B39!important}
html body:not(#t0):not(#t1):not(#t2) .tjsh2 .wb-old{background:#81D8D0!important;border-color:transparent!important}
html body:not(#t0):not(#t1):not(#t2) .tjsh2 .sec .wb-old h2.serif.serif.serif:not(.hs-h),html body:not(#t0):not(#t1):not(#t2) .tjsh2 .wb-old p{color:#0E3B39!important}
html body:not(#t0):not(#t1):not(#t2) .tjsh2 .wb-old a{background:#0E3B39!important;border-color:#0E3B39!important;color:#fff!important}
@media (hover:hover){html body:not(#t0):not(#t1):not(#t2) .tjsh2 .wb-old a:hover,html body:not(#t0):not(#t1):not(#t2) .tjs-wrap a:hover{background:#fff!important;border-color:#fff!important;color:#0E3B39!important}}
html body:not(#t0):not(#t1):not(#t2) .tjsh2 .trust{background:#fff!important}
html body:not(#t0):not(#t1):not(#t2) .tjsh2 .trust *{color:#0E3B39!important}
html body:not(#t0):not(#t1):not(#t2) .tjs-page-heading::after{background:none!important}
html body:not(#t0):not(#t1):not(#t2) #tjsh2-cats{padding-bottom:40px!important}
@media (hover:hover){html body:not(#t0):not(#t1):not(#t2) .tjs-order-now.button.alt:hover,html body:not(#t0):not(#t1):not(#t2) .tjs-mobile-conversion a:hover{background:#81D8D0!important;border-color:#81D8D0!important;color:#0E3B39!important;-webkit-text-fill-color:#0E3B39!important}}
@media (min-width:1025px){html body:not(#t0):not(#t1):not(#t2) .tjs-nf{background:#fff!important;border-color:rgba(198,161,91,.45)!important}}@media (max-width:1024px){html body:not(#t0):not(#t1):not(#t2) .tjs-nf{background:none!important}}
html body:not(#t0):not(#t1):not(#t2) .tjs-nf .gp{background:#fff!important}
.tjs-wrap{background:#81D8D0;color:#0E3B39;padding:44px 24px}.tjs-wrap>div{display:grid;grid-template-columns:repeat(auto-fit,minmax(260px,1fr));gap:36px;max-width:1240px;margin:0 auto}
html body:not(#t0):not(#t1):not(#t2) .tjs-wrap h3{margin:0 0 6px!important;color:#0E3B39!important;font:700 23px/1.25 Philosopher,Georgia,serif!important}
html body:not(#t0):not(#t1):not(#t2) .tjs-wrap p{margin:0!important;color:#0E3B39!important;font:400 16px/1.5 Philosopher,Georgia,serif!important}
@media (max-width:900px){.tjs-wrap{padding:32px 20px}.tjs-wrap>div{grid-template-columns:minmax(0,1fr);gap:20px}}
html body:not(#t0):not(#t1):not(#t2) footer.site-footer{background:#0E3B39!important}
html body:not(#t0):not(#t1):not(#t2) footer.site-footer :is(h1,h2,h3,h4,h5,h6,a,a span){color:#81D8D0!important}
TJSLEAD;
	}
	function tjs_teal_extra() {
		$f = '';
		foreach ( array( 'DM Sans', 'Manrope' ) as $n ) {
			foreach ( array( array( '100 599', 'vEFV2_5QCwIS4_Dhez5jcWBuT00', 'vEFV2_5QCwIS4_Dhez5jcWBgT00k0w' ), array( '600 1000', 'vEFI2_5QCwIS4_Dhez5jcWjValgb8tc', 'vEFI2_5QCwIS4_Dhez5jcWjValgV8tenXg' ) ) as $w ) {
				foreach ( array( array( $w[2], 'U+0100-02BA,U+02BD-02C5,U+02C7-02CC,U+02CE-02D7,U+02DD-02FF,U+0304,U+0308,U+0329,U+1D00-1DBF,U+1E00-1E9F,U+1EF2-1EFF,U+2020,U+20A0-20AB,U+20AD-20C4,U+2113,U+2C60-2C7F,U+A720-A7FF' ), array( $w[1], 'U+0000-00FF,U+0131,U+0152-0153,U+02BB-02BC,U+02C6,U+02DA,U+02DC,U+0304,U+0308,U+0329,U+2000-206F,U+20AC,U+2122,U+2191,U+2193,U+2212,U+2215,U+FEFF,U+FFFD' ) ) as $u ) {
					$f .= "@font-face{font-family:'" . $n . "';font-style:normal;font-weight:" . $w[0] . ';font-display:swap;size-adjust:105%;src:url(https://fonts.gstatic.com/s/philosopher/v21/' . $u[0] . ".woff2) format('woff2');unicode-range:" . $u[1] . '}';
				}
			}
		}
		return $f . <<<'TJSTEAL'
:root{--tl:#0E3B39;--tf:#81D8D0;--gd:#C6A15B;--iv:#F7F3EA;--rt-secondary-color:#0E3B39!important}
html,html body,html body #page,html body #content,html body .site-content{background:#F7F3EA!important}html body::before{background:none!important}
html body:not(#t0):not(#t1) #masthead,html body:not(#t0):not(#t1) .main-header-section{background:#F7F3EA!important;border-color:transparent!important}
@media (min-width:1280px){html body:not(#t0):not(#t1) .main-header-section{background:linear-gradient(#F7F3EA 120px,#0E3B39 120px)!important}html body:not(#t0):not(#t1) .main-header-section.tjs-scrolled{background:#0E3B39!important}html body:not(#t0):not(#t1) .velvet-navigation{border-top-color:transparent!important}html body:not(#t0):not(#t1) #masthead .velvet-navigation .menu-primary-menu-container>ul>li>a{color:#F7F3EA!important}html body:not(#t0):not(#t1) #masthead .velvet-navigation .menu-primary-menu-container>ul>li:hover>a,html body:not(#t0):not(#t1) #masthead .velvet-navigation .menu-primary-menu-container>ul>li:focus-within>a,html body:not(#t0):not(#t1) #masthead .velvet-navigation .menu-primary-menu-container>ul>li.is-open>a{color:#81D8D0!important}html body:not(#t0):not(#t1) #masthead .velvet-navigation .menu-primary-menu-container>ul>li>a::after{background-color:#81D8D0!important}}
html body:not(#t0):not(#t1) .tjsh2 .sec h2.serif,html body:not(#t0):not(#t1) .tjsh2 .sec h3.serif,html body:not(#t0):not(#t1) .product_title,html body:not(#t0):not(#t1) .error-title,html body:not(#t0):not(#t1) div.title{color:#0E3B39}
html body:not(#t0):not(#t1) .product_title,html body:not(#t0):not(#t1) .tjsh2 .sec h2.serif:not(.hs-h){color:#0E3B39!important}
html body:not(#t0):not(#t1) .tjsh2 .sec .wb-old h2.serif.serif.serif:not(.hs-h){color:#F7F3EA!important}
html body:not(#t0):not(#t1) .tjsh2 .sec h2.serif::after,html body:not(#t0):not(#t1) .tjsh2 .sec>.w>.head h3.serif::after{background:#81D8D0!important}
html body:not(#t0):not(#t1) .tjsh2 .faq h2.serif::after{margin-left:0!important}
html body:not(#t0):not(#t1) .tjsh2 .hero.hs .hs-h{color:#F7F3EA!important;-webkit-text-fill-color:#F7F3EA!important;background:none!important}
html body:not(#t0):not(#t1) .xm-bar{background:#81D8D0!important;box-shadow:0 -8px 0 #81D8D0}
html body:not(#t0):not(#t1) .tjscx,html body:not(#t0):not(#t1) .site-main,html body:not(#t0):not(#t1) main#main,html body:not(#t0):not(#t1) .content-area{background-color:transparent!important}
html body:not(#t0):not(#t1) .xm-bar :is(a,span,b,button){color:#0E3B39!important}
html body:not(#t0):not(#t1) .xm-bar button{border-color:#0E3B39!important}
html body:not(#t0):not(#t1) .xm-of{background:#81D8D0!important;padding:34px 36px;border-radius:24px;box-shadow:inset 0 0 0 6px #81D8D0,inset 0 0 0 7px rgba(255,255,255,.8)}
html body:not(#t0):not(#t1) .xm-of>div{border:0!important;background:none!important}
html body:not(#t0):not(#t1) .xm-of :is(h3,p,a){color:#0E3B39!important}
html body:not(#t0):not(#t1) dialog.xm-pop .tx{background:#81D8D0!important}
html body:not(#t0):not(#t1) dialog.xm-pop .tx :is(p,h2,.no){color:#0E3B39!important}
html body:not(#t0):not(#t1) dialog.xm-pop .tx .go{background:#0E3B39!important;color:#fff!important}
html body:not(#t0):not(#t1) dialog.xm-pop .tx .go:hover{background:#F7F3EA!important;color:#0E3B39!important}
html body:not(#t0):not(#t1) .xm-cd{background:#F7F3EA!important}
html body:not(#t0):not(#t1) .tjs-go__pill input:checked+span,html body:not(#t0):not(#t1) .tjs-go__shape input:checked+span{background:#81D8D0!important;color:#0E3B39!important;border-color:#0E3B39!important;box-shadow:inset 0 0 0 1px #0E3B39!important}
html body:not(#t0):not(#t1) .tjs-go__shape input:checked+span svg path:not(.t){fill:rgba(255,255,255,.55)}
html body:not(#t0):not(#t1) .tjs-go__sw:has(input:checked),html body:not(#t0):not(#t1) .tjs-go__sw.is-on{border-color:#0E3B39!important;box-shadow:0 0 0 3px #81D8D0}
html body:not(#t0):not(#t1) .tjsh2 .sec .btn-gold,html body:not(#t0):not(#t1) .tjs-order-now,html body:not(#t0):not(#t1) a.rbsb-button,html body:not(#t0):not(#t1) .tjs-mobile-conversion a,html body:not(#t0):not(#t1) .tjs-order-now.button.alt{background:#0E3B39!important;border-color:#0E3B39!important;color:#fff!important;-webkit-text-fill-color:#fff!important}
html body:not(#t0):not(#t1) .tjsh2 .hero .btn-gold{background:#C6A15B!important;border-color:#C6A15B!important;color:#0E3B39!important}
@media (hover:hover){html body:not(#t0):not(#t1) .tjsh2 .btn-dark:hover,html body:not(#t0):not(#t1) .tjsh2 .btn-gold:hover,html body:not(#t0):not(#t1) .tjsh2 .hero .btn-gold:hover,html body:not(#t0):not(#t1) .tjsh2 .hero .btn-dark:hover,html body:not(#t0):not(#t1) .tjsh2 .btn-wa:hover,html body:not(#t0):not(#t1) .tjsh2 .wb-old a:hover,html body:not(#t0):not(#t1) .tjs-order-now:hover,html body:not(#t0):not(#t1) a.rbsb-button:hover,html body:not(#t0):not(#t1) .single_add_to_cart_button:hover,html body:not(#t0):not(#t1) .checkout-button:hover,html body:not(#t0):not(#t1) #place_order:hover,html body:not(#t0):not(#t1) .tjs-mobile-conversion a:hover,html body:not(#t0):not(#t1) .button.checkout:hover,html body:not(#t0):not(#t1) .xm-cta:hover{background:#81D8D0!important;border-color:#81D8D0!important;color:#0E3B39!important;-webkit-text-fill-color:#0E3B39!important}}
html body:not(#t0):not(#t1) .badge,html body:not(#t0):not(#t1) .onsale,html body:not(#t0):not(#t1) .rtsb-badge,html body:not(#t0):not(#t1) .rtsb-tag-fill{background:#81D8D0!important;color:#0E3B39!important}
html body:not(#t0):not(#t1) .menu-item>a{color:#0E3B39}
html body:not(#t0):not(#t1) :is(.rtsb-empty-cart-text,.rtsb-apply-coupon-toggle,.ea11y-skip-to-content-link){color:#0E3B39!important}
TJSTEAL;
	}
}
add_action( 'template_redirect', function () {
	$q = isset( $_GET['tjs_blue'] ) ? (string) $_GET['tjs_blue'] : '';
	if ( '0' === $q || ( ! TJS_TEAL_LIVE && '3' !== $q ) ) return;
	if ( is_admin() || is_feed() || is_embed() || is_customize_preview() || isset( $_GET['elementor-preview'] ) || ( defined( 'REST_REQUEST' ) && REST_REQUEST ) ) return;
	ob_start( 'tjs_teal_page' );
}, -99999 );
