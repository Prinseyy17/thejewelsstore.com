(function(){'use strict';
if(window.__tjsMobileMenu)return;window.__tjsMobileMenu=true;
var GOLD='/product-category/gold/',SILVER='/product-category/silver/',WA='https://wa.me/971506513677';
function setup(){
var d=document.querySelector('.velvet-offcanvas-drawer');if(!d||d.dataset.tjsMm)return;d.dataset.tjsMm='1';
var L={'rt-search':'Search','tjs-account-link':'Account','header-wishlist-icon':'Wishlist','rt-cart-float-inner':'Cart'};
d.querySelectorAll('.offcanvas-drawer-actions .item-icon').forEach(function(el){Object.keys(L).forEach(function(k){if(el.classList.contains(k)){var t=el.classList.contains('header-wishlist-icon')?el.querySelector('a'):el;if(t){t.setAttribute('data-tjs-label',L[k]);if(!el.getAttribute('aria-label'))el.setAttribute('aria-label',L[k]);}}});});
var nav=d.querySelector('.offcanvas-navigation');
if(nav&&!d.querySelector('.tjs-mm-metals')){var m=document.createElement('div');m.className='tjs-mm-metals';
m.innerHTML='<a class="tjs-mm-metal tjs-mm-gold" href="'+GOLD+'"><b>Shop Gold</b><span>9K to 22K</span></a><a class="tjs-mm-metal tjs-mm-silver" href="'+SILVER+'"><b>Shop Silver</b><span>Sterling silver</span></a>';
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
