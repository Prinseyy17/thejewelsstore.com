// 9 Dec: screenshots of the product-page picker (snippet 5635) with the cookie banner hidden: desktop picker, phone rows.
// Usage: MSYS_NO_PATHCONV=1 node goshot23.mjs <tmp> <outdir> <product id>
import puppeteer from 'puppeteer-core'; import path from 'path';
const [TMP, OUT, PID] = process.argv.slice(2); const sleep = ms => new Promise(r => setTimeout(r, ms));
const br = await puppeteer.launch({ executablePath: 'C:/Program Files/Google/Chrome/Application/chrome.exe', headless: true, userDataDir: path.join(TMP, 'gs23-' + Date.now()) });
for (const [name, vp] of [['desktop', { width: 1440, height: 1000 }], ['phone', { width: 390, height: 844, deviceScaleFactor: 2, isMobile: true, hasTouch: true }]]) {
  const p = await br.newPage(); await p.setViewport(vp);
  await p.goto('https://thejewelsstore.com/?p=' + PID + '&nocache=' + Date.now(), { waitUntil: 'load', timeout: 120000 });
  await sleep(5000); await p.evaluate(() => { const walk = root => { for (const e of root.querySelectorAll('*')) { if (e.shadowRoot) walk(e.shadowRoot); const t = e.innerText || ''; if (/This website uses cookies/.test(t) && t.length < 1500 && /^(fixed|absolute)$/.test(getComputedStyle(e).position)) e.remove(); } }; walk(document); });
  const info = await p.evaluate(() => { const r = document.querySelector('.tjs-go__shape svg path'); const cs = getComputedStyle(r); return { fill: cs.fill, stroke: cs.stroke }; });
  console.log(name, JSON.stringify(info));
  await p.evaluate(() => { const t = document.querySelector('h1.product_title'); scrollTo(0, t.getBoundingClientRect().top + scrollY - 100); }); await sleep(400);
  await p.screenshot({ path: path.join(OUT, `goshot23-${PID}-${name}-1.png`) });
  await p.evaluate(() => { const b = document.getElementById('tjsGo'); scrollTo(0, b.getBoundingClientRect().top + scrollY + (innerWidth < 768 ? 0 : 300)); }); await sleep(400);
  if (name === 'phone') await p.evaluate(() => document.querySelector('.tjs-go__row[data-row="shape"] .tjs-go__head').click());
  await sleep(300); await p.screenshot({ path: path.join(OUT, `goshot23-${PID}-${name}-2.png`) });
  if (name === 'phone') { await p.evaluate(() => { const b = document.querySelector('.tjs-go__sum'); scrollTo(0, b.getBoundingClientRect().top + scrollY - 300); }); await sleep(500); await p.screenshot({ path: path.join(OUT, `goshot23-${PID}-phone-3.png`) }); }
  await p.close();
}
await br.close();
