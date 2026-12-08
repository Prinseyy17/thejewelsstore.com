// 8 Dec: why does the desktop hero video get requested several times? Log every .mp4 response (range, cache) for 25 s, and what covers the pause button.
import puppeteer from 'puppeteer-core'; import path from 'path';
const [TMP] = process.argv.slice(2); const sleep = ms => new Promise(r => setTimeout(r, ms));
const br = await puppeteer.launch({ executablePath: 'C:/Program Files/Google/Chrome/Application/chrome.exe', headless: true, userDataDir: path.join(TMP, 'hero17b-' + Date.now()), args: ['--autoplay-policy=no-user-gesture-required'] });
const p = await br.newPage(); await p.setViewport({ width: 1440, height: 900 }); const t0 = Date.now();
p.on('response', r => { if (/\.mp4/.test(r.url())) console.log(((Date.now() - t0) / 1000).toFixed(1) + 's', r.status(), 'range', r.request().headers().range || '-', 'cr', r.headers()['content-range'] || '-', 'cache', r.fromCache()); });
await p.goto('https://thejewelsstore.com/?x=' + t0, { waitUntil: 'load' });
for (let i = 0; i < 5; i++) { await sleep(5000); console.log('  t', await p.evaluate(() => { const v = document.querySelector('[data-tjs-hv] .hv'); return v.currentTime.toFixed(1) + ' dur ' + v.duration + ' buffered ' + [...Array(v.buffered.length)].map((_, i) => v.buffered.start(i).toFixed(1) + '-' + v.buffered.end(i).toFixed(1)).join(','); })); }
console.log('cover', await p.evaluate(() => { const b = document.querySelector('[data-tjs-hv] .hv-btn'); b.scrollIntoView({ block: 'center' }); const r = b.getBoundingClientRect(); const e = document.elementFromPoint(r.x + r.width / 2, r.y + r.height / 2); return e === b || b.contains(e) ? 'button is on top' : (e.tagName + '.' + e.className + ' #' + e.id).slice(0, 160); }));
await br.close();
