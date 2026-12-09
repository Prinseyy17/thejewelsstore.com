// 9 Dec: which picker pieces are plain gold (24K offered) — reads the picker data on each product. Usage: <tmp> <ids...>
import puppeteer from 'puppeteer-core'; import path from 'path';
const [TMP, ...IDS] = process.argv.slice(2); const sleep = ms => new Promise(r => setTimeout(r, ms));
const br = await puppeteer.launch({ executablePath: 'C:/Program Files/Google/Chrome/Application/chrome.exe', headless: true, userDataDir: path.join(TMP, 'fiveb-' + Date.now()) });
const p = await br.newPage(); const errs = []; p.on('pageerror', e => errs.push(e.message));
let ids = IDS;
if (!ids.length) { await p.goto('https://thejewelsstore.com/shop/?nocache=' + Date.now(), { waitUntil: 'load', timeout: 120000 });
  ids = await p.evaluate(() => [...new Set([...document.querySelectorAll('[data-product_id], .post-type-product, li.product')].map(e => e.getAttribute('data-product_id') || (e.className.match(/post-(\d+)/) || [])[1]).filter(Boolean))]); }
for (const id of ids.slice(0, 40)) {
  await p.goto('https://thejewelsstore.com/?p=' + id + '&nocache=' + Date.now(), { waitUntil: 'domcontentloaded', timeout: 120000 }); await sleep(1500);
  console.log(id, JSON.stringify(await p.evaluate(() => { const b = document.getElementById('tjsGo'); if (!b) return 'no picker'; const D = JSON.parse(b.getAttribute('data-tjs-go')); return { d: D.d, c: D.c, karats: [...b.querySelectorAll('input[name=tjs_go_karat]')].map(i => i.value).join(','), budget: !!b.querySelector('[data-tjs-go-budget]'), grade: !!b.querySelector('[name=tjs_go_color]'), name: document.title.slice(0, 60) }; })));
}
console.log('errors', errs.length ? errs : 'none'); await br.close();
