// 9 Dec: which header elements stay pinned while scrolling (desktop + phone), and other sticky things below them. Usage: <tmp> <urls...>
import puppeteer from 'puppeteer-core'; import path from 'path';
const [TMP, ...U] = process.argv.slice(2); const sleep = ms => new Promise(r => setTimeout(r, ms));
const br = await puppeteer.launch({ executablePath: 'C:/Program Files/Google/Chrome/Application/chrome.exe', headless: true, userDataDir: path.join(TMP, 'hdr-' + Date.now()) });
for (const phone of [false, true]) for (const u of U) {
  const p = await br.newPage(); await p.setViewport(phone ? { width: 390, height: 844, isMobile: true, hasTouch: true } : { width: 1440, height: 1000 });
  await p.goto(u + (u.includes('?') ? '&' : '?') + 'nocache=' + Date.now(), { waitUntil: 'load', timeout: 120000 }); await sleep(3000);
  const top = await p.evaluate(() => { const h = document.querySelector('header#masthead, header'); return h ? { tag: h.tagName + '#' + h.id + '.' + h.className.slice(0, 120), pos: getComputedStyle(h).position, h: h.offsetHeight } : null; });
  await p.evaluate(() => scrollTo(0, 900)); await sleep(1200);
  const pinned = await p.evaluate(() => [...document.querySelectorAll('body *')].filter(e => { const s = getComputedStyle(e); if (!/fixed|sticky/.test(s.position)) return false; const r = e.getBoundingClientRect(); return r.height > 20 && r.width > 200 && r.top < 200 && r.bottom > 0 && s.display !== 'none' && s.visibility !== 'hidden'; }).map(e => { const r = e.getBoundingClientRect(); return [e.tagName + (e.id ? '#' + e.id : '') + '.' + String(e.className).slice(0, 90), getComputedStyle(e).position, Math.round(r.top), Math.round(r.height), getComputedStyle(e).zIndex, getComputedStyle(e).transform.slice(0, 30)]; }));
  console.log(phone ? 'phone' : 'desktop', u.replace('https://thejewelsstore.com', ''), JSON.stringify(top), '\n  ', JSON.stringify(pinned));
  await p.close();
}
await br.close();
