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
['n','New in','The latest pieces in the store',o+'/shop/?orderby=date']];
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
