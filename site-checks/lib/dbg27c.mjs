// 9 Dec: debug: menu contact list and Contact buttons after snippet 5663. Usage: <tmp>
import puppeteer from 'puppeteer-core'; import path from 'path';
const [TMP] = process.argv.slice(2); const sleep = ms => new Promise(r => setTimeout(r, ms));
const br = await puppeteer.launch({ executablePath: 'C:/Program Files/Google/Chrome/Application/chrome.exe', headless: true, userDataDir: path.join(TMP, 'dbg27c-' + Date.now()) });
const p = await br.newPage(); await p.setViewport({ width: 390, height: 844, isMobile: true, hasTouch: true });
await p.goto('https://thejewelsstore.com/contact/?nocache=' + Date.now(), { waitUntil: 'load', timeout: 120000 }); await sleep(4500);
console.log(await p.evaluate(() => JSON.stringify({ snippetForce: (document.getElementById('tjs-fix-0912b-js') || {}).textContent.includes('phones(true)'), lists: [...document.querySelectorAll('.offcanvas-info')].map(u => ({ attrs: [...u.attributes].map(a => a.name + '=' + a.value).join(' '), items: [...u.querySelectorAll('li')].map(l => l.textContent.trim().replace(/\s+/g, ' ').slice(0, 50)) })), act: (() => { const a = document.querySelector('.tjs-contact-actions>div'); return a && [...a.attributes].map(x => x.name + '=' + x.value).join(' '); })() }, null, 1)));
await br.close();
