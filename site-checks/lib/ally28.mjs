// 9 Dec: where the Ally accessibility button sits (phone + desktop) and what text it covers. Usage: <tmp> <urls...>
import puppeteer from 'puppeteer-core'; import path from 'path';
const [TMP, ...U] = process.argv.slice(2); const sleep = ms => new Promise(r => setTimeout(r, ms));
const br = await puppeteer.launch({ executablePath: 'C:/Program Files/Google/Chrome/Application/chrome.exe', headless: true, userDataDir: path.join(TMP, 'ally-' + Date.now()) });
for (const phone of [true, false]) for (const u of U) {
  const p = await br.newPage(); await p.setViewport(phone ? { width: 390, height: 844, isMobile: true, hasTouch: true } : { width: 1440, height: 1000 });
  await p.goto(u + (u.includes('?') ? '&' : '?') + 'nocache=' + Date.now(), { waitUntil: 'load', timeout: 120000 }); await sleep(5000);
  const out = [];
  for (const y of [0, 500, 1000, 1600]) { await p.evaluate(y => scrollTo(0, y), y); await sleep(500);
    out.push(await p.evaluate(() => { const root = document.getElementById('ea11y-root'); const b = root && root.shadowRoot && root.shadowRoot.querySelector('.ea11y-widget-open-button, .ea11y-widget-button'); if (!b) return 'no button'; const r = b.getBoundingClientRect(); if (!r.width) return 'hidden';
      const hit = new Set(); for (let x = r.left + 4; x < r.right; x += 8) for (let yy = r.top + 4; yy < r.bottom; yy += 8) { root.style.pointerEvents = 'none'; const wa = document.getElementById('tjsWhatsappFloat'); const els = document.elementsFromPoint(x, yy).filter(e => e !== root && !root.contains(e) && e !== wa && !(wa && wa.contains(e))); root.style.pointerEvents = ''; const t = els.find(e => [...e.childNodes].some(n => n.nodeType === 3 && n.nodeValue.trim().length > 1)); if (t) { const tr = document.createRange(); tr.selectNodeContents(t); const rr = [...tr.getClientRects()].some(q => x >= q.left && x <= q.right && yy >= q.top && yy <= q.bottom); if (rr) hit.add(t.tagName + ':' + t.textContent.trim().slice(0, 25)); } }
      return `y${Math.round(scrollY)} btn ${Math.round(r.left)},${Math.round(r.top)} ${Math.round(r.width)}x${Math.round(r.height)} covers: ${[...hit].join(' | ') || '-'}`; })); }
  console.log(phone ? 'phone' : 'desktop', u.replace('https://thejewelsstore.com', '') || '/', '\n   ' + out.join('\n   ')); await p.close(); }
await br.close();
