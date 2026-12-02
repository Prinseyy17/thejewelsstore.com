(function(){
var D=window.tjsPP2||{};var o=location.origin;
var SILVER=D.silver||o+'/product-category/silver/',GOLD=D.gold||o+'/product-category/gold/';
function el(t,c,txt){var e=document.createElement(t);if(c)e.className=c;if(txt!=null)e.textContent=txt;return e;}
function money(n){n=+n||0;return 'AED '+n.toLocaleString('en-US',{minimumFractionDigits:n%1?2:0,maximumFractionDigits:2});}
/* Old menu: second phone number under Contact Info */
function oldMenu(){
document.querySelectorAll('.offcanvas-info').forEach(function(ul){
if(ul.getAttribute('data-tjs-ph'))return;var a=ul.querySelector('a[href^="tel:"]');if(!a)return;
ul.setAttribute('data-tjs-ph','1');var li=a.closest('li');
a.href='tel:+971506513677';a.textContent='+971 50 651 3677';
var li2=li.cloneNode(true);var a2=li2.querySelector('a');a2.href='tel:+971528854793';a2.textContent='+971 52 885 4793';
li.parentNode.insertBefore(li2,li.nextSibling);});
}
/* 6. FAQ: a silver pricing answer, and tap-to-open questions on phones */
function faq(){
var box=document.querySelector('.elementor-element-9f2a135');if(!box||box.getAttribute('data-tjs-faq'))return;
var arts=[].slice.call(box.querySelectorAll(':scope>article'));if(!arts.length)return;
box.setAttribute('data-tjs-faq','1');box.classList.add('tjs-faq');
var sv=arts.filter(function(a){var h=a.querySelector('h3');return h&&/silver as well as gold/i.test(h.textContent);})[0];
if(sv){var n=sv.cloneNode(true);[n].concat([].slice.call(n.querySelectorAll('*'))).forEach(function(x){x.removeAttribute('data-id');x.removeAttribute('data-interaction-id');});
n.querySelector('h3').textContent='How are silver pieces priced?';
n.querySelector('p').textContent='Each silver piece is priced by its weight in grams. You can see the weight on the piece’s page. Prices are shown before VAT, and 5% UAE VAT is added in the cart.';
sv.parentNode.insertBefore(n,sv.nextSibling);arts.splice(arts.indexOf(sv)+1,0,n);}
arts.forEach(function(a,i){var h=a.querySelector('h3'),p=a.querySelector('p');if(!h||!p)return;
var id='tjs-faq-a'+i;p.id=id;var b=el('button','tjs-faq-q',h.textContent.trim());b.type='button';b.setAttribute('aria-controls',id);b.setAttribute('aria-expanded','false');
h.textContent='';h.appendChild(b);
b.addEventListener('click',function(){var on=!a.classList.contains('tjs-open');a.classList.toggle('tjs-open',on);b.setAttribute('aria-expanded',on?'true':'false');});});
}
/* 7. Silver from AED X */
function fromText(lead){var f=el('span');f.appendChild(document.createTextNode(lead));
if(D.from>0){var pr=el('span','tjs-from-price');pr.appendChild(document.createTextNode(', from '));pr.appendChild(el('b','',money(D.from)));pr.appendChild(document.createTextNode(' + VAT'));f.appendChild(pr);}
return f;}
function silverStrip(){
/* shown on Shop and on the Silver and Gold category pages (and their sub-categories) */
var M=document.body.classList.contains('woocommerce-shop')?'all':(D.metal||'');
var col=M&&document.querySelector('.elementor-element-a59823d>.elementor-widget-wrap');
if(col&&!document.querySelector('.tjs-metal-bar')){
var bar=el('div','tjs-metal-bar tjs-metal-'+M),nav=el('nav');nav.setAttribute('aria-label','Shop by metal');
[['all','All pieces','',o+'/shop/'],['silver','Silver','s',SILVER],['gold','Gold','g',GOLD]].forEach(function(t){var a=el('a',t[0]===M?'on':'');a.href=t[3];if(t[2])a.appendChild(el('i',t[2]));a.appendChild(document.createTextNode(t[1]));if(t[0]===M)a.setAttribute('aria-current','page');nav.appendChild(a);});
bar.appendChild(nav);var p=el('p','tjs-from');
if(M==='gold')p.appendChild(el('span','','Gold and diamonds, with a price or a personal quote'));
else if(M==='silver'){p.appendChild(fromText('925 sterling silver, priced by weight'));}
else p.appendChild(fromText('Silver is priced by weight'));
bar.appendChild(p);col.insertBefore(bar,col.firstChild);}
var head=document.querySelector('#tjsh2-silver .head');
if(head&&!document.querySelector('.tjs-from-line')){var l=el('p','tjs-from-line tjs-from');l.appendChild(fromText('Sterling silver, priced online by weight'));head.parentNode.insertBefore(l,head.nextSibling);}
}
/* 8. Product: icon row */
var IC={w:'<path d="M7 8h10l3 12H4z"/><circle cx="12" cy="5.5" r="2.5"/>',m:'<path d="M6.5 4h11L21 9l-9 11L3 9z"/><path d="M3 9h18M9 4l3 5 3-5M12 20 9 9m3 11 3-11"/>',d:'<path d="M2.5 6.5h11v9h-11zM13.5 9.5h4l3 3v3h-7"/><circle cx="6.5" cy="17.5" r="1.8"/><circle cx="16.5" cy="17.5" r="1.8"/>',v:'<path d="M6 3h12v18l-3-2-3 2-3-2-3 2z"/><path d="M9 8h6M9 12h6"/>',l:'<rect x="5" y="11" width="14" height="10" rx="2"/><path d="M8 11V7a4 4 0 0 1 8 0v4"/>'};
function productIcons(){
var box=document.querySelector('body.single-product .tjs-product-assurance');if(!box||box.classList.contains('tjs-ai'))return;
var wt='',mt='';var wc=document.querySelector('.woocommerce-product-attributes-item--weight td');if(wc)wt=wc.textContent.replace(/\s+/g,' ').trim();
var desc=document.querySelector('#tab-description');if(desc){var t=desc.innerHTML.replace(/<br\s*\/?>|<\/(p|li|div|h\d)>/gi,'\n').replace(/<[^>]+>/g,'');var m=t.match(/Metal:\s*([^\n]+)/i);if(m)mt=m[1].replace(/&amp;/g,'&').replace(/\s+/g,' ').trim();}
var tiles=[];
if(wt)tiles.push(['w',wt,'Weight']);
if(mt)tiles.push(/silver/i.test(mt)&&!/gold/i.test(mt)?['m','Sterling silver','925 silver']:['m',mt.length>30?mt.slice(0,28)+'…':mt,'Metal']);
tiles.push(['d','Free delivery','Across the UAE']);
tiles.push(['v','5% VAT','Added in the cart']);
if(tiles.length<4)tiles.push(['l','Secure checkout','Card, Tabby or bank transfer']);
var g=el('div','tjs-ai-grid');tiles.forEach(function(t){var c=el('div');c.innerHTML='<svg viewBox="0 0 24 24" aria-hidden="true">'+IC[t[0]]+'</svg>';var d=el('div');d.appendChild(el('b','',t[1]));d.appendChild(el('span','',t[2]));c.appendChild(d);g.appendChild(c);});
box.insertBefore(g,box.firstChild);box.classList.add('tjs-ai');
}
/* 9. Contact: map link and opening hours (Mon to Fri, 11:00 to 20:00 Dubai time, as in the footer) */
function dubaiNow(){var f=new Intl.DateTimeFormat('en-GB',{timeZone:'Asia/Dubai',weekday:'short',hour:'2-digit',minute:'2-digit',hourCycle:'h23'}).formatToParts(new Date());var r={};f.forEach(function(x){r[x.type]=x.value;});return {d:['Sun','Mon','Tue','Wed','Thu','Fri','Sat'].indexOf(r.weekday),m:(+r.hour)*60+(+r.minute)};}
function status(){var n=dubaiNow(),wk=n.d>=1&&n.d<=5,O=660,C=1200;
if(wk&&n.m>=O&&n.m<C)return [true,'Open now · until 20:00'];
if(wk&&n.m<O)return [false,'Closed · opens 11:00 today'];
if(n.d>=1&&n.d<=4)return [false,'Closed · opens tomorrow 11:00'];
return [false,'Closed · opens Mon 11:00'];}
function contact(){
var loc=document.querySelector('.elementor-element-1998afa');if(!loc||loc.getAttribute('data-tjs-c'))return;loc.setAttribute('data-tjs-c','1');
var ch=loc.querySelector('.content-holder');if(ch){var a=el('a','tjs-map-link','Get directions →');a.href='https://www.google.com/maps/search/?api=1&query='+encodeURIComponent('Gold Souk, Al Ras, Deira, Dubai');a.target='_blank';a.rel='noopener';ch.appendChild(a);}
var hc=loc.cloneNode(true);hc.removeAttribute('data-id');hc.classList.add('tjs-hours-card');
var lm=hc.querySelector('.tjs-map-link');if(lm)lm.remove();
var sv=hc.querySelector('.icon-wrap svg');if(sv){sv.setAttribute('viewBox','0 0 512 512');sv.innerHTML='<path d="M256 8C119 8 8 119 8 256s111 248 248 248 248-111 248-248S393 8 256 8zm57.1 350.1L224.9 294c-3.1-2.3-4.9-5.9-4.9-9.7V116c0-6.6 5.4-12 12-12h48c6.6 0 12 5.4 12 12v137.7l63.5 46.2c5.4 3.9 6.5 11.4 2.6 16.8l-28.2 38.8c-3.9 5.3-11.4 6.5-16.8 2.6z"></path>';}
var h=hc.querySelector('.info-title');if(h)h.textContent='Opening hours';
var c2=hc.querySelector('.content-holder');if(c2){c2.textContent='';c2.appendChild(el('p','','Mon – Fri, 11:00 – 20:00'));var s=status();var b=el('span','tjs-open-badge'+(s[0]?' is-open':''),s[1]);c2.appendChild(b);}
loc.parentNode.insertBefore(hc,loc.nextSibling);
}
/* Contact: the second number gets its own call button; the message card's content is centred on desktop */
function contactCall(){
var act=document.querySelector('.tjs-contact-actions>div');if(!act||act.getAttribute('data-tjs-2'))return;var a1=act.querySelector('a[href^="tel:"]');if(!a1)return;
act.setAttribute('data-tjs-2','1');var a2=a1.cloneNode(true);a2.href='tel:+971528854793';a2.textContent='Call +971 52 885 4793';a1.parentNode.insertBefore(a2,a1.nextSibling);
var m=document.querySelector('.elementor-element-875e0d1');if(m)m.classList.add('tjs-contact-center');
}
/* Cookie banner on phones: slimmer (the head script does this first; this is the fallback) */
function cookie(){var h=document.getElementById('cookiez-banner');if(h&&h.shadowRoot&&window.__tjsCcSlim)window.__tjsCcSlim(h.shadowRoot);}
function run(){[oldMenu,faq,silverStrip,productIcons,contact,contactCall,cookie].forEach(function(f){try{f();}catch(e){}});}
if(document.readyState==='loading')document.addEventListener('DOMContentLoaded',function(){setTimeout(run,0);});else run();
window.addEventListener('load',function(){run();setTimeout(run,800);setTimeout(run,2500);});
})();
