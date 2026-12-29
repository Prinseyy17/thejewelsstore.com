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
