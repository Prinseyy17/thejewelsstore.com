// 9 Dec: WhatsApp float: element, inline style, size, icon. Usage: <tmp>
import puppeteer from 'puppeteer-core'; import path from 'path';
const [TMP] = process.argv.slice(2); const sleep = ms => new Promise(r => setTimeout(r, ms));
const br = await puppeteer.launch({ executablePath: 'C:/Program Files/Google/Chrome/Application/chrome.exe', headless: true, userDataDir: path.join(TMP, 'wa-' + Date.now()) });
for (const vp of [{ width: 390, height: 844, isMobile: true, hasTouch: true }, { width: 1440, height: 900 }]) { const p = await br.newPage(); await p.setViewport(vp);
await p.goto('https://thejewelsstore.com/shop/?nc=' + Date.now(), { waitUntil: 'load', timeout: 120000 }); await sleep(5000);
console.log(vp.width, await p.evaluate(() => { const w = document.getElementById('tjsWhatsappFloat'); const s = getComputedStyle(w), r = w.getBoundingClientRect(); return JSON.stringify({ html: w.outerHTML.slice(0, 400), inline: w.getAttribute('style'), box: [r.left, r.top, r.width, r.height].map(Math.round), right: s.right, radius: s.borderRadius, padding: s.padding, display: s.display, transform: s.transform, translate: s.translate, icon: (() => { const i = w.querySelector('svg,img,i'); return i ? i.tagName + ' ' + Math.round(i.getBoundingClientRect().width) : null; })() }); })); await p.close(); }
await br.close();
