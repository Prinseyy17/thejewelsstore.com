/**
 * TJS Photo zoom — 2026-12-24 (WPCode PHP snippet, Run Everywhere). Owner: "For Product page, the image should be zoomed by
 * either pinch, or by tap, or by magnifier." Product pages: tapping or clicking a photo opens it full screen, where it can be
 * pinched, double-tapped, scrolled (mouse wheel) and dragged, with arrows for the other photos. On computers, moving the
 * pointer over the photo still magnifies it in place (WooCommerce's zoom). The old full-screen button opens the same view.
 * Undo: deactivate (the old lightbox comes back).
 */
add_action( 'wp_footer', function () {
	if ( ! function_exists( 'is_product' ) || ! is_product() ) {
		return;
	}
	echo '<style id="tjs-zoom-css">' . <<<'TJSZCSS'
.rtwpvg-gallery-image{cursor:zoom-in}
.rtwpvg-slider-wrapper{position:relative}
.tjs-zhint{position:absolute;left:12px;bottom:12px;z-index:5;padding:7px 12px;border-radius:999px;background:rgba(255,253,248,.92);color:#173B38;font:600 12px/1.3 "DM Sans",system-ui,sans-serif;pointer-events:none}
.tjs-z{position:fixed;inset:0;z-index:2147483000;margin:0;padding:0;border:0;width:100%;height:100%;max-width:none;max-height:none;background:#FBF7EF;color:#173B38;overflow:hidden}
.tjs-z::backdrop{background:#FBF7EF}
.tjs-z .st{position:absolute;inset:0;display:flex;align-items:center;justify-content:center;touch-action:none;cursor:zoom-in;overflow:hidden}
.tjs-z .st.in{cursor:grab}.tjs-z .st.drag{cursor:grabbing}
.tjs-z .st img{width:min(100vw,100vh);height:min(100vw,100vh);max-width:none;object-fit:contain;transform-origin:50% 50%;user-select:none;-webkit-user-drag:none;pointer-events:none;will-change:transform}
html body .tjs-z button{position:absolute;z-index:2;display:flex;align-items:center;justify-content:center;width:48px;height:48px;min-height:0;padding:0;border:1px solid rgba(23,59,56,.25);border-radius:50%;background:#FFFDF8;color:#173B38;font:400 24px/1 system-ui,sans-serif;cursor:pointer}
html body .tjs-z .x{right:16px;top:16px}html body .tjs-z .pv{left:16px;top:calc(50% - 24px)}html body .tjs-z .nx{right:16px;top:calc(50% - 24px)}
html body .tjs-z button[hidden]{display:none}
html body .tjs-z button:focus-visible{outline:3px solid #B8873C;outline-offset:2px}
.tjs-z .ct{position:absolute;left:0;right:0;bottom:18px;text-align:center;font:600 13px/1.4 "DM Sans",system-ui,sans-serif;pointer-events:none}
.tjs-z .ct span{padding:7px 14px;border-radius:999px;background:rgba(255,253,248,.92)}
@media (max-width:767px){html body .tjs-z .pv,html body .tjs-z .nx{top:auto;bottom:64px}}
TJSZCSS
	. '</style><script id="tjs-zoom-js">' . <<<'TJSZJS'
(function(){function init(){
var g=document.querySelector('.rtwpvg-wrapper');if(!g||g.getAttribute('data-tjs-z')||!window.HTMLDialogElement)return;g.setAttribute('data-tjs-z','1');
var touch=window.matchMedia&&matchMedia('(hover: none)').matches,w=g.querySelector('.rtwpvg-slider-wrapper');
if(w){var hn=document.createElement('span');hn.className='tjs-zhint';hn.textContent=touch?'Tap to zoom':'Click to enlarge';w.appendChild(hn);}
var dg,st,im,ct,pv,nx,L=[],at=0,s=1,x=0,y=0,pt={},d0=0,s0=1,mv=false,lt=0,last=null,sx=0,sy=0;
function list(){L=[];g.querySelectorAll('.rtwpvg-gallery-image img[data-large_image]').forEach(function(i){var u=i.getAttribute('data-large_image');if(u&&!L.some(function(o){return o.u===u;}))L.push({u:u,a:i.alt||''});});}
function lim(){var r=im.offsetWidth,vx=Math.max(0,(r*s-st.clientWidth)/2),vy=Math.max(0,(r*s-st.clientHeight)/2);x=Math.max(-vx,Math.min(vx,x));y=Math.max(-vy,Math.min(vy,y));}
function draw(){lim();im.style.transform='translate('+x+'px,'+y+'px) scale('+s+')';st.classList.toggle('in',s>1.01);}
function zoom(n,cx,cy){n=Math.max(1,Math.min(5,n));var r=st.getBoundingClientRect(),k=r.width/st.clientWidth||1,px=(cx-r.left-r.width/2)/k,py=(cy-r.top-r.height/2)/k;x=px-(px-x)*n/s;y=py-(py-y)*n/s;s=n;if(s===1){x=0;y=0;}draw();}
function go(i){at=(i+L.length)%L.length;s=1;x=0;y=0;im.src=L[at].u;im.alt=L[at].a;draw();pv.hidden=nx.hidden=L.length<2;tip();}
function tip(){ct.innerHTML='';var e=document.createElement('span');e.textContent=(L.length>1?(at+1)+' of '+L.length+' · ':'')+(touch?'Pinch or double-tap to zoom':'Click or scroll to zoom, drag to move');ct.appendChild(e);}
function build(){dg=document.createElement('dialog');dg.className='tjs-z';dg.setAttribute('aria-label','Product photo');dg.innerHTML='<div class="st"><img alt="" draggable="false"></div><button type="button" class="pv" aria-label="Previous photo">‹</button><button type="button" class="nx" aria-label="Next photo">›</button><button type="button" class="x" aria-label="Close">×</button><div class="ct" aria-hidden="true"></div>';document.body.appendChild(dg);
st=dg.querySelector('.st');im=dg.querySelector('img');ct=dg.querySelector('.ct');pv=dg.querySelector('.pv');nx=dg.querySelector('.nx');
pv.onclick=function(){go(at-1);};nx.onclick=function(){go(at+1);};dg.querySelector('.x').onclick=function(){dg.close();};
dg.addEventListener('close',function(){document.documentElement.style.overflow='';if(last&&last.focus)last.focus({preventScroll:true});});
dg.addEventListener('keydown',function(e){if(e.key==='ArrowLeft'&&L.length>1)go(at-1);else if(e.key==='ArrowRight'&&L.length>1)go(at+1);else if(e.key==='+'||e.key==='='||e.key==='-'){var r=st.getBoundingClientRect();zoom(s*(e.key==='-'?1/1.5:1.5),r.left+r.width/2,r.top+r.height/2);}});
st.addEventListener('wheel',function(e){e.preventDefault();zoom(s*Math.exp(-e.deltaY*.0022),e.clientX,e.clientY);},{passive:false});
function two(){var k=Object.keys(pt),a=pt[k[0]],b=pt[k[1]];return {d:Math.hypot(a.x-b.x,a.y-b.y),x:(a.x+b.x)/2,y:(a.y+b.y)/2};}
st.addEventListener('pointerdown',function(e){try{st.setPointerCapture(e.pointerId);}catch(z){}pt[e.pointerId]={x:e.clientX,y:e.clientY};var n=Object.keys(pt).length;if(n===1){mv=false;sx=e.clientX;sy=e.clientY;}if(n===2){mv=true;d0=two().d;s0=s;}st.classList.add('drag');});
st.addEventListener('pointermove',function(e){var p=pt[e.pointerId];if(!p)return;var dx=e.clientX-p.x,dy=e.clientY-p.y,n=Object.keys(pt).length;p.x=e.clientX;p.y=e.clientY;if(Math.hypot(e.clientX-sx,e.clientY-sy)>8)mv=true;if(n===2){var t=two();zoom(s0*t.d/(d0||1),t.x,t.y);}else if(n===1&&s>1.01){var k=st.getBoundingClientRect().width/st.clientWidth||1;x+=dx/k;y+=dy/k;draw();}});
function up(e){if(!pt[e.pointerId])return;delete pt[e.pointerId];var n=Object.keys(pt).length;if(n)return;st.classList.remove('drag');if(e.type==='pointercancel')return;
if(!mv){var now=Date.now();if(e.pointerType==='mouse'||now-lt<320){zoom(s>1.01?1:2.6,e.clientX,e.clientY);lt=0;}else lt=now;}
else if(s<=1.01&&d0===0&&L.length>1&&Math.abs(e.clientX-sx)>60)go(at+(e.clientX<sx?1:-1));d0=0;}
st.addEventListener('pointerup',up);st.addEventListener('pointercancel',up);}
function open(u,from){list();if(!L.length)return;if(!dg)build();last=from||null;var i=0;L.forEach(function(o,n){if(o.u===u)i=n;});pt={};document.documentElement.style.overflow='hidden';if(!dg.open)dg.showModal();go(i);}
var dx=0,dy=0;g.addEventListener('pointerdown',function(e){dx=e.clientX;dy=e.clientY;},true);
g.addEventListener('click',function(e){var tr=e.target.closest('.rtwpvg-trigger'),sl=e.target.closest('.rtwpvg-gallery-image');if(!tr&&!sl)return;if(sl&&sl.querySelector('iframe,video'))return;if(!tr&&Math.hypot(e.clientX-dx,e.clientY-dy)>10)return;
var a=sl||g.querySelector('.rtwpvg-gallery-image.swiper-slide-active')||g.querySelector('.rtwpvg-gallery-image'),i=a&&a.querySelector('img[data-large_image]');e.preventDefault();e.stopPropagation();open(i?i.getAttribute('data-large_image'):'',tr);},true);
}
if(document.readyState==='loading')document.addEventListener('DOMContentLoaded',init);else init();window.addEventListener('load',init);})();
TJSZJS
	. '</script>';
}, 50 );
