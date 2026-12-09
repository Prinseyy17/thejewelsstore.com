// 9 Dec: the accessibility tab still opens the Ally panel, phone and desktop (snippet 5663 item 7). Usage: <tmp> <outdir>
import puppeteer from 'puppeteer-core'; import path from 'path';
const [TMP, OUT] = process.argv.slice(2); const sleep = ms => new Promise(r => setTimeout(r, ms));
const br = await puppeteer.launch({ executablePath: 'C:/Program Files/Google/Chrome/Application/chrome.exe', headless: true, userDataDir: path.join(TMP, 'allye-' + Date.now()) });
for (const vp of [{ width: 390, height: 844, isMobile: true, hasTouch: true }, { width: 1440, height: 900 }]) {
const p = await br.newPage(); const errs = []; p.on('pageerror', e => errs.push(e.message)); await p.setViewport(vp);
await p.goto('https://thejewelsstore.com/shop/?nocache=' + Date.now(), { waitUntil: 'load', timeout: 120000 }); await sleep(6000);
await p.evaluate(() => { const h = document.getElementById('cookiez-banner'); if (h) h.style.display = 'none'; });
const box = await p.evaluate(() => { const b = document.getElementById('ea11y-root').shadowRoot.querySelector('.ea11y-widget-open-button, .ea11y-widget-button'); const r = b.getBoundingClientRect(); return { x: r.left + r.width / 2, y: r.top + r.height / 2, label: b.getAttribute('aria-label') }; });
if (vp.hasTouch) await p.touchscreen.tap(box.x, box.y); else await p.mouse.click(box.x, box.y); await sleep(1200);
const open = await p.evaluate(() => { const sr = document.getElementById('ea11y-root').shadowRoot; const panel = [...sr.querySelectorAll('[role=dialog], .ea11y-widget-container, [class*=widget-content], [class*=panel]')].find(e => { const r = e.getBoundingClientRect(); return r.width > 200 && r.height > 200; }); return panel ? 'panel open ' + Math.round(panel.getBoundingClientRect().width) + 'x' + Math.round(panel.getBoundingClientRect().height) : 'no panel'; });
await p.screenshot({ path: path.join(OUT, 'ally-panel-' + vp.width + '.png') });
console.log(vp.width, 'tapped', box.label, 'at', Math.round(box.x), Math.round(box.y), '->', open, '| errors', errs.length ? errs : 'none'); await p.close(); }
await br.close();
