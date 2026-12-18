// Guest look at specific elements for the UI/UX fixes. node uxdiag126b.mjs
import puppeteer from 'puppeteer-core';
const B = 'https://thejewelsstore.com';
const br = await puppeteer.launch({ executablePath: 'C:/Program Files/Google/Chrome/Application/chrome.exe', headless: 'new' });
const M = { width: 390, height: 844, isMobile: true, hasTouch: true, deviceScaleFactor: 2 }, D = { width: 1440, height: 900 };
const go = async (path, vp, fn, wait = 3000) => { const ctx = await br.createBrowserContext(); const p = await ctx.newPage(); await p.setViewport(vp);
  if (vp === M) await p.setUserAgent('Mozilla/5.0 (Linux; Android 14; Pixel 8) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0 Mobile Safari/537.36');
  await p.goto(B + path, { waitUntil: 'networkidle2', timeout: 90000 }); await new Promise(r => setTimeout(r, wait)); const r = await p.evaluate(fn).catch(e => 'ERR ' + e.message); await ctx.close(); return r; };
const sel = `const sel=e=>{let s=[];for(let n=e,i=0;n&&i<5&&n!==document.body;n=n.parentElement,i++)s.unshift(n.nodeName.toLowerCase()+(n.id?'#'+n.id:'')+(typeof n.className==='string'&&n.className.trim()?'.'+n.className.trim().split(/\\s+/).slice(0,3).join('.'):''));return s.join('>')};`;
const lum = `const L=c=>{const m=c.match(/[\\d.]+/g);if(!m)return 1;const f=v=>{v/=255;return v<=.03928?v/12.92:Math.pow((v+.055)/1.055,2.4)};return .2126*f(+m[0])+.7152*f(+m[1])+.0722*f(+m[2])};const bg=e=>{for(let n=e;n;n=n.parentElement){const b=getComputedStyle(n).backgroundColor;const m=b.match(/[\\d.]+/g);if(m&&(m.length<4||+m[3]>.5))return b;}return 'rgb(255,255,255)'};`;
// Bespoke: what is faint, and what grows after load
console.log('BESPOKE-M', JSON.stringify(await go('/bespoke/', M, new Function(sel + lum + `
 const out={faint:{}};for(const e of document.querySelectorAll('body *')){const r=e.getBoundingClientRect();if(!r.width||getComputedStyle(e).visibility==='hidden')continue;if(![...e.childNodes].some(n=>n.nodeType===3&&n.textContent.trim().length>1))continue;const s=getComputedStyle(e);const a=L(s.color),b=L(bg(e));const cr=(Math.max(a,b)+.05)/(Math.min(a,b)+.05);const big=parseFloat(s.fontSize)>=24||(parseFloat(s.fontSize)>=18.66&&+s.fontWeight>=700);if(cr<(big?3:4.5)){const k=sel(e)+' '+s.color+' on '+bg(e)+' '+cr.toFixed(2)+' "'+e.textContent.trim().slice(0,30)+'"';out.faint[k]=1}}
 out.faint=Object.keys(out.faint).slice(0,30);
 const f=document.querySelector('.forminator-custom-form,.forminator-ui,form[id^=forminator]');out.form=f?sel(f)+' h='+Math.round(f.getBoundingClientRect().height)+' top='+Math.round(f.getBoundingClientRect().top+scrollY):null;
 out.forminatorAjax=!!document.querySelector('[data-forminator-render]')||[...document.scripts].some(s=>/forminator.*load_ajax|forminator_load_form/.test(s.textContent));
 out.doc=document.documentElement.scrollHeight;return out;`))));
// Bespoke as it is at first paint: HTML before scripts
const html = await (await fetch(B + '/bespoke/?nc=' + Date.now(), { headers: { 'user-agent': 'Mozilla/5.0' } })).text();
const fi = html.indexOf('forminator'); console.log('BESPOKE-HTML forminator at', fi, html.slice(Math.max(0, html.indexOf('<form', fi) - 300), html.indexOf('<form', fi) + 300).replace(/\s+/g, ' '));
// Shop card: the icons over the photo, title links, category links
console.log('SHOP-D', JSON.stringify(await go('/shop/', D, new Function(sel + `
 const c=document.querySelector('.rtsb-product-card,.rtsb-grid-item,li.product,.product');const o={card:c?sel(c):null};
 if(c){o.btns=[...c.querySelectorAll('a,button')].map(a=>{const r=a.getBoundingClientRect(),s=getComputedStyle(a);return sel(a)+' '+Math.round(r.width)+'x'+Math.round(r.height)+' op='+s.opacity+' "'+(a.getAttribute('aria-label')||a.innerText||a.title||'').trim().slice(0,30)+'"'});
 const t=c.querySelector('a.woocommerce-LoopProduct-link');o.title=t?t.outerHTML.slice(0,400):null;const k=c.querySelector('.rtsb-category-list a');o.cat=k?k.outerHTML.slice(0,300)+' it='+JSON.stringify(k.innerText):null;}
 return o;`))));
console.log('SHOP-M', JSON.stringify(await go('/shop/', M, new Function(sel + `
 const c=document.querySelector('.rtsb-product-card,.rtsb-grid-item,li.product,.product');if(!c)return null;
 return [...c.querySelectorAll('a,button')].map(a=>{const r=a.getBoundingClientRect(),s=getComputedStyle(a);return sel(a)+' '+Math.round(r.width)+'x'+Math.round(r.height)+'@'+Math.round(r.left)+','+Math.round(r.top)+' vis='+s.visibility+' op='+s.opacity});`))));
// Product page: buttons and cart headings, offcanvas H3
console.log('PROD-M', JSON.stringify(await go('/product/18k-yellow-gold-pear-and-oval-diamond-drop-earrings/', M, new Function(sel + `
 return {btns:[...document.querySelectorAll('form.cart button,form.cart a,.tjs-order-now,#tjsBuyNowInline,[class*=order-now]')].map(a=>sel(a)+' '+Math.round(a.getBoundingClientRect().width)+'x'+Math.round(a.getBoundingClientRect().height)+' bg='+getComputedStyle(a).backgroundColor+' "'+a.innerText.trim().slice(0,20)+'"'),
 h3:[...document.querySelectorAll('h3')].slice(0,3).map(h=>sel(h)+' "'+h.innerText.trim().slice(0,20)+'"'),
 bud:(document.querySelector('.tjs-go__bin')||{}).outerHTML?.slice(0,500)}`))));
console.log('CART-D', JSON.stringify(await go('/shopping-cart/', D, new Function(sel + `
 return [...document.querySelectorAll('h1')].map(h=>{const r=h.getBoundingClientRect();return sel(h)+' vis='+(r.width>0)+' '+Math.round(r.top)+' "'+h.innerText.trim()+'"'})`))));
await br.close();
