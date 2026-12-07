// Does the live utility-rail script keep re-positioning forever? Desktop/phone guest, banner dialog removed after 8 s,
// counts translate writes and the accessibility button's position over the next 20 s. Usage: node rail10loop.mjs <tmp> <path>
import puppeteer from 'puppeteer-core'; import path from 'path';
const [TMP, U = '/shop/'] = process.argv.slice(2); const sleep = ms => new Promise(r => setTimeout(r, ms));
const br = await puppeteer.launch({ executablePath: 'C:/Program Files/Google/Chrome/Application/chrome.exe', headless: true, userDataDir: path.join(TMP, 'rail10l-' + Date.now()) });
for (const [vn, vp] of [['d1440', { width: 1440, height: 900 }], ['p390', { width: 390, height: 844, isMobile: true, hasTouch: true }]]) {
  const c = await br.createBrowserContext(); const p = await c.newPage(); await p.setViewport(vp);
  await p.evaluateOnNewDocument(() => { window.__w = []; const sp = CSSStyleDeclaration.prototype.setProperty; CSSStyleDeclaration.prototype.setProperty = function (k, v, pr) { if (k === 'translate') window.__w.push(Math.round(performance.now()) + ':' + v); return sp.call(this, k, v, pr); }; });
  await p.goto('https://thejewelsstore.com' + U + '?tjs_r10l=' + Date.now(), { waitUntil: 'load', timeout: 120000 }); await sleep(8000);
  await p.evaluate(() => { const ck = document.getElementById('cookiez-banner'); const box = ck && ck.shadowRoot && ck.shadowRoot.querySelector('.cc-dialog-container--box'); if (box) box.remove(); window.__w0 = window.__w.length; });
  const snaps = []; for (let i = 0; i < 4; i++) { await sleep(5000); snaps.push(await p.evaluate(() => { const ea = document.getElementById('ea11y-root'); const b = ea.shadowRoot.querySelector('button[aria-label="Accessibility Options"]').getBoundingClientRect(); return (window.__w.length - window.__w0) + ' writes, btn ' + Math.round(b.left) + ',' + Math.round(innerHeight - b.bottom); })); }
  const last = await p.evaluate(() => window.__w.slice(-6).join(' | '));
  console.log(vn, 'after banner removed, every 5 s:', snaps.join(' ; '), '\n   last writes:', last); await c.close();
}
await br.close();
