/**
 * TJS Mobile Menu Redesign, 2026-11-26 (owner: "Re-do this mobile and tablet please").
 * Phone and tablet menu (below 1280px; was 1200px until 26 Nov header change): logo + round close button, labelled Search/Account/Wishlist/Cart tiles,
 * Shop Gold / Shop Silver tiles, clearer list with gold and silver dots, contact card with a WhatsApp button,
 * dimmed page behind (tap to close), floating buttons hidden while open. Desktop unchanged.
 * Test the old look: add ?tjs_oldmenu=1. Undo: deactivate. Local copies: wpcode-mobile-menu-2026-11-26.css/.js
 */
add_action( 'wp_head', function () {
	if ( is_admin() || isset( $_GET['elementor-preview'] ) || isset( $_GET['tjs_oldmenu'] ) ) return;
	echo '<style id="tjs-mobile-menu-css">' . <<<'TJSCSS'
/* TJS phone & tablet menu redesign, 2026-11-26 (owner: "Re-do this mobile and tablet please"). Scope: the off-canvas drawer below 1200px. */
@media (max-width:1279px){
html body header#masthead .velvet-offcanvas-drawer,html body .site-header .velvet-offcanvas-drawer.is-open{width:min(420px,88vw)!important;max-width:420px!important}
html body header#masthead .velvet-offcanvas-drawer{background:linear-gradient(180deg,#FFFDF8 0%,#FBF5E8 55%,#F6EEDB 100%)!important;box-shadow:-28px 0 70px rgba(8,30,28,.32)!important;border-radius:22px 0 0 22px!important;padding:0 0 calc(24px + env(safe-area-inset-bottom,0px))!important;overflow-y:auto!important;overflow-x:hidden!important;overscroll-behavior:contain;-webkit-overflow-scrolling:touch}
html body header#masthead .velvet-offcanvas-drawer.is-open{display:flex!important;flex-direction:column!important;justify-content:flex-start!important;align-items:stretch!important;gap:0!important;top:0!important;bottom:auto!important;height:100vh!important;height:100dvh!important;max-height:none!important}
html.tjs-mm-on body header#masthead{-webkit-backdrop-filter:none!important;backdrop-filter:none!important;transform:none!important;filter:none!important}
html body header#masthead .velvet-offcanvas-drawer>*{flex-shrink:0}

/* Head: logo left, close right */
html body header#masthead .velvet-offcanvas-drawer .rt-canva-logo-inner{order:1;display:flex!important;align-items:center!important;width:auto!important;height:auto!important;min-height:76px;padding:14px 76px 12px 22px!important;margin:0!important;border:0!important;border-bottom:1px solid rgba(23,59,56,.09)!important;background:transparent!important;position:sticky;top:0;z-index:3;background:rgba(255,253,248,.94)!important;backdrop-filter:blur(8px)}
html body header#masthead .velvet-offcanvas-drawer .rt-canva-logo-inner>a{display:block!important;width:auto!important;height:auto!important;margin:0!important;padding:0!important}
html body header#masthead .velvet-offcanvas-drawer .rt-canva-logo-inner img{display:block!important;width:150px!important;max-width:150px!important;height:auto!important}
html body header#masthead .velvet-offcanvas-drawer .rt_canva_description{display:none!important}
html body header#masthead .velvet-offcanvas-drawer .rt-crose{position:absolute!important;top:16px!important;right:18px!important;left:auto!important;z-index:5!important;width:44px!important;height:44px!important;border-radius:50%!important;display:flex!important;align-items:center!important;justify-content:center!important;background:#173B38!important;color:#FFF8E6!important;box-shadow:0 6px 16px rgba(23,59,56,.25)!important;cursor:pointer;margin:0!important;padding:0!important}
html body header#masthead .velvet-offcanvas-drawer .rt-crose svg{width:18px!important;height:18px!important}
html body header#masthead .velvet-offcanvas-drawer .rt-crose svg path{stroke:#FFF8E6!important;fill:#FFF8E6!important}

/* Quick actions: four labelled tiles */
html body header#masthead .velvet-offcanvas-drawer .offcanvas-drawer-actions{order:2;display:block!important;width:auto!important;height:auto!important;margin:0!important;padding:16px 18px 6px!important;border:0!important;position:static!important;background:transparent!important;box-shadow:none!important}
html body header#masthead .velvet-offcanvas-drawer.is-open>*{margin-top:0;margin-bottom:0}
html body header#masthead .velvet-offcanvas-drawer .offcanvas-drawer-actions .menu-icon-wrapper,html body header#masthead .velvet-offcanvas-drawer .offcanvas-drawer-actions .menu-icon-wrapper>div{display:grid!important;grid-template-columns:repeat(4,1fr)!important;gap:8px!important;width:100%!important;margin:0!important;padding:0!important}
html body header#masthead .velvet-offcanvas-drawer .offcanvas-drawer-actions .menu-icon-wrapper>div{grid-column:1/-1}
html body header#masthead .velvet-offcanvas-drawer .offcanvas-drawer-actions .item-icon{position:relative!important;display:flex!important;flex-direction:column!important;align-items:center!important;justify-content:center!important;gap:6px!important;width:auto!important;height:68px!important;min-width:0!important;margin:0!important;padding:8px 2px 6px!important;border:1px solid #E9DDC2!important;border-radius:14px!important;background:#fff!important;box-shadow:0 2px 8px rgba(23,59,56,.05)!important;color:#173B38!important;font-size:11.5px!important;font-weight:600!important;letter-spacing:.04em!important;line-height:1!important;cursor:pointer;text-decoration:none!important}
html body header#masthead .velvet-offcanvas-drawer .offcanvas-drawer-actions .item-icon>a{display:flex!important;flex-direction:column!important;align-items:center!important;gap:6px!important;width:auto!important;height:auto!important;color:inherit!important;position:static!important}
html body header#masthead .velvet-offcanvas-drawer .offcanvas-drawer-actions .item-icon svg{width:19px!important;height:19px!important}
html body header#masthead .velvet-offcanvas-drawer .offcanvas-drawer-actions .item-icon .rt-cart-icon{position:static!important;display:flex!important;flex-direction:column!important;align-items:center!important;gap:6px!important}
html body header#masthead .velvet-offcanvas-drawer .offcanvas-drawer-actions .item-icon::after,html body header#masthead .velvet-offcanvas-drawer .offcanvas-drawer-actions .item-icon>a::after{content:attr(data-tjs-label);display:block;font-family:"DM Sans",sans-serif;font-size:11.5px;font-weight:600;color:#173B38}
html body header#masthead .velvet-offcanvas-drawer .offcanvas-drawer-actions .item-icon.header-wishlist-icon::after{content:none}
html body header#masthead .velvet-offcanvas-drawer .offcanvas-drawer-actions .item-count,html body header#masthead .velvet-offcanvas-drawer .offcanvas-drawer-actions .rtsb-cart-icon-num,html body header#masthead .velvet-offcanvas-drawer .offcanvas-drawer-actions .cart-number-wrapper{position:absolute!important;top:6px!important;right:calc(50% - 22px)!important;left:auto!important;bottom:auto!important;min-width:18px!important;height:18px!important;padding:0 5px!important;border-radius:9px!important;background:#B8873C!important;color:#fff!important;font-size:10.5px!important;line-height:18px!important;text-align:center!important;transform:none!important;margin:0!important}
html body header#masthead .velvet-offcanvas-drawer .offcanvas-drawer-actions .cart-number-wrapper .rtsb-cart-icon-num{position:static!important;background:transparent!important;box-shadow:none!important;border:0!important;padding:0!important;min-width:0!important;width:auto!important;height:auto!important}
html body header#masthead .velvet-offcanvas-drawer .offcanvas-drawer-actions .item-count,html body header#masthead .velvet-offcanvas-drawer .offcanvas-drawer-actions .cart-number-wrapper{box-shadow:0 0 0 2px #fff!important;border:0!important}

/* Gold & silver tiles (added by the script) */
html body .velvet-offcanvas-drawer .tjs-mm-metals{order:3;display:grid;grid-template-columns:1fr 1fr;gap:10px;padding:12px 18px 6px}
html body .velvet-offcanvas-drawer .tjs-mm-metal{position:relative;display:flex;flex-direction:column;justify-content:flex-end;min-height:92px;padding:14px 14px 12px;border-radius:16px;text-decoration:none!important;overflow:hidden;box-shadow:0 8px 20px rgba(23,59,56,.12)}
html body .velvet-offcanvas-drawer .tjs-mm-metal b{font-family:Philosopher,"Cormorant Garamond",Georgia,serif;font-size:20px;font-weight:700;line-height:1.1}
html body .velvet-offcanvas-drawer .tjs-mm-metal span{margin-top:4px;font-size:11px;font-weight:700;letter-spacing:.12em;text-transform:uppercase}
html body .velvet-offcanvas-drawer .tjs-mm-metal::before{content:"";position:absolute;top:-30px;right:-30px;width:90px;height:90px;border-radius:50%;background:rgba(255,255,255,.22)}
html body .velvet-offcanvas-drawer .tjs-mm-gold{background:linear-gradient(135deg,#F7DE8A 0%,#E9B949 55%,#C9922E 100%);color:#2E2208!important}
html body .velvet-offcanvas-drawer .tjs-mm-gold b,html body .velvet-offcanvas-drawer .tjs-mm-gold span{color:#2E2208}
html body .velvet-offcanvas-drawer .tjs-mm-silver{background:linear-gradient(135deg,#1F4A46 0%,#173B38 60%,#0F2B29 100%);color:#F2F4F3!important}
html body .velvet-offcanvas-drawer .tjs-mm-silver b{color:#F2F4F3}
html body .velvet-offcanvas-drawer .tjs-mm-silver span{color:#C9D3D1}

/* Menu list */
html body header#masthead .velvet-offcanvas-drawer .offcanvas-navigation{order:4;display:block!important;width:auto!important;height:auto!important;margin:0!important;padding:8px 18px 4px!important;border:0!important}
html body header#masthead .velvet-offcanvas-drawer .menu-primary-menu-container,html body header#masthead .velvet-offcanvas-drawer #rt-offcanvas-menu{width:100%!important;height:auto!important;margin:0!important;padding:0!important}
html body header#masthead .velvet-offcanvas-drawer #rt-offcanvas-menu>li{margin:0!important;padding:0!important;border:0!important;border-bottom:1px solid rgba(23,59,56,.09)!important;height:auto!important}
html body header#masthead .velvet-offcanvas-drawer #rt-offcanvas-menu>li:last-child{border-bottom:0!important}
html body header#masthead .velvet-offcanvas-drawer #rt-offcanvas-menu>li>a{display:flex!important;align-items:center!important;gap:12px!important;min-height:56px!important;height:auto!important;padding:4px 2px!important;font-family:"DM Sans",sans-serif!important;font-size:14.5px!important;font-weight:700!important;letter-spacing:.1em!important;text-transform:uppercase!important;color:#173B38!important;position:relative!important}
html body header#masthead .velvet-offcanvas-drawer #rt-offcanvas-menu>li.current-menu-item>a{color:#9A6B1F!important}
html body header#masthead .velvet-offcanvas-drawer #rt-offcanvas-menu>li>a .caret{position:absolute!important;right:0!important;top:50%!important;left:auto!important;width:34px!important;height:34px!important;margin:-17px 0 0!important;border-radius:50%!important;background:#F3EAD5!important;display:flex!important;align-items:center!important;justify-content:center!important;transform:none!important;transition:transform .25s ease,background .2s ease}
html body header#masthead .velvet-offcanvas-drawer #rt-offcanvas-menu>li>a .caret svg{width:11px!important;height:11px!important}
html body header#masthead .velvet-offcanvas-drawer #rt-offcanvas-menu>li.tjs-mm-open>a .caret{transform:rotate(180deg)!important;background:#173B38!important}
html body header#masthead .velvet-offcanvas-drawer #rt-offcanvas-menu>li.tjs-mm-open>a .caret svg path{fill:#FFF8E6!important;stroke:#FFF8E6!important}
html body header#masthead .velvet-offcanvas-drawer #rt-offcanvas-menu>li.tjs-mm-dot>a::before{content:"";flex:0 0 12px;width:12px;height:12px;border-radius:50%;box-shadow:inset 0 0 0 1px rgba(0,0,0,.08)}
html body header#masthead .velvet-offcanvas-drawer #rt-offcanvas-menu>li.tjs-mm-gold-li>a::before{background:linear-gradient(135deg,#F7DE8A,#C9922E)}
html body header#masthead .velvet-offcanvas-drawer #rt-offcanvas-menu>li.tjs-mm-silver-li>a::before{background:linear-gradient(135deg,#F4F6F6,#A9B3B2)}
/* Sub-menus */
html body header#masthead .velvet-offcanvas-drawer #rt-offcanvas-menu>li>ul.dropdown-menu{margin:0 0 12px 6px!important;padding:2px 0 2px 16px!important;border:0!important;border-left:2px solid #E5D3A6!important;background:transparent!important;box-shadow:none!important}
html body header#masthead .velvet-offcanvas-drawer #rt-offcanvas-menu>li.mega-menu>ul.dropdown-menu>li>a{font-family:"DM Sans",sans-serif!important;font-size:11px!important;font-weight:700!important;letter-spacing:.16em!important;color:#9A6B1F!important;padding:16px 0 4px!important;min-height:0!important}
html body header#masthead .velvet-offcanvas-drawer #rt-offcanvas-menu>li.mega-menu>ul.dropdown-menu>li:first-child>a{padding-top:6px!important}
html body header#masthead .velvet-offcanvas-drawer #rt-offcanvas-menu>li.mega-menu>ul.dropdown-menu>li>ul.sub-menu>li>a{min-height:42px!important;font-size:15px!important;font-weight:500!important;color:#29433F!important}
html body header#masthead .velvet-offcanvas-drawer #rt-offcanvas-menu>li:not(.mega-menu)>ul.dropdown-menu>li>a{display:flex!important;align-items:center!important;min-height:44px!important;padding:4px 0!important;font-size:15px!important;font-weight:500!important;letter-spacing:0!important;text-transform:none!important;color:#29433F!important}

/* Contact card */
html body header#masthead .velvet-offcanvas-drawer .offcanvas-address:not(.rt-social-icons){order:5;display:block!important;width:auto!important;height:auto!important;margin:14px 18px 0!important;padding:18px 18px 16px!important;border:0!important;border-radius:18px!important;background:linear-gradient(145deg,#1F4A46 0%,#173B38 70%)!important;color:#EAF0EE!important}
html body header#masthead .velvet-offcanvas-drawer .offcanvas-address .contact-info-title{margin:0 0 10px!important;font-family:Philosopher,"Cormorant Garamond",Georgia,serif!important;font-size:21px!important;color:#FBE9B4!important;width:auto!important;height:auto!important}
html body header#masthead .velvet-offcanvas-drawer .offcanvas-address .offcanvas-info{margin:0!important;padding:0!important;width:auto!important;height:auto!important}
html body header#masthead .velvet-offcanvas-drawer .offcanvas-address .offcanvas-info li{display:flex!important;align-items:flex-start!important;gap:10px!important;margin:0 0 8px!important;padding:0!important;font-size:14.5px!important;line-height:1.5!important;color:#EAF0EE!important;width:auto!important;height:auto!important}
html body header#masthead .velvet-offcanvas-drawer .offcanvas-address .offcanvas-info li a{color:#EAF0EE!important;text-decoration:none!important;height:auto!important}
html body header#masthead .velvet-offcanvas-drawer .offcanvas-address .offcanvas-info li i,html body header#masthead .velvet-offcanvas-drawer .offcanvas-address .offcanvas-info li svg{color:#F2C84B!important;fill:#F2C84B!important;margin-top:3px!important}
html body .velvet-offcanvas-drawer .tjs-mm-wa{display:flex;align-items:center;justify-content:center;gap:10px;margin-top:12px;min-height:48px;border-radius:999px;background:#F2C84B;color:#173B38!important;font-weight:700;font-size:14px;letter-spacing:.06em;text-transform:uppercase;text-decoration:none!important}
html body .velvet-offcanvas-drawer .tjs-mm-wa svg{width:18px;height:18px;fill:#173B38}
html body header#masthead .velvet-offcanvas-drawer .rt-social-icons{display:none!important}

/* Page behind: dim, lock, hide floating buttons and the bottom bar */
.tjs-mm-scrim{position:fixed;inset:0;z-index:999990;background:rgba(8,28,26,.52);-webkit-backdrop-filter:blur(3px);backdrop-filter:blur(3px);opacity:0;pointer-events:none;transition:opacity .25s ease}
html.tjs-mm-on .tjs-mm-scrim{opacity:1;pointer-events:auto}
html.tjs-mm-on,html.tjs-mm-on body{overflow:hidden!important}
html.tjs-mm-on #tjsWhatsappFloat,html.tjs-mm-on .tjs-mobile-conversion,html.tjs-mm-on #ea11y-root{visibility:hidden!important}
html.tjs-mm-on .velvet-body-overlay{display:none!important}
html body header#masthead .velvet-offcanvas-drawer.is-open{z-index:999999!important}
}
TJSCSS
	. '</style>';
}, 99999 );
add_action( 'wp_footer', function () {
	if ( is_admin() || isset( $_GET['elementor-preview'] ) || isset( $_GET['tjs_oldmenu'] ) ) return;
	echo '<script id="tjs-mobile-menu-js">' . <<<'TJSJS'
(function(){'use strict';
if(window.__tjsMobileMenu)return;window.__tjsMobileMenu=true;
var GOLD='/product-category/gold/',SILVER='/product-category/silver/',WA='https://wa.me/971506513677';
function setup(){
var d=document.querySelector('.velvet-offcanvas-drawer');if(!d||d.dataset.tjsMm)return;d.dataset.tjsMm='1';
var L={'rt-search':'Search','tjs-account-link':'Account','header-wishlist-icon':'Wishlist','rt-cart-float-inner':'Cart'};
d.querySelectorAll('.offcanvas-drawer-actions .item-icon').forEach(function(el){Object.keys(L).forEach(function(k){if(el.classList.contains(k)){var t=el.classList.contains('header-wishlist-icon')?el.querySelector('a'):el;if(t){t.setAttribute('data-tjs-label',L[k]);if(!el.getAttribute('aria-label'))el.setAttribute('aria-label',L[k]);}}});});
var nav=d.querySelector('.offcanvas-navigation');
if(nav&&!d.querySelector('.tjs-mm-metals')){var m=document.createElement('div');m.className='tjs-mm-metals';
var SV=d.querySelector('a[href*="/product-category/silver/"]');/* 24 Dec: silver tile only while the menu has silver */
m.innerHTML='<a class="tjs-mm-metal tjs-mm-gold"'+(SV?'':' style="grid-column:1/-1"')+' href="'+GOLD+'"><b>Shop Gold</b><span>9K to 22K</span></a>'+(SV?'<a class="tjs-mm-metal tjs-mm-silver" href="'+SILVER+'"><b>Shop Silver</b><span>Sterling silver</span></a>':'');
nav.parentNode.insertBefore(m,nav);}
d.querySelectorAll('#rt-offcanvas-menu>li>a').forEach(function(a){var h=a.getAttribute('href')||'';var li=a.parentNode;if(/product-category\/gold\/?$/.test(h))li.classList.add('tjs-mm-dot','tjs-mm-gold-li');if(/product-category\/silver\/?$/.test(h))li.classList.add('tjs-mm-dot','tjs-mm-silver-li');});
var info=d.querySelector('.offcanvas-address .offcanvas-info');
if(info&&!d.querySelector('.tjs-mm-wa')){var w=document.createElement('a');w.className='tjs-mm-wa';w.href=WA;w.target='_blank';w.rel='noopener';
w.innerHTML='<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 2a10 10 0 0 0-8.6 15.1L2 22l5-1.3A10 10 0 1 0 12 2zm0 18.2a8.2 8.2 0 0 1-4.2-1.2l-.3-.2-3 .8.8-2.9-.2-.3A8.2 8.2 0 1 1 12 20.2zm4.5-6.1c-.2-.1-1.5-.7-1.7-.8-.2-.1-.4-.1-.6.1l-.8 1c-.1.2-.3.2-.5.1a6.7 6.7 0 0 1-3.3-2.9c-.2-.4.2-.4.7-1.3.1-.2 0-.3 0-.4l-.8-1.8c-.2-.5-.4-.4-.6-.4h-.5a1 1 0 0 0-.7.3 3 3 0 0 0-.9 2.2 5.2 5.2 0 0 0 1.1 2.7 11.8 11.8 0 0 0 4.5 4c1.7.7 2.3.8 3.2.6.5-.1 1.5-.6 1.7-1.2.2-.6.2-1.1.2-1.2-.1-.1-.3-.2-.5-.3z"/></svg>Chat on WhatsApp';
info.parentNode.appendChild(w);}
var s=document.createElement('div');s.className='tjs-mm-scrim';s.setAttribute('aria-hidden','true');d.parentNode.insertBefore(s,d);
s.addEventListener('click',function(){var c=d.querySelector('.rt-crose');if(c)c.click();});
function sync(){var on=d.classList.contains('is-open')&&window.innerWidth<1280;document.documentElement.classList.toggle('tjs-mm-on',on);
d.querySelectorAll('#rt-offcanvas-menu>li.menu-item-has-children').forEach(function(li){var u=li.querySelector(':scope>ul');li.classList.toggle('tjs-mm-open',!!u&&u.offsetHeight>4);});}
new MutationObserver(sync).observe(d,{attributes:true,attributeFilter:['class'],subtree:true});
d.addEventListener('click',function(){[60,350,700].forEach(function(t){setTimeout(sync,t);});});
document.addEventListener('keydown',function(e){if(e.key==='Escape'&&d.classList.contains('is-open')){var c=d.querySelector('.rt-crose');if(c)c.click();}});
window.addEventListener('resize',sync);sync();}
if(document.readyState==='loading')document.addEventListener('DOMContentLoaded',setup);else setup();
})();
TJSJS
	. '</script>';
}, 99999 );
