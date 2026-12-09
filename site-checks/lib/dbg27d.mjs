// 9 Dec: debug: how the menu contact list and Contact buttons change over time. Usage: <tmp>
import puppeteer from 'puppeteer-core'; import path from 'path';
const [TMP] = process.argv.slice(2); const sleep = ms => new Promise(r => setTimeout(r, ms));
const br = await puppeteer.launch({ executablePath: 'C:/Program Files/Google/Chrome/Application/chrome.exe', headless: true, userDataDir: path.join(TMP, 'dbg27d-' + Date.now()) });
const p = await br.newPage(); await p.setViewport({ width: 390, height: 844, isMobile: true, hasTouch: true });
await p.evaluateOnNewDocument(() => { window.__log = []; const t0 = performance.now(); let last = ''; const snap = () => { const u = document.querySelector('.offcanvas-info'), a = document.querySelector('.tjs-contact-actions>div'); const s = (u ? [...u.querySelectorAll('a[href^="tel:"]')].map(x => x.getAttribute('href') + '=' + x.textContent.trim()).join(', ') + ' [' + [...u.attributes].map(x => x.name).join(' ') + ']' : '-') + ' || ' + (a ? [...a.querySelectorAll('a')].map(x => x.textContent.trim()).join(', ') : '-'); if (s !== last) { last = s; window.__log.push(Math.round(performance.now() - t0) + 'ms ' + s); } }; const iv = setInterval(snap, 20); setTimeout(() => clearInterval(iv), 8000); });
await p.goto('https://thejewelsstore.com/contact/?nocache=' + Date.now(), { waitUntil: 'load', timeout: 120000 }); await sleep(5000);
console.log((await p.evaluate(() => window.__log)).join('\n'));
await br.close();
