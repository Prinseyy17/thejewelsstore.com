/*
 * TJS UX fixes — 2026-12-18 (owner: "Yes, apply them"). Run Everywhere. Undo: deactivate this snippet.
 *  1 Home, phones: the hero still photo is asked for first (preload), so the first screen fills sooner.
 *  2 Bespoke: room is kept for the request form while it loads, so the page no longer jumps.
 *  3 Readable text: Bespoke's grey text and form labels darker (#5C564C, 6.3:1 on the cream); small labels at least 12 px.
 *  4 Bigger taps on phones: invisible tap areas around small links and buttons (footer links, menu phone numbers,
 *    header wishlist, "18K GOLD" tags, design-box buttons, the returns link, the hero link); shop filter chips 40 px high.
 *  5 Shop cards on phones: only the wishlist heart sits on the photo; the basket and quick-view icons are hidden there
 *    (tapping the card still opens the piece, where both are available).
 *  6 Phone cookie banner: a slimmer bar (title kept for screen readers, text on two lines with Read more, tighter spacing,
 *    the "Cookie Consent by" credit line hidden on phones). Same choices and the same behaviour.
 *  7 Headings and labels: one main heading per page (any extra H1 is announced as a level-2 heading), the menu's
 *    "Contact Info" is no longer a heading, and the budget box on product pages has a label.
 */
/* 24 Dec 2026: no top-level return here. WPCode joins every snippet into one run, so a return stops all the snippets after it. */
add_action( 'wp_head', function () {
	if ( is_front_page() ) {
		$pm = wp_get_attachment_url( 5656 );
		if ( $pm ) {
			echo '<link rel="preload" as="image" href="' . esc_url( $pm ) . '" fetchpriority="high" media="(max-width: 767px)">' . "\n";
		}
	}
}, 1 );

add_action( 'wp_head', function () {
	echo '<style id="tjs-ux-fixes-1218">' . <<<'TJSUXCSS'
/* 2 Bespoke: keep the form's room while Forminator loads it (form heights measured 18 Dec: 979 / 943 / 1013 / 1093 px + 30 px gap) */
.tjs-bespoke .forminator_ajax[data-form="forminator-module-5659"]{min-height:1009px}
@media (min-width:601px){.tjs-bespoke .forminator_ajax[data-form="forminator-module-5659"]{min-height:973px}}
@media (min-width:901px){.tjs-bespoke .forminator_ajax[data-form="forminator-module-5659"]{min-height:1043px}}
@media (min-width:1201px){.tjs-bespoke .forminator_ajax[data-form="forminator-module-5659"]{min-height:1123px}}
/* 3 Readable text */
html body .tjs-bespoke>p,html body .tjs-bespoke .forminator-label,html body .tjs-bespoke .forminator-description{color:#5C564C!important}
html body .rtsb-grid-item .price .woocommerce-Price-currencySymbol,html body .tjsh2 .b .p .woocommerce-Price-currencySymbol{font-size:12px!important}
html body .tjs-mm-metal span,html body .tjs-go__sum p span,html body .tjs-mobile-conversion__copy small{font-size:12px!important}
html body .rtsb-product-content .rtsb-category-list a{font-size:12px!important}
/* 4 Bigger taps on phones: invisible areas, the design stays as it is */
@media (max-width:767px){
html body .tjs-footer-links li a,html body .offcanvas-info li a,html body .hv-copy p.small a,html body .tjs-sale-policy a,
html body .rtsb-product-content .rtsb-category-list a,html body .tjs-go__copy,html body .rtsb-actions-button-widgets .rtsb-wishlist-btn{position:relative}
html body .tjs-footer-links li a::before,html body .offcanvas-info li a::before,html body .hv-copy p.small a::before,html body .tjs-sale-policy a::before,
html body .rtsb-product-content .rtsb-category-list a::before,html body .tjs-go__copy::before,html body .rtsb-actions-button-widgets .rtsb-wishlist-btn::before{content:"";position:absolute;inset:-8px -4px}
html body .rtsb-product-content .rtsb-category-list a::before{inset:-12px -6px}
html body .hv-copy p.small a::before,html body .tjs-sale-policy a::before{inset:-12px -4px}
html body .header-wishlist-icon>a{padding:12px!important;margin:-12px!important}
html body .tjs-metal-bar nav a{min-height:40px!important}
/* 5 Shop cards: only the wishlist heart over the photo */
html body .rtsb-product-img .rtsb-action-button-item.rtsb-cart,html body .rtsb-product-img .rtsb-action-button-item.rtsb-quick-view{display:none!important}
}
/* 24 Dec 2026, design review. Readable gold links and button (WCAG 4.5:1), lines of about 70 characters, taps of 24 px or more */
html body .tjs-guide-links a{color:#7A5A1C!important;text-decoration:underline;text-underline-offset:3px}
html body .tjs-bespoke .forminator-ui .forminator-button-submit{background-color:#0B574C!important;color:#fff!important}
html body .tjs-bespoke .forminator-ui .forminator-button-submit:hover{background-color:#073F37!important}
html body.single-product .woocommerce-Tabs-panel--description p,html body p[id^="tjs-faq-a"],html body .tjs-bespoke>p,html body .tjs-archive-heading .tjs-archive-intro{max-width:58ch}
html body .tjs-archive-heading .tjs-archive-intro{margin-left:auto;margin-right:auto}
html body .rtsb-product-content .rtsb-category-list a{position:relative}
html body .rtsb-product-content .rtsb-category-list a::before{content:"";position:absolute;inset:-8px -4px}
html body.single-product:not(.tjs-x):not(.tjs-y):not(.tjs-z) #tjsProductTrust .tjs-tool-button{min-height:32px!important}
html body.single-product .tjs-quote .tjs-quote__guide,html body.single-product button.tjs-quote__guide{display:inline-flex;align-items:center;min-height:32px!important}
html body.single-product .tjs-mobile-conversion .tjs-mobile-conversion__copy small{font-size:12px!important}
html body .tjs-metal-bar nav a{font-size:12px!important}
/* Price and order button stay in view on tablets and computers while the real button is off screen (phones already have this bar) */
@media (min-width:721px){
html.tjs-dbar body.single-product .tjs-mobile-conversion{position:fixed;z-index:9990;left:0;right:0;bottom:0;display:flex!important;align-items:center;justify-content:center;gap:28px;min-height:76px;padding:10px 96px;border-top:1px solid rgba(5,100,91,.2);background:#FFFCF5;box-shadow:0 -8px 30px rgba(5,58,54,.12);color:#173B38}
html.tjs-dbar body.single-product.tjs-go-page .tjs-mobile-conversion:not(.tjs-go-bar){display:none!important}
html.tjs-dbar .tjs-dbar-name{flex:0 1 560px;min-width:0;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;font-size:16px;font-weight:600;color:#173B38}
html.tjs-dbar .tjs-mobile-conversion__copy small{display:block;color:#7A5A1C;font-weight:700;letter-spacing:.08em}
html.tjs-dbar .tjs-mobile-conversion__copy strong{display:block;font-size:18px;line-height:1.3;color:#173B38;white-space:nowrap}
html.tjs-dbar .tjs-mobile-conversion>a{display:inline-flex;align-items:center;justify-content:center;min-width:180px;min-height:50px;padding:0 26px;border-radius:999px;background:#F2C94C;color:#173C38!important;font-size:14px;font-weight:800;letter-spacing:.04em;text-decoration:none}
html.tjs-dbar .tjs-mobile-conversion>a:hover{background:#E5B93A}
html.tjs-dbar{scroll-padding-bottom:96px}
html.tjs-dbar body.single-product{padding-bottom:76px!important}
}
@media (max-width:720px){.tjs-dbar-name{display:none}}
TJSUXCSS
	. '</style>';
	echo '<script id="tjs-ux-cc-1218">' . <<<'TJSUXCC'
(function(){
var CSS='@media (max-width:600px){'+
'.cc-dialog-container--box .cc-dialog-paper{padding:10px 14px 2px!important}'+
'.cc-dialog-container--box .cc-dialog-header{position:absolute!important;width:1px!important;height:1px!important;overflow:hidden!important;clip:rect(0 0 0 0)!important;white-space:nowrap!important;padding:0!important;margin:0!important}'+
'.cc-dialog-container--box .cc-dialog-content{padding:0!important;margin:0!important}'+
'.cc-dialog-container--box #cookiez-description{font-size:12.5px!important;line-height:1.4!important;margin:0!important}'+
'.cc-dialog-container--box .tjs-cc-more{padding:2px 0 0!important;margin:0!important}'+
'.cc-dialog-container--box .cc-dialog-actions{padding:8px 0 6px!important;margin:0!important;gap:8px!important}'+
'.cc-dialog-container--box .cc-btn{min-height:40px!important;padding-top:6px!important;padding-bottom:6px!important}'+
'.cc-dialog-container--box .cc-divider,.cc-dialog-container--box .cc-copyright{display:none!important}'+
'}';
function add(r){try{if(r&&!r.getElementById('tjs-ux-cc')){var s=document.createElement('style');s.id='tjs-ux-cc';s.textContent=CSS;r.appendChild(s);}}catch(e){}}
function wrap(f){return function(r){add(r);return f(r);};}
if(typeof window.__tjsCcSlim==='function'){window.__tjsCcSlim=wrap(window.__tjsCcSlim);}
else{var v;try{Object.defineProperty(window,'__tjsCcSlim',{configurable:true,get:function(){return v;},set:function(f){v=typeof f==='function'?wrap(f):f;}});}catch(e){}}
var n=0,t=setInterval(function(){var h=document.getElementById('cookiez-banner');if(h&&h.shadowRoot){add(h.shadowRoot);clearInterval(t);}else if(++n>100){clearInterval(t);}},100);
})();
TJSUXCC
	. '</script>';
}, 99 );

add_action( 'wp_footer', function () {
	echo '<script id="tjs-ux-a11y-1218">' . <<<'TJSUXJS'
(function(){function run(){
var h=document.querySelectorAll('h1');for(var i=1;i<h.length;i++){h[i].setAttribute('role','heading');h[i].setAttribute('aria-level','2');}
var c=document.querySelectorAll('.offcanvas-address h3.contact-info-title');for(var j=0;j<c.length;j++){c[j].setAttribute('role','presentation');}
var b=document.getElementById('tjsGoBudget');if(b&&!b.getAttribute('aria-label')&&!(b.labels&&b.labels.length)){b.setAttribute('aria-label','Your budget in AED');}
}
if(document.readyState==='loading'){document.addEventListener('DOMContentLoaded',run);}else{run();}})();
TJSUXJS
	. '</script>';
}, 99 );

/* 24 Dec 2026, design review: the order bar on tablets and computers shows only while the page's own order button (or quote form) is off screen. */
add_action( 'wp_footer', function () {
	if ( ! function_exists( 'is_product' ) || ! is_product() ) {
		return;
	}
	echo '<script id="tjs-dbar-1224">' . <<<'TJSDBAR'
(function(){
if(!('IntersectionObserver' in window))return;
function name(){var b=document.querySelector('.tjs-mobile-conversion[data-tjs-go]')||document.querySelector('.tjs-mobile-conversion'),h=document.querySelector('h1');if(!b||!h)return false;var n=b.querySelector('.tjs-dbar-name');if(!n){n=document.createElement('span');n.className='tjs-dbar-name';b.insertBefore(n,b.firstChild);}if(n.textContent!==h.textContent.trim())n.textContent=h.textContent.trim();return true;}
function go(){var t=document.querySelector('form.cart .single_add_to_cart_button')||document.querySelector('#tjsQuote');if(!t||!name())return;
new IntersectionObserver(function(e){name();document.documentElement.classList.toggle('tjs-dbar',!e[e.length-1].isIntersecting);},{rootMargin:'-80px 0px -76px 0px'}).observe(t);
document.addEventListener('change',function(){setTimeout(name,150);});}
if(document.readyState==='complete')setTimeout(go,300);else window.addEventListener('load',function(){setTimeout(go,300);},{once:true});
})();
TJSDBAR
	. '</script>';
}, 60 );
