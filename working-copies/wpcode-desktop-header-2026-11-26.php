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
}
TJSCSS
	. '</style>';
}, 99999 );
add_action( 'wp_footer', function () {
	if ( is_admin() || isset( $_GET['elementor-preview'] ) || isset( $_GET['tjs_oldheader'] ) ) return;
	echo '<script id="tjs-desktop-header-js">' . <<<'TJSJS'
(function(){'use strict';
if(window.__tjsDesktopHeader)return;window.__tjsDesktopHeader=true;
/* The two-row header is taller than the space the theme reserves under it, so push the page down by the difference (1280px and wider, only while the page is at the top). */
function fit(){var h=document.querySelector('header#masthead'),c=document.getElementById('content');if(!h||!c)return;
if(window.innerWidth<1280){c.style.marginTop='';return;}
if(window.scrollY>2||h.classList.contains('headroom--not-top'))return;
var cur=parseFloat(c.style.marginTop)||0,base=c.getBoundingClientRect().top-cur,need=Math.ceil(h.getBoundingClientRect().bottom+6-base);
c.style.setProperty('margin-top',Math.max(-80,need)+'px');}
function go(){fit();[200,800,2000].forEach(function(t){setTimeout(fit,t);});}
if(document.readyState==='complete')go();else{window.addEventListener('load',go);document.addEventListener('DOMContentLoaded',fit);}
window.addEventListener('resize',fit);window.addEventListener('scroll',function(){if(window.scrollY<=2)fit();},{passive:true});
if(document.fonts&&document.fonts.ready)document.fonts.ready.then(fit);
if(window.ResizeObserver){var ro=new ResizeObserver(function(){fit();});['header#masthead','.fixed-header-space'].forEach(function(s){var e=document.querySelector(s);if(e)ro.observe(e);});}
})();
TJSJS
	. '</script>';
}, 99999 );
