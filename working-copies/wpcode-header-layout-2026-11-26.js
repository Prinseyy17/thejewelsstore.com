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
