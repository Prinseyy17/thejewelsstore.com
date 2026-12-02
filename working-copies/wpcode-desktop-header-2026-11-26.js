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
