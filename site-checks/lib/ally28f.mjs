// 9 Dec: TEST (desktop, cookie banner open): on pages with the shop filters the button goes above the banner at the right instead of left of it. Usage: <tmp> <outdir> <ally.js> <urls...>
import puppeteer from 'puppeteer-core'; import path from 'path'; import fs from 'fs';
const [TMP, OUT, INJ, ...U] = process.argv.slice(2); const sleep = ms => new Promise(r => setTimeout(r, ms));
const js = '<script>(function(){' + fs.readFileSync(INJ, 'utf8') + '})();</script>';
const br = await puppeteer.launch({ executablePath: 'C:/Program Files/Google/Chrome/Application/chrome.exe', headless: true, userDataDir: path.join(TMP, 'allyb-' + Date.now()) });
for (const phone of [false]) for (const u of U) {
  const p = await br.newPage(); const errs = []; p.on('pageerror', e => errs.push(e.message)); await p.setViewport(phone ? { width: 390, height: 844, isMobile: true, hasTouch: true } : { width: 1440, height: 1000 });
  await p.setRequestInterception(true); p.on('request', async rq => { if (rq.resourceType() !== 'document') return rq.continue(); const res = await fetch(rq.url()); let h = await res.text(); const n = h.split('if (beside) base = 24;').length - 1 + h.split('? 20 : Math.max(20, Math.round(banner.left) - width - 16))').length - 1; h = h.replace('if (beside) base = 24;', "var filt = !!document.querySelector('.rtsb-archive-filters-wrapper'); if (beside) base = filt ? reserved + 12 : 24;").replace("? 20 : Math.max(20, Math.round(banner.left) - width - 16))", '? 20 : vw - 12 - width)').replace('</body>', js + '</body>'); p.__patched = n; rq.respond({ status: 200, contentType: 'text/html; charset=UTF-8', body: h }); });
  await p.goto(u + (u.includes('?') ? '&' : '?') + 'nocache=' + Date.now(), { waitUntil: 'load', timeout: 120000 }); await sleep(6000);
  await p.evaluate(() => { const h = document.getElementById('cookiez-banner'); if (h) h.style.display = 'none'; });
  const hits = new Set(); let btn = '', H = await p.evaluate(() => document.documentElement.scrollHeight);
  for (let y = 0; y < Math.min(H, 6000); y += 250) { await p.evaluate(y => scrollTo(0, y), y); await sleep(250);
    const r = await p.evaluate(() => { const root = document.getElementById('ea11y-root'); const b = root && root.shadowRoot && root.shadowRoot.querySelector('.ea11y-widget-open-button, .ea11y-widget-button'); if (!b) return null; const r = b.getBoundingClientRect(); if (!r.width) return null; const hit = [];
      root.style.pointerEvents = 'none'; const wa = document.getElementById('tjsWhatsappFloat'); if (wa) wa.style.pointerEvents = 'none';
      for (let x = r.left + 3; x < r.right; x += 6) for (let yy = r.top + 3; yy < r.bottom; yy += 6) { const e = document.elementFromPoint(x, yy); if (!e) continue; for (const n of e.childNodes) { if (n.nodeType !== 3 || n.nodeValue.trim().length < 2) continue; const tr = document.createRange(); tr.selectNodeContents(n); if ([...tr.getClientRects()].some(q => x >= q.left && x <= q.right && yy >= q.top && yy <= q.bottom)) hit.push(e.tagName + ':' + n.nodeValue.trim().slice(0, 25)); } }
      root.style.pointerEvents = ''; if (wa) wa.style.pointerEvents = ''; return { box: Math.round(r.left) + ',' + Math.round(r.top) + ' ' + Math.round(r.width) + 'x' + Math.round(r.height), hit }; });
    if (r) { btn = r.box; r.hit.forEach(h => hits.add(h)); } }
  const tag = `${phone ? 'p' : 'd'}-${'desk'}-${U.indexOf(u)}`; await p.evaluate(() => scrollTo(0, 0)); await sleep(500); await p.screenshot({ path: path.join(OUT, 'ally-' + tag + '.png') });
  console.log(phone ? 'phone' : 'desktop', u.replace('https://thejewelsstore.com', '') || '/', '| button', btn, '| text under it while scrolling:', [...hits].join(' | ') || 'none', '| rail patched', p.__patched, '| errors', errs.length ? errs : 'none'); await p.close(); }
await br.close();
