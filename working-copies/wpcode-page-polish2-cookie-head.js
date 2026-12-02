(function(){
var CSS='@media (max-width:600px){'+
'.cc-dialog-container--box .cc-dialog-paper{width:100%!important;max-width:none!important;margin:0!important;border-radius:18px 18px 0 0!important}'+
'.cc-dialog-container--box{padding:0!important;align-items:flex-end!important}'+
'.cc-dialog-container--box .cc-typography--title{font-size:15px!important}'+
'.cc-dialog-container--box #cookiez-description{font-size:13px!important;line-height:1.45!important}'+
'.cc-dialog-container--box #cookiez-description:not(.tjs-cc-full){display:-webkit-box!important;-webkit-line-clamp:2!important;-webkit-box-orient:vertical!important;overflow:hidden!important}'+
'.tjs-cc-more{display:inline-block;margin:2px 0 0;padding:4px 0;background:none;border:0;font:700 12.5px/1.2 "DM Sans",sans-serif;color:#9A6B1F;text-decoration:underline;cursor:pointer}'+
'.cc-dialog-container--box .cc-copyright{padding-top:2px!important;padding-bottom:4px!important}'+
'.cc-dialog-container--box .cc-copyright .cc-link{min-height:0!important;font-size:11px!important}'+
'}@media (min-width:601px){.tjs-cc-more{display:none}}';
window.__tjsCcSlim=function(r){try{
if(!r.getElementById('tjs-cc-slim')){var s=document.createElement('style');s.id='tjs-cc-slim';s.textContent=CSS;r.appendChild(s);}
var d=r.getElementById('cookiez-description');if(!d||r.querySelector('.tjs-cc-more'))return !!d;
var b=document.createElement('button');b.type='button';b.className='tjs-cc-more';b.textContent='Read more';b.setAttribute('aria-expanded','false');
b.addEventListener('click',function(){var on=d.classList.toggle('tjs-cc-full');b.textContent=on?'Show less':'Read more';b.setAttribute('aria-expanded',on?'true':'false');});
d.parentNode.insertBefore(b,d.nextSibling);return true;}catch(e){return true;}};
var orig=Element.prototype.attachShadow;if(!orig||orig.__tjsCcSlim)return;
var w=function(init){var root=orig.call(this,init);try{if(this.id==='cookiez-banner'){var n=0;var t=setInterval(function(){if(window.__tjsCcSlim(root)||++n>60)clearInterval(t);},100);}}catch(e){}return root;};
w.__tjsCcSlim=true;Element.prototype.attachShadow=w;
})();
