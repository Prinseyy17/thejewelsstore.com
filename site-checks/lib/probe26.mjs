// 9 Dec: probe the Order now button colours and the accessibility button vs the phone bar (product page, guest).
// Usage: MSYS_NO_PATHCONV=1 node probe26.mjs <tmp> <outdir> <product id>
import puppeteer from 'puppeteer-core'; import path from 'path';
const [TMP, OUT, PID] = process.argv.slice(2); const sleep = ms => new Promise(r => setTimeout(r, ms));
const br = await puppeteer.launch({ executablePath: 'C:/Program Files/Google/Chrome/Application/chrome.exe', headless: true, userDataDir: path.join(TMP, 'pr26-' + Date.now()) });
for (const [name, vp] of [['desktop', { width: 1440, height: 1000 }], ['phone', { width: 390, height: 844, deviceScaleFactor: 2, isMobile: true, hasTouch: true }]]) {
  const p = await br.newPage(); await p.setViewport(vp);
  await p.goto('https://thejewelsstore.com/?p=' + PID + '&nocache=' + Date.now(), { waitUntil: 'load', timeout: 120000 });
  await sleep(5000); await p.evaluate(() => { const walk = root => { for (const e of root.querySelectorAll('*')) { if (e.shadowRoot) walk(e.shadowRoot); const t = e.innerText || ''; if (/This website uses cookies/.test(t) && t.length < 1500 && /^(fixed|absolute)$/.test(getComputedStyle(e).position)) e.remove(); } }; walk(document); });
  const info = await p.evaluate(() => {
    const out = {}; const pick = (e) => { if (!e) return null; const cs = getComputedStyle(e); const r = e.getBoundingClientRect(); return { tag: e.tagName, cls: e.className && e.className.baseVal === undefined ? e.className : '', id: e.id, color: cs.color, bg: cs.backgroundColor, bgi: cs.backgroundImage.slice(0, 160), border: cs.borderColor, pos: cs.position, z: cs.zIndex, rect: [r.left, r.top, r.width, r.height].map(Math.round), text: (e.innerText || '').trim().slice(0, 40) }; };
    out.order = pick(document.querySelector('form.cart .tjs-order-now'));
    const o = document.querySelector('form.cart .tjs-order-now'); if (o) { out.orderSpans = [...o.querySelectorAll('*')].map(pick); }
    out.barLink = pick(document.querySelector('.tjs-go-bar a')); out.bar = pick(document.querySelector('.tjs-go-bar'));
    // fixed elements near bottom-left/right (accessibility widget)
    out.fixed = [...document.querySelectorAll('body *')].filter(e => { const cs = getComputedStyle(e); if (cs.position !== 'fixed' || cs.display === 'none' || cs.visibility === 'hidden') return false; const r = e.getBoundingClientRect(); return r.width > 0 && r.height > 0 && r.width < 200; }).map(pick).slice(0, 20);
    return out; });
  console.log(name, JSON.stringify(info, null, 1));
  await p.evaluate(() => { const b = document.querySelector('form.cart .tjs-order-now'); if (b) scrollTo(0, b.getBoundingClientRect().top + scrollY - 400); }); await sleep(600);
  await p.screenshot({ path: path.join(OUT, `probe26-${PID}-${name}.png`) });
  await p.close();
}
await br.close();
