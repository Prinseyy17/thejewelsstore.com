// 9 Dec: Ally accessibility button position vs the phone price bar at a few scroll points.
// Usage: MSYS_NO_PATHCONV=1 node probe28.mjs <tmp> <product id>
import puppeteer from 'puppeteer-core'; import path from 'path';
const [TMP, PID] = process.argv.slice(2); const sleep = ms => new Promise(r => setTimeout(r, ms));
const br = await puppeteer.launch({ executablePath: 'C:/Program Files/Google/Chrome/Application/chrome.exe', headless: true, userDataDir: path.join(TMP, 'pr28-' + Date.now()) });
const p = await br.newPage(); await p.setViewport({ width: 390, height: 844, deviceScaleFactor: 2, isMobile: true, hasTouch: true });
await p.goto('https://thejewelsstore.com/?p=' + PID + '&nocache=' + Date.now(), { waitUntil: 'load', timeout: 120000 }); await sleep(6000);
for (const y of [0, 800, 1600, 3000]) {
  await p.evaluate(y => scrollTo(0, y), y); await sleep(1200);
  console.log(y, JSON.stringify(await p.evaluate(() => { const h = document.getElementById('ea11y-root'); const b = h.shadowRoot.querySelector('.ea11y-widget-open-button'); const cs = getComputedStyle(b); const hs = getComputedStyle(h); const bar = document.querySelector('.tjs-go-bar'); const br = bar.getBoundingClientRect(); const bs = getComputedStyle(bar);
    let anc = []; for (let e = b.parentElement; e; e = e.parentElement) { const c = getComputedStyle(e); anc.push([e.tagName, String(e.className).slice(0, 60), c.position, c.transform, c.bottom, c.top].join('|')); }
    return { btn: [b.getBoundingClientRect().top, b.getBoundingClientRect().bottom].map(Math.round), btnStyle: { bottom: cs.bottom, top: cs.top, transform: cs.transform, inset: cs.inset }, host: { pos: hs.position, transform: hs.transform }, bar: [Math.round(br.top), bs.transform, bs.visibility, bs.opacity, bar.className], anc: anc.slice(0, 5), mode: h.shadowRoot.mode }; })));
}
await br.close();
