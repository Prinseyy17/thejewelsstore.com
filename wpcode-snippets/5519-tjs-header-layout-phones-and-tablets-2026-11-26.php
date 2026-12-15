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


/* ===== Joined from snippet 5520 on 2026-12-10 ===== */
/**
 * TJS Desktop Header, 2026-11-26 (owner: "Rearrange the header for pc as well please. Make it pretty.").
 * 1280px and wider: two rows. Top: search pill | logo in the middle | AED/USD, account, wishlist, bag.
 * Bottom: the menu centred, with silver and gold dots and a gold underline on hover. Slimmer top row after scrolling.
 * The script pushes the page down by the extra header height. Phones/tablets: snippets 5518 and 5519.
 * Test the old header: ?tjs_oldheader=1. Undo: deactivate. Local copies: wpcode-desktop-header-2026-11-26.css/.js
 */
add_action( 'wp_head', function () {
	if ( is_admin() || isset( $_GET['elementor-preview'] ) || isset( $_GET['tjs_oldheader'] ) ) return;
	echo '<style id="tjs-desktop-header-css">' . <<<'TJSCSS'
/* TJS desktop header, 2026-11-26 (owner: "Rearrange the header for pc as well please. Make it pretty."). 1280px and wider only. */
@media (min-width:1280px){
html body header#masthead#masthead{background:linear-gradient(180deg,#FFFDF8 0%,#FFF8EC 100%)!important;box-shadow:0 10px 30px rgba(23,59,56,.07)!important;border-bottom:0!important}
html body header#masthead#masthead,html body header#masthead#masthead .main-header-section,html body header#masthead#masthead .header-top-wrapper,html body header#masthead#masthead .header-container{height:auto!important;min-height:0!important;max-height:none!important;overflow:visible!important}
html body header#masthead#masthead .header-container{padding-left:clamp(28px,3.2vw,56px)!important;padding-right:clamp(28px,3.2vw,56px)!important}
html body header#masthead#masthead .header-top-content{display:grid!important;grid-template-columns:1fr auto 1fr!important;grid-template-areas:"search logo tools" "nav nav nav"!important;align-items:center!important;column-gap:24px!important;row-gap:0!important;position:relative!important;max-width:1440px;margin:0 auto!important;min-height:0!important;height:auto!important}
/* Logo in the middle */
html body header#masthead#masthead .header-top-content>.rt-top-left-side{grid-area:logo!important;justify-self:center!important;margin:0!important;padding:14px 0 10px!important}
html body header#masthead#masthead .header-top-content>.rt-top-left-side img{width:auto!important;max-height:58px!important;max-width:230px!important;height:auto!important}
/* Right: currency and icons */
html body header#masthead#masthead .header-top-content>.rt-header-bottom{grid-area:tools!important;justify-self:end!important;display:flex!important;align-items:center!important;gap:14px!important;margin:0!important;position:static!important}
html body header#masthead#masthead .header-top-content .rt-shop-icons,html body header#masthead#masthead .header-top-content .rt-shop-icons>.menu-icon-wrapper,html body header#masthead#masthead .header-top-content .rt-shop-icons>.menu-icon-wrapper>div{position:static!important}
html body header#masthead#masthead .header-top-content .rt-shop-icons>.menu-icon-wrapper>div{gap:10px!important}
html body header#masthead#masthead .header-top-content .menu-icon-wrapper .item-icon{width:44px!important;height:44px!important;border-radius:50%!important;background:#fff!important;border:1px solid #EADFC6!important;box-shadow:0 2px 8px rgba(23,59,56,.05)!important;transition:transform .2s ease,box-shadow .2s ease,border-color .2s ease}
html body header#masthead#masthead .header-top-content .menu-icon-wrapper .item-icon:hover{transform:translateY(-1px);border-color:#D9B768!important;box-shadow:0 6px 16px rgba(184,135,60,.18)!important}
/* Left: search as a wide pill */
html body header#masthead#masthead .header-top-content .menu-icon-wrapper .rt-search{position:absolute!important;left:0!important;top:43px!important;transform:translateY(-50%)!important;width:clamp(220px,19vw,290px)!important;height:46px!important;border-radius:999px!important;justify-content:flex-start!important;gap:10px!important;padding:0 18px!important;cursor:pointer}
html body header#masthead#masthead .header-top-content .menu-icon-wrapper .rt-search:hover{transform:translateY(calc(-50% - 1px))!important}
html body header#masthead#masthead .header-top-content .menu-icon-wrapper .rt-search::after{content:"Search rings, earrings, silver…";font:500 14px/1 "DM Sans",sans-serif;color:#7C8A87;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
/* Menu on its own row, centred */
html body header#masthead#masthead .header-top-content>.velvet-navigation{grid-area:nav!important;justify-self:stretch!important;display:flex!important;justify-content:center!important;margin:0!important;padding:0!important;border-top:1px solid rgba(184,135,60,.22)!important;position:static!important}
html body header#masthead#masthead .velvet-navigation .menu-primary-menu-container{width:auto!important}
html body header#masthead#masthead #primary-menu{display:flex!important;justify-content:center!important;align-items:center!important;gap:clamp(18px,2.6vw,42px)!important;margin:0!important;padding:0!important}
html body header#masthead#masthead #primary-menu>li{margin:0!important;padding:0!important}
html body header#masthead#masthead #primary-menu>li#menu-item-4749{display:none!important}
html body header#masthead#masthead #primary-menu>li>a{position:relative!important;display:inline-flex!important;align-items:center!important;gap:8px!important;height:50px!important;padding:0 2px!important;font-family:"DM Sans",sans-serif!important;font-size:13.5px!important;font-weight:700!important;letter-spacing:.15em!important;text-transform:uppercase!important;color:#173B38!important}
html body header#masthead#masthead #primary-menu>li>a::after{content:"";position:absolute;left:50%;right:50%;bottom:10px;height:2px;border-radius:2px;background:linear-gradient(90deg,#E9B949,#B8873C);transition:left .25s ease,right .25s ease}
html body header#masthead#masthead #primary-menu>li:hover>a::after,html body header#masthead#masthead #primary-menu>li.current-menu-item>a::after,html body header#masthead#masthead #primary-menu>li.current-menu-ancestor>a::after{left:0;right:0}
html body header#masthead#masthead #primary-menu>li:hover>a{color:#9A6B1F!important}
html body header#masthead#masthead #primary-menu>li#menu-item-5387>a::before,html body header#masthead#masthead #primary-menu>li#menu-item-5408>a::before{content:"";width:10px;height:10px;border-radius:50%;box-shadow:inset 0 0 0 1px rgba(0,0,0,.08);flex:0 0 10px}
html body header#masthead#masthead #primary-menu>li#menu-item-5387>a::before{background:linear-gradient(135deg,#F4F6F6,#A9B3B2)}
html body header#masthead#masthead #primary-menu>li#menu-item-5408>a::before{background:linear-gradient(135deg,#F7DE8A,#C9922E)}
/* Scrolled: a slimmer top row */
html body header#masthead#masthead.headroom--not-top .header-top-content>.rt-top-left-side{padding:8px 0 6px!important}
html body header#masthead#masthead.headroom--not-top .header-top-content>.rt-top-left-side img{max-height:44px!important}
/* 14 Dec (owner: "animate it when the user is scrolling, and when it retracts" -> one row: search | menu | currency and icons, no logo). */
html body header#masthead#masthead.headroom--not-top .header-top-content{grid-template-columns:var(--tjs-sw) minmax(0,1fr) auto!important;grid-template-areas:"search nav tools"!important;column-gap:clamp(14px,1.6vw,28px)!important;min-height:70px!important}
html body header#masthead#masthead{--tjs-sw:clamp(190px,16vw,290px)}
html body header#masthead#masthead.headroom--not-top .header-top-content>.rt-top-left-side{display:none!important}
html body header#masthead#masthead.headroom--not-top .header-top-content .menu-icon-wrapper .rt-search{top:50%!important;width:var(--tjs-sw)!important}
html body header#masthead#masthead.headroom--not-top .header-top-content>.velvet-navigation{border-top:0!important}
html body header#masthead#masthead.headroom--not-top #primary-menu{gap:clamp(14px,1.9vw,40px)!important}
html body header#masthead#masthead.headroom--not-top #primary-menu>li>a{height:70px!important;font-size:13px!important;letter-spacing:.13em!important}
html body header#masthead#masthead.headroom--not-top #primary-menu>li>a::after{bottom:18px}
@media (max-width:1439px){html body header#masthead#masthead.headroom--not-top #primary-menu{gap:clamp(12px,1.4vw,22px)!important}html body header#masthead#masthead.headroom--not-top #primary-menu>li>a{font-size:12.5px!important;letter-spacing:.1em!important;gap:6px!important}html body header#masthead#masthead{--tjs-sw:clamp(170px,14vw,220px)}}
@media (prefers-reduced-motion:no-preference){
html body header#masthead#masthead.headroom--not-top .header-top-content{animation:tjsHdrSlim .42s cubic-bezier(.2,.75,.25,1) backwards}
html body header#masthead#masthead.headroom--not-top .header-top-content>*{animation:tjsHdrPart .5s cubic-bezier(.2,.75,.25,1) backwards}
html body header#masthead#masthead.headroom--not-top .header-top-content>.velvet-navigation{animation-delay:.05s}
html body header#masthead#masthead.headroom--not-top .header-top-content>.rt-header-bottom{animation-name:tjsHdrFade;animation-delay:.1s}
/* backwards, not both: a transform left on the row after the animation made the Shop dropdown size itself to the menu column (owner: "Fix desktop menu dropdown"). */
/* The theme hides the header while scrolling down and slides it back on scrolling up: replay the animation as it comes back (new names restart it). */
html body header#masthead#masthead.headroom--not-top.headroom--pinned .header-top-content{animation-name:tjsHdrSlim}
html body header#masthead#masthead.headroom--not-top.headroom--pinned .header-top-content>*{animation-name:tjsHdrPart}
html body header#masthead#masthead.headroom--not-top.headroom--pinned .header-top-content>.rt-header-bottom{animation-name:tjsHdrFade}
html body header#masthead#masthead.tjs-hdr-anim:not(.headroom--not-top) .header-top-content{animation:tjsHdrFull .45s cubic-bezier(.2,.75,.25,1) backwards}
html body header#masthead#masthead.tjs-hdr-anim:not(.headroom--not-top) .header-top-content>.rt-top-left-side{animation:tjsHdrLogo .5s cubic-bezier(.2,.75,.25,1) backwards}
}
@keyframes tjsHdrSlim{from{opacity:.35;transform:translateY(-12px)}to{opacity:1;transform:none}}
@keyframes tjsHdrFade{from{opacity:0}to{opacity:1}}
@keyframes tjsHdrFade2{from{opacity:0}to{opacity:1}}
@keyframes tjsHdrSlim2{from{opacity:.35;transform:translateY(-12px)}to{opacity:1;transform:none}}
@keyframes tjsHdrPart2{from{opacity:0;transform:translateY(-8px)}to{opacity:1;transform:none}}
@keyframes tjsHdrPart{from{opacity:0;transform:translateY(-8px)}to{opacity:1;transform:none}}
@keyframes tjsHdrFull{from{opacity:.35;transform:translateY(-8px)}to{opacity:1;transform:none}}
@keyframes tjsHdrLogo{from{opacity:0;transform:translateY(-10px) scale(.92)}to{opacity:1;transform:none}}
}
/* 14 Dec (owner: "Add it for tablets"): on tablets (768-1279px) the scrolled header is one row too: menu button | menu links | icons, with no logo. */
@media (min-width:768px) and (max-width:1279px){
html body header#masthead#masthead.headroom--not-top .header-top-content>.rt-top-left-side{display:none!important}
html body header#masthead#masthead.headroom--not-top .header-top-content .header-offcanvas-menu{order:-2!important}
html body header#masthead#masthead.headroom--not-top .header-top-content>.velvet-navigation{order:-1!important;display:flex!important;flex:1 1 auto!important;min-width:0!important;justify-content:center!important;align-items:center!important;border:0!important;margin:0 14px!important;padding:0!important;position:static!important}
html body header#masthead#masthead.headroom--not-top #primary-menu{display:flex!important;flex-wrap:nowrap!important;align-items:center!important;gap:clamp(12px,1.8vw,24px)!important;margin:0!important;padding:0!important}
html body header#masthead#masthead.headroom--not-top #primary-menu>li.menu-item-4749{display:none!important}
html body header#masthead#masthead.headroom--not-top #primary-menu>li>a{display:flex!important;align-items:center!important;gap:4px!important;height:72px!important;padding:0!important;white-space:nowrap!important;font-size:12px!important;letter-spacing:.08em!important}
}
@media (min-width:768px) and (max-width:1023px){
html body header#masthead#masthead.headroom--not-top .wcuCurrencySwitcher{display:none!important}
html body header#masthead#masthead.headroom--not-top #primary-menu{gap:clamp(10px,1.5vw,16px)!important}
html body header#masthead#masthead.headroom--not-top #primary-menu>li>a{font-size:11px!important;letter-spacing:.05em!important}
html body header#masthead#masthead.headroom--not-top #primary-menu>li>a .caret,html body header#masthead#masthead.headroom--not-top #primary-menu>li>a svg{display:none!important}
/* Too narrow for the dropdowns here: the links go straight to their pages, and the full menu is under the menu button. */
html body header#masthead#masthead.headroom--not-top #primary-menu>li>ul{display:none!important}
}
@media (min-width:768px) and (max-width:1279px) and (prefers-reduced-motion:no-preference){
html body header#masthead#masthead.headroom--not-top .header-top-content>*{animation:tjsTabIn .45s cubic-bezier(.2,.75,.25,1) backwards}
html body header#masthead#masthead.headroom--not-top.headroom--pinned .header-top-content>*{animation-name:tjsTabIn}
html body header#masthead#masthead.headroom--not-top .header-top-content>.velvet-navigation{animation-delay:.06s}
html body header#masthead#masthead.tjs-hdr-anim:not(.headroom--not-top) .header-top-content>.rt-top-left-side{animation:tjsTabIn .45s cubic-bezier(.2,.75,.25,1) backwards}
}
@keyframes tjsTabIn{from{opacity:0;transform:translateY(-8px)}to{opacity:1;transform:none}}
@keyframes tjsTabIn2{from{opacity:0;transform:translateY(-8px)}to{opacity:1;transform:none}}
/* 14 Dec: owner wants the header always visible while scrolling ("Always stay visible"). The theme hides it on scroll down with a negative margin; keep it in place at every width. The pinned rules above use the same animation names as the unpinned ones, so changing scroll direction does not replay the slide-in. */
html body header#masthead.site-header.headroom--unpinned{margin-top:0!important;transform:none!important}
TJSCSS
	. '</style>';
}, 99999 );
add_action( 'wp_footer', function () {
	if ( is_admin() || isset( $_GET['elementor-preview'] ) || isset( $_GET['tjs_oldheader'] ) ) return;
	echo '<script id="tjs-desktop-header-js">' . <<<'TJSJS'
(function(){'use strict';
if(window.__tjsDesktopHeader)return;window.__tjsDesktopHeader=true;
/* 15 Dec: allows for the page zoom (z), so it settles in one go instead of overshooting. */
/* The two-row header is taller than the space the theme reserves under it, so push the page down by the difference (1280px and wider, only while the page is at the top). */
function fit(){var h=document.querySelector('header#masthead'),c=document.getElementById('content');if(!h||!c)return;
if(window.innerWidth<1280){c.style.marginTop='';return;}
if(window.scrollY>2||h.classList.contains('headroom--not-top'))return;
var z=c.offsetWidth?c.getBoundingClientRect().width/c.offsetWidth:1,cur=parseFloat(getComputedStyle(c).marginTop)||0,base=c.getBoundingClientRect().top/z-cur,need=Math.round(h.getBoundingClientRect().bottom/z+6-base);
c.style.setProperty('margin-top',Math.max(-80,need)+'px');}
function go(){fit();[200,800,2000].forEach(function(t){setTimeout(fit,t);});}
if(document.readyState==='complete')go();else{window.addEventListener('load',go);document.addEventListener('DOMContentLoaded',fit);}
window.addEventListener('resize',fit);window.addEventListener('scroll',function(){if(window.scrollY<=2)fit();},{passive:true});
if(document.fonts&&document.fonts.ready)document.fonts.ready.then(fit);
/* 14 Dec: the full header only animates back in after the first scroll, so it does not animate on page load. */
window.addEventListener('scroll',function on(){var h=document.querySelector('header#masthead');if(h&&window.scrollY>2){h.classList.add('tjs-hdr-anim');window.removeEventListener('scroll',on);}},{passive:true});
if(window.ResizeObserver){var ro=new ResizeObserver(function(){fit();});['header#masthead','.fixed-header-space'].forEach(function(s){var e=document.querySelector(s);if(e)ro.observe(e);});}
})();
TJSJS
	. '</script>';
}, 99999 );
