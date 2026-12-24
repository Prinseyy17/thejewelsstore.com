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
