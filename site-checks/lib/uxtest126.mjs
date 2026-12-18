// Test the UX-fixes snippet before it goes live: its output is added to the live pages inside this headless browser only.
// node uxtest126.mjs <snippet.php> <outdir> [live]   (with "live" nothing is injected: checks the real site)
import puppeteer from 'puppeteer-core'; import fs from 'fs';
const [, , PHP, OUT, LIVE] = process.argv; const B = 'https://thejewelsstore.com';
const src = fs.readFileSync(PHP, 'utf8'); const blk = n => src.split("<<<'" + n + "'\n")[1].split('\n' + n + '\n')[0];
const head = '<style id="tjs-ux-fixes-1218">' + blk('TJSUXCSS') + '</style><script id="tjs-ux-cc-1218">' + blk('TJSUXCC') + '</script>';
const foot = '<script id="tjs-ux-a11y-1218">' + blk('TJSUXJS') + '</script>';
const UA = 'Mozilla/5.0 (Linux; Android 14; Pixel 8) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0 Mobile Safari/537.36';
const M = { width: 390, height: 844, isMobile: true, hasTouch: true, deviceScaleFactor: 1 }, D = { width: 1440, height: 900 };
const br = await puppeteer.launch({ executablePath: 'C:/Program Files/Google/Chrome/Application/chrome.exe', headless: 'new' });
const res = {};
async function run(tag, path, vp, fn, shots = []) {
  const ctx = await br.createBrowserContext(); const p = await ctx.newPage(); await p.setViewport(vp); if (vp === M) await p.setUserAgent(UA);
  const errs = []; p.on('pageerror', e => errs.push(e.message));
  if (!LIVE) { await p.setRequestInterception(true); p.on('request', async r => {
    if (r.isNavigationRequest() && r.frame() === p.mainFrame()) { try { const x = await fetch(r.url(), { headers: { 'user-agent': vp === M ? UA : 'Mozilla/5.0' } }); let h = await x.text();
      let pre = ''; if (path === '/') { const m = h.match(/background-image:url\(([^)]*still-phone[^)]*)\)/); if (m) pre = '<link rel="preload" as="image" href="' + m[1] + '" fetchpriority="high" media="(max-width: 767px)">'; }
      h = h.replace('</title>', '</title>' + pre).replace('</head>', head + '</head>').replace('</body>', foot + '</body>'); return r.respond({ status: 200, contentType: 'text/html; charset=UTF-8', body: h }); } catch (e) { return r.continue(); } }
    r.continue(); }); }
  await p.evaluateOnNewDocument(() => { window.__ls = []; new PerformanceObserver(l => { for (const e of l.getEntries()) if (!e.hadRecentInput) window.__ls.push(+e.value.toFixed(3)); }).observe({ type: 'layout-shift', buffered: true }); });
  await p.goto(B + path, { waitUntil: 'networkidle2', timeout: 120000 }); await new Promise(r => setTimeout(r, 3500));
  for (const s of shots) { if (s.scroll != null) await p.evaluate(y => window.scrollTo(0, y), s.scroll); if (s.js) await p.evaluate(s.js); await new Promise(r => setTimeout(r, 600)); await p.screenshot({ path: OUT + '/' + (LIVE ? 'live-' : 'try-') + tag + '-' + s.n + '.jpg', quality: 70, ...(s.clip ? { clip: s.clip } : {}) }); }
  const r = await p.evaluate(fn); r.cls = await p.evaluate(() => window.__ls.reduce((a, b) => a + b, 0).toFixed(3)); r.errs = errs.slice(0, 3);
  res[tag] = r; console.log(tag, JSON.stringify(r).slice(0, 900)); await ctx.close();
}
const banner = () => { const h = document.querySelector('#cookiez-banner'); const r = h && h.shadowRoot && h.shadowRoot.querySelector('.cc-dialog-paper'); return r ? Math.round(r.getBoundingClientRect().height) : null; };
const hits = `(()=>{const o={};const chk=(k,q)=>{const e=document.querySelector(q);if(!e){o[k]='none';return}const r=e.getBoundingClientRect();const b=getComputedStyle(e,'::before');o[k]=Math.round(r.width)+'x'+Math.round(r.height)+(b.content!=='none'&&b.position==='absolute'?' hit:'+b.inset:'')};
 chk('footer','.tjs-footer-links li a');chk('wishHead','.header-wishlist-icon>a');chk('tag','.rtsb-product-content .rtsb-category-list a');chk('chip','.tjs-metal-bar nav a');chk('copy','.tjs-go__copy');chk('wishBtn','.rtsb-actions-button-widgets .rtsb-wishlist-btn');chk('policy','.tjs-sale-policy a');
 o.cardIcons=[...document.querySelectorAll('.rtsb-product-img .rtsb-action-button-item')].slice(0,3).map(e=>e.className.split(' ').pop()+':'+(getComputedStyle(e).display));
 o.h1=[...document.querySelectorAll('h1')].map(h=>(h.getAttribute('aria-level')||'1')+' '+h.innerText.trim().slice(0,20));o.contact=document.querySelector('.contact-info-title')?.getAttribute('role');o.budget=document.getElementById('tjsGoBudget')?.getAttribute('aria-label');
 o.grey=document.querySelector('.tjs-bespoke>p')?getComputedStyle(document.querySelector('.tjs-bespoke>p')).color:null;return o})()`;
const f = new Function('const bn=('+banner.toString()+')(); const o='+hits+'; o.banner=bn; return o;');
await run('m-home', '/', M, f, [{ n: 'top' }]);
await run('m-shop', '/shop/', M, f, [{ n: 'cards', scroll: 420 }]);
await run('m-prod', '/product/18k-yellow-gold-pear-and-oval-diamond-drop-earrings/', M, f, [{ n: 'top' }, { n: 'design', js: () => document.querySelector('.tjs-go__sum')?.scrollIntoView({ block: 'center' }) }]);
await run('m-bespoke', '/bespoke/', M, f, [{ n: 'top' }]);
await run('m-cart', '/shopping-cart/', M, f, []);
await run('m-foot', '/contact-us/', M, f, [{ n: 'footer', js: () => window.scrollTo(0, document.body.scrollHeight) }]);
await run('d-shop', '/shop/', D, f, [{ n: 'top', scroll: 300 }]);
await run('d-prod', '/product/18k-yellow-gold-pear-and-oval-diamond-drop-earrings/', D, f, [{ n: 'top' }]);
await run('d-bespoke', '/bespoke/', D, f, []);
await br.close(); fs.writeFileSync(OUT + '/' + (LIVE ? 'live' : 'try') + '.json', JSON.stringify(res, null, 1));
