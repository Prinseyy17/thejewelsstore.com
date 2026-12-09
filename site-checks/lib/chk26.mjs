// 9 Dec: guest check of the Order now text colour and the accessibility button sitting above the phone price bar (5635).
// Usage: MSYS_NO_PATHCONV=1 node chk26.mjs <tmp> <outdir> <product id>
import puppeteer from 'puppeteer-core'; import path from 'path';
const [TMP, OUT, PID] = process.argv.slice(2); const sleep = ms => new Promise(r => setTimeout(r, ms));
const br = await puppeteer.launch({ executablePath: 'C:/Program Files/Google/Chrome/Application/chrome.exe', headless: true, userDataDir: path.join(TMP, 'c26-' + Date.now()) });
for (const [name, vp] of [['desktop', { width: 1440, height: 1000 }], ['phone', { width: 390, height: 844, deviceScaleFactor: 2, isMobile: true, hasTouch: true }]]) {
  const p = await br.newPage(); await p.setViewport(vp); const errs = []; p.on('pageerror', e => errs.push(e.message));
  await p.goto('https://thejewelsstore.com/?p=' + PID + '&nocache=' + Date.now(), { waitUntil: 'load', timeout: 120000 });
  await sleep(5000); await p.evaluate(() => { const walk = root => { for (const e of root.querySelectorAll('*')) { if (e.shadowRoot) walk(e.shadowRoot); const t = e.innerText || ''; if (/This website uses cookies/.test(t) && t.length < 1500 && /^(fixed|absolute)$/.test(getComputedStyle(e).position)) e.remove(); } }; walk(document); });
  const state = () => p.evaluate(() => { const o = document.querySelector('form.cart .tjs-order-now'); const h = document.getElementById('ea11y-root'); const b = h && h.shadowRoot && h.shadowRoot.querySelector('.ea11y-widget-open-button'); const bar = document.querySelector('.tjs-go-bar');
    const r = b && b.getBoundingClientRect(), rb = bar.getBoundingClientRect();
    return { orderColor: getComputedStyle(o).color, ally: r && [Math.round(r.top), Math.round(r.bottom)], allyBottom: b && b.style.bottom, bar: getComputedStyle(bar).display === 'none' ? 'hidden' : [Math.round(rb.top), Math.round(rb.bottom)], vh: innerHeight }; });
  console.log(name, 'at 5s', JSON.stringify(await state()));
  await p.evaluate(() => { const b = document.querySelector('form.cart .tjs-order-now'); scrollTo(0, b.getBoundingClientRect().top + scrollY - (innerWidth < 768 ? 500 : 400)); }); await sleep(12000);
  console.log(name, 'at 17s', JSON.stringify(await state()), 'errors', errs.length ? errs : 'none');
  await p.screenshot({ path: path.join(OUT, `chk26-${PID}-${name}.png`) });
  await p.close();
}
await br.close();
