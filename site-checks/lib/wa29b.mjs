// 9 Dec: accessibility and WhatsApp tabs vs text at several widths, cookie banner open and answered (5663 items 7-8). Usage: <tmp> <css or -> 0 <urls...>
import puppeteer from 'puppeteer-core'; import path from 'path'; import fs from 'fs';
const [TMP, INJ, PATCH, ...U] = process.argv.slice(2); const sleep = ms => new Promise(r => setTimeout(r, ms));
const js = INJ !== '-' ? '<style>' + fs.readFileSync(INJ, 'utf8') + '</style>' : '';
const P = PATCH === '1' ? JSON.parse(fs.readFileSync(path.join(TMP, '..', '..', 'rail-pairs.json'), 'utf8')) : [];
const br = await puppeteer.launch({ executablePath: 'C:/Program Files/Google/Chrome/Application/chrome.exe', headless: true, userDataDir: path.join(TMP, 'allyg-' + Date.now()) });
const scan = p => p.evaluate(async () => { const hits = new Set(); let box = ''; const H = Math.min(document.documentElement.scrollHeight, 6000);
  for (let y = 0; y < H; y += 250) { box = ''; scrollTo(0, y); await new Promise(r => setTimeout(r, 200)); const root = document.getElementById('ea11y-root'); const ab = root && root.shadowRoot && root.shadowRoot.querySelector('.ea11y-widget-open-button, .ea11y-widget-button'); const wa = document.getElementById('tjsWhatsappFloat'); for (const b of [ab, wa]) { if (!b) continue; const r = b.getBoundingClientRect(); if (!r.width) continue; box += (b === wa ? ' WA ' : 'A11Y ') + Math.round(r.left) + ',' + Math.round(r.top) + ' ' + Math.round(r.width) + 'x' + Math.round(r.height); if (wa) wa.style.visibility = 'hidden';
    root.style.pointerEvents = 'none'; const ck = document.getElementById('cookiez-banner'); const ckv = ck && ck.style.visibility; if (ck) ck.style.visibility = 'hidden';
    for (let x = r.left + 3; x < r.right; x += 6) for (let yy = r.top + 3; yy < r.bottom; yy += 6) { const e = document.elementFromPoint(x, yy); if (!e) continue; for (const n of e.childNodes) { if (n.nodeType !== 3 || n.nodeValue.trim().length < 2) continue; const tr = document.createRange(); tr.selectNodeContents(n); if ([...tr.getClientRects()].some(q => x >= q.left && x <= q.right && yy >= q.top && yy <= q.bottom)) hits.add(n.nodeValue.trim().slice(0, 22)); } }
    root.style.pointerEvents = ''; if (ck) ck.style.visibility = ckv || ''; if (wa) wa.style.visibility = ''; } box += ' |'; }
  return box + ' covers: ' + ([...hits].join(' | ') || 'none'); });
for (const W of [390, 768, 1024, 1280, 1440]) for (const u of U) {
  const p = await br.newPage(); const errs = []; p.on('pageerror', e => errs.push(e.message)); await p.setViewport(W < 768 ? { width: W, height: 844, isMobile: true, hasTouch: true } : { width: W, height: W < 1100 ? 760 : 900 });
  if (P.length || js) { await p.setRequestInterception(true); p.on('request', async rq => { if (rq.resourceType() !== 'document') return rq.continue(); let h = await (await fetch(rq.url())).text(); for (const [a, b] of P) h = h.replace(a, () => b); h = h.replace('</body>', js + '</body>'); rq.respond({ status: 200, contentType: 'text/html; charset=UTF-8', body: h }); }); }
  await p.goto(u + (u.includes('?') ? '&' : '?') + 'nocache=' + Date.now(), { waitUntil: 'load', timeout: 120000 }); await sleep(5000);
  const open = await scan(p);
  await p.evaluate(() => { const sr = document.getElementById('cookiez-banner') && document.getElementById('cookiez-banner').shadowRoot; if (sr) sr.querySelectorAll('.cc-dialog-container--box, .cc-dialog-container').forEach(e => e.remove()); }); await sleep(1200);
  const answered = await scan(p);
  console.log(W, u.replace('https://thejewelsstore.com', '') || '/', '\n   banner open:', open, '\n   answered:   ', answered, errs.length ? errs : ''); await p.close(); }
await br.close();
