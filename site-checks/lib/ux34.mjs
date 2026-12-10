// 9 Dec: motion/UX layer (snippet "TJS Motion & UX principles"): optional local injection before publishing; checks JS errors, masks, hit areas, option panels, speculation rules, busy/pulse. Usage: <tmp> <ux.html or -> <outdir> [width]
import puppeteer from 'puppeteer-core'; import path from 'path'; import fs from 'fs';
const [TMP, INJ, OUT, WS] = process.argv.slice(2); const W = +(WS || 1280); const sleep = ms => new Promise(r => setTimeout(r, ms));
const add = INJ && INJ !== '-' ? fs.readFileSync(INJ, 'utf8') : '';
const br = await puppeteer.launch({ executablePath: 'C:/Program Files/Google/Chrome/Application/chrome.exe', headless: true, userDataDir: path.join(TMP, 'ux34-' + Date.now()) });
const vp = W < 768 ? { width: W, height: 844, isMobile: true, hasTouch: true } : { width: W, height: 900 };
for (const [name, u] of [['home', 'https://thejewelsstore.com/'], ['shop', 'https://thejewelsstore.com/shop/'], ['product', 'https://thejewelsstore.com/?p=4844'], ['purity', 'https://thejewelsstore.com/higher-purity-gold/']]) {
  const p = await br.newPage(); await p.setViewport(vp); const errs = []; p.on('pageerror', e => errs.push(e.message));
  if (add) { await p.setRequestInterception(true); p.on('request', async r => { if (r.resourceType() === 'document' && r.isNavigationRequest()) { const res = await fetch(r.url()); let h = await res.text(); h = h.replace('</body>', add + '</body>'); r.respond({ status: res.status, contentType: 'text/html; charset=utf-8', body: h }); } else r.continue(); }); }
  await p.goto(u + (u.includes('?') ? '&' : '?') + 'nc=' + Date.now(), { waitUntil: 'load', timeout: 120000 }); await sleep(2500);
  await p.evaluate(() => { const c = document.getElementById('cookiez-banner'); if (c) c.remove(); });
  const before = await p.evaluate(() => ({ ux: !!document.getElementById('tjs-ux-js'), spec: !!document.querySelector('script[type=speculationrules]'), masks: document.querySelectorAll('.tjs-mask,.tjs-mask-img').length, visibleHidden: [...document.querySelectorAll('.tjs-mask,.tjs-mask-img')].filter(e => e.getBoundingClientRect().top < innerHeight && !e.classList.contains('is-in')).length }));
  await p.evaluate(async () => { for (let y = 0; y < document.body.scrollHeight; y += 400) { scrollTo(0, y); await new Promise(r => setTimeout(r, 120)); } }); await sleep(1200);
  const after = await p.evaluate(() => { const u = [...document.querySelectorAll('.tjs-mask,.tjs-mask-img')].filter(e => !e.classList.contains('is-in')); const shown = u.filter(e => { const r = e.getBoundingClientRect(); return r.width > 0 && r.height > 0 && (!e.checkVisibility || e.checkVisibility({ checkOpacity: true, checkVisibilityCSS: true })); }); return { unrevealed: u.length, unrevealedButShown: shown.map(e => e.tagName + '.' + String(e.className).split(' ').slice(0, 2).join('.') + ' [' + (e.textContent || e.alt || '').trim().slice(0, 30) + '] top' + Math.round(e.getBoundingClientRect().top + scrollY) + ' h' + Math.round(document.body.scrollHeight)) }; });
  let extra = '';
  if (name === 'product') { await p.evaluate(() => scrollTo(0, 0)); extra = await p.evaluate(async () => { const hs = [...document.querySelectorAll('.tjs-go__head')]; if (!hs.length) return 'no heads'; hs[1].click(); await new Promise(r => setTimeout(r, 200)); hs[2].click(); await new Promise(r => setTimeout(r, 200)); return 'heads ' + hs.map(h => h.getAttribute('aria-expanded') === 'true' ? 'o' : '-').join(''); }); }
  console.log(name, W, JSON.stringify(before), JSON.stringify(after), extra, 'errors', errs.length ? errs : 'none');
  await p.evaluate(() => scrollTo(0, 0)); await sleep(400); if (OUT) await p.screenshot({ path: path.join(OUT, 'ux-' + name + '-' + W + '.png') }); await p.close(); }
await br.close();
