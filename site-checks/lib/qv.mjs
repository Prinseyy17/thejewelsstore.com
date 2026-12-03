// Quick view check as a guest on the Silver category, desktop and phone.
// Usage: node qv.mjs <tmpDir> <outDir>   -> writes qv.json, qv-d.png, qv-p.png
import puppeteer from 'puppeteer-core'; import path from 'path'; import fs from 'fs';
const [TMP, OUT] = process.argv.slice(2); fs.mkdirSync(OUT, { recursive: true });
const sleep = ms => new Promise(r => setTimeout(r, ms));
const br = await puppeteer.launch({ executablePath: 'C:/Program Files/Google/Chrome/Application/chrome.exe', headless: true, userDataDir: path.join(TMP, 'qv-' + Date.now()), protocolTimeout: 120000 });
const res = {};
for (const [k, vp] of [['d', { width: 1440, height: 900 }], ['p', { width: 390, height: 844, isMobile: true, hasTouch: true }]]) {
  const c = await br.createBrowserContext(); const p = await c.newPage(); const errs = [];
  p.on('pageerror', e => errs.push(e.message.slice(0, 100))); await p.setUserAgent('Mozilla/5.0'); await p.setViewport(vp);
  for (let a = 0; a < 4; a++) { try { await p.goto('https://thejewelsstore.com/product-category/silver/', { waitUntil: 'load', timeout: 90000 }); if (/sgcaptcha/.test(p.url())) throw new Error('captcha'); break; } catch (e) { await sleep(8000); } }
  await sleep(3000); await p.evaluate(() => document.getElementById('cookiez-banner')?.remove());
  const clicked = await p.evaluate(() => { const w = document.querySelector('.rtsb-quick-view'); if (!w) return 'no-btn'; const card = w.closest('.rtsb-product, li.product'); if (card) card.scrollIntoView({ block: 'center' }); const b = w.querySelector('a,button,[role=button],[data-id]') || w; ['mouseover', 'mouseenter'].forEach(t => card && card.dispatchEvent(new MouseEvent(t, { bubbles: true }))); b.click(); return 'ok'; });
  await sleep(4500);
  const r = await p.evaluate(() => { const m = [...document.querySelectorAll('body *')].filter(e => { const cs = getComputedStyle(e); return (cs.position === 'fixed' || /modal|quick|popup|mfp/i.test(typeof e.className === 'string' ? e.className : '')) && e.offsetHeight > 250 && e.offsetWidth > 250 && e.querySelector('img') && !/cookiez|ea11y|velvet-offcanvas/i.test(e.id + (typeof e.className === 'string' ? e.className : '')); }).sort((a, b) => a.querySelectorAll('*').length - b.querySelectorAll('*').length).pop(); if (!m) return { modal: false }; const t = m.innerText; return { modal: true, hasPrice: /AED|\$|Price on request/.test(t), hasAddToCart: /add to cart|request|quote/i.test(t), zoomIcon: !!m.querySelector('[class*=zoom], [class*=trigger]') }; });
  await p.screenshot({ path: path.join(OUT, 'qv-' + k + '.png') });
  res[k === 'd' ? 'desktop' : 'phone'] = { clicked, ...r, errs }; await c.close();
}
await br.close(); fs.writeFileSync(path.join(OUT, 'qv.json'), JSON.stringify(res, null, 1)); console.log(JSON.stringify(res));
