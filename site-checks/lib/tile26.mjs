// 9 Dec: the "Metal" trust tile and the Specifications Metal row follow the chosen karat and colour (5635). Usage: <tmp> <outdir> <ids...>
import puppeteer from 'puppeteer-core'; import path from 'path';
const [TMP, OUT, ...IDS] = process.argv.slice(2); const sleep = ms => new Promise(r => setTimeout(r, ms));
const br = await puppeteer.launch({ executablePath: 'C:/Program Files/Google/Chrome/Application/chrome.exe', headless: true, userDataDir: path.join(TMP, 'tile-' + Date.now()) });
const tile = p => p.evaluate(() => { const c = [...document.querySelectorAll('.tjs-ai-grid > div')].find(x => (x.querySelector('span') || {}).textContent === 'Metal' || /silver/i.test((x.querySelector('span') || {}).textContent || '')); const r = [...document.querySelectorAll('.tjs-specs__row')].find(x => x.querySelector('dt').textContent.trim() === 'Metal'); return (c ? c.querySelector('b').textContent : 'no tile') + ' / spec: ' + (r ? r.querySelector('dd').textContent : 'no row'); });
const pick = (p, nm, v) => p.evaluate((nm, v) => { const i = [...document.querySelectorAll('input[name="' + nm + '"]')].find(x => x.value === v); if (!i) return null; i.checked = true; i.dispatchEvent(new Event('change', { bubbles: true })); return v; }, nm, v);
for (const phone of [false, true]) for (const id of IDS) {
  const p = await br.newPage(); const errs = []; p.on('pageerror', e => errs.push(e.message));
  await p.setViewport(phone ? { width: 390, height: 844, isMobile: true, hasTouch: true } : { width: 1440, height: 1000 });
  await p.goto('https://thejewelsstore.com/?p=' + id + '&nocache=' + Date.now(), { waitUntil: 'load', timeout: 120000 }); await sleep(4500);
  const L = [(phone ? 'phone ' : 'desktop ') + id, 'load: ' + await tile(p)];
  if (await pick(p, 'tjs_go_karat', '14')) { await pick(p, 'tjs_go_metal', 'white'); await sleep(200); L.push('14K white: ' + await tile(p));
    await pick(p, 'tjs_go_karat', '21'); await pick(p, 'tjs_go_metal', 'rose'); await sleep(200); L.push('21K rose: ' + await tile(p));
    const r = await p.$('[data-tjs-go-reset]'); if (r) { await p.evaluate(() => document.querySelector('[data-tjs-go-reset]').click()); await sleep(200); L.push('restore: ' + await tile(p)); }
    if (!phone && id === IDS[0]) { await pick(p, 'tjs_go_karat', '22'); await sleep(200); await p.evaluate(() => { const e = document.querySelector('.tjs-ai-grid'); scrollTo(0, document.querySelector('.tjs-specs').getBoundingClientRect().top + scrollY - 300); }); await sleep(400); await p.screenshot({ path: path.join(OUT, 'tile-' + id + '-22k.png') }); }
    await p.goto('https://thejewelsstore.com/?p=' + id + '&tjs_go_karat=22&tjs_go_metal=rose&nocache=' + Date.now(), { waitUntil: 'load', timeout: 120000 }); await sleep(4500); L.push('link 22K rose: ' + await tile(p)); }
  console.log(L.join(' | '), '| errors', errs.length ? errs : 'none'); await p.close();
}
await br.close();
