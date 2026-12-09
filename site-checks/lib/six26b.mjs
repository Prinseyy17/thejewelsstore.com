// 9 Dec: phone screenshots of the design box and ring size helper (5635), and a quick check of other pieces.
// Usage: MSYS_NO_PATHCONV=1 node six26b.mjs <tmp> <outdir>
import puppeteer from 'puppeteer-core'; import path from 'path';
const [TMP, OUT] = process.argv.slice(2); const sleep = ms => new Promise(r => setTimeout(r, ms));
const br = await puppeteer.launch({ executablePath: 'C:/Program Files/Google/Chrome/Application/chrome.exe', headless: true, userDataDir: path.join(TMP, 'sixb-' + Date.now()) });
const errs = [];
const open = async (p, u) => { await p.goto(u, { waitUntil: 'load', timeout: 120000 }); await sleep(4000); await p.evaluate(() => { const walk = root => { for (const e of root.querySelectorAll('*')) { if (e.shadowRoot) walk(e.shadowRoot); const t = e.innerText || ''; if (/This website uses cookies/.test(t) && t.length < 1500 && /^(fixed|absolute)$/.test(getComputedStyle(e).position)) e.remove(); } }; walk(document); }); };
const p = await br.newPage(); p.on('pageerror', e => errs.push(e.message)); await p.setViewport({ width: 390, height: 844, deviceScaleFactor: 2, isMobile: true, hasTouch: true });
await open(p, 'https://thejewelsstore.com/?p=4844&tjs_go_karat=14&tjs_go_origin=lab&nocache=' + Date.now());
await p.evaluate(() => document.querySelector('[data-tjs-go-save]').click()); await sleep(300);
await p.evaluate(() => { const b = document.querySelector('.tjs-go__sum'); scrollTo(0, b.getBoundingClientRect().top + scrollY - 90); }); await sleep(400);
await p.screenshot({ path: path.join(OUT, 'six-4844-phone-sum.png') });
await p.evaluate(() => { document.querySelector('.tjs-rs-toggle').click(); const i = document.getElementById('tjsRsMm'); i.value = '17.3'; i.dispatchEvent(new Event('input', { bubbles: true })); const b = document.getElementById('tjsRingSize'); scrollTo(0, b.getBoundingClientRect().top + scrollY - 90); }); await sleep(400);
await p.screenshot({ path: path.join(OUT, 'six-4844-phone-size.png') });
const w = await p.evaluate(() => document.documentElement.scrollWidth); console.log('phone scrollWidth', w);
for (const id of [5229, 4937, 4839]) { const q = await br.newPage(); q.on('pageerror', e => errs.push(id + ': ' + e.message)); await q.setViewport({ width: 1440, height: 1000 });
  await open(q, 'https://thejewelsstore.com/?p=' + id + '&nocache=' + Date.now());
  const a = await q.evaluate(() => { const b = document.getElementById('tjsGo'); const k = [...b.querySelectorAll('input[name="tjs_go_karat"]')].find(x => x.value === '22'); k.checked = true; k.dispatchEvent(new Event('change', { bubbles: true }));
    return { no: b.querySelector('[data-tjs-go-no]').textContent, diff: b.querySelector('[data-tjs-go-diff]').innerText.replace(/\s+/g, ' '), ring: !!document.getElementById('tjsRingSize'), helper: !!document.querySelector('.tjs-rs-toggle') }; });
  console.log(id, JSON.stringify(a)); await q.close(); }
console.log('errors', errs.length ? errs : 'none'); await br.close();
