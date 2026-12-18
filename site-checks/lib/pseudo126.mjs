// Which small links already use ::before/::after, and the phone cookie banner's parts (guest). node pseudo126.mjs
import puppeteer from 'puppeteer-core';
const br=await puppeteer.launch({executablePath:'C:/Program Files/Google/Chrome/Application/chrome.exe',headless:'new'});
const p=await br.newPage();await p.setViewport({width:390,height:844,isMobile:true,hasTouch:true});
await p.setUserAgent('Mozilla/5.0 (Linux; Android 14; Pixel 8) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0 Mobile Safari/537.36');
await p.goto('https://thejewelsstore.com/product/18k-yellow-gold-pear-and-oval-diamond-drop-earrings/',{waitUntil:'networkidle2'});await new Promise(r=>setTimeout(r,3000));
console.log(JSON.stringify(await p.evaluate(()=>{const q=['.tjs-footer-links li a','.offcanvas-info li a','.tjs-sale-policy a','.rtsb-product-content .rtsb-category-list a','.tjs-go__copy','.rtsb-actions-button-widgets .rtsb-wishlist-btn','.header-wishlist-icon>a','.tjs-metal-bar nav a'];
return q.map(s=>{const e=document.querySelector(s);if(!e)return s+' none';const b=getComputedStyle(e,'::before'),a=getComputedStyle(e,'::after');return s+' before='+b.content.slice(0,12)+' after='+a.content.slice(0,12)+' pos='+getComputedStyle(e).position+' disp='+getComputedStyle(e).display})}),null,1));
console.log(JSON.stringify(await p.evaluate(()=>{const r=document.querySelector('#cookiez-banner').shadowRoot;return [...r.querySelectorAll('.cc-dialog-paper *')].filter(e=>e.getBoundingClientRect().height>0&&e.children.length<6).slice(0,25).map(e=>e.nodeName+'.'+(typeof e.className==='string'?e.className.slice(0,40):'')+' h='+Math.round(e.getBoundingClientRect().height)+' pad='+getComputedStyle(e).padding+' m='+getComputedStyle(e).margin)}),null,1));
await br.close();
