/**
 * TJS Header Layout (phones and tablets), 2026-11-26 (owner: "Rearrange the header as well please").
 * Below 1280px: menu button on the left; phones: menu + search | logo | wishlist + bag, AED/USD switch moved into the menu;
 * tablets: menu + logo | AED/USD, search, wishlist, bag (account is in the menu). 1024-1279px now uses this layout too,
 * because the desktop menu pushed the wishlist and bag off the screen there. Desktop (1280px+) unchanged.
 * Works with snippet 5518 (menu). Test the old header: ?tjs_oldheader=1. Undo: deactivate. Local copies: wpcode-header-layout-2026-11-26.css/.js
 */
add_action( 'wp_head', function () {
	if ( is_admin() || isset( $_GET['elementor-preview'] ) || isset( $_GET['tjs_oldheader'] ) ) return;
	echo '<style id="tjs-header-layout-css">' . <<<'TJSCSS'
/* TJS header layout for phones and tablets, 2026-11-26 (owner: "Rearrange the header as well please"). Desktop (1280px and up) unchanged. */
@media (max-width:1279px){
html body header#masthead#masthead .header-top-content{display:flex!important;flex-direction:row!important;justify-content:flex-start!important;align-items:center!important;flex-wrap:nowrap!important;gap:8px!important}
html body header#masthead#masthead .header-top-content>.rt-header-bottom,html body header#masthead#masthead .header-top-content .rt-shop-icons,html body header#masthead#masthead .header-top-content .rt-shop-icons>.menu-icon-wrapper,html body header#masthead#masthead .header-top-content .rt-shop-icons>.menu-icon-wrapper>div{display:contents!important}
html body header#masthead#masthead .header-top-content>.velvet-navigation{display:none!important}
html body header#masthead#masthead .header-top-content .header-offcanvas-menu{order:0!important;display:flex!important;margin:0!important;flex:0 0 auto}
html body header#masthead#masthead .header-top-content>.rt-top-left-side{order:2!important;margin:0 auto 0 4px!important;flex:0 1 auto;min-width:0}
html body header#masthead#masthead .header-top-content .wcuCurrencySwitcher{order:3!important;margin:0 4px 0 0!important;flex:0 0 auto}
html body header#masthead#masthead .header-top-content .tjs-mobile-search-button,html body header#masthead#masthead .header-top-content .menu-icon-wrapper .rt-search{order:4!important;flex:0 0 auto;margin:0!important}
html body header#masthead#masthead .header-top-content .menu-icon-wrapper .tjs-account-link{display:none!important}
html body header#masthead#masthead .header-top-content .menu-icon-wrapper .header-wishlist-icon{order:6!important;display:flex!important;flex:0 0 auto;margin:0!important}
html body header#masthead#masthead .header-top-content .menu-icon-wrapper .rt-cart-float-inner{order:7!important;flex:0 0 auto;margin:0!important}
}
/* Phones: menu and search on the left, logo in the middle, wishlist and bag on the right; the AED / USD switch moves into the menu */
@media (max-width:767px){
html body header#masthead#masthead .header-top-content{gap:4px!important}
html body header#masthead#masthead .header-top-content .tjs-mobile-search-button,html body header#masthead#masthead .header-top-content .menu-icon-wrapper .rt-search{order:1!important}
html body header#masthead#masthead .header-top-content>.rt-top-left-side{flex:1 1 auto;justify-content:center!important;margin:0!important}
html body header#masthead#masthead .header-top-content>.rt-top-left-side .site-branding,html body header#masthead#masthead .header-top-content>.rt-top-left-side .site-title{justify-content:center!important;margin:0 auto!important}
html body header#masthead#masthead .header-top-content>.rt-top-left-side img{max-width:132px!important;height:auto!important}
html body header#masthead#masthead .header-top-content .wcuCurrencySwitcher{display:none!important}
html body header#masthead#masthead .header-top-content .header-offcanvas-menu,html body header#masthead#masthead .header-top-content .tjs-mobile-search-button,html body header#masthead#masthead .header-top-content .menu-icon-wrapper .header-wishlist-icon,html body header#masthead#masthead .header-top-content .menu-icon-wrapper .rt-cart-float-inner{width:40px!important;height:40px!important;min-width:40px!important}
}
@media (max-width:359px){html body header#masthead#masthead .header-top-content .menu-icon-wrapper .header-wishlist-icon{display:none!important}}
/* AED / USD switch inside the phone menu (added by the script) */
html body .velvet-offcanvas-drawer .tjs-mm-currency{order:2!important;display:none;align-items:center;justify-content:space-between;gap:12px;margin:10px 18px 0;padding:10px 12px 10px 16px;border:1px solid #E9DDC2;border-radius:14px;background:#fff}
@media (max-width:767px){html body .velvet-offcanvas-drawer .tjs-mm-currency{display:flex}}
html body .velvet-offcanvas-drawer .tjs-mm-currency>span{font-size:12px;font-weight:700;letter-spacing:.12em;text-transform:uppercase;color:#7A5A1C}
html body .velvet-offcanvas-drawer .tjs-mm-currency>div{display:flex;padding:3px;border-radius:999px;background:#F3EAD5}
html body .velvet-offcanvas-drawer .tjs-mm-currency button{min-width:58px;min-height:36px;padding:0 14px;border:0!important;border-radius:999px;background:transparent;color:#173B38;font:700 13px/1 "DM Sans",sans-serif;letter-spacing:.06em;cursor:pointer}
html body .velvet-offcanvas-drawer .tjs-mm-currency button[aria-pressed="true"]{background:#173B38;color:#FFF8E6}
TJSCSS
	. '</style>';
}, 99999 );
add_action( 'wp_footer', function () {
	if ( is_admin() || isset( $_GET['elementor-preview'] ) || isset( $_GET['tjs_oldheader'] ) ) return;
	echo '<script id="tjs-header-layout-js">' . <<<'TJSJS'
(function(){'use strict';
if(window.__tjsHeaderLayout)return;window.__tjsHeaderLayout=true;
function setup(){
var d=document.querySelector('.velvet-offcanvas-drawer'),sw=document.querySelector('header#masthead .wcuCurrencySwitcher');
if(!d||!sw||d.querySelector('.tjs-mm-currency'))return;
var box=document.createElement('div');box.className='tjs-mm-currency';box.innerHTML='<span>Currency</span><div role="group" aria-label="Currency"></div>';
var grp=box.lastChild;
sw.querySelectorAll('li').forEach(function(li){var code=(li.textContent||'').trim();if(!code)return;var b=document.createElement('button');b.type='button';b.textContent=code;
b.addEventListener('click',function(){if(!li.classList.contains('wcuCurrent')){var t=li.querySelector('a,span')||li;t.click();}setTimeout(mark,80);});grp.appendChild(b);});
function mark(){var cur=(sw.querySelector('li.wcuCurrent')||{}).textContent;grp.querySelectorAll('button').forEach(function(b){b.setAttribute('aria-pressed',String(cur&&b.textContent===cur.trim()));});}
var acts=d.querySelector('.offcanvas-drawer-actions');if(acts&&acts.nextSibling)d.insertBefore(box,acts.nextSibling);else d.appendChild(box);
new MutationObserver(mark).observe(sw,{attributes:true,subtree:true,attributeFilter:['class']});mark();}
function go(){setup();[300,1000,2500,5000].forEach(function(t){setTimeout(setup,t);});}
if(document.readyState==='complete')go();else{window.addEventListener('load',go);if(document.readyState!=='loading')setup();else document.addEventListener('DOMContentLoaded',setup);}
})();
TJSJS
	. '</script>';
}, 99999 );
