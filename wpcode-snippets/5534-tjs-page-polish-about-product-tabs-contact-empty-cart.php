/**
 * TJS Page Polish, 2026-11-27 (owner: "Yes, do 1–5").
 * 1. About: the "Designed around you" photo sits beside its text on desktop (was stretched full width).
 * 2. Product, priced pieces: the lower box no longer repeats the SKU and Buy now; only "Ask for a live video" stays.
 * 3. Product tabs become tap-to-open sections on phones.
 * 4. Contact: less empty space; each phone number on its own line and tappable.
 * 5. Empty cart: one message, brand button, and Silver / Gold / New in tiles.
 * Test without it: ?tjs_nopolish=1. Undo: deactivate. Local copies: wpcode-page-polish-2026-11-27.css/.js
 */
add_action( 'wp_head', function () {
	if ( is_admin() || isset( $_GET['elementor-preview'] ) || isset( $_GET['tjs_nopolish'] ) ) return;
	echo '<style id="tjs-page-polish-css">' . <<<'TJSCSS'
/* TJS page polish, 2026-11-27 (owner: "Yes, do 1–5"). */
/* 1. About: "Designed around you" photo beside its text on desktop (it was a 1124 px-wide stretch of a 990 px photo) */
@media (min-width:1025px){
html body .elementor-element-fb8d060.elementor-element-fb8d060{display:grid!important;grid-template-columns:minmax(0,1fr) minmax(0,1.1fr)!important;gap:56px!important;align-items:center!important}
html body .elementor-element-fb8d060.elementor-element-fb8d060>img{width:100%!important;height:540px!important;max-height:540px!important;object-fit:cover!important;border-radius:24px!important;margin:0!important}
html body .elementor-element-fb8d060.elementor-element-fb8d060>.elementor-element-6467c1f{width:auto!important;max-width:none!important;padding:0!important;margin:0!important}
}
/* 2. Product, priced pieces: the lower box repeated the SKU and the Buy now button. Keep only "Ask for a live video" */
html body.single-product.tjs-retail-instant #tjsRetailSpecs,
html body.single-product.tjs-retail-instant .tjs-retail-value__actions .tjs-buy-now,
html body.single-product.tjs-retail-instant .tjs-retail-value__actions>span{display:none!important}
html body.single-product.tjs-retail-instant #tjsRetailValue{background:transparent!important;border:0!important;padding:0!important;box-shadow:none!important}
html body.single-product.tjs-retail-instant .tjs-retail-value__actions{margin:0!important;padding:0!important}
/* 3. Product tabs become tap-to-open sections on phones */
@media (max-width:767px){
html body .woocommerce-tabs.tjs-acc ul.wc-tabs{display:none!important}
html body .woocommerce-tabs.tjs-acc button.tjs-acc-head{display:flex!important;justify-content:space-between!important;align-items:center!important;gap:12px;width:100%!important;min-height:56px;margin:0!important;padding:14px 2px!important;background:none!important;border:0!important;border-top:1px solid #ECE3D2!important;border-radius:0!important;box-shadow:none!important;font:700 13.5px/1.2 "DM Sans",sans-serif!important;letter-spacing:.14em!important;text-transform:uppercase!important;color:#173B38!important;text-align:left!important;cursor:pointer}
html body .woocommerce-tabs.tjs-acc button.tjs-acc-head:first-of-type{border-top:0!important}
html body .woocommerce-tabs.tjs-acc button.tjs-acc-head::after{content:"";flex:0 0 30px;width:30px;height:30px;border-radius:50%;border:1px solid #EADFC6;background:#fff url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 12 12'%3E%3Cpath d='M2.5 4.5 6 8l3.5-3.5' fill='none' stroke='%23173B38' stroke-width='1.6' stroke-linecap='round' stroke-linejoin='round'/%3E%3C/svg%3E") center/12px no-repeat;transition:transform .2s ease}
html body .woocommerce-tabs.tjs-acc button.tjs-acc-head[aria-expanded=true]::after{transform:rotate(180deg);border-color:#D9B768}
html body .woocommerce-tabs.tjs-acc .woocommerce-Tabs-panel{margin:0!important;padding:0 2px 20px!important;border:0!important}
}
@media (min-width:768px){html body .woocommerce-tabs button.tjs-acc-head{display:none!important}}
/* 4. Contact: less empty space above and below the cards; the two numbers on their own lines, clear of the icon */
html body .elementor-element-c370f3e>.e-con-inner{padding-top:40px!important;padding-bottom:56px!important}
@media (max-width:767px){html body .elementor-element-c370f3e>.e-con-inner{padding-top:16px!important;padding-bottom:40px!important}}
html body .elementor-element-2842fea .tjs-phone-list{display:flex;flex-direction:column;gap:4px}
html body .elementor-element-2842fea .tjs-phone-list a{color:#173B38!important;font-weight:700;white-space:nowrap;text-decoration:none}
html body .elementor-element-2842fea .tjs-phone-list a:hover{color:#9A6B1F!important}
/* 5. Empty cart: one message, brand button, and places to start */
html body.woocommerce-cart .rtsb-cart-table .wc-empty-cart-message,html body.woocommerce-cart .rtsb-cart-table .rtsb-notice:has(.wc-empty-cart-message){display:none!important}
html body.woocommerce-cart p.return-to-shop{margin:4px 0 0!important;text-align:center}
html body.woocommerce-cart p.return-to-shop a.button.wc-backward{display:inline-flex!important;align-items:center;justify-content:center;min-height:50px;padding:0 30px!important;border-radius:999px!important;background:#173B38!important;border:1px solid #173B38!important;color:#fff!important;font:700 13px/1 "DM Sans",sans-serif!important;letter-spacing:.14em!important;text-transform:uppercase!important;box-shadow:none!important}
html body.woocommerce-cart p.return-to-shop a.button.wc-backward:hover{background:#0F2C2A!important}
.tjs-empty-start{margin:28px 0 8px}
.tjs-empty-start>p{margin:0 0 14px;text-align:center;font:700 12px/1 "DM Sans",sans-serif;letter-spacing:.16em;text-transform:uppercase;color:#7A5A1C}
.tjs-empty-tiles{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:14px}
@media (max-width:767px){.tjs-empty-tiles{grid-template-columns:1fr;gap:10px}}
.tjs-empty-tiles a{display:flex;align-items:center;gap:14px;padding:18px 20px;border-radius:18px;background:#fff;border:1px solid #ECE3D2;color:#173B38!important;text-decoration:none!important;transition:border-color .2s ease,box-shadow .2s ease,transform .2s ease}
.tjs-empty-tiles a:hover{border-color:#D9B768;box-shadow:0 8px 20px rgba(184,135,60,.14);transform:translateY(-1px)}
.tjs-empty-tiles i{flex:0 0 34px;width:34px;height:34px;border-radius:50%;box-shadow:inset 0 0 0 1px rgba(0,0,0,.08)}
.tjs-empty-tiles i.s{background:linear-gradient(135deg,#F4F6F6,#A9B3B2)}
.tjs-empty-tiles i.g{background:linear-gradient(135deg,#F7DE8A,#C9922E)}
.tjs-empty-tiles i.n{background:#173B38 url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16'%3E%3Cpath d='M8 1.5l1.6 4.2 4.4.3-3.4 2.8 1.1 4.3L8 10.7l-3.7 2.4 1.1-4.3L2 6l4.4-.3z' fill='%23E9B949'/%3E%3C/svg%3E") center/16px no-repeat}
.tjs-empty-tiles b{display:block;font:700 15px/1.25 "DM Sans",sans-serif}
.tjs-empty-tiles span{display:block;margin-top:3px;font:400 13.5px/1.35 "DM Sans",sans-serif;color:#5B6F6B}
@media (max-width:767px){html body .elementor-element-2842fea .info-content-holder{padding-right:48px!important}}
TJSCSS
	. '</style>';
}, 99999 );
add_action( 'wp_footer', function () {
	if ( is_admin() || isset( $_GET['elementor-preview'] ) || isset( $_GET['tjs_nopolish'] ) ) return;
	echo '<script id="tjs-page-polish-js">' . <<<'TJSJS'
(function(){
/* 3. Product tabs as tap-to-open sections on phones */
function setAcc(b,p,o){b.setAttribute('aria-expanded',o?'true':'false');p.style.setProperty('display',o?'block':'none','important');}
function acc(){
if(!window.matchMedia||!matchMedia('(max-width:767px)').matches)return;
document.querySelectorAll('.woocommerce-tabs.wc-tabs-wrapper').forEach(function(w){
if(w.getAttribute('data-tjs-acc'))return;var lis=w.querySelectorAll('ul.wc-tabs>li');if(!lis.length)return;
w.setAttribute('data-tjs-acc','1');w.classList.add('tjs-acc');
lis.forEach(function(li,i){var a=li.querySelector('a');if(!a)return;var id=(a.getAttribute('href')||'').replace(/^#/,'');var p=id&&document.getElementById(id);if(!p)return;
var b=document.createElement('button');b.type='button';b.className='tjs-acc-head';b.setAttribute('aria-controls',id);b.textContent=a.textContent.replace(/\s+/g,' ').trim();
p.parentNode.insertBefore(b,p);setAcc(b,p,i===0);
b.addEventListener('click',function(){setAcc(b,p,b.getAttribute('aria-expanded')!=='true');});});
});
/* links to #reviews open that section */
if(/^#(reviews|tab-reviews|comment-)/.test(location.hash)){var r=document.querySelector('button.tjs-acc-head[aria-controls="tab-reviews"]');if(r){setAcc(r,document.getElementById('tab-reviews'),true);}}
}
/* 4. Contact: each phone number on its own line, tappable */
function phones(){
var p=document.querySelector('.elementor-element-2842fea .content-holder p');if(!p||p.getAttribute('data-tjs-ph'))return;
var nums=(p.textContent.match(/\+?\d[\d\s]{7,}\d/g)||[]).map(function(s){return s.trim();});if(nums.length<1)return;
p.setAttribute('data-tjs-ph','1');p.textContent='';p.className=(p.className+' tjs-phone-list').trim();
nums.forEach(function(n){var a=document.createElement('a');a.href='tel:'+n.replace(/[^\d+]/g,'');a.textContent=n;p.appendChild(a);});
}
/* 5. Empty cart: places to start */
function emptyCart(){
var rs=document.querySelector('body.woocommerce-cart p.return-to-shop');if(!rs||document.querySelector('.tjs-empty-start'))return;
var href=function(sel,fb){var a=document.querySelector(sel);return a&&a.href?a.href:fb;};
var o=location.origin;
var tiles=[
['s','Shop Silver','Sterling silver with coloured stones',href('#menu-item-5387>a',o+'/product-category/silver/')],
['g','Shop Gold','Gold and diamond pieces',href('#menu-item-5408>a',o+'/product-category/gold/')],
['n','New in','The latest pieces in the store',o+'/shop/?orderby=date']].filter(function(t){return t[0]!=='s'||document.querySelector('#menu-item-5387');});
var box=document.createElement('div');box.className='tjs-empty-start';
var h=document.createElement('p');h.textContent='Good places to start';box.appendChild(h);
var g=document.createElement('div');g.className='tjs-empty-tiles';
tiles.forEach(function(t){var a=document.createElement('a');a.href=t[3];var i=document.createElement('i');i.className=t[0];var d=document.createElement('div');var b=document.createElement('b');b.textContent=t[1];var s=document.createElement('span');s.textContent=t[2];d.appendChild(b);d.appendChild(s);a.appendChild(i);a.appendChild(d);g.appendChild(a);});
box.appendChild(g);rs.parentNode.insertBefore(box,rs.nextSibling);
}
function run(){try{acc();}catch(e){}try{phones();}catch(e){}try{emptyCart();}catch(e){}}
if(document.readyState==='loading')document.addEventListener('DOMContentLoaded',function(){setTimeout(run,0);});else run();
window.addEventListener('load',function(){run();setTimeout(run,800);});
/* the cart can empty itself without a reload (item removed) */
if(window.jQuery)jQuery(document.body).on('updated_wc_div wc_cart_emptied removed_from_cart',function(){setTimeout(run,50);});
})();
TJSJS
	. '</script>';
}, 99999 );
