// Screenshots of the phone cookie banner and the open menu drawer (guest). node shots126.mjs <outdir>
import puppeteer from 'puppeteer-core';
const O=process.argv[2];const br=await puppeteer.launch({executablePath:'C:/Program Files/Google/Chrome/Application/chrome.exe',headless:'new'});
const UA='Mozilla/5.0 (Linux; Android 14; Pixel 8) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0 Mobile Safari/537.36';
for (const [nm,vp] of [['m',{width:390,height:844,isMobile:true,hasTouch:true,deviceScaleFactor:1}],['d',{width:1440,height:900}]]){
 const ctx=await br.createBrowserContext();const p=await ctx.newPage();await p.setViewport(vp);if(nm==='m')await p.setUserAgent(UA);
 await p.goto('https://thejewelsstore.com/product/18k-yellow-gold-pear-and-oval-diamond-drop-earrings/',{waitUntil:'networkidle2'});await new Promise(r=>setTimeout(r,3000));
 await p.screenshot({path:O+'/now-'+nm+'-banner.jpg',quality:70});
 console.log(nm,'banner h',await p.evaluate(()=>{const h=document.querySelector('#cookiez-banner');const r=h&&h.shadowRoot&&h.shadowRoot.querySelector('.cc-dialog-paper');return r?Math.round(r.getBoundingClientRect().height)+' top '+Math.round(r.getBoundingClientRect().top):'none'}));
 const t=await p.evaluate(()=>{const c=[...document.querySelectorAll('header button,header a,header [class*=menu]')].filter(e=>{const r=e.getBoundingClientRect();return r.width>10&&r.height>10&&/offcanvas|menu-bar|hamburger|toggle|bars/i.test(e.className+' '+(e.getAttribute('aria-label')||''))});return c.map(e=>e.nodeName+'.'+e.className+' '+(e.getAttribute('aria-label')||''))});
 console.log(nm,'toggles',JSON.stringify(t).slice(0,400));
 await ctx.close();}
await br.close();
