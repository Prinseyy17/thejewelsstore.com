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
 * TJS blue look, 31 Dec 2026 (owner: "update the fonts to Philosopher Font and replace the green to tiffany blue, apply gradients if need be").
 * One layer over the finished page, so the page snippets keep their own greens and this can be switched off in one place:
 * - green backgrounds become robin-egg blue (#0ABAB5 to #5ED1CA), and light text in the same rule turns dark teal so that it stays readable;
 * - green text becomes a deep teal of the same blue; borders become the blue; shadows and photos are left alone;
 * - "DM Sans" and "Manrope", the body fonts named all over the site, now load Philosopher.
 * Runs just inside "Inline CSS to Cached Files" (-100000), so the recoloured styles go into its cached files.
 * TJS_BLUE_LIVE false: only with ?tjs_blue=1. ?tjs_blue=0 shows the old look. Undo: set TJS_BLUE_LIVE to false.
 */
if ( ! defined( 'TJS_BLUE_LIVE' ) ) define( 'TJS_BLUE_LIVE', true );
if ( ! function_exists( 'tjs_blue_page' ) ) {
	define( 'TJS_BLUE_RX', '/#([0-9a-f]{8}|[0-9a-f]{6}|[0-9a-f]{3})(?![0-9a-z_-])|rgba?\(\s*(\d+)[\s,]+(\d+)[\s,]+(\d+)(?:\s*[,\/]\s*([\d.]+))?\s*\)/i' );
	function tjs_blue_parse( $m ) {
		if ( isset( $m[1] ) && '' !== $m[1] ) {
			$h = $m[1];
			if ( 3 === strlen( $h ) ) $h = $h[0] . $h[0] . $h[1] . $h[1] . $h[2] . $h[2];
			return array( hexdec( substr( $h, 0, 2 ) ), hexdec( substr( $h, 2, 2 ) ), hexdec( substr( $h, 4, 2 ) ), 8 === strlen( $h ) ? round( hexdec( substr( $h, 6, 2 ) ) / 255, 3 ) : 1 );
		}
		return array( (int) $m[2], (int) $m[3], (int) $m[4], isset( $m[5] ) && '' !== $m[5] ? (float) $m[5] : 1 );
	}
	function tjs_blue_green( $c ) {
		return max( $c[0], $c[1], $c[2] ) - min( $c[0], $c[1], $c[2] ) >= 12 && $c[1] >= $c[0] + 8 && $c[2] >= $c[0] + 4 && $c[1] >= $c[2] - 8 && $c[2] >= $c[1] * .55;
	}
	function tjs_blue_l( $c ) {
		return ( max( $c[0], $c[1], $c[2] ) + min( $c[0], $c[1], $c[2] ) ) / 510;
	}
	function tjs_blue_out( $rgb, $a ) {
		return $a >= 1 ? 'rgb(' . $rgb . ')' : 'rgba(' . $rgb . ',' . $a . ')';
	}
	/* One value. $dark is set when a mostly solid green background was found. */
	function tjs_blue_val( $prop, $v, &$dark = false ) {
		$p = strtolower( $prop );
		if ( preg_match( '/shadow|filter/', $p ) ) return $v;
		$text = (bool) preg_match( '/^(color|fill|stroke|-webkit-text-fill-color|caret-color|text-decoration.*|accent-color)$/', $p );
		$bg   = 0 === strpos( $p, 'background' ) || 'scrollbar-color' === $p;
		return (string) preg_replace_callback( TJS_BLUE_RX, function ( $m ) use ( $text, $bg, &$dark ) {
			$c = tjs_blue_parse( $m );
			if ( ! tjs_blue_green( $c ) ) return $m[0];
			$l = tjs_blue_l( $c );
			if ( $text ) {
				if ( $l > .45 ) return $m[0];
				return tjs_blue_out( $l < .17 ? '7,62,66' : ( $c[0] > 50 ? '62,95,98' : '10,104,110' ), $c[3] );
			}
			if ( $bg ) {
				if ( $l > .85 ) return tjs_blue_out( '227,247,245', $c[3] );
				if ( $l > .45 ) return tjs_blue_out( '129,216,208', $c[3] );
				if ( $c[3] > .5 ) $dark = true;
				return tjs_blue_out( $l < .24 ? '10,186,181' : '63,201,194', $c[3] );
			}
			return $l > .6 ? $m[0] : tjs_blue_out( '10,186,181', $c[3] );
		}, $v );
	}
	function tjs_blue_css( $css, $vars ) {
		if ( $vars ) {
			$css = (string) preg_replace_callback( '/var\(\s*(--[\w-]+)\s*(?:,[^()]*)?\)/', function ( $m ) use ( $vars ) {
				return isset( $vars[ $m[1] ] ) ? $vars[ $m[1] ] : $m[0];
			}, $css );
		}
		return (string) preg_replace_callback( '/\{([^{}]*)\}/', function ( $m ) {
			if ( ! preg_match( '/#[0-9a-f]{3}|rgba?\(/i', $m[1] ) ) return $m[0];
			$dark = false;
			$out  = array();
			$rows = preg_split( '/;(?![^(]*\))/', $m[1] );
			if ( ! $rows ) return $m[0];
			foreach ( $rows as $d ) {
				$k = strpos( $d, ':' );
				$p = false === $k ? '' : trim( substr( $d, 0, $k ) );
				if ( '' === $p || 0 === strpos( $p, '--' ) ) {
					$out[] = $d;
					continue;
				}
				$v = tjs_blue_val( $p, substr( $d, $k + 1 ), $dark );
				if ( 0 === strpos( $p, 'background' ) && preg_match( '/^\s*rgb\((?:10,186,181|63,201,194)\)\s*(!important)?\s*$/', $v, $i ) ) {
					$out[] = ( 'background-color' === $p ? 'background' : $p ) . ':linear-gradient(135deg,rgb(10,186,181) 0%,rgb(94,209,202) 100%)' . ( empty( $i[1] ) ? '' : '!important' );
				} else {
					$out[] = substr( $d, 0, $k + 1 ) . $v;
				}
			}
			if ( $dark ) {
				foreach ( $out as $n => $d ) {
					if ( ! preg_match( '/^\s*(color|-webkit-text-fill-color|fill)\s*:(.*)$/is', $d, $i ) ) continue;
					if ( preg_match( '/\bwhite\b/i', $i[2] ) || ( preg_match( TJS_BLUE_RX, $i[2], $c ) && tjs_blue_l( tjs_blue_parse( $c ) ) > .6 ) ) {
						$out[ $n ] = $i[1] . ':rgb(7,62,66)' . ( false !== strpos( $i[2], '!important' ) ? '!important' : '' );
					}
				}
			}
			return '{' . implode( ';', $out ) . '}';
		}, $css );
	}
	function tjs_blue_page( $html ) {
		if ( strlen( $html ) < 1000 || false === stripos( $html, '</head>' ) || false === stripos( $html, '</html>' ) ) return $html;
		$vars = array();
		if ( preg_match_all( '/(--[\w-]+)\s*:\s*([^;}]+)/', $html, $all, PREG_SET_ORDER ) ) {
			foreach ( $all as $m ) {
				if ( ! preg_match( '/^--(tjs|teal|green)|^--[a-z]{1,8}$/', $m[1] ) ) continue;
				$v = trim( $m[2] );
				if ( preg_match( TJS_BLUE_RX, $v, $c ) && $c[0] === $v && tjs_blue_green( tjs_blue_parse( $c ) ) ) $vars[ $m[1] ] = $v;
			}
		}
		$new = preg_replace_callback( '#(<style\b[^>]*>)(.*?)(</style>)#is', function ( $m ) use ( $vars ) {
			$css = (string) preg_replace( '/@font-face\s*\{\s*font-family:\s*[\'"]?(?:DM Sans|Manrope)[\'"]?[^}]*\}/i', '', $m[2] );
			$out = tjs_blue_css( $css, $vars );
			return $m[1] . ( '' === $out ? $m[2] : $out ) . $m[3];
		}, $html );
		if ( ! $new ) return $html;
		$new2 = preg_replace_callback( '/<(?!script)([a-z][^>]*?) style="([^"]*)"/i', function ( $m ) use ( $vars ) {
			$c = tjs_blue_css( '{' . $m[2] . '}', $vars );
			return '<' . $m[1] . ' style="' . ( strlen( $c ) > 2 ? substr( $c, 1, -1 ) : $m[2] ) . '"';
		}, $new );
		$new = $new2 ? $new2 : $new;
		$new2 = preg_replace_callback( '/ (fill|stroke)="(#[0-9a-f]{3,8})"/i', function ( $m ) {
			return ' ' . $m[1] . '="' . tjs_blue_val( 'fill', $m[2] ) . '"';
		}, $new );
		$new = $new2 ? $new2 : $new;
		$new = str_replace( 'https://fonts.gstatic.com/s/dmsans/v17/rP2Yp2ywxg089UriI5-g4vlH9VoD8Cmcqbu0-K4.woff2', 'https://fonts.gstatic.com/s/philosopher/v21/vEFV2_5QCwIS4_Dhez5jcWBuT00.woff2', $new );
		$at  = stripos( $new, '</head>' );
		return substr_replace( $new, '<style id="tjs-blue-look">' . tjs_blue_extra() . '</style>', $at, 0 );
	}
	function tjs_blue_extra() {
		$f = '';
		foreach ( array( 'DM Sans', 'Manrope' ) as $n ) {
			foreach ( array( array( '100 599', 'vEFV2_5QCwIS4_Dhez5jcWBuT00', 'vEFV2_5QCwIS4_Dhez5jcWBgT00k0w' ), array( '600 1000', 'vEFI2_5QCwIS4_Dhez5jcWjValgb8tc', 'vEFI2_5QCwIS4_Dhez5jcWjValgV8tenXg' ) ) as $w ) {
				foreach ( array( array( $w[2], 'U+0100-02BA,U+02BD-02C5,U+02C7-02CC,U+02CE-02D7,U+02DD-02FF,U+0304,U+0308,U+0329,U+1D00-1DBF,U+1E00-1E9F,U+1EF2-1EFF,U+2020,U+20A0-20AB,U+20AD-20C4,U+2113,U+2C60-2C7F,U+A720-A7FF' ), array( $w[1], 'U+0000-00FF,U+0131,U+0152-0153,U+02BB-02BC,U+02C6,U+02DA,U+02DC,U+0304,U+0308,U+0329,U+2000-206F,U+20AC,U+2122,U+2191,U+2193,U+2212,U+2215,U+FEFF,U+FFFD' ) ) as $u ) {
					$f .= "@font-face{font-family:'" . $n . "';font-style:normal;font-weight:" . $w[0] . ';font-display:swap;size-adjust:105%;src:url(https://fonts.gstatic.com/s/philosopher/v21/' . $u[0] . ".woff2) format('woff2');unicode-range:" . $u[1] . '}';
				}
			}
		}
		return $f . <<<'TJSBLUE'
:root{--rt-secondary-color:#0A686E!important;--tif-ink:#073E42}
html body:not(#t0):not(#t1) .xm-bar a,html body:not(#t0):not(#t1) .xm-bar a span,html body:not(#t0):not(#t1) .xm-bar a b,html body:not(#t0):not(#t1) .xm-bar button{color:#073E42!important}html body:not(#t0):not(#t1) .xm-bar a b{text-decoration-color:#073E42!important}
html body:not(#t0):not(#t1) .tjsh2 .hero.hero-v.hs{background:linear-gradient(90deg,#A6E4DE 0%,#5FD0C9 24%,#0ABAB5 46%)!important}
html body:not(#t0):not(#t1) .tjsh2 .hs-slide .hs-media{background-color:#0ABAB5!important}html body:not(#t0):not(#t1) .tjsh2 .hs-slide.side .hs-media{background-image:none}
html body:not(#t0):not(#t1) .tjsh2 .hs-slide.side .hs-media::after{background:linear-gradient(90deg,#0ABAB5 0%,rgba(10,186,181,.4) 18%,rgba(10,186,181,0) 42%),linear-gradient(0deg,rgba(10,186,181,.82),rgba(10,186,181,0) 26%)!important}
html body:not(#t0):not(#t1) .tjsh2 .hs-slide:not(.side) .hs-media::after{background:linear-gradient(90deg,rgba(129,216,208,.96) 0%,rgba(95,208,201,.86) 38%,rgba(10,186,181,.1) 72%),linear-gradient(0deg,rgba(10,186,181,.8),rgba(10,186,181,0) 30%)!important}
html body:not(#t0):not(#t1) .tjsh2 .hero.hs .hs-h,html body:not(#t0):not(#t1) .tjsh2 .hero.hs .hs-slide .serif{color:#073E42!important;-webkit-text-fill-color:#073E42!important;background:none!important}
html body:not(#t0):not(#t1) .tjsh2 .hero.hs .eyebrow,html body:not(#t0):not(#t1) .tjsh2 .hero.hs .lead,html body:not(#t0):not(#t1) .tjsh2 .hero.hs .hs-links a,html body:not(#t0):not(#t1) .tjsh2 .hero.hs .btn-dark{color:#073E42!important}html body:not(#t0):not(#t1) .tjsh2 .hero.hs .btn-dark{border-color:#073E42!important;background:rgba(255,255,255,.35)!important}
html body:not(#t0):not(#t1) .tjsh2 .hs-seg button,html body:not(#t0):not(#t1) .tjsh2 .hs-seg button[aria-selected=true]{color:#073E42!important}html body:not(#t0):not(#t1) .tjsh2 .hs-seg button::before{background:rgba(7,62,66,.28)}html body:not(#t0):not(#t1) .tjsh2 .hs-seg button i{background:#073E42}
html body:not(#t0):not(#t1) .tjsh2 .wb-old h2,html body:not(#t0):not(#t1) .tjsh2 .wb-old p,html body:not(#t0):not(#t1) .tjsh2 .trust b,html body:not(#t0):not(#t1) .tjsh2 .trust span{color:#073E42!important}
html body:not(#t0):not(#t1) .tjs-page-heading,html body:not(#t0):not(#t1) .tjs-page-heading p,html body:not(#t0):not(#t1) .tjs-page-heading h1,html body:not(#t0):not(#t1) .tjs-page-heading .tjs-archive-intro{color:#073E42!important;-webkit-text-fill-color:#073E42!important}
html body:not(#t0):not(#t1) .elementor-3019 p,html body:not(#t0):not(#t1) .elementor-3019 h4,html body:not(#t0):not(#t1) .elementor-3019 a:not([class*=btn]),html body:not(#t0):not(#t1) .elementor-3019 li,html body:not(#t0):not(#t1) .elementor-3019 span,html body:not(#t0):not(#t1) .tjs-final-footer-wordmark{color:#073E42!important}
html body:not(#t0):not(#t1) .rbsb-button{color:#073E42!important}
@media (max-width:767px){html body:not(#t0):not(#t1) .tjsh2 .hero.hero-v.hs{background:linear-gradient(0deg,#A6E4DE 0%,#0ABAB5 42%)!important}html body:not(#t0):not(#t1) .tjsh2 .hs-slide.side .hs-media::after,html body:not(#t0):not(#t1) .tjsh2 .hs-slide.side.xp .hs-media::after{background:linear-gradient(0deg,#3FC9C2 0%,rgba(63,201,194,.86) 16%,rgba(63,201,194,.2) 36%,rgba(63,201,194,0) 50%)!important}html body:not(#t0):not(#t1) .tjsh2 .hs-slide:not(.side) .hs-media::after{background:linear-gradient(0deg,#A6E4DE 0%,rgba(129,216,208,.9) 48%,rgba(10,186,181,.12) 78%)!important}}
html body:not(#t0):not(#t1) footer.site-footer :is(p,h4,a,li,span),html body:not(#t0):not(#t1) .offcanvas-address :is(h3,li,a,p,span),html body:not(#t0):not(#t1) .wb-hero :is(p,h1,a),html body:not(#t0):not(#t1) .tjscx .cx-hero :is(p,h1,h2,a,span),html body:not(#t0):not(#t1) .tjs-st>header :is(h1,p,a),html body:not(#t0):not(#t1) .tjg .hd :is(a,h1,p,span,div),html body:not(#t0):not(#t1) .tjg .tr :is(p,b,span,div),html body:not(#t0):not(#t1) .xm-card span,html body:not(#t0):not(#t1) a.rbsb-button,html body:not(#t0):not(#t1) .xm-cd .cd-n :is(b,span),html body:not(#t0):not(#t1) .elementor-element-05af35a :is(p,h1,a),html body:not(#t0):not(#t1) :is(.e-e7e47a6-8596621,.e-45879bf-bba2515,.e-cecbddd-c0b34c5,.e-cd42cf2-3ac3e88,.e-4933a3d-256f401,.e-e6b0e5b-8444b56,.e-c37543d-79665bd,.e-c183468-f9704ff,.e-8e656c6-f4b8289,.e-39bf46d-248d18a,.e-7ddb43d-8ae6adc,.e-708d3f8-711fcf0,.e-46c22be-ecaf7b2,.e-f6a98af-d09005c,.e-ab6d598-052f729,.e-2c1ff22-a43b40a,.e-b7dde8f-0ba2095,.e-8077277-4e72eca,.e-5150bae-b73e558,.e-65a4ed2-79c5b2c,.e-5368cbb-ac4498c,.e-7e82094-d68b50d,.e-568da0c-f164719){color:#073E42!important;-webkit-text-fill-color:#073E42!important}
html body:not(#t0):not(#t1) :is(.e-cd42cf2-3ac3e88,.e-c183468-f9704ff,.e-708d3f8-711fcf0,.e-2c1ff22-a43b40a){border-color:#073E42!important}
html body:not(#t0):not(#t1) .elementor-element-05af35a h1{background-image:none!important}
@media (max-width:767px){html body:not(#t0):not(#t1) .tjsh2 .hs-slide.side .hs-media::after{background:linear-gradient(0deg,#4BCCC5 0%,rgba(75,204,197,.97) 24%,rgba(75,204,197,.8) 42%,rgba(75,204,197,0) 66%)!important}html body:not(#t0):not(#t1) .tjsh2 .hs-slide.side.xp .hs-media::after{background:linear-gradient(0deg,#4BCCC5 0%,rgba(75,204,197,.9) 14%,rgba(75,204,197,.35) 30%,rgba(75,204,197,0) 46%)!important}html body:not(#t0):not(#t1) .tjsh2 .hero.hero-v.hs{background:linear-gradient(0deg,#A6E4DE 0%,#4BCCC5 30%)!important}}
html body:not(#t0):not(#t1) .elementor-element-44ec8b0 :is(p,h1){color:#073E42!important}html body:not(#t0):not(#t1) .elementor-element.elementor-element-05af35a{background:#0ABAB5!important}
html body:not(#t0):not(#t1) :is(.elementor-element-7015347,.elementor-element-8af2637,.elementor-element-5737269){background:linear-gradient(135deg,#0ABAB5 0%,#5ED1CA 100%)!important}html body:not(#t0):not(#t1) :is(.elementor-element-7015347,.elementor-element-8af2637,.elementor-element-5737269) :is(p,h2){color:#073E42!important}
html body:not(#t0):not(#t1) .xm-pop .tx :is(p,h2,.no){color:#073E42!important}html body:not(#t0):not(#t1) footer.site-footer{background-color:#0ABAB5!important}
html body:not(#t0):not(#t1) dialog.cd-big{background:radial-gradient(circle at 50% 42%,#C4EFEB 0%,#5ED1CA 48%,#0ABAB5 100%)!important}html body:not(#t0):not(#t1) dialog.cd-big :is(.msg,.msg small,button){color:#073E42!important}html body:not(#t0):not(#t1) dialog.cd-big button{border-color:#073E42!important}
TJSBLUE;
	}
}
add_action( 'template_redirect', function () {
	$q = isset( $_GET['tjs_blue'] ) ? (string) $_GET['tjs_blue'] : '';
	if ( '0' === $q || ( ! TJS_BLUE_LIVE && '1' !== $q ) ) return;
	if ( is_admin() || is_feed() || is_embed() || is_customize_preview() || isset( $_GET['elementor-preview'] ) || ( defined( 'REST_REQUEST' ) && REST_REQUEST ) ) return;
	ob_start( 'tjs_blue_page' );
}, -99999 );
