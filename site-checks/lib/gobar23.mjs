// 9 Dec: phone screenshot of the product page bottom bar (snippet 5635), cookie notice removed from the test page only.
// Usage: MSYS_NO_PATHCONV=1 node gobar23.mjs <tmp> <out png> <product id>
import puppeteer from 'puppeteer-core'; import path from 'path';
const [TMP, OUT, PID] = process.argv.slice(2); const sleep = ms => new Promise(r => setTimeout(r, ms));
const br = await puppeteer.launch({ executablePath: 'C:/Program Files/Google/Chrome/Application/chrome.exe', headless: true, userDataDir: path.join(TMP, 'gb23-' + Date.now()) });
const p = await br.newPage(); await p.setViewport({ width: 390, height: 844, deviceScaleFactor: 2, isMobile: true, hasTouch: true });
await p.goto('https://thejewelsstore.com/?p=' + PID + '&nocache=' + Date.now(), { waitUntil: 'load', timeout: 120000 }); await sleep(5000);
const hit = await p.evaluate(() => { let n = 0; const walk = root => { for (const e of root.querySelectorAll('*')) { if (e.shadowRoot) walk(e.shadowRoot); const t = e.innerText || ''; if (/This website uses cookies/.test(t) && t.length < 1500 && /^(fixed|absolute)$/.test(getComputedStyle(e).position)) { e.remove(); n++; } } }; walk(document); return n; });
await p.evaluate(() => scrollTo(0, 900)); await sleep(800);
console.log('removed', hit); await p.screenshot({ path: OUT }); await br.close();
