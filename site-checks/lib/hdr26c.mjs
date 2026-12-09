// 9 Dec: debug: why the desktop header keeps top 0 when unpinned. Usage: <tmp>
import puppeteer from 'puppeteer-core'; import path from 'path'; import fs from 'fs';
const [TMP] = process.argv.slice(2); const sleep = ms => new Promise(r => setTimeout(r, ms));
const br = await puppeteer.launch({ executablePath: 'C:/Program Files/Google/Chrome/Application/chrome.exe', headless: true, userDataDir: path.join(TMP, 'hdrc-' + Date.now()) });
const p = await br.newPage(); await p.setViewport({ width: 1440, height: 1000 });
await p.goto('https://thejewelsstore.com/shop/?nocache=' + Date.now(), { waitUntil: 'load', timeout: 120000 }); await sleep(2500);
await p.addStyleTag({ content: fs.readFileSync(path.join(TMP, '..', 'hdr.css'), 'utf8') }); await p.addScriptTag({ content: fs.readFileSync(path.join(TMP, '..', 'hdr.js'), 'utf8') });
await p.mouse.move(600, 500); for (let i = 0; i < 6; i++) { await p.mouse.wheel({ deltaY: 120 }); await sleep(120); } await sleep(800);
console.log(await p.evaluate(() => { const h = document.getElementById('masthead'); const cs = getComputedStyle(h); return JSON.stringify({ cls: h.className, top: cs.top, pos: cs.position, tr: cs.transform, active: document.activeElement && (document.activeElement.tagName + '.' + document.activeElement.className), fw: h.matches(':focus-within'), inline: h.getAttribute('style'), v: getComputedStyle(document.documentElement).getPropertyValue('--tjs-hdr-h'), rect: h.getBoundingClientRect().top, inner: [...h.children].map(c => c.className.slice(0, 40) + ' ' + getComputedStyle(c).position + ' ' + Math.round(c.getBoundingClientRect().top)) }); }));
await br.close();
